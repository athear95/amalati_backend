<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ApiDocController extends Controller
{
    public function index()
    {
        $groups = [
            'الحساب' => [
                ['POST', '/api/v1/auth/register', 'إنشاء حساب مستخدم جديد'],
                ['POST', '/api/v1/auth/login', 'تسجيل الدخول وإرجاع token'],
                ['GET', '/api/v1/me', 'بيانات المستخدم الحالي'],
                ['POST', '/api/v1/auth/logout', 'تسجيل الخروج'],
                ['POST', '/api/v1/auth/fcm-token', 'تحديث رمز Firebase'],
            ],
            'الملف الشخصي' => [
                ['GET', '/api/v1/profile', 'جلب الملف الشخصي'],
                ['POST', '/api/v1/profile/update', 'تحديث البيانات الشخصية'],
                ['POST', '/api/v1/profile/change-password', 'تغيير كلمة المرور'],
                ['POST', '/api/v1/profile/delete-account', 'حذف الحساب من داخل التطبيق'],
                ['GET', '/api/v1/legal/pages', 'من نحن، الشروط، الخصوصية، حذف الحساب وروابط التواصل'],
            ],
            'الرئيسية والعداد' => [
                ['GET', '/api/v1/home', 'بيانات الصفحة الرئيسية'],
                ['GET', '/api/v1/counter/levels', 'مستويات العداد'],
                ['POST', '/api/v1/counter/start', 'تشغيل العداد'],
                ['POST', '/api/v1/counter/claim', 'استلام نقاط العداد'],
                ['POST', '/api/v1/counter/upgrade', 'ترقية العداد'],
            ],
            'النقاط والخدمات' => [
                ['GET', '/api/v1/wallet/transactions', 'سجل النقاط'],
                ['GET', '/api/v1/withdrawals', 'طلبات السحب'],
                ['POST', '/api/v1/withdrawals', 'إنشاء طلب سحب'],
                ['GET', '/api/v1/transfers', 'سجل التحويلات'],
                ['POST', '/api/v1/transfers', 'تحويل نقاط'],
                ['GET', '/api/v1/wheel/prizes', 'جوائز عجلة الحظ'],
                ['POST', '/api/v1/wheel/spin', 'تشغيل عجلة الحظ'],
            ],
            'المحتوى والدعم' => [
                ['GET', '/api/v1/products', 'قائمة المنتجات'],
                ['POST', '/api/v1/products/{product}/order', 'طلب منتج'],
                ['GET', '/api/v1/statuses', 'الحالات والإعلانات'],
                ['GET', '/api/v1/agents', 'الوكلاء'],
                ['GET', '/api/v1/notifications', 'الإشعارات'],
                ['GET', '/api/v1/support/tickets', 'تذاكر الدعم'],
                ['POST', '/api/v1/support/tickets', 'فتح تذكرة دعم'],
            ],
        ];

        return view('admin.api_docs.index', compact('groups'));
    }
}
