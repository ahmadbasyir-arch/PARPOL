@extends('layouts.app')

@section('title', 'Dashboard Pengurus ' . ($parpol->akronim ?? 'Partai') . ' - SIPARPOL')

@push('styles')
<style>
    .btn-aksi-edit,
    .btn-aksi-hapus {
        width: 38px;
        height: 38px;
        min-height: 38px !important;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .btn-aksi-edit {
        background-color: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }

    .btn-aksi-edit:hover,
    .btn-aksi-edit:focus-visible {
        background-color: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 3px 10px rgba(37, 99, 235, 0.25);
    }

    .btn-aksi-hapus {
        background-color: #fff1f2;
        color: #e11d48;
        border: 1px solid #fecdd3;
    }

    .btn-aksi-hapus:hover,
    .btn-aksi-hapus:focus-visible {
        background-color: #e11d48;
        color: #ffffff;
        border-color: #e11d48;
        box-shadow: 0 3px 10px rgba(225, 29, 72, 0.25);
    }

    .btn-aksi-edit:focus-visible,
    .btn-aksi-hapus:focus-visible {
        outline: 2px solid #f59e0b;
        outline-offset: 2px;
    }

    @media (max-width: 767.98px) {
        .btn-aksi-edit,
        .btn-aksi-hapus {
            width: 42px;
            height: 42px;
            min-height: 42px !important;
        }
    }

    @media (min-width: 992px) {
        .container-parpol-wide {
            max-width: min(96vw, 1520px) !important;
            width: 100% !important;
        }
        .table-responsive {
            overflow-x: visible !important;
        }
        .table-responsive .table {
            table-layout: auto !important;
            width: 100% !important;
        }
        .table-responsive .table th,
        .table-responsive .table td {
            min-width: 0 !important;
            padding: 10px 8px !important;
        }
    }
</style>
@endpush

@section('content')
<div class="py-3 py-md-4 bg-light" style="min-height: 85vh;">
    <div class="container container-parpol-wide py-1 py-md-2">

        <!-- Welcome Banner Partai -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #1e293b 0%, #0f766e 100%);">
            <div class="card-body p-3 p-sm-4 p-md-5 text-white">
                <div class="d-flex flex-column flex-md-row align-items-center align-items-md-center justify-content-between gap-3 text-center text-md-start">
                    <div class="d-flex flex-column flex-md-row align-items-center align-items-md-center gap-3 flex-grow-1 min-w-0 w-100">
                        <!-- Kotak Logo Pas di Tengah (mx-auto di Mobile, mx-md-0 di Desktop) -->
                        <div class="shadow-sm flex-shrink-0 mx-auto mx-md-0 mb-1 mb-md-0" style="width: 78px; height: 78px; background: #ffffff; border-radius: 16px; border: 2px solid rgba(255, 255, 255, 0.4); display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 6px; aspect-ratio: 1/1;">
                            <img src="{{ asset($parpol->logo) }}?v=16" alt="{{ $parpol->akronim }}" style="width: 100%; height: 100%; object-fit: contain; aspect-ratio: 1/1; border-radius: 10px;">
                        </div>
                        <!-- Teks Identitas Rata Tengah di Mobile, Rata Kiri di Desktop -->
                        <div class="flex-grow-1 min-w-0 w-100 text-center text-md-start">
                            <span class="badge bg-warning text-dark text-uppercase px-3 py-1.5 mb-2 fw-bold text-wrap lh-base d-inline-block" style="font-size: 0.75rem; white-space: normal;">Nomor Urut {{ sprintf('%02d', $parpol->nomor_urut) }} &bull; Pengurus DPC/DPD</span>
                            <h3 class="fw-bold mb-1 fs-4 fs-md-3 text-break text-center text-md-start text-white">{{ $parpol->nama_partai }} ({{ $parpol->akronim }})</h3>
                            <div class="d-flex flex-column gap-1 text-white-50 small text-center text-md-start">
                                <div class="d-flex align-items-start justify-content-center justify-content-md-start gap-2">
                                    <i class="bi bi-geo-alt flex-shrink-0" style="margin-top: 2px;" aria-hidden="true"></i>
                                    <span class="text-break">{{ $parpol->alamat }}, Kec. {{ $parpol->kecamatan }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2">
                                    <i class="bi bi-envelope flex-shrink-0" aria-hidden="true"></i>
                                    <span class="text-break">Akun: <strong class="text-white">{{ $user->email }}</strong></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Tombol Aksi Simetris di Mobile, Kanan di Desktop -->
                    <div class="d-flex align-items-center justify-content-center justify-content-md-end gap-2 mt-2 mt-md-0 w-100 w-md-auto flex-shrink-0">
                        <a href="{{ route('parpol.home') }}" class="btn btn-outline-light btn-sm rounded-pill px-3 py-2 flex-fill flex-md-grow-0 text-center fw-semibold">
                            <i class="bi bi-eye me-1"></i> Portal Publik
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline flex-fill flex-md-grow-0">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 py-2 w-100 text-center fw-semibold">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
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
                    <i class="bi bi-exclamation-triangle-fill"></i> Terjadi kesalahan dalam penginputan form:
                </div>
                <ul class="mb-0 ps-3 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Statistik Partai (Grid 2 Kolom Kompak di Ponsel) -->
        <div class="row g-2 g-md-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 p-2 p-sm-3 h-100 bg-white">
                    <span class="text-muted small d-block" style="font-size: 0.72rem;">Kegiatan Masuk</span>
                    <h5 class="fw-bold mb-0 text-primary fs-6 fs-md-5">{{ $dikpols->count() }} Agenda</h5>
                    <span class="small text-muted" style="font-size: 0.7rem;">Dikpol T.A. 2026</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 p-2 p-sm-3 h-100 bg-white">
                    <span class="text-muted small d-block" style="font-size: 0.72rem;">Realisasi Biaya</span>
                    <h5 class="fw-bold mb-0 text-success fs-6 fs-md-5">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</h5>
                    <span class="small text-muted" style="font-size: 0.7rem;">Dana Banpol</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 p-2 p-sm-3 h-100 bg-white">
                    <span class="text-muted small d-block" style="font-size: 0.72rem;">Partisipasi Peserta</span>
                    <h5 class="fw-bold mb-0 text-warning fs-6 fs-md-5">{{ $totalPeserta }} Peserta</h5>
                    <span class="small text-muted" style="font-size: 0.7rem;">Kader &amp; Warga</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 p-2 p-sm-3 h-100 bg-white">
                    <span class="text-muted small d-block" style="font-size: 0.72rem;">Status Verifikasi</span>
                    <h5 class="fw-bold mb-0 text-dark fs-6 fs-md-5">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 0.72rem;">
                            Terverifikasi
                        </span>
                    </h5>
                    <span class="small text-muted" style="font-size: 0.7rem;">Bakesbangpol</span>
                </div>
            </div>
        </div>

        <!-- Panel Landasan Ideologi & Visi-Misi Partai -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-white p-3 p-md-4 d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-3 border-bottom">
                <div class="d-flex align-items-center gap-3 flex-grow-1 min-w-0">
                    <div class="bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0" style="width: 44px; height: 44px;">
                        <i class="bi bi-compass-fill fs-4"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="fw-bold mb-1 text-dark fs-5 fs-md-4">Visi &amp; Misi Resmi Partai Anda ({{ $parpol->akronim }})</h5>
                        <p class="text-secondary mb-0 small">Landasan AD/ART &amp; narasi resmi yang tampil pada portal publik SIPARPOL Bakesbangpol</p>
                    </div>
                </div>
                <div class="flex-shrink-0">
                    <button type="button" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm d-flex align-items-center justify-content-center gap-2 fw-semibold w-100 w-md-auto" style="font-size: 0.92rem; white-space: nowrap;" data-bs-toggle="modal" data-bs-target="#modalEditVisiMisi">
                        <i class="bi bi-pencil-square"></i> Edit Visi &amp; Misi
                    </button>
                </div>
            </div>

            <div class="card-body p-3 p-md-4 bg-white">
                <div class="row g-3 g-md-4">
                    <!-- Kartu Visi -->
                    <div class="col-12">
                        <div class="p-3 p-md-4 rounded-4" style="background-color: #f8fafc; border-left: 6px solid #0d6efd; border-top: 1px solid #e2e8f0; border-right: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-2 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                        <i class="bi bi-eye-fill fs-5"></i>
                                    </div>
                                    <h5 class="fw-bold text-primary mb-0" style="font-size: 1.15rem; letter-spacing: 0.5px;">VISI PARTAI</h5>
                                </div>
                                <span class="badge bg-primary text-white px-3 py-2 fw-semibold" style="font-size: 0.82rem;">
                                    <i class="bi bi-star-fill me-1"></i> Cita-Cita Politik Resmi
                                </span>
                            </div>
                            @if (!empty($parpol->visi))
                                @include('parpol.partials.formatted-text', ['text' => $parpol->visi])
                            @else
                                <div class="text-muted fst-italic py-3" style="font-size: 1rem;">
                                    <i class="bi bi-info-circle me-1"></i> Narasi visi belum diisi. Klik tombol "Edit Visi &amp; Misi" di atas untuk melengkapi.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Kartu Misi -->
                    <div class="col-12">
                        <div class="p-3 p-md-4 rounded-4" style="background-color: #f8fafc; border-left: 6px solid #198754; border-top: 1px solid #e2e8f0; border-right: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-2 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                        <i class="bi bi-list-check fs-5"></i>
                                    </div>
                                    <h5 class="fw-bold text-success mb-0" style="font-size: 1.15rem; letter-spacing: 0.5px;">MISI PARTAI</h5>
                                </div>
                                <span class="badge bg-success text-white px-3 py-2 fw-semibold" style="font-size: 0.82rem;">
                                    <i class="bi bi-check2-circle me-1"></i> Agenda &amp; Aksi Strategis
                                </span>
                            </div>
                            @if (!empty($parpol->misi))
                                @include('parpol.partials.formatted-text', ['text' => $parpol->misi])
                            @else
                                <div class="text-muted fst-italic py-3" style="font-size: 1rem;">
                                    <i class="bi bi-info-circle me-1"></i> Narasi misi belum diisi. Klik tombol "Edit Visi &amp; Misi" di atas untuk melengkapi.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Kegiatan Yang Diinput Oleh Partai Ini -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-white p-3 d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-2 border-bottom">
                <div class="d-flex align-items-center gap-2 flex-grow-1">
                    <i class="bi bi-mortarboard-fill text-primary fs-5"></i>
                    <h6 class="fw-bold mb-0">Realisasi Kegiatan Pendidikan Politik Partai Anda</h6>
                </div>
                <div class="flex-shrink-0">
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 py-2 shadow-sm d-flex align-items-center justify-content-center gap-1 w-100 w-md-auto" data-bs-toggle="modal" data-bs-target="#modalTambahDikpol">
                        <i class="bi bi-plus-circle-fill"></i> Tambah Laporan Baru
                    </button>
                </div>
            </div>

            <!-- Petunjuk Geser Layar Sentuh di Ponsel -->
            <div class="swipe-hint d-md-none mb-0 rounded-0 border-0 border-bottom">
                <i class="bi bi-arrow-left-right text-primary fs-6"></i>
                <span>Geser tabel ke samping untuk melihat rincian biaya & aksi</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-secondary">
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th style="min-width: 220px;">Nama Agenda Dikpol</th>
                            <th style="min-width: 180px;">Tempat Pelaksanaan</th>
                            <th style="min-width: 155px;">Tanggal</th>
                            <th class="text-center" style="min-width: 100px;">Peserta</th>
                            <th class="text-end" style="min-width: 130px;">Biaya Realisasi</th>
                            <th class="text-center" style="min-width: 110px;">Dokumentasi</th>
                            <th class="text-center" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dikpols as $idx => $keg)
                            <tr>
                                <td class="text-center fw-bold">{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $keg->nama_kegiatan }}</div>
                                    @if ($keg->keterangan)
                                        <small class="text-muted d-block text-truncate" style="max-width: 250px;">
                                            <i class="bi bi-info-circle me-1"></i>{{ $keg->keterangan }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi bi-geo-alt text-danger flex-shrink-0" style="margin-top: 2px;" aria-hidden="true"></i>
                                        <span>{{ $keg->tempat_pelaksanaan ?? 'Kabupaten Tanah Laut' }}</span>
                                    </div>
                                </td>
                                <td style="min-width: 155px;">
                                    <div class="text-nowrap whitespace-nowrap d-inline-flex inline-flex align-items-center gap-1.5" style="white-space: nowrap; gap: 0.375rem;">
                                        <i class="bi bi-calendar-event text-primary flex-shrink-0"></i>
                                        <span>{{ $keg->tanggal_pelaksanaan }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary rounded-pill px-2 py-1">{{ $keg->peserta_jumlah }} Orang</span>
                                </td>
                                <td class="text-end fw-bold text-success">
                                    Rp {{ number_format($keg->jumlah_biaya, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    @if ($keg->dokumentasi)
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalFoto{{ $keg->id }}" title="Klik untuk perbesar foto">
                                            <img src="{{ asset($keg->dokumentasi) }}" alt="Dokumentasi" class="rounded border shadow-sm" style="width: 48px; height: 34px; object-fit: cover;">
                                        </a>
                                    @else
                                        <span class="badge bg-light text-muted border">Tanpa Foto</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-2" style="gap: 0.625rem;">
                                        <button type="button" class="btn-aksi-edit" data-bs-toggle="modal" data-bs-target="#modalEditDikpol{{ $keg->id }}" title="Edit Laporan Kegiatan" aria-label="Edit Laporan Kegiatan {{ $keg->nama_kegiatan }}">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" class="btn-aksi-hapus" data-bs-toggle="modal" data-bs-target="#modalHapusDikpol{{ $keg->id }}" title="Hapus Laporan Kegiatan" aria-label="Hapus Laporan Kegiatan {{ $keg->nama_kegiatan }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                    <p class="mb-2 fw-semibold">Belum ada data kegiatan pendidikan politik yang diinput untuk partai ini.</p>
                                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahDikpol">
                                        <i class="bi bi-plus-circle me-1"></i> Input Laporan Kegiatan Pertama Sekarang
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: TAMBAH LAPORAN KEGIATAN BARU (PARPOL)             -->
<!-- ======================================================== -->
<div class="modal fade" id="modalTambahDikpol" tabindex="-1" aria-labelledby="modalTambahDikpolLabel" aria-hidden="true" data-bs-focus="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white p-3 px-4">
                <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="modalTambahDikpolLabel">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Laporan Realisasi Pendidikan Politik
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('dikpol.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-info py-2 px-3 small rounded-3 mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-info-circle-fill fs-5"></i>
                        <span>Laporan ini akan tercatat resmi atas nama <strong>{{ $parpol->nama_partai }} ({{ $parpol->akronim }})</strong> dan langsung muncul pada Portal Publik SIPARPOL Kab. Tanah Laut.</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Nama Agenda Kegiatan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_kegiatan" class="form-control rounded-3" placeholder="Contoh: Pendidikan Politik dan Kaderisasi Pengurus DPC/DPD Tahun 2026" required value="{{ old('nama_kegiatan') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Pemimpin / Ketua Rapat</label>
                            <input type="text" name="pemimpin_rapat" class="form-control rounded-3" placeholder="Nama pemimpin kegiatan" value="{{ old('pemimpin_rapat') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Tempat / Lokasi Pelaksanaan <span class="text-danger">*</span></label>
                            <input type="text" name="tempat_pelaksanaan" class="form-control rounded-3" placeholder="Contoh: Aula Hotel Sinar Pelaihari / Gedung Sekretariat DPC" required value="{{ old('tempat_pelaksanaan') }}">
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
                                <input type="number" name="peserta_jumlah" class="form-control" min="1" placeholder="Contoh: 75" required value="{{ old('peserta_jumlah') }}">
                                <span class="input-group-text bg-light small">Peserta</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Biaya Realisasi (Rp) <small class="text-muted fw-normal">(Opsional)</small></label>
                            @php $oldTambahBiaya = old('jumlah_biaya'); @endphp
                            <div class="rupiah-field-group">
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-bold text-success">Rp</span>
                                    <input type="text" inputmode="numeric" autocomplete="off" class="form-control rupiah-display-input" placeholder="Kosongkan jika tidak ada biaya" value="{{ ($oldTambahBiaya !== null && $oldTambahBiaya !== '') ? number_format((int) $oldTambahBiaya, 0, ',', '.') : '' }}">
                                </div>
                                <input type="hidden" name="jumlah_biaya" class="rupiah-raw-input" value="{{ $oldTambahBiaya }}">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-1.5" style="margin-top: 6px;">
                                    <small class="text-muted" style="font-size: 0.75rem;">Boleh dikosongkan jika kegiatan tanpa biaya</small>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2 py-1 fw-semibold rupiah-terbilang-badge" style="font-size: 0.75rem; display: none;"></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Foto Dokumentasi Kegiatan <small class="text-muted fw-normal">(Opsional, bisa pilih lebih dari 1 foto)</small></label>
                            <input type="file" name="dokumentasi_files[]" class="form-control rounded-3" accept="image/jpeg,image/png,image/jpg,image/webp" multiple>
                            <small class="text-muted" style="font-size: 0.75rem;">Format: JPG, PNG, WEBP (maks 5 MB/foto). Tahan Ctrl/Shift untuk memilih banyak foto.</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Keterangan Tambahan / Ringkasan Agenda</label>
                            <textarea name="keterangan" rows="2" class="form-control rounded-3" placeholder="Contoh: Menghadirkan narasumber dari Bawaslu & Akademisi dengan materi penguatan integritas pemilu...">{{ old('keterangan') }}</textarea>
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
<!-- MODAL: EDIT, HAPUS & PREVIEW FOTO PER KEGIATAN           -->
<!-- ======================================================== -->
@foreach ($dikpols as $keg)
    <!-- Modal Edit Dikpol -->
    <div class="modal fade" id="modalEditDikpol{{ $keg->id }}" tabindex="-1" aria-labelledby="modalEditDikpolLabel{{ $keg->id }}" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-dark text-white p-3 px-4">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="modalEditDikpolLabel{{ $keg->id }}">
                        <i class="bi bi-pencil-square"></i> Perbarui Laporan Pendidikan Politik
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('dikpol.update', $keg->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold small text-dark">Nama Agenda Kegiatan <span class="text-danger">*</span></label>
                                <input type="text" name="nama_kegiatan" class="form-control rounded-3" required value="{{ old('nama_kegiatan', $keg->nama_kegiatan) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Pemimpin / Ketua Rapat</label>
                                <input type="text" name="pemimpin_rapat" class="form-control rounded-3" value="{{ old('pemimpin_rapat', $keg->pemimpin_rapat) }}">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-dark">Tempat / Lokasi Pelaksanaan <span class="text-danger">*</span></label>
                                <input type="text" name="tempat_pelaksanaan" class="form-control rounded-3" required value="{{ old('tempat_pelaksanaan', $keg->tempat_pelaksanaan) }}">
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
                                           value="{{ old('tanggal_pelaksanaan', $keg->tanggal_pelaksanaan_input) }}">
                                </div>
                                <small class="text-muted" style="font-size: 0.75rem;">
                                    <i class="bi bi-clock-history me-1"></i> Tersimpan: {{ $keg->tanggal_pelaksanaan }}
                                </small>
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label fw-bold small text-dark">Waktu Mulai</label>
                                <input type="time" name="waktu_mulai" class="form-control rounded-3" value="{{ old('waktu_mulai', $keg->waktu_mulai) }}">
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label fw-bold small text-dark">Waktu Selesai</label>
                                <input type="time" name="waktu_selesai" class="form-control rounded-3" value="{{ old('waktu_selesai', $keg->waktu_selesai) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Jumlah Peserta (Orang) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-people-fill text-muted"></i></span>
                                    <input type="number" name="peserta_jumlah" class="form-control" min="1" required value="{{ old('peserta_jumlah', $keg->peserta_jumlah) }}">
                                    <span class="input-group-text bg-light small">Peserta</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Biaya Realisasi (Rp) <small class="text-muted fw-normal">(Opsional)</small></label>
                                @php $editBiayaVal = old('jumlah_biaya', $keg->jumlah_biaya); @endphp
                                <div class="rupiah-field-group">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light fw-bold text-success">Rp</span>
                                        <input type="text" inputmode="numeric" autocomplete="off" class="form-control rupiah-display-input" placeholder="Kosongkan jika tidak ada biaya" value="{{ ($editBiayaVal !== null && $editBiayaVal !== '' && (int)$editBiayaVal > 0) ? number_format((int) $editBiayaVal, 0, ',', '.') : '' }}">
                                    </div>
                                    <input type="hidden" name="jumlah_biaya" class="rupiah-raw-input" value="{{ ($editBiayaVal !== null && $editBiayaVal !== '' && (int)$editBiayaVal > 0) ? (int) $editBiayaVal : '' }}">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-1.5" style="margin-top: 6px;">
                                        <small class="text-muted" style="font-size: 0.75rem;">Boleh dikosongkan jika kegiatan tanpa biaya</small>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2 py-1 fw-semibold rupiah-terbilang-badge" style="font-size: 0.75rem; display: none;"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-dark">Tambah / Ganti Foto Dokumentasi <small class="text-muted fw-normal">(Opsional, bisa pilih lebih dari 1 foto)</small></label>
                                @if (!empty($keg->all_dokumentasi))
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2 p-2 bg-light rounded-3 border">
                                        @foreach ($keg->all_dokumentasi as $foto)
                                            <img src="{{ asset($foto) }}" alt="Foto saat ini" class="rounded border" style="width: 56px; height: 42px; object-fit: cover;">
                                        @endforeach
                                        <span class="small text-muted ms-1">{{ count($keg->all_dokumentasi) }} foto tersimpan.</span>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="replace_dokumentasi" value="1" id="replaceDokParpol{{ $keg->id }}">
                                        <label class="form-check-label small text-secondary" for="replaceDokParpol{{ $keg->id }}">Ganti semua foto lama dengan foto yang baru diunggah</label>
                                    </div>
                                @endif
                                <input type="file" name="dokumentasi_files[]" class="form-control rounded-3" accept="image/jpeg,image/png,image/jpg,image/webp" multiple>
                                <small class="text-muted" style="font-size: 0.75rem;">Maksimal 5 MB/foto (JPG, PNG, WEBP).</small>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-dark">Keterangan Tambahan / Ringkasan Agenda</label>
                                <textarea name="keterangan" rows="2" class="form-control rounded-3">{{ old('keterangan', $keg->keterangan) }}</textarea>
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

    <!-- Modal Hapus Dikpol -->
    <div class="modal fade" id="modalHapusDikpol{{ $keg->id }}" tabindex="-1" aria-labelledby="modalHapusDikpolLabel{{ $keg->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-danger text-white p-3 px-4">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="modalHapusDikpolLabel{{ $keg->id }}">
                        <i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Hapus Laporan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <i class="bi bi-trash3 text-danger fs-1 d-block mb-3"></i>
                    <p class="mb-2">Apakah Anda yakin ingin menghapus laporan kegiatan:</p>
                    <h6 class="fw-bold text-dark mb-3">"{{ $keg->nama_kegiatan }}"</h6>
                    <p class="small text-muted mb-0">Tindakan ini tidak dapat dibatalkan. Berkas foto dokumentasi dan catatan anggaran sebesar <strong>Rp {{ number_format($keg->jumlah_biaya, 0, ',', '.') }}</strong> akan dihapus permanen dari sistem.</p>
                </div>
                <div class="modal-footer bg-light p-3 justify-content-center">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('dikpol.destroy', $keg->id) }}" method="POST">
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

    <!-- Modal Preview Foto Dokumentasi -->
    @if ($keg->dokumentasi)
        <div class="modal fade" id="modalFoto{{ $keg->id }}" tabindex="-1" aria-labelledby="modalFotoLabel{{ $keg->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-dark text-white p-3 px-4">
                        <h6 class="modal-title fw-bold" id="modalFotoLabel{{ $keg->id }}">
                            <i class="bi bi-image me-1"></i> {{ $keg->nama_kegiatan }}
                        </h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0 text-center bg-black">
                        <img src="{{ asset($keg->dokumentasi) }}" alt="{{ $keg->nama_kegiatan }}" class="img-fluid" style="max-height: 75vh; object-fit: contain;">
                    </div>
                    <div class="modal-footer bg-light p-2 px-3 d-flex justify-content-between align-items-center">
                        <span class="small text-muted">
                            <i class="bi bi-geo-alt me-1"></i>{{ $keg->tempat_pelaksanaan }} &bull; <i class="bi bi-calendar-event me-1"></i>{{ $keg->tanggal_pelaksanaan }}
                        </span>
                        <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

<!-- ======================================================== -->
<!-- MODAL: EDIT VISI & MISI RESMI PARTAI                     -->
<!-- ======================================================== -->
<div class="modal fade" id="modalEditVisiMisi" tabindex="-1" aria-labelledby="modalEditVisiMisiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white p-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square text-warning fs-5"></i>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalEditVisiMisiLabel">Perbarui Visi &amp; Misi Resmi Partai</h5>
                        <small class="text-white-50">{{ $parpol->nama_partai }} ({{ $parpol->akronim }})</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('parpol.updateVisiMisi') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="parpol_id" value="{{ $parpol->id }}">
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 rounded-3 small mb-3 d-flex align-items-start gap-2">
                        <i class="bi bi-info-circle-fill text-primary fs-5 mt-1"></i>
                        <div>
                            Narasi Visi &amp; Misi yang Anda perbarui di sini akan langsung disinkronkan dan ditampilkan pada portal publik SIPARPOL Bakesbangpol Kabupaten Tanah Laut.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="visiInput" class="form-label fw-bold text-dark fs-5">
                            <i class="bi bi-eye-fill text-primary me-1"></i> Narasi Visi Partai
                        </label>
                        <textarea name="visi" id="visiInput" rows="6" class="form-control rounded-3 p-3" style="font-size: 1.1rem; line-height: 1.75; color: #0f172a;" placeholder="Tuliskan visi resmi partai...">{{ old('visi', $parpol->visi) }}</textarea>
                        <div class="form-text fs-6">Jelaskan cita-cita besar dan arah perjuangan partai politik Anda.</div>
                    </div>

                    <div class="mb-3">
                        <label for="misiInput" class="form-label fw-bold text-dark fs-5">
                            <i class="bi bi-list-check text-success me-1"></i> Narasi Misi Partai
                        </label>
                        <textarea name="misi" id="misiInput" rows="10" class="form-control rounded-3 p-3" style="font-size: 1.1rem; line-height: 1.75; color: #0f172a;" placeholder="Tuliskan misi dan agenda aksi strategis partai...">{{ old('misi', $parpol->misi) }}</textarea>
                        <div class="form-text fs-6">Gunakan penomoran (1, 2, 3...) atau baris baru untuk memudahkan pembacaan di portal publik.</div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Visi &amp; Misi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
