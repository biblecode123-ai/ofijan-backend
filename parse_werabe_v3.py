import json
import re

def parse_werabe_data(file_path):
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Split by questions starting with "NUMBER. "
    # The raw text has format:
    # NUMBER. Question Text
    # OPTIONS (A. ... B. ...)
    # Answer:
    # Explanation:
    
    # regex to split by "NUMBER. "
    blocks = re.split(r'\n(?=\d+\.\s)', content)
    
    questions = []
    
    for block in blocks:
        if not block.strip():
            continue
            
        # Match question text - up to the first option (A.)
        q_match = re.search(r'^\d+\.\s+(.*?)(?=\n[A-D]\.\s)', block, re.DOTALL)
        if not q_match:
            # Fallback if A) format
            q_match = re.search(r'^\d+\.\s+(.*?)(?=\n[A-D]\))', block, re.DOTALL)
        if not q_match: continue
        
        question_text = q_match.group(1).strip()
        
        # Match options
        options_text = block[q_match.end():]
        options = []
        
        # Regex to find options
        option_matches = re.findall(r'([A-D])[\.\)]\s+(.*?)(?=\s+[A-D][\.\)]|$)', options_text, re.DOTALL)
        
        # Extract Answer
        ans_match = re.search(r'Answer:\*\*\s+([A-D])\.', block)
        if not ans_match:
             ans_match = re.search(r'Answer:\*\*\s+([A-D])', block)
             
        correct_label = ans_match.group(1) if ans_match else ""
        
        # Build options
        for label, text in option_matches:
            options.append({
                "label": label,
                "text": text.strip(),
                "is_correct": 1 if label == correct_label else 0
            })
            
        # Extract Explanation
        exp_match = re.search(r'Explanation:\*\*\s+(.*?)(?=\n-|$)', block, re.DOTALL)
        explanation = exp_match.group(1).strip() if exp_match else ""
        
        questions.append({
            "topic": "Marketing Management",
            "question_text": question_text,
            "explanation": explanation,
            "options": options
        })
    
    return questions

# Run
data = parse_werabe_data('C:/Users/PC/Documents/ofijan-backend/database/seeders/data/raw_werabe_data_v2.txt')
with open('C:/Users/PC/Documents/ofijan-backend/database/seeders/data/werabe_exam_v2.json', 'w', encoding='utf-8') as f:
    json.dump(data, f, indent=2)

print(f"Parsed {len(data)} questions.")
