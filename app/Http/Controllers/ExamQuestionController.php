<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Exam;
use App\Models\Question;
use App\Services\Question\QuestionAuthorizationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ExamQuestionController extends Controller
{
    /**
     * Batch add questions to an exam.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $examId
     * @return \Illuminate\Http\JsonResponse
     */
    public function batchAdd(Request $request, $examId = null)
    {
        // Accept the exam id from the route path or the request body — the CMS
        // client posts to /exam-questions/batch with exam_id in the JSON body.
        $examId = $examId ?? $request->input('exam_id');
        $validator = Validator::make(array_merge($request->all(), ['exam_id' => $examId]), [
            'exam_id' => 'required|exists:exams,id',
            'question_ids' => 'required|array|min:1|max:500',
            'question_ids.*' => 'integer|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $exam = Exam::findOrFail($examId);
        
        // Check if user can manage this exam
        if (!$this->canManageExam($exam)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $questionIds = array_values(array_unique($validator->validated()['question_ids']));
        $questions = Question::with('topic.chapter.course.departments')
            ->whereIn('id', $questionIds)
            ->get();

        if ($questions->count() !== count($questionIds)) {
            return response()->json(['message' => 'One or more questions were not found.'], 404);
        }

        $user = $request->user();
        if ($user && $user->hasRole('teacher')) {
            $examDepartment = $exam->department ?: Department::find($exam->department_id);
            if (! $examDepartment) {
                return response()->json(['message' => 'The exam must have a department before questions can be added.'], 422);
            }

            foreach ($questions as $question) {
                $questionDepartments = $question->topic?->chapter?->course?->departments ?? collect();
                $departmentMatches = $questionDepartments->contains(function ($department) use ($examDepartment) {
                    return (int) $department->id === (int) $examDepartment->id
                        || mb_strtolower(trim((string) $department->name)) === mb_strtolower(trim((string) $examDepartment->name));
                });
                $ownsQuestion = app(QuestionAuthorizationService::class)->canManage($user, $question);

                if ($questionDepartments->isNotEmpty() && ! $departmentMatches) {
                    return response()->json(['message' => 'Questions must belong to the exam department.'], 403);
                }
                if (! $ownsQuestion && (! $question->approved || ! $departmentMatches)) {
                    return response()->json(['message' => 'You may add only approved questions from your department or questions you own.'], 403);
                }
            }
        }

        $added = DB::transaction(function () use ($exam, $questionIds) {
            $lastOrder = DB::table('exam_questions')->where('exam_id', $exam->id)->max('order_number') ?? 0;
            $addedCount = 0;

            foreach ($questionIds as $index => $questionId) {
                // Check if question is already attached to this exam
                $existing = DB::table('exam_questions')
                    ->where('exam_id', $exam->id)
                    ->where('question_id', $questionId)
                    ->first();

                if (!$existing) {
                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $questionId,
                        'order_number' => $lastOrder + $index + 1,
                        'points' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $addedCount++;
                }
            }

            return $addedCount;
        });

        return response()->json([
            'message' => "Successfully added {$added} questions to exam",
            'added_count' => $added,
        ]);
    }

    /**
     * Check if user can manage the exam.
     *
     * @param  \App\Models\Exam  $exam
     * @return bool
     */
    private function canManageExam(Exam $exam): bool
    {
        $user = request()->user();
        
        if (!$user) {
            return false;
        }

        // Admin can manage all exams
        if ($user->role()?->first()?->slug === 'admin') {
            return true;
        }

        // Encoder can manage all exams
        if ($user->role()?->first()?->slug === 'encoder') {
            return true;
        }

        // Teacher can manage their own exams
        if ($user->role()?->first()?->slug === 'teacher' && $exam->created_by === $user->id) {
            return true;
        }

        return false;
    }
}
