<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $carIds = DB::table('car_images')
            ->select('car_id')
            ->distinct()
            ->pluck('car_id');

        foreach ($carIds as $carId) {
            $images = DB::table('car_images')
                ->where('car_id', $carId)
                ->orderByDesc('is_primary')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($images->isEmpty()) {
                continue;
            }

            DB::table('car_images')
                ->where('car_id', $carId)
                ->update(['is_primary' => false]);

            DB::table('car_images')
                ->where('id', $images->first()->id)
                ->update(['is_primary' => true]);
        }

        Schema::table('car_images', function (Blueprint $table): void {
            $table->index(['car_id', 'is_primary'], 'car_images_car_primary_index');
            $table->index(['car_id', 'sort_order'], 'car_images_car_sort_index');
        });
    }

    public function down(): void
    {
        Schema::table('car_images', function (Blueprint $table): void {
            $table->dropIndex('car_images_car_primary_index');
            $table->dropIndex('car_images_car_sort_index');
        });
    }
};
