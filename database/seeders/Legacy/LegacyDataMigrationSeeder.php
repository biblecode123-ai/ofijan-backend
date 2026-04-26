<?php

namespace Database\Seeders\Legacy;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Topic;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class LegacyDataMigrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Starting Legacy Data Migration...');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            Topic::withoutEvents(function () {
                $this->migrateTopics();
            });

            ExamCategory::withoutEvents(function () {
                $this->migrateCategories();
            });
            
            User::withoutEvents(function () {
                $this->migrateUsers();
            });
            
            Exam::withoutEvents(function () {
                $this->migrateExams();
            });
            
            Question::withoutEvents(function () {
                $this->migrateQuestions();
            });

            QuestionOption::withoutEvents(function () {
                $this->migrateOptions();
            });
            
            $this->command->info('Migration completed successfully!');
        } catch (\Exception $e) {
            $this->command->error('Migration failed: ' . $e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    protected function migrateTopics()
    {
        $this->command->info('Migrating Topics...');
        $count = 0;
        $this->parseSql('topics.sql', function ($data) use (&$count) {
            if (count($data) < 2) return;
            
            Topic::updateOrCreate(
                ['id' => $data[0]],
                [
                    'topic_name' => $this->clean($data[1]),
                    'is_active' => true,
                    'created_at' => $this->date($data[3] ?? null),
                    'updated_at' => $this->date($data[4] ?? null),
                ]
            );
            $count++;
        });
        $this->command->info("Migrated $count topics.");
    }

    protected function migrateCategories()
    {
        $this->command->info('Migrating Categories (from departments)...');
        $count = 0;
        $this->parseSql('departments.sql', function ($data) use (&$count) {
            if (count($data) < 2) return;
            
            $name = $this->clean($data[1]);
            $id = $data[0];
            ExamCategory::updateOrCreate(
                ['id' => $id],
                [
                    'name' => $name,
                    'slug' => Str::slug($name) . '-' . $id,
                    'created_at' => $this->date($data[3] ?? null),
                    'updated_at' => $this->date($data[4] ?? null),
                ]
            );
            $count++;
        });
        $this->command->info("Migrated $count categories.");
    }

    protected function migrateUsers()
    {
        $this->command->info('Migrating Users...');
        $count = 0;
        $this->parseSql('users.sql', function ($data) use (&$count) {
            if (count($data) < 8) return;

            // Mapping: id, fname, lname, email, phone, dept_id, password, role_id...
            $roleMap = [1 => 'admin', 2 => 'student', 3 => 'encoder'];
            $roleId = (int)$data[7];
            $role = $roleMap[$roleId] ?? 'student';

            $email = $this->clean($data[3]);
            $id = $data[0];

            if (empty($email)) {
                $email = "user-{$id}@example.com";
            }

            // Handle duplicate emails or registration numbers used as emails
            $existing = User::where('email', $email)->where('id', '!=', $id)->first();
            if ($existing) {
                if (str_contains($email, '@')) {
                    $email = str_replace('@', "-dup-{$id}@", $email);
                } else {
                    $email = $email . "-dup-" . $id;
                }
            }

            User::updateOrCreate(
                ['id' => $id],
                [
                    'name' => $this->clean($data[1]) . ' ' . $this->clean($data[2]),
                    'email' => $email,
                    'password' => $this->clean($data[6]),
                    'role' => $role,
                    'created_at' => $this->date($data[10] ?? null),
                    'updated_at' => $this->date($data[11] ?? null),
                ]
            );
            $count++;
        });
        $this->command->info("Migrated $count users.");
    }

    protected function migrateExams()
    {
        $this->command->info('Migrating Exams...');
        $count = 0;
        $this->parseSql('exams.sql', function ($data) use (&$count) {
            if (count($data) < 11) return;

            // Mapping: id, department_id, teacher_id, exam_name, description, exam_type, exam_date, exam_duration, ...
            $title = $this->clean($data[3]);
            if (empty($title)) $title = "Exam " . $data[0];

            $duration = $this->clean($data[7]);
            $time = (int) preg_replace('/[^0-9]/', '', $duration) ?: 60;

            $userId = (int)$data[2];
            // Fallback for created_by if user doesn't exist
            if ($userId > 0 && !User::where('id', $userId)->exists()) {
                $userId = 1;
            }

            Exam::updateOrCreate(
                ['id' => $data[0]],
                [
                    'category_id' => $data[1],
                    'exam_title' => $title,
                    'description' => $this->clean($data[4]),
                    'password' => $this->clean($data[10]),
                    'total_time' => $time,
                    'created_by' => $userId ?: 1,
                    'is_active' => (bool)$data[9],
                    'created_at' => $this->date($data[11] ?? null),
                    'updated_at' => $this->date($data[12] ?? null),
                ]
            );
            $count++;
        });
        $this->command->info("Migrated $count exams.");
    }

    protected function migrateQuestions()
    {
        $this->command->info('Migrating Questions (this may take a while)...');
        $count = 0;
        $this->parseSql('questions.sql', function ($data) use (&$count) {
            if (count($data) < 8) return;

            $userId = (int)$data[2];
            if ($userId > 0 && !User::where('id', $userId)->exists()) {
                $userId = 1;
            }

            // Mapping: id, exam_id, teacher_id, question_text, grade, department_id, type, answer_description...
            $questionText = $this->clean($data[3]);
            if (empty($questionText)) return;

            $question = Question::updateOrCreate(
                ['id' => $data[0]],
                [
                    'created_by' => $userId ?: 1, 
                    'question_text' => $questionText,
                    'question_type' => 'multiple_choice',
                    'explanation' => $this->clean($data[7]),
                    'topic_id' => $this->clean($data[9] ?? null) ?: 1,
                    'approved' => true,
                    'points' => 1,
                    'created_at' => $this->date($data[10] ?? null),
                    'updated_at' => $this->date($data[11] ?? null),
                ]
            );

            // relationship via pivot table
            $examId = $this->clean($data[1]);
            if ($examId) {
                DB::table('exam_questions')->updateOrInsert(
                    ['exam_id' => $examId, 'question_id' => $data[0]],
                    ['points' => 1]
                );
            }
            
            $count++;
            if ($count % 500 == 0) $this->command->info("Processed $count questions...");
        });
        $this->command->info("Migrated $count questions.");
    }

    protected function migrateOptions()
    {
        $this->command->info('Migrating Options...');
        $count = 0;
        $this->parseSql('questions_options.sql', function ($data) use (&$count) {
            if (count($data) < 4) return;

            // Mapping: id, question_id, option_text, is_correct...
            $optionText = $this->clean($data[2]);
            if (empty($optionText)) return;

            QuestionOption::updateOrCreate(
                ['id' => $data[0]],
                [
                    'question_id' => $this->clean($data[1]),
                    'option_text' => $optionText,
                    'is_correct' => (bool)$data[3],
                ]
            );
            $count++;
            if ($count % 1000 == 0) $this->command->info("Processed $count options...");
        });
        $this->command->info("Migrated $count options.");
    }

    /**
     * Parse SQL file line by line and extract INSERT values.
     */
    protected function parseSql($filename, $callback)
    {
        $path = base_path('database/sql_splits/' . $filename);
        if (!File::exists($path)) {
            $this->command->warn("File not found: $path");
            return;
        }

        $handle = fopen($path, 'r');
        $inInsert = false;
        $buffer = '';

        while (($line = fgets($handle)) !== false) {
            $trimmedLine = trim($line);
            
            // Skip comments and structure
            if (empty($trimmedLine) || str_starts_with($trimmedLine, '--')) continue;
            if (str_starts_with($trimmedLine, 'INSERT INTO')) {
                $inInsert = true;
                $buffer = '';
                continue;
            }
            if (str_starts_with($trimmedLine, 'ALTER TABLE') || str_starts_with($trimmedLine, 'COMMIT') || str_starts_with($trimmedLine, 'START TRANSACTION')) {
                $inInsert = false;
                continue;
            }

            if ($inInsert) {
                $buffer .= $line;
                
                // Heuristic for end of a complete VALUES row: 
                // A line that ends with ), or ); is usually the end of a record.
                if (preg_match('/\),\s*$/', $trimmedLine) || preg_match('/\);\s*$/', $trimmedLine)) {
                    // Try to extract content between first ( and last )
                    $buffer = trim($buffer);
                    $firstBracket = strpos($buffer, '(');
                    $lastBracket = strrpos($buffer, ')');
                    
                    if ($firstBracket !== false && $lastBracket !== false && $lastBracket > $firstBracket) {
                        $content = substr($buffer, $firstBracket + 1, $lastBracket - $firstBracket - 1);
                        // Using str_getcsv to parse the SQL values
                        $values = str_getcsv($content, ",", "'", "\\");
                        if ($values && count($values) > 0) {
                            $callback($values);
                        }
                    }
                    $buffer = ''; // Clear buffer for next record
                }
            }
        }
        fclose($handle);
    }

    protected function clean($value)
    {
        $value = trim($value);
        if ($value === 'NULL' || $value === 'null' || $value === null) return null;
        return trim($value, "'");
    }

    protected function date($value)
    {
        $val = $this->clean($value);
        if (!$val || $val === '0000-00-00 00:00:00' || $val === '0000-00-00') {
            return now();
        }
        
        try {
            return \Carbon\Carbon::parse($val);
        } catch (\Exception $e) {
            return now();
        }
    }
}
