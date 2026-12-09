<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WasbangSuratPersiapan;
use Database\Seeders\UserSeeder;
use Database\Seeders\WasbangSuratPersiapanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class WasbangPersiapanTest extends TestCase
{
    use RefreshDatabase;

    public function test_staf_can_create_and_print_sppd_dan_surat_pemberitahuan(): void
    {
        $this->seed(UserSeeder::class);
        $staf = User::where('role', 'staf_wasbang')->firstOrFail();

        $response = $this->actingAs($staf)->post(route('wasbang.persiapan.store'), [
            'jenis_kegiatan' => 'Penjaringan & Seleksi Paskibraka (SMA/SMK/Pesantren)',
            'nomor_sppd' => '094 / 099 / SPPD-WASBANG / BAKESBANGPOL / 2026',
            'nomor_surat_pemberitahuan' => '200.1 / 099 / WASBANG-BAKESBANGPOL / 2026',
            'tanggal_surat' => '2026-02-10',
            'tanggal_berangkat' => '2026-02-15',
            'tanggal_kembali' => '2026-02-15',
            'waktu_kunjungan' => '08:30 - 12:00 WITA',
            'sekolah_tujuan' => 'SMAN 1 Takisung',
            'alamat_tujuan' => 'Kec. Takisung, Kab. Tanah Laut',
            'kepada_yth' => 'Kepala SMAN 1 Takisung',
            'maksud_perjalanan' => 'Penjaringan Calon Paskibraka Tahun 2026',
            'petugas_berangkat' => '1. Staf Pelaksana Bidang Wasbang',
            'alat_angkut' => 'Kendaraan Dinas Roda Empat',
            'mata_anggaran' => 'DPA Bakesbangpol 2026',
            'perkiraan_peserta' => 'Siswa Kelas X SMAN 1 Takisung',
            'catatan_persiapan' => 'Siapkan aula sekolah',
            'file_sppd' => UploadedFile::fake()->create('sppd_takisung.pdf', 120, 'application/pdf'),
        ]);

        $response->assertRedirect(route('wasbang.index', ['#persiapan-berangkat']));

        $persiapan = WasbangSuratPersiapan::where('sekolah_tujuan', 'SMAN 1 Takisung')->first();
        $this->assertNotNull($persiapan);
        $this->assertEquals('persiapan', $persiapan->status_persiapan);
        $this->assertNotNull($persiapan->file_sppd);

        // Clean up uploaded fake file
        if (file_exists(public_path($persiapan->file_sppd))) {
            @unlink(public_path($persiapan->file_sppd));
        }

        // Cek cetak SPPD & cetak Surat Pemberitahuan
        $this->actingAs($staf)->get(route('wasbang.persiapan.cetak_sppd', $persiapan->id))
            ->assertStatus(200)
            ->assertSee('SURAT PERINTAH PERJALANAN DINAS (SPPD)')
            ->assertSee('SMAN 1 Takisung');

        $this->actingAs($staf)->get(route('wasbang.persiapan.cetak_pemberitahuan', $persiapan->id))
            ->assertStatus(200)
            ->assertSee('Pemberitahuan Pelaksanaan')
            ->assertSee('Kepala SMAN 1 Takisung');
    }

    public function test_kabid_can_approve_and_kaban_can_monitor_sppd_persiapan(): void
    {
        $this->seed(UserSeeder::class);
        $this->seed(WasbangSuratPersiapanSeeder::class);

        $staf = User::where('role', 'staf_wasbang')->firstOrFail();
        $kabid = User::where('role', 'kabid_wasbang')->firstOrFail();
        $kaban = User::where('email', 'kaban@tanahlautkab.go.id')->firstOrFail();

        $pending = WasbangSuratPersiapan::where('status_persiapan', 'persiapan')->firstOrFail();

        // Staf tidak boleh mengesahkan kesiapan berangkat sendiri
        $this->actingAs($staf)
            ->post(route('wasbang.persiapan.setujui', $pending->id))
            ->assertSessionHas('wasbang_error');

        $pending->refresh();
        $this->assertEquals('persiapan', $pending->status_persiapan);

        // Kabid menyetujui kesiapan berangkat
        $this->actingAs($kabid)
            ->post(route('wasbang.persiapan.setujui', $pending->id))
            ->assertRedirect(route('wasbang.index', ['#persiapan-berangkat']));

        $pending->refresh();
        $this->assertEquals('siap_berangkat', $pending->status_persiapan);
        $this->assertEquals($kabid->id, $pending->disetujui_oleh);

        // Pastikan ketiga dashboard (Staf, Kabid, Kaban) render normal 200 OK
        $this->actingAs($staf)->get(route('wasbang.index'))
            ->assertStatus(200)
            ->assertSee('SPPD &amp; Surat Pemberitahuan ke Sekolah', false);

        $this->actingAs($kabid)->get(route('wasbang.index'))
            ->assertStatus(200)
            ->assertSee('SPPD &amp; Surat Pemberitahuan ke Sekolah', false);

        $this->actingAs($kaban)->get(route('wasbang.index'))
            ->assertStatus(200)
            ->assertSee('SPPD &amp; Surat Pemberitahuan ke Sekolah', false);
    }

    public function test_guest_cannot_access_internal_sppd_or_pemberitahuan_endpoints(): void
    {
        $this->seed(WasbangSuratPersiapanSeeder::class);
        $persiapan = WasbangSuratPersiapan::firstOrFail();

        $this->get(route('wasbang.persiapan.cetak_sppd', $persiapan->id))
            ->assertRedirect(route('wasbang.login'));

        $this->get(route('wasbang.persiapan.cetak_pemberitahuan', $persiapan->id))
            ->assertRedirect(route('wasbang.login'));

        $this->post(route('wasbang.persiapan.store'), [])
            ->assertRedirect(route('wasbang.login'));
    }
}
