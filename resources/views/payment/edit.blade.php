@extends('dashboard')
@section('title', 'Edit Payment')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Edit Payment #{{ $payment->payment_id }}</h4>
        <div class="text-muted" style="font-size:0.85rem;">Update payment record</div>
    </div>
    <a href="{{ route('payment.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card-box">
            <form action="{{ route('payment.update', $payment->payment_id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="section-divider">Payment Details</div>
                <div class="mb-3">
                    <label class="form-label">Order</label>
                    <select name="order_id" class="form-select" required>
                        @foreach($orders as $order)
                            <option value="{{ $order->order_id }}"
                                {{ $payment->order_id == $order->order_id ? 'selected' : '' }}>
                                Order #{{ $order->order_id }} —
                                {{ $order->customer->first_name }} {{ $order->customer->last_name }} —
                                ₱{{ number_format($order->total_amount, 2) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Amount Paid (₱)</label>
                    <input type="number" step="0.01" name="amount_paid"
                           class="form-control" value="{{ $payment->amount_paid }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Payment Date</label>
                    <input type="date" name="payment_date"
                           class="form-control" value="{{ $payment->payment_date }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="Cash"          {{ $payment->payment_method == 'Cash'          ? 'selected' : '' }}>Cash</option>
                        <option value="Bank Transfer" {{ $payment->payment_method == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-check-lg me-1"></i> Update Payment
                    </button>
                    <a href="{{ route('payment.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card-box">
            <div class="card-box-title">Payment Info</div>
            <div class="mb-2" style="font-size:0.85rem;">
                <span class="text-muted">Order:</span>
                <strong>#{{ $payment->order->order_id }}</strong>
            </div>
            <div class="mb-2" style="font-size:0.85rem;">
                <span class="text-muted">Customer:</span>
                <strong>{{ $payment->order->customer->first_name }} {{ $payment->order->customer->last_name }}</strong>
            </div>
            <div style="font-size:0.85rem;">
                <span class="text-muted">Order Total:</span>
                <strong>₱{{ number_format($payment->order->total_amount, 2) }}</strong>
            </div>
        </div>
    </div>
</div>
@endsection