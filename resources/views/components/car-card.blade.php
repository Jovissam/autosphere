@props(['car'])

<article class="vehicle-card">
    <div class="vehicle-media">
        <img src="{{ asset('storage/'.$car->primary_image_path) }}" alt="{{ $car->title }}">
        <span class="vehicle-chip">{{ $car->location }}</span>
        <span class="vehicle-status-badge {{ $car->availability_status === 'sold' ? 'is-sold' : 'is-available' }}">
            {{ $car->availability_label }}
        </span>
        @auth
            @if ($car->is_favorited ?? false)
                <span class="vehicle-save-badge">Saved</span>
            @endif
        @endauth
    </div>

    <div class="vehicle-body">
        <div class="vehicle-topline">
            <span class="vehicle-label">Featured Deal</span>
            <strong class="vehicle-price">{{ $car->formatted_price }}</strong>
        </div>

        <h3 class="vehicle-title">{{ $car->title }}</h3>
        <p class="vehicle-subtitle">{{ $car->maker_name }} {{ $car->model_name }} | {{ $car->year }}</p>

        <div class="vehicle-specs">
            <span>{{ $car->formatted_mileage }}</span>
            <span>{{ $car->fuel_type_name }}</span>
            <span>{{ $car->transmission }}</span>
        </div>

        <div class="vehicle-actions">
            <a href="{{ route('cars.show', $car->id) }}" class="button primary">View Details</a>
            @auth
                @if ($car->is_favorited ?? false)
                    <span class="button secondary is-static">In Favorites</span>
                @endif
            @endauth
        </div>
    </div>
</article>
