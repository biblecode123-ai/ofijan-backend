import re
import os
import logging
from datetime import datetime

# Configure Logging
logging.basicConfig(
    level=logging.INFO,
    format='%(asctime)s [%(levelname)s] %(message)s',
    handlers=[logging.StreamHandler()]
)

class SQLToLaravelSeeder:
    def __init__(self, sql_file, output_dir, mapping_config):
        self.sql_file = sql_file
        self.output_dir = output_dir
        self.mapping_config = mapping_config
        self.current_table = None
        self.current_columns = []
        self.chunk_size = 500

    def parse_values_row(self, row_str):
        """
        Parses a single row of values: (val1, val2, 'val3, with comma', 'val4 with \'escaped\'')
        Returns a list of values.
        """
        values = []
        current_val = []
        in_string = False
        escape_next = False
        quote_char = None

        # Strip outer parentheses
        row_str = row_str.strip()
        if row_str.startswith('(') and row_str.endswith(')'):
            row_str = row_str[1:-1]
        elif row_str.startswith('('):
            row_str = row_str[1:]

        i = 0
        while i < len(row_str):
            char = row_str[i]

            if escape_next:
                current_val.append(char)
                escape_next = False
            elif char == '\\':
                escape_next = True
            elif char in ("'", '"'):
                if not in_string:
                    in_string = True
                    quote_char = char
                elif char == quote_char:
                    # Check for doubled quotes (SQL escape)
                    if i + 1 < len(row_str) and row_str[i+1] == quote_char:
                        current_val.append(char)
                        i += 1
                    else:
                        in_string = False
                        quote_char = None
                else:
                    current_val.append(char)
            elif char == ',' and not in_string:
                values.append(self.clean_value("".join(current_val)))
                current_val = []
            else:
                current_val.append(char)
            i += 1
        
        values.append(self.clean_value("".join(current_val)))
        return values

    def clean_value(self, val):
        val = val.strip()
        if val.upper() == 'NULL':
            return None
        # Handle '0000-00-00 00:00:00'
        if val in ("'0000-00-00 00:00:00'", "'0000-00-00'"):
            return None
        # Remove surrounding quotes if they exist
        if (val.startswith("'") and val.endswith("'")) or (val.startswith('"') and val.endswith('"')):
            return val[1:-1]
        return val

    def transform_row(self, table_name, row_dict):
        if table_name not in self.mapping_config:
            return None, None

        config = self.mapping_config[table_name]
        target_table = config['target_table']
        mapping = config['column_mapping']
        
        new_row = {}
        for old_col, mapping_rule in mapping.items():
            val = row_dict.get(old_col)
            
            if isinstance(mapping_rule, str):
                # Simple 1-to-1 mapping
                new_row[mapping_rule] = val
            elif isinstance(mapping_rule, tuple) or isinstance(mapping_rule, list):
                # Complex transformation: (col1, col2, ..., transform_func)
                *target_cols, transform_func = mapping_rule
                transformed_values = transform_func(val)
                if isinstance(transformed_values, dict):
                    new_row.update(transformed_values)
                elif len(target_cols) == 1:
                    new_row[target_cols[0]] = transformed_values
                else:
                    for i, t_col in enumerate(target_cols):
                        new_row[t_col] = transformed_values[i] if i < len(transformed_values) else None

        return target_table, new_row

    def generate_seeders(self):
        if not os.path.exists(self.output_dir):
            os.makedirs(self.output_dir)

        table_data = {} # {target_table: [rows]}
        
        insert_regex = re.compile(r"INSERT INTO `(.+?)` \((.+?)\) VALUES", re.IGNORECASE)
        
        logging.info(f"Starting migration from {self.sql_file}...")
        
        with open(self.sql_file, 'r', encoding='utf-8', errors='replace') as f:
            buffer = []
            processing_insert = False
            
            for line in f:
                line = line.strip()
                if not line or line.startswith('--') or line.startswith('/*'):
                    continue
                
                match = insert_regex.match(line)
                if match:
                    # New INSERT statement
                    self.current_table = match.group(1)
                    self.current_columns = [c.strip('` ') for c in match.group(2).split(',')]
                    processing_insert = True
                    # Extract values if they are on the same line
                    values_part = line[match.end():].strip()
                    if values_part:
                        self.process_values_block(self.current_table, self.current_columns, values_part, table_data)
                    continue
                
                if processing_insert:
                    if line.endswith(';'):
                        self.process_values_block(self.current_table, self.current_columns, line[:-1], table_data)
                        processing_insert = False
                        # Flush large buffers to files if needed to keep memory low
                        self.flush_buffers(table_data)
                    else:
                        self.process_values_block(self.current_table, self.current_columns, line.rstrip(','), table_data)

        # Final flush
        self.flush_buffers(table_data, final=True)
        logging.info("Migration completed successfully.")

    def process_values_block(self, table_name, columns, block, table_data):
        # The block might contain multiple rows: (row1), (row2)
        # We need to split by '), (' but careful with commas inside strings
        # Simplest is to find all (...) patterns that are NOT followed by ',' except at the very end
        
        # A more robust way: extract everything between parentheses
        # Regex to find ( ... ) pairs
        rows = re.findall(r"\((.+?)\)(?:,|$)", block)
        
        for row_str in rows:
            values = self.parse_values_row(row_str)
            if len(values) != len(columns):
                # Handle cases where regex might have split wrong or inconsistent data
                continue
            
            row_dict = dict(zip(columns, values))
            target_table, transformed_row = self.transform_row(table_name, row_dict)
            
            if target_table and transformed_row:
                if target_table not in table_data:
                    table_data[target_table] = []
                table_data[target_table].append(transformed_row)

    def flush_buffers(self, table_data, final=False):
        for table, rows in table_data.items():
            if len(rows) >= self.chunk_size or final:
                self.write_to_seeder(table, rows)
                rows.clear()

    def write_to_seeder(self, table_name, rows):
        if not rows:
            return
        
        seeder_name = "".join([part.capitalize() for part in table_name.split('_')]) + "Seeder"
        file_path = os.path.join(self.output_dir, f"{seeder_name}.php")
        
        file_exists = os.path.exists(file_path)
        
        with open(file_path, 'a' if file_exists else 'w', encoding='utf-8') as f:
            if not file_exists:
                f.write("<?php\n\nnamespace Database\Seeders;\n\n")
                f.write("use Illuminate\Database\Seeder;\n")
                f.write("use Illuminate\Support\Facades\DB;\n\n")
                f.write(f"class {seeder_name} extends Seeder\n{{\n")
                f.write("    public function run()\n    {\n")
            
            f.write(f"        DB::table('{table_name}')->insert([\n")
            for row in rows:
                f.write("            [\n")
                for col, val in row.items():
                    escaped_val = self.php_escape(val)
                    f.write(f"                '{col}' => {escaped_val},\n")
                f.write("            ],\n")
            f.write("        ]);\n\n")
            
            if final:
                # This check is tricky because we might flush multiple times.
                # I'll handle the closing bracket in a separate step or a final pass.
                pass

    def php_escape(self, val):
        if val is None:
            return "null"
        if isinstance(val, bool):
            return "true" if val else "false"
        if isinstance(val, (int, float)):
            return str(val)
        # Escape single quotes for PHP
        val = str(val).replace("\\", "\\\\").replace("'", "\\'")
        return f"'{val}'"

    def finalize_seeders(self):
        # Close the class and method brackets for all generated files
        for filename in os.listdir(self.output_dir):
            if filename.endswith(".php"):
                file_path = os.path.join(self.output_dir, filename)
                with open(file_path, 'a', encoding='utf-8') as f:
                    f.write("    }\n}\n")

# Transformation Helpers
def split_full_name(name):
    if not name:
        return {'first_name': '', 'middle_name': '', 'last_name': ''}
    parts = name.split()
    if len(parts) == 1:
        return {'first_name': parts[0], 'middle_name': '', 'last_name': ''}
    if len(parts) == 2:
        return {'first_name': parts[0], 'middle_name': '', 'last_name': parts[1]}
    return {
        'first_name': parts[0],
        'middle_name': " ".join(parts[1:-1]),
        'last_name': parts[-1]
    }

def normalize_status(status):
    # Example logic
    if status in ('1', 'active', 'A'): return 'active'
    return 'inactive'

# Example Mapping Configuration
MAPPING_CONFIG = {
    'colleges': {
        'target_table': 'colleges_tak',
        'column_mapping': {
            'id': 'id',
            'name': 'name',
            'abrevation': 'abbreviation',
            'created_at': 'created_at',
            'updated_at': 'updated_at',
        }
    },
    'departments': {
        'target_table': 'departments_tak',
        'column_mapping': {
            'id': 'id',
            'title': 'department_name',
            'college_id': 'college_id',
            'created_at': 'created_at',
            'updated_at': 'updated_at',
        }
    },
    'roles': {
        'target_table': 'roles_tak',
        'column_mapping': {
            'id': 'id',
            'title': 'role_name',
            'created_at': 'created_at',
            'updated_at': 'updated_at',
        }
    },
    'add_studs': {
        'target_table': 'users_tak',
        'column_mapping': {
            'id': 'id',
            'name': ('first_name', 'middle_name', 'last_name', split_full_name),
            'email': 'email',
            'password': 'tak_password',
            'dept_id': 'department_id',
            'role_id': 'role_id',
            'created_at': 'created_at',
            'updated_at': 'updated_at',
        }
    },
    'accounts': {
        'target_table': 'users_tak',
        'column_mapping': {
            'id': 'id',
            'fname': 'first_name',
            'lname': 'last_name',
            'email': 'email',
            'password': 'tak_password',
            'dept': 'department_id',
            'created_at': 'created_at',
            'updated_at': 'updated_at',
        }
    }
}

if __name__ == "__main__":
    sql_file = "ofijancom_meeas.sql"
    output_dir = "database/seeders/migrated"
    
    if not os.path.exists(sql_file):
        logging.error(f"Input file {sql_file} not found!")
    else:
        tool = SQLToLaravelSeeder(sql_file, output_dir, MAPPING_CONFIG)
        tool.generate_seeders()
        tool.finalize_seeders()
