<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CheckInController extends Controller
{
    public function verify(Request $request)
    {
        $token = trim((string) $request->input('qr_code_token'));
        $staffId = (int) $request->input('scanned_by_user_id', 3);
        $gateName = trim((string) $request->input('gate_name', 'Main Entrance Gate A'));

        if ($token === '') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Please select or enter a valid QR code token.'
            ], 422);
        }

        try {
            return DB::transaction(function () use ($token, $staffId, $gateName) {
                $ticket = DB::table('BOOKING_DETAIL')
                    ->whereRaw('TRIM(qr_code_token) = ?', [$token])
                    ->lockForUpdate()
                    ->first();

                if (!$ticket) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => "Invalid Token: [{$token}] was not found in BOOKING_DETAIL."
                    ], 404);
                }

                $currentStatus = $ticket->ticket_status ?? $ticket->status ?? 'Valid';
                $isDuplicate = (strcasecmp($currentStatus, 'Valid') !== 0);

                // Auto-match exact column names in CHECK_IN_LOG
                $cols = Schema::getColumnListing('CHECK_IN_LOG');
                $logData = [];

                if (in_array('booking_detail_id', $cols)) $logData['booking_detail_id'] = $ticket->booking_detail_id;
                if (in_array('scanned_by_user_id', $cols)) $logData['scanned_by_user_id'] = $staffId;
                if (in_array('staff_id', $cols)) $logData['staff_id'] = $staffId;
                if (in_array('user_id', $cols)) $logData['user_id'] = $staffId;
                if (in_array('gate_name', $cols)) $logData['gate_name'] = $gateName;
                if (in_array('gate_checkpoint', $cols)) $logData['gate_checkpoint'] = $gateName;
                if (in_array('checkpoint', $cols)) $logData['checkpoint'] = $gateName;
                if (in_array('scan_result', $cols)) $logData['scan_result'] = $isDuplicate ? 'Duplicate' : 'Admitted';
                if (in_array('status', $cols)) $logData['status'] = $isDuplicate ? 'Duplicate' : 'Admitted';
                if (in_array('scanned_at', $cols)) $logData['scanned_at'] = now();
                if (in_array('check_in_time', $cols)) $logData['check_in_time'] = now();

                if ($isDuplicate) {
                    if (!empty($logData)) {
                        DB::table('CHECK_IN_LOG')->insert($logData);
                    }

                    return response()->json([
                        'status'  => 'error',
                        'message' => 'BR-09 Violation: Duplicate Scan Alert — This QR ticket has already been scanned and admitted.'
                    ], 422);
                }

                // First valid scan: mark ticket as Checked-In and insert audit log
                $statusCol = in_array('ticket_status', Schema::getColumnListing('BOOKING_DETAIL')) ? 'ticket_status' : 'status';
                DB::table('BOOKING_DETAIL')
                    ->where('booking_detail_id', $ticket->booking_detail_id)
                    ->update([$statusCol => 'Checked-In']);

                if (!empty($logData)) {
                    DB::table('CHECK_IN_LOG')->insert($logData);
                }

                return response()->json([
                    'status'  => 'success',
                    'message' => "Gate Check-In Verified: Ticket #{$ticket->booking_detail_id} ({$token}) admitted at {$gateName}."
                ], 200);
            });
        } catch (Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'SQL Error: ' . $e->getMessage()
            ], 500);
        }
    }
}