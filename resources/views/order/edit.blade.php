@extends('dashboard')

@section('content')
<h2>Edit Order</h2>
<form action="{{ route('order.update', $order->order_id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Customer</label>
        <select name="customer_id" class="form-control" required>
            <option value="">-- Select Customer --</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->customer_id }}"
                    {{ $order->customer_id == $customer->customer_id ? 'selected' : '' }}>
                    {{ $customer->first_name }} {{ $customer->last_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Employee</label>
        <select name="employee_id" class="form-control" required>
            <option value="">-- Select Employee --</option>
            @foreach($employees as $employee)
                <option value="{{ $employee->employee_id }}"
                    {{ $order->employee_id == $employee->employee_id ? 'selected' : '' }}>
                    {{ $employee->first_name }} {{ $employee->last_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Order Date</label>
        <input type="date" name="order_date" class="form-control"
               value="{{ $order->order_date }}" required>
    </div>
    <div class="mb-3">
        <label>Abaca Type</label>
        <select name="abaca_type" class="form-control" required>
            <option value="S1" {{ $order->abaca_type == 'S1' ? 'selected' : '' }}>S1</option>
            <option value="S2" {{ $order->abaca_type == 'S2' ? 'selected' : '' }}>S2</option>
            <option value="S3" {{ $order->abaca_type == 'S3' ? 'selected' : '' }}>S3</option>
            <option value="Residual" {{ $order->abaca_type == 'Residual' ? 'selected' : '' }}>Residual</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Quantity (kg)</label>
        <input type="number" step="0.01" name="quantity_kg"
               class="form-control" value="{{ $order->quantity_kg }}" required>
    </div>
    <div class="mb-3">
        <label>Price per kg</label>
        <input type="number" step="0.01" name="price_per_kg"
               class="form-control" value="{{ $order->price_per_kg }}" required>
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
            <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="Stocked" {{ $order->status == 'Stocked' ? 'selected' : '' }}>Stocked</option>
            <option value="Delivered" {{ $order->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
            <option value="Paid" {{ $order->status == 'Paid' ? 'selected' : '' }}>Paid</option>
        </select>
    </div>
    <a href="{{ route('order.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection