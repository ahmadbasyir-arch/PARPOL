<?php

namespace App\Http\Controllers;

use App\Exceptions\EbmdOcrException;
use App\Models\EbmdAsset;
use App\Models\EbmdActivity;
use App\Models\EbmdAssetResponsibility;
use App\Models\EbmdBkuTransaction;
use App\Models\EbmdEmployee;
use App\Models\EbmdFuelLog;
use App\Models\EbmdMaintenance;
use App\Models\EbmdRoom;
use App\Models\EbmdVehicleTax;
use App\Models\User;
use App\Services\EbmdReceiptDataExtractor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UmpegController extends Controller
{
    // Dashboard utama UMPEG
    public function index()
    {
        return view('umpeg.dashboard');
    }

    // Landing page Peminjaman EBMD
    public function peminjaman()
    {
        return view('umpeg.peminjaman-ebmd.dashboard');
    }

    // Halaman Login Peminjaman EBMD
    public function login()
    {
        $user = Auth::user();

        if ($user?->isUmpegSuperAdmin()) {
            return redirect()->route('umpeg.super-admin.dashboard');
        }

        if ($user?->isUmpegAdmin()) {
            return redirect()->route('umpeg.admin.dashboard');
        }

        return view('umpeg.peminjaman-ebmd.login');
    }

    public function authenticate(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', strtolower(trim($validated['email'])))
            ->whereIn('role', ['umpeg_admin', 'umpeg_super_admin'])
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password tidak sesuai.'])
                ->onlyInput('email');
        }

        Auth::login($user);
        $request->session()->regenerate();

        $route = $user->isUmpegSuperAdmin()
            ? 'umpeg.super-admin.dashboard'
            : 'umpeg.admin.dashboard';

        return redirect()->intended(route($route));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('umpeg.peminjaman.login');
    }

    // Halaman publik Pemeliharaan EBMD
    public function pemeliharaan()
    {
        $today = now()->startOfDay();
        $taxDueAssets = EbmdAsset::where('category', 'kendaraan')
            ->whereNotNull('tax_due_date')
            ->whereBetween('tax_due_date', [$today, $today->copy()->addDays(30)])
            ->orderBy('tax_due_date')
            ->get();

        return view('umpeg.pemeliharaan-ebmd.dashboard', [
            ...$this->maintenanceDashboardSummary(),
            'taxDueAssets' => $taxDueAssets,
            'assets' => EbmdAsset::orderBy('name')->get(['id', 'name', 'category']),
        ]);
    }

    public function submitMaintenance(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => ['nullable', 'integer', 'exists:ebmd_assets,id'],
            'item_name' => ['nullable', 'string', 'max:150', 'required_without:asset_id'],
            'reporter_name' => ['required', 'string', 'max:150'],
            'reporter_phone' => ['required', 'string', 'max:30'],
            'description' => ['required', 'string', 'max:3000'],
        ], [
            'item_name.required_without' => 'Pilih aset atau isi nama barang yang perlu dipelihara.',
        ]);

        EbmdMaintenance::create([
            ...$validated,
            'reported_at' => today(),
            'status' => 'menunggu',
            'payment_status' => 'belum_dibayar',
            'cost' => 0,
            'complaint' => $validated['description'],
        ]);

        return redirect()->route('umpeg.pemeliharaan')
            ->with('success', 'Laporan pemeliharaan berhasil dikirim. Admin akan menindaklanjuti laporan Anda.');
    }

    public function pemeliharaanAdminLogin()
    {
        if (Auth::guard('umpeg_admin')->check()) {
            return redirect()->route('umpeg.pemeliharaan.admin.dashboard');
        }

        return view('umpeg.pemeliharaan-ebmd.admin.login');
    }

    public function pemeliharaanAdminAuthenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = strtolower(trim($credentials['email']));

        if (! Auth::guard('umpeg_admin')->attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi admin tidak sesuai.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('umpeg.pemeliharaan.admin.dashboard'));
    }

    public function pemeliharaanAdminLogout(Request $request)
    {
        Auth::guard('umpeg_admin')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('umpeg.pemeliharaan.admin.login')
            ->with('success', 'Anda telah keluar dari Panel Admin Pemeliharaan EBMD.');
    }

    public function pemeliharaanAdminDashboard()
    {
        $today = now()->startOfDay();
        $taxDueAssets = EbmdVehicleTax::with('asset')
            ->where('payment_status', 'belum_dibayar')
            ->whereBetween('due_date', [$today, $today->copy()->addDays(30)])
            ->orderBy('due_date')
            ->get();

        return view('umpeg.pemeliharaan-ebmd.admin.dashboard', [
            'admin' => Auth::guard('umpeg_admin')->user(),
            ...$this->maintenanceDashboardSummary(),
            'taxDueAssets' => $taxDueAssets,
            'legacyTaxDueAssets' => EbmdAsset::where('category', 'kendaraan')
                ->whereNotNull('tax_due_date')
                ->whereBetween('tax_due_date', [$today, $today->copy()->addDays(30)])
                ->whereDoesntHave('vehicleTaxes')
                ->orderBy('tax_due_date')
                ->get(),
            'assets' => EbmdAsset::orderBy('name')->get(),
            'maintenances' => EbmdMaintenance::with('asset')->latest('reported_at')->latest()->get(),
            'fuelLogs' => EbmdFuelLog::with('asset')->latest('filled_at')->latest()->get(),
            'vehicleTaxes' => EbmdVehicleTax::with('asset')->latest('due_date')->latest()->get(),
            'bkuTransactions' => EbmdBkuTransaction::with('asset')->latest('transaction_date')->latest()->get(),
        ]);
    }

    public function storePemeliharaanAsset(Request $request)
    {
        EbmdAsset::create($this->validateAsset($request));

        return back()->with('success', 'Data aset berhasil ditambahkan.');
    }

    public function updatePemeliharaanAsset(Request $request, EbmdAsset $asset)
    {
        $asset->update($this->validateAsset($request, $asset));

        return back()->with('success', 'Data aset berhasil diperbarui.');
    }

    public function destroyPemeliharaanAsset(EbmdAsset $asset)
    {
        if (
            $asset->maintenances()->exists()
            || $asset->fuelLogs()->exists()
            || $asset->vehicleTaxes()->exists()
            || $asset->loans()->exists()
            || $asset->documents()->exists()
            || $asset->responsibility()->exists()
            || $asset->kirInspectionItems()->exists()
            || EbmdBkuTransaction::where('asset_id', $asset->id)->exists()
        ) {
            return back()->withErrors([
                'asset' => 'Aset masih memiliki riwayat atau terkait fitur lain, sehingga tidak dapat dihapus.',
            ]);
        }

        $asset->delete();

        return back()->with('success', 'Data aset berhasil dihapus.');
    }

    public function storePemeliharaanAdminRecord(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => ['nullable', 'integer', 'exists:ebmd_assets,id'],
            'item_name' => ['nullable', 'string', 'max:150', 'required_without:asset_id'],
            'description' => ['required', 'string', 'max:3000'],
            'reported_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['menunggu', 'diproses', 'selesai', 'ditolak'])],
            'cost' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'payment_status' => ['required', Rule::in(['belum_dibayar', 'lunas'])],
            'service_type' => ['nullable', 'string', 'max:100'],
            'complaint' => ['nullable', 'string', 'max:3000'],
            'action_taken' => ['nullable', 'string', 'max:3000'],
            'technician' => ['nullable', 'string', 'max:150'],
            'bku_number' => ['nullable', 'string', 'max:80'],
            'receipt_number' => ['nullable', 'string', 'max:80'],
            'account_code' => ['nullable', 'string', 'max:80'],
            'quantity' => ['nullable', 'numeric', 'gt:0', 'max:99999999.99'],
            'unit_price' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ], [
            'item_name.required_without' => 'Pilih aset atau isi nama barang.',
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = $request->file('receipt')->store('ebmd/receipts', 'local');
            unset($validated['receipt']);
        }

        EbmdMaintenance::create([
            ...$validated,
            'payment_status' => $validated['payment_status'],
            'paid_at' => $validated['payment_status'] === 'lunas' ? today() : null,
            'complaint' => $validated['complaint'] ?? $validated['description'],
        ]);

        return back()->with('success', 'Riwayat pemeliharaan berhasil dicatat.');
    }

    public function updatePemeliharaanRecord(Request $request, EbmdMaintenance $maintenance)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['menunggu', 'diproses', 'selesai', 'ditolak'])],
            'cost' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'payment_status' => ['required', Rule::in(['belum_dibayar', 'lunas'])],
            'reported_at' => ['required', 'date'],
            'description' => ['required', 'string', 'max:3000'],
            'item_name' => ['nullable', 'string', 'max:150'],
            'service_type' => ['nullable', 'string', 'max:100'],
            'complaint' => ['nullable', 'string', 'max:3000'],
            'action_taken' => ['nullable', 'string', 'max:3000'],
            'technician' => ['nullable', 'string', 'max:150'],
            'bku_number' => ['nullable', 'string', 'max:80'],
            'receipt_number' => ['nullable', 'string', 'max:80'],
            'account_code' => ['nullable', 'string', 'max:80'],
            'quantity' => ['nullable', 'numeric', 'gt:0', 'max:99999999.99'],
            'unit_price' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = $request->file('receipt')->store('ebmd/receipts', 'local');
            unset($validated['receipt']);
        }

        $validated['complaint'] = $validated['complaint'] ?? $validated['description'];
        $validated['paid_at'] = $validated['payment_status'] === 'lunas' ? ($maintenance->paid_at ?? today()) : null;
        $maintenance->update($validated);

        return back()->with('success', 'Data pemeliharaan berhasil diperbarui.');
    }

    public function parsePemeliharaanReceipt(
        Request $request,
        EbmdReceiptDataExtractor $extractor
    ) {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['maintenance', 'fuel', 'tax', 'bku'])],
            'receipt' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $text = '';
        try {
            $text = $extractor->readText($validated['receipt']->getRealPath(), $validated['type']);
        } catch (EbmdOcrException $exception) {
            Log::notice('Local OCR could not read EBMD receipt PDF.', [
                'type' => $validated['type'],
                'exception' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        } catch (\Throwable $exception) {
            Log::notice('Local text extraction failed for EBMD receipt PDF.', [
                'type' => $validated['type'],
                'exception' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'PDF tidak dapat dibaca. Jika berupa hasil scan, silakan isi data secara manual.',
            ], 422);
        }

        $data = $extractor->extractText($text, $validated['type']);

        if ($data === []) {
            return response()->json([
                'message' => trim($text) === ''
                    ? 'PDF hasil scan tidak memiliki teks yang bisa dibaca. Silakan isi data secara manual.'
                    : 'Teks PDF terbaca, tetapi data formulir tidak dikenali. Silakan isi data secara manual.',
            ], 422);
        }

        return response()->json([
            'data' => $data,
            'message' => 'Data dari PDF berhasil dibaca. Periksa dan sesuaikan isian sebelum menyimpan.',
        ]);
    }

    public function destroyPemeliharaanRecord(EbmdMaintenance $maintenance)
    {
        if (! $this->deleteReceiptAttachment($maintenance->receipt_path)) {
            return back()->withErrors([
                'maintenance' => 'Lampiran kwitansi tidak dapat dihapus. Catatan pemeliharaan belum dihapus.',
            ]);
        }

        $maintenance->delete();

        return back()->with('success', 'Riwayat pemeliharaan berhasil dihapus.');
    }

    public function destroyPemeliharaanFuel(EbmdFuelLog $fuelLog)
    {
        if (! $this->deleteReceiptAttachment($fuelLog->receipt_path)) {
            return back()->withErrors([
                'fuel' => 'Lampiran bukti BBM tidak dapat dihapus. Catatan BBM belum dihapus.',
            ]);
        }

        $fuelLog->delete();

        return back()->with('success', 'Catatan BBM berhasil dihapus.');
    }

    public function destroyPemeliharaanTax(EbmdVehicleTax $vehicleTax)
    {
        if (! $this->deleteReceiptAttachment($vehicleTax->receipt_path)) {
            return back()->withErrors([
                'tax' => 'Lampiran bukti pajak tidak dapat dihapus. Catatan pajak belum dihapus.',
            ]);
        }

        $assetId = $vehicleTax->asset_id;
        $vehicleTax->delete();

        EbmdAsset::whereKey($assetId)->update([
            'tax_due_date' => EbmdVehicleTax::where('asset_id', $assetId)->max('due_date'),
        ]);

        return back()->with('success', 'Catatan pajak kendaraan berhasil dihapus.');
    }

    public function destroyPemeliharaanBku(EbmdBkuTransaction $transaction)
    {
        if (! $this->deleteReceiptAttachment($transaction->receipt_path)) {
            return back()->withErrors([
                'bku' => 'Lampiran kwitansi tidak dapat dihapus. Transaksi BKU belum dihapus.',
            ]);
        }

        $transaction->delete();

        return back()->with('success', 'Transaksi BKU berhasil dihapus.');
    }

    public function pemeliharaanWorkbookReport(Request $request)
    {
        $filters = $request->validate([
            'sheet_id' => ['nullable', 'integer', Rule::exists('ebmd_maintenance_workbook_sheets', 'id')->where('report_type', 'maintenance')],
            'row_type' => ['nullable', Rule::in(['detail', 'summary'])],
        ]);

        $sheets = DB::table('ebmd_maintenance_workbook_sheets')
            ->where('report_type', 'maintenance')
            ->orderBy('sheet_name')
            ->get();

        $query = DB::table('ebmd_maintenance_workbook_entries as entries')
            ->join('ebmd_maintenance_workbook_sheets as sheets', 'sheets.id', '=', 'entries.sheet_id')
            ->where('sheets.report_type', 'maintenance')
            ->when($filters['sheet_id'] ?? null, fn ($query, $sheetId) => $query->where('sheets.id', $sheetId))
            ->when($filters['row_type'] ?? null, fn ($query, $rowType) => $query->where('entries.row_type', $rowType));

        $entries = $query
            ->select([
                'entries.*',
                'sheets.sheet_name',
                'sheets.fiscal_year',
                'sheets.sub_activity_code',
                'sheets.sub_activity_name',
            ])
            ->orderBy('sheets.sheet_name')
            ->orderBy('entries.source_row')
            ->paginate(40)
            ->withQueryString();

        return view('umpeg.pemeliharaan-ebmd.admin.workbook-report', [
            'admin' => Auth::guard('umpeg_admin')->user(),
            'sheets' => $sheets,
            'entries' => $entries,
            'filters' => $filters,
            'import' => DB::table('ebmd_maintenance_workbook_imports')->latest('imported_at')->first(),
            'archiveSheetCount' => DB::table('ebmd_maintenance_workbook_sheets')->where('report_type', 'other')->count(),
        ]);
    }

    public function storePemeliharaanFuel(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => ['required', 'integer', Rule::exists('ebmd_assets', 'id')->where('category', 'kendaraan')],
            'filled_at' => ['required', 'date'],
            'fuel_type' => ['required', 'string', 'max:60'],
            'liters' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'cost' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'bku_number' => ['nullable', 'string', 'max:80'],
            'receipt_number' => ['nullable', 'string', 'max:80'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'payment_status' => ['required', Rule::in(['belum_dibayar', 'lunas'])],
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = $request->file('receipt')->store('ebmd/receipts', 'local');
            unset($validated['receipt']);
        }

        $validated['paid_at'] = $validated['payment_status'] === 'lunas' ? today() : null;
        EbmdFuelLog::create($validated);

        return back()->with('success', 'Penggunaan BBM berhasil dicatat.');
    }

    public function updatePemeliharaanFuel(Request $request, EbmdFuelLog $fuelLog)
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(['belum_dibayar', 'lunas'])],
            'bku_number' => ['nullable', 'string', 'max:80'],
            'receipt_number' => ['nullable', 'string', 'max:80'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = $request->file('receipt')->store('ebmd/receipts', 'local');
            unset($validated['receipt']);
        }

        $validated['paid_at'] = $validated['payment_status'] === 'lunas' ? ($fuelLog->paid_at ?? today()) : null;
        $fuelLog->update($validated);

        return back()->with('success', 'Data pembayaran BBM berhasil diperbarui.');
    }

    public function storePemeliharaanTax(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => ['required', 'integer', Rule::exists('ebmd_assets', 'id')->where('category', 'kendaraan')],
            'tax_type' => ['required', 'string', 'max:60'],
            'due_date' => ['required', 'date'],
            'paid_at' => ['nullable', 'date'],
            'amount' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'bku_number' => ['nullable', 'string', 'max:80'],
            'receipt_number' => ['nullable', 'string', 'max:80'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'payment_status' => ['required', Rule::in(['belum_dibayar', 'lunas'])],
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = $request->file('receipt')->store('ebmd/receipts', 'local');
            unset($validated['receipt']);
        }

        $validated['paid_at'] = $validated['payment_status'] === 'lunas' ? ($validated['paid_at'] ?? today()) : null;
        EbmdVehicleTax::create($validated);
        EbmdAsset::whereKey($validated['asset_id'])->update(['tax_due_date' => $validated['due_date']]);

        return back()->with('success', 'Data pajak kendaraan berhasil dicatat.');
    }

    public function updatePemeliharaanTax(Request $request, EbmdVehicleTax $vehicleTax)
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(['belum_dibayar', 'lunas'])],
            'paid_at' => ['nullable', 'date'],
            'bku_number' => ['nullable', 'string', 'max:80'],
            'receipt_number' => ['nullable', 'string', 'max:80'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = $request->file('receipt')->store('ebmd/receipts', 'local');
            unset($validated['receipt']);
        }

        $validated['paid_at'] = $validated['payment_status'] === 'lunas' ? ($validated['paid_at'] ?? $vehicleTax->paid_at ?? today()) : null;
        $vehicleTax->update($validated);

        return back()->with('success', 'Status pembayaran pajak berhasil diperbarui.');
    }

    public function storePemeliharaanBku(Request $request)
    {
        $validated = $request->validate([
            'bku_number' => ['required', 'string', 'max:80', 'unique:ebmd_bku_transactions,bku_number'],
            'transaction_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:3000'],
            'expense_category' => ['required', Rule::in(['pemeliharaan', 'bbm', 'pajak', 'lainnya'])],
            'asset_id' => ['nullable', 'integer', 'exists:ebmd_assets,id'],
            'amount' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'receipt_number' => ['nullable', 'string', 'max:80'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'payment_status' => ['required', Rule::in(['belum_dibayar', 'lunas'])],
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = $request->file('receipt')->store('ebmd/receipts', 'local');
            unset($validated['receipt']);
        }

        $validated['paid_at'] = $validated['payment_status'] === 'lunas' ? today() : null;
        EbmdBkuTransaction::create($validated);

        return back()->with('success', 'Transaksi BKU dan kwitansi berhasil dicatat.');
    }

    public function updatePemeliharaanBku(Request $request, EbmdBkuTransaction $transaction)
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(['belum_dibayar', 'lunas'])],
            'receipt_number' => ['nullable', 'string', 'max:80'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = $request->file('receipt')->store('ebmd/receipts', 'local');
            unset($validated['receipt']);
        }

        $validated['paid_at'] = $validated['payment_status'] === 'lunas' ? ($transaction->paid_at ?? today()) : null;
        $transaction->update($validated);

        return back()->with('success', 'Data transaksi BKU berhasil diperbarui.');
    }

    public function downloadPemeliharaanReceipt(string $type, int $id)
    {
        $path = match ($type) {
            'maintenance' => EbmdMaintenance::findOrFail($id)->receipt_path,
            'fuel' => EbmdFuelLog::findOrFail($id)->receipt_path,
            'tax' => EbmdVehicleTax::findOrFail($id)->receipt_path,
            'bku' => EbmdBkuTransaction::findOrFail($id)->receipt_path,
            default => abort(404),
        };

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path);
    }

    public function pemeliharaanReports(Request $request)
    {
        $filters = $this->validateReportFilters($request);

        return view('umpeg.pemeliharaan-ebmd.admin.reports', [
            'admin' => Auth::guard('umpeg_admin')->user(),
            'filters' => $filters,
            'rows' => $this->reportRows($filters),
            'types' => $this->reportTypes(),
        ]);
    }

    public function exportPemeliharaanReports(Request $request)
    {
        $filters = $this->validateReportFilters($request);
        $rows = $this->reportRows($filters);

        return response()->streamDownload(function () use ($rows) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Tanggal', 'Jenis', 'Aset/Kendaraan', 'Uraian', 'Jumlah', 'Status Pembayaran', 'Nomor BKU', 'Nomor Kwitansi']);
            foreach ($rows as $row) {
                fputcsv($output, $row);
            }
            fclose($output);
        }, 'laporan-pemeliharaan-ebmd.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validateAsset(Request $request, ?EbmdAsset $asset = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'asset_code' => ['nullable', 'string', 'max:80', Rule::unique('ebmd_assets', 'asset_code')->ignore($asset?->id)],
            'category' => ['required', Rule::in(['kendaraan', 'elektronik', 'lainnya'])],
            'vehicle_type' => ['nullable', 'required_if:category,kendaraan', Rule::in(['kaban', 'operasional'])],
            'plate_number' => ['nullable', 'string', 'max:20'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'asset_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'chassis_number' => ['nullable', 'string', 'max:100'],
            'engine_number' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:150'],
            'responsible_person' => ['nullable', 'string', 'max:150'],
            'condition_status' => ['nullable', Rule::in(['baik', 'rusak_ringan', 'rusak_berat'])],
            'tax_due_date' => ['nullable', 'date', 'required_if:category,kendaraan'],
        ]);

        if ($validated['category'] !== 'kendaraan') {
            $validated['vehicle_type'] = null;
            $validated['plate_number'] = null;
            $validated['chassis_number'] = null;
            $validated['engine_number'] = null;
            $validated['tax_due_date'] = null;
        }

        return $validated;
    }

    private function deleteReceiptAttachment(?string $path): bool
    {
        $disk = Storage::disk('local');

        return ! $path || ! $disk->exists($path) || $disk->delete($path);
    }

    private function expenseTotal(?string $paymentStatus = null): float
    {
        $maintenance = EbmdMaintenance::when($paymentStatus, fn ($query) => $query->where('payment_status', $paymentStatus))->sum('cost');
        $fuel = EbmdFuelLog::when($paymentStatus, fn ($query) => $query->where('payment_status', $paymentStatus))->sum('cost');
        $tax = EbmdVehicleTax::when($paymentStatus, fn ($query) => $query->where('payment_status', $paymentStatus))->sum('amount');

        return (float) $maintenance + (float) $fuel + (float) $tax;
    }

    private function maintenanceDashboardSummary(): array
    {
        $workbookSummary = $this->maintenanceWorkbookSummary();
        $manualMaintenanceCount = EbmdMaintenance::count();

        return [
            'vehicleCount' => EbmdAsset::where('category', 'kendaraan')->count(),
            'electronicsCount' => EbmdAsset::where('category', 'elektronik')->count(),
            'maintenanceCount' => $manualMaintenanceCount + $workbookSummary['entryCount'],
            'manualMaintenanceCount' => $manualMaintenanceCount,
            'workbookMaintenanceCount' => $workbookSummary['entryCount'],
            'workbookRealizedTotal' => $workbookSummary['realizedTotal'],
            'totalCost' => $this->expenseTotal() + $workbookSummary['realizedTotal'],
            'paidTotal' => $this->expenseTotal('lunas'),
            'unpaidTotal' => $this->expenseTotal('belum_dibayar'),
        ];
    }

    private function maintenanceWorkbookSummary(): array
    {
        $entries = DB::table('ebmd_maintenance_workbook_entries as entries')
            ->join('ebmd_maintenance_workbook_sheets as sheets', 'sheets.id', '=', 'entries.sheet_id')
            ->where('sheets.report_type', 'maintenance');

        $entryCount = (clone $entries)
            ->where('entries.row_type', 'detail')
            ->count();

        $accountRows = DB::table('ebmd_maintenance_workbook_entries as entries')
            ->join('ebmd_maintenance_workbook_sheets as sheets', 'sheets.id', '=', 'entries.sheet_id')
            ->where('sheets.report_type', 'maintenance')
            ->where('entries.row_type', 'summary')
            ->whereNotNull('entries.account_code')
            ->whereNotNull('entries.realized_amount')
            ->get(['entries.sheet_id', 'entries.account_code', 'entries.realized_amount']);

        $realizedTotal = 0.0;

        // Account subtotals repeat up the hierarchy, so sum only leaf codes.
        foreach ($accountRows as $accountRow) {
            $hasChildAccount = $accountRows->contains(fn ($candidate) => (int) $candidate->sheet_id === (int) $accountRow->sheet_id
                && str_starts_with($candidate->account_code, $accountRow->account_code.'.'));

            if (! $hasChildAccount) {
                $realizedTotal += (float) $accountRow->realized_amount;
            }
        }

        return [
            'entryCount' => (int) $entryCount,
            'realizedTotal' => (float) $realizedTotal,
        ];
    }

    private function reportTypes(): array
    {
        return [
            'all' => 'Semua transaksi',
            'kendaraan_kaban' => 'Kendaraan dinas Kaban',
            'kendaraan_operasional' => 'Kendaraan operasional',
            'elektronik' => 'Barang elektronik',
            'pemeliharaan' => 'Pemeliharaan dan service',
            'bbm' => 'Penggunaan BBM',
            'pajak' => 'Pembayaran pajak',
            'bku' => 'BKU dan kwitansi',
            'pengeluaran' => 'Pengeluaran keseluruhan',
        ];
    }

    private function validateReportFilters(Request $request): array
    {
        return $request->validate([
            'type' => ['nullable', Rule::in(array_keys($this->reportTypes()))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:1900,2100'],
            'category' => ['nullable', Rule::in(['kendaraan', 'elektronik', 'pemeliharaan', 'bbm', 'pajak', 'lainnya'])],
            'payment_status' => ['nullable', Rule::in(['belum_dibayar', 'lunas'])],
        ]) + ['type' => $request->input('type', 'all')];
    }

    private function reportRows(array $filters): array
    {
        $type = $filters['type'] ?? 'all';
        $rows = [];
        $dateFilter = function ($query, string $column) use ($filters) {
            if (! empty($filters['from'])) $query->whereDate($column, '>=', $filters['from']);
            if (! empty($filters['to'])) $query->whereDate($column, '<=', $filters['to']);
            if (! empty($filters['month'])) $query->whereMonth($column, $filters['month']);
            if (! empty($filters['year'])) $query->whereYear($column, $filters['year']);
            return $query;
        };
        $paymentFilter = function ($query) use ($filters) {
            if (! empty($filters['payment_status'])) $query->where('payment_status', $filters['payment_status']);
            return $query;
        };

        if (in_array($type, ['all', 'kendaraan_kaban', 'kendaraan_operasional', 'elektronik'], true)
            && (! isset($filters['category']) || in_array($filters['category'], ['kendaraan', 'elektronik', 'lainnya'], true))) {
            $assets = $dateFilter(EbmdAsset::query(), 'created_at')
                ->when($type === 'kendaraan_kaban', fn ($query) => $query->where('category', 'kendaraan')->where('vehicle_type', 'kaban'))
                ->when($type === 'kendaraan_operasional', fn ($query) => $query->where('category', 'kendaraan')->where('vehicle_type', 'operasional'))
                ->when($type === 'elektronik', fn ($query) => $query->where('category', 'elektronik'))
                ->when($type === 'all' && ($filters['category'] ?? null) === 'kendaraan', fn ($query) => $query->where('category', 'kendaraan'))
                ->when($type === 'all' && ($filters['category'] ?? null) === 'elektronik', fn ($query) => $query->where('category', 'elektronik'))
                ->when($type === 'all' && ($filters['category'] ?? null) === 'lainnya', fn ($query) => $query->where('category', 'lainnya'))
                ->get();
            foreach ($assets as $asset) {
                $rows[] = [$asset->created_at->format('Y-m-d'), ucfirst($asset->category), $asset->name, trim(($asset->plate_number ?? '').' '.($asset->brand ?? '').' '.($asset->model ?? '')), '', '', '', ''];
            }
        }

        if (in_array($type, ['all', 'pengeluaran', 'pemeliharaan'], true) && (! isset($filters['category']) || in_array($filters['category'], ['pemeliharaan', 'kendaraan', 'elektronik'], true))) {
            $records = $paymentFilter($dateFilter(EbmdMaintenance::with('asset'), 'reported_at'))
                ->when(isset($filters['category']) && in_array($filters['category'], ['kendaraan', 'elektronik'], true), fn ($query) => $query->whereHas('asset', fn ($assetQuery) => $assetQuery->where('category', $filters['category'])))
                ->get();
            foreach ($records as $record) {
                $rows[] = [$record->reported_at->format('Y-m-d'), 'Pemeliharaan', $record->asset_name, $record->service_type ?: $record->description, (float) $record->cost, $record->payment_status, $record->bku_number, $record->receipt_number];
            }
        }

        if (in_array($type, ['all', 'pengeluaran', 'bbm'], true) && (! isset($filters['category']) || in_array($filters['category'], ['bbm', 'kendaraan'], true))) {
            $records = $paymentFilter($dateFilter(EbmdFuelLog::with('asset'), 'filled_at'))->get();
            foreach ($records as $record) {
                $rows[] = [$record->filled_at->format('Y-m-d'), 'BBM', $record->asset->name, $record->fuel_type.' · '.$record->liters.' liter', (float) $record->cost, $record->payment_status, $record->bku_number, $record->receipt_number];
            }
        }

        if (in_array($type, ['all', 'pengeluaran', 'pajak'], true) && (! isset($filters['category']) || in_array($filters['category'], ['pajak', 'kendaraan'], true))) {
            $records = $paymentFilter($dateFilter(EbmdVehicleTax::with('asset'), 'due_date'))->get();
            foreach ($records as $record) {
                $rows[] = [$record->due_date->format('Y-m-d'), 'Pajak', $record->asset->name, $record->tax_type, (float) $record->amount, $record->payment_status, $record->bku_number, $record->receipt_number];
            }
        }

        if (in_array($type, ['all', 'bku'], true) && (! isset($filters['category']) || in_array($filters['category'], ['lainnya', 'pemeliharaan', 'bbm', 'pajak'], true))) {
            $records = $paymentFilter($dateFilter(EbmdBkuTransaction::with('asset'), 'transaction_date'))
                ->when(isset($filters['category']) && in_array($filters['category'], ['pemeliharaan', 'bbm', 'pajak'], true), fn ($query) => $query->where('expense_category', $filters['category']))
                ->get();
            foreach ($records as $record) {
                $rows[] = [$record->transaction_date->format('Y-m-d'), 'BKU '.$record->expense_category, $record->asset?->name ?? '—', $record->description, (float) $record->amount, $record->payment_status, $record->bku_number, $record->receipt_number];
            }
        }

        usort($rows, fn (array $a, array $b) => strcmp($b[0], $a[0]));

        return $rows;
    }

    public function adminDashboard()
    {
        return view('umpeg.peminjaman-ebmd.management.dashboard', $this->peminjamanDashboardData());
    }

    public function superAdminDashboard()
    {
        return view('umpeg.peminjaman-ebmd.management.dashboard', $this->peminjamanDashboardData());
    }

    private function peminjamanDashboardData(): array
    {
        return [
            'assetCount' => EbmdAsset::count(),
            'activeAssetCount' => EbmdAsset::where('is_active', true)->count(),
            'employeeCount' => EbmdEmployee::count(),
            'roomCount' => EbmdRoom::count(),
            'placementCount' => EbmdAssetResponsibility::count(),
            'latestActivities' => EbmdActivity::with('user')->latest()->limit(8)->get(),
        ];
    }
}
