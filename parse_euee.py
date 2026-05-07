import re
import json

# Read the full content
with open("math euee 2017.txt", "r") as f:
    content = f.read()

# Split by question numbers (pattern: "number. ")
questions_raw = re.split(r'(?<=\d)\.\s+', content)
header = questions_raw[0]
questions_raw = questions_raw[1:]  # Skip header

print(f"Found {len(questions_raw)} questions")

questions = []
for i, qtext in enumerate(questions_raw, 1):
    # Parse each question
    # Pattern: Question text | Options A. | B. | C. | D. | Answer: X | Topic: ... | Explanation: ...
    
    # Split by "Answer:"
    if "Answer:" not in qtext:
        print(f"WARNING: Question {i} missing Answer")
        continue
    
    q_part, rest = qtext.split("Answer:", 1)
    answer = rest[0].strip()  # First char after "Answer:"
    
    # Split rest by "Topic:"
    if "Topic:" not in rest:
        print(f"WARNING: Question {i} missing Topic")
        continue
    
    after_answer = rest[1:]
    topic_part, expl_part = after_answer.split("Topic:", 1)
    
    # Split topic_part by "Explanation:"
    if "Explanation:" not in expl_part:
        print(f"WARNING: Question {i} missing Explanation")
        continue
    
    topic, explanation = expl_part.split("Explanation:", 1)
    
    # Extract options from q_part
    a_match = re.search(r'A\.\s*([^B]*(?=B\.|$))', q_part, re.DOTALL)
    b_match = re.search(r'B\.\s*([^C]*(?=C\.|$))', q_part, re.DOTALL)
    c_match = re.search(r'C\.\s*([^D]*(?=D\.|$))', q_part, re.DOTALL)
    d_match = re.search(r'D\.\s*(.*?)(?=Answer:|$)', q_part, re.DOTALL)
    
    options = {}
    if a_match:
        options['A'] = a_match.group(1).strip()
    if b_match:
        options['B'] = b_match.group(1).strip()
    if c_match:
        options['C'] = c_match.group(1).strip()
    if d_match:
        options['D'] = d_match.group(1).strip()
    
    # Extract question text (everything before A.)
    q_text_match = re.match(r'^(.*?)\s+A\.', q_part, re.DOTALL)
    question_text = q_text_match.group(1).strip() if q_text_match else q_part.split('A.')[0].strip()
    
    # Clean up question text - remove leading number if present
    question_text = re.sub(r'^\d+\s*', '', question_text).strip()
    
    # Clean options
    for key in options:
        options[key] = options[key].strip()
        options[key] = re.sub(r'Answer:.*$', '', options[key]).strip()
        options[key] = re.sub(r'Topic:.*$', '', options[key]).strip()
        options[key] = re.sub(r'Explanation:.*$', '', options[key]).strip()
    
    # Clean topic and explanation
    topic = topic.strip()
    explanation = explanation.strip()
    
    # Remove any trailing pipe or whitespace from explanation
    explanation = re.sub(r'\s+$', '', explanation)
    topic = re.sub(r'\s+$', '', topic)
    
    question_entry = {
        "id": i,
        "question_number": i,
        "category": "Grade 12 Natural Science Mathematics",
        "topic": topic,
        "question_text": question_text,
        "options": {
            "A": options.get('A', ''),
            "B": options.get('B', ''),
            "C": options.get('C', ''),
            "D": options.get('D', '')
        },
        "correct_answer": answer,
        "explanation": explanation,
        "source": "2017 Ethiopian University Entrance Examination (EUEE)",
        "difficulty": "medium",
        "year": 2017
    }
    
    questions.append(question_entry)
    print(f"Question {i}: {topic[:50]}...")

print(f"\nTotal questions parsed: {len(questions)}")

# Write JSON output
output_json = json.dumps(questions, indent=2, ensure_ascii=False)
with open("euee_2017_dataset.json", "w", encoding="utf-8") as f:
    f.write(output_json)

print("Dataset saved to euee_2017_dataset.json")

# Generate SQL insert statements
sql_statements = []
for q in questions:
    def escape_sql(s):
        return s.replace("'", "''")
    
    sql = f"""INSERT INTO exam_questions (question_number, category, topic, question_text, option_a, option_b, option_c, option_d, correct_answer, explanation, source, difficulty_level, exam_year) VALUES ({q['id']}, 'Grade 12 Natural Science Mathematics', '{escape_sql(q['topic'])}', '{escape_sql(q['question_text'])}', '{escape_sql(q['options']['A'])}', '{escape_sql(q['options']['B'])}', '{escape_sql(q['options']['C'])}', '{escape_sql(q['options']['D'])}', '{q['correct_answer']}', '{escape_sql(q['explanation'])}', '2017 Ethiopian University Entrance Examination (EUEE)', 'medium', 2017);"""
    sql_statements.append(sql)

with open("euee_2017_seed.sql", "w", encoding="utf-8") as f:
    f.write("-- 2017 EUEE Mathematics Dataset\n")
    f.write("-- Grade 12 Natural Science Mathematics\n")
    f.write("-- Generated from automated parsing\n\n")
    f.write("\n".join(sql_statements))

print("SQL seed file saved to euee_2017_seed.sql")
print("Done!")