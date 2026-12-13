# Daily Telegram quiz: setup and operation

Each department's Telegram group gets **N questions once a day** at its send
time: a short header message, then one **quiz poll** per question. Students
tap an answer and Telegram shows whether it was right. Questions rotate, so a
department gets questions it has never received before repeats.

## 1. Environment (`.env` on the server)

```env
TELEGRAM_BOT_TOKEN=123456:ABC...          # from @BotFather
TELEGRAM_DAILY_QUESTIONS_ENABLED=true     # master switch (default is false = off)
TELEGRAM_DAILY_QUIZ_CATCH_UP_MINUTES=180  # optional: send up to 3 h late if a run was missed
```

Then run:

```bash
php artisan config:clear
php artisan migrate        # adds per-question delivery tracking
```

## 2. Cron job (cPanel → Cron Jobs → Every minute)

```bash
* * * * * cd /home/USERNAME/PATH-TO-BACKEND && php artisan schedule:run >> /dev/null 2>&1
```

This one line runs every scheduled task in `app/Console/Kernel.php`, including
the daily quiz. **No queue worker is needed** for the quiz: it sends directly.

## 3. Configure departments (no CMS needed)

```bash
php artisan telegram:department --list
php artisan telegram:department 1 --chat=-1004376768315 --time=08:00 --count=5 --enable
php artisan telegram:department 31 --time=15:30 --count=10
php artisan telegram:department 9 --disable
```

The bot must be an **admin** of each group or channel. Questions per day is capped at 20,
because Telegram allows about 20 messages per minute in a group.

## 4. Test

```bash
php artisan telegram:send-daily-questions --dry-run              # what would be sent now
php artisan telegram:send-daily-questions --department=1 --force # send today's batch now (still once per day)
```

## How it behaves

| Situation | Behaviour |
| --- | --- |
| Before the send time | Nothing |
| From the send time until 3 h later | Sends today's batch once (one post per department per day, enforced by the database) |
| A run at the exact minute was missed | The next run in the window sends it (previously the day was skipped) |
| Some questions failed (network, rate limit) | Retried up to 3 times; only the missing questions are resent |
| Question too long for a poll, no correct option, or duplicate options | Sent as text, with the answer hidden in a spoiler |
| Chat ID stored without `-100` | The `-100…` form is tried automatically |

## Important

Only ONE scheduler should post the daily quiz. The admin CMS (`ofijan-cms`)
has its own `/api/cron/telegram-quiz`. Don't set up a cron job for it while
this backend scheduler is enabled, or groups will get two batches a day.
