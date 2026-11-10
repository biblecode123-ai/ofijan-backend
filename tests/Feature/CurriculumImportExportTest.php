<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Department;
use App\Models\SubTopic;
use App\Models\Topic;
use App\Models\User;
use App\Services\Curriculum\CurriculumExportService;
use App\Services\Curriculum\CurriculumImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class CurriculumImportExportTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        return [
            'schema_version' => '1.0',
            'type' => 'ofijan_curriculum',
            'curriculum' => [[
                'department' => ['name' => 'Computer Science'],
                'course' => [
                    'code' => 'CS401',
                    'name' => 'Database Systems',
                    'description' => 'Relational databases',
                    'credit_hours' => 3,
                    'year_level' => '400',
                    'semester' => '1',
                ],
                'chapters' => [[
                    'name' => 'Introduction to Databases',
                    'description' => 'Foundations',
                    'order_index' => 1,
                    'topics' => [[
                        'name' => 'Database Concepts',
                        'order_index' => 1,
                        'subtopics' => [
                            ['name' => 'Database Definition', 'content' => 'A database is an organised collection of data.', 'sort_order' => 1],
                            ['name' => 'Users of Databases', 'sort_order' => 2],
                        ],
                    ]],
                ]],
            ]],
        ];
    }

    private function makeDepartment(string $name = 'Computer Science'): Department
    {
        return Department::factory()->create(['name' => $name]);
    }

    public function test_export_document_has_the_expected_shape_and_order(): void
    {
        $department = $this->makeDepartment();

        $course = Course::create([
            'name' => 'Database Systems',
            'code' => 'CS401',
            'description' => 'Relational databases',
            'is_active' => true,
            'department_id' => $department->id,
        ]);
        $course->departments()->sync([$department->id]);

        $chapter = Chapter::create(['course_id' => $course->id, 'name' => 'Intro', 'order_index' => 1]);
        $topic = Topic::create(['chapter_id' => $chapter->id, 'topic_name' => 'Concepts', 'order_index' => 1]);
        SubTopic::create(['topic_id' => $topic->id, 'title' => 'Definition', 'name' => 'Definition', 'sort_order' => 1]);

        $document = app(CurriculumExportService::class)->exportAll();

        $this->assertSame('1.0', $document['schema_version']);
        $this->assertSame('ofijan_curriculum', $document['type']);
        $this->assertSame('Database Systems', $document['curriculum'][0]['course']['name']);
        $this->assertSame('CS401', $document['curriculum'][0]['course']['code']);
        $this->assertSame('Computer Science', $document['curriculum'][0]['department']['name']);
        $this->assertSame('Intro', $document['curriculum'][0]['chapters'][0]['name']);
        $this->assertSame('Concepts', $document['curriculum'][0]['chapters'][0]['topics'][0]['name']);
        $this->assertSame('Definition', $document['curriculum'][0]['chapters'][0]['topics'][0]['subtopics'][0]['name']);
    }

    public function test_export_course_only_contains_that_course(): void
    {
        $first = Course::create(['name' => 'First', 'code' => 'C1', 'is_active' => true]);
        Course::create(['name' => 'Second', 'code' => 'C2', 'is_active' => true]);

        $document = app(CurriculumExportService::class)->exportCourse($first->id);

        $this->assertCount(1, $document['curriculum']);
        $this->assertSame('First', $document['curriculum'][0]['course']['name']);
    }

    public function test_validation_reports_the_json_path_of_each_error(): void
    {
        $payload = $this->payload();
        unset($payload['curriculum'][0]['course']['name']);
        unset($payload['curriculum'][0]['chapters'][0]['name']);
        $payload['curriculum'][0]['chapters'][0]['topics'][0]['name'] = '';

        $report = app(CurriculumImportService::class)->validate($payload);

        $this->assertFalse($report['valid']);
        $paths = array_column($report['errors'], 'path');
        $this->assertContains('curriculum[0].course.name', $paths);
        $this->assertContains('curriculum[0].chapters[0].name', $paths);
        $this->assertContains('curriculum[0].chapters[0].topics[0].name', $paths);
    }

    public function test_validation_rejects_unsupported_schema_versions(): void
    {
        $payload = $this->payload();
        $payload['schema_version'] = '9.9';

        $report = app(CurriculumImportService::class)->validate($payload);

        $this->assertFalse($report['valid']);
        $this->assertSame('schema_version', $report['errors'][0]['path']);
    }

    public function test_import_creates_the_whole_hierarchy_with_new_foreign_keys(): void
    {
        $this->makeDepartment();

        $result = app(CurriculumImportService::class)->import($this->payload(), 'create');

        $this->assertSame(1, $result['created']['courses']);
        $this->assertSame(1, $result['created']['chapters']);
        $this->assertSame(1, $result['created']['topics']);
        $this->assertSame(2, $result['created']['subtopics']);

        $course = Course::where('name', 'Database Systems')->firstOrFail();
        $chapter = Chapter::where('course_id', $course->id)->firstOrFail();
        $topic = Topic::where('chapter_id', $chapter->id)->firstOrFail();

        $this->assertSame('CS401', $course->code);
        $this->assertSame('Introduction to Databases', $chapter->name ?: $chapter->title);
        $this->assertSame('Database Concepts', $topic->topic_name);
        $this->assertSame(2, SubTopic::where('topic_id', $topic->id)->count());
        $this->assertNotNull($course->department_id);
    }

    public function test_skip_strategy_does_not_create_duplicates(): void
    {
        $this->makeDepartment();
        $service = app(CurriculumImportService::class);

        $service->import($this->payload(), 'create');
        $second = $service->import($this->payload(), 'skip');

        $this->assertSame(1, $second['skipped']['courses']);
        $this->assertSame(1, Course::where('code', 'CS401')->count());
        $this->assertSame(1, Course::count());
    }

    public function test_update_strategy_updates_existing_records_only(): void
    {
        $this->makeDepartment();
        $service = app(CurriculumImportService::class);

        $service->import($this->payload(), 'create');

        $payload = $this->payload();
        $payload['curriculum'][0]['course']['description'] = 'Updated description';
        $payload['curriculum'][0]['course']['name'] = 'Database Systems (Updated)';

        $result = $service->import($payload, 'update');

        $this->assertSame(1, $result['updated']['courses']);
        $this->assertSame(1, Course::count());
        $this->assertSame('Updated description', Course::firstOrFail()->description);
        $this->assertSame('Database Systems (Updated)', Course::firstOrFail()->name);
    }

    public function test_validation_marks_existing_courses_as_duplicates(): void
    {
        Course::create(['name' => 'Database Systems', 'code' => 'CS401', 'is_active' => true]);

        $report = app(CurriculumImportService::class)->validate($this->payload());

        $this->assertTrue($report['valid']);
        $this->assertCount(1, $report['duplicates']);
        $this->assertSame('curriculum[0].course', $report['duplicates'][0]['path']);
        $this->assertSame('code', $report['duplicates'][0]['match']);
    }

    public function test_failed_import_rolls_back_every_record(): void
    {
        $this->makeDepartment();

        SubTopic::creating(function () {
            throw new RuntimeException('Simulated failure');
        });

        $threw = false;

        try {
            app(CurriculumImportService::class)->import($this->payload(), 'create');
        } catch (RuntimeException $exception) {
            $threw = true;
        }

        $this->assertTrue($threw);
        $this->assertSame(0, Course::count());
        $this->assertSame(0, Chapter::count());
        $this->assertSame(0, Topic::count());
        $this->assertSame(0, SubTopic::count());
    }

    public function test_export_requires_authentication(): void
    {
        $this->getJson('/api/v1/curriculum/export')->assertStatus(401);
    }

    public function test_import_requires_authentication(): void
    {
        $this->postJson('/api/v1/curriculum/import', $this->payload())->assertStatus(401);
    }

    public function test_admin_can_export_and_validate_over_http(): void
    {
        $roleId = DB::table('roles')->insertGetId([
            'name' => 'Administrator',
            'slug' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $admin = User::factory()->create(['role_id' => $roleId]);

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/curriculum/export')
            ->assertOk()
            ->assertJsonPath('type', 'ofijan_curriculum');

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/curriculum/import/validate', $this->payload())
            ->assertOk()
            ->assertJsonPath('valid', true)
            ->assertJsonPath('totals.courses', 1);
    }
}
