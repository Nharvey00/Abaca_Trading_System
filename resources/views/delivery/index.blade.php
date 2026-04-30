@extends('dashboard')
@section('title', 'Deliveries')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>Deliveries</h1>
        <p>Track and manage order deliveries</p>
    </div>
    <a href="{{ route('delivery.create') }}" class="btn-primary">
        <i class="bi bi-plus-lg"></i> New Delivery
    </a>
</div>

<div class="card">
    <div class="card-header-bar">
        <span class="card-title">All Deliveries</span>
        <span style="font-size:12px; color:var(--neutral-500);">
            {{ $deliveries->count() }} total
        </span>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Delivery</th>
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
                <td><div class="cell-primary">#{{ $delivery->delivery_id }}</div></td>
                <td><div class="cell-primary">Order #{{ $delivery->order->order_id }}</div></td>
                <td>
                    <div class="cell-primary">
                        {{ $delivery->order->customer->first_name }}
                        {{ $delivery->order->customer->last_name }}
                    </div>
                </td>
                <td>
                    <span class="badge badge-neutral">
                        {{ $delivery->order->abaca_type }}
                    </span>
                </td>
                <td>{{ number_format($delivery->order->quantity_kg, 2) }} kg</td>
                <td>
                    {{ $delivery->employee->first_name }}
                    {{ $delivery->employee->last_name }}
                </td>
                <td style="font-size:12.5px;">
                    {{ \Carbon\Carbon::parse($delivery->delivery_date)->format('M d, Y') }}
                </td>
                <td>
                    <span class="badge
                        @if($delivery->status=='Dispatched') badge-stocked
                        @elseif($delivery->status=='Delivered') badge-delivered
                        @endif">
                        {{ $delivery->status }}
                    </span>
                </td>
                <td>
                    <div class="actions-group">
                        @if($delivery->status == 'Dispatched')
                            <form action="{{ route('delivery.finish', $delivery->delivery_id) }}"
                                  method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-gold btn-sm"
                                    onclick="return confirm('Mark this delivery as completed?')">
                                    <i class="bi bi-check2-circle"></i> Mark Delivered
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('delivery.edit', $delivery->delivery_id) }}"
                           class="btn-icon btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('delivery.destroy', $delivery->delivery_id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger btn-sm"
                                onclick="return confirm('Delete?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9">
                    <div class="empty-state">
                        <i class="bi bi-truck"></i>
                        <p>No deliveries yet.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection