<?php

namespace App\Console\Commands;

use App\Services\Question\QuestionMappingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Gives every question that has a curriculum place an approved primary row in
 * question_curriculum_mappings, copied from its own columns. The columns are
 * not changed. Safe to run more than once. Without --apply it only counts.
 */
class BackfillQuestionCurriculumMappings extends Command
{
    protected $signature = 'questions:backfill-curriculum-mappings {--apply : Write the rows (otherwise only count)} {--chunk=500}';

    protected $description = 'Create primary curriculum mapping rows from each question\'s course, chapter, topic and subtopic columns';

    public function handle(QuestionMappingService $mappings): int
    {
        if (! $mappings->available()) {
            $this->error('The question_curriculum_mappings table does not exist yet.');

            return self::FAILURE;
        }

        $base = DB::table('questions')
            ->where(fn ($q) => $q->whereNotNull('course_id')->orWhereNotNull('chapter_id')
                ->orWhereNotNull('topic_id')->orWhereNotNull('sub_topic_id'))
            ->whereNotExists(fn ($q) => $q->select(DB::raw(1))->from('question_curriculum_mappings as m')
                ->whereColumn('m.question_id', 'questions.id')
                ->where('m.role', 'primary')->where('m.status', 'approved'));

        $todo = (clone $base)->count();
        $this->info("Questions with a curriculum place and no primary mapping row: {$todo}");

        if (! $this->option('apply')) {
            $this->line('Dry run. Re-run with --apply to create the rows.');

            return self::SUCCESS;
        }

        $done = 0;
        $chunk = max(50, (int) $this->option('chunk'));
        (clone $base)->orderBy('id')->select('id')->chunkById($chunk, function ($rows) use ($mappings, &$done) {
            $done += $mappings->syncPrimaryFromQuestions($rows->pluck('id')->all(), 'legacy');
            $this->line("  ... {$done} rows written");
        });

        $this->info("Done. Rows written: {$done}");

        return self::SUCCESS;
    }
}
