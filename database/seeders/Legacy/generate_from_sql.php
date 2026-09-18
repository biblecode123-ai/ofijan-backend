<?php
/**
 * Laravel SQL Dump → Seeder Generator (Streaming)
 * Compatible with PHP 8.1+, Laravel 10+
 *
 * Usage: php database/seeders/generate_from_sql.php [options]
 *   --sql=path/to/dump.sql          (default: ofijancom_meeas.sql)
 *   --out=database/seeders/generated
 *   --batch=500                     (rows per INSERT)
 *   --list-only                     (scan only, no generation)
 */

namespace Database\Seeders\Generated;

use Illuminate\Database\Seeder;

// ---------------------------------------------------------------------
// STREAMING SQL PARSER
// ---------------------------------------------------------------------

class SqlStreamParser
{
    private string $sqlPath;

    private int $chunkSize;

    private array $tableStats = [];

    public function __construct(string $sqlPath, int $chunkSize = 500)
    {
        $this->sqlPath = $sqlPath;
        $this->chunkSize = $chunkSize;
    }

    /**
     * Stream table data chunks from SQL file.
     * Yields: [table_name, columns_array, rows_array]
     */
    public function streamChunks(): \Generator
    {
        $handle = fopen($this->sqlPath, 'r');
        if (! $handle) {
            throw new \RuntimeException("Cannot open SQL file: {$this->sqlPath}");
        }

        $buffer = '';
        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if ($this->isNoiseLine($line)) {
                continue;
            }

            $buffer .= ($buffer ? ' ' : '').$line;

            // Extract complete INSERT statements from buffer
            while (str_contains($buffer, ';')) {
                $semicolonPos = strpos($buffer, ';');
                $segment = substr($buffer, 0, $semicolonPos);
                $buffer = substr($buffer, $semicolonPos + 1);

                if (preg_match('/^INSERT INTO\s+`?(\w+)`?\s*\(([^)]+)\)\s*VALUES\s*(.*)$/i', $segment, $m)) {
                    $table = $m[1];
                    $cols = array_map(fn ($c) => trim($c, '`" '), explode(',', $m[2]));
                    $valuesBlock = trim($m[3]);

                    $rows = $this->parseValuesBlock($valuesBlock);
                    foreach (array_chunk($rows, $this->chunkSize) as $chunk) {
                        yield [$table, $cols, $chunk];
                    }
                }
            }
        }

        // Process any remaining buffer
        if (preg_match_all('/INSERT INTO\s+`?(\w+)`?\s*\(([^)]+)\)\s*VALUES\s*(.*?)(?=INSERT INTO|$)/is', $buffer, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $table = $m[1];
                $cols = array_map(fn ($c) => trim($c, '`" '), explode(',', $m[2]));
                $valuesBlock = trim($m[3]);
                $rows = $this->parseValuesBlock($valuesBlock);
                foreach (array_chunk($rows, $this->chunkSize) as $chunk) {
                    yield [$table, $cols, $chunk];
                }
            }
        }

        fclose($handle);
    }

    private function isNoiseLine(string $line): bool
    {
        return $line === ''
            || str_starts_with($line, '--')
            || str_starts_with($line, '/*')
            || str_starts_with($line, 'SET ')
            || str_starts_with($line, 'CREATE ')
            || str_starts_with($line, 'ALTER ')
            || str_starts_with($line, 'COMMIT')
            || str_starts_with($line, 'START')
            || str_starts_with($line, 'ROLLBACK');
    }

    /**
     * Parse VALUES block into array of row arrays.
     * Handles nested parentheses, escaped strings.
     */
    private function parseValuesBlock(string $valuesStr): array
    {
        $valuesStr = rtrim($valuesStr, ';');
        $rows = [];
        $current = '';
        $depth = 0;
        $inString = false;
        $stringChar = '';
        $len = strlen($valuesStr);
        $i = 0;

        while ($i < $len) {
            $ch = $valuesStr[$i];

            if ($inString) {
                if ($ch === '\\' && $i + 1 < $len) {
                    $current .= $valuesStr[$i + 1];
                    $i += 2;

                    continue;
                }
                if ($ch === $stringChar) {
                    $inString = false;
                }
                $current .= $ch;
            } else {
                if ($ch === '"' || $ch === "'") {
                    $inString = true;
                    $stringChar = $ch;
                    $current .= $ch;
                } elseif ($ch === '(') {
                    $depth++;
                    $current .= $ch;
                } elseif ($ch === ')') {
                    $depth--;
                    if ($depth === 0) {
                        $rowStr = trim($current);
                        if ($rowStr !== '' && $rowStr[0] === '(' && substr($rowStr, -1) === ')') {
                            $inner = substr($rowStr, 1, -1);
                            $rows[] = $this->splitRow($inner);
                        }
                        $current = '';
                        // Skip following comma/space to next row
                        $i++;
                        while ($i < $len && in_array($valuesStr[$i], [' ', "\t", "\n", ','])) {
                            $i++;
                        }

                        continue;
                    } else {
                        $current .= $ch;
                    }
                } elseif ($ch === ',' && $depth === 0) {
                    // row separator, ignore
                } else {
                    $current .= $ch;
                }
            }
            $i++;
        }

        return $rows;
    }

    /**
     * Split row values on comma, respecting strings.
     */
    private function splitRow(string $row): array
    {
        $vals = [];
        $cur = '';
        $inStr = false;
        $qc = '';
        $len = strlen($row);
        $i = 0;

        while ($i < $len) {
            $ch = $row[$i];
            if ($inStr) {
                if ($ch === '\\' && $i + 1 < $len) {
                    $cur .= $row[$i + 1];
                    $i += 2;

                    continue;
                }
                if ($ch === $qc) {
                    $inStr = false;
                }
                $cur .= $ch;
            } else {
                if ($ch === '"' || $ch === "'") {
                    $inStr = true;
                    $qc = $ch;
                    $cur .= $ch;
                } elseif ($ch === ',') {
                    $vals[] = trim($cur);
                    $cur = '';
                } else {
                    $cur .= $ch;
                }
            }
            $i++;
        }
        if ($cur !== '') {
            $vals[] = trim($cur);
        }

        return $vals;
    }
}

// ---------------------------------------------------------------------
// SEEDER FILE GENERATOR
// ---------------------------------------------------------------------

class SeederGenerator
{
    private string $outputDir;

    private string $namespace;

    public function __construct(string $outputDir, string $namespace = 'Database\\Seeders')
    {
        $this->outputDir = rtrim($outputDir, '/');
        $this->namespace = $namespace;
        if (! is_dir($this->outputDir)) {
            mkdir($this->outputDir, 0755, true);
        }
    }

    /**
     * Generate a streaming seeder that reads from the SQL file directly.
     */
    public function generateStreamingSeeder(string $table, array $columns, array $columnMap, array $extra, int $batchSize, int $estimatedRows): void
    {
        $className = $this->studly($table).'Seeder';
        $filepath = "{$this->outputDir}/{$className}.php";

        $mappedColumns = array_map(fn ($c) => $columnMap[$c] ?? $c, $columns);

        $php = "<?php\n\n";
        $php .= "namespace {$this->namespace};\n\n";
        $php .= "use Illuminate\\Database\\Seeder;\n";
        $php .= "use Illuminate\\Support\\Facades\\DB;\n";
        $php .= "use Illuminate\\Support\\Str;\n";
        $php .= "use Carbon\\Carbon;\n\n";

        $php .= "/**\n";
        $php .= " * Auto-generated streaming seeder for `{$table}`\n";
        $php .= " * Source: ofijancom_meeas.sql\n";
        $php .= ' * Estimated rows: '.number_format($estimatedRows)."\n";
        $php .= " * Batch size: {$batchSize}\n";
        $php .= " */\n";
        $php .= "class {$className} extends Seeder\n";
        $php .= "{\n";
        $php .= "    public function run(): void\n";
        $php .= "    {\n";
        $php .= "        \$sqlPath = base_path('ofijancom_meeas.sql');\n";
        $php .= "        if (!file_exists(\$sqlPath)) {\n";
        $php .= "            \$this->command->error('SQL file not found: ' . \$sqlPath);\n";
        $php .= "            return;\n";
        $php .= "        }\n\n";
        $php .= "        \$handle = fopen(\$sqlPath, 'r');\n";
        $php .= "        if (!\$handle) {\n";
        $php .= "            \$this->command->error('Cannot open SQL file');\n";
        $php .= "            return;\n";
        $php .= "        }\n\n";
        $php .= "        \$table = '{$table}';\n";
        $php .= '        $sqlCols = '.var_export($columns, true).";\n";
        $php .= '        $modelCols = '.var_export($mappedColumns, true).";\n";
        $php .= "        \$batch = [];\n";
        $php .= "        \$total = 0;\n";
        $php .= "        \$buffer = '';\n\n";
        $php .= "        while ((\$line = fgets(\$handle)) !== false) {\n";
        $php .= "            \$line = trim(\$line);\n";
        $php .= "            if (\$line === '' || str_starts_with(\$line, '--') || str_starts_with(\$line, '/*')) {\n";
        $php .= "                continue;\n";
        $php .= "            }\n";
        $php .= "            \$buffer .= (\$buffer ? ' ' : '') . \$line;\n\n";
        $php .= "            if (str_ends_with(\$buffer, ';')) {\n";
        $php .= "                \$buffer = rtrim(\$buffer, ';');\n";
        $php .= "                if (preg_match('/^INSERT INTO [^()]+\\((.*?)\\) VALUES/i', \$buffer, \$m)) {\n";
        $php .= "                    \$cols = array_map(fn(\$c) => trim(\$c, '`\" '), explode(',', \$m[1]));\n";
        $php .= "                    if (\$cols[0] === 'id') {\n";
        $php .= "                        \$valuesPart = trim(substr(\$buffer, strpos(\$buffer, 'VALUES') + 6));\n";
        $php .= "                        \$rows = \$this->parseValues(\$valuesPart, \$sqlCols, \$modelCols);\n";
        $php .= "                        foreach (\$rows as \$row) {\n";
        if (! empty($extra)) {
            foreach ($extra as $col => $val) {
                $php .= "                            \$row['{$col}'] = {$val};\n";
            }
        }
        $php .= "                            \$batch[] = \$row;\n";
        $php .= "                            \$total++;\n";
        $php .= "                            if (count(\$batch) >= {$batchSize}) {\n";
        $php .= "                                DB::table(\$table)->insert(\$batch);\n";
        $php .= "                                \$batch = [];\n";
        $php .= "                            }\n";
        $php .= "                        }\n";
        $php .= "                    }\n";
        $php .= "                }\n";
        $php .= "                \$buffer = '';\n";
        $php .= "            }\n";
        $php .= "        }\n\n";
        $php .= "        fclose(\$handle);\n\n";
        $php .= "        if (!empty(\$batch)) {\n";
        $php .= "            DB::table(\$table)->insert(\$batch);\n";
        $php .= "        }\n\n";
        $php .= "        \$this->command->info(\"Seeded {\$total} rows into {\$table}\");\n";
        $php .= "    }\n\n";

        // Helper methods inline
        $php .= "    private function parseValues(string \$valuesStr, array \$sqlCols, array \$modelCols): array\n";
        $php .= "    {\n";
        $php .= "        \$rows = [];\n";
        $php .= "        \$current = '';\n";
        $php .= "        \$depth = 0;\n";
        $php .= "        \$inString = false;\n";
        $php .= "        \$qc = '';\n";
        $php .= "        \$len = strlen(\$valuesStr);\n";
        $php .= "        for (\$i = 0; \$i < \$len; \$i++) {\n";
        $php .= "            \$ch = \$valuesStr[\$i];\n";
        $php .= "            if (\$inString) {\n";
        $php .= "                if (\$ch === '\\\\' && \$i + 1 < \$len) {\n";
        $php .= "                    \$current .= \$valuesStr[\$i+1];\n";
        $php .= "                    \$i++;\n";
        $php .= "                } elseif (\$ch === \$qc) {\n";
        $php .= "                    \$inString = false;\n";
        $php .= "                } else {\n";
        $php .= "                    \$current .= \$ch;\n";
        $php .= "                }\n";
        $php .= "            } else {\n";
        $php .= "                if (\$ch === '(') {\$depth++; \$current .= \$ch;}\n";
        $php .= "                elseif (\$ch === ')') {\n";
        $php .= "                    \$depth--;\n";
        $php .= "                    if (\$depth === 0) {\n";
        $php .= "                        \$rowStr = trim(\$current);\n";
        $php .= "                        if (\$rowStr !== '') {\n";
        $php .= "                            \$vals = \$this->splitRow(\$rowStr);\n";
        $php .= "                            if (count(\$vals) === count(\$sqlCols)) {\n";
        $php .= "                                \$rows[] = array_combine(\$modelCols, \$vals);\n";
        $php .= "                            }\n";
        $php .= "                        }\n";
        $php .= "                        \$current = '';\n";
        $php .= "                    } else {\$current .= \$ch;}\n";
        $php .= "                }\n";
        $php .= "                elseif (\$ch === ',' && \$depth === 0) { /* skip row separator */ }\n";
        $php .= "                else {\$current .= \$ch;}\n";
        $php .= "            }\n";
        $php .= "        }\n";
        $php .= "        return \$rows;\n";
        $php .= "    }\n\n";
        $php .= "    private function splitRow(string \$row): array\n";
        $php .= "    {\n";
        $php .= "        \$vals = []; \$cur = ''; \$in = false; \$qc = ''; \$len = strlen(\$row);\n";
        $php .= "        for (\$i = 0; \$i < \$len; \$i++) {\n";
        $php .= "            \$c = \$row[\$i];\n";
        $php .= "            if (\$in) {\n";
        $php .= "                if (\$c === '\\\\' && \$i+1 < \$len) { \$cur .= \$row[\$i+1]; \$i++; continue; }\n";
        $php .= "                if (\$c === \$qc) \$in = false;\n";
        $php .= "                \$cur .= \$c;\n";
        $php .= "            } else {\n";
        $php .= "                if (\$c === ',' ) {\n";
        $php .= "                    \$vals[] = trim(\$cur); \$cur = '';\n";
        $php .= "                } else {\n";
        $php .= "                    if (\$c === \"'\" || \$c === '\"') { \$in = true; \$qc = \$c; }\n";
        $php .= "                    \$cur .= \$c;\n";
        $php .= "                }\n";
        $php .= "            }\n";
        $php .= "        }\n";
        $php .= "        if (\$cur !== '') \$vals[] = trim(\$cur);\n";
        $php .= "        return \$vals;\n";
        $php .= "    }\n";
        $php .= "}\n";

        file_put_contents($filepath, $php);
        echo "  Generated: {$className}.php (est. ".number_format($estimatedRows)." rows)\n";
    }
}

// ---------------------------------------------------------------------
// COLUMN MAPPINGS (tables that differ from SQL to Laravel)
// ---------------------------------------------------------------------

function getColumnMappings(): array
{
    return [
        'exams' => [
            'map' => ['exam_name' => 'exam_title'],
            'extra' => ['is_premium' => 'true', 'category_id' => '1'],
            'batch' => 500,
        ],
        'topics' => [
            'map' => ['title' => 'topic_name'],
            'extra' => ['is_active' => 'true'],
            'batch' => 1000,
        ],
        'questions_options' => [
            'map' => ['option' => 'option_text'],
            'batch' => 1000,
        ],
        'tags' => [
            'map' => ['title' => 'name'],
            'batch' => 500,
        ],
        'departments' => [
            'map' => ['title' => 'name'],
            'batch' => 200,
        ],
        'colleges' => [
            'map' => ['abrevation' => 'abbreviation'],
            'batch' => 100,
        ],
        'blogs' => [
            'map' => [
                'title' => 'title',
                'body' => 'content',
                'image' => 'featured_image',
                'author' => 'author_id',
                'tags' => 'tags',
                'categories' => 'categories',
            ],
            'extra' => [
                'status' => "'published'",
                'slug' => "Str::slug(\$row['title'] ?? 'untitled')",
            ],
            'batch' => 200,
        ],
        'comments' => [
            'map' => [
                'context_id' => 'post_id',
                'content' => 'content',
            ],
            'batch' => 500,
        ],
        'questions' => [
            'map' => [], // already correct
            'extra' => ['approved' => 'true', 'order_number' => '0'],
            'batch' => 500,
        ],
        'users' => [
            'map' => [
                'fname' => 'first_name',
                'lname' => 'last_name',
                'dept_id' => 'department_id',
            ],
            'batch' => 1000,
        ],
    ];
}

// ---------------------------------------------------------------------
// MAIN
// ---------------------------------------------------------------------

$sqlFile = $GLOBALS['argv'][1] ?? null;
if (! $sqlFile || ! file_exists($sqlFile)) {
    $sqlFile = 'ofijancom_meeas.sql';
    if (! file_exists($sqlFile)) {
        fwrite(STDERR, "ERROR: SQL file not found. Provide path as argument or place ofijancom_meeas.sql in root.\n");
        exit(1);
    }
}

echo "Streaming SQL Dump: {$sqlFile}\n";

$parser = new SqlStreamParser($sqlFile, 500);
$stats = [];

echo "Pass 1: Discovering tables...\n";
foreach ($parser->streamChunks() as [$table, $columns, $rows]) {
    if (! isset($stats[$table])) {
        $stats[$table] = ['columns' => $columns, 'rows' => 0];
    }
    $stats[$table]['rows'] += count($rows);
}

echo "\nFound ".count($stats)." tables:\n";
foreach ($stats as $table => $info) {
    printf("  %-30s %8d rows | cols: %s\n", $table, $info['rows'], implode(', ', $info['columns']));
}

$outDir = $GLOBALS['argv'][2] ?? 'database/seeders/generated';
$mappings = getColumnMappings();

echo "\nGenerating seeders → {$outDir}/\n";
$gen = new SeederGenerator($outDir);

foreach ($stats as $table => $info) {
    $config = $mappings[$table] ?? ['map' => [], 'extra' => [], 'batch' => 500];
    $gen->generateStreamingSeeder(
        $table,
        $info['columns'],
        $config['map'],
        $config['extra'] ?? [],
        $config['batch'],
        $info['rows']
    );
}

echo "\n✅ Done! Seeders written to {$outDir}/\n";
echo "Next: add to DatabaseSeeder.php:\n";
echo "    \$this->call([\n";
foreach (array_keys($stats) as $t) {
    $cls = studly($t).'Seeder';
    echo "        \\Database\\Seeders\\Generated\\{$cls}::class,\n";
}
echo "    ]);\n";

function studly(string $s): string
{
    return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $s)));
}
