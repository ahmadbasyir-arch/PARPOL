<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WasbangSuratPersiapan;
use Illuminate\Database\Seeder;

class WasbangSuratPersiapanSeeder extends Seeder
{
    /**
     * Seed contoh administrasi pra-keberangkatan SPPD & Surat Pemberitahuan ke Sekolah
     */
    public function run(): void
    {
        $staf = User::where('role', 'staf_wasbang')->first();
        $kabid = User::where('role', 'kabid_wasbang')->first();

        $samples = [
            [
                'jenis_kegiatan' => 'Penjaringan & Seleksi Paskibraka (SMA/SMK/Pesantren)',
                'nomor_sppd' => '094 / 001 / SPPD-WASBANG / BAKESBANGPOL / 2026',
                'nomor_surat_pemberitahuan' => '200.1 / 001 / WASBANG-BAKESBANGPOL / 2026',
                'tanggal_surat' => '2026-02-02',
                'tanggal_berangkat' => '2026-02-09',
                'tanggal_kembali' => '2026-02-09',
                'waktu_kunjungan' => '08:30 - 12:30 WITA',
                'sekolah_tujuan' => 'SMAN 1 Pelaihari',
                'alamat_tujuan' => 'Jl. A. Syairani No. 1, Angsau, Kec. Pelaihari, Kab. Tanah Laut',
                'kepada_yth' => 'Kepala SMAN 1 Pelaihari',
                'maksud_perjalanan' => 'Melaksanakan sosialisasi dan penjaringan awal calon Pasukan Pengibar Bendera Pusaka (Paskibraka) Kabupaten Tanah Laut Tahun 2026 (pemeriksaan tinggi badan, postur, serta pembekalan wawasan kebangsaan).',
                'petugas_berangkat' => "1. Auranti Muraya Purihaningrum, S.STP. (Kabid Wasbang / NIP. 198605022004122001)\n2. Staf Pelaksana Bidang Wasbang (NIP. 19951015 202203 1 002)\n3. Perwakilan Pamong & Pelatih Paskibraka Kab. Tanah Laut",
                'pejabat_pemberi_perintah' => 'Kepala Badan Kesatuan Bangsa dan Politik Kabupaten Tanah Laut',
                'alat_angkut' => 'Kendaraan Dinas Roda Empat',
                'tempat_berangkat' => 'Kantor Bakesbangpol Kab. Tanah Laut (Pelaihari)',
                'mata_anggaran' => 'DPA Bakesbangpol Kab. Tanah Laut Tahun Anggaran 2026 (Sub-Kegiatan Pembinaan Paskibraka)',
                'perkiraan_peserta' => 'Siswa-Siswi Kelas X SMAN 1 Pelaihari',
                'catatan_persiapan' => 'Mohon pihak sekolah menyiapkan aula/lapangan sekolah serta mengoordinasikan siswa-siswi kelas X yang berminat mengikuti seleksi calon Paskibraka Tahun 2026 dengan mengenakan pakaian olahraga sekolah.',
                'status_persiapan' => 'siap_berangkat',
                'disetujui_oleh' => $kabid?->id,
                'disetujui_at' => now(),
                'created_by' => $staf?->id,
            ],
            [
                'jenis_kegiatan' => 'Penjaringan & Seleksi Paskibraka (SMA/SMK/Pesantren)',
                'nomor_sppd' => '094 / 002 / SPPD-WASBANG / BAKESBANGPOL / 2026',
                'nomor_surat_pemberitahuan' => '200.1 / 002 / WASBANG-BAKESBANGPOL / 2026',
                'tanggal_surat' => '2026-02-05',
                'tanggal_berangkat' => '2026-02-12',
                'tanggal_kembali' => '2026-02-12',
                'waktu_kunjungan' => '09:00 - 13:00 WITA',
                'sekolah_tujuan' => 'SMAN 1 Kintap & MA Pondok Pesantren Kecamatan Kintap',
                'alamat_tujuan' => 'Jl. Ahmad Yani, Kec. Kintap, Kab. Tanah Laut',
                'kepada_yth' => 'Kepala SMAN 1 Kintap / Pimpinan MA Pondok Pesantren Kec. Kintap',
                'maksud_perjalanan' => 'Kunjungan dinas luar dalam rangka penjaringan calon Paskibraka Tingkat Kabupaten Tanah Laut Tahun 2026 serta koordinasi pendaftaran melalui portal Paskibraka.',
                'petugas_berangkat' => "1. Staf Pelaksana Bidang Wasbang (NIP. 19951015 202203 1 002)\n2. Tim Penilai Postur & PPI Kab. Tanah Laut",
                'pejabat_pemberi_perintah' => 'Kepala Badan Kesatuan Bangsa dan Politik Kabupaten Tanah Laut',
                'alat_angkut' => 'Kendaraan Dinas Roda Empat',
                'tempat_berangkat' => 'Kantor Bakesbangpol Kab. Tanah Laut (Pelaihari)',
                'mata_anggaran' => 'DPA Bakesbangpol Kab. Tanah Laut Tahun Anggaran 2026 (Sub-Kegiatan Pembinaan Paskibraka)',
                'perkiraan_peserta' => 'Siswa-Siswi SMA/SMK dan Santri Aliyah Kec. Kintap',
                'catatan_persiapan' => 'Sekolah diminta menyiapkan daftar hadir calon peserta beserta surat izin orang tua/wali dan fotokopi rapor terakhir.',
                'status_persiapan' => 'persiapan',
                'disetujui_oleh' => null,
                'disetujui_at' => null,
                'created_by' => $staf?->id,
            ],
        ];

        foreach ($samples as $item) {
            WasbangSuratPersiapan::updateOrCreate(
                ['nomor_sppd' => $item['nomor_sppd']],
                $item
            );
        }
    }
}
