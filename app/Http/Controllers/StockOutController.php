<?php

namespace App\Http\Controllers;

use App\Models\StockOut;
use App\Models\Inventory;
use App\Models\Employee;
use Illuminate\Http\Request;

class StockOutController extends Controller
{
    public function index()
    {
        $stockOuts   = StockOut::with(['inventory', 'employee'])->get();
        $inventories = \App\Models\Inventory::all();
        return view('stock_out.index', compact('stockOuts', 'inventories'));
    }

    public function create()
    {
        $inventories = Inventory::all();
        $employees = Employee::all();
        return view('stock_out.create', compact('inventories', 'employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'inventory_id' => 'required|exists:inventory,inventory_id',
            'employee_id'  => 'required|exists:employees,employee_id',
            'quantity_kg'  => 'required|numeric|min:0',
            'reason'       => 'required|string',
            'date'         => 'required|date',
        ]);

        StockOut::create($request->all());
        return redirect()->route('stock_out.index')
                         ->with('success', 'Stock-Out recorded successfully.');
    }

    public function edit(StockOut $stockOut)
    {
        $inventories = Inventory::all();
        $employees = Employee::all();
        return view('stock_out.edit', compact('stockOut', 'inventories', 'employees'));
    }

    public function update(Request $request, StockOut $stockOut)
    {
        $request->validate([
            'inventory_id' => 'required|exists:inventory,inventory_id',
            'employee_id'  => 'required|exists:employees,employee_id',
            'quantity_kg'  => 'required|numeric|min:0',
            'reason'       => 'required|string',
            'date'         => 'required|date',
        ]);

        $stockOut->update($request->all());
        return redirect()->route('stock_out.index')
                         ->with('success', 'Stock-Out updated successfully.');
    }

    public function destroy(StockOut $stockOut)
    {
        $stockOut->delete();
        return redirect()->route('stock_out.index')
                         ->with('success', 'Stock-Out deleted successfully.');
    }
}