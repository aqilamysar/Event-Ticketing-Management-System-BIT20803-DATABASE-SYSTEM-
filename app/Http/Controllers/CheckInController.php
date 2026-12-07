<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckInController extends Controller
{
    public function verifyTicket(Request $request)
    {
        $request->validate([
            'qr_code_token' => 'required|string',
            'scanned_by_user_id' => 'required|integer',
            'gate_name' => 'required|string'
        ]);

        $ticket = DB::table('BOOKING_DETAIL')
            ->where('qr_code_token', $request->qr_code_token)
            ->first();

        if (!$ticket) {
            return response()->json(['status' => 'Invalid', 'message' => 'Token QR tidak wujud.'], 404);
        }

        if ($ticket->ticket_status === 'Valid') {
            DB::table('BOOKING_DETAIL')
                ->where('booking_detail_id', $ticket->booking_detail_id)
                ->where('ticket_status', 'Valid')
                ->update(['ticket_status' => 'Checked-In']);

            $result = 'Admitted';
            $message = 'Tiket sah. Selamat masuk!';
            $code = 200;
        } elseif ($ticket->ticket_status === 'Checked-In') {
            $result = 'Duplicate';
            $message = 'Amaran! Tiket ini telah diimbas masuk sebelum ini.';
            $code = 409;
        } else {
            $result = 'Cancelled';
            $message = 'Tiket telah dibatalkan atau dipulangkan wang.';
            $code = 403;
        }

        DB::table('CHECK_IN_LOG')->insert([
            'booking_detail_id' => $ticket->booking_detail_id,
            'scanned_by_user_id' => $request->scanned_by_user_id,
            'gate_name' => $request->gate_name,
            'scanned_at' => now(),
            'scanned_result' => $result
        ]);

        return response()->json(['status' => $result, 'message' => $message], $code);
    }
}