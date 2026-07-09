<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WheelPrize extends Model
{
    protected $fillable = ['name', 'points', 'weight', 'is_empty', 'is_active', 'sort_order'];

    protected $casts = [
        'points' => 'integer',
        'weight' => 'integer',
        'is_empty' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
