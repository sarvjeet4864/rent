<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Room;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TenantController extends Controller
{
    /**
     * Display a listing of tenants
     */
    public function index()
    {
        $tenants = Tenant::with(['room', 'rentPayments'])->get();

        return Inertia::render('Tenants', [
            'tenants' => $tenants,
        ]);
    }

    /**
     * Show the form for creating a new tenant
     */
    public function create()
    {
        return Inertia::render('Tenants/Create', [
            'rooms' => Room::all(),
        ]);
    }

    /**
     * Store a newly created tenant
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id'      => 'required|exists:rooms,id',
            'name'         => 'required|string|max:255',
            'phone'        => 'required|string|max:20',
            'address'      => 'nullable|string',
            'move_in_date' => 'required|date',
        ]);

        Tenant::create($validated);

        return redirect()
            ->route('tenants.index')
            ->with('success', 'Tenant created successfully.');
    }

    /**
     * Display a single tenant
     */
    public function show(Tenant $tenant)
    {
        $tenant->load(['room', 'rentPayments']);

        return Inertia::render('Tenants/Show', [
            'tenant' => $tenant,
        ]);
    }

    /**
     * Show the form for editing a tenant
     */
    public function edit(Tenant $tenant)
    {
        return Inertia::render('Tenants/Edit', [
            'tenant' => $tenant,
            'rooms'  => Room::all(),
        ]);
    }

    /**
     * Update a tenant
     */
    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'room_id'      => 'required|exists:rooms,id',
            'name'         => 'required|string|max:255',
            'phone'        => 'required|string|max:20',
            'address'      => 'nullable|string',
            'move_in_date' => 'required|date',
        ]);

        $tenant->update($validated);

        return redirect()
            ->route('tenants.index')
            ->with('success', 'Tenant updated successfully.');
    }

    /**
     * Remove a tenant
     */
    public function destroy(Tenant $tenant)
    {
        $tenant->delete();

        return redirect()
            ->route('tenants.index')
            ->with('success', 'Tenant deleted successfully.');
    }
}
