# Ofijan Student Learning Insights — Discovery

**Status:** Step 0 discovery; no implementation authorized  
**Discovery date:** 2026-12-27  
**Scope:** `ofijan-backend`, `ofijan-cms`, `ofijan-new-front`  
**Source refs inspected:** backend `main` at `7760373fe8d0927a49efc2da69ed30467bc435b0`; CMS `master` at `c17f90e191d7dce69d383fcf04046bf22d43594e`; student frontend `main` at `3f442579a8a64061cae7e54b01cfab2a8990c91e`. The requested feature branch was created at these same starting commits in all three repositories.

## 1. Stack, versions, and local commands

Versions below are repository declarations/lockfile context inspected during discovery, not a claim that the current machine has these runtimes installed.

| Repository | Stack declared in repository | Local run | Tests / quality |
|---|---|---|---|
| `ofijan-backend` | PHP `^8.0.2`; Laravel `^9.19`; Sanctum `^3.3`; PHPUnit `^9.5.10`; Composer platform PHP `8.1.34` | `composer install`; configure a **local/test-only** `.env`; `php artisan key:generate`; `php artisan serve` | `php artisan test` or `vendor/bin/phpunit`; `composer check:tables`; `composer check:eager`. Do not point tests at production. |
| `ofijan-cms` | Next.js `^15.6.0-canary.60`; React/React DOM `^18.3.1`; TypeScript `^5.3.3`; Vitest `^4.1.10`; ESLint `^8.56.0` | `npm ci`; configure local API environment; `npm run dev` | `npm test`; `npm run lint`; `npm run build` |
| `ofijan-new-front` | Next.js `^16.3.8`; React/React DOM `19.2.3`; TypeScript `5.9.3`; ESLint `^9` | `npm ci`; configure local API environment; `npm run dev` | `npm test` (Node test runner with type stripping); `npm run lint`; `npm run build` |

The backend is Laravel 9 and the API entry point is `routes/api.php`, which loads `routes/api/v1.php` plus legacy routes. V1 routes are split into module files under `routes/api/v1/`. The student frontend architecture document identifies `src/shared/lib/apiClient.ts` as the single API transport layer. CMS API calls are centralized in `src/lib/api.ts`.

**Not executed:** no repository runtime, test suite, lint, or build was run as part of this read-only discovery. The commands above are documented scripts/entry points, not passing test claims.

## 2. Current schema and data ownership

The schema below is based on migrations, Eloquent models, and repository documentation. It is not a live-database dump. The backend has a long, additive migration history; before any implementation migration is written, its final column/index state must be checked against a clean disposable test database.

### 2.1 Identity and curriculum

| Concept | Current table(s) / fields verified | Implications |
|---|---|---|
| Student | `users`: id, name, email, password, role, phone/Telegram/profile fields, soft-delete and account flags; later migrations add `university_id` (nullable FK to `universities`) and `department_id`. | Authenticated user is the identity source. APIs must derive the student ID from `$request->user()`. University is stored as a user FK; registration UX/validation needs separate confirmation. |
| Course | `courses`: id, code, name, active flag, nullable department FK in the initial migration. A later `course_department` pivot exists; `Course::departments()` is many-to-many. | Do not assume a course belongs to exactly one department. |
| Chapter | `chapters`: nullable `course_id`, name, description, order, active flag. | Existing hierarchy may contain nullable/legacy links. |
| Topic | `topics`: nullable `chapter_id` and `course_id`, `topic_name`, description, learning objectives, active flag. | Verify hierarchy links before using a topic as a strict course/chapter child. |
| Subtopic | Table is **`sub_topics`** (underscore), with `topic_id`, name, description, active flag, timestamps and soft deletes. Model: `App\\Models\\SubTopic`. | Do not create a differently named `subtopics` table. |
| Question | `questions`: question text/type, optional topic/course/chapter/subtopic anchors, difficulty fields, `domain`, `bloom_level`, answer/explanation, approval, creator, points, exam linkage via pivot, revision and visualization fields. `Question` model also synchronizes primary curriculum mapping into `question_curriculum_mappings`. | Questions can have a primary curriculum anchor and separate curriculum mappings. Resolve the canonical mapping rule before aggregating coverage. |
| Question option | `question_options`: id, question_id, option_text, `is_correct`; later migrations/models add selected option linkage and rich fields. | `is_correct` is answer-key data and must not be serialized in pre-submission student payloads. |

Relevant files: `database/migrations/2026_06_03_000002_create_users_table.php`, `...000003_create_courses_table.php`, `...000005_create_chapters_table.php`, `...000007_create_topics_table.php`, `...000008_create_questions_table.php`, `...000013_create_question_options_table.php`, `2026_06_13_000001_create_sub_topics_table.php`, `2026_07_20_184420_add_bloom_level_to_questions_table.php`, `2026_07_22_073021_add_university_id_to_users_table.php`, and the later question curriculum mapping migrations.

### 2.2 Quiz, answer, and attempt records

There is not one universal quiz table. Three distinct persistence patterns are present:

| Flow | Tables | Important verified fields / behaviour |
|---|---|---|
| Exam-based attempts | `exams`, `exam_questions`, `exam_attempts`, `student_answers`, `question_options` | `exam_attempts` has student/exam/mode, score, start/end, status and later attempt metadata. `student_answers` stores attempt_id, question_id, selected option/text, correctness, points and answer timestamp. |
| Standalone quizzes | `standalone_quizzes`, `standalone_quiz_questions`, `standalone_quiz_options`, `standalone_quiz_attempts`, `standalone_quiz_answers` | Separate quiz/question/option IDs and separate attempts. One answer row per attempt/question is enforced by a unique key; answer saving uses update-or-create. Standalone quiz questions do not automatically inherit the curriculum fields on `questions`. |
| Study quizzes | `study_quizzes`, `study_quiz_answers` | Used by the existing `MasteryEngineService` for quiz and accuracy mastery. Later migration adds `question_ids` to `study_quizzes`. |

Additional relevant models include `ExamAttempt`, `StudentAnswer`, `StandaloneQuizAttempt`, `StandaloneQuizAnswer`, `StudyQuiz`, and `StudyQuizAnswer`.

The standalone quiz schema is created by `database/migrations/2026_12_18_000001_create_standalone_quiz_module_tables.php`. Its question rows have quiz_id, question text, explanation, question type, points, time limit and sort order. Its option rows have question_id, option text, correctness flag and sort order. Its attempt rows have quiz_id, user_id, attempt number, status, start/submission times, score, max score, counts and duration. Its answer rows store selected option IDs, typed text, correctness, points and answered timestamp.

### 2.3 Study plans

Current tables include:

- `study_plans`: student_id, purpose, department_id, stream, exam_date, status.
- `study_plan_targets`: plan_id, target_type, nullable course/chapter/topic/sub_topic IDs.
- `study_plan_availabilities`: plan_id, day_of_week, start_time, end_time.
- `study_plan_tasks`: plan_id, target_id, title/description, schedule date/time, status, order/sort order, completion timestamp, planned minutes, and later task_type/blueprint_weight.
- `study_plan_notifications`, notification preferences, and `study_quizzes`.

The original and later migrations have overlapping historical definitions and a refactor. The final target schema must be established by migration replay on a disposable database, not by treating one early migration as the current table definition.

### 2.4 Notes, reports, and blueprints

- Short notes already use **`study_materials`** with `type = short_note`, a `level` discriminator (department/course/chapter/topic/sub_topic), and nullable curriculum FKs. The CMS supports create/edit/list/review and publishing workflow. Student frontend has `src/app/short-notes/` routes and a `ShortNotesClient.tsx`.
- Existing question feedback/report-related structures include `question_feedback`, `question_flags`, question quality/review records and their review workflow. Do not create `question_reports` before mapping these existing tables and their moderation semantics.
- Blueprint storage is already structured around `blueprints`, `blueprint_courses`, `blueprint_areas`, `blueprint_competencies` and related tables. CMS editors already accept course/area `weight_percentage` values and validation screens inspect weight distribution. Do not create `blueprint_weights` until confirming whether the existing blueprint/course/area rows can represent the required department/course/year weight without duplication.
- Existing learning/reading tracking models include `StudySession`, `ReadingSession` and study-material analytics. Their event grain and student ownership must be checked before deciding whether `note_events` is needed.
- Existing study-plan exam date and planned-minute/availability fields may cover parts of `student_goals`; a new goals table is not yet justified.

## 3. Quiz flow: loading → answer capture → score

### 3.1 Current standalone quiz flow (verified)

1. Student loads published quizzes: `GET /api/v1/standalone-quizzes` (auth, student role). Public listing is a metadata-only route.
2. Student starts: `POST /api/v1/standalone-quizzes/{id}/start`. `StudentStandaloneQuizController::start()` obtains the student from the Sanctum request and calls `StandaloneQuizService::start()`. The service locks the quiz row, checks availability and attempt limits, then creates or resumes an in-progress attempt.
3. The start response includes `questionPayload()`. It serializes question text/type/points/media and option IDs/text. It intentionally does **not** serialize `is_correct`, accepted answers, right ordering or matching pairs.
4. Client saves an answer: `POST /api/v1/standalone-quizzes/attempts/{attemptId}/answers`. The controller checks attempt ownership. `StandaloneQuizService::saveAnswer()` locks the attempt, checks that the question belongs to the quiz, validates selected option IDs and uses update-or-create for the answer row.
5. Student submits: `POST /api/v1/standalone-quizzes/attempts/{attemptId}/submit`. The controller checks ownership; the service locks the attempt, checks its state, validates question membership and evaluates answers on the server. Result serialization is controlled by the quiz's answer/explanation display settings.
6. Resume uses `GET /api/v1/standalone-quizzes/attempts/{attemptId}`, with an ownership check; an already submitted attempt returns the result payload.

Key files:
- `routes/api/v1/standalone-quiz.php`
- `app/Http/Controllers/Api/V1/StandaloneQuiz/StudentStandaloneQuizController.php`
- `app/Services/StandaloneQuiz/StandaloneQuizService.php`
- `app/Models/StandaloneQuizAttempt.php`, `StandaloneQuizAnswer.php`

**Capture limitation:** current standalone answer persistence is one row per question per attempt (upsert), not an immutable answer-event stream. It does not currently expose the full event history needed for every retry/change as a sequence of attempts.

### 3.2 Exam-based flow (separate pipeline)

Exam-based practice/test flows use the exam/question endpoints, create an `exam_attempts` row, then submit through the standard exam submission pipeline, persisting per-question `student_answers`. Practice routes explicitly state that they reuse the standard exam attempt and submission path. Relevant files include:

- `routes/api/v1/exam.php`, `routes/api/v1/practice.php`
- `app/Models/ExamAttempt.php`, `app/Models/StudentAnswer.php`
- `app/Services/QuestionStatisticsService.php`
- the exam submission controller/service used by the routes.

This flow is distinct from the standalone quiz controller. The full matrix of every public, authenticated, practice, mock, and legacy route still needs a final endpoint-by-endpoint pass before implementation. Do not merge the two pipelines by changing their current contracts.

## 4. Correct-answer exposure

- **Standalone quiz start/resume:** verified safe in `StandaloneQuizService::questionPayload()`; option payloads contain IDs/text and no correctness flags or accepted answers.
- **Standalone quiz result:** correct-answer/explanation visibility is controlled by quiz settings after submission.
- **Exam-based active attempt:** existing exam audit documentation says active attempts return limited data and do not expose answer keys; completed result review includes question-by-question review. The exact serialization path for every exam mode and public route remains an implementation gate.
- **Global conclusion:** answer-key absence is verified for the standalone question payload, not yet exhaustively proven for every exam/legacy endpoint. Before changing any serializer, add tests asserting no answer key is returned before submission for each supported student quiz mode.

## 5. Current difficulty calculation

The current question-statistics implementation is in `app/Models/QuestionStat.php` and `app/Services/QuestionStatisticsService.php`.

- `QuestionStat::recordAnswer()` increments total_attempts and correct/wrong/skipped counters, then recalculates difficulty.
- `recalculateDifficulty()` computes `difficulty_index = correct_answers / total_attempts` and `difficulty_score` as the percentage correct.
- `getDifficultyLevel()` maps correct rate: ≥90 very easy; ≥75 easy; ≥50 medium; ≥25 hard; otherwise very hard.
- Confidence is based on total attempts: ≥100 high; ≥30 medium; otherwise low.
- The service processes completed exam submissions and records question statistics. The denominator includes the current aggregate attempt count and skipped answers; this is not the new specification's first-attempt-only student share.

**Difference from requested rule:** requested difficulty must use the share of students correct on their first attempt and require at least 30 students. Current implementation is aggregate attempt correctness; its 30 threshold applies to confidence, not the minimum sample rule for a difficulty label. Do not overwrite existing difficulty semantics in place without a compatibility plan.

## 6. Feature status matrix

| Requested capability | Status | Evidence / gap |
|---|---|---|
| Capture quiz sessions | Partial | Exam attempts and standalone quiz attempts exist as separate session records. |
| Capture each answer attempt, retries and idempotency | Partial | Student answers and standalone answers exist; both are largely per-question/per-session records. No unified append-only question-attempt ledger with the requested client idempotency key was verified. |
| Per-question timing and answer changes | Partial | `student_answers` has time_taken_seconds, initial_selected_option_id, answer_change_count and first_answered_at. Equivalent complete capture is not present in standalone answer schema. |
| Course/chapter/topic/subtopic question tags | Partial | Question taxonomy columns and mapping tables exist; standalone quiz question rows are independent and do not inherently have these tags. |
| Existing mastery | Exists, but different rules | `MasteryEngineService` and `student_mastery_profiles` calculate overall/course/topic profiles using quiz (35%), accuracy (30%), consistency (20%) and improvement (15%). |
| Requested latest-attempt mastery and 10-question gate | Missing | Existing engine does not implement this exact calculation or threshold. |
| Coverage | Missing | No verified published-question coverage metric matching the requested definition. |
| Bloom breakdown | Partial | `questions.bloom_level` exists; requested answer-based mastery grouped by Bloom level is not verified. |
| Difficulty breakdown | Partial | Question difficulty fields and `question_stats` exist; requested first-attempt, 30-student calculation differs. |
| Repeated mistakes / revision list | Partial | Answer history and performance screens exist; requested repeat-wrong-2+ logic and unified revision queue are not verified. |
| Blueprint weights | Partial | Existing blueprint/course/area weight percentages and CMS validation exist. Requested department/course/year weighting contract needs mapping. |
| Readiness and weighted priority | Missing | Existing mastery/adaptive summaries are not the specified weighted readiness calculation. |
| Peer averages (20-student gate) | Missing for this spec | Existing leaderboards are not the requested anonymized group average. |
| Addis Ababa day boundaries | Not verified for this feature | Current services use application `now()`; timezone configuration and explicit boundary tests need review. |
| Study plan and progress | Exists | Plans, targets, availabilities, tasks, progress/adaptive endpoints and student pages exist. |
| Daily goal / target exam date | Partial | Plan exam_date and planned-minute/availability fields exist; standalone student goal semantics not verified. |
| Short notes | Exists, partial for this feature | CMS CRUD/workflow and student short-note routes exist. Requested note-open/finish events and practice-5-question loop are not verified. |
| Note event tracking | Partial / unresolved | Reading/study tracking models exist; determine if their grain and note linkage are adequate before adding events. |
| Student question reports | Partial | Feedback/flags exist; requested report reason/status/ownership flow needs mapping. |
| Student self-reported exam results + consent | Missing for this spec | Exam attempts are Ofijan assessments, not a verified consented external-result record. |
| University averages | Missing for this spec | University is stored on user; no verified privacy-safe aggregate with cohort thresholds. |
| CMS question-tag quality | Partial | Question-quality dashboard and question curriculum mapping validation exist. |
| CMS low question count per subtopic | Not verified | Requires a dedicated count view or extension of existing quality/coverage screens. |
| CMS weight validation | Partial | Existing blueprint validation screens inspect distribution; exact total-100% warning by department/year must be checked. |
| CMS note editor / draft / preview / publish | Exists, partial | Existing short-note create/edit/list/review/publish workflows. |
| CMS review queue under 30% correct or reported | Partial | Question review batches and quality dashboards exist; requested threshold-driven queue is not verified. |
| CMS note usage / inactive / exam result reports | Partial | Study analytics, at-risk and study progress pages exist; note usage and consented results need confirmation. |
| Student dashboard readiness + coverage + top actions + trend | Partial | Existing student dashboard and mastery/adaptive APIs exist; requested metrics are not established. |
| Student mastery drill-down | Partial | Existing mastery profile/course/topic APIs exist; no verified chapter/subtopic drill-down using requested rules. |
| Result review / mistake filters / note links | Partial | Existing exam result review and short-note pages; exact integrated links and retry filters not verified. |
| Mobile-first loading/empty/error/offline retry states | Partial / not fully audited | Frontend has loading/error routes and API infrastructure; per-quiz offline queue/idempotent replay is not verified. |

## 7. Proposed design — pending approval

The principle is **reuse existing entities; add only the missing event/analytics facts**.

### 7.1 Capture phase

1. Keep `exam_attempts` and `standalone_quiz_attempts` as the existing session/attempt owners. A new generic `quiz_sessions` table would duplicate session state unless a concrete cross-pipeline requirement proves it necessary.
2. Add a new append-only `question_attempts` ledger only if it is needed to retain every answer event across the two pipelines. It must reference the source attempt type/ID and distinguish normal `questions` from `standalone_quiz_questions`; the latter do not automatically have curriculum tags. Store a unique `client_request_id`, server-graded correctness, answer order, first-attempt flag, time and answer-change metadata. Do not backfill fake rows from aggregate scores.
3. For exam-based answers, reuse existing `student_answers` timing/change/snapshot columns where they are sufficient; do not create duplicate fields before checking final migration state.
4. For standalone quiz answers, extend the existing answer capture path or ledger so retries/change history can be represented without breaking its existing one-row-per-question result contract.
5. Add server-side validation for curriculum tag consistency and an aggregate/tag-quality report; reuse question mapping and quality services.
6. Preserve old API payloads and add fields/endpoints additively.

### 7.2 Insights phase

- Add one backend configuration file for every requested threshold and weighting rule.
- Build the requested mastery calculation over immutable attempt rows: latest attempt per question for mastery; first attempt only for difficulty; 10 distinct-question gate; explicit Weak/Improving/Strong boundaries.
- Compute coverage against published questions using a documented canonical curriculum mapping rule.
- Use existing blueprint tables/weights after confirming their relationship to department, course and blueprint year. Avoid a parallel `blueprint_weights` table if the existing blueprint model can represent the weight.
- Add readiness and priority calculations with zero-denominator guards; always return coverage beside readiness. Readiness must not be described as pass probability.
- Peer/university aggregates must enforce the 20-student minimum and must not expose identifiable peer rows.

### 7.3 Notes and retention phases

- Continue using `study_materials` for notes. Add `note_events` only if `ReadingSession` / existing material analytics cannot represent note open and completion correctly.
- Reuse `study_plans`, targets, tasks and availability for plan progress. Decide whether goals fit existing plan fields before adding a separate `student_goals` table.
- Reuse `question_feedback` / `question_flags` if their lifecycle supports the report workflow; otherwise extend them rather than create a parallel report queue.
- Add a consented external `exam_results` record only for results that are not already represented by Ofijan's own `exam_attempts`.

### 7.4 API proposal

Additive student API groups, following current V1 route conventions:

- Session lifecycle: start/resume, submit answer idempotently, finish; adapter over existing attempt/session services.
- Insights overview: readiness, coverage, trend and three next actions.
- Mastery drill-down: course → chapter → topic → subtopic.
- Bloom/difficulty breakdown.
- Paginated mistakes and revision list.
- Study-plan progress.
- Note read and note-event tracking.
- Goals, question report and consented exam result.

Admin/CMS API groups:

- Question tag-quality and hierarchy validation.
- Published question counts by subtopic.
- Blueprint weight read/write/validation using existing blueprint entities.
- Short-note draft/preview/publish using existing study-material workflow.
- Threshold/report queue, note usage, inactive-student and restricted exam-result aggregates.

Student IDs must always come from the authenticated principal. All result/attempt reads must be ownership-scoped. Do not expose answer keys before server-side submission.

### 7.5 Screen/file impact map

| Area | Existing files/areas to extend (not yet changed) |
|---|---|
| Backend routes | `routes/api/v1/my-learning.php` (existing aggregator includes this route file); `routes/api/v1/mastery.php`; `routes/api/v1/study-plan.php`; `routes/api/v1/standalone-quiz.php`; `routes/api/v1/exam.php` |
| Backend services/controllers | `app/Services/MasteryEngineService.php`, `QuestionStatisticsService.php`, `StandaloneQuiz/StandaloneQuizService.php`, existing exam submission service/controller, study-plan controllers/services; add focused insight services only after domain boundaries are agreed |
| Backend models/migrations | `Question`, `StudentAnswer`, `StandaloneQuizAnswer`, `ExamAttempt`, `StandaloneQuizAttempt`, blueprint and study-material models; add a narrowly scoped event ledger migration if required |
| CMS question quality | `src/app/(cms)/admin/question-quality/page.tsx`, existing question mapping/quality APIs and `src/lib/api.ts` |
| CMS review | `src/app/(cms)/admin/question-review/`, `src/app/(cms)/admin/short-notes/`, `src/app/(cms)/admin/blueprints/` |
| CMS reports | Existing `study-analytics`, `study-at-risk`, `study-progress`, and `study-plans` admin areas |
| Student dashboard | `src/apps/exams/pages/StudentDashboard.tsx`, relevant `src/app/student/` routes and shared API client |
| Student mastery/results | `src/app/student/performance/`, exam result/player routes, `src/app/quiz-hub/`, `src/app/quiz/` |
| Student study plan | `src/features/study-plan/`, `src/app/study-plan/`, `src/app/student/study-plan/` |
| Student notes | `src/app/short-notes/`; existing `src/features/short-notes/` directory has no files at the inspected branch ref |

Exact component/API call sites should be confirmed before editing; this map is an impact guide, not a claim that every listed file must change.

## 8. Proposed migration decisions and risks

| Candidate data | Initial decision | Reason / risk |
|---|---|---|
| `quiz_sessions` | Do not add yet | Two attempt/session tables already exist. A wrapper would duplicate lifecycle state. |
| `question_attempts` | Likely new append-only table | Existing answer rows are not a complete immutable event stream. Must support both question ID namespaces and source attempt IDs. |
| `blueprint_weights` | Do not add yet | Existing blueprint/course/area weight model likely covers this; map department/year ownership first. |
| `short_notes` | Do not add | Existing `study_materials` stores short notes. |
| `note_events` | Conditional | First assess `ReadingSession` and existing material analytics. |
| `student_goals` | Conditional | Existing study plan stores exam date and availability/planned-minute data. |
| `question_reports` | Do not add yet | Existing feedback/flag/review structures may be extended. |
| `exam_results` | Likely new for self-reported external results | Must be separate from Ofijan exam attempts and include explicit consent. |

Any new migration must be additive, reversible, tested up/down on a disposable test database, and must not delete or overwrite existing records. Down migrations must not silently destroy newly captured user data; where dropping a new table would destroy user-created records, rollback policy needs explicit approval before implementation.

Key risks:
- Two distinct question ID namespaces (normal question bank vs standalone quiz questions).
- Duplicate or ambiguous curriculum mappings for one question.
- Existing answer upserts lose intermediate answer states unless an event ledger captures them.
- Existing mastery caches/profiles have different semantics and must not be relabelled as the new readiness score.
- Blueprint weight models are nested and may be versioned; summing the wrong level can double-count.
- Legacy and current API clients depend on existing quiz contracts.
- Some old attempts have only aggregate scores; they must remain aggregate-only, never converted into invented per-question attempts.
- Timezone must be explicitly set/tested as `Africa/Addis_Ababa`; current use of `now()` alone does not prove correct day-boundary behaviour.
- Peer and university reporting can reveal identities in small cohorts; apply minimum group sizes before returning aggregates.

## 9. Test plan to add

- No attempts; 9 distinct questions; exactly 10 distinct questions.
- Exactly 50% and exactly 80% mastery boundaries.
- Latest attempt per question for mastery; first attempt only for difficulty.
- Idempotent retry with the same client request ID; concurrent duplicate requests.
- Student A cannot read Student B's sessions, answers, notes/events, goals or results.
- No answer key in any pre-submission question payload.
- Peer/university group sizes 19 and 20.
- Addis Ababa midnight/day-boundary cases, including daylight/timezone conversion.
- Migration up and down on a disposable test database, including existing rows.
- Existing exam and standalone quiz regression tests.
- Offline answer retry after reconnect without duplicate event rows.
- Coverage and readiness always handle empty question/weight sets without division by zero.

## 10. Discovery blockers / questions before implementation

1. The uploaded file `Ofijan 100 student insights - Insights.csv` has not been inspected in this discovery pass because data analysis was unavailable. It is not safe to claim it was incorporated. No `docs/insights.xlsx` file appeared in the inspected backend `docs/` listing; the uploaded CSV is a separate file and may contain the intended backlog.
2. The complete route-by-route serialization audit for every legacy/public/exam mode is still required before any answer-key code changes.
3. Final schema replay and exact test DB setup must be checked locally; no production database was accessed.
4. Confirm whether this cross-repository discovery document should remain centrally in `ofijan-backend/docs/` or be copied into CMS/frontend docs as well. The backend copy is the proposed single source of truth.

## 11. Stop point

This document completes the current discovery work only to the extent stated above. **No application code, migrations, API contracts, CMS screens, student screens, production data or deployments were changed.** No tests/builds were run. Wait for explicit approval before Phase 1 or any additional implementation.


## 12. Uploaded 100-insight backlog — inspected 2026-12-27

The attached `Ofijan 100 student insights - Insights.csv` was read in full. It contains exactly 100 insight rows:

| Phase | Rows | Scope |
|---|---:|---|
| Phase 1 | 30 | Core mastery, coverage, Bloom, easy-question performance, mistakes, weekly trend, study-plan progress, next actions and readiness |
| Phase 2 | 42 | Deeper mastery, coverage, Bloom/difficulty, mistake resolution, progress, habits, comparison and readiness refinements |
| Phase 3 | 28 | Advanced Bloom/difficulty, time analysis, deeper comparison and readiness/pacing |

### Phase 1 backlog — build these 30 rows first

| CSV # | Insight | CSV calculation (subject to the task's overriding rules) |
|---:|---|---|
| 1 | Overall mastery | Correct ÷ answered |
| 2 | Course mastery | % correct by course |
| 3 | Chapter mastery | % correct by chapter |
| 4 | Topic mastery | % correct by topic |
| 5 | Subtopic mastery | % correct by subtopic (10+ answers) |
| 7 | Weakest topics | Bottom 5 by % correct |
| 11 | Question bank coverage | Attempted ÷ available |
| 12 | Course coverage | Attempted ÷ available by course |
| 14 | Untouched topics | Topics with 0 attempts |
| 16 | Too little data | Topics under 10 answers |
| 19 | Exam areas not covered | High weight, low coverage |
| 21 | Bloom score | % correct by Bloom level |
| 23 | Weakest Bloom level | Lowest level score |
| 26 | Remember vs Apply gap | Remember % minus Apply % |
| 31 | Easy score | % correct on easy |
| 34 | Easy questions missed | Wrong answers on easy |
| 41 | Wrong question list | All wrong answers |
| 42 | Repeated misses | Wrong 2+ times |
| 47 | Missed but common | Wrong for me, 70%+ others correct |
| 50 | Revision list | Wrong and not yet fixed |
| 51 | Weekly trend | % correct by week |
| 61 | Plan completion | Done tasks ÷ all tasks |
| 62 | Ahead or behind | Done minus due, in days |
| 63 | Daily target | Remaining work ÷ days left |
| 65 | Missed tasks | Past due, not done |
| 88 | Hard mainly for me | My score far below average |
| 91 | Today's top 3 topics | Low mastery × high weight |
| 92 | Practice set | Weak topics at my level |
| 95 | Course readiness | Mastery shown with coverage |
| 96 | Exam readiness score | Course mastery × blueprint weight |

**Precedence:** the user's task specification in the project brief overrides conflicting CSV formulas and thresholds. In particular, mastery uses the latest attempt per question; the minimum evidence gate is 10 different questions; difficulty uses first attempts and at least 30 students; peer averages require at least 20 students; readiness and priority use the specified blueprint formulas; coverage is always displayed with readiness. CSV rows are a backlog, not permission to weaken those rules.

Rows marked Phase 2 and Phase 3 are documented as later backlog only. Do not implement them in Phase 1 without explicit approval.

## 13. Expanded answer-key exposure audit — confirmed exceptions

The route and serializer inspection found that the earlier blanket statement that active exam question payloads are answer-key-free is not universally true.

| Route / code path | Current behaviour found | Conflict with this project requirement |
|---|---|---|
| `GET /api/v1/exams/public/{id}/questions?mode=study` and its legacy mirror | `PublicExamController::getQuestions()` sets `$revealAnswerKey` when the authenticated user has an active study-mode attempt. The payload includes `answer`, `explanation`, option `is_correct`, and matching answer data before that question is submitted. | **Confirmed conflict.** Project rule says never send the answer key before submission. |
| `GET /api/v1/exams/{id}/sample-questions` | `ExamSampleController::buildSample()` intentionally includes `is_correct` and explanation in up to five public sample questions. | **Confirmed conflict** if the new rule applies to every browser-visible question, including marketing/SEO samples. |
| `GET /api/v1/departments/{id}/sample-questions` | `DepartmentSampleController` intentionally returns up to ten premium sample questions including their answers via the same sample builder. | **Confirmed conflict** under a universal no-pre-submission-key rule. |
| Standalone quiz start/resume | `StandaloneQuizService::questionPayload()` intentionally excludes correctness, accepted answers, correct order and correct pairs. | No pre-submission answer key found in this serializer. |
| Standalone quiz submitted result | `resultPayload()` returns answer keys only when the quiz's `show_correct_answers` setting is enabled. | Post-submission path; consistent with the rule if result access is ownership-checked. |
| Exam question bank / `QuestionResource` | V1 question-bank routes and the legacy `/questions` routes are staff-role protected; `QuestionResource::shouldIncludeAnswer()` limits answer fields to admin/encoder/teacher. | Intended staff-only exception; confirm staff role policy remains enforced. |
| Direct `StudentAnswerController::submitAnswer()` in study mode | The response includes correctness, correct answer and explanation after the student submits that answer. | Post-submission feedback; consistent with the rule. |

Relevant files:
- `routes/api/v1/exam.php`
- `routes/api/v1/standalone-quiz.php`
- `routes/api/legacy.php`
- `app/Http/Controllers/Api/V1/Exam/PublicExamController.php`
- `app/Http/Controllers/Api/V1/Exam/ExamSampleController.php`
- `app/Http/Controllers/Api/V1/Exam/DepartmentSampleController.php`
- `app/Services/StandaloneQuiz/StandaloneQuizService.php`
- `app/Http/Resources/QuestionResource.php`
- `app/Http/Resources/ExamQuestionResource.php`
- `app/Http/Controllers/Api/V1/Question/StudentAnswerController.php`

### Decision required before implementation

The new rule conflicts with existing product behaviour in three places: active study-mode question delivery and the two public sample endpoints. No code was changed. Before Phase 1, confirm that the new requirement is universal and therefore supersedes those existing behaviours. If yes, the future implementation must remove answer-key fields from those pre-submission responses while preserving explanations/answers only after submission. Public samples can still show question text/options, but not the correct option until a student submits.

The public sample endpoints appear intentionally designed for SEO/content preview. This is a product trade-off, not a reason to silently weaken the requested security rule.

## 14. Updated discovery stop point

The CSV backlog is now incorporated, and the answer-key audit has identified concrete exceptions. Still not executed: local schema replay, automated tests, lint, frontend builds, or exhaustive inspection of every non-quiz controller that might serialize question resources. No production database was accessed and no application implementation was changed.

**Stop before Phase 1.** Await confirmation on the answer-key behaviour above and approval of the discovery document.

---

## 15. Phase 0 addendum — master feature inventory and additional verification (2026-12-29)

This addendum extends the discovery above with the master feature inventory, bot-code location, short-note prompt status and the additional accepted rules. No code was changed.

### 15.1 Three-repository communication (verified)

| Repository | Remote | Stack (declared) | Auth to backend |
|---|---|---|---|
| `ofijan-backend` | `https://github.com/biblecode123-ai/ofijan-backend.git` (this workspace) | PHP ^8.0.2 / Laravel ^9.19 / Sanctum ^3.3 | Source of truth for data, APIs, calculations, scheduler |
| `ofijan-cms` | `https://github.com/biblecode123-ai/ofijan-cms.git` (cloned to `/tmp/scratchpad/ofijan-cms`) | Next.js ^15.6.0-canary.60 / React ^18.3.1 / TypeScript ^5.3.3 / Vitest ^4.1.10 | Centralized API client `src/lib/api.ts`; calls backend V1 routes |
| `ofijan-new-front` | `https://github.com/biblecode123-ai/ofijan-new-front.git` (cloned to `/tmp/scratchpad/ofijan-new-front`) | Next.js ^16.3.8 / React 19.2.3 / TypeScript 5.9.3 | Single transport `src/shared/lib/apiClient.ts` |

Backend API entry point: `routes/api.php` loads `routes/api/v1.php` plus legacy routes; V1 routes split into module files under `routes/api/v1/`. Frontend uses `src/shared/lib/apiClient.ts`; CMS uses `src/lib/api.ts`.

### 15.2 Master feature inventory (status definitions: COMPLETE = implemented, connected and verified; PARTIAL = some functionality exists but important requirements missing; MISSING = none; BLOCKED = depends on unavailable/unreliable data; NEEDS VERIFICATION = source exists but behaviour not established)

| Feature | Backend | CMS | Frontend | Overall status | Existing implementation | Remaining work |
|---|---|---|---|---|---|---|
| Question attempts | PARTIAL | PARTIAL | PARTIAL | PARTIAL | `exam_attempts` + `student_answers`; `standalone_quiz_attempts` + `standalone_quiz_answers`; study quizzes. Capture metadata migration added 2026-12-27 for standalone answers. | Unified append-only `question_attempts` ledger with client idempotency key; first-attempt flag; answer changes; view-only image exclusion |
| Mastery calculation | PARTIAL | PARTIAL | PARTIAL | PARTIAL | `MasteryEngineService` + `student_mastery_profiles` (quiz 35%, accuracy 30%, consistency 20%, improvement 15%) | Replace with latest-attempt mastery, 10-question gate, Weak/Improving/Strong boundaries |
| Topic coverage | MISSING | MISSING | PARTIAL | MISSING | No verified published-question coverage metric | Coverage = distinct attempted / published questions by scope; show beside readiness |
| Readiness | MISSING | PARTIAL | PARTIAL | MISSING | Existing mastery/adaptive summaries are not the specified weighted readiness | Blueprint-weighted readiness with zero-denominator guards; unpracticed course = 0 |
| Bloom analysis | PARTIAL | MISSING | PARTIAL | PARTIAL | `questions.bloom_level` exists | Answer-based mastery grouped by Bloom level; no fabrication where tagging absent |
| Difficulty analysis | PARTIAL | PARTIAL | PARTIAL | PARTIAL | `QuestionStat` aggregate attempt correctness; confidence by attempt count | First-attempt share, >=30 students, Easy/Medium/Hard thresholds 70/40 |
| Repeated mistakes | PARTIAL | PARTIAL | PARTIAL | PARTIAL | Answer history and performance screens exist | Repeat-wrong >=2 logic, unified revision queue, retry action |
| Study recommendations | PARTIAL | MISSING | PARTIAL | PARTIAL | Existing adaptive study plan + mastery recommendations | Prioritised top-3 recommendations with evidence and links |
| Short-note tracking | PARTIAL | EXISTS | PARTIAL | PARTIAL | `study_materials` short notes, CMS CRUD/workflow, frontend short-notes routes, `ReadingSession` | Note open/finish events, practice-5-questions loop, before/after measurement |
| Weekly reports | MISSING | MISSING | MISSING | MISSING | No weekly report snapshot system found | Monday-Sunday Addis Ababa, immutable snapshots, archive, comparison |
| Telegram personal reports | PARTIAL | PARTIAL | PARTIAL | PARTIAL | Bot + webhook in backend; `TelegramAccount`, linking via 6-digit code; `TelegramDeliveryLog`; department daily posts | Secure linking token (short-lived single-use), opt-in, private delivery queue, retries, opt-out, disconnect, admin monitoring |
| Study plan analytics | EXISTS | EXISTS | EXISTS | PARTIAL | Plans, targets, availabilities, tasks, progress/adaptive endpoints and pages | Plan completion, overdue, days behind, daily target, finish date, reorder |
| Goals | PARTIAL | MISSING | PARTIAL | PARTIAL | Plan exam_date and planned-minute/availability fields | Decide if separate `student_goals` needed; exam date + daily study time UX |
| Exam preparation | PARTIAL | EXISTS | EXISTS | PARTIAL | Exam attempts, mock breakdown, readiness screens (partial) | Course readiness, exam readiness score, biggest score gains, mock breakdown, pacing |
| Peer comparisons | MISSING | MISSING | MISSING | MISSING | Leaderboards are not the requested anonymized group average | Peer avg with >=20 students, anonymized, university/department averages |
| University comparisons | MISSING | MISSING | MISSING | MISSING | University stored on user; no privacy-safe aggregate | University average with >=20 students |
| Student engagement | PARTIAL | PARTIAL | PARTIAL | PARTIAL | `TelegramCampaign`, ad campaigns, referrals (affiliate), streaks, XP ledger | Segmentation, challenges, achievements, educational campaigns, referral tracking for learning |
| CMS insight management | PARTIAL | PARTIAL | n/a | PARTIAL | `student-insights` admin page, question-quality, study-analytics, study-at-risk, study-progress, study-plans | Tag-quality, low-count subtopics, weight validation, note editor, review queue, reports |

### 15.3 Telegram bot code location (additional rule check)

**Result: NOT BLOCKED.** The bot code lives inside the approved backend repository:

- `app/Http/Controllers/Api/V1/Telegram/TelegramWebhookController.php` — webhook set/handle, secret-token check.
- `app/Services/TelegramService.php` — `handleUpdate`, command processing, 6-digit linking code flow, exam list/start/answer/submit.
- `app/Models/TelegramAccount.php`, `app/Models/TelegramDeliveryLog.php`, `app/Models/TelegramQuestionDelivery.php`, `app/Models/TelegramDailyPost.php`, `app/Models/TelegramCampaign.php`.
- Routes under `routes/api/v1/telegram*.php` (need final enumeration).

The existing linking flow uses a 6-digit `telegram_link_code` on `users` with `telegram_link_expires_at`. This is a code-based (not token-based) flow; the brief requires a short-lived single-use secure linking token. The current flow must be reviewed for single-use/expiry and takeover prevention before reuse. No bot code was found in `ofijan-cms` or `ofijan-new-front`; the bot is backend-only, which is correct (tokens stay server-side).

### 15.4 Short-note artifacts

Both short-note artifacts are now available (supplied by owner on 2026-12-29):
- `ofijan-shortnote-dev-prompt.md` — relationship rules, blocks, backend/CMS/student requirements, tests.
- `ofijan-shortnote-template.json` — schema_version 1, blocks: paragraph, list, example, callout, table, chart (bar/line/pie), diagram (mermaid), image, code, formula; quick_check with answer_index. Hierarchy: chapter (required) → topics (in order) → optional subtopics; overview and summary have null topic/subtopic.

Full spec captured in `docs/insights-104-traceability-matrix.md` (short-note section). Short-note feature is now unblocked for Phase 4.

### 15.5 Additional accepted rules (configurable acceptance criteria)

These override earlier text where they conflict and must be stored in the single backend configuration file:

- Course mastery counts as 0 for readiness below 10 answered questions.
- Difficulty: 70%+ correct = Easy, 40-69% = Medium, below 40% = Hard.
- Forgotten: a Strong topic with no practice for 14 days.
- Peer comparisons need at least 20 students.
- Blueprints are per department and year.
- Recalculate results when an answer key is corrected, keeping history.
- View-only image questions never count toward mastery or coverage.
- Each new feature behind an on/off switch.
- Store every threshold in one configuration file (no hardcoded thresholds in controllers/services).

### 15.6 Complete insight backlog (104 rows)

The uploaded `Ofijan 100 student insights - Insights.csv` contains 100 rows (Phase 1: 30, Phase 2: 42, Phase 3: 28). The authoritative `Ofijan 100 student insights.xlsx` contains 104 rows (#1-#104). The four additional rows beyond the CSV are:

| # | Insight | Student question | Calculation | Data needed | Phase | Category | Screen | Show when | Example action |
|---|---|---|---|---|---|---|---|---|---|
| 101 | Unread weak-topic notes | Which note should I read? | Weak topics with note not opened | Note activity | 2 | Short notes | Dashboard | Note unread | Read the Joins note |
| 102 | Score after reading | Did the note help me? | Score after minus score before | Note activity, attempts | 2 | Short notes | Note page | Practice after note | Up from 40% to 70% |
| 103 | Comeback reminder | Where did I stop? | No activity for 7 days | Dates | 2 | Habits | Dashboard | 7 days inactive | Welcome back. Resume Joins |
| 104 | Goal progress | Will I be ready by exam day? | Pace vs target date and daily time | Student goals, plan | 2 | Study plan | Study plan | Goal set | Add 15 minutes daily to stay on pace |

Phase 1 still builds the 30 rows listed in section 12 of this document. Rows 101-104 are Phase 2 backlog (short notes, habits, study plan) and must not be built in Phase 1 without approval.

### 15.7 Discovery blockers requiring user decision before Phase 1

1. **Answer-key exposure policy.** Confirmed conflicts exist: `PublicExamController::getQuestions()` reveals answer keys in study mode; `ExamSampleController` and `DepartmentSampleController` include `is_correct` and explanations in public sample questions. Decide whether the universal no-pre-submission-key rule supersedes these (affects SEO/marketing samples). No code changed.
2. **`ofijan-shortnote-dev-prompt.md`** not found — supply it or authorise proceeding with existing short-note code as the spec.
3. **Feature branch creation** in `ofijan-cms` and `ofijan-new-front`. The discovery doc proposes `feature/student-insights` in each repo; create them before any implementation.
4. **Migration replay** on a disposable test DB to confirm final column/index state (442 migrations in backend; overlapping historical definitions in study plans).

### 15.8 Stop point

Phase 0 discovery is complete to the extent stated above. No application code, migrations, API contracts, CMS screens, student screens, production data or deployments were changed. No tests/builds were run. Awaiting explicit approval and the two decisions above before Phase 1.
