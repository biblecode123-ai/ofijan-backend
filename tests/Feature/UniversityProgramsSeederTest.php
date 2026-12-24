<?php

namespace Tests\Feature;

use App\Models\University;
use App\Models\UniversityProgram;
use Database\Seeders\UniversityProgramsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UniversityProgramsSeederTest extends TestCase
{
    use RefreshDatabase;


    public function test_bahir_dar_postgraduate_programs_are_seeded_with_levels_and_colleges(): void
    {
        $university = University::query()->create([
            'name_en' => 'Bahir Dar University',
            'slug' => 'bahir-dar-university',
            'institution_type' => 'Public',
        ]);

        $this->seed(UniversityProgramsSeeder::class);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $university->id,
            'name' => 'Hydraulic Engineering',
            'college' => 'Bahir Dar Institute of Technology',
            'degree_level' => 'Master',
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $university->id,
            'name' => 'Public Health',
            'college' => 'College of Medicine and Health Sciences',
            'degree_level' => 'PhD',
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $university->id,
            'name' => 'Doctor of Nursing Practice',
            'degree_level' => 'Doctoral Professional',
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $university->id,
            'name' => 'Urologic Surgery',
            'degree_level' => 'Subspecialty',
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $university->id,
            'name' => 'General Surgery',
            'college' => 'College of Medicine and Health Sciences',
            'degree_level' => 'Specialty',
        ]);
    }

    public function test_seeder_is_additive_idempotent_and_preserves_cms_controls(): void
    {
        $university = University::query()->create([
            'name_en' => 'Addis Ababa University',
            'slug' => 'addis-ababa-university',
            'institution_type' => 'Public',
        ]);

        $manualProgram = UniversityProgram::query()->create([
            'university_id' => $university->id,
            'name' => 'CMS-only program retained by seeder test',
            'degree_level' => 'Bachelor',
            'is_active' => false,
            'sort_order' => 900,
        ]);

        $this->seed(UniversityProgramsSeeder::class);

        $firstCount = UniversityProgram::query()
            ->where('university_id', $university->id)
            ->count();

        $this->assertGreaterThan(1, $firstCount);
        $this->assertDatabaseHas('university_programs', [
            'id' => $manualProgram->id,
            'university_id' => $university->id,
            'name' => 'CMS-only program retained by seeder test',
            'is_active' => 0,
            'sort_order' => 900,
        ]);

        $this->seed(UniversityProgramsSeeder::class);

        $this->assertSame(
            $firstCount,
            UniversityProgram::query()->where('university_id', $university->id)->count(),
            'Running the seeder twice must not create duplicate programs.'
        );
    }
    public function test_aau_68_entry_admissions_list_and_aastu_mba_pathways_are_seeded(): void
    {
        $aau = University::query()->create([
            'name_en' => 'Addis Ababa University',
            'slug' => 'addis-ababa-university',
            'institution_type' => 'Public',
        ]);

        $aastu = University::query()->create([
            'name_en' => 'Addis Ababa Science and Technology University',
            'slug' => 'addis-ababa-science-technology-university',
            'institution_type' => 'Public',
        ]);

        $haramaya = University::query()->create([
            'name_en' => 'Haramaya University',
            'slug' => 'haramaya-university',
            'institution_type' => 'Public',
        ]);

        $this->seed(UniversityProgramsSeeder::class);

        $this->assertSame(
            68,
            UniversityProgram::query()->where('university_id', $aau->id)->count(),
            'AAU admissions page currently publishes 68 entries, including two freshman streams.'
        );

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $aau->id,
            'name' => 'Natural Science Freshman Program',
            'degree_level' => 'Bachelor',
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $aastu->id,
            'name' => 'MBA - Industrial Management',
            'degree_level' => 'Master',
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $aastu->id,
            'name' => 'MBA - Construction Management',
            'degree_level' => 'Master',
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $haramaya->id,
            'name' => 'Artificial Intelligence',
            'degree_level' => 'Master',
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $haramaya->id,
            'name' => 'Doctor of Public Health',
            'degree_level' => 'Doctoral Professional',
        ]);

        $this->assertContains('Doctoral Professional', UniversityProgram::DEGREE_LEVELS);
        $this->assertContains('Subspecialty', UniversityProgram::DEGREE_LEVELS);
    }


    public function test_second_batch_university_catalogues_are_seeded_by_exact_slug(): void
    {
        $universities = [
            'jimma-university' => ['Jimma University', 'Law', 'Bachelor'],
            'dire-dawa-university' => ['Dire Dawa University', 'Software Engineering', 'Bachelor'],
            'dilla-university' => ['Dilla University', 'Computer Science and Networking', 'Master'],
            'debre-berhan-university' => ['Debre Berhan University', 'Doctor of Business Administration', 'Doctoral Professional'],
            'oda-bultum-university' => ['Oda Bultum University', 'Land Administration', 'Bachelor'],
            'salale-university' => ['Salale University', 'International Trade and Investment Law', 'Master'],
        ];

        foreach ($universities as $slug => [$name, $program, $level]) {
            University::query()->create([
                'name_en' => $name,
                'slug' => $slug,
                'institution_type' => 'Public',
            ]);
        }

        $this->seed(UniversityProgramsSeeder::class);

        foreach ($universities as $slug => [$name, $program, $level]) {
            $university = University::query()->where('slug', $slug)->firstOrFail();

            $this->assertDatabaseHas('university_programs', [
                'university_id' => $university->id,
                'name' => $program,
                'degree_level' => $level,
            ]);

            $this->assertGreaterThan(
                5,
                UniversityProgram::query()->where('university_id', $university->id)->count(),
                "Expected source-backed catalogue entries for {$name}."
            );
        }
    }


    public function test_bahir_dar_undergraduate_programs_and_verified_study_modes_are_seeded(): void
    {
        $university = University::query()->create([
            'name_en' => 'Bahir Dar University',
            'slug' => 'bahir-dar-university',
            'institution_type' => 'Public',
        ]);

        $this->seed(UniversityProgramsSeeder::class);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $university->id,
            'name' => 'Accounting and Finance',
            'degree_level' => 'Bachelor',
            'college' => 'College of Business and Economics',
        ]);

        $businessProgram = UniversityProgram::query()
            ->where('university_id', $university->id)
            ->where('name', 'Accounting and Finance')
            ->where('degree_level', 'Bachelor')
            ->firstOrFail();

        $this->assertEqualsCanonicalizing(
            ['Regular', 'Extension', 'Summer', 'Distance'],
            $businessProgram->study_modes
        );

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $university->id,
            'name' => 'Computer Science',
            'degree_level' => 'Bachelor',
            'college' => 'Faculty of Computing',
        ]);

        $computerScience = UniversityProgram::query()
            ->where('university_id', $university->id)
            ->where('name', 'Computer Science')
            ->where('degree_level', 'Bachelor')
            ->firstOrFail();

        $this->assertEqualsCanonicalizing(['Extension', 'Summer'], $computerScience->study_modes);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $university->id,
            'name' => 'Tourism Management',
            'degree_level' => 'Bachelor',
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $university->id,
            'name' => 'Hotel Management',
            'degree_level' => 'Bachelor',
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $university->id,
            'name' => 'Law',
            'degree_level' => 'Bachelor',
            'college' => 'Law',
        ]);

        $this->assertSame(
            1,
            UniversityProgram::query()
                ->where('university_id', $university->id)
                ->where('name', 'Accounting and Finance')
                ->where('degree_level', 'Bachelor')
                ->count(),
            'A program offered in multiple modes must be represented once, with multiple study_modes.'
        );

        $this->assertGreaterThan(
            30,
            UniversityProgram::query()
                ->where('university_id', $university->id)
                ->where('degree_level', 'Bachelor')
                ->count(),
            'Expected the source-backed undergraduate catalogue, not only postgraduate entries.'
        );
    }


}
