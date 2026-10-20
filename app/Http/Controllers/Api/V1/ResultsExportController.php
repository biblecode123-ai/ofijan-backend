<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResultsExportController extends BaseController
{
    /**
     * Export results for a teacher-owned exam to Excel.
     *
     * Teachers can only export results for exams they created.
     * The export includes exam details, student information, attempt status,
     * timing, scores, and pass/fail status.
     */
    public function teacherExport(Request $request, int $examId): StreamedResponse
    {
        $user = $request->user();
        $exam = Exam::where('id', $examId)
            ->where('created_by', $user->id)
            ->with('category', 'department')
            ->first();

        if (! $exam) {
            return response()->json(['error' => 'Exam not found or you do not have permission to export its results.'], 404);
        }

        return $this->generateResultsExport($exam, $user, 'teacher');
    }

    /**
     * Export system-wide results for administrators.
     *
     * Admins can export all results with optional filters by exam, department,
     * date range, and status. The export includes the same fields as teacher export.
     */
    public function adminExport(Request $request): StreamedResponse
    {
        $user = $request->user();

        if (! $user->hasRole('admin')) {
            return response()->json(['error' => 'Unauthorized. Admin access required.'], 403);
        }

        $validated = $request->validate([
            'exam_id' => 'nullable|integer|exists:exams,id',
            'department_id' => 'nullable|integer|exists:departments,id',
            'status' => 'nullable|in:active,completed,graded,submitted',
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $query = ExamAttempt::with(['exam.category', 'exam.department', 'user'])
            ->orderByDesc('start_time');

        if (! empty($validated['exam_id'])) {
            $query->where('exam_id', $validated['exam_id']);
        }

        if (! empty($validated['department_id'])) {
            $query->whereHas('exam', function ($q) use ($validated) {
                $q->where('department_id', $validated['department_id']);
            });
        }

        if (! empty($validated['status'])) {
            $query->where('attempt_status', $validated['status']);
        }

        if (! empty($validated['from_date'])) {
            $query->where('start_time', '>=', $validated['from_date']);
        }

        if (! empty($validated['to_date'])) {
            $query->where('start_time', '<=', $validated['to_date'] . ' 23:59:59');
        }

        $attempts = $query->get();

        return $this->generateAdminResultsExport($attempts, $validated);
    }

    /**
     * Generate Excel export for teacher exam results.
     */
    private function generateResultsExport(Exam $exam, User $user, string $scope): StreamedResponse
    {
        $attempts = ExamAttempt::where('exam_id', $exam->id)
            ->with(['user:id,name,email,department_id', 'exam.category', 'exam.department'])
            ->orderByDesc('start_time')
            ->get();

        $filename = $this->sanitizeFilename("results_{$exam->exam_title}_{$exam->id}.xlsx");

        return response()->streamDownload(function () use ($exam, $attempts) {
            $writer = new Writer();
            $writer->openToBrowser($filename);

            // Header style
            $headerStyle = (new Style())
                ->setFontBold()
                ->setFontSize(11);

            // Write header row
            $writer->addRow(new Row([
                'Exam ID',
                'Exam Title',
                'Department',
                'Category',
                'Student ID',
                'Student Name',
                'Student Email',
                'Attempt Status',
                'Start Time',
                'Submission Time',
                'Time Taken (minutes)',
                'Obtained Marks',
                'Total Marks',
                'Percentage',
                'Pass/Fail',
                'Grading Status',
            ], $headerStyle));

            // Write data rows
            foreach ($attempts as $attempt) {
                $student = $attempt->user;
                $exam = $attempt->exam;
                $department = $exam->department?->name ?? 'N/A';
                $category = $exam->category?->name ?? 'N/A';
                $timeTakenMinutes = $attempt->time_taken ? round($attempt->time_taken / 60, 2) : 'N/A';
                $percentage = $attempt->score ? round($attempt->score, 2) : 0;
                $passMark = $exam->passing_percentage ?? 50;
                $passed = $percentage >= $passMark ? 'Pass' : 'Fail';
                $gradingStatus = $attempt->attempt_status ?? 'Pending';

                $writer->addRow(new Row([
                    $exam->id,
                    $this->sanitizeCell($exam->exam_title),
                    $this->sanitizeCell($department),
                    $this->sanitizeCell($category),
                    $student->id,
                    $this->sanitizeCell($student->name),
                    $this->sanitizeCell($student->email),
                    $attempt->attempt_status ?? $attempt->status,
                    $attempt->start_time?->format('Y-m-d H:i:s') ?? 'N/A',
                    $attempt->end_time?->format('Y-m-d H:i:s') ?? 'N/A',
                    $timeTakenMinutes,
                    $attempt->score ?? 0,
                    $attempt->total_questions ?? 0,
                    $percentage,
                    $passed,
                    $gradingStatus,
                ]));
            }

            $writer->close();
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Generate Excel export for admin system-wide results.
     */
    private function generateAdminResultsExport($attempts, array $filters): StreamedResponse
    {
        $filename = $this->sanitizeFilename('system_results_' . now()->format('Y-m-d_H-i-s') . '.xlsx');

        return response()->streamDownload(function () use ($attempts, $filters) {
            $writer = new Writer();
            $writer->openToBrowser($filename);

            // Header style
            $headerStyle = (new Style())
                ->setFontBold()
                ->setFontSize(11);

            // Write header row
            $writer->addRow(new Row([
                'Exam ID',
                'Exam Title',
                'Department',
                'Category',
                'Student ID',
                'Student Name',
                'Student Email',
                'Attempt Status',
                'Start Time',
                'Submission Time',
                'Time Taken (minutes)',
                'Obtained Marks',
                'Total Marks',
                'Percentage',
                'Pass/Fail',
                'Grading Status',
            ], $headerStyle));

            // Write data rows
            foreach ($attempts as $attempt) {
                $student = $attempt->user;
                $exam = $attempt->exam;
                $department = $exam->department?->name ?? 'N/A';
                $category = $exam->category?->name ?? 'N/A';
                $timeTakenMinutes = $attempt->time_taken ? round($attempt->time_taken / 60, 2) : 'N/A';
                $percentage = $attempt->score ? round($attempt->score, 2) : 0;
                $passMark = $exam->passing_percentage ?? 50;
                $passed = $percentage >= $passMark ? 'Pass' : 'Fail';
                $gradingStatus = $attempt->attempt_status ?? 'Pending';

                $writer->addRow(new Row([
                    $exam->id,
                    $this->sanitizeCell($exam->exam_title),
                    $this->sanitizeCell($department),
                    $this->sanitizeCell($category),
                    $student->id,
                    $this->sanitizeCell($student->name),
                    $this->sanitizeCell($student->email),
                    $attempt->attempt_status ?? $attempt->status,
                    $attempt->start_time?->format('Y-m-d H:i:s') ?? 'N/A',
                    $attempt->end_time?->format('Y-m-d H:i:s') ?? 'N/A',
                    $timeTakenMinutes,
                    $attempt->score ?? 0,
                    $attempt->total_questions ?? 0,
                    $percentage,
                    $passed,
                    $gradingStatus,
                ]));
            }

            $writer->close();
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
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
