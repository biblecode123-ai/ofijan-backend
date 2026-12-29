# Ofijan Insights — Implementation Status

## Summary

Phase 0 discovery is in progress. Phase 1 (data capture) and Phase 2 (core intelligence) backend work has started but is not verified or tested. CMS and frontend are untouched. No deployment has occurred.

## Repository status

- `ofijan-backend`: branch `feature/student-insights` (local). Capture migration + config + 7 insight services + insight controller + routes + weekly report service/command/migration/model.
- `ofijan-cms`: not modified.
- `ofijan-new-front`: not modified.

## Feature status (backend)

| Feature | Status |
|---|---|
| Question attempts (capture) | Partial — metadata columns added; idempotency added for standalone + exam submit; source tracking added; attempt history endpoints added; answer-key protection enforced in exam question fetch |
| Mastery calculation | Partial — service matches spec (latest attempt, min evidence 10, Weak/Improving/Strong, insufficient evidence) |
| Topic coverage | Partial — service matches spec (eligible published questions, view-only excluded) |
| Readiness | Partial — blueprint-weighted, insufficient-evidence zero, missing/invalid weights unavailable, low-inventory warning |
| Bloom analysis | Partial — by Bloom level |
| Difficulty analysis | Partial — empirical from first attempts, >=30, eligible questions only |
| Repeated mistakes | Partial — 2+ wrong, forgotten topics (14 days, strong) |
| Study recommendations | Partial — top 3 actions |
| Peer comparison | Partial — service added, >=20 cohort, anonymized |
| Course inventory | Partial — service added, <10 published questions flagged |
| Short-note tracking | Partial — structured service + sections + events added; template now supported |
| Weekly reports | Partial — service + migration + command exist |
| Telegram personal reports | Partial — weekly report delivery service + command + admin monitoring + /report bot command added |
| Telegram daily challenge (Phase 3) | Partial — answer ledger + first-answer policy + "Answer in the Bot" button + open/answer callbacks added |
| Study plan analytics | Not started |
| Goals | Not started |
| Exam preparation | Not started |
| Peer comparisons | Not started |
| University comparisons | Not started |
| Student engagement | Not started |
| CMS insight management | Not started |

## Counts

- Insights implemented & tested: 0
- Insights partially implemented (backend only): 17
- Phase 1 data-capture foundation: mostly in place (pending offline sync, Telegram source, CMS monitoring, history UI)
- Insights not implemented: 85
- Insights blocked by dependency: 2 (101, 102 — short-note template)
- Insights requiring owner decision: 0

## Tests

No automated tests run. No builds run (no PHP runtime in environment).

## Open blockers

1. `docs/insights.xlsx` (exact name) not found; using attached `Ofijan 100 student insights.xlsx` (104 rows).
2. Answer-key exposure policy applied: keys never returned before submission (study-mode reveal removed; samples already key-free).
3. Feature branches not created in CMS/frontend repos.
4. Migration replay on disposable test DB not done.
5. Short-note artifacts now available (prompt + template); no longer blocked.
6. Offline retry/synchronization and Telegram attempt-source integration not yet built.
PHPEOF
echo created