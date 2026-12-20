<?php

namespace App\Http\Controllers\Api\V1\StandaloneQuiz;

use App\Http\Controllers\Controller;
use App\Models\StandaloneQuiz;
use App\Models\StandaloneQuizAttempt;
use App\Models\StandaloneQuizAnswer;
use App\Services\StandaloneQuiz\StandaloneQuizContent;
use App\Services\StandaloneQuiz\StandaloneQuizRewards;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminStandaloneQuizController extends Controller
{
    public function __construct(private StandaloneQuizContent $content)
    {
    }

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
        $this->stored = [];
        $this->reusable = [];
        try {
            $quiz = DB::transaction(function () use ($data, $request) {
            $questions = $data['questions'] ?? [];
            unset($data['questions']);
            $data['created_by'] = $request->user()->id;
            $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(6));
            $quiz = StandaloneQuiz::create($data);
            $this->syncQuestions($quiz, $questions);
            return $quiz;
            });
        } catch (\Throwable $e) {
            $this->content->deleteImages($this->stored);
            throw $e;
        }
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
        $before = $this->imagePaths($quiz);
        $this->stored = [];
        $this->reusable = $before;
        try {
            DB::transaction(function () use ($quiz, $data) {
                $questions = $data['questions'] ?? null;
                unset($data['questions']);
                $quiz->update($data);
                if ($questions !== null) {
                    $quiz->questions()->delete();
                    $this->syncQuestions($quiz, $questions);
                }
            });
        } catch (\Throwable $e) {
            $this->content->deleteImages($this->stored);
            throw $e;
        }
        // Remove images the edited questions no longer use.
        $this->content->deleteImages(array_diff($before, $this->imagePaths($quiz)));
        return response()->json(['success' => true, 'data' => $quiz->fresh()->load('questions.options')]);
    }

    public function publish($id)
    {
        $quiz = StandaloneQuiz::with('questions.options')->findOrFail($id);
        if ($quiz->questions->isEmpty()) return response()->json(['success' => false, 'message' => 'Add at least one question before publishing.'], 422);
        foreach ($quiz->questions as $index => $question) {
            $problem = $this->publishProblem($question);
            if ($problem !== null) {
                return response()->json(['success' => false, 'message' => 'Question '.($index + 1).': '.$problem], 422);
            }
        }
        $quiz->update(['status' => 'published', 'published_at' => now()]);
        return response()->json(['success' => true, 'data' => $quiz->fresh()]);
    }

    private function publishProblem($question): ?string
    {
        if ($question->question_type === 'fill_blank') {
            return empty($question->accepted_answers) ? 'add at least one accepted answer.' : null;
        }
        $correct = $question->options->where('is_correct', true)->count();
        if ($question->question_type === 'true_false') {
            return $question->options->count() === 2 && $correct === 1 ? null : 'mark either True or False as the answer.';
        }
        if ($question->options->count() < 2 || $correct === 0) {
            // Keeps the original wording the CMS already shows.
            return 'every question needs at least two options and one correct answer.';
        }
        if ($question->question_type === 'single_choice' && $correct !== 1) {
            return 'single-choice questions must have exactly one correct option.';
        }

        return null;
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

    /**
     * Copy a quiz as a new draft with no time window. Images are copied too,
     * so editing either quiz later never removes the other's pictures.
     */
    public function duplicate(Request $request, $id)
    {
        $source = StandaloneQuiz::with('questions.options')->findOrFail($id);
        $rich = $this->rich();
        $copied = [];
        try {
            $quiz = DB::transaction(function () use ($source, $request, $rich, &$copied) {
                $data = Arr::only($source->getAttributes(), [
                    'description', 'instructions', 'quiz_type', 'league_id', 'duration_seconds', 'max_attempts',
                    'xp_reward', 'shuffle_questions', 'shuffle_options', 'show_correct_answers', 'show_explanations',
                ]);
                $data['title'] = Str::limit('Copy of '.$source->title, 255, '');
                $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(6));
                $data['status'] = 'draft';
                $data['created_by'] = $request->user()->id;
                if (! StandaloneQuizRewards::supported()) unset($data['league_id']);
                $quiz = StandaloneQuiz::create($data);

                foreach ($source->questions as $question) {
                    $attributes = Arr::only($question->getAttributes(), [
                        'question_text', 'explanation', 'question_type', 'points', 'time_limit_seconds', 'sort_order',
                        'passage_title', 'passage', 'media', 'accepted_answers',
                    ]);
                    if ($rich) {
                        $attributes['question_image'] = $this->content->copyImage($question->getAttributes()['question_image'] ?? null);
                        if ($attributes['question_image']) $copied[] = $attributes['question_image'];
                    }
                    // Raw attributes keep JSON columns as stored strings; set
                    // them through the casts instead.
                    foreach (['media', 'accepted_answers'] as $json) {
                        if (array_key_exists($json, $attributes)) $attributes[$json] = $question->{$json};
                    }
                    $copy = $quiz->questions()->create($attributes);

                    foreach ($question->options as $option) {
                        $optionAttributes = Arr::only($option->getAttributes(), ['option_text', 'is_correct', 'sort_order']);
                        if ($rich) {
                            $optionAttributes['option_image'] = $this->content->copyImage($option->getAttributes()['option_image'] ?? null);
                            if ($optionAttributes['option_image']) $copied[] = $optionAttributes['option_image'];
                        }
                        $copy->options()->create($optionAttributes);
                    }
                }

                return $quiz;
            });
        } catch (\Throwable $e) {
            $this->content->deleteImages($copied);
            throw $e;
        }

        $quiz = $quiz->fresh()->load('questions.options')->loadCount(['questions', 'attempts']);
        if (StandaloneQuizRewards::supported()) $quiz->load('league:id,name,slug');

        return response()->json(['success' => true, 'data' => $quiz], 201);
    }

    public function destroy($id)
    {
        // Soft delete: images stay so past results can still show them.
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
            'questions.*.question_type' => 'sometimes|in:'.implode(',', $this->types()),
            'questions.*.points' => 'sometimes|numeric|min:0.01|max:1000',
            // Seconds a question stays open in a live show; empty uses the show's default.
            'questions.*.time_limit_seconds' => 'nullable|integer|min:5|max:300',
            'questions.*.options' => 'nullable|array',
            'questions.*.options.*.option_text' => 'nullable|string',
            'questions.*.options.*.is_correct' => 'required|boolean',
        ] + ($this->rich() ? [
            'questions.*.question_image' => 'nullable|string',
            'questions.*.passage_title' => 'nullable|string|max:255',
            'questions.*.passage' => 'nullable|string|max:20000',
            'questions.*.media' => 'nullable|array',
            'questions.*.accepted_answers' => 'nullable|array|max:10',
            'questions.*.accepted_answers.*' => 'nullable|string|max:200',
            'questions.*.options.*.option_image' => 'nullable|string',
        ] : []));
    }

    private function rich(): bool
    {
        return StandaloneQuizContent::supported();
    }

    /** Before migration 2026_12_20_000003 only the two choice types exist. */
    private function types(): array
    {
        return $this->rich() ? StandaloneQuizContent::TYPES : ['single_choice', 'multiple_choice'];
    }

    /** Paths saved during this request, removed again if the save fails. */
    private array $stored = [];

    /** Images this quiz already has; only these may be sent back by path. */
    private array $reusable = [];

    private function imagePaths(StandaloneQuiz $quiz): array
    {
        if (! $this->rich()) return [];
        $questions = $quiz->questions()->with('options')->get();

        return $questions->pluck('question_image')
            ->merge($questions->flatMap(fn ($q) => $q->options->pluck('option_image')))
            ->filter()->unique()->values()->all();
    }

    private function image(?string $value, string $field): ?string
    {
        $path = $this->content->storeImage($value, $field);
        if ($path === null) return null;
        if (str_starts_with(trim((string) $value), 'data:')) {
            $this->stored[] = $path;
        } elseif (! in_array($path, $this->reusable, true)) {
            throw ValidationException::withMessages([$field => 'Upload the image again; only images added in the quiz editor can be used.']);
        }

        return $path;
    }

    private function syncQuestions(StandaloneQuiz $quiz, array $questions): void
    {
        $rich = $this->rich();
        foreach (array_values($questions) as $index => $item) {
            $field = "questions.{$index}";
            $type = $item['question_type'] ?? 'single_choice';
            $options = $type === 'fill_blank' ? [] : array_values($item['options'] ?? []);

            if ($type !== 'fill_blank' && count($options) < 2) {
                throw ValidationException::withMessages(["{$field}.options" => 'Add at least two options.']);
            }
            if ($type === 'true_false' && count($options) !== 2) {
                throw ValidationException::withMessages(["{$field}.options" => 'A true or false question has exactly two options.']);
            }

            $attributes = [
                'question_text' => $item['question_text'],
                'explanation' => $item['explanation'] ?? null,
                'question_type' => $type,
                'points' => $item['points'] ?? 1,
                'time_limit_seconds' => isset($item['time_limit_seconds']) && $item['time_limit_seconds'] !== '' ? (int) $item['time_limit_seconds'] : null,
                'sort_order' => $index,
            ];
            if ($rich) {
                $accepted = $this->content->normalizeAcceptedAnswers($item['accepted_answers'] ?? []);
                $attributes += [
                    'question_image' => $this->image($item['question_image'] ?? null, "{$field}.question_image"),
                    'passage_title' => isset($item['passage_title']) && trim($item['passage_title']) !== '' ? trim($item['passage_title']) : null,
                    'passage' => isset($item['passage']) && trim($item['passage']) !== '' ? $item['passage'] : null,
                    'media' => $this->content->normalizeMedia($item['media'] ?? null, "{$field}.media"),
                    'accepted_answers' => $type === 'fill_blank' ? $accepted : null,
                ];
            }
            $question = $quiz->questions()->create($attributes);

            foreach ($options as $optionIndex => $option) {
                $text = trim((string) ($option['option_text'] ?? ''));
                $image = $rich ? $this->image($option['option_image'] ?? null, "{$field}.options.{$optionIndex}.option_image") : null;
                if ($text === '' && $image === null) {
                    throw ValidationException::withMessages(["{$field}.options.{$optionIndex}.option_text" => 'Each option needs text or an image.']);
                }
                $question->options()->create(array_merge([
                    'option_text' => $text,
                    'is_correct' => (bool) $option['is_correct'],
                    'sort_order' => $optionIndex,
                ], $rich ? ['option_image' => $image] : []));
            }
        }
    }
}
