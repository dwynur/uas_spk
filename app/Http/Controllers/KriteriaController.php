<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKriteriaRequest;
use App\Http\Requests\UpdateKriteriaRequest;
use App\Models\Kriteria;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KriteriaController extends Controller
{
    public function index(): View
    {
        $kriterias = Kriteria::orderBy('kode')->get();
        $totalBobot = (float) $kriterias->sum('bobot');

        return view('kriterias.index', compact('kriterias', 'totalBobot'));
    }

    public function create(): View
    {
        return view('kriterias.create');
    }

    public function store(StoreKriteriaRequest $request): RedirectResponse
    {
        Kriteria::create($request->validated());

        return redirect()->route('kriterias.index')
            ->with('success', 'Data kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteria): View
    {
        return view('kriterias.edit', compact('kriteria'));
    }

    public function update(UpdateKriteriaRequest $request, Kriteria $kriteria): RedirectResponse
    {
        $kriteria->update($request->validated());

        return redirect()->route('kriterias.index')
            ->with('success', 'Data kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteria): RedirectResponse
    {
        $kriteria->delete();

        return redirect()->route('kriterias.index')
            ->with('success', 'Data kriteria berhasil dihapus.');
    }
}