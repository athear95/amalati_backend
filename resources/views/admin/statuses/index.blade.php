@extends('admin.layout')
@section('title','الحالات')
@section('content')
<div class="card">
    <h2>الحالات والإعلانات</h2>
    <p class="muted">إضافة حالات نصية أو صور أو عروض تظهر داخل التطبيق.</p>
</div>

<div class="card">
    <h3>إضافة حالة</h3>
    <form method="post" action="{{ route('admin.statuses.store') }}">
        @csrf
        <div class="row">
            <div><label>العنوان</label><input name="title"></div>
            <div><label>النوع</label><select name="type"><option value="admin">إداري</option><option value="ad">إعلان</option><option value="offer">عرض</option><option value="alert">تنبيه</option></select></div>
            <div><label>رابط الصورة</label><input name="image_url"></div>
            <div><label>تبدأ في</label><input name="starts_at" type="datetime-local"></div>
            <div><label>تنتهي في</label><input name="expires_at" type="datetime-local"></div>
        </div>
        <br>
        <label>النص</label>
        <textarea name="body" rows="3"></textarea>
        <br><br>
        <button class="gold">نشر الحالة</button>
    </form>
</div>

<div class="card">
    <h3>الحالات الحالية</h3>
    <table>
        <tr><th>العنوان</th><th>النوع</th><th>النص</th><th>الصورة</th><th>المدة</th><th>الحالة</th><th>إجراءات</th></tr>
        @forelse($statuses as $status)
            <tr>
                <td>{{ $status->title ?? '-' }}</td>
                <td>{{ $status->type }}</td>
                <td>{{ Str::limit($status->body, 80) }}</td>
                <td>@if($status->image_url)<a class="btn gray" href="{{ $status->image_url }}" target="_blank">فتح</a>@else - @endif</td>
                <td><span class="small">من: {{ $status->starts_at ?? 'فوري' }}<br>إلى: {{ $status->expires_at ?? 'بدون انتهاء' }}</span></td>
                <td>{{ $status->is_active ? 'فعال' : 'متوقف' }}</td>
                <td class="actions">
                    <form method="post" action="{{ route('admin.statuses.toggle', $status) }}">@csrf<button>{{ $status->is_active ? 'إيقاف' : 'تفعيل' }}</button></form>
                    <form method="post" action="{{ route('admin.statuses.destroy', $status) }}" onsubmit="return confirm('حذف الحالة؟')">@csrf @method('DELETE')<button class="red">حذف</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="muted">لا توجد حالات</td></tr>
        @endforelse
    </table>
    {{ $statuses->links() }}
</div>
@endsection
