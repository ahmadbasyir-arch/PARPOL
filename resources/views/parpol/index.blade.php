@extends('layouts.app')

@section('title', 'Data Partai Politik Kab. Tanah Laut Tahun 2026 | Portal Resmi')

@push('styles')
<style>
    .photo-preview-btn {
        background-color: #ffffff;
        border-color: #cbd5e1;
        color: #475569;
        transition: transform 0.18s ease, background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .photo-preview-btn:hover {
        background-color: #f1f5f9;
        border-color: #94a3b8;
        color: #334155;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(15, 23, 42, 0.12);
    }

    .photo-preview-btn:focus-visible {
        outline: 2px solid #64748b;
        outline-offset: 2px;
    }

    /* Hero Section */
    .hero-section {
        background: radial-gradient(circle at 80% 20%, rgba(30, 58, 138, 0.28), transparent 48%),
                    linear-gradient(135deg, #090e1a 0%, #0f172a 55%, #172554 100%);
        color: #ffffff;
        padding: 56px 0 76px;
        position: relative;
        z-index: 1;
    }

    @media (min-width: 992px) {
        .hero-section {
            padding: 84px 0 106px;
        }
    }

    .hero-overline {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: #fcd34d;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .hero-overline::before {
        content: '';
        width: 22px;
        height: 2px;
        background-color: #f59e0b;
        display: inline-block;
    }

    .hero-title {
        font-size: clamp(1.7rem, 3.6vw, 2.55rem);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.02em;
        margin-bottom: 16px;
        color: #ffffff;
        max-width: 680px;
    }

    .hero-title .highlight {
        color: #fcd34d;
    }

    .hero-lead {
        font-size: clamp(0.92rem, 2.2vw, 1.04rem);
        color: #cbd5e1;
        line-height: 1.65;
        margin-bottom: 26px;
        max-width: 640px;
    }

    /* Segmented Toggle Mode Tabel / Mode Kartu */
    .view-mode-switcher {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background-color: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 4px;
    }

    .view-mode-btn {
        border: 0;
        background: transparent;
        color: #475569;
        font-weight: 600;
        font-size: 0.84rem;
        padding: 8px 16px;
        min-height: 40px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
    }

    .view-mode-btn:hover {
        color: #0f172a;
    }

    .view-mode-btn.active {
        background-color: var(--parpol-primary);
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(30, 58, 138, 0.25);
    }

    .view-mode-btn:focus-visible {
        outline: 2px solid #f59e0b;
        outline-offset: 2px;
    }

    /* Banner CTA Pengkinian Data DPC */
    .cta-lapor-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
        color: #ffffff;
        border-radius: 20px;
        padding: 28px 22px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 14px 34px -10px rgba(15, 23, 42, 0.28);
    }

    @media (min-width: 768px) {
        .cta-lapor-banner {
            padding: 36px 40px;
        }
    }

    #tabel-data,
    #galeri-partai,
    #dikpol,
    #sebaran,
    #lapor {
        scroll-margin-top: 84px;
    }

    @media (prefers-reduced-motion: reduce) {
        .party-card,
        .view-mode-btn {
            transition: none !important;
        }
    }

    /* Stats Banner - Compact 2-column Grid on Mobile */
    .stats-bar {
        background: #ffffff;
        border-radius: 16px;
        margin-top: -30px;
        box-shadow: 0 12px 30px -5px rgba(15, 23, 42, 0.08);
        padding: 16px 12px;
        position: relative;
        z-index: 20;
        border: 1px solid #e2e8f0;
    }

    @media (min-width: 992px) {
        .stats-bar {
            margin-top: -45px;
            padding: 24px 20px;
        }
    }

    .stat-number {
        font-size: clamp(1.3rem, 4.5vw, 2.1rem);
        font-weight: 800;
        color: var(--parpol-primary);
        line-height: 1.1;
        margin-bottom: 4px;
        word-break: break-word;
    }

    .stat-label {
        font-size: clamp(0.68rem, 2.2vw, 0.8rem);
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        line-height: 1.25;
    }

    /* Official Table Styles */
    .table-parpol {
        background: #ffffff;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
    }

    .table-parpol thead th {
        background: #0f172a;
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 14px 16px;
        border-bottom: 3px solid var(--parpol-primary);
        vertical-align: middle;
        white-space: nowrap;
    }

    .table-parpol tbody td {
        padding: 10px 14px;
        vertical-align: middle !important;
        font-size: 0.88rem;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }

    .table-parpol tbody tr:hover {
        background-color: #f8fafc;
    }

    .table-parpol tbody tr:last-child td {
        border-bottom: none;
    }

    /* Fluid Logo Box - Never Squished / Gepeng */
    .logo-box {
        width: 60px !important;
        min-width: 60px !important;
        max-width: 60px !important;
        height: 60px !important;
        min-height: 60px !important;
        max-height: 60px !important;
        flex-shrink: 0 !important;
        aspect-ratio: 1 / 1 !important;
        background: #ffffff;
        border-radius: 12px;
        border: 1.5px solid #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 4px !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        box-sizing: border-box;
        overflow: hidden;
    }

    .logo-box img {
        width: 100% !important;
        height: 100% !important;
        max-width: 100% !important;
        max-height: 100% !important;
        object-fit: contain !important;
        border-radius: 8px;
    }

    @media (max-width: 767.98px) {
        .table-parpol thead th {
            padding: 10px 12px;
            font-size: 0.78rem;
        }
        .table-parpol tbody td {
            padding: 8px 10px !important;
            vertical-align: middle !important;
        }
        .logo-box {
            width: 48px !important;
            min-width: 48px !important;
            max-width: 48px !important;
            height: 48px !important;
            min-height: 48px !important;
            max-height: 48px !important;
            border-radius: 10px !important;
            padding: 3px !important;
        }
    }

    /* Party Cards */
    .party-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
        transition: all 0.28s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
        width: 100%;
        box-sizing: border-box;
    }

    .party-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.09);
        border-color: #93c5fd;
    }

    .party-card-header {
        padding: 10px 16px;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        box-sizing: border-box;
    }

    .party-card-body {
        padding: 12px 14px 4px 14px;
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        width: 100%;
        box-sizing: border-box;
    }

    .party-card-footer {
        padding: 4px 14px 12px 14px;
        background: transparent;
        border-top: none;
        border-bottom-left-radius: 15px;
        border-bottom-right-radius: 15px;
        width: 100%;
        box-sizing: border-box;
    }

    @media (max-width: 767.98px) {
        .party-card-header {
            padding: 8px 12px;
        }
        .party-card-footer {
            padding: 4px 12px 10px 12px;
        }
        .party-card-body {
            padding: 10px 12px 4px 12px;
        }
        .logo-card-wrapper {
            width: 58px !important;
            height: 58px !important;
            margin-bottom: 8px !important;
        }
    }

    /* Responsive Pagination Nav (Satu Baris Simetris di Mobile) */
    .pagination-custom .page-link {
        font-size: 0.74rem !important;
        padding: 5px 9px !important;
        white-space: nowrap !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1.2 !important;
    }
    .pagination-custom .page-link-num {
        width: 29px !important;
        height: 29px !important;
        min-width: 29px !important;
        min-height: 29px !important;
        padding: 0 !important;
        font-size: 0.76rem !important;
    }
    @media (min-width: 768px) {
        .pagination-custom .page-link {
            font-size: 0.82rem !important;
            padding: 6px 14px !important;
        }
        .pagination-custom .page-link-num {
            width: 34px !important;
            height: 34px !important;
            min-width: 34px !important;
            min-height: 34px !important;
            font-size: 0.82rem !important;
        }
    }

    .badge-sk {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #86efac;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 0.76rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        white-space: nowrap !important;
        flex-shrink: 0;
        box-shadow: 0 1px 2px rgba(22, 101, 52, 0.06);
    }

    /* Sebaran Wilayah */
    .wilayah-box {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 20px;
        height: 100%;
    }

    /* Modal Nav Pills - Teks & Ikon Putih Bersih Saat Tab Aktif */
    .modal-nav-pills .nav-link {
        color: #334155 !important;
        background-color: transparent !important;
        border-radius: 8px !important;
        font-size: 0.92rem;
        font-weight: 700;
        transition: all 0.2s ease;
        padding: 9px 14px !important;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .modal-nav-pills .nav-link i {
        font-size: 1rem;
        transition: color 0.2s ease;
    }

    .modal-nav-pills .nav-link:not(.active) i.bi-shield-check {
        color: #10b981 !important;
    }

    .modal-nav-pills .nav-link:not(.active) i.bi-compass-fill {
        color: var(--parpol-primary, #0d6efd) !important;
    }

    .modal-nav-pills .nav-link:not(.active) i.bi-mortarboard-fill {
        color: #f59e0b !important;
    }

    .modal-nav-pills .nav-link:hover {
        color: var(--parpol-primary, #0d6efd) !important;
        background-color: #eff6ff !important;
    }

    .modal-nav-pills .nav-link.active {
        background-color: var(--parpol-primary, #0d6efd) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.25) !important;
    }

    .modal-nav-pills .nav-link.active i,
    .modal-nav-pills .nav-link.active span:not(.badge) {
        color: #ffffff !important;
    }

    .modal-nav-pills .nav-link.active .badge {
        background-color: #ffffff !important;
        color: var(--parpol-primary, #0d6efd) !important;
    }

    /* Modal Banner Logo (Visi Misi) - Kotak Persegi Pas Mengelilingi Logo & Ditengah di Mobile */
    .modal-banner-logo {
        width: 80px;
        height: 80px;
        min-width: 80px;
        min-height: 80px;
        padding: 10px;
        background: #ffffff;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1.5px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        aspect-ratio: 1/1;
        flex-shrink: 0;
        margin-left: auto !important;
        margin-right: auto !important;
        transition: all 0.2s ease;
    }
    .modal-banner-logo img {
        width: 100%;
        height: 100%;
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        aspect-ratio: 1/1;
        display: block;
    }

    @media (min-width: 576px) {
        .modal-banner-logo {
            width: 70px;
            height: 70px;
            min-width: 70px;
            min-height: 70px;
            padding: 6px;
            border-radius: 14px;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
    }

    /* ========================================================
       Optimasi Tampilan PC (>= 992px): Kontainer Lebih Lebar &
       Bebas Scrollbar Horizontal pada Semua Tabel
       (Tampilan mobile < 992px tetap tidak diubah)
       ======================================================== */
    @media (min-width: 992px) {
        .container-parpol-wide {
            max-width: min(96vw, 1480px) !important;
            width: 100% !important;
        }
        #tabel-data .table-responsive,
        #dikpol .table-responsive,
        .modal-parpol-detail .table-responsive {
            overflow-x: visible !important;
        }
        #mainParpolTable,
        #dikpol .table,
        .modal-parpol-detail .table {
            table-layout: auto !important;
            width: 100% !important;
        }
        #mainParpolTable th,
        #mainParpolTable td,
        #mainParpolTable td > div,
        #dikpol .table th,
        #dikpol .table td,
        .modal-parpol-detail .table th,
        .modal-parpol-detail .table td {
            min-width: 0 !important;
        }
        #mainParpolTable th,
        #mainParpolTable td,
        #dikpol .table th,
        #dikpol .table td,
        .modal-parpol-detail .table th,
        .modal-parpol-detail .table td {
            padding: 10px 8px !important;
        }
        #mainParpolTable th:first-child,
        #mainParpolTable td:first-child {
            width: 42px !important;
        }
        #mainParpolTable th:nth-child(6),
        #mainParpolTable td:nth-child(6) {
            width: 96px !important;
            white-space: nowrap !important;
        }
        #mainParpolTable th:last-child,
        #mainParpolTable td:last-child {
            width: 112px !important;
            padding-left: 10px !important;
            padding-right: 16px !important;
            white-space: nowrap !important;
        }
        #dikpol .table th:first-child,
        #dikpol .table td:first-child {
            width: 42px !important;
        }
        #dikpol .table th:nth-child(5),
        #dikpol .table td:nth-child(5),
        #dikpol .table th:nth-child(7),
        #dikpol .table td:nth-child(7) {
            white-space: nowrap !important;
        }
        .modal-parpol-detail .modal-xl {
            max-width: min(94vw, 1340px) !important;
        }
    }
</style>
@endpush

@section('content')

    <!-- ================= HERO SECTION ================= -->
    <section class="hero-section" id="beranda">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-8">
                    <div class="hero-overline">Rekapitulasi Resmi Tahun 2026</div>
                    <h1 class="hero-title">
                        Data Partai Politik
                        <span class="highlight d-block">Kabupaten Tanah Laut</span>
                    </h1>
                    <p class="hero-lead">
                        Portal resmi sistem informasi rekapitulasi data legalitas surat keputusan (SK), susunan pengurus, petugas penghubung (LO), serta alamat sekretariat {{ $totalParpol }} partai politik di Kabupaten Tanah Laut, Provinsi Kalimantan Selatan.
                    </p>
                    <div class="d-flex flex-column flex-sm-row flex-wrap gap-2 gap-sm-3">
                        <a href="#tabel-data" onclick="switchParpolView('table')" class="btn btn-primary btn-lg fw-bold px-3 px-sm-4 rounded-3 shadow-sm text-center" style="min-height: 46px;">
                            <i class="bi bi-table me-2" aria-hidden="true"></i> Tabel Resmi ({{ $totalParpol }} Parpol)
                        </a>
                        <a href="#galeri-partai" onclick="switchParpolView('card')" class="btn btn-outline-light btn-lg fw-semibold px-3 px-sm-4 rounded-3 text-center" style="min-height: 46px;">
                            <i class="bi bi-grid-3x3-gap me-2" aria-hidden="true"></i> Direktori Kartu &amp; Logo
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 d-none d-lg-block text-center">
                    <div class="p-4 rounded-4" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.12); backdrop-filter: blur(12px);">
                        <div class="d-inline-flex p-3 rounded-circle bg-primary bg-opacity-25 border border-primary text-white mb-3">
                            <i class="bi bi-patch-check-fill fs-1 text-warning"></i>
                        </div>
                        <h4 class="fw-bold text-white mb-1">Status Verifikasi</h4>
                        <span class="badge bg-success px-3 py-2 text-uppercase mb-3">{{ $totalSkAda }} Terverifikasi SK3P3</span>
                        <p class="text-light opacity-75 small mb-3">
                            Sebanyak {{ $totalSkAda }} partai politik telah diverifikasi berkas SK3P3, dan {{ $totalSkBlm }} partai dalam proses verifikasi.
                        </p>
                        <div class="border-top border-secondary pt-3 text-start small text-light opacity-75">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-geo-alt-fill text-danger me-2"></i> {{ $totalPelaihari }} Parpol di Kec. Pelaihari
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-geo-alt-fill text-danger me-2"></i> {{ $totalBatuAmpar }} Parpol di Kec. Batu Ampar
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-telephone-fill text-success me-2"></i> {{ $totalLo }} LO Memiliki Kontak Aktif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= STATS BAR ================= -->
    <div class="container">
        <div class="stats-bar">
            <div class="row text-center g-2 g-md-3">
                <div class="col-6 col-lg-3 pb-2 pb-lg-0">
                    <div class="stat-number">{{ $totalParpol }}</div>
                    <div class="stat-label">Partai Terdaftar</div>
                </div>
                <div class="col-6 col-lg-3 pb-2 pb-lg-0">
                    <div class="stat-number text-success">{{ $totalSkAda }} / {{ $totalParpol }}</div>
                    <div class="stat-label">SK3P3 ({{ $totalSkAda }} Ada, {{ $totalSkBlm }} Proses)</div>
                </div>
                <div class="col-6 col-lg-3 pt-2 pt-lg-0">
                    <div class="stat-number text-primary">{{ $totalPelaihari }}</div>
                    <div class="stat-label">Kec. Pelaihari</div>
                </div>
                <div class="col-6 col-lg-3 pt-2 pt-lg-0">
                    <div class="stat-number text-danger">{{ $totalBatuAmpar }}</div>
                    <div class="stat-label">Kec. Batu Ampar</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= DATA PARTAI POLITIK (MODE TABEL & MODE KARTU TERPADU) ================= -->
    <section class="py-4 py-md-5 mt-3 mt-md-4" id="tabel-data">
        <span id="galeri-partai" aria-hidden="true"></span>
        <div class="container container-parpol-wide py-2 py-md-3">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-stretch align-items-lg-end mb-4 gap-3">
                <div>
                    <span class="section-badge"><i class="bi bi-file-earmark-spreadsheet me-1" aria-hidden="true"></i> Rekapitulasi Data Resmi</span>
                    <h2 class="section-title mb-1">Data {{ $totalParpol }} Partai Politik Kab. Tanah Laut Tahun 2026</h2>
                    <p class="text-secondary small mb-0">
                        Pilih tampilan tabel lengkap atau direktori kartu ringkas untuk menelusuri kepengurusan, status SK3P3, dan rincian profil partai.
                    </p>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between justify-content-lg-end gap-2">
                    <!-- Toggle Mode Tabel & Mode Kartu -->
                    <div class="view-mode-switcher" role="tablist" aria-label="Pilih mode tampilan data partai politik">
                        <button type="button" class="view-mode-btn active" id="btnModeTabel" role="tab" aria-selected="true" aria-controls="paneModeTabel" onclick="switchParpolView('table')">
                            <i class="bi bi-table" aria-hidden="true"></i>
                            <span>Mode Tabel</span>
                        </button>
                        <button type="button" class="view-mode-btn" id="btnModeKartu" role="tab" aria-selected="false" aria-controls="paneModeKartu" onclick="switchParpolView('card')">
                            <i class="bi bi-grid-3x3-gap" aria-hidden="true"></i>
                            <span>Mode Kartu</span>
                        </button>
                    </div>

                    <a href="{{ route('parpol.cetak') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1" style="min-height: 44px;">
                        <i class="bi bi-printer" aria-hidden="true"></i>
                        <span>Cetak A4</span>
                    </a>
                </div>
            </div>

            <!-- Bilah Pencarian & Filter Cepat (Berlaku untuk Mode Tabel & Mode Kartu) -->
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white border">
                <div class="row g-3 align-items-center">
                    <div class="col-12 col-md-6">
                        <form action="{{ route('parpol.home') }}#tabel-data" method="GET" class="input-group">
                            @if(request('per_page'))
                                <input type="hidden" name="per_page" value="{{ request('per_page') }}">
                            @endif
                            @if(request('kecamatan'))
                                <input type="hidden" name="kecamatan" value="{{ request('kecamatan') }}">
                            @endif
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted" aria-hidden="true"></i></span>
                            <input type="text" name="q" id="liveSearchInput" value="{{ request('q') }}" class="form-control border-start-0 ps-0" placeholder="Ketik nama partai atau pengurus (Enter untuk cari)..." onkeyup="filterParpolTable()" aria-label="Cari partai politik atau pengurus">
                            @if(request('q'))
                                <a href="{{ request()->fullUrlWithQuery(['q' => null, 'page' => 1]) }}#tabel-data" class="btn btn-outline-secondary border-start-0" title="Hapus Filter" aria-label="Hapus kata kunci pencarian"><i class="bi bi-x-lg" aria-hidden="true"></i></a>
                            @endif
                        </form>
                    </div>
                    <div class="col-12 col-md-6 text-md-end d-flex flex-wrap gap-2 justify-content-start justify-content-md-end">
                        <a href="{{ request()->fullUrlWithQuery(['kecamatan' => null, 'page' => 1]) }}#tabel-data" class="btn btn-sm {{ !request('kecamatan') ? 'btn-primary text-white active' : 'btn-outline-primary' }} filter-btn flex-fill flex-md-grow-0">Semua ({{ $totalParpol }})</a>
                        <a href="{{ request()->fullUrlWithQuery(['kecamatan' => 'Pelaihari', 'page' => 1]) }}#tabel-data" class="btn btn-sm {{ request('kecamatan') == 'Pelaihari' ? 'btn-primary text-white active' : 'btn-outline-primary' }} filter-btn flex-fill flex-md-grow-0">Kec. Pelaihari ({{ $totalPelaihari }})</a>
                        <a href="{{ request()->fullUrlWithQuery(['kecamatan' => 'Batu Ampar', 'page' => 1]) }}#tabel-data" class="btn btn-sm {{ request('kecamatan') == 'Batu Ampar' ? 'btn-primary text-white active' : 'btn-outline-primary' }} filter-btn flex-fill flex-md-grow-0">Kec. Batu Ampar ({{ $totalBatuAmpar }})</a>
                    </div>
                </div>
            </div>

            <!-- Empty State Pencarian Lokal -->
            <div id="parpolEmptyState" class="d-none bg-white border rounded-4 p-4 text-center mb-4">
                <i class="bi bi-search fs-2 text-secondary d-block mb-2" aria-hidden="true"></i>
                <h5 class="fw-bold text-dark mb-1">Data Partai Tidak Ditemukan</h5>
                <p class="text-muted small mb-3">Tidak ada partai politik pada halaman ini yang cocok dengan kata kunci pencarian Anda.</p>
                <button type="button" class="btn btn-outline-primary btn-sm px-3" onclick="resetLocalParpolSearch()">Tampilkan Ulang Daftar</button>
            </div>

            <!-- PANE 1: MODE TABEL -->
            <div id="paneModeTabel" role="tabpanel" aria-labelledby="btnModeTabel">
                <!-- Petunjuk Geser Layar Sentuh di Ponsel -->
                <div class="swipe-hint d-md-none">
                    <i class="bi bi-arrow-left-right text-primary fs-6" aria-hidden="true"></i>
                    <span>Geser tabel ke samping untuk melihat seluruh data pengurus &amp; status legalitas</span>
                </div>

                <div class="table-responsive shadow-sm rounded-4 border">
                    <table class="table table-parpol table-hover align-middle mb-0" id="mainParpolTable">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">NO</th>
                                <th style="min-width: 220px;">PARPOL</th>
                                <th style="min-width: 245px; width: 245px;">LEGALITAS</th>
                                <th style="min-width: 240px;">PENGURUS</th>
                                <th style="min-width: 220px;">ALAMAT KANTOR</th>
                                <th class="text-center text-nowrap" style="width: 105px; min-width: 105px;">SK3P3</th>
                                <th class="text-center" style="width: 90px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($parpols as $p)
                                <tr class="parpol-row" data-kecamatan="{{ $p->kecamatan }}" data-search="{{ strtolower($p->nama_partai . ' ' . $p->akronim . ' ' . $p->ketua . ' ' . $p->sekretaris . ' ' . $p->bendahara . ' ' . $p->lo_nama . ' ' . $p->alamat . ' ' . $p->no_sk) }}">
                                    <td class="text-center fw-bold fs-6 text-secondary py-2 text-nowrap">
                                        {{ $p->nomor_urut }}
                                    </td>
                                    <td class="py-2" style="min-width: 220px;">
                                        <div class="d-flex align-items-center gap-2 gap-sm-3" style="min-width: 200px;">
                                            <div class="logo-box flex-shrink-0">
                                                <img src="{{ asset($p->logo) }}?v=16" alt="Logo {{ $p->akronim }}">
                                            </div>
                                            <div class="lh-sm">
                                                <h6 class="fw-bold text-dark mb-0.5 text-nowrap whitespace-nowrap" style="font-size: clamp(0.9rem, 3.5vw, 0.98rem); white-space: nowrap;">{{ $p->akronim }}</h6>
                                                <span class="small text-muted d-block" style="font-size: 0.78rem;">{{ $p->nama_partai }}</span>
                                                @if ($p->pendidikanPolitik->count() > 0)
                                                    <div class="mt-1">
                                                        <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-2 py-0.5" style="font-size: 0.7rem;">
                                                            <i class="bi bi-mortarboard-fill me-1" aria-hidden="true"></i> {{ $p->pendidikanPolitik->count() }} Dikpol
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-2" style="min-width: 245px;">
                                        <div class="small lh-sm">
                                            <span class="text-muted d-block" style="font-size: 0.72rem;">No SK Kepengurusan:</span>
                                            <strong class="text-dark d-block" style="font-size: 0.83rem; line-height: 1.35; word-break: break-word;">{{ $p->no_sk }}</strong>
                                            @if (!empty($p->tanggal_sk) && trim($p->tanggal_sk) !== '-')
                                                <div class="text-muted mt-1.5 d-flex align-items-center text-nowrap" style="font-size: 0.76rem; column-gap: 6px;">
                                                    <i class="bi bi-calendar-check text-primary flex-shrink-0" style="font-size: 0.86rem;" aria-hidden="true"></i>
                                                    <span class="fw-semibold text-dark">{{ $p->tanggal_sk }}</span>
                                                </div>
                                            @else
                                                <div class="text-muted mt-1.5 d-flex align-items-center text-nowrap" style="font-size: 0.74rem; column-gap: 6px;">
                                                    <i class="bi bi-calendar-x text-secondary flex-shrink-0" style="font-size: 0.84rem;" aria-hidden="true"></i>
                                                    <span class="fst-italic text-secondary">Tanggal belum diatur</span>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-2">
                                        <div class="small lh-sm" style="min-width: 220px;">
                                            <div class="mb-1"><span class="text-muted">Ketua:</span> <strong>{{ $p->ketua }}</strong></div>
                                            <div class="mb-1"><span class="text-muted">Sekretaris:</span> <strong>{{ $p->sekretaris }}</strong></div>
                                            <div class="mb-1"><span class="text-muted">Bendahara:</span> <strong>{{ $p->bendahara }}</strong></div>
                                            @if ($p->lo_nama && $p->lo_nama != '-')
                                                <div class="mt-1 pt-1 border-top text-muted" style="font-size: 0.76rem;">
                                                    <span>LO:</span> <strong class="text-primary">{{ $p->lo_nama }}</strong>
                                                    @if (!empty($p->lo_hp_list))
                                                        <div class="d-flex flex-column gap-0.5 mt-0.5">
                                                            @foreach ($p->lo_hp_list as $hp)
                                                                <a href="https://wa.me/{{ $hp['wa'] }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-success d-inline-flex align-items-center text-nowrap" style="font-size: 0.75rem; column-gap: 6px;">
                                                                    <i class="bi bi-whatsapp flex-shrink-0" style="font-size: 0.78rem;" aria-hidden="true"></i>
                                                                    <span class="fw-semibold">{{ $hp['raw'] }}</span>
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    @elseif ($p->lo_hp)
                                                        <span class="ms-1 text-dark fw-semibold">({{ $p->lo_hp }})</span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-2">
                                        <div class="small lh-sm" style="min-width: 200px;">
                                            <div class="text-secondary d-flex align-items-start" style="column-gap: 7px; line-height: 1.45;">
                                                <i class="bi bi-geo-alt-fill text-danger flex-shrink-0" style="margin-top: 2px;" aria-hidden="true"></i>
                                                <span>{{ Str::limit($p->alamat, 60) }}</span>
                                            </div>
                                            <div class="mt-1">
                                                <span class="badge bg-light text-secondary border" style="font-size: 0.72rem;">Kec. {{ $p->kecamatan }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center py-2 text-nowrap" style="min-width: 105px;">
                                        @if (strtolower($p->sk3p3) === 'ada')
                                            <span class="badge-sk text-nowrap">
                                                <i class="bi bi-check2-circle flex-shrink-0" style="font-size: 0.88rem;" aria-hidden="true"></i>
                                                <span>Ada</span>
                                            </span>
                                        @else
                                            <span class="badge bg-warning bg-opacity-25 text-dark border border-warning rounded-pill px-2.5 py-1 fw-semibold small text-nowrap d-inline-flex align-items-center justify-content-center gap-1.5" style="font-size: 0.76rem; white-space: nowrap !important;">
                                                <i class="bi bi-hourglass-split flex-shrink-0" style="font-size: 0.82rem;" aria-hidden="true"></i>
                                                <span>Belum</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center py-2">
                                        <button type="button" class="btn btn-sm btn-primary text-white rounded-3 px-3 py-1.5 d-inline-flex align-items-center justify-content-center shadow-sm" data-bs-toggle="modal" data-bs-target="#modalParpol{{ $p->id }}" style="font-size: 0.79rem; font-weight: 600; column-gap: 6px; white-space: nowrap; border-radius: 8px !important; min-height: 38px;">
                                            <i class="bi bi-eye-fill" aria-hidden="true"></i>
                                            <span>Detail</span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Belum ada data partai politik yang sesuai dengan filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- PANE 2: MODE KARTU RINGKAS (Logo, Nama Partai, Status SK, Ketua + Tombol Detail) -->
            <div id="paneModeKartu" class="d-none" role="tabpanel" aria-labelledby="btnModeKartu">
                <div class="row g-3 g-md-4">
                    @forelse ($parpols as $p)
                        <div class="col-12 col-md-6 col-lg-4 parpol-card-item" data-kecamatan="{{ $p->kecamatan }}" data-search="{{ strtolower($p->nama_partai . ' ' . $p->akronim . ' ' . $p->ketua . ' ' . $p->sekretaris . ' ' . $p->bendahara . ' ' . $p->lo_nama . ' ' . $p->alamat . ' ' . $p->no_sk) }}">
                            <div class="party-card">
                                <div class="party-card-header bg-light border-bottom">
                                    <span class="badge bg-dark rounded-pill px-3 py-1.5 fw-bold">NO. {{ $p->nomor_urut }}</span>
                                    @if (strtolower($p->sk3p3) === 'ada')
                                        <span class="badge-sk"><i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i> SK3P3: Ada</span>
                                    @else
                                        <span class="badge bg-warning text-dark border border-warning rounded-pill px-2.5 py-1 fw-bold small"><i class="bi bi-hourglass-split me-1" aria-hidden="true"></i> SK3P3: Belum</span>
                                    @endif
                                </div>

                                <div class="party-card-body text-center py-4 px-3">
                                    <div class="mx-auto mb-3 logo-card-wrapper" style="width: 68px; height: 68px; padding: 6px; background: #ffffff; border-radius: 14px; border: 1.5px solid #cbd5e1; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0,0,0,0.06); overflow: hidden;">
                                        <img src="{{ asset($p->logo) }}?v=16" alt="Logo {{ $p->akronim }}" width="56" height="56" style="width: 100%; height: 100%; object-fit: contain; border-radius: 8px;">
                                    </div>

                                    <h5 class="fw-bold text-dark mb-1">{{ $p->akronim }}</h5>
                                    <p class="text-muted small mb-3 lh-sm">{{ $p->nama_partai }}</p>

                                    <div class="p-2.5 rounded-3 bg-light border small mt-auto">
                                        <span class="text-muted d-block" style="font-size: 0.72rem;">Ketua DPC / DPD</span>
                                        <strong class="text-dark d-block text-truncate" title="{{ $p->ketua }}">{{ $p->ketua }}</strong>
                                    </div>
                                </div>

                                <div class="party-card-footer px-3 pb-3 pt-1">
                                    <button type="button" class="btn btn-primary btn-sm w-100 py-2 fw-semibold rounded-3 d-inline-flex align-items-center justify-content-center gap-2" data-bs-toggle="modal" data-bs-target="#modalParpol{{ $p->id }}" style="min-height: 42px;">
                                        <i class="bi bi-eye-fill" aria-hidden="true"></i>
                                        <span>Detail</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="bg-white border rounded-4 p-4 text-center text-muted">Belum ada data partai politik yang sesuai dengan filter.</div>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Navigasi Halaman Pagination Terpadu -->
            @if ($parpols->hasPages())
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 p-3 mt-3 bg-white border rounded-4 shadow-sm">
                    <div class="text-muted small text-center text-md-start">
                        Menampilkan <strong class="text-dark">{{ $parpols->firstItem() }}</strong> - <strong class="text-dark">{{ $parpols->lastItem() }}</strong> dari <strong class="text-dark">{{ $parpols->total() }}</strong> Partai Politik
                        <span class="badge bg-light text-secondary border ms-1">Halaman {{ $parpols->currentPage() }} dari {{ $parpols->lastPage() }}</span>
                    </div>

                    <nav aria-label="Navigasi Halaman Parpol" class="w-100 w-md-auto d-flex justify-content-center">
                        <ul class="pagination pagination-sm pagination-custom mb-0 align-items-center justify-content-center justify-content-md-end" style="display: flex !important; flex-wrap: nowrap !important; gap: 4px !important; margin: 0 auto !important;">
                            {{-- Tombol Sebelumnya --}}
                            @if ($parpols->onFirstPage())
                                <li class="page-item disabled" style="flex-shrink: 0 !important;">
                                    <span class="page-link rounded-pill fw-semibold text-muted bg-light border" style="font-size: 0.72rem !important; padding: 4px 8px !important; white-space: nowrap !important;">
                                        <i class="bi bi-chevron-left me-0.5" aria-hidden="true"></i> Sebelumnya
                                    </span>
                                </li>
                            @else
                                <li class="page-item" style="flex-shrink: 0 !important;">
                                    <a class="page-link parpol-page-link rounded-pill fw-semibold border text-primary bg-white" href="{{ $parpols->previousPageUrl() }}#tabel-data" style="font-size: 0.72rem !important; padding: 4px 8px !important; white-space: nowrap !important;">
                                        <i class="bi bi-chevron-left me-0.5" aria-hidden="true"></i> Sebelumnya
                                    </a>
                                </li>
                            @endif

                            {{-- Nomor Halaman --}}
                            @foreach ($parpols->getUrlRange(1, $parpols->lastPage()) as $page => $url)
                                <li class="page-item {{ $page == $parpols->currentPage() ? 'active' : '' }}" style="flex-shrink: 0 !important;">
                                    <a class="page-link parpol-page-link page-link-num rounded-circle fw-bold border text-center" href="{{ $url }}#tabel-data" style="width: 28px !important; height: 28px !important; min-width: 28px !important; min-height: 28px !important; padding: 0 !important; font-size: 0.75rem !important; display: inline-flex !important; align-items: center !important; justify-content: center !important;">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endforeach

                            {{-- Tombol Selanjutnya --}}
                            @if ($parpols->hasMorePages())
                                <li class="page-item" style="flex-shrink: 0 !important;">
                                    <a class="page-link parpol-page-link rounded-pill fw-semibold border text-primary bg-white" href="{{ $parpols->nextPageUrl() }}#tabel-data" style="font-size: 0.72rem !important; padding: 4px 8px !important; white-space: nowrap !important;">
                                        Selanjutnya <i class="bi bi-chevron-right ms-0.5" aria-hidden="true"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled" style="flex-shrink: 0 !important;">
                                    <span class="page-link rounded-pill fw-semibold text-muted bg-light border" style="font-size: 0.72rem !important; padding: 4px 8px !important; white-space: nowrap !important;">
                                        Selanjutnya <i class="bi bi-chevron-right ms-0.5" aria-hidden="true"></i>
                                    </span>
                                </li>
                            @endif
                        </ul>
                    </nav>

                    {{-- Opsi Per Halaman --}}
                    <div class="d-flex align-items-center gap-1 small text-muted justify-content-center">
                        <span>Per Hal:</span>
                        <div class="btn-group btn-group-sm" role="group" aria-label="Jumlah partai per halaman">
                            <a href="{{ request()->fullUrlWithQuery(['per_page' => 6, 'page' => 1]) }}#tabel-data" class="btn btn-sm parpol-perpage-link {{ request('per_page') == 6 ? 'btn-primary text-white' : 'btn-outline-secondary' }}">6</a>
                            <a href="{{ request()->fullUrlWithQuery(['per_page' => 9, 'page' => 1]) }}#tabel-data" class="btn btn-sm parpol-perpage-link {{ (request('per_page') == 9 || !request('per_page')) ? 'btn-primary text-white' : 'btn-outline-secondary' }}">9</a>
                            <a href="{{ request()->fullUrlWithQuery(['per_page' => 'all', 'page' => 1]) }}#tabel-data" class="btn btn-sm parpol-perpage-link {{ (request('per_page') == 'all' || request('per_page') == 20) ? 'btn-primary text-white' : 'btn-outline-secondary' }}">Semua</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- ================= MATRIKS REALISASI PENDIDIKAN POLITIK (BANPOL) ================= -->
    <section class="py-5" id="dikpol" style="background-color: #f8fafc;">
        <div class="container container-parpol-wide py-4">
            <div class="text-center mb-5">
                <span class="section-badge"><i class="bi bi-mortarboard-fill me-1"></i> Bantuan Keuangan &amp; Kaderisasi</span>
                <h2 class="section-title">Matriks Realisasi Pendidikan Politik</h2>
                <p class="section-subtitle">
                    Transparansi pelaksanaan dan pertanggungjawaban kegiatan pendidikan politik partai politik di Kabupaten Tanah Laut T.A. 2026 yang didanai melalui pos Bantuan Keuangan Partai Politik (Banpol).
                </p>
            </div>

            <!-- Banner & 4 Stat Cards (Grid 2 Kolom Kompak di Layar Ponsel) -->
            <div class="row g-2 g-md-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="p-2 p-sm-3 bg-white rounded-3 border text-center shadow-sm h-100">
                        <div class="text-primary fs-4 fs-md-3 mb-1"><i class="bi bi-journal-check"></i></div>
                        <h5 class="fw-bold text-dark mb-0 fs-6 fs-md-5">{{ $totalDikpol }} Agenda</h5>
                        <span class="small text-muted" style="font-size: 0.72rem;">Agenda Terlaksana</span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="p-2 p-sm-3 bg-white rounded-3 border text-center shadow-sm h-100">
                        <div class="text-success fs-4 fs-md-3 mb-1"><i class="bi bi-cash-stack"></i></div>
                        <h5 class="fw-bold text-success mb-0 fs-6 fs-md-5">Rp {{ number_format($totalBiayaDikpol, 0, ',', '.') }}</h5>
                        <span class="small text-muted" style="font-size: 0.72rem;">100% Terserap</span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="p-2 p-sm-3 bg-white rounded-3 border text-center shadow-sm h-100">
                        <div class="text-warning fs-4 fs-md-3 mb-1"><i class="bi bi-people-fill"></i></div>
                        <h5 class="fw-bold text-dark mb-0 fs-6 fs-md-5">{{ $totalPesertaDikpol }} Peserta</h5>
                        <span class="small text-muted" style="font-size: 0.72rem;">Kader &amp; Konstituen</span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="p-2 p-sm-3 bg-white rounded-3 border text-center shadow-sm h-100">
                        <div class="text-danger fs-4 fs-md-3 mb-1"><i class="bi bi-geo-alt-fill"></i></div>
                        <h5 class="fw-bold text-dark mb-0 fs-6 fs-md-5">{{ $totalTempatDikpol }} Titik</h5>
                        <span class="small text-muted" style="font-size: 0.72rem;">Pelaihari &amp; Sekitarnya</span>
                    </div>
                </div>
            </div>

            <!-- Info Regulasi Permendagri Banpol -->
            <div class="alert alert-primary bg-white border border-primary-subtle shadow-sm rounded-3 p-3 mb-4 d-flex align-items-center gap-3">
                <div class="fs-2 text-primary flex-shrink-0"><i class="bi bi-info-circle-fill"></i></div>
                <div class="small">
                    <strong>Dasar Hukum Pelaksanaan Banpol:</strong> Sesuai Permendagri No. 78 Tahun 2020, dana Bantuan Keuangan Partai Politik diprioritaskan minimal 60% untuk kegiatan <strong>Pendidikan Politik</strong> bagi anggota partai politik dan masyarakat guna meningkatkan partisipasi politik, kesadaran hak dan kewajiban warga negara, serta etika berdemokrasi di Kabupaten Tanah Laut.
                </div>
            </div>

            <!-- Bilah Filter Dropdown Partai Politik (Dikpol Per Partai) -->
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white border">
                <div class="row g-3 align-items-center">
                    <div class="col-12 col-md-7">
                        <label for="filterPublicDikpolParpol" class="form-label fw-bold small text-dark mb-1">
                            <i class="bi bi-funnel-fill text-primary me-1" aria-hidden="true"></i> Pilih Partai Politik (Rincian &amp; Total Anggaran Khusus Per Partai)
                        </label>
                        <select id="filterPublicDikpolParpol" class="form-select" onchange="filterDikpolByParty(this, '#publicDikpolList', 'publicDikpolEmptyState', 'publicDikpolEmptyName')" style="min-height: 44px;">
                            <option value="all">-- Semua Partai yang Sudah Melaporkan ({{ $dikpolByParpol->count() }} Partai, Dipisahkan Per Partai) --</option>
                            @foreach (($allParpols ?? $parpols) as $pf)
                                @php $pfCount = $dikpolByParpol->has($pf->id) ? $dikpolByParpol->get($pf->id)->count() : 0; @endphp
                                <option value="{{ $pf->id }}" data-party-name="{{ $pf->akronim }} ({{ $pf->nama_partai }})">
                                    No. {{ sprintf('%02d', $pf->nomor_urut) }} - {{ $pf->akronim }} ({{ $pfCount }} Kegiatan)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-5 text-md-end">
                        <div class="p-2.5 px-3 rounded-3 bg-light border d-inline-flex align-items-center gap-2 small text-secondary w-100 w-md-auto justify-content-center justify-content-md-end">
                            <i class="bi bi-shield-check text-success fs-5 flex-shrink-0" aria-hidden="true"></i>
                            <span>Data anggaran &amp; peserta dipisahkan per partai</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State Jika Partai Dipilih Belum Ada Laporan -->
            <div id="publicDikpolEmptyState" class="d-none bg-white border rounded-4 p-4 text-center mb-4 shadow-sm">
                <i class="bi bi-journal-x fs-2 text-secondary d-block mb-2" aria-hidden="true"></i>
                <h5 class="fw-bold text-dark mb-1">Belum Ada Laporan Dikpol</h5>
                <p class="text-muted small mb-0">Partai <strong id="publicDikpolEmptyName">-</strong> belum memiliki catatan realisasi Pendidikan Politik T.A. 2026.</p>
            </div>

            <!-- Daftar Kartu Dikpol Terpisah Per Partai -->
            <div id="publicDikpolList">
                @forelse ($dikpolByParpol as $parpolId => $items)
                    @php
                        $party = $items->first()->parpol;
                        $partyBiaya = $items->sum('jumlah_biaya');
                        $partyPeserta = $items->sum('peserta_jumlah');
                    @endphp
                    <div class="dikpol-party-card" data-parpol-id="{{ $party->id }}">
                        <div class="dikpol-party-header">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <div class="logo-box flex-shrink-0" style="width: 50px !important; height: 50px !important; min-width: 50px !important; min-height: 50px !important;">
                                    <img src="{{ asset($party->logo) }}?v=16" alt="Logo {{ $party->akronim }}">
                                </div>
                                <div class="min-w-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-0.5">
                                        <span class="badge bg-dark rounded-pill px-2.5 py-1" style="font-size: 0.7rem;">No. {{ sprintf('%02d', $party->nomor_urut) }}</span>
                                        <h5 class="fw-bold text-dark mb-0 fs-6">{{ $party->akronim }}</h5>
                                    </div>
                                    <div class="small text-muted text-truncate">{{ $party->nama_partai }}</div>
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-lg-end gap-2 gap-md-3">
                                <div class="dikpol-party-stats">
                                    <span class="dikpol-stat-chip">
                                        <i class="bi bi-journal-check text-primary" aria-hidden="true"></i>
                                        <span>{{ $items->count() }} Agenda</span>
                                    </span>
                                    <span class="dikpol-stat-chip">
                                        <i class="bi bi-people-fill text-warning" aria-hidden="true"></i>
                                        <span>{{ number_format($partyPeserta, 0, ',', '.') }} Anggota</span>
                                    </span>
                                    <span class="dikpol-stat-chip text-success border-success-subtle bg-success bg-opacity-10">
                                        <i class="bi bi-cash-stack" aria-hidden="true"></i>
                                        <span>Total: Rp {{ number_format($partyBiaya, 0, ',', '.') }}</span>
                                    </span>
                                </div>

                                <button type="button" class="btn btn-primary btn-toggle-rincian shadow-sm" data-bs-toggle="collapse" data-bs-target="#collapsePublicDikpol{{ $party->id }}" aria-expanded="false" aria-controls="collapsePublicDikpol{{ $party->id }}">
                                    <span class="label-show"><i class="bi bi-chevron-down me-1" aria-hidden="true"></i> Lihat Rincian</span>
                                    <span class="label-hide"><i class="bi bi-chevron-up me-1" aria-hidden="true"></i> Tutup Rincian</span>
                                </button>
                            </div>
                        </div>

                        <div class="collapse border-top" id="collapsePublicDikpol{{ $party->id }}">
                            <!-- Ringkasan Khusus Partai Ini -->
                            <div class="dikpol-party-summary">
                                <div class="row g-2 text-center text-md-start">
                                    <div class="col-4">
                                        <div class="small text-muted" style="font-size: 0.72rem;">Agenda {{ $party->akronim }}</div>
                                        <div class="fw-bold text-dark">{{ $items->count() }} Kegiatan</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="small text-muted" style="font-size: 0.72rem;">Total Anggota / Peserta</div>
                                        <div class="fw-bold text-primary">{{ number_format($partyPeserta, 0, ',', '.') }} Orang</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="small text-muted" style="font-size: 0.72rem;">Total Anggaran {{ $party->akronim }}</div>
                                        <div class="fw-bold text-success">Rp {{ number_format($partyBiaya, 0, ',', '.') }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="swipe-hint d-md-none mb-0 rounded-0 border-0 border-bottom">
                                <i class="bi bi-arrow-left-right text-primary fs-6" aria-hidden="true"></i>
                                <span>Geser tabel ke samping untuk melihat keterangan, biaya &amp; rincian kegiatan</span>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                                    <thead class="table-light text-uppercase small text-secondary">
                                        <tr>
                                            <th class="text-center" style="width: 45px;">No</th>
                                            <th style="min-width: 240px;">Jenis / Nama Kegiatan &amp; Keterangan</th>
                                            <th style="min-width: 170px;">Tempat &amp; Tanggal</th>
                                            <th class="text-center" style="min-width: 110px;">Anggota</th>
                                            <th class="text-end text-nowrap" style="min-width: 140px;">Biaya (Rp)</th>
                                            <th class="text-center" style="min-width: 130px;">Detail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($items as $idx => $d)
                                            <tr>
                                                <td class="text-center fw-bold text-secondary">{{ $idx + 1 }}</td>
                                                <td>
                                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle mb-1" style="font-size: 0.7rem;">{{ $d->jenis_kegiatan ?: 'Pendidikan Politik' }}</span>
                                                    <div class="fw-semibold text-dark text-capitalize">{{ $d->nama_kegiatan }}</div>
                                                    @if ($d->pemimpin_rapat)
                                                        <div class="small text-primary fw-medium mt-0.5"><i class="bi bi-person-badge me-1" aria-hidden="true"></i>Pemimpin Rapat: <strong>{{ $d->pemimpin_rapat }}</strong></div>
                                                    @endif
                                                    @if ($d->keterangan)
                                                        @php
                                                            $ketRaw = trim($d->keterangan);
                                                            $ketParts = preg_split('/(?=(?:^|\s)\d+\.\s)/u', $ketRaw, -1, PREG_SPLIT_NO_EMPTY);
                                                            $ketParts = array_values(array_filter(array_map('trim', $ketParts)));
                                                            $isNumberedList = count($ketParts) > 1 && preg_match('/^\d+\.\s/', $ketParts[0]);
                                                        @endphp
                                                        @if ($isNumberedList)
                                                            <div class="small text-muted mt-1 d-flex flex-column gap-1">
                                                                @foreach ($ketParts as $part)
                                                                    @php preg_match('/^(\d+\.)\s*(.*)$/s', $part, $m); @endphp
                                                                    @if (!empty($m))
                                                                        <div class="d-flex align-items-start gap-1">
                                                                            <span class="fw-semibold text-secondary flex-shrink-0">{{ $m[1] }}</span>
                                                                            <span class="flex-grow-1">{{ $m[2] }}</span>
                                                                        </div>
                                                                    @else
                                                                        <div>{{ $part }}</div>
                                                                    @endif
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <div class="small text-muted mt-1">{!! nl2br(e($ketRaw)) !!}</div>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td class="small">
                                                    <div class="text-dark fw-medium d-flex align-items-start gap-1"><i class="bi bi-geo-alt-fill text-danger flex-shrink-0" style="margin-top: 2px;" aria-hidden="true"></i><span>{{ $d->tempat_pelaksanaan ?? 'Kab. Tanah Laut' }}</span></div>
                                                    <div class="text-muted text-nowrap mt-0.5"><i class="bi bi-calendar-event text-primary me-1" aria-hidden="true"></i>{{ $d->tanggal_pelaksanaan }}</div>
                                                    @if ($d->waktu_rentang)
                                                        <div class="text-muted text-nowrap mt-0.5"><i class="bi bi-clock text-secondary me-1" aria-hidden="true"></i>{{ $d->waktu_rentang }}</div>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2 py-1 fw-bold text-nowrap">{{ number_format($d->peserta_jumlah, 0, ',', '.') }} Orang</span>
                                                </td>
                                                <td class="text-end fw-bold text-success text-nowrap">
                                                    Rp {{ number_format($d->jumlah_biaya, 0, ',', '.') }}
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-outline-primary btn-sm rounded-3 px-2.5 py-1 fw-semibold text-nowrap" data-bs-toggle="modal" data-bs-target="#modalRincianDikpol{{ $d->id }}">
                                                        <i class="bi bi-eye me-1" aria-hidden="true"></i> Lihat rincian
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light fw-bold">
                                        <tr>
                                            <td colspan="3" class="text-end text-uppercase text-secondary small">Total Khusus {{ $party->akronim }}:</td>
                                            <td class="text-center text-primary text-nowrap">{{ number_format($partyPeserta, 0, ',', '.') }} Orang</td>
                                            <td class="text-end text-success text-nowrap">Rp {{ number_format($partyBiaya, 0, ',', '.') }}</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border rounded-4 p-4 text-center text-muted mb-4">Belum ada data realisasi pendidikan politik.</div>
                @endforelse
            </div>

            <!-- Petunjuk Tambahan / Alur Bagi LO Partai -->
            <div class="p-3 bg-white rounded-3 border shadow-sm d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="text-success fs-3 flex-shrink-0"><i class="bi bi-file-earmark-arrow-up-fill"></i></div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Ingin Mengajukan Pembaruan Laporan Dikpol Partai Anda?</h6>
                        <span class="text-muted small">Pengurus atau Petugas Penghubung (LO) partai politik dapat melampirkan berkas berita acara dan LPJ ke tim Bakesbangpol.</span>
                    </div>
                </div>
                <a href="#lapor" class="btn btn-outline-primary btn-sm fw-semibold px-3 py-2 rounded-3 w-100 w-sm-auto text-center flex-shrink-0">
                    <i class="bi bi-pencil-square me-1"></i> Form Layanan Pengkinian Data
                </a>
            </div>
        </div>
    </section>

    @foreach ($dikpols as $d)
        <div class="modal fade" id="modalRincianDikpol{{ $d->id }}" tabindex="-1" aria-labelledby="modalRincianLabel{{ $d->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"><div class="modal-content">
                <div class="modal-header bg-dark text-white"><div><small class="text-white-50">{{ $d->parpol->akronim ?? '' }}</small><h5 class="modal-title" id="modalRincianLabel{{ $d->id }}">{{ $d->nama_kegiatan }}</h5></div><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
                <div class="modal-body"><dl class="row mb-0">
                    <dt class="col-sm-4">Tanggal</dt><dd class="col-sm-8">{{ $d->tanggal_pelaksanaan }}</dd>
                    @if ($d->waktu_rentang)<dt class="col-sm-4">Waktu</dt><dd class="col-sm-8">{{ $d->waktu_rentang }}</dd>@endif
                    <dt class="col-sm-4">Tempat</dt><dd class="col-sm-8">{{ $d->tempat_pelaksanaan }}</dd>
                    <dt class="col-sm-4">Jenis Kegiatan</dt><dd class="col-sm-8">{{ $d->jenis_kegiatan ?: 'Pendidikan Politik' }}</dd>
                    <dt class="col-sm-4">Pemimpin / Ketua Rapat</dt><dd class="col-sm-8">{{ $d->pemimpin_rapat ?: 'Belum dicantumkan' }}</dd>
                    <dt class="col-sm-4">Jumlah anggota / peserta</dt><dd class="col-sm-8">{{ number_format($d->peserta_jumlah, 0, ',', '.') }} orang</dd>
                    <dt class="col-sm-4">Biaya kegiatan</dt><dd class="col-sm-8">Rp {{ number_format($d->jumlah_biaya, 0, ',', '.') }}</dd>
                    @if ($d->keterangan)<dt class="col-sm-4">Keterangan</dt><dd class="col-sm-8">{{ $d->keterangan }}</dd>@endif
                </dl>
                @if (!empty($d->all_dokumentasi))
                    <div class="row g-2 mt-3">
                        @foreach ($d->all_dokumentasi as $foto)
                            <div class="{{ count($d->all_dokumentasi) > 1 ? 'col-6' : 'col-12' }}">
                                <a href="{{ asset($foto) }}" target="_blank" rel="noopener noreferrer" class="d-block border rounded overflow-hidden bg-black text-center">
                                    <img src="{{ asset($foto) }}" alt="Dokumentasi {{ $d->nama_kegiatan }}" class="img-fluid" style="max-height: 280px; width: 100%; object-fit: cover;">
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="mt-3 text-muted">Dokumentasi foto belum diunggah.</div>
                @endif
                </div>
            </div></div>
        </div>
    @endforeach

    <!-- Modals untuk Pembesaran Foto Dokumentasi Dikpol -->
    @foreach ($dikpols as $d)
        @if ($d->dokumentasi)
            <div class="modal fade modal-foto-dikpol" id="modalFotoDikpol{{ $d->id }}" tabindex="-1" aria-labelledby="modalFotoLabel{{ $d->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                        <div class="modal-header bg-dark text-white p-3 d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 gap-sm-3 min-w-0">
                                <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3 d-inline-flex align-items-center gap-1 flex-shrink-0 fw-semibold" data-bs-dismiss="modal" aria-label="Kembali">
                                    <i class="bi bi-arrow-left"></i> <span>Kembali</span>
                                </button>
                                <div class="min-w-0">
                                    <span class="badge bg-warning text-dark text-uppercase px-2 py-1 mb-1">Dokumentasi Pendidikan Politik</span>
                                    <h5 class="modal-title fw-bold mb-0 text-capitalize fs-6 fs-sm-5 text-truncate" id="modalFotoLabel{{ $d->id }}">{{ $d->nama_kegiatan }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="modal-body p-2 p-sm-3 text-center bg-black d-flex align-items-center justify-content-center" style="min-height: 240px;">
                            <img src="{{ asset($d->dokumentasi) }}" alt="Dokumentasi {{ $d->nama_kegiatan }}" class="img-fluid rounded" style="max-height: 70vh; width: auto; max-width: 100%; object-fit: contain;">
                        </div>
                        <div class="modal-footer bg-light p-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="text-start small">
                                <div><i class="bi bi-geo-alt-fill text-danger me-1"></i> <strong>Tempat:</strong> {{ $d->tempat_pelaksanaan ?? 'Kabupaten Tanah Laut' }}</div>
                                <div><i class="bi bi-calendar-event text-primary me-1"></i> <strong>Tanggal:</strong> {{ $d->tanggal_pelaksanaan }} &bull; <strong>Peserta:</strong> {{ $d->peserta_jumlah }} Orang &bull; <strong>Biaya:</strong> <span class="text-nowrap">Rp {{ number_format($d->jumlah_biaya, 0, ',', '.') }}</span></div>
                            </div>
                            <button type="button" class="btn btn-primary btn-sm rounded-pill px-4 d-inline-flex align-items-center gap-1 fw-semibold ms-auto" data-bs-dismiss="modal">
                                <i class="bi bi-arrow-left"></i> <span>Kembali</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    <!-- ================= SEBARAN WILAYAH SEKRETARIAT ================= -->
    <section class="py-5" id="sebaran">
        <div class="container py-3 py-md-4">
            <div class="text-center mb-4 mb-md-5">
                <span class="section-badge"><i class="bi bi-map me-1" aria-hidden="true"></i> Pemetaan Kantor</span>
                <h2 class="section-title">Sebaran Kantor Sekretariat Partai Politik</h2>
                <p class="section-subtitle">
                    Distribusi letak kantor DPC/DPD partai politik di wilayah Kabupaten Tanah Laut berdasarkan kelurahan dan kecamatan.
                </p>
            </div>

            @php
                $sebaranPelaihari = [
                    [
                        'wilayah' => 'Kelurahan Angsau',
                        'alamat' => 'Jl. Boejasin, Jl. KH Mansyur, Jl. Ks Tubun, Jl. Almanar, Puri Anggoro, Jl. Al Jihad Manunggal',
                        'jumlah' => '7 Parpol',
                        'partai' => 'PKB, Gerindra, Golkar, NasDem, Demokrat, PSI, Ummat',
                    ],
                    [
                        'wilayah' => 'Kelurahan Pelaihari',
                        'alamat' => 'Jl. Majakeling No.10, Jl. Norsehat, Jl. Gembira No.29',
                        'jumlah' => '3 Parpol',
                        'partai' => 'PBB, Gema Bangsa, Garuda',
                    ],
                    [
                        'wilayah' => 'Kelurahan Sarang Halang',
                        'alamat' => 'Jl. A. Yani, Jl. A. Syairani',
                        'jumlah' => '3 Parpol',
                        'partai' => 'Gelora, PKS, Hanura',
                    ],
                    [
                        'wilayah' => 'Kelurahan Karang Taruna',
                        'alamat' => 'Jl. Raya Takisung, Komp. Permata Jingga, Komp. Perumahan SATP',
                        'jumlah' => '3 Parpol',
                        'partai' => 'PAN, Perindo, PPP',
                    ],
                    [
                        'wilayah' => 'Kelurahan Pabahanan',
                        'alamat' => 'Jl. A. Yani Rt.04 Rw.02',
                        'jumlah' => '1 Parpol',
                        'partai' => 'PDI Perjuangan',
                    ],
                    [
                        'wilayah' => 'Desa Atu Atu',
                        'alamat' => 'Jl. Kolonel Soepirman Rt.03 Rw.01 No.86',
                        'jumlah' => '1 Parpol',
                        'partai' => 'PKN',
                    ],
                    [
                        'wilayah' => 'Desa Panggung',
                        'alamat' => 'Jl. Pondok Indah III Desa Panggung',
                        'jumlah' => '1 Parpol',
                        'partai' => 'Partai Buruh',
                    ],
                ];
            @endphp

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="wilayah-box shadow-sm">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                            <div class="min-w-0">
                                <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2"><i class="bi bi-geo-alt-fill text-primary flex-shrink-0" aria-hidden="true"></i><span>Kecamatan Pelaihari</span></h5>
                                <span class="small text-muted">Ibu Kota Kabupaten Tanah Laut</span>
                            </div>
                            <span class="badge bg-primary px-3 py-2 rounded-pill flex-shrink-0" style="font-size: 0.85rem;">{{ $totalPelaihari }} Partai</span>
                        </div>
                        <ul class="list-group list-group-flush small">
                            @foreach ($sebaranPelaihari as $row)
                                <li class="list-group-item px-0 py-3">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                        <strong class="text-dark">{{ $row['wilayah'] }}</strong>
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-2.5 py-1 flex-shrink-0" style="font-size: 0.72rem;">{{ $row['jumlah'] }}</span>
                                    </div>
                                    <div class="text-muted mb-2" style="line-height: 1.5; overflow-wrap: anywhere;">{{ $row['alamat'] }}</div>
                                    <div class="d-inline-block rounded-2 px-2.5 py-1 bg-light border text-secondary fw-medium" style="font-size: 0.76rem; line-height: 1.45; white-space: normal; max-width: 100%; overflow-wrap: anywhere;">
                                        {{ $row['partai'] }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="wilayah-box shadow-sm">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                            <div class="min-w-0">
                                <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2"><i class="bi bi-geo-alt-fill text-danger flex-shrink-0" aria-hidden="true"></i><span>Kecamatan Batu Ampar</span></h5>
                                <span class="small text-muted">Wilayah Luar Ibu Kota</span>
                            </div>
                            <span class="badge bg-danger px-3 py-2 rounded-pill flex-shrink-0" style="font-size: 0.85rem;">{{ $totalBatuAmpar }} Partai</span>
                        </div>
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item px-0 py-3">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                    <strong class="text-dark">Desa Damit Hulu</strong>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill px-2.5 py-1 flex-shrink-0" style="font-size: 0.72rem;">1 Parpol</span>
                                </div>
                                <div class="text-muted mb-2" style="line-height: 1.5; overflow-wrap: anywhere;">Jl. Damit Hulu RT. 05 Desa Damit Hulu</div>
                                <div class="d-inline-block rounded-2 px-2.5 py-1 bg-light border text-secondary fw-medium" style="font-size: 0.76rem; line-height: 1.45; white-space: normal; max-width: 100%; overflow-wrap: anywhere;">
                                    Partai Gerakan Rakyat
                                </div>
                            </li>
                        </ul>

                        <div class="p-3 bg-light rounded-3 mt-4 border">
                            <h6 class="fw-bold text-dark mb-1"><i class="bi bi-info-circle-fill text-info me-1" aria-hidden="true"></i> Catatan Keterbukaan Publik</h6>
                            <p class="small text-secondary mb-0" style="line-height: 1.55;">
                                Seluruh alamat sekretariat di atas tercatat resmi pada dokumen pendataan partai politik Kabupaten Tanah Laut Tahun 2026 dan dapat dikunjungi untuk urusan koordinasi atau kepemiluan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= BANNER CTA PENGKINIAN DATA DPC PARPOL ================= -->
    <section class="py-5 bg-white border-top border-bottom" id="lapor">
        <div class="container py-2 py-md-3">
            @if (session('lapor_success'))
                <div class="alert alert-success d-flex align-items-center mb-4 rounded-4 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill fs-4 me-3 flex-shrink-0" aria-hidden="true"></i>
                    <div>
                        <strong>Laporan Terkirim!</strong> {{ session('lapor_success') }}
                    </div>
                </div>
            @endif

            <div class="cta-lapor-banner d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-4">
                <div style="max-width: 720px;">
                    <div class="text-warning fw-bold text-uppercase small mb-2" style="letter-spacing: 0.08em;">
                        <i class="bi bi-pencil-square me-1" aria-hidden="true"></i> Layanan Khusus Parpol
                    </div>
                    <h2 class="fw-bold text-white mb-2" style="font-size: clamp(1.35rem, 3vw, 1.85rem); letter-spacing: -0.015em;">
                        Pengkinian / Perubahan Data DPC Parpol
                    </h2>
                    <p class="text-light opacity-75 mb-0" style="font-size: 0.94rem; line-height: 1.6;">
                        Pengurus DPC/DPD atau Liaison Officer (LO) yang memiliki pembaruan Nomor SK, pergantian pengurus, atau perubahan alamat sekretariat dapat mengajukan laporan melalui formulir resmi kami.
                    </p>
                </div>

                <div class="flex-shrink-0 w-100 w-lg-auto">
                    <button type="button" class="btn btn-warning text-dark fw-bold px-4 py-3 rounded-3 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-lg-auto" data-bs-toggle="modal" data-bs-target="#modalLaporPerubahan" style="min-height: 48px; font-size: 0.95rem;">
                        <i class="bi bi-file-earmark-plus-fill" aria-hidden="true"></i>
                        <span>Buka Formulir Pembaruan</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= MODAL FORMULIR PEMBARUAN DATA DPC PARPOL ================= -->
    <div class="modal fade" id="modalLaporPerubahan" tabindex="-1" aria-labelledby="modalLaporPerubahanLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header bg-dark text-white p-3 p-md-4">
                    <div>
                        <span class="badge bg-warning text-dark fw-bold text-uppercase mb-1" style="font-size: 0.7rem;">Layanan Khusus Parpol</span>
                        <h4 class="modal-title fw-bold mb-0 fs-5" id="modalLaporPerubahanLabel">Formulir Permohonan Pembaruan Data</h4>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <form action="{{ route('parpol.lapor') }}" method="POST">
                    @csrf
                    <div class="modal-body p-3 p-md-4 bg-light">
                        @if ($errors->hasAny(['nama_partai', 'nama_pemohon', 'jabatan', 'no_hp', 'rincian_perubahan']))
                            <div class="alert alert-danger small mb-3" role="alert">
                                <strong>Periksa kembali isian formulir:</strong>
                                <ul class="mb-0 mt-1 ps-3">
                                    @foreach ($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="laporNamaPartai" class="form-label small fw-bold">Pilih Partai Politik <span class="text-danger">*</span></label>
                                <select id="laporNamaPartai" class="form-select" name="nama_partai" required style="min-height: 46px; font-size: 15px;">
                                    <option value="">-- Pilih Partai Politik ({{ $totalParpol }} Parpol) --</option>
                                    @foreach (($allParpols ?? $parpols) as $p)
                                        @php $optVal = $p->akronim . ' - ' . $p->nama_partai; @endphp
                                        <option value="{{ $optVal }}" {{ old('nama_partai') === $optVal ? 'selected' : '' }}>{{ $p->nomor_urut }}. {{ $p->akronim }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="laporNamaPemohon" class="form-label small fw-bold">Nama Pemohon / Pelapor <span class="text-danger">*</span></label>
                                <input id="laporNamaPemohon" type="text" class="form-control" name="nama_pemohon" value="{{ old('nama_pemohon') }}" placeholder="Nama lengkap Anda" required style="min-height: 46px; font-size: 15px;">
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="laporJabatan" class="form-label small fw-bold">Jabatan di Partai <span class="text-danger">*</span></label>
                                <input id="laporJabatan" type="text" class="form-control" name="jabatan" value="{{ old('jabatan') }}" placeholder="Contoh: LO / Sekretaris DPC" required style="min-height: 46px; font-size: 15px;">
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="laporNoHp" class="form-label small fw-bold">No. Kontak / Telepon Aktif (WhatsApp) <span class="text-danger">*</span></label>
                                <input id="laporNoHp" type="tel" class="form-control" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required style="min-height: 46px; font-size: 15px;">
                            </div>

                            <div class="col-12">
                                <label for="laporRincian" class="form-label small fw-bold">Rincian Perubahan Data <span class="text-danger">*</span></label>
                                <textarea id="laporRincian" class="form-control" name="rincian_perubahan" rows="4" placeholder="Sampaikan perubahan yang diajukan (misal: Nomor SK baru, pergantian nama pengurus, atau pemindahan alamat kantor)..." required style="font-size: 15px; min-height: 110px;">{{ old('rincian_perubahan') }}</textarea>
                            </div>
                        </div>

                        <div class="mt-3 p-2.5 bg-white rounded-3 border small text-secondary d-flex align-items-center gap-2">
                            <i class="bi bi-info-circle-fill text-primary flex-shrink-0" aria-hidden="true"></i>
                            <span>Lampirkan nomor SK terbaru pada rincian. Tim verifikator akan menghubungi nomor LO untuk konfirmasi berkas.</span>
                        </div>
                    </div>

                    <div class="modal-footer bg-white p-3 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal" style="min-height: 44px;">Batal</button>
                        <button type="submit" class="btn btn-primary fw-bold px-4 d-inline-flex align-items-center justify-content-center gap-2" style="min-height: 44px;">
                            <i class="bi bi-send-check" aria-hidden="true"></i>
                            <span>Kirim Permohonan Pembaruan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= MODAL DETAIL PROFIL TIAP PARTAI ================= -->
    @foreach (($allParpols ?? $parpols) as $p)
        @php
            $hasVisiMisi = !empty($p->visi) || !empty($p->misi);
            $hasDikpol = $p->pendidikanPolitik->count() > 0;
            $hasExtraTabs = $hasVisiMisi || $hasDikpol;
        @endphp
        <div class="modal fade modal-parpol-detail" id="modalParpol{{ $p->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $p->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered {{ $hasExtraTabs ? 'modal-xl' : 'modal-lg' }}">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header bg-dark text-white p-3 p-md-4">
                        <div class="d-flex align-items-center gap-2 gap-sm-3 flex-grow-1 min-w-0 pe-2">
                            <div style="width: 48px; height: 48px; background: #ffffff; border-radius: 10px; padding: 2px; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1.5px solid rgba(255,255,255,0.2);" class="flex-shrink-0">
                                <img src="{{ asset($p->logo) }}?v=16" alt="Logo {{ $p->akronim }}" style="width: 100%; height: 100%; object-fit: contain; border-radius: 8px;">
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <span class="badge bg-danger text-uppercase px-2 py-1 mb-1" style="font-size: 0.7rem;">Nomor Urut {{ $p->nomor_urut }}</span>
                                <h4 class="modal-title fw-bold mb-0 fs-5 fs-sm-4 text-break" id="modalLabel{{ $p->id }}">{{ $p->akronim }}</h4>
                                <span class="small text-light opacity-75 d-block text-wrap lh-sm text-break">{{ $p->nama_partai }}</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-3 p-md-4">
                        @if ($hasExtraTabs)
                            <!-- Nav Tabs Khusus Partai yang Memiliki Visi-Misi atau Laporan Dikpol (Vertikal di HP, Sebaris di Tablet/PC) -->
                            <ul class="nav nav-pills modal-nav-pills mb-4 p-1 bg-light rounded-3 border d-flex flex-column flex-sm-row gap-1" id="modalTab{{ $p->id }}" role="tablist">
                                <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link active fw-bold py-2 w-100 text-center" id="profil-tab{{ $p->id }}" data-bs-toggle="tab" data-bs-target="#profil-content{{ $p->id }}" type="button" role="tab" aria-controls="profil-content{{ $p->id }}" aria-selected="true">
                                        <i class="bi bi-shield-check me-1"></i> Legalitas & Pengurus
                                    </button>
                                </li>
                                @if ($hasVisiMisi)
                                    <li class="nav-item flex-fill" role="presentation">
                                        <button class="nav-link fw-bold py-2 w-100 text-center" id="visimisi-tab{{ $p->id }}" data-bs-toggle="tab" data-bs-target="#visimisi-content{{ $p->id }}" type="button" role="tab" aria-controls="visimisi-content{{ $p->id }}" aria-selected="false">
                                            <i class="bi bi-compass-fill me-1"></i> Visi &amp; Misi
                                        </button>
                                    </li>
                                @endif
                                @if ($hasDikpol)
                                    <li class="nav-item flex-fill" role="presentation">
                                        <button class="nav-link fw-bold py-2 w-100 text-center" id="dikpol-tab{{ $p->id }}" data-bs-toggle="tab" data-bs-target="#dikpol-content{{ $p->id }}" type="button" role="tab" aria-controls="dikpol-content{{ $p->id }}" aria-selected="false">
                                            <i class="bi bi-mortarboard-fill me-1"></i> Dikpol 2026
                                            <span class="badge bg-danger ms-1">{{ $p->pendidikanPolitik->count() }}</span>
                                        </button>
                                    </li>
                                @endif
                            </ul>

                            <div class="tab-content" id="modalTabContent{{ $p->id }}">
                                <!-- Tab 1: Legalitas & Struktur -->
                                <div class="tab-pane fade show active" id="profil-content{{ $p->id }}" role="tabpanel" aria-labelledby="profil-tab{{ $p->id }}">
                        @endif

                        <div class="row g-4">
                            <!-- Kolom Kiri: Legalitas & Alamat -->
                            <div class="col-md-6 border-end-md">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bi bi-file-earmark-check me-1"></i> Legalitas Kepengurusan
                                </h6>
                                <div class="p-3 bg-light rounded-3 mb-3 small">
                                    <div class="text-muted">Nomor Surat Keputusan (SK):</div>
                                    <strong class="text-dark fs-6">{{ $p->no_sk }}</strong>
                                    @if (!empty($p->tanggal_sk) && trim($p->tanggal_sk) !== '-')
                                        <div class="text-muted mt-2">Tanggal Penetapan SK:</div>
                                        <strong class="text-dark">{{ $p->tanggal_sk }}</strong>
                                    @else
                                        <div class="text-muted mt-2">Tanggal Penetapan SK:</div>
                                        <span class="text-secondary fst-italic">Tanggal belum diatur</span>
                                    @endif
                                    <div class="text-muted mt-2">Status SK3P3:</div>
                                    @if (strtolower($p->sk3p3) === 'ada')
                                        <span class="badge bg-success text-uppercase">{{ $p->sk3p3 }} (Terverifikasi)</span>
                                    @else
                                        <span class="badge bg-warning text-dark text-uppercase">{{ $p->sk3p3 }} (Dalam Proses)</span>
                                    @endif
                                    @if ($p->sk3p3_dokumen || $p->sk3p3_ttd_foto)
                                        <div class="d-flex flex-wrap gap-2 mt-2">
                                            @if ($p->sk3p3_dokumen)
                                                <a class="btn btn-sm btn-outline-primary" href="{{ asset($p->sk3p3_dokumen) }}" target="_blank" rel="noopener noreferrer">
                                                    <i class="bi bi-file-earmark-check me-1"></i> Lihat Scan SK3P3
                                                </a>
                                            @endif
                                            @if ($p->sk3p3_ttd_foto)
                                                <a class="btn btn-sm btn-outline-secondary" href="{{ asset($p->sk3p3_ttd_foto) }}" target="_blank" rel="noopener noreferrer">
                                                    <i class="bi bi-pen me-1"></i> Lihat Tanda Tangan / Foto Surat
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <h6 class="fw-bold text-primary mb-2">
                                    <i class="bi bi-geo-alt me-1"></i> Alamat Kantor Sekretariat
                                </h6>
                                <p class="small text-secondary mb-2">
                                    {{ $p->alamat }}
                                </p>
                                <div class="small text-muted mb-3">
                                    Kelurahan/Desa: <strong>{{ $p->kelurahan_desa ?? '-' }}</strong><br>
                                    Kecamatan: <strong>{{ $p->kecamatan }}</strong><br>
                                    Kabupaten: <strong>{{ $p->kabupaten }}, {{ $p->provinsi }}</strong>
                                </div>
                                <a href="https://www.google.com/maps/search/{{ urlencode($p->alamat) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-map me-1"></i> Buka di Google Maps
                                </a>
                            </div>

                            <!-- Kolom Kanan: Susunan Pengurus & LO -->
                            <div class="col-md-6 ps-md-4">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bi bi-people me-1"></i> Susunan Pengurus DPC / DPD
                                </h6>
                                <div class="list-group list-group-flush small mb-3">
                                    <div class="list-group-item px-0">
                                        <span class="text-muted d-block">Ketua:</span>
                                        <strong class="fs-6 text-dark">{{ $p->ketua }}</strong>
                                        @if ($p->no_hp_ketua && $p->no_hp_ketua != '-')
                                            <div class="text-muted small">No. HP: {{ $p->no_hp_ketua }}</div>
                                        @endif
                                    </div>
                                    <div class="list-group-item px-0">
                                        <span class="text-muted d-block">Sekretaris:</span>
                                        <strong class="fs-6 text-dark">{{ $p->sekretaris }}</strong>
                                    </div>
                                    <div class="list-group-item px-0">
                                        <span class="text-muted d-block">Bendahara:</span>
                                        <strong class="fs-6 text-dark">{{ $p->bendahara }}</strong>
                                    </div>
                                </div>

                                <div class="p-3 rounded-3 bg-light border">
                                    <span class="text-primary fw-bold small text-uppercase d-block mb-1">
                                        <i class="bi bi-person-badge me-1"></i> Petugas Penghubung (LO)
                                    </span>
                                    <h6 class="fw-bold text-dark mb-2">{{ $p->lo_nama }}</h6>
                                    @if (!empty($p->lo_hp_list))
                                        <div class="d-flex flex-column gap-2">
                                            @foreach ($p->lo_hp_list as $hp)
                                                <div class="p-2 bg-white rounded-2 border d-flex align-items-center gap-2">
                                                    <div class="text-success fs-5 flex-shrink-0"><i class="bi bi-whatsapp"></i></div>
                                                    <div class="min-w-0">
                                                        <span class="text-muted small d-block" style="font-size: 0.72rem;">Nomor WhatsApp / Kontak LO:</span>
                                                        <a href="https://wa.me/{{ $hp['wa'] }}" target="_blank" class="text-decoration-none text-success fw-bold fs-6">
                                                            {{ $hp['raw'] }}
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @elseif ($p->lo_hp)
                                        <div class="p-2 bg-white rounded-2 border d-flex align-items-center gap-2">
                                            <div class="text-primary fs-5"><i class="bi bi-telephone-fill"></i></div>
                                            <div>
                                                <span class="text-muted small d-block" style="font-size: 0.75rem;">Nomor Telepon / Kontak LO:</span>
                                                <strong class="text-dark fs-6">{{ $p->lo_hp }}</strong>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted small">Nomor kontak belum tercantum</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if ($hasExtraTabs)
                                </div><!-- End Tab 1: Profil & Legalitas -->

                                @if ($hasVisiMisi)
                                    <!-- Tab 2: Visi & Misi Partai -->
                                    <div class="tab-pane fade" id="visimisi-content{{ $p->id }}" role="tabpanel" aria-labelledby="visimisi-tab{{ $p->id }}">
                                        <!-- Banner Header Visi Misi (Responsif Mobile) -->
                                        <div class="p-3 p-sm-4 mb-4 rounded-3 text-white d-flex flex-column flex-sm-row align-items-center align-items-sm-center justify-content-between gap-3 shadow-sm overflow-hidden text-center text-sm-start" style="background: linear-gradient(135deg, #0f2b48 0%, #064e3b 100%);">
                                            <div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-center gap-3 w-100 flex-grow-1 min-w-0 text-center text-sm-start">
                                                <!-- Wadah Persegi Logo di Tengah (mx-auto di Mobile) -->
                                                <div class="modal-banner-logo mx-auto mx-sm-0 shadow-sm">
                                                    <img src="{{ asset($p->logo) }}?v=16" alt="Logo {{ $p->akronim }}">
                                                </div>
                                                <div class="flex-grow-1 min-w-0 w-100 text-center text-sm-start">
                                                    <span class="badge bg-warning text-dark fw-bold text-uppercase px-2.5 py-1 mb-2 text-wrap lh-base d-inline-block" style="font-size: 0.72rem; white-space: normal; word-break: break-word;">
                                                        <i class="bi bi-compass-fill me-1 d-none d-md-inline-block"></i> Landasan Ideologi &amp; Cita-Cita Politik
                                                    </span>
                                                    <h5 class="fw-bold mb-1 fs-5 fs-sm-4 text-wrap text-break lh-sm text-white text-center text-sm-start">Visi &amp; Misi Resmi {{ $p->nama_partai }} ({{ $p->akronim }})</h5>
                                                    <div class="small opacity-75 text-wrap text-break text-center text-sm-start">Nomor Urut {{ $p->nomor_urut }} &bull; DPD Kabupaten Tanah Laut</div>
                                                </div>
                                            </div>
                                            <div class="w-100 w-sm-auto text-center text-sm-end flex-shrink-0 mt-1 mt-sm-0">
                                                <span class="badge bg-light text-dark px-3 py-2 fw-semibold text-wrap lh-base d-inline-block" style="font-size: 0.78rem; white-space: normal;">
                                                    <i class="bi bi-check-circle-fill text-success me-1"></i> Dokumen AD/ART Resmi
                                                </span>
                                            </div>
                                        </div>

                                        <div class="row g-4">
                                            @if ($p->visi)
                                                <div class="col-12">
                                                    <div class="card border-0 shadow-sm rounded-4" style="border-left: 6px solid #0d6efd !important; background-color: #f8fafc; border-top: 1px solid #e2e8f0; border-right: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
                                                        <div class="card-body p-4">
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-2 border-bottom">
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                                                        <i class="bi bi-eye-fill fs-5"></i>
                                                                    </div>
                                                                    <h5 class="fw-bold text-primary mb-0" style="font-size: 1.25rem; letter-spacing: 0.5px;">VISI PARTAI</h5>
                                                                </div>
                                                                <span class="badge bg-primary text-white px-3 py-2 fw-semibold" style="font-size: 0.85rem;">
                                                                    <i class="bi bi-star-fill me-1"></i> Cita-Cita Politik Resmi
                                                                </span>
                                                            </div>
                                                            @include('parpol.partials.formatted-text', ['text' => $p->visi])
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            @if ($p->misi)
                                                <div class="col-12">
                                                    <div class="card border-0 shadow-sm rounded-4" style="border-left: 6px solid #198754 !important; background-color: #f8fafc; border-top: 1px solid #e2e8f0; border-right: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
                                                        <div class="card-body p-4">
                                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-2 border-bottom">
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                                                        <i class="bi bi-list-check fs-5"></i>
                                                                    </div>
                                                                    <h5 class="fw-bold text-success mb-0" style="font-size: 1.25rem; letter-spacing: 0.5px;">MISI PARTAI</h5>
                                                                </div>
                                                                <span class="badge bg-success text-white px-3 py-2 fw-semibold" style="font-size: 0.85rem;">
                                                                    <i class="bi bi-check2-circle me-1"></i> Agenda &amp; Aksi Strategis
                                                                </span>
                                                            </div>
                                                            @include('parpol.partials.formatted-text', ['text' => $p->misi])
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div><!-- End Tab 2: Visi & Misi -->
                                @endif

                                @if ($hasDikpol)
                                    <!-- Tab 3: Realisasi Pendidikan Politik -->
                                    <div class="tab-pane fade" id="dikpol-content{{ $p->id }}" role="tabpanel" aria-labelledby="dikpol-tab{{ $p->id }}">
                                        <!-- Banner Header Laporan (Responsif Mobile) -->
                                        <div class="p-3 p-sm-4 mb-4 rounded-3 text-white d-flex flex-column flex-sm-row align-items-center align-items-sm-center justify-content-between gap-3 shadow-sm overflow-hidden text-center text-sm-start" style="background: linear-gradient(135deg, #1e3a8a, #0f172a);">
                                            <div class="flex-grow-1 min-w-0 w-100 text-center text-sm-start">
                                                <span class="badge bg-warning text-dark fw-bold text-uppercase px-2.5 py-1 mb-2 text-wrap lh-base d-inline-block" style="font-size: 0.72rem; white-space: normal; word-break: break-word;">
                                                    <i class="bi bi-file-earmark-bar-graph-fill me-1 d-none d-md-inline-block"></i> Bantuan Keuangan Parpol (Banpol) T.A. 2026
                                                </span>
                                                <h5 class="fw-bold mb-1 fs-5 fs-sm-4 text-wrap text-break lh-sm text-white text-center text-sm-start">Realisasi Pendidikan Politik DPD {{ $p->akronim }}</h5>
                                                <div class="small opacity-75 text-wrap text-break text-center text-sm-start">Periode Pelaksanaan: <strong>Januari s.d. Agustus T.A. 2026</strong> &bull; Kabupaten Tanah Laut</div>
                                            </div>
                                            <div class="w-100 w-sm-auto text-center text-sm-end flex-shrink-0 mt-1 mt-sm-0">
                                                <span class="badge bg-success bg-opacity-25 border border-success text-white px-3 py-2 small fw-semibold text-wrap lh-base d-inline-block" style="white-space: normal;">
                                                    <i class="bi bi-check2-circle me-1"></i> 100% Selesai Dilaporkan
                                                </span>
                                            </div>
                                        </div>

                                        <!-- 3 Stat Cards Ringkasan (Grid 2 Kolom Kompak di HP) -->
                                        <div class="row g-2 g-md-3 mb-4">
                                            <div class="col-6 col-md-4">
                                                <div class="p-2 p-sm-3 bg-light rounded-3 border text-center h-100">
                                                    <span class="text-muted small text-uppercase fw-bold d-block mb-1" style="font-size: 0.72rem;">Realisasi Biaya</span>
                                                    <h5 class="fw-bold text-success mb-0 fs-6 fs-md-5">Rp {{ number_format($p->pendidikanPolitik->sum('jumlah_biaya'), 0, ',', '.') }}</h5>
                                                    <span class="small text-muted" style="font-size: 0.7rem;">Pos Dikpol</span>
                                                </div>
                                            </div>
                                            <div class="col-6 col-md-4">
                                                <div class="p-2 p-sm-3 bg-light rounded-3 border text-center h-100">
                                                    <span class="text-muted small text-uppercase fw-bold d-block mb-1" style="font-size: 0.72rem;">Total Peserta</span>
                                                    <h5 class="fw-bold text-primary mb-0 fs-6 fs-md-5">{{ $p->pendidikanPolitik->sum('peserta_jumlah') }} Orang</h5>
                                                    <span class="small text-muted" style="font-size: 0.7rem;">Kader Partai</span>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="p-2 p-sm-3 bg-light rounded-3 border text-center h-100">
                                                    <span class="text-muted small text-uppercase fw-bold d-block mb-1" style="font-size: 0.72rem;">Jumlah Agenda</span>
                                                    <h5 class="fw-bold text-dark mb-0 fs-6 fs-md-5">{{ $p->pendidikanPolitik->count() }} Kegiatan</h5>
                                                    <span class="small text-muted" style="font-size: 0.7rem;">Terlaksana 100%</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Petunjuk Geser Layar Sentuh di Ponsel -->
                                        <div class="swipe-hint d-md-none">
                                            <i class="bi bi-arrow-left-right text-primary fs-6"></i>
                                            <span>Geser tabel untuk melihat rincian & bukti dokumentasi</span>
                                        </div>

                                        <!-- Tabel Rekapitulasi Realisasi -->
                                        <div class="table-responsive rounded-3 border shadow-sm mb-4">
                                            <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th class="text-center" style="width: 45px;">NO</th>
                                                        <th style="min-width: 240px;">NAMA PENDIDIKAN POLITIK</th>
                                                        <th style="min-width: 220px;">TANGGAL</th>
                                                        <th class="text-center" style="min-width: 115px;">PESERTA</th>
                                                        <th class="text-end text-nowrap" style="min-width: 155px; white-space: nowrap;">JUMLAH BIAYA</th>
                                                        <th class="text-center" style="min-width: 145px;">DOKUMENTASI</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($p->pendidikanPolitik as $idx => $keg)
                                                        <tr>
                                                            <td class="text-center fw-bold text-secondary">{{ $idx + 1 }}</td>
                                                            <td style="min-width: 240px;">
                                                                <strong class="text-dark d-block text-capitalize" style="line-height: 1.4;">{{ $keg->nama_kegiatan }}</strong>
                                                                @if ($keg->keterangan)
                                                                    <span class="small text-muted d-block mt-1" style="line-height: 1.45;">{{ $keg->keterangan }}</span>
                                                                @endif
                                                            </td>
                                                            <td style="min-width: 220px;">
                                                                <div class="text-nowrap whitespace-nowrap d-inline-flex inline-flex align-items-center gap-1.5" style="white-space: nowrap; gap: 0.375rem;">
                                                                    <i class="bi bi-calendar3 text-primary flex-shrink-0"></i>
                                                                    <span>{{ $keg->tanggal_pelaksanaan }}</span>
                                                                </div>
                                                                @if ($keg->tempat_pelaksanaan)
                                                                    <div class="small text-muted mt-1 d-flex align-items-start gap-1.5" style="gap: 6px; line-height: 1.4;">
                                                                        <i class="bi bi-geo-alt-fill text-danger flex-shrink-0" style="margin-top: 2px;"></i>
                                                                        <span>{{ $keg->tempat_pelaksanaan }}</span>
                                                                    </div>
                                                                @endif
                                                            </td>
                                                            <td class="text-center" style="min-width: 115px;">
                                                                <span class="badge bg-primary rounded-pill px-2 py-1 text-nowrap">{{ $keg->peserta_jumlah }} Orang</span>
                                                                <div class="small text-muted mt-1 text-nowrap"><i class="bi bi-check-circle-fill text-success"></i> Kader</div>
                                                            </td>
                                                            <td class="text-end fw-bold text-dark text-nowrap" style="min-width: 155px; white-space: nowrap;">
                                                                Rp {{ number_format($keg->jumlah_biaya, 0, ',', '.') }}
                                                            </td>
                                                            <td class="text-center" style="min-width: 145px;">
                                                                @if ($keg->dokumentasi)
                                                                    <button type="button" class="btn btn-sm p-1 rounded-2 photo-preview-btn" onclick="openDikpolPhotoModal('modalFotoDikpol{{ $keg->id }}', 'modalParpol{{ $p->id }}')" title="Klik untuk memperbesar foto dokumentasi">
                                                                        <img src="{{ asset($keg->dokumentasi) }}" alt="Dokumentasi {{ $keg->nama_kegiatan }}" class="rounded shadow-sm" style="width: 112px; height: 54px; object-fit: cover; display: block;">
                                                                        <span class="d-block mt-1 text-primary fw-semibold" style="font-size: 0.72rem;"><i class="bi bi-zoom-in"></i> Klik perbesar</span>
                                                                    </button>
                                                                @else
                                                                    <span class="text-muted small">-</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot class="table-light fw-bold">
                                                    <tr>
                                                        <td colspan="3" class="text-end text-uppercase text-nowrap">Total Rekapitulasi:</td>
                                                        <td class="text-center text-primary fs-6 text-nowrap" style="white-space: nowrap;">{{ $p->pendidikanPolitik->sum('peserta_jumlah') }} Kader</td>
                                                        <td class="text-end text-success fs-6 text-nowrap" style="white-space: nowrap;">Rp {{ number_format($p->pendidikanPolitik->sum('jumlah_biaya'), 0, ',', '.') }}</td>
                                                        <td class="text-center text-muted small text-nowrap" style="white-space: nowrap;">{{ $p->pendidikanPolitik->count() }} Berkas Foto Fisik</td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>

                                        <!-- Catatan Sumber Dokumen Fisik -->
                                        <div class="p-3 bg-light rounded-3 border small text-secondary d-flex align-items-center justify-content-between flex-wrap gap-2">
                                            <div>
                                                <i class="bi bi-info-circle-fill text-primary me-1"></i>
                                                Sumber Data: <strong>Lembar Asli Realisasi Pendidikan Politik DPD {{ $p->akronim }} Kabupaten Tanah Laut Periode Januari s.d. Agustus T.A. 2026</strong>.
                                            </div>
                                            <div>
                                                <span class="badge bg-secondary">Format Pertanggungjawaban Banpol 2026</span>
                                            </div>
                                        </div>
                                    </div><!-- End Tab 3: Dikpol -->
                                @endif
                            </div><!-- End Tab Content -->
                        @endif
                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

@endsection

@push('scripts')
<script>
    // Toggle Mode Tabel & Mode Kartu pada Section Data Partai Politik
    function switchParpolView(mode, save = true) {
        const paneTabel = document.getElementById('paneModeTabel');
        const paneKartu = document.getElementById('paneModeKartu');
        const btnTabel = document.getElementById('btnModeTabel');
        const btnKartu = document.getElementById('btnModeKartu');
        if (!paneTabel || !paneKartu || !btnTabel || !btnKartu) return;

        const isCard = mode === 'card';
        paneTabel.classList.toggle('d-none', isCard);
        paneKartu.classList.toggle('d-none', !isCard);

        btnTabel.classList.toggle('active', !isCard);
        btnTabel.setAttribute('aria-selected', !isCard ? 'true' : 'false');

        btnKartu.classList.toggle('active', isCard);
        btnKartu.setAttribute('aria-selected', isCard ? 'true' : 'false');

        const targetHash = isCard ? '#galeri-partai' : '#tabel-data';
        document.querySelectorAll('.parpol-page-link, .parpol-perpage-link').forEach(function (link) {
            const baseHref = link.getAttribute('href').split('#')[0];
            link.setAttribute('href', baseHref + targetHash);
        });

        if (save) {
            try {
                sessionStorage.setItem('parpolViewMode', isCard ? 'card' : 'table');
            } catch (e) {}
        }
    }

    // Live Search Filter (sinkron untuk Mode Tabel & Mode Kartu)
    function filterParpolTable() {
        const inputEl = document.getElementById('liveSearchInput');
        if (!inputEl) return;
        const input = inputEl.value.toLowerCase().trim();

        const rows = document.querySelectorAll('.parpol-row');
        const cards = document.querySelectorAll('.parpol-card-item');
        let visibleCount = 0;

        rows.forEach(function (row) {
            const searchContent = row.getAttribute('data-search') || '';
            const match = searchContent.includes(input);
            row.style.display = match ? '' : 'none';
            if (match) visibleCount++;
        });

        cards.forEach(function (card) {
            const searchContent = card.getAttribute('data-search') || '';
            card.style.display = searchContent.includes(input) ? '' : 'none';
        });

        const emptyEl = document.getElementById('parpolEmptyState');
        if (emptyEl) {
            emptyEl.classList.toggle('d-none', visibleCount > 0 || input === '');
        }
    }

    function resetLocalParpolSearch() {
        const inputEl = document.getElementById('liveSearchInput');
        if (inputEl) {
            inputEl.value = '';
            filterParpolTable();
            inputEl.focus();
        }
    }

    // Modal Pembesar Foto Dokumentasi Dikpol (tanpa membuka tab baru, mendukung tombol Kembali)
    let activeReturnModalId = null;

    function openDikpolPhotoModal(photoModalId, returnModalId = null) {
        const photoEl = document.getElementById(photoModalId);
        if (!photoEl) return;

        activeReturnModalId = returnModalId;

        if (returnModalId) {
            const parentEl = document.getElementById(returnModalId);
            const parentInstance = parentEl ? bootstrap.Modal.getInstance(parentEl) : null;
            if (parentInstance) {
                parentEl.addEventListener('hidden.bs.modal', function () {
                    bootstrap.Modal.getOrCreateInstance(photoEl).show();
                }, { once: true });
                parentInstance.hide();
                return;
            }
        }

        bootstrap.Modal.getOrCreateInstance(photoEl).show();
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Pulihkan mode tampilan dari hash URL (#galeri-partai / #tabel-data) atau sessionStorage
        const hash = window.location.hash;
        if (hash === '#galeri-partai') {
            switchParpolView('card', true);
        } else if (hash === '#tabel-data') {
            switchParpolView('table', true);
        } else {
            try {
                const saved = sessionStorage.getItem('parpolViewMode');
                if (saved === 'card') {
                    switchParpolView('card', false);
                }
            } catch (e) {}
        }

        // Sinkronkan klik tautan dropdown navbar ke #galeri-partai / #tabel-data saat berada di halaman ini
        window.addEventListener('hashchange', function () {
            if (window.location.hash === '#galeri-partai') {
                switchParpolView('card', true);
            } else if (window.location.hash === '#tabel-data') {
                switchParpolView('table', true);
            }
        });

        @if ($errors->hasAny(['nama_partai', 'nama_pemohon', 'jabatan', 'no_hp', 'rincian_perubahan']))
            const laporModalEl = document.getElementById('modalLaporPerubahan');
            if (laporModalEl) {
                bootstrap.Modal.getOrCreateInstance(laporModalEl).show();
            }
        @endif

        window.filterDikpolByParty = function (selectEl, listSelector, emptyId, emptyNameId) {
            const val = selectEl.value;
            const cards = document.querySelectorAll(listSelector + ' .dikpol-party-card');
            let visibleCount = 0;

            cards.forEach(function (card) {
                const match = val === 'all' || card.getAttribute('data-parpol-id') === val;
                card.classList.toggle('d-none', !match);
                if (match) {
                    visibleCount++;
                    if (val !== 'all') {
                        const collapseEl = card.querySelector('.collapse');
                        if (collapseEl && typeof bootstrap !== 'undefined') {
                            bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false }).show();
                        }
                    }
                }
            });

            const emptyEl = document.getElementById(emptyId);
            const nameEl = document.getElementById(emptyNameId);
            if (emptyEl) {
                emptyEl.classList.toggle('d-none', visibleCount > 0);
            }
            if (nameEl && selectEl.selectedOptions && selectEl.selectedOptions[0]) {
                nameEl.textContent = selectEl.selectedOptions[0].getAttribute('data-party-name') || 'Partai terpilih';
            }
        };

        document.querySelectorAll('.modal-foto-dikpol').forEach(function (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', function () {
                if (activeReturnModalId) {
                    const targetId = activeReturnModalId;
                    activeReturnModalId = null;
                    const returnEl = document.getElementById(targetId);
                    if (returnEl) {
                        bootstrap.Modal.getOrCreateInstance(returnEl).show();
                    }
                }
            });
        });
    });
</script>
@endpush
