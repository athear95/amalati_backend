<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\PointService;
use Illuminate\Http\Request;
use RuntimeException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $users = User::where('role', 'user')
            ->when($q, fn($query) => $query->where(function ($s) use ($q) {
                $s->where('name', 'like', "%{$q}%")
                  ->orWhere('phone', 'like', "%{$q}%")
                  ->orWhere('invite_code', 'like', "%{$q}%");
            }))
            ->latest()
            ->paginate(25);

        return view('admin.users.index', compact('users', 'q'));
    }

    public function show(User $user)
    {
        $transactions = $user->transactions()->latest()->limit(50)->get();
        $withdrawals = $user->withdrawals()->latest()->limit(20)->get();
        $referrals = $user->referralsMade()->with('referredUser:id,name,phone,created_at')->latest()->limit(20)->get();
        $multipliers = $user->multipliers()->with('multiplierPlan:id,name')->latest()->limit(20)->get();
        $devices = $user->devices()->latest('last_seen_at')->limit(20)->get();
        return view('admin.users.show', compact('user', 'transactions', 'withdrawals', 'referrals', 'multipliers', 'devices'));
    }

    public function credit(Request $request, User $user, PointService $points)
    {
        $data = $request->validate([
            'points' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        $admin = $request->attributes->get('admin_user');
        $points->credit($user, $data['points'], 'admin_credit', $data['description'] ?? 'إضافة إدارية', $admin->id);
        AuditLog::create([
            'admin_id' => $admin->id,
            'action' => 'user_credit',
            'target_type' => 'user',
            'target_id' => $user->id,
            'description' => 'إضافة نقاط للمستخدم: '.$user->name,
            'data' => ['points' => (int) $data['points'], 'description' => $data['description'] ?? null],
            'ip' => $request->ip(),
        ]);
        return back()->with('success', 'تمت إضافة النقاط');
    }

    public function debit(Request $request, User $user, PointService $points)
    {
        $data = $request->validate([
            'points' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        $admin = $request->attributes->get('admin_user');
        try {
            $points->debit($user, $data['points'], 'admin_debit', $data['description'] ?? 'خصم إداري', $admin->id);
            AuditLog::create([
                'admin_id' => $admin->id,
                'action' => 'user_debit',
                'target_type' => 'user',
                'target_id' => $user->id,
                'description' => 'خصم نقاط من المستخدم: '.$user->name,
                'data' => ['points' => (int) $data['points'], 'description' => $data['description'] ?? null],
                'ip' => $request->ip(),
            ]);
        } catch (RuntimeException $e) {
            return back()->withErrors(['points' => $e->getMessage()]);
        }
        return back()->with('success', 'تم خصم النقاط');
    }

    public function toggleStatus(Request $request, User $user)
    {
        $old = $user->account_status;
        $user->forceFill([
            'account_status' => $user->account_status === 'active' ? 'blocked' : 'active',
        ])->save();

        $admin = $request->attributes->get('admin_user');
        AuditLog::create([
            'admin_id' => $admin?->id,
            'action' => 'user_status_toggle',
            'target_type' => 'user',
            'target_id' => $user->id,
            'description' => 'تغيير حالة حساب المستخدم: '.$user->name,
            'data' => ['from' => $old, 'to' => $user->account_status],
            'ip' => $request->ip(),
        ]);

        return back()->with('success', 'تم تحديث حالة الحساب');
    }
}
