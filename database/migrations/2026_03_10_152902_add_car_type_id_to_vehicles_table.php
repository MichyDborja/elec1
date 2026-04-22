<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {

            $table->unsignedBigInteger('car_type_id')->nullable()->after('plate_number');

            $table->foreign('car_type_id')
                  ->references('id')
                  ->on('car_types')
                  ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {

            $table->dropForeign(['car_type_id']);
            $table->dropColumn('car_type_id');

        });
    }
};
