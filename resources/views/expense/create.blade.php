@extends('dashboard')
@section('title', 'Add Expense')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Add Expense</h4>
        <div class="text-muted" style="font-size:0.85rem;">Record a business cost</div>
    </div>
    <a href="{{ route('expense.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card-box">
            <form action="{{ route('expense.store') }}" method="POST">
                @csrf

                <div class="section-divider">Expense Details</div>
                <div class="mb-3">
                    <label class="form-label">Employee</label>
                    <select name="employee_id" class="form-select" required>
                        <option value="">-- Select Employee --</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->employee_id }}"
                                {{ old('employee_id') == $employee->employee_id ? 'selected' : '' }}>
                                {{ $employee->first_name }} {{ $employee->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Expense Type</label>
                    <select name="expense_type" class="form-select" required>
                        <option value="">-- Select Type --</option>
                        <option value="Transport"  {{ old('expense_type') == 'Transport'  ? 'selected' : '' }}>Transport</option>
                        <option value="Processing" {{ old('expense_type') == 'Processing' ? 'selected' : '' }}>Processing</option>
                        <option value="Labor"      {{ old('expense_type') == 'Labor'      ? 'selected' : '' }}>Labor</option>
                        <option value="Other"      {{ old('expense_type') == 'Other'      ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Amount (₱)</label>
                        <input type="number" step="0.01" name="amount"
                               class="form-control" value="{{ old('amount') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control"
                               value="{{ old('date', date('Y-m-d')) }}" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3"
                              placeholder="Optional notes...">{{ old('notes') }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-check-lg me-1"></i> Save Expense
                    </button>
                    <a href="{{ route('expense.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card-box">
            <div class="card-box-title">Expense Types</div>
            <div class="activity-item">
                <span><strong>Transport</strong> — Delivery or pickup costs</span>
            </div>
            <div class="activity-item">
                <span><strong>Processing</strong> — Fiber handling costs</span>
            </div>
            <div class="activity-item">
                <span><strong>Labor</strong> — Worker wages</span>
            </div>
            <div class="activity-item">
                <span><strong>Other</strong> — Miscellaneous costs</span>
            </div>
        </div>
    </div>
</div>
@endsection