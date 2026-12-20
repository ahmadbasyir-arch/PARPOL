
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengelolaan E-BMD | Bakesbangpol</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --navy: #102B46;
            --blue: #1E3A5F;
            --gold: #D6A84B;
            --bg: #F4F5F7;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--bg);
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: white;
            padding: 16px 7%;
            border-bottom: 1px solid #E8EBEF;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 9px;
            background: var(--navy);
            color: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .brand h6 {
            color: var(--navy);
            font-weight: 700;
            margin: 0;
        }

        .brand small {
            color: #7B8794;
            font-size: 10px;
        }

        .main-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 950px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 8px 35px rgba(16,43,70,.08);
        }

        .login-info {
            background: var(--navy);
            padding: 55px 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-info .icon {
            width: 58px;
            height: 58px;
            background: rgba(214,168,75,.15);
            color: var(--gold);
            border: 1px solid rgba(214,168,75,.4);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 28px;
        }

        .login-info h2 {
            font-size: 27px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 15px;
        }

        .login-info h2 span {
            color: var(--gold);
        }

        .login-info p {
            color: #D0D9E3;
            font-size: 13px;
            line-height: 1.8;
        }

        .gold-line {
            width: 45px;
            height: 3px;
            background: var(--gold);
            margin-bottom: 20px;
        }

        .login-form {
            padding: 50px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h4 {
            color: var(--navy);
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .login-form .subtitle {
            color: #84909D;
            font-size: 12px;
            margin-bottom: 30px;
        }

        .form-label {
            color: #344456;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .input-group {
            border: 1px solid #DDE2E8;
            border-radius: 7px;
            overflow: hidden;
        }

        .input-group-text {
            background: #F7F8FA;
            border: none;
            color: #7B8794;
            padding-left: 13px;
        }

        .form-control {
            border: none;
            font-size: 13px;
            padding: 12px;
            box-shadow: none !important;
        }

        .input-group:focus-within {
            border-color: var(--gold);
        }

        .btn-login {
            width: 100%;
            background: var(--navy);
            color: white;
            border: none;
            padding: 13px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            margin-top: 12px;
            transition: .2s;
        }

        .btn-login:hover {
            background: var(--blue);
            color: white;
        }

        .security-note {
            background: #F7F8FA;
            border-radius: 7px;
            padding: 12px;
            margin-top: 22px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        .security-note i {
            color: var(--gold);
        }

        .security-note p {
            color: #7B8794;
            font-size: 10px;
            line-height: 1.6;
            margin: 0;
        }

        .back-link {
            color: #7B8794;
            text-decoration: none;
            font-size: 12px;
            margin-top: 25px;
            display: inline-block;
        }

        .back-link:hover {
            color: var(--navy);
        }

        footer {
            background: white;
            border-top: 1px solid #E8EBEF;
            text-align: center;
            padding: 17px;
            color: #84909D;
            font-size: 11px;
        }

        @media (max-width: 700px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .login-info {
                padding: 30px;
            }

            .login-info .icon {
                margin-bottom: 15px;
            }

            .login-info h2 {
                font-size: 22px;
            }

            .login-form {
                padding: 35px 28px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-building"></i>
            </div>
            <div>
                <h6>E-BMD</h6>
                <small>BAKESBANGPOL KABUPATEN TANAH LAUT</small>
            </div>
        </div>
    </nav>

    <!-- LOGIN -->
    <main class="main-section">

        <div class="login-wrapper">

            <!-- INFORMASI -->
            <div class="login-info">
                <div class="icon">
                    <i class="bi bi-box-seam"></i>
                </div>

                <div class="gold-line"></div>

                <h2>
                    Sistem Informasi
                    <span>Pengelolaan E-BMD</span>
                </h2>

                <p>
                    Selamat datang di sistem informasi pengelolaan
                    Barang Milik Daerah Bakesbangpol Kabupaten Tanah Laut.
                    Silakan masuk menggunakan akun resmi yang telah
                    diberikan oleh administrator.
                </p>
            </div>

            <!-- FORM LOGIN -->
            <div class="login-form">

                <h4>Selamat Datang!</h4>
                <p class="subtitle">
                    Silakan masuk ke akun Anda untuk melanjutkan.
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('umpeg.peminjaman.login.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email terdaftar"
                                autocomplete="username"
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                type="button"
                                class="input-group-text"
                                onclick="togglePassword()"
                                aria-label="Tampilkan password"
                            >
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        Masuk ke Sistem
                        <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </form>

                <div class="security-note">
                    <i class="bi bi-shield-lock"></i>
                    <p>
                        Gunakan email dan password yang telah disediakan
                        oleh administrator. Jangan membagikan informasi
                        akun kepada orang lain.
                    </p>
                </div>

                <a href="{{ route('umpeg.peminjaman') }}" class="back-link">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke halaman utama
                </a>

            </div>
        </div>

    </main>

    <footer>
        &copy; {{ date('Y') }} Bakesbangpol Kabupaten Tanah Laut.
        Sistem Informasi Pengelolaan Barang Milik Daerah.
    </footer>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (password.type === 'password') {
                password.type = 'text';
                eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                password.type = 'password';
                eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>

</body>
</html>
