<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'barcode', 'name', 'category', 'category_id', 'price', 'stock', 'minimumStock',
        'expiredDateEpochMs', 'imagePath', 'purchasePrice', 'isSynced', 'createdAtEpochMs'
    ];

    public function categoryRef(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'productId');
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class, 'productId');
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->minimumStock;
    }
}