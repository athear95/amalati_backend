<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CounterSession extends Model
{
    protected $fillable = [
        'user_id', 'counter_level_id', 'started_at', 'ends_at', 'claimed_at', 'reward_points', 'status'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ends_at' => 'datetime',
        'claimed_at' => 'datetime',
        'reward_points' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function level()
    {
        return $this->belongsTo(CounterLevel::class, 'counter_level_id');
    }
}
