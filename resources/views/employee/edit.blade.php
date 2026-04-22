@extends('dashboard')

@section('content')
<h2>Edit Employee</h2>
<form action="{{ route('employee.update', $employee->employee_id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>First Name</label>
        <input type="text" name="first_name" class="form-control"
               value="{{ $employee->first_name }}" required>
    </div>
    <div class="mb-3">
        <label>Middle Name</label>
        <input type="text" name="middle_name" class="form-control"
               value="{{ $employee->middle_name }}">
    </div>
    <div class="mb-3">
        <label>Last Name</label>
        <input type="text" name="last_name" class="form-control"
               value="{{ $employee->last_name }}" required>
    </div>
    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control" required>
            <option value="Owner" {{ $employee->role == 'Owner' ? 'selected' : '' }}>Owner</option>
            <option value="Staff" {{ $employee->role == 'Staff' ? 'selected' : '' }}>Staff</option>
        </select>
    </div>
    <a href="{{ route('employee.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection