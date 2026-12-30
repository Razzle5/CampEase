<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\EquipmentRental;
use App\Models\SpotBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCompletenessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_orders_shows_midtrans_details_qr_lookup_and_cancel_action(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $guest = User::factory()->create(['role' => 'user', 'status' => 'active']);

        $spot = SpotBooking::create([
            'booking_code' => 'CMP-ADM001',
            'user_id' => $guest->id,
            'area_code' => 'A',
            'spot_code' => 'A-001',
            'check_in' => now()->addDay()->toDateString(),
            'check_out' => now()->addDays(2)->toDateString(),
            'duration_nights' => 1,
            'customer_name' => 'Pelanggan Midtrans',
            'whatsapp_number' => '081200001111',
            'guest_count' => 2,
            'spot_price_per_night' => 150000,
            'guest_fee_per_person' => 20000,
            'total_price' => 190000,
            'payment_method' => 'cimb_va',
            'midtrans_order_id' => 'CMP-ADM001',
            'midtrans_transaction_status' => 'settlement',
            'paid_at' => now(),
            'status' => 'Confirmed',
        ]);

        $rental = EquipmentRental::create([
            'rental_code' => 'RNT-ADM001',
            'user_id' => $guest->id,
            'zone_code' => 'A-001',
            'zone_price_per_night' => 150000,
            'guest_count' => 2,
            'guest_fee_per_person' => 20000,
            'duration_nights' => 1,
            'customer_name' => 'Pelanggan Midtrans',
            'whatsapp_number' => '081200001111',
            'pickup_date' => now()->addDay()->toDateString(),
            'return_date' => now()->addDays(2)->toDateString(),
            'pickup_method' => 'basecamp',
            'delivery_fee' => 0,
            'items' => [['id' => 'tenda', 'name' => 'Tenda', 'price' => 50000, 'qty' => 1]],
            'equipment_subtotal' => 50000,
            'zone_total' => 190000,
            'grand_total' => 240000,
            'payment_method' => 'cimb_va',
            'midtrans_order_id' => 'CMP-ADM001',
            'midtrans_transaction_status' => 'settlement',
            'paid_at' => now(),
            'status' => 'Confirmed',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('Akun Pelanggan')
            ->assertSee('Cek QR Check-In')
            ->assertSee('CIMB Niaga VA')
            ->assertSee('ID: CMP-ADM001')
            ->assertSee('SETTLEMENT')
            ->assertSee('Bukti')
            ->assertSee('Batalkan')
            ->assertSee(route('checkin.qr.verify', 'CMP-ADM001'), false);

        // Cancelling the spot booking cancels its paired rental with the same Midtrans order ID.
        $this->actingAs($admin)
            ->post(route('admin.orders.cancel', ['type' => 'spot', 'id' => $spot->id]))
            ->assertSessionHas('success');

        $this->assertSame('Cancelled', $spot->fresh()->status);
        $this->assertSame('Cancelled', $rental->fresh()->status);

        // Cannot cancel an already completed order.
        $done = SpotBooking::create([
            'booking_code' => 'CMP-DONE01',
            'user_id' => $guest->id,
            'area_code' => 'B',
            'spot_code' => 'B-001',
            'check_in' => now()->subDays(2)->toDateString(),
            'check_out' => now()->subDay()->toDateString(),
            'duration_nights' => 1,
            'customer_name' => 'Selesai',
            'whatsapp_number' => '081200002222',
            'guest_count' => 2,
            'spot_price_per_night' => 125000,
            'guest_fee_per_person' => 20000,
            'total_price' => 165000,
            'status' => 'Checked Out',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.orders.cancel', ['type' => 'spot', 'id' => $done->id]))
            ->assertSessionHas('error');

        $this->assertSame('Checked Out', $done->fresh()->status);
    }

    public function test_admin_warehouse_can_toggle_active_and_delete_safely(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        $freeEq = Equipment::create([
            'code' => 'EQ-FREE',
            'slug' => 'barang-bebas',
            'name' => 'Barang Bebas',
            'category' => 'Alat Tidur',
            'price_per_day' => 20000,
            'total_stock' => 5,
            'rented_stock' => 0,
            'damaged_stock' => 0,
            'is_active' => true,
        ]);

        $rentedEq = Equipment::create([
            'code' => 'EQ-BUSY',
            'slug' => 'barang-disewa',
            'name' => 'Barang Disewa',
            'category' => 'Alat Tidur',
            'price_per_day' => 20000,
            'total_stock' => 5,
            'rented_stock' => 2,
            'damaged_stock' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.warehouse.index'))
            ->assertOk()
            ->assertSee('Nonaktifkan');

        $this->actingAs($admin)
            ->post(route('admin.warehouse.toggle-active', $freeEq->id))
            ->assertSessionHas('success');
        $this->assertFalse($freeEq->fresh()->is_active);

        $this->actingAs($admin)
            ->delete(route('admin.warehouse.destroy', $rentedEq->id))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('equipments', ['id' => $rentedEq->id]);

        $this->actingAs($admin)
            ->delete(route('admin.warehouse.destroy', $freeEq->id))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('equipments', ['id' => $freeEq->id]);
    }
}
