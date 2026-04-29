@extends('dashboard')
@section('title', 'Add Payment')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Add Payment</h4>
        <div class="text-muted" style="font-size:0.85rem;">Record buyer payment after delivery</div>
    </div>
    <a href="{{ route('order.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Orders
    </a>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card-box">
            <form action="{{ route('payment.store') }}" method="POST">
                @csrf

                <div class="section-divider">Payment Details</div>

                <div class="mb-3">
                    <label class="form-label">Order</label>
                    <select name="order_id" class="form-select" id="orderSelect" required>
                        <option value="">-- Select Order --</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->order_id }}"
                                data-total="{{ $order->total_amount }}"
                                {{ isset($selectedOrderId) && $selectedOrderId == $order->order_id ? 'selected' : '' }}>
                                Order #{{ $order->order_id }} —
                                {{ $order->customer->first_name }} {{ $order->customer->last_name }} —
                                ₱{{ number_format($order->total_amount, 2) }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Only Delivered orders are shown.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Amount Due</label>
                    <input type="text" class="form-control" id="amountDue" disabled
                           placeholder="Select an order to see amount due">
                </div>

                <div class="mb-3">
                    <label class="form-label">Amount Paid</label>
                    <input type="number" step="0.01" name="amount_paid"
                           class="form-control" id="amountPaid" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Payment Date</label>
                    <input type="date" name="payment_date"
                           class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="Cash">Cash</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-check-lg me-1"></i> Save Payment
                    </button>
                    <a href="{{ route('order.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card-box">
            <div class="card-box-title">How Payment Works</div>
            <div class="alert-item info mb-2">
                <i class="bi bi-info-circle-fill"></i>
                <span>Only orders with status <strong>Delivered</strong> can be paid.</span>
            </div>
            <div class="alert-item info mb-2">
                <i class="bi bi-info-circle-fill"></i>
                <span>The amount due is automatically filled from the order total.</span>
            </div>
            <div class="alert-item warning">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>After payment, the order status updates to <strong>Paid</strong>.</span>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const orderSelect = document.getElementById('orderSelect');
    const amountDue   = document.getElementById('amountDue');
    const amountPaid  = document.getElementById('amountPaid');

    function updateAmount() {
        const selected = orderSelect.options[orderSelect.selectedIndex];
        const total    = selected.dataset.total;
        if (total) {
            amountDue.value  = '₱' + parseFloat(total).toFixed(2);
            amountPaid.value = parseFloat(total).toFixed(2);
        } else {
            amountDue.value  = '';
            amountPaid.value = '';
        }
    }

    orderSelect.addEventListener('change', updateAmount);

    // Auto-trigger on page load if order is pre-selected
    if (orderSelect.value) updateAmount();
</script>
@endpush