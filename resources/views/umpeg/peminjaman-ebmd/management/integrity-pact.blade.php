@extends('umpeg.peminjaman-ebmd.management.layout')

@section('title', 'Pakta Integritas ASN')
@section('heading', 'Pakta Integritas ASN')

@section('header-actions')
    <button class="btn btn-primary no-print" type="button" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak / Simpan PDF</button>
@endsection

@push('styles')
    <style>
        .document { max-width:900px; margin:0 auto; color:#111; font-family:"Times New Roman",serif; font-size:12pt; line-height:1.55; }
        .document h2,.document h3 { font-family:"Times New Roman",serif; color:#111; }
        .document th,.document td { border:1px solid #222 !important; color:#111; font-size:10pt; padding:6px; }
        .signature-grid { display:grid; grid-template-columns:1fr 1fr; gap:40px; margin-top:60px; text-align:center; }
        @media print {
            @page { size:A4 portrait; margin:18mm; }
            .document { max-width:none; font-size:11pt; }
            .document h2 { font-size:15pt; }
            .document table { page-break-inside:auto; }
            .document tr { page-break-inside:avoid; page-break-after:auto; }
            .signature-grid { break-inside:avoid; }
        }
    </style>
@endpush

@section('content')
    <article class="panel document">
        <header class="text-center border-bottom border-dark pb-3 mb-4">
            <div class="fw-bold">PEMERINTAH KABUPATEN TANAH LAUT</div>
            <div class="fw-bold">BADAN KESATUAN BANGSA DAN POLITIK</div>
            <h2 class="fw-bold text-decoration-underline mt-4 mb-1">PAKTA INTEGRITAS</h2>
            <div>PEGAWAI APARATUR SIPIL NEGARA</div>
        </header>

        <p>Saya yang bertanda tangan di bawah ini:</p>
        <table class="table table-borderless w-auto mb-4">
            <tbody>
                <tr><td style="border:0!important">Nama</td><td style="border:0!important">:</td><td style="border:0!important"><strong>{{ $employee->name }}</strong></td></tr>
                <tr><td style="border:0!important">NIP / Nomor Pegawai</td><td style="border:0!important">:</td><td style="border:0!important">{{ $employee->employee_number ?: '........................................' }}</td></tr>
                <tr><td style="border:0!important">Jabatan</td><td style="border:0!important">:</td><td style="border:0!important">{{ $employee->position ?: '........................................' }}</td></tr>
                <tr><td style="border:0!important">Unit Kerja</td><td style="border:0!important">:</td><td style="border:0!important">Badan Kesatuan Bangsa dan Politik Kabupaten Tanah Laut</td></tr>
            </tbody>
        </table>

        <p>Dengan ini menyatakan komitmen untuk:</p>
        <ol>
            <li>Melaksanakan tugas dan tanggung jawab kedinasan dengan jujur, tertib, cermat, dan bertanggung jawab.</li>
            <li>Menggunakan Barang Milik Daerah yang dipercayakan kepada saya hanya untuk kepentingan kedinasan dan sesuai ketentuan yang berlaku.</li>
            <li>Menjaga, merawat, dan mengamankan barang yang menjadi tanggung jawab saya serta tidak memindahtangankan atau menggunakan di luar kewenangan.</li>
            <li>Segera melaporkan kehilangan, kerusakan, perubahan kondisi, atau ketidaksesuaian data barang kepada atasan/pengelola barang.</li>
            <li>Bersedia mengikuti pemeriksaan inventaris dan melakukan serah terima apabila terjadi mutasi, pergantian tugas, atau berakhirnya penggunaan barang.</li>
            <li>Memberikan keterangan yang benar mengenai keberadaan dan kondisi barang yang tercantum dalam daftar di bawah ini.</li>
        </ol>

        <h3 class="h6 fw-bold mt-4">Daftar Barang dalam Tanggung Jawab</h3>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead><tr><th>No.</th><th>Kode / Register</th><th>Nama Barang</th><th>Merk / Tipe</th><th>Ruangan / Lokasi</th><th>Kondisi</th><th>Sejak</th></tr></thead>
                <tbody>
                @forelse ($responsibilities as $index => $responsibility)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $responsibility->asset->asset_code ?: '—' }}<br>{{ $responsibility->asset->register_number ?: '' }}</td>
                        <td>{{ $responsibility->asset->name }}</td>
                        <td>{{ $responsibility->asset->brand ?: '—' }}</td>
                        <td>{{ $responsibility->asset->room?->name ?: ($responsibility->asset->location ?: '—') }}</td>
                        <td>{{ $responsibility->asset->condition_status ?: '—' }}</td>
                        <td>{{ $responsibility->assigned_at->format('d-m-Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center">Belum ada barang yang ditetapkan sebagai tanggung jawab pegawai ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <p class="mt-4">Pakta integritas ini dibuat dengan sebenar-benarnya untuk dilaksanakan dengan penuh tanggung jawab. Dokumen ini perlu diperiksa dan disesuaikan dengan format resmi instansi sebelum ditandatangani.</p>
        <p class="text-end mt-4">Pelaihari, {{ $issuedAt->translatedFormat('d F Y') }}</p>
        <div class="signature-grid">
            <div>
                <div>Mengetahui,</div>
                <div>Atasan Langsung</div>
                <div style="height:85px"></div>
                <div>(................................................)</div>
                <div>NIP. ..........................................</div>
            </div>
            <div>
                <div>Yang membuat pernyataan,</div>
                <div>Pegawai ASN</div>
                <div style="height:85px"></div>
                <div><strong>{{ $employee->name }}</strong></div>
                <div>NIP. {{ $employee->employee_number ?: '..........................................' }}</div>
            </div>
        </div>
    </article>
@endsection
