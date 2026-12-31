<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Perhitungan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalAlternatif = Alternatif::count();
        $totalKriteria = Kriteria::count();
        $totalPenilaian = Penilaian::count();
        $totalPerhitungan = Perhitungan::count();

        $perhitunganTerakhir = Perhitungan::with('hasils')
            ->latest('dihitung_pada')
            ->first();

        $alternatifTerbaik = $perhitunganTerakhir?->hasils->first();
        $riwayatTerbaru = Perhitungan::latest('dihitung_pada')->take(5)->get();

        $chartLabels = $perhitunganTerakhir
            ? $perhitunganTerakhir->hasils->pluck('kode_alternatif')->values()
            : collect();

        $chartScores = $perhitunganTerakhir
            ? $perhitunganTerakhir->hasils->pluck('nilai_preferensi')->values()
            : collect();

        return view('dashboard.index', compact(
            'totalAlternatif',
            'totalKriteria',
            'totalPenilaian',
            'totalPerhitungan',
            'perhitunganTerakhir',
            'alternatifTerbaik',
            'riwayatTerbaru',
            'chartLabels',
            'chartScores'
        ));
    }
}