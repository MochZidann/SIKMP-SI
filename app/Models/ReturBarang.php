<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturBarang extends Model
{
    protected $table = 'retur_barangs';

    protected $fillable = [
        'code',
        'sale_id',
        'transaction_id',
        'product_id',
        'product_name',
        'qty',
        'unit_price',
        'refund_amount',
        'solution_type',
        'reason',
        'stock_action',
        'status',
        'notes',
        'user_id',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
