@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'Dashboard')
@section('heading', 'Dashboard Peminjaman EBMD')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><div class="stat-card"><i class="bi bi-box-seam fs-4 text-primary"></i><h3 class="fw-bold mt-3 mb-0">{{ number_format($assetCount) }}</h3><div class="muted">Barang terdaftar</div></div></div>
        <div class="col-6 col-xl-3"><div class="stat-card"><i class="bi bi-people fs-4 text-primary"></i><h3 class="fw-bold mt-3 mb-0">{{ number_format($employeeCount) }}</h3><div class="muted">Pegawai terdaftar</div></div></div>
        <div class="col-6 col-xl-3"><div class="stat-card"><i class="bi bi-building fs-4 text-primary"></i><h3 class="fw-bold mt-3 mb-0">{{ number_format($roomCount) }}</h3><div class="muted">Ruangan terdaftar</div></div></div>
        <div class="col-6 col-xl-3"><div class="stat-card"><i class="bi bi-arrow-left-right fs-4 text-primary"></i><h3 class="fw-bold mt-3 mb-0">{{ number_format($activeLoanCount) }}</h3><div class="muted">Peminjaman aktif</div></div></div>
    </div>

    <section class="panel mb-4">
        <h2 class="panel-title">Kelola Data E-BMD</h2>
        <p class="muted">Pilih menu untuk mengelola inventaris, pegawai, ruangan, transaksi, dokumen, atau mencetak laporan.</p>
        <div class="row g-3">
            <div class="col-sm-6 col-xl-4"><a class="btn btn-outline-primary w-100 py-3" href="{{ route('umpeg.management.assets') }}"><i class="bi bi-box-seam me-2"></i>Data Barang ({{ number_format($activeAssetCount) }} aktif)</a></div>
            <div class="col-sm-6 col-xl-4"><a class="btn btn-outline-primary w-100 py-3" href="{{ route('umpeg.management.employees') }}"><i class="bi bi-people me-2"></i>Data Pegawai</a></div>
            <div class="col-sm-6 col-xl-4"><a class="btn btn-outline-primary w-100 py-3" href="{{ route('umpeg.management.rooms') }}"><i class="bi bi-building me-2"></i>Data Ruangan</a></div>
            <div class="col-sm-6 col-xl-4"><a class="btn btn-outline-primary w-100 py-3" href="{{ route('umpeg.management.loans') }}"><i class="bi bi-arrow-left-right me-2"></i>Transaksi Peminjaman ({{ number_format($loanCount) }})</a></div>
            <div class="col-sm-6 col-xl-4"><a class="btn btn-outline-primary w-100 py-3" href="{{ route('umpeg.management.documents') }}"><i class="bi bi-file-earmark-text me-2"></i>Dokumen ({{ number_format($documentCount) }})</a></div>
            <div class="col-sm-6 col-xl-4"><a class="btn btn-outline-primary w-100 py-3" href="{{ route('umpeg.management.reports') }}"><i class="bi bi-file-bar-graph me-2"></i>Laporan Peminjaman</a></div>
        </div>
    </section>

    <section class="panel">
        <h2 class="panel-title">Catatan</h2>
        <p class="muted mb-0">Data barang diimpor dari KIB-B Tahun 2025. Pegawai dan ruangan dapat ditambahkan dari menu masing-masing. Peminjaman dicatat oleh Admin atas nama pegawai dan barang hanya dapat dipinjam jika tidak sedang memiliki transaksi aktif.</p>
    </section>
@endsection
