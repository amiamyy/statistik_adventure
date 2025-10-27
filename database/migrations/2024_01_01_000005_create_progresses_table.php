<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('world_id')->constrained()->cascadeOnDelete();
            $table->foreignId('level_id')->constrained()->cascadeOnDelete();
            $table->integer('score')->default(0);
            $table->integer('xp_earned')->default(0);
            $table->tinyInteger('stars')->default(0); // 0-3
            $table->integer('time_spent')->default(0); // in seconds
            $table->boolean('completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'level_id']);
            $table->index(['user_id', 'world_id']);
            $table->index('completed');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress');
    }
};
