@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'KIR')
@section('heading', 'Kartu Inventaris Ruangan (KIR)')

@section('content')
    <section class="panel mb-4">
        <h2 class="panel-title">Buat KIR / Pemeriksaan Ruangan</h2>
        <p class="muted">Pilih ruangan. Daftar pemeriksaan akan mengambil barang aktif yang lokasinya ditautkan ke ruangan tersebut di menu Data Barang.</p>
        <form method="POST" action="{{ route('umpeg.management.kir.store') }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-6">
                <label class="form-label" for="kir_room">Ruangan</label>
                <select id="kir_room" name="room_id" class="form-select" required>
                    <option value="">Pilih ruangan</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>{{ $room->code }} — {{ $room->name }} ({{ $room->building ?: 'Gedung belum diisi' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3"><label class="form-label" for="kir_date">Tanggal pemeriksaan</label><input id="kir_date" name="inspection_date" type="date" class="form-control" value="{{ old('inspection_date', today()->format('Y-m-d')) }}" required></div>
            <div class="col-md-3"><button class="btn btn-primary w-100" type="submit"><i class="bi bi-clipboard2-plus me-1"></i>Buat Daftar KIR</button></div>
            <div class="col-12"><label class="form-label" for="kir_notes">Catatan awal (opsional)</label><textarea id="kir_notes" name="notes" rows="2" class="form-control" maxlength="2000">{{ old('notes') }}</textarea></div>
        </form>
        <div class="alert alert-warning small mt-3 mb-0">Jika KIR tidak menemukan barang, buka menu Data Barang lalu tetapkan Ruangan pada setiap barang yang berada di sana. Barang tanpa ruangan tidak akan masuk ke daftar pemeriksaan.</div>
    </section>

    <section class="panel">
        <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="panel-title mb-0">Riwayat KIR</h2><span class="badge text-bg-primary">{{ number_format($inspections->total()) }} dokumen</span></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Nomor KIR</th><th>Tanggal</th><th>Ruangan</th><th>Barang</th><th>Diperiksa oleh</th><th>Status cek</th><th></th></tr></thead>
                <tbody>
                @forelse ($inspections as $inspection)
                    <tr>
                        <td>{{ $inspection->document_number }}</td>
                        <td>{{ $inspection->inspection_date->format('d-m-Y') }}</td>
                        <td>{{ $inspection->room->code }} — {{ $inspection->room->name }}</td>
                        <td>{{ number_format($inspection->items_count) }}</td>
                        <td>{{ $inspection->inspector?->name ?: '—' }}</td>
                        <td>{{ $inspection->items_count > 0 ? number_format($inspection->items()->where('is_checked', true)->count()).' / '.$inspection->items_count : '0' }}</td>
                        <td><a class="btn btn-sm btn-outline-primary" href="{{ route('umpeg.management.kir.show', $inspection) }}">Buka / periksa</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada dokumen KIR. Pilih ruangan untuk memulai pemeriksaan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $inspections->links() }}
    </section>
@endsection
