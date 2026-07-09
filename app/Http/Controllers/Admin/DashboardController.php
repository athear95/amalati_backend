<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\CounterSession;
use App\Models\PointTransaction;
use App\Models\PointTransfer;
use App\Models\Referral;
use App\Models\UserDevice;
use App\Models\UserMultiplier;
use App\Models\ProductOrder;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\WheelSpin;
use App\Models\Withdrawal;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::where('role', 'user')->count(),
            'active_users' => User::where('role', 'user')->where('account_status', 'active')->count(),
            'blocked_users' => User::where('role', 'user')->where('account_status', 'blocked')->count(),
            'total_points' => User::where('role', 'user')->sum('points_balance'),
            'credited_points' => PointTransaction::where('type', 'credit')->sum('points'),
            'debited_points' => PointTransaction::where('type', 'debit')->sum('points'),
            'pending_withdrawals' => Withdrawal::where('status', 'pending')->count(),
            'paid_withdrawals' => Withdrawal::where('status', 'paid')->count(),
            'counter_runs' => CounterSession::count(),
            'product_orders' => ProductOrder::count(),
            'point_transfers' => PointTransfer::count(),
            'wheel_spins' => WheelSpin::count(),
            'open_support' => SupportTicket::where('status', 'open')->count(),
            'agents' => Agent::count(),
            'referrals' => Referral::count(),
            'active_multipliers' => UserMultiplier::where('status', 'active')->where('ends_at', '>', now())->count(),
            'devices' => UserDevice::count(),
        ];

        $latestUsers = User::where('role', 'user')->latest()->limit(8)->get();
        $latestWithdrawals = Withdrawal::with('user')->latest()->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'latestUsers', 'latestWithdrawals'));
    }
}
