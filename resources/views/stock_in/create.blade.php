@extends('dashboard')
@section('title', 'Record Stock-In')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1b4332;">Record Stock-In</h4>
        <div class="text-muted" style="font-size:0.85rem;">
            Record incoming abaca from a supplier
        </div>
    </div>
    <a href="{{ route('stock_in.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card-box">
            <form action="{{ route('stock_in.store') }}" method="POST">
                @csrf

                {{-- SUPPLIER SECTION --}}
                <div class="section-divider">Supplier Details</div>

                @if($suppliers->count() > 0)
                <div class="d-flex gap-2 mb-3">
                    <button type="button"
                            class="btn btn-sm btn-success"
                            id="btn-existing-sup"
                            onclick="toggleSupplier('existing')">
                        <i class="bi bi-person-check me-1"></i> Select Existing
                    </button>
                    <button type="button"
                            class="btn btn-sm btn-outline-secondary"
                            id="btn-new-sup"
                            onclick="toggleSupplier('new')">
                        <i class="bi bi-person-plus me-1"></i> New Supplier
                    </button>
                </div>
                @endif

                {{-- Existing Supplier Dropdown --}}
                <div id="section-existing-sup"
                     @if($suppliers->count() == 0) style="display:none;" @endif>
                    <div class="mb-3">
                        <label class="form-label">Select Supplier</label>
                        <select name="existing_supplier_id" class="form-select">
                            <option value="">-- Select Supplier --</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->supplier_id }}">
                                    {{ $supplier->first_name }}
                                    {{ $supplier->last_name }}
                                    — {{ $supplier->contact_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- New Supplier Form --}}
                <div id="section-new-sup"
                     @if($suppliers->count() > 0) style="display:none;" @endif>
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
                        <span>
                            This supplier will be saved to the suppliers list automatically.
                        </span>
                    </div>
                </div>

                {{-- STOCK-IN DETAILS --}}
                <div class="section-divider">Stock-In Details</div>
                <div class="mb-3">
                    <label class="form-label">Linked Order</label>
                    <select name="order_id" class="form-select" required>
                        <option value="">-- Select Pending Order --</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->order_id }}"
                                {{ old('order_id') == $order->order_id ? 'selected' : '' }}>
                                Order #{{ $order->order_id }} —
                                {{ $order->customer->first_name }}
                                {{ $order->customer->last_name }} —
                                {{ $order->abaca_type }} —
                                {{ number_format($order->quantity_kg, 2) }}kg
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Only Pending orders are shown.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Inventory (Abaca Type)</label>
                    <select name="inventory_id" class="form-select" required>
                        <option value="">-- Select Abaca Type --</option>
                        @foreach($inventories as $inventory)
                            <option value="{{ $inventory->inventory_id }}"
                                {{ old('inventory_id') == $inventory->inventory_id ? 'selected' : '' }}>
                                {{ $inventory->abaca_type }} —
                                {{ number_format($inventory->current_stock_kg, 2) }}kg available
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Employee</label>
                    <select name="employee_id" class="form-select">
                        <option value="">-- Select Employee --</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->employee_id }}"
                                {{ old('employee_id') == $employee->employee_id ? 'selected' : '' }}>
                                {{ $employee->first_name }} {{ $employee->last_name }}
                                — {{ $employee->role }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Quantity (kg)</label>
                        <input type="number" step="0.01" name="quantity_kg"
                               class="form-control" value="{{ old('quantity_kg') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Cost per kg (₱)</label>
                        <input type="number" step="0.01" name="cost_per_kg"
                               class="form-control" value="{{ old('cost_per_kg') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Date Received</label>
                        <input type="date" name="date_received" class="form-control"
                               value="{{ old('date_received', date('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-check-lg me-1"></i> Save Stock-In
                    </button>
                    <a href="{{ route('stock_in.index') }}"
                       class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box mb-3">
            <div class="card-box-title">Current Stock</div>
            @foreach($inventories as $inv)
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span style="font-size:0.88rem; font-weight:600;">
                    {{ $inv->abaca_type }}
                </span>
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
            <div class="card-box-title">Note</div>
            <div class="alert-item info mb-2">
                <i class="bi bi-info-circle-fill"></i>
                <span>
                    Stock-In starts as <strong>Pending</strong>.
                    Click <strong>Receive</strong> when abaca physically arrives
                    to update inventory.
                </span>
            </div>
            <div class="alert-item warning">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>
                    Make sure the abaca type matches the linked order.
                </span>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function toggleSupplier(type) {
    const existingSection = document.getElementById('section-existing-sup');
    const newSection      = document.getElementById('section-new-sup');
    const btnExisting     = document.getElementById('btn-existing-sup');
    const btnNew          = document.getElementById('btn-new-sup');

    if (!existingSection || !newSection) return;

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
</script>
@endpush