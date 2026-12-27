<?php

namespace Tests\Unit\QuestionQuality;

use App\Services\QuestionQuality\QuestionSubjectMatcher;
use PHPUnit\Framework\TestCase;

class QuestionSubjectMatcherTest extends TestCase
{
    private const NETWORKING = 1;
    private const MARKETING = 2;

    private function matcher(): QuestionSubjectMatcher
    {
        $matcher = new QuestionSubjectMatcher();
        for ($i = 0; $i < 12; $i++) {
            $matcher->learn(self::NETWORKING, 'Which network topology connects every computer to one cable?', ['Bus', 'Ring', 'Star', 'Tree']);
            $matcher->learn(self::NETWORKING, 'Which protocol sends a file over the network?', ['File transfer protocol', 'Mail protocol', 'Print service']);
            $matcher->learn(self::MARKETING, 'A brand created and owned by a reseller of a product is a?', ['Private brand', 'National brand', 'Licensed brand']);
            $matcher->learn(self::MARKETING, 'Which product stage aims to expand the market and create awareness?', ['Introduction', 'Growth', 'Maturity', 'Decline']);
        }

        return $matcher;
    }

    public function test_flags_a_marketing_question_with_networking_options(): void
    {
        $found = $this->matcher()->mismatch(
            self::NETWORKING,
            'The product life cycle stage that aims to expand the market and create awareness',
            ['Bus', 'Ring', 'Star', 'Tree']
        );

        $this->assertNotNull($found);
        $this->assertSame(self::MARKETING, $found['text_department']);
        $this->assertSame(self::NETWORKING, $found['options_department']);
    }

    public function test_leaves_matching_questions_alone(): void
    {
        $matcher = $this->matcher();

        $this->assertNull($matcher->mismatch(self::NETWORKING, 'Which topology connects each computer to the network by one cable?', ['Bus', 'Ring', 'Star', 'Tree']));
        $this->assertNull($matcher->mismatch(self::MARKETING, 'Which stage expands the market for a product?', ['Growth', 'Maturity', 'Decline']));
    }

    public function test_does_not_judge_when_there_is_too_little_text(): void
    {
        $this->assertNull($this->matcher()->mismatch(self::NETWORKING, 'Which one?', ['12', '14', '16']));
        $this->assertNull($this->matcher()->mismatch(self::NETWORKING, 'Which product stage expands the market?', ['A and B', 'None of the above']));
    }
}
