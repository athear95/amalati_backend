@extends('admin.layout')
@section('title','سجل الإدارة')
@section('content')
<div class="card">
    <h2>سجل عمليات الإدارة</h2>
    <p class="muted">يعرض العمليات الإدارية الحساسة عند تسجيلها داخل النظام.</p>
</div>

<div class="card">
    <form method="get" class="row">
        <div>
            <label>بحث حسب العملية</label>
            <input name="action" value="{{ request('action') }}" placeholder="مثال: credit أو withdrawal">
        </div>
        <div style="align-self:end"><button class="gold">بحث</button></div>
    </form>
</div>

<div class="card">
    <table>
        <tr>
            <th>#</th><th>الموظف</th><th>العملية</th><th>الوصف</th><th>الهدف</th><th>IP</th><th>التاريخ</th>
        </tr>
        @forelse($logs as $log)
            <tr>
                <td>{{ $log->id }}</td>
                <td>{{ $log->admin?->name ?? 'النظام' }}</td>
                <td><span class="badge">{{ $log->action }}</span></td>
                <td>{{ $log->description }}</td>
                <td>{{ $log->target_type }} #{{ $log->target_id }}</td>
                <td>{{ $log->ip }}</td>
                <td>{{ $log->created_at }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="muted">لا توجد سجلات حالياً</td></tr>
        @endforelse
    </table>
    {{ $logs->links() }}
</div>
@endsection
