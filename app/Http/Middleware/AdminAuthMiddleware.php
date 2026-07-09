<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class AdminAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminId = session('admin_user_id');

        if (!$adminId) {
            return redirect()->route('admin.login');
        }

        $admin = User::where('id', $adminId)
            ->where('role', 'admin')
            ->where('account_status', 'active')
            ->first();

        if (!$admin) {
            session()->forget('admin_user_id');
            return redirect()->route('admin.login')->withErrors(['login' => 'انتهت الجلسة أو تم تعطيل الحساب']);
        }

        $request->attributes->set('admin_user', $admin);
        return $next($request);
    }
}
