<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Promo extends Model
{
    protected $table = 'promos';
    protected $fillable = [
        'code',
        'name',
        'description',
        'discountPercent',
        'validUntilEpochMs',
        'type',
        'min_purchase',
        'product_id',
        'isSynced',
        'isActive'
    ];

    protected $casts = [
        'min_purchase' => 'integer',
        'product_id' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
