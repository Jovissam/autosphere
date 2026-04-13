@extends('layout')

@section('title', 'AutoSphere | Browse Cars')
@section('meta_title', 'AutoSphere | U.S. Cars, Shipping, and Flexible Payments')
@section('meta_description', 'Browse premium cars across the United States with AutoSphere. Explore inventory, low nationwide shipping, and installment payment options.')
@section('meta_image', asset('assets/images/static/slider1.jpg'))
@section('meta_url', route('home'))

@section('content')
    <section
        class="hero hero-fullscreen hero-with-image"
        style="background-image:
            url('{{ asset('assets/images/static/slider1.jpg') }}');"
    >
        <div class="hero-grid">
            <div class="hero-copy">
                <span class="eyebrow">Worldwide delivery accross +97 Countries and flexible financing</span>
                <h1 class="hero-headline-light">Buy your next car with low shipping and installment payment options.</h1>
                <p>AutoSphere helps buyers across the United States shop premium vehicles with eligible nationwide shipping from <strong>$300-$500</strong> and structured installment plans that make ownership easier.</p>

                <div class="value-banner">
                    <div class="value-banner-card is-primary">
                        <span>Nationwide Shipping</span>
                        <strong>$300-$500</strong>
                        <p>Available on qualifying delivery routes across the U.S.</p>
                    </div>
                    <div class="value-banner-card">
                        <span>Payment Flexibility</span>
                        <strong>Installments</strong>
                        <p>Spread your payment over agreed milestones instead of paying once.</p>
                    </div>
                </div>


                
            </div>

            <div class="hero-filter">
                <div class="section-head" style="margin-bottom: 18px;">
                    <div>
                        <h2 class="card-title">Search inventory</h2>
                        <p class="muted">Choose your preferred make, city, and budget range, then ask us about delivery and payment options.</p>
                    </div>
                </div>

                <form action="{{ route('home') }}" method="GET" class="filters">
                    <div class="field-span-6">
                        <label for="maker">Brand</label>
                        <select id="maker" name="maker">
                            <option value="">All brands</option>
                            @foreach ($makers as $maker)
                                <option value="{{ $maker }}" @selected(($filters['maker'] ?? '') === $maker)>{{ $maker }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field-span-6">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location" value="{{ $filters['location'] ?? '' }}" placeholder="Miami, FL">
                    </div>
                    <div class="field-span-6">
                        <label for="min_price">Min price</label>
                        <input type="number" id="min_price" name="min_price" value="{{ $filters['min_price'] ?? '' }}" placeholder="25000">
                    </div>
                    <div class="field-span-6">
                        <label for="max_price">Max price</label>
                        <input type="number" id="max_price" name="max_price" value="{{ $filters['max_price'] ?? '' }}" placeholder="75000">
                    </div>
                    <div class="field-span-12 filter-actions">
                        <button type="submit" class="button primary">Search Cars</button>
                        <a href="{{ route('home') }}" class="button secondary">Reset</a>
                    </div>
                </form>

                
            </div>
        </div>
    </section>

    <section id="brands" class="brand-strip">
        <div class="section-head" style="margin-bottom: 18px;">
            <div>
                <h2 class="card-title">Explore our premium brands</h2>
                <p class="muted">Quick access to the makes currently in stock.</p>
            </div>
            <a href="#inventory" class="button ghost">View all vehicles</a>
        </div>

        <div class="brand-grid">
            @forelse ($makers as $maker)
                <div class="brand-pill">
                    <img
                        src="{{ asset('assets/images/brands/logos/' . \Illuminate\Support\Str::slug($maker) . '.svg') }}"
                        alt="{{ $maker }} logo"
                        class="brand-pill-logo"
                    >
                    <strong>{{ $maker }}</strong>
                    <span class="muted">In marketplace</span>
                </div>
            @empty
                <div class="brand-pill">
                    <strong>No brands yet</strong>
                    <span class="muted">Add your first vehicle</span>
                </div>
            @endforelse
             <div class="brand-pill">
                   <strong>Other Brands</strong>
                    <strong></strong>
                    <span class="muted">In marketplace</span>
                </div>
        </div>
    </section>

    @if ($cars->count())
        <section id="inventory" class="listing-layout">
            <aside class="sidebar-stack">
                <div class="panel">
                    <span class="eyebrow">Featured model browsing</span>
                    <h2 class="card-title">Browse smarter</h2>
                    <p class="muted">Start with location, then compare mileage, transmission, and fuel type across your shortlist to move faster.</p>
                </div>

                <div class="panel">
                    <h2 class="card-title">Current search</h2>
                    <div class="spec-grid" style="margin-top: 14px;">
                        <div class="spec-chip">
                            <strong>Brand</strong>
                            {{ $filters['maker'] ?? 'Any brand' }}
                        </div>
                        <div class="spec-chip">
                            <strong>Location</strong>
                            {{ $filters['location'] ?? 'Any location' }}
                        </div>
                        <div class="spec-chip">
                            <strong>Min price</strong>
                            {{ !empty($filters['min_price']) ? '$'.number_format((float) $filters['min_price'], 0) : 'No minimum' }}
                        </div>
                        <div class="spec-chip">
                            <strong>Max price</strong>
                            {{ !empty($filters['max_price']) ? '$'.number_format((float) $filters['max_price'], 0) : 'No maximum' }}
                        </div>
                    </div>
                </div>
            </aside>

            <div>
                <div class="results-bar" style="margin-bottom: 18px;">
                    <div>
                        <h2 class="card-title">Explore all vehicles</h2>
                        <p class="muted">A cleaner card grid with the key details visible at a glance.</p>
                    </div>
                    <span class="results-badge">{{ $cars->total() }} cars found</span>
                </div>

                <section class="market-grid">
                    @foreach ($cars as $car)
                        <x-car-card :car="$car" />
                    @endforeach
                </section>

                <div class="pagination">
                    {{ $cars->links() }}
                </div>
            </div>
        </section>
    @else
        <section class="empty-state">
            <h2>No cars found</h2>
            <p class="muted">Try adjusting the brand, price range, or location filters.</p>
        </section>
    @endif
@endsection
