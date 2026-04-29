@extends('dashboard')
@section('title', 'Inventory')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Inventory</h4>
        <div class="text-muted" style="font-size:0.85rem;">
            Current stock levels per abaca type
        </div>
    </div>
    <a href="{{ route('inventory.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> Add Abaca Type
    </a>
</div>

<div class="card-box">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Abaca Grade</th>
                <th>Current Stock (kg)</th>
                <th>Last Updated</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($inventories as $inv)
            <tr>
                <td><span class="text-muted">#{{ $inv->inventory_id }}</span></td>
                <td><strong>{{ $inv->abaca_type }}</strong></td>
                <td>
                    <span class="fw-bold">
                        {{ number_format($inv->current_stock_kg, 2) }} kg
                    </span>
                </td>
                <td style="color:#888; font-size:0.85rem;">
                    {{ $inv->last_updated
                        ? \Carbon\Carbon::parse($inv->last_updated)->format('M d, Y h:i A')
                        : '—' }}
                </td>
                <td>
                    @if($inv->current_stock_kg <= 0)
                        <span class="status-badge badge-empty">Out of Stock</span>
                    @elseif($inv->current_stock_kg <= 500)
                        <span class="status-badge badge-low">Low Stock</span>
                    @else
                        <span class="status-badge badge-available">Available</span>
                    @endif
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('inventory.edit', $inv->inventory_id) }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('inventory.destroy', $inv->inventory_id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Delete this abaca type?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    <i class="bi bi-inbox" style="font-size:2rem;"></i>
                    <div class="mt-2">No abaca types yet.</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3" style="font-size:0.8rem; color:#aaa;">
    <i class="bi bi-info-circle me-1"></i>
    Stock levels are automatically updated when Stock-In or Stock-Out records are added.
</div>
@endsection