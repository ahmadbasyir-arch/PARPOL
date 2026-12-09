<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Pemberitahuan - {{ $persiapan->sekolah_tujuan }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000000;
            background: #ffffff;
            font-size: 11.5pt;
            padding: 30px;
            line-height: 1.55;
        }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            @page { size: A4 portrait; margin: 1.8cm 2cm; }
        }
        .kop-surat {
            border-bottom: 3px double #000000;
            padding-bottom: 10px;
            margin-bottom: 18px;
            text-align: center;
        }
        .kop-instansi { font-size: 13pt; font-weight: bold; text-transform: uppercase; line-height: 1.2; }
        .kop-badan { font-size: 15pt; font-weight: bold; text-transform: uppercase; line-height: 1.2; }
        .kop-bidang { font-size: 11pt; font-weight: bold; text-transform: uppercase; }
        .kop-alamat { font-size: 9.5pt; font-style: italic; }

        .meta-table {
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 1px 4px;
            vertical-align: top;
        }
        .jadwal-table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0 16px 28px;
            width: calc(100% - 28px);
        }
        .jadwal-table td {
            padding: 3px 6px;
            vertical-align: top;
        }
        .sign-area {
            margin-top: 32px;
            display: flex;
            justify-content: flex-end;
        }
        .sign-box {
            width: 330px;
            text-align: left;
            line-height: 1.45;
        }
        .whitespace-pre {
            white-space: pre-line;
        }
    </style>
</head>
<body>

    <div class="no-print mb-3 d-flex justify-content-between align-items-center bg-light p-3 rounded-3 border">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('wasbang.index', ['#persiapan-berangkat']) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Portal Wasbang
            </a>
            <a href="{{ route('wasbang.persiapan.cetak_sppd', $persiapan->id) }}" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-file-earmark-ruled me-1"></i> Buka Lembar SPPD
            </a>
        </div>
        <button onclick="window.print()" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF (Surat Pemberitahuan)
        </button>
    </div>

    <!-- Kop Surat Resmi -->
    <div class="kop-surat">
        <div class="kop-instansi">PEMERINTAH KABUPATEN TANAH LAUT</div>
        <div class="kop-badan">BADAN KESATUAN BANGSA DAN POLITIK</div>
        <div class="kop-bidang">BIDANG BINA IDEOLOGI, WAWASAN KEBANGSAAN DAN KARAKTER BANGSA</div>
        <div class="kop-alamat">
            Jalan A. Yani, Kompleks Perkantoran Gagas, Pelaihari, Kabupaten Tanah Laut, Kalimantan Selatan 70814
        </div>
    </div>

    <!-- Kepala Surat (Tanggal, Nomor, Tujuan) -->
    <div class="row mb-4">
        <div class="col-7">
            <table class="meta-table">
                <tr>
                    <td style="width: 85px;">Nomor</td>
                    <td style="width: 12px;">:</td>
                    <td><strong>{{ $persiapan->nomor_surat_pemberitahuan }}</strong></td>
                </tr>
                <tr>
                    <td>Sifat</td>
                    <td>:</td>
                    <td>Penting / Segera</td>
                </tr>
                <tr>
                    <td>Lampiran</td>
                    <td>:</td>
                    <td>1 (Satu) Berkas SPPD</td>
                </tr>
                <tr>
                    <td>Hal</td>
                    <td>:</td>
                    <td><strong>Pemberitahuan Pelaksanaan {{ $persiapan->jenis_kegiatan }}</strong></td>
                </tr>
            </table>
        </div>
        <div class="col-5">
            <div class="mb-2">Pelaihari, {{ $persiapan->tanggal_surat_formatted }}</div>
            <div>Kepada Yth.</div>
            <div><strong>{{ $persiapan->kepada_yth }}</strong></div>
            <div><strong>{{ $persiapan->sekolah_tujuan }}</strong></div>
            @if($persiapan->alamat_tujuan)
                <div>di - {{ $persiapan->alamat_tujuan }}</div>
            @else
                <div>di - Tempat</div>
            @endif
        </div>
    </div>

    <!-- Isi Surat Pemberitahuan -->
    <p style="text-align: justify;">
        Dengan hormat,
    </p>
    <p style="text-align: justify; text-indent: 32px;">
        Dalam rangka pelaksanaan program kerja Bidang Bina Ideologi, Wawasan Kebangsaan, dan Karakter Bangsa pada Badan Kesatuan Bangsa dan Politik Kabupaten Tanah Laut Tahun Anggaran {{ date('Y') }}, bersama ini kami memberitahukan bahwa Tim Bakesbangpol Kabupaten Tanah Laut akan melaksanakan kunjungan kerja ke <strong>{{ $persiapan->sekolah_tujuan }}</strong> dengan maksud: <em>{{ $persiapan->maksud_perjalanan }}</em>
    </p>

    <p class="mb-1" style="text-indent: 32px;">
        Adapun jadwal pelaksanaan kunjungan kegiatan tersebut direncanakan pada:
    </p>

    <table class="jadwal-table">
        <tr>
            <td style="width: 170px;">Hari / Tanggal</td>
            <td style="width: 15px;">:</td>
            <td><strong>{{ $persiapan->tanggal_berangkat_formatted }}</strong>@if($persiapan->tanggal_kembali && $persiapan->tanggal_kembali->ne($persiapan->tanggal_berangkat)) s.d. {{ $persiapan->tanggal_kembali_formatted }}@endif</td>
        </tr>
        <tr>
            <td>Waktu Pelaksanaan</td>
            <td>:</td>
            <td><strong>{{ $persiapan->waktu_kunjungan ?? '08:30 WITA s.d. Selesai' }}</strong></td>
        </tr>
        <tr>
            <td>Tempat / Lokasi</td>
            <td>:</td>
            <td>{{ $persiapan->sekolah_tujuan }} @if($persiapan->alamat_tujuan)({{ $persiapan->alamat_tujuan }})@endif</td>
        </tr>
        <tr>
            <td>Sasaran Peserta</td>
            <td>:</td>
            <td>{{ $persiapan->perkiraan_peserta ?? 'Siswa-Siswi SMA/SMK/MA Sederajat' }}</td>
        </tr>
        <tr>
            <td>Dasar Perjalanan Dinas</td>
            <td>:</td>
            <td>SPPD Nomor: {{ $persiapan->nomor_sppd }}</td>
        </tr>
    </table>

    @if($persiapan->catatan_persiapan)
        <p style="text-align: justify; text-indent: 32px;">
            Sehubungan dengan hal tersebut, kami mohon kesediaan Bapak/Ibu Kepala Sekolah/Pimpinan beserta jajaran untuk memfasilitasi kegiatan dimaksud dengan catatan persiapan: {{ $persiapan->catatan_persiapan }}
        </p>
    @endif

    <div class="mb-3" style="margin-left: 32px;">
        <div class="fw-semibold mb-1">Tim Petugas Bakesbangpol yang Hadir:</div>
        <div class="whitespace-pre small">{{ $persiapan->petugas_berangkat }}</div>
    </div>

    <p style="text-align: justify; text-indent: 32px;">
        Demikian surat pemberitahuan ini disampaikan sebagai bahan koordinasi dan persiapan. Atas perhatian serta kerja sama Bapak/Ibu, kami ucapkan terima kasih.
    </p>

    <!-- Blok Tanda Tangan -->
    <div class="sign-area">
        <div class="sign-box">
            <strong>a.n. Kepala Badan Kesatuan Bangsa dan Politik</strong><br>
            Kepala Bidang Bina Ideologi, Wawasan Kebangsaan,<br>
            dan Karakter Bangsa,
            <div style="height: 68px;"></div>
            <strong style="text-decoration: underline;">Auranti Muraya Purihaningrum, S.STP.</strong><br>
            NIP. 198605022004122001
        </div>
    </div>

    <!-- Tembusan -->
    <div class="mt-4 pt-2" style="font-size: 10pt;">
        <strong>Tembusan disampaikan kepada Yth:</strong>
        <ol class="mb-0 ps-3">
            <li>Bapak Kepala Badan Kesatuan Bangsa dan Politik Kabupaten Tanah Laut (sebagai laporan);</li>
            <li>Kepala Cabang Dinas Pendidikan Wilayah Provinsi Kalimantan Selatan (jika diperlukan);</li>
            <li>Arsip Bidang Wasbang Bakesbangpol Kabupaten Tanah Laut.</li>
        </ol>
    </div>

</body>
</html>
