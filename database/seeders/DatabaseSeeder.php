<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\CounterLevel;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'مدير النظام',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'account_status' => 'active',
            ]
        );

        $levels = [
            [1, 'المستوى الأول', 100, 24, 0, true],
            [2, 'المستوى الثاني', 150, 24, 5000, true],
            [3, 'المستوى الثالث', 250, 24, 12000, true],
            [4, 'المستوى الرابع', 500, 24, 25000, true],
        ];

        foreach ($levels as [$level, $name, $reward, $hours, $cost, $active]) {
            CounterLevel::updateOrCreate(
                ['level' => $level],
                [
                    'name' => $name,
                    'reward_points' => $reward,
                    'duration_hours' => $hours,
                    'upgrade_cost_points' => $cost,
                    'is_active' => $active,
                ]
            );
        }

        $settings = [
            ['app_name', 'عملاتي', 'string', 'اسم النظام'],
            ['counter_default_points', '100', 'integer', 'نقاط العداد الافتراضية'],
            ['counter_duration_hours', '24', 'integer', 'مدة العداد بالساعات'],
            ['point_value_money', '1', 'float', 'قيمة النقطة بالدينار'],
            ['currency_label', 'دينار', 'string', 'اسم العملة'],
            ['min_withdraw_points', '1000', 'integer', 'الحد الأدنى للسحب'],
            ['referral_points', '100', 'integer', 'نقاط الدعوة'],
            ['new_user_points', '0', 'integer', 'نقاط المستخدم الجديد'],
            ['one_device_login', '0', 'boolean', 'منع فتح الحساب من أكثر من جهاز'],
        ];

        foreach ($settings as [$key, $value, $type, $label]) {
            AppSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => $type, 'label' => $label]
            );
        }

        ProductCategory::updateOrCreate(['name' => 'منتجات عامة'], ['is_active' => true]);
    }
}
