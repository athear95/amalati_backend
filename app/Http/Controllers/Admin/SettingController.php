<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = AppSetting::orderBy('id')->get();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $values = $request->input('settings', []);

        foreach ($values as $key => $value) {
            AppSetting::where('key', $key)->update(['value' => $value]);
        }

        return back()->with('success', 'تم حفظ الإعدادات');
    }
}
