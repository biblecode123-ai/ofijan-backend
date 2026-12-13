<?php

namespace App\Console\Commands;

use App\Services\CurriculumMapping\CurriculumMappingService;
use Illuminate\Console\Command;

/**
 * php artisan curriculum:revert-mapping --list
 * php artisan curriculum:revert-mapping 7
 */
class CurriculumMappingRevert extends Command
{
    protected $signature = 'curriculum:revert-mapping
        {batch? : Batch ID to undo}
        {--list : Show recent mapping batches}
        {--department= : With --list, only this department}';

    protected $description = 'Undo an applied question → curriculum mapping batch (or list batches)';

    public function handle(CurriculumMappingService $service): int
    {
        if ($this->option('list') || ! $this->argument('batch')) {
            $rows = array_map(fn ($b) => [
                $b['id'], $b['department_id'], $b['status'], $b['updated_count'], $b['error_count'],
                $b['file_name'] ?? '-', $b['created_at'], $b['reverted_at'] ?? '-',
            ], $service->batches($this->option('department') ? (int) $this->option('department') : null));
            $this->table(['Batch', 'Dept', 'Status', 'Updated', 'Errors', 'File', 'Applied', 'Reverted'], $rows);

            return self::SUCCESS;
        }

        if (! $this->confirm('Restore the previous curriculum IDs for every question in batch #'.$this->argument('batch').'?', true)) {
            return self::SUCCESS;
        }

        try {
            $r = $service->revert((int) $this->argument('batch'));
        } catch (\InvalidArgumentException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->info("Reverted {$r['reverted']} question(s).");
        if ($r['already']) {
            $this->line("{$r['already']} were already reverted.");
        }
        if ($r['conflicts']) {
            $this->warn(count($r['conflicts']).' question(s) were changed again after this batch and were left as they are: '
                .implode(', ', array_slice($r['conflicts'], 0, 30)).(count($r['conflicts']) > 30 ? ' …' : ''));
        }

        return self::SUCCESS;
    }
}
