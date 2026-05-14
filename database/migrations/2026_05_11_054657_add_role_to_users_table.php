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
        Schema::table('users', function (Blueprint $table) {
              $table->enum('role', ['admin', 'researcher', 'farmer'])->default('farmer')->after('email_verified_at');
              $table->text('bio')->nullable()->after('role');
              $table->string('phone')->nullable()->after('bio');
              $table->string('location')->nullable()->after('phone');
              $table->boolean('is_active')->default(true)->after('location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
              $table->dropColumn(['role', 'bio', 'phone', 'location', 'is_active']);
        });
    }
};
