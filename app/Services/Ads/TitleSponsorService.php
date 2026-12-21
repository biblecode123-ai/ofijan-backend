<?php

namespace App\Services\Ads;

use App\Models\AdTitleSponsorPlacement;
use App\Models\AdTitleSponsorship;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Rules of the exclusive title sponsor:
 * - shown status (draft, scheduled, active, expired, inactive) from the
 *   stored publication status and the published dates, in the sponsor time
 *   zone, so start and expiry need no scheduled job;
 * - one exclusive sponsor at a time (no overlapping published dates);
 * - the public payload, built only from the published snapshot.
 */
class TitleSponsorService
{
    public static function timezone(): string
    {
        return (string) config('ads.title_sponsor.timezone', 'Africa/Addis_Ababa');
    }

    /** Today's date (Y-m-d) in the sponsor time zone. */
    public static function today(): string
    {
        return Carbon::now(self::timezone())->toDateString();
    }

    /** @return array<int, array> page registry from config */
    public static function pages(): array
    {
        return array_values((array) config('ads.title_sponsor.pages', []));
    }

    /** @return string[] */
    public static function pageKeys(): array
    {
        return array_column(self::pages(), 'page_key');
    }

    public static function page(string $key): ?array
    {
        foreach (self::pages() as $page) {
            if ($page['page_key'] === $key) {
                return $page;
            }
        }

        return null;
    }

    /** @return string[] */
    public static function variants(): array
    {
        return array_values((array) config('ads.title_sponsor.variants', ['homepage', 'landing', 'compact']));
    }

    private static function dateString($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        return substr((string) $value, 0, 10);
    }

    /** draft | scheduled | active | expired | inactive */
    public static function status(AdTitleSponsorship $s, ?string $today = null): string
    {
        if ($s->publication_status === 'inactive') {
            return 'inactive';
        }
        if ($s->publication_status !== 'published') {
            return 'draft';
        }
        $today = $today ?: self::today();
        $start = self::dateString($s->published_start_date);
        $end = self::dateString($s->published_end_date);
        if ($start && $today < $start) {
            return 'scheduled';
        }
        if ($end && $today > $end) {
            return 'expired';
        }

        return 'active';
    }

    /**
     * Make sure every registry page has a settings row (defaults from config).
     * Returns the rows keyed by page_key, in registry order.
     *
     * @return Collection<string, AdTitleSponsorPlacement>
     */
    public static function ensurePlacements(AdTitleSponsorship $s): Collection
    {
        $existing = $s->placements()->get()->keyBy('page_key');
        foreach (self::pages() as $page) {
            if (! $existing->has($page['page_key'])) {
                $existing[$page['page_key']] = AdTitleSponsorPlacement::create([
                    'title_sponsorship_id' => $s->id,
                    'page_key' => $page['page_key'],
                    'is_enabled' => true,
                    'variant' => $page['default_variant'] ?? 'landing',
                    'display_message' => null,
                    'show_cta' => (bool) ($page['default_show_cta'] ?? false),
                ]);
            }
        }
        $s->unsetRelation('placements');

        return collect(self::pageKeys())->mapWithKeys(fn ($k) => [$k => $existing[$k]]);
    }

    /**
     * Published sponsorships (other than $exceptId) whose published dates
     * overlap [$start, $end]. With allow_overlap on, none are reported.
     *
     * @return Collection<int, AdTitleSponsorship>
     */
    public static function conflicts(string $start, string $end, ?int $exceptId = null): Collection
    {
        if (config('ads.title_sponsor.allow_overlap', false)) {
            return collect();
        }

        return AdTitleSponsorship::query()
            ->where('publication_status', 'published')
            ->when($exceptId, fn ($q) => $q->where('id', '!=', $exceptId))
            ->whereDate('published_start_date', '<=', $end)
            ->whereDate('published_end_date', '>=', $start)
            ->orderBy('published_start_date')
            ->get();
    }

    public static function conflictMessage(AdTitleSponsorship $other): string
    {
        return sprintf(
            'These dates overlap the published title sponsorship of %s (%s to %s). Only one exclusive title sponsor can run at a time: change the dates, or deactivate that sponsorship first.',
            $other->sponsor_name,
            self::dateString($other->published_start_date),
            self::dateString($other->published_end_date)
        );
    }

    /** @return array<int, array{id:int, sponsor_name:string, start_date:?string, end_date:?string, message:string}> */
    public static function conflictList(Collection $conflicts): array
    {
        return $conflicts->map(fn (AdTitleSponsorship $o) => [
            'id' => (int) $o->id,
            'sponsor_name' => $o->sponsor_name,
            'start_date' => self::dateString($o->published_start_date),
            'end_date' => self::dateString($o->published_end_date),
            'message' => self::conflictMessage($o),
        ])->values()->all();
    }

    /**
     * Snapshot of the working copy as it would be published. Paths, not URLs,
     * so a change of storage host doesn't break old snapshots.
     */
    public static function snapshot(AdTitleSponsorship $s): array
    {
        $placements = [];
        foreach (self::ensurePlacements($s) as $key => $p) {
            $placements[$key] = [
                'is_enabled' => (bool) $p->is_enabled,
                'variant' => in_array($p->variant, self::variants(), true) ? $p->variant : 'landing',
                'display_message' => $p->display_message,
                'show_cta' => (bool) $p->show_cta,
            ];
        }

        return [
            'sponsor_name' => $s->sponsor_name,
            'description' => $s->description,
            'partnership_statement' => $s->partnership_statement,
            'website_url' => $s->website_url,
            'cta_text' => $s->cta_text,
            'cta_url' => $s->cta_url,
            'logo_path' => $s->logo_path,
            'logo_width' => $s->logo_width,
            'logo_height' => $s->logo_height,
            'logo_dark_path' => $s->logo_dark_path,
            'logo_dark_width' => $s->logo_dark_width,
            'logo_dark_height' => $s->logo_dark_height,
            'logo_alt' => $s->logo_alt,
            'start_date' => self::dateString($s->start_date),
            'end_date' => self::dateString($s->end_date),
            'placements' => $placements,
        ];
    }

    /**
     * Problems that block publishing the working copy (empty = ready).
     *
     * @return array<string, string[]>
     */
    public static function publishProblems(AdTitleSponsorship $s): array
    {
        $errors = [];
        if (trim((string) $s->sponsor_name) === '') {
            $errors['sponsor_name'][] = 'Add the sponsor name.';
        }
        if (! $s->logo_path) {
            $errors['logo'][] = 'Upload the sponsor logo.';
        }
        $start = self::dateString($s->start_date);
        $end = self::dateString($s->end_date);
        if (! $start || ! $end) {
            $errors['start_date'][] = 'Set the sponsorship start and end dates.';
        } elseif ($end < $start) {
            $errors['end_date'][] = 'The end date must be on or after the start date.';
        } elseif ($end < self::today()) {
            $errors['end_date'][] = 'The end date has passed. Set an end date of today or later to publish.';
        }
        if ($s->cta_text && ! AdItemPresenter::safeHttpsUrl($s->cta_url)) {
            $errors['cta_url'][] = 'Add an https:// address for the call to action, or clear its text.';
        }
        $enabled = collect(self::ensurePlacements($s))->filter(fn ($p) => $p->is_enabled)->count();
        if ($enabled === 0) {
            $errors['placements'][] = 'Turn on at least one page.';
        }
        if ($start && $end && $end >= $start) {
            $conflicts = self::conflicts($start, $end, (int) $s->id);
            if ($conflicts->isNotEmpty()) {
                $errors['start_date'][] = self::conflictMessage($conflicts->first());
            }
        }

        return $errors;
    }

    /** End of the given day in the sponsor time zone, as ISO 8601 (UTC). */
    public static function endOfDayIso(?string $date): ?string
    {
        if (! $date) {
            return null;
        }

        return Carbon::parse($date, self::timezone())->endOfDay()->utc()->toIso8601String();
    }

    /**
     * The public shape of a sponsorship, from a snapshot (published or a
     * preview of the working copy). Never includes notes, contract or
     * internal ids beyond the sponsorship id.
     */
    public static function present(int $id, array $snap, bool $onlyEnabled = true): array
    {
        $logo = static function (?string $path, $w, $h) {
            $url = AdItemPresenter::mediaUrl($path);

            return $url ? ['url' => $url, 'width' => $w ? (int) $w : null, 'height' => $h ? (int) $h : null] : null;
        };
        $ctaUrl = AdItemPresenter::safeHttpsUrl($snap['cta_url'] ?? null);
        $ctaText = trim((string) ($snap['cta_text'] ?? ''));
        $statement = $snap['partnership_statement'] ?? null;

        $placements = [];
        foreach (self::pageKeys() as $key) {
            $p = $snap['placements'][$key] ?? null;
            if (! $p || ($onlyEnabled && empty($p['is_enabled']))) {
                continue;
            }
            $placements[$key] = [
                'enabled' => (bool) ($p['is_enabled'] ?? false),
                'variant' => $p['variant'] ?? 'landing',
                'message' => ($p['display_message'] ?? null) !== null && trim((string) $p['display_message']) !== ''
                    ? $p['display_message'] : $statement,
                'show_cta' => (bool) ($p['show_cta'] ?? false) && $ctaUrl !== null,
            ];
        }

        $name = (string) ($snap['sponsor_name'] ?? '');

        return [
            'id' => $id,
            'label' => 'Official Title Sponsor',
            'sponsor_name' => $name,
            'description' => $snap['description'] ?? null,
            'partnership_statement' => $statement,
            'website_url' => AdItemPresenter::safeHttpsUrl($snap['website_url'] ?? null),
            'cta' => $ctaUrl ? ['text' => $ctaText !== '' ? $ctaText : 'Visit '.$name, 'url' => $ctaUrl] : null,
            'logo' => $logo($snap['logo_path'] ?? null, $snap['logo_width'] ?? null, $snap['logo_height'] ?? null),
            'logo_dark' => $logo($snap['logo_dark_path'] ?? null, $snap['logo_dark_width'] ?? null, $snap['logo_dark_height'] ?? null),
            'logo_alt' => trim((string) ($snap['logo_alt'] ?? '')) !== '' ? $snap['logo_alt'] : $name.' logo',
            'start_date' => $snap['start_date'] ?? null,
            'end_date' => $snap['end_date'] ?? null,
            'ends_at' => self::endOfDayIso($snap['end_date'] ?? null),
            'placements' => (object) $placements,
        ];
    }

    /** The sponsorship shown today, or null. */
    public static function current(): ?AdTitleSponsorship
    {
        $today = self::today();

        return AdTitleSponsorship::query()
            ->where('publication_status', 'published')
            ->whereNotNull('published_snapshot')
            ->whereDate('published_start_date', '<=', $today)
            ->whereDate('published_end_date', '>=', $today)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Public payload for the website (cached; admin writes bump the cache).
     * The tracking token is signed but not tied to a viewer, so the payload
     * can be cached and shared.
     */
    public static function publicPayload(): ?array
    {
        $today = self::today();
        $ttl = max(1, (int) config('ads.title_sponsor.cache_ttl_seconds', 60));

        return \Illuminate\Support\Facades\Cache::remember(AdCache::key('title_sponsor:'.$today), $ttl, function () {
            $s = self::current();
            if (! $s) {
                return null;
            }
            $data = self::present((int) $s->id, (array) $s->published_snapshot, true);
            if (count((array) $data['placements']) === 0) {
                return null;
            }
            $data['tracking_token'] = AdTrackingToken::issue([
                'title_sponsorship_id' => (int) $s->id,
                'channel' => 'website',
                'served_at' => now()->getTimestamp(),
            ]);

            return $data;
        });
    }
}
