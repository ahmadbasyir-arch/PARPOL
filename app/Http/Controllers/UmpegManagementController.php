<?php

namespace App\Http\Controllers;

use App\Models\EbmdAsset;
use App\Models\EbmdDocument;
use App\Models\EbmdEmployee;
use App\Models\EbmdLoan;
use App\Models\EbmdRoom;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class UmpegManagementController extends Controller
{
    public function assets(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
        ]);
        $search = trim($validated['q'] ?? '');

        $assets = EbmdAsset::with('room')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('asset_code', 'like', "%{$search}%")
                        ->orWhere('inventory_number', 'like', "%{$search}%")
                        ->orWhere('plate_number', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('umpeg.peminjaman-ebmd.management.assets', [
            'assets' => $assets,
            'rooms' => EbmdRoom::where('is_active', true)->orderBy('name')->get(),
            'search' => $search,
        ]);
    }

    public function storeAsset(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'asset_code' => ['nullable', 'string', 'max:255', 'unique:ebmd_assets,asset_code'],
            'category' => ['required', Rule::in(['kendaraan', 'elektronik', 'lainnya'])],
            'inventory_number' => ['nullable', 'string', 'max:100'],
            'account_code' => ['nullable', 'string', 'max:100'],
            'register_number' => ['nullable', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:255'],
            'purchase_year' => ['nullable', 'integer', 'between:1900,2200'],
            'condition_status' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'room_id' => ['nullable', 'integer', 'exists:ebmd_rooms,id'],
            'tax_due_date' => ['nullable', 'date'],
            'acquisition_value' => ['nullable', 'numeric', 'min:0'],
        ]);

        EbmdAsset::create($validated);

        return back()->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function updateAsset(Request $request, EbmdAsset $asset)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'asset_code' => ['nullable', 'string', 'max:255', Rule::unique('ebmd_assets', 'asset_code')->ignore($asset->id)],
            'category' => ['required', Rule::in(['kendaraan', 'elektronik', 'lainnya'])],
            'inventory_number' => ['nullable', 'string', 'max:100'],
            'account_code' => ['nullable', 'string', 'max:100'],
            'register_number' => ['nullable', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:255'],
            'purchase_year' => ['nullable', 'integer', 'between:1900,2200'],
            'condition_status' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'room_id' => ['nullable', 'integer', 'exists:ebmd_rooms,id'],
            'tax_due_date' => ['nullable', 'date'],
            'acquisition_value' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        if (! $validated['is_active'] && $asset->loans()->where('status', 'dipinjam')->exists()) {
            return back()->withErrors([
                'asset' => 'Barang yang sedang dipinjam tidak dapat dinonaktifkan sebelum dikembalikan.',
            ]);
        }

        $asset->update($validated);

        return back()->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroyAsset(EbmdAsset $asset)
    {
        if ($asset->loans()->exists() || $asset->documents()->exists() || $asset->maintenances()->exists()) {
            return back()->withErrors([
                'asset' => 'Barang memiliki riwayat peminjaman, dokumen, atau pemeliharaan sehingga tidak dapat dihapus.',
            ]);
        }

        $asset->delete();

        return back()->with('success', 'Data barang berhasil dihapus.');
    }

    public function employees()
    {
        return view('umpeg.peminjaman-ebmd.management.employees', [
            'employees' => EbmdEmployee::with('room')->orderBy('name')->paginate(25),
            'rooms' => EbmdRoom::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function storeEmployee(Request $request)
    {
        $validated = $request->validate([
            'employee_number' => ['nullable', 'string', 'max:50', 'unique:ebmd_employees,employee_number'],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'room_id' => ['nullable', 'integer', 'exists:ebmd_rooms,id'],
        ]);

        EbmdEmployee::create($validated);

        return back()->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function updateEmployee(Request $request, EbmdEmployee $employee)
    {
        $validated = $request->validate([
            'employee_number' => ['nullable', 'string', 'max:50', Rule::unique('ebmd_employees', 'employee_number')->ignore($employee->id)],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'room_id' => ['nullable', 'integer', 'exists:ebmd_rooms,id'],
            'is_active' => ['required', 'boolean'],
        ]);

        if (! $validated['is_active'] && $employee->loans()->where('status', 'dipinjam')->exists()) {
            return back()->withErrors([
                'employee' => 'Pegawai yang masih memiliki peminjaman aktif tidak dapat dinonaktifkan.',
            ]);
        }

        $employee->update($validated);

        return back()->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroyEmployee(EbmdEmployee $employee)
    {
        if ($employee->loans()->exists()) {
            return back()->withErrors([
                'employee' => 'Pegawai memiliki riwayat peminjaman sehingga tidak dapat dihapus.',
            ]);
        }

        $employee->delete();

        return back()->with('success', 'Data pegawai berhasil dihapus.');
    }

    public function rooms()
    {
        return view('umpeg.peminjaman-ebmd.management.rooms', [
            'rooms' => EbmdRoom::withCount(['assets', 'employees'])->orderBy('name')->paginate(25),
        ]);
    }

    public function storeRoom(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:80', 'unique:ebmd_rooms,code'],
            'name' => ['required', 'string', 'max:255'],
            'building' => ['nullable', 'string', 'max:255'],
            'floor' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        EbmdRoom::create($validated);

        return back()->with('success', 'Data ruangan berhasil ditambahkan.');
    }

    public function updateRoom(Request $request, EbmdRoom $room)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:80', Rule::unique('ebmd_rooms', 'code')->ignore($room->id)],
            'name' => ['required', 'string', 'max:255'],
            'building' => ['nullable', 'string', 'max:255'],
            'floor' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $room->update($validated);

        return back()->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroyRoom(EbmdRoom $room)
    {
        if ($room->assets()->exists() || $room->employees()->exists()) {
            return back()->withErrors([
                'room' => 'Ruangan masih digunakan oleh data barang atau pegawai sehingga tidak dapat dihapus.',
            ]);
        }

        $room->delete();

        return back()->with('success', 'Data ruangan berhasil dihapus.');
    }

    public function loans()
    {
        $activeAssetIds = EbmdLoan::where('status', 'dipinjam')->select('asset_id');

        return view('umpeg.peminjaman-ebmd.management.loans', [
            'loans' => EbmdLoan::with(['asset', 'employee', 'recorder'])->latest('borrowed_at')->paginate(25),
            'employees' => EbmdEmployee::where('is_active', true)->orderBy('name')->get(),
            'assets' => EbmdAsset::where('is_active', true)
                ->whereNotIn('id', $activeAssetIds)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function storeLoan(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:ebmd_employees,id'],
            'asset_id' => ['required', 'integer', 'exists:ebmd_assets,id'],
            'borrowed_at' => ['required', 'date'],
            'due_at' => ['required', 'date', 'after_or_equal:borrowed_at'],
            'purpose' => ['required', 'string', 'max:3000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated): void {
            $asset = EbmdAsset::whereKey($validated['asset_id'])->lockForUpdate()->firstOrFail();

            if (! $asset->is_active) {
                throw ValidationException::withMessages(['asset_id' => 'Barang yang dipilih sedang tidak aktif.']);
            }

            if (EbmdLoan::where('asset_id', $asset->id)->where('status', 'dipinjam')->exists()) {
                throw ValidationException::withMessages(['asset_id' => 'Barang sedang dipinjam dan belum dikembalikan.']);
            }

            $employee = EbmdEmployee::findOrFail($validated['employee_id']);
            if (! $employee->is_active) {
                throw ValidationException::withMessages(['employee_id' => 'Pegawai yang dipilih sedang tidak aktif.']);
            }

            EbmdLoan::create([
                ...$validated,
                'recorded_by' => auth()->id(),
                'status' => 'dipinjam',
            ]);
        });

        return back()->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function returnLoan(EbmdLoan $loan)
    {
        if ($loan->status !== 'dipinjam') {
            return back()->withErrors(['loan' => 'Transaksi ini bukan peminjaman aktif.']);
        }

        $loan->update([
            'status' => 'dikembalikan',
            'returned_at' => today(),
        ]);

        return back()->with('success', 'Barang berhasil ditandai sudah dikembalikan.');
    }

    public function documents()
    {
        return view('umpeg.peminjaman-ebmd.management.documents', [
            'documents' => EbmdDocument::with(['asset', 'loan.employee', 'uploader'])->latest()->paginate(25),
            'assets' => EbmdAsset::where('is_active', true)->orderBy('name')->get(['id', 'name', 'asset_code']),
            'loans' => EbmdLoan::with(['asset', 'employee'])->latest()->get(),
        ]);
    }

    public function storeDocument(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'document_type' => ['required', 'string', 'max:80'],
            'asset_id' => ['nullable', 'integer', 'exists:ebmd_assets,id', 'required_without:loan_id'],
            'loan_id' => ['nullable', 'integer', 'exists:ebmd_loans,id'],
            'file' => ['required', 'file', 'max:20480', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx'],
        ], [
            'asset_id.required_without' => 'Pilih barang atau transaksi peminjaman untuk dokumen.',
        ]);

        if (! empty($validated['loan_id'])) {
            $loan = EbmdLoan::findOrFail($validated['loan_id']);

            if (! empty($validated['asset_id']) && (int) $validated['asset_id'] !== $loan->asset_id) {
                throw ValidationException::withMessages([
                    'asset_id' => 'Barang yang dipilih tidak sesuai dengan transaksi peminjaman.',
                ]);
            }

            $validated['asset_id'] = $loan->asset_id;
        }

        $file = $request->file('file');
        $fileName = Str::uuid().'.'.$file->extension();
        $filePath = $file->storeAs('umpeg-documents', $fileName, 'local');

        if (! $filePath) {
            throw new RuntimeException('Dokumen gagal disimpan ke penyimpanan lokal.');
        }

        EbmdDocument::create([
            'asset_id' => $validated['asset_id'] ?? null,
            'loan_id' => $validated['loan_id'] ?? null,
            'uploaded_by' => auth()->id(),
            'title' => $validated['title'],
            'document_type' => $validated['document_type'],
            'file_path' => $filePath,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return back()->with('success', 'Dokumen berhasil diunggah.');
    }

    public function downloadDocument(EbmdDocument $document)
    {
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function destroyDocument(EbmdDocument $document)
    {
        if (Storage::disk('local')->exists($document->file_path)
            && ! Storage::disk('local')->delete($document->file_path)) {
            throw new RuntimeException('Dokumen gagal dihapus dari penyimpanan.');
        }

        $document->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }

    public function reports(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $loans = EbmdLoan::with(['asset', 'employee', 'recorder'])
            ->when($validated['from'] ?? null, fn (Builder $query, $from) => $query->whereDate('borrowed_at', '>=', $from))
            ->when($validated['to'] ?? null, fn (Builder $query, $to) => $query->whereDate('borrowed_at', '<=', $to))
            ->orderByDesc('borrowed_at')
            ->get();

        return view('umpeg.peminjaman-ebmd.management.reports', [
            'loans' => $loans,
            'from' => $validated['from'] ?? null,
            'to' => $validated['to'] ?? null,
            'assetCount' => EbmdAsset::count(),
            'activeAssetCount' => EbmdAsset::where('is_active', true)->count(),
            'employeeCount' => EbmdEmployee::where('is_active', true)->count(),
            'acquisitionTotal' => EbmdAsset::sum('acquisition_value'),
        ]);
    }
}
