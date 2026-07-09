<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable()->unique();
            $table->string('username')->nullable()->unique();
            $table->string('password');
            $table->string('role')->default('user')->index();
            $table->string('account_status')->default('active')->index();
            $table->string('avatar')->nullable();
            $table->string('invite_code', 30)->nullable()->unique();
            $table->foreignId('referred_by')->nullable()->constrained('users')->nullOnDelete();
            $table->bigInteger('points_balance')->default(0);
            $table->unsignedSmallInteger('current_counter_level')->default(1);
            $table->string('last_device_id')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
