<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipments', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('slug', 120)->unique();
            $table->string('name', 150);
            $table->string('category', 80);
            $table->string('specs', 255)->nullable();
            $table->decimal('price_per_day', 12, 2)->default(0);
            $table->unsignedInteger('total_stock')->default(0);
            $table->unsignedInteger('rented_stock')->default(0);
            $table->unsignedInteger('damaged_stock')->default(0);
            $table->text('damage_notes')->nullable();
            $table->string('image', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};
