# Ofijan 104-Insight Traceability Matrix

Source of truth: `Ofijan 100 student insights.xlsx` (104 rows, #1-#104).
Companion: `ofijan-insights-prompt.md`, `ofijan-insight-workflow (1).pdf`, `ofijan-shortnote-dev-prompt.md`.

Status values: Implemented & tested | Partially implemented | Not implemented | Blocked by dependency | Requires owner decision.

Backend services created in this work: StudentMasteryInsightService, StudentCoverageInsightService, StudentReadinessInsightService, StudentBloomInsightService, StudentDifficultyInsightService, StudentMistakeInsightService, StudentRecommendationInsightService, StudentWeeklyReportService. API: `routes/api/v1/insights.php`. None have automated tests yet.

| ID | Insight | Required data | Backend | CMS | Frontend | Status |
|---:|---|---|---|---|---|---|
| 1 | Overall mastery | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 2 | Course mastery | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 3 | Chapter mastery | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 4 | Topic mastery | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 5 | Subtopic mastery | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 6 | Strongest topics | Answers | Missing | Missing | Missing | Not implemented |
| 7 | Weakest topics | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 8 | Mastered topics | Answers | Missing | Missing | Missing | Not implemented |
| 9 | Near mastery | Answers | Missing | Missing | Missing | Not implemented |
| 10 | Hidden weak subtopics | Answers | Missing | Missing | Missing | Not implemented |
| 11 | Question bank coverage | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 12 | Course coverage | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 13 | Chapter coverage | Answers | Missing | Missing | Missing | Not implemented |
| 14 | Untouched topics | Answers | Missing | Missing | Missing | Not implemented |
| 15 | Untouched subtopics | Answers | Missing | Missing | Missing | Not implemented |
| 16 | Too little data | Answers | Partial (service gate) | Missing | Missing | Partially implemented |
| 17 | Unpracticed Bloom levels | Answers | Missing | Missing | Missing | Not implemented |
| 18 | Unpracticed difficulty | Answers | Missing | Missing | Missing | Not implemented |
| 19 | Exam areas not covered | Answers, blueprint | Missing | Missing | Missing | Not implemented |
| 20 | New questions | Answers, dates | Missing | Missing | Missing | Not implemented |
| 21 | Bloom score | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 22 | Strongest Bloom level | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 23 | Weakest Bloom level | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 24 | Bloom by course | Answers | Missing | Missing | Missing | Not implemented |
| 25 | Bloom by topic | Answers | Missing | Missing | Missing | Not implemented |
| 26 | Remember vs Apply gap | Answers | Missing | Missing | Missing | Not implemented |
| 27 | Memorizer pattern | Answers | Missing | Missing | Missing | Not implemented |
| 28 | Highest level mastered | Answers | Missing | Missing | Missing | Not implemented |
| 29 | Next Bloom level | Answers | Missing | Missing | Missing | Not implemented |
| 30 | Bloom progress | Answers, dates | Missing | Missing | Missing | Not implemented |
| 31 | Easy score | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 32 | Medium score | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 33 | Hard score | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 34 | Easy questions missed | Answers | Missing | Missing | Missing | Not implemented |
| 35 | Hard questions solved | Answers | Missing | Missing | Missing | Not implemented |
| 36 | Comfort level | Answers | Missing | Missing | Missing | Not implemented |
| 37 | Next difficulty | Answers | Missing | Missing | Missing | Not implemented |
| 38 | Difficulty gap by course | Answers | Missing | Missing | Missing | Not implemented |
| 39 | Weighted score | Answers | Missing | Missing | Missing | Not implemented |
| 40 | Hard question progress | Answers, dates | Missing | Missing | Missing | Not implemented |
| 41 | Wrong question list | Answers | Partial (service) | Missing | Missing | Partially implemented |
| 42 | Repeated misses | Attempts | Partial (service) | Missing | Missing | Partially implemented |
| 43 | Not retried | Attempts | Missing | Missing | Missing | Not implemented |
| 44 | Fixed mistakes | Attempts | Missing | Missing | Missing | Not implemented |
| 45 | Forgotten answers | Attempts | Missing | Missing | Missing | Not implemented |
| 46 | Mistake hotspots | Answers | Missing | Missing | Missing | Not implemented |
| 47 | Missed but common | Answers | Missing | Missing | Missing | Not implemented |
| 48 | Common wrong choice | Choices | Missing | Missing | Missing | Not implemented |
| 49 | Right to wrong changes | Answer changes | Missing | Missing | Missing | Not implemented |
| 50 | Revision list | Attempts | Partial (service) | Missing | Missing | Partially implemented |
| 51 | Weekly trend | Dates | Partial (weekly report) | Missing | Missing | Partially implemented |
| 52 | Monthly trend | Dates | Missing | Missing | Missing | Not implemented |
| 53 | Since first attempt | Attempts | Missing | Missing | Missing | Not implemented |
| 54 | Most improved topic | Dates | Missing | Missing | Missing | Not implemented |
| 55 | Declining topics | Dates | Missing | Missing | Missing | Not implemented |
| 56 | Stuck topics | Dates | Missing | Missing | Missing | Not implemented |
| 57 | Retry improvement | Attempts | Missing | Missing | Missing | Not implemented |
| 58 | Not revised recently | Dates | Missing | Missing | Missing | Not implemented |
| 59 | Questions per week | Dates | Partial (weekly report) | Missing | Missing | Partially implemented |
| 60 | Milestones | Answers | Missing | Missing | Missing | Not implemented |
| 61 | Plan completion | Study plan | Partial (weekly report) | Missing | Missing | Partially implemented |
| 62 | Ahead or behind | Study plan | Missing | Missing | Missing | Not implemented |
| 63 | Daily target | Study plan | Missing | Missing | Missing | Not implemented |
| 64 | Finish date | Study plan | Missing | Missing | Missing | Not implemented |
| 65 | Missed tasks | Study plan | Missing | Missing | Missing | Not implemented |
| 66 | Study streak | Dates | Missing | Missing | Missing | Not implemented |
| 67 | Active days | Dates | Partial (weekly report) | Missing | Missing | Partially implemented |
| 68 | Best time of day | Dates | Missing | Missing | Missing | Not implemented |
| 69 | Session length | Dates | Missing | Missing | Missing | Not implemented |
| 70 | Time balance | Time | Missing | Missing | Missing | Not implemented |
| 71 | Time per question | Time | Missing | Missing | Missing | Not implemented |
| 72 | Time per course | Time | Missing | Missing | Missing | Not implemented |
| 73 | Time per topic | Time | Missing | Missing | Missing | Not implemented |
| 74 | Time per Bloom level | Time | Missing | Missing | Missing | Not implemented |
| 75 | Slow but correct | Time | Missing | Missing | Missing | Not implemented |
| 76 | Fast but wrong | Time | Missing | Missing | Missing | Not implemented |
| 77 | Likely guesses | Time | Missing | Missing | Missing | Not implemented |
| 78 | Speed improvement | Time, dates | Missing | Missing | Missing | Not implemented |
| 79 | Late quiz performance | Answer order | Missing | Missing | Missing | Not implemented |
| 80 | Exam finish time | Time | Missing | Missing | Missing | Not implemented |
| 81 | Overall percentile | All students | Missing | Missing | Missing | Not implemented |
| 82 | Course percentile | All students | Missing | Missing | Missing | Not implemented |
| 83 | Topic percentile | All students | Missing | Missing | Missing | Not implemented |
| 84 | Department average | Department | Missing | Missing | Missing | Not implemented |
| 85 | University comparison | University | Missing | Missing | Missing | Not implemented |
| 86 | Rare wins | All students | Missing | Missing | Missing | Not implemented |
| 87 | Hard for everyone | All students | Missing | Missing | Missing | Not implemented |
| 88 | Hard mainly for me | All students | Missing | Missing | Missing | Not implemented |
| 89 | Pace vs peers | Study plan | Missing | Missing | Missing | Not implemented |
| 90 | Gap to top students | All students | Missing | Missing | Missing | Not implemented |
| 91 | Today's top 3 topics | Answers, blueprint | Partial (recommendations) | Missing | Missing | Partially implemented |
| 92 | Practice set | Answers | Missing | Missing | Missing | Not implemented |
| 93 | Revision date | Attempts | Missing | Missing | Missing | Not implemented |
| 94 | Plan reorder | Plan, blueprint | Missing | Missing | Missing | Not implemented |
| 95 | Course readiness | Answers | Partial (readiness) | Missing | Missing | Partially implemented |
| 96 | Exam readiness score | Answers, blueprint | Partial (readiness) | Missing | Missing | Partially implemented |
| 97 | Biggest score gains | Answers, blueprint | Missing | Missing | Missing | Not implemented |
| 98 | Mock breakdown | Mock quiz | Missing | Missing | Missing | Not implemented |
| 99 | Last week plan | Answers, blueprint | Missing | Missing | Missing | Not implemented |
| 100 | Exam pacing | Time | Missing | Missing | Missing | Not implemented |
| 101 | Unread weak-topic notes | Note activity | Not implemented (template now available) | Missing | Missing | Not implemented |
| 102 | Score after reading | Note activity, attempts | Not implemented (template now available) | Missing | Missing | Not implemented |
| 103 | Comeback reminder | Dates | Missing | Missing | Missing | Not implemented |
| 104 | Goal progress | Student goals, plan | Missing | Missing | Missing | Not implemented |

## Short-note design (from ofijan-shortnote-dev-prompt.md)

- Relationship: chapter (required) → topics (in curriculum order) → optional subtopics.
- Storage: one row per section (chapter_id required; topic_id/subtopic_id per section type; section_type: overview, topic, subtopic, summary; position; content; status; version).
- Blocks: paragraph, list, example, callout, table, chart (bar/line/pie), diagram (mermaid), image, code, formula.
- Backend: export chapter curriculum with IDs; accept JSON or ZIP (notes.json + images/); reject whole upload with exact error paths; warn on topics/subtopics with no note; images PNG/JPG/WebP up to 500KB, real type check, ignore folder paths, limit ZIP size.
- CMS: upload, validate, preview at phone/desktop, edit, approve, publish, restore version; role-gated publish.
- Student: one ShortNote component per block type; theme tokens only; charts/diagrams theme-colored; order overview→topic→subtopics→summary; collapsible sections; chapter contents; practice links; images fit; wide tables scroll; loading/error states; no raw HTML; safe diagram/formula rendering; broken block must not break page.
- Re-upload creates new draft; published version stays until approval.
- Tests: validation, null relationships, versioning, permissions, rendering of every block.

## Missing artifacts

- `ofijan-shortnote-template.json` — NOT FOUND. Request from owner before claiming complete short-note design.
- `docs/insights.xlsx` (exact name) — not found; the attached `Ofijan 100 student insights.xlsx` is treated as the authoritative 104-row backlog.

## Notes

- No insight is marked "Implemented and tested" because no automated tests have been run.
- Phase 1 (data capture) backend work is partially in place (migration + idempotent answer submission) but not fully verified.
- CMS and frontend remain untouched.
PHPEOF
echo created