@extends('dashboard')
@section('title', 'Add Abaca Type')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Add Abaca Type</h4>
        <div class="text-muted" style="font-size:0.85rem;">Add a new abaca grade to inventory</div>
    </div>
    <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card-box" style="max-width:500px;">
    <form action="{{ route('inventory.store') }}" method="POST">
        @csrf
        <div class="section-divider">Abaca Type Details</div>
        <div class="mb-4">
            <label class="form-label">Abaca Type / Grade</label>
            <input type="text" name="abaca_type" class="form-control
                   @error('abaca_type') is-invalid @enderror"
                   value="{{ old('abaca_type') }}"
                   placeholder="e.g. S1, S2, S3, Residual"
                   required>
            @error('abaca_type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">
                Stock starts at 0.00 kg and is updated automatically by the system.
            </small>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn-primary-custom">
                <i class="bi bi-check-lg me-1"></i> Save
            </button>
            <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection