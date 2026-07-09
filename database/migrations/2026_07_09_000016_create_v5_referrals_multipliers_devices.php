<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('referred_user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('invite_code_used', 30)->nullable()->index();
            $table->integer('referrer_points')->default(0);
            $table->integer('new_user_points')->default(0);
            $table->string('status')->default('completed')->index();
            $table->timestamp('rewarded_at')->nullable();
            $table->timestamps();
        });

        Schema::create('multipliers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('counter')->index(); // counter / referral / general
            $table->decimal('multiplier', 8, 2)->default(2);
            $table->unsignedInteger('duration_hours')->default(24);
            $table->unsignedInteger('cost_points')->default(1000);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('user_multipliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('multiplier_id')->nullable()->constrained('multipliers')->nullOnDelete();
            $table->string('type')->default('counter')->index();
            $table->decimal('multiplier', 8, 2)->default(2);
            $table->unsignedInteger('cost_points')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable()->index();
            $table->string('status')->default('active')->index(); // active / expired / cancelled
            $table->timestamps();
        });

        Schema::create('user_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('device_id')->index();
            $table->string('device_name')->nullable();
            $table->string('platform')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->boolean('is_blocked')->default(false)->index();
            $table->timestamps();
            $table->unique(['user_id', 'device_id']);
        });

        Schema::create('fcm_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('device_id')->nullable()->index();
            $table->text('token');
            $table->string('platform')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });
        DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS fcm_tokens_token_unique ON fcm_tokens (md5(token))');
    }

    public function down(): void
    {
        Schema::dropIfExists('fcm_tokens');
        Schema::dropIfExists('user_devices');
        Schema::dropIfExists('user_multipliers');
        Schema::dropIfExists('multipliers');
        Schema::dropIfExists('referrals');
    }
};
