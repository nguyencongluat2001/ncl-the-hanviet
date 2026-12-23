<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_lessons', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('lesson_number')->unique();
            $table->string('title');
            $table->timestamps();
        });

        Schema::create('study_lesson_words', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_lesson_id')->constrained('study_lessons')->cascadeOnDelete();
            $table->uuid('product_detail_id');
            $table->unsignedSmallInteger('position');
            $table->timestamps();

            $table->foreign('product_detail_id')->references('id')->on('product_details')->cascadeOnDelete();
            $table->unique(['study_lesson_id', 'position']);
            $table->unique('product_detail_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_lesson_words');
        Schema::dropIfExists('study_lessons');
    }
};
