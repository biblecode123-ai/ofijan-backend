<?php
/**
 * Model-table name mismatch checker.
 *
 * Scans all Eloquent models and verifies their resolved table name
 * matches an actual database table. Exits with code 1 on any mismatch
 * so it can be used as a CI check step.
 *
 * Usage:
 *   php scripts/check_table_names.php
 *
 * Requires: Laravel bootstrapped with database config.
 */
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

$actualRows = DB::select('SHOW TABLES');
$dbName = DB::getDatabaseName();
$tableKey = 'Tables_in_' . $dbName;
$actualTables = array_map(fn($t) => $t->$tableKey, $actualRows);
$actualSet = array_flip($actualTables);

$failures = [];
$modelsScanned = 0;
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/../app/Models'));

foreach ($iterator as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') continue;
    $content = file_get_contents($file->getPathname());
    if (!preg_match('/^class (\w+)/m', $content, $m)) continue;
    if (!preg_match('/extends Model/', $content)) continue;

    $class = $m[1];
    $modelsScanned++;

    // Skip models that extend another project model (like AISuggestion extends AIContentSuggestion)
    if (preg_match('/extends (\w+)/', $content, $em)) {
        $parent = $em[1];
        if ($parent !== 'Model' && $parent !== 'Pivot' && $parent !== 'Authenticatable') {
            // Search for the parent class recursively in app/Models/
            $parentFile = findModelFile($parent);
            if ($parentFile) {
                $parentContent = file_get_contents($parentFile);
                $content = $parentContent;
            }
        }
    }

    // Determine resolved table name
    if (preg_match('/protected\s+\$table\s*=\s*[\'"]([^\'"]+)[\'"]/', $content, $tm)) {
        $resolvedTable = $tm[1];
    } else {
        $snake = Str::snake($class);
        $plural = Str::pluralStudly($class);
        $resolvedTable = Str::snake($plural);
    }

    if (!isset($actualSet[$resolvedTable])) {
        $failures[] = sprintf(
            '  ❌ %-30s → expects table "%s" but it does NOT exist',
            $class,
            $resolvedTable
        );
    }
}

if (!empty($failures)) {
    fwrite(STDERR, "\n=== MODEL TABLE NAME MISMATCHES DETECTED ===\n\n");
    fwrite(STDERR, implode("\n", $failures) . "\n\n");
    fwrite(STDERR, sprintf("Scanned %d models. %d mismatch(es) found.\n\n", $modelsScanned, count($failures)));
    exit(1);
}

echo sprintf("✅ All %d models have matching database tables.\n", $modelsScanned);
exit(0);

/**
 * Recursively search for a model file by class name under app/Models/.
 */
function findModelFile(string $class): ?string
{
    $base = __DIR__ . '/../app/Models';
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base));
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getPathname());
            if (preg_match('/^class ' . preg_quote($class, '/') . '\b/m', $content)) {
                return $file->getPathname();
            }
        }
    }
    return null;
}
