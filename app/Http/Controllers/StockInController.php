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
        $stockIns    = StockIn::with(['supplier', 'inventory', 'order', 'employee'])->get();
        $inventories = Inventory::all();
        return view('stock_in.index', compact('stockIns', 'inventories'));
    }

    public function create()
    {
        $inventories = Inventory::all();
        $orders      = Order::where('status', 'Pending')->get();
        $employees   = Employee::all();
        $suppliers   = Supplier::all();
        return view('stock_in.create', compact('inventories', 'orders', 'employees', 'suppliers'));
    }

    public function store(Request $request)
    {
        // Validate stock-in fields always
        $request->validate([
            'order_id'      => 'required|exists:orders,order_id',
            'inventory_id'  => 'required|exists:inventory,inventory_id',
            'employee_id'   => 'nullable|exists:employees,employee_id',
            'quantity_kg'   => 'required|numeric|min:0',
            'cost_per_kg'   => 'required|numeric|min:0',
            'date_received' => 'required|date|before_or_equal:today',
        ]);

        // Handle supplier
        if ($request->filled('existing_supplier_id')) {
            $supplierId = $request->existing_supplier_id;
        } else {
            $request->validate([
                'first_name'     => 'required|string|max:100',
                'last_name'      => 'required|string|max:100',
                'contact_number' => 'required|string|max:20',
                'address'        => 'required|string',
            ]);

            $supplier = Supplier::create([
                'first_name'     => $request->first_name,
                'middle_name'    => $request->middle_name,
                'last_name'      => $request->last_name,
                'contact_number' => $request->contact_number,
                'address'        => $request->address,
            ]);

            $supplierId = $supplier->supplier_id;
        }

        // Create stock-in
        StockIn::create([
            'order_id'      => $request->order_id,
            'supplier_id'   => $supplierId,
            'inventory_id'  => $request->inventory_id,
            'employee_id'   => $request->employee_id,
            'quantity_kg'   => $request->quantity_kg,
            'cost_per_kg'   => $request->cost_per_kg,
            'date_received' => $request->date_received,
            'status'        => 'Pending',
        ]);

        // Check total received vs order quantity
        $order        = Order::find($request->order_id);
        $totalStocked = StockIn::where('order_id', $order->order_id)
                               ->where('status', 'Received')
                               ->sum('quantity_kg');

        if ($totalStocked >= $order->quantity_kg) {
            $order->status = 'Stocked';
            $order->save();
        }

        return redirect()->route('stock_in.index')
                         ->with('success', 'Stock-In recorded successfully.');
    }

    public function edit(StockIn $stockIn)
    {
        $inventories = Inventory::all();
        $orders      = Order::all();
        $employees   = Employee::all();
        return view('stock_in.edit', compact('stockIn', 'inventories', 'orders', 'employees'));
    }

    public function update(Request $request, StockIn $stockIn)
    {
        $request->validate([
            'order_id'      => 'required|exists:orders,order_id',
            'inventory_id'  => 'required|exists:inventory,inventory_id',
            'employee_id'   => 'nullable|exists:employees,employee_id',
            'quantity_kg'   => 'required|numeric|min:0',
            'cost_per_kg'   => 'required|numeric|min:0',
            'date_received' => 'required|date|before_or_equal:today',
        ]);

        $stockIn->update([
            'order_id'      => $request->order_id,
            'inventory_id'  => $request->inventory_id,
            'employee_id'   => $request->employee_id,
            'quantity_kg'   => $request->quantity_kg,
            'cost_per_kg'   => $request->cost_per_kg,
            'date_received' => $request->date_received,
        ]);

        return redirect()->route('stock_in.index')
                         ->with('success', 'Stock-In updated successfully.');
    }

    public function destroy(StockIn $stockIn)
    {
        $stockIn->delete();
        return redirect()->route('stock_in.index')
                         ->with('success', 'Stock-In deleted successfully.');
    }

    public function receive(StockIn $stockIn)
    {
        if ($stockIn->status === 'Received') {
            return redirect()->route('stock_in.index')
                             ->with('error', 'This stock-in is already received.');
        }

        // Update inventory
        $inventory = Inventory::find($stockIn->inventory_id);
        $inventory->current_stock_kg += $stockIn->quantity_kg;
        $inventory->last_updated = now();
        $inventory->save();

        // Mark as received
        $stockIn->status = 'Received';
        $stockIn->save();

        // Check if order is fully stocked
        $order        = Order::find($stockIn->order_id);
        $totalReceived = StockIn::where('order_id', $order->order_id)
                                ->where('status', 'Received')
                                ->sum('quantity_kg');

        if ($totalReceived >= $order->quantity_kg) {
            $order->status = 'Stocked';
            $order->save();
        }

        return redirect()->route('stock_in.index')
                         ->with('success', 'Stock-In marked as received. Inventory updated.');
    }
}