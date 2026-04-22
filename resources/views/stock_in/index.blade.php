@extends('dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Stock-In Records</h2>
    <a href="{{ route('stock_in.create') }}" class="btn btn-success">+ Add Stock-In</a>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-success">
        <tr>
            <th>#</th>
            <th>Supplier</th>
            <th>Abaca Type</th>
            <th>Quantity (kg)</th>
            <th>Cost per kg</th>
            <th>Date Received</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($stockIns as $stockIn)
        <tr>
            <td>{{ $stockIn->stockin_id }}</td>
            <td>{{ $stockIn->supplier->first_name }} {{ $stockIn->supplier->last_name }}</td>
            <td>{{ $stockIn->inventory->abaca_type }}</td>
            <td>{{ $stockIn->quantity_kg }} kg</td>
            <td>₱{{ $stockIn->cost_per_kg }}</td>
            <td>{{ $stockIn->date_received }}</td>
            <td>
                <a href="{{ route('stock_in.edit', $stockIn->stockin_id) }}"
                   class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('stock_in.destroy', $stockIn->stockin_id) }}"
                      method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Delete this record?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection