# Ofijan quiz leagues: product design

## What it is modelled on

- **Kahoot** for the quiz itself: points for each correct answer, a speed bonus
  for finishing early, a bonus for answers in a row, and a podium ranking for
  every quiz. Ranking is what makes a quiz fun to watch on a live stream.
- **Duolingo** for coming back every day: a daily streak, streak freezes that
  cover a missed day, and leagues with weekly boards and up/down arrows that
  show who is climbing.
- **TikTok LIVE** for the stream: a vertical (9:16) live board that refreshes on
  its own, shows the top players and the quiz that is running now, and uses
  short public names ("Abebe K.") so no one's full name is on stream.

## Rules (all editable in the CMS under Quiz settings)

| Rule | Default | Key |
| --- | --- | --- |
| XP per point of a correct answer | 10 | `quiz_xp_per_correct_point` |
| XP for finishing a quiz | 5 | `quiz_participation_xp` |
| Perfect score bonus | 20 | `quiz_perfect_score_xp` |
| Most speed bonus XP | 20 | `quiz_speed_bonus_max_xp` |
| Least accuracy for a speed bonus (%) | 50 | `quiz_speed_bonus_min_accuracy` |
| XP per answer in a row, from the 3rd | 2 | `quiz_answer_streak_xp` |
| Most answer-streak XP per quiz | 20 | `quiz_answer_streak_max_xp` |
| Most streak freezes a student can hold | 2 | `quiz_streak_freeze_max` |
| Public name style | first name + initial | `quiz_public_name_style` |
| Players on the live board | 10 | `quiz_live_board_size` |

- **Speed bonus** = most speed XP x share of time left x accuracy, paid only when
  accuracy is at or above the minimum and time did not run out. Times are the
  server's own start and finish stamps.
- **XP is paid once per quiz**: every bonus has its own ledger row with an
  idempotency key, and only the first completed attempt counts.
- **Streak**: playing any quiz on a day keeps the streak. A missed day uses a
  freeze if one is left; otherwise the streak starts again. Freezes come from
  streak milestones (`reward_freezes`), up to the cap.
- **Quiz ranking**: first completed attempt per student, ordered by correct
  answers, then points, then less time used.
- **League boards**: daily, weekly, monthly and all time. Each row keeps the
  rank it had before (`previous_rank`) so the site can show movement.

## Data changes

One add-only migration: `streaks.freezes_available`, `freezes_used_total`,
`last_freeze_used_on`; `streak_milestones.reward_freezes`;
`league_leaderboards.previous_rank`. Code checks the columns exist, so it runs
before the migration too (without freezes and movement).

## New and changed endpoints

Public (signed-in students also get their own row as `me`):
- `GET /api/v1/leagues` → `{ leagues, my_memberships, lifetime_xp, my_league, next_league, xp_to_next_league }`
- `GET /api/v1/leagues/{id}/leaderboard?period=weekly` → board with `movement`
- `GET /api/v1/leagues/{id}/live` → live board + featured quiz, refresh every 15 s
- `GET /api/v1/quizzes/{id}/leaderboard` → quiz podium
- `GET /api/v1/quizzes/public?league_id=` → quizzes of one league

Admin:
- `GET|PUT /api/v1/admin/quiz-settings`
- `GET /api/v1/admin/quizzes/{id}/leaderboard` (full names)

Result of a quiz now has `bonuses`, `bonus_xp`, `quiz_rank` and the streak's
`freezes_available`. `/quizzes/my/streak` shows the streak as it stands today
(0 once it is broken), `is_at_risk`, `played_today` and freezes.

Also fixed: a general quiz (no department) no longer refuses students who have
not picked a department.


## Standalone quizzes in leagues

Quizzes made on the CMS page `/admin/standalone-quizzes` can belong to a league. They earn XP with the same rules, add to the same daily streak and feed the same league boards and live view (an open standalone quiz is featured when no exam-based quiz is open). See `STANDALONE_QUIZ_MODULE.md`, "League link". Run migration `2026_12_20_000002_link_standalone_quizzes_to_leagues` with the others.
