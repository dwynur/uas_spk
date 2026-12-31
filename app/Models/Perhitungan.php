<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perhitungan extends Model
{
    use HasFactory;

    protected $table = 'perhitungans';

    protected $fillable = [
        'user_id',
        'judul',
        'catatan',
        'jumlah_alternatif',
        'jumlah_kriteria',
        'snapshot_json',
        'dihitung_pada',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_alternatif' => 'integer',
            'jumlah_kriteria' => 'integer',
            'snapshot_json' => 'array',
            'dihitung_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function hasils(): HasMany
    {
        return $this->hasMany(HasilPerhitungan::class, 'perhitungan_id')
            ->orderBy('ranking');
    }
}