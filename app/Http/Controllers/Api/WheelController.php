<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\WheelPrize;
use App\Models\WheelSpin;
use App\Services\PointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class WheelController extends Controller
{
    public function prizes(Request $request)
    {
        $user = $request->attributes->get('auth_user');
        $todaySpins = WheelSpin::where('user_id', $user->id)->whereDate('spun_at', today())->count();
        $free = (int) AppSetting::value('wheel_daily_free_spins', 1);
        $extraCost = (int) AppSetting::value('wheel_extra_spin_cost', 100);

        return response()->json([
            'enabled' => (bool) AppSetting::value('wheel_enabled', true),
            'today_spins' => $todaySpins,
            'daily_free_spins' => $free,
            'next_spin_cost' => $todaySpins < $free ? 0 : $extraCost,
            'prizes' => WheelPrize::where('is_active', true)->orderBy('sort_order')->get(['id', 'name', 'points', 'is_empty']),
        ]);
    }

    public function spin(Request $request, PointService $points)
    {
        $user = $request->attributes->get('auth_user');

        if (!AppSetting::value('wheel_enabled', true)) {
            return response()->json(['message' => 'عجلة الحظ متوقفة حالياً'], 403);
        }

        $prizes = WheelPrize::where('is_active', true)->where('weight', '>', 0)->get();
        if ($prizes->isEmpty()) {
            return response()->json(['message' => 'لا توجد جوائز مفعلة حالياً'], 422);
        }

        $todaySpins = WheelSpin::where('user_id', $user->id)->whereDate('spun_at', today())->count();
        $free = (int) AppSetting::value('wheel_daily_free_spins', 1);
        $cost = $todaySpins < $free ? 0 : (int) AppSetting::value('wheel_extra_spin_cost', 100);

        try {
            $result = DB::transaction(function () use ($user, $prizes, $cost, $points) {
                $debitTx = null;
                if ($cost > 0) {
                    $debitTx = $points->debit($user, $cost, 'wheel_spin_cost', 'تكلفة محاولة عجلة الحظ');
                }

                $prize = $this->pickPrize($prizes);
                $pointsWon = $prize->is_empty ? 0 : (int) $prize->points;

                $spin = WheelSpin::create([
                    'user_id' => $user->id,
                    'wheel_prize_id' => $prize->id,
                    'points_won' => $pointsWon,
                    'cost_points' => $cost,
                    'result_text' => $prize->name,
                    'spun_at' => now(),
                ]);

                $creditTx = null;
                if ($pointsWon > 0) {
                    $creditTx = $points->credit(
                        $user,
                        $pointsWon,
                        'wheel_prize',
                        'جائزة عجلة الحظ: '.$prize->name,
                        null,
                        ['wheel_spin_id' => $spin->id, 'wheel_prize_id' => $prize->id]
                    );
                }

                $balance = $creditTx?->balance_after ?? $debitTx?->balance_after ?? (int) $user->fresh()->points_balance;

                return [$spin, $prize, $balance];
            });
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        [$spin, $prize, $balance] = $result;

        return response()->json([
            'message' => $spin->points_won > 0 ? 'مبروك، ربحت '.$spin->points_won.' نقطة' : 'حظ أوفر في المرة القادمة',
            'spin' => $spin,
            'prize' => [
                'id' => $prize->id,
                'name' => $prize->name,
                'points' => (int) $prize->points,
                'is_empty' => (bool) $prize->is_empty,
            ],
            'balance' => $balance,
        ], 201);
    }

    private function pickPrize($prizes): WheelPrize
    {
        $total = max(1, (int) $prizes->sum('weight'));
        $rand = random_int(1, $total);
        $running = 0;

        foreach ($prizes as $prize) {
            $running += (int) $prize->weight;
            if ($rand <= $running) {
                return $prize;
            }
        }

        return $prizes->last();
    }
}
