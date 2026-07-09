<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDevice extends Model
{
    protected $fillable = [
        'user_id', 'device_id', 'device_name', 'platform', 'ip_address',
        'last_seen_at', 'is_blocked'
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
        'is_blocked' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
