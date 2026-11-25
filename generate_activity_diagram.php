<?php
/**
 * Generator Activity Diagram Modul Wasbang Bakesbangpol Tanah Laut
 * Menghasilkan:
 * 1. Draw.io XML untuk 2 Alur Baru (Free User & Staf Pelaksana Validasi)
 * 2. Draw.io XML Multi-tab & Tab Lengkap
 * 3. Gambar SVG Transparan HD (Vektor Murni)
 */

function build_new_activity_xml(): string {
    $xml = <<<'XML'
<mxGraphModel dx="1600" dy="1000" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1510" pageHeight="820" math="0" shadow="0">
  <root>
    <mxCell id="0"/>
    <mxCell id="1" parent="0"/>

    <!-- ================================================================= -->
    <!-- DIAGRAM 1 (KIRI): GAMBAR 5. 35 ALUR FREE USER (MINTA IZIN & UNDUH) -->
    <!-- ================================================================= -->
    <mxCell id="fu_title" value="&lt;b&gt;Gambar 5. 35 Activity Diagram Pengajuan &amp; Cek Status Izin Unduh (Free User / Masyarakat)&lt;/b&gt;" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;whiteSpace=wrap;rounded=0;fontFamily=Segoe UI;fontSize=11;fontColor=#000000;fontStyle=1;" vertex="1" parent="1">
      <mxGeometry x="50" y="24" width="680" height="22" as="geometry"/>
    </mxCell>
    
    <!-- Outer Bounding Box -->
    <mxCell id="fu_frame" value="" style="rounded=0;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.5;fillColor=none;" vertex="1" parent="1">
      <mxGeometry x="50" y="50" width="680" height="740" as="geometry"/>
    </mxCell>
    
    <!-- Swimlane Headers -->
    <mxCell id="fu_lane1" value="Free User / Tamu / Masyarakat (Pemohon)" style="rounded=0;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=10.5;fontStyle=1;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="50" y="50" width="340" height="30" as="geometry"/>
    </mxCell>
    <mxCell id="fu_lane2" value="Sistem Wasbang (Backend &amp; Storage)" style="rounded=0;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=10.5;fontStyle=1;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="390" y="50" width="340" height="30" as="geometry"/>
    </mxCell>
    
    <!-- Dashed Divider -->
    <mxCell id="fu_divider" value="" style="endArrow=none;dashed=1;html=1;rounded=0;strokeColor=#000000;strokeWidth=1;dashPattern=5 4;" edge="1" parent="1">
      <mxGeometry relative="1" as="geometry">
        <mxPoint x="390" y="80" as="sourcePoint"/>
        <mxPoint x="390" y="790" as="targetPoint"/>
      </mxGeometry>
    </mxCell>

    <!-- Initial State -->
    <mxCell id="fu_start" value="" style="ellipse;fillColor=#000000;strokeColor=#000000;" vertex="1" parent="1">
      <mxGeometry x="211" y="95" width="18" height="18" as="geometry"/>
    </mxCell>

    <!-- Action 1: Buka Detail Kegiatan -->
    <mxCell id="fu_step1" value="Buka Detail Kegiatan &amp;&#xa;Direktori Arsip Dokumentasi" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="115" y="138" width="210" height="36" as="geometry"/>
    </mxCell>

    <!-- Action 2: Klik Tombol Minta Izin Unduh -->
    <mxCell id="fu_step2" value="Klik Tombol &quot;Minta Izin Unduh&quot;" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="115" y="198" width="210" height="34" as="geometry"/>
    </mxCell>

    <!-- Action 3: Tampilkan Form Permohonan (Sistem) -->
    <mxCell id="fu_step3" value="Tampilkan Modal Form Permohonan&#xa;Izin Unduh Berkas Dokumentasi" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="455" y="198" width="210" height="34" as="geometry"/>
    </mxCell>

    <!-- Action 4: Isi Form Data Pemohon -->
    <mxCell id="fu_step4" value="Isi Form Permohonan:&#xa;(Nama, Instansi, Kontak, Berkas, Alasan)" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="115" y="258" width="210" height="36" as="geometry"/>
    </mxCell>

    <!-- Action 5: Kirim Permohonan -->
    <mxCell id="fu_step5" value="Klik Tombol &quot;Kirim Permohonan&quot;" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="115" y="318" width="210" height="34" as="geometry"/>
    </mxCell>

    <!-- Action 6: Simpan Data & Terbitkan Kode Tiket (Sistem) -->
    <mxCell id="fu_step6" value="Simpan ke wasbang_izin_unduhs&#xa;&amp; Terbitkan Kode Tiket Permohonan" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="455" y="318" width="210" height="34" as="geometry"/>
    </mxCell>

    <!-- Action 7: Terima Kode Tiket -->
    <mxCell id="fu_step7" value="Terima &amp; Catat Kode Tiket&#xa;(Contoh: WBS-IZIN-2026-0001)" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="115" y="378" width="210" height="36" as="geometry"/>
    </mxCell>

    <!-- Action 8: Cek Status Izin -->
    <mxCell id="fu_step8" value="Input Kode Tiket &amp;&#xa;Klik &quot;Cek Status Izin&quot;" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="115" y="440" width="210" height="36" as="geometry"/>
    </mxCell>

    <!-- Action 9: Validasi Status di DB (Sistem) -->
    <mxCell id="fu_step9" value="Query Status Izin Unduh&#xa;Berdasarkan Kode Tiket" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="455" y="440" width="210" height="36" as="geometry"/>
    </mxCell>

    <!-- Decision: Status Disetujui? -->
    <mxCell id="fu_dec" value="" style="rhombus;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9;fontStyle=1;" vertex="1" parent="1">
      <mxGeometry x="542" y="500" width="36" height="32" as="geometry"/>
    </mxCell>

    <!-- Branch Tidak: Status Pending / Ditolak -->
    <mxCell id="fu_step10_wait" value="Tampilkan Status: &quot;Pending&quot;&#xa;atau &quot;Ditolak&quot; Beserta Catatan Staf" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="455" y="556" width="210" height="36" as="geometry"/>
    </mxCell>

    <!-- Branch Ya: Status Disetujui -->
    <mxCell id="fu_step11_ok" value="Tampilkan Status &quot;Disetujui&quot; &amp;&#xa;Aktifkan Tombol &quot;Unduh Berkas&quot;" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="455" y="618" width="210" height="36" as="geometry"/>
    </mxCell>

    <!-- Action 12: Klik Tombol Unduh Berkas -->
    <mxCell id="fu_step12" value="Klik Tombol &quot;Unduh Berkas&quot;" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="115" y="618" width="210" height="36" as="geometry"/>
    </mxCell>

    <!-- Action 13: Streaming Download File (Sistem) -->
    <mxCell id="fu_step13" value="Verifikasi Token Akses Aktif &amp;&#xa;Kirim Unduhan File Arsip (Download)" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="455" y="680" width="210" height="36" as="geometry"/>
    </mxCell>

    <!-- Final State -->
    <mxCell id="fu_end" value="" style="ellipse;html=1;shape=endState;fillColor=#000000;strokeColor=#000000;strokeWidth=1.5;" vertex="1" parent="1">
      <mxGeometry x="549" y="742" width="22" height="22" as="geometry"/>
    </mxCell>

    <!-- Edges FU -->
    <mxCell id="e_fu_1" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_start" target="fu_step1"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_fu_2" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_step1" target="fu_step2"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_fu_3" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_step2" target="fu_step3"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_fu_4" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_step3" target="fu_step4"><mxGeometry relative="1" as="geometry"><Array as="points"><mxPoint x="560" y="244"/><mxPoint x="220" y="244"/></Array></mxGeometry></mxCell>
    <mxCell id="e_fu_5" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_step4" target="fu_step5"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_fu_6" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_step5" target="fu_step6"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_fu_7" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_step6" target="fu_step7"><mxGeometry relative="1" as="geometry"><Array as="points"><mxPoint x="560" y="364"/><mxPoint x="220" y="364"/></Array></mxGeometry></mxCell>
    <mxCell id="e_fu_8" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_step7" target="fu_step8"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_fu_9" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_step8" target="fu_step9"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_fu_10" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_step9" target="fu_dec"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_fu_11" value="[Belum / Ditolak]" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;fontFamily=Segoe UI;fontSize=9;fontColor=#000000;labelBackgroundColor=none;" edge="1" parent="1" source="fu_dec" target="fu_step10_wait"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_fu_12" value="[Disetujui]" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;fontFamily=Segoe UI;fontSize=9;fontColor=#000000;labelBackgroundColor=none;" edge="1" parent="1" source="fu_dec" target="fu_step11_ok"><mxGeometry relative="1" as="geometry"><Array as="points"><mxPoint x="420" y="516"/><mxPoint x="420" y="636"/></Array></mxGeometry></mxCell>
    <mxCell id="e_fu_13" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_step11_ok" target="fu_step12"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_fu_14" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_step12" target="fu_step13"><mxGeometry relative="1" as="geometry"><Array as="points"><mxPoint x="220" y="698"/></Array></mxGeometry></mxCell>
    <mxCell id="e_fu_15" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_step13" target="fu_end"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_fu_16" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="fu_step10_wait" target="fu_end"><mxGeometry relative="1" as="geometry"><Array as="points"><mxPoint x="695" y="574"/><mxPoint x="695" y="753"/></Array></mxGeometry></mxCell>

    <!-- ================================================================= -->
    <!-- DIAGRAM 2 (KANAN): GAMBAR 5. 36 ALUR STAF PELAKSANA (VALIDASI)     -->
    <!-- ================================================================= -->
    <mxCell id="st_title" value="&lt;b&gt;Gambar 5. 36 Activity Diagram Validasi Izin Unduh Arsip (Staf Pelaksana Wasbang)&lt;/b&gt;" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;whiteSpace=wrap;rounded=0;fontFamily=Segoe UI;fontSize=11;fontColor=#000000;fontStyle=1;" vertex="1" parent="1">
      <mxGeometry x="780" y="24" width="680" height="22" as="geometry"/>
    </mxCell>

    <!-- Outer Bounding Box -->
    <mxCell id="st_frame" value="" style="rounded=0;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.5;fillColor=none;" vertex="1" parent="1">
      <mxGeometry x="780" y="50" width="680" height="740" as="geometry"/>
    </mxCell>

    <!-- Swimlane Headers -->
    <mxCell id="st_lane1" value="Staf Pelaksana Wasbang (Verifikator)" style="rounded=0;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=10.5;fontStyle=1;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="780" y="50" width="340" height="30" as="geometry"/>
    </mxCell>
    <mxCell id="st_lane2" value="Sistem Wasbang (Backend &amp; Database)" style="rounded=0;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=10.5;fontStyle=1;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="1120" y="50" width="340" height="30" as="geometry"/>
    </mxCell>

    <!-- Dashed Divider -->
    <mxCell id="st_divider" value="" style="endArrow=none;dashed=1;html=1;rounded=0;strokeColor=#000000;strokeWidth=1;dashPattern=5 4;" edge="1" parent="1">
      <mxGeometry relative="1" as="geometry">
        <mxPoint x="1120" y="80" as="sourcePoint"/>
        <mxPoint x="1120" y="790" as="targetPoint"/>
      </mxGeometry>
    </mxCell>

    <!-- Initial State -->
    <mxCell id="st_start" value="" style="ellipse;fillColor=#000000;strokeColor=#000000;" vertex="1" parent="1">
      <mxGeometry x="941" y="95" width="18" height="18" as="geometry"/>
    </mxCell>

    <!-- Action 1: Masuk Panel Staf Wasbang -->
    <mxCell id="st_step1" value="Masuk Panel Staf Wasbang &amp;&#xa;Pilih Menu &quot;Validasi Izin Unduh&quot;" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="845" y="138" width="210" height="36" as="geometry"/>
    </mxCell>

    <!-- Action 2: Buka Tabel Validasi -->
    <mxCell id="st_step2" value="Buka Tabel Validasi Izin Unduh" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="845" y="198" width="210" height="34" as="geometry"/>
    </mxCell>

    <!-- Action 3: Tampilkan Antrean Permohonan (Sistem) -->
    <mxCell id="st_step3" value="Ambil Data dari wasbang_izin_unduhs&#xa;&amp; Render Daftar Antrean (Status &apos;pending&apos;)" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="1185" y="198" width="210" height="36" as="geometry"/>
    </mxCell>

    <!-- Action 4: Telaah Data & Alasan Pemohon -->
    <mxCell id="st_step4" value="Telaah Data &amp; Alasan Pemohon:&#xa;(Nama, Instansi, Kontak, Berkas, Alasan)" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="845" y="260" width="210" height="38" as="geometry"/>
    </mxCell>

    <!-- Decision: Keputusan Validasi Staf -->
    <mxCell id="st_dec" value="" style="rhombus;whiteSpace=wrap;html=1;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9;fontStyle=1;" vertex="1" parent="1">
      <mxGeometry x="932" y="325" width="36" height="32" as="geometry"/>
    </mxCell>

    <!-- Branch Setujui: Tombol Setuju -->
    <mxCell id="st_step5a" value="Klik Tombol &quot;Setujui Izin&quot;" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="800" y="390" width="140" height="36" as="geometry"/>
    </mxCell>

    <!-- Action 6a: Terbitkan Token Akses 7 Hari (Sistem) -->
    <mxCell id="st_step6a" value="Update Status &apos;approved&apos; di DB,&#xa;Terbitkan Token Akses (Berlaku 7 Hari)&#xa;&amp; Catat approved_by (ID Staf)" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="1185" y="388" width="210" height="42" as="geometry"/>
    </mxCell>

    <!-- Branch Tolak: Tulis Alasan & Tolak -->
    <mxCell id="st_step5b" value="Tulis Alasan Penolakan di Form&#xa;&amp; Klik Tombol &quot;Tolak Izin&quot;" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="955" y="468" width="150" height="40" as="geometry"/>
    </mxCell>

    <!-- Action 6b: Update Status Rejected (Sistem) -->
    <mxCell id="st_step6b" value="Update Status &apos;rejected&apos; &amp;&#xa;Simpan catatan_staf Penolakan ke DB" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="1185" y="468" width="210" height="40" as="geometry"/>
    </mxCell>

    <!-- Action 7: Tampilkan Konfirmasi (Sistem) -->
    <mxCell id="st_step7" value="Tampilkan Notifikasi Konfirmasi:&#xa;&quot;Izin Berhasil Diproses (Disetujui/Ditolak)&quot;" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="1185" y="550" width="210" height="38" as="geometry"/>
    </mxCell>

    <!-- Action 8: Muat Ulang Tabel (Sistem) -->
    <mxCell id="st_step8" value="Segarkan Tabel Validasi Izin Unduh&#xa;&amp; Perbarui Badge Notifikasi Antrean" style="rounded=1;whiteSpace=wrap;html=1;arcSize=30;strokeColor=#000000;strokeWidth=1.2;fillColor=none;fontColor=#000000;fontFamily=Segoe UI;fontSize=9.5;align=center;verticalAlign=middle;" vertex="1" parent="1">
      <mxGeometry x="1185" y="618" width="210" height="36" as="geometry"/>
    </mxCell>

    <!-- Final State -->
    <mxCell id="st_end" value="" style="ellipse;html=1;shape=endState;fillColor=#000000;strokeColor=#000000;strokeWidth=1.5;" vertex="1" parent="1">
      <mxGeometry x="1279" y="688" width="22" height="22" as="geometry"/>
    </mxCell>

    <!-- Edges ST -->
    <mxCell id="e_st_1" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="st_start" target="st_step1"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_st_2" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="st_step1" target="st_step2"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_st_3" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="st_step2" target="st_step3"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_st_4" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="st_step3" target="st_step4"><mxGeometry relative="1" as="geometry"><Array as="points"><mxPoint x="1290" y="246"/><mxPoint x="950" y="246"/></Array></mxGeometry></mxCell>
    <mxCell id="e_st_5" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="st_step4" target="st_dec"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_st_6" value="[Setujui]" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;fontFamily=Segoe UI;fontSize=9;fontColor=#000000;labelBackgroundColor=none;" edge="1" parent="1" source="st_dec" target="st_step5a"><mxGeometry relative="1" as="geometry"><Array as="points"><mxPoint x="870" y="341"/></Array></mxGeometry></mxCell>
    <mxCell id="e_st_7" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="st_step5a" target="st_step6a"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_st_8" value="[Tolak]" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;fontFamily=Segoe UI;fontSize=9;fontColor=#000000;labelBackgroundColor=none;" edge="1" parent="1" source="st_dec" target="st_step5b"><mxGeometry relative="1" as="geometry"><Array as="points"><mxPoint x="1030" y="341"/></Array></mxGeometry></mxCell>
    <mxCell id="e_st_9" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="st_step5b" target="st_step6b"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_st_10" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="st_step6a" target="st_step7"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_st_11" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="st_step6b" target="st_step7"><mxGeometry relative="1" as="geometry"><Array as="points"><mxPoint x="1415" y="488"/><mxPoint x="1415" y="569"/></Array></mxGeometry></mxCell>
    <mxCell id="e_st_12" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="st_step7" target="st_step8"><mxGeometry relative="1" as="geometry"/></mxCell>
    <mxCell id="e_st_13" value="" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=open;endSize=6;strokeColor=#000000;strokeWidth=1.2;" edge="1" parent="1" source="st_step8" target="st_end"><mxGeometry relative="1" as="geometry"/></mxCell>

  </root>
</mxGraphModel>
XML;
    return $xml;
}

// Generate standalone tab file
$tab_xml_content = build_new_activity_xml();
$full_file_xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" .
'<mxfile host="app.diagrams.net" modified="2026-11-26T00:00:00+00:00" agent="Draw.io" version="24.0.0" type="device">' . "\n" .
'  <diagram id="activity_izin_unduh" name="Activity Diagram">' . "\n" .
'    ' . $tab_xml_content . "\n" .
'  </diagram>' . "\n" .
'</mxfile>';

file_put_contents('public/docs/activity_diagram_tab_only.drawio', $full_file_xml);
echo "Wrote public/docs/activity_diagram_tab_only.drawio (" . strlen($full_file_xml) . " bytes)\n";

// Update activity_diagram_wasbang.drawio & public/docs/activity_diagram_wasbang.drawio
// We will add the new tab as Tab 1 or Tab 3, or update existing tabs!
$orig_xml = simplexml_load_file('activity_diagram_wasbang.drawio');
// Let's create an updated multi-tab file with:
// Tab 1: Activity Alur per Role
// Tab 2: Activity Rinci per Role (now includes Gambar 5.35 and 5.36)
// Tab 3: Activity Diagram (Tab Baru Perizinan Unduh)
$new_doc = new DOMDocument('1.0', 'UTF-8');
$new_doc->formatOutput = true;
$mxfile = $new_doc->createElement('mxfile');
$mxfile->setAttribute('host', 'app.diagrams.net');
$mxfile->setAttribute('modified', date('c'));
$mxfile->setAttribute('agent', 'Draw.io');
$mxfile->setAttribute('version', '24.0.0');
$mxfile->setAttribute('type', 'device');
$new_doc->appendChild($mxfile);

// Tab 1: "Activity Diagram" (The newly requested diagrams tab - ready for single-tab users)
$diag1 = $new_doc->createElement('diagram');
$diag1->setAttribute('id', 'activity_izin_unduh_tab');
$diag1->setAttribute('name', 'Activity Diagram');
$model_doc = new DOMDocument();
$model_doc->loadXML($tab_xml_content);
$imported_model = $new_doc->importNode($model_doc->documentElement, true);
$diag1->appendChild($imported_model);
$mxfile->appendChild($diag1);

// Tab 2: Existing Tab "Activity Alur per Role"
foreach ($orig_xml->diagram as $d) {
    if ((string)$d['id'] === 'tab_alur_role') {
        $diag2 = $new_doc->createElement('diagram');
        $diag2->setAttribute('id', (string)$d['id']);
        $diag2->setAttribute('name', (string)$d['name']);
        $subdoc = new DOMDocument();
        $subdoc->loadXML($d->asXML());
        $sub_model = $subdoc->getElementsByTagName('mxGraphModel')->item(0);
        $imported = $new_doc->importNode($sub_model, true);
        $diag2->appendChild($imported);
        $mxfile->appendChild($diag2);
        break;
    }
}

// Tab 3: Existing Tab "Activity Rinci per Role"
foreach ($orig_xml->diagram as $d) {
    if ((string)$d['id'] === 'tab_rinci_role') {
        $diag3 = $new_doc->createElement('diagram');
        $diag3->setAttribute('id', (string)$d['id']);
        $diag3->setAttribute('name', (string)$d['name']);
        $subdoc = new DOMDocument();
        $subdoc->loadXML($d->asXML());
        $sub_model = $subdoc->getElementsByTagName('mxGraphModel')->item(0);
        $imported = $new_doc->importNode($sub_model, true);
        $diag3->appendChild($imported);
        $mxfile->appendChild($diag3);
        break;
    }
}

$updated_master_xml = $new_doc->saveXML();
file_put_contents('activity_diagram_wasbang.drawio', $updated_master_xml);
file_put_contents('public/docs/activity_diagram_wasbang.drawio', $updated_master_xml);
echo "Updated activity_diagram_wasbang.drawio and public/docs/activity_diagram_wasbang.drawio\n";

// Also update sequence_diagram_wasbang.drawio to include this updated activity tab
if (file_exists('sequence_diagram_wasbang.drawio')) {
    $seq_xml = simplexml_load_file('sequence_diagram_wasbang.drawio');
    $seq_doc = new DOMDocument('1.0', 'UTF-8');
    $seq_doc->formatOutput = true;
    $s_mxfile = $seq_doc->createElement('mxfile');
    $s_mxfile->setAttribute('host', 'app.diagrams.net');
    $s_mxfile->setAttribute('modified', date('c'));
    $s_mxfile->setAttribute('agent', 'Draw.io');
    $s_mxfile->setAttribute('version', '24.0.0');
    $s_mxfile->setAttribute('type', 'device');
    $seq_doc->appendChild($s_mxfile);

    // Keep Sequence Diagram tab
    foreach ($seq_xml->diagram as $sd) {
        if ((string)$sd['id'] === 'sequence_diagram_tab') {
            $s_diag = $seq_doc->createElement('diagram');
            $s_diag->setAttribute('id', (string)$sd['id']);
            $s_diag->setAttribute('name', (string)$sd['name']);
            $s_sub = new DOMDocument();
            $s_sub->loadXML($sd->asXML());
            $s_imported = $seq_doc->importNode($s_sub->getElementsByTagName('mxGraphModel')->item(0), true);
            $s_diag->appendChild($s_imported);
            $s_mxfile->appendChild($s_diag);
            break;
        }
    }
    // Add Activity Diagram tab (New Perizinan)
    $s_diag_act = $seq_doc->createElement('diagram');
    $s_diag_act->setAttribute('id', 'tab_activity_izin');
    $s_diag_act->setAttribute('name', 'Activity Diagram');
    $s_diag_act->appendChild($seq_doc->importNode($model_doc->documentElement, true));
    $s_mxfile->appendChild($s_diag_act);

    // Keep Alur Role & Rinci
    foreach ($seq_xml->diagram as $sd) {
        if ((string)$sd['id'] !== 'sequence_diagram_tab') {
            $s_diag2 = $seq_doc->createElement('diagram');
            $s_diag2->setAttribute('id', (string)$sd['id']);
            $s_diag2->setAttribute('name', (string)$sd['name']);
            $s_sub2 = new DOMDocument();
            $s_sub2->loadXML($sd->asXML());
            $s_imported2 = $seq_doc->importNode($s_sub2->getElementsByTagName('mxGraphModel')->item(0), true);
            $s_diag2->appendChild($s_imported2);
            $s_mxfile->appendChild($s_diag2);
        }
    }
    $seq_doc->save('sequence_diagram_wasbang.drawio');
    $seq_doc->save('public/docs/sequence_diagram_wasbang.drawio');
    echo "Updated sequence_diagram_wasbang.drawio with Activity Diagram tab\n";
}
