<?php

namespace App\Http\Controllers\Api\V1\Ads\Admin;

use App\Http\Controllers\Api\V1\BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Shared helpers for the ads admin API.
 */
abstract class AdsAdminController extends BaseController
{
    protected function perPage(Request $request, int $default = 20): int
    {
        $perPage = (int) $request->query('per_page', $default);

        return max(1, min(200, $perPage ?: $default));
    }

    /**
     * Paginated response with each item passed through a resource class.
     */
    protected function paginatedResource(LengthAwarePaginator $paginator, string $resourceClass, string $message = 'Success'): JsonResponse
    {
        $paginator->setCollection($paginator->getCollection()->map(fn ($item) => (new $resourceClass($item))->resolve()));

        return $this->paginatedResponse($paginator, $message);
    }

    /**
     * Multipart sends booleans as 1/0; the CMS may also send "true"/"false".
     */
    protected function normaliseBooleans(Request $request, array $fields): void
    {
        $merge = [];
        foreach ($fields as $field) {
            if (! $request->has($field)) {
                continue;
            }
            $value = $request->input($field);
            if (is_string($value)) {
                $lower = strtolower(trim($value));
                if (in_array($lower, ['true', 'on', 'yes'], true)) {
                    $merge[$field] = true;
                } elseif (in_array($lower, ['false', 'off', 'no', ''], true)) {
                    $merge[$field] = false;
                }
            }
        }
        if ($merge) {
            $request->merge($merge);
        }
    }

    /** Store an upload under a folder on a disk with a random name. */
    protected function storeUpload(UploadedFile $file, string $folder, string $disk): string
    {
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $ext = preg_replace('/[^a-z0-9]/', '', $ext) ?: 'bin';
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file';

        return $file->storeAs($folder, substr($name, 0, 60).'-'.Str::random(12).'.'.$ext, $disk);
    }

    protected function publicDisk(): string
    {
        return (string) config('ads.uploads.public_disk', 'public');
    }

    protected function privateDisk(): string
    {
        return (string) config('ads.uploads.private_disk', 'local');
    }

    /** Download a private file with a safe file name. */
    protected function downloadPrivate(?string $path, ?string $name)
    {
        $disk = Storage::disk($this->privateDisk());
        if (! $path || ! $disk->exists($path)) {
            return $this->notFoundResponse('File not found');
        }
        $safe = preg_replace('/[^A-Za-z0-9._-]+/', '_', $name ?: basename($path)) ?: basename($path);

        return $disk->download($path, $safe);
    }

    /** Rule set for an uploaded document (contract, receipt) validated by MIME. */
    protected function documentRules(int $maxKb): array
    {
        return ['file', 'mimetypes:'.implode(',', (array) config('ads.uploads.document_mimes')), 'max:'.$maxKb];
    }

    /** True when a string is an https URL (no credentials). */
    public static function httpsRule(): \Closure
    {
        return function ($attribute, $value, $fail) {
            if ($value === null || $value === '') {
                return;
            }
            $parts = parse_url((string) $value);
            if (! is_array($parts) || strtolower($parts['scheme'] ?? '') !== 'https' || empty($parts['host'])
                || isset($parts['user']) || isset($parts['pass'])) {
                $fail('The '.str_replace('_', ' ', $attribute).' must be an https:// address.');
            }
        };
    }
}
