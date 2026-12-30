<?php

namespace App\Console\Commands;

use App\Models\EquipmentRental;
use App\Models\SpotBooking;
use App\Services\MidtransService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class ExpirePendingBookings extends Command
{
    protected $signature = 'bookings:expire-pending {--minutes=20 : Age threshold in minutes before Pending orders expire}';

    protected $description = 'Check and auto-cancel expired Pending spot bookings and equipment rentals.';

    public function handle(MidtransService $midtrans): int
    {
        $minutes = max(1, (int) $this->option('minutes'));
        $cutoff = now()->subMinutes($minutes);
        $confirmedCount = 0;
        $cancelledCount = 0;
        $checkedOrders = [];

        if (Schema::hasTable('spot_bookings')) {
            $pendingSpots = SpotBooking::where('status', 'Pending')
                ->where('created_at', '<=', $cutoff)
                ->get();

            foreach ($pendingSpots as $spot) {
                $orderId = (string) ($spot->midtrans_order_id ?? '');
                if ($orderId !== '' && isset($checkedOrders[$orderId])) {
                    continue;
                }

                if ($orderId !== '' && $midtrans->isConfigured()) {
                    $checkedOrders[$orderId] = true;
                    $remote = $midtrans->getTransactionStatus($orderId);
                    $txStatus = is_array($remote) ? (string) ($remote['transaction_status'] ?? '') : '';

                    if ($txStatus !== '') {
                        $result = $midtrans->syncOrderStatus(
                            $orderId,
                            $txStatus,
                            isset($remote['fraud_status']) ? (string) $remote['fraud_status'] : null,
                            isset($remote['payment_type']) ? (string) $remote['payment_type'] : null
                        );
                        if ($result['status'] === 'Confirmed') {
                            $confirmedCount++;

                            continue;
                        }
                        if ($result['status'] === 'Cancelled') {
                            $cancelledCount++;

                            continue;
                        }
                    }

                    // Past grace threshold and still unpaid: cancel both spot and linked rental.
                    $spot->update(['status' => 'Cancelled', 'midtrans_transaction_status' => 'expire']);
                    if (Schema::hasTable('equipment_rentals')) {
                        EquipmentRental::where('midtrans_order_id', $orderId)
                            ->where('status', 'Pending')
                            ->update(['status' => 'Cancelled', 'midtrans_transaction_status' => 'expire']);
                    }
                    $cancelledCount++;
                } else {
                    $spot->update(['status' => 'Cancelled']);
                    $cancelledCount++;
                }
            }
        }

        if (Schema::hasTable('equipment_rentals')) {
            $orphanRentals = EquipmentRental::where('status', 'Pending')
                ->where('created_at', '<=', $cutoff)
                ->get();

            foreach ($orphanRentals as $rental) {
                $orderId = (string) ($rental->midtrans_order_id ?? '');
                if ($orderId !== '' && isset($checkedOrders[$orderId])) {
                    continue;
                }

                $rental->update(['status' => 'Cancelled']);
                $cancelledCount++;
            }
        }

        $this->info("Expired check complete (>{$minutes}m): {$confirmedCount} confirmed, {$cancelledCount} cancelled.");

        return self::SUCCESS;
    }
}
