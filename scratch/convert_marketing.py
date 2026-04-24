import re
import os

def parse_marketing_txt(file_path):
    with open(file_path, 'r', encoding='utf-8') as f:
        lines = f.readlines()

    exam_title = "Marketing Exit Exam 2018"
    exam_category_slug = "exit-exam"
    
    questions = []
    current_question = None
    
    # Simple state machine for parsing
    # States: QUESTION, OPTIONS, ANSWER, TOPIC, EXPLANATION
    
    for line in lines:
        line = line.strip()
        if not line:
            continue
            
        # Check for new question (e.g., "1. ____" or "Question 17")
        q_match = re.match(r'^(\d+)\.\s*(.*)', line) or re.match(r'^Question\s+(\d+)', line, re.IGNORECASE)
        if q_match:
            if current_question:
                questions.append(current_question)
            
            q_text = ""
            if "." in line and line.split(".")[0].isdigit():
                q_text = line.split(".", 1)[1].strip()
            
            current_question = {
                'id': q_match.group(1),
                'text': q_text,
                'options': [],
                'correct_answer': None,
                'topic': None,
                'explanation': ""
            }
            continue
            
        if not current_question:
            continue
            
        # Check for options (e.g., "a. Text", "• a. Text")
        opt_match = re.match(r'^([a-d])\.\s*(.*)', line) or re.match(r'^•\s*([a-d])\.\s*(.*)', line)
        if opt_match:
            label = opt_match.group(1).lower()
            text = opt_match.group(2).strip()
            current_question['options'].append({'label': label, 'text': text})
            continue
            
        # Check for correct answer
        ans_match = re.search(r'(?:Correct Answer|The correct answer is)[:\s]*([a-d])(?:\.|\s|$)', line, re.IGNORECASE)
        if ans_match:
            current_question['correct_answer'] = ans_match.group(1).lower()
            # If there's more text in the same line after the answer, start explanation
            explanation_part = line[ans_match.end():].strip()
            if explanation_part:
                current_question['explanation'] += explanation_part + " "
            continue
            
        # Check for Topic
        topic_match = re.search(r'(?:topic|Narrow)[:\s]*(.*)', line, re.IGNORECASE)
        if topic_match:
            current_question['topic'] = topic_match.group(1).strip()
            continue

        # Check for Explanation label
        if line.lower().startswith("explanation:"):
            current_question['explanation'] += line[12:].strip() + " "
            continue
            
        # Accumulate text for question or explanation
        if not current_question['options']:
            current_question['text'] += " " + line
        else:
            # If we already have an answer or explanation started, keep adding to explanation
            if current_question['correct_answer'] or current_question['explanation'] or "Explanation" in line:
                current_question['explanation'] += line + " "

    if current_question:
        questions.append(current_question)
        
    return exam_title, exam_category_slug, questions

def escape_sql(text):
    if not text:
        return 'NULL'
    return "'" + text.replace("'", "''") + "'"

def generate_sql(exam_title, category_slug, questions):
    sql = []
    sql.append("-- Seeder for Marketing Exit Exam 2018")
    sql.append("SET FOREIGN_KEY_CHECKS=0;")
    
    # Get category ID (Assuming exit-exam is 1 based on previous seeder code, but better to use subquery)
    category_id_subquery = f"(SELECT id FROM exam_categories WHERE slug = '{category_slug}' LIMIT 1)"
    
    # Insert Exam
    sql.append(f"INSERT INTO exams (exam_title, category_id, is_active, created_by, created_at, updated_at) VALUES ({escape_sql(exam_title)}, {category_id_subquery}, 1, 1, NOW(), NOW());")
    sql.append("SET @exam_id = LAST_INSERT_ID();")
    
    for q in questions:
        # Find or Insert Topic
        topic_name = q['topic'] if q['topic'] else "General Marketing"
        sql.append(f"INSERT IGNORE INTO topics (topic_name, created_at, updated_at) VALUES ({escape_sql(topic_name)}, NOW(), NOW());")
        topic_id_subquery = f"(SELECT id FROM topics WHERE topic_name = {escape_sql(topic_name)} LIMIT 1)"
        
        # Insert Question
        q_text = q['text'].strip()
        explanation = q['explanation'].strip()
        sql.append(f"INSERT INTO questions (exam_id, topic_id, question_text, explanation, question_type, approved, created_by, created_at, updated_at) VALUES (@exam_id, {topic_id_subquery}, {escape_sql(q_text)}, {escape_sql(explanation)}, 'multiple_choice', 1, 1, NOW(), NOW());")
        sql.append("SET @question_id = LAST_INSERT_ID();")
        
        # Insert Options
        for opt in q['options']:
            is_correct = 1 if opt['label'] == q['correct_answer'] else 0
            sql.append(f"INSERT INTO question_options (question_id, option_label, option_text, is_correct) VALUES (@question_id, {escape_sql(opt['label'])}, {escape_sql(opt['text'])}, {is_correct});")
            
    sql.append("SET FOREIGN_KEY_CHECKS=1;")
    return "\n".join(sql)

if __name__ == "__main__":
    exam_title, category_slug, questions = parse_marketing_txt('marketing.txt')
    sql_content = generate_sql(exam_title, category_slug, questions)
    with open('marketing_exam_seeder.sql', 'w', encoding='utf-8') as f:
        f.write(sql_content)
    print(f"Generated seeder with {len(questions)} questions.")
