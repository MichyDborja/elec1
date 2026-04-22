<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            if (!Schema::hasColumn('rentals', 'delivery_method')) {
                $table->string('delivery_method')->nullable()->after('price_per_day');
            }

            if (!Schema::hasColumn('rentals', 'driver_option')) {
                $table->string('driver_option')->default('without_driver')->after('delivery_method');
            }

            if (!Schema::hasColumn('rentals', 'driver_fee')) {
                $table->decimal('driver_fee', 10, 2)->default(0)->after('driver_option');
            }

            if (!Schema::hasColumn('rentals', 'downpayment')) {
                $table->decimal('downpayment', 10, 2)->default(0)->after('driver_fee');
            }

            if (!Schema::hasColumn('rentals', 'remaining_balance')) {
                $table->decimal('remaining_balance', 10, 2)->default(0)->after('total_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $columnsToDrop = [];

            foreach ([
                'delivery_method',
                'driver_option',
                'driver_fee',
                'downpayment',
                'remaining_balance',
            ] as $column) {
                if (Schema::hasColumn('rentals', $column)) {
                    $columnsToDrop[] = $column;
                }
            }

            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};