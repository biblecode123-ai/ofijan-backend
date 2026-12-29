# Ofijan plan

## Ownership
| Part | Owner |
|---|---|
| All tables, migrations, calculations, Telegram sending, schedules | `ofijan-backend` |
| Admin screens (call the backend only) | `ofijan-cms` |
| Student screens (call the backend only) | `ofijan-new-front` |

**One scheduler:** Laravel `schedule:run`. The CMS `/api/cron/telegram-quiz` must stop sending daily quizzes; one-off CMS posts move to the backend later.
**One calculation source:** the valid-attempt rules of `StudentLearningInsightsService`, shared with every other service.

## Valid attempts (one rule everywhere)
Counted: a graded answer to an approved, answerable question, from an exam, a study quiz, or an accepted bot challenge answer by a linked student. Latest answer per question for mastery; first for difficulty.
Not counted: skipped, ungraded, deleted, view-only, late or invalid challenge answers. Standalone quiz questions have no course or topic, so they count as activity, not mastery.

## Work packages
1. **Safety:** webhook, send guard, switches with audit log, link codes, admin-only reminder job, working Telegram tests.
2. **Challenge integrity:** one mode per question, nothing private in groups, deep links, first answer in the database, no truncation.
3. **Analytics core:** shared valid attempts, C4 to C6, forgotten topics, peers, active blueprint.
4. **Weekly reports:** correct contents, calculation version, errors visible, opt-in before delivery.
5. Consent and linking: one account store, five opt-ins, website settings.
6. Challenge engine: hold, eligibility, rotation, holidays, approval, premium label, corrections; CMS screens.
7. Question reports and note recommendations.
8. Student report page and CMS report, switch and alert screens.
9. Key correction and recalculation; exam result evaluation.
10. Free and premium rules after approval; performance, security and final audit.

## Migrations
All additive with a `down()`. Take a database backup first; roll back with `php artisan migrate:rollback --step=N`. The team applies them; none is run on production by this work.

## Owner decisions
1. Which code receives the production bot's updates now? (`getWebhookInfo`.) Bot answers and linking stay off until this is known.
2. Test bot token and private test chat.
3. Is `APP_ENV=production` on the live server? The send guard relies on it.
4. Keep "text with hidden answer" for questions too long for a poll, or hold them? Kept for now, because it works today.
5. Department calendar, holidays, daily minimum.
6. `MasteryEngineService`: rename it "study score", or replace it?
7. Free and premium matrix.
8. Readiness on the live performance page counts a course with 1 to 9 answers by its accuracy. The new rule says it should add 0. Not changed, because it would lower scores students see today.
9. Which scheduler posts the daily quiz today: Laravel or the CMS? The other one must be stopped.
10. How long to keep Telegram answers and reports, and what happens on account deletion.
