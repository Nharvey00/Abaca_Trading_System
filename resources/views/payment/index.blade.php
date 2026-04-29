@extends('dashboard')
@section('title', 'Payments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Payments</h4>
        <div class="text-muted" style="font-size:0.85rem;">Track buyer payments</div>
    </div>
    <a href="{{ route('payment.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> Record Payment
    </a>
</div>

<div class="card-box">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Order</th>
                <th>Customer</th>
                <th>Amount Paid</th>
                <th>Payment Date</th>
                <th>Method</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
            <tr>
                <td><span class="text-muted">#{{ $payment->payment_id }}</span></td>
                <td>Order #{{ $payment->order->order_id }}</td>
                <td>{{ $payment->order->customer->first_name }} {{ $payment->order->customer->last_name }}</td>
                <td><strong>₱{{ number_format($payment->amount_paid, 2) }}</strong></td>
                <td style="font-size:0.85rem;">{{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}</td>
                <td>
                    <span class="status-badge badge-available">{{ $payment->payment_method }}</span>
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('payment.edit', $payment->payment_id) }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('payment.destroy', $payment->payment_id) }}"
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
                    <div class="mt-2">No payments yet.</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection