<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $siteSettings->site_name ?? 'QPAY' }} | @yield('title', 'Dashboard')</title>
    
    @if($siteSettings && $siteSettings->favicon)
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $siteSettings->favicon) }}">
    @endif

    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        :root {
            --sidebar-width: 280px;
        }

        body {
            background: var(--bg-black);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--bg-surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--primary-dim) transparent;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: var(--primary-dim);
        }

        .sidebar-header {
            padding: 2rem;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-menu {
            flex: 1;
            padding: 2rem 1rem;
            list-style: none;
        }

        .sidebar-item {
            margin-bottom: 0.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: var(--text-dim);
            text-decoration: none;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.85rem;
            border: 1px solid transparent;
            transition: 0.3s;
        }

        .sidebar-link i {
            width: 20px;
            margin-right: 15px;
            font-size: 1rem;
        }

        .sidebar-link:hover, .sidebar-link.active {
            background: var(--primary-dim);
            color: var(--primary);
            border-color: var(--primary-dim);
        }

        .sidebar-footer {
            padding: 2rem;
            border-top: 1px solid var(--border);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 3rem;
            width: calc(100% - var(--sidebar-width));
            transition: 0.3s;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: -3rem -3rem 4rem -3rem;
            padding: 2rem 3rem;
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            position: relative;
            z-index: 90;
        }

        .hamburger {
            display: none;
            position: fixed;
            top: 1.5rem;
            left: 1.5rem;
            background: var(--bg-surface);
            border: 1px solid var(--border);
            color: var(--primary);
            font-size: 1.25rem;
            width: 45px;
            height: 45px;
            cursor: pointer;
            z-index: 1000;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.5rem 1rem;
            background: var(--bg-surface);
            border: 1px solid var(--border);
        }

        .stat-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            padding: 2rem;
            position: relative;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--primary);
            transform: scaleX(0);
            transition: 0.3s;
        }

        .stat-card:hover::after {
            transform: scaleX(1);
        }

        .grid-dashboard {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .grid-main-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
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
            .grid-dashboard, .grid-main-content {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            .top-bar {
                flex-direction: column;
                align-items: flex-start;
                gap: 1.5rem;
                margin-bottom: 2rem;
            }
            .top-bar h1 {
                font-size: 1.75rem !important;
            }
            .user-pill {
                width: 100%;
                justify-content: space-between;
            }
        }

        /* Mobile Bottom Nav */
        .mobile-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(15px);
            border-top: 1px solid var(--border);
            padding: 0.75rem 1rem;
            z-index: 1000;
            justify-content: space-around;
            align-items: center;
        }

        .mobile-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.4rem;
            color: var(--text-dim);
            text-decoration: none;
            font-size: 0.6rem;
            font-family: 'JetBrains Mono', monospace;
            transition: 0.3s;
            flex: 1;
        }

        .mobile-nav-item i {
            font-size: 1.25rem;
        }

        .mobile-nav-item.active {
            color: var(--primary);
        }

        @media (max-width: 1024px) {
            .mobile-bottom-nav {
                display: flex;
            }
            body {
                padding-bottom: 70px; /* Space for bottom nav */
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
                <span class="mono" style="font-size: 1.25rem; color: var(--primary);">
                    [ {{ $siteSettings->site_name ?? 'QPAY' }} ]
                </span>
            </a>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-item">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ Request::is('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i> HOME
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('wallet') }}" class="sidebar-link {{ Request::is('wallet') ? 'active' : '' }}">
                    <i class="fa-solid fa-wallet"></i> WALLET
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('transfer') }}" class="sidebar-link {{ Request::is('transfer') ? 'active' : '' }}">
                    <i class="fa-solid fa-paper-plane"></i> SEND
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('wire') }}" class="sidebar-link {{ Request::is('wire') ? 'active' : '' }}">
                    <i class="fa-solid fa-globe"></i> GLOBAL SEND
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('kyc') }}" class="sidebar-link {{ Request::is('kyc') ? 'active' : '' }}">
                    <i class="fa-solid fa-id-card-clip"></i> MY ID
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('transactions') }}" class="sidebar-link {{ Request::is('transactions') ? 'active' : '' }}">
                    <i class="fa-solid fa-arrow-right-arrow-left"></i> HISTORY
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('cards') }}" class="sidebar-link {{ Request::is('cards') ? 'active' : '' }}">
                    <i class="fa-solid fa-credit-card"></i> CARDS
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('savings') }}" class="sidebar-link {{ Request::is('savings') ? 'active' : '' }}">
                    <i class="fa-solid fa-vault"></i> SAVINGS
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('invest') }}" class="sidebar-link {{ Request::is('invest') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i> INVEST
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('loans') }}" class="sidebar-link {{ Request::is('loans') ? 'active' : '' }}">
                    <i class="fa-solid fa-hand-holding-dollar"></i> LOANS
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('support') }}" class="sidebar-link {{ Request::is('support') ? 'active' : '' }}">
                    <i class="fa-solid fa-headset"></i> HELP
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('referral') }}" class="sidebar-link {{ Request::is('referral') ? 'active' : '' }}">
                    <i class="fa-solid fa-gift"></i> INVITE
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('settings') }}" class="sidebar-link {{ Request::is('settings') ? 'active' : '' }}">
                    <i class="fa-solid fa-gear"></i> SETTINGS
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
        <div class="top-bar">
            <div>
                <!-- Global Broadcasts -->
                @php
                    $activeBroadcasts = \App\Models\Broadcast::where('is_active', true)->latest()->get();
                @endphp
                @foreach($activeBroadcasts as $bc)
                    <div class="broadcast-alert" id="bc-{{ $bc->id }}" style="margin-bottom: 2rem; background: {{ $bc->type === 'danger' ? 'rgba(255, 62, 62, 0.1)' : ($bc->type === 'warning' ? 'rgba(255, 204, 0, 0.1)' : 'rgba(0, 210, 255, 0.1)') }}; border: 1px solid {{ $bc->type === 'danger' ? '#ff3e3e' : ($bc->type === 'warning' ? '#ffcc00' : '#00d2ff') }}; padding: 1.5rem; position: relative; backdrop-filter: blur(10px);">
                        <button onclick="this.parentElement.style.display='none'" style="position: absolute; top: 1rem; right: 1rem; background: none; border: none; color: inherit; cursor: pointer; font-size: 1.2rem; opacity: 0.5;">&times;</button>
                        <div style="display: flex; align-items: flex-start; gap: 1.5rem;">
                            <div style="font-size: 1.5rem; color: {{ $bc->type === 'danger' ? '#ff3e3e' : ($bc->type === 'warning' ? '#ffcc00' : '#00d2ff') }};">
                                <i class="fa-solid {{ $bc->type === 'danger' ? 'fa-triangle-exclamation' : 'fa-circle-info' }}"></i>
                            </div>
                            <div>
                                <h4 class="mono" style="font-size: 0.9rem; margin-bottom: 0.5rem; color: #fff;">{{ strtoupper($bc->title) }}</h4>
                                <p style="font-size: 0.8rem; color: var(--text-dim); line-height: 1.4; margin: 0;">{{ $bc->content }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                <h1 style="font-size: 2.5rem;">@yield('page_title', 'DASHBOARD')</h1>
                
                <div style="display: flex; align-items: center; gap: 2rem;">
                    <!-- Notification Bell -->
                    @php
                        $unreadCount = Auth::user()->notifications()->where('is_read', false)->count();
                    @endphp
                    <a href="{{ route('notifications') }}" style="position: relative; color: var(--text-dim); text-decoration: none; font-size: 1.4rem; transition: 0.3s;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--text-dim)'">
                        <i class="fa-solid fa-bell"></i>
                        @if($unreadCount > 0)
                            <span style="position: absolute; top: -5px; right: -5px; background: #ff3e3e; color: #fff; font-size: 0.65rem; font-weight: bold; min-width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid var(--bg-surface); padding: 2px;">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </a>

                    <div class="user-pill">
                @if(Auth::user()->is_verified)
                    <i class="fa-solid fa-circle-check" style="color: var(--primary); font-size: 0.8rem;" title="Verified Account"></i>
                @endif
                <div class="mono" style="font-size: 0.8rem;">{{ Auth::user()->name }}</div>
                <div style="width: 32px; height: 32px; background: var(--primary); color: black; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                </div>
            </div>
        </div>
        </div>

        @yield('content')
    </main>

    <nav class="mobile-bottom-nav">
        <a href="{{ route('dashboard') }}" class="mobile-nav-item {{ Request::is('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            <span>HOME</span>
        </a>
        <a href="{{ route('wallet') }}" class="mobile-nav-item {{ Request::is('wallet') ? 'active' : '' }}">
            <i class="fa-solid fa-wallet"></i>
            <span>WALLET</span>
        </a>
        <a href="{{ route('transfer') }}" class="mobile-nav-item {{ Request::is('transfer') ? 'active' : '' }}">
            <i class="fa-solid fa-paper-plane"></i>
            <span>SEND</span>
        </a>
        <a href="{{ route('savings') }}" class="mobile-nav-item {{ Request::is('savings') ? 'active' : '' }}">
            <i class="fa-solid fa-vault"></i>
            <span>VAULT</span>
        </a>
        <a href="{{ route('transactions') }}" class="mobile-nav-item {{ Request::is('transactions') ? 'active' : '' }}">
            <i class="fa-solid fa-list-ul"></i>
            <span>HISTORY</span>
        </a>
    </nav>

    <script>
        lucide.createIcons();

        // Sidebar Toggle Logic
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });
        }

        // Close sidebar when clicking outside on mobile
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
                style: { background: "var(--primary)", color: "var(--bg-black)" }
            }).showToast();
        @endif
    </script>
</body>
</html>
