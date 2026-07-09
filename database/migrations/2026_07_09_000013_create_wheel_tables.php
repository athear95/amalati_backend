<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('wheel_prizes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('points')->default(0);
            $table->unsignedInteger('weight')->default(1);
            $table->boolean('is_empty')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('wheel_spins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('wheel_prize_id')->nullable()->constrained('wheel_prizes')->nullOnDelete();
            $table->unsignedBigInteger('points_won')->default(0);
            $table->unsignedBigInteger('cost_points')->default(0);
            $table->string('result_text')->nullable();
            $table->timestamp('spun_at')->useCurrent();
            $table->timestamps();

            $table->index(['user_id', 'spun_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wheel_spins');
        Schema::dropIfExists('wheel_prizes');
    }
};
