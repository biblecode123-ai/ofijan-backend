<?php

namespace Tests\Feature\PastPaper;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PastPaperAdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('Uses a hand-built SQLite schema.');
        }

        foreach ([
            'past_paper_images', 'past_paper_questions', 'past_paper_sets',
            'departments', 'users', 'roles',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('roles', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug');
            $t->timestamps();
        });

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->string('password')->nullable();
            $t->unsignedBigInteger('role_id')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('departments', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->timestamps();
            $t->softDeletes();
        });

        (require database_path('migrations/2026_12_08_000001_create_past_paper_tables.php'))->up();

        $now = now();
        $roleId = DB::table('roles')->insertGetId([
            'name' => 'Admin', 'slug' => 'admin', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $userId = DB::table('users')->insertGetId([
            'name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'x',
            'role_id' => $roleId, 'created_at' => $now, 'updated_at' => $now,
        ]);
        DB::table('departments')->insert([
            ['id' => 1, 'name' => 'Biology', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Physics', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->actingAs(User::findOrFail($userId), 'sanctum');
    }

    private function makeSet(string $title, int $departmentId, string $slug, int $year = 2018): int
    {
        $now = now();

        return DB::table('past_paper_sets')->insertGetId([
            'department_id' => $departmentId,
            'department_label' => $departmentId === 1 ? 'Biology' : 'Physics',
            'slug' => $slug,
            'title' => $title,
            'year_ec' => $year,
            'question_count' => 1,
            'free_count' => 1,
            'is_published' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function test_index_paginates_and_searches_by_title_or_department(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $this->makeSet("Biology Mock {$i}", 1, "biology-mock-{$i}");
        }
        $this->makeSet('Physics Mock 1', 2, 'physics-mock-1');

        $this->getJson('/api/v1/admin/past-papers?page=1&per_page=5')
            ->assertOk()
            ->assertJsonCount(5, 'data.sets')
            ->assertJsonPath('data.pagination.total', 13)
            ->assertJsonPath('data.pagination.last_page', 3)
            ->assertJsonPath('data.pagination.current_page', 1);

        $this->getJson('/api/v1/admin/past-papers?search=Physics&per_page=10')
            ->assertOk()
            ->assertJsonCount(1, 'data.sets')
            ->assertJsonPath('data.sets.0.title', 'Physics Mock 1')
            ->assertJsonPath('data.pagination.total', 1);

        $this->getJson('/api/v1/admin/past-papers?search=Biology%20Mock%205')
            ->assertOk()
            ->assertJsonCount(1, 'data.sets')
            ->assertJsonPath('data.sets.0.title', 'Biology Mock 5');
    }

    public function test_update_changes_details_and_department_label(): void
    {
        $id = $this->makeSet('Physics Mock 1', 2, 'physics-mock-1');

        $this->patchJson("/api/v1/admin/past-papers/{$id}", [
            'department_id' => 1,
            'title' => 'Biology Mock Updated',
            'year_ec' => 2019,
            'is_published' => false,
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.title', 'Biology Mock Updated')
            ->assertJsonPath('data.department_name', 'Biology')
            ->assertJsonPath('data.year_ec', 2019)
            ->assertJsonPath('data.is_published', false);

        $row = DB::table('past_paper_sets')->find($id);
        $this->assertSame('Biology Mock Updated', $row->title);
        $this->assertSame('Biology', $row->department_label);
        $this->assertSame(2019, (int) $row->year_ec);
        $this->assertSame(0, (int) $row->is_published);
    }

    public function test_delete_removes_set_questions_images_and_files(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $setId = $this->makeSet('Biology Mock 1', 1, 'biology-mock-1');
        $now = now();
        $questionId = DB::table('past_paper_questions')->insertGetId([
            'past_paper_set_id' => $setId, 'number' => 1, 'is_free' => true,
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $path = "past-papers/{$setId}/question-1.jpg";
        DB::table('past_paper_images')->insert([
            'past_paper_question_id' => $questionId, 'position' => 1, 'path' => $path,
            'mime' => 'image/jpeg', 'created_at' => $now, 'updated_at' => $now,
        ]);
        Storage::disk('local')->put($path, 'image');
        Storage::disk('public')->put($path, 'image');

        $this->deleteJson("/api/v1/admin/past-papers/{$setId}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('past_paper_sets', ['id' => $setId]);
        $this->assertDatabaseMissing('past_paper_questions', ['past_paper_set_id' => $setId]);
        $this->assertDatabaseMissing('past_paper_images', ['past_paper_question_id' => $questionId]);
        Storage::disk('local')->assertMissing($path);
        Storage::disk('public')->assertMissing($path);
    }
}
