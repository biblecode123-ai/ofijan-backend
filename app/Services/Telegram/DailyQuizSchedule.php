<?php

namespace App\Services\Telegram;

use Illuminate\Support\Carbon;

/**
 * Decides when a department's daily quiz is due.
 *
 * Previously the command fired only when the clock matched the send time to
 * the exact minute. If the scheduler ran late or skipped that minute (common
 * on shared hosting), the department got nothing that day. Now a department is
 * due from its send time until a catch-up window closes (default 3 hours);
 * the one-post-per-day database constraint still guarantees a single post.
 */
class DailyQuizSchedule
{
    public static function isDue(?string $sendTime, Carbon $nowLocal, int $catchUpMinutes): bool
    {
        $minutesLate = self::minutesLate($sendTime, $nowLocal);

        return $minutesLate !== null && $minutesLate >= 0 && $minutesLate <= $catchUpMinutes;
    }

    /**
     * Minutes since today's send time (negative = not yet). A missing send
     * time keeps the old behaviour: due at any time of the day.
     */
    public static function minutesLate(?string $sendTime, Carbon $nowLocal): ?int
    {
        if ($sendTime === null || trim($sendTime) === '') {
            return 0;
        }

        if (! preg_match('/^(\d{1,2}):(\d{1,2})/', trim($sendTime), $m)) {
            return null;
        }

        $hour = (int) $m[1];
        $minute = (int) $m[2];
        if ($hour > 23 || $minute > 59) {
            return null;
        }

        $nowMinutes = ((int) $nowLocal->format('G')) * 60 + (int) $nowLocal->format('i');

        return $nowMinutes - ($hour * 60 + $minute);
    }

    /** Clamp the configured count to Telegram's practical per-group limit. */
    public static function clampCount($count, int $max): int
    {
        $n = (int) $count;

        return max(1, min($max, $n > 0 ? $n : 5));
    }
}
