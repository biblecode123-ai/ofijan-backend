<?php

namespace App\\Services;

use App\\Models\\StudentExamResult;
use Illuminate\\Support\\Facades\\Validator;

class StudentExamResultService
{
    public function enabled(): bool
    {
        return (bool) config('insights.features.consented_exam_results', false);
    }

    public function submit(int $studentId, array $data): StudentExamResult
    {
        $validator = Validator::make($data, [
            'exam_name' => 'required|string|max:191',
            'exam_date' => 'required|date',
            'score' => 'required|numeric|min:0',
            'max_score' => 'required|numeric|min:1',
            'consent' => 'required|boolean|accepted',
            'source' => 'nullable|string|max:64',
        ]);
        if ($validator->fails()) {
            throw new \\InvalidArgumentException($validator->errors()->first());
        }

        $v = $validator->validated();
        if ((float) $v['score'] > (float) $v['max_score']) {
            throw new \\InvalidArgumentException('score cannot exceed max_score');
        }

        return StudentExamResult::updateOrCreate(
            [
                'student_id' => $studentId,
                'exam_name' => $v['exam_name'],
                'exam_date' => $v['exam_date'],
            ],
            [
                'score' => $v['score'],
                'max_score' => $v['max_score'],
                'consent' => (bool) $v['consent'],
                'source' => $v['source'] ?? null,
            ]
        );
    }

    public function listForStudent(int $studentId)
    {
        return StudentExamResult::query()
            ->where('student_id', $studentId)
            ->orderByDesc('exam_date')
            ->get();
    }

    /**
     * Privacy-safe aggregate by exam name, enforcing cohort minimum.
     */
    public function aggregate(): array
    {
        $min = (int) config('insights.thresholds.peer_min_students', 20);
        $rows = StudentExamResult::query()
            ->where('consent', true)
            ->selectRaw('exam_name, COUNT(*) as n, AVG(score / max_score * 100) as avg_pct, MIN(exam_date) as first_date, MAX(exam_date) as last_date')
            ->groupBy('exam_name')
            ->get();

        $out = [];
        foreach ($rows as $r) {
            if ((int) $r->n < $min) {
                continue;
            }
            $out[] = [
                'exam_name' => $r->exam_name,
                'count' => (int) $r->n,
                'average_percent' => round((float) $r->avg_pct, 2),
                'first_date' => $r->first_date,
                'last_date' => $r->last_date,
            ];
        }
        return $out;
    }
}
