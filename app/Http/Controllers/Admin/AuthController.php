<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $admin = User::where('username', $data['username'])
            ->where('role', 'admin')
            ->where('account_status', 'active')
            ->first();

        if (!$admin || !Hash::check($data['password'], $admin->password)) {
            return back()->withErrors(['login' => 'بيانات الدخول غير صحيحة'])->withInput();
        }

        session(['admin_user_id' => $admin->id]);
        return redirect()->route('admin.dashboard');
    }

    public function logout()
    {
        session()->forget('admin_user_id');
        return redirect()->route('admin.login');
    }
}
