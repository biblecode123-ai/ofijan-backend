<?php

namespace App\Http\Controllers\Api\V1\Question;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Resources\QuestionResource;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\MatchingPair;
use App\Models\Milestone;
use App\Models\Question;
use App\Models\QuestionImage;
use App\Models\QuestionOption;
use App\Models\QuestionRevision;
use App\Models\Topic;
use App\Services\AIAutoFillService;
use App\Services\QuestionImprovementService;
use App\Services\Question\QuestionAuthorizationService;
use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class QuestionController extends BaseController
{
    protected $imageService;
    protected AIAutoFillService $aiAutoFillService;
    protected QuestionImprovementService $questionImprovementService;

    public function __construct(ImageService $imageService, AIAutoFillService $aiAutoFillService, QuestionImprovementService $questionImprovementService)
    {
        $this->imageService = $imageService;
        $this->aiAutoFillService = $aiAutoFillService;
        $this->questionImprovementService = $questionImprovementService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            // Honor per_page (capped, like the exams endpoint) so admin crawls
            // fetch the full corpus instead of a hardcoded 10-per-page cap.
            $perPage = min(max((int) $request->query('per_page', 10), 1), 100);

            $examListView = $request->query('view') === 'exam-list';

            // `exam` is required by the CMS departments/exams pages: questions
            // link to exams only through the exam_questions pivot (there is no
            // exam_id column), so without this eager load the pages cannot
            // attribute questions to exams/departments at all.
            $query = Question::with($examListView ? [
                'topic:id,topic_name,chapter_id',
                'subTopic:id,name,topic_id',
                'course:id,name',
                'course.departments',
                'options:id,question_id,option_text,is_correct',
            ] : [
                'topic.chapter.course',
                'subTopic.topic.chapter.course',
                'options', 'createdBy', 'instructions', 'passage.instructions',
                'group.instructions', 'exam', 'matchingPairs', 'images',
            ]);

            if ($examListView) {
                $query->select([
                    'id', 'question_text', 'question_image', 'question_type',
                    'topic_id', 'sub_topic_id', 'course_id', 'chapter_id',
                    'difficulty', 'domain', 'knowledge_domain', 'bloom_level',
                    'points', 'order_number', 'approved', 'answer', 'explanation',
                    'created_at',
                ]);
            }

            // Hierarchy filters use the canonical SubTopic -> Topic -> Chapter -> Course chain.
            // Parent-level filters intentionally include every descendant question.
            $hierarchyFilters = [
                'sub_topic_id' => ['subTopic', 'sub_topic_id'],
                'topic_id' => ['subTopic.topic', 'topic_id'],
                'chapter_id' => ['subTopic.topic.chapter', 'chapter_id'],
                'course_id' => ['subTopic.topic.chapter.course', 'course_id'],
            ];
            foreach ($hierarchyFilters as $parameter => [$relation, $column]) {
                if ($request->filled($parameter)) {
                    $id = (int) $request->input($parameter);
                    $query->where(function ($filter) use ($relation, $column, $id) {
                        // Direct classification fields cover questions created at
                        // topic/chapter/course level; the relation path also finds
                        // older records whose ancestor fields were not populated.
                        $filter->where("questions.{$column}", $id)
                            ->orWhereHas($relation, fn ($related) => $related->where('id', $id));
                    });
                }
            }

            if ($request->filled('theme_id')) {
                $themeId = (int) $request->input('theme_id');
                $query->where(function ($filter) use ($themeId) {
                    $filter->whereHas('course', function ($courseQuery) use ($themeId) {
                        $courseQuery->whereIn('courses.id', function ($mapping) use ($themeId) {
                            $mapping->select('course_id')->from('blueprint_courses')
                                ->where('blueprint_theme_id', $themeId);
                        });
                    })->orWhereHas('subTopic.topic.chapter.course', function ($courseQuery) use ($themeId) {
                        $courseQuery->whereIn('courses.id', function ($mapping) use ($themeId) {
                            $mapping->select('course_id')->from('blueprint_courses')
                                ->where('blueprint_theme_id', $themeId);
                        });
                    });
                });
            }

            if ($request->filled('blueprint_id')) {
                $blueprintId = (int) $request->input('blueprint_id');
                $courseMatchesBlueprint = function ($courseQuery) use ($blueprintId) {
                    $courseQuery->where(function ($mappingQuery) use ($blueprintId) {
                        $mappingQuery->whereIn('courses.id', function ($mapping) use ($blueprintId) {
                            $mapping->select('course_id')->from('blueprint_areas')
                                ->where('blueprint_id', $blueprintId)->whereNotNull('course_id');
                        })->orWhereIn('courses.id', function ($mapping) use ($blueprintId) {
                            // Legacy blueprint structure: Blueprint -> Theme -> BlueprintCourse -> Course.
                            $mapping->select('blueprint_courses.course_id')
                                ->from('blueprint_courses')
                                ->join('blueprint_themes', 'blueprint_themes.id', '=', 'blueprint_courses.blueprint_theme_id')
                                ->where('blueprint_themes.blueprint_id', $blueprintId);
                        });
                    });
                };
                $query->where(function ($filter) use ($courseMatchesBlueprint) {
                    $filter->whereHas('course', $courseMatchesBlueprint)
                        ->orWhereHas('subTopic.topic.chapter.course', $courseMatchesBlueprint);
                });
            }

            if ($request->filled('exam_id')) {
                $examId = (int) $request->input('exam_id');
                $query->whereHas('exams', fn ($q) => $q->where('exams.id', $examId));
            }
            if ($request->filled('question_type')) {
                $query->where('question_type', $request->input('question_type'));
            }
            if ($request->filled('difficulty')) {
                $query->where('difficulty', $request->input('difficulty'));
            }
            if ($request->filled('approved')) {
                $query->where('approved', filter_var($request->input('approved'), FILTER_VALIDATE_BOOLEAN));
            }
            $questions = $query->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage)->withQueryString();

            if ($examListView) {
                $questions->through(function (Question $question) {
                    return [
                        'id' => $question->id,
                        'question_text' => $question->question_text,
                        'question_image' => $question->question_image,
                        'question_type' => $question->question_type,
                        'topic_id' => $question->topic_id,
                        'sub_topic_id' => $question->sub_topic_id,
                        'course_id' => $question->course_id,
                        'chapter_id' => $question->chapter_id,
                        'difficulty' => $question->difficulty,
                        'domain' => $question->domain,
                        'knowledge_domain' => $question->knowledge_domain,
                        'bloom_level' => $question->bloom_level,
                        'points' => $question->points ?? 1,
                        'order_number' => $question->order_number,
                        'approved' => (bool) $question->approved,
                        'answer' => $question->answer,
                        'explanation' => $question->explanation,
                        'topic' => $question->topic ? [
                            'id' => $question->topic->id,
                            'topic_name' => $question->topic->topic_name,
                            'chapter_id' => $question->topic->chapter_id,
                        ] : null,
                        'sub_topic' => $question->subTopic ? [
                            'id' => $question->subTopic->id,
                            'name' => $question->subTopic->name,
                            'topic_id' => $question->subTopic->topic_id,
                        ] : null,
                        'course' => $question->course ? [
                            'id' => $question->course->id,
                            'name' => $question->course->name,
                            'departments' => $question->course->departments->map(fn ($department) => [
                                'id' => $department->id,
                                'name' => $department->name,
                            ])->values()->all(),
                        ] : null,
                        'options' => $question->options->map(fn ($option) => [
                            'id' => $option->id,
                            'option_text' => $option->option_text,
                            'is_correct' => (bool) $option->is_correct,
                        ])->values()->all(),
                    ];
                });
            }

            return $this->paginatedResponse($questions, 'Questions retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to load questions', $e);
        }
    }

    /** Check for duplicate questions within the destination exam's department. */
    public function checkDuplicates(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'exam_id' => 'required|integer|exists:exams,id',
            'question_text' => 'required|string',
            'exclude_question_id' => 'nullable|integer|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        try {
            $result = app(\App\Services\Question\DuplicateQuestionDetectionService::class)->check(
                (int) $request->input('exam_id'),
                (string) $request->input('question_text'),
                $request->filled('exclude_question_id') ? (int) $request->input('exclude_question_id') : null
            );

            return $this->successResponse($result, 'Duplicate check completed');
        } catch (\Throwable $e) {
            return $this->serverErrorResponse('Failed to check question duplicates', $e);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'question_text' => 'required|string',
            'question_image' => 'nullable|string|max:7000000',
            'visualization_type' => 'nullable|string|max:50',
            'visualization_data' => 'nullable|array',
            'question_type' => 'required|in:multiple_choice,true_false,matching,essay,blank',
            'topic_id' => 'nullable|exists:topics,id',
            'exam_id' => 'nullable|exists:exams,id',
            'domain' => 'nullable|in:cognitive,affective,psychomotor',
            'bloom_level' => 'nullable|in:remember,understand,apply,analyze,evaluate,create',
            'passage_id' => [
                'nullable',
                'integer',
                function ($attribute, $value, $fail) {
                    if ($value && \Illuminate\Support\Facades\Schema::hasTable('passages')) {
                        if (!\App\Models\Passage::find($value)) {
                            $fail('The selected passage does not exist.');
                        }
                    }
                },
            ],
            'topic' => 'nullable|string',
            'answer' => 'nullable|string',
            'explanation' => 'nullable|string',
            'points' => 'nullable|integer|min:1',
            'approved' => 'nullable|boolean',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|max:5120|mimes:jpg,jpeg,png,gif,webp',
            'images_data' => 'nullable|array|max:20',
            'images_data.*' => 'required|string|max:7000000',
            'images_keep' => 'nullable|array',
            'images_keep.*' => 'string|max:1024',
            'replace_images' => 'nullable|boolean',
            'matching_pairs' => 'nullable|array|max:50',
            'matching_pairs.*.left_item' => 'required_with:matching_pairs|string',
            'matching_pairs.*.right_item' => 'required_with:matching_pairs|string',
            'matching_data' => 'nullable|array',
            'matching_data.left_items' => 'required_with:matching_data|array',
            'matching_data.left_items.*.text' => 'required_with:matching_data|string',
            'matching_data.left_items.*.correct_option_id' => 'required_with:matching_data|integer',
            'matching_data.right_options' => 'required_with:matching_data|array',
            'matching_data.right_options.*.text' => 'required_with:matching_data|string',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|max:5120|mimes:jpg,jpeg,png,gif,webp',
            'options' => 'nullable|array|max:10',
            'options.*.option_text' => 'required_with:options|string',
            'options.*.is_correct' => 'required_with:options|boolean',
            'difficulty' => 'nullable|in:easy,medium,hard',
            'explanation' => 'nullable|string',
            'answer' => 'nullable|string',
            'course_id' => 'nullable|integer|exists:courses,id',
            'chapter_id' => 'nullable|integer|exists:chapters,id',
            'sub_topic_id' => 'nullable|integer|exists:sub_topics,id',
            'knowledge_domain' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $validated = $validator->validated();
        $user = $request->user();
        if (! $user) {
            return $this->unauthorizedResponse('Authentication required.');
        }
        if ($request->filled('exam_id')) {
            $destinationExam = Exam::findOrFail((int) $request->input('exam_id'));
            if (! app(QuestionAuthorizationService::class)->canAttachToExam($user, $destinationExam)) {
                return $this->errorResponse('You may only add questions to exams you own.', 403);
            }
        }
        if ($user->hasRole('teacher') && $request->boolean('approved')) {
            return $this->errorResponse('Only admins and encoders may approve questions.', 403);
        }

        // Block exact duplicates within the destination department.
        // Near matches are returned by the check endpoint as review warnings.
        try {
            if ($request->filled('exam_id')) {
                $duplicateCheck = app(\App\Services\Question\DuplicateQuestionDetectionService::class)->check(
                    (int) $request->input('exam_id'),
                    (string) $request->input('question_text')
                );
                if (! empty($duplicateCheck['exact_duplicates'])) {
                    return response()->json([
                        'success' => false,
                        'code' => 'QUESTION_DUPLICATE',
                        'message' => 'An identical question already exists in this department.',
                        'data' => $duplicateCheck,
                    ], 409);
                }
            }
        } catch (\Throwable $e) {
            return $this->serverErrorResponse('Failed to verify question uniqueness', $e);
        }

        try {
            $result = DB::transaction(function () use ($request, $validated) {
                $questionData = collect($validated)->except(['images', 'images_data', 'images_keep', 'replace_images', 'topic', 'matching_pairs', 'options', 'matching_data'])->all();
                $questionData['created_by'] = $request->user()->id;
                if ($request->user()->hasRole('teacher')) {
                    $questionData['approved'] = false;
                }
                if (array_key_exists('question_text', $questionData)) {
                    $questionData['question_text'] = $this->sanitizeRichContent($questionData['question_text']);
                }
                if (array_key_exists('explanation', $questionData)) {
                    $questionData['explanation'] = $this->sanitizeRichContent($questionData['explanation']);
                }

                // Subtopic is optional. When supplied, it is authoritative and its
                // ancestors are derived. Otherwise retain valid classification at
                // topic, chapter, or course level without inventing a General topic.
                if ($request->filled('sub_topic_id')) {
                    $subTopic = \App\Models\SubTopic::with('topic.chapter.course')->findOrFail((int) $request->input('sub_topic_id'));
                    $topic = $subTopic->topic;
                    $chapter = $topic?->chapter;
                    $course = $chapter?->course;
                    if (! $topic || ! $chapter || ! $course) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'sub_topic_id' => ['The selected subtopic must belong to a valid Topic → Chapter → Course hierarchy.'],
                        ]);
                    }
                    foreach (['topic_id' => $topic->id, 'chapter_id' => $chapter->id, 'course_id' => $course->id] as $field => $derivedId) {
                        if ($request->filled($field) && (int) $request->input($field) !== (int) $derivedId) {
                            throw \Illuminate\Validation\ValidationException::withMessages([
                                $field => ['This value does not match the selected subtopic hierarchy.'],
                            ]);
                        }
                    }
                    $questionData['sub_topic_id'] = $subTopic->id;
                    $questionData['topic_id'] = $topic->id;
                    $questionData['chapter_id'] = $chapter->id;
                    $questionData['course_id'] = $course->id;
                } elseif ($request->filled('topic_id')) {
                    $topic = \App\Models\Topic::with('chapter.course')->findOrFail((int) $request->input('topic_id'));
                    if ($request->filled('chapter_id') && (int) $request->input('chapter_id') !== (int) $topic->chapter_id) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'chapter_id' => ['Chapter does not belong to the selected topic.'],
                        ]);
                    }
                    if ($request->filled('course_id') && (int) $request->input('course_id') !== (int) $topic->chapter?->course_id) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'course_id' => ['Course does not belong to the selected topic.'],
                        ]);
                    }
                    $questionData['chapter_id'] = $topic->chapter_id;
                    $questionData['course_id'] = $topic->chapter?->course_id;
                } elseif ($request->filled('chapter_id')) {
                    $chapter = \App\Models\Chapter::with('course')->findOrFail((int) $request->input('chapter_id'));
                    if ($request->filled('course_id') && (int) $request->input('course_id') !== (int) $chapter->course_id) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'course_id' => ['Course does not belong to the selected chapter.'],
                        ]);
                    }
                    $questionData['course_id'] = $chapter->course_id;
                }

                if (isset($questionData['question_image']) && str_starts_with($questionData['question_image'], 'data:image/')) {
                    $questionData['question_image'] = $this->storeSafeInlineQuestionImage($questionData['question_image']);
                }

                if (empty($questionData['created_by']) && $request->user()) {
                    $questionData['created_by'] = $request->user()->id;
                }

                if (! isset($questionData['order_number']) && isset($questionData['exam_id'])) {
                    $questionData['order_number'] = DB::table('exam_questions')
                        ->where('exam_id', $questionData['exam_id'])
                        ->max('order_number') + 1;
                }

                // Optional subtopic classification was resolved above when supplied.
                unset($questionData['topic'], $questionData['topic_name']);



                $question = Question::create($questionData);

                try {
                    Milestone::where('encoder_id', $question->created_by)
                        ->where('target_type', 'questions')
                        ->where('status', 'active')
                        ->whereDate('period_start', '<=', now())
                        ->whereDate('period_end', '>=', now())
                        ->increment('current_count');
                } catch (\Exception $e) {
                    Log::warning('Milestone increment failed: '.$e->getMessage());
                }

                if ($request->question_type === 'matching' && $request->has('matching_pairs')) {
                    $pairsMap = [];
                    foreach ($request->matching_pairs as $pair) {
                        MatchingPair::create([
                            'question_id' => $question->id,
                            'left_item' => $pair['left_item'],
                            'right_item' => $pair['right_item'],
                        ]);
                        $pairsMap[trim($pair['left_item'])] = trim($pair['right_item']);
                    }
                    if (empty($question->answer) && !empty($pairsMap)) {
                        $question->update(['answer' => json_encode($pairsMap)]);
                    }
                }

                // Handle new matching_data format (Column A / Column B)
                if ($request->question_type === 'matching' && $request->has('matching_data')) {
                    $matchingData = $request->matching_data;
                    $question->matching_data = $matchingData;

                    // Also create legacy matching_pairs for backward compatibility
                    $pairsMap = [];
                    if (isset($matchingData['left_items']) && isset($matchingData['right_options'])) {
                        foreach ($matchingData['left_items'] as $leftItem) {
                            $rightOptionIndex = $leftItem['correct_option_id'] ?? null;
                            if ($rightOptionIndex !== null && isset($matchingData['right_options'][$rightOptionIndex])) {
                                $rightText = $matchingData['right_options'][$rightOptionIndex]['text'];
                                MatchingPair::create([
                                    'question_id' => $question->id,
                                    'left_item' => $leftItem['text'],
                                    'right_item' => $rightText,
                                ]);
                                $pairsMap[trim($leftItem['text'])] = trim($rightText);
                            }
                        }
                    }
                    if (empty($question->answer) && !empty($pairsMap)) {
                        $question->update(['answer' => json_encode($pairsMap)]);
                    }
                }

                if ($request->has('options')) {
                    foreach ($request->options as $option) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option_text' => $this->sanitizeRichContent($option['option_text'] ?? ''),
                            'is_correct' => $option['is_correct'],
                        ]);
                    }
                }

                if ($request->hasFile('images')) {
                    $images = $request->file('images');
                    foreach ($images as $index => $image) {
                        if ($image instanceof \Illuminate\Http\UploadedFile) {
                            $path = $this->imageService->uploadQuestionImage($image, $question->id);
                            QuestionImage::create([
                                'question_id' => $question->id,
                                'image_url' => $path,
                                'sort_order' => $index,
                            ]);
                        }
                    }
                }

                $this->syncQuestionImagesFromData($request, $question, false);

                $question->load(['topic', 'options', 'createdBy', 'images', 'exam', 'passage.instructions', 'group.instructions', 'instructions']);

                return new QuestionResource($question);
            });

            return $this->createdResponse($result, 'Question created successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to create question', $e);
        }
    }

    /**
     * Bulk upload images for image-based questions
     */
    public function bulkImageUpload(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'images' => 'required|array|min:1|max:50',
            'images.*' => 'required|image|max:10240|mimes:jpg,jpeg,png,webp',
            'exam_id' => 'required|integer|exists:exams,id',
            'sub_topic_id' => 'nullable|integer|exists:sub_topics,id',
            'topic_id' => 'nullable|integer|exists:topics,id',
            'chapter_id' => 'nullable|integer|exists:chapters,id',
            'course_id' => 'nullable|integer|exists:courses,id',
            'question_type' => 'required|in:multiple_choice,true_false,essay,blank',
            'question_text' => 'required|string',
            'points' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $exam = Exam::findOrFail((int) $request->input('exam_id'));
        if (! app(QuestionAuthorizationService::class)->canAttachToExam($request->user(), $exam)) {
            return $this->errorResponse('You may only add image questions to exams you own.', 403);
        }

        try {
            $result = DB::transaction(function () use ($request) {
                $examId = $request->input('exam_id');
                $questionType = $request->input('question_type', 'multiple_choice');
                $questionText = $request->input('question_text', '[Image-based question]');
                $points = $request->input('points', 1);
                $images = $request->file('images');
                $userId = $request->user()?->id;

                // Get current max order number for this exam
                $currentMaxOrder = DB::table('exam_questions')
                    ->where('exam_id', $examId)
                    ->max('order_number') ?? 0;

                // Subtopic is optional for image-based question creation.
                $classification = [
                    'sub_topic_id' => null,
                    'topic_id' => $request->input('topic_id'),
                    'chapter_id' => $request->input('chapter_id'),
                    'course_id' => $request->input('course_id'),
                ];
                if ($request->filled('sub_topic_id')) {
                    $subTopic = \App\Models\SubTopic::with('topic.chapter.course')->findOrFail((int) $request->input('sub_topic_id'));
                    $topic = $subTopic->topic;
                    $chapter = $topic?->chapter;
                    $course = $chapter?->course;
                    if (! $topic || ! $chapter || ! $course) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'sub_topic_id' => ['The selected subtopic must belong to a valid Topic → Chapter → Course hierarchy.'],
                        ]);
                    }
                    $classification = [
                        'sub_topic_id' => $subTopic->id,
                        'topic_id' => $topic->id,
                        'chapter_id' => $chapter->id,
                        'course_id' => $course->id,
                    ];
                } elseif ($request->filled('topic_id')) {
                    $topic = \App\Models\Topic::with('chapter.course')->findOrFail((int) $request->input('topic_id'));
                    if ($request->filled('chapter_id') && (int) $request->input('chapter_id') !== (int) $topic->chapter_id) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'chapter_id' => ['Chapter does not belong to the selected topic.'],
                        ]);
                    }
                    if ($request->filled('course_id') && (int) $request->input('course_id') !== (int) $topic->chapter?->course_id) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'course_id' => ['Course does not belong to the selected topic.'],
                        ]);
                    }
                    $classification['chapter_id'] = $topic->chapter_id;
                    $classification['course_id'] = $topic->chapter?->course_id;
                } elseif ($request->filled('chapter_id')) {
                    $chapter = \App\Models\Chapter::with('course')->findOrFail((int) $request->input('chapter_id'));
                    if ($request->filled('course_id') && (int) $request->input('course_id') !== (int) $chapter->course_id) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'course_id' => ['Course does not belong to the selected chapter.'],
                        ]);
                    }
                    $classification['course_id'] = $chapter->course_id;
                }

                $createdQuestions = [];
                $failedImages = [];

                foreach ($images as $index => $image) {
                    if (!($image instanceof \Illuminate\Http\UploadedFile)) {
                        $failedImages[] = [
                            'index' => $index,
                            'filename' => 'unknown',
                            'error' => 'Invalid file'
                        ];
                        continue;
                    }

                    try {
                        // Create question record
                        $question = Question::create([
                            'question_text' => $questionText,
                            'question_type' => $questionType,
                            'exam_id' => $examId,
                            'sub_topic_id' => $classification['sub_topic_id'],
                            'topic_id' => $classification['topic_id'],
                            'chapter_id' => $classification['chapter_id'],
                            'course_id' => $classification['course_id'],
                            'created_by' => $userId,
                            'points' => $points,
                            'approved' => $request->user()->hasRole('teacher') ? false : true,
                            'order_number' => $currentMaxOrder + $index + 1,
                        ]);

                        // Upload image using ImageService
                        $imagePath = $this->imageService->uploadQuestionImage($image, $question->id);

                        // Update question with image path
                        $question->update(['question_image' => $imagePath]);

                        // Attach question to exam
                        DB::table('exam_questions')->insert([
                            'exam_id' => $examId,
                            'question_id' => $question->id,
                            'order_number' => $currentMaxOrder + $index + 1,
                            'points' => $points,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        // Update milestone
                        try {
                            Milestone::where('encoder_id', $userId)
                                ->where('target_type', 'questions')
                                ->where('status', 'active')
                                ->whereDate('period_start', '<=', now())
                                ->whereDate('period_end', '>=', now())
                                ->increment('current_count');
                        } catch (\Exception $e) {
                            Log::warning('Milestone increment failed: '.$e->getMessage());
                        }

                        $createdQuestions[] = [
                            'id' => $question->id,
                            'order_number' => $currentMaxOrder + $index + 1,
                            'image_path' => $imagePath,
                        ];

                    } catch (\Exception $e) {
                        Log::error("Failed to create question for image {$index}: " . $e->getMessage());
                        $failedImages[] = [
                            'index' => $index,
                            'filename' => $image->getClientOriginalName(),
                            'error' => $e->getMessage()
                        ];
                    }
                }

                return [
                    'created_count' => count($createdQuestions),
                    'failed_count' => count($failedImages),
                    'created_questions' => $createdQuestions,
                    'failed_images' => $failedImages,
                ];
            });

            if ($result['failed_count'] > 0) {
                return $this->successResponse($result, "Created {$result['created_count']} questions, {$result['failed_count']} failed");
            }

            return $this->createdResponse($result, "Successfully created {$result['created_count']} questions");

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            Log::error('Bulk image upload failed: ' . $e->getMessage());
            return $this->serverErrorResponse('Failed to bulk upload images', $e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id): JsonResponse
    {
        try {
            $question = Question::with(['topic', 'options', 'createdBy', 'images', 'instructions', 'passage.instructions', 'group.instructions', 'matchingPairs'])->findOrFail($id);
            return $this->successResponse(new QuestionResource($question), 'Question retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Question not found');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'question_text' => 'sometimes|required|string',
            'question_image' => 'nullable|string|max:7000000',
            'visualization_type' => 'nullable|string|max:50',
            'visualization_data' => 'nullable|array',
            'question_type' => 'sometimes|required|in:multiple_choice,true_false,matching,essay,blank',
            'topic_id' => 'sometimes|nullable|exists:topics,id',
            'exam_id' => 'nullable|exists:exams,id',
            'domain' => 'nullable|in:cognitive,affective,psychomotor',
            'bloom_level' => 'nullable|in:remember,understand,apply,analyze,evaluate,create',
            'passage_id' => 'nullable|integer',
            'points' => 'nullable|integer|min:1',
            'matching_pairs' => 'nullable|array|max:50',
            'matching_pairs.*.left_item' => 'required_with:matching_pairs|string',
            'matching_pairs.*.right_item' => 'required_with:matching_pairs|string',
            'matching_data' => 'nullable|array',
            'matching_data.left_items' => 'required_with:matching_data|array',
            'matching_data.left_items.*.text' => 'required_with:matching_data|string',
            'matching_data.left_items.*.correct_option_id' => 'required_with:matching_data|integer',
            'matching_data.right_options' => 'required_with:matching_data|array',
            'matching_data.right_options.*.text' => 'required_with:matching_data|string',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|max:5120|mimes:jpg,jpeg,png,gif,webp',
            'images_data' => 'nullable|array|max:20',
            'images_data.*' => 'required|string|max:7000000',
            'images_keep' => 'nullable|array',
            'images_keep.*' => 'string|max:1024',
            'replace_images' => 'nullable|boolean',
            'revision_reason' => 'nullable|string|max:500',
            'options' => 'nullable|array|max:10',
            'options.*.option_text' => 'required_with:options|string',
            'options.*.is_correct' => 'required_with:options|boolean',
            'options.*.id' => 'nullable|integer',
            'options.*.option_label' => 'nullable|string|max:10',
            'difficulty' => 'nullable|in:easy,medium,hard',
            'explanation' => 'nullable|string',
            'answer' => 'nullable|string',
            'course_id' => 'nullable|integer|exists:courses,id',
            'chapter_id' => 'nullable|integer|exists:chapters,id',
            'sub_topic_id' => 'sometimes|nullable|integer|exists:sub_topics,id',
            'knowledge_domain' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        try {
            $question = Question::findOrFail($id);
            if ($denial = $this->authorizeQuestionManage($request, $question)) {
                return $denial;
            }
            if ($request->filled('exam_id')) {
                $destinationExam = Exam::findOrFail((int) $request->input('exam_id'));
                if (! app(QuestionAuthorizationService::class)->canAttachToExam($request->user(), $destinationExam)) {
                    return $this->errorResponse('You may only move questions into exams you own.', 403);
                }
            }
            $validated = $validator->validated();
            $duplicates = app(\App\Services\Question\DuplicateQuestionDetectionService::class);
            // Only a changed text can create a new duplicate. Re-sending the
            // current text (bulk imports always send it, also when only the
            // course or answer key changes) must not be refused because an
            // older copy of the question already exists in the department.
            $textChanged = $request->filled('question_text')
                && $duplicates->normalizeText((string) $request->input('question_text'))
                    !== $duplicates->normalizeText((string) $question->question_text);
            $movingToNewExam = $request->filled('exam_id')
                && ! $question->exams()->where('exams.id', (int) $request->input('exam_id'))->exists();
            if ($request->filled('question_text') && ($textChanged || $movingToNewExam)) {
                $destinationExamIds = $request->filled('exam_id')
                    ? [(int) $request->input('exam_id')]
                    : $question->exams()->pluck('exams.id')->map(fn ($examId) => (int) $examId)->all();

                foreach (array_unique($destinationExamIds) as $destinationExamId) {
                    $duplicateCheck = app(\App\Services\Question\DuplicateQuestionDetectionService::class)->check(
                        $destinationExamId,
                        (string) $request->input('question_text'),
                        (int) $question->id
                    );
                    if (! empty($duplicateCheck['exact_duplicates'])) {
                        return response()->json([
                            'success' => false,
                            'code' => 'QUESTION_DUPLICATE',
                            'message' => 'An identical question already exists in this department.',
                            'data' => $duplicateCheck,
                        ], 409);
                    }
                }
            }

            $result = DB::transaction(function () use ($request, $question, $validated) {
                $questionData = collect($validated)->except(['images', 'images_data', 'images_keep', 'replace_images', 'matching_pairs', 'options', 'matching_data', 'revision_reason'])->all();
                if ($request->user()->hasRole('teacher') && $question->approved) {
                    $questionData['approved'] = false;
                }
                if (array_key_exists('question_text', $questionData)) {
                    $questionData['question_text'] = $this->sanitizeRichContent($questionData['question_text']);
                }
                if (array_key_exists('explanation', $questionData)) {
                    $questionData['explanation'] = $this->sanitizeRichContent($questionData['explanation']);
                }

                if ($request->exists('sub_topic_id') && $request->filled('sub_topic_id')) {
                    $subTopic = \App\Models\SubTopic::with('topic.chapter.course')->findOrFail((int) $request->input('sub_topic_id'));
                    $topic = $subTopic->topic;
                    $chapter = $topic?->chapter;
                    $course = $chapter?->course;
                    if (! $topic || ! $chapter || ! $course) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'sub_topic_id' => ['The selected subtopic must belong to a valid Topic → Chapter → Course hierarchy.'],
                        ]);
                    }
                    foreach (['topic_id' => $topic->id, 'chapter_id' => $chapter->id, 'course_id' => $course->id] as $field => $derivedId) {
                        if ($request->filled($field) && (int) $request->input($field) !== (int) $derivedId) {
                            throw \Illuminate\Validation\ValidationException::withMessages([
                                $field => ['This value does not match the selected subtopic hierarchy.'],
                            ]);
                        }
                    }
                    $questionData['topic_id'] = $topic->id;
                    $questionData['chapter_id'] = $chapter->id;
                    $questionData['course_id'] = $course->id;
                } elseif ($request->filled('topic_id') || $request->filled('chapter_id') || $request->filled('course_id')) {
                    // Subtopic is optional; validate any supplied parent chain without forcing a subtopic.
                    if ($request->filled('topic_id')) {
                        $topic = \App\Models\Topic::with('chapter.course')->findOrFail((int) $request->input('topic_id'));
                        if ($request->filled('chapter_id') && (int) $request->input('chapter_id') !== (int) $topic->chapter_id) {
                            throw \Illuminate\Validation\ValidationException::withMessages(['chapter_id' => ['Chapter does not belong to the selected topic.']]);
                        }
                        if ($request->filled('course_id') && (int) $request->input('course_id') !== (int) $topic->chapter?->course_id) {
                            throw \Illuminate\Validation\ValidationException::withMessages(['course_id' => ['Course does not belong to the selected topic.']]);
                        }
                        $questionData['chapter_id'] = $topic->chapter_id;
                        $questionData['course_id'] = $topic->chapter?->course_id;
                    }
                    if ($request->exists('sub_topic_id') && $request->input('sub_topic_id') === null) {
                        $questionData['sub_topic_id'] = null;
                    }
                }

                // Map frontend field names to database columns
                if (isset($questionData['knowledge_domain'])) {
                    $questionData['domain'] = $questionData['knowledge_domain'];
                    unset($questionData['knowledge_domain']);
                }

                if (isset($questionData['question_image']) && str_starts_with($questionData['question_image'], 'data:image/')) {
                    $oldImage = $question->question_image;
                    $questionData['question_image'] = $this->storeSafeInlineQuestionImage($questionData['question_image']);
                    if ($oldImage && ! filter_var($oldImage, FILTER_VALIDATE_URL)) {
                        Storage::disk('public')->delete($oldImage);
                    }
                }

                // Preserve the last approved version before changing content.
                $revisionService = app(\App\Services\Question\QuestionRevisionService::class);
                if ($revisionService->available()) {
                    $revisionService->captureOriginal($question, $request->user()?->id);
                    $currentRevisionId = DB::table('questions')
                        ->where('id', $question->id)
                        ->value('current_revision_id');
                    $currentRevision = $currentRevisionId ? QuestionRevision::find($currentRevisionId) : null;
                    $beforeApprovedSnapshot = $currentRevision?->snapshot ?? $revisionService->snapshot($question);
                } else {
                    $beforeApprovedSnapshot = $revisionService->snapshot($question);
                }

                $question->update($questionData);

                $this->syncQuestionImagesFromData($request, $question, $request->boolean('replace_images'));

                if ($request->has('matching_pairs')) {
                    $question->matchingPairs()->delete();
                    $pairsMap = [];
                    foreach ($request->matching_pairs as $pair) {
                        MatchingPair::create([
                            'question_id' => $question->id,
                            'left_item' => $pair['left_item'],
                            'right_item' => $pair['right_item'],
                        ]);
                        $pairsMap[trim($pair['left_item'])] = trim($pair['right_item']);
                    }
                    if (!empty($pairsMap)) {
                        $question->update(['answer' => json_encode($pairsMap)]);
                    }
                }

                // Handle new matching_data format (Column A / Column B)
                if ($request->has('matching_data')) {
                    $matchingData = $request->matching_data;
                    $question->matching_data = $matchingData;

                    // Delete existing matching_pairs and recreate for backward compatibility
                    $question->matchingPairs()->delete();
                    $pairsMap = [];
                    if (isset($matchingData['left_items']) && isset($matchingData['right_options'])) {
                        foreach ($matchingData['left_items'] as $leftItem) {
                            $rightOptionIndex = $leftItem['correct_option_id'] ?? null;
                            if ($rightOptionIndex !== null && isset($matchingData['right_options'][$rightOptionIndex])) {
                                $rightText = $matchingData['right_options'][$rightOptionIndex]['text'];
                                MatchingPair::create([
                                    'question_id' => $question->id,
                                    'left_item' => $leftItem['text'],
                                    'right_item' => $rightText,
                                ]);
                                $pairsMap[trim($leftItem['text'])] = trim($rightText);
                            }
                        }
                    }
                    if (!empty($pairsMap)) {
                        $question->update(['answer' => json_encode($pairsMap)]);
                    }
                }

                if ($request->has('options')) {
                    $this->syncQuestionOptions($question, (array) $request->input('options', []));
                }

                // Teacher edits are proposals, not approved revisions. Admins and
                // encoders may publish a new approved revision immediately.
                if ($request->user()?->hasRole('teacher')) {
                    if ($revisionService->available()) {
                        $freshQuestion = $question->fresh();
                        $afterSnapshot = $revisionService->snapshot($freshQuestion);
                        $changedFields = \App\Services\Question\QuestionRevisionService::changedFields(
                            $beforeApprovedSnapshot,
                            $afterSnapshot
                        );
                        if ($changedFields !== []) {
                            $revisionService->createProposed(
                                $freshQuestion,
                                $afterSnapshot,
                                $changedFields,
                                'manual',
                                null,
                                (int) $request->user()->id,
                                $request->input('revision_reason') ?: 'Teacher edit requires review'
                            );
                        }
                    }
                } else {
                    $revisionService->recordApproved($question, 'manual', $request->user()?->id, $request->input('revision_reason'));
                }

                $question->load(['topic', 'options', 'createdBy', 'images', 'exam', 'matchingPairs', 'passage.instructions', 'group.instructions', 'instructions']);

                return new QuestionResource($question);
            });

            return $this->successResponse($result, 'Question updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to update question', $e);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        try {
            $question = Question::findOrFail($id);
            if ($denial = $this->authorizeQuestionManage($request, $question)) {
                return $denial;
            }
            $question->delete();
            return $this->noContentResponse('Question deleted successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Question not found');
        }
    }

    /**
     * Get questions by topic.
     */
    public function getByTopic($topicId): JsonResponse
    {
        $validator = Validator::make(['topic_id' => $topicId], [
            'topic_id' => 'nullable|exists:topics,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $questions = Question::where('topic_id', $topicId)
            ->with(['topic', 'options', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($questions, 'Questions retrieved successfully');
    }

    /**
     * Get questions by type.
     */
    public function getByType($type): JsonResponse
    {
        $validator = Validator::make(['question_type' => $type], [
            'question_type' => 'required|in:multiple_choice,true_false,matching,essay,blank',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $questions = Question::where('question_type', $type)
            ->with(['topic', 'options', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($questions, 'Questions retrieved successfully');
    }

    /**
     * Get approved questions.
     */
    public function getApproved(): JsonResponse
    {
        $questions = Question::where('approved', true)
            ->whereHas('exams')
            ->with(['topic', 'options', 'createdBy', 'exam'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($questions, 'Approved questions retrieved successfully');
    }

    /**
     * Get pending questions.
     */
    public function getPending(): JsonResponse
    {
        $questions = Question::where('approved', false)
            ->with(['topic', 'options', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($questions, 'Pending questions retrieved successfully');
    }

    /**
     * Get questions by creator.
     */
    public function getByCreator($creatorId): JsonResponse
    {
        $validator = Validator::make(['created_by' => $creatorId], [
            'created_by' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $questions = Question::where('created_by', $creatorId)
            ->with(['topic', 'options', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($questions, 'Questions retrieved successfully');
    }

    /**
     * Search questions by text.
     */
    public function search(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:2',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $questions = Question::where('question_text', 'like', '%'.$request->query.'%')
            ->with(['topic', 'options', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($questions, 'Search results retrieved successfully');
    }

    /**
     * Get questions with options.
     */
    public function getWithOptions(): JsonResponse
    {
        $questions = Question::with(['topic', 'options', 'createdBy'])
            ->whereHas('options')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($questions, 'Questions with options retrieved successfully');
    }

    /**
     * Get questions without options.
     */
    public function getWithoutOptions(): JsonResponse
    {
        $questions = Question::with(['topic', 'createdBy'])
            ->whereDoesntHave('options')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($questions, 'Questions without options retrieved successfully');
    }

    /**
     * Get question statistics.
     */
    public function getStatistics(): JsonResponse
    {
        $totalQuestions = Question::count();
        $approvedQuestions = Question::where('approved', true)->count();
        $pendingQuestions = Question::where('approved', false)->count();

        $questionsByType = Question::select('question_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('question_type')
            ->get();

        $questionsByTopic = Question::select('topic_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['topic:id,subject,topic_name'])
            ->groupBy('topic_id')
            ->get();

        $questionsByCreator = Question::select('created_by')
            ->selectRaw('COUNT(*) as count')
            ->with(['creator:id,name'])
            ->groupBy('created_by')
            ->get();

        return $this->successResponse([
            'total_questions' => $totalQuestions,
            'approved_questions' => $approvedQuestions,
            'pending_questions' => $pendingQuestions,
            'approval_rate' => $totalQuestions > 0 ? round(($approvedQuestions / $totalQuestions) * 100, 2) : 0,
            'questions_by_type' => $questionsByType,
            'questions_by_topic' => $questionsByTopic,
            'questions_by_creator' => $questionsByCreator,
        ], 'Statistics retrieved successfully');
    }

    /**
     * Approve a question.
     */
    public function approve(Request $request, $id): JsonResponse
    {
        if ($denial = $this->authorizeQuestionReview($request)) {
            return $denial;
        }
        try {
            $question = Question::findOrFail($id);
            $question->update(['approved' => true]);

            $revisionService = app(\App\Services\Question\QuestionRevisionService::class);
            if ($revisionService->available()) {
                $proposed = QuestionRevision::where('question_id', $question->id)
                    ->where('status', QuestionRevision::STATUS_PROPOSED)
                    ->orderByDesc('revision_number')
                    ->get();

                $latestProposal = $proposed->first();
                foreach ($proposed->skip(1) as $olderProposal) {
                    $revisionService->closeProposed($olderProposal, QuestionRevision::STATUS_SUPERSEDED, (int) $request->user()->id);
                }

                if ($latestProposal) {
                    $revisionService->markProposedApproved($latestProposal, $question, (int) $request->user()->id);
                } else {
                    $revisionService->recordApproved($question, 'manual', (int) $request->user()->id, 'Approved by staff');
                }
            }

            return $this->successResponse(new QuestionResource($question->fresh()), 'Question approved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Question not found');
        }
    }

    /**
     * Reject a question.
     */
    public function reject(Request $request, $id): JsonResponse
    {
        if ($denial = $this->authorizeQuestionReview($request)) {
            return $denial;
        }
        try {
            $question = Question::findOrFail($id);
            $question->update(['approved' => false]);

            $revisionService = app(\App\Services\Question\QuestionRevisionService::class);
            if ($revisionService->available()) {
                $proposed = QuestionRevision::where('question_id', $question->id)
                    ->where('status', QuestionRevision::STATUS_PROPOSED)
                    ->get();

                foreach ($proposed as $proposal) {
                    $revisionService->closeProposed($proposal, QuestionRevision::STATUS_REJECTED, (int) $request->user()->id);
                }
            }

            return $this->successResponse(new QuestionResource($question->fresh()), 'Question rejected successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Question not found');
        }
    }

    /**
     * Get random questions.
     */
    public function getRandom(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'count' => 'nullable|integer|min:1|max:50',
            'topic_id' => 'nullable|exists:topics,id',
            'question_type' => 'nullable|in:multiple_choice,true_false,matching,essay,blank',
            'approved_only' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $count = $request->get('count', 10);
        $query = Question::with(['topic', 'options', 'createdBy', 'instructions', 'passage.instructions', 'group.instructions']);

        if ($request->has('topic_id')) {
            $query->where('topic_id', $request->topic_id);
        }

        if ($request->has('question_type')) {
            $query->where('question_type', $request->question_type);
        }

        if ($request->get('approved_only', false)) {
            $query->where('approved', true);
        }

        $questions = $query->inRandomOrder()->limit($count)->get();

        return $this->successResponse(QuestionResource::collection($questions), 'Random questions retrieved successfully');
    }

    /**
     * Get questions for exam preparation.
     */
    public function getForExamPrep(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'topic_id' => 'nullable|exists:topics,id',
            'count' => 'nullable|integer|min:1|max:100',
            'difficulty' => 'nullable|in:easy,medium,hard',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $count = $request->get('count', 20);
        $query = Question::where('topic_id', $request->topic_id)
            ->where('approved', true)
            ->with(['topic', 'options', 'createdBy', 'instructions', 'passage.instructions', 'group.instructions']);

        if ($request->has('difficulty')) {
            $query->where('topic_id', $request->topic_id);
        }

        $questions = $query->inRandomOrder()->limit($count)->get();

        return $this->successResponse(QuestionResource::collection($questions), 'Exam prep questions retrieved successfully');
    }

    /**
     * Bulk approve questions.
     */
    public function bulkApprove(Request $request): JsonResponse
    {
        if ($denial = $this->authorizeQuestionReview($request)) {
            return $denial;
        }
        $validator = Validator::make($request->all(), [
            'question_ids' => 'required|array|min:1|max:500',
            'question_ids.*' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $updatedCount = Question::whereIn('id', $request->question_ids)
            ->update(['approved' => true]);

        return $this->successResponse([
            'updated_count' => $updatedCount,
        ], 'Questions approved successfully');
    }

    /**
     * Bulk reject questions.
     */
    public function bulkReject(Request $request): JsonResponse
    {
        if ($denial = $this->authorizeQuestionReview($request)) {
            return $denial;
        }
        $validator = Validator::make($request->all(), [
            'question_ids' => 'required|array|min:1|max:500',
            'question_ids.*' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $updatedCount = Question::whereIn('id', $request->question_ids)
            ->update(['approved' => false]);

        return $this->successResponse([
            'updated_count' => $updatedCount,
        ], 'Questions rejected successfully');
    }

    /**
     * Get questions grouped by topic with analytics.
     */
    public function getQuestionsByTopicAnalytics(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'limit' => 'nullable|integer|min:1|max:100',
            'include_inactive' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $limit = $request->get('limit', 5);
        $includeInactive = $request->get('include_inactive', false);

        $topicsQuery = Topic::withCount(['questions' => function ($query) use ($includeInactive) {
            if (! $includeInactive) {
                $query->where('approved', true);
            }
        }])
        ->with(['questions' => function ($query) use ($includeInactive) {
            if (! $includeInactive) {
                $query->where('approved', true);
            }
            $query->with(['options', 'createdBy'])
                  ->latest();
        }]);

        if (! $includeInactive) {
            $topicsQuery->where('is_active', true);
        }

        $topics = $topicsQuery->get()->map(function ($topic) {
            $questionCount = $topic->questions_count;
            $popularityScore = $questionCount * 10;

            $examUsageCount = Question::where('topic_id', $topic->id)
                ->whereNotNull('exam_id')
                ->distinct('exam_id')
                ->count('exam_id');

            if (is_array($topic->tags)) {
                $popularityScore += count($topic->tags) * 2;
            }
            if (is_array($topic->learning_objectives)) {
                $popularityScore += count($topic->learning_objectives) * 3;
            }

            $recentQuestions = $topic->questions->where('created_at', '>', now()->subDays(30))->count();
            $popularityScore += $recentQuestions * 15;

            return [
                'id' => $topic->id,
                'topic_name' => $topic->topic_name,
                'question_count' => $questionCount,
                'popularity_score' => $popularityScore,
                'category' => null,
                'tags' => $topic->tags,
                'learning_objectives_count' => is_array($topic->learning_objectives) ? count($topic->learning_objectives) : 0,
                'recent_activity' => $recentQuestions,
                'exam_usage_count' => $examUsageCount,
                'created_at' => $topic->created_at,
                'updated_at' => $topic->updated_at,
            ];
        });

        $sortedTopics = $topics->sortByDesc('popularity_score')->take($limit)->values();

        return $this->successResponse([
            'popular_topics' => $sortedTopics,
            'total_topics_analyzed' => $topics->count(),
            'parameters' => [
                'limit' => $limit,
                'include_inactive' => $includeInactive,
            ],
        ], 'Topic analytics retrieved successfully');
    }

    /**
     * Get questions for a specific topic.
     */
    public function getTopicQuestions($topicId, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
            'include_unapproved' => 'nullable|boolean',
            'sort_by' => 'nullable|in:created_at,updated_at,points,question_text',
            'sort_order' => 'nullable|in:asc,desc',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);
        $includeUnapproved = $request->get('include_unapproved', false);
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $topic = Topic::find($topicId);
        if (! $topic) {
            return $this->notFoundResponse('Topic not found');
        }

        $questionsQuery = $topic->questions()->with(['options', 'createdBy', 'topic', 'instructions', 'passage.instructions', 'group.instructions']);

        if (! $includeUnapproved) {
            $questionsQuery->where('approved', true);
        }

        switch ($sortBy) {
            case 'points':
                $questionsQuery->orderBy('points', $sortOrder);
                break;
            case 'question_text':
                $questionsQuery->orderBy('question_text', $sortOrder);
                break;
            case 'updated_at':
                $questionsQuery->orderBy('updated_at', $sortOrder);
                break;
            default:
                $questionsQuery->orderBy('created_at', $sortOrder);
                break;
        }

        $questions = $questionsQuery->paginate($perPage, ['*'], 'page', $page);

        return $this->successResponse([
            'topic' => [
                'id' => $topic->id,
                'topic_name' => $topic->topic_name,
                'category' => null,
                'is_active' => $topic->is_active,
                'tags' => $topic->tags,
                'learning_objectives' => $topic->learning_objectives,
            ],
            'questions' => QuestionResource::collection($questions),
            'pagination' => [
                'current_page' => $questions->currentPage(),
                'last_page' => $questions->lastPage(),
                'per_page' => $questions->perPage(),
                'total' => $questions->total(),
                'from' => $questions->firstItem(),
                'to' => $questions->lastItem(),
            ],
        ], 'Topic questions retrieved successfully');
    }

    /**
     * Get a question by ID with related questions.
     */
    public function getWithRelated($id): JsonResponse
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        try {
            $question = Question::with(['topic', 'options', 'createdBy', 'exam.category'])->findOrFail($id);

            $relatedIds = $question->related_questions ?? [];
            $relatedQuestions = [];

            if (! empty($relatedIds)) {
                $relatedQuestions = Question::whereIn('id', $relatedIds)
                    ->with(['topic', 'options'])
                    ->get();
            }

            return $this->successResponse([
                'id' => $question->id,
                'question_text' => $question->question_text,
                'instruction' => $question->instruction,
                'question_image' => $question->question_image,
                'question_type' => $question->question_type,
                'points' => $question->points,
                'topic' => $question->topic ? [
                    'id' => $question->topic->id,
                    'name' => $question->topic->topic_name,
                ] : null,
                'options' => $question->options,
                'related_questions' => $relatedQuestions,
                'created_at' => $question->created_at,
                'updated_at' => $question->updated_at,
            ], 'Question with related retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Question not found');
        }
    }

    /**
     * Store multiple questions.
     */
    public function storeMultiple(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'questions' => 'required|array|min:1|max:100',
            'questions.*.question_text' => 'required|string',
            'questions.*.instruction' => 'nullable|string',
            'questions.*.question_image' => 'nullable|string|max:7000000',
            'questions.*.question_type' => 'required|in:multiple_choice,true_false,matching,essay,blank',
            'questions.*.topic_id' => 'nullable|exists:topics,id',
            'questions.*.exam_id' => 'nullable|exists:exams,id',
            'questions.*.domain' => 'nullable|in:cognitive,affective,psychomotor',
            'questions.*.bloom_level' => 'nullable|in:remember,understand,apply,analyze,evaluate,create',
            'questions.*.passage_id' => 'nullable|integer',
            'questions.*.points' => 'nullable|integer|min:1',
            'questions.*.explanation' => 'nullable|string',
            'questions.*.approved' => 'nullable|boolean',
            'questions.*.options' => 'required|array|max:10',
            'questions.*.options.*.option_text' => 'required_with:questions.*.options|string',
            'questions.*.options.*.is_correct' => 'required_with:questions.*.options|boolean',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $user = $request->user();
        if (! $user) {
            return $this->unauthorizedResponse('Authentication required.');
        }
        $validated = $validator->validated();
        foreach ($validated['questions'] as $questionInput) {
            if (! empty($questionInput['exam_id'])) {
                $destinationExam = Exam::findOrFail((int) $questionInput['exam_id']);
                if (! app(QuestionAuthorizationService::class)->canAttachToExam($user, $destinationExam)) {
                    return $this->errorResponse('You may only add questions to exams you own.', 403);
                }
            }
            if ($user->hasRole('teacher') && ! empty($questionInput['approved'])) {
                return $this->errorResponse('Only admins and encoders may approve questions.', 403);
            }
        }

        // Check persisted and in-batch duplicates before opening the transaction.
        try {
            $duplicateService = app(\App\Services\Question\DuplicateQuestionDetectionService::class);
            $seenInBatch = [];
            foreach ($validated['questions'] as $questionInput) {
                $destinationExamId = (int) ($questionInput['exam_id'] ?? 0);
                if (! $destinationExamId) {
                    continue;
                }

                $duplicateCheck = $duplicateService->check(
                    $destinationExamId,
                    (string) $questionInput['question_text']
                );
                if (! empty($duplicateCheck['exact_duplicates'])) {
                    return response()->json([
                        'success' => false,
                        'code' => 'QUESTION_DUPLICATE',
                        'message' => 'An identical question already exists in this department.',
                        'data' => $duplicateCheck,
                    ], 409);
                }

                $departmentId = $duplicateCheck['department_id'] ?? null;
                if ($departmentId !== null) {
                    $normalized = $duplicateService->normalizeText((string) $questionInput['question_text']);
                    $batchKey = $departmentId.':'.hash('sha256', $normalized);
                    if (isset($seenInBatch[$batchKey])) {
                        return response()->json([
                            'success' => false,
                            'code' => 'QUESTION_DUPLICATE_IN_IMPORT',
                            'message' => 'The import contains the same question more than once in this department.',
                            'data' => ['first_item_index' => $seenInBatch[$batchKey]],
                        ], 409);
                    }
                    $seenInBatch[$batchKey] = count($seenInBatch);
                }
            }
        } catch (\Throwable $e) {
            return $this->serverErrorResponse('Failed to verify imported question uniqueness', $e);
        }

        try {
            $result = DB::transaction(function () use ($request, $validated) {
                $createdQuestions = [];
                foreach ($validated['questions'] as $index => $questionInput) {
                    $question = Question::create([
                        'question_text' => $questionInput['question_text'],
                        'instruction' => $questionInput['instruction'] ?? null,
                        'question_image' => isset($questionInput['question_image']) && str_starts_with($questionInput['question_image'], 'data:image/')
                            ? $this->storeSafeInlineQuestionImage($questionInput['question_image'])
                            : ($questionInput['question_image'] ?? null),
                        'question_type' => $questionInput['question_type'],
                        'topic_id' => $questionInput['topic_id'],
                        'exam_id' => $questionInput['exam_id'] ?? null,
                        'passage_id' => $questionInput['passage_id'] ?? null,
                        'points' => $questionInput['points'] ?? 1,
                        'explanation' => $questionInput['explanation'] ?? null,
                        'approved' => $request->user()->hasRole('teacher') ? false : ($questionInput['approved'] ?? false),
                        'order_number' => ! empty($questionInput['exam_id']) ? $index + 1 : 0,
                        'created_by' => $request->user()->id,
                    ]);

                    if ($question->created_by) {
                        Milestone::where('encoder_id', $question->created_by)
                            ->where('target_type', 'questions')
                            ->where('status', 'active')
                            ->whereDate('period_start', '<=', now())
                            ->whereDate('period_end', '>=', now())
                            ->increment('current_count');
                    }

                    if (isset($questionInput['options']) && is_array($questionInput['options'])) {
                        foreach ($questionInput['options'] as $option) {
                            QuestionOption::create([
                                'question_id' => $question->id,
                                'option_text' => $this->sanitizeRichContent($option['option_text'] ?? ''),
                                'is_correct' => $option['is_correct'],
                            ]);
                        }
                    }

                    $createdQuestions[] = $question->load(['topic', 'options', 'createdBy']);
                }

                return [
                    'questions' => $createdQuestions,
                    'total_created' => count($createdQuestions),
                ];
            });

            return $this->createdResponse($result, 'Questions created successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to create questions', $e);
        }
    }

    /**
     * Submit an answer for a question.
     */
    public function submitAnswer(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'selectedAnswer' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        try {
            $question = Question::with('options')->findOrFail($id);
            $selectedAnswer = $request->selectedAnswer;
            // C-2 (security audit): this practice endpoint reveals the correct
            // answer and explanation. Deny it while the student has an active
            // test/real-exam attempt on any exam containing this question, so
            // it cannot be used as a live answer-key lookup mid-exam.
            //
            // Game Mode and Quiz attempts are covered too: the gaming player
            // used to read the key here for every question and then submit
            // a perfect sheet (Quiz XP farming). Their verdicts now come from
            // POST /student/exams/attempts/{id}/check-answer instead.
            $hasActiveSecureAttempt = ExamAttempt::query()
                ->where('user_id', $request->user()->id)
                ->where(function ($q) {
                    $q->whereIn('mode', ['test', 'real_exam', 'real_state'])
                        ->orWhere(function ($g) {
                            $g->where(function ($m) {
                                $m->where('mode', 'gaming')->orWhere('source', 'quiz');
                            })->where(function ($e) {
                                $e->whereNull('expires_at')->orWhere('expires_at', '>', now());
                            });
                        });
                })
                ->whereIn('status', ['started', 'in_progress'])
                ->where(function ($q) {
                    $q->whereNull('end_time')->orWhere('end_time', '>', now());
                })
                ->whereHas('exam.questions', function ($q) use ($id) {
                    $q->where('questions.id', $id);
                })
                ->exists();

            if ($hasActiveSecureAttempt) {
                Log::warning('Practice answer-key request blocked during active exam attempt', [
                    'user_id' => $request->user()->id,
                    'question_id' => (int) $id,
                ]);

                return $this->errorResponse(
                    'Answer keys are locked while you have an active exam attempt. Submit your exam first.',
                    403
                );
            }


            $result = $this->aiAutoFillService->getOrGenerateExplanation($question, $selectedAnswer);

            return $this->successResponse($result, 'Answer submitted successfully');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse(
                'Answer keys are locked while you have an active exam attempt. Submit your exam first.',
                403
            );
        } catch (\Exception $e) {
            Log::error('QuestionController::submitAnswer error: ' . $e->getMessage());

            return $this->successResponse([
                'questionId' => (int) $id,
                'correctAnswer' => null,
                'explanation' => 'Explanation is currently unavailable. Please try again later.',
                'source' => 'error',
            ], 'Answer submitted with error');
        }
    }

    /**
     * Improve a question using AI.
     */
    public function improve(Request $request, $id): JsonResponse
    {
        try {
            $result = $this->questionImprovementService
                ->setUserContext($request->user()?->id)
                ->improveQuestion((int) $id);

            if (!$result['success']) {
                return $this->errorResponse($result['message'] ?? 'Failed to improve question', 422);
            }

            return $this->successResponse($result, 'Question improved successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to improve question.', $e);
        }
    }

    /**
     * Updates a question's options in place.
     *
     * Options sent with an id that belongs to this question keep that id (and
     * its label), so students' saved answers that point at the option stay
     * linked. Options without a matching id are created, and stored options
     * that are not in the list are removed.
     */
    private function storeSafeInlineQuestionImage(string $dataUrl): string
    {
        if (! preg_match('/^data:image\/(png|jpe?g|gif|webp);base64,([A-Za-z0-9+\/=\s]+)$/i', $dataUrl, $matches)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'question_image' => ['Only PNG, JPG, GIF and WebP image data is accepted. SVG and executable formats are not allowed.'],
            ]);
        }

        $bytes = base64_decode(preg_replace('/\s+/', '', $matches[2]), true);
        if ($bytes === false || strlen($bytes) > 5 * 1024 * 1024) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'question_image' => ['The image data is invalid or exceeds 5 MB.'],
            ]);
        }

        $info = @getimagesizefromstring($bytes);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
        ];
        $mime = is_array($info) ? ($info['mime'] ?? '') : '';
        if (! isset($extensions[$mime])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'question_image' => ['The uploaded content is not a supported raster image.'],
            ]);
        }

        $path = 'questions/' . bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
        Storage::disk('public')->put($path, $bytes);

        return $path;
    }

    private function authorizeQuestionManage(Request $request, Question $question): ?JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return $this->unauthorizedResponse('Authentication required.');
        }
        if (! app(QuestionAuthorizationService::class)->canManage($user, $question)) {
            return $this->errorResponse('You are not allowed to manage this question.', 403);
        }
        return null;
    }

    private function authorizeQuestionReview(Request $request): ?JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return $this->unauthorizedResponse('Authentication required.');
        }
        if (! app(QuestionAuthorizationService::class)->canReview($user)) {
            return $this->errorResponse('Only admins and encoders may approve or reject questions.', 403);
        }
        return null;
    }

    /**
     * Sanitize only authored HTML fragments. Plain text (including comparison
     * operators and LaTeX) is preserved byte-for-byte.
     */
    private function sanitizeRichContent(?string $content): ?string
    {
        if ($content === null) {
            return null;
        }

        if (! preg_match('/<\/?(?:p|div|span|strong|b|em|i|u|s|sub|sup|ul|ol|li|h[1-6]|blockquote|code|pre|mark|hr|table|thead|tbody|tfoot|tr|th|td|a|img|figure|figcaption|br)\b/i', $content)) {
            return $content;
        }

        return \App\Services\Exam\ExamContentSanitizer::clean($content);
    }

    private function syncQuestionOptions(Question $question, array $options): void
    {
        $existing = $question->options()->get()->keyBy('id');
        $keptIds = [];

        foreach (array_values($options) as $index => $option) {
            $attributes = [
                'option_text' => $option['option_text'],
                'is_correct' => (bool) $option['is_correct'],
            ];
            $label = $option['option_label'] ?? null;
            if (is_string($label) && trim($label) !== '') {
                $attributes['option_label'] = trim($label);
            }

            $id = isset($option['id']) ? (int) $option['id'] : null;
            $model = ($id && ! in_array($id, $keptIds, true)) ? $existing->get($id) : null;

            if ($model) {
                $model->update($attributes);
            } else {
                $attributes['question_id'] = $question->id;
                if (! isset($attributes['option_label']) && $index < 26) {
                    $attributes['option_label'] = chr(65 + $index);
                }
                $model = QuestionOption::create($attributes);
            }

            $keptIds[] = (int) $model->id;
        }

        $question->options()->whereNotIn('id', $keptIds)->delete();
    }
    /**
     * Sync multiple teacher-authored images supplied as safe base64 data URLs.
     * Existing storage paths are kept explicitly; new images are MIME-checked
     * from their bytes instead of trusting the file extension in the data URL.
     */
    private function syncQuestionImagesFromData(Request $request, Question $question, bool $replace = false): void
    {
        $keep = collect($request->input('images_keep', []))
            ->filter(fn ($path) => is_string($path) && $path !== '')
            ->values();

        if ($replace) {
            $question->images()->get()->each(function ($image) use ($keep) {
                if ($keep->contains($image->image_url)) {
                    return;
                }
                if (! preg_match('/^https?:\\/\\//i', (string) $image->image_url)) {
                    Storage::disk('public')->delete($image->image_url);
                }
                $image->delete();
            });
        }

        $sortOrder = ((int) $question->images()->max('sort_order')) + 1;
        foreach ((array) $request->input('images_data', []) as $dataUrl) {
            if (! is_string($dataUrl) || ! preg_match('/^data:image\\/(png|jpe?g|gif|webp);base64,([A-Za-z0-9+\\/=\\s]+)$/i', $dataUrl, $matches)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'images_data' => ['Each image must be a PNG, JPG, GIF or WebP data URL.'],
                ]);
            }

            $bytes = base64_decode(preg_replace('/\\s+/', '', $matches[2]), true);
            if ($bytes === false || strlen($bytes) > 5 * 1024 * 1024) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'images_data' => ['Each image must be valid and no larger than 5 MB.'],
                ]);
            }

            $info = @getimagesizefromstring($bytes);
            $mime = $info['mime'] ?? '';
            $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
            if (! isset($extensions[$mime])) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'images_data' => ['The uploaded image content is not a supported image type.'],
                ]);
            }

            $path = 'questions/'.$question->id.'/'.bin2hex(random_bytes(12)).'.'.$extensions[$mime];
            Storage::disk('public')->put($path, $bytes);
            QuestionImage::create([
                'question_id' => $question->id,
                'image_url' => $path,
                'sort_order' => $sortOrder++,
            ]);
        }
    }

}
