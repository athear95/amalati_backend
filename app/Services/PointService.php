<?php

namespace App\Services;

use App\Models\User;
use App\Models\PointTransaction;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PointService
{
    public function credit(User $user, int $points, string $source, ?string $description = null, ?int $adminId = null, array $meta = []): PointTransaction
    {
        if ($points <= 0) {
            throw new RuntimeException('عدد النقاط يجب أن يكون أكبر من صفر');
        }

        return DB::transaction(function () use ($user, $points, $source, $description, $adminId, $meta) {
            $lockedUser = User::where('id', $user->id)->lockForUpdate()->firstOrFail();
            $before = (int) $lockedUser->points_balance;
            $after = $before + $points;

            $lockedUser->forceFill(['points_balance' => $after])->save();

            return PointTransaction::create([
                'user_id' => $lockedUser->id,
                'type' => 'credit',
                'source' => $source,
                'points' => $points,
                'balance_before' => $before,
                'balance_after' => $after,
                'description' => $description,
                'admin_id' => $adminId,
                'meta' => $meta,
            ]);
        });
    }

    public function debit(User $user, int $points, string $source, ?string $description = null, ?int $adminId = null, array $meta = []): PointTransaction
    {
        if ($points <= 0) {
            throw new RuntimeException('عدد النقاط يجب أن يكون أكبر من صفر');
        }

        return DB::transaction(function () use ($user, $points, $source, $description, $adminId, $meta) {
            $lockedUser = User::where('id', $user->id)->lockForUpdate()->firstOrFail();
            $before = (int) $lockedUser->points_balance;

            if ($before < $points) {
                throw new RuntimeException('رصيد النقاط غير كافٍ');
            }

            $after = $before - $points;
            $lockedUser->forceFill(['points_balance' => $after])->save();

            return PointTransaction::create([
                'user_id' => $lockedUser->id,
                'type' => 'debit',
                'source' => $source,
                'points' => $points,
                'balance_before' => $before,
                'balance_after' => $after,
                'description' => $description,
                'admin_id' => $adminId,
                'meta' => $meta,
            ]);
        });
    }
}
