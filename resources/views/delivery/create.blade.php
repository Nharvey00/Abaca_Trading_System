@extends('dashboard')
@section('title', 'Add Delivery')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Add Delivery</h4>
        <div class="text-muted" style="font-size:0.85rem;">Record a delivery to the buyer</div>
    </div>
    <a href="{{ route('order.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Orders
    </a>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card-box">
            <form action="{{ route('delivery.store') }}" method="POST">
                @csrf

                <div class="section-divider">Delivery Details</div>

                <div class="mb-3">
                    <label class="form-label">Order</label>
                    <select name="order_id" class="form-select" required>
                        <option value="">-- Select Order --</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->order_id }}"
                                {{ isset($selectedOrderId) && $selectedOrderId == $order->order_id ? 'selected' : '' }}>
                                Order #{{ $order->order_id }} —
                                {{ $order->customer->first_name }} {{ $order->customer->last_name }} —
                                {{ $order->abaca_type }} —
                                {{ number_format($order->quantity_kg, 2) }}kg
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Only Stocked orders are shown.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Employee</label>
                    <select name="employee_id" class="form-select" required>
                        <option value="">-- Select Employee --</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->employee_id }}">
                                {{ $employee->first_name }} {{ $employee->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Delivery Date</label>
                    <input type="date" name="delivery_date"
                           class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Pending">Pending</option>
                        <option value="Dispatched">Dispatched</option>
                        <option value="Delivered">Delivered</option>
                    </select>
                    <small class="text-muted">
                        Setting status to <strong>Delivered</strong> will automatically
                        deduct stock from inventory.
                    </small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-check-lg me-1"></i> Save Delivery
                    </button>
                    <a href="{{ route('order.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card-box">
            <div class="card-box-title">How Delivery Works</div>
            <div class="alert-item info mb-2">
                <i class="bi bi-info-circle-fill"></i>
                <span>Select the order you want to deliver to the buyer.</span>
            </div>
            <div class="alert-item info mb-2">
                <i class="bi bi-info-circle-fill"></i>
                <span>Only orders with status <strong>Stocked</strong> can be delivered.</span>
            </div>
            <div class="alert-item warning mb-2">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>Once status is set to <strong>Delivered</strong>, inventory is automatically deducted.</span>
            </div>
            <div class="alert-item info">
                <i class="bi bi-info-circle-fill"></i>
                <span>After delivery, the order status updates to <strong>Delivered</strong>.</span>
            </div>
        </div>
    </div>
</div>
@endsection