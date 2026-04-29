@extends('dashboard')
@section('title', 'Edit Delivery')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Edit Delivery #{{ $delivery->delivery_id }}</h4>
        <div class="text-muted" style="font-size:0.85rem;">Update delivery record</div>
    </div>
    <a href="{{ route('delivery.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card-box">
            <form action="{{ route('delivery.update', $delivery->delivery_id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="section-divider">Delivery Details</div>
                <div class="mb-3">
                    <label class="form-label">Order</label>
                    <select name="order_id" class="form-select" required>
                        @foreach($orders as $order)
                            <option value="{{ $order->order_id }}"
                                {{ $delivery->order_id == $order->order_id ? 'selected' : '' }}>
                                Order #{{ $order->order_id }} —
                                {{ $order->customer->first_name }} {{ $order->customer->last_name }} —
                                {{ $order->abaca_type }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Employee</label>
                    <select name="employee_id" class="form-select" required>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->employee_id }}"
                                {{ $delivery->employee_id == $employee->employee_id ? 'selected' : '' }}>
                                {{ $employee->first_name }} {{ $employee->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Delivery Date</label>
                    <input type="date" name="delivery_date" class="form-control"
                           value="{{ $delivery->delivery_date }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Pending"    {{ $delivery->status == 'Pending'    ? 'selected' : '' }}>Pending</option>
                        <option value="Dispatched" {{ $delivery->status == 'Dispatched' ? 'selected' : '' }}>Dispatched</option>
                        <option value="Delivered"  {{ $delivery->status == 'Delivered'  ? 'selected' : '' }}>Delivered</option>
                    </select>
                    <small class="text-muted">
                        Changing to <strong>Delivered</strong> will deduct stock from inventory automatically.
                    </small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-check-lg me-1"></i> Update Delivery
                    </button>
                    <a href="{{ route('delivery.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card-box">
            <div class="card-box-title">Delivery Info</div>
            <div class="mb-2" style="font-size:0.85rem;">
                <span class="text-muted">Order:</span>
                <strong>#{{ $delivery->order->order_id }}</strong>
            </div>
            <div class="mb-2" style="font-size:0.85rem;">
                <span class="text-muted">Customer:</span>
                <strong>{{ $delivery->order->customer->first_name }} {{ $delivery->order->customer->last_name }}</strong>
            </div>
            <div class="mb-2" style="font-size:0.85rem;">
                <span class="text-muted">Abaca Type:</span>
                <strong>{{ $delivery->order->abaca_type }}</strong>
            </div>
            <div style="font-size:0.85rem;">
                <span class="text-muted">Quantity:</span>
                <strong>{{ number_format($delivery->order->quantity_kg, 2) }} kg</strong>
            </div>
        </div>
    </div>
</div>
@endsection