<?php

namespace App\Http\Controllers;

use App\Models\Furniture;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FurnitureController extends Controller
{
    public function index()
    {
        $furnitures = Furniture::all();
        // return view('Furnitures', compact('furnitures'));
        return Inertia::render('Furnitures', [
            'furnitures' => $furnitures
            ]);
    }

    public function create()
    {
        return Inertia::render('FurnituresCreate');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:' . implode(',', Furniture::types()),
            'quantity' => 'required|integer|min:1',
            'price' => 'nullable|numeric',
            'room_id' => 'required|exists:rooms,id',
        ]);

        Furniture::create($request->all());
        return redirect()->route('furnitures.create')->with('success', 'Furniture added successfully.');
    }

    public function show(Furniture $furniture)
    {
        return view('furnitures.show', compact('furniture'));
    }

    public function edit(Furniture $furniture)
    {
        return view('furnitures.edit', compact('furniture'));
    }

    public function update(Request $request, Furniture $furniture)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:' . implode(',', Furniture::types()),
            'quantity' => 'required|integer|min:1',
            'price' => 'nullable|numeric',
            'room_id' => 'required|exists:rooms,id',
        ]);

        $furniture->update($request->all());
        return redirect()->route('furnitures.index')->with('success', 'Furniture updated successfully.');
    }

    public function destroy(Furniture $furniture)
    {
        $furniture->delete();
        return redirect()->route('furnitures.index')->with('success', 'Furniture deleted successfully.');
    }
}
