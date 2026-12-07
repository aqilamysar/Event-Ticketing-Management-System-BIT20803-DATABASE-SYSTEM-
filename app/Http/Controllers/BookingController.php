<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class BookingController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'ticket_type_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'seat_ids' => 'nullable|array',
            'promo_code' => 'nullable|string',
            'payment_method' => 'required|string'
        ]);

        try {
            $result = DB::transaction(function () use ($request) {
                // 1. Row-level lock pada TICKET_TYPE (SELECT ... FOR UPDATE) elak overselling
                $ticket = DB::table('TICKET_TYPE')
                    ->where('ticket_type_id', $request->ticket_type_id)
                    ->lockForUpdate()
                    ->first();

                if (!$ticket || $ticket->available_quota < $request->quantity) {
                    throw new Exception('Kuota tiket tidak mencukupi.');
                }

                // 2. Semak keunikan SEAT bagi event yang sama jika kerusi dipilih (BR-08)
                $seatIds = $request->seat_ids ?? [];
                if (!empty($seatIds)) {
                    if (count($seatIds) !== (int)$request->quantity) {
                        throw new Exception('Bilangan kerusi mesti sama dengan kuantiti tiket.');
                    }

                    $alreadyBooked = DB::table('BOOKING_DETAIL')
                        ->join('TICKET_TYPE', 'BOOKING_DETAIL.ticket_type_id', '=', 'TICKET_TYPE.ticket_type_id')
                        ->where('TICKET_TYPE.event_id', $ticket->event_id)
                        ->whereIn('BOOKING_DETAIL.seat_id', $seatIds)
                        ->whereIn('BOOKING_DETAIL.ticket_status', ['Valid', 'Checked-In'])
                        ->lockForUpdate()
                        ->exists();

                    if ($alreadyBooked) {
                        throw new Exception('Salah satu kerusi yang dipilih telah ditempah untuk acara ini.');
                    }
                }

                // 3. Kira subtotal & sahkan PROMO_CODE jika ada (BR-06, BR-07)
                $subtotal = $ticket->price * $request->quantity;
                $discount = 0.00;
                $promoId = null;

                if ($request->filled('promo_code')) {
                    $promo = DB::table('PROMO_CODE')
                        ->where('code', $request->promo_code)
                        ->lockForUpdate()
                        ->first();

                    if (!$promo || !$promo->is_active || now() < $promo->valid_from || now() > $promo->valid_until || $promo->uses_count >= $promo->max_uses) {
                        throw new Exception('Kod promo tidak sah, tamat tempoh, atau telah mencapai had tebusan.');
                    }

                    if ($promo->event_id !== null && $promo->event_id !== $ticket->event_id) {
                        throw new Exception('Kod promo ini tidak sah untuk acara ini.');
                    }

                    $promoId = $promo->promo_id;
                    $discount = ($promo->discount_type === 'Percentage')
                        ? round($subtotal * ($promo->discount_value / 100), 2)
                        : min($subtotal, $promo->discount_value);

                    DB::table('PROMO_CODE')
                        ->where('promo_id', $promoId)
                        ->increment('uses_count');
                }

                $totalAmount = max(0, $subtotal - $discount);

                // 4. Rekod BOOKING
                $bookingId = DB::table('BOOKING')->insertGetId([
                    'user_id' => $request->user_id,
                    'promo_id' => $promoId,
                    'booking_date' => now(),
                    'subtotal_amount' => $subtotal,
                    'discount_amount' => $discount,
                    'total_amount' => $totalAmount,
                    'booking_status' => 'Confirmed'
                ]);

                // 5. Rekod setiap tiket individu dalam BOOKING_DETAIL dengan QR unik
                $tokens = [];
                for ($i = 0; $i < $request->quantity; $i++) {
                    $token = 'TKT-' . strtoupper(Str::random(16));
                    $tokens[] = $token;

                    DB::table('BOOKING_DETAIL')->insert([
                        'booking_id' => $bookingId,
                        'ticket_type_id' => $ticket->ticket_type_id,
                        'seat_id' => $seatIds[$i] ?? null,
                        'unit_price' => $ticket->price,
                        'qr_code_token' => $token,
                        'ticket_status' => 'Valid'
                    ]);
                }

                // 6. Rekod PAYMENT
                DB::table('PAYMENT')->insert([
                    'booking_id' => $bookingId,
                    'payment_method' => $request->payment_method,
                    'amount_paid' => $totalAmount,
                    'payment_date' => now(),
                    'payment_status' => 'Completed',
                    'transaction_ref' => 'TXN-' . time() . '-' . rand(100, 999)
                ]);

                // 7. Tolak available_quota
                DB::table('TICKET_TYPE')
                    ->where('ticket_type_id', $ticket->ticket_type_id)
                    ->decrement('available_quota', $request->quantity);

                return ['booking_id' => $bookingId, 'qr_tokens' => $tokens];
            });

            return response()->json(['status' => 'success', 'data' => $result]);

        } catch (Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }
}