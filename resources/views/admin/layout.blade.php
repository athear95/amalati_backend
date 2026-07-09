<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'لوحة التحكم')</title>
    <style>
        *{box-sizing:border-box} body{margin:0;font-family:Tahoma,Arial;background:#f5f7fb;color:#0f172a}
        a{text-decoration:none;color:inherit}.top{background:#07111f;color:#fff;padding:16px 22px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:5}
        .brand{font-weight:800;font-size:20px;color:#f5c044}.wrap{display:flex;min-height:calc(100vh - 60px)}
        .side{width:270px;background:#0f172a;color:#cbd5e1;padding:18px;overflow:auto}.side a{display:block;padding:11px 14px;border-radius:12px;margin-bottom:7px}.side a:hover{background:#172554;color:#fff}
        .main{flex:1;padding:22px}.card{background:white;border-radius:18px;padding:18px;box-shadow:0 12px 35px rgba(15,23,42,.08);margin-bottom:18px;border:1px solid #e5e7eb}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px}.stat{background:linear-gradient(135deg,#07111f,#13213a);color:white;border-radius:18px;padding:18px}.stat b{display:block;font-size:28px;margin-top:8px;color:#f5c044}
        table{width:100%;border-collapse:collapse;background:#fff;border-radius:14px;overflow:hidden} th,td{padding:12px;border-bottom:1px solid #eef2f7;text-align:right;vertical-align:top} th{background:#f8fafc;color:#475569}
        input,select,textarea{width:100%;padding:11px;border:1px solid #d8dee9;border-radius:11px;background:#fff}button,.btn{border:0;border-radius:11px;padding:10px 14px;background:#0f172a;color:#fff;cursor:pointer;display:inline-block}.btn.gold,button.gold{background:#c58b13}.btn.red,button.red{background:#b91c1c}.btn.green,button.green{background:#15803d}.btn.gray,button.gray{background:#475569}
        .row{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px}.alert{padding:12px;border-radius:12px;margin-bottom:12px}.ok{background:#dcfce7;color:#166534}.err{background:#fee2e2;color:#991b1b}.muted{color:#64748b}.inline{display:inline-block}.small{font-size:12px}.badge{display:inline-block;padding:5px 10px;border-radius:30px;background:#e2e8f0;color:#334155;font-size:12px}.badge.ok{background:#dcfce7;color:#166534}.badge.warn{background:#fef3c7;color:#92400e}.badge.red{background:#fee2e2;color:#991b1b}
        .actions{display:flex;gap:6px;flex-wrap:wrap}.message{border-radius:14px;padding:12px;margin-bottom:10px;max-width:760px}.message.user{background:#eff6ff}.message.admin{background:#fff7ed;margin-right:auto}
        @media(max-width:900px){.wrap{display:block}.side{width:100%;display:grid;grid-template-columns:repeat(2,1fr);gap:8px}.side a{margin:0}.main{padding:14px}}
    </style>
</head>
<body>
<div class="top">
    <div class="brand">AH SoftTech - عملاتي</div>
    <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="gold">تسجيل الخروج</button></form>
</div>
<div class="wrap">
    <aside class="side">
        <a href="{{ route('admin.dashboard') }}">الرئيسية</a>
        <a href="{{ route('admin.reports.index') }}">التقارير والتصدير</a>
        <a href="{{ route('admin.audit_logs.index') }}">سجل الإدارة</a>
        <a href="{{ route('admin.api_docs.index') }}">دليل API</a>
        <a href="{{ route('admin.users.index') }}">المستخدمون</a>
        <a href="{{ route('admin.counter_levels.index') }}">العدادات</a>
        <a href="{{ route('admin.withdrawals.index') }}">السحوبات</a>
        <a href="{{ route('admin.transfers.index') }}">تحويلات النقاط</a>
        <a href="{{ route('admin.referrals.index') }}">الإحالات</a>
        <a href="{{ route('admin.multipliers.index') }}">المضاعفات</a>
        <a href="{{ route('admin.devices.index') }}">الأجهزة</a>
        <a href="{{ route('admin.products.index') }}">المنتجات</a>
        <a href="{{ route('admin.product_orders.index') }}">طلبات المتجر</a>
        <a href="{{ route('admin.wheel.index') }}">عجلة الحظ</a>
        <a href="{{ route('admin.statuses.index') }}">الحالات</a>
        <a href="{{ route('admin.agents.index') }}">الوكلاء</a>
        <a href="{{ route('admin.support.index') }}">دردشة الدعم</a>
        <a href="{{ route('admin.notifications.index') }}">الإشعارات</a>
        <a href="{{ route('admin.sliders.index') }}">السلايدر</a>
        <a href="{{ route('admin.settings.index') }}">الإعدادات</a>
    </aside>
    <main class="main">
        @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert err">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
