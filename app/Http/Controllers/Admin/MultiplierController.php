<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Multiplier;
use Illuminate\Http\Request;

class MultiplierController extends Controller
{
    public function index()
    {
        $multipliers = Multiplier::orderBy('sort_order')->orderBy('id')->paginate(30);
        return view('admin.multipliers.index', compact('multipliers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'type' => ['required', 'string', 'max:30'],
            'multiplier' => ['required', 'numeric', 'min:1'],
            'duration_hours' => ['required', 'integer', 'min:1'],
            'cost_points' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['is_active'] = true;
        Multiplier::create($data);
        return back()->with('success', 'تمت إضافة المضاعف');
    }

    public function update(Request $request, Multiplier $multiplier)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'type' => ['required', 'string', 'max:30'],
            'multiplier' => ['required', 'numeric', 'min:1'],
            'duration_hours' => ['required', 'integer', 'min:1'],
            'cost_points' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $multiplier->update($data);
        return back()->with('success', 'تم تحديث المضاعف');
    }

    public function toggle(Multiplier $multiplier)
    {
        $multiplier->forceFill(['is_active' => !$multiplier->is_active])->save();
        return back()->with('success', 'تم تغيير حالة المضاعف');
    }

    public function destroy(Multiplier $multiplier)
    {
        $multiplier->delete();
        return back()->with('success', 'تم حذف المضاعف');
    }
}
