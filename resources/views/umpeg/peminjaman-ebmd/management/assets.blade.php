@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'Data Barang')
@section('heading', 'Data Barang / Inventaris')

@section('content')
    <section class="panel mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
                <h2 class="panel-title mb-1">Tambah Barang</h2>
                <p class="muted mb-0">Data awal diimpor dari KIB-B 2025. Form ini untuk menambahkan barang baru.</p>
            </div>
            <span class="badge text-bg-primary">{{ number_format($assets->total()) }} data</span>
        </div>
        <form method="POST" action="{{ route('umpeg.management.assets.store') }}" class="row g-3">
            @csrf
            <div class="col-md-4"><label class="form-label" for="asset_name">Nama barang</label><input id="asset_name" name="name" class="form-control" value="{{ old('name') }}" required maxlength="255"></div>
            <div class="col-md-4"><label class="form-label" for="asset_code">Kode gabungan</label><input id="asset_code" name="asset_code" class="form-control" value="{{ old('asset_code') }}" maxlength="255"></div>
            <div class="col-md-4"><label class="form-label" for="asset_category">Kategori</label><select id="asset_category" name="category" class="form-select" required><option value="kendaraan">Kendaraan</option><option value="elektronik">Elektronik</option><option value="lainnya">Lainnya</option></select></div>
            <div class="col-md-3"><label class="form-label" for="asset_register">Nomor register</label><input id="asset_register" name="register_number" class="form-control" maxlength="100"></div>
            <div class="col-md-3"><label class="form-label" for="asset_brand">Merk / tipe</label><input id="asset_brand" name="brand" class="form-control" maxlength="255"></div>
            <div class="col-md-3"><label class="form-label" for="asset_year">Tahun pembelian</label><input id="asset_year" name="purchase_year" type="number" min="1900" max="2200" class="form-control"></div>
            <div class="col-md-3"><label class="form-label" for="asset_condition">Kondisi</label><input id="asset_condition" name="condition_status" class="form-control" maxlength="100"></div>
            <div class="col-md-4"><label class="form-label" for="asset_room">Ruangan</label><select id="asset_room" name="room_id" class="form-select"><option value="">Pilih ruangan</option>@foreach ($rooms as $room)<option value="{{ $room->id }}">{{ $room->code }} — {{ $room->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label" for="asset_location">Lokasi / unit</label><input id="asset_location" name="location" class="form-control" maxlength="255"></div>
            <div class="col-md-4"><label class="form-label" for="asset_value">Nilai perolehan (Rp)</label><input id="asset_value" name="acquisition_value" type="number" min="0" step="0.01" class="form-control"></div>
            <div class="col-12"><button class="btn btn-primary" type="submit"><i class="bi bi-plus-lg me-1"></i>Tambah Barang</button></div>
        </form>
    </section>

    <section class="panel">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="panel-title mb-0">Daftar Inventaris</h2>
            <form method="GET" action="{{ route('umpeg.management.assets') }}" class="d-flex gap-2">
                <input class="form-control" name="q" value="{{ $search }}" placeholder="Cari nama, kode, register, atau plat" aria-label="Cari barang">
                <button class="btn btn-outline-primary" type="submit">Cari</button>
                @if ($search !== '')<a class="btn btn-outline-secondary" href="{{ route('umpeg.management.assets') }}">Reset</a>@endif
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Nama / kode</th><th>Kategori</th><th>Register</th><th>Merk / tahun</th><th>Nilai</th><th>Kondisi</th><th>Ruangan / unit</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($assets as $asset)
                    <tr>
                        <td>
                            <strong>{{ $asset->name }}</strong>
                            <div class="small text-muted">{{ $asset->asset_code ?: 'Tanpa kode' }}</div>
                            <details class="small mt-1">
                                <summary class="text-primary" role="button">Rincian KIB-B</summary>
                                <dl class="row mt-2 mb-0" style="min-width:280px">
                                    <dt class="col-5">Kode rekening</dt><dd class="col-7">{{ $asset->account_code ?: '—' }}</dd>
                                    <dt class="col-5">Ukuran / CC</dt><dd class="col-7">{{ $asset->size ?: '—' }}</dd>
                                    <dt class="col-5">Bahan</dt><dd class="col-7">{{ $asset->material ?: '—' }}</dd>
                                    <dt class="col-5">Asal usul</dt><dd class="col-7">{{ $asset->origin ?: '—' }}</dd>
                                    <dt class="col-5">No. polisi</dt><dd class="col-7">{{ $asset->plate_number ?: '—' }}</dd>
                                    <dt class="col-5">No. rangka</dt><dd class="col-7">{{ $asset->chassis_number ?: '—' }}</dd>
                                    <dt class="col-5">No. mesin</dt><dd class="col-7">{{ $asset->engine_number ?: '—' }}</dd>
                                    <dt class="col-5">No. BPKB</dt><dd class="col-7">{{ $asset->bpkb_number ?: '—' }}</dd>
                                    <dt class="col-5">Tgl. perolehan</dt><dd class="col-7">{{ $asset->acquisition_date?->format('d-m-Y') ?: '—' }}</dd>
                                    <dt class="col-5">Nilai neraca</dt><dd class="col-7">{{ $asset->balance_value !== null ? 'Rp '.number_format((float) $asset->balance_value, 0, ',', '.') : '—' }}</dd>
                                    <dt class="col-5">Unit</dt><dd class="col-7">{{ $asset->unit_name ?: '—' }}</dd>
                                    <dt class="col-5">Subunit</dt><dd class="col-7">{{ $asset->sub_unit_name ?: '—' }}</dd>
                                    <dt class="col-5">Kode lokasi</dt><dd class="col-7">{{ $asset->location_code ?: '—' }}</dd>
                                    <dt class="col-5">Keterangan</dt><dd class="col-7">{{ $asset->notes ?: '—' }}</dd>
                                </dl>
                            </details>
                        </td>
                        <td>{{ ucfirst($asset->category) }}</td>
                        <td>{{ $asset->register_number ?: '—' }}</td>
                        <td>{{ $asset->brand ?: '—' }}<div class="small text-muted">{{ $asset->purchase_year ?: 'Tahun tidak tercatat' }}</div></td>
                        <td>{{ $asset->acquisition_value !== null ? 'Rp '.number_format((float) $asset->acquisition_value, 0, ',', '.') : '—' }}</td>
                        <td>{{ $asset->condition_status ?: '—' }}</td>
                        <td>{{ $asset->room?->name ?: ($asset->location ?: $asset->sub_unit_name ?: '—') }}</td>
                        <td><span class="badge {{ $asset->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $asset->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <details>
                                <summary class="text-primary" role="button">Edit</summary>
                                <form method="POST" action="{{ route('umpeg.management.assets.update', $asset) }}" class="row g-2 mt-1" style="min-width:300px">
                                    @csrf @method('PUT')
                                    <div class="col-12"><label class="form-label">Nama</label><input name="name" class="form-control form-control-sm" value="{{ $asset->name }}" required></div>
                                    <div class="col-12"><label class="form-label">Kode Gabungan</label><input name="asset_code" class="form-control form-control-sm" value="{{ $asset->asset_code }}"></div>
                                    <div class="col-12"><label class="form-label">Kategori</label><select name="category" class="form-select form-select-sm"><option value="kendaraan" @selected($asset->category === 'kendaraan')>Kendaraan</option><option value="elektronik" @selected($asset->category === 'elektronik')>Elektronik</option><option value="lainnya" @selected($asset->category === 'lainnya')>Lainnya</option></select></div>
                                    <div class="col-6"><label class="form-label">No. register</label><input name="register_number" class="form-control form-control-sm" value="{{ $asset->register_number }}"></div>
                                    <div class="col-6"><label class="form-label">Merk / tipe</label><input name="brand" class="form-control form-control-sm" value="{{ $asset->brand }}"></div>
                                    <div class="col-6"><label class="form-label">Tahun</label><input name="purchase_year" type="number" min="1900" max="2200" class="form-control form-control-sm" value="{{ $asset->purchase_year }}"></div>
                                    <div class="col-6"><label class="form-label">Kondisi</label><input name="condition_status" class="form-control form-control-sm" value="{{ $asset->condition_status }}"></div>
                                    <div class="col-12"><label class="form-label">Lokasi / unit</label><input name="location" class="form-control form-control-sm" value="{{ $asset->location }}"></div>
                                    <div class="col-12"><label class="form-label">Ruangan</label><select name="room_id" class="form-select form-select-sm"><option value="">Tidak ditentukan</option>@foreach ($rooms as $room)<option value="{{ $room->id }}" @selected($asset->room_id === $room->id)>{{ $room->code }} — {{ $room->name }}</option>@endforeach</select></div>
                                    <div class="col-6"><label class="form-label">Nilai (Rp)</label><input name="acquisition_value" type="number" min="0" step="0.01" class="form-control form-control-sm" value="{{ $asset->acquisition_value }}"></div>
                                    <div class="col-6"><label class="form-label">Pajak</label><input name="tax_due_date" type="date" class="form-control form-control-sm" value="{{ $asset->tax_due_date?->format('Y-m-d') }}"></div>
                                    <div class="col-12"><label class="form-label">Status</label><select name="is_active" class="form-select form-select-sm"><option value="1" @selected($asset->is_active)>Aktif</option><option value="0" @selected(!$asset->is_active)>Nonaktif</option></select></div>
                                    <div class="col-12"><button class="btn btn-sm btn-primary" type="submit">Simpan</button></div>
                                </form>
                                <form method="POST" action="{{ route('umpeg.management.assets.destroy', $asset) }}" class="mt-2" onsubmit="return confirm('Hapus barang ini? Riwayat yang terkait tidak dapat dihapus.');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </details>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center py-4 text-muted">Data barang belum tersedia. Jalankan impor KIB-B untuk memuat inventaris.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $assets->links() }}
    </section>
@endsection
