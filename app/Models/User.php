<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'phone', 'email', 'username', 'password', 'role', 'account_status',
        'avatar', 'gender', 'birthdate', 'governorate', 'area', 'delete_reason',
        'invite_code', 'referred_by', 'points_balance',
        'current_counter_level', 'last_device_id', 'deleted_at'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'points_balance' => 'integer',
        'current_counter_level' => 'integer',
        'birthdate' => 'date',
        'deleted_at' => 'datetime',
    ];

    public function transactions()
    {
        return $this->hasMany(PointTransaction::class);
    }

    public function counterSessions()
    {
        return $this->hasMany(CounterSession::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function sentTransfers()
    {
        return $this->hasMany(PointTransfer::class, 'from_user_id');
    }

    public function receivedTransfers()
    {
        return $this->hasMany(PointTransfer::class, 'to_user_id');
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function referredUsers()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public function referralsMade()
    {
        return $this->hasMany(Referral::class, 'referrer_id');
    }

    public function referralRecord()
    {
        return $this->hasOne(Referral::class, 'referred_user_id');
    }

    public function multipliers()
    {
        return $this->hasMany(UserMultiplier::class);
    }

    public function devices()
    {
        return $this->hasMany(UserDevice::class);
    }

    public function fcmTokens()
    {
        return $this->hasMany(FcmToken::class);
    }
}
