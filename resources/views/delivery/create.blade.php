@extends('dashboard')
@section('title', 'New Delivery')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>New Delivery</h1>
        <p>Dispatch an order to the buyer</p>
    </div>
    <a href="{{ route('delivery.index') }}" class="btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card card-body-pad">
            <form action="{{ route('delivery.store') }}" method="POST">
                @csrf

                <div class="form-section-title">Delivery Details</div>

                <div class="mb-3">
                    <label class="form-label">Order to Deliver</label>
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
                    <div class="form-hint">Only Stocked orders are shown.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Handled By</label>
                    <select name="employee_id" class="form-select" required>
                        <option value="">-- Select Employee --</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->employee_id }}">
                                {{ $employee->first_name }} {{ $employee->last_name }}
                                — {{ $employee->role }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Delivery Date</label>
                    <input type="date" name="delivery_date"
                           class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="alert-strip info mb-4">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>
                        Delivery will be set to <strong>Dispatched</strong> automatically.
                        Mark as Delivered from the deliveries list once it arrives.
                    </span>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary">
                        <i class="bi bi-truck"></i> Dispatch Delivery
                    </button>
                    <a href="{{ route('delivery.index') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="info-panel">
            <div class="info-panel-title">Delivery Flow</div>
            <div class="info-row">
                <span class="label">Step 1</span>
                <span class="value">Select order and dispatch</span>
            </div>
            <div class="info-row">
                <span class="label">Status</span>
                <span class="value">Dispatched (auto)</span>
            </div>
            <div class="info-row">
                <span class="label">Step 2</span>
                <span class="value">Mark as Delivered when received</span>
            </div>
            <div class="info-row">
                <span class="label">Step 3</span>
                <span class="value">Finish order and record payment</span>
            </div>
        </div>
    </div>
</div>
@endsection