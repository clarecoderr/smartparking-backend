<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\ParkingSlot;
use Illuminate\Http\Request;

class SlotController extends Controller
{
    /**
     * Display a listing of all slots for the Admin.
     */
    public function index()
    {
        return response()->json(ParkingSlot::all());
    }

    /**
     * Store a newly created slot in the database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'slot_number' => 'required|string|unique:parking_slots,slot_number',
            'slot_type' => 'required|in:standard,disabled,VIP',
            'hourly_rate' => 'required|numeric',
            'location_description' => 'nullable|string',
        ]);

        // New slots are created as 'available' by default
        $validated['status'] = 'available';
        $validated['is_active'] = true;

        $slot = ParkingSlot::create($validated);

        return response()->json([
            'message' => 'New parking slot created successfully',
            'slot' => $slot
        ], 201);
    }

    /**
     * Remove the specified slot (Admin only).[cite: 1]
     */
    public function destroy($id)
    {
        $slot = ParkingSlot::findOrFail($id);
        $slot->delete();

        return response()->json(['message' => 'Slot deleted successfully']);
    }
}