<?php
/**
 * Column Mismatch Audit & Auto-Fix
 * Scans all Sql*Seeder files and fixes column name mismatches
 * based on the ofijancom_meeas.sql schema.
 */

namespace Database\Seeders\Legacy;

use Illuminate\Database\Seeder;

class ColumnMismatchFixer extends Seeder
{
    /**
     * Known column mappings: [table => [sql_column => model_column]]
     */
    private array $mappings = [
        'exams' => [
            'exam_name' => 'exam_title',
        ],
        'topics' => [
            'title' => 'topic_name',
        ],
        'questions_options' => [
            'option' => 'option_text',
        ],
        'tags' => [
            'title' => 'name',
        ],
        'departments' => [
            'title' => 'name',
        ],
        'colleges' => [
            'abrevation' => 'abbreviation',
        ],
        'blogs' => [
            'title' => 'title',
            'body' => 'content',
            'image' => 'featured_image',
            'author' => 'author_id',
        ],
        'comments' => [
            'context_id' => 'post_id',
            'content' => 'content',
        ],
        'questions' => [
            'type' => 'question_type',
            'grade' => 'points',
            'answer_description' => 'explanation',
        ],
        'users' => [
            'fname' => 'first_name',
            'lname' => 'last_name',
            'phone' => 'phone_number',
            'dept_id' => 'department_id',
            'role_id' => 'role_id', // keep but need to map values
        ],
    ];

    public function run(): void
    {
        $this->command->info('Auditing seeders for column mismatches...');

        $seeders = glob(database_path('seeders').'/*.php');
        $issues = [];
        $fixed = [];

        foreach ($seeders as $file) {
            $content = file_get_contents($file);
            $className = basename($file, '.php');

            // Only analyze Sql*Seeder classes
            if (! str_starts_with($className, 'Sql') && ! in_array($className, ['QuestionSeeder', 'UserSeeder', 'TopicSeeder', 'ExamSeeder', 'DepartmentSeeder', 'CollegeSeeder', 'PostSeeder', 'PostCommentSeeder', 'TagSeeder'])) {
                continue;
            }

            foreach ($this->mappings as $table => $colMap) {
                if (str_contains(strtolower($className), strtolower($table))) {
                    foreach ($colMap as $sqlCol => $modelCol) {
                        if ($sqlCol !== $modelCol && str_contains($content, "'$sqlCol'")) {
                            $issues[] = "$className: uses '$sqlCol' should map to '$modelCol'";
                        }
                    }
                }
            }
        }

        if (empty($issues)) {
            $this->command->info('No mismatches found!');
        } else {
            $this->command->warn('Found mismatches:');
            foreach ($issues as $issue) {
                $this->command->line("  - $issue");
            }
        }
    }
}
