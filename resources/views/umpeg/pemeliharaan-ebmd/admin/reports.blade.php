<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Pemeliharaan EBMD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f3f5f8; color:#263445; font-family:Arial,sans-serif; }
        .page { max-width:1400px; margin:30px auto; padding:0 18px; }
        .panel { background:#fff; border:1px solid #e8edf2; border-radius:12px; padding:22px; margin-bottom:18px; }
        h1,h2 { color:#102b46; }
        .table { font-size:13px; }
        @media print { .no-print { display:none !important; } body { background:white; } .page { max-width:none; margin:0; padding:0; } .panel { border:0; box-shadow:none; padding:0; } }
    </style>
</head>
<body>
<main class="page">
    <header class="d-flex justify-content-between align-items-center gap-3 mb-3 no-print">
        <div><h1 class="h3 fw-bold mb-1">Laporan Pemeliharaan EBMD</h1><div class="text-secondary">Dikelola oleh {{ $admin->name }}</div></div>
        <div class="d-flex gap-2"><a class="btn btn-outline-secondary" href="{{ route('umpeg.pemeliharaan.admin.dashboard') }}">Kembali</a><button type="button" class="btn btn-outline-primary" onclick="window.print()">Cetak / Simpan PDF</button></div>
    </header>
    <section class="panel no-print">
        <form method="GET" action="{{ route('umpeg.pemeliharaan.admin.reports') }}" class="row g-2 align-items-end">
            <div class="col-md-3"><label class="form-label">Jenis laporan</label><select name="type" class="form-select">@foreach ($types as $key => $label)<option value="{{ $key }}" @selected(($filters['type'] ?? 'all') === $key)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label">Tanggal mulai</label><input name="from" type="date" class="form-control" value="{{ $filters['from'] ?? '' }}"></div>
            <div class="col-md-2"><label class="form-label">Tanggal akhir</label><input name="to" type="date" class="form-control" value="{{ $filters['to'] ?? '' }}"></div>
            <div class="col-md-1"><label class="form-label">Bulan</label><select name="month" class="form-select"><option value="">Semua</option>@for ($month = 1; $month <= 12; $month++)<option value="{{ $month }}" @selected((string) ($filters['month'] ?? '') === (string) $month)>{{ $month }}</option>@endfor</select></div>
            <div class="col-md-1"><label class="form-label">Tahun</label><input name="year" type="number" min="1900" max="2100" class="form-control" value="{{ $filters['year'] ?? '' }}"></div>
            <div class="col-md-2"><label class="form-label">Kategori</label><select name="category" class="form-select"><option value="">Semua</option>@foreach (['kendaraan' => 'Kendaraan', 'elektronik' => 'Elektronik', 'pemeliharaan' => 'Pemeliharaan', 'bbm' => 'BBM', 'pajak' => 'Pajak', 'lainnya' => 'Lainnya'] as $value => $label)<option value="{{ $value }}" @selected(($filters['category'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label">Status pembayaran</label><select name="payment_status" class="form-select"><option value="">Semua</option><option value="lunas" @selected(($filters['payment_status'] ?? '') === 'lunas')>Lunas</option><option value="belum_dibayar" @selected(($filters['payment_status'] ?? '') === 'belum_dibayar')>Belum dibayar</option></select></div>
            <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-fill">Terapkan</button><a class="btn btn-outline-secondary" href="{{ route('umpeg.pemeliharaan.admin.reports') }}">Reset</a></div>
            <div class="col-md-3"><a class="btn btn-success" href="{{ route('umpeg.pemeliharaan.admin.reports.export', request()->query()) }}"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Unduh Excel (CSV)</a></div>
        </form>
    </section>
    <section class="panel">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div><h2 class="h5 fw-bold mb-1">{{ $types[$filters['type'] ?? 'all'] ?? 'Semua transaksi' }}</h2><div class="text-secondary small">Jumlah data: {{ count($rows) }}</div></div>
            <div class="fw-bold">Total nominal: Rp {{ number_format(collect($rows)->sum(fn ($row) => is_numeric($row[4]) ? (float) $row[4] : 0), 0, ',', '.') }}</div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead><tr><th>Tanggal</th><th>Jenis</th><th>Aset / kendaraan</th><th>Uraian</th><th>Nominal</th><th>Status pembayaran</th><th>Nomor BKU</th><th>Nomor kwitansi</th></tr></thead>
                <tbody>
                @forelse ($rows as $row)
                    <tr><td>{{ $row[0] }}</td><td>{{ $row[1] }}</td><td>{{ $row[2] }}</td><td>{{ $row[3] }}</td><td>{{ $row[4] === '' ? '—' : 'Rp '.number_format((float) $row[4], 0, ',', '.') }}</td><td>{{ $row[5] ?: '—' }}</td><td>{{ $row[6] ?: '—' }}</td><td>{{ $row[7] ?: '—' }}</td></tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-4">Tidak ada data sesuai filter.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
