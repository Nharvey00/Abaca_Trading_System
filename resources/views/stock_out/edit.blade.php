@extends('dashboard')
@section('title', 'Edit Stock-Out')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Edit Stock-Out #{{ $stockOut->stockout_id }}</h4>
        <div class="text-muted" style="font-size:0.85rem;">Update stock-out record</div>
    </div>
    <a href="{{ route('stock_out.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card-box">
    <form action="{{ route('stock_out.update', $stockOut->stockout_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="section-divider">Stock-Out Details</div>
        <div class="mb-3">
            <label class="form-label">Abaca Type</label>
            <select name="inventory_id" class="form-select" required>
                @foreach($inventories as $inventory)
                    <option value="{{ $inventory->inventory_id }}"
                        {{ $stockOut->inventory_id == $inventory->inventory_id ? 'selected' : '' }}>
                        {{ $inventory->abaca_type }} —
                        {{ number_format($inventory->current_stock_kg, 2) }}kg available
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Employee</label>
            <select name="employee_id" class="form-select" required>
                @foreach($employees as $employee)
                    <option value="{{ $employee->employee_id }}"
                        {{ $stockOut->employee_id == $employee->employee_id ? 'selected' : '' }}>
                        {{ $employee->first_name }} {{ $employee->last_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Quantity (kg)</label>
                <input type="number" step="0.01" name="quantity_kg"
                       class="form-control" value="{{ $stockOut->quantity_kg }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date"
                       class="form-control" value="{{ $stockOut->date }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Reason</label>
                <select name="reason" class="form-select" required>
                    <option value="Damaged"   {{ $stockOut->reason == 'Damaged'   ? 'selected' : '' }}>Damaged</option>
                    <option value="Rejected"  {{ $stockOut->reason == 'Rejected'  ? 'selected' : '' }}>Rejected</option>
                    <option value="Lost"      {{ $stockOut->reason == 'Lost'      ? 'selected' : '' }}>Lost</option>
                    <option value="Discarded" {{ $stockOut->reason == 'Discarded' ? 'selected' : '' }}>Discarded</option>
                </select>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-primary-custom">
                <i class="bi bi-check-lg me-1"></i> Update
            </button>
            <a href="{{ route('stock_out.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection