@extends('admin.layout')
@section('title','السلايدر')
@section('content')
<div class="card"><h2>إضافة صورة للسلايدر</h2><form method="post" action="{{ route('admin.sliders.store') }}">@csrf<div class="row"><input name="title" placeholder="العنوان"><input name="image_url" placeholder="رابط الصورة"><input name="link_url" placeholder="رابط اختياري"><input name="sort_order" type="number" value="0"><button>إضافة</button></div></form></div>
<div class="card"><table><tr><th>العنوان</th><th>الصورة</th><th>الترتيب</th><th>الحالة</th><th></th></tr>@foreach($sliders as $s)<tr><td>{{ $s->title }}</td><td class="small">{{ $s->image_url }}</td><td>{{ $s->sort_order }}</td><td>{{ $s->is_active ? 'مفعل':'متوقف' }}</td><td><form class="inline" method="post" action="{{ route('admin.sliders.toggle',$s) }}">@csrf<button>تبديل</button></form><form class="inline" method="post" action="{{ route('admin.sliders.destroy',$s) }}">@csrf @method('DELETE')<button class="red">حذف</button></form></td></tr>@endforeach</table></div>
@endsection
