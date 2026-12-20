<?php

namespace App\Http\Controllers\Api\V1\StandaloneQuiz;

use App\Http\Controllers\Controller;
use App\Models\StandaloneQuiz;
use App\Models\StandaloneQuizAttempt;
use App\Models\StandaloneQuizAnswer;
use App\Services\StandaloneQuiz\StandaloneQuizRewards;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminStandaloneQuizController extends Controller
{
    public function index(Request $request)
    {
        $query = StandaloneQuiz::withCount(['questions', 'attempts'])->latest();
        if (StandaloneQuizRewards::supported()) $query->with('league:id,name,slug');
        if ($request->filled('search')) $query->where('title', 'like', '%'.$request->query('search').'%');
        if ($request->filled('status')) $query->where('status', $request->query('status'));
        if ($request->filled('league_id') && StandaloneQuizRewards::supported()) $query->where('league_id', (int) $request->query('league_id'));
        return response()->json(['success' => true, 'data' => $query->paginate(20)]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $quiz = DB::transaction(function () use ($data, $request) {
            $questions = $data['questions'] ?? [];
            unset($data['questions']);
            $data['created_by'] = $request->user()->id;
            $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(6));
            $quiz = StandaloneQuiz::create($data);
            $this->syncQuestions($quiz, $questions);
            return $quiz;
        });
        return response()->json(['success' => true, 'data' => $quiz->load('questions.options')], 201);
    }

    public function show($id)
    {
        $quiz = StandaloneQuiz::with('questions.options')->withCount('attempts')->findOrFail($id);
        if (StandaloneQuizRewards::supported()) $quiz->load('league:id,name,slug');

        return response()->json(['success' => true, 'data' => $quiz]);
    }

    public function update(Request $request, $id)
    {
        $quiz = StandaloneQuiz::findOrFail($id);
        $data = $this->validated($request, false);
        if (array_key_exists('questions', $data) && $quiz->attempts()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Question content is locked after the first student attempt so historical results remain accurate.',
            ], 409);
        }
        DB::transaction(function () use ($quiz, $data) {
            $questions = $data['questions'] ?? null;
            unset($data['questions']);
            $quiz->update($data);
            if ($questions !== null) {
                $quiz->questions()->delete();
                $this->syncQuestions($quiz, $questions);
            }
        });
        return response()->json(['success' => true, 'data' => $quiz->fresh()->load('questions.options')]);
    }

    public function publish($id)
    {
        $quiz = StandaloneQuiz::with('questions.options')->findOrFail($id);
        if ($quiz->questions->isEmpty()) return response()->json(['success' => false, 'message' => 'Add at least one question before publishing.'], 422);
        foreach ($quiz->questions as $question) {
            if ($question->options->count() < 2 || $question->options->where('is_correct', true)->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'Every question needs at least two options and one correct answer.'], 422);
            }
            if ($question->question_type === 'single_choice' && $question->options->where('is_correct', true)->count() !== 1) {
                return response()->json(['success' => false, 'message' => 'Single-choice questions must have exactly one correct option.'], 422);
            }
        }
        $quiz->update(['status' => 'published', 'published_at' => now()]);
        return response()->json(['success' => true, 'data' => $quiz->fresh()]);
    }

    public function report($id)
    {
        $quiz = StandaloneQuiz::with('questions')->findOrFail($id);
        $completed = StandaloneQuizAttempt::where('quiz_id', $quiz->id)->where('status', 'completed');
        $summary = [
            'attempts' => (clone $completed)->count(),
            'unique_students' => (clone $completed)->distinct('user_id')->count('user_id'),
            'average_score' => round((float) ((clone $completed)->avg('score') ?? 0), 2),
            'average_percentage' => round((float) ((clone $completed)->selectRaw('AVG(CASE WHEN max_score > 0 THEN (score / max_score) * 100 ELSE 0 END) as average_percentage')->value('average_percentage') ?? 0), 2),
        ];

        $questionStats = $quiz->questions->map(function ($question) use ($quiz) {
            $answers = StandaloneQuizAnswer::where('question_id', $question->id)
                ->whereHas('attempt', fn ($query) => $query->where('quiz_id', $quiz->id)->where('status', 'completed'));
            $total = (clone $answers)->count();
            $correct = (clone $answers)->where('is_correct', true)->count();

            return [
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'responses' => $total,
                'correct_responses' => $correct,
                'accuracy_percentage' => $total > 0 ? round(($correct / $total) * 100, 2) : 0,
            ];
        })->values();

        return response()->json(['success' => true, 'data' => [
            'quiz' => ['id' => $quiz->id, 'title' => $quiz->title],
            'summary' => $summary,
            'questions' => $questionStats,
        ]]);
    }

    public function destroy($id)
    {
        $quiz = StandaloneQuiz::findOrFail($id);
        $quiz->delete();
        return response()->json(['success' => true]);
    }

    private function validated(Request $request, bool $creating): array
    {
        $data = $this->rules($request, $creating);
        if (! StandaloneQuizRewards::supported()) unset($data['league_id']);

        return $data;
    }

    private function rules(Request $request, bool $creating): array
    {
        return $request->validate([
            'title' => ($creating ? 'required' : 'sometimes').'|string|max:255',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'quiz_type' => 'sometimes|in:practice',
            // The league this quiz counts toward (XP, streak and leaderboard).
            'league_id' => 'nullable|integer|exists:leagues,id',
            'duration_seconds' => 'nullable|integer|min:1|max:86400',
            'max_attempts' => 'nullable|integer|min:1|max:100',
            'xp_reward' => 'sometimes|integer|min:0|max:100000',
            'shuffle_questions' => 'sometimes|boolean',
            'shuffle_options' => 'sometimes|boolean',
            'show_correct_answers' => 'sometimes|boolean',
            'show_explanations' => 'sometimes|boolean',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'questions' => 'sometimes|array',
            'questions.*.question_text' => 'required_with:questions|string',
            'questions.*.explanation' => 'nullable|string',
            'questions.*.question_type' => 'sometimes|in:single_choice,multiple_choice',
            'questions.*.points' => 'sometimes|numeric|min:0.01|max:1000',
            'questions.*.options' => 'required_with:questions|array|min:2',
            'questions.*.options.*.option_text' => 'required|string',
            'questions.*.options.*.is_correct' => 'required|boolean',
        ]);
    }

    private function syncQuestions(StandaloneQuiz $quiz, array $questions): void
    {
        foreach (array_values($questions) as $index => $item) {
            $question = $quiz->questions()->create([
                'question_text' => $item['question_text'],
                'explanation' => $item['explanation'] ?? null,
                'question_type' => $item['question_type'] ?? 'single_choice',
                'points' => $item['points'] ?? 1,
                'sort_order' => $index,
            ]);
            foreach (array_values($item['options'] ?? []) as $optionIndex => $option) {
                $question->options()->create([
                    'option_text' => $option['option_text'],
                    'is_correct' => (bool) $option['is_correct'],
                    'sort_order' => $optionIndex,
                ]);
            }
        }
    }
}
