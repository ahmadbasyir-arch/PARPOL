<?php

namespace Tests\Feature;

use App\Models\EbmdAsset;
use App\Models\EbmdActivity;
use App\Models\EbmdAssetResponsibility;
use App\Models\EbmdEmployee;
use App\Models\EbmdKirInspection;
use App\Models\EbmdKirInspectionItem;
use App\Models\EbmdRoom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UmpegManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_pages_require_umpeg_authentication(): void
    {
        $this->get(route('umpeg.management.assets'))
            ->assertRedirect(route('umpeg.peminjaman.login'));

        $otherRole = User::factory()->create(['role' => 'parpol']);

        $this->actingAs($otherRole)
            ->get(route('umpeg.management.assets'))
            ->assertForbidden();
    }

    public function test_admin_dashboard_and_all_management_pages_render(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'umpeg_admin']));

        $routes = [
            'umpeg.admin.dashboard',
            'umpeg.management.assets',
            'umpeg.management.employees',
            'umpeg.management.rooms',
            'umpeg.management.placements',
            'umpeg.management.integrity-pacts',
            'umpeg.management.kir',
            'umpeg.management.reports',
            'umpeg.management.activities',
        ];

        foreach ($routes as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_asset_room_and_employee_assignment_are_managed_from_placements(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'umpeg_admin']));

        $this->get(route('umpeg.management.assets'))
            ->assertOk()
            ->assertDontSee('name="room_id"', false);
        $this->get(route('umpeg.management.employees'))
            ->assertOk()
            ->assertDontSee('name="room_id"', false);
        $this->get(route('umpeg.management.placements'))
            ->assertOk()
            ->assertSee('name="room_id"', false)
            ->assertSee('name="employee_id"', false);
    }

    public function test_management_activity_is_recorded_and_only_visible_to_umpeg_roles(): void
    {
        $admin = User::factory()->create(['role' => 'umpeg_admin']);
        $this->actingAs($admin);

        $this->post(route('umpeg.management.assets.store'), [
            'name' => 'Laptop Aktivitas',
            'asset_code' => 'KIB-ACTIVITY-1',
            'category' => 'elektronik',
        ])->assertRedirect();

        $activity = EbmdActivity::where('action', 'asset.created')->firstOrFail();
        $this->assertSame($admin->id, $activity->user_id);
        $this->assertSame('App\\Models\\EbmdAsset', $activity->subject_type);
        $this->assertSame('Menambahkan barang: Laptop Aktivitas (KIB-ACTIVITY-1)', $activity->description);

        $this->from(route('umpeg.management.assets'))
            ->post(route('umpeg.management.assets.store'), [
                'name' => '',
                'category' => 'invalid',
            ])
            ->assertSessionHasErrors(['name', 'category']);

        $this->assertDatabaseCount('ebmd_activities', 1);
        $this->get(route('umpeg.management.activities'))
            ->assertOk()
            ->assertSee($activity->description)
            ->assertSee($admin->name);

        $this->actingAs(User::factory()->create(['role' => 'parpol']))
            ->get(route('umpeg.management.activities'))
            ->assertForbidden();
    }

    public function test_admin_can_place_and_reassign_an_asset_to_an_asn_and_room(): void
    {
        $admin = User::factory()->create(['role' => 'umpeg_admin']);
        $this->actingAs($admin);

        $room = EbmdRoom::create(['code' => 'R-101', 'name' => 'Ruang Rapat']);
        $otherRoom = EbmdRoom::create(['code' => 'R-102', 'name' => 'Ruang Arsip']);
        $employee = EbmdEmployee::create(['employee_number' => '198001010001', 'name' => 'Siti Aminah']);
        $otherEmployee = EbmdEmployee::create(['employee_number' => '198001010002', 'name' => 'Budi Santoso']);
        $asset = EbmdAsset::create([
            'name' => 'Laptop Operasional',
            'asset_code' => 'KIB-TEST-1',
            'category' => 'elektronik',
            'is_active' => true,
        ]);

        $this->post(route('umpeg.management.placements.store'), [
            'asset_id' => $asset->id,
            'employee_id' => $employee->id,
            'room_id' => $room->id,
            'assigned_at' => '2026-12-16',
        ])->assertRedirect();

        $this->assertDatabaseHas('ebmd_asset_responsibilities', [
            'asset_id' => $asset->id,
            'employee_id' => $employee->id,
        ]);
        $this->assertDatabaseHas('ebmd_activities', [
            'action' => 'placement.created',
            'user_id' => $admin->id,
            'subject_id' => $asset->id,
        ]);
        $this->assertSame($room->id, $asset->fresh()->room_id);

        $this->put(route('umpeg.management.assets.update', $asset), [
            'name' => $asset->name,
            'category' => $asset->category,
            'is_active' => true,
            'room_id' => $otherRoom->id,
        ])->assertRedirect();
        $this->assertSame($room->id, $asset->fresh()->room_id);

        $this->post(route('umpeg.management.placements.store'), [
            'asset_id' => $asset->id,
            'employee_id' => $otherEmployee->id,
            'room_id' => $otherRoom->id,
            'assigned_at' => '2026-12-20 00:00:00',
            'notes' => 'Dialihkan',
        ])->assertRedirect();

        $this->assertSame(1, EbmdAssetResponsibility::where('asset_id', $asset->id)->count());
        $this->assertDatabaseHas('ebmd_asset_responsibilities', [
            'asset_id' => $asset->id,
            'employee_id' => $otherEmployee->id,
            'assigned_at' => '2026-12-20 00:00:00',
        ]);
        $this->assertDatabaseHas('ebmd_activities', [
            'action' => 'placement.updated',
            'user_id' => $admin->id,
            'subject_id' => $asset->id,
        ]);
        $this->assertDatabaseHas('ebmd_activities', [
            'action' => 'placement.updated',
            'description' => 'Mengalihkan Laptop Operasional dari Siti Aminah / Ruang Rapat kepada Budi Santoso / Ruang Arsip',
        ]);
        $this->assertSame($otherRoom->id, $asset->fresh()->room_id);
    }

    public function test_kib_b_import_is_idempotent_and_preserves_asset_details(): void
    {
        $headers = [
            'kode_gab', 'nomor', 'kode_rekening', 'nama_barang', 'nomor_register',
            'merk_type', 'ukuran_cc', 'bahan', 'tahun_pembelian', 'nomor_pabrik',
            'nomor_rangka', 'nomor_mesin', 'nomor_polisi', 'bpkb', 'asal_usul',
            'harga_perolehan', 'keterangan', 'kode_lokasi', 'id_pemda', 'kondisi',
            'neraca', 'kd_ka', 'nama_unit', 'nama_sub_unit', 'id_gabungan',
            'nilai_neraca', 'id_jenis', 'kode_ruang', 'tanggal_perolehan',
        ];
        $row = array_fill_keys($headers, '');
        $row['kode_gab'] = '12.25.05.18.01.TEST';
        $row['kode_rekening'] = '02.02.01.01.002';
        $row['nama_barang'] = 'Kendaraan Uji';
        $row['harga_perolehan'] = '1.250.000,00';
        $row['kondisi'] = '1';
        $row['tanggal_perolehan'] = '2025-01-15';

        $path = tempnam(sys_get_temp_dir(), 'umpeg-kib-');
        $handle = fopen($path, 'wb');
        fputcsv($handle, $headers);
        fputcsv($handle, array_values($row));
        fclose($handle);

        try {
            $this->artisan('umpeg:import-kib-b', ['file' => $path])->assertExitCode(0);
            $asset = EbmdAsset::where('asset_code', $row['kode_gab'])->firstOrFail();

            $this->assertSame('kendaraan', $asset->category);
            $this->assertSame('1250000.00', $asset->acquisition_value);
            $this->assertSame('Baik', $asset->condition_status);
            $this->assertSame('2025-01-15', $asset->acquisition_date->toDateString());

            $this->artisan('umpeg:import-kib-b', ['file' => $path])->assertExitCode(0);
            $this->assertDatabaseCount('ebmd_assets', 1);
        } finally {
            if (is_file($path) && ! unlink($path)) {
                throw new \RuntimeException('Temporary test CSV could not be removed.');
            }
        }
    }

    public function test_reports_cover_inventory_employee_room_and_activity_views(): void
    {
        $admin = User::factory()->create(['role' => 'umpeg_admin']);
        $this->actingAs($admin);

        $employee = EbmdEmployee::create(['name' => 'Budi Santoso']);
        $room = EbmdRoom::create(['code' => 'R-REPORT', 'name' => 'Ruang Laporan']);
        $asset = EbmdAsset::create([
            'name' => 'Kamera',
            'asset_code' => 'KIB-REPORT-1',
            'category' => 'elektronik',
            'is_active' => true,
            'room_id' => $room->id,
        ]);
        EbmdAssetResponsibility::create([
            'asset_id' => $asset->id,
            'employee_id' => $employee->id,
            'assigned_at' => '2026-12-16',
        ]);
        $this->post(route('umpeg.management.assets.store'), [
            'name' => 'Barang uji laporan',
            'category' => 'lainnya',
        ])->assertRedirect();

        $this->get(route('umpeg.management.reports', ['type' => 'assets', 'employee_id' => $employee->id]))
            ->assertOk()
            ->assertSee('Kamera')
            ->assertSee('Budi Santoso');
        $this->get(route('umpeg.management.reports', ['type' => 'employees', 'employee_id' => $employee->id]))
            ->assertOk()
            ->assertSee('Kamera');
        $this->get(route('umpeg.management.reports', ['type' => 'rooms', 'room_id' => $room->id]))
            ->assertOk()
            ->assertSee('Ruang Laporan')
            ->assertSee('Kamera');
        $this->get(route('umpeg.management.reports', ['type' => 'activities']))
            ->assertOk()
            ->assertSee('Barang uji laporan');
    }

    public function test_employee_responsibilities_generate_a_printable_integrity_pact(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'umpeg_admin']));

        $employee = EbmdEmployee::create([
            'employee_number' => '198201012025011001',
            'name' => 'Rina Amalia',
            'position' => 'Analis Kepegawaian',
        ]);
        $room = EbmdRoom::create(['code' => 'R-PAKTA', 'name' => 'Ruang Pakta']);
        $asset = EbmdAsset::create([
            'name' => 'Laptop Dinas',
            'asset_code' => 'KIB-PAKTA-1',
            'category' => 'elektronik',
            'brand' => 'Contoh Brand',
            'condition_status' => 'Baik',
            'is_active' => true,
        ]);

        $this->post(route('umpeg.management.placements.store'), [
            'asset_id' => $asset->id,
            'employee_id' => $employee->id,
            'room_id' => $room->id,
            'assigned_at' => '2026-12-16',
        ])->assertRedirect();

        $this->assertDatabaseHas('ebmd_asset_responsibilities', [
            'employee_id' => $employee->id,
            'asset_id' => $asset->id,
        ]);

        $this->get(route('umpeg.management.integrity-pacts.show', $employee))
            ->assertOk()
            ->assertSee('Rina Amalia')
            ->assertSee('198201012025011001')
            ->assertSee('Laptop Dinas')
            ->assertSee('Contoh Brand');

        $otherEmployee = EbmdEmployee::create(['name' => 'Pegawai Lain']);
        $otherRoom = EbmdRoom::create(['code' => 'R-PAKTA2', 'name' => 'Ruang Baru']);
        $this->post(route('umpeg.management.placements.store'), [
            'asset_id' => $asset->id,
            'employee_id' => $otherEmployee->id,
            'room_id' => $otherRoom->id,
            'assigned_at' => '2026-12-20',
        ])->assertRedirect();

        $this->assertDatabaseHas('ebmd_asset_responsibilities', [
            'employee_id' => $otherEmployee->id,
            'asset_id' => $asset->id,
        ]);
    }

    public function test_kir_captures_room_assets_and_saves_check_results(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'umpeg_admin']));

        $room = EbmdRoom::create([
            'code' => 'R-205',
            'name' => 'Ruang Arsip',
            'building' => 'Gedung Utama',
        ]);
        $asset = EbmdAsset::create([
            'name' => 'Lemari Arsip',
            'asset_code' => 'KIB-KIR-1',
            'category' => 'lainnya',
            'condition_status' => 'Baik',
            'room_id' => $room->id,
            'is_active' => true,
        ]);
        EbmdAsset::create([
            'name' => 'Barang Nonaktif',
            'asset_code' => 'KIB-KIR-2',
            'category' => 'lainnya',
            'room_id' => $room->id,
            'is_active' => false,
        ]);

        $this->post(route('umpeg.management.kir.store'), [
            'room_id' => $room->id,
            'inspection_date' => '2026-12-16',
            'notes' => 'Pemeriksaan semesteran',
        ])->assertRedirect();

        $inspection = EbmdKirInspection::with('items')->firstOrFail();
        $this->assertSame(1, $inspection->items->count());
        $this->assertSame($asset->id, $inspection->items->first()->asset_id);

        $item = $inspection->items->first();
        $this->get(route('umpeg.management.kir.show', $inspection))
            ->assertOk()
            ->assertSee('Ruang Arsip')
            ->assertSee('Lemari Arsip');

        $this->put(route('umpeg.management.kir.update', $inspection), [
            'notes' => 'Barang sudah dicek.',
            'items' => [
                [
                    'id' => $item->id,
                    'is_checked' => '1',
                    'is_found' => '1',
                    'condition_after' => 'Baik',
                    'notes' => 'Kondisi baik',
                ],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('ebmd_kir_inspection_items', [
            'id' => $item->id,
            'is_checked' => true,
            'is_found' => true,
            'condition_after' => 'Baik',
            'notes' => 'Kondisi baik',
        ]);
        $this->assertSame('Barang sudah dicek.', $inspection->fresh()->notes);
    }

    public function test_kir_cannot_be_created_without_room_assets_or_updated_with_foreign_items(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'umpeg_admin']));
        $room = EbmdRoom::create(['code' => 'R-EMPTY', 'name' => 'Ruangan Kosong']);

        $this->from(route('umpeg.management.kir'))
            ->post(route('umpeg.management.kir.store'), [
                'room_id' => $room->id,
                'inspection_date' => '2026-12-16',
            ])
            ->assertRedirect(route('umpeg.management.kir'))
            ->assertSessionHasErrors('room_id');

        $inspection = EbmdKirInspection::create([
            'document_number' => 'KIR-FOREIGN-ITEM',
            'room_id' => $room->id,
            'inspection_date' => '2026-12-16',
        ]);
        $foreignInspection = EbmdKirInspection::create([
            'document_number' => 'KIR-OTHER-ITEM',
            'room_id' => $room->id,
            'inspection_date' => '2026-12-16',
        ]);
        $foreignItem = EbmdKirInspectionItem::create([
            'inspection_id' => $foreignInspection->id,
            'asset_name' => 'Barang milik dokumen lain',
        ]);
        EbmdKirInspectionItem::create([
            'inspection_id' => $inspection->id,
            'asset_name' => 'Barang inspeksi',
        ]);

        $ownItem = $inspection->items()->firstOrFail();
        $this->put(route('umpeg.management.kir.update', $inspection), [
            'items' => [
                [
                    'id' => $ownItem->id,
                    'is_checked' => '1',
                ],
                [
                    'id' => $foreignItem->id,
                    'is_checked' => '1',
                ],
            ],
        ])->assertSessionHasErrors('items.1.id');
    }
}
