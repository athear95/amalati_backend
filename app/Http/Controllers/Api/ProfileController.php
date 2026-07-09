<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\FcmToken;
use App\Models\UserDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->attributes->get('auth_user')->fresh();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'gender' => $user->gender,
                'birthdate' => $user->birthdate,
                'governorate' => $user->governorate,
                'area' => $user->area,
                'points_balance' => (int) $user->points_balance,
                'invite_code' => $user->invite_code,
                'current_counter_level' => (int) $user->current_counter_level,
                'account_status' => $user->account_status,
                'created_at' => $user->created_at,
            ],
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->attributes->get('auth_user');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:191', Rule::unique('users', 'email')->ignore($user->id)],
            'avatar' => ['nullable', 'string', 'max:1000'],
            'gender' => ['nullable', 'in:male,female,other'],
            'birthdate' => ['nullable', 'date', 'before:today'],
            'governorate' => ['nullable', 'string', 'max:120'],
            'area' => ['nullable', 'string', 'max:120'],
        ]);

        $user->fill($data)->save();

        return response()->json([
            'message' => 'تم تحديث الملف الشخصي',
            'user' => $user->fresh(['referrer']),
        ]);
    }

    public function changePassword(Request $request)
    {
        $user = $request->attributes->get('auth_user');

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return response()->json(['message' => 'كلمة المرور الحالية غير صحيحة'], 422);
        }

        $user->forceFill(['password' => Hash::make($data['password'])])->save();

        ApiToken::where('user_id', $user->id)
            ->where('id', '!=', $request->attributes->get('api_token')?->id)
            ->delete();

        return response()->json(['message' => 'تم تغيير كلمة المرور وتسجيل خروج الأجهزة الأخرى']);
    }

    public function deleteAccount(Request $request)
    {
        $user = $request->attributes->get('auth_user');
        $data = $request->validate([
            'password' => ['required', 'string'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        if (!Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'كلمة المرور غير صحيحة'], 422);
        }

        $user->forceFill([
            'account_status' => 'deleted',
            'delete_reason' => $data['reason'] ?? null,
            'deleted_at' => now(),
            'last_device_id' => null,
        ])->save();

        ApiToken::where('user_id', $user->id)->delete();
        FcmToken::where('user_id', $user->id)->delete();
        UserDevice::where('user_id', $user->id)->update(['is_blocked' => true]);

        return response()->json(['message' => 'تم حذف الحساب وتعطيل الدخول']);
    }
}
