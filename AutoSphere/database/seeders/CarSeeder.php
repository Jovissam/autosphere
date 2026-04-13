<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarFeature;
use App\Models\CarModel;
use App\Models\CarType;
use App\Models\City;
use App\Models\FuelType;
use App\Models\Maker;
use App\Models\State;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        Car::query()->delete();
        City::query()->delete();
        State::query()->delete();
        CarModel::query()->delete();
        Maker::query()->delete();
        FuelType::query()->delete();
        CarType::query()->delete();

        $this->call(ReferenceDataSeeder::class);

        collect($this->inventory())
            ->each(function (array $data): void {
                $carModel = CarModel::query()
                    ->whereHas('maker', fn ($query) => $query->where('name', $data['maker']))
                    ->where('name', $data['model'])
                    ->firstOrFail();

                $carType = CarType::query()->where('name', $data['car_type'])->firstOrFail();
                $fuelType = FuelType::query()->where('name', $data['fuel_type'])->firstOrFail();
                $city = City::query()
                    ->whereHas('state', fn ($query) => $query->where('name', $data['state']))
                    ->where('name', $data['city'])
                    ->firstOrFail();

                $car = Car::query()->create([
                    'car_model_id' => $carModel->id,
                    'car_type_id' => $carType->id,
                    'fuel_type_id' => $fuelType->id,
                    'city_id' => $city->id,
                    'title' => $data['title'],
                    'year' => $data['year'],
                    'price' => $data['price'],
                    'mileage' => $data['mileage'],
                    'transmission' => $data['transmission'],
                    'description' => $data['description'],
                    'availability_status' => 'available',
                ]);

                $car->images()->create([
                    'path' => $data['image'],
                    'is_primary' => true,
                    'sort_order' => 0,
                ]);

                $car->carFeature()->create(
                    collect(CarFeature::defaults())
                        ->merge(collect($data['features'])->mapWithKeys(fn (string $feature) => [$feature => true]))
                        ->all()
                );
            });
    }

    protected function inventory(): array
    {
        return [
            ['title' => 'Toyota Corolla LE 2016', 'maker' => 'Toyota', 'model' => 'Corolla', 'car_type' => 'Sedan', 'year' => 2016, 'price' => 14900, 'mileage' => 84200, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'California', 'city' => 'Los Angeles', 'description' => 'A dependable daily driver with strong resale value, excellent fuel economy, and the kind of low-cost ownership buyers consistently look for.', 'image' => 'cars/placeholder-sedan.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'bluetooth_connectivity', 'rear_parking_sensors']],
            ['title' => 'Toyota Camry SE 2014', 'maker' => 'Toyota', 'model' => 'Camry', 'car_type' => 'Sedan', 'year' => 2014, 'price' => 16800, 'mileage' => 91800, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Texas', 'city' => 'Dallas', 'description' => 'A roomy midsize sedan with a smooth ride, strong reliability history, and broad buyer appeal for commuting and family use.', 'image' => 'cars/placeholder-sedan.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'bluetooth_connectivity']],
            ['title' => 'Toyota RAV4 LE 2015', 'maker' => 'Toyota', 'model' => 'RAV4', 'car_type' => 'SUV', 'year' => 2015, 'price' => 18900, 'mileage' => 97200, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Florida', 'city' => 'Miami', 'description' => 'One of the most searched compact SUVs thanks to its reliability, cargo space, and easy everyday practicality.', 'image' => 'cars/placeholder-suv.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'rear_parking_sensors', 'climate_control']],
            ['title' => 'Toyota Prius Two 2015', 'maker' => 'Toyota', 'model' => 'Prius', 'car_type' => 'Hatchback', 'year' => 2015, 'price' => 13900, 'mileage' => 104500, 'fuel_type' => 'Hybrid', 'transmission' => 'Automatic', 'state' => 'Illinois', 'city' => 'Chicago', 'description' => 'A fuel-saving hybrid hatchback that stays popular with budget-conscious buyers who want proven efficiency and low running costs.', 'image' => 'cars/placeholder-sedan.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'bluetooth_connectivity', 'gps_navigation']],
            ['title' => 'Toyota Highlander XLE 2021', 'maker' => 'Toyota', 'model' => 'Highlander', 'car_type' => 'SUV', 'year' => 2021, 'price' => 32900, 'mileage' => 38200, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Georgia', 'city' => 'Atlanta', 'description' => 'A family-friendly three-row SUV with high buyer demand, modern safety features, and the space people want for longer trips.', 'image' => 'cars/placeholder-suv.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'heated_seats', 'climate_control', 'rear_parking_sensors']],
            ['title' => 'Ford Escape SE 2016', 'maker' => 'Ford', 'model' => 'Escape', 'car_type' => 'SUV', 'year' => 2016, 'price' => 12900, 'mileage' => 86700, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Florida', 'city' => 'Orlando', 'description' => 'A compact SUV that balances affordability with utility, making it an easy pick for first-time SUV buyers.', 'image' => 'cars/placeholder-suv.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'bluetooth_connectivity', 'rear_parking_sensors']],
            ['title' => 'Ford Fusion SE 2017', 'maker' => 'Ford', 'model' => 'Fusion', 'car_type' => 'Sedan', 'year' => 2017, 'price' => 11900, 'mileage' => 89300, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Texas', 'city' => 'Houston', 'description' => 'A sharp-looking midsize sedan with broad appeal for buyers who want comfort, value, and strong road presence at a reasonable price.', 'image' => 'cars/placeholder-sedan.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'bluetooth_connectivity', 'remote_start']],
            ['title' => 'Ford Explorer XLT 2014', 'maker' => 'Ford', 'model' => 'Explorer', 'car_type' => 'SUV', 'year' => 2014, 'price' => 17900, 'mileage' => 101300, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'California', 'city' => 'San Diego', 'description' => 'A spacious SUV that remains attractive to large families and buyers who need room without stepping into luxury pricing.', 'image' => 'cars/placeholder-suv.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'rear_parking_sensors']],
            ['title' => 'Ford F-150 XLT 2020', 'maker' => 'Ford', 'model' => 'F-150', 'car_type' => 'Truck', 'year' => 2020, 'price' => 34900, 'mileage' => 46200, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Texas', 'city' => 'Dallas', 'description' => 'America’s perennial favorite pickup, offering the capability and everyday usability that keep demand consistently high.', 'image' => 'cars/placeholder-truck.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'remote_start', 'rear_parking_sensors']],
            ['title' => 'Volkswagen Jetta SE 2017', 'maker' => 'Volkswagen', 'model' => 'Jetta', 'car_type' => 'Sedan', 'year' => 2017, 'price' => 10900, 'mileage' => 88300, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'New York', 'city' => 'Brooklyn', 'description' => 'A compact sedan with a more European driving feel, popular with buyers looking for value beyond the usual mainstream picks.', 'image' => 'cars/placeholder-sedan.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'bluetooth_connectivity', 'heated_seats']],
            ['title' => 'Volkswagen Passat R-Line 2018', 'maker' => 'Volkswagen', 'model' => 'Passat', 'car_type' => 'Sedan', 'year' => 2018, 'price' => 14900, 'mileage' => 73400, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Florida', 'city' => 'Miami', 'description' => 'A roomy midsize sedan with a clean design and comfortable cabin, ideal for buyers comparing Camry and Accord alternatives.', 'image' => 'cars/placeholder-sedan.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'bluetooth_connectivity']],
            ['title' => 'Volkswagen Tiguan S 2016', 'maker' => 'Volkswagen', 'model' => 'Tiguan', 'car_type' => 'SUV', 'year' => 2016, 'price' => 15900, 'mileage' => 79200, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Georgia', 'city' => 'Atlanta', 'description' => 'A compact SUV with crossover practicality and styling that still attracts urban and family shoppers.', 'image' => 'cars/placeholder-suv.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'bluetooth_connectivity', 'rear_parking_sensors']],
            ['title' => 'Volkswagen Golf TSI 2017', 'maker' => 'Volkswagen', 'model' => 'Golf', 'car_type' => 'Hatchback', 'year' => 2017, 'price' => 12900, 'mileage' => 82400, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'California', 'city' => 'Los Angeles', 'description' => 'A practical hatchback with versatile space and a loyal following among buyers who want something compact but useful.', 'image' => 'cars/placeholder-sedan.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'bluetooth_connectivity']],
            ['title' => 'Volkswagen Atlas SEL 2021', 'maker' => 'Volkswagen', 'model' => 'Atlas', 'car_type' => 'SUV', 'year' => 2021, 'price' => 28900, 'mileage' => 40100, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Texas', 'city' => 'Houston', 'description' => 'A large three-row SUV with standout interior room, making it especially appealing for family-focused buyers.', 'image' => 'cars/placeholder-suv.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'gps_navigation', 'climate_control', 'rear_parking_sensors']],
            ['title' => 'Lexus ES 350 2011', 'maker' => 'Lexus', 'model' => 'ES 350', 'car_type' => 'Sedan', 'year' => 2011, 'price' => 15900, 'mileage' => 92800, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Florida', 'city' => 'Orlando', 'description' => 'A comfort-first luxury sedan that still commands strong interest from used-car shoppers who want refinement at a lower budget.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'bluetooth_connectivity', 'heated_seats', 'leather_seats']],
            ['title' => 'Lexus RX 350 2010', 'maker' => 'Lexus', 'model' => 'RX 350', 'car_type' => 'SUV', 'year' => 2010, 'price' => 17900, 'mileage' => 101700, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Illinois', 'city' => 'Chicago', 'description' => 'A long-time favorite in the used luxury SUV market thanks to reliability, comfort, and broad family appeal.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'heated_seats', 'rear_parking_sensors', 'leather_seats']],
            ['title' => 'Lexus NX 300 2020', 'maker' => 'Lexus', 'model' => 'NX 300', 'car_type' => 'SUV', 'year' => 2020, 'price' => 31900, 'mileage' => 37800, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'California', 'city' => 'San Diego', 'description' => 'A highly desirable luxury crossover with strong styling, brand trust, and excellent day-to-day usability.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'gps_navigation', 'climate_control', 'rear_parking_sensors', 'leather_seats']],
            ['title' => 'Lexus RX 350 Premium 2022', 'maker' => 'Lexus', 'model' => 'RX 350', 'car_type' => 'SUV', 'year' => 2022, 'price' => 46900, 'mileage' => 21200, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Texas', 'city' => 'Dallas', 'description' => 'A premium family SUV with excellent market demand, upscale comfort, and the low-risk appeal Lexus buyers expect.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'heated_seats', 'climate_control', 'rear_parking_sensors', 'leather_seats']],
            ['title' => 'BMW 328i Sport Line 2015', 'maker' => 'BMW', 'model' => '328i', 'car_type' => 'Sedan', 'year' => 2015, 'price' => 16900, 'mileage' => 81200, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Georgia', 'city' => 'Atlanta', 'description' => 'A sporty entry-luxury sedan that stays attractive to buyers who want a premium badge and fun driving feel on a realistic budget.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'bluetooth_connectivity', 'climate_control', 'rear_parking_sensors']],
            ['title' => 'BMW X3 xDrive28i 2014', 'maker' => 'BMW', 'model' => 'X3', 'car_type' => 'SUV', 'year' => 2014, 'price' => 18900, 'mileage' => 88400, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Florida', 'city' => 'Miami', 'description' => 'A luxury compact SUV that remains a sought-after option for buyers stepping up from mainstream crossovers.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'heated_seats', 'rear_parking_sensors']],
            ['title' => 'BMW 528i Executive 2014', 'maker' => 'BMW', 'model' => '528i', 'car_type' => 'Sedan', 'year' => 2014, 'price' => 14900, 'mileage' => 96200, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Illinois', 'city' => 'Chicago', 'description' => 'A larger premium sedan that gives buyers executive-car comfort and presence without crossing into high monthly-payment territory.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'bluetooth_connectivity', 'gps_navigation', 'leather_seats']],
            ['title' => 'BMW X5 xDrive40i 2021', 'maker' => 'BMW', 'model' => 'X5', 'car_type' => 'SUV', 'year' => 2021, 'price' => 46900, 'mileage' => 33100, 'fuel_type' => 'Hybrid', 'transmission' => 'Automatic', 'state' => 'California', 'city' => 'Los Angeles', 'description' => 'A premium SUV with strong buyer pull, upscale features, and the kind of curb appeal that keeps luxury inventory moving.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'gps_navigation', 'heated_seats', 'climate_control', 'rear_parking_sensors', 'leather_seats']],
            ['title' => 'Mercedes-Benz C 300 2015', 'maker' => 'Mercedes-Benz', 'model' => 'C 300', 'car_type' => 'Sedan', 'year' => 2015, 'price' => 18900, 'mileage' => 76900, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Florida', 'city' => 'Orlando', 'description' => 'A luxury sedan that continues to attract buyers looking for status, style, and a comfortable everyday ride under twenty thousand.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'bluetooth_connectivity', 'heated_seats', 'leather_seats']],
            ['title' => 'Mercedes-Benz CLA 250 2017', 'maker' => 'Mercedes-Benz', 'model' => 'CLA 250', 'car_type' => 'Sedan', 'year' => 2017, 'price' => 19900, 'mileage' => 68200, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Texas', 'city' => 'Houston', 'description' => 'A style-led compact luxury sedan that stays relevant with younger buyers who want premium branding at a lower entry point.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'bluetooth_connectivity', 'climate_control', 'rear_parking_sensors', 'leather_seats']],
            ['title' => 'Mercedes-Benz E 350 2013', 'maker' => 'Mercedes-Benz', 'model' => 'E 350', 'car_type' => 'Sedan', 'year' => 2013, 'price' => 15900, 'mileage' => 94100, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'Illinois', 'city' => 'Chicago', 'description' => 'A classic comfort-focused Mercedes that remains attractive to buyers who prioritize ride quality and premium cabin feel.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'heated_seats', 'leather_seats']],
            ['title' => 'Mercedes-Benz C 300 4MATIC 2016', 'maker' => 'Mercedes-Benz', 'model' => 'C 300', 'car_type' => 'Sedan', 'year' => 2016, 'price' => 19800, 'mileage' => 72800, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'New York', 'city' => 'New York City', 'description' => 'A desirable all-wheel-drive luxury sedan for buyers who want a premium badge without stepping into brand-new pricing.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'bluetooth_connectivity', 'climate_control', 'rear_parking_sensors', 'leather_seats']],
            ['title' => 'Mercedes-Benz GLC 300 2022', 'maker' => 'Mercedes-Benz', 'model' => 'GLC 300', 'car_type' => 'SUV', 'year' => 2022, 'price' => 42900, 'mileage' => 24400, 'fuel_type' => 'Gasoline', 'transmission' => 'Automatic', 'state' => 'California', 'city' => 'San Diego', 'description' => 'A premium compact SUV with strong national demand, upscale comfort, and the kind of modern feel buyers expect at this price point.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'gps_navigation', 'heated_seats', 'climate_control', 'rear_parking_sensors', 'leather_seats']],
            ['title' => 'Tesla Model 3 Long Range 2021', 'maker' => 'Tesla', 'model' => 'Model 3', 'car_type' => 'Electric', 'year' => 2021, 'price' => 28900, 'mileage' => 41300, 'fuel_type' => 'Electric', 'transmission' => 'Automatic', 'state' => 'California', 'city' => 'Los Angeles', 'description' => 'A high-interest EV with a strong technology story, clean design, and broad demand among buyers moving into electric ownership.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'gps_navigation', 'climate_control', 'heated_seats']],
            ['title' => 'Tesla Model Y Long Range 2022', 'maker' => 'Tesla', 'model' => 'Model Y', 'car_type' => 'Electric', 'year' => 2022, 'price' => 37900, 'mileage' => 29100, 'fuel_type' => 'Electric', 'transmission' => 'Automatic', 'state' => 'Texas', 'city' => 'Dallas', 'description' => 'A highly searched electric crossover with daily practicality, current-market relevance, and the strong consumer pull Tesla still commands.', 'image' => 'cars/placeholder-suv.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'gps_navigation', 'climate_control', 'heated_seats', 'rear_parking_sensors']],
            ['title' => 'Tesla Model S Dual Motor 2019', 'maker' => 'Tesla', 'model' => 'Model S', 'car_type' => 'Electric', 'year' => 2019, 'price' => 44900, 'mileage' => 52300, 'fuel_type' => 'Electric', 'transmission' => 'Automatic', 'state' => 'Florida', 'city' => 'Miami', 'description' => 'A premium EV flagship that draws attention from buyers who want technology, speed, and status in one package.', 'image' => 'cars/placeholder-luxury.svg', 'features' => ['abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control', 'gps_navigation', 'heated_seats', 'climate_control', 'leather_seats']],
        ];
    }
}
