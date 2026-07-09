<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $tickets = SupportTicket::with('user')
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest('last_message_at')
            ->paginate(30);

        return view('admin.support.index', compact('tickets', 'status'));
    }

    public function show(SupportTicket $ticket)
    {
        $ticket->load(['user', 'messages' => fn($q) => $q->oldest()]);
        return view('admin.support.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $admin = $request->attributes->get('admin_user');
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        if ($ticket->status === 'closed') {
            return back()->withErrors(['message' => 'هذه المحادثة مغلقة']);
        }

        $ticket->messages()->create([
            'admin_id' => $admin->id,
            'sender_type' => 'admin',
            'message' => $data['message'],
        ]);

        $ticket->update(['last_message_at' => now()]);

        return back()->with('success', 'تم إرسال الرد');
    }

    public function close(SupportTicket $ticket)
    {
        $ticket->update(['status' => 'closed']);
        return back()->with('success', 'تم إغلاق المحادثة');
    }
}
