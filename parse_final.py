import re
import json

def parse_exam_to_json(input_file, output_file):
    with open(input_file, 'r', encoding='utf-8') as f:
        content = f.read()

    # Pattern to match question blocks. 
    # Look for **Q(Number).** followed by everything up to the next **Q(Number).** or EOF
    pattern = re.compile(r'\*\*Q(\d+)\.\*\*(.*?)(?=\*\*Q\d+\.\*\*|$)', re.DOTALL)
    results = []

    for match in pattern.finditer(content):
        q_num = match.group(1)
        content_block = match.group(2).strip()

        # Extract Question text
        # Everything until the first option line "a."
        q_text_match = re.search(r'(.*?)\na\.', content_block, re.DOTALL)
        q_text = q_text_match.group(1).strip() if q_text_match else ""

        # Extract Options
        # Everything between "a.", "b.", "c.", "d."
        options_match = re.search(r'a\.(.*?)b\.(.*?)c\.(.*?)d\.(.*?)\n\*\*Answer', content_block, re.DOTALL)
        if options_match:
            options = [
                options_match.group(1).strip(),
                options_match.group(2).strip(),
                options_match.group(3).strip(),
                options_match.group(4).strip()
            ]
        else:
            options = []

        # Extract Answer
        answer_match = re.search(r'\*\*Answer:\*\*\s*(.)\.', content_block)
        answer = answer_match.group(1).strip() if answer_match else ""

        # Extract Explanation
        explanation_match = re.search(r'\*\*Explanation:\*\*\s*(.*?)\n\n\*\*Bloom', content_block, re.DOTALL)
        explanation = explanation_match.group(1).strip() if explanation_match else ""

        # Extract Bloom's level
        bloom_match = re.search(r'\*\*Bloom\'s Level:\*\*\s*(.*)', content_block)
        bloom = bloom_match.group(1).strip() if bloom_match else ""

        results.append({
            "id": int(q_num),
            "question": q_text,
            "options": options,
            "correctAnswer": answer,
            "explanation": explanation,
            "bloomsLevel": bloom
        })

    with open(output_file, 'w', encoding='utf-8') as f:
        json.dump(results, f, indent=2, ensure_ascii=False)
    
    print(f"Successfully parsed {len(results)} questions into {output_file}")

if __name__ == "__main__":
    parse_exam_to_json('raw_exam.txt', 'pharmacy_exam_2016_seeder.json')
