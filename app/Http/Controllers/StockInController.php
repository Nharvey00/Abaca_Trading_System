<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\Supplier;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Employee;
use Illuminate\Http\Request;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with(['supplier', 'inventory', 'order', 'employee'])->get();
        return view('stock_in.index', compact('stockIns'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $inventories = Inventory::all();
        $orders = Order::where('status', 'Pending')->get();
        $employees = Employee::all();
        return view('stock_in.create', compact('suppliers', 'inventories', 'orders', 'employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'     => 'required|exists:orders,order_id',
            'supplier_id'  => 'required|exists:suppliers,supplier_id',
            'inventory_id' => 'required|exists:inventory,inventory_id',
            'employee_id'  => 'nullable|exists:employees,employee_id',
            'quantity_kg'  => 'required|numeric|min:0',
            'cost_per_kg'  => 'required|numeric|min:0',
            'date_received'=> 'required|date',
        ]);

        StockIn::create($request->all());

        // Update order status to Stocked
        $order = Order::find($request->order_id);
        $order->status = 'Stocked';
        $order->save();

        return redirect()->route('stock_in.index')
                         ->with('success', 'Stock-In recorded successfully.');
    }

    public function edit(StockIn $stockIn)
    {
        $suppliers = Supplier::all();
        $inventories = Inventory::all();
        $orders = Order::all();
        $employees = Employee::all();
        return view('stock_in.edit', compact('stockIn', 'suppliers', 'inventories', 'orders', 'employees'));
    }

    public function update(Request $request, StockIn $stockIn)
    {
        $request->validate([
            'order_id'     => 'required|exists:orders,order_id',
            'supplier_id'  => 'required|exists:suppliers,supplier_id',
            'inventory_id' => 'required|exists:inventory,inventory_id',
            'employee_id'  => 'nullable|exists:employees,employee_id',
            'quantity_kg'  => 'required|numeric|min:0',
            'cost_per_kg'  => 'required|numeric|min:0',
            'date_received'=> 'required|date',
        ]);

        $stockIn->update($request->all());
        return redirect()->route('stock_in.index')
                         ->with('success', 'Stock-In updated successfully.');
    }

    public function destroy(StockIn $stockIn)
    {
        $stockIn->delete();
        return redirect()->route('stock_in.index')
                         ->with('success', 'Stock-In deleted successfully.');
    }
}