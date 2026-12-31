$files = @{
  'resources\views\layouts\app.blade.php' = @'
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
                    <ul class="mb-0 small">@foreach ($errors->all() as $error)<li>{{$error }}</li>@endforeach</ul>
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
'@
  'resources\views\auth\users.blade.php' = @'
@extends('layouts.app')
@section('title', 'Akun Pengguna')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm"><div class="card-header bg-white fw-semibold">Tambah Pengguna</div><div class="card-body">
            <form action="{{ route('users.store') }}" method="POST">@csrf
                <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="name" value="{{ old('name') }}" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
                <button type="submit" class="btn btn-primary w-100">Simpan Akun</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm"><div class="card-header bg-white fw-semibold">Daftar Akun</div><div class="table-responsive">
            <table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>Nama</th><th>Email</th><th class="text-end">Aksi</th></tr></thead><tbody>
                @foreach ($users as$user)
                <tr><td>{{ $user->name }}</td><td>{{$user->email }}</td><td class="text-end">
                    @if (auth()->id() !== $user->id)
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    @else <span class="badge bg-secondary">Aktif</span> @endif
                </td></tr>
                @endforeach
            </tbody></table>
        </div><div class="card-footer bg-white">{{ $users->links() }}</div></div>
    </div>
</div>
@endsection
'@
  'resources\views\dashboard\index.blade.php' = @'
@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Total Alternatif</div><div class="fs-3 fw-bold text-primary">{{ $totalAlternatif }}</div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Total Kriteria</div><div class="fs-3 fw-bold text-primary">{{ $totalKriteria }}</div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Total Data Penilaian</div><div class="fs-3 fw-bold text-primary">{{ $totalPenilaian }}</div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small">Total Proses Perhitungan</div><div class="fs-3 fw-bold text-primary">{{ $totalPerhitungan }}</div></div></div></div>
</div>
<div class="row g-4">
    <div class="col-lg-8"><div class="card border-0 shadow-sm"><div class="card-header bg-white fw-semibold">Grafik Nilai Preferensi</div><div class="card-body"><canvas id="topsisChart" height="120"></canvas></div></div></div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4"><div class="card-header bg-white fw-semibold">Alternatif Terbaik</div><div class="card-body">
            @if ($alternatifTerbaik)
                <div class="fw-bold fs-5 text-primary">{{ $alternatifTerbaik->kode_alternatif }} — {{$alternatifTerbaik->nama_alternatif }}</div>
                <div class="text-muted small mt-1">Nilai Preferensi (V): <strong>{{ number_format($alternatifTerbaik->nilai_preferensi, 4) }}</strong></div>
            @else <div class="text-muted small">Belum ada perhitungan TOPSIS yang tersimpan.</div> @endif
        </div></div>
        <div class="card border-0 shadow-sm"><div class="card-header bg-white fw-semibold">Ringkasan Aktivitas</div><ul class="list-group list-group-flush small">
            @forelse ($riwayatTerbaru as$item)
                <li class="list-group-item d-flex justify-content-between"><span>{{ $item->judul }}</span><span class="text-muted">{{ $item->dihitung_pada->format('d/m H:i') }}</span></li>
            @empty <li class="list-group-item text-muted">Belum ada riwayat perhitungan.</li> @endforelse
        </ul></div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('topsisChart');
if (ctx) { new Chart(ctx, { type: 'bar', data: { labels: @json($chartLabels), datasets: [{ label: 'Nilai Preferensi (Vi)', data: @json($chartScores), backgroundColor: '#1d63b8', borderRadius: 6 }] }, options: { scales: { y: { beginAtZero: true, max: 1 } } } }); }
</script>
@endpush
'@
  'resources\views\kriterias\index.blade.php' = @'
@extends('layouts.app')
@section('title', 'Data Kriteria')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="badge bg-primary-subtle text-primary border">Total Bobot Mentah: {{ $totalBobot }}</span>
    <a href="{{ route('kriterias.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Kriteria</a>
</div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>Kode</th><th>Nama</th><th>Bobot</th><th>Normalisasi</th><th>Jenis</th><th>Keterangan</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse ($kriterias as$kriteria)
<tr>
    <td class="fw-semibold">{{