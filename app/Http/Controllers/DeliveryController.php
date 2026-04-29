<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\Employee;
use App\Models\Inventory;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index()
    {
        $deliveries = Delivery::with(['order', 'employee'])->get();
        return view('delivery.index', compact('deliveries'));
    }

    public function create()
    {
        $orders = Order::where('status', 'Stocked')->get();
        $employees = Employee::all();
        $selectedOrderId = request('order_id'); // reads from URL
        return view('delivery.create', compact('orders', 'employees', 'selectedOrderId'));
    }   

    public function store(Request $request)
    {
        $request->validate([
            'order_id'      => 'required|exists:orders,order_id',
            'employee_id'   => 'required|exists:employees,employee_id',
            'delivery_date' => 'required|date',
            'status'        => 'required|in:Pending,Dispatched,Delivered',
        ]);

        $delivery = Delivery::create($request->all());

        // If status is Delivered, update order status
        // and deduct from inventory via trigger
        if ($request->status == 'Delivered') {
            $order = Order::find($request->order_id);
            $order->status = 'Delivered';
            $order->save();
        }

        return redirect()->route('delivery.index')
                         ->with('success', 'Delivery recorded successfully.');
    }

    public function edit(Delivery $delivery)
    {
        $orders = Order::all();
        $employees = Employee::all();
        return view('delivery.edit', compact('delivery', 'orders', 'employees'));
    }

    public function update(Request $request, Delivery $delivery)
    {
        $request->validate([
            'order_id'      => 'required|exists:orders,order_id',
            'employee_id'   => 'required|exists:employees,employee_id',
            'delivery_date' => 'required|date',
            'status'        => 'required|in:Pending,Dispatched,Delivered',
        ]);

        $delivery->update($request->all());

        // If status updated to Delivered, update order status
        if ($request->status == 'Delivered') {
            $order = Order::find($request->order_id);
            $order->status = 'Delivered';
            $order->save();
        }

        return redirect()->route('delivery.index')
                         ->with('success', 'Delivery updated successfully.');
    }

    public function destroy(Delivery $delivery)
    {
        $delivery->delete();
        return redirect()->route('delivery.index')
                         ->with('success', 'Delivery deleted successfully.');
    }
}