<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->attributes->get('auth_user');
        return response()->json($user->supportTickets()->withCount('messages')->latest('last_message_at')->paginate(20));
    }

    public function store(Request $request)
    {
        $user = $request->attributes->get('auth_user');

        if (!AppSetting::value('chat_enabled', true)) {
            return response()->json(['message' => 'الدردشة متوقفة حالياً'], 403);
        }

        $data = $request->validate([
            'subject' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $ticket = SupportTicket::create([
            'user_id' => $user->id,
            'subject' => $data['subject'] ?? 'دردشة دعم',
            'status' => 'open',
            'last_message_at' => now(),
        ]);

        $ticket->messages()->create([
            'user_id' => $user->id,
            'sender_type' => 'user',
            'message' => $data['message'],
        ]);

        return response()->json(['message' => 'تم فتح محادثة الدعم', 'ticket' => $ticket->load('messages')], 201);
    }

    public function show(Request $request, SupportTicket $ticket)
    {
        $user = $request->attributes->get('auth_user');
        if ((int) $ticket->user_id !== (int) $user->id) {
            return response()->json(['message' => 'غير مصرح'], 403);
        }

        return response()->json($ticket->load(['messages' => fn($q) => $q->oldest()]));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $user = $request->attributes->get('auth_user');
        if ((int) $ticket->user_id !== (int) $user->id) {
            return response()->json(['message' => 'غير مصرح'], 403);
        }

        if ($ticket->status === 'closed') {
            return response()->json(['message' => 'هذه المحادثة مغلقة'], 422);
        }

        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $message = $ticket->messages()->create([
            'user_id' => $user->id,
            'sender_type' => 'user',
            'message' => $data['message'],
        ]);

        $ticket->update(['last_message_at' => now()]);

        return response()->json(['message' => 'تم إرسال الرسالة', 'support_message' => $message], 201);
    }
}
