import re
import os
import sys

sql_file = "ofijan (2)_cleaned.sql"
seeder_file = "database/seeders/Academic/QuestionSeeder.php"

print(f"Starting script. SQL file: {sql_file}, Seeder file: {seeder_file}")

def clean_sql_string(s):
    if s == 'NULL' or s is None or s.lower() == 'null':
        return None
    s = s.strip()
    if s.startswith("'") and s.endswith("'"):
        s = s[1:-1]
    s = s.replace("''", "'").replace("\\'", "'")
    return s

def extract_answer_from_explanation(explanation):
    if not explanation:
        return None
    patterns = [
        r"Answer:\s*([A-D])",
        r"Correct Answer:\s*([A-D])",
        r"Answer is\s*([A-D])",
        r"<strong>Answer</strong>:\s*<strong>([A-D])</strong>",
        r"✅\s*([A-D])",
        r"([A-D])\)\s*is correct",
        r"option\s*([A-D])\s*is the best",
        r"answer is\s*<strong>([A-D])</strong>",
        r"([A-D])\.\s.*is the drug",
        r"<strong>([A-D])\. .*</strong>",
    ]
    for pattern in patterns:
        match = re.search(pattern, explanation, re.IGNORECASE)
        if match:
            return match.group(1).lower()
    return None

if not os.path.exists(seeder_file):
    print(f"Error: {seeder_file} does not exist.")
    sys.exit(1)

print("Reading QuestionSeeder.php...")
with open(seeder_file, 'r', encoding='utf-8') as f:
    content = f.read()

entries = re.findall(r"\[(id.*?id.*?)\]|\[(id.*?)\]", content, re.DOTALL)
print(f"Found {len(entries)} potential entries.")

existing_questions = []
for entry_tuple in entries:
    entry = entry_tuple[0] or entry_tuple[1]
    kv = re.findall(r"'(\w+)'\s*=>\s*(NULL|'.*?'|null)", entry, re.DOTALL)
    d = {}
    for k, v in kv:
        val = clean_sql_string(v)
        d[k] = val
    
    if d.get('answer') is None or d.get('answer') == '':
        ans = extract_answer_from_explanation(d.get('explanation'))
        if ans:
            d['answer'] = ans
            
    if 'id' in d:
        existing_questions.append(d)

print(f"Parsed {len(existing_questions)} existing questions.")

if not os.path.exists(sql_file):
    print(f"Error: {sql_file} does not exist.")
    # We still proceed with cleaning existing
else:
    print(f"Reading {sql_file} for more questions...")
    new_questions = []
    ids_to_skip = set(q['id'] for q in existing_questions)
    try:
        with open(sql_file, 'r', encoding='utf-8', errors='ignore') as f:
            for line in f:
                if "INSERT INTO `questions`" in line or "INSERT INTO questions" in line:
                    # Values look like (1, 1, 0, 1, '...', ...)
                    # This is very rough
                    matches = re.findall(r"\((\d+),\s*(.*?)\)", line)
                    for m_id, m_rest in matches:
                        if m_id in ids_to_skip:
                            continue
                        parts = re.findall(r"'(?:''|[^'])*'|NULL|\d+", m_rest)
                        if len(parts) >= 14:
                            q = {
                                'id': m_id,
                                'exam_id': parts[0],
                                'order_number': parts[1],
                                'topic_id': parts[2],
                                'question_text': clean_sql_string(parts[3]),
                                'instruction': clean_sql_string(parts[4]),
                                'question_image': clean_sql_string(parts[5]),
                                'question_type': clean_sql_string(parts[6]),
                                'created_by': parts[7],
                                'approved': parts[8],
                                'explanation': clean_sql_string(parts[9]),
                                'answer': clean_sql_string(parts[10]),
                                'points': parts[11],
                                'created_at': clean_sql_string(parts[12]),
                                'updated_at': clean_sql_string(parts[13]),
                                'deleted_at': clean_sql_string(parts[14]) if len(parts) > 14 else None
                            }
                            if q['answer'] is None or q['answer'] == '':
                                ans = extract_answer_from_explanation(q['explanation'])
                                if ans:
                                    q['answer'] = ans
                            new_questions.append(q)
                            ids_to_skip.add(m_id)
                            if len(new_questions) >= 50: break
                if len(new_questions) >= 50: break
    except Exception as e:
        print(f"Error reading SQL: {e}")

    print(f"Found {len(new_questions)} new questions.")
    existing_questions += new_questions

print("Generating output...")
output = """<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
"""

for q in existing_questions:
    line = "            ["
    for key in ['id', 'exam_id', 'order_number', 'topic_id']:
        line += f"'{key}' => '{q.get(key, '')}', "
    
    for key in ['question_text', 'instruction', 'question_image', 'question_type', 'explanation', 'answer']:
        val = q.get(key)
        if val is None or val == 'null' or val == 'NULL':
            line += f"'{key}' => null, "
        else:
            cleaned = val.replace("'", "\\'")
            line += f"'{key}' => '{cleaned}', "
            
    line += f"'created_by' => '{q.get('created_by', '1')}', "
    line += f"'approved' => '{q.get('approved', '1')}', "
    line += f"'points' => '{q.get('points', '1')}', "
    line += f"'created_at' => '{q.get('created_at', '')}', "
    line += f"'updated_at' => '{q.get('updated_at', '')}', "
    line += f"'deleted_at' => null"
    line += "],"
    output += line + "\n"

output += """        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('questions')->insert($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'questions'.");
    }
}
"""

with open(seeder_file, 'w', encoding='utf-8') as f:
    f.write(output)

print(f"Done! Updated {len(existing_questions)} total records.")
