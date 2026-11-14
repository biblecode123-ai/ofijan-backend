import re
import json

content = open(r'C:\Users\PC\Documents\ofijan-backend\database\seeders\data\raw_werabe_data.txt', 'r', encoding='utf-8').read()
lines = content.split('\n')
questions = []
current_q = None

for line in lines:
    line = line.strip()
    if not line: continue
    
    if re.match(r'^\d+\.\s+', line):
        if current_q: questions.append(current_q)
        current_q = {"q": line, "o": []}
    elif current_q:
        current_q["o"].append(line)

if current_q: questions.append(current_q)

with open(r'C:\Users\PC\Documents\ofijan-backend\database\seeders\data\results.txt', 'w') as f:
    f.write(str(len(questions)))
