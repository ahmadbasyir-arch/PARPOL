<?php

namespace App\Services;

use App\Exceptions\EbmdOcrException;
use Illuminate\Support\Facades\Log;
use Smalot\PdfParser\Parser;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;

class EbmdReceiptDataExtractor
{
    public function extract(string $path, string $type): array
    {
        $text = (new Parser)->parseFile($path)->getText();

        return $this->extractText($text, $type);
    }

    public function readText(string $path, string $type): string
    {
        $document = (new Parser)->parseFile($path);
        $text = $document->getText();

        if (trim($text) !== '' && $this->extractText($text, $type) !== []) {
            return $text;
        }

        $recognizedText = $this->readScannedPdf($path, count($document->getPages()));

        return trim($recognizedText) !== '' ? $recognizedText : $text;
    }

    private function readScannedPdf(string $path, int $pageCount): string
    {
        $maxPages = (int) config('ebmd_ocr.max_pages', 10);
        if ($pageCount === 0) {
            throw new EbmdOcrException('PDF tidak memiliki halaman yang dapat dibaca.');
        }
        if ($pageCount > $maxPages) {
            throw new EbmdOcrException("OCR hanya dapat membaca PDF maksimal {$maxPages} halaman.");
        }

        $pdfToPpm = (string) config('ebmd_ocr.pdftoppm_binary', 'pdftoppm');
        $tesseract = (string) config('ebmd_ocr.tesseract_binary', 'tesseract');
        $language = (string) config('ebmd_ocr.language', 'ind+eng');
        $dpi = (int) config('ebmd_ocr.dpi', 300);
        $timeout = (int) config('ebmd_ocr.timeout', 120);

        if (
            $pdfToPpm === ''
            || $tesseract === ''
            || ! preg_match('/^[a-zA-Z0-9_+.-]+$/', $language)
            || $dpi < 150
            || $dpi > 600
            || $timeout < 1
            || $maxPages < 1
        ) {
            throw new EbmdOcrException('Konfigurasi OCR tidak valid. Periksa nilai EBMD_OCR_* di file .env.');
        }

        $this->runOcrProcess(
            [$pdfToPpm, '-v'],
            10,
            'Poppler belum terpasang atau pdftoppm tidak ditemukan. Periksa EBMD_PDFTOPPM_BINARY di file .env.'
        );
        $this->runOcrProcess(
            [$tesseract, '--version'],
            10,
            'Tesseract belum terpasang atau tidak ditemukan. Periksa EBMD_TESSERACT_BINARY di file .env.'
        );

        $currentTimeLimit = (int) ini_get('max_execution_time');
        $requiredTimeLimit = 30 + ($timeout * ($pageCount + 1));
        if ($currentTimeLimit > 0 && $currentTimeLimit < $requiredTimeLimit) {
            if (! function_exists('set_time_limit') || ! set_time_limit($requiredTimeLimit)) {
                throw new EbmdOcrException('Batas waktu PHP terlalu singkat untuk OCR. Atur max_execution_time di php.ini.');
            }
        }

        $temporaryDirectory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'parpol-ebmd-ocr-'.bin2hex(random_bytes(12));
        if (! mkdir($temporaryDirectory, 0700) && ! is_dir($temporaryDirectory)) {
            throw new EbmdOcrException('Folder sementara untuk OCR tidak dapat dibuat.');
        }

        $temporaryImages = [];
        $recognizedText = '';
        $outputPrefix = $temporaryDirectory.DIRECTORY_SEPARATOR.'page';

        try {
            for ($page = 1; $page <= $pageCount; $page++) {
                $temporaryImages[] = $outputPrefix.'-'.$page.'.png';
            }

            $this->runOcrProcess(
                [$pdfToPpm, '-f', '1', '-l', (string) $pageCount, '-r', (string) $dpi, '-png', $path, $outputPrefix],
                $timeout,
                'PDF gagal dirender ke gambar. Periksa file PDF dan instalasi Poppler.'
            );

            foreach ($temporaryImages as $imagePath) {
                if (! is_file($imagePath)) {
                    throw new EbmdOcrException('Poppler tidak menghasilkan gambar untuk halaman PDF.');
                }

                $recognizedText .= $this->runOcrProcess(
                    [$tesseract, $imagePath, 'stdout', '-l', $language, '--psm', '6'],
                    $timeout,
                    'Tesseract gagal membaca gambar. Pastikan paket bahasa yang dikonfigurasi sudah terpasang.'
                )."\n";
            }
        } finally {
            foreach ($temporaryImages as $temporaryImage) {
                if (is_file($temporaryImage) && ! unlink($temporaryImage)) {
                    Log::warning('Unable to remove a temporary EBMD OCR image.', ['path' => $temporaryImage]);
                }
            }

            if (is_dir($temporaryDirectory) && ! rmdir($temporaryDirectory)) {
                Log::warning('Unable to remove an EBMD OCR temporary directory.', ['path' => $temporaryDirectory]);
            }
        }

        return $recognizedText;
    }

    private function runOcrProcess(array $command, int $timeout, string $failureMessage): string
    {
        $process = new Process($command);
        $process->setTimeout($timeout);

        try {
            $process->mustRun();
        } catch (ProcessFailedException|ProcessTimedOutException $exception) {
            throw new EbmdOcrException($failureMessage, 0, $exception);
        }

        return $process->getOutput();
    }

    public function extractText(string $text, string $type): array
    {
        $lineItem = $type === 'maintenance' ? $this->maintenanceLineItem($text) : [];

        $common = [
            'receipt_number' => $this->receiptNumber($text),
            'bku_number' => $this->bkuNumber($text),
            'payment_status' => $this->paymentStatus($text),
        ];

        $fields = match ($type) {
            'maintenance' => [
                ...$common,
                'reported_at' => $this->dateValue($text, ['Tanggal pemeliharaan', 'Tanggal service', 'Tanggal servis', 'Tanggal transaksi', 'Tanggal order', 'Tgl order', 'Tanggal', 'Tgl']),
                'description' => $this->labeledValue($text, ['Rincian pemeliharaan', 'Uraian pemeliharaan', 'Deskripsi pemeliharaan', 'Untuk pembayaran', 'Uraian', 'Keterangan', 'Deskripsi']),
                'item_name' => $this->labeledValue($text, ['Nama produk', 'Nama barang', 'Nama aset', 'Nama item']) ?? ($lineItem['item_name'] ?? null),
                'account_code' => $this->accountCode($text),
                'quantity' => $this->numberValue($text, ['Banyaknya', 'Banyak', 'Jumlah barang', 'Kuantitas', 'Quantity', 'Qty']) ?? ($lineItem['quantity'] ?? null),
                'unit_price' => $this->numberValue($text, ['Harga satuan', 'Harga per unit', 'Harga']) ?? ($lineItem['unit_price'] ?? null),
                'service_type' => $this->labeledValue($text, ['Jenis service', 'Jenis servis', 'Jenis layanan']),
                'complaint' => $this->labeledValue($text, ['Keluhan', 'Kerusakan']),
                'action_taken' => $this->labeledValue($text, ['Tindakan perbaikan', 'Tindakan']),
                'technician' => $this->labeledValue($text, ['Bengkel', 'Teknisi']),
                'cost' => $this->amount($text) ?? ($lineItem['total'] ?? null),
            ],
            'fuel' => [
                ...$common,
                'filled_at' => $this->dateValue($text, ['Tanggal pengisian', 'Tanggal transaksi', 'Tanggal', 'Tgl']),
                'fuel_type' => $this->labeledValue($text, ['Jenis bahan bakar', 'Jenis BBM', 'Bahan bakar']),
                'liters' => $this->numberValue($text, ['Jumlah liter', 'Liter', 'Volume']),
                'cost' => $this->amount($text),
                'asset_reference' => $this->labeledValue($text, ['Nomor polisi', 'No. polisi', 'Plat nomor', 'Kendaraan']),
            ],
            'tax' => [
                ...$common,
                'due_date' => $this->dateValue($text, ['Tanggal jatuh tempo', 'Jatuh tempo']),
                'paid_at' => $this->dateValue($text, ['Tanggal pembayaran', 'Tanggal bayar', 'Dibayar tanggal']),
                'tax_type' => $this->labeledValue($text, ['Jenis pajak', 'Jenis pungutan']),
                'amount' => $this->amount($text),
                'asset_reference' => $this->labeledValue($text, ['Nomor polisi', 'No. polisi', 'Plat nomor', 'Kendaraan']),
            ],
            'bku' => [
                ...$common,
                'transaction_date' => $this->dateValue($text, ['Tanggal transaksi', 'Tanggal', 'Tgl']),
                'description' => $this->labeledValue($text, ['Uraian pengeluaran', 'Uraian', 'Keterangan', 'Deskripsi']),
                'expense_category' => $this->expenseCategory($text),
                'amount' => $this->amount($text),
                'asset_reference' => $this->labeledValue($text, ['Nomor polisi', 'No. polisi', 'Plat nomor', 'Kendaraan', 'Nama aset']),
            ],
        };

        return array_filter($fields, static fn ($value) => $value !== null && $value !== '');
    }

    private function receiptNumber(string $text): ?string
    {
        $value = $this->labeledValue($text, ['Nomor kwitansi', 'No. kwitansi', 'No kwitansi', 'Nomor kuitansi', 'No. kuitansi', 'No kuitansi', 'Nomor nota', 'No. nota', 'No nota']);
        if ($value === null) {
            return null;
        }

        return preg_match('/^[\pL\d][\pL\d\/._-]*/u', $value, $matches)
            ? $matches[0]
            : $value;
    }

    private function bkuNumber(string $text): ?string
    {
        $labels = ['Nomor BKU', 'No. BKU', 'No BKU', 'Nomor BK umum', 'No. BK. umum', 'No BK umum', 'BKU'];
        $value = $this->labeledValue($text, $labels) ?? $this->inlineLabeledValue($text, $labels);
        if ($value === null) {
            return null;
        }

        $value = preg_split('/\s+\[/u', $value, 2)[0] ?? $value;
        $value = preg_replace('/(?<=\d)\s+(?=\d)/u', '', $value) ?? $value;
        $value = preg_replace('/\s*\/\s*/u', '/', $value) ?? $value;

        return trim($value);
    }

    private function inlineLabeledValue(string $text, array $labels): ?string
    {
        foreach (preg_split('/\R/u', $text) ?: [] as $line) {
            foreach ($labels as $label) {
                if (! preg_match('/(?:^|[\s|])'.preg_quote($label, '/').'\s*[:#~=-]\s*(.+)$/iu', $line, $matches)) {
                    continue;
                }

                $value = trim($matches[1]);
                $value = ltrim($value, " \t\n\r\0\x0B:#~= -");

                if ($value !== '') {
                    return $value;
                }
            }
        }

        return null;
    }

    private function accountCode(string $text): ?string
    {
        $value = $this->labeledValue($text, ['Kode rekening', 'Kode akun', 'Rekening']);
        if ($value !== null && preg_match('/\d+(?:\.\d+)+/', $value, $matches)) {
            return $matches[0];
        }

        return $value;
    }

    private function maintenanceLineItem(string $text): array
    {
        $pattern = '/^\s*(?<item>.+?)\s+(?<quantity>\d+(?:[.,]\d+)?)\s+(?<unit>[\pL.]+)\s+Rp\.?\s*(?<unit_price>[\d.,\s]+?)\s+Rp\.?\s*(?<total>[\d.,\s]+)\s*$/iu';

        foreach (preg_split('/\R/u', $text) ?: [] as $line) {
            if (! preg_match($pattern, $line, $matches)) {
                continue;
            }

            return [
                'item_name' => trim($matches['item']),
                'quantity' => $this->normalizeNumber($matches['quantity']),
                'unit_price' => $this->normalizeNumber($matches['unit_price']),
                'total' => $this->normalizeNumber($matches['total']),
            ];
        }

        return [];
    }

    private function labeledValue(string $text, array $labels): ?string
    {
        $lines = preg_split('/\R/u', $text) ?: [];

        foreach ($lines as $index => $line) {
            $line = trim($line);
            foreach ($labels as $label) {
                if (! preg_match('/^'.preg_quote($label, '/').'(?:\s*[:#-]\s*(.*?)|\s{2,}(.+))?\s*$/iu', $line, $matches)) {
                    continue;
                }

                $value = trim(($matches[1] ?? '') !== '' ? $matches[1] : ($matches[2] ?? ''));
                if ($value !== '') {
                    return $value;
                }

                $nextLine = trim($lines[$index + 1] ?? '');
                if ($nextLine !== '' && ! preg_match('/^[\pL][\pL\s\/.-]*\s*:/u', $nextLine)) {
                    return $nextLine;
                }
            }
        }

        return null;
    }

    private function dateValue(string $text, array $labels): ?string
    {
        $value = $this->labeledValue($text, $labels);
        if ($value === null) {
            return null;
        }

        if (preg_match('/\b(\d{4})-(\d{1,2})-(\d{1,2})\b/', $value, $matches)) {
            return $this->validDate((int) $matches[1], (int) $matches[2], (int) $matches[3]);
        }

        if (preg_match('/\b(\d{1,2})[\/.-](\d{1,2})[\/.-](\d{4})\b/', $value, $matches)) {
            return $this->validDate((int) $matches[3], (int) $matches[2], (int) $matches[1]);
        }

        if (preg_match('/\b(\d{1,2})\s+([\pL]+)\.?\s+(\d{4})\b/iu', $value, $matches)) {
            $months = [
                'januari' => 1, 'jan' => 1,
                'februari' => 2, 'feb' => 2,
                'maret' => 3, 'mar' => 3,
                'april' => 4, 'apr' => 4,
                'mei' => 5,
                'juni' => 6, 'jun' => 6,
                'juli' => 7, 'jul' => 7,
                'agustus' => 8, 'agu' => 8,
                'september' => 9, 'sep' => 9,
                'oktober' => 10, 'okt' => 10,
                'november' => 11, 'nov' => 11,
                'desember' => 12, 'des' => 12,
            ];
            $month = $months[mb_strtolower($matches[2])] ?? null;

            if ($month !== null) {
                return $this->validDate((int) $matches[3], $month, (int) $matches[1]);
            }
        }

        return null;
    }

    private function validDate(int $year, int $month, int $day): ?string
    {
        return checkdate($month, $day, $year)
            ? sprintf('%04d-%02d-%02d', $year, $month, $day)
            : null;
    }

    private function amount(string $text): ?string
    {
        $value = $this->labeledValue($text, ['Total pembayaran', 'Jumlah pembayaran', 'Nominal pajak', 'Total biaya', 'Jumlah biaya', 'Grand total', 'Total', 'Jumlah', 'Nominal', 'Biaya']);

        if ($value !== null && ($amount = $this->normalizeNumber($value)) !== null) {
            return $amount;
        }

        $totalPattern = '/^\s*(?:grand\s+total|total(?:\s+(?:harga|pembayaran|biaya))?|jumlah(?:\s+(?:harga|pembayaran|biaya))?)\b[^\r\n]*?\bRp\.?\s*([\d][\d.,\t ]*)/imu';
        if (preg_match_all($totalPattern, $text, $matches) && $matches[1] !== []) {
            return $this->normalizeNumber(end($matches[1]));
        }

        if (preg_match_all('/\bRp\.?\s*([\d][\d.,\t ]*)/iu', $text, $matches) && $matches[1] !== []) {
            return $this->normalizeNumber(end($matches[1]));
        }

        return null;
    }

    private function numberValue(string $text, array $labels): ?string
    {
        $value = $this->labeledValue($text, $labels);

        return $this->normalizeNumber($value);
    }

    private function normalizeNumber(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = preg_replace('/\s+/u', '', $value) ?? $value;
        if (! preg_match('/[\d][\d.,]*/', $value, $matches)) {
            return null;
        }

        $number = $matches[0];
        $commaPosition = strrpos($number, ',');
        $dotPosition = strrpos($number, '.');

        if ($commaPosition !== false && $dotPosition !== false) {
            $decimalSeparator = $commaPosition > $dotPosition ? ',' : '.';
            $thousandsSeparator = $decimalSeparator === ',' ? '.' : ',';
            $number = str_replace($thousandsSeparator, '', $number);
            $number = str_replace($decimalSeparator, '.', $number);
        } elseif ($commaPosition !== false) {
            $number = preg_replace('/,(?=\d{3}(?:\D|$))/', '', $number) ?? $number;
            $number = str_replace(',', '.', $number);
        } elseif ($dotPosition !== false && preg_match('/\.\d{3}(?:\D|$)/', $number)) {
            $number = str_replace('.', '', $number);
        }

        return is_numeric($number) ? $number : null;
    }

    private function paymentStatus(string $text): ?string
    {
        $value = $this->labeledValue($text, ['Status pembayaran', 'Status bayar', 'Pembayaran']);
        if ($value === null) {
            return null;
        }

        $value = mb_strtolower($value);
        if (str_contains($value, 'belum')) {
            return 'belum_dibayar';
        }
        if (str_contains($value, 'lunas') || str_contains($value, 'dibayar')) {
            return 'lunas';
        }

        return null;
    }

    private function expenseCategory(string $text): ?string
    {
        $value = mb_strtolower($this->labeledValue($text, ['Kategori pengeluaran', 'Kategori']) ?? $text);

        return match (true) {
            str_contains($value, 'bbm'), str_contains($value, 'bahan bakar') => 'bbm',
            str_contains($value, 'pajak'), str_contains($value, 'pkb'), str_contains($value, 'swdkllj') => 'pajak',
            str_contains($value, 'pemeliharaan'), str_contains($value, 'perawatan'), str_contains($value, 'service') => 'pemeliharaan',
            default => null,
        };
    }
}
