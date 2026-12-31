<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilPerhitungan extends Model
{
    use HasFactory;

    protected $table = 'hasil_perhitungans';

    protected $fillable = [
        'perhitungan_id',
        'alternatif_id',
        'kode_alternatif',
        'nama_alternatif',
        'd_positif',
        'd_negatif',
        'nilai_preferensi',
        'ranking',
        'status_rekomendasi',
    ];

    protected function casts(): array
    {
        return [
            'd_positif' => 'float',
            'd_negatif' => 'float',
            'nilai_preferensi' => 'float',
            'ranking' => 'integer',
        ];
    }

    public function perhitungan(): BelongsTo
    {
        return $this->belongsTo(Perhitungan::class, 'perhitungan_id');
    }

    public function alternatif(): BelongsTo
    {
        return $this->belongsTo(Alternatif::class, 'alternatif_id');
    }
}