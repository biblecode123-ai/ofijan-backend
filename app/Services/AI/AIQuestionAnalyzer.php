<?php

namespace App\Services\AI;

use App\Models\Question;
use Illuminate\Support\Facades\Log;

class AIQuestionAnalyzer
{
    private AIProviderInterface $ai;

    public function __construct(AIProviderInterface $ai)
    {
        $this->ai = $ai;
    }

    public function analyzeContentGaps(Question $question): array
    {
        $question->load(['options', 'topic.chapter.course', 'subTopic']);

        $quality = [
            'correct_answer' => [
                'exists' => $question->options->contains('is_correct', true),
            ],
            'explanation' => [
                'exists' => !empty(trim((string) $question->explanation)),
            ],
            'topic' => [
                'exists' => !is_null($question->topic_id),
            ],
            'subtopic' => [
                'exists' => !is_null($question->sub_topic_id),
            ],
            'difficulty' => [
                'exists' => !empty($question->difficulty),
            ],
            'bloom_level' => [
                'exists' => !empty($question->domain),
            ],
        ];

        $missingFields = [];
        foreach ($quality as $field => $check) {
            if (!$check['exists']) {
                $missingFields[] = $field;
            }
        }

        return [
            'question_id' => $question->id,
            'quality' => $quality,
            'missing_fields' => $missingFields,
        ];
    }

    public function generateSuggestions(Question $question, array $generateTypes): array
    {
        $question->load(['options', 'topic.chapter.course', 'subTopic']);

        $prompt = $this->buildPrompt($question, $generateTypes);
        $systemPrompt = $this->getSystemPrompt();

        try {
            $result = $this->ai->generateStructuredResponse($systemPrompt, $prompt, [
                'temperature' => 0.3,
                'max_tokens' => 2048,
            ]);
        } catch (\Exception $e) {
            Log::error('AI suggestion generation exception', [
                'question_id' => $question->id,
                'error' => $e->getMessage(),
            ]);
            return ['error' => $e->getMessage()];
        }

        if (isset($result['error'])) {
            Log::error('AI suggestion generation failed', [
                'question_id' => $question->id,
                'error' => $result['error'],
            ]);
            return $result;
        }

        return $result;
    }

    public function calculateReadinessScore(Question $question): array
    {
        $analysis = $this->analyzeContentGaps($question);
        $totalFields = count($analysis['quality']);
        $existingFields = $totalFields - count($analysis['missing_fields']);

        $currentScore = round(($existingFields / $totalFields) * 100);

        $aiSuggestionCount = $question->aiSuggestions()
            ->where('status', 'pending')
            ->count();

        $potentialScore = min(100, $currentScore + round(($aiSuggestionCount / max($totalFields, 1)) * 100));

        return [
            'current_score' => $currentScore,
            'potential_score' => $potentialScore,
            'ai_improvement_available' => $potentialScore - $currentScore,
            'missing_count' => count($analysis['missing_fields']),
            'total_fields' => $totalFields,
        ];
    }

    private function buildPrompt(Question $question, array $generateTypes): string
    {
        $lines = [];
        $lines[] = 'Analyze the following question and generate suggestions for the requested fields.';
        $lines[] = '';

        if ($question->topic && $question->topic->chapter && $question->topic->chapter->course) {
            $lines[] = 'Course: ' . $question->topic->chapter->course->name;
        }
        if ($question->topic) {
            $lines[] = 'Topic: ' . $question->topic->topic_name;
        }
        if ($question->subTopic) {
            $lines[] = 'Subtopic: ' . $question->subTopic->name;
        }

        $lines[] = '';
        $lines[] = 'Question: ' . $question->question_text;
        $lines[] = '';

        if ($question->options->isNotEmpty()) {
            $lines[] = 'Options:';
            foreach ($question->options as $option) {
                $correct = $option->is_correct ? ' (CORRECT)' : '';
                $lines[] = '  ' . ($option->option_label ?? '?') . '. ' . $option->option_text . $correct;
            }
            $lines[] = '';
        }

        if (!empty($question->explanation)) {
            $lines[] = 'Existing Explanation: ' . $question->explanation;
            $lines[] = '';
        }

        if (!empty($question->answer)) {
            $lines[] = 'Existing Answer: ' . $question->answer;
            $lines[] = '';
        }

        $lines[] = 'Missing fields to generate: ' . implode(', ', $generateTypes);
        $lines[] = '';
        $lines[] = 'Respond with a JSON object containing ONLY the requested fields.';
        $lines[] = '';

        if (in_array('correct_answer', $generateTypes)) {
            $lines[] = 'For "correct_answer", return: {"correct_answer": {"option_id": <id>, "confidence": <0.0-1.0>, "reason": "<brief reason>"}}';
        }
        if (in_array('explanation', $generateTypes)) {
            $lines[] = 'For "explanation", return: {"explanation": {"text": "<clear educational explanation>"}}';
        }
        if (in_array('topic', $generateTypes)) {
            $lines[] = 'For "suggested_topic", return: {"suggested_topic": {"name": "<topic name>", "description": "<brief description>"}}';
        }
        if (in_array('subtopic', $generateTypes)) {
            $lines[] = 'For "suggested_subtopic", return: {"suggested_subtopic": {"name": "<subtopic name>", "description": "<brief description>"}}';
        }
        if (in_array('difficulty', $generateTypes)) {
            $lines[] = 'For "difficulty", return: {"difficulty": "easy|medium|hard"}';
        }
        if (in_array('bloom_level', $generateTypes)) {
            $lines[] = 'For "bloom_level", return: {"bloom_level": "remember|understand|apply|analyze|evaluate|create"}';
        }

        $lines[] = '';
        $lines[] = 'Add "confidence_score" (0.0-1.0) as a top-level field indicating overall confidence in your suggestions.';

        return implode("\n", $lines);
    }

    private function getSystemPrompt(): string
    {
        return <<<'PROMPT'
You are an expert educational content analyst and curriculum specialist for the Ofijan learning platform.

Your role is to:
1. Analyze exam questions for completeness and educational quality
2. Generate missing content like explanations, difficulty levels, and Bloom's taxonomy classifications
3. Identify the most appropriate topic and subtopic classifications

Rules:
- Always respond with valid JSON only, no extra text
- Never include markdown code fences in your response
- Base suggestions on the question content and educational best practices
- For difficulty: consider the cognitive complexity required
- For bloom_level: classify based on what the question asks the student to do
- For explanations: write clear, educational explanations that help students learn
- For correct_answer: only suggest if clearly determinable from the question context
- Include a confidence_score (0.0-1.0) reflecting your certainty
PROMPT;
    }
}
