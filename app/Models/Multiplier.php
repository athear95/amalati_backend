<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Multiplier extends Model
{
    protected $fillable = [
        'name', 'type', 'multiplier', 'duration_hours', 'cost_points',
        'description', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'multiplier' => 'float',
        'duration_hours' => 'integer',
        'cost_points' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function purchases()
    {
        return $this->hasMany(UserMultiplier::class);
    }
}
