<?php

class LegacyBaseSeeder {
    public function tokenizeRows(string $buffer)
    {
        $rows = [];
        $current = '';
        $depth = 0;
        $inString = false;
        $quoteChar = '';
        $len = strlen($buffer);

        for ($i = 0; $i < $len; $i++) {
            $char = $buffer[$i];

            if ($char === '\\' && $i + 1 < $len) {
                if ($depth > 0) {
                    $current .= $char . $buffer[$i+1];
                }
                $i++;
                continue;
            }

            if ($inString) {
                $current .= $char;
                if ($char === $quoteChar) {
                    $inString = false;
                }
                continue;
            }

            if ($char === "'" || $char === '"') {
                $inString = true;
                $quoteChar = $char;
                if ($depth > 0) {
                    $current .= $char;
                }
                continue;
            }

            if ($char === '(') {
                $depth++;
                if ($depth === 1) {
                    $current = ''; // Start of a row
                    continue;
                }
            }

            if ($char === ')') {
                $depth--;
                if ($depth === 0) {
                    $rows[] = $current;
                    $current = '';
                    continue;
                }
            }

            if ($char === ';' && $depth === 0) {
                break; // End of INSERT statement
            }

            if ($depth > 0) {
                $current .= $char;
            }
        }

        return $rows;
    }
}

$seeder = new LegacyBaseSeeder();
$buffer = file_get_contents('scratch/buffer_test.txt');
$rows = $seeder->tokenizeRows($buffer);
echo "Rows found in buffer_test.txt: " . count($rows) . "\n";
// for($i=0; $i<min(10, count($rows)); $i++) echo "[$i]: " . substr($rows[$i], 0, 50) . "...\n";
