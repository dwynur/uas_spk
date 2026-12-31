@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Alternatif</div>
                <div class="fs-3 fw-bold text-primary">{{ $totalAlternatif }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Kriteria</div>
                <div class="fs-3 fw-bold text-primary">{{ $totalKriteria }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Data Penilaian</div>
                <div class="fs-3 fw-bold text-primary">{{ $totalPenilaian }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Proses Perhitungan</div>
                <div class="fs-3 fw-bold text-primary">{{ $totalPerhitungan }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Grafik Nilai Preferensi (Perhitungan Terakhir)</div>
            <div class="card-body">
                <canvas
                    id="topsisChart"
                    height="120"
                    data-labels='@json($chartLabels)'
                    data-scores='@json($chartScores)'
                ></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold">Alternatif Terbaik</div>
            <div class="card-body">
                @if ($alternatifTerbaik)
                    <div class="fw-bold fs-5 text-primary">{{ $alternatifTerbaik->kode_alternatif }} — {{ $alternatifTerbaik->nama_alternatif }}</div>
                    <div class="text-muted small mt-1">Nilai Preferensi (V): <strong>{{ number_format($alternatifTerbaik->nilai_preferensi, 4) }}</strong></div>
                @else
                    <div class="text-muted small">Belum ada perhitungan TOPSIS yang tersimpan.</div>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Ringkasan Aktivitas</div>
            <ul class="list-group list-group-flush small">
                @forelse ($riwayatTerbaru as $item)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $item->judul }}</span>
                        <span class="text-muted">{{ $item->dihitung_pada->format('d/m H:i') }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada riwayat perhitungan.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('topsisChart');
if (ctx) {
    const topsisLabels = JSON.parse(ctx.dataset.labels || '[]');
    const topsisScores = JSON.parse(ctx.dataset.scores || '[]');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: topsisLabels,
            datasets: [{
                label: 'Nilai Preferensi (Vi)',
                data: topsisScores,
                backgroundColor: '#1d63b8',
                borderRadius: 6
            }]
        },
        options: {
            scales: { y: { beginAtZero: true, max: 1 } }
        }
    });
}
</script>
@endpush