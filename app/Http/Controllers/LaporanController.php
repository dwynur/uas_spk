<?php

namespace App\Http\Controllers;

use App\Models\Perhitungan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(): View
    {
        $riwayats = Perhitungan::with('hasils')->latest('dihitung_pada')->paginate(10);

        return view('laporan.index', compact('riwayats'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $perhitungan = $this->resolvePerhitungan($request->query('perhitungan_id'));
        $filename = 'laporan-topsis-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($perhitungan) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter dengan benar
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($out, ['Peringkat', 'Kode', 'Alternatif', 'D+', 'D-', 'Preferensi (V)']);

            if ($perhitungan) {
                foreach ($perhitungan->hasils->sortBy('peringkat') as $hasil) {
                    $alt = $hasil->alternatif;
                    fputcsv($out, [
                        $hasil->peringkat,
                        $alt->kode ?? '',
                        $alt->nama ?? '',
                        number_format((float) ($hasil->d_plus ?? $hasil->d_pos ?? 0), 4, '.', ''),
                        number_format((float) ($hasil->d_minus ?? $hasil->d_neg ?? 0), 4, '.', ''),
                        number_format((float) ($hasil->nilai_preferensi ?? $hasil->preferensi ?? 0), 4, '.', ''),
                    ]);
                }
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function printView(Request $request): View
    {
        $perhitungan = $this->resolvePerhitungan($request->query('perhitungan_id'));

        return view('laporan.print', compact('perhitungan'));
    }

    private function resolvePerhitungan(?string $id): ?Perhitungan
    {
        $query = Perhitungan::with(['hasils.alternatif']);

        if ($id) {
            return $query->find($id);
        }

        return $query->latest('dihitung_pada')->first();
    }
}