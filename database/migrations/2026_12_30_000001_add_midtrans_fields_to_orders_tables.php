<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('spot_bookings')) {
            Schema::table('spot_bookings', function (Blueprint $table) {
                if (! Schema::hasColumn('spot_bookings', 'payment_method')) {
                    $table->string('payment_method', 40)->nullable()->after('total_price');
                }
                if (! Schema::hasColumn('spot_bookings', 'midtrans_order_id')) {
                    $table->string('midtrans_order_id', 80)->nullable()->index()->after('payment_method');
                }
                if (! Schema::hasColumn('spot_bookings', 'midtrans_snap_token')) {
                    $table->string('midtrans_snap_token', 120)->nullable()->after('midtrans_order_id');
                }
                if (! Schema::hasColumn('spot_bookings', 'midtrans_transaction_status')) {
                    $table->string('midtrans_transaction_status', 40)->nullable()->after('midtrans_snap_token');
                }
                if (! Schema::hasColumn('spot_bookings', 'midtrans_payment_type')) {
                    $table->string('midtrans_payment_type', 40)->nullable()->after('midtrans_transaction_status');
                }
                if (! Schema::hasColumn('spot_bookings', 'paid_at')) {
                    $table->timestamp('paid_at')->nullable()->after('midtrans_payment_type');
                }
            });
        }

        if (Schema::hasTable('equipment_rentals')) {
            Schema::table('equipment_rentals', function (Blueprint $table) {
                if (! Schema::hasColumn('equipment_rentals', 'payment_method')) {
                    $table->string('payment_method', 40)->nullable()->after('grand_total');
                }
                if (! Schema::hasColumn('equipment_rentals', 'midtrans_order_id')) {
                    $table->string('midtrans_order_id', 80)->nullable()->index()->after('payment_method');
                }
                if (! Schema::hasColumn('equipment_rentals', 'midtrans_snap_token')) {
                    $table->string('midtrans_snap_token', 120)->nullable()->after('midtrans_order_id');
                }
                if (! Schema::hasColumn('equipment_rentals', 'midtrans_transaction_status')) {
                    $table->string('midtrans_transaction_status', 40)->nullable()->after('midtrans_snap_token');
                }
                if (! Schema::hasColumn('equipment_rentals', 'midtrans_payment_type')) {
                    $table->string('midtrans_payment_type', 40)->nullable()->after('midtrans_transaction_status');
                }
                if (! Schema::hasColumn('equipment_rentals', 'paid_at')) {
                    $table->timestamp('paid_at')->nullable()->after('midtrans_payment_type');
                }
            });
        }
    }

    public function down(): void
    {
        $columns = [
            'payment_method',
            'midtrans_order_id',
            'midtrans_snap_token',
            'midtrans_transaction_status',
            'midtrans_payment_type',
            'paid_at',
        ];

        if (Schema::hasTable('spot_bookings')) {
            Schema::table('spot_bookings', function (Blueprint $table) use ($columns) {
                foreach ($columns as $col) {
                    if (Schema::hasColumn('spot_bookings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('equipment_rentals')) {
            Schema::table('equipment_rentals', function (Blueprint $table) use ($columns) {
                foreach ($columns as $col) {
                    if (Schema::hasColumn('equipment_rentals', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
