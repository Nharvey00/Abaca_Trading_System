@extends('dashboard')
@section('title', 'Edit Stock-In')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Edit Stock-In #{{ $stockIn->stockin_id }}</h4>
        <div class="text-muted" style="font-size:0.85rem;">Update stock-in record</div>
    </div>
    <a href="{{ route('stock_in.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card-box">
    <form action="{{ route('stock_in.update', $stockIn->stockin_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="section-divider">Supplier Details</div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control"
                       value="{{ $stockIn->supplier->first_name }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Middle Name</label>
                <input type="text" name="middle_name" class="form-control"
                       value="{{ $stockIn->supplier->middle_name }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control"
                       value="{{ $stockIn->supplier->last_name }}" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Contact Number</label>
                <input type="text" name="contact_number" class="form-control"
                       value="{{ $stockIn->supplier->contact_number }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control"
                       value="{{ $stockIn->supplier->address }}" required>
            </div>
        </div>

        <div class="section-divider">Stock-In Details</div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Order</label>
                <select name="order_id" class="form-select" required>
                    @foreach($orders as $order)
                        <option value="{{ $order->order_id }}"
                            {{ $stockIn->order_id == $order->order_id ? 'selected' : '' }}>
                            Order #{{ $order->order_id }} — {{ $order->abaca_type }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Inventory (Abaca Type)</label>
                <select name="inventory_id" class="form-select" required>
                    @foreach($inventories as $inventory)
                        <option value="{{ $inventory->inventory_id }}"
                            {{ $stockIn->inventory_id == $inventory->inventory_id ? 'selected' : '' }}>
                            {{ $inventory->abaca_type }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Quantity (kg)</label>
                <input type="number" step="0.01" name="quantity_kg"
                       class="form-control" value="{{ $stockIn->quantity_kg }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Cost per kg (₱)</label>
                <input type="number" step="0.01" name="cost_per_kg"
                       class="form-control" value="{{ $stockIn->cost_per_kg }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Date Received</label>
                <input type="date" name="date_received"
                       class="form-control" value="{{ $stockIn->date_received }}" required>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-primary-custom">
                <i class="bi bi-check-lg me-1"></i> Update Stock-In
            </button>
            <a href="{{ route('stock_in.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection