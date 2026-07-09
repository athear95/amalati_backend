<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $fillable = [
        'user_id', 'amount_points', 'amount_money', 'payout_method', 'payout_account',
        'status', 'reject_reason', 'admin_note', 'paid_at'
    ];

    protected $casts = [
        'amount_points' => 'integer',
        'amount_money' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
