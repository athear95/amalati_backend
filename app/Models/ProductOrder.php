<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductOrder extends Model
{
    protected $fillable = [
        'user_id', 'product_id', 'quantity', 'total_points', 'total_money', 'payment_type', 'status', 'notes'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'total_points' => 'integer',
        'total_money' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
