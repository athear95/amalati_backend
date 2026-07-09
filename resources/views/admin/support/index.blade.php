@extends('admin.layout')
@section('title','دردشة الدعم')
@section('content')
<div class="card">
    <h2>دردشة الدعم</h2>
    <p class="muted">متابعة رسائل المستخدمين والرد عليهم من لوحة التحكم.</p>
</div>

<div class="card">
    <div class="actions">
        <a class="btn" href="{{ route('admin.support.index') }}">الكل</a>
        <a class="btn green" href="{{ route('admin.support.index', ['status'=>'open']) }}">المفتوحة</a>
        <a class="btn gray" href="{{ route('admin.support.index', ['status'=>'closed']) }}">المغلقة</a>
    </div>
    <br>
    <table>
        <tr><th>#</th><th>المستخدم</th><th>الموضوع</th><th>الحالة</th><th>آخر رسالة</th><th>إجراء</th></tr>
        @forelse($tickets as $ticket)
            <tr>
                <td>{{ $ticket->id }}</td>
                <td>{{ $ticket->user?->name }}<br><span class="small muted">{{ $ticket->user?->phone }}</span></td>
                <td>{{ $ticket->subject }}</td>
                <td>{{ $ticket->status === 'open' ? 'مفتوحة' : 'مغلقة' }}</td>
                <td>{{ $ticket->last_message_at ?? $ticket->created_at }}</td>
                <td><a class="btn gold" href="{{ route('admin.support.show', $ticket) }}">فتح</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">لا توجد محادثات</td></tr>
        @endforelse
    </table>
    {{ $tickets->links() }}
</div>
@endsection
