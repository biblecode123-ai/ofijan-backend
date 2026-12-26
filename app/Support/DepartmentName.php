<?php

namespace App\Support;

/**
 * Normalises department names so new entries (CMS, API or imports) are
 * consistent and stored without the misspellings that used to leak into
 * public slugs.
 *
 * Rules:
 *  - trim and collapse repeated spaces;
 *  - fix the known misspellings seen in department data;
 *  - title-case each word ("and", "of", "in", ... stay lower case inside a
 *    name; acronyms such as BSc, IT, MBA and GIS keep their spelling).
 */
class DepartmentName
{
    /** Lower-case word => corrected word. */
    private const WORD_FIXES = [
        'enviromental' => 'Environmental',
        'managment' => 'Management',
        'managemnt' => 'Management',
        'egineering' => 'Engineering',
        'engeneering' => 'Engineering',
        'developemnt' => 'Development',
        'developmnet' => 'Development',
        'agribussiness' => 'Agribusiness',
        'accouting' => 'Accounting',
        'psycology' => 'Psychology',
        'labratory' => 'Laboratory',
        'technolgy' => 'Technology',
        'studenmts' => 'Students',
    ];

    /** Words that stay lower case inside a name, except at the start. */
    private const SMALL_WORDS = ['and', 'of', 'in', 'for', 'on', 'to', 'the', 'at', 'by', 'with'];

    /** Tokens whose exact spelling is kept. */
    private const ACRONYMS = ['IT', 'MIS', 'GIS', 'ICT', 'AI', 'BSc', 'MSc', 'MBA', 'PhD', 'LLB', 'TVET'];

    public static function normalize(?string $name): ?string
    {
        if ($name === null) {
            return null;
        }

        $value = trim((string) preg_replace('/\s+/u', ' ', $name));
        if ($value === '') {
            return $value;
        }

        $words = explode(' ', $value);
        $out = [];

        foreach ($words as $index => $word) {
            $lower = mb_strtolower($word, 'UTF-8');

            if (isset(self::WORD_FIXES[$lower])) {
                $fixed = self::WORD_FIXES[$lower];
                $out[] = ($index > 0 && in_array(mb_strtolower($fixed, 'UTF-8'), self::SMALL_WORDS, true))
                    ? mb_strtolower($fixed, 'UTF-8')
                    : $fixed;
                continue;
            }

            if ($index > 0 && in_array($lower, self::SMALL_WORDS, true)) {
                $out[] = $lower;
                continue;
            }

            $out[] = self::caseWord($word);
        }

        return implode(' ', $out);
    }

    private static function caseWord(string $word): string
    {
        if (in_array($word, self::ACRONYMS, true)) {
            return $word;
        }

        // Symbols, numbers, or codes such as "&", "||", "COVID-19", "2015".
        if (!preg_match('/\p{L}/u', $word)) {
            return $word;
        }

        // Keep deliberate internal capitalisation ("eHealth", "iPhone").
        if (preg_match('/^\p{Ll}+\p{Lu}/u', $word)) {
            return $word;
        }

        // Title-case each hyphen part: "health-related" -> "Health-Related".
        $parts = preg_split('/(-)/u', $word, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$word];

        return implode('', array_map(static function (string $part): string {
            if ($part === '-') {
                return $part;
            }
            $lower = mb_strtolower($part, 'UTF-8');

            return mb_strtoupper(mb_substr($lower, 0, 1, 'UTF-8'), 'UTF-8')
                .mb_substr($lower, 1, null, 'UTF-8');
        }, $parts));
    }
}
