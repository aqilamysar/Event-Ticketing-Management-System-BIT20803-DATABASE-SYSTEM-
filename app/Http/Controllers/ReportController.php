<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function eventSummary($eventId)
    {
        $sales = DB::table('BOOKING')
            ->join('BOOKING_DETAIL', 'BOOKING.booking_id', '=', 'BOOKING_DETAIL.booking_id')
            ->join('TICKET_TYPE', 'BOOKING_DETAIL.ticket_type_id', '=', 'TICKET_TYPE.ticket_type_id')
            ->where('TICKET_TYPE.event_id', $eventId)
            ->where('BOOKING.booking_status', 'Confirmed')
            ->selectRaw('COUNT(BOOKING_DETAIL.booking_detail_id) as tickets_sold, SUM(BOOKING_DETAIL.unit_price) as gross_revenue')
            ->first();

        $attendance = DB::table('BOOKING_DETAIL')
            ->join('TICKET_TYPE', 'BOOKING_DETAIL.ticket_type_id', '=', 'TICKET_TYPE.ticket_type_id')
            ->where('TICKET_TYPE.event_id', $eventId)
            ->selectRaw("SUM(CASE WHEN ticket_status = 'Checked-In' THEN 1 ELSE 0 END) as checked_in_count")
            ->first();

        $tiers = DB::table('TICKET_TYPE')->where('event_id', $eventId)->get();

        return response()->json([
            'sales' => $sales,
            'attendance' => $attendance,
            'tiers' => $tiers
        ]);
    }
}