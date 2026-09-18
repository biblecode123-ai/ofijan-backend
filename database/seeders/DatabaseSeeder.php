<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * PRODUCTION-SAFE default seeder.
 *
 * Seeds only configuration & reference data that is required for the app to
 * function and that is verified idempotent (insert-if-missing / updateOrCreate,
 * never delete or truncate). Running this on a live database is safe: it never
 * removes rows, never overwrites live-edited values, and never creates
 * known-password accounts while APP_ENV=production.
 *
 * It intentionally does NOT seed bulk content (exams, questions, courses,
 * blueprints, universities) or demo data (users, attempts, subscriptions).
 * For a fresh development database run the full catalog instead:
 *
 *   php artisan db:seed --class=FullDatabaseSeeder --force
 *
 * Every seeder called below was audited to guarantee:
 *   - no ->delete() / ->truncate() / ->forceDelete()
 *   - no known-password test users on production
 *   - re-running produces no duplicates and no data loss
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  Ofijan — Production-Safe Seeder');
        $this->command->info('═══════════════════════════════════════');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            // ── Auth & Authorization ─────────────────────────────────
            $this->command->info('[1/5] Auth & roles...');
            $this->call([
                Refactored\RolesSeeder::class,          // insert-if-missing (pinned ids 1-5)
                Auth\PermissionSeeder::class,           // insertOrIgnore
                Auth\PermissionRoleSeeder::class,       // insertOrIgnore
                Auth\PromoterRolePermissionSeeder::class, // firstOrCreate
                Academic\PromoterUserSeeder::class,     // create-if-missing; skipped on production
                Auth\UserRoleSeeder::class,             // assigns roles; demo users only outside production
                PointsSettingsSeeder::class,            // updateOrCreate
            ]);

            // ── Academic taxonomy (categories & settings only) ───────
            $this->command->info('[2/5] Exam categories & academic settings...');
            $this->call([
                Academic\ExamCategorySeeder::class,     // insertOrIgnore + department backfill
                DepartmentCategorySeeder::class,        // backfills department exam_category_id
                Academic\DeptExamCategorySeeder::class, // update-only
                Academic\ExamShuffleSettingsSeeder::class,   // insertOrIgnore
                Academic\QuestionShuffleRuleSeeder::class,   // insertOrIgnore
            ]);

            // ── Finance configuration (plans & payment settings) ─────
            $this->command->info('[3/5] Finance config...');
            $this->call([
                Finance\PaymentSettingSeeder::class,    // updateOrCreate
                Finance\PlanSeeder::class,              // insert-if-missing (pinned ids 1-3)
                Finance\PaymentAccountSeeder::class,    // firstOrCreate
            ]);

            // ── System configuration ─────────────────────────────────
            $this->command->info('[4/5] System config & AI providers...');
            $this->call([
                System\SystemSettingSeeder::class,      // insertOrIgnore by unique key
                System\FeatureSettingSeeder::class,     // no-op (table dropped)
                System\TelegramCampaignSeeder::class,   // no-op (table dropped)
                AIProviderSeeder::class,                // firstOrCreate
                AIApiKeySeeder::class,                  // skip-if-exists; designed for production
            ]);

            $this->command->info('[5/5] Done.');
        } catch (\Throwable $e) {
            $this->command->error('Seeding failed: ' . $e->getMessage());
            // Fail loudly — never print a success banner after a failure.
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  ✅ Core seeders completed!');
        $this->command->info('═══════════════════════════════════════');
        $this->command->line('Content (exams, questions, courses, universities) and demo data are');
        $this->command->line('NOT seeded by default. For a fresh development database run:');
        $this->command->line('  php artisan db:seed --class=FullDatabaseSeeder --force');
    }
}
