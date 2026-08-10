<?php

namespace Database\Seeders\Quiz;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\ExamQuestion;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuizEngine\Answer;
use App\Models\QuizEngine\Attempt;
use App\Models\QuizEngine\AttemptQuestion;
use App\Models\QuizEngine\League;
use App\Models\QuizEngine\LeagueLeaderboard;
use App\Models\QuizEngine\LeagueMembership;
use App\Models\QuizEngine\QuestionStats;
use App\Models\QuizEngine\Quiz;
use App\Models\QuizEngine\QuizQuestion;
use App\Models\QuizEngine\Streak;
use App\Models\QuizEngine\XpAward;
use App\Models\QuizLeaderboard;
use App\Models\User;
use App\Models\UserDailyAnalytics;
use App\Services\QuizEngine\QuizEngineService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

/**
 * Seeds every Quiz Engine feature end-to-end, mirroring the real workflow:
 *
 *   leagues → quizzes (with question sets) → attempts → answers →
 *   question stats → daily analytics → streaks → XP awards →
 *   league memberships → league leaderboards (weekly + all-time).
 *
 * The data is deterministic and idempotent (updateOrCreate / firstOrCreate
 * against the schema's unique constraints), so it is safe to re-run.
 */
class QuizFeatureSeeder extends Seeder
{
    // XP constants mirroring the PointService defaults used by QuizEngineService.
    private const XP_BASE_PER_QUESTION = 10;
    private const XP_COMPLETION_BONUS = 25;
    private const XP_ACCURACY_90_BONUS = 15;
    private const STREAK_MILESTONES = [3 => 50, 7 => 150, 30 => 500];

    /**
     * Self-contained MCQ bank (questions without exam_id are stored
     * plaintext by ConditionalEncryption, so updateOrCreate by text works).
     *
     * @var array<int, array{text: string, explanation: string, difficulty: string, options: array<int, array{text: string, correct: bool}>}>
     */
    private array $questionBank = [
        [
            'text' => 'What is the capital of France?',
            'explanation' => 'Paris has been the capital of France since the 10th century.',
            'difficulty' => 'easy',
            'options' => [
                ['text' => 'Paris', 'correct' => true],
                ['text' => 'London', 'correct' => false],
                ['text' => 'Berlin', 'correct' => false],
                ['text' => 'Madrid', 'correct' => false],
            ],
        ],
        [
            'text' => 'Which planet is known as the Red Planet?',
            'explanation' => 'Mars appears red because of iron oxide (rust) on its surface.',
            'difficulty' => 'easy',
            'options' => [
                ['text' => 'Venus', 'correct' => false],
                ['text' => 'Mars', 'correct' => true],
                ['text' => 'Jupiter', 'correct' => false],
                ['text' => 'Mercury', 'correct' => false],
            ],
        ],
        [
            'text' => 'What is the chemical symbol for water?',
            'explanation' => 'H2O is the formula for water: two hydrogen atoms and one oxygen atom.',
            'difficulty' => 'easy',
            'options' => [
                ['text' => 'O2', 'correct' => false],
                ['text' => 'CO2', 'correct' => false],
                ['text' => 'H2O', 'correct' => true],
                ['text' => 'NaCl', 'correct' => false],
            ],
        ],
        [
            'text' => 'How many continents are there on Earth?',
            'explanation' => 'There are 7 continents: Africa, Antarctica, Asia, Australia, Europe, North America and South America.',
            'difficulty' => 'medium',
            'options' => [
                ['text' => '5', 'correct' => false],
                ['text' => '6', 'correct' => false],
                ['text' => '7', 'correct' => true],
                ['text' => '8', 'correct' => false],
            ],
        ],
        [
            'text' => 'Who wrote the play "Romeo and Juliet"?',
            'explanation' => 'William Shakespeare wrote Romeo and Juliet around 1594–1596.',
            'difficulty' => 'medium',
            'options' => [
                ['text' => 'Charles Dickens', 'correct' => false],
                ['text' => 'William Shakespeare', 'correct' => true],
                ['text' => 'Jane Austen', 'correct' => false],
                ['text' => 'Mark Twain', 'correct' => false],
            ],
        ],
        [
            'text' => 'What is the largest ocean on Earth?',
            'explanation' => 'The Pacific Ocean is the largest and deepest ocean, covering over 60 million square miles.',
            'difficulty' => 'medium',
            'options' => [
                ['text' => 'Atlantic Ocean', 'correct' => false],
                ['text' => 'Indian Ocean', 'correct' => false],
                ['text' => 'Arctic Ocean', 'correct' => false],
                ['text' => 'Pacific Ocean', 'correct' => true],
            ],
        ],
        [
            'text' => 'Which element has the atomic number 1?',
            'explanation' => 'Hydrogen has atomic number 1 — the lightest and most abundant element in the universe.',
            'difficulty' => 'hard',
            'options' => [
                ['text' => 'Helium', 'correct' => false],
                ['text' => 'Oxygen', 'correct' => false],
                ['text' => 'Carbon', 'correct' => false],
                ['text' => 'Hydrogen', 'correct' => true],
            ],
        ],
        [
            'text' => 'In which year did World War II end?',
            'explanation' => 'WWII ended in 1945 with Germany surrendering in May and Japan in September.',
            'difficulty' => 'medium',
            'options' => [
                ['text' => '1943', 'correct' => false],
                ['text' => '1944', 'correct' => false],
                ['text' => '1945', 'correct' => true],
                ['text' => '1946', 'correct' => false],
            ],
        ],
        [
            'text' => 'What is the square root of 144?',
            'explanation' => '12 × 12 = 144, so the square root of 144 is 12.',
            'difficulty' => 'easy',
            'options' => [
                ['text' => '10', 'correct' => false],
                ['text' => '11', 'correct' => false],
                ['text' => '12', 'correct' => true],
                ['text' => '14', 'correct' => false],
            ],
        ],
        [
            'text' => 'Which gas do plants absorb during photosynthesis?',
            'explanation' => 'Plants absorb carbon dioxide (CO2) to produce glucose and oxygen.',
            'difficulty' => 'easy',
            'options' => [
                ['text' => 'Oxygen', 'correct' => false],
                ['text' => 'Nitrogen', 'correct' => false],
                ['text' => 'Carbon Dioxide', 'correct' => true],
                ['text' => 'Hydrogen', 'correct' => false],
            ],
        ],
    ];

    public function run(): void
    {
        $this->command->info('═══ Quiz Engine Feature Seeder ═══');

        $quizCategory = $this->seedQuizCategory();

        $admin = User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->first()
            ?? User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->first()
            ?? User::first();

        if (!$admin) {
            $this->command->error('No users found — run the Auth seeders first (Refactored\\UsersSeeder).');
            return;
        }

        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->take(25)->get();
        if ($students->isEmpty()) {
            $students = User::whereKeyNot($admin->id)->take(25)->get();
        }
        if ($students->isEmpty()) {
            $students = collect([$admin]);
        }

        $leagues = $this->seedLeagues();
        $questions = $this->seedQuestionBank($admin);
        $quizzes = $this->seedQuizzes($admin, $leagues, $questions, $quizCategory);
        $attempts = $this->seedAttempts($students, $quizzes);

        $this->seedQuestionStats();
        $this->seedDailyAnalytics($attempts);
        $this->seedStreaks($attempts);
        $this->seedXpAwards($attempts);
        $this->seedMemberships($students, $leagues);
        $this->seedLeagueLeaderboards($leagues);
        $this->seedLegacyQuizLeaderboard($students);

        $this->command->info('═══ Quiz Engine Feature Seeding Complete ═══');
    }

    // ------------------------------------------------------------------
    // 0. Canonical Quiz exam category
    // ------------------------------------------------------------------

    /**
     * Ensures the canonical Quiz category (slug 'quiz') exists — the single
     * source of truth for what a Quiz is. Source exams for quiz-engine
     * quizzes are created inside this category.
     */
    private function seedQuizCategory(): ExamCategory
    {
        return ExamCategory::firstOrCreate(
            ['slug' => ExamCategory::QUIZ_SLUG],
            [
                'name' => 'Quiz',
                'description' => 'Quiz category (canonical Quiz Engine)',
                'is_real_exam' => false,
            ]
        );
    }

    // ------------------------------------------------------------------
    // 1. Leagues
    // ------------------------------------------------------------------

    /**
     * @return \Illuminate\Support\Collection<int, League>
     */
    private function seedLeagues()
    {
        $definitions = [
            ['name' => 'Bronze', 'slug' => 'bronze', 'tier_order' => 1, 'min_xp' => 0, 'icon' => '🥉'],
            ['name' => 'Silver', 'slug' => 'silver', 'tier_order' => 2, 'min_xp' => 1000, 'icon' => '🥈'],
            ['name' => 'Gold', 'slug' => 'gold', 'tier_order' => 3, 'min_xp' => 5000, 'icon' => '🥇'],
            ['name' => 'Platinum', 'slug' => 'platinum', 'tier_order' => 4, 'min_xp' => 15000, 'icon' => '💎'],
            ['name' => 'Diamond', 'slug' => 'diamond', 'tier_order' => 5, 'min_xp' => 30000, 'icon' => '👑'],
        ];

        $leagues = collect();
        foreach ($definitions as $data) {
            $leagues->push(League::updateOrCreate(['slug' => $data['slug']], $data + ['is_active' => true]));
        }

        $this->command->info("  ✓ {$leagues->count()} leagues (Bronze → Diamond)");

        return $leagues;
    }

    // ------------------------------------------------------------------
    // 2. Question bank (with options)
    // ------------------------------------------------------------------

    /**
     * @return \Illuminate\Support\Collection<int, Question>
     */
    private function seedQuestionBank(User $admin)
    {
        $questions = collect();

        foreach ($this->questionBank as $data) {
            $question = Question::updateOrCreate(
                ['question_text' => $data['text']],
                [
                    'question_type' => 'multiple_choice',
                    'difficulty' => $data['difficulty'],
                    'explanation' => $data['explanation'],
                    'points' => self::XP_BASE_PER_QUESTION,
                    'created_by' => $admin->id,
                    'approved' => true,
                ]
            );

            foreach ($data['options'] as $i => $option) {
                QuestionOption::updateOrCreate(
                    ['question_id' => $question->id, 'option_text' => $option['text']],
                    ['option_label' => chr(65 + $i), 'is_correct' => $option['correct']]
                );
            }

            $questions->push($question);
        }

        $this->command->info("  ✓ {$questions->count()} multiple-choice questions (with options)");

        return $questions;
    }

    // ------------------------------------------------------------------
    // 3. Quizzes + question sets
    // ------------------------------------------------------------------

    /**
     * One expired published quiz per league (history), one live quiz with an
     * in-progress attempt, and one draft quiz for the publish workflow.
     *
     * Each quiz is backed by a real Quiz-category Exam (source_exam_id) with
     * exam_questions pivot rows — the canonical Exam → Question → Quiz Engine
     * flow, matching AdminQuizController::store.
     *
     * @param  \Illuminate\Support\Collection<int, League>  $leagues
     * @param  \Illuminate\Support\Collection<int, Question>  $questions
     * @return \Illuminate\Support\Collection<int, Quiz>
     */
    private function seedQuizzes(User $admin, $leagues, $questions, ExamCategory $quizCategory)
    {
        $quizzes = collect();

        // 5 published quizzes — one per league, each expired so attempts can
        // sit in the past and feed the leaderboards.
        foreach ($leagues as $i => $league) {
            $publishedAt = $this->historyPublishedAt($i);
            $title = "{$league->name} League Challenge";
            $exam = $this->seedSourceExam($admin, $title, $quizCategory);

            $quiz = Quiz::updateOrCreate(
                ['title' => $title],
                [
                    'description' => "A {$league->name} tier quiz featuring mixed general-knowledge questions.",
                    'status' => Quiz::STATUS_PUBLISHED,
                    'published_at' => $publishedAt,
                    'expires_at' => $publishedAt->copy()->addHours(QuizEngineService::PUBLISH_WINDOW_HOURS),
                    'availability_hours' => QuizEngineService::PUBLISH_WINDOW_HOURS,
                    'duration_minutes' => 10 + $league->tier_order,
                    'created_by' => $admin->id,
                    'league_id' => $league->id,
                    'source_exam_id' => $exam->id,
                ]
            );

            $this->linkQuestionSet($quiz, $exam, $questions, 8, $league->tier_order);
            $quizzes->push($quiz);
        }

        // 1 live quiz (currently within its 24h window) with a draft question set.
        $liveTitle = 'Daily Challenge';
        $liveExam = $this->seedSourceExam($admin, $liveTitle, $quizCategory);
        $live = Quiz::updateOrCreate(
            ['title' => $liveTitle],
            [
                'description' => 'Today\'s live quiz — available for 24 hours.',
                'status' => Quiz::STATUS_PUBLISHED,
                'published_at' => Carbon::now()->subHour(),
                'expires_at' => Carbon::now()->addHours(23),
                'availability_hours' => 24,
                'duration_minutes' => 10,
                'created_by' => $admin->id,
                'league_id' => $leagues->first()->id,
                'source_exam_id' => $liveExam->id,
            ]
        );
        $this->linkQuestionSet($live, $liveExam, $questions, 6, 0);
        $quizzes->push($live);

        // 1 draft quiz for exercising the admin publish flow (auto league assignment).
        $draftTitle = 'Draft Quiz — Publish Me';
        $draftExam = $this->seedSourceExam($admin, $draftTitle, $quizCategory);
        $draft = Quiz::updateOrCreate(
            ['title' => $draftTitle],
            [
                'description' => 'A draft quiz; publish it via the admin endpoint to see auto league assignment.',
                'status' => Quiz::STATUS_DRAFT,
                'published_at' => null,
                'expires_at' => null,
                'availability_hours' => 24,
                'duration_minutes' => 15,
                'created_by' => $admin->id,
                'league_id' => null,
                'source_exam_id' => $draftExam->id,
            ]
        );
        $this->linkQuestionSet($draft, $draftExam, $questions, 5, 1);
        $quizzes->push($draft);

        $this->command->info("  ✓ {$quizzes->count()} quizzes (5 league + 1 live + 1 draft) — each backed by a Quiz-category exam");

        return $quizzes;
    }

    /**
     * Creates (or reuses) a Quiz-category Exam that will serve as the source
     * exam for one quiz-engine quiz — the canonical Exam → exam_questions
     * → Quiz Engine flow. Idempotent by exam_title.
     */
    private function seedSourceExam(User $admin, string $title, ExamCategory $category): Exam
    {
        return Exam::firstOrCreate(
            ['exam_title' => $title],
            [
                'category_id' => $category->id,
                'description' => "Source exam for quiz: {$title}",
                'total_time' => 1440,
                'created_by' => $admin->id,
                'is_active' => true,
            ]
        );
    }

    /**
     * A publication time inside the current week (never in the future) so the
     * weekly league leaderboard always has rows regardless of the run day.
     */
    private function historyPublishedAt(int $index): Carbon
    {
        $weekStart = Carbon::now()->startOfWeek();

        $publishedAt = $weekStart->copy()->addHours(6 + $index * 5);
        if (!$publishedAt->isFuture()) {
            return $publishedAt;
        }

        // Late-start week (e.g. run early Monday): clamp into the current
        // week so the weekly leaderboard always has rows, never in the future.
        $publishedAt = $weekStart->copy()->addMinutes(30);
        if ($publishedAt->isFuture()) {
            $publishedAt = Carbon::now()->subMinutes(10);
        }

        return $publishedAt;
    }

    /**
     * Attach an ordered slice of the question bank to a quiz AND its source
     * exam (idempotent). Writes exam_questions pivot rows (canonical question
     * system) and mirrors them into quiz_engine_quiz_questions with the same
     * positions/points, plus quiz-specific XP flags.
     *
     * @param  \Illuminate\Support\Collection<int, Question>  $questions
     */
    private function linkQuestionSet(Quiz $quiz, Exam $exam, $questions, int $count, int $offset): void
    {
        $bank = $questions->values();
        $pool = $bank->count();

        $pointCycle = [10, 15, 20];

        for ($i = 0; $i < $count; $i++) {
            $question = $bank[($offset * 3 + $i) % $pool];

            // Canonical question attachment: exam → exam_questions pivot.
            ExamQuestion::updateOrCreate(
                ['exam_id' => $exam->id, 'question_id' => $question->id],
                ['order_number' => $i, 'points' => $pointCycle[$i % 3]]
            );

            QuizQuestion::firstOrCreate(
                ['quiz_id' => $quiz->id, 'question_id' => $question->id],
                [
                    'position' => $i,
                    'points' => $pointCycle[$i % 3],
                    'speed_xp_enabled' => true,
                ]
            );
        }
    }

    // ------------------------------------------------------------------
    // 4. Attempts + answers (mirrors QuizEngineService::startAttempt/submit)
    // ------------------------------------------------------------------

    /**
     * Creates completed (submitted/expired) attempts for the league quizzes
     * and one in-progress attempt on the live quiz. One attempt per
     * student+quiz (schema-unique), with question snapshots and answers.
     *
     * @param  \Illuminate\Support\Collection<int, User>  $students
     * @param  \Illuminate\Support\Collection<int, Quiz>  $quizzes
     * @return \Illuminate\Support\Collection<int, Attempt>
     */
    private function seedAttempts($students, $quizzes)
    {
        $attempts = collect();

        $studentCount = max(1, $students->count());
        $quizIndex = 0;

        foreach ($quizzes as $quiz) {
            // Live quiz → in-progress attempt for the first student only.
            if ($quiz->title === 'Daily Challenge') {
                $this->seedInProgressAttempt($quiz, $students->first());
                continue;
            }
            // Draft quiz → no attempts (not published).
            if ($quiz->status !== Quiz::STATUS_PUBLISHED) {
                continue;
            }

            // ~8 takers per quiz, rotated deterministically across students.
            $takers = $students->slice(($quizIndex * 5) % $studentCount, 8);
            foreach ($takers as $idx => $student) {
                $attempt = $this->seedCompletedAttempt($quiz, $student, $idx);
                if ($attempt) {
                    $attempts->push($attempt);
                }
            }
            $quizIndex++;
        }

        $this->command->info("  ✓ {$attempts->count()} completed attempts + 1 in-progress (with answers & snapshots)");

        return $attempts;
    }

    private function seedInProgressAttempt(Quiz $quiz, User $student): void
    {
        $startedAt = Carbon::now()->subMinutes(3);

        $attempt = Attempt::firstOrCreate(
            ['quiz_id' => $quiz->id, 'student_id' => $student->id],
            [
                'started_at' => $startedAt,
                'expires_at' => $startedAt->copy()->addMinutes($quiz->duration_minutes),
                'status' => Attempt::STATUS_IN_PROGRESS,
                'total_questions' => $quiz->quizQuestions()->count(),
            ]
        );

        if ($attempt->wasRecentlyCreated) {
            $this->snapshotQuestions($attempt, $quiz);
            // First 3 questions answered so far (all correct) — resume flow demo.
            $quiz->quizQuestions()->orderBy('position')->take(3)->get()
                ->each(function ($pq, $i) use ($attempt) {
                    $this->createAnswer($attempt, $pq->question, true, $i);
                });
        }
    }

    /**
     * @return Attempt|null
     */
    private function seedCompletedAttempt(Quiz $quiz, User $student, int $attemptIdx)
    {
        $existing = Attempt::where('quiz_id', $quiz->id)->where('student_id', $student->id)->first();
        if ($existing) {
            return $existing;
        }

        $publishedAt = $quiz->published_at;
        $startedAt = $publishedAt->copy()->addHours(1 + (($attemptIdx * 3) % 20));
        $expiresAt = $startedAt->copy()->addMinutes($quiz->duration_minutes);
        if ($expiresAt->greaterThan($quiz->expires_at)) {
            $expiresAt = $quiz->expires_at->copy();
        }

        $expired = ($attemptIdx % 5 === 4); // every 5th attempt runs out of time
        $usedMinutes = (int) round($quiz->duration_minutes * (0.5 + ($attemptIdx % 5) * 0.08));
        $submittedAt = $startedAt->copy()->addMinutes(min($usedMinutes, $expiresAt->diffInMinutes($startedAt)));

        $attempt = Attempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'started_at' => $startedAt,
            'expires_at' => $expiresAt,
            'submitted_at' => $submittedAt,
            'status' => $expired ? Attempt::STATUS_EXPIRED : Attempt::STATUS_SUBMITTED,
            'total_questions' => $quiz->quizQuestions()->count(),
        ]);

        $this->snapshotQuestions($attempt, $quiz);

        $correct = 0;
        foreach ($quiz->quizQuestions()->orderBy('position')->get() as $i => $pq) {
            $isCorrect = (($i + $attemptIdx) % 10) < ($expired ? 4 : 7);
            if ($this->createAnswer($attempt, $pq->question, $isCorrect, $i)) {
                $correct++;
            }
        }

        $total = max(1, $attempt->total_questions);
        $attempt->update([
            'score' => (float) $correct,
            'percentage' => round(($correct / $total) * 100, 2),
        ]);

        return $attempt;
    }

    private function snapshotQuestions(Attempt $attempt, Quiz $quiz): void
    {
        $quiz->quizQuestions()->orderBy('position')->get()
            ->each(function ($pq, $i) use ($attempt) {
                AttemptQuestion::firstOrCreate(
                    ['attempt_id' => $attempt->id, 'question_id' => $pq->question_id],
                    ['position' => $i]
                );
            });
    }

    /**
     * @return bool true when the answer is correct
     */
    private function createAnswer(Attempt $attempt, Question $question, bool $isCorrect, int $position): bool
    {
        $options = $question->options()->get();
        if ($options->isEmpty()) {
            return false;
        }

        $selected = $isCorrect
            ? $options->firstWhere('is_correct', true) ?? $options->first()
            : $options->firstWhere('is_correct', false) ?? $options->first();

        $answeredAt = $attempt->started_at->copy()->addSeconds(30 + $position * 45);
        if ($attempt->submitted_at && $answeredAt->gt($attempt->submitted_at)) {
            $answeredAt = $attempt->submitted_at->copy();
        }

        Answer::firstOrCreate(
            ['attempt_id' => $attempt->id, 'question_id' => $question->id],
            [
                'selected_option_id' => $selected->id,
                'is_correct' => (bool) $selected->is_correct,
                'answered_at' => $answeredAt,
            ]
        );

        return (bool) $selected->is_correct;
    }

    // ------------------------------------------------------------------
    // 5. Per-question statistics (denominator-free aggregates)
    // ------------------------------------------------------------------

    private function seedQuestionStats(): void
    {
        $rows = Answer::query()
            ->join('quiz_engine_attempts', 'quiz_engine_attempts.id', '=', 'quiz_engine_answers.attempt_id')
            ->whereIn('quiz_engine_attempts.status', [Attempt::STATUS_SUBMITTED, Attempt::STATUS_EXPIRED])
            ->selectRaw('quiz_engine_attempts.quiz_id, quiz_engine_answers.question_id,
                         COUNT(*) as total_attempts,
                         SUM(CASE WHEN quiz_engine_answers.is_correct = 1 THEN 1 ELSE 0 END) as correct_answers,
                         SUM(CASE WHEN quiz_engine_answers.is_correct = 0 THEN 1 ELSE 0 END) as wrong_answers')
            ->groupBy('quiz_engine_attempts.quiz_id', 'quiz_engine_answers.question_id')
            ->get();

        foreach ($rows as $row) {
            QuestionStats::updateOrCreate(
                ['quiz_id' => $row->quiz_id, 'question_id' => $row->question_id],
                [
                    'total_attempts' => (int) $row->total_attempts,
                    'correct_answers' => (int) $row->correct_answers,
                    'wrong_answers' => (int) $row->wrong_answers,
                ]
            );
        }

        $this->command->info("  ✓ Question stats for {$rows->count()} quiz questions");
    }

    // ------------------------------------------------------------------
    // 6. Daily analytics (streak driver)
    // ------------------------------------------------------------------

    /**
     * @param  \Illuminate\Support\Collection<int, Attempt>  $attempts
     */
    private function seedDailyAnalytics($attempts): void
    {
        if (!Schema::hasTable('user_daily_analytics')) {
            $this->command->warn('  ! user_daily_analytics table missing — skipping daily analytics');
            return;
        }

        // Aggregate first (per student+date), then write absolute totals via
        // updateOrCreate — re-runs recompute the same values instead of
        // incrementing, so the seeder stays idempotent.
        $aggregates = [];
        foreach ($attempts as $attempt) {
            if (!in_array($attempt->status, [Attempt::STATUS_SUBMITTED, Attempt::STATUS_EXPIRED])) {
                continue;
            }

            $answers = $attempt->answers()->get();
            $correct = $answers->filter(fn ($a) => (bool) $a->is_correct)->count();
            $wrong = $answers->count() - $correct;
            $date = $attempt->submitted_at?->toDateString() ?? $attempt->started_at->toDateString();

            $key = $attempt->student_id . '|' . $date;
            $aggregates[$key] ??= ['student_id' => $attempt->student_id, 'date' => $date, 'correct' => 0, 'wrong' => 0, 'attempts' => 0];
            $aggregates[$key]['correct'] += $correct;
            $aggregates[$key]['wrong'] += $wrong;
            $aggregates[$key]['attempts'] += 1;
        }

        foreach ($aggregates as $agg) {
            $total = $agg['correct'] + $agg['wrong'];

            UserDailyAnalytics::updateOrCreate(
                ['user_id' => $agg['student_id'], 'date' => $agg['date']],
                [
                    'correct_answers' => $agg['correct'],
                    'incorrect_answers' => $agg['wrong'],
                    'quizzes_attempted' => $agg['attempts'],
                    'quizzes_completed' => $agg['attempts'],
                    'accuracy_rate' => $total > 0 ? round(($agg['correct'] / $total) * 100, 2) : 0,
                ]
            );
        }

        $this->command->info('  ✓ ' . count($aggregates) . ' daily analytics rows (streak driver)');
    }

    // ------------------------------------------------------------------
    // 7. Streaks
    // ------------------------------------------------------------------

    /**
     * Consecutive-day streak per student, computed from their completed
     * attempt dates (same semantics as QuizEngineService::updateStreak).
     *
     * @param  \Illuminate\Support\Collection<int, Attempt>  $attempts
     */
    private function seedStreaks($attempts): void
    {
        $datesByStudent = [];

        foreach ($attempts as $attempt) {
            if (!in_array($attempt->status, [Attempt::STATUS_SUBMITTED, Attempt::STATUS_EXPIRED])) {
                continue;
            }
            $date = $attempt->submitted_at?->toDateString() ?? $attempt->started_at->toDateString();
            $datesByStudent[$attempt->student_id][$date] = true;
        }

        foreach ($datesByStudent as $studentId => $days) {
            $dates = array_keys($days);
            sort($dates);

            $current = $this->trailingConsecutiveDays($dates);
            $longest = 1;
            $run = 1;
            for ($i = 1; $i < count($dates); $i++) {
                $run = (Carbon::parse($dates[$i])->diffInDays(Carbon::parse($dates[$i - 1])) === 1) ? $run + 1 : 1;
                $longest = max($longest, $run);
            }

            Streak::updateOrCreate(
                ['user_id' => $studentId],
                [
                    'current_streak' => $current,
                    'longest_streak' => max($longest, $current),
                    'last_active_date' => end($dates),
                ]
            );
        }

        $this->command->info('  ✓ streaks for ' . count($datesByStudent) . ' students');
    }

    /**
     * Number of consecutive days ending on the most recent date. The streak
     * only "lives" if the last active day is today or yesterday.
     *
     * @param  array<int, string>  $dates (Y-m-d, sorted ascending)
     */
    private function trailingConsecutiveDays(array $dates): int
    {
        if (empty($dates)) {
            return 0;
        }

        $last = Carbon::parse(end($dates));
        $diffFromToday = $last->startOfDay()->diffInDays(today()->startOfDay(), false);

        // diffInDays(..., false) is negative for past dates: -1 = yesterday.
        // A streak only lives when the last active day is today or yesterday.
        if (abs($diffFromToday) > 1) {
            return 0;
        }

        $count = 1;
        for ($i = count($dates) - 2; $i >= 0; $i--) {
            if (Carbon::parse($dates[$i + 1])->diffInDays(Carbon::parse($dates[$i])) === 1) {
                $count++;
            } else {
                break;
            }
        }

        return $count;
    }

    // ------------------------------------------------------------------
    // 8. XP awards (mirrors QuizEngineService::awardXp)
    // ------------------------------------------------------------------

    /**
     * @param  \Illuminate\Support\Collection<int, Attempt>  $attempts
     */
    private function seedXpAwards($attempts): void
    {
        $created = 0;

        // Streak milestone bonus goes to the attempt on the streak's final day.
        $bonusByAttempt = [];
        foreach (Streak::all() as $streak) {
            $bonus = self::STREAK_MILESTONES[$streak->current_streak] ?? 0;
            if ($bonus === 0 || !$streak->last_active_date) {
                continue;
            }
            $match = $attempts->first(
                fn ($a) => (int) $a->student_id === (int) $streak->user_id
                    && $a->submitted_at
                    && $a->submitted_at->toDateString() === $streak->last_active_date->toDateString()
            );
            if ($match) {
                $bonusByAttempt[$match->id] = $bonus;
            }
        }

        foreach ($attempts as $attempt) {
            if (!in_array($attempt->status, [Attempt::STATUS_SUBMITTED, Attempt::STATUS_EXPIRED])) {
                continue;
            }

            $pointsByQuestion = $attempt->quiz?->quizQuestions()
                ?->pluck('points', 'question_id') ?? collect();
            $speedEnabledByQuestion = $attempt->quiz?->quizQuestions()
                ?->pluck('speed_xp_enabled', 'question_id') ?? collect();

            $answers = $attempt->answers()->with('question')->get();
            $correct = $answers->filter(fn ($a) => (bool) $a->is_correct);

            $baseXp = 0;
            $difficultyBonus = 0;
            foreach ($correct as $answer) {
                $questionPoints = (int) ($pointsByQuestion[$answer->question_id] ?? self::XP_BASE_PER_QUESTION);
                $multiplier = $this->difficultyMultiplier($answer->question);
                $baseXp += $questionPoints;
                $difficultyBonus += max(0, (int) round($questionPoints * $multiplier) - $questionPoints);
            }

            // Speed XP mirrors QuizEngineService::calculateSpeedBonus: server
            // timestamps (started_at → answered_at chain), correct answers
            // only, respecting per-question speed_xp_enabled and the default
            // 5s/10s/20s → 5/3/1 bands.
            $speedBonus = $this->calculateSpeedBonus($attempt, $speedEnabledByQuestion);

            $accuracyBonus = ((float) $attempt->percentage >= 90) ? self::XP_ACCURACY_90_BONUS : 0;
            $completionBonus = self::XP_COMPLETION_BONUS + $accuracyBonus;
            $streakBonus = $bonusByAttempt[$attempt->id] ?? 0;
            $totalXp = $baseXp + $difficultyBonus + $completionBonus + $speedBonus + $streakBonus;

            XpAward::firstOrCreate(
                ['attempt_id' => $attempt->id],
                [
                    'user_id' => $attempt->student_id,
                    'quiz_id' => $attempt->quiz_id,
                    'league_id' => $attempt->quiz?->league_id,
                    'base_xp' => $baseXp,
                    'difficulty_bonus_xp' => $difficultyBonus,
                    'completion_bonus_xp' => $completionBonus,
                    'speed_bonus_xp' => $speedBonus,
                    'streak_bonus_xp' => $streakBonus,
                    'total_xp' => $totalXp,
                    'awarded_at' => $attempt->submitted_at ?? $attempt->started_at,
                ]
            );

            $created++;
        }

        $this->command->info("  ✓ {$created} XP awards (unique per attempt)");
    }

    private function difficultyMultiplier(?Question $question): float
    {
        if (!$question) {
            return 1.0;
        }

        // Stored `difficulty` column (deterministic; the difficulty_level
        // accessor instead derives from legacy question stats).
        return match ($question->difficulty) {
            'easy' => 1.0,
            'medium' => 1.25,
            'hard' => 1.5,
            default => 1.0,
        };
    }

    /**
     * Deterministic speed bonus mirroring QuizEngineService::calculateSpeedBonus
     * (default bands: <=5s → 5, <=10s → 3, <=20s → 1; correct answers only).
     */
    private function calculateSpeedBonus(Attempt $attempt, $speedEnabledByQuestion): int
    {
        $answers = $attempt->answers()->orderBy('answered_at')->get()->values();
        $bonus = 0;
        $previousAt = $attempt->started_at;

        foreach ($answers as $answer) {
            $answeredAt = $answer->answered_at ?? $previousAt;
            $seconds = $previousAt ? $answeredAt->diffInSeconds($previousAt) : null;
            $previousAt = $answeredAt;

            if (!$answer->is_correct) {
                continue;
            }
            if (isset($speedEnabledByQuestion[$answer->question_id]) && !(bool) $speedEnabledByQuestion[$answer->question_id]) {
                continue;
            }
            if ($seconds === null || $seconds < 0) {
                continue;
            }

            if ($seconds <= 5) {
                $bonus += 5;
            } elseif ($seconds <= 10) {
                $bonus += 3;
            } elseif ($seconds <= 20) {
                $bonus += 1;
            }
        }

        return $bonus;
    }

    // ------------------------------------------------------------------
    // 9. League memberships
    // ------------------------------------------------------------------

    /**
     * Enrolls each student in their bracket league (highest active tier whose
     * min_xp <= lifetime XP) — the same resolution as League::forStudent.
     *
     * @param  \Illuminate\Support\Collection<int, User>  $students
     * @param  \Illuminate\Support\Collection<int, League>  $leagues
     */
    private function seedMemberships($students, $leagues): void
    {
        $lifetimeXp = XpAward::selectRaw('user_id, SUM(total_xp) as lifetime')
            ->groupBy('user_id')
            ->pluck('lifetime', 'user_id');

        $active = $leagues->where('is_active', true)->sortBy('tier_order')->values();

        $memberships = 0;
        foreach ($students as $i => $student) {
            $lifetime = (int) ($lifetimeXp[$student->id] ?? 0);

            $bracket = $active->first();
            foreach ($active as $league) {
                if ($league->min_xp <= $lifetime) {
                    $bracket = $league;
                }
            }

            LeagueMembership::firstOrCreate(
                ['student_id' => $student->id, 'league_id' => $bracket->id],
                ['joined_at' => Carbon::now()->subDays(6)]
            );
            $memberships++;

            // Demo multi-league competition: a few students join one extra league.
            if ($i < 3 && $active->count() > 1 && $bracket->tier_order > 1) {
                LeagueMembership::firstOrCreate(
                    ['student_id' => $student->id, 'league_id' => $active[0]->id],
                    ['joined_at' => Carbon::now()->subDays(6)]
                );
                $memberships++;
            }
        }

        $this->command->info("  ✓ {$memberships} league memberships");
    }

    // ------------------------------------------------------------------
    // 10. League leaderboards (weekly + all-time), ranks recomputed
    // ------------------------------------------------------------------

    /**
     * @param  \Illuminate\Support\Collection<int, League>  $leagues
     */
    private function seedLeagueLeaderboards($leagues): void
    {
        $periods = [
            'weekly' => [Carbon::now()->startOfWeek()->toDateString(), Carbon::now()->endOfWeek()->toDateString()],
            'all_time' => [null, null],
        ];

        $rows = 0;

        foreach ($leagues as $league) {
            foreach ($periods as $periodType => [$start, $end]) {
                $query = XpAward::where('league_id', $league->id);
                if ($start !== null) {
                    $query->whereBetween('awarded_at', [$start . ' 00:00:00', $end . ' 23:59:59']);
                }

                $aggregates = $query->selectRaw('user_id, COUNT(*) as quizzes, SUM(total_xp) as xp')
                    ->groupBy('user_id')
                    ->get();

                foreach ($aggregates as $agg) {
                    LeagueLeaderboard::updateOrCreate(
                        [
                            'league_id' => $league->id,
                            'user_id' => $agg->user_id,
                            'period_type' => $periodType,
                            'period_start' => $start ?? '1970-01-01',
                        ],
                        [
                            'period_end' => $end ?? '9999-12-31',
                            'total_xp' => (int) $agg->xp,
                            'quizzes_completed' => (int) $agg->quizzes,
                            'rank' => null,
                        ]
                    );
                    $rows++;
                }

                LeagueLeaderboard::recalculateRanks($league->id, $periodType, $start ?? '1970-01-01');
            }
        }

        $this->command->info("  ✓ {$rows} league leaderboard rows (weekly + all-time, ranks recomputed)");
    }

    // ------------------------------------------------------------------
    // 11. Legacy quiz leaderboard (quiz_leaderboards)
    // ------------------------------------------------------------------

    /**
     * Sample legacy (pre-quiz-engine) quiz leaderboard entry so the old
     * category leaderboard still has data after a fresh seed.
     *
     * @param  \Illuminate\Support\Collection<int, User>  $students
     */
    private function seedLegacyQuizLeaderboard($students): void
    {
        if (!Schema::hasTable('quiz_leaderboards')) {
            $this->command->warn('  ! quiz_leaderboards table missing — skipping legacy leaderboard row');
            return;
        }

        $student = $students->first();
        if (!$student) {
            return;
        }

        QuizLeaderboard::firstOrCreate(
            [
                'user_id' => $student->id,
                'period_type' => 'weekly',
                'period_start' => Carbon::now()->startOfWeek()->toDateString(),
            ],
            [
                'total_points' => 100,
                'correct_answers' => 10,
                'incorrect_answers' => 0,
                'quizzes_attempted' => 1,
                'accuracy_rate' => 100.00,
                'period_end' => Carbon::now()->endOfWeek()->toDateString(),
                'rank' => 1,
            ]
        );

        $this->command->info('  ✓ 1 legacy quiz_leaderboards sample row');
    }
}
