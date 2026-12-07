<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

// Auth & Verification
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::patch('/admin/organizers/{id}/verify', [AuthController::class, 'verifyOrganizer']);

// Events & Catalog
Route::get('/events', [EventController::class, 'index']);
Route::post('/organizer/events', [EventController::class, 'store']);
Route::patch('/events/{id}/status', [EventController::class, 'updateStatus']);

// Atomic Checkout & QR Check-In
Route::post('/checkout', [BookingController::class, 'checkout']);
Route::post('/gate/check-in', [CheckInController::class, 'verifyTicket']);

// Reporting
Route::get('/reports/events/{id}', [ReportController::class, 'eventSummary']);