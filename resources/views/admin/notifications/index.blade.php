@extends('admin.layout')
@section('title','الإشعارات')
@section('content')
<div class="card">
    <h2>إرسال إشعار داخل النظام</h2>
    <p class="muted">هذه المرحلة تحفظ الإشعار داخل قاعدة البيانات ليظهر في التطبيق. ربط Firebase يتم في مرحلة تطبيق Flutter.</p>
</div>

<div class="card">
    <form method="post" action="{{ route('admin.notifications.send') }}">
        @csrf
        <div class="row">
            <div>
                <label>الهدف</label>
                <select name="target">
                    <option value="all">كل المستخدمين</option>
                    <option value="user">مستخدم محدد</option>
                </select>
            </div>
            <div>
                <label>المستخدم المحدد</label>
                <select name="user_id">
                    <option value="">بدون</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->phone }}</option>
                    @endforeach
                </select>
            </div>
            <div><label>النوع</label><input name="type" value="admin"></div>
            <div><label>العنوان</label><input name="title" required></div>
        </div>
        <br>
        <label>نص الإشعار</label>
        <textarea name="body" rows="3" required></textarea>
        <br><br>
        <button class="gold">إرسال الإشعار</button>
    </form>
</div>

<div class="card">
    <h3>سجل الإشعارات</h3>
    <table>
        <tr><th>العنوان</th><th>النص</th><th>المستخدم</th><th>النوع</th><th>التاريخ</th></tr>
        @forelse($notifications as $n)
            <tr>
                <td>{{ $n->title }}</td>
                <td>{{ Str::limit($n->body, 100) }}</td>
                <td>{{ $n->user?->name ?? 'كل المستخدمين' }}</td>
                <td>{{ $n->type }}</td>
                <td>{{ $n->created_at }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="muted">لا توجد إشعارات</td></tr>
        @endforelse
    </table>
    {{ $notifications->links() }}
</div>
@endsection
