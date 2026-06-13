<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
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
        .kpi-card { display: table-cell; width: 25%; padding: 8px; text-align: center; border: 1px solid #e5e7eb; }
        .kpi-card .value { font-size: 16px; font-weight: bold; color: #059669; }
        .kpi-card .label { font-size: 9px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        thead th { background: #059669; color: white; padding: 8px 10px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 0.3px; }
        tbody td { padding: 7px 10px; border-bottom: 1px solid #e5e7eb; font-size: 10px; }
        tbody tr:nth-child(even) { background: #f9fafb; }
        .text-right { text-align: right; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; padding: 10px 30px; background: #f9fafb; border-top: 1px solid #e5e7eb; font-size: 8px; color: #9ca3af; text-align: center; }
        .total-row { background: #f0fdf4 !important; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $settings->koperasiName ?? 'Koperasi Desa Jajar' }}</h1>
        <p>{{ $settings->koperasiAddress ?? '' }} {{ $settings->koperasiPhone ? '| ' . $settings->koperasiPhone : '' }}</p>
    </div>
    <div class="meta">
        <p><strong>Laporan Penjualan</strong> — Periode: {{ $filterLabel }}</p>
    </div>

    <div class="content">
        <div class="kpi-row">
            <div class="kpi-card">
                <div class="value">Rp {{ number_format($revenue, 0, ',', '.') }}</div>
                <div class="label">Pendapatan</div>
            </div>
            <div class="kpi-card">
                <div class="value">{{ $txCount }}</div>
                <div class="label">Transaksi</div>
            </div>
            <div class="kpi-card">
                <div class="value">{{ number_format($itemsSold, 0, ',', '.') }}</div>
                <div class="label">Item Terjual</div>
            </div>
            <div class="kpi-card">
                <div class="value">Rp {{ number_format($avgBasket, 0, ',', '.') }}</div>
                <div class="label">Rata-rata Transaksi</div>
            </div>
        </div>

        <h3 style="font-size: 13px; margin-bottom: 5px; color: #059669;">Detail Transaksi</h3>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Waktu</th>
                    <th>ID Transaksi</th>
                    <th>Kasir</th>
                    <th>Metode</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $idx => $sale)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ \Carbon\Carbon::createFromTimestampMs($sale->createdAtEpochMs)->format('d/m/Y H:i') }}</td>
                    <td>{{ $sale->transactionId }}</td>
                    <td>{{ $sale->cashier->name ?? '-' }}</td>
                    <td>{{ $sale->paymentMethod }}</td>
                    <td class="text-right">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #9ca3af; padding: 20px;">Tidak ada transaksi pada periode ini</td>
                </tr>
                @endforelse
                @if($sales->count() > 0)
                <tr class="total-row">
                    <td colspan="5" class="text-right"><strong>TOTAL</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($revenue, 0, ',', '.') }}</strong></td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="footer">
        Dicetak pada {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} — SIKMP Koperasi Desa Jajar
    </div>
</body>
</html>
