<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>تسجيل دخول الإدارة</title>
<style>
body{margin:0;min-height:100vh;display:grid;place-items:center;background:radial-gradient(circle at 20% 20%,#26344a,#07111f 55%);font-family:Tahoma,Arial;color:#fff}.box{width:min(440px,92vw);background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:24px;padding:28px;box-shadow:0 25px 80px rgba(0,0,0,.35)}h1{margin-top:0;color:#f5c044}input{width:100%;padding:14px;border:0;border-radius:14px;margin:8px 0 14px}button{width:100%;padding:14px;border:0;border-radius:14px;background:#f5c044;color:#07111f;font-weight:bold}.err{background:#fee2e2;color:#991b1b;padding:10px;border-radius:12px;margin-bottom:10px}
</style>
</head>
<body>
<form class="box" method="post" action="{{ route('admin.login.submit') }}">
@csrf
<h1>لوحة تحكم عملاتي</h1>
<p>AH SoftTech</p>
@if($errors->any())<div class="err">{{ $errors->first() }}</div>@endif
<label>اسم المستخدم</label><input name="username" value="{{ old('username') }}" required autofocus>
<label>كلمة المرور</label><input name="password" type="password" required>
<button>دخول</button>
</form>
</body>
</html>
