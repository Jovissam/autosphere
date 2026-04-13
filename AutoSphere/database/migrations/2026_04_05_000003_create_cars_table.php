<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('brand');
            $table->string('model');
            $table->year('year');
            $table->decimal('price', 15, 2);
            $table->unsignedBigInteger('mileage');
            $table->string('fuel_type');
            $table->string('transmission');
            $table->string('location');
            $table->longText('description');
            $table->string('image');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
