@extends('dashboard')
@section('title', 'Edit Employee')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Edit Employee #{{ $employee->employee_id }}</h4>
        <div class="text-muted" style="font-size:0.85rem;">Update employee details</div>
    </div>
    <a href="{{ route('employee.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card-box" style="max-width:600px;">
    <form action="{{ route('employee.update', $employee->employee_id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="section-divider">Employee Details</div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control"
                       value="{{ $employee->first_name }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Middle Name</label>
                <input type="text" name="middle_name" class="form-control"
                       value="{{ $employee->middle_name }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control"
                       value="{{ $employee->last_name }}" required>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label">Role</label>
            <input type="text" name="role" class="form-control"
                   value="{{ $employee->role }}"
                   placeholder="e.g. Owner, Staff, Manager"
                   required>
            <small class="text-muted">Type any role title for this employee.</small>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn-primary-custom">
                <i class="bi bi-check-lg me-1"></i> Update Employee
            </button>
            <a href="{{ route('employee.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection