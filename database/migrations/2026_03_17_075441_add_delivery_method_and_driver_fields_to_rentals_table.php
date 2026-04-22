<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('rentals', 'delivery_method')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->string('delivery_method')->nullable()->after('price_per_day');
            });
        }

        if (!Schema::hasColumn('rentals', 'driver_option')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->string('driver_option')->default('without_driver')->after('delivery_method');
            });
        }

        if (!Schema::hasColumn('rentals', 'driver_fee')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->decimal('driver_fee', 10, 2)->default(0)->after('driver_option');
            });
        }

        if (!Schema::hasColumn('rentals', 'downpayment')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->decimal('downpayment', 10, 2)->default(0)->after('driver_fee');
            });
        }

        if (!Schema::hasColumn('rentals', 'remaining_balance')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->decimal('remaining_balance', 10, 2)->default(0)->after('total_amount');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('rentals', 'remaining_balance')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->dropColumn('remaining_balance');
            });
        }

        if (Schema::hasColumn('rentals', 'downpayment')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->dropColumn('downpayment');
            });
        }

        if (Schema::hasColumn('rentals', 'driver_fee')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->dropColumn('driver_fee');
            });
        }

        if (Schema::hasColumn('rentals', 'driver_option')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->dropColumn('driver_option');
            });
        }

        if (Schema::hasColumn('rentals', 'delivery_method')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->dropColumn('delivery_method');
            });
        }
    }
};