@extends('layout')

@section('title', $car->title . ' | AutoSphere')
@section('meta_title', $car->title . ' | AutoSphere')
@section('meta_description', \Illuminate\Support\Str::limit(trim($car->description), 160))
@section('meta_image', asset('storage/'.$car->primary_image_path))
@section('meta_url', route('cars.show', $car->id))
@section('meta_type', 'product')
@section('structured_data')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $car->title,
            'description' => trim($car->description),
            'image' => [asset('storage/'.$car->primary_image_path)],
            'brand' => [
                '@type' => 'Brand',
                'name' => $car->maker_name,
            ],
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'USD',
                'price' => (float) $car->price,
                'availability' => $car->availability_status === 'sold'
                    ? 'https://schema.org/SoldOut'
                    : 'https://schema.org/InStock',
                'url' => route('cars.show', $car->id),
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@section('content')
    @php
        $whatsAppNumber = preg_replace('/\D+/', '', (string) config('contact.whatsapp_number'));
        $salesPhoneLink = preg_replace('/[^0-9+]/', '', (string) config('contact.phone_link'));
        $salesPhoneDisplay = config('contact.phone_display');
        $salesEmail = config('contact.sales_email');
        $carName = trim(collect([$car->maker_name, $car->model_name, $car->year])->filter()->implode(' '));
        $shareUrl = route('cars.show', $car->id, true);
        $whatsAppChatUrl = 'https://wa.me/'.$whatsAppNumber.'?text='.rawurlencode(
            "Hello, I'm interested in {$car->title}".($carName ? " ({$carName})" : '').". Please share the U.S. delivery and financing details. Car link: {$shareUrl}"
        );
        $whatsAppOfferUrl = 'https://wa.me/'.$whatsAppNumber.'?text='.rawurlencode(
            "Hello, I want to make an offer for {$car->title}".($carName ? " ({$carName})" : '').". Please let me know the next steps, delivery cost, and financing options. Car Listing link: {$shareUrl}"
        );
    @endphp

    <div class="detail-page">
        <section class="panel detail-heading">
            <div class="detail-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <a href="{{ route('home') }}#inventory">Listings</a>
                <span>/</span>
                <span>{{ $car->title }}</span>
            </div>

            <div class="detail-title-row">
                <div>
                    <h1 class="section-title detail-main-title">{{ $car->title }}</h1>
                    <p class="muted detail-subheadline">{{ $car->maker_name }} {{ $car->model_name }} {{ $car->car_type_name }} in {{ $car->location }}</p>
                </div>
                <div class="detail-title-actions">
                    <a href="{{ $whatsAppChatUrl }}" class="button success" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a>
                    <a href="tel:{{ $salesPhoneLink }}" class="button secondary">Call Dealer</a>
                    <button
                        type="button"
                        class="button ghost share-button"
                        data-share-button
                        data-share-url="{{ $shareUrl }}"
                    >
                        <span class="share-button-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" role="presentation">
                                <path d="M18 8a3 3 0 1 0-2.82-4H15a3 3 0 0 0 .18 1.01L8.91 8.14a3 3 0 0 0-1.91-.69 3 3 0 1 0 1.91 5.31l6.27 3.13A3 3 0 0 0 15 17a3 3 0 1 0 .18-1.01l-6.27-3.13a3.02 3.02 0 0 0 0-1.72l6.27-3.13C15.7 7.63 16.79 8 18 8Z"/>
                            </svg>
                        </span>
                        <span>Share</span>
                    </button>
                </div>
            </div>

            <div class="detail-meta-row">
                <span>{{ $car->year }}</span>
                <span>{{ $car->formatted_mileage }}</span>
                <span>{{ $car->transmission }}</span>
                <span>{{ $car->fuel_type_name }}</span>
                <span>{{ $car->location }}</span>
            </div>

        </section>

        <section class="split detail-content-grid">
            <div class="detail-main-stack">
                <div class="gallery-card detail-gallery-card">
                    <div class="detail-gallery-topbar">
                        <div>
                            <h2 class="card-title detail-section-title" style="margin-bottom: 4px;">Photo Gallery</h2>
                            <p class="muted">{{ max($car->images->count(), 1) }} {{ \Illuminate\Support\Str::plural('photo', max($car->images->count(), 1)) }} available for this car.</p>
                        </div>
                    </div>

                    <div class="detail-image detail-gallery-main">
                        <img
                            id="detail-main-image"
                            src="{{ asset('storage/'.$car->primary_image_path) }}"
                            alt="{{ $car->title }}"
                        >
                    </div>

                    <div class="detail-thumbnail-row">
                        @foreach ($car->images->count() ? $car->images : collect([(object) ['path' => $car->primary_image_path]]) as $image)
                            <button
                                type="button"
                                class="detail-thumb-button @if ($loop->first) is-active @endif"
                                data-gallery-thumb
                                data-image-src="{{ asset('storage/'.$image->path) }}"
                                data-image-alt="{{ $car->title }}"
                            >
                                @if (($image->is_primary ?? false) || ($loop->first && $car->images->isEmpty()))
                                    <span class="detail-thumb-badge">Primary</span>
                                @endif
                                <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $car->title }}">
                            </button>
                        @endforeach
                    </div>
                </div>

                <section class="panel">
                    <h2 class="card-title detail-section-title">Car Overview</h2>
                    <div class="overview-grid">
                        <div class="overview-item">
                            <strong>Body</strong>
                            <span>{{ $car->car_type_name ?? 'N/A' }}</span>
                        </div>
                        <div class="overview-item">
                            <strong>Mileage</strong>
                            <span>{{ $car->formatted_mileage }}</span>
                        </div>
                        <div class="overview-item">
                            <strong>Fuel Type</strong>
                            <span>{{ $car->fuel_type_name ?? 'N/A' }}</span>
                        </div>
                        <div class="overview-item">
                            <strong>Year</strong>
                            <span>{{ $car->year }}</span>
                        </div>
                        <div class="overview-item">
                            <strong>Transmission</strong>
                            <span>{{ $car->transmission }}</span>
                        </div>
                        <div class="overview-item">
                            <strong>Model</strong>
                            <span>{{ $car->model_name ?? 'N/A' }}</span>
                        </div>
                        <div class="overview-item">
                            <strong>Maker</strong>
                            <span>{{ $car->maker_name ?? 'N/A' }}</span>
                        </div>
                        <div class="overview-item">
                            <strong>Condition</strong>
                            <span>{{ $car->year >= now()->subYears(2)->year ? 'Newer stock' : 'Pre-owned' }}</span>
                        </div>
                    </div>
                </section>

                <section class="panel">
                    <h2 class="card-title detail-section-title">Description</h2>
                    <div class="detail-copy">
                        <p>{{ $car->description }}</p>
                    </div>
                </section>

                <section class="panel">
                    <div class="section-head" style="margin-bottom: 16px;">
                        <div>
                            <h2 class="card-title detail-section-title" style="margin-bottom: 6px;">Car Features</h2>
                            <p class="muted">Highlighted equipment and comfort options for this vehicle.</p>
                        </div>
                    </div>

                    @if (count($car->enabled_feature_labels))
                        <div class="feature-list-grid">
                            @foreach ($car->enabled_feature_labels as $feature)
                                <div class="feature-card">
                                    <span class="feature-icon">&#10003;</span>
                                    <span>{{ $feature }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-inline-state">
                            <p class="muted">No extra features have been added for this listing yet.</p>
                        </div>
                    @endif
                </section>

                <section class="panel">
                    <h2 class="card-title detail-section-title">Location</h2>
                    <div class="location-box">
                        <p>{{ $car->location }}</p>
                        <a
                            href="https://maps.google.com/?q={{ urlencode($car->location) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="button ghost"
                        >
                            Get Directions
                        </a>
                    </div>
                </section>

                <section class="panel">
                    <div class="section-head" style="margin-bottom: 16px;">
                        <div>
                            <h2 class="card-title detail-section-title" style="margin-bottom: 6px;">Comments</h2>
                            <p class="muted">Questions, feedback, and buying intent from registered users.</p>
                        </div>
                    </div>

                    @auth
                        <form action="{{ route('comments.store') }}" method="POST" class="comment-form">
                            @csrf
                            <input type="hidden" name="car_id" value="{{ $car->id }}">
                            <textarea id="comment" name="comment" rows="4" placeholder="Ask about inspection history, payment options, or availability." required>{{ old('comment') }}</textarea>
                            <div class="form-actions" style="margin-top: 14px;">
                                <button type="submit">Post Comment</button>
                            </div>
                        </form>
                    @else
                        <div class="empty-inline-state">
                            <p class="muted">Login to comment or save cars.</p>
                        </div>
                    @endauth

                    @if ($comments->count())
                        <div class="comment-list">
                            @foreach ($comments as $comment)
                                <article class="comment-card">
                                    <div class="comment-head">
                                        <div>
                                            <strong>{{ $comment->user->name }}</strong>
                                            <p class="muted">{{ $comment->created_at->diffForHumans() }}</p>
                                        </div>
                                        @auth
                                            @if ($comment->user_id === auth()->id())
                                                <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="button ghost">Delete</button>
                                                </form>
                                            @endif
                                        @endauth
                                    </div>
                                    <p class="comment-copy">{{ $comment->comment }}</p>
                                </article>
                            @endforeach
                        </div>

                        <div class="pagination">
                            {{ $comments->links() }}
                        </div>
                    @else
                        <div class="empty-inline-state">
                            <p class="muted">No comments yet.</p>
                        </div>
                    @endif
                </section>
            </div>

            <aside class="detail-sidebar-card">
                <div>
                    <span class="eyebrow">Featured</span>
                    <p class="price">{{ $car->formatted_price }}</p>
                </div>

                @auth
                    @if ($isFavorited)
                        <form action="{{ route('favorites.destroy', $car) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button primary full-width">Remove from Saved</button>
                        </form>
                    @else
                        <form action="{{ route('favorites.store', $car) }}" method="POST">
                            @csrf
                            <button type="submit" class="button primary full-width">Save This Car</button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="button primary">Login to Save</a>
                @endauth

                <a href="{{ $whatsAppOfferUrl }}" class="button secondary" target="_blank" rel="noopener noreferrer">Make An Offer</a>

                <div class="stats">
                    <div class="stat">
                        <strong>Location</strong>
                        {{ $car->location }}
                    </div>
                    <div class="stat">
                        <strong>Car Type</strong>
                        {{ $car->car_type_name }}
                    </div>
                    <div class="stat">
                        <strong>Fuel Type</strong>
                        {{ $car->fuel_type_name }}
                    </div>
                    <div class="stat">
                        <strong>Transmission</strong>
                        {{ $car->transmission }}
                    </div>
                </div>

                <div class="dealer-card">
                    <h3 class="card-title">Dealer Contact</h3>
                    <p class="muted">AutoSphere Premium Dealer</p>
                    <div class="dealer-contact-list">
                        <a href="tel:{{ $salesPhoneLink }}">{{ $salesPhoneDisplay }}</a>
                        <a href="{{ $whatsAppChatUrl }}" target="_blank" rel="noopener noreferrer">Chat via WhatsApp</a>
                        <a href="mailto:{{ $salesEmail }}">{{ $salesEmail }}</a>
                    </div>
                </div>

                <div class="actions">
                    <a href="{{ route('home') }}" class="button secondary">Back to Listings</a>
                </div>
            </aside>
        </section>
    </div>
@endsection
