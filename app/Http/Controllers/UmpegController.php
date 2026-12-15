<?php

namespace App\Http\Controllers;

use App\Models\EbmdAsset;
use App\Models\EbmdDocument;
use App\Models\EbmdEmployee;
use App\Models\EbmdLoan;
use App\Models\EbmdMaintenance;
use App\Models\EbmdRoom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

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

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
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

    // Halaman publik Pemeliharaan EBMD
    public function pemeliharaan()
    {
        $today = now()->startOfDay();
        $taxDueAssets = EbmdAsset::where('category', 'kendaraan')
            ->whereNotNull('tax_due_date')
            ->whereBetween('tax_due_date', [$today, $today->copy()->addDays(30)])
            ->orderBy('tax_due_date')
            ->get();

        return view('umpeg.pemeliharaan-ebmd.dashboard', [
            'vehicleCount' => EbmdAsset::where('category', 'kendaraan')->count(),
            'electronicsCount' => EbmdAsset::where('category', 'elektronik')->count(),
            'maintenanceCount' => EbmdMaintenance::count(),
            'totalCost' => EbmdMaintenance::sum('cost'),
            'paidTotal' => EbmdMaintenance::where('payment_status', 'lunas')->sum('cost'),
            'unpaidTotal' => EbmdMaintenance::where('payment_status', 'belum_dibayar')->sum('cost'),
            'taxDueAssets' => $taxDueAssets,
            'assets' => EbmdAsset::orderBy('name')->get(['id', 'name', 'category']),
        ]);
    }

    public function submitMaintenance(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => ['nullable', 'integer', 'exists:ebmd_assets,id'],
            'item_name' => ['nullable', 'string', 'max:150', 'required_without:asset_id'],
            'reporter_name' => ['required', 'string', 'max:150'],
            'reporter_phone' => ['required', 'string', 'max:30'],
            'description' => ['required', 'string', 'max:3000'],
        ], [
            'item_name.required_without' => 'Pilih aset atau isi nama barang yang perlu dipelihara.',
        ]);

        EbmdMaintenance::create([
            ...$validated,
            'reported_at' => today(),
            'status' => 'menunggu',
            'payment_status' => 'belum_dibayar',
            'cost' => 0,
        ]);

        return redirect()->route('umpeg.pemeliharaan')
            ->with('success', 'Laporan pemeliharaan berhasil dikirim. Admin akan menindaklanjuti laporan Anda.');
    }

    public function pemeliharaanAdminLogin()
    {
        if (Auth::guard('umpeg_admin')->check()) {
            return redirect()->route('umpeg.pemeliharaan.admin.dashboard');
        }

        return view('umpeg.pemeliharaan-ebmd.admin.login');
    }

    public function pemeliharaanAdminAuthenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = strtolower(trim($credentials['email']));

        if (! Auth::guard('umpeg_admin')->attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi admin tidak sesuai.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('umpeg.pemeliharaan.admin.dashboard'));
    }

    public function pemeliharaanAdminLogout(Request $request)
    {
        Auth::guard('umpeg_admin')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('umpeg.pemeliharaan.admin.login')
            ->with('success', 'Anda telah keluar dari Panel Admin Pemeliharaan EBMD.');
    }

    public function pemeliharaanAdminDashboard()
    {
        $today = now()->startOfDay();

        return view('umpeg.pemeliharaan-ebmd.admin.dashboard', [
            'admin' => Auth::guard('umpeg_admin')->user(),
            'vehicleCount' => EbmdAsset::where('category', 'kendaraan')->count(),
            'electronicsCount' => EbmdAsset::where('category', 'elektronik')->count(),
            'maintenanceCount' => EbmdMaintenance::count(),
            'totalCost' => EbmdMaintenance::sum('cost'),
            'paidTotal' => EbmdMaintenance::where('payment_status', 'lunas')->sum('cost'),
            'unpaidTotal' => EbmdMaintenance::where('payment_status', 'belum_dibayar')->sum('cost'),
            'taxDueAssets' => EbmdAsset::where('category', 'kendaraan')
                ->whereNotNull('tax_due_date')
                ->whereBetween('tax_due_date', [$today, $today->copy()->addDays(30)])
                ->orderBy('tax_due_date')
                ->get(),
            'assets' => EbmdAsset::orderBy('name')->get(),
            'maintenances' => EbmdMaintenance::with('asset')->latest('reported_at')->latest()->get(),
        ]);
    }

    public function storePemeliharaanAsset(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'asset_code' => ['nullable', 'string', 'max:80', 'unique:ebmd_assets,asset_code'],
            'category' => ['required', Rule::in(['kendaraan', 'elektronik', 'lainnya'])],
            'location' => ['nullable', 'string', 'max:150'],
            'tax_due_date' => ['nullable', 'date', 'required_if:category,kendaraan'],
        ]);

        if ($validated['category'] !== 'kendaraan') {
            $validated['tax_due_date'] = null;
        }

        EbmdAsset::create($validated);

        return back()->with('success', 'Data aset berhasil ditambahkan.');
    }

    public function updatePemeliharaanAsset(Request $request, EbmdAsset $asset)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'asset_code' => ['nullable', 'string', 'max:80', Rule::unique('ebmd_assets', 'asset_code')->ignore($asset->id)],
            'category' => ['required', Rule::in(['kendaraan', 'elektronik', 'lainnya'])],
            'location' => ['nullable', 'string', 'max:150'],
            'tax_due_date' => ['nullable', 'date', 'required_if:category,kendaraan'],
        ]);

        if ($validated['category'] !== 'kendaraan') {
            $validated['tax_due_date'] = null;
        }

        $asset->update($validated);

        return back()->with('success', 'Data aset berhasil diperbarui.');
    }

    public function storePemeliharaanAdminRecord(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => ['nullable', 'integer', 'exists:ebmd_assets,id'],
            'item_name' => ['nullable', 'string', 'max:150', 'required_without:asset_id'],
            'description' => ['required', 'string', 'max:3000'],
            'reported_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['menunggu', 'diproses', 'selesai', 'ditolak'])],
            'cost' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'payment_status' => ['required', Rule::in(['belum_dibayar', 'lunas'])],
        ], [
            'item_name.required_without' => 'Pilih aset atau isi nama barang.',
        ]);

        EbmdMaintenance::create([
            ...$validated,
            'payment_status' => $validated['payment_status'],
            'paid_at' => $validated['payment_status'] === 'lunas' ? today() : null,
        ]);

        return back()->with('success', 'Riwayat pemeliharaan berhasil dicatat.');
    }

    public function updatePemeliharaanRecord(Request $request, EbmdMaintenance $maintenance)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['menunggu', 'diproses', 'selesai', 'ditolak'])],
            'cost' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'payment_status' => ['required', Rule::in(['belum_dibayar', 'lunas'])],
            'reported_at' => ['required', 'date'],
            'description' => ['required', 'string', 'max:3000'],
        ]);

        $validated['paid_at'] = $validated['payment_status'] === 'lunas' ? ($maintenance->paid_at ?? today()) : null;
        $maintenance->update($validated);

        return back()->with('success', 'Data pemeliharaan berhasil diperbarui.');
    }

    public function adminDashboard()
    {
        return view('umpeg.peminjaman-ebmd.management.dashboard', $this->peminjamanDashboardData());
    }

    public function superAdminDashboard()
    {
        return view('umpeg.peminjaman-ebmd.management.dashboard', $this->peminjamanDashboardData());
    }

    private function peminjamanDashboardData(): array
    {
        return [
            'assetCount' => EbmdAsset::count(),
            'activeAssetCount' => EbmdAsset::where('is_active', true)->count(),
            'employeeCount' => EbmdEmployee::count(),
            'roomCount' => EbmdRoom::count(),
            'activeLoanCount' => EbmdLoan::where('status', 'dipinjam')->count(),
            'loanCount' => EbmdLoan::count(),
            'documentCount' => EbmdDocument::count(),
        ];
    }
}
