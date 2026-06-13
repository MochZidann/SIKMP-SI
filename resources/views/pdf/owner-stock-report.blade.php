<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Mutasi Stok</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1a1a1a; line-height: 1.5; }
        .header { background: #059669; color: white; padding: 20px 30px; }
        .header h1 { font-size: 18px; font-weight: bold; }
        .header p { font-size: 10px; opacity: 0.85; margin-top: 2px; }
        .meta { padding: 15px 30px; background: #f0fdf4; border-bottom: 2px solid #059669; }
        .meta p { font-size: 10px; color: #065f46; }
        .content { padding: 20px 30px; }
        .kpi-row { display: table; width: 100%; margin-bottom: 20px; }
        .kpi-card { display: table-cell; width: 33.33%; padding: 8px; text-align: center; border: 1px solid #e5e7eb; }
        .kpi-card .value { font-size: 18px; font-weight: bold; }
        .kpi-card .label { font-size: 9px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 2px; }
        .green { color: #059669; }
        .red { color: #dc2626; }
        .blue { color: #2563eb; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        thead th { background: #059669; color: white; padding: 8px 10px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 0.3px; }
        tbody td { padding: 7px 10px; border-bottom: 1px solid #e5e7eb; font-size: 10px; }
        tbody tr:nth-child(even) { background: #f9fafb; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .badge-in { background: #d1fae5; color: #065f46; }
        .badge-out { background: #fee2e2; color: #991b1b; }
        .badge-adjust { background: #dbeafe; color: #1e40af; }
        .badge-sale { background: #fef3c7; color: #92400e; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; padding: 10px 30px; background: #f9fafb; border-top: 1px solid #e5e7eb; font-size: 8px; color: #9ca3af; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $settings->koperasiName ?? 'Koperasi Desa Jajar' }}</h1>
        <p>{{ $settings->koperasiAddress ?? '' }} {{ $settings->koperasiPhone ? '| ' . $settings->koperasiPhone : '' }}</p>
    </div>
    <div class="meta">
        <p><strong>Laporan Mutasi Stok</strong> — Periode: {{ $filterLabel }}</p>
    </div>

    <div class="content">
        <div class="kpi-row">
            <div class="kpi-card">
                <div class="value green">+{{ number_format($totalIn, 0, ',', '.') }}</div>
                <div class="label">Total Masuk</div>
            </div>
            <div class="kpi-card">
                <div class="value red">-{{ number_format($totalOut, 0, ',', '.') }}</div>
                <div class="label">Total Keluar</div>
            </div>
            <div class="kpi-card">
                <div class="value {{ $netDelta >= 0 ? 'blue' : 'red' }}">{{ $netDelta >= 0 ? '+' : '' }}{{ number_format($netDelta, 0, ',', '.') }}</div>
                <div class="label">Net Delta</div>
            </div>
        </div>

        <h3 style="font-size: 13px; margin-bottom: 5px; color: #059669;">Detail Mutasi</h3>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Kategori</th>
                    <th class="text-center">Tipe</th>
                    <th class="text-right">Masuk</th>
                    <th class="text-right">Keluar</th>
                    <th class="text-right">Sisa</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mutations as $idx => $m)
                @php
                    $isIn  = $m->quantityDelta > 0;
                    $isOut = $m->quantityDelta < 0;
                    $badgeClass = match($m->type) {
                        'IN' => 'badge-in',
                        'OUT' => 'badge-out',
                        'SALE' => 'badge-sale',
                        default => 'badge-adjust',
                    };
                @endphp
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ \Carbon\Carbon::createFromTimestampMs($m->createdAtEpochMs)->format('d/m/Y H:i') }}</td>
                    <td>{{ $m->product->name ?? '-' }}</td>
                    <td>{{ $m->product->category ?? '-' }}</td>
                    <td class="text-center"><span class="badge {{ $badgeClass }}">{{ $m->type }}</span></td>
                    <td class="text-right green">{{ $isIn ? '+' . abs($m->quantityDelta) : '-' }}</td>
                    <td class="text-right red">{{ $isOut ? '-' . abs($m->quantityDelta) : '-' }}</td>
                    <td class="text-right">{{ $m->product->stock ?? '-' }}</td>
                    <td>{{ $m->note ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align: center; color: #9ca3af; padding: 20px;">Tidak ada mutasi pada periode ini</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        Dicetak pada {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} — SIKMP Koperasi Desa Jajar
    </div>
</body>
</html>
