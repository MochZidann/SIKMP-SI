<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Traits\HasEpochCreatedAt;

class StockMovement extends Model
{
    use HasEpochCreatedAt;
    protected $table = 'stock_movements';
    protected $fillable = [
        'productId',
        'userId',
        'type',
        'quantityDelta',
        'note',
        'isSynced',
        'createdAtEpochMs'
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'productId');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId');
    }
}
