<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $siteSettings->site_name ?? 'QPAY' }} ADMIN | @yield('title', 'Admin')</title>
    
    @if($siteSettings && $siteSettings->favicon)
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $siteSettings->favicon) }}">
    @endif

    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    
    <style>
        :root {
            --admin-primary: #ff3e3e; 
            --admin-primary-dim: rgba(255, 62, 62, 0.1);
        }

        body {
            background: #050505;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .sidebar {
            width: 280px;
            background: #0a0a0a;
            border-right: 1px solid #222;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--admin-primary) transparent;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: var(--admin-primary);
        }

        .sidebar-header {
            padding: 2rem;
            border-bottom: 1px solid #222;
        }

        .sidebar-menu {
            padding: 2rem 1rem;
            list-style: none;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: #888;
            text-decoration: none;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .sidebar-link i {
            width: 20px;
            margin-right: 15px;
            font-size: 1rem;
        }

        .sidebar-link:hover, .sidebar-link.active {
            background: var(--admin-primary-dim);
            color: var(--admin-primary);
        }

        .sidebar-footer {
            padding: 2rem;
            border-top: 1px solid #222;
            margin-top: auto;
        }

        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 3rem;
            width: calc(100% - 280px);
        }

        .admin-card {
            background: #0a0a0a;
            border: 1px solid #222;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .badge-admin {
            background: var(--admin-primary-dim);
            color: var(--admin-primary);
            padding: 0.2rem 0.5rem;
            font-size: 0.6rem;
            border: 1px solid var(--admin-primary);
        }

        .badge-user {
            background: rgba(0, 255, 157, 0.1);
            color: #00ff9d;
            padding: 0.2rem 0.5rem;
            font-size: 0.6rem;
            border: 1px solid #00ff9d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            color: #555;
            padding: 1rem;
            font-size: 0.75rem;
            border-bottom: 1px solid #222;
        }

        td {
            padding: 1.25rem 1rem;
            color: #eee;
            font-size: 0.85rem;
            border-bottom: 1px solid #111;
        }

        .action-btn {
            background: none;
            border: 1px solid #333;
            color: #888;
            padding: 0.5rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .action-btn:hover {
            border-color: var(--admin-primary);
            color: var(--admin-primary);
        }

        .hamburger {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            background: #0a0a0a;
            border: 1px solid #222;
            color: var(--admin-primary);
            width: 45px;
            height: 45px;
            z-index: 1000;
            cursor: pointer;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 1024px) {
            .sidebar { 
                transform: translateX(-100%); 
                transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .sidebar.active {
                transform: translateX(0);
                box-shadow: 0 0 50px rgba(0,0,0,0.8);
            }
            .main-content { 
                margin-left: 0; 
                width: 100%; 
                padding: 6rem 1.5rem 2rem 1.5rem;
            }
            .hamburger {
                display: flex;
            }
            .admin-stat-grid {
                grid-template-columns: 1fr !important;
            }
            .top-bar-admin {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 1.5rem;
                padding: 1.5rem !important;
            }
            .admin-user-pill {
                width: 100%;
                justify-content: space-between;
                border-right: none !important;
                padding-right: 0 !important;
                margin-right: 0 !important;
            }
        }
    </style>
</head>
<body>
    <button class="hamburger" id="sidebarToggle">
        <i class="fa-solid fa-bars-staggered"></i>
    </button>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="/" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
                @if($siteSettings && $siteSettings->favicon)
                    <img src="{{ asset('storage/' . $siteSettings->favicon) }}" style="width: 32px; height: 32px;">
                @endif
                <div class="mono" style="color: var(--admin-primary); font-weight: bold; font-size: 1.1rem;">
                    [ {{ $siteSettings->site_name ?? 'QPAY' }} ADMIN ]
                </div>
            </a>
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie"></i> HOME
                </a>
            </li>
            <li>
                <a href="{{ route('admin.users') }}" class="sidebar-link {{ Request::is('admin/users*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i> USERS
                </a>
            </li>
            <li>
                <a href="{{ route('admin.transactions') }}" class="sidebar-link {{ Request::is('admin/transactions*') ? 'active' : '' }}">
                    <i class="fa-solid fa-money-bill-transfer"></i> PAYMENTS
                </a>
            </li>
            <li>
                <a href="{{ route('admin.cards') }}" class="sidebar-link {{ Request::is('admin/cards*') ? 'active' : '' }}">
                    <i class="fa-solid fa-credit-card"></i> CARDS
                </a>
            </li>
            <li>
                <a href="{{ route('admin.loans') }}" class="sidebar-link {{ Request::is('admin/loans*') ? 'active' : '' }}">
                    <i class="fa-solid fa-hand-holding-dollar"></i> LOANS
                </a>
            </li>
            <li>
                <a href="{{ route('admin.investments') }}" class="sidebar-link {{ Request::is('admin/investments*') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i> USER INVESTS
                </a>
            </li>
            <li>
                <a href="{{ route('admin.verification') }}" class="sidebar-link {{ Request::is('admin/verification*') ? 'active' : '' }}">
                    <i class="fa-solid fa-id-card"></i> ID CHECKS
                </a>
            </li>
            <li>
                <a href="{{ route('admin.revenue') }}" class="sidebar-link {{ Request::is('admin/revenue*') ? 'active' : '' }}">
                    <i class="fa-solid fa-sack-dollar"></i> REVENUE
                </a>
            </li>
            <li>
                <a href="{{ route('admin.audit') }}" class="sidebar-link {{ Request::is('admin/audit*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-list"></i> AUDIT LOGS
                </a>
            </li>
            <li>
                <a href="{{ route('admin.broadcast') }}" class="sidebar-link {{ Request::is('admin/broadcast*') ? 'active' : '' }}">
                    <i class="fa-solid fa-bullhorn"></i> BROADCAST
                </a>
            </li>
            <li>
                <a href="{{ route('admin.support') }}" class="sidebar-link {{ Request::is('admin/support*') ? 'active' : '' }}">
                    <i class="fa-solid fa-headset"></i> SUPPORT
                </a>
            </li>
            <li>
                <a href="{{ route('admin.settings') }}" class="sidebar-link {{ Request::is('admin/settings*') ? 'active' : '' }}">
                    <i class="fa-solid fa-sliders"></i> SYSTEM
                </a>
            </li>
        </ul>
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link" style="width: 100%; background: none; border: none; cursor: pointer; text-align: left;">
                    <i class="fa-solid fa-power-off"></i> LOG OUT
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <div class="top-bar-admin" style="margin: -3rem -3rem 4rem -3rem; padding: 1.5rem 3rem; background: rgba(10, 10, 10, 0.8); backdrop-filter: blur(10px); border-bottom: 1px solid #222; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 90;">
            <div style="display: flex; align-items: center; gap: 1.5rem;">
                <div style="width: 40px; height: 40px; background: var(--admin-primary-dim); border: 1px solid var(--admin-primary); display: flex; align-items: center; justify-content: center; color: var(--admin-primary);">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <h1 style="font-size: 1.25rem; color: var(--admin-primary); margin: 0; font-family: 'Syne', sans-serif; text-transform: uppercase;">@yield('admin_title')</h1>
                    <div class="mono" style="color: #444; font-size: 0.65rem; letter-spacing: 1px;">[ ADMIN SYSTEM IS ON ]</div>
                </div>
            </div>
            <div class="admin-user-pill" style="display: flex; align-items: center; gap: 2rem;">
                <div style="display: flex; gap: 1.5rem; border-right: 1px solid #222; padding-right: 2rem; margin-right: 1rem;">
                    <i class="fa-solid fa-bell" style="color: #444; cursor: pointer;" title="Notifications"></i>
                    <i class="fa-solid fa-terminal" style="color: #444; cursor: pointer;" title="System Console"></i>
                    <i class="fa-solid fa-bug" style="color: #444; cursor: pointer;" title="Bug Reports"></i>
                </div>
                <div style="text-align: right;">
                    <div class="mono" style="font-size: 0.8rem; color: #fff; font-weight: bold;">{{ Auth::user()->name }}</div>
                    <div class="badge-admin mono" style="font-size: 0.5rem; margin-top: 2px;">MASTER ADMIN</div>
                </div>
                <div style="width: 45px; height: 45px; background: #111; border: 1px solid #222; display: flex; align-items: center; justify-content: center; font-weight: bold; color: var(--admin-primary); font-size: 1.2rem;">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </div>

        @yield('content')
    </main>

    <script>
        // Sidebar Toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });
        }

        // Close outside
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 1024) {
                if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target) && sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                }
            }
        });

        @if(session('success'))
            Toastify({
                text: "{{ session('success') }}",
                duration: 3000,
                gravity: "top",
                position: "right",
                style: { background: "var(--admin-primary)", color: "white" }
            }).showToast();
        @endif
    </script>
</body>
</html>
