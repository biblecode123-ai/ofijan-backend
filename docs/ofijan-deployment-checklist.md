# Deployment checklist

**Before**
1. Back up the database.
2. `grep ^APP_ENV .env` must show `production`. If it does not, this release stops **all** Telegram messages, including payment alerts.
3. `grep -c ^TELEGRAM_WEBHOOK_SECRET=. .env` should show 1. If it shows 0, set a long random value.
4. Find out which scheduler posts the daily quiz (Laravel or the CMS).

**Deploy** (not near a department's send time)
1. `git pull`
2. `php artisan migrate --path=database/migrations/2026_12_31_000001_create_platform_safety_tables.php --force`
3. `php artisan migrate --path=database/migrations/2026_12_31_000002_add_challenge_integrity_columns.php --force`
   It stops without changing anything if someone has two answers to one question.
4. `php artisan config:cache && php artisan route:cache`
5. Deploy the CMS after the backend.

The code needs both migrations: run them straight after `git pull`.

**Check**
- CMS, Insights: the switches load and the server shows `production`.
- `php artisan telegram:send-daily-questions --dry-run`

**Roll back:** `php artisan migrate:rollback --step=2 --force` (check with `migrate:status` that these two are the last), then return to the previous commit. Link codes, switch settings and their log are lost; answers and reports are kept.

**Changes people will notice**
- No "Answer in the Bot" button under polls.
- Questions with pictures or passages are no longer posted in the daily quiz.
- Link codes last 10 minutes instead of 30.
