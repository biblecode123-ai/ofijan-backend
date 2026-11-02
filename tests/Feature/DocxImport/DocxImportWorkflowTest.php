<?php

namespace Tests\Feature\DocxImport;

use App\Models\DocxImport;
use App\Models\DocxImportQuestion;
use App\Models\Exam;
use App\Models\User;
use App\Services\DocxImport\DocxImportService;
use App\Services\DocxImport\InvalidDocxException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;
use Tests\Unit\DocxImport\Support\BuildsDocxDocuments;

/**
 * End-to-end DOCX import: real .docx package → extraction → review drafts →
 * questions, options, passage, section, media and ordering in the database.
 *
 * The production migration set cannot run on SQLite, so this test creates the
 * subset of the real schema the importer writes to, with the same columns and
 * defaults. Everything else (models, observers, services) is the production code
 * path.
 */
class DocxImportWorkflowTest extends TestCase
{
    use BuildsDocxDocuments;

    private User $teacher;

    private Exam $exam;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');

        $this->createSchema();

        $teacherId = DB::table('users')->insertGetId([
            'name' => 'Teacher One',
            'email' => 'teacher@example.test',
            'password' => bcrypt('secret'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->teacher = User::findOrFail($teacherId);

        $examId = DB::table('exams')->insertGetId([
            'exam_title' => 'Computer Science Exit Exam',
            'created_by' => $teacherId,
            'total_time' => 90,
            'passing_percentage' => 50,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->exam = Exam::findOrFail($examId);
    }

    protected function tearDown(): void
    {
        $this->cleanupDocxFixtures();
        parent::tearDown();
    }

    public function test_it_extracts_reviews_and_imports_a_complete_document(): void
    {
        $service = app(DocxImportService::class);
        $import = $service->upload($this->exam, $this->teacher, $this->upload($this->document()));

        $this->assertSame(DocxImport::STATUS_EXTRACTED, $import->status);
        $this->assertSame(3, $import->stats['detected']);
        $this->assertSame(1, $import->stats['passages']);
        $this->assertSame(2, $import->stats['sections']);
        $this->assertSame(1, $import->stats['images']);
        $this->assertSame(3, $import->questions()->count());

        $drafts = $import->questions()->get();
        $this->assertSame(
            ['multiple_choice', 'blank', 'true_false'],
            $drafts->pluck('payload')->pluck('question_type')->all(),
        );

        // Questions 1 and 2 share the passage; question 3 lives in the next section.
        $this->assertSame($drafts[0]->payload['passage_key'], $drafts[1]->payload['passage_key']);
        $this->assertNull($drafts[2]->payload['passage_key']);
        $this->assertSame('SECTION A: MULTIPLE CHOICE', $drafts[0]->payload['section']['title']);
        $this->assertSame('SECTION B: TRUE/FALSE', $drafts[2]->payload['section']['title']);
        $this->assertTrue($drafts[0]->payload['images'][0]['exists']);

        $result = $service->import($import, $this->teacher);
        $this->assertSame(3, $result['summary']['imported']);
        $this->assertSame([], $result['report']['failed']);

        // Every question reached the exam pivot, in document order.
        $pivot = DB::table('exam_questions')->where('exam_id', $this->exam->id)->orderBy('order_number')->get();
        $this->assertCount(3, $pivot);
        $this->assertSame([1, 2, 3], $pivot->pluck('order_number')->map(fn ($n) => (int) $n)->all());

        $mcq = \App\Models\Question::with(['options', 'images', 'passage'])->findOrFail($pivot[0]->question_id);
        $this->assertSame('multiple_choice', $mcq->question_type);
        $this->assertSame(2, (int) $mcq->points);
        $this->assertSame('easy', $mcq->difficulty);
        $this->assertCount(3, $mcq->options);
        $this->assertCount(1, $mcq->options->where('is_correct', true));
        $this->assertNotNull($mcq->passage_id);
        $this->assertCount(1, $mcq->images);
        $this->assertTrue(Storage::disk('public')->exists($mcq->images->first()->image_url));
        $this->assertSame($mcq->images->first()->image_url, $mcq->question_image);

        $blank = \App\Models\Question::findOrFail($pivot[1]->question_id);
        $this->assertSame('blank', $blank->question_type);
        $this->assertSame('applications', $blank->answer);
        $this->assertSame($mcq->passage_id, $blank->passage_id, 'The shared passage is reused, not duplicated.');
        $this->assertSame(1, \App\Models\Passage::count());

        $trueFalse = \App\Models\Question::with('options')->findOrFail($pivot[2]->question_id);
        $this->assertSame('true_false', $trueFalse->question_type);
        $this->assertSame('True', $trueFalse->answer);
        $this->assertCount(2, $trueFalse->options);

        // Sections were created from the document headings and hold their questions.
        $sections = DB::table('exam_sections')->where('exam_id', $this->exam->id)->orderBy('order')->get();
        $this->assertCount(2, $sections);
        $this->assertSame('SECTION A: MULTIPLE CHOICE', $sections[0]->title);
        $this->assertSame(
            2,
            DB::table('section_questions')->where('section_id', $sections[0]->id)->count(),
        );
        $this->assertSame(
            1,
            DB::table('section_questions')->where('section_id', $sections[1]->id)->count(),
        );

        // The review rows now point at the created questions.
        $this->assertSame(
            3,
            DocxImportQuestion::where('docx_import_id', $import->id)
                ->where('status', DocxImportQuestion::STATUS_IMPORTED)
                ->whereNotNull('question_id')
                ->count(),
        );
        $this->assertSame(DocxImport::STATUS_IMPORTED, $import->fresh()->status);
        $this->assertSame(3, $import->fresh()->stats['imported']);
    }

    public function test_repeat_upload_is_reported_and_duplicate_import_is_skipped(): void
    {
        $service = app(DocxImportService::class);
        $path = $this->document();

        $first = $service->upload($this->exam, $this->teacher, $this->upload($path));
        $service->import($first, $this->teacher);

        $repeat = $service->upload($this->exam, $this->teacher, $this->upload($path));
        $this->assertSame($first->id, $repeat->id, 'The identical package is not extracted twice.');
        $this->assertTrue((bool) $repeat->getAttribute('repeat_upload'));

        $forced = $service->upload($this->exam, $this->teacher, $this->upload($path), ['force' => true]);
        $this->assertNotSame($first->id, $forced->id);

        $result = $service->import($forced, $this->teacher);
        $this->assertSame(0, $result['summary']['imported']);
        $this->assertSame(3, $result['summary']['skipped']);
        $this->assertSame(3, DB::table('exam_questions')->where('exam_id', $this->exam->id)->count());
        $this->assertSame(1, \App\Models\Passage::count());
    }

    public function test_editing_a_draft_revalidates_it_and_invalid_answers_are_not_imported(): void
    {
        $service = app(DocxImportService::class);
        $import = $service->upload($this->exam, $this->teacher, $this->upload($this->document()));

        $mcq = $import->questions()->where('position', 1)->firstOrFail();
        $options = $mcq->payload['options'];
        $options[0]['is_correct'] = false;
        $options[1]['is_correct'] = false;

        $row = $service->updateDraft($mcq, ['options' => $options]);
        $this->assertNotEmpty($row->problems);

        $result = $service->import($import->fresh(), $this->teacher, [$row->id]);
        $this->assertSame(0, $result['summary']['imported']);
        $this->assertSame(1, $result['summary']['failed']);
        $this->assertSame(0, DB::table('question_options')->count());
        $this->assertSame(0, DB::table('exam_questions')->count());

        // Correcting the answer makes the same draft importable.
        $options[0]['is_correct'] = true;
        $service->updateDraft($row->fresh(), ['options' => $options]);
        $result = $service->import($import->fresh(), $this->teacher, [$row->id]);
        $this->assertSame(1, $result['summary']['imported']);
    }

    public function test_a_matching_question_keeps_its_columns_and_pairs(): void
    {
        $path = $this->buildDocx([
            'SECTION C: MATCHING',
            '1. Match the operating system components with their functions.',
            'Column A:',
            '1. CPU Scheduler',
            '2. Memory Manager',
            'Column B:',
            'A. Determines which process uses the CPU.',
            'B. Allocates and manages memory.',
            'Correct Answers:',
            '1 - A',
            '2 - B',
            'Points: 3',
            'Question Type: Matching',
        ]);

        $service = app(DocxImportService::class);
        $import = $service->upload($this->exam, $this->teacher, $this->upload($path));
        $result = $service->import($import, $this->teacher);

        $this->assertSame(1, $result['summary']['imported']);

        $question = \App\Models\Question::with('matchingPairs')->findOrFail($result['report']['imported'][0]['question_id']);
        $this->assertSame('matching', $question->question_type);
        $this->assertCount(2, $question->matchingPairs);
        $this->assertSame('CPU Scheduler', $question->matchingPairs[0]->left_item);
        $this->assertSame('Determines which process uses the CPU.', $question->matchingPairs[0]->right_item);
        $this->assertSame(
            ['CPU Scheduler', 'Memory Manager'],
            array_column($question->matching_data['left_items'], 'text'),
        );
        $this->assertSame([0, 1], array_column($question->matching_data['left_items'], 'correct_option_id'));
        $this->assertSame(['Determines which process uses the CPU.', 'Allocates and manages memory.'], array_column($question->matching_data['right_options'], 'text'));
    }

    public function test_a_document_that_is_not_a_docx_is_rejected(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'ofijan-bad-') . '.txt';
        file_put_contents($path, 'not a word document');

        $this->expectException(InvalidDocxException::class);

        try {
            app(DocxImportService::class)->upload($this->exam, $this->teacher, $this->upload($path));
        } finally {
            @unlink($path);
        }
    }

    private function document(): string
    {
        return $this->buildDocx([
            'OFIJAN COMPUTER SCIENCE EXIT EXAM',
            'SECTION A: MULTIPLE CHOICE',
            'PASSAGE 1: Read the following passage and answer Questions 1-2.',
            'An operating system manages computer hardware and software resources and provides services to applications.',
            ['image' => $this->pngFile()],
            'Figure 1: Operating system layers',
            '1. What is the primary function of an operating system?',
            'A. To manage computer hardware and software resources.',
            'B. To manufacture computer processors.',
            'C. To design websites.',
            'Correct Answer: A',
            'Points: 2',
            'Difficulty: Easy',
            'Question Type: Multiple Choice',
            '2. According to the passage, an operating system provides services to ________.',
            'Correct Answer: applications',
            'Question Type: Fill in the Blank',
            'SECTION B: TRUE/FALSE',
            'Question 3. An operating system manages computer memory.',
            'Correct Answer: True',
            'Points: 1',
            'Question Type: True/False',
        ]);
    }

    private function upload(string $path): UploadedFile
    {
        return new UploadedFile($path, basename($path), null, null, true);
    }

    private function createSchema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->unsignedBigInteger('role_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->string('topic_name');
            $table->string('subject')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('exam_title');
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->integer('total_time')->nullable();
            $table->integer('passing_percentage')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('real_exam_settings')->nullable();
            $table->string('lifecycle_status')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->nullable();
            $table->integer('order_number')->default(0);
            $table->integer('points')->nullable()->default(1);
            $table->text('question_text');
            $table->string('question_image')->nullable();
            $table->string('question_type', 50);
            $table->unsignedBigInteger('topic_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->boolean('approved')->default(false);
            $table->text('explanation')->nullable();
            $table->text('answer')->nullable();
            $table->unsignedBigInteger('passage_id')->nullable();
            $table->unsignedBigInteger('group_id')->nullable();
            $table->string('difficulty')->nullable();
            $table->json('matching_data')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('question_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('question_id');
            $table->string('option_label', 10)->nullable();
            $table->text('option_text');
            $table->boolean('is_correct')->default(false);
            $table->softDeletes();
        });

        Schema::create('exam_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->unsignedBigInteger('question_id');
            $table->integer('order_number')->default(0);
            $table->integer('points')->default(1);
            $table->timestamps();
        });

        Schema::create('exam_sections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->string('heading_style')->default('section');
            $table->string('numbering_style')->default('arabic');
            $table->string('title');
            $table->text('instructions')->nullable();
            $table->string('shared_material_type')->default('none');
            $table->text('shared_material_content')->nullable();
            $table->json('media_references')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('section_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('section_id');
            $table->unsignedBigInteger('question_id');
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('passages', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('content');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('question_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('question_id');
            $table->string('image_url');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('matching_pairs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('question_id');
            $table->text('left_item');
            $table->text('right_item');
            $table->timestamps();
            $table->softDeletes();
        });

        // The real migration files for the tracking tables.
        (require database_path('migrations/2026_10_30_000001_create_docx_imports_tables.php'))->up();
    }
}
