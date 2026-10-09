import re
import json

def parse_file(filepath):
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()

    # Split by **number.**
    pattern = re.compile(r'\*\*(\d+)\.\*\*\s*(.*?)(?=\n\*\*\d+\.\*\*|\Z)', re.DOTALL)
    matches = pattern.findall(content)
    
    questions = []
    for num, block in matches:
        # Extract Question Text, Answer, Explanation, Bloom's Level
        # format:
        # text
        # - **Answer:** <ans>
        # - **Explanation:** <exp>
        # - **Bloom's Level:** <bloom>
        
        lines = block.strip().split('\n')
        q_text_lines = []
        ans = None
        exp = None
        bloom = None
        
        i = 0
        while i < len(lines):
            line = lines[i].strip()
            if line.startswith('- **Answer:**') or line.startswith('**Answer:**'):
                ans = re.sub(r'^-?\s*\*\*Answer:\*\*\s*', '', line).strip()
            elif line.startswith('- **Explanation:**') or line.startswith('**Explanation:**'):
                exp = re.sub(r'^-?\s*\*\*Explanation:\*\*\s*', '', line).strip()
            elif line.startswith("- **Bloom's Level:**") or line.startswith("**Bloom's Level:**"):
                bloom = re.sub(r'^-?\s*\*\*Bloom\'s Level:\*\*\s*', '', line).strip()
            elif not ans and not exp and not bloom:
                q_text_lines.append(lines[i])
            i += 1
            
        q_text = '\n'.join(q_text_lines).strip()
        questions.append({
            'num': int(num),
            'text': q_text,
            'answer': ans,
            'explanation': exp,
            'bloom': bloom
        })
    return questions

tir = parse_file('scratch/tir_questions.txt')
sene = parse_file('scratch/sene_questions.txt')

print(f"Parsed Tir: {len(tir)} questions (expected 97)")
print(f"Parsed Sene: {len(sene)} questions (expected 98)")

# Check if any question has missing answer or explanation or bloom
for q in tir:
    if not q['answer'] or not q['explanation'] or not q['bloom']:
        print("Tir missing:", q)

for q in sene:
    if not q['answer'] or not q['explanation'] or not q['bloom']:
        print("Sene missing:", q)
