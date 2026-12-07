<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    // Katalog awam: hanya event berstatus 'Published' (BR-04)
    public function index(Request $request)
    {
        $query = DB::table('EVENT')
            ->join('VENUE', 'EVENT.venue_id', '=', 'VENUE.venue_id')
            ->join('ORGANIZER', 'EVENT.organizer_id', '=', 'ORGANIZER.organizer_id')
            ->where('EVENT.event_status', 'Published')
            ->select('EVENT.*', 'VENUE.venue_name', 'VENUE.city', 'ORGANIZER.org_name');

        if ($request->filled('category')) {
            $query->where('EVENT.category', $request->category);
        }

        return response()->json($query->get());
    }

    // Organizer cipta event (Hanya organizer 'Verified' dibenarkan - BR-02)
    public function store(Request $request)
    {
        $organizer = DB::table('ORGANIZER')->where('organizer_id', $request->organizer_id)->first();
        if (!$organizer || $organizer->verification_status !== 'Verified') {
            return response()->json(['status' => 'error', 'message' => 'Akaun penganjur belum disahkan oleh Admin.'], 403);
        }

        $eventId = DB::table('EVENT')->insertGetId([
            'organizer_id' => $request->organizer_id,
            'venue_id' => $request->venue_id,
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'event_date' => $request->event_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'event_status' => 'Pending'
        ]);

        return response()->json(['status' => 'success', 'event_id' => $eventId]);
    }

    // Admin luluskan atau Organizer arkibkan event (BR-04, BR-10)
    public function updateStatus(Request $request, $eventId)
    {
        $request->validate(['event_status' => 'required|in:Pending,Published,Archived,Cancelled']);

        DB::table('EVENT')
            ->where('event_id', $eventId)
            ->update(['event_status' => $request->event_status]);

        return response()->json(['status' => 'success', 'message' => 'Status event dikemas kini.']);
    }
}