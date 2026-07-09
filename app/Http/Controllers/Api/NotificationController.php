<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->attributes->get('auth_user');

        $notifications = NotificationLog::where(function ($q) use ($user) {
                $q->whereNull('user_id')->orWhere('user_id', $user->id);
            })
            ->latest()
            ->paginate(30);

        return response()->json($notifications);
    }

    public function markRead(Request $request, NotificationLog $notification)
    {
        $user = $request->attributes->get('auth_user');

        if ($notification->user_id !== null && (int) $notification->user_id !== (int) $user->id) {
            return response()->json(['message' => 'غير مصرح'], 403);
        }

        $notification->update(['read_at' => now()]);
        return response()->json(['message' => 'تم تعليم الإشعار كمقروء']);
    }
}
