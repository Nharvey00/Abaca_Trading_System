@extends('dashboard')
@section('title', 'Orders')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>Orders</h1>
        <p>Manage and track all customer orders</p>
    </div>
    <a href="{{ route('order.create') }}" class="btn-primary">
        <i class="bi bi-plus-lg"></i> New Order
    </a>
</div>

<div class="card">
    <div class="card-header-bar">
        <span class="card-title">All Orders</span>
        <span style="font-size:12px; color:var(--neutral-500);">
            {{ $orders->count() }} total
        </span>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Abaca Type</th>
                <th>Quantity</th>
                <th>Stock Progress</th>
                <th>Total</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            @php
                $totalReceived = $order->stockIns->where('status','Received')->sum('quantity_kg');
                $progress = $order->quantity_kg > 0
                    ? min(100, round(($totalReceived / $order->quantity_kg) * 100))
                    : 0;
            @endphp
            <tr>
                <td>
                    <div class="cell-primary">#{{ $order->order_id }}</div>
                    <div class="cell-sub">{{ $order->employee->first_name }} {{ $order->employee->last_name }}</div>
                </td>
                <td>
                    <div class="cell-primary">
                        {{ $order->customer->first_name }} {{ $order->customer->last_name }}
                    </div>
                    <div class="cell-sub">{{ $order->customer->contact_number }}</div>
                </td>
                <td><span class="badge badge-neutral">{{ $order->abaca_type }}</span></td>
                <td>
                    <div class="cell-primary">{{ number_format($order->quantity_kg, 2) }} kg</div>
                </td>
                <td style="min-width:140px;">
                    <div style="font-size:11.5px; color:var(--neutral-500); margin-bottom:4px;">
                        {{ number_format($totalReceived, 2) }} / {{ number_format($order->quantity_kg, 2) }} kg
                    </div>
                    <div class="progress-wrap">
                        <div class="progress-fill" style="width:{{ $progress }}%;
                            background: {{ $progress >= 100 ? 'var(--green-600)' : 'var(--gold-500)' }};">
                        </div>
                    </div>
                </td>
                <td>
                    <div class="cell-primary">
                        ₱{{ number_format($order->total_amount, 2) }}
                    </div>
                </td>
                <td>
                    <div style="font-size:12.5px;">
                        {{ \Carbon\Carbon::parse($order->order_date)->format('M d, Y') }}
                    </div>
                </td>
                <td>
                    <span class="badge
                        @if($order->status=='Pending')   badge-pending
                        @elseif($order->status=='Stocked')   badge-stocked
                        @elseif($order->status=='Delivered') badge-delivered
                        @elseif($order->status=='Paid')      badge-paid
                        @endif">
                        {{ $order->status }}
                    </span>
                </td>
                <td>
                    <div class="actions-group">
                        @if($order->status == 'Stocked' && !$order->delivery)
                            <a href="{{ route('delivery.create') }}?order_id={{ $order->order_id }}"
                               class="btn-gold btn-sm">
                                <i class="bi bi-truck"></i> Deliver
                            </a>
                        @endif

                        @if($order->status == 'Delivered' && !$order->payment)
                            <button type="button"
                                class="btn-primary btn-sm"
                                onclick="openPaymentModal(
                                    {{ $order->order_id }},
                                    '{{ $order->customer->first_name }} {{ $order->customer->last_name }}',
                                    '{{ $order->abaca_type }}',
                                    {{ $order->quantity_kg }},
                                    {{ $order->total_amount }}
                                )">
                                <i class="bi bi-check-circle"></i> Finish
                            </button>
                        @endif

                        @if($order->status == 'Paid')
                            <button type="button"
                                class="btn-secondary btn-sm"
                                onclick="openReceiptModal({{ $order->order_id }})">
                                <i class="bi bi-receipt"></i> Receipt
                            </button>
                        @endif

                        <a href="{{ route('order.edit', $order->order_id) }}"
                           class="btn-icon btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('order.destroy', $order->order_id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger btn-sm"
                                onclick="return confirm('Delete this order?')">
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
                        <i class="bi bi-clipboard-x"></i>
                        <p>No orders yet. Create your first order.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- PAYMENT MODAL --}}
<div class="modal-overlay" id="paymentModal" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title">Complete Order — Payment</span>
            <button class="modal-close" onclick="closePaymentModal()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form action="{{ route('payment.store') }}" method="POST" id="paymentForm">
            @csrf
            <input type="hidden" name="order_id" id="modal_order_id">
            <div class="modal-body">
                <div class="receipt mb-4">
                    <div class="receipt-header">
                        <div class="biz-name">Abaca Trading</div>
                        <div class="biz-sub">Payment Summary</div>
                    </div>
                    <div class="receipt-body">
                        <div class="receipt-row">
                            <span class="r-label">Customer</span>
                            <span class="r-value" id="modal_customer"></span>
                        </div>
                        <div class="receipt-row">
                            <span class="r-label">Abaca Type</span>
                            <span class="r-value" id="modal_abaca"></span>
                        </div>
                        <div class="receipt-row">
                            <span class="r-label">Quantity</span>
                            <span class="r-value" id="modal_qty"></span>
                        </div>
                    </div>
                    <div class="receipt-total">
                        <span>Total Amount</span>
                        <span id="modal_total"></span>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label">Amount Paid (₱)</label>
                        <input type="number" step="0.01" name="amount_paid"
                               id="modal_amount_paid" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Payment Date</label>
                        <input type="date" name="payment_date"
                               class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Cash">Cash</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closePaymentModal()">
                    Cancel
                </button>
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-lg"></i> Confirm Payment
                </button>
            </div>
        </form>
    </div>
</div>

{{-- RECEIPT MODAL --}}
<div class="modal-overlay" id="receiptModal" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title">Payment Receipt</span>
            <button class="modal-close" onclick="closeReceiptModal()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="modal-body" id="receiptContent">
            <div style="text-align:center; padding:24px; color:var(--neutral-400);">
                Loading...
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-secondary" onclick="closeReceiptModal()">
                Close
            </button>
            <button type="button" class="btn-primary" onclick="window.print()">
                <i class="bi bi-printer"></i> Print
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Orders data for receipts
const ordersData = @json($orders->load('payment'));

function openPaymentModal(orderId, customer, abaca, qty, total) {
    document.getElementById('modal_order_id').value  = orderId;
    document.getElementById('modal_customer').textContent = customer;
    document.getElementById('modal_abaca').textContent   = abaca;
    document.getElementById('modal_qty').textContent     = qty.toLocaleString() + ' kg';
    document.getElementById('modal_total').textContent   = '₱' + total.toLocaleString('en-PH', {minimumFractionDigits:2});
    document.getElementById('modal_amount_paid').value   = total;
    document.getElementById('paymentModal').style.display = 'flex';
}

function closePaymentModal() {
    document.getElementById('paymentModal').style.display = 'none';
}

function openReceiptModal(orderId) {
    const order = ordersData.find(o => o.order_id === orderId);
    if (!order || !order.payment) return;

    const html = `
        <div class="receipt">
            <div class="receipt-header">
                <div class="biz-name">Abaca Trading</div>
                <div class="biz-sub">Official Receipt</div>
            </div>
            <div class="receipt-body">
                <div class="receipt-row">
                    <span class="r-label">Receipt No.</span>
                    <span class="r-value">#${order.payment.payment_id}</span>
                </div>
                <div class="receipt-row">
                    <span class="r-label">Date</span>
                    <span class="r-value">${order.payment.payment_date}</span>
                </div>
                <div class="receipt-row">
                    <span class="r-label">Customer</span>
                    <span class="r-value">${order.customer.first_name} ${order.customer.last_name}</span>
                </div>
                <div class="receipt-row">
                    <span class="r-label">Abaca Type</span>
                    <span class="r-value">${order.abaca_type}</span>
                </div>
                <div class="receipt-row">
                    <span class="r-label">Quantity</span>
                    <span class="r-value">${parseFloat(order.quantity_kg).toLocaleString()} kg</span>
                </div>
                <div class="receipt-row">
                    <span class="r-label">Price per kg</span>
                    <span class="r-value">₱${parseFloat(order.price_per_kg).toLocaleString('en-PH',{minimumFractionDigits:2})}</span>
                </div>
                <div class="receipt-row">
                    <span class="r-label">Payment Method</span>
                    <span class="r-value">${order.payment.payment_method}</span>
                </div>
            </div>
            <div class="receipt-total">
                <span>Amount Paid</span>
                <span>₱${parseFloat(order.payment.amount_paid).toLocaleString('en-PH',{minimumFractionDigits:2})}</span>
            </div>
        </div>
        <div style="text-align:center; font-size:12px; color:var(--neutral-500); margin-top:12px;">
            Thank you for your business.
        </div>
    `;

    document.getElementById('receiptContent').innerHTML = html;
    document.getElementById('receiptModal').style.display = 'flex';
}

function closeReceiptModal() {
    document.getElementById('receiptModal').style.display = 'none';
}
</script>
@endpush