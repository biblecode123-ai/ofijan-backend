<?php

namespace Tests\\Feature;

use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Artisan;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Schema;
use Tests\\TestCase;

class MergeWaterResourcesDepartmentTest extends TestCase
{
    private array $tables = [
        'exam_questions',
        'exam_allowed_modes',
        'question_stats',
        'users',
        'student_exam_preferences',
        'exams',
        'departments',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        foreach ($this->tables as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('departments', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('college_id');
            $table->unsignedBigInteger('exam_category_id');
            $table->softDeletes();
        });

        Schema::create('exams', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('department_id')->index();
            $table->string('exam_title');
            $table->softDeletes();
        });

        Schema::create('student_exam_preferences', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('department_id')->index();
            $table->unique(['student_id', 'category_id', 'department_id']);
        });

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('department_id')->index();
        });

        foreach (['exam_questions', 'exam_allowed_modes', 'question_stats'] as $name) {
            Schema::create($name, function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('exam_id')->index();
                $table->unsignedBigInteger('related_record_id')->nullable();
            });
        }

        DB::table('departments')->insert([
            ['id' => 13, 'name' => 'Water Resource and Irrigation Engineering', 'college_id' => 1, 'exam_category_id' => 5, 'deleted_at' => null],
            ['id' => 873, 'name' => 'Water Resources and Irrigation Engineering', 'college_id' => 1, 'exam_category_id' => 5, 'deleted_at' => null],
            ['id' => 874, 'name' => 'Water Resources Engineering', 'college_id' => 1, 'exam_category_id' => 5, 'deleted_at' => null],
        ]);

        DB::table('exams')->insert([
            ['id' => 57, 'department_id' => 13, 'exam_title' => 'legacy deleted exam', 'deleted_at' => '2026-10-04 08:37:13'],
            ['id' => 11082, 'department_id' => 13, 'exam_title' => 'Open Channel Hydraulics', 'deleted_at' => null],
        ]);
        DB::table('student_exam_preferences')->insert([
            ['id' => 117, 'student_id' => 139, 'category_id' => 5, 'department_id' => 13],
        ]);
        DB::table('users')->insert([
            ['id' => 353, 'department_id' => 13],
            ['id' => 4111, 'department_id' => 873],
        ]);
        DB::table('exam_questions')->insert(['id' => 1, 'exam_id' => 11082, 'related_record_id' => 9001]);
        DB::table('exam_allowed_modes')->insert(['id' => 1, 'exam_id' => 11082, 'related_record_id' => 1]);
        DB::table('question_stats')->insert(['id' => 1, 'exam_id' => 11082, 'related_record_id' => 9001]);
    }

    protected function tearDown(): void
    {
        foreach ($this->tables as $table) {
            Schema::dropIfExists($table);
        }

        parent::tearDown();
    }

    public function test_dry_run_does_not_change_any_records(): void
    {
        $exitCode = Artisan::call('departments:merge-water-resources');

        $this->assertSame(0, $exitCode);
        $this->assertSame(13, (int) DB::table('exams')->where('id', 11082)->value('department_id'));
        $this->assertNull(DB::table('departments')->where('id', 13)->value('deleted_at'));
    }

    public function test_apply_moves_only_verified_department_references_and_preserves_exam_relations(): void
    {
        $exitCode = Artisan::call('departments:merge-water-resources', ['--apply' => true]);

        $this->assertSame(0, $exitCode);
        $this->assertSame(873, (int) DB::table('exams')->where('id', 11082)->value('department_id'));
        $this->assertSame(873, (int) DB::table('student_exam_preferences')->where('id', 117)->value('department_id'));
        $this->assertSame(873, (int) DB::table('users')->where('id', 353)->value('department_id'));
        $this->assertSame(873, (int) DB::table('users')->where('id', 4111)->value('department_id'));

        $this->assertSame('2026-10-04 08:37:13', DB::table('exams')->where('id', 57)->value('deleted_at'));
        $this->assertSame(9001, (int) DB::table('exam_questions')->where('id', 1)->value('related_record_id'));
        $this->assertSame(1, (int) DB::table('exam_allowed_modes')->where('id', 1)->value('related_record_id'));
        $this->assertSame(9001, (int) DB::table('question_stats')->where('id', 1)->value('related_record_id'));

        $this->assertNotNull(DB::table('departments')->where('id', 13)->value('deleted_at'));
        $this->assertNull(DB::table('departments')->where('id', 873)->value('deleted_at'));
        $this->assertNull(DB::table('departments')->where('id', 874)->value('deleted_at'));
        $this->assertSame(874, (int) DB::table('departments')->where('id', 874)->value('id'));
    }

    public function test_rollback_restores_original_department_associations(): void
    {
        $exitCode = Artisan::call('departments:merge-water-resources', ['--apply' => true]);
        $this->assertSame(0, $exitCode);

        $output = Artisan::output();
        $this->assertMatchesRegularExpression('/Verified backup: (.+)/', $output);
        preg_match('/Verified backup: (.+)/', $output, $matches);
        $backupPath = trim($matches[1]);

        $rollbackCode = Artisan::call('departments:merge-water-resources', ['--rollback' => $backupPath]);

        $this->assertSame(0, $rollbackCode);
        $this->assertSame(13, (int) DB::table('exams')->where('id', 11082)->value('department_id'));
        $this->assertSame(13, (int) DB::table('student_exam_preferences')->where('id', 117)->value('department_id'));
        $this->assertSame(13, (int) DB::table('users')->where('id', 353)->value('department_id'));
        $this->assertNull(DB::table('departments')->where('id', 13)->value('deleted_at'));
    }

    public function test_refuses_unexpected_department_references(): void
    {
        Schema::create('unexpected_department_refs', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('department_id');
        });
        DB::table('unexpected_department_refs')->insert(['id' => 1, 'department_id' => 13]);

        $exitCode = Artisan::call('departments:merge-water-resources');

        $this->assertSame(1, $exitCode);
        $this->assertSame(13, (int) DB::table('unexpected_department_refs')->value('department_id'));
    }
}
