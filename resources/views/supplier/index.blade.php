@extends('dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Suppliers</h2>
    <a href="{{ route('supplier.create') }}" class="btn btn-success">+ Add Supplier</a>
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
        @foreach($suppliers as $supplier)
        <tr>
            <td>{{ $supplier->supplier_id }}</td>
            <td>{{ $supplier->first_name }} {{ $supplier->middle_name }} {{ $supplier->last_name }}</td>
            <td>{{ $supplier->contact_number }}</td>
            <td>{{ $supplier->address }}</td>
            <td>
                <a href="{{ route('supplier.edit', $supplier->supplier_id) }}" 
                   class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('supplier.destroy', $supplier->supplier_id) }}" 
                      method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Delete this supplier?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection