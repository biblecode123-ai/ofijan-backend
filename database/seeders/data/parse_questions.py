import json
import re

def parse_data(file_path):
    with open(file_path, 'r', encoding='utf-8') as f:
        lines = f.readlines()

    questions = []
    current_question = None
    
    print(f"Total lines read: {len(lines)}")
    
    for i, line in enumerate(lines):
        line_stripped = line.strip()
        if not line_stripped:
            continue
        
        match = re.match(r'^\s*(\d+)\.\s+(.*)', line)
        if match:
            if current_question:
                questions.append(current_question)
                
            q_num = match.group(1)
            q_text = match.group(2)
            
            # Print for debugging
            # print(f"Found question {q_num} at line {i}")
                
            current_question = {
                "topic": "Marketing",
                "question_text": q_text,
                "explanation": "No specific explanation provided in source.",
                "options": []
            }
        elif current_question:
            options_found = re.findall(r'([A-E])\)\s*(.*?)(?=\s*[A-E]\)|\s*$)', line)
            if options_found:
                for label, text in options_found:
                    current_question["options"].append({
                        "label": label,
                        "text": text.strip(),
                        "is_correct": (label == 'A')
                    })
            else:
                current_question["question_text"] += " " + line_stripped

    if current_question:
        questions.append(current_question)
        
    print(f"Parsed {len(questions)} questions.")
    return questions

# Parsing
data = parse_data(r'C:\Users\PC\Documents\ofijan-backend\database\seeders\data\raw_werabe_data.txt')

# Saving
with open(r'C:\Users\PC\Documents\ofijan-backend\database\seeders\data\werabe_exam.json', 'w', encoding='utf-8') as f:
    json.dump(data, f, indent=4)
