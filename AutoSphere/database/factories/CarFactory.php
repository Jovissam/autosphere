<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\CarFeature;
use App\Models\CarModel;
use App\Models\CarType;
use App\Models\City;
use App\Models\FuelType;
use App\Models\Maker;
use App\Models\State;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Car>
 */
class CarFactory extends Factory
{
    protected $model = Car::class;

    public function definition(): array
    {
        $inventory = collect([
            [
                'maker' => 'Toyota',
                'model' => 'Camry',
                'title' => 'Toyota Camry XSE',
                'fuel_type' => 'Gasoline',
                'car_type' => 'Sedan',
                'transmission' => 'Automatic',
                'state' => 'California',
                'city' => 'Los Angeles',
                'price_range' => [26500, 39500],
                'mileage_range' => [8000, 68000],
            ],
            [
                'maker' => 'Mercedes-Benz',
                'model' => 'GLC 300',
                'title' => 'Mercedes-Benz GLC 300',
                'fuel_type' => 'Gasoline',
                'car_type' => 'SUV',
                'transmission' => 'Automatic',
                'state' => 'Florida',
                'city' => 'Miami',
                'price_range' => [44500, 72500],
                'mileage_range' => [5000, 54000],
            ],
            [
                'maker' => 'BMW',
                'model' => 'X5',
                'title' => 'BMW X5 xDrive',
                'fuel_type' => 'Hybrid',
                'car_type' => 'SUV',
                'transmission' => 'Automatic',
                'state' => 'Texas',
                'city' => 'Dallas',
                'price_range' => [56000, 88500],
                'mileage_range' => [3000, 48000],
            ],
            [
                'maker' => 'Ford',
                'model' => 'Ranger',
                'title' => 'Ford Ranger Wildtrak',
                'fuel_type' => 'Diesel',
                'car_type' => 'Truck',
                'transmission' => 'Automatic',
                'state' => 'Georgia',
                'city' => 'Atlanta',
                'price_range' => [33500, 58500],
                'mileage_range' => [12000, 95000],
            ],
            [
                'maker' => 'Volkswagen',
                'model' => 'Tiguan',
                'title' => 'Volkswagen Tiguan Elegance',
                'fuel_type' => 'Gasoline',
                'car_type' => 'SUV',
                'transmission' => 'Automatic',
                'state' => 'Illinois',
                'city' => 'Chicago',
                'price_range' => [28500, 43500],
                'mileage_range' => [9000, 72000],
            ],
            [
                'maker' => 'Lexus',
                'model' => 'RX 350',
                'title' => 'Lexus RX 350 Premium',
                'fuel_type' => 'Gasoline',
                'car_type' => 'SUV',
                'transmission' => 'Automatic',
                'state' => 'New York',
                'city' => 'Brooklyn',
                'price_range' => [48500, 74500],
                'mileage_range' => [4000, 61000],
            ],
        ])->random();

        $maker = Maker::query()->firstOrCreate(['name' => $inventory['maker']]);
        $carModel = CarModel::query()->firstOrCreate([
            'maker_id' => $maker->id,
            'name' => $inventory['model'],
        ]);
        $carType = CarType::query()->firstOrCreate(['name' => $inventory['car_type']]);
        $fuelType = FuelType::query()->firstOrCreate(['name' => $inventory['fuel_type']]);
        $state = State::query()->firstOrCreate(['name' => $inventory['state']]);
        $city = City::query()->firstOrCreate([
            'state_id' => $state->id,
            'name' => $inventory['city'],
        ]);

        $year = $this->faker->numberBetween(2018, (int) date('Y') + 1);

        return [
            'car_model_id' => $carModel->id,
            'car_type_id' => $carType->id,
            'fuel_type_id' => $fuelType->id,
            'city_id' => $city->id,
            'title' => $inventory['title'].' '.$year,
            'year' => $year,
            'price' => $this->faker->numberBetween(...$inventory['price_range']),
            'mileage' => $this->faker->numberBetween(...$inventory['mileage_range']),
            'transmission' => $inventory['transmission'],
            'description' => $this->faker->paragraphs(3, true),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Car $car): void {
            $imagePath = match ($car->carType?->name) {
                'Truck' => 'cars/placeholder-truck.svg',
                'SUV' => 'cars/placeholder-suv.svg',
                default => 'cars/placeholder-sedan.svg',
            };

            $car->images()->create([
                'path' => $imagePath,
                'is_primary' => true,
                'sort_order' => 0,
            ]);

            $featureKeys = collect(array_keys(CarFeature::LABELS))
                ->shuffle()
                ->take(rand(3, 6));

            $car->carFeature()->create(
                collect(CarFeature::defaults())
                    ->merge($featureKeys->mapWithKeys(fn (string $key) => [$key => true]))
                    ->all()
            );
        });
    }
}
