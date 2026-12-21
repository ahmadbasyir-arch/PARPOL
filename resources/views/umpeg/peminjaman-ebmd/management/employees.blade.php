@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'Data Pegawai')
@section('heading', 'Data Pegawai')

@section('content')
    <section class="panel mb-4">
        <h2 class="panel-title">Tambah Pegawai</h2>
        <form method="POST" action="{{ route('umpeg.management.employees.store') }}" class="row g-3">
            @csrf
            <div class="col-md-3"><label class="form-label" for="employee_number">NIP / nomor pegawai</label><input id="employee_number" name="employee_number" class="form-control" value="{{ old('employee_number') }}" maxlength="50"></div>
            <div class="col-md-3"><label class="form-label" for="employee_name">Nama lengkap</label><input id="employee_name" name="name" class="form-control" value="{{ old('name') }}" required maxlength="255"></div>
            <div class="col-md-2"><label class="form-label" for="employee_position">Jabatan</label><input id="employee_position" name="position" class="form-control" value="{{ old('position') }}" maxlength="255"></div>
            <div class="col-md-2"><label class="form-label" for="employee_phone">Telepon</label><input id="employee_phone" name="phone" class="form-control" value="{{ old('phone') }}" maxlength="40"></div>
            <div class="col-md-4"><label class="form-label" for="employee_email">Email</label><input id="employee_email" name="email" type="email" class="form-control" value="{{ old('email') }}" maxlength="255"></div>
            <div class="col-12"><button class="btn btn-primary" type="submit"><i class="bi bi-person-plus me-1"></i>Tambah Pegawai</button></div>
        </form>
    </section>

    <section class="panel">
        <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="panel-title mb-0">Daftar Pegawai</h2><span class="badge text-bg-primary">{{ number_format($employees->total()) }} data</span></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>NIP</th><th>Nama / Jabatan</th><th>Kontak</th><th>Barang ditempatkan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td>{{ $employee->employee_number ?: '—' }}</td>
                        <td><strong>{{ $employee->name }}</strong><div class="small text-muted">{{ $employee->position ?: 'Jabatan belum diisi' }}</div></td>
                        <td>{{ $employee->email ?: '—' }}<div class="small text-muted">{{ $employee->phone ?: '' }}</div></td>
                        <td>{{ number_format($employee->asset_responsibilities_count) }} barang</td>
                        <td><span class="badge {{ $employee->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $employee->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="d-flex flex-column gap-2">
                                @if ($employee->is_active)
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('umpeg.management.integrity-pacts.show', $employee) }}" target="_blank">
                                        <i class="bi bi-pen me-1"></i>Buat Pakta
                                    </a>
                                    <a class="btn btn-sm btn-outline-success" href="{{ route('umpeg.management.placements', ['employee_id' => $employee->id]) }}">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>Tempatkan Barang
                                    </a>
                                @endif
                                <details>
                                <summary class="text-primary" role="button">Edit data pegawai</summary>
                                <form method="POST" action="{{ route('umpeg.management.employees.update', $employee) }}" class="row g-2 mt-1" style="min-width:280px">
                                    @csrf @method('PUT')
                                    <div class="col-12"><label class="form-label">NIP / nomor pegawai</label><input name="employee_number" class="form-control form-control-sm" value="{{ $employee->employee_number }}"></div>
                                    <div class="col-12"><label class="form-label">Nama</label><input name="name" class="form-control form-control-sm" value="{{ $employee->name }}" required></div>
                                    <div class="col-12"><label class="form-label">Jabatan</label><input name="position" class="form-control form-control-sm" value="{{ $employee->position }}"></div>
                                    <div class="col-12"><label class="form-label">Email</label><input name="email" type="email" class="form-control form-control-sm" value="{{ $employee->email }}"></div>
                                    <div class="col-12"><label class="form-label">Telepon</label><input name="phone" class="form-control form-control-sm" value="{{ $employee->phone }}"></div>
                                    <div class="col-12"><label class="form-label">Status</label><select name="is_active" class="form-select form-select-sm"><option value="1" @selected($employee->is_active)>Aktif</option><option value="0" @selected(!$employee->is_active)>Nonaktif</option></select></div>
                                    <div class="col-12"><button class="btn btn-sm btn-primary" type="submit">Simpan</button></div>
                                </form>
                                <form method="POST" action="{{ route('umpeg.management.employees.destroy', $employee) }}" class="mt-2" onsubmit="return confirm('Hapus data pegawai ini?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </details>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data pegawai. Tambahkan pegawai di formulir atas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $employees->links() }}
    </section>
@endsection
