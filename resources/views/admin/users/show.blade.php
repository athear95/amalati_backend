@extends('admin.layout')
@section('title','تفاصيل مستخدم')
@section('content')
<div class="card">
    <h2>{{ $user->name }}</h2>
    <p>
        الهاتف: {{ $user->phone }} |
        كود الدعوة: <b>{{ $user->invite_code }}</b> |
        الرصيد: <b>{{ number_format($user->points_balance) }}</b> نقطة |
        الحالة: <span class="badge {{ $user->account_status === 'active' ? 'ok' : 'red' }}">{{ $user->account_status === 'active' ? 'فعال' : 'محظور' }}</span>
    </p>
    <form class="inline" method="post" action="{{ route('admin.users.toggleStatus',$user) }}">@csrf<button class="red">حظر / فك حظر</button></form>
</div>

<div class="grid">
    <div class="card"><h3>إضافة نقاط</h3><form method="post" action="{{ route('admin.users.credit',$user) }}">@csrf<input name="points" type="number" placeholder="عدد النقاط"><br><br><input name="description" placeholder="ملاحظة"><br><br><button class="green">إضافة</button></form></div>
    <div class="card"><h3>خصم نقاط</h3><form method="post" action="{{ route('admin.users.debit',$user) }}">@csrf<input name="points" type="number" placeholder="عدد النقاط"><br><br><input name="description" placeholder="ملاحظة"><br><br><button class="red">خصم</button></form></div>
</div>

<div class="grid">
    <div class="card">
        <h3>الإحالات</h3>
        <table><tr><th>المستخدم الجديد</th><th>النقاط</th><th>التاريخ</th></tr>
            @forelse($referrals as $r)
                <tr><td>{{ $r->referredUser?->name }}<br><span class="small muted">{{ $r->referredUser?->phone }}</span></td><td>{{ number_format($r->referrer_points) }}</td><td>{{ $r->created_at }}</td></tr>
            @empty
                <tr><td colspan="3" class="muted">لا توجد إحالات</td></tr>
            @endforelse
        </table>
    </div>
    <div class="card">
        <h3>المضاعفات</h3>
        <table><tr><th>الاسم</th><th>القيمة</th><th>النهاية</th><th>الحالة</th></tr>
            @forelse($multipliers as $m)
                <tr><td>{{ $m->multiplierPlan?->name ?? $m->type }}</td><td>{{ $m->multiplier }}x</td><td>{{ $m->ends_at }}</td><td>{{ $m->status }}</td></tr>
            @empty
                <tr><td colspan="4" class="muted">لا توجد مضاعفات</td></tr>
            @endforelse
        </table>
    </div>
</div>

<div class="card">
    <h3>الأجهزة</h3>
    <table><tr><th>Device ID</th><th>الجهاز</th><th>النظام</th><th>IP</th><th>آخر ظهور</th><th>الحالة</th></tr>
        @forelse($devices as $d)
            <tr><td class="small">{{ $d->device_id }}</td><td>{{ $d->device_name ?? '-' }}</td><td>{{ $d->platform ?? '-' }}</td><td>{{ $d->ip_address ?? '-' }}</td><td>{{ $d->last_seen_at }}</td><td>{{ $d->is_blocked ? 'محظور' : 'مسموح' }}</td></tr>
        @empty
            <tr><td colspan="6" class="muted">لا توجد أجهزة</td></tr>
        @endforelse
    </table>
</div>

<div class="card">
    <h3>سجل النقاط</h3>
    <table><tr><th>النوع</th><th>المصدر</th><th>النقاط</th><th>قبل</th><th>بعد</th><th>الوصف</th><th>التاريخ</th></tr>
        @foreach($transactions as $t)
            <tr><td>{{ $t->type }}</td><td>{{ $t->source }}</td><td>{{ number_format($t->points) }}</td><td>{{ number_format($t->balance_before) }}</td><td>{{ number_format($t->balance_after) }}</td><td>{{ $t->description }}</td><td>{{ $t->created_at }}</td></tr>
        @endforeach
    </table>
</div>

<div class="card">
    <h3>السحوبات</h3>
    <table><tr><th>النقاط</th><th>المبلغ</th><th>الطريقة</th><th>الحالة</th></tr>
        @foreach($withdrawals as $w)
            <tr><td>{{ number_format($w->amount_points) }}</td><td>{{ $w->amount_money }}</td><td>{{ $w->payout_method }}</td><td>{{ $w->status }}</td></tr>
        @endforeach
    </table>
</div>
@endsection
