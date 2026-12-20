# Standalone Quiz Module — Implementation Notes

## Scope and isolation

This module is additive. It must coexist with the legacy Exam-based Quiz Engine and must not alter the regular Exam workflow.

The standalone module owns the following persistence namespace:

- `standalone_quizzes`
- `standalone_quiz_questions`
- `standalone_quiz_options`
- `standalone_quiz_attempts`
- `standalone_quiz_answers`

It uses the existing Ofijan Sanctum authentication and `users` identity. It does not read or write `exams`, `exam_questions`, `exam_attempts` or `student_answers`.

### League link (2026-12-20)

On the owner's decision, standalone quizzes count toward leagues like exam-based quizzes do, so a student has one XP total, one daily streak and one board per league:

- `standalone_quizzes.league_id` (nullable) links a quiz to a league; the CMS page `/admin/standalone-quizzes` sets it.
- On submit, `StandaloneQuizRewards` writes the shared `xp_awards` ledger (keys `squiz:{attempt}:…`, column `xp_awards.standalone_quiz_id`), updates the shared daily streak (`streaks`, freezes and milestones) and, for active members of the quiz's league, the league leaderboards.
- XP uses the Quiz Rules set in the CMS: points per correct answer, answer-streak, speed and perfect-score bonuses. A quiz's own `xp_reward`, when set, replaces the default "Quiz finished" XP.
- One rewarded attempt per student per quiz; later attempts still count for the daily streak.
- `standalone_quiz_xp_ledger` and `standalone_quiz_streaks` stay as the module's own records (the correct-answers-in-a-row streak still comes from them). `GET /standalone-quizzes/leaderboard` and `/my/streak` read the shared XP and daily streak once the migration has run.
- Until migration `2026_12_20_000002_link_standalone_quizzes_to_leagues` has run, everything above is skipped and the module behaves as before.

### Rich questions (2026-12-20, migration 2026_12_20_000003)

Questions built at `/admin/standalone-quizzes` can carry the same kind of
content as exam questions:

- `question_image`: sent by the CMS as a data URL (PNG, JPG, GIF or WebP, 5 MB
  max; the bytes are checked, SVG is refused) and stored on the public disk as
  `standalone-quizzes/<uuid>.<ext>`. Sending back the path or URL of an image
  the quiz already has keeps it; images a save no longer uses are deleted.
- `passage_title`, `passage`: a reading passage shown above the question.
- `media.chart`: `{type: bar|line|pie, title, x_label, y_label, labels[], series[{name, values[]}]}`
  (20 labels, 5 series max; a pie uses one series of positive values and 8 slices max).
- `media.table`: `{caption, headers[], rows[][]}` (8 columns, 30 rows max).
- `options[].option_image`: an image on an option; an option needs text or an image.
- Types: `single_choice`, `multiple_choice`, `true_false` (exactly two options),
  `fill_blank` (no options; `accepted_answers[]`, up to 10). A typed answer is
  correct when it matches one accepted answer ignoring case, extra spaces and a
  final full stop; numbers compare by value (`42.0` = `42`).

Students get the image URL, passage, chart, table and option images, never
`is_correct` or `accepted_answers`. Save and submit take `answer_text` for
`fill_blank`. Results add `question_type`, `answer_text`, the rich fields,
`options`, and `accepted_answers` when the quiz shows correct answers.

Until the migration runs, the API keeps working with the two choice types only.

## API surface

Student endpoints (student role):

- `GET /api/v1/standalone-quizzes`
- `GET /api/v1/standalone-quizzes/{id}`
- `POST /api/v1/standalone-quizzes/{id}/start`
- `GET /api/v1/standalone-quizzes/attempts/{attemptId}`
- `POST /api/v1/standalone-quizzes/attempts/{attemptId}/submit`
- `GET /api/v1/standalone-quizzes/history`
- `GET /api/v1/standalone-quizzes/{id}/leaderboard` (quiz podium)
- `GET /api/v1/standalone-quizzes/public?league_id=` (no sign-in; titles and windows only)

Admin/encoder endpoints:

- `GET /api/v1/admin/standalone-quizzes`
- `POST /api/v1/admin/standalone-quizzes`
- `GET /api/v1/admin/standalone-quizzes/{id}`
- `PUT /api/v1/admin/standalone-quizzes/{id}`
- `DELETE /api/v1/admin/standalone-quizzes/{id}` (soft delete)
- `POST /api/v1/admin/standalone-quizzes/{id}/publish`

## Implemented first vertical slice

- Independent database schema and Eloquent models.
- Draft creation with multiple single-choice or multiple-choice questions.
- Publishing validation.
- Student list/detail/start/attempt/submit/history endpoints.
- Admin quiz/question performance report with completion, unique-student, average-score and per-question accuracy summaries.
- Server-side answer-key validation and scoring.
- Per-question answer autosave and restoration when a student resumes an unfinished attempt.
- Independent Quiz XP ledger with configurable per-Quiz completion rewards.
- Independent XP leaderboard.
- Two independent streak tracks: daily participation and consecutive correct answers.
- Answer keys are omitted from student question payloads.
- Question content is locked once an attempt exists to preserve historical result accuracy.
- Soft-deleted quizzes remain resolvable from historical attempt relationships.

## Follow-up phases

1. Reliable server-enforced timers, expiry handling and reconnect edge-case tests.
2. True/false, image/media and richer question authoring.
3. Full edit/reorder/duplicate/import workflow, including copy-only import from Exam question bank.
4. Expand reports to student-level, department/course and cohort analytics.
5. Live rooms: host controls, join codes, lobby, synchronized question release, answer windows and live rankings.
6. Extend rewards with badges, unlocks and competition-specific XP rules; the independent XP ledger and both streak tracks are already scaffolded.
7. Additional game modes, moderation controls, anti-abuse protections and load/concurrency tests.

## Safety rules

- Do not remove or repurpose the legacy Quiz Engine.
- Do not migrate legacy quiz rows into the new tables automatically.
- Do not create foreign keys from standalone Quiz tables to Exam tables (the league link is to `leagues` only).
- Import from the Exam question bank only by copying selected content into new standalone question/option rows.
- Do not mutate question content after attempts exist; use a new quiz revision/version in a later phase.
- Keep all answer-key evaluation on the backend.
- Deploy only after migrations and integration tests pass in a staging environment.
