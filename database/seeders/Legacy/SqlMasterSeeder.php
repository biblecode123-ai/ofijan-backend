<?php

namespace Database\Seeders\Legacy;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * SqlMasterSeeder — runs ALL SQL-based seeders in the correct dependency order.
 *
 * Usage:
 *   php artisan db:seed --class=SqlMasterSeeder
 *   php artisan migrate:fresh --seed --seeder=SqlMasterSeeder
 *
 * Data is sourced from database/sql_splits/ which were extracted from ofijancom_meeas.sql
 *
 * Dependency order:
 *   1. Core tables (no FKs): roles, accounts, migrations, password_resets, personal_access_tokens
 *   2. Lookups: colleges, departments, categories, topics, tags, seller_edus
 *   3. Users & Auth: users, add_studs
 *   4. Content: exams, questions, question_options, question_essays, question_reference
 *   5. References: references, reference_tag
 *   6. Results: results, enrolled_students, enrolment_and_results
 *   7. Answers: test_answers, essay_answers, equestions, tfquestions, bsquestions
 *   8. Activity: selected_answers, temporary_selected_answers, answered, request_retake
 *   9. Stats & Logs: exam_stats, user_actions, experiences, images, pdfs, products, purchases, blogs, comments
 *   10. Large tables last: marks, views, websockets_statistics_entries, attendencs
 */
class SqlMasterSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  SQL Data Migration Seeder');
        $this->command->info('  Source: ofijancom_meeas.sql (sql_splits/)');
        $this->command->info('═══════════════════════════════════════');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            // ────────────────────────────────────────────
            // Phase 1 — Core System Tables (no FKs)
            // ────────────────────────────────────────────
            $this->command->info('[Phase 1] Core system tables');
            $this->call([
                SqlRolesSeeder::class,
                SqlMigrationsSeeder::class,
                SqlAccountsSeeder::class,
                SqlPasswordResetsSeeder::class,
                SqlPersonalAccessTokensSeeder::class,
            ]);

            // ────────────────────────────────────────────
            // Phase 2 — Lookup Tables
            // ────────────────────────────────────────────
            $this->command->info('[Phase 2] Lookup tables');
            $this->call([
                SqlCollegesSeeder::class,
                SqlDepartmentsSeeder::class,
                SqlCategoriesSeeder::class,
                SqlTopicsSeeder::class,
                SqlTagsSeeder::class,
                SqlSellerEdusSeeder::class,
            ]);

            // ────────────────────────────────────────────
            // Phase 3 — Users (core data)
            // ────────────────────────────────────────────
            $this->command->info('[Phase 3] Users');
            $this->call([
                SqlUsersSeeder::class,
                SqlAddStudsSeeder::class,
            ]);

            // ────────────────────────────────────────────
            // Phase 4 — Exams & Questions Core
            // ────────────────────────────────────────────
            $this->command->info('[Phase 4] Exams & Questions');
            $this->call([
                SqlExamsSeeder::class,
                SqlQuestionsSeeder::class,
                SqlQuestionsOptionsSeeder::class,
                SqlQuestionEssaysSeeder::class,
                SqlQuestionReferenceSeeder::class,
            ]);

            // ────────────────────────────────────────────
            // Phase 5 — References
            // ────────────────────────────────────────────
            $this->command->info('[Phase 5] References');
            $this->call([
                SqlReferencesSeeder::class,
                SqlReferenceTagSeeder::class,
            ]);

            // ────────────────────────────────────────────
            // Phase 6 — Results & Enrolment
            // ────────────────────────────────────────────
            $this->command->info('[Phase 6] Results & Enrolment');
            $this->call([
                SqlResultsSeeder::class,
                SqlEnrolledStudentsSeeder::class,
                SqlEnrolmentAndResultsSeeder::class,
            ]);

            // ────────────────────────────────────────────
            // Phase 7 — Question Types & Answers
            // ────────────────────────────────────────────
            $this->command->info('[Phase 7] Question Types & Answers');
            $this->call([
                SqlTestAnswersSeeder::class,
                SqlEssayAnswersSeeder::class,
                SqlEquestionsSeeder::class,
                SqlTfquestionsSeeder::class,
                SqlBsquestionsSeeder::class,
            ]);

            // ────────────────────────────────────────────
            // Phase 8 — Student Activity
            // ────────────────────────────────────────────
            $this->command->info('[Phase 8] Student Activity');
            $this->call([
                SqlSelectedAnswersSeeder::class,
                SqlTemporarySelectedAnswersSeeder::class,
                SqlAnsweredSeeder::class,
                SqlRequestRetakeSeeder::class,
                SqlTestsSeeder::class,
            ]);

            // ────────────────────────────────────────────
            // Phase 9 — Content & Media
            // ────────────────────────────────────────────
            $this->command->info('[Phase 9] Content & Media');
            $this->call([
                SqlExamStatsSeeder::class,
                SqlExperiencesSeeder::class,
                SqlImagesSeeder::class,
                SqlPdfsSeeder::class,
                SqlProductsSeeder::class,
                SqlPurchasesSeeder::class,
            ]);

            // ────────────────────────────────────────────
            // Phase 10 — Large Content Tables
            // ────────────────────────────────────────────
            $this->command->info('[Phase 10] Large content tables');
            $this->call([
                SqlBlogsSeeder::class,
                SqlCommentsSeeder::class,
            ]);

            // ────────────────────────────────────────────
            // Phase 11 — Large Data Tables (last)
            // ────────────────────────────────────────────
            $this->command->info('[Phase 11] Large data tables');
            $this->call([
                SqlMarksSeeder::class,
                SqlViewsSeeder::class,
                SqlWebsocketsStatisticsEntriesSeeder::class,
                SqlUserActionsSeeder::class,
                SqlAttendencsSeeder::class,
            ]);

            $this->command->info('═══════════════════════════════════════');
            $this->command->info('  ✅ SQL Data Migration completed!');
            $this->command->info('═══════════════════════════════════════');
        } catch (\Exception $e) {
            $this->command->error('SQL Migration failed: '.$e->getMessage());
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
