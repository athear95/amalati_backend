<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $now = now();
        $settings = [
            ['transfers_enabled', '1', 'boolean', 'تفعيل تحويل النقاط'],
            ['transfer_min_points', '100', 'integer', 'أقل تحويل نقاط'],
            ['transfer_max_points', '50000', 'integer', 'أعلى تحويل نقاط'],
            ['transfer_fee_points', '0', 'integer', 'رسوم تحويل النقاط'],
            ['wheel_enabled', '1', 'boolean', 'تفعيل عجلة الحظ'],
            ['wheel_daily_free_spins', '1', 'integer', 'المحاولات المجانية اليومية'],
            ['wheel_extra_spin_cost', '100', 'integer', 'سعر المحاولة الإضافية'],
            ['chat_enabled', '1', 'boolean', 'تفعيل دردشة الدعم'],
            ['statuses_enabled', '1', 'boolean', 'تفعيل الحالات'],
        ];

        foreach ($settings as [$key, $value, $type, $label]) {
            DB::table('app_settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'type' => $type, 'label' => $label, 'updated_at' => $now, 'created_at' => $now]
            );
        }

        DB::table('wheel_prizes')->updateOrInsert(
            ['name' => '100 نقطة'],
            ['points' => 100, 'weight' => 40, 'is_empty' => false, 'is_active' => true, 'sort_order' => 1, 'updated_at' => $now, 'created_at' => $now]
        );
        DB::table('wheel_prizes')->updateOrInsert(
            ['name' => '50 نقطة'],
            ['points' => 50, 'weight' => 50, 'is_empty' => false, 'is_active' => true, 'sort_order' => 2, 'updated_at' => $now, 'created_at' => $now]
        );
        DB::table('wheel_prizes')->updateOrInsert(
            ['name' => 'حظ أوفر'],
            ['points' => 0, 'weight' => 80, 'is_empty' => true, 'is_active' => true, 'sort_order' => 3, 'updated_at' => $now, 'created_at' => $now]
        );
    }

    public function down(): void
    {
        DB::table('app_settings')->whereIn('key', [
            'transfers_enabled', 'transfer_min_points', 'transfer_max_points', 'transfer_fee_points',
            'wheel_enabled', 'wheel_daily_free_spins', 'wheel_extra_spin_cost', 'chat_enabled', 'statuses_enabled',
        ])->delete();
    }
};
