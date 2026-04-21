<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LegacySqlMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            SqlAccountsSeeder::class,
            SqlAddStudsSeeder::class,
            SqlAnsweredSeeder::class,
            SqlAttendencsSeeder::class,
            SqlBlogsSeeder::class,
            SqlBsquestionsSeeder::class,
            SqlCategoriesSeeder::class,
            SqlCollegesSeeder::class,
            SqlCommentsSeeder::class,
            SqlDepartmentsSeeder::class,
            SqlEnrolledStudentsSeeder::class,
            SqlEnrolmentAndResultsSeeder::class,
            SqlEquestionsSeeder::class,
            SqlEssayAnswersSeeder::class,
            SqlExamsSeeder::class,
            SqlExamStatsSeeder::class,
            SqlExperiencesSeeder::class,
            SqlImagesSeeder::class,
            SqlMarksSeeder::class,
            SqlMigrationsSeeder::class,
            SqlPasswordResetsSeeder::class,
            SqlPdfsSeeder::class,
            SqlPersonalAccessTokensSeeder::class,
            SqlProductsSeeder::class,
            SqlPurchasesSeeder::class,
            SqlQuestionsSeeder::class,
            SqlQuestionsOptionsSeeder::class,
            SqlQuestionEssaysSeeder::class,
            SqlQuestionReferenceSeeder::class,
            SqlReferencesSeeder::class,
            SqlReferenceTagSeeder::class,
            SqlRequestRetakeSeeder::class,
            SqlResultsSeeder::class,
            SqlRolesSeeder::class,
            SqlSelectedAnswersSeeder::class,
            SqlSellerEdusSeeder::class,
            SqlTagsSeeder::class,
            SqlTemporarySelectedAnswersSeeder::class,
            SqlTestsSeeder::class,
            SqlTestAnswersSeeder::class,
            SqlTfquestionsSeeder::class,
            SqlTopicsSeeder::class,
            SqlUsersSeeder::class,
            SqlUserActionsSeeder::class,
            SqlViewsSeeder::class,
            SqlWebsocketsStatisticsEntriesSeeder::class,
        ]);
    }
}