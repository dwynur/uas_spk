@extends('layouts.app')
@section('title', 'Edit Kriteria')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 720px;">
    <div class="card-body">
        <form action="{{ route('kriterias.update', $kriteria) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Kriteria</label>
                    <input type="text" name="kode" value="{{ old('kode', $kriteria->kode) }}" class="form-control" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Nama Kriteria</label>
                    <input type="text" name="nama" value="{{ old('nama', $kriteria->nama) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bobot (Desimal / Persentase)</label>
                    <input type="number" step="any" name="bobot" value="{{ old('bobot', $kriteria->bobot) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis Atribut</label>
                    <select name="jenis" class="form-select" required>
                        <option value="benefit" @selected(old('jenis', $kriteria->jenis) === 'benefit')>Benefit</option>
                        <option value="cost" @selected(old('jenis', $kriteria->jenis) === 'cost')>Cost</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="form-control">{{ old('keterangan', $kriteria->keterangan) }}</textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('kriterias.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection