<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AwashBankExamSeeder extends Seeder
{
    /**
     * Transactional wrapper: the whole seed runs atomically, so a failure can
     * never leave the exam half-seeded (e.g. zero rows in exam_questions).
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->doRun();
        });
    }

    public function doRun(): void
    {
        $now = Carbon::now();
        $examTitle = 'Awash Bank Exam';
        
        // 1. Get or Create Category
        $categoryId = DB::table('exam_categories')->where('slug', 'job-exam')->value('id');
        if (! $categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Job Exam',
                'slug' => 'job-exam',
                'created_at' => $now,
                'updated_at' => $now
            ]);
        }
        
        // 2. Upsert Exam - update the existing row in place (stable id, so
        // attempts/results keep pointing at the same exam); insert only when absent.
        $existingExamId = DB::table('exams')->where('exam_title', $examTitle)->value('id');
        if ($existingExamId) {
            $examId = (int) $existingExamId;
            DB::table('exams')->where('id', $examId)->update([
                'category_id' => $categoryId,
                'is_active' => 1,
                'total_time' => 120,
                'updated_at' => $now,
            ]);
        } else {
            $examId = DB::table('exams')->insertGetId([
                'exam_title' => $examTitle,
                'category_id' => $categoryId,
                'department_id' => null, // Using null as department not specified
                'is_active' => 1,
                'total_time' => 120,
                'created_by' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]);
        }
        
        // 3. Questions Data (Essay type)
        $questions = [
            [
                'topic' => 'Banking Fundamentals',
                'text' => 'What are the major functions of banking?',
                'explanation' => 'Acceptance of deposit, Advancing loan, Creation of credit, Promote the use of check, Planning internal trade, Financing foreign trade, Remittance of fund, Agency service',
                'answer' => 'Acceptance of deposit, Advancing loan, Creation of credit, Promote the use of check, Planning internal trade, Financing foreign trade, Remittance of fund, Agency service',
                'question_type' => 'essay',
                'points' => 5
            ],
            [
                'topic' => 'Banker Qualities',
                'text' => 'What are major qualities of you as a banker?',
                'explanation' => 'Being honest to my for job, Being alert and awareness, Organized personality, Developed problem solving personality, Get adapted easily to the new function to make banking function, Being effective communicator with customer, Cooperative and professional personality infraction with customer (clients)',
                'answer' => 'Being honest to my for job, Being alert and awareness, Organized personality, Developed problem solving personality, Get adapted easily to the new function to make banking function, Being effective communicator with customer, Cooperative and professional personality infraction with customer (clients)',
                'question_type' => 'essay',
                'points' => 5
            ],
            [
                'topic' => 'Economic Concepts',
                'text' => 'Explain the difference between growth and development',
                'explanation' => 'Growth refers to increase in size and number (quantitative measure). Development refers to an improvement of circumstances with qualitative measure. Growth is measurable (height, staff numbers). Development includes overall changes including growth and other progressive changes. From economic point of view: Economic growth is increase in real national income or national output. Economic development is improvement in quality of life and living standard, concerned with how people are actually affected by actual living standards.',
                'answer' => 'Growth refers to increase in size and number (quantitative measure). Development refers to an improvement of circumstances with qualitative measure. Growth is measurable (height, staff numbers). Development includes overall changes including growth and other progressive changes. From economic point of view: Economic growth is increase in real national income or national output. Economic development is improvement in quality of life and living standard, concerned with how people are actually affected by actual living standards.',
                'question_type' => 'essay',
                'points' => 10
            ],
            [
                'topic' => 'Employee Contribution',
                'text' => 'In what way do you think you can make contribution to awash bank?',
                'explanation' => 'By being honest, By being effective worker, Act as agent of the bank (promote the bank to the public), By giving any of my effective effort for the bank, Deliver qualitative service for customer, Promote bank product and service, Build customer relationship, Maintain and manage existing account',
                'answer' => 'By being honest, By being effective worker, Act as agent of the bank (promote the bank to the public), By giving any of my effective effort for the bank, Deliver qualitative service for customer, Promote bank product and service, Build customer relationship, Maintain and manage existing account',
                'question_type' => 'essay',
                'points' => 5
            ],
            [
                'topic' => 'Financial Mathematics',
                'text' => 'If ABC company received Br 9000.00, 90 day 10% notes on October 4, 2018. What is due date of the note?',
                'explanation' => 'October 4 + 90 days = January 2, 2019. Calculation: October has 31 days, so from Oct 4 to Oct 31 = 27 days. November has 30 days, so Nov 1-30 = 30 days (total 57 days). December has 31 days, so Dec 1-31 = 31 days (total 88 days). Need 2 more days into January, so January 2, 2019.',
                'answer' => 'January 2, 2019',
                'question_type' => 'essay',
                'points' => 5
            ],
            [
                'topic' => 'Management Functions',
                'text' => 'What is the function of manager?',
                'explanation' => 'Planning, Organizing, Staffing, Leading (directing), Controlling',
                'answer' => 'Planning, Organizing, Staffing, Leading (directing), Controlling',
                'question_type' => 'essay',
                'points' => 5
            ],
            [
                'topic' => 'Banking Risks',
                'text' => 'What are threats of long-term banking?',
                'explanation' => 'Credit risk, Cyber security risk, Market risk, Compliance risk, Liquidity risk, Business risk, Open bank risk, Operational risk, Reputational risk',
                'answer' => 'Credit risk, Cyber security risk, Market risk, Compliance risk, Liquidity risk, Business risk, Open bank risk, Operational risk, Reputational risk',
                'question_type' => 'essay',
                'points' => 5
            ],
            [
                'topic' => 'Banker Responsibilities',
                'text' => 'What are duties of banker?',
                'explanation' => 'A. Obligation to honor the checks, B. Obligation to maintain secrecy of account, C. Having good relationship and trust with customers, D. Provide accurate, valid and complete information, E. Collecting and paying cash',
                'answer' => 'A. Obligation to honor the checks, B. Obligation to maintain secrecy of account, C. Having good relationship and trust with customers, D. Provide accurate, valid and complete information, E. Collecting and paying cash',
                'question_type' => 'essay',
                'points' => 5
            ]
        ];
        
        // 4. Insert Questions and Options
        // Idempotency map: question_text -> id for questions already linked to
        // this exam, so re-running seeds content updates instead of duplicates.
        $existingQuestions = DB::table('exam_questions')
            ->join('questions', 'questions.id', '=', 'exam_questions.question_id')
            ->where('exam_questions.exam_id', $examId)
            ->pluck('questions.id', 'questions.question_text');

        foreach ($questions as $qData) {
            if ($existingQuestions[$qData['text']] ?? null) {
                continue; // already seeded for this exam
            }
            // For essay questions, we don't need options, but we'll check if topic exists
            $topicId = DB::table('topics')->where('topic_name', $qData['topic'])->value('id');
            if (! $topicId) {
                $topicId = DB::table('topics')->insertGetId([
                    'topic_name' => $qData['topic'],
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }
            
            $questionId = DB::table('questions')->insertGetId([
                'topic_id' => $topicId,
                'question_text' => $qData['text'],
                'explanation' => $qData['explanation'],
                'answer' => $qData['answer'],
                'question_type' => $qData['question_type'],
                'approved' => 1,
                'points' => $qData['points'],
                'created_by' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]);
            
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => 0,
                'points' => $qData['points'],
            ]);
        }
    }
}
