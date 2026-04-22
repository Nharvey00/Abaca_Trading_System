@extends('dashboard')

@section('content')
<h2>Add Order</h2>
<form action="{{ route('order.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Customer</label>
        <select name="customer_id" class="form-control" required>
            <option value="">-- Select Customer --</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->customer_id }}">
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
                <option value="{{ $employee->employee_id }}">
                    {{ $employee->first_name }} {{ $employee->last_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Order Date</label>
        <input type="date" name="order_date" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Abaca Type</label>
        <select name="abaca_type" class="form-control" required>
            <option value="">-- Select Type --</option>
            <option value="S1">S1</option>
            <option value="S2">S2</option>
            <option value="S3">S3</option>
            <option value="Residual">Residual</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Quantity (kg)</label>
        <input type="number" step="0.01" name="quantity_kg"
               class="form-control" id="quantity_kg" required>
    </div>
    <div class="mb-3">
        <label>Price per kg</label>
        <input type="number" step="0.01" name="price_per_kg"
               class="form-control" id="price_per_kg" required>
    </div>
    <div class="mb-3">
        <label>Total Amount</label>
        <input type="text" class="form-control" id="total_amount" disabled>
        <small class="text-muted">Auto-calculated from quantity × price per kg</small>
    </div>
    <a href="{{ route('order.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-success">Save</button>
</form>

<script>
    document.getElementById('quantity_kg').addEventListener('input', calculate);
    document.getElementById('price_per_kg').addEventListener('input', calculate);

    function calculate() {
        const qty = parseFloat(document.getElementById('quantity_kg').value) || 0;
        const price = parseFloat(document.getElementById('price_per_kg').value) || 0;
        document.getElementById('total_amount').value = '₱' + (qty * price).toFixed(2);
    }
</script>
@endsection