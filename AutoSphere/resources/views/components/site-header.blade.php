<aside class="site-sidebar" data-sidebar>
    <div class="sidebar-inner">
        <a href="{{ route('home') }}" class="brand-lockup sidebar-brand">
            <img src="{{ asset('assets/images/logo/brand-logo.png') }}" alt="AutoSphere logo" class="brand-logo">
            <div>
                <span>AutoSphere</span>
                <small>U.S. delivery from $300-$500</small>
            </div>
        </a>

        <div class="sidebar-highlight">
            <span class="sidebar-highlight-label">Core Offer</span>
            <strong>Affordable U.S. shipping</strong>
            <p>Get eligible vehicles delivered nationwide for as low as <strong>$300-$500</strong> with flexible installment payments available.</p>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('home') }}" class="sidebar-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
            <a href="{{ route('home') }}#inventory" class="sidebar-link">Listings</a>
            <a href="{{ route('services') }}" class="sidebar-link {{ request()->routeIs('services') ? 'is-active' : '' }}">Services</a>
            <a href="{{ route('about') }}" class="sidebar-link {{ request()->routeIs('about') ? 'is-active' : '' }}">About</a>
            <a href="{{ route('contact') }}" class="sidebar-link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact</a>
            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.cars.index') }}" class="sidebar-link {{ request()->routeIs('admin.cars.*') ? 'is-active' : '' }}">Manage Cars</a>
                    <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">Users</a>
                    <a href="{{ route('admin.comments.index') }}" class="sidebar-link {{ request()->routeIs('admin.comments.*') ? 'is-active' : '' }}">Comments</a>
                    <a href="{{ route('admin.visitor-logs.index') }}" class="sidebar-link {{ request()->routeIs('admin.visitor-logs.*') ? 'is-active' : '' }}">Visitor Logs</a>
                    <a href="{{ route('admin.cars.create') }}" class="sidebar-link sidebar-link-accent">Submit Listing</a>
                @endif
            @endauth
        </nav>

        <div class="sidebar-footer">
            <button type="button" class="button ghost full-width theme-toggle" data-theme-toggle>
                <span class="theme-toggle-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" role="presentation">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 1 0 9.8 9.8Z"/>
                    </svg>
                </span>
                <span data-theme-label>Dark Mode</span>
            </button>
            @auth
                <div class="sidebar-user-card">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->email }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="button secondary full-width">Logout</button>
                </form>
            @else
                <div class="sidebar-auth-actions">
                    <a href="{{ route('login') }}" class="button secondary full-width">Sign in</a>
                    <a href="{{ route('register') }}" class="button primary full-width">Register</a>
                </div>
            @endauth
        </div>
    </div>
</aside>
