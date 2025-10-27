<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('world_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->text('story_intro')->nullable();
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('easy');
            $table->integer('order')->default(0);
            $table->integer('max_score')->default(100);
            $table->integer('max_xp')->default(50);
            $table->integer('time_limit')->default(300); // in seconds
            $table->boolean('is_active')->default(true);
            $table->foreignId('unlock_after_level_id')->nullable()->constrained('levels')->nullOnDelete();
            $table->timestamps();

            $table->index(['world_id', 'order']);
            $table->index('difficulty');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('levels');
    }
};
