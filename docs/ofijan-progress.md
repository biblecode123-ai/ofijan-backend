# Ofijan progress

Last audited: backend `721c3716`, CMS `b8c1e5a`, website `849a6d7e` (29 Dec 2026).
Branches: `feat/ofijan-master-audit` in backend and CMS. The website is unchanged. **Nothing is deployed.**

## Work packages
- [x] Audit and plan
- [x] 1 Safety
- [x] 2 Challenge integrity
- [x] 3 Analytics core
- [x] 4 Weekly report contents and errors
- [ ] 5 Consent and linking (five opt-ins, website settings) **<- next**
- [ ] 6 Challenge engine (hold, rotation, holidays, approval, premium label, corrections) and its CMS screens
- [ ] 7 Question reports and note recommendations
- [ ] 8 Student report page, CMS alerts
- [ ] 9 Key correction, recalculation, exam result evaluation
- [ ] 10 Plan rules, performance, security, final audit

**Exact next step:** table `telegram_consents` (user, type, on/off, time) for weekly report, reminder, new question, recommendation and marketing; make `StudentWeeklyReportDeliveryService` require the first one. Until then keep `report_delivery` off.

## Status changed by this work
| ID | Now | Proof |
|---|---|---|
| S-2, S-3 | DONE | `TelegramSafetyTest` |
| S-4 | PARTIAL | Emergency pause added; approval and a separate test chat still missing |
| S-6, M-3 | PARTIAL | 8 switches with CMS control; rotation, notes, private messages and marketing come with those features |
| C-5 | PARTIAL | Pictures, passages and questions without exactly one right answer are now left out |
| C-6, C-7, C-8, C-9, C-10 | DONE in the backend | `TelegramSafetyTest`. The CMS sender still shortens options |
| C-4 | PARTIAL | "Send now" takes the day's slot; the CMS schedule is still separate |
| F-2 | PARTIAL | Timed-out polls are never repeated |
| A-1 | PARTIAL | `/insights`, weekly reports and difficulty share `ValidAnswers`; the performance page keeps its own query with nearly the same rule |
| A-2, A-3, A-6, A-7, A-12 | DONE for `/insights` and weekly reports | `ValidAnswersTest` |
| A-4 | DONE for the active blueprint | `ValidAnswersTest`; owner decision 8 |
| A-8 | PARTIAL | 20 students with evidence; exam year and syllabus not matched |
| W-1 | DONE | `ValidAnswersTest` |
| W-2 | PARTIAL | Version saved in each report; corrections missing |
| W-4 | DONE by code | `TelegramSafetyTest`; needs the bot's updates to reach this backend |
| M-2 | DONE | CMS `insights-proxy.test.ts` |
| M-4 | PARTIAL | Audit log exists; used by switches |
| X-1, X-2 | DONE | `TelegramSafetyTest` |

## Tests (local MariaDB, fake Telegram)
- New: 16 Telegram safety and 11 analytics tests, all pass. 4 CMS proxy tests pass.
- Repaired: the older Telegram tests (17 could not start) and `StudentLearningInsightsTest` (all 6 pass).
- Full backend suite against `main`: no test that passed before fails because of this work. `main` itself has about 370 failing tests in this setup; most need data or tables they do not create.
- CMS: 659 pass, 1 fails (`chapters.test.ts`, needs the live server).
- **Not tested:** the live server, a real Telegram bot, the CMS switch screen in a browser, speed.
