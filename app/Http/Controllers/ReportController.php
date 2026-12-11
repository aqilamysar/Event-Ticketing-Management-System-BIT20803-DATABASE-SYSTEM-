<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function eventSummary($id)
    {
        $tiers = DB::table('TICKET_TYPE')
            ->where('event_id', $id)
            ->get();

        $ticketsSold = 0;
        $grossRevenue = 0;

        foreach ($tiers as $t) {
            $sold = max(0, ($t->total_quota ?? 0) - ($t->available_quota ?? 0));
            $ticketsSold += $sold;
            $grossRevenue += ($sold * ($t->price ?? 0));
        }

        $checkedInCount = DB::table('BOOKING_DETAIL as bd')
            ->join('TICKET_TYPE as tt', 'bd.ticket_type_id', '=', 'tt.ticket_type_id')
            ->where('tt.event_id', $id)
            ->where('bd.ticket_status', 'Checked-In')
            ->count();

        return response()->json([
            'sales' => [
                'tickets_sold'  => $ticketsSold,
                'gross_revenue' => number_format($grossRevenue, 2, '.', ''),
            ],
            'attendance' => [
                'checked_in_count' => $checkedInCount,
            ],
            'tiers' => $tiers,
        ]);
    }
}