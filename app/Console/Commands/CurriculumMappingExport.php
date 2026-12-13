<?php

namespace App\Console\Commands;

use App\Models\Department;
use App\Services\CurriculumMapping\CurriculumMappingService;
use Illuminate\Console\Command;

/**
 * php artisan curriculum:export-mapping 12
 * php artisan curriculum:export-mapping 12 --output=/home/user/dept-12.json
 */
class CurriculumMappingExport extends Command
{
    protected $signature = 'curriculum:export-mapping
        {department : Department ID}
        {--output= : File path (default: storage/app/curriculum-mapping/department-{id}-{date}.json)}';

    protected $description = 'Export a department\'s curriculum and questions as a JSON mapping file';

    public function handle(CurriculumMappingService $service): int
    {
        $department = Department::find($this->argument('department'));
        if (! $department) {
            $this->error('Department not found.');

            return self::FAILURE;
        }

        $data = $service->export($department);

        $path = $this->option('output')
            ?: storage_path('app/curriculum-mapping/department-'.$department->id.'-'.now()->format('Ymd-His').'.json');
        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0775, true);
        }
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $t = $data['totals'];
        $this->info("Exported {$department->name} (ID {$department->id})");
        $this->table(['Courses', 'Chapters', 'Topics', 'Sub-topics', 'Questions', 'Without topic'], [[
            $t['courses'], $t['chapters'], $t['topics'], $t['sub_topics'], $t['questions'], $t['questions_without_topic'],
        ]]);
        $this->line("File: {$path}");
        if ($t['courses'] === 0) {
            $this->warn('This department has no courses linked (course_department). Add its curriculum before mapping.');
        }

        return self::SUCCESS;
    }
}
