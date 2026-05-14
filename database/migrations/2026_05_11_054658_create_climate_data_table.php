<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('climate_data', function (Blueprint $table) {
            $table->id();
                $table->foreignId('sensor_id')->constrained('sensors')->onDelete('cascade');
                $table->decimal('temperature', 5, 2)->nullable();
                $table->decimal('humidity', 5, 2)->nullable();
                $table->decimal('rainfall', 7, 2)->nullable();
                $table->decimal('air_quality', 5, 2)->nullable();
                $table->decimal('wind_speed', 5, 2)->nullable();
                $table->decimal('soil_moisture', 5, 2)->nullable();
                $table->decimal('pressure', 7, 2)->nullable();
                $table->text('notes')->nullable();
            $table->timestamps();
                $table->index('sensor_id');
                $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('climate_data');
    }
};
