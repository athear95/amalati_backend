<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    protected $fillable = [
        'referrer_id', 'referred_user_id', 'invite_code_used',
        'referrer_points', 'new_user_points', 'status', 'rewarded_at'
    ];

    protected $casts = [
        'referrer_points' => 'integer',
        'new_user_points' => 'integer',
        'rewarded_at' => 'datetime',
    ];

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    public function referredUser()
    {
        return $this->belongsTo(User::class, 'referred_user_id');
    }
}
