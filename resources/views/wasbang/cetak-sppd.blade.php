<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPPD - {{ $persiapan->sekolah_tujuan }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000000;
            background: #ffffff;
            font-size: 11pt;
            padding: 25px;
        }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            @page { size: A4 portrait; margin: 1.5cm 1.8cm; }
            .page-break { page-break-before: always; }
        }
        .kop-surat {
            border-bottom: 3px double #000000;
            padding-bottom: 10px;
            margin-bottom: 16px;
            text-align: center;
        }
        .kop-instansi { font-size: 12.5pt; font-weight: bold; text-transform: uppercase; line-height: 1.2; }
        .kop-badan { font-size: 14.5pt; font-weight: bold; text-transform: uppercase; line-height: 1.2; }
        .kop-bidang { font-size: 11pt; font-weight: bold; text-transform: uppercase; }
        .kop-alamat { font-size: 9.5pt; font-style: italic; }

        .sppd-title {
            text-align: center;
            font-weight: bold;
            font-size: 12.5pt;
            text-decoration: underline;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .sppd-number {
            text-align: center;
            font-size: 10.5pt;
            margin-bottom: 14px;
        }
        .table-sppd {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5pt;
        }
        .table-sppd th, .table-sppd td {
            border: 1px solid #000000;
            padding: 6px 9px;
            vertical-align: top;
        }
        .table-sppd .col-no {
            width: 5%;
            text-align: center;
            font-weight: bold;
        }
        .table-sppd .col-label {
            width: 38%;
        }
        .table-sppd .col-val {
            width: 57%;
        }
        .table-visum {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
            margin-top: 10px;
        }
        .table-visum td {
            border: 1px solid #000000;
            padding: 8px 10px;
            width: 50%;
            vertical-align: top;
            height: 115px;
        }
        .sign-box {
            margin-top: 22px;
            display: flex;
            justify-content: flex-end;
        }
        .sign-inner {
            width: 310px;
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
            <a href="{{ route('wasbang.persiapan.cetak_pemberitahuan', $persiapan->id) }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-envelope-paper me-1"></i> Buka Surat Pemberitahuan ke Sekolah
            </a>
        </div>
        <button onclick="window.print()" class="btn btn-danger btn-sm px-4 fw-bold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF (SPPD)
        </button>
    </div>

    <!-- HALAMAN I: LEMBAR UTAMA SPPD -->
    <div class="kop-surat">
        <div class="kop-instansi">PEMERINTAH KABUPATEN TANAH LAUT</div>
        <div class="kop-badan">BADAN KESATUAN BANGSA DAN POLITIK</div>
        <div class="kop-bidang">BIDANG BINA IDEOLOGI, WAWASAN KEBANGSAAN DAN KARAKTER BANGSA</div>
        <div class="kop-alamat">
            Jalan A. Yani, Kompleks Perkantoran Gagas, Pelaihari, Kabupaten Tanah Laut, Kalimantan Selatan 70814
        </div>
    </div>

    <div class="d-flex justify-content-end mb-2" style="font-size: 10pt;">
        <table style="border-collapse: collapse;">
            <tr>
                <td style="width: 115px;">Lembar ke</td>
                <td>: I (Kesatu)</td>
            </tr>
            <tr>
                <td>Kode No.</td>
                <td>: WASBANG / PASKIBRAKA</td>
            </tr>
            <tr>
                <td>Nomor SPPD</td>
                <td>: <strong>{{ $persiapan->nomor_sppd }}</strong></td>
            </tr>
        </table>
    </div>

    <div class="sppd-title">SURAT PERINTAH PERJALANAN DINAS (SPPD)</div>
    <div class="sppd-number">Tanggal Dikeluarkan: {{ $persiapan->tanggal_surat_formatted }}</div>

    <table class="table-sppd">
        <tbody>
            <tr>
                <td class="col-no">1.</td>
                <td class="col-label">Pejabat Pembuat Komitmen / Pejabat yang Memberi Perintah</td>
                <td class="col-val"><strong>{{ $persiapan->pejabat_pemberi_perintah }}</strong></td>
            </tr>
            <tr>
                <td class="col-no">2.</td>
                <td class="col-label">Nama / NIP Pegawai &amp; Tim yang Diperintahkan</td>
                <td class="col-val whitespace-pre"><strong>{{ $persiapan->petugas_berangkat }}</strong></td>
            </tr>
            <tr>
                <td class="col-no">3.</td>
                <td class="col-label">
                    a. Jenis / Kategori Kegiatan<br>
                    b. Sasaran Peserta / Instansi<br>
                    c. Tingkat Biaya Perjalanan Dinas
                </td>
                <td class="col-val">
                    a. {{ $persiapan->jenis_kegiatan }}<br>
                    b. {{ $persiapan->perkiraan_peserta ?? 'Siswa-Siswi SMA/SMK/MA Sederajat' }}<br>
                    c. Standar Biaya Perjalanan Dinas Daerah Kab. Tanah Laut
                </td>
            </tr>
            <tr>
                <td class="col-no">4.</td>
                <td class="col-label">Maksud Perjalanan Dinas</td>
                <td class="col-val">{{ $persiapan->maksud_perjalanan }}</td>
            </tr>
            <tr>
                <td class="col-no">5.</td>
                <td class="col-label">Alat Angkut yang Dipergunakan</td>
                <td class="col-val">{{ $persiapan->alat_angkut }}</td>
            </tr>
            <tr>
                <td class="col-no">6.</td>
                <td class="col-label">
                    a. Tempat Berangkat<br>
                    b. Tempat Tujuan (Sekolah / Lokasi)
                </td>
                <td class="col-val">
                    a. {{ $persiapan->tempat_berangkat }}<br>
                    b. <strong>{{ $persiapan->sekolah_tujuan }}</strong>@if($persiapan->alamat_tujuan) ({{ $persiapan->alamat_tujuan }})@endif
                </td>
            </tr>
            <tr>
                <td class="col-no">7.</td>
                <td class="col-label">
                    a. Lamanya Perjalanan Dinas<br>
                    b. Tanggal Berangkat<br>
                    c. Tanggal Harus Kembali
                </td>
                <td class="col-val">
                    a. {{ $persiapan->lama_hari }} ({{ $persiapan->lama_hari === 1 ? 'Satu' : $persiapan->lama_hari }}) Hari<br>
                    b. <strong>{{ $persiapan->tanggal_berangkat_formatted }}</strong>@if($persiapan->waktu_kunjungan) ({{ $persiapan->waktu_kunjungan }})@endif<br>
                    c. {{ $persiapan->tanggal_kembali_formatted }}
                </td>
            </tr>
            <tr>
                <td class="col-no">8.</td>
                <td class="col-label">Pembebanan Anggaran (Instansi / Mata Anggaran)</td>
                <td class="col-val">{{ $persiapan->mata_anggaran ?? 'DPA Bakesbangpol Kab. Tanah Laut Tahun Anggaran ' . date('Y') }}</td>
            </tr>
            <tr>
                <td class="col-no">9.</td>
                <td class="col-label">Keterangan / Dasar Surat Pemberitahuan</td>
                <td class="col-val">
                    Surat Pemberitahuan ke Sekolah Nomor: <strong>{{ $persiapan->nomor_surat_pemberitahuan }}</strong><br>
                    @if($persiapan->catatan_persiapan)
                        <span class="small">{{ $persiapan->catatan_persiapan }}</span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <div class="sign-box">
        <div class="sign-inner">
            Dikeluarkan di : Pelaihari<br>
            Pada Tanggal : {{ $persiapan->tanggal_surat_formatted }}<br>
            <strong>Kepala Badan Kesatuan Bangsa dan Politik<br>Kabupaten Tanah Laut,</strong>
            <div style="height: 62px;"></div>
            <strong style="text-decoration: underline;">H. Bambang Kusdariman, S.I.P., M.Si.</strong><br>
            NIP. 19680818 199010 1 003
        </div>
    </div>

    <!-- HALAMAN II: LEMBAR VISUM / PENGESAHAN TIBA DI SEKOLAH TUJUAN -->
    <div class="page-break"></div>
    <div class="sppd-title mb-3">LEMBAR CATATAN PERJALANAN DINAS (VISUM SEKOLAH TUJUAN)</div>
    <table class="table-visum">
        <tbody>
            <tr>
                <td>
                    <strong>I. Berangkat dari :</strong> {{ $persiapan->tempat_berangkat }}<br>
                    <strong>Ke :</strong> {{ $persiapan->sekolah_tujuan }}<br>
                    <strong>Pada Tanggal :</strong> {{ $persiapan->tanggal_berangkat_formatted }}<br><br>
                    <em>Kepala Bidang Wasbang,</em>
                    <div style="height: 45px;"></div>
                    <strong><u>Auranti Muraya Purihaningrum, S.STP.</u></strong><br>
                    NIP. 198605022004122001
                </td>
                <td>
                    <strong>II. Tiba di :</strong> {{ $persiapan->sekolah_tujuan }}<br>
                    <strong>Pada Tanggal :</strong> {{ $persiapan->tanggal_berangkat_formatted }}<br>
                    <strong>Kepala Sekolah / Pimpinan :</strong><br><br>
                    <div style="height: 45px;"></div>
                    ( .................................................... )<br>
                    NIP / Stempel Sekolah
                </td>
            </tr>
            <tr>
                <td>
                    <strong>III. Berangkat dari :</strong> {{ $persiapan->sekolah_tujuan }}<br>
                    <strong>Menuju ke :</strong> {{ $persiapan->tempat_berangkat }}<br>
                    <strong>Pada Tanggal :</strong> {{ $persiapan->tanggal_kembali_formatted }}<br><br>
                    <strong>Kepala Sekolah / Pimpinan :</strong>
                    <div style="height: 45px;"></div>
                    ( .................................................... )<br>
                    NIP / Stempel Sekolah
                </td>
                <td>
                    <strong>IV. Tiba kembali di :</strong> {{ $persiapan->tempat_berangkat }}<br>
                    <strong>Pada Tanggal :</strong> {{ $persiapan->tanggal_kembali_formatted }}<br>
                    Telah diperiksa bahwa perjalanan dinas tersebut di atas benar dilaksanakan atas perintahnya dan semata-mata untuk kepentingan dinas.<br>
                    <div style="height: 30px;"></div>
                    <strong><u>H. Bambang Kusdariman, S.I.P., M.Si.</u></strong><br>
                    NIP. 19680818 199010 1 003
                </td>
            </tr>
        </tbody>
    </table>

</body>
</html>
