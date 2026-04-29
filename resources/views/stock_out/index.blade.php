@extends('dashboard')
@section('title', 'Stock-Out')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Stock-Out</h4>
        <div class="text-muted" style="font-size:0.85rem;">Record damaged, rejected or lost abaca</div>
    </div>
    <a href="{{ route('stock_out.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> Record Stock-Out
    </a>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card-box">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Abaca Type</th>
                        <th>Quantity</th>
                        <th>Reason</th>
                        <th>Recorded By</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockOuts as $stockOut)
                    <tr>
                        <td><span class="text-muted">#{{ $stockOut->stockout_id }}</span></td>
                        <td>{{ $stockOut->inventory->abaca_type }}</td>
                        <td>{{ number_format($stockOut->quantity_kg, 2) }} kg</td>
                        <td>
                            <span class="status-badge
                                @if($stockOut->reason == 'Damaged') badge-empty
                                @elseif($stockOut->reason == 'Rejected') badge-low
                                @else badge-stocked
                                @endif">
                                {{ $stockOut->reason }}
                            </span>
                        </td>
                        <td>{{ $stockOut->employee->first_name }} {{ $stockOut->employee->last_name }}</td>
                        <td style="font-size:0.85rem;">{{ \Carbon\Carbon::parse($stockOut->date)->format('M d, Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('stock_out.edit', $stockOut->stockout_id) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('stock_out.destroy', $stockOut->stockout_id) }}"
                                      method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size:2rem;"></i>
                            <div class="mt-2">No stock-out records yet.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box mb-3">
            <div class="card-box-title">Stock-Out This Month</div>
            @php
                $reasons = $stockOuts->where('date', '>=', now()->startOfMonth())->groupBy('reason');
            @endphp
            @foreach(['Damaged', 'Rejected', 'Lost', 'Discarded'] as $reason)
            <div class="d-flex justify-content-between mb-2">
                <span style="font-size:0.88rem;">{{ $reason }}</span>
                <strong style="font-size:0.88rem;">
                    {{ number_format($stockOuts->where('reason', $reason)->sum('quantity_kg'), 2) }} kg
                </strong>
            </div>
            @endforeach
        </div>

        <div class="card-box">
            <div class="card-box-title">Current Stock</div>
            @foreach($inventories as $inv)
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span style="font-size:0.88rem; font-weight:600;">{{ $inv->abaca_type }}</span>
                <div class="d-flex align-items-center gap-2">
                    <span style="font-size:0.88rem;">{{ number_format($inv->current_stock_kg, 2) }} kg</span>
                    @if($inv->current_stock_kg <= 0)
                        <span class="status-badge badge-empty">Empty</span>
                    @elseif($inv->current_stock_kg <= 500)
                        <span class="status-badge badge-low">Low</span>
                    @else
                        <span class="status-badge badge-available">OK</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection