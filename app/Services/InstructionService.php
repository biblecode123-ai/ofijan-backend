<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\Question;
use App\Models\Instruction;
use Illuminate\Support\Collection;

class InstructionService
{
    /**
     * Get all merged instructions for a specific question within a context.
     *
     * @param Question $question
     * @param Exam|null $exam
     * @return Collection
     */
    public function getMergedInstructions(Question $question, Exam $exam = null): Collection
    {
        $instructions = collect();

        // 1. Global Instructions
        $instructions = $instructions->merge(
            Instruction::where('type', 'global')->where('is_active', true)->orderBy('order_index')->get()
        );

        // 2. Exam Instructions
        if ($exam) {
            $instructions = $instructions->merge(
                $exam->instructions()->where('is_active', true)->orderBy('order_index')->get()
            );
        }

        // 3. Passage Instructions
        if ($question->passage) {
            $instructions = $instructions->merge(
                $question->passage->instructions()->where('is_active', true)->orderBy('order_index')->get()
            );
        }

        // 4. Group Instructions
        if ($question->group) {
            $instructions = $instructions->merge(
                $question->group->instructions()->where('is_active', true)->orderBy('order_index')->get()
            );
        }

        // 5. Question Instructions
        $instructions = $instructions->merge(
            $question->instructions()->where('is_active', true)->orderBy('order_index')->get()
        );

        return $instructions->map(function ($instruction) {
            return [
                'id' => $instruction->id,
                'content' => self::cleanText($instruction->content),
                'type' => $instruction->type,
                'order_index' => $instruction->order_index,
            ];
        });
    }

    /**
     * Remove repeated sentences from an instruction string.
     */
    public static function cleanText(?string $text): string
    {
        $raw = trim((string) $text);
        if ($raw === '') {
            return '';
        }

        if (! preg_match('/<[a-z][\s\S]*>/i', $raw)) {
            return implode("\n", self::uniqueSentencesFromLines($raw));
        }

        $seen = [];
        $blocks = [];
        if (preg_match_all('/<(p|div|li|h[1-6]|blockquote|tr)\b([^>]*)>([\s\S]*?)<\/\1>/i', $raw, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $inner = $match[3] ?? '';
                $plain = self::plainText($inner);
                $fresh = [];
                foreach (self::splitSentences($plain) as $sentence) {
                    $key = self::sentenceKey($sentence);
                    if ($key === '' || isset($seen[$key])) {
                        continue;
                    }
                    $seen[$key] = true;
                    $fresh[] = $sentence;
                }
                if ($fresh === []) {
                    continue;
                }
                $cleaned = implode(' ', $fresh);
                if ($cleaned !== $plain) {
                    $blocks[] = '<' . $match[1] . ($match[2] ?? '') . '>' . htmlspecialchars($cleaned, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</' . $match[1] . '>';
                } else {
                    $blocks[] = $match[0];
                }
            }

            return implode("\n", $blocks);
        }

        $lines = self::uniqueSentencesFromLines(self::plainText($raw));

        return implode("\n", array_map(
            fn ($line) => '<p>' . htmlspecialchars($line, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</p>',
            $lines
        ));
    }

    private static function plainText(string $value): string
    {
        $withoutBr = preg_replace('/<br\s*\/?>/i', ' ', $value);
        $decoded = html_entity_decode(strip_tags((string) $withoutBr), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace('/\s+/u', ' ', $decoded));
    }

    private static function splitSentences(string $value): array
    {
        $clean = trim((string) preg_replace('/\s+/u', ' ', $value));
        if ($clean === '') {
            return [];
        }
        $parts = preg_split('/(?<=[.!?])\s+(?=[A-Z0-9"\'(])/u', $clean);

        return array_values(array_filter(array_map('trim', $parts ?: []), fn ($part) => $part !== ''));
    }

    private static function sentenceKey(string $sentence): string
    {
        $key = mb_strtolower(trim($sentence));
        $key = str_replace(['’', '‘'], "'", $key);

        return trim((string) preg_replace('/\s+([,.;:!?])/', '$1', $key));
    }

    private static function uniqueSentencesFromLines(string $text): array
    {
        $seen = [];
        $out = [];
        foreach (preg_split('/\R+/u', $text) ?: [] as $line) {
            foreach (self::splitSentences($line) as $sentence) {
                $key = self::sentenceKey($sentence);
                if ($key === '' || isset($seen[$key])) {
                    continue;
                }
                $seen[$key] = true;
                $out[] = $sentence;
            }
        }

        return $out;
    }

    /**
     * General instructions for the whole exam: global + exam rows, one copy.
     */
    public function getGeneralInstructions(Exam $exam): string
    {
        $sets = $this->getExamInstructions($exam);
        $seen = [];
        $out = [];

        $contents = collect($sets['global'] ?? [])
            ->merge($sets['exam'] ?? [])
            ->pluck('content')
            ->filter()
            ->map(fn ($content) => self::cleanText($content));

        foreach ($contents as $cleaned) {
            foreach (preg_split('/\R+/u', $cleaned) ?: [] as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }
                $key = self::sentenceKey(self::plainText($line));
                if ($key === '' || isset($seen[$key])) {
                    continue;
                }
                $seen[$key] = true;
                $out[] = $line;
            }
        }

        return implode("\n", $out);
    }

    /**
     * Get instructions for an entire exam, grouped by relevance.
     * This can be used for pre-fetching instructions.
     */
    public function getExamInstructions(Exam $exam): array
    {
        $global = Instruction::where('type', 'global')->where('is_active', true)->orderBy('order_index')->get();
        $examInstructions = $exam->instructions()->where('is_active', true)->orderBy('order_index')->get();
        
        return [
            'global' => $global,
            'exam' => $examInstructions,
        ];
    }
}
