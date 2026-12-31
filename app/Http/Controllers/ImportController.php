<?php

namespace App\Http\Controllers;

use App\Imports\PenilaianPreviewImport;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImportController extends Controller
{
    public function index(): View
    {
        $kriterias = Kriteria::orderBy('kode')->get();
        $preview = session('import_preview');

        return view('import.index', compact('kriterias', 'preview'));
    }

    public function template(): StreamedResponse
    {
        $kriterias = Kriteria::orderBy('kode')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Penilaian');

        $headers = ['kode', 'nama', 'deskripsi', 'info_tambahan'];
        foreach ($kriterias as $kriteria) {
            $headers[] = $kriteria->kode;
        }
        $sheet->fromArray($headers, null, 'A1');

        $sample = ['A1', 'Aceh (1993)', 'Catatan opsional', '1993'];
        foreach ($kriterias as $index => $kriteria) {
            $sample[] = ($index + 1) * 100000;
        }
        $sheet->fromArray($sample, null, 'A2');

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'template_import_spk_topsis.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function preview(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
            'duplicate_mode' => ['required', 'in:update,skip'],
        ]);

        $storedPath = $validated['file']->store('imports/temp', 'local');
        $fullPath = Storage::disk('local')->path($storedPath);

        $importer = new PenilaianPreviewImport();
        Excel::import($importer, $fullPath);
        $rows = $importer->rows;

        if (count($rows) < 2) {
            Storage::disk('local')->delete($storedPath);

            return back()->with('error', 'File kosong atau tidak memiliki baris data.');
        }

        $rawHeaders = array_map(fn ($h) => trim((string) $h), $rows[0]);
        $headers = [];
        foreach ($rawHeaders as $i => $label) {
            $headers[$i] = $label !== '' ? $label : 'Kolom_' . ($i + 1);
        }

        $existingCodes = Alternatif::pluck('kode')
            ->map(fn ($c) => mb_strtolower(trim($c)))
            ->flip();

        $dataRows = [];
        foreach (array_slice($rows, 1) as $idx => $row) {
            $isEmpty = collect($row)->every(fn ($v) => $v === null || trim((string) $v) === '');
            if ($isEmpty) {
                continue;
            }

            $kode = trim((string) ($row[0] ?? ''));
            $nama = trim((string) ($row[1] ?? ''));
            $isDuplicate = $kode !== '' && $existingCodes->has(mb_strtolower($kode));

            $dataRows[] = [
                'row_number' => $idx + 2,
                'values' => $row,
                'is_duplicate' => $isDuplicate,
                'is_valid' => $kode !== '' && $nama !== '',
            ];
        }

        session([
            'import_preview' => [
                'path' => $storedPath,
                'headers' => $headers,
                'rows' => $dataRows,
                'duplicate_mode' => $validated['duplicate_mode'],
            ],
        ]);

        return redirect()->route('import.index')
            ->with('success', 'Preview berhasil dimuat. Periksa mapping kolom lalu klik Proses Import.');
    }

    public function store(Request $request): RedirectResponse
    {
        $preview = session('import_preview');
        if (! $preview || empty($preview['rows'])) {
            return redirect()->route('import.index')
                ->with('error', 'Sesi preview tidak ditemukan. Silakan upload file terlebih dahulu.');
        }

        $validated = $request->validate([
            'col_kode' => ['required', 'integer', 'min:0'],
            'col_nama' => ['required', 'integer', 'min:0'],
            'col_deskripsi' => ['nullable', 'integer', 'min:0'],
            'col_info' => ['nullable', 'integer', 'min:0'],
            'duplicate_mode' => ['required', 'in:update,skip'],
            'kriteria_map' => ['nullable', 'array'],
            'kriteria_map.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $kriterias = Kriteria::all()->keyBy('id');
        $kriteriaMap = $validated['kriteria_map'] ?? [];

        $importedCount = 0;
        $skippedCount = 0;
        $autoCounter = Alternatif::count() + 1;

        DB::transaction(function () use ($preview, $validated, $kriterias, $kriteriaMap, &$importedCount, &$skippedCount, &$autoCounter) {
            foreach ($preview['rows'] as $rowItem) {
                $row = $rowItem['values'];
                $rawKode = trim((string) ($row[$validated['col_kode']] ?? ''));
                $rawNama = trim((string) ($row[$validated['col_nama']] ?? ''));
                $tahun = isset($validated['col_info']) ? trim((string) ($row[$validated['col_info']] ?? '')) : '';

                if ($rawNama === '' && $rawKode === '') {
                    $skippedCount++;
                    continue;
                }

                // Jika Excel tidak punya kode A1/A2 (misal kolom kode diisi nama provinsi),
                // buat kode otomatis A1, A2, A3, ...
                $isCustomCode = preg_match('/^A\d+$/i', $rawKode) === 1;
                $kode = $isCustomCode ? strtoupper($rawKode) : 'A' . $autoCounter++;

                // Format nama menjadi "Aceh (1993)" jika kolom tahun (info_tambahan) diisi
                $baseNama = $rawNama !== '' ? $rawNama : $rawKode;
                $nama = ($tahun !== '' && ! str_contains($baseNama, $tahun))
                    ? "{$baseNama} ({$tahun})"
                    : $baseNama;

                $alternatif = Alternatif::where('kode', $kode)->first();
                if ($alternatif && $validated['duplicate_mode'] === 'skip') {
                    $skippedCount++;
                    continue;
                }

                $payload = [
                    'kode' => $kode,
                    'nama' => $nama,
                    'deskripsi' => isset($validated['col_deskripsi']) ? trim((string) ($row[$validated['col_deskripsi']] ?? '')) ?: null : null,
                    'info_tambahan' => $tahun !== '' ? $tahun : null,
                ];

                if ($alternatif) {
                    $alternatif->update($payload);
                } else {
                    $alternatif = Alternatif::create($payload);
                }

                foreach ($kriteriaMap as $kriteriaId => $colIndex) {
                    if ($colIndex === null || $colIndex === '' || ! $kriterias->has((int) $kriteriaId)) {
                        continue;
                    }

                    $rawNilai = $row[(int) $colIndex] ?? null;
                    if ($rawNilai === null || trim((string) $rawNilai) === '') {
                        continue;
                    }

                    $numericNilai = str_replace(',', '.', trim((string) $rawNilai));
                    if (! is_numeric($numericNilai) || (float) $numericNilai < 0) {
                        continue;
                    }

                    Penilaian::updateOrCreate(
                        [
                            'alternatif_id' => $alternatif->id,
                            'kriteria_id' => (int) $kriteriaId,
                        ],
                        [
                            'nilai' => (float) $numericNilai,
                        ]
                    );
                }

                $importedCount++;
            }
        });

        if (! empty($preview['path'])) {
            Storage::disk('local')->delete($preview['path']);
        }
        session()->forget('import_preview');

        return redirect()->route('alternatif.index')
            ->with('success', "Import selesai: {$importedCount} baris diproses, {$skippedCount} baris dilewati.");
    }
}