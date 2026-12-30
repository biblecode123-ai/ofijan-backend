# Restore the missing `question_stats` table on the live API

The live database was built from an import and has no `question_stats` table.
The API writes question statistics to this table after an exam is submitted,
so statistics features fail until the table exists.

The code also returns `difficulty_index: null` when the table is missing, so
question create and show keep working. Run the SQL below to make statistics
work too.

## Steps

1. **Back up** the database.
   `mysqldump --single-transaction --routines --triggers <db> > before-question-stats.sql`
2. **Run the SQL** in `2026-12-question-stats.sql.txt` in phpMyAdmin or the
   mysql client. The file creates `question_stats` only when it is missing and
   is safe to run again. It also adds any missing stats columns to an older
   partial table.
3. **Upload the PHP files** below, keeping their paths:
   - `app/Models/Question.php`
   - `app/Http/Controllers/Api/V1/Question/QuestionController.php`
   - `app/Http/Controllers/QuestionController.php`
   - `app/Services/Question/QuestionService.php`
   - `app/Http/Controllers/Api/V1/Question/AdminQuestionStatsController.php`
   - `database/migrations/2026_12_30_000001_create_question_stats_table_if_missing.php`
     (for other environments that run `php artisan migrate`)
4. **Clear caches** if the host terminal is available:
   `php artisan route:clear && php artisan config:clear && php artisan cache:clear`
   Otherwise restart PHP/OPcache in cPanel.
5. **Check**:
   - Submit an exam that has questions, then call
     `GET /api/v1/student/questions/{questionId}/stats` as a student who
     answered it.
   - Call `GET /api/v1/admin/questions/stats/overview` as an admin. It should
     return `200`, not `403`.
   - Retry the template JSON import in the CMS. It should finish without the
     "Failed to create question" error.

## Rollback

The PHP changes are safe with or without the table: question create and show
fall back to `difficulty_index: null`. Do not drop `question_stats` after
answers have been recorded, or the statistics data is lost.
