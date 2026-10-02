<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MidwiferyLicensureExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10103;
        $courseId = 1004;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id') ?? 2;
        $midwiferyDeptId = DB::table('departments')->where('topic_name', 'Midwifery')->whereNull('deleted_at')->value('id');

        if (!$midwiferyDeptId) {
            $this->command->error('Midwifery department not found!');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            'id' => $courseId,
            'code' => 'MID-502',
            'name' => 'Midwifery Licensure Exam Preparation (2019)',
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('course_department')->insertOrIgnore([
            'course_id' => $courseId,
            'department_id' => $midwiferyDeptId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Created/verified course: Midwifery Licensure Exam Preparation (MID-502).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Midwifery Licensure Examination (Hidar 2012/December 2019)',
            'description' => 'Ethiopian Health Professionals Licensure Examination - Midwifery, Hidar 2012/December 2019, Part One and Part Two. 100-item MCQ; only 6 fully recovered from the severely garbled scanned source.',
            'category_id' => $categoryId,
            'department_id' => $midwiferyDeptId,
            'course_id' => $courseId,
            'total_time' => 150,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('question_options')->whereIn('question_id', $questionIds)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();
        DB::table('exam_questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => 'A midwife taught a woman an exercise in which she has to contract her muscles as if she was ceasing urination. What kind of exercise was she doing?',
                'answer' => 'A. Kegel\'s exercise',
                'explanation' => 'Kegel (pelvic floor) exercises contract the pubococcygeus muscle as if stopping the urine stream, and are used to strengthen the pelvic floor.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Kegel\'s exercise', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Rectal exercise', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pelvic exercise', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Psoas exercise', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A woman was brought to the emergency room after having a convulsion. Her relatives witnessed about one episode of convulsion at the scene. On examination she was unconscious, with a blood pressure of 130/90 mmHg, pulse rate of 110 beats per minute and respiratory rate of 18 breaths per minute. What would be the best initial management for this woman?',
                'answer' => 'D. Start loading dose of MgSO4',
                'explanation' => 'The convulsion with hypertension and unconsciousness indicates eclampsia; the best initial management is a loading dose of magnesium sulfate to control and prevent further convulsions.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Shout for help', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Provide nasal oxygen', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Send laboratory investigation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Start loading dose of MgSO4', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 38-year-old primigravida lady presented with pushing down of 6 hours duration at a gestational age of 37 weeks. She was diagnosed with a twin pregnancy and had ANC follow up. Physical examination revealed: fundal height 42 cm, single fetal heart rate of 144 beats per minute, engagement 0/5, presentation of both twins cephalic, cervical dilatation of 3 cm and 3 contractions over 10 minutes lasting 35-40 seconds. Plain film of the abdomen revealed that the head of both twins is at the same level. What is the most likely management for this woman?',
                'answer' => 'A. Prepare for caesarean section',
                'explanation' => 'Simultaneous engagement of both twin heads (locked twins) prevents vaginal delivery and is an indication for caesarean section.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prepare for caesarean section', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Advise to ambulate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administer tocolytic drugs', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Admit and follow progress of labor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman presented with symptoms suspecting diabetes mellitus. What diagnostic criterion satisfies the diagnosis of diabetes mellitus?',
                'answer' => 'A. Two-hour post load glucose level of 210 mg/dl',
                'explanation' => 'A 2-hour post-load plasma glucose of 210 mg/dl (equal to or above 200 mg/dl) satisfies the diagnostic criterion for diabetes mellitus; a fasting glucose of 110 mg/dl is only impaired fasting glucose.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Two-hour post load glucose level of 210 mg/dl', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Fasting plasma glucose of 110 mg/dl', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Decreased urination', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Loss of appetite', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A couple who has planned to conceive consulted a midwife for adequacy of the woman nutritional status for pregnancy. The woman weighs 40 kg and measures 150 cm height. What is true about the nutritional status of this woman?',
                'answer' => 'C. Higher weight gain is required',
                'explanation' => 'BMI = 40 / (1.5 x 1.5) = 17.8 kg/m2, which is underweight (<18.5), so a higher gestational weight gain is required.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The BMI measures 16.8 kg/m2', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Maintain the current weight gain', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Higher weight gain is required', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'She should avoid intake of high protein foods', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 28-year-old married affluent engineer got pregnant despite her plan of conceiving a baby after completing her third degree education. What type of pregnancy is this couple facing?',
                'answer' => 'A. Unwanted but supported pregnancy',
                'explanation' => 'Because the pregnancy occurred against the couple plan, it is unwanted; however, being married and affluent, the pregnancy is financially and socially supported.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Unwanted but supported pregnancy', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Unwanted and unsupported pregnancy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Wanted and supported pregnancy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Wanted and unsupported pregnancy', 'is_correct' => 0],
                ]
            ],
        ];

        $order = 0;
        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (!$questionId) {
                $this->command->error("Failed to insert question: " . $q['question_text']);
                continue;
            }
            foreach ($q['options'] as $option) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $option['option_label'],
                    'option_text' => $option['option_text'],
                    'is_correct' => $option['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $order++;
        }
        $this->command->info('Midwifery Licensure Exam (2019) created with ' . count($questions) . ' questions.');
    }
}
