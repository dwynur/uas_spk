<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — SPK TOPSIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { width: 250px; min-height: 100vh; background: #0f2942; color: #fff; }
        .sidebar .nav-link { color: rgba(255,255,255,.78); border-radius: .5rem; margin-bottom: .25rem; padding: .6rem .85rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1d63b8; color: #fff; }
        .main-content { flex: 1; min-width: 0; }
        @media (max-width: 991.98px) { .sidebar { width: 100%; min-height: auto; } }
    </style>
</head>
<body>
<div class="d-flex flex-column flex-lg-row">
    <aside class="sidebar p-3 d-flex flex-column">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none pb-3 mb-3 border-bottom border-secondary">
            <i class="bi bi-diagram-3-fill fs-4 text-info"></i>
            <div>
                <div class="fw-bold lh-1">SPK TOPSIS</div>
                <small class="text-light opacity-75">Sistem Pendukung Keputusan</small>
            </div>
        </a>
        <nav class="nav flex-column flex-grow-1">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="{{ route('kriterias.index') }}" class="nav-link {{ request()->routeIs('kriterias.*') ? 'active' : '' }}"><i class="bi bi-sliders me-2"></i> Data Kriteria</a>
            <a href="{{ route('alternatif.index') }}" class="nav-link {{ request()->routeIs('alternatif.*') ? 'active' : '' }}"><i class="bi bi-collection me-2"></i> Data Alternatif</a>
            <a href="{{ route('penilaian.index') }}" class="nav-link {{ request()->routeIs('penilaian.*') ? 'active' : '' }}"><i class="bi bi-grid-3x3-gap me-2"></i> Matriks Penilaian</a>
            <a href="{{ route('import.index') }}" class="nav-link {{ request()->routeIs('import.*') ? 'active' : '' }}"><i class="bi bi-upload me-2"></i> Import Excel</a>
            <a href="{{ route('perhitungan.index') }}" class="nav-link {{ request()->routeIs('perhitungan.*') ? 'active' : '' }}"><i class="bi bi-calculator me-2"></i> Perhitungan TOPSIS</a>
            <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan & Export</a>
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"><i class="bi bi-people me-2"></i> Akun Pengguna</a>
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="pt-3 border-top border-secondary">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i> Logout</button>
        </form>
    </aside>
    <div class="main-content d-flex flex-column">
        <header class="navbar bg-white border-bottom px-4 py-3 sticky-top">
            <span class="fw-semibold text-secondary">@yield('title', 'Dashboard')</span>
            <div class="d-flex align-items-center gap-2 text-muted small">
                <i class="bi bi-person-circle fs-5 text-primary"></i>
                <span>{{ auth()->user()->name ?? 'Administrator' }}</span>
            </div>
        </header>
        <main class="p-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0 small">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>