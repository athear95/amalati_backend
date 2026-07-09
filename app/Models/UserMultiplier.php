<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserMultiplier extends Model
{
    protected $fillable = [
        'user_id', 'multiplier_id', 'type', 'multiplier', 'cost_points',
        'starts_at', 'ends_at', 'status'
    ];

    protected $casts = [
        'multiplier' => 'float',
        'cost_points' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function multiplierPlan()
    {
        return $this->belongsTo(Multiplier::class, 'multiplier_id');
    }
}
