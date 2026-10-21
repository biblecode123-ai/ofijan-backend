<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\User;
use App\Services\AdminResultsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Excel export of examination results.
 *
 * Both the teacher and the administrator export are produced by the same
 * service that powers the results table, so the exported marks, percentage,
 * pass mark and outcome always match what the administrator sees on screen.
 */
class ResultsExportController extends BaseController
{
    /** Guard rail: a single export may not pull an unbounded result set. */
    private const MAX_ROWS = 50000;

    public function __construct(private AdminResultsService $results)
    {
    }

    /**
     * Export results for a teacher-owned exam to Excel.
     *
     * Teachers can only export results for exams they created.
     * The export includes exam details, student information, attempt status,
     * timing, scores, and pass/fail status.
     */
    public function teacherExport(Request $request, int $examId): StreamedResponse|JsonResponse
    {
        $user = $request->user();
        $exam = Exam::where('id', $examId)
            ->where('created_by', $user->id)
            ->with('category', 'department')
            ->first();

        if (! $exam) {
            return response()->json(['error' => 'Exam not found or you do not have permission to export its results.'], 404);
        }

        $rows = $this->collectRows(['exam_id' => $exam->id]);

        if ($rows === null) {
            return response()->json(['error' => 'The result set is too large to export. Narrow the filters and try again.'], 422);
        }

        return $this->streamRows($rows, 'results_' . $exam->id . '_' . now()->format('Y-m-d_H-i-s'));
    }

    /**
     * Export system-wide results for administrators.
     *
     * Admins can export all results with the same filters the results table
     * applies. The export includes the same fields as the teacher export.
     */
    public function adminExport(Request $request): StreamedResponse|JsonResponse
    {
        $user = $request->user();

        if (! $user->hasRole('admin')) {
            return response()->json(['error' => 'Unauthorized. Admin access required.'], 403);
        }

        $filters = $this->results->normaliseFilters($request->query());

        $rows = $this->collectRows($filters);

        if ($rows === null) {
            return response()->json(['error' => 'The result set is too large to export. Narrow the filters and try again.'], 422);
        }

        return $this->streamRows($rows, 'system_results_' . now()->format('Y-m-d_H-i-s'));
    }

    /**
     * Resolve the filtered attempts into administrator result rows.
     *
     * @return array|null null when the result set exceeds the export guard rail
     */
    private function collectRows(array $filters): ?array
    {
        $total = $this->results->attemptQuery($filters)->count();

        if ($total > self::MAX_ROWS) {
            return null;
        }

        $attempts = $this->results->sortedAttemptQuery($filters)->get();

        return $this->results->rows($attempts);
    }

    /**
     * Stream the rows to an .xlsx file.
     */
    private function streamRows(array $rows, string $basename): StreamedResponse
    {
        $filename = $this->sanitizeFilename($basename . '.xlsx');

        return response()->streamDownload(function () use ($rows, $filename) {
            $writer = new Writer();
            $writer->openToBrowser($filename);

            $headerStyle = (new Style())
                ->setFontBold()
                ->setFontSize(11);

            $writer->addRow(new Row([
                'Exam ID',
                'Exam Title',
                'Category',
                'Exam Department',
                'Student ID',
                'Student Name',
                'Student Email',
                'Student Department',
                'Attempt Number',
                'Attempt Status',
                'Attempt State',
                'Auto Submitted',
                'Start Time',
                'Submission Time',
                'Time Taken (minutes)',
                'Marks Obtained',
                'Total Marks',
                'Percentage',
                'Pass Mark',
                'Pass/Fail',
                'Grading Status',
            ], $headerStyle));

            foreach ($rows as $row) {
                $writer->addRow(new Row([
                    $row['exam']['id'] ?? null,
                    $this->sanitizeCell($row['exam']['title'] ?? null),
                    $this->sanitizeCell($row['exam']['category_name'] ?? null),
                    $this->sanitizeCell($row['exam']['department_name'] ?? null),
                    $row['student']['id'] ?? null,
                    $this->sanitizeCell($row['student']['name'] ?? null),
                    $this->sanitizeCell($row['student']['email'] ?? null),
                    $this->sanitizeCell($row['student']['department_name'] ?? null),
                    $row['attempt_number'] ?? null,
                    $this->sanitizeCell($row['status'] ?? null),
                    $this->sanitizeCell($row['attempt_state'] ?? null),
                    $row['auto_submitted'] ? 'Yes' : 'No',
                    $row['start_time'] ?? 'N/A',
                    $row['completed_at'] ?? $row['end_time'] ?? 'N/A',
                    $row['time_taken_seconds'] !== null
                        ? round($row['time_taken_seconds'] / 60, 2)
                        : 'N/A',
                    $row['marks_obtained'] ?? 'N/A',
                    $row['max_marks'] ?? 'N/A',
                    $row['percentage'] ?? 'N/A',
                    $row['pass_mark'] ?? 'N/A',
                    $this->outcomeLabel($row['outcome'] ?? null),
                    $this->sanitizeCell($this->gradingLabel($row['grading_status'] ?? null)),
                ]));
            }

            $writer->close();
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function outcomeLabel(?string $outcome): string
    {
        return match ($outcome) {
            AdminResultsService::OUTCOME_PASSED => 'Pass',
            AdminResultsService::OUTCOME_FAILED => 'Fail',
            AdminResultsService::OUTCOME_PENDING => 'Pending evaluation',
            default => 'N/A',
        };
    }

    private function gradingLabel(?string $status): string
    {
        return match ($status) {
            AdminResultsService::GRADING_PENDING => 'Pending evaluation',
            AdminResultsService::GRADING_REVIEWED => 'Reviewed',
            default => 'Automatic',
        };
    }

    /**
     * Sanitize filename to prevent path traversal and invalid characters.
     */
    private function sanitizeFilename(string $filename): string
    {
        // Remove any path components
        $filename = basename($filename);

        // Replace invalid characters with underscores
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);

        // Limit length
        if (strlen($filename) > 100) {
            $filename = substr($filename, 0, 97) . '.xlsx';
        }

        return $filename;
    }

    /**
     * Sanitize cell content to prevent formula injection.
     *
     * Prefix cells starting with =, +, -, @ with a single quote to prevent
     * Excel from interpreting them as formulas. This is a defense-in-depth
     * measure alongside OpenSpout's built-in protections.
     */
    private function sanitizeCell(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        $value = trim($value);

        // Check for formula injection patterns
        if (preg_match('/^[=+\-@]/', $value)) {
            return "'" . $value;
        }

        return $value;
    }
}
