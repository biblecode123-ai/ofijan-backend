import json
import re

def parse_werabe_file(file_path):
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Split by questions starting with number followed by dot
    # Using a regex that handles the structure:
    # 1. Question?
    # A) Option B) Option...
    # - Answer:
    # - Explanation:
    
    # This is complex, let's simplify and do it by block
    blocks = re.split(r'\n(?=\d+\.\s)', content)
    
    questions = []
    
    for block in blocks:
        if not block.strip():
            continue
            
        # Match question
        q_match = re.search(r'^\d+\.\s+(.*?)(?=\n[A-E]\))', block, re.DOTALL)
        if not q_match: continue
        question_text = q_match.group(1).strip()
        
        # Match options
        options_text = block[q_match.end():]
        options = []
        option_matches = re.findall(r'([A-E])\)\s+(.*?)(?=\n[A-E]\)|-\s+\*\*Answer)', options_text, re.DOTALL)
        
        # Extract Answer
        ans_match = re.search(r'-\s+\*\*Answer:\*\*\s+([A-E])\)', block)
        correct_label = ans_match.group(1) if ans_match else ""
        
        for label, text in option_matches:
            options.append({
                "label": label,
                "text": text.strip(),
                "is_correct": 1 if label == correct_label else 0
            })
            
        # Extract Explanation
        exp_match = re.search(r'-\s+\*\*Explanation:\*\*\s+(.*?)(?=\n-\s+\*\*Bloom\'s)', block, re.DOTALL)
        explanation = exp_match.group(1).strip() if exp_match else ""
        
        questions.append({
            "topic": "Marketing Management",
            "question_text": question_text,
            "explanation": explanation,
            "options": options
        })
    
    return questions

# Run
data = parse_werabe_file('C:/Users/PC/Documents/ofijan-backend/database/seeders/data/raw_werabe_data.txt')
with open('C:/Users/PC/Documents/ofijan-backend/database/seeders/data/werabe_exam.json', 'w', encoding='utf-8') as f:
    json.dump(data, f, indent=2)

print(f"Parsed {len(data)} questions.")
