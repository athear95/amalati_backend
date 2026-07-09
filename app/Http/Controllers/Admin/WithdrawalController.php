<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Withdrawal;
use App\Services\PointService;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $withdrawals = Withdrawal::with('user')
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(30);

        return view('admin.withdrawals.index', compact('withdrawals', 'status'));
    }

    public function approve(Request $request, Withdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'pending') {
            return back()->withErrors(['status' => 'لا يمكن قبول هذا الطلب']);
        }

        $withdrawal->update(['status' => 'approved']);
        $admin = $request->attributes->get('admin_user');
        AuditLog::create([
            'admin_id' => $admin?->id,
            'action' => 'withdrawal_approve',
            'target_type' => 'withdrawal',
            'target_id' => $withdrawal->id,
            'description' => 'قبول طلب سحب رقم '.$withdrawal->id,
            'data' => ['points' => $withdrawal->amount_points, 'money' => $withdrawal->amount_money],
            'ip' => $request->ip(),
        ]);
        return back()->with('success', 'تم قبول طلب السحب');
    }

    public function paid(Request $request, Withdrawal $withdrawal)
    {
        if (!in_array($withdrawal->status, ['pending', 'approved'])) {
            return back()->withErrors(['status' => 'لا يمكن تعليم هذا الطلب كمدفوع']);
        }

        $withdrawal->update(['status' => 'paid', 'paid_at' => now()]);
        $admin = $request->attributes->get('admin_user');
        AuditLog::create([
            'admin_id' => $admin?->id,
            'action' => 'withdrawal_paid',
            'target_type' => 'withdrawal',
            'target_id' => $withdrawal->id,
            'description' => 'تعليم طلب السحب كمدفوع رقم '.$withdrawal->id,
            'data' => ['points' => $withdrawal->amount_points, 'money' => $withdrawal->amount_money],
            'ip' => $request->ip(),
        ]);
        return back()->with('success', 'تم تعليم الطلب كمدفوع');
    }

    public function reject(Request $request, Withdrawal $withdrawal, PointService $points)
    {
        $data = $request->validate([
            'reject_reason' => ['required', 'string', 'max:255'],
        ]);

        if ($withdrawal->status !== 'pending') {
            return back()->withErrors(['status' => 'لا يمكن رفض هذا الطلب']);
        }

        $withdrawal->update([
            'status' => 'rejected',
            'reject_reason' => $data['reject_reason'],
        ]);

        $points->credit($withdrawal->user, (int) $withdrawal->amount_points, 'withdrawal_refund', 'إرجاع نقاط طلب سحب مرفوض', null, ['withdrawal_id' => $withdrawal->id]);

        $admin = $request->attributes->get('admin_user');
        AuditLog::create([
            'admin_id' => $admin?->id,
            'action' => 'withdrawal_reject',
            'target_type' => 'withdrawal',
            'target_id' => $withdrawal->id,
            'description' => 'رفض طلب سحب وإرجاع النقاط رقم '.$withdrawal->id,
            'data' => ['reason' => $data['reject_reason'], 'points' => $withdrawal->amount_points],
            'ip' => $request->ip(),
        ]);

        return back()->with('success', 'تم رفض الطلب وإرجاع النقاط للمستخدم');
    }
}
