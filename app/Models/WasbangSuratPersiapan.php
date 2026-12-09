<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WasbangSuratPersiapan extends Model
{
    use HasFactory;

    protected $table = 'wasbang_surat_persiapans';

    protected $fillable = [
        'wasbang_kegiatan_id',
        'jenis_kegiatan',
        'nomor_sppd',
        'nomor_surat_pemberitahuan',
        'tanggal_surat',
        'tanggal_berangkat',
        'tanggal_kembali',
        'waktu_kunjungan',
        'sekolah_tujuan',
        'alamat_tujuan',
        'kepada_yth',
        'maksud_perjalanan',
        'petugas_berangkat',
        'pejabat_pemberi_perintah',
        'alat_angkut',
        'tempat_berangkat',
        'mata_anggaran',
        'perkiraan_peserta',
        'catatan_persiapan',
        'file_sppd',
        'file_surat_pemberitahuan',
        'status_persiapan',
        'disetujui_oleh',
        'disetujui_at',
        'created_by',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'tanggal_berangkat' => 'date',
        'tanggal_kembali' => 'date',
        'disetujui_at' => 'datetime',
    ];

    /**
     * Relasi opsional ke data arsip kegiatan setelah dilaksanakan
     */
    public function kegiatan()
    {
        return $this->belongsTo(WasbangKegiatan::class, 'wasbang_kegiatan_id');
    }

    /**
     * Pejabat penyetuju kesiapan berangkat (Kabid / Kepala Badan)
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    /**
     * Staf pembuat administrasi persiapan
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Format tanggal Indonesia lengkap
     */
    public static function formatTanggalIndonesia($date, $withDay = false): string
    {
        if (!$date) {
            return '-';
        }
        $carbon = Carbon::parse($date);
        $tgl = $carbon->format('d');
        $bln = WasbangKegiatan::getBulanIndonesia($carbon->format('n'));
        $thn = $carbon->format('Y');

        if ($withDay) {
            $hari = WasbangKegiatan::getHariIndonesia($carbon);
            return "{$hari}, {$tgl} {$bln} {$thn}";
        }

        return "{$tgl} {$bln} {$thn}";
    }

    public function getTanggalSuratFormattedAttribute(): string
    {
        return self::formatTanggalIndonesia($this->tanggal_surat);
    }

    public function getTanggalBerangkatFormattedAttribute(): string
    {
        return self::formatTanggalIndonesia($this->tanggal_berangkat, true);
    }

    public function getTanggalKembaliFormattedAttribute(): string
    {
        return self::formatTanggalIndonesia($this->tanggal_kembali, true);
    }

    /**
     * Hitung lama hari perjalanan dinas (minimal 1 hari)
     */
    public function getLamaHariAttribute(): int
    {
        if (!$this->tanggal_berangkat || !$this->tanggal_kembali) {
            return 1;
        }
        $diff = Carbon::parse($this->tanggal_berangkat)->diffInDays(Carbon::parse($this->tanggal_kembali)) + 1;
        return max(1, (int)$diff);
    }

    /**
     * Generate nomor SPPD otomatis berikutnya
     */
    public static function generateNomorSppd(): string
    {
        $tahun = date('Y');
        $count = self::whereYear('created_at', $tahun)->count() + 1;
        $urut = str_pad($count, 3, '0', STR_PAD_LEFT);
        return "094 / {$urut} / SPPD-WASBANG / BAKESBANGPOL / {$tahun}";
    }

    /**
     * Generate nomor Surat Pemberitahuan ke sekolah otomatis berikutnya
     */
    public static function generateNomorPemberitahuan(): string
    {
        $tahun = date('Y');
        $count = self::whereYear('created_at', $tahun)->count() + 1;
        $urut = str_pad($count, 3, '0', STR_PAD_LEFT);
        return "200.1 / {$urut} / WASBANG-BAKESBANGPOL / {$tahun}";
    }

    public function isPersiapan(): bool
    {
        return $this->status_persiapan === 'persiapan';
    }

    public function isSiapBerangkat(): bool
    {
        return $this->status_persiapan === 'siap_berangkat';
    }

    public function isSelesai(): bool
    {
        return $this->status_persiapan === 'selesai';
    }
}
