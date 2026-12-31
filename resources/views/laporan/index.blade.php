@extends('layouts.app')
@section('title', 'Laporan & Export')

@section('content')
@php
    $latestPerhitungan = $riwayats->first();
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0">Laporan & Export</h4>
        <small class="text-muted">Total riwayat tersimpan: <strong>{{ $riwayats->total() }}</strong>.</small>
    </div>

    @if ($latestPerhitungan)
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('laporan.exportCsv', ['perhitungan_id' => $latestPerhitungan->id]) }}" class="btn btn-success">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel (CSV)
            </a>
            <a href="{{ route('laporan.print', ['perhitungan_id' => $latestPerhitungan->id]) }}" target="_blank" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i> Cetak / Simpan PDF
            </a>
        </div>
    @endif
</div>

@if ($riwayats->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body text-muted">
            Belum ada riwayat perhitungan TOPSIS. Jalankan dulu di menu <strong>Perhitungan TOPSIS</strong>.
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white fw-semibold">
            Rekap Peringkat Terakhir
            @if ($latestPerhitungan?->dihitung_pada)
                <small class="text-muted fw-normal">({{ $latestPerhitungan->dihitung_pada }})</small>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Rank</th>
                        <th>Kode</th>
                        <th>Alternatif</th>
                        <th>D+</th>
                        <th>D-</th>
                        <th>Preferensi (V)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestPerhitungan->hasils->sortBy('ranking') as $hasil)
                        @php
                            $rank = $hasil->ranking ?? $hasil->peringkat ?? '-';
                            $kode = $hasil->kode_alternatif ?? $hasil->alternatif->kode ?? '-';
                            $nama = $hasil->nama_alternatif ?? $hasil->alternatif->nama ?? '-';
                            $dPos = $hasil->d_positif ?? $hasil->d_plus ?? $hasil->d_pos ?? 0;
                            $dNeg = $hasil->d_negatif ?? $hasil->d_minus ?? $hasil->d_neg ?? 0;
                            $pref = $hasil->nilai_preferensi ?? $hasil->preferensi ?? 0;
                        @endphp
                        <tr>
                            <td class="fw-bold">#{{ $rank }}</td>
                            <td>{{ $kode }}</td>
                            <td>{{ $nama }}</td>
                            <td>{{ number_format((float) $dPos, 4, ',', '.') }}</td>
                            <td>{{ number_format((float) $dNeg, 4, ',', '.') }}</td>
                            <td class="fw-semibold">{{ number_format((float) $pref, 4, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Detail hasil belum tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">Riwayat Perhitungan</div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tanggal Dihitung</th>
                        <th>Jumlah Hasil</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayats as $riwayat)
                        <tr>
                            <td>{{ $riwayat->id }}</td>
                            <td>{{ $riwayat->dihitung_pada ?? $riwayat->created_at }}</td>
                            <td>{{ $riwayat->hasils->count() }} alternatif</td>
                            <td class="text-end">
                                <a href="{{ route('laporan.exportCsv', ['perhitungan_id' => $riwayat->id]) }}" class="btn btn-sm btn-outline-success">CSV</a>
                                <a href="{{ route('laporan.print', ['perhitungan_id' => $riwayat->id]) }}" target="_blank" class="btn btn-sm btn-outline-danger">PDF</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $riwayats->links() }}</div>
    </div>
@endif
@endsection