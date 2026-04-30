<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'employee', 'stockIns'])->get();
        return view('order.index', compact('orders'));
    }

    public function create()
    {
        $employees   = Employee::all();
        $customers   = Customer::all();
        $inventories = \App\Models\Inventory::all();
        return view('order.create', compact('employees', 'customers', 'inventories'));
    }

    public function store(Request $request)
    {
        // Validate order fields always
        $request->validate([
            'employee_id'  => 'required|exists:employees,employee_id',
            'order_date'   => 'required|date',
            'abaca_type'   => 'required|string|max:100',
            'quantity_kg'  => 'required|numeric|min:0',
            'price_per_kg' => 'required|numeric|min:0',
        ]);

        // Handle customer
        if ($request->filled('existing_customer_id')) {
            // Use existing customer
            $customerId = $request->existing_customer_id;
        } else {
            // Validate and create new customer
            $request->validate([
                'first_name'     => 'required|string|max:100',
                'last_name'      => 'required|string|max:100',
                'contact_number' => 'required|string|max:20',
                'address'        => 'required|string',
            ]);

            $customer = Customer::create([
                'first_name'     => $request->first_name,
                'middle_name'    => $request->middle_name,
                'last_name'      => $request->last_name,
                'contact_number' => $request->contact_number,
                'address'        => $request->address,
            ]);

            $customerId = $customer->customer_id;
        }

        // Create order
        Order::create([
            'customer_id'  => $customerId,
            'employee_id'  => $request->employee_id,
            'order_date'   => $request->order_date,
            'abaca_type'   => $request->abaca_type,
            'quantity_kg'  => $request->quantity_kg,
            'price_per_kg' => $request->price_per_kg,
            'total_amount' => $request->quantity_kg * $request->price_per_kg,
            'status'       => 'Pending',
        ]);

        return redirect()->route('order.index')
                         ->with('success', 'Order created successfully.');
    }

    public function edit(Order $order)
    {
        $employees = Employee::all();
        return view('order.edit', compact('order', 'employees'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'first_name'     => 'required|string|max:100',
            'middle_name'    => 'nullable|string|max:100',
            'last_name'      => 'required|string|max:100',
            'contact_number' => 'required|string|max:20',
            'address'        => 'required|string',
            'employee_id'    => 'required|exists:employees,employee_id',
            'order_date'     => 'required|date',
            'abaca_type'     => 'required|string|max:100',
            'quantity_kg'    => 'required|numeric|min:0',
            'price_per_kg'   => 'required|numeric|min:0',
            'status'         => 'required|in:Pending,Stocked,Delivered,Paid',
        ]);

        $order->customer->update([
            'first_name'     => $request->first_name,
            'middle_name'    => $request->middle_name,
            'last_name'      => $request->last_name,
            'contact_number' => $request->contact_number,
            'address'        => $request->address,
        ]);

        $order->update([
            'employee_id'  => $request->employee_id,
            'order_date'   => $request->order_date,
            'abaca_type'   => $request->abaca_type,
            'quantity_kg'  => $request->quantity_kg,
            'price_per_kg' => $request->price_per_kg,
            'total_amount' => $request->quantity_kg * $request->price_per_kg,
            'status'       => $request->status,
        ]);

        return redirect()->route('order.index')
                         ->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('order.index')
                         ->with('success', 'Order deleted successfully.');
    }
}