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
        Schema::create('wasbang_izin_unduhs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_izin', 50)->unique();
            $table->foreignId('wasbang_kegiatan_id')->constrained('wasbang_kegiatans')->onDelete('cascade');
            $table->string('jenis_berkas', 50)->default('semua'); // 'semua', 'foto', 'video', 'dokumen'
            $table->string('nama_pemohon');
            $table->string('instansi'); // asal sekolah/ormas/lembaga/pribadi
            $table->string('kontak'); // No. WhatsApp atau Email
            $table->text('keperluan'); // Alasan / tujuan pengunduhan arsip
            $table->string('status', 30)->default('pending'); // 'pending', 'approved', 'rejected'
            $table->text('catatan_staf')->nullable(); // Catatan atau alasan validasi dari staf
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->string('token_akses', 64)->nullable()->unique(); // Token rahasia unduh jika approved
            $table->timestamp('expires_at')->nullable(); // Masa berlaku akses unduh
            $table->unsignedInteger('jumlah_diunduh')->default(0); // Counter unduh
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wasbang_izin_unduhs');
    }
};
