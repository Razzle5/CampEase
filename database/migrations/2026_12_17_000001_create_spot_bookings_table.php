<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spot_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('area_code', 10);
            $table->string('spot_code', 20);
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('duration_nights')->default(1);
            $table->string('customer_name', 120);
            $table->string('whatsapp_number', 30);
            $table->integer('guest_count')->default(2);
            $table->decimal('spot_price_per_night', 12, 2)->default(100000);
            $table->decimal('guest_fee_per_person', 12, 2)->default(20000);
            $table->decimal('total_price', 12, 2)->default(0);
            $table->string('status')->default('Confirmed');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spot_bookings');
    }
};
