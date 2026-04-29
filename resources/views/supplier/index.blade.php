@extends('dashboard')
@section('title', 'Suppliers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Suppliers</h4>
        <div class="text-muted" style="font-size:0.85rem;">Manage abaca suppliers and farmers</div>
    </div>
    <a href="{{ route('supplier.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> Add Supplier
    </a>
</div>

<div class="card-box">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Contact Number</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
            <tr>
                <td><span class="text-muted">#{{ $supplier->supplier_id }}</span></td>
                <td>
                    <div class="fw-bold">
                        {{ $supplier->first_name }}
                        {{ $supplier->middle_name }}
                        {{ $supplier->last_name }}
                    </div>
                </td>
                <td>{{ $supplier->contact_number }}</td>
                <td>{{ $supplier->address }}</td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('supplier.edit', $supplier->supplier_id) }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('supplier.destroy', $supplier->supplier_id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Delete this supplier?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-4">
                    <i class="bi bi-inbox" style="font-size:2rem;"></i>
                    <div class="mt-2">No suppliers yet.</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection