@extends('dashboard')
@section('title', 'Edit Order')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Edit Order #{{ $order->order_id }}</h4>
        <div class="text-muted" style="font-size:0.85rem;">Update order details</div>
    </div>
    <a href="{{ route('order.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Orders
    </a>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card-box">
            <form action="{{ route('order.update', $order->order_id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="section-divider">Customer Details</div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control"
                               value="{{ $order->customer->first_name }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Middle Name</label>
                        <input type="text" name="middle_name" class="form-control"
                               value="{{ $order->customer->middle_name }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control"
                               value="{{ $order->customer->last_name }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact_number" class="form-control"
                               value="{{ $order->customer->contact_number }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control"
                               value="{{ $order->customer->address }}" required>
                    </div>
                </div>

                <div class="section-divider">Order Details</div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Employee</label>
                        <select name="employee_id" class="form-select" required>
                            <option value="">-- Select Employee --</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->employee_id }}"
                                    {{ $order->employee_id == $employee->employee_id ? 'selected' : '' }}>
                                    {{ $employee->first_name }} {{ $employee->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Order Date</label>
                        <input type="date" name="order_date" class="form-control"
                               value="{{ $order->order_date }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Abaca Type</label>
                        <select name="abaca_type" class="form-select" required>
                            <option value="S1" {{ $order->abaca_type == 'S1' ? 'selected' : '' }}>S1</option>
                            <option value="S2" {{ $order->abaca_type == 'S2' ? 'selected' : '' }}>S2</option>
                            <option value="S3" {{ $order->abaca_type == 'S3' ? 'selected' : '' }}>S3</option>
                            <option value="Residual" {{ $order->abaca_type == 'Residual' ? 'selected' : '' }}>Residual</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Quantity (kg)</label>
                        <input type="number" step="0.01" name="quantity_kg"
                               class="form-control" id="quantity_kg"
                               value="{{ $order->quantity_kg }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Price per kg (₱)</label>
                        <input type="number" step="0.01" name="price_per_kg"
                               class="form-control" id="price_per_kg"
                               value="{{ $order->price_per_kg }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Amount</label>
                        <input type="text" class="form-control" id="total_amount"
                               value="₱{{ $order->total_amount }}" disabled>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Pending"   {{ $order->status == 'Pending'   ? 'selected' : '' }}>Pending</option>
                            <option value="Stocked"   {{ $order->status == 'Stocked'   ? 'selected' : '' }}>Stocked</option>
                            <option value="Delivered" {{ $order->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="Paid"      {{ $order->status == 'Paid'      ? 'selected' : '' }}>Paid</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-check-lg me-1"></i> Update Order
                    </button>
                    <a href="{{ route('order.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box">
            <div class="card-box-title">Order Info</div>
            <div class="mb-2" style="font-size:0.85rem;">
                <span class="text-muted">Order ID:</span>
                <strong>#{{ $order->order_id }}</strong>
            </div>
            <div class="mb-2" style="font-size:0.85rem;">
                <span class="text-muted">Current Status:</span>
                <span class="status-badge
                    @if($order->status == 'Pending') badge-pending
                    @elseif($order->status == 'Stocked') badge-stocked
                    @elseif($order->status == 'Delivered') badge-delivered
                    @elseif($order->status == 'Paid') badge-paid
                    @endif ms-1">
                    {{ $order->status }}
                </span>
            </div>
            <div class="mb-2" style="font-size:0.85rem;">
                <span class="text-muted">Stock-Ins:</span>
                <strong>{{ $order->stockIns->count() }} record(s)</strong>
            </div>
            <div style="font-size:0.85rem;">
                <span class="text-muted">Total Stocked:</span>
                <strong>{{ number_format($order->stockIns->sum('quantity_kg'), 2) }} kg</strong>
                / {{ number_format($order->quantity_kg, 2) }} kg ordered
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.getElementById('quantity_kg').addEventListener('input', calculate);
    document.getElementById('price_per_kg').addEventListener('input', calculate);
    function calculate() {
        const qty   = parseFloat(document.getElementById('quantity_kg').value) || 0;
        const price = parseFloat(document.getElementById('price_per_kg').value) || 0;
        document.getElementById('total_amount').value = '₱' + (qty * price).toFixed(2);
    }
</script>
@endpush