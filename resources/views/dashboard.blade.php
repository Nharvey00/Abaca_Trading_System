<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abaca Trading — @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* ── DESIGN TOKENS ── */
        :root {
            --green-900: #1a3a2a;
            --green-800: #1e4d35;
            --green-700: #2d6a4f;
            --green-600: #40916c;
            --green-100: #d8f3dc;
            --green-50:  #f0faf2;
            --gold-500:  #e9c46a;
            --gold-400:  #f4d58d;
            --gold-300:  #fef3c7;
            --neutral-900: #111827;
            --neutral-700: #374151;
            --neutral-500: #6b7280;
            --neutral-300: #d1d5db;
            --neutral-100: #f3f4f6;
            --neutral-50:  #f9fafb;
            --white: #ffffff;
            --sidebar-w: 256px;
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 14px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
            --shadow-lg: 0 10px 30px rgba(0,0,0,0.1);
            --transition: all 0.18s ease;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--neutral-50);
            color: var(--neutral-900);
            min-height: 100vh;
            font-size: 14px;
            line-height: 1.5;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--green-900);
            display: flex;
            flex-direction: column;
            z-index: 200;
            border-right: 1px solid rgba(255,255,255,0.06);
        }

        .sidebar-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 36px; height: 36px;
            background: var(--gold-500);
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; color: var(--green-900);
            flex-shrink: 0;
        }

        .brand-text .title {
            color: var(--white);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.3px;
            line-height: 1.2;
        }

        .brand-text .sub {
            color: rgba(255,255,255,0.35);
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-top: 2px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 12px 0;
            overflow-y: auto;
        }

        .nav-section {
            padding: 14px 16px 4px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            color: rgba(255,255,255,0.25);
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 16px;
            margin: 1px 8px;
            border-radius: var(--radius-sm);
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
        }

        .nav-item i {
            font-size: 15px;
            width: 18px;
            text-align: center;
            flex-shrink: 0;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.07);
            color: var(--white);
        }

        .nav-item.active {
            background: rgba(233,196,106,0.15);
            color: var(--gold-500);
            font-weight: 600;
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: -8px; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 20px;
            background: var(--gold-500);
            border-radius: 0 2px 2px 0;
        }

        .sidebar-footer {
            padding: 12px 8px;
            border-top: 1px solid rgba(255,255,255,0.07);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 16px;
            border-radius: var(--radius-sm);
            background: none;
            border: none;
            color: rgba(255,255,255,0.4);
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }

        .logout-btn:hover {
            background: rgba(239,68,68,0.1);
            color: #fca5a5;
        }

        /* ── MAIN ── */
        .main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--neutral-300);
            padding: 0 28px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topbar-left .page-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--neutral-900);
        }

        .topbar-left .breadcrumb-sep {
            color: var(--neutral-300);
            font-size: 16px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-time {
            font-size: 12px;
            color: var(--neutral-500);
            background: var(--neutral-100);
            padding: 4px 10px;
            border-radius: 20px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px 5px 5px;
            background: var(--neutral-100);
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--neutral-700);
        }

        .topbar-user .avatar {
            width: 26px; height: 26px;
            background: var(--green-700);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: var(--white);
            font-size: 11px;
            font-weight: 700;
        }

        /* ── CONTENT ── */
        .content {
            padding: 28px;
            flex: 1;
        }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .page-header-left h1 {
            font-size: 20px;
            font-weight: 700;
            color: var(--neutral-900);
            letter-spacing: -0.3px;
        }

        .page-header-left p {
            font-size: 13px;
            color: var(--neutral-500);
            margin-top: 2px;
        }

        /* ── CARDS ── */
        .card {
            background: var(--white);
            border: 1px solid var(--neutral-300);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }

        .card-header-bar {
            padding: 16px 20px;
            border-bottom: 1px solid var(--neutral-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header-bar .card-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--neutral-900);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-body-pad {
            padding: 20px;
        }

        /* ── STAT CARDS ── */
        .stat-card {
            background: var(--white);
            border: 1px solid var(--neutral-300);
            border-radius: var(--radius-lg);
            padding: 20px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .stat-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-1px);
        }

        .stat-card .stat-icon-wrap {
            width: 40px; height: 40px;
            border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
            font-size: 17px;
            margin-bottom: 14px;
        }

        .stat-card .stat-val {
            font-size: 26px;
            font-weight: 800;
            color: var(--neutral-900);
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .stat-card .stat-lbl {
            font-size: 11px;
            font-weight: 600;
            color: var(--neutral-500);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-top: 4px;
        }

        /* ── TABLE ── */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead th {
            background: var(--neutral-50);
            color: var(--neutral-500);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            padding: 10px 16px;
            border-bottom: 1px solid var(--neutral-300);
            white-space: nowrap;
        }

        .data-table tbody td {
            padding: 13px 16px;
            font-size: 13.5px;
            color: var(--neutral-700);
            border-bottom: 1px solid var(--neutral-100);
            vertical-align: middle;
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .data-table tbody tr:hover td {
            background: var(--neutral-50);
        }

        .cell-primary {
            font-weight: 600;
            color: var(--neutral-900);
        }

        .cell-sub {
            font-size: 11.5px;
            color: var(--neutral-500);
            margin-top: 1px;
        }

        /* ── BADGES ── */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .badge-pending   { background: #fef9c3; color: #854d0e; }
        .badge-stocked   { background: #dbeafe; color: #1e40af; }
        .badge-delivered { background: #dcfce7; color: #166534; }
        .badge-paid      { background: #d1fae5; color: #065f46; }
        .badge-available { background: #dcfce7; color: #166534; }
        .badge-low       { background: #fef9c3; color: #854d0e; }
        .badge-empty     { background: #fee2e2; color: #991b1b; }
        .badge-received  { background: #dcfce7; color: #166534; }
        .badge-neutral   { background: var(--neutral-100); color: var(--neutral-500); }

        /* ── BUTTONS ── */
        .btn-primary {
            background: var(--green-700);
            color: var(--white);
            border: none;
            border-radius: var(--radius-sm);
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-primary:hover {
            background: var(--green-800);
            color: var(--white);
        }

        .btn-secondary {
            background: var(--white);
            color: var(--neutral-700);
            border: 1px solid var(--neutral-300);
            border-radius: var(--radius-sm);
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background: var(--neutral-50);
            color: var(--neutral-900);
        }

        .btn-gold {
            background: var(--gold-500);
            color: var(--green-900);
            border: none;
            border-radius: var(--radius-sm);
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-gold:hover {
            background: var(--gold-400);
            color: var(--green-900);
        }

        .btn-danger {
            background: var(--white);
            color: #dc2626;
            border: 1px solid #fecaca;
            border-radius: var(--radius-sm);
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-decoration: none;
        }

        .btn-danger:hover {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-icon {
            background: var(--white);
            color: var(--neutral-500);
            border: 1px solid var(--neutral-300);
            border-radius: var(--radius-sm);
            padding: 6px 10px;
            font-size: 13px;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .btn-icon:hover {
            background: var(--neutral-50);
            color: var(--neutral-900);
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }

        .actions-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* ── FORMS ── */
        .form-section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--green-700);
            padding-bottom: 8px;
            border-bottom: 2px solid var(--gold-500);
            margin-bottom: 16px;
            margin-top: 24px;
        }

        .form-section-title:first-child {
            margin-top: 0;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--neutral-700);
            margin-bottom: 5px;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid var(--neutral-300);
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            color: var(--neutral-900);
            background: var(--white);
            transition: var(--transition);
            outline: none;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--green-600);
            box-shadow: 0 0 0 3px rgba(64,145,108,0.12);
        }

        .form-control:disabled {
            background: var(--neutral-50);
            color: var(--neutral-500);
        }

        .form-hint {
            font-size: 11.5px;
            color: var(--neutral-500);
            margin-top: 4px;
        }

        .is-invalid { border-color: #dc2626 !important; }
        .invalid-feedback { color: #dc2626; font-size: 11.5px; margin-top: 3px; }

        /* ── TOGGLE BUTTONS ── */
        .toggle-group {
            display: inline-flex;
            background: var(--neutral-100);
            border-radius: var(--radius-sm);
            padding: 3px;
            gap: 2px;
            margin-bottom: 16px;
        }

        .toggle-btn {
            padding: 6px 14px;
            border-radius: 4px;
            border: none;
            background: none;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--neutral-500);
            cursor: pointer;
            transition: var(--transition);
        }

        .toggle-btn.active {
            background: var(--white);
            color: var(--green-700);
            box-shadow: var(--shadow-sm);
        }

        /* ── INFO PANEL ── */
        .info-panel {
            background: var(--neutral-50);
            border: 1px solid var(--neutral-300);
            border-radius: var(--radius-md);
            padding: 16px;
        }

        .info-panel-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--neutral-500);
            margin-bottom: 12px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            border-bottom: 1px solid var(--neutral-300);
            font-size: 13px;
        }

        .info-row:last-child { border-bottom: none; }
        .info-row .label { color: var(--neutral-500); }
        .info-row .value { font-weight: 600; color: var(--neutral-900); }

        /* ── PROGRESS BAR ── */
        .progress-wrap {
            background: var(--neutral-100);
            border-radius: 20px;
            height: 6px;
            overflow: hidden;
            margin-top: 4px;
        }

        .progress-fill {
            height: 100%;
            border-radius: 20px;
            background: var(--green-600);
            transition: width 0.3s ease;
        }

        /* ── ALERT ITEMS ── */
        .alert-strip {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            margin-bottom: 8px;
        }

        .alert-strip.info    { background: #eff6ff; border-left: 3px solid #3b82f6; color: #1e40af; }
        .alert-strip.warning { background: #fffbeb; border-left: 3px solid var(--gold-500); color: #92400e; }
        .alert-strip.danger  { background: #fef2f2; border-left: 3px solid #ef4444; color: #991b1b; }
        .alert-strip.success { background: #f0fdf4; border-left: 3px solid var(--green-600); color: #166534; }

        /* ── EMPTY STATE ── */
        .empty-state {
            padding: 48px 24px;
            text-align: center;
            color: var(--neutral-500);
        }

        .empty-state i {
            font-size: 36px;
            display: block;
            margin-bottom: 12px;
            opacity: 0.4;
        }

        .empty-state p {
            font-size: 13.5px;
        }

        /* ── MODAL ── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-box {
            background: var(--white);
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 520px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }

        .modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--neutral-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-header .modal-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--neutral-900);
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 18px;
            color: var(--neutral-500);
            cursor: pointer;
            padding: 2px;
            line-height: 1;
        }

        .modal-body { padding: 24px; }
        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--neutral-100);
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        /* ── RECEIPT ── */
        .receipt {
            border: 1px solid var(--neutral-300);
            border-radius: var(--radius-md);
            overflow: hidden;
        }

        .receipt-header {
            background: var(--green-900);
            color: var(--white);
            padding: 20px;
            text-align: center;
        }

        .receipt-header .biz-name {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .receipt-header .biz-sub {
            font-size: 11px;
            color: var(--gold-400);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 2px;
        }

        .receipt-body {
            padding: 16px;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 13px;
            border-bottom: 1px dashed var(--neutral-200);
        }

        .receipt-row:last-child { border-bottom: none; }
        .receipt-row .r-label { color: var(--neutral-500); }
        .receipt-row .r-value { font-weight: 600; }

        .receipt-total {
            background: var(--green-50);
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            font-size: 15px;
            font-weight: 800;
            color: var(--green-800);
            border-top: 2px solid var(--green-100);
        }

        /* ── ALERTS (Bootstrap overrides) ── */
        .alert {
            border-radius: var(--radius-md);
            font-size: 13.5px;
            padding: 12px 16px;
            border: none;
            margin-bottom: 20px;
        }

        .alert-success { background: #f0fdf4; color: #166534; border-left: 3px solid var(--green-600); }
        .alert-danger  { background: #fef2f2; color: #991b1b; border-left: 3px solid #ef4444; }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--neutral-300); border-radius: 3px; }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo">
            <i class="bi bi-stack"></i>
        </div>
        <div class="brand-text">
            <div class="title">Abaca Trading</div>
            <div class="sub">Fiber to Market</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">Main</div>
        <a href="{{ route('dashboard') }}"
           class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-squares-fill"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('order.index') }}"
           class="nav-item {{ request()->routeIs('order.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check-fill"></i>
            <span>Orders</span>
        </a>
        <a href="{{ route('inventory.index') }}"
           class="nav-item {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
            <i class="bi bi-archive-fill"></i>
            <span>Inventory</span>
        </a>
        <a href="{{ route('stock_in.index') }}"
           class="nav-item {{ request()->routeIs('stock_in.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-down-circle-fill"></i>
            <span>Stock-In</span>
        </a>
        <a href="{{ route('stock_out.index') }}"
           class="nav-item {{ request()->routeIs('stock_out.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-up-circle-fill"></i>
            <span>Stock-Out</span>
        </a>

        <div class="nav-section">Records</div>
        <a href="{{ route('delivery.index') }}"
           class="nav-item {{ request()->routeIs('delivery.*') ? 'active' : '' }}">
            <i class="bi bi-truck-front-fill"></i>
            <span>Deliveries</span>
        </a>
        <a href="{{ route('payment.index') }}"
           class="nav-item {{ request()->routeIs('payment.*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i>
            <span>Payments</span>
        </a>
        <a href="{{ route('expense.index') }}"
           class="nav-item {{ request()->routeIs('expense.*') ? 'active' : '' }}">
            <i class="bi bi-receipt-cutoff"></i>
            <span>Expenses</span>
        </a>

        <div class="nav-section">Management</div>
        <a href="{{ route('supplier.index') }}"
           class="nav-item {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Suppliers</span>
        </a>
        <a href="{{ route('customer.index') }}"
           class="nav-item {{ request()->routeIs('customer.*') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i>
            <span>Customers</span>
        </a>
        <a href="{{ route('employee.index') }}"
           class="nav-item {{ request()->routeIs('employee.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge-fill"></i>
            <span>Employees</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-left"></i>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</aside>

{{-- MAIN --}}
<div class="main">
    <header class="topbar">
        <div class="topbar-left">
            <span class="page-name">@yield('title', 'Dashboard')</span>
        </div>
        <div class="topbar-right">
            <span class="topbar-time" id="clock"></span>
            <div class="topbar-user">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                {{ auth()->user()->name ?? 'Admin' }}
            </div>
        </div>
    </header>

    <main class="content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent =
            now.toLocaleDateString('en-PH', { month: 'short', day: 'numeric', year: 'numeric' }) +
            ' ' +
            now.toLocaleTimeString('en-PH', { hour: '2-digit', minute: '2-digit' });
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>
@stack('scripts')
</body>
</html>