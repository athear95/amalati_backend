@extends('admin.layout')
@section('title','المضاعفات')
@section('content')
<div class="card">
    <h2>إدارة المضاعفات</h2>
    <p class="muted">من هنا تضيف باقات مضاعفة أرباح العداد أو أي نوع مضاعفة لاحقاً.</p>
</div>

<div class="card">
    <h3>إضافة مضاعف جديد</h3>
    <form method="post" action="{{ route('admin.multipliers.store') }}">
        @csrf
        <div class="row">
            <div><label>اسم المضاعف</label><input name="name" placeholder="مثال: مضاعفة العداد ليوم"></div>
            <div><label>النوع</label><select name="type"><option value="counter">عداد</option><option value="general">عام</option><option value="referral">دعوات</option></select></div>
            <div><label>قيمة المضاعفة</label><input name="multiplier" type="number" step="0.1" value="2"></div>
            <div><label>المدة بالساعات</label><input name="duration_hours" type="number" value="24"></div>
            <div><label>السعر بالنقاط</label><input name="cost_points" type="number" value="1000"></div>
            <div><label>الترتيب</label><input name="sort_order" type="number" value="0"></div>
        </div>
        <br>
        <label>الوصف</label>
        <textarea name="description" rows="2" placeholder="شرح يظهر داخل التطبيق"></textarea>
        <br><br>
        <button class="gold">إضافة</button>
    </form>
</div>

<div class="card">
    <h3>قائمة المضاعفات</h3>
    <table>
        <tr><th>الاسم</th><th>النوع</th><th>المضاعفة</th><th>المدة</th><th>السعر</th><th>الحالة</th><th>تعديل</th></tr>
        @forelse($multipliers as $m)
            <tr>
                <form method="post" action="{{ route('admin.multipliers.update', $m) }}">
                    @csrf
                    <td><input name="name" value="{{ $m->name }}"></td>
                    <td><select name="type"><option value="counter" @selected($m->type==='counter')>عداد</option><option value="general" @selected($m->type==='general')>عام</option><option value="referral" @selected($m->type==='referral')>دعوات</option></select></td>
                    <td><input name="multiplier" type="number" step="0.1" value="{{ $m->multiplier }}"></td>
                    <td><input name="duration_hours" type="number" value="{{ $m->duration_hours }}"></td>
                    <td><input name="cost_points" type="number" value="{{ $m->cost_points }}"></td>
                    <td><span class="badge {{ $m->is_active ? 'ok' : 'red' }}">{{ $m->is_active ? 'فعال' : 'متوقف' }}</span></td>
                    <td>
                        <input type="hidden" name="description" value="{{ $m->description }}">
                        <input type="hidden" name="sort_order" value="{{ $m->sort_order }}">
                        <div class="actions">
                            <button>حفظ</button>
                </form>
                            <form method="post" action="{{ route('admin.multipliers.toggle', $m) }}">@csrf<button class="gray">تفعيل/إيقاف</button></form>
                            <form method="post" action="{{ route('admin.multipliers.destroy', $m) }}" onsubmit="return confirm('حذف المضاعف؟')">@csrf @method('DELETE')<button class="red">حذف</button></form>
                        </div>
                    </td>
            </tr>
        @empty
            <tr><td colspan="7" class="muted">لا توجد مضاعفات حالياً</td></tr>
        @endforelse
    </table>
    {{ $multipliers->links() }}
</div>
@endsection
