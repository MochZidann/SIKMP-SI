<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OwnerStockMutationExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected Collection $mutations;

    public function __construct(Collection $mutations)
    {
        $this->mutations = $mutations;
    }

    public function collection(): Collection
    {
        return $this->mutations;
    }

    public function headings(): array
    {
        return ['Tanggal', 'Barang', 'Kategori', 'Tipe', 'Masuk', 'Keluar', 'Sisa Stok', 'Note'];
    }

    public function map($m): array
    {
        $isIn  = in_array($m->type, ['IN', 'ADJUST']) && $m->quantityDelta > 0;
        $isOut = in_array($m->type, ['OUT', 'SALE']) || $m->quantityDelta < 0;

        return [
            Carbon::createFromTimestampMs($m->createdAtEpochMs)->format('d/m/Y H:i'),
            $m->product->name ?? '-',
            $m->product->category ?? '-',
            $m->type,
            $isIn ? abs($m->quantityDelta) : 0,
            $isOut ? abs($m->quantityDelta) : 0,
            $m->product->stock ?? '-',
            $m->note ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
