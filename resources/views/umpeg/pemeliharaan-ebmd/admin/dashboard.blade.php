<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin Pemeliharaan EBMD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --navy:#102B46; --blue:#1E3A5F; --gold:#D6A84B; --bg:#F3F5F8; --muted:#758396; }
        body { background:var(--bg); color:#263445; font-family:Arial,sans-serif; }
        .sidebar { width:250px; position:fixed; inset:0 auto 0 0; background:var(--navy); color:#fff; padding:24px 18px; z-index:5; }
        .brand { color:var(--gold); font-weight:800; font-size:20px; }
        .sidebar small { color:#c8d3dd; }
        .sidebar a { display:block; color:#e2e8f0; text-decoration:none; padding:11px 12px; border-radius:8px; margin-top:7px; font-size:13px; }
        .sidebar a:hover { background:var(--blue); color:white; }
        .main { margin-left:250px; padding:28px; max-width:1600px; }
        .topbar,.panel,.stat-card { background:#fff; border:1px solid #e8edf2; border-radius:13px; box-shadow:0 4px 16px rgba(16,43,70,.04); }
        .topbar,.panel { padding:22px; }
        .stat-card { padding:17px; height:100%; }
        .stat-icon { color:var(--blue); font-size:22px; }
        .stat-label,.muted { color:var(--muted); font-size:12px; }
        .stat-value { color:var(--navy); font-size:20px; font-weight:800; }
        .panel-title { color:var(--navy); font-weight:800; font-size:17px; }
        .form-label { color:#37475a; font-size:12px; font-weight:700; }
        .form-control,.form-select { font-size:13px; }
        .table { font-size:12px; }
        .table th { white-space:nowrap; color:#526174; font-size:11px; }
        .asset-edit { min-width:260px; }
        .record-card { border:1px solid #e7ebf0; border-radius:10px; padding:16px; }
        .btn-primary { background:var(--navy); border-color:var(--navy); }
        .btn-primary:hover { background:var(--blue); border-color:var(--blue); }
        @media(max-width:900px) { .sidebar { width:100%; height:auto; position:relative; padding:15px; } .sidebar nav { display:flex; flex-wrap:wrap; gap:4px; } .sidebar a { margin:0; } .main { margin:0; padding:16px; } }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="brand">UMPEG <span class="text-white">/ EBMD</span></div>
        <small class="d-block mb-3">Panel Admin Pemeliharaan</small>
        <nav>
            <a href="#ringkasan"><i class="bi bi-grid me-2"></i>Ringkasan</a>
            <a href="#aset"><i class="bi bi-box-seam me-2"></i>Data Aset</a>
            <a href="#riwayat"><i class="bi bi-tools me-2"></i>Pemeliharaan</a>
            <a href="#bbm"><i class="bi bi-fuel-pump me-2"></i>BBM</a>
            <a href="#pajak"><i class="bi bi-calendar-check me-2"></i>Pajak Kendaraan</a>
            <a href="#bku"><i class="bi bi-receipt me-2"></i>BKU & Kwitansi</a>
            <a href="{{ route('umpeg.pemeliharaan.admin.reports') }}"><i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan</a>
            <a href="{{ route('umpeg.pemeliharaan.admin.workbook') }}"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Realisasi Excel</a>
            <a href="{{ route('umpeg.pemeliharaan') }}" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i>Halaman Publik</a>
        </nav>
    </aside>

    <main class="main" data-receipt-parser-url="{{ route('umpeg.pemeliharaan.admin.receipts.parse') }}">
        <header class="topbar d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1" style="color:var(--navy)">Dashboard Pemeliharaan EBMD</h1>
                <div class="muted">Selamat datang, {{ $admin->name }} · {{ now()->translatedFormat('l, d F Y') }}</div>
                <div class="muted mt-1">PDF berteks dan hasil scan dibaca otomatis (OCR lokal memerlukan Tesseract dan Poppler). Periksa dan sesuaikan data sebelum menyimpan.</div>
            </div>
            <form method="POST" action="{{ route('umpeg.pemeliharaan.admin.logout') }}">
                @csrf
                <button class="btn btn-outline-secondary btn-sm" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button>
            </form>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Perubahan belum tersimpan.</strong>
                <ul class="mb-0 mt-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <section id="ringkasan" class="row g-3 mb-4">
            <div class="col-6 col-xl-4"><div class="stat-card"><i class="bi bi-car-front stat-icon"></i><div class="stat-label mt-2">Kendaraan dinas</div><div class="stat-value">{{ number_format($vehicleCount) }}</div></div></div>
            <div class="col-6 col-xl-4"><div class="stat-card"><i class="bi bi-pc-display stat-icon"></i><div class="stat-label mt-2">Barang elektronik</div><div class="stat-value">{{ number_format($electronicsCount) }}</div></div></div>
            <div class="col-6 col-xl-4"><div class="stat-card"><i class="bi bi-tools stat-icon"></i><div class="stat-label mt-2">Jumlah pemeliharaan tercatat</div><div class="stat-value">{{ number_format($maintenanceCount) }}</div><small class="muted">Manual {{ number_format($manualMaintenanceCount) }} · Excel {{ number_format($workbookMaintenanceCount) }}</small></div></div>
            <div class="col-6 col-xl-4"><div class="stat-card"><i class="bi bi-wallet2 stat-icon"></i><div class="stat-label mt-2">Total biaya tercatat</div><div class="stat-value">Rp {{ number_format((float) $totalCost, 0, ',', '.') }}</div><small class="muted">Realisasi Excel: Rp {{ number_format((float) $workbookRealizedTotal, 0, ',', '.') }}</small></div></div>
            <div class="col-6 col-xl-4"><div class="stat-card"><i class="bi bi-check-circle text-success stat-icon"></i><div class="stat-label mt-2">Pembayaran sudah dilakukan</div><div class="stat-value">Rp {{ number_format((float) $paidTotal, 0, ',', '.') }}</div></div></div>
            <div class="col-6 col-xl-4"><div class="stat-card"><i class="bi bi-hourglass-split text-danger stat-icon"></i><div class="stat-label mt-2">Pembayaran belum dilakukan</div><div class="stat-value">Rp {{ number_format((float) $unpaidTotal, 0, ',', '.') }}</div></div></div>
        </section>
        <p class="muted small mb-4">Status pembayaran lunas/belum dibayar hanya dihitung dari transaksi yang dicatat di sistem. Laporan Excel tidak menetapkan status pembayaran secara langsung.</p>

        <section id="aset" class="panel mb-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div><h2 class="panel-title mb-1">Data Aset</h2><p class="muted mb-0">Tambah kendaraan dinas, barang elektronik, dan aset lainnya.</p></div>
            </div>
            <form method="POST" action="{{ route('umpeg.pemeliharaan.admin.assets.store') }}" class="row g-2 align-items-end mb-4">
                @csrf
                <div class="col-md-3"><label class="form-label" for="asset_name">Nama aset</label><input id="asset_name" name="name" class="form-control" value="{{ old('name') }}" required maxlength="150"></div>
                <div class="col-md-2"><label class="form-label" for="asset_code">Kode aset</label><input id="asset_code" name="asset_code" class="form-control" value="{{ old('asset_code') }}" maxlength="80"></div>
                <div class="col-md-2"><label class="form-label" for="asset_category">Kategori</label><select id="asset_category" name="category" class="form-select" required><option value="kendaraan">Kendaraan</option><option value="elektronik">Elektronik</option><option value="lainnya">Lainnya</option></select></div>
                <div class="col-md-2"><label class="form-label" for="asset_vehicle_type">Jenis kendaraan</label><select id="asset_vehicle_type" name="vehicle_type" class="form-select"><option value="">—</option><option value="kaban">Dinas Kaban</option><option value="operasional">Operasional</option></select></div>
                <div class="col-md-3"><label class="form-label" for="asset_plate">Nomor polisi</label><input id="asset_plate" name="plate_number" class="form-control" maxlength="20"></div>
                <div class="col-md-3"><label class="form-label">Merek</label><input name="brand" class="form-control" maxlength="100"></div>
                <div class="col-md-3"><label class="form-label">Tipe / model</label><input name="model" class="form-control" maxlength="100"></div>
                <div class="col-md-2"><label class="form-label">Tahun</label><input name="asset_year" type="number" min="1900" max="2100" class="form-control"></div>
                <div class="col-md-3"><label class="form-label">Nomor rangka</label><input name="chassis_number" class="form-control" maxlength="100"></div>
                <div class="col-md-3"><label class="form-label">Nomor mesin</label><input name="engine_number" class="form-control" maxlength="100"></div>
                <div class="col-md-3"><label class="form-label">Lokasi</label><input name="location" class="form-control" maxlength="150"></div>
                <div class="col-md-3"><label class="form-label">Penanggung jawab</label><input name="responsible_person" class="form-control" maxlength="150"></div>
                <div class="col-md-2"><label class="form-label">Kondisi</label><select name="condition_status" class="form-select"><option value="">—</option><option value="baik">Baik</option><option value="rusak_ringan">Rusak ringan</option><option value="rusak_berat">Rusak berat</option></select></div>
                <div class="col-md-3"><label class="form-label">Jatuh tempo pajak kendaraan</label><input name="tax_due_date" type="date" class="form-control"></div>
                <div class="col-md-2"><button class="btn btn-primary w-100" type="submit"><i class="bi bi-plus-lg me-1"></i>Simpan Aset</button></div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Aset</th><th>Kategori / jenis</th><th>Kode</th><th>Identitas</th><th>Lokasi / penanggung jawab</th><th>Kondisi / pajak</th><th>Perbarui</th></tr></thead>
                    <tbody>
                    @forelse ($assets as $asset)
                        <tr>
                            <td class="fw-semibold">{{ $asset->name }}</td>
                            <td>{{ ucfirst($asset->category) }}{{ $asset->vehicle_type ? ' · '.($asset->vehicle_type === 'kaban' ? 'Kaban' : 'Operasional') : '' }}</td>
                            <td>{{ $asset->asset_code ?: '—' }}</td>
                            <td>{{ $asset->plate_number ?: '—' }}<br><small class="muted">{{ trim(($asset->brand ?? '').' '.($asset->model ?? '').' '.($asset->asset_year ?? '')) }}</small></td>
                            <td>{{ $asset->location ?: '—' }}<br><small class="muted">{{ $asset->responsible_person ?: '—' }}</small></td>
                            <td>{{ $asset->condition_status ? str_replace('_', ' ', ucfirst($asset->condition_status)) : '—' }}<br><small class="muted">{{ $asset->tax_due_date?->format('d-m-Y') ?: '—' }}</small></td>
                            <td>
                                <details class="asset-edit">
                                    <summary class="text-primary">Edit aset</summary>
                                    <form method="POST" action="{{ route('umpeg.pemeliharaan.admin.assets.update', $asset) }}" class="pt-2">
                                        @csrf @method('PUT')
                                        <input name="name" class="form-control form-control-sm mb-2" value="{{ $asset->name }}" required aria-label="Nama aset">
                                        <input name="asset_code" class="form-control form-control-sm mb-2" value="{{ $asset->asset_code }}" placeholder="Kode aset">
                                        <select name="category" class="form-select form-select-sm mb-2" required>
                                            <option value="kendaraan" @selected($asset->category === 'kendaraan')>Kendaraan</option>
                                            <option value="elektronik" @selected($asset->category === 'elektronik')>Elektronik</option>
                                            <option value="lainnya" @selected($asset->category === 'lainnya')>Lainnya</option>
                                        </select>
                                        <select name="vehicle_type" class="form-select form-select-sm mb-2"><option value="">Jenis kendaraan</option><option value="kaban" @selected($asset->vehicle_type === 'kaban')>Kaban</option><option value="operasional" @selected($asset->vehicle_type === 'operasional')>Operasional</option></select>
                                        <input name="plate_number" class="form-control form-control-sm mb-2" value="{{ $asset->plate_number }}" placeholder="Nomor polisi">
                                        <input name="brand" class="form-control form-control-sm mb-2" value="{{ $asset->brand }}" placeholder="Merek">
                                        <input name="model" class="form-control form-control-sm mb-2" value="{{ $asset->model }}" placeholder="Tipe / model">
                                        <input name="asset_year" type="number" min="1900" max="2100" class="form-control form-control-sm mb-2" value="{{ $asset->asset_year }}" placeholder="Tahun">
                                        <input name="chassis_number" class="form-control form-control-sm mb-2" value="{{ $asset->chassis_number }}" placeholder="Nomor rangka">
                                        <input name="engine_number" class="form-control form-control-sm mb-2" value="{{ $asset->engine_number }}" placeholder="Nomor mesin">
                                        <input name="location" class="form-control form-control-sm mb-2" value="{{ $asset->location }}" placeholder="Lokasi">
                                        <input name="responsible_person" class="form-control form-control-sm mb-2" value="{{ $asset->responsible_person }}" placeholder="Penanggung jawab">
                                        <select name="condition_status" class="form-select form-select-sm mb-2"><option value="">Kondisi</option><option value="baik" @selected($asset->condition_status === 'baik')>Baik</option><option value="rusak_ringan" @selected($asset->condition_status === 'rusak_ringan')>Rusak ringan</option><option value="rusak_berat" @selected($asset->condition_status === 'rusak_berat')>Rusak berat</option></select>
                                        <label class="form-label">Jatuh tempo pajak</label>
                                        <input name="tax_due_date" type="date" class="form-control form-control-sm mb-2" value="{{ $asset->tax_due_date?->format('Y-m-d') }}">
                                        <button class="btn btn-sm btn-primary" type="submit">Simpan perubahan</button>
                                    </form>
                                    <form method="POST" action="{{ route('umpeg.pemeliharaan.admin.assets.destroy', $asset) }}" class="pt-2" onsubmit="return confirm('Hapus aset ini? Jika masih terkait riwayat atau fitur lain, penghapusan akan ditolak.')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus aset</button>
                                    </form>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center muted py-4">Belum ada data aset. Tambahkan aset menggunakan formulir di atas.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section id="pajak" class="panel mb-4">
            <h2 class="panel-title mb-1">Pajak Kendaraan Mendekati Jatuh Tempo</h2>
            <p class="muted">Kendaraan dengan pajak jatuh tempo dalam 30 hari ke depan.</p>
            @forelse ($taxDueAssets as $tax)
                <div class="d-flex justify-content-between border-top py-2 gap-3"><span>{{ $tax->asset->name }} · {{ $tax->tax_type }} <small class="muted">{{ $tax->asset->plate_number }}</small></span><strong class="text-danger text-nowrap">{{ $tax->due_date->format('d-m-Y') }}</strong></div>
            @empty
                @if ($legacyTaxDueAssets->isEmpty())
                    <div class="muted py-2">Tidak ada pajak kendaraan yang jatuh tempo dalam 30 hari ke depan.</div>
                @endif
            @endforelse
            @foreach ($legacyTaxDueAssets as $asset)
                <div class="d-flex justify-content-between border-top py-2 gap-3"><span>{{ $asset->name }} <small class="muted">{{ $asset->plate_number }}</small></span><strong class="text-danger text-nowrap">{{ $asset->tax_due_date->format('d-m-Y') }}</strong></div>
            @endforeach
        </section>

        <section id="riwayat" class="panel">
            <div class="mb-3">
                <h2 class="panel-title mb-1">Riwayat & Laporan Pemeliharaan</h2>
                <p class="muted mb-0">Catat pemeliharaan baru atau tindak lanjuti laporan dari pengguna umum.</p>
            </div>
            <form method="POST" enctype="multipart/form-data" action="{{ route('umpeg.pemeliharaan.admin.records.store') }}" class="row g-2 align-items-end border rounded-3 p-3 mb-4" data-receipt-type="maintenance">
                @csrf
                <div class="col-md-3">
                    <label class="form-label" for="maintenance_asset_id">Aset</label>
                    <select id="maintenance_asset_id" name="asset_id" class="form-select">
                        <option value="">Pilih aset atau isi nama barang</option>
                        @foreach ($assets as $asset)<option value="{{ $asset->id }}">{{ $asset->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-3"><label class="form-label" for="maintenance_item_name">Nama barang jika tidak terdaftar</label><input id="maintenance_item_name" name="item_name" class="form-control" maxlength="150"></div>
                <div class="col-md-3"><label class="form-label" for="maintenance_description">Rincian pemeliharaan</label><input id="maintenance_description" name="description" class="form-control" maxlength="3000" required></div>
                <div class="col-md-3"><label class="form-label">Kode rekening</label><input name="account_code" class="form-control" maxlength="80"></div>
                <div class="col-md-3"><label class="form-label">Jenis service</label><input name="service_type" class="form-control" maxlength="100" placeholder="Contoh: service berkala"></div>
                <div class="col-md-3"><label class="form-label">Keluhan / kerusakan</label><input name="complaint" class="form-control" maxlength="3000"></div>
                <div class="col-md-3"><label class="form-label">Tindakan perbaikan</label><input name="action_taken" class="form-control" maxlength="3000"></div>
                <div class="col-md-3"><label class="form-label">Bengkel / teknisi</label><input name="technician" class="form-control" maxlength="150"></div>
                <div class="col-md-3"><label class="form-label" for="maintenance_reported_at">Tanggal</label><input id="maintenance_reported_at" name="reported_at" type="date" class="form-control" value="{{ today()->format('Y-m-d') }}" required></div>
                <div class="col-md-3"><label class="form-label">Nomor BKU</label><input name="bku_number" class="form-control" maxlength="80"></div>
                <div class="col-md-3"><label class="form-label">Nomor kwitansi</label><input name="receipt_number" class="form-control" maxlength="80"></div>
                <div class="col-md-3"><label class="form-label">Banyaknya</label><input name="quantity" type="number" min="0.01" step="0.01" class="form-control"></div>
                <div class="col-md-3"><label class="form-label">Harga satuan (Rp)</label><input name="unit_price" type="number" min="0" step="0.01" class="form-control"></div>
                <div class="col-md-3"><label class="form-label">Unggah kwitansi (PDF/JPG/PNG, maks 10 MB)</label><input name="receipt" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control"></div>
                <div class="col-md-3"><label class="form-label" for="maintenance_status">Status</label><select id="maintenance_status" name="status" class="form-select"><option value="menunggu">Menunggu</option><option value="diproses">Diproses</option><option value="selesai">Selesai</option><option value="ditolak">Ditolak</option></select></div>
                <div class="col-md-3"><label class="form-label" for="maintenance_cost">Biaya (Rp)</label><input id="maintenance_cost" name="cost" type="number" min="0" step="1000" class="form-control" value="0" required></div>
                <div class="col-md-3"><label class="form-label" for="maintenance_payment">Pembayaran</label><select id="maintenance_payment" name="payment_status" class="form-select"><option value="belum_dibayar">Belum dibayar</option><option value="lunas">Lunas</option></select></div>
                <div class="col-md-3"><button class="btn btn-primary w-100" type="submit"><i class="bi bi-plus-lg me-1"></i>Catat Pemeliharaan</button></div>
            </form>

            <div class="d-grid gap-3">
                @forelse ($maintenances as $maintenance)
                    <article class="record-card">
                        <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                            <div>
                                <div class="fw-bold" style="color:var(--navy)">{{ $maintenance->asset_name }}</div>
                                <div class="muted">{{ $maintenance->reported_at->format('d-m-Y') }} · Pelapor: {{ $maintenance->reporter_name ?: 'Admin' }} {{ $maintenance->reporter_phone ? '· '.$maintenance->reporter_phone : '' }}</div>
                            </div>
                            <div class="d-flex align-items-start gap-2">
                                <span class="badge text-bg-light border">{{ ucfirst($maintenance->status) }} · {{ $maintenance->payment_status === 'lunas' ? 'Lunas' : 'Belum dibayar' }}</span>
                                <form method="POST" action="{{ route('umpeg.pemeliharaan.admin.records.destroy', $maintenance) }}" onsubmit="return confirm('Hapus riwayat pemeliharaan ini? Data dan lampiran kwitansi akan dihapus permanen.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <p class="small mb-1">{{ $maintenance->complaint ?: $maintenance->description }}</p>
                        @if ($maintenance->action_taken)<p class="small mb-2"><strong>Tindakan:</strong> {{ $maintenance->action_taken }}</p>@endif
                        @if ($maintenance->receipt_path)<a class="small d-inline-block mb-2" href="{{ route('umpeg.pemeliharaan.admin.receipts.download', ['type' => 'maintenance', 'id' => $maintenance->id]) }}">Unduh kwitansi</a>@endif
                        <form method="POST" enctype="multipart/form-data" action="{{ route('umpeg.pemeliharaan.admin.records.update', $maintenance) }}" class="row g-2 align-items-end" data-receipt-type="maintenance">
                            @csrf @method('PUT')
                            <div class="col-md-3"><label class="form-label">Tanggal</label><input name="reported_at" type="date" class="form-control form-control-sm" value="{{ $maintenance->reported_at->format('Y-m-d') }}" required></div>
                            <div class="col-md-3"><label class="form-label">Nama produk / barang</label><input name="item_name" class="form-control form-control-sm" value="{{ $maintenance->item_name }}" maxlength="150"></div>
                            <div class="col-md-3"><label class="form-label">Jenis service</label><input name="service_type" class="form-control form-control-sm" value="{{ $maintenance->service_type }}" maxlength="100"></div>
                            <div class="col-md-3"><label class="form-label">Bengkel / teknisi</label><input name="technician" class="form-control form-control-sm" value="{{ $maintenance->technician }}" maxlength="150"></div>
                            <div class="col-md-3"><label class="form-label">Nomor BKU</label><input name="bku_number" class="form-control form-control-sm" value="{{ $maintenance->bku_number }}" maxlength="80"></div>
                            <div class="col-md-3"><label class="form-label">Kode rekening</label><input name="account_code" class="form-control form-control-sm" value="{{ $maintenance->account_code }}" maxlength="80"></div>
                            <div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select form-select-sm" required>
                                <option value="menunggu" @selected($maintenance->status === 'menunggu')>Menunggu</option>
                                <option value="diproses" @selected($maintenance->status === 'diproses')>Diproses</option>
                                <option value="selesai" @selected($maintenance->status === 'selesai')>Selesai</option>
                                <option value="ditolak" @selected($maintenance->status === 'ditolak')>Ditolak</option>
                            </select></div>
                            <div class="col-md-2"><label class="form-label">Biaya (Rp)</label><input name="cost" type="number" min="0" step="1000" class="form-control form-control-sm" value="{{ $maintenance->cost }}" required></div>
                            <div class="col-md-2"><label class="form-label">Pembayaran</label><select name="payment_status" class="form-select form-select-sm" required>
                                <option value="belum_dibayar" @selected($maintenance->payment_status === 'belum_dibayar')>Belum dibayar</option>
                                <option value="lunas" @selected($maintenance->payment_status === 'lunas')>Lunas</option>
                            </select></div>
                            <div class="col-md-2"><label class="form-label">Nomor kwitansi</label><input name="receipt_number" class="form-control form-control-sm" value="{{ $maintenance->receipt_number }}" maxlength="80"></div>
                            <div class="col-md-2"><label class="form-label">Banyaknya</label><input name="quantity" type="number" min="0.01" step="0.01" class="form-control form-control-sm" value="{{ $maintenance->quantity }}"></div>
                            <div class="col-md-2"><label class="form-label">Harga satuan (Rp)</label><input name="unit_price" type="number" min="0" step="0.01" class="form-control form-control-sm" value="{{ $maintenance->unit_price }}"></div>
                            <div class="col-md-3"><label class="form-label">Unggah kwitansi baru</label><input name="receipt" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control form-control-sm"></div>
                            <div class="col-md-2"><button class="btn btn-sm btn-outline-primary w-100" type="submit">Simpan</button></div>
                            <div class="col-md-6"><label class="form-label">Keluhan / kerusakan</label><textarea name="complaint" rows="2" maxlength="3000" class="form-control form-control-sm">{{ $maintenance->complaint }}</textarea></div>
                            <div class="col-md-6"><label class="form-label">Tindakan perbaikan</label><textarea name="action_taken" rows="2" maxlength="3000" class="form-control form-control-sm">{{ $maintenance->action_taken }}</textarea></div>
                            <div class="col-12"><label class="form-label">Deskripsi laporan</label><textarea name="description" rows="2" maxlength="3000" class="form-control form-control-sm" required>{{ $maintenance->description }}</textarea></div>
                        </form>
                    </article>
                @empty
                    <div class="text-center muted py-5"><i class="bi bi-inbox fs-2"></i><p class="mb-0 mt-2">Belum ada riwayat atau laporan pemeliharaan.</p></div>
                @endforelse
            </div>
        </section>

        <section id="bbm" class="panel mb-4">
            <h2 class="panel-title">Pengelolaan BBM</h2>
            <form method="POST" enctype="multipart/form-data" action="{{ route('umpeg.pemeliharaan.admin.fuel.store') }}" class="row g-2 align-items-end border rounded-3 p-3 mb-4" data-receipt-type="fuel">
                @csrf
                <div class="col-md-3"><label class="form-label">Kendaraan</label><select name="asset_id" class="form-select" required><option value="">Pilih kendaraan</option>@foreach ($assets->where('category', 'kendaraan') as $asset)<option value="{{ $asset->id }}">{{ $asset->name }} · {{ $asset->plate_number }}</option>@endforeach</select></div>
                <div class="col-md-2"><label class="form-label">Tanggal pengisian</label><input name="filled_at" type="date" class="form-control" value="{{ today()->format('Y-m-d') }}" required></div>
                <div class="col-md-2"><label class="form-label">Jenis BBM</label><input name="fuel_type" class="form-control" maxlength="60" required></div>
                <div class="col-md-2"><label class="form-label">Jumlah liter</label><input name="liters" type="number" min="0.01" step="0.01" class="form-control" required></div>
                <div class="col-md-2"><label class="form-label">Total biaya</label><input name="cost" type="number" min="0" step="1000" class="form-control" required></div>
                <div class="col-md-2"><label class="form-label">Nomor BKU</label><input name="bku_number" class="form-control" maxlength="80"></div>
                <div class="col-md-2"><label class="form-label">Nomor kwitansi</label><input name="receipt_number" class="form-control" maxlength="80"></div>
                <div class="col-md-3"><label class="form-label">Bukti pembelian</label><input name="receipt" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control"></div>
                <div class="col-md-2"><label class="form-label">Status pembayaran</label><select name="payment_status" class="form-select"><option value="belum_dibayar">Belum dibayar</option><option value="lunas">Lunas</option></select></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Catat BBM</button></div>
            </form>
            <div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Tanggal</th><th>Kendaraan</th><th>BBM / liter</th><th>Biaya</th><th>BKU / kwitansi</th><th>Pembayaran</th><th>Perbarui</th></tr></thead><tbody>
                @forelse ($fuelLogs as $fuel)
                    <tr><td>{{ $fuel->filled_at->format('d-m-Y') }}</td><td>{{ $fuel->asset->name }}<br><small class="muted">{{ $fuel->asset->plate_number }}</small></td><td>{{ $fuel->fuel_type }} · {{ $fuel->liters }} L</td><td>Rp {{ number_format((float) $fuel->cost, 0, ',', '.') }}</td><td>{{ $fuel->bku_number ?: '—' }}<br><small>{{ $fuel->receipt_number ?: '—' }}</small>@if($fuel->receipt_path)<br><a href="{{ route('umpeg.pemeliharaan.admin.receipts.download', ['type' => 'fuel', 'id' => $fuel->id]) }}">Bukti</a>@endif</td><td>{{ $fuel->payment_status === 'lunas' ? 'Lunas' : 'Belum dibayar' }}</td><td><form method="POST" enctype="multipart/form-data" action="{{ route('umpeg.pemeliharaan.admin.fuel.update', $fuel) }}" class="d-flex flex-column gap-1" data-receipt-type="fuel">@csrf @method('PUT')<select name="payment_status" class="form-select form-select-sm"><option value="belum_dibayar" @selected($fuel->payment_status === 'belum_dibayar')>Belum dibayar</option><option value="lunas" @selected($fuel->payment_status === 'lunas')>Lunas</option></select><input name="bku_number" class="form-control form-control-sm" value="{{ $fuel->bku_number }}" placeholder="Nomor BKU"><input name="receipt_number" class="form-control form-control-sm" value="{{ $fuel->receipt_number }}" placeholder="Nomor kwitansi"><input name="receipt" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control form-control-sm"><button class="btn btn-sm btn-outline-primary">Simpan</button></form><form method="POST" action="{{ route('umpeg.pemeliharaan.admin.fuel.destroy', $fuel) }}" class="mt-1" onsubmit="return confirm('Hapus catatan BBM ini? Data dan lampiran buktinya akan dihapus permanen.')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger w-100" type="submit">Hapus</button></form></td></tr>
                @empty
                    <tr><td colspan="7" class="text-center muted">Belum ada data BBM.</td></tr>
                @endforelse
            </tbody></table></div>
        </section>

        <section class="panel mb-4">
            <h2 class="panel-title">Pengelolaan Pajak Kendaraan</h2>
            <form method="POST" enctype="multipart/form-data" action="{{ route('umpeg.pemeliharaan.admin.taxes.store') }}" class="row g-2 align-items-end border rounded-3 p-3 mb-4" data-receipt-type="tax">
                @csrf
                <div class="col-md-3"><label class="form-label">Kendaraan</label><select name="asset_id" class="form-select" required><option value="">Pilih kendaraan</option>@foreach ($assets->where('category', 'kendaraan') as $asset)<option value="{{ $asset->id }}">{{ $asset->name }} · {{ $asset->plate_number }}</option>@endforeach</select></div>
                <div class="col-md-2"><label class="form-label">Jenis pajak</label><input name="tax_type" class="form-control" placeholder="PKB / SWDKLLJ" required></div>
                <div class="col-md-2"><label class="form-label">Tanggal jatuh tempo</label><input name="due_date" type="date" class="form-control" required></div>
                <div class="col-md-2"><label class="form-label">Tanggal pembayaran</label><input name="paid_at" type="date" class="form-control"></div>
                <div class="col-md-2"><label class="form-label">Nominal pajak</label><input name="amount" type="number" min="0" step="1000" class="form-control" required></div>
                <div class="col-md-2"><label class="form-label">Nomor BKU</label><input name="bku_number" class="form-control" maxlength="80"></div>
                <div class="col-md-2"><label class="form-label">Nomor kwitansi</label><input name="receipt_number" class="form-control" maxlength="80"></div>
                <div class="col-md-3"><label class="form-label">Bukti pembayaran</label><input name="receipt" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control"></div>
                <div class="col-md-2"><label class="form-label">Status pembayaran</label><select name="payment_status" class="form-select"><option value="belum_dibayar">Belum dibayar</option><option value="lunas">Lunas</option></select></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Catat Pajak</button></div>
            </form>
            <div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Kendaraan</th><th>Jenis pajak</th><th>Jatuh tempo</th><th>Nominal</th><th>BKU / kwitansi</th><th>Status</th><th>Perbarui</th></tr></thead><tbody>
                @forelse ($vehicleTaxes as $tax)
                    <tr>
                        <td>{{ $tax->asset->name }}<br><small class="muted">{{ $tax->asset->plate_number }}</small></td>
                        <td>{{ $tax->tax_type }}</td>
                        <td>{{ $tax->due_date->format('d-m-Y') }}</td>
                        <td>Rp {{ number_format((float) $tax->amount, 0, ',', '.') }}</td>
                        <td>{{ $tax->bku_number ?: '—' }}<br>{{ $tax->receipt_number ?: '—' }}@if($tax->receipt_path)<br><a href="{{ route('umpeg.pemeliharaan.admin.receipts.download', ['type' => 'tax', 'id' => $tax->id]) }}">Bukti</a>@endif</td>
                        <td>{{ $tax->payment_status === 'lunas' ? 'Lunas' : 'Belum dibayar' }}</td>
                        <td>
                            <form method="POST" enctype="multipart/form-data" action="{{ route('umpeg.pemeliharaan.admin.taxes.update', $tax) }}" class="d-flex flex-column gap-1" data-receipt-type="tax">
                                @csrf @method('PUT')
                                <select name="payment_status" class="form-select form-select-sm"><option value="belum_dibayar" @selected($tax->payment_status === 'belum_dibayar')>Belum dibayar</option><option value="lunas" @selected($tax->payment_status === 'lunas')>Lunas</option></select>
                                <input name="paid_at" type="date" class="form-control form-control-sm" value="{{ $tax->paid_at?->format('Y-m-d') }}" aria-label="Tanggal pembayaran">
                                <input name="bku_number" class="form-control form-control-sm" value="{{ $tax->bku_number }}" placeholder="Nomor BKU">
                                <input name="receipt_number" class="form-control form-control-sm" value="{{ $tax->receipt_number }}" placeholder="Nomor kwitansi">
                                <input name="receipt" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control form-control-sm">
                                <button class="btn btn-sm btn-outline-primary">Simpan</button>
                            </form>
                            <form method="POST" action="{{ route('umpeg.pemeliharaan.admin.taxes.destroy', $tax) }}" class="mt-1" onsubmit="return confirm('Hapus catatan pajak ini? Data dan lampiran buktinya akan dihapus permanen.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger w-100" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center muted">Belum ada data pajak kendaraan.</td></tr>
                @endforelse
            </tbody></table></div>
        </section>

        <section id="bku" class="panel mb-4">
            <h2 class="panel-title">Administrasi BKU dan Kwitansi</h2>
            <form method="POST" enctype="multipart/form-data" action="{{ route('umpeg.pemeliharaan.admin.bku.store') }}" class="row g-2 align-items-end border rounded-3 p-3 mb-4" data-receipt-type="bku">
                @csrf
                <div class="col-md-2"><label class="form-label">Nomor BKU</label><input name="bku_number" class="form-control" maxlength="80" required></div>
                <div class="col-md-2"><label class="form-label">Tanggal transaksi</label><input name="transaction_date" type="date" value="{{ today()->format('Y-m-d') }}" class="form-control" required></div>
                <div class="col-md-3"><label class="form-label">Uraian pengeluaran</label><input name="description" class="form-control" maxlength="3000" required></div>
                <div class="col-md-2"><label class="form-label">Kategori</label><select name="expense_category" class="form-select"><option value="pemeliharaan">Pemeliharaan</option><option value="bbm">BBM</option><option value="pajak">Pajak</option><option value="lainnya">Lainnya</option></select></div>
                <div class="col-md-3"><label class="form-label">Aset / kendaraan</label><select name="asset_id" class="form-select"><option value="">Tidak terkait</option>@foreach ($assets as $asset)<option value="{{ $asset->id }}">{{ $asset->name }}</option>@endforeach</select></div>
                <div class="col-md-2"><label class="form-label">Nominal</label><input name="amount" type="number" min="0" step="1000" class="form-control" required></div>
                <div class="col-md-2"><label class="form-label">Nomor kwitansi</label><input name="receipt_number" class="form-control" maxlength="80"></div>
                <div class="col-md-3"><label class="form-label">Unggah kwitansi</label><input name="receipt" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control"></div>
                <div class="col-md-2"><label class="form-label">Status pembayaran</label><select name="payment_status" class="form-select"><option value="belum_dibayar">Belum dibayar</option><option value="lunas">Lunas</option></select></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Catat Transaksi</button></div>
            </form>
            <div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Tanggal</th><th>Nomor BKU</th><th>Kategori / aset</th><th>Uraian</th><th>Nominal</th><th>Kwitansi</th><th>Status / aksi</th></tr></thead><tbody>
                @forelse ($bkuTransactions as $transaction)
                    <tr>
                        <td>{{ $transaction->transaction_date->format('d-m-Y') }}</td>
                        <td>{{ $transaction->bku_number }}</td>
                        <td>{{ ucfirst($transaction->expense_category) }}<br><small class="muted">{{ $transaction->asset?->name ?? '—' }}</small></td>
                        <td>{{ $transaction->description }}</td>
                        <td>Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</td>
                        <td>{{ $transaction->receipt_number ?: '—' }}@if($transaction->receipt_path)<br><a href="{{ route('umpeg.pemeliharaan.admin.receipts.download', ['type' => 'bku', 'id' => $transaction->id]) }}">Lihat</a>@endif</td>
                        <td>
                            <form method="POST" enctype="multipart/form-data" action="{{ route('umpeg.pemeliharaan.admin.bku.update', $transaction) }}" class="d-flex flex-column gap-1" data-receipt-type="bku">
                                @csrf @method('PUT')
                                <select name="payment_status" class="form-select form-select-sm"><option value="belum_dibayar" @selected($transaction->payment_status === 'belum_dibayar')>Belum dibayar</option><option value="lunas" @selected($transaction->payment_status === 'lunas')>Lunas</option></select>
                                <input name="receipt_number" class="form-control form-control-sm" value="{{ $transaction->receipt_number }}" placeholder="Nomor kwitansi">
                                <input name="receipt" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control form-control-sm">
                                <button class="btn btn-sm btn-outline-primary">Simpan</button>
                            </form>
                            <form method="POST" action="{{ route('umpeg.pemeliharaan.admin.bku.destroy', $transaction) }}" class="mt-1" onsubmit="return confirm('Hapus transaksi BKU ini? Data dan lampiran kwitansinya akan dihapus permanen.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger w-100" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center muted">Belum ada transaksi BKU.</td></tr>
                @endforelse
            </tbody></table></div>
        </section>

        <section class="panel mb-4">
            <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                <div><h2 class="panel-title mb-1">Laporan</h2><p class="muted mb-0">Filter data dan unduh sebagai CSV yang dapat dibuka di Excel.</p></div>
                <div class="d-flex gap-2 flex-wrap">
                    <a class="btn btn-outline-primary" href="{{ route('umpeg.pemeliharaan.admin.workbook') }}"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Realisasi dari Excel</a>
                    <a class="btn btn-primary" href="{{ route('umpeg.pemeliharaan.admin.reports') }}"><i class="bi bi-file-earmark-bar-graph me-1"></i>Buka Laporan</a>
                </div>
            </div>
        </section>
    </main>
    <script>
        const receiptParserUrl = document.querySelector('[data-receipt-parser-url]')?.dataset.receiptParserUrl;

        document.addEventListener('input', (event) => {
            if (event.isTrusted && event.target.form?.matches('[data-receipt-type]')) {
                event.target.dataset.userEdited = 'true';
            }
        });
        document.addEventListener('change', (event) => {
            if (event.isTrusted && event.target.form?.matches('[data-receipt-type]') && event.target.name !== 'receipt') {
                event.target.dataset.userEdited = 'true';
            }
        });

        document.querySelectorAll('form[data-receipt-type]').forEach((form) => {
            const fileInput = form.querySelector('input[name="receipt"][type="file"]');
            if (!fileInput) return;

            const status = document.createElement('small');
            status.className = 'text-muted';
            status.setAttribute('role', 'status');
            status.setAttribute('aria-live', 'polite');
            fileInput.insertAdjacentElement('afterend', status);

            fileInput.addEventListener('change', async () => {
                const file = fileInput.files?.[0];
                if (!file || !file.name.toLowerCase().endsWith('.pdf')) return;

                status.className = 'text-muted';
                status.textContent = 'Membaca PDF...';

                const payload = new FormData();
                payload.append('_token', form.querySelector('input[name="_token"]').value);
                payload.append('type', form.dataset.receiptType);
                payload.append('receipt', file);

                try {
                    const response = await fetch(receiptParserUrl, {
                        method: 'POST',
                        headers: { Accept: 'application/json' },
                        body: payload,
                    });
                    const result = await response.json();

                    if (!response.ok) {
                        status.className = 'text-danger';
                        status.textContent = result.message || 'PDF tidak dapat dibaca. Silakan isi data secara manual.';
                        return;
                    }

                    Object.entries(result.data).forEach(([name, value]) => {
                        if (name === 'asset_reference') {
                            const assetSelect = form.elements.namedItem('asset_id');
                            if (!assetSelect || assetSelect.dataset.userEdited === 'true') return;

                            const reference = value.toLowerCase().replace(/[^a-z0-9]/g, '');
                            const match = Array.from(assetSelect.options).find((option) =>
                                option.textContent.toLowerCase().replace(/[^a-z0-9]/g, '').includes(reference)
                            );
                            if (match) assetSelect.value = match.value;
                            return;
                        }

                        const field = form.elements.namedItem(name);
                        if (!field || field.type === 'file' || field.dataset.userEdited === 'true') return;
                        if (field.tagName === 'SELECT' && !Array.from(field.options).some((option) => option.value === value)) return;

                        field.value = value;
                        field.dispatchEvent(new Event('input', { bubbles: true }));
                        field.dispatchEvent(new Event('change', { bubbles: true }));
                    });

                    status.className = 'text-success';
                    status.textContent = result.message;
                } catch {
                    status.className = 'text-danger';
                    status.textContent = 'Gagal membaca PDF. Periksa koneksi aplikasi atau isi data secara manual.';
                }
            });
        });
    </script>
</body>
</html>
