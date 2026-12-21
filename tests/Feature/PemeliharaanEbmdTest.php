<?php

namespace Tests\Feature;

use App\Models\EbmdAdmin;
use App\Models\EbmdAsset;
use App\Models\EbmdBkuTransaction;
use App\Models\EbmdFuelLog;
use App\Models\EbmdMaintenance;
use App\Models\EbmdVehicleTax;
use App\Models\User;
use App\Services\EbmdReceiptDataExtractor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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
            'account_code' => '5.1.02.01.01',
            'quantity' => 2,
            'unit_price' => 62500,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ebmd_maintenances', [
            'asset_id' => $asset->id,
            'cost' => 125000,
            'payment_status' => 'lunas',
            'account_code' => '5.1.02.01.01',
            'quantity' => 2,
            'unit_price' => 62500,
        ]);

        $this->get(route('umpeg.pemeliharaan.admin.dashboard'))
            ->assertOk()
            ->assertSee('Kendaraan Dinas')
            ->assertSee('OCR lokal memerlukan Tesseract dan Poppler')
            ->assertSee('Rp 125.000')
            ->assertSee('Kode rekening')
            ->assertSee('Banyaknya')
            ->assertSee('Harga satuan (Rp)')
            ->assertSee('5.1.02.01.01')
            ->assertSee('Hapus aset ini?')
            ->assertSee('Hapus riwayat pemeliharaan ini?');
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
            ->assertSee('Administrasi BKU dan Kwitansi')
            ->assertSee('Hapus catatan BBM ini?')
            ->assertSee('Hapus catatan pajak ini?')
            ->assertSee('Hapus transaksi BKU ini?');
    }

    public function test_admin_can_delete_fuel_tax_and_bku_records_with_their_receipts(): void
    {
        Storage::fake('local');
        $admin = EbmdAdmin::create([
            'name' => 'Admin Pemeliharaan',
            'email' => 'ebmd@example.test',
            'password' => Hash::make('strong-password'),
        ]);
        $asset = EbmdAsset::create([
            'name' => 'Mobil Operasional',
            'category' => 'kendaraan',
            'tax_due_date' => '2026-12-30',
        ]);
        $fuelReceipt = UploadedFile::fake()->create('bbm.pdf', 10)->store('ebmd/receipts', 'local');
        $taxReceipt = UploadedFile::fake()->create('pajak.pdf', 10)->store('ebmd/receipts', 'local');
        $bkuReceipt = UploadedFile::fake()->create('bku.pdf', 10)->store('ebmd/receipts', 'local');
        $fuel = EbmdFuelLog::create([
            'asset_id' => $asset->id,
            'filled_at' => today(),
            'fuel_type' => 'Pertalite',
            'liters' => 20,
            'cost' => 200000,
            'payment_status' => 'lunas',
            'receipt_path' => $fuelReceipt,
        ]);
        $tax = EbmdVehicleTax::create([
            'asset_id' => $asset->id,
            'tax_type' => 'PKB',
            'due_date' => '2026-12-30',
            'amount' => 1500000,
            'payment_status' => 'belum_dibayar',
            'receipt_path' => $taxReceipt,
        ]);
        $bku = EbmdBkuTransaction::create([
            'bku_number' => 'BKU-DELETE-001',
            'transaction_date' => today(),
            'description' => 'Pengeluaran pemeliharaan',
            'expense_category' => 'pemeliharaan',
            'asset_id' => $asset->id,
            'amount' => 150000,
            'payment_status' => 'lunas',
            'receipt_path' => $bkuReceipt,
        ]);

        $this->actingAs($admin, 'umpeg_admin')
            ->delete(route('umpeg.pemeliharaan.admin.fuel.destroy', $fuel))
            ->assertRedirect()
            ->assertSessionHas('success', 'Catatan BBM berhasil dihapus.');
        $this->delete(route('umpeg.pemeliharaan.admin.taxes.destroy', $tax))
            ->assertRedirect()
            ->assertSessionHas('success', 'Catatan pajak kendaraan berhasil dihapus.');
        $this->delete(route('umpeg.pemeliharaan.admin.bku.destroy', $bku))
            ->assertRedirect()
            ->assertSessionHas('success', 'Transaksi BKU berhasil dihapus.');

        $this->assertDatabaseMissing('ebmd_fuel_logs', ['id' => $fuel->id]);
        $this->assertDatabaseMissing('ebmd_vehicle_taxes', ['id' => $tax->id]);
        $this->assertDatabaseMissing('ebmd_bku_transactions', ['id' => $bku->id]);
        Storage::disk('local')->assertMissing($fuelReceipt);
        Storage::disk('local')->assertMissing($taxReceipt);
        Storage::disk('local')->assertMissing($bkuReceipt);
        $this->assertNull($asset->fresh()->tax_due_date);
    }

    public function test_admin_can_delete_unused_asset_but_cannot_delete_asset_with_related_history(): void
    {
        $admin = EbmdAdmin::create([
            'name' => 'Admin Pemeliharaan',
            'email' => 'ebmd@example.test',
            'password' => Hash::make('strong-password'),
        ]);
        $unusedAsset = EbmdAsset::create(['name' => 'Aset Salah', 'category' => 'elektronik']);
        $usedAsset = EbmdAsset::create(['name' => 'Printer Aktif', 'category' => 'elektronik']);
        $maintenance = EbmdMaintenance::create([
            'asset_id' => $usedAsset->id,
            'description' => 'Perbaikan printer',
            'reported_at' => today(),
            'status' => 'selesai',
            'cost' => 50000,
            'payment_status' => 'belum_dibayar',
        ]);

        $this->actingAs($admin, 'umpeg_admin')
            ->delete(route('umpeg.pemeliharaan.admin.assets.destroy', $unusedAsset))
            ->assertRedirect()
            ->assertSessionHas('success', 'Data aset berhasil dihapus.');

        $this->delete(route('umpeg.pemeliharaan.admin.assets.destroy', $usedAsset))
            ->assertRedirect()
            ->assertSessionHasErrors('asset');

        $this->assertDatabaseMissing('ebmd_assets', ['id' => $unusedAsset->id]);
        $this->assertDatabaseHas('ebmd_assets', ['id' => $usedAsset->id]);
        $this->assertDatabaseHas('ebmd_maintenances', ['id' => $maintenance->id]);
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

    public function test_admin_can_delete_maintenance_record_and_its_receipt(): void
    {
        Storage::fake('local');
        $admin = EbmdAdmin::create([
            'name' => 'Admin Pemeliharaan',
            'email' => 'ebmd@example.test',
            'password' => Hash::make('strong-password'),
        ]);
        $receiptPath = UploadedFile::fake()->create('kwitansi.pdf', 20, 'application/pdf')
            ->store('ebmd/receipts', 'local');
        $maintenance = EbmdMaintenance::create([
            'description' => 'Perbaikan printer',
            'reported_at' => today(),
            'status' => 'selesai',
            'cost' => 100000,
            'payment_status' => 'lunas',
            'receipt_path' => $receiptPath,
        ]);

        $this->actingAs($admin, 'umpeg_admin')
            ->delete(route('umpeg.pemeliharaan.admin.records.destroy', $maintenance))
            ->assertRedirect()
            ->assertSessionHas('success', 'Riwayat pemeliharaan berhasil dihapus.');

        $this->assertDatabaseMissing('ebmd_maintenances', ['id' => $maintenance->id]);
        Storage::disk('local')->assertMissing($receiptPath);
    }

    public function test_admin_can_extract_editable_fields_from_text_based_receipt_pdfs(): void
    {
        $admin = EbmdAdmin::create([
            'name' => 'Admin Pemeliharaan',
            'email' => 'ebmd@example.test',
            'password' => Hash::make('strong-password'),
        ]);
        $this->actingAs($admin, 'umpeg_admin');

        $pdf = $this->textPdf([
            'Tanggal Order: 21-12-2026',
            'Untuk Pembayaran: Penggantian oli',
            'Nama Produk: Toner Printer',
            'Kode Rekening: 5.1.02.01.01',
            'Banyaknya: 2',
            'Harga: Rp 500.000',
            'TOTAL: Rp 1 000 000',
            'JUMLAH: Rp 1.000.000',
            'Tanggal pengisian: 21-12-2026',
            'Jenis BBM: Pertalite',
            'Jumlah liter: 20,5',
            'Tanggal jatuh tempo: 21 Desember 2026',
            'Tanggal pembayaran: 20-12-2026',
            'Jenis pajak: PKB',
            'Tanggal transaksi: 21-12-2026',
            'Uraian pengeluaran: Pembelian BBM',
            'Kategori pengeluaran: BBM',
            'NO. BK. UMUM: BK-UMUM-0559',
            'NOMOR NOTA: NOTA-0559',
            'Nomor polisi: DA1234AB',
            'Total biaya: Rp 1 250 000',
            'Nominal pajak: Rp 1.250.000',
            'Nominal: Rp 1.250.000',
        ]);

        $expected = [
            'maintenance' => [
                'reported_at' => '2026-12-21',
                'description' => 'Penggantian oli',
                'cost' => '1000000',
                'item_name' => 'Toner Printer',
                'account_code' => '5.1.02.01.01',
                'quantity' => '2',
                'unit_price' => '500000',
                'receipt_number' => 'NOTA-0559',
                'bku_number' => 'BK-UMUM-0559',
            ],
            'fuel' => [
                'filled_at' => '2026-12-21',
                'fuel_type' => 'Pertalite',
                'liters' => '20.5',
                'cost' => '1000000',
                'asset_reference' => 'DA1234AB',
            ],
            'tax' => [
                'due_date' => '2026-12-21',
                'paid_at' => '2026-12-20',
                'tax_type' => 'PKB',
                'amount' => '1000000',
            ],
            'bku' => [
                'transaction_date' => '2026-12-21',
                'description' => 'Pembelian BBM',
                'expense_category' => 'bbm',
                'amount' => '1000000',
            ],
        ];

        foreach ($expected as $type => $fields) {
            $response = $this->postJson(route('umpeg.pemeliharaan.admin.receipts.parse'), [
                'type' => $type,
                'receipt' => UploadedFile::fake()->createWithContent('kwitansi.pdf', $pdf),
            ])->assertOk();

            foreach ($fields as $field => $value) {
                $response->assertJsonPath('data.'.$field, $value);
            }
        }

    }

    public function test_maintenance_extraction_handles_ocr_table_rows_and_inline_labels(): void
    {
        $text = implode("\n", [
            'TAHUN ANGGARAN : 2026 NO. BK. UMUM : 0603/UMPEG/26',
            'KODE REKENING : 5.1.02.03.002.00036 Asli I - II - III - IV',
            'Nomor Nota : INV-1793691067 Tanggal sai. terima',
            'Tanggal Order : 04 November 2026 pekerjaan',
            'Oli Top 1 Zenzation 3 Botol Rp170.000 Rp510.000',
            'TOTAL HARGA Rp510.000',
        ]);

        $data = app(EbmdReceiptDataExtractor::class)->extractText($text, 'maintenance');

        $this->assertSame('0603/UMPEG/26', $data['bku_number']);
        $this->assertSame('5.1.02.03.002.00036', $data['account_code']);
        $this->assertSame('INV-1793691067', $data['receipt_number']);
        $this->assertSame('2026-11-04', $data['reported_at']);
        $this->assertSame('Oli Top 1 Zenzation', $data['item_name']);
        $this->assertSame('3', $data['quantity']);
        $this->assertSame('170000', $data['unit_price']);
        $this->assertSame('510000', $data['cost']);
    }

    public function test_scanned_pdf_reports_when_poppler_is_not_configured(): void
    {
        config(['ebmd_ocr.pdftoppm_binary' => 'missing-pdftoppm-test']);

        $admin = EbmdAdmin::create([
            'name' => 'Admin Pemeliharaan',
            'email' => 'ebmd@example.test',
            'password' => Hash::make('strong-password'),
        ]);
        $this->actingAs($admin, 'umpeg_admin');

        $this->postJson(route('umpeg.pemeliharaan.admin.receipts.parse'), [
            'type' => 'fuel',
            'receipt' => UploadedFile::fake()->createWithContent('scan.pdf', $this->textPdf([])),
        ])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Poppler belum terpasang atau pdftoppm tidak ditemukan. Periksa EBMD_PDFTOPPM_BINARY di file .env.');
    }

    private function textPdf(array $lines): string
    {
        $content = "BT\n/F1 12 Tf\n50 750 Td\n";
        foreach ($lines as $index => $line) {
            if ($index > 0) {
                $content .= "0 -18 Td\n";
            }
            $content .= '('.str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line).") Tj\n";
        }
        $content .= "ET\n";

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length '.strlen($content)." >>\nstream\n".$content.'endstream',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n".$object."\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= str_pad((string) $offset, 10, '0', STR_PAD_LEFT)." 00000 n \n";
        }
        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n".$xrefOffset."\n%%EOF";

        return $pdf;
    }
}
