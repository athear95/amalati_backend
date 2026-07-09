<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusPost extends Model
{
    protected $fillable = [
        'user_id', 'title', 'body', 'image_url', 'type', 'starts_at', 'expires_at', 'allow_public', 'is_active'
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'allow_public' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
