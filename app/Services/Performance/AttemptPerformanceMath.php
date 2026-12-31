<?php

namespace App\Services\Performance;

class AttemptPerformanceMath
{
    public static function isAnswered($answer): bool
    {
        if ($answer === null) return false;

        $get = fn (string $key) => is_array($answer) ? ($answer[$key] ?? null) : ($answer->{$key} ?? null);
        if ($get('selected_option_id') !== null && $get('selected_option_id') !== '') return true;
        $selectedOption = trim((string) ($get('selected_option') ?? ''));
        if ($selectedOption !== '' && ! in_array($selectedOption, ['[]', '{}', 'null'], true)) return true;

        $text = trim((string) ($get('answer_text') ?? ''));
        return $text !== '' && ! in_array($text, ['[]', '{}', 'null'], true);
    }

    public static function answerStatus($answer): string
    {
        if (! self::isAnswered($answer)) return 'skipped';
        $isCorrect = is_array($answer)
            ? (bool) ($answer['is_correct'] ?? false)
            : (bool) ($answer->is_correct ?? false);

        return $isCorrect ? 'correct' : 'incorrect';
    }

    public static function percent(int $correct, int $total): float
    {
        return $total > 0 ? round(($correct / $total) * 100, 2) : 0.0;
    }

    public static function scoreBand(float $score): string
    {
        if ($score <= 20) return '0-20';
        if ($score <= 40) return '21-40';
        if ($score <= 60) return '41-60';
        if ($score <= 80) return '61-80';
        return '81-100';
    }

    public static function comparisonAvailable(int $otherStudents): bool
    {
        return $otherStudents >= 10;
    }

    public static function percentile(int $lowerScoringStudents, int $otherStudents): ?float
    {
        return $otherStudents > 0
            ? round(($lowerScoringStudents / $otherStudents) * 100, 2)
            : null;
    }
}
