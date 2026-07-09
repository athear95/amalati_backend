@extends('admin.layout')
@section('title','الإحالات')
@section('content')
<div class="card">
    <h2>سجل الإحالات والدعوات</h2>
    <form method="get" class="row">
        <input name="q" value="{{ $q }}" placeholder="بحث باسم أو رقم المستخدم">
        <button class="gold">بحث</button>
    </form>
</div>
<div class="card">
    <table>
        <tr><th>صاحب الدعوة</th><th>المستخدم الجديد</th><th>كود الدعوة</th><th>نقاط صاحب الدعوة</th><th>نقاط الجديد</th><th>التاريخ</th></tr>
        @forelse($referrals as $r)
            <tr>
                <td>{{ $r->referrer?->name }}<br><span class="small muted">{{ $r->referrer?->phone }}</span></td>
                <td>{{ $r->referredUser?->name }}<br><span class="small muted">{{ $r->referredUser?->phone }}</span></td>
                <td><span class="badge">{{ $r->invite_code_used }}</span></td>
                <td>{{ number_format($r->referrer_points) }}</td>
                <td>{{ number_format($r->new_user_points) }}</td>
                <td>{{ $r->created_at }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">لا توجد إحالات حالياً</td></tr>
        @endforelse
    </table>
    {{ $referrals->links() }}
</div>
@endsection
