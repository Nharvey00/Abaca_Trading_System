@extends('dashboard')
@section('title', 'Edit Abaca Type')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Edit Abaca Type</h4>
        <div class="text-muted" style="font-size:0.85rem;">Update abaca grade name</div>
    </div>
    <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card-box" style="max-width:500px;">
    <form action="{{ route('inventory.update', $inventory->inventory_id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="section-divider">Abaca Type Details</div>
        <div class="mb-3">
            <label class="form-label">Abaca Type / Grade</label>
            <input type="text" name="abaca_type" class="form-control
                   @error('abaca_type') is-invalid @enderror"
                   value="{{ $inventory->abaca_type }}" required>
            @error('abaca_type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-4">
            <label class="form-label">Current Stock (kg)</label>
            <input type="text" class="form-control"
                   value="{{ number_format($inventory->current_stock_kg, 2) }} kg" disabled>
            <small class="text-muted">Stock is managed automatically by the system.</small>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn-primary-custom">
                <i class="bi bi-check-lg me-1"></i> Update
            </button>
            <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection