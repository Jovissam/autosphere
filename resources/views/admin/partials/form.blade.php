<div class="form-grid" style="margin: 24px 0;">
    <div class="field-span-6">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title', $car?->title ?? '') }}" required>
    </div>
    <div class="field-span-3">
        <label for="maker_id">Maker</label>
        <select id="maker_id" name="maker_id">
            <option value="">Select maker</option>
            @foreach ($makers as $maker)
                <option
                    value="{{ $maker->id }}"
                    @selected((string) old('maker_id', $car?->carModel?->maker_id ?? '') === (string) $maker->id)
                >
                    {{ $maker->name }}
                </option>
            @endforeach
        </select>
        <p class="muted" style="margin: 8px 0 0;">Pick an existing brand, or leave this blank and add a custom brand below.</p>
    </div>
    <div class="field-span-3">
        <label for="car_model_id">Model</label>
        <select id="car_model_id" name="car_model_id">
            <option value="">Select model</option>
            @foreach ($models as $model)
                <option value="{{ $model->id }}" @selected((string) old('car_model_id', $car?->car_model_id ?? '') === (string) $model->id)>
                    {{ $model->maker->name }} - {{ $model->name }}
                </option>
            @endforeach
        </select>
        <p class="muted" style="margin: 8px 0 0;">Pick an existing model, or leave this blank and add a custom model below.</p>
    </div>
    <div class="field-span-3">
        <label for="custom_maker_name">Custom brand</label>
        <input
            type="text"
            id="custom_maker_name"
            name="custom_maker_name"
            value="{{ old('custom_maker_name') }}"
            placeholder="Tesla"
        >
    </div>
    <div class="field-span-3">
        <label for="custom_model_name">Custom model</label>
        <input
            type="text"
            id="custom_model_name"
            name="custom_model_name"
            value="{{ old('custom_model_name') }}"
            placeholder="Model Y"
        >
    </div>
    <div class="field-span-3">
        <label for="year">Year</label>
        <input type="number" id="year" name="year" value="{{ old('year', $car?->year ?? '') }}" required>
    </div>
    <div class="field-span-3">
        <label for="price">Price (USD)</label>
        <input type="number" id="price" name="price" value="{{ old('price', $car?->price ?? '') }}" step="0.01" required>
    </div>
    <div class="field-span-3">
        <label for="mileage">Mileage (miles)</label>
        <input type="number" id="mileage" name="mileage" value="{{ old('mileage', $car?->mileage ?? '') }}" required>
    </div>
    <div class="field-span-3">
        <label for="car_type_id">Car type</label>
        <select id="car_type_id" name="car_type_id" required>
            <option value="">Select type</option>
            @foreach ($carTypes as $carType)
                <option value="{{ $carType->id }}" @selected((string) old('car_type_id', $car?->car_type_id ?? '') === (string) $carType->id)>
                    {{ $carType->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="field-span-4">
        <label for="fuel_type_id">Fuel type</label>
        <select id="fuel_type_id" name="fuel_type_id" required>
            <option value="">Select fuel type</option>
            @foreach ($fuelTypes as $fuelType)
                <option value="{{ $fuelType->id }}" @selected((string) old('fuel_type_id', $car?->fuel_type_id ?? '') === (string) $fuelType->id)>
                    {{ $fuelType->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="field-span-4">
        <label for="transmission">Transmission</label>
        <input type="text" id="transmission" name="transmission" value="{{ old('transmission', $car?->transmission ?? '') }}" required>
    </div>
    <div class="field-span-4">
        <label for="availability_status">Availability</label>
        <select id="availability_status" name="availability_status" required>
            <option value="available" @selected(old('availability_status', $car?->availability_status ?? 'available') === 'available')>Available</option>
            <option value="sold" @selected(old('availability_status', $car?->availability_status ?? 'available') === 'sold')>Sold</option>
        </select>
    </div>
    <div class="field-span-4">
        <label for="state_id">State</label>
        <select id="state_id" name="state_id" required>
            <option value="">Select state</option>
            @foreach ($states as $state)
                <option value="{{ $state->id }}" @selected((string) old('state_id', $car?->city?->state_id ?? '') === (string) $state->id)>
                    {{ $state->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="field-span-6">
        <label for="city_id">City</label>
        <select id="city_id" name="city_id" required>
            <option value="">Select city</option>
            @foreach ($cities as $city)
                <option value="{{ $city->id }}" @selected((string) old('city_id', $car?->city_id ?? '') === (string) $city->id)>
                    {{ $city->state->name }} - {{ $city->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="field-span-6">
        <label for="images">Listing images</label>
        <input type="file" id="images" name="images[]" accept="image/*" multiple {{ $car ? '' : 'required' }}>
        <p class="muted" style="margin: 8px 0 0;">Upload multiple images for the gallery. The selected primary image will be used on the homepage cards and at the top of the detail page.</p>
    </div>
    <div class="field-span-6">
        <label for="primary_image_index">Primary image position in upload</label>
        <input
            type="number"
            id="primary_image_index"
            name="primary_image_index"
            min="0"
            value="{{ old('primary_image_index', 0) }}"
            placeholder="0"
        >
        <p class="muted" style="margin: 8px 0 0;">If you upload 5 files, use 0 for the first file, 1 for the second, and so on.</p>
    </div>
    <div class="field-span-12">
        <label>Car Features</label>
        <div class="feature-toggle-grid">
            @foreach (\App\Models\CarFeature::LABELS as $key => $label)
                <label class="feature-toggle">
                    <input
                        type="hidden"
                        name="feature_{{ $key }}"
                        value="0"
                    >
                    <input
                        type="checkbox"
                        name="feature_{{ $key }}"
                        value="1"
                        @checked(old('feature_'.$key, (int) ($car?->carFeature?->{$key} ?? false)))
                    >
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>
    </div>
    <div class="field-span-12">
        <label for="description">Description</label>
        <textarea id="description" name="description" required>{{ old('description', $car?->description ?? '') }}</textarea>
    </div>
</div>

@if ($car?->images?->count())
    <div style="margin-bottom: 24px;">
        <label>Current gallery</label>
        <div class="existing-image-grid">
            @foreach ($car->images as $image)
                <label class="existing-image-card">
                    <input
                        type="radio"
                        name="current_primary_image_id"
                        value="{{ $image->id }}"
                        @checked((string) old('current_primary_image_id', $car->primaryImage?->id) === (string) $image->id)
                    >
                    <div class="detail-image existing-image-preview">
                        <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $car->title }}">
                    </div>
                    <span class="existing-image-meta">
                        {{ $image->is_primary ? 'Current primary image' : 'Mark as primary image' }}
                    </span>
                </label>
            @endforeach
        </div>
        <p class="muted" style="margin-top: 12px;">
            Keep the current gallery and choose a different primary image, or upload a full new gallery above to replace all existing photos.
        </p>
    </div>
@endif

<div class="form-actions">
    <button type="submit">{{ $car ? 'Update Car' : 'Save Car' }}</button>
    <a href="{{ route('admin.cars.index') }}" class="button secondary">Cancel</a>
</div>
