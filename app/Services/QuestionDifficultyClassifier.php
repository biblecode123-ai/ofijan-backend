<?php

namespace App\Services;

/**
 * Converts observed student response rates into a cautious empirical
 * difficulty estimate. A neutral Beta(1,1) prior prevents tiny samples from
 * being treated as certainty.
 */
class QuestionDifficultyClassifier
{
    public static function classify(int $correctCount, int $attemptCount, array $settings = []): array
    {
        $attemptCount = max(0, $attemptCount);
        $correctCount = max(0, min($correctCount, $attemptCount));

        $minimumSample = max(1, (int) ($settings['minimum_sample'] ?? 5));
        $thresholds = $settings['thresholds'] ?? [];
        $veryDifficultMax = (float) ($thresholds['very_difficult_max'] ?? 19);
        $difficultMax = (float) ($thresholds['difficult_max'] ?? 39);
        $mediumMax = (float) ($thresholds['medium_max'] ?? 69);

        $rawRate = $attemptCount > 0 ? ($correctCount / $attemptCount) * 100 : null;
        $adjustedRate = $attemptCount > 0
            ? (($correctCount + 1) / ($attemptCount + 2)) * 100
            : null;

        if ($attemptCount < 5) {
            $sampleStatus = 'not_enough_data';
        } elseif ($attemptCount < 10) {
            $sampleStatus = 'early_signal';
        } elseif ($attemptCount < 20) {
            $sampleStatus = 'preliminary_estimate';
        } elseif ($attemptCount < 50) {
            $sampleStatus = 'estimated';
        } else {
            $sampleStatus = 'high_confidence';
        }

        $difficulty = null;
        if ($attemptCount >= $minimumSample) {
            if ($adjustedRate <= $veryDifficultMax) {
                $difficulty = 'very_difficult';
            } elseif ($adjustedRate <= $difficultMax) {
                $difficulty = 'difficult';
            } elseif ($adjustedRate <= $mediumMax) {
                $difficulty = 'medium';
            } else {
                $difficulty = 'easy';
            }
        }

        [$lower, $upper] = self::wilsonInterval($correctCount, $attemptCount);

        return [
            'attempt_count' => $attemptCount,
            'correct_count' => $correctCount,
            'raw_correct_rate' => $rawRate === null ? null : round($rawRate, 1),
            'adjusted_correct_rate' => $adjustedRate === null ? null : round($adjustedRate, 1),
            'confidence_interval_95' => [
                'lower' => $lower,
                'upper' => $upper,
            ],
            'difficulty' => $difficulty,
            'sample_status' => $sampleStatus,
        ];
    }

    private static function wilsonInterval(int $correctCount, int $attemptCount): array
    {
        if ($attemptCount === 0) {
            return [null, null];
        }

        $z = 1.96;
        $n = (float) $attemptCount;
        $p = $correctCount / $n;
        $zSquared = $z * $z;
        $denominator = 1 + ($zSquared / $n);
        $center = ($p + ($zSquared / (2 * $n))) / $denominator;
        $margin = ($z * sqrt(($p * (1 - $p) / $n) + ($zSquared / (4 * $n * $n)))) / $denominator;

        return [
            round(max(0, ($center - $margin) * 100), 1),
            round(min(100, ($center + $margin) * 100), 1),
        ];
    }
}
