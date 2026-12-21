<?php

namespace App\Services;

use App\Models\Campus;
use App\Models\SocialMediaHandle;
use App\Models\TravelRoute;
use App\Models\University;
use App\Models\UniversityProgram;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Imports / exports a whole university profile page as JSON.
 *
 * One JSON object = one university page:
 *   - top-level fields  → `universities` columns
 *   - "campuses"        → campuses (matched by name, so ids survive re-imports)
 *   - "travel_route"    → travel_routes (one per university)
 *   - "social_media"    → social_media_handles (replaced as a set)
 *   - "programs"        → university_programs (matched by name + degree level)
 *
 * Rules:
 *   - A university is matched by `id`, then `slug`, then `name_en`; otherwise it is created.
 *   - Only keys present in the JSON are written. Leaving "programs" out keeps the
 *     current programs; sending "programs": [] removes them all.
 *   - The whole batch is validated first. If any item is invalid nothing is written.
 *   - `dry_run` runs everything inside a transaction and rolls it back.
 */
class UniversityImportService
{
    public const MAX_ITEMS = 200;

    /** Scalar university columns the import may write. */
    public const UNIVERSITY_FIELDS = [
        'name_en', 'name_am', 'short_name', 'institution_type', 'generation',
        'established_year', 'distance_from_aa_km', 'is_published',
        'logo', 'cover_image',
        'city', 'region', 'address', 'latitude', 'longitude',
        'email', 'phone', 'phone_alternative', 'official_website',
        'description', 'history', 'mission', 'vision',
        'weather_description', 'cafe_quality_info', 'restroom_condition',
        'utilities_status', 'cost_of_living_index', 'general_notes',
    ];

    /** Values allowed by the `social_media_handles.platform_name` enum. */
    public const SOCIAL_PLATFORMS = [
        'telegram' => 'Telegram',
        'facebook' => 'Facebook',
        'tiktok' => 'TikTok',
        'youtube' => 'YouTube',
        'x' => 'X',
        'twitter' => 'X',
    ];

    /** Values allowed by the `travel_routes.primary_transport` enum. */
    public const TRANSPORTS = ['Bus', 'Flight', 'Both'];

    private const DEGREE_ALIASES = [
        'certificate' => 'Certificate',
        'diploma' => 'Diploma', 'tvet' => 'Diploma',
        'bachelor' => 'Bachelor', 'bachelors' => 'Bachelor', "bachelor's" => 'Bachelor',
        'degree' => 'Bachelor', 'bsc' => 'Bachelor', 'ba' => 'Bachelor', 'llb' => 'Bachelor',
        'undergraduate' => 'Bachelor', 'md' => 'Bachelor', 'dvm' => 'Bachelor',
        'master' => 'Master', 'masters' => 'Master', "master's" => 'Master', 'msc' => 'Master',
        'ma' => 'Master', 'mba' => 'Master', 'mph' => 'Master', 'postgraduate' => 'Master',
        'phd' => 'PhD', 'doctorate' => 'PhD', 'doctoral' => 'PhD',
        'specialty' => 'Specialty', 'speciality' => 'Specialty', 'specialization' => 'Specialty',
        'residency' => 'Specialty', 'subspecialty' => 'Specialty', 'fellowship' => 'Specialty',
    ];

    // ─── Public API ───────────────────────────────────────────────────

    /**
     * Accepts: a single university object, a list of them, or
     * {"universities": [...]}. Returns a list of raw items.
     */
    public function extractItems(mixed $payload): array
    {
        if (! is_array($payload)) {
            return [];
        }
        if (isset($payload['universities']) && is_array($payload['universities'])) {
            return array_values($payload['universities']);
        }
        if (array_is_list($payload)) {
            return $payload;
        }

        return [$payload];
    }

    /**
     * @return array{ok: bool, dry_run: bool, summary: array, results: array, errors: array}
     */
    public function import(array $rawItems, bool $dryRun = false): array
    {
        if (count($rawItems) === 0) {
            return $this->failure([['index' => null, 'messages' => ['The JSON contains no universities.']]], $dryRun);
        }
        if (count($rawItems) > self::MAX_ITEMS) {
            return $this->failure([['index' => null, 'messages' => ['At most '.self::MAX_ITEMS.' universities per import.']]], $dryRun);
        }

        $items = [];
        $errors = [];
        $seen = [];

        foreach ($rawItems as $index => $raw) {
            if (! is_array($raw) || array_is_list($raw)) {
                $errors[] = ['index' => $index, 'name' => null, 'messages' => ['Each university must be a JSON object.']];
                continue;
            }

            [$item, $messages] = $this->normalize($raw);
            $messages = array_merge($messages, $this->validate($item));

            $existing = $this->findExisting($item);
            $messages = array_merge($messages, $this->checkIdentity($item, $existing));

            $key = $existing ? 'id:'.$existing->id : 'name:'.Str::lower($item['name_en'] ?? '');
            if (isset($seen[$key])) {
                $messages[] = 'This university appears twice in the file (also at item #'.($seen[$key] + 1).').';
            }
            $seen[$key] = $index;

            if ($messages) {
                $errors[] = [
                    'index' => $index,
                    'name' => $item['name_en'] ?? $existing?->name_en ?? ($item['slug'] ?? null),
                    'messages' => array_values(array_unique($messages)),
                ];
                continue;
            }

            $items[] = ['index' => $index, 'data' => $item, 'existing' => $existing];
        }

        if ($errors) {
            return $this->failure($errors, $dryRun);
        }

        $results = [];
        DB::beginTransaction();
        try {
            foreach ($items as $entry) {
                $results[] = $this->write($entry['index'], $entry['data'], $entry['existing']);
            }
            $dryRun ? DB::rollBack() : DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return $this->failure([['index' => null, 'name' => null, 'messages' => ['Import failed: '.$e->getMessage()]]], $dryRun);
        }

        return [
            'ok' => true,
            'dry_run' => $dryRun,
            'summary' => [
                'total' => count($results),
                'created' => count(array_filter($results, fn ($r) => $r['action'] === 'created')),
                'updated' => count(array_filter($results, fn ($r) => $r['action'] === 'updated')),
            ],
            'results' => $results,
            'errors' => [],
        ];
    }

    /** The same shape `import()` accepts, so export → edit → re-import works. */
    public function export(University $university): array
    {
        $university->loadMissing(['campuses', 'travelRoute', 'socialMediaHandles']);
        if (Schema::hasTable('university_programs')) {
            $university->loadMissing('programs.campus');
        }

        $data = ['slug' => $university->slug];
        foreach (self::UNIVERSITY_FIELDS as $field) {
            $value = $university->getAttribute($field);
            if ($field === 'is_published') {
                $value = $value === null ? true : (bool) $value;
            }
            $data[$field] = $this->plain($value);
        }

        $data['campuses'] = $university->campuses
            ->sortBy([['sort_order', 'asc'], ['id', 'asc']])
            ->map(fn (Campus $c) => [
                'name' => $c->campus_name,
                'city' => $c->city,
                'address' => $c->address,
                'latitude' => $this->plain($c->latitude),
                'longitude' => $this->plain($c->longitude),
                'description' => $c->description,
                'departments_summary' => $c->departments_summary,
                'facilities' => $c->facilities,
                'map_url' => $c->map_url,
            ])->values()->all();

        $route = $university->travelRoute;
        $data['travel_route'] = $route ? [
            'primary_transport' => $route->primary_transport,
            'aa_departure_terminal' => $route->aa_departure_terminal,
            'major_transit_cities' => $route->major_transit_cities ?? [],
            'estimated_duration' => $route->estimated_duration,
            'estimated_cost' => $this->plain($route->estimated_cost),
            'travel_tips' => $route->travel_tips,
        ] : null;

        $data['social_media'] = $university->socialMediaHandles
            ->map(fn (SocialMediaHandle $s) => ['platform' => $s->platform_name, 'url' => $s->handle_url])
            ->values()->all();

        $data['programs'] = $university->relationLoaded('programs')
            ? $university->programs->map(fn (UniversityProgram $p) => [
                'name' => $p->name,
                'college' => $p->college,
                'degree_level' => $p->degree_level,
                'study_modes' => $p->study_modes ?? [],
                'duration_years' => $p->duration_years,
                'campus' => $p->campus?->campus_name,
                'description' => $p->description,
                'admission_requirements' => $p->admission_requirements,
                'is_active' => (bool) $p->is_active,
            ])->values()->all()
            : [];

        return $data;
    }

    // ─── Normalisation ────────────────────────────────────────────────

    /**
     * Applies friendly aliases so admins can paste data in the shape the
     * public API returns, too. Returns [item, messages].
     */
    private function normalize(array $raw): array
    {
        $messages = [];
        $item = $raw;

        $aliases = [
            'name' => 'name_en',
            'website' => 'official_website',
            'distance_from_addis' => 'distance_from_aa_km',
            'type' => 'institution_type',
            'social_media_handles' => 'social_media',
            'travel' => 'travel_route',
        ];
        foreach ($aliases as $alias => $field) {
            if (array_key_exists($alias, $item) && ! array_key_exists($field, $item)) {
                $item[$field] = $item[$alias];
            }
            unset($item[$alias]);
        }

        // "student_life": {...} as returned by the public API.
        if (isset($item['student_life']) && is_array($item['student_life'])) {
            $map = [
                'cost_of_living' => 'cost_of_living_index',
                'cafeteria' => 'cafe_quality_info',
                'environment' => 'weather_description',
                'weather' => 'weather_description',
                'utilities' => 'utilities_status',
                'restroom' => 'restroom_condition',
                'notes' => 'general_notes',
            ];
            foreach ($map as $from => $to) {
                if (array_key_exists($from, $item['student_life']) && ! array_key_exists($to, $item)) {
                    $item[$to] = $item['student_life'][$from];
                }
            }
        }
        unset($item['student_life']);

        foreach (['name_en', 'name_am', 'slug', 'short_name', 'city', 'region'] as $f) {
            if (isset($item[$f]) && is_string($item[$f])) {
                $item[$f] = trim($item[$f]);
            }
        }
        if (isset($item['slug']) && is_string($item['slug'])) {
            $item['slug'] = Str::slug($item['slug']);
        }
        if (isset($item['institution_type']) && is_string($item['institution_type'])) {
            $item['institution_type'] = ucfirst(strtolower(trim($item['institution_type'])));
        }
        if (isset($item['cost_of_living_index']) && is_string($item['cost_of_living_index'])) {
            $item['cost_of_living_index'] = ucfirst(strtolower(trim($item['cost_of_living_index'])));
        }

        // Social media: list of {platform, url} or an object {"telegram": "url"}.
        if (array_key_exists('social_media', $item)) {
            $social = $item['social_media'] ?? [];
            if (is_array($social) && ! array_is_list($social)) {
                $social = collect($social)->map(fn ($url, $platform) => ['platform' => $platform, 'url' => $url])->values()->all();
            }
            $clean = [];
            foreach ((array) $social as $i => $row) {
                if (! is_array($row)) {
                    $messages[] = "social_media #".($i + 1)." must be an object like {\"platform\": \"Telegram\", \"url\": \"https://t.me/...\"}.";
                    continue;
                }
                $platform = strtolower(trim((string) ($row['platform'] ?? $row['platform_name'] ?? '')));
                $url = $row['url'] ?? $row['handle_url'] ?? null;
                if ($url === null || $url === '') {
                    continue;
                }
                if ($platform === 'website') {
                    $item['official_website'] ??= $url;
                    continue;
                }
                if (! isset(self::SOCIAL_PLATFORMS[$platform])) {
                    $messages[] = "social_media: \"{$platform}\" is not supported. Use one of: Telegram, Facebook, TikTok, YouTube, X.";
                    continue;
                }
                $clean[] = ['platform' => self::SOCIAL_PLATFORMS[$platform], 'url' => $url];
            }
            $item['social_media'] = $clean;
        }

        if (array_key_exists('campuses', $item) && is_array($item['campuses'])) {
            $item['campuses'] = array_map(function ($c) {
                if (! is_array($c)) {
                    return $c;
                }
                if (! isset($c['name']) && isset($c['campus_name'])) {
                    $c['name'] = $c['campus_name'];
                }
                unset($c['campus_name']);
                if (isset($c['name']) && is_string($c['name'])) {
                    $c['name'] = trim($c['name']);
                }

                return $c;
            }, $item['campuses']);
        }

        if (isset($item['travel_route']) && is_array($item['travel_route'])) {
            $r = $item['travel_route'];
            foreach (['travel_time' => 'estimated_duration', 'transportation_types' => 'primary_transport'] as $from => $to) {
                if (array_key_exists($from, $r) && ! array_key_exists($to, $r)) {
                    $r[$to] = $r[$from];
                }
                unset($r[$from]);
            }
            if (isset($r['primary_transport']) && is_string($r['primary_transport'])) {
                $r['primary_transport'] = ucfirst(strtolower(trim($r['primary_transport'])));
            }
            if (isset($r['major_transit_cities']) && is_string($r['major_transit_cities'])) {
                $r['major_transit_cities'] = array_values(array_filter(array_map('trim', explode(',', $r['major_transit_cities']))));
            }
            $item['travel_route'] = $r;
        }

        if (array_key_exists('programs', $item) && is_array($item['programs'])) {
            $item['programs'] = array_map(function ($p) {
                if (is_string($p)) {
                    $p = ['name' => $p];
                }
                if (! is_array($p)) {
                    return $p;
                }
                if (isset($p['name']) && is_string($p['name'])) {
                    $p['name'] = trim($p['name']);
                }
                foreach (['faculty' => 'college', 'school' => 'college', 'level' => 'degree_level', 'duration' => 'duration_years', 'modes' => 'study_modes'] as $from => $to) {
                    if (array_key_exists($from, $p) && ! array_key_exists($to, $p)) {
                        $p[$to] = $p[$from];
                    }
                    unset($p[$from]);
                }
                $level = strtolower(trim((string) ($p['degree_level'] ?? 'Bachelor')));
                $level = str_replace(['.', ' degree'], '', $level);
                $p['degree_level'] = self::DEGREE_ALIASES[$level] ?? ucfirst($level);
                if (isset($p['study_modes'])) {
                    $modes = is_string($p['study_modes']) ? explode(',', $p['study_modes']) : (array) $p['study_modes'];
                    $p['study_modes'] = array_values(array_unique(array_filter(array_map(
                        fn ($m) => is_string($m) ? ucfirst(strtolower(trim($m))) : $m,
                        $modes
                    ))));
                }

                return $p;
            }, $item['programs']);
        }

        return [$item, $messages];
    }

    private function validate(array $item): array
    {
        $isUpdate = isset($item['id']) || isset($item['slug']);

        $rules = [
            'id' => 'nullable|integer',
            'slug' => 'nullable|string|max:255|regex:/^[a-z0-9-]+$/',
            'name_en' => ($isUpdate ? 'sometimes|' : 'required|').'string|max:255',
            'name_am' => 'nullable|string|max:255',
            'short_name' => 'nullable|string|max:100',
            'institution_type' => 'nullable|in:Public,Private',
            'generation' => 'nullable|integer|between:1,4',
            'distance_from_aa_km' => 'nullable|numeric|min:0',
            'established_year' => 'nullable|integer|min:1800|max:2100',
            'is_published' => 'nullable|boolean',
            'logo' => 'nullable|string|max:2048',
            'cover_image' => 'nullable|string|max:2048',
            'city' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'phone_alternative' => 'nullable|string|max:50',
            'official_website' => 'nullable|url|max:255',
            'description' => 'nullable|string|max:10000',
            'history' => 'nullable|string|max:10000',
            'mission' => 'nullable|string|max:10000',
            'vision' => 'nullable|string|max:10000',
            'weather_description' => 'nullable|string|max:5000',
            'cafe_quality_info' => 'nullable|string|max:5000',
            'restroom_condition' => 'nullable|string|max:5000',
            'utilities_status' => 'nullable|string|max:5000',
            'cost_of_living_index' => 'nullable|in:Low,Medium,High',
            'general_notes' => 'nullable|string|max:5000',

            'campuses' => 'nullable|array|max:50',
            'campuses.*' => 'array',
            'campuses.*.name' => 'required|string|max:255|distinct:ignore_case',
            'campuses.*.city' => 'nullable|string|max:255',
            'campuses.*.address' => 'nullable|string|max:500',
            'campuses.*.latitude' => 'nullable|numeric|between:-90,90',
            'campuses.*.longitude' => 'nullable|numeric|between:-180,180',
            'campuses.*.description' => 'nullable|string|max:5000',
            'campuses.*.departments_summary' => 'nullable|string|max:5000',
            'campuses.*.facilities' => 'nullable|string|max:5000',
            'campuses.*.map_url' => 'nullable|url|max:1000',

            'travel_route' => 'nullable|array',
            'travel_route.primary_transport' => 'nullable|in:'.implode(',', self::TRANSPORTS),
            'travel_route.aa_departure_terminal' => 'nullable|string|max:255',
            'travel_route.major_transit_cities' => 'nullable|array',
            'travel_route.major_transit_cities.*' => 'string|max:100',
            'travel_route.estimated_duration' => 'nullable|string|max:255',
            'travel_route.estimated_cost' => 'nullable|numeric|min:0',
            'travel_route.travel_tips' => 'nullable|string|max:5000',

            'social_media' => 'nullable|array|max:10',
            'social_media.*.url' => 'required|url|max:500',

            'programs' => 'nullable|array|max:500',
            'programs.*' => 'array',
            'programs.*.name' => 'required|string|max:255',
            'programs.*.college' => 'nullable|string|max:255',
            'programs.*.degree_level' => 'required|in:'.implode(',', UniversityProgram::DEGREE_LEVELS),
            'programs.*.study_modes' => 'nullable|array',
            'programs.*.study_modes.*' => 'in:'.implode(',', UniversityProgram::STUDY_MODES),
            'programs.*.duration_years' => 'nullable|numeric|min:0.5|max:12',
            'programs.*.campus' => 'nullable|string|max:255',
            'programs.*.description' => 'nullable|string|max:5000',
            'programs.*.admission_requirements' => 'nullable|string|max:5000',
            'programs.*.is_active' => 'nullable|boolean',
        ];

        $validator = Validator::make($item, $rules, [
            'programs.*.degree_level.in' => ':attribute must be one of '.implode(', ', UniversityProgram::DEGREE_LEVELS).'.',
            'programs.*.study_modes.*.in' => 'study_modes must be any of '.implode(', ', UniversityProgram::STUDY_MODES).'.',
            'travel_route.primary_transport.in' => 'travel_route.primary_transport must be Bus, Flight or Both.',
        ]);

        $messages = $validator->errors()->all();

        // Same program twice (name + level) would be ambiguous on re-import.
        $keys = [];
        foreach ((array) ($item['programs'] ?? []) as $i => $p) {
            if (! is_array($p) || ! isset($p['name'])) {
                continue;
            }
            $k = $this->programKey($p['name'], $p['degree_level'] ?? '');
            if (isset($keys[$k])) {
                $messages[] = "programs: \"{$p['name']}\" ({$p['degree_level']}) is listed twice.";
            }
            $keys[$k] = true;
        }

        // A program's campus must be one of this university's campuses.
        $campusNames = $this->campusNamesFor($item);
        foreach ((array) ($item['programs'] ?? []) as $p) {
            if (is_array($p) && ! empty($p['campus']) && $campusNames !== null
                && ! in_array(Str::lower($p['campus']), $campusNames, true)) {
                $messages[] = "programs: campus \"{$p['campus']}\" for \"".($p['name'] ?? '?').'" is not in this university\'s campuses list.';
            }
        }

        return $messages;
    }

    /** Lowercased campus names the item will have after import, or null if unknown. */
    private function campusNamesFor(array $item): ?array
    {
        if (array_key_exists('campuses', $item) && is_array($item['campuses'])) {
            return collect($item['campuses'])->pluck('name')->filter()->map(fn ($n) => Str::lower($n))->all();
        }
        $existing = $this->findExisting($item);

        return $existing
            ? $existing->campuses()->pluck('campus_name')->map(fn ($n) => Str::lower($n))->all()
            : [];
    }

    private function findExisting(array $item): ?University
    {
        if (! empty($item['id']) && is_numeric($item['id'])) {
            return University::find((int) $item['id']);
        }
        if (! empty($item['slug']) && is_string($item['slug'])) {
            if ($u = University::where('slug', $item['slug'])->first()) {
                return $u;
            }
        }
        if (! empty($item['name_en']) && is_string($item['name_en'])) {
            return University::where('name_en', $item['name_en'])->first();
        }

        return null;
    }

    private function checkIdentity(array $item, ?University $existing): array
    {
        $messages = [];

        if (! empty($item['id']) && ! $existing) {
            $messages[] = "No university with id {$item['id']}.";
        }
        if (! $existing && empty($item['name_en'])) {
            $messages[] = 'name_en is required to create a new university (no match for slug "'.($item['slug'] ?? '').'").';
        }
        if (! $existing && ! empty($item['slug'])
            && University::withTrashed()->where('slug', $item['slug'])->exists()) {
            $messages[] = "The slug \"{$item['slug']}\" belongs to a deleted university. Restore it first or use another slug.";
        }

        foreach (['name_en', 'name_am'] as $field) {
            if (empty($item[$field]) || ! is_string($item[$field])) {
                continue;
            }
            $clash = University::where($field, $item[$field])
                ->when($existing, fn ($q) => $q->where('id', '!=', $existing->id))
                ->exists();
            if ($clash) {
                $messages[] = "Another university already uses {$field} \"{$item[$field]}\".";
            }
        }

        return $messages;
    }

    // ─── Writing ──────────────────────────────────────────────────────

    private function write(int $index, array $item, ?University $existing): array
    {
        $warnings = [];
        $attributes = Arr::only($item, self::UNIVERSITY_FIELDS);

        if ($existing) {
            if (! empty($item['slug']) && $existing->slug && $item['slug'] !== $existing->slug && empty($item['id'])) {
                $warnings[] = "Kept the existing slug \"{$existing->slug}\" (matched by name). Changing a slug breaks its public URL.";
            } elseif (! empty($item['slug']) && ! empty($item['id'])) {
                $attributes['slug'] = $item['slug'];
            }
            $existing->fill($attributes)->save();
            $university = $existing;
            $action = 'updated';
        } else {
            if (! empty($item['slug'])) {
                $attributes['slug'] = $item['slug'];
            }
            $university = University::create($attributes);
            $action = 'created';
        }

        $sections = [];

        if (array_key_exists('campuses', $item)) {
            $sections['campuses'] = $this->syncCampuses($university, (array) ($item['campuses'] ?? []));
        }
        if (array_key_exists('travel_route', $item)) {
            $sections['travel_route'] = $this->syncTravelRoute($university, $item['travel_route']);
        }
        if (array_key_exists('social_media', $item)) {
            $sections['social_media'] = $this->syncSocial($university, (array) ($item['social_media'] ?? []));
        }
        if (array_key_exists('programs', $item)) {
            $sections['programs'] = $this->syncPrograms($university, (array) ($item['programs'] ?? []));
        }

        return [
            'index' => $index,
            'action' => $action,
            'university' => [
                'id' => $university->id,
                'slug' => $university->slug,
                'name' => $university->name_en,
            ],
            'fields_updated' => array_keys($attributes),
            'sections' => $sections,
            'warnings' => $warnings,
        ];
    }

    private function syncCampuses(University $university, array $rows): array
    {
        $current = $university->campuses()->get()->keyBy(fn (Campus $c) => Str::lower($c->campus_name));
        $kept = [];
        $created = 0;
        $updated = 0;

        foreach (array_values($rows) as $order => $row) {
            $key = Str::lower($row['name']);
            $values = array_merge(
                Arr::only($row, ['city', 'address', 'latitude', 'longitude', 'description', 'departments_summary', 'facilities', 'map_url']),
                ['campus_name' => $row['name'], 'sort_order' => $order]
            );
            // Old schema: campuses.city is NOT NULL.
            $values['city'] = $values['city'] ?? $university->city ?? '';

            if ($campus = $current->get($key)) {
                $campus->fill($values)->save();
                $updated++;
            } else {
                $campus = $university->campuses()->create($values);
                $created++;
            }
            $kept[] = $campus->id;
        }

        $removed = $university->campuses()->whereNotIn('id', $kept)->get();
        foreach ($removed as $campus) {
            if (Schema::hasTable('university_programs')) {
                UniversityProgram::where('campus_id', $campus->id)->update(['campus_id' => null]);
            }
            $campus->delete();
        }

        return ['created' => $created, 'updated' => $updated, 'removed' => $removed->count()];
    }

    private function syncTravelRoute(University $university, ?array $row): array
    {
        $route = TravelRoute::where('university_id', $university->id)->first();

        if (! $row) {
            if ($route) {
                $route->delete();
            }

            return ['removed' => (bool) $route];
        }

        $values = Arr::only($row, ['primary_transport', 'aa_departure_terminal', 'major_transit_cities', 'estimated_duration', 'estimated_cost', 'travel_tips']);
        // Old schema: primary_transport is a NOT NULL enum.
        $values['primary_transport'] = $values['primary_transport'] ?? $route?->primary_transport ?? 'Bus';

        if ($route) {
            $route->fill($values)->save();

            return ['updated' => true];
        }

        TravelRoute::create($values + ['university_id' => $university->id]);

        return ['created' => true];
    }

    private function syncSocial(University $university, array $rows): array
    {
        $removed = SocialMediaHandle::where('university_id', $university->id)->forceDelete();

        foreach ($rows as $row) {
            SocialMediaHandle::create([
                'university_id' => $university->id,
                'platform_name' => $row['platform'],
                'handle_url' => $row['url'],
            ]);
        }

        return ['saved' => count($rows), 'replaced' => $removed];
    }

    public function syncPrograms(University $university, array $rows): array
    {
        $campusIds = $university->campuses()->get()
            ->mapWithKeys(fn (Campus $c) => [Str::lower($c->campus_name) => $c->id]);

        $current = UniversityProgram::where('university_id', $university->id)->get()
            ->keyBy(fn (UniversityProgram $p) => $this->programKey($p->name, $p->degree_level));

        $kept = [];
        $created = 0;
        $updated = 0;

        foreach (array_values($rows) as $order => $row) {
            $values = [
                'name' => $row['name'],
                'degree_level' => $row['degree_level'] ?? 'Bachelor',
                'college' => $row['college'] ?? null,
                'study_modes' => $row['study_modes'] ?? null,
                'duration_years' => $row['duration_years'] ?? null,
                'description' => $row['description'] ?? null,
                'admission_requirements' => $row['admission_requirements'] ?? null,
                'is_active' => array_key_exists('is_active', $row) && $row['is_active'] !== null ? (bool) $row['is_active'] : true,
                'campus_id' => ! empty($row['campus']) ? ($campusIds[Str::lower($row['campus'])] ?? null) : null,
                'sort_order' => $order,
            ];

            $key = $this->programKey($values['name'], $values['degree_level']);
            if ($program = $current->get($key)) {
                $program->fill($values)->save();
                $updated++;
            } else {
                $program = UniversityProgram::create($values + ['university_id' => $university->id]);
                $created++;
            }
            $kept[] = $program->id;
        }

        $removed = UniversityProgram::where('university_id', $university->id)->whereNotIn('id', $kept)->delete();

        return ['created' => $created, 'updated' => $updated, 'removed' => $removed];
    }

    // ─── Helpers ──────────────────────────────────────────────────────

    /** Validates and normalises a programs list on its own (CMS programs editor). */
    public function prepareProgramsOnly(University $university, array $programs): array
    {
        [$item, $messages] = $this->normalize(['id' => $university->id, 'programs' => $programs]);
        $messages = array_merge($messages, $this->validate($item));

        return [$item['programs'] ?? [], $messages];
    }

    private function programKey(string $name, string $level): string
    {
        return Str::lower(trim($name)).'|'.Str::lower($level);
    }

    private function plain(mixed $value): mixed
    {
        if (is_string($value) && is_numeric($value) && str_contains($value, '.')) {
            return (float) $value;
        }

        return $value;
    }

    private function failure(array $errors, bool $dryRun): array
    {
        return [
            'ok' => false,
            'dry_run' => $dryRun,
            'summary' => ['total' => 0, 'created' => 0, 'updated' => 0],
            'results' => [],
            'errors' => $errors,
        ];
    }
}
