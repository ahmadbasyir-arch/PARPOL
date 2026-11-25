<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class WasbangIzinUnduh extends Model
{
    use HasFactory;

    protected $table = 'wasbang_izin_unduhs';

    protected $fillable = [
        'kode_izin',
        'wasbang_kegiatan_id',
        'jenis_berkas',
        'nama_pemohon',
        'instansi',
        'kontak',
        'keperluan',
        'status',
        'catatan_staf',
        'approved_by',
        'approved_at',
        'token_akses',
        'expires_at',
        'jumlah_diunduh',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'expires_at' => 'datetime',
        'jumlah_diunduh' => 'integer',
    ];

    /**
     * Relasi ke data kegiatan wasbang terkait
     */
    public function kegiatan()
    {
        return $this->belongsTo(WasbangKegiatan::class, 'wasbang_kegiatan_id');
    }

    /**
     * Relasi ke staf yang menyetujui / menolak
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Generate Kode Tiket Izin Unik (contoh: WBS-IZIN-7928)
     */
    public static function generateKodeIzin(): string
    {
        do {
            $kode = 'WBS-IZIN-' . strtoupper(Str::random(5));
        } while (static::where('kode_izin', $kode)->exists());

        return $kode;
    }

    /**
     * Generate Token Akses Rahasia Unik untuk Unduh
     */
    public static function generateTokenAkses(): string
    {
        return Str::random(40);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isExpired(): bool
    {
        if (!$this->expires_at) {
            return false;
        }
        return Carbon::now()->isAfter($this->expires_at);
    }

    public function canDownload(): bool
    {
        return $this->isApproved() && !$this->isExpired();
    }

    /**
     * Label Status Berwarna untuk UI
     */
    public function getStatusBadgeAttribute(): string
    {
        if ($this->isPending()) {
            return '<span class="badge bg-warning text-dark px-2.5 py-1 rounded-pill"><i class="bi bi-hourglass-split me-1"></i> Menunggu Validasi</span>';
        }
        if ($this->isApproved()) {
            if ($this->isExpired()) {
                return '<span class="badge bg-secondary px-2.5 py-1 rounded-pill"><i class="bi bi-clock-history me-1"></i> Izin Kedaluwarsa</span>';
            }
            return '<span class="badge bg-success px-2.5 py-1 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Izin Disetujui</span>';
        }
        return '<span class="badge bg-danger px-2.5 py-1 rounded-pill"><i class="bi bi-x-circle-fill me-1"></i> Izin Ditolak</span>';
    }
}
