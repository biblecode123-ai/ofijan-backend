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
}
