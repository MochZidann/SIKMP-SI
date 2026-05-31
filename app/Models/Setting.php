<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';
    protected $fillable = [
        'koperasiName', 'koperasiAddress', 'koperasiPhone', 'taxPercent', 
        'discountPercent', 'shuParameter', 'latitude', 'longitude', 'isSynced', 'updatedAtEpochMs'
    ];
}