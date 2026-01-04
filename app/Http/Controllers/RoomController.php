<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RoomController extends Controller
{
    // Display a listing of rooms
    public function index()
    {
        $rooms = Room::with(['tenant', 'furniture', 'rentPayments'])->get();

        return Inertia::render('Rooms', [
            'rooms' => $rooms
        ]);
    }

    // Show the form for creating a new room
    public function create()
    {
        return Inertia::render('RoomsCreate');
    }

    // Store a newly created room
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number'  => 'required|string|unique:rooms,room_number',
            'rent'         => 'required|numeric',
            'meter_number' => 'nullable|string',
            'is_occupied'  => 'boolean',
        ]);

        Room::create($validated);

        return redirect()
            ->route('rooms')
            ->with('success', 'Room created successfully.');
    }

    // Show a single room
    public function show(Room $room)
    {
        $room->load(['tenant', 'furniture', 'rentPayments']);

        return Inertia::render('Rooms/Show', [
            'room' => $room
        ]);
    }

    // Show the form for editing a room
    public function edit(Room $room)
    {
        return Inertia::render('Rooms/Edit', [
            'room' => $room
        ]);
    }

    // Update a room
    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_number'  => 'required|string|unique:rooms,room_number,' . $room->id,
            'rent'         => 'required|numeric',
            'meter_number' => 'nullable|string',
            'is_occupied'  => 'boolean',
        ]);

        $room->update($validated);

        return redirect()
            ->route('rooms')
            ->with('success', 'Room updated successfully.');
    }

    // Delete a room
    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()
            ->route('rooms')
            ->with('success', 'Room deleted successfully.');
    }
}
