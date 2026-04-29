@extends('dashboard')
@section('title', 'Record Stock-Out')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Record Stock-Out</h4>
        <div class="text-muted" style="font-size:0.85rem;">Record damaged, rejected or lost abaca</div>
    </div>
    <a href="{{ route('stock_out.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card-box">
            <form action="{{ route('stock_out.store') }}" method="POST">
                @csrf

                <div class="section-divider">Stock-Out Details</div>
                <div class="mb-3">
                    <label class="form-label">Abaca Type</label>
                    <select name="inventory_id" class="form-select" required>
                        <option value="">-- Select Abaca Type --</option>
                        @foreach($inventories as $inventory)
                            <option value="{{ $inventory->inventory_id }}"
                                {{ old('inventory_id') == $inventory->inventory_id ? 'selected' : '' }}>
                                {{ $inventory->abaca_type }} —
                                {{ number_format($inventory->current_stock_kg, 2) }}kg available
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Employee</label>
                    <select name="employee_id" class="form-select" required>
                        <option value="">-- Select Employee --</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->employee_id }}"
                                {{ old('employee_id') == $employee->employee_id ? 'selected' : '' }}>
                                {{ $employee->first_name }} {{ $employee->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Quantity (kg)</label>
                        <input type="number" step="0.01" name="quantity_kg"
                               class="form-control" value="{{ old('quantity_kg') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control"
                               value="{{ old('date', date('Y-m-d')) }}" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Reason</label>
                    <select name="reason" class="form-select" required>
                        <option value="">-- Select Reason --</option>
                        <option value="Damaged"   {{ old('reason') == 'Damaged'   ? 'selected' : '' }}>Damaged</option>
                        <option value="Rejected"  {{ old('reason') == 'Rejected'  ? 'selected' : '' }}>Rejected</option>
                        <option value="Lost"      {{ old('reason') == 'Lost'      ? 'selected' : '' }}>Lost</option>
                        <option value="Discarded" {{ old('reason') == 'Discarded' ? 'selected' : '' }}>Discarded</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-check-lg me-1"></i> Save Stock-Out
                    </button>
                    <a href="{{ route('stock_out.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card-box mb-3">
            <div class="card-box-title">Current Stock</div>
            @foreach($inventories as $inv)
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span style="font-size:0.88rem; font-weight:600;">{{ $inv->abaca_type }}</span>
                <div class="d-flex align-items-center gap-2">
                    <span style="font-size:0.85rem;">{{ number_format($inv->current_stock_kg, 2) }} kg</span>
                    @if($inv->current_stock_kg <= 0)
                        <span class="status-badge badge-empty">Empty</span>
                    @elseif($inv->current_stock_kg <= 500)
                        <span class="status-badge badge-low">Low</span>
                    @else
                        <span class="status-badge badge-available">OK</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        <div class="card-box">
            <div class="card-box-title">Warning</div>
            <div class="alert-item danger">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>Stock-out will automatically deduct from inventory. This cannot be undone easily.</span>
            </div>
        </div>
    </div>
</div>
@endsection