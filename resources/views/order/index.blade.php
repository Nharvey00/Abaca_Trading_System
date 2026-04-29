@extends('dashboard')
@section('title', 'Orders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Orders</h4>
        <div class="text-muted" style="font-size:0.85rem;">Manage customer orders</div>
    </div>
    <a href="{{ route('order.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> New Order
    </a>
</div>

<div class="card-box">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Abaca Type</th>
                <th>Quantity</th>
                <th>Price/kg</th>
                <th>Total</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td><span class="text-muted">#{{ $order->order_id }}</span></td>
                <td>
                    <div class="fw-bold">{{ $order->customer->first_name }} {{ $order->customer->last_name }}</div>
                    <div style="font-size:0.78rem; color:#888;">{{ $order->customer->contact_number }}</div>
                </td>
                <td>{{ $order->abaca_type }}</td>
                <td>{{ number_format($order->quantity_kg, 2) }} kg</td>
                <td>₱{{ number_format($order->price_per_kg, 2) }}</td>
                <td><strong>₱{{ number_format($order->total_amount, 2) }}</strong></td>
                <td style="font-size:0.85rem;">{{ \Carbon\Carbon::parse($order->order_date)->format('M d, Y') }}</td>
                <td>
                    <span class="status-badge
                        @if($order->status == 'Pending') badge-pending
                        @elseif($order->status == 'Stocked') badge-stocked
                        @elseif($order->status == 'Delivered') badge-delivered
                        @elseif($order->status == 'Paid') badge-paid
                        @endif">
                        {{ $order->status }}
                    </span>
                </td>
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        <a href="{{ route('order.edit', $order->order_id) }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @if($order->status == 'Stocked' && !$order->delivery)
                            <a href="{{ route('delivery.create') }}?order_id={{ $order->order_id }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-truck"></i> Deliver
                            </a>
                        @endif
                        @if($order->status == 'Delivered' && !$order->payment)
                            <a href="{{ route('payment.create') }}?order_id={{ $order->order_id }}"
                               class="btn btn-sm btn-outline-success">
                                <i class="bi bi-cash"></i> Pay
                            </a>
                        @endif
                        <form action="{{ route('order.destroy', $order->order_id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Delete this order?')">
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
                    <div class="mt-2">No orders yet.</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection