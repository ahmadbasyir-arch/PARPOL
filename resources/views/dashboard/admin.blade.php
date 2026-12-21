@extends('layouts.app')

@section('title', 'Dashboard Administrator Bakesbangpol - SIPARPOL')

@push('styles')
<style>
    /* ========================================================
       Optimasi Khusus Tampilan PC (Desktop >= 992px)
       Memperlebar kontainer memanfaatkan ruang kosong kanan-kiri dan
       menghapus scrollbar horizontal di seluruh tabel dashboard admin.
       (Tampilan mobile < 992px tidak terpengaruh)
       ======================================================== */
    .table-admin thead th {
        background-color: #0f172a !important;
        color: #ffffff !important;
        font-size: 0.76rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 13px 10px !important;
        border-bottom: 3px solid #2563eb !important;
        vertical-align: middle !important;
    }
    .admin-logo-box {
        width: 58px !important;
        min-width: 58px !important;
        max-width: 58px !important;
        height: 58px !important;
        min-height: 58px !important;
        max-height: 58px !important;
        flex-shrink: 0 !important;
        aspect-ratio: 1 / 1 !important;
        border-radius: 12px;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 4px !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        box-sizing: border-box;
    }
    .admin-logo-box img {
        width: 100% !important;
        height: 100% !important;
        max-width: 100% !important;
        max-height: 100% !important;
        object-fit: contain !important;
    }

    @media (min-width: 992px) {
        .container-parpol-wide {
            max-width: min(97vw, 1560px) !important;
            width: 100% !important;
        }
        #tab-parpol .table-responsive,
        #tab-dikpol .table-responsive,
        #tab-permohonan .table-responsive {
            overflow-x: visible !important;
        }
        #tab-parpol .table,
        #tab-dikpol .table,
        #tab-permohonan .table {
            table-layout: auto !important;
            width: 100% !important;
        }
        #tab-parpol .table th,
        #tab-dikpol .table th {
            min-width: 0 !important;
            overflow-wrap: normal !important;
            word-break: normal !important;
        }
        #tab-parpol .table td,
        #tab-dikpol .table td {
            min-width: 0 !important;
            padding: 10px 7px !important;
            overflow-wrap: anywhere;
            word-break: break-word;
        }
        #tab-parpol .table thead th,
        #tab-dikpol .table thead th,
        #tab-permohonan .table thead th {
            padding: 13px 8px !important;
            overflow-wrap: normal !important;
            word-break: normal !important;
        }
        #tab-dikpol .table thead th {
            white-space: nowrap !important;
        }
        #tab-parpol .table th:first-child,
        #tab-parpol .table td:first-child {
            width: 40px !important;
        }
        #tab-parpol .table th:nth-child(6),
        #tab-parpol .table td:nth-child(6) {
            width: 142px !important;
            white-space: nowrap !important;
        }
        #tab-parpol .table th:last-child,
        #tab-parpol .table td:last-child {
            width: 102px !important;
            white-space: nowrap !important;
        }
        #tab-dikpol .table th:first-child,
        #tab-dikpol .table td:first-child {
            width: 42px !important;
        }
        #tab-dikpol .table th:nth-child(5),
        #tab-dikpol .table td:nth-child(5) {
            white-space: nowrap !important;
        }
        #tab-dikpol .table th:last-child,
        #tab-dikpol .table td:last-child {
            width: 142px !important;
            white-space: nowrap !important;
        }
        #tab-permohonan .table td,
        #tab-permohonan .table th {
            padding: 12px 10px !important;
        }
        #tab-permohonan .col-no { width: 38px !important; min-width: 38px !important; }
        #tab-permohonan .col-waktu { width: 120px !important; min-width: 120px !important; }
        #tab-permohonan .col-kategori { width: 168px !important; min-width: 168px !important; white-space: nowrap !important; }
        #tab-permohonan .col-pengirim { width: 215px !important; min-width: 195px !important; }
        #tab-permohonan .col-rincian { width: auto !important; min-width: 210px !important; }
        #tab-permohonan .col-status { width: 115px !important; min-width: 115px !important; }
        #tab-permohonan .col-aksi { width: 110px !important; min-width: 110px !important; }
    }

    @media (max-width: 991.98px) {
        #tab-permohonan .col-no { min-width: 40px; }
        #tab-permohonan .col-waktu { min-width: 125px; }
        #tab-permohonan .col-kategori { min-width: 165px; white-space: nowrap !important; }
        #tab-permohonan .col-pengirim { min-width: 155px; }
        #tab-permohonan .col-rincian { min-width: 220px; }
        #tab-permohonan .col-status { min-width: 110px; }
        #tab-permohonan .col-aksi { min-width: 110px; }
    }
</style>
@endpush

@section('content')
<div class="py-3 py-md-4 bg-light" style="min-height: 85vh;">
    <div class="container container-parpol-wide py-1 py-md-2">

        <!-- Welcome Banner -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
            <div class="card-body p-3 p-sm-4 p-md-4 p-lg-5 text-white">
                <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3 flex-grow-1 min-w-0">
                        <div class="bg-white rounded-3 p-2 shadow-sm d-flex align-items-center justify-content-center flex-shrink-0" style="width: 58px; height: 58px;">
                            <img src="{{ asset('images/tanahlaut.png') }}" alt="Lambang Kabupaten Tanah Laut" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <span class="badge bg-warning text-dark text-uppercase px-2.5 py-1 mb-1 fw-bold text-wrap text-start lh-base" style="font-size: 0.72rem; letter-spacing: 0.4px;">Hak Akses: Superadmin Bakesbangpol</span>
                            <h3 class="fw-bold mb-1 fs-5 fs-sm-4 fs-md-3 text-break">{{ $user->name }}</h3>
                            <p class="text-white-50 mb-0 small text-break d-none d-sm-block">
                                Panel Verifikasi Legalitas SK3P3, Kepengurusan Parpol &amp; Realisasi Bantuan Keuangan Kabupaten Tanah Laut
                            </p>
                        </div>
                    </div>
                    <div class="d-block d-sm-none w-100">
                        <p class="text-white-50 mb-0 small text-break" style="font-size: 0.82rem;">
                            Panel Verifikasi Legalitas SK3P3, Kepengurusan Parpol &amp; Realisasi Bantuan Keuangan Kabupaten Tanah Laut
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-1 mt-lg-0 w-100 w-lg-auto justify-content-start justify-content-lg-end flex-wrap flex-sm-nowrap flex-shrink-0">
                        <a href="{{ route('parpol.cetak') }}" target="_blank" class="btn btn-warning btn-sm rounded-pill px-3 py-2 text-dark fw-bold shadow-sm flex-fill flex-lg-grow-0 text-center">
                            <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen A4
                        </a>
                        <a href="{{ route('parpol.home') }}" class="btn btn-outline-light btn-sm rounded-pill px-3 py-2 flex-fill flex-lg-grow-0 text-center fw-semibold">
                            <i class="bi bi-eye me-1"></i> Portal Publik
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline flex-fill flex-lg-grow-0 m-0">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 py-2 w-100 text-center fw-semibold">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @if (session('login_success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>{{ session('login_success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div class="fw-semibold">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 mb-3" role="alert">
                <div class="d-flex align-items-center gap-2 mb-1 fw-bold">
                    <i class="bi bi-exclamation-triangle-fill"></i> Terdapat kesalahan pada input form:
                </div>
                <ul class="mb-0 ps-3 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- 4 Kartu Statistik Ringkas -->
        <div class="row g-2 g-md-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 p-2 p-sm-3 h-100 bg-white">
                    <div class="d-flex flex-column flex-sm-row align-items-center text-center text-sm-start gap-2 gap-sm-3">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 p-sm-3 fs-5 fs-sm-4 flex-shrink-0">
                            <i class="bi bi-bank2"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block" style="font-size: 0.72rem;">Parpol Terdaftar</span>
                            <h5 class="fw-bold mb-0 text-dark fs-6 fs-md-5">{{ $totalParpol }} Partai</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 p-2 p-sm-3 h-100 bg-white">
                    <div class="d-flex flex-column flex-sm-row align-items-center text-center text-sm-start gap-2 gap-sm-3">
                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 p-sm-3 fs-5 fs-sm-4 flex-shrink-0">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block" style="font-size: 0.72rem;">Dana Banpol Terserap</span>
                            <h5 class="fw-bold mb-0 text-success fs-6 fs-md-5 text-nowrap" style="white-space: nowrap;">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 p-2 p-sm-3 h-100 bg-white">
                    <div class="d-flex flex-column flex-sm-row align-items-center text-center text-sm-start gap-2 gap-sm-3">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2 p-sm-3 fs-5 fs-sm-4 flex-shrink-0">
                            <i class="bi bi-patch-check-fill"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block" style="font-size: 0.72rem;">Legalitas SK3P3</span>
                            <h5 class="fw-bold mb-0 text-dark fs-6 fs-md-5">{{ $totalSk3p3Ada ?? 16 }} / {{ $totalParpol }} Sah</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 p-2 p-sm-3 h-100 bg-white">
                    <div class="d-flex flex-column flex-sm-row align-items-center text-center text-sm-start gap-2 gap-sm-3">
                        <div class="bg-info bg-opacity-10 text-info rounded-3 p-2 p-sm-3 fs-5 fs-sm-4 flex-shrink-0">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block" style="font-size: 0.72rem;">Realisasi Dikpol</span>
                            <h5 class="fw-bold mb-0 text-dark fs-6 fs-md-5">{{ $dikpols->count() }} Kegiatan</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- TAB NAVIGASI UTAMA DASHBOARD ADMINISTRATOR BAKESBANGPOL  -->
        <!-- ======================================================== -->
        <ul class="nav nav-pills nav-fill p-1.5 bg-white rounded-4 shadow-sm mb-4 border d-flex flex-column flex-md-row gap-1" id="adminDashboardTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold py-2.5 px-3 rounded-3 d-flex align-items-center justify-content-center gap-2" id="tab-parpol-nav" data-bs-toggle="pill" data-bs-target="#tab-parpol" type="button" role="tab" aria-controls="tab-parpol" aria-selected="true">
                    <i class="bi bi-bank2 text-primary fs-5"></i>
                    <span>Legalitas &amp; Pengurus {{ $totalParpol }} Parpol</span>
                    <span class="badge bg-primary text-white ms-1">{{ $totalParpol }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold py-2.5 px-3 rounded-3 d-flex align-items-center justify-content-center gap-2" id="tab-dikpol-nav" data-bs-toggle="pill" data-bs-target="#tab-dikpol" type="button" role="tab" aria-controls="tab-dikpol" aria-selected="false">
                    <i class="bi bi-clipboard2-check-fill text-success fs-5"></i>
                    <span>Realisasi Dikpol &amp; Banpol</span>
                    <span class="badge bg-success text-white ms-1">{{ $dikpols->count() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold py-2.5 px-3 rounded-3 d-flex align-items-center justify-content-center gap-2" id="tab-permohonan-nav" data-bs-toggle="pill" data-bs-target="#tab-permohonan" type="button" role="tab" aria-controls="tab-permohonan" aria-selected="false">
                    <i class="bi bi-inbox-fill text-warning fs-5"></i>
                    <span>Permohonan LO &amp; Aspirasi</span>
                    @php
                        $pendingCount = isset($permohonans) ? $permohonans->where('status', 'diproses')->count() : 0;
                    @endphp
                    @if($pendingCount > 0)
                        <span class="badge bg-danger text-white ms-1">{{ $pendingCount }} Baru</span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary border ms-1">{{ isset($permohonans) ? $permohonans->count() : 0 }}</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold py-2.5 px-3 rounded-3 d-flex align-items-center justify-content-center gap-2" id="tab-admin-users-nav" data-bs-toggle="pill" data-bs-target="#tab-admin-users" type="button" role="tab" aria-controls="tab-admin-users" aria-selected="false">
                    <i class="bi bi-person-vcard-fill text-info fs-5"></i>
                    <span>Akun Admin (NIP)</span>
                    <span class="badge bg-dark text-white ms-1">{{ isset($adminUsers) ? $adminUsers->count() : 0 }}</span>
                </button>
            </li>
        </ul>

        <!-- ISI KONTEN TAB DASHBOARD -->
        <div class="tab-content" id="adminDashboardTabsContent">

            <!-- ======================================================== -->
            <!-- TAB 1: KELOLA LEGALITAS & KEPENGURUSAN 20 PARTAI POLITIK -->
            <!-- ======================================================== -->
            <div class="tab-pane fade show active" id="tab-parpol" role="tabpanel" aria-labelledby="tab-parpol-nav">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white p-3 d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3 border-bottom">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <i class="bi bi-shield-check text-primary fs-4 flex-shrink-0"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Direktori Legalitas SK &amp; Pengurus {{ $totalParpol }} Partai Politik</h6>
                                <small class="text-muted">Kelola nama resmi Ketua, Sekretaris, Bendahara, No. SK DPP, SK3P3, dan kontak LO</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap w-100 w-lg-auto justify-content-start justify-content-lg-end flex-shrink-0">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 small text-nowrap">
                                <i class="bi bi-patch-check-fill me-1"></i> {{ $totalSk3p3Ada ?? 16 }} Terverifikasi SK3P3
                            </span>
                            <button type="button" class="btn btn-success text-white btn-sm rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1 shadow-sm text-nowrap flex-shrink-0 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahParpolAdmin">
                                <i class="bi bi-plus-circle-fill"></i> Tambah Partai Politik
                            </button>
                            <a href="{{ route('parpol.cetak') }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1 shadow-sm text-nowrap flex-shrink-0">
                                <i class="bi bi-printer"></i> Cetak Rekapitulasi
                            </a>
                        </div>
                    </div>

                    <!-- Petunjuk Geser Layar di Ponsel -->
                    <div class="swipe-hint d-md-none mb-0 rounded-0 border-0 border-bottom">
                        <i class="bi bi-arrow-left-right text-primary fs-6"></i>
                        <span>Geser tabel ke samping untuk melihat Ketua, SK DPP, dan tombol Edit</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 46px;">No</th>
                                    <th style="min-width: 215px;">Partai Politik</th>
                                    <th style="min-width: 150px;">Ketua DPC / DPD</th>
                                    <th style="min-width: 175px;">Sekretaris &amp; Bendahara</th>
                                    <th style="min-width: 195px;">Legalitas SK DPP</th>
                                    <th class="text-center" style="min-width: 140px;">Status SK3P3</th>
                                    <th style="min-width: 155px;">Petugas LO Parpol</th>
                                    <th class="text-center" style="min-width: 102px;">Aksi Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($parpols as $p)
                                    <tr>
                                        <td class="text-center fw-bold text-secondary">
                                            {{ sprintf('%02d', $p->nomor_urut) }}
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2 gap-sm-3">
                                                <div class="admin-logo-box">
                                                    <img src="{{ asset($p->logo) }}?v=16" alt="{{ $p->akronim }}">
                                                </div>
                                                <div class="min-w-0">
                                                    <span class="fw-bold text-dark d-block text-nowrap" style="font-size: 0.94rem;">{{ $p->akronim }}</span>
                                                    <small class="text-muted d-block" style="font-size: 0.76rem; line-height: 1.25;">{{ $p->nama_partai }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $p->ketua ?? '-' }}</div>
                                            @if ($p->no_hp_ketua)
                                                <small class="text-muted"><i class="bi bi-telephone me-1 text-primary"></i>{{ $p->no_hp_ketua }}</small>
                                            @endif
                                        </td>
                                        <td class="small">
                                            <div><span class="text-muted">Sekretaris:</span> <strong>{{ $p->sekretaris ?? '-' }}</strong></div>
                                            <div><span class="text-muted">Bendahara:</span> <strong>{{ $p->bendahara ?? '-' }}</strong></div>
                                        </td>
                                        <td class="small" style="min-width: 245px;">
                                            <div class="fw-semibold text-dark text-break" style="line-height: 1.35;">{{ $p->no_sk ?? 'Belum terdata' }}</div>
                                            @if (!empty($p->tanggal_sk) && trim($p->tanggal_sk) !== '-')
                                                <div class="text-muted mt-1 d-flex align-items-center gap-1.5" style="font-size: 0.76rem;">
                                                    <i class="bi bi-calendar-check text-primary flex-shrink-0" style="font-size: 0.85rem; margin-right: 2px;"></i>
                                                    <span class="fw-medium text-dark">{{ $p->tanggal_sk }}</span>
                                                </div>
                                            @else
                                                <div class="text-muted mt-1 d-flex align-items-center gap-1.5" style="font-size: 0.74rem;">
                                                    <i class="bi bi-calendar-x text-secondary flex-shrink-0" style="font-size: 0.82rem; margin-right: 2px;"></i>
                                                    <span class="fst-italic text-secondary">Tanggal belum diatur</span>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-center text-nowrap" style="min-width: 145px;">
                                            @if ($p->sk3p3 == 'Ada')
                                                <span class="badge bg-success bg-opacity-25 border border-success text-success px-2.5 py-1 small rounded-pill text-nowrap d-inline-flex align-items-center gap-1.5" style="white-space: nowrap !important;">
                                                    <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                                                    <span>Terverifikasi SK3P3</span>
                                                </span>
                                            @else
                                                <span class="badge bg-warning bg-opacity-25 border border-warning text-dark px-2.5 py-1 small rounded-pill text-nowrap d-inline-flex align-items-center gap-1.5" style="white-space: nowrap !important;">
                                                    <i class="bi bi-hourglass-split flex-shrink-0"></i>
                                                    <span>Dalam Proses</span>
                                                </span>
                                            @endif
                                            @if ($p->sk3p3_dokumen || $p->sk3p3_ttd_foto)
                                                <div class="d-flex flex-wrap justify-content-center gap-1 mt-1.5">
                                                    @if ($p->sk3p3_dokumen)
                                                        <a href="{{ asset($p->sk3p3_dokumen) }}" target="_blank" rel="noopener noreferrer" class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle text-decoration-none" style="font-size: 0.7rem;" title="Lihat Scan SK3P3">
                                                            <i class="bi bi-file-earmark-check me-0.5"></i> SK3P3
                                                        </a>
                                                    @endif
                                                    @if ($p->sk3p3_ttd_foto)
                                                        <a href="{{ asset($p->sk3p3_ttd_foto) }}" target="_blank" rel="noopener noreferrer" class="badge bg-info bg-opacity-10 text-dark border border-info-subtle text-decoration-none" style="font-size: 0.7rem;" title="Lihat Tanda Tangan / Foto Surat">
                                                            <i class="bi bi-pen me-0.5"></i> TTD Surat
                                                        </a>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        <td class="small" style="min-width: 175px;">
                                            <div class="fw-semibold text-dark mb-1 d-flex align-items-center gap-2">
                                                <i class="bi bi-person-badge text-primary flex-shrink-0" style="font-size: 0.92rem;"></i>
                                                <span class="text-break">{{ $p->lo_nama ?? 'Belum ada LO' }}</span>
                                            </div>
                                            @if (!empty($p->lo_hp_list))
                                                <div class="d-flex flex-column gap-1" style="row-gap: 4px !important;">
                                                    @foreach ($p->lo_hp_list as $hp)
                                                        <a href="https://wa.me/{{ $hp['wa'] }}" target="_blank" class="text-decoration-none text-success d-inline-flex align-items-center gap-2 text-nowrap" style="font-size: 0.82rem; line-height: 1.35;" title="Hubungi via WhatsApp ({{ $hp['raw'] }})" aria-label="Hubungi WhatsApp {{ $hp['raw'] }}">
                                                            <i class="bi bi-whatsapp flex-shrink-0 text-success" style="font-size: 0.88rem;"></i>
                                                            <span class="fw-medium">{{ $hp['raw'] }}</span>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @elseif ($p->lo_hp)
                                                <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $p->lo_hp)) }}" target="_blank" class="text-decoration-none text-success d-inline-flex align-items-center gap-2 text-nowrap" style="font-size: 0.82rem; line-height: 1.35;" title="Hubungi via WhatsApp" aria-label="Hubungi WhatsApp">
                                                    <i class="bi bi-whatsapp flex-shrink-0 text-success" style="font-size: 0.88rem;"></i>
                                                    <span class="fw-medium">{{ $p->lo_hp }}</span>
                                                </a>
                                            @else
                                                <small class="text-muted fst-italic">Nomor belum diatur</small>
                                            @endif
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <div class="d-inline-flex align-items-center justify-content-center gap-2" style="column-gap: 8px !important;">
                                                <button type="button" class="btn btn-primary text-white btn-sm rounded-3 d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; border-radius: 8px !important; padding: 0; flex-shrink: 0;" data-bs-toggle="modal" data-bs-target="#modalEditParpolAdmin{{ $p->id }}" title="Edit Data Lengkap &amp; Logo Partai" aria-label="Edit Data Partai {{ $p->akronim }}">
                                                    <i class="bi bi-pencil-square flex-shrink-0" style="font-size: 0.95rem;"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger text-white btn-sm rounded-3 d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; border-radius: 8px !important; padding: 0; flex-shrink: 0;" data-bs-toggle="modal" data-bs-target="#modalHapusParpolAdmin{{ $p->id }}" title="Hapus Partai Politik" aria-label="Hapus Partai {{ $p->akronim }}">
                                                    <i class="bi bi-trash3 flex-shrink-0" style="font-size: 0.95rem;"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- TAB 2: MANAJEMEN REALISASI DIKPOL & BANTUAN KEUANGAN     -->
            <!-- ======================================================== -->
            <div class="tab-pane fade" id="tab-dikpol" role="tabpanel" aria-labelledby="tab-dikpol-nav">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white p-3 d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3 border-bottom">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <i class="bi bi-clipboard2-check-fill text-success fs-4 flex-shrink-0"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Daftar Laporan Pelaksanaan Bantuan Keuangan (Banpol)</h6>
                                <small class="text-muted">Kelola dan entri laporan kegiatan untuk seluruh {{ $totalParpol }} partai politik</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap flex-sm-nowrap w-100 w-lg-auto justify-content-between justify-content-lg-end flex-shrink-0">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 small text-nowrap">
                                Total {{ $dikpols->count() }} Laporan
                            </span>
                            <button type="button" class="btn btn-success btn-sm rounded-pill px-3 py-2 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 text-nowrap flex-shrink-0" style="column-gap: 8px !important;" data-bs-toggle="modal" data-bs-target="#modalTambahDikpolAdmin">
                                <i class="bi bi-plus-circle-fill" style="margin-right: 2px;"></i>
                                <span>Tambah Laporan Kegiatan</span>
                            </button>
                        </div>
                    </div>

                    <div class="p-3 bg-light border-bottom">
                        <div class="row g-2 align-items-center">
                            <div class="col-12 col-md-7">
                                <label for="filterAdminDikpolParpol" class="form-label fw-bold small text-dark mb-1">
                                    <i class="bi bi-funnel-fill text-primary me-1" aria-hidden="true"></i> Filter Partai Politik (Anggaran &amp; Rincian Khusus Per Partai)
                                </label>
                                <select id="filterAdminDikpolParpol" class="form-select form-select-sm" onchange="filterAdminDikpolByParty(this)" style="min-height: 42px;">
                                    <option value="all">-- Semua Partai yang Melaporkan ({{ $dikpolByParpol->count() }} Partai, Terpisah Per Partai) --</option>
                                    @foreach ($parpols as $pf)
                                        @php $pfCount = $dikpolByParpol->has($pf->id) ? $dikpolByParpol->get($pf->id)->count() : 0; @endphp
                                        <option value="{{ $pf->id }}" data-party-name="{{ $pf->akronim }} ({{ $pf->nama_partai }})">
                                            No. {{ sprintf('%02d', $pf->nomor_urut) }} - {{ $pf->akronim }} ({{ $pfCount }} Laporan)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-5 text-md-end">
                                <span class="small text-muted d-inline-block">Setiap partai menampilkan total anggaran &amp; peserta tersendiri.</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-3">
                        <div id="adminDikpolEmptyState" class="d-none bg-light border rounded-4 p-4 text-center mb-3">
                            <i class="bi bi-journal-x fs-2 text-secondary d-block mb-2" aria-hidden="true"></i>
                            <h6 class="fw-bold text-dark mb-1">Belum Ada Laporan Dikpol</h6>
                            <p class="text-muted small mb-0">Partai <strong id="adminDikpolEmptyName">-</strong> belum memiliki laporan Pendidikan Politik.</p>
                        </div>

                        <div id="adminDikpolList">
                            @forelse ($dikpolByParpol as $parpolId => $items)
                                @php
                                    $party = $items->first()->parpol;
                                    $partyBiaya = $items->sum('jumlah_biaya');
                                    $partyPeserta = $items->sum('peserta_jumlah');
                                @endphp
                                <div class="dikpol-party-card" data-parpol-id="{{ $party->id }}">
                                    <div class="dikpol-party-header">
                                        <div class="d-flex align-items-center gap-3 min-w-0">
                                            <div class="admin-logo-box">
                                                <img src="{{ asset($party->logo) }}?v=16" alt="{{ $party->akronim }}">
                                            </div>
                                            <div class="min-w-0">
                                                <div class="d-flex flex-wrap align-items-center gap-2 mb-0.5">
                                                    <span class="badge bg-dark rounded-pill px-2.5 py-1" style="font-size: 0.7rem;">No. {{ sprintf('%02d', $party->nomor_urut) }}</span>
                                                    <span class="fw-bold text-dark">{{ $party->akronim }}</span>
                                                </div>
                                                <small class="text-muted d-block text-truncate">{{ $party->nama_partai }}</small>
                                            </div>
                                        </div>

                                        <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-lg-end gap-2 gap-md-3">
                                            <div class="dikpol-party-stats">
                                                <span class="dikpol-stat-chip">
                                                    <i class="bi bi-journal-check text-primary" aria-hidden="true"></i>
                                                    <span>{{ $items->count() }} Laporan</span>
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

                                            <button type="button" class="btn btn-primary btn-toggle-rincian shadow-sm" data-bs-toggle="collapse" data-bs-target="#collapseAdminDikpol{{ $party->id }}" aria-expanded="false" aria-controls="collapseAdminDikpol{{ $party->id }}">
                                                <span class="label-show"><i class="bi bi-chevron-down me-1" aria-hidden="true"></i> Lihat Rincian</span>
                                                <span class="label-hide"><i class="bi bi-chevron-up me-1" aria-hidden="true"></i> Tutup Rincian</span>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="collapse border-top" id="collapseAdminDikpol{{ $party->id }}">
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
                                            <span>Geser tabel ke samping untuk melihat keterangan, biaya &amp; aksi</span>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-hover table-admin align-middle mb-0">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" style="width: 45px;">No</th>
                                                        <th>Nama Kegiatan &amp; Keterangan</th>
                                                        <th>Tempat &amp; Tanggal</th>
                                                        <th class="text-center">Anggota</th>
                                                        <th class="text-end text-nowrap">Biaya (Rp)</th>
                                                        <th class="text-center">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($items as $idx => $item)
                                                        <tr>
                                                            <td class="text-center fw-bold text-secondary">{{ $idx + 1 }}</td>
                                                            <td>
                                                                <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle" style="font-size: 0.7rem;">{{ $item->jenis_kegiatan ?: 'Pendidikan Politik' }}</span>
                                                                </div>
                                                                <div class="fw-semibold text-dark">{{ $item->nama_kegiatan }}</div>
                                                                @if ($item->pemimpin_rapat)
                                                                    <small class="text-primary d-block mt-0.5 fw-medium"><i class="bi bi-person-badge me-1" aria-hidden="true"></i>Pemimpin Rapat: <strong>{{ $item->pemimpin_rapat }}</strong></small>
                                                                @endif
                                                                @if ($item->keterangan)
                                                                    @php
                                                                        $ketRaw = trim($item->keterangan);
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
                                                                        <small class="text-muted d-block mt-0.5">{!! nl2br(e($ketRaw)) !!}</small>
                                                                    @endif
                                                                @endif
                                                            </td>
                                                            <td class="small">
                                                                <div class="text-dark fw-medium d-flex align-items-start gap-1"><i class="bi bi-geo-alt-fill text-danger flex-shrink-0" style="margin-top: 2px;" aria-hidden="true"></i><span>{{ $item->tempat_pelaksanaan ?? 'Kab. Tanah Laut' }}</span></div>
                                                                <div class="text-muted text-nowrap mt-0.5"><i class="bi bi-calendar3 text-primary me-1" aria-hidden="true"></i>{{ $item->tanggal_pelaksanaan }}</div>
                                                                @if ($item->waktu_rentang)
                                                                    <div class="text-muted text-nowrap mt-0.5"><i class="bi bi-clock text-secondary me-1" aria-hidden="true"></i>{{ $item->waktu_rentang }}</div>
                                                                @endif
                                                            </td>
                                                            <td class="text-center">
                                                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2 py-1 fw-bold text-nowrap">{{ number_format($item->peserta_jumlah, 0, ',', '.') }} Orang</span>
                                                            </td>
                                                            <td class="text-end fw-bold text-success text-nowrap">
                                                                Rp {{ number_format($item->jumlah_biaya, 0, ',', '.') }}
                                                            </td>
                                                            <td class="text-center text-nowrap">
                                                                <div class="d-inline-flex align-items-center justify-content-center gap-2" style="column-gap: 8px !important;">
                                                                    <button type="button" class="btn btn-info text-white btn-sm rounded-3 d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; min-height: 36px !important; border-radius: 8px !important; padding: 0; flex-shrink: 0; background-color: #0891b2; border-color: #0891b2;" data-bs-toggle="modal" data-bs-target="#modalDetailDikpolAdmin{{ $item->id }}" title="Lihat Detail LPJ" aria-label="Lihat Detail LPJ">
                                                                        <i class="bi bi-eye-fill" style="font-size: 0.95rem;"></i>
                                                                    </button>
                                                                    <button type="button" class="btn btn-primary btn-sm rounded-3 d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; min-height: 36px !important; border-radius: 8px !important; padding: 0; flex-shrink: 0;" data-bs-toggle="modal" data-bs-target="#modalEditDikpolAdmin{{ $item->id }}" title="Edit Laporan Kegiatan" aria-label="Edit Laporan Kegiatan">
                                                                        <i class="bi bi-pencil-square" style="font-size: 0.92rem;"></i>
                                                                    </button>
                                                                    <button type="button" class="btn btn-danger btn-sm rounded-3 d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; min-height: 36px !important; border-radius: 8px !important; padding: 0; flex-shrink: 0;" data-bs-toggle="modal" data-bs-target="#modalHapusDikpolAdmin{{ $item->id }}" title="Hapus Laporan Kegiatan" aria-label="Hapus Laporan Kegiatan">
                                                                        <i class="bi bi-trash-fill" style="font-size: 0.92rem;"></i>
                                                                    </button>
                                                                </div>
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
                                <div class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                    <p class="mb-2 fw-semibold">Belum ada berkas laporan masuk dari partai politik.</p>
                                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahDikpolAdmin">
                                        <i class="bi bi-plus-circle me-1"></i> Tambah Laporan Sekarang
                                    </button>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- TAB 3: KOTAK MASUK PERMOHONAN LO & ASPIRASI MASYARAKAT   -->
            <!-- ======================================================== -->
            <div class="tab-pane fade" id="tab-permohonan" role="tabpanel" aria-labelledby="tab-permohonan-nav">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white p-3 d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3 border-bottom">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <i class="bi bi-inbox-fill text-warning fs-4 flex-shrink-0"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Kotak Masuk Permohonan Pembaruan Data LO &amp; Aspirasi</h6>
                                <small class="text-muted">Daftar permohonan dari formulir 'Lapor Perubahan Data' oleh LO partai dan pesan aspirasi publik</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <span class="badge bg-warning-subtle text-dark border border-warning-subtle rounded-pill px-3 py-2 small text-nowrap">
                                Total {{ $permohonans->count() }} Permohonan
                            </span>
                        </div>
                    </div>

                    <!-- Petunjuk Geser Layar di Ponsel -->
                    <div class="swipe-hint d-md-none mb-0 rounded-0 border-0 border-bottom">
                        <i class="bi bi-arrow-left-right text-primary fs-6"></i>
                        <span>Geser tabel ke samping untuk melihat rincian permohonan &amp; aksi</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center col-no">No</th>
                                    <th class="col-waktu">Waktu Masuk</th>
                                    <th class="col-kategori">Kategori</th>
                                    <th class="col-pengirim">Nama Pengirim / Pemohon</th>
                                    <th class="col-rincian">Subjek &amp; Rincian Permohonan</th>
                                    <th class="text-center col-status">Status</th>
                                    <th class="text-center text-nowrap col-aksi">Aksi Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($permohonans as $idx => $asp)
                                    <tr>
                                        <td class="text-center fw-bold text-secondary col-no">{{ $idx + 1 }}</td>
                                        <td class="col-waktu">
                                            <div class="d-inline-flex align-items-center gap-2 text-nowrap" style="column-gap: 8px !important;">
                                                <i class="bi bi-clock flex-shrink-0 text-primary" style="font-size: 1.05rem;"></i>
                                                <div class="d-flex flex-column text-start" style="line-height: 1.25;">
                                                    <span class="fw-semibold text-dark" style="font-size: 0.81rem;">{{ $asp->created_at ? $asp->created_at->format('d/m/Y') : '-' }}</span>
                                                    <span class="text-muted" style="font-size: 0.72rem;">{{ $asp->created_at ? $asp->created_at->format('H:i') : '' }} WITA</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="col-kategori">
                                            @if (str_contains(strtolower($asp->kategori ?? ''), 'pengurus') || str_contains(strtolower($asp->kategori ?? ''), 'pembaruan'))
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 text-nowrap d-inline-flex align-items-center gap-2 shadow-sm" style="font-size: 0.76rem; font-weight: 500; white-space: nowrap !important; column-gap: 6px !important;">
                                                    <i class="bi bi-file-earmark-person-fill flex-shrink-0" style="margin-right: 6px; font-size: 0.82rem;"></i>
                                                    <span>Perubahan Pengurus</span>
                                                </span>
                                            @else
                                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-3 py-1 text-nowrap d-inline-flex align-items-center gap-2 shadow-sm" style="font-size: 0.76rem; font-weight: 500; white-space: nowrap !important; column-gap: 6px !important;">
                                                    <i class="bi bi-chat-left-text-fill flex-shrink-0" style="margin-right: 6px; font-size: 0.82rem;"></i>
                                                    <span>{{ $asp->kategori ?? 'Aspirasi' }}</span>
                                                </span>
                                            @endif
                                        </td>
                                        <td class="col-pengirim">
                                            <div class="fw-bold text-dark" style="line-height: 1.35; overflow-wrap: anywhere; word-break: break-word;">{{ $asp->nama }}</div>
                                            @if ($asp->email)
                                                <small class="text-muted d-block mt-1" style="font-size: 0.74rem; line-height: 1.3; overflow-wrap: anywhere; word-break: break-word;">{{ $asp->email }}</small>
                                            @endif
                                        </td>
                                        <td class="col-rincian">
                                            <div class="fw-semibold text-dark mb-1" style="font-size: 0.86rem; line-height: 1.35;">{{ $asp->subjek }}</div>
                                            <div class="small text-muted mb-0 text-break" style="font-size: 0.79rem; line-height: 1.5;">
                                                {!! nl2br(e($asp->pesan)) !!}
                                            </div>
                                        </td>
                                        <td class="text-center col-status">
                                            @if ($asp->status == 'selesai')
                                                <span class="badge bg-success bg-opacity-25 border border-success text-success px-2.5 py-1.5 rounded-pill small fw-semibold">
                                                    <i class="bi bi-check2-all me-1"></i> Selesai
                                                </span>
                                            @else
                                                <span class="badge bg-warning bg-opacity-25 border border-warning text-dark px-2.5 py-1.5 rounded-pill small fw-semibold">
                                                    <i class="bi bi-hourglass-split me-1"></i> Perlu Ditindak
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center text-nowrap col-aksi">
                                            <div class="d-inline-flex align-items-center justify-content-center gap-2" style="column-gap: 8px !important;">
                                                @if ($asp->status != 'selesai')
                                                    <form action="{{ route('admin.aspirasi.status', $asp->id) }}" method="POST" class="d-inline m-0">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="selesai">
                                                        <button type="submit" class="btn btn-success text-white btn-sm rounded-3 text-nowrap d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; border-radius: 8px !important; padding: 0; flex-shrink: 0;" title="Tandai Selesai" aria-label="Tandai Selesai">
                                                            <i class="bi bi-check-lg flex-shrink-0" style="font-size: 1.15rem;"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('admin.aspirasi.destroy', $asp->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Hapus arsip permohonan ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger text-white btn-sm rounded-3 text-nowrap d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; border-radius: 8px !important; padding: 0; flex-shrink: 0;" title="Hapus Arsip Permohonan" aria-label="Hapus Arsip Permohonan">
                                                        <i class="bi bi-trash3 flex-shrink-0" style="font-size: 0.95rem;"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                            <p class="mb-0 fw-semibold">Kotak masuk permohonan pembaruan data dan aspirasi saat ini masih kosong.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- TAB 4: KELOLA AKUN ADMIN POLDAGRI / BAKESBANGPOL (NIP)   -->
            <!-- ======================================================== -->
            <div class="tab-pane fade" id="tab-admin-users" role="tabpanel" aria-labelledby="tab-admin-users-nav">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white p-3 d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3 border-bottom">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <i class="bi bi-person-vcard-fill text-primary fs-4 flex-shrink-0"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Daftar Akun Admin Bakesbangpol / Poldagri</h6>
                                <small class="text-muted">Daftarkan akun untuk admin lain menggunakan Nomor Induk Pegawai (NIP) asli agar dapat login ke sistem.</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm d-inline-flex align-items-center gap-2 flex-shrink-0" data-bs-toggle="modal" data-bs-target="#modalTambahAdmin" style="min-height: 40px;">
                            <i class="bi bi-person-plus-fill"></i>
                            <span>Daftarkan Admin Baru (NIP)</span>
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 table-admin">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 50px;">NO</th>
                                    <th>NAMA PEGAWAI</th>
                                    <th>NIP ASLI</th>
                                    <th>JABATAN / BIDANG</th>
                                    <th>EMAIL AKUN</th>
                                    <th class="text-center" style="width: 110px;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse (($adminUsers ?? collect()) as $idx => $adm)
                                    <tr>
                                        <td class="text-center fw-bold text-secondary">{{ $idx + 1 }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $adm->name }}</div>
                                            @if ($adm->id === auth()->id())
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle" style="font-size: 0.7rem;">Sedang Login</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($adm->nip)
                                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2.5 py-1 fw-semibold font-monospace" style="font-size: 0.8rem;">{{ $adm->nip }}</span>
                                            @else
                                                <span class="text-muted small fst-italic">Belum diatur</span>
                                            @endif
                                        </td>
                                        <td class="small text-dark">{{ $adm->jabatan ?? 'Administrator Bakesbangpol' }}</td>
                                        <td class="small text-secondary">
                                            @if ($adm->email)
                                                {{ $adm->email }}
                                            @else
                                                <span class="text-muted fst-italic">Kosong (Login via NIP)</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex align-items-center justify-content-center gap-2">
                                                <button type="button" class="btn btn-primary btn-sm rounded-3 d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; min-height: 36px !important; padding: 0; flex-shrink: 0;" data-bs-toggle="modal" data-bs-target="#modalEditAdmin{{ $adm->id }}" title="Edit Akun Admin" aria-label="Edit Akun Admin {{ $adm->name }}">
                                                    <i class="bi bi-pencil-square" style="font-size: 0.92rem;" aria-hidden="true"></i>
                                                </button>
                                                @if ($adm->id !== auth()->id())
                                                    <form action="{{ route('admin.users.destroy', $adm->id) }}" method="POST" class="m-0" onsubmit="return confirm('Yakin ingin menghapus akun admin {{ addslashes($adm->name) }}?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm rounded-3 d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; min-height: 36px !important; padding: 0; flex-shrink: 0;" title="Hapus Akun Admin" aria-label="Hapus Akun Admin {{ $adm->name }}">
                                                            <i class="bi bi-trash-fill" style="font-size: 0.92rem;" aria-hidden="true"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Belum ada akun admin terdaftar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: TAMBAH LAPORAN KEGIATAN BARU (SUPERADMIN)         -->
<!-- ======================================================== -->
<div class="modal fade" id="modalTambahDikpolAdmin" tabindex="-1" aria-labelledby="modalTambahDikpolAdminLabel" aria-hidden="true" data-bs-focus="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white p-3 px-4">
                <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="modalTambahDikpolAdminLabel">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Laporan Kegiatan Baru (Superadmin)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('dikpol.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-primary py-2 px-3 small rounded-3 mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check fs-5"></i>
                        <span>Sebagai <strong>Superadmin Bakesbangpol</strong>, Anda dapat menginput laporan atas nama salah satu dari {{ $totalParpol }} partai politik yang terdaftar.</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Pilih Partai Politik Pengusung <span class="text-danger">*</span></label>
                            <select name="parpol_id" class="form-select rounded-3" required>
                                <option value="" disabled selected>-- Pilih Partai Politik ({{ $totalParpol }} Partai) --</option>
                                @foreach ($parpols as $p)
                                    <option value="{{ $p->id }}" {{ old('parpol_id') == $p->id ? 'selected' : '' }}>
                                        No. {{ sprintf('%02d', $p->nomor_urut) }} - {{ $p->nama_partai }} ({{ $p->akronim }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Nama Agenda Kegiatan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_kegiatan" class="form-control rounded-3" placeholder="Contoh: Rapat Koordinasi DPC / Pendidikan Politik Kader Tahun 2026" required value="{{ old('nama_kegiatan') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Jenis Kegiatan</label>
                            <select name="jenis_kegiatan" class="form-select rounded-3">
                                @foreach (['Rapat / Musyawarah', 'Pendidikan Politik', 'Sosialisasi / Seminar', 'Konsolidasi Kader', 'Kegiatan Lainnya'] as $jns)
                                    <option value="{{ $jns }}" {{ old('jenis_kegiatan', 'Pendidikan Politik') == $jns ? 'selected' : '' }}>{{ $jns }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Pemimpin / Ketua Rapat</label>
                            <input type="text" name="pemimpin_rapat" class="form-control rounded-3" placeholder="Nama pemimpin rapat / kegiatan" value="{{ old('pemimpin_rapat') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Tempat / Lokasi Pelaksanaan <span class="text-danger">*</span></label>
                            <input type="text" name="tempat_pelaksanaan" class="form-control rounded-3" placeholder="Contoh: Aula Hotel Sinar Pelaihari" required value="{{ old('tempat_pelaksanaan') }}">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-dark">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-primary" style="cursor: pointer;" onclick="openIndoDatePicker(this)" title="Buka Kalender Bahasa Indonesia">
                                    <i class="bi bi-calendar-event"></i>
                                </span>
                                <input type="text" 
                                       name="tanggal_pelaksanaan" 
                                       class="form-control datepicker-id bg-white" 
                                       placeholder="Pilih Tanggal Pelaksanaan" 
                                       required 
                                       value="{{ old('tanggal_pelaksanaan', date('Y-m-d')) }}">
                            </div>
                            <small class="text-muted" style="font-size: 0.75rem;">
                                <i class="bi bi-calendar-check me-1 text-primary"></i> Kalender Bahasa Indonesia
                            </small>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label fw-bold small text-dark">Waktu Mulai</label>
                            <input type="time" name="waktu_mulai" class="form-control rounded-3" value="{{ old('waktu_mulai') }}">
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label fw-bold small text-dark">Waktu Selesai</label>
                            <input type="time" name="waktu_selesai" class="form-control rounded-3" value="{{ old('waktu_selesai') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Jumlah Peserta (Orang) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-people-fill text-muted"></i></span>
                                <input type="number" name="peserta_jumlah" class="form-control" min="1" placeholder="Contoh: 80" required value="{{ old('peserta_jumlah') }}">
                                <span class="input-group-text bg-light small">Peserta</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Biaya Realisasi (Rp) <small class="text-muted fw-normal">(Opsional)</small></label>
                            @php $oldAdminBiaya = old('jumlah_biaya'); @endphp
                            <div class="rupiah-field-group">
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold text-success">Rp</span>
                                    <input type="text" inputmode="numeric" autocomplete="off" class="form-control rupiah-display-input" placeholder="Kosongkan jika tidak ada biaya" value="{{ ($oldAdminBiaya !== null && $oldAdminBiaya !== '') ? number_format((int) $oldAdminBiaya, 0, ',', '.') : '' }}">
                                </div>
                                <input type="hidden" name="jumlah_biaya" class="rupiah-raw-input" value="{{ $oldAdminBiaya }}">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-1.5" style="margin-top: 6px;">
                                    <small class="text-muted" style="font-size: 0.75rem;">Boleh dikosongkan jika kegiatan tanpa biaya</small>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2 py-1 fw-semibold rupiah-terbilang-badge" style="font-size: 0.75rem; display: none;"></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Foto Dokumentasi Kegiatan <small class="text-muted fw-normal">(Opsional, bisa pilih lebih dari 1 foto)</small></label>
                            <input type="file" name="dokumentasi_files[]" class="form-control rounded-3" accept="image/jpeg,image/png,image/jpg,image/webp" multiple>
                            <small class="text-muted" style="font-size: 0.75rem;">Format: JPG, PNG, WEBP (maks 5 MB/foto). Tahan Ctrl/Shift untuk memilih banyak foto sekaligus.</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Keterangan Tambahan / Ringkasan LPJ</label>
                            <textarea name="keterangan" rows="2" class="form-control rounded-3" placeholder="Contoh: Menghadirkan narasumber dari Bawaslu &amp; Akademisi dengan materi penguatan integritas pemilu...">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="bi bi-save2 me-1"></i> Simpan Laporan Kegiatan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: EDIT DATA PENGURUS & SK 20 PARPOL (SUPERADMIN)    -->
<!-- ======================================================== -->
@foreach ($parpols as $p)
    <div class="modal fade" id="modalEditParpolAdmin{{ $p->id }}" tabindex="-1" aria-labelledby="modalEditParpolAdminLabel{{ $p->id }}" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-dark text-white p-3 px-4">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #ffffff; border: 1px solid #cbd5e1; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 2px;">
                            <img src="{{ asset($p->logo) }}?v=16" alt="{{ $p->akronim }}" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0 text-white" id="modalEditParpolAdminLabel{{ $p->id }}">
                                Edit Legalitas &amp; Pengurus: {{ $p->akronim }}
                            </h5>
                            <small class="text-white-50">Nomor Urut {{ sprintf('%02d', $p->nomor_urut) }} &bull; {{ $p->nama_partai }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.parpol.update', $p->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="alert alert-info py-2 px-3 small rounded-3 mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check fs-5 text-primary"></i>
                            <span>Sebagai <strong>Admin Bakesbangpol</strong>, Anda berwenang mengelola identitas, logo, kepengurusan resmi (KSB), No. SK DPP, status verifikasi SK3P3, serta profil partai ini.</span>
                        </div>

                        <div class="row g-3">
                            <!-- Identitas & Logo Partai Politik -->
                            <div class="col-12">
                                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center" style="font-size: 0.92rem;">
                                    <i class="bi bi-flag-fill text-danger fs-5 flex-shrink-0" style="margin-right: 10px;"></i>
                                    <span>Identitas &amp; Logo Partai Politik</span>
                                </h6>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold small text-dark">Nomor Urut <span class="text-danger">*</span></label>
                                <input type="number" min="1" name="nomor_urut" class="form-control rounded-3" required value="{{ old('nomor_urut', $p->nomor_urut) }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-dark">Singkatan / Akronim <span class="text-danger">*</span></label>
                                <input type="text" name="akronim" class="form-control rounded-3" placeholder="Contoh: PKB" required value="{{ old('akronim', $p->akronim) }}">
                            </div>

                            <div class="col-md-5">
                                <label class="form-label fw-bold small text-dark">Warna Primer Identitas</label>
                                <div class="input-group">
                                    <input type="color" name="warna_primer" class="form-control form-control-color rounded-start-3" value="{{ old('warna_primer', $p->warna_primer ?? '#b91c1c') }}" title="Pilih warna identitas partai">
                                    <span class="input-group-text small text-muted bg-light rounded-end-3">{{ $p->warna_primer ?? '#b91c1c' }}</span>
                                </div>
                            </div>

                            <div class="col-md-7">
                                <label class="form-label fw-bold small text-dark">Nama Resmi Partai Politik <span class="text-danger">*</span></label>
                                <input type="text" name="nama_partai" class="form-control rounded-3" placeholder="Nama lengkap partai politik" required value="{{ old('nama_partai', $p->nama_partai) }}">
                            </div>

                            <div class="col-md-5">
                                <label class="form-label fw-bold small text-dark">Ganti Logo Partai <small class="text-muted fw-normal">(Opsional)</small></label>
                                <input type="file" name="logo" class="form-control rounded-3" accept="image/*,.svg">
                                <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">JPG, PNG, WEBP, SVG maks. 3 MB. Kosongkan jika tidak diganti.</small>
                            </div>

                            <!-- Susunan Pengurus Inti (KSB) -->
                            <div class="col-12 mt-3">
                                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center" style="font-size: 0.92rem;">
                                    <i class="bi bi-person-lines-fill text-primary fs-5 flex-shrink-0" style="margin-right: 10px;"></i>
                                    <span>Susunan Pengurus Inti (Ketua, Sekretaris, Bendahara)</span>
                                </h6>
                            </div>

                            <div class="col-md-7">
                                <label class="form-label fw-bold small text-dark">Nama Ketua DPC / DPD <span class="text-danger">*</span></label>
                                <input type="text" name="ketua" class="form-control rounded-3" placeholder="Nama Lengkap dan Gelar Ketua" required value="{{ old('ketua', $p->ketua) }}">
                            </div>

                            <div class="col-md-5">
                                <label class="form-label fw-bold small text-dark">No. HP / Kontak Ketua</label>
                                <input type="text" name="no_hp_ketua" class="form-control rounded-3" placeholder="Contoh: 081234567890" value="{{ old('no_hp_ketua', $p->no_hp_ketua) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Nama Sekretaris <span class="text-danger">*</span></label>
                                <input type="text" name="sekretaris" class="form-control rounded-3" placeholder="Nama Sekretaris" required value="{{ old('sekretaris', $p->sekretaris) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Nama Bendahara <span class="text-danger">*</span></label>
                                <input type="text" name="bendahara" class="form-control rounded-3" placeholder="Nama Bendahara" required value="{{ old('bendahara', $p->bendahara) }}">
                            </div>

                            <!-- Legalitas SK DPP & Status SK3P3 -->
                            <div class="col-12 mt-3">
                                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center" style="font-size: 0.92rem;">
                                    <i class="bi bi-file-earmark-check-fill text-success fs-5 flex-shrink-0" style="margin-right: 10px;"></i>
                                    <span>Legalitas Surat Keputusan (SK) DPP &amp; SK3P3</span>
                                </h6>
                            </div>

                            <div class="col-md-7">
                                <label class="form-label fw-bold small text-dark">Nomor SK Resmi dari DPP <span class="text-danger">*</span></label>
                                <input type="text" name="no_sk" class="form-control rounded-3" placeholder="Contoh: SK-01/DPP-PARTAI/VIII/2024" required value="{{ old('no_sk', $p->no_sk) }}">
                            </div>

                            <div class="col-md-5">
                                <label class="form-label fw-bold small text-dark">Tanggal Penerbitan SK</label>
                                <input type="text" name="tanggal_sk" class="form-control rounded-3" placeholder="Contoh: 15 Agustus 2024" value="{{ old('tanggal_sk', $p->tanggal_sk) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Status Verifikasi Berkas SK3P3 <span class="text-danger">*</span></label>
                                <select name="sk3p3" class="form-select rounded-3" required>
                                    <option value="Ada" {{ old('sk3p3', $p->sk3p3) == 'Ada' ? 'selected' : '' }}>Ada (Terverifikasi Sah)</option>
                                    <option value="Dalam Proses" {{ old('sk3p3', $p->sk3p3) == 'Dalam Proses' ? 'selected' : '' }}>Dalam Proses Verifikasi</option>
                                    <option value="Belum Ada" {{ old('sk3p3', $p->sk3p3) == 'Belum Ada' ? 'selected' : '' }}>Belum Ada / Belum Terbit</option>
                                </select>
                                <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">
                                    <i class="bi bi-info-circle me-1"></i> Surat Keterangan Penelitian Persyaratan Parpol
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Scan / Upload Berkas SK3P3</label>
                                <div class="input-group input-group-sm mb-1">
                                    <input type="file" id="editSk3p3Doc{{ $p->id }}" name="sk3p3_dokumen" class="form-control" accept="image/*,.pdf" onchange="previewSk3p3File(this, 'prevSk3p3Doc{{ $p->id }}')">
                                    <button type="button" class="btn btn-outline-primary" onclick="triggerCameraScan('editSk3p3Doc{{ $p->id }}')" title="Scan menggunakan kamera">
                                        <i class="bi bi-camera-fill me-1"></i> Scan
                                    </button>
                                </div>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">PDF atau foto hasil scan (maks 10 MB).</small>
                                <div id="prevSk3p3Doc{{ $p->id }}" class="mt-2">
                                    @if ($p->sk3p3_dokumen)
                                        @php $isPdfDoc = str_ends_with(strtolower($p->sk3p3_dokumen), '.pdf'); @endphp
                                        <div class="p-2 bg-light border rounded-3 d-flex align-items-center justify-content-between gap-2">
                                            @if (!$isPdfDoc)
                                                <img src="{{ asset($p->sk3p3_dokumen) }}" alt="Scan SK3P3 {{ $p->akronim }}" class="rounded border" style="width: 48px; height: 36px; object-fit: cover;">
                                            @else
                                                <i class="bi bi-file-earmark-pdf-fill text-danger fs-4"></i>
                                            @endif
                                            <a href="{{ asset($p->sk3p3_dokumen) }}" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-primary text-decoration-none">Lihat Berkas SK3P3</a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Tanda Tangan Surat / Foto Surat</label>
                                <div class="input-group input-group-sm mb-1">
                                    <input type="file" id="editSk3p3Ttd{{ $p->id }}" name="sk3p3_ttd_foto" class="form-control" accept="image/*,.pdf" onchange="previewSk3p3File(this, 'prevSk3p3Ttd{{ $p->id }}')">
                                    <button type="button" class="btn btn-outline-primary" onclick="triggerCameraScan('editSk3p3Ttd{{ $p->id }}')" title="Ambil foto tanda tangan surat">
                                        <i class="bi bi-camera-fill me-1"></i> Foto
                                    </button>
                                </div>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">Foto tanda tangan / surat pengesahan (maks 10 MB).</small>
                                <div id="prevSk3p3Ttd{{ $p->id }}" class="mt-2">
                                    @if ($p->sk3p3_ttd_foto)
                                        @php $isPdfTtd = str_ends_with(strtolower($p->sk3p3_ttd_foto), '.pdf'); @endphp
                                        <div class="p-2 bg-light border rounded-3 d-flex align-items-center justify-content-between gap-2">
                                            @if (!$isPdfTtd)
                                                <img src="{{ asset($p->sk3p3_ttd_foto) }}" alt="TTD Surat {{ $p->akronim }}" class="rounded border" style="width: 48px; height: 36px; object-fit: cover;">
                                            @else
                                                <i class="bi bi-file-earmark-pdf-fill text-danger fs-4"></i>
                                            @endif
                                            <a href="{{ asset($p->sk3p3_ttd_foto) }}" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-primary text-decoration-none">Lihat Foto / TTD</a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Kecamatan Domisili Kantor</label>
                                <select name="kecamatan" class="form-select rounded-3">
                                    @php
                                        $kecamatans = ['Pelaihari', 'Batu Ampar', 'Tambang Ulang', 'Bati-Bati', 'Kurau', 'Bumi Makmur', 'Takisung', 'Panyipatan', 'Jorong', 'Kintap', 'Bajuin'];
                                    @endphp
                                    @foreach ($kecamatans as $kec)
                                        <option value="{{ $kec }}" {{ old('kecamatan', $p->kecamatan) == $kec ? 'selected' : '' }}>Kecamatan {{ $kec }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Petugas Penghubung (LO) & Alamat -->
                            <div class="col-12 mt-3">
                                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center" style="font-size: 0.92rem;">
                                    <i class="bi bi-geo-alt-fill text-danger fs-5 flex-shrink-0" style="margin-right: 10px;"></i>
                                    <span>Kontak Petugas Penghubung (LO) &amp; Kantor Sekretariat</span>
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Nama Petugas Penghubung (LO)</label>
                                <input type="text" name="lo_nama" class="form-control rounded-3" placeholder="Nama Petugas LO" value="{{ old('lo_nama', $p->lo_nama) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Nomor HP / WhatsApp LO</label>
                                <input type="text" name="lo_hp" class="form-control rounded-3" placeholder="Contoh: 081234567890" value="{{ old('lo_hp', $p->lo_hp) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Kelurahan / Desa</label>
                                <input type="text" name="kelurahan_desa" class="form-control rounded-3" placeholder="Contoh: Kelurahan Angsau" value="{{ old('kelurahan_desa', $p->kelurahan_desa) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Alamat Lengkap Kantor Sekretariat DPC/DPD</label>
                                <textarea name="alamat" rows="2" class="form-control rounded-3" placeholder="Alamat jalan, nomor, RT/RW, kelurahan/desa">{{ old('alamat', $p->alamat) }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Visi Partai <small class="text-muted fw-normal">(Opsional)</small></label>
                                <textarea name="visi" rows="2" class="form-control rounded-3" placeholder="Visi partai politik">{{ old('visi', $p->visi) }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Misi Partai <small class="text-muted fw-normal">(Opsional)</small></label>
                                <textarea name="misi" rows="2" class="form-control rounded-3" placeholder="Misi partai politik">{{ old('misi', $p->misi) }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Data Parpol
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus Partai Politik Admin -->
    <div class="modal fade" id="modalHapusParpolAdmin{{ $p->id }}" tabindex="-1" aria-labelledby="modalHapusParpolAdminLabel{{ $p->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-danger text-white p-3 px-4">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="modalHapusParpolAdminLabel{{ $p->id }}">
                        <i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Hapus Partai Politik
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="mx-auto mb-3 p-2 bg-light border rounded-3 d-flex align-items-center justify-content-center" style="width: 68px; height: 68px;">
                        <img src="{{ asset($p->logo) }}?v=16" alt="{{ $p->akronim }}" style="width: 100%; height: 100%; object-fit: contain;">
                    </div>
                    <h5 class="fw-bold text-dark mb-1">{{ $p->akronim }} &bull; No. {{ sprintf('%02d', $p->nomor_urut) }}</h5>
                    <p class="text-secondary small mb-3">{{ $p->nama_partai }}</p>
                    <p class="mb-2 text-dark">Apakah Anda yakin ingin menghapus data partai politik ini secara permanen?</p>
                    <div class="alert alert-warning py-2 px-3 small rounded-3 mb-0 text-start">
                        <i class="bi bi-info-circle-fill me-1"></i> Seluruh laporan kegiatan Pendidikan Politik yang terkait dengan partai ini juga akan terhapus, dan jumlah partai pada portal akan berkurang secara otomatis.
                    </div>
                </div>
                <div class="modal-footer bg-light justify-content-center gap-2 p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('admin.parpol.destroy', $p->id) }}" method="POST" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm">
                            <i class="bi bi-trash3-fill me-1"></i> Ya, Hapus Partai
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

<!-- ======================================================== -->
<!-- MODAL: EDIT, DETAIL, HAPUS & PREVIEW FOTO DIKPOL         -->
<!-- ======================================================== -->
@foreach ($dikpols as $item)
    <!-- Modal Detail LPJ Admin -->
    <div class="modal fade" id="modalDetailDikpolAdmin{{ $item->id }}" tabindex="-1" aria-labelledby="modalDetailDikpolAdminLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-dark text-white p-3 px-4">
                    <h6 class="modal-title fw-bold d-flex align-items-center gap-2" id="modalDetailDikpolAdminLabel{{ $item->id }}">
                        <i class="bi bi-file-earmark-text"></i> Lembar Verifikasi Kegiatan LPJ
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex flex-column flex-sm-row align-items-center gap-3 mb-3 p-3 bg-light rounded-3 border text-center text-sm-start">
                        <div style="width: 48px; height: 48px; border-radius: 10px; background: #ffffff; border: 1px solid #cbd5e1; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 2px; aspect-ratio: 1/1;" class="flex-shrink-0 mx-auto mx-sm-0">
                            <img src="{{ asset($item->parpol->logo) }}?v=16" alt="{{ $item->parpol->akronim }}" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <div class="text-center text-sm-start flex-grow-1 min-w-0">
                            <span class="badge bg-warning text-dark text-uppercase small fw-bold d-inline-block">Nomor Urut {{ sprintf('%02d', $item->parpol->nomor_urut) }}</span>
                            <h6 class="fw-bold mb-0 text-dark text-break text-center text-sm-start">{{ $item->parpol->nama_partai }} ({{ $item->parpol->akronim }})</h6>
                        </div>
                    </div>

                    <table class="table table-sm table-borderless small mb-3">
                        <tbody>
                            <tr>
                                <th style="width: 140px;" class="text-secondary">Agenda Kegiatan</th>
                                <td class="fw-bold text-dark">{{ $item->nama_kegiatan }}</td>
                            </tr>
                            <tr>
                                <th class="text-secondary">Jenis Kegiatan</th>
                                <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle">{{ $item->jenis_kegiatan ?: 'Pendidikan Politik' }}</span></td>
                            </tr>
                            <tr>
                                <th class="text-secondary">Tempat</th>
                                <td>{{ $item->tempat_pelaksanaan ?? 'Kab. Tanah Laut' }}</td>
                            </tr>
                            <tr>
                                <th class="text-secondary">Tanggal &amp; Waktu</th>
                                <td>
                                    {{ $item->tanggal_pelaksanaan }}
                                    @if ($item->waktu_rentang)
                                        <span class="badge bg-secondary bg-opacity-10 text-dark border ms-1">{{ $item->waktu_rentang }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="text-secondary">Pemimpin Rapat</th>
                                <td>{{ $item->pemimpin_rapat ?: 'Belum dicantumkan' }}</td>
                            </tr>
                            <tr>
                                <th class="text-secondary">Peserta</th>
                                <td><strong>{{ $item->peserta_jumlah }} Orang</strong> (Kader &amp; Masyarakat)</td>
                            </tr>
                            <tr>
                                <th class="text-secondary">Biaya Terserap</th>
                                <td class="fw-bold text-success fs-6 text-nowrap">Rp {{ number_format($item->jumlah_biaya, 0, ',', '.') }}</td>
                            </tr>
                            @if ($item->keterangan)
                                <tr>
                                    <th class="text-secondary">Catatan/Keterangan</th>
                                    <td>
                                        @php
                                            $ketRaw = trim($item->keterangan);
                                            $ketParts = preg_split('/(?=(?:^|\s)\d+\.\s)/u', $ketRaw, -1, PREG_SPLIT_NO_EMPTY);
                                            $ketParts = array_values(array_filter(array_map('trim', $ketParts)));
                                            $isNumberedList = count($ketParts) > 1 && preg_match('/^\d+\.\s/', $ketParts[0]);
                                        @endphp
                                        @if ($isNumberedList)
                                            <div class="d-flex flex-column gap-1">
                                                @foreach ($ketParts as $part)
                                                    @php
                                                        preg_match('/^(\d+\.)\s*(.*)$/s', $part, $m);
                                                    @endphp
                                                    @if (!empty($m))
                                                        <div class="d-flex align-items-start gap-2">
                                                            <span class="fw-semibold text-secondary flex-shrink-0">{{ $m[1] }}</span>
                                                            <span class="flex-grow-1">{{ $m[2] }}</span>
                                                        </div>
                                                    @else
                                                        <div>{{ $part }}</div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @else
                                            {!! nl2br(e($ketRaw)) !!}
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                    @if (!empty($item->all_dokumentasi))
                        <div class="row g-2">
                            @foreach ($item->all_dokumentasi as $foto)
                                <div class="{{ count($item->all_dokumentasi) > 1 ? 'col-6' : 'col-12' }}">
                                    <a href="{{ asset($foto) }}" target="_blank" rel="noopener noreferrer" class="d-block border rounded-3 overflow-hidden bg-black text-center">
                                        <img src="{{ asset($foto) }}" alt="Dokumentasi {{ $item->nama_kegiatan }}" class="img-fluid" style="max-height: 200px; width: 100%; object-fit: cover;">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Dikpol Admin -->
    <div class="modal fade" id="modalEditDikpolAdmin{{ $item->id }}" tabindex="-1" aria-labelledby="modalEditDikpolAdminLabel{{ $item->id }}" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-dark text-white p-3 px-4">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="modalEditDikpolAdminLabel{{ $item->id }}">
                        <i class="bi bi-pencil-square"></i> Edit Laporan Kegiatan (Superadmin)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('dikpol.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold small text-dark">Partai Politik Pengusung <span class="text-danger">*</span></label>
                                <select name="parpol_id" class="form-select rounded-3" required>
                                    @foreach ($parpols as $p)
                                        <option value="{{ $p->id }}" {{ old('parpol_id', $item->parpol_id) == $p->id ? 'selected' : '' }}>
                                            No. {{ sprintf('%02d', $p->nomor_urut) }} - {{ $p->nama_partai }} ({{ $p->akronim }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-dark">Nama Agenda Kegiatan <span class="text-danger">*</span></label>
                                <input type="text" name="nama_kegiatan" class="form-control rounded-3" required value="{{ old('nama_kegiatan', $item->nama_kegiatan) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Jenis Kegiatan</label>
                                <select name="jenis_kegiatan" class="form-select rounded-3">
                                    @foreach (['Rapat / Musyawarah', 'Pendidikan Politik', 'Sosialisasi / Seminar', 'Konsolidasi Kader', 'Kegiatan Lainnya'] as $jns)
                                        <option value="{{ $jns }}" {{ old('jenis_kegiatan', $item->jenis_kegiatan ?: 'Pendidikan Politik') == $jns ? 'selected' : '' }}>{{ $jns }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Pemimpin / Ketua Rapat</label>
                                <input type="text" name="pemimpin_rapat" class="form-control rounded-3" placeholder="Nama pemimpin rapat / kegiatan" value="{{ old('pemimpin_rapat', $item->pemimpin_rapat) }}">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-dark">Tempat / Lokasi Pelaksanaan <span class="text-danger">*</span></label>
                                <input type="text" name="tempat_pelaksanaan" class="form-control rounded-3" required value="{{ old('tempat_pelaksanaan', $item->tempat_pelaksanaan) }}">
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold small text-dark">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-primary" style="cursor: pointer;" onclick="openIndoDatePicker(this)" title="Buka Kalender Bahasa Indonesia">
                                        <i class="bi bi-calendar-event"></i>
                                    </span>
                                    <input type="text" 
                                           name="tanggal_pelaksanaan" 
                                           class="form-control datepicker-id bg-white" 
                                           placeholder="Pilih Tanggal Pelaksanaan" 
                                           required 
                                           value="{{ old('tanggal_pelaksanaan', $item->tanggal_pelaksanaan_input) }}">
                                </div>
                                <small class="text-muted" style="font-size: 0.75rem;">
                                    <i class="bi bi-clock-history me-1"></i> Tersimpan: {{ $item->tanggal_pelaksanaan }}
                                </small>
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label fw-bold small text-dark">Waktu Mulai</label>
                                <input type="time" name="waktu_mulai" class="form-control rounded-3" value="{{ old('waktu_mulai', $item->waktu_mulai) }}">
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label fw-bold small text-dark">Waktu Selesai</label>
                                <input type="time" name="waktu_selesai" class="form-control rounded-3" value="{{ old('waktu_selesai', $item->waktu_selesai) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Jumlah Peserta (Orang) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-people-fill text-muted"></i></span>
                                    <input type="number" name="peserta_jumlah" class="form-control" min="1" required value="{{ old('peserta_jumlah', $item->peserta_jumlah) }}">
                                    <span class="input-group-text bg-light small">Peserta</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Biaya Realisasi (Rp) <small class="text-muted fw-normal">(Opsional)</small></label>
                                @php $editAdminBiayaVal = old('jumlah_biaya', $item->jumlah_biaya); @endphp
                                <div class="rupiah-field-group">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light fw-bold text-success">Rp</span>
                                        <input type="text" inputmode="numeric" autocomplete="off" class="form-control rupiah-display-input" placeholder="Kosongkan jika tidak ada biaya" value="{{ ($editAdminBiayaVal !== null && $editAdminBiayaVal !== '' && (int)$editAdminBiayaVal > 0) ? number_format((int) $editAdminBiayaVal, 0, ',', '.') : '' }}">
                                    </div>
                                    <input type="hidden" name="jumlah_biaya" class="rupiah-raw-input" value="{{ ($editAdminBiayaVal !== null && $editAdminBiayaVal !== '' && (int)$editAdminBiayaVal > 0) ? (int) $editAdminBiayaVal : '' }}">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-1.5" style="margin-top: 6px;">
                                        <small class="text-muted" style="font-size: 0.75rem;">Boleh dikosongkan jika kegiatan tanpa biaya</small>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2 py-1 fw-semibold rupiah-terbilang-badge" style="font-size: 0.75rem; display: none;"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-dark">Tambah / Ganti Foto Dokumentasi <small class="text-muted fw-normal">(Opsional, bisa pilih lebih dari 1 foto)</small></label>
                                @if (!empty($item->all_dokumentasi))
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2 p-2 bg-light rounded-3 border">
                                        @foreach ($item->all_dokumentasi as $foto)
                                            <img src="{{ asset($foto) }}" alt="Foto saat ini" class="rounded border" style="width: 56px; height: 42px; object-fit: cover;">
                                        @endforeach
                                        <span class="small text-muted ms-1">{{ count($item->all_dokumentasi) }} foto tersimpan.</span>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="replace_dokumentasi" value="1" id="replaceDokAdmin{{ $item->id }}">
                                        <label class="form-check-label small text-secondary" for="replaceDokAdmin{{ $item->id }}">Ganti semua foto lama dengan foto yang baru diunggah</label>
                                    </div>
                                @endif
                                <input type="file" name="dokumentasi_files[]" class="form-control rounded-3" accept="image/jpeg,image/png,image/jpg,image/webp" multiple>
                                <small class="text-muted" style="font-size: 0.75rem;">Maksimal 5 MB/foto (JPG, PNG, WEBP).</small>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-dark">Keterangan Tambahan / Ringkasan LPJ</label>
                                <textarea name="keterangan" rows="2" class="form-control rounded-3">{{ old('keterangan', $item->keterangan) }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus Dikpol Admin -->
    <div class="modal fade" id="modalHapusDikpolAdmin{{ $item->id }}" tabindex="-1" aria-labelledby="modalHapusDikpolAdminLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-danger text-white p-3 px-4">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="modalHapusDikpolAdminLabel{{ $item->id }}">
                        <i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Hapus Laporan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <i class="bi bi-trash3 text-danger fs-1 d-block mb-3"></i>
                    <p class="mb-2">Apakah Anda yakin ingin menghapus laporan dari <strong>{{ $item->parpol->nama_partai }}</strong>:</p>
                    <h6 class="fw-bold text-dark mb-3">"{{ $item->nama_kegiatan }}"</h6>
                    <p class="small text-muted mb-0">Tindakan ini permanen. Anggaran sebesar <strong>Rp {{ number_format($item->jumlah_biaya, 0, ',', '.') }}</strong> akan dihapus dari rekapitulasi realisasi Bakesbangpol.</p>
                </div>
                <div class="modal-footer bg-light p-3 justify-content-center">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('dikpol.destroy', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm">
                            <i class="bi bi-trash-fill me-1"></i> Ya, Hapus Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Preview Foto Dokumentasi Admin -->
    @if ($item->dokumentasi)
        <div class="modal fade" id="modalFotoAdmin{{ $item->id }}" tabindex="-1" aria-labelledby="modalFotoAdminLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-dark text-white p-3 px-4">
                        <h6 class="modal-title fw-bold" id="modalFotoAdminLabel{{ $item->id }}">
                            <i class="bi bi-image me-1"></i> {{ $item->parpol->akronim }} &bull; {{ $item->nama_kegiatan }}
                        </h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0 text-center bg-black">
                        <img src="{{ asset($item->dokumentasi) }}" alt="{{ $item->nama_kegiatan }}" class="img-fluid" style="max-height: 75vh; object-fit: contain;">
                    </div>
                    <div class="modal-footer bg-light p-2 px-3 d-flex justify-content-between align-items-center">
                        <span class="small text-muted">
                            <i class="bi bi-geo-alt me-1"></i>{{ $item->tempat_pelaksanaan }} &bull; <i class="bi bi-calendar-event me-1"></i>{{ $item->tanggal_pelaksanaan }}
                        </span>
                        <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

<!-- ======================================================== -->
<!-- MODAL: TAMBAH PARTAI POLITIK BARU (SUPERADMIN)           -->
<!-- ======================================================== -->
<div class="modal fade" id="modalTambahParpolAdmin" tabindex="-1" aria-labelledby="modalTambahParpolAdminLabel" aria-hidden="true" data-bs-focus="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-success text-white p-3 px-4">
                <div>
                    <h5 class="modal-title fw-bold mb-0 text-white d-flex align-items-center gap-2" id="modalTambahParpolAdminLabel">
                        <i class="bi bi-plus-circle-fill"></i> Tambah Partai Politik Baru
                    </h5>
                    <small class="text-white-50">Data yang ditambahkan akan otomatis memperbarui jumlah partai di seluruh portal</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.parpol.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Identitas & Logo Partai -->
                        <div class="col-12">
                            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center" style="font-size: 0.92rem;">
                                <i class="bi bi-flag-fill text-success fs-5 flex-shrink-0" style="margin-right: 10px;"></i>
                                <span>Identitas &amp; Logo Partai Politik</span>
                            </h6>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-dark">Nomor Urut <span class="text-danger">*</span></label>
                            <input type="number" min="1" name="nomor_urut" class="form-control rounded-3" required value="{{ old('nomor_urut', ($parpols->max('nomor_urut') ?? 0) + 1) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">Singkatan / Akronim <span class="text-danger">*</span></label>
                            <input type="text" name="akronim" class="form-control rounded-3" placeholder="Contoh: PARTAI BARU" required value="{{ old('akronim') }}">
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-bold small text-dark">Warna Primer Identitas</label>
                            <div class="input-group">
                                <input type="color" name="warna_primer" class="form-control form-control-color rounded-start-3" value="{{ old('warna_primer', '#15803d') }}" title="Pilih warna identitas partai">
                                <span class="input-group-text small text-muted bg-light rounded-end-3">Warna Tema</span>
                            </div>
                        </div>

                        <div class="col-md-7">
                            <label class="form-label fw-bold small text-dark">Nama Resmi Partai Politik <span class="text-danger">*</span></label>
                            <input type="text" name="nama_partai" class="form-control rounded-3" placeholder="Nama lengkap resmi partai politik" required value="{{ old('nama_partai') }}">
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-bold small text-dark">Upload Logo Partai</label>
                            <input type="file" name="logo" class="form-control rounded-3" accept="image/*,.svg">
                            <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">JPG, PNG, WEBP, SVG maks. 3 MB.</small>
                        </div>

                        <!-- Susunan Pengurus Inti -->
                        <div class="col-12 mt-3">
                            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center" style="font-size: 0.92rem;">
                                <i class="bi bi-person-lines-fill text-primary fs-5 flex-shrink-0" style="margin-right: 10px;"></i>
                                <span>Susunan Pengurus Inti (Ketua, Sekretaris, Bendahara)</span>
                            </h6>
                        </div>

                        <div class="col-md-7">
                            <label class="form-label fw-bold small text-dark">Nama Ketua DPC / DPD <span class="text-danger">*</span></label>
                            <input type="text" name="ketua" class="form-control rounded-3" placeholder="Nama Lengkap dan Gelar Ketua" required value="{{ old('ketua') }}">
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-bold small text-dark">No. HP / Kontak Ketua</label>
                            <input type="text" name="no_hp_ketua" class="form-control rounded-3" placeholder="Contoh: 081234567890" value="{{ old('no_hp_ketua') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Nama Sekretaris <span class="text-danger">*</span></label>
                            <input type="text" name="sekretaris" class="form-control rounded-3" placeholder="Nama Sekretaris" required value="{{ old('sekretaris') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Nama Bendahara <span class="text-danger">*</span></label>
                            <input type="text" name="bendahara" class="form-control rounded-3" placeholder="Nama Bendahara" required value="{{ old('bendahara') }}">
                        </div>

                        <!-- Legalitas SK -->
                        <div class="col-12 mt-3">
                            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center" style="font-size: 0.92rem;">
                                <i class="bi bi-file-earmark-check-fill text-success fs-5 flex-shrink-0" style="margin-right: 10px;"></i>
                                <span>Legalitas Surat Keputusan (SK) DPP &amp; SK3P3</span>
                            </h6>
                        </div>

                        <div class="col-md-7">
                            <label class="form-label fw-bold small text-dark">Nomor SK Resmi dari DPP <span class="text-danger">*</span></label>
                            <input type="text" name="no_sk" class="form-control rounded-3" placeholder="Contoh: SK-01/DPP-PARTAI/XI/2026" required value="{{ old('no_sk') }}">
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-bold small text-dark">Tanggal Penerbitan SK</label>
                            <input type="text" name="tanggal_sk" class="form-control rounded-3" placeholder="Contoh: 15 Agustus 2026" value="{{ old('tanggal_sk') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Status Verifikasi Berkas SK3P3 <span class="text-danger">*</span></label>
                            <select name="sk3p3" class="form-select rounded-3" required>
                                <option value="Ada" {{ old('sk3p3') == 'Ada' ? 'selected' : '' }}>Ada (Terverifikasi Sah)</option>
                                <option value="Dalam Proses" {{ old('sk3p3', 'Dalam Proses') == 'Dalam Proses' ? 'selected' : '' }}>Dalam Proses Verifikasi</option>
                                <option value="Belum Ada" {{ old('sk3p3') == 'Belum Ada' ? 'selected' : '' }}>Belum Ada / Belum Terbit</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Scan / Upload Berkas SK3P3</label>
                            <div class="input-group input-group-sm mb-1">
                                <input type="file" id="addSk3p3Doc" name="sk3p3_dokumen" class="form-control" accept="image/*,.pdf" onchange="previewSk3p3File(this, 'prevAddSk3p3Doc')">
                                <button type="button" class="btn btn-outline-primary" onclick="triggerCameraScan('addSk3p3Doc')" title="Scan menggunakan kamera">
                                    <i class="bi bi-camera-fill me-1"></i> Scan
                                </button>
                            </div>
                            <small class="text-muted d-block" style="font-size: 0.72rem;">PDF atau foto hasil scan, maksimal 10 MB.</small>
                            <div id="prevAddSk3p3Doc" class="mt-2"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Tanda Tangan Surat / Foto Surat</label>
                            <div class="input-group input-group-sm mb-1">
                                <input type="file" id="addSk3p3Ttd" name="sk3p3_ttd_foto" class="form-control" accept="image/*,.pdf" onchange="previewSk3p3File(this, 'prevAddSk3p3Ttd')">
                                <button type="button" class="btn btn-outline-primary" onclick="triggerCameraScan('addSk3p3Ttd')" title="Ambil foto tanda tangan surat">
                                    <i class="bi bi-camera-fill me-1"></i> Foto
                                </button>
                            </div>
                            <small class="text-muted d-block" style="font-size: 0.72rem;">Foto tanda tangan / surat pengesahan, maks 10 MB.</small>
                            <div id="prevAddSk3p3Ttd" class="mt-2"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Kecamatan Domisili Kantor</label>
                            <select name="kecamatan" class="form-select rounded-3">
                                @foreach (['Pelaihari', 'Batu Ampar', 'Tambang Ulang', 'Bati-Bati', 'Kurau', 'Bumi Makmur', 'Takisung', 'Panyipatan', 'Jorong', 'Kintap', 'Bajuin'] as $kec)
                                    <option value="{{ $kec }}" {{ old('kecamatan', 'Pelaihari') == $kec ? 'selected' : '' }}>Kecamatan {{ $kec }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Kontak LO & Alamat -->
                        <div class="col-12 mt-3">
                            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center" style="font-size: 0.92rem;">
                                <i class="bi bi-geo-alt-fill text-danger fs-5 flex-shrink-0" style="margin-right: 10px;"></i>
                                <span>Kontak Petugas Penghubung (LO), Alamat &amp; Visi Misi</span>
                            </h6>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Nama Petugas Penghubung (LO)</label>
                            <input type="text" name="lo_nama" class="form-control rounded-3" placeholder="Nama Petugas LO" value="{{ old('lo_nama') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Nomor HP / WhatsApp LO</label>
                            <input type="text" name="lo_hp" class="form-control rounded-3" placeholder="Contoh: 081234567890" value="{{ old('lo_hp') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Kelurahan / Desa</label>
                            <input type="text" name="kelurahan_desa" class="form-control rounded-3" placeholder="Contoh: Kelurahan Angsau" value="{{ old('kelurahan_desa') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Alamat Lengkap Kantor Sekretariat</label>
                            <textarea name="alamat" rows="2" class="form-control rounded-3" placeholder="Alamat jalan, nomor, RT/RW, kelurahan/desa">{{ old('alamat') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Visi Partai <small class="text-muted fw-normal">(Opsional)</small></label>
                            <textarea name="visi" rows="2" class="form-control rounded-3" placeholder="Visi partai politik">{{ old('visi') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Misi Partai <small class="text-muted fw-normal">(Opsional)</small></label>
                            <textarea name="misi" rows="2" class="form-control rounded-3" placeholder="Misi partai politik">{{ old('misi') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Partai Politik Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: DAFTARKAN AKUN ADMIN BARU MENGGUNAKAN NIP         -->
<!-- ======================================================== -->
<div class="modal fade" id="modalTambahAdmin" tabindex="-1" aria-labelledby="modalTambahAdminLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white p-3 px-4">
                <div>
                    <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" id="modalTambahAdminLabel">
                        <i class="bi bi-person-plus-fill text-warning"></i> Daftarkan Akun Admin Baru (NIP)
                    </h5>
                    <small class="text-white-50">Admin baru dapat langsung login ke SIPARPOL menggunakan NIP asli dan kata sandi ini.</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST" autocomplete="off">
                @csrf
                <div class="modal-body p-4 bg-light">
                    @if ($errors->hasAny(['name', 'nip', 'jabatan', 'email', 'password']))
                        <div class="alert alert-danger small mb-3 rounded-3" role="alert">
                            <strong>Periksa kembali isian formulir:</strong>
                            <ul class="mb-0 mt-1 ps-3">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="adminNip" class="form-label fw-bold small text-dark">Nomor Induk Pegawai (NIP Asli) <span class="text-danger">*</span></label>
                            <input type="text" id="adminNip" name="nip" class="form-control rounded-3" placeholder="Contoh: 19850615 201001 1 004" required value="{{ old('nip') }}" style="min-height: 44px;">
                            <small class="text-muted" style="font-size: 0.74rem;">Boleh memakai spasi atau tanpa spasi (minimal 8 digit).</small>
                        </div>

                        <div class="col-md-6">
                            <label for="adminName" class="form-label fw-bold small text-dark">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                            <input type="text" id="adminName" name="name" class="form-control rounded-3" placeholder="Nama lengkap pegawai" required value="{{ old('name') }}" style="min-height: 44px;">
                        </div>

                        <div class="col-md-6">
                            <label for="adminJabatan" class="form-label fw-bold small text-dark">Jabatan / Bidang <span class="text-danger">*</span></label>
                            <input type="text" id="adminJabatan" name="jabatan" class="form-control rounded-3" placeholder="Contoh: Admin Bidang Poldagri" required value="{{ old('jabatan', 'Admin Bidang Poldagri Bakesbangpol') }}" style="min-height: 44px;">
                        </div>

                        <div class="col-md-6">
                            <label for="adminEmail" class="form-label fw-bold small text-dark">Email Dinas <small class="text-muted fw-normal">(Opsional)</small></label>
                            <input type="email" id="adminEmail" name="email" autocomplete="off" class="form-control rounded-3" placeholder="Kosongkan jika hanya login pakai NIP" value="{{ old('email') }}" style="min-height: 44px;">
                        </div>

                        <div class="col-md-6">
                            <label for="adminPassword" class="form-label fw-bold small text-dark">Kata Sandi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" id="adminPassword" name="password" autocomplete="new-password" class="form-control border-end-0 rounded-start-3" placeholder="Minimal 6 karakter" required minlength="6" style="min-height: 44px;">
                                <button type="button" class="btn btn-white bg-white border border-start-0 text-secondary px-3 rounded-end-3" onclick="toggleAdminPassword('adminPassword', this)" aria-label="Tampilkan atau sembunyikan kata sandi" aria-pressed="false" style="min-height: 44px;">
                                    <i class="bi bi-eye-slash" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="adminPasswordConfirmation" class="form-label fw-bold small text-dark">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" id="adminPasswordConfirmation" name="password_confirmation" autocomplete="new-password" class="form-control border-end-0 rounded-start-3" placeholder="Ulangi kata sandi" required minlength="6" style="min-height: 44px;">
                                <button type="button" class="btn btn-white bg-white border border-start-0 text-secondary px-3 rounded-end-3" onclick="toggleAdminPassword('adminPasswordConfirmation', this)" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi" aria-pressed="false" style="min-height: 44px;">
                                    <i class="bi bi-eye-slash" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i> Daftarkan Akun Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: EDIT AKUN ADMIN (NIP)                             -->
<!-- ======================================================== -->
@foreach (($adminUsers ?? collect()) as $adm)
    <div class="modal fade" id="modalEditAdmin{{ $adm->id }}" tabindex="-1" aria-labelledby="modalEditAdminLabel{{ $adm->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-primary text-white p-3 px-4">
                    <div>
                        <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2" id="modalEditAdminLabel{{ $adm->id }}">
                            <i class="bi bi-pencil-square"></i> Edit Akun Admin: {{ $adm->name }}
                        </h5>
                        <small class="text-white-50">Perbarui NIP asli, identitas pegawai, atau reset kata sandi jika diperlukan.</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="{{ route('admin.users.update', $adm->id) }}" method="POST" autocomplete="off">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4 bg-light">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editAdminNip{{ $adm->id }}" class="form-label fw-bold small text-dark">Nomor Induk Pegawai (NIP Asli) <span class="text-danger">*</span></label>
                                <input type="text" id="editAdminNip{{ $adm->id }}" name="nip" class="form-control rounded-3" placeholder="Contoh: 19850615 201001 1 004" required value="{{ $adm->nip }}" style="min-height: 44px;">
                            </div>

                            <div class="col-md-6">
                                <label for="editAdminName{{ $adm->id }}" class="form-label fw-bold small text-dark">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                                <input type="text" id="editAdminName{{ $adm->id }}" name="name" class="form-control rounded-3" required value="{{ $adm->name }}" style="min-height: 44px;">
                            </div>

                            <div class="col-md-6">
                                <label for="editAdminJabatan{{ $adm->id }}" class="form-label fw-bold small text-dark">Jabatan / Bidang <span class="text-danger">*</span></label>
                                <input type="text" id="editAdminJabatan{{ $adm->id }}" name="jabatan" class="form-control rounded-3" required value="{{ $adm->jabatan ?? 'Administrator Bakesbangpol' }}" style="min-height: 44px;">
                            </div>

                            <div class="col-md-6">
                                <label for="editAdminEmail{{ $adm->id }}" class="form-label fw-bold small text-dark">Email Dinas <small class="text-muted fw-normal">(Opsional)</small></label>
                                <input type="email" id="editAdminEmail{{ $adm->id }}" name="email" autocomplete="off" class="form-control rounded-3" placeholder="Kosongkan jika hanya login pakai NIP" value="{{ $adm->email }}" style="min-height: 44px;">
                            </div>

                            <div class="col-md-6">
                                <label for="editAdminPassword{{ $adm->id }}" class="form-label fw-bold small text-dark">Kata Sandi Baru <small class="text-muted fw-normal">(Opsional)</small></label>
                                <div class="input-group">
                                    <input type="password" id="editAdminPassword{{ $adm->id }}" name="password" autocomplete="new-password" class="form-control border-end-0 rounded-start-3" placeholder="Kosongkan jika tidak diganti" minlength="6" style="min-height: 44px;">
                                    <button type="button" class="btn btn-white bg-white border border-start-0 text-secondary px-3 rounded-end-3" onclick="toggleAdminPassword('editAdminPassword{{ $adm->id }}', this)" aria-label="Tampilkan atau sembunyikan kata sandi baru" aria-pressed="false" style="min-height: 44px;">
                                        <i class="bi bi-eye-slash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="editAdminPasswordConf{{ $adm->id }}" class="form-label fw-bold small text-dark">Konfirmasi Kata Sandi Baru</label>
                                <div class="input-group">
                                    <input type="password" id="editAdminPasswordConf{{ $adm->id }}" name="password_confirmation" autocomplete="new-password" class="form-control border-end-0 rounded-start-3" placeholder="Ulangi kata sandi baru" minlength="6" style="min-height: 44px;">
                                    <button type="button" class="btn btn-white bg-white border border-start-0 text-secondary px-3 rounded-end-3" onclick="toggleAdminPassword('editAdminPasswordConf{{ $adm->id }}', this)" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi baru" aria-pressed="false" style="min-height: 44px;">
                                        <i class="bi bi-eye-slash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-white p-3">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@endsection

@push('scripts')
<script>
    function triggerCameraScan(inputId) {
        const input = document.getElementById(inputId);
        if (!input) return;
        input.setAttribute('capture', 'environment');
        input.click();
        setTimeout(function () {
            input.removeAttribute('capture');
        }, 500);
    }

    function previewSk3p3File(input, previewContainerId) {
        const container = document.getElementById(previewContainerId);
        if (!container || !input.files || !input.files[0]) return;
        const file = input.files[0];
        if (file.type && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                container.innerHTML = '<div class="p-2 bg-light border rounded-3 d-flex align-items-center gap-2"><img src="' + e.target.result + '" alt="Pratinjau" class="rounded border" style="width:48px;height:36px;object-fit:cover;"><span class="small text-dark text-truncate">' + file.name + '</span></div>';
            };
            reader.readAsDataURL(file);
        } else {
            container.innerHTML = '<div class="p-2 bg-light border rounded-3 d-flex align-items-center gap-2"><i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i><span class="small text-dark text-truncate">' + file.name + '</span></div>';
        }
    }

    function filterAdminDikpolByParty(selectEl) {
        const val = selectEl.value;
        const cards = document.querySelectorAll('#adminDikpolList .dikpol-party-card');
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

        const emptyEl = document.getElementById('adminDikpolEmptyState');
        const nameEl = document.getElementById('adminDikpolEmptyName');
        if (emptyEl) {
            emptyEl.classList.toggle('d-none', visibleCount > 0);
        }
        if (nameEl && selectEl.selectedOptions && selectEl.selectedOptions[0]) {
            nameEl.textContent = selectEl.selectedOptions[0].getAttribute('data-party-name') || 'Partai terpilih';
        }
    }

    function toggleAdminPassword(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const icon = btn.querySelector('i');
        const show = input.getAttribute('type') === 'password';
        input.setAttribute('type', show ? 'text' : 'password');
        btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        if (icon) {
            icon.classList.toggle('bi-eye', show);
            icon.classList.toggle('bi-eye-slash', !show);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (window.location.hash === '#tab-admin-users') {
            const tabTrigger = document.getElementById('tab-admin-users-nav');
            if (tabTrigger && typeof bootstrap !== 'undefined') {
                bootstrap.Tab.getOrCreateInstance(tabTrigger).show();
            }
        }

        @if ($errors->hasAny(['nip', 'password', 'email', 'name', 'jabatan']))
            const tabTriggerErr = document.getElementById('tab-admin-users-nav');
            if (tabTriggerErr && typeof bootstrap !== 'undefined') {
                bootstrap.Tab.getOrCreateInstance(tabTriggerErr).show();
            }
            const openModalKey = @json(session('open_modal_admin', 'create'));
            const modalTargetId = openModalKey.startsWith('edit_')
                ? 'modalEditAdmin' + openModalKey.replace('edit_', '')
                : 'modalTambahAdmin';
            const modalAdminEl = document.getElementById(modalTargetId);
            if (modalAdminEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalAdminEl).show();
            }
        @endif
    });
</script>
@endpush
