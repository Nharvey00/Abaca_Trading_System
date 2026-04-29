@extends('dashboard')
@section('title', 'Dashboard')

@section('content')

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e8f5e9;">
                <i class="bi bi-boxes text-success"></i>
            </div>
            <div class="stat-value">{{ number_format($totalStock) }}</div>
            <div class="stat-label">Total Stock (kg)</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff8e1;">
                <i class="bi bi-exclamation-triangle-fill" style="color:#f4c430;"></i>
            </div>
            <div class="stat-value">{{ $lowStockCount }}</div>
            <div class="stat-label">Low Stock</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fdecea;">
                <i class="bi bi-x-circle-fill text-danger"></i>
            </div>
            <div class="stat-value">{{ $outOfStockCount }}</div>
            <div class="stat-label">Out of Stock</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e8f5e9;">
                <i class="bi bi-box-arrow-in-down text-success"></i>
            </div>
            <div class="stat-value">{{ number_format($stockInMonth) }}</div>
            <div class="stat-label">Stock-In (Month)</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fdecea;">
                <i class="bi bi-box-arrow-up text-danger"></i>
            </div>
            <div class="stat-value">{{ number_format($stockOutMonth) }}</div>
            <div class="stat-label">Stock-Out (Month)</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e3f2fd;">
                <i class="bi bi-people-fill text-primary"></i>
            </div>
            <div class="stat-value">{{ $supplierCount }}</div>
            <div class="stat-label">Suppliers Active</div>
        </div>
    </div>
</div>

{{-- CHARTS + ACTIVITY --}}
<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card-box">
            <div class="card-box-title">Stock Movement — Monthly</div>
            <canvas id="stockChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card-box h-100">
            <div class="card-box-title">Recent Activity</div>
            @forelse($recentActivity as $activity)
                <div class="activity-item">
                    <span>{{ $activity['description'] }}</span>
                    <span class="act-time">{{ $activity['time'] }}</span>
                </div>
            @empty
                <div class="text-muted" style="font-size:0.85rem;">No recent activity.</div>
            @endforelse
        </div>
    </div>
</div>

{{-- CURRENT STOCK + ALERTS --}}
<div class="row g-3">
    <div class="col-md-7">
        <div class="card-box">
            <div class="card-box-title">Current Stock by Variety</div>
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Grade</th>
                        <th>Stock (kg)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inventories as $inv)
                    <tr>
                        <td><strong>{{ $inv->abaca_type }}</strong></td>
                        <td>{{ number_format($inv->current_stock_kg, 2) }} kg</td>
                        <td>
                            @if($inv->current_stock_kg <= 0)
                                <span class="status-badge badge-empty">Out of Stock</span>
                            @elseif($inv->current_stock_kg <= 500)
                                <span class="status-badge badge-low">Low Stock</span>
                            @else
                                <span class="status-badge badge-available">Available</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card-box h-100">
            <div class="card-box-title">Alerts</div>
            @forelse($alerts as $alert)
                <div class="alert-item {{ $alert['type'] }}">
                    <i class="bi {{ $alert['icon'] }}"></i>
                    <span>{{ $alert['message'] }}</span>
                </div>
            @empty
                <div class="text-muted" style="font-size:0.85rem;">
                    <i class="bi bi-check-circle text-success me-1"></i>
                    All stock levels are good.
                </div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const ctx = document.getElementById('stockChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [
            {
                label: 'Stock In',
                data: {!! json_encode($chartStockIn) !!},
                backgroundColor: 'rgba(45,106,79,0.7)',
                borderRadius: 6,
            },
            {
                label: 'Stock Out',
                data: {!! json_encode($chartStockOut) !!},
                backgroundColor: 'rgba(244,196,48,0.7)',
                borderRadius: 6,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f0f0f0' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush