<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pengelolaan E-BMD') | UMPEG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --navy:#102B46; --blue:#1E3A5F; --gold:#D6A84B; --bg:#F4F5F7; --muted:#788493; }
        body { background:var(--bg); color:#263445; font-family:Arial,sans-serif; }
        .sidebar { width:250px; min-height:100vh; background:var(--navy); color:#fff; position:fixed; inset:0 auto 0 0; padding:24px 16px; overflow-y:auto; }
        .brand { color:var(--gold); font-size:22px; font-weight:800; }
        .sidebar a { display:block; color:#dce4ec; text-decoration:none; padding:11px 12px; border-radius:8px; margin-top:5px; font-size:13px; }
        .sidebar a:hover,.sidebar a.active { background:var(--blue); color:white; }
        .main { margin-left:250px; padding:28px; max-width:1700px; }
        .topbar,.panel,.stat-card { background:#fff; border:1px solid #e8edf2; border-radius:12px; box-shadow:0 3px 12px rgba(0,0,0,.04); }
        .topbar,.panel { padding:20px; }
        .stat-card { padding:18px; height:100%; }
        .stat-card h3 { color:var(--navy); }
        .muted { color:var(--muted); font-size:13px; }
        .panel-title { color:var(--navy); font-size:17px; font-weight:800; }
        .form-label { color:#344456; font-size:12px; font-weight:700; }
        .table { font-size:13px; }
        .table th { white-space:nowrap; font-size:12px; color:#526174; }
        .pagination { margin-bottom:0; }
        @media(max-width:850px) {
            .sidebar { width:100%; min-height:auto; position:relative; }
            .sidebar nav { display:flex; flex-wrap:wrap; gap:3px; }
            .sidebar a { margin-top:0; }
            .main { margin:0; padding:16px; }
        }
        @media print {
            .sidebar,.no-print { display:none !important; }
            .main { margin:0; padding:0; max-width:none; }
            body { background:white; }
            .panel,.topbar { box-shadow:none; border:0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar no-print">
        <div class="brand">E-BMD</div>
        <small class="text-light">{{ auth()->user()->isUmpegSuperAdmin() ? 'Super Admin Panel' : 'Admin Panel' }}</small>
        <hr>
        <nav aria-label="Menu E-BMD">
            <a href="{{ route('umpeg.admin.dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a>
            <a href="{{ route('umpeg.management.assets') }}" class="{{ request()->routeIs('umpeg.management.assets*') ? 'active' : '' }}"><i class="bi bi-box-seam me-2"></i>Data Barang</a>
            <a href="{{ route('umpeg.management.employees') }}" class="{{ request()->routeIs('umpeg.management.employees*') ? 'active' : '' }}"><i class="bi bi-people me-2"></i>Data Pegawai</a>
            <a href="{{ route('umpeg.management.integrity-pacts') }}" class="{{ request()->routeIs('umpeg.management.integrity-pacts*') ? 'active' : '' }}"><i class="bi bi-pen me-2"></i>Pakta Integritas ASN</a>
            <a href="{{ route('umpeg.management.rooms') }}" class="{{ request()->routeIs('umpeg.management.rooms*') ? 'active' : '' }}"><i class="bi bi-building me-2"></i>Data Ruangan</a>
            <a href="{{ route('umpeg.management.kir') }}" class="{{ request()->routeIs('umpeg.management.kir*') ? 'active' : '' }}"><i class="bi bi-clipboard2-check me-2"></i>KIR / Cek Ruangan</a>
            <a href="{{ route('umpeg.management.placements') }}" class="{{ request()->routeIs('umpeg.management.placements*') ? 'active' : '' }}"><i class="bi bi-person-check me-2"></i>Penempatan Barang</a>
            <a href="{{ route('umpeg.management.reports') }}" class="{{ request()->routeIs('umpeg.management.reports*') ? 'active' : '' }}"><i class="bi bi-file-bar-graph me-2"></i>Laporan</a>
            <a href="{{ route('umpeg.management.activities') }}" class="{{ request()->routeIs('umpeg.management.activities') ? 'active' : '' }}"><i class="bi bi-clock-history me-2"></i>Riwayat Aktivitas</a>
            <hr>
            <a href="{{ route('umpeg.peminjaman') }}"><i class="bi bi-box-arrow-left me-2"></i>Kembali ke E-BMD</a>
            <form action="{{ route('umpeg.peminjaman.logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
            </form>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar d-flex justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">@yield('heading', 'Pengelolaan E-BMD')</h1>
                <div class="muted">{{ auth()->user()->name }} · {{ auth()->user()->isUmpegSuperAdmin() ? 'Super Admin' : 'Admin' }} UMPEG</div>
            </div>
            @yield('header-actions')
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Data belum dapat disimpan.</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
