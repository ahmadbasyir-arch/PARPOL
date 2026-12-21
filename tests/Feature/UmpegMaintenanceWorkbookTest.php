<?php

namespace Tests\Feature;

use App\Models\EbmdAdmin;
use App\Models\EbmdAsset;
use App\Models\EbmdMaintenance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UmpegMaintenanceWorkbookTest extends TestCase
{
    use RefreshDatabase;

    public function test_workbook_asset_sync_adds_identifiable_assets_without_duplicates_or_archive_rows(): void
    {
        $now = now();
        $importId = DB::table('ebmd_maintenance_workbook_imports')->insertGetId([
            'source_filename' => 'laporan.xlsx',
            'source_sha256' => str_repeat('d', 64),
            'sheet_count' => 4,
            'source_row_count' => 7,
            'maintenance_entry_count' => 7,
            'imported_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        EbmdAsset::create(['name' => 'print', 'category' => 'elektronik', 'asset_code' => '002']);

        $sourceSheets = [
            ['name' => '09.01', 'code' => '8.01.01.2.09.01', 'type' => 'maintenance', 'assets' => [
                ['name' => 'DA 1950 LQ', 'brand' => 'Toyota', 'specification' => 'Innova'],
                ['name' => 'DA 1950 LQ ', 'brand' => 'Toyota', 'specification' => 'Innova'],
                ['name' => 'Jabatan', 'brand' => null, 'specification' => null],
            ]],
            ['name' => '09.02', 'code' => '8.01.01.2.09.02', 'type' => 'maintenance', 'assets' => [
                ['name' => 'DA 1027 LR', 'brand' => 'Daihatsu', 'specification' => 'Terios'],
            ]],
            ['name' => '09.06', 'code' => '8.01.01.2.09.06', 'type' => 'maintenance', 'assets' => [
                ['name' => 'AC', 'brand' => null, 'specification' => null],
                ['name' => 'Komputer', 'brand' => 'Acer', 'specification' => '-'],
                ['name' => 'Printer', 'brand' => 'Acer', 'specification' => '-'],
                ['name' => 'Lemari arsip', 'brand' => null, 'specification' => null],
            ]],
            ['name' => '09.07', 'code' => '8.01.02.2.01.0007', 'type' => 'other', 'assets' => [
                ['name' => 'Laptop arsip', 'brand' => null, 'specification' => null],
            ]],
        ];

        foreach ($sourceSheets as $sourceSheet) {
            $sheetId = DB::table('ebmd_maintenance_workbook_sheets')->insertGetId([
                'import_id' => $importId,
                'source_sheet_id' => count($sourceSheets),
                'sheet_name' => $sourceSheet['name'],
                'report_type' => $sourceSheet['type'],
                'fiscal_year' => $sourceSheet['name'] === '09.07' ? 2024 : 2026,
                'sub_activity_code' => $sourceSheet['code'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($sourceSheet['assets'] as $index => $asset) {
                DB::table('ebmd_maintenance_workbook_entries')->insert([
                    'sheet_id' => $sheetId,
                    'source_row' => $index + 13,
                    'row_type' => 'detail',
                    'asset_name' => $asset['name'],
                    'asset_brand' => $asset['brand'],
                    'asset_specification' => $asset['specification'],
                    'cells_json' => '{}',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $this->artisan('umpeg:sync-maintenance-workbook-assets')->assertExitCode(0);

        $this->assertDatabaseCount('ebmd_assets', 6);
        $this->assertDatabaseHas('ebmd_assets', [
            'name' => 'Toyota Innova',
            'category' => 'kendaraan',
            'vehicle_type' => 'kaban',
            'plate_number' => 'DA 1950 LQ',
        ]);
        $this->assertDatabaseHas('ebmd_assets', [
            'name' => 'Daihatsu Terios',
            'category' => 'kendaraan',
            'vehicle_type' => 'operasional',
            'plate_number' => 'DA 1027 LR',
        ]);
        $this->assertDatabaseHas('ebmd_assets', ['name' => 'AC', 'category' => 'elektronik']);
        $this->assertDatabaseHas('ebmd_assets', ['name' => 'Lemari arsip', 'category' => 'lainnya']);
        $this->assertDatabaseMissing('ebmd_assets', ['name' => 'Jabatan', 'category' => 'kendaraan']);
        $this->assertDatabaseMissing('ebmd_assets', ['name' => 'Laptop arsip']);

        $this->artisan('umpeg:sync-maintenance-workbook-assets')->assertExitCode(0);

        $this->assertDatabaseCount('ebmd_assets', 6);
    }

    public function test_dashboards_include_imported_rows_and_do_not_double_count_account_subtotals(): void
    {
        $now = now();
        $importId = DB::table('ebmd_maintenance_workbook_imports')->insertGetId([
            'source_filename' => 'laporan.xlsx',
            'source_sha256' => str_repeat('c', 64),
            'sheet_count' => 1,
            'source_row_count' => 3,
            'maintenance_entry_count' => 3,
            'imported_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $sheetId = DB::table('ebmd_maintenance_workbook_sheets')->insertGetId([
            'import_id' => $importId,
            'source_sheet_id' => 1,
            'sheet_name' => '09.01',
            'report_type' => 'maintenance',
            'fiscal_year' => 2026,
            'sub_activity_code' => '8.01.01.2.09.01',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('ebmd_maintenance_workbook_entries')->insert([
            [
                'sheet_id' => $sheetId,
                'source_row' => 14,
                'row_type' => 'summary',
                'account_code' => '5.1.02',
                'description' => null,
                'realized_amount' => 2000000,
                'cells_json' => '{}',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'sheet_id' => $sheetId,
                'source_row' => 17,
                'row_type' => 'summary',
                'account_code' => '5.1.02.03.0035',
                'description' => null,
                'realized_amount' => 2000000,
                'cells_json' => '{}',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'sheet_id' => $sheetId,
                'source_row' => 19,
                'row_type' => 'detail',
                'account_code' => null,
                'description' => 'Servis kendaraan',
                'realized_amount' => null,
                'cells_json' => '{}',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
        EbmdMaintenance::create([
            'description' => 'Servis manual',
            'reported_at' => today(),
            'status' => 'selesai',
            'cost' => 125000,
            'payment_status' => 'lunas',
        ]);
        EbmdAsset::create(['name' => 'DA 1234 AB', 'category' => 'kendaraan']);
        EbmdAsset::create(['name' => 'Komputer', 'category' => 'elektronik']);

        $publicDashboard = $this->get(route('umpeg.pemeliharaan'))
            ->assertOk()
            ->assertSee('Jumlah pemeliharaan tercatat')
            ->assertSee('Manual 1 · Excel 1')
            ->assertSee('Rp 2.125.000')
            ->assertSee('Realisasi Excel: Rp 2.000.000')
            ->assertViewHas('vehicleCount', 1)
            ->assertViewHas('electronicsCount', 1)
            ->assertViewHas('maintenanceCount', 2)
            ->assertViewHas('totalCost', 2125000.0);

        $admin = EbmdAdmin::create([
            'name' => 'Admin Pemeliharaan',
            'email' => 'ebmd@example.test',
            'password' => Hash::make('strong-password'),
        ]);

        $adminDashboard = $this->actingAs($admin, 'umpeg_admin')
            ->get(route('umpeg.pemeliharaan.admin.dashboard'))
            ->assertOk()
            ->assertSee('Manual 1 · Excel 1')
            ->assertSee('Realisasi Excel: Rp 2.000.000')
            ->assertViewHas('vehicleCount', 1)
            ->assertViewHas('electronicsCount', 1)
            ->assertViewHas('maintenanceCount', 2)
            ->assertViewHas('totalCost', 2125000.0);
    }

    public function test_admin_can_view_imported_maintenance_report_rows_without_showing_other_sheets(): void
    {
        $admin = EbmdAdmin::create([
            'name' => 'Admin Pemeliharaan',
            'email' => 'ebmd@example.test',
            'password' => Hash::make('strong-password'),
        ]);
        $now = now();
        $importId = DB::table('ebmd_maintenance_workbook_imports')->insertGetId([
            'source_filename' => 'laporan.xlsx',
            'source_sha256' => str_repeat('a', 64),
            'sheet_count' => 2,
            'source_row_count' => 2,
            'maintenance_entry_count' => 1,
            'imported_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $maintenanceSheetId = DB::table('ebmd_maintenance_workbook_sheets')->insertGetId([
            'import_id' => $importId,
            'source_sheet_id' => 1,
            'sheet_name' => '09.01',
            'report_type' => 'maintenance',
            'fiscal_year' => 2026,
            'period_label' => 'PER 01 JANUARI 2026 S/D 30 SEPTEMBER 2026',
            'sub_activity_code' => '8.01.01.2.09.01',
            'sub_activity_name' => 'Pemeliharaan kendaraan dinas',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('ebmd_maintenance_workbook_entries')->insert([
            'sheet_id' => $maintenanceSheetId,
            'source_row' => 19,
            'row_type' => 'detail',
            'account_code' => '5.1.02.03',
            'description' => 'Servis kendaraan',
            'asset_name' => 'Mobil Operasional',
            'dpa_amount' => 1000000,
            'realized_amount' => 750000,
            'cells_json' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $archiveSheetId = DB::table('ebmd_maintenance_workbook_sheets')->insertGetId([
            'import_id' => $importId,
            'source_sheet_id' => 2,
            'sheet_name' => '09.07',
            'report_type' => 'other',
            'fiscal_year' => 2024,
            'period_label' => 'PER 01 JANUARI 2024 S/D 30 JUNI 2024',
            'sub_activity_code' => '8.01.02.2.01.0007',
            'sub_activity_name' => 'Kegiatan arsip',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('ebmd_maintenance_workbook_entries')->insert([
            'sheet_id' => $archiveSheetId,
            'source_row' => 19,
            'row_type' => 'detail',
            'description' => 'Arsip non-pemeliharaan',
            'cells_json' => '{}',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->actingAs($admin, 'umpeg_admin')
            ->get(route('umpeg.pemeliharaan.admin.workbook', ['row_type' => 'detail']))
            ->assertOk()
            ->assertSee('Realisasi Pemeliharaan dari Excel')
            ->assertSee('Servis kendaraan')
            ->assertSee('Mobil Operasional')
            ->assertDontSee('Arsip non-pemeliharaan');
    }
}
