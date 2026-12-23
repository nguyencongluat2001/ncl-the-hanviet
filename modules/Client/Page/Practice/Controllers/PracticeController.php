<?php

namespace Modules\Client\Page\Practice\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\System\Dashboard\Product\Models\ProductDetailModel;

class PracticeController extends Controller
{
    private const MODES = ['han_viet' => 'name_han_viet', 'quan_hoa' => 'name_quan_hoa'];

    public function index(Request $request)
    {
        $wordsByMode = [];
        $idsByMode = [];
        foreach (self::MODES as $mode => $field) {
            $wordsByMode[$mode] = ProductDetailModel::query()
                ->whereNotNull('name_chu_han')->where('name_chu_han', '<>', '')
                ->whereNotNull($field)->where($field, '<>', '')
                ->select(['id', 'name_chu_han', 'name_han_viet', 'name_quan_hoa', 'occurrence_count'])
                ->orderByDesc('occurrence_count')
                ->orderBy('name_chu_han')
                ->get();
            $idsByMode[$mode] = $wordsByMode[$mode]->pluck('id')->all();
        }

        $needsSync = false;
        foreach (self::MODES as $mode => $field) {
            $storedIds = DB::table('study_lesson_words')
                ->join('study_lessons', 'study_lessons.id', '=', 'study_lesson_words.study_lesson_id')
                ->where('study_lesson_words.mode', $mode)
                ->orderBy('study_lessons.lesson_number')
                ->orderBy('study_lesson_words.position')
                ->pluck('study_lesson_words.product_detail_id')
                ->all();
            if ($storedIds !== $idsByMode[$mode]) {
                $needsSync = true;
                break;
            }
        }

        if ($needsSync) {
            DB::transaction(function () use ($wordsByMode) {
                DB::table('study_lesson_words')->delete();
                $now = now();

                foreach ($wordsByMode as $mode => $words) {
                    foreach ($words->chunk(20) as $index => $lessonWords) {
                        $lessonNumber = $index + 1;
                        $lessonId = DB::table('study_lessons')->where('lesson_number', $lessonNumber)->value('id');
                        if (!$lessonId) {
                            $lessonId = DB::table('study_lessons')->insertGetId([
                                'lesson_number' => $lessonNumber,
                                'title' => 'Bài ' . $lessonNumber,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]);
                        }

                        $rows = $lessonWords->values()->map(fn ($word, $position) => [
                            'study_lesson_id' => $lessonId,
                            'mode' => $mode,
                            'product_detail_id' => $word->id,
                            'position' => $position + 1,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ])->all();
                        DB::table('study_lesson_words')->insert($rows);
                    }
                }
            });
        }

        $assignedWords = DB::table('study_lesson_words')
            ->join('study_lessons', 'study_lessons.id', '=', 'study_lesson_words.study_lesson_id')
            ->join('product_details', 'product_details.id', '=', 'study_lesson_words.product_detail_id')
            ->select([
                'study_lessons.id as lesson_id',
                'study_lessons.lesson_number',
                'study_lesson_words.mode',
                'study_lesson_words.position',
                'product_details.id',
                'product_details.name_chu_han',
                'product_details.name_han_viet',
                'product_details.name_quan_hoa',
            ])
            ->orderBy('study_lessons.lesson_number')
            ->orderBy('study_lesson_words.position')
            ->get()
            ->groupBy('lesson_number');

        $lessons = DB::table('study_lessons')
            ->whereIn('id', DB::table('study_lesson_words')->select('study_lesson_id')->distinct())
            ->orderBy('lesson_number')
            ->get()
            ->map(function ($lesson) use ($assignedWords) {
                $rows = $assignedWords->get($lesson->lesson_number, collect());
                $words = [];
                foreach (self::MODES as $mode => $field) {
                    $words[$mode] = $rows->where('mode', $mode)->map(fn ($word) => [
                        'id' => $word->id,
                        'hanzi' => $word->name_chu_han,
                        'han_viet' => $word->name_han_viet,
                        'quan_hoa' => $word->name_quan_hoa,
                    ])->values();
                }
                return [
                    'id' => $lesson->id,
                    'number' => $lesson->lesson_number,
                    'title' => $lesson->title,
                    'words' => $words,
                ];
            });

        $attempts = DB::table('study_attempts')
            ->where('user_id', $this->currentUserId($request))
            ->orderByDesc('submitted_at')
            ->get()
            ->groupBy(fn ($attempt) => $attempt->study_lesson_id . ':' . $attempt->mode);

        $progress = [];
        foreach (self::MODES as $mode => $field) {
            $previousPassed = true;
            foreach ($lessons as $lesson) {
                $lessonTotal = $lesson['words'][$mode]->count();
                if ($lessonTotal === 0) continue;
                $lessonAttempts = $attempts->get($lesson['id'] . ':' . $mode, collect());
                $bestScore = $lessonAttempts->max('score');
                $passed = $lessonAttempts->contains(fn ($attempt) => (bool) $attempt->passed && (int) $attempt->total === $lessonTotal);
                $progress[$lesson['number']][$mode] = [
                    'unlocked' => $previousPassed,
                    'passed' => $passed,
                    'best_score' => $bestScore,
                    'attempt_count' => $lessonAttempts->count(),
                ];
                $previousPassed = $passed;
            }
        }

        $lessons = $lessons->map(function ($lesson) use ($progress) {
            $lesson['progress'] = $progress[$lesson['number']] ?? [];
            return $lesson;
        });

        return view('dashboard.Practice.index', compact('lessons'));
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'study_lesson_id' => ['required', 'integer', 'exists:study_lessons,id'],
            'mode' => ['required', 'in:han_viet,quan_hoa'],
            'answers' => ['required', 'array', 'min:1', 'max:20'],
            'answers.*.word_id' => ['required', 'uuid', 'exists:product_details,id'],
            'answers.*.reading' => ['required', 'string', 'max:255'],
        ]);

        $userId = $this->currentUserId($request);
        if (!$userId) {
            return response()->json(['message' => 'Không xác định được tài khoản đăng nhập. Hãy đăng nhập lại rồi nộp bài.'], 401);
        }
        $lesson = DB::table('study_lessons')->where('id', $validated['study_lesson_id'])->firstOrFail();
        $lessonRows = DB::table('study_lesson_words')
            ->where('study_lesson_id', $lesson->id)
            ->where('mode', $validated['mode'])
            ->orderBy('position')
            ->get();

        if ($lessonRows->isEmpty() || count($validated['answers']) !== $lessonRows->count()) {
            return response()->json(['message' => 'Bạn cần trả lời đủ tất cả câu trong bài trước khi nộp.'], 422);
        }

        if ($lesson->lesson_number > 1) {
            $previousLesson = DB::table('study_lessons')->where('lesson_number', $lesson->lesson_number - 1)->first();
            $previousTotal = $previousLesson ? DB::table('study_lesson_words')
                ->where('study_lesson_id', $previousLesson->id)->where('mode', $validated['mode'])->count() : 0;
            $previousPassed = $previousLesson && $previousTotal > 0 && DB::table('study_attempts')
                ->where('user_id', $userId)
                ->where('study_lesson_id', $previousLesson->id)
                ->where('mode', $validated['mode'])
                ->where('passed', true)
                ->where('total', $previousTotal)
                ->exists();
            if (!$previousPassed) {
                return response()->json(['message' => 'Hãy đạt điểm tuyệt đối ở bài trước để mở khóa bài này.'], 403);
            }
        }

        $expectedIds = $lessonRows->pluck('product_detail_id')->all();
        $submittedIds = collect($validated['answers'])->pluck('word_id')->all();
        if ($expectedIds !== $submittedIds) {
            return response()->json(['message' => 'Danh sách câu trả lời không khớp với bài thi.'], 422);
        }

        $wordById = ProductDetailModel::query()->whereIn('id', $expectedIds)->get()->keyBy('id');
        $readingField = self::MODES[$validated['mode']];
        $answerRows = [];
        $wrongAnswers = [];
        $score = 0;

        foreach ($validated['answers'] as $index => $answer) {
            $word = $wordById->get($answer['word_id']);
            $correctReading = $word?->{$readingField};
            $isCorrect = $answer['reading'] === $correctReading;
            if ($isCorrect) $score++;
            else $wrongAnswers[] = [
                'position' => $index + 1,
                'hanzi' => $word?->name_chu_han,
                'selected' => $answer['reading'],
                'correct' => $correctReading,
            ];

            $answerRows[] = [
                'product_detail_id' => $answer['word_id'],
                'position' => $index + 1,
                'selected_reading' => $answer['reading'],
                'correct_reading' => $correctReading,
                'is_correct' => $isCorrect,
            ];
        }

        $total = $lessonRows->count();
        $attemptId = DB::transaction(function () use ($lesson, $userId, $validated, $score, $total, $answerRows) {
            $attemptId = DB::table('study_attempts')->insertGetId([
                'study_lesson_id' => $lesson->id,
                'user_id' => $userId,
                'mode' => $validated['mode'],
                'score' => $score,
                'total' => $total,
                'passed' => $score === $total,
                'submitted_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $now = now();
            DB::table('study_attempt_answers')->insert(array_map(function ($answer) use ($attemptId, $now) {
                return $answer + ['study_attempt_id' => $attemptId, 'created_at' => $now, 'updated_at' => $now];
            }, $answerRows));
            return $attemptId;
        });

        return response()->json([
            'attempt_id' => $attemptId,
            'score' => $score,
            'total' => $total,
            'passed' => $score === $total,
            'wrong_answers' => $wrongAnswers,
        ]);
    }

    public function resetAll(Request $request)
    {
        $userId = $this->currentUserId($request);
        if (!$userId) {
            return response()->json(['message' => 'Không xác định được tài khoản đăng nhập. Hãy đăng nhập lại rồi thử lại.'], 401);
        }

        $deletedAttempts = DB::table('study_attempts')->where('user_id', $userId)->count();
        DB::table('study_attempts')->where('user_id', $userId)->delete();

        return response()->json(['success' => true, 'deleted_attempts' => $deletedAttempts]);
    }

    private function currentUserId(Request $request)
    {
        return $request->user()?->getAuthIdentifier()
            ?: Auth::id()
            ?: ($_SESSION['id'] ?? $_SESSION['user_id'] ?? session('id') ?? session('user_id'));
    }
}
