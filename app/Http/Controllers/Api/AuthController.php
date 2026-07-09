<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\AppSetting;
use App\Models\FcmToken;
use App\Models\Referral;
use App\Models\User;
use App\Models\UserDevice;
use App\Services\PointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request, PointService $points)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:6'],
            'device_id' => ['nullable', 'string', 'max:191'],
            'device_name' => ['nullable', 'string', 'max:191'],
            'platform' => ['nullable', 'string', 'max:40'],
            'fcm_token' => ['nullable', 'string', 'max:1000'],
            'invite_code' => ['nullable', 'string', 'max:30'],
        ]);

        $deviceId = $data['device_id'] ?? null;
        if ($deviceId) {
            $maxAccounts = (int) AppSetting::value('max_accounts_per_device', 3);
            if ($maxAccounts > 0) {
                $accountsOnDevice = UserDevice::where('device_id', $deviceId)->distinct('user_id')->count('user_id');
                if ($accountsOnDevice >= $maxAccounts) {
                    return response()->json(['message' => 'تم تجاوز عدد الحسابات المسموح لهذا الجهاز'], 403);
                }
            }
        }

        $referrer = null;
        if (!empty($data['invite_code']) && AppSetting::value('referrals_enabled', true)) {
            $referrer = User::where('invite_code', $data['invite_code'])->where('role', 'user')->first();
        }

        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
            'account_status' => 'active',
            'invite_code' => $this->makeInviteCode(),
            'referred_by' => $referrer?->id,
            'last_device_id' => $deviceId,
        ]);

        $newUserPoints = (int) AppSetting::value('new_user_points', 0);
        if ($newUserPoints > 0) {
            $points->credit($user, $newUserPoints, 'registration_bonus', 'نقاط ترحيبية عند التسجيل');
        }

        $referralPoints = 0;
        if ($referrer) {
            $referralPoints = (int) AppSetting::value('referral_points', 0);
            if ($referralPoints > 0) {
                $points->credit($referrer, $referralPoints, 'referral', 'نقاط دعوة مستخدم جديد', null, ['new_user_id' => $user->id]);
            }

            Referral::create([
                'referrer_id' => $referrer->id,
                'referred_user_id' => $user->id,
                'invite_code_used' => $data['invite_code'],
                'referrer_points' => $referralPoints,
                'new_user_points' => $newUserPoints,
                'status' => 'completed',
                'rewarded_at' => now(),
            ]);
        }

        $this->rememberDevice($request, $user, $data);
        $this->rememberFcmToken($user, $data);
        $token = $this->createToken($user, $deviceId);

        return response()->json([
            'message' => 'تم إنشاء الحساب بنجاح',
            'token' => $token,
            'user' => $this->userPayload($user->fresh()),
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
            'device_id' => ['nullable', 'string', 'max:191'],
            'device_name' => ['nullable', 'string', 'max:191'],
            'platform' => ['nullable', 'string', 'max:40'],
            'fcm_token' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = User::where('phone', $data['phone'])->where('role', 'user')->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'رقم الهاتف أو كلمة المرور غير صحيحة'], 422);
        }

        if ($user->account_status !== 'active') {
            return response()->json(['message' => 'الحساب غير مفعل أو محظور'], 403);
        }

        $oneDevice = (bool) AppSetting::value('one_device_login', false);
        $deviceId = $data['device_id'] ?? null;

        if ($deviceId) {
            $blockedDevice = UserDevice::where('user_id', $user->id)
                ->where('device_id', $deviceId)
                ->where('is_blocked', true)
                ->exists();
            if ($blockedDevice) {
                return response()->json(['message' => 'هذا الجهاز محظور من الدخول للحساب'], 403);
            }
        }

        if ($oneDevice && $deviceId && $user->last_device_id && $user->last_device_id !== $deviceId) {
            return response()->json(['message' => 'هذا الحساب مفتوح على جهاز آخر'], 403);
        }

        if ($deviceId) {
            $user->forceFill(['last_device_id' => $deviceId])->save();
        }

        $this->rememberDevice($request, $user, $data);
        $this->rememberFcmToken($user, $data);
        $token = $this->createToken($user, $deviceId);

        return response()->json([
            'message' => 'تم تسجيل الدخول',
            'token' => $token,
            'user' => $this->userPayload($user->fresh()),
        ]);
    }

    public function me(Request $request)
    {
        return response()->json(['user' => $this->userPayload($request->attributes->get('auth_user'))]);
    }

    public function logout(Request $request)
    {
        $token = $request->attributes->get('api_token');
        if ($token) {
            $token->delete();
        }

        return response()->json(['message' => 'تم تسجيل الخروج']);
    }

    public function updateFcmToken(Request $request)
    {
        $user = $request->attributes->get('auth_user');
        $data = $request->validate([
            'device_id' => ['nullable', 'string', 'max:191'],
            'platform' => ['nullable', 'string', 'max:40'],
            'fcm_token' => ['required', 'string', 'max:1000'],
        ]);

        $this->rememberFcmToken($user, $data);
        return response()->json(['message' => 'تم تحديث رمز الإشعارات']);
    }

    private function createToken(User $user, ?string $deviceId): string
    {
        $plain = Str::random(80);
        ApiToken::create([
            'user_id' => $user->id,
            'name' => 'mobile',
            'token_hash' => hash('sha256', $plain),
            'device_id' => $deviceId,
            'last_used_at' => now(),
            'expires_at' => now()->addDays(90),
        ]);
        return $plain;
    }

    private function rememberDevice(Request $request, User $user, array $data): void
    {
        if (empty($data['device_id'])) {
            return;
        }

        UserDevice::updateOrCreate(
            ['user_id' => $user->id, 'device_id' => $data['device_id']],
            [
                'device_name' => $data['device_name'] ?? null,
                'platform' => $data['platform'] ?? null,
                'ip_address' => $request->ip(),
                'last_seen_at' => now(),
                'is_blocked' => false,
            ]
        );
    }

    private function rememberFcmToken(User $user, array $data): void
    {
        if (empty($data['fcm_token'])) {
            return;
        }

        FcmToken::updateOrCreate(
            ['token' => $data['fcm_token']],
            [
                'user_id' => $user->id,
                'device_id' => $data['device_id'] ?? null,
                'platform' => $data['platform'] ?? null,
                'last_seen_at' => now(),
            ]
        );
    }

    private function makeInviteCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (User::where('invite_code', $code)->exists());

        return $code;
    }

    private function userPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'phone' => $user->phone,
            'points_balance' => (int) $user->points_balance,
            'invite_code' => $user->invite_code,
            'current_counter_level' => (int) $user->current_counter_level,
            'account_status' => $user->account_status,
            'referred_by' => $user->referred_by,
        ];
    }
}
