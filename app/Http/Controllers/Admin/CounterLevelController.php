<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CounterLevel;
use Illuminate\Http\Request;

class CounterLevelController extends Controller
{
    public function index()
    {
        $levels = CounterLevel::orderBy('level')->get();
        return view('admin.counter_levels.index', compact('levels'));
    }

    public function update(Request $request, CounterLevel $level)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'reward_points' => ['required', 'integer', 'min:1'],
            'duration_hours' => ['required', 'integer', 'min:1'],
            'upgrade_cost_points' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $level->update($data);

        return back()->with('success', 'تم تحديث المستوى');
    }
}
