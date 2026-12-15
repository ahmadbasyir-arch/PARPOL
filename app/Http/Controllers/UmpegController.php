<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UmpegController extends Controller
{
    // Dashboard utama UMPEG
    public function index()
    {
        return view('umpeg.dashboard');
    }

    // Landing page Peminjaman EBMD
    public function peminjaman()
    {
        return view('umpeg.peminjaman-ebmd.dashboard');
    }

    // Halaman Login Peminjaman EBMD
    public function login()
    {
        $user = Auth::user();

        if ($user?->isUmpegSuperAdmin()) {
            return redirect()->route('umpeg.super-admin.dashboard');
        }

        if ($user?->isUmpegAdmin()) {
            return redirect()->route('umpeg.admin.dashboard');
        }

        return view('umpeg.peminjaman-ebmd.login');
    }

    public function authenticate(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', strtolower(trim($validated['email'])))
            ->whereIn('role', ['umpeg_admin', 'umpeg_super_admin'])
            ->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password tidak sesuai.'])
                ->onlyInput('email');
        }

        Auth::login($user);
        $request->session()->regenerate();

        $route = $user->isUmpegSuperAdmin()
            ? 'umpeg.super-admin.dashboard'
            : 'umpeg.admin.dashboard';

        return redirect()->intended(route($route));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('umpeg.peminjaman.login');
    }

    // Halaman Pemeliharaan EBMD
    public function pemeliharaan()
    {
        return view('umpeg.pemeliharaan-ebmd.dashboard');
    }

    public function adminDashboard()
    {
        return view('umpeg.peminjaman-ebmd.admin.dashboard');
    }

    public function superAdminDashboard()
    {
        return view('umpeg.peminjaman-ebmd.super-admin.dashboard');
    }
}
