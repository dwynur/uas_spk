@extends('layouts.app')
@section('title', 'Matriks Penilaian')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0">Matriks Penilaian</h4>
        <small class="text-muted">Total alternatif: <strong>{{ $totalData }}</strong></small>
    </div>

    @if ($totalData > 10)
        <div>
            @if ($isRingkas)
                <a href="{{ route('penilaian.index', ['mode' => 'all']) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-list-ul me-1"></i> Tampilkan Semua ({{ $totalData }})
                </a>
            @else
                <a href="{{ route('penilaian.index', ['mode' => 'ringkas']) }}" class="btn btn-outline-primary">
                    <i class="bi bi-layout-text-window-reverse me-1"></i> Mode Ringkas (5 Atas & 5 Bawah)
                </a>
            @endif
        </div>
    @endif
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        @if ($totalData === 0 || $kriterias->isEmpty())
            <div class="alert alert-info mb-0">Tambahkan data kriteria dan alternatif terlebih dahulu.</div>
        @else
            <form action="{{ route('penilaian.store') }}" method="POST">
                @csrf
                <input type="hidden" name="mode" value="{{ $mode }}">

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Alternatif</th>
                                @foreach ($kriterias as $kriteria)
                                    <th class="text-center">{{ $kriteria->kode }}<br><small class="text-muted">{{ $kriteria->nama }}</small></th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @if ($isRingkas)
                                @foreach ($firstFive as $alt)
                                    <tr>
                                        <td class="fw-semibold">{{ $alt->kode }} — {{ $alt->nama }}</td>
                                        @foreach ($kriterias as $kriteria)
                                            <td>
                                                <input type="number" step="any" min="0"
                                                    name="nilai[{{ $alt->id }}][{{ $kriteria->id }}]"
                                                    value="{{ old("nilai.{$alt->id}.{$kriteria->id}", $matrix[$alt->id][$kriteria->id] ?? '') }}"
                                                    class="form-control form-control-sm text-end">
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach

                                <tr>
                                    <td colspan="{{ 1 + $kriterias->count() }}" class="text-center text-muted py-2">...</td>
                                </tr>

                                @foreach ($lastFive as $alt)
                                    <tr>
                                        <td class="fw-semibold">{{ $alt->kode }} — {{ $alt->nama }}</td>
                                        @foreach ($kriterias as $kriteria)
                                            <td>
                                                <input type="number" step="any" min="0"
                                                    name="nilai[{{ $alt->id }}][{{ $kriteria->id }}]"
                                                    value="{{ old("nilai.{$alt->id}.{$kriteria->id}", $matrix[$alt->id][$kriteria->id] ?? '') }}"
                                                    class="form-control form-control-sm text-end">
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            @else
                                @foreach ($alternatifs as $alt)
                                    <tr>
                                        <td class="fw-semibold">{{ $alt->kode }} — {{ $alt->nama }}</td>
                                        @foreach ($kriterias as $kriteria)
                                            <td>
                                                <input type="number" step="any" min="0"
                                                    name="nilai[{{ $alt->id }}][{{ $kriteria->id }}]"
                                                    value="{{ old("nilai.{$alt->id}.{$kriteria->id}", $matrix[$alt->id][$kriteria->id] ?? '') }}"
                                                    class="form-control form-control-sm text-end">
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Matriks Penilaian
                    </button>
                    @if ($isRingkas)
                        <small class="text-muted">Menampilkan 5 atas &amp; 5 bawah. Klik <strong>Tampilkan Semua</strong> jika ingin mengedit seluruh baris.</small>
                    @endif
                </div>
            </form>
        @endif
    </div>
</div>
@endsection