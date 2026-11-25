<?php
/**
 * Update activity_diagram_rinci_per_role.svg with 4 columns (21 diagrams)
 */

$orig_svg = file_get_contents('public/images/activity_diagram_rinci_per_role.svg');

// Parse SVG or append the new elements
// The original SVG had viewBox="0 0 2240 3970"
// We will expand viewBox to "0 0 2970 4520"
$new_svg = preg_replace('/viewBox="0 0 2240 3970" width="2240" height="3970"/', 'viewBox="0 0 2970 4520" width="2970" height="4520"', $orig_svg);

// In the original SVG, Logout Staf Pelaksana was at y=3410
// We need to shift Logout Staf down by 560 px (from y=3410 to y=3970)
// And insert Gambar 5. 22 Validasi Izin Unduh at y=3410!

// Let's create a dedicated clean SVG generator for the 21 diagrams
file_put_contents('update_svg_rinci.php', <<<'PHP'
<?php
$orig = file_get_contents('public/images/activity_diagram_rinci_per_role.svg');

// 1. Update viewBox and dimensions
$orig = str_replace('viewBox="0 0 2240 3970" width="2240" height="3970"', 'viewBox="0 0 2970 4520" width="2970" height="4520"', $orig);

// 2. Add Role Banners at the top
$banners_svg = '<g id="role_banners">
  <rect x="50" y="10" width="680" height="30" fill="none" stroke="#000000" stroke-width="1.5" />
  <text x="390" y="30" font-family="Segoe UI, sans-serif" font-size="12" font-weight="bold" fill="#000000" text-anchor="middle">ROLE 1: STAF PELAKSANA WASBANG (OPERATOR &amp; VERIFIKATOR)</text>
  <rect x="780" y="10" width="680" height="30" fill="none" stroke="#000000" stroke-width="1.5" />
  <text x="1120" y="30" font-family="Segoe UI, sans-serif" font-size="12" font-weight="bold" fill="#000000" text-anchor="middle">ROLE 2: IBU KABID WASBANG (PEJABAT PENGESAH BIDANG)</text>
  <rect x="1510" y="10" width="680" height="30" fill="none" stroke="#000000" stroke-width="1.5" />
  <text x="1850" y="30" font-family="Segoe UI, sans-serif" font-size="12" font-weight="bold" fill="#000000" text-anchor="middle">ROLE 3: BAPAK KEPALA BADAN KESBANGPOL (PIMPINAN INSTANSI)</text>
  <rect x="2240" y="10" width="680" height="30" fill="none" stroke="#000000" stroke-width="1.5" />
  <text x="2580" y="30" font-family="Segoe UI, sans-serif" font-size="12" font-weight="bold" fill="#000000" text-anchor="middle">ROLE 4: FREE USER / TAMU / MASYARAKAT (PEMOHON IZIN UNDUH)</text>
</g>';

// 3. SVG for Gambar 5. 22 Validasi Izin Unduh Staf (x=50, y=3410)
$st_val_svg = '<g id="act_staf_validasi_izin">
  <text x="390" y="3400" font-family="Segoe UI, sans-serif" font-size="12" font-weight="bold" fill="#000000" text-anchor="middle">Gambar 5. 22 Activity Diagram Validasi Izin Unduh Arsip (Staf Pelaksana Wasbang)</text>
  <rect x="50" y="3410" width="680" height="490" fill="none" stroke="#000000" stroke-width="1.5" />
  <rect x="50" y="3410" width="340" height="30" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="220" y="3430" font-family="Segoe UI, sans-serif" font-size="11" font-weight="bold" fill="#000000" text-anchor="middle">Staf Pelaksana Wasbang (Verifikator)</text>
  <rect x="390" y="3410" width="340" height="30" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="560" y="3430" font-family="Segoe UI, sans-serif" font-size="11" font-weight="bold" fill="#000000" text-anchor="middle">Sistem Wasbang (Backend &amp; Database)</text>
  <line x1="390" y1="3440" x2="390" y2="3900" stroke="#000000" stroke-width="1" stroke-dasharray="5,4" />
  <circle cx="220" cy="3455" r="9" fill="#000000" />
  <rect x="115" y="3480" width="210" height="32" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="220" y="3500" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Masuk Panel Staf &amp; Buka Validasi Izin</text>
  <rect x="115" y="3530" width="210" height="30" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="220" y="3549" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Buka Tabel Antrean Permohonan</text>
  <rect x="455" y="3530" width="210" height="30" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="560" y="3549" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Ambil &amp; Render Status \'pending\'</text>
  <rect x="115" y="3580" width="210" height="32" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="220" y="3600" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Telaah Data &amp; Alasan Pemohon</text>
  <polygon points="220,3630 238,3645 220,3660 202,3645" fill="none" stroke="#000000" stroke-width="1.2" />
  <rect x="85" y="3680" width="125" height="32" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="147" y="3700" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Klik &quot;Setujui Izin&quot;</text>
  <rect x="455" y="3680" width="210" height="34" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="560" y="3695" font-family="Segoe UI, sans-serif" font-size="9" fill="#000000" text-anchor="middle">Status \'approved\', Generate Token</text>
  <text x="560" y="3707" font-family="Segoe UI, sans-serif" font-size="9" fill="#000000" text-anchor="middle">Akses 7 Hari &amp; Catat approved_by</text>
  <rect x="230" y="3730" width="140" height="34" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="300" y="3745" font-family="Segoe UI, sans-serif" font-size="9" fill="#000000" text-anchor="middle">Tulis Alasan Penolakan &amp;</text>
  <text x="300" y="3757" font-family="Segoe UI, sans-serif" font-size="9" fill="#000000" text-anchor="middle">Klik &quot;Tolak Izin&quot;</text>
  <rect x="455" y="3730" width="210" height="34" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="560" y="3745" font-family="Segoe UI, sans-serif" font-size="9" fill="#000000" text-anchor="middle">Status \'rejected\' &amp; Simpan</text>
  <text x="560" y="3757" font-family="Segoe UI, sans-serif" font-size="9" fill="#000000" text-anchor="middle">catatan_staf Penolakan ke DB</text>
  <rect x="455" y="3790" width="210" height="32" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="560" y="3810" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Tampilkan Konfirmasi &amp; Refresh Tabel</text>
  <circle cx="560" cy="3860" r="11" fill="none" stroke="#000000" stroke-width="1.5" />
  <circle cx="560" cy="3860" r="7" fill="#000000" />
  <line x1="220" y1="3464" x2="220" y2="3480" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <line x1="220" y1="3512" x2="220" y2="3530" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <line x1="325" y1="3545" x2="455" y2="3545" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <polyline points="560,3560 560,3570 220,3570 220,3580" fill="none" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <line x1="220" y1="3612" x2="220" y2="3630" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <polyline points="202,3645 147,3645 147,3680" fill="none" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <text x="155" y="3662" font-family="Segoe UI, sans-serif" font-size="8.5" font-weight="bold" fill="#000000">[Setujui]</text>
  <line x1="210" y1="3696" x2="455" y2="3696" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <polyline points="238,3645 300,3645 300,3730" fill="none" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <text x="308" y="3662" font-family="Segoe UI, sans-serif" font-size="8.5" font-weight="bold" fill="#000000">[Tolak]</text>
  <line x1="370" y1="3747" x2="455" y2="3747" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <line x1="560" y1="3714" x2="560" y2="3790" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <polyline points="665,3747 685,3747 685,3806 665,3806" fill="none" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <line x1="560" y1="3822" x2="560" y2="3849" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
</g>';

// 4. SVG for Gambar 5. 36 Pengajuan Free User (x=2240, y=50)
$fu_val_svg = '<g id="act_freeuser_izin_unduh">
  <text x="2580" y="40" font-family="Segoe UI, sans-serif" font-size="12" font-weight="bold" fill="#000000" text-anchor="middle">Gambar 5. 36 Activity Diagram Pengajuan &amp; Cek Status Izin Unduh (Free User / Masyarakat)</text>
  <rect x="2240" y="50" width="680" height="490" fill="none" stroke="#000000" stroke-width="1.5" />
  <rect x="2240" y="50" width="340" height="30" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2410" y="70" font-family="Segoe UI, sans-serif" font-size="11" font-weight="bold" fill="#000000" text-anchor="middle">Free User / Tamu / Masyarakat (Pemohon)</text>
  <rect x="2580" y="50" width="340" height="30" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2750" y="70" font-family="Segoe UI, sans-serif" font-size="11" font-weight="bold" fill="#000000" text-anchor="middle">Sistem Wasbang (Backend &amp; Storage)</text>
  <line x1="2580" y1="80" x2="2580" y2="540" stroke="#000000" stroke-width="1" stroke-dasharray="5,4" />
  <circle cx="2410" cy="95" r="9" fill="#000000" />
  <rect x="2305" y="120" width="210" height="32" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2410" y="140" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Buka Detail Kegiatan &amp; Direktori Arsip</text>
  <rect x="2305" y="165" width="210" height="30" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2410" y="184" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Klik Tombol &quot;Minta Izin Unduh&quot;</text>
  <rect x="2645" y="165" width="210" height="30" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2750" y="184" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Tampilkan Modal Form Permohonan</text>
  <rect x="2305" y="210" width="210" height="32" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2410" y="230" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Isi Form: (Nama, Instansi, Kontak, Berkas, Alasan)</text>
  <rect x="2305" y="255" width="210" height="30" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2410" y="274" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Klik Tombol &quot;Kirim Permohonan&quot;</text>
  <rect x="2645" y="255" width="210" height="30" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2750" y="274" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Simpan DB &amp; Terbitkan Kode Tiket</text>
  <rect x="2305" y="300" width="210" height="32" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2410" y="320" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Terima Kode Tiket &amp; Klik Cek Status</text>
  <rect x="2645" y="300" width="210" height="32" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2750" y="320" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Query Status Izin di Database</text>
  <polygon points="2750,345 2768,360 2750,375 2732,360" fill="none" stroke="#000000" stroke-width="1.2" />
  <rect x="2645" y="390" width="210" height="30" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2750" y="409" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Tampilkan Status Pending / Ditolak</text>
  <rect x="2645" y="430" width="210" height="30" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2750" y="449" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Status &quot;Disetujui&quot; &amp; Tombol Unduh</text>
  <rect x="2305" y="430" width="210" height="30" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2410" y="449" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Klik Tombol &quot;Unduh Berkas&quot;</text>
  <rect x="2645" y="470" width="210" height="30" rx="10" ry="10" fill="none" stroke="#000000" stroke-width="1.2" />
  <text x="2750" y="489" font-family="Segoe UI, sans-serif" font-size="9.5" fill="#000000" text-anchor="middle">Verifikasi Token &amp; Stream Download</text>
  <circle cx="2750" cy="515" r="11" fill="none" stroke="#000000" stroke-width="1.5" />
  <circle cx="2750" cy="515" r="7" fill="#000000" />
  <line x1="2410" y1="104" x2="2410" y2="120" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <line x1="2410" y1="152" x2="2410" y2="165" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <line x1="2515" y1="180" x2="2645" y2="180" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <polyline points="2750,195 2750,202 2410,202 2410,210" fill="none" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <line x1="2410" y1="242" x2="2410" y2="255" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <line x1="2515" y1="270" x2="2645" y2="270" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <polyline points="2750,285 2750,292 2410,292 2410,300" fill="none" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <line x1="2515" y1="316" x2="2645" y2="316" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <line x1="2750" y1="332" x2="2750" y2="345" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <line x1="2750" y1="375" x2="2750" y2="390" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <text x="2758" y="386" font-family="Segoe UI, sans-serif" font-size="8.5" font-weight="bold" fill="#000000">[Belum/Tolak]</text>
  <polyline points="2732,360 2605,360 2605,445 2645,445" fill="none" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <text x="2615" y="355" font-family="Segoe UI, sans-serif" font-size="8.5" font-weight="bold" fill="#000000">[Disetujui]</text>
  <line x1="2645" y1="445" x2="2515" y2="445" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <polyline points="2410,460 2410,485 2645,485" fill="none" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <line x1="2750" y1="500" x2="2750" y2="504" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
  <polyline points="2855,405 2875,405 2875,515 2761,515" fill="none" stroke="#000000" stroke-width="1.2" marker-end="url(#arrow)" />
</g>';

// Append the new groups right before </svg>
$final_svg = str_replace('</svg>', $banners_svg . "\n" . $st_val_svg . "\n" . $fu_val_svg . "\n" . '</svg>', $orig);
file_put_contents('public/images/activity_diagram_rinci_per_role.svg', $final_svg);
file_put_contents('public/images/activity_diagram_wasbang.svg', $final_svg);
echo "Updated public/images/activity_diagram_rinci_per_role.svg & wasbang.svg\n";
PHP
);

include 'update_svg_rinci.php';
unlink('update_svg_rinci.php');
