<?php

namespace App\Services\StandaloneQuiz;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Rich content on standalone quiz questions: images, a reading passage, an
 * author-made chart or table, and fill-in-the-blank answers.
 *
 * Images arrive from the CMS as data URLs (the same way the exam question
 * editor sends them) and are stored on the public disk under
 * standalone-quizzes/. Charts and tables are stored as plain data, never as
 * markup, and are drawn by the website.
 */
class StandaloneQuizContent
{
    public const TYPES = ['single_choice', 'multiple_choice', 'true_false', 'fill_blank'];
    public const IMAGE_DIR = 'standalone-quizzes';
    public const MAX_IMAGE_BYTES = 5 * 1024 * 1024;
    private const IMAGE_TYPES = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    private const CHART_TYPES = ['bar', 'line', 'pie'];

    private static ?bool $supported = null;

    /** True once migration 2026_12_20_000003 has run. */
    public static function supported(): bool
    {
        if (self::$supported === null) {
            self::$supported = Schema::hasTable('standalone_quiz_questions')
                && Schema::hasColumn('standalone_quiz_questions', 'media')
                && Schema::hasColumn('standalone_quiz_questions', 'accepted_answers')
                && Schema::hasColumn('standalone_quiz_options', 'option_image');
        }

        return self::$supported;
    }

    public static function forgetSupport(): void
    {
        self::$supported = null;
    }

    public static function imageUrl(?string $path): ?string
    {
        if ($path === null || $path === '') return null;
        if (preg_match('#^https?://#i', $path)) return $path;

        return asset('storage/'.ltrim($path, '/'));
    }

    /**
     * Turn what the editor sent into a stored path. A data URL is decoded and
     * saved; an existing standalone quiz image (path or URL) is kept as is.
     */
    public function storeImage(?string $input, string $field): ?string
    {
        $input = $input === null ? '' : trim($input);
        if ($input === '') return null;

        if (str_starts_with($input, 'data:')) {
            if (! preg_match('#^data:(image/[a-z0-9.+-]+);base64,(.+)$#is', $input, $m)) {
                throw ValidationException::withMessages([$field => 'The image could not be read.']);
            }
            $bytes = base64_decode(preg_replace('/\s+/', '', $m[2]), true);
            if ($bytes === false || $bytes === '') {
                throw ValidationException::withMessages([$field => 'The image could not be read.']);
            }
            if (strlen($bytes) > self::MAX_IMAGE_BYTES) {
                throw ValidationException::withMessages([$field => 'Images can be at most 5 MB.']);
            }
            // Trust the bytes, not the label the browser put on them.
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes) ?: '';
            $ext = self::IMAGE_TYPES[$mime] ?? null;
            if ($ext === null) {
                throw ValidationException::withMessages([$field => 'Use a PNG, JPG, GIF or WebP image.']);
            }
            $path = self::IMAGE_DIR.'/'.Str::uuid()->toString().'.'.$ext;
            Storage::disk('public')->put($path, $bytes);

            return $path;
        }

        $path = $this->existingPath($input);
        if ($path === null) {
            throw ValidationException::withMessages([$field => 'Upload the image again; only images added in the quiz editor can be used.']);
        }

        return $path;
    }

    /** "standalone-quizzes/x.png" from a stored path or its public URL, else null. */
    public function existingPath(string $value): ?string
    {
        $value = trim($value);
        if (preg_match('#^https?://#i', $value)) {
            $value = (string) parse_url($value, PHP_URL_PATH);
        }
        $value = ltrim($value, '/');
        if (str_starts_with($value, 'storage/')) $value = substr($value, 8);

        return preg_match('#^'.self::IMAGE_DIR.'/[A-Za-z0-9_-]+\.(png|jpg|jpeg|gif|webp)$#', $value) ? $value : null;
    }

    /** The image MIME type of these bytes when it is one quizzes accept, else null. */
    public static function imageMime(string $bytes): ?string
    {
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes) ?: '';

        return isset(self::IMAGE_TYPES[$mime]) ? $mime : null;
    }

    /**
     * Copy a stored quiz image to a new file, so a duplicated quiz keeps its
     * pictures even when the original is later edited. Null when the source
     * is not a quiz image or the file is gone.
     */
    public function copyImage(?string $path): ?string
    {
        if ($path === null || $path === '') return null;
        $path = $this->existingPath($path);
        if ($path === null || ! Storage::disk('public')->exists($path)) return null;

        $copy = self::IMAGE_DIR.'/'.Str::uuid()->toString().'.'.pathinfo($path, PATHINFO_EXTENSION);
        Storage::disk('public')->copy($path, $copy);

        return $copy;
    }

    public function deleteImages(iterable $paths): void
    {
        foreach ($paths as $path) {
            if ($path && $this->existingPath($path) === $path) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    /**
     * Keep only a well-formed chart and table. Returns null when neither has
     * any content, so an empty editor stores nothing.
     */
    public function normalizeMedia($media, string $field): ?array
    {
        if (! is_array($media)) return null;
        $out = [];

        $chart = $media['chart'] ?? null;
        if (is_array($chart)) {
            $labels = array_slice(array_values(array_map(fn ($l) => $this->text($l, 40), (array) ($chart['labels'] ?? []))), 0, 20);
            $series = [];
            foreach (array_slice(array_values((array) ($chart['series'] ?? [])), 0, 5) as $i => $s) {
                if (! is_array($s)) continue;
                $values = array_values((array) ($s['values'] ?? []));
                $nums = [];
                foreach ($labels as $j => $_) {
                    $v = $values[$j] ?? null;
                    if ($v === null || $v === '') { $nums[] = 0; continue; }
                    if (! is_numeric($v)) {
                        throw ValidationException::withMessages([$field => 'Chart values must be numbers.']);
                    }
                    $nums[] = $v + 0;
                }
                $series[] = ['name' => $this->text($s['name'] ?? '', 40) ?: 'Series '.($i + 1), 'values' => $nums];
            }
            $hasLabels = count(array_filter($labels, fn ($l) => $l !== '')) > 0;
            if ($hasLabels || $series) {
                if (! $hasLabels || ! $series) {
                    throw ValidationException::withMessages([$field => 'A chart needs at least one label and one data series.']);
                }
                $type = in_array($chart['type'] ?? 'bar', self::CHART_TYPES, true) ? $chart['type'] : 'bar';
                if ($type === 'pie') {
                    // Eight distinct slice colours at most.
                    if (count($labels) > 8) {
                        throw ValidationException::withMessages([$field => 'A pie chart can have at most 8 slices.']);
                    }
                    $series = [$series[0]];
                    if (min($series[0]['values']) < 0 || array_sum($series[0]['values']) <= 0) {
                        throw ValidationException::withMessages([$field => 'A pie chart needs positive values.']);
                    }
                }
                $out['chart'] = [
                    'type' => $type,
                    'title' => $this->text($chart['title'] ?? '', 120),
                    'x_label' => $this->text($chart['x_label'] ?? '', 60),
                    'y_label' => $this->text($chart['y_label'] ?? '', 60),
                    'labels' => $labels,
                    'series' => $series,
                ];
            }
        }

        $table = $media['table'] ?? null;
        if (is_array($table)) {
            $headers = array_map(fn ($h) => $this->text($h, 60), array_values((array) ($table['headers'] ?? [])));
            $rows = [];
            foreach (array_slice(array_values((array) ($table['rows'] ?? [])), 0, 30) as $row) {
                if (! is_array($row)) continue;
                $rows[] = array_map(fn ($c) => $this->text($c, 120), array_values($row));
            }
            $columns = min(8, max(count($headers), $rows ? max(array_map('count', $rows)) : 0));
            $rows = array_values(array_filter($rows, fn ($r) => implode('', $r) !== ''));
            if ($columns > 0 && ($rows || implode('', $headers) !== '')) {
                $fit = fn (array $cells) => array_pad(array_slice($cells, 0, $columns), $columns, '');
                $out['table'] = [
                    'caption' => $this->text($table['caption'] ?? '', 120),
                    'headers' => implode('', $headers) === '' ? [] : $fit($headers),
                    'rows' => array_map($fit, $rows),
                ];
            }
        }

        return $out ?: null;
    }

    /** Distinct, trimmed accepted answers (max 10). */
    public function normalizeAcceptedAnswers($answers): array
    {
        $out = [];
        foreach ((array) $answers as $answer) {
            $text = $this->text($answer, 200);
            if ($text !== '' && ! in_array(self::normalizeAnswer($text), array_map([self::class, 'normalizeAnswer'], $out), true)) {
                $out[] = $text;
            }
        }

        return array_slice($out, 0, 10);
    }

    /** Case, spacing and a final full stop are ignored; numbers compare by value. */
    public static function normalizeAnswer(?string $text): string
    {
        $text = mb_strtolower(trim(preg_replace('/\s+/u', ' ', (string) $text)));

        return rtrim($text, '. ');
    }

    public static function answerMatches(?string $given, array $accepted): bool
    {
        $given = self::normalizeAnswer($given);
        if ($given === '') return false;
        $givenNumber = self::number($given);
        foreach ($accepted as $answer) {
            $expected = self::normalizeAnswer((string) $answer);
            if ($expected === $given) return true;
            $expectedNumber = self::number($expected);
            if ($givenNumber !== null && $expectedNumber !== null && abs($givenNumber - $expectedNumber) < 1e-9) return true;
        }

        return false;
    }

    private static function number(string $text): ?float
    {
        $plain = str_replace([',', ' '], '', $text);

        return is_numeric($plain) ? (float) $plain : null;
    }

    private function text($value, int $max): string
    {
        if (! is_scalar($value)) return '';
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', trim((string) $value));

        return Str::limit((string) $value, $max, '');
    }
}
