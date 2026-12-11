<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class EventController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'organizer_name' => 'required|string|max:150',
            'venue_name'     => 'required|string|max:150',
            'venue_capacity' => 'nullable|integer|min:1',
            'title'          => 'required|string|max:150',
            'description'    => 'required|string',
            'category'       => 'required|string|max:50',
            'event_date'     => 'required|date',
            'start_time'     => 'required',
            'end_time'       => 'required',
            'tier_name'      => 'required|string|max:80',
            'price'          => 'required|numeric|min:0',
            'total_quota'    => 'required|integer|min:1',
        ]);

        try {
            return DB::transaction(function () use ($validated) {
                $orgName = trim($validated['organizer_name']);
                $venueName = trim($validated['venue_name']);

                // 1. Cari atau cipta Organizer baharu secara automatik
                $organizer = DB::table('ORGANIZER')
                    ->whereRaw('LOWER(org_name) = ?', [strtolower($orgName)])
                    ->first();

                if ($organizer) {
                    if (($organizer->verification_status ?? 'Verified') !== 'Verified') {
                        return response()->json([
                            'status'  => 'error',
                            'message' => "BR-02 Violation: Organizer '{$orgName}' is not Verified."
                        ], 422);
                    }
                    $organizerId = $organizer->organizer_id;
                } else {
                    $orgCols = Schema::getColumnListing('ORGANIZER');
                    $orgInsert = ['org_name' => $orgName];
                    if (in_array('user_id', $orgCols)) $orgInsert['user_id'] = 1;
                    if (in_array('contact_email', $orgCols)) $orgInsert['contact_email'] = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $orgName)) . '@uthm.edu.my';
                    if (in_array('contact_phone', $orgCols)) $orgInsert['contact_phone'] = '012-3456789';
                    if (in_array('verification_status', $orgCols)) $orgInsert['verification_status'] = 'Verified';
                    if (in_array('created_at', $orgCols)) $orgInsert['created_at'] = now();

                    $organizerId = DB::table('ORGANIZER')->insertGetId($orgInsert);
                }

                // 2. Cari atau cipta Venue baharu secara automatik
                $venue = DB::table('VENUE')
                    ->whereRaw('LOWER(venue_name) = ?', [strtolower($venueName)])
                    ->first();

                if ($venue) {
                    $venueId = $venue->venue_id;
                    $maxCap = $venue->total_capacity ?? $venue->capacity ?? $venue->max_capacity ?? 500;
                } else {
                    $maxCap = $validated['venue_capacity'] ?? 500;
                    $venueCols = Schema::getColumnListing('VENUE');
                    $venueInsert = ['venue_name' => $venueName];
                    if (in_array('location', $venueCols)) $venueInsert['location'] = 'UTHM Parit Raja Campus';
                    if (in_array('address', $venueCols)) $venueInsert['address'] = 'UTHM Parit Raja, Johor';
                    if (in_array('city', $venueCols)) $venueInsert['city'] = 'Batu Pahat';
                    if (in_array('total_capacity', $venueCols)) $venueInsert['total_capacity'] = $maxCap;
                    if (in_array('capacity', $venueCols)) $venueInsert['capacity'] = $maxCap;
                    if (in_array('max_capacity', $venueCols)) $venueInsert['max_capacity'] = $maxCap;

                    $venueId = DB::table('VENUE')->insertGetId($venueInsert);
                }

                // BR-03: Semak kuota tiket tidak melebihi kapasiti tempat
                if ($validated['total_quota'] > $maxCap) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => "BR-03 Violation: Ticket quota ({$validated['total_quota']}) exceeds venue capacity ({$maxCap})."
                    ], 422);
                }

                // 3. Cipta Acara (Status Pending) & Kategori Tiket
                $eventId = DB::table('EVENT')->insertGetId([
                    'organizer_id' => $organizerId,
                    'venue_id'     => $venueId,
                    'title'        => $validated['title'],
                    'description'  => $validated['description'],
                    'category'     => $validated['category'],
                    'event_date'   => $validated['event_date'],
                    'start_time'   => $validated['start_time'],
                    'end_time'     => $validated['end_time'],
                    'event_status' => 'Pending',
                ]);

                DB::table('TICKET_TYPE')->insert([
                    'event_id'        => $eventId,
                    'tier_name'       => $validated['tier_name'],
                    'price'           => $validated['price'],
                    'total_quota'     => $validated['total_quota'],
                    'available_quota' => $validated['total_quota'],
                ]);

                return response()->json([
                    'status'  => 'success',
                    'message' => "Event #{$eventId} ('{$validated['title']}') by '{$orgName}' at '{$venueName}' created with Pending status. Approve in Tab 4 to publish.",
                    'data'    => ['event_id' => $eventId]
                ], 201);
            });
        } catch (Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Database Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'event_status' => 'required|in:Pending,Published,Archived,Cancelled'
        ]);

        $updated = DB::table('EVENT')
            ->where('event_id', $id)
            ->update(['event_status' => $request->event_status]);

        if (!$updated) {
            return response()->json([
                'status'  => 'error',
                'message' => "Event #{$id} not found or already set to {$request->event_status}."
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => "BR-04 Governance Applied: Event #{$id} status changed to {$request->event_status}. Click 'Sync DB' to refresh catalog."
        ]);
    }
}