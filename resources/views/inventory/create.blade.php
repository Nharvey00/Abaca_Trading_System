@extends('dashboard')

@section('content')
<h2>Add Inventory</h2>
<form action="{{ route('inventory.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Abaca Type</label>
        <select name="abaca_type" class="form-control" required>
            <option value="">-- Select Type --</option>
            <option value="S1">S1</option>
            <option value="S2">S2</option>
            <option value="S3">S3</option>
            <option value="Residual">Residual</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Current Stock (kg)</label>
        <input type="number" step="0.01" name="current_stock_kg" 
               class="form-control" value="0" required>
    </div>
    <a href="{{ route('inventory.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-success">Save</button>
</form>
@endsection