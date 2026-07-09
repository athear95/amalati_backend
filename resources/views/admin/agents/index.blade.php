@extends('admin.layout')
@section('title','الوكلاء')
@section('content')
<div class="card">
    <h2>إدارة الوكلاء</h2>
    <p class="muted">إضافة وكلاء معتمدين يظهرون داخل التطبيق مع رقم واتساب والمنطقة.</p>
</div>

<div class="card">
    <h3>إضافة وكيل</h3>
    <form method="post" action="{{ route('admin.agents.store') }}">
        @csrf
        <div class="row">
            <div><label>اسم الوكيل</label><input name="name" required></div>
            <div><label>الهاتف</label><input name="phone"></div>
            <div><label>واتساب</label><input name="whatsapp"></div>
            <div><label>المحافظة</label><input name="governorate"></div>
            <div><label>المنطقة</label><input name="area"></div>
            <div><label>الترتيب</label><input name="sort_order" type="number" value="0"></div>
        </div>
        <br>
        <label>ملاحظات</label>
        <textarea name="notes" rows="2"></textarea>
        <br><br>
        <button class="gold">إضافة الوكيل</button>
    </form>
</div>

<div class="card">
    <h3>قائمة الوكلاء</h3>
    <table>
        <tr><th>الاسم</th><th>الهاتف</th><th>واتساب</th><th>المنطقة</th><th>الحالة</th><th>تعديل</th><th>إجراءات</th></tr>
        @forelse($agents as $agent)
            <tr>
                <form method="post" action="{{ route('admin.agents.update', $agent) }}">
                    @csrf
                    <td><input name="name" value="{{ $agent->name }}"></td>
                    <td><input name="phone" value="{{ $agent->phone }}"></td>
                    <td><input name="whatsapp" value="{{ $agent->whatsapp }}"></td>
                    <td>
                        <input name="governorate" value="{{ $agent->governorate }}" placeholder="المحافظة">
                        <br><br>
                        <input name="area" value="{{ $agent->area }}" placeholder="المنطقة">
                        <input type="hidden" name="sort_order" value="{{ $agent->sort_order }}">
                        <textarea name="notes" style="display:none">{{ $agent->notes }}</textarea>
                    </td>
                    <td>{{ $agent->is_active ? 'فعال' : 'متوقف' }}</td>
                    <td><button class="green">حفظ</button></td>
                </form>
                <td class="actions">
                    <form method="post" action="{{ route('admin.agents.toggle', $agent) }}">@csrf<button>{{ $agent->is_active ? 'إيقاف' : 'تفعيل' }}</button></form>
                    <form method="post" action="{{ route('admin.agents.destroy', $agent) }}" onsubmit="return confirm('حذف الوكيل؟')">@csrf @method('DELETE')<button class="red">حذف</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="muted">لا توجد وكلاء حالياً</td></tr>
        @endforelse
    </table>
    {{ $agents->links() }}
</div>
@endsection
