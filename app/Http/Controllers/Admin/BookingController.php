<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Display Bookings

    public function index(Request $request)
    {
        $sortDirection = $request->input('sortDirection', 'desc');

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $bookings = Booking::with(['user', 'timeSlot'])
            ->orderBy('created_at', $sortDirection)
            ->orderBy('id', $sortDirection);


        // Search

        if ($request->filled('search')) {

            $search = $request->search;

            $bookings->where(function ($booking) use ($search) {

                $booking->where('booking_number', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($user) use ($search) {

                        $user->where('name', 'like', '%' . $search . '%');

                    });
            });
        }


        // Status Filter

        if ($request->filled('status')) {

            $bookings->where('status', $request->status);
        }


        // Date Filter

        if ($request->filled('date')) {

            $bookings->whereHas('timeSlot', function ($slot) use ($request) {

                $slot->whereDate('start_at', $request->date);

            });
        }


        // Pagination

        $bookings = $bookings->paginate(5);

        return response()->json($bookings, 200);
    }


    // Show Booking Details

    public function show($id)
    {
        $booking = Booking::with([
            'user',
            'timeSlot',
            'bookingTickets',
            'payments'
        ])->findOrFail($id);

        return response()->json($booking, 200);
    }


    // Cancel Booking

    public function cancel($id)
    {
        $booking = Booking::findOrFail($id);


        // Check Booking Status

        if (!in_array($booking->status, ['confirmed', 'waiting'])) {

            return response()->json([
                'message' => 'This booking cannot be cancelled.'
            ], 422);
        }


        // Cancel Booking

        $booking->update([
            'status' => 'cancelled',
            'cancellation_time' => now(),
        ]);

        return response()->json([
            'message' => 'Booking cancelled successfully.',
            'booking' => $booking
        ], 200);
    }
}