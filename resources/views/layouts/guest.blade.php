<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>KhetBazaar — {{ $title ?? 'Authentication' }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,700&family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="/antigravity.css">

        <!-- Scripts -->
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

        <style>
            body {
                font-family: 'Inter', sans-serif !important;
                background: var(--bg) !important;
                color: var(--text) !important;
            }
            .guest-wrapper {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 40px 24px;
                position: relative;
                z-index: 1;
            }
            .guest-logo {
                display: flex;
                align-items: center;
                gap: 10px;
                text-decoration: none;
                margin-bottom: 32px;
                animation: float 6s ease-in-out infinite;
            }
            .guest-logo .logo-icon { font-size: 2.2rem; }
            .guest-logo .logo-text { font-size: 1.6rem; }
            .guest-card {
                width: 100%;
                max-width: 460px;
                background: var(--glass-bg);
                backdrop-filter: var(--glass-blur);
                -webkit-backdrop-filter: var(--glass-blur);
                border: 1px solid var(--glass-border);
                border-radius: 24px;
                padding: 36px 32px;
                box-shadow: var(--shadow-card);
                position: relative;
                overflow: hidden;
            }
            .guest-card::before {
                content: '';
                position: absolute;
                top: -60%;
                left: -60%;
                width: 220%;
                height: 220%;
                background: radial-gradient(circle, var(--green-dim) 0%, transparent 60%);
                opacity: 0.3;
                pointer-events: none;
            }
            .guest-card > * { position: relative; z-index: 1; }

            /* Primary button overrides */
            .guest-card button[type="submit"],
            .guest-card .ms-3 {
                background: linear-gradient(135deg, var(--green), var(--green-bright)) !important;
                color: #fff !important;
                border: none !important;
                border-radius: 12px !important;
                padding: 10.5px 24px !important;
                font-family: 'Inter', sans-serif !important;
                font-weight: 600 !important;
                font-size: 0.9rem !important;
                cursor: pointer;
                transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.35s !important;
                box-shadow: 0 6px 20px var(--green-dim) !important;
            }
            .guest-card button[type="submit"]:hover {
                transform: translateY(-3px) scale(1.02) !important;
                box-shadow: var(--shadow-hover) !important;
            }
        </style>
    </head>
    <body>

        <canvas id="starfield"></canvas>

        <div class="guest-wrapper">
            <a href="/" class="guest-logo">
                <span class="logo-icon">🌾</span>
                <span class="logo-text">Khet<span class="logo-accent">Bazaar</span></span>
            </a>

            <div class="guest-card">
                {{ $slot }}
            </div>
        </div>

        <script src="/antigravity.js"></script>

        {{-- Floating Theme Toggle in the Bottom Right Corner --}}
        <div class="floating-theme-toggle">
            <button class="theme-toggle-btn" id="theme-toggle-floating" aria-label="Toggle Theme">
                <!-- Loaded dynamically via JS -->
            </button>
        </div>
    </body>
</html>
