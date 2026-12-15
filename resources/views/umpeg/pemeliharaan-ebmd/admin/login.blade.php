<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin Pemeliharaan EBMD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --navy:#102B46; --gold:#D6A84B; --muted:#758396; }
        body { min-height:100vh; display:grid; place-items:center; background:#f3f5f8; font-family:Arial,sans-serif; padding:24px; }
        .login-card { width:min(100%,440px); background:#fff; border:1px solid #e6ebf0; border-radius:18px; box-shadow:0 18px 50px rgba(16,43,70,.1); overflow:hidden; }
        .login-head { background:var(--navy); color:#fff; padding:28px; border-bottom:4px solid var(--gold); }
        .login-icon { width:48px; height:48px; display:grid; place-items:center; border-radius:13px; background:rgba(214,168,75,.16); color:var(--gold); font-size:22px; margin-bottom:18px; }
        .login-body { padding:28px; }
        .form-label { color:#344456; font-size:13px; font-weight:700; }
        .form-control { padding:12px; font-size:14px; }
        .btn-login { background:var(--navy); color:#fff; font-weight:700; padding:12px; }
        .btn-login:hover { background:#1e3a5f; color:#fff; }
        .muted { color:var(--muted); font-size:12px; }
        a { color:var(--navy); }
    </style>
</head>
<body>
    <main class="login-card">
        <div class="login-head">
            <div class="login-icon"><i class="bi bi-shield-lock"></i></div>
            <div class="small text-uppercase fw-bold mb-2" style="color:#f1ce7b;letter-spacing:1px">Panel Khusus Admin</div>
            <h1 class="h4 fw-bold mb-2">Pemeliharaan EBMD</h1>
            <p class="mb-0 small text-white-50">Masuk untuk mengelola aset, laporan pemeliharaan, pembayaran, dan pajak kendaraan.</p>
        </div>
        <div class="login-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('umpeg.pemeliharaan.admin.authenticate') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email admin</label>
                    <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Kata sandi</label>
                    <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1">
                    <label class="form-check-label small" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-login w-100" type="submit">Masuk ke Dashboard <i class="bi bi-arrow-right ms-1"></i></button>
            </form>
            <div class="text-center mt-4">
                <a class="small text-decoration-none" href="{{ route('umpeg.pemeliharaan') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke halaman publik</a>
            </div>
            <p class="muted text-center mt-3 mb-0">Akun admin Pemeliharaan EBMD terpisah dari akun portal lainnya.</p>
        </div>
    </main>
</body>
</html>
