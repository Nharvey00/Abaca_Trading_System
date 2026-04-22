@extends('dashboard')

@section('content')
<h2>Edit Customer</h2>
<form action="{{ route('customer.update', $customer->customer_id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>First Name</label>
        <input type="text" name="first_name" class="form-control"
               value="{{ $customer->first_name }}" required>
    </div>
    <div class="mb-3">
        <label>Middle Name</label>
        <input type="text" name="middle_name" class="form-control"
               value="{{ $customer->middle_name }}">
    </div>
    <div class="mb-3">
        <label>Last Name</label>
        <input type="text" name="last_name" class="form-control"
               value="{{ $customer->last_name }}" required>
    </div>
    <div class="mb-3">
        <label>Contact Number</label>
        <input type="text" name="contact_number" class="form-control"
               value="{{ $customer->contact_number }}" required>
    </div>
    <div class="mb-3">
        <label>Address</label>
        <textarea name="address" class="form-control" required>{{ $customer->address }}</textarea>
    </div>
    <a href="{{ route('customer.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection