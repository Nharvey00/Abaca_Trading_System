@extends('dashboard')
@section('title', 'Deliveries')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Deliveries</h4>
        <div class="text-muted" style="font-size:0.85rem;">Track deliveries to buyers</div>
    </div>
    <a href="{{ route('delivery.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> New Delivery
    </a>
</div>

<div class="card-box">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Order</th>
                <th>Customer</th>
                <th>Abaca Type</th>
                <th>Qty (kg)</th>
                <th>Employee</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($deliveries as $delivery)
            <tr>
                <td><span class="text-muted">#{{ $delivery->delivery_id }}</span></td>
                <td>Order #{{ $delivery->order->order_id }}</td>
                <td>{{ $delivery->order->customer->first_name }} {{ $delivery->order->customer->last_name }}</td>
                <td>{{ $delivery->order->abaca_type }}</td>
                <td>{{ number_format($delivery->order->quantity_kg, 2) }} kg</td>
                <td>{{ $delivery->employee->first_name }} {{ $delivery->employee->last_name }}</td>
                <td style="font-size:0.85rem;">{{ \Carbon\Carbon::parse($delivery->delivery_date)->format('M d, Y') }}</td>
                <td>
                    <span class="status-badge
                        @if($delivery->status == 'Pending') badge-pending
                        @elseif($delivery->status == 'Dispatched') badge-stocked
                        @elseif($delivery->status == 'Delivered') badge-delivered
                        @endif">
                        {{ $delivery->status }}
                    </span>
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('delivery.edit', $delivery->delivery_id) }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('delivery.destroy', $delivery->delivery_id) }}"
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
                <td colspan="9" class="text-center text-muted py-4">
                    <i class="bi bi-inbox" style="font-size:2rem;"></i>
                    <div class="mt-2">No deliveries yet.</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection