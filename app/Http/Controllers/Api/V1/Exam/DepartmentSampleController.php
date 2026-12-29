<?php

namespace App\Http\Controllers\Api\V1\Exam;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Exam;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

/**
 * Public sample questions for a department page when the department has no
 * free exam to sample: up to SAMPLE_SIZE keyless questions from ONE
 * premium exam, so every exit exam department page carries real content.
 *
 * The owner approved showing up to 10 premium question previews for departments
 * with no free exams (Dec 21, 2026). No answer keys or explanations are returned.
 * Limits that keep the preview to exactly that:
 *  - a department with any free exam that has a usable sample gets 404 here
 *    (its page uses the free exams' samples instead);
 *  - holding back a free exam's wrong sample (config/exam_samples.php) does
 *    not open premium questions in its place;
 *  - only one premium exam per department is ever sampled, chosen stably
 *    (lowest id among eligible exams), so repeated calls can't collect more;
 *  - the exam must be one a guest can already see as a premium preview:
 *    active, public or premium audience, no access password, not a real
 *    (proctored) exam, not deleted.
 * The full exam, the question bank and the answer endpoints keep their
 * own protections unchanged.
 */
class DepartmentSampleController extends Controller
{
    public const SAMPLE_SIZE = 10;

    /** How many free exams to try before deciding the department has no free sample. */
    private const FREE_EXAMS_TO_CHECK = 20;

    /** How many premium exams to try for one with usable questions. */
    private const PREMIUM_EXAMS_TO_CHECK = 10;

    private const CACHE_SECONDS = 3600;

    private const NONE_MESSAGE = 'No premium sample for this department.';

    public function show(int $id): JsonResponse
    {
        $department = Department::find($id);
        if (! $department) {
            return $this->none();
        }

        // Eligibility is re-checked on every request; only the per-exam
        // question sample is cached, versioned by the exam's update time.
        $exams = Exam::with('category')
            ->where('department_id', $department->id)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get();

        $free = $exams->filter(fn (Exam $exam) => ExamSampleController::isFree($exam))
            ->take(self::FREE_EXAMS_TO_CHECK);
        foreach ($free as $exam) {
            if ($this->sample($exam, ExamSampleController::SAMPLE_SIZE, 'exam-sample') !== null) {
                return $this->none();
            }
        }

        $premium = $exams->filter(fn (Exam $exam) => self::isPremiumPreview($exam))
            ->take(self::PREMIUM_EXAMS_TO_CHECK);
        foreach ($premium as $exam) {
            $payload = $this->sample($exam, self::SAMPLE_SIZE, 'department-premium-sample');
            if ($payload === null) {
                continue;
            }

            return response()->json(['data' => $payload + [
                'department_id' => $department->id,
                'exam_title' => (string) $exam->exam_title,
                'is_premium' => true,
            ]])->header('Cache-Control', 'public, max-age=0, must-revalidate');
        }

        return $this->none();
    }

    /** A premium exam a guest can already see listed: safe to preview. */
    public static function isPremiumPreview(Exam $exam): bool
    {
        $audience = $exam->audience ?? 'public';

        return (bool) $exam->is_active
            && ! ExamSampleController::isWithheld($exam)
            && ((bool) $exam->is_premium || $audience === 'premium')
            && in_array($audience, ['public', 'premium', null, ''], true)
            && trim((string) ($exam->password ?? '')) === ''
            && ! ($exam->category?->is_real_exam ?? false)
            && $exam->deleted_at === null;
    }

    private function sample(Exam $exam, int $size, string $prefix): ?array
    {
        $version = $exam->updated_at?->format('YmdHis.u') ?? 'unknown';

        return Cache::remember(
            "{$prefix}:v3:{$exam->id}:{$version}",
            self::CACHE_SECONDS,
            fn () => ExamSampleController::buildSample($exam, $size)
        );
    }

    private function none(): JsonResponse
    {
        return response()->json(['message' => self::NONE_MESSAGE], 404);
    }
}
