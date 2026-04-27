<?php

namespace Database\Seeders\Academic;

use Database\Seeders\Base\LegacyBaseSeeder;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\File;

class QuestionSeeder extends LegacyBaseSeeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run()
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('questions')) {
            $this->command->warn('Table questions does not exist. Skipping seeder.');
            return;
        }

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

        // This will automatically handle fragments if they exist, or fall back to the main dump
        $this->parseSqlStream('ofijancom_meeas.sql', $allHandlers);

        // Flush remaining
        if (!empty($batch)) {
            Question::upsert($batch, ['id'], ['question_text', 'question_type', 'topic_id', 'exam_id', 'points', 'explanation', 'updated_at']);
            $total += count($batch);
        }

        $this->command->info("Questions migrated successfully! Total: {$total}");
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
        if (! in_array($examId, $examIds) && count($examIds) > 0) {
            $examId = $examIds[0];
        }

        $questionText = $data['question_text'] ?? '';
        // Clean up HTML tags like <p>, <strong>, and <quillbot-extension-portal>
        $questionText = trim(strip_tags(html_entity_decode($questionText)));
        
        $topicId = ! empty($data['topic_id']) ? (int) $data['topic_id'] : 1;

        // Auto-categorize by keywords
        if ($topicId <= 1) {
            $text = strtolower($questionText);
            if (preg_match('/(calculate|solve|find x|equation|plus|minus|multiplied|divided|triangle|circle|square|geometry|algebra|calculus|integral|derivative|sum of|product of|ratio|percentage|probability|statistics|mean|median|mode)/', $text)) {
                $topicId = 3;
            } elseif (preg_match('/(grammar|verb|noun|adjective|adverb|pronoun|preposition|conjunction|interjection|sentence|spelling|vocabulary|literature|poem|novel|story|author|write|read|listen|speak|english)/', $text)) {
                $topicId = 4;
            } elseif (preg_match('/(biology|physics|chemistry|science|atom|molecule|cell|organism|species|ecosystem|planet|star|galaxy|universe|gravity|force|energy|reaction|chemical|acid|base|ph|laboratory|experiment|hypothesis|theory|evolution|dna|rna|protein|enzyme)/', $text)) {
                $topicId = 5;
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
            'explanation'   => isset($data['answer_description']) ? trim(strip_tags(html_entity_decode($data['answer_description']))) : null,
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
