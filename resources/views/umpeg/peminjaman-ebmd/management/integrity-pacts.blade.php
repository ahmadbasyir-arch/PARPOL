@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'Pakta Integritas ASN')
@section('heading', 'Pembuatan Pakta Integritas ASN')

@section('content')
    <section class="panel">
        <h2 class="panel-title">Pilih Pegawai ASN</h2>
        <p class="muted">Pakta akan mencantumkan barang yang telah ditetapkan pada kolom Tanggung Jawab di Data Pegawai. Pilih pegawai untuk meninjau dan mencetak dokumen.</p>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Barang tanggung jawab</th><th>Dokumen</th></tr></thead>
                <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td>{{ $employee->employee_number ?: '—' }}</td>
                        <td>{{ $employee->name }}</td>
                        <td>{{ $employee->position ?: '—' }}</td>
                        <td>{{ number_format($employee->asset_responsibilities_count) }}</td>
                        <td><a class="btn btn-sm btn-primary" href="{{ route('umpeg.management.integrity-pacts.show', $employee) }}" target="_blank"><i class="bi bi-file-earmark-text me-1"></i>Buat / cetak pakta</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data pegawai aktif.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="alert alert-info mb-0 small">
            Pastikan data pegawai dan daftar barang tanggung jawab sudah benar sebelum dokumen ditandatangani. Dokumen ini merupakan draf yang dapat dicetak atau disimpan sebagai PDF melalui dialog cetak browser; sesuaikan redaksi dengan format resmi instansi.
        </div>
    </section>
@endsection
