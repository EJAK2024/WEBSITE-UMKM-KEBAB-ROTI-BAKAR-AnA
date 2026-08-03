<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS AnA') — {{ config('app.name') }}</title>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --brand: #C0392B;
            --brand-dark: #922B21;
            --accent: #F39C12;
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-bg-strong: rgba(255, 255, 255, 0.13);
            --glass-border: rgba(255, 255, 255, 0.16);
            --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
            --text-primary: #f5f1ea;
            --text-secondary: rgba(245, 241, 234, 0.66);
        }

        /* ===== Latar belakang glass ===== */
        html, body { height: 100%; }
        body {
            color: var(--text-primary);
            color-scheme: dark;
            background: linear-gradient(135deg, #1b1830 0%, #261f3f 40%, #3a2140 100%);
            background-attachment: fixed;
            overflow-x: hidden;
        }
        .bg-blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(70px);
            opacity: 0.45;
            z-index: -1;
            pointer-events: none;
        }
        .bg-blob-1 {
            width: 480px; height: 480px;
            top: -120px; left: -120px;
            background: radial-gradient(circle, rgba(192, 57, 43, 0.75), transparent 70%);
            animation: blobFloat 14s ease-in-out infinite;
        }
        .bg-blob-2 {
            width: 420px; height: 420px;
            top: 30%; right: -140px;
            background: radial-gradient(circle, rgba(243, 156, 18, 0.55), transparent 70%);
            animation: blobFloat 18s ease-in-out infinite reverse;
        }
        .bg-blob-3 {
            width: 380px; height: 380px;
            bottom: -120px; left: 30%;
            background: radial-gradient(circle, rgba(124, 77, 255, 0.5), transparent 70%);
            animation: blobFloat 16s ease-in-out infinite;
        }
        @keyframes blobFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(40px, 30px) scale(1.12); }
        }

        /* ===== Warna brand ===== */
        .brand-bg { background: linear-gradient(135deg, var(--brand), var(--brand-dark)); }
        .brand-text { color: var(--brand) !important; }
        .bg-accent { background-color: var(--accent) !important; }
        .text-accent { color: var(--accent) !important; }

        /* ===== Teks sekunder pada kaca ===== */
        .text-secondary { color: var(--text-secondary) !important; }
        .text-muted { color: var(--text-secondary) !important; }
        .text-white-50 { color: rgba(255, 255, 255, 0.6) !important; }

        /* ===== Sidebar kaca ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 240px;
            z-index: 1000;
            overflow-y: auto;
            background: var(--glass-bg);
            backdrop-filter: blur(22px) saturate(160%);
            -webkit-backdrop-filter: blur(22px) saturate(160%);
            border-right: 1px solid var(--glass-border);
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.78);
            border-radius: 0.6rem;
            padding: 0.55rem 0.85rem;
            margin: 0.12rem 0;
            font-size: 0.95rem;
            transition: background 0.2s, color 0.2s, transform 0.15s;
        }
        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            transform: translateX(3px);
        }
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, rgba(192, 57, 43, 0.9), rgba(146, 43, 33, 0.9));
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 16px rgba(192, 57, 43, 0.35);
        }
        .sidebar .menu-title {
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.45);
            padding: 0.75rem 0.85rem 0.25rem;
        }
        .main-content { margin-left: 240px; }

        /* ===== Navbar kaca ===== */
        .navbar-glass {
            background: var(--glass-bg);
            backdrop-filter: blur(20px) saturate(160%);
            -webkit-backdrop-filter: blur(20px) saturate(160%);
            border-bottom: 1px solid var(--glass-border) !important;
        }

        /* ===== Kartu kaca ===== */
        .card {
            background: var(--glass-bg);
            backdrop-filter: blur(18px) saturate(150%);
            -webkit-backdrop-filter: blur(18px) saturate(150%);
            border: 1px solid var(--glass-border);
            border-radius: 1rem;
            box-shadow: var(--glass-shadow);
            color: var(--text-primary);
            animation: cardIn 0.45s ease both;
        }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card-header {
            background: rgba(255, 255, 255, 0.06) !important;
            color: var(--text-primary) !important;
            border-bottom: 1px solid var(--glass-border);
            border-radius: 1rem 1rem 0 0 !important;
        }
        .card-header.bg-white { background: rgba(255, 255, 255, 0.06) !important; }
        .card-footer {
            background: rgba(255, 255, 255, 0.05) !important;
            border-top: 1px solid var(--glass-border);
            border-radius: 0 0 1rem 1rem !important;
        }
        .card-footer.bg-white { background: rgba(255, 255, 255, 0.05) !important; }
        .card .bg-light { background-color: rgba(255, 255, 255, 0.07) !important; }

        /* ===== Tabel kaca ===== */
        .table {
            --bs-table-color: var(--text-primary);
            --bs-table-bg: transparent;
            --bs-table-border-color: rgba(255, 255, 255, 0.1);
        }
        .table > :not(caption) > * > * {
            color: var(--text-primary);
            background-color: transparent;
            border-bottom-color: rgba(255, 255, 255, 0.08);
        }
        .table-hover > tbody > tr:hover > * {
            --bs-table-bg: rgba(255, 255, 255, 0.07);
            color: #fff;
        }
        .table-light {
            --bs-table-bg: rgba(255, 255, 255, 0.08);
            --bs-table-color: var(--text-primary);
            --bs-table-border-color: rgba(255, 255, 255, 0.12);
        }
        .table-light > :not(caption) > * > * {
            background-color: rgba(255, 255, 255, 0.08);
            color: var(--text-primary);
        }
        .table-success > :not(caption) > * > * {
            background-color: rgba(40, 167, 69, 0.18);
            color: #d9f5e0;
        }

        /* ===== Input kaca ===== */
        .form-control, .form-select, .input-group-text {
            background-color: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: var(--text-primary);
            border-radius: 0.6rem;
        }
        .form-control:focus, .form-select:focus {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: rgba(192, 57, 43, 0.7);
            box-shadow: 0 0 0 0.2rem rgba(192, 57, 43, 0.25);
            color: #fff;
        }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.45); }
        .form-select option { background-color: #2b2440; color: #fff; }
        .input-group-text { color: var(--text-primary); }
        .form-label { color: var(--text-secondary); font-weight: 600; }
        .form-check-input:checked {
            background-color: var(--brand);
            border-color: var(--brand);
        }
        .form-control[readonly] { background-color: rgba(255, 255, 255, 0.06); }

        /* ===== Kartu menu kasir ===== */
        .menu-card {
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s, background 0.15s;
            user-select: none;
            border: 1px solid var(--glass-border);
        }
        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.3);
            background: var(--glass-bg-strong);
        }
        .menu-card.active {
            outline: 3px solid var(--brand);
            background: rgba(192, 57, 43, 0.15);
        }

        /* ===== Statistik ===== */
        .stat-icon {
            width: 46px; height: 46px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 0.8rem;
        }

        /* ===== Badge ===== */
        .badge-status { font-size: 0.75rem; }
        .badge.bg-light { background-color: rgba(255, 255, 255, 0.9) !important; }
        .badge.bg-primary, .badge.bg-success, .badge.bg-danger, .badge.bg-info, .badge.bg-warning {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        /* ===== Alert kaca ===== */
        .alert {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            color: var(--text-primary);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .alert-success { border-left: 4px solid #2ecc71; }
        .alert-danger { border-left: 4px solid #e74c3c; }
        .alert-warning { border-left: 4px solid #f39c12; }
        .alert-info { border-left: 4px solid #3498db; }
        .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }

        /* =========================================================
           LIQUID BUTTON — semua tombol
           ========================================================= */
        .btn {
            position: relative;
            overflow: hidden;
            border-radius: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.2px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.18);
            transition: transform 0.2s ease, box-shadow 0.25s ease, color 0.3s ease,
                        background-color 0.3s ease, border-color 0.3s ease;
        }
        .btn::after {
            content: '';
            position: absolute;
            z-index: 1;
            left: 50%;
            bottom: -60%;
            width: 240%;
            aspect-ratio: 1;
            border-radius: 42% 58% 55% 45% / 48% 45% 55% 52%;
            background: currentColor;
            opacity: 0;
            pointer-events: none;
            transform: translateX(-50%);
            filter: blur(16px);
            transition: bottom 0.55s cubic-bezier(0.4, 0, 0.2, 1),
                        opacity 0.35s ease,
                        border-radius 0.9s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.3);
        }
        .btn:hover::after {
            bottom: -26%;
            opacity: 0.32;
            border-radius: 55% 45% 40% 60% / 55% 40% 60% 45%;
        }
        .btn:active { transform: translateY(0); }
        .btn:active::after { opacity: 0.45; }
        .btn > * { position: relative; z-index: 2; }
        .btn:disabled, .btn.disabled { box-shadow: none; }

        .btn-brand {
            background: linear-gradient(135deg, var(--brand), var(--brand-dark));
            border-color: rgba(255, 255, 255, 0.25);
            color: #fff;
        }
        .btn-brand:hover, .btn-brand:focus, .btn-brand:active {
            background: linear-gradient(135deg, var(--brand), var(--brand-dark));
            border-color: rgba(255, 255, 255, 0.35);
            color: #fff;
        }
        .btn-outline-brand {
            color: #ffb4aa;
            border-color: rgba(192, 57, 43, 0.65);
            background: rgba(192, 57, 43, 0.08);
        }
        .btn-outline-brand:hover, .btn-outline-brand:active {
            background: linear-gradient(135deg, var(--brand), var(--brand-dark));
            color: #fff;
            border-color: var(--brand);
        }
        .btn-outline-secondary {
            color: var(--text-primary);
            border-color: rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.05);
        }
        .btn-outline-secondary:hover {
            color: #fff;
            border-color: rgba(255, 255, 255, 0.5);
            background: rgba(255, 255, 255, 0.12);
        }
        .btn-outline-danger { color: #ff8a80; border-color: rgba(231, 76, 60, 0.6); background: rgba(231, 76, 60, 0.08); }
        .btn-outline-danger:hover { background: #e74c3c; color: #fff; border-color: #e74c3c; }
        .btn-outline-warning { color: #ffd28a; border-color: rgba(243, 156, 18, 0.6); background: rgba(243, 156, 18, 0.08); }
        .btn-outline-warning:hover { background: #f39c12; color: #2b1f0a; border-color: #f39c12; }
        .btn-success { background: linear-gradient(135deg, #27ae60, #1e8449); border-color: rgba(255, 255, 255, 0.2); }
        .btn-primary { background: linear-gradient(135deg, #2980b9, #1f618d); border-color: rgba(255, 255, 255, 0.2); }
        .btn-warning { background: linear-gradient(135deg, #f39c12, #d68910); border-color: rgba(255, 255, 255, 0.2); color: #2b1f0a; }
        .btn-danger { background: linear-gradient(135deg, #e74c3c, #c0392b); border-color: rgba(255, 255, 255, 0.2); }

        /* ===== Tombol radio kategori ===== */
        .btn-check:checked + .btn-outline-danger {
            background: linear-gradient(135deg, var(--brand), var(--brand-dark));
            color: #fff;
            border-color: var(--brand);
        }

        /* ===== Pagination ===== */
        .pagination {
            --bs-pagination-bg: rgba(255, 255, 255, 0.07);
            --bs-pagination-border-color: var(--glass-border);
            --bs-pagination-color: var(--text-primary);
            --bs-pagination-hover-bg: rgba(255, 255, 255, 0.14);
            --bs-pagination-hover-color: #fff;
            --bs-pagination-active-bg: var(--brand);
            --bs-pagination-active-border-color: var(--brand);
            --bs-pagination-disabled-bg: rgba(255, 255, 255, 0.04);
            --bs-pagination-disabled-color: var(--text-secondary);
            --bs-pagination-focus-color: #fff;
        }

        /* ===== Baris jam ramai / progress ===== */
        .progress { background: rgba(255, 255, 255, 0.12); }
        .table-responsive { border-radius: 0 0 1rem 1rem; }

        /* ===== Responsif ===== */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.25s; width: 260px; }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }

        /* ===== Cetak ===== */
        @media print {
            .no-print { display: none !important; }
            body {
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                color: #000 !important;
            }
            .main-content { margin: 0 !important; padding: 0 !important; }
            .sidebar, .navbar-glass, .bg-blob { display: none !important; }
            .card {
                background: #fff !important;
                border: 1px solid #ddd !important;
                color: #000 !important;
                box-shadow: none !important;
            }
            .card-header, .card-footer, .table-light { background: #fff !important; color: #000 !important; }
            .table { --bs-table-color: #000 !important; }
            .table > :not(caption) > * > * { color: #000 !important; background: transparent !important; }
            .text-secondary { color: #555 !important; }
            .struk-box { border: 0 !important; box-shadow: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body data-ongkir-tarif="{{ config('ongkir.jarak_biaya_per_500m') }}" data-ongkir-min-item="{{ config('ongkir.gratis_min_item') }}" data-ongkir-max-jarak="{{ config('ongkir.gratis_max_jarak_m') }}">

<div class="bg-blob bg-blob-1"></div>
<div class="bg-blob bg-blob-2"></div>
<div class="bg-blob bg-blob-3"></div>

<aside class="sidebar no-print" id="sidebar">
    <div class="p-3 d-flex align-items-center gap-2">
        <span class="brand-bg rounded-3 d-inline-flex align-items-center justify-content-center" style="width:38px;height:38px;color:#fff;">
            <i class="bi bi-shop-window fs-5"></i>
        </span>
        <div>
            <div class="text-white fw-bold">SISTEM POS KEBAB&ROTI BAKAR AnA</div>
            <small class="text-white-50">POS Kebab & Roti Bakar</small>
        </div>
    </div>
    <nav class="nav flex-column px-2 pb-4">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
        <a href="{{ route('kasir') }}" class="nav-link {{ request()->routeIs('kasir') ? 'active' : '' }}">
            <i class="bi bi-cart3 me-2"></i>Kasir
        </a>
        <a href="{{ route('pesanan.index') }}" class="nav-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">
            <i class="bi bi-receipt me-2"></i>Pesanan
        </a>
        <a href="{{ route('kitchen') }}" class="nav-link {{ request()->routeIs('kitchen') ? 'active' : '' }}">
            <i class="bi bi-egg-fried me-2"></i>Dapur
        </a>
        @if (auth()->user()->isOwner())
        <a href="{{ route('laporan') }}" class="nav-link {{ request()->routeIs('laporan') ? 'active' : '' }}">
            <i class="bi bi-graph-up me-2"></i>Laporan
        </a>

        <div class="menu-title">Manajemen Data</div>
        <a href="{{ route('menu.index') }}" class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}">
            <img src="{{ asset('images/kebab.png') }}" alt="" style="width:20px;height:20px;object-fit:cover;border-radius:4px;" class="me-2">Menu
        </a>
        <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <i class="bi bi-tags me-2"></i>Kategori
        </a>
        <a href="{{ route('supplier.index') }}" class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
            <i class="bi bi-truck me-2"></i>Supplier
        </a>
        <a href="{{ route('bahan.index') }}" class="nav-link {{ request()->routeIs('bahan.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam me-2"></i>Bahan Baku
        </a>
        <a href="{{ route('jabatan.index') }}" class="nav-link {{ request()->routeIs('jabatan.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge me-2"></i>Jabatan
        </a>
        <a href="{{ route('karyawan.index') }}" class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}">
            <i class="bi bi-people me-2"></i>Karyawan
        </a>
        @endif
        <a href="{{ route('pelanggan.index') }}" class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill me-2"></i>Pelanggan
        </a>
    </nav>
</aside>

<div class="main-content">
    <nav class="navbar navbar-glass no-print px-3 sticky-top">
        <div class="container-fluid">
            <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <span class="d-none d-lg-inline small" style="color:var(--text-secondary);">@yield('page', '')</span>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end">
                    <div class="fw-semibold small text-white">{{ auth()->user()->nama_karyawan }}</div>
                    <small style="color:var(--text-secondary);">{{ auth()->user()->daftar_jabatan ?: 'Karyawan' }}</small>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-brand btn-sm" title="Keluar">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="p-3 p-lg-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if ($errors->has('hapus'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ $errors->first('hapus') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </main>
</div>

<div class="sidebar-backdrop d-none position-fixed top-0 start-0 w-100 h-100 bg-dark opacity-50" style="z-index:999" onclick="toggleSidebar()"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        const sb = document.getElementById('sidebar');
        const bg = document.querySelector('.sidebar-backdrop');
        sb.classList.toggle('show');
        bg.classList.toggle('d-none');
    }
    document.querySelectorAll('[data-confirm]').forEach((el) => {
        el.addEventListener('submit', (e) => {
            if (!confirm(el.dataset.confirm)) e.preventDefault();
        });
    });
</script>
@stack('scripts')
</body>
</html>
