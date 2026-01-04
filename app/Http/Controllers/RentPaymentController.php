<?php

namespace App\Http\Controllers;

use App\Models\RentPayment;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RentPaymentController extends Controller
{
    /**
     * Display a listing of rent payments
     */
    public function index()
    {
        $payments = RentPayment::with('tenant')
            ->latest()
            ->get();

        return Inertia::render('RentPayments', [
            'rentpayments' => $payments,
        ]);
    }

    /**
     * Show the form for creating a new rent payment
     */
    public function create()
    {
        return Inertia::render('RentPayments/Create', [
            'tenants' => Tenant::all(), // For tenant selection dropdown
        ]);
    }

    /**
     * Store a newly created rent payment
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id'    => 'required|exists:tenants,id',
            'amount'       => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_mode' => 'required|string|max:50',
        ]);

        RentPayment::create($validated);

        return redirect()->route('rent-payments.index')
            ->with('success', 'Rent payment recorded successfully.');
    }

    /**
     * Display a single rent payment
     */
    public function show(RentPayment $rentPayment)
    {
        $rentPayment->load('tenant');

        return Inertia::render('RentPayments/Show', [
            'payment' => $rentPayment,
        ]);
    }

    /**
     * Show the form for editing a rent payment
     */
    public function edit(RentPayment $rentPayment)
    {
        return Inertia::render('RentPayments/Edit', [
            'payment' => $rentPayment,
            'tenants' => Tenant::all(),
        ]);
    }

    /**
     * Update a rent payment
     */
    public function update(Request $request, RentPayment $rentPayment)
    {
        $validated = $request->validate([
            'tenant_id'    => 'required|exists:tenants,id',
            'amount'       => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_mode' => 'required|string|max:50',
        ]);

        $rentPayment->update($validated);

        return redirect()->route('rent-payments.index')
            ->with('success', 'Rent payment updated successfully.');
    }

    /**
     * Remove a rent payment
     */
    public function destroy(RentPayment $rentPayment)
    {
        $rentPayment->delete();

        return redirect()->route('rent-payments.index')
            ->with('success', 'Rent payment deleted successfully.');
    }
}
