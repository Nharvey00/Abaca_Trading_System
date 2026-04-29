@extends('dashboard')
@section('title', 'Employees')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Employees</h4>
        <div class="text-muted" style="font-size:0.85rem;">Manage system users and staff</div>
    </div>
    <a href="{{ route('employee.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> Add Employee
    </a>
</div>

<div class="card-box">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $employee)
            <tr>
                <td><span class="text-muted">#{{ $employee->employee_id }}</span></td>
                <td>
                    <div class="fw-bold">
                        {{ $employee->first_name }}
                        {{ $employee->middle_name }}
                        {{ $employee->last_name }}
                    </div>
                </td>
                <td>
                    <span class="status-badge
                        {{ $employee->role == 'Owner' ? 'badge-paid' : 'badge-stocked' }}">
                        {{ $employee->role }}
                    </span>
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('employee.edit', $employee->employee_id) }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('employee.destroy', $employee->employee_id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Delete?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted py-4">
                    <i class="bi bi-inbox" style="font-size:2rem;"></i>
                    <div class="mt-2">No employees yet.</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection