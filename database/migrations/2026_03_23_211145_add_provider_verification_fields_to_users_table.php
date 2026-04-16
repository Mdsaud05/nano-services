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
            $table->boolean('is_verified')->default(false)->after('role');
            $table->string('company_name')->nullable()->after('is_verified');
            $table->decimal('hourly_rate', 10, 2)->nullable()->after('company_name');
            $table->boolean('is_available')->default(true)->after('hourly_rate');
            $table->integer('completed_jobs')->default(0)->after('is_available');
            $table->decimal('rating', 3, 2)->nullable()->after('completed_jobs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_verified',
                'company_name',
                'hourly_rate',
                'is_available',
                'completed_jobs',
                'rating',
            ]);
        });
    }
};
