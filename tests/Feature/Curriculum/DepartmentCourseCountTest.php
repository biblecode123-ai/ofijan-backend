<?php

namespace Tests\Feature\Curriculum;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Department lists carry `courses_count`, counted from the course_department
 * pivot (shared courses count once per department; deleted courses don't count).
 * The curriculum and blueprint pages show this number.
 */
class DepartmentCourseCountTest extends TestCase
{
    use RefreshDatabase;

    public function refreshDatabase(): void
    {
        if (env('BI_SKIP_MIGRATE')) {
            $database = $this->app->make('db');
            $database->connection()->beginTransaction();
            $this->beforeApplicationDestroyed(function () use ($database) {
                $database->connection()->rollBack();
            });
            return;
        }
        try {
            $this->beforeRefreshingDatabase();
            $this->usingInMemoryDatabase()
                ? $this->refreshInMemoryDatabase()
                : $this->refreshTestDatabase();
            $this->afterRefreshingDatabase();
        } catch (QueryException) {
            $this->markTestSkipped('Migrations not compatible with ' . DB::getDriverName() . ' — requires MySQL');
        } catch (\BadMethodCallException) {
            $this->markTestSkipped('SQLite cannot drop foreign keys during migrations — requires MySQL');
        }
    }

    private int $withCourses;
    private int $shared;
    private int $empty;

    private function ins(string $table, array $row): int
    {
        DB::table($table)->insert($row);

        return (int) DB::table($table)->max('id');
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        Cache::flush();
        $this->withoutMiddleware(ThrottleRequests::class);
        $roleId = (int) DB::table('roles')->where('slug', 'admin')->value('id');
        Sanctum::actingAs(User::factory()->create(['role_id' => $roleId]));

        $now = ['created_at' => now(), 'updated_at' => now()];
        $college = $this->ins('colleges', ['name' => 'Count College'] + $now);
        $this->withCourses = $this->ins('departments', ['name' => 'Count A', 'college_id' => $college] + $now);
        $this->shared = $this->ins('departments', ['name' => 'Count B', 'college_id' => $college] + $now);
        $this->empty = $this->ins('departments', ['name' => 'Count C', 'college_id' => $college] + $now);

        $c1 = $this->ins('courses', ['code' => 'CNT1', 'name' => 'One'] + $now);
        $c2 = $this->ins('courses', ['code' => 'CNT2', 'name' => 'Two'] + $now);
        $c3 = $this->ins('courses', ['code' => 'CNT3', 'name' => 'Three'] + $now);
        $gone = $this->ins('courses', ['code' => 'CNT4', 'name' => 'Deleted', 'deleted_at' => now()] + $now);
        foreach ([$c1, $c2, $c3, $gone] as $c) {
            DB::table('course_department')->insert(['course_id' => $c, 'department_id' => $this->withCourses] + $now);
        }
        // c1 is shared with department B
        DB::table('course_department')->insert(['course_id' => $c1, 'department_id' => $this->shared] + $now);

        $this->ins('blueprints', ['department_id' => $this->withCourses, 'academic_year_ec' => '2018'] + $now);
    }

    private function countsFrom(array $rows): array
    {
        return collect($rows)->whereIn('id', [$this->withCourses, $this->shared, $this->empty])
            ->mapWithKeys(fn ($d) => [$d['id'] => $d['courses_count'] ?? null])->all();
    }

    public function test_department_index_reports_curriculum_course_counts(): void
    {
        $rows = $this->getJson('/api/v1/departments?per_page=100')->assertOk()->json('data');
        $this->assertSame([$this->withCourses => 3, $this->shared => 1, $this->empty => 0], $this->countsFrom($rows));
    }

    public function test_department_show_reports_course_count(): void
    {
        $this->getJson("/api/v1/departments/{$this->withCourses}")->assertOk()->assertJsonPath('data.courses_count', 3);
    }

    public function test_blueprint_department_list_reports_course_count(): void
    {
        $rows = $this->getJson('/api/v1/blueprints/departments')->assertOk()->json('data');
        $this->assertSame([$this->withCourses => 3], $this->countsFrom($rows));
    }
}
