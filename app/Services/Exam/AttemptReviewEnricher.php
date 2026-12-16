<?php

namespace App\Services\Exam;

use App\Models\ExamAttempt;
use App\Models\QuestionRevision;
use App\Models\User;
use App\Services\Question\QuestionMappingService;
use App\Services\Question\QuestionRevisionService;
use App\Services\ShortNote\ShortNoteFinder;
use App\Services\ShortNote\ShortNoteWorkflowService;
use Illuminate\Support\Collection;

/**
 * Extra, student-safe detail for the review of a finished attempt:
 *
 * - answered_version: the question as the student saw it, when it has been
 *   edited since (text, options, explanation from the saved revision);
 * - places: every approved curriculum place of the question, named, the
 *   main one first, so a question filed under two topics reads clearly;
 * - related_notes: published short notes this student may open that cover
 *   one of those places, closest first.
 *
 * Nothing here exposes unapproved mappings, AI confidence, review notes or
 * revision history beyond the one version the student answered.
 */
class AttemptReviewEnricher
{
    public function __construct(
        private QuestionMappingService $mappings,
        private QuestionRevisionService $revisions,
        private ShortNoteFinder $finder,
        private ShortNoteWorkflowService $notes,
    ) {
    }

    /**
     * Keep only the exam_questions rows a capped attempt was allowed to see
     * (a non-Premium student on a Premium exam). Uncapped attempts keep all.
     */
    public static function onlyAllowed(ExamAttempt $attempt, Collection $examQuestions): Collection
    {
        $allowed = $attempt->access_question_ids;
        if (empty($allowed) || ! is_array($allowed)) {
            return $examQuestions;
        }
        $allowed = array_flip(array_map('intval', $allowed));

        return $examQuestions->filter(fn ($q) => isset($allowed[(int) $q->question_id]))->values();
    }

    /**
     * @param  array<int>  $questionIds
     * @param  Collection  $answers  StudentAnswer rows keyed by question_id
     * @return array<int, array{answered_version: ?array, places: array, related_notes: array}>
     */
    public function enrich(array $questionIds, Collection $answers, ?User $viewer, int $notesPerQuestion = 3): array
    {
        $questionIds = array_values(array_unique(array_map('intval', $questionIds)));
        if (! $questionIds) {
            return [];
        }

        $places = $this->mappings->locationsForQuestions($questionIds);
        $named = [];
        $flat = [];
        foreach ($places as $qid => $rows) {
            foreach ($rows as $i => $row) {
                $flat[] = $row + ['_q' => $qid, '_i' => $i];
            }
        }
        foreach ($this->notes->withNames($flat) as $row) {
            $named[$row['_q']][$row['_i']] = [
                'role' => $row['role'],
                'course_id' => $row['course_id'],
                'course_name' => $row['course_name'],
                'chapter_id' => $row['chapter_id'],
                'chapter_name' => $row['chapter_name'],
                'topic_id' => $row['topic_id'],
                'topic_name' => $row['topic_name'],
                'sub_topic_id' => $row['sub_topic_id'],
                'sub_topic_name' => $row['sub_topic_name'],
                'label' => $row['label'],
            ];
        }

        $notes = [];
        try {
            $notes = $this->finder->forPlaceSets($places, $viewer, $notesPerQuestion);
        } catch (\Throwable $e) {
            report($e); // notes are a help, never a reason to fail the review
        }

        $versions = $this->answeredVersions($questionIds, $answers);

        $out = [];
        foreach ($questionIds as $qid) {
            $out[$qid] = [
                'answered_version' => $versions[$qid] ?? null,
                'places' => array_values($named[$qid] ?? []),
                'related_notes' => array_map(fn ($n) => [
                    'id' => $n['id'],
                    'title' => $n['title'],
                    'description' => $n['description'],
                    'match_level' => $n['match_level'],
                ], $notes[$qid] ?? []),
            ];
        }

        return $out;
    }

    /**
     * For each answered question whose content has changed since the answer
     * was given, the version that was answered. Unchanged questions get none,
     * so the caller keeps showing the live content.
     */
    private function answeredVersions(array $questionIds, Collection $answers): array
    {
        if (! $this->revisions->available()) {
            return [];
        }

        $stored = [];
        $legacy = [];
        foreach ($questionIds as $qid) {
            $answer = $answers->get($qid);
            if (! $answer) {
                continue;
            }
            $rid = $answer->question_revision_id ?? null;
            if ($rid) {
                $stored[$qid] = (int) $rid;
            } else {
                $legacy[] = $qid;
            }
        }
        if (! $stored && ! $legacy) {
            return [];
        }

        $byQuestion = [];
        if ($stored) {
            foreach (QuestionRevision::whereIn('id', array_values($stored))->get() as $rev) {
                $byQuestion[(int) $rev->question_id] = $rev;
            }
        }
        if ($legacy) {
            // Answers saved before revisions existed: their version is the
            // question's first saved ("original") revision, if it has one.
            $firsts = QuestionRevision::whereIn('question_id', $legacy)->orderBy('revision_number')->get()
                ->groupBy('question_id')->map->first();
            foreach ($firsts as $qid => $rev) {
                $byQuestion[(int) $qid] = $rev;
            }
        }
        if (! $byQuestion) {
            return [];
        }

        $current = \App\Models\Question::whereIn('id', array_keys($byQuestion))->get()->keyBy('id');

        $out = [];
        foreach ($byQuestion as $qid => $rev) {
            $snap = $rev->snapshot;
            $question = $current->get($qid);
            if (! is_array($snap) || ! $question) {
                continue;
            }
            $now = $this->revisions->snapshot($question);
            if (QuestionRevisionService::contentHash($snap) === QuestionRevisionService::contentHash($now)) {
                continue;
            }
            $out[$qid] = [
                'revision_number' => (int) $rev->revision_number,
                'changed_since_answered' => true,
                'question_text' => $snap['question_text'] ?? null,
                'question_image' => $snap['question_image'] ?? null,
                'explanation' => $snap['explanation'] ?? null,
                'options' => array_map(fn ($o) => [
                    'id' => (int) ($o['id'] ?? 0),
                    'label' => $o['label'] ?? null,
                    'text' => $o['text'] ?? null,
                    'is_correct' => (bool) ($o['is_correct'] ?? false),
                ], is_array($snap['options'] ?? null) ? $snap['options'] : []),
            ];
        }

        return $out;
    }
}
