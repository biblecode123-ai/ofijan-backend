import json
import re

def parse_questions(file_path):
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Split by questions (e.g., "1. Which of...")
    # This assumes questions start with "NUMBER. "
    question_blocks = re.split(r'\n(?=\d+\.\s)', content)
    
    questions = []
    for block in question_blocks:
        if not block.strip():
            continue
            
        # Extract Question Number and Text
        match = re.match(r'(\d+)\.\s+(.*?)\n(.*?)(?=-\s+\*\*Answer:\*\*|$)', block, re.DOTALL)
        if not match:
            continue
            
        q_num = match.group(1)
        question_text = match.group(2).strip()
        options_text = match.group(3).strip()
        
        # Extract Options
        options = []
        option_matches = re.findall(r'([A-E])\)\s+(.*?)(?=\s+[A-E]\)|$)', options_text, re.DOTALL)
        
        # Extract Answer
        ans_match = re.search(r'-\s+\*\*Answer:\*\*\s+(.*)', block)
        correct_label = ans_match.group(1).strip()[0] if ans_match else ""
        
        # Extract Explanation
        exp_match = re.search(r'-\s+\*\*Explanation:\*\*\s+(.*)', block)
        explanation = exp_match.group(1).strip() if exp_match else ""
        
        for label, text in option_matches:
            options.append({
                "label": label,
                "text": text.strip(),
                "is_correct": 1 if label == correct_label else 0
            })
            
        questions.append({
            "topic": "General Marketing", # Infer topic or leave generic
            "question_text": question_text,
            "explanation": explanation,
            "options": options
        })
        
    return questions

questions = parse_questions('C:/Users/PC/Documents/ofijan-backend/database/seeders/data/raw_werabe_data.txt')
with open('C:/Users/PC/Documents/ofijan-backend/database/seeders/data/werabe_exam.json', 'w', encoding='utf-8') as f:
    json.dump(questions, f, indent=2)
