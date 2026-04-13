<!DOCTYPE html>
<html lang="en">
<head>
    @php
        $defaultTitle = 'AutoSphere';
        $metaTitle = trim($__env->yieldContent('meta_title', $__env->yieldContent('title', $defaultTitle)));
        $metaDescription = trim($__env->yieldContent('meta_description', 'AutoSphere is a modern U.S. car marketplace with nationwide delivery, flexible installment options, and premium inventory.'));
        $metaImage = trim($__env->yieldContent('meta_image', asset('assets/images/static/slider1.jpg')));
        $metaUrl = trim($__env->yieldContent('meta_url', url()->current()));
        $metaType = trim($__env->yieldContent('meta_type', 'website'));
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $metaUrl }}">
    <meta property="og:type" content="{{ $metaType }}">
    <meta property="og:site_name" content="AutoSphere">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $metaUrl }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $metaImage }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}">
    <script src="{{ asset('assets/js/app.js') }}" defer></script>
    @yield('structured_data')
</head>
<body>
    <div class="app-shell">
        <x-site-header />

        <div class="sidebar-overlay" data-sidebar-overlay></div>

        <main class="page-shell">
            <div class="container page-stack">
                <div class="mobile-topbar">
                    <div class="mobile-topbar-main">
                        <button type="button" class="sidebar-toggle" data-sidebar-toggle aria-label="Open navigation">
                            <i class="fas fa-bars    "></i>
                        </button>
                        <a href="{{ route('home') }}" class="mobile-brand">AutoSphere</a>
                        <button type="button" class="button ghost mobile-theme-toggle" data-theme-toggle>
                            <span class="theme-toggle-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" role="presentation">
                                    <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 1 0 9.8 9.8Z"/>
                                </svg>
                            </span>
                            <span data-theme-label>Dark</span>
                        </button>
                    </div>

                    @auth
                        <div class="mobile-topbar-actions">
                            <span class="mobile-user-label">{{ auth()->user()->name }}</span>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="button secondary mobile-logout-button">Logout</button>
                            </form>
                        </div>
                    @endauth
                </div>

                @if (session('success'))
                    <div class="flash">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="error-list">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="error-list">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')

                <footer class="site-footer">
                    <div class="site-footer-grid">
                        <div class="site-footer-brand">
                            <div class="brand-lockup">
                                <img src="{{ asset('assets/images/logo/brand-logo.png') }}" alt="AutoSphere logo" class="brand-logo">
                                <div>
                                    <span>AutoSphere</span>
                                    <small>U.S. car buying made easier</small>
                                </div>
                            </div>
                            <p>Shop quality vehicles across the United States with eligible delivery from as low as $300-$500 and flexible installment payment options for qualified buyers.</p>
                        </div>

                        <div>
                            <h3>Quick Links</h3>
                            <div class="site-footer-links">
                                <a href="{{ route('home') }}">Home</a>
                                <a href="{{ route('home') }}#inventory">Browse Cars</a>
                                <a href="{{ route('services') }}">Services</a>
                                <a href="{{ route('about') }}">About</a>
                                <a href="{{ route('contact') }}">Contact</a>
                                @guest
                                    <a href="{{ route('login') }}">Login</a>
                                    <a href="{{ route('register') }}">Register</a>
                                @endguest
                            </div>
                        </div>

                        <div>
                            <h3>Buyer Support</h3>
                            <div class="site-footer-links">
                                <span>Nationwide shipping: $300-$500</span>
                                <span>Installment payment support available</span>
                                <a href="tel:{{ config('contact.phone_link') }}">Call: {{ config('contact.phone_display') }}</a>
                                <a href="mailto:{{ config('contact.sales_email') }}">{{ config('contact.sales_email') }}</a>
                            </div>
                        </div>

                        <div>
                            <h3>Follow AutoSphere</h3>
                            <div class="site-footer-links social-links">
                                @if (config('social.facebook'))
                                    <x-social-link platform="facebook" :url="config('social.facebook')" label="Facebook" />
                                @endif
                                @if (config('social.instagram'))
                                    <x-social-link platform="instagram" :url="config('social.instagram')" label="Instagram" />
                                @endif
                                @if (config('social.twitter'))
                                    <x-social-link platform="twitter" :url="config('social.twitter')" label="Twitter" />
                                @endif
                                @if (config('social.tiktok'))
                                    <x-social-link platform="tiktok" :url="config('social.tiktok')" label="TikTok" />
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="site-footer-bottom">
                        <span>&copy; {{ now()->year }} AutoSphere. All rights reserved.</span>
                        <span>Low U.S. shipping. Flexible payments. Better access to cars.</span>
                    </div>
                </footer>
            </div>
        </main>
    </div>
</body>
</html>
