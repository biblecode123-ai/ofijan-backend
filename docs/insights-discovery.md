# Ofijan Student Learning Insights — Discovery

**Status:** Phase 1 security/capture work and Phase 2 learning-insights API/UI are in feature branches; verification remains incomplete  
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
- **Updated implementation conclusion:** keyless delivery is implemented for public study mode, legacy by-exam, full-exam student payload, standard exam question delivery, standalone quiz start/resume, and public exam/department samples. `ExamQuestionPayloadTest` covers public study mode, legacy by-exam, full exam, and public samples. Additional route-by-route audit and execution of the feature tests remain required before Phase 1 can be marked complete.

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

This was the original discovery-only stop point. The user subsequently approved the discovery architecture, confirmed the universal pre-submission answer-key prohibition, and instructed implementation to proceed on 2026-12-27. See Sections 15 and 16 for the implementation log and current verification status.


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
| `GET /api/v1/exams/{id}/sample-questions` | `ExamSampleController::buildSample()` now returns question text and choices only. | Keyless; stale answer-bearing cache namespace invalidated by `v3`. |
| `GET /api/v1/departments/{id}/sample-questions` | `DepartmentSampleController` uses the shared keyless sample builder. | Keyless; stale answer-bearing cache namespace invalidated by `v3`. |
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

### Decision — approved by the user on 2026-12-27

The user explicitly approved universal enforcement: students must never receive correct answers, option-level `is_correct` flags, explanations, or answer-derived multiple-correct metadata before submitting the relevant question. This applies to active study mode, public SEO samples, and all student-facing question-delivery endpoints. Post-submission feedback remains allowed, subject to ownership and quiz settings. Staff authoring endpoints remain separate and role-gated.

The user also approved proceeding with Phase 1 implementation. No further product decision is required for this security rule.

## 14. Discovery completion and implementation authorization

Discovery is complete. The user approved the proposed architecture and the universal answer-key security rule on 2026-12-27, then instructed implementation to proceed. Phase 1 work is recorded below. This document remains the single source of truth for decisions and audit status.

## 15. Phase 1 implementation log — 2026-12-27

### Security: pre-submission answer-key prohibition

The following student-facing paths were hardened:

- `PublicExamController::getQuestions()`: removed the active-study-mode exception. Question delivery no longer returns `answer`, `explanation`, option `is_correct`, or answer-derived multiple-correct metadata.
- `PracticeController`: removed the study-mode pre-submission answer-key branch.
- `QuestionController::indexByExam()`: removed answer, explanation and option correctness fields from the legacy by-exam payload.
- `ExamController::full()` and `getWithQuestions()`: student question delivery is keyless even when an admin/teacher calls the student route. Answer keys are retained only on the separately staff-role-protected `/content/exams/{id}/questions` CMS route.
- `QuestionResource`: answer-derived multiple-correct metadata is gated with the same staff-only answer policy.
- `RealExamAttemptController`: removed multiple-correct metadata from student question delivery.
- `ExamSampleController::buildSample()`: public samples now include question text and options only. The sample cache namespace was bumped from `v2` to `v3` to invalidate previously cached answer-bearing payloads.
- `DepartmentSampleController`: department samples use the keyless shared sample builder; its cache namespace was bumped from `v2` to `v3` to invalidate previously cached answer-bearing payloads.
- Standalone quiz start/resume and Study Quiz generation were inspected and found keyless; post-submission result feedback remains available under the existing ownership/completion checks.
- Frontend `PublicTestMode` and student study mode no longer call mirror endpoints to hydrate answer keys. The legacy mirror helpers now fail closed.
- Public exam and department sample components, JSON-LD and SEO copy now show keyless samples and do not claim answers are exposed in previews.
- Added regression tests that assert public sample responses omit `is_correct`, answer, and explanation fields, and that stale `v2` cached payloads are not reused.
- Post-submission answer feedback remains served by the existing submission/result endpoints.

### Capture and academic-tag checks

- Reused the existing `exam_attempts`, `student_answers`, `standalone_quiz_attempts` and `standalone_quiz_answers` structures. No generic `quiz_sessions` or duplicate question-attempt ledger was added.
- Added a reversible migration for nullable per-question timing, first-answer timestamp and answer-change count on standalone quiz answers.
- Standalone quiz reads and writes schema-check the new optional columns, so an application rollout before the additive migration does not break existing quiz delivery; timing capture becomes active once the migration is applied.
- Standalone quiz answer saves remain idempotent by attempt/question; unchanged retries do not increment answer-change count. Genuine answer changes increment it while preserving the first-answer timestamp.
- Standalone quiz API accepts optional `time_taken_seconds`; Quiz Hub sends it during saves/submission and restores it when resuming.
- Standard exam study/test clients send per-question elapsed seconds. `StudentAnswerController::submitAnswer()` validates and persists timing, initial selected option, first-answer timestamp and answer-change count.
- Existing blueprint, curriculum mapping, study-plan and note structures remain reused; no duplicate tables were added for them.
- Question-quality summary now reports missing difficulty, missing Bloom level and questions in subtopics with fewer than 10 questions. It returns the exact underfilled subtopic names/counts; the CMS dashboard shows these and exposes drilldowns with the academic tags.

### Tests added and verification status

Backend:
- Student question payload tests for public study mode, legacy by-exam, full exam and public sample routes.
- Standard exam question delivery is tested keyless for students and staff callers; the dedicated staff content route retains authoring answer fields.
- Public exam and department sample tests now explicitly reject answer-key fields and stale `v2` cache entries.
- Standalone sample payload test to assert answer/explanation fields are absent.
- Study-mode timing/first-answer/change-count test.
- Standalone timing/retry/change-count test.
- Missing difficulty/Bloom and 9-versus-10 subtopic coverage tests.

Frontend:
- Fail-closed test for legacy mirror-answer helpers.
- Quiz Hub payload/resume timing tests and race-safe queue helper tests.
- Student exam answer queue helper test verifies stale retry completions cannot discard newer answers.
- Quiz Hub now queues the latest answer per question in attempt-scoped local storage, retries on reconnect, and ignores stale request completions so a newer edit is not discarded. A pure-helper test covers the stale-retry race.
- The dedicated student exam study page and public study mode use the same attempt-scoped, per-question queue pattern; they retry after reconnect and only mark an answer submitted after server confirmation. Timed-test final submission still uses the existing local autosave and explicit retry flow.

### Scope and deployment note

GitHub history comparison shows some initial security hardening commits are already part of the shared base history and are also present on the default branches; subsequent Phase 1 capture and quality-dashboard changes are on `feature/student-insights`. This branch history is not a substitute for a deployment. A non-production Vercel preview was manually triggered for frontend commit `067c17d` and completed successfully. Production remains unchanged. The CMS repository did not resolve to a linked Vercel project. No production database was accessed.

## 16. Remaining Phase 1 verification and work

Not yet completed:
- Run the backend PHPUnit suite, CMS Vitest/lint/build, and frontend tests/lint/build.
- Verify all route-level security tests against a migrated test database and review any fixture/route failures.
- Finish the full student-facing endpoint/serializer audit, including any remaining legacy question delivery paths.
- Manually verify offline/reconnect behavior in Quiz Hub and both standard study-mode entry points; timed-test final submission retains local autosave/manual retry and needs QA.
- Validate the underfilled-subtopic metric against production-like fixture data without accessing production.
- Review the final diffs against the intended feature branches and confirm no unintended default-branch changes.
- API capture/security contract is documented in `docs/api/student-insights-capture.md`; verify it against route tests and final API responses.

No Phase 2 insight calculations, Phase 3 note workflows, production data changes, production deployment, or merge have been performed. The three feature branches are each one commit behind their respective default branch and have not been rebased/merged. A Vercel preview deployment for frontend commit `067c17d8985214f2f226b3d74956d64238c13feb` completed successfully: Next.js compilation, TypeScript, and static generation (97/97 pages) passed. It is preview-only; no production alias was assigned. The build emitted non-blocking npm environment/install-script warnings, a Node deprecation warning, and a font override warning for Atkinson Hyperlegible Next. Backend and CMS validation workflows were added. Both GitHub Actions jobs failed before runner assignment (`runner_id=0`, no steps/logs exposed), so this is not evidence of a code/test failure and the tests remain unverified. CMS has no Vercel project connection in the connected Vercel team. CMS tests/lint/build and frontend unit tests/lint have not been run. Phase 1 is still in progress and must not be marked complete until a clean frontend build and the required tests pass.

## 8. Phase 2 implementation update (2026-12-27)

The user authorized continuing into Phase 2. Implementation remains isolated on `feature/student-insights`; no merge, production migration, or deployment was performed.

### Backend
- Added `StudentLearningInsightsService` and student-only `GET /api/v1/student/learning-insights`.
- Student identity is derived from the authenticated Sanctum user; no student ID is accepted in the request.
- Read-only aggregation reuses approved canonical questions, exam-based `student_answers`, `study_quiz_answers`, curriculum tags, `user_daily_analytics`, and existing study plans/tasks.
- Coverage is scoped to the student's department when the profile has a department; otherwise the response explicitly identifies the all-departments scope.
- Mastery uses the latest graded answer per distinct canonical question; topic/subtopic classifications require 10 distinct questions.
- Response includes mastery, coverage, Bloom, tagged and empirical difficulty, mistake lifecycle, progress, spaced revision dates, peer comparisons, validated blueprint-weighted readiness, study-plan progress/reordering/peer pace, activity streaks, timing, and next actions.
- Standalone quiz answers are excluded until their separate question IDs have verified canonical curriculum mappings.
- Peer comparisons and blueprint-weighted readiness are shown only when their cohort/blueprint validation thresholds are met. Mock-exam course/Bloom breakdown remains unimplemented.

### Frontend
- Added a Learning Insights tab to the student performance page and a mobile-responsive panel for mastery, coverage, Bloom/difficulty, mistakes, progress, plan completion, and next actions.
- First preview attempt failed because literal newline escape characters were inserted into two TypeScript files. Those syntax errors were corrected and a new preview build was started; final build status is pending.

### CMS
- No new CMS screens were added in Phase 2. The existing question-quality dashboard and blueprint editing/validation workflows are the current source for question tags and blueprint weights. A separate CMS feature would duplicate existing workflows until a concrete gap is demonstrated.

### Verification
- Added `StudentLearningInsightsTest` for authentication, role restriction, empty-state/zero-denominator handling, latest-answer mastery, and distinct-question coverage.
- Expanded the backend GitHub Actions workflow to include Phase 2 service/controller/route/test syntax and feature tests.
- GitHub Actions jobs are still failing before any steps are recorded (runner/job logs are absent); this is not a passing test result and does not establish a code failure. The latest run status must be checked again before declaring backend tests complete.
- Frontend preview build is pending after the syntax correction. Frontend lint and unit tests have not been run.
- No production data was queried or changed; no deployment or merge was performed.


## 9. Phase 2 verification update — 2026-12-27 (continued)

Additional Phase 2 work on the feature branch:
- Validated blueprint weighting against the existing `blueprints`, `blueprint_themes`, and `blueprint_courses` schema; readiness is withheld unless theme shares and each theme's course weights sum to 100%.
- Fixed the readiness/plan calculation order so the study-plan prioritizer receives an initialized readiness result.
- Added empirical question difficulty based on first graded exam answer per student/question, requiring at least 30 distinct students per question; the API returns aggregate difficulty bands only.
- Added deterministic source ordering for ties between exam and study-quiz answer events.
- Updated the frontend to display empirical difficulty and corrected the mistake-hotspot field name.
- Added empty-state assertions for readiness and revision results.

Current verification:
- The backend GitHub Actions run for the Phase 2 feature branch completed with failure but returned no job steps or logs. The rerun also completed without steps/logs. This does not verify the PHP tests or establish a code-level test failure.
- An earlier frontend Vercel preview reached READY with compilation, TypeScript, and 97/97 static pages. It predates the latest cohort UI additions. New Vercel deployment creation is temporarily blocked by the account's 24-hour API deployment quota.
- The three repositories' default branches already contain earlier merged PR snapshots, but the latest Phase 2 work remains ahead on `feature/student-insights`. Compare showed backend 64 commits ahead/1 behind, frontend 43 ahead/1 behind, CMS 3 ahead/1 behind. Do not merge or rebase this divergent feature branch without an explicit decision.
- No production deployment, production data read/write, or migration was performed.


## 10. Phase 2 follow-on work — 2026-12-27

- Added empirical difficulty classification from first graded exam answers per student/question (minimum 30 students/question; Easy ≥80% correct, Medium 50–<80%, Hard <50%).
- Added hard-question cohort count (minimum 20 students/question, below 40% correct) and same-department study-plan pace comparison (minimum 20 students with active plans). Only aggregate metrics are returned; no peer IDs or answer rows are exposed.
- Changed department-scoped cohort filters to SQL subqueries rather than large materialized ID lists.
- Corrected the frontend to render the hard-question aggregate shape and study-plan peer pace.
- Added frontend GitHub Actions workflow using Node 22. The unit tests passed 519/519 and targeted ESLint passed for the new panel; the latest Next.js build rerun is pending. The earlier whole-repository lint attempt found 808 baseline issues, so the workflow now scopes lint to the new panel.
- Vercel preview at commit `6d3802ad31bf70a551cd17796eefffa2b559104b` reached READY. Build logs show Next.js compilation, TypeScript completion, and static generation 97/97. The preview does not include the latest follow-on commit yet.
- Backend GitHub Actions continues to fail before exposing steps/logs. The cause is unknown from the available run details; PHP tests remain unverified.
- The latest feature branches remain divergent from default branches. No rebase, merge, production deployment, or production database operation was performed.


## 11. Latest verification snapshot — 2026-12-27

- Frontend: 519 unit tests passed; targeted ESLint for `LearningInsightsPanel.tsx` passed. The first build exposed panel response-type mistakes; those were corrected, and the latest build workflow is running again.
- Whole-repository ESLint is not clean: the earlier run reported 1,068 total problems (808 errors, 260 warnings) across existing code, including many unrelated files. Phase 2 does not silently claim this full-repository lint passed.
- Backend: the latest Actions run failed before either the standalone PHP syntax job or database-backed test job recorded a step. No runner/job logs were exposed, so backend syntax and feature tests remain unverified.
- Frontend npm installation reported 21 dependency advisories (9 moderate, 10 high, 2 critical) across the dependency tree. Production-vs-development impact has not yet been triaged; no dependency upgrades were applied.
- The current Vercel preview is an earlier Phase 2 snapshot, not the latest cohort additions. Vercel rejected another deployment because the account exceeded its 24-hour API deployment quota.
- Latest Phase 2 code remains on `feature/student-insights`; no merge/rebase, production deployment, production database read/write, or migration was performed.


## 12. Phase 2 inventory mapping — 2026-12-27

The uploaded 100-insight CSV contains 42 rows explicitly marked Phase 2. The feature branch now implements the Phase 2 rows across mastery, coverage, Bloom, difficulty, mistakes, progress, study-plan finish estimates, habits, time, comparisons, revision, plan ordering, readiness, and mock breakdown.

The remaining scope limitation is architectural rather than a missing Phase 2 insight: the proposed nine read endpoints are consolidated into one `GET /api/v1/student/learning-insights` response, so independent pagination/drill-down APIs are not yet present. The Phase 2 list views are bounded in the response (top five topics, latest five mock tests, top seven study-plan tasks, and limited revision display).

Mock classification is explicit: completed `exam_attempts` in `exam_modes.name = 'test'` and `exam_categories.is_real_exam = false`. If Ofijan intends a different source to represent mock quizzes, this definition should be confirmed before merge.


## 13. Phase 2 coverage and release gates — 2026-12-27

- The CSV inventory contains 42 Phase 2 rows; each is represented in the backend service response and student Learning Insights UI, including the completed mock-test course/Bloom breakdown. The implementation mapping is recorded in `docs/insights-phase2-design.md`.
- Frontend GitHub Actions run `52167204194` completed successfully: 519 unit tests, targeted ESLint for the new panel, and Next.js production build; TypeScript passed and all 97 static pages generated.
- Production dependency audit found 11 advisories in the frontend dependency tree (2 moderate, 8 high, 1 critical). The critical advisory affects the lockfile's Next.js 16.3.8. A non-forced `npm audit fix` candidate is being tested on the feature branch; no forced/breaking update or production dependency change has been made.
- The full dependency tree initially reported 21 advisories (9 moderate, 10 high, 2 critical). Production-only audit is the relevant release gate; the remaining transitive critters/css-selector chain may require a separate decision if non-breaking fixes cannot resolve it.
- Backend Actions run `52167342043` failed before either PHP syntax or feature-test jobs exposed steps/logs. Backend runtime tests, PHP syntax checks, and the new mock/timezone regression tests remain unverified.
- Vercel preview deployment creation is temporarily blocked by the 24-hour API deployment quota. The earlier READY preview predates the latest cohort/mock UI changes.
- No production deployment, production data operation, migration, merge, or rebase has occurred.
