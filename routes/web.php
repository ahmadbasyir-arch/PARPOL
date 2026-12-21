<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParpolController;
use App\Http\Controllers\PendidikanPolitikController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\UmpegController;
use App\Http\Controllers\UmpegManagementController;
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
});

/*
|--------------------------------------------------------------------------
| Modul UMPEG (Pengelolaan & Pemeliharaan EBMD)
|--------------------------------------------------------------------------
*/
Route::prefix('umpeg')->name('umpeg.')->group(function () {

    // Dashboard utama UMPEG
    Route::get('/', [UmpegController::class, 'index'])
        ->name('dashboard');

    // Landing page pengelolaan EBMD
    Route::get('/peminjaman-ebmd', [UmpegController::class, 'peminjaman'])
        ->name('peminjaman');

    // Halaman Login pengelolaan EBMD
    Route::get('/peminjaman-ebmd/login', [UmpegController::class, 'login'])
        ->name('peminjaman.login');
    Route::post('/peminjaman-ebmd/login', [UmpegController::class, 'authenticate'])
        ->middleware('throttle:5,1')
        ->name('peminjaman.login.submit');
    Route::post('/peminjaman-ebmd/logout', [UmpegController::class, 'logout'])
        ->middleware('umpeg.role:umpeg_admin,umpeg_super_admin')
        ->name('peminjaman.logout');

    // Landing page Pemeliharaan EBMD
    Route::get('/pemeliharaan-ebmd', [UmpegController::class, 'pemeliharaan'])
        ->name('pemeliharaan');

    Route::post('/pemeliharaan-ebmd/laporan', [UmpegController::class, 'submitMaintenance'])
        ->middleware('throttle:10,1')
        ->name('pemeliharaan.report');

    Route::get('/admin/dashboard', [UmpegController::class, 'adminDashboard'])
        ->middleware('umpeg.role:umpeg_admin,umpeg_super_admin')
        ->name('admin.dashboard');

    Route::get('/super-admin/dashboard', [UmpegController::class, 'superAdminDashboard'])
        ->middleware('umpeg.role:umpeg_super_admin')
        ->name('super-admin.dashboard');

    Route::middleware('umpeg.role:umpeg_admin,umpeg_super_admin')->prefix('/admin')->name('management.')->group(function () {
        Route::get('/barang', [UmpegManagementController::class, 'assets'])->name('assets');
        Route::post('/barang', [UmpegManagementController::class, 'storeAsset'])->name('assets.store');
        Route::put('/barang/{asset}', [UmpegManagementController::class, 'updateAsset'])->name('assets.update');
        Route::delete('/barang/{asset}', [UmpegManagementController::class, 'destroyAsset'])->name('assets.destroy');

        Route::get('/pegawai', [UmpegManagementController::class, 'employees'])->name('employees');
        Route::post('/pegawai', [UmpegManagementController::class, 'storeEmployee'])->name('employees.store');
        Route::put('/pegawai/{employee}', [UmpegManagementController::class, 'updateEmployee'])->name('employees.update');
        Route::delete('/pegawai/{employee}', [UmpegManagementController::class, 'destroyEmployee'])->name('employees.destroy');
        Route::get('/pakta-integritas', [UmpegManagementController::class, 'integrityPacts'])->name('integrity-pacts');
        Route::get('/pakta-integritas/{employee}', [UmpegManagementController::class, 'showIntegrityPact'])->name('integrity-pacts.show');

        Route::get('/ruangan', [UmpegManagementController::class, 'rooms'])->name('rooms');
        Route::post('/ruangan', [UmpegManagementController::class, 'storeRoom'])->name('rooms.store');
        Route::put('/ruangan/{room}', [UmpegManagementController::class, 'updateRoom'])->name('rooms.update');
        Route::delete('/ruangan/{room}', [UmpegManagementController::class, 'destroyRoom'])->name('rooms.destroy');

        Route::get('/penempatan', [UmpegManagementController::class, 'placements'])->name('placements');
        Route::post('/penempatan', [UmpegManagementController::class, 'storePlacement'])->name('placements.store');

        Route::get('/laporan', [UmpegManagementController::class, 'reports'])->name('reports');
        Route::get('/riwayat-aktivitas', [UmpegManagementController::class, 'activities'])->name('activities');

        Route::get('/kir', [UmpegManagementController::class, 'kirInspections'])->name('kir');
        Route::post('/kir', [UmpegManagementController::class, 'createKirInspection'])->name('kir.store');
        Route::get('/kir/{inspection}', [UmpegManagementController::class, 'showKirInspection'])->name('kir.show');
        Route::put('/kir/{inspection}', [UmpegManagementController::class, 'updateKirInspection'])->name('kir.update');
    });

    Route::get('/pemeliharaan-ebmd/admin/login', [UmpegController::class, 'pemeliharaanAdminLogin'])
        ->name('pemeliharaan.admin.login');
    Route::post('/pemeliharaan-ebmd/admin/login', [UmpegController::class, 'pemeliharaanAdminAuthenticate'])
        ->middleware('throttle:5,1')
        ->name('pemeliharaan.admin.authenticate');

    Route::middleware('umpeg.admin')->prefix('/pemeliharaan-ebmd/admin')->name('pemeliharaan.admin.')->group(function () {
        Route::get('/', [UmpegController::class, 'pemeliharaanAdminDashboard'])->name('dashboard');
        Route::post('/logout', [UmpegController::class, 'pemeliharaanAdminLogout'])->name('logout');
        Route::post('/aset', [UmpegController::class, 'storePemeliharaanAsset'])->name('assets.store');
        Route::put('/aset/{asset}', [UmpegController::class, 'updatePemeliharaanAsset'])->name('assets.update');
        Route::delete('/aset/{asset}', [UmpegController::class, 'destroyPemeliharaanAsset'])->name('assets.destroy');
        Route::post('/riwayat', [UmpegController::class, 'storePemeliharaanAdminRecord'])->name('records.store');
        Route::put('/riwayat/{maintenance}', [UmpegController::class, 'updatePemeliharaanRecord'])->name('records.update');
        Route::delete('/riwayat/{maintenance}', [UmpegController::class, 'destroyPemeliharaanRecord'])->name('records.destroy');
        Route::post('/parse-receipt', [UmpegController::class, 'parsePemeliharaanReceipt'])->name('receipts.parse');
        Route::post('/bbm', [UmpegController::class, 'storePemeliharaanFuel'])->name('fuel.store');
        Route::put('/bbm/{fuelLog}', [UmpegController::class, 'updatePemeliharaanFuel'])->name('fuel.update');
        Route::delete('/bbm/{fuelLog}', [UmpegController::class, 'destroyPemeliharaanFuel'])->name('fuel.destroy');
        Route::post('/pajak', [UmpegController::class, 'storePemeliharaanTax'])->name('taxes.store');
        Route::put('/pajak/{vehicleTax}', [UmpegController::class, 'updatePemeliharaanTax'])->name('taxes.update');
        Route::delete('/pajak/{vehicleTax}', [UmpegController::class, 'destroyPemeliharaanTax'])->name('taxes.destroy');
        Route::post('/bku', [UmpegController::class, 'storePemeliharaanBku'])->name('bku.store');
        Route::put('/bku/{transaction}', [UmpegController::class, 'updatePemeliharaanBku'])->name('bku.update');
        Route::delete('/bku/{transaction}', [UmpegController::class, 'destroyPemeliharaanBku'])->name('bku.destroy');
        Route::get('/laporan', [UmpegController::class, 'pemeliharaanReports'])->name('reports');
        Route::get('/laporan/export', [UmpegController::class, 'exportPemeliharaanReports'])->name('reports.export');
        Route::get('/laporan-workbook', [UmpegController::class, 'pemeliharaanWorkbookReport'])->name('workbook');
        Route::get('/lampiran/{type}/{id}', [UmpegController::class, 'downloadPemeliharaanReceipt'])->name('receipts.download');
    });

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
