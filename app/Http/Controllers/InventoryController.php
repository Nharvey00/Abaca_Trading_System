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
            'abaca_type'       => 'required|string|max:100',
            'current_stock_kg' => 'required|numeric|min:0',
        ]);

        Inventory::create($request->all());
        return redirect()->route('inventory.index')
                         ->with('success', 'Inventory record added successfully.');
    }

    public function edit(Inventory $inventory)
    {
        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
{
    $request->validate([
        'abaca_type' => 'required|string|max:100',
    ]);

    $inventory->update($request->only('abaca_type'));
    return redirect()->route('inventory.index')
                     ->with('success', 'Inventory record updated successfully.');
}

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventory.index')
                         ->with('success', 'Inventory record deleted successfully.');
    }
}
