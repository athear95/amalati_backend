<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WheelSpin extends Model
{
    protected $fillable = ['user_id', 'wheel_prize_id', 'points_won', 'cost_points', 'result_text', 'spun_at'];

    protected $casts = [
        'points_won' => 'integer',
        'cost_points' => 'integer',
        'spun_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function prize()
    {
        return $this->belongsTo(WheelPrize::class, 'wheel_prize_id');
    }
}
