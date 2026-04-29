<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abaca Trading — @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2d6a4f;
            --primary-dark: #1b4332;
            --accent: #f4c430;
            --accent-hover: #e6b800;
            --sidebar-width: 240px;
            --light-bg: #f8f9f4;
            --card-border: #d8e8d0;
        }

        body {
            background: var(--light-bg);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--primary-dark);
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 24px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand .brand-title {
            color: var(--accent);
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .sidebar-brand .brand-sub {
            color: rgba(255,255,255,0.5);
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-nav {
            padding: 16px 0;
            flex: 1;
        }

        .sidebar-nav .nav-label {
            color: rgba(255,255,255,0.35);
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 8px 20px 4px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            color: #fff;
            background: rgba(255,255,255,0.08);
            border-left-color: var(--accent);
        }

        .sidebar-nav a i {
            font-size: 1rem;
            width: 20px;
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-footer form button {
            display: flex;
            align-items: center;
            gap: 8px;
            background: none;
            border: none;
            color: rgba(255,255,255,0.5);
            font-size: 0.85rem;
            cursor: pointer;
            padding: 0;
            transition: color 0.2s;
        }

        .sidebar-footer form button:hover {
            color: #fff;
        }

        /* ── MAIN ── */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid var(--card-border);
            padding: 12px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .topbar .page-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--primary-dark);
        }

        .topbar .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar .admin-badge {
            background: var(--primary);
            color: #fff;
            border-radius: 20px;
            padding: 4px 14px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .topbar .time-display {
            color: #888;
            font-size: 0.82rem;
        }

        .content-area {
            padding: 28px;
            flex: 1;
        }

        /* ── CARDS ── */
        .stat-card {
            background: #fff;
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 20px;
            height: 100%;
        }

        .stat-card .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            margin-bottom: 12px;
        }

        .stat-card .stat-value {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary-dark);
        }

        .stat-card .stat-label {
            font-size: 0.78rem;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-box {
            background: #fff;
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 20px;
        }

        .card-box .card-box-title {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--primary-dark);
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ── TABLES ── */
        .table thead th {
            background: var(--primary-dark);
            color: #fff;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            padding: 10px 14px;
        }

        .table tbody td {
            font-size: 0.88rem;
            padding: 10px 14px;
            vertical-align: middle;
            border-color: var(--card-border);
        }

        .table tbody tr:hover {
            background: #f0f7f0;
        }

        /* ── BADGES ── */
        .badge-pending   { background: #fff3cd; color: #856404; }
        .badge-stocked   { background: #cff4fc; color: #055160; }
        .badge-delivered { background: #d1ecf1; color: #0c5460; }
        .badge-paid      { background: #d4edda; color: #155724; }
        .badge-available { background: #d4edda; color: #155724; }
        .badge-low       { background: #fff3cd; color: #856404; }
        .badge-empty     { background: #f8d7da; color: #721c24; }

        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* ── BUTTONS ── */
        .btn-primary-custom {
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            font-size: 0.88rem;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-primary-custom:hover {
            background: var(--primary-dark);
            color: #fff;
        }

        .btn-accent {
            background: var(--accent);
            color: var(--primary-dark);
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            font-size: 0.88rem;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-accent:hover {
            background: var(--accent-hover);
            color: var(--primary-dark);
        }

        /* ── FORMS ── */
        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #555;
            margin-bottom: 4px;
        }

        .form-control, .form-select {
            border: 1px solid #dde8d8;
            border-radius: 8px;
            font-size: 0.88rem;
            padding: 8px 12px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(45,106,79,0.1);
        }

        .section-divider {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--primary);
            border-bottom: 2px solid var(--accent);
            padding-bottom: 6px;
            margin-bottom: 16px;
            margin-top: 24px;
        }

        /* ── ALERTS ── */
        .alert-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 8px;
            font-size: 0.85rem;
        }

        .alert-item.danger  { background: #fdf3f3; border-left: 3px solid #dc3545; }
        .alert-item.warning { background: #fffbf0; border-left: 3px solid var(--accent); }
        .alert-item.info    { background: #f0f7ff; border-left: 3px solid #0d6efd; }

        /* ── ACTIVITY ── */
        .activity-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid var(--card-border);
            font-size: 0.84rem;
        }

        .activity-item:last-child { border-bottom: none; }
        .activity-item .act-time  { color: #aaa; font-size: 0.76rem; }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-title"><i class="bi bi-stack me-2"></i>Abaca Trading</div>
        <div class="brand-sub">Fiber to Market</div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Main Menu</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
        <a href="{{ route('order.index') }}" class="{{ request()->routeIs('order.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check-fill"></i> Orders
        </a>
        <a href="{{ route('inventory.index') }}" class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}">
            <i class="bi bi-boxes"></i> Inventory
        </a>
        <a href="{{ route('stock_in.index') }}" class="{{ request()->routeIs('stock_in.*') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-in-down"></i> Stock-In
        </a>
        <a href="{{ route('stock_out.index') }}" class="{{ request()->routeIs('stock_out.*') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-up"></i> Stock-Out
        </a>
        <div class="nav-label mt-3">Management</div>
        <a href="{{ route('supplier.index') }}" class="{{ request()->routeIs('supplier.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Suppliers
        </a>
        <a href="{{ route('customer.index') }}" class="{{ request()->routeIs('customer.*') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i> Customers
        </a>
        <a href="{{ route('employee.index') }}" class="{{ request()->routeIs('employee.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge-fill"></i> Employees
        </a>
        <a href="{{ route('expense.index') }}" class="{{ request()->routeIs('expense.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Expenses
        </a>
    </nav>
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>
</div>

{{-- MAIN --}}
<div class="main-wrapper">
    <div class="topbar">
        <div class="page-title">@yield('title', 'Dashboard')</div>
        <div class="topbar-right">
            <span class="time-display" id="clock"></span>
            <span class="admin-badge">
                <i class="bi bi-person-circle me-1"></i>
                {{ auth()->user()->name ?? 'Admin' }}
            </span>
        </div>
    </div>

    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent = now.toLocaleDateString('en-PH', {
            month: 'short', day: 'numeric', year: 'numeric'
        }) + ' ' + now.toLocaleTimeString('en-PH', {
            hour: '2-digit', minute: '2-digit'
        });
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>
@stack('scripts')
</body>
</html>