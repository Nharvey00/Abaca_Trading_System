@extends('dashboard')

@section('content')
<h2>Edit Inventory</h2>
<form action="{{ route('inventory.update', $inventory->inventory_id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Abaca Type</label>
        <select name="abaca_type" class="form-control" required>
            <option value="S1" {{ $inventory->abaca_type == 'S1' ? 'selected' : '' }}>S1</option>
            <option value="S2" {{ $inventory->abaca_type == 'S2' ? 'selected' : '' }}>S2</option>
            <option value="S3" {{ $inventory->abaca_type == 'S3' ? 'selected' : '' }}>S3</option>
            <option value="Residual" {{ $inventory->abaca_type == 'Residual' ? 'selected' : '' }}>Residual</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Current Stock (kg)</label>
        <input type="text" class="form-control" 
               value="{{ $inventory->current_stock_kg }} kg" disabled>
        <small class="text-muted">This value is automatically updated by the system.</small>
    </div>

    <a href="{{ route('inventory.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection