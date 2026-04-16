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
            // Customer Fields (All Users)
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('profile_photo')->nullable();
            $table->enum('role', ['customer', 'provider', 'admin'])->default('customer');

            // Provider Fields
            $table->string('professional_title')->nullable();
            $table->text('bio')->nullable();
            $table->integer('experience_years')->nullable();
            $table->string('qualification')->nullable();
            $table->time('working_hours_start')->nullable();
            $table->time('working_hours_end')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->text('service_areas')->nullable();
            $table->text('certifications')->nullable();
            
            // Social Links
            $table->string('fb_link')->nullable();
            $table->string('ig_link')->nullable();
            $table->string('li_link')->nullable();
            $table->string('tw_link')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'address', 'profile_photo', 'role',
                'professional_title', 'bio', 'experience_years', 'qualification',
                'working_hours_start', 'working_hours_end', 'city', 'state',
                'service_areas', 'certifications',
                'fb_link', 'ig_link', 'li_link', 'tw_link'
            ]);
        });
    }
};
