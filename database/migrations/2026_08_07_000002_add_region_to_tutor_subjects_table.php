<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add a nullable `region` column to tutor_subjects.
     *
     * A tutor's selected region (from the apply form's GPS/map LocationPicker)
     * is persisted per subject row so the marketplace can filter "Nearby
     * tutors" by region and surface regional subjects on profile cards —
     * not just in the form.
     *
     * Existing approved tutors are backfilled from their profile's region so
     * the new badges/filters work immediately without re-approving.
     */
    public function up(): void
    {
        Schema::table('tutor_subjects', function (Blueprint $table) {
            $table->string('region')->nullable()->after('grade_levels')->index();
        });

        // Backfill already-approved tutors: their region already lives on
        // tutor_profiles, copy it down to each subject row. Subquery form is
        // portable across MySQL and SQLite (UPDATE ... JOIN is MySQL-only).
        DB::table('tutor_subjects')
            ->whereNull('region')
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('tutor_profiles')
                    ->whereColumn('tutor_profiles.id', 'tutor_subjects.tutor_profile_id')
                    ->whereNotNull('tutor_profiles.region');
            })
            ->update(['region' => DB::raw('(SELECT region FROM tutor_profiles WHERE tutor_profiles.id = tutor_subjects.tutor_profile_id)')]);
    }

    public function down(): void
    {
        Schema::table('tutor_subjects', function (Blueprint $table) {
            $table->dropIndex(['region']);
            $table->dropColumn('region');
        });
    }
};
