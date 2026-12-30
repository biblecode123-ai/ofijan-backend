<?php

namespace App\Services;

use App\Models\StudentWeeklyReport;
use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Support\Facades\Log;

class StudentWeeklyReportDeliveryService
{
    protected TelegramService $telegram;

    public function __construct(TelegramService $telegram)
    {
        $this->telegram = $telegram;
    }

    /**
     * Whether Telegram delivery is enabled by independent switches.
     */
    public function enabled(): bool
    {
        return app(\App\Services\Platform\FeatureSwitches::class)->enabled('report_delivery');
    }

    /**
     * Format a stored weekly report into a private Telegram message.
     */
    public function formatMessage(StudentWeeklyReport $report): string
    {
        $p = is_array($report->payload) ? $report->payload : [];
        $name = $report->student?->name ?? 'Student';
        $start = $report->period_start?->toDateString() ?? ($p['period_start'] ?? '');
        $end = $report->period_end?->toDateString() ?? ($p['period_end'] ?? '');

        $lines = [];
        $lines[] = "<b>📊 Weekly Study Report</b>";
        $lines[] = htmlspecialchars((string) $name, ENT_QUOTES, 'UTF-8');
        $lines[] = "{$start} to {$end}";
        $lines[] = '';
        $lines[] = "Questions attempted: " . (int) ($p['questions_attempted'] ?? 0);
        $lines[] = "Correct: " . (int) ($p['correct'] ?? 0) . " | Wrong: " . (int) ($p['incorrect'] ?? 0);
        if (($p['accuracy'] ?? null) !== null) {
            $lines[] = "Accuracy: {$p['accuracy']}%";
        }
        if (($p['enough_activity'] ?? true) === false) {
            $lines[] = 'Only a few answers this week, so there is no trend yet.';
        }
        if ($minutes = intdiv((int) ($p['study_time_seconds'] ?? 0), 60)) {
            $lines[] = "Study time: {$minutes} min";
        }
        $lines[] = "Active days: " . (int) ($p['active_days'] ?? 0);
        if (isset($p['improvement_vs_previous']) && $p['improvement_vs_previous'] !== null) {
            $lines[] = "Change vs previous week: " . $p['improvement_vs_previous'] . " pts";
        }
        if (! empty($p['next_action'])) {
            $lines[] = '';
            $lines[] = "Next action: " . htmlspecialchars((string) $p['next_action'], ENT_QUOTES, 'UTF-8');
        }
        if (! empty($p['achievements']) && is_array($p['achievements'])) {
            $lines[] = '';
            $lines[] = "Achievements: " . implode(', ', array_map('strval', $p['achievements']));
        }

        return implode("\n", $lines);
    }

    /**
     * Deliver a single report to the student's private Telegram chat.
     */
    public function deliverReport(StudentWeeklyReport $report): bool
    {
        if (! $this->enabled()) {
            $report->update([
                'delivery_status' => 'skipped',
                'delivery_error' => 'disabled by feature flag',
            ]);
            return false;
        }

        $student = $report->student ?: User::find($report->student_id);
        $chatId = $student?->telegram_chat_id;

        if (! $chatId) {
            $report->update([
                'delivery_status' => 'skipped',
                'delivery_error' => 'no linked telegram chat',
            ]);
            return false;
        }

        $text = $this->formatMessage($report);

        try {
            $ok = $this->telegram->sendMessage($chatId, $text);
            if ($ok) {
                $report->update([
                    'telegram_delivered_at' => now(),
                    'delivery_channel' => 'telegram',
                    'delivery_status' => 'sent',
                    'delivery_error' => null,
                ]);
                return true;
            }
            $report->update([
                'delivery_status' => 'failed',
                'delivery_error' => 'telegram send returned false',
            ]);
            return false;
        } catch (\Throwable $e) {
            Log::error('Weekly report Telegram delivery failed', [
                'report_id' => $report->id,
                'error' => $e->getMessage(),
            ]);
            $report->update([
                'delivery_status' => 'failed',
                'delivery_error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Deliver all reports that have not yet been delivered.
     *
     * @return int number delivered
     */
    public function deliverPending(int $limit = 200): int
    {
        if (! $this->enabled()) {
            return 0;
        }

        $reports = StudentWeeklyReport::query()
            ->whereNull('telegram_delivered_at')
            ->where(function ($q) {
                $q->whereNull('delivery_status')
                    ->orWhere('delivery_status', 'pending')
                    ->orWhere('delivery_status', 'failed');
            })
            ->orderBy('id')
            ->limit($limit)
            ->get();

        $count = 0;
        foreach ($reports as $report) {
            if ($this->deliverReport($report)) {
                $count++;
            }
        }
        return $count;
    }
}
