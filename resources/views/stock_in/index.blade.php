@extends('dashboard')
@section('title', 'Stock-In')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Stock-In</h4>
        <div class="text-muted" style="font-size:0.85rem;">Record incoming abaca from suppliers</div>
    </div>
    <a href="{{ route('stock_in.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> Record Stock-In
    </a>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card-box">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Order</th>
                        <th>Supplier</th>
                        <th>Abaca Type</th>
                        <th>Quantity</th>
                        <th>Cost/kg</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockIns as $stockIn)
                    <tr>
                        <td><span class="text-muted">#{{ $stockIn->stockin_id }}</span></td>
                        <td>
                            <div class="fw-bold">Order #{{ $stockIn->order->order_id }}</div>
                            <div style="font-size:0.78rem; color:#888;">
                                {{ $stockIn->order->customer->first_name }}
                                {{ $stockIn->order->customer->last_name }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold">
                                {{ $stockIn->supplier->first_name }}
                                {{ $stockIn->supplier->last_name }}
                            </div>
                            <div style="font-size:0.78rem; color:#888;">
                                {{ $stockIn->supplier->contact_number }}
                            </div>
                        </td>
                        <td>{{ $stockIn->order->abaca_type }}</td>
                        <td>{{ number_format($stockIn->quantity_kg, 2) }} kg</td>
                        <td>₱{{ number_format($stockIn->cost_per_kg, 2) }}</td>
                        <td style="font-size:0.85rem;">
                            {{ \Carbon\Carbon::parse($stockIn->date_received)->format('M d, Y') }}
                        </td>
                        <td>
                            <span class="status-badge
                                {{ $stockIn->status == 'Pending' ? 'badge-pending' : 'badge-available' }}">
                                {{ $stockIn->status }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                @if($stockIn->status == 'Pending')
                                    <form action="{{ route('stock_in.receive', $stockIn->stockin_id) }}"
                                          method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-sm btn-success"
                                            onclick="return confirm('Mark as received? This will update inventory.')">
                                            <i class="bi bi-check-circle"></i> Receive
                                        </button>
                                    </form>
                                @else
                                    <span class="btn btn-sm btn-outline-success disabled">
                                        <i class="bi bi-check-circle-fill"></i> Received
                                    </span>
                                @endif
                                <a href="{{ route('stock_in.edit', $stockIn->stockin_id) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('stock_in.destroy', $stockIn->stockin_id) }}"
                                      method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete this record?')">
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
                            <div class="mt-2">No stock-in records yet.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box mb-3">
            <div class="card-box-title">Quick Stock Summary</div>
            @foreach($inventories as $inv)
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span style="font-size:0.88rem; font-weight:600;">{{ $inv->abaca_type }}</span>
                <div class="d-flex align-items-center gap-2">
                    <span style="font-size:0.85rem;">
                        {{ number_format($inv->current_stock_kg, 2) }} kg
                    </span>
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

        <div class="card-box">
            <div class="card-box-title">How Stock-In Works</div>
            <div class="activity-item">
                <span>
                    <strong>1. Record</strong> — Fill in supplier and stock details.
                    Status starts as <strong>Pending</strong>.
                </span>
            </div>
            <div class="activity-item">
                <span>
                    <strong>2. Receive</strong> — Click the Receive button when
                    abaca physically arrives. Inventory updates automatically.
                </span>
            </div>
            <div class="activity-item">
                <span>
                    <strong>3. Order Stocked</strong> — Once total received quantity
                    meets the order quantity, order status changes to
                    <strong>Stocked</strong>.
                </span>
            </div>
        </div>
    </div>
</div>
@endsection