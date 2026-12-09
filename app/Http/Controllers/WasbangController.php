<?php

namespace App\Http\Controllers;

use App\Models\WasbangIzinUnduh;
use App\Models\WasbangKegiatan;
use App\Models\WasbangSuratPersiapan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class WasbangController extends Controller
{
    /**
     * Tampilkan Halaman Login Khusus Bidang WASBANG
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('wasbang.index');
        }

        return view('wasbang.login');
    }

    /**
     * Proses Login Khusus Bidang WASBANG
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email akun Wasbang wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $credentials['email'] = strtolower(trim($credentials['email']));
        $credentials['password'] = trim($credentials['password']);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->isParpol()) {
                return redirect()->route('dashboard')
                    ->with('login_success', "Anda login dengan akun {$user->name}. Anda telah dialihkan ke Dashboard Partai Politik.");
            }

            $nama = $user->name;
            if ($user->isKaban()) {
                $msg = "Selamat datang, Bapak {$nama}! Anda berhasil masuk sebagai Kepala Badan Kesbangpol Kab. Tanah Laut.";
            } elseif ($user->isKabidWasbang()) {
                $msg = "Selamat datang, Ibu {$nama}! Anda berhasil masuk sebagai Kepala Bidang Wasbang Bakesbangpol Kab. Tanah Laut.";
            } elseif ($user->isStafWasbang()) {
                $msg = "Selamat datang, {$nama}! Anda berhasil masuk sebagai Staf Pelaksana Pengarsipan Bidang Wasbang.";
            } else {
                $msg = "Selamat datang, Bapak/Ibu {$nama}! Anda berhasil masuk ke Sistem Informasi Pengarsipan Wasbang.";
            }

            return redirect()->intended(route('wasbang.index'))->with('wasbang_success', $msg);
        }

        return back()->withErrors([
            'email' => 'Alamat email atau kata sandi yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Logout Khusus Pengguna Bidang WASBANG
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('wasbang.index')
            ->with('wasbang_success', 'Anda telah berhasil keluar (logout) dari sistem pengarsipan Wasbang.');
    }

    /**
     * Tampilkan Portal Pengarsipan Dokumentasi Kegiatan Luar Bidang Wasbang
     */
    public function index(Request $request)
    {
        $query = WasbangKegiatan::query();

        // Filter Pencarian
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('rincian', 'like', "%{$search}%")
                  ->orWhere('pelaksana', 'like', "%{$search}%")
                  ->orWhere('sasaran_peserta', 'like', "%{$search}%");
            });
        }

        // Filter Kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter Bulan Pelaksanaan
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        // Filter Tahun Pelaksanaan
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->tahun);
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Urutan terbaru
        $kegiatans = $query->orderBy('tanggal', 'desc')->get();

        // Statistik Pengarsipan
        $totalKegiatan = WasbangKegiatan::count();
        $totalFoto = WasbangKegiatan::all()->sum(function ($k) {
            return $k->jumlah_foto;
        });
        if ($totalFoto === 0) {
            $totalFoto = WasbangKegiatan::whereNotNull('foto')->count();
        }
        $totalVideo = WasbangKegiatan::where(function ($q) {
            $q->whereNotNull('video')->orWhereNotNull('video_url');
        })->count();
        $totalSelesai = WasbangKegiatan::where('status', 'Selesai Dilaksanakan')->count();
        $totalBerlangsung = WasbangKegiatan::where('status', 'Sedang Dilaksanakan')->count();

        // Kategori List (Disesuaikan dengan Tupoksi Wasbang, Penjaringan Paskibraka SMA/Pesantren, & Menghadiri Acara)
        $kategoriList = [
            'Penjaringan & Seleksi Paskibraka (SMA/SMK/Pesantren)',
            'Paskibraka & Kepemimpinan Pemuda',
            'Menghadiri Acara Kedinasan & Undangan Luar',
            'Wawasan Kebangsaan',
            'Bina Ideologi Pancasila',
            'Karakter Bangsa & Moralitas',
            'Bela Negara & Ketahanan Bangsa',
            'Pembauran Kebangsaan & Kerukunan',
            'Monitoring, Evaluasi & Kunjungan Lapangan',
            'Lainnya / Kegiatan Lapangan Terpadu',
        ];

        // Data Permohonan Izin Unduh (Khusus Modul Wasbang)
        $daftarIzin = WasbangIzinUnduh::with(['kegiatan', 'approver'])->latest()->get();
        $pendingIzinCount = WasbangIzinUnduh::where('status', 'pending')->count();

        // Data Persiapan Pra-Keberangkatan (SPPD & Surat Pemberitahuan ke Sekolah)
        $daftarPersiapan = WasbangSuratPersiapan::with(['kegiatan', 'approver', 'creator'])
            ->orderBy('tanggal_berangkat', 'desc')
            ->latest()
            ->get();
        $persiapanPendingCount = WasbangSuratPersiapan::where('status_persiapan', 'persiapan')->count();
        $persiapanSiapCount = WasbangSuratPersiapan::where('status_persiapan', 'siap_berangkat')->count();
        $nextNomorSppd = WasbangSuratPersiapan::generateNomorSppd();
        $nextNomorPemberitahuan = WasbangSuratPersiapan::generateNomorPemberitahuan();

        $viewData = compact(
            'kegiatans',
            'totalKegiatan',
            'totalFoto',
            'totalVideo',
            'totalSelesai',
            'totalBerlangsung',
            'kategoriList',
            'daftarIzin',
            'pendingIzinCount',
            'daftarPersiapan',
            'persiapanPendingCount',
            'persiapanSiapCount',
            'nextNomorSppd',
            'nextNomorPemberitahuan'
        );

        // Jika diminta tampilan publik atau pengguna belum login (Free User / Tamu / Peserta)
        if ($request->get('view') === 'publik' || !Auth::check()) {
            return view('wasbang.index', $viewData);
        }

        $user = Auth::user();

        // 1. Ruang Kerja Khusus Ibu Kabid Wasbang (Auranti Muraya Purihaningrum, S.STP.)
        if ($user->isKabidWasbang()) {
            return view('wasbang.kabid', $viewData);
        }

        // 2. Ruang Kerja Eksekutif Kepala Badan Kesbangpol (H. Bambang Kusdariman, S.I.P., M.Si.)
        if ($user->isKaban()) {
            return view('wasbang.kaban', $viewData);
        }

        // 3. Panel Kerja Khusus Staf Pelaksana Wasbang (Operator Lapangan)
        if ($user->isStafWasbang()) {
            return view('wasbang.staf', $viewData);
        }

        return view('wasbang.index', $viewData);
    }

    /**
     * Simpan dokumentasi kegiatan luar baru
     */
    public function store(Request $request)
    {
        // Pembatasan Akses: Hanya Staf Pelaksana Wasbang atau Admin/Kaban yang dapat mengarsipkan
        if (!Auth::check() || (!Auth::user()->isStafWasbang() && !Auth::user()->isAdmin())) {
            return redirect()->route('wasbang.login')
                ->with('wasbang_error', 'Akses ditolak. Formulir pengunggahan dokumentasi kegiatan hanya dapat diakses oleh Staf Pelaksana Bidang Wasbang.');
        }

        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'waktu' => 'nullable|string|max:50',
            'lokasi' => 'required|string|max:255',
            'sasaran_peserta' => 'nullable|string|max:255',
            'pelaksana' => 'nullable|string|max:255',
            'rincian' => 'required|string|max:10000',
            'status' => 'required|string|max:50',
            'foto' => 'nullable|file|mimes:jpeg,png,jpg,webp,svg|max:12288',
            'foto_tambahan' => 'nullable|array',
            'foto_tambahan.*' => 'file|mimes:jpeg,png,jpg,webp,svg|max:12288',
            'video' => 'nullable|file|mimes:mp4,mov,avi,webm,mkv|max:51200',
            'video_url' => 'nullable|url|max:255',
            'dokumen_laporan' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:20480',
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'kategori.required' => 'Kategori kegiatan wajib dipilih.',
            'tanggal.required' => 'Tanggal pelaksanaan kegiatan wajib diisi.',
            'lokasi.required' => 'Lokasi kegiatan luar wajib diisi.',
            'rincian.required' => 'Rincian / laporan hasil kegiatan wajib diisi.',
            'foto.mimes' => 'Format foto sampul harus berupa JPG, PNG, WEBP, atau SVG.',
            'foto_tambahan.*.mimes' => 'Format foto dokumentasi pendukung harus berupa JPG, PNG, WEBP, atau SVG.',
            'video.mimes' => 'Format video harus berupa MP4, WEBM, atau MOV.',
            'dokumen_laporan.mimes' => 'Format dokumen harus berupa PDF atau DOCX.',
        ]);

        // Auto hitung nama hari
        $validated['hari'] = WasbangKegiatan::getHariIndonesia($validated['tanggal']);

        if (empty($validated['pelaksana'])) {
            $validated['pelaksana'] = 'Bidang Bina Ideologi, Wawasan Kebangsaan & Karakter Bangsa';
        }

        $destPathFoto = public_path('uploads/wasbang/foto');
        if (!File::exists($destPathFoto)) {
            File::makeDirectory($destPathFoto, 0755, true);
        }

        // Handle upload foto utama
        if ($request->hasFile('foto')) {
            $fotoFile = $request->file('foto');
            $fotoName = 'foto_' . time() . '_' . Str::slug(substr($validated['nama_kegiatan'], 0, 30)) . '.' . $fotoFile->getClientOriginalExtension();
            $fotoFile->move($destPathFoto, $fotoName);
            $validated['foto'] = 'uploads/wasbang/foto/' . $fotoName;
        }

        // Handle upload foto tambahan / dokumentasi galeri
        $tambahanList = [];
        if ($request->hasFile('foto_tambahan')) {
            foreach ($request->file('foto_tambahan') as $idx => $extraFile) {
                if ($extraFile && $extraFile->isValid()) {
                    $extraName = 'foto_galeri_' . time() . '_' . ($idx + 1) . '_' . Str::slug(substr($validated['nama_kegiatan'], 0, 20)) . '.' . $extraFile->getClientOriginalExtension();
                    $extraFile->move($destPathFoto, $extraName);
                    $tambahanList[] = 'uploads/wasbang/foto/' . $extraName;
                }
            }
        }

        // Jika foto utama kosong tetapi ada foto tambahan, jadikan foto tambahan pertama sebagai foto utama
        if (empty($validated['foto']) && !empty($tambahanList)) {
            $validated['foto'] = array_shift($tambahanList);
        }

        if (!empty($tambahanList)) {
            $validated['foto_tambahan'] = $tambahanList;
        }

        // Handle upload video
        if ($request->hasFile('video')) {
            $videoFile = $request->file('video');
            $videoName = 'video_' . time() . '_' . Str::slug(substr($validated['nama_kegiatan'], 0, 30)) . '.' . $videoFile->getClientOriginalExtension();
            $destPath = public_path('uploads/wasbang/video');
            if (!File::exists($destPath)) {
                File::makeDirectory($destPath, 0755, true);
            }
            $videoFile->move($destPath, $videoName);
            $validated['video'] = 'uploads/wasbang/video/' . $videoName;
        }

        // Handle upload dokumen laporan
        if ($request->hasFile('dokumen_laporan')) {
            $dokFile = $request->file('dokumen_laporan');
            $dokName = 'laporan_' . time() . '_' . Str::slug(substr($validated['nama_kegiatan'], 0, 30)) . '.' . $dokFile->getClientOriginalExtension();
            $destPath = public_path('uploads/wasbang/laporan');
            if (!File::exists($destPath)) {
                File::makeDirectory($destPath, 0755, true);
            }
            $dokFile->move($destPath, $dokName);
            $validated['dokumen_laporan'] = 'uploads/wasbang/laporan/' . $dokName;
        }

        WasbangKegiatan::create($validated);

        return redirect()->route('wasbang.index', ['#arsip-kegiatan'])
            ->with('wasbang_success', 'Dokumentasi laporan kegiatan luar "' . $validated['nama_kegiatan'] . '" berhasil diarsipkan.');
    }

    /**
     * Perbarui data dokumentasi kegiatan luar lapangan yang telah tersimpan
     */
    public function update(Request $request, $id)
    {
        // Pembatasan Akses: Hanya Staf Pelaksana Wasbang atau Admin/Kaban yang dapat mengedit arsip
        if (!Auth::check() || (!Auth::user()->isStafWasbang() && !Auth::user()->isAdmin())) {
            return redirect()->route('wasbang.login')
                ->with('wasbang_error', 'Akses ditolak. Pengeditan arsip kegiatan hanya dapat dilakukan oleh Staf Pelaksana Bidang Wasbang.');
        }

        $kegiatan = WasbangKegiatan::findOrFail($id);

        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'waktu' => 'nullable|string|max:50',
            'lokasi' => 'required|string|max:255',
            'sasaran_peserta' => 'nullable|string|max:255',
            'pelaksana' => 'nullable|string|max:255',
            'rincian' => 'required|string|max:10000',
            'status' => 'required|string|max:50',
            'foto' => 'nullable|file|mimes:jpeg,png,jpg,webp,svg|max:12288',
            'foto_tambahan' => 'nullable|array',
            'foto_tambahan.*' => 'file|mimes:jpeg,png,jpg,webp,svg|max:12288',
            'video' => 'nullable|file|mimes:mp4,mov,avi,webm,mkv|max:51200',
            'video_url' => 'nullable|url|max:255',
            'dokumen_laporan' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:20480',
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'kategori.required' => 'Kategori kegiatan wajib dipilih.',
            'tanggal.required' => 'Tanggal pelaksanaan kegiatan wajib diisi.',
            'lokasi.required' => 'Lokasi kegiatan luar wajib diisi.',
            'rincian.required' => 'Rincian / laporan hasil kegiatan wajib diisi.',
            'foto.mimes' => 'Format foto sampul harus berupa JPG, PNG, WEBP, atau SVG.',
            'foto_tambahan.*.mimes' => 'Format foto pendukung harus berupa JPG, PNG, WEBP, atau SVG.',
            'video.mimes' => 'Format video harus berupa MP4, MOV, AVI, WEBM, atau MKV.',
            'dokumen_laporan.mimes' => 'Format berkas laporan harus berupa PDF, DOC, DOCX, XLS, atau XLSX.',
        ]);

        $validated['hari'] = WasbangKegiatan::getHariIndonesia($validated['tanggal']);

        if (empty($validated['pelaksana'])) {
            $validated['pelaksana'] = 'Bidang Bina Ideologi, Wawasan Kebangsaan & Karakter Bangsa';
        }

        $destPathFoto = public_path('uploads/wasbang/foto');
        if (!File::exists($destPathFoto)) {
            File::makeDirectory($destPathFoto, 0755, true);
        }

        // Handle upload foto utama baru (jika ada)
        if ($request->hasFile('foto')) {
            if ($kegiatan->foto && str_starts_with($kegiatan->foto, 'uploads/')) {
                File::delete(public_path($kegiatan->foto));
            }
            $fotoFile = $request->file('foto');
            $fotoName = 'foto_' . time() . '_' . Str::slug(substr($validated['nama_kegiatan'], 0, 30)) . '.' . $fotoFile->getClientOriginalExtension();
            $fotoFile->move($destPathFoto, $fotoName);
            $validated['foto'] = 'uploads/wasbang/foto/' . $fotoName;
        }

        // Handle upload foto tambahan / galeri baru
        if ($request->hasFile('foto_tambahan')) {
            $existingTambahan = $kegiatan->foto_tambahan ? (is_array($kegiatan->foto_tambahan) ? $kegiatan->foto_tambahan : json_decode($kegiatan->foto_tambahan, true)) : [];
            $tambahanList = is_array($existingTambahan) ? $existingTambahan : [];

            foreach ($request->file('foto_tambahan') as $idx => $extraFile) {
                if ($extraFile && $extraFile->isValid()) {
                    $extraName = 'foto_galeri_' . time() . '_' . ($idx + 1) . '_' . Str::slug(substr($validated['nama_kegiatan'], 0, 20)) . '.' . $extraFile->getClientOriginalExtension();
                    $extraFile->move($destPathFoto, $extraName);
                    $tambahanList[] = 'uploads/wasbang/foto/' . $extraName;
                }
            }
            $validated['foto_tambahan'] = $tambahanList;
        }

        // Handle upload video baru
        if ($request->hasFile('video')) {
            if ($kegiatan->video && str_starts_with($kegiatan->video, 'uploads/')) {
                File::delete(public_path($kegiatan->video));
            }
            $videoFile = $request->file('video');
            $videoName = 'video_' . time() . '_' . Str::slug(substr($validated['nama_kegiatan'], 0, 30)) . '.' . $videoFile->getClientOriginalExtension();
            $destPath = public_path('uploads/wasbang/video');
            if (!File::exists($destPath)) {
                File::makeDirectory($destPath, 0755, true);
            }
            $videoFile->move($destPath, $videoName);
            $validated['video'] = 'uploads/wasbang/video/' . $videoName;
        }

        // Handle hapus dokumen laporan (jika dicentang staf)
        if ($request->boolean('hapus_dokumen')) {
            if ($kegiatan->dokumen_laporan && str_starts_with($kegiatan->dokumen_laporan, 'uploads/')) {
                File::delete(public_path($kegiatan->dokumen_laporan));
            }
            $validated['dokumen_laporan'] = null;
        } elseif ($request->hasFile('dokumen_laporan')) {
            // Handle upload dokumen laporan baru (mengganti berkas surat/SPJ/LPJ lama)
            if ($kegiatan->dokumen_laporan && str_starts_with($kegiatan->dokumen_laporan, 'uploads/')) {
                File::delete(public_path($kegiatan->dokumen_laporan));
            }
            $dokFile = $request->file('dokumen_laporan');
            $dokName = 'laporan_' . time() . '_' . Str::slug(substr($validated['nama_kegiatan'], 0, 30)) . '.' . $dokFile->getClientOriginalExtension();
            $destPath = public_path('uploads/wasbang/laporan');
            if (!File::exists($destPath)) {
                File::makeDirectory($destPath, 0755, true);
            }
            $dokFile->move($destPath, $dokName);
            $validated['dokumen_laporan'] = 'uploads/wasbang/laporan/' . $dokName;
        }

        $kegiatan->update($validated);

        return redirect()->back()
            ->with('wasbang_success', 'Perubahan dokumentasi kegiatan "' . $kegiatan->nama_kegiatan . '" berhasil disimpan.');
    }

    /**
     * Unduh file media (foto / video / laporan)
     * CATATAN KEBIJAKAN IBU KABID WASBANG:
     * - Free User / Pengunjung Publik wajib memiliki izin yang telah disetujui oleh Staf Pelaksana Wasbang
     * - Pengguna internal kedinasan (Staf Wasbang, Ibu Kabid, Bapak Kepala Badan) dapat mengunduh langsung
     */
    public function downloadMedia(Request $request, $id, $type)
    {
        $kegiatan = WasbangKegiatan::findOrFail($id);
        $slug = Str::slug($kegiatan->nama_kegiatan);

        // Cek apakah pengguna adalah pejabat/pegawai kedinasan internal yang sedang login
        $isOfficial = Auth::check() && (
            Auth::user()->isStafWasbang() || 
            Auth::user()->isKabidWasbang() || 
            Auth::user()->isKaban() || 
            Auth::user()->isAdmin()
        );

        if (!$isOfficial) {
            // Free User / Tamu Publik: Wajib memiliki izin unduh yang telah divalidasi oleh Staf Pelaksana
            $token = $request->query('token');
            $kode = $request->query('kode');

            $izin = null;
            if ($token) {
                $izin = WasbangIzinUnduh::where('token_akses', $token)
                    ->where('wasbang_kegiatan_id', $kegiatan->id)
                    ->first();
            } elseif ($kode) {
                $izin = WasbangIzinUnduh::where('kode_izin', $kode)
                    ->where('wasbang_kegiatan_id', $kegiatan->id)
                    ->first();
            }

            if (!$izin || !$izin->canDownload()) {
                $pesanError = 'Sesuai kebijakan Kepala Bidang Wasbang Bakesbangpol Kab. Tanah Laut, pengunduhan berkas dan dokumentasi kegiatan memerlukan izin validasi dari Staf Pelaksana Wasbang untuk mencegah penyalahgunaan. Silakan ajukan permohonan izin unduh.';
                if ($izin) {
                    if ($izin->isPending()) {
                        $pesanError = 'Permohonan izin unduh Anda (' . $izin->kode_izin . ') masih MENUNGGU VALIDASI oleh Staf Pelaksana Wasbang. Mohon bersabar menunggu persetujuan petugas.';
                    } elseif ($izin->isRejected()) {
                        $pesanError = 'Permohonan izin unduh Anda (' . $izin->kode_izin . ') DITOLAK oleh Staf Pelaksana Wasbang. Catatan: ' . ($izin->catatan_staf ?? 'Berkas bersifat internal dinas.');
                    } elseif ($izin->isExpired()) {
                        $pesanError = 'Masa berlaku izin unduh Anda (' . $izin->kode_izin . ') telah KEDALUWARSA. Silakan ajukan permohonan baru.';
                    }
                }

                return redirect()->route('wasbang.index', ['#kegiatan-' . $kegiatan->id])
                    ->with('wasbang_error', $pesanError)
                    ->with('minta_izin_kegiatan_id', $kegiatan->id)
                    ->with('minta_izin_kegiatan_nama', $kegiatan->nama_kegiatan);
            }

            // Validasi jenis berkas yang diizinkan
            if ($izin->jenis_berkas !== 'semua') {
                if ($type === 'dokumen' && !in_array($izin->jenis_berkas, ['dokumen', 'lpj'])) {
                    return redirect()->back()->with('wasbang_error', 'Izin unduh Anda (' . $izin->kode_izin . ') hanya berlaku untuk jenis berkas: ' . strtoupper($izin->jenis_berkas));
                }
                if ($type === 'foto' && $izin->jenis_berkas !== 'foto') {
                    return redirect()->back()->with('wasbang_error', 'Izin unduh Anda (' . $izin->kode_izin . ') hanya berlaku untuk jenis berkas: ' . strtoupper($izin->jenis_berkas));
                }
                if ($type === 'video' && $izin->jenis_berkas !== 'video') {
                    return redirect()->back()->with('wasbang_error', 'Izin unduh Anda (' . $izin->kode_izin . ') hanya berlaku untuk jenis berkas: ' . strtoupper($izin->jenis_berkas));
                }
            }

            // Catat counter unduhan berhasil
            $izin->increment('jumlah_diunduh');
        }

        // Eksekusi pengunduhan berkas fisik dari server
        if ($type === 'foto' && $kegiatan->foto) {
            $filePath = public_path($kegiatan->foto);
            if (File::exists($filePath)) {
                $ext = pathinfo($filePath, PATHINFO_EXTENSION);
                return response()->download($filePath, "Dokumentasi_Foto_{$slug}.{$ext}");
            }
        } elseif ($type === 'video' && $kegiatan->video) {
            $filePath = public_path($kegiatan->video);
            if (File::exists($filePath)) {
                $ext = pathinfo($filePath, PATHINFO_EXTENSION);
                return response()->download($filePath, "Dokumentasi_Video_{$slug}.{$ext}");
            }
        } elseif ($type === 'dokumen' && $kegiatan->dokumen_laporan) {
            $filePath = public_path($kegiatan->dokumen_laporan);
            if (File::exists($filePath)) {
                $ext = pathinfo($filePath, PATHINFO_EXTENSION);
                return response()->download($filePath, "Laporan_Kegiatan_{$slug}.{$ext}");
            }
        }

        return redirect()->back()->with('wasbang_error', 'Berkas media yang diminta tidak tersedia di penyimpanan server.');
    }

    /**
     * Pengajuan Permohonan Izin Unduh Arsip oleh Free User / Pengunjung Publik
     */
    public function ajukanIzinUnduh(Request $request)
    {
        $validated = $request->validate([
            'wasbang_kegiatan_id' => 'required|exists:wasbang_kegiatans,id',
            'nama_pemohon' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'kontak' => 'required|string|max:100',
            'jenis_berkas' => 'required|string|in:semua,foto,video,dokumen',
            'keperluan' => 'required|string|max:1000',
        ], [
            'wasbang_kegiatan_id.required' => 'Kegiatan yang diajukan tidak valid.',
            'nama_pemohon.required' => 'Nama lengkap pemohon wajib diisi.',
            'instansi.required' => 'Asal instansi / sekolah / organisasi wajib diisi.',
            'kontak.required' => 'Nomor WhatsApp atau Email aktif wajib diisi.',
            'jenis_berkas.required' => 'Pilih jenis arsip yang ingin diunduh.',
            'keperluan.required' => 'Tuliskan alasan / tujuan keperluan pengunduhan arsip.',
        ]);

        $kegiatan = WasbangKegiatan::findOrFail($validated['wasbang_kegiatan_id']);
        $kodeIzin = WasbangIzinUnduh::generateKodeIzin();

        $izin = WasbangIzinUnduh::create([
            'kode_izin' => $kodeIzin,
            'wasbang_kegiatan_id' => $kegiatan->id,
            'jenis_berkas' => $validated['jenis_berkas'],
            'nama_pemohon' => trim($validated['nama_pemohon']),
            'instansi' => trim($validated['instansi']),
            'kontak' => trim($validated['kontak']),
            'keperluan' => trim($validated['keperluan']),
            'status' => 'pending',
        ]);

        return redirect()->back()
            ->with('wasbang_success', "Permohonan izin unduh berhasil dikirim kepada Staf Pelaksana Wasbang! Kode Tiket Anda: {$kodeIzin}. Mohon menunggu validasi petugas.")
            ->with('kode_izin_terbaru', $kodeIzin)
            ->with('izin_terbaru_id', $izin->id);
    }

    /**
     * Cek Status Permohonan Izin Unduh oleh Free User
     */
    public function cekStatusIzinUnduh(Request $request)
    {
        $request->validate([
            'kata_kunci' => 'required|string|max:100',
        ], [
            'kata_kunci.required' => 'Masukkan Kode Tiket Izin (contoh: WBS-IZIN-XXXX) atau Nomor WhatsApp pemohon.',
        ]);

        $query = trim($request->kata_kunci);
        $izin = WasbangIzinUnduh::with('kegiatan')
            ->where('kode_izin', $query)
            ->orWhere('kontak', $query)
            ->latest()
            ->first();

        if (!$izin) {
            return redirect()->back()
                ->with('wasbang_error', "Data permohonan izin dengan kode tiket atau kontak \"{$query}\" tidak ditemukan dalam sistem.")
                ->withInput();
        }

        return redirect()->back()
            ->with('hasil_cek_izin', $izin);
    }

    /**
     * Staf Pelaksana Wasbang Menyetujui Izin Unduh Free User
     */
    public function setujuiIzinUnduh(Request $request, $id)
    {
        if (!Auth::check() || (!Auth::user()->isStafWasbang() && !Auth::user()->isAdmin())) {
            return redirect()->route('wasbang.login')
                ->with('wasbang_error', 'Akses ditolak. Validasi persetujuan izin unduh hanya dapat dilakukan oleh Staf Pelaksana Wasbang.');
        }

        $izin = WasbangIzinUnduh::findOrFail($id);
        $token = WasbangIzinUnduh::generateTokenAkses();

        $catatan = $request->input('catatan_staf');
        if (empty($catatan)) {
            $catatan = 'Disetujui oleh Staf Pelaksana Wasbang. Berkas diizinkan untuk keperluan resmi/edukasi yang sah.';
        }

        $izin->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => Carbon::now(),
            'token_akses' => $token,
            'expires_at' => Carbon::now()->addDays(7), // masa berlaku 7 hari
            'catatan_staf' => trim($catatan),
        ]);

        return redirect()->back()
            ->with('wasbang_success', "Permohonan izin unduh dari {$izin->nama_pemohon} ({$izin->kode_izin}) berhasil DISETUJUI. Token akses telah aktif.");
    }

    /**
     * Staf Pelaksana Wasbang Menolak Izin Unduh Free User
     */
    public function tolakIzinUnduh(Request $request, $id)
    {
        if (!Auth::check() || (!Auth::user()->isStafWasbang() && !Auth::user()->isAdmin())) {
            return redirect()->route('wasbang.login')
                ->with('wasbang_error', 'Akses ditolak. Validasi penolakan izin unduh hanya dapat dilakukan oleh Staf Pelaksana Wasbang.');
        }

        $izin = WasbangIzinUnduh::findOrFail($id);

        $catatan = $request->input('catatan_staf');
        if (empty($catatan)) {
            $catatan = 'Permohonan belum dapat disetujui oleh Staf Pelaksana Wasbang karena berkas bersifat internal atau tujuan belum memenuhi kriteria dinas.';
        }

        $izin->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => Carbon::now(),
            'catatan_staf' => trim($catatan),
        ]);

        return redirect()->back()
            ->with('wasbang_success', "Permohonan izin unduh dari {$izin->nama_pemohon} ({$izin->kode_izin}) telah DITOLAK dengan catatan yang tersimpan.");
    }

    /**
     * Cetak rekapitulasi semua arsip laporan kegiatan bidang wasbang
     */
    public function cetak(Request $request)
    {
        $query = WasbangKegiatan::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->tahun);
        }

        $kegiatans = $query->orderBy('tanggal', 'desc')->get();

        return view('wasbang.cetak', compact('kegiatans'));
    }

    /**
     * Cetak lembar laporan dokumentasi tunggal (Berita Acara Kegiatan Luar)
     */
    public function cetakDetail($id)
    {
        $kegiatan = WasbangKegiatan::findOrFail($id);
        return view('wasbang.cetak-detail', compact('kegiatan'));
    }

    /**
     * Hapus arsip kegiatan
     */
    public function destroy($id)
    {
        // Pembatasan Akses: Hanya Staf Pelaksana Wasbang atau Admin/Kaban yang dapat menghapus arsip
        if (!Auth::check() || (!Auth::user()->isStafWasbang() && !Auth::user()->isAdmin())) {
            return redirect()->route('wasbang.login')
                ->with('wasbang_error', 'Akses ditolak. Penghapusan arsip kegiatan hanya dapat dilakukan oleh Staf Pelaksana Bidang Wasbang.');
        }

        $kegiatan = WasbangKegiatan::findOrFail($id);

        // Hapus file dari disk jika ada
        if ($kegiatan->foto && str_starts_with($kegiatan->foto, 'uploads/')) {
            File::delete(public_path($kegiatan->foto));
        }
        if ($kegiatan->foto_tambahan) {
            $tambahan = is_array($kegiatan->foto_tambahan) ? $kegiatan->foto_tambahan : json_decode($kegiatan->foto_tambahan, true);
            if (is_array($tambahan)) {
                foreach ($tambahan as $extraPhoto) {
                    if (is_string($extraPhoto) && str_starts_with($extraPhoto, 'uploads/')) {
                        File::delete(public_path($extraPhoto));
                    }
                }
            }
        }
        if ($kegiatan->video && str_starts_with($kegiatan->video, 'uploads/')) {
            File::delete(public_path($kegiatan->video));
        }
        if ($kegiatan->dokumen_laporan && str_starts_with($kegiatan->dokumen_laporan, 'uploads/')) {
            File::delete(public_path($kegiatan->dokumen_laporan));
        }

        $nama = $kegiatan->nama_kegiatan;
        $kegiatan->delete();

        return redirect()->route('wasbang.index', ['#arsip-kegiatan'])
            ->with('wasbang_success', 'Dokumentasi kegiatan "' . $nama . '" berhasil dihapus dari arsip.');
    }

    /**
     * =========================================================================
     * ADMINISTRASI PRA-KEBERANGKATAN (SPPD & SURAT PEMBERITAHUAN KE SEKOLAH)
     * Khusus persiapan sebelum tim Bakesbangpol berangkat ke sekolah/lapangan
     * =========================================================================
     */
    public function storePersiapan(Request $request)
    {
        if (!Auth::check() || !Auth::user()->isWasbang()) {
            return redirect()->route('wasbang.login')
                ->with('wasbang_error', 'Akses ditolak. Fitur pembuatan SPPD & Surat Pemberitahuan hanya untuk Tim Internal Bidang Wasbang.');
        }

        $validated = $request->validate([
            'wasbang_kegiatan_id' => 'nullable|exists:wasbang_kegiatans,id',
            'jenis_kegiatan' => 'required|string|max:255',
            'nomor_sppd' => 'required|string|max:120',
            'nomor_surat_pemberitahuan' => 'required|string|max:120',
            'tanggal_surat' => 'required|date',
            'tanggal_berangkat' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_berangkat',
            'waktu_kunjungan' => 'nullable|string|max:80',
            'sekolah_tujuan' => 'required|string|max:255',
            'alamat_tujuan' => 'nullable|string|max:255',
            'kepada_yth' => 'nullable|string|max:255',
            'maksud_perjalanan' => 'required|string|max:3000',
            'petugas_berangkat' => 'required|string|max:3000',
            'pejabat_pemberi_perintah' => 'nullable|string|max:255',
            'alat_angkut' => 'nullable|string|max:150',
            'tempat_berangkat' => 'nullable|string|max:255',
            'mata_anggaran' => 'nullable|string|max:255',
            'perkiraan_peserta' => 'nullable|string|max:255',
            'catatan_persiapan' => 'nullable|string|max:3000',
            'file_sppd' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'file_surat_pemberitahuan' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ], [
            'nomor_sppd.required' => 'Nomor SPPD wajib diisi.',
            'nomor_surat_pemberitahuan.required' => 'Nomor Surat Pemberitahuan ke sekolah wajib diisi.',
            'tanggal_berangkat.required' => 'Tanggal berangkat wajib diisi.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh lebih awal dari tanggal berangkat.',
            'sekolah_tujuan.required' => 'Nama sekolah atau instansi tujuan wajib diisi.',
            'maksud_perjalanan.required' => 'Maksud perjalanan dinas wajib diisi.',
            'petugas_berangkat.required' => 'Daftar petugas yang berangkat wajib diisi.',
        ]);

        $validated['kepada_yth'] = !empty($validated['kepada_yth']) ? $validated['kepada_yth'] : ('Kepala ' . $validated['sekolah_tujuan']);
        $validated['pejabat_pemberi_perintah'] = !empty($validated['pejabat_pemberi_perintah']) ? $validated['pejabat_pemberi_perintah'] : 'Kepala Badan Kesatuan Bangsa dan Politik Kabupaten Tanah Laut';
        $validated['alat_angkut'] = !empty($validated['alat_angkut']) ? $validated['alat_angkut'] : 'Kendaraan Dinas Roda Empat';
        $validated['tempat_berangkat'] = !empty($validated['tempat_berangkat']) ? $validated['tempat_berangkat'] : 'Kantor Bakesbangpol Kab. Tanah Laut (Pelaihari)';
        $validated['mata_anggaran'] = !empty($validated['mata_anggaran']) ? $validated['mata_anggaran'] : ('DPA Bakesbangpol Kab. Tanah Laut Tahun Anggaran ' . date('Y'));
        $validated['created_by'] = Auth::id();
        $validated['status_persiapan'] = (Auth::user()->isKabidWasbang() || Auth::user()->isKaban() || Auth::user()->isAdmin())
            ? 'siap_berangkat'
            : 'persiapan';

        if ($validated['status_persiapan'] === 'siap_berangkat') {
            $validated['disetujui_oleh'] = Auth::id();
            $validated['disetujui_at'] = Carbon::now();
        }

        $destPath = public_path('uploads/wasbang/persiapan');
        if (!File::exists($destPath)) {
            File::makeDirectory($destPath, 0755, true);
        }

        if ($request->hasFile('file_sppd')) {
            $f = $request->file('file_sppd');
            $name = 'sppd_' . time() . '_' . Str::slug(substr($validated['sekolah_tujuan'], 0, 25)) . '.' . $f->getClientOriginalExtension();
            $f->move($destPath, $name);
            $validated['file_sppd'] = 'uploads/wasbang/persiapan/' . $name;
        }

        if ($request->hasFile('file_surat_pemberitahuan')) {
            $f = $request->file('file_surat_pemberitahuan');
            $name = 'pemberitahuan_' . time() . '_' . Str::slug(substr($validated['sekolah_tujuan'], 0, 25)) . '.' . $f->getClientOriginalExtension();
            $f->move($destPath, $name);
            $validated['file_surat_pemberitahuan'] = 'uploads/wasbang/persiapan/' . $name;
        }

        WasbangSuratPersiapan::create($validated);

        return redirect()->route('wasbang.index', ['#persiapan-berangkat'])
            ->with('wasbang_success', 'Administrasi pra-keberangkatan (SPPD & Surat Pemberitahuan ke ' . $validated['sekolah_tujuan'] . ') berhasil disimpan dan siap dicetak.');
    }

    public function updatePersiapan(Request $request, $id)
    {
        if (!Auth::check() || !Auth::user()->isWasbang()) {
            return redirect()->route('wasbang.login')
                ->with('wasbang_error', 'Akses ditolak.');
        }

        $persiapan = WasbangSuratPersiapan::findOrFail($id);

        $validated = $request->validate([
            'wasbang_kegiatan_id' => 'nullable|exists:wasbang_kegiatans,id',
            'jenis_kegiatan' => 'required|string|max:255',
            'nomor_sppd' => 'required|string|max:120',
            'nomor_surat_pemberitahuan' => 'required|string|max:120',
            'tanggal_surat' => 'required|date',
            'tanggal_berangkat' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_berangkat',
            'waktu_kunjungan' => 'nullable|string|max:80',
            'sekolah_tujuan' => 'required|string|max:255',
            'alamat_tujuan' => 'nullable|string|max:255',
            'kepada_yth' => 'nullable|string|max:255',
            'maksud_perjalanan' => 'required|string|max:3000',
            'petugas_berangkat' => 'required|string|max:3000',
            'alat_angkut' => 'nullable|string|max:150',
            'mata_anggaran' => 'nullable|string|max:255',
            'perkiraan_peserta' => 'nullable|string|max:255',
            'catatan_persiapan' => 'nullable|string|max:3000',
            'file_sppd' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'file_surat_pemberitahuan' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $destPath = public_path('uploads/wasbang/persiapan');
        if (!File::exists($destPath)) {
            File::makeDirectory($destPath, 0755, true);
        }

        if ($request->hasFile('file_sppd')) {
            if ($persiapan->file_sppd && File::exists(public_path($persiapan->file_sppd))) {
                File::delete(public_path($persiapan->file_sppd));
            }
            $f = $request->file('file_sppd');
            $name = 'sppd_' . time() . '_' . Str::slug(substr($validated['sekolah_tujuan'], 0, 25)) . '.' . $f->getClientOriginalExtension();
            $f->move($destPath, $name);
            $validated['file_sppd'] = 'uploads/wasbang/persiapan/' . $name;
        }

        if ($request->hasFile('file_surat_pemberitahuan')) {
            if ($persiapan->file_surat_pemberitahuan && File::exists(public_path($persiapan->file_surat_pemberitahuan))) {
                File::delete(public_path($persiapan->file_surat_pemberitahuan));
            }
            $f = $request->file('file_surat_pemberitahuan');
            $name = 'pemberitahuan_' . time() . '_' . Str::slug(substr($validated['sekolah_tujuan'], 0, 25)) . '.' . $f->getClientOriginalExtension();
            $f->move($destPath, $name);
            $validated['file_surat_pemberitahuan'] = 'uploads/wasbang/persiapan/' . $name;
        }

        $persiapan->update($validated);

        return redirect()->route('wasbang.index', ['#persiapan-berangkat'])
            ->with('wasbang_success', 'Data SPPD & Surat Pemberitahuan ke "' . $persiapan->sekolah_tujuan . '" berhasil diperbarui.');
    }

    public function setujuiPersiapan($id)
    {
        if (!Auth::check() || (!Auth::user()->isKabidWasbang() && !Auth::user()->isKaban() && !Auth::user()->isAdmin())) {
            return redirect()->back()
                ->with('wasbang_error', 'Akses ditolak. Persetujuan kesiapan berangkat SPPD hanya dapat disahkan oleh Kepala Bidang Wasbang atau Kepala Badan.');
        }

        $persiapan = WasbangSuratPersiapan::findOrFail($id);
        $persiapan->update([
            'status_persiapan' => 'siap_berangkat',
            'disetujui_oleh' => Auth::id(),
            'disetujui_at' => Carbon::now(),
        ]);

        return redirect()->route('wasbang.index', ['#persiapan-berangkat'])
            ->with('wasbang_success', 'Persiapan keberangkatan (SPPD & Surat Pemberitahuan ke ' . $persiapan->sekolah_tujuan . ') telah DISAHKAN dan berstatus SIAP BERANGKAT.');
    }

    public function selesaiPersiapan($id)
    {
        if (!Auth::check() || !Auth::user()->isWasbang()) {
            return redirect()->route('wasbang.login')
                ->with('wasbang_error', 'Akses ditolak.');
        }

        $persiapan = WasbangSuratPersiapan::findOrFail($id);
        $persiapan->update([
            'status_persiapan' => 'selesai',
        ]);

        return redirect()->route('wasbang.index', ['#persiapan-berangkat'])
            ->with('wasbang_success', 'Kunjungan dinas luar ke "' . $persiapan->sekolah_tujuan . '" telah ditandai SELESAI DILAKSANAKAN.');
    }

    public function destroyPersiapan($id)
    {
        if (!Auth::check() || (!Auth::user()->isStafWasbang() && !Auth::user()->isAdmin())) {
            return redirect()->back()
                ->with('wasbang_error', 'Akses ditolak.');
        }

        $persiapan = WasbangSuratPersiapan::findOrFail($id);
        if ($persiapan->file_sppd && File::exists(public_path($persiapan->file_sppd))) {
            File::delete(public_path($persiapan->file_sppd));
        }
        if ($persiapan->file_surat_pemberitahuan && File::exists(public_path($persiapan->file_surat_pemberitahuan))) {
            File::delete(public_path($persiapan->file_surat_pemberitahuan));
        }

        $tujuan = $persiapan->sekolah_tujuan;
        $persiapan->delete();

        return redirect()->route('wasbang.index', ['#persiapan-berangkat'])
            ->with('wasbang_success', 'Data persiapan SPPD & Surat Pemberitahuan ke "' . $tujuan . '" berhasil dihapus.');
    }

    public function cetakSppd($id)
    {
        if (!Auth::check() || !Auth::user()->isWasbang()) {
            return redirect()->route('wasbang.login')
                ->with('wasbang_error', 'Silakan masuk dengan akun resmi Wasbang untuk mencetak SPPD.');
        }

        $persiapan = WasbangSuratPersiapan::with(['approver', 'creator', 'kegiatan'])->findOrFail($id);
        return view('wasbang.cetak-sppd', compact('persiapan'));
    }

    public function cetakPemberitahuan($id)
    {
        if (!Auth::check() || !Auth::user()->isWasbang()) {
            return redirect()->route('wasbang.login')
                ->with('wasbang_error', 'Silakan masuk dengan akun resmi Wasbang untuk mencetak Surat Pemberitahuan.');
        }

        $persiapan = WasbangSuratPersiapan::with(['approver', 'creator', 'kegiatan'])->findOrFail($id);
        return view('wasbang.cetak-pemberitahuan', compact('persiapan'));
    }

    public function downloadPersiapan($id, $jenis)
    {
        if (!Auth::check() || !Auth::user()->isWasbang()) {
            return redirect()->route('wasbang.login')
                ->with('wasbang_error', 'Berkas SPPD & Surat Pemberitahuan bersifat internal kedinasan Bakesbangpol.');
        }

        $persiapan = WasbangSuratPersiapan::findOrFail($id);
        $slug = Str::slug($persiapan->sekolah_tujuan);

        if ($jenis === 'sppd' && $persiapan->file_sppd && File::exists(public_path($persiapan->file_sppd))) {
            $ext = pathinfo($persiapan->file_sppd, PATHINFO_EXTENSION);
            return response()->download(public_path($persiapan->file_sppd), "SPPD_{$slug}.{$ext}");
        }

        if ($jenis === 'pemberitahuan' && $persiapan->file_surat_pemberitahuan && File::exists(public_path($persiapan->file_surat_pemberitahuan))) {
            $ext = pathinfo($persiapan->file_surat_pemberitahuan, PATHINFO_EXTENSION);
            return response()->download(public_path($persiapan->file_surat_pemberitahuan), "Surat_Pemberitahuan_{$slug}.{$ext}");
        }

        return redirect()->back()->with('wasbang_error', 'Berkas scan belum diunggah. Gunakan tombol Cetak SPPD / Cetak Surat Pemberitahuan untuk mencetak format resmi otomatis.');
    }
}
