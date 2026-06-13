<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Traits\HasEpochCreatedAt;

class Sale extends Model
{
    use HasEpochCreatedAt;
    protected $table = 'sales';
    protected $fillable = [
        'transactionId',
        'cashierId',
        'subtotal',
        'discount',
        'tax',
        'total',
        'paymentMethod',
        'status',
        'isSynced',
        'createdAtEpochMs'
    ];

    // Relasi ke detail barang
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class, 'saleId', 'id');
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashierId');
    }
}
