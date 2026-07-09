@extends('admin.layout')
@section('title','دليل API')
@section('content')
<div class="card">
    <h2>دليل API لنظام عملاتي</h2>
    <p class="muted">هذا الدليل يساعدك عند ربط تطبيق Flutter. كل المسارات المحمية تحتاج الهيدر:</p>
    <pre style="direction:ltr;background:#0f172a;color:#e2e8f0;padding:12px;border-radius:12px;overflow:auto">Authorization: Bearer USER_TOKEN
Accept: application/json</pre>
</div>

@foreach($groups as $group => $routes)
    <div class="card">
        <h3>{{ $group }}</h3>
        <table>
            <tr><th>Method</th><th>المسار</th><th>الوظيفة</th></tr>
            @foreach($routes as $r)
                <tr>
                    <td><span class="badge">{{ $r[0] }}</span></td>
                    <td style="direction:ltr;text-align:left"><code>{{ $r[1] }}</code></td>
                    <td>{{ $r[2] }}</td>
                </tr>
            @endforeach
        </table>
    </div>
@endforeach
@endsection
