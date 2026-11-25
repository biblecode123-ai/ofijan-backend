<?php

namespace Database\Seeders\Support;

use Illuminate\Support\Facades\DB;

/**
 * Demo seeders used to hard-code the user ids created by the removed bulk
 * user dump (Refactored\UsersSeeder). Only the core accounts exist now
 * (admin, encoder, promoter), so those ids are mapped onto the users that
 * are actually present before anything is inserted.
 */
final class ExistingUsers
{
    /**
     * Map legacy demo user ids onto real user ids.
     *
     * Distinct legacy ids get distinct real ids while there are enough real
     * users; after that they cycle. Returns [legacyId => null] when the
     * users table is empty so callers can drop the rows instead of failing
     * a foreign key.
     *
     * @param  array<int, int|string>  $legacyIds
     * @return array<int, int|null>
     */
    public static function map(array $legacyIds): array
    {
        $real = DB::table('users')
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->pluck('id')
            ->all();

        $map = [];
        $slot = 0;

        foreach (array_values(array_unique($legacyIds)) as $legacyId) {
            $legacyId = (int) $legacyId;
            $map[$legacyId] = $real === [] ? null : $real[$slot % count($real)];
            $slot++;
        }

        return $map;
    }

    /**
     * Remap a column onto real user ids, dropping rows that cannot be
     * remapped and (optionally) rows that collide on a natural key once
     * several legacy users collapsed onto the same real user.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @param  array<int, int|string>|null  $legacyIds  defaults to every value found in $rows
     * @param  array<int, string>  $dedupeBy  columns forming the natural key
     * @param  array<int, string>  $nullableColumns  columns to null instead of dropping the row
     * @return array<int, array<string, mixed>>
     */
    public static function remap(
        array $rows,
        string $column,
        ?array $legacyIds = null,
        array $dedupeBy = [],
        array $nullableColumns = []
    ): array {
        $legacyIds ??= array_column($rows, $column);
        $map = self::map($legacyIds);
        $out = [];
        $seen = [];

        foreach ($rows as $row) {
            $legacyId = (int) ($row[$column] ?? 0);
            $realId = $map[$legacyId] ?? null;

            if ($realId === null && in_array($column, $nullableColumns, true)) {
                $row[$column] = null;
            } elseif ($realId === null) {
                continue; // no user to attach this row to — drop it
            } else {
                $row[$column] = $realId;
            }

            if ($dedupeBy !== []) {
                $key = implode('|', array_map(fn ($col) => (string) ($row[$col] ?? 'null'), $dedupeBy));
                if (isset($seen[$key])) {
                    continue;
                }
                $seen[$key] = true;
            }

            $out[] = $row;
        }

        return $out;
    }
}
