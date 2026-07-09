<?php

use App\Models\AppSetting;
use App\Models\Multiplier;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up(): void
    {
        $settings = [
            ['referrals_enabled', '1', 'boolean', 'تفعيل نظام الدعوات'],
            ['multipliers_enabled', '1', 'boolean', 'تفعيل نظام المضاعفات'],
            ['max_accounts_per_device', '3', 'integer', 'أعلى عدد حسابات مسموح لنفس الجهاز'],
            ['fcm_enabled', '0', 'boolean', 'تفعيل Firebase لاحقاً'],
            ['daily_transfer_limit_points', '50000', 'integer', 'حد التحويل اليومي بالنقاط'],
            ['daily_withdrawal_limit_points', '100000', 'integer', 'حد السحب اليومي بالنقاط'],
        ];

        foreach ($settings as [$key, $value, $type, $label]) {
            AppSetting::updateOrCreate(['key' => $key], compact('value', 'type', 'label'));
        }

        $plans = [
            ['مضاعفة العداد ليوم واحد', 'counter', 2, 24, 1000, 'يضاعف ربح العداد لمدة 24 ساعة.', true, 1],
            ['مضاعفة العداد لأسبوع', 'counter', 2, 168, 5000, 'يضاعف ربح العداد لمدة 7 أيام.', true, 2],
            ['مضاعفة العداد 3x ليوم', 'counter', 3, 24, 2500, 'يضاعف ربح العداد ثلاث مرات لمدة يوم.', true, 3],
        ];

        foreach ($plans as [$name, $type, $multiplier, $hours, $cost, $description, $active, $sort]) {
            Multiplier::updateOrCreate(
                ['name' => $name, 'type' => $type],
                [
                    'multiplier' => $multiplier,
                    'duration_hours' => $hours,
                    'cost_points' => $cost,
                    'description' => $description,
                    'is_active' => $active,
                    'sort_order' => $sort,
                ]
            );
        }
    }

    public function down(): void
    {
        // Keep data for safety.
    }
};
