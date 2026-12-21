<?php

namespace App\Http\Controllers;

use App\Models\Parpol;
use App\Models\PendidikanPolitik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PendidikanPolitikController extends Controller
{
    /**
     * Simpan laporan kegiatan pendidikan politik baru
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Validasi input
        $rules = [
            'nama_kegiatan' => 'required|string|max:255',
            'jenis_kegiatan' => 'nullable|string|max:100',
            'pemimpin_rapat' => 'nullable|string|max:255',
            'tanggal_pelaksanaan' => 'required|string|max:100',
            'waktu_mulai' => 'nullable|string|max:20',
            'waktu_selesai' => 'nullable|string|max:20',
            'tempat_pelaksanaan' => 'required|string|max:255',
            'peserta_jumlah' => 'required|integer|min:1',
            'peserta_kader' => 'nullable|integer|min:0',
            'peserta_masyarakat' => 'nullable|integer|min:0',
            'jumlah_biaya' => 'nullable|numeric|min:0',
            'dokumentasi' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'dokumentasi_files' => 'nullable|array',
            'dokumentasi_files.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'keterangan' => 'nullable|string|max:10000',
        ];

        // Jika admin, wajib memilih parpol mana yang dibuatkan laporan
        if ($user->isAdmin()) {
            $rules['parpol_id'] = 'required|exists:parpols,id';
        }

        $validated = $request->validate($rules, [
            'nama_kegiatan.required' => 'Nama agenda kegiatan wajib diisi.',
            'tanggal_pelaksanaan.required' => 'Tanggal pelaksanaan kegiatan wajib diisi.',
            'tempat_pelaksanaan.required' => 'Tempat pelaksanaan kegiatan wajib diisi.',
            'peserta_jumlah.required' => 'Jumlah peserta wajib diisi.',
            'dokumentasi.image' => 'File dokumentasi harus berupa gambar (JPEG, PNG, WebP).',
            'dokumentasi.max' => 'Ukuran file gambar maksimal 5 MB.',
            'dokumentasi_files.*.image' => 'Semua file dokumentasi harus berupa gambar (JPEG, PNG, WebP).',
            'dokumentasi_files.*.max' => 'Ukuran setiap foto dokumentasi maksimal 5 MB.',
            'parpol_id.required' => 'Silakan pilih partai politik pengusung kegiatan.',
            'keterangan.max' => 'Keterangan kegiatan maksimal 10.000 karakter.',
        ]);

        $parpolId = $user->isAdmin() ? $validated['parpol_id'] : $user->parpol_id;

        // Handle upload satu atau lebih foto dokumentasi
        $savedPhotos = $this->saveDokumentasiFiles($request, $validated['nama_kegiatan']);
        $dokPath = $savedPhotos[0] ?? null;

        // Kalkulasi peserta kader dan masyarakat
        $totalPeserta = (int) $validated['peserta_jumlah'];
        $pesertaKader = isset($validated['peserta_kader']) && $validated['peserta_kader'] > 0
            ? (int) $validated['peserta_kader']
            : ceil($totalPeserta * 0.6); // default 60% kader
        $pesertaMasy = isset($validated['peserta_masyarakat']) && $validated['peserta_masyarakat'] > 0
            ? (int) $validated['peserta_masyarakat']
            : ($totalPeserta - $pesertaKader);

        PendidikanPolitik::create([
            'parpol_id' => $parpolId,
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'jenis_kegiatan' => $validated['jenis_kegiatan'] ?? 'Pendidikan Politik',
            'pemimpin_rapat' => $validated['pemimpin_rapat'] ?? null,
            'tanggal_pelaksanaan' => PendidikanPolitik::formatIndonesia($validated['tanggal_pelaksanaan']),
            'waktu_mulai' => !empty($validated['waktu_mulai']) ? trim($validated['waktu_mulai']) : null,
            'waktu_selesai' => !empty($validated['waktu_selesai']) ? trim($validated['waktu_selesai']) : null,
            'tempat_pelaksanaan' => $validated['tempat_pelaksanaan'],
            'peserta_jumlah' => $totalPeserta,
            'peserta_kader' => true,
            'peserta_masyarakat' => max(0, $pesertaMasy),
            'jumlah_biaya' => (int) ($validated['jumlah_biaya'] ?? 0),
            'dokumentasi' => $dokPath,
            'dokumentasi_galeri' => !empty($savedPhotos) ? $savedPhotos : null,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        $namaParpol = Parpol::find($parpolId)->akronim ?? 'Partai';

        return redirect()->back()->with('success', "Laporan kegiatan pendidikan politik {$namaParpol} berhasil ditambahkan!");
    }

    /**
     * Perbarui laporan kegiatan pendidikan politik
     */
    public function update(Request $request, $id)
    {
        $kegiatan = PendidikanPolitik::findOrFail($id);
        $user = Auth::user();

        // Otorisasi: hanya admin atau parpol pemilik yang boleh edit
        if (!$user->isAdmin() && $kegiatan->parpol_id !== $user->parpol_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah data kegiatan partai lain.');
        }

        $rules = [
            'nama_kegiatan' => 'required|string|max:255',
            'jenis_kegiatan' => 'nullable|string|max:100',
            'pemimpin_rapat' => 'nullable|string|max:255',
            'tanggal_pelaksanaan' => 'required|string|max:100',
            'waktu_mulai' => 'nullable|string|max:20',
            'waktu_selesai' => 'nullable|string|max:20',
            'tempat_pelaksanaan' => 'required|string|max:255',
            'peserta_jumlah' => 'required|integer|min:1',
            'jumlah_biaya' => 'nullable|numeric|min:0',
            'dokumentasi' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'dokumentasi_files' => 'nullable|array',
            'dokumentasi_files.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'keterangan' => 'nullable|string|max:10000',
        ];

        if ($user->isAdmin() && $request->has('parpol_id')) {
            $rules['parpol_id'] = 'required|exists:parpols,id';
        }

        $validated = $request->validate($rules, [
            'nama_kegiatan.required' => 'Nama agenda kegiatan wajib diisi.',
            'tanggal_pelaksanaan.required' => 'Tanggal pelaksanaan kegiatan wajib diisi.',
            'tempat_pelaksanaan.required' => 'Tempat pelaksanaan kegiatan wajib diisi.',
            'peserta_jumlah.required' => 'Jumlah peserta wajib diisi.',
            'dokumentasi_files.*.image' => 'Semua file dokumentasi harus berupa gambar (JPEG, PNG, WebP).',
            'dokumentasi_files.*.max' => 'Ukuran setiap foto dokumentasi maksimal 5 MB.',
            'keterangan.max' => 'Keterangan kegiatan maksimal 10.000 karakter.',
        ]);

        // Upload foto baru (mendukung banyak foto)
        $newPhotos = $this->saveDokumentasiFiles($request, $validated['nama_kegiatan']);
        if (!empty($newPhotos)) {
            if ($request->boolean('replace_dokumentasi')) {
                foreach ($kegiatan->all_dokumentasi as $oldFile) {
                    if (File::exists(public_path($oldFile)) && str_starts_with($oldFile, 'uploads/')) {
                        File::delete(public_path($oldFile));
                    }
                }
                $kegiatan->dokumentasi = $newPhotos[0];
                $kegiatan->dokumentasi_galeri = $newPhotos;
            } else {
                $merged = array_values(array_unique(array_merge($kegiatan->all_dokumentasi, $newPhotos)));
                $kegiatan->dokumentasi = $merged[0] ?? $kegiatan->dokumentasi;
                $kegiatan->dokumentasi_galeri = $merged;
            }
        }

        $kegiatan->nama_kegiatan = $validated['nama_kegiatan'];
        $kegiatan->jenis_kegiatan = $validated['jenis_kegiatan'] ?? ($kegiatan->jenis_kegiatan ?: 'Pendidikan Politik');
        $kegiatan->pemimpin_rapat = $validated['pemimpin_rapat'] ?? null;
        $kegiatan->tanggal_pelaksanaan = PendidikanPolitik::formatIndonesia($validated['tanggal_pelaksanaan']);
        $kegiatan->waktu_mulai = !empty($validated['waktu_mulai']) ? trim($validated['waktu_mulai']) : null;
        $kegiatan->waktu_selesai = !empty($validated['waktu_selesai']) ? trim($validated['waktu_selesai']) : null;
        $kegiatan->tempat_pelaksanaan = $validated['tempat_pelaksanaan'];
        $kegiatan->peserta_jumlah = (int) $validated['peserta_jumlah'];
        $kegiatan->jumlah_biaya = (int) ($validated['jumlah_biaya'] ?? 0);
        if (isset($validated['keterangan'])) {
            $kegiatan->keterangan = $validated['keterangan'];
        }
        if ($user->isAdmin() && isset($validated['parpol_id'])) {
            $kegiatan->parpol_id = $validated['parpol_id'];
        }

        $kegiatan->save();

        return redirect()->back()->with('success', 'Laporan kegiatan pendidikan politik berhasil diperbarui!');
    }

    /**
     * Hapus laporan kegiatan pendidikan politik
     */
    public function destroy($id)
    {
        $kegiatan = PendidikanPolitik::findOrFail($id);
        $user = Auth::user();

        // Otorisasi: hanya admin atau parpol pemilik yang boleh hapus
        if (!$user->isAdmin() && $kegiatan->parpol_id !== $user->parpol_id) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus data kegiatan partai lain.');
        }

        // Hapus seluruh file foto jika ada
        foreach ($kegiatan->all_dokumentasi as $docFile) {
            if (File::exists(public_path($docFile)) && str_starts_with($docFile, 'uploads/')) {
                File::delete(public_path($docFile));
            }
        }

        $kegiatan->delete();

        return redirect()->back()->with('success', 'Laporan kegiatan berhasil dihapus!');
    }

    /**
     * Simpan satu atau lebih file foto dokumentasi ke public/uploads/dikpol
     *
     * @return array<int, string>
     */
    private function saveDokumentasiFiles(Request $request, string $namaKegiatan): array
    {
        $files = [];
        if ($request->hasFile('dokumentasi_files')) {
            foreach ($request->file('dokumentasi_files') as $f) {
                if ($f && $f->isValid()) {
                    $files[] = $f;
                }
            }
        }
        if ($request->hasFile('dokumentasi')) {
            $single = $request->file('dokumentasi');
            if ($single && $single->isValid()) {
                $files[] = $single;
            }
        }

        if (empty($files)) {
            return [];
        }

        $destPath = public_path('uploads/dikpol');
        if (!File::exists($destPath)) {
            File::makeDirectory($destPath, 0755, true);
        }

        $saved = [];
        $slug = Str::slug(substr($namaKegiatan, 0, 30)) ?: 'kegiatan';
        foreach ($files as $idx => $file) {
            $fileName = 'dikpol_' . time() . '_' . ($idx + 1) . '_' . Str::random(4) . '_' . $slug . '.' . $file->getClientOriginalExtension();
            $file->move($destPath, $fileName);
            $saved[] = 'uploads/dikpol/' . $fileName;
        }

        return $saved;
    }
}
