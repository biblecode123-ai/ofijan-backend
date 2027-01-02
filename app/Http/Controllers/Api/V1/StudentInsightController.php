<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\BaseController;
use App\Services\StudentMasteryInsightService;
use App\Services\StudentCoverageInsightService;
use App\Services\StudentReadinessInsightService;
use App\Services\StudentBloomInsightService;
use App\Services\StudentDifficultyInsightService;
use App\Services\StudentMistakeInsightService;
use App\Services\StudentRecommendationInsightService;
use App\Services\StudentPeerComparisonInsightService;
use App\Services\StudentStudyPlanInsightService;
use App\Services\StudentEngagementReminderService;
use App\Services\StudentExamResultService;
use App\Models\StudentWeeklyReport;
use App\Models\StudentRecommendation;
use App\Models\StudentExamResult;
use App\Models\StudentAnswer;
use App\Models\StandaloneQuizAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Jobs\GenerateWeeklyReportPdfJob;

class StudentInsightController extends BaseController
{
    protected StudentMasteryInsightService $mastery;
    protected StudentCoverageInsightService $coverage;
    protected StudentReadinessInsightService $readiness;
    protected StudentBloomInsightService $bloom;
    protected StudentDifficultyInsightService $difficulty;
    protected StudentMistakeInsightService $mistakes;
    protected StudentRecommendationInsightService $recommendations;
    protected StudentPeerComparisonInsightService $peers;
    protected StudentStudyPlanInsightService $studyPlans;
    protected StudentEngagementReminderService $engagement;
    protected StudentExamResultService $examResults;

    public function __construct(
        StudentMasteryInsightService $mastery,
        StudentCoverageInsightService $coverage,
        StudentReadinessInsightService $readiness,
        StudentBloomInsightService $bloom,
        StudentDifficultyInsightService $difficulty,
        StudentMistakeInsightService $mistakes,
        StudentRecommendationInsightService $recommendations,
        StudentPeerComparisonInsightService $peers,
        StudentStudyPlanInsightService $studyPlans,
        StudentEngagementReminderService $engagement,
        StudentExamResultService $examResults
    ) {
        $this->mastery = $mastery;
        $this->coverage = $coverage;
        $this->readiness = $readiness;
        $this->bloom = $bloom;
        $this->difficulty = $difficulty;
        $this->mistakes = $mistakes;
        $this->recommendations = $recommendations;
        $this->peers = $peers;
        $this->studyPlans = $studyPlans;
        $this->engagement = $engagement;
        $this->examResults = $examResults;
    }

    private function studentId(Request $request): int
    {
        return (int) $request->user()->id;
    }

    public function overview(Request $request)
    {
        $sid = $this->studentId($request);
        $mastery = config('insights.features.mastery', false)
            ? $this->mastery->studentMastery($sid)
            : ['enough_data' => false, 'status' => 'Disabled'];
        $coverage = config('insights.features.coverage', false)
            ? $this->coverage->coverageForStudent($sid)
            : ['coverage' => null, 'status' => 'Disabled'];
        $readiness = config('insights.features.readiness', false)
            ? $this->readiness->readinessForStudent($sid)
            : ['available' => false, 'reason' => 'Disabled'];
        $actions = config('insights.features.recommendations', false)
            ? $this->recommendations->topActions($sid)
            : [];

        return $this->successResponse([
            'readiness' => $readiness,
            'coverage' => $coverage,
            'mastery' => $mastery,
            'recommendations' => $actions,
        ], 'Insights overview');
    }

    public function mastery(Request $request)
    {
        $sid = $this->studentId($request);
        $courseId = $request->query('course_id');
        $chapterId = $request->query('chapter_id');
        $topicId = $request->query('topic_id');
        $subtopicId = $request->query('subtopic_id');
        $result = $this->mastery->studentMastery(
            $sid,
            $courseId !== null ? (int) $courseId : null,
            $chapterId !== null ? (int) $chapterId : null,
            $topicId !== null ? (int) $topicId : null,
            $subtopicId !== null ? (int) $subtopicId : null
        );
        return $this->successResponse($result, 'Mastery');
    }

    public function coverage(Request $request)
    {
        $sid = $this->studentId($request);
        $result = $this->coverage->coverageForStudent(
            $sid,
            $request->query('course_id') !== null ? (int) $request->query('course_id') : null,
            $request->query('chapter_id') !== null ? (int) $request->query('chapter_id') : null,
            $request->query('topic_id') !== null ? (int) $request->query('topic_id') : null,
            $request->query('subtopic_id') !== null ? (int) $request->query('subtopic_id') : null
        );
        return $this->successResponse($result, 'Coverage');
    }

    public function bloom(Request $request)
    {
        $student = $request->user();
        return $this->successResponse(
            $this->bloom->report((int) $student->id, $student->department_id ? (int) $student->department_id : null),
            'Bloom skills report'
        );
    }

    /**
     * Retry only the authenticated student's latest incorrect answers at a
     * selected Bloom level, within the student's own department.
     */
    public function bloomPracticeQuestions(Request $request)
    {
        $validated = $request->validate([
            'level' => ['required', 'in:Remember,Understand,Apply,Analyze,Evaluate,Create'],
            'question_ids' => ['required', 'array', 'min:1', 'max:60'],
            'question_ids.*' => ['required', 'integer', 'min:1', 'distinct'],
        ]);

        $student = $request->user();
        if (! $student->department_id) {
            return $this->successResponse(['questions' => []], 'No department is assigned to this student.');
        }

        $eligibleIds = $this->bloomDepartmentScope()->eligibleForPractice((int) $student->department_id)
            ->distinct()->pluck('q.id')->map(fn ($id) => (int) $id)->all();
        $eligibleLookup = array_fill_keys($eligibleIds, true);
        $latest = $this->mastery->latestAnswersForStudent((int) $student->id)->keyBy('question_id');

        $allowedIds = collect($validated['question_ids'])->map(fn ($id) => (int) $id)
            ->filter(function ($id) use ($eligibleLookup, $latest, $validated) {
                $answer = $latest->get($id);
                return isset($eligibleLookup[$id])
                    && $answer
                    && ($answer['bloom_level'] ?? null) === $validated['level']
                    && ! (bool) ($answer['is_correct'] ?? false);
            })->values();

        $questions = \App\Models\Question::query()
            ->whereIn('id', $allowedIds)
            ->where('approved', true)
            ->whereNull('deleted_at')
            ->whereHas('options')
            ->with(['options', 'topic'])
            ->get();

        return $this->successResponse([
            'level' => $validated['level'],
            'questions' => $questions->map(fn ($question) => [
                'id' => $question->id,
                'question_text' => $question->question_text,
                'question_type' => $question->question_type,
                'media_url' => $question->media_url ?? $question->image_url ?? null,
                'options' => $question->options->map(fn ($option) => [
                    'id' => $option->id,
                    'text' => $option->option_text,
                    'is_correct' => (bool) $option->is_correct,
                ])->values(),
                'explanation' => $question->explanation ?? null,
                'topic_name' => $question->topic->topic_name ?? null,
            ])->values(),
        ], 'Bloom practice questions');
    }

    private function bloomDepartmentScope(): \App\Services\StudentDepartmentQuestionBankScope
    {
        return app(\App\Services\StudentDepartmentQuestionBankScope::class);
    }

    public function difficulty(Request $request)
    {
        $sid = $this->studentId($request);
        return $this->successResponse([
            'student' => $this->difficulty->studentReport($sid),
        ], 'Difficulty breakdown');
    }

    /**
     * Return a private retry set containing only questions this authenticated
     * student has answered and which match the empirical difficulty level.
     */
    public function difficultyPracticeQuestions(Request $request)
    {
        $validated = $request->validate([
            'level' => 'required|in:Easy,Medium,Difficult',
            'question_ids' => 'required|array|min:1|max:60',
            'question_ids.*' => 'required|integer|min:1|distinct',
        ]);

        $studentId = $this->studentId($request);
        $latest = $this->mastery->latestAnswersForStudent($studentId)->keyBy('question_id');
        $classifications = $this->difficulty->questionDifficulty();
        $requestedIds = collect($validated['question_ids'])->map(fn ($id) => (int) $id)->unique()->values();

        $allowedIds = $requestedIds->filter(function ($questionId) use ($latest, $classifications, $validated) {
            $answer = $latest->get($questionId);
            $classification = $classifications->get($questionId);
            if (($classification['level'] ?? null) !== $validated['level']) return false;

            // Easy retry is specifically for Easy questions this student has
            // answered incorrectly. Medium/Difficult sets may introduce new
            // rated questions the student has not yet attempted.
            if ($validated['level'] === 'Easy') {
                return $answer && !(bool) ($answer['is_correct'] ?? false);
            }

            return true;
        })->values();

        if ($allowedIds->isEmpty()) {
            return $this->successResponse(['questions' => []], 'No eligible questions are available for this practice set');
        }

        $questions = \App\Models\Question::query()
            ->whereIn('id', $allowedIds)
            ->where('approved', true)
            ->whereNull('deleted_at')
            ->whereHas('options')
            ->with(['options', 'topic'])
            ->get();

        $courseNames = \Illuminate\Support\Facades\DB::table('courses')
            ->whereIn('id', $questions->pluck('course_id')->filter()->unique())
            ->pluck('name', 'id');

        return $this->successResponse([
            'level' => $validated['level'],
            'questions' => $questions->map(function ($question) use ($courseNames) {
                return [
                    'id' => $question->id,
                    'question_text' => $question->question_text,
                    'question_type' => $question->question_type,
                    'media_url' => $question->media_url ?? $question->image_url ?? null,
                    'options' => $question->options->map(fn ($option) => [
                        'id' => $option->id,
                        'text' => $option->option_text,
                        'is_correct' => (bool) $option->is_correct,
                    ])->values(),
                    'explanation' => $question->explanation ?? null,
                    'reference_source' => $question->reference_source ?? null,
                    'course_name' => $courseNames[$question->course_id] ?? null,
                    'topic_name' => $question->topic->topic_name ?? null,
                ];
            })->values(),
        ], 'Difficulty practice questions');
    }

    public function mistakes(Request $request)
    {
        $sid = $this->studentId($request);
        $repeated = $this->mistakes->repeatedMistakeQuestionIds($sid);
        $revision = $this->mistakes->revisionListQuestionIds($sid);
        $forgotten = $this->mistakes->forgottenTopicIds($sid);
        return $this->successResponse([
            'repeated_mistake_question_ids' => $repeated->keys()->values()->all(),
            'revision_list_question_ids' => $revision->values()->all(),
            'forgotten_topic_ids' => $forgotten->values()->all(),
        ], 'Mistakes');
    }

    public function readiness(Request $request)
    {
        $sid = $this->studentId($request);
        // A student can only receive readiness for their own profile department.
        // Do not let a query-string department override the student's data scope.
        $year = $request->query('year') !== null ? (int) $request->query('year') : null;
        return $this->successResponse($this->readiness->readinessForStudent($sid, null, $year), 'Readiness');
    }

    public function recommendations(Request $request)
    {
        $sid = $this->studentId($request);
        return $this->successResponse($this->recommendations->topActions($sid), 'Recommendations');
    }


    public function weeklyRecommendations(Request $request)
    {
        $rows = StudentRecommendation::query()
            ->where('student_id', $this->studentId($request))
            ->with(['rule:id,name,metric,action_type,message_templates,priority', 'weeklyReport:id,period_start,period_end'])
            ->orderByDesc('created_at')
            ->limit(30)
            ->get();

        return $this->successResponse($rows, 'Weekly recommendations');
    }

    public function updateWeeklyRecommendationStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => ['required', 'in:opened,completed'],
        ]);

        $recommendation = StudentRecommendation::query()
            ->where('student_id', $this->studentId($request))
            ->findOrFail($id);

        if ($recommendation->status !== 'completed') {
            $updates = ['status' => $data['status']];
            if ($data['status'] === 'opened') {
                $updates['opened_at'] = $recommendation->opened_at ?: now();
            } else {
                $updates['opened_at'] = $recommendation->opened_at ?: now();
                $updates['completed_at'] = now();
            }
            $recommendation->update($updates);
        }

        return $this->successResponse($recommendation->fresh(['rule', 'weeklyReport']), 'Recommendation status updated');
    }

    public function weeklyReports(Request $request)
    {
        $sid = $this->studentId($request);
        $reports = StudentWeeklyReport::query()
            ->where('student_id', $sid)
            ->orderByDesc('period_start')
            ->paginate(20);
        return $this->successResponse($reports, 'Weekly reports');
    }

    public function weeklyReport(Request $request, $id)
    {
        $sid = $this->studentId($request);
        $report = StudentWeeklyReport::query()
            ->where('student_id', $sid)
            ->with(['questions' => fn ($query) => $query->orderBy('attempt_id')->orderBy('question_order')->limit(30)])
            ->findOrFail($id);
        $report->setAttribute('question_count', $report->questions()->count());
        return $this->successResponse($report, 'Weekly report');
    }



    public function weeklyReportPdf(Request $request, $id)
    {
        $report = StudentWeeklyReport::query()
            ->where('student_id', $this->studentId($request))
            ->findOrFail($id);

        if ($report->pdf_status !== 'ready' || ! $report->pdf_path || ! Storage::disk('public')->exists($report->pdf_path)) {
            GenerateWeeklyReportPdfJob::dispatch($report->id);

            return response()->json([
                'success' => true,
                'message' => 'Your PDF is being prepared. Please check again shortly.',
                'data' => ['pdf_status' => 'generating'],
            ], 202);
        }

        return Storage::disk('public')->download(
            $report->pdf_path,
            'Ofijan-Weekly-Report-'.$report->period_start->format('Y-m-d').'.pdf'
        );
    }

    public function recordAttemptQuestionTime(Request $request, int $attemptId, int $questionId)
    {
        $data = $request->validate([
            'active' => ['required', 'boolean'],
        ]);

        $credited = app(\App\Services\Performance\AttemptQuestionTimeTrackingService::class)
            ->record($this->studentId($request), $attemptId, $questionId, (bool) $data['active']);

        return $this->successResponse([
            'credited_seconds' => $credited,
        ], 'Question time recorded');
    }

    public function attempts(Request $request)
    {
        $sid = $this->studentId($request);
        $rows = StudentAnswer::query()
            ->whereHas('attempt', fn ($q) => $q->where('user_id', $sid))
            ->with('question:id,course_id,chapter_id,topic_id,sub_topic_id,bloom_level,difficulty')
            ->orderByDesc('answered_at')
            ->paginate(50);
        return $this->successResponse($rows, 'Attempt history');
    }

    public function standaloneAttempts(Request $request)
    {
        $sid = $this->studentId($request);
        $rows = StandaloneQuizAnswer::query()
            ->whereHas('attempt', fn ($q) => $q->where('user_id', $sid))
            ->with('question:id,quiz_id,question_type,difficulty')
            ->orderByDesc('answered_at')
            ->paginate(50);
        return $this->successResponse($rows, 'Standalone attempt history');
    }

    public function peerComparison(Request $request)
    {
        $sid = $this->studentId($request);
        $result = app(\App\Services\Platform\FeatureSwitches::class)->enabled('peer_comparison')
            ? $this->peers->compare($sid)
            : ['available' => false, 'reason' => 'Disabled'];

        return $this->successResponse($result, 'Peer comparison');
    }

    public function courseInventory(Request $request)
    {
        $departmentId = $request->user()?->department_id;
        if (! $departmentId) {
            return $this->successResponse([], 'No department is assigned to this student.');
        }
        $courseId = $request->input('course_id');
        return $this->successResponse(
            $this->coverage->courseInventory($courseId ? (int) $courseId : null, (int) $departmentId),
            'Course inventory'
        );
    }

    public function studyPlanProgress(Request $request)
    {
        $sid = $this->studentId($request);
        $planId = $request->query('plan_id') !== null ? (int) $request->query('plan_id') : null;
        $result = config('insights.features.study_plan_analytics', false)
            ? $this->studyPlans->planProgress($sid, $planId)
            : ['available' => false, 'reason' => 'Disabled'];
        return $this->successResponse($result, 'Study plan progress');
    }

    public function studyPlanReorder(Request $request)
    {
        $sid = $this->studentId($request);
        $planId = $request->query('plan_id') !== null ? (int) $request->query('plan_id') : null;
        $result = config('insights.features.study_plan_analytics', false)
            ? $this->studyPlans->reorderRecommendations($sid, $planId)
            : ['available' => false, 'reason' => 'Disabled'];
        return $this->successResponse($result, 'Study plan reorder');
    }

    public function studyPlanExamDate(Request $request)
    {
        $sid = $this->studentId($request);
        $planId = $request->query('plan_id') !== null ? (int) $request->query('plan_id') : null;
        $result = config('insights.features.study_plan_analytics', false)
            ? $this->studyPlans->examDateRecommendations($sid, $planId)
            : ['available' => false, 'reason' => 'Disabled'];
        return $this->successResponse($result, 'Exam date recommendations');
    }

    public function studyPlanGoalProgress(Request $request)
    {
        $sid = $this->studentId($request);
        $planId = $request->query('plan_id') !== null ? (int) $request->query('plan_id') : null;
        $result = config('insights.features.goals', false)
            ? $this->studyPlans->goalProgress($sid, $planId)
            : ['available' => false, 'reason' => 'Disabled'];
        return $this->successResponse($result, 'Goal progress');
    }

    public function forgottenTopics(Request $request)
    {
        $sid = $this->studentId($request);
        $result = config('insights.features.engagement_reminders', false)
            ? $this->engagement->forgottenTopicReminders($sid)
            : [];
        return $this->successResponse($result, 'Forgotten topics');
    }

    public function engagementRemindersProcess(Request $request)
    {
        // Admin/system trigger
        $count = $this->engagement->processReminders();
        return $this->successResponse(['created' => $count], 'Engagement reminders processed');
    }

    public function departmentAverage(Request $request)
    {
        $sid = $this->studentId($request);
        $result = app(\App\Services\Platform\FeatureSwitches::class)->enabled('peer_comparison')
            ? $this->peers->departmentAverage($sid)
            : ['available' => false, 'reason' => 'Disabled'];
        return $this->successResponse($result, 'Department average');
    }

    public function universityComparison(Request $request)
    {
        $sid = $this->studentId($request);
        $result = app(\App\Services\Platform\FeatureSwitches::class)->enabled('peer_comparison')
            ? $this->peers->universityComparison($sid)
            : ['available' => false, 'reason' => 'Disabled'];
        return $this->successResponse($result, 'University comparison');
    }
    public function submitExamResult(\Illuminate\Http\Request $request)
    {
        if (! app(\App\Services\Platform\FeatureSwitches::class)->enabled('exam_results')) {
            return $this->successResponse(['available' => false, 'reason' => 'Disabled'], 'Consented exam result');
        }
        $sid = $this->studentId($request);
        try {
            $result = $this->examResults->submit($sid, $request->all());
        } catch (\Throwable $e) {
            return $this->errorResponse($e->getMessage(), 422);
        }
        return $this->successResponse($result, 'Consented exam result saved');
    }

    public function examResults(\Illuminate\Http\Request $request)
    {
        $sid = $this->studentId($request);
        $rows = app(\App\Services\Platform\FeatureSwitches::class)->enabled('exam_results')
            ? $this->examResults->listForStudent($sid)
            : [];
        return $this->successResponse($rows, 'Consented exam results');
    }
}
