# Exclusive title sponsor

One exclusive sponsor at a time, shown as **Official Title Sponsor · Presented by [Sponsor]** on the main landing pages of ofijan.com. It is part of the existing ads system (advertisers, agreements, admin login and permissions, audit log, tracking tokens, event table and cache), not a second system. Its numbers are kept apart from campaign reporting.

## Data

Four add-only migrations. Nothing existing is changed or removed.

| Migration | What it adds |
| --- | --- |
| `2026_12_21_300001_create_ad_title_sponsorships_table.php` | `ad_title_sponsorships`: the sponsorship (advertiser, optional agreement, name, description, partnership statement, website, button text and link, logo and dark logo with sizes, logo description, start and end dates, internal notes), its publication state and the published copy |
| `2026_12_21_300002_create_ad_title_sponsor_placements_table.php` | `ad_title_sponsor_placements`: one row per website page (on/off, style, message, button) |
| `2026_12_21_300003_create_ad_title_sponsor_daily_statistics_table.php` | `ad_title_sponsor_daily_statistics`: impressions, unique impressions and clicks per sponsorship, page and day |
| `2026_12_21_300004_add_title_sponsor_columns_to_ad_events_table.php` | two nullable columns on `ad_events` (`title_sponsorship_id`, `page_key`) so sponsor events sit in the same event log as campaign events |

Each migration checks whether its table or column already exists, so running it twice is safe. Each has a working `down()`.

### Working copy and published copy

Admins always edit a working copy. **Publish** copies it into `published_snapshot` (with `published_start_date` and `published_end_date`). The website only ever reads the published copy, so saved changes stay hidden until someone publishes them. `has_unpublished_changes` marks a sponsorship whose working copy differs from what is live. **Discard changes** puts the working copy back to the published one.

## Lifecycle

`publication_status` is stored (`draft`, `published`, `inactive`). The status admins see is worked out from it and today's date in Africa/Addis_Ababa time, so there is no scheduled job to run:

| Status | Meaning |
| --- | --- |
| Draft | Never published. Not shown. |
| Scheduled | Published, start date still ahead. Starts showing on its own on the start date. |
| Active | Published and today is between the start and end dates. Shown. |
| Expired | Published, end date passed. Stops showing on its own after the end date. |
| Inactive | Deactivated by an admin. Removed from the API at once. History and numbers are kept, and it can be published again. |

A sponsorship that was ever published can't be deleted, only deactivated, so its history stays. A draft that was never published can be deleted.

### Exclusivity

Two published sponsorships can't have overlapping dates. Saving with clashing dates is allowed (the CMS warns), but **Publish** is refused with a message naming the other sponsor and its dates. The check runs inside a database lock, so two admins publishing at once can't both win. To allow overlaps on purpose, set `ADS_TITLE_SPONSOR_ALLOW_OVERLAP=true` (config `ads.title_sponsor.allow_overlap`); when more than one is active the newest published one shows.

### Before publishing

Publish is refused, with a plain message for each item, if the sponsorship has no logo, no sponsor name, an end date before the start date, a button with text but no link, or no page turned on.

## Pages

The page list is set in `config/ads.php` (`ads.title_sponsor.pages`). Each row in the CMS has on/off, a style, an optional message (otherwise the partnership statement) and whether the button shows.

| Key | Page | Where it shows | Default style |
| --- | --- | --- | --- |
| `home` | `/` | Below the hero section | Homepage |
| `exit_exam` | `/exams/exit-exam` | Below the introduction, before the department list | Landing |
| `gat` | `/exams/gat` | Below the introduction, before the practice content | Landing |
| `exit_exam_department` | `/exams/exit-exam/[department]` | Above the exam list | Compact |
| `exams` | `/exams` | After the exam category cards | Landing |
| `blueprint` | `/blueprint` | Below the introduction and search | Landing |
| `blueprint_department` | `/blueprint/department/[id]` | Below the department introduction | Compact |

Styles: **Homepage** (large card), **Landing** (medium card) and **Compact** (one line: label, small logo, "Presented by …", small button).

The sponsor is never placed on exam, question, answer, explanation, submission, sign-in, registration, password, payment, checkout, profile or settings screens. Those pages don't include the component at all. `/exam/[id]` is left out entirely. The sponsor shows to all visitors, including Premium members.

## API

All under `/api/v1`.

### Public

| Method and path | Notes |
| --- | --- |
| `GET /title-sponsor` | The sponsor showing today, or `data: null`. Only public fields: name, description, partnership statement, website, button, logos with sizes, logo description, dates, `ends_at`, the turned-on pages with their style, message and button, and a signed `tracking_token`. Never internal notes, advertiser, agreement or admin fields. Cached on the server for 60 seconds and cleared on every admin change. Rate limit `ad-delivery`. |
| `POST /title-sponsor/impression` | Body `tracking_token`, `page_key`, `idempotency_key`; header `X-Ad-Viewer`. One impression per viewer and page per 30 minutes; one unique impression per viewer and page per day. Rate limit `ad-events`. |
| `POST /title-sponsor/click` | Same body. Repeated clicks within 60 seconds count once. |

Events are written to `ad_events` with `title_sponsorship_id` and no campaign, and added up in `ad_title_sponsor_daily_statistics`. Campaign statistics never include them. A deactivated or expired sponsorship stops counting.

### Admin (login with the `admin` role, like the rest of the ads admin)

| Method and path | What it does |
| --- | --- |
| `GET /admin/title-sponsors?status=&search=` | List and history, newest first, with status filter |
| `GET /admin/title-sponsors/pages` | Page list, styles, logo limits, today's date and the sponsor showing today |
| `GET /admin/title-sponsors/check-dates?start_date=&end_date=&except_id=` | Clashing published sponsorships, for the form warning |
| `POST /admin/title-sponsors` | Create (multipart). Saved as a draft with every page turned on at its default style |
| `GET /admin/title-sponsors/{id}` | Detail with pages, a preview of the working copy, the published copy, clashes and what blocks publishing |
| `PUT /admin/title-sponsors/{id}` (or `POST` with `_method=PUT`) | Edit details and logos (multipart). `remove_logo_dark=1` removes the dark logo |
| `PUT /admin/title-sponsors/{id}/placements` | Save page settings |
| `POST /admin/title-sponsors/{id}/publish` | Publish the working copy |
| `POST /admin/title-sponsors/{id}/deactivate` | Turn off now, with an optional `reason` |
| `POST /admin/title-sponsors/{id}/discard-changes` | Go back to the published copy |
| `DELETE /admin/title-sponsors/{id}` | Delete a draft that was never published |
| `GET /admin/title-sponsors/{id}/analytics?from=&to=` | Impressions, unique impressions, clicks, CTR, estimated reach, per page and per day |

Every admin write is recorded in the ads audit log under entity type `title_sponsorship`, and bumps the ads cache version.

### Logo rules

PNG, JPG or WEBP, up to 2 MB, at least 120×40 and at most 4000×4000 pixels (config `ads.title_sponsor.logo`). The CMS checks the type, size and pixel size before upload and the API checks them again. When no logo is uploaded on create, the advertiser's logo is used. The dark logo is stored and returned for later use; the website has no dark mode today, so it shows the main logo.

## CMS workflow

Ads › **Title sponsor** in the CMS sidebar.

1. **New title sponsor**: choose the advertiser (and the agreement, if any), check the name and website filled in from the advertiser, add the partnership statement, button, logo and dates, and any internal notes. It is saved as a draft. The form warns at once if the dates clash with another sponsor.
2. **Pages** tab: turn pages on or off, pick the style, add a page message if needed, choose whether the button shows. **Preview** on each row shows the block as the site will draw it. Save pages.
3. **Preview** tab: every turned-on page as it will look after publishing. When there are unpublished changes, the published version is shown underneath for comparison.
4. **Publish**: the confirmation says when it starts and which pages it shows on. A sponsorship with a future start date becomes Scheduled and starts on its own.
5. Later edits (new logo, new statement, new dates, page changes) are saved to the working copy and show as **Unpublished changes** until you publish again or **Discard changes**.
6. **Deactivate** removes it from the website, with an optional reason. It stays in the list with its history and numbers.
7. **Analytics** tab: totals, a daily chart and a per-page table for any date range. **History** tab: who created, edited, published and deactivated it, and when.

## Website

- `src/shared/components/ads/TitleSponsor.tsx` (server): fetches `GET /v1/title-sponsor` once per render and draws the block for one page, or nothing.
- `src/shared/components/ads/TitleSponsorCard.tsx`: the block itself (three styles). The CMS preview is a copy of it (`src/components/ads/title-sponsor-preview.tsx` in the CMS); keep the two in step.
- `src/shared/components/ads/TitleSponsorTracker.tsx` (client): sends the impression once half the block has been on screen for a second, sends a click beacon without holding up the link, and hides the block once its end date passes on an open page.
- `src/shared/lib/ads/titleSponsor.ts`: parsing and the display rules, with tests.

The block is in the first HTML, with the logo box sized in advance, so nothing moves as the page loads. Links open in a new tab with `rel="sponsored noopener noreferrer"`. The logo has a text description.

### How fast changes show

The website keeps the sponsor data for up to **5 minutes** (`TITLE_SPONSOR_REVALIDATE_SECONDS`). A publish, edit or deactivation reaches the site within about 5 minutes. Because those pages now load the sponsor data, the pages that used to refresh every hour (`/exams`, `/exams/exit-exam`, the Exit Exam department pages, `/blueprint` and the blueprint department pages) now refresh every 5 minutes. The home page already refreshed every 5 minutes. The block also hides itself in an open browser once its end date passes.

## Deployment

The backend is uploaded by hand. Run these on the server **from the backend folder**, one at a time. No process substitution is needed.

1. Back up the database first (replace the names with the real ones from `.env`):

   ```
   mysqldump -u DB_USER -p DB_NAME > ~/ofijan-backup-before-title-sponsor.sql
   ```

2. Upload the changed and new files from the pull request.
3. Run the four migrations, in order:

   ```
   php artisan migrate --path=database/migrations/2026_12_21_300001_create_ad_title_sponsorships_table.php --force
   php artisan migrate --path=database/migrations/2026_12_21_300002_create_ad_title_sponsor_placements_table.php --force
   php artisan migrate --path=database/migrations/2026_12_21_300003_create_ad_title_sponsor_daily_statistics_table.php --force
   php artisan migrate --path=database/migrations/2026_12_21_300004_add_title_sponsor_columns_to_ad_events_table.php --force
   ```

4. Clear the caches:

   ```
   php artisan optimize:clear
   ```

5. Check the public endpoint answers (it returns `"data": null` until a sponsor is published):

   ```
   curl -s https://2019api.ofijan.com/api/v1/title-sponsor
   ```

The ads system from pull request #76 (its 11 `2026_12_21_1000xx` migrations) must be live first, because the title sponsor uses its advertisers, agreements, event table and audit log.

Then pull the CMS and merge the website. Until a sponsor is published, the website shows nothing new.

### Rolling back

Deactivate the sponsorship in the CMS. To remove the feature completely, roll back the four migrations in reverse order with `php artisan migrate:rollback --path=...` for each file. That drops only the three new tables and the two new columns.

## Tests

- Backend: `tests/Feature/Ads/TitleSponsorTest.php` (admin access, publish and public payload without internal notes, hidden edits until publish, discard, overlap blocked and allowed by config, scheduled start and automatic expiry, deactivation and history, publish checks, logo, link, date and agreement validation, tracking and analytics kept apart from campaigns, list filters, advertiser delete guard). All 64 ads tests pass.
- CMS: `src/lib/ads-system/__tests__/title-sponsor.test.ts` and `src/app/(cms)/admin/ads/title-sponsor/__tests__/detail.test.tsx`.
- Website: `src/shared/lib/ads/titleSponsor.test.mts`.
