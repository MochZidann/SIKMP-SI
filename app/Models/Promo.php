<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $table = 'promos';
    protected $fillable = [
        'code', 'name', 'description', 'discountPercent', 'validUntilEpochMs', 'isSynced', 'isActive'
    ];
}