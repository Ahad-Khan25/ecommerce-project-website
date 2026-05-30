<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SwiftShip') — Electronics & Shipping</title>

    <!-- Google Fonts: Outfit (headings) + Inter (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ── DESIGN TOKENS ── */
        :root {
            --navy:        #0A0F1E;
            --navy-mid:    #0D1526;
            --navy-card:   #111827;
            --navy-border: #1E2A3A;
            --electric:    #00C2FF;
            --electric-dim:#0099CC;
            --accent:      #FF6B2B;
            --accent-dim:  #E55A1F;
            --success:     #00D48A;
            --warning:     #FFB800;
            --danger:      #FF4757;
            --text-main:   #E8EAED;
            --text-muted:  #8A95A3;
            --text-faint:  #4A5568;
            --card-radius: 12px;
            --btn-radius:  8px;
            --transition:  0.2s ease;
        }

        /* ── BASE ── */
        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--navy);
            color: var(--text-main);
            min-height: 100vh;
            font-size: 15px;
            line-height: 1.65;
        }

        h1,h2,h3,h4,h5,h6 {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            color: var(--text-main);
        }

        a { color: var(--electric); text-decoration: none; transition: color var(--transition); }
        a:hover { color: #33CFFF; }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--navy-mid); }
        ::-webkit-scrollbar-thumb { background: var(--navy-border); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--electric-dim); }

        /* ── NAVBAR ── */
        .navbar-main {
            background: rgba(10,15,30,0.97);
            border-bottom: 1px solid var(--navy-border);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 1030;
            padding: 0.75rem 0;
        }

        .navbar-brand-text {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            color: var(--text-main) !important;
            letter-spacing: -0.5px;
        }

        .navbar-brand-text span { color: var(--electric); }

        .nav-link-main {
            color: var(--text-muted) !important;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.4rem 0.85rem !important;
            border-radius: 6px;
            transition: color var(--transition), background var(--transition);
        }

        .nav-link-main:hover,
        .nav-link-main.active {
            color: var(--text-main) !important;
            background: rgba(0,194,255,0.08);
        }

        .nav-cart-badge {
            position: relative;
            display: inline-flex;
        }

        .cart-count {
            position: absolute;
            top: -6px;
            right: -8px;
            background: var(--accent);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
        }

        .btn-nav-login {
            border: 1px solid var(--navy-border);
            color: var(--text-muted);
            background: transparent;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.4rem 1rem;
            border-radius: var(--btn-radius);
            transition: all var(--transition);
        }

        .btn-nav-login:hover {
            border-color: var(--electric);
            color: var(--electric);
            background: rgba(0,194,255,0.05);
        }

        .btn-nav-register {
            background: var(--electric);
            color: var(--navy);
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.4rem 1rem;
            border-radius: var(--btn-radius);
            border: none;
            transition: all var(--transition);
        }

        .btn-nav-register:hover {
            background: #33CFFF;
            color: var(--navy);
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(0,194,255,0.3);
        }

        /* ── CARDS ── */
        .card-dark {
            background: var(--navy-card);
            border: 1px solid var(--navy-border);
            border-radius: var(--card-radius);
        }

        .card-dark:hover {
            border-color: rgba(0,194,255,0.25);
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
        }

        /* ── BUTTONS ── */
        .btn-electric {
            background: var(--electric);
            color: var(--navy);
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            border: none;
            border-radius: var(--btn-radius);
            transition: all var(--transition);
        }

        .btn-electric:hover {
            background: #33CFFF;
            color: var(--navy);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0,194,255,0.35);
        }

        .btn-outline-electric {
            background: transparent;
            color: var(--electric);
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            border: 1.5px solid var(--electric);
            border-radius: var(--btn-radius);
            transition: all var(--transition);
        }

        .btn-outline-electric:hover {
            background: rgba(0,194,255,0.1);
            color: var(--electric);
            border-color: var(--electric);
        }

        .btn-accent {
            background: var(--accent);
            color: #fff;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            border: none;
            border-radius: var(--btn-radius);
            transition: all var(--transition);
        }

        .btn-accent:hover {
            background: var(--accent-dim);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(255,107,43,0.35);
        }

        /* ── FORM CONTROLS ── */
        .form-control-dark,
        .form-select-dark {
            background: var(--navy-mid);
            border: 1px solid var(--navy-border);
            color: var(--text-main);
            border-radius: var(--btn-radius);
            padding: 0.6rem 0.9rem;
            font-size: 0.9rem;
            transition: border-color var(--transition), box-shadow var(--transition);
        }

        .form-control-dark:focus,
        .form-select-dark:focus {
            background: var(--navy-mid);
            border-color: var(--electric);
            color: var(--text-main);
            box-shadow: 0 0 0 3px rgba(0,194,255,0.15);
            outline: none;
        }

        .form-control-dark::placeholder { color: var(--text-faint); }

        .form-label-dark {
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 0.4rem;
        }

        /* ── BADGES ── */
        .badge-electric { background: rgba(0,194,255,0.15); color: var(--electric); font-weight: 500; }
        .badge-success  { background: rgba(0,212,138,0.15); color: var(--success);  font-weight: 500; }
        .badge-warning  { background: rgba(255,184,0,0.15);  color: var(--warning);  font-weight: 500; }
        .badge-danger   { background: rgba(255,71,87,0.15);  color: var(--danger);   font-weight: 500; }
        .badge-accent   { background: rgba(255,107,43,0.15); color: var(--accent);   font-weight: 500; }
        .badge-muted    { background: rgba(255,255,255,0.06);color: var(--text-muted);font-weight: 500; }
        .badge-purple   { background: rgba(147,112,219,0.15);color: #9370DB;          font-weight: 500; }
        .badge-orange   { background: rgba(255,140,0,0.15);  color: #FF8C00;          font-weight: 500; }

        /* ── STATUS BADGES ── */
        .status-badge {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.4px;
            padding: 0.3em 0.75em;
            border-radius: 20px;
            text-transform: uppercase;
        }

        /* ── DIVIDER ── */
        .divider-dark {
            border-color: var(--navy-border);
            opacity: 1;
        }

        /* ── SECTION TITLE ── */
        .section-eyebrow {
            font-family: 'Outfit', sans-serif;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--electric);
        }

        .section-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            color: var(--text-main);
        }

        /* ── ALERTS ── */
        .alert-dark-success {
            background: rgba(0,212,138,0.08);
            border: 1px solid rgba(0,212,138,0.2);
            color: var(--success);
            border-radius: var(--btn-radius);
        }

        .alert-dark-error {
            background: rgba(255,71,87,0.08);
            border: 1px solid rgba(255,71,87,0.2);
            color: var(--danger);
            border-radius: var(--btn-radius);
        }

        .alert-dark-info {
            background: rgba(0,194,255,0.08);
            border: 1px solid rgba(0,194,255,0.2);
            color: var(--electric);
            border-radius: var(--btn-radius);
        }

        /* ── PAGINATION ── */
        .pagination .page-link {
            background: var(--navy-card);
            border-color: var(--navy-border);
            color: var(--text-muted);
            border-radius: 6px !important;
            margin: 0 2px;
        }

        .pagination .page-link:hover {
            background: rgba(0,194,255,0.1);
            border-color: var(--electric);
            color: var(--electric);
        }

        .pagination .page-item.active .page-link {
            background: var(--electric);
            border-color: var(--electric);
            color: var(--navy);
            font-weight: 600;
        }

        /* ── TABLE ── */
        .table-dark-custom {
            color: var(--text-main);
            border-color: var(--navy-border);
        }

        .table-dark-custom thead th {
            background: var(--navy-mid);
            border-color: var(--navy-border);
            color: var(--text-muted);
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 0.9rem 1rem;
        }

        .table-dark-custom tbody td {
            background: transparent;
            border-color: var(--navy-border);
            padding: 0.85rem 1rem;
            vertical-align: middle;
            font-size: 0.88rem;
        }

        .table-dark-custom tbody tr:hover td {
            background: rgba(0,194,255,0.03);
        }

        /* ── FOOTER ── */
        .footer-main {
            background: var(--navy-mid);
            border-top: 1px solid var(--navy-border);
            padding: 3rem 0 1.5rem;
            margin-top: 4rem;
        }

        .footer-heading {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            color: var(--text-main);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .footer-link {
            display: block;
            color: var(--text-muted);
            font-size: 0.85rem;
            padding: 0.2rem 0;
            transition: color var(--transition);
        }

        .footer-link:hover { color: var(--electric); }

        /* ── TOAST / FLASH ── */
        .flash-container {
            position: fixed;
            top: 80px;
            right: 1.5rem;
            z-index: 2000;
            min-width: 300px;
            max-width: 420px;
        }

        .flash-toast {
            background: var(--navy-card);
            border: 1px solid var(--navy-border);
            border-radius: var(--card-radius);
            padding: 1rem 1.2rem;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.5);
            animation: slideInRight 0.3s ease;
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to   { transform: translateX(0);    opacity: 1; }
        }

        /* ── PRODUCT CARD ── */
        .product-card {
            background: var(--navy-card);
            border: 1px solid var(--navy-border);
            border-radius: var(--card-radius);
            overflow: hidden;
            transition: transform var(--transition), border-color var(--transition), box-shadow var(--transition);
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-4px);
            border-color: rgba(0,194,255,0.3);
            box-shadow: 0 12px 40px rgba(0,0,0,0.5);
        }

        .product-card-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: var(--navy-mid);
        }

        .product-card-img-placeholder {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, var(--navy-mid) 0%, #0D1F35 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-faint);
            font-size: 3rem;
        }

        .product-price-original {
            color: var(--text-faint);
            text-decoration: line-through;
            font-size: 0.82rem;
        }

        .product-price-sale {
            color: var(--electric);
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            font-size: 1.1rem;
        }

        .product-price-regular {
            color: var(--text-main);
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            font-size: 1.1rem;
        }

        .discount-tag {
            background: var(--accent);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.2em 0.55em;
            border-radius: 4px;
            font-family: 'Outfit', sans-serif;
        }

        /* ── STAT CARD ── */
        .stat-card {
            background: var(--navy-card);
            border: 1px solid var(--navy-border);
            border-radius: var(--card-radius);
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: var(--electric);
            opacity: 0.6;
        }

        .stat-card.accent::before { background: var(--accent); }
        .stat-card.success::before { background: var(--success); }
        .stat-card.warning::before { background: var(--warning); }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .stat-icon.electric { background: rgba(0,194,255,0.12); color: var(--electric); }
        .stat-icon.accent   { background: rgba(255,107,43,0.12); color: var(--accent); }
        .stat-icon.success  { background: rgba(0,212,138,0.12);  color: var(--success); }
        .stat-icon.warning  { background: rgba(255,184,0,0.12);  color: var(--warning); }

        .stat-value {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--text-main);
            line-height: 1.1;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.82rem;
            font-weight: 500;
        }

        /* ── SIDEBAR NAV (Dashboard & Admin) ── */
        .sidebar {
            background: var(--navy-mid);
            border-right: 1px solid var(--navy-border);
            min-height: calc(100vh - 62px);
            padding: 1.5rem 0;
            position: sticky;
            top: 62px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            color: var(--text-muted);
            font-size: 0.88rem;
            font-weight: 500;
            padding: 0.6rem 1.5rem;
            border-radius: 0;
            transition: all var(--transition);
            border-left: 3px solid transparent;
        }

        .sidebar-link:hover {
            color: var(--text-main);
            background: rgba(0,194,255,0.05);
            border-left-color: rgba(0,194,255,0.3);
        }

        .sidebar-link.active {
            color: var(--electric);
            background: rgba(0,194,255,0.08);
            border-left-color: var(--electric);
        }

        .sidebar-label {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--text-faint);
            padding: 1rem 1.5rem 0.4rem;
        }

        /* ── PAGE HEADER ── */
        .page-header {
            background: var(--navy-mid);
            border-bottom: 1px solid var(--navy-border);
            padding: 2rem 0;
        }

        /* ── TRACK TIMELINE ── */
        .timeline-step {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding-bottom: 1.5rem;
            position: relative;
        }

        .timeline-step::before {
            content: '';
            position: absolute;
            left: 17px;
            top: 36px;
            bottom: 0;
            width: 2px;
            background: var(--navy-border);
        }

        .timeline-step:last-child::before { display: none; }

        .timeline-dot {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .timeline-dot.active {
            background: rgba(0,194,255,0.15);
            border: 2px solid var(--electric);
            color: var(--electric);
        }

        .timeline-dot.done {
            background: rgba(0,212,138,0.15);
            border: 2px solid var(--success);
            color: var(--success);
        }

        .timeline-dot.pending {
            background: var(--navy-border);
            border: 2px solid var(--navy-border);
            color: var(--text-faint);
        }

        /* ── HERO GLOW EFFECT ── */
        .hero-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0,194,255,0.06) 0%, transparent 70%);
            pointer-events: none;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .sidebar { min-height: auto; position: static; }
            .stat-value { font-size: 1.4rem; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ─── NAVBAR ─── --}}
<nav class="navbar-main">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between w-100">

            {{-- Brand --}}
            <a href="{{ route('home') }}" class="navbar-brand-text text-decoration-none me-4">
                <i class="bi bi-lightning-charge-fill me-1" style="color:var(--electric)"></i>
                Swift<span>Ship</span>
            </a>

            {{-- Nav Links (desktop) --}}
            <div class="d-none d-lg-flex align-items-center gap-1 flex-grow-1">
                <a href="{{ route('home') }}" class="nav-link-main {{ request()->routeIs('home') ? 'active' : '' }}">
                    Home
                </a>
                <a href="{{ route('products.index') }}" class="nav-link-main {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    Products
                </a>
                <a href="{{ route('shipping.track') }}" class="nav-link-main {{ request()->routeIs('shipping.track*') ? 'active' : '' }}">
                    Track Shipment
                </a>
                @auth
                    <a href="{{ route('shipping.create') }}" class="nav-link-main {{ request()->routeIs('shipping.create') ? 'active' : '' }}">
                        Ship Package
                    </a>
                @endauth
            </div>

            {{-- Right Side --}}
            <div class="d-flex align-items-center gap-2">

                @auth
                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}" class="nav-cart-badge btn-nav-login px-3 py-2 rounded-2 text-decoration-none">
                        <i class="bi bi-bag" style="font-size:1rem"></i>
                        @php
                            $cartCount = auth()->user()->cart?->items->sum('quantity') ?? 0;
                        @endphp
                        @if($cartCount > 0)
                            <span class="cart-count">{{ $cartCount }}</span>
                        @endif
                    </a>

                    {{-- User dropdown --}}
                    <div class="dropdown">
                        <button class="btn btn-nav-login d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                            <div style="width:26px;height:26px;border-radius:50%;background:rgba(0,194,255,0.15);display:flex;align-items:center;justify-content:center;font-size:0.75rem;color:var(--electric)">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="d-none d-md-inline" style="font-size:0.85rem;max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                                {{ auth()->user()->name }}
                            </span>
                            <i class="bi bi-chevron-down" style="font-size:0.65rem;opacity:0.6"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" style="background:var(--navy-card);border:1px solid var(--navy-border);min-width:200px;border-radius:var(--card-radius);padding:0.5rem;margin-top:0.5rem">
                            @if(auth()->user()->isAdmin())
                                <li>
                                    <a class="dropdown-item rounded-2 py-2" href="{{ route('admin.dashboard') }}" style="color:var(--electric);font-size:0.85rem">
                                        <i class="bi bi-shield-check me-2"></i>Admin Panel
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider" style="border-color:var(--navy-border);margin:0.4rem 0"></li>
                            @endif
                            <li>
                                <a class="dropdown-item rounded-2 py-2" href="{{ route('dashboard') }}" style="color:var(--text-main);font-size:0.85rem">
                                    <i class="bi bi-speedometer2 me-2" style="color:var(--text-muted)"></i>Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2" href="{{ route('orders.history') }}" style="color:var(--text-main);font-size:0.85rem">
                                    <i class="bi bi-receipt me-2" style="color:var(--text-muted)"></i>My Orders
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2" href="{{ route('shipping.index') }}" style="color:var(--text-main);font-size:0.85rem">
                                    <i class="bi bi-truck me-2" style="color:var(--text-muted)"></i>My Shipments
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2" href="{{ route('dashboard.profile') }}" style="color:var(--text-main);font-size:0.85rem">
                                    <i class="bi bi-person me-2" style="color:var(--text-muted)"></i>Profile
                                </a>
                            </li>
                            <li><hr class="dropdown-divider" style="border-color:var(--navy-border);margin:0.4rem 0"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item rounded-2 py-2" style="color:var(--danger);font-size:0.85rem;background:transparent;border:none;width:100%;text-align:left">
                                        <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>

                @else
                    <a href="{{ route('login') }}" class="btn btn-nav-login">Sign In</a>
                    <a href="{{ route('register') }}" class="btn btn-nav-register">Get Started</a>
                @endauth

                {{-- Mobile hamburger --}}
                <button class="d-lg-none btn-nav-login btn border-0 px-2" id="mobileMenuToggle" type="button">
                    <i class="bi bi-list" style="font-size:1.2rem"></i>
                </button>
            </div>
        </div>

        {{-- Mobile Nav --}}
        <div class="d-lg-none" id="mobileMenu" style="display:none!important;padding-top:1rem;border-top:1px solid var(--navy-border);margin-top:0.75rem">
            <a href="{{ route('home') }}" class="nav-link-main d-block mb-1">Home</a>
            <a href="{{ route('products.index') }}" class="nav-link-main d-block mb-1">Products</a>
            <a href="{{ route('shipping.track') }}" class="nav-link-main d-block mb-1">Track Shipment</a>
            @auth
                <a href="{{ route('shipping.create') }}" class="nav-link-main d-block mb-1">Ship Package</a>
                <a href="{{ route('dashboard') }}" class="nav-link-main d-block mb-1">Dashboard</a>
            @endauth
        </div>
    </div>
</nav>

{{-- ─── FLASH MESSAGES ─── --}}
<div class="flash-container">
    @if(session('success'))
        <div class="flash-toast" id="flash-success">
            <i class="bi bi-check-circle-fill" style="color:var(--success);font-size:1.1rem;flex-shrink:0;margin-top:1px"></i>
            <div>
                <div style="font-weight:600;font-size:0.88rem;color:var(--text-main)">Success</div>
                <div style="font-size:0.82rem;color:var(--text-muted);margin-top:2px">{{ session('success') }}</div>
            </div>
            <button onclick="this.closest('.flash-toast').remove()" style="margin-left:auto;background:none;border:none;color:var(--text-faint);cursor:pointer;padding:0;font-size:1rem">
                <i class="bi bi-x"></i>
            </button>
        </div>
    @endif
    @if(session('error'))
        <div class="flash-toast" id="flash-error">
            <i class="bi bi-exclamation-circle-fill" style="color:var(--danger);font-size:1.1rem;flex-shrink:0;margin-top:1px"></i>
            <div>
                <div style="font-weight:600;font-size:0.88rem;color:var(--text-main)">Error</div>
                <div style="font-size:0.82rem;color:var(--text-muted);margin-top:2px">{{ session('error') }}</div>
            </div>
            <button onclick="this.closest('.flash-toast').remove()" style="margin-left:auto;background:none;border:none;color:var(--text-faint);cursor:pointer;padding:0;font-size:1rem">
                <i class="bi bi-x"></i>
            </button>
        </div>
    @endif
</div>

{{-- ─── MAIN CONTENT ─── --}}
<main>
    @yield('content')
</main>

{{-- ─── FOOTER ─── --}}
<footer class="footer-main">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-4 col-md-6">
                <div class="mb-3">
                    <span style="font-family:'Outfit',sans-serif;font-weight:800;font-size:1.3rem">
                        <i class="bi bi-lightning-charge-fill me-1" style="color:var(--electric)"></i>
                        Swift<span style="color:var(--electric)">Ship</span>
                    </span>
                </div>
                <p style="color:var(--text-muted);font-size:0.85rem;line-height:1.7;max-width:280px">
                    Your trusted partner for electronics purchases and fast, reliable shipping services across Pakistan.
                </p>
                <div class="d-flex gap-2 mt-3">
                    <a href="#" style="width:34px;height:34px;border-radius:8px;background:var(--navy-border);display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:0.9rem" class="text-decoration-none">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" style="width:34px;height:34px;border-radius:8px;background:var(--navy-border);display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:0.9rem" class="text-decoration-none">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="#" style="width:34px;height:34px;border-radius:8px;background:var(--navy-border);display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:0.9rem" class="text-decoration-none">
                        <i class="bi bi-twitter-x"></i>
                    </a>
                    <a href="#" style="width:34px;height:34px;border-radius:8px;background:var(--navy-border);display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:0.9rem" class="text-decoration-none">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 col-6">
                <div class="footer-heading">Shop</div>
                <a href="{{ route('products.index') }}" class="footer-link">All Products</a>
                <a href="{{ route('products.index', ['category'=>'electronics']) }}" class="footer-link">Electronics</a>
                <a href="{{ route('products.index', ['category'=>'fashion']) }}" class="footer-link">Fashion</a>
                <a href="{{ route('products.index', ['sort'=>'featured']) }}" class="footer-link">Featured</a>
            </div>
            <div class="col-lg-2 col-md-6 col-6">
                <div class="footer-heading">Shipping</div>
                <a href="{{ route('shipping.create') }}" class="footer-link">Send Package</a>
                <a href="{{ route('shipping.track') }}" class="footer-link">Track Shipment</a>
                <a href="{{ route('shipping.index') }}" class="footer-link">My Shipments</a>
            </div>
            <div class="col-lg-2 col-md-6 col-6">
                <div class="footer-heading">Account</div>
                <a href="{{ route('dashboard') }}" class="footer-link">Dashboard</a>
                <a href="{{ route('orders.history') }}" class="footer-link">My Orders</a>
                <a href="{{ route('dashboard.profile') }}" class="footer-link">Profile</a>
                @guest
                    <a href="{{ route('register') }}" class="footer-link">Register</a>
                @endguest
            </div>
            <div class="col-lg-2 col-md-6 col-6">
                <div class="footer-heading">Contact</div>
                <span class="footer-link"><i class="bi bi-geo-alt me-1"></i>Peshawar, Pakistan</span>
                <span class="footer-link"><i class="bi bi-telephone me-1"></i>+92-91-0000000</span>
                <span class="footer-link"><i class="bi bi-envelope me-1"></i>support@swiftship.pk</span>
            </div>
        </div>
        <hr class="divider-dark">
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 pt-1">
            <span style="color:var(--text-faint);font-size:0.8rem">
                &copy; {{ date('Y') }} SwiftShip. All rights reserved.
            </span>
            <div class="d-flex gap-3">
                <a href="#" style="color:var(--text-faint);font-size:0.8rem">Privacy Policy</a>
                <a href="#" style="color:var(--text-faint);font-size:0.8rem">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Mobile menu toggle
    const toggle = document.getElementById('mobileMenuToggle');
    const menu   = document.getElementById('mobileMenu');
    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const shown = menu.style.display === 'block';
            menu.style.display = shown ? 'none' : 'block';
            // fix Bootstrap override
            menu.style.setProperty('display', shown ? 'none' : 'block', 'important');
        });
    }

    // Auto-dismiss flash messages
    setTimeout(() => {
        document.querySelectorAll('.flash-toast').forEach(el => {
            el.style.animation = 'slideInRight 0.3s ease reverse';
            setTimeout(() => el.remove(), 280);
        });
    }, 4500);
</script>

@stack('scripts')
</body>
</html>