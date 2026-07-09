@extends('admin.layout')
@section('title','الأجهزة')
@section('content')
<div class="card">
    <h2>إدارة أجهزة المستخدمين</h2>
    <p class="muted">هذه الصفحة تساعد على تتبع الأجهزة ومنع الحسابات الوهمية أو الأجهزة المخالفة.</p>
    <form method="get" class="row">
        <input name="q" value="{{ $q }}" placeholder="بحث باسم المستخدم أو رقم الهاتف أو Device ID">
        <button class="gold">بحث</button>
    </form>
</div>
<div class="card">
    <table>
        <tr><th>المستخدم</th><th>Device ID</th><th>الجهاز</th><th>النظام</th><th>IP</th><th>آخر ظهور</th><th>الحالة</th><th>إجراء</th></tr>
        @forelse($devices as $d)
            <tr>
                <td>{{ $d->user?->name }}<br><span class="small muted">{{ $d->user?->phone }}</span></td>
                <td class="small">{{ $d->device_id }}</td>
                <td>{{ $d->device_name ?? '-' }}</td>
                <td>{{ $d->platform ?? '-' }}</td>
                <td>{{ $d->ip_address ?? '-' }}</td>
                <td>{{ $d->last_seen_at ?? '-' }}</td>
                <td><span class="badge {{ $d->is_blocked ? 'red' : 'ok' }}">{{ $d->is_blocked ? 'محظور' : 'مسموح' }}</span></td>
                <td><form method="post" action="{{ route('admin.devices.toggle', $d) }}">@csrf<button class="{{ $d->is_blocked ? 'green' : 'red' }}">{{ $d->is_blocked ? 'فك الحظر' : 'حظر' }}</button></form></td>
            </tr>
        @empty
            <tr><td colspan="8" class="muted">لا توجد أجهزة حالياً</td></tr>
        @endforelse
    </table>
    {{ $devices->links() }}
</div>
@endsection
