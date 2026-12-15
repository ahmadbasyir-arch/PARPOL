<?php

namespace Tests\Feature;

use App\Models\EbmdAdmin;
use App\Models\EbmdAsset;
use App\Models\EbmdMaintenance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PemeliharaanEbmdTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_dashboard_shows_maintenance_summary_and_upcoming_vehicle_tax(): void
    {
        $vehicle = EbmdAsset::create([
            'name' => 'Mobil Operasional',
            'category' => 'kendaraan',
            'tax_due_date' => now()->addDays(10)->toDateString(),
        ]);
        EbmdAsset::create(['name' => 'Laptop Staf', 'category' => 'elektronik']);
        EbmdMaintenance::create([
            'asset_id' => $vehicle->id,
            'description' => 'Servis berkala',
            'reported_at' => today(),
            'status' => 'selesai',
            'cost' => 75000,
            'payment_status' => 'lunas',
            'paid_at' => today(),
        ]);

        $this->get(route('umpeg.pemeliharaan'))
            ->assertOk()
            ->assertSee('Kendaraan dinas')
            ->assertSee('Barang elektronik')
            ->assertSee('Jumlah pemeliharaan')
            ->assertSee('Rp 75.000')
            ->assertSee('Mobil Operasional')
            ->assertSee('Kirim Laporan Pemeliharaan');
    }

    public function test_guest_can_submit_a_maintenance_report(): void
    {
        $asset = EbmdAsset::create(['name' => 'Printer', 'category' => 'elektronik']);

        $this->post(route('umpeg.pemeliharaan.report'), [
            'asset_id' => $asset->id,
            'reporter_name' => 'Ayu',
            'reporter_phone' => '08123456789',
            'description' => 'Printer tidak dapat mencetak.',
        ])->assertRedirect(route('umpeg.pemeliharaan'));

        $this->assertDatabaseHas('ebmd_maintenances', [
            'asset_id' => $asset->id,
            'reporter_name' => 'Ayu',
            'status' => 'menunggu',
            'payment_status' => 'belum_dibayar',
            'cost' => 0,
        ]);
    }

    public function test_admin_login_is_separate_and_protects_the_management_dashboard(): void
    {
        $this->get(route('umpeg.pemeliharaan.admin.dashboard'))
            ->assertRedirect(route('umpeg.pemeliharaan.admin.login'));

        $admin = EbmdAdmin::create([
            'name' => 'Admin Pemeliharaan',
            'email' => 'ebmd@example.test',
            'password' => Hash::make('strong-password'),
        ]);

        $this->post(route('umpeg.pemeliharaan.admin.authenticate'), [
            'email' => $admin->email,
            'password' => 'strong-password',
        ])->assertRedirect(route('umpeg.pemeliharaan.admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'umpeg_admin');
        $this->get(route('umpeg.pemeliharaan.admin.dashboard'))->assertOk();
    }

    public function test_non_ebmd_users_cannot_log_in_to_the_separate_admin_panel(): void
    {
        User::create([
            'name' => 'Admin Portal',
            'email' => 'portal@example.test',
            'password' => Hash::make('strong-password'),
            'role' => 'admin',
        ]);

        $this->post(route('umpeg.pemeliharaan.admin.authenticate'), [
            'email' => 'portal@example.test',
            'password' => 'strong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('umpeg_admin');
    }

    public function test_ebmd_admin_can_add_an_asset_and_record_maintenance(): void
    {
        $admin = EbmdAdmin::create([
            'name' => 'Admin Pemeliharaan',
            'email' => 'ebmd@example.test',
            'password' => Hash::make('strong-password'),
        ]);

        $this->actingAs($admin, 'umpeg_admin')
            ->post(route('umpeg.pemeliharaan.admin.assets.store'), [
                'name' => 'Kendaraan Dinas',
                'asset_code' => 'KND-001',
                'category' => 'kendaraan',
                'location' => 'Pelaihari',
                'tax_due_date' => now()->addDays(12)->toDateString(),
            ])
            ->assertSessionHasNoErrors();

        $asset = EbmdAsset::firstOrFail();

        $this->post(route('umpeg.pemeliharaan.admin.records.store'), [
            'asset_id' => $asset->id,
            'description' => 'Penggantian oli',
            'reported_at' => today()->toDateString(),
            'status' => 'selesai',
            'cost' => 125000,
            'payment_status' => 'lunas',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ebmd_maintenances', [
            'asset_id' => $asset->id,
            'cost' => 125000,
            'payment_status' => 'lunas',
        ]);

        $this->get(route('umpeg.pemeliharaan.admin.dashboard'))
            ->assertOk()
            ->assertSee('Kendaraan Dinas')
            ->assertSee('Rp 125.000');
    }
}
