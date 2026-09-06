const fs = require('fs');

const content = fs.readFileSync('C:/Users/PC/Documents/ofijan-backend/scratch/questions_model.txt', 'utf-8');

const blocks = content.split(/\n\n(?=\d+\.)/);
const questions = [];

for (const block of blocks) {
    if (!block.trim()) continue;

    const lines = block.split('\n');
    const questionText = lines[0].replace(/^\d+\.\s+/, '').trim();
    
    const options = [];
    let correct = '';
    
    for (let i = 1; i < lines.length; i++) {
        if (lines[i].match(/^[A-Da-d]\./)) {
            const label = lines[i][0].toLowerCase();
            const text = lines[i].substring(2).trim();
            options.push({ label, text });
        } else if (lines[i].startsWith('Answer:')) {
            correct = lines[i].replace('Answer:', '').trim().toLowerCase();
        } else if (lines[i].startsWith('Explanation:')) {
            const explanation = lines[i].replace('Explanation:', '').trim();
            questions.push({
                questionText,
                options: options.map(opt => ({
                    ...opt,
                    isCorrect: opt.label === correct ? 1 : 0
                })),
                explanation
            });
            break;
        }
    }
}

let phpCode = `<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KabridaharManagementModelExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10006;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $departmentId = DB::table('departments')->where('name', 'Management')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Kabridahar Management Model Exam', 
            'category_id' => $categoryId, 
            'department_id' => $departmentId,
            'total_time' => 180, 
            'is_active' => 1, 
            'created_by' => 1, 
            'created_at' => now(), 
            'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
`;

for (const q of questions) {
    phpCode += `            [
                'question_text' => '${q.questionText.replace(/'/g, "\\'")}',
                'answer' => '${q.options.find(o => o.isCorrect === 1)?.text.replace(/'/g, "\\'") || ''}',
                'explanation' => '${q.explanation.replace(/'/g, "\\'")}',
                'options' => [
`;
    for (const opt of q.options) {
        phpCode += `                    ['label' => '${opt.label}', 'text' => '${opt.text.replace(/'/g, "\\'")}', 'is_correct' => ${opt.isCorrect}],
`;
    }
    phpCode += `                ]
            ],
`;
}

phpCode += `        ];

        foreach ($questions as $qData) {
            $options = $qData['options'];
            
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
`;

fs.writeFileSync('C:/Users/PC/Documents/ofijan-backend/database/seeders/Academic/KabridaharManagementModelExamSeeder.php', phpCode);
