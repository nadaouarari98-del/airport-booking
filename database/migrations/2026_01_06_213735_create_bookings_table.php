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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_reference')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vehicle_id')->constrained();

            $table->string('pickup_location');
            $table->string('pickup_type');
            $table->decimal('pickup_lat', 10, 7)->nullable();
            $table->decimal('pickup_lng', 10, 7)->nullable();

            $table->string('dropoff_location');
            $table->string('dropoff_type');
            $table->decimal('dropoff_lat', 10, 7)->nullable();
            $table->decimal('dropoff_lng', 10, 7)->nullable();

            $table->dateTime('pickup_datetime');
            $table->integer('passengers');
            $table->integer('luggage');

            $table->string('passenger_name');
            $table->string('passenger_email');
            $table->string('passenger_phone');
            $table->text('special_requests')->nullable();

            $table->decimal('distance_km', 10, 2)->nullable();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);

            $table->enum('payment_method', ['stripe', 'paypal', 'cash']);
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled', 'refunded'])->default('pending');

            $table->boolean('created_by_admin')->default(false);
            $table->timestamps();

            $table->index(['booking_reference', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
