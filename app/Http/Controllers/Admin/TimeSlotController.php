<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TimeSlot;
use Illuminate\Http\Request;

class TimeSlotController extends Controller
{
    // Display Time Slots

    public function index(Request $request)
{
    $sortDirection = $request->input('sortDirection', 'desc');

    if (!in_array($sortDirection, ['asc', 'desc'])) {
        $sortDirection = 'desc';
    }

    $timeSlots = TimeSlot::orderBy('created_at', $sortDirection)
        ->orderBy('id', $sortDirection);

    if ($request->filled('date')) {
        $timeSlots->whereDate('start_at', $request->date);
    }

    if ($request->filled('status')) {
        $timeSlots->where('status', $request->status);
    }

    $timeSlots = $timeSlots->paginate(5);

    return response()->json($timeSlots, 200);
}

    // Add Time Slot

    public function store(Request $request)
    {
        $validated = $request->validate([
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,closed',
        ]);

        $timeSlot = TimeSlot::create($validated);

        return response()->json($timeSlot, 201);
    }


    // Show Time Slot

    public function show($id)
    {
        $timeSlot = TimeSlot::findOrFail($id);

        return response()->json($timeSlot, 200);
    }


    // Update Time Slot

    public function update(Request $request, $id)
    {
        $timeSlot = TimeSlot::findOrFail($id);

        $validated = $request->validate([
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,closed',
        ]);

        $timeSlot->update($validated);

        return response()->json($timeSlot, 200);
    }


    // Delete Time Slot

    public function destroy($id)
    {
        $timeSlot = TimeSlot::findOrFail($id);

        if ($timeSlot->bookings()->exists()) {
            return response()->json([
                'message' => 'Cannot delete a time slot with bookings.'
            ], 422);
        }

        $timeSlot->delete();

        return response()->json([
            'message' => 'Time slot deleted successfully.'
        ], 200);
    }
}