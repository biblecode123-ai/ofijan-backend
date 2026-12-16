# Deploying the curriculum, question review and learning work

This covers the changes on branch `claude/project-thread-xjdsyi` (PR 49 was
merged into main earlier; later phases are in follow-up PRs). Nothing here has
been run against the live server. Every step that touches the live server
waits for the owner's go-ahead.

The live API is uploaded by hand and its database came from an import, so
`php artisan migrate` is **not** used there. The SQL files in this folder do
the same as the migrations, in a form that can be run by hand and run again
safely. They end in `.sql.txt` because this repository stores `*.sql` in Git LFS;
rename them to `.sql` if your tool wants that.

## Order

1. **Back up** the database and the current API folder.
   `mysqldump --single-transaction --routines --triggers <db> > before-curriculum-review.sql`
2. **Run the SQL** in `2026-12-curriculum-review.sql.txt` (phpMyAdmin or the
   mysql client). Steps 1 to 4 only create new tables. Steps 5 and 6 add one
   nullable column and one index each to `student_answers` and `questions`;
   on MariaDB 10.3+ the column is instant and the index build does not block
   writes, but it does read the whole table, so pick a quiet hour.
   Step 7 adds the Short Notes review columns and two small tables.
3. **Upload the PHP files** listed under "Files" below, keeping paths.
   Delete `app/Models/Subtopic.php` if it is still there (removed in PR 49).
4. `php artisan route:clear && php artisan config:clear && php artisan cache:clear`
   (route:cache again only if the server used it before).
5. **Backfill question places**, dry run first:
   `php artisan questions:backfill-curriculum-mappings` prints what it would
   write. Then `php artisan questions:backfill-curriculum-mappings --apply`.
   It only inserts one "primary" place per question from the question's own
   course, chapter, topic and subtopic; it never edits questions.
6. **Check**: log in to the CMS as admin, open a question and see its
   Curriculum places card; open Exams > AI Processing Batches and export one
   small department; open Question Quality and pick that department; open
   Short Notes > Review queue and one note's Review tab.
7. **Tell note writers**: after this release, a teacher or encoder who saves a
   short note as "published" sends it for review instead; an admin publishes
   it. Published notes can only be edited by an admin. Existing notes keep
   their status.

The code checks that each new table exists before using it, so uploading the
files before the SQL does not break existing pages; the new features just
answer "not available yet" until the SQL is run. Run step 5 of the SQL
(`student_answers`) before step 6 (`questions`): once
`questions.current_revision_id` exists the app starts saving
`student_answers.question_revision_id`.

## Server requirements

- PHP `zip` extension for ZIP export (`php -m | grep zip`). Without it the
  CMS still works: it asks for JSON and builds the ZIP in the browser.
- `storage/app/tmp/question-review` must be writable (created on first use,
  cleaned after an hour).
- No Redis, queue worker or cron is needed. Large imports are processed in
  chunks of 100 inside the request.

## Rollback

Restore the previous PHP files, then run `2026-12-curriculum-review-rollback.sql.txt`
if the tables must go too. Questions and student answers are never changed by
the SQL, so the backup is a safety net, not a required restore.

## Files (phases 2 to 5)

New: `app/Console/Commands/BackfillQuestionCurriculumMappings.php`,
`app/Http/Controllers/Api/V1/Admin/QuestionReviewController.php`,
`app/Http/Controllers/Api/V1/Question/QuestionCurriculumController.php`,
`app/Models/QuestionCurriculumMapping.php`, `app/Models/QuestionReviewBatch.php`,
`app/Models/QuestionReviewItem.php`, `app/Models/QuestionRevision.php`,
`app/Services/Question/QuestionMappingService.php`,
`app/Services/Question/QuestionRevisionService.php`,
`app/Services/QuestionReview/QuestionReviewImportService.php`,
`app/Services/QuestionReview/QuestionReviewPackageService.php`,
`routes/api/v1/question-review.php`,
`app/Http/Controllers/Api/V1/Admin/QuestionQualityDashboardController.php`,
`app/Services/QuestionQuality/QuestionQualitySummaryService.php`,
`routes/api/v1/question-quality.php`, and the five `database/migrations/2026_12_17_00000{2..6}` files.

Changed: `app/Http/Controllers/Api/AISuggestionController.php`,
`app/Services/QuestionReview/QuestionReviewPackageService.php` (logs exports),
`app/Http/Controllers/Api/V1/Question/QuestionController.php`,
`app/Http/Controllers/QuestionController.php`, `app/Models/Question.php`,
`app/Models/StudentAnswer.php`,
`app/Services/CurriculumMapping/CurriculumMappingService.php`,
`routes/api/v1.php`, `routes/api/v1/question.php`.

The CMS side ships separately (its own PR on `ofijan-cms`).
