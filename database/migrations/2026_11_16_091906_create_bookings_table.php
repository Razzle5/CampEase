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
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('accommodation_id')->constrained('accommodations')->cascadeOnDelete();
            $table->string('booking_code')->unique();
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('guest_count')->default(1);
            $table->decimal('total_price', 12, 2);
            $table->enum('booking_status', [
                'Pending',
                'Menunggu Pembayaran',
                'Menunggu Verifikasi',
                'Confirmed',
                'Checked In',
                'Checked Out',
                'Cancelled',
                'Rejected'
            ])->default('Menunggu Pembayaran');
            $table->text('notes')->nullable();
            $table->timestamp('check_in_at')->nullable();
            $table->timestamp('check_out_at')->nullable();
            $table->timestamps();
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
