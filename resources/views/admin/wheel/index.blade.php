@extends('admin.layout')
@section('title','عجلة الحظ')
@section('content')
<div class="card">
    <h2>إدارة عجلة الحظ</h2>
    <p class="muted">الوزن الأعلى يعني احتمال ظهور أكبر. جائزة "حظ أوفر" اجعلها فارغة ونقاطها 0.</p>
</div>

<div class="card">
    <h3>إضافة جائزة</h3>
    <form method="post" action="{{ route('admin.wheel.store') }}">
        @csrf
        <div class="row">
            <div><label>اسم الجائزة</label><input name="name" required placeholder="مثال: 100 نقطة"></div>
            <div><label>النقاط</label><input name="points" type="number" min="0" value="0" required></div>
            <div><label>نسبة الظهور / الوزن</label><input name="weight" type="number" min="1" value="10" required></div>
            <div><label>الترتيب</label><input name="sort_order" type="number" min="0" value="0"></div>
            <div><label>نوع الجائزة</label><select name="is_empty"><option value="0">جائزة نقاط</option><option value="1">حظ أوفر</option></select></div>
        </div>
        <br><button class="gold">إضافة الجائزة</button>
    </form>
</div>

<div class="card">
    <h3>الجوائز</h3>
    <table>
        <tr><th>الاسم</th><th>النقاط</th><th>الوزن</th><th>النوع</th><th>الحالة</th><th>تعديل</th><th>إجراءات</th></tr>
        @forelse($prizes as $prize)
            <tr>
                <form method="post" action="{{ route('admin.wheel.update', $prize) }}">
                    @csrf
                    <td><input name="name" value="{{ $prize->name }}"></td>
                    <td><input name="points" type="number" value="{{ $prize->points }}"></td>
                    <td><input name="weight" type="number" min="1" value="{{ $prize->weight }}"><input type="hidden" name="sort_order" value="{{ $prize->sort_order }}"></td>
                    <td><select name="is_empty"><option value="0" @selected(!$prize->is_empty)>نقاط</option><option value="1" @selected($prize->is_empty)>حظ أوفر</option></select></td>
                    <td>{{ $prize->is_active ? 'فعال' : 'متوقف' }}</td>
                    <td><button class="green">حفظ</button></td>
                </form>
                <td class="actions">
                    <form method="post" action="{{ route('admin.wheel.toggle', $prize) }}">@csrf<button>{{ $prize->is_active ? 'إيقاف' : 'تفعيل' }}</button></form>
                    <form method="post" action="{{ route('admin.wheel.destroy', $prize) }}" onsubmit="return confirm('حذف الجائزة؟')">@csrf @method('DELETE')<button class="red">حذف</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="muted">لا توجد جوائز</td></tr>
        @endforelse
    </table>
    {{ $prizes->links() }}
</div>
@endsection
