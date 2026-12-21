<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemeliharaan EBMD | Bakesbangpol Tanah Laut</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --navy:#102B46; --blue:#1E3A5F; --gold:#D6A84B; --bg:#F4F6F8; --muted:#758396; }
        body { background:var(--bg); color:#263445; font-family:Arial,sans-serif; }
        .topbar { background:#fff; border-bottom:1px solid #e5e9ef; }
        .brand { display:flex; align-items:center; gap:12px; color:var(--navy); font-weight:800; }
        .brand img { width:42px; height:42px; object-fit:contain; }
        .brand small { display:block; color:var(--muted); font-size:10px; letter-spacing:.6px; }
        .admin-link { color:var(--navy); font-size:13px; font-weight:700; text-decoration:none; }
        .hero { background:linear-gradient(120deg,var(--navy),#1d4568); color:#fff; border-bottom:4px solid var(--gold); padding:46px 0 58px; }
        .hero-label { color:#f1ce7b; font-size:11px; font-weight:700; letter-spacing:1.2px; }
        .hero p { color:#d5e0e9; max-width:680px; }
        .page-content { max-width:1160px; margin:-25px auto 0; padding:0 20px 50px; position:relative; }
        .stat-card,.panel { background:#fff; border:1px solid #e8edf2; border-radius:14px; box-shadow:0 8px 24px rgba(16,43,70,.05); }
        .stat-card { height:100%; padding:19px; }
        .stat-icon { width:42px; height:42px; display:grid; place-items:center; border-radius:11px; background:#f3f5f8; color:var(--blue); font-size:19px; }
        .stat-label { color:var(--muted); font-size:12px; margin-top:15px; }
        .stat-value { color:var(--navy); font-size:23px; font-weight:800; margin-top:3px; }
        .panel { padding:24px; }
        .panel h2 { color:var(--navy); font-size:18px; font-weight:800; }
        .form-label { color:#37475a; font-size:12px; font-weight:700; }
        .form-control,.form-select { border-color:#dbe2e9; padding:11px 12px; font-size:13px; }
        .btn-primary { background:var(--navy); border-color:var(--navy); }
        .btn-primary:hover { background:var(--blue); border-color:var(--blue); }
        .tax-row { display:flex; justify-content:space-between; gap:12px; padding:12px 0; border-bottom:1px solid #edf0f3; font-size:13px; }
        .tax-row:last-child { border-bottom:0; }
        .muted { color:var(--muted); }
        footer { color:var(--muted); font-size:11px; padding:22px; text-align:center; }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="container py-3 d-flex align-items-center justify-content-between gap-3">
            <div class="brand">
                <img src="{{ asset('images/tanahlaut.png') }}" alt="Logo Tanah Laut">
                <div>UMPEG<small>BAKESBANGPOL TANAH LAUT</small></div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a class="admin-link d-none d-sm-inline" href="{{ route('umpeg.pemeliharaan.admin.login') }}">
                    <i class="bi bi-shield-lock me-1"></i> Login Admin
                </a>
                <a href="{{ route('umpeg.dashboard') }}" class="admin-link" aria-label="Kembali ke UMPEG">
                    <i class="bi bi-arrow-left me-1"></i><span class="d-none d-md-inline">UMPEG</span>
                </a>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <div class="hero-label mb-2">LAYANAN UMUM DAN PERLENGKAPAN</div>
            <h1 class="fw-bold mb-2">Pemeliharaan EBMD</h1>
            <p class="mb-0">Ringkasan pemeliharaan Barang Milik Daerah dan layanan pelaporan terbuka untuk masyarakat/pengguna.</p>
        </div>
    </section>

    <main class="page-content">
        @if (session('success'))
            <div class="alert alert-success shadow-sm" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger shadow-sm" role="alert">
                <strong>Mohon periksa kembali data laporan:</strong>
                <ul class="mb-0 mt-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <section class="row g-3 mb-4" aria-label="Ringkasan data pemeliharaan">
            <div class="col-6 col-lg-4"><div class="stat-card"><div class="stat-icon"><i class="bi bi-car-front"></i></div><div class="stat-label">Kendaraan dinas</div><div class="stat-value">{{ number_format($vehicleCount) }}</div></div></div>
            <div class="col-6 col-lg-4"><div class="stat-card"><div class="stat-icon"><i class="bi bi-pc-display"></i></div><div class="stat-label">Barang elektronik</div><div class="stat-value">{{ number_format($electronicsCount) }}</div></div></div>
            <div class="col-6 col-lg-4"><div class="stat-card"><div class="stat-icon"><i class="bi bi-tools"></i></div><div class="stat-label">Jumlah pemeliharaan tercatat</div><div class="stat-value">{{ number_format($maintenanceCount) }}</div><small class="muted">Manual {{ number_format($manualMaintenanceCount) }} · Excel {{ number_format($workbookMaintenanceCount) }}</small></div></div>
            <div class="col-6 col-lg-4"><div class="stat-card"><div class="stat-icon"><i class="bi bi-wallet2"></i></div><div class="stat-label">Total biaya tercatat</div><div class="stat-value fs-5">Rp {{ number_format((float) $totalCost, 0, ',', '.') }}</div><small class="muted">Realisasi Excel: Rp {{ number_format((float) $workbookRealizedTotal, 0, ',', '.') }}</small></div></div>
            <div class="col-6 col-lg-4"><div class="stat-card"><div class="stat-icon text-success"><i class="bi bi-check-circle"></i></div><div class="stat-label">Pembayaran sudah dilakukan</div><div class="stat-value fs-5">Rp {{ number_format((float) $paidTotal, 0, ',', '.') }}</div></div></div>
            <div class="col-6 col-lg-4"><div class="stat-card"><div class="stat-icon text-danger"><i class="bi bi-hourglass-split"></i></div><div class="stat-label">Pembayaran belum dilakukan</div><div class="stat-value fs-5">Rp {{ number_format((float) $unpaidTotal, 0, ',', '.') }}</div></div></div>
        </section>
        <p class="muted small mb-4">Status pembayaran lunas/belum dibayar hanya dihitung dari transaksi yang dicatat di sistem. Laporan Excel tidak menetapkan status pembayaran secara langsung.</p>

        <section class="row g-4">
            <div class="col-lg-7">
                <div class="panel h-100">
                    <div class="d-flex gap-3 align-items-start mb-3">
                        <div class="stat-icon flex-shrink-0"><i class="bi bi-send"></i></div>
                        <div><h2 class="mb-1">Kirim Laporan Pemeliharaan</h2><p class="muted small mb-0">Tidak perlu membuat akun. Admin akan meninjau laporan dan memperbarui statusnya.</p></div>
                    </div>
                    <form method="POST" action="{{ route('umpeg.pemeliharaan.report') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="asset_id" class="form-label">Aset terdaftar (opsional)</label>
                                <select id="asset_id" name="asset_id" class="form-select">
                                    <option value="">Pilih aset atau isi nama barang</option>
                                    @foreach ($assets as $asset)
                                        <option value="{{ $asset->id }}" @selected(old('asset_id') == $asset->id)>{{ $asset->name }} ({{ ucfirst($asset->category) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="item_name" class="form-label">Nama barang jika belum terdaftar</label>
                                <input id="item_name" name="item_name" class="form-control" value="{{ old('item_name') }}" maxlength="150" placeholder="Contoh: AC ruang rapat">
                            </div>
                            <div class="col-md-6">
                                <label for="reporter_name" class="form-label">Nama pelapor</label>
                                <input id="reporter_name" name="reporter_name" class="form-control" value="{{ old('reporter_name') }}" maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label for="reporter_phone" class="form-label">Nomor telepon</label>
                                <input id="reporter_phone" name="reporter_phone" class="form-control" value="{{ old('reporter_phone') }}" maxlength="30" required>
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label">Keterangan kerusakan / kebutuhan pemeliharaan</label>
                                <textarea id="description" name="description" class="form-control" rows="4" maxlength="3000" required>{{ old('description') }}</textarea>
                            </div>
                            <div class="col-12"><button class="btn btn-primary px-4" type="submit"><i class="bi bi-send me-1"></i>Kirim Laporan</button></div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="panel h-100">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="stat-icon"><i class="bi bi-calendar2-check"></i></div>
                        <div><h2 class="mb-0">Pajak Kendaraan Mendekati Jatuh Tempo</h2><small class="muted">Dalam 30 hari ke depan</small></div>
                    </div>
                    @forelse ($taxDueAssets as $asset)
                        <div class="tax-row">
                            <span class="fw-semibold">{{ $asset->name }}</span>
                            <span class="text-danger fw-bold text-nowrap">{{ $asset->tax_due_date->format('d-m-Y') }}</span>
                        </div>
                    @empty
                        <div class="text-center py-5 muted">
                            <i class="bi bi-calendar2-check fs-2"></i>
                            <p class="mb-0 mt-2">Belum ada pajak kendaraan yang jatuh tempo dalam 30 hari ke depan.</p>
                        </div>
                    @endforelse
                    <div class="border-top mt-3 pt-3 small muted">
                        Ringkasan ditampilkan berdasarkan data yang dikelola admin EBMD.
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>&copy; {{ date('Y') }} Bakesbangpol Kabupaten Tanah Laut.</footer>
</body>
</html>
