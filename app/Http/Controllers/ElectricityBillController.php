<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ElectricityBill;
use App\Models\Room;
use Inertia\Inertia;

class ElectricityBillController extends Controller
{
    // Bills List
    public function index()
    {
        $bills = ElectricityBill::with('room')
                    ->orderBy('month', 'desc')
                    ->get();

        // return view('ElectricityBills', compact('bills'));
        return Inertia::render('ElectricityBills', [
            'electricitybills' => $bills,
        ]);
    }

    public function create()
    {
        // Only occupied rooms
        $rooms = Room::where('is_occupied', true)->get();
        return view('electricity_bills.create', compact('rooms'));
    }

    // Store New Bill
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'previous_reading' => 'required|integer',
            'current_reading' => 'required|integer|gte:previous_reading',
            'unit_rate' => 'required|numeric|min:0',
            'month' => 'required|string'
        ]);

        $amount = ElectricityBill::calculationAmount(
            $request->previous_reading,
            $request->current_reading,
            $request->unit_rate
        );

        ElectricityBill::create([
            'room_id' => $request->room_id,
            'previous_reading' => $request->previous_reading,
            'current_reading' => $request->current_reading,
            'unit_rate' => $request->unit_rate,
            'amount' => $amount,
            'month' => $request->month,
        ]);

        return redirect()
            ->route('electricity-bills.index')
            ->with('success', 'Electricity bill generated successfully.');
    }
}
