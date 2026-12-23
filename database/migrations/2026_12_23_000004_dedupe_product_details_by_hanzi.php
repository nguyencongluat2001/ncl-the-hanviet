<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $normalize = static fn ($value) => mb_strtolower(
            preg_replace('/\s+/u', '', trim((string) $value)),
            'UTF-8'
        );

        $groups = DB::table('product_details')
            ->whereNotNull('name_chu_han')
            ->where('name_chu_han', '<>', '')
            ->get(['id', 'name_chu_han', 'name_han_viet', 'name_quan_hoa', 'occurrence_count', 'sort_order', 'created_at'])
            ->groupBy(fn ($detail) => $normalize($detail->name_chu_han))
            ->filter(fn ($group, $key) => $key !== '' && $group->count() > 1);

        DB::transaction(function () use ($groups) {
            $affectedAttemptIds = [];

            foreach ($groups as $group) {
                $ordered = $group->sort(function ($left, $right) {
                    $byCount = (int) $right->occurrence_count <=> (int) $left->occurrence_count;
                    if ($byCount !== 0) return $byCount;
                    $byOrder = (int) ($left->sort_order ?? PHP_INT_MAX) <=> (int) ($right->sort_order ?? PHP_INT_MAX);
                    if ($byOrder !== 0) return $byOrder;
                    $byCreatedAt = strcmp((string) $left->created_at, (string) $right->created_at);
                    return $byCreatedAt !== 0 ? $byCreatedAt : strcmp((string) $left->id, (string) $right->id);
                })->values();

                $keeper = $ordered->first();
                $duplicateIds = $ordered->slice(1)->pluck('id')->all();

                // Rebuild lesson assignments from the deduplicated dictionary on next visit.
                DB::table('study_lesson_words')->whereIn('product_detail_id', $duplicateIds)->delete();

                // Preserve submitted answer history while pointing it at the kept dictionary entry.
                $answers = DB::table('study_attempt_answers')
                    ->join('study_attempts', 'study_attempts.id', '=', 'study_attempt_answers.study_attempt_id')
                    ->whereIn('study_attempt_answers.product_detail_id', $duplicateIds)
                    ->get([
                        'study_attempt_answers.id',
                        'study_attempt_answers.study_attempt_id',
                        'study_attempt_answers.selected_reading',
                        'study_attempts.mode',
                    ]);
                foreach ($answers as $answer) {
                    $correctReading = $answer->mode === 'quan_hoa'
                        ? $keeper->name_quan_hoa
                        : $keeper->name_han_viet;
                    $isCorrect = (string) $answer->selected_reading === (string) $correctReading;
                    DB::table('study_attempt_answers')->where('id', $answer->id)->update([
                        'product_detail_id' => $keeper->id,
                        'correct_reading' => $correctReading ?? '',
                        'is_correct' => $isCorrect,
                    ]);
                    $affectedAttemptIds[] = $answer->study_attempt_id;
                }

                DB::table('product_details')->whereIn('id', $duplicateIds)->delete();
            }

            foreach (array_unique($affectedAttemptIds) as $attemptId) {
                $attempt = DB::table('study_attempts')->where('id', $attemptId)->first();
                if (!$attempt) continue;
                $score = DB::table('study_attempt_answers')->where('study_attempt_id', $attemptId)->where('is_correct', true)->count();
                DB::table('study_attempts')->where('id', $attemptId)->update([
                    'score' => $score,
                    'passed' => $score === (int) $attempt->total,
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        throw new RuntimeException('Không thể khôi phục các bản ghi chữ Hán trùng đã xóa.');
    }
};
