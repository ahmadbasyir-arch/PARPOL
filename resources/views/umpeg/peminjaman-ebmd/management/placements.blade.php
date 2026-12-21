@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'Penempatan Barang')
@section('heading', 'Penempatan / Tanggung Jawab Barang')

@section('content')
    <section class="panel mb-4">
        <h2 class="panel-title">Tetapkan Barang kepada ASN</h2>
        <p class="muted">Setiap barang hanya memiliki satu penanggung jawab aktif. Jika barang dipindahkan atau penanggung jawab berubah, simpan penempatan baru di sini.</p>
        <form method="POST" action="{{ route('umpeg.management.placements.store') }}" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label class="form-label" for="placement_asset">Barang</label>
                <select id="placement_asset" name="asset_id" class="form-select" required>
                    <option value="">Pilih barang</option>
                    @foreach ($assets as $asset)
                        <option value="{{ $asset->id }}" @selected(old('asset_id') == $asset->id)>{{ $asset->name }}{{ $asset->asset_code ? ' — '.$asset->asset_code : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="placement_employee">ASN penanggung jawab</label>
                <select id="placement_employee" name="employee_id" class="form-select" required>
                    <option value="">Pilih pegawai</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" @selected(old('employee_id', $selectedEmployeeId) == $employee->id)>{{ $employee->name }}{{ $employee->employee_number ? ' — '.$employee->employee_number : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="placement_room">Ruangan</label>
                <select id="placement_room" name="room_id" class="form-select" required>
                    <option value="">Pilih ruangan</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>{{ $room->code }} — {{ $room->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="placement_date">Tanggal penempatan</label>
                <input id="placement_date" name="assigned_at" type="date" class="form-control" value="{{ old('assigned_at', today()->toDateString()) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="placement_notes">Catatan (opsional)</label>
                <input id="placement_notes" name="notes" class="form-control" value="{{ old('notes') }}" maxlength="1000">
            </div>
            <div class="col-12"><button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i>Simpan Penempatan</button></div>
        </form>
    </section>

    <section class="panel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="panel-title mb-0">Barang yang Sudah Ditempatkan</h2>
            <span class="badge text-bg-primary">{{ number_format($placements->total()) }} barang</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Barang</th><th>Penanggung jawab</th><th>Ruangan</th><th>Tanggal</th><th>Catatan</th></tr></thead>
                <tbody>
                    @forelse ($placements as $placement)
                        <tr>
                            <td>{{ $placement->asset->name }}<div class="small text-muted">{{ $placement->asset->asset_code ?: 'Kode belum tersedia' }}</div></td>
                            <td>{{ $placement->employee->name }}<div class="small text-muted">{{ $placement->employee->employee_number ?: 'NIP belum tersedia' }}</div></td>
                            <td>{{ $placement->asset->room?->code }}{{ $placement->asset->room ? ' — '.$placement->asset->room->name : 'Belum ditentukan' }}</td>
                            <td>{{ $placement->assigned_at->format('d-m-Y') }}</td>
                            <td>{{ $placement->notes ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada barang yang ditempatkan kepada ASN.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $placements->links() }}
    </section>
@endsection
