<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\CounterSession;
use App\Models\NotificationLog;
use App\Models\Referral;
use App\Models\Slider;
use App\Models\UserMultiplier;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->attributes->get('auth_user');

        UserMultiplier::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('ends_at', '<=', now())
            ->update(['status' => 'expired']);

        $counter = CounterSession::where('user_id', $user->id)
            ->where('status', 'running')
            ->latest()
            ->first();

        $counterPayload = null;
        if ($counter) {
            $remaining = max(0, now()->diffInSeconds($counter->ends_at, false));
            $counterPayload = [
                'id' => $counter->id,
                'status' => $remaining > 0 ? 'running' : 'ready_to_claim',
                'started_at' => $counter->started_at,
                'ends_at' => $counter->ends_at,
                'remaining_seconds' => $remaining,
                'reward_points' => $counter->reward_points,
            ];
        }

        $activeMultiplier = UserMultiplier::where('user_id', $user->id)
            ->whereIn('type', ['counter', 'general'])
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->orderByDesc('multiplier')
            ->first();

        $unreadNotifications = NotificationLog::where(function ($q) use ($user) {
                $q->whereNull('user_id')->orWhere('user_id', $user->id);
            })
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'points_balance' => (int) $user->points_balance,
                'point_value_money' => (float) AppSetting::value('point_value_money', 1),
                'invite_code' => $user->invite_code,
                'current_counter_level' => (int) $user->current_counter_level,
                'referrals_count' => Referral::where('referrer_id', $user->id)->count(),
            ],
            'counter' => $counterPayload,
            'active_multiplier' => $activeMultiplier ? [
                'id' => $activeMultiplier->id,
                'type' => $activeMultiplier->type,
                'multiplier' => (float) $activeMultiplier->multiplier,
                'ends_at' => $activeMultiplier->ends_at,
                'remaining_seconds' => max(0, now()->diffInSeconds($activeMultiplier->ends_at, false)),
            ] : null,
            'sliders' => Slider::where('is_active', true)->orderBy('sort_order')->get(['id', 'title', 'image_url', 'link_url']),
            'badges' => [
                'unread_notifications' => $unreadNotifications,
            ],
            'settings' => [
                'app_name' => AppSetting::value('app_name', 'عملاتي'),
                'min_withdraw_points' => (int) AppSetting::value('min_withdraw_points', 1000),
                'currency_label' => AppSetting::value('currency_label', 'دينار'),
                'transfers_enabled' => (bool) AppSetting::value('transfers_enabled', true),
                'wheel_enabled' => (bool) AppSetting::value('wheel_enabled', true),
                'chat_enabled' => (bool) AppSetting::value('chat_enabled', true),
                'statuses_enabled' => (bool) AppSetting::value('statuses_enabled', true),
                'referrals_enabled' => (bool) AppSetting::value('referrals_enabled', true),
                'multipliers_enabled' => (bool) AppSetting::value('multipliers_enabled', true),
            ],
        ]);
    }
}
