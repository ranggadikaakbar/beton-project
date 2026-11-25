<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category', 'group', 'name', 'slug', 'image',
        'drive_url', 'detail', 'sort_order',
    ];

    protected $casts = [
        'detail' => 'array',
    ];
}