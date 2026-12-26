<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Corrects the source rows behind the Task 2 spelling report:
 *  - seven misspelled department names;
 *  - "Studenmts" in exam titles (for example the Computer Science exam).
 *
 * Dry run by default. --apply saves the changes and writes a backup file
 * that --rollback can restore. Nothing is deleted.
 */
class FixSeoContentNames extends Command
{
    protected $signature = 'seo:fix-content-names
        {--apply : Save the changes (default is a dry run)}
        {--rollback= : Restore the values saved in a previous run backup JSON file}';

    protected $description = 'Fix misspelled department names and "Studenmts" exam titles (dry run by default)';

    /** Lower-case, whitespace-normalised wrong name => corrected name. */
    private const DEPARTMENT_FIXES = [
        'enviromental health' => 'Environmental Health',
        'marketing managment' => 'Marketing Management',
        'mechanical egineering' => 'Mechanical Engineering',
        'educational developemnt planning and management' => 'Educational Development Planning and Management',
        'agribussiness and value chain management' => 'Agribusiness and Value Chain Management',
        'social work' => 'Social Work',
        'public health officer' => 'Public Health Officer',
    ];

    /** Wrong word (lower case, word boundary) => corrected word. */
    private const EXAM_TEXT_FIXES = [
        'studenmts' => 'Students',
    ];

    public function handle(): int
    {
        $rollback = $this->option('rollback');
        if (is_string($rollback) && $rollback !== '') {
            return $this->rollbackFrom($rollback);
        }

        $changes = $this->collectChanges();

        if ($changes === []) {
            $this->info('Nothing to change. The stored names already match the corrected values.');

            return self::SUCCESS;
        }

        $this->table(
            ['table', 'id', 'field', 'old value', 'new value'],
            array_map(static fn (array $c): array => [
                $c['table'], $c['id'], $c['field'], $c['old'], $c['new'],
            ], $changes)
        );

        if (! $this->option('apply')) {
            $this->warn('DRY RUN: nothing was saved. Re-run with --apply to save these changes.');

            return self::SUCCESS;
        }

        $backup = $this->writeBackup($changes);

        DB::transaction(function () use ($changes): void {
            foreach ($changes as $change) {
                DB::table($change['table'])
                    ->where('id', $change['id'])
                    ->update([$change['field'] => $change['new']]);
            }
        });

        $this->info(count($changes).' value(s) updated.');
        $this->line('Backup written to: '.$backup);
        $this->line('To undo: php artisan seo:fix-content-names --rollback='.$backup);

        return self::SUCCESS;
    }

    /**
     * @return array<int, array{table: string, id: int, field: string, old: string, new: string}>
     */
    private function collectChanges(): array
    {
        $changes = [];

        if (Schema::hasTable('departments')) {
            $query = DB::table('departments')->orderBy('id');
            if (Schema::hasColumn('departments', 'deleted_at')) {
                $query->whereNull('deleted_at');
            }

            foreach ($query->get(['id', 'name']) as $row) {
                $key = $this->matchKey((string) $row->name);
                $target = self::DEPARTMENT_FIXES[$key] ?? null;

                if ($target !== null && $row->name !== $target) {
                    $changes[] = [
                        'table' => 'departments',
                        'id' => (int) $row->id,
                        'field' => 'name',
                        'old' => (string) $row->name,
                        'new' => $target,
                    ];
                }
            }
        }

        if (Schema::hasTable('exams')) {
            $columns = array_values(array_filter(
                ['exam_title', 'seo_title', 'seo_description'],
                static fn (string $column): bool => Schema::hasColumn('exams', $column)
            ));

            if ($columns !== []) {
                $query = DB::table('exams')->orderBy('id');
                if (Schema::hasColumn('exams', 'deleted_at')) {
                    $query->whereNull('deleted_at');
                }

                foreach ($query->get(array_merge(['id'], $columns)) as $row) {
                    foreach ($columns as $column) {
                        $value = $row->{$column};
                        if (! is_string($value) || $value === '') {
                            continue;
                        }

                        $new = $value;
                        foreach (self::EXAM_TEXT_FIXES as $wrong => $right) {
                            $new = (string) preg_replace('/\b'.preg_quote($wrong, '/').'\b/i', $right, $new);
                        }

                        if ($new !== $value) {
                            $changes[] = [
                                'table' => 'exams',
                                'id' => (int) $row->id,
                                'field' => $column,
                                'old' => $value,
                                'new' => $new,
                            ];
                        }
                    }
                }
            }
        }

        return $changes;
    }

    /** Trim, collapse spaces and lower-case a stored name for matching. */
    private function matchKey(string $name): string
    {
        return Str::lower(trim((string) preg_replace('/\s+/u', ' ', $name)));
    }

    /**
     * @param  array<int, array{table: string, id: int, field: string, old: string, new: string}>  $changes
     */
    private function writeBackup(array $changes): string
    {
        $directory = storage_path('app/seo-backups');
        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $path = $directory.'/content-names-'.now()->format('Ymd-His').'.json';
        file_put_contents($path, json_encode([
            'created_at' => now()->toIso8601String(),
            'command' => 'seo:fix-content-names',
            'changes' => $changes,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return $path;
    }

    private function rollbackFrom(string $path): int
    {
        if (! is_file($path)) {
            $this->error('Backup file not found: '.$path);

            return self::FAILURE;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        $changes = is_array($decoded['changes'] ?? null) ? $decoded['changes'] : null;

        if ($changes === null || $changes === []) {
            $this->error('Backup file has no changes list: '.$path);

            return self::FAILURE;
        }

        $this->table(
            ['table', 'id', 'field', 'current value', 'restored value'],
            array_map(static fn (array $c): array => [
                $c['table'], $c['id'], $c['field'], $c['new'], $c['old'],
            ], $changes)
        );

        DB::transaction(function () use ($changes): void {
            foreach (array_reverse($changes) as $change) {
                DB::table($change['table'])
                    ->where('id', $change['id'])
                    ->update([$change['field'] => $change['old']]);
            }
        });

        $this->info(count($changes).' value(s) restored from '.$path);

        return self::SUCCESS;
    }
}
