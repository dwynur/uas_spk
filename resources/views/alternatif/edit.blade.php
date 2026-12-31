@extends('layouts.app')
@section('title', 'Edit Alternatif')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 720px;">
    <div class="card-body">
        <form action="{{ route('alternatif.update', $alternatif) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Alternatif</label>
                    <input type="text" name="kode" value="{{ old('kode', $alternatif->kode) }}" class="form-control" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Nama Alternatif</label>
                    <input type="text" name="nama" value="{{ old('nama', $alternatif->nama) }}" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $alternatif->deskripsi) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Informasi Tambahan</label>
                    <input type="text" name="info_tambahan" value="{{ old('info_tambahan', $alternatif->info_tambahan) }}" class="form-control">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('alternatif.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection