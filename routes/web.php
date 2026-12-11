<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    $tickets = DB::table('TICKET_TYPE as tt')
        ->join('EVENT as e', 'tt.event_id', '=', 'e.event_id')
        ->where('e.event_status', 'Published')
        ->select(
            'tt.ticket_type_id',
            'e.event_id',
            'e.title as event_title',
            'tt.tier_name',
            'tt.price',
            'tt.total_quota',
            'tt.available_quota'
        )
        ->orderBy('e.event_id', 'desc')
        ->get();

    $recentBookings = DB::table('BOOKING_DETAIL as bd')
        ->join('TICKET_TYPE as tt', 'bd.ticket_type_id', '=', 'tt.ticket_type_id')
        ->select(
            'bd.booking_detail_id',
            'tt.tier_name',
            'bd.seat_id',
            'bd.qr_code_token',
            'bd.ticket_status'
        )
        ->orderBy('bd.booking_detail_id', 'desc')
        ->limit(10)
        ->get();

    $seats = DB::table('SEAT')->get();
    $organizers = DB::table('ORGANIZER')->get();
    $venues = DB::table('VENUE')->get();
    $users = DB::table('USER')->orderBy('user_id')->get();

    $events = DB::table('EVENT as e')
        ->leftJoin('ORGANIZER as o', 'e.organizer_id', '=', 'o.organizer_id')
        ->select('e.*', 'o.org_name')
        ->orderBy('e.event_id', 'desc')
        ->get();

    return view('portal', compact('tickets', 'recentBookings', 'seats', 'organizers', 'venues', 'users', 'events'));
});

// Full-Stack JSON API Endpoints
Route::post('/checkout', [BookingController::class, 'checkout']);
Route::post('/organizer/events', [EventController::class, 'store']);
Route::patch('/events/{id}/status', [EventController::class, 'updateStatus']);
Route::post('/gate/check-in', [CheckInController::class, 'verify']);
Route::get('/reports/events/{id}', [ReportController::class, 'eventSummary']);

// User Authentication & Registration Endpoints (USER Table)
Route::post('/users/login', function (Request $request) {
    $email = trim((string) $request->input('email'));
    $password = (string) $request->input('password');

    $user = DB::table('USER')->where('email', $email)->first();

    if (!$user) {
        return response()->json([
            'status'  => 'error',
            'message' => "Account not found for email [{$email}] in USER table."
        ], 404);
    }

    $validPass = Hash::check($password, $user->password_hash) || ($password === $user->password_hash);

    if (!$validPass) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Invalid password. Please verify your credentials.'
        ], 401);
    }

    return response()->json([
        'status'  => 'success',
        'message' => "Authenticated as {$user->full_name} (User ID #{$user->user_id}).",
        'user'    => [
            'user_id'   => $user->user_id,
            'full_name' => $user->full_name,
            'email'     => $user->email,
            'role'      => $user->role ?? 'Attendee',
        ]
    ]);
});

Route::post('/users/register', function (Request $request) {
    $fullName = trim((string) $request->input('full_name'));
    $email    = trim((string) $request->input('email'));
    $phoneNo  = trim((string) $request->input('phone_no', '012-3456789'));
    $password = (string) $request->input('password', 'password123');
    $role     = trim((string) $request->input('role', 'Attendee'));

    if ($fullName === '' || $email === '') {
        return response()->json([
            'status'  => 'error',
            'message' => 'Full name and email are required.'
        ], 422);
    }

    if (DB::table('USER')->where('email', $email)->exists()) {
        return response()->json([
            'status'  => 'error',
            'message' => "Email [{$email}] is already registered in USER table."
        ], 422);
    }

    // Semak nilai ENUM sebenar bagi lajur 'role' dalam jadual USER
    $colInfo = DB::selectOne("SHOW COLUMNS FROM `USER` LIKE 'role'");
    $allowedRoles = ['Attendee', 'Organizer', 'Gate Staff', 'Admin'];
    if ($colInfo && preg_match("/^enum\((.*)\)$/", $colInfo->Type, $matches)) {
        $allowedRoles = array_map(fn($v) => trim($v, "'"), explode(',', $matches[1]));
    }
    $safeRole = in_array($role, $allowedRoles) ? $role : ($allowedRoles[0] ?? 'Attendee');

    $cols = Schema::getColumnListing('USER');
    $insertData = [
        'full_name'     => $fullName,
        'email'         => $email,
        'password_hash' => Hash::make($password),
    ];

    if (in_array('phone_no', $cols)) $insertData['phone_no'] = $phoneNo;
    if (in_array('role', $cols)) $insertData['role'] = $safeRole;
    if (in_array('created_at', $cols)) $insertData['created_at'] = now();

    $newId = DB::table('USER')->insertGetId($insertData);

    return response()->json([
        'status'  => 'success',
        'message' => "New user '{$fullName}' registered in USER table (User ID #{$newId}, Role: {$safeRole}).",
        'user'    => [
            'user_id'   => $newId,
            'full_name' => $fullName,
            'email'     => $email,
            'role'      => $safeRole,
        ]
    ], 201);
});