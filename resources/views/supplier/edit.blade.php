@extends('dashboard')

@section('content')
<h2>Edit Supplier</h2>
<form action="{{ route('supplier.update', $supplier->supplier_id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>First Name</label>
        <input type="text" name="first_name" class="form-control" 
               value="{{ $supplier->first_name }}" required>
    </div>
    <div class="mb-3">
        <label>Middle Name</label>
        <input type="text" name="middle_name" class="form-control" 
               value="{{ $supplier->middle_name }}">
    </div>
    <div class="mb-3">
        <label>Last Name</label>
        <input type="text" name="last_name" class="form-control" 
               value="{{ $supplier->last_name }}" required>
    </div>
    <div class="mb-3">
        <label>Contact Number</label>
        <input type="text" name="contact_number" class="form-control" 
               value="{{ $supplier->contact_number }}" required>
    </div>
    <div class="mb-3">
        <label>Address</label>
        <textarea name="address" class="form-control" required>{{ $supplier->address }}</textarea>
    </div>
    <a href="{{ route('supplier.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection