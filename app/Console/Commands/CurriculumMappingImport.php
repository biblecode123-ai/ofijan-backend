<?php

namespace App\Console\Commands;

use App\Models\Department;
use App\Services\CurriculumMapping\CurriculumMappingService;
use Illuminate\Console\Command;

/**
 * php artisan curriculum:import-mapping dept-12-mapped.json            (dry run: shows what would change)
 * php artisan curriculum:import-mapping dept-12-mapped.json --apply    (saves)
 */
class CurriculumMappingImport extends Command
{
    protected $signature = 'curriculum:import-mapping
        {file : Path to the mapped JSON file}
        {--department= : Department ID (default: the one in the file)}
        {--apply : Save the changes (without this it is a dry run)}
        {--show=20 : How many error rows to print}';

    protected $description = 'Check (dry run) or apply a question → curriculum mapping file';

    public function handle(CurriculumMappingService $service): int
    {
        $path = (string) $this->argument('file');
        if (! is_file($path)) {
            $this->error("File not found: {$path}");

            return self::FAILURE;
        }

        $payload = json_decode((string) file_get_contents($path), true);
        if (! is_array($payload)) {
            $this->error('The file is not valid JSON: '.json_last_error_msg());

            return self::FAILURE;
        }

        $deptId = $this->option('department') ?: ($payload['department']['id'] ?? null);
        $department = $deptId ? Department::find($deptId) : null;
        if (! $department) {
            $this->error('Department not found. Pass --department=ID.');

            return self::FAILURE;
        }

        $apply = (bool) $this->option('apply');
        $result = $apply
            ? $service->apply($department, $payload, null, 'cli', basename($path))
            : $service->validate($department, $payload);

        if (! $result['ok']) {
            foreach ($result['file_errors'] as $e) {
                $this->error($e);
            }

            return self::FAILURE;
        }

        $s = $result['summary'];
        $this->info(($apply ? 'APPLIED' : 'DRY RUN (nothing saved)')." — {$department->name} (ID {$department->id})");
        $this->table(
            ['Rows', $apply ? 'Updated' : 'Will update', 'Unchanged', 'Skipped (no IDs)', 'Errors'],
            [[$s['total'], $apply ? ($s['updated'] ?? 0) : $s['will_update'], $s['unchanged'], $s['skipped'], $s['errors']]]
        );

        $errors = array_values(array_filter($result['rows'], fn ($r) => $r['status'] === 'error'));
        if ($errors) {
            $show = max(0, (int) $this->option('show'));
            $this->warn(count($errors).' row(s) have errors and '.($apply ? 'were not applied' : 'will not be applied').':');
            $this->table(['Row', 'Question', 'Problem'], array_map(
                fn ($r) => [$r['row'], $r['question_id'] ?? '-', $r['message']],
                array_slice($errors, 0, $show)
            ));
            if (count($errors) > $show) {
                $this->line('… and '.(count($errors) - $show).' more (use --show=N).');
            }
        }

        if ($apply && ! empty($result['batch_id'])) {
            $this->info("Batch #{$result['batch_id']} saved. To undo: php artisan curriculum:revert-mapping {$result['batch_id']}");
        } elseif (! $apply && $s['will_update'] > 0) {
            $this->line('Looks right? Run again with --apply to save.');
        }

        return self::SUCCESS;
    }
}
