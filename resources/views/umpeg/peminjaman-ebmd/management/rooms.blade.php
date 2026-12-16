@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'Data Ruangan')
@section('heading', 'Data Ruangan')

@section('content')
    <section class="panel mb-4">
        <h2 class="panel-title">Tambah Ruangan</h2>
        <form method="POST" action="{{ route('umpeg.management.rooms.store') }}" class="row g-3">
            @csrf
            <div class="col-md-3"><label class="form-label" for="room_code">Kode ruangan</label><input id="room_code" name="code" class="form-control" value="{{ old('code') }}" required maxlength="80"></div>
            <div class="col-md-3"><label class="form-label" for="room_name">Nama ruangan</label><input id="room_name" name="name" class="form-control" value="{{ old('name') }}" required maxlength="255"></div>
            <div class="col-md-3"><label class="form-label" for="room_building">Gedung</label><input id="room_building" name="building" class="form-control" value="{{ old('building') }}" maxlength="255"></div>
            <div class="col-md-3"><label class="form-label" for="room_floor">Lantai</label><input id="room_floor" name="floor" class="form-control" value="{{ old('floor') }}" maxlength="100"></div>
            <div class="col-12"><label class="form-label" for="room_description">Keterangan</label><textarea id="room_description" name="description" rows="2" class="form-control" maxlength="2000">{{ old('description') }}</textarea></div>
            <div class="col-12"><button class="btn btn-primary" type="submit"><i class="bi bi-plus-lg me-1"></i>Tambah Ruangan</button></div>
        </form>
    </section>

    <section class="panel">
        <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="panel-title mb-0">Daftar Ruangan</h2><span class="badge text-bg-primary">{{ number_format($rooms->total()) }} data</span></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Kode</th><th>Ruangan</th><th>Gedung / lantai</th><th>Barang</th><th>Pegawai</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($rooms as $room)
                    <tr>
                        <td>{{ $room->code }}</td>
                        <td><strong>{{ $room->name }}</strong><div class="small text-muted">{{ $room->description }}</div></td>
                        <td>{{ $room->building ?: '—' }}<div class="small text-muted">{{ $room->floor ?: '' }}</div></td>
                        <td>{{ $room->assets_count }}</td>
                        <td>{{ $room->employees_count }}</td>
                        <td><span class="badge {{ $room->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $room->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <details>
                                <summary class="text-primary" role="button">Edit</summary>
                                <form method="POST" action="{{ route('umpeg.management.rooms.update', $room) }}" class="row g-2 mt-1" style="min-width:250px">
                                    @csrf @method('PUT')
                                    <div class="col-12"><label class="form-label">Kode</label><input name="code" class="form-control form-control-sm" value="{{ $room->code }}" required></div>
                                    <div class="col-12"><label class="form-label">Nama</label><input name="name" class="form-control form-control-sm" value="{{ $room->name }}" required></div>
                                    <div class="col-12"><label class="form-label">Gedung</label><input name="building" class="form-control form-control-sm" value="{{ $room->building }}"></div>
                                    <div class="col-12"><label class="form-label">Lantai</label><input name="floor" class="form-control form-control-sm" value="{{ $room->floor }}"></div>
                                    <div class="col-12"><label class="form-label">Keterangan</label><textarea name="description" class="form-control form-control-sm">{{ $room->description }}</textarea></div>
                                    <div class="col-12"><label class="form-label">Status</label><select name="is_active" class="form-select form-select-sm"><option value="1" @selected($room->is_active)>Aktif</option><option value="0" @selected(!$room->is_active)>Nonaktif</option></select></div>
                                    <div class="col-12"><button class="btn btn-sm btn-primary" type="submit">Simpan</button></div>
                                </form>
                                <form method="POST" action="{{ route('umpeg.management.rooms.destroy', $room) }}" class="mt-2" onsubmit="return confirm('Hapus ruangan ini?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </details>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data ruangan. Tambahkan ruangan pada formulir atas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $rooms->links() }}
    </section>
@endsection
