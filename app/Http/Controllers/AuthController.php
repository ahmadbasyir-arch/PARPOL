<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Parpol;
use App\Models\PendidikanPolitik;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan formulir login SIPARPOL
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // Ambil daftar parpol untuk fitur Quick-Fill Demo Akun
        $parpols = Parpol::orderBy('nomor_urut')->get();

        return view('auth.login', compact('parpols'));
    }

    /**
     * Proses otentikasi login (mendukung Email atau NIP Pegawai)
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|max:255',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email atau NIP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Sanitasi input login & password untuk mencegah kegagalan akibat spasi/kapitalisasi tidak sengaja
        $identifier = trim($credentials['email']);
        $password = trim($credentials['password']);
        $remember = $request->boolean('remember');
        $authenticated = false;

        if (str_contains($identifier, '@')) {
            if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
                $authenticated = Auth::attempt([
                    'email' => strtolower($identifier),
                    'password' => $password,
                ], $remember);
            }
        } else {
            $normalizedNip = preg_replace('/[\s-]+/', '', $identifier);
            if ($normalizedNip !== '' && ctype_digit($normalizedNip)) {
                $candidates = User::whereNotNull('nip')
                    ->whereRaw("REPLACE(REPLACE(nip, ' ', ''), '-', '') = ?", [$normalizedNip])
                    ->orderBy('id')
                    ->get();

                foreach ($candidates as $candidate) {
                    if (Hash::check($password, $candidate->password)) {
                        Auth::login($candidate, $remember);
                        $authenticated = true;
                        break;
                    }
                }
            }
        }

        if ($authenticated) {
            $request->session()->regenerate();

            $user = Auth::user();
            $namaPengguna = $user->name;

            if ($user->isUmpegSuperAdmin()) {
                return redirect()->route('umpeg.super-admin.dashboard');
            } elseif ($user->isUmpegAdmin()) {
                return redirect()->route('umpeg.admin.dashboard');
            } elseif ($user->isKabidWasbang()) {
                return redirect()->intended(route('wasbang.index'))
                    ->with('wasbang_success', "Selamat datang, Ibu {$namaPengguna}! Anda berhasil masuk sebagai Kepala Bidang Wasbang Bakesbangpol Kab. Tanah Laut.");
            } elseif ($user->isStafWasbang()) {
                return redirect()->intended(route('wasbang.index'))
                    ->with('wasbang_success', "Selamat datang, {$namaPengguna}! Anda berhasil masuk sebagai Staf Pelaksana Pengarsipan Bidang Wasbang.");
            } elseif ($user->isAdmin()) {
                return redirect()->intended(route('dashboard'))
                    ->with('login_success', "Selamat datang, Bapak/Ibu {$namaPengguna}! Anda masuk sebagai Administrator / Kepala Badan Kesatuan Bangsa dan Politik.");
            } else {
                $namaPartai = $user->parpol->nama_partai ?? 'Partai Politik';
                return redirect()->intended(route('dashboard'))
                    ->with('login_success', "Selamat datang, {$namaPengguna}! Anda masuk sebagai perwakilan resmi {$namaPartai}.");
            }
        }

        return back()->withErrors([
            'email' => 'Email/NIP atau kata sandi yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Tampilan Dashboard terintegrasi (Admin Bakesbangpol & Pengurus Parpol)
     */
    public function dashboard()
    {
        $user = Auth::user();

        if ($user->isUmpegSuperAdmin()) {
            return redirect()->route('umpeg.super-admin.dashboard');
        }

        if ($user->isUmpegAdmin()) {
            return redirect()->route('umpeg.admin.dashboard');
        }

        // 1. Pengguna Khusus Bidang Wasbang (Kabid Wasbang & Staf Wasbang)
        if ($user->isKabidWasbang() || $user->isStafWasbang()) {
            return redirect()->route('wasbang.index')
                ->with('wasbang_success', "Selamat datang di Panel Pengarsipan & Pelaporan Bidang Wasbang, {$user->name}.");
        }

        // 2. Admin Bakesbangpol (Kepala Badan / Superadmin Kesbangpol)
        if ($user->isAdmin()) {
            $totalParpol = Parpol::count();
            $dikpols = PendidikanPolitik::with('parpol')->latest()->get();
            $dikpolByParpol = $dikpols
                ->filter(fn ($d) => $d->parpol !== null)
                ->sortBy(fn ($d) => $d->parpol->nomor_urut)
                ->groupBy('parpol_id');
            $totalBiaya = $dikpols->sum('jumlah_biaya');
            $totalPeserta = $dikpols->sum('peserta_jumlah');
            $parpols = Parpol::with('pendidikanPolitik')->orderBy('nomor_urut')->get();
            $permohonans = Aspirasi::latest()->get();
            $totalSk3p3Ada = Parpol::where('sk3p3', 'Ada')->count();
            $adminUsers = User::whereIn('role', ['admin', 'kaban', 'superadmin'])->orderBy('id')->get();

            return view('dashboard.admin', compact(
                'user',
                'totalParpol',
                'dikpols',
                'dikpolByParpol',
                'totalBiaya',
                'totalPeserta',
                'parpols',
                'permohonans',
                'totalSk3p3Ada',
                'adminUsers'
            ));
        }

        // 3. Operator / LO Partai Politik
        $parpol = $user->parpol;
        if (!$parpol) {
            return redirect()->route('parpol.home');
        }

        $dikpols = PendidikanPolitik::where('parpol_id', $user->parpol_id)->latest()->get();
        $totalBiaya = $dikpols->sum('jumlah_biaya');
        $totalPeserta = $dikpols->sum('peserta_jumlah');

        return view('dashboard.parpol', compact(
            'user',
            'parpol',
            'dikpols',
            'totalBiaya',
            'totalPeserta'
        ));
    }

    /**
     * Validasi format & keunikan NIP asli (mengabaikan spasi dan tanda hubung)
     */
    private function validateAndNormalizeNip(string $rawNip, ?int $ignoreUserId = null): ?string
    {
        $normalizedNip = preg_replace('/[\s-]+/', '', trim($rawNip));

        if ($normalizedNip === '' || !ctype_digit($normalizedNip) || strlen($normalizedNip) < 8 || strlen($normalizedNip) > 25) {
            return null;
        }

        $query = User::whereNotNull('nip')
            ->whereRaw("REPLACE(REPLACE(nip, ' ', ''), '-', '') = ?", [$normalizedNip]);

        if ($ignoreUserId !== null) {
            $query->where('id', '!=', $ignoreUserId);
        }

        if ($query->exists()) {
            return 'DUPLICATE';
        }

        return $normalizedNip;
    }

    /**
     * Daftarkan akun Admin Poldagri / Bakesbangpol baru menggunakan NIP asli
     */
    public function storeAdmin(Request $request)
    {
        abort_unless(Auth::check() && Auth::user()->isAdmin(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'required|string|max:50',
            'jabatan' => 'required|string|max:150',
            'email' => 'nullable|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama lengkap pegawai wajib diisi.',
            'nip.required' => 'Nomor Induk Pegawai (NIP) wajib diisi.',
            'jabatan.required' => 'Jabatan pegawai wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Alamat email tersebut sudah digunakan oleh akun lain.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $rawNip = trim($validated['nip']);
        $nipResult = $this->validateAndNormalizeNip($rawNip);

        if ($nipResult === null) {
            return redirect()->to(route('dashboard') . '#tab-admin-users')
                ->withErrors(['nip' => 'Format NIP tidak valid. Gunakan angka NIP asli (8-25 digit, boleh dengan atau tanpa spasi).'])
                ->with('open_modal_admin', 'create')
                ->withInput();
        }

        if ($nipResult === 'DUPLICATE') {
            return redirect()->to(route('dashboard') . '#tab-admin-users')
                ->withErrors(['nip' => "NIP {$rawNip} sudah terdaftar pada akun lain."])
                ->with('open_modal_admin', 'create')
                ->withInput();
        }

        $email = !empty($validated['email'])
            ? strtolower(trim($validated['email']))
            : null;

        User::create([
            'name' => trim($validated['name']),
            'nip' => $rawNip,
            'jabatan' => trim($validated['jabatan']),
            'email' => $email,
            'password' => Hash::make(trim($validated['password'])),
            'role' => 'admin',
            'parpol_id' => null,
        ]);

        return redirect()->to(route('dashboard') . '#tab-admin-users')
            ->with('success', "Akun Admin baru atas nama {$validated['name']} (NIP: {$rawNip}) berhasil didaftarkan dan dapat langsung login menggunakan NIP tersebut.");
    }

    /**
     * Perbarui data akun Admin (NIP, Nama, Jabatan, Email, dan Password opsional)
     */
    public function updateAdmin(Request $request, $id)
    {
        abort_unless(Auth::check() && Auth::user()->isAdmin(), 403);

        $adminUser = User::whereIn('role', ['admin', 'kaban', 'superadmin'])->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'required|string|max:50',
            'jabatan' => 'required|string|max:150',
            'email' => 'nullable|email|max:255|unique:users,email,' . $adminUser->id,
            'password' => 'nullable|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama lengkap pegawai wajib diisi.',
            'nip.required' => 'Nomor Induk Pegawai (NIP) wajib diisi.',
            'jabatan.required' => 'Jabatan pegawai wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Alamat email tersebut sudah digunakan oleh akun lain.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $rawNip = trim($validated['nip']);
        $nipResult = $this->validateAndNormalizeNip($rawNip, $adminUser->id);

        if ($nipResult === null) {
            return redirect()->to(route('dashboard') . '#tab-admin-users')
                ->withErrors(['nip' => 'Format NIP tidak valid. Gunakan angka NIP asli (8-25 digit, boleh dengan atau tanpa spasi).'])
                ->with('open_modal_admin', 'edit_' . $adminUser->id)
                ->withInput();
        }

        if ($nipResult === 'DUPLICATE') {
            return redirect()->to(route('dashboard') . '#tab-admin-users')
                ->withErrors(['nip' => "NIP {$rawNip} sudah terdaftar pada akun lain."])
                ->with('open_modal_admin', 'edit_' . $adminUser->id)
                ->withInput();
        }

        $email = !empty($validated['email'])
            ? strtolower(trim($validated['email']))
            : null;

        $updateData = [
            'name' => trim($validated['name']),
            'nip' => $rawNip,
            'jabatan' => trim($validated['jabatan']),
            'email' => $email,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make(trim($validated['password']));
        }

        $adminUser->update($updateData);

        return redirect()->to(route('dashboard') . '#tab-admin-users')
            ->with('success', "Data akun Admin {$adminUser->name} (NIP: {$rawNip}) berhasil diperbarui.");
    }

    /**
     * Hapus akun Admin lain
     */
    public function destroyAdmin($id)
    {
        abort_unless(Auth::check() && Auth::user()->isAdmin(), 403);

        if ((int) $id === (int) Auth::id()) {
            return redirect()->to(route('dashboard') . '#tab-admin-users')
                ->withErrors(['admin_user' => 'Anda tidak dapat menghapus akun yang sedang digunakan untuk login.']);
        }

        $adminUser = User::whereIn('role', ['admin', 'kaban', 'superadmin'])->findOrFail($id);
        $nama = $adminUser->name;
        $adminUser->delete();

        return redirect()->to(route('dashboard') . '#tab-admin-users')
            ->with('success', "Akun Admin {$nama} berhasil dihapus.");
    }

    /**
     * Proses logout dari sistem
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('parpol.home')
            ->with('success', 'Anda telah berhasil keluar (logout) dari sistem SIPARPOL.');
    }
}
