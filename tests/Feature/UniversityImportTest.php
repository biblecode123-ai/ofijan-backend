<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\University;
use App\Models\UniversityProgram;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * CMS JSON import / export of a university profile page, and the
 * per-university programs list shown on /student/universities/{slug}.
 */
class UniversityImportTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('universities')) {
            $this->createTables();
        }
        DB::beginTransaction();

        $role = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Administrator']);
        $this->admin = User::create([
            'name' => 'Admin',
            'email' => 'admin_'.uniqid().'@ofijan.test',
            'password' => bcrypt('password'),
            'role_id' => $role->id,
        ]);
    }

    protected function tearDown(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        parent::tearDown();
    }

    private function samplePage(): array
    {
        return [
            'slug' => 'adama-general-hospital-medical-college',
            'name_en' => 'Adama General Hospital Medical College',
            'short_name' => 'AGHMC',
            'institution_type' => 'public',
            'city' => 'Adama',
            'region' => 'Oromia',
            'distance_from_aa_km' => 99,
            'description' => 'A medical college in Adama.',
            'student_life' => ['cost_of_living' => 'medium', 'cafeteria' => 'Good cafeteria'],
            'campuses' => [
                ['name' => 'Main Campus', 'city' => 'Adama'],
                ['name' => 'Hospital Campus', 'city' => 'Adama'],
            ],
            'travel_route' => [
                'primary_transport' => 'bus',
                'major_transit_cities' => 'Bishoftu, Mojo',
                'estimated_duration' => '1.5 hours',
            ],
            'social_media' => ['telegram' => 'https://t.me/aghmc', 'website' => 'https://aghmc.edu.et'],
            'programs' => [
                ['name' => 'Doctor of Medicine', 'college' => 'School of Medicine', 'degree_level' => 'MD', 'duration_years' => 6, 'study_modes' => ['regular'], 'campus' => 'Hospital Campus'],
                ['name' => 'Nursing', 'faculty' => 'School of Nursing', 'level' => 'BSc', 'study_modes' => 'Regular, Extension'],
                'Midwifery',
            ],
        ];
    }

    public function test_import_creates_full_university_page(): void
    {
        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/universities/import', $this->samplePage());

        $res->assertOk()->assertJsonPath('data.summary.created', 1);

        $u = University::where('slug', 'adama-general-hospital-medical-college')->firstOrFail();
        $this->assertSame('Public', $u->institution_type);
        $this->assertSame('Medium', $u->cost_of_living_index);
        $this->assertSame('https://aghmc.edu.et', $u->official_website);
        $this->assertSame(2, $u->campuses()->count());
        $this->assertSame(['Bishoftu', 'Mojo'], $u->travelRoute->major_transit_cities);
        $this->assertSame(1, $u->socialMediaHandles()->count());

        $programs = $u->programs()->with('campus')->get();
        $this->assertCount(3, $programs);
        $this->assertSame('Bachelor', $programs[0]->degree_level);
        $this->assertSame('Hospital Campus', $programs[0]->campus->campus_name);
        $this->assertSame(['Regular', 'Extension'], $programs[1]->study_modes);
        $this->assertSame('School of Nursing', $programs[1]->college);
    }

    public function test_dry_run_saves_nothing(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/universities/import?dry_run=1', ['universities' => [$this->samplePage()]])
            ->assertOk()
            ->assertJsonPath('data.dry_run', true)
            ->assertJsonPath('data.summary.created', 1);

        $this->assertFalse(University::where('slug', 'adama-general-hospital-medical-college')->exists());
    }

    public function test_invalid_item_blocks_whole_batch(): void
    {
        $bad = ['name_en' => 'Broken U', 'programs' => [['name' => 'X', 'degree_level' => 'Wizard']]];

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/universities/import', [$this->samplePage(), $bad]);

        $res->assertStatus(422)->assertJsonPath('data.errors.0.index', 1);
        $this->assertSame(0, University::count());
    }

    public function test_partial_reimport_keeps_other_sections_and_program_ids(): void
    {
        $this->actingAs($this->admin, 'sanctum')->postJson('/api/v1/universities/import', $this->samplePage())->assertOk();
        $u = University::where('slug', 'adama-general-hospital-medical-college')->first();
        $nursingId = $u->programs()->where('name', 'Nursing')->value('id');

        $this->actingAs($this->admin, 'sanctum')->postJson('/api/v1/universities/import', [
            'slug' => $u->slug,
            'programs' => [
                ['name' => 'Nursing', 'degree_level' => 'Bachelor', 'duration_years' => 4],
                ['name' => 'Public Health', 'degree_level' => 'Master'],
            ],
        ])->assertOk()->assertJsonPath('data.summary.updated', 1);

        $u->refresh();
        $this->assertSame(2, $u->campuses()->count(), 'campuses untouched when key is absent');
        $this->assertSame(2, $u->programs()->count());
        $this->assertSame($nursingId, $u->programs()->where('name', 'Nursing')->value('id'));
        $this->assertSame('A medical college in Adama.', $u->description);
    }

    public function test_export_round_trips(): void
    {
        $this->actingAs($this->admin, 'sanctum')->postJson('/api/v1/universities/import', $this->samplePage())->assertOk();

        $export = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/universities/adama-general-hospital-medical-college/export')
            ->assertOk()->json('data');

        $this->assertSame('Adama General Hospital Medical College', $export['name_en']);
        $this->assertCount(3, $export['programs']);
        $this->assertSame('Hospital Campus', $export['programs'][0]['campus']);
        $this->assertSame([['platform' => 'Telegram', 'url' => 'https://t.me/aghmc']], $export['social_media']);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/universities/import', $export)
            ->assertOk()->assertJsonPath('data.summary.updated', 1);
    }

    public function test_public_detail_and_programs_endpoint_hide_inactive(): void
    {
        $page = $this->samplePage();
        $page['programs'][] = ['name' => 'Old Program', 'degree_level' => 'Diploma', 'is_active' => false];
        $this->actingAs($this->admin, 'sanctum')->postJson('/api/v1/universities/import', $page)->assertOk();

        $this->app['auth']->forgetGuards();

        $this->getJson('/api/v1/universities/adama-general-hospital-medical-college/programs')
            ->assertOk()->assertJsonCount(3, 'data');

        $this->getJson('/api/v1/universities/adama-general-hospital-medical-college')
            ->assertOk()->assertJsonCount(3, 'data.programs');
    }

    public function test_programs_sync_endpoint(): void
    {
        $this->actingAs($this->admin, 'sanctum')->postJson('/api/v1/universities/import', $this->samplePage())->assertOk();

        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/universities/adama-general-hospital-medical-college/programs', [
                'programs' => [['name' => 'Anesthesia', 'degree_level' => 'Bachelor', 'campus' => 'Nowhere']],
            ])->assertStatus(422);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/universities/adama-general-hospital-medical-college/programs', [
                'programs' => [['name' => 'Anesthesia', 'degree_level' => 'Bachelor', 'campus' => 'Main Campus']],
            ])->assertOk()->assertJsonPath('data.programs.0.campus', 'Main Campus');

        $this->assertSame(1, UniversityProgram::count());
    }

    public function test_import_requires_staff(): void
    {
        $this->postJson('/api/v1/universities/import', $this->samplePage())->assertStatus(401);
    }

    public function test_admin_universities_index_does_not_serialize_unloaded_detail_relations(): void
    {
        University::create([
            'name_en' => 'Test University',
            'name_am' => 'Test University',
            'institution_type' => 'Public',
            'is_published' => false,
        ]);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/universities?include_unpublished=1&page=1&per_page=100')
            ->assertOk()
            ->assertJsonPath('data.0.name_en', 'Test University')
            ->assertJsonPath('data.0.campuses', [])
            ->assertJsonPath('data.0.travel_route', null)
            ->assertJsonPath('data.0.social_media_handles', [])
            ->assertJsonPath('data.0.gallery', [])
            ->assertJsonPath('data.0.programs', []);
    }

    // ─── Schema (SQLite test DB) ──────────────────────────────────────

    private function createTables(): void
    {
        Schema::create('roles', function ($t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->timestamps();
        });
        Schema::create('universities', function ($t) {
            $t->id();
            foreach (['name_en', 'name_am', 'slug', 'short_name', 'logo', 'cover_image', 'city', 'region', 'address',
                'email', 'phone', 'phone_alternative', 'institution_type', 'official_website', 'cost_of_living_index'] as $c) {
                $t->string($c)->nullable();
            }
            foreach (['description', 'history', 'mission', 'vision', 'weather_description', 'cafe_quality_info',
                'restroom_condition', 'utilities_status', 'general_notes'] as $c) {
                $t->text($c)->nullable();
            }
            $t->decimal('latitude', 10, 7)->nullable();
            $t->decimal('longitude', 10, 7)->nullable();
            $t->integer('generation')->nullable();
            $t->decimal('distance_from_aa_km', 8, 2)->nullable();
            $t->boolean('is_published')->default(true);
            $t->unsignedSmallInteger('established_year')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('users', function ($t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('password');
            $t->unsignedBigInteger('role_id')->nullable();
            $t->unsignedBigInteger('university_id')->nullable();
            $t->boolean('is_active')->default(true);
            $t->rememberToken();
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('campuses', function ($t) {
            $t->id();
            $t->foreignId('university_id');
            $t->string('campus_name');
            $t->string('city');
            $t->text('departments_summary')->nullable();
            $t->string('address')->nullable();
            $t->decimal('latitude', 10, 7)->nullable();
            $t->decimal('longitude', 10, 7)->nullable();
            $t->text('description')->nullable();
            $t->text('facilities')->nullable();
            $t->string('map_url')->nullable();
            $t->unsignedInteger('sort_order')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('travel_routes', function ($t) {
            $t->id();
            $t->foreignId('university_id');
            $t->string('primary_transport');
            $t->string('aa_departure_terminal')->nullable();
            $t->json('major_transit_cities')->nullable();
            $t->string('estimated_duration')->nullable();
            $t->text('travel_tips')->nullable();
            $t->decimal('estimated_cost', 10, 2)->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('social_media_handles', function ($t) {
            $t->id();
            $t->foreignId('university_id');
            $t->string('platform_name');
            $t->string('handle_url');
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('university_galleries', function ($t) {
            $t->id();
            $t->foreignId('university_id');
            $t->string('image_url');
            $t->string('caption')->nullable();
            $t->string('alt_text')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('personal_access_tokens', function ($t) {
            $t->id();
            $t->morphs('tokenable');
            $t->string('name');
            $t->string('token', 64)->unique();
            $t->text('abilities')->nullable();
            $t->timestamp('last_used_at')->nullable();
            $t->timestamps();
        });
        (include database_path('migrations/2026_12_21_000001_create_university_programs_table.php'))->up();
    }
}
