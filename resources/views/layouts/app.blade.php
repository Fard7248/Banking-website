<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Models\SystemSetting::get('gen_app_name', 'Bharat Banking') }} - Premium Financial Services</title>
    <meta name="description" content="Bharat Banking - Premium fintech solutions for retailers and distributors across India.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Premium Styles -->
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}?v={{ filemtime(public_path('css/premium.css')) }}">

    @yield('styles')

    <style>
        /* Basic reset and typography */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', 'Segoe UI', system-ui, sans-serif; overflow-x: hidden; }
        .container { max-width: 1400px; margin: 0 auto; padding: 0 40px; }
        @keyframes fadeInUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
        .animate-up { animation: fadeInUp 0.5s ease-out forwards; }

        /* Notification Bell Styles */
        .notification-bell-wrap { position: relative; display: flex; align-items: center; }
        .bell-link { color: #334155; transition: color 0.2s; position: relative; }
        .bell-link:hover { color: #0f172a; }
        .bell-icon { width: 22px; height: 22px; }
        .bell-counter {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ef4444;
            color: white;
            font-size: 10px;
            font-weight: 700;
            min-width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
            padding: 0 4px;
        }
    </style>
</head>
<body>
    <div id="app">
        @if(!isset($hideHeader))
    <header class="site-header">
        <div class="header-inner">
            <a href="{{ url('/') }}" class="site-logo-wrap">
                <div class="logo-icon-box">B</div>
                <div class="logo-text-box">
                    <span class="logo-main-text">{{ \App\Models\SystemSetting::get('gen_app_name', 'Bharat Banking') }}</span>
                    <span class="logo-sub-text">{{ \App\Models\SystemSetting::get('header_tagline', 'Premium Banking Services') }}</span>
                </div>
            </a>

            <nav class="main-nav-links">
                <a href="{{ url('/') }}">Home</a>
                <a href="#services">Products</a>
                <a href="#help">Help & Support</a>
                <a href="#about">About</a>
            </nav>

            <div class="header-gadgets">
                <div class="header-search">
                    <i data-lucide="search" class="search-icon"></i>
                    <input type="text" placeholder="Search...">
                </div>

                @auth
                <div class="notification-bell-wrap me-3">
                    <a href="{{ route('notifications.index') }}" class="bell-link">
                        <i data-lucide="bell" class="bell-icon"></i>
                        @php $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count(); @endphp
                        @if($unreadCount > 0)
                            <span class="bell-counter">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                        @endif
                    </a>
                </div>
                @endauth

                <a href="{{ route('login') }}" class="btn-login-pill">
                    <i data-lucide="log-in" class="login-icon"></i>
                    <span>{{ auth()->check() ? 'Dashboard' : 'Login' }}</span>
                </a>
            </div>
        </div>
    </header>
        @endif

        <main>
            @yield('content')
        </main>

        @if(!isset($hideFooter))
        <footer class="site-footer">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-brand">
                        @if($siteLogo && file_exists(public_path($siteLogo)))
                            <img src="{{ asset($siteLogo) }}" alt="{{ $appName }}">
                        @else
                            <div style="display:inline-flex;align-items:center;gap:10px;margin-bottom:14px;">
                                <div style="width:40px;height:40px;background:rgba(255,255,255,0.15);border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;font-weight:900;font-size:18px;">
                                    {{ strtoupper(substr($appName, 0, 1)) }}
                                </div>
                                <span style="font-size:18px;font-weight:800;color:white;">{{ $appName }}</span>
                            </div>
                        @endif
                        <p>Next-generation digital banking solutions for advanced financial services across India. Empowering every Indian to access banking.</p>
                    </div>
                    <div class="footer-col">
                        <h4>Products</h4>
                        <ul>
                            <li><a href="#">AEPS Services</a></li>
                            <li><a href="#">Money Transfer</a></li>
                            <li><a href="#">Bill Payments</a></li>
                            <li><a href="#">NSDL Services</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h4>Quick Links</h4>
                        <ul>
                            <li><a href="{{ route('login') }}">Login Portal</a></li>
                            <li><a href="{{ route('register') }}">Register Now</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms & Conditions</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h4>Contact</h4>
                        <ul>
                            <li><a href="#">support@bharatbanking.com</a></li>
                            <li><a href="#">+91 99999 99999</a></li>
                            <li><a href="#">Help Centre</a></li>
                            <li><a href="#">Grievance Redressal</a></li>
                        </ul>
                    </div>
                </div>
                <div class="footer-bottom">
                    &copy; {{ date('Y') }} {{ $appName }}. All rights reserved. | RBI Compliant Platform
                </div>
            </div>
        </footer>
        @endif
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        if (typeof lucide !== 'undefined') lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>
