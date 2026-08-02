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
            --bg: #F7F3EE;
        }
        body { background: var(--bg); }
        .brand-bg { background: linear-gradient(180deg, var(--brand), var(--brand-dark)); }
        .brand-text { color: var(--brand) !important; }
        .btn-brand {
            background-color: var(--brand);
            border-color: var(--brand);
            color: #fff;
        }
        .btn-brand:hover, .btn-brand:focus {
            background-color: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #fff;
        }
        .btn-outline-brand {
            color: var(--brand);
            border-color: var(--brand);
        }
        .btn-outline-brand:hover {
            background-color: var(--brand);
            color: #fff;
        }
        .bg-accent { background-color: var(--accent); }
        .text-accent { color: var(--accent); }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 240px;
            z-index: 1000;
            overflow-y: auto;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.82);
            border-radius: 0.5rem;
            padding: 0.55rem 0.85rem;
            margin: 0.1rem 0;
            font-size: 0.95rem;
        }
        .sidebar .nav-link:hover { background: rgba(255, 255, 255, 0.12); color: #fff; }
        .sidebar .nav-link.active { background: #fff; color: var(--brand-dark); font-weight: 600; }
        .sidebar .menu-title {
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.5);
            padding: 0.75rem 0.85rem 0.25rem;
        }
        .main-content { margin-left: 240px; }
        .card { border: 0; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08); }
        .stat-icon {
            width: 46px; height: 46px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 0.75rem;
        }
        .menu-card { cursor: pointer; transition: transform 0.1s, box-shadow 0.1s; user-select: none; }
        .menu-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.12); }
        .menu-card.active { outline: 3px solid var(--brand); }
        .badge-status { font-size: 0.75rem; }
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.2s; width: 260px; }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
        @media print {
            .no-print { display: none !important; }
            body, .main-content { margin: 0 !important; padding: 0 !important; background: #fff; }
            .sidebar { display: none !important; }
            .struk-box { border: 0 !important; box-shadow: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body data-ongkir-tarif="{{ config('ongkir.jarak_biaya_per_500m') }}" data-ongkir-min-item="{{ config('ongkir.gratis_min_item') }}" data-ongkir-max-jarak="{{ config('ongkir.gratis_max_jarak_m') }}">

<aside class="sidebar brand-bg no-print" id="sidebar">
    <div class="p-3 d-flex align-items-center gap-2">
        <span class="bg-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width:38px;height:38px;color:var(--brand);">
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
    <nav class="navbar bg-white border-bottom no-print px-3 sticky-top">
        <div class="container-fluid">
            <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <span class="d-none d-lg-inline text-secondary small">@yield('page', '')</span>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end">
                    <div class="fw-semibold small">{{ auth()->user()->nama_karyawan }}</div>
                    <small class="text-secondary">{{ auth()->user()->daftar_jabatan ?: 'Karyawan' }}</small>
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
