# Ofijan curriculum, question bank, Short Notes and learning system: deliverables

Date: 16 December 2026. Branch `claude/project-thread-xjdsyi` in all three repositories.

This answers section 20 of the master specification. Each item says plainly
whether it is **done**, **done, not yet live**, or **proposed / not done**.
Nothing here has been deployed or run against the live database.

| Repository | Pull request | State |
|---|---|---|
| ofijan-backend | PR 49 (phase 1) | merged into `main` by the owner; live SQL step 1 not yet run |
| ofijan-backend | PR 50 (phases 2 to 8) | draft, open |
| ofijan-cms | PR 22 (phase 1) | merged into `master` by the owner |
| ofijan-cms | PR 23 (phases 2 to 6, proxy fix) | draft, open |
| ofijan-new-front | PR 20 (phases 7 and 8) | draft, open; merging `main` deploys ofijan.com |

The specification names `tadeleshimelis/ofijan-new-front`. That repository
was not reachable from here, so the website work is on
`biblecode123-ai/ofijan-new-front`, which is the one that deploys ofijan.com.

---

## 1. Audit — done

The phase 0 audit was delivered as a page before any change. The four urgent
findings and where each was fixed:

| Finding | Fix |
|---|---|
| Curriculum create, update and delete routes were public | PR 49, commit 947e8791: now `auth:sanctum` plus admin, encoder or teacher role |
| Free (capped) attempts showed answers and explanations of locked questions on the result page | PR 49, commit f997fbdd; the quiz review had the same leak, fixed in PR 50, commit 491ff2c4 |
| CMS curriculum editor did not save to the database | CMS PR 22 (commits 38bddef0, 7ff473bc) |
| Retakes were counted twice in performance totals | PR 49, commit f997fbdd (`LatestAnswerSelector`: one count per question, latest answer) |

## 2. Schema and migrations — done, not yet live

All new tables are additive. No existing column is dropped or rewritten, and
no question or student answer is changed by the SQL.

| Migration | What it adds |
|---|---|
| `2026_12_17_000001_create_curriculum_versions_table` (merged) | `curriculum_versions`: before/after snapshots of a department's curriculum |
| `2026_12_17_000002_create_question_curriculum_mappings_table` | `question_curriculum_mappings`: a question in many places (course, chapter, topic, optional subtopic), role primary/secondary, status, confidence, source |
| `2026_12_17_000003_create_question_revisions_table` | `question_revisions`: every saved version of a question's content (encrypted snapshot, content hash, status, who and when) |
| `2026_12_17_000004_add_question_revision_columns` | nullable `questions.current_revision_id`, nullable `student_answers.question_revision_id`, one index each |
| `2026_12_17_000005_create_question_review_tables` | `question_review_batches`, `question_review_items` |
| `2026_12_17_000006_create_question_review_exports_table` | `question_review_exports`: log of each package exported |
| `2026_12_17_000007_create_short_note_workflow_tables` | review columns on `study_materials`, `study_material_places`, `study_material_revisions` |

The live server does not run migrations. The same changes are in
`docs/deployment/2026-12-curriculum-review.sql.txt` (steps 1 to 7, safe to
run twice) with a matching rollback file. Every new feature checks that its
tables exist before using them, so uploading code before the SQL does not
break existing pages.

## 3. API documentation — done

All new routes are under `/api/v1`. "Staff" means admin, encoder or teacher.

**Question places and revisions** (staff)
- `GET|POST /questions/{id}/curriculum-mappings`, `PATCH /questions/{id}/curriculum-mappings/{mappingId}`
- `GET /questions/{id}/revisions`, `GET /questions/{id}/revisions/compare?from=&to=` (`to` may be `current`), `GET /questions/{id}/revisions/{revisionId}`

**AI processing batches** (admin only), prefix `/admin/question-review`
- `GET /departments/{id}/export/summary`, `GET /departments/{id}/export` (ZIP, or JSON with `?format=json`)
- `POST /departments/{id}/preview` (check a file, writes nothing), `POST /departments/{id}/import` (creates a batch)
- `GET /batches`, `GET /batches/{batch}`, `GET /batches/{batch}/items`, `GET /batches/{batch}/items/{item}`
- `POST /batches/{batch}/decide` (approve, reject, skip or flag chosen items), `POST /batches/{batch}/approve-all`, `POST /batches/{batch}/cancel`

**Question quality dashboard** (admin only), prefix `/admin/question-quality`
- `GET /summary`, `GET /questions?metric=`

**Short Notes workflow**, prefix `/admin/short-notes`
- Staff: `GET /queue`, `GET /departments/{id}/export`, `GET /{note}/workflow`, `GET /{note}/revisions/{revision}`, `GET /{note}/related-questions`, `PUT /{note}/places`, `POST /{note}/submit`
- Admin only: `POST /{note}/publish`, `/return`, `/archive`, `/revisions/{revision}/apply`, `/revisions/{revision}/reject`, `POST /departments/{id}/import/preview`, `POST /departments/{id}/import`

**Student learning** (any signed-in user, own data only), prefix `/student/learning`
- `GET /summary?exam_id=&from=&to=&department_id=&course_id=&chapter_id=&topic_id=&sub_topic_id=`
- `GET /history?status=correct|incorrect|unanswered|repeated|improved&page=&per_page=` plus the same filters

**Changed responses**
- `GET /exam-attempts/{id}/result` and the quiz review now return, per question, `answer_status`, `version` (only when the question changed after the student answered), `places` (approved places, primary first) and `related_notes` (published notes the student may open).

**Curriculum** (merged in PR 49): version list, view, compare and save under the curriculum routes; `POST /curriculum/import` needs an admin token.

## 4. CMS — done, not yet live (PR 23)

- Question page: Curriculum places card (add, set primary, approve or reject suggested places) and revision history with compare.
- Exams > AI Processing Batches: export a department package, check a returned file, review a batch item by item with before/after, approve all eligible, cancel.
- Question Quality dashboard: counts by problem type and department, click through to the list.
- Short Notes: workflow panel on each note (places, submit, publish, return, archive, proposed changes), Review queue page, Import/Export page.
- Proxy fix: the CMS no longer sends the backend address to the browser in a response header (commit 83a5e97f).

The curriculum editor saving to the database and the Curriculum Versions page shipped in PR 22 (merged).

## 5. Website — done, not yet live (PR 20)

- Exam and quiz review pages: "Topic" and "Also covers" places, "Read" links to related short notes, and a notice when the question was edited after the student answered (the student sees the version they answered).
- Unanswered questions are shown as unanswered, not wrong.
- Result page note links go to `/short-notes/{id}`.
- New page `/student/learning` ("My Learning" in the study menu): overall progress, what to study next with notes, results by course, chapter, topic and subtopic with drill-down, results by exam (first, latest, best), and question history with filters.

## 6. Curriculum JSON schema — done (PR 49)

Department export and import use the existing curriculum transfer format,
now with a manifest (record counts and checksum). Each import saves a
version before and after, and an import no longer creates a missing
department. Full field list: `docs/CURRICULUM_IMPORT.md`.

## 7. Question export schema — done

Package type `ofijan_question_review_package`, schema version `1.0`. A ZIP
holds `manifest.json`, `curriculum.json`, `questions.json` and
`AI_INSTRUCTIONS.md`. Each entry in `questions.json`:

```json
{
  "question_id": 123, "revision_id": 45, "content_hash": "sha256…",
  "question_type": "multiple_choice", "question_text": "…", "has_image": false,
  "options": [{"label": "A", "text": "…", "is_correct": false}],
  "matching_pairs": [], "blank_answer": null, "essay_reference": null,
  "explanation": "…", "difficulty": "medium", "bloom_level": "apply", "domain": null,
  "exams": ["…"],
  "places": [{"course_id": 1, "chapter_id": 2, "topic_id": 3, "sub_topic_id": null, "role": "primary"}],
  "proposed": null
}
```

Limits: 2,000 questions and 10 MB per `questions.json`. Questions linked to
real exams (stored encrypted) are left out of an export unless the admin
asks to include them.

## 8. AI schema and instructions — done

`AI_INSTRUCTIONS.md` is generated with every package
(`QuestionReviewPackageService::instructions()`). The AI fills only
`proposed`:

- `action`: `update`, `flag` or `keep`
- `question_text`, `options`, `explanation`: `null` keeps the current value; single-answer questions need exactly one correct option
- `difficulty`: easy, medium, hard; `bloom_level`: remember, understand, apply, analyze, evaluate, create
- `places`: at most 10, ids from `curriculum.json` only, a topic required, at most one primary
- `quality_flags`: ambiguous_wording, wrong_answer_key, duplicate, outdated, missing_explanation, formatting, other
- `confidence` 0 to 1, and a short `note`

Confidence and AI notes are kept for admins only and never sent to students.

## 9. Import validation — done

- **Questions:** the preview checks the manifest (package id, batch code, department must match), JSON shape, size limits, that each question belongs to the department, that ids in places exist and belong to the department, option rules, allowed values, and text length. If a question was edited after export (its content hash differs) the item is marked stale and needs a one-by-one decision. The preview writes nothing.
- **Short Notes:** schema `ofijan.short_notes.v1`, at most 500 notes per file and 30 places per note. Each row is checked for department, duplicates within the file, archived notes, title and content length, place ids, and script or embedded page markup (refused). The import is all-or-nothing and refuses a file whose preview has errors.

## 10. Batch approval workflow — done

1. Admin exports a department package. 2. The AI fills `proposed`.
3. Admin uploads it; the preview lists errors, warnings and stale items.
4. Import creates a batch; nothing has changed in any question yet.
5. Admin reviews each item (before and after shown) and approves, rejects,
   skips or flags it. "Approve all eligible" approves only items with no
   errors, not stale and with a change to apply; flags and stale items stay
   for one-by-one review. 6. Each approval saves a new question revision and
   applies the change; places from AI arrive as suggested until approved.

AI-generated content never reaches students without an admin's approval.

## 11. Revision history workflow — done

- The first time a question is edited, its original content is saved as revision 1.
- Every approved edit (CMS edit or batch approval) saves a new revision with a content hash, who approved it and when.
- New student answers record the revision they saw. A review shows the student the version they answered when the question changed later; older answers fall back to the first revision.
- Staff can list, open and compare revisions. Short Notes keep their own revisions; a change to a published note waits as a proposed revision until an admin applies or rejects it.

## 12. Short Notes import and export workflow — done

Export a department's notes as `ofijan.short_notes.v1` JSON (with the
curriculum tree), edit or have AI draft them, check the file in the CMS
Import/Export page, then import. New notes arrive as drafts; changes to drafts
update them; changes to published notes become proposed revisions for an
admin. Unchanged notes and repeats of an earlier import are skipped.

## 13. Learning improvement workflow — done, not yet live

Built from the student's completed exam attempts, counting only questions the
attempt could open. Each question counts once per area; retakes add to
"times seen", not to totals.

- An area needs at least 3 answered questions (or a repeated mistake) before it is judged.
- **Needs work:** the same question missed twice or more, or accuracy under 60%.
- **Improving:** accuracy at least 10 points above the first try.
- **Strong:** accuracy 80% or more.
- "What to study next" lists up to 5 areas that need work, most specific first, each with the questions to practise and published notes for that place.

Students see only their own data; nothing about other students, review
status or AI confidence is returned.

## 14. Test results

Run in this sandbox with PHPUnit on SQLite in memory (not MariaDB):

| Test set | Result |
|---|---|
| Question places, revisions, review batches, quality (`tests/Feature/Question`) | OK, 51 tests |
| Short Notes workflow | OK, 9 tests |
| Exam review (`tests/Feature/Exam/AttemptReviewTest.php`) | OK, 7 tests, 26 assertions |
| My Learning (`tests/Feature/Learning/LearningImprovementTest.php`) | OK, 10 tests, 46 assertions |
| Phase 1 (merged PR 49) | 41 tests passed at the time |
| Website navigation test (`navLinks.test.mts`, Node test runner) | 7 pass |
| CMS "TypeScript Check" CI on commits ca59723b and 83a5e97f | passed |
| Website Vercel preview build for PR 20 (commit b13c45f) | succeeded |

**Full backend suite**, branch against `main`: branch 909 tests, `main` 827.
Both have the same 369 errors and 11 failures, in the same tests, so this work
adds no failures and fixes none of those. The 82 added tests all pass. The
existing failures come from tests that need MySQL or the full migration set.

**Not run:** the full suite on MariaDB; a local production build of the CMS
or the website (no `node_modules` here, and installing them needed a yes);
any browser test. The CMS Vercel preview does not build because of an
existing cron setting, so the CMS has only the CI typecheck. `getAttemptResult` is covered
through the shared enricher and the quiz review tests, not end to end.

## 15. Performance and security review

**Security, done**
- Curriculum writes and imports need a staff or admin token (PR 49).
- Locked questions in capped attempts no longer leak answers, on the result page (PR 49) and the quiz review (PR 50).
- Department ownership is checked on the server for every import, export and place: ids from the browser are re-checked against the department.
- Draft and in-review short notes no longer appear in public note lists (two leaks fixed in PR 50).
- Students see only approved places and published notes, never review status, AI notes or confidence.
- `/student/learning` uses only the signed-in user; a guest gets 401.
- The CMS proxy no longer exposes the backend address.
- Uploaded notes with script or embedded page markup are refused.

**Performance**
- Exports write questions to the file in chunks of 250; imports apply in chunks of 100 inside the request, so no queue worker, Redis or cron is needed.
- New indexes on the place and revision tables; the two new columns are nullable (instant on MariaDB 10.3+).
- The learning summary reads at most 1,000 attempts per student and works in memory per request. It has not been timed against live data.

## 16. Commit references

- **Backend, merged (PR 49):** 947e8791, f997fbdd
- **Backend, PR 50:** c4448f64, 8fafcb87, 97e53af8, 6ba5549b, 9b533e54, b673d4f5, 9a03a5df, 7f62b74c, e2ffe024, 3e081f48, 8812f429, 491ff2c4, 66f0d38b, and the commit that adds this document
- **CMS, merged (PR 22):** 38bddef0, 7ff473bc
- **CMS, PR 23:** d93e3a49, d8a0e562, 4d44ca97 (merge of master), 6d606498, ca59723b, 83a5e97f
- **Website, PR 20:** c66073e, b13c45f

## 17. Deployment instructions

See `docs/deployment/README.md`: back up, run the SQL by hand, upload the
listed files, clear caches, run the place backfill (dry run first), check in
the CMS, then merge CMS PR 23 and website PR 20 in that order. Each of those
steps waits for the owner's go-ahead.

## 18. Known limitations and work not done

- **Not live.** Nothing is deployed. The SQL for PR 49 (curriculum versions) and PR 50 has not been run on the live database.
- **Not tested on MariaDB.** All tests ran on SQLite.
- **Encoders and teachers are not limited to their own departments** when editing notes or question places; any staff member can act in any department. Admin-only steps are enforced.
- The older question update route does not record who reviewed a change (`reviewed_by`).
- `/curriculum/audit` and a "create curriculum" POST named in the spec have no backend routes; the `sync:statistics` command named in the spec does not exist.
- Some website pages outside this work still show fixed, hard-coded study recommendations.
- The CMS Vercel preview fails because of an existing cron setting on the Hobby plan, not because of this work, so no CMS production build has been seen. The website preview build for PR 20 succeeded.
- The learning summary is computed on each request; for very active students it may need caching later.
- Many existing backend tests fail on SQLite in the same way on `main`; they were not fixed.
