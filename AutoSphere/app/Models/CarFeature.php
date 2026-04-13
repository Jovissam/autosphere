<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarFeature extends Model
{
    use HasFactory;

    public const LABELS = [
        'abs' => 'ABS',
        'air_conditioning' => 'Air Conditioning',
        'power_windows' => 'Power Windows',
        'power_door_locks' => 'Power Door Locks',
        'cruise_control' => 'Cruise Control',
        'bluetooth_connectivity' => 'Bluetooth Connectivity',
        'remote_start' => 'Remote Start',
        'gps_navigation' => 'GPS Navigation',
        'heated_seats' => 'Heated Seats',
        'climate_control' => 'Climate Control',
        'rear_parking_sensors' => 'Rear Parking Sensors',
        'leather_seats' => 'Leather Seats',
    ];

    protected $primaryKey = 'car_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'car_id',
        'abs',
        'air_conditioning',
        'power_windows',
        'power_door_locks',
        'cruise_control',
        'bluetooth_connectivity',
        'remote_start',
        'gps_navigation',
        'heated_seats',
        'climate_control',
        'rear_parking_sensors',
        'leather_seats',
    ];

    protected $casts = [
        'car_id' => 'integer',
        'abs' => 'boolean',
        'air_conditioning' => 'boolean',
        'power_windows' => 'boolean',
        'power_door_locks' => 'boolean',
        'cruise_control' => 'boolean',
        'bluetooth_connectivity' => 'boolean',
        'remote_start' => 'boolean',
        'gps_navigation' => 'boolean',
        'heated_seats' => 'boolean',
        'climate_control' => 'boolean',
        'rear_parking_sensors' => 'boolean',
        'leather_seats' => 'boolean',
    ];

    public static function defaults(): array
    {
        return collect(self::LABELS)
            ->keys()
            ->mapWithKeys(fn (string $key) => [$key => false])
            ->all();
    }

    public function enabledLabels(): array
    {
        return collect(self::LABELS)
            ->filter(fn (string $label, string $key) => (bool) $this->{$key})
            ->values()
            ->all();
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}
