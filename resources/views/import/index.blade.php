@extends('layouts.app')
@section('title', 'Import Data Excel')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-semibold">Upload File Alternatif & Penilaian (.xlsx / .xls / .csv)</span>
        <a href="{{ route('import.template') }}" class="btn btn-sm btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Download Template
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('import.preview') }}" method="POST" enctype="multipart/form-data" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-6">
                <label class="form-label">Pilih File Excel/CSV</label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jika Kode Duplikat</label>
                <select name="duplicate_mode" class="form-select">
                    <option value="update">Update data lama</option>
                    <option value="skip">Lewati (tolak duplikat)</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-eye me-1"></i> Preview & Mapping
                </button>
            </div>
        </form>
    </div>
</div>

@if ($preview)
    @php
        $headers = $preview['headers'];
        $autoMap = function (string $kode) use ($headers) {
            foreach ($headers as $idx => $label) {
                if (mb_strtolower(trim($label)) === mb_strtolower(trim($kode))) {
                    return $idx;
                }
            }
            return '';
        };
    @endphp

    <form action="{{ route('import.store') }}" method="POST">
        @csrf
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold">Mapping Kolom</div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Kolom Kode Alternatif *</label>
                        <select name="col_kode" class="form-select" required>
                            @foreach ($headers as $idx => $h)
                                <option value="{{ $idx }}" @selected($idx === 0)>{{ $h }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kolom Nama Alternatif *</label>
                        <select name="col_nama" class="form-select" required>
                            @foreach ($headers as $idx => $h)
                                <option value="{{ $idx }}" @selected($idx === 1)>{{ $h }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kolom Deskripsi</label>
                        <select name="col_deskripsi" class="form-select">
                            <option value="">-- Abaikan --</option>
                            @foreach ($headers as $idx => $h)
                                <option value="{{ $idx }}" @selected($idx === 2)>{{ $h }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Mode Duplikasi</label>
                        <select name="duplicate_mode" class="form-select">
                            <option value="update" @selected($preview['duplicate_mode'] === 'update')>Update data lama</option>
                            <option value="skip" @selected($preview['duplicate_mode'] === 'skip')>Lewati (tolak duplikat)</option>
                        </select>
                    </div>
                </div>

                @if ($kriterias->isNotEmpty())
                    <div class="small fw-semibold text-muted mb-2">Mapping Kolom Nilai ke Kriteria</div>
                    <div class="row g-2">
                        @foreach ($kriterias as $kriteria)
                            @php $matched = $autoMap($kriteria->kode); @endphp
                            <div class="col-md-4 col-lg-3">
                                <label class="form-label small mb-1">{{ $kriteria->kode }} — {{ $kriteria->nama }}</label>
                                <select name="kriteria_map[{{ $kriteria->id }}]" class="form-select form-select-sm">
                                    <option value="">-- Tidak di-import --</option>
                                    @foreach ($headers as $idx => $h)
                                        <option value="{{ $idx }}" @selected((string) $matched === (string) $idx)>{{ $h }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Preview Data ({{ count($preview['rows']) }} baris)</div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Baris</th>
                            <th>Status</th>
                            @foreach ($headers as $h)
                                <th>{{ $h }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                                @foreach ($preview['rows'] as $item)                            <tr>
                                <td>{{ $item['row_number'] }}</td>
                                <td>
                                    @if (! $item['is_valid'])
                                        <span class="badge bg-danger">Kode/Nama kosong</span>
                                    @elseif ($item['is_duplicate'])
                                        <span class="badge bg-warning text-dark">Duplikat</span>
                                    @else
                                        <span class="badge bg-success">Siap</span>
                                    @endif
                                </td>
                                @foreach ($headers as $idx => $h)
                                    <td>{{ $item['values'][$idx] ?? '' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check2-circle me-1"></i> Proses Import Sekarang
                </button>
            </div>
        </div>
    </form>
@endif
@endsection