<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model{
    protected $table = 'sales';
    protected $fillable = [
        'transactionId', 'cashierId', 'subtotal', 'discount', 'tax', 'total', 
        'paymentMethod', 'status', 'isSynced', 'createdAtEpochMs'
    ];

    // Relasi ke detail barang
    public function items()
    {
        return $this->hasMany(SaleItem::class, 'saleId', 'id');
    }
}