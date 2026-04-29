@extends('dashboard')
@section('title', 'Edit Expense')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Edit Expense #{{ $expense->expense_id }}</h4>
        <div class="text-muted" style="font-size:0.85rem;">Update expense record</div>
    </div>
    <a href="{{ route('expense.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card-box" style="max-width:600px;">
    <form action="{{ route('expense.update', $expense->expense_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="section-divider">Expense Details</div>
        <div class="mb-3">
            <label class="form-label">Employee</label>
            <select name="employee_id" class="form-select" required>
                @foreach($employees as $employee)
                    <option value="{{ $employee->employee_id }}"
                        {{ $expense->employee_id == $employee->employee_id ? 'selected' : '' }}>
                        {{ $employee->first_name }} {{ $employee->last_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Expense Type</label>
            <select name="expense_type" class="form-select" required>
                <option value="Transport"  {{ $expense->expense_type == 'Transport'  ? 'selected' : '' }}>Transport</option>
                <option value="Processing" {{ $expense->expense_type == 'Processing' ? 'selected' : '' }}>Processing</option>
                <option value="Labor"      {{ $expense->expense_type == 'Labor'      ? 'selected' : '' }}>Labor</option>
                <option value="Other"      {{ $expense->expense_type == 'Other'      ? 'selected' : '' }}>Other</option>
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Amount (₱)</label>
                <input type="number" step="0.01" name="amount"
                       class="form-control" value="{{ $expense->amount }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date"
                       class="form-control" value="{{ $expense->date }}" required>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="3">{{ $expense->notes }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-primary-custom">
                <i class="bi bi-check-lg me-1"></i> Update Expense
            </button>
            <a href="{{ route('expense.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection