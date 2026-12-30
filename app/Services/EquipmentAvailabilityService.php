<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\EquipmentRental;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class EquipmentAvailabilityService
{
    /**
     * Collect usable stock and active future rental intervals per equipment slug.
     *
     * @return array{stock: array<string, array{name: string, total: int, damaged: int, usable: int}>, rentals: array<string, array<int, array{start: string, end: string, qty: int}>>}
     */
    public function getEquipmentSchedules(): array
    {
        $stock = [];
        $rentalsBySlug = [];

        if (Schema::hasTable('equipments')) {
            $equipments = Equipment::where('is_active', true)->get();
            foreach ($equipments as $eq) {
                $usable = max(0, (int) $eq->total_stock - (int) $eq->damaged_stock);
                $stock[$eq->slug] = [
                    'name' => $eq->name,
                    'total' => (int) $eq->total_stock,
                    'damaged' => (int) $eq->damaged_stock,
                    'usable' => $usable,
                ];
            }
        }

        if (Schema::hasTable('equipment_rentals')) {
            $activeRentals = EquipmentRental::whereNotIn('status', [
                'Cancelled', 'Rejected', 'Returned', 'Checked Out', 'Completed', 'Selesai',
            ])
                ->whereDate('return_date', '>', Carbon::today())
                ->get(['pickup_date', 'return_date', 'items']);

            foreach ($activeRentals as $rental) {
                if (! $rental->pickup_date || ! $rental->return_date) {
                    continue;
                }
                $start = $rental->pickup_date->toDateString();
                $end = $rental->return_date->toDateString();
                if ($end <= $start) {
                    $end = Carbon::parse($start)->addDay()->toDateString();
                }

                foreach ($rental->items ?? [] as $item) {
                    if (! is_array($item)) {
                        continue;
                    }
                    $slug = (string) ($item['id'] ?? '');
                    $qty = max(1, (int) ($item['qty'] ?? 1));
                    if ($slug === '') {
                        continue;
                    }
                    $rentalsBySlug[$slug][] = [
                        'start' => $start,
                        'end' => $end,
                        'qty' => $qty,
                    ];
                }
            }
        }

        return [
            'stock' => $stock,
            'rentals' => $rentalsBySlug,
        ];
    }

    /**
     * Calculate remaining available quantity for a half-open rental range [startDate, endDate).
     */
    public function getAvailableStockForRange(string $slug, string $startDate, string $endDate, ?array $schedules = null): int
    {
        $schedules ??= $this->getEquipmentSchedules();
        $meta = $schedules['stock'][$slug] ?? null;
        if (! $meta) {
            return 0;
        }

        $start = Carbon::parse($startDate)->toDateString();
        $end = Carbon::parse($endDate)->toDateString();
        if ($end <= $start) {
            $end = Carbon::parse($start)->addDay()->toDateString();
        }

        $reserved = 0;
        foreach ($schedules['rentals'][$slug] ?? [] as $rental) {
            if ($rental['start'] < $end && $rental['end'] > $start) {
                $reserved += $rental['qty'];
            }
        }

        return max(0, $meta['usable'] - $reserved);
    }

    /**
     * Return an Indonesian conflict message if any requested item exceeds available stock for [startDate, endDate).
     *
     * @param  array<int, array{id: string, name?: string, qty: int}>  $items
     */
    public function validateRequestedItems(array $items, string $startDate, string $endDate): ?string
    {
        if (count($items) === 0) {
            return null;
        }

        $schedules = $this->getEquipmentSchedules();
        $start = Carbon::parse($startDate)->toDateString();
        $end = Carbon::parse($endDate)->toDateString();
        if ($end <= $start) {
            $end = Carbon::parse($start)->addDay()->toDateString();
        }

        $requestedBySlug = [];
        foreach ($items as $item) {
            $slug = (string) ($item['id'] ?? '');
            $qty = max(1, (int) ($item['qty'] ?? 1));
            if ($slug === '') {
                continue;
            }
            $requestedBySlug[$slug] = ($requestedBySlug[$slug] ?? 0) + $qty;
        }

        foreach ($requestedBySlug as $slug => $qty) {
            $available = $this->getAvailableStockForRange($slug, $start, $end, $schedules);
            if ($qty > $available) {
                $name = $schedules['stock'][$slug]['name'] ?? $slug;
                $fromLabel = Carbon::parse($start)->format('d M Y');
                $toLabel = Carbon::parse($end)->format('d M Y');

                return "Stok {$name} tidak mencukupi pada tanggal {$fromLabel} s/d {$toLabel} (tersedia {$available} unit, diminta {$qty} unit).";
            }
        }

        return null;
    }
}
