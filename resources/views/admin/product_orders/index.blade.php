@extends('admin.layout')
@section('title','طلبات المتجر')
@section('content')
@php
    $labels = ['new'=>'جديد','processing'=>'قيد التجهيز','delivered'=>'تم التسليم','rejected'=>'مرفوض'];
@endphp
<div class="card">
    <h2>طلبات المتجر</h2>
    <p class="muted">متابعة طلبات شراء المنتجات بالنقاط أو بالدينار.</p>
</div>

<div class="card">
    <div class="actions">
        <a class="btn" href="{{ route('admin.product_orders.index') }}">الكل</a>
        @foreach($labels as $key => $label)
            <a class="btn gray" href="{{ route('admin.product_orders.index', ['status'=>$key]) }}">{{ $label }}</a>
        @endforeach
    </div>
    <br>
    <table>
        <tr><th>#</th><th>المستخدم</th><th>المنتج</th><th>الكمية</th><th>المبلغ</th><th>الدفع</th><th>الحالة</th><th>ملاحظات</th><th>تحديث</th></tr>
        @forelse($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->user?->name }}<br><span class="small muted">{{ $order->user?->phone }}</span></td>
                <td>{{ $order->product?->name }}</td>
                <td>{{ $order->quantity }}</td>
                <td>
                    @if($order->payment_type === 'points')
                        {{ number_format($order->total_points) }} نقطة
                    @else
                        {{ number_format($order->total_money) }} دينار
                    @endif
                </td>
                <td>{{ $order->payment_type === 'points' ? 'نقاط' : 'دينار' }}</td>
                <td>{{ $labels[$order->status] ?? $order->status }}</td>
                <td>{{ $order->notes }}</td>
                <td>
                    <form method="post" action="{{ route('admin.product_orders.status', $order) }}">
                        @csrf
                        <select name="status">
                            @foreach($labels as $key => $label)
                                <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <br><br><button class="green">حفظ</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="muted">لا توجد طلبات</td></tr>
        @endforelse
    </table>
    {{ $orders->links() }}
</div>
@endsection
