# SQL-to-Laravel Seeder Migration Toolkit

Robust Python scripts for converting massive SQL dumps (200MB+) into memory-efficient, chunked Laravel seeders. Handles column remapping, batched inserts, and streaming parsing.

## Files

| File | Purpose |
|------|---------|
| `stream_sql_to_seeders.py` | Full production script - scans SQL, builds schema, generates seeders |
| `generate_laravel_seeders.py` | Alternative implementation with more options |
| `test_migration.py` | Dry-run validator to test column mapping without touching DB |

## Quick Start

```bash
# Make executable
chmod +x stream_sql_to_seeders.py

# Discover tables (no generation)
./stream_sql_to_seeders.py --list-only

# Generate all seeders
./stream_sql_to_seeders.py --sql ofijancom_meeas.sql --out database/seeders/generated

# Run with larger batch size
./stream_sql_to_seeders.py --batch 1000 --out app/Database/Seeders
```

## Output

Scripts create PHP seeder files in `database/seeders/generated/`:

```php
// Example: SqlExamsSeeder.php
class SqlExamsSeeder extends Seeder
{
    public function run(): void
    {
        $sqlPath = database_path('ofijancom_meeas.sql');
        $handle = fopen($sqlPath, 'r');
        
        $batch = [];
        $total = 0;
        $buffer = '';
        
        while (($line = fgets($handle)) !== false) {
            // Stream-parse INSERT blocks
            // Build rows → chunk → DB::table('exams')->insert($batch)
        }
        
        fclose($handle);
        $this->command->info("Seeded {$total} rows into exams");
    }
}
```

## Column Mapping

Pre-configured mismatches (old SQL → new Laravel):

| Table | Old Column | New Column |
|-------|-----------|-----------|
| `exams` | `exam_name` | `exam_title` |
| `topics` | `title` | `topic_name` |
| `questions_options` | `option` | `option_text` |
| `tags` | `title` | `name` |
| `departments` | `title` | `name` |
| `colleges` | `abrevation` | `abbreviation` |

Edit `build_configs_from_schema()` in the script to customize mappings.

## Generated Seeder Types

1. **Eloquent** - Uses `Model::insert($batch)` (faster for large inserts)
2. **DB Raw** - Uses `DB::table()->insert($batch)` (no model overhead)
3. **Base Seeder** - Simple extendable boilerplate

## Memory Efficiency

- Processes SQL file line-by-line (no full-file loading)
- Accumulates INSERT statements until `;` terminator
- Splits VALUES rows into configurable chunks (default 500)
- Flushes batch to DB immediately, then clears memory
- Uses generators (`yield`) throughout

## Testing

```bash
# Dry-run: just scan and report
python stream_sql_to_seeders.py --list-only

# Export config for review
python stream_sql_to_seeders.py --export-config mapping.json
cat mapping.json

# Generate and run a single table
./stream_sql_to_seeders.py --sql ofijancom_meeas.sql --batch 200 \
  && php artisan db:seed --class=SqlExamsSeeder
```

## Integration

1. Generated seeders go to `database/seeders/generated/`
2. Require them in `DatabaseSeeder.php`:

```php
public function run(): void
{
    $this->call([
        // Generated
        \Database\Seeders\Generated\SqlExamsSeeder::class,
        \Database\Seeders\Generated\SqlQuestionsSeeder::class,
        // Original
        \Database\Seeders\ExamSeeder::class,
    ]);
}
```

3. Run migration + seeder:

```bash
php artisan migrate --seed
# or specific
php artisan db:seed --class=SqlExamsSeeder
```

## Customization

Add new column mappings:

```python
overrides: Dict[str, dict] = {
    'custom_table': {
        'model_class': 'CustomModel',
        'mode': OutputMode.ELOQUENT,
        'column_map': {
            'old_col': 'new_col',
            'legacy_field': 'field_name',
        },
        'defaults': {
            'is_active': 'true',
            'status': "'active'",
        },
        'extra_columns': {
            'tenant_id': '1',
        },
        'batch_size': 1000,
    },
}
```

## Requirements

- Python 3.8+
- Laravel 8+ (for namespace / DB facade)
- SQL dump in standard `INSERT INTO` format

## Limitations

- Does not parse `LOAD DATA INFILE` statements
- Requires consistent column order within each INSERT
- Does not convert data types (strings remain strings, numbers numeric)
- No foreign-key ordering (seed in correct dependency order manually)

## Troubleshooting

**`Undefined column` errors** — update `column_map` in script.

**`Duplicate entry` errors** — the seeders use `insert()` not `updateOrCreate()`. For idempotent runs, change to:

```php
Model::updateOrCreate(['id' => $row['id']], $row);
```

**Memory exhaustion** — reduce `--batch` value (e.g. 100).

**Slow inserts** — ensure MySQL `innodb_buffer_pool_size` is adequate.
