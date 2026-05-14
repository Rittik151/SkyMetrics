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
        Schema::create('sensors', function (Blueprint $table) {
            $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('name');
                $table->string('device_id')->unique();
                $table->string('location');
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();
                $table->enum('sensor_type', ['temperature', 'humidity', 'soil_moisture', 'air_quality', 'wind_speed', 'rainfall', 'pressure', 'multi-sensor'])->default('multi-sensor');
                $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active');
                $table->string('api_token')->unique()->nullable();
                $table->text('description')->nullable();
                $table->timestamp('last_data_received')->nullable();
            $table->timestamps();
                $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensors');
    }
};
