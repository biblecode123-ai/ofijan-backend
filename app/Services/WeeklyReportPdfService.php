<?php

namespace App\Services;

use App\Models\StudentWeeklyReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class WeeklyReportPdfService
{
    public function generate(StudentWeeklyReport $report): string
    {
        $report->load(['student', 'questions', 'recommendations.rule']);
        $report->forceFill(['pdf_status' => 'generating'])->save();

        $pdf = Pdf::loadView('pdf.weekly_report', [
            'report' => $report,
            'payload' => $report->payload ?? [],
            'performance' => data_get($report->payload, 'performance_report', []),
            'appendix' => $report->questions,
        ])->setPaper('a4', 'portrait');

        $relative = 'weekly-reports/'.$report->student_id.'/'.$report->period_start->format('Y-m-d').'.pdf';
        Storage::disk('public')->put($relative, $pdf->output());

        $report->forceFill([
            'pdf_path' => $relative,
            'pdf_status' => 'ready',
            'pdf_generated_at' => now(),
        ])->save();

        return $relative;
    }
}
