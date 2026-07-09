@extends('admin.layout')
@section('title','العدادات')
@section('content')
<div class="card"><h2>مستويات العداد</h2><table><tr><th>المستوى</th><th>الاسم</th><th>النقاط</th><th>المدة</th><th>سعر الترقية</th><th>نشط</th><th></th></tr>@foreach($levels as $level)<tr><form method="post" action="{{ route('admin.counter_levels.update',$level) }}">@csrf<td>{{ $level->level }}</td><td><input name="name" value="{{ $level->name }}"></td><td><input name="reward_points" type="number" value="{{ $level->reward_points }}"></td><td><input name="duration_hours" type="number" value="{{ $level->duration_hours }}"></td><td><input name="upgrade_cost_points" type="number" value="{{ $level->upgrade_cost_points }}"></td><td><input style="width:auto" type="checkbox" name="is_active" value="1" @checked($level->is_active)></td><td><button>حفظ</button></td></form></tr>@endforeach</table></div>
@endsection
