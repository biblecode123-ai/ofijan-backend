<?php

namespace App\Services\StandaloneQuiz;

use App\Models\Exam;
use App\Models\Question;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Lets the quiz editor reuse questions that already exist in the question
 * bank. It only reads: picked questions come back as editor drafts, and
 * nothing is stored until the author saves the quiz. Images travel as data
 * URLs, so they go through the same checks as an upload.
 *
 * Questions from real-exam categories are never offered or converted: those
 * are the secured exams.
 */
class StandaloneQuizQuestionBank
{
    public const MAX_DRAFTS = 50;

    private const CHOICE_TYPES = ['multiple_choice', 'single_choice', 'mcq', 'image', 'text'];
    private const BLANK_TYPES = ['fill_blank', 'blank', 'short_answer'];

    public function __construct(private StandaloneQuizContent $content)
    {
    }

    /** Exams to pick questions from, newest first. */
    public function exams(?string $search, int $limit = 30): array
    {
        $query = Exam::query()
            ->with('category:id,name,slug,is_real_exam')
            ->withCount('questions')
            ->whereHas('questions')
            ->orderByDesc('id')
            ->limit(max(1, min($limit, 100)));
        $this->openExamsOnly($query);
        if ($search !== null && trim($search) !== '') {
            $query->where('exam_title', 'like', '%'.trim($search).'%');
        }

        return $query->get()->map(fn (Exam $exam) => [
            'id' => $exam->id,
            'title' => $exam->exam_title,
            'category' => $exam->category?->name,
            'questions_count' => (int) $exam->questions_count,
            'is_premium' => (bool) $exam->is_premium,
        ])->values()->all();
    }

    public function examIsOpen(Exam $exam): bool
    {
        $query = Exam::whereKey($exam->id);
        $this->openExamsOnly($query);

        return $query->exists();
    }

    /** One exam's questions, with whether each can become a quiz question. */
    public function questions(Exam $exam): array
    {
        $questions = $exam->questions()->with(['options', 'passage', 'images'])->get();

        return $questions->map(function (Question $question) {
            [$type, $reason] = $this->plan($question);

            return [
                'id' => $question->id,
                'question_text' => Str::limit($this->plain($question->question_text), 300),
                'question_type' => $question->question_type,
                'quiz_type' => $type,
                'supported' => $reason === null,
                'reason' => $reason,
                'options_count' => $question->options->count(),
                'has_image' => (bool) ($question->question_image || $question->images->isNotEmpty()),
                'passage_title' => $question->passage?->title,
            ];
        })->values()->all();
    }

    /**
     * Editor drafts for the picked questions, in the order they were picked.
     *
     * @return array{questions: array, skipped: array, notes: array}
     */
    public function drafts(array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        $closed = $this->securedQuestionIds($ids);
        $found = Question::with(['options', 'passage', 'images'])->whereIn('id', $ids)->get()->keyBy('id');

        $drafts = [];
        $skipped = [];
        $notes = [];
        foreach ($ids as $id) {
            $question = $found->get($id);
            if (! $question) {
                $skipped[] = ['id' => $id, 'reason' => 'This question no longer exists.'];
                continue;
            }
            if (in_array($id, $closed, true)) {
                $skipped[] = ['id' => $id, 'reason' => 'Questions from real exams stay in their exam.'];
                continue;
            }
            [$type, $reason] = $this->plan($question);
            if ($reason !== null) {
                $skipped[] = ['id' => $id, 'reason' => $reason];
                continue;
            }

            $draft = $this->draft($question, $type);
            if ($draft['image_left_out']) {
                $notes[] = ['id' => $id, 'note' => 'Its picture could not be copied. Add it again in the editor.'];
            }
            unset($draft['image_left_out']);
            $drafts[] = $draft;
        }

        return ['questions' => $drafts, 'skipped' => $skipped, 'notes' => $notes];
    }

    /** Leaves out exams in real-exam categories. */
    private function openExamsOnly(Builder $query): void
    {
        if (\Illuminate\Support\Facades\Schema::hasColumn('exams', 'is_real_exam')) {
            $query->where(fn (Builder $q) => $q->whereNull('exams.is_real_exam')->orWhere('exams.is_real_exam', false));
        }
        $query->where(function (Builder $q) {
            $q->whereNull('category_id')
                ->orWhereHas('category', function (Builder $c) {
                    $c->where(fn (Builder $x) => $x->whereNull('is_real_exam')->orWhere('is_real_exam', false))
                        ->whereNotIn('slug', ['real-exam', 'realexam']);
                });
        });
    }

    /** Ids among these that belong to a real exam, through the pivot or their own exam. */
    private function securedQuestionIds(array $ids): array
    {
        if ($ids === []) return [];
        $securedExams = Exam::query()
            ->where(function (Builder $q) {
                $q->whereHas('category', function (Builder $c) {
                    $c->where('is_real_exam', true)->orWhereIn('slug', ['real-exam', 'realexam']);
                });
                if (\Illuminate\Support\Facades\Schema::hasColumn('exams', 'is_real_exam')) {
                    $q->orWhere('exams.is_real_exam', true);
                }
            })
            ->pluck('id');
        if ($securedExams->isEmpty()) return [];

        $viaPivot = DB::table('exam_questions')->whereIn('question_id', $ids)->whereIn('exam_id', $securedExams)->pluck('question_id');
        $viaOwn = \Illuminate\Support\Facades\Schema::hasColumn('questions', 'exam_id')
            ? Question::whereIn('id', $ids)->whereIn('exam_id', $securedExams)->pluck('id')
            : collect();

        return $viaPivot->merge($viaOwn)->map(fn ($v) => (int) $v)->unique()->values()->all();
    }

    /** [quiz type, null] when it converts, or [null, reason] when it doesn't. */
    private function plan(Question $question): array
    {
        $type = strtolower((string) $question->question_type);
        $options = $question->options->filter(fn ($o) => trim((string) $o->option_text) !== '');
        $correct = $options->where('is_correct', true)->count();

        if ($type === 'true_false') {
            if ($options->count() === 2 && $correct === 1) return ['true_false', null];
            if ($options->isEmpty() && $this->trueFalseAnswer($question) !== null) return ['true_false', null];

            return [null, 'No answer is marked for this true or false question.'];
        }
        if (in_array($type, self::BLANK_TYPES, true)) {
            return $this->acceptedAnswers($question) !== []
                ? ['fill_blank', null]
                : [null, 'No accepted answer is stored for this question.'];
        }
        if (in_array($type, self::CHOICE_TYPES, true) || $type === '') {
            if ($options->count() < 2) return [null, 'It has fewer than two options.'];
            if ($correct === 0) return [null, 'No correct option is marked.'];

            return [$correct === 1 ? 'single_choice' : 'multiple_choice', null];
        }

        return [null, 'Quizzes cannot hold '.str_replace('_', ' ', $type).' questions.'];
    }

    private function draft(Question $question, string $type): array
    {
        $imageRef = $question->question_image ?: $question->images->first()?->image_url;
        $image = $this->imageData($imageRef);

        $options = [];
        if ($type === 'true_false' && $question->options->isEmpty()) {
            $answer = $this->trueFalseAnswer($question);
            $options = [
                ['option_text' => 'True', 'option_image' => null, 'is_correct' => $answer === true],
                ['option_text' => 'False', 'option_image' => null, 'is_correct' => $answer === false],
            ];
        } elseif ($type !== 'fill_blank') {
            foreach ($question->options as $option) {
                $text = $this->plain($option->option_text);
                if ($text === '') continue;
                $options[] = ['option_text' => $text, 'option_image' => null, 'is_correct' => (bool) $option->is_correct];
            }
        }

        $passage = $question->passage;

        return [
            'source_question_id' => $question->id,
            'question_text' => $this->plain($question->question_text),
            'question_type' => $type,
            'explanation' => $question->explanation ? $this->plain($question->explanation) : null,
            'points' => 1,
            'question_image' => $image,
            'passage_title' => $passage?->title ? Str::limit($this->plain($passage->title), 255, '') : null,
            'passage' => $passage?->content ? Str::limit($this->plain($passage->content), 20000, '') : null,
            'media' => null,
            'accepted_answers' => $type === 'fill_blank' ? $this->acceptedAnswers($question) : [],
            'options' => $options,
            'image_left_out' => $imageRef && $image === null,
        ];
    }

    private function trueFalseAnswer(Question $question): ?bool
    {
        $answer = strtolower(trim($this->plain((string) $question->answer)));

        return match ($answer) {
            'true', 't', 'yes' => true,
            'false', 'f', 'no' => false,
            default => null,
        };
    }

    private function acceptedAnswers(Question $question): array
    {
        $answers = [];
        $raw = $this->plain((string) $question->answer);
        if ($raw !== '') {
            $answers = preg_split('/\s*[|;]\s*/', $raw) ?: [];
        }
        foreach ($question->options->where('is_correct', true) as $option) {
            $answers[] = $this->plain($option->option_text);
        }

        return $this->content->normalizeAcceptedAnswers($answers);
    }

    /** Text without HTML tags or entities, with tidy spaces. */
    private function plain(?string $text): string
    {
        $text = (string) $text;
        $text = preg_replace('#<\s*br\s*/?>|</p>#i', "\n", $text);
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace("/[ \t]+/", ' ', $text);
        $text = preg_replace("/\n{3,}/", "\n\n", $text);

        return trim($text);
    }

    /** A data URL for a stored bank image, or null when it can't be read safely. */
    private function imageData(?string $ref): ?string
    {
        $ref = trim((string) $ref);
        if ($ref === '') return null;
        if (str_starts_with($ref, 'data:')) {
            return preg_match('#^data:image/(png|jpe?g|gif|webp);base64,#i', $ref) ? $ref : null;
        }
        if (preg_match('#^https?://#i', $ref)) {
            $path = (string) parse_url($ref, PHP_URL_PATH);
            $at = strpos($path, '/storage/');
            if ($at === false) return null;
            $ref = substr($path, $at + strlen('/storage/'));
        }
        $ref = ltrim($ref, '/');
        if (str_starts_with($ref, 'storage/')) $ref = substr($ref, strlen('storage/'));
        if ($ref === '' || str_contains($ref, '..') || str_contains($ref, "\0")) return null;

        $disk = Storage::disk('public');
        try {
            if (! $disk->exists($ref) || $disk->size($ref) > StandaloneQuizContent::MAX_IMAGE_BYTES) return null;
            $bytes = $disk->get($ref);
        } catch (\Throwable) {
            return null;
        }
        $mime = $bytes ? StandaloneQuizContent::imageMime($bytes) : null;

        return $mime ? 'data:'.$mime.';base64,'.base64_encode($bytes) : null;
    }
}
