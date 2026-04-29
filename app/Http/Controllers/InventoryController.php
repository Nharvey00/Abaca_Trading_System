<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::all();
        return view('inventory.index', compact('inventories'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'abaca_type' => 'required|string|max:100|unique:inventory,abaca_type',
        ]);

        Inventory::create([
            'abaca_type'       => $request->abaca_type,
            'current_stock_kg' => 0.00,
            'last_updated'     => now(),
        ]);

        return redirect()->route('inventory.index')
                         ->with('success', 'Abaca type added successfully.');
    }

    public function edit(Inventory $inventory)
    {
        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'abaca_type' => 'required|string|max:100|unique:inventory,abaca_type,' . $inventory->inventory_id . ',inventory_id',
        ]);

        $inventory->update(['abaca_type' => $request->abaca_type]);

        return redirect()->route('inventory.index')
                         ->with('success', 'Abaca type updated successfully.');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventory.index')
                         ->with('success', 'Abaca type deleted successfully.');
    }
}