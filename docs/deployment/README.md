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

## Files (phases 2 to 8)

Upload these, keeping their paths. Tests are not needed on the server.

New:

- `app/Console/Commands/BackfillQuestionCurriculumMappings.php`
- `app/Http/Controllers/Api/V1/Admin/QuestionQualityDashboardController.php`
- `app/Http/Controllers/Api/V1/Admin/QuestionReviewController.php`
- `app/Http/Controllers/Api/V1/Admin/ShortNoteWorkflowController.php`
- `app/Http/Controllers/Api/V1/Question/QuestionCurriculumController.php`
- `app/Http/Controllers/Api/V1/Student/MyLearningController.php`
- `app/Models/QuestionCurriculumMapping.php`, `app/Models/QuestionReviewBatch.php`,
  `app/Models/QuestionReviewItem.php`, `app/Models/QuestionRevision.php`,
  `app/Models/StudyMaterialPlace.php`, `app/Models/StudyMaterialRevision.php`
- `app/Services/Exam/AttemptReviewEnricher.php`
- `app/Services/Learning/LearningImprovementService.php`
- `app/Services/Question/QuestionMappingService.php`,
  `app/Services/Question/QuestionRevisionService.php`
- `app/Services/QuestionQuality/QuestionQualitySummaryService.php`
- `app/Services/QuestionReview/QuestionReviewImportService.php`,
  `app/Services/QuestionReview/QuestionReviewPackageService.php`
- `app/Services/ShortNote/ShortNoteFinder.php`,
  `app/Services/ShortNote/ShortNotePackageService.php`,
  `app/Services/ShortNote/ShortNoteWorkflowService.php`
- `routes/api/v1/my-learning.php`, `routes/api/v1/question-quality.php`,
  `routes/api/v1/question-review.php`, `routes/api/v1/short-note-workflow.php`
- the six `database/migrations/2026_12_17_00000{2..7}_*.php` files (kept for
  other environments; the live server uses the SQL instead)

Changed:

- `app/Http/Controllers/Api/AISuggestionController.php`
- `app/Http/Controllers/Api/V1/Exam/ExamAttemptController.php`
- `app/Http/Controllers/Api/V1/Media/StudyMaterialController.php`
- `app/Http/Controllers/Api/V1/Question/QuestionController.php`
- `app/Http/Controllers/QuestionController.php`
- `app/Http/Controllers/StudyMaterialController.php`
- `app/Models/Question.php`, `app/Models/StudentAnswer.php`, `app/Models/StudyMaterial.php`
- `app/Services/CurriculumMapping/CurriculumMappingService.php`
- `app/Services/Exam/ExamAttemptShortNoteRecommendationService.php`
- `app/Services/Quiz/QuizService.php`
- `app/Services/StudyMaterialService.php`
- `routes/api/v1.php`, `routes/api/v1/question.php`

## Releasing the CMS and the website

The CMS (`ofijan-cms` PR 23) and the website (`ofijan-new-front` PR 20) call
the new API routes. Release them only after the backend files and SQL above
are live, in this order:

1. Backend: steps 1 to 7 above.
2. CMS: merge PR 23. The new screens are Exams > AI Processing Batches,
   Question Quality, Short Notes Review and Short Notes Import/Export.
3. Website: merge PR 20. Merging `main` deploys ofijan.com. It adds the
   places and notes on exam review pages and the My Learning page at
   `/student/learning`.

If the website goes out before the backend, the review pages still work (the
new fields are optional) but My Learning shows an error until the API is live.
