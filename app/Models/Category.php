<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Traits\HasEpochCreatedAt;

class Category extends Model
{
    use HasEpochCreatedAt;
    protected $table = 'categories';

    protected $fillable = [
        'name',
        'isSynced',
        'createdAtEpochMs',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
