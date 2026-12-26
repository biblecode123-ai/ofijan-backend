<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Merges the duplicate department id 13 ("Water Resource and Irrigation
 * Engineering") into id 873 ("Water Resources and Irrigation Engineering").
 *
 * Id 874 ("Water Resources Engineering") is a separate department and is
 * never touched. Nothing is deleted except duplicate pivot rows in
 * course_department that already exist for the target department.
 *
 * Lists every linked record per table before moving anything (dry run by
 * default). --apply moves the rows and writes a backup JSON that --rollback
 * restores.
 */
class MergeWaterResourcesDepartment extends Command
{
    protected $signature = 'seo:merge-water-resources-department
        {--apply : Move the records (default is a dry run)}
        {--rollback= : Undo a previous --apply run from its backup JSON file}';

    protected $description = 'Merge duplicate department 13 into 873 (dry run by default)';

    private const FROM_ID = 13;

    private const TO_ID = 873;

    /** Tables that must never be rewritten by this merge. */
    private const SKIP_TABLES = ['departments'];

    /** Link tables whose duplicate rows can be removed safely instead of kept. */
    private const MERGE_LINK_TABLES = ['course_department'];

    public function handle(): int
    {
        $rollback = $this->option('rollback');
        if (is_string($rollback) && $rollback !== '') {
            return $this->rollbackFrom($rollback);
        }

        $from = DB::table('departments')->where('id', self::FROM_ID)->first(['id', 'name']);
        $to = DB::table('departments')->where('id', self::TO_ID)->first(['id', 'name']);
        $separate = DB::table('departments')->where('id', 874)->first(['id', 'name']);

        if (! $from || ! $to) {
            $this->error('Department 13 and/or 873 was not found. Nothing was changed.');

            return self::FAILURE;
        }

        $this->line('From : #'.self::FROM_ID.' "'.$from->name.'"');
        $this->line('Into : #'.self::TO_ID.' "'.$to->name.'"');
        if ($separate) {
            $this->line('Kept separate: #874 "'.$separate->name.'" (not touched)');
        }
        $this->newLine();

        $plan = $this->buildPlan();

        if ($plan === []) {
            $this->info('No table with a department_id column was found. Nothing to move.');

            return self::SUCCESS;
        }

        $this->table(
            ['table', 'rows in 13', 'rows in 873 already', 'duplicates to merge', 'action'],
            array_map(static fn (array $p): array => [
                $p['table'],
                $p['from'],
                $p['to'],
                $p['duplicates'] ?? '-',
                $p['action'],
            ], $plan)
        );

        $total = array_sum(array_column($plan, 'from'));

        if (! $this->option('apply')) {
            $this->warn("DRY RUN: {$total} linked record(s) in department 13 would move to 873. Nothing was saved.");
            $this->line('Re-run with --apply to move them. Rows with a uniqueness conflict are skipped and listed.');

            return self::SUCCESS;
        }

        $backup = ['from' => self::FROM_ID, 'to' => self::TO_ID, 'moved' => [], 'deleted' => []];

        DB::transaction(function () use ($plan, &$backup): void {
            foreach ($plan as $item) {
                $table = $item['table'];
                if ($item['action'] === 'skip (conflict)') {
                    continue;
                }

                $query = DB::table($table)->where('department_id', self::FROM_ID);

                if ($item['duplicates'] > 0 && in_array($table, self::MERGE_LINK_TABLES, true)) {
                    $rows = (clone $query)->whereIn('id', $item['duplicate_ids'])->get();
                    $backup['deleted'][$table] = $rows->map(static fn ($r): array => (array) $r)->all();
                    DB::table($table)->whereIn('id', $item['duplicate_ids'])->delete();
                    $query->whereNotIn('id', $item['duplicate_ids']);
                } elseif ($item['duplicate_ids'] !== []) {
                    $query->whereNotIn('id', $item['duplicate_ids']);
                }

                $backup['moved'][$table] = (clone $query)->pluck('id')->map(static fn ($id): int => (int) $id)->all();
                $query->update(['department_id' => self::TO_ID]);
            }
        });

        $path = $this->writeBackup($backup);
        $moved = array_sum(array_map('count', $backup['moved']));
        $deleted = array_sum(array_map('count', $backup['deleted']));

        $this->info("Moved {$moved} record(s) to department ".self::TO_ID.'.');
        if ($deleted > 0) {
            $this->line("Removed {$deleted} duplicate link row(s) that already existed for ".self::TO_ID.'.');
        }
        $this->line('Backup written to: '.$path);
        $this->line('To undo: php artisan seo:merge-water-resources-department --rollback='.$path);

        return self::SUCCESS;
    }

    /**
     * @return array<int, array{table: string, from: int, to: int, duplicates: int, duplicate_ids: array<int, int>, action: string}>
     */
    private function buildPlan(): array
    {
        $driver = DB::connection()->getDriverName();
        $tables = [];

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $rows = DB::select(
                'select table_name as name from information_schema.columns
                 where table_schema = database() and column_name = ? order by table_name',
                ['department_id']
            );
            $tables = array_map(static fn ($r): string => (string) $r->name, $rows);
        } elseif ($driver === 'sqlite') {
            $rows = DB::select("select name from sqlite_master where type = 'table' and name not like 'sqlite_%'");
            foreach ($rows as $row) {
                $name = (string) $row->name;
                if (in_array('department_id', Schema::getColumnListing($name), true)) {
                    $tables[] = $name;
                }
            }
        } else {
            $rows = DB::select(
                'select table_name as name from information_schema.columns
                 where table_schema = current_schema() and column_name = ? order by table_name',
                ['department_id']
            );
            $tables = array_map(static fn ($r): string => (string) $r->name, $rows);
        }

        $plan = [];

        foreach ($tables as $table) {
            if (in_array($table, self::SKIP_TABLES, true)) {
                continue;
            }

            $fromCount = DB::table($table)->where('department_id', self::FROM_ID)->count();
            if ($fromCount === 0) {
                continue;
            }

            $toCount = DB::table($table)->where('department_id', self::TO_ID)->count();
            $duplicateIds = Schema::hasColumn($table, 'id') ? $this->duplicateIds($table) : [];

            if ($duplicateIds !== [] && ! in_array($table, self::MERGE_LINK_TABLES, true)) {
                $action = 'skip (conflict)';
            } elseif ($duplicateIds !== []) {
                $action = 'move + merge duplicate links';
            } else {
                $action = 'move';
            }

            $plan[] = [
                'table' => $table,
                'from' => $fromCount,
                'to' => $toCount,
                'duplicates' => count($duplicateIds),
                'duplicate_ids' => $duplicateIds,
                'action' => $action,
            ];
        }

        return $plan;
    }

    /**
     * Ids of rows in department 13 that would collide with an existing row in
     * department 873 on a unique index that contains department_id.
     *
     * @return array<int, int>
     */
    private function duplicateIds(string $table): array
    {
        $indexes = [];

        if (in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            $rows = DB::select(
                'select index_name as name, column_name as col from information_schema.statistics
                 where table_schema = database() and table_name = ? and non_unique = 0
                 order by index_name, seq_in_index',
                [$table]
            );
            foreach ($rows as $row) {
                $indexes[(string) $row->name][] = (string) $row->col;
            }
        } else {
            // SQLite is used by the test suite only.
            foreach (DB::select('PRAGMA index_list("'.$table.'")') as $index) {
                if ((int) ($index->unique ?? 0) !== 1) {
                    continue;
                }
                $name = (string) $index->name;
                $columns = array_map(
                    static fn ($c): string => (string) $c->name,
                    DB::select('PRAGMA index_info("'.$name.'")')
                );
                if ($columns === ['id']) {
                    continue;
                }
                $indexes[$name] = $columns;
            }
        }

        $ids = [];

        foreach ($indexes as $columns) {
            if ($columns === ['id'] || $columns === ['PRIMARY']) {
                continue;
            }
            if (! in_array('department_id', $columns, true)) {
                continue;
            }

            $other = array_values(array_diff($columns, ['department_id']));
            if ($other === []) {
                continue; // unique on department_id alone cannot collide (13 != 873)

            }

            $query = DB::table($table.' as o')
                ->join($table.' as t', function ($join) use ($other): void {
                    foreach ($other as $column) {
                        $join->on('t.'.$column, '=', 'o.'.$column);
                    }
                })
                ->where('o.department_id', self::FROM_ID)
                ->where('t.department_id', self::TO_ID)
                ->whereColumn('t.id', '!=', 'o.id');

            foreach ($query->pluck('o.id')->all() as $id) {
                $ids[(int) $id] = (int) $id;
            }
        }

        return array_values($ids);
    }

    /**
     * @param  array{from: int, to: int, moved: array<string, array<int, int>>, deleted: array<string, array<int, array<string, mixed>>>}  $backup
     */
    private function writeBackup(array $backup): string
    {
        $directory = storage_path('app/seo-backups');
        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $path = $directory.'/merge-water-resources-'.now()->format('Ymd-His').'.json';
        file_put_contents($path, json_encode([
            'created_at' => now()->toIso8601String(),
            'command' => 'seo:merge-water-resources-department',
            'from' => $backup['from'],
            'to' => $backup['to'],
            'moved' => $backup['moved'],
            'deleted' => $backup['deleted'],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return $path;
    }

    private function rollbackFrom(string $path): int
    {
        if (! is_file($path)) {
            $this->error('Backup file not found: '.$path);

            return self::FAILURE;
        }

        $data = json_decode((string) file_get_contents($path), true);
        $moved = is_array($data['moved'] ?? null) ? $data['moved'] : [];
        $deleted = is_array($data['deleted'] ?? null) ? $data['deleted'] : [];

        if ($moved === [] && $deleted === []) {
            $this->error('Backup file has no moved or deleted records: '.$path);

            return self::FAILURE;
        }

        $rows = [];
        foreach ($moved as $table => $ids) {
            $rows[] = [$table, count($ids).' row(s) back to department '.self::FROM_ID, ''];
        }
        foreach ($deleted as $table => $records) {
            $rows[] = [$table, count($records).' deleted link row(s) re-inserted', ''];
        }
        $this->table(['table', 'rollback'], $rows);

        DB::transaction(function () use ($moved, $deleted): void {
            foreach ($moved as $table => $ids) {
                foreach (array_chunk($ids, 500) as $chunk) {
                    DB::table($table)->whereIn('id', $chunk)->update(['department_id' => self::FROM_ID]);
                }
            }
            foreach ($deleted as $table => $records) {
                foreach (array_chunk($records, 200) as $chunk) {
                    DB::table($table)->insert($chunk);
                }
            }
        });

        $this->info('Rollback complete from '.$path);

        return self::SUCCESS;
    }
}
