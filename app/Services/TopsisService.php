<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;

class TopsisService
{
    public function hitung(): array
    {
        $kriterias = Kriteria::orderByRaw("CAST(SUBSTRING(kode, 2) AS UNSIGNED) ASC, kode ASC")->get();
        $alternatifs = Alternatif::orderByRaw("CAST(SUBSTRING(kode, 2) AS UNSIGNED) ASC, kode ASC")->get();

        if ($kriterias->isEmpty() || $alternatifs->isEmpty()) {
            return [
                'error' => 'Data kriteria atau alternatif masih kosong.',
                'hasil' => collect(),
            ];
        }

        $totalBobot = (float) $kriterias->sum('bobot');
        if ($totalBobot <= 0) {
            return [
                'error' => 'Total bobot kriteria harus lebih dari 0.',
                'hasil' => collect(),
            ];
        }

        $penilaians = Penilaian::all()->groupBy(fn ($p) => $p->alternatif_id . '_' . $p->kriteria_id);

        // 1. Matriks Keputusan X
        $matriksX = [];
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $krit) {
                $item = $penilaians->get($alt->id . '_' . $krit->id)?->first();
                $matriksX[$alt->id][$krit->id] = $item ? (float) $item->nilai : 0.0;
            }
        }

        // 2. Pembagi & Matriks Ternormalisasi R + Terbobot Y
        $pembagi = [];
        foreach ($kriterias as $krit) {
            $sumSq = 0.0;
            foreach ($alternatifs as $alt) {
                $val = $matriksX[$alt->id][$krit->id];
                $sumSq += $val * $val;
            }
            $pembagi[$krit->id] = sqrt($sumSq) > 0 ? sqrt($sumSq) : 1.0;
        }

        $matriksR = [];
        $matriksY = [];
        $bobotNorm = [];

        foreach ($kriterias as $krit) {
            $bobotNorm[$krit->id] = (float) $krit->bobot / $totalBobot;
        }

        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $krit) {
                $r = $matriksX[$alt->id][$krit->id] / $pembagi[$krit->id];
                $matriksR[$alt->id][$krit->id] = $r;
                $matriksY[$alt->id][$krit->id] = $r * $bobotNorm[$krit->id];
            }
        }

        // 3. Solusi Ideal Positif (A+) & Negatif (A-)
        $idealPos = [];
        $idealNeg = [];
        foreach ($kriterias as $krit) {
            $colVals = array_map(fn ($alt) => $matriksY[$alt->id][$krit->id], $alternatifs->all());
            $jenis = strtolower(trim((string) $krit->jenis));

            if ($jenis === 'cost') {
                $idealPos[$krit->id] = min($colVals);
                $idealNeg[$krit->id] = max($colVals);
            } else {
                $idealPos[$krit->id] = max($colVals);
                $idealNeg[$krit->id] = min($colVals);
            }
        }

        // 4. Jarak D+ & D- serta Nilai Preferensi V
        $hasil = [];
        foreach ($alternatifs as $alt) {
            $sumPos = 0.0;
            $sumNeg = 0.0;

            foreach ($kriterias as $krit) {
                $y = $matriksY[$alt->id][$krit->id];
                $sumPos += pow($y - $idealPos[$krit->id], 2);
                $sumNeg += pow($y - $idealNeg[$krit->id], 2);
            }

            $dPos = sqrt($sumPos);
            $dNeg = sqrt($sumNeg);
            $denom = $dPos + $dNeg;
            $preferensi = $denom > 0 ? $dNeg / $denom : 0.0;

            $hasil[] = [
                'alternatif_id' => $alt->id,
                'kode' => $alt->kode,
                'nama' => $alt->nama,
                'd_pos' => $dPos,
                'd_neg' => $dNeg,
                'preferensi' => $preferensi,
            ];
        }

        usort($hasil, fn ($a, $b) => $b['preferensi'] <=> $a['preferensi']);
        foreach ($hasil as $i => &$row) {
            $row['peringkat'] = $i + 1;
        }
        unset($row);

        return [
            'error' => null,
            'kriterias' => $kriterias,
            'alternatifs' => $alternatifs,
            'bobot_norm' => $bobotNorm,
            'matriks_x' => $matriksX,
            'pembagi' => $pembagi,
            'matriks_r' => $matriksR,
            'matriks_y' => $matriksY,
            'ideal_pos' => $idealPos,
            'ideal_neg' => $idealNeg,
            'hasil' => collect($hasil),
        ];
    }
}