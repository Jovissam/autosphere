<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
echo 'cars=' . App\Models\Car::count() . PHP_EOL;
echo 'affordable=' . App\Models\Car::query()->whereBetween('price', [6000, 20000])->count() . PHP_EOL;
echo 'brands=' . App\Models\Maker::query()->orderBy('name')->pluck('name')->implode(', ') . PHP_EOL;
