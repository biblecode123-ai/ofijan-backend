import json
import re

# Read the raw questions from the file created in previous turn
with open(r'C:\Users\PC\Documents\ofijan-backend\raw_questions.txt', 'r', encoding='utf-8') as f:
    text = f.read()

# This is a complex parsing task due to the irregular format.
# I will create a script that attempts to extract questions, options, answers, and explanations.

def parse_questions_to_json(text):
    questions = []
    # Splitting based on numbered questions pattern (e.g., "1. Question text")
    # This might need refinement depending on the actual input text structure.
    raw_blocks = re.split(r'\n(?=\d+\.)', text)
    
    for block in raw_blocks:
        block = block.strip()
        if not block: continue
        
        # Extract Question Text
        q_match = re.search(r'^\d+\.\s*(.*)', block, re.DOTALL)
        if not q_match: continue
        
        question_text = q_match.group(1).strip()
        
        # Split into options and answer/explanation
        parts = re.split(r'\n(?=Answer:)', block)
        question_content = parts[0]
        
        # Parse Options (A., B., C., D.)
        options = []
        option_matches = re.findall(r'([A-D])\.\s*(.*)', question_content)
        
        answer_match = re.search(r'Answer:\s*([A-D])', block)
        correct_answer = answer_match.group(1) if answer_match else None
        
        for label, text in option_matches:
            options.append({
                "label": label,
                "text": text.strip(),
                "is_correct": 1 if label == correct_answer else 0
            })
            
        explanation_match = re.search(r'Explanation:\s*(.*)', block, re.DOTALL)
        explanation = explanation_match.group(1).strip() if explanation_match else ""
        
        questions.append({
            "topic": "General Pharmacy", # Default topic
            "question_text": question_text,
            "options": options,
            "answer": correct_answer,
            "explanation": explanation,
            "blooms_level": "Remembering" # Default
        })
        
    return questions

# NOTE: Since the raw_questions.txt was truncated in previous turn (it only had 10 questions),
# the parser will only work on those 10.
# I need to create a script that user can run on the full file if they have it.

# I will write this parser script.
with open(r'C:\Users\PC\Documents\ofijan-backend\json_converter.py', 'w') as f:
    f.write("""
import json
import re

def convert_text_to_json(input_file, output_file):
    with open(input_file, 'r', encoding='utf-8') as f:
        text = f.read()

    # Regex to split by question number
    question_blocks = re.split(r'\\n(?=\\d+\\.)', text)
    
    data = []
    for block in question_blocks:
        if not block.strip(): continue
        
        # Basic parsing logic
        q_match = re.match(r'(\\d+)\\.\\s*(.*)', block, re.DOTALL)
        if not q_match: continue
        
        question_text = q_match.group(2).split('Answer:')[0].strip()
        
        # Options
        options = []
        for opt in ['A', 'B', 'C', 'D']:
            opt_match = re.search(f'{opt}\\.\\s*(.*)', block)
            if opt_match:
                options.append({'label': opt, 'text': opt_match.group(1).strip()})
        
        # Answer
        ans_match = re.search(r'Answer:\\s*([A-D])', block)
        ans = ans_match.group(1) if ans_match else ''
        
        # Update options with is_correct
        for opt in options:
            opt['is_correct'] = 1 if opt['label'] == ans else 0
            
        # Explanation
        exp_match = re.search(r'Explanation:\\s*(.*)', block, re.DOTALL)
        exp = exp_match.group(1).strip() if exp_match else ''
        
        data.append({
            "topic": "General Pharmacy",
            "question_text": question_text,
            "options": options,
            "answer": ans,
            "explanation": exp,
            "blooms_level": "Understanding"
        })

    with open(output_file, 'w', encoding='utf-8') as f:
        json.dump(data, f, indent=2)

convert_text_to_json(r'C:\\Users\\PC\\Documents\\ofijan-backend\\full_raw_questions.txt', r'C:\\Users\\PC\\Documents\\ofijan-backend\\final_seeder.json')
""")
