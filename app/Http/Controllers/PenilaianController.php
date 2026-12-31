<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePenilaianRequest;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    public function index(Request $request): View
    {
        $mode = $request->query('mode', 'ringkas'); // 'ringkas' | 'all'

        $query = Alternatif::query()
            ->orderByRaw("CAST(SUBSTRING(kode, 2) AS UNSIGNED) ASC, kode ASC");

        $totalData = (clone $query)->count();
        $isRingkas = ($mode !== 'all') && ($totalData > 10);

        if ($isRingkas) {
            $firstFive = (clone $query)->take(5)->get();
            $lastFive = (clone $query)->reorder()
                ->orderByRaw("CAST(SUBSTRING(kode, 2) AS UNSIGNED) DESC, kode DESC")
                ->take(5)
                ->get()
                ->sortBy(fn ($item) => (int) preg_replace('/\D/', '', $item->kode))
                ->values();

            $alternatifs = $firstFive;
            $alternatifIds = $firstFive->pluck('id')
                ->concat($lastFive->pluck('id'))
                ->unique()
                ->values();
        } else {
            $firstFive = collect();
            $lastFive = collect();
            $alternatifs = $query->get();
            $alternatifIds = $alternatifs->pluck('id');
        }

        $kriterias = Kriteria::orderByRaw("CAST(SUBSTRING(kode, 2) AS UNSIGNED) ASC, kode ASC")->get();

        $matrix = [];
        foreach (Penilaian::whereIn('alternatif_id', $alternatifIds)->get() as $item) {
            $matrix[$item->alternatif_id][$item->kriteria_id] = $item->nilai;
        }

        return view('penilaian.index', compact(
            'alternatifs',
            'firstFive',
            'lastFive',
            'kriterias',
            'matrix',
            'isRingkas',
            'mode',
            'totalData'
        ));
    }

    public function store(StorePenilaianRequest $request): RedirectResponse
    {
        $data = $request->validated()['nilai'];

        DB::transaction(function () use ($data) {
            foreach ($data as $alternatifId => $kriteriaValues) {
                foreach ($kriteriaValues as $kriteriaId => $nilai) {
                    if ($nilai === null || $nilai === '') {
                        Penilaian::where('alternatif_id', $alternatifId)
                            ->where('kriteria_id', $kriteriaId)
                            ->delete();
                        continue;
                    }

                    Penilaian::updateOrCreate(
                        [
                            'alternatif_id' => (int) $alternatifId,
                            'kriteria_id' => (int) $kriteriaId,
                        ],
                        [
                            'nilai' => (float) $nilai,
                        ]
                    );
                }
            }
        });

        $mode = $request->input('mode', 'ringkas');

        return redirect()->route('penilaian.index', ['mode' => $mode])
            ->with('success', 'Matriks penilaian berhasil disimpan.');
    }
}