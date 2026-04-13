<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_model_id',
        'car_type_id',
        'fuel_type_id',
        'city_id',
        'title',
        'year',
        'price',
        'mileage',
        'transmission',
        'description',
        'availability_status',
    ];

    protected $casts = [
        'year' => 'integer',
        'price' => 'decimal:2',
        'mileage' => 'integer',
    ];

    public function getFormattedPriceAttribute(): string
    {
        return '$'.number_format((float) $this->price, 0);
    }

    public function getFormattedMileageAttribute(): string
    {
        return number_format($this->mileage).' mi';
    }

    public function getAvailabilityLabelAttribute(): string
    {
        return $this->availability_status === 'sold' ? 'Sold' : 'Available';
    }

    public function carModel(): BelongsTo
    {
        return $this->belongsTo(CarModel::class);
    }

    public function carType(): BelongsTo
    {
        return $this->belongsTo(CarType::class);
    }

    public function fuelType(): BelongsTo
    {
        return $this->belongsTo(FuelType::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(CarImage::class)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(CarImage::class)->where('is_primary', true);
    }

    public function carFeature(): HasOne
    {
        return $this->hasOne(CarFeature::class);
    }

    public function getMakerNameAttribute(): ?string
    {
        return $this->carModel?->maker?->name;
    }

    public function getModelNameAttribute(): ?string
    {
        return $this->carModel?->name;
    }

    public function getFuelTypeNameAttribute(): ?string
    {
        return $this->fuelType?->name;
    }

    public function getCarTypeNameAttribute(): ?string
    {
        return $this->carType?->name;
    }

    public function getStateNameAttribute(): ?string
    {
        return $this->city?->state?->name;
    }

    public function getLocationAttribute(): string
    {
        return collect([$this->city?->name, $this->city?->state?->name])
            ->filter()
            ->unique()
            ->implode(', ');
    }

    public function getPrimaryImagePathAttribute(): string
    {
        return $this->primaryImage?->path
            ?? $this->images->first()?->path
            ?? 'cars/placeholder-sedan.svg';
    }

    public function getEnabledFeatureLabelsAttribute(): array
    {
        return $this->carFeature?->enabledLabels() ?? [];
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['maker'] ?? null, fn (Builder $query, string $maker) => $query->whereHas(
                'carModel.maker',
                fn (Builder $makerQuery) => $makerQuery->where('name', $maker)
            ))
            ->when($filters['min_price'] ?? null, fn (Builder $query, string $minPrice) => $query->where('price', '>=', $minPrice))
            ->when($filters['max_price'] ?? null, fn (Builder $query, string $maxPrice) => $query->where('price', '<=', $maxPrice))
            ->when($filters['location'] ?? null, function (Builder $query, string $location): Builder {
                return $query->where(function (Builder $locationQuery) use ($location): void {
                    $locationQuery
                        ->whereHas('city', fn (Builder $cityQuery) => $cityQuery->where('name', 'like', '%'.$location.'%'))
                        ->orWhereHas('city.state', fn (Builder $stateQuery) => $stateQuery->where('name', 'like', '%'.$location.'%'));
                });
            });
    }
}
