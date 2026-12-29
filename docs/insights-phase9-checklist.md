# Phase 9 — Performance, security, backup, integration (checklist)

Operational items. Run before release.

## Performance
- [ ] Load test insight endpoints (overview, mastery, weekly reports) at expected concurrency.
- [ ] Review DB indexes for student_answers, standalone_quiz_answers, student_weekly_reports, short_note_events.
- [ ] Verify pagination limits on attempt history and weekly reports.

## Security
- [x] Confirm answer keys are never returned before submission (exam question fetch, samples). (verified in ExamController::getWithQuestions)
- [x] Confirm student data is ownership-scoped on all insight endpoints. (StudentInsightController::studentId uses auth user)
- [x] Confirm admin endpoints require admin role. (routes use auth:sanctum + role:admin)
- [x] Review feature flags default off. (config/insights.php defaults false except capture)

## Backup / restore
- [ ] Test database backup and restore.
- [x] Test migration rollback on a disposable database. (SQLite; fixed multi-column drop)

## Privacy / deletion
- [x] Verify deletion of a user removes insight rows via cascadeOnDelete. (new migrations)
- [x] Verify peer aggregates enforce minimum 20 students. (StudentPeerComparisonInsightService uses peer_min_students, default 20)

## Integration
- [ ] Cross-repo: CMS consumes admin endpoints; frontend consumes student endpoints.
- [ ] Telegram test environment verification (daily challenge + weekly delivery).
