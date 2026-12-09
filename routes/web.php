<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParpolController;
use App\Http\Controllers\PendidikanPolitikController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\WasbangController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal Utama Bakesbangpol (Daftar Modul - Smart Portal)
|--------------------------------------------------------------------------
*/
Route::get('/', [PortalController::class, 'index'])->name('portal.home');

/*
|--------------------------------------------------------------------------
| Modul 1: SIPARPOL (Data Partai Politik)
|--------------------------------------------------------------------------
*/
Route::get('/parpol', [ParpolController::class, 'index'])->name('parpol.home');
Route::get('/cetak-data', [ParpolController::class, 'cetak'])->name('parpol.cetak');
Route::post('/kirim-aspirasi', [ParpolController::class, 'storeAspirasi'])->name('parpol.aspirasi');
Route::post('/lapor-perubahan', [ParpolController::class, 'storePerubahan'])->name('parpol.lapor');

/*
|--------------------------------------------------------------------------
| Portal WASBANG (Bina Ideologi, Wawasan Kebangsaan & Karakter Bangsa)
| Pengarsipan Dokumentasi Laporan Kegiatan Luar Lapangan
|--------------------------------------------------------------------------
*/
Route::prefix('wasbang')->name('wasbang.')->group(function () {
    Route::get('/', [WasbangController::class, 'index'])->name('index');
    Route::get('/login', [WasbangController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [WasbangController::class, 'login'])->name('login.post');
    Route::post('/logout', [WasbangController::class, 'logout'])->name('logout');
    Route::post('/tambah', [WasbangController::class, 'store'])->name('store');
    Route::put('/update/{id}', [WasbangController::class, 'update'])->name('update');
    Route::get('/cetak', [WasbangController::class, 'cetak'])->name('cetak');
    Route::get('/cetak/{id}', [WasbangController::class, 'cetakDetail'])->name('cetak.detail');
    Route::get('/download/{id}/{type}', [WasbangController::class, 'downloadMedia'])->name('download');
    Route::delete('/hapus/{id}', [WasbangController::class, 'destroy'])->name('destroy');

    // Alur Permohonan & Validasi Izin Unduh Arsip (Free User & Staf Pelaksana)
    Route::post('/izin-unduh', [WasbangController::class, 'ajukanIzinUnduh'])->name('izin.ajukan');
    Route::post('/izin-unduh/cek', [WasbangController::class, 'cekStatusIzinUnduh'])->name('izin.cek');
    Route::post('/izin-unduh/{id}/setujui', [WasbangController::class, 'setujuiIzinUnduh'])->name('izin.setujui');
    Route::post('/izin-unduh/{id}/tolak', [WasbangController::class, 'tolakIzinUnduh'])->name('izin.tolak');

    // Alur Pra-Keberangkatan Dinas Luar: SPPD & Surat Pemberitahuan ke Sekolah (Khusus Penjaringan Paskibraka / Wasbang)
    Route::post('/persiapan', [WasbangController::class, 'storePersiapan'])->name('persiapan.store');
    Route::put('/persiapan/{id}', [WasbangController::class, 'updatePersiapan'])->name('persiapan.update');
    Route::post('/persiapan/{id}/setujui', [WasbangController::class, 'setujuiPersiapan'])->name('persiapan.setujui');
    Route::post('/persiapan/{id}/selesai', [WasbangController::class, 'selesaiPersiapan'])->name('persiapan.selesai');
    Route::delete('/persiapan/{id}', [WasbangController::class, 'destroyPersiapan'])->name('persiapan.destroy');
    Route::get('/persiapan/{id}/cetak-sppd', [WasbangController::class, 'cetakSppd'])->name('persiapan.cetak_sppd');
    Route::get('/persiapan/{id}/cetak-pemberitahuan', [WasbangController::class, 'cetakPemberitahuan'])->name('persiapan.cetak_pemberitahuan');
    Route::get('/persiapan/{id}/download/{jenis}', [WasbangController::class, 'downloadPersiapan'])->name('persiapan.download');
});

/*
|--------------------------------------------------------------------------
| Otentikasi & Login Multi-Role (Admin Bakesbangpol & Parpol)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Area Terproteksi (Wajib Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    // Manajemen Laporan Kegiatan Pendidikan Politik (Dikpol)
    Route::post('/pendidikan-politik', [PendidikanPolitikController::class, 'store'])->name('dikpol.store');
    Route::put('/pendidikan-politik/{id}', [PendidikanPolitikController::class, 'update'])->name('dikpol.update');
    Route::delete('/pendidikan-politik/{id}', [PendidikanPolitikController::class, 'destroy'])->name('dikpol.destroy');

    // Pembaruan Visi & Misi oleh Pengurus Partai
    Route::put('/parpol/visi-misi', [ParpolController::class, 'updateVisiMisi'])->name('parpol.updateVisiMisi');

    // Manajemen Legalitas & Kepengurusan Parpol oleh Admin Bakesbangpol
    Route::post('/admin/parpol', [ParpolController::class, 'storeByAdmin'])->name('admin.parpol.store');
    Route::put('/admin/parpol/{id}', [ParpolController::class, 'updateByAdmin'])->name('admin.parpol.update');
    Route::delete('/admin/parpol/{id}', [ParpolController::class, 'destroyByAdmin'])->name('admin.parpol.destroy');
    Route::patch('/admin/aspirasi/{id}/status', [ParpolController::class, 'updateStatusAspirasi'])->name('admin.aspirasi.status');
    Route::delete('/admin/aspirasi/{id}', [ParpolController::class, 'destroyAspirasi'])->name('admin.aspirasi.destroy');

    // Manajemen Akun Admin Bakesbangpol / Poldagri (Berbasis NIP)
    Route::post('/admin/users', [AuthController::class, 'storeAdmin'])->name('admin.users.store');
    Route::put('/admin/users/{id}', [AuthController::class, 'updateAdmin'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [AuthController::class, 'destroyAdmin'])->name('admin.users.destroy');
});
