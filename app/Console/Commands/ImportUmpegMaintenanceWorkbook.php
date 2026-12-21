<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDO;

class ImportUmpegMaintenanceWorkbook extends Command
{
    protected $signature = 'umpeg:import-maintenance-workbook {database? : Converted SQLite workbook file}';

    protected $description = 'Import a converted UMPEG maintenance workbook database into the application';

    public function handle(): int
    {
        $path = $this->argument('database') ?? database_path('umpeg_pemeliharaan_workbook.sqlite');

        if (! is_file($path) || ! is_readable($path)) {
            $this->error("Database workbook tidak ditemukan atau tidak dapat dibaca: {$path}");

            return self::FAILURE;
        }

        $source = new PDO('sqlite:'.$path, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $integrity = $source->query('PRAGMA integrity_check')->fetchColumn();

        if ($integrity !== 'ok') {
            $this->error("Database workbook tidak valid: {$integrity}");

            return self::FAILURE;
        }

        $workbook = $source->query('SELECT source_filename, sha256 FROM source_workbooks ORDER BY id LIMIT 1')->fetch();

        if (! $workbook || ! preg_match('/^[a-f0-9]{64}$/', $workbook['sha256'])) {
            $this->error('Metadata workbook atau checksum SHA-256 tidak valid.');

            return self::FAILURE;
        }

        $existingImport = DB::table('ebmd_maintenance_workbook_imports')
            ->where('source_sha256', $workbook['sha256'])
            ->first();

        if ($existingImport) {
            $this->error("Workbook ini sudah pernah diimpor (ID {$existingImport->id}); tidak ada data yang ditambahkan.");

            return self::FAILURE;
        }

        $sourceSheets = $source->query('SELECT * FROM report_sheets ORDER BY id')->fetchAll();
        $sourceRowCount = (int) $source->query('SELECT COUNT(*) FROM source_rows')->fetchColumn();
        $entryCount = (int) $source->query('SELECT COUNT(*) FROM maintenance_entries')->fetchColumn();

        if ($sourceSheets === [] || $sourceRowCount === 0 || $entryCount === 0) {
            $this->error('Workbook tidak memiliki sheet atau baris data yang dapat diimpor.');

            return self::FAILURE;
        }

        $now = now();

        $importId = DB::transaction(function () use ($source, $workbook, $sourceSheets, $sourceRowCount, $entryCount, $now): int {
            $importId = DB::table('ebmd_maintenance_workbook_imports')->insertGetId([
                'source_filename' => $workbook['source_filename'],
                'source_sha256' => $workbook['sha256'],
                'sheet_count' => count($sourceSheets),
                'source_row_count' => $sourceRowCount,
                'maintenance_entry_count' => $entryCount,
                'imported_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $sheetIds = [];

            foreach ($sourceSheets as $sheet) {
                $targetSheetId = DB::table('ebmd_maintenance_workbook_sheets')->insertGetId([
                    'import_id' => $importId,
                    'source_sheet_id' => $sheet['id'],
                    'sheet_name' => $sheet['sheet_name'],
                    'report_type' => $sheet['report_type'],
                    'fiscal_year' => $sheet['fiscal_year'],
                    'period_label' => $sheet['period_label'],
                    'program_code' => $sheet['program_code'],
                    'program_name' => $sheet['program_name'],
                    'activity_code' => $sheet['activity_code'],
                    'activity_name' => $sheet['activity_name'],
                    'sub_activity_code' => $sheet['sub_activity_code'],
                    'sub_activity_name' => $sheet['sub_activity_name'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $sheetIds[$sheet['id']] = $targetSheetId;

                $rows = $source->prepare('SELECT row_number, cells_json, formulas_json FROM source_rows WHERE sheet_id = ? ORDER BY row_number');
                $rows->execute([$sheet['id']]);

                foreach ($rows as $row) {
                    DB::table('ebmd_maintenance_workbook_source_rows')->insert([
                        'sheet_id' => $targetSheetId,
                        'row_number' => $row['row_number'],
                        'cells_json' => $row['cells_json'],
                        'formulas_json' => $row['formulas_json'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                $entries = $source->prepare('SELECT * FROM maintenance_entries WHERE sheet_id = ? ORDER BY source_row');
                $entries->execute([$sheet['id']]);

                foreach ($entries as $entry) {
                    unset($entry['id'], $entry['sheet_id']);
                    DB::table('ebmd_maintenance_workbook_entries')->insert([
                        ...$entry,
                        'sheet_id' => $targetSheetId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            return $importId;
        });

        $this->info("Workbook berhasil diimpor (ID {$importId}): ".count($sourceSheets).' sheet, '.$sourceRowCount.' baris sumber, '.$entryCount.' baris pemeliharaan.');

        return self::SUCCESS;
    }
}
