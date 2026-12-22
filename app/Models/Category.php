<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['slug', 'name', 'sort_order'];

    public function groups(): HasMany
    {
        return $this->hasMany(ProductGroup::class)->orderBy('sort_order');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class)->orderBy('sort_order');
    }

    public function plants(): HasMany
    {
        return $this->hasMany(Plant::class)->orderBy('sort_order');
    }
}
