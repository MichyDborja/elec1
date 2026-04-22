<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {

            $table->integer('seats')->nullable()->after('color');

            $table->string('transmission')->nullable()->after('seats');

            $table->string('fuel_type')->nullable()->after('transmission');

            $table->text('description')->nullable()->after('fuel_type');

            $table->integer('min_rental_days')->default(1)->after('description');

            $table->integer('max_rental_days')->default(5)->after('min_rental_days');

        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {

            $table->dropColumn([
                'seats',
                'transmission',
                'fuel_type',
                'description',
                'min_rental_days',
                'max_rental_days'
            ]);

        });
    }
};