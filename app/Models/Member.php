<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasEpochCreatedAt;

class Member extends Model
{
    use HasEpochCreatedAt;

    protected $table = 'members';
    protected $fillable = [
        'memberNo',
        'name',
        'phone',
        'address',
        'isActive',
        'isSynced',
        'createdAtEpochMs'
    ];
}
