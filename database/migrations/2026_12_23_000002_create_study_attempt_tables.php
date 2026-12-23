<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_lesson_id')->constrained('study_lessons')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('mode', 20);
            $table->unsignedSmallInteger('score');
            $table->unsignedSmallInteger('total');
            $table->boolean('passed')->default(false);
            $table->timestamp('submitted_at');
            $table->timestamps();

            $table->index(['user_id', 'mode', 'study_lesson_id']);
        });

        Schema::create('study_attempt_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_attempt_id')->constrained('study_attempts')->cascadeOnDelete();
            $table->uuid('product_detail_id');
            $table->unsignedSmallInteger('position');
            $table->string('selected_reading')->nullable();
            $table->string('correct_reading');
            $table->boolean('is_correct')->default(false);
            $table->timestamps();

            $table->foreign('product_detail_id')->references('id')->on('product_details')->cascadeOnDelete();
            $table->unique(['study_attempt_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_attempt_answers');
        Schema::dropIfExists('study_attempts');
    }
};
