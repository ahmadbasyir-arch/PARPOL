@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'Peminjaman')
@section('heading', 'Peminjaman Barang')

@section('content')
    <section class="panel mb-4">
        <h2 class="panel-title">Catat Peminjaman</h2>
        <p class="muted">Admin mencatat transaksi atas nama pegawai. Barang yang masih dipinjam tidak tersedia untuk transaksi baru.</p>
        <form method="POST" action="{{ route('umpeg.management.loans.store') }}" class="row g-3">
            @csrf
            <div class="col-md-6"><label class="form-label" for="loan_employee">Pegawai peminjam</label><select id="loan_employee" name="employee_id" class="form-select" required><option value="">Pilih pegawai</option>@foreach ($employees as $employee)<option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>{{ $employee->name }}{{ $employee->employee_number ? ' — '.$employee->employee_number : '' }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label" for="loan_asset">Barang</label><select id="loan_asset" name="asset_id" class="form-select" required><option value="">Pilih barang yang tersedia</option>@foreach ($assets as $asset)<option value="{{ $asset->id }}" @selected(old('asset_id') == $asset->id)>{{ $asset->name }}{{ $asset->asset_code ? ' — '.$asset->asset_code : '' }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label" for="loan_borrowed_at">Tanggal pinjam</label><input id="loan_borrowed_at" name="borrowed_at" type="date" class="form-control" value="{{ old('borrowed_at', today()->format('Y-m-d')) }}" required></div>
            <div class="col-md-3"><label class="form-label" for="loan_due_at">Rencana kembali</label><input id="loan_due_at" name="due_at" type="date" class="form-control" value="{{ old('due_at') }}" required></div>
            <div class="col-md-6"><label class="form-label" for="loan_purpose">Keperluan</label><input id="loan_purpose" name="purpose" class="form-control" value="{{ old('purpose') }}" maxlength="3000" required></div>
            <div class="col-12"><label class="form-label" for="loan_notes">Catatan</label><textarea id="loan_notes" name="notes" rows="2" class="form-control" maxlength="2000">{{ old('notes') }}</textarea></div>
            <div class="col-12"><button class="btn btn-primary" type="submit"><i class="bi bi-plus-lg me-1"></i>Simpan Peminjaman</button></div>
        </form>
    </section>

    <section class="panel">
        <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="panel-title mb-0">Riwayat Peminjaman</h2><a href="{{ route('umpeg.management.reports') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-printer me-1"></i>Laporan</a></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Tanggal / No.</th><th>Pegawai</th><th>Barang</th><th>Keperluan</th><th>Rencana kembali</th><th>Dikembalikan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td>#{{ $loan->id }}<div class="small text-muted">{{ $loan->borrowed_at->format('d-m-Y') }}</div></td>
                        <td>{{ $loan->employee->name }}<div class="small text-muted">{{ $loan->employee->employee_number }}</div></td>
                        <td>{{ $loan->asset->name }}<div class="small text-muted">{{ $loan->asset->asset_code }}</div></td>
                        <td>{{ $loan->purpose }}@if($loan->notes)<div class="small text-muted">{{ $loan->notes }}</div>@endif</td>
                        <td>{{ $loan->due_at->format('d-m-Y') }}</td>
                        <td>{{ $loan->returned_at?->format('d-m-Y') ?: '—' }}</td>
                        <td><span class="badge {{ $loan->status === 'dipinjam' ? 'text-bg-warning' : 'text-bg-success' }}">{{ ucfirst($loan->status) }}</span></td>
                        <td>
                            @if ($loan->status === 'dipinjam')
                                <form method="POST" action="{{ route('umpeg.management.loans.return', $loan) }}" onsubmit="return confirm('Tandai barang telah dikembalikan?');">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-success" type="submit">Tandai Kembali</button>
                                </form>
                            @else
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('umpeg.management.documents', ['loan_id' => $loan->id]) }}">Dokumen</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada transaksi peminjaman.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $loans->links() }}
    </section>
@endsection
