<?php
/**
 * SVG Generator for Activity Diagrams (Modul Wasbang)
 */

function generate_activity_svg(): string {
    $w = 1510;
    $h = 820;

    $svg = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $svg .= '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $w . ' ' . $h . '" width="' . $w . '" height="' . $h . '">' . "\n";
    $svg .= '<defs>
      <marker id="arrow" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
        <path d="M 0 1.5 L 8 5 L 0 8.5" fill="none" stroke="#000000" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
      </marker>
    </defs>' . "\n";
    $svg .= '<style>
      text { font-family: "Segoe UI", -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif; font-size: 11px; fill: #000000; }
      .title { font-size: 13px; font-weight: bold; text-anchor: middle; }
      .header { font-size: 12px; font-weight: bold; text-anchor: middle; }
      .act-text { font-size: 10.5px; text-anchor: middle; dominant-baseline: middle; }
      .guard { font-size: 10px; font-style: italic; fill: #000000; }
      .frame { fill: none; stroke: #000000; stroke-width: 1.5; }
      .swimlane { fill: none; stroke: #000000; stroke-width: 1.2; }
      .divider { stroke: #000000; stroke-width: 1; stroke-dasharray: 5,4; }
      .action { fill: #ffffff; stroke: #000000; stroke-width: 1.2; rx: 14; ry: 14; }
      .action-trans { fill: none; stroke: #000000; stroke-width: 1.2; rx: 14; ry: 14; }
      .decision { fill: none; stroke: #000000; stroke-width: 1.2; }
      .flow { fill: none; stroke: #000000; stroke-width: 1.2; marker-end: url(#arrow); }
    </style>' . "\n";

    // =========================================================================
    // DIAGRAM 1 (KIRI): FREE USER (x=50, y=50, w=680, h=740)
    // =========================================================================
    $svg .= '<!-- DIAGRAM 1: FREE USER -->' . "\n";
    $svg .= '<text x="390" y="40" class="title">Gambar 5. 35 Activity Diagram Pengajuan &amp; Cek Status Izin Unduh (Free User / Masyarakat)</text>' . "\n";
    $svg .= '<rect x="50" y="50" width="680" height="740" class="frame" />' . "\n";
    
    // Headers
    $svg .= '<rect x="50" y="50" width="340" height="30" class="swimlane" />' . "\n";
    $svg .= '<text x="220" y="70" class="header">Free User / Tamu / Masyarakat (Pemohon)</text>' . "\n";
    $svg .= '<rect x="390" y="50" width="340" height="30" class="swimlane" />' . "\n";
    $svg .= '<text x="560" y="70" class="header">Sistem Wasbang (Backend &amp; Storage)</text>' . "\n";
    
    // Divider
    $svg .= '<line x1="390" y1="80" x2="390" y2="790" class="divider" />' . "\n";

    // Initial State
    $svg .= '<circle cx="220" cy="105" r="9" fill="#000000" />' . "\n";

    // Step 1: Buka Detail Kegiatan
    $svg .= '<rect x="115" y="138" width="210" height="36" class="action" />' . "\n";
    $svg .= '<text x="220" y="150" class="act-text">Buka Detail Kegiatan &amp;</text>' . "\n";
    $svg .= '<text x="220" y="164" class="act-text">Direktori Arsip Dokumentasi</text>' . "\n";

    // Step 2: Klik Tombol Minta Izin Unduh
    $svg .= '<rect x="115" y="198" width="210" height="34" class="action" />' . "\n";
    $svg .= '<text x="220" y="219" class="act-text">Klik Tombol "Minta Izin Unduh"</text>' . "\n";

    // Step 3: Tampilkan Modal Form (SYS)
    $svg .= '<rect x="455" y="198" width="210" height="34" class="action" />' . "\n";
    $svg .= '<text x="560" y="212" class="act-text">Tampilkan Modal Form Permohonan</text>' . "\n";
    $svg .= '<text x="560" y="225" class="act-text">Izin Unduh Berkas Dokumentasi</text>' . "\n";

    // Step 4: Isi Form Data
    $svg .= '<rect x="115" y="258" width="210" height="36" class="action" />' . "\n";
    $svg .= '<text x="220" y="271" class="act-text">Isi Form Permohonan:</text>' . "\n";
    $svg .= '<text x="220" y="284" class="act-text">(Nama, Instansi, Kontak, Berkas, Alasan)</text>' . "\n";

    // Step 5: Kirim Permohonan
    $svg .= '<rect x="115" y="318" width="210" height="34" class="action" />' . "\n";
    $svg .= '<text x="220" y="339" class="act-text">Klik Tombol "Kirim Permohonan"</text>' . "\n";

    // Step 6: Simpan ke DB & Generate Tiket (SYS)
    $svg .= '<rect x="455" y="318" width="210" height="34" class="action" />' . "\n";
    $svg .= '<text x="560" y="331" class="act-text">Simpan ke wasbang_izin_unduhs</text>' . "\n";
    $svg .= '<text x="560" y="344" class="act-text">&amp; Terbitkan Kode Tiket Permohonan</text>' . "\n";

    // Step 7: Terima Kode Tiket
    $svg .= '<rect x="115" y="378" width="210" height="36" class="action" />' . "\n";
    $svg .= '<text x="220" y="391" class="act-text">Terima &amp; Catat Kode Tiket</text>' . "\n";
    $svg .= '<text x="220" y="404" class="act-text">(Contoh: WBS-IZIN-2026-0001)</text>' . "\n";

    // Step 8: Input Kode Tiket & Cek Status
    $svg .= '<rect x="115" y="440" width="210" height="36" class="action" />' . "\n";
    $svg .= '<text x="220" y="453" class="act-text">Input Kode Tiket &amp;</text>' . "\n";
    $svg .= '<text x="220" y="466" class="act-text">Klik "Cek Status Izin"</text>' . "\n";

    // Step 9: Query Status (SYS)
    $svg .= '<rect x="455" y="440" width="210" height="36" class="action" />' . "\n";
    $svg .= '<text x="560" y="453" class="act-text">Query Status Izin Unduh</text>' . "\n";
    $svg .= '<text x="560" y="466" class="act-text">Berdasarkan Kode Tiket</text>' . "\n";

    // Decision: Status Disetujui? (SYS)
    $svg .= '<polygon points="560,500 580,516 560,532 540,516" class="decision" />' . "\n";

    // Step 10: Tampilkan Pending/Ditolak (SYS)
    $svg .= '<rect x="455" y="556" width="210" height="36" class="action" />' . "\n";
    $svg .= '<text x="560" y="569" class="act-text">Tampilkan Status: "Pending"</text>' . "\n";
    $svg .= '<text x="560" y="582" class="act-text">atau "Ditolak" Beserta Catatan Staf</text>' . "\n";

    // Step 11: Tampilkan Tombol Unduh (SYS)
    $svg .= '<rect x="455" y="618" width="210" height="36" class="action" />' . "\n";
    $svg .= '<text x="560" y="631" class="act-text">Tampilkan Status "Disetujui" &amp;</text>' . "\n";
    $svg .= '<text x="560" y="644" class="act-text">Aktifkan Tombol "Unduh Berkas"</text>' . "\n";

    // Step 12: Klik Tombol Unduh Berkas
    $svg .= '<rect x="115" y="618" width="210" height="36" class="action" />' . "\n";
    $svg .= '<text x="220" y="639" class="act-text">Klik Tombol "Unduh Berkas"</text>' . "\n";

    // Step 13: Streaming Download (SYS)
    $svg .= '<rect x="455" y="680" width="210" height="36" class="action" />' . "\n";
    $svg .= '<text x="560" y="693" class="act-text">Verifikasi Token Akses Aktif &amp;</text>' . "\n";
    $svg .= '<text x="560" y="706" class="act-text">Kirim Unduhan File Arsip (Download)</text>' . "\n";

    // Final Node
    $svg .= '<circle cx="560" cy="753" r="11" fill="none" stroke="#000000" stroke-width="1.5" />' . "\n";
    $svg .= '<circle cx="560" cy="753" r="7" fill="#000000" />' . "\n";

    // Edges FU
    $svg .= '<path d="M 220 114 L 220 138" class="flow" />' . "\n";
    $svg .= '<path d="M 220 174 L 220 198" class="flow" />' . "\n";
    $svg .= '<path d="M 325 215 L 455 215" class="flow" />' . "\n";
    $svg .= '<path d="M 560 232 L 560 245 L 220 245 L 220 258" class="flow" />' . "\n";
    $svg .= '<path d="M 220 294 L 220 318" class="flow" />' . "\n";
    $svg .= '<path d="M 325 335 L 455 335" class="flow" />' . "\n";
    $svg .= '<path d="M 560 352 L 560 365 L 220 365 L 220 378" class="flow" />' . "\n";
    $svg .= '<path d="M 220 414 L 220 440" class="flow" />' . "\n";
    $svg .= '<path d="M 325 458 L 455 458" class="flow" />' . "\n";
    $svg .= '<path d="M 560 476 L 560 500" class="flow" />' . "\n";
    $svg .= '<path d="M 560 532 L 560 556" class="flow" />' . "\n";
    $svg .= '<text x="568" y="546" class="guard">[Belum / Ditolak]</text>' . "\n";
    $svg .= '<path d="M 540 516 L 420 516 L 420 636 L 455 636" class="flow" />' . "\n";
    $svg .= '<text x="430" y="510" class="guard">[Disetujui]</text>' . "\n";
    $svg .= '<path d="M 455 636 L 325 636" class="flow" />' . "\n";
    $svg .= '<path d="M 220 654 L 220 698 L 455 698" class="flow" />' . "\n";
    $svg .= '<path d="M 560 716 L 560 742" class="flow" />' . "\n";
    $svg .= '<path d="M 665 574 L 695 574 L 695 753 L 571 753" class="flow" />' . "\n";


    // =========================================================================
    // DIAGRAM 2 (KANAN): STAF PELAKSANA VALIDASI (x=780, y=50, w=680, h=740)
    // =========================================================================
    $svg .= '<!-- DIAGRAM 2: STAF PELAKSANA VALIDASI -->' . "\n";
    $svg .= '<text x="1120" y="40" class="title">Gambar 5. 36 Activity Diagram Validasi Izin Unduh Arsip (Staf Pelaksana Wasbang)</text>' . "\n";
    $svg .= '<rect x="780" y="50" width="680" height="740" class="frame" />' . "\n";
    
    // Headers
    $svg .= '<rect x="780" y="50" width="340" height="30" class="swimlane" />' . "\n";
    $svg .= '<text x="950" y="70" class="header">Staf Pelaksana Wasbang (Verifikator)</text>' . "\n";
    $svg .= '<rect x="1120" y="50" width="340" height="30" class="swimlane" />' . "\n";
    $svg .= '<text x="1290" y="70" class="header">Sistem Wasbang (Backend &amp; Database)</text>' . "\n";
    
    // Divider
    $svg .= '<line x1="1120" y1="80" x2="1120" y2="790" class="divider" />' . "\n";

    // Initial State
    $svg .= '<circle cx="950" cy="105" r="9" fill="#000000" />' . "\n";

    // Step 1: Masuk Panel Staf Wasbang
    $svg .= '<rect x="845" y="138" width="210" height="36" class="action" />' . "\n";
    $svg .= '<text x="950" y="150" class="act-text">Masuk Panel Staf Wasbang &amp;</text>' . "\n";
    $svg .= '<text x="950" y="164" class="act-text">Pilih Menu "Validasi Izin Unduh"</text>' . "\n";

    // Step 2: Buka Tabel Validasi
    $svg .= '<rect x="845" y="198" width="210" height="34" class="action" />' . "\n";
    $svg .= '<text x="950" y="219" class="act-text">Buka Tabel Validasi Izin Unduh</text>' . "\n";

    // Step 3: Tampilkan Antrean (SYS)
    $svg .= '<rect x="1185" y="198" width="210" height="36" class="action" />' . "\n";
    $svg .= '<text x="1290" y="211" class="act-text">Ambil Data dari wasbang_izin_unduhs</text>' . "\n";
    $svg .= '<text x="1290" y="224" class="act-text">&amp; Render Daftar Antrean (Status \'pending\')</text>' . "\n";

    // Step 4: Telaah Data & Alasan Pemohon
    $svg .= '<rect x="845" y="260" width="210" height="38" class="action" />' . "\n";
    $svg .= '<text x="950" y="273" class="act-text">Telaah Data &amp; Alasan Pemohon:</text>' . "\n";
    $svg .= '<text x="950" y="286" class="act-text">(Nama, Instansi, Kontak, Berkas, Alasan)</text>' . "\n";

    // Decision: Keputusan Validasi
    $svg .= '<polygon points="950,325 970,341 950,357 930,341" class="decision" />' . "\n";

    // Step 5a: Klik Tombol Setujui
    $svg .= '<rect x="800" y="390" width="140" height="36" class="action" />' . "\n";
    $svg .= '<text x="870" y="412" class="act-text">Klik Tombol "Setujui Izin"</text>' . "\n";

    // Step 6a: Terbitkan Token Akses 7 Hari (SYS)
    $svg .= '<rect x="1185" y="388" width="210" height="42" class="action" />' . "\n";
    $svg .= '<text x="1290" y="401" class="act-text">Update Status \'approved\' di DB,</text>' . "\n";
    $svg .= '<text x="1290" y="413" class="act-text">Terbitkan Token Akses (Berlaku 7 Hari)</text>' . "\n";
    $svg .= '<text x="1290" y="425" class="act-text">&amp; Catat approved_by (ID Staf)</text>' . "\n";

    // Step 5b: Tulis Alasan Penolakan
    $svg .= '<rect x="955" y="468" width="150" height="40" class="action" />' . "\n";
    $svg .= '<text x="1030" y="482" class="act-text">Tulis Alasan Penolakan di Form</text>' . "\n";
    $svg .= '<text x="1030" y="495" class="act-text">&amp; Klik Tombol "Tolak Izin"</text>' . "\n";

    // Step 6b: Update Status Rejected (SYS)
    $svg .= '<rect x="1185" y="468" width="210" height="40" class="action" />' . "\n";
    $svg .= '<text x="1290" y="482" class="act-text">Update Status \'rejected\' &amp;</text>' . "\n";
    $svg .= '<text x="1290" y="495" class="act-text">Simpan catatan_staf Penolakan ke DB</text>' . "\n";

    // Step 7: Tampilkan Konfirmasi (SYS)
    $svg .= '<rect x="1185" y="550" width="210" height="38" class="action" />' . "\n";
    $svg .= '<text x="1290" y="563" class="act-text">Tampilkan Notifikasi Konfirmasi:</text>' . "\n";
    $svg .= '<text x="1290" y="576" class="act-text">"Izin Berhasil Diproses (Disetujui/Ditolak)"</text>' . "\n";

    // Step 8: Muat Ulang Tabel (SYS)
    $svg .= '<rect x="1185" y="618" width="210" height="36" class="action" />' . "\n";
    $svg .= '<text x="1290" y="631" class="act-text">Segarkan Tabel Validasi Izin Unduh</text>' . "\n";
    $svg .= '<text x="1290" y="644" class="act-text">&amp; Perbarui Badge Notifikasi Antrean</text>' . "\n";

    // Final Node ST
    $svg .= '<circle cx="1290" cy="699" r="11" fill="none" stroke="#000000" stroke-width="1.5" />' . "\n";
    $svg .= '<circle cx="1290" cy="699" r="7" fill="#000000" />' . "\n";

    // Edges ST
    $svg .= '<path d="M 950 114 L 950 138" class="flow" />' . "\n";
    $svg .= '<path d="M 950 174 L 950 198" class="flow" />' . "\n";
    $svg .= '<path d="M 1055 215 L 1185 215" class="flow" />' . "\n";
    $svg .= '<path d="M 1290 234 L 1290 247 L 950 247 L 950 260" class="flow" />' . "\n";
    $svg .= '<path d="M 950 298 L 950 325" class="flow" />' . "\n";
    $svg .= '<path d="M 930 341 L 870 341 L 870 390" class="flow" />' . "\n";
    $svg .= '<text x="878" y="360" class="guard">[Setujui]</text>' . "\n";
    $svg .= '<path d="M 940 408 L 1185 408" class="flow" />' . "\n";
    $svg .= '<path d="M 970 341 L 1030 341 L 1030 468" class="flow" />' . "\n";
    $svg .= '<text x="1038" y="360" class="guard">[Tolak]</text>' . "\n";
    $svg .= '<path d="M 1105 488 L 1185 488" class="flow" />' . "\n";
    $svg .= '<path d="M 1290 430 L 1290 550" class="flow" />' . "\n";
    $svg .= '<path d="M 1395 488 L 1415 488 L 1415 569 L 1395 569" class="flow" />' . "\n";
    $svg .= '<path d="M 1290 588 L 1290 618" class="flow" />' . "\n";
    $svg .= '<path d="M 1290 654 L 1290 688" class="flow" />' . "\n";

    $svg .= '</svg>' . "\n";
    return $svg;
}

$svg_data = generate_activity_svg();
file_put_contents('public/images/activity_diagram_wasbang.svg', $svg_data);
echo "Wrote public/images/activity_diagram_wasbang.svg (" . strlen($svg_data) . " bytes)\n";

// Copy to artifact directory
$brain_dir = 'C:/Users/User/.gemini/antigravity/brain/1ec9ce96-b88f-4da9-a5f2-255f5f51e3cc';
file_put_contents($brain_dir . '/activity_diagram_wasbang.svg', $svg_data);
echo "Wrote brain artifact SVG\n";

// Individual SVGs for the two new diagrams
// Diagram 1 (Free user)
$svg_fu = preg_replace('/viewBox="0 0 1510 820" width="1510" height="820"/', 'viewBox="40 0 700 810" width="700" height="810"', $svg_data);
file_put_contents('public/images/activity/act_freeuser_izin_unduh.svg', $svg_fu);

// Diagram 2 (Staf validasi)
$svg_st = preg_replace('/viewBox="0 0 1510 820" width="1510" height="820"/', 'viewBox="770 0 700 810" width="700" height="810"', $svg_data);
file_put_contents('public/images/activity/act_staf_validasi_izin.svg', $svg_st);
echo "Wrote individual SVGs\n";
