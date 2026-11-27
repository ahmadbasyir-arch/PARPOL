<?php
/**
 * Generator Penggabungan Activity Diagram Modul Wasbang Per Role (FIXED mxGeometry)
 */

$orig_xml = simplexml_load_file('activity_diagram_wasbang.drawio');

// Extract tab_rinci_role and tab_alur_role
$tab_rinci = null;
$tab_alur = null;
foreach ($orig_xml->diagram as $d) {
    if ((string)$d['id'] === 'tab_rinci_role') {
        $tab_rinci = $d;
    }
    if ((string)$d['id'] === 'tab_alur_role') {
        $tab_alur = $d;
    }
}

// Build 4-Column Combined mxGraphModel
$doc = new DOMDocument('1.0', 'UTF-8');
$model = $doc->createElement('mxGraphModel');
$model->setAttribute('dx', '2000');
$model->setAttribute('dy', '1200');
$model->setAttribute('grid', '1');
$model->setAttribute('gridSize', '10');
$model->setAttribute('guides', '1');
$model->setAttribute('tooltips', '1');
$model->setAttribute('connect', '1');
$model->setAttribute('arrows', '1');
$model->setAttribute('fold', '1');
$model->setAttribute('page', '1');
$model->setAttribute('pageScale', '1');
$model->setAttribute('pageWidth', '730');
$model->setAttribute('pageHeight', '560');
$model->setAttribute('math', '0');
$model->setAttribute('shadow', '0');
$doc->appendChild($model);

$root = $doc->createElement('root');
$model->appendChild($root);

$c0 = $doc->createElement('mxCell');
$c0->setAttribute('id', '0');
$root->appendChild($c0);

$c1 = $doc->createElement('mxCell');
$c1->setAttribute('id', '1');
$c1->setAttribute('parent', '0');
$root->appendChild($c1);

// Add Banners at the top for each role (y = 12, height = 30)
$banners = [
    ['id' => 'banner_r1', 'x' => 50, 'y' => 12, 'w' => 680, 'h' => 30, 'text' => 'ROLE 1: STAF PELAKSANA WASBANG (OPERATOR LAPANGAN &amp; VERIFIKATOR)'],
    ['id' => 'banner_r2', 'x' => 780, 'y' => 12, 'w' => 680, 'h' => 30, 'text' => 'ROLE 2: IBU KABID WASBANG (PEJABAT PENGESAH BIDANG)'],
    ['id' => 'banner_r3', 'x' => 1510, 'y' => 12, 'w' => 680, 'h' => 30, 'text' => 'ROLE 3: BAPAK KEPALA BADAN KESBANGPOL (PIMPINAN INSTANSI / ADMIN)'],
    ['id' => 'banner_r4', 'x' => 2240, 'y' => 12, 'w' => 680, 'h' => 30, 'text' => 'ROLE 4: FREE USER / TAMU / MASYARAKAT (PEMOHON IZIN UNDUH ARSIP)'],
];

foreach ($banners as $b) {
    $c = $doc->createElement('mxCell');
    $c->setAttribute('id', $b['id']);
    $c->setAttribute('value', '&lt;b&gt;' . $b['text'] . '&lt;/b&gt;');
    $c->setAttribute('style', 'rounded=0;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.5;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=11;fontStyle=1;align=center;verticalAlign=middle;');
    $c->setAttribute('vertex', '1');
    $c->setAttribute('parent', '1');
    $geo = $doc->createElement('mxGeometry');
    $geo->setAttribute('x', (string)$b['x']);
    $geo->setAttribute('y', (string)$b['y']);
    $geo->setAttribute('width', (string)$b['w']);
    $geo->setAttribute('height', (string)$b['h']);
    $geo->setAttribute('as', 'geometry');
    $c->appendChild($geo);
    $root->appendChild($c);
}

// Robust import_cell function
function import_cell_fixed(DOMDocument $target_doc, DOMElement $target_root, SimpleXMLElement $cell, $dy = 0, $dx = 0, $title_override = null) {
    $c = $target_doc->createElement('mxCell');
    foreach ($cell->attributes() as $k => $v) {
        $c->setAttribute($k, (string)$v);
    }
    if ($title_override !== null) {
        $c->setAttribute('value', $title_override);
    }
    if (isset($cell->mxGeometry)) {
        $geo = $target_doc->createElement('mxGeometry');
        foreach ($cell->mxGeometry->attributes() as $gk => $gv) {
            if ($gk === 'x') {
                $geo->setAttribute('x', (string)((float)$gv + $dx));
            } elseif ($gk === 'y') {
                $geo->setAttribute('y', (string)((float)$gv + $dy));
            } else {
                $geo->setAttribute($gk, (string)$gv);
            }
        }
        // mxPoint children (e.g. sourcePoint, targetPoint)
        if (isset($cell->mxGeometry->mxPoint)) {
            foreach ($cell->mxGeometry->mxPoint as $pt) {
                $p = $target_doc->createElement('mxPoint');
                foreach ($pt->attributes() as $pk => $pv) {
                    if ($pk === 'x') {
                        $p->setAttribute('x', (string)((float)$pv + $dx));
                    } elseif ($pk === 'y') {
                        $p->setAttribute('y', (string)((float)$pv + $dy));
                    } else {
                        $p->setAttribute($pk, (string)$pv);
                    }
                }
                $geo->appendChild($p);
            }
        }
        // Array children (e.g. waypoints)
        if (isset($cell->mxGeometry->Array)) {
            foreach ($cell->mxGeometry->Array as $arrXml) {
                $arr = $target_doc->createElement('Array');
                foreach ($arrXml->attributes() as $ak => $av) {
                    $arr->setAttribute($ak, (string)$av);
                }
                if (isset($arrXml->mxPoint)) {
                    foreach ($arrXml->mxPoint as $pt) {
                        $p = $target_doc->createElement('mxPoint');
                        foreach ($pt->attributes() as $pk => $pv) {
                            if ($pk === 'x') {
                                $p->setAttribute('x', (string)((float)$pv + $dx));
                            } elseif ($pk === 'y') {
                                $p->setAttribute('y', (string)((float)$pv + $dy));
                            } else {
                                $p->setAttribute($pk, (string)$pv);
                            }
                        }
                        $arr->appendChild($p);
                    }
                }
                $geo->appendChild($arr);
            }
        }
        $c->appendChild($geo);
    }
    $target_root->appendChild($c);
}

// Title map for sequential numbering
$title_map = [
    // Staf Pelaksana
    'Gambar 5. 16 Activity Diagram Login (Staf Pelaksana)' => '<b>Gambar 5. 16 Activity Diagram Login (Staf Pelaksana)</b>',
    'Gambar 5. 17 Activity Diagram Tambah Kegiatan Wasbang' => '<b>Gambar 5. 17 Activity Diagram Tambah Kegiatan Wasbang</b>',
    'Gambar 5. 18 Activity Diagram Kelola Dokumentasi Media (Foto, Galeri, Video, LPJ)' => '<b>Gambar 5. 18 Activity Diagram Kelola Dokumentasi Media (Foto, Galeri, Video, LPJ)</b>',
    'Gambar 5. 19 Activity Diagram Edit Dokumentasi Kegiatan Wasbang' => '<b>Gambar 5. 19 Activity Diagram Edit Dokumentasi Kegiatan Wasbang</b>',
    'Gambar 5. 20 Activity Diagram Hapus Arsip Kegiatan Wasbang' => '<b>Gambar 5. 20 Activity Diagram Hapus Arsip Kegiatan Wasbang</b>',
    'Gambar 5. 21 Activity Diagram Cari & Filter Direktori Arsip (Staf Pelaksana)' => '<b>Gambar 5. 21 Activity Diagram Cari & Filter Direktori Arsip (Staf Pelaksana)</b>',
    'Gambar 5. 22 Activity Diagram Logout (Staf Pelaksana)' => '<b>Gambar 5. 23 Activity Diagram Logout (Staf Pelaksana)</b>',
    // Kabid
    'Gambar 5. 23 Activity Diagram Login (Ibu Kabid Wasbang)' => '<b>Gambar 5. 24 Activity Diagram Login (Ibu Kabid Wasbang)</b>',
    'Gambar 5. 24 Activity Diagram Monitoring & Telaah Berkas Arsip' => '<b>Gambar 5. 25 Activity Diagram Monitoring & Telaah Berkas Arsip</b>',
    'Gambar 5. 25 Activity Diagram Verifikasi & Pembubuhan Paraf Berita Acara' => '<b>Gambar 5. 26 Activity Diagram Verifikasi & Pembubuhan Paraf Berita Acara</b>',
    'Gambar 5. 26 Activity Diagram Cetak Berita Acara (A4)' => '<b>Gambar 5. 27 Activity Diagram Cetak Berita Acara (A4)</b>',
    'Gambar 5. 27 Activity Diagram Unduh Media Dokumentasi & Berkas LPJ' => '<b>Gambar 5. 28 Activity Diagram Unduh Media Dokumentasi & Berkas LPJ</b>',
    'Gambar 5. 28 Activity Diagram Logout (Ibu Kabid Wasbang)' => '<b>Gambar 5. 29 Activity Diagram Logout (Ibu Kabid Wasbang)</b>',
    // Kaban
    'Gambar 5. 29 Activity Diagram Login (Bapak Kepala Badan)' => '<b>Gambar 5. 30 Activity Diagram Login (Bapak Kepala Badan)</b>',
    'Gambar 5. 30 Activity Diagram Kelola Pengguna Wasbang (User Management)' => '<b>Gambar 5. 31 Activity Diagram Kelola Pengguna Wasbang (User Management)</b>',
    'Gambar 5. 31 Activity Diagram Monitoring Eksekutif Capaian Kinerja Wasbang' => '<b>Gambar 5. 32 Activity Diagram Monitoring Eksekutif Capaian Kinerja Wasbang</b>',
    'Gambar 5. 32 Activity Diagram Pengesahan Akhir & Tanda Tangan (TTD) Rekapitulasi Dinas' => '<b>Gambar 5. 33 Activity Diagram Pengesahan Akhir & Tanda Tangan (TTD) Rekapitulasi Dinas</b>',
    'Gambar 5. 33 Activity Diagram Cetak Dokumen Rekapitulasi Dinas' => '<b>Gambar 5. 34 Activity Diagram Cetak Dokumen Rekapitulasi Dinas</b>',
    'Gambar 5. 34 Activity Diagram Logout (Bapak Kepala Badan)' => '<b>Gambar 5. 35 Activity Diagram Logout (Bapak Kepala Badan)</b>',
];

// Iterate cells of tab_rinci_role
foreach ($tab_rinci->mxGraphModel->root->mxCell as $cell) {
    $cid = (string)$cell['id'];
    if ($cid === '0' || $cid === '1') continue;

    $val = (string)$cell['value'];
    $val_plain = strip_tags($val);

    // Check if this is Logout Staf Pelaksana (IDs 141 to 156)
    $num_id = (int)$cid;
    if ($num_id >= 141 && $num_id <= 156) {
        // Shift Logout down by +560 px to row 8 (y=3970)
        $override = null;
        if (isset($title_map[$val_plain])) {
            $override = $title_map[$val_plain];
        }
        import_cell_fixed($doc, $root, $cell, 560, 0, $override);
    } else {
        // Normal import
        $override = null;
        if (isset($title_map[$val_plain])) {
            $override = $title_map[$val_plain];
        }
        import_cell_fixed($doc, $root, $cell, 0, 0, $override);
    }
}

// -------------------------------------------------------------
// Add Gambar 5. 22: Validasi Izin Unduh Arsip (Staf Pelaksana)
// Column 1 at Row 7 (x = 50, y = 3410, w = 680, h = 490)
// -------------------------------------------------------------
$st_cells = [
    // Title
    ['id' => 'st_val_title', 'val' => '<b>Gambar 5. 22 Activity Diagram Validasi Izin Unduh Arsip (Staf Pelaksana Wasbang)</b>', 'style' => 'text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;whiteSpace=wrap;rounded=0;fontFamily=Segoe UI;fontSize=11;fontColor=#000000;fontStyle=1;', 'x' => 50, 'y' => 3384, 'w' => 680, 'h' => 22],
    // Outer Frame
    ['id' => 'st_val_frame', 'val' => '', 'style' => 'rounded=0;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.5;fillColor=none;', 'x' => 50, 'y' => 3410, 'w' => 680, 'h' => 490],
    // Lanes
    ['id' => 'st_val_lane1', 'val' => 'Staf Pelaksana Wasbang (Verifikator)', 'style' => 'rounded=0;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=10.5;fontStyle=1;align=center;verticalAlign=middle;', 'x' => 50, 'y' => 3410, 'w' => 340, 'h' => 30],
    ['id' => 'st_val_lane2', 'val' => 'Sistem Wasbang (Backend &amp; Database)', 'style' => 'rounded=0;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=10.5;fontStyle=1;align=center;verticalAlign=middle;', 'x' => 390, 'y' => 3410, 'w' => 340, 'h' => 30],
    // Divider
    ['id' => 'st_val_div', 'type' => 'edge', 'style' => 'endArrow=none;dashed=1;html=1;rounded=0;strokeColor=#000000;strokeWidth=1;dashPattern=5 4;', 'x1' => 390, 'y1' => 3440, 'x2' => 390, 'y2' => 3900],
    // Initial Node
    ['id' => 'st_val_start', 'val' => '', 'style' => 'ellipse;fillColor=#000000;strokeColor=#000000;', 'x' => 211, 'y' => 3450, 'w' => 18, 'h' => 18],
    // Step 1
    ['id' => 'st_val_s1', 'val' => 'Masuk Panel Staf Wasbang &amp;&#xa;Pilih Menu "Validasi Izin Unduh"', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 115, 'y' => 3482, 'w' => 210, 'h' => 32],
    // Step 2
    ['id' => 'st_val_s2', 'val' => 'Buka Tabel Validasi Izin Unduh', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 115, 'y' => 3532, 'w' => 210, 'h' => 30],
    // Step 3 (SYS)
    ['id' => 'st_val_s3', 'val' => 'Ambil Data dari wasbang_izin_unduhs&#xa;&amp; Render Daftar Antrean (Status \'pending\')', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 455, 'y' => 3532, 'w' => 210, 'h' => 32],
    // Step 4
    ['id' => 'st_val_s4', 'val' => 'Telaah Data &amp; Alasan Pemohon:&#xa;(Nama, Instansi, Kontak, Berkas, Alasan)', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 115, 'y' => 3582, 'w' => 210, 'h' => 34],
    // Decision
    ['id' => 'st_val_dec', 'val' => '', 'style' => 'rhombus;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9;fontStyle=1;', 'x' => 202, 'y' => 3634, 'w' => 36, 'h' => 30],
    // Step 5a (Setujui)
    ['id' => 'st_val_s5a', 'val' => 'Klik Tombol &quot;Setujui Izin&quot;', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 85, 'y' => 3682, 'w' => 125, 'h' => 32],
    // Step 6a (SYS)
    ['id' => 'st_val_s6a', 'val' => 'Update Status \'approved\' di DB,&#xa;Terbitkan Token Akses (Berlaku 7 Hari)', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 455, 'y' => 3682, 'w' => 210, 'h' => 34],
    // Step 5b (Tolak)
    ['id' => 'st_val_s5b', 'val' => 'Input Catatan Alasan Penolakan&#xa;&amp; Klik &quot;Tolak Izin&quot;', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 230, 'y' => 3734, 'w' => 140, 'h' => 34],
    // Step 6b (SYS)
    ['id' => 'st_val_s6b', 'val' => 'Update Status \'rejected\' &amp;&#xa;Simpan catatan_staf Penolakan ke DB', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 455, 'y' => 3734, 'w' => 210, 'h' => 34],
    // Step 7 (SYS)
    ['id' => 'st_val_s7', 'val' => 'Tampilkan Konfirmasi Hasil Validasi&#xa;&amp; Segarkan Tabel Antrean', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 455, 'y' => 3794, 'w' => 210, 'h' => 34],
    // End Node
    ['id' => 'st_val_end', 'val' => '', 'style' => 'ellipse;html=1;shape=endState;fillColor=#000000;strokeColor=#000000;strokeWidth=1.5;', 'x' => 549, 'y' => 3850, 'w' => 22, 'h' => 22],
];

// Edges for Validasi Staf
$st_edges = [
    ['id' => 'e_stval_1', 'src' => 'st_val_start', 'tgt' => 'st_val_s1'],
    ['id' => 'e_stval_2', 'src' => 'st_val_s1', 'tgt' => 'st_val_s2'],
    ['id' => 'e_stval_3', 'src' => 'st_val_s2', 'tgt' => 'st_val_s3'],
    ['id' => 'e_stval_4', 'src' => 'st_val_s3', 'tgt' => 'st_val_s4', 'pts' => [[560, 3570], [220, 3570]]],
    ['id' => 'e_stval_5', 'src' => 'st_val_s4', 'tgt' => 'st_val_dec'],
    ['id' => 'e_stval_6', 'src' => 'st_val_dec', 'tgt' => 'st_val_s5a', 'lbl' => '[Setujui]', 'pts' => [[147, 3649]]],
    ['id' => 'e_stval_7', 'src' => 'st_val_s5a', 'tgt' => 'st_val_s6a'],
    ['id' => 'e_stval_8', 'src' => 'st_val_dec', 'tgt' => 'st_val_s5b', 'lbl' => '[Tolak]', 'pts' => [[300, 3649]]],
    ['id' => 'e_stval_9', 'src' => 'st_val_s5b', 'tgt' => 'st_val_s6b'],
    ['id' => 'e_stval_10', 'src' => 'st_val_s6a', 'tgt' => 'st_val_s7'],
    ['id' => 'e_stval_11', 'src' => 'st_val_s6b', 'tgt' => 'st_val_s7', 'pts' => [[685, 3751], [685, 3811]]],
    ['id' => 'e_stval_12', 'src' => 'st_val_s7', 'tgt' => 'st_val_end'],
];

foreach ($st_cells as $sc) {
    $c = $doc->createElement('mxCell');
    $c->setAttribute('id', $sc['id']);
    if (isset($sc['type']) && $sc['type'] === 'edge') {
        $c->setAttribute('edge', '1');
        $c->setAttribute('parent', '1');
        $c->setAttribute('style', $sc['style']);
        $geo = $doc->createElement('mxGeometry');
        $geo->setAttribute('relative', '1');
        $geo->setAttribute('as', 'geometry');
        $srcP = $doc->createElement('mxPoint');
        $srcP->setAttribute('x', (string)$sc['x1']);
        $srcP->setAttribute('y', (string)$sc['y1']);
        $srcP->setAttribute('as', 'sourcePoint');
        $tgtP = $doc->createElement('mxPoint');
        $tgtP->setAttribute('x', (string)$sc['x2']);
        $tgtP->setAttribute('y', (string)$sc['y2']);
        $tgtP->setAttribute('as', 'targetPoint');
        $geo->appendChild($srcP);
        $geo->appendChild($tgtP);
        $c->appendChild($geo);
    } else {
        $c->setAttribute('value', $sc['val']);
        $c->setAttribute('style', $sc['style']);
        $c->setAttribute('vertex', '1');
        $c->setAttribute('parent', '1');
        $geo = $doc->createElement('mxGeometry');
        $geo->setAttribute('x', (string)$sc['x']);
        $geo->setAttribute('y', (string)$sc['y']);
        $geo->setAttribute('width', (string)$sc['w']);
        $geo->setAttribute('height', (string)$sc['h']);
        $geo->setAttribute('as', 'geometry');
        $c->appendChild($geo);
    }
    $root->appendChild($c);
}

foreach ($st_edges as $se) {
    $c = $doc->createElement('mxCell');
    $c->setAttribute('id', $se['id']);
    $c->setAttribute('edge', '1');
    $c->setAttribute('parent', '1');
    $c->setAttribute('source', $se['src']);
    $c->setAttribute('target', $se['tgt']);
    $c->setAttribute('style', 'edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;fontFamily=Segoe UI;fontSize=9;fontColor=#000000;labelBackgroundColor=none;');
    if (isset($se['lbl'])) {
        $c->setAttribute('value', $se['lbl']);
    }
    $geo = $doc->createElement('mxGeometry');
    $geo->setAttribute('relative', '1');
    $geo->setAttribute('as', 'geometry');
    if (isset($se['pts'])) {
        $arr = $doc->createElement('Array');
        $arr->setAttribute('as', 'points');
        foreach ($se['pts'] as $pt) {
            $p = $doc->createElement('mxPoint');
            $p->setAttribute('x', (string)$pt[0]);
            $p->setAttribute('y', (string)$pt[1]);
            $arr->appendChild($p);
        }
        $geo->appendChild($arr);
    }
    $c->appendChild($geo);
    $root->appendChild($c);
}

// -------------------------------------------------------------
// Add Gambar 5. 36: Pengajuan & Cek Status Izin Unduh (Free User)
// Column 4 at Row 1 (x = 2240, y = 50, w = 680, h = 490)
// -------------------------------------------------------------
$fu_cells = [
    // Title
    ['id' => 'fu_val_title', 'val' => '<b>Gambar 5. 36 Activity Diagram Pengajuan &amp; Cek Status Izin Unduh (Free User / Masyarakat)</b>', 'style' => 'text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;whiteSpace=wrap;rounded=0;fontFamily=Segoe UI;fontSize=11;fontColor=#000000;fontStyle=1;', 'x' => 2240, 'y' => 54, 'w' => 680, 'h' => 22],
    // Outer Frame
    ['id' => 'fu_val_frame', 'val' => '', 'style' => 'rounded=0;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.5;fillColor=none;', 'x' => 2240, 'y' => 80, 'w' => 680, 'h' => 490],
    // Lanes
    ['id' => 'fu_val_lane1', 'val' => 'Free User / Tamu / Masyarakat (Pemohon)', 'style' => 'rounded=0;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=10.5;fontStyle=1;align=center;verticalAlign=middle;', 'x' => 2240, 'y' => 80, 'w' => 340, 'h' => 30],
    ['id' => 'fu_val_lane2', 'val' => 'Sistem Wasbang (Backend &amp; Storage)', 'style' => 'rounded=0;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=10.5;fontStyle=1;align=center;verticalAlign=middle;', 'x' => 2580, 'y' => 80, 'w' => 340, 'h' => 30],
    // Divider
    ['id' => 'fu_val_div', 'type' => 'edge', 'style' => 'endArrow=none;dashed=1;html=1;rounded=0;strokeColor=#000000;strokeWidth=1;dashPattern=5 4;', 'x1' => 2580, 'y1' => 110, 'x2' => 2580, 'y2' => 570],
    // Initial State
    ['id' => 'fu_val_start', 'val' => '', 'style' => 'ellipse;fillColor=#000000;strokeColor=#000000;', 'x' => 2401, 'y' => 120, 'w' => 18, 'h' => 18],
    // Step 1
    ['id' => 'fu_val_s1', 'val' => 'Buka Detail Kegiatan &amp;&#xa;Direktori Arsip Dokumentasi', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 2305, 'y' => 150, 'w' => 210, 'h' => 32],
    // Step 2
    ['id' => 'fu_val_s2', 'val' => 'Klik Tombol &quot;Minta Izin Unduh&quot;', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 2305, 'y' => 198, 'w' => 210, 'h' => 30],
    // Step 3 (SYS)
    ['id' => 'fu_val_s3', 'val' => 'Tampilkan Modal Form Permohonan&#xa;Izin Unduh Berkas Dokumentasi', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 2645, 'y' => 198, 'w' => 210, 'h' => 30],
    // Step 4
    ['id' => 'fu_val_s4', 'val' => 'Isi Form: (Nama, Instansi, Kontak,&#xa;Pilihan Berkas, Alasan Keperluan)', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 2305, 'y' => 244, 'w' => 210, 'h' => 32],
    // Step 5
    ['id' => 'fu_val_s5', 'val' => 'Klik Tombol &quot;Kirim Permohonan&quot;', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 2305, 'y' => 290, 'w' => 210, 'h' => 30],
    // Step 6 (SYS)
    ['id' => 'fu_val_s6', 'val' => 'Simpan ke wasbang_izin_unduhs&#xa;&amp; Terbitkan Kode Tiket Pengajuan', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 2645, 'y' => 290, 'w' => 210, 'h' => 30],
    // Step 7
    ['id' => 'fu_val_s7', 'val' => 'Terima Kode Tiket (WBS-IZIN-XXXX)&#xa;&amp; Klik &quot;Cek Status Izin&quot;', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 2305, 'y' => 336, 'w' => 210, 'h' => 32],
    // Step 8 (SYS)
    ['id' => 'fu_val_s8', 'val' => 'Query Database &amp;&#xa;Cek Status Izin Unduh', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 2645, 'y' => 336, 'w' => 210, 'h' => 32],
    // Decision
    ['id' => 'fu_val_dec', 'val' => '', 'style' => 'rhombus;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9;fontStyle=1;', 'x' => 2732, 'y' => 384, 'w' => 36, 'h' => 28],
    // Step 9 (Tidak/Pending)
    ['id' => 'fu_val_s9_wait', 'val' => 'Tampilkan Status: &quot;Pending&quot;&#xa;atau &quot;Ditolak&quot; Beserta Catatan Staf', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 2645, 'y' => 426, 'w' => 210, 'h' => 30],
    // Step 10 (Ya/Disetujui)
    ['id' => 'fu_val_s10_ok', 'val' => 'Tampilkan Status &quot;Disetujui&quot; &amp;&#xa;Aktifkan Tombol &quot;Unduh Berkas&quot;', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 2645, 'y' => 470, 'w' => 210, 'h' => 30],
    // Step 11
    ['id' => 'fu_val_s11', 'val' => 'Klik Tombol &quot;Unduh Berkas&quot;', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 2305, 'y' => 470, 'w' => 210, 'h' => 30],
    // Step 12 (SYS)
    ['id' => 'fu_val_s12', 'val' => 'Verifikasi Token Akses (7 Hari) &amp;&#xa;Stream Download File Berkas Arsip', 'style' => 'rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;', 'x' => 2645, 'y' => 512, 'w' => 210, 'h' => 30],
    // End Node
    ['id' => 'fu_val_end', 'val' => '', 'style' => 'ellipse;html=1;shape=endState;fillColor=#000000;strokeColor=#000000;strokeWidth=1.5;', 'x' => 2739, 'y' => 550, 'w' => 18, 'h' => 18],
];

// Edges for Free User
$fu_edges = [
    ['id' => 'e_fuval_1', 'src' => 'fu_val_start', 'tgt' => 'fu_val_s1'],
    ['id' => 'e_fuval_2', 'src' => 'fu_val_s1', 'tgt' => 'fu_val_s2'],
    ['id' => 'e_fuval_3', 'src' => 'fu_val_s2', 'tgt' => 'fu_val_s3'],
    ['id' => 'e_fuval_4', 'src' => 'fu_val_s3', 'tgt' => 'fu_val_s4', 'pts' => [[2750, 236], [2410, 236]]],
    ['id' => 'e_fuval_5', 'src' => 'fu_val_s4', 'tgt' => 'fu_val_s5'],
    ['id' => 'e_fuval_6', 'src' => 'fu_val_s5', 'tgt' => 'fu_val_s6'],
    ['id' => 'e_fuval_7', 'src' => 'fu_val_s6', 'tgt' => 'fu_val_s7', 'pts' => [[2750, 328], [2410, 328]]],
    ['id' => 'e_fuval_8', 'src' => 'fu_val_s7', 'tgt' => 'fu_val_s8'],
    ['id' => 'e_fuval_9', 'src' => 'fu_val_s8', 'tgt' => 'fu_val_dec'],
    ['id' => 'e_fuval_10', 'src' => 'fu_val_dec', 'tgt' => 'fu_val_s9_wait', 'lbl' => '[Belum/Tolak]'],
    ['id' => 'e_fuval_11', 'src' => 'fu_val_dec', 'tgt' => 'fu_val_s10_ok', 'lbl' => '[Disetujui]', 'pts' => [[2610, 398], [2610, 485]]],
    ['id' => 'e_fuval_12', 'src' => 'fu_val_s10_ok', 'tgt' => 'fu_val_s11'],
    ['id' => 'e_fuval_13', 'src' => 'fu_val_s11', 'tgt' => 'fu_val_s12', 'pts' => [[2410, 527]]],
    ['id' => 'e_fuval_14', 'src' => 'fu_val_s12', 'tgt' => 'fu_val_end'],
    ['id' => 'e_fuval_15', 'src' => 'fu_val_s9_wait', 'tgt' => 'fu_val_end', 'pts' => [[2875, 441], [2875, 559]]],
];

foreach ($fu_cells as $fc) {
    $c = $doc->createElement('mxCell');
    $c->setAttribute('id', $fc['id']);
    if (isset($fc['type']) && $fc['type'] === 'edge') {
        $c->setAttribute('edge', '1');
        $c->setAttribute('parent', '1');
        $c->setAttribute('style', $fc['style']);
        $geo = $doc->createElement('mxGeometry');
        $geo->setAttribute('relative', '1');
        $geo->setAttribute('as', 'geometry');
        $srcP = $doc->createElement('mxPoint');
        $srcP->setAttribute('x', (string)$fc['x1']);
        $srcP->setAttribute('y', (string)$fc['y1']);
        $srcP->setAttribute('as', 'sourcePoint');
        $tgtP = $doc->createElement('mxPoint');
        $tgtP->setAttribute('x', (string)$fc['x2']);
        $tgtP->setAttribute('y', (string)$fc['y2']);
        $tgtP->setAttribute('as', 'targetPoint');
        $geo->appendChild($srcP);
        $geo->appendChild($tgtP);
        $c->appendChild($geo);
    } else {
        $c->setAttribute('value', $fc['val']);
        $c->setAttribute('style', $fc['style']);
        $c->setAttribute('vertex', '1');
        $c->setAttribute('parent', '1');
        $geo = $doc->createElement('mxGeometry');
        $geo->setAttribute('x', (string)$fc['x']);
        $geo->setAttribute('y', (string)$fc['y']);
        $geo->setAttribute('width', (string)$fc['w']);
        $geo->setAttribute('height', (string)$fc['h']);
        $geo->setAttribute('as', 'geometry');
        $c->appendChild($geo);
    }
    $root->appendChild($c);
}

foreach ($fu_edges as $fe) {
    $c = $doc->createElement('mxCell');
    $c->setAttribute('id', $fe['id']);
    $c->setAttribute('edge', '1');
    $c->setAttribute('parent', '1');
    $c->setAttribute('source', $fe['src']);
    $c->setAttribute('target', $fe['tgt']);
    $c->setAttribute('style', 'edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;fontFamily=Segoe UI;fontSize=9;fontColor=#000000;labelBackgroundColor=none;');
    if (isset($fe['lbl'])) {
        $c->setAttribute('value', $fe['lbl']);
    }
    $geo = $doc->createElement('mxGeometry');
    $geo->setAttribute('relative', '1');
    $geo->setAttribute('as', 'geometry');
    if (isset($fe['pts'])) {
        $arr = $doc->createElement('Array');
        $arr->setAttribute('as', 'points');
        foreach ($fe['pts'] as $pt) {
            $p = $doc->createElement('mxPoint');
            $p->setAttribute('x', (string)$pt[0]);
            $p->setAttribute('y', (string)$pt[1]);
            $arr->appendChild($p);
        }
        $geo->appendChild($arr);
    }
    $c->appendChild($geo);
    $root->appendChild($c);
}

$combined_xml = $doc->saveXML($model);

// Save single-tab standalone Draw.io file
$tab_file_xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" .
'<mxfile host="app.diagrams.net" modified="' . date('c') . '" agent="Draw.io" version="24.0.0" type="device">' . "\n" .
'  <diagram id="activity_diagram_gabungan" name="Activity Diagram">' . "\n" .
'    ' . $combined_xml . "\n" .
'  </diagram>' . "\n" .
'</mxfile>';

file_put_contents('public/docs/activity_diagram_tab_only.drawio', $tab_file_xml);
file_put_contents('public/docs/activity_diagram_gabungan_per_role.drawio', $tab_file_xml);
echo "Saved public/docs/activity_diagram_tab_only.drawio (" . strlen($tab_file_xml) . " bytes)\n";

// Update master activity_diagram_wasbang.drawio
$master_doc = new DOMDocument('1.0', 'UTF-8');
$master_doc->formatOutput = true;
$mxfile = $master_doc->createElement('mxfile');
$mxfile->setAttribute('host', 'app.diagrams.net');
$mxfile->setAttribute('modified', date('c'));
$mxfile->setAttribute('agent', 'Draw.io');
$mxfile->setAttribute('version', '24.0.0');
$mxfile->setAttribute('type', 'device');
$master_doc->appendChild($mxfile);

$d1 = $master_doc->createElement('diagram');
$d1->setAttribute('id', 'activity_diagram_tab');
$d1->setAttribute('name', 'Activity Diagram');
$d1->appendChild($master_doc->importNode($model, true));
$mxfile->appendChild($d1);

if ($tab_alur) {
    $d2 = $master_doc->createElement('diagram');
    $d2->setAttribute('id', 'tab_alur_role');
    $d2->setAttribute('name', 'Activity Alur per Role');
    $sub = new DOMDocument();
    $sub->loadXML($tab_alur->asXML());
    $d2->appendChild($master_doc->importNode($sub->getElementsByTagName('mxGraphModel')->item(0), true));
    $mxfile->appendChild($d2);
}

if ($tab_rinci) {
    $d3 = $master_doc->createElement('diagram');
    $d3->setAttribute('id', 'tab_rinci_role');
    $d3->setAttribute('name', 'Activity Rinci per Role');
    $sub = new DOMDocument();
    $sub->loadXML($tab_rinci->asXML());
    $d3->appendChild($master_doc->importNode($sub->getElementsByTagName('mxGraphModel')->item(0), true));
    $mxfile->appendChild($d3);
}

$master_xml = $master_doc->saveXML();
file_put_contents('activity_diagram_wasbang.drawio', $master_xml);
file_put_contents('public/docs/activity_diagram_wasbang.drawio', $master_xml);
echo "Updated master drawio files\n";

// Update sequence_diagram_wasbang.drawio
if (file_exists('sequence_diagram_wasbang.drawio')) {
    $seq_xml = simplexml_load_file('sequence_diagram_wasbang.drawio');
    $seq_doc = new DOMDocument('1.0', 'UTF-8');
    $seq_doc->formatOutput = true;
    $s_file = $seq_doc->createElement('mxfile');
    $s_file->setAttribute('host', 'app.diagrams.net');
    $s_file->setAttribute('modified', date('c'));
    $s_file->setAttribute('agent', 'Draw.io');
    $s_file->setAttribute('version', '24.0.0');
    $s_file->setAttribute('type', 'device');
    $seq_doc->appendChild($s_file);

    foreach ($seq_xml->diagram as $sd) {
        if ((string)$sd['id'] === 'sequence_diagram_tab') {
            $s1 = $seq_doc->createElement('diagram');
            $s1->setAttribute('id', 'sequence_diagram_tab');
            $s1->setAttribute('name', 'Sequence Diagram');
            $sub = new DOMDocument();
            $sub->loadXML($sd->asXML());
            $s1->appendChild($seq_doc->importNode($sub->getElementsByTagName('mxGraphModel')->item(0), true));
            $s_file->appendChild($s1);
            break;
        }
    }
    // Add the combined activity diagram tab
    $s2 = $seq_doc->createElement('diagram');
    $s2->setAttribute('id', 'tab_activity_gabungan');
    $s2->setAttribute('name', 'Activity Diagram');
    $s2->appendChild($seq_doc->importNode($model, true));
    $s_file->appendChild($s2);

    $seq_doc->save('sequence_diagram_wasbang.drawio');
    $seq_doc->save('public/docs/sequence_diagram_wasbang.drawio');
    echo "Updated sequence_diagram_wasbang.drawio with fixed combined activity diagram\n";
}
