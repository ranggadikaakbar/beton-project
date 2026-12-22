<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Plant extends Model
{
    protected $fillable = [
        'category_id', 'kode', 'name', 'is_head_office',
        'address', 'latitude', 'longitude', 'sort_order',
    ];

    protected $casts = [
        'is_head_office' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Jenis pin di peta: pusat / plant (readymix) / precast
    public function getJenisAttribute(): string
    {
        if ($this->is_head_office) {
            return 'pusat';
        }

        return $this->category?->slug === 'precast' ? 'precast' : 'plant';
    }
}
