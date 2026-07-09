<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = NotificationLog::with('user')->latest()->paginate(30);
        $users = User::where('role', 'user')->orderBy('name')->get(['id', 'name', 'phone']);
        return view('admin.notifications.index', compact('notifications', 'users'));
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'target' => ['required', 'in:all,user'],
            'user_id' => ['nullable', 'required_if:target,user', 'exists:users,id'],
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:1000'],
            'type' => ['nullable', 'string', 'max:60'],
        ]);

        NotificationLog::create([
            'user_id' => $data['target'] === 'user' ? $data['user_id'] : null,
            'title' => $data['title'],
            'body' => $data['body'],
            'type' => $data['type'] ?? 'admin',
            'data' => ['source' => 'admin_dashboard'],
        ]);

        return back()->with('success', 'تم حفظ الإشعار وإرساله داخل النظام');
    }
}
