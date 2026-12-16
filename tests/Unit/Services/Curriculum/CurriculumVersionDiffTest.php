<?php

namespace Tests\Unit\Services\Curriculum;

use App\Services\Curriculum\CurriculumVersionService;
use PHPUnit\Framework\TestCase;

class CurriculumVersionDiffTest extends TestCase
{
    private function document(array $courses): array
    {
        return ['schema_version' => '1.0', 'curriculum' => $courses];
    }

    private function course(int $id, string $name, array $chapters = [], bool $active = true): array
    {
        return ['course' => ['id' => $id, 'code' => 'C'.$id, 'name' => $name, 'order_index' => 0, 'is_active' => $active], 'chapters' => $chapters];
    }

    private function chapter(int $id, string $name, array $topics = []): array
    {
        return ['id' => $id, 'name' => $name, 'order_index' => 1, 'is_active' => true, 'topics' => $topics];
    }

    private function topic(int $id, string $name, array $subtopics = []): array
    {
        return ['id' => $id, 'name' => $name, 'order_index' => 1, 'is_active' => true, 'subtopics' => $subtopics];
    }

    public function test_checksum_ignores_key_order(): void
    {
        $a = [['course' => ['id' => 1, 'name' => 'A'], 'chapters' => []]];
        $b = [['chapters' => [], 'course' => ['name' => 'A', 'id' => 1]]];

        $this->assertSame(CurriculumVersionService::checksum($a), CurriculumVersionService::checksum($b));
        $this->assertNotSame(
            CurriculumVersionService::checksum($a),
            CurriculumVersionService::checksum([['course' => ['id' => 1, 'name' => 'B'], 'chapters' => []]])
        );
    }

    public function test_diff_reports_added_removed_and_changed_records_by_level(): void
    {
        $from = $this->document([
            $this->course(1, 'Anatomy', [
                $this->chapter(10, 'Bones', [$this->topic(100, 'Skull'), $this->topic(101, 'Spine')]),
            ]),
            $this->course(2, 'Old course'),
        ]);

        $to = $this->document([
            $this->course(1, 'Human Anatomy', [
                $this->chapter(10, 'Bones', [
                    $this->topic(100, 'Skull', [['id' => 1000, 'name' => 'Cranial bones', 'order_index' => 1, 'is_active' => true]]),
                ]),
            ]),
        ]);

        $diff = CurriculumVersionService::diff($from, $to);

        $this->assertSame(['added' => 0, 'removed' => 1, 'changed' => 1], $diff['summary']['course']);
        $this->assertSame(['added' => 0, 'removed' => 1, 'changed' => 0], $diff['summary']['topic']);
        $this->assertSame(['added' => 1, 'removed' => 0, 'changed' => 0], $diff['summary']['subtopic']);

        $changedCourse = collect($diff['changed'])->firstWhere('id', 1);
        $this->assertSame(['from' => 'Anatomy', 'to' => 'Human Anatomy'], $changedCourse['fields']['name']);
    }

    public function test_a_record_moved_to_another_parent_is_a_change(): void
    {
        $from = $this->document([$this->course(1, 'A', [$this->chapter(10, 'X', [$this->topic(100, 'T')]), $this->chapter(11, 'Y')])]);
        $to = $this->document([$this->course(1, 'A', [$this->chapter(10, 'X'), $this->chapter(11, 'Y', [$this->topic(100, 'T')])])]);

        $diff = CurriculumVersionService::diff($from, $to);

        $this->assertSame(['from' => 10, 'to' => 11], $diff['changed'][0]['fields']['chapter_id']);
    }

    public function test_identical_documents_have_no_differences(): void
    {
        $doc = $this->document([$this->course(1, 'A', [$this->chapter(10, 'X')])]);

        $diff = CurriculumVersionService::diff($doc, $doc);

        $this->assertSame([], $diff['added']);
        $this->assertSame([], $diff['removed']);
        $this->assertSame([], $diff['changed']);
    }
}
