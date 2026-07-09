@extends('admin.layout')
@section('title','تحويلات النقاط')
@section('content')
<div class="card">
    <h2>تحويلات النقاط بين المستخدمين</h2>
    <p class="muted">سجل كامل لكل تحويل نقاط بين حسابات المستخدمين.</p>
</div>

<div class="card">
    <table>
        <tr><th>#</th><th>المرسل</th><th>المستلم</th><th>النقاط</th><th>الرسوم</th><th>الحالة</th><th>ملاحظات</th><th>التاريخ</th></tr>
        @forelse($transfers as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>{{ $t->sender?->name }}<br><span class="small muted">{{ $t->sender?->phone }}</span></td>
                <td>{{ $t->receiver?->name }}<br><span class="small muted">{{ $t->receiver?->phone }}</span></td>
                <td>{{ number_format($t->points) }}</td>
                <td>{{ number_format($t->fee_points) }}</td>
                <td>{{ $t->status }}</td>
                <td>{{ $t->notes }}</td>
                <td>{{ $t->created_at }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="muted">لا توجد تحويلات</td></tr>
        @endforelse
    </table>
    {{ $transfers->links() }}
</div>
@endsection
