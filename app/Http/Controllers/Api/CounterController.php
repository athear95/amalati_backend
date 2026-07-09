<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CounterLevel;
use App\Models\CounterSession;
use App\Models\UserMultiplier;
use App\Services\PointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CounterController extends Controller
{
    public function levels(Request $request)
    {
        $user = $request->attributes->get('auth_user');

        return response()->json([
            'current_level' => (int) $user->current_counter_level,
            'levels' => CounterLevel::orderBy('level')->get(),
        ]);
    }

    public function upgrade(Request $request, PointService $points)
    {
        $user = $request->attributes->get('auth_user');
        $data = $request->validate([
            'level' => ['required', 'integer', 'min:1'],
        ]);

        $level = CounterLevel::where('level', (int) $data['level'])->where('is_active', true)->first();
        if (!$level) {
            return response()->json(['message' => 'المستوى غير موجود أو متوقف'], 404);
        }

        if ((int) $level->level <= (int) $user->current_counter_level) {
            return response()->json(['message' => 'لا يمكن الترقية إلى نفس المستوى أو مستوى أقل'], 422);
        }

        try {
            $tx = $points->debit($user, (int) $level->upgrade_cost_points, 'counter_upgrade', 'ترقية العداد إلى '.$level->name, null, ['counter_level_id' => $level->id]);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $user->forceFill(['current_counter_level' => (int) $level->level])->save();

        return response()->json([
            'message' => 'تمت ترقية العداد بنجاح',
            'current_level' => (int) $level->level,
            'balance' => $tx->balance_after,
        ]);
    }

    public function start(Request $request)
    {
        $user = $request->attributes->get('auth_user');

        $existing = CounterSession::where('user_id', $user->id)
            ->where('status', 'running')
            ->latest()
            ->first();

        if ($existing && now()->lessThan($existing->ends_at)) {
            return response()->json([
                'message' => 'العداد يعمل حالياً',
                'counter' => [
                    'id' => $existing->id,
                    'ends_at' => $existing->ends_at,
                    'remaining_seconds' => max(0, now()->diffInSeconds($existing->ends_at, false)),
                ],
            ], 409);
        }

        if ($existing && now()->greaterThanOrEqualTo($existing->ends_at)) {
            return response()->json(['message' => 'يوجد عداد مكتمل، يجب استلام النقاط أولاً'], 409);
        }

        $level = CounterLevel::where('level', $user->current_counter_level)
            ->where('is_active', true)
            ->first();

        if (!$level) {
            $level = CounterLevel::where('level', 1)->firstOrFail();
        }

        $session = CounterSession::create([
            'user_id' => $user->id,
            'counter_level_id' => $level->id,
            'started_at' => now(),
            'ends_at' => now()->addHours($level->duration_hours),
            'reward_points' => $level->reward_points,
            'status' => 'running',
        ]);

        return response()->json([
            'message' => 'تم تشغيل العداد',
            'counter' => [
                'id' => $session->id,
                'started_at' => $session->started_at,
                'ends_at' => $session->ends_at,
                'remaining_seconds' => now()->diffInSeconds($session->ends_at, false),
                'reward_points' => $session->reward_points,
            ],
        ], 201);
    }

    public function claim(Request $request, PointService $points)
    {
        $user = $request->attributes->get('auth_user');

        return DB::transaction(function () use ($user, $points) {
            $session = CounterSession::where('user_id', $user->id)
                ->where('status', 'running')
                ->latest()
                ->lockForUpdate()
                ->first();

            if (!$session) {
                return response()->json(['message' => 'لا يوجد عداد قابل للاستلام'], 404);
            }

            if (now()->lessThan($session->ends_at)) {
                return response()->json([
                    'message' => 'العداد لم يكتمل بعد',
                    'remaining_seconds' => max(0, now()->diffInSeconds($session->ends_at, false)),
                ], 409);
            }

            $activeMultiplier = UserMultiplier::where('user_id', $user->id)
                ->whereIn('type', ['counter', 'general'])
                ->where('status', 'active')
                ->where('ends_at', '>', now())
                ->orderByDesc('multiplier')
                ->first();

            $baseReward = (int) $session->reward_points;
            $multiplierValue = $activeMultiplier ? (float) $activeMultiplier->multiplier : 1.0;
            $finalReward = (int) round($baseReward * $multiplierValue);

            $session->forceFill([
                'status' => 'claimed',
                'claimed_at' => now(),
            ])->save();

            $transaction = $points->credit(
                $user,
                $finalReward,
                'counter',
                $activeMultiplier ? 'مكافأة عداد مع مضاعف '.$multiplierValue.'x' : 'مكافأة اكتمال عداد 24 ساعة',
                null,
                [
                    'counter_session_id' => $session->id,
                    'base_reward_points' => $baseReward,
                    'multiplier' => $multiplierValue,
                    'user_multiplier_id' => $activeMultiplier?->id,
                ]
            );

            return response()->json([
                'message' => 'تم استلام نقاط العداد',
                'base_points' => $baseReward,
                'multiplier' => $multiplierValue,
                'points_added' => $finalReward,
                'balance' => $transaction->balance_after,
            ]);
        });
    }
}
