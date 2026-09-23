import re
import json

def parse_questions(filename):
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()

    # Split by double newline or number indicator
    question_blocks = re.split(r'\n\n(?=\d+\.)', content)
    
    parsed_questions = []
    
    for block in question_blocks:
        if not block.strip():
            continue
            
        # Parse question text
        match = re.search(r'^\d+\.\s+(.*?)(?=\na\.|\nb\.|\nc\.|\nd\.|Answer:)', block, re.DOTALL)
        if not match:
            continue
        question_text = match.group(1).strip()
        
        # Parse options
        options = []
        for label in ['a', 'b', 'c', 'd']:
            opt_match = re.search(rf'{label}\.\s+(.*?)(?=\n[a-d]\.|\nAnswer:)', block, re.DOTALL)
            if opt_match:
                options.append({'label': label, 'text': opt_match.group(1).strip()})
                
        # Parse answer
        ans_match = re.search(r'Answer:\s+([a-d])', block, re.IGNORECASE)
        correct_label = ans_match.group(1).lower() if ans_match else ''
        
        # Parse explanation
        expl_match = re.search(r'Explanation:\s+(.*)', block, re.DOTALL)
        explanation = expl_match.group(1).strip() if expl_match else ''
        
        # Structure for PHP
        php_options = []
        for opt in options:
            php_options.append({
                'label': opt['label'],
                'text': opt['text'],
                'is_correct': 1 if opt['label'] == correct_label else 0
            })
            
        parsed_questions.append({
            'question_text': question_text,
            'answer': next((opt['text'] for opt in options if opt['label'] == correct_label), ''),
            'explanation': explanation,
            'options': php_options
        })
        
    return parsed_questions

def generate_php(questions):
    php_code = """<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManagementExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10005; // New unique exam ID
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $departmentId = DB::table('departments')->where('name', 'Management')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Management Fundamentals Exam', 
            'category_id' => $categoryId, 
            'department_id' => $departmentId,
            'total_time' => 120, 
            'is_active' => 1, 
            'created_by' => 1, 
            'created_at' => now(), 
            'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
"""
    for q in questions:
        php_code += "            [\n"
        php_code += f"                'question_text' => '{q['question_text'].replace("'", "\\'")}',\n"
        php_code += f"                'answer' => '{q['answer'].replace("'", "\\'")}',\n"
        php_code += f"                'explanation' => '{q['explanation'].replace("'", "\\'")}',\n"
        php_code += "                'options' => [\n"
        for opt in q['options']:
            php_code += f"                    ['label' => '{opt['label']}', 'text' => '{opt['text'].replace("'", "\\'")}', 'is_correct' => {opt['is_correct']}],\n"
        php_code += "                ]\n"
        php_code += "            ],\n"
        
    php_code += """        ];

        foreach ($questions as $qData) {
            $options = $qData['options'];
            unset($qData['options']);
            
            $question = DB::table('questions')->insertGetId([
                'question_text' => $qData['question_text'],
                'answer' => $qData['answer'],
                'explanation' => $qData['explanation'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $question,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            foreach ($options as $opt) {
                DB::table('options')->insert([
                    'question_id' => $question,
                    'option_label' => $opt['label'],
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
"""
    return php_code

questions = parse_questions('C:/Users/PC/Documents/ofijan-backend/scratch/questions.txt')
php_output = generate_php(questions)

with open('C:/Users/PC/Documents/ofijan-backend/database/seeders/Academic/ManagementExamSeeder.php', 'w', encoding='utf-8') as f:
    f.write(php_output)
