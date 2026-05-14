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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('sensor_id')->nullable()->constrained('sensors')->onDelete('set null');
                $table->enum('report_type', ['daily', 'weekly', 'monthly', 'yearly', 'custom'])->default('daily');
                $table->string('title');
                $table->text('description')->nullable();
                $table->json('data')->nullable();
                $table->string('file_path')->nullable();
                $table->enum('format', ['pdf', 'csv', 'excel'])->default('pdf');
                $table->dateTime('period_start');
                $table->dateTime('period_end');
            $table->timestamps();
                $table->index('user_id');
                $table->index('sensor_id');
                $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
