@extends('dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Customers</h2>
    <a href="{{ route('customer.create') }}" class="btn btn-success">+ Add Customer</a>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-success">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Contact Number</th>
            <th>Address</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($customers as $customer)
        <tr>
            <td>{{ $customer->customer_id }}</td>
            <td>{{ $customer->first_name }} {{ $customer->middle_name }} {{ $customer->last_name }}</td>
            <td>{{ $customer->contact_number }}</td>
            <td>{{ $customer->address }}</td>
            <td>
                <a href="{{ route('customer.edit', $customer->customer_id) }}"
                   class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('customer.destroy', $customer->customer_id) }}"
                      method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Delete this customer?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection