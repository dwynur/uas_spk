@extends('layouts.app')
@section('title', 'Data Kriteria')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <span class="badge bg-primary-subtle text-primary border">Total Bobot Mentah: {{ $totalBobot }}</span>
    </div>
    <a href="{{ route('kriterias.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kriteria
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Kriteria</th>
                    <th>Bobot</th>
                    <th>Bobot Normalisasi (Wj)</th>
                    <th>Jenis</th>
                    <th>Keterangan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kriterias as $kriteria)
                    <tr>
                        <td class="fw-semibold">{{ $kriteria->kode }}</td>
                        <td>{{ $kriteria->nama }}</td>
                        <td>{{ $kriteria->bobot }}</td>
                        <td>{{ $totalBobot > 0 ? number_format($kriteria->bobot / $totalBobot, 4) : '0.0000' }}</td>
                        <td>
                            <span class="badge {{ $kriteria->jenis === 'benefit' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst($kriteria->jenis) }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $kriteria->keterangan ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('kriterias.edit', $kriteria) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('kriterias.destroy', $kriteria) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kriteria ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data kriteria.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection