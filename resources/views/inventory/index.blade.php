@extends('dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Inventory</h2>
    <a href="{{ route('inventory.create') }}" class="btn btn-success">+ Add Inventory</a>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-success">
        <tr>
            <th>#</th>
            <th>Abaca Type</th>
            <th>Current Stock (kg)</th>
            <th>Last Updated</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($inventories as $inventory)
        <tr>
            <td>{{ $inventory->inventory_id }}</td>
            <td>{{ $inventory->abaca_type }}</td>
            <td>{{ $inventory->current_stock_kg }} kg</td>
            <td>{{ $inventory->last_updated }}</td>
            <td>
                <a href="{{ route('inventory.edit', $inventory->inventory_id) }}"
                   class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('inventory.destroy', $inventory->inventory_id) }}"
                      method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Delete this inventory record?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection