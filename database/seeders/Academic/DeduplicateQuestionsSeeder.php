<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeduplicateQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Starting question deduplication by question_text...');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            // Find duplicate question texts
            $duplicates = DB::table('questions')
                ->select('question_text', DB::raw('COUNT(*) as count'), DB::raw('MIN(id) as canonical_id'))
                ->whereNull('deleted_at')
                ->groupBy('question_text')
                ->having('count', '>', 1)
                ->get();

            $totalProcessed = 0;

            foreach ($duplicates as $dup) {
                $canonicalId = $dup->canonical_id;
                
                // Get all duplicate IDs for this question_text excluding the canonical one
                $duplicateIds = DB::table('questions')
                    ->where('question_text', $dup->question_text)
                    ->where('id', '!=', $canonicalId)
                    ->pluck('id')
                    ->toArray();

                if (empty($duplicateIds)) {
                    continue;
                }

                // Re-point foreign keys
                $tables = [
                    'exam_questions' => 'question_id',
                    'student_answers' => 'question_id',
                    'question_statistics' => 'question_id',
                    'option_statistics' => 'question_id',
                    'question_images' => 'question_id',
                    'essay_answers' => 'question_id',
                    'blank_answers' => 'question_id',
                    'matching_pairs' => 'question_id',
                    'question_related' => 'question_id',
                ];

                foreach ($tables as $table => $column) {
                    if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
                        // Handle potential unique constraint collisions (e.g. exam_questions pivot)
                        foreach ($duplicateIds as $dupId) {
                            try {
                                DB::table($table)
                                    ->where($column, $dupId)
                                    ->update([$column => $canonicalId]);
                            } catch (\Exception $e) {
                                // If update causes unique constraint violation, delete the duplicate row
                                DB::table($table)->where($column, $dupId)->delete();
                            }
                        }
                    }
                }

                // Options must NOT be re-pointed onto the canonical question:
                // that would give it two full sets of options (duplicate labels,
                // the same text marked both correct and wrong). Keep the
                // canonical options and drop the duplicates' ones instead —
                // unless the canonical question has no options at all.
                $canonicalHasOptions = DB::table('question_options')
                    ->where('question_id', $canonicalId)
                    ->exists();

                foreach ($duplicateIds as $dupId) {
                    if ($canonicalHasOptions) {
                        DB::table('question_options')->where('question_id', $dupId)->delete();
                    } else {
                        DB::table('question_options')
                            ->where('question_id', $dupId)
                            ->update(['question_id' => $canonicalId]);
                    }
                }

                // Handle question_related.related_question_id if table exists
                if (\Illuminate\Support\Facades\Schema::hasTable('question_related')) {
                    foreach ($duplicateIds as $dupId) {
                        DB::table('question_related')
                            ->where('related_question_id', $dupId)
                            ->update(['related_question_id' => $canonicalId]);
                    }
                }

                // Delete duplicate questions
                DB::table('questions')->whereIn('id', $duplicateIds)->delete();
                $totalProcessed += count($duplicateIds);
            }

            $this->command->info("Deduplication complete. Removed {$totalProcessed} duplicate question records.");

        } catch (\Exception $e) {
            $this->command->error('Error during question deduplication: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
