<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('camping_spots', function (Blueprint $table) {
            $table->id();
            $table->string('area_code', 10);
            $table->string('area_name', 100);
            $table->string('area_subtitle', 150)->nullable();
            $table->string('code', 20)->unique();
            $table->decimal('price_per_night', 12, 2)->default(100000);
            $table->string('status', 20)->default('available');
            $table->string('current_guest_name', 120)->nullable();
            $table->text('notes')->nullable();
            $table->decimal('pos_x', 5, 2)->default(50);
            $table->decimal('pos_y', 5, 2)->default(50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('camping_spots');
    }
};
