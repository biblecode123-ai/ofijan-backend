<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\League;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seed sample Quiz-category exams so the /quizzes page renders real cards
 * and the full Start → Resume → Submit → Result flow can be exercised.
 *
 * Creates (idempotently, matched by slug / title):
 *   - One league ("Bronze League") — the quizzes reference it.
 *   - Three quiz-category exams with availability windows:
 *       1. General Knowledge Quiz      → active NOW  (for 24h)
 *       2. English & Logic Quiz        → active NOW  (for 72h)
 *       3. Math Essentials Quiz        → UPCOMING    (starts tomorrow)
 *     Each gets 5 existing multiple-choice questions attached through the
 *     exam_questions pivot (order_number + points), so the server-side
 *     grading pipeline works out of the box.
 *
 * Safe to run more than once: exams are matched by title within the quiz
 * category, the league by slug, and pivot rows by (exam_id, question_id).
 *
 *   php artisan db:seed --class=QuizContentSeeder
 */
class QuizContentSeeder extends Seeder
{
    public function run(): void
    {
        $quizCategory = ExamCategory::where('slug', ExamCategory::QUIZ_SLUG)->first();
        if (! $quizCategory) {
            $this->command->error('No exam category with slug "quiz" — nothing seeded.');

            return;
        }

        $league = League::firstOrCreate(
            ['slug' => 'bronze-league'],
            [
                'name' => 'Bronze League',
                'description' => 'Entry league — everyone starts here.',
                'tier_order' => 1,
                'min_xp' => 0,
                'icon' => 'bronze',
                'is_active' => true,
            ],
        );

        // Reusable multiple-choice questions with option rows, taken in
        // different slices so the three quizzes do not overlap.
        $questionPool = DB::table('questions')
            ->whereNull('deleted_at')
            ->where('question_type', 'multiple_choice')
            ->whereNotNull('question_text')
            ->orderBy('id')
            ->get(['id']);

        $hasOptions = fn (int $questionId): bool => DB::table('question_options')
            ->where('question_id', $questionId)
            ->whereNull('deleted_at')
            ->count() >= 4;

        $pool = $questionPool->pluck('id')->filter(fn ($id) => $hasOptions((int) $id))->values();
        if ($pool->count() < 20) {
            $this->command->error('Fewer than 20 usable multiple-choice questions — nothing seeded.');

            return;
        }

        $now = now();

        $exams = [
            [
                'exam_title' => 'General Knowledge Quiz',
                'description' => 'A quick 5-question mixed warm-up quiz. One attempt, 10 minutes — earn XP and climb the Bronze League!',
                'active_from' => $now->copy()->subHour(),
                'active_until' => $now->copy()->addDay(),
                'slice' => 0,
            ],
            [
                'exam_title' => 'English & Logic Quiz',
                'description' => 'Sharpen your reasoning: 5 questions on grammar, logic and pattern recognition. One attempt, 10 minutes.',
                'active_from' => $now->copy()->subHour(),
                'active_until' => $now->copy()->addDays(3),
                'slice' => 5,
            ],
            [
                'exam_title' => 'Math Essentials Quiz',
                'description' => 'Five core math questions to test your fundamentals. Opens tomorrow — be ready!',
                'active_from' => $now->copy()->addDay(),
                'active_until' => $now->copy()->addDays(3),
                'slice' => 10,
            ],
            [
                'exam_title' => 'Science Mix Quiz',
                'description' => 'Biology, chemistry and physics picks — 5 questions, one attempt, 10 minutes on the clock.',
                'active_from' => $now->copy()->subHour(),
                'active_until' => $now->copy()->addDays(2),
                'slice' => 15,
            ],
        ];

        $seeded = 0;
        foreach ($exams as $examData) {
            $exists = Exam::where('exam_title', $examData['exam_title'])
                ->whereHas('category', fn ($q) => $q->where('slug', ExamCategory::QUIZ_SLUG))
                ->exists();

            if ($exists) {
                $this->command->warn("Skipping existing quiz exam: {$examData['exam_title']}");

                continue;
            }

            $exam = Exam::create([
                'exam_title' => $examData['exam_title'],
                'description' => $examData['description'],
                'category_id' => $quizCategory->id,
                'is_active' => true,
                'audience' => 'public',
                'total_time' => 600, // SECONDS — the attempt engine treats total_time as seconds (10 min)
                'active_from' => $examData['active_from'],
                'active_until' => $examData['active_until'],
                'league_id' => $league->id,
                'created_by' => 1, // System Admin
            ]);

            $questions = $pool->slice($examData['slice'], 5);
            foreach ($questions->values() as $index => $questionId) {
                DB::table('exam_questions')->updateOrInsert(
                    ['exam_id' => $exam->id, 'question_id' => $questionId],
                    ['order_number' => $index + 1, 'points' => 1, 'created_at' => $now, 'updated_at' => $now],
                );
            }

            $seeded++;
            $this->command->info(
                "Seeded quiz exam #{$exam->id} '{$examData['exam_title']}' with 5 questions "
                .'('.($examData['active_from']->gt($now) ? 'upcoming' : 'active').').'
            );
        }

        $this->command->info("Done. Seeded {$seeded} new quiz exam(s). League: {$league->name} (#{$league->id}).");
    }
}
