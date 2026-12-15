<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
        return view('umpeg.peminjaman-ebmd.login');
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
