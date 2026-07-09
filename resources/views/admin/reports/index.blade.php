@extends('admin.layout')
@section('title','التقارير والتصدير')
@section('content')
<div class="card">
    <h2>التقارير والتصدير</h2>
    <p class="muted">تقارير مختصرة عن المستخدمين، النقاط، السحوبات، التحويلات وطلبات المتجر. يمكن تصدير الملفات بصيغة CSV وفتحها في Excel.</p>
</div>

<div class="card">
    <form method="get" action="{{ route('admin.reports.index') }}" class="row">
        <div>
            <label>من تاريخ</label>
            <input type="date" name="from" value="{{ $from }}">
        </div>
        <div>
            <label>إلى تاريخ</label>
            <input type="date" name="to" value="{{ $to }}">
        </div>
        <div style="align-self:end">
            <button class="gold">تطبيق الفلتر</button>
        </div>
    </form>
</div>

<div class="grid">
    <div class="stat"><span>مستخدمون جدد</span><b>{{ number_format($stats['new_users']) }}</b></div>
    <div class="stat"><span>نقاط مضافة</span><b>{{ number_format($stats['credited_points']) }}</b></div>
    <div class="stat"><span>نقاط مخصومة</span><b>{{ number_format($stats['debited_points']) }}</b></div>
    <div class="stat"><span>نقاط سحب معلقة</span><b>{{ number_format($stats['pending_withdrawals_points']) }}</b></div>
    <div class="stat"><span>مبالغ سحب مدفوعة</span><b>{{ number_format($stats['paid_withdrawals_money']) }}</b></div>
    <div class="stat"><span>طلبات متجر</span><b>{{ number_format($stats['store_orders']) }}</b></div>
    <div class="stat"><span>نقاط طلبات المتجر</span><b>{{ number_format($stats['store_orders_points']) }}</b></div>
</div>

<div class="card">
    <h3>تصدير الملفات</h3>
    @php $q = http_build_query(['from' => $from, 'to' => $to]); @endphp
    <div class="actions">
        <a class="btn" href="{{ route('admin.reports.export', 'users') }}?{{ $q }}">تصدير المستخدمين</a>
        <a class="btn" href="{{ route('admin.reports.export', 'transactions') }}?{{ $q }}">تصدير سجل النقاط</a>
        <a class="btn" href="{{ route('admin.reports.export', 'withdrawals') }}?{{ $q }}">تصدير السحوبات</a>
        <a class="btn" href="{{ route('admin.reports.export', 'transfers') }}?{{ $q }}">تصدير التحويلات</a>
        <a class="btn" href="{{ route('admin.reports.export', 'orders') }}?{{ $q }}">تصدير طلبات المتجر</a>
    </div>
</div>
@endsection
