<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OwnerSummaryExport implements FromCollection, WithHeadings, WithMapping, WithStyles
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
        return ['Waktu', 'ID Transaksi', 'Kasir', 'Total', 'Metode'];
    }

    public function map($sale): array
    {
        return [
            Carbon::createFromTimestampMs($sale->createdAtEpochMs)->format('d/m/Y H:i'),
            $sale->transactionId,
            $sale->cashier->name ?? '-',
            $sale->total,
            $sale->paymentMethod,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
