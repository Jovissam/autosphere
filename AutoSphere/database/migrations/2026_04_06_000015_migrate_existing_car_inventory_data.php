<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('cars')
            ->orderBy('id')
            ->get()
            ->each(function (object $car) use ($now): void {
                $makerId = $this->firstOrCreate('makers', ['name' => $car->brand], $now);
                $carModelId = $this->firstOrCreate('car_models', [
                    'maker_id' => $makerId,
                    'name' => $car->model,
                ], $now);
                $carTypeId = $this->firstOrCreate('car_types', ['name' => $this->inferCarType($car)], $now);
                $fuelTypeId = $this->firstOrCreate('fuel_types', ['name' => $car->fuel_type], $now);

                [$stateName, $cityName] = $this->normalizeLocation($car->location);
                $stateId = $this->firstOrCreate('states', ['name' => $stateName], $now);
                $cityId = $this->firstOrCreate('cities', [
                    'state_id' => $stateId,
                    'name' => $cityName,
                ], $now);

                DB::table('cars')
                    ->where('id', $car->id)
                    ->update([
                        'car_model_id' => $carModelId,
                        'car_type_id' => $carTypeId,
                        'fuel_type_id' => $fuelTypeId,
                        'city_id' => $cityId,
                    ]);

                DB::table('car_images')->insert([
                    'car_id' => $car->id,
                    'path' => $car->image,
                    'is_primary' => true,
                    'sort_order' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            });
    }

    public function down(): void
    {
        DB::table('cars')
            ->leftJoin('car_models', 'cars.car_model_id', '=', 'car_models.id')
            ->leftJoin('makers', 'car_models.maker_id', '=', 'makers.id')
            ->leftJoin('fuel_types', 'cars.fuel_type_id', '=', 'fuel_types.id')
            ->leftJoin('cities', 'cars.city_id', '=', 'cities.id')
            ->leftJoin('states', 'cities.state_id', '=', 'states.id')
            ->select([
                'cars.id',
                'makers.name as maker_name',
                'car_models.name as car_model_name',
                'fuel_types.name as fuel_type_name',
                'cities.name as city_name',
                'states.name as state_name',
            ])
            ->orderBy('cars.id')
            ->get()
            ->each(function (object $car): void {
                $imagePath = DB::table('car_images')
                    ->where('car_id', $car->id)
                    ->orderByDesc('is_primary')
                    ->orderBy('sort_order')
                    ->value('path');

                DB::table('cars')
                    ->where('id', $car->id)
                    ->update([
                        'brand' => $car->maker_name,
                        'model' => $car->car_model_name,
                        'fuel_type' => $car->fuel_type_name,
                        'location' => collect([$car->city_name, $car->state_name])->filter()->implode(', '),
                        'image' => $imagePath,
                    ]);
            });
    }

    private function firstOrCreate(string $table, array $attributes, $now): int
    {
        $id = DB::table($table)
            ->where($attributes)
            ->value('id');

        if ($id) {
            return $id;
        }

        return DB::table($table)->insertGetId([
            ...$attributes,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    private function normalizeLocation(string $location): array
    {
        $location = trim($location);

        return match (strtolower($location)) {
            'los angeles' => ['California', 'Los Angeles'],
            'san diego' => ['California', 'San Diego'],
            'dallas' => ['Texas', 'Dallas'],
            'houston' => ['Texas', 'Houston'],
            'miami' => ['Florida', 'Miami'],
            'orlando' => ['Florida', 'Orlando'],
            'atlanta' => ['Georgia', 'Atlanta'],
            'chicago' => ['Illinois', 'Chicago'],
            'brooklyn' => ['New York', 'Brooklyn'],
            'new york city', 'new york' => ['New York', 'New York City'],
            default => ['Other', $location !== '' ? $location : 'Unspecified'],
        };
    }

    private function inferCarType(object $car): string
    {
        $haystack = strtolower(trim($car->title.' '.$car->model.' '.$car->image));

        return match (true) {
            str_contains($haystack, 'ranger'), str_contains($haystack, 'truck') => 'Truck',
            str_contains($haystack, 'glc'),
            str_contains($haystack, 'x5'),
            str_contains($haystack, 'rx'),
            str_contains($haystack, 'tiguan'),
            str_contains($haystack, 'suv'),
            str_contains($haystack, 'crossover') => 'SUV',
            default => 'Sedan',
        };
    }
};
