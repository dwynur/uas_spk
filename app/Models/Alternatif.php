<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alternatif extends Model
{
    use HasFactory;

    protected $table = 'alternatifs';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'info_tambahan',
    ];

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'alternatif_id');
    }

    public function hasilPerhitungans(): HasMany
    {
        return $this->hasMany(HasilPerhitungan::class, 'alternatif_id');
    }
}