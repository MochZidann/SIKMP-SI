<?php

namespace App\Exports;

use App\Models\StockMovement;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockMutationExport implements FromCollection, WithHeadings, WithMapping
{
    protected ?int $from;
    protected ?int $to;
    protected ?string $type;
    protected ?string $category;

    public function __construct(?int $from = null, ?int $to = null, ?string $type = null, ?string $category = null)
    {
        $this->from = $from;
        $this->to = $to;
        $this->type = $type;
        $this->category = $category;
    }

    public function collection()
    {
        return StockMovement::with('product')
            ->when($this->from, fn($q) => $q->where('createdAtEpochMs', '>=', $this->from))
            ->when($this->to, fn($q) => $q->where('createdAtEpochMs', '<=', $this->to))
            ->when($this->type === 'in', fn($q) => $q->where('quantityDelta', '>', 0))
            ->when($this->type === 'out', fn($q) => $q->where('quantityDelta', '<', 0))
            ->when($this->category, function ($q) {
                $q->whereHas('product', fn($pq) => $pq->where('category', $this->category));
            })
            ->orderByDesc('createdAtEpochMs')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Nama Barang',
            'Kategori',
            'Masuk',
            'Keluar',
            'Sisa Stok',
            'Tipe',
            'Catatan',
        ];
    }

    public function map($movement): array
    {
        $product = $movement->product;
        $isIn = $movement->quantityDelta > 0;

        return [
            $movement->createdAtEpochMs
                ? date('d/m/Y H:i', $movement->createdAtEpochMs / 1000)
                : '-',
            $product->name ?? 'Produk Dihapus',
            $product->category ?? '-',
            $isIn ? $movement->quantityDelta : 0,
            !$isIn ? abs($movement->quantityDelta) : 0,
            $product->stock ?? 0,
            $movement->type,
            $movement->note ?? '-',
        ];
    }
}
