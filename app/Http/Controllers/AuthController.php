<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|unique:USER,email',
            'phone_no' => 'required|string|max:20',
            'password' => 'required|min:6',
            'role' => 'nullable|in:Attendee,Gate Staff,Admin'
        ]);

        $userId = DB::table('USER')->insertGetId([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone_no' => $request->phone_no,
            'password_hash' => Hash::make($request->password),
            'role' => $request->role ?? 'Attendee',
            'created_at' => now()
        ]);

        return response()->json(['status' => 'success', 'user_id' => $userId]);
    }

    public function login(Request $request)
    {
        $user = \App\Models\User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password_hash)) {
            Auth::login($user);
            return response()->json(['status' => 'success', 'user' => $user]);
        }

        return response()->json(['status' => 'error', 'message' => 'Emel atau kata laluan salah.'], 401);
    }

    public function verifyOrganizer(Request $request, $organizerId)
    {
        $request->validate(['verification_status' => 'required|in:Verified,Rejected']);

        DB::table('ORGANIZER')
            ->where('organizer_id', $organizerId)
            ->update(['verification_status' => $request->verification_status]);

        return response()->json(['status' => 'success', 'message' => 'Status organizer dikemas kini.']);
    }
}