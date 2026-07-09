<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Referral;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function summary(Request $request)
    {
        $user = $request->attributes->get('auth_user');

        $referrals = Referral::with('referredUser:id,name,phone,created_at')
            ->where('referrer_id', $user->id)
            ->latest()
            ->paginate(20);

        return response()->json([
            'enabled' => (bool) AppSetting::value('referrals_enabled', true),
            'invite_code' => $user->invite_code,
            'referral_points' => (int) AppSetting::value('referral_points', 0),
            'new_user_points' => (int) AppSetting::value('new_user_points', 0),
            'total_referrals' => Referral::where('referrer_id', $user->id)->count(),
            'total_points_earned' => Referral::where('referrer_id', $user->id)->sum('referrer_points'),
            'referrals' => $referrals,
        ]);
    }
}
