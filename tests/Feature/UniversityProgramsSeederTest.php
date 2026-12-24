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

        $this->assertSame(
            66,
            UniversityProgram::query()->where('university_id', $aau->id)->whereNotNull('college')->count(),
            'All 66 degree programs should have a verified academic-unit mapping.'
        );

        $this->assertSame(
            2,
            UniversityProgram::query()->where('university_id', $aau->id)->whereNull('college')->count(),
            'The two freshman placement streams must remain unassigned rather than being given an invented college.'
        );

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $aau->id,
            'name' => 'Doctor of Medicine',
            'college' => 'College of Health Sciences',
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $aau->id,
            'name' => 'Accounting and Finance',
            'college' => 'College of Business and Economics',
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $aau->id,
            'name' => 'Exercise and Sport Science',
            'college' => 'College of Education and Language Studies',
        ]);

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



    public function test_aau_only_seeds_registrar_verified_undergraduate_study_modes_and_preserves_existing_modes(): void
    {
        $aau = University::query()->create([
            'name_en' => 'Addis Ababa University',
            'slug' => 'addis-ababa-university',
            'institution_type' => 'Public',
        ]);

        $manualModeProgram = UniversityProgram::query()->create([
            'university_id' => $aau->id,
            'name' => 'Computer Science',
            'degree_level' => 'Bachelor',
            'study_modes' => ['Distance'],
        ]);

        $this->seed(UniversityProgramsSeeder::class);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $aau->id,
            'name' => 'Doctor of Medicine',
            'degree_level' => 'Bachelor',
            'study_modes' => json_encode(['Regular']),
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $aau->id,
            'name' => 'Computer Science',
            'degree_level' => 'Bachelor',
            'study_modes' => json_encode(['Distance']),
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $aau->id,
            'name' => 'Civil Engineering',
            'degree_level' => 'Bachelor',
            'study_modes' => json_encode(['Regular', 'Extension']),
        ]);

        $this->assertDatabaseHas('university_programs', [
            'university_id' => $aau->id,
            'name' => 'Natural Science Freshman Program',
            'degree_level' => 'Bachelor',
            'study_modes' => null,
        ]);

        $this->assertSame(
            38,
            UniversityProgram::query()->where('university_id', $aau->id)->whereNotNull('study_modes')->count(),
            'Only the explicitly mapped Registrar-verified AAU programs should receive study modes.'
        );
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


    public function test_verified_college_mappings_fill_blanks_and_preserve_existing_manual_values(): void
    {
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
        $amu = University::query()->create([
            'name_en' => 'Arba Minch University',
            'slug' => 'arba-minch-university',
            'institution_type' => 'Public',
        ]);

        $blankCollegeProgram = UniversityProgram::query()->create([
            'university_id' => $aastu->id,
            'name' => 'Architecture',
            'degree_level' => 'Bachelor',
            'college' => null,
            'is_active' => false,
            'sort_order' => 777,
        ]);
        $manualCollegeProgram = UniversityProgram::query()->create([
            'university_id' => $aastu->id,
            'name' => 'Software Engineering',
            'degree_level' => 'Bachelor',
            'college' => 'Manually maintained college label',
        ]);

        $this->seed(UniversityProgramsSeeder::class);

        $this->assertDatabaseHas('university_programs', [
            'id' => $blankCollegeProgram->id,
            'college' => 'College of Engineering',
            'is_active' => 0,
            'sort_order' => 777,
        ]);
        $this->assertDatabaseHas('university_programs', [
            'id' => $manualCollegeProgram->id,
            'college' => 'Manually maintained college label',
        ]);
        $this->assertDatabaseHas('university_programs', [
            'university_id' => $aastu->id,
            'name' => 'Biotechnology',
            'college' => 'College of Natural and Applied Sciences',
            'degree_level' => 'Bachelor',
        ]);
        $this->assertDatabaseHas('university_programs', [
            'university_id' => $haramaya->id,
            'name' => 'Agribusiness and Value Chain Management',
            'college' => 'College of Agriculture and Environmental Sciences',
            'degree_level' => 'Bachelor',
        ]);
        $this->assertDatabaseHas('university_programs', [
            'university_id' => $amu->id,
            'name' => 'Ethiopian Languages and Literature - Gammotho',
            'college' => 'College of Social Sciences and Humanities',
            'degree_level' => 'Bachelor',
        ]);
        $this->assertDatabaseHas('university_programs', [
            'university_id' => $amu->id,
            'name' => 'Special Needs and Inclusive Education',
            'college' => 'School of Pedagogical and Behavioral Sciences',
            'degree_level' => 'Bachelor',
        ]);
        $this->assertDatabaseHas('university_programs', [
            'university_id' => $amu->id,
            'name' => 'Educational Planning and Management',
            'college' => 'School of Pedagogical and Behavioral Sciences',
            'degree_level' => 'Bachelor',
        ]);
        $this->assertDatabaseHas('university_programs', [
            'university_id' => $amu->id,
            'name' => 'Geoinformatics',
            'college' => 'College of Social Sciences and Humanities',
            'degree_level' => 'Master',
        ]);
        $this->assertDatabaseHas('university_programs', [
            'university_id' => $amu->id,
            'name' => 'Water Supply and Sanitary Engineering',
            'college' => 'Faculty of Water Supply and Environmental Engineering',
            'degree_level' => 'Master',
        ]);
        $this->assertDatabaseHas('university_programs', [
            'university_id' => $amu->id,
            'name' => 'Disaster Risk Management',
            'college' => 'College of Social Sciences and Humanities',
            'degree_level' => 'PhD',
        ]);
    }

}
