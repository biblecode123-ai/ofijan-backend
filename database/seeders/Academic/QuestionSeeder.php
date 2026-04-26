<?php

namespace Database\Seeders\Academic;

use Database\Seeders\Base\LegacyBaseSeeder;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\File;

class QuestionSeeder extends LegacyBaseSeeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run()
    {
        $topicIds = Topic::pluck('id')->toArray();
        $examIds = Exam::pluck('id')->toArray();
        $adminId = \App\Models\User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->first()->id ?? 1;

        $batch = [];
        $batchSize = 500;
        $total = 0;

        $allHandlers = [
            'questions' => function ($data) use ($topicIds, $examIds, $adminId, &$batch, &$total, $batchSize) {
                $this->processQuestion($data, 'multiple_choice', $topicIds, $examIds, $adminId, $batch, $total, $batchSize);
            },
            'tfquestions' => function ($data) use ($topicIds, $examIds, $adminId, &$batch, &$total, $batchSize) {
                $this->processQuestion($data, 'true_false', $topicIds, $examIds, $adminId, $batch, $total, $batchSize, 1000000);
            },
            'bsquestions' => function ($data) use ($topicIds, $examIds, $adminId, &$batch, &$total, $batchSize) {
                $this->processQuestion($data, 'blank', $topicIds, $examIds, $adminId, $batch, $total, $batchSize, 2000000);
            },
            'equestions' => function ($data) use ($topicIds, $examIds, $adminId, &$batch, &$total, $batchSize) {
                $this->processQuestion($data, 'essay', $topicIds, $examIds, $adminId, $batch, $total, $batchSize, 3000000);
            },
        ];

        // Use fragment files for specific question types if they exist
        $fragments = ['tfquestions', 'bsquestions', 'equestions'];
        $mainHandlers = [];
        foreach ($allHandlers as $table => $handler) {
            $fragmentPath = database_path("sql_splits/{$table}.sql");
            if (in_array($table, $fragments) && File::exists($fragmentPath)) {
                $this->command->info("Streaming migration from {$table}.sql...");
                $this->parseSqlStream("{$table}.sql", [$table => $handler]);
            } else {
                $mainHandlers[$table] = $handler;
            }
        }

        // Process the main dump for remaining tables (primarily 'questions')
        if (!empty($mainHandlers)) {
            $mainDump = base_path('ofijancom_meeas.sql');
            if (!File::exists($mainDump)) {
                $this->command->warn("Main dump not found: {$mainDump}. Skipping tables: " . implode(', ', array_keys($mainHandlers)));
            } else {
                $this->command->info("Streaming migration from ofijancom_meeas.sql (main dump)...");
                $this->streamFromMainDump($mainDump, $mainHandlers);
            }
        }

        // Flush remaining
        if (!empty($batch)) {
            Question::upsert($batch, ['id'], ['question_text', 'question_type', 'topic_id', 'exam_id', 'points', 'explanation', 'updated_at']);
            $total += count($batch);
        }

        $this->command->info("Questions migrated successfully! Total: {$total}");
    }

    /**
     * Stream and parse the main dump file directly, processing only specified handlers.
     * This avoids the fragment-detection recursion issues.
     */
    private function streamFromMainDump(string $path, array $handlers)
    {
        $handle = fopen($path, "r");
        $buffer = "";
        $currentTable = null;
        $columns = [];

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if (empty($line) || str_starts_with($line, '--') || str_starts_with($line, '/*')) {
                continue;
            }

            // Detect start of INSERT
            if (preg_match('/^INSERT INTO `?(\w+)`?\s+\((.*?)\)/i', $line, $matches)) {
                $tableName = $matches[1];
                if (isset($handlers[$tableName])) {
                    if ($currentTable) {
                        $this->processRemainingBuffer($buffer, $columns, $handlers[$currentTable]);
                    }

                    $currentTable = $tableName;
                    $columns = array_map(fn($col) => trim($col, '`" '), explode(',', $matches[2]));

                    if (preg_match('/VALUES/i', $line)) {
                        $buffer = substr($line, strpos(strtoupper($line), 'VALUES') + 6);
                    } else {
                        $buffer = "";
                    }
                } else {
                    $currentTable = null;
                    $buffer = "";
                }
                continue;
            }

            if ($currentTable) {
                if (empty($buffer) && preg_match('/^\s*VALUES/i', $line)) {
                    $buffer = substr($line, strpos(strtoupper($line), 'VALUES') + 6);
                    continue;
                }

                if (empty($buffer) && !preg_match('/^\s*VALUES/i', $line) && !str_contains($line, '(')) {
                    continue;
                }

                $buffer .= " " . $line;

                if (str_contains($line, ';') || strlen($buffer) > 100000) {
                    $foundSemicolon = false;
                    $rows = $this->tokenizeRows($buffer, $foundSemicolon);
                    foreach ($rows as $rowStr) {
                        $values = $this->splitMigrationValues($rowStr);
                        if (count($values) === count($columns)) {
                            $handlers[$currentTable](array_combine($columns, $values));
                        }
                    }

                    if ($foundSemicolon) {
                        $currentTable = null;
                        $buffer = "";
                    } else {
                        $lastParen = strrpos($buffer, ')');
                        if ($lastParen !== false) {
                            $buffer = substr($buffer, $lastParen + 1);
                        }
                    }
                }
            }
        }
        fclose($handle);
    }
}

        // Flush remaining
        if (!empty($batch)) {
            Question::upsert($batch, ['id'], ['question_text', 'question_type', 'topic_id', 'exam_id', 'points', 'explanation', 'updated_at']);
            $total += count($batch);
        }

        $this->command->info("Questions migrated successfully! Total: {$total}");
    }

    /**
     * Stream and parse the main dump file directly, processing only handlers we need.
     * This bypasses the fragment-detection logic which may skip the main file incorrectly.
     */
    private function streamFromMainDump(string $path, array $handlers)
    {
        $handle = fopen($path, "r");
        $buffer = "";
        $currentTable = null;
        $columns = [];

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if (empty($line) || str_starts_with($line, '--') || str_starts_with($line, '/*')) {
                continue;
            }

            // Detect start of INSERT
            if (preg_match('/^INSERT INTO `?(\w+)`?\s+\((.*?)\)/i', $line, $matches)) {
                $tableName = $matches[1];
                if (isset($handlers[$tableName])) {
                    if ($currentTable) {
                        $this->processRemainingBuffer($buffer, $columns, $handlers[$currentTable]);
                    }

                    $currentTable = $tableName;
                    $columns = array_map(fn($col) => trim($col, '`" '), explode(',', $matches[2]));

                    if (preg_match('/VALUES/i', $line)) {
                        $buffer = substr($line, strpos(strtoupper($line), 'VALUES') + 6);
                    } else {
                        $buffer = "";
                    }
                } else {
                    $currentTable = null;
                    $buffer = "";
                }
                continue;
            }

            if ($currentTable) {
                if (empty($buffer) && preg_match('/^\s*VALUES/i', $line)) {
                    $buffer = substr($line, strpos(strtoupper($line), 'VALUES') + 6);
                    continue;
                }

                if (empty($buffer) && !preg_match('/^\s*VALUES/i', $line) && !str_contains($line, '(')) {
                    continue;
                }

                $buffer .= " " . $line;

                if (str_contains($line, ';') || strlen($buffer) > 100000) {
                    $foundSemicolon = false;
                    $rows = $this->tokenizeRows($buffer, $foundSemicolon);
                    foreach ($rows as $rowStr) {
                        $values = $this->splitMigrationValues($rowStr);
                        if (count($values) === count($columns)) {
                            $handlers[$currentTable](array_combine($columns, $values));
                        }
                    }

                    if ($foundSemicolon) {
                        $currentTable = null;
                        $buffer = "";
                    } else {
                        $lastParen = strrpos($buffer, ')');
                        if ($lastParen !== false) {
                            $buffer = substr($buffer, $lastParen + 1);
                        }
                    }
                }
            }
        }
        fclose($handle);
    }

    private function processQuestion($data, $type, $topicIds, $examIds, $adminId, &$batch, &$total, $batchSize, $idOffset = 0)
    {
        static $seen = 0;
        $seen++;
        if ($seen % 1000 === 0) {
            $this->command->info("Processed {$seen} rows so far...");
        }

        if (empty($data['question_text'])) {
            return;
        }

        $examId = ! empty($data['exam_id']) ? (int) $data['exam_id'] : (count($examIds) > 0 ? $examIds[0] : 1);
        // Fallback if exam doesn't exist yet
        if (! in_array($examId, $examIds) && count($examIds) > 0) {
            $examId = $examIds[0];
        }

        $questionText = $data['question_text'] ?? '';
        $topicId = ! empty($data['topic_id']) ? (int) $data['topic_id'] : 1;
        
        // Categorize by keywords if topic is default (1) or 0
        if ($topicId <= 1) {
            $text = strtolower($questionText);
            if (preg_match('/(calculate|solve|find x|equation|plus|minus|multiplied|divided|triangle|circle|square|geometry|algebra|calculus|integral|derivative|sum of|product of|ratio|percentage|probability|statistics|mean|median|mode)/', $text)) {
                $topicId = 3; // Mathematics
            } elseif (preg_match('/(grammar|verb|noun|adjective|adverb|pronoun|preposition|conjunction|interjection|sentence|spelling|vocabulary|literature|poem|novel|story|author|write|read|listen|speak|english)/', $text)) {
                $topicId = 4; // English
            } elseif (preg_match('/(biology|physics|chemistry|science|atom|molecule|cell|organism|species|ecosystem|planet|star|galaxy|universe|gravity|force|energy|reaction|chemical|acid|base|ph|laboratory|experiment|hypothesis|theory|evolution|dna|rna|protein|enzyme)/', $text)) {
                $topicId = 5; // Science
            }
        }

        if (! in_array($topicId, $topicIds)) {
            $topicId = 1;
        }

        $batch[] = [
            'id'            => (int) $data['id'] + $idOffset,
            'question_text' => $questionText,
            'question_type' => $type,
            'topic_id'      => $topicId,
            'exam_id'       => $examId,
            'points'        => (int) ($data['grade'] ?? 1),
            'explanation'   => $data['answer_description'] ?? null,
            'approved'      => true,
            'created_by'    => $adminId,
            'created_at'    => $this->parseDate($data['created_at'] ?? null),
            'updated_at'    => $this->parseDate($data['updated_at'] ?? null),
        ];

        if (count($batch) >= $batchSize) {
            Question::upsert($batch, ['id'], ['question_text', 'question_type', 'topic_id', 'exam_id', 'points', 'explanation', 'updated_at']);
            $total += count($batch);
            $batch = [];
        }
    }
}
