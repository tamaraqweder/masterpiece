<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TimeSlotController;
use App\Http\Controllers\Admin\BookingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Manage Users
        Route::get('/users', [UserController::class, 'index']);

        // Delete User
        Route::delete('/users/{id}', [UserController::class, 'destroy']);

        Route::get('/time-slots', [TimeSlotController::class, 'index']);

Route::post('/time-slots', [TimeSlotController::class, 'store']);

Route::get('/time-slots/{id}', [TimeSlotController::class, 'show']);

Route::put('/time-slots/{id}', [TimeSlotController::class, 'update']);

Route::delete('/time-slots/{id}', [TimeSlotController::class, 'destroy']);


// Manage Bookings

Route::get('/bookings', [BookingController::class, 'index']);

Route::get('/bookings/{id}', [BookingController::class, 'show']);

Route::patch('/bookings/{id}/cancel', [BookingController::class, 'cancel']);

    });