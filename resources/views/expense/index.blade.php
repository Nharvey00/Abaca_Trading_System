@extends('dashboard')
@section('title', 'Expenses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Expenses</h4>
        <div class="text-muted" style="font-size:0.85rem;">Track business costs</div>
    </div>
    <a href="{{ route('expense.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> Add Expense
    </a>
</div>

<div class="card-box">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Employee</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $expense)
            <tr>
                <td><span class="text-muted">#{{ $expense->expense_id }}</span></td>
                <td>{{ $expense->employee->first_name }} {{ $expense->employee->last_name }}</td>
                <td>
                    <span class="status-badge badge-stocked">{{ $expense->expense_type }}</span>
                </td>
                <td><strong>₱{{ number_format($expense->amount, 2) }}</strong></td>
                <td style="font-size:0.85rem;">{{ \Carbon\Carbon::parse($expense->date)->format('M d, Y') }}</td>
                <td style="font-size:0.85rem; color:#888;">{{ $expense->notes ?? '—' }}</td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('expense.edit', $expense->expense_id) }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('expense.destroy', $expense->expense_id) }}"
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
                    <div class="mt-2">No expenses yet.</div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection