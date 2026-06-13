<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Product::orderBy('name')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Barcode',
            'Nama Produk',
            'Kategori',
            'Harga Jual',
            'Harga Beli',
            'Stok',
            'Stok Minimum',
            'Tanggal Kadaluarsa',
            'Tanggal Dibuat',
        ];
    }

    public function map($product): array
    {
        return [
            $product->id,
            $product->barcode ?? '-',
            $product->name,
            $product->category ?? '-',
            $product->price,
            $product->purchasePrice ?? 0,
            $product->stock,
            $product->minimumStock,
            $product->expiredDateEpochMs
                ? date('d/m/Y', $product->expiredDateEpochMs / 1000)
                : '-',
            $product->createdAtEpochMs
                ? date('d/m/Y H:i', $product->createdAtEpochMs / 1000)
                : '-',
        ];
    }
}
