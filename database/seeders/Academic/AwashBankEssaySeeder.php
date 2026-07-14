<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\EssayAnswer;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AwashBankEssaySeeder extends Seeder
{
    /**
     * Run the database seeds for Awash Bank Essay Questions
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Get or create the Job Exam category
        $category = ExamCategory::updateOrCreate(
            ['id' => 6],
            [
                'name' => 'Job Exam',
                'slug' => 'job-exam',
                'description' => 'Job Exam category',
                'time_limit_minutes' => null,
                'has_countdown' => '0',
                'countdown_type' => null,
                'is_real_exam' => '0',
                'encrypted_name' => null,
                'encrypted_description' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ]
        );

        // Create the essay exam
        $exam = Exam::updateOrCreate(
            ['id' => 5002],
            [
                'exam_title' => 'Awash Bank Job Entrance Test - Essay Questions',
                'total_time' => 90,
                'points_per_question' => 5,
                'category_id' => $category->id,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Create topic
        $topic = Topic::where('topic_name', 'Banking & Finance')->first();
        if (!$topic) {
            $topic = Topic::create([
                'topic_name' => 'Banking & Finance'
            ]);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Essay questions data with reference answers
        $essayQuestions = [
            [
                'exam_id' => $exam->id,
                'topic_id' => $topic->id,
                'question_text' => 'What are the major functions of banking?',
                'reference_answer' => 'The major functions of banking include:
1. Acceptance of deposit - Banks accept deposits from customers and provide safety for their money
2. Advancing loan - Banks provide loans to individuals and businesses for various purposes
3. Creation of credit - Banks create credit through the process of lending
4. Promote the use of checks - Banks facilitate check transactions for payments
5. Planning internal trade - Banks assist in planning and facilitating internal trade activities
6. Financing foreign trade - Banks provide financial services for international trade
7. Remittance of fund - Banks help in transferring funds from one place to another
8. Agency service - Banks act as agents for various financial services',
            ],
            [
                'exam_id' => $exam->id,
                'topic_id' => $topic->id,
                'question_text' => 'What are the major qualities you should have as a banker?',
                'reference_answer' => 'A banker should possess the following major qualities:
1. Being honest to the job - Maintaining integrity and ethical standards
2. Being alert and aware - Staying vigilant and attentive to details
3. Organized personality - Having good organizational skills
4. Developed problem-solving personality - Ability to identify and solve problems effectively
5. Ability to adapt easily to new functions - Being flexible and quick to learn new banking functions
6. Being an effective communicator with customers - Having excellent communication skills
7. Cooperative and professional personality in interaction with customers - Maintaining professionalism and cooperation',
            ],
            [
                'exam_id' => $exam->id,
                'topic_id' => $topic->id,
                'question_text' => 'Explain the difference between growth and development',
                'reference_answer' => 'Growth and development are distinct concepts:

Growth:
- Refers to increase in size and number
- Has quantitative measure
- Is measurable
- Example: Growth of a tree can be measured by height
- Organization growth can be measured by more staff or expansion
- From economic perspective: Economic growth is an increase in real national income or national output
- Measures total volume of goods and services produced in an economy

Development:
- Refers to improvement of circumstances
- Has qualitative measure
- Includes overall changes including growth and other progressive changes
- From economic perspective: Economic development is an improvement in the quality of life and living standards
- Concerned with how people are actually affected by actual living standards
- Focuses on the quality aspect rather than just quantity',
            ],
            [
                'exam_id' => $exam->id,
                'topic_id' => $topic->id,
                'question_text' => 'In what way do you think you can make a contribution to Awash Bank?',
                'reference_answer' => 'I can contribute to Awash Bank in the following ways:
1. By being honest - Maintaining ethical standards and integrity in all dealings
2. By being an effective worker - Performing duties efficiently and productively
3. Acting as an agent of the bank - Promoting the bank to the public and representing it professionally
4. By giving effective effort for the bank - Dedication and commitment to bank\'s success
5. Delivering qualitative service for customers - Providing excellent customer service
6. Promoting bank products and services - Actively marketing bank offerings
7. Building customer relationships - Establishing and maintaining good customer relations
8. Maintaining and managing existing accounts - Proper account management and customer retention',
            ],
            [
                'exam_id' => $exam->id,
                'topic_id' => $topic->id,
                'question_text' => 'What are the functions of a manager?',
                'reference_answer' => 'The functions of a manager include:
1. Planning - Setting objectives, developing strategies, and determining courses of action
2. Organizing - Arranging resources and structuring activities to achieve objectives
3. Staffing - Recruiting, selecting, training, and developing personnel
4. Leading (Directing) - Guiding, motivating, and supervising employees
5. Controlling - Monitoring performance, comparing results with goals, and taking corrective action',
            ],
            [
                'exam_id' => $exam->id,
                'topic_id' => $topic->id,
                'question_text' => 'What are the threats of long-term banking?',
                'reference_answer' => 'The major threats to long-term banking include:
1. Credit risk - Risk of borrowers defaulting on loans
2. Cyber security risk - Threat of digital attacks and data breaches
3. Market risk - Risk from changes in market conditions
4. Compliance risk - Risk of regulatory violations
5. Liquidity risk - Risk of not having sufficient liquid assets
6. Business risk - General business operation risks
7. Open banking risk - Risks associated with open banking initiatives
8. Operational risk - Risk from internal processes and systems failures
9. Reputational risk - Risk of damage to bank\'s reputation',
            ],
            [
                'exam_id' => $exam->id,
                'topic_id' => $topic->id,
                'question_text' => 'What are the duties of a banker?',
                'reference_answer' => 'The duties of a banker include:
A. Obligation to honor checks - Properly processing and honoring valid checks
B. Obligation to maintain secrecy of accounts - Protecting customer account information
C. Having good relationship and trust with customers - Building and maintaining customer trust
D. Providing accurate, valid and complete information - Ensuring information accuracy and completeness
E. Collecting and paying cash - Proper handling of cash transactions',
            ],
        ];

        // Delete existing essay questions for this exam to avoid duplicates
        $existingIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
        if ($existingIds->isNotEmpty()) {
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            Question::whereIn('id', $existingIds)->delete();
        }

        // Insert essay questions and reference answers
        foreach ($essayQuestions as $index => $questionData) {
            $question = Question::create([
                'exam_id' => $questionData['exam_id'],
                'topic_id' => $questionData['topic_id'],
                'question_text' => $questionData['question_text'],
                'question_image' => null,
                'question_type' => 'essay',
                'created_by' => 1,
                'approved' => true,
                'order_number' => $index + 1,
                'points' => 5,
                'explanation' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Create reference answer for the essay question
            EssayAnswer::create([
                'question_id' => $question->id,
                'reference_answer' => $questionData['reference_answer'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info("Seeded \"" . $exam->exam_title . "\" with " . count($essayQuestions) . " essay questions.");
    }
}
