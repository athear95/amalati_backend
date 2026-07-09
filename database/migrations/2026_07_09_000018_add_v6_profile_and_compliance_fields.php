<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'email')) {
                $table->string('email')->nullable()->unique()->after('phone');
            }
            if (!Schema::hasColumn('users', 'gender')) {
                $table->string('gender', 20)->nullable()->after('avatar');
            }
            if (!Schema::hasColumn('users', 'birthdate')) {
                $table->date('birthdate')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('users', 'governorate')) {
                $table->string('governorate')->nullable()->after('birthdate');
            }
            if (!Schema::hasColumn('users', 'area')) {
                $table->string('area')->nullable()->after('governorate');
            }
            if (!Schema::hasColumn('users', 'deleted_at')) {
                $table->timestamp('deleted_at')->nullable()->after('last_device_id');
            }
            if (!Schema::hasColumn('users', 'delete_reason')) {
                $table->text('delete_reason')->nullable()->after('deleted_at');
            }
        });

        $settings = [
            ['key' => 'about_app', 'value' => 'عملاتي تطبيق ترفيهي قائم على النقاط والعداد اليومي والمتجر الداخلي والسحوبات.', 'type' => 'textarea', 'label' => 'من نحن'],
            ['key' => 'terms_text', 'value' => 'باستخدامك لتطبيق عملاتي فإنك توافق على شروط الاستخدام وسياسات النقاط والسحب والتحويلات كما تحددها الإدارة.', 'type' => 'textarea', 'label' => 'شروط الاستخدام'],
            ['key' => 'privacy_text', 'value' => 'نحافظ على بيانات المستخدمين ولا نشاركها مع أطراف غير مصرح بها، وتستخدم البيانات لتشغيل الحساب والنقاط والخدمات داخل التطبيق.', 'type' => 'textarea', 'label' => 'سياسة الخصوصية'],
            ['key' => 'delete_account_text', 'value' => 'يمكن حذف الحساب من داخل التطبيق عبر الملف الشخصي ثم حذف الحساب. بعد الحذف يتم تعطيل الدخول وإلغاء رموز الوصول.', 'type' => 'textarea', 'label' => 'تعليمات حذف الحساب'],
            ['key' => 'support_whatsapp', 'value' => '', 'type' => 'string', 'label' => 'رقم واتساب الدعم'],
            ['key' => 'facebook_url', 'value' => '', 'type' => 'string', 'label' => 'رابط فيسبوك'],
            ['key' => 'instagram_url', 'value' => '', 'type' => 'string', 'label' => 'رابط انستغرام'],
            ['key' => 'website_url', 'value' => '', 'type' => 'string', 'label' => 'رابط الموقع'],
            ['key' => 'maintenance_mode', 'value' => '0', 'type' => 'boolean', 'label' => 'وضع الصيانة'],
            ['key' => 'maintenance_message', 'value' => 'التطبيق تحت الصيانة حالياً، يرجى المحاولة لاحقاً.', 'type' => 'textarea', 'label' => 'رسالة الصيانة'],
        ];

        foreach ($settings as $setting) {
            DB::table('app_settings')->updateOrInsert(
                ['key' => $setting['key']],
                array_merge($setting, ['updated_at' => now(), 'created_at' => now()])
            );
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['delete_reason', 'deleted_at', 'area', 'governorate', 'birthdate', 'gender', 'email'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
