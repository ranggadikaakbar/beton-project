<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Standard extends Model
{
    protected $fillable = ['code', 'name'];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_standard');
    }
}
