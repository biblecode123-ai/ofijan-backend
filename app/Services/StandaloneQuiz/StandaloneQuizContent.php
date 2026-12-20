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
    /** Added by migration 2026_12_20_000004. */
    public const PRO_TYPES = ['ordering', 'matching'];
    public const DIFFICULTIES = ['easy', 'medium', 'hard'];
    public const MAX_AUDIO_BYTES = 8 * 1024 * 1024;
    private const AUDIO_TYPES = [
        'audio/mpeg' => 'mp3', 'audio/mp3' => 'mp3', 'audio/ogg' => 'ogg', 'application/ogg' => 'ogg',
        'audio/wav' => 'wav', 'audio/x-wav' => 'wav', 'audio/wave' => 'wav', 'audio/vnd.wave' => 'wav',
        'audio/mp4' => 'm4a', 'audio/x-m4a' => 'm4a', 'video/mp4' => 'm4a', 'audio/webm' => 'webm', 'video/webm' => 'webm',
    ];
    public const IMAGE_DIR = 'standalone-quizzes';
    public const MAX_IMAGE_BYTES = 5 * 1024 * 1024;
    private const IMAGE_TYPES = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    private const CHART_TYPES = ['bar', 'line', 'pie'];

    private static ?bool $supported = null;
    private static ?bool $proSupported = null;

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

    /** True once migration 2026_12_20_000004 has run (on top of 000003). */
    public static function proSupported(): bool
    {
        if (self::$proSupported === null) {
            self::$proSupported = self::supported()
                && Schema::hasColumn('standalone_quiz_questions', 'difficulty')
                && Schema::hasColumn('standalone_quiz_questions', 'tags')
                && Schema::hasColumn('standalone_quiz_questions', 'hint')
                && Schema::hasColumn('standalone_quiz_options', 'match_text')
                && Schema::hasColumn('standalone_quiz_answers', 'answer_pairs');
        }

        return self::$proSupported;
    }

    /** Question types the editor may save on this database. */
    public static function types(): array
    {
        if (! self::supported()) return ['single_choice', 'multiple_choice'];

        return self::proSupported() ? array_merge(self::TYPES, self::PRO_TYPES) : self::TYPES;
    }

    public static function forgetSupport(): void
    {
        self::$supported = null;
        self::$proSupported = null;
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

    /** "standalone-quizzes/x.mp3" from a stored audio path or its public URL, else null. */
    public function existingAudioPath(string $value): ?string
    {
        $value = trim($value);
        if (preg_match('#^https?://#i', $value)) {
            $value = (string) parse_url($value, PHP_URL_PATH);
        }
        $value = ltrim($value, '/');
        if (str_starts_with($value, 'storage/')) $value = substr($value, 8);

        return preg_match('#^'.self::IMAGE_DIR.'/[A-Za-z0-9_-]+\.(mp3|ogg|wav|m4a|webm)$#', $value) ? $value : null;
    }

    /**
     * Audio from the editor: a data URL is decoded, checked and saved; an
     * existing quiz audio path or URL is kept. Returns the stored path.
     */
    public function storeAudio(?string $input, string $field): ?string
    {
        $input = $input === null ? '' : trim($input);
        if ($input === '') return null;

        if (str_starts_with($input, 'data:')) {
            if (! preg_match('#^data:([a-z]+/[a-z0-9.+-]+)(;[^,]*)?;base64,(.+)$#is', $input, $m)) {
                throw ValidationException::withMessages([$field => 'The audio could not be read.']);
            }
            $bytes = base64_decode(preg_replace('/\s+/', '', $m[3]), true);
            if ($bytes === false || $bytes === '') {
                throw ValidationException::withMessages([$field => 'The audio could not be read.']);
            }
            if (strlen($bytes) > self::MAX_AUDIO_BYTES) {
                throw ValidationException::withMessages([$field => 'Audio can be at most 8 MB.']);
            }
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes) ?: '';
            $ext = self::AUDIO_TYPES[$mime] ?? null;
            if ($ext === null) {
                throw ValidationException::withMessages([$field => 'Use an MP3, M4A, OGG, WAV or WebM audio file.']);
            }
            $path = self::IMAGE_DIR.'/'.Str::uuid()->toString().'.'.$ext;
            Storage::disk('public')->put($path, $bytes);

            return $path;
        }

        $path = $this->existingAudioPath($input);
        if ($path === null) {
            throw ValidationException::withMessages([$field => 'Upload the audio again; only audio added in the quiz editor can be used.']);
        }

        return $path;
    }

    /** Copy a stored quiz audio file, like copyImage. */
    public function copyAudio(?string $path): ?string
    {
        if ($path === null || $path === '') return null;
        $path = $this->existingAudioPath($path);
        if ($path === null || ! Storage::disk('public')->exists($path)) return null;

        $copy = self::IMAGE_DIR.'/'.Str::uuid()->toString().'.'.pathinfo($path, PATHINFO_EXTENSION);
        Storage::disk('public')->copy($path, $copy);

        return $copy;
    }

    /** Removes stored quiz images and audio files; anything else is ignored. */
    public function deleteImages(iterable $paths): void
    {
        foreach ($paths as $path) {
            if ($path && ($this->existingPath($path) === $path || $this->existingAudioPath($path) === $path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    /**
     * A YouTube or Vimeo link as {provider, id, url}. Only these two are
     * accepted so the website can embed them from known hosts.
     */
    public function normalizeVideo($value, string $field): ?array
    {
        if (is_array($value)) $value = $value['url'] ?? '';
        $url = is_scalar($value) ? trim((string) $value) : '';
        if ($url === '') return null;

        $parts = parse_url($url);
        $host = strtolower((string) ($parts['host'] ?? ''));
        $host = preg_replace('/^(www\.|m\.)/', '', $host);
        $path = (string) ($parts['path'] ?? '');
        parse_str((string) ($parts['query'] ?? ''), $query);
        if (($parts['scheme'] ?? '') !== 'https') {
            throw ValidationException::withMessages([$field => 'Use an https YouTube or Vimeo link.']);
        }

        $id = null;
        $provider = null;
        if ($host === 'youtu.be') {
            $provider = 'youtube';
            $id = trim($path, '/');
        } elseif (in_array($host, ['youtube.com', 'youtube-nocookie.com'], true)) {
            $provider = 'youtube';
            if (preg_match('#^/(embed|shorts|live)/([^/]+)#', $path, $m)) $id = $m[2];
            elseif ($path === '/watch') $id = $query['v'] ?? null;
        } elseif (in_array($host, ['vimeo.com', 'player.vimeo.com'], true)) {
            $provider = 'vimeo';
            if (preg_match('#/(\d{5,12})(?:/|$)#', $path, $m)) $id = $m[1];
        }

        $valid = $provider === 'youtube'
            ? is_string($id) && preg_match('/^[A-Za-z0-9_-]{11}$/', $id)
            : is_string($id) && preg_match('/^\d{5,12}$/', $id);
        if (! $provider || ! $valid) {
            throw ValidationException::withMessages([$field => 'Use a YouTube or Vimeo video link.']);
        }

        return [
            'provider' => $provider,
            'id' => $id,
            'url' => $provider === 'youtube' ? 'https://www.youtube.com/watch?v='.$id : 'https://vimeo.com/'.$id,
        ];
    }

    /** Distinct short tags, lower-cased, at most 10. */
    public function normalizeTags($tags): array
    {
        if (is_string($tags)) $tags = explode(',', $tags);
        $out = [];
        foreach ((array) $tags as $tag) {
            $tag = mb_strtolower($this->text($tag, 30));
            $tag = trim(preg_replace('/\s+/u', ' ', $tag), " #");
            if ($tag !== '' && ! in_array($tag, $out, true)) $out[] = $tag;
        }

        return array_slice($out, 0, 10);
    }

    public function normalizeDifficulty($value): ?string
    {
        $value = is_string($value) ? strtolower(trim($value)) : '';

        return in_array($value, self::DIFFICULTIES, true) ? $value : null;
    }

    /** Media as the website shows it: stored audio path becomes a URL. */
    public static function publicMedia($media): ?array
    {
        if (! is_array($media) || ! $media) return null;
        if (isset($media['audio']) && is_string($media['audio'])) {
            $media['audio_url'] = self::imageUrl($media['audio']);
            unset($media['audio']);
        }

        return $media;
    }

    /** Is a student's matching answer fully correct? Compared by normalized text. */
    public static function pairsMatch(array $pairs, $options): bool
    {
        $given = [];
        foreach ($pairs as $pair) {
            if (! is_array($pair)) continue;
            $given[(int) ($pair['option_id'] ?? 0)] = self::normalizeAnswer((string) ($pair['match'] ?? ''));
        }
        $count = 0;
        foreach ($options as $option) {
            $expected = self::normalizeAnswer((string) $option->match_text);
            if ($expected === '') continue;
            $count++;
            if (($given[(int) $option->id] ?? '') !== $expected) return false;
        }

        return $count > 0;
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
