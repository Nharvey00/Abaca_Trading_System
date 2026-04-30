@extends('dashboard')
@section('title', 'Record Stock-In')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>Record Stock-In</h1>
        <p>Record incoming abaca from a supplier</p>
    </div>
    <a href="{{ route('stock_in.index') }}" class="btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card card-body-pad">
            <form action="{{ route('stock_in.store') }}" method="POST">
                @csrf

                {{-- SUPPLIER --}}
                <div class="form-section-title">Supplier Details</div>

                @if($suppliers->count() > 0)
                <div class="toggle-group mb-3">
                    <button type="button" class="toggle-btn active"
                            id="btn-existing-sup"
                            onclick="toggleSupplier('existing')">
                        Select Existing
                    </button>
                    <button type="button" class="toggle-btn"
                            id="btn-new-sup"
                            onclick="toggleSupplier('new')">
                        New Supplier
                    </button>
                </div>
                @endif

                <div id="section-existing-sup"
                     @if($suppliers->count() == 0) style="display:none;" @endif>
                    <div class="mb-3">
                        <label class="form-label">Supplier</label>
                        <select name="existing_supplier_id" class="form-select">
                            <option value="">-- Select Supplier --</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->supplier_id }}">
                                    {{ $supplier->first_name }} {{ $supplier->last_name }}
                                    — {{ $supplier->contact_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div id="section-new-sup"
                     @if($suppliers->count() > 0) style="display:none;" @endif>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name"
                                   class="form-control @error('first_name') is-invalid @enderror"
                                   value="{{ old('first_name') }}">
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Middle Name</label>
                            <input type="text" name="middle_name" class="form-control"
                                   value="{{ old('middle_name') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name"
                                   class="form-control @error('last_name') is-invalid @enderror"
                                   value="{{ old('last_name') }}">
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Number</label>
                            <input type="text" name="contact_number" class="form-control"
                                   value="{{ old('contact_number') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control"
                                   value="{{ old('address') }}">
                        </div>
                    </div>
                    <div class="alert-strip info mt-3">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>Supplier will be saved to the suppliers list automatically.</span>
                    </div>
                </div>

                {{-- STOCK-IN DETAILS --}}
                <div class="form-section-title">Stock-In Details</div>

                <div class="mb-3">
                    <label class="form-label">Linked Order</label>
                    <select name="order_id" class="form-select" id="orderSelect" required>
                        <option value="">-- Select Pending Order --</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->order_id }}"
                                    data-abaca="{{ $order->abaca_type }}"
                                    data-inventory="{{ $inventories->where('abaca_type', $order->abaca_type)->first()?->inventory_id }}"
                                {{ old('order_id') == $order->order_id ? 'selected' : '' }}>
                                Order #{{ $order->order_id }} —
                                {{ $order->customer->first_name }}
                                {{ $order->customer->last_name }} —
                                {{ $order->abaca_type }} —
                                {{ number_format($order->quantity_kg, 2) }}kg
                            </option>
                        @endforeach
                    </select>
                    <div class="form-hint">Only Pending orders are shown.</div>
                </div>

                {{-- Auto-filled abaca type display --}}
                <div class="mb-3">
                    <label class="form-label">Abaca Type</label>
                    <input type="text" class="form-control" id="abacaDisplay"
                           placeholder="Auto-filled from order" disabled>
                    <input type="hidden" name="inventory_id" id="inventoryId">
                    <div class="form-hint">Automatically set from the selected order.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Handled By</label>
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

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Quantity (kg)</label>
                        <input type="number" step="0.01" name="quantity_kg"
                               class="form-control" value="{{ old('quantity_kg') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Cost per kg (₱)</label>
                        <input type="number" step="0.01" name="cost_per_kg"
                               class="form-control" value="{{ old('cost_per_kg') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date Received</label>
                        <input type="date" name="date_received" class="form-control"
                               value="{{ old('date_received', date('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn-primary">
                        <i class="bi bi-check-lg"></i> Save Stock-In
                    </button>
                    <a href="{{ route('stock_in.index') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-panel mb-3">
            <div class="info-panel-title">Current Stock</div>
            @foreach($inventories as $inv)
            <div class="info-row">
                <span class="label">{{ $inv->abaca_type }}</span>
                <div style="display:flex; align-items:center; gap:8px;">
                    <span class="value">{{ number_format($inv->current_stock_kg, 2) }} kg</span>
                    @if($inv->current_stock_kg <= 0)
                        <span class="badge badge-empty">Empty</span>
                    @elseif($inv->current_stock_kg <= 500)
                        <span class="badge badge-low">Low</span>
                    @else
                        <span class="badge badge-available">OK</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="info-panel">
            <div class="info-panel-title">Stock-In Flow</div>
            <div class="info-row">
                <span class="label">Step 1</span>
                <span class="value">Record stock-in (Pending)</span>
            </div>
            <div class="info-row">
                <span class="label">Step 2</span>
                <span class="value">Click Receive when arrived</span>
            </div>
            <div class="info-row">
                <span class="label">Result</span>
                <span class="value">Inventory updates automatically</span>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Auto-fill abaca type from selected order
const orderSelect = document.getElementById('orderSelect');
const abacaDisplay = document.getElementById('abacaDisplay');
const inventoryId  = document.getElementById('inventoryId');

function updateAbacaFromOrder() {
    const selected = orderSelect.options[orderSelect.selectedIndex];
    if (selected && selected.dataset.abaca) {
        abacaDisplay.value  = selected.dataset.abaca;
        inventoryId.value   = selected.dataset.inventory || '';
    } else {
        abacaDisplay.value  = '';
        inventoryId.value   = '';
    }
}

orderSelect.addEventListener('change', updateAbacaFromOrder);
updateAbacaFromOrder(); // run on load

// Supplier toggle
function toggleSupplier(type) {
    const es  = document.getElementById('section-existing-sup');
    const ns  = document.getElementById('section-new-sup');
    const be  = document.getElementById('btn-existing-sup');
    const bn  = document.getElementById('btn-new-sup');
    if (!es || !ns) return;

    if (type === 'existing') {
        es.style.display = 'block';
        ns.style.display = 'none';
        be.classList.add('active');
        bn.classList.remove('active');
    } else {
        es.style.display = 'none';
        ns.style.display = 'block';
        bn.classList.add('active');
        be.classList.remove('active');
    }
}
</script>
@endpush