<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'brand', 'name', 'slug', 'badge',
        'short_specs', 'description', 'price', 'original_price',
        'stock', 'rating', 'reviews_count', 'variants', 'image',
    ];

    protected $casts = [
        'variants' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
