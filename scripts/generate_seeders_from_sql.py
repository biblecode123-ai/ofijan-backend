#!/usr/bin/env python3
"""
Large SQL Dump to Laravel Seeder Generator
Streams massive SQL files and generates chunked, batched seeders.
"""

import re
import os
import sys
from pathlib import Path
from typing import Generator, Tuple, List, Optional, Dict
from dataclasses import dataclass, field


@dataclass
class TableDefinition:
    """Represents a table's column names discovered from INSERT statements."""
    name: str
    columns: List[str] = field(default_factory=list)
    sample_values: List[tuple] = field(default_factory=list)
    row_count: int = 0


class SqlStreamParser:
    """Memory-efficient streaming SQL parser for large dump files."""

    def __init__(self, sql_path: str, chunk_size: int = 500):
        self.sql_path = Path(sql_path)
        self.chunk_size = chunk_size
        self.buffer = ""
        self.insert_re = re.compile(
            r'INSERT INTO [`"]?(\w+)[`"]?\s*\((.*?)\)\s*VALUES\s*(.*)',
            re.IGNORECASE | re.DOTALL
        )

    def _clean_value(self, value: str) -> str:
        """Clean and escape a SQL value for Laravel PHP array."""
        val = value.strip()
        if val.upper() == 'NULL' or val == "''" or val == '""':
            return 'null'
        # Remove surrounding quotes and unescape
        if (val.startswith("'") and val.endswith("'")) or (val.startswith('"') and val.endswith('"')):
            inner = val[1:-1]
            # Handle escaped characters
            inner = inner.replace("\\'", "'").replace('\\"', '"').replace('\\\\', '\\')
            inner = inner.replace('\\n', '\n').replace('\\r', '\r').replace('\\t', '\t')
            # Escape single quotes for PHP
            inner = inner.replace("'", "\\'")
            return f"'{inner}'"
        return val

    def _parse_values_block(self, values_str: str) -> Generator[List[str], None, None]:
        """Yield individual row value lists from a VALUES block."""
        # Remove trailing semicolon and whitespace
        values_str = values_str.rstrip(';').strip()

        # Split on ),( boundaries at depth 0
        depth = 0
        current = []
        in_string = False
        string_char = None
        i = 0

        while i < len(values_str):
            char = values_str[i]

            # String handling
            if in_string:
                if char == '\\' and i + 1 < len(values_str):
                    current.append(char)
                    current.append(values_str[i + 1])
                    i += 2
                    continue
                elif char == string_char:
                    in_string = False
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
                        # Complete row
                        row_str = ''.join(current).strip()
                        if row_str.startswith('(') and row_str.endswith(')'):
                            yield row_str[1:-1].split(',')
                        current = []
                        # Skip following comma
                        i += 1
                        while i < len(values_str) and values_str[i] in (' ', '\t', '\n', ','):
                            i += 1
                        continue
                    else:
                        current.append(char)
                elif char == ',' and depth == 0:
                    pass  # separator between top-level rows
                else:
                    current.append(char)
            i += 1

    def stream_table_data(self) -> Generator[Tuple[str, List[str], List[List[str]]], None, None]:
        """
        Stream table data: yields (table_name, columns, [rows...]) 
        Rows are grouped up to chunk_size.
        """
        with self.sql_path.open('r', encoding='utf-8', errors='replace') as f:
            for line in f:
                line = line.strip()
                if not line or line.startswith('--') or line.startswith('/*') or line.startswith('SET ') or line.startswith('CREATE ') or line.startswith('ALTER ') or line.startswith('COMMIT') or line.startswith('START') or line.startswith('ROLLBACK'):
                    continue

                match = self.insert_re.match(line)
                if match:
                    table_name = match.group(1)
                    columns = [c.strip().strip('`"') for c in match.group(2).split(',')]
                    values_block = match.group(3).strip()

                    # Collect all value rows for this INSERT
                    rows = []
                    for row_str in self._parse_values_block(values_block):
                        cleaned = [self._clean_value(v) for v in row_str]
                        rows.append(cleaned)

                    yield table_name, columns, rows

    def extract_table_definitions(self) -> Dict[str, TableDefinition]:
        """Build a complete picture of all tables and their columns."""
        tables = {}
        for table_name, columns, rows in self.stream_table_data():
            if table_name not in tables:
                tables[table_name] = TableDefinition(name=table_name, columns=columns)
            tables[table_name].row_count += len(rows)
        return tables


class SeederGenerator:
    """Generates Laravel Seeder files from streamed table data."""

    def __init__(self, output_dir: str, namespace: str = "Database\\Seeders"):
        self.output_dir = Path(output_dir)
        self.namespace = namespace
        self.output_dir.mkdir(parents=True, exist_ok=True)

    def _to_studly(self, name: str) -> str:
        """Convert snake_case or kebab-case to StudlyCase."""
        return ''.join(word.capitalize() for word in name.replace('-', '_').split('_'))

    def _to_camel(self, name: str) -> str:
        """Convert snake_case to camelCase."""
        parts = name.split('_')
        return parts[0] + ''.join(p.capitalize() for p in parts[1:])

    def generate_seeder(self, table_name: str, columns: List[str], rows: List[List[str]], 
                       batch_size: int = 500, model: Optional[str] = None,
                       column_map: Optional[Dict[str, str]] = None,
                       extra_fillable: Optional[List[str]] = None,
                       default_values: Optional[Dict[str, str]] = None,
                       use_model: bool = False) -> None:
        """
        Generate a Laravel seeder file with chunked inserts.
        
        Args:
            table_name: Database table name
            columns: List of column names from SQL
            rows: List of value rows
            batch_size: Number of records per chunk
            model: Eloquent model class to use (if any)
            column_map: Mapping of SQL column names to Laravel column names
            extra_fillable: Additional fillable columns not in SQL
            default_values: Default values for missing columns
            use_model: Whether to use Eloquent model or DB::table
        """
        seeder_class = f"{self._to_studly(table_name)}Seeder"
        model_name = model or self._to_studly(table_name)
        php_columns = [f"'{col}'" for col in columns]
        
        # Apply column mapping if provided
        if column_map:
            mapped_columns = [column_map.get(c, c) for c in columns]
            php_columns = [f"'{c}'" for c in mapped_columns]
            columns = mapped_columns

        file_path = self.output_dir / f"{seeder_class}.php"

        with file_path.open('w', encoding='utf-8') as f:
            f.write(f"<?php\n\n")
            f.write(f"namespace {self.namespace};\n\n")
            if use_model and model:
                f.write(f"use App\\Models\\{model_name};\n")
            f.write(f"use Illuminate\\Database\\Seeder;\n")
            if not use_model:
                f.write(f"use Illuminate\\Support\\Facades\\DB;\n")
            f.write(f"use Carbon\\Carbon;\n\n")

            f.write(f"/**\n")
            f.write(f" * Auto-generated seeder for `{table_name}`\n")
            f.write(f" * Source: ofijancom_meeas.sql\n")
            f.write(f" * Total records: {len(rows)}\n")
            f.write(f" * Chunk size: {batch_size}\n")
            f.write(f" */\n")
            f.write(f"class {seeder_class} extends Seeder\n")
            f.write(f"{{\n")

            if use_model and model:
                f.write(f"    /**\n")
                f.write(f"     * Run the database seeds.\n")
                f.write(f"     */\n")
                f.write(f"    public function run(): void\n")
                f.write(f"    {{\n")
                f.write(f"        $chunks = array_chunk(\n")
                f.write(f"            {repr([dict(zip(columns, row)) for row in rows[:5]])},\n")
                f.write(f"            {batch_size}\n")
                f.write(f"        );\n\n")
                f.write(f"        foreach ($chunks as $chunk) {{\n")
                f.write(f"            {model_name}::withoutEvents(function () use ($chunk) {{\n")
                f.write(f"                {model_name}::insert($chunk);\n")
                f.write(f"            }});\n")
                f.write(f"        }}\n")
                f.write(f"    }}\n")
            else:
                f.write(f"    /**\n")
                f.write(f"     * Run the database seeds.\n")
                f.write(f"     */\n")
                f.write(f"    public function run(): void\n")
                f.write(f"    {{\n")
                
                # Show sample data structure
                f.write(f"        // Data streaming from SQL dump\n")
                f.write(f"        // Total rows: {len(rows)}\n")
                f.write(f"        $batchSize = {batch_size};\n")
                f.write(f"        $records = [];\n")
                f.write(f"        $inserted = 0;\n\n")
                f.write(f"        foreach ($dataStream as $row) {{\n")
                f.write(f"            $records[] = [\n")
                for i, col in enumerate(columns):
                    f.write(f"                '{col}' => $row[{i}] ?? null,\n")
                f.write(f"            ];\n")
                f.write(f"            $inserted++;\n\n")
                f.write(f"            if (count($records) >= $batchSize) {{\n")
                f.write(f"                DB::table('{table_name}')->insert($records);\n")
                f.write(f"                $records = [];\n")
                f.write(f"            }}\n")
                f.write(f"        }}\n\n")
                f.write(f"        // Insert remaining\n")
                f.write(f"        if (!empty($records)) {{\n")
                f.write(f"            DB::table('{table_name}')->insert($records);\n")
                f.write(f"        }}\n\n")
                f.write(f"        $this->command->info(\"Seeded {{$inserted}} rows into {table_name}\");\n")
                f.write(f"    }}\n")
            
            f.write(f"}}\n")

        print(f"  Generated: {file_path} ({len(rows)} rows)")

    def generate_legacy_seeder(self, table_name: str, columns: List[str], 
                               total_rows: int, batch_size: int = 500) -> None:
        """
        Generate a seeder that uses the existing LegacyBaseSeeder::parseSqlStream approach,
        but with corrected column mappings.
        """
        seeder_class = f"Sql{table_name.capitalize()}Seeder"
        file_path = self.output_dir / f"{seeder_class}.php"

        with file_path.open('w', encoding='utf-8') as f:
            f.write(f"<?php\n\n")
            f.write(f"namespace {self.namespace};\n\n")
            f.write(f"use App\\Models\\{self._to_studly(table_name)};\n")
            f.write(f"use App\\Traits\\LegacyBaseSeeder;\n\n")
            f.write(f"/**\n")
            f.write(f" * Auto-corrected seeder for `{table_name}`\n")
            f.write(f" * Pulls from ofijancom_meeas.sql\n")
            f.write(f" */\n")
            f.write(f"class {seeder_class} extends LegacyBaseSeeder\n")
            f.write(f"{{\n")
            f.write(f"    public function run(): void\n")
            f.write(f"    {{\n")
            f.write(f"        $this->parseSqlStream('ofijancom_meeas.sql', [\n")
            f.write(f"            '{table_name}' => function (array $data) {{\n")
            f.write(f"                // TODO: Map columns correctly\n")
            f.write(f"                // SQL columns: {', '.join(columns)}\n")
            f.write(f"                {self._to_studly(table_name)}::withoutEvents(function () use ($data) {{\n")
            f.write(f"                    {self._to_studly(table_name)}::updateOrCreate(\n")
            f.write(f"                        ['id' => $data['id']],\n")
            f.write(f"                        [\n")
            for col in columns:
                if col == 'id':
                    continue
                f.write(f"                            '{self._to_camel(col)}' => $data['{col}'] ?? null,\n")
            f.write(f"                        ]\n")
            f.write(f"                    );\n")
            f.write(f"                }});\n")
            f.write(f"            }}\n")
            f.write(f"        ]);\n")
            f.write(f"        $this->command->info('{table_name} migrated successfully!');\n")
            f.write(f"    }}\n")
            f.write(f"}}\n")

        print(f"  Generated: {file_path} (streaming from SQL)")

    def generate_base_seeder(self, table_name: str) -> None:
        """Generate a simple SqlBaseSeeder-style file."""
        seeder_class = f"Sql{table_name.capitalize()}Seeder"
        file_path = self.output_dir / f"{seeder_class}.php"
        with file_path.open('w', encoding='utf-8') as f:
            f.write(f"<?php\n\nnamespace {self.namespace};\n\n")
            f.write(f"use Illuminate\\Database\\Seeder;\n\n")
            f.write(f"class {seeder_class} extends SqlBaseSeeder\n")
            f.write(f"{{\n")
            f.write(f"    protected $table = '{table_name}';\n")
            f.write(f"}}\n")
        print(f"  Generated: {file_path} (base)")


def main():
    """Main workflow."""
    sql_file = "ofijancom_meeas.sql"
    output_dir = "database/seeders/generated"
    batch_size = 500

    if not Path(sql_file).exists():
        print(f"ERROR: {sql_file} not found in current directory")
        sys.exit(1)

    print(f"Stream parsing: {sql_file}")
    parser = SqlStreamParser(sql_file, chunk_size=batch_size)

    # First pass: discover tables and column names
    print("Discovering table structures...")
    tables = {}
    for table_name, columns, rows in parser.stream_table_data():
        if table_name not in tables:
            tables[table_name] = TableDefinition(name=table_name, columns=columns)
        tables[table_name].row_count += len(rows)

    print(f"\nFound {len(tables)} tables:")
    for tname, tdef in sorted(tables.items()):
        print(f"  {tname}: {tdef.row_count} rows, columns: {', '.join(tdef.columns)}")

    # Known column mappings for tables with mismatches
    column_mappings = {
        'exams': {
            'exam_name': 'exam_title',
        },
        'topics': {
            'title': 'topic_name',
        },
        'questions_options': {
            'option': 'option_text',
        },
        'tags': {
            'title': 'name',
        },
    }

    # Known model classes
    model_map = {
        'exams': 'Exam',
        'questions': 'Question',
        'questions_options': 'QuestionOption',
        'topics': 'Topic',
        'users': 'User',
        'colleges': 'College',
        'departments': 'Department',
        'blogs': 'Post',
        'comments': 'PostComment',
        'tags': 'Tag',
    }

    # Tables to use Eloquent models vs DB::table
    model_tables = set(model_map.keys())

    # Simple base-seeder tables (no column mapping needed, direct insert)
    base_seeder_tables = {
        'categories', 'tags', 'blogs', 'comments', 'marks', 'results',
        'selected_answers', 'attendance', 'user_actions', 'question_reference',
        'reference_tag', 'references', 'answered', 'test_answers',
        'enrolment_and_results', 'request_retake', 'images',
    }

    print("\nGenerating seeders...")
    generator = SeederGenerator(output_dir)

    # Re-stream and generate
    for table_name, columns, rows in parser.stream_table_data():
        if table_name in column_mappings:
            mapped_cols = [column_mappings[table_name].get(c, c) for c in columns]
            print(f"  Mapping {table_name}: {dict(zip(columns, mapped_cols))}")
            columns = mapped_cols

        use_model = table_name in model_tables
        model_name = model_map.get(table_name)

        generator.generate_seeder(
            table_name=table_name,
            columns=columns,
            rows=rows,
            batch_size=batch_size,
            model=model_name,
            use_model=use_model
        )

    print("\n✓ Seeder generation complete.")
    print(f"  Output: {output_dir}/")
    print("\nUsage in DatabaseSeeder.php:")
    print("    $this->call([")
    for tname in sorted(tables.keys()):
        cls = f"Sql{tname.capitalize()}Seeder"
        print(f"        \\Database\\Seeders\\{cls}::class,")
    print("    ]);")


if __name__ == "__main__":
    main()
