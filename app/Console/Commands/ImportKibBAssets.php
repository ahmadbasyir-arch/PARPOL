<?php

namespace App\Console\Commands;

use App\Models\EbmdAsset;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ImportKibBAssets extends Command
{
    protected $signature = 'umpeg:import-kib-b {file? : CSV exported from the KIB-B 2025 workbook}';

    protected $description = 'Import or update UMPEG assets from the KIB-B 2025 inventory';

    private const DEFAULT_FILE = 'database/data/kib-b-2025.csv';

    public function handle(): int
    {
        $path = $this->argument('file') ?? base_path(self::DEFAULT_FILE);

        if (! is_file($path) || ! is_readable($path)) {
            $this->error("File CSV tidak ditemukan atau tidak dapat dibaca: {$path}");

            return self::FAILURE;
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            $this->error("File CSV gagal dibuka: {$path}");

            return self::FAILURE;
        }

        $headerLine = fgets($handle);
        $headerLine = is_string($headerLine)
            ? preg_replace('/^\xEF\xBB\xBF/', '', $headerLine)
            : false;
        $header = is_string($headerLine) ? str_getcsv($headerLine, ',', '"', '\\') : false;

        if (! is_array($header) || ! in_array('kode_gab', array_map($this->clean(...), $header), true)) {
            fclose($handle);
            $this->error('Format CSV tidak dikenali. Pastikan file berasal dari sheet KIB-B.');

            return self::FAILURE;
        }

        $header = array_map(fn ($column) => $this->clean($column) ?? '', $header);
        $assets = [];
        $rowNumber = 1;

        while (($row = fgetcsv($handle, null, ',', '"', '\\')) !== false) {
            $rowNumber++;
            $data = array_combine($header, $row);

            if ($data === false) {
                fclose($handle);
                $this->error("Jumlah kolom tidak sesuai pada baris CSV {$rowNumber}.");

                return self::FAILURE;
            }

            $assetCode = $this->clean($data['kode_gab'] ?? null);
            $name = $this->clean($data['nama_barang'] ?? null);

            if ($assetCode === null || $name === null) {
                continue;
            }

            $assets[] = [
                'asset_code' => $assetCode,
                'name' => $name,
                'inventory_number' => $this->clean($data['nomor'] ?? null),
                'account_code' => $this->clean($data['kode_rekening'] ?? null),
                'register_number' => $this->clean($data['nomor_register'] ?? null),
                'category' => $this->categoryFor($name, $data['kode_rekening'] ?? ''),
                'brand' => $this->clean($data['merk_type'] ?? null),
                'size' => $this->clean($data['ukuran_cc'] ?? null),
                'material' => $this->clean($data['bahan'] ?? null),
                'purchase_year' => $this->year($data['tahun_pembelian'] ?? null),
                'factory_number' => $this->clean($data['nomor_pabrik'] ?? null),
                'chassis_number' => $this->clean($data['nomor_rangka'] ?? null),
                'engine_number' => $this->clean($data['nomor_mesin'] ?? null),
                'plate_number' => $this->clean($data['nomor_polisi'] ?? null),
                'bpkb_number' => $this->clean($data['bpkb'] ?? null),
                'origin' => $this->clean($data['asal_usul'] ?? null),
                'acquisition_value' => $this->amount($data['harga_perolehan'] ?? null),
                'notes' => $this->clean($data['keterangan'] ?? null),
                'location_code' => $this->clean($data['kode_lokasi'] ?? null),
                'pemda_id' => $this->clean($data['id_pemda'] ?? null),
                'condition_status' => $this->condition($data['kondisi'] ?? null),
                'balance_status' => $this->clean($data['neraca'] ?? null),
                'asset_type_code' => $this->clean($data['kd_ka'] ?? null),
                'unit_name' => $this->clean($data['nama_unit'] ?? null),
                'sub_unit_name' => $this->clean($data['nama_sub_unit'] ?? null),
                'combined_id' => $this->clean($data['id_gabungan'] ?? null),
                'balance_value' => $this->amount($data['nilai_neraca'] ?? null),
                'type_id' => $this->clean($data['id_jenis'] ?? null),
                'room_code' => $this->clean($data['kode_ruang'] ?? null),
                'acquisition_date' => $this->date($data['tanggal_perolehan'] ?? null),
                'location' => $this->clean($data['nama_sub_unit'] ?? null)
                    ?? $this->clean($data['nama_unit'] ?? null),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        fclose($handle);

        if ($assets === []) {
            $this->error('File tidak memiliki baris aset yang dapat diimpor.');

            return self::FAILURE;
        }

        $codes = array_column($assets, 'asset_code');
        if (count($codes) !== count(array_unique($codes))) {
            $this->error('Kode Gabungan duplikat ditemukan; data tidak diimpor.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($assets): void {
            foreach (array_chunk($assets, 100) as $chunk) {
                EbmdAsset::upsert(
                    $chunk,
                    ['asset_code'],
                    array_values(array_diff(array_keys($chunk[0]), [
                        'asset_code',
                        'created_at',
                    ])),
                );
            }
        });

        $this->info(count($assets).' data aset berhasil diimpor atau diperbarui.');

        return self::SUCCESS;
    }

    private function clean(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim(str_replace("\xEF\xBB\xBF", '', (string) $value));

        return $value === '' || $value === '-' ? null : $value;
    }

    private function categoryFor(string $name, string $accountCode): string
    {
        $name = mb_strtolower($name);
        $accountCode = trim($accountCode);

        if (preg_match('/kendaraan|mobil|jeep|bus|sepeda motor|motor tempel|ambulans|truk|minibus/', $name)) {
            return 'kendaraan';
        }

        if (preg_match('/komputer|laptop|notebook|printer|scanner|televisi|kamera|proyektor|radio komunikasi/', $name)) {
            return 'elektronik';
        }

        if (str_starts_with($accountCode, '02.02')) {
            return 'kendaraan';
        }

        return 'lainnya';
    }

    private function year(?string $value): ?int
    {
        $value = $this->clean($value);

        if ($value === null || ! ctype_digit($value)) {
            return null;
        }

        $year = (int) $value;

        return $year >= 1900 && $year <= 2200 ? $year : null;
    }

    private function condition(?string $value): ?string
    {
        return match ($this->clean($value)) {
            '1' => 'Baik',
            '2' => 'Rusak Ringan',
            '3' => 'Rusak Berat',
            default => $this->clean($value),
        };
    }

    private function amount(?string $value): ?string
    {
        $value = $this->clean($value);

        if ($value === null) {
            return null;
        }

        $value = preg_replace('/[^0-9,.-]/', '', $value);

        if ($value === '' || $value === '-') {
            return null;
        }

        if (str_contains($value, ',') && str_contains($value, '.')) {
            $value = str_replace('.', '', $value);
            $value = str_replace(',', '.', $value);
        } elseif (str_contains($value, ',')) {
            $value = str_replace(',', '.', $value);
        }

        if (! is_numeric($value)) {
            throw new RuntimeException("Nilai aset tidak valid di CSV: {$value}");
        }

        return number_format((float) $value, 2, '.', '');
    }

    private function date(?string $value): ?string
    {
        $value = $this->clean($value);

        if ($value === null) {
            return null;
        }

        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        if (! $date || $date->format('Y-m-d') !== $value) {
            throw new RuntimeException("Tanggal perolehan tidak valid di CSV: {$value}");
        }

        return $value;
    }
}
