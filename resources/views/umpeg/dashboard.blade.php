
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>UMPEG | Bakesbangpol Tanah Laut</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #102B46;
            --navy-light: #1E3A5F;
            --gold: #D6A84B;
            --bg: #F4F5F7;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: #263548;
        }

        .topbar {
            background: white;
            padding: 15px 5%;
            border-bottom: 1px solid #e5e9ee;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 43px;
            height: 43px;
            object-fit: contain;
        }

        .brand h5 {
            color: var(--navy);
            font-weight: 800;
            margin: 0;
            font-size: 17px;
        }

        .brand small {
            color: #A77B2E;
            font-size: 10px;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .back-link {
            text-decoration: none;
            color: var(--navy);
            font-size: 13px;
            font-weight: 600;
        }

        .hero {
            background: var(--navy);
            padding: 55px 20px 65px;
            text-align: center;
            color: white;
            border-bottom: 4px solid var(--gold);
        }

        .hero h2 {
            font-weight: 800;
            font-size: 30px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #CBD5E1;
            font-size: 14px;
            margin: 0;
        }

        .hero-badge {
            display: inline-block;
            border: 1px solid rgba(214,168,75,.6);
            color: #E6C477;
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 11px;
            letter-spacing: 1px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .service-section {
            max-width: 1000px;
            margin: -25px auto 0;
            padding: 0 20px 50px;
            position: relative;
        }

        .service-container {
            background: white;
            border: 1px solid #e8ebef;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 10px 30px rgba(16,43,70,.07);
        }

        .section-title {
            font-size: 19px;
            font-weight: 800;
            color: var(--navy);
        }

        .section-desc {
            color: #84909D;
            font-size: 12px;
        }

        .service-card {
            display: block;
            height: 100%;
            padding: 28px 24px;
            text-decoration: none;
            color: inherit;
            background: white;
            border: 1px solid #e4e8ed;
            border-radius: 13px;
            transition: .25s;
        }

        .service-card:hover {
            transform: translateY(-5px);
            border-color: var(--gold);
            box-shadow: 0 10px 25px rgba(16,43,70,.09);
        }

        .service-icon {
            width: 57px;
            height: 57px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 25px;
            margin-bottom: 22px;
        }

        .icon-peminjaman {
            background: #EAF0F7;
            color: var(--navy);
        }

        .icon-pemeliharaan {
            background: #F8F1E3;
            color: #A77B2E;
        }

        .service-card h5 {
            color: var(--navy);
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .service-card p {
            color: #84909D;
            font-size: 12px;
            line-height: 1.7;
            min-height: 42px;
        }

        .service-action {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #edf0f3;
            padding-top: 15px;
            margin-top: 15px;
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
        }

        .footer {
            text-align: center;
            color: #84909D;
            font-size: 11px;
            padding: 20px;
        }

        @media(max-width: 576px) {
            .hero h2 { font-size: 23px; }
            .service-container { padding: 22px 16px; }
            .topbar { padding: 14px 18px; }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="topbar">
        <div class="brand">
            <img src="{{ asset('images/tanahlaut.png') }}" alt="Logo Tanah Laut">
            <div>
                <h5>UMPEG</h5>
                <small>BAKESBANGPOL TANAH LAUT</small>
            </div>
        </div>

        <a href="{{ route('portal.home') }}" class="back-link">
            <i class="bi bi-arrow-left me-1"></i>
            Portal Utama
        </a>
    </header>


    <!-- HERO -->
    <section class="hero">
        <div class="hero-badge">
            LAYANAN UMUM DAN PERLENGKAPAN
        </div>

        <h2>Dashboard UMPEG</h2>

        <p>
            Sistem Informasi Pengelolaan Barang Milik Daerah
            Bakesbangpol Kabupaten Tanah Laut
        </p>
    </section>


    <!-- PILIHAN LAYANAN -->
    <main class="service-section">

        <div class="service-container">

            <div class="text-center mb-4">
                <h4 class="section-title">Pilih Layanan UMPEG</h4>
                <p class="section-desc">
                    Silakan pilih layanan yang ingin Anda akses.
                </p>
            </div>

            <div class="row g-4">

                <!-- PEMINJAMAN -->
                <div class="col-12 col-md-6">

                    <a href="{{ route('umpeg.peminjaman') }}"
                       class="service-card">

                        <div class="service-icon icon-peminjaman">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>

                        <h5>Pengelolaan E-BMD</h5>

                        <p>
                            Pengelolaan data barang, pegawai, ruangan,
                            penanggung jawab ASN, Pakta Integritas,
                            KIR, dan laporan inventaris.
                        </p>

                        <div class="service-action">
                            <span>Buka Pengelolaan E-BMD</span>
                            <i class="bi bi-arrow-right"></i>
                        </div>

                    </a>

                </div>


                <!-- PEMELIHARAAN -->
                <div class="col-12 col-md-6">

                    <a href="{{ route('umpeg.pemeliharaan') }}"
                       class="service-card">

                        <div class="service-icon icon-pemeliharaan">
                            <i class="bi bi-tools"></i>
                        </div>

                        <h5>Pemeliharaan EBMD</h5>

                        <p>
                            Pengelolaan informasi pemeliharaan,
                            pencatatan kondisi barang, perawatan,
                            dan riwayat perbaikan aset daerah.
                        </p>

                        <div class="service-action">
                            <span>Buka Layanan Pemeliharaan</span>
                            <i class="bi bi-arrow-right"></i>
                        </div>

                    </a>

                </div>

            </div>

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="footer">
        &copy; 2026 Bakesbangpol Kabupaten Tanah Laut.
        Seluruh hak cipta dilindungi.
    </footer>

</body>
</html>
