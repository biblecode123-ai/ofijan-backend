# Ofijan Insights — Unimplemented Backlog

All items below are not yet implemented. Grouped by phase from the corrected project plan.

## Phase 1 — Data capture (remaining)

- Answer timing reliability validation (abandoned/offline/delayed).
- Question version snapshot on attempt.
- Department ID on attempt.
- Editor-assigned difficulty snapshot (column exists, population partial).
- Bloom snapshot (column exists, population partial for standalone; exam path uses question.bloom_level).
- Answer changes count for exam path (column exists, not populated).
- Attempt order population.
- Offline retry / synchronization.
- Telegram attempt-source integration.
- CMS attempt-data quality monitoring.
- Student-visible basic attempt history.
- Historical data-quality assessment document.

## Phase 2 — Student intelligence (remaining)

- Strongest topics, mastered topics, near mastery, hidden weak subtopics.
- Chapter/untouched topics/subtopics, too-little-data surfacing in UI.
- Unpracticed Bloom/difficulty levels.
- Exam areas not covered (blueprint-weighted).
- New questions in weak topics.
- Bloom by course/topic, Remember-vs-Apply gap, memorizer pattern, highest level mastered, next Bloom level, Bloom progress.
- Easy questions missed, hard questions solved, comfort level, next difficulty, difficulty gap by course, weighted score, hard question progress.
- Not retried, fixed mistakes, forgotten answers, mistake hotspots, missed-but-common, common wrong choice, right-to-wrong changes.
- Monthly trend, since-first-attempt, most improved, declining, stuck topics, retry improvement, not revised recently, questions per week, milestones.
- Study streak, active days, best time of day, session length, time balance, time per question/course/topic/Bloom, slow-but-correct, fast-but-wrong, likely guesses, speed improvement, late quiz performance, exam finish time.
- Overall/course/topic percentile, department/university comparison, rare wins, hard-for-everyone, hard-mainly-for-me, pace vs peers, gap to top students.
- Practice set, revision date, plan reorder.
- Biggest score gains, mock breakdown, last week plan, exam pacing.
- Peer comparisons (>=20 cohort, anonymized).
- Course inventory warnings (<10 published questions).

## Phase 3 — Daily Telegram challenge

- Administrator-controlled daily count, min/max limits, department rotation.
- Editorial difficulty selection, question validation.
- Short and long question handling, answer-in-bot button for every question.
- First-answer and expiry rules, individual answer attribution.
- Premium preview labels, test bot/test channel, correction/pause controls.
- Ethiopian local publishing time, CMS config/monitoring.

## Phase 4 — Short notes

- Blocked: `ofijan-shortnote-template.json` missing.
- JSON/ZIP upload with full validation.
- Rich content rendering (all block types).
- Draft/preview/review/publish/archive lifecycle.
- Branding compliance.
- Note-to-practice loop with before/after measurement.
- CMS note administration.

## Phase 5 — Study plans, goals, retention (remaining)

- Daily/weekly goals, overdue tasks, progress, exam-date recommendations.
- Forgotten-topic reminders, inactive-student resume.
- Reminder limits, peer/university aggregates.

## Phase 6 — Unified weekly reporting (remaining)

- CMS report monitoring UI (backend admin endpoint added; CMS view pending).
- Private Telegram delivery integration (backend service + command + bot /report added; verification pending).
- Independent switches (flags added in config/insights.php; CMS wiring pending).

## Phase 7 — Real exam validation and question quality

- Consent-based exam results: backend capture + aggregate added (Phase 7 start).
- Readiness validation: pending.
- Question report button: exists.
- CMS review queue: exists.
- Answer-key correction: pending.
- Historical recalculation: pending.
- Image question scoring validation: pending.

## Phase 8 — Entitlements and final administration

- Backend: admin dashboard and switches endpoints added; delivery monitoring exists via weekly reports.
- Free/premium matrix approval, CMS role controls, final switches wiring: pending.

## Phase 9 — Performance, security, backup, integration

- Checklist created at docs/insights-phase9-checklist.md. Operational verification pending.

## Phase 10 — Second complete audit

- Audit document created at docs/insights-phase10-audit.md.
PHPEOF
echo created