<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserDevice;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $devices = UserDevice::with('user:id,name,phone')
            ->when($q, function ($query) use ($q) {
                $query->where('device_id', 'like', "%{$q}%")
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%"));
            })
            ->latest('last_seen_at')
            ->paginate(30);

        return view('admin.devices.index', compact('devices', 'q'));
    }

    public function toggle(UserDevice $device)
    {
        $device->forceFill(['is_blocked' => !$device->is_blocked])->save();
        return back()->with('success', 'تم تحديث حالة الجهاز');
    }
}
