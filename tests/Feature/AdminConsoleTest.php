<?php

namespace Tests\Feature;

use App\Models\CampingSpot;
use App\Models\Equipment;
use App\Models\EquipmentRental;
use App\Models\RentalFine;
use App\Models\SpotBooking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminConsoleTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $customer;

    protected Equipment $equipment;

    protected CampingSpot $spot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Sarah Safira',
            'email' => 'admin@campease.test',
            'phone' => '081100001111',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('AdminPass123!'),
        ]);

        $this->customer = User::create([
            'name' => 'Raka Pratama',
            'email' => 'raka@campease.test',
            'phone' => '08123456789',
            'role' => 'user',
            'status' => 'active',
            'password' => Hash::make('UserPass123!'),
        ]);

        $this->equipment = Equipment::create([
            'code' => 'EQ-01',
            'slug' => 'tenda-camping-dome-4',
            'name' => 'Tenda Camping Dome 4 Orang',
            'category' => 'Tenda & Shelter',
            'price_per_day' => 100000,
            'total_stock' => 25,
            'rented_stock' => 2,
            'damaged_stock' => 0,
            'is_active' => true,
        ]);

        $this->spot = CampingSpot::create([
            'area_code' => 'A',
            'area_name' => 'Area Camping A',
            'area_subtitle' => 'Sunrise Ridge',
            'code' => 'A-001',
            'price_per_night' => 150000,
            'status' => 'available',
        ]);
    }

    public function test_admin_login_redirects_to_dashboard_and_logs_activity(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@campease.test',
            'password' => 'AdminPass123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->admin->id,
            'activity' => 'Login Admin',
        ]);
    }

    public function test_login_rate_limiting_and_failed_attempt_audit_log(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $res = $this->post('/login', [
                'email' => 'admin@campease.test',
                'password' => 'wrong-password',
            ]);
            $res->assertSessionHas('error');
        }

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->admin->id,
            'activity' => 'Percobaan Login Gagal',
        ]);

        $blocked = $this->post('/login', [
            'email' => 'admin@campease.test',
            'password' => 'AdminPass123!',
        ]);

        $blocked->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_new_admin_routes(): void
    {
        $this->actingAs($this->customer);

        $this->get('/admin/dashboard')->assertStatus(403);
        $this->get('/admin/orders')->assertStatus(403);
        $this->get('/admin/plots')->assertStatus(403);
        $this->get('/admin/warehouse')->assertStatus(403);
        $this->get('/admin/reports')->assertStatus(403);
        $this->post('/admin/warehouse', [])->assertStatus(403);
    }

    public function test_admin_dashboard_and_orders_workflow_including_inspection_and_fine_settlement(): void
    {
        $rental = EquipmentRental::create([
            'rental_code' => 'CE-24106',
            'user_id' => $this->customer->id,
            'zone_code' => 'E-002',
            'customer_name' => 'Raka Pratama',
            'whatsapp_number' => '08123456789',
            'pickup_date' => Carbon::today()->format('Y-m-d'),
            'return_date' => Carbon::tomorrow()->format('Y-m-d'),
            'pickup_method' => 'basecamp',
            'items' => [
                ['id' => 'tenda-camping-dome-4', 'name' => 'Tenda Camping Dome 4 Orang', 'price' => 100000, 'qty' => 2],
            ],
            'equipment_subtotal' => 200000,
            'grand_total' => 250000,
            'status' => 'Pending',
        ]);

        $this->actingAs($this->admin);

        // 1. Dashboard & Orders render cleanly
        $this->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dashboard Ikhtisar Operasional')
            ->assertSee('CE-24106');

        $this->get(route('admin.orders.index'))
            ->assertStatus(200)
            ->assertSee('CE-24106');

        // 2. Verify payment
        $this->post(route('admin.orders.verify', ['type' => 'rental', 'id' => $rental->id]))
            ->assertSessionHas('success');

        $rental->refresh();
        $this->assertEquals('Checked In', $rental->status);

        // 3. Process return inspection with 2 days late (Rp 100.000) + minor damage (Rp 75.000)
        $this->post(route('admin.orders.return', ['type' => 'rental', 'id' => $rental->id]), [
            'late_option' => '2',
            'condition_option' => 'minor_damage',
            'notes' => 'Resleting macet sedikit',
        ])->assertSessionHas('success');

        $rental->refresh();
        $this->equipment->refresh();
        $this->assertEquals('Completed', $rental->status);
        $this->assertEquals(1, $this->equipment->damaged_stock);

        $fine = RentalFine::first();
        $this->assertNotNull($fine);
        $this->assertEquals(175000, (int) $fine->total_fine);
        $this->assertEquals('unpaid', $fine->status);

        // 4. Settle fine
        $this->post(route('admin.fines.settle', $fine->id))
            ->assertSessionHas('success');

        $fine->refresh();
        $this->assertEquals('paid', $fine->status);
        $this->assertNotNull($fine->paid_at);
    }

    public function test_admin_plots_management_and_direct_booking(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.plots.index'))
            ->assertStatus(200)
            ->assertSee('A-001');

        // Update spot price & status to maintenance
        $this->put(route('admin.plots.update', $this->spot->id), [
            'status' => 'maintenance',
            'price_per_night' => 175000,
            'notes' => 'Perawatan rumput',
        ])->assertSessionHas('success');

        $this->spot->refresh();
        $this->assertEquals('maintenance', $this->spot->status);
        $this->assertEquals(175000, (int) $this->spot->price_per_night);

        // Set back to available then book directly
        $this->put(route('admin.plots.update', $this->spot->id), [
            'status' => 'available',
            'price_per_night' => 175000,
        ])->assertSessionHas('success');

        $this->post(route('admin.plots.book', $this->spot->id), [
            'customer_name' => 'Siti Rahma',
            'whatsapp_number' => '08571234567',
            'check_in' => Carbon::today()->format('Y-m-d'),
            'check_out' => Carbon::tomorrow()->format('Y-m-d'),
            'guest_count' => 2,
        ])->assertSessionHas('success');

        $this->spot->refresh();
        $this->assertEquals('occupied', $this->spot->status);
        $this->assertEquals('Siti Rahma', $this->spot->current_guest_name);
        $this->assertEquals(1, SpotBooking::count());
    }

    public function test_admin_warehouse_stock_and_damage_resolution(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.warehouse.index'))
            ->assertStatus(200)
            ->assertSee('Tenda Camping Dome 4 Orang');

        // Increment stock via JSON endpoint
        $this->postJson(route('admin.warehouse.adjust-stock', $this->equipment->id), [
            'action' => 'increment',
        ])->assertOk()->assertJson([
            'ok' => true,
            'total_stock' => 26,
        ]);

        // Report 1 damaged unit
        $this->post(route('admin.warehouse.report-damage', $this->equipment->id), [
            'quantity' => 1,
            'damage_notes' => 'Tiang frame bengkok',
        ])->assertSessionHas('success');

        $this->equipment->refresh();
        $this->assertEquals(1, $this->equipment->damaged_stock);

        // Repair damaged unit
        $this->post(route('admin.warehouse.resolve-damage', $this->equipment->id), [
            'resolution' => 'repair',
        ])->assertSessionHas('success');

        $this->equipment->refresh();
        $this->assertEquals(0, $this->equipment->damaged_stock);

        // Add new equipment item with uploaded photo
        Storage::fake('public');
        $photo = UploadedFile::fake()->image('flysheet.jpg');

        $this->post(route('admin.warehouse.store'), [
            'code' => 'EQ-07',
            'name' => 'Flysheet Ultralight',
            'category' => 'Tenda & Shelter',
            'price_per_day' => 40000,
            'total_stock' => 12,
            'image_file' => $photo,
        ])->assertSessionHas('success');

        $created = Equipment::where('code', 'EQ-07')->first();
        $this->assertNotNull($created);
        $this->assertStringStartsWith('/storage/equipments/', (string) $created->image);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', (string) $created->image));

        // Customer home page renders the uploaded photo
        $this->get(route('guest.home'))
            ->assertStatus(200)
            ->assertSee($created->name)
            ->assertSee($created->image);

        // Edit equipment item and replace its photo
        $newPhoto = UploadedFile::fake()->image('flysheet-v2.png');
        $oldStoragePath = str_replace('/storage/', '', (string) $created->image);

        $this->put(route('admin.warehouse.update', $created->id), [
            'code' => 'EQ-07',
            'name' => 'Flysheet Ultralight Pro',
            'category' => 'Tenda & Shelter',
            'price_per_day' => 55000,
            'total_stock' => 15,
            'specs' => 'Waterproof 3000mm • Ringan',
            'is_active' => '1',
            'image_file' => $newPhoto,
        ])->assertSessionHas('success');

        $created->refresh();
        $this->assertEquals('Flysheet Ultralight Pro', $created->name);
        $this->assertEquals(55000, (int) $created->price_per_day);
        $this->assertEquals(15, $created->total_stock);
        $this->assertStringStartsWith('/storage/equipments/', (string) $created->image);
        Storage::disk('public')->assertMissing($oldStoragePath);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', (string) $created->image));
    }

    public function test_admin_reports_filtering_and_csv_export(): void
    {
        EquipmentRental::create([
            'rental_code' => 'CE-RPT-01',
            'user_id' => $this->customer->id,
            'zone_code' => 'A-001',
            'customer_name' => 'Nadia Putri',
            'whatsapp_number' => '08134455667',
            'pickup_date' => Carbon::today()->format('Y-m-d'),
            'return_date' => Carbon::tomorrow()->format('Y-m-d'),
            'pickup_method' => 'basecamp',
            'items' => [
                ['id' => 'tenda-camping-dome-4', 'name' => 'Tenda Dome', 'price' => 100000, 'qty' => 1],
            ],
            'equipment_subtotal' => 100000,
            'grand_total' => 250000,
            'status' => 'Confirmed',
        ]);

        $this->actingAs($this->admin);

        $this->get(route('admin.reports.index', ['period' => 'this_month', 'type' => 'all']))
            ->assertStatus(200)
            ->assertSee('Laporan Finansial & Analytics')
            ->assertSee('CE-RPT-01');

        $csv = $this->get(route('admin.reports.export-csv', ['period' => 'this_month', 'type' => 'all']));
        $csv->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('Content-Type'));
    }

    public function test_trusted_proxy_generates_https_form_actions(): void
    {
        $this->actingAs($this->admin);

        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'campease.my.id',
        ])->get('https://campease.my.id/admin/warehouse');

        $response->assertStatus(200)
            ->assertSee('https://campease.my.id/admin/warehouse/'.$this->equipment->id);
    }
}
