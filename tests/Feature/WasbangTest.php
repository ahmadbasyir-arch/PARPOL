<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WasbangKegiatan;
use Database\Seeders\UserSeeder;
use Database\Seeders\WasbangKegiatanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class WasbangTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test halaman utama Wasbang dapat diakses secara publik (Free User / Peserta tanpa login)
     */
    public function test_wasbang_index_returns_successful_response(): void
    {
        $this->seed(WasbangKegiatanSeeder::class);

        $response = $this->get(route('wasbang.index'));

        $response->assertStatus(200);
        $response->assertSee('WASBANG TANAH LAUT');
        $response->assertSee('Bidang Bina Ideologi, Wawasan Kebangsaan');
        $response->assertSee('Pengarsipan Dokumentasi');
        $response->assertSee('Sosialisasi Penguatan 4 Konsensus Dasar Kebangsaan');
        $response->assertSee('Pemusatan Diklat Lapangan Calon Pasukan Pengibar Bendera Pusaka');
        // Mode Publik / Peserta Kegiatan (Free User)
        $response->assertSee('Portal Galeri Dokumentasi Terbuka Wasbang');
        $response->assertSee('Mode Tamu &amp; Peserta Kegiatan', false);
        // Pastikan ada switcher dropdown ke SIPARPOL
        $response->assertSee('SIPARPOL TANAH LAUT');
    }

    /**
     * Test halaman utama Parpol tetap berjalan utuh dan memiliki dropdown switcher ke Wasbang
     */
    public function test_parpol_home_has_switcher_to_wasbang(): void
    {
        $response = $this->get(route('parpol.home'));

        $response->assertStatus(200);
        $response->assertSee('SIPARPOL TANAH LAUT');
        $response->assertSee('WASBANG TANAH LAUT');
        $response->assertSee(route('wasbang.index'));
    }

    /**
     * Test halaman cetak rekapitulasi Wasbang memuat tanda tangan resmi Kaban dan Kabid
     */
    public function test_wasbang_cetak_returns_successful_response(): void
    {
        $this->seed(WasbangKegiatanSeeder::class);

        $response = $this->get(route('wasbang.cetak'));

        $response->assertStatus(200);
        $response->assertSee('REKAPITULASI PENGARSIPAN DOKUMENTASI LAPORAN KEGIATAN LUAR LAPANGAN');
        $response->assertSee('PEMERINTAH KABUPATEN TANAH LAUT');
        $response->assertSee('H. Bambang Kusdariman, S.I.P., M.Si.');
        $response->assertSee('19680818 199010 1 003');
        $response->assertSee('Auranti Muraya Purihaningrum, S.STP.');
        $response->assertSee('198605022004122001');
    }

    /**
     * Test halaman cetak detail berita acara tunggal memuat pengesahan Ibu Kabid
     */
    public function test_wasbang_cetak_detail_returns_successful_response(): void
    {
        $this->seed(WasbangKegiatanSeeder::class);
        $kegiatan = WasbangKegiatan::first();

        $response = $this->get(route('wasbang.cetak.detail', $kegiatan->id));

        $response->assertStatus(200);
        $response->assertSee('BERITA ACARA & LEMBAR LAPORAN DOKUMENTASI KEGIATAN LUAR');
        $response->assertSee($kegiatan->nama_kegiatan);
        $response->assertSee('Auranti Muraya Purihaningrum, S.STP.');
        $response->assertSee('198605022004122001');
    }

    /**
     * Test Staf Wasbang dapat mengarsipkan dokumentasi kegiatan baru
     */
    public function test_staf_wasbang_can_store_new_activity(): void
    {
        $staf = User::create([
            'name' => 'Staf Pelaksana Bidang Wasbang',
            'email' => 'wasbang@tanahlautkab.go.id',
            'nip' => '19951015 202203 1 002',
            'jabatan' => 'Staf Pelaksana Pengarsipan',
            'password' => bcrypt('password123'),
            'role' => 'staf_wasbang',
        ]);

        $data = [
            'nama_kegiatan' => 'Penyuluhan Wawasan Nusantara di Kecamatan Jorong',
            'kategori' => 'Wawasan Kebangsaan',
            'tanggal' => '2026-11-05',
            'waktu' => '08:30 - 12:00 WITA',
            'lokasi' => 'Aula Terbuka Kantor Camat Jorong',
            'sasaran_peserta' => '80 Tokoh Masyarakat dan Pemuda',
            'pelaksana' => 'Subbidang Bina Ideologi Bakesbangpol',
            'rincian' => 'Sosialisasi penguatan nilai persatuan dan kesatuan bangsa di wilayah selatan Kabupaten Tanah Laut.',
            'status' => 'Selesai Dilaksanakan',
        ];

        $response = $this->actingAs($staf)->post(route('wasbang.store'), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('wasbang_kegiatans', [
            'nama_kegiatan' => 'Penyuluhan Wawasan Nusantara di Kecamatan Jorong',
            'hari' => 'Kamis',
        ]);
    }

    /**
     * Test tamu / Free User tidak dapat menambah arsip kegiatan (harus login sebagai staf)
     */
    public function test_guest_cannot_store_activity(): void
    {
        $data = [
            'nama_kegiatan' => 'Kegiatan Ilegal Tanpa Login',
            'kategori' => 'Wawasan Kebangsaan',
            'tanggal' => '2026-11-05',
            'lokasi' => 'Pelaihari',
            'rincian' => 'Testing unauthorized store',
            'status' => 'Selesai Dilaksanakan',
        ];

        $response = $this->post(route('wasbang.store'), $data);

        $response->assertRedirect(route('wasbang.login'));
        $this->assertDatabaseMissing('wasbang_kegiatans', [
            'nama_kegiatan' => 'Kegiatan Ilegal Tanpa Login',
        ]);
    }

    /**
     * Test Staf Wasbang dapat menghapus arsip kegiatan
     */
    public function test_staf_wasbang_can_delete_activity(): void
    {
        $this->seed(WasbangKegiatanSeeder::class);
        $kegiatan = WasbangKegiatan::first();

        $staf = User::create([
            'name' => 'Staf Pelaksana Bidang Wasbang',
            'email' => 'wasbang@tanahlautkab.go.id',
            'nip' => '19951015 202203 1 002',
            'password' => bcrypt('password123'),
            'role' => 'staf_wasbang',
        ]);

        $response = $this->actingAs($staf)->delete(route('wasbang.destroy', $kegiatan->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('wasbang_kegiatans', [
            'id' => $kegiatan->id,
        ]);
    }

    /**
     * Test tamu / Free User tidak dapat menghapus arsip kegiatan
     */
    public function test_guest_cannot_delete_activity(): void
    {
        $this->seed(WasbangKegiatanSeeder::class);
        $kegiatan = WasbangKegiatan::first();

        $response = $this->delete(route('wasbang.destroy', $kegiatan->id));

        $response->assertRedirect(route('wasbang.login'));
        $this->assertDatabaseHas('wasbang_kegiatans', [
            'id' => $kegiatan->id,
        ]);
    }

    /**
     * Test Staf Wasbang dapat mengedit / memperbarui arsip kegiatan
     */
    public function test_staf_wasbang_can_update_activity(): void
    {
        $this->seed(WasbangKegiatanSeeder::class);
        $kegiatan = WasbangKegiatan::first();

        $staf = User::create([
            'name' => 'Staf Pelaksana Bidang Wasbang',
            'email' => 'wasbang@tanahlautkab.go.id',
            'nip' => '19951015 202203 1 002',
            'password' => bcrypt('password123'),
            'role' => 'staf_wasbang',
        ]);

        $updateData = [
            'nama_kegiatan' => 'Penjaringan Calon Paskibraka di SMA & Pesantren Kintap (Revisi)',
            'kategori' => 'Penjaringan & Seleksi Paskibraka (SMA/SMK/Pesantren)',
            'tanggal' => '2026-11-12',
            'waktu' => '08:00 - 13:00 WITA',
            'lokasi' => 'SMAN 1 Kintap & Pesantren Al-Kautsar',
            'sasaran_peserta' => 'Siswa SMA dan Santri Aliyah Kintap',
            'pelaksana' => 'Tim Bidang BIW, Pelatih & Pamong',
            'rincian' => 'Data rincian telah diperbarui oleh staf lapangan setelah perbaikan administrasi.',
            'status' => 'Selesai Dilaksanakan',
        ];

        $response = $this->actingAs($staf)->put(route('wasbang.update', $kegiatan->id), $updateData);

        $response->assertRedirect();
        $this->assertDatabaseHas('wasbang_kegiatans', [
            'id' => $kegiatan->id,
            'nama_kegiatan' => 'Penjaringan Calon Paskibraka di SMA & Pesantren Kintap (Revisi)',
            'lokasi' => 'SMAN 1 Kintap & Pesantren Al-Kautsar',
        ]);
    }

    /**
     * Test Staf Wasbang dapat mengganti dan menghapus berkas surat dinas / SPJ / LPJ
     */
    public function test_staf_wasbang_can_replace_and_delete_spj_document(): void
    {
        $this->seed(WasbangKegiatanSeeder::class);
        $kegiatan = WasbangKegiatan::first();

        $staf = User::create([
            'name' => 'Staf Pelaksana Bidang Wasbang',
            'email' => 'wasbang@tanahlautkab.go.id',
            'nip' => '19951015 202203 1 002',
            'password' => bcrypt('password123'),
            'role' => 'staf_wasbang',
        ]);

        // 1. Unggah berkas SPJ baru
        $fakeDoc = UploadedFile::fake()->create('surat_tugas_spj_kintap.pdf', 500, 'application/pdf');

        $responseUpload = $this->actingAs($staf)->put(route('wasbang.update', $kegiatan->id), [
            'nama_kegiatan' => $kegiatan->nama_kegiatan,
            'kategori' => $kegiatan->kategori,
            'tanggal' => '2026-11-12',
            'lokasi' => $kegiatan->lokasi,
            'rincian' => $kegiatan->rincian,
            'status' => 'Selesai Dilaksanakan',
            'dokumen_laporan' => $fakeDoc,
        ]);

        $responseUpload->assertRedirect();
        $kegiatan->refresh();
        $this->assertNotNull($kegiatan->dokumen_laporan);
        $this->assertStringStartsWith('uploads/wasbang/laporan/', $kegiatan->dokumen_laporan);
        $this->assertStringEndsWith('.pdf', $kegiatan->dokumen_laporan);

        // 2. Hapus berkas SPJ via checkbox hapus_dokumen
        $responseDelete = $this->actingAs($staf)->put(route('wasbang.update', $kegiatan->id), [
            'nama_kegiatan' => $kegiatan->nama_kegiatan,
            'kategori' => $kegiatan->kategori,
            'tanggal' => '2026-11-12',
            'lokasi' => $kegiatan->lokasi,
            'rincian' => $kegiatan->rincian,
            'status' => 'Selesai Dilaksanakan',
            'hapus_dokumen' => '1',
        ]);

        $responseDelete->assertRedirect();
        $kegiatan->refresh();
        $this->assertNull($kegiatan->dokumen_laporan);
    }

    /**
     * Test tamu / Free User tidak dapat mengupdate arsip kegiatan
     */
    public function test_guest_cannot_update_activity(): void
    {
        $this->seed(WasbangKegiatanSeeder::class);
        $kegiatan = WasbangKegiatan::first();

        $response = $this->put(route('wasbang.update', $kegiatan->id), [
            'nama_kegiatan' => 'Hacker Update Tanpa Izin',
            'kategori' => 'Wawasan Kebangsaan',
            'tanggal' => '2026-11-12',
            'lokasi' => 'Pelaihari',
            'rincian' => 'Tidak sah',
            'status' => 'Selesai Dilaksanakan',
        ]);

        $response->assertRedirect(route('wasbang.login'));
        $this->assertDatabaseMissing('wasbang_kegiatans', [
            'nama_kegiatan' => 'Hacker Update Tanpa Izin',
        ]);
    }

    /**
     * Test halaman login Wasbang dapat diakses secara mandiri dan tidak memuat partai politik
     */
    public function test_wasbang_login_page_renders_cleanly_without_parpol(): void
    {
        $response = $this->get(route('wasbang.login'));

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Sistem WASBANG');
        $response->assertSee('Auranti Muraya Purihaningrum, S.STP.');
        $response->assertSee('H. Bambang Kusdariman, S.I.P., M.Si.');
        // Memastikan tidak ada dropdown 20 partai politik di halaman login Wasbang
        $response->assertDontSee('Pilih Partai Lainnya (20 Parpol)');
    }

    /**
     * Test login sebagai Ibu Kabid Wasbang (Auranti Muraya Purihaningrum, S.STP.)
     */
    public function test_kabid_wasbang_can_login_successfully(): void
    {
        $this->seed(UserSeeder::class);

        $response = $this->post(route('wasbang.login.post'), [
            'email' => 'kabid.wasbang@tanahlautkab.go.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('wasbang.index'));
        $this->assertAuthenticated();
    }

    /**
     * Test login sebagai Kepala Badan Kesbangpol (H. Bambang Kusdariman, S.I.P., M.Si.)
     */
    public function test_kaban_can_login_successfully(): void
    {
        $this->seed(UserSeeder::class);

        $response = $this->post(route('wasbang.login.post'), [
            'email' => 'kaban@tanahlautkab.go.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('wasbang.index'));
        $this->assertAuthenticated();
    }

    /**
     * Test login sebagai Staf Wasbang
     */
    public function test_staf_wasbang_can_login_successfully(): void
    {
        $this->seed(UserSeeder::class);

        $response = $this->post(route('wasbang.login.post'), [
            'email' => 'wasbang@tanahlautkab.go.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('wasbang.index'));
        $this->assertAuthenticated();
    }

    /**
     * Test jika Ibu Kabid mengakses rute /dashboard, dialihkan dengan aman ke wasbang.index tanpa error null property
     */
    public function test_kabid_wasbang_accessing_dashboard_redirects_safely(): void
    {
        $this->seed(UserSeeder::class);
        $kabid = User::where('email', 'kabid.wasbang@tanahlautkab.go.id')->first();

        $response = $this->actingAs($kabid)->get(route('dashboard'));

        $response->assertRedirect(route('wasbang.index'));
        $response->assertSessionHas('wasbang_success');
    }

    /**
     * Test jika Staf Wasbang mengakses rute /dashboard, dialihkan dengan aman ke wasbang.index
     */
    public function test_staf_wasbang_accessing_dashboard_redirects_safely(): void
    {
        $this->seed(UserSeeder::class);
        $staf = User::where('email', 'wasbang@tanahlautkab.go.id')->first();

        $response = $this->actingAs($staf)->get(route('dashboard'));

        $response->assertRedirect(route('wasbang.index'));
        $response->assertSessionHas('wasbang_success');
    }

    /**
     * Test Ibu Kabid melihat Ruang Kerja Khusus Kabid saat membuka /wasbang
     */
    public function test_kabid_sees_dedicated_workspace(): void
    {
        $this->seed([UserSeeder::class, WasbangKegiatanSeeder::class]);
        $kabid = User::where('email', 'kabid.wasbang@tanahlautkab.go.id')->first();

        $response = $this->actingAs($kabid)->get(route('wasbang.index'));

        $response->assertStatus(200);
        $response->assertSee('PANEL KERJA KEPALA BIDANG', false);
        $response->assertSee('Auranti Muraya Purihaningrum, S.STP.');
        $response->assertSee('Daftar Dokumentasi Kegiatan yang Memerlukan Pengesahan');
    }

    /**
     * Test Kepala Badan melihat Ruang Kerja Eksekutif dan Navbar Bapak Kepala Badan saat membuka /wasbang
     */
    public function test_kaban_sees_executive_workspace(): void
    {
        $this->seed([UserSeeder::class, WasbangKegiatanSeeder::class]);
        $kaban = User::where('email', 'kaban@tanahlautkab.go.id')->first();

        $response = $this->actingAs($kaban)->get(route('wasbang.index'));

        $response->assertStatus(200);
        $response->assertSee('RUANG KERJA EKSEKUTIF', false);
        $response->assertSee('H. Bambang Kusdariman, S.I.P., M.Si.');
        $response->assertSee('Matriks Capaian Pelaksanaan Kegiatan Bidang Wasbang');
        $response->assertSee('Bapak Kepala Badan');
        $response->assertSee('Kepala Badan Kesbangpol Kab. Tanah Laut');
        $response->assertSee('Ruang Kerja Eksekutif Kaban');
    }

    /**
     * Test Staf Wasbang melihat Panel Kerja Operator Lapangan saat membuka /wasbang
     */
    public function test_staf_sees_operator_workspace(): void
    {
        $this->seed([UserSeeder::class, WasbangKegiatanSeeder::class]);
        $staf = User::where('email', 'wasbang@tanahlautkab.go.id')->first();

        $response = $this->actingAs($staf)->get(route('wasbang.index'));

        $response->assertStatus(200);
        $response->assertSee('PANEL OPERATOR LAPANGAN', false);
        $response->assertSee('Formulir Pengarsipan Dokumentasi Kegiatan Lapangan');
        $response->assertSee('Daftar Dokumentasi yang Telah Tersimpan di Server');
    }

    /**
     * Test Free User tidak dapat mengunduh berkas langsung tanpa izin (Kebijakan Ibu Kabid Wasbang)
     */
    public function test_free_user_cannot_download_without_permission(): void
    {
        $this->seed(WasbangKegiatanSeeder::class);
        $kegiatan = WasbangKegiatan::first();

        // Coba unduh dokumen tanpa izin/token
        $response = $this->get(route('wasbang.download', ['id' => $kegiatan->id, 'type' => 'dokumen']));

        $response->assertRedirect();
        $response->assertSessionHas('wasbang_error');
    }

    /**
     * Test Free User dapat mengajukan permohonan izin unduh
     */
    public function test_free_user_can_submit_download_permission_request(): void
    {
        $this->seed(WasbangKegiatanSeeder::class);
        $kegiatan = WasbangKegiatan::first();

        $response = $this->post(route('wasbang.izin.ajukan'), [
            'wasbang_kegiatan_id' => $kegiatan->id,
            'nama_pemohon' => 'Ahmad Fauzi',
            'instansi' => 'SMAN 1 Pelaihari',
            'kontak' => '081234567890',
            'jenis_berkas' => 'dokumen',
            'keperluan' => 'Untuk kelengkapan laporan kegiatan kesiswaan',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('wasbang_success');
        $response->assertSessionHas('kode_izin_terbaru');

        $this->assertDatabaseHas('wasbang_izin_unduhs', [
            'wasbang_kegiatan_id' => $kegiatan->id,
            'nama_pemohon' => 'Ahmad Fauzi',
            'instansi' => 'SMAN 1 Pelaihari',
            'kontak' => '081234567890',
            'jenis_berkas' => 'dokumen',
            'status' => 'pending',
        ]);
    }

    /**
     * Test Free User dapat mengecek status permohonan izin unduh berdasarkan kode tiket
     */
    public function test_free_user_can_check_permission_status(): void
    {
        $this->seed(WasbangKegiatanSeeder::class);
        $kegiatan = WasbangKegiatan::first();

        // Buat permohonan izin
        $this->post(route('wasbang.izin.ajukan'), [
            'wasbang_kegiatan_id' => $kegiatan->id,
            'nama_pemohon' => 'Ahmad Fauzi',
            'instansi' => 'SMAN 1 Pelaihari',
            'kontak' => '081234567890',
            'jenis_berkas' => 'dokumen',
            'keperluan' => 'Untuk arsip sekolah',
        ]);

        $kodeIzin = session('kode_izin_terbaru');

        $response = $this->post(route('wasbang.izin.cek'), [
            'kata_kunci' => $kodeIzin,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('hasil_cek_izin');
    }

    /**
     * Test Staf Wasbang dapat menyetujui permohonan izin unduh
     */
    public function test_staf_wasbang_can_approve_permission_request(): void
    {
        $this->seed([UserSeeder::class, WasbangKegiatanSeeder::class]);
        $staf = User::where('email', 'wasbang@tanahlautkab.go.id')->first();
        $kegiatan = WasbangKegiatan::first();

        $izin = \App\Models\WasbangIzinUnduh::create([
            'wasbang_kegiatan_id' => $kegiatan->id,
            'kode_izin' => \App\Models\WasbangIzinUnduh::generateKodeIzin(),
            'nama_pemohon' => 'Rina Amalia',
            'instansi' => 'Purna Paskibraka Indonesia Tala',
            'kontak' => '081298765432',
            'jenis_berkas' => 'semua',
            'keperluan' => 'Penyusunan album alumni paskibraka',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($staf)->post(route('wasbang.izin.setujui', $izin->id), [
            'catatan_staf' => 'Disetujui untuk kegiatan PPI Tanah Laut.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('wasbang_success');

        $izin->refresh();
        $this->assertEquals('approved', $izin->status);
        $this->assertNotNull($izin->token_akses);
        $this->assertEquals($staf->id, $izin->approved_by);
        $this->assertTrue($izin->canDownload());
    }

    /**
     * Test Staf Wasbang dapat menolak permohonan izin unduh
     */
    public function test_staf_wasbang_can_reject_permission_request(): void
    {
        $this->seed([UserSeeder::class, WasbangKegiatanSeeder::class]);
        $staf = User::where('email', 'wasbang@tanahlautkab.go.id')->first();
        $kegiatan = WasbangKegiatan::first();

        $izin = \App\Models\WasbangIzinUnduh::create([
            'wasbang_kegiatan_id' => $kegiatan->id,
            'kode_izin' => \App\Models\WasbangIzinUnduh::generateKodeIzin(),
            'nama_pemohon' => 'Oknum Tanpa Instansi',
            'instansi' => 'Umum',
            'kontak' => '081111111111',
            'jenis_berkas' => 'semua',
            'keperluan' => 'Mau download saja',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($staf)->post(route('wasbang.izin.tolak', $izin->id), [
            'catatan_staf' => 'Permohonan ditolak karena berkas bersifat internal dinas.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('wasbang_success');

        $izin->refresh();
        $this->assertEquals('rejected', $izin->status);
        $this->assertFalse($izin->canDownload());
        $this->assertEquals('Permohonan ditolak karena berkas bersifat internal dinas.', $izin->catatan_staf);
    }

    /**
     * Test pejabat dinas internal dapat mengunduh langsung tanpa izin token
     */
    public function test_internal_officials_can_download_directly(): void
    {
        $this->seed([UserSeeder::class, WasbangKegiatanSeeder::class]);
        $kabid = User::where('email', 'kabid.wasbang@tanahlautkab.go.id')->first();
        $kegiatan = WasbangKegiatan::first();

        // Buat file dummy di public path jika belum ada agar download response dapat dihasilkan
        $dummyPath = public_path('uploads/wasbang/dummy.pdf');
        if (!file_exists(dirname($dummyPath))) {
            mkdir(dirname($dummyPath), 0777, true);
        }
        file_put_contents($dummyPath, '%PDF-1.4 dummy content');
        $kegiatan->update(['dokumen_laporan' => 'uploads/wasbang/dummy.pdf']);

        $response = $this->actingAs($kabid)->get(route('wasbang.download', ['id' => $kegiatan->id, 'type' => 'dokumen']));

        $response->assertStatus(200);

        // Hapus file dummy setelah test
        if (file_exists($dummyPath)) {
            @unlink($dummyPath);
        }
    }
}
