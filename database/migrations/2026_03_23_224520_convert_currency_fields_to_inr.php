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
        // Update Users table
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'hourly_rate')) {
                    $table->decimal('hourly_rate', 12, 2)->nullable()->change();
                }
            });
        }

        // Update Service Requests table
        if (Schema::hasTable('service_requests')) {
            Schema::table('service_requests', function (Blueprint $table) {
                if (Schema::hasColumn('service_requests', 'budget_min')) {
                    $table->decimal('budget_min', 12, 2)->nullable()->change();
                }
                if (Schema::hasColumn('service_requests', 'budget_max')) {
                    $table->decimal('budget_max', 12, 2)->nullable()->change();
                }
            });
        }

        // Update Bookings table
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (Schema::hasColumn('bookings', 'total_amount')) {
                    $table->decimal('total_amount', 12, 2)->nullable()->change();
                }
            });
        }

        // Check and update Proposals table (if exists)
        if (Schema::hasTable('proposals')) {
            Schema::table('proposals', function (Blueprint $table) {
                if (Schema::hasColumn('proposals', 'proposed_price')) {
                    $table->decimal('proposed_price', 12, 2)->nullable()->change();
                }
            });
        }

        // Check and update Services table (if exists)
        if (Schema::hasTable('services')) {
            Schema::table('services', function (Blueprint $table) {
                if (Schema::hasColumn('services', 'price')) {
                    $table->decimal('price', 12, 2)->nullable()->change();
                }
            });
        }

        // Ensure Payments table has currency column (it should, but as per request)
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (!Schema::hasColumn('payments', 'currency')) {
                    $table->string('currency')->default('INR')->after('amount');
                }
                $table->decimal('amount', 12, 2)->change();
                if (Schema::hasColumn('payments', 'refund_amount')) {
                    $table->decimal('refund_amount', 12, 2)->nullable()->change();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverting to 10,2 for previous standard
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'hourly_rate')) {
                    $table->decimal('hourly_rate', 10, 2)->change();
                }
            });
        }

        if (Schema::hasTable('service_requests')) {
            Schema::table('service_requests', function (Blueprint $table) {
                if (Schema::hasColumn('service_requests', 'budget_min')) {
                    $table->decimal('budget_min', 10, 2)->change();
                }
                if (Schema::hasColumn('service_requests', 'budget_max')) {
                    $table->decimal('budget_max', 10, 2)->change();
                }
            });
        }

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (Schema::hasColumn('bookings', 'total_amount')) {
                    $table->decimal('total_amount', 10, 2)->change();
                }
            });
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                // Not dropping currency as it might be used by other features now
                $table->decimal('amount', 10, 2)->change();
                if (Schema::hasColumn('payments', 'refund_amount')) {
                    $table->decimal('refund_amount', 10, 2)->change();
                }
            });
        }
    }
};
