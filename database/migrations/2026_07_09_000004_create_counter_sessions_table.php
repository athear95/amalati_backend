<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('counter_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('counter_level_id')->nullable()->constrained('counter_levels')->nullOnDelete();
            $table->timestamp('started_at');
            $table->timestamp('ends_at');
            $table->timestamp('claimed_at')->nullable();
            $table->unsignedInteger('reward_points');
            $table->string('status')->default('running')->index();
            $table->timestamps();
            $table->index(['user_id', 'status']);
            $table->index(['ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('counter_sessions');
    }
};
