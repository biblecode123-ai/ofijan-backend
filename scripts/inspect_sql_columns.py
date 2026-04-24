#!/usr/bin/env python3
"""
SQL Column Inspector - Preview and validate column mappings
before generating seeders. Shows mismatches between old SQL and new schema.
"""

import re
import json
from pathlib import Path
from collections import defaultdict
from typing import Dict, List, Tuple, Set


def extract_table_columns(sql_path: str) -> Dict[str, Set[str]]:
    """
    First pass: extract unique column names per table from INSERT statements.
    Handles multi-line INSERTs and backtick-quoted identifiers.
    """
    insert_re = re.compile(
        r'INSERT INTO\s+[`"]?(\w+)[`"]?\s*\(([^)]+)\)\s*VALUES',
        re.IGNORECASE
    )
    
    tables = defaultdict(set)
    buffer = ""
    
    with open(sql_path, 'r', encoding='utf-8', errors='replace') as f:
        for raw_line in f:
            line = raw_line.strip()
            
            # Skip non-data lines
            if not line or line.startswith('--') or line.startswith('/*') or \
               line.startswith(('SET ', 'CREATE ', 'ALTER ', 'COMMIT', 'START', 'ROLLBACK')):
                continue
                
            buffer += " " + line if buffer else line
            
            # Try to parse when we see a semicolon
            if ';' in buffer:
                # Pull out all INSERT statements in buffer
                inserts = re.findall(r'INSERT INTO\s+[`"]?\w+[`"]?\s*\([^;]+?\)\s*VALUES\s*[^;]+;?', buffer, re.IGNORECASE)
                
                for ins in inserts:
                    match = insert_re.search(ins)
                    if match:
                        table = match.group(1)
                        cols = [c.strip().strip('`"').lower() for c in match.group(2).split(',')]
                        tables[table].update(cols)
                
                # Clear buffer up to last semicolon
                last_sc = buffer.rfind(';')
                if last_sc != -1:
                    buffer = buffer[last_sc + 1:]
    
    return {t: sorted(cols) for t, cols in tables.items()}


def get_laravel_schema() -> Dict[str, Set[str]]:
    """
    Extract column names from Laravel model files and migrations.
    Looks at app/Models/*.php fillable arrays and migration column definitions.
    """
    laravel_cols: Dict[str, Set[str]] = defaultdict(set)
    
    # Scan models
    models_dir = Path('app/Models')
    if models_dir.exists():
        for model_file in models_dir.glob('*.php'):
            content = model_file.read_text(encoding='utf-8')
            # Extract fillable array
            fillable_match = re.search(r'\$fillable\s*=\s*\[(.*?)\]', content, re.DOTALL)
            if fillable_match:
                fillable_str = fillable_match.group(1)
                cols = re.findall(r"'([^']+)'", fillable_str)
                table_name = model_file.stem
                laravel_cols[table_name].update(cols)
                # Also check casts (they imply column existence)
    
    # Scan migrations for column definitions
    migrations_dir = Path('database/migrations')
    if migrations_dir.exists():
        for mig_file in migrations_dir.glob('*.php'):
            content = mig_file.read_text(encoding='utf-8')
            # Find $table->column() calls
            column_calls = re.findall(r"\$table->(\w+)\s*\(([^)]*)\)", content)
            table_match = re.search(r'create\([\'"](\w+)[\'"]', content)
            if table_match:
                table = table_match.group(1)
                for method, args in column_calls:
                    col_name = args.split(',')[0].strip().strip('"\'')
                    laravel_cols[table].add(col_name)
    
    return {t: sorted(cols) for t, cols in laravel_cols.items()}


def compare_schemas(sql_cols: Dict[str, Set[str]], laravel_cols: Dict[str, Set[str]]) -> List[Tuple[str, List[str], List[str]]]:
    """
    Find mismatches between SQL and Laravel schemas.
    Returns list of (table, missing_in_laravel, extra_in_laravel).
    """
    mismatches = []
    
    for table in set(sql_cols.keys()) | set(laravel_cols.keys()):
        sql_set = sql_cols.get(table, set())
        lar_set = laravel_cols.get(table, set())
        
        missing = sorted(sql_set - lar_set)
        extra = sorted(lar_set - sql_set)
        
        if missing or extra:
            mismatches.append((table, missing, extra))
    
    return mismatches


def main():
    import argparse
    
    parser = argparse.ArgumentParser(description='Inspect SQL table columns and compare with Laravel schema')
    parser.add_argument('--sql', default='ofijancom_meeas.sql', help='SQL dump path')
    parser.add_argument('--json', action='store_true', help='Output JSON report')
    parser.add_argument('--mapping', help='Export column mapping suggestions to JSON file')
    parser.add_argument('--suggest', action='store_true', help='Suggest column mappings based on name similarity')
    args = parser.parse_args()

    sql_path = Path(args.sql)
    if not sql_path.exists():
        print(f"ERROR: {sql_path} not found")
        return

    print(f"Scanning: {sql_path}")
    sql_columns = extract_table_columns(str(sql_path))
    print(f"Found {len(sql_columns)} tables in SQL dump.\n")
    
    laravel_columns = get_laravel_schema()
    mismatches = compare_schemas(sql_columns, laravel_columns)
    
    # Print report
    print("=" * 80)
    print("SCHEMA COMPARISON REPORT")
    print("=" * 80)
    
    for table, missing, extra in mismatches:
        print(f"\n📋 {table}")
        if missing:
            print(f"  ❌ Missing in Laravel (needs mapping/model field):")
            for col in missing:
                print(f"     - {col}")
        if extra:
            print(f"  ⚠️  Extra in Laravel (not in SQL dump):")
            for col in extra:
                print(f"     + {col}")
        if not missing and not extra:
            print(f"  ✅ Perfect match")
    
    # Summary
    perfect = sum(1 for _, m, e in mismatches if not m and not e)
    print(f"\n\nSummary: {perfect} tables match perfectly, {len(mismatches) - perfect} have mismatches")
    
    if args.suggest:
        print("\n\nCOLUMN MAPPING SUGGESTIONS")
        print("-" * 40)
        for table, missing, _ in mismatches:
            if missing:
                suggestions = {}
                for old_col in missing:
                    # Find best match in Laravel columns
                    best = None
                    best_score = 0
                    for lar_col in laravel_columns.get(table, []):
                        # Simple similarity: substring or snake/camel case equivalence
                        old_norm = old_col.lower().replace('_', '')
                        lar_norm = lar_col.lower().replace('_', '')
                        if old_norm in lar_norm or lar_norm in old_norm:
                            score = len(set(old_norm) & set(lar_norm))
                            if score > best_score:
                                best_score = score
                                best = lar_col
                    if best:
                        suggestions[old_col] = best
                if suggestions:
                    print(f"{table}: {json.dumps(suggestions)}")
    
    if args.json:
        report = {
            'sql_tables': {t: sorted(list(cols)) for t, cols in sql_columns.items()},
            'laravel_tables': {t: sorted(list(cols)) for t, cols in laravel_columns.items()},
            'mismatches': [
                {'table': t, 'missing_in_laravel': m, 'extra_in_laravel': e}
                for t, m, e in mismatches
            ]
        }
        print(json.dumps(report, indent=2))
    
    if args.mapping:
        mapping = {}
        for table, missing, extra in mismatches:
            if missing:
                mapping[table] = {}
                for old in missing:
                    # Smart guess
                    new = old
                    # common renames
                    renames = {
                        'exam_name': 'exam_title',
                        'title': 'topic_name',
                        'option': 'option_text',
                        'fname': 'first_name',
                        'lname': 'last_name',
                        'abrevation': 'abbreviation',
                        'body': 'content',
                    }
                    mapping[table][old] = renames.get(old, old)
        
        Path(args.mapping).write_text(json.dumps(mapping, indent=2))
        print(f"\nMapping template written to {args.mapping}")
        print("Edit this file and pass it to the generator script.")


if __name__ == '__main__':
    main()
