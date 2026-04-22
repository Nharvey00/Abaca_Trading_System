@extends('dashboard')

@section('content')
<h2>Edit Stock-In</h2>
<form action="{{ route('stock_in.update', $stockIn->stockin_id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Order</label>
        <select name="order_id" class="form-control" required>
            <option value="">-- Select Order --</option>
            @foreach($orders as $order)
                <option value="{{ $order->order_id }}"
                    {{ $stockIn->order_id == $order->order_id ? 'selected' : '' }}>
                    Order #{{ $order->order_id }} — {{ $order->abaca_type }} — {{ $order->quantity_kg }}kg
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Supplier</label>
        <select name="supplier_id" class="form-control" required>
            <option value="">-- Select Supplier --</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->supplier_id }}"
                    {{ $stockIn->supplier_id == $supplier->supplier_id ? 'selected' : '' }}>
                    {{ $supplier->first_name }} {{ $supplier->last_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Inventory (Abaca Type)</label>
        <select name="inventory_id" class="form-control" required>
            <option value="">-- Select Abaca Type --</option>
            @foreach($inventories as $inventory)
                <option value="{{ $inventory->inventory_id }}"
                    {{ $stockIn->inventory_id == $inventory->inventory_id ? 'selected' : '' }}>
                    {{ $inventory->abaca_type }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Employee</label>
        <select name="employee_id" class="form-control">
            <option value="">-- Select Employee --</option>
            @foreach($employees as $employee)
                <option value="{{ $employee->employee_id }}"
                    {{ $stockIn->employee_id == $employee->employee_id ? 'selected' : '' }}>
                    {{ $employee->first_name }} {{ $employee->last_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Quantity (kg)</label>
        <input type="number" step="0.01" name="quantity_kg"
               class="form-control" value="{{ $stockIn->quantity_kg }}" required>
    </div>
    <div class="mb-3">
        <label>Cost per kg</label>
        <input type="number" step="0.01" name="cost_per_kg"
               class="form-control" value="{{ $stockIn->cost_per_kg }}" required>
    </div>
    <div class="mb-3">
        <label>Date Received</label>
        <input type="date" name="date_received"
               class="form-control" value="{{ $stockIn->date_received }}" required>
    </div>
    <a href="{{ route('stock_in.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection