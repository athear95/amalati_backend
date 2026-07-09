<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Multiplier;
use App\Models\UserMultiplier;
use App\Services\PointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MultiplierController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->attributes->get('auth_user');
        $this->expireOldMultipliers($user->id);

        return response()->json([
            'enabled' => (bool) AppSetting::value('multipliers_enabled', true),
            'active' => UserMultiplier::with('multiplierPlan:id,name,description')
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->where('ends_at', '>', now())
                ->latest()
                ->get(),
            'plans' => Multiplier::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function buy(Request $request, PointService $points)
    {
        $user = $request->attributes->get('auth_user');

        if (!AppSetting::value('multipliers_enabled', true)) {
            return response()->json(['message' => 'نظام المضاعفات متوقف حالياً'], 403);
        }

        $data = $request->validate([
            'multiplier_id' => ['required', 'integer', 'exists:multipliers,id'],
        ]);

        $plan = Multiplier::where('id', $data['multiplier_id'])->where('is_active', true)->first();
        if (!$plan) {
            return response()->json(['message' => 'المضاعف غير موجود أو متوقف'], 404);
        }

        $activeSameType = UserMultiplier::where('user_id', $user->id)
            ->where('type', $plan->type)
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->exists();

        if ($activeSameType) {
            return response()->json(['message' => 'يوجد مضاعف فعال لنفس النوع حالياً'], 422);
        }

        try {
            $result = DB::transaction(function () use ($user, $plan, $points) {
                $tx = $points->debit(
                    $user,
                    (int) $plan->cost_points,
                    'multiplier_purchase',
                    'شراء مضاعف: '.$plan->name,
                    null,
                    ['multiplier_id' => $plan->id]
                );

                $purchase = UserMultiplier::create([
                    'user_id' => $user->id,
                    'multiplier_id' => $plan->id,
                    'type' => $plan->type,
                    'multiplier' => $plan->multiplier,
                    'cost_points' => $plan->cost_points,
                    'starts_at' => now(),
                    'ends_at' => now()->addHours($plan->duration_hours),
                    'status' => 'active',
                ]);

                return [$purchase, $tx];
            });
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        [$purchase, $tx] = $result;

        return response()->json([
            'message' => 'تم شراء المضاعف بنجاح',
            'multiplier' => $purchase->load('multiplierPlan'),
            'balance' => $tx->balance_after,
        ], 201);
    }

    private function expireOldMultipliers(int $userId): void
    {
        UserMultiplier::where('user_id', $userId)
            ->where('status', 'active')
            ->where('ends_at', '<=', now())
            ->update(['status' => 'expired']);
    }
}
