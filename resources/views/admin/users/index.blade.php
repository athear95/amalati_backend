@extends('admin.layout')
@section('title','المستخدمون')
@section('content')
<div class="card"><h2>إدارة المستخدمين</h2><form><div class="row"><input name="q" value="{{ $q }}" placeholder="بحث بالاسم أو الهاتف أو كود الدعوة"><button>بحث</button></div></form></div>
<div class="card"><table><tr><th>#</th><th>الاسم</th><th>الهاتف</th><th>النقاط</th><th>الحالة</th><th></th></tr>@foreach($users as $u)<tr><td>{{ $u->id }}</td><td>{{ $u->name }}</td><td>{{ $u->phone }}</td><td>{{ $u->points_balance }}</td><td>{{ $u->account_status }}</td><td><a class="btn" href="{{ route('admin.users.show',$u) }}">تفاصيل</a></td></tr>@endforeach</table><br>{{ $users->links() }}</div>
@endsection
