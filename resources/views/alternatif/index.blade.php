@extends('layouts.app')
@section('title', 'Data Alternatif')

@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" action="{{ route('alternatif.index') }}" class="d-flex gap-2">
        @if (($mode ?? 'ringkas') === 'all')
            <input type="hidden" name="mode" value="all">
        @endif
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode/nama..." class="form-control">
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
    </form>

    <div class="d-flex flex-wrap gap-2">
        @if ($search === '' && $totalData > 10)
            @if ($isRingkas)
                <a href="{{ route('alternatif.index', ['mode' => 'all']) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-list-ul me-1"></i> Tampilkan Semua ({{ $totalData }})
                </a>
            @else
                <a href="{{ route('alternatif.index', ['mode' => 'ringkas']) }}" class="btn btn-outline-primary">
                    <i class="bi bi-layout-text-window-reverse me-1"></i> Mode Ringkas (5 Atas & 5 Bawah)
                </a>
            @endif
        @endif

        @if ($totalData > 0)
            <form action="{{ route('alternatif.destroyAll') }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus SEMUA data alternatif?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash3 me-1"></i> Hapus Semua
                </button>
            </form>
        @endif

        <a href="{{ route('alternatif.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Alternatif
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Alternatif</th>
                    <th>Nilai</th>
                    <th>Info Tambahan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if ($isRingkas)
                    @foreach ($firstFive as $alt)
                        <tr>
                            <td class="fw-semibold">{{ $alt->kode }}</td>
                            <td>{{ $alt->nama }}</td>
                            <td class="text-muted small">{{ $alt->deskripsi ?? '-' }}</td>
                            <td class="text-muted small">{{ $alt->info_tambahan ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('alternatif.edit', $alt) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('alternatif.destroy', $alt) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus alternatif ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                    <tr>
                        <td colspan="5" class="text-center text-muted py-2">...</td>
                    </tr>

                    @foreach ($lastFive as $alt)
                        <tr>
                            <td class="fw-semibold">{{ $alt->kode }}</td>
                            <td>{{ $alt->nama }}</td>
                            <td class="text-muted small">{{ $alt->deskripsi ?? '-' }}</td>
                            <td class="text-muted small">{{ $alt->info_tambahan ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('alternatif.edit', $alt) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('alternatif.destroy', $alt) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus alternatif ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @else
                    @forelse ($alternatifs as $alt)
                        <tr>
                            <td class="fw-semibold">{{ $alt->kode }}</td>
                            <td>{{ $alt->nama }}</td>
                            <td class="text-muted small">{{ $alt->deskripsi ?? '-' }}</td>
                            <td class="text-muted small">{{ $alt->info_tambahan ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('alternatif.edit', $alt) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('alternatif.destroy', $alt) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus alternatif ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data alternatif.</td></tr>
                    @endforelse
                @endif
            </tbody>
        </table>
    </div>
    @if ($paginated)
        <div class="card-footer bg-white">{{ $paginated->links() }}</div>
    @endif
</div>
@endsection