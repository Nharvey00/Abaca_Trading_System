@extends('dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Orders</h2>
    <a href="{{ route('order.create') }}" class="btn btn-success">+ Add Order</a>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-success">
        <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Employee</th>
            <th>Abaca Type</th>
            <th>Quantity (kg)</th>
            <th>Price/kg</th>
            <th>Total Amount</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>{{ $order->order_id }}</td>
            <td>{{ $order->customer->first_name }} {{ $order->customer->last_name }}</td>
            <td>{{ $order->employee->first_name }} {{ $order->employee->last_name }}</td>
            <td>{{ $order->abaca_type }}</td>
            <td>{{ $order->quantity_kg }} kg</td>
            <td>₱{{ $order->price_per_kg }}</td>
            <td>₱{{ $order->total_amount }}</td>
            <td>{{ $order->order_date }}</td>
            <td>
                <span class="badge 
                    @if($order->status == 'Pending') bg-warning
                    @elseif($order->status == 'Stocked') bg-info
                    @elseif($order->status == 'Delivered') bg-primary
                    @elseif($order->status == 'Paid') bg-success
                    @endif">
                    {{ $order->status }}
                </span>
            </td>
            <td>
                <a href="{{ route('order.edit', $order->order_id) }}"
                   class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('order.destroy', $order->order_id) }}"
                      method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Delete this order?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection