<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use App\Models\ExamCategory;
use App\Services\RealExam\RealExamPasswordService;
use App\Services\RealExam\RealExamService;
use App\Support\ExamLifecycle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TeacherExamController extends Controller
{
    /**
     * List exams created by the authenticated teacher.
     */
    public function index(Request $request)
    {
        $teacher = $request->user();

        $exams = Exam::where('created_by', $teacher->id)
            ->with(['category:id,name,slug', 'questions'])
            ->withCount(['questions', 'examAttempts'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 10));

        return response()->json($exams);
    }

    /**
     * Create a new exam (optionally with questions).
     */
    public function store(Request $request)
    {
        // The teacher workflow creates REAL EXAMS ONLY (spec §3/§4):
        // any other category (Study/Test/Gaming/…) is rejected here —
        // admins/encoders keep the generic /exams CRUD for those.
        $realCategory = $this->realExamCategory();
        if (! $realCategory) {
            return response()->json([
                'message' => 'The Real Exam category is not configured.',
            ], 500);
        }

        $validated = $request->validate([
            'exam_title' => 'required|string|max:255',
            'category_id' => 'required|exists:exam_categories,id',
            'total_time' => 'required|integer|min:1',
            'password' => 'required|string|min:4|max:255',
            'is_active' => 'boolean',
            'questions' => 'nullable|array',
            'questions.*.question_text' => 'required_with:questions|string',
            'questions.*.question_type' => 'required_with:questions|in:multiple_choice,true_false,matching,essay,blank',
            'questions.*.topic_id' => 'nullable|exists:topics,id',
            'questions.*.explanation' => 'nullable|string',
            'questions.*.points' => 'integer|min:1',
            'questions.*.options' => 'required_if:questions.*.question_type,multiple_choice|required_if:questions.*.question_type,true_false|array',
            'questions.*.options.*.option_text' => 'required_with:questions.*.options|string',
            'questions.*.options.*.is_correct' => 'required_with:questions.*.options|boolean',
            'questions.*.answer' => 'required_if:questions.*.question_type,blank|string',
            'questions.*.passage_id' => 'nullable|exists:passages,id',
        ]);

        if ((int) $validated['category_id'] !== (int) $realCategory->id) {
            return response()->json([
                'message' => 'Only the Real Exam category is allowed in the teacher examination workflow.',
                'errors' => ['category_id' => ['Only the Real Exam category is allowed.']],
            ], 422);
        }

        $teacher = $request->user();

        $exam = DB::transaction(function () use ($validated, $teacher) {
            $exam = Exam::create([
                'exam_title' => $validated['exam_title'],
                'category_id' => $validated['category_id'],
                'total_time' => $validated['total_time'],
                'is_active' => false, // teacher exams start as DRAFT: invisible to students
                'is_premium' => false,
                'audience' => 'specific',
                'created_by' => $teacher->id,
            ]);

            // Exam access password: one-way hash only (never the legacy
            // plaintext column), and the exam enters the lifecycle as draft.
            RealExamPasswordService::setPassword($exam, $validated['password']);
            $exam->forceFill(['lifecycle_status' => ExamLifecycle::DRAFT])->save();

            // Only process questions if they are provided and not empty
            if (!empty($validated['questions'])) {
                foreach ($validated['questions'] as $index => $questionData) {
                    $question = Question::create([
                        'question_text' => $questionData['question_text'],
                        'question_type' => $questionData['question_type'],
                        'topic_id' => $questionData['topic_id'] ?? null,
                        'explanation' => $questionData['explanation'] ?? null,
                        'answer' => $questionData['answer'] ?? null,
                        'points' => $questionData['points'] ?? 1,
                        'created_by' => $teacher->id,
                        'approved' => true,
                        'passage_id' => $questionData['passage_id'] ?? null,
                    ]);

                    // Link question to exam via pivot table
                    $exam->questions()->attach($question->id, [
                        'order_number' => $index + 1,
                        'points' => $questionData['points'] ?? 1,
                    ]);

                    if (isset($questionData['options'])) {
                        foreach ($questionData['options'] as $optionData) {
                            QuestionOption::create([
                                'question_id' => $question->id,
                                'option_text' => $optionData['option_text'],
                                'is_correct' => $optionData['is_correct'] ?? false,
                            ]);
                        }
                    }
                }
            }

            return $exam->load(['questions.options', 'category']);
        });

        return response()->json([
            'message' => 'Exam created successfully',
            'exam' => $exam,
        ], 201);
    }

    /**
     * Get a single exam with full question details.
     */
    public function show(Request $request, $id)
    {
        $teacher = $request->user();

        $exam = Exam::where('id', $id)
            ->where('created_by', $teacher->id)
            ->with(['category', 'questions.options', 'questions.topic'])
            ->firstOrFail();

        return response()->json(['exam' => $exam]);
    }

    /**
     * Update exam details (title, time, status, etc.).
     */
    public function update(Request $request, $id)
    {
        $teacher = $request->user();

        $exam = Exam::where('id', $id)
            ->where('created_by', $teacher->id)
            ->firstOrFail();

        if (ExamLifecycle::isGoverned($exam)
            && in_array($exam->lifecycle_status, [ExamLifecycle::STARTED, ExamLifecycle::COMPLETED], true)) {
            return response()->json([
                'message' => 'This exam has already been started; its configuration is locked.',
            ], 409);
        }

        $validated = $request->validate([
            'exam_title' => 'string|max:255',
            'category_id' => 'exists:exam_categories,id',
            'total_time' => 'integer|min:1',
            'password' => 'nullable|string|min:4|max:255',
            'is_active' => 'boolean',
        ]);

        // Password changes go through the hash service, never plaintext.
        if (array_key_exists('password', $validated)) {
            RealExamPasswordService::setPassword($exam, $validated['password']);
            unset($validated['password']);
        }

        $exam->update($validated);

        return response()->json([
            'message' => 'Exam updated successfully',
            'exam' => $exam->fresh(['category', 'questions']),
        ]);
    }

    /**
     * Delete exam (soft delete).
     */
    public function destroy(Request $request, $id)
    {
        $teacher = $request->user();

        $exam = Exam::where('id', $id)
            ->where('created_by', $teacher->id)
            ->firstOrFail();

        $exam->delete();

        return response()->json(['message' => 'Exam deleted successfully']);
    }

    /**
     * Add questions to an existing exam.
     */
    public function addQuestions(Request $request, $examId)
    {
        $teacher = $request->user();

        $exam = Exam::where('id', $examId)
            ->where('created_by', $teacher->id)
            ->firstOrFail();

        $validated = $request->validate([
            'questions' => 'required|array|min:1',
            'questions.*.question_text' => 'required|string',
            'questions.*.question_type' => 'required|in:multiple_choice,true_false,matching,essay,blank',
            'questions.*.topic_id' => 'nullable|exists:topics,id',
            'questions.*.explanation' => 'nullable|string',
            'questions.*.points' => 'integer|min:1',
            'questions.*.options' => 'array',
            'questions.*.options.*.option_text' => 'required_with:questions.*.options|string',
            'questions.*.options.*.is_correct' => 'required_with:questions.*.options|boolean',
            'questions.*.answer' => 'nullable|string',
            'questions.*.passage_id' => 'nullable|exists:passages,id',
        ]);

        $created = DB::transaction(function () use ($validated, $teacher, $exam) {
            $lastOrder = \DB::table('exam_questions')->where('exam_id', $exam->id)->max('order_number') ?? 0;
            $questions = [];

            foreach ($validated['questions'] as $index => $questionData) {
                $question = Question::create([
                    'question_text' => $questionData['question_text'],
                    'question_type' => $questionData['question_type'],
                    'topic_id' => $questionData['topic_id'] ?? null,
                    'explanation' => $questionData['explanation'] ?? null,
                    'answer' => $questionData['answer'] ?? null,
                    'points' => $questionData['points'] ?? 1,
                    'created_by' => $teacher->id,
                    'approved' => true,
                    'passage_id' => $questionData['passage_id'] ?? null,
                ]);

                // Link to exam via pivot table
                $exam->questions()->attach($question->id, [
                    'order_number' => $lastOrder + $index + 1,
                    'points' => $questionData['points'] ?? 1,
                ]);

                // NEW: Handle options saving (was missing before)
                if (isset($questionData['options']) && !empty($questionData['options'])) {
                    foreach ($questionData['options'] as $optionData) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_text' => $optionData['option_text'],
                            'is_correct' => $optionData['is_correct'] ?? false,
                        ]);
                    }
                }

                $questions[] = $question->fresh('options');
            }

            return $questions;
        });

        return response()->json([
            'message' => 'Questions added successfully',
            'questions' => $created,
        ], 201);
    }

    /**
     * Remove a question from an exam.
     */
    public function removeQuestion(Request $request, $examId, $questionId)
    {
        $teacher = $request->user();

        $exam = Exam::where('id', $examId)
            ->where('created_by', $teacher->id)
            ->firstOrFail();

        $exam->questions()->detach($questionId);

        return response()->json(['message' => 'Question removed from exam']);
    }

    /**
     * Update exam total_time (for real-time time changes).
     */
    public function updateTime(Request $request, $examId)
    {
        $teacher = $request->user();

        $exam = Exam::where('id', $examId)
            ->where('created_by', $teacher->id)
            ->firstOrFail();

        $validated = $request->validate([
            'total_time' => 'required|integer|min:1',
        ]);

        $exam->update($validated);

        return response()->json([
            'message' => 'Exam time updated successfully',
            'exam_id' => $exam->id,
            'total_time' => $exam->total_time,
        ]);
    }

    /**
     * Get available topics for creating questions.
     */
    public function getTopics(Request $request)
    {
        $topics = Topic::where('is_active', true)
            ->select('id', 'topic_name')
            ->orderBy('topic_name')
            ->paginate(10); // eager:ok

        return response()->json(['topics' => $topics]);
    }

    /**
     * Get available exam categories.
     */
    public function getCategories(Request $request)
    {
        $categories = ExamCategory::select('id', 'name', 'slug')
            ->orderBy('name')
            ->paginate(10); // eager:ok

        return response()->json(['categories' => $categories]);
    }

    /** Canonical real-exam category (slug first, flag fallback). */
    private function realExamCategory(): ?ExamCategory
    {
        $bySlug = ExamCategory::where('slug', 'real-exam')->first();
        if ($bySlug) {
            return $bySlug;
        }

        try {
            return ExamCategory::where('is_real_exam', true)->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Get questions by topic for teacher.
     */
    public function getTopicQuestions(Request $request, $topicId)
    {
        $validator = Validator::make(['topic_id' => $topicId], [
            'topic_id' => 'required|exists:topics,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $perPage = min(max((int) $request->input('per_page', 50), 1), 100);
        $questions = Question::where('topic_id', $topicId)
            ->with(['topic', 'options', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json($questions);
    }
}
