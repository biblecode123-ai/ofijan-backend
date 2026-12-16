<?php

namespace App\Services\Invigilation;

use App\Models\DepartmentAppointment;
use App\Models\Exam;
use App\Models\Notification;
use App\Models\User;

/**
 * Notification fan-out for the invigilation module.
 *
 * Writes to the existing `notifications` table so the portal's notification
 * bell keeps working unchanged. Each event is delivered to a deduplicated set
 * of user ids and never throws into the calling transaction.
 */
class InvigilationNotifier
{
    public function assigned(Exam $exam, User $invigilator, string $sectionTitle, User $actor): void
    {
        $this->send(
            [$invigilator->id],
            'Invigilation assignment',
            sprintf(
                'You have been assigned to invigilate "%s" — section "%s" on %s.',
                $exam->exam_title,
                $sectionTitle,
                $this->when($exam),
            ),
            'invigilator_assigned',
            ['exam_id' => $exam->id, 'event' => 'invigilator_assigned'],
            $actor,
        );
    }

    public function assignmentChanged(Exam $exam, User $invigilator, string $change, User $actor): void
    {
        $this->send(
            [$invigilator->id],
            'Invigilation assignment updated',
            sprintf('Your invigilation for "%s" was updated: %s.', $exam->exam_title, $change),
            'invigilator_assignment_changed',
            ['exam_id' => $exam->id, 'event' => 'invigilator_assignment_changed'],
            $actor,
        );
    }

    public function reportSubmitted(Exam $exam, User $invigilator, string $sectionTitle): void
    {
        // Department Head + committee members + the teacher who created the exam.
        $recipients = $this->reportAudience($exam);

        $this->send(
            $recipients,
            'Examination report submitted',
            sprintf(
                '%s submitted the invigilation report for "%s" — section "%s".',
                $invigilator->name,
                $exam->exam_title,
                $sectionTitle,
            ),
            'examination_report_submitted',
            ['exam_id' => $exam->id, 'event' => 'report_submitted'],
        );
    }

    public function clarificationRequested(Exam $exam, User $invigilator, string $sectionTitle): void
    {
        $this->send(
            [$invigilator->id],
            'Clarification requested on your report',
            sprintf(
                'The Department Head asked for a clarification or correction on your report for "%s" — section "%s".',
                $exam->exam_title,
                $sectionTitle,
            ),
            'examination_report_clarification',
            ['exam_id' => $exam->id, 'event' => 'clarification_requested'],
        );
    }

    public function reportReviewed(Exam $exam, User $invigilator): void
    {
        $this->send(
            [$invigilator->id],
            'Your report was reviewed',
            sprintf('Your invigilation report for "%s" has been marked as reviewed.', $exam->exam_title),
            'examination_report_reviewed',
            ['exam_id' => $exam->id, 'event' => 'report_reviewed'],
        );
    }

    /**
     * Pending-report reminder for the Department Head: sections of an approved
     * examination that still have no submitted report.
     */
    public function pendingReportReminder(Exam $exam, int $pendingCount): void
    {
        $heads = DepartmentAppointment::query()
            ->effective()
            ->where('department_id', $exam->department_id)
            ->where('position', DepartmentAppointment::POSITION_HEAD)
            ->pluck('user_id')
            ->all();

        $this->send(
            $heads,
            'Pending invigilation reports',
            sprintf('%d invigilation report(s) for "%s" have not been submitted yet.', $pendingCount, $exam->exam_title),
            'examination_report_pending',
            ['exam_id' => $exam->id, 'event' => 'pending_reports'],
        );
    }

    /** Department head + committee members + the examination's creating teacher. */
    public function reportAudience(Exam $exam): array
    {
        $ids = DepartmentAppointment::query()
            ->effective()
            ->where('department_id', $exam->department_id)
            ->pluck('user_id')
            ->all();

        if ($exam->created_by) {
            $ids[] = (int) $exam->created_by;
        }

        return array_values(array_unique(array_map('intval', $ids)));
    }

    /**
     * @param  int[]  $userIds
     */
    private function send(array $userIds, string $title, string $message, string $type, array $data, ?User $actor = null): void
    {
        $userIds = array_values(array_unique(array_filter(
            array_map('intval', $userIds),
            fn (int $id) => $actor === null || $id !== (int) $actor->id,
        )));

        if ($userIds === []) {
            return;
        }

        $existing = User::query()->whereIn('id', $userIds)->pluck('id')->all();

        foreach (array_intersect($userIds, $existing) as $userId) {
            try {
                Notification::create([
                    'user_id' => $userId,
                    'title' => $title,
                    'message' => $message,
                    'type' => $type,
                    'is_read' => false,
                    'data' => $data,
                ]);
            } catch (\Throwable $e) {
                \Log::warning('Invigilation notification failed', [
                    'user_id' => $userId,
                    'type' => $type,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    private function when(Exam $exam): string
    {
        if ($exam->active_from) {
            return $exam->active_from->format('D, j M Y H:i');
        }

        return 'the scheduled examination date';
    }
}
