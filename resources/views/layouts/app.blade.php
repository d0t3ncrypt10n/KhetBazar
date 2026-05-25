<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="KhetBazaar — Direct farm-to-buyer marketplace for fair agricultural trade">

    <title>KhetBazaar — @yield('title', 'Marketplace')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,700&family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/antigravity.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        // Bootloader to apply cached dark theme immediately before DOM parsing
        (function() {
            const saved = localStorage.getItem('theme');
            const system = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            if (saved === 'dark' || (!saved && system === 'dark')) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
    @stack('styles')
</head>
<body>
    {{-- Particle dust canvas --}}
    <canvas id="starfield"></canvas>

    {{-- Floating Navbar — centered, matching welcome page --}}
    <nav class="navbar" id="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="logo" id="logo">
                <span class="logo-icon">🌾</span>
                <span class="logo-text">Khet<span class="logo-accent">Bazaar</span></span>
            </a>
            <div class="nav-links" id="nav-links">
                <a href="{{ route('home') }}" class="nav-link">Browse</a>
                <a href="{{ route('search') }}" class="nav-link">Search</a>

                @auth
                    @if(auth()->user()->isFarmer())
                        <a href="{{ route('farmer.dashboard') }}" class="nav-link">Dashboard</a>
                        <a href="{{ route('farmer.listings.index') }}" class="nav-link">My Listings</a>
                        <a href="{{ route('farmer.orders') }}" class="nav-link">Orders</a>
                    @elseif(auth()->user()->isBuyer())
                        <a href="{{ route('buyer.dashboard') }}" class="nav-link">Dashboard</a>
                        <a href="{{ route('buyer.orders') }}" class="nav-link">My Orders</a>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">Admin</a>
                    @endif
                @endauth
            </div>

            @auth
                <div class="nav-auth-group">
                    {{-- Dynamic Theme Switcher --}}
                    <button class="theme-toggle-btn" id="theme-toggle" aria-label="Toggle Theme">
                        <!-- Loaded dynamically via JS -->
                    </button>

                    {{-- Notification Bell --}}
                    <a href="{{ route('notifications.index') }}" class="notif-bell" id="notification-bell" title="Notifications">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @php $unread = auth()->user()->unreadNotificationCount(); @endphp
                        @if($unread > 0)
                            <span class="notif-badge" id="notification-count">{{ $unread > 99 ? '99+' : $unread }}</span>
                        @endif
                    </a>

                    {{-- User Dropdown --}}
                    <div class="user-dropdown" id="user-dropdown">
                        <button class="user-dropdown-trigger" id="user-dropdown-btn">
                            <span>{{ auth()->user()->name }}</span>
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="user-dropdown-menu" id="user-dropdown-menu">
                            <a href="{{ route('profile.edit') }}">
                                <span>👤</span> Profile
                            </a>
                            @if(auth()->user()->isFarmer())
                                <a href="{{ route('farmer.dashboard') }}">
                                    <span>📊</span> Dashboard
                                </a>
                            @elseif(auth()->user()->isBuyer())
                                <a href="{{ route('buyer.dashboard') }}">
                                    <span>📊</span> Dashboard
                                </a>
                            @endif
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">
                                    <span>🚪</span> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="nav-auth-group">
                    {{-- Dynamic Theme Switcher --}}
                    <button class="theme-toggle-btn" id="theme-toggle" aria-label="Toggle Theme">
                        <!-- Loaded dynamically via JS -->
                    </button>
                    
                    <a href="{{ route('login') }}" class="nav-link-auth" id="nav-login">Log in</a>
                    <a href="{{ route('register') }}" class="cta-nav" id="cta-nav">Start Selling</a>
                </div>
            @endauth

            <button class="mobile-toggle" id="mobile-toggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    {{-- Flash Messages --}}
    <div class="app-content">
        <div style="padding: 0 24px;">
            @if(session('success'))
                <div class="flash-msg flash-success" id="flash-success">
                    <span>{{ session('success') }}</span>
                    <button onclick="document.getElementById('flash-success').remove()" class="flash-close">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="flash-msg flash-error" id="flash-error">
                    <span>{{ session('error') }}</span>
                    <button onclick="document.getElementById('flash-error').remove()" class="flash-close">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="validation-errors">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- Main Content --}}
        <main>
            @yield('content')
        </main>
    </div>

    {{-- Footer --}}
    <footer class="app-footer">
        <div class="app-footer-inner">
            <div class="footer-col">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                    <span class="logo-icon">🌾</span>
                    <span class="logo-text">Khet<span class="logo-accent">Bazaar</span></span>
                </div>
                <p>Connecting farmers directly with buyers. Fair prices, transparent trade, secure transactions.</p>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="{{ route('home') }}">Browse Listings</a></li>
                    <li><a href="{{ route('search') }}">Search Products</a></li>
                    <li><a href="{{ route('register') }}">Register</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>For Farmers</h3>
                <ul>
                    <li><a href="{{ route('register') }}">Register as Farmer</a></li>
                    <li><a href="#">How It Works</a></li>
                    <li><a href="#">Fair Pricing</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom-bar">
            <p>&copy; {{ date('Y') }} KhetBazaar. Built for India's farmers.</p>
        </div>
    </footer>

    <script src="/antigravity.js"></script>
    <script>
        // User dropdown toggle
        (function() {
            const dropdown = document.getElementById('user-dropdown');
            const btn = document.getElementById('user-dropdown-btn');
            if (!dropdown || !btn) return;

            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdown.classList.toggle('open');
            });
            document.addEventListener('click', () => {
                dropdown.classList.remove('open');
            });
        })();

        // Auto-hide flash messages after 5s
        setTimeout(() => {
            document.getElementById('flash-success')?.remove();
            document.getElementById('flash-error')?.remove();
        }, 5000);
    </script>

    {{-- Floating Theme Toggle in the Bottom Right Corner --}}
    <div class="floating-theme-toggle">
        <button class="theme-toggle-btn" id="theme-toggle-floating" aria-label="Toggle Theme">
            <!-- Loaded dynamically via JS -->
        </button>
    </div>

    @stack('scripts')
</body>
</html>
