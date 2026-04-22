@extends('dashboard')

@section('content')
<h2>Add Employee</h2>
<form action="{{ route('employee.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>First Name</label>
        <input type="text" name="first_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Middle Name</label>
        <input type="text" name="middle_name" class="form-control">
    </div>
    <div class="mb-3">
        <label>Last Name</label>
        <input type="text" name="last_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control" required>
            <option value="">-- Select Role --</option>
            <option value="Owner">Owner</option>
            <option value="Staff">Staff</option>
        </select>
    </div>
    <a href="{{ route('employee.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-success">Save</button>
</form>
@endsection