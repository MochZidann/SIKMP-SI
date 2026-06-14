<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Transaksi - {{ $sale->transactionId }}</title>
    <style>
        @page {
            margin: 8px 12px 8px 12px; /* 12px horizontal margins, 8px vertical margins */
        }
        body {
            font-family: "Courier New", Courier, monospace;
            font-size: 11px;
            line-height: 1.3;
            color: #000;
            margin: 0;
            padding: 0;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .font-bold {
            font-weight: bold;
        }
        .header {
            margin-bottom: 4px;
        }
        .header img {
            display: inline-block;
        }
        .header h2 {
            font-size: 13px;
            font-weight: bold;
            margin: 4px 0 2px 0;
        }
        .header p {
            margin: 0 0 1px 0;
            font-size: 10px;
        }
        .divider {
            border-top: 1.2px dashed #000;
            margin: 6px 0;
        }
        .info-table, .items-table, .total-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td, .items-table td, .total-table td {
            font-size: 10.5px;
            padding: 1px 0;
            vertical-align: top;
        }
        .total-table td {
            padding: 1px 0;
        }
        .footer {
            margin-top: 12px;
            text-align: center;
            font-size: 9.5px;
        }
        .footer p {
            margin: 1px 0;
        }
    </style>
</head>
<body>

    @php
        $receiptId = '64174' . date('Ymd', $sale->createdAtEpochMs / 1000) . str_pad($sale->id % 10000, 4, '0', STR_PAD_LEFT);
        $logoPath = public_path('assets/images/logo_struk.png');
        $logoBase64 = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';
    @endphp

    <div class="header text-center">
        @if($logoBase64)
            <img src="data:image/png;base64,{{ $logoBase64 }}" style="width: 65px; height: 65px;" alt="Logo">
        @endif
        <h2>{{ $settings->koperasiName ?: 'Koperasi Merah Putih' }}</h2>
        <p>{{ $settings->koperasiAddress ?: 'Alamat Koperasi' }}</p>
        <p>{{ $settings->koperasiPhone ?: 'No. Telp' }}</p>
        <p class="font-bold" style="margin-top: 4px;">{{ $receiptId }}</p>
    </div>

    <div class="divider"></div>

    <table class="info-table">
        <tr>
            <td width="50%">{{ date('Y-m-d', $sale->createdAtEpochMs / 1000) }}</td>
            <td width="50%" class="text-right">{{ $sale->cashier->name ?? 'Kasir' }}</td>
        </tr>
        <tr>
            <td>{{ date('H:i:s', $sale->createdAtEpochMs / 1000) }}</td>
            <td class="text-right">-</td>
        </tr>
        <tr>
            <td colspan="2">No.{{ $sale->id }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <table class="items-table">
        @php $totalQty = 0; @endphp
        @foreach($sale->items as $index => $item)
            @php $totalQty += $item->quantity; @endphp
            <tr>
                <td colspan="2" class="font-bold">{{ ($index + 1) . '. ' . $item->productName }}</td>
            </tr>
            <tr>
                <td width="50%" style="padding-left: 10px;">
                    {{ $item->quantity }} x {{ number_format($item->unitPrice, 0, ',', '.') }}
                </td>
                <td width="50%" class="text-right">
                    Rp{{ number_format($item->lineTotal, 0, ',', '.') }}
                </td>
            </tr>
        @endforeach
    </table>

    <div class="divider"></div>

    <table class="total-table">
        <tr>
            <td width="55%">Total QTY : {{ $totalQty }}</td>
            <td width="45%"></td>
        </tr>
        <tr style="height: 5px;"></tr>
        <tr>
            <td>Sub Total</td>
            <td class="text-right">Rp{{ number_format($sale->subtotal, 0, ',', '.') }}</td>
        </tr>
        @if($sale->discount > 0)
            <tr>
                <td>Diskon</td>
                <td class="text-right">-Rp{{ number_format($sale->discount, 0, ',', '.') }}</td>
            </tr>
        @endif
        @if($sale->tax > 0)
            <tr>
                <td>Pajak</td>
                <td class="text-right">Rp{{ number_format($sale->tax, 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr class="font-bold">
            <td>Total</td>
            <td class="text-right">Rp{{ number_format($sale->total, 0, ',', '.') }}</td>
        </tr>
        @php
            $paidAmount = request('amountPaid') ?? $sale->total;
            $changeAmount = max(0, $paidAmount - $sale->total);
        @endphp
        <tr>
            <td>Bayar (Cash)</td>
            <td class="text-right">Rp{{ number_format($paidAmount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Kembali</td>
            <td class="text-right">Rp{{ number_format($changeAmount, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="footer">
        <p>Terimakasih Telah Berbelanja</p>
        <p style="margin-top: 6px;">Link Kritik dan Saran:</p>
        <p class="font-bold">sikmp.com/e-receipt/{{ $receiptId }}</p>
    </div>

</body>
</html>
