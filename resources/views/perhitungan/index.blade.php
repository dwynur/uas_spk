@extends('layouts.app')
@section('title', 'Perhitungan TOPSIS')

@php
    $modeAktif = $mode ?? 'ringkas';
    $ringkas5Atas5Bawah = function ($collection) use ($modeAktif) {
        $items = $collection instanceof \Illuminate\Support\Collection
            ? $collection->values()->all()
            : array_values((array) $collection);

        $total = count($items);
        if ($modeAktif === 'all' || $total <= 10) {
            return $items;
        }

        return array_merge(
            array_slice($items, 0, 5),
            [['__ellipsis__' => true]],
            array_slice($items, -5)
        );
    };

    $kriterias    = !empty($data['kriterias']) ? $data['kriterias'] : collect();
    $altRingkas   = !empty($data['alternatifs']) ? $ringkas5Atas5Bawah($data['alternatifs']) : [];
    $hasilUrut    = !empty($data['hasil']) ? $data['hasil']->sortBy('peringkat')->values() : collect();
    $hasilByKode  = !empty($data['hasil'])
        ? $data['hasil']->sortBy(fn ($row) => (int) preg_replace('/\D/', '', $row['kode'] ?? ''))->values()
        : collect();
    $hasilRingkas = $ringkas5Atas5Bawah($hasilByKode);
    $kolomCount   = 2 + $kriterias->count();
    $totalAlt     = !empty($data['alternatifs']) ? $data['alternatifs']->count() : 0;
@endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0">Perhitungan TOPSIS</h4>
        <small class="text-muted">Total riwayat tersimpan: <strong>{{ $riwayats->total() }}</strong></small>
    </div>

    <div class="d-flex flex-wrap gap-2">
        @if ($totalAlt > 10)
            @if ($modeAktif !== 'all')
                <a href="{{ route('perhitungan.index', ['mode' => 'all']) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-list-ul me-1"></i> Tampilkan Semua ({{ $totalAlt }})
                </a>
            @else
                <a href="{{ route('perhitungan.index', ['mode' => 'ringkas']) }}" class="btn btn-outline-primary">
                    <i class="bi bi-layout-text-window-reverse me-1"></i> Mode Ringkas (5 Atas & 5 Bawah)
                </a>
            @endif
        @endif

        <form action="{{ route('perhitungan.proses') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-calculator me-1"></i> Proses TOPSIS Sekarang
            </button>
        </form>
    </div>
</div>

@if (! empty($data['error']))
    <div class="alert alert-warning">{{ $data['error'] }}</div>
@else
    {{-- Nilai Setiap Alternatif di Setiap Kriteria (X) --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">
            Nilai Setiap Alternatif di Setiap Kriteria (Matriks X)
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th class="text-start">Alternatif</th>
                        @foreach ($kriterias as $krit)
                            <th>{{ $krit->kode }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($altRingkas as $alt)
                        @if (is_array($alt) && !empty($alt['__ellipsis__']))
                            <tr><td colspan="{{ $kolomCount }}" class="text-muted">...</td></tr>
                        @else
                            <tr>
                                <td class="fw-semibold">{{ $alt->kode }}</td>
                                <td class="text-start">{{ $alt->nama }}</td>
                                @foreach ($kriterias as $krit)
                                    <td>{{ number_format((float) ($data['matriks_x'][$alt->id][$krit->id] ?? 0), 2, ',', '.') }}</td>
                                @endforeach
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Matriks Keputusan yang Ternormalisasi (R) --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">
            Matriks Keputusan yang Ternormalisasi (R)
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th class="text-start">Alternatif</th>
                        @foreach ($kriterias as $krit)
                            <th>{{ $krit->kode }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($altRingkas as $alt)
                        @if (is_array($alt) && !empty($alt['__ellipsis__']))
                            <tr><td colspan="{{ $kolomCount }}" class="text-muted">...</td></tr>
                        @else
                            <tr>
                                <td class="fw-semibold">{{ $alt->kode }}</td>
                                <td class="text-start">{{ $alt->nama }}</td>
                                @foreach ($kriterias as $krit)
                                    <td>{{ number_format((float) ($data['matriks_r'][$alt->id][$krit->id] ?? 0), 4, ',', '.') }}</td>
                                @endforeach
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Matriks Keputusan Ternormalisasi Terbobot (Y) --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">
            Matriks Keputusan Ternormalisasi Terbobot (Y)
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th class="text-start">Alternatif</th>
                        @foreach ($kriterias as $krit)
                            <th>{{ $krit->kode }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($altRingkas as $alt)
                        @if (is_array($alt) && !empty($alt['__ellipsis__']))
                            <tr><td colspan="{{ $kolomCount }}" class="text-muted">...</td></tr>
                        @else
                            <tr>
                                <td class="fw-semibold">{{ $alt->kode }}</td>
                                <td class="text-start">{{ $alt->nama }}</td>
                                @foreach ($kriterias as $krit)
                                    <td>{{ number_format((float) ($data['matriks_y'][$alt->id][$krit->id] ?? 0), 4, ',', '.') }}</td>
                                @endforeach
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Solusi Ideal Positif (A+) & Negatif (A-) --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">
            Nilai Solusi Ideal Positif (A+) & Negatif (A-)
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th>Nilai Ideal</th>
                        @foreach ($kriterias as $krit)
                            <th>{{ $krit->kode }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-bold">A+</td>
                        @foreach ($kriterias as $krit)
                            <td>{{ number_format((float) ($data['ideal_pos'][$krit->id] ?? 0), 4, ',', '.') }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="fw-bold">A-</td>
                        @foreach ($kriterias as $krit)
                            <td>{{ number_format((float) ($data['ideal_neg'][$krit->id] ?? 0), 4, ',', '.') }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Jarak Ideal (D+, D-) & Nilai Preferensi (Vi) --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">
            Jarak Solusi Ideal (D+ & D-) dan Nilai Preferensi (Vi)
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th class="text-start">Alternatif</th>
                        <th>D+</th>
                        <th>D-</th>
                        <th>Vi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasilRingkas as $row)
                        @if (is_array($row) && !empty($row['__ellipsis__']))
                            <tr><td colspan="5" class="text-muted">...</td></tr>
                        @else
                            <tr>
                                <td class="fw-semibold">{{ $row['kode'] }}</td>
                                <td class="text-start">{{ $row['nama'] }}</td>
                                <td>{{ number_format((float) $row['d_pos'], 4, ',', '.') }}</td>
                                <td>{{ number_format((float) $row['d_neg'], 4, ',', '.') }}</td>
                                <td class="fw-semibold">{{ number_format((float) $row['preferensi'], 4, ',', '.') }}</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Perangkingan 10 Alternatif Terbaik --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">
            Perangkingan 10 Alternatif Terbaik
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th>Rank</th>
                        <th>Kode</th>
                        <th class="text-start">Alternatif</th>
                        <th>Vi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasilUrut->take(10) as $row)
                        <tr>
                            <td class="fw-bold">#{{ $row['peringkat'] }}</td>
                            <td class="fw-semibold">{{ $row['kode'] }}</td>
                            <td class="text-start">{{ $row['nama'] }}</td>
                            <td class="fw-bold">{{ number_format((float) $row['preferensi'], 4, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@if ($riwayats->isNotEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">Riwayat Perhitungan</div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayats as $riwayat)
                        <tr>
                            <td>{{ $riwayat->id }}</td>
                            <td>{{ $riwayat->dihitung_pada ?? $riwayat->created_at }}</td>
                            <td>{{ $riwayat->catatan ?? $riwayat->judul ?? 'Eksekusi TOPSIS' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $riwayats->links() }}</div>
    </div>
@endif
@endsection