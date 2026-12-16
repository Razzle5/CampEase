<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment_rentals', function (Blueprint $table) {
            $table->id();
            $table->string('rental_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->string('zone_code')->default('E-002');
            $table->decimal('zone_price_per_night', 12, 2)->default(100000);
            $table->integer('guest_count')->default(3);
            $table->decimal('guest_fee_per_person', 12, 2)->default(20000);
            $table->integer('duration_nights')->default(2);
            $table->string('customer_name');
            $table->string('whatsapp_number');
            $table->date('pickup_date');
            $table->date('return_date');
            $table->string('pickup_method')->default('basecamp');
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->json('items');
            $table->decimal('equipment_subtotal', 12, 2)->default(0);
            $table->decimal('zone_total', 12, 2)->default(0);
            $table->decimal('grand_total', 12, 2)->default(0);
            $table->string('status')->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_rentals');
    }
};
