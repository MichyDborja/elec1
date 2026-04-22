<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('rentals', 'payment_method')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->string('payment_method')->nullable()->after('status');
            });
        }

        if (!Schema::hasColumn('rentals', 'gcash_reference_number')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->string('gcash_reference_number')->nullable()->after('payment_method');
            });
        }

        if (!Schema::hasColumn('rentals', 'payment_verified_by')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->string('payment_verified_by')->nullable()->after('gcash_reference_number');
            });
        }

        if (!Schema::hasColumn('rentals', 'payment_verified_at')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->timestamp('payment_verified_at')->nullable()->after('payment_verified_by');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('rentals', 'payment_verified_at')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->dropColumn('payment_verified_at');
            });
        }

        if (Schema::hasColumn('rentals', 'payment_verified_by')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->dropColumn('payment_verified_by');
            });
        }

        if (Schema::hasColumn('rentals', 'gcash_reference_number')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->dropColumn('gcash_reference_number');
            });
        }

        if (Schema::hasColumn('rentals', 'payment_method')) {
            Schema::table('rentals', function (Blueprint $table) {
                $table->dropColumn('payment_method');
            });
        }
    }
};