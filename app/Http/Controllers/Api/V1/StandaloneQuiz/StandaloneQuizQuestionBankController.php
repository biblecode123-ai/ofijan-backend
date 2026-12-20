<?php

namespace App\Http\Controllers\Api\V1\StandaloneQuiz;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Services\StandaloneQuiz\StandaloneQuizContent;
use App\Services\StandaloneQuiz\StandaloneQuizQuestionBank;
use Illuminate\Http\Request;

/**
 * Read-only question bank for the quiz editor: find an exam, list its
 * questions, and turn the picked ones into editor drafts.
 */
class StandaloneQuizQuestionBankController extends Controller
{
    public function __construct(private StandaloneQuizQuestionBank $bank)
    {
    }

    public function exams(Request $request)
    {
        $request->validate(['search' => 'nullable|string|max:200']);

        return response()->json(['success' => true, 'data' => $this->bank->exams($request->query('search'))]);
    }

    public function questions($examId)
    {
        $exam = Exam::findOrFail($examId);
        if (! $this->bank->examIsOpen($exam)) {
            return response()->json(['success' => false, 'message' => 'Questions from real exams stay in their exam.'], 403);
        }

        return response()->json(['success' => true, 'data' => [
            'exam' => ['id' => $exam->id, 'title' => $exam->exam_title],
            'questions' => $this->bank->questions($exam),
        ]]);
    }

    public function drafts(Request $request)
    {
        $data = $request->validate([
            'question_ids' => 'required|array|min:1|max:'.StandaloneQuizQuestionBank::MAX_DRAFTS,
            'question_ids.*' => 'integer',
        ]);

        $result = $this->bank->drafts($data['question_ids']);
        if (! StandaloneQuizContent::supported()) {
            // Before migration 000003 only choice questions with text can be saved.
            $result['questions'] = array_values(array_filter($result['questions'], function ($q) use (&$result) {
                if (in_array($q['question_type'], ['single_choice', 'multiple_choice'], true)) return true;
                $result['skipped'][] = ['id' => $q['source_question_id'], 'reason' => 'This server needs its latest update for this question type.'];

                return false;
            }));
        }

        return response()->json(['success' => true, 'data' => $result]);
    }
}
