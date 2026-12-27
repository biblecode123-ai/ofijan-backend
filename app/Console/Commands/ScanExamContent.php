<?php

namespace App\Console\Commands;

use App\Models\Department;
use App\Models\Exam;
use App\Models\Question;
use App\Services\QuestionQuality\QuestionSubjectMatcher;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Read-only check of every exam's questions and answers. It writes a CSV of
 * suspect questions for a person to review and never changes the database.
 *
 * The CSV contains answers, so it is kept in storage/logs, not in public.
 */
class ScanExamContent extends Command
{
    protected $signature = 'exams:scan-content
        {--exam=* : Only report these exam IDs (all exams are still used to learn subjects)}
        {--inactive : Also report inactive exams}
        {--output= : Where to write the CSV (default: storage/logs)}';

    protected $description = 'List exam questions that look wrong (options from another subject, no single right answer, odd time limits). Changes nothing.';

    private const CHUNK = 500;

    /** Longest time limit, in minutes, that is believable for one exam. */
    private const MAX_MINUTES = 300;

    /** Question types that need exactly one right option. */
    private const SINGLE_ANSWER_TYPES = ['multiple_choice', 'mcq', 'true_false', 'single_choice'];

    public function handle(): int
    {
        @ini_set('memory_limit', '768M');

        $departments = Department::query()->pluck('name', 'id');
        $exams = Exam::query()
            ->get(['id', 'exam_title', 'department_id', 'total_time', 'is_active', 'is_premium'])
            ->keyBy('id');
        $links = [];
        foreach (DB::table('exam_questions')->select('exam_id', 'question_id')->orderBy('exam_id')->cursor() as $row) {
            if ($exams->has($row->exam_id)) {
                $links[(int) $row->question_id][] = (int) $row->exam_id;
            }
        }

        $only = array_map('intval', (array) $this->option('exam'));
        $reported = $exams->filter(fn (Exam $exam) => $only !== []
            ? in_array((int) $exam->id, $only, true)
            : ($exam->is_active || $this->option('inactive')));

        // Pass 1: learn which words each department uses.
        $matcher = new QuestionSubjectMatcher();
        $this->eachQuestion(function (Question $question) use ($links, $exams, $matcher) {
            $department = $this->departmentOf($question, $links, $exams);
            if ($department !== null) {
                $matcher->learn($department, (string) $question->question_text, $this->optionTexts($question));
            }
        });

        $path = $this->option('output') ?: storage_path('logs/exam_content_scan_' . now()->format('Ymd_His') . '.csv');
        $file = @fopen($path, 'w');
        if ($file === false) {
            $this->error("Could not write to {$path}.");

            return self::FAILURE;
        }
        fwrite($file, "\xEF\xBB\xBF"); // Lets Excel read Amharic text.
        $this->row($file, ['exam_id', 'exam', 'department', 'premium', 'question_id', 'problem', 'question', 'options', 'marked_answer']);

        $summary = [];
        foreach ($reported as $exam) {
            $summary[$exam->id] = ['questions' => 0, 'suspect' => 0, 'wrong_subject' => 0];
            if ((int) $exam->total_time > self::MAX_MINUTES) {
                $this->row($file, [$exam->id, $exam->exam_title, $departments[$exam->department_id] ?? '', $exam->is_premium ? 'yes' : 'no', '', "Time limit is {$exam->total_time} minutes", '', '', '']);
            }
        }

        // Pass 2: check each question and report it under every exam it is in.
        $this->eachQuestion(function (Question $question) use ($links, $exams, $reported, $departments, $matcher, $file, &$summary) {
            $examIds = array_filter($links[(int) $question->id] ?? [], fn (int $id) => $reported->has($id));
            if ($examIds === []) {
                return;
            }

            $problems = $this->optionProblems($question);
            $department = $this->departmentOf($question, $links, $exams);
            $mismatch = $department === null ? null
                : $matcher->mismatch($department, (string) $question->question_text, $this->optionTexts($question));
            if ($mismatch !== null) {
                $problems[] = sprintf(
                    'Options from another subject: question sounds like %s, options sound like %s (strength %s)',
                    $departments[$mismatch['text_department']] ?? '?',
                    $departments[$mismatch['options_department']] ?? '?',
                    $mismatch['strength']
                );
            }

            foreach ($examIds as $examId) {
                $summary[$examId]['questions']++;
                if ($problems === []) {
                    continue;
                }
                $summary[$examId]['suspect']++;
                $summary[$examId]['wrong_subject'] += $mismatch === null ? 0 : 1;
                $exam = $exams[$examId];
                $this->row($file, [
                    $examId,
                    $exam->exam_title,
                    $departments[$exam->department_id] ?? '',
                    $exam->is_premium ? 'yes' : 'no',
                    $question->id,
                    implode('; ', $problems),
                    $this->plain($question->question_text),
                    $question->questionOptions->map(fn ($o) => trim($o->option_label . '. ' . $this->plain($o->option_text)))->implode(' | '),
                    $question->questionOptions->where('is_correct', true)->map(fn ($o) => trim($o->option_label . '. ' . $this->plain($o->option_text)))->implode(' | '),
                ]);
            }
        });
        fclose($file);

        $rows = collect($summary)
            ->filter(fn (array $s) => $s['suspect'] > 0)
            ->sortByDesc(fn (array $s) => [$s['wrong_subject'] / max(1, $s['questions']), $s['suspect']])
            ->map(fn (array $s, int $id) => [$id, Str::limit((string) $exams[$id]->exam_title, 45), $s['questions'], $s['wrong_subject'], $s['suspect']])
            ->values();

        $this->info(sprintf(
            'Checked %d exams and %d exam questions. %d exams have at least one suspect question.',
            count($summary),
            array_sum(array_column($summary, 'questions')),
            $rows->count()
        ));
        if ($rows->isNotEmpty()) {
            $this->table(['Exam', 'Title', 'Questions', 'Wrong subject', 'All suspect'], $rows->take(40)->all());
        }
        $this->line("Full list: {$path}");
        $this->line('Nothing in the database was changed. Suspect means "check this", not "this is wrong".');

        return self::SUCCESS;
    }

    private function eachQuestion(callable $check): void
    {
        Question::query()
            ->select(['id', 'question_text', 'question_type'])
            ->with(['questionOptions' => fn ($q) => $q->orderBy('option_label')->orderBy('id')])
            ->chunkById(self::CHUNK, fn ($questions) => $questions->each($check));
    }

    private function departmentOf(Question $question, array $links, $exams): ?int
    {
        foreach ($links[(int) $question->id] ?? [] as $examId) {
            if ($exams[$examId]->department_id) {
                return (int) $exams[$examId]->department_id;
            }
        }

        return null;
    }

    /** @return array<int, string> */
    private function optionTexts(Question $question): array
    {
        return $question->questionOptions->map(fn ($option) => (string) $option->option_text)->all();
    }

    /** @return array<int, string> */
    private function optionProblems(Question $question): array
    {
        if (! in_array(Str::lower((string) $question->question_type), self::SINGLE_ANSWER_TYPES, true)) {
            return [];
        }

        $problems = [];
        $options = $question->questionOptions;
        $texts = $options->map(fn ($o) => Str::lower($this->plain($o->option_text)));
        $filled = $texts->filter(fn (string $t) => $t !== '');
        $correct = $options->where('is_correct', true)->count();

        if ($this->plain($question->question_text) === '') {
            $problems[] = 'Question has no text';
        }
        if ($options->count() < 2) {
            $problems[] = 'Fewer than two options';
        } elseif ($correct !== 1) {
            $problems[] = $correct === 0 ? 'No right answer marked' : "{$correct} right answers marked";
        }
        // An option may be only a picture, so an <img> is not "empty".
        if ($options->contains(fn ($o) => $this->plain($o->option_text) === '' && stripos((string) $o->option_text, '<img') === false)) {
            $problems[] = 'Empty option';
        }
        if ($filled->unique()->count() < $filled->count()) {
            $problems[] = 'Same option twice';
        }

        return $problems;
    }

    private function plain($html): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    /** Write a CSV row. A leading apostrophe stops a spreadsheet running text as a formula. */
    private function row($file, array $cells): void
    {
        fputcsv($file, array_map(
            fn ($cell) => preg_match('/^[=+\-@]/', (string) $cell) ? "'" . $cell : (string) $cell,
            $cells
        ), ',', '"', '');
    }
}
