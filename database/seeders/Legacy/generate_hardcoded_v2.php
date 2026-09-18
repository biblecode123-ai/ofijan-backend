<?php
/**
 * Refined SQL → Hardcoded Seeder Generator
 * 
 * This script reads ofijancom_meeas.sql and generates clean, 
 * hardcoded Laravel seeders with split parts for large tables.
 */

namespace Database\Seeders\Generated;

class SqlToHardcodedSeeder
{
    private string $sqlPath;
    private string $outputDir;
    private int $rowsPerPart = 250; // Keep parts small for readability and memory

    public function __construct(string $sqlPath, string $outputDir)
    {
        $this->sqlPath = $sqlPath;
        $this->outputDir = rtrim($outputDir, '/');
        if (!is_dir($this->outputDir)) {
            mkdir($this->outputDir, 0755, true);
        }
    }

    public function run()
    {
        echo "Processing SQL: {$this->sqlPath}\n";
        $handle = fopen($this->sqlPath, 'r');
        if (!$handle) throw new \Exception("Cannot open file");

        $buffer = '';
        $currentTable = '';
        $currentCols = [];
        $tableData = [];

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '--') || str_starts_with($line, '/*')) continue;

            $buffer .= ($buffer ? ' ' : '') . $line;

            if (str_contains($buffer, ';')) {
                $pos = strpos($buffer, ';');
                $statement = substr($buffer, 0, $pos);
                $buffer = substr($buffer, $pos + 1);

                if (preg_match('/INSERT INTO\s+`?(\w+)`?\s*\(([^)]+)\)\s*VALUES\s*(.*)/is', $statement, $m)) {
                    $table = $m[1];
                    $cols = array_map(fn($c) => trim($c, '`" '), explode(',', $m[2]));
                    $values = trim($m[3]);

                    if ($table !== $currentTable) {
                        if ($currentTable) {
                            $this->writeSeeder($currentTable, $currentCols, $tableData);
                        }
                        $currentTable = $table;
                        $currentCols = $cols;
                        $tableData = [];
                    }

                    $rows = $this->parseValues($values);
                    foreach ($rows as $row) {
                        if (count($row) === count($cols)) {
                            $tableData[] = array_combine($cols, $row);
                        }
                    }
                    
                    // Periodically write if data gets too big for memory
                    if (count($tableData) > 5000) {
                        // This would need partial writing logic, but for now we'll hope it fits
                    }
                }
            }
        }

        if ($currentTable) {
            $this->writeSeeder($currentTable, $currentCols, $tableData);
        }

        fclose($handle);
        echo "\n✅ All seeders generated in {$this->outputDir}\n";
    }

    private function parseValues(string $valuesStr): array
    {
        $rows = [];
        $current = '';
        $depth = 0;
        $inString = false;
        $qc = '';
        $len = strlen($valuesStr);
        
        for ($i = 0; $i < $len; $i++) {
            $ch = $valuesStr[$i];
            if ($inString) {
                if ($ch === '\\' && $i + 1 < $len) {
                    $current .= $valuesStr[++$i];
                } elseif ($ch === $qc) {
                    $inString = false;
                    $current .= $ch;
                } else {
                    $current .= $ch;
                }
            } else {
                if ($ch === '(') {
                    $depth++;
                    $current .= $ch;
                } elseif ($ch === ')') {
                    $depth--;
                    $current .= $ch;
                    if ($depth === 0) {
                        $rowStr = trim($current);
                        if ($rowStr !== '') {
                            $rows[] = $this->splitRow(substr($rowStr, 1, -1));
                        }
                        $current = '';
                    }
                } elseif ($ch === "'" || $ch === '"') {
                    $inString = true;
                    $qc = $ch;
                    $current .= $ch;
                } elseif ($ch === ',' && $depth === 0) {
                    // skip
                } else {
                    $current .= $ch;
                }
            }
        }
        return $rows;
    }

    private function splitRow(string $row): array
    {
        $vals = [];
        $cur = '';
        $in = false;
        $qc = '';
        $len = strlen($row);
        for ($i = 0; $i < $len; $i++) {
            $c = $row[$i];
            if ($in) {
                if ($c === '\\' && $i + 1 < $len) {
                    $cur .= $row[++$i];
                } elseif ($c === $qc) {
                    $in = false;
                    $cur .= $c;
                } else {
                    $cur .= $c;
                }
            } else {
                if ($c === ',') {
                    $vals[] = $this->sanitizeValue($cur);
                    $cur = '';
                } else {
                    if ($c === "'" || $c === '"') {
                        $in = true;
                        $qc = $c;
                    }
                    $cur .= $c;
                }
            }
        }
        $vals[] = $this->sanitizeValue($cur);
        return $vals;
    }

    private function sanitizeValue(string $v): mixed
    {
        $v = trim($v);
        if ($v === 'NULL' || $v === 'null') return null;
        if (str_starts_with($v, "'") && str_ends_with($v, "'")) {
            return substr($v, 1, -1);
        }
        if (is_numeric($v)) return $v + 0;
        return $v;
    }

    private function writeSeeder(string $table, array $cols, array $data)
    {
        $className = $this->studly($table) . 'Seeder';
        $path = "{$this->outputDir}/{$className}.php";
        
        $php = "<?php\n\nnamespace Database\Seeders\Refactored;\n\n";
        $php .= "use Illuminate\Database\Seeder;\n";
        $php .= "use Illuminate\Support\Facades\DB;\n\n";
        $php .= "class {$className} extends Seeder\n{\n";
        $php .= "    public function run(): void\n    {\n";
        
        $chunks = array_chunk($data, $this->rowsPerPart);
        $partCount = count($chunks);
        
        for ($i = 1; $i <= $partCount; $i++) {
            $php .= "        \$this->seedPart{$i}();\n";
        }
        
        $php .= "    }\n\n";
        
        foreach ($chunks as $idx => $chunk) {
            $part = $idx + 1;
            $php .= "    private function seedPart{$part}(): void\n    {\n";
            $php .= "        \$data = [\n";
            foreach ($chunk as $row) {
                $php .= "            " . $this->varExportRow($row) . ",\n";
            }
            $php .= "        ];\n\n";
            $php .= "        DB::table('{$table}')->insertOrIgnore(\$data);\n";
            $php .= "    }\n\n";
        }
        
        $php .= "}\n";
        
        file_put_contents($path, $php);
        echo "Generated Seeder: {$className} (" . count($data) . " rows)\n";
    }

    private function varExportRow(array $row): string
    {
        $parts = [];
        foreach ($row as $k => $v) {
            $val = var_export($v, true);
            $parts[] = "'{$k}' => {$val}";
        }
        return "[" . implode(', ', $parts) . "]";
    }

    private function studly(string $s): string
    {
        return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $s)));
    }
}

// Run it
$gen = new SqlToHardcodedSeeder('ofijancom_meeas.sql', 'database/seeders/Refactored');
$gen->run();
