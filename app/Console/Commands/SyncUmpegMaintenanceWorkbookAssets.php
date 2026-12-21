<?php

namespace App\Console\Commands;

use App\Models\EbmdAsset;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncUmpegMaintenanceWorkbookAssets extends Command
{
    protected $signature = 'umpeg:sync-maintenance-workbook-assets';

    protected $description = 'Add identifiable assets from imported UMPEG maintenance workbooks';

    public function handle(): int
    {
        $entries = DB::table('ebmd_maintenance_workbook_entries as entries')
            ->join('ebmd_maintenance_workbook_sheets as sheets', 'sheets.id', '=', 'entries.sheet_id')
            ->where('sheets.report_type', 'maintenance')
            ->whereNotNull('entries.asset_name')
            ->orderBy('sheets.sheet_name')
            ->orderBy('entries.source_row')
            ->get([
                'sheets.sub_activity_code',
                'entries.asset_name',
                'entries.asset_location',
                'entries.asset_brand',
                'entries.asset_specification',
            ]);

        if ($entries->isEmpty()) {
            $this->error('Belum ada data aset dari workbook pemeliharaan yang dapat diproses.');

            return self::FAILURE;
        }

        $assets = [];

        foreach ($entries as $entry) {
            $assetName = $this->clean($entry->asset_name);

            if ($assetName === null) {
                continue;
            }

            $subActivity = (string) $entry->sub_activity_code;
            $brand = $this->clean($entry->asset_brand);
            $model = $this->clean($entry->asset_specification);
            $location = $this->clean($entry->asset_location);

            if (in_array($subActivity, ['8.01.01.2.09.01', '8.01.01.2.09.02'], true)) {
                if (! preg_match('/^[A-Z]{1,2}\s*\d{1,4}\s*[A-Z]{1,3}$/i', $assetName)) {
                    continue;
                }

                $plateNumber = strtoupper(preg_replace('/\s+/', ' ', $assetName));
                $category = 'kendaraan';
                $vehicleType = $subActivity === '8.01.01.2.09.01' ? 'kaban' : 'operasional';
                $name = trim(implode(' ', array_filter([$brand, $model]))) ?: $plateNumber;
                $identity = $plateNumber;
            } elseif ($subActivity === '8.01.01.2.09.06') {
                $description = mb_strtolower(implode(' ', array_filter([$assetName, $brand, $model])));
                $category = preg_match('/\b(ac|komputer|printer|laptop|monitor|scanner|server|televisi|proyektor)\b/u', $description)
                    ? 'elektronik'
                    : 'lainnya';
                $vehicleType = null;
                $plateNumber = null;
                $name = $assetName;
                $identity = $assetName;
            } else {
                continue;
            }

            $key = $this->identityKey($category, $identity);

            if (! isset($assets[$key])) {
                $assets[$key] = [
                    'name' => $name,
                    'category' => $category,
                    'location' => $location,
                    'vehicle_type' => $vehicleType,
                    'plate_number' => $plateNumber,
                    'brand' => $brand,
                    'model' => $model,
                ];
            }
        }

        if ($assets === []) {
            $this->error('Tidak ada aset fisik yang dapat diidentifikasi dari workbook.');

            return self::FAILURE;
        }

        $created = 0;
        $existing = 0;

        DB::transaction(function () use ($assets, &$created, &$existing): void {
            $knownAssets = EbmdAsset::query()->get(['name', 'category', 'plate_number']);
            $knownKeys = [];

            foreach ($knownAssets as $asset) {
                $identity = $asset->category === 'kendaraan' && $asset->plate_number
                    ? $asset->plate_number
                    : $asset->name;
                $knownKeys[$this->identityKey($asset->category, $identity)] = true;
            }

            foreach ($assets as $key => $asset) {
                if (isset($knownKeys[$key])) {
                    $existing++;

                    continue;
                }

                EbmdAsset::create($asset);
                $knownKeys[$key] = true;
                $created++;
            }
        });

        $this->info("Sinkronisasi selesai: {$created} aset ditambahkan, {$existing} aset sudah ada.");

        return self::SUCCESS;
    }

    private function clean(?string $value): ?string
    {
        $value = preg_replace('/\s+/u', ' ', trim((string) $value));

        return $value === '' || $value === '-' ? null : $value;
    }

    private function identityKey(string $category, string $identity): string
    {
        $normalized = mb_strtolower(preg_replace('/[^[:alnum:]]/u', '', $identity));

        if ($category === 'elektronik' && in_array($normalized, ['print', 'printer'], true)) {
            $normalized = 'printer';
        }

        return $category.'|'.$normalized;
    }
}
