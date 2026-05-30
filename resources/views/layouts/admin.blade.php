<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — SwiftShip')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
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
            --sidebar-w:   240px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--navy);
            color: var(--text-main);
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
        }

        h1,h2,h3,h4,h5,h6 { font-family: 'Outfit', sans-serif; font-weight: 700; color: var(--text-main); }
        a { color: var(--electric); text-decoration: none; }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: var(--navy-mid); }
        ::-webkit-scrollbar-thumb { background: var(--navy-border); border-radius: 3px; }

        /* ── ADMIN SHELL ── */
        .admin-shell { display: flex; min-height: 100vh; }

        /* ── SIDEBAR ── */
        .admin-sidebar {
            width: var(--sidebar-w);
            background: var(--navy-mid);
            border-right: 1px solid var(--navy-border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
            transition: transform 0.25s ease;
        }

        .admin-sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--navy-border);
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .admin-sidebar-brand-text {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--text-main);
            letter-spacing: -0.3px;
        }

        .admin-sidebar-brand-text span { color: var(--electric); }

        .admin-badge {
            background: rgba(255,107,43,0.15);
            color: var(--accent);
            font-size: 0.6rem;
            font-weight: 700;
            padding: 0.15em 0.5em;
            border-radius: 4px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-left: auto;
        }

        .sidebar-section-label {
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--text-faint);
            padding: 1rem 1.5rem 0.4rem;
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            color: var(--text-muted);
            font-size: 0.855rem;
            font-weight: 500;
            padding: 0.58rem 1.5rem;
            border-left: 3px solid transparent;
            transition: all var(--transition);
            position: relative;
        }

        .admin-nav-link:hover {
            color: var(--text-main);
            background: rgba(0,194,255,0.05);
            border-left-color: rgba(0,194,255,0.25);
        }

        .admin-nav-link.active {
            color: var(--electric);
            background: rgba(0,194,255,0.08);
            border-left-color: var(--electric);
        }

        .admin-nav-link .nav-badge {
            margin-left: auto;
            background: var(--accent);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 0.1em 0.45em;
            border-radius: 8px;
        }

        .admin-sidebar-footer {
            margin-top: auto;
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--navy-border);
        }

        /* ── MAIN AREA ── */
        .admin-main {
            margin-left: var(--sidebar-w);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            flex: 1;
        }

        /* ── TOPBAR ── */
        .admin-topbar {
            background: rgba(10,15,30,0.97);
            border-bottom: 1px solid var(--navy-border);
            padding: 0.7rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(12px);
        }

        .topbar-search {
            background: var(--navy-mid);
            border: 1px solid var(--navy-border);
            color: var(--text-muted);
            border-radius: 8px;
            padding: 0.42rem 0.85rem 0.42rem 2.2rem;
            font-size: 0.83rem;
            width: 220px;
            transition: all var(--transition);
        }

        .topbar-search:focus {
            outline: none;
            border-color: var(--electric);
            color: var(--text-main);
            box-shadow: 0 0 0 3px rgba(0,194,255,0.12);
            width: 280px;
        }

        .topbar-search::placeholder { color: var(--text-faint); }

        /* ── CONTENT ── */
        .admin-content { padding: 1.75rem; flex: 1; }

        /* ── REUSE TOKENS from app.blade.php ── */
        .card-dark { background: var(--navy-card); border: 1px solid var(--navy-border); border-radius: var(--card-radius); }
        .card-dark:hover { border-color: rgba(0,194,255,0.2); }

        .btn-electric { background: var(--electric); color: var(--navy); font-weight: 600; font-family: 'Outfit',sans-serif; border: none; border-radius: var(--btn-radius); transition: all var(--transition); }
        .btn-electric:hover { background: #33CFFF; color: var(--navy); box-shadow: 0 4px 16px rgba(0,194,255,0.3); }

        .btn-outline-electric { background: transparent; color: var(--electric); font-weight: 600; border: 1.5px solid var(--electric); border-radius: var(--btn-radius); transition: all var(--transition); }
        .btn-outline-electric:hover { background: rgba(0,194,255,0.1); color: var(--electric); }

        .btn-danger-soft { background: rgba(255,71,87,0.1); color: var(--danger); border: 1px solid rgba(255,71,87,0.2); border-radius: var(--btn-radius); transition: all var(--transition); }
        .btn-danger-soft:hover { background: rgba(255,71,87,0.2); color: var(--danger); }

        .form-control-dark, .form-select-dark {
            background: var(--navy-mid); border: 1px solid var(--navy-border); color: var(--text-main);
            border-radius: var(--btn-radius); padding: 0.58rem 0.9rem; font-size: 0.88rem;
            transition: border-color var(--transition), box-shadow var(--transition);
        }
        .form-control-dark:focus, .form-select-dark:focus {
            background: var(--navy-mid); border-color: var(--electric); color: var(--text-main);
            box-shadow: 0 0 0 3px rgba(0,194,255,0.15); outline: none;
        }
        .form-control-dark::placeholder { color: var(--text-faint); }
        .form-label-dark { color: var(--text-muted); font-size: 0.82rem; font-weight: 500; margin-bottom: 0.35rem; }

        .section-eyebrow { font-family:'Outfit',sans-serif; font-size:0.72rem; font-weight:600; letter-spacing:2px; text-transform:uppercase; color:var(--electric); }

        .stat-card { background: var(--navy-card); border: 1px solid var(--navy-border); border-radius: var(--card-radius); padding: 1.4rem; position: relative; overflow: hidden; }
        .stat-card::before { content:''; position:absolute; top:0; left:0; right:0; height:2px; background:var(--electric); opacity:0.5; }
        .stat-card.accent::before { background:var(--accent); }
        .stat-card.success::before { background:var(--success); }
        .stat-card.warning::before { background:var(--warning); }
        .stat-icon { width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0; }
        .stat-icon.electric { background:rgba(0,194,255,0.12); color:var(--electric); }
        .stat-icon.accent   { background:rgba(255,107,43,0.12); color:var(--accent); }
        .stat-icon.success  { background:rgba(0,212,138,0.12);  color:var(--success); }
        .stat-icon.warning  { background:rgba(255,184,0,0.12);  color:var(--warning); }
        .stat-value { font-family:'Outfit',sans-serif; font-weight:800; font-size:1.7rem; color:var(--text-main); line-height:1.1; }
        .stat-label { color:var(--text-muted); font-size:0.78rem; font-weight:500; }

        .badge-electric { background:rgba(0,194,255,0.12); color:var(--electric); }
        .badge-success  { background:rgba(0,212,138,0.12); color:var(--success);  }
        .badge-warning  { background:rgba(255,184,0,0.12); color:var(--warning);  }
        .badge-danger   { background:rgba(255,71,87,0.12); color:var(--danger);   }
        .badge-accent   { background:rgba(255,107,43,0.12);color:var(--accent);   }
        .badge-purple   { background:rgba(147,112,219,0.12);color:#9370DB;        }
        .badge-muted    { background:rgba(255,255,255,0.06);color:var(--text-muted); }

        .status-badge { font-size:0.68rem; font-weight:600; letter-spacing:0.4px; padding:0.28em 0.7em; border-radius:20px; text-transform:uppercase; }

        .table-dark-custom { color:var(--text-main); border-color:var(--navy-border); }
        .table-dark-custom thead th { background:var(--navy-mid); border-color:var(--navy-border); color:var(--text-muted); font-size:0.74rem; font-weight:600; letter-spacing:0.5px; text-transform:uppercase; padding:0.85rem 1rem; }
        .table-dark-custom tbody td { background:transparent; border-color:var(--navy-border); padding:0.82rem 1rem; vertical-align:middle; font-size:0.85rem; }
        .table-dark-custom tbody tr:hover td { background:rgba(0,194,255,0.03); }

        .divider-dark { border-color:var(--navy-border); opacity:1; }

        .flash-container { position:fixed; top:70px; right:1.2rem; z-index:2000; min-width:280px; max-width:400px; }
        .flash-toast { background:var(--navy-card); border:1px solid var(--navy-border); border-radius:var(--card-radius); padding:0.9rem 1.1rem; margin-bottom:0.6rem; display:flex; align-items:flex-start; gap:0.65rem; box-shadow:0 8px 32px rgba(0,0,0,0.5); animation:slideInRight 0.3s ease; }
        @keyframes slideInRight { from { transform:translateX(100%); opacity:0; } to { transform:translateX(0); opacity:1; } }

        .alert-dark-error { background:rgba(255,71,87,0.08); border:1px solid rgba(255,71,87,0.2); color:var(--danger); border-radius:var(--btn-radius); }
        .alert-dark-success { background:rgba(0,212,138,0.08); border:1px solid rgba(0,212,138,0.2); color:var(--success); border-radius:var(--btn-radius); }
        .alert-dark-info { background:rgba(0,194,255,0.08); border:1px solid rgba(0,194,255,0.15); color:var(--electric); border-radius:var(--btn-radius); }

        .pagination .page-link { background:var(--navy-card); border-color:var(--navy-border); color:var(--text-muted); border-radius:6px !important; margin:0 2px; }
        .pagination .page-link:hover { background:rgba(0,194,255,0.1); border-color:var(--electric); color:var(--electric); }
        .pagination .page-item.active .page-link { background:var(--electric); border-color:var(--electric); color:var(--navy); font-weight:600; }

        /* Mobile sidebar */
        .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:99; }

        @media (max-width: 991px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.open { transform: translateX(0); }
            .sidebar-overlay.visible { display: block; }
            .admin-main { margin-left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="admin-shell">

    {{-- ── SIDEBAR ── --}}
    <aside class="admin-sidebar" id="adminSidebar">

        {{-- Brand --}}
        <div class="admin-sidebar-brand">
            <i class="bi bi-lightning-charge-fill" style="color:var(--electric);font-size:1.2rem"></i>
            <span class="admin-sidebar-brand-text">Swift<span>Ship</span></span>
            <span class="admin-badge">Admin</span>
        </div>

        {{-- Nav --}}
        <nav style="padding:0.5rem 0;flex:1">

            <div class="sidebar-section-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>Dashboard
            </a>

            <div class="sidebar-section-label">Catalogue</div>
            <a href="{{ route('admin.products.index') }}" class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>Products
            </a>
            <a href="{{ route('admin.products.create') }}" class="admin-nav-link {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
                <i class="bi bi-plus-square"></i>Add Product
            </a>

            <div class="sidebar-section-label">Commerce</div>
            <a href="{{ route('admin.orders.index') }}" class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>Orders
                @php $pendingOrdersCount = \App\Models\Order::where('order_status','pending')->count(); @endphp
                @if($pendingOrdersCount > 0)
                    <span class="nav-badge">{{ $pendingOrdersCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.shipping.index') }}" class="admin-nav-link {{ request()->routeIs('admin.shipping.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i>Shipments
                @php $pendingShipCount = \App\Models\ShippingRequest::where('shipment_status','pending')->count(); @endphp
                @if($pendingShipCount > 0)
                    <span class="nav-badge">{{ $pendingShipCount }}</span>
                @endif
            </a>

            <div class="sidebar-section-label">Users</div>
            <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>Customers
            </a>

            <div class="sidebar-section-label">Store</div>
            <a href="{{ route('home') }}" target="_blank" class="admin-nav-link">
                <i class="bi bi-box-arrow-up-right"></i>View Storefront
            </a>
        </nav>

        {{-- Footer --}}
        <div class="admin-sidebar-footer">
            <div style="display:flex;align-items:center;gap:0.65rem;margin-bottom:0.75rem">
                <div style="width:32px;height:32px;border-radius:50%;background:rgba(0,194,255,0.12);display:flex;align-items:center;justify-content:center;font-size:0.8rem;color:var(--electric);flex-shrink:0">
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                </div>
                <div>
                    <div style="font-size:0.82rem;font-weight:600;line-height:1.2">{{ auth()->user()->name }}</div>
                    <div style="font-size:0.72rem;color:var(--text-faint)">Administrator</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="width:100%;background:rgba(255,71,87,0.08);border:1px solid rgba(255,71,87,0.18);color:var(--danger);border-radius:7px;padding:0.42rem;font-size:0.82rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:0.5rem">
                    <i class="bi bi-box-arrow-right"></i>Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- ── MAIN AREA ── --}}
    <div class="admin-main">

        {{-- Topbar --}}
        <div class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="d-lg-none" id="sidebarToggle"
                    style="background:none;border:none;color:var(--text-muted);font-size:1.2rem;cursor:pointer;padding:0">
                    <i class="bi bi-list"></i>
                </button>
                <div style="position:relative;display:none" class="d-md-block">
                    <i class="bi bi-search" style="position:absolute;left:0.7rem;top:50%;transform:translateY(-50%);color:var(--text-faint);font-size:0.8rem"></i>
                    <input type="text" class="topbar-search" placeholder="Search orders, products...">
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                {{-- Notifications indicator --}}
                @if($pendingOrdersCount + $pendingShipCount > 0)
                <div style="position:relative">
                    <i class="bi bi-bell" style="font-size:1.1rem;color:var(--text-muted)"></i>
                    <span style="position:absolute;top:-4px;right:-5px;width:16px;height:16px;background:var(--danger);border-radius:50%;font-size:0.6rem;display:flex;align-items:center;justify-content:center;font-weight:700">
                        {{ $pendingOrdersCount + $pendingShipCount }}
                    </span>
                </div>
                @endif
                <a href="{{ route('home') }}" target="_blank"
                   style="font-size:0.78rem;color:var(--text-muted);display:flex;align-items:center;gap:0.3rem">
                    <i class="bi bi-shop"></i>
                    <span class="d-none d-md-inline">Storefront</span>
                </a>
            </div>
        </div>

        {{-- Flash messages --}}
        <div class="flash-container">
            @if(session('success'))
                <div class="flash-toast">
                    <i class="bi bi-check-circle-fill" style="color:var(--success);flex-shrink:0;margin-top:1px"></i>
                    <div>
                        <div style="font-weight:600;font-size:0.85rem">Success</div>
                        <div style="font-size:0.8rem;color:var(--text-muted)">{{ session('success') }}</div>
                    </div>
                    <button onclick="this.closest('.flash-toast').remove()" style="margin-left:auto;background:none;border:none;color:var(--text-faint);cursor:pointer;font-size:1rem">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div class="flash-toast">
                    <i class="bi bi-exclamation-circle-fill" style="color:var(--danger);flex-shrink:0;margin-top:1px"></i>
                    <div>
                        <div style="font-weight:600;font-size:0.85rem">Error</div>
                        <div style="font-size:0.8rem;color:var(--text-muted)">{{ session('error') }}</div>
                    </div>
                    <button onclick="this.closest('.flash-toast').remove()" style="margin-left:auto;background:none;border:none;color:var(--text-faint);cursor:pointer;font-size:1rem">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            @endif
        </div>

        {{-- Page content --}}
        <div class="admin-content">
            @yield('content')
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Mobile sidebar
    const sidebar  = document.getElementById('adminSidebar');
    const overlay  = document.getElementById('sidebarOverlay');
    const toggle   = document.getElementById('sidebarToggle');

    if (toggle) {
        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('visible');
        });
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('visible');
        });
    }

    // Auto-dismiss flash
    setTimeout(() => {
        document.querySelectorAll('.flash-toast').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateX(100%)';
            el.style.transition = '0.3s ease';
            setTimeout(() => el.remove(), 300);
        });
    }, 4500);
</script>

@stack('scripts')
</body>
</html>