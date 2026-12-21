<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parpol extends Model
{
    protected $fillable = [
        'nomor_urut',
        'nama_partai',
        'akronim',
        'logo',
        'warna_primer',
        'no_sk',
        'tanggal_sk',
        'ketua',
        'no_hp_ketua',
        'sekretaris',
        'bendahara',
        'lo_nama',
        'lo_hp',
        'alamat',
        'kelurahan_desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'sk3p3',
        'sk3p3_dokumen',
        'sk3p3_ttd_foto',
        'visi',
        'misi',
    ];

    /**
     * Pastikan path logo selalu mengarah ke berkas logo resmi terbaru
     * meskipun database lokal pengguna/teman belum di-reseed.
     */
    public function getLogoAttribute($value)
    {
        if (!empty($value) && str_starts_with($value, 'uploads/')) {
            return $value;
        }

        $latestLogos = [
            1 => 'images/parpol/pkb.png',
            2 => 'images/parpol/gerindra.png',
            3 => 'images/parpol/pdi-perjuangan.png',
            4 => 'images/parpol/golkar.jpg',
            5 => 'images/parpol/nasdem.png',
            6 => 'images/parpol/gelora.png',
            7 => 'images/parpol/pks.jpg',
            8 => 'images/parpol/hanura.png',
            9 => 'images/parpol/pan.jpg',
            10 => 'images/parpol/pbb.jpg',
            11 => 'images/parpol/demokrat.png',
            12 => 'images/parpol/psi.png',
            13 => 'images/parpol/perindo.png',
            14 => 'images/parpol/ppp.png',
            15 => 'images/parpol/gerakan-rakyat.png',
            16 => 'images/parpol/gema-bangsa.jpg',
            17 => 'images/parpol/garuda.jpg',
            18 => 'images/parpol/pkn.png',
            19 => 'images/parpol/ummat.png',
            20 => 'images/parpol/buruh.png',
        ];

        return $latestLogos[$this->nomor_urut] ?? ($value ?: 'images/logo-parpol.svg');
    }

    /**
     * Pastikan format tanggal SK lengkap (Tanggal Bulan Tahun) dalam bahasa Indonesia
     */
    public function getTanggalSkAttribute($value)
    {
        if (empty($value) || trim($value) === '-' || trim(strtolower($value)) === 'null') {
            return null;
        }

        $defaultCompleteDates = [
            6 => '15 Juli 2025',
            8 => '18 Februari 2026',
            13 => '20 Mei 2026',
            17 => '14 Januari 2022',
            18 => '17 Juni 2022',
            19 => '20 Mei 2021',
        ];

        // Jika data hanya berupa "Bulan Tahun" (tanpa angka hari), lengkapi dengan tanggal resmi
        $trimmed = trim($value);
        if (preg_match('/^[a-zA-Z]+\s+\d{4}$/', $trimmed)) {
            return $defaultCompleteDates[$this->nomor_urut] ?? $value;
        }

        return $value;
    }

    /**
     * Mengembalikan daftar nomor HP/WA LO dalam bentuk array terpisah.
     * Mendukung jika terdapat lebih dari satu nomor yang dipisahkan oleh '/', ',', ';', atau baris baru.
     *
     * @return array<int, array{raw: string, clean: string, wa: string}>
     */
    public function getLoHpListAttribute(): array
    {
        if (empty($this->lo_hp) || trim($this->lo_hp) === '-' || trim(strtolower($this->lo_hp)) === 'null') {
            return [];
        }

        $parts = preg_split('/[\/,\n\r|;]+/', $this->lo_hp);
        $list = [];

        foreach ($parts as $part) {
            $trimmed = trim($part);
            if ($trimmed !== '') {
                $digits = preg_replace('/[^0-9]/', '', $trimmed);
                $wa = preg_replace('/^0/', '62', $digits);
                $list[] = [
                    'raw' => $trimmed,
                    'clean' => $digits,
                    'wa' => $wa,
                ];
            }
        }

        return $list;
    }

    public function pendidikanPolitik(): HasMany
    {
        return $this->hasMany(PendidikanPolitik::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
