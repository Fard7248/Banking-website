<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? \App\Models\SystemSetting::get('gen_app_name', 'Bharat Banking') . ' - Admin' }}</title>
    <base href="{{ url('/admin') }}/">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary: #002B49;
            --accent: #FF5C00;
            --bg-light: #F8FAFC;
            --sidebar-width: 280px;
            --sidebar-color: #64748B;
            --sidebar-active: #002B49;
            --text-main: #1E293B;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.025);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg-light); color: var(--text-main); }

        .dashboard-container { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid #E2E8F0;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #002B49 50%, #FF5C00 50%);
            border-radius: 8px;
            transform: rotate(-15deg);
        }

        .brand-text {
            font-size: 24px;
            font-weight: 800;
            color: #002B49;
            line-height: 1;
        }

        .brand-subtext {
            font-size: 11px;
            color: #64748B;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* Custom Scrollbar - Hidden but scrollable */
        .sidebar-nav { 
            padding: 10px 20px; 
            flex-grow: 1; 
            overflow-y: auto;
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE/Edge */
            position: relative;
            scroll-behavior: smooth;
        }
        .sidebar-nav::-webkit-scrollbar { display: none; /* Chrome/Safari */ }

        /* Scroll Buttons */
        .sidebar-scroll-btn {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 35px;
            height: 35px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            cursor: pointer;
            z-index: 1001;
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
            border: 1px solid #E2E8F0;
        }

        .sidebar:hover .sidebar-scroll-btn.visible {
            opacity: 1;
            visibility: visible;
        }

        .scroll-up { top: 90px; }
        .scroll-down { bottom: 85px; }

        .sidebar-scroll-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateX(-50%) scale(1.1);
        }

        .nav-item i { width: 22px; height: 22px; transition: all 0.3s ease; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 20px;
            color: var(--sidebar-color);
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            border-radius: 12px;
            transition: all 0.3s ease;
            margin-bottom: 8px;
        }

        .nav-item i { width: 22px; height: 22px; transition: all 0.3s ease; }

        .nav-item:hover {
            color: var(--primary);
            background: #F1F5F9;
        }

        .nav-item.active {
            background: #002B49;
            color: white;
            box-shadow: 0 10px 20px rgba(0, 43, 73, 0.2);
        }

        /* Profile Dropdown */
        .user-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 200px;
            background: white;
            border-radius: 12px;
            border: 1px solid #F1F5F9;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            padding: 10px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .user-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 15px;
            color: #64748B;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background: #F8FAFC;
            color: #002B49;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            min-height: 100vh;
        }

        .header {
            height: 100px;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: transparent;
        }

        .search-container {
            position: relative;
            width: 400px;
        }

        .search-container input {
            width: 100%;
            padding: 15px 25px 15px 55px;
            background: #F1F5F9;
            border: none;
            border-radius: 30px;
            font-size: 15px;
            outline: none;
            font-family: inherit;
        }

        .search-container i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .weather-widget {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #002B49;
            color: white;
            padding: 10px 20px;
            border-radius: 40px;
        }

        .weather-info {
            line-height: 1.2;
        }

        .weather-temp { font-weight: 700; font-size: 18px; }
        .weather-loc { font-size: 10px; opacity: 0.7; font-weight: 600; }

        .icon-actions { display: flex; align-items: center; gap: 20px; }
        .icon-btn {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748B;
            position: relative;
            cursor: pointer;
            box-shadow: var(--card-shadow);
        }

        .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #002B49;
            color: white;
            font-size: 10px;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 2px solid white;
        }

        .user-widget {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-text { text-align: right; }
        .user-name { font-weight: 700; font-size: 14px; color: #64748B; }
        .user-role { font-size: 11px; color: #94A3B8; font-weight: 600; }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #E2E8F0;
            overflow: hidden;
            border: 2px solid white;
            box-shadow: var(--card-shadow);
        }

        .user-avatar img { width: 100%; height: 100%; object-fit: cover; }

        .content-body { padding: 40px; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
    @yield('styles')
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="logo-icon"></div>
                <div>
                    @php
                        $appName = \App\Models\SystemSetting::get('gen_app_name', 'Bharat Banking');
                        $parts = explode(' ', $appName, 2);
                    @endphp
                    <div class="brand-text">{{ $parts[0] }}</div>
                    <div class="brand-subtext">{{ $parts[1] ?? 'Banking' }}</div>
                </div>
            </div>
            
            <div id="sidebar-scroll-up" class="sidebar-scroll-btn scroll-up" onclick="sidebarScroll('up')">
                <i data-lucide="chevron-up" style="width: 20px;"></i>
            </div>

            <nav class="sidebar-nav" id="sidebar-nav">
                @php
                    $dashboardRoute = auth()->check() ? auth()->user()->role . '.dashboard' : 'login';
                @endphp
                <a href="{{ route($dashboardRoute) }}" class="nav-item {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-grid"></i> Dashboard
                </a>

                @if(auth()->check() && auth()->user()->role === 'admin')
                    <div style="margin: 25px 0 10px 30px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 1px;">Control & Analytics</div>
                    <a href="{{ route('admin.monitor.commissions') }}" class="nav-item {{ request()->routeIs('admin.monitor.commissions') ? 'active' : '' }}">
                        <i data-lucide="percent"></i> Commission Monitoring
                    </a>
                    <a href="{{ route('admin.monitor.settings.commissions') }}" class="nav-item {{ request()->routeIs('admin.monitor.settings.commissions') ? 'active' : '' }}">
                        <i data-lucide="sliders"></i> Commission Settings
                    </a>
                    <a href="{{ route('admin.monitor.settings.controls') }}" class="nav-item {{ request()->routeIs('admin.monitor.settings.controls') ? 'active' : '' }}">
                        <i data-lucide="cog"></i> System Controls
                    </a>

                    <div style="margin: 25px 0 10px 30px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 1px;">User Management</div>
                    <a href="{{ route('admin.users') }}" class="nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                        <i data-lucide="users"></i> User Management
                    </a>
                    <a href="{{ route('admin.kyc') }}" class="nav-item {{ request()->routeIs('admin.kyc') ? 'active' : '' }}">
                        <i data-lucide="shield-check"></i> KYC Center
                    </a>
                    <a href="{{ route('admin.finance') }}" class="nav-item {{ request()->routeIs('admin.finance') ? 'active' : '' }}">
                        <i data-lucide="wallet"></i> Wallet & Finance
                    </a>
                    <a href="{{ route('admin.finance.manual') }}" class="nav-item {{ request()->routeIs('admin.finance.manual') ? 'active' : '' }}">
                        <i data-lucide="banknote"></i> Manual Payments
                    </a>
                    <a href="{{ route('admin.api-center') }}" class="nav-item {{ request()->routeIs('admin.api-center') ? 'active' : '' }}">
                        <i data-lucide="settings-2"></i> API Control
                    </a>
                    <a href="{{ route('admin.settings') }}" class="nav-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                        <i data-lucide="cpu"></i> System Settings
                    </a>
                    
                    <div style="margin: 25px 0 10px 30px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 1px;">Payments & Revenue</div>
                    <a href="{{ route('admin.payments.index') }}" class="nav-item {{ request()->routeIs('admin.payments.index') ? 'active' : '' }}">
                        <i data-lucide="refresh-cw"></i> Refunds & Disputes
                    </a>

                    <div style="margin: 25px 0 10px 30px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 1px;">Governance & Risk</div>
                    
                    <a href="{{ route('admin.governance.pending') }}" class="nav-item {{ request()->routeIs('admin.governance.pending') ? 'active' : '' }}" style="display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <i data-lucide="shield-check"></i> Pending Approvals
                        </div>
                        @php $pendingCount = \App\Models\MakerCheckerRequest::where('status', 'pending')->count(); @endphp
                        @if($pendingCount > 0)
                            <span style="background: #EF4444; color: white; font-size: 10px; padding: 2px 8px; border-radius: 20px; font-weight: 800; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.4);">{{ $pendingCount }}</span>
                        @endif
                    </a>
                    
                    <a href="{{ route('admin.governance.audit') }}" class="nav-item {{ request()->routeIs('admin.governance.audit') ? 'active' : '' }}">
                        <i data-lucide="clipboard-list"></i> Action Audit Logs
                    </a>
                    <a href="{{ route('admin.nsdl.reports') }}" class="nav-item {{ request()->routeIs('admin.nsdl.reports') ? 'active' : '' }}">
                        <i data-lucide="building-2"></i> NSDL Bank Reports
                    </a>

                    <div style="margin: 25px 0 10px 30px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 1px;">Onboarding</div>
                    <a href="{{ route('admin.retailer-requests.index') }}" class="nav-item {{ request()->routeIs('admin.retailer-requests.*') ? 'active' : '' }}" style="display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <i data-lucide="user-plus"></i> Retailer Requests
                        </div>
                        @php $pendingRetailerReq = \App\Models\RetailerRequest::where('status','pending')->count(); @endphp
                        @if($pendingRetailerReq > 0)
                            <span style="background: #F59E0B; color: white; font-size: 10px; padding: 2px 8px; border-radius: 20px; font-weight: 800; box-shadow: 0 4px 6px -1px rgba(245,158,11,0.4);">{{ $pendingRetailerReq }}</span>
                        @endif
                    </a>

                    <div style="margin: 25px 0 10px 30px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 1px;">Help & Inquiries</div>
                    <a href="{{ route('admin.inquiries') }}" class="nav-item {{ request()->routeIs('admin.inquiries') || request()->routeIs('admin.inquiry.*') ? 'active' : '' }}" style="display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <i data-lucide="mail"></i> Home Inquiries
                        </div>
                        @php $newInqCount = \App\Models\HomeInquiry::where('status','new')->count(); @endphp
                        @if($newInqCount > 0)
                            <span style="background: #EF4444; color: white; font-size: 10px; padding: 2px 8px; border-radius: 20px; font-weight: 800; box-shadow: 0 4px 6px -1px rgba(239,68,68,0.4);">{{ $newInqCount }}</span>
                        @endif
                    </a>
                @endif

                @if(auth()->check() && (auth()->user()->role === 'retailer' || auth()->user()->role === 'distributor'))
                    @if(auth()->user()->role === 'distributor')
                        <div style="margin: 25px 0 10px 30px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 1px;">Retailer Management</div>
                        <a href="{{ route('distributor.retailer.create') }}" class="nav-item {{ request()->routeIs('distributor.retailer.create') ? 'active' : '' }}">
                            <i data-lucide="user-plus"></i> Onboard Retailer
                        </a>
                        <a href="{{ route('distributor.retailer.index') }}" class="nav-item {{ request()->routeIs('distributor.retailer.index') ? 'active' : '' }}">
                            <i data-lucide="clipboard-list"></i> My Requests
                        </a>
                    @endif

                    <div style="margin: 25px 0 10px 30px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 1px;">Reporting Hub</div>
                    <a href="{{ route('reports.transactions') }}" class="nav-item {{ request()->routeIs('reports.transactions') ? 'active' : '' }}">
                        <i data-lucide="file-text"></i> Transaction Report
                    </a>

                    <div style="margin: 25px 0 10px 30px; font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; letter-spacing: 1px;">Support & KYC</div>
                    <a href="{{ route('support.index') }}" class="nav-item {{ request()->routeIs('support.*') ? 'active' : '' }}">
                        <i data-lucide="message-circle"></i> Contact Support
                    </a>
                    <a href="{{ route('kyc.status') }}" class="nav-item {{ request()->routeIs('kyc.status') ? 'active' : '' }}">
                        <i data-lucide="user-check"></i> KYC Status
                    </a>
                    <a href="{{ route('notifications.index') }}" class="nav-item {{ request()->routeIs('notifications.index') ? 'active' : '' }}">
                        <i data-lucide="bell"></i> Notifications
                    </a>
                    <a href="{{ route('service.access', 'account-opening') }}" class="nav-item {{ request()->is('service/account-opening') || request()->is('service/nsdl*') ? 'active' : '' }}">
                        <i data-lucide="building-2"></i> Account Opening
                    </a>
                @endif

                @yield('sidebar-links')
            </nav>

            <div id="sidebar-scroll-down" class="sidebar-scroll-btn scroll-down" onclick="sidebarScroll('down')">
                <i data-lucide="chevron-down" style="width: 20px;"></i>
            </div>

            <div style="padding: 20px;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-item" style="width: 100%; border: none; background: transparent; cursor: pointer; text-align: left;">
                        <i data-lucide="log-out"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <main class="main-content" style="padding-top: 100px;">
            <header class="header" style="background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); border-bottom: 1px solid #F1F5F9; padding: 0 40px; height: 100px; position: fixed; top: 0; right: 0; width: calc(100% - var(--sidebar-width)); z-index: 100;">
                <div style="display: flex; align-items: center; gap: 40px; width: 100%; justify-content: space-between;">
                    <div class="search-container" style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; width: 350px; padding: 0 20px; height: 48px;">
                        <i data-lucide="search" style="width: 18px; color: #94A3B8;"></i>
                        <input type="text" placeholder="Search..." style="border: none; background: transparent; padding: 10px; font-size: 14px; color: #1E293B; outline: none; width: 100%;">
                    </div>

                    <div class="header-right" style="display: flex; align-items: center; gap: 25px;">
                        @if(auth()->check() && auth()->user()->role === 'admin')
                        <div class="icon-actions" style="display: flex; gap: 15px;">
                            <a href="{{ route('admin.governance.pending') }}" class="icon-btn" style="width: 45px; height: 45px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #64748B; box-shadow: 0 4px 6px rgba(0,0,0,0.03); border: 1px solid #F1F5F9; position: relative;">
                                <i data-lucide="bell" style="width: 20px;"></i>
                                @if($pending_notifications_count > 0)
                                    <span style="position: absolute; top: -5px; right: -5px; background: #FF5C00; color: white; font-size: 10px; font-weight: 800; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white;">{{ $pending_notifications_count }}</span>
                                @endif
                            </a>
                        </div>
                        @endif
                        
                        <div style="position: relative;">
                            <div class="user-pill" id="userDropdownTrigger" style="display: flex; align-items: center; gap: 12px; background: white; padding: 6px 20px 6px 6px; border-radius: 14px; border: 1px solid #F1F5F9; box-shadow: 0 4px 6px rgba(0,0,0,0.02); cursor: pointer;">
                                <div class="user-avatar" style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #6366F1, #4F46E5); display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; font-size: 14px; overflow: hidden;">
                                    @if(auth()->check())
                                        @php
                                            $initials = collect(explode(' ', auth()->user()->name))->map(fn($n) => substr($n, 0, 1))->take(1)->join('');
                                        @endphp
                                        {{ $initials }}
                                    @else
                                        <i data-lucide="user"></i>
                                    @endif
                                </div>
                                <div style="text-align: left;">
                                    <div style="font-size: 14px; font-weight: 800; color: #002B49;">{{ auth()->user()->name }}</div>
                                </div>
                                <i data-lucide="chevron-down" style="width: 16px; color: #94A3B8;"></i>
                            </div>

                            <div class="user-dropdown" id="userDropdownMenu">
                                <a href="{{ route('admin.settings') }}" class="dropdown-item">
                                    <i data-lucide="settings" style="width: 16px;"></i> Settings
                                </a>
                                <a href="{{ route('profile') }}" class="dropdown-item">
                                    <i data-lucide="user" style="width: 16px;"></i> My Profile
                                </a>
                                <hr style="border: none; border-top: 1px solid #F1F5F9; margin: 8px 0;">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item" style="width: 100%; border: none; background: transparent; cursor: pointer; color: #EF4444;">
                                        <i data-lucide="log-out" style="width: 16px;"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <div class="content-body">
                @if(session('success'))
                    <div style="background: #10B981; color: white; padding: 15px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-left: 5px solid #064E3B;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i data-lucide="check-circle" style="width: 18px;"></i>
                            <span style="font-weight: 700;">Success:</span> {{ session('success') }}
                        </div>
                    </div>
                @endif
                @if(session('error'))
                    <div style="background: #EF4444; color: white; padding: 15px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-left: 5px solid #7F1D1D;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i data-lucide="alert-triangle" style="width: 18px;"></i>
                            <span style="font-weight: 700;">Security Alert:</span> {{ session('error') }}
                        </div>
                    </div>
                @endif
                @if($errors->any())
                    <div style="background: #F59E0B; color: white; padding: 15px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-left: 5px solid #92400E;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                            <i data-lucide="alert-circle" style="width: 18px;"></i>
                            <span style="font-weight: 700;">Validation Error:</span>
                        </div>
                        <ul style="margin-left: 28px; font-size: 13px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        lucide.createIcons();

        // Sidebar Scroll Logic
        const nav = document.getElementById('sidebar-nav');
        const btnUp = document.getElementById('sidebar-scroll-up');
        const btnDown = document.getElementById('sidebar-scroll-down');

        function updateScrollButtons() {
            if (!nav) return;
            const hasOverflow = nav.scrollHeight > nav.clientHeight;
            
            if (hasOverflow) {
                // Check if we're at the very top
                if (nav.scrollTop > 10) {
                    btnUp.classList.add('visible');
                } else {
                    btnUp.classList.remove('visible');
                }

                // Check if we're at the very bottom
                if (nav.scrollTop + nav.clientHeight < nav.scrollHeight - 10) {
                    btnDown.classList.add('visible');
                } else {
                    btnDown.classList.remove('visible');
                }
            } else {
                btnUp.classList.remove('visible');
                btnDown.classList.remove('visible');
            }
        }

        function sidebarScroll(direction) {
            if (!nav) return;
            const scrollAmount = 150;
            if (direction === 'up') {
                nav.scrollBy({ top: -scrollAmount, behavior: 'smooth' });
            } else {
                nav.scrollBy({ top: scrollAmount, behavior: 'smooth' });
            }
            setTimeout(updateScrollButtons, 400); // Update after smooth scroll
        }

        if (nav) {
            nav.addEventListener('scroll', updateScrollButtons);
            window.addEventListener('resize', updateScrollButtons);
            // Initial check
            setTimeout(updateScrollButtons, 500);
        }

        // Profile Dropdown Toggle
        const dropdownTrigger = document.getElementById('userDropdownTrigger');
        const dropdownMenu = document.getElementById('userDropdownMenu');

        if (dropdownTrigger && dropdownMenu) {
            dropdownTrigger.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdownMenu.classList.toggle('active');
            });

            document.addEventListener('click', () => {
                dropdownMenu.classList.remove('active');
            });
        }
    </script>
    @yield('scripts')
    @include('components.loader')
</body>
</html>
