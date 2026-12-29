<?php

namespace Tests\Feature;

use App\Models\PastPaperImage;
use App\Models\PastPaperSet;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ImportPastPapersTest extends TestCase
{
    use DatabaseTransactions;

    private string $package;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
        $this->package = sys_get_temp_dir() . '/past-papers-' . uniqid();
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->package);
        parent::tearDown();
    }

    /** Two questions: the first free, the second Premium. */
    private function makePackage(string $slug, string $folder): void
    {
        Schema::disableForeignKeyConstraints();
        $department = DB::table('departments')->insertGetId(['name' => 'Import test ' . uniqid(), 'college_id' => 1]);
        Schema::enableForeignKeyConstraints();

        $questions = [];
        foreach ([1 => true, 2 => false] as $number => $free) {
            $file = "past-papers/{$folder}/{$slug}/{$slug}-q00{$number}.png";
            File::ensureDirectoryExists(dirname("{$this->package}/{$file}"));
            File::put("{$this->package}/{$file}", "image {$number}");
            $questions[] = ['number' => $number, 'free' => $free, 'images' => [['file' => $file]]];
        }
        File::put("{$this->package}/manifest.json", json_encode(['sets' => [[
            'slug' => $slug,
            'department_id' => $department,
            'title' => 'Import test',
            'year_ec' => 2016,
            'question_count' => 2,
            'free_count' => 1,
            'questions' => $questions,
        ]]]));
    }

    private function assertImported(string $slug, string $free, string $premium): void
    {
        $set = PastPaperSet::where('slug', $slug)->firstOrFail();
        $paths = PastPaperImage::whereIn('past_paper_question_id', $set->questions()->pluck('id'))->orderBy('id')->pluck('path')->all();
        $this->assertSame([$free, $premium], $paths);
        Storage::disk('local')->assertExists($paths);
        Storage::disk('public')->assertExists($free);
        Storage::disk('public')->assertMissing($premium);
    }

    public function test_long_department_names_fit_the_path_column(): void
    {
        $slug = 'educational-development-planning-and-management-exit-exam-mock-2016-ec';
        $folder = '44-educational-development-planning-and-management';
        $this->makePackage($slug, $folder);

        // Twice: a second run must not duplicate anything.
        $this->artisan('past-papers:import', ['package' => $this->package])->assertSuccessful();
        $this->artisan('past-papers:import', ['package' => $this->package])->assertSuccessful();

        $this->assertImported($slug, "past-papers/{$folder}/{$slug}/q001.png", "past-papers/{$folder}/{$slug}/q002.png");
    }

    public function test_short_names_are_kept_and_premium_images_stay_private(): void
    {
        $slug = 'import-test-mock-2016-ec';
        $this->makePackage($slug, '1-import-test');

        $this->artisan('past-papers:import', ['package' => $this->package])->assertSuccessful();

        $base = "past-papers/1-import-test/{$slug}/{$slug}";
        $this->assertImported($slug, "{$base}-q001.png", "{$base}-q002.png");
    }

    public function test_premium_image_opens_only_with_a_valid_link(): void
    {
        $slug = 'import-test-signed-2016-ec';
        $this->makePackage($slug, '1-import-test');
        $this->artisan('past-papers:import', ['package' => $this->package])->assertSuccessful();
        $image = PastPaperImage::where('path', 'like', "%{$slug}-q002.png")->firstOrFail();
        $params = ['image' => $image->id];

        $this->get(URL::temporarySignedRoute('past-papers.image', now()->addMinutes(5), $params))
            ->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get(URL::temporarySignedRoute('past-papers.image', now()->subMinute(), $params))->assertForbidden();
        $this->get(route('past-papers.image', $params))->assertForbidden();
    }

    public function test_free_image_links_use_the_api_address_not_app_url(): void
    {
        config(['app.url' => 'https://website.test', 'filesystems.disks.public.url' => 'https://website.test/storage']);
        $slug = 'import-test-links-2016-ec';
        $this->makePackage($slug, '1-import-test');
        $this->artisan('past-papers:import', ['package' => $this->package])->assertSuccessful();

        $this->getJson("https://api.test/api/v1/past-papers/{$slug}")
            ->assertOk()
            ->assertJsonPath('data.questions.0.images.0.url', "https://api.test/storage/past-papers/1-import-test/{$slug}/{$slug}-q001.png");
    }

    public function test_dry_run_saves_nothing(): void
    {
        $this->makePackage('import-test-dry-run', '1-import-test');

        $this->artisan('past-papers:import', ['package' => $this->package, '--dry-run' => true])->assertSuccessful();

        $this->assertDatabaseMissing('past_paper_sets', ['slug' => 'import-test-dry-run']);
    }
}
