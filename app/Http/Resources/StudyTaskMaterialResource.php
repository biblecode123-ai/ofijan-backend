<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * Student-safe representation of a material recommended by Study Coach.
 *
 * Deliberately excludes note bodies, extraction text, internal storage paths,
 * and unprotected file URLs for short notes. Protected notes always open
 * through the authenticated short-note viewer.
 */
class StudyTaskMaterialResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'material_type' => $this->material_type,
            'is_recommended' => (bool) $this->is_recommended,
            'rating' => $this->rating,
            'open_url' => $this->openUrl(),
        ];
    }

    private function openUrl(): ?string
    {
        if ((string) $this->type === 'short_note') {
            return '/short-notes/' . $this->id;
        }

        foreach ([$this->material_url, $this->file_path] as $candidate) {
            $url = trim((string) ($candidate ?? ''));
            if ($url === '') {
                continue;
            }

            $parts = parse_url($url);
            if ($parts && in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)) {
                return $url;
            }
        }

        $path = trim((string) ($this->file_path ?? ''));
        if ($path === '' || str_ends_with(strtolower($path), '.link')) {
            return null;
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            return null;
        }

        return $disk->url($path);
    }
}
