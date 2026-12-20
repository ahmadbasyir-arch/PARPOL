<?php

namespace App\Http\Controllers;

use App\Models\EbmdAsset;
use App\Models\EbmdAssetResponsibility;
use App\Models\EbmdActivity;
use App\Models\EbmdEmployee;
use App\Models\EbmdKirInspection;
use App\Models\EbmdRoom;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Services\EbmdActivityLogger;

class UmpegManagementController extends Controller
{
    public function __construct(private readonly EbmdActivityLogger $activityLogger) {}

    public function assets(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
        ]);
        $search = trim($validated['q'] ?? '');

        $assets = EbmdAsset::with(['room', 'responsibility.employee'])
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
            'acquisition_value' => ['nullable', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated): void {
            $asset = EbmdAsset::create($validated);
            $this->activityLogger->record(
                'asset.created',
                "Menambahkan barang: {$asset->name}".($asset->asset_code ? " ({$asset->asset_code})" : ''),
                $asset,
                ['asset_code' => $asset->asset_code],
            );
        });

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
            'acquisition_value' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        $changedFields = array_keys(array_diff_assoc($validated, $asset->only(array_keys($validated))));

        DB::transaction(function () use ($asset, $validated, $changedFields): void {
            $asset->update($validated);
            $this->activityLogger->record(
                'asset.updated',
                "Memperbarui data barang: {$asset->name}".($asset->asset_code ? " ({$asset->asset_code})" : ''),
                $asset,
                ['changed_fields' => $changedFields],
            );
        });

        return back()->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroyAsset(EbmdAsset $asset)
    {
        if (
            $asset->loans()->exists()
            || $asset->documents()->exists()
            || $asset->maintenances()->exists()
            || $asset->responsibility()->exists()
        ) {
            return back()->withErrors([
                'asset' => 'Barang memiliki riwayat atau masih menjadi tanggung jawab pegawai sehingga tidak dapat dihapus.',
            ]);
        }

        DB::transaction(function () use ($asset): void {
            $description = "Menghapus barang: {$asset->name}".($asset->asset_code ? " ({$asset->asset_code})" : '');
            $this->activityLogger->record('asset.deleted', $description, $asset);
            $asset->delete();
        });

        return back()->with('success', 'Data barang berhasil dihapus.');
    }

    public function employees()
    {
        return view('umpeg.peminjaman-ebmd.management.employees', [
            'employees' => EbmdEmployee::withCount('assetResponsibilities')->orderBy('name')->paginate(25),
        ]);
    }

    public function placements(Request $request)
    {
        return view('umpeg.peminjaman-ebmd.management.placements', [
            'placements' => EbmdAssetResponsibility::with(['asset.room', 'employee'])
                ->latest('assigned_at')
                ->paginate(25),
            'assets' => EbmdAsset::where('is_active', true)->orderBy('name')->get(['id', 'name', 'asset_code']),
            'employees' => EbmdEmployee::where('is_active', true)->orderBy('name')->get(['id', 'name', 'employee_number']),
            'rooms' => EbmdRoom::where('is_active', true)->orderBy('name')->get(['id', 'code', 'name']),
            'selectedEmployeeId' => $request->integer('employee_id'),
        ]);
    }

    public function storePlacement(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => ['required', 'integer', 'exists:ebmd_assets,id'],
            'employee_id' => ['required', 'integer', Rule::exists('ebmd_employees', 'id')->where('is_active', true)],
            'room_id' => ['required', 'integer', Rule::exists('ebmd_rooms', 'id')->where('is_active', true)],
            'assigned_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated): void {
            $asset = EbmdAsset::whereKey($validated['asset_id'])->lockForUpdate()->firstOrFail();
            if (! $asset->is_active) {
                throw ValidationException::withMessages(['asset_id' => 'Barang yang dipilih sedang tidak aktif.']);
            }

            $employee = EbmdEmployee::whereKey($validated['employee_id'])->firstOrFail();
            $room = EbmdRoom::whereKey($validated['room_id'])->firstOrFail();
            $responsibility = EbmdAssetResponsibility::where('asset_id', $asset->id)->lockForUpdate()->first();
            $responsibility?->loadMissing('employee');
            $asset->loadMissing('room');
            $previous = $responsibility ? [
                'employee_id' => $responsibility->employee_id,
                'employee_name' => $responsibility->employee->name,
                'room_id' => $asset->room_id,
                'room_name' => $asset->room?->name,
            ] : null;

            $asset->update(['room_id' => $room->id]);
            EbmdAssetResponsibility::updateOrCreate(
                ['asset_id' => $asset->id],
                [
                    'employee_id' => $employee->id,
                    'assigned_by' => auth()->id(),
                    'assigned_at' => $validated['assigned_at'],
                    'notes' => $validated['notes'] ?? null,
                ],
            );

            $action = $responsibility ? 'placement.updated' : 'placement.created';
            $description = $responsibility
                ? "Mengalihkan {$asset->name} dari {$previous['employee_name']} / ".($previous['room_name'] ?: 'tanpa ruangan')." kepada {$employee->name} / {$room->name}"
                : "Menempatkan {$asset->name} kepada {$employee->name} di {$room->name}";

            $this->activityLogger->record(
                $action,
                $description,
                $asset,
                [
                    'employee_id' => $employee->id,
                    'room_id' => $room->id,
                    'previous' => $previous,
                    'assigned_at' => $validated['assigned_at'],
                ],
            );
        });

        return back()->with('success', 'Penempatan barang berhasil disimpan.');
    }

    public function storeEmployee(Request $request)
    {
        $validated = $request->validate([
            'employee_number' => ['nullable', 'string', 'max:50', 'unique:ebmd_employees,employee_number'],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
        ]);

        DB::transaction(function () use ($validated): void {
            $employee = EbmdEmployee::create($validated);
            $this->activityLogger->record(
                'employee.created',
                "Menambahkan data pegawai: {$employee->name}",
                $employee,
                ['employee_number' => $employee->employee_number],
            );
        });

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
            'is_active' => ['required', 'boolean'],
        ]);

        $changedFields = array_keys(array_diff_assoc($validated, $employee->only(array_keys($validated))));

        DB::transaction(function () use ($employee, $validated, $changedFields): void {
            $employee->update($validated);
            $this->activityLogger->record(
                'employee.updated',
                "Memperbarui data pegawai: {$employee->name}",
                $employee,
                ['changed_fields' => $changedFields],
            );
        });

        return back()->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroyEmployee(EbmdEmployee $employee)
    {
        if ($employee->loans()->exists() || $employee->assetResponsibilities()->exists()) {
            return back()->withErrors([
                'employee' => 'Pegawai memiliki riwayat peminjaman atau barang tanggung jawab sehingga tidak dapat dihapus.',
            ]);
        }

        DB::transaction(function () use ($employee): void {
            $this->activityLogger->record(
                'employee.deleted',
                "Menghapus data pegawai: {$employee->name}",
                $employee,
            );
            $employee->delete();
        });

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

        DB::transaction(function () use ($validated): void {
            $room = EbmdRoom::create($validated);
            $this->activityLogger->record(
                'room.created',
                "Menambahkan ruangan: {$room->name} ({$room->code})",
                $room,
            );
        });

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

        $changedFields = array_keys(array_diff_assoc($validated, $room->only(array_keys($validated))));

        DB::transaction(function () use ($room, $validated, $changedFields): void {
            $room->update($validated);
            $this->activityLogger->record(
                'room.updated',
                "Memperbarui ruangan: {$room->name} ({$room->code})",
                $room,
                ['changed_fields' => $changedFields],
            );
        });

        return back()->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroyRoom(EbmdRoom $room)
    {
        if ($room->assets()->exists() || $room->employees()->exists() || $room->kirInspections()->exists()) {
            return back()->withErrors([
                'room' => 'Ruangan masih digunakan oleh barang, pegawai, atau dokumen KIR sehingga tidak dapat dihapus.',
            ]);
        }

        DB::transaction(function () use ($room): void {
            $this->activityLogger->record(
                'room.deleted',
                "Menghapus ruangan: {$room->name} ({$room->code})",
                $room,
            );
            $room->delete();
        });

        return back()->with('success', 'Data ruangan berhasil dihapus.');
    }

    public function reports(Request $request)
    {
        $validated = $request->validate([
            'type' => ['nullable', Rule::in(['assets', 'employees', 'rooms', 'activities'])],
            'employee_id' => ['nullable', 'integer', 'exists:ebmd_employees,id'],
            'room_id' => ['nullable', 'integer', 'exists:ebmd_rooms,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $type = $validated['type'] ?? 'assets';

        $data = match ($type) {
            'employees' => [
                'employees' => EbmdEmployee::with(['room', 'assetResponsibilities.asset.room'])
                    ->when($validated['employee_id'] ?? null, fn (Builder $query, $id) => $query->whereKey($id))
                    ->orderBy('name')
                    ->get(),
            ],
            'rooms' => [
                'rooms' => EbmdRoom::with(['assets.responsibility.employee'])
                    ->when($validated['room_id'] ?? null, fn (Builder $query, $id) => $query->whereKey($id))
                    ->orderBy('name')
                    ->get(),
            ],
            'activities' => [
                'activities' => EbmdActivity::with('user')
                    ->when($validated['from'] ?? null, fn (Builder $query, $from) => $query->whereDate('created_at', '>=', $from))
                    ->when($validated['to'] ?? null, fn (Builder $query, $to) => $query->whereDate('created_at', '<=', $to))
                    ->latest()
                    ->limit(500)
                    ->get(),
            ],
            default => [
                'assets' => EbmdAsset::with(['room', 'responsibility.employee'])
                    ->when($validated['room_id'] ?? null, fn (Builder $query, $id) => $query->where('room_id', $id))
                    ->when($validated['employee_id'] ?? null, fn (Builder $query, $id) => $query->whereHas('responsibility', fn (Builder $query) => $query->where('employee_id', $id)))
                    ->orderBy('name')
                    ->get(),
            ],
        };

        return view('umpeg.peminjaman-ebmd.management.reports', [
            ...$data,
            'type' => $type,
            'employeeId' => $validated['employee_id'] ?? null,
            'roomId' => $validated['room_id'] ?? null,
            'from' => $validated['from'] ?? null,
            'to' => $validated['to'] ?? null,
            'employeesForFilter' => EbmdEmployee::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'roomsForFilter' => EbmdRoom::where('is_active', true)->orderBy('name')->get(['id', 'code', 'name']),
        ]);
    }

    public function integrityPacts()
    {
        return view('umpeg.peminjaman-ebmd.management.integrity-pacts', [
            'employees' => EbmdEmployee::where('is_active', true)
                ->withCount('assetResponsibilities')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function showIntegrityPact(EbmdEmployee $employee)
    {
        abort_unless($employee->is_active, 404);

        $employee->load(['room', 'assetResponsibilities.asset.room']);
        $this->activityLogger->record(
            'document.integrity_pact_generated',
            "Membuat draf Pakta Integritas ASN untuk {$employee->name}",
            $employee,
            [
                'employee_number' => $employee->employee_number,
                'responsible_asset_count' => $employee->assetResponsibilities->count(),
            ],
        );

        return view('umpeg.peminjaman-ebmd.management.integrity-pact', [
            'employee' => $employee,
            'responsibilities' => $employee->assetResponsibilities,
            'issuedAt' => today(),
        ]);
    }

    public function kirInspections()
    {
        return view('umpeg.peminjaman-ebmd.management.kir', [
            'rooms' => EbmdRoom::where('is_active', true)
                ->withCount(['assets as active_assets_count' => fn (Builder $query) => $query->where('is_active', true)])
                ->orderBy('name')
                ->get(),
            'inspections' => EbmdKirInspection::with(['room', 'inspector'])
                ->withCount('items')
                ->latest('inspection_date')
                ->latest()
                ->paginate(20),
        ]);
    }

    public function createKirInspection(Request $request)
    {
        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:ebmd_rooms,id'],
            'inspection_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inspection = DB::transaction(function () use ($validated): EbmdKirInspection {
            $room = EbmdRoom::whereKey($validated['room_id'])->lockForUpdate()->firstOrFail();
            $assets = EbmdAsset::where('is_active', true)
                ->where(function (Builder $query) use ($room): void {
                    $query->where('room_id', $room->id)
                        ->orWhere('room_code', $room->code);
                })
                ->orderBy('name')
                ->get();

            if ($assets->isEmpty()) {
                throw ValidationException::withMessages([
                    'room_id' => 'Belum ada barang aktif yang ditautkan ke ruangan ini. Atur penempatan dan ruangan barang terlebih dahulu.',
                ]);
            }

            $inspection = EbmdKirInspection::create([
                'document_number' => sprintf('KIR-%s-%s', today()->format('Ymd'), Str::upper(Str::random(8))),
                'room_id' => $room->id,
                'inspected_by' => auth()->id(),
                'inspection_date' => $validated['inspection_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($assets as $asset) {
                $inspection->items()->create([
                    'asset_id' => $asset->id,
                    'asset_code' => $asset->asset_code,
                    'asset_name' => $asset->name,
                    'brand' => $asset->brand,
                    'register_number' => $asset->register_number,
                    'condition_before' => $asset->condition_status,
                    'is_checked' => false,
                ]);
            }

            $this->activityLogger->record(
                'document.kir_created',
                "Membuat KIR {$inspection->document_number} untuk ruangan {$room->name} (".count($assets).' barang)',
                $inspection,
                ['room_id' => $room->id, 'asset_count' => count($assets)],
            );

            return $inspection;
        });

        return redirect()->route('umpeg.management.kir.show', $inspection)
            ->with('success', 'KIR berhasil dibuat. Silakan periksa daftar barang dan simpan hasil pengecekan.');
    }

    public function showKirInspection(EbmdKirInspection $inspection)
    {
        $inspection->load(['room', 'inspector', 'items.asset']);

        return view('umpeg.peminjaman-ebmd.management.kir-inspection', [
            'inspection' => $inspection,
        ]);
    }

    public function updateKirInspection(Request $request, EbmdKirInspection $inspection)
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array'],
            'items.*.id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('ebmd_kir_inspection_items', 'id')->where('inspection_id', $inspection->id),
            ],
            'items.*.is_checked' => ['required', 'boolean'],
            'items.*.is_found' => ['nullable', 'boolean'],
            'items.*.condition_after' => ['nullable', 'string', 'max:100'],
            'items.*.notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $storedItemCount = $inspection->items()->count();
        if (count($validated['items']) !== $storedItemCount) {
            throw ValidationException::withMessages([
                'items' => 'Daftar pengecekan tidak lengkap. Muat ulang halaman dan coba kembali.',
            ]);
        }

        DB::transaction(function () use ($inspection, $validated, $storedItemCount): void {
            $inspection->update(['notes' => $validated['notes'] ?? null]);
            $checkedCount = 0;
            $foundCount = 0;

            foreach ($validated['items'] as $itemData) {
                $item = $inspection->items()->whereKey($itemData['id'])->firstOrFail();
                $checked = (bool) $itemData['is_checked'];

                $item->update([
                    'is_checked' => $checked,
                    'is_found' => $checked && array_key_exists('is_found', $itemData)
                        ? (bool) $itemData['is_found']
                        : null,
                    'condition_after' => $checked ? ($itemData['condition_after'] ?? null) : null,
                    'notes' => $checked ? ($itemData['notes'] ?? null) : null,
                ]);

                if ($checked) {
                    $checkedCount++;
                    $foundCount += (int) (bool) ($itemData['is_found'] ?? false);
                }
            }

            $this->activityLogger->record(
                'document.kir_checked',
                "Memperbarui hasil pemeriksaan KIR {$inspection->document_number}: {$checkedCount} barang dicek, {$foundCount} ditemukan",
                $inspection,
                [
                    'checked_count' => $checkedCount,
                    'found_count' => $foundCount,
                    'item_count' => $storedItemCount,
                ],
            );
        });

        return back()->with('success', 'Hasil pemeriksaan KIR berhasil disimpan.');
    }

    public function activities()
    {
        return view('umpeg.peminjaman-ebmd.management.activities', [
            'activities' => EbmdActivity::with('user')->latest()->paginate(30),
        ]);
    }
}
