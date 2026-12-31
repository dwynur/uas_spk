@php
    $items = is_array($hasil) ? $hasil : collect($hasil)->values()->all();
    $total = count($items);
    $hasilRingkas = $total > 6
        ? array_merge(array_slice($items, 0, 5), [['__ellipsis__' => true]], [end($items)])
        : $items;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil TOPSIS</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; margin: 24px; }
        h2 { margin: 0 0 6px; }
        p { margin: 0 0 16px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; }
        .center { text-align: center; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 12px;">
        <button onclick="window.print()">Cetak / Save as PDF</button>
    </div>

    <h2>Laporan Hasil Perhitungan TOPSIS</h2>
    <p>Dicetak: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th class="center">Rank</th>
                <th class="center">Kode</th>
                <th>Alternatif</th>
                <th class="center">D+</th>
                <th class="center">D-</th>
                <th class="center">Preferensi (V)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($hasilRingkas as $row)
                @if (is_array($row) && !empty($row['__ellipsis__']))
                    <tr><td colspan="6" class="center">...</td></tr>
                @else
                    <tr>
                        <td class="center">#{{ $row['peringkat'] }}</td>
                        <td class="center">{{ $row['kode'] }}</td>
                        <td>{{ $row['nama'] }}</td>
                        <td class="center">{{ number_format((float) $row['d_pos'], 4, ',', '.') }}</td>
                        <td class="center">{{ number_format((float) $row['d_neg'], 4, ',', '.') }}</td>
                        <td class="center">{{ number_format((float) $row['preferensi'], 4, ',', '.') }}</td>
                    </tr>
                @endif
            @empty
                <tr><td colspan="6" class="center">Belum ada data hasil.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>