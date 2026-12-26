<?php

namespace App\\Console\\Commands;

use Illuminate\\Console\\Command;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Schema;
use RuntimeException;

/**
 * Consolidates the verified duplicate Water Resources department.
 *
 * This command is intentionally limited to department references in exams,
 * student_exam_preferences and users. It preserves all row IDs and related
 * exam records, and soft-deletes the source department only after all source
 * references have been moved. Department 874 is never touched.
 *
 * Dry-run is the default. --apply requires a verified backup written before
 * the transaction. --rollback restores only if the affected rows have not
 * been reassigned since the merge.
 */
class MergeWaterResourcesDepartment extends Command
{
    protected $signature = 'departments:merge-water-resources
        {--apply : Apply the merge (default is a dry run)}
        {--rollback= : Restore a previous merge from its backup JSON file}';

    protected $description = 'Safely merge duplicate Water Resource and Irrigation Engineering department 13 into 873';

    private const FROM_ID = 13;
    private const TO_ID = 873;

    private const FROM_NAME = 'Water Resource and Irrigation Engineering';
    private const TO_NAME = 'Water Resources and Irrigation Engineering';

    /** Only these source relationships were verified in production. */
    private const TABLES = [
        'exams',
        'student_exam_preferences',
        'users',
    ];

    public function handle(): int
    {
        try {
            $rollback = $this->option('rollback');
            if (is_string($rollback) && $rollback !== '') {
                return $this->rollbackFrom($rollback);
            }

            $source = $this->validateDepartments();
            $plan = $this->buildPlan();
            $this->displayPlan($plan);

            if (! $this->option('apply')) {
                $this->warn('DRY RUN ONLY: no database records were changed.');
                $this->line('Re-run with --apply only after reviewing this report.');

                return self::SUCCESS;
            }

            $backupPath = $this->writeAndVerifyBackup($source, $plan);
            $this->applyPlan($plan);

            $this->info('Department merge completed.');
            $this->line('Source department #13 is now soft-deleted; target department #873 remains active.');
            $this->line('Verified backup: '.$backupPath);
            $this->line('Rollback: php artisan departments:merge-water-resources --rollback='.$backupPath);

            return self::SUCCESS;
        } catch (\\Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }

    private function validateDepartments(): object
    {
        $source = DB::table('departments')->where('id', self::FROM_ID)->first();
        $target = DB::table('departments')->where('id', self::TO_ID)->first();

        if (! $source || ! $target) {
            throw new RuntimeException('Source department 13 or target department 873 is missing.');
        }

        if ($source->name !== self::FROM_NAME || $target->name !== self::TO_NAME) {
            throw new RuntimeException('Department names do not match the verified source/target. Nothing changed.');
        }

        if ((int) $source->college_id !== (int) $target->college_id
            || (int) $source->exam_category_id !== (int) $target->exam_category_id) {
            throw new RuntimeException('College or exam-category mismatch. Nothing changed.');
        }

        if (isset($source->deleted_at) && $source->deleted_at !== null) {
            throw new RuntimeException('Source department is already soft-deleted.');
        }

        if (isset($target->deleted_at) && $target->deleted_at !== null) {
            throw new RuntimeException('Target department is soft-deleted.');
        }

        return $source;
    }

    /**
     * @return array<string, array<int, int>>
     */
    private function buildPlan(): array
    {
        $actualReferences = $this->tablesWithSourceReferences();
        $unexpected = array_diff(array_keys($actualReferences), self::TABLES);

        if ($unexpected !== []) {
            throw new RuntimeException(
                'Unexpected department_id references found: '.implode(', ', $unexpected).'. Review before merging.'
            );
        }

        $plan = [];
        foreach (self::TABLES as $table) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'department_id')) {
                throw new RuntimeException('Required table/column missing: '.$table.'.department_id');
            }

            $ids = DB::table($table)
                ->where('department_id', self::FROM_ID)
                ->orderBy('id')
                ->pluck('id')
                ->map(static fn ($id): int => (int) $id)
                ->all();

            $plan[$table] = $ids;
        }

        $this->assertNoPreferenceCollision();

        return $plan;
    }

    /**
     * @return array<string, int>
     */
    private function tablesWithSourceReferences(): array
    {
        $driver = DB::connection()->getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $tables = DB::select(
                'SELECT TABLE_NAME AS table_name FROM information_schema.columns
                 WHERE table_schema = DATABASE() AND column_name = ? ORDER BY TABLE_NAME',
                ['department_id']
            );
            $names = array_map(static fn ($row): string => $row->table_name, $tables);
        } elseif ($driver === 'sqlite') {
            $tables = DB::select("SELECT name AS table_name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%'");
            $names = [];
            foreach ($tables as $row) {
                if (Schema::hasColumn($row->table_name, 'department_id')) {
                    $names[] = $row->table_name;
                }
            }
        } else {
            throw new RuntimeException('Unsupported database driver for safe department merge: '.$driver);
        }

        $references = [];
        foreach ($names as $table) {
            $count = DB::table($table)->where('department_id', self::FROM_ID)->count();
            if ($count > 0) {
                $references[$table] = $count;
            }
        }

        return $references;
    }

    private function assertNoPreferenceCollision(): void
    {
        $collision = DB::table('student_exam_preferences as source')
            ->join('student_exam_preferences as target', function ($join): void {
                $join->on('source.student_id', '=', 'target.student_id')
                    ->on('source.category_id', '=', 'target.category_id');
            })
            ->where('source.department_id', self::FROM_ID)
            ->where('target.department_id', self::TO_ID)
            ->exists();

        if ($collision) {
            throw new RuntimeException('Student preference collision found for the target department. Nothing changed.');
        }
    }

    /**
     * @param array<string, array<int, int>> $plan
     */
    private function displayPlan(array $plan): void
    {
        $rows = [];
        foreach ($plan as $table => $ids) {
            $rows[] = [$table, count($ids)];
        }

        $this->line('MERGE: #13 "'.self::FROM_NAME.'" -> #873 "'.self::TO_NAME.'"');
        $this->table(['table', 'records to reassign'], $rows);
        $this->line('Department 874 is explicitly excluded.');
        $this->line('Exam IDs, questions, question statistics, allowed modes and soft-delete values are preserved.');
    }

    /**
     * @param object $source
     * @param array<string, array<int, int>> $plan
     */
    private function writeAndVerifyBackup(object $source, array $plan): string
    {
        $payload = [
            'version' => 1,
            'created_at' => now()->toIso8601String(),
            'command' => 'departments:merge-water-resources',
            'source_department' => [
                'id' => self::FROM_ID,
                'deleted_at' => $source->deleted_at ?? null,
            ],
            'target_department_id' => self::TO_ID,
            'moved_ids' => $plan,
        ];

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (! is_string($json) || $json === '') {
            throw new RuntimeException('Could not serialize merge backup. No database changes were made.');
        }

        $directory = storage_path('app/department-merge-backups');
        if (! is_dir($directory) && ! mkdir($directory, 0700, true) && ! is_dir($directory)) {
            throw new RuntimeException('Could not create backup directory. No database changes were made.');
        }

        $path = $directory.'/water-resources-13-to-873-'.now()->format('Ymd-His').'-'.bin2hex(random_bytes(4)).'.json';
        $temporaryPath = $path.'.tmp';
        $written = file_put_contents($temporaryPath, $json, LOCK_EX);

        if ($written !== strlen($json) || ! rename($temporaryPath, $path)) {
            @unlink($temporaryPath);
            throw new RuntimeException('Backup write failed. No database changes were made.');
        }

        $verified = file_get_contents($path);
        $decoded = is_string($verified) ? json_decode($verified, true) : null;
        if (! is_array($decoded) || ($decoded['moved_ids'] ?? null) !== $plan) {
            @unlink($path);
            throw new RuntimeException('Backup verification failed. No database changes were made.');
        }

        return $path;
    }

    /**
     * @param array<string, array<int, int>> $plan
     */
    private function applyPlan(array $plan): void
    {
        DB::transaction(function () use ($plan): void {
            // Revalidate inside the transaction to detect changes since the dry-run/backup.
            $this->validateDepartments();
            foreach ($plan as $table => $ids) {
                if ($ids === []) {
                    continue;
                }

                $updated = DB::table($table)
                    ->where('department_id', self::FROM_ID)
                    ->whereIn('id', $ids)
                    ->update(['department_id' => self::TO_ID]);

                if ($updated !== count($ids)) {
                    throw new RuntimeException('Concurrent change detected in '.$table.'. Transaction rolled back.');
                }
            }

            $remaining = $this->tablesWithSourceReferences();
            if ($remaining !== []) {
                throw new RuntimeException('Source department still has references: '.json_encode($remaining).'. Transaction rolled back.');
            }

            DB::table('departments')->where('id', self::FROM_ID)->update(['deleted_at' => now()]);
        });
    }

    private function rollbackFrom(string $path): int
    {
        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException('Backup file not found or unreadable: '.$path);
        }

        $payload = json_decode((string) file_get_contents($path), true);
        if (! is_array($payload)
            || ($payload['command'] ?? null) !== 'departments:merge-water-resources'
            || (int) ($payload['source_department']['id'] ?? 0) !== self::FROM_ID
            || (int) ($payload['target_department_id'] ?? 0) !== self::TO_ID
            || ! is_array($payload['moved_ids'] ?? null)) {
            throw new RuntimeException('Invalid or incompatible department merge backup.');
        }

        DB::transaction(function () use ($payload): void {
            $source = DB::table('departments')->where('id', self::FROM_ID)->first();
            $target = DB::table('departments')->where('id', self::TO_ID)->first();
            if (! $source || ! $target || empty($source->deleted_at)) {
                throw new RuntimeException('Department state no longer matches this backup; rollback refused.');
            }

            foreach ($payload['moved_ids'] as $table => $ids) {
                if (! in_array($table, self::TABLES, true) || ! is_array($ids)) {
                    throw new RuntimeException('Backup contains an unexpected table.');
                }
                if ($ids === []) {
                    continue;
                }

                $count = DB::table($table)->whereIn('id', $ids)
                    ->where('department_id', self::TO_ID)->count();
                if ($count !== count($ids)) {
                    throw new RuntimeException('Records in '.$table.' have changed since the merge; rollback refused.');
                }
            }

            foreach ($payload['moved_ids'] as $table => $ids) {
                if ($ids !== []) {
                    DB::table($table)->whereIn('id', $ids)->update(['department_id' => self::FROM_ID]);
                }
            }

            DB::table('departments')->where('id', self::FROM_ID)->update([
                'deleted_at' => $payload['source_department']['deleted_at'] ?? null,
            ]);
        });

        $this->info('Rollback completed. Original department associations were restored.');

        return self::SUCCESS;
    }
}
