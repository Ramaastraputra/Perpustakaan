<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('xp')->default(0);
            $table->unsignedInteger('stars')->default(0);
        });

        // Riwayat XP & bintang
        Schema::create('reward_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->integer('xp')->default(0);
            $table->integer('stars')->default(0);
            $table->timestamps();
        });

        // Lencana yang sudah diraih
        Schema::create('user_badges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('badge_key');
            $table->timestamp('unlocked_at');
            $table->unique(['user_id', 'badge_key']);
        });

        // Klaim misi harian
        Schema::create('mission_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('mission_key');
            $table->date('claimed_on');
            $table->timestamps();
            $table->unique(['user_id', 'mission_key', 'claimed_on']);
        });

        // Hadiah yang bisa ditukar dengan bintang
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->unsignedInteger('cost');
            $table->unsignedInteger('stock')->default(0);
            $table->string('icon')->default('redeem');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rewards');
        Schema::dropIfExists('mission_claims');
        Schema::dropIfExists('user_badges');
        Schema::dropIfExists('reward_logs');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['xp', 'stars']);
        });
    }
};
