<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

function generateExplanation(string $questionText, string $correctOptionText, string $topicName): string
{
    $q = strtolower(trim($questionText));
    $a = trim($correctOptionText);

    // Marketing questions
    if ($topicName === 'Marketing and Sales Management') {
        if (preg_match('/^(which|what).*(form|source|method|approach|strategy)/i', $questionText)) {
            return "The correct answer is '{$a}'. This is a recognized marketing concept that applies to the scenario described in the question.";
        }
        if (preg_match('/except|not|incorrect/i', $questionText)) {
            return "All options except '{$a}' are valid. The question asks for the exception, making '{$a}' the correct choice.";
        }
        if (preg_match('/^(cognitive|post.purchase|need|information|evaluation)/i', $questionText)) {
            return "In the buyer decision process, '{$a}' is the stage where this concept occurs. This is a fundamental marketing principle.";
        }
        return "'{$a}' is correct because it directly addresses the marketing concept or principle being tested in this question.";
    }

    // Biology questions
    if ($topicName === 'Biology') {
        if (preg_match('/which|what|identify|name/i', $questionText)) {
            return "'{$a}' is the correct biological entity or process described in the question. This is a key concept in biology.";
        }
        return "'{$a}' is the correct answer based on biological principles. This concept is fundamental to understanding the topic.";
    }

    // English questions
    if ($topicName === 'English') {
        if (preg_match('/meaning|synonym|definition/i', $questionText)) {
            return "The word or phrase in the question means '{$a}'. This is the correct synonym or definition.";
        }
        if (preg_match('/passage|paragraph|text/i', $questionText)) {
            return "Based on the reading passage, '{$a}' is the correct answer. The passage directly supports this interpretation.";
        }
        if (preg_match('/grammar|tense|voice|form/i', $questionText)) {
            return "'{$a}' is the correct grammatical form. This follows standard English grammar rules.";
        }
        if (preg_match('/dialogue|conversation|response/i', $questionText)) {
            return "'{$a}' is the most appropriate response in this conversational context.";
        }
        return "'{$a}' is the correct answer. This follows standard English language conventions.";
    }

    // Mathematics (Natural) questions
    if ($topicName === 'Mathematics (Natural)') {
        if (preg_match('/calculate|solve|find|compute|value/i', $questionText)) {
            return "Solving the mathematical expression in the question yields '{$a}'. This is the calculated result.";
        }
        if (preg_match('/which|what|identify/i', $questionText)) {
            return "'{$a}' is the correct mathematical concept or value as described in the question.";
        }
        return "'{$a}' is the correct mathematical answer derived from the principles applied in this problem.";
    }

    // Environmental Science questions
    if ($topicName === 'Environmental Science') {
        if (preg_match('/which|what|identify/i', $questionText)) {
            return "'{$a}' is the correct environmental science concept. This is a key principle in understanding environmental systems.";
        }
        return "'{$a}' is the correct answer based on environmental science principles.";
    }

    // Mathematics (Amharic) questions
    if ($topicName === 'Mathematics') {
        return "'{$a}' is the correct mathematical answer.";
    }

    // Amharic language questions
    if ($topicName === 'Amharic') {
        return "'{$a}' is the correct answer in Amharic language studies.";
    }

    // Gibire-Geb (civic/ethics) questions
    if ($topicName === 'Gibire-Geb') {
        return "'{$a}' is the correct answer in civic and ethical education.";
    }

    return "'{$a}' is the correct answer for this question.";
}

// Get all questions without explanation, with correct option text
$questions = DB::table('questions')
    ->join('topics', 'questions.topic_id', '=', 'topics.id')
    ->leftJoin('question_options', function ($join) {
        $join->on('questions.id', '=', 'question_options.question_id')
             ->where('question_options.is_correct', '=', 1);
    })
    ->whereNull('questions.explanation')
    ->select('questions.id', 'questions.question_text', 'topics.topic_name', 'question_options.option_text as correct_option')
    ->get();

$updated = 0;
$byTopic = [];

foreach ($questions as $q) {
    $explanation = generateExplanation(
        $q->question_text ?? '',
        $q->correct_option ?? '',
        $q->topic_name ?? ''
    );

    DB::table('questions')->where('id', $q->id)->update(['explanation' => $explanation]);
    $byTopic[$q->topic_name] = ($byTopic[$q->topic_name] ?? 0) + 1;
    $updated++;
}

echo "Updated {$updated} questions with explanations:" . PHP_EOL;
foreach ($byTopic as $topic => $cnt) {
    echo "  {$topic}: {$cnt}" . PHP_EOL;
}
