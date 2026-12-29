# Phase 9 — Performance, security, backup, integration (checklist)

Operational items. Run before release.

## Performance
- [ ] Load test insight endpoints (overview, mastery, weekly reports) at expected concurrency.
- [ ] Review DB indexes for student_answers, standalone_quiz_answers, student_weekly_reports, short_note_events.
- [ ] Verify pagination limits on attempt history and weekly reports.

## Security
- [ ] Confirm answer keys are never returned before submission (exam question fetch, samples).
- [ ] Confirm student data is ownership-scoped on all insight endpoints.
- [ ] Confirm admin endpoints require admin role.
- [ ] Review feature flags default off.

## Backup / restore
- [ ] Test database backup and restore.
- [ ] Test migration rollback on a disposable database.

## Privacy / deletion
- [ ] Verify deletion of a user removes or anonymizes insight rows (cascade rules).
- [ ] Verify peer aggregates enforce minimum 20 students and anonymization.

## Integration
- [ ] Cross-repo: CMS consumes admin endpoints; frontend consumes student endpoints.
- [ ] Telegram test environment verification (daily challenge + weekly delivery).
