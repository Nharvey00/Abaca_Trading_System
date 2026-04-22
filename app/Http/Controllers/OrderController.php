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
        $orders = Order::with(['customer', 'employee'])->get();
        return view('order.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();
        $employees = Employee::all();
        return view('order.create', compact('customers', 'employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'  => 'required|exists:customers,customer_id',
            'employee_id'  => 'required|exists:employees,employee_id',
            'order_date'   => 'required|date',
            'abaca_type'   => 'required|string|max:100',
            'quantity_kg'  => 'required|numeric|min:0',
            'price_per_kg' => 'required|numeric|min:0',
        ]);

        $data = $request->all();
        $data['total_amount'] = $request->quantity_kg * $request->price_per_kg;
        $data['status'] = 'Pending';

        Order::create($data);
        return redirect()->route('order.index')
                         ->with('success', 'Order created successfully.');
    }

    public function edit(Order $order)
    {
        $customers = Customer::all();
        $employees = Employee::all();
        return view('order.edit', compact('order', 'customers', 'employees'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'customer_id'  => 'required|exists:customers,customer_id',
            'employee_id'  => 'required|exists:employees,employee_id',
            'order_date'   => 'required|date',
            'abaca_type'   => 'required|string|max:100',
            'quantity_kg'  => 'required|numeric|min:0',
            'price_per_kg' => 'required|numeric|min:0',
            'status'       => 'required|in:Pending,Stocked,Delivered,Paid',
        ]);

        $data = $request->all();
        $data['total_amount'] = $request->quantity_kg * $request->price_per_kg;

        $order->update($data);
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