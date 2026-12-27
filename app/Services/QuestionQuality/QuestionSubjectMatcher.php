<?php

namespace App\Services\QuestionQuality;

/**
 * Finds questions whose answer options belong to another subject, for example
 * a marketing question with the options Bus, Ring, Star and Tree.
 *
 * It learns which words each department uses from the exams themselves, then
 * asks which department a question's text sounds like and which department its
 * options sound like. When each one clearly points away from the other, the
 * question is suspect. No outside service is used and nothing is stored.
 *
 * A match is a reason for a person to look, not proof of a mistake.
 */
class QuestionSubjectMatcher
{
    /** How strongly text and options must disagree (natural log; 3 is about 20 to 1). */
    public const MIN_STRENGTH = 3.0;

    /** Words seen fewer times than this say nothing about a subject. */
    private const MIN_WORD_COUNT = 3;

    private const STOP_WORDS = [
        'the', 'and', 'for', 'are', 'was', 'were', 'not', 'all', 'one', 'two', 'that', 'this', 'with', 'from', 'which',
        'what', 'when', 'who', 'how', 'why', 'has', 'have', 'had', 'can', 'may', 'will', 'its', 'the', 'their', 'they',
        'following', 'above', 'below', 'none', 'both', 'except', 'true', 'false', 'correct', 'incorrect', 'statement',
        'answer', 'question', 'choose', 'select', 'best', 'most', 'likely', 'called', 'known', 'used', 'using', 'between',
        'about', 'into', 'than', 'then', 'there', 'these', 'those', 'does', 'been', 'being', 'such', 'other', 'any',
        'each', 'only', 'more', 'some', 'under', 'over', 'also', 'but', 'you', 'your', 'our', 'his', 'her', 'she', 'him',
    ];

    /** @var array<int, array<string, int>> word counts by department */
    private array $counts = [];

    /** @var array<int, int> number of words by department */
    private array $totals = [];

    /** @var array<string, int> word counts everywhere */
    private array $all = [];

    /** @var array<string, true> */
    private array $stop;

    public function __construct()
    {
        $this->stop = array_fill_keys(self::STOP_WORDS, true);
    }

    /** Learn from one question that belongs to a department. */
    public function learn(int $departmentId, string $questionText, array $optionTexts): void
    {
        foreach ($this->words($questionText . ' ' . implode(' ', $optionTexts)) as $word) {
            $this->counts[$departmentId][$word] = ($this->counts[$departmentId][$word] ?? 0) + 1;
            $this->totals[$departmentId] = ($this->totals[$departmentId] ?? 0) + 1;
            $this->all[$word] = ($this->all[$word] ?? 0) + 1;
        }
    }

    /**
     * Null when the text and the options fit together, or there is too little
     * to judge. Otherwise the two departments they sound like.
     *
     * @return array{text_department: int, options_department: int, strength: float}|null
     */
    public function mismatch(int $departmentId, string $questionText, array $optionTexts): ?array
    {
        $text = $this->words($questionText);
        $options = $this->words(implode(' ', $optionTexts));
        // Leave the question's own words out, so it can't vouch for itself.
        $own = array_count_values(array_merge($text, $options));

        $text = $this->informative($text, $own);
        $options = $this->informative($options, $own);
        if (count($text) < 2 || count($options) < 2) {
            return null;
        }

        $textScores = $this->scores($text, $departmentId, $own);
        $optionScores = $this->scores($options, $departmentId, $own);
        $textDepartment = array_search(max($textScores), $textScores, true);
        $optionsDepartment = array_search(max($optionScores), $optionScores, true);
        if ($textDepartment === $optionsDepartment) {
            return null;
        }

        // Related departments share words, so both sides must clearly disagree.
        $strength = min(
            $textScores[$textDepartment] - $textScores[$optionsDepartment],
            $optionScores[$optionsDepartment] - $optionScores[$textDepartment]
        );

        return $strength < self::MIN_STRENGTH ? null : [
            'text_department' => $textDepartment,
            'options_department' => $optionsDepartment,
            'strength' => round($strength, 1),
        ];
    }

    /** @return array<int, string> */
    private function words(string $text): array
    {
        $text = mb_strtolower(html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 'UTF-8');
        preg_match_all('/\p{L}{3,}/u', $text, $found);

        return array_values(array_filter($found[0] ?? [], fn (string $word) => ! isset($this->stop[$word])));
    }

    /** @return array<int, string> */
    private function informative(array $words, array $own): array
    {
        return array_values(array_filter(
            array_unique($words),
            fn (string $word) => ($this->all[$word] ?? 0) - ($own[$word] ?? 0) >= self::MIN_WORD_COUNT
        ));
    }

    /** @return array<int, float> log likelihood of the words in each department */
    private function scores(array $words, int $ownDepartment, array $own): array
    {
        $vocabulary = max(1, count($this->all));
        $ownTotal = array_sum($own);
        $scores = [];
        foreach ($this->counts as $department => $counts) {
            $isOwn = $department === $ownDepartment;
            $total = max(0, $this->totals[$department] - ($isOwn ? $ownTotal : 0));
            $score = 0.0;
            foreach ($words as $word) {
                $count = max(0, ($counts[$word] ?? 0) - ($isOwn ? ($own[$word] ?? 0) : 0));
                $score += log(($count + 0.1) / ($total + 0.1 * $vocabulary));
            }
            $scores[$department] = $score;
        }

        return $scores;
    }
}
