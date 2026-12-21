@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'Riwayat Aktivitas')
@section('heading', 'Riwayat Aktivitas Pengelolaan')

@section('content')
    <section class="panel">
        <p class="muted">Catatan perubahan data, penempatan barang, serta pembuatan dan pemeriksaan dokumen.</p>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activities as $activity)
                        <tr>
                            <td class="text-nowrap">{{ $activity->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>{{ $activity->user?->name ?? 'Pengguna tidak diketahui' }}</td>
                            <td>{{ $activity->description }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada aktivitas yang tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $activities->links() }}
    </section>
@endsection
