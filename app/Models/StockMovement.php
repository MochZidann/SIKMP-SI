<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $table = 'stock_movements';
    protected $fillable = [
        'productId', 'userId', 'type', 'quantityDelta', 'note', 'isSynced', 'createdAtEpochMs'
    ];
}