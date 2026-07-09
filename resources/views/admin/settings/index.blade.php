@extends('admin.layout')
@section('title','الإعدادات')
@section('content')
@php
    $descriptions = [
        'app_name' => 'اسم النظام الذي يظهر في لوحة التحكم والتطبيق.',
        'counter_default_points' => 'عدد النقاط التي يحصل عليها المستخدم عند اكتمال العداد الافتراضي.',
        'counter_duration_hours' => 'مدة تشغيل العداد بالساعات، والقيمة الحالية تعني 24 ساعة.',
        'point_value_money' => 'قيمة النقطة الواحدة بالدينار أو حسب العملة المعتمدة.',
        'currency_label' => 'اسم العملة المعروضة للمستخدمين داخل التطبيق.',
        'min_withdraw_points' => 'أقل عدد نقاط يستطيع المستخدم طلب سحبه.',
        'referral_points' => 'عدد النقاط التي يحصل عليها صاحب الدعوة عند تسجيل مستخدم جديد.',
        'new_user_points' => 'نقاط ترحيبية يحصل عليها المستخدم الجديد عند التسجيل.',
        'one_device_login' => 'اكتب 1 لتفعيل منع فتح الحساب بأكثر من جهاز، أو 0 لإيقافه.',
        'referrals_enabled' => 'تفعيل أو تعطيل نظام كود الدعوة والإحالات.',
        'multipliers_enabled' => 'تفعيل أو تعطيل شراء مضاعفات ربح العداد.',
        'max_accounts_per_device' => 'أعلى عدد حسابات يمكن إنشاؤها من نفس الجهاز للحد من الحسابات الوهمية.',
        'fcm_enabled' => 'تفعيل ربط Firebase لاحقاً عند إضافة مفتاح السيرفر.',
        'daily_transfer_limit_points' => 'أعلى مجموع نقاط يمكن للمستخدم تحويلها في اليوم الواحد.',
        'daily_withdrawal_limit_points' => 'أعلى مجموع نقاط يمكن للمستخدم طلب سحبها في اليوم الواحد.',
        'transfers_enabled' => 'اكتب 1 لتفعيل تحويل النقاط بين المستخدمين، أو 0 لإيقافه.',
        'transfer_min_points' => 'أقل عدد نقاط مسموح تحويله بين المستخدمين.',
        'transfer_max_points' => 'أعلى عدد نقاط مسموح تحويله في العملية الواحدة.',
        'transfer_fee_points' => 'رسوم ثابتة بالنقاط تخصم من المرسل عند كل تحويل.',
        'wheel_enabled' => 'اكتب 1 لتفعيل عجلة الحظ، أو 0 لإيقافها.',
        'wheel_daily_free_spins' => 'عدد محاولات عجلة الحظ المجانية لكل مستخدم يومياً.',
        'wheel_extra_spin_cost' => 'سعر المحاولة الإضافية بالنقاط بعد انتهاء المجاني.',
        'chat_enabled' => 'اكتب 1 لتفعيل دردشة الدعم، أو 0 لإيقافها.',
        'statuses_enabled' => 'اكتب 1 لتفعيل الحالات والإعلانات، أو 0 لإيقافها.',
        'about_app' => 'نص من نحن الذي يظهر داخل التطبيق.',
        'terms_text' => 'شروط الاستخدام المعروضة للمستخدمين.',
        'privacy_text' => 'سياسة الخصوصية المعروضة داخل التطبيق.',
        'delete_account_text' => 'تعليمات حذف الحساب التي تظهر للمستخدم.',
        'support_whatsapp' => 'رقم واتساب الدعم بصيغة دولية أو محلية.',
        'facebook_url' => 'رابط صفحة فيسبوك الرسمية.',
        'instagram_url' => 'رابط حساب انستغرام الرسمي.',
        'website_url' => 'رابط الموقع الإلكتروني إن وجد.',
        'maintenance_mode' => 'اكتب 1 لإيقاف التطبيق مؤقتاً، أو 0 للتشغيل الطبيعي.',
        'maintenance_message' => 'الرسالة التي تظهر للمستخدم عند تفعيل وضع الصيانة.',
    ];

    $placeholders = [
        'app_name' => 'مثال: عملاتي',
        'counter_default_points' => 'مثال: 100',
        'counter_duration_hours' => 'مثال: 24',
        'point_value_money' => 'مثال: 1',
        'currency_label' => 'مثال: دينار',
        'min_withdraw_points' => 'مثال: 1000',
        'referral_points' => 'مثال: 100',
        'new_user_points' => 'مثال: 0',
        'one_device_login' => '0 أو 1',
        'referrals_enabled' => '0 أو 1',
        'multipliers_enabled' => '0 أو 1',
        'max_accounts_per_device' => 'مثال: 3',
        'fcm_enabled' => '0 أو 1',
        'daily_transfer_limit_points' => 'مثال: 50000',
        'daily_withdrawal_limit_points' => 'مثال: 100000',
        'transfers_enabled' => '0 أو 1',
        'transfer_min_points' => 'مثال: 100',
        'transfer_max_points' => 'مثال: 50000',
        'transfer_fee_points' => 'مثال: 0',
        'wheel_enabled' => '0 أو 1',
        'wheel_daily_free_spins' => 'مثال: 1',
        'wheel_extra_spin_cost' => 'مثال: 100',
        'chat_enabled' => '0 أو 1',
        'statuses_enabled' => '0 أو 1',
    ];
@endphp

<div class="card">
    <h2>إعدادات نظام عملاتي</h2>
    <p class="muted">من هنا تتحكم بالإعدادات الأساسية للنقاط، العداد، السحب، الدعوات، التحويل، عجلة الحظ، الدردشة والحالات.</p>
</div>

<div class="card">
    <form method="post" action="{{ route('admin.settings.update') }}">
        @csrf
        <div class="grid">
            @foreach($settings as $s)
                <div>
                    <label>{{ $s->label ?? 'إعداد' }}</label>
                    @if(($s->type ?? '') === 'textarea')
                        <textarea name="settings[{{ $s->key }}]" rows="4" placeholder="{{ $placeholders[$s->key] ?? 'اكتب القيمة هنا' }}">{{ $s->value }}</textarea>
                    @else
                        <input
                            name="settings[{{ $s->key }}]"
                            value="{{ $s->value }}"
                            placeholder="{{ $placeholders[$s->key] ?? 'اكتب القيمة هنا' }}"
                        >
                    @endif
                    <p class="small muted">{{ $descriptions[$s->key] ?? 'إعداد عام تابع للنظام.' }}</p>
                </div>
            @endforeach
        </div>
        <br>
        <button class="gold">حفظ الإعدادات</button>
    </form>
</div>
@endsection
