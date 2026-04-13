<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table): void {
            $table->dropColumn(['brand', 'model', 'fuel_type', 'location', 'image']);
        });
    }

    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table): void {
            $table->string('brand')->nullable()->after('title');
            $table->string('model')->nullable()->after('brand');
            $table->string('fuel_type')->nullable()->after('mileage');
            $table->string('location')->nullable()->after('transmission');
            $table->string('image')->nullable()->after('description');
        });
    }
};
