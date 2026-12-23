<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL may have applied part of an ALTER TABLE before a prior attempt failed.
        foreach (['product_detail_id', 'study_lesson_id'] as $column) {
            $foreignKeys = DB::select(
                'SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL',
                ['study_lesson_words', $column]
            );
            foreach ($foreignKeys as $foreignKey) {
                DB::statement('ALTER TABLE `study_lesson_words` DROP FOREIGN KEY `' . $foreignKey->CONSTRAINT_NAME . '`');
            }
        }

        $indexes = collect(DB::select('SHOW INDEX FROM `study_lesson_words`'))->pluck('Key_name')->unique();
        foreach (['study_lesson_words_product_detail_id_unique', 'study_lesson_words_study_lesson_id_position_unique'] as $index) {
            if ($indexes->contains($index)) {
                DB::statement('ALTER TABLE `study_lesson_words` DROP INDEX `' . $index . '`');
            }
        }

        if (!Schema::hasColumn('study_lesson_words', 'mode')) {
            DB::statement("ALTER TABLE `study_lesson_words` ADD `mode` VARCHAR(20) NOT NULL DEFAULT 'han_viet' AFTER `study_lesson_id`");
        }

        $indexes = collect(DB::select('SHOW INDEX FROM `study_lesson_words`'))->pluck('Key_name')->unique();
        if (!$indexes->contains('study_lesson_mode_position_unique')) {
            DB::statement('ALTER TABLE `study_lesson_words` ADD UNIQUE `study_lesson_mode_position_unique` (`study_lesson_id`, `mode`, `position`)');
        }
        if (!$indexes->contains('study_lesson_mode_word_unique')) {
            DB::statement('ALTER TABLE `study_lesson_words` ADD UNIQUE `study_lesson_mode_word_unique` (`mode`, `product_detail_id`)');
        }
        if (!$indexes->contains('study_lesson_product_detail_index')) {
            DB::statement('ALTER TABLE `study_lesson_words` ADD INDEX `study_lesson_product_detail_index` (`product_detail_id`)');
        }

        $foreignKeys = DB::select(
            'SELECT COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL',
            ['study_lesson_words']
        );
        $foreignColumns = collect($foreignKeys)->pluck('COLUMN_NAME');
        if (!$foreignColumns->contains('product_detail_id')) {
            DB::statement('ALTER TABLE `study_lesson_words` ADD CONSTRAINT `study_lesson_words_product_detail_id_foreign` FOREIGN KEY (`product_detail_id`) REFERENCES `product_details` (`id`) ON DELETE CASCADE');
        }
        if (!$foreignColumns->contains('study_lesson_id')) {
            DB::statement('ALTER TABLE `study_lesson_words` ADD CONSTRAINT `study_lesson_words_study_lesson_id_foreign` FOREIGN KEY (`study_lesson_id`) REFERENCES `study_lessons` (`id`) ON DELETE CASCADE');
        }
    }

    public function down(): void
    {
        foreach (['product_detail_id', 'study_lesson_id'] as $column) {
            $foreignKeys = DB::select(
                'SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL',
                ['study_lesson_words', $column]
            );
            foreach ($foreignKeys as $foreignKey) {
                DB::statement('ALTER TABLE `study_lesson_words` DROP FOREIGN KEY `' . $foreignKey->CONSTRAINT_NAME . '`');
            }
        }

        foreach (['study_lesson_mode_position_unique', 'study_lesson_mode_word_unique', 'study_lesson_product_detail_index'] as $index) {
            $indexes = collect(DB::select('SHOW INDEX FROM `study_lesson_words`'))->pluck('Key_name')->unique();
            if ($indexes->contains($index)) {
                DB::statement('ALTER TABLE `study_lesson_words` DROP INDEX `' . $index . '`');
            }
        }

        if (Schema::hasColumn('study_lesson_words', 'mode')) {
            DB::statement('ALTER TABLE `study_lesson_words` DROP COLUMN `mode`');
        }
        DB::statement('ALTER TABLE `study_lesson_words` ADD UNIQUE `study_lesson_words_study_lesson_id_position_unique` (`study_lesson_id`, `position`)');
        DB::statement('ALTER TABLE `study_lesson_words` ADD UNIQUE `study_lesson_words_product_detail_id_unique` (`product_detail_id`)');
        DB::statement('ALTER TABLE `study_lesson_words` ADD CONSTRAINT `study_lesson_words_product_detail_id_foreign` FOREIGN KEY (`product_detail_id`) REFERENCES `product_details` (`id`) ON DELETE CASCADE');
        DB::statement('ALTER TABLE `study_lesson_words` ADD CONSTRAINT `study_lesson_words_study_lesson_id_foreign` FOREIGN KEY (`study_lesson_id`) REFERENCES `study_lessons` (`id`) ON DELETE CASCADE');
    }
};
