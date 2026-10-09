import json
import re

def parse_data(file_path):
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Split by double newline to separate questions
    # The file might have different line endings, try handling \r\n
    content = content.replace('\r\n', '\n')
    blocks = re.split(r'\n\s*\n', content.strip())
    print(f"Detected {len(blocks)} blocks.")
    
    questions = []
    for block in blocks:
        lines = [l.strip() for l in block.split('\n') if l.strip()]
        if len(lines) < 4:
            continue
        
        question_text = re.sub(r'^\d+\.\s*', '', lines[0])
        options_line = lines[1]
        answer_line = lines[2]
        explanation_line = lines[3]
        
        # Parse Options: Find matches for "A. ", "B. ", "C. ", "D. "
        # This regex searches for the label and the text up until the next label or end of line.
        option_matches = re.findall(r'([A-D])\.\s*(.*?)(?=\s+[A-D]\.|\s*$)', options_line)
        
        answer_match = re.search(r'Answer:\s*([A-D])', answer_line)
        correct_label = answer_match.group(1) if answer_match else None
        
        explanation = re.sub(r'^Explanation:\s*', '', explanation_line)
        
        parsed_options = []
        for label, text in option_matches:
            parsed_options.append({
                "label": label,
                "text": text.strip(),
                "is_correct": (label == correct_label)
            })
            
        questions.append({
            "topic": "Marketing",
            "question_text": question_text,
            "explanation": explanation,
            "options": parsed_options
        })
    return questions

file_path = r'C:\Users\PC\Documents\ofijan-backend\database\seeders\data\raw_werabe_data_v2.txt'
result = parse_data(file_path)
output_path = r'C:\Users\PC\Documents\ofijan-backend\database\seeders\data\werabe_exam.json'

with open(output_path, 'w', encoding='utf-8') as f:
    json.dump(result, f, indent=4)

print(f"Processed {len(result)} questions.")
