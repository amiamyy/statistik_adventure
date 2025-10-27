<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->foreignId('world_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('requirement_type', ['xp', 'complete_world', 'complete_level', 'streak', 'score'])->default('xp');
            $table->integer('requirement_value')->default(0);
            $table->timestamps();

            $table->index(['requirement_type', 'requirement_value']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('badges');
    }
};
