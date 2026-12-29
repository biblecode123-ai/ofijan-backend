# Ofijan audit (29 Dec 2026)

Audited commits: backend `721c3716` (main), CMS `b8c1e5a` (master), website `849a6d7e` (main).
`telegram-exam-bot` was not opened. The live server, its `.env` and its database were **not** seen.

**How:** code read end to end; migrations run on an empty MariaDB; related tests run; suspected faults reproduced with a probe test. "Ran" below means it was executed on that test copy.

## Most serious findings

| # | Finding | Evidence |
|---|---|---|
| C1 | **The v1 webhook accepts anyone when no secret is set.** It compares a missing header with an empty secret and they match. Forged updates could link accounts, answer or submit exams | Ran: `GET /api/v1/telegram/set-webhook` without a secret returned 200; same comparison in `handleWebhook`. The legacy `/api/telegram/webhook` is safe (401) |
| C2 | **Private results are posted in the group.** "Answer in the Bot" is a callback button, so the bot replies in the chat where it was pressed: question, then "Correct"/"Incorrect" | `DailyQuizSender::sendQuestion`, `TelegramService::processCallback` / `answerChallenge` use the group's chat id |
| C3 | **Every question goes out in both modes.** A quiz poll reveals the answer, then a button offers the same question for mastery | `DailyQuizSender::sendQuestion`, "Companion message" |
| C4 | **New mastery calculation crashes** for any student with a standalone quiz answer (`course_id` does not exist on `standalone_quiz_questions`) | Ran: SQLSTATE 42S22 |
| C5 | **Weekly reports silently produce nothing** for those students: the crash is swallowed by an empty `catch` | Ran: 1 active student, 0 reports, no error |
| C6 | **Performance page API fails on a clean database:** it reads `questions.difficulty_level`, which no migration creates | Ran: `/student/learning-insights` returned 500. Live may have the column by hand: UNVERIFIED |
| C7 | **Any signed-in student can start the reminder job for everyone** | `POST /insights/engagement/reminders/process` has only `auth:sanctum` |
| C8 | **Link codes can be guessed:** 6 digits, no attempt limit; one Telegram account can be linked to several users | `TelegramService::handleLinkingCode` |
| C9 | **Nothing stops a test server from posting to the real channel** | No environment check in any sender |
| C10 | **Two schedulers can post the daily quiz:** Laravel and the CMS `/api/cron/telegram-quiz`, each with its own log | `Kernel.php`; CMS `route.ts` |
| C11 | **Telegram tests have not been running:** 17 of 23 stop with `undefined method refreshDatabase()` | Ran |

Found while fixing:

| # | Finding | Evidence |
|---|---|---|
| C12 | **Linking by code could not work:** it saved to `users.telegram_link_code`, a column an older migration moved away | Read, and column missing on the test copy |
| C13 | **Admin alerts by Telegram fail:** they look up `users.role`, which no migration creates | Same; now covered by a test |
| C14 | **CMS weekly report and insight pages were refused (403)** by the CMS proxy | Ran before and after the fix |
| C15 | **Mock exam results were calculated and then left out** of the performance answer | Its test failed, now passes |

## Requirement matrix

This is the state **before** the work. For the state after it, see `ofijan-progress.md`.


Status: DONE, UNVERIFIED, PARTIAL, BROKEN, DUPLICATED, MISSING.

| ID | Requirement | Status | Evidence / gap |
|---|---|---|---|
| **2 Safety** | | | |
| S-1 | Separate test bot and chat | MISSING | One `TELEGRAM_BOT_TOKEN`. Needs owner setup |
| S-2 | Non-production cannot reach the production channel | MISSING | C9 |
| S-3 | Webhook checked before being set | BROKEN | C1. Also uses `APP_URL`, which on live is the website |
| S-4 | Preview, test publishing, approval, pause | PARTIAL | Preview and test exist; the "test" goes to the real group. No approval or pause |
| S-5 | Ethiopian time shown, UTC stored | PARTIAL | Per-department timezone works; weekly jobs run at 01:00 and 02:00 UTC |
| S-6 | Independent feature switches | PARTIAL | `config/insights.php` reads `.env` only. No admin control, no audit log, several endpoints ignore them |
| **3 Challenge** | | | |
| C-1 | Target, minimum, maximum, category, difficulty mix | PARTIAL | Count (1 to 20) and time only. `selection_mode` and `difficulty_mode` are stored but not used |
| C-2 | Hold when too few questions | MISSING | Sends fewer, or repeats recent ones |
| C-3 | Rotation calendar, holidays | MISSING | |
| C-4 | Never publishes twice | PARTIAL | Unique per department and day. "Send now" stores no date, so it bypasses it |
| C-5 | Eligibility | PARTIAL | Checks `approved` and department only |
| C-6 | Never truncate | BROKEN | Backend shortens explanations and long texts; the CMS sender also shortens options |
| C-7 | One mode per question | BROKEN | C3 |
| C-8 | Deep link to the bot | BROKEN | C2; no `/start <token>` handling |
| C-9 | First answer only, enforced in the database | PARTIAL | Enforced for linked users only |
| C-10 | Expiry | PARTIAL | Late answers get no feedback |
| C-11 | Separate participation figures | MISSING | |
| C-12 | Premium label and approval | MISSING | |
| C-13 | Records, versions, corrections | PARTIAL | Post and message ids kept. No versions, modes, premium flags, approval or corrections |
| **4 Failures** | | | |
| F-1 | Success only when Telegram confirms | DONE | Both senders check the API answer (read; covered by new tests) |
| F-2 | Retry with limits and `retry_after` | PARTIAL | Good for the quiz. Reports retry blocked users every week without end |
| F-3 | Alerts | MISSING | Log lines only |
| **5 Analytics** | | | |
| A-1 | One calculation service | DUPLICATED | Three: see below |
| A-2 | Valid attempts defined once | BROKEN | `/insights/*` counts unanswered rows as wrong and includes unfinished attempts |
| A-3 | Mastery, 10-question minimum | BROKEN | Formula right, crashes (C4) |
| A-4 | Readiness | PARTIAL | Formula matches. Ignores `blueprints.is_active`; takes the latest year instead |
| A-5 | Coverage by blueprint topics | PARTIAL | Uses share of questions, not topics |
| A-6 | Empirical difficulty | PARTIAL | Thresholds right; loads whole tables into memory |
| A-7 | Forgotten topics | PARTIAL | Only strong topics (80%+) are flagged; the rule asks for any practiced topic |
| A-8 | Peers, 20 or more | PARTIAL | `/insights` counts every account, with 0 for those without evidence. The live service is correct on size, but does not match exam year or syllabus |
| A-9 | Blueprint versions | PARTIAL | Year and active flag exist; no syllabus version |
| A-10 | Question versions on attempts | DONE | `question_revisions`, `student_answers.question_revision_id` (read; not re-run) |
| A-11 | Key correction and recalculation | MISSING | |
| A-12 | View-only questions excluded | PARTIAL | Excluded in `/insights`, not in the live service |
| A-13 | Real exam results, consent | PARTIAL | Submit works by reading; no withdrawal, department, year or evaluation |
| **6 Reports and notes** | | | |
| Q-1 | Report a question | PARTIAL | Works (7 tests pass). Missing reasons, version, history, rate limit, disabling a question |
| Q-2 | Short notes: editor, review, import | UNVERIFIED | Large and complete by reading; its 9 tests all skip |
| Q-3 | Note recommendations | PARTIAL | Exists after an exam attempt only |
| **7 Weekly reports** | | | |
| W-1 | Snapshot per student and week | BROKEN | C5. "Strongest course" sorts by number answered, not accuracy |
| W-2 | Calculation version, corrections | MISSING | |
| W-3 | Private delivery | PARTIAL | Goes to linked users with no opt-in (linking is treated as consent) |
| W-4 | Linking | BROKEN | C8. Two stores: `users.telegram_user_id` and `telegram_accounts` |
| W-5 | Separate opt-ins | MISSING | Only "new questions" |
| W-6 | Student report page | MISSING | `/student/insights` shows only a heading; `insightsApi.ts` is not used |
| **8 Plans** | | | |
| P-1 | Existing entitlements enforced in backend | UNVERIFIED | `EntitlementService` and its tests exist; not re-run in this audit |
| P-2 | Insight limits per plan | MISSING | Needs owner approval |
| **9 CMS** | | | |
| M-1 | Challenge controls | PARTIAL | Settings, preview, history. The page also sends through its own path |
| M-2 | Report monitoring | PARTIAL | Page and API exist |
| M-3 | Switches | PARTIAL | Read only |
| M-4 | Audit log of sensitive actions | MISSING | For Telegram and insights |
| **10 Security and speed** | | | |
| X-1 | Webhook, link codes, permissions | BROKEN | C1, C7, C8 |
| X-2 | Duplicate update handling | MISSING | `update_id` is ignored |
| X-3 | Retention and account deletion | MISSING | Not defined |
| X-4 | p95 targets | UNVERIFIED | Not measured |

## Analytics audit: existing formulas

| Service | Used by | Formula | Verdict |
|---|---|---|---|
| `StudentLearningInsightsService` | Website performance page (`/student/learning-insights`) | Latest graded answer per question; exam and study-quiz answers; 10-question minimum; blueprint-weighted readiness; cohorts of 20 | **Keep as the single source.** Fix C6 |
| `Student*InsightService` (8 classes) | `/insights/*`, weekly reports | Same definitions, but different attempts, coverage and peers | Make them read the same valid attempts |
| `MasteryEngineService` | `/study-mastery/*`, study plan | 35% quiz average (+volume bonus), 30% accuracy, 20% streak, 15% improvement | A different idea with the same name. Owner decision |

## Risks

- Live database may differ from the migrations (C6 suggests it does).
- If the live `.env` has no `TELEGRAM_WEBHOOK_SECRET`, C1 is open now.
- Backend CI on `main` is failing, so automatic deployment is skipped and new tests may not run there.
