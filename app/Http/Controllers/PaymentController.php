<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['order', 'order.customer'])->get();
        return view('payment.index', compact('payments'));
    }

    public function create()
    {
        $orders = Order::where('status', 'Delivered')->get();
        $selectedOrderId = request('order_id');
        return view('payment.create', compact('orders', 'selectedOrderId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'       => 'required|exists:orders,order_id',
            'amount_paid'    => 'required|numeric|min:0',
            'payment_date'   => 'required|date',
            'payment_method' => 'required|in:Cash,Bank Transfer',
        ]);

        Payment::create($request->all());

        // Update order status to Paid
        $order = Order::find($request->order_id);
        $order->status = 'Paid';
        $order->save();

        return redirect()->route('payment.index')
                         ->with('success', 'Payment recorded successfully.');
    }

    public function edit(Payment $payment)
    {
        $orders = Order::all();
        return view('payment.edit', compact('payment', 'orders'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'order_id'       => 'required|exists:orders,order_id',
            'amount_paid'    => 'required|numeric|min:0',
            'payment_date'   => 'required|date',
            'payment_method' => 'required|in:Cash,Bank Transfer',
        ]);

        $payment->update($request->all());
        return redirect()->route('payment.index')
                         ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payment.index')
                         ->with('success', 'Payment deleted successfully.');
    }
}