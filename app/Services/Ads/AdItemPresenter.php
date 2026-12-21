<?php

namespace App\Services\Ads;

use App\Models\Ad;
use Illuminate\Support\Str;

/**
 * Builds the public AdItem shape (contract v1). Never includes creator,
 * contact, contract, payment or other internal fields.
 */
class AdItemPresenter
{
    public static function mediaUrl(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return asset('storage/'.ltrim($path, '/'));
    }

    /** https URL or null. */
    public static function safeHttpsUrl(?string $url): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }
        $url = trim($url);
        $parts = parse_url($url);
        if (! is_array($parts) || strtolower($parts['scheme'] ?? '') !== 'https' || empty($parts['host'])) {
            return null;
        }
        if (isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }

        return $url;
    }

    private static function display(array $placement): array
    {
        return [
            'aspect_ratio' => $placement['aspect_ratio'] ?? '8:1',
            'width' => $placement['recommended_width'] ?? null,
            'height' => $placement['recommended_height'] ?? null,
        ];
    }

    /**
     * @param  array  $candidate  cached campaign candidate (see AdDeliveryService)
     */
    public static function campaignItem(array $candidate, array $placement, string $token): array
    {
        $creative = $candidate['creative'];
        $mediaType = in_array($creative['media_type'], ['image', 'video', 'text'], true) ? $creative['media_type'] : 'image';

        $media = [];
        if ($mediaType !== 'text' && $creative['media_path']) {
            $media[] = [
                'id' => 0,
                'url' => self::mediaUrl($creative['media_path']),
                'image_url' => $creative['media_path'],
                'media_type' => $mediaType === 'video' ? 'video' : 'image',
                'caption' => null,
                'sort_order' => 0,
            ];
        }
        foreach ((array) ($creative['media_items'] ?? []) as $i => $extra) {
            if (empty($extra['path'])) {
                continue;
            }
            $media[] = [
                'id' => $i + 1,
                'url' => self::mediaUrl($extra['path']),
                'image_url' => $extra['path'],
                'media_type' => ($extra['media_type'] ?? 'image') === 'video' ? 'video' : 'image',
                'caption' => $extra['caption'] ?? null,
                'sort_order' => (int) ($extra['sort_order'] ?? ($i + 1)),
            ];
        }

        $timer = (int) ($creative['slideshow_timer'] ?: 5000);
        $isSlideshow = (bool) $creative['is_slideshow'];

        return [
            'id' => 'c'.$creative['id'],
            'source' => 'campaign',
            'campaign_id' => (int) $candidate['campaign_id'],
            'creative_id' => (int) $creative['id'],
            'legacy_ad_id' => $candidate['legacy_ad_id'] ? (int) $candidate['legacy_ad_id'] : null,
            'placement' => AdPlacementRegistry::legacyNameForKey($placement['placement_key'], $placement['legacy_placement']),
            'placement_key' => $placement['placement_key'],
            'title' => (string) $creative['title'],
            'description' => $creative['description'],
            'ad_type' => self::adType($candidate['campaign_type'], $mediaType, $placement['placement_key']),
            'media_type' => $mediaType,
            'media_url' => $mediaType === 'text' ? null : self::mediaUrl($creative['media_path']),
            'thumbnail_url' => self::mediaUrl($creative['thumbnail_path']),
            'alt_text' => $creative['alt_text'],
            'click_url' => self::safeHttpsUrl($creative['click_url']),
            'cta_text' => $creative['call_to_action'],
            'sponsor_name' => $candidate['sponsor_name'],
            'start_date' => $candidate['start_at'] ? gmdate('Y-m-d\TH:i:s\Z', $candidate['start_at']) : null,
            'expiration_date' => $candidate['end_at'] ? gmdate('Y-m-d\TH:i:s\Z', $candidate['end_at']) : null,
            'is_active' => true,
            'is_slideshow' => $isSlideshow,
            'slideshow_timer' => $timer,
            'slideshow_enabled' => $isSlideshow && count($media) > 1,
            'slideshow_duration_seconds' => $timer / 1000,
            'media' => $media,
            'has_multiple_media' => count($media) > 1,
            'media_count' => count($media),
            'tracking_token' => $token,
            'display' => self::display($placement),
        ];
    }

    private static function adType(?string $campaignType, string $mediaType, string $placementKey): string
    {
        if (in_array($campaignType, ['banner', 'popup', 'video', 'text'], true)) {
            return $campaignType;
        }
        if ($mediaType === 'video') {
            return 'video';
        }
        if ($mediaType === 'text') {
            return 'text';
        }

        return $placementKey === 'site_popup' ? 'popup' : 'banner';
    }

    /**
     * Legacy ad (ads table) in the AdItem shape.
     *
     * @param  array  $ad  cached legacy ad (see AdDeliveryService::legacyCandidates)
     */
    public static function legacyItem(array $ad, array $placement, ?string $token): array
    {
        $media = [];
        foreach ($ad['media'] as $m) {
            $media[] = [
                'id' => (int) $m['id'],
                'url' => self::mediaUrl($m['url']),
                'image_url' => $m['url'],
                'media_type' => $m['media_type'] === 'video' ? 'video' : 'image',
                'caption' => $m['caption'],
                'sort_order' => (int) $m['sort_order'],
            ];
        }
        $first = $media[0] ?? null;
        if ($first) {
            $mediaType = $first['media_type'];
            $mediaUrl = $first['url'];
        } elseif ($ad['media_url']) {
            $mediaType = $ad['ad_type'] === 'video' ? 'video' : 'image';
            $mediaUrl = self::mediaUrl($ad['media_url']);
        } else {
            $mediaType = 'text';
            $mediaUrl = null;
        }
        $timer = (int) ($ad['slideshow_timer'] ?: 5000);
        $isSlideshow = (bool) $ad['is_slideshow'];

        return [
            'id' => (int) $ad['id'],
            'source' => 'legacy',
            'campaign_id' => null,
            'creative_id' => null,
            'legacy_ad_id' => (int) $ad['id'],
            'placement' => $ad['placement'],
            'placement_key' => $placement['placement_key'],
            'title' => (string) $ad['title'],
            'description' => $ad['description'],
            'ad_type' => in_array($ad['ad_type'], ['banner', 'popup', 'video', 'text'], true) ? $ad['ad_type'] : 'banner',
            'media_type' => $mediaType,
            'media_url' => $mediaUrl,
            'thumbnail_url' => null,
            'alt_text' => (string) $ad['title'],
            'click_url' => null,
            'cta_text' => null,
            'sponsor_name' => null,
            'start_date' => $ad['start_date'],
            'expiration_date' => $ad['expiration_date'],
            'is_active' => true,
            'is_slideshow' => $isSlideshow,
            'slideshow_timer' => $timer,
            'slideshow_enabled' => $isSlideshow && count($media) > 1,
            'slideshow_duration_seconds' => $timer / 1000,
            'media' => $media,
            'has_multiple_media' => count($media) > 1,
            'media_count' => count($media),
            'tracking_token' => $token,
            'display' => self::display($placement),
        ];
    }

    /** Plain array of a legacy ad for caching. */
    public static function legacyRow(Ad $ad): array
    {
        return [
            'id' => (int) $ad->id,
            'title' => $ad->title,
            'description' => $ad->description,
            'ad_type' => $ad->ad_type,
            'media_url' => $ad->media_url,
            'placement' => $ad->placement,
            'start_date' => optional($ad->start_date)->format('Y-m-d'),
            'expiration_date' => optional($ad->expiration_date)->format('Y-m-d'),
            'is_slideshow' => (bool) $ad->is_slideshow,
            'slideshow_timer' => (int) $ad->slideshow_timer,
            'media' => $ad->media->map(fn ($m) => [
                'id' => (int) $m->id,
                'url' => $m->url,
                'media_type' => $m->media_type,
                'caption' => $m->caption,
                'sort_order' => (int) $m->sort_order,
            ])->values()->all(),
        ];
    }
}
