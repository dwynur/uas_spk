<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlternatifRequest;
use App\Http\Requests\UpdateAlternatifRequest;
use App\Models\Alternatif;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlternatifController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $mode = $request->query('mode', 'ringkas'); // 'ringkas' | 'all'

        $query = Alternatif::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("CAST(SUBSTRING(kode, 2) AS UNSIGNED) ASC, kode ASC");

        $totalData = (clone $query)->count();
        $isRingkas = ($mode !== 'all') && ($search === '') && ($totalData > 10);

        if ($isRingkas) {
            $firstFive = (clone $query)->take(5)->get();
            $lastFive = (clone $query)->reorder()
                ->orderByRaw("CAST(SUBSTRING(kode, 2) AS UNSIGNED) DESC, kode DESC")
                ->take(5)
                ->get()
                ->sortBy(fn ($item) => (int) preg_replace('/\D/', '', $item->kode))
                ->values();

            $alternatifs = $firstFive;
            $paginated = null;
        } else {
            $firstFive = collect();
            $lastFive = collect();
            $paginated = $query->paginate(10)->withQueryString();
            $alternatifs = $paginated->getCollection();
        }

        return view('alternatif.index', compact(
            'alternatifs',
            'paginated',
            'firstFive',
            'lastFive',
            'isRingkas',
            'search',
            'mode',
            'totalData'
        ));
    }

    public function create(): View
    {
        return view('alternatif.create');
    }

    public function store(StoreAlternatifRequest $request): RedirectResponse
    {
        Alternatif::create($request->validated());

        return redirect()->route('alternatif.index')
            ->with('success', 'Data alternatif berhasil ditambahkan.');
    }

    public function edit(Alternatif $alternatif): View
    {
        return view('alternatif.edit', compact('alternatif'));
    }

    public function update(UpdateAlternatifRequest $request, Alternatif $alternatif): RedirectResponse
    {
        $alternatif->update($request->validated());

        return redirect()->route('alternatif.index')
            ->with('success', 'Data alternatif berhasil diperbarui.');
    }

    public function destroy(Alternatif $alternatif): RedirectResponse
    {
        $alternatif->delete();

        return redirect()->route('alternatif.index')
            ->with('success', 'Data alternatif berhasil dihapus.');
    }

    public function destroyAll(): RedirectResponse
    {
        Alternatif::query()->delete();

        return redirect()->route('alternatif.index')
            ->with('success', 'Semua data alternatif berhasil dihapus.');
    }
}