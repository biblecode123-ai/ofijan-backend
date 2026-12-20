<?php

namespace App\Services\Quiz;

use App\Models\SystemSetting;

/**
 * Admin-configurable gamification rules for Quizzes and Leagues.
 *
 * Every value lives in system_settings under a `quiz_` key, so the CMS can
 * change it without a deploy or a migration. The defaults below are used
 * until an admin saves a value. They are modelled on proven quiz products:
 *
 *  - Kahoot: points for correct answers, a speed bonus for answering fast,
 *    and an "answer streak" bonus for several correct answers in a row.
 *  - Duolingo: a small XP reward for finishing at all, daily streaks that a
 *    streak freeze can protect for a missed day, and league leaderboards
 *    that reset every day, week and month.
 *
 * The server is the only source of these numbers; the website only displays
 * what the API returns.
 */
class QuizRules
{
    /** key => [default, type, label, help, min, max] */
    public const DEFINITIONS = [
        'quiz_xp_per_correct_point' => [10, 'int', 'XP per correct answer point', 'Each correct answer earns its question points times this number.', 1, 1000],
        'quiz_participation_xp' => [5, 'int', 'XP for finishing a quiz', 'Given for every finished quiz, even with no correct answers, so taking part always counts.', 0, 1000],
        'quiz_perfect_score_xp' => [20, 'int', 'Perfect score bonus XP', 'Extra XP when every question is answered correctly.', 0, 5000],
        'quiz_speed_bonus_max_xp' => [20, 'int', 'Speed bonus, most XP', 'Most XP for finishing quickly. Scaled by accuracy and by the share of time left.', 0, 5000],
        'quiz_speed_bonus_min_accuracy' => [50, 'int', 'Speed bonus, lowest accuracy %', 'No speed bonus below this accuracy, so rushing with wrong answers earns nothing.', 0, 100],
        'quiz_answer_streak_xp' => [2, 'int', 'Answer streak XP per answer', 'Extra XP for each correct answer from the third in a row onwards.', 0, 1000],
        'quiz_answer_streak_max_xp' => [20, 'int', 'Answer streak bonus, most XP', 'Cap on answer streak XP for one quiz.', 0, 5000],
        'quiz_streak_freeze_max' => [2, 'int', 'Streak freezes a student can hold', 'Streak freezes come from streak milestones. A freeze covers one missed day.', 0, 10],
        'quiz_public_name_style' => ['first_initial', 'enum:first_initial,full', 'Names on public leaderboards', 'first_initial shows "Abebe K."; full shows the whole name. Signed-in students always see their own full name.', null, null],
        'quiz_live_board_size' => [10, 'int', 'Rows on the live stream view', 'How many students the live leaderboard view shows.', 3, 50],
    ];

    public static function get(string $key)
    {
        if (! array_key_exists($key, self::DEFINITIONS)) {
            throw new \InvalidArgumentException("Unknown quiz rule {$key}.");
        }

        [$default, $type] = self::DEFINITIONS[$key];

        try {
            $raw = SystemSetting::get($key, null);
        } catch (\Throwable) {
            $raw = null;
        }

        if ($raw === null || $raw === '') {
            return $default;
        }

        if ($type === 'int') {
            [, , , , $min, $max] = self::DEFINITIONS[$key];

            return max($min, min($max, (int) $raw));
        }

        if (str_starts_with($type, 'enum:')) {
            $allowed = explode(',', substr($type, 5));

            return in_array($raw, $allowed, true) ? $raw : $default;
        }

        return $raw;
    }

    public static function int(string $key): int
    {
        return (int) self::get($key);
    }

    /** Every rule with its current value, for the CMS settings screen. */
    public static function all(): array
    {
        $out = [];
        foreach (self::DEFINITIONS as $key => [$default, $type, $label, $help, $min, $max]) {
            $out[] = [
                'key' => $key,
                'value' => self::get($key),
                'default' => $default,
                'type' => str_starts_with($type, 'enum:') ? 'enum' : $type,
                'options' => str_starts_with($type, 'enum:') ? explode(',', substr($type, 5)) : null,
                'label' => $label,
                'help' => $help,
                'min' => $min,
                'max' => $max,
            ];
        }

        return $out;
    }

    /** Validation rules for the admin update request. */
    public static function validationRules(): array
    {
        $rules = [];
        foreach (self::DEFINITIONS as $key => [$default, $type, , , $min, $max]) {
            $rules[$key] = $type === 'int'
                ? "sometimes|integer|min:{$min}|max:{$max}"
                : 'sometimes|in:'.substr($type, 5);
        }

        return $rules;
    }

    public static function save(array $values): void
    {
        foreach ($values as $key => $value) {
            if (array_key_exists($key, self::DEFINITIONS)) {
                SystemSetting::set($key, (string) $value);
            }
        }
    }

    /**
     * Display name for a public leaderboard row.
     * "Abebe Kebede" -> "Abebe K." under the default first_initial style.
     */
    public static function publicName(?string $name): string
    {
        $name = trim((string) $name);
        if ($name === '') {
            return 'Student';
        }

        if (self::get('quiz_public_name_style') === 'full') {
            return $name;
        }

        $parts = preg_split('/\s+/u', $name) ?: [$name];
        // Names typed in lower case ("abdi") read as "Abdi" on the boards.
        $first = mb_strtoupper(mb_substr($parts[0], 0, 1)).mb_substr($parts[0], 1);
        if (count($parts) < 2) {
            return $first;
        }

        return $first.' '.mb_strtoupper(mb_substr($parts[1], 0, 1)).'.';
    }
}
