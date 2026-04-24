#!/usr/bin/env python3
"""
Streaming SQL-to-Laravel Seeder Converter
Processes massive SQL dumps (200MB+) without loading into memory.
Generates executable PHP seeder files with batched inserts.
"""

import re
import sys
from pathlib import Path
from typing import Generator, List, Tuple, Optional, Dict, Any
from dataclasses import dataclass
from collections import defaultdict
import json


@dataclass
class ColumnMapping:
    """Mapping configuration for a table's column transformation."""
    table_name: str
    column_map: Dict[str, str]  # old_name -> new_name
    model_class: Optional[str] = None
    use_eloquent: bool = False
    batch_size: int = 500
    default_values: Dict[str, Any] = None
    extra_columns: Dict[str, Any] = None  # columns to add that aren't in SQL


# Known mismatches between old SQL and new Laravel schema
KNOWN_MAPPINGS: Dict[str, ColumnMapping] = {
    'exams': ColumnMapping(
        table_name='exams',
        column_map={'exam_name': 'exam_title'},
        model_class='Exam',
        use_eloquent=True,
        batch_size=500,
        extra_columns={
            'is_premium': 'true',
            'category_id': '1',  # Default Exit Exam category
        }
    ),
    'topics': ColumnMapping(
        table_name='topics',
        column_map={'title': 'topic_name'},
        model_class='Topic',
        use_eloquent=True,
        batch_size=1000,
    ),
    'questions_options': ColumnMapping(
        table_name='questions_options',
        column_map={'option': 'option_text'},
        model_class='QuestionOption',
        use_eloquent=True,
        batch_size=1000,
    ),
    'tags': ColumnMapping(
        table_name='tags',
        column_map={'title': 'name'},
        model_class='Tag',
        use_eloquent=True,
        batch_size=500,
    ),
    'questions': ColumnMapping(
        table_name='questions',
        column_map={},  # Already correct: question_text, grade->points mapped in code
        model_class='Question',
        use_eloquent=True,
        batch_size=500,
    ),
    'colleges': ColumnMapping(
        table_name='colleges',
        column_map={'abrevation': 'abbreviation'},
        model_class='College',
        use_eloquent=True,
        batch_size=100,
    ),
    'departments': ColumnMapping(
        table_name='departments',
        column_map={'title': 'name'},
        model_class='Department',
        use_eloquent=True,
        batch_size=200,
    ),
    'blogs': ColumnMapping(
        table_name='blogs',
        column_map={
            'title': 'title',
            'body': 'content',
            'image': 'featured_image',
            'author': 'author_id',
            'tags': 'tags',
            'categories': 'categories',
        },
        model_class='Post',
        use_eloquent=False,  # Use DB::table for categories/tags sync
        batch_size=200,
        extra_columns={
            'status': "'published'",
            'slug': "Str::slug($data['title'] ?? 'untitled')",
        }
    ),
    'comments': ColumnMapping(
        table_name='comments',
        column_map={
            'content': 'content',
            'context_type': 'context_type',
            'context_id': 'post_id',
            'user_id': 'user_id',
        },
        model_class='PostComment',
        use_eloquent=True,
        batch_size=500,
    ),
}


class SqlChunkParser:
    """
    Streaming SQL parser that handles multi-line INSERT statements,
    escaped strings, and complex value types.
    """

    def __init__(self, sql_path: str, chunk_size: int = 500):
        self.sql_path = Path(sql_path)
        self.chunk_size = chunk_size
        self.insert_pattern = re.compile(
            r'INSERT INTO [`"]?(\w+)[`"]?\s*\((.*?)\)\s*VALUES\s*(.*)',
            re.IGNORECASE | re.DOTALL
        )

    def _tokenize_values(self, values_str: str) -> List[List[str]]:
        """
        Tokenize a VALUES block into individual row value lists.
        Handles nested parentheses, strings, and escaped chars.
        """
        values_str = values_str.rstrip(';').strip()
        rows = []
        current = []
        depth = 0
        in_string = False
        string_char = None
        i = 0

        while i < len(values_str):
            char = values_str[i]

            # Handle string mode with escape support
            if in_string:
                if char == '\\' and i + 1 < len(values_str):
                    current.append(values_str[i:i+2])
                    i += 2
                    continue
                elif char == string_char:
                    in_string = False
                    current.append(char)
                else:
                    current.append(char)
            else:
                if char in ('"', "'"):
                    in_string = True
                    string_char = char
                    current.append(char)
                elif char == '(':
                    depth += 1
                    current.append(char)
                elif char == ')':
                    depth -= 1
                    if depth == 0:
                        # Row complete
                        row_str = ''.join(current).strip()
                        if row_str.startswith('(') and row_str.endswith(')'):
                            inner = row_str[1:-1]
                            # Split by commas at depth 0
                            row_vals = self._split_row_values(inner)
                            rows.append(row_vals)
                        current = []
                        # Skip to next row
                        i += 1
                        while i < len(values_str) and values_str[i] in (' ', '\t', '\n', ','):
                            i += 1
                        continue
                    else:
                        current.append(char)
                elif char == ',' and depth == 0:
                    pass  # Row separator
                else:
                    current.append(char)
            i += 1

        return rows

    def _split_row_values(self, row_str: str) -> List[str]:
        """Split a single row's value string into individual column values."""
        values = []
        current = []
        in_string = False
        string_char = None
        depth = 0
        i = 0

        while i < len(row_str):
            char = row_str[i]

            if in_string:
                if char == '\\' and i + 1 < len(row_str):
                    current.append(row_str[i:i+2])
                    i += 2
                    continue
                elif char == string_char:
                    in_string = False
                    current.append(char)
                else:
                    current.append(char)
            else:
                if char in ('"', "'"):
                    in_string = True
                    string_char = char
                    current.append(char)
                elif char == '(':
                    depth += 1
                    current.append(char)
                elif char == ')':
                    depth -= 1
                    current.append(char)
                elif char == ',' and depth == 0:
                    values.append(''.join(current).strip())
                    current = []
                else:
                    current.append(char)
            i += 1

        if current:
            values.append(''.join(current).strip())
        return values

    def _clean_value_for_php(self, value: str) -> str:
        """
        Convert raw SQL value string to a PHP literal.
        Handles NULL, numbers, strings with escapes.
        """
        val = value.strip()
        if val.upper() == 'NULL' or val in ("''", '""'):
            return 'null'
        
        # String with quotes
        if (val.startswith("'") and val.endswith("'")) or (val.startswith('"') and val.endswith('"')):
            inner = val[1:-1]
            # Unescape SQL sequences
            inner = inner.replace("\\'", "'").replace('\\"', '"').replace('\\\\', '\\')
            inner = inner.replace('\\n', '\n').replace('\\r', '\r').replace('\\t', '\t')
            # Escape for PHP single-quoted string
            inner = inner.replace("\\'", "\\\\'").replace("'", "\\'")
            return f"'{inner}'"
        
        # Numeric or boolean
        return val

    def stream_table_chunks(self) -> Generator[Tuple[str, List[str], List[List[str]]], None, None]:
        """
        Stream table data in chunks. Yields (table_name, columns, rows_chunk).
        Handles multi-line INSERTs correctly.
        """
        buffer = ""
        inside_multiline = False
        pending_table = None
        pending_columns = None

        with self.sql_path.open('r', encoding='utf-8', errors='replace') as f:
            for raw_line in f:
                line = raw_line.strip()
                
                # Skip noise
                if not line:
                    continue
                if line.startswith('--') or line.startswith('/*') or line.startswith('SET ') or \
                   line.startswith('CREATE ') or line.startswith('ALTER ') or line.startswith('COMMIT') or \
                   line.startswith('START') or line.startswith('ROLLBACK'):
                    continue

                # Detect INSERT start
                if not inside_multiline:
                    match = self.insert_pattern.match(line)
                    if match:
                        pending_table = match.group(1)
                        pending_columns = [c.strip().strip('`"') for c in match.group(2).split(',')]
                        values_block = match.group(3).strip()
                        
                        rows = self._tokenize_values(values_block)
                        for i in range(0, len(rows), self.chunk_size):
                            yield pending_table, pending_columns, rows[i:i+self.chunk_size]
                        
                        pending_table = None
                        pending_columns = None
                else:
                    # Continuation of multi-line INSERT (for very long VALUES blocks)
                    buffer += line
                    # Try to parse
                    if ';' in buffer:
                        buffer = buffer.rstrip(';')
                        match = self.insert_pattern.match(buffer)
                        if match:
                            pending_table = match.group(1)
                            pending_columns = [c.strip().strip('`"') for c in match.group(2).split(',')]
                            rows = self._tokenize_values(match.group(3))
                            for i in range(0, len(rows), self.chunk_size):
                                yield pending_table, pending_columns, rows[i:i+self.chunk_size]
                            inside_multiline = False
                            buffer = ""
                            pending_table = None
                            pending_columns = None


class PhpSeederWriter:
    """Writes Laravel-compatible PHP seeder files."""

    def __init__(self, output_dir: str):
        self.output_dir = Path(output_dir)
        self.output_dir.mkdir(parents=True, exist_ok=True)

    def _studly(self, name: str) -> str:
        return ''.join(word.capitalize() for word in name.replace('-', '_').split('_'))

    def write_model_seeder(self, table_name: str, columns: List[str], mapping: ColumnMapping,
                          sample_rows: List[List[str]]) -> Path:
        """
        Write a seeder using Eloquent model with batched chunk() method.
        """
        class_name = f"Sql{table_name.capitalize()}Seeder" if not table_name.startswith('sql_') else f"Sql{table_name.split('_', 1)[1].capitalize()}Seeder"
        filepath = self.output_dir / f"{class_name}.php"

        # Apply column mapping
        mapped_columns = [mapping.column_map.get(c, c) for c in columns]
        
        # Filter out SQL columns not in model fillable if needed
        model_fillables = mapped_columns + list(mapping.extra_columns.keys())
        
        with filepath.open('w', encoding='utf-8') as f:
            f.write("<?php\n\n")
            f.write(f"namespace Database\\Seeders;\n\n")
            f.write(f"use App\\Models\\{mapping.model_class or self._studly(table_name)};\n")
            f.write(f"use Illuminate\\Database\\Seeder;\n\n")
            f.write(f"/**\n")
            f.write(f" * Auto-generated seeder for `{table_name}`\n")
            f.write(f" * Generated from ofijancom_meeas.sql\n")
            f.write(f" * Batch size: {mapping.batch_size}\n")
            f.write(f" */\n")
            f.write(f"class {class_name} extends Seeder\n")
            f.write("{\n")
            f.write("    /**\n")
            f.write("     * Run the database seeds.\n")
            f.write("     */\n")
            f.write("    public function run(): void\n")
            f.write("    {\n")
            
            # Streaming approach with yield-based generator simulation
            f.write("        $sqlFile = base_path('ofijancom_meeas.sql');\n")
            f.write("        $handle = fopen($sqlFile, 'r');\n")
            f.write("        if (!$handle) {\n")
            f.write("            $this->command->error('Cannot open SQL file');\n")
            f.write("            return;\n")
            f.write("        }\n\n")
            
            f.write("        $buffer = '';\n")
            f.write(f"        $table = '{table_name}';\n")
            f.write(f"        $columns = {json.dumps(mapped_columns)};\n")
            f.write("        $batch = [];\n")
            f.write("        $count = 0;\n\n")
            
            # Parse logic: look for INSERT INTO table
            f.write("        while (($line = fgets($handle)) !== false) {\n")
            f.write("            $line = trim($line);\n")
            f.write("            if (strlen($line) == 0 || str_starts_with($line, '--') || str_starts_with($line, '/*')) {\n")
            f.write("                continue;\n")
            f.write("            }\n\n")
            
            f.write("            // Detect INSERT INTO statement\n")
            f.write("            if (preg_match('/^INSERT INTO `?\\w+`? \\\\\((.*?)\\\\) VALUES/i', $line, $m)) {\n")
            f.write("                // Found new insert block\n")
            f.write("                $cols = array_map(fn($c) => trim($c, '`\" '), explode(',', $m[1]));\n")
            f.write("                if ($cols[0] != 'id') {\n")
            f.write("                    continue; // Skip if structure doesn't match\n")
            f.write("                }\n")
            f.write("                $valuesPart = substr($line, strpos($line, 'VALUES') + 6);\n")
            f.write("                $buffer = $valuesPart;\n")
            f.write("            } elseif (str_ends_with($line, ';')) {\n")
            f.write("                $buffer .= ' ' . $line;\n")
            f.write("                // Process complete statement\n")
            f.write("                $this->processInsertBlock($buffer, $columns, $table, $batch, $count);\n")
            f.write("                $buffer = '';\n")
            f.write("            } else {\n")
            f.write("                $buffer .= ' ' . $line;\n")
            f.write("            }\n")
            f.write("        }\n\n")
            
            f.write("        // Final flush\n")
            f.write("        if (!empty($batch)) {\n")
            f.write("            DB::table($table)->insert($batch);\n")
            f.write("        }\n\n")
            
            f.write("        fclose($handle);\n")
            f.write(f"        $this->command->info(\"Seeded {{$count}} rows into {table_name}\");\n")
            f.write("    }\n\n")
            
            # Helper method
            f.write("    /**\n")
            f.write("     * Parse INSERT VALUES block and insert in chunks.\n")
            f.write("     */\n")
            f.write("    private function processInsertBlock(string &$buffer, array $columns, string $table, array &$batch, int &$count): void\n")
            f.write("    {\n")
            f.write("        $buffer = rtrim($buffer, ';');\n")
            f.write("        // Split on ),(\n")
            f.write("        $parts = preg_split('/\\),\\s*\\(/', $buffer);\n")
            f.write("        if ($parts === false) return;\n\n")
            
            f.write("        foreach ($parts as $idx => $part) {\n")
            f.write("            $part = trim($part);\n")
            f.write("            if (str_starts_with($part, '(')) $part = substr($part, 1);\n")
            f.write("            if (str_ends_with($part, ')')) $part = substr($part, 0, -1);\n")
            f.write("            $values = $this->parseSQLValues($part);\n")
            f.write("            if (count($values) != count($columns)) {\n")
            f.write("                continue;\n")
            f.write("            }\n")
            f.write("            $row = array_combine($columns, $values);\n")
            f.write("            // Apply transformations\n")
            if mapping.extra_columns:
                for key, val in mapping.extra_columns.items():
                    f.write(f"            $row['{key}'] = {val};\n")
            f.write("            $batch[] = $row;\n")
            f.write("            $count++;\n")
            f.write("            if (count($batch) >= " + str(mapping.batch_size) + ") {\n")
            f.write("                DB::table($table)->insert($batch);\n")
            f.write("                $batch = [];\n")
            f.write("            }\n")
            f.write("        }\n")
            f.write("    }\n\n")
            
            f.write("    /**\n")
            f.write("     * Parse comma-separated SQL values with string awareness.\n")
            f.write("     */\n")
            f.write("    private function parseSQLValues(string $str): array\n")
            f.write("    {\n")
            f.write("        $result = [];\n")
            f.write("        $current = '';\n")
            f.write("        $inString = false;\n")
            f.write("        $quoteChar = '';\n")
            f.write("        $escaped = false;\n\n")
            f.write("        for ($i = 0; $i < strlen($str); $i++) {\n")
            f.write("            $char = $str[$i];\n")
            f.write("            if ($escaped) {\n")
            f.write("                $current .= $char;\n")
            f.write("                $escaped = false;\n")
            f.write("                continue;\n")
            f.write("            }\n")
            f.write("            if ($char === '\\\\') {\n")
            f.write("                $current .= $char;\n")
            f.write("                $escaped = true;\n")
            f.write("                continue;\n")
            f.write("            }\n")
            f.write("            if (($char === \"'\" || $char === '\"') && !$inString) {\n")
            f.write("                $inString = true;\n")
            f.write("                $quoteChar = $char;\n")
            f.write("                $current .= $char;\n")
            f.write("            } elseif ($inString && $char === $quoteChar) {\n")
            f.write("                $inString = false;\n")
            f.write("                $current .= $char;\n")
            f.write("            } else {\n")
            f.write("                $current .= $char;\n")
            f.write("            }\n")
            f.write("            if (!$inString && $char === ',') {\n")
            f.write("                $result[] = trim($current);\n")
            f.write("                $current = '';\n")
            f.write("            }\n")
            f.write("        }\n")
            f.write("        if ($current !== '') {\n")
            f.write("            $result[] = trim($current);\n")
            f.write("        }\n")
            f.write("        return $result;\n")
            f.write("    }\n\n")
            
            f.write("    /** Convert raw SQL value to PHP-appropriate format */\n")
            f.write("    private function normalizeValue(string $val)\n")
            f.write("    {\n")
            f.write("        $v = trim($v);\n")
            f.write("        if ($v === 'NULL' || $v === \"''\" || $v === '\"\"') return null;\n")
            f.write("        if (is_numeric($v)) return $v + 0; // cast to int/float\n")
            f.write("        // Strip quotes\n")
            f.write("        if ((str_starts_with($v, \"'\") && str_ends_with($v, \"'\"))\n")
            f.write("            || (str_starts_with($v, '\"') && str_ends_with($v, '\"'))) {\n")
            f.write("            $inner = substr($v, 1, -1);\n")
            f.write("            $inner = str_replace([\"\\\\'\", '\\\\\"', '\\\\\\\\'], [\"'\", '\"', '\\\\'], $inner);\n")
            f.write("            return $inner;\n")
            f.write("        }\n")
            f.write("        return $v;\n")
            f.write("    }\n")
            
            f.write("}\n")

        return filepath


def main():
    """CLI entry point."""
    import argparse
    
    parser = argparse.ArgumentParser(description='Generate Laravel seeders from SQL dump')
    parser.add_argument('--sql', default='ofijancom_meeas.sql', help='Path to SQL dump file')
    parser.add_argument('--output', default='database/seeders/generated', help='Output directory')
    parser.add_argument('--chunk-size', type=int, default=500, help='Rows per INSERT batch')
    parser.add_argument('--dry-run', action='store_true', help='Scan only, no file generation')
    parser.add_argument('--export-mappings', help='Export detected column mappings as JSON')
    
    args = parser.parse_args()
    
    sql_path = Path(args.sql)
    if not sql_path.exists():
        print(f"ERROR: SQL file not found: {sql_path}")
        sys.exit(1)

    print(f"Parsing: {sql_path} (chunk_size={args.chunk_size})")
    parser_stream = SqlChunkParser(sql_path, chunk_size=args.chunk_size)

    # First pass: discover tables
    table_info = defaultdict(lambda: {'columns': set(), 'rows': 0})
    
    print("\nDiscovering tables...")
    for table_name, columns, rows in parser_stream.stream_table_chunks():
        table_info[table_name]['columns'].update(columns)
        table_info[table_name]['rows'] += len(rows)

    print(f"\nFound {len(table_info)} tables:")
    for tname, info in sorted(table_info.items()):
        cols = sorted(info['columns'])
        print(f"  {tname}: {info['rows']} rows | columns: {', '.join(cols)}")

    if args.dry_run:
        print("\n(DRY RUN - no files generated)")
        sys.exit(0)

    # Generate seeders
    writer = PhpSeederWriter(args.output)
    
    print(f"\nGenerating seeders in {args.output}...")
    
    # Reset parser for second pass
    parser_stream2 = SqlChunkParser(sql_path, chunk_size=args.chunk_size)
    
    for table_name, columns, rows in parser_stream2.stream_table_chunks():
        mapping = KNOWN_MAPPINGS.get(table_name)
        if not mapping:
            # Create generic mapping
            mapping = ColumnMapping(
                table_name=table_name,
                column_map={},
                batch_size=args.chunk_size,
            )
        
        # Use first chunk to generate the file structure
        # (In practice, each chunk would be processed by the generated seeder)
        writer.write_model_seeder(table_name, sorted(columns), mapping, rows)

    print("\n✓ Done!")
    
    # Next steps
    print("""
Next steps:
1. Review generated seeders in database/seeders/generated/
2. Require them in DatabaseSeeder.php:
   $this->call([
       \\Database\\Seeders\\Generated\\SqlExamsSeeder::class,
       ...
   ]);
3. Run: php artisan db:seed --class=DatabaseSeeder
4. If errors occur, check column mappings in KNOWN_MAPPINGS
    """)


if __name__ == "__main__":
    main()
