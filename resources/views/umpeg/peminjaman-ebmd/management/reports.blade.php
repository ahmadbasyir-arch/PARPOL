@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'Laporan')
@section('heading', 'Laporan Peminjaman')

@section('header-actions')
    <button type="button" class="btn btn-primary no-print" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak</button>
@endsection

@section('content')
    <section class="panel mb-4 no-print">
        <form method="GET" action="{{ route('umpeg.management.reports') }}" class="row g-3 align-items-end">
            <div class="col-sm-4"><label class="form-label" for="report_from">Dari tanggal</label><input id="report_from" name="from" type="date" class="form-control" value="{{ $from }}"></div>
            <div class="col-sm-4"><label class="form-label" for="report_to">Sampai tanggal</label><input id="report_to" name="to" type="date" class="form-control" value="{{ $to }}"></div>
            <div class="col-sm-4 d-flex gap-2"><button class="btn btn-primary" type="submit">Tampilkan</button><a href="{{ route('umpeg.management.reports') }}" class="btn btn-outline-secondary">Reset</a></div>
        </form>
    </section>

    <section class="panel">
        <div class="text-center mb-4">
            <h2 class="panel-title mb-1">Laporan Peminjaman Barang Milik Daerah</h2>
            <div class="muted">Bakesbangpol Kabupaten Tanah Laut</div>
            @if ($from || $to)<div class="small mt-2">Periode: {{ $from ? \Illuminate\Support\Carbon::parse($from)->format('d-m-Y') : 'awal' }} s.d. {{ $to ? \Illuminate\Support\Carbon::parse($to)->format('d-m-Y') : 'sekarang' }}</div>@endif
        </div>
        <div class="row g-2 mb-4">
            <div class="col-6 col-lg-3"><div class="border rounded p-3"><small class="muted">Total barang</small><div class="fw-bold">{{ number_format($assetCount) }}</div></div></div>
            <div class="col-6 col-lg-3"><div class="border rounded p-3"><small class="muted">Barang aktif</small><div class="fw-bold">{{ number_format($activeAssetCount) }}</div></div></div>
            <div class="col-6 col-lg-3"><div class="border rounded p-3"><small class="muted">Pegawai aktif</small><div class="fw-bold">{{ number_format($employeeCount) }}</div></div></div>
            <div class="col-6 col-lg-3"><div class="border rounded p-3"><small class="muted">Nilai perolehan</small><div class="fw-bold">Rp {{ number_format((float) $acquisitionTotal, 0, ',', '.') }}</div></div></div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead><tr><th>No.</th><th>Tanggal pinjam</th><th>Pegawai</th><th>NIP</th><th>Barang / kode</th><th>Keperluan</th><th>Rencana kembali</th><th>Tanggal kembali</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($loans as $index => $loan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $loan->borrowed_at->format('d-m-Y') }}</td>
                        <td>{{ $loan->employee->name }}</td>
                        <td>{{ $loan->employee->employee_number ?: '—' }}</td>
                        <td>{{ $loan->asset->name }}<div class="small text-muted">{{ $loan->asset->asset_code }}</div></td>
                        <td>{{ $loan->purpose }}</td>
                        <td>{{ $loan->due_at->format('d-m-Y') }}</td>
                        <td>{{ $loan->returned_at?->format('d-m-Y') ?: '—' }}</td>
                        <td>{{ ucfirst($loan->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center py-4">Tidak ada transaksi pada periode yang dipilih.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="small text-end mt-4">Jumlah transaksi: <strong>{{ $loans->count() }}</strong></div>
    </section>
@endsection
