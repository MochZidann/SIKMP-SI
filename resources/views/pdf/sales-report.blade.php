<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan Kasir - {{ $authUser['name'] ?? 'Kasir' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
        }
        .header h1 {
            font-size: 18px;
            margin: 0 0 5px 0;
            color: #1a365d;
        }
        .header h2 {
            font-size: 14px;
            font-weight: normal;
            margin: 0 0 5px 0;
            color: #4a5568;
        }
        .header p {
            margin: 0;
            color: #718096;
            font-size: 11px;
        }
        .summary-container {
            width: 100%;
            margin-bottom: 25px;
            border-collapse: collapse;
        }
        .summary-card {
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            padding: 12px;
            text-align: center;
        }
        .summary-label {
            font-size: 10px;
            color: #718096;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .summary-value {
            font-size: 15px;
            font-weight: bold;
            color: #1a365d;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .table th {
            background-color: #1a365d;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #1a365d;
        }
        .table td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
        }
        .table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .font-bold {
            font-weight: bold;
        }
        .footer-sign {
            margin-top: 40px;
            width: 100%;
        }
        .footer-sign td {
            border: none;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>{{ $settings->koperasiName ?? 'KOPERASI DESA JAJAR' }}</h1>
        <h2>Laporan Rekap Penjualan Kasir</h2>
        <p>
            Periode: <strong>{{ date('d M Y', strtotime($dateFrom)) }}</strong> s/d <strong>{{ date('d M Y', strtotime($dateTo)) }}</strong>
        </p>
        <p style="margin-top: 4px;">
            Operator Kasir: <strong>{{ $authUser['name'] ?? 'Kasir' }}</strong> (username: {{ $authUser['username'] ?? '-' }})
        </p>
    </div>

    {{-- Summary KPIs --}}
    <table class="summary-container" width="100%">
        <tr>
            <td class="summary-card" width="25%">
                <div class="summary-label">Total Omset</div>
                <div class="summary-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </td>
            <td class="summary-card" width="25%">
                <div class="summary-label">Laba Kotor</div>
                <div class="summary-value" style="color: #059669;">Rp {{ number_format($labaKotor, 0, ',', '.') }}</div>
            </td>
            <td class="summary-card" width="25%">
                <div class="summary-label">Total Transaksi</div>
                <div class="summary-value">{{ number_format($totalTransactions) }}</div>
            </td>
            <td class="summary-card" width="25%">
                <div class="summary-label">Total Diskon</div>
                <div class="summary-value" style="color: #dc2626;">Rp {{ number_format($totalDiscount, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    {{-- Transactions Log Table --}}
    <table class="table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="20%">Waktu</th>
                <th width="20%">ID Transaksi</th>
                <th width="12%" class="text-center">Metode</th>
                <th width="13%" class="text-right">Subtotal</th>
                <th width="10%" class="text-right">Diskon</th>
                <th width="10%" class="text-right">Pajak</th>
                <th width="15%" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $index => $sale)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ date('d/m/Y H:i', $sale->createdAtEpochMs / 1000) }}</td>
                    <td class="font-bold">{{ $sale->transactionId }}</td>
                    <td class="text-center">{{ $sale->paymentMethod }}</td>
                    <td class="text-right">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td>
                    <td class="text-right" style="{{ $sale->discount > 0 ? 'color: red;' : '' }}">
                        {{ $sale->discount > 0 ? 'Rp ' . number_format($sale->discount, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-right">
                        {{ $sale->tax > 0 ? 'Rp ' . number_format($sale->tax, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-right font-bold">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px; color: #718096;">
                        Tidak ada transaksi penjualan dalam periode ini.
                    </td>
                </tr>
            @endforelse
            @if($sales->isNotEmpty())
                <tr style="background-color: #f1f5f9; font-weight: bold; border-top: 2px solid #1a365d;">
                    <td colspan="4" class="text-right uppercase">Total Seluruhnya:</td>
                    <td class="text-right">Rp {{ number_format($sales->sum('subtotal'), 0, ',', '.') }}</td>
                    <td class="text-right" style="color: red;">Rp {{ number_format($totalDiscount, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($totalTax, 0, ',', '.') }}</td>
                    <td class="text-right" style="color: #1a365d;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- Signature Section --}}
    <table class="footer-sign" width="100%">
        <tr>
            <td width="50%">
                <p>Mengetahui,</p>
                <p style="margin-bottom: 50px;">Owner / Pengawas</p>
                <p>_______________________</p>
            </td>
            <td width="50%">
                <p>Jajar, {{ date('d M Y') }}</p>
                <p style="margin-bottom: 50px;">Operator Kasir</p>
                <p class="font-bold"><u>{{ $authUser['name'] ?? 'Kasir' }}</u></p>
            </td>
        </tr>
    </table>

</body>
</html>
