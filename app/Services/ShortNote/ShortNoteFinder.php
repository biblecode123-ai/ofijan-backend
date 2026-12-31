<?php

namespace App\Services\ShortNote;

use App\Models\StudyMaterial;
use App\Models\StudyMaterialPlace;
use App\Models\User;
use App\Services\EntitlementService;
use App\Services\ShortNoteProtectionService;
use Illuminate\Support\Facades\Schema;

/**
 * Finds the published short notes that cover curriculum places, for exam
 * review and learning recommendations.
 *
 * A note covers a place when the note's deepest level matches: a topic note
 * covers every subtopic of that topic, a subtopic note covers only that
 * subtopic. Only notes the student may open are returned (published, active,
 * their department or none, and their plan).
 */
class ShortNoteFinder
{
    public const LEVELS = ['sub_topic_id' => 4, 'topic_id' => 3, 'chapter_id' => 2, 'course_id' => 1];
    public const LEVEL_NAMES = [4 => 'subtopic', 3 => 'topic', 2 => 'chapter', 1 => 'course'];

    /**
     * @param array<string|int, array<int, array>> $placeSets key => places of one question (course_id, chapter_id, topic_id, sub_topic_id)
     * @return array<string|int, array<int, array>> key => notes, closest first
     */
    public function forPlaceSets(array $placeSets, ?User $user, int $perKey = 3): array
    {
        $ids = ['course_id' => [], 'chapter_id' => [], 'topic_id' => [], 'sub_topic_id' => []];
        foreach ($placeSets as $places) {
            foreach ($places as $p) {
                foreach ($ids as $k => $_) {
                    if (! empty($p[$k])) {
                        $ids[$k][(int) $p[$k]] = true;
                    }
                }
            }
        }
        $ids = array_map('array_keys', $ids);
        if (! array_filter($ids)) {
            return array_map(fn () => [], $placeSets);
        }

        $notes = $this->candidates($ids, $user);
        $notePlaces = $this->notePlaces($notes);

        $out = [];
        foreach ($placeSets as $key => $places) {
            $matches = [];
            foreach ($notes as $note) {
                $best = 0;
                $matchedPlace = null;
                foreach ($notePlaces[$note->id] ?? [] as $np) {
                    foreach ($places as $qp) {
                        $level = $this->covers($np, $qp);
                        if ($level > $best) {
                            $best = $level;
                            $matchedPlace = $np;
                        }
                    }
                }
                if ($best > 0) {
                    $matches[] = [
                        'id' => (int) $note->id,
                        'title' => $note->title,
                        'description' => $note->description,
                        'match_level' => self::LEVEL_NAMES[$best],
                        'match_rank' => $best,
                        'course_id' => $matchedPlace['course_id'] ?? null,
                        'chapter_id' => $matchedPlace['chapter_id'] ?? null,
                        'topic_id' => $matchedPlace['topic_id'] ?? null,
                        'sub_topic_id' => $matchedPlace['sub_topic_id'] ?? null,
                    ];
                }
            }
            usort($matches, fn ($a, $b) => [$b['match_rank'], $a['id']] <=> [$a['match_rank'], $b['id']]);
            $out[$key] = array_slice($matches, 0, $perKey);
        }

        return $out;
    }

    /** Level (1–4) at which a note place covers a question place, or 0. */
    private function covers(array $note, array $question): int
    {
        foreach (self::LEVELS as $field => $level) {
            if (! empty($note[$field])) {
                return (int) ($question[$field] ?? 0) === (int) $note[$field] ? $level : 0;
            }
        }

        return 0;
    }

    private function candidates(array $ids, ?User $user)
    {
        $hasPlaces = Schema::hasTable('study_material_places');
        $exact = function ($q, string $prefix = '') use ($ids) {
            $q->where(function ($w) use ($ids, $prefix) {
                if ($ids['sub_topic_id']) {
                    $w->orWhereIn($prefix . 'sub_topic_id', $ids['sub_topic_id']);
                }
                if ($ids['topic_id']) {
                    $w->orWhere(fn ($x) => $x->whereIn($prefix . 'topic_id', $ids['topic_id'])->whereNull($prefix . 'sub_topic_id'));
                }
                if ($ids['chapter_id']) {
                    $w->orWhere(fn ($x) => $x->whereIn($prefix . 'chapter_id', $ids['chapter_id'])->whereNull($prefix . 'topic_id'));
                }
                if ($ids['course_id']) {
                    $w->orWhere(fn ($x) => $x->whereIn($prefix . 'course_id', $ids['course_id'])->whereNull($prefix . 'chapter_id'));
                }
            });
        };

        $query = StudyMaterial::query()
            ->where('type', 'short_note')
            ->where('is_active', true)
            ->where(fn ($q) => $q->where('status', 'published')->orWhereNull('status'))
            ->where(function ($q) use ($exact, $hasPlaces) {
                $exact($q);
                if ($hasPlaces) {
                    $q->orWhereIn('id', function ($sub) use ($exact) {
                        $sub->select('study_material_id')->from('study_material_places');
                        $exact($sub);
                    });
                }
            });

        if (! EntitlementService::isStaff($user)) {
            $departmentId = $user?->department_id;
            $query->where(fn ($q) => $departmentId ? $q->whereNull('department_id')->orWhere('department_id', $departmentId) : $q->whereNull('department_id'));
        }

        return $query->orderBy('id')->limit(500)->get()
            ->filter(fn ($note) => ShortNoteProtectionService::authorize($user, $note) === null)
            ->values();
    }

    private function notePlaces($notes): array
    {
        $out = [];
        if ($notes->isEmpty()) {
            return $out;
        }
        if (Schema::hasTable('study_material_places')) {
            foreach (StudyMaterialPlace::whereIn('study_material_id', $notes->pluck('id'))->get() as $p) {
                $out[$p->study_material_id][] = $p->only(['course_id', 'chapter_id', 'topic_id', 'sub_topic_id']);
            }
        }
        foreach ($notes as $note) {
            if (empty($out[$note->id]) && ($note->course_id || $note->chapter_id || $note->topic_id || $note->sub_topic_id)) {
                $out[$note->id][] = $note->only(['course_id', 'chapter_id', 'topic_id', 'sub_topic_id']);
            }
        }

        return $out;
    }
}
