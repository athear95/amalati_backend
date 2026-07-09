<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PointTransfer extends Model
{
    protected $fillable = ['from_user_id', 'to_user_id', 'points', 'fee_points', 'status', 'notes'];

    protected $casts = [
        'points' => 'integer',
        'fee_points' => 'integer',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
}
