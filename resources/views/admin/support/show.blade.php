@extends('admin.layout')
@section('title','محادثة الدعم')
@section('content')
<div class="card">
    <h2>محادثة: {{ $ticket->subject }}</h2>
    <p class="muted">المستخدم: {{ $ticket->user?->name }} - {{ $ticket->user?->phone }} | الحالة: {{ $ticket->status === 'open' ? 'مفتوحة' : 'مغلقة' }}</p>
    <div class="actions">
        <a class="btn gray" href="{{ route('admin.support.index') }}">رجوع</a>
        @if($ticket->status !== 'closed')
            <form method="post" action="{{ route('admin.support.close', $ticket) }}">@csrf<button class="red">إغلاق المحادثة</button></form>
        @endif
    </div>
</div>

<div class="card">
    <h3>الرسائل</h3>
    @forelse($ticket->messages as $message)
        <div class="message {{ $message->sender_type === 'admin' ? 'admin' : 'user' }}">
            <b>{{ $message->sender_type === 'admin' ? 'الإدارة' : $ticket->user?->name }}</b>
            <p>{{ $message->message }}</p>
            <span class="small muted">{{ $message->created_at }}</span>
        </div>
    @empty
        <p class="muted">لا توجد رسائل.</p>
    @endforelse
</div>

@if($ticket->status !== 'closed')
<div class="card">
    <h3>رد الإدارة</h3>
    <form method="post" action="{{ route('admin.support.reply', $ticket) }}">
        @csrf
        <textarea name="message" rows="4" required></textarea>
        <br><br>
        <button class="gold">إرسال الرد</button>
    </form>
</div>
@endif
@endsection
