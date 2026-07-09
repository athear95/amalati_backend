<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WheelPrize;
use Illuminate\Http\Request;

class WheelPrizeController extends Controller
{
    public function index()
    {
        $prizes = WheelPrize::orderBy('sort_order')->latest()->paginate(30);
        return view('admin.wheel.index', compact('prizes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'points' => ['required', 'integer', 'min:0'],
            'weight' => ['required', 'integer', 'min:1'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_empty' => ['nullable', 'boolean'],
        ]);

        $data['is_empty'] = (bool) ($data['is_empty'] ?? false);
        $data['is_active'] = true;
        WheelPrize::create($data);

        return back()->with('success', 'تمت إضافة جائزة العجلة');
    }

    public function update(Request $request, WheelPrize $prize)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'points' => ['required', 'integer', 'min:0'],
            'weight' => ['required', 'integer', 'min:1'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_empty' => ['nullable', 'boolean'],
        ]);

        $data['is_empty'] = (bool) ($data['is_empty'] ?? false);
        $prize->update($data);

        return back()->with('success', 'تم تحديث الجائزة');
    }

    public function toggle(WheelPrize $prize)
    {
        $prize->update(['is_active' => !$prize->is_active]);
        return back()->with('success', 'تم تحديث حالة الجائزة');
    }

    public function destroy(WheelPrize $prize)
    {
        $prize->delete();
        return back()->with('success', 'تم حذف الجائزة');
    }
}
