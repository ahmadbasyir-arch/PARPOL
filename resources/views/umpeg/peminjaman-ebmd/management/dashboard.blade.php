@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'Dashboard')
@section('heading', 'Dashboard Pengelolaan E-BMD')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><div class="stat-card"><i class="bi bi-box-seam fs-4 text-primary"></i><h3 class="fw-bold mt-3 mb-0">{{ number_format($assetCount) }}</h3><div class="muted">Barang terdaftar</div></div></div>
        <div class="col-6 col-xl-3"><div class="stat-card"><i class="bi bi-people fs-4 text-primary"></i><h3 class="fw-bold mt-3 mb-0">{{ number_format($employeeCount) }}</h3><div class="muted">Pegawai terdaftar</div></div></div>
        <div class="col-6 col-xl-3"><div class="stat-card"><i class="bi bi-building fs-4 text-primary"></i><h3 class="fw-bold mt-3 mb-0">{{ number_format($roomCount) }}</h3><div class="muted">Ruangan terdaftar</div></div></div>
        <div class="col-6 col-xl-3"><div class="stat-card"><i class="bi bi-person-check fs-4 text-primary"></i><h3 class="fw-bold mt-3 mb-0">{{ number_format($placementCount) }}</h3><div class="muted">Barang ditempatkan</div></div></div>
    </div>

    <section class="panel mb-4">
        <h2 class="panel-title">Kelola Data E-BMD</h2>
        <p class="muted">Kelola inventaris dan data ASN, tetapkan penanggung jawab serta ruangan, lalu buat Pakta Integritas, KIR, dan laporan.</p>
        <div class="row g-3">
            <div class="col-sm-6 col-xl-4"><a class="btn btn-outline-primary w-100 py-3" href="{{ route('umpeg.management.assets') }}"><i class="bi bi-box-seam me-2"></i>Data Barang ({{ number_format($activeAssetCount) }} aktif)</a></div>
            <div class="col-sm-6 col-xl-4"><a class="btn btn-outline-primary w-100 py-3" href="{{ route('umpeg.management.employees') }}"><i class="bi bi-people me-2"></i>Data Pegawai</a></div>
            <div class="col-sm-6 col-xl-4"><a class="btn btn-outline-primary w-100 py-3" href="{{ route('umpeg.management.placements') }}"><i class="bi bi-person-check me-2"></i>Penempatan Barang</a></div>
            <div class="col-sm-6 col-xl-4"><a class="btn btn-outline-primary w-100 py-3" href="{{ route('umpeg.management.integrity-pacts') }}"><i class="bi bi-pen me-2"></i>Pakta Integritas ASN</a></div>
            <div class="col-sm-6 col-xl-4"><a class="btn btn-outline-primary w-100 py-3" href="{{ route('umpeg.management.rooms') }}"><i class="bi bi-building me-2"></i>Data Ruangan</a></div>
            <div class="col-sm-6 col-xl-4"><a class="btn btn-outline-primary w-100 py-3" href="{{ route('umpeg.management.kir') }}"><i class="bi bi-clipboard2-check me-2"></i>KIR / Cek Barang per Ruangan</a></div>
            <div class="col-sm-6 col-xl-4"><a class="btn btn-outline-primary w-100 py-3" href="{{ route('umpeg.management.reports') }}"><i class="bi bi-file-bar-graph me-2"></i>Laporan Inventaris</a></div>
        </div>
    </section>

    <section class="panel mb-4">
        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
            <h2 class="panel-title mb-0">Riwayat Aktivitas Terbaru</h2>
            <a href="{{ route('umpeg.management.activities') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
        </div>
        @forelse ($latestActivities as $activity)
            <div class="d-flex justify-content-between gap-3 border-bottom py-2">
                <div>
                    <div class="fw-semibold">{{ $activity->description }}</div>
                    <div class="muted">{{ $activity->user?->name ?? 'Pengguna tidak diketahui' }}</div>
                </div>
                <time class="muted text-nowrap" datetime="{{ $activity->created_at->toIso8601String() }}">{{ $activity->created_at->format('d/m/Y H:i') }}</time>
            </div>
        @empty
            <p class="muted mb-0">Belum ada aktivitas yang tercatat.</p>
        @endforelse
    </section>

    <section class="panel">
        <h2 class="panel-title">Catatan</h2>
        <p class="muted mb-0">Data barang KIB-B dapat ditautkan ke ASN penanggung jawab dan ruangan. Penempatan yang berubah akan tercatat di riwayat aktivitas.</p>
    </section>
@endsection
