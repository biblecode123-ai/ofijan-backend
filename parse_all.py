import re
import json

def parse_exam_to_json(input_file, output_file):
    with open(input_file, 'r', encoding='utf-8') as f:
        content = f.read()

    # Pattern to match questions
    pattern = re.compile(r'\*\*Q(\d+)\.\*\*(.*?)(?=\*\*Q\d+\.\*\*|$)', re.DOTALL)
    results = []

    for match in pattern.finditer(content):
        q_num = match.group(1)
        content_block = match.group(2)

        # Extract Question text: text before 'a.'
        q_text_match = re.search(r'(.*?)\na\.', content_block, re.DOTALL)
        q_text = q_text_match.group(1).strip() if q_text_match else ""

        # Extract Options
        options_match = re.search(r'a\.(.*?)b\.(.*?)c\.(.*?)d\.(.*?)\n\*\*Answer:\*\*', content_block, re.DOTALL)
        if not options_match:
            # Try a slightly different pattern if newlines vary
            options_match = re.search(r'a\.(.*?)b\.(.*?)c\.(.*?)d\.(.*?)\*\*Answer:\*\*', content_block, re.DOTALL)
        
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
        explanation_match = re.search(r'\*\*Explanation:\*\*\s*(.*?)\n\n\*\*Bloom\'s Level:\*\*', content_block, re.DOTALL)
        if not explanation_match:
            explanation_match = re.search(r'\*\*Explanation:\*\*\s*(.*?)\*\*Bloom\'s Level:\*\*', content_block, re.DOTALL)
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
    parse_exam_to_json('raw_exam.txt', 'seeder.json')
