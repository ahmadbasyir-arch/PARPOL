<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Aspirasi;
use App\Models\Parpol;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ParpolController extends Controller
{
    /**
     * Tampilkan Portal Data Partai Politik Kabupaten Tanah Laut Tahun 2026
     */
    public function index(Request $request)
    {
        // Auto-seed jika database masih kosong
        if (Parpol::count() === 0) {
            \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'ParpolSeeder', '--force' => true]);
        }
        if (\App\Models\PendidikanPolitik::count() === 0) {
            \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'PendidikanPolitikSeeder', '--force' => true]);
        }

        $query = Parpol::with('pendidikanPolitik');

        // Filter berdasarkan pencarian nama partai, akronim, atau nama pengurus
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nama_partai', 'like', "%{$search}%")
                  ->orWhere('akronim', 'like', "%{$search}%")
                  ->orWhere('ketua', 'like', "%{$search}%")
                  ->orWhere('sekretaris', 'like', "%{$search}%")
                  ->orWhere('bendahara', 'like', "%{$search}%")
                  ->orWhere('lo_nama', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        // Filter kecamatan
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }

        // Pagination (default 9 partai per halaman agar pas dengan grid 3 kolom, opsi 6 | 9 | Semua)
        $perPageInput = $request->input('per_page', 9);
        if ($perPageInput === 'all' || (int) $perPageInput >= 20) {
            $perPage = max(Parpol::count(), 20);
        } else {
            $perPage = (int) $perPageInput;
            if (!in_array($perPage, [6, 9])) {
                $perPage = 9;
            }
        }

        $parpols = $query->orderBy('nomor_urut')->paginate($perPage)->withQueryString();
        $allParpols = Parpol::with('pendidikanPolitik')->orderBy('nomor_urut')->get();

        // Statistik Keseluruhan
        $totalParpol = Parpol::count();
        $totalPelaihari = Parpol::where('kecamatan', 'Pelaihari')->count();
        $totalBatuAmpar = Parpol::where('kecamatan', 'Batu Ampar')->count();
        $totalLo = Parpol::whereNotNull('lo_hp')->count();
        $totalSkAda = Parpol::where('sk3p3', 'Ada')->count();
        $totalSkBlm = Parpol::where('sk3p3', '!=', 'Ada')->count();

        // Data Realisasi Pendidikan Politik (Banpol)
        $dikpols = \App\Models\PendidikanPolitik::with('parpol')->get();
        $dikpolByParpol = $dikpols
            ->filter(fn ($d) => $d->parpol !== null)
            ->sortBy(fn ($d) => $d->parpol->nomor_urut)
            ->groupBy('parpol_id');
        $totalDikpol = $dikpols->count();
        $totalBiayaDikpol = $dikpols->sum('jumlah_biaya');
        $totalPesertaDikpol = $dikpols->sum('peserta_jumlah');
        $totalTempatDikpol = $dikpols->pluck('tempat_pelaksanaan')->unique()->count();

        $aspirasiTerbaru = Aspirasi::latest()->take(5)->get();

        return view('parpol.index', compact(
            'parpols',
            'allParpols',
            'totalParpol',
            'totalPelaihari',
            'totalBatuAmpar',
            'totalLo',
            'totalSkAda',
            'totalSkBlm',
            'aspirasiTerbaru',
            'dikpols',
            'dikpolByParpol',
            'totalDikpol',
            'totalBiayaDikpol',
            'totalPesertaDikpol',
            'totalTempatDikpol'
        ));
    }

    /**
     * Tampilan Cetak Dokumen Resmi Data Parpol Kab. Tanah Laut Tahun 2026
     */
    public function cetak()
    {
        $parpols = Parpol::orderBy('nomor_urut')->get();
        return view('parpol.cetak', compact('parpols'));
    }

    /**
     * Simpan formulir aspirasi / pengaduan masyarakat
     */
    public function storeAspirasi(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'kategori' => 'required|string',
            'subjek' => 'required|string|max:255',
            'pesan' => 'required|string|max:2000',
        ], [
            'nama.required' => 'Nama pengirim wajib diisi.',
            'email.required' => 'Email atau kontak wajib diisi.',
            'kategori.required' => 'Silakan pilih kategori pesan.',
            'subjek.required' => 'Subjek atau perihal wajib diisi.',
            'pesan.required' => 'Isi pesan wajib diisi.',
        ]);

        Aspirasi::create($validated);

        return redirect()->to(url()->previous() . '#aspirasi')
            ->with('aspirasi_success', 'Terima kasih. Pesan atau aspirasi Anda telah berhasil dikirimkan ke Tim Layanan Informasi Partai Politik Kabupaten Tanah Laut.');
    }

    /**
     * Simpan laporan permohonan pembaruan data pengurus / alamat DPC Parpol
     */
    public function storePerubahan(Request $request)
    {
        $validated = $request->validate([
            'nama_partai' => 'required|string|max:100',
            'nama_pemohon' => 'required|string|max:255',
            'jabatan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'rincian_perubahan' => 'required|string|max:2000',
        ]);

        // Simpan sebagai aspirasi berlabel koreksi data
        Aspirasi::create([
            'nama' => $validated['nama_pemohon'] . ' (' . $validated['jabatan'] . ' ' . $validated['nama_partai'] . ')',
            'email' => 'lo.' . strtolower(str_replace(' ', '', $validated['nama_partai'])) . '@tanahlautkab.go.id',
            'kategori' => 'Pembaruan Data Pengurus',
            'subjek' => 'Permohonan Update Data: ' . $validated['nama_partai'],
            'pesan' => "No HP Pemohon: {$validated['no_hp']}\n\nRincian Pembaruan:\n" . $validated['rincian_perubahan'],
            'status' => 'diproses',
        ]);

        return redirect()->to(url()->previous() . '#lapor')
            ->with('lapor_success', 'Permohonan pembaruan data DPC ' . $validated['nama_partai'] . ' berhasil diajukan. Tim verifikator akan menghubungi nomor LO untuk konfirmasi berkas SK.');
    }

    /**
     * Perbarui Visi & Misi resmi partai (oleh Pengurus Partai dari Dashboard)
     */
    public function updateVisiMisi(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'parpol_id' => 'required|exists:parpols,id',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
        ]);

        // Pastikan hanya admin atau operator partai yang bersangkutan yang dapat mengedit
        if (!$user->isAdmin() && $user->parpol_id != $validated['parpol_id']) {
            return back()->withErrors(['Akses ditolak: Anda hanya berwenang memperbarui data visi & misi partai Anda sendiri.']);
        }

        $parpol = Parpol::findOrFail($validated['parpol_id']);
        $parpol->update([
            'visi' => $validated['visi'],
            'misi' => $validated['misi'],
        ]);

        return back()->with('success', 'Visi & Misi resmi partai ' . $parpol->akronim . ' berhasil diperbarui dan disinkronkan ke portal publik!');
    }

    /**
     * Pastikan hanya Administrator Bakesbangpol yang dapat mengelola data parpol.
     */
    private function authorizeAdminParpol(): void
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Akses ditolak: Hanya Administrator Bakesbangpol yang berhak mengelola data partai politik.');
        }
    }

    /**
     * Validasi field Partai Politik untuk form tambah maupun ubah oleh Admin Bakesbangpol.
     */
    private function validateAdminParpol(Request $request): array
    {
        $validated = $request->validate([
            'nomor_urut' => 'required|integer|min:1|max:999',
            'nama_partai' => 'required|string|max:255',
            'akronim' => 'required|string|max:50',
            'warna_primer' => 'nullable|string|max:20',
            'logo' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,svg|max:3072',
            'ketua' => 'required|string|max:255',
            'no_hp_ketua' => 'nullable|string|max:50',
            'sekretaris' => 'required|string|max:255',
            'bendahara' => 'required|string|max:255',
            'no_sk' => 'required|string|max:255',
            'tanggal_sk' => 'nullable|string|max:100',
            'sk3p3' => 'required|string|in:Ada,Dalam Proses,Belum Ada',
            'sk3p3_dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:10240',
            'sk3p3_ttd_foto' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:10240',
            'lo_nama' => 'nullable|string|max:255',
            'lo_hp' => 'nullable|string|max:50',
            'alamat' => 'nullable|string|max:500',
            'kelurahan_desa' => 'nullable|string|max:150',
            'kecamatan' => 'nullable|string|max:100',
            'visi' => 'nullable|string|max:2000',
            'misi' => 'nullable|string|max:3000',
        ], [
            'nomor_urut.required' => 'Nomor urut partai politik wajib diisi.',
            'nama_partai.required' => 'Nama lengkap partai politik wajib diisi.',
            'akronim.required' => 'Singkatan/akronim partai politik wajib diisi.',
            'logo.mimes' => 'Format file logo harus JPG, PNG, GIF, WEBP, atau SVG.',
            'logo.max' => 'Ukuran file logo maksimal 3 MB.',
            'ketua.required' => 'Nama Ketua partai politik wajib diisi.',
            'sekretaris.required' => 'Nama Sekretaris partai politik wajib diisi.',
            'bendahara.required' => 'Nama Bendahara partai politik wajib diisi.',
            'no_sk.required' => 'Nomor Surat Keputusan (SK) DPP wajib diisi.',
            'sk3p3.required' => 'Status verifikasi kelengkapan SK3P3 wajib dipilih.',
        ]);

        unset($validated['logo']);
        unset($validated['sk3p3_dokumen']);
        unset($validated['sk3p3_ttd_foto']);
        $validated['warna_primer'] = filled($validated['warna_primer'] ?? null) ? $validated['warna_primer'] : '#b91c1c';
        $validated['lo_nama'] = filled($validated['lo_nama'] ?? null) ? $validated['lo_nama'] : '-';
        $validated['alamat'] = filled($validated['alamat'] ?? null) ? $validated['alamat'] : '-';
        $validated['kecamatan'] = filled($validated['kecamatan'] ?? null) ? $validated['kecamatan'] : 'Pelaihari';

        return $validated;
    }

    /**
     * Simpan logo parpol yang diunggah ke public/uploads/parpol dan hapus file lama jika diganti.
     */
    private function saveLogoUpload(Request $request, string $akronim, ?string $oldRawLogo = null): ?string
    {
        if (!$request->hasFile('logo')) {
            return null;
        }

        $uploadDir = public_path('uploads/parpol');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        if ($oldRawLogo && str_starts_with($oldRawLogo, 'uploads/parpol/')) {
            $oldPath = public_path($oldRawLogo);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }

        $file = $request->file('logo');
        $slug = Str::slug($akronim) ?: 'parpol';
        $filename = 'logo-' . $slug . '-' . time() . '-' . Str::random(5) . '.' . $file->getClientOriginalExtension();
        $file->move($uploadDir, $filename);

        return 'uploads/parpol/' . $filename;
    }

    /**
     * Penambahan data partai politik baru oleh Admin Bakesbangpol
     */
    public function storeByAdmin(Request $request)
    {
        $this->authorizeAdminParpol();

        $data = $this->validateAdminParpol($request);
        $data['kabupaten'] = 'Tanah Laut';
        $data['provinsi'] = 'Kalimantan Selatan';
        $data['logo'] = $this->saveLogoUpload($request, $data['akronim']) ?? 'images/logo-parpol.svg';
        $data['sk3p3_dokumen'] = $this->saveSk3p3File($request, 'sk3p3_dokumen', 'sk3p3', $data['akronim']);
        $data['sk3p3_ttd_foto'] = $this->saveSk3p3File($request, 'sk3p3_ttd_foto', 'ttd-surat', $data['akronim']);

        $parpol = Parpol::create($data);

        return back()->with('success', 'Partai politik baru "' . $parpol->akronim . ' (' . $parpol->nama_partai . ')" berhasil ditambahkan. Total terdaftar kini ' . Parpol::count() . ' partai.');
    }

    /**
     * Pembaruan data pengurus, legalitas SK DPP, status SK3P3, logo, dan kontak LO oleh Admin Bakesbangpol
     */
    public function updateByAdmin(Request $request, $id)
    {
        $this->authorizeAdminParpol();

        $parpol = Parpol::findOrFail($id);
        $data = $this->validateAdminParpol($request);

        $uploadedLogo = $this->saveLogoUpload($request, $data['akronim'], $parpol->getRawOriginal('logo'));
        if ($uploadedLogo !== null) {
            $data['logo'] = $uploadedLogo;
        }
        $uploadedSk3p3 = $this->saveSk3p3File($request, 'sk3p3_dokumen', 'sk3p3', $data['akronim'], $parpol->sk3p3_dokumen);
        if ($uploadedSk3p3 !== null) {
            $data['sk3p3_dokumen'] = $uploadedSk3p3;
        }
        $uploadedTtdFoto = $this->saveSk3p3File($request, 'sk3p3_ttd_foto', 'ttd-surat', $data['akronim'], $parpol->sk3p3_ttd_foto);
        if ($uploadedTtdFoto !== null) {
            $data['sk3p3_ttd_foto'] = $uploadedTtdFoto;
        }

        $parpol->update($data);

        return back()->with('success', 'Data lengkap partai politik ' . $parpol->akronim . ' berhasil diperbarui oleh Administrator Bakesbangpol!');
    }

    /**
     * Penghapusan data partai politik beserta file unggahan terkait oleh Admin Bakesbangpol
     */
    public function destroyByAdmin($id)
    {
        $this->authorizeAdminParpol();

        $parpol = Parpol::with('pendidikanPolitik')->findOrFail($id);

        foreach ($parpol->pendidikanPolitik as $dikpol) {
            if (!empty($dikpol->dokumentasi) && str_starts_with($dikpol->dokumentasi, 'uploads/')) {
                $docPath = public_path($dikpol->dokumentasi);
                if (File::exists($docPath)) {
                    File::delete($docPath);
                }
            }
        }

        User::where('parpol_id', $parpol->id)->update(['parpol_id' => null]);

        $rawLogo = $parpol->getRawOriginal('logo');
        if ($rawLogo && str_starts_with($rawLogo, 'uploads/parpol/')) {
            $logoPath = public_path($rawLogo);
            if (File::exists($logoPath)) {
                File::delete($logoPath);
            }
        }

        foreach ([$parpol->sk3p3_dokumen, $parpol->sk3p3_ttd_foto] as $docFile) {
            if ($docFile && str_starts_with($docFile, 'uploads/sk3p3/')) {
                $documentPath = public_path($docFile);
                if (File::exists($documentPath)) {
                    File::delete($documentPath);
                }
            }
        }

        $akronim = $parpol->akronim;
        $namaPartai = $parpol->nama_partai;
        $parpol->delete();

        return back()->with('success', 'Partai politik "' . $akronim . ' (' . $namaPartai . ')" berhasil dihapus. Total terdaftar kini ' . Parpol::count() . ' partai.');
    }

    /**
     * Simpan berkas hasil pindai SK3P3 atau foto/tanda tangan surat ke public/uploads/sk3p3.
     */
    private function saveSk3p3File(Request $request, string $fieldName, string $prefix, string $akronim, ?string $oldDocument = null): ?string
    {
        if (!$request->hasFile($fieldName)) {
            return null;
        }

        if ($oldDocument && str_starts_with($oldDocument, 'uploads/sk3p3/')) {
            $oldPath = public_path($oldDocument);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }

        $directory = public_path('uploads/sk3p3');
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $file = $request->file($fieldName);
        $filename = $prefix . '-' . Str::slug($akronim) . '-' . time() . '-' . Str::random(5) . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'uploads/sk3p3/' . $filename;
    }

    /**
     * Perbarui status permohonan pembaruan data/aspirasi dari LO partai
     */
    public function updateStatusAspirasi(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403);
        }

        $aspirasi = Aspirasi::findOrFail($id);
        $status = $request->input('status', 'selesai');
        $aspirasi->update(['status' => $status]);

        return back()->with('success', 'Status permohonan LO/Aspirasi berhasil diperbarui menjadi: ' . ucfirst($status));
    }

    /**
     * Hapus arsip permohonan pembaruan data / aspirasi
     */
    public function destroyAspirasi($id)
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403);
        }

        $aspirasi = Aspirasi::findOrFail($id);
        $aspirasi->delete();

        return back()->with('success', 'Arsip permohonan LO/Aspirasi berhasil dihapus.');
    }
}
