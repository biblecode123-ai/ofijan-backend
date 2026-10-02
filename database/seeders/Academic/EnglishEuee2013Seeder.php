<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * 2013 E.C. (2020/2021 G.C.) Ethiopian University Entrance Examination — English.
 *
 * Parses the rawdat source file directly (two formats: plain "N." blocks for
 * Q1-50, markdown "## Question N" blocks for Q51-112). Every question carries
 * its answer key, per-question topic, and explanation from the source.
 *
 * Contract with the exam engine: questions only "exist" for an exam when the
 * exam_questions pivot row is present — the pivot is written for every question.
 * Re-runnable: previous seed of this exam is cleared before re-inserting.
 * The category is resolved by slug from the database (never a hardcoded id).
 */
class EnglishEuee2013Seeder extends Seeder
{
    private const SOURCE = 'rawdat/2013_E_C_20202021_G_C_Ethiopian_University_Entrance_Examination.txt';

    private const EXAM_TITLE = '2013 E.C. English University Entrance Examination';

    private const CATEGORY_SLUGS = ['exit-exam', 'coc', 'gat'];

    public function run(): void
    {
        $sourcePath = base_path(self::SOURCE);
        if (! is_file($sourcePath)) {
            $sourcePath = database_path(self::SOURCE); // fallback: database/rawdat/…
        }
        if (! is_file($sourcePath)) {
            $this->command->error('Source file not found: ' . self::SOURCE);

            return;
        }

        $questions = $this->parseSource((string) file_get_contents($sourcePath));

        if ($questions === []) {
            $this->command->error('No questions parsed from source file — aborting.');

            return;
        }

        $category = ExamCategory::query()
            ->whereIn('slug', self::CATEGORY_SLUGS)
            ->orderByRaw('FIELD(slug, \'' . implode('\', \'', self::CATEGORY_SLUGS) . '\')')
            ->first()
            ?? ExamCategory::query()->orderBy('id')->first();

        if (! $category) {
            $this->command->error('No exam categories found! Run a category seeder first.');

            return;
        }

        $creatorId = (int) (DB::table('users')->orderBy('id')->value('id'));
        if ($creatorId === 0) {
            $this->command->error('No users exist — exams.created_by needs a valid user. Run the user seeder first.');

            return;
        }

        $exam = Exam::withTrashed()->where('exam_title', self::EXAM_TITLE)->first();

        if ($exam === null) {
            $examData = [
                'exam_title' => self::EXAM_TITLE,
                'category_id' => $category->id,
                'total_time' => 120, // minutes (C-1 unit contract)
                'is_active' => true,
                'created_by' => $creatorId,
            ];
            if (Schema::hasColumn('exams', 'audience')) {
                $examData['audience'] = 'public';
            }
            $exam = Exam::create($examData);
        } elseif ($exam->trashed()) {
            $exam->restore();
        }

        $fallbackTopic = Topic::query()->firstOrCreate(
            ['topic_name' => 'English'],
            ['order_index' => 0, 'is_active' => true]
        );

        // Ensure the category assignment matches the current slug resolution
        // even for a pre-existing exam row (old bug: hardcoded category_id => 1).
        if ((int) $exam->category_id !== (int) $category->id) {
            $exam->update(['category_id' => $category->id]);
        }

        DB::beginTransaction();
        try {
            // Idempotent: clear the previous seed of this exam before re-inserting.
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $labels = ['a', 'b', 'c', 'd'];
            $order = 1;
            $topicCache = [];

            foreach ($questions as $q) {
                // Per-question topic from the source → sub_topic_id via a
                // dedicated sub-topics table when it exists; otherwise the
                // shared English topic keeps topic_id satisfied (nullable).
                $subTopicId = null;
                if ($q['topic'] !== null && $q['topic'] !== '') {
                    $topicCache[$q['topic']] ??= $this->resolveSubTopic($q["topic"], $fallbackTopic);
                    $subTopicId = $topicCache[$q['topic']];
                }

                $qId = DB::table('questions')->insertGetId([
                    'topic_id' => $fallbackTopic->id,
                    'sub_topic_id' => $subTopicId,
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'answer' => $q['answer_letter'],
                    'points' => 1,
                    'explanation' => $q['explanation'],
                    'created_by' => $creatorId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $i => $optText) {
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_label' => $labels[$i] ?? null,
                        'option_text' => $optText,
                        'is_correct' => ($i === $q['answer_index']) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // The exam engine reads this pivot — without it the exam serves
                // zero questions (the "No questions available" failure family).
                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $qId,
                    'order_number' => $order++,
                ]);
            }

            DB::commit();
            $this->command->info('Seeded ' . count($questions) . ' questions for exam #' . $exam->id . ' ("' . self::EXAM_TITLE . '") in category "' . $category->slug . '".');
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Parse both source formats into a uniform question shape:
     * [text, options[4], answer_letter, answer_index, topic, explanation].
     */
    private function parseSource(string $content): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $content) ?: [];
        $blocks = [];
        $current = null;

        foreach ($lines as $line) {
            $isPlain = preg_match('/^(\d+)\.\s+(\S.*)$/', $line, $m) === 1;
            $isMd = preg_match('/^##\s+Question\s+(\d+)\s*$/i', $line, $m2) === 1;

            if ($isPlain || $isMd) {
                if ($current !== null) {
                    $blocks[] = $current;
                }
                $current = ['number' => (int) ($m[1] ?? $m2[1] ?? 0), 'body' => []];
                // Plain format: the question text follows the number on the same line.
                if ($isPlain) {
                    $current['body'][] = $m[2];
                }
                continue;
            }

            if ($current !== null) {
                $current['body'][] = $line;
            }
        }
        if ($current !== null) {
            $blocks[] = $current;
        }

        $questions = [];
        foreach ($blocks as $block) {
            $parsed = $this->parseBlock($block['body']);
            if ($parsed !== null) {
                $parsed['number'] = $block['number'];
                $questions[] = $parsed;
            }
        }

        return $questions;
    }

    /**
     * Parse one question block body into its fields. Returns null when the
     * block lacks the structural markers (headers, blank separators).
    /**
     * Parse one question block body. Single-pass line classification with no
     * section state — robust to wrapped/multi-line structures in the source.
    /**
     * Parse one question block body. Line classification with a lightweight
     * section state — option letters only count after the "Options:" label,
     * so arrangement-style passages (a./b./c. sentence lists) never leak in.
     */
    private function parseBlock(array $lines): ?array
    {
        $text = [];
        $options = [];
        $answerLetter = null;
        $topic = null;
        $explanation = null;
        $section = 'text';
        $mdExplNext = false;

        foreach ($lines as $rawLine) {
            $line = trim($rawLine);
            if ($line === '' || $line === '---') {
                continue;
            }

            // Markdown labels (**Answer:** / **Topic:** / **Explanation:**)
            // with content on the same line or the following line(s).
            if (preg_match('/^\*\*(Answer|Topic|Explanation):\*\*\s*(.*)$/u', $line, $m) === 1) {
                if ($m[1] === 'Answer') {
                    if (trim($m[2]) !== '') {
                        $this->assignAnswer(trim($m[2]), $answerLetter);
                    }
                } elseif ($m[1] === 'Topic') {
                    $topic = trim($m[2]) !== '' ? trim($m[2]) : null;
                    $mdExplNext = true;
                } else {
                    if (trim($m[2]) !== '') {
                        $explanation = trim($m[2]);
                    }
                    $mdExplNext = true;
                }
                continue;
            }

            if ($mdExplNext && $explanation === null) {
                $explanation = $line;
                $mdExplNext = false;
                continue;
            }

            // ✅ Answer: X (plain format)
            if (preg_match('/^✅\s*Answer:\s*(.+)$/u', $line, $am) === 1) {
                $this->assignAnswer(trim($am[1]), $answerLetter);
                $section = 'after';
                continue;
            }

            // 📘 Topic: … (plain format)
            if (preg_match('/^📘\s*Topic:\s*(.+)$/u', $line, $tm) === 1) {
                $topic = trim($tm[1]);
                $section = 'after';
                continue;
            }

            // 📝 Explanation: … (plain format)
            if (preg_match('/^📝\s*Explanation:\s*(.+)$/u', $line, $em) === 1) {
                $explanation = trim($em[1]);
                $section = 'after';
                continue;
            }

            // "Options:" / "**Options:**" label switches into option mode
            if (preg_match('/^(\*\*)?Options:?(\*\*)?$/i', $line) === 1) {
                $section = 'options';
                continue;
            }

            if ($section === 'options') {
                if (preg_match('/^[\*\-]?\s*([A-Da-d])[\.\)]\s*(.+)$/u', $line, $om) === 1) {
                    $options[] = trim($om[2]);
                }
                continue;
            }

            $text[] = $line;
        }

        $text = array_values(array_filter($text, fn ($v) => $v !== ''));

        if ($text === [] || count($options) < 2 || $answerLetter === null) {
            return null;
        }

        return [
            'text' => implode(' ', $text),
            'options' => $options,
            'answer_letter' => strtoupper($answerLetter),
            'answer_index' => ord(strtoupper($answerLetter)) - ord('A'),
            'topic' => $topic,
            'explanation' => $explanation,
        ];
    }
    private function assignAnswer(string $val, ?string &$answerLetter): void
    {
        if (preg_match('/^([A-Da-d])\b/u', trim($val), $lm) === 1) {
            $answerLetter = strtoupper($lm[1]);
        }
    }
    private function resolveSubTopic(string $topicName, Topic $fallbackTopic): ?int
    {
        if (! Schema::hasTable('sub_topics')) {
            return null;
        }

        $columns = collect(DB::select('SHOW COLUMNS FROM sub_topics'))->pluck('Field');

        if (! $columns->contains('name')) {
            return null;
        }

        $id = DB::table('sub_topics')->where('topic_name', $topicName)->value('id');
        if ($id !== null) {
            return (int) $id;
        }

        $insert = ['name' => $topicName, 'topic_id' => $fallbackTopic->id];
        if ($columns->contains('sort_order')) {
            $insert['sort_order'] = 0;
        }
        if ($columns->contains('is_active')) {
            $insert['is_active'] = true;
        }

        return (int) DB::table('sub_topics')->insertGetId($insert);
    }
}

