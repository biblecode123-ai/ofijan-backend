#!/usr/bin/env python3
"""
Streaming SQL-to-Seeder Migration Tool
Converts massive SQL dumps to Laravel seeders without loading into RAM.
Supports column remapping, chunked inserts, and Eloquent model assignment.
"""

import re
import sys
from pathlib import Path
from typing import Dict, List, Tuple, Generator, Optional
from dataclasses import dataclass, field
from collections import defaultdict
from enum import Enum


class OutputMode(Enum):
    ELOQUENT = "eloquent"   # Uses Model::insert()
    DB_RAW = "db_raw"       # Uses DB::table()->insert()
    BASE_SEEDER = "base"    # Extends SqlBaseSeeder (streams SQL directly)


@dataclass
class TableSchema:
    """Discovered table schema from SQL dump."""
    name: str
    columns: List[str]
    row_count: int = 0
    sample_row: Optional[List[str]] = None
    
    def primary_key_column(self) -> str:
        return self.columns[0] if self.columns else 'id'


@dataclass
class TableConfig:
    """Configuration for how to generate seeder for a table."""
    schema: TableSchema
    model_class: Optional[str] = None
    mode: OutputMode = OutputMode.DB_RAW
    batch_size: int = 500
    column_map: Dict[str, str] = field(default_factory=dict)   # old -> new
    defaults: Dict[str, str] = field(default_factory=dict)     # column -> default value
    extra_columns: Dict[str, str] = field(default_factory=dict)  # new columns to add
    skip_columns: List[str] = field(default_factory=list)     # columns to ignore
    after_transform: Optional[str] = None  # PHP code to run on $data array


# ── Column mapping rules ──────────────────────────────────────────────────

def build_configs_from_schema(schemas: Dict[str, TableSchema]) -> Dict[str, TableConfig]:
    """Convert discovered schemas into generation configs."""
    configs = {}

    # Base config (DB::table raw insert)
    for tname, schema in schemas.items():
        configs[tname] = TableConfig(
            schema=schema,
            mode=OutputMode.DB_RAW,
            batch_size=1000 if schema.row_count > 10000 else 500,
        )

    # Override with known mappings
    overrides: Dict[str, dict] = {
        'exams': {
            'model_class': 'Exam',
            'mode': OutputMode.ELOQUENT,
            'column_map': {'exam_name': 'exam_title'},
            'defaults': {'status': 'true', 'is_active': 'true'},
            'extra_columns': {
                'is_premium': 'true',
                'category_id': '1',
            },
            'batch_size': 500,
        },
        'questions': {
            'model_class': 'Question',
            'mode': OutputMode.ELOQUENT,
            'column_map': {},
            'defaults': {'approved': 'true', 'order_number': '0'},
            'skip_columns': ['reference_id'],  # Will be handled separately
            'batch_size': 500,
        },
        'questions_options': {
            'model_class': 'QuestionOption',
            'mode': OutputMode.ELOQUENT,
            'column_map': {'option': 'option_text'},
            'batch_size': 1000,
        },
        'topics': {
            'model_class': 'Topic',
            'mode': OutputMode.ELOQUENT,
            'column_map': {'title': 'topic_name'},
            'defaults': {'is_active': 'true'},
            'batch_size': 1000,
        },
        'tags': {
            'model_class': 'Tag',
            'mode': OutputMode.ELOQUENT,
            'column_map': {'title': 'name'},
            'batch_size': 500,
        },
        'departments': {
            'model_class': 'Department',
            'mode': OutputMode.ELOQUENT,
            'column_map': {'title': 'name'},
            'batch_size': 200,
        },
        'colleges': {
            'model_class': 'College',
            'mode': OutputMode.ELOQUENT,
            'column_map': {'abrevation': 'abbreviation'},
            'batch_size': 100,
        },
        'blogs': {
            'model_class': 'Post',
            'mode': OutputMode.DB_RAW,
            'column_map': {
                'title': 'title',
                'body': 'content',
                'image': 'featured_image',
                'author': 'author_id',
                'categories': 'categories',
                'tags': 'tags',
            },
            'extra_columns': {
                'status': "'published'",
                'slug': "Str::slug($row['title'] ?? 'untitled')",
            },
            'batch_size': 200,
        },
        'comments': {
            'model_class': 'PostComment',
            'mode': OutputMode.ELOQUENT,
            'column_map': {
                'content': 'content',
                'context_id': 'post_id',
                'context_type': 'context_type',
                'user_id': 'user_id',
                'parent_id': 'parent_id',
            },
            'batch_size': 500,
        },
        'users': {
            'model_class': 'User',
            'mode': OutputMode.ELOQUENT,
            'column_map': {
                'fname': 'first_name',
                'lname': 'last_name',
                'dept_id': 'department_id',
            },
            'batch_size': 1000,
        },
    }

    for tname, override in overrides.items():
        if tname in configs:
            cfg = configs[tname]
            for k, v in override.items():
                if k == 'schema':
                    continue
                setattr(cfg, k, v)

    return configs


class SqlStreamExtractor:
    """Memory-efficient streaming SQL value extractor."""

    def __init__(self, sql_path: str):
        self.sql_path = Path(sql_path)
        self.insert_re = re.compile(
            r'INSERT INTO\s+[`"]?(\w+)[`"]?\s*\(([^)]+)\)\s*VALUES\s*(.*)',
            re.IGNORECASE | re.DOTALL
        )

    def iter_table_chunks(self, chunk_size: int = 500) -> Generator[Tuple[str, List[str], List[List[str]]], None, None]:
        """
        Stream INSERT chunks. Yields (table, columns, value_rows).
        """
        with self.sql_path.open('r', encoding='utf-8', errors='replace') as f:
            buffer = ""
            for raw_line in f:
                line = raw_line.strip()
                if not line or line.startswith('--') or line.startswith('/*') or \
                   line.startswith('SET ') or line.startswith('CREATE ') or line.startswith('ALTER ') or \
                   line.startswith('COMMIT') or line.startswith('START') or line.startswith('ROLLBACK'):
                    continue

                buffer += " " + line if buffer else line

                # Check if we have a complete INSERT (ends with ;)
                if ';' in buffer:
                    # Might be multiple INSERTs in buffer; split on INSERT boundaries
                    insert_positions = [m.start() for m in re.finditer(r'INSERT INTO', buffer, re.IGNORECASE)]
                    
                    for i, pos in enumerate(insert_positions):
                        start = pos
                        end = insert_positions[i + 1] if i + 1 < len(insert_positions) else len(buffer)
                        segment = buffer[start:end].strip()
                        
                        match = self.insert_re.match(segment)
                        if match:
                            table = match.group(1)
                            cols = [c.strip().strip('`"') for c in match.group(2).split(',')]
                            vals_block = match.group(3).rstrip(';').strip()
                            
                            # Parse rows from this VALUES block
                            for chunk in self._parse_values_in_chunks(vals_block, chunk_size):
                                yield table, cols, chunk
                    
                    # Remove processed parts from buffer
                    last_semicolon = buffer.rfind(';')
                    if last_semicolon != -1:
                        buffer = buffer[last_semicolon + 1:]

    def _parse_values_in_chunks(self, values_str: str, chunk_size: int) -> Generator[List[List[str]], None, None]:
        """
        Parse SQL VALUES(...) into lists of row value lists.
        Handles nested parens and escaped strings.
        """
        rows = self._tokenize_values(values_str)
        for i in range(0, len(rows), chunk_size):
            yield rows[i:i + chunk_size]

    def _tokenize_values(self, values_str: str) -> List[List[str]]:
        """
        Core parser: splits '(val1, val2), (val3, val4)' into [[val1,val2], [val3,val4]].
        """
        rows = []
        current = []
        depth = 0
        in_str = False
        str_char = None
        i = 0

        while i < len(values_str):
            ch = values_str[i]

            # Escape handling
            if in_str and ch == '\\' and i + 1 < len(values_str):
                current.append(values_str[i:i+2])
                i += 2
                continue

            if in_str:
                if ch == str_char:
                    in_str = False
                current.append(ch)
            else:
                if ch in ('"', "'"):
                    in_str = True
                    str_char = ch
                    current.append(ch)
                elif ch == '(':
                    depth += 1
                    current.append(ch)
                elif ch == ')':
                    depth -= 1
                    if depth == 0:
                        # Row boundary
                        row_str = ''.join(current).strip()
                        if row_str.startswith('(') and row_str.endswith(')'):
                            inner = row_str[1:-1]
                            row_vals = self._split_row(inner)
                            rows.append(row_vals)
                        current = []
                        # Skip next comma/space
                        i += 1
                        while i < len(values_str) and values_str[i] in (' ', '\t', '\n', ','):
                            i += 1
                        continue
                    else:
                        current.append(ch)
                elif ch == ',' and depth == 0:
                    pass  # between-row separator
                else:
                    current.append(ch)
            i += 1

        return rows

    def _split_row(self, row_str: str) -> List[str]:
        """Split comma-separated values respecting string context."""
        vals = []
        cur = []
        in_str = False
        str_char = None
        depth = 0
        i = 0

        while i < len(row_str):
            ch = row_str[i]

            if in_str:
                if ch == '\\' and i + 1 < len(row_str):
                    cur.append(row_str[i:i+2])
                    i += 2
                    continue
                if ch == str_char:
                    in_str = False
                cur.append(ch)
            else:
                if ch in ('"', "'"):
                    in_str = True
                    str_char = ch
                    cur.append(ch)
                elif ch == '(':
                    depth += 1
                    cur.append(ch)
                elif ch == ')':
                    depth -= 1
                    cur.append(ch)
                elif ch == ',' and depth == 0:
                    vals.append(''.join(cur).strip())
                    cur = []
                else:
                    cur.append(ch)
            i += 1

        if cur:
            vals.append(''.join(cur).strip())
        return vals


class SeederFileWriter:
    """Generates PHP seeder files."""

    def __init__(self, output_dir: str):
        self.output_dir = Path(output_dir)
        self.output_dir.mkdir(parents=True, exist_ok=True)

    @staticmethod
    def _studly(name: str) -> str:
        return ''.join(p.capitalize() for p in name.replace('-', '_').split('_'))

    @staticmethod
    def _camel(name: str) -> str:
        parts = name.split('_')
        return parts[0] + ''.join(p.capitalize() for p in parts[1:])

    def write_eloquent_seeder(self, table_name: str, config: TableConfig) -> Path:
        """
        Write a seeder that uses Eloquent model's chunked insert.
        """
        class_name = f"Sql{table_name.capitalize()}Seeder"
        model_name = config.model_class or self._studly(table_name)
        filepath = self.output_dir / f"{class_name}.php"

        mapped_cols = [config.column_map.get(c, c) for c in config.schema.columns 
                       if c not in config.skip_columns]
        
        with filepath.open('w', encoding='utf-8') as f:
            f.write("<?php\n\n")
            f.write(f"namespace Database\\Seeders;\n\n")
            f.write(f"use App\\Models\\{model_name};\n")
            f.write(f"use Illuminate\\Database\\Seeder;\n")
            f.write(f"use Illuminate\\Support\\Facades\\DB;\n")
            f.write(f"use Carbon\\Carbon;\n\n")
            
            f.write(f"/**\n")
            f.write(f" * Auto-generated seeder for `{table_name}`\n")
            f.write(f" * Source: ofijancom_meeas.sql\n")
            f.write(f" * Total records: {config.schema.row_count:,}\n")
            f.write(f" * Batch size: {config.batch_size}\n")
            f.write(f" */\n")
            f.write(f"class {class_name} extends Seeder\n")
            f.write("{\n")
            f.write("    public function run(): void\n")
            f.write("    {\n")
            
            # Streaming approach
            f.write(f"        $sqlPath = database_path('sql_splits/ofijancom_meeas.sql');\n")
            f.write(f"        if (!file_exists($sqlPath)) {{\n")
            f.write(f"            $this->command->error('SQL file not found: ' . $sqlPath);\n")
            f.write(f"            return;\n")
            f.write(f"        }}\n\n")
            
            f.write(f"        $handle = fopen($sqlPath, 'r');\n")
            f.write(f"        if (!$handle) {{\n")
            f.write(f"            $this->command->error('Cannot open SQL file');\n")
            f.write(f"            return;\n")
            f.write(f"        }}\n\n")
            
            f.write(f"        $columns = {json.dumps(mapped_cols)};\n")
            f.write(f"        $table = '{table_name}';\n")
            f.write(f"        $batch = [];\n")
            f.write(f"        $total = 0;\n")
            f.write(f"        $buffer = '';\n\n")
            
            f.write(f"        while (($line = fgets($handle)) !== false) {{\n")
            f.write(f"            $line = trim($line);\n")
            f.write(f"            if (empty($line) || str_starts_with($line, '--') || str_starts_with($line, '/*')) {{\n")
            f.write(f"                continue;\n")
            f.write(f"            }}\n\n")
            
            f.write(f"            // Accumulate INSERT statement\n")
            f.write(f"            $buffer .= ($buffer ? ' ' : '') . $line;\n\n")
            
            f.write(f"            // Check if INSERT complete (ends with ;)\n")
            f.write(f"            if (str_ends_with($buffer, ';')) {{\n")
            f.write(f"                $buffer = rtrim($buffer, ';');\n")
            f.write(f"                if (preg_match('/^INSERT INTO [^()]+\\((.*?)\\) VALUES/i', $buffer, $m)) {{\n")
            f.write(f"                    $sqlCols = array_map(fn($c) => trim($c, '`\" '), explode(',', $m[1]));\n")
            f.write(f"                    $valuesPart = trim(substr($buffer, strpos($buffer, 'VALUES') + 6));\n")
            f.write(f"                    $rows = $this->parseSqlValues($valuesPart, $sqlCols, $columns);\n")
            f.write(f"                    foreach ($rows as $row) {{\n")
            # Apply extra/default values
            if config.defaults:
                for col, val in config.defaults.items():
                    f.write(f"                        if (!array_key_exists('{col}', $row)) $row['{col}'] = {val};\n")
            if config.extra_columns:
                for col, val in config.extra_columns.items():
                    f.write(f"                        $row['{col}'] = {val};\n")
            f.write(f"                        $batch[] = $row;\n")
            f.write(f"                        $total++;\n")
            f.write(f"                        if (count($batch) >= {config.batch_size}) {{\n")
            f.write(f"                            DB::table($table)->insert($batch);\n")
            f.write(f"                            $batch = [];\n")
            f.write(f"                        }}\n")
            f.write(f"                    }}\n")
            f.write(f"                }}\n")
            f.write(f"                $buffer = '';\n")
            f.write(f"            }}\n")
            f.write(f"        }}\n\n")
            
            f.write(f"        fclose($handle);\n\n")
            f.write(f"        if (!empty($batch)) {{\n")
            f.write(f"            DB::table($table)->insert($batch);\n")
            f.write(f"        }}\n\n")
            
            f.write(f"        $this->command->info(\"Seeded {{$total}} rows into {{$table}}\");\n")
            f.write("    }\n\n")
            
            # Helper: parseSqlValues
            f.write("    /**\n")
            f.write("     * Parse SQL values string into array of associative rows.\n")
            f.write("     */\n")
            f.write("    private function parseSqlValues(string $valuesStr, array $sqlCols, array $modelCols): array\n")
            f.write("    {\n")
            f.write("        $rows = [];\n")
            f.write("        $current = '';\n")
            f.write("        $depth = 0;\n")
            f.write("        $inString = false;\n")
            f.write("        $quoteChar = '';\n\n")
            f.write("        $len = strlen($valuesStr);\n")
            f.write("        for ($i = 0; $i < $len; $i++) {\n")
            f.write("            $ch = $valuesStr[$i];\n")
            f.write("            if ($inString) {\n")
            f.write("                if ($ch === '\\\\' && $i + 1 < $len) {\n")
            f.write("                    $current .= $valuesStr[$i+1];\n")
            f.write("                    $i++;\n")
            f.write("                } elseif ($ch === $quoteChar) {\n")
            f.write("                    $inString = false;\n")
            f.write("                } else {\n")
            f.write("                    $current .= $ch;\n")
            f.write("                }\n")
            f.write("            } else {\n")
            f.write("                if ($ch === '(') {\n")
            f.write("                    $depth++;\n")
            f.write("                    $current .= $ch;\n")
            f.write("                } elseif ($ch === ')') {\n")
            f.write("                    $depth--;\n")
            f.write("                    if ($depth === 0) {\n")
            f.write("                        // Complete row\n")
            f.write("                        $rowStr = trim($current);\n")
            f.write("                        if ($rowStr !== '') {\n")
            f.write("                            $vals = $this->splitRowValues($rowStr);\n")
            f.write("                            if (count($vals) === count($sqlCols)) {\n")
            f.write("                                $assoc = array_combine($modelCols, $vals);\n")
            f.write("                                $rows[] = $assoc;\n")
            f.write("                            }\n")
            f.write("                        }\n")
            f.write("                        $current = '';\n")
            f.write("                    } else {\n")
            f.write("                        $current .= $ch;\n")
            f.write("                    }\n")
            f.write("                } elseif ($ch === ',' && $depth === 0) {\n")
            f.write("                    // Skip row separator\n")
            f.write("                } elseif ($ch === ',' || $ch === ' ') {\n")
            f.write("                    $current .= $ch;\n")
            f.write("                } else {\n")
            f.write("                    $current .= $ch;\n")
            f.write("                }\n")
            f.write("            }\n")
            f.write("        }\n")
            f.write("        return $rows;\n")
            f.write("    }\n\n")
            
            f.write("    /** Split comma-separated row respecting strings */\n")
            f.write("    private function splitRowValues(string $row): array\n")
            f.write("    {\n")
            f.write("        $vals = [];\n")
            f.write("        $cur = '';\n")
            f.write("        $inStr = false;\n")
            f.write("        $qc = '';\n\n")
            f.write("        $len = strlen($row);\n")
            f.write("        for ($i = 0; $i < $len; $i++) {\n")
            f.write("            $c = $row[$i];\n")
            f.write("            if ($inStr) {\n")
            f.write("                if ($c === '\\\\' && $i+1 < $len) {\n")
            f.write("                    $cur .= $row[$i+1];\n")
            f.write("                    $i++;\n")
            f.write("                } elseif ($c === $qc) {\n")
            f.write("                    $inStr = false;\n")
            f.write("                } else {\n")
            f.write("                    $cur .= $c;\n")
            f.write("                }\n")
            f.write("            } else {\n")
            f.write("                if ($c === ',' ) {\n")
            f.write("                    $vals[] = trim($cur);\n")
            f.write("                    $cur = '';\n")
            f.write("                } else {\n")
            f.write("                    if ($c === \"'\" || $c === '\"') $inStr = true; $qc = $c;\n")
            f.write("                    $cur .= $c;\n")
            f.write("                }\n")
            f.write("            }\n")
            f.write("        }\n")
            f.write("        if ($cur !== '') $vals[] = trim($cur);\n")
            f.write("        return $vals;\n")
            f.write("    }\n")
            
            f.write("}\n")

        return filepath


def discover_schema(extractor: SqlStreamExtractor, chunk_size: int) -> Dict[str, TableSchema]:
    """First pass: discover all tables and columns."""
    schemas: Dict[str, TableSchema] = {}
    for table, columns, rows in extractor.iter_table_chunks(chunk_size):
        if table not in schemas:
            schemas[table] = TableSchema(name=table, columns=columns)
        schemas[table].row_count += len(rows)
        if not schemas[table].sample_row and rows:
            schemas[table].sample_row = rows[0]
    return schemas


def main():
    import argparse
    
    args = argparse.ArgumentParser(description='Stream SQL dump to Laravel seeders')
    args.add_argument('--sql', default='ofijancom_meeas.sql', help='Path to .sql dump')
    args.add_argument('--out', default='database/seeders/generated', help='Output directory')
    args.add_argument('--batch', type=int, default=500, help='Rows per INSERT batch')
    args.add_argument('--list-only', action='store_true', help='Only list tables, no generation')
    args.add_argument('--export-config', help='Export discovered config as JSON')
    parsed = args.parse_args()

    sql_file = Path(parsed.sql)
    if not sql_file.exists():
        print(f"ERROR: {sql_file} not found")
        sys.exit(1)

    print(f"Scanning: {sql_file}")
    extractor = SqlStreamExtractor(str(sql_file))
    schemas = discover_schema(extractor, parsed.batch)

    print(f"\nDiscovered {len(schemas)} tables:")
    for name, schema in sorted(schemas.items()):
        print(f"  {name:40s} {schema.row_count:>8,} rows | {', '.join(schema.columns)}")

    if parsed.list_only:
        sys.exit(0)

    configs = build_configs_from_schema(schemas)

    if parsed.export_config:
        export = {
            tname: {
                'model': cfg.model_class,
                'mode': cfg.mode.value,
                'batch_size': cfg.batch_size,
                'column_map': cfg.column_map,
                'defaults': cfg.defaults,
                'extra': cfg.extra_columns,
                'skip': cfg.skip_columns,
            }
            for tname, cfg in configs.items()
        }
        Path(parsed.export_config).write_text(json.dumps(export, indent=2))
        print(f"\nExported config to {parsed.export_config}")

    writer = SeederFileWriter(parsed.out)
    
    print(f"\nGenerating seeders → {parsed.out}/")
    for tname, config in configs.items():
        if config.mode in (OutputMode.ELOQUENT, OutputMode.DB_RAW):
            path = writer.write_eloquent_seeder(tname, config)
        else:
            path = writer.write_base_seeder(tname, config)
        print(f"  {path.name}")

    print("\nDone! Review generated files, then add to DatabaseSeeder.php:")
    print("    $this->call([")
    for tname in sorted(configs.keys()):
        cls = f"Sql{tname.capitalize()}Seeder"
        print(f"        \\Database\\Seeders\\Generated\\{cls}::class,")
    print("    ]);")


if __name__ == "__main__":
    main()
