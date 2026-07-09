<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserDevice;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->attributes->get('auth_user');

        return response()->json([
            'devices' => UserDevice::where('user_id', $user->id)
                ->latest('last_seen_at')
                ->get(['id', 'device_id', 'device_name', 'platform', 'last_seen_at', 'is_blocked']),
        ]);
    }
}
