<?php

namespace App\Http\Controllers\Api\V1\Media;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\StudyMaterial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class StudyMaterialController extends BaseController
{
    private const MATERIAL_TYPES = ['pdf', 'doc', 'docx', 'txt', 'image', 'video', 'youtube_link', 'other'];

    public function index(Request $request): JsonResponse
    {
        $query = StudyMaterial::with(['department', 'course', 'chapter', 'topic', 'subTopic', 'creator'])
            ->where('is_active', true);

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
            if ($request->input('type') === 'short_note') {
                $query->whereNull('parent_material_id');
            }
        }
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->input('department_id'));
        }
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->input('course_id'));
        }
        if ($request->boolean('without_course')) {
            $query->whereNull('course_id');
        }
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $perPage = min(max((int) $request->input('per_page', 15), 1), 100);
        return $this->paginatedResponse($query->latest()->paginate($perPage));
    }

    /**
     * Short Note collection endpoint.
     * Without parent_material_id it returns top-level notes only.
     * With parent_material_id it returns only that note's attached resources.
     */
    public function shortNotes(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'department_id' => 'nullable|integer|exists:departments,id',
            'course_id' => 'nullable|integer|exists:courses,id',
            'parent_material_id' => 'nullable|integer|exists:study_materials,id',
            'search' => 'nullable|string|max:255',
            'per_page' => 'nullable|integer|min:1|max:100',
            'without_course' => 'nullable|boolean',
            'include_inactive' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $canViewInactive = $request->boolean('include_inactive') && $this->canManageStudyMaterials();
        $query = StudyMaterial::with(['department', 'course', 'chapter', 'topic', 'subTopic', 'creator'])
            ->where('type', 'short_note');
        if (!$canViewInactive) {
            $query->where('is_active', true);
        }

        if ($request->filled('parent_material_id')) {
            $parentQuery = StudyMaterial::query()->where('type', 'short_note')->whereNull('parent_material_id');
            if (!$canViewInactive) {
                $parentQuery->where('is_active', true);
            }
            $parent = $parentQuery->find((int) $request->input('parent_material_id'));
            if (!$parent) {
                return $this->notFoundResponse('Parent Short Note not found or inactive');
            }
            $query->where('parent_material_id', $parent->id);
        } else {
            $query->whereNull('parent_material_id');
        }

        if ($request->boolean('without_course')) {
            $query->whereNull('course_id');
        }

        foreach (['department_id', 'course_id'] as $field) {
            if ($request->filled($field)) {
                $query->where($field, (int) $request->input($field));
            }
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $perPage = min(max((int) $request->input('per_page', 15), 1), 100);
        return $this->paginatedResponse($query->latest()->paginate($perPage));
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'lesson_blocks' => 'nullable',
            'type' => ['required', Rule::in(['blueprint', 'short_note', 'book', 'other'])],
            'material_type' => ['nullable', Rule::in(self::MATERIAL_TYPES)],
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,txt,zip,jpg,jpeg,png,gif,webp,mp4,webm,avi|max:102400',
            'material_url' => 'nullable|url|max:2048',
            'youtube_id' => 'nullable|string|max:50',
            'video_duration' => 'nullable|integer|min:0',
            'department_id' => 'nullable|integer|exists:departments,id',
            'course_id' => 'nullable|integer|exists:courses,id',
            'chapter_id' => 'nullable|integer|exists:chapters,id',
            'topic_id' => 'nullable|integer|exists:topics,id',
            'sub_topic_id' => 'nullable|integer|exists:sub_topics,id',
            'parent_material_id' => 'nullable|integer|exists:study_materials,id',
            'is_active' => 'sometimes|boolean',
            'is_recommended' => 'sometimes|boolean',
        ]);

        $validator->after(function ($validator) use ($request) {
            $type = $request->input('type');
            $materialType = $request->input('material_type');

            if ($materialType === 'youtube_link') {
                if (!$request->filled('material_url')) {
                    $validator->errors()->add('material_url', 'A YouTube URL is required for YouTube resources.');
                }
            } elseif ($type === 'short_note') {
                // Short notes are complete educational lessons first.
                // Media/files are optional enhancements and never mandatory.
            } elseif (!$request->hasFile('file') && !$request->filled('material_url')) {
                $validator->errors()->add('file', 'Upload a file or provide a resource URL.');
            }

            if ($request->filled('parent_material_id')) {
                $parent = StudyMaterial::find((int) $request->input('parent_material_id'));
                if (!$parent
                    || (!$parent->is_active && !$this->canManageStudyMaterials())
                    || $parent->type !== 'short_note'
                    || $parent->parent_material_id !== null
                    || $request->input('type') !== 'short_note') {
                    $validator->errors()->add('parent_material_id', 'Choose a top-level Short Note as the resource parent.');
                } elseif ($parent->department_id != $request->input('department_id')
                    || $parent->course_id != $request->input('course_id')
                    || $parent->chapter_id != $request->input('chapter_id')
                    || $parent->topic_id != $request->input('topic_id')
                    || $parent->sub_topic_id != $request->input('sub_topic_id')) {
                    $validator->errors()->add('parent_material_id', 'Attached resources must use the same curriculum location as their parent note.');
                }
            }
        });

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $data = $validator->validated();
        $file = $request->file('file');
        $materialType = $data['material_type'] ?? ($file ? $this->inferMaterialType($file) : 'other');
        $filePath = $file ? $file->store('study_materials', 'public') : null;
        $youtubeId = $data['youtube_id'] ?? $this->extractYouTubeId($data['material_url'] ?? null);

        // Handle structured lesson blocks
        $lessonBlocks = null;
        if ($request->has('lesson_blocks')) {
            $rawBlocks = $request->input('lesson_blocks');
            if (is_string($rawBlocks)) {
                $decoded = json_decode($rawBlocks, true);
                if (is_array($decoded)) {
                    $lessonBlocks = $this->sanitizeLessonBlocks($decoded);
                }
            } elseif (is_array($rawBlocks)) {
                $lessonBlocks = $this->sanitizeLessonBlocks($rawBlocks);
            }
        }

        $contentHtml = $data['content'] ?? null;
        if ($lessonBlocks && empty($contentHtml)) {
            $contentHtml = $this->compileBlocksToHtml($lessonBlocks);
        }

        $sanitizedContent = $this->sanitizeLessonHtml($contentHtml);

        try {
            $material = DB::transaction(function () use ($data, $file, $filePath, $youtubeId, $materialType, $sanitizedContent, $lessonBlocks) {
                return StudyMaterial::create([
                    'parent_material_id' => $data['parent_material_id'] ?? null,
                    'title' => $data['title'],
                    'description' => $data['description'] ?? null,
                    'content' => $sanitizedContent,
                    'lesson_blocks' => $lessonBlocks,
                    'type' => $data['type'],
                    'material_type' => $materialType,
                    'youtube_id' => $youtubeId,
                    'file_path' => $filePath,
                    'material_url' => $data['material_url'] ?? null,
                    'original_filename' => $file?->getClientOriginalName(),
                    'file_extension' => $file?->getClientOriginalExtension(),
                    'file_size' => $file?->getSize(),
                    'video_duration' => $data['video_duration'] ?? null,
                    'department_id' => $data['department_id'] ?? null,
                    'course_id' => $data['course_id'] ?? null,
                    'chapter_id' => $data['chapter_id'] ?? null,
                    'topic_id' => $data['topic_id'] ?? null,
                    'sub_topic_id' => $data['sub_topic_id'] ?? null,
                    'created_by' => auth()->id(),
                    'is_active' => $data['is_active'] ?? true,
                    'is_recommended' => $data['is_recommended'] ?? false,
                ]);
            });
        } catch (\Throwable $e) {
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }
            throw $e;
        }

        return $this->createdResponse($material->load(['department', 'course', 'chapter', 'topic', 'subTopic', 'creator']), 'Study material uploaded successfully');
    }

    /**
     * Upload an inline media asset (diagram, figure, image) for a short note lesson.
     */
    public function uploadLessonMedia(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,webp,svg|max:20480',
            'caption' => 'nullable|string|max:255',
            'alt' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $file = $request->file('file');
        $storedPath = $file->store('study_materials/media', 'public');
        $url = Storage::disk('public')->url($storedPath);

        return $this->createdResponse([
            'url' => $url,
            'path' => $storedPath,
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'caption' => $request->input('caption'),
            'alt' => $request->input('alt') ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
        ], 'Media uploaded successfully');
    }

    public function show(StudyMaterial $studyMaterial): JsonResponse
    {
        if (!$studyMaterial->is_active && !$this->canManageStudyMaterials()) {
            return $this->notFoundResponse('Material not found or inactive');
        }

        $relations = ['department', 'course', 'chapter', 'topic', 'subTopic', 'creator'];
        if ($this->canManageStudyMaterials()) {
            $relations[] = 'childMaterials';
        } else {
            $relations['childMaterials'] = fn ($query) => $query->where('is_active', true);
        }
        $studyMaterial->load($relations);

        return $this->resourceResponse($studyMaterial);
    }

    public function download(StudyMaterial $studyMaterial)
    {
        if (!$studyMaterial->is_active) {
            return $this->notFoundResponse('Material not found or inactive');
        }
        if (!$studyMaterial->file_path || !Storage::disk('public')->exists($studyMaterial->file_path)) {
            return $this->notFoundResponse('File not found on server');
        }

        $studyMaterial->increment('download_count');
        return Storage::disk('public')->download(
            $studyMaterial->file_path,
            $studyMaterial->original_filename ?? 'download.' . $studyMaterial->file_extension
        );
    }

    public function update(Request $request, StudyMaterial $studyMaterial): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'content' => 'sometimes|nullable|string',
            'lesson_blocks' => 'sometimes|nullable',
            'type' => ['sometimes', 'required', Rule::in(['blueprint', 'short_note', 'book', 'other'])],
            'material_type' => ['sometimes', 'required', Rule::in(self::MATERIAL_TYPES)],
            'material_url' => 'sometimes|nullable|url|max:2048',
            'youtube_id' => 'sometimes|nullable|string|max:50',
            'video_duration' => 'sometimes|nullable|integer|min:0',
            'file' => 'sometimes|file|mimes:pdf,doc,docx,ppt,pptx,txt,zip,jpg,jpeg,png,gif,webp,mp4,webm,avi|max:102400',
            'department_id' => 'sometimes|nullable|integer|exists:departments,id',
            'course_id' => 'sometimes|nullable|integer|exists:courses,id',
            'chapter_id' => 'sometimes|nullable|integer|exists:chapters,id',
            'topic_id' => 'sometimes|nullable|integer|exists:topics,id',
            'sub_topic_id' => 'sometimes|nullable|integer|exists:sub_topics,id',
            'is_active' => 'sometimes|boolean',
            'is_recommended' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $data = $validator->validated();

        // Handle lesson_blocks
        if ($request->has('lesson_blocks')) {
            $rawBlocks = $request->input('lesson_blocks');
            if (is_string($rawBlocks)) {
                $decoded = json_decode($rawBlocks, true);
                $data['lesson_blocks'] = is_array($decoded) ? $this->sanitizeLessonBlocks($decoded) : null;
            } elseif (is_array($rawBlocks)) {
                $data['lesson_blocks'] = $this->sanitizeLessonBlocks($rawBlocks);
            } else {
                $data['lesson_blocks'] = null;
            }

            if (!empty($data['lesson_blocks']) && empty($data['content'])) {
                $data['content'] = $this->compileBlocksToHtml($data['lesson_blocks']);
            }
        }

        if (array_key_exists('content', $data)) {
            $data['content'] = $this->sanitizeLessonHtml($data['content']);
        }

        if ($studyMaterial->parent_material_id) {
            $parent = $studyMaterial->parentMaterial;
            foreach (['department_id', 'course_id', 'chapter_id', 'topic_id', 'sub_topic_id'] as $field) {
                if (array_key_exists($field, $data) && $data[$field] != $parent->{$field}) {
                    return $this->validationErrorResponse([
                        $field => ['An attached resource must use its parent Short Note curriculum location.'],
                    ]);
                }
            }
        }

        if ($studyMaterial->childMaterials()->exists()
            && ($data['type'] ?? $studyMaterial->type) !== 'short_note') {
            return $this->validationErrorResponse([
                'type' => ['A Short Note with attached resources must remain a Short Note.'],
            ]);
        }

        $nextMaterialType = $data['material_type'] ?? $studyMaterial->material_type;
        $hasNewFile = $request->hasFile('file');
        $hasUrl = array_key_exists('material_url', $data) ? !empty($data['material_url']) : !empty($studyMaterial->material_url);

        // Only enforce file/url requirements for non-short-note materials
        $effectiveType = $data['type'] ?? $studyMaterial->type;
        if ($effectiveType !== 'short_note') {
            if ($nextMaterialType === 'youtube_link' && !$hasUrl) {
                return $this->validationErrorResponse(['material_url' => ['A YouTube URL is required for YouTube resources.']]);
            }
            if ($nextMaterialType !== 'youtube_link' && !$hasNewFile && !$studyMaterial->file_path && !$hasUrl) {
                return $this->validationErrorResponse(['file' => ['Upload a file or provide a resource URL.']]);
            }
        }

        $oldFilePath = $studyMaterial->file_path;
        if ($hasNewFile) {
            $newFilePath = $request->file('file')->store('study_materials', 'public');
            $data['file_path'] = $newFilePath;
            $data['original_filename'] = $request->file('file')->getClientOriginalName();
            $data['file_extension'] = $request->file('file')->getClientOriginalExtension();
            $data['file_size'] = $request->file('file')->getSize();
        } elseif ($nextMaterialType === 'youtube_link') {
            $data['file_path'] = null;
            $data['original_filename'] = null;
            $data['file_extension'] = null;
            $data['file_size'] = null;
        }

        if (array_key_exists('material_url', $data) || $nextMaterialType === 'youtube_link') {
            $effectiveUrl = $data['material_url'] ?? $studyMaterial->material_url;
            $data['youtube_id'] = $data['youtube_id'] ?? $this->extractYouTubeId($effectiveUrl);
        }
        unset($data['file']);

        try {
            DB::transaction(function () use ($studyMaterial, $data) {
                $studyMaterial->update($data);

                // Keep every attached resource at the same curriculum location as its parent note.
                $curriculum = [];
                foreach (['department_id', 'course_id', 'chapter_id', 'topic_id', 'sub_topic_id'] as $field) {
                    if (array_key_exists($field, $data)) {
                        $curriculum[$field] = $data[$field];
                    }
                }
                if (!empty($curriculum) && $studyMaterial->childMaterials()->exists()) {
                    $studyMaterial->childMaterials()->update($curriculum);
                }
            });
        } catch (\Throwable $e) {
            if ($hasNewFile && !empty($data['file_path'])) {
                Storage::disk('public')->delete($data['file_path']);
            }
            throw $e;
        }

        if ($oldFilePath && $oldFilePath !== $studyMaterial->file_path) {
            Storage::disk('public')->delete($oldFilePath);
        }

        return $this->successResponse($studyMaterial->fresh()->load(['department', 'course', 'chapter', 'topic', 'subTopic', 'creator', 'childMaterials']), 'Study material updated successfully');
    }

    public function destroy(StudyMaterial $studyMaterial): JsonResponse
    {
        $filePaths = $studyMaterial->childMaterials()
            ->whereNotNull('file_path')
            ->pluck('file_path')
            ->all();
        if ($studyMaterial->file_path) {
            $filePaths[] = $studyMaterial->file_path;
        }

        DB::transaction(function () use ($studyMaterial) {
            $studyMaterial->childMaterials()->delete();
            $studyMaterial->delete();
        });

        foreach (array_unique($filePaths) as $filePath) {
            Storage::disk('public')->delete($filePath);
        }

        return $this->noContentResponse('Study material and attached resources deleted successfully');
    }

    /**
     * Sanitize lesson HTML, allowing educational tags (headings, tables, callouts, diagrams, images, code).
     */
    public function sanitizeLessonHtml(?string $html): ?string
    {
        if ($html === null || $html === '') {
            return $html;
        }

        // If content is a JSON block structure passed as a string, sanitize each block.
        if (str_starts_with(trim($html), '{') && str_ends_with(trim($html), '}')) {
            $decoded = json_decode($html, true);
            if (is_array($decoded) && isset($decoded['blocks'])) {
                $sanitized = $this->sanitizeLessonBlocks($decoded);
                return json_encode($sanitized, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }
        }

        $allowedTags = [
            'p', 'br', 'strong', 'em', 'u', 'i', 'b', 's', 'del', 'mark', 'sub', 'sup',
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'hr',
            'ul', 'ol', 'li', 'a', 'span', 'div',
            'blockquote', 'code', 'pre', 'kbd',
            'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
            'img', 'figure', 'figcaption',
        ];
        $forbiddenTags = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button'];

        $previousErrors = libxml_use_internal_errors(true);
        try {
            $document = new \DOMDocument('1.0', 'UTF-8');
            $document->loadHTML(
                '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="short-note-root">' . $html . '</div></body></html>',
                LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
            );
            $root = (new \DOMXPath($document))->query('//*[@id="short-note-root"]')->item(0);
            if (!$root) {
                return strip_tags($html);
            }

            $sanitizeChildren = function ($parent) use (&$sanitizeChildren, $allowedTags, $forbiddenTags): void {
                $children = [];
                foreach ($parent->childNodes as $child) {
                    $children[] = $child;
                }

                foreach ($children as $child) {
                    if ($child->nodeType !== XML_ELEMENT_NODE) {
                        continue;
                    }

                    $tag = strtolower($child->nodeName);
                    $sanitizeChildren($child);

                    if (!in_array($tag, $allowedTags, true)) {
                        if (in_array($tag, $forbiddenTags, true)) {
                            $parent->removeChild($child);
                            continue;
                        }

                        while ($child->firstChild) {
                            $parent->insertBefore($child->firstChild, $child);
                        }
                        $parent->removeChild($child);
                        continue;
                    }

                    $attributes = [];
                    foreach ($child->attributes as $attribute) {
                        $attributes[] = $attribute->name;
                    }
                    $allowedAttributes = [
                        'href', 'title', 'alt', 'class', 'id', 'src', 'width', 'height',
                        'loading', 'data-chart', 'data-type', 'data-language', 'data-block-id',
                        'target', 'rel', 'style',
                    ];
                    foreach ($attributes as $attributeName) {
                        if (!in_array(strtolower($attributeName), $allowedAttributes, true)) {
                            $child->removeAttribute($attributeName);
                        }
                    }

                    // Strict protocol verification for links
                    if ($tag === 'a' && $child->hasAttribute('href')) {
                        $href = trim($child->getAttribute('href'));
                        $scheme = strtolower((string) parse_url($href, PHP_URL_SCHEME));
                        if ($scheme !== '' && !in_array($scheme, ['http', 'https', 'mailto', 'tel'], true)) {
                            $child->removeAttribute('href');
                        }
                    }

                    // Strict protocol verification for images
                    if ($tag === 'img' && $child->hasAttribute('src')) {
                        $src = trim($child->getAttribute('src'));
                        $scheme = strtolower((string) parse_url($src, PHP_URL_SCHEME));
                        $isRelative = str_starts_with($src, '/') || str_starts_with($src, './') || str_starts_with($src, 'data:image/');
                        if (!$isRelative && !in_array($scheme, ['http', 'https'], true)) {
                            $child->removeAttribute('src');
                        }
                    }
                }
            };

            $sanitizeChildren($root);

            $clean = '';
            foreach ($root->childNodes as $child) {
                $clean .= $document->saveHTML($child);
            }

            return $clean;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrors);
        }
    }

    /**
     * Sanitize structured lesson blocks.
     */
    public function sanitizeLessonBlocks(array $payload): array
    {
        $schemaVersion = $payload['schema_version'] ?? '1.0';
        $rawBlocks = $payload['blocks'] ?? ($payload[0] ?? null ? $payload : []);
        $cleanBlocks = [];

        foreach ($rawBlocks as $block) {
            if (!is_array($block) || empty($block['type'])) {
                continue;
            }

            $type = (string) $block['type'];
            $id = $block['id'] ?? uniqid('b_');
            $clean = ['id' => $id, 'type' => $type];

            switch ($type) {
                case 'heading':
                    $clean['level'] = min(max((int) ($block['level'] ?? 2), 1), 6);
                    $clean['content'] = strip_tags((string) ($block['content'] ?? ''));
                    break;

                case 'paragraph':
                    $clean['content'] = $this->sanitizeLessonHtml((string) ($block['content'] ?? ''));
                    break;

                case 'callout':
                    $allowedVariants = [
                        'definition', 'example', 'important', 'note', 'warning',
                        'tip', 'summary', 'key_point', 'learning_objective', 'steps'
                    ];
                    $clean['variant'] = in_array($block['variant'] ?? '', $allowedVariants, true) ? $block['variant'] : 'note';
                    $clean['title'] = strip_tags((string) ($block['title'] ?? ucfirst($clean['variant'])));
                    $clean['content'] = $this->sanitizeLessonHtml((string) ($block['content'] ?? ''));
                    break;

                case 'learning_objectives':
                    $clean['title'] = strip_tags((string) ($block['title'] ?? 'Learning Objectives'));
                    $items = [];
                    foreach ((array) ($block['items'] ?? []) as $item) {
                        $trimmed = trim(strip_tags((string) $item));
                        if ($trimmed !== '') {
                            $items[] = $trimmed;
                        }
                    }
                    $clean['items'] = $items;
                    break;

                case 'image':
                    $url = trim((string) ($block['url'] ?? ''));
                    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
                    $isRelative = str_starts_with($url, '/') || str_starts_with($url, 'data:image/');
                    $clean['url'] = ($isRelative || in_array($scheme, ['http', 'https'], true)) ? $url : '';
                    $clean['alt'] = strip_tags((string) ($block['alt'] ?? ''));
                    $clean['caption'] = strip_tags((string) ($block['caption'] ?? ''));
                    $clean['alignment'] = in_array($block['alignment'] ?? '', ['left', 'center', 'right', 'full'], true) ? $block['alignment'] : 'center';
                    $clean['width'] = in_array($block['width'] ?? '', ['25', '50', '75', '100'], true) ? $block['width'] : '100';
                    $clean['media_id'] = !empty($block['media_id']) ? (int) $block['media_id'] : null;
                    break;

                case 'table':
                    $clean['headers'] = array_map(fn ($h) => strip_tags((string) $h), (array) ($block['headers'] ?? []));
                    $rows = [];
                    foreach ((array) ($block['rows'] ?? []) as $row) {
                        if (is_array($row)) {
                            $rows[] = array_map(fn ($cell) => strip_tags((string) $cell), $row);
                        }
                    }
                    $clean['rows'] = $rows;
                    $clean['caption'] = strip_tags((string) ($block['caption'] ?? ''));
                    break;

                case 'code':
                    $allowedLangs = ['sql', 'python', 'java', 'javascript', 'typescript', 'php', 'c', 'cpp', 'html', 'css', 'bash', 'json', 'yaml'];
                    $lang = strtolower(trim((string) ($block['language'] ?? 'plaintext')));
                    $clean['language'] = in_array($lang, $allowedLangs, true) ? $lang : 'plaintext';
                    $clean['code'] = (string) ($block['code'] ?? '');
                    $clean['caption'] = strip_tags((string) ($block['caption'] ?? ''));
                    break;

                case 'chart':
                    $allowedChartTypes = ['bar', 'line', 'pie'];
                    $clean['chart_type'] = in_array($block['chart_type'] ?? '', $allowedChartTypes, true) ? $block['chart_type'] : 'bar';
                    $clean['title'] = strip_tags((string) ($block['title'] ?? ''));
                    $clean['description'] = strip_tags((string) ($block['description'] ?? ''));
                    $data = [];
                    foreach ((array) ($block['data'] ?? []) as $item) {
                        if (is_array($item) && isset($item['label'])) {
                            $data[] = [
                                'label' => strip_tags((string) $item['label']),
                                'value' => is_numeric($item['value'] ?? 0) ? (float) $item['value'] : 0,
                            ];
                        }
                    }
                    $clean['data'] = $data;
                    break;

                case 'video':
                    $url = trim((string) ($block['url'] ?? ''));
                    $clean['url'] = filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
                    $clean['youtube_id'] = $this->extractYouTubeId($clean['url']);
                    $clean['caption'] = strip_tags((string) ($block['caption'] ?? ''));
                    break;

                case 'equation':
                    $clean['latex'] = trim((string) ($block['latex'] ?? ''));
                    $clean['caption'] = strip_tags((string) ($block['caption'] ?? ''));
                    break;

                case 'steps':
                    $clean['title'] = strip_tags((string) ($block['title'] ?? 'Step-by-Step'));
                    $steps = [];
                    foreach ((array) ($block['steps'] ?? []) as $step) {
                        if (is_array($step)) {
                            $steps[] = [
                                'title' => strip_tags((string) ($step['title'] ?? '')),
                                'description' => $this->sanitizeLessonHtml((string) ($step['description'] ?? '')),
                            ];
                        }
                    }
                    $clean['steps'] = $steps;
                    break;

                default:
                    // Preserve generic block with sanitized string properties
                    foreach ($block as $k => $v) {
                        if (is_string($v)) {
                            $clean[$k] = strip_tags($v);
                        } elseif (is_numeric($v) || is_bool($v)) {
                            $clean[$k] = $v;
                        }
                    }
                    break;
            }

            $cleanBlocks[] = $clean;
        }

        return [
            'schema_version' => $schemaVersion,
            'blocks' => $cleanBlocks,
        ];
    }

    /**
     * Compile structured blocks into rich semantic educational HTML.
     */
    public function compileBlocksToHtml(array $payload): string
    {
        $blocks = $payload['blocks'] ?? ($payload[0] ?? null ? $payload : []);
        $htmlParts = [];

        foreach ($blocks as $block) {
            $type = $block['type'] ?? '';

            switch ($type) {
                case 'heading':
                    $level = min(max((int) ($block['level'] ?? 2), 1), 6);
                    $content = htmlspecialchars($block['content'] ?? '', ENT_QUOTES, 'UTF-8');
                    $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($block['content'] ?? ''));
                    $slug = trim($slug, '-');
                    $classes = match ($level) {
                        1 => 'text-2xl sm:text-3xl font-extrabold text-slate-900 mt-10 mb-4 pb-2 border-b border-slate-200 tracking-tight',
                        2 => 'text-xl sm:text-2xl font-bold text-slate-900 mt-8 mb-3 pb-1 border-b border-slate-100 tracking-tight',
                        3 => 'text-lg sm:text-xl font-bold text-slate-800 mt-6 mb-2 tracking-tight',
                        default => 'text-base font-semibold text-slate-800 mt-4 mb-2',
                    };
                    $htmlParts[] = "<h{$level} id=\"{$slug}\" class=\"{$classes}\">{$content}</h{$level}>";
                    break;

                case 'paragraph':
                    $content = $block['content'] ?? '';
                    $htmlParts[] = "<p class=\"my-4 leading-relaxed text-slate-700 text-[15px] sm:text-base\">{$content}</p>";
                    break;

                case 'learning_objectives':
                    $title = htmlspecialchars($block['title'] ?? 'Learning Objectives', ENT_QUOTES, 'UTF-8');
                    $itemsHtml = '';
                    foreach ((array) ($block['items'] ?? []) as $item) {
                        $itemEscaped = htmlspecialchars((string) $item, ENT_QUOTES, 'UTF-8');
                        $itemsHtml .= "<li class=\"flex items-start gap-2.5\"><span class=\"inline-block w-2 h-2 rounded-full bg-emerald-500 mt-2 shrink-0\"></span><span class=\"text-emerald-950 font-medium\">{$itemEscaped}</span></li>";
                    }
                    $htmlParts[] = "<div class=\"callout-block callout-objectives my-6 p-5 sm:p-6 rounded-2xl border border-emerald-200 bg-emerald-50/70 shadow-sm\"><div class=\"text-xs font-bold uppercase tracking-wider text-emerald-800 mb-3 flex items-center gap-2\">{$title}</div><ul class=\"space-y-2\">{$itemsHtml}</ul></div>";
                    break;

                case 'callout':
                    $variant = $block['variant'] ?? 'note';
                    $title = htmlspecialchars($block['title'] ?? ucfirst($variant), ENT_QUOTES, 'UTF-8');
                    $body = $block['content'] ?? '';

                    $styles = match ($variant) {
                        'definition' => ['border' => 'border-l-4 border-indigo-500 bg-indigo-50/70 text-indigo-950', 'badge' => 'bg-indigo-100 text-indigo-800'],
                        'example' => ['border' => 'border-l-4 border-emerald-500 bg-emerald-50/70 text-emerald-950', 'badge' => 'bg-emerald-100 text-emerald-800'],
                        'important' => ['border' => 'border-l-4 border-rose-500 bg-rose-50/70 text-rose-950', 'badge' => 'bg-rose-100 text-rose-800'],
                        'warning' => ['border' => 'border-l-4 border-amber-500 bg-amber-50/70 text-amber-950', 'badge' => 'bg-amber-100 text-amber-800'],
                        'tip' => ['border' => 'border-l-4 border-teal-500 bg-teal-50/70 text-teal-950', 'badge' => 'bg-teal-100 text-teal-800'],
                        'summary' => ['border' => 'border-l-4 border-purple-600 bg-purple-50/70 text-purple-950', 'badge' => 'bg-purple-100 text-purple-800'],
                        'key_point' => ['border' => 'border-l-4 border-cyan-600 bg-cyan-50/70 text-cyan-950', 'badge' => 'bg-cyan-100 text-cyan-800'],
                        default => ['border' => 'border-l-4 border-blue-500 bg-blue-50/70 text-blue-950', 'badge' => 'bg-blue-100 text-blue-800'],
                    };

                    $htmlParts[] = "<div class=\"callout-block callout-{$variant} my-5 p-4 sm:p-5 rounded-r-xl {$styles['border']} shadow-xs\"><div class=\"inline-flex items-center text-xs font-bold uppercase tracking-wider px-2 py-0.5 rounded-md {$styles['badge']} mb-2\">{$title}</div><div class=\"font-medium text-sm sm:text-[15px] leading-relaxed\">{$body}</div></div>";
                    break;

                case 'image':
                    $url = htmlspecialchars($block['url'] ?? '', ENT_QUOTES, 'UTF-8');
                    $alt = htmlspecialchars($block['alt'] ?? '', ENT_QUOTES, 'UTF-8');
                    $caption = htmlspecialchars($block['caption'] ?? '', ENT_QUOTES, 'UTF-8');
                    $align = $block['alignment'] ?? 'center';
                    $width = $block['width'] ?? '100';

                    $alignClass = match ($align) {
                        'left' => 'text-left mr-auto',
                        'right' => 'text-right ml-auto',
                        default => 'text-center mx-auto',
                    };
                    $widthClass = match ($width) {
                        '25' => 'max-w-xs',
                        '50' => 'max-w-md',
                        '75' => 'max-w-2xl',
                        default => 'w-full',
                    };

                    $captionHtml = $caption ? "<figcaption class=\"text-xs text-slate-500 mt-2 font-medium italic\">{$caption}</figcaption>" : '';
                    $htmlParts[] = "<figure class=\"my-6 {$alignClass} {$widthClass}\"><img src=\"{$url}\" alt=\"{$alt}\" class=\"rounded-xl border border-slate-200 shadow-sm mx-auto object-contain\" loading=\"lazy\" />{$captionHtml}</figure>";
                    break;

                case 'table':
                    $headers = (array) ($block['headers'] ?? []);
                    $rows = (array) ($block['rows'] ?? []);
                    $caption = htmlspecialchars($block['caption'] ?? '', ENT_QUOTES, 'UTF-8');

                    $thHtml = '';
                    foreach ($headers as $h) {
                        $thHtml .= "<th class=\"px-4 py-3 text-left font-bold text-slate-900 border-b border-slate-200\">" . htmlspecialchars((string) $h, ENT_QUOTES, 'UTF-8') . "</th>";
                    }

                    $trHtml = '';
                    foreach ($rows as $row) {
                        $trHtml .= "<tr class=\"hover:bg-slate-50/80 transition-colors\">";
                        foreach ((array) $row as $cell) {
                            $trHtml .= "<td class=\"px-4 py-3 text-slate-700 border-b border-slate-100\">" . htmlspecialchars((string) $cell, ENT_QUOTES, 'UTF-8') . "</td>";
                        }
                        $trHtml .= "</tr>";
                    }

                    $captionHtml = $caption ? "<div class=\"px-4 py-2 text-xs text-slate-500 font-semibold bg-slate-50 border-b border-slate-200\">{$caption}</div>" : '';
                    $htmlParts[] = "<div class=\"my-6 overflow-x-auto rounded-xl border border-slate-200 shadow-sm\">{$captionHtml}<table class=\"w-full text-left text-sm text-slate-700 divide-y divide-slate-100\"><thead class=\"bg-slate-50\"><tr>{$thHtml}</tr></thead><tbody class=\"bg-white\">{$trHtml}</tbody></table></div>";
                    break;

                case 'code':
                    $lang = htmlspecialchars($block['language'] ?? 'text', ENT_QUOTES, 'UTF-8');
                    $code = htmlspecialchars($block['code'] ?? '', ENT_QUOTES, 'UTF-8');
                    $caption = htmlspecialchars($block['caption'] ?? '', ENT_QUOTES, 'UTF-8');
                    $captionHtml = $caption ? "<span>{$caption}</span>" : "<span>Code Example</span>";

                    $htmlParts[] = "<div class=\"my-6 rounded-xl overflow-hidden border border-slate-800 bg-slate-950 shadow-md font-mono\"><div class=\"flex items-center justify-between px-4 py-2 bg-slate-900 text-slate-400 text-xs border-b border-slate-800\">{$captionHtml}<span class=\"uppercase font-bold text-amber-400\">{$lang}</span></div><pre class=\"p-4 text-emerald-300 text-sm leading-relaxed overflow-x-auto font-mono\"><code class=\"language-{$lang}\">{$code}</code></pre></div>";
                    break;

                case 'chart':
                    $chartTitle = htmlspecialchars($block['title'] ?? 'Data Chart', ENT_QUOTES, 'UTF-8');
                    $chartDesc = htmlspecialchars($block['description'] ?? '', ENT_QUOTES, 'UTF-8');
                    $chartType = htmlspecialchars($block['chart_type'] ?? 'bar', ENT_QUOTES, 'UTF-8');
                    $encodedData = htmlspecialchars(json_encode($block['data'] ?? []), ENT_QUOTES, 'UTF-8');

                    $descHtml = $chartDesc ? "<p class=\"text-xs text-slate-500 mt-1 mb-4\">{$chartDesc}</p>" : '';
                    $barsHtml = '';
                    $maxVal = 1;
                    foreach ((array) ($block['data'] ?? []) as $d) {
                        $val = (float) ($d['value'] ?? 0);
                        if ($val > $maxVal) $maxVal = $val;
                    }
                    foreach ((array) ($block['data'] ?? []) as $d) {
                        $lbl = htmlspecialchars((string) ($d['label'] ?? ''), ENT_QUOTES, 'UTF-8');
                        $val = (float) ($d['value'] ?? 0);
                        $pct = $maxVal > 0 ? round(($val / $maxVal) * 100) : 0;
                        $barsHtml .= "<div class=\"space-y-1\"><div class=\"flex justify-between text-xs font-semibold text-slate-700\"><span>{$lbl}</span><span>{$val}</span></div><div class=\"h-3 w-full bg-slate-100 rounded-full overflow-hidden\"><div class=\"h-full bg-indigo-600 rounded-full\" style=\"width: {$pct}%\"></div></div></div>";
                    }

                    $htmlParts[] = "<div class=\"chart-block my-6 p-5 sm:p-6 rounded-2xl border border-slate-200 bg-white shadow-sm\" data-chart=\"{$encodedData}\" data-type=\"{$chartType}\"><div class=\"font-bold text-slate-900 text-base\">{$chartTitle}</div>{$descHtml}<div class=\"space-y-3 mt-4\">{$barsHtml}</div></div>";
                    break;

                case 'video':
                    $url = $block['url'] ?? '';
                    $youtubeId = $block['youtube_id'] ?? $this->extractYouTubeId($url);
                    $caption = htmlspecialchars($block['caption'] ?? '', ENT_QUOTES, 'UTF-8');
                    $captionHtml = $caption ? "<div class=\"text-xs text-slate-500 mt-2 font-medium italic text-center\">{$caption}</div>" : '';

                    if ($youtubeId) {
                        $embedUrl = "https://www.youtube-nocookie.com/embed/{$youtubeId}";
                        $htmlParts[] = "<div class=\"my-6\"><div class=\"aspect-video rounded-xl overflow-hidden shadow-md border border-slate-200\"><iframe src=\"{$embedUrl}\" class=\"w-full h-full border-0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\" allowfullscreen></iframe></div>{$captionHtml}</div>";
                    }
                    break;

                case 'equation':
                    $latex = htmlspecialchars($block['latex'] ?? '', ENT_QUOTES, 'UTF-8');
                    $caption = htmlspecialchars($block['caption'] ?? '', ENT_QUOTES, 'UTF-8');
                    $captionHtml = $caption ? "<div class=\"text-xs text-slate-500 mt-1 italic text-center\">{$caption}</div>" : '';
                    $htmlParts[] = "<div class=\"my-5 p-4 rounded-xl border border-slate-200 bg-slate-50/50 text-center\"><div class=\"text-base font-mono py-2\">$${latex}$$</div>{$captionHtml}</div>";
                    break;

                case 'steps':
                    $title = htmlspecialchars($block['title'] ?? 'Step-by-Step Explanation', ENT_QUOTES, 'UTF-8');
                    $stepsHtml = '';
                    $stepIndex = 1;
                    foreach ((array) ($block['steps'] ?? []) as $step) {
                        $stepTitle = htmlspecialchars((string) ($step['title'] ?? "Step {$stepIndex}"), ENT_QUOTES, 'UTF-8');
                        $stepDesc = $step['description'] ?? '';
                        $stepsHtml .= "<div class=\"flex items-start gap-4\"><div class=\"flex items-center justify-center w-8 h-8 rounded-full bg-indigo-600 text-white font-bold text-sm shrink-0 shadow-sm\">{$stepIndex}</div><div class=\"flex-1 pt-0.5\"><div class=\"font-bold text-slate-900 text-base mb-1\">{$stepTitle}</div><div class=\"text-sm text-slate-700 leading-relaxed font-normal\">{$stepDesc}</div></div></div>";
                        $stepIndex++;
                    }
                    $htmlParts[] = "<div class=\"my-6 p-6 rounded-2xl border border-slate-200 bg-white shadow-sm\"><div class=\"text-xs font-bold uppercase tracking-wider text-indigo-700 mb-5\">{$title}</div><div class=\"space-y-6\">{$stepsHtml}</div></div>";
                    break;
            }
        }

        return implode("\n", $htmlParts);
    }

    private function inferMaterialType($file): string
    {
        if (!$file) {
            return 'other';
        }

        $extension = strtolower($file->getClientOriginalExtension());

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true)) {
            return 'image';
        }
        if (in_array($extension, ['mp4', 'webm', 'avi'], true)) {
            return 'video';
        }
        if (in_array($extension, ['pdf', 'doc', 'docx', 'txt'], true)) {
            return $extension;
        }

        return 'other';
    }

    private function canManageStudyMaterials(): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        $role = $user->getAttribute('role');
        $roleSlug = is_object($role) ? ($role->slug ?? null) : $role;

        return in_array($roleSlug, ['admin', 'encoder', 'teacher'], true);
    }

    private function extractYouTubeId(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        if (str_contains($host, 'youtu.be')) {
            return trim($parts['path'] ?? '', '/') ?: null;
        }
        parse_str($parts['query'] ?? '', $query);
        if (!empty($query['v'])) {
            return $query['v'];
        }
        if (preg_match('~/(?:embed|shorts)/([A-Za-z0-9_-]{6,})~', $parts['path'] ?? '', $matches)) {
            return $matches[1];
        }
        return null;
    }
}
