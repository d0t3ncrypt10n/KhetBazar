<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KhetBazaar — Fair Trade Farmer Portal</title>
    <meta name="description" content="KhetBazaar connects farmers directly to buyers. Zero middlemen, zero listing fees, 95% earnings kept. Fresh produce from farm to door.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,700&family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/antigravity.css">
</head>
<body>
    <!-- Particle dust canvas -->
    <canvas id="starfield"></canvas>

    <!-- Floating Navbar -->
    <nav class="navbar" id="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="logo" id="logo">
                <span class="logo-icon">🌾</span>
                <span class="logo-text">Khet<span class="logo-accent">Bazaar</span></span>
            </a>
            <div class="nav-links" id="nav-links">
                <a href="#produce" class="nav-link">Produce</a>
                <a href="#farmers" class="nav-link">Farmers</a>
                <a href="{{ route('search') }}" class="nav-link">Search</a>
                <a href="#trust" class="nav-link">Trust</a>
                @auth
                    <a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a>
                @endauth
            </div>
            @guest
                <div class="nav-auth-group">
                    <a href="{{ route('login') }}" class="nav-link-auth" id="nav-login">Log in</a>
                    <a href="{{ route('register') }}" class="cta-nav" id="cta-nav">Start Selling</a>
                </div>
            @else
                <a href="{{ url('/dashboard') }}" class="cta-nav" id="cta-nav">Dashboard</a>
            @endguest
            <button class="mobile-toggle" id="mobile-toggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="hero-content">
            <div class="hero-text reveal-section">
                <p class="hero-eyebrow">🚀 India's Zero-Middleman Marketplace</p>
                <h1 class="hero-title" id="hero-title">
                    <span class="typewriter-line" id="typewriter-line-1"></span><br>
                    <span class="typewriter-line" id="typewriter-line-2"></span><span class="typewriter-cursor" id="typewriter-cursor">|</span>
                </h1>
                <p class="hero-subtitle">
                    Farmers list produce. Buyers purchase directly. No commission agents,
                    no hidden fees. Just fair prices and fresh food — delivered in 48 hours.
                </p>
                <div class="hero-ctas">
                    <a href="#produce" class="btn btn-primary" id="hero-shop">
                        <span>🛒</span> Shop Produce
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-secondary" id="hero-register">
                        <span>🌱</span> Register as Farmer
                    </a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="orbit-system">
                    <div class="central-produce" id="central-produce">🌾</div>
                    <div class="orbit-ring">
                        <div class="orbit-item orbit-1">🍅</div>
                        <div class="orbit-item orbit-2">🌽</div>
                        <div class="orbit-item orbit-3">🧅</div>
                        <div class="orbit-item orbit-4">🥛</div>
                        <div class="orbit-item orbit-5">🌶️</div>
                        <div class="orbit-item orbit-6">🍇</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="stats-bar reveal-section" id="stats">
        <div class="stats-container">
            <div class="stat-item float-element" style="--float-delay: 0s;">
                <span class="stat-number" data-count="{{ $farmerCount ?? 4800 }}">0</span><span class="stat-plus">+</span>
                <span class="stat-label">Farmers Registered</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item float-element" style="--float-delay: 0.5s;">
                <span class="stat-number">₹0</span>
                <span class="stat-label">Listing Fee</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item float-element" style="--float-delay: 1s;">
                <span class="stat-number">95<span class="stat-percent">%</span></span>
                <span class="stat-label">Earnings Kept</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item float-element" style="--float-delay: 1.5s;">
                <span class="stat-number">48<span class="stat-unit">hr</span></span>
                <span class="stat-label">Payout Speed</span>
            </div>
        </div>
    </section>

    <!-- Category Filter -->
    <section class="categories reveal-section" id="produce">
        <h2 class="section-title float-element" style="--float-delay: 0.2s;">
            Browse <span class="text-green">Fresh</span> Produce
        </h2>
        <p class="section-subtitle">Sourced directly from verified farmers across India</p>
        <div class="category-pills" id="category-pills">
            <a href="{{ route('home') }}" class="pill active" id="pill-all">All</a>
            @foreach($categories as $cat)
                <a href="{{ route('search', ['category_id' => $cat->id]) }}" class="pill" id="pill-{{ $cat->slug ?? Str::slug($cat->name) }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </section>

    <!-- Produce Listings Grid (dynamic from DB) -->
    <section class="produce-grid reveal-section" id="listings">
        <div class="grid-container">
            @forelse($listings as $index => $product)
                <a href="{{ route('listings.show', $product) }}" class="produce-card float-element altitude-{{ ($index % 3) + 1 }}" style="--float-delay: {{ $index * 0.2 }}s;" id="card-{{ $product->id }}">
                    <div class="card-glow"></div>
                    @if($product->farmer && $product->farmer->is_verified)
                        <div class="card-badge">✓ Verified</div>
                    @endif
                    <div class="card-image">
                        <img src="{{ $product->primary_image_url }}" alt="{{ $product->title }}" class="card-img">
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">{{ $product->title }}</h3>
                        <p class="card-origin">📍 {{ $product->city }}, {{ $product->state }}</p>
                        <div class="card-meta">
                            <span class="card-category">{{ $product->category->name ?? 'Produce' }}</span>
                            <span class="card-min">Min: {{ number_format($product->min_order_quantity) }} {{ $product->unit }}</span>
                        </div>
                        @if($product->farmer)
                        <div class="card-farmer">
                            <span class="farmer-avatar">👨‍🌾</span>
                            <span class="farmer-name">{{ $product->farmer->name }}</span>
                            @if($product->farmer->is_verified)
                                <span class="verified-badge" title="Verified farmer">✓</span>
                            @endif
                        </div>
                        @endif
                        <div class="card-footer">
                            <div class="card-price">
                                <span class="price-amount">₹{{ number_format($product->price_per_unit, 2) }}</span>
                                <span class="price-unit">/{{ $product->unit }}</span>
                            </div>
                            <span class="btn-view">View →</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="empty-state">
                    <span class="empty-icon">🌱</span>
                    <h3>No listings yet</h3>
                    <p>Be the first farmer to list produce!</p>
                    <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
                </div>
            @endforelse
        </div>

        @if($listings->hasPages())
        <div class="pagination-wrap">
            {{ $listings->links() }}
        </div>
        @endif
    </section>

    <!-- Farmer Profile Scroll Strip (dynamic) -->
    <section class="farmers-section reveal-section" id="farmers">
        <h2 class="section-title float-element" style="--float-delay: 0.1s;">
            Meet Our <span class="text-gold">Farmers</span>
        </h2>
        <p class="section-subtitle">Verified growers from across India, selling direct</p>
        <div class="farmer-scroll" id="farmer-scroll">
            <div class="farmer-strip">
                @php
                    $farmers = \App\Models\User::where('role', \App\Enums\UserRole::Farmer)
                        ->where('is_verified', true)
                        ->withCount('products')
                        ->orderByDesc('products_count')
                        ->take(8)
                        ->get();
                @endphp
                @foreach($farmers as $i => $farmer)
                <div class="farmer-profile float-element" style="--float-delay: {{ $i * 0.2 }}s;">
                    <div class="profile-glow"></div>
                    <div class="profile-avatar">
                        @if($farmer->profile_picture)
                            <img src="{{ Storage::url($farmer->profile_picture) }}" alt="{{ $farmer->name }}" class="avatar-img">
                        @else
                            👨‍🌾
                        @endif
                    </div>
                    <h4 class="profile-name">{{ $farmer->name }}</h4>
                    <p class="profile-location">{{ $farmer->city ?? '' }}{{ $farmer->city && $farmer->state ? ', ' : '' }}{{ $farmer->state ?? '' }}</p>
                    <span class="profile-specialty">{{ $farmer->products_count }} listing{{ $farmer->products_count != 1 ? 's' : '' }}</span>
                </div>
                @endforeach

                @if($farmers->isEmpty())
                    <div class="empty-farmer-strip">
                        <p>Farmers coming soon — <a href="{{ route('register') }}">be the first!</a></p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Seller CTA Banner -->
    <section class="seller-cta reveal-section" id="sell">
        <div class="cta-container">
            <div class="cta-glow-orb orb-1"></div>
            <div class="cta-glow-orb orb-2"></div>
            <div class="cta-content">
                <span class="cta-emoji float-element" style="--float-delay: 0s;">🌱</span>
                <h2 class="cta-title">Ready to Sell Your Harvest?</h2>
                <p class="cta-text">
                    Join {{ $farmerCount ?? '4,800' }}+ farmers earning fair prices. Zero listing fees.
                    Get paid within 48 hours. Your produce, your price, your profit.
                </p>
                <div class="cta-buttons">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg" id="cta-register">
                        Start Selling Today
                    </a>
                    <a href="{{ route('search') }}" class="btn btn-ghost" id="cta-learn">
                        Browse Listings →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Bar -->
    <section class="trust-bar reveal-section" id="trust">
        <div class="trust-container">
            <div class="trust-item float-element" style="--float-delay: 0s;">
                <div class="trust-icon">🔒</div>
                <h4 class="trust-title">Secure Payments</h4>
                <p class="trust-desc">Bank-grade encryption for every transaction</p>
            </div>
            <div class="trust-item float-element" style="--float-delay: 0.3s;">
                <div class="trust-icon">✅</div>
                <h4 class="trust-title">Certified Organic</h4>
                <p class="trust-desc">Verified organic farms with lab-tested produce</p>
            </div>
            <div class="trust-item float-element" style="--float-delay: 0.6s;">
                <div class="trust-icon">🚚</div>
                <h4 class="trust-title">Farm-to-Door</h4>
                <p class="trust-desc">Direct delivery, no warehouse middlemen</p>
            </div>
            <div class="trust-item float-element" style="--float-delay: 0.9s;">
                <div class="trust-icon">📞</div>
                <h4 class="trust-title">Farmer Helpline</h4>
                <p class="trust-desc">24/7 support in 12 regional languages</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <span class="logo-icon">🌾</span>
                <span class="logo-text">Khet<span class="logo-accent">Bazaar</span></span>
            </div>
            <p class="footer-tagline">Fair trade. Direct from farm. No middlemen.</p>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} KhetBazaar. Built for India's farmers.</p>
            </div>
        </div>
    </footer>

    <script src="/antigravity.js"></script>

    {{-- Floating Theme Toggle in the Bottom Right Corner --}}
    <div class="floating-theme-toggle">
        <button class="theme-toggle-btn" id="theme-toggle-floating" aria-label="Toggle Theme">
            <!-- Loaded dynamically via JS -->
        </button>
    </div>
</body>
</html>
