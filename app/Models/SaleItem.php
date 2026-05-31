<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $table = 'sale_items';
    protected $fillable = [
        'saleId', 'productId', 'productName', 'unitPrice', 'quantity', 'lineTotal'
    ];
}