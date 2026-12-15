
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Super Admin | E-BMD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #F4F5F7; font-family: Arial, sans-serif; }
        .sidebar {
            width: 250px; min-height: 100vh; background: #102B46;
            color: white; position: fixed; padding: 25px 18px;
        }
        .brand { color: #D6A84B; font-size: 23px; font-weight: bold; }
        .sidebar a {
            display: block; color: #dce4ec; text-decoration: none;
            padding: 12px; border-radius: 8px; margin-top: 8px;
        }
        .sidebar a:hover, .sidebar a.active { background: #1E3A5F; color: white; }
        .main { margin-left: 250px; padding: 30px; }
        .topbar, .content-card, .stat-card {
            background: white; border-radius: 12px; padding: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }
        .stat-card { border-left: 4px solid #D6A84B; }
        .stat-icon { font-size: 27px; color: #1E3A5F; }
        .muted { color: #788493; font-size: 14px; }
        @media(max-width: 768px) {
            .sidebar { width: 100%; min-height: auto; position: relative; }
            .main { margin-left: 0; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand mb-2">E-BMD</div>
    <small class="text-light">Super Admin Panel</small>
    <hr>
    <p class="small text-uppercase text-secondary mt-4">Menu Utama</p>
    <a href="#" class="active"><i class="bi bi-grid me-2"></i> Dashboard</a>
    <a href="#"><i class="bi bi-box-seam me-2"></i> Monitoring Barang</a>
    <a href="#"><i class="bi bi-people me-2"></i> Data Pegawai</a>
    <a href="#"><i class="bi bi-building me-2"></i> Data Ruangan</a>
    <a href="#"><i class="bi bi-arrow-left-right me-2"></i> Monitoring Peminjaman</a>
    <a href="#"><i class="bi bi-person-gear me-2"></i> Manajemen Pengguna</a>
    <a href="#"><i class="bi bi-shield-lock me-2"></i> Hak Akses</a>
    <a href="#"><i class="bi bi-clock-history me-2"></i> Log Aktivitas</a>
    <a href="#"><i class="bi bi-file-bar-graph me-2"></i> Laporan</a>
    <hr>
    <a href="{{ route('umpeg.peminjaman') }}">
        <i class="bi bi-box-arrow-left me-2"></i> Kembali
    </a>
    <form action="{{ route('umpeg.peminjaman.logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100 mt-2">
            <i class="bi bi-box-arrow-right me-2"></i> Keluar
        </button>
    </form>
</aside>

<main class="main">
    <div class="topbar d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Dashboard Super Admin</h4>
            <span class="muted">Pusat monitoring dan pengelolaan sistem E-BMD</span>
        </div>
        <div class="text-end">
            <strong>{{ auth()->user()->name }}</strong>
            <div class="muted">Super Admin EBMD</div>
        </div>
    </div>

    <h5 class="fw-bold mb-3">Ringkasan Sistem</h5>
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-box-seam stat-icon"></i>
                <h3 class="fw-bold mt-3">0</h3>
                <div class="muted">Total Barang</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-people stat-icon"></i>
                <h3 class="fw-bold mt-3">0</h3>
                <div class="muted">Total Pegawai</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-person-badge stat-icon"></i>
                <h3 class="fw-bold mt-3">0</h3>
                <div class="muted">Pengguna Sistem</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-arrow-left-right stat-icon"></i>
                <h3 class="fw-bold mt-3">0</h3>
                <div class="muted">Total Peminjaman</div>
            </div>
        </div>
    </div>

    <div class="content-card mb-4">
        <h5 class="fw-bold">Selamat Datang, Super Admin!</h5>
        <p class="muted mb-0">
            Anda memiliki akses untuk memantau keseluruhan sistem,
            mengelola akun pengguna, mengatur hak akses, dan melihat
            aktivitas pengelolaan EBMD.
        </p>
    </div>

    <div class="content-card">
        <h5 class="fw-bold mb-3">Monitoring Aktivitas Sistem</h5>
        <div class="text-center py-4 muted">
            <i class="bi bi-activity fs-2"></i>
            <p class="mt-2 mb-0">Belum ada aktivitas yang tercatat.</p>
        </div>
    </div>
</main>

</body>
</html>
