<?php

namespace Database\Seeders;

use App\Models\CarModel;
use App\Models\CarType;
use App\Models\City;
use App\Models\FuelType;
use App\Models\Maker;
use App\Models\State;
use Illuminate\Database\Seeder;

class ReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Sedan', 'SUV', 'Truck', 'Hatchback', 'Electric'] as $type) {
            CarType::query()->firstOrCreate(['name' => $type]);
        }

        foreach (['Gasoline', 'Diesel', 'Hybrid', 'Electric'] as $type) {
            FuelType::query()->firstOrCreate(['name' => $type]);
        }

        foreach ([
            'California' => ['Los Angeles', 'San Diego'],
            'Texas' => ['Dallas', 'Houston'],
            'Florida' => ['Miami', 'Orlando'],
            'Georgia' => ['Atlanta'],
            'Illinois' => ['Chicago'],
            'New York' => ['Brooklyn', 'New York City'],
        ] as $stateName => $cities) {
            $state = State::query()->firstOrCreate(['name' => $stateName]);

            foreach ($cities as $cityName) {
                City::query()->firstOrCreate([
                    'state_id' => $state->id,
                    'name' => $cityName,
                ]);
            }
        }

        foreach ([
            'Toyota' => ['Corolla', 'Camry', 'RAV4', 'Prius', 'Highlander'],
            'Ford' => ['Escape', 'Fusion', 'Explorer', 'Focus', 'F-150'],
            'Volkswagen' => ['Jetta', 'Passat', 'Tiguan', 'Golf', 'Atlas'],
            'Lexus' => ['ES 350', 'RX 350', 'NX 300'],
            'BMW' => ['328i', 'X3', '528i', 'X5'],
            'Mercedes-Benz' => ['C 300', 'CLA 250', 'E 350', 'GLC 300'],
            'Tesla' => ['Model 3', 'Model Y', 'Model S'],
        ] as $makerName => $models) {
            $maker = Maker::query()->firstOrCreate(['name' => $makerName]);

            foreach ($models as $modelName) {
                CarModel::query()->firstOrCreate([
                    'maker_id' => $maker->id,
                    'name' => $modelName,
                ]);
            }
        }
    }
}
