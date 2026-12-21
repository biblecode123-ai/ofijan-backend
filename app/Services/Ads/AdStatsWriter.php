<?php

namespace App\Services\Ads;

use Illuminate\Support\Facades\DB;

/**
 * Adds to the daily statistics rollup with one upsert per row
 * (INSERT ... ON DUPLICATE KEY UPDATE col = col + n).
 */
class AdStatsWriter
{
    private const COLUMNS = ['served', 'impressions', 'unique_impressions', 'clicks', 'dismissals'];

    /**
     * @param  array<string,int>  $increments  e.g. ['impressions' => 1, 'unique_impressions' => 1]
     */
    public static function add(int $campaignId, int $creativeId, int $placementId, string $channel, string $date, array $increments): void
    {
        $increments = array_filter(
            array_intersect_key($increments, array_flip(self::COLUMNS)),
            fn ($n) => (int) $n > 0
        );
        if (! $increments) {
            return;
        }

        $now = now()->format('Y-m-d H:i:s');
        $row = [
            'campaign_id' => $campaignId,
            'creative_id' => $creativeId,
            'placement_id' => $placementId,
            'channel' => $channel,
            'date' => $date,
            'created_at' => $now,
            'updated_at' => $now,
        ];
        foreach (self::COLUMNS as $col) {
            $row[$col] = (int) ($increments[$col] ?? 0);
        }

        $update = ['updated_at' => DB::raw('VALUES(updated_at)')];
        foreach ($increments as $col => $n) {
            $update[$col] = DB::raw("`{$col}` + ".(int) $n);
        }

        if (DB::getDriverName() === 'mysql') {
            DB::table('ad_campaign_daily_statistics')->upsert([$row], ['campaign_id', 'creative_id', 'placement_id', 'channel', 'date'], $update);

            return;
        }

        // Other drivers (tests on SQLite): read-modify-write.
        $key = array_intersect_key($row, array_flip(['campaign_id', 'creative_id', 'placement_id', 'channel', 'date']));
        $existing = DB::table('ad_campaign_daily_statistics')->where($key)->first();
        if (! $existing) {
            DB::table('ad_campaign_daily_statistics')->insert($row);

            return;
        }
        $changes = ['updated_at' => $now];
        foreach ($increments as $col => $n) {
            $changes[$col] = (int) $existing->{$col} + (int) $n;
        }
        DB::table('ad_campaign_daily_statistics')->where('id', $existing->id)->update($changes);
    }
}
