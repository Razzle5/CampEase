<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('spot_bookings') && ! Schema::hasColumn('spot_bookings', 'confirmation_sent_at')) {
            Schema::table('spot_bookings', function (Blueprint $table) {
                $table->timestamp('confirmation_sent_at')->nullable()->after('paid_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('spot_bookings') && Schema::hasColumn('spot_bookings', 'confirmation_sent_at')) {
            Schema::table('spot_bookings', function (Blueprint $table) {
                $table->dropColumn('confirmation_sent_at');
            });
        }
    }
};
