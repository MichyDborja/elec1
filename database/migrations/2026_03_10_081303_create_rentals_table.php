<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // gumawa ng transaction
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('rental_days');
            $table->decimal('price_per_day', 10, 2);
            $table->enum('driver_option', ['with_driver', 'without_driver'])->default('without_driver');
            $table->decimal('driver_fee', 10, 2)->default(0);
            $table->decimal('downpayment', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->decimal('remaining_balance', 10, 2)->default(0);
            $table->enum('status', ['reserved', 'active', 'returned', 'cancelled', 'overdue'])->default('active');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};