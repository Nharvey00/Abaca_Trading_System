<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\Employee;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index()
    {
        $deliveries = Delivery::with(['order', 'order.customer', 'employee'])->get();
        return view('delivery.index', compact('deliveries'));
    }

    public function create()
    {
        $orders    = Order::where('status', 'Stocked')->get();
        $employees = Employee::all();
        $selectedOrderId = request('order_id');
        return view('delivery.create', compact('orders', 'employees', 'selectedOrderId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'      => 'required|exists:orders,order_id',
            'employee_id'   => 'required|exists:employees,employee_id',
            'delivery_date' => 'required|date',
        ]);

        // Auto set to Dispatched
        Delivery::create([
            'order_id'      => $request->order_id,
            'employee_id'   => $request->employee_id,
            'delivery_date' => $request->delivery_date,
            'status'        => 'Dispatched',
        ]);

        return redirect()->route('delivery.index')
                         ->with('success', 'Delivery dispatched successfully.');
    }

    public function finish(Delivery $delivery)
    {
        // Mark delivery as Delivered
        $delivery->status = 'Delivered';
        $delivery->save();

        // Update order status
        $order = Order::find($delivery->order_id);
        $order->status = 'Delivered';
        $order->save();

        return redirect()->route('order.index')
                         ->with('success', 'Delivery marked as completed. You can now record payment.');
    }

    public function edit(Delivery $delivery)
    {
        $orders    = Order::all();
        $employees = Employee::all();
        return view('delivery.edit', compact('delivery', 'orders', 'employees'));
    }

    public function update(Request $request, Delivery $delivery)
    {
        $request->validate([
            'order_id'      => 'required|exists:orders,order_id',
            'employee_id'   => 'required|exists:employees,employee_id',
            'delivery_date' => 'required|date',
            'status'        => 'required|in:Dispatched,Delivered',
        ]);

        $oldStatus = $delivery->status;
        $delivery->update($request->all());

        if ($request->status == 'Delivered' && $oldStatus != 'Delivered') {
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