<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'members';
    protected $fillable = [
        'memberNo', 'name', 'phone', 'address', 'isActive', 'isSynced', 'createdAtEpochMs'
    ];
}
