<?php

namespace Tests\Feature;

use App\Models\EbmdAsset;
use App\Models\EbmdDocument;
use App\Models\EbmdEmployee;
use App\Models\EbmdLoan;
use App\Models\EbmdRoom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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
            'umpeg.management.loans',
            'umpeg.management.documents',
            'umpeg.management.reports',
        ];

        foreach ($routes as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_admin_can_manage_rooms_employees_and_loans_without_double_booking(): void
    {
        $admin = User::factory()->create(['role' => 'umpeg_admin']);
        $this->actingAs($admin);

        $this->post(route('umpeg.management.rooms.store'), [
            'code' => 'R-101',
            'name' => 'Ruang Rapat',
        ])->assertRedirect();
        $room = EbmdRoom::where('code', 'R-101')->firstOrFail();

        $this->post(route('umpeg.management.employees.store'), [
            'employee_number' => '198001010001',
            'name' => 'Siti Aminah',
            'room_id' => $room->id,
        ])->assertRedirect();
        $employee = EbmdEmployee::where('employee_number', '198001010001')->firstOrFail();

        $asset = EbmdAsset::create([
            'name' => 'Laptop Operasional',
            'asset_code' => 'KIB-TEST-1',
            'category' => 'elektronik',
            'is_active' => true,
        ]);

        $loanData = [
            'employee_id' => $employee->id,
            'asset_id' => $asset->id,
            'borrowed_at' => today()->toDateString(),
            'due_at' => today()->addDays(3)->toDateString(),
            'purpose' => 'Kegiatan dinas',
        ];

        $this->post(route('umpeg.management.loans.store'), $loanData)->assertRedirect();
        $loan = EbmdLoan::firstOrFail();

        $this->post(route('umpeg.management.loans.store'), $loanData)
            ->assertSessionHasErrors('asset_id');

        $this->patch(route('umpeg.management.loans.return', $loan))->assertRedirect();
        $this->assertDatabaseHas('ebmd_loans', [
            'id' => $loan->id,
            'status' => 'dikembalikan',
        ]);

        $this->post(route('umpeg.management.loans.store'), $loanData)->assertRedirect();
        $this->assertDatabaseCount('ebmd_loans', 2);
    }

    public function test_documents_are_uploaded_privately_downloaded_and_removed(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'umpeg_admin']);
        $this->actingAs($admin);

        $asset = EbmdAsset::create([
            'name' => 'Proyektor',
            'asset_code' => 'KIB-DOC-1',
            'category' => 'elektronik',
            'is_active' => true,
        ]);

        $this->post(route('umpeg.management.documents.store'), [
            'title' => 'Berita Acara',
            'document_type' => 'Berita Acara',
            'asset_id' => $asset->id,
            'file' => UploadedFile::fake()->create('berita-acara.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $document = EbmdDocument::firstOrFail();
        Storage::disk('local')->assertExists($document->file_path);
        $this->get(route('umpeg.management.documents.download', $document))->assertOk();

        $this->delete(route('umpeg.management.documents.destroy', $document))->assertRedirect();
        $this->assertDatabaseMissing('ebmd_documents', ['id' => $document->id]);
        Storage::disk('local')->assertMissing($document->file_path);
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

    public function test_reports_can_be_filtered_by_date(): void
    {
        $admin = User::factory()->create(['role' => 'umpeg_admin']);
        $this->actingAs($admin);

        $employee = EbmdEmployee::create(['name' => 'Budi']);
        $asset = EbmdAsset::create([
            'name' => 'Kamera',
            'asset_code' => 'KIB-REPORT-1',
            'category' => 'elektronik',
            'is_active' => true,
        ]);
        EbmdLoan::create([
            'employee_id' => $employee->id,
            'asset_id' => $asset->id,
            'borrowed_at' => '2025-01-10',
            'due_at' => '2025-01-12',
            'purpose' => 'Dokumentasi kegiatan',
            'status' => 'dikembalikan',
        ]);

        $this->get(route('umpeg.management.reports', ['from' => '2025-01-01', 'to' => '2025-01-31']))
            ->assertOk()
            ->assertSee('Dokumentasi kegiatan');

        $this->get(route('umpeg.management.reports', ['from' => '2025-02-01', 'to' => '2025-02-28']))
            ->assertOk()
            ->assertDontSee('Dokumentasi kegiatan');
    }
}
