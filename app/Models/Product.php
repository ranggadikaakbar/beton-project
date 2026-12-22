<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category', 'group', 'name', 'slug', 'image',
        'drive_url', 'detail', 'sort_order',
        'category_id', 'product_group_id', 'tagline', 'intro',
    ];

    protected $casts = [
        'detail' => 'array',
    ];

    // Nama relasi sengaja productCategory / productGroup, supaya tidak bentrok
    // dengan kolom lama "category" dan "group" yang masih dipakai view.
    public function productCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function productGroup(): BelongsTo
    {
        return $this->belongsTo(ProductGroup::class, 'product_group_id');
    }

    public function benefits(): HasMany
    {
        return $this->hasMany(ProductBenefit::class)->orderBy('sort_order');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(ProductApplication::class)->orderBy('sort_order');
    }

    public function highlights(): HasMany
    {
        return $this->hasMany(ProductHighlight::class)->orderBy('sort_order');
    }

    public function standards(): BelongsToMany
    {
        return $this->belongsToMany(Standard::class, 'product_standard');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'product_project');
    }
}
