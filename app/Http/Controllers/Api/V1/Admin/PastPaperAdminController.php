<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\PastPaperImage;
use App\Models\PastPaperQuestion;
use App\Models\PastPaperSet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PastPaperAdminController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $perPage = (int) $request->query('per_page', 10);
        $perPage = max(1, min(100, $perPage));

        $query = PastPaperSet::with('department:id,name')
            ->withCount('questions')
            ->orderByDesc('updated_at')
            ->orderByDesc('id');

        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('department_label', 'like', $like)
                    ->orWhere('slug', 'like', $like)
                    ->orWhere('year_ec', 'like', $like)
                    ->orWhereHas('department', function ($departmentQuery) use ($like) {
                        $departmentQuery->where('name', 'like', $like);
                    });
            });
        }

        $paginator = $query->paginate($perPage);
        $paginator->setCollection($paginator->getCollection()->map(fn (PastPaperSet $set) => [
            'id' => $set->id,
            'title' => $set->title,
            'slug' => $set->slug,
            'department_id' => $set->department_id,
            'department_name' => $set->department_label ?: optional($set->department)->name,
            'year_ec' => $set->year_ec,
            'question_count' => $set->question_count,
            'free_count' => $set->free_count,
            'is_published' => $set->is_published,
        ]));

        return $this->successResponse([
            'departments' => DB::table('departments')->select('id', 'name')->orderBy('name')->get(),
            'sets' => $paginator->items(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'title' => ['required', 'string', 'max:255'],
            'year_ec' => ['required', 'integer', 'min:2000', 'max:2200'],
            'year_gc' => ['nullable', 'string', 'max:16'],
            'kind' => ['nullable', 'string', 'max:40'],
            'variant' => ['nullable', 'string', 'max:20'],
            'is_published' => ['nullable', 'boolean'],
            'images' => ['required', 'array', 'min:1', 'max:100'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
        ]);

        $department = DB::table('departments')->where('id', $data['department_id'])->first();
        $departmentLabel = trim((string) $department->name);
        $baseSlug = Str::slug($departmentLabel . '-' . $data['title'] . '-' . $data['year_ec']);
        $slug = $baseSlug;
        $suffix = 2;
        while (PastPaperSet::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        $files = $request->file('images', []);
        $set = DB::transaction(function () use ($data, $departmentLabel, $slug, $files) {
            $set = PastPaperSet::create([
                'department_id' => $data['department_id'],
                'department_label' => $departmentLabel,
                'slug' => $slug,
                'title' => $data['title'],
                'year_ec' => $data['year_ec'],
                'year_gc' => $data['year_gc'] ?? null,
                'kind' => $data['kind'] ?? 'exit-exam-mock',
                'variant' => $data['variant'] ?? null,
                'question_count' => count($files),
                'free_count' => min(10, count($files)),
                'is_published' => $data['is_published'] ?? false,
            ]);

            foreach (array_values($files) as $index => $file) {
                $number = $index + 1;
                $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                $directory = 'past-papers/' . $set->id;
                $filename = 'question-' . $number . '.' . $extension;
                $path = $directory . '/' . $filename;
                Storage::disk('local')->putFileAs($directory, $file, $filename);

                $isFree = $number <= 10;
                if ($isFree) {
                    Storage::disk('public')->put($path, file_get_contents($file->getRealPath()));
                }

                $question = PastPaperQuestion::create([
                    'past_paper_set_id' => $set->id,
                    'number' => $number,
                    'is_free' => $isFree,
                    'question_text' => null,
                    'options' => null,
                ]);

                $dimensions = @getimagesize($file->getRealPath());
                PastPaperImage::create([
                    'past_paper_question_id' => $question->id,
                    'position' => 1,
                    'path' => $path,
                    'mime' => $file->getMimeType(),
                    'width' => $dimensions[0] ?? null,
                    'height' => $dimensions[1] ?? null,
                    'bytes' => $file->getSize(),
                ]);
            }

            return $set;
        });

        return $this->successResponse([
            'id' => $set->id,
            'slug' => $set->slug,
            'title' => $set->title,
            'question_count' => $set->question_count,
            'free_count' => $set->free_count,
            'is_published' => $set->is_published,
        ], 'Past paper created successfully.', 201);
    }

    public function update(Request $request, PastPaperSet $set): JsonResponse
    {
        $data = $request->validate([
            'department_id' => ['sometimes', 'required', 'integer', 'exists:departments,id'],
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'year_ec' => ['sometimes', 'required', 'integer', 'min:2000', 'max:2200'],
            'year_gc' => ['sometimes', 'nullable', 'string', 'max:16'],
            'kind' => ['sometimes', 'nullable', 'string', 'max:40'],
            'variant' => ['sometimes', 'nullable', 'string', 'max:20'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        if (array_key_exists('department_id', $data)) {
            $department = DB::table('departments')->where('id', $data['department_id'])->first();
            $data['department_label'] = trim((string) $department->name);
        }

        $set->update($data);
        Cache::forget('past-papers:departments');
        $set->load('department:id,name');

        return $this->successResponse([
            'id' => $set->id,
            'title' => $set->title,
            'slug' => $set->slug,
            'department_id' => $set->department_id,
            'department_name' => $set->department_label ?: optional($set->department)->name,
            'year_ec' => $set->year_ec,
            'question_count' => $set->question_count,
            'free_count' => $set->free_count,
            'is_published' => $set->is_published,
        ], 'Past paper updated successfully.');
    }

    public function destroy(PastPaperSet $set): JsonResponse
    {
        $paths = PastPaperImage::whereIn(
            'past_paper_question_id',
            PastPaperQuestion::where('past_paper_set_id', $set->id)->pluck('id')
        )->pluck('path')->filter()->unique()->values()->all();

        DB::transaction(function () use ($set, $paths) {
            PastPaperImage::whereIn(
                'past_paper_question_id',
                PastPaperQuestion::where('past_paper_set_id', $set->id)->pluck('id')
            )->delete();
            PastPaperQuestion::where('past_paper_set_id', $set->id)->delete();
            $set->delete();

            foreach ($paths as $path) {
                Storage::disk('local')->delete($path);
                Storage::disk('public')->delete($path);
            }
        });

        Cache::forget('past-papers:departments');

        return $this->successResponse(['id' => $set->id], 'Past paper deleted successfully.');
    }

    public function updatePublication(Request $request, PastPaperSet $set): JsonResponse
    {
        $data = $request->validate(['is_published' => ['required', 'boolean']]);
        $set->update(['is_published' => $data['is_published']]);
        Cache::forget('past-papers:departments');

        return $this->successResponse([
            'id' => $set->id,
            'is_published' => $set->is_published,
        ]);
    }
}
