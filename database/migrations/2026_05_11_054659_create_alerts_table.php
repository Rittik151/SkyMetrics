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
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
                $table->foreignId('sensor_id')->constrained('sensors')->onDelete('cascade');
                $table->string('type');
                $table->text('message');
                $table->text('description')->nullable();
                $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('medium');
                $table->enum('status', ['pending', 'acknowledged', 'resolved'])->default('pending');
                $table->decimal('threshold_value', 7, 2)->nullable();
                $table->decimal('actual_value', 7, 2)->nullable();
                $table->timestamp('acknowledged_at')->nullable();
                $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
                $table->index('sensor_id');
                $table->index('status');
                $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
