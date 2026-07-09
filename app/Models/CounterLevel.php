<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CounterLevel extends Model
{
    protected $fillable = ['level', 'name', 'reward_points', 'duration_hours', 'upgrade_cost_points', 'is_active'];

    protected $casts = [
        'level' => 'integer',
        'reward_points' => 'integer',
        'duration_hours' => 'integer',
        'upgrade_cost_points' => 'integer',
        'is_active' => 'boolean',
    ];
}
