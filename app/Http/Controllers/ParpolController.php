<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Aspirasi;
use App\Models\Parpol;
use Illuminate\Http\Request;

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

        // Pagination (default 9 partai per halaman agar pas dengan grid 3 kolom, opsi 6 | 9 | 20)
        $perPage = (int) $request->input('per_page', 9);
        if (!in_array($perPage, [6, 9, 20])) {
            $perPage = 9;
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
     * Pembaruan data pengurus, legalitas SK DPP, status SK3P3, dan kontak LO oleh Admin Bakesbangpol
     */
    public function updateByAdmin(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Akses ditolak: Hanya Administrator Bakesbangpol yang berhak memperbarui data legalitas partai politik.');
        }

        $parpol = Parpol::findOrFail($id);

        $validated = $request->validate([
            'ketua' => 'required|string|max:255',
            'no_hp_ketua' => 'nullable|string|max:50',
            'sekretaris' => 'required|string|max:255',
            'bendahara' => 'required|string|max:255',
            'no_sk' => 'required|string|max:255',
            'tanggal_sk' => 'nullable|string|max:100',
            'sk3p3' => 'required|string|in:Ada,Dalam Proses,Belum Ada',
            'lo_nama' => 'nullable|string|max:255',
            'lo_hp' => 'nullable|string|max:50',
            'alamat' => 'nullable|string|max:500',
            'kecamatan' => 'nullable|string|max:100',
        ], [
            'ketua.required' => 'Nama Ketua partai politik wajib diisi.',
            'sekretaris.required' => 'Nama Sekretaris partai politik wajib diisi.',
            'bendahara.required' => 'Nama Bendahara partai politik wajib diisi.',
            'no_sk.required' => 'Nomor Surat Keputusan (SK) DPP wajib diisi.',
            'sk3p3.required' => 'Status verifikasi kelengkapan SK3P3 wajib dipilih.',
        ]);

        $parpol->update($validated);

        return back()->with('success', 'Data kepengurusan (Ketua, Sekretaris, Bendahara) dan legalitas SK resmi partai ' . $parpol->akronim . ' berhasil diperbarui oleh Administrator Bakesbangpol!');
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
