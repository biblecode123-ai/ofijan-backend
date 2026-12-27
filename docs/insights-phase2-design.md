# Student Learning Insights — Phase 2 Design

**Status:** Phase 2 implementation in progress; API and calculations still require runtime verification  
**Date:** 2026-12-27  
**Branch:** `feature/student-insights`  
**Scope:** Insight calculations and student-facing read APIs. No production data, migrations, merge, or deployment.

## 1. Phase 2 outcome

Turn captured answer, timing, curriculum, blueprint, and study-plan data into reliable explanations and next actions for the student. Phase 2 does not replace the existing performance/mastery APIs. It introduces a clearly versioned learning-insights contract and reuses existing source tables.

The 100-insight CSV is the feature inventory. Phase 2 includes the rows explicitly marked Phase 2. Phase 1 rows remain dependencies; Phase 3 rows are not pulled forward.

## 2. Source-of-truth mapping

| Insight input | Existing source | Rule |
|---|---|---|
| Student identity | authenticated Sanctum user | Never accept a student_id from a student request. |
| Exam answers | `student_answers` joined to `exam_attempts` | Keep attempt history; exclude deleted answers and ungraded/unanswered rows. |
| Curriculum | `questions`, `question_curriculum_mappings`, courses/chapters/topics/`sub_topics` | Use approved canonical mappings; do not double-count the same question within one curriculum node. |
| Bloom and difficulty | `questions.bloom_level`, `questions.difficulty` / `difficulty_level` | Normalize known values; unknown/unset values are reported as unclassified, never silently assigned. |
| Blueprint | active published `blueprints` and their theme/course weights | Use the active blueprint for the student's department. Do not invent weights or silently renormalize an invalid blueprint. |
| Study plan | `study_plans`, `study_plan_targets`, `study_plan_tasks` | Use the student's own active plan. Do not create a second goals/plans table. |
| Study activity/time | captured answer timing and existing daily/session analytics | Use only measured time. Do not infer time from page views or session duration when it is absent. |
| Peer comparison | de-identified completed answer aggregates | Suppress peer comparisons until at least 20 eligible students contribute to the comparison group. |

Standalone quiz questions are not automatically included in curriculum mastery: their separate question IDs do not guarantee a canonical question/curriculum mapping. Include them only after a verified mapping exists. Do not fabricate historical per-question attempts from aggregate scores.

## 3. Calculation contract

### 3.1 Mastery and coverage

- Mastery is based on the **latest graded attempt for each distinct canonical question**, not every retry counted as a separate question.
- A topic/subtopic is classifiable only after 10 distinct graded questions. Below 10, return `insufficient_data` and the observed sample size.
- Mastery bands: below 50% = `weak`; 50% to below 80% = `improving`; 80% or higher = `strong`.
- A topic is `mastered` at 80% or higher with at least 10 distinct graded questions. `near_mastery` is 70% to below 80% with at least 10.
- Hidden weakness: a topic at 70% or higher with a subtopic below 50%; each subtopic must independently have at least 10 distinct graded questions before it is labelled weak.
- Coverage = distinct attempted published questions / distinct available published questions in the same scope. Return numerator and denominator alongside the percentage. A zero denominator returns null percentage and `no_available_questions`, never divide by zero.
- Untouched subtopics are published subtopics with eligible published questions and zero distinct attempted questions.
- Chapter coverage uses the same numerator/denominator rule at chapter scope.
- Strongest/weakest lists are ordered by mastery, then sample size; do not label an under-sampled topic as strongest or weakest.

### 3.2 Bloom and difficulty

- Bloom accuracy uses latest graded attempt per distinct question and excludes unknown Bloom labels from level comparisons.
- Strongest Bloom level requires at least 10 distinct questions at that level.
- Memorizer pattern is a descriptive flag only when Remember is at least 80%, Analyze is below 50%, and both levels have at least 10 distinct questions. It is not a diagnosis.
- Next Bloom level is the next ordered level above the highest level with at least 70% mastery and 10 distinct questions; if no valid next level exists, return null.
- Student-specific difficulty comfort uses normalized Easy/Medium/Hard question labels and latest-per-question accuracy. Empirical item difficulty is separate: first graded exam answer per student/question, with at least 30 distinct students per question; correct-rate bands are Easy ≥80%, Medium ≥50% and <80%, Hard <50%. Do not mix the old all-attempt `QuestionStat` difficulty index with student mastery.
- Comfort level is the highest difficulty with at least 70% accuracy and 10 distinct questions.
- Next difficulty: move up only when current level is at least 80% with 10 distinct questions; move down only below 50% with 10; otherwise keep the current level.
- Difficulty recommendations are advisory and must not hide content or change access entitlements.

### 3.3 Mistakes and progress

- Mistake history uses attempt-level answer rows. A mistake is fixed only when a later graded attempt on the same canonical question is correct; a forgotten answer is a later incorrect attempt after an earlier correct attempt.
- Not retried means the latest graded answer is incorrect and there is no later graded attempt for that question.
- Repeated miss means at least two distinct graded attempts are incorrect and no later correct attempt has fixed the question.
- Mistake hotspots are ordered by wrong-answer event count; this is not the same as distinct affected-question count.
- Monthly trends compare calendar-month accuracy on latest-per-question observations in the selected period; do not imply causal improvement.
- Since-first, most-improved, and declining-topic comparisons require at least 10 distinct graded questions in both comparison windows. Otherwise return insufficient data.
- Not-revised-recently uses the last graded attempt timestamp and a 14-day threshold.
- Questions-per-week counts graded answer events, not page opens or unsubmitted selections.

### 3.4 Study plan and habits

- Plan completion = completed tasks / all non-cancelled tasks. Empty plans return null, not 0%.
- Ahead/behind compares completed tasks with tasks due through the current local date in the Africa/Addis_Ababa timezone.
- Daily target = remaining non-cancelled tasks / calendar days remaining until exam date. If no future exam date exists, return null.
- Finish date is an estimate from remaining work divided by the student's recent completed-task pace; require at least 7 days of activity and label it an estimate.
- Streak and active days use recorded activity dates in Africa/Addis_Ababa. Do not infer activity from an unsubmitted open quiz.
- Time balance uses captured question time by course. If timing is missing, exclude it and return timing coverage.
- Slow-but-correct / fast-but-wrong use the student's own median response time as the baseline and require at least 10 timed questions. Do not call a fast wrong answer a guess; the `likely_guess` label is a heuristic and must show its threshold and sample size.

### 3.5 Peer and readiness metrics

- Percentile, department average, hard-for-everyone, and pace-vs-peers are de-identified. Suppress when fewer than 20 eligible students contribute; never return peer IDs or individual answer histories.
- Department average uses the student's current department and the same question/period cohort. University comparison is not part of Phase 2 unless the university cohort independently reaches 20.
- Hard-for-everyone requires at least 20 eligible students and a question-level correct rate below 40%; display as a cohort observation, not proof that a question is unfair.
- Plan pace vs peers compares completion percentage for comparable active plans; suppress under 20 students.
- Biggest score gains uses `(1 - mastery) × blueprint course weight`; missing mastery is 0 only for a course with a valid published blueprint weight and eligible published questions. Always show coverage beside readiness.
- Mock breakdown is limited to completed mock attempts with a valid course/Bloom mapping.
- Last-week plan is a prioritized list of weak, high-weight and overdue targets. It must not promise an exam pass probability.
- Invalid or missing blueprint weights produce `blueprint_unavailable`; do not silently redistribute weights.

## 4. API shape

Add student-only read endpoints under `auth:sanctum` and `role:student`:

- `GET /api/v1/student/learning-insights/overview`
- `GET /api/v1/student/learning-insights/mastery`
- `GET /api/v1/student/learning-insights/coverage`
- `GET /api/v1/student/learning-insights/bloom`
- `GET /api/v1/student/learning-insights/difficulty`
- `GET /api/v1/student/learning-insights/mistakes`
- `GET /api/v1/student/learning-insights/progress`
- `GET /api/v1/student/learning-insights/plan`
- `GET /api/v1/student/learning-insights/next-actions`

All responses include `calculated_at`, `period`, and `data_quality` metadata (eligible answer count, distinct question count, timing coverage, curriculum-tag coverage, and any suppressed metrics). Paginated lists use bounded `per_page` (maximum 50). Student ID is always derived from the authenticated user. Admin/teacher access remains on a separate, explicitly authorized route and is not added by this phase.

## 5. Performance and consistency

- Reuse query builders and aggregate in SQL where practical; avoid per-topic/per-question N+1 queries.
- Cache only derived student-owned results with a short TTL and explicit invalidation/version key. Do not cache answer keys or peer-identifiable data.
- All dates and week/month boundaries use `Africa/Addis_Ababa`.
- Use deterministic ordering and explicit null states for insufficient data.
- Never call readiness a pass probability.
- Keep the legacy `StudentPerformanceService` and `MasteryEngineService` contracts unchanged until consumers are migrated and regression-tested.

## 6. Implementation sequence

1. Build a read-only data-access layer for canonical graded answers and published question-bank denominators.
2. Implement mastery/coverage and Bloom/difficulty aggregations with unit/feature tests.
3. Implement mistake lifecycle and progress comparisons from attempt history.
4. Implement study-plan and habit calculations from existing records.
5. Implement peer aggregates with k-anonymity threshold 20.
6. Expose student-only APIs; add frontend sections after the API contract is stable.
7. Update CMS only for blueprint/data-quality visibility needed to explain suppressed metrics; do not add duplicate content workflows.

## 7. Explicit exclusions

- No new `quiz_sessions`, `question_attempts`, `blueprint_weights`, `short_notes`, `note_events`, `student_goals`, or `question_reports` tables unless a later schema audit proves an unavoidable gap.
- No migration/backfill that invents per-question history.
- No production reads/writes, production migration, deployment, or merge.
- Phase 3 features are not included.
- Phase 2 is not complete until tests, API ownership/security checks, performance checks, and frontend/CMS regression checks pass.


## 8. Implementation snapshot — 2026-12-27

The implemented API is currently consolidated into one read-only endpoint rather than the nine proposed sub-endpoints above:

- `GET /api/v1/student/learning-insights` (Sanctum + student role).
- Implemented response sections: mastery/coverage, Bloom, assigned and empirical difficulty, mistakes, progress, revision dates, peer comparisons, validated blueprint readiness, study-plan progress/reordering, habits, timing and next actions.
- Empirical item difficulty uses first graded exam answer per student/question and suppresses questions with fewer than 30 distinct students.
- Blueprint readiness reads the existing `blueprints`, `blueprint_themes`, and `blueprint_courses` structures. Theme shares and per-theme course weights must each total 100%; invalid or missing data suppresses readiness. It is explicitly a weighted mastery estimate, not a pass probability.
- The service excludes standalone quiz answer rows until their question IDs can be mapped to canonical curriculum questions. Study quiz rows are included only when they reference canonical approved questions.
- The frontend has a Learning Insights tab and renders the consolidated response, including course/Bloom breakdowns, empirical difficulty, readiness, revision dates and the next seven plan tasks.
- No new CMS Phase 2 screen was added; the existing CMS question-quality and blueprint editing/validation tools remain the source workflows.

### Remaining gaps against the full Phase 2 inventory

- The hard-question cohort count and same-department active-plan pace comparison have now been added with a minimum cohort of 20; both return aggregate values only.
- Mock-exam course/Bloom breakdown is implemented for the latest five completed `test`-mode attempts in non-real-exam categories, using approved canonical question mappings.
- The consolidated endpoint currently returns all sections together; pagination/drill-down endpoints are not implemented.
- Backend tests and CI are not verified: the latest GitHub Actions job failed before exposing any job steps or logs. A failure without runner logs cannot be interpreted as a passing test or as a code-level test failure.
- Frontend preview build is in progress for the latest UI commit; lint and unit tests remain unverified.
- No production deployment, production migration, or merge of the latest Phase 2 commits has been performed.


### Additional cohort calculations

- Hard-question count: first graded exam answer per student/question; at least 20 distinct students and a correct rate below 40%. The student API returns an aggregate count only, never peer IDs or individual answers.
- Study-plan pace: latest active plan per student in the same department; at least 20 students with non-empty plans. The response returns only cohort average completion and the authenticated student's difference from that average.
- Published question-bank scoping now uses SQL subqueries for department course/pivot/canonical mapping scope rather than constructing large in-memory question-ID lists for cohort queries.


### Calculation refinements

- Strongest/weakest topic lists now use accuracy first and distinct-question sample size as the deterministic tie-breaker.
- Difficulty progression is based on the highest sampled difficulty level: move up only at 80%+, down only below 50%, otherwise keep the level; there is no level above Hard.
- Unknown/unset Bloom and assigned-difficulty labels are counted and exposed as unclassified rather than silently omitted.
- UTC database timestamps are converted to `Africa/Addis_Ababa` before local-day, streak, revision, and completion calculations. Date-only schedule/exam fields are interpreted directly in the local timezone.
- The timing UI displays the number of timed answers supporting behavioural indicators.


### Mock-attempt classification

The existing exam schema has no separate `mock` enum. For this insight, a mock attempt is conservatively defined as a completed `exam_attempts` record whose `exam_modes.name = 'test'` and whose `exam_categories.is_real_exam = false`. Real-exam mode/category attempts are excluded. Only approved canonical questions in the student's question-bank scope contribute to course/Bloom breakdowns. The API returns the latest five completed attempts.
