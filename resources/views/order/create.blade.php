@extends('dashboard')
@section('title', 'New Order')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">New Order</h4>
        <div class="text-muted" style="font-size:0.85rem;">Create a new customer order</div>
    </div>
    <a href="{{ route('order.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Orders
    </a>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card-box">
            <form action="{{ route('order.store') }}" method="POST" id="orderForm">
                @csrf

                {{-- CUSTOMER SECTION --}}
                <div class="section-divider">Customer Details</div>

                @if($customers->count() > 0)
                <div class="d-flex gap-2 mb-3">
                    <button type="button"
                            class="btn btn-sm btn-success"
                            id="btn-existing"
                            onclick="toggleCustomer('existing')">
                        <i class="bi bi-person-check me-1"></i> Select Existing
                    </button>
                    <button type="button"
                            class="btn btn-sm btn-outline-secondary"
                            id="btn-new"
                            onclick="toggleCustomer('new')">
                        <i class="bi bi-person-plus me-1"></i> New Customer
                    </button>
                </div>
                @endif

                {{-- Existing Customer Dropdown --}}
                <div id="section-existing" @if($customers->count() == 0) style="display:none;" @endif>
                    <div class="mb-3">
                        <label class="form-label">Select Customer</label>
                        <select name="existing_customer_id" class="form-select" id="customerSelect">
                            <option value="">-- Select Customer --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->customer_id }}">
                                    {{ $customer->first_name }}
                                    {{ $customer->last_name }}
                                    — {{ $customer->contact_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- New Customer Form --}}
                <div id="section-new" @if($customers->count() > 0) style="display:none;" @endif>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name"
                                   class="form-control @error('first_name') is-invalid @enderror"
                                   value="{{ old('first_name') }}">
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Middle Name</label>
                            <input type="text" name="middle_name" class="form-control"
                                   value="{{ old('middle_name') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name"
                                   class="form-control @error('last_name') is-invalid @enderror"
                                   value="{{ old('last_name') }}">
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Number</label>
                            <input type="text" name="contact_number"
                                   class="form-control @error('contact_number') is-invalid @enderror"
                                   value="{{ old('contact_number') }}">
                            @error('contact_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="address"
                                   class="form-control @error('address') is-invalid @enderror"
                                   value="{{ old('address') }}">
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="alert-item info mb-3">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>This customer will be saved to the customers list automatically.</span>
                    </div>
                </div>

                {{-- ORDER SECTION --}}
                <div class="section-divider">Order Details</div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Employee</label>
                        <select name="employee_id" class="form-select
                                @error('employee_id') is-invalid @enderror" required>
                            <option value="">-- Select Employee --</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->employee_id }}"
                                    {{ old('employee_id') == $employee->employee_id ? 'selected' : '' }}>
                                    {{ $employee->first_name }} {{ $employee->last_name }}
                                    — {{ $employee->role }}
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Order Date</label>
                        <input type="date" name="order_date" class="form-control"
                               value="{{ old('order_date', date('Y-m-d')) }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Abaca Type</label>
                        <select name="abaca_type" class="form-select
                                @error('abaca_type') is-invalid @enderror" required>
                            <option value="">-- Select Type --</option>
                            @foreach($inventories as $inv)
                                <option value="{{ $inv->abaca_type }}"
                                    {{ old('abaca_type') == $inv->abaca_type ? 'selected' : '' }}>
                                    {{ $inv->abaca_type }}
                                </option>
                            @endforeach
                        </select>
                        @error('abaca_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Quantity (kg)</label>
                        <input type="number" step="0.01" name="quantity_kg"
                               class="form-control" id="quantity_kg"
                               value="{{ old('quantity_kg') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Price per kg (₱)</label>
                        <input type="number" step="0.01" name="price_per_kg"
                               class="form-control" id="price_per_kg"
                               value="{{ old('price_per_kg') }}" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Total Amount</label>
                    <input type="text" class="form-control" id="total_amount"
                           disabled placeholder="Auto-calculated">
                    <small class="text-muted">
                        Automatically calculated from quantity × price per kg
                    </small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-check-lg me-1"></i> Save Order
                    </button>
                    <a href="{{ route('order.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box">
            <div class="card-box-title">Order Flow</div>
            <div class="activity-item">
                <span><strong>1.</strong> Select existing customer or add a new one.</span>
            </div>
            <div class="activity-item">
                <span><strong>2.</strong> New customers are saved automatically to the customers list.</span>
            </div>
            <div class="activity-item">
                <span><strong>3.</strong> Agree on abaca type, quantity, and price per kg.</span>
            </div>
            <div class="activity-item">
                <span><strong>4.</strong> Order starts as <strong>Pending</strong> until stock-in is recorded.</span>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function toggleCustomer(type) {
    const existingSection = document.getElementById('section-existing');
    const newSection      = document.getElementById('section-new');
    const btnExisting     = document.getElementById('btn-existing');
    const btnNew          = document.getElementById('btn-new');

    if (type === 'existing') {
        existingSection.style.display = 'block';
        newSection.style.display      = 'none';
        btnExisting.classList.add('btn-success');
        btnExisting.classList.remove('btn-outline-secondary');
        btnNew.classList.remove('btn-success');
        btnNew.classList.add('btn-outline-secondary');
    } else {
        existingSection.style.display = 'none';
        newSection.style.display      = 'block';
        btnNew.classList.add('btn-success');
        btnNew.classList.remove('btn-outline-secondary');
        btnExisting.classList.remove('btn-success');
        btnExisting.classList.add('btn-outline-secondary');
    }
}

document.getElementById('quantity_kg').addEventListener('input', calculate);
document.getElementById('price_per_kg').addEventListener('input', calculate);

function calculate() {
    const qty   = parseFloat(document.getElementById('quantity_kg').value) || 0;
    const price = parseFloat(document.getElementById('price_per_kg').value) || 0;
    document.getElementById('total_amount').value = '₱' + (qty * price).toFixed(2);
}
</script>
@endpush