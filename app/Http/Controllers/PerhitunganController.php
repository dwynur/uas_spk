<?php

namespace App\Http\Controllers;

use App\Models\Perhitungan;
use App\Services\TopsisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PerhitunganController extends Controller
{
    public function index(Request $request, TopsisService $topsis): View
    {
        $mode = $request->query('mode', 'ringkas'); // 'ringkas' | 'all'
        $data = $topsis->hitung();

        $riwayats = Perhitungan::latest('dihitung_pada')->paginate(10)->withQueryString();

        return view('perhitungan.index', compact('data', 'riwayats', 'mode'));
    }

    public function proses(TopsisService $topsis): RedirectResponse
    {
        $data = $topsis->hitung();

        if (! empty($data['error'])) {
            return redirect()->route('perhitungan.index')->with('error', $data['error']);
        }

        $hasil = $data['hasil']->values();
        $topAlt = $hasil->first();

        DB::transaction(function () use ($data, $hasil, $topAlt) {
            $perhitungan = Perhitungan::create([
                'user_id' => Auth::id(),
                'judul' => 'Perhitungan TOPSIS ' . now()->format('d/m/Y H:i'),
                'catatan' => $topAlt
                    ? "Terbaik: {$topAlt['kode']} {$topAlt['nama']} (V=" . number_format((float) $topAlt['preferensi'], 4, ',', '.') . ')'
                    : 'Eksekusi TOPSIS',
                'jumlah_alternatif' => $data['alternatifs']->count(),
                'jumlah_kriteria' => $data['kriterias']->count(),
                'snapshot_json' => [
                    'bobot_norm' => $data['bobot_norm'] ?? [],
                    'pembagi' => $data['pembagi'] ?? [],
                    'ideal_pos' => $data['ideal_pos'] ?? [],
                    'ideal_neg' => $data['ideal_neg'] ?? [],
                    'hasil' => $hasil->toArray(),
                ],
                'dihitung_pada' => now(),
            ]);

            $hasKode = Schema::hasColumn('hasil_perhitungans', 'kode_alternatif');
            $hasNama = Schema::hasColumn('hasil_perhitungans', 'nama_alternatif');
            $hasDPos = Schema::hasColumn('hasil_perhitungans', 'd_positif');
            $hasDNeg = Schema::hasColumn('hasil_perhitungans', 'd_negatif');
            $hasStatus = Schema::hasColumn('hasil_perhitungans', 'status_rekomendasi');

            foreach ($hasil as $row) {
                $ranking = (int) ($row['peringkat'] ?? 0);

                $payload = [
                    'alternatif_id' => $row['alternatif_id'],
                    'ranking' => $ranking,
                    'nilai_preferensi' => (float) ($row['preferensi'] ?? 0),
                ];

                if ($hasKode) {
                    $payload['kode_alternatif'] = $row['kode'] ?? '';
                }
                if ($hasNama) {
                    $payload['nama_alternatif'] = $row['nama'] ?? '';
                }
                if ($hasDPos) {
                    $payload['d_positif'] = (float) ($row['d_pos'] ?? 0);
                }
                if ($hasDNeg) {
                    $payload['d_negatif'] = (float) ($row['d_neg'] ?? 0);
                }
                if ($hasStatus) {
                    $payload['status_rekomendasi'] = $ranking === 1 ? 'Direkomendasikan' : 'Alternatif';
                }

                $perhitungan->hasils()->create($payload);
            }
        });

        return redirect()->route('perhitungan.index')
            ->with('success', 'Perhitungan TOPSIS berhasil dijalankan dan disimpan.');
    }
}