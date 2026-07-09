<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_category_id', 'name', 'description', 'image_url', 'price_points',
        'price_money', 'stock', 'is_active'
    ];

    protected $casts = [
        'price_points' => 'integer',
        'price_money' => 'decimal:2',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }
}
