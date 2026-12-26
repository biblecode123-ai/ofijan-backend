<?php

namespace Tests\Feature;

use App\Services\PlatformStatsService;
use Tests\TestCase;

class PlatformStatsEndpointTest extends TestCase
{
    public function test_public_platform_stats_uses_the_complete_homepage_contract(): void
    {
        $expected = [
            'total_exams' => 120,
            'total_questions' => 70000,
            'total_categories' => 8,
            'total_students' => 1500,
            'total_departments' => 100,
            'exit_exam_departments' => 64,
            'exit_exam_questions' => 12000,
            'gat_providers' => 1,
            'gat_questions' => 800,
        ];

        $this->mock(PlatformStatsService::class, function ($mock) use ($expected) {
            $mock->shouldReceive('getStats')->once()->andReturn($expected);
        });

        $this->getJson('/api/v1/platform-stats')
            ->assertOk()
            ->assertExactJson($expected);
    }
}
