<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Withdrawal;
use App\Services\PointService;
use Illuminate\Http\Request;
use RuntimeException;

class WithdrawalController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->attributes->get('auth_user');
        return response()->json($user->withdrawals()->latest()->paginate(20));
    }

    public function store(Request $request, PointService $points)
    {
        $user = $request->attributes->get('auth_user');

        $data = $request->validate([
            'amount_points' => ['required', 'integer', 'min:1'],
            'payout_method' => ['required', 'string', 'max:80'],
            'payout_account' => ['required', 'string', 'max:191'],
        ]);

        $amount = (int) $data['amount_points'];
        $min = (int) AppSetting::value('min_withdraw_points', 1000);
        if ($amount < $min) {
            return response()->json(['message' => 'الحد الأدنى للسحب هو '.$min.' نقطة'], 422);
        }

        $dailyLimit = (int) AppSetting::value('daily_withdrawal_limit_points', 100000);
        if ($dailyLimit > 0) {
            $todayWithdrawn = Withdrawal::where('user_id', $user->id)
                ->whereDate('created_at', today())
                ->whereIn('status', ['pending', 'approved', 'paid'])
                ->sum('amount_points');
            if (($todayWithdrawn + $amount) > $dailyLimit) {
                return response()->json(['message' => 'تم تجاوز حد السحب اليومي: '.$dailyLimit.' نقطة'], 422);
            }
        }

        $pointValue = (float) AppSetting::value('point_value_money', 1);
        $money = $amount * $pointValue;

        try {
            $tx = $points->debit($user, $amount, 'withdrawal_pending', 'حجز نقاط لطلب سحب');
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $withdrawal = Withdrawal::create([
            'user_id' => $user->id,
            'amount_points' => $amount,
            'amount_money' => $money,
            'payout_method' => $data['payout_method'],
            'payout_account' => $data['payout_account'],
            'status' => 'pending',
            'admin_note' => 'transaction_id: '.$tx->id,
        ]);

        return response()->json([
            'message' => 'تم إرسال طلب السحب',
            'withdrawal' => $withdrawal,
            'balance' => $tx->balance_after,
        ], 201);
    }
}
