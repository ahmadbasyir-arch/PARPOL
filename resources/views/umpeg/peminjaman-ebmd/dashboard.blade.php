
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-BMD | Bakesbangpol Tanah Laut</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --navy: #102B46;
            --blue: #1E3A5F;
            --gold: #D6A84B;
            --background: #F4F5F7;
            --text: #263445;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
        }

        .navbar {
            background: white;
            padding: 17px 7%;
            border-bottom: 1px solid #E8EBEF;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: var(--navy);
            color: var(--gold);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .brand h6 {
            margin: 0;
            font-weight: 700;
            color: var(--navy);
        }

        .brand small {
            color: #7B8794;
            font-size: 10px;
            letter-spacing: .5px;
        }

        .login-button {
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 7px;
            padding: 10px 22px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .login-button:hover {
            background: var(--blue);
            color: white;
        }

        .hero {
            padding: 75px 7% 65px;
            background: var(--navy);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border: 1px solid rgba(214,168,75,.2);
            border-radius: 50%;
            right: -100px;
            top: -130px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 720px;
        }

        .hero-label {
            display: inline-block;
            color: var(--gold);
            border: 1px solid rgba(214,168,75,.5);
            border-radius: 30px;
            padding: 7px 15px;
            font-size: 11px;
            letter-spacing: 1px;
            margin-bottom: 23px;
        }

        .hero h1 {
            font-size: clamp(30px, 4vw, 46px);
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 18px;
        }

        .hero h1 span {
            color: var(--gold);
        }

        .hero p {
            color: #D1DCE7;
            font-size: 15px;
            line-height: 1.8;
            max-width: 600px;
            margin-bottom: 28px;
        }

        .hero-action {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--gold);
            color: var(--navy);
            text-decoration: none;
            padding: 13px 23px;
            border-radius: 7px;
            font-weight: 700;
            font-size: 13px;
            transition: .2s;
        }

        .hero-action:hover {
            background: #E5BC6C;
            color: var(--navy);
        }

        .content-section {
            padding: 55px 7%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 32px;
        }

        .section-heading small {
            color: #B58A35;
            font-weight: 700;
            letter-spacing: 1.5px;
            font-size: 10px;
        }

        .section-heading h2 {
            color: var(--navy);
            font-size: 25px;
            font-weight: 700;
            margin-top: 9px;
        }

        .feature-card {
            background: white;
            border: 1px solid #E7EAEE;
            border-radius: 10px;
            padding: 25px;
            height: 100%;
            transition: .2s;
        }

        .feature-card:hover {
            border-color: var(--gold);
            transform: translateY(-3px);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 9px;
            background: #F4F1E9;
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 18px;
        }

        .feature-card h5 {
            color: var(--navy);
            font-size: 15px;
            font-weight: 700;
        }

        .feature-card p {
            color: #7B8794;
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        .access-info {
            background: white;
            border: 1px solid #E7EAEE;
            border-left: 4px solid var(--gold);
            padding: 20px 23px;
            border-radius: 8px;
            margin-top: 35px;
        }

        .access-info h6 {
            color: var(--navy);
            font-weight: 700;
            font-size: 13px;
        }

        .access-info p {
            color: #7B8794;
            font-size: 12px;
            margin: 0;
            line-height: 1.7;
        }

        footer {
            background: white;
            border-top: 1px solid #E7EAEE;
            padding: 20px 7%;
            text-align: center;
            color: #7B8794;
            font-size: 11px;
        }

        @media (max-width: 576px) {
            .navbar {
                padding: 14px 5%;
            }

            .hero {
                padding: 55px 6%;
            }

            .content-section {
                padding: 40px 6%;
            }

            .brand small {
                font-size: 8px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar d-flex justify-content-between align-items-center">
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-building"></i>
            </div>
            <div>
                <h6>E-BMD</h6>
                <small>BAKESBANGPOL KABUPATEN TANAH LAUT</small>
            </div>
        </div>

        <a href="{{ route('umpeg.peminjaman.login') }}" class="login-button">
            <i class="bi bi-box-arrow-in-right me-1"></i>
            Login
        </a>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-label">
                SISTEM INFORMASI BARANG MILIK DAERAH
            </div>

            <h1>
                Sistem Informasi<br>
                <span>Pengelolaan Barang Milik Daerah</span>
            </h1>

            <p>
                Platform digital untuk mendukung pengelolaan dan
                pencatatan Barang Milik Daerah secara terintegrasi
                di lingkungan Bakesbangpol Kabupaten Tanah Laut.
            </p>

            <a href="{{ route('umpeg.peminjaman.login') }}" class="hero-action">
                Masuk ke Sistem
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </section>

    <!-- FITUR -->
    <section class="content-section">
        <div class="section-heading">
            <small>LAYANAN SISTEM</small>
            <h2>Pengelolaan E-BMD Terintegrasi</h2>
        </div>

        <div class="row g-3">

            <div class="col-12 col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h5>Data Barang</h5>
                    <p>
                        Pengelolaan informasi dan inventaris barang
                        milik daerah secara terstruktur.
                    </p>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5>Data Pegawai dan Ruangan</h5>
                    <p>
                        Pengelolaan data ASN dan informasi ruangan
                        sebagai bagian dari pencatatan inventaris.
                    </p>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <h5>Dokumen dan Laporan</h5>
                    <p>
                        Penyediaan dokumen Pakta Integritas ASN,
                        KIR, serta laporan pengelolaan barang.
                    </p>
                </div>
            </div>

        </div>

        <!-- INFORMASI AKSES -->
        <div class="access-info">
            <div class="d-flex gap-3 align-items-start">
                <i class="bi bi-shield-lock fs-4" style="color: var(--gold);"></i>
                <div>
                    <h6>Akses Pengguna Sistem</h6>
                    <p>
                        Sistem hanya dapat diakses oleh pengguna yang
                        memiliki akun resmi. Silakan masuk menggunakan
                        alamat email dan password yang telah disediakan
                        oleh administrator.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        &copy; {{ date('Y') }} Bakesbangpol Kabupaten Tanah Laut.
        Sistem Informasi Pengelolaan Barang Milik Daerah.
    </footer>

</body>
</html>
