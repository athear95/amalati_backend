<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\PointTransfer;
use App\Models\User;
use App\Services\PointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TransferController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->attributes->get('auth_user');

        $transfers = PointTransfer::with(['sender:id,name,phone,invite_code', 'receiver:id,name,phone,invite_code'])
            ->where(function ($q) use ($user) {
                $q->where('from_user_id', $user->id)->orWhere('to_user_id', $user->id);
            })
            ->latest()
            ->paginate(20);

        return response()->json($transfers);
    }

    public function store(Request $request, PointService $points)
    {
        $sender = $request->attributes->get('auth_user');

        if (!AppSetting::value('transfers_enabled', true)) {
            return response()->json(['message' => 'تحويل النقاط متوقف حالياً'], 403);
        }

        $data = $request->validate([
            'recipient_phone' => ['nullable', 'string', 'max:40'],
            'recipient_invite_code' => ['nullable', 'string', 'max:40'],
            'points' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if (empty($data['recipient_phone']) && empty($data['recipient_invite_code'])) {
            return response()->json(['message' => 'يجب إدخال رقم هاتف أو كود المستخدم المستلم'], 422);
        }

        $recipient = User::where('role', 'user')
            ->where('account_status', 'active')
            ->when(!empty($data['recipient_phone']), fn($q) => $q->where('phone', $data['recipient_phone']))
            ->when(empty($data['recipient_phone']) && !empty($data['recipient_invite_code']), fn($q) => $q->where('invite_code', $data['recipient_invite_code']))
            ->first();

        if (!$recipient) {
            return response()->json(['message' => 'المستخدم المستلم غير موجود أو غير فعال'], 404);
        }

        if ((int) $recipient->id === (int) $sender->id) {
            return response()->json(['message' => 'لا يمكن تحويل النقاط إلى نفس الحساب'], 422);
        }

        $transferPoints = (int) $data['points'];
        $min = (int) AppSetting::value('transfer_min_points', 1);
        $max = (int) AppSetting::value('transfer_max_points', 50000);
        $fee = (int) AppSetting::value('transfer_fee_points', 0);

        if ($transferPoints < $min) {
            return response()->json(['message' => 'أقل تحويل هو '.$min.' نقطة'], 422);
        }

        if ($transferPoints > $max) {
            return response()->json(['message' => 'أعلى تحويل هو '.$max.' نقطة'], 422);
        }

        $dailyLimit = (int) AppSetting::value('daily_transfer_limit_points', 50000);
        if ($dailyLimit > 0) {
            $todayTransferred = PointTransfer::where('from_user_id', $sender->id)
                ->where('status', 'completed')
                ->whereDate('created_at', today())
                ->sum('points');
            if (($todayTransferred + $transferPoints) > $dailyLimit) {
                return response()->json(['message' => 'تم تجاوز حد التحويل اليومي: '.$dailyLimit.' نقطة'], 422);
            }
        }

        try {
            $result = DB::transaction(function () use ($sender, $recipient, $transferPoints, $fee, $data, $points) {
                $transfer = PointTransfer::create([
                    'from_user_id' => $sender->id,
                    'to_user_id' => $recipient->id,
                    'points' => $transferPoints,
                    'fee_points' => $fee,
                    'status' => 'completed',
                    'notes' => $data['notes'] ?? null,
                ]);

                $debit = $points->debit(
                    $sender,
                    $transferPoints + $fee,
                    'point_transfer_sent',
                    'تحويل نقاط إلى '.$recipient->name,
                    null,
                    ['transfer_id' => $transfer->id, 'receiver_id' => $recipient->id, 'fee_points' => $fee]
                );

                $credit = $points->credit(
                    $recipient,
                    $transferPoints,
                    'point_transfer_received',
                    'استلام نقاط من '.$sender->name,
                    null,
                    ['transfer_id' => $transfer->id, 'sender_id' => $sender->id]
                );

                return [$transfer, $debit, $credit];
            });
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        [$transfer, $debit] = $result;

        return response()->json([
            'message' => 'تم تحويل النقاط بنجاح',
            'transfer' => $transfer->load(['sender:id,name,phone', 'receiver:id,name,phone']),
            'balance' => $debit->balance_after,
        ], 201);
    }
}
