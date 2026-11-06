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
            $materialType = $request->input('material_type');
            if ($materialType === 'youtube_link') {
                if (!$request->filled('material_url')) {
                    $validator->errors()->add('material_url', 'A YouTube URL is required for YouTube resources.');
                }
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
        $materialType = $data['material_type'] ?? $this->inferMaterialType($file);
        $filePath = $file ? $file->store('study_materials', 'public') : null;
        $youtubeId = $data['youtube_id'] ?? $this->extractYouTubeId($data['material_url'] ?? null);

        try {
            $material = DB::transaction(function () use ($data, $file, $filePath, $youtubeId, $materialType) {
                return StudyMaterial::create([
                    'parent_material_id' => $data['parent_material_id'] ?? null,
                    'title' => $data['title'],
                    'description' => $data['description'] ?? null,
                    'content' => $this->sanitizeLessonHtml($data['content'] ?? null),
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
        if (array_key_exists('content', $data)) {\n            $data['content'] = $this->sanitizeLessonHtml($data['content']);\n        }\n\n        if ($studyMaterial->parent_material_id) {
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

        if ($nextMaterialType === 'youtube_link' && !$hasUrl) {
            return $this->validationErrorResponse(['material_url' => ['A YouTube URL is required for YouTube resources.']]);
        }
        if ($nextMaterialType !== 'youtube_link' && !$hasNewFile && !$studyMaterial->file_path && !$hasUrl) {
            return $this->validationErrorResponse(['file' => ['Upload a file or provide a resource URL.']]);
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
                    $curriculum[$field] = $studyMaterial->{$field};
                }
                if ($studyMaterial->childMaterials()->exists()) {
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

    private function sanitizeLessonHtml(?string $html): ?string
    {
        if ($html === null || $html === '') {
            return $html;
        }

        $allowedTags = [
            'p', 'br', 'strong', 'em', 'u', 'i', 'b',
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            'ul', 'ol', 'li', 'a', 'span', 'div',
            'blockquote', 'code', 'pre',
            'table', 'thead', 'tbody', 'tr', 'th', 'td',
        ];
        $forbiddenTags = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button'];

        $previousErrors = libxml_use_internal_errors(true);
        try {
            $document = new \DOMDocument('1.0', 'UTF-8');
            $document->loadHTML(
                '<!DOCTYPE html><html><body><div id="short-note-root">' . $html . '</div></body></html>',
                LIBXML_NONET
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
                    foreach ($attributes as $attributeName) {
                        if (!in_array(strtolower($attributeName), ['href', 'title', 'alt', 'class'], true)) {
                            $child->removeAttribute($attributeName);
                        }
                    }

                    if ($tag === 'a' && $child->hasAttribute('href')) {
                        $href = trim($child->getAttribute('href'));
                        $scheme = strtolower((string) parse_url($href, PHP_URL_SCHEME));
                        if ($scheme !== '' && !in_array($scheme, ['http', 'https', 'mailto', 'tel'], true)) {
                            $child->removeAttribute('href');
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

    private function inferMaterialType($file): string
    {
        if (!$file) {
            return 'other';
        }

        $extension = strtolower($file->getClientOriginalExtension());

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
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
