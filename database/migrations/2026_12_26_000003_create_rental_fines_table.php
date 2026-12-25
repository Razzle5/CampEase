<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_fines', function (Blueprint $table) {
            $table->id();
            $table->string('fine_code', 30)->unique();
            $table->string('order_type', 20);
            $table->unsignedBigInteger('order_id');
            $table->string('order_code', 40);
            $table->string('customer_name', 120);
            $table->string('whatsapp_number', 30)->nullable();
            $table->string('item_summary', 255);
            $table->unsignedInteger('late_days')->default(0);
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->string('condition_status', 80)->default('Lengkap & Bagus');
            $table->decimal('damage_fee', 12, 2)->default(0);
            $table->decimal('total_fine', 12, 2)->default(0);
            $table->string('reason', 255);
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('unpaid');
            $table->foreignId('inspected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_fines');
    }
};
