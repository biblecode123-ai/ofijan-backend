<?php

namespace App\Console\Commands;

use App\Models\PastPaperImage;
use App\Models\PastPaperQuestion;
use App\Models\PastPaperSet;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * php artisan past-papers:import /path/to/package
 *
 * The package folder holds manifest.json and past-papers/... (built by the
 * exam-image script). Every image goes to private storage; free ones are also
 * copied to the public disk. Safe to re-run: sets are matched by slug.
 */
class ImportPastPapers extends Command
{
    protected $signature = 'past-papers:import {package : Folder containing manifest.json}
                            {--dry-run : Validate only}
                            {--unpublished : Import sets as unpublished}';

    protected $description = 'Import exit-exam past papers (images + free question text) from a package folder';

    public function handle(): int
    {
        $root = rtrim($this->argument('package'), '/');
        $manifestPath = $root . '/manifest.json';
        if (! is_file($manifestPath)) {
            $this->error("manifest.json not found in {$root}");
            return self::FAILURE;
        }
        $manifest = json_decode(file_get_contents($manifestPath), true);
        $sets = $manifest['sets'] ?? [];

        $departments = DB::table('departments')->pluck('id')->all();
        $missingDept = collect($sets)->pluck('department_id')->unique()->diff($departments);
        if ($missingDept->isNotEmpty()) {
            $this->error('Unknown department ids: ' . $missingDept->implode(', '));
            return self::FAILURE;
        }

        $missingFiles = 0;
        foreach ($sets as $s) {
            foreach ($s['questions'] as $q) {
                foreach ($q['images'] as $img) {
                    if (! is_file($root . '/' . $img['file'])) {
                        $missingFiles++;
                    }
                }
            }
        }
        if ($missingFiles) {
            $this->error("{$missingFiles} image files are missing from the package");
            return self::FAILURE;
        }

        $this->info(count($sets) . ' sets, all files present.');
        if ($this->option('dry-run')) {
            return self::SUCCESS;
        }

        $local = Storage::disk('local');
        $public = Storage::disk('public');
        $bar = $this->output->createProgressBar(count($sets));

        foreach ($sets as $s) {
            DB::transaction(function () use ($s, $root, $local, $public) {
                $set = PastPaperSet::updateOrCreate(['slug' => $s['slug']], [
                    'department_id' => $s['department_id'],
                    'department_label' => $s['department_name'] ?? null,
                    'title' => $s['title'],
                    'year_ec' => $s['year_ec'],
                    'year_gc' => $s['year_gc'] ?? null,
                    'kind' => $s['kind'] ?? 'exit-exam-mock',
                    'variant' => $s['variant'] ?? null,
                    'source_folder' => $s['source_folder'] ?? null,
                    'question_count' => $s['question_count'],
                    'free_count' => $s['free_count'],
                    'is_published' => ! $this->option('unpublished'),
                ]);

                $keep = [];
                foreach ($s['questions'] as $q) {
                    $question = PastPaperQuestion::updateOrCreate(
                        ['past_paper_set_id' => $set->id, 'number' => $q['number']],
                        [
                            'is_free' => (bool) $q['free'],
                            'question_text' => $q['free'] ? ($q['text'] ?? null) : null,
                            'options' => $q['free'] ? ($q['options'] ?? null) : null,
                        ]
                    );
                    $keep[] = $question->id;

                    $question->images()->delete();
                    foreach ($q['images'] as $i => $img) {
                        $bytes = file_get_contents($root . '/' . $img['file']);
                        $local->put($img['file'], $bytes);
                        if ($q['free']) {
                            $public->put($img['file'], $bytes);
                        } elseif ($public->exists($img['file'])) {
                            $public->delete($img['file']); // no longer free
                        }
                        $ext = strtolower(pathinfo($img['file'], PATHINFO_EXTENSION));
                        PastPaperImage::create([
                            'past_paper_question_id' => $question->id,
                            'position' => $i + 1,
                            'path' => $img['file'],
                            'mime' => $ext === 'png' ? 'image/png' : 'image/jpeg',
                            'width' => $img['width'] ?? null,
                            'height' => $img['height'] ?? null,
                            'bytes' => $img['bytes'] ?? null,
                        ]);
                    }
                }
                PastPaperQuestion::where('past_paper_set_id', $set->id)->whereNotIn('id', $keep)->delete();
            });
            $bar->advance();
        }
        $bar->finish();
        $this->newLine();
        Cache::forget('past-papers:departments');
        $this->info('Imported ' . count($sets) . ' past-paper sets.');

        return self::SUCCESS;
    }
}
