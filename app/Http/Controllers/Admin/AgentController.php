<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index()
    {
        $agents = Agent::orderBy('sort_order')->latest()->paginate(30);
        return view('admin.agents.index', compact('agents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'governorate' => ['nullable', 'string', 'max:100'],
            'area' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = true;
        Agent::create($data);

        return back()->with('success', 'تمت إضافة الوكيل');
    }

    public function update(Request $request, Agent $agent)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'governorate' => ['nullable', 'string', 'max:100'],
            'area' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $agent->update($data);
        return back()->with('success', 'تم تحديث الوكيل');
    }

    public function toggle(Agent $agent)
    {
        $agent->update(['is_active' => !$agent->is_active]);
        return back()->with('success', 'تم تحديث حالة الوكيل');
    }

    public function destroy(Agent $agent)
    {
        $agent->delete();
        return back()->with('success', 'تم حذف الوكيل');
    }
}
