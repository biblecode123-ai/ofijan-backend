<?php

namespace Tests\Feature;

use App\Models\ShowcasedStudent;
use App\Models\TutorGrade;
use App\Models\TutorMarketplace\TutorSubject;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Smoke test for the public tutor marketplace endpoint.
 *
 * The point of this test is regression protection: getMarketplace() eager-loads
 * relations (student, grades, subjects + showcased_students.tutorProfile.grades).
 * If one of those relations is ever removed/renamed, Laravel throws a
 * RelationNotFoundException and the whole endpoint 500s — this test makes that
 * fail loudly instead of silently breaking the page.
 *
 * NOTE: this mirrors the ContentEndpointsSmokeTest pattern — tables are
 * hand-created rather than using RefreshDatabase, because the migration chain
 * contains MySQL-only ALTER ... MODIFY COLUMN statements that cannot run on the
 * sqlite :memory: test database.
 */
class TutorMarketplaceSmokeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->createTablesIfMissing();
        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        parent::tearDown();
    }

    // ─── Minimal schema (subset of the real migrations, sqlite-safe) ───────

    private function createTablesIfMissing(): void
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function ($table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('role')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('tutor_profiles')) {
            Schema::create('tutor_profiles', function ($table) {
                $table->id();
                $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
                $table->text('bio')->nullable();
                $table->string('status')->default('inactive');
                $table->decimal('hourly_rate', 10, 2)->nullable();
                $table->string('currency', 3)->default('ETB');
                // From 2026_07_25_300100 — the marketplace showcase ordering
                // ranks by COALESCE(average_rating, 0), so the column must exist.
                $table->decimal('average_rating', 3, 2)->default(0);
                $table->unsignedInteger('total_reviews')->default(0);
                $table->unsignedInteger('total_sessions')->default(0);
                $table->unsignedInteger('years_experience')->default(0);
                // From 2026_07_25_300100 — GPS + location columns power the
                // "Nearby tutors" distance sort (lat/lng from the student's
                // request-form LocationPicker).
                $table->decimal('gps_latitude', 10, 8)->nullable();
                $table->decimal('gps_longitude', 11, 8)->nullable();
                $table->unsignedInteger('travel_radius_km')->nullable();
                $table->string('country')->nullable();
                $table->string('region')->nullable();
                $table->string('city')->nullable();
                $table->string('area')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->unique('student_id');
            });
        }

        if (!Schema::hasTable('tutor_grades')) {
            Schema::create('tutor_grades', function ($table) {
                $table->id();
                $table->foreignId('tutor_profile_id')->constrained('tutor_profiles')->cascadeOnDelete();
                $table->tinyInteger('grade_level');
                $table->decimal('hourly_rate', 10, 2)->nullable();
                $table->boolean('is_negotiable')->default(false);
                $table->timestamps();
                $table->softDeletes();
                $table->unique(['tutor_profile_id', 'grade_level']);
            });
        }

        if (!Schema::hasTable('tutor_subjects')) {
            Schema::create('tutor_subjects', function ($table) {
                $table->id();
                $table->foreignId('tutor_profile_id')->constrained('tutor_profiles')->cascadeOnDelete();
                $table->string('subject_name');
                $table->json('grade_levels')->nullable();
                // From 2026_08_07_000002 — region persists per subject row and
                // powers the marketplace region filter / regional subject badges.
                $table->string('region')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('showcased_students')) {
            Schema::create('showcased_students', function ($table) {
                $table->id();
                $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
                $table->string('profile_type');
                $table->foreignId('tutor_profile_id')->nullable()->constrained('tutor_profiles')->nullOnDelete();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->string('status')->default('active');
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    // ─── Helpers ───────────────────────────────────────────────────────────

    private function createActiveTutor(array $overrides = []): TutorProfile
    {
        $user = User::create([
            'name' => 'Smoke Test Tutor',
            'email' => 'smoke-' . uniqid() . '@example.com',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        // TutorProfile's $fillable is intentionally minimal (student_id, bio,
        // status), so use forceFill to persist schema columns like region and
        // gps_latitude/gps_longitude — exactly as the real profile rows carry.
        $tutor = new TutorProfile();
        $tutor->forceFill(array_merge([
            'student_id' => $user->id,
            'bio' => 'Smoke test bio',
            'status' => 'active',
        ], $overrides));
        $tutor->save();

        return $tutor;
    }

    // ─── Tests ─────────────────────────────────────────────────────────────

    /** @test */
    public function marketplace_returns_200_with_paginator_shape()
    {
        $tutor = $this->createActiveTutor();
        TutorGrade::create([
            'tutor_profile_id' => $tutor->id,
            'grade_level' => 9,
            'hourly_rate' => 150,
            'is_negotiable' => false,
        ]);
        TutorSubject::create([
            'tutor_profile_id' => $tutor->id,
            'subject_name' => 'Mathematics',
            'grade_levels' => ['6', '9'],
            'is_active' => true,
        ]);

        ShowcasedStudent::create([
            'student_id' => $tutor->student_id,
            'profile_type' => 'competition',
            'tutor_profile_id' => $tutor->id,
            'status' => 'active',
        ]);

        $response = $this->getJson('/api/v1/tutors/marketplace');

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        // Both halves of the payload must be Laravel paginators.
        $tutors = $response->json('data.tutors');
        $this->assertIsArray($tutors, 'data.tutors must be a paginator object.');
        $this->assertArrayHasKey('data', $tutors, 'Paginator must expose a data array.');
        $this->assertArrayHasKey('total', $tutors, 'Paginator must expose total.');
        $this->assertArrayHasKey('current_page', $tutors, 'Paginator must expose current_page.');
        $this->assertArrayHasKey('per_page', $tutors, 'Paginator must expose per_page.');

        $showcases = $response->json('data.showcases');
        $this->assertIsArray($showcases, 'data.showcases must be a paginator object.');
        $this->assertArrayHasKey('data', $showcases, 'Showcase paginator must expose a data array.');
        $this->assertArrayHasKey('total', $showcases, 'Showcase paginator must expose total.');

        // The seeded tutor must appear with its eager-loaded relations intact.
        $tutorItem = collect($tutors['data'])->firstWhere('id', $tutor->id);
        $this->assertNotNull($tutorItem, 'Seeded tutor should appear in the marketplace.');
        $this->assertEquals('Smoke Test Tutor', $tutorItem['student']['name'] ?? null,
            'student relation must be loaded.');
        $this->assertNotEmpty($tutorItem['grades'], 'grades relation must be loaded.');
        $this->assertEquals('Mathematics', $tutorItem['subjects'][0]['subject_name'] ?? null,
            'subjects relation must be loaded.');

        // The showcased student must appear with its tutorProfile.grades chain.
        $showcaseItem = collect($showcases['data'])->firstWhere('tutor_profile_id', $tutor->id);
        $this->assertNotNull($showcaseItem, 'Seeded showcase should appear in the marketplace.');
        $this->assertNotEmpty($showcaseItem['tutor_profile']['grades'] ?? [],
            'tutorProfile.grades nested relation must be loaded.');
    }

    /** @test */
    public function inactive_tutors_are_excluded_from_the_marketplace()
    {
        $this->createActiveTutor();
        $this->createActiveTutor(['status' => 'inactive']);

        $response = $this->getJson('/api/v1/tutors/marketplace');

        $response->assertStatus(200);
        $tutors = $response->json('data.tutors.data');

        $this->assertCount(1, $tutors, 'Only the active tutor should be listed.');
    }

    /** @test */
    public function marketplace_returns_200_even_with_no_tutors()
    {
        $response = $this->getJson('/api/v1/tutors/marketplace');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.tutors.data', [])
            ->assertJsonPath('data.showcases.data', []);
    }

    /** @test */
    public function marketplace_sorts_by_haversine_distance_when_gps_provided()
    {
        // Student coordinates — Addis Ababa city centre (~9.03, 38.74).
        $near = $this->createActiveTutor([
            'region' => 'Addis Ababa, Ethiopia',
            'gps_latitude' => 9.02,
            'gps_longitude' => 38.75,
        ]);
        $far = $this->createActiveTutor([
            'region' => 'Addis Ababa, Ethiopia',
            'gps_latitude' => 13.50,
            'gps_longitude' => 39.50,
        ]);
        // Same region but no coordinates — must sort last, with null distance.
        $noGps = $this->createActiveTutor(['region' => 'Addis Ababa, Ethiopia']);

        $response = $this->getJson('/api/v1/tutors/marketplace?region=Addis+Ababa&lat=9.03&lng=38.74');

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $tutors = collect($response->json('data.tutors.data'));
        $this->assertCount(3, $tutors, 'All region-matching tutors must be returned.');

        $nearItem = $tutors->firstWhere('id', $near->id);
        $farItem = $tutors->firstWhere('id', $far->id);
        $noGpsItem = $tutors->firstWhere('id', $noGps->id);

        $this->assertNotNull($nearItem, 'Near tutor should be present.');
        $this->assertNotNull($farItem, 'Far tutor should be present.');
        $this->assertNotNull($noGpsItem, 'Tutor without GPS should be present.');

        // Haversine distance must be attached, and the nearer tutor closer.
        $this->assertArrayHasKey('distance_km', $nearItem, 'distance_km must be exposed.');
        $this->assertNotNull($nearItem['distance_km']);
        $this->assertNotNull($farItem['distance_km']);
        $this->assertLessThan(
            (float) $farItem['distance_km'],
            (float) $nearItem['distance_km'],
            'Nearer tutor must have the smaller distance.'
        );

        // Tutors without coordinates land last with a null distance.
        $this->assertNull($noGpsItem['distance_km'], 'Tutor without GPS has null distance.');
        $this->assertEquals($noGps->id, $tutors->last()['id'], 'No-GPS tutor must sort last.');

        // The distance sort must survive pagination — first item is nearest.
        $this->assertEquals($near->id, $tutors->first()['id'], 'Nearest tutor must be first.');
    }

    // ─── GET /tutors/subjects?region= (regional mother-tongue curriculum) ──

    private function createSubjectTutor(array $gradeLevels): TutorProfile
    {
        $tutor = $this->createActiveTutor();
        TutorSubject::create([
            'tutor_profile_id' => $tutor->id,
            'subject_name' => 'Mathematics',
            'grade_levels' => $gradeLevels,
            'is_active' => true,
        ]);
        return $tutor;
    }

    /** @test */
    public function get_subjects_with_region_appends_mother_tongue_for_grades_6_to_8()
    {
        $this->createSubjectTutor(['6', '7', '8', '9']);

        // Ethiopian primary grades (6–8) are region-based: Oromia gets its
        // mother-tongue subject appended to the registered-subject list.
        $response = $this->getJson('/api/v1/tutors/subjects?grade_level=6&region=Oromia Region, Ethiopia');
        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $subjects = $response->json('data');
        $this->assertIsArray($subjects, 'data must be the subject array.');
        $this->assertContains('Mathematics', $subjects, 'Registered subjects must be returned.');
        $this->assertContains('Afaan Oromoo', $subjects, 'Grade 6 + Oromia must include Afaan Oromoo.');

        // Grade 7 and 8 behave the same way.
        foreach (['7', '8'] as $grade) {
            $res = $this->getJson("/api/v1/tutors/subjects?grade_level={$grade}&region=Oromia");
            $res->assertStatus(200);
            $this->assertContains('Afaan Oromoo', $res->json('data'), "Grade {$grade} + Oromia must include Afaan Oromoo.");
        }
    }

    /** @test */
    public function get_subjects_does_not_append_mother_tongue_for_grades_9_to_12()
    {
        $this->createSubjectTutor(['6', '9', '10', '11', '12']);

        // Secondary grades use a national curriculum — no regional subject.
        foreach (['9', '10', '11', '12'] as $grade) {
            $response = $this->getJson("/api/v1/tutors/subjects?grade_level={$grade}&region=Oromia Region, Ethiopia");
            $response->assertStatus(200)
                ->assertJsonPath('success', true);

            $subjects = $response->json('data');
            $this->assertContains('Mathematics', $subjects, "Grade {$grade} must return registered subjects.");
            $this->assertNotContains('Afaan Oromoo', $subjects, "Grade {$grade} must NOT include the regional mother-tongue subject.");
        }
    }

    /** @test */
    public function get_subjects_region_matching_tolerates_spellings_and_other_regions()
    {
        $this->createSubjectTutor(['6']);

        // Oromiya (alternate spelling) still maps to Afaan Oromoo.
        $res = $this->getJson('/api/v1/tutors/subjects?grade_level=6&region=Oromiya');
        $res->assertStatus(200);
        $this->assertContains('Afaan Oromoo', $res->json('data'), 'Oromiya spelling must match.');

        // Tigray maps to Tigrigna.
        $res = $this->getJson('/api/v1/tutors/subjects?grade_level=6&region=Tigray Region');
        $res->assertStatus(200);
        $this->assertContains('Tigrigna', $res->json('data'), 'Tigray must include Tigrigna.');

        // A geocoder-style full label works (fragment match, case-insensitive).
        $res = $this->getJson('/api/v1/tutors/subjects?grade_level=6&region=ADDIS%20ABABA%2C%20ETHIOPIA');
        $res->assertStatus(200);
        $this->assertContains('Amharic', $res->json('data'), 'Addis Ababa must include Amharic.');
    }

    /** @test */
    public function get_subjects_multi_language_regions_return_all_mother_tongues()
    {
        $this->createSubjectTutor(['6']);

        // Gambela teaches Nuer, Anuak and Majang — all three must appear.
        $res = $this->getJson('/api/v1/tutors/subjects?grade_level=6&region=Gambela Region');
        $res->assertStatus(200);
        $data = $res->json('data');
        foreach (['Nuer Language', 'Anuak Language', 'Majang Language'] as $subject) {
            $this->assertContains($subject, $data, "Gambela must include {$subject}.");
        }

        // Benishangul-Gumuz teaches Berta, Gumuz, Shinasha and Komo.
        $res = $this->getJson('/api/v1/tutors/subjects?grade_level=6&region=Benishangul-Gumuz Region');
        $res->assertStatus(200);
        $data = $res->json('data');
        foreach (['Berta Language', 'Gumuz Language', 'Shinasha Language', 'Komo Language'] as $subject) {
            $this->assertContains($subject, $data, "Benishangul-Gumuz must include {$subject}.");
        }

        // Harari region (and the Harar spelling) maps to Harari Language.
        $res = $this->getJson('/api/v1/tutors/subjects?grade_level=6&region=Harari Region');
        $res->assertStatus(200);
        $this->assertContains('Harari Language', $res->json('data'), 'Harari must include Harari Language.');
    }

    /** @test */
    public function get_subjects_without_region_does_not_append_mother_tongue()
    {
        $this->createSubjectTutor(['6']);

        // No region provided — nothing regional is appended for grade 6.
        $response = $this->getJson('/api/v1/tutors/subjects?grade_level=6');
        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $subjects = $response->json('data');
        $this->assertContains('Mathematics', $subjects);
        $this->assertNotContains('Afaan Oromoo', $subjects, 'Without a region, no mother-tongue subject is appended.');
    }
}
