@extends('admin.layout')
@section('title','الرئيسية')
@section('content')
@php
    $labels = [
        'users' => 'عدد المستخدمين',
        'active_users' => 'المستخدمون النشطون',
        'blocked_users' => 'المستخدمون المحظورون',
        'total_points' => 'إجمالي النقاط الحالية',
        'credited_points' => 'إجمالي النقاط المضافة',
        'debited_points' => 'إجمالي النقاط المخصومة',
        'pending_withdrawals' => 'طلبات السحب المعلقة',
        'paid_withdrawals' => 'طلبات السحب المدفوعة',
        'counter_runs' => 'مرات تشغيل العداد',
        'product_orders' => 'طلبات المتجر',
        'point_transfers' => 'تحويلات النقاط',
        'wheel_spins' => 'مرات عجلة الحظ',
        'open_support' => 'محادثات دعم مفتوحة',
        'agents' => 'الوكلاء',
        'referrals' => 'عدد الإحالات',
        'active_multipliers' => 'المضاعفات الفعالة',
        'devices' => 'الأجهزة المسجلة',
    ];

    $statusLabels = [
        'pending' => 'قيد المراجعة',
        'approved' => 'مقبول',
        'rejected' => 'مرفوض',
        'paid' => 'تم الدفع',
    ];
@endphp

<div class="card">
    <h2>لوحة إحصائيات عملاتي</h2>
    <p class="muted">متابعة مباشرة لأهم مؤشرات النظام: المستخدمين، النقاط، السحوبات، العدادات وطلبات المتجر.</p>
</div>

<div class="grid">
    @foreach($stats as $key => $value)
        <div class="stat">
            <span>{{ $labels[$key] ?? $key }}</span>
            <b>{{ number_format($value) }}</b>
        </div>
    @endforeach
</div>

<div class="grid">
    <div class="card">
        <h3>آخر المستخدمين</h3>
        <table>
            <tr>
                <th>الاسم</th>
                <th>الهاتف</th>
                <th>النقاط</th>
            </tr>
            @forelse($latestUsers as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->phone }}</td>
                    <td>{{ number_format($u->points_balance) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="muted">لا توجد بيانات حالياً</td>
                </tr>
            @endforelse
        </table>
    </div>

    <div class="card">
        <h3>آخر السحوبات</h3>
        <table>
            <tr>
                <th>المستخدم</th>
                <th>النقاط</th>
                <th>الحالة</th>
            </tr>
            @forelse($latestWithdrawals as $w)
                <tr>
                    <td>{{ $w->user?->name ?? 'مستخدم محذوف' }}</td>
                    <td>{{ number_format($w->amount_points) }}</td>
                    <td>{{ $statusLabels[$w->status] ?? $w->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="muted">لا توجد طلبات سحب حالياً</td>
                </tr>
            @endforelse
        </table>
    </div>
</div>
@endsection
