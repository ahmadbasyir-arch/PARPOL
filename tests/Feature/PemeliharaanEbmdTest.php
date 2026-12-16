<?php

namespace Tests\Feature;

use App\Models\EbmdAdmin;
use App\Models\EbmdAsset;
use App\Models\EbmdFuelLog;
use App\Models\EbmdMaintenance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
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
                'vehicle_type' => 'operasional',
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

    public function test_ebmd_admin_can_manage_vehicle_details_fuel_taxes_and_bku(): void
    {
        $admin = EbmdAdmin::create([
            'name' => 'Admin Pemeliharaan',
            'email' => 'ebmd@example.test',
            'password' => Hash::make('strong-password'),
        ]);
        $this->actingAs($admin, 'umpeg_admin');

        $this->post(route('umpeg.pemeliharaan.admin.assets.store'), [
            'name' => 'Mobil Kaban',
            'asset_code' => 'KAB-001',
            'category' => 'kendaraan',
            'vehicle_type' => 'kaban',
            'plate_number' => 'DA 1234 AB',
            'brand' => 'Toyota',
            'model' => 'Innova',
            'asset_year' => 2023,
            'chassis_number' => 'CHASSIS001',
            'engine_number' => 'ENGINE001',
            'location' => 'Pelaihari',
            'responsible_person' => 'Kepala Badan',
            'condition_status' => 'baik',
            'tax_due_date' => now()->addDays(20)->toDateString(),
        ])->assertSessionHasNoErrors();

        $asset = EbmdAsset::firstOrFail();
        $this->assertSame('kaban', $asset->vehicle_type);
        $this->assertSame('DA 1234 AB', $asset->plate_number);
        $this->assertSame('Kepala Badan', $asset->responsible_person);

        $this->post(route('umpeg.pemeliharaan.admin.fuel.store'), [
            'asset_id' => $asset->id,
            'filled_at' => today()->toDateString(),
            'fuel_type' => 'Pertalite',
            'liters' => 25,
            'cost' => 250000,
            'bku_number' => 'BKU-001',
            'receipt_number' => 'KWT-001',
            'payment_status' => 'lunas',
        ])->assertSessionHasNoErrors();

        $this->post(route('umpeg.pemeliharaan.admin.taxes.store'), [
            'asset_id' => $asset->id,
            'tax_type' => 'PKB',
            'due_date' => now()->addDays(15)->toDateString(),
            'amount' => 1500000,
            'bku_number' => 'BKU-002',
            'receipt_number' => 'KWT-002',
            'payment_status' => 'belum_dibayar',
        ])->assertSessionHasNoErrors();

        $this->post(route('umpeg.pemeliharaan.admin.bku.store'), [
            'bku_number' => 'BKU-003',
            'transaction_date' => today()->toDateString(),
            'description' => 'Pengeluaran pemeliharaan',
            'expense_category' => 'pemeliharaan',
            'asset_id' => $asset->id,
            'amount' => 125000,
            'receipt_number' => 'KWT-003',
            'payment_status' => 'lunas',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ebmd_fuel_logs', [
            'asset_id' => $asset->id,
            'fuel_type' => 'Pertalite',
            'payment_status' => 'lunas',
            'bku_number' => 'BKU-001',
        ]);
        $this->assertDatabaseHas('ebmd_vehicle_taxes', [
            'asset_id' => $asset->id,
            'tax_type' => 'PKB',
            'payment_status' => 'belum_dibayar',
        ]);
        $this->assertDatabaseHas('ebmd_bku_transactions', [
            'bku_number' => 'BKU-003',
            'expense_category' => 'pemeliharaan',
        ]);

        $this->get(route('umpeg.pemeliharaan.admin.dashboard'))
            ->assertOk()
            ->assertSee('Pengelolaan BBM')
            ->assertSee('Pengelolaan Pajak Kendaraan')
            ->assertSee('Administrasi BKU dan Kwitansi');
    }

    public function test_admin_can_filter_reports_and_download_excel_compatible_csv(): void
    {
        $admin = EbmdAdmin::create([
            'name' => 'Admin Pemeliharaan',
            'email' => 'ebmd@example.test',
            'password' => Hash::make('strong-password'),
        ]);
        $asset = EbmdAsset::create([
            'name' => 'Mobil Operasional',
            'category' => 'kendaraan',
            'vehicle_type' => 'operasional',
        ]);
        EbmdFuelLog::create([
            'asset_id' => $asset->id,
            'filled_at' => '2026-12-10',
            'fuel_type' => 'Pertamax',
            'liters' => 20,
            'cost' => 300000,
            'payment_status' => 'lunas',
        ]);

        $this->actingAs($admin, 'umpeg_admin')
            ->get(route('umpeg.pemeliharaan.admin.reports', [
                'type' => 'bbm',
                'from' => '2026-12-01',
                'to' => '2026-12-31',
                'payment_status' => 'lunas',
            ]))
            ->assertOk()
            ->assertSee('Pertamax')
            ->assertSee('Mobil Operasional')
            ->assertSee('Rp 300.000');

        $this->get(route('umpeg.pemeliharaan.admin.reports.export', [
            'type' => 'bbm',
            'payment_status' => 'lunas',
        ]))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertHeader('content-disposition', 'attachment; filename=laporan-pemeliharaan-ebmd.csv');
    }

    public function test_receipts_are_stored_privately_and_require_admin_authentication_to_download(): void
    {
        Storage::fake('local');
        $admin = EbmdAdmin::create([
            'name' => 'Admin Pemeliharaan',
            'email' => 'ebmd@example.test',
            'password' => Hash::make('strong-password'),
        ]);
        $maintenance = EbmdMaintenance::create([
            'description' => 'Perbaikan printer',
            'reported_at' => today(),
            'status' => 'selesai',
            'cost' => 100000,
            'payment_status' => 'lunas',
        ]);

        $this->get(route('umpeg.pemeliharaan.admin.receipts.download', ['type' => 'maintenance', 'id' => $maintenance->id]))
            ->assertRedirect(route('umpeg.pemeliharaan.admin.login'));

        $this->actingAs($admin, 'umpeg_admin')
            ->put(route('umpeg.pemeliharaan.admin.records.update', $maintenance), [
                'reported_at' => today()->toDateString(),
                'status' => 'selesai',
                'cost' => 100000,
                'payment_status' => 'lunas',
                'description' => 'Perbaikan printer',
                'receipt' => UploadedFile::fake()->create('kwitansi.pdf', 20, 'application/pdf'),
            ])
            ->assertSessionHasNoErrors();

        $maintenance->refresh();
        Storage::disk('local')->assertExists($maintenance->receipt_path);

        $this->get(route('umpeg.pemeliharaan.admin.receipts.download', ['type' => 'maintenance', 'id' => $maintenance->id]))
            ->assertOk()
            ->assertHeader('content-disposition');
    }
}
