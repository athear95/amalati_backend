<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StatusPost;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index()
    {
        $statuses = StatusPost::latest()->paginate(30);
        return view('admin.statuses.index', compact('statuses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:160'],
            'body' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'type' => ['required', 'in:admin,ad,offer,alert'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $data['is_active'] = true;
        $data['allow_public'] = false;
        StatusPost::create($data);

        return back()->with('success', 'تمت إضافة الحالة');
    }

    public function toggle(StatusPost $status)
    {
        $status->update(['is_active' => !$status->is_active]);
        return back()->with('success', 'تم تحديث حالة النشر');
    }

    public function destroy(StatusPost $status)
    {
        $status->delete();
        return back()->with('success', 'تم حذف الحالة');
    }
}
