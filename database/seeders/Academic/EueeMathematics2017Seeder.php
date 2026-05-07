<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EueeMathematics2017Seeder extends Seeder
{
    public function run(): void
    {
        // Create or get the exam category for EUEE
        $examCategory = ExamCategory::firstOrCreate([
            'category_name' => 'EUEE'
        ], [
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Create the exam for EUEE Mathematics 2017
        $exam = Exam::firstOrCreate([
            'exam_title' => 'EUEE Mathematics 2017'
        ], [
            'category_id' => $examCategory->id,
            'exam_type' => 'normal',
            'total_time' => 120, // 2 hours
            'points_per_question' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Parse and create questions
        $this->seedQuestions($exam);
    }

    private function seedQuestions($exam)
    {
        $questionsData = $this->parseQuestionsFromFile();
        
        foreach ($questionsData as $index => $questionData) {
            // Create or get topic
            $topic = Topic::firstOrCreate([
                'topic_name' => $questionData['topic']
            ], [
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Create the question
            $question = Question::create([
                'exam_id' => $exam->id,
                'topic_id' => $topic->id,
                'question_text' => $questionData['question'],
                'question_type' => 'multiple_choice',
                'points' => 1,
                'created_by' => 1,
                'approved' => true,
                'order_number' => $index + 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Create question options
            foreach ($questionData['options'] as $optionIndex => $optionText) {
                QuestionOption::create([
                    'question_id' => $question->id,
                    'option_text' => $optionText,
                    'is_correct' => ($optionIndex === $questionData['correct_answer']),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        $this->command->info("Seeded " . count($questionsData) . " EUEE Mathematics 2017 questions.");
    }

    private function parseQuestionsFromFile()
    {
        return [
            [
                'question' => 'Which one of the following functions is NOT a power function?',
                'options' => [
                    '$f(x)=x^{-3}/5$',
                    '$f(x)=\\sqrt{2}x^{3}/2$',
                    '$f(x)=\\pi x^{5}$',
                    '$f(x)=(\\sqrt{3})^{x}/2$'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Functions'
            ],
            [
                'question' => 'Let $f(x)=(1-2x)^{1/2}$. Then what is the value of $f\'(x)$?',
                'options' => [
                    '$1/\\sqrt{1-2x}$',
                    '$-1/2\\sqrt{1-2x}$',
                    '$1/2\\sqrt{1-2x}$',
                    '$-1/\\sqrt{1-2x}$'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Calculus'
            ],
            [
                'question' => 'Which statement describes the difference between scalar and vector quantities?',
                'options' => [
                    'Scalars only have direction; vectors only have magnitude.',
                    'Scalars only have magnitude; vectors have both magnitude and direction.',
                    'Scalars have magnitude and direction; vectors only have magnitude.',
                    'Scalars only have direction; vectors have both magnitude and direction.'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Vectors'
            ],
            [
                'question' => 'Consider the data: 1, 3, 7, 9, 11, 13, 18, 28. The coefficient of mean deviation about the median is:',
                'options' => [
                    '$1/4$',
                    '$8/5$',
                    '$5/8$',
                    '$1/2$'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Statistics'
            ],
            [
                'question' => 'Which one of the following is an irrational number?',
                'options' => [
                    '3.4000',
                    '$\\sqrt{0.04}$',
                    '1.16222...',
                    '$\\sqrt{29}$'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Real Numbers'
            ],
            [
                'question' => 'Which function represents the provided trigonometric graph for $-\\pi/2 \\le x \\le 5\\pi/2$?',
                'options' => [
                    '$y=\\sec x$',
                    '$y=\\sin x$',
                    '$y=\\csc x$',
                    '$y=\\cos x$'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Trigonometry'
            ],
            [
                'question' => 'Which statement defines favorable outcomes in a random experiment?',
                'options' => [
                    'The outcomes that ensure the occurrence of a particular result.',
                    'The outcomes that do not ensure the occurrence of a particular result.',
                    'All possible outcomes of the experiment.',
                    'The outcomes that are impossible to occur.'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Probability'
            ],
            [
                'question' => 'What is the value of $\\log_2 8 + \\log_2 4$?',
                'options' => [
                    '2',
                    '3',
                    '5',
                    '6'
                ],
                'correct_answer' => 2, // C
                'topic' => 'Logarithms'
            ],
            [
                'question' => 'Which of the following is a quadratic equation?',
                'options' => [
                    '$x^3 + 2x + 1 = 0$',
                    '$x^2 + 3x + 2 = 0$',
                    '$x + 1 = 0$',
                    '$2x + 3 = 0$'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Algebra'
            ],
            [
                'question' => 'Find the area of a circle with radius 7 cm.',
                'options' => [
                    '$44\\pi$ cm²',
                    '$49\\pi$ cm²',
                    '$14\\pi$ cm²',
                    '$21\\pi$ cm²'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Geometry'
            ],
            [
                'question' => 'Which of the following statement is true about a relation?',
                'options' => [
                    'Domain and range are equal.',
                    'Range is the set of first coordinates.',
                    'Domain is the set of second coordinates.',
                    'A relation from A to B is a subset of $A \\times B$.'
                ],
                'correct_answer' => 3, // D
                'topic' => 'Relations'
            ],
            [
                'question' => 'Decomposition of $(2x-3)/(x^2+x-2)$?',
                'options' => [
                    '$\\frac{5/3}{x+2} + \\frac{1/3}{x-1}$',
                    '$\\frac{7/3}{x+2} - \\frac{1/3}{x-1}$',
                    '$\\frac{1}{x+2} + \\frac{1}{x-1}$',
                    '$\\frac{2}{x+2} - \\frac{1}{x-1}$'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Partial Fractions'
            ],
            [
                'question' => 'Average rate of change of $g(x)=x^3-2x$ over $1 \\le x \\le 6$?',
                'options' => [
                    '203/5',
                    '41',
                    '37/5',
                    '46'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Calculus'
            ],
            [
                'question' => 'Inverse of the matrix $\\begin{pmatrix} 1 & -1 & 2 \\\\ 1 & 0 & 1 \\\\ 3 & 1 & 3 \\end{pmatrix}$?',
                'options' => [
                    '$\\begin{pmatrix} -1 & 5 & -1 \\\\ 0 & -3 & 1 \\\\ 1 & -4 & 1 \\end{pmatrix}$',
                    'Option B',
                    'Option C',
                    'No inverse exists'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Matrices'
            ],
            [
                'question' => '$43 \\times 10^8 \\times 10^{-5}$ in standard form?',
                'options' => [
                    '$4.3 \\times 10^4$',
                    '$4.3 \\times 10^3$',
                    '$4.3 \\times 10^2$',
                    '$43 \\times 10^3$'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Number Systems'
            ],
            [
                'question' => 'Volume of square pyramid (base side 6cm, lateral faces equilateral)?',
                'options' => [
                    '$36\\sqrt{2}$',
                    '$12\\sqrt{2}$',
                    '$18\\sqrt{2}$',
                    '$24\\sqrt{2}$'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Geometry'
            ],
            [
                'question' => 'Profit objective function $Z=1800x+2000y$ subject to production?',
                'options' => [
                    '$Z=1800x+2000y$',
                    'Option B',
                    'Option C',
                    'Option D'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Linear Programming'
            ],
            [
                'question' => 'Which distribution is multimodal?',
                'options' => [
                    '1, 2, 2, 3',
                    '1, 1, 2, 2, 3, 3',
                    '1, 2, 3, 4',
                    '5, 5, 5, 5'
                ],
                'correct_answer' => 1, // B
                'topic' => 'Statistics'
            ],
            [
                'question' => 'Equation of line through (-2, 5) with slope 1/2?',
                'options' => [
                    '$2y-x-12=0$',
                    '$y=2x+12$',
                    '$2y+x=5$',
                    '$y=(1/2)x+5$'
                ],
                'correct_answer' => 0, // A
                'topic' => 'Geometry'
            ]
        ];
    }
}
