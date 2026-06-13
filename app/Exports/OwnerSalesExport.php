<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OwnerSalesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected Collection $sales;

    public function __construct(Collection $sales)
    {
        $this->sales = $sales;
    }

    public function collection(): Collection
    {
        return $this->sales;
    }

    public function headings(): array
    {
        return ['ID Transaksi', 'Waktu', 'Kasir', 'Jumlah Item', 'Metode Bayar', 'Total'];
    }

    public function map($sale): array
    {
        $itemCount = $sale->items->sum('quantity');

        return [
            $sale->transactionId,
            Carbon::createFromTimestampMs($sale->createdAtEpochMs)->format('d/m/Y H:i'),
            $sale->cashier->name ?? '-',
            $itemCount,
            $sale->paymentMethod,
            $sale->total,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
