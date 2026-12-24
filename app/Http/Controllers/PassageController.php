<?php

namespace App\Http\Controllers;

use App\Http\Resources\PassageResource;
use App\Http\Resources\QuestionResource;
use App\Models\Passage;
use App\Models\Question;
use App\Services\Exam\ExamContentSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PassageController extends Controller
{
    /**
     * Display a listing of passages created by the authenticated user.
     */
    public function index(Request $request)
    {
        $userId = $request->user()?->id;

        $query = Passage::select('id', 'title', 'content', 'created_by', 'created_at', 'updated_at')
            ->with(['instructions' => fn ($query) => $query->where('is_active', true)->orderBy('order_index')])
            ->withCount('questions')
            ->orderBy('created_at', 'desc');

        if ($userId) {
            $query->where('created_by', $userId);
        }

        $perPage = (int) $request->input('per_page', 100);
        $passages = $query->paginate($perPage);
            
        return PassageResource::collection($passages);
    }

    /**
     * Get all passages created by the authenticated user.
     */
    public function listAll(Request $request)
    {
        $userId = $request->user()?->id;

        $query = Passage::select('id', 'title', 'content', 'created_by')->with(['instructions' => fn ($query) => $query->where('is_active', true)->orderBy('order_index')])->orderBy('title', 'asc');
        if ($userId) {
            $query->where('created_by', $userId);
        }

        $passages = $query->get();
        return response()->json([
            'success' => true,
            'data' => $passages
        ]);
    }

    /**
     * Store a newly created passage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
            'question_ids' => 'nullable|array',
            'question_ids.*' => 'exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        return DB::transaction(function () use ($request) {
            $passage = Passage::create([
                'title' => $request->title,
                'content' => ExamContentSanitizer::clean($request->content),
                'created_by' => $request->user()?->id,
            ]);

            if ($request->has('question_ids')) {
                Question::whereIn('id', $request->question_ids)->update(['passage_id' => $passage->id]);
            }

            return new PassageResource($passage->load(['questions', 'instructions']));
        });
    }

    /**
     * Display the specified passage with its questions.
     */
    public function show($id)
    {
        $passage = Passage::with(['questions.options', 'questions.topic', 'instructions'])->findOrFail($id);
        return new PassageResource($passage);
    }

    /**
     * Update the specified passage.
     */
    public function update(Request $request, $id)
    {
        $passage = Passage::findOrFail($id);
        $userId = $request->user()?->id;

        if ($userId && $passage->created_by && (int) $passage->created_by !== (int) $userId) {
            return response()->json(['message' => 'You can only edit passages created by yourself.'], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $passage->update(['title' => $request->input('title'), 'content' => ExamContentSanitizer::clean($request->input('content'))]);
        $passage->load('instructions');
        
        return new PassageResource($passage);
    }

    /**
     * Remove the specified passage.
     */
    public function destroy(Request $request, $id)
    {
        $passage = Passage::findOrFail($id);
        $userId = $request->user()?->id;

        if ($userId && $passage->created_by && (int) $passage->created_by !== (int) $userId) {
            return response()->json(['message' => 'You can only delete passages created by yourself.'], 403);
        }
        
        $passage->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Passage deleted successfully'
        ]);
    }

    /**
     * Get only questions for a specific passage.
     * PROTECTED: department + Premium preview enforced by middleware and controller logic.
     */
    public function getQuestions(Request $request, $id)
    {
        $passage = Passage::findOrFail($id);
        $user = $request->user();

        // Department isolation: passage belongs to questions, which belong to topics
        // We need to check if any of these questions belong to Premium exams
        // and enforce the preview limit accordingly.
        $allQuestions = $passage->questions()->with(['options', 'topic', 'images', 'passage.instructions', 'instructions', 'group.instructions'])->get();

        // Apply Premium preview logic using ExamAccessService
        // Check if any of these questions belong to Premium exams
        $premiumQuestions = collect();
        foreach ($allQuestions as $question) {
            $examQuestions = DB::table('exam_questions')
                ->where('question_id', $question->id)
                ->pluck('exam_id');
            
            foreach ($examQuestions as $examId) {
                $exam = \App\Models\Exam::find($examId);
                if ($exam && \App\Services\Exam\ExamAccessService::isPremiumContent($exam)) {
                    $premiumQuestions->push($question);
                    break;
                }
            }
        }

        // If user is not Premium and there are Premium questions, limit to 5 total
        if ($user && !$user->isPremium() && $premiumQuestions->count() > 0) {
            $limit = \App\Services\Exam\ExamAccessService::premiumPreviewLimit();
            if ($allQuestions->count() > $limit) {
                $allQuestions = $allQuestions->take($limit);
            }
        }

        return QuestionResource::collection($allQuestions);
    }
}
