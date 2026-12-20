# Standalone Quiz Module — Implementation Notes

## Scope and isolation

This module is additive. It must coexist with the legacy Exam-based Quiz Engine and must not alter the regular Exam workflow.

The standalone module owns the following persistence namespace:

- `standalone_quizzes`
- `standalone_quiz_questions`
- `standalone_quiz_options`
- `standalone_quiz_attempts`
- `standalone_quiz_answers`

It uses the existing Ofijan Sanctum authentication and `users` identity only. It does not read or write `exams`, `exam_questions`, `exam_attempts`, `student_answers`, legacy Quiz XP, or legacy League tables.

## API surface

Student endpoints (student role):

- `GET /api/v1/standalone-quizzes`
- `GET /api/v1/standalone-quizzes/{id}`
- `POST /api/v1/standalone-quizzes/{id}/start`
- `GET /api/v1/standalone-quizzes/attempts/{attemptId}`
- `POST /api/v1/standalone-quizzes/attempts/{attemptId}/submit`
- `GET /api/v1/standalone-quizzes/history`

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
- Do not create foreign keys from standalone Quiz tables to Exam tables.
- Import from the Exam question bank only by copying selected content into new standalone question/option rows.
- Do not mutate question content after attempts exist; use a new quiz revision/version in a later phase.
- Keep all answer-key evaluation on the backend.
- Deploy only after migrations and integration tests pass in a staging environment.
