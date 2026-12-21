<?php

namespace App\Http\Resources\Ads;

use App\Services\Ads\AdItemPresenter;
use App\Services\Ads\TitleSponsorService;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Admin view of a title sponsorship. With ->detailed() it adds the page
 * settings, a preview of the working copy, the published version, date
 * conflicts and what still blocks publishing.
 */
class TitleSponsorshipResource extends JsonResource
{
    private bool $detailed = false;

    public function detailed(): self
    {
        $this->detailed = true;

        return $this;
    }

    private static function date($value): ?string
    {
        return $value ? $value->format('Y-m-d') : null;
    }

    public function toArray($request)
    {
        $s = $this->resource;
        $data = [
            'id' => $s->id,
            'advertiser' => $s->advertiser ? ['id' => $s->advertiser->id, 'company_name' => $s->advertiser->company_name] : null,
            'advertiser_id' => $s->advertiser_id,
            'agreement' => $s->agreement ? [
                'id' => $s->agreement->id,
                'agreement_number' => $s->agreement->agreement_number,
                'title' => $s->agreement->title,
                'agreement_status' => $s->agreement->agreement_status,
                'payment_status' => $s->agreement->payment_status,
            ] : null,
            'agreement_id' => $s->agreement_id,
            'sponsor_name' => $s->sponsor_name,
            'description' => $s->description,
            'partnership_statement' => $s->partnership_statement,
            'website_url' => $s->website_url,
            'cta_text' => $s->cta_text,
            'cta_url' => $s->cta_url,
            'logo_url' => AdItemPresenter::mediaUrl($s->logo_path),
            'logo_width' => $s->logo_width,
            'logo_height' => $s->logo_height,
            'logo_dark_url' => AdItemPresenter::mediaUrl($s->logo_dark_path),
            'logo_dark_width' => $s->logo_dark_width,
            'logo_dark_height' => $s->logo_dark_height,
            'logo_alt' => $s->logo_alt,
            'start_date' => self::date($s->start_date),
            'end_date' => self::date($s->end_date),
            'internal_notes' => $s->internal_notes,
            'status' => TitleSponsorService::status($s),
            'publication_status' => $s->publication_status,
            'has_unpublished_changes' => (bool) $s->has_unpublished_changes,
            'published_start_date' => self::date($s->published_start_date),
            'published_end_date' => self::date($s->published_end_date),
            'published_at' => $s->published_at?->toIso8601String(),
            'published_by' => $s->publisher ? ['id' => $s->publisher->id, 'name' => $s->publisher->name] : null,
            'publish_count' => (int) $s->publish_count,
            'deactivated_at' => $s->deactivated_at?->toIso8601String(),
            'deactivated_by' => $s->deactivator ? ['id' => $s->deactivator->id, 'name' => $s->deactivator->name] : null,
            'deactivation_reason' => $s->deactivation_reason,
            'created_by' => $s->created_by,
            'created_at' => $s->created_at?->toIso8601String(),
            'updated_at' => $s->updated_at?->toIso8601String(),
        ];

        if ($this->detailed) {
            $placements = TitleSponsorService::ensurePlacements($s);
            $data['placements'] = collect(TitleSponsorService::pages())->map(function (array $page) use ($placements) {
                $p = $placements[$page['page_key']];

                return [
                    'page_key' => $page['page_key'],
                    'page_name' => $page['page_name'],
                    'path' => $page['path'],
                    'position' => $page['position'],
                    'is_enabled' => (bool) $p->is_enabled,
                    'variant' => $p->variant,
                    'display_message' => $p->display_message,
                    'show_cta' => (bool) $p->show_cta,
                ];
            })->values();
            $data['preview'] = TitleSponsorService::present((int) $s->id, TitleSponsorService::snapshot($s), false);
            $data['published'] = $s->published_snapshot
                ? TitleSponsorService::present((int) $s->id, (array) $s->published_snapshot, false) : null;
            $start = self::date($s->start_date);
            $end = self::date($s->end_date);
            $data['conflicts'] = $start && $end && $end >= $start
                ? TitleSponsorService::conflictList(TitleSponsorService::conflicts($start, $end, (int) $s->id)) : [];
            $data['publish_problems'] = $s->publication_status === 'published' && ! $s->has_unpublished_changes
                ? (object) [] : (object) TitleSponsorService::publishProblems($s);
        }

        return $data;
    }
}
