<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained()->cascadeOnDelete();
            $table->text('question_text');
            $table->string('question_image')->nullable();
            $table->enum('type', ['multiple_choice', 'true_false', 'drag_drop', 'matching'])->default('multiple_choice');
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('easy');
            $table->integer('score')->default(10);
            $table->integer('xp')->default(5);
            $table->integer('time_limit')->default(60); // per question in seconds
            $table->text('hint_text')->nullable();
            $table->integer('hint_cost')->default(5); // XP cost for hint
            $table->text('explanation')->nullable(); // shown after answer
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['level_id', 'order']);
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
