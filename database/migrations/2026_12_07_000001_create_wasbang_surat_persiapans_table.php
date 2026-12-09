<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wasbang_surat_persiapans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wasbang_kegiatan_id')->nullable()->constrained('wasbang_kegiatans')->nullOnDelete();
            $table->string('jenis_kegiatan')->default('Penjaringan & Seleksi Paskibraka (SMA/SMK/Pesantren)');
            $table->string('nomor_sppd', 120);
            $table->string('nomor_surat_pemberitahuan', 120);
            $table->date('tanggal_surat');
            $table->date('tanggal_berangkat');
            $table->date('tanggal_kembali');
            $table->string('waktu_kunjungan', 80)->nullable();
            $table->string('sekolah_tujuan');
            $table->string('alamat_tujuan')->nullable();
            $table->string('kepada_yth')->default('Kepala Sekolah / Pimpinan Sekolah');
            $table->text('maksud_perjalanan');
            $table->text('petugas_berangkat');
            $table->string('pejabat_pemberi_perintah')->default('Kepala Badan Kesatuan Bangsa dan Politik Kabupaten Tanah Laut');
            $table->string('alat_angkut')->default('Kendaraan Dinas Roda Empat');
            $table->string('tempat_berangkat')->default('Kantor Bakesbangpol Kab. Tanah Laut (Pelaihari)');
            $table->string('mata_anggaran')->nullable();
            $table->string('perkiraan_peserta')->nullable();
            $table->text('catatan_persiapan')->nullable();
            $table->string('file_sppd')->nullable();
            $table->string('file_surat_pemberitahuan')->nullable();
            $table->string('status_persiapan', 40)->default('persiapan'); // 'persiapan', 'siap_berangkat', 'selesai'
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('disetujui_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wasbang_surat_persiapans');
    }
};
