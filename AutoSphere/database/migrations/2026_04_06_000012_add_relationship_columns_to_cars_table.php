<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table): void {
            $table->foreignId('car_model_id')->nullable()->after('id')->constrained('car_models')->nullOnDelete();
            $table->foreignId('car_type_id')->nullable()->after('car_model_id')->constrained('car_types')->nullOnDelete();
            $table->foreignId('fuel_type_id')->nullable()->after('car_type_id')->constrained('fuel_types')->nullOnDelete();
            $table->foreignId('city_id')->nullable()->after('fuel_type_id')->constrained('cities')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('city_id');
            $table->dropConstrainedForeignId('fuel_type_id');
            $table->dropConstrainedForeignId('car_type_id');
            $table->dropConstrainedForeignId('car_model_id');
        });
    }
};
