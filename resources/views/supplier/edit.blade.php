@extends('dashboard')
@section('title', 'Edit Supplier')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Edit Supplier</h4>
        <div class="text-muted" style="font-size:0.85rem;">Update supplier details</div>
    </div>
    <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card-box" style="max-width:600px;">
    <form action="{{ route('supplier.update', $supplier->supplier_id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="section-divider">Supplier Details</div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control"
                       value="{{ $supplier->first_name }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Middle Name</label>
                <input type="text" name="middle_name" class="form-control"
                       value="{{ $supplier->middle_name }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control"
                       value="{{ $supplier->last_name }}" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Contact Number</label>
                <input type="text" name="contact_number" class="form-control"
                       value="{{ $supplier->contact_number }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control"
                       value="{{ $supplier->address }}" required>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn-primary-custom">
                <i class="bi bi-check-lg me-1"></i> Update Supplier
            </button>
            <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection