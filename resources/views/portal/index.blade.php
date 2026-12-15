<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Bakesbangpol Kabupaten Tanah Laut</title>
    <link rel="icon" type="image/png" href="{{ asset('images/tanahlaut.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans (Heading) & Inter (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            /* Palet Selaras Identitas Kabupaten Tanah Laut */
            --tala-navy-950: #071122;
            --tala-navy-900: #0c1b36;
            --tala-navy-800: #13294b;
            --tala-blue-600: #1d4ed8;
            --tala-blue-500: #2563eb;
            --tala-blue-50: #eff6ff;
            --tala-gold-600: #b45309;
            --tala-gold-500: #d97706;
            --tala-gold-400: #f59e0b;
            --tala-gold-300: #fcd34d;
            --tala-gold-50: #fffbeb;

            /* Netral */
            --tala-ink: #0f172a;
            --tala-ink-soft: #334155;
            --tala-muted: #475569;
            --tala-border: #e2e8f0;
            --tala-surface: #f8fafc;
            --tala-white: #ffffff;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--tala-surface);
            color: var(--tala-ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            margin: 0;
            -webkit-font-smoothing: antialiased;
            -webkit-text-size-adjust: 100%;
        }

        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* Aksesibilitas & Fokus Keyboard (R-32, R-39) */
        a[href], button, [role="button"] {
            cursor: pointer;
        }

        a:focus-visible,
        button:focus-visible,
        .dropdown-item:focus-visible {
            outline: 2px solid var(--tala-gold-400);
            outline-offset: 2px;
        }

        /* Sticky Glassmorphism Navbar (Dose Cap R-10: hanya 1 elemen) */
        .portal-navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: rgba(7, 17, 34, 0.86);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 8px 0;
            width: 100%;
        }

        .navbar-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
            min-width: 0;
        }

        .navbar-brand-link {
            display: flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            min-height: 44px;
            padding: 2px 4px;
            border-radius: 8px;
            flex: 1 1 0%;
            min-width: 0;
            overflow: hidden;
        }

        @media (min-width: 576px) {
            .navbar-brand-link {
                gap: 12px;
                flex: 0 1 auto;
            }
        }

        .navbar-brand-logo {
            width: 28px;
            height: auto;
            object-fit: contain;
            flex-shrink: 0;
        }

        @media (min-width: 576px) {
            .navbar-brand-logo {
                width: 34px;
            }
        }

        .navbar-brand-text {
            min-width: 0;
            overflow: hidden;
        }

        .navbar-brand-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: clamp(0.82rem, 3.6vw, 1.05rem);
            color: var(--tala-white);
            line-height: 1.2;
            letter-spacing: -0.01em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .navbar-brand-sub {
            font-size: 0.74rem;
            color: #cbd5e1;
            line-height: 1.2;
            white-space: nowrap;
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .nav-anchor-link {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 0 14px;
            font-size: 0.875rem;
            font-weight: 500;
            color: #e2e8f0;
            text-decoration: none;
            border-radius: 8px;
            white-space: nowrap;
            transition: color 0.18s ease, background-color 0.18s ease;
        }

        .nav-anchor-link:hover {
            color: var(--tala-white);
            background-color: rgba(255, 255, 255, 0.08);
        }

        .btn-login-petugas {
            min-height: 44px;
            padding: 8px 12px;
            border-radius: 10px;
            background-color: var(--tala-blue-500);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: var(--tala-white);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.35);
            transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        @media (min-width: 576px) {
            .btn-login-petugas {
                padding: 8px 18px;
                font-size: 0.875rem;
                gap: 8px;
            }
        }

        .btn-login-petugas:hover,
        .btn-login-petugas:focus-visible,
        .btn-login-petugas.show {
            background-color: var(--tala-blue-600);
            color: var(--tala-white);
            border-color: var(--tala-gold-400);
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.45);
        }

        .btn-account-petugas {
            min-height: 44px;
            padding: 8px 12px;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(252, 211, 77, 0.45);
            color: var(--tala-white);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        @media (min-width: 576px) {
            .btn-account-petugas {
                padding: 8px 16px;
                font-size: 0.875rem;
                gap: 8px;
            }
        }

        .btn-account-petugas:hover,
        .btn-account-petugas:focus-visible,
        .btn-account-petugas.show {
            background-color: rgba(255, 255, 255, 0.18);
            border-color: var(--tala-gold-300);
            color: var(--tala-white);
        }

        .portal-dropdown-menu {
            min-width: 265px;
            max-width: calc(100vw - 24px);
            border: 1px solid var(--tala-border);
            border-radius: 14px;
            padding: 8px;
            box-shadow: 0 18px 38px -10px rgba(7, 17, 34, 0.25);
        }

        .portal-dropdown-item {
            border-radius: 10px;
            padding: 10px 12px;
            min-height: 44px;
        }

        .portal-dropdown-item:hover {
            background-color: var(--tala-surface);
        }

        /* Hero Section dengan Navy Modern + Latar Logo Bakesbangpol + Grid Halus */
        .portal-hero {
            position: relative;
            background: linear-gradient(180deg, var(--tala-navy-950) 0%, var(--tala-navy-900) 68%, var(--tala-navy-800) 100%);
            color: var(--tala-white);
            padding: 52px 0 88px;
            overflow: hidden;
            border-bottom: 3px solid var(--tala-gold-500);
        }

        @media (min-width: 768px) {
            .portal-hero {
                padding: 64px 0 104px;
            }
        }

        /* Latar Logo Bakesbangpol Kab. Tanah Laut (tampil proporsional di Mobile & PC) */
        .hero-kesbangpol-backdrop {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: clamp(320px, 82vw, 480px);
            aspect-ratio: 3 / 4;
            background-image: url('{{ asset('images/bakesbangpol-bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.22;
            -webkit-mask-image: radial-gradient(ellipse 68% 72% at 50% 50%, #000 32%, transparent 78%);
            mask-image: radial-gradient(ellipse 68% 72% at 50% 50%, #000 32%, transparent 78%);
            pointer-events: none;
            z-index: 0;
        }

        /* Grid halus termasking untuk struktur tata ruang di belakang crest (R-07) */
        .hero-grid-pattern {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(to right, rgba(148, 163, 184, 0.06) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.06) 1px, transparent 1px);
            background-size: 48px 48px;
            -webkit-mask-image: radial-gradient(ellipse 75% 78% at 50% 42%, #000 15%, transparent 80%);
            mask-image: radial-gradient(ellipse 75% 78% at 50% 42%, #000 15%, transparent 80%);
            pointer-events: none;
            z-index: 1;
        }

        .hero-inner {
            position: relative;
            z-index: 2;
        }

        /* Wadah Lambang dengan 1 Soft Radial Glow Terfokus (R-13) */
        .crest-stage {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px;
            margin-bottom: 18px;
        }

        .crest-stage::before {
            content: '';
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: radial-gradient(
                circle,
                rgba(37, 99, 235, 0.34) 0%,
                rgba(245, 158, 11, 0.16) 48%,
                transparent 72%
            );
            pointer-events: none;
            z-index: 0;
        }

        .crest-img {
            position: relative;
            z-index: 1;
            width: clamp(72px, 13vw, 90px);
            height: auto;
            filter: drop-shadow(0 10px 22px rgba(0, 0, 0, 0.55));
        }

        .hero-overline {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--tala-gold-300);
            margin-bottom: 12px;
            text-shadow: 0 1px 6px rgba(7, 17, 34, 0.75);
        }

        .hero-overline::before,
        .hero-overline::after {
            content: '';
            width: 24px;
            height: 1.5px;
            background-color: rgba(252, 211, 77, 0.55);
        }

        .hero-title {
            font-weight: 800;
            font-size: clamp(1.75rem, 4.5vw, 2.85rem);
            line-height: 1.15;
            letter-spacing: -0.025em;
            color: var(--tala-white);
            margin-bottom: 14px;
            text-shadow: 0 2px 14px rgba(7, 17, 34, 0.7);
        }

        .hero-subtitle {
            max-width: 650px;
            margin: 0 auto;
            font-size: clamp(0.94rem, 2.2vw, 1.05rem);
            line-height: 1.65;
            color: #e2e8f0;
            text-shadow: 0 1px 8px rgba(7, 17, 34, 0.75);
        }

        /* Main Workspace Section */
        .portal-main {
            flex: 1;
            padding-bottom: 56px;
        }

        .workspace-section {
            position: relative;
            z-index: 5;
            margin-top: -48px;
        }

        .workspace-shell {
            background-color: var(--tala-white);
            border: 1px solid var(--tala-border);
            border-radius: 20px;
            padding: 24px 18px;
            box-shadow:
                0 4px 6px -1px rgba(15, 23, 42, 0.04),
                0 20px 44px -12px rgba(7, 17, 34, 0.14);
        }

        @media (min-width: 768px) {
            .workspace-shell {
                padding: 36px;
                border-radius: 22px;
            }
        }

        .workspace-header {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding-bottom: 22px;
            margin-bottom: 26px;
            border-bottom: 1px solid var(--tala-border);
        }

        @media (min-width: 768px) {
            .workspace-header {
                flex-direction: row;
                align-items: flex-end;
                justify-content: space-between;
            }
        }

        .workspace-title {
            font-size: clamp(1.25rem, 2.5vw, 1.5rem);
            font-weight: 700;
            color: var(--tala-ink);
            margin-bottom: 4px;
            letter-spacing: -0.015em;
        }

        .workspace-desc {
            font-size: 0.9rem;
            color: var(--tala-muted);
            margin-bottom: 0;
        }

        .year-stamp {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            align-self: flex-start;
            background-color: var(--tala-surface);
            border: 1px solid var(--tala-border);
            border-radius: 8px;
            padding: 7px 13px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--tala-ink-soft);
            white-space: nowrap;
        }

        @media (min-width: 768px) {
            .year-stamp {
                align-self: auto;
            }
        }

        /* Kartu Layanan Bidang: Judul + Tag di Kiri, Ikon Seimbang di Kanan Atas */
        .service-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            padding: 26px 24px;
            border-radius: 16px;
            border: 1px solid var(--tala-border);
            background-color: var(--tala-white);
            text-decoration: none;
            color: inherit;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.04),
                0 8px 20px -6px rgba(15, 23, 42, 0.07);
            transition:
                transform 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                border-color 0.24s ease,
                box-shadow 0.24s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .service-card--parpol:hover,
        .service-card--parpol:focus-visible {
            transform: translateY(-4px);
            border-color: var(--tala-blue-500);
            box-shadow:
                0 4px 10px rgba(37, 99, 235, 0.08),
                0 18px 34px -10px rgba(37, 99, 235, 0.2);
        }

        .service-card--wasbang:hover,
        .service-card--wasbang:focus-visible {
            transform: translateY(-4px);
            border-color: var(--tala-gold-500);
            box-shadow:
                0 4px 10px rgba(180, 83, 9, 0.08),
                0 18px 34px -10px rgba(12, 27, 54, 0.18);
        }

        /* Kartu Non-Aktif / Segera Hadir (Modul 3 Ormas) */
        .service-card--disabled {
            background-color: var(--tala-surface);
            border: 1.5px dashed #cbd5e1;
            box-shadow: none;
            cursor: not-allowed;
        }

        .service-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 14px;
        }

        .service-card-meta {
            min-width: 0;
        }

        .service-icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .service-card--parpol:hover .service-icon-box,
        .service-card--wasbang:hover .service-icon-box {
            transform: scale(1.05);
        }

        .service-icon--parpol {
            background-color: var(--tala-blue-50);
            color: var(--tala-blue-600);
            border: 1px solid #dbeafe;
        }

        .service-icon--wasbang {
            background-color: var(--tala-gold-50);
            color: var(--tala-gold-600);
            border: 1px solid #fde68a;
        }

        .service-icon--disabled {
            background-color: #e2e8f0;
            color: var(--tala-muted);
            border: 1px solid #cbd5e1;
        }

        .service-domain-tag {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--tala-muted);
            background-color: var(--tala-surface);
            border: 1px solid var(--tala-border);
            border-radius: 6px;
            padding: 3px 9px;
            margin-bottom: 10px;
        }

        .status-tag-soon {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            color: #92400e;
            background-color: #fef3c7;
            border: 1px solid #fde68a;
            border-radius: 6px;
            padding: 3px 9px;
            margin-bottom: 10px;
        }

        .service-card-title {
            font-size: 1.18rem;
            font-weight: 700;
            color: var(--tala-ink);
            margin-bottom: 0;
            letter-spacing: -0.01em;
        }

        .service-card--disabled .service-card-title {
            color: var(--tala-ink-soft);
        }

        .service-card-text {
            font-size: 0.875rem;
            line-height: 1.6;
            color: var(--tala-muted);
            margin-bottom: 20px;
        }

        .service-card-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
        }

        .service-card--parpol .service-card-action {
            color: var(--tala-blue-600);
        }

        .service-card--wasbang .service-card-action {
            color: var(--tala-navy-900);
        }

        .service-card-action i {
            transition: transform 0.2s ease;
        }

        .service-card:hover .service-card-action i {
            transform: translateX(4px);
        }

        .service-card-note {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--tala-muted);
            padding-top: 14px;
            border-top: 1px dashed var(--tala-border);
        }

        /* Metric Bar Statistik Terstruktur (Angka di Kiri, Ikon Seimbang di Kanan) */
        .metric-section {
            margin-top: 28px;
        }

        .metric-bar {
            display: grid;
            grid-template-columns: 1fr;
            background-color: var(--tala-surface);
            border: 1px solid var(--tala-border);
            border-radius: 14px;
            overflow: hidden;
        }

        @media (min-width: 768px) {
            .metric-bar {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .metric-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 22px;
        }

        .metric-item + .metric-item {
            border-top: 1px solid var(--tala-border);
        }

        @media (min-width: 768px) {
            .metric-item + .metric-item {
                border-top: 0;
                border-left: 1px solid var(--tala-border);
            }
        }

        .metric-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .metric-icon--navy {
            background-color: #e0e7ff;
            color: var(--tala-navy-900);
        }

        .metric-icon--blue {
            background-color: var(--tala-blue-50);
            color: var(--tala-blue-600);
        }

        .metric-icon--gold {
            background-color: var(--tala-gold-50);
            color: var(--tala-gold-600);
        }

        .metric-value {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            line-height: 1.15;
            color: var(--tala-ink);
            font-variant-numeric: tabular-nums;
            margin-bottom: 2px;
        }

        .metric-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--tala-ink-soft);
            line-height: 1.3;
        }

        .metric-sublabel {
            font-size: 0.75rem;
            color: var(--tala-muted);
            line-height: 1.3;
        }

        /* Footer */
        .portal-footer {
            background-color: var(--tala-navy-950);
            color: #cbd5e1;
            padding: 24px 0;
            font-size: 0.84rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .portal-footer-sub {
            color: #94a3b8;
            font-size: 0.76rem;
        }

        /* Prefer Reduced Motion (R-39) */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>

    <!-- Sticky Glassmorphism Navbar -->
    <header class="portal-navbar">
        <nav class="container-xl px-3 px-lg-4" aria-label="Navigasi Portal Utama">
            <div class="navbar-row">
                <a href="{{ route('portal.home') }}" class="navbar-brand-link">
                    <img src="{{ asset('images/tanahlaut.png') }}" alt="Lambang Kabupaten Tanah Laut" width="34" height="41" class="navbar-brand-logo">
                    <div class="navbar-brand-text">
                        <div class="navbar-brand-title">Portal Bakesbangpol</div>
                        <div class="navbar-brand-sub d-none d-sm-block">Kabupaten Tanah Laut</div>
                    </div>
                </a>

                <div class="navbar-actions">
                    <div class="d-none d-md-flex align-items-center gap-1">
                        <a href="#layanan" class="nav-anchor-link">Layanan Bidang</a>
                        <a href="#statistik" class="nav-anchor-link">Statistik</a>
                    </div>

                    @auth
                        <div class="dropdown">
                            <button class="btn-account-petugas dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-check-fill text-warning" aria-hidden="true"></i>
                                <span class="d-none d-sm-inline">{{ Str::limit(auth()->user()->name, 16) }}</span>
                                <span class="d-inline d-sm-none">Akun</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end portal-dropdown-menu mt-2">
                                <li class="px-3 py-2 border-bottom bg-light rounded-top-3">
                                    <small class="d-block" style="font-size: 0.72rem; color: #475569;">{{ auth()->user()->role_label }}</small>
                                    <strong class="text-dark small d-block text-truncate">{{ auth()->user()->name }}</strong>
                                </li>
                                <li class="mt-1">
                                    <a class="dropdown-item portal-dropdown-item small d-flex align-items-center gap-2" href="{{ auth()->user()->isKabidWasbang() || auth()->user()->isStafWasbang() ? route('wasbang.index') : route('dashboard') }}">
                                        <i class="bi bi-speedometer2 text-primary" aria-hidden="true"></i>
                                        <span>Buka Dashboard</span>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form action="{{ auth()->user()->isKabidWasbang() || auth()->user()->isStafWasbang() ? route('wasbang.logout') : route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item portal-dropdown-item small text-danger d-flex align-items-center gap-2 w-100 border-0 bg-transparent text-start">
                                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                            <span>Keluar (Logout)</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="dropdown">
                            <button class="btn-login-petugas dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-shield-lock-fill" aria-hidden="true"></i>
                                <span>Login Petugas</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end portal-dropdown-menu mt-2">
                                <li>
                                    <a class="dropdown-item portal-dropdown-item small d-flex align-items-center gap-3" href="{{ route('wasbang.login') }}">
                                        <i class="bi bi-archive-fill fs-5" style="color: var(--tala-gold-600);" aria-hidden="true"></i>
                                        <div>
                                            <div class="fw-bold text-dark">Login Petugas WASBANG</div>
                                            <small style="font-size: 0.74rem; color: #475569;">Pengarsipan Dokumentasi Lapangan</small>
                                        </div>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <a class="dropdown-item portal-dropdown-item small d-flex align-items-center gap-3" href="{{ route('login') }}">
                                        <i class="bi bi-bank2 fs-5 text-primary" aria-hidden="true"></i>
                                        <div>
                                            <div class="fw-bold text-dark">Login SIPARPOL</div>
                                            <small style="font-size: 0.74rem; color: #475569;">Poldagri &amp; Partai Politik</small>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <main class="portal-main">
        <!-- Hero Section -->
        <section class="portal-hero" aria-labelledby="hero-heading">
            <div class="hero-kesbangpol-backdrop" aria-hidden="true"></div>
            <div class="hero-grid-pattern" aria-hidden="true"></div>
            <div class="container-xl px-3 px-lg-4 hero-inner text-center">
                <div class="crest-stage">
                    <img
                        src="{{ asset('images/tanahlaut.png') }}"
                        alt="Lambang Resmi Pemerintah Kabupaten Tanah Laut"
                        width="90"
                        height="109"
                        fetchpriority="high"
                        class="crest-img"
                    >
                </div>

                <div>
                    <div class="hero-overline">Pemerintah Kabupaten Tanah Laut</div>
                </div>

                <h1 id="hero-heading" class="hero-title">
                    Badan Kesatuan Bangsa dan Politik
                </h1>

                <p class="hero-subtitle">
                    Portal resmi layanan terpadu bidang Ideologi, Wawasan Kebangsaan, Ketahanan Bangsa, serta Politik Dalam Negeri Kabupaten Tanah Laut.
                </p>
            </div>
        </section>

        <!-- Layanan Bidang & Metric Bar -->
        <section id="layanan" class="workspace-section" aria-labelledby="layanan-heading">
            <div class="container-xl px-3 px-lg-4">
                <div class="workspace-shell">
                    <div class="workspace-header">
                        <div>
                            <h2 id="layanan-heading" class="workspace-title">Layanan Bidang Terpadu</h2>
                            <p class="workspace-desc">Pilih modul layanan bidang yang ingin Anda akses atau kelola datanya.</p>
                        </div>
                        <div class="year-stamp">
                            <i class="bi bi-calendar2-check" style="color: var(--tala-blue-600);" aria-hidden="true"></i>
                            <span>Tahun Anggaran 2026</span>
                        </div>
                    </div>

                    <div class="row g-4">
                        <!-- Kartu 1: SIPARPOL -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="{{ route('parpol.home') }}" class="service-card service-card--parpol">
                                <div>
                                    <div class="service-card-head">
                                        <div class="service-card-meta">
                                            <span class="service-domain-tag">Bidang Poldagri</span>
                                            <h3 class="service-card-title">SIPARPOL</h3>
                                        </div>
                                        <div class="service-icon-box service-icon--parpol" aria-hidden="true">
                                            <i class="bi bi-bank2"></i>
                                        </div>
                                    </div>
                                    <p class="service-card-text">
                                        Pengelolaan data {{ $globalTotalParpol ?? 20 }} partai politik, kepengurusan, serta pelaporan Pendidikan Politik (Dikpol).
                                    </p>
                                </div>
                                <div class="service-card-action">
                                    <span>Buka Layanan SIPARPOL</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </div>
                            </a>
                        </div>

                        <!-- Kartu 2: WASBANG -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="{{ route('wasbang.index') }}" class="service-card service-card--wasbang">
                                <div>
                                    <div class="service-card-head">
                                        <div class="service-card-meta">
                                            <span class="service-domain-tag">Bidang Wasbang</span>
                                            <h3 class="service-card-title">WASBANG</h3>
                                        </div>
                                        <div class="service-icon-box service-icon--wasbang" aria-hidden="true">
                                            <i class="bi bi-archive-fill"></i>
                                        </div>
                                    </div>
                                    <p class="service-card-text">
                                        Pengarsipan dokumentasi dan pelaporan kegiatan lapangan Bidang Wawasan Kebangsaan dan Ketahanan Bangsa.
                                    </p>
                                </div>
                                <div class="service-card-action">
                                    <span>Buka Arsip WASBANG</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </div>
                            </a>
                        </div>

                        <!-- Kartu UMPEG -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="{{ route('umpeg.dashboard') }}" class="service-card service-card--wasbang">
                                <div>
                                    <div class="service-card-head">
                                        <div class="service-card-meta">
                                            <span class="service-domain-tag">Bidang Umum &amp; Kepegawaian</span>
                                            <h3 class="service-card-title">UMPEG</h3>
                                        </div>
                                        <div class="service-icon-box service-icon--wasbang" aria-hidden="true">
                                            <i class="bi bi-building-gear"></i>
                                        </div>
                                    </div>
                                    <p class="service-card-text">
                                        Peminjaman dan pemeliharaan E-BMD.
                                    </p>
                                </div>
                                <div class="service-card-action">
                                    <span>Buka Layanan UMPEG</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </div>
                            </a>
                        </div>

                        <!-- Kartu 3: Modul 3 (Ormas) - Non-Aktif / Segera Hadir -->
                        <!-- TODO: Ubah menjadi tautan aktif setelah modul Ormas selesai diintegrasikan -->
                        <div class="col-12 col-md-12 col-lg-4">
                            <div class="service-card service-card--disabled" aria-disabled="true">
                                <div>
                                    <div class="service-card-head">
                                        <div class="service-card-meta">
                                            <span class="status-tag-soon">Segera Hadir</span>
                                            <h3 class="service-card-title">Modul 3 (Ormas)</h3>
                                        </div>
                                        <div class="service-icon-box service-icon--disabled" aria-hidden="true">
                                            <i class="bi bi-people-fill"></i>
                                        </div>
                                    </div>
                                    <p class="service-card-text">
                                        Layanan pendataan organisasi kemasyarakatan serta ketahanan ekonomi, sosial, dan budaya daerah.
                                    </p>
                                </div>
                                <div class="service-card-note">
                                    Dalam tahap integrasi sistem
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian Statistik Bawah: Metric Bar Terstruktur -->
                    <section id="statistik" class="metric-section" aria-label="Ringkasan Statistik Layanan">
                        <div class="metric-bar">
                            <div class="metric-item">
                                <div>
                                    <div class="metric-value">{{ $totalParpol }}</div>
                                    <div class="metric-label">Parpol Terdata</div>
                                    <div class="metric-sublabel">Basis Data SIPARPOL</div>
                                </div>
                                <div class="metric-icon metric-icon--blue" aria-hidden="true">
                                    <i class="bi bi-bank2"></i>
                                </div>
                            </div>

                            <div class="metric-item">
                                <div>
                                    <div class="metric-value">{{ $totalDikpol }}</div>
                                    <div class="metric-label">Kegiatan Dikpol Banpol</div>
                                    <div class="metric-sublabel">Pendidikan Politik</div>
                                </div>
                                <div class="metric-icon metric-icon--gold" aria-hidden="true">
                                    <i class="bi bi-journal-check"></i>
                                </div>
                            </div>

                            <div class="metric-item">
                                <div>
                                    <div class="metric-value">{{ $totalWasbang }}</div>
                                    <div class="metric-label">Kegiatan Arsip Wasbang</div>
                                    <div class="metric-sublabel">Dokumentasi Lapangan</div>
                                </div>
                                <div class="metric-icon metric-icon--navy" aria-hidden="true">
                                    <i class="bi bi-folder2-open"></i>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer Portal -->
    <footer class="portal-footer text-center">
        <div class="container-xl px-3">
            <p class="mb-1 fw-medium">&copy; 2026 Badan Kesatuan Bangsa dan Politik &bull; Pemerintah Kabupaten Tanah Laut</p>
            <p class="mb-0 portal-footer-sub">Sistem Informasi &amp; Dokumentasi Pelayanan Publik Terpadu</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
