<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MidwiferyExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10035;
        $courseId = 239;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id') ?? 2;
        $departmentId = 32; // Midwifery
        $userId = DB::table('users')->value('id') ?? 1;

        // Create course
        DB::table('courses')->insertOrIgnore([
            'id' => $courseId,
            'name' => 'Midwifery Exit Exam Preparation',
            'code' => 'MID-501',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Upsert exam
        DB::table('exams')->updateOrInsert(
            ['id' => $examId],
            [
                'exam_title' => 'BSc Midwifery National Exit Examination',
                'description' => '100 blueprint-aligned MCQs covering Patient Care, Scholar, Leadership & Management, Health Promotion & Disease Prevention, and Professionalism.',
                'total_time' => 180,
                'department_id' => $departmentId,
                'course_id' => $courseId,
                'category_id' => $categoryId,
                'is_active' => true,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Clean up previous questions for idempotency
        $oldQuestionIds = DB::table('exam_questions')
            ->where('exam_id', $examId)
            ->pluck('question_id');
        if ($oldQuestionIds->isNotEmpty()) {
            DB::table('question_options')->whereIn('question_id', $oldQuestionIds)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();
            DB::table('exam_questions')->where('exam_id', $examId)->delete();
        }

        $order = 0;

        $questions = [
            // ═══════════════════════════════════════════════════════
            // DOMAIN 1 — PATIENT CARE
            // A. PRECONCEPTION CARE (Q1–Q3)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'A 25-year-old woman planning her first pregnancy visits a midwife for preconception counseling. Which assessment is most important for identifying potentially modifiable pregnancy risks?',
                'answer' => 'B. Medical, obstetric, medication, nutritional, and lifestyle history',
                'explanation' => 'A comprehensive preconception history identifies medical conditions, medications, nutritional deficiencies, harmful substances, previous pregnancy problems, and other modifiable risks.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Preferred sleeping position', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Medical, obstetric, medication, nutritional, and lifestyle history', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Favorite type of food', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Preferred delivery position', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman planning pregnancy asks why folic acid is recommended before conception. The best explanation is that folic acid helps reduce the risk of:',
                'answer' => 'A. Neural tube defects',
                'explanation' => 'Adequate folate before conception and during early pregnancy reduces the risk of fetal neural tube defects.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Neural tube defects', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Gestational hypertension in every pregnancy', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Postpartum hemorrhage', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Shoulder dystocia', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman with diabetes plans to become pregnant. Which intervention is particularly important before conception?',
                'answer' => 'B. Optimize glycemic control before pregnancy',
                'explanation' => 'Optimizing glycemic control before conception reduces maternal and fetal complications associated with poorly controlled diabetes.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Stop all medical follow-up', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Optimize glycemic control before pregnancy', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Avoid folic acid', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Delay counseling until labor', 'is_correct' => 0],
                ],
            ],

            // B. REPRODUCTIVE HEALTH (Q4–Q8)
            [
                'question_text' => 'Which principle is fundamental to respectful reproductive healthcare?',
                'answer' => 'B. The woman receives information and participates in informed decisions',
                'explanation' => 'Respect for autonomy, informed decision-making, privacy, confidentiality, and dignity are fundamental principles of reproductive healthcare.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The provider makes all decisions without the woman', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The woman receives information and participates in informed decisions', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Confidentiality is optional', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Services should be provided only to married women', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A sexually active woman asks how she can reduce her risk of acquiring sexually transmitted infections. Which advice is most appropriate?',
                'answer' => 'A. Use condoms correctly and consistently and consider appropriate testing',
                'explanation' => 'Correct and consistent condom use, appropriate testing, vaccination where indicated, and partner management reduce STI transmission.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Use condoms correctly and consistently and consider appropriate testing', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Avoid all vaccinations', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Treat symptoms without testing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Share medication with partners', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman is diagnosed with an STI. Which additional intervention is important?',
                'answer' => 'B. Appropriate partner notification and management',
                'explanation' => 'Appropriate partner management reduces reinfection and further transmission.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ignore the sexual partner', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Appropriate partner notification and management', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Stop all follow-up', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Avoid counseling', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A pregnant woman quietly tells the midwife that her partner has physically assaulted her. What is the most appropriate initial response?',
                'answer' => 'B. Provide a safe, private, nonjudgmental environment and assess immediate safety',
                'explanation' => 'Survivors require privacy, confidentiality, nonjudgmental communication, safety assessment, and appropriate referral/support.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Blame her for remaining in the relationship', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Provide a safe, private, nonjudgmental environment and assess immediate safety', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Immediately confront the partner', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Tell other patients', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman with a history of female genital mutilation presents during pregnancy. Which approach is most appropriate?',
                'answer' => 'A. Provide respectful care, assess complications, and offer appropriate counseling and support',
                'explanation' => 'Women affected by FGM should receive respectful, nonjudgmental care, with assessment and management of possible obstetric and gynecologic complications.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Provide respectful care, assess complications, and offer appropriate counseling and support', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Shame the woman', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Refuse maternity care', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ignore possible obstetric complications', 'is_correct' => 0],
                ],
            ],

            // C. FAMILY PLANNING (Q9–Q15)
            [
                'question_text' => 'A woman asks which contraceptive method she should use. What should the midwife do first?',
                'answer' => 'B. Assess her reproductive goals, medical history, preferences, and eligibility',
                'explanation' => 'Family-planning counseling should be individualized and based on reproductive intentions, preferences, medical eligibility, and informed choice.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Choose the method for her', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Assess her reproductive goals, medical history, preferences, and eligibility', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Recommend sterilization to everyone', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Refuse to discuss alternatives', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Combined oral contraceptives primarily prevent pregnancy by:',
                'answer' => 'B. Suppressing ovulation and producing additional contraceptive effects',
                'explanation' => 'Combined hormonal contraceptives primarily inhibit ovulation and also alter cervical mucus and the endometrium.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Consistently stimulating ovulation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Suppressing ovulation and producing additional contraceptive effects', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Causing permanent infertility', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Destroying the uterus', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman wants a highly effective contraceptive method that does not require daily action. Which option fits this preference?',
                'answer' => 'A. Long-acting reversible contraception',
                'explanation' => 'Long-acting reversible contraceptive methods provide highly effective contraception without requiring daily adherence.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Long-acting reversible contraception', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Calendar method only', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Withdrawal only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Daily oral medication', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman considering an intrauterine contraceptive asks whether it protects against sexually transmitted infections. The best response is:',
                'answer' => 'B. It is highly effective for pregnancy prevention but does not provide STI protection',
                'explanation' => 'Intrauterine contraception is highly effective for pregnancy prevention but does not protect against STIs.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'All intrauterine methods prevent STIs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is highly effective for pregnancy prevention but does not provide STI protection', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'It eliminates HIV risk', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It replaces condom use in all circumstances', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman seeks contraception after unprotected intercourse. The midwife should:',
                'answer' => 'A. Explain available emergency contraceptive options and timing',
                'explanation' => 'Emergency contraception should be discussed promptly because effectiveness depends partly on timing and method.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Explain available emergency contraceptive options and timing', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Tell her emergency contraception never works', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Wait until pregnancy symptoms develop', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Automatically prescribe long-term contraception without consent', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For lactational amenorrhea to provide contraceptive protection, which combination is essential?',
                'answer' => 'A. Exclusive or nearly exclusive breastfeeding, amenorrhea, and an infant younger than six months',
                'explanation' => 'The lactational amenorrhea method requires all three criteria to be present.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Exclusive or nearly exclusive breastfeeding, amenorrhea, and an infant younger than six months', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Any breastfeeding regardless of menstruation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Breastfeeding for any number of years', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Formula feeding only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman has several contraceptive options available and is medically eligible for several methods. The best counseling approach is to:',
                'answer' => 'B. Provide balanced information and support her informed choice',
                'explanation' => 'Client-centered counseling supports informed choice and respects the woman\'s reproductive goals and preferences.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Select the cheapest method without asking her', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Provide balanced information and support her informed choice', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Select the method preferred by the provider', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Refuse to explain side effects', 'is_correct' => 0],
                ],
            ],

            // D. ANTENATAL CARE (Q16–Q31)
            [
                'question_text' => 'At the first antenatal visit, which assessment is most appropriate?',
                'answer' => 'B. Comprehensive maternal history, physical examination, gestational assessment, and relevant investigations',
                'explanation' => 'Initial ANC should establish maternal and pregnancy baseline status and identify risk factors.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Only fetal sex', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Comprehensive maternal history, physical examination, gestational assessment, and relevant investigations', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Only maternal weight', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Only blood pressure', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Accurate determination of gestational age is important because it helps guide:',
                'answer' => 'A. Timing of antenatal care, screening, and management decisions',
                'explanation' => 'Gestational age is essential for interpreting fetal growth, screening, and timing of interventions.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Timing of antenatal care, screening, and management decisions', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Maternal hair growth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Blood group inheritance', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Breast size', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why should blood pressure be measured routinely during antenatal visits?',
                'answer' => 'A. To detect hypertensive disorders of pregnancy',
                'explanation' => 'Blood pressure measurement is fundamental for identifying hypertensive disorders that can threaten maternal and fetal health.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To detect hypertensive disorders of pregnancy', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'To determine fetal sex', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To diagnose dental caries', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To determine cervical length directly', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A pregnant woman at 34 weeks reports severe headache and visual disturbance. Her blood pressure is markedly elevated. What is the priority?',
                'answer' => 'B. Urgently evaluate for severe hypertensive disease',
                'explanation' => 'Severe headache, visual symptoms, and marked hypertension are warning signs requiring urgent assessment for severe preeclampsia.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reassure her and schedule routine follow-up', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Urgently evaluate for severe hypertensive disease', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Recommend exercise at home', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Delay assessment until labor', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A pregnant woman has pallor, fatigue, and laboratory evidence of anemia. Which intervention is commonly appropriate?',
                'answer' => 'A. Iron supplementation and assessment of the cause',
                'explanation' => 'Iron deficiency is common in pregnancy and should be treated while the underlying cause is assessed.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Iron supplementation and assessment of the cause', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Stop nutritional counseling', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Restrict all iron-containing foods', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Avoid follow-up', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Folate supplementation during pregnancy is particularly important because folate is required for:',
                'answer' => 'A. DNA synthesis and cell division',
                'explanation' => 'Folate is essential for DNA synthesis and rapidly dividing tissues, including developing fetal tissues.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'DNA synthesis and cell division', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Tooth eruption only', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Muscle contraction only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Hearing development only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The fetal heart rate is assessed during antenatal and intrapartum care primarily to:',
                'answer' => 'A. Evaluate fetal well-being',
                'explanation' => 'Fetal heart-rate assessment provides information about fetal condition.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Evaluate fetal well-being', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Determine maternal blood group', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Diagnose maternal anemia', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Determine fetal sex', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Serial measurement of symphysis-fundal height is useful for:',
                'answer' => 'A. Monitoring fetal growth and identifying possible growth abnormalities',
                'explanation' => 'Serial fundal-height measurements can help identify abnormal fetal growth or inaccurate gestational dating.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Monitoring fetal growth and identifying possible growth abnormalities', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Diagnosing all fetal anomalies', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Measuring maternal hemoglobin', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Determining maternal blood group', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An Rh-negative pregnant woman requires assessment for possible Rh sensitization because maternal antibodies can:',
                'answer' => 'A. Affect an Rh-positive fetus',
                'explanation' => 'Maternal anti-D antibodies can cross the placenta and cause hemolytic disease in an Rh-positive fetus.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Affect an Rh-positive fetus', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Cause maternal tooth decay', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Prevent labor', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Increase maternal height', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which pregnancy symptom should prompt urgent assessment?',
                'answer' => 'B. Vaginal bleeding',
                'explanation' => 'Vaginal bleeding during pregnancy can indicate serious complications and warrants prompt assessment.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Mild increase in appetite', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Vaginal bleeding', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Normal fetal movement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mild physiologic breast tenderness', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A pregnant woman asks about infection prevention. Which intervention is appropriate?',
                'answer' => 'A. Appropriate vaccination, hygiene, screening, and infection prevention measures',
                'explanation' => 'Infection prevention during pregnancy includes appropriate vaccination, hygiene, screening, and evidence-based treatment.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Appropriate vaccination, hygiene, screening, and infection prevention measures', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Avoid all medical assessment', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Stop hand hygiene', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Take antibiotics routinely without indication', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Gestational diabetes is clinically important because uncontrolled maternal hyperglycemia can increase the risk of:',
                'answer' => 'A. Maternal and fetal complications',
                'explanation' => 'Gestational diabetes is associated with multiple maternal and fetal complications, particularly when poorly controlled.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Maternal and fetal complications', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Permanent maternal blindness in every case', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Mandatory preterm delivery in every pregnancy', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Fetal sex abnormalities', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A fetus measures significantly smaller than expected for gestational age. Which condition should be considered?',
                'answer' => 'A. Fetal growth restriction',
                'explanation' => 'Fetal size below expected standards requires assessment for fetal growth restriction and its causes.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fetal growth restriction', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Normal growth in every case', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Maternal anemia only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Placenta previa in every case', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Effective antenatal counseling should:',
                'answer' => 'A. Encourage questions and shared decision-making',
                'explanation' => 'Effective counseling is respectful, culturally responsive, two-way, and supports informed decision-making.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Encourage questions and shared decision-making', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Provide instructions without allowing questions', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ignore cultural concerns', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Avoid discussing danger signs', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman at late pregnancy reports a marked reduction in fetal movement compared with the usual pattern. What should the midwife advise?',
                'answer' => 'A. Seek prompt assessment',
                'explanation' => 'Reduced fetal movement can indicate fetal compromise and requires prompt assessment.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Seek prompt assessment', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Wait several days', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Exercise vigorously', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ignore the change', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A pregnant woman develops a condition beyond the capability of the primary facility. The midwife should:',
                'answer' => 'A. Stabilize as appropriate and arrange timely referral',
                'explanation' => 'Timely recognition, stabilization, communication, and referral are essential components of safe maternity care.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Stabilize as appropriate and arrange timely referral', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Keep the patient without consultation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Delay referral until complications worsen', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Discharge without instructions', 'is_correct' => 0],
                ],
            ],

            // E. LABOR AND DELIVERY (Q32–Q49)
            [
                'question_text' => 'Which finding supports the diagnosis of true labor?',
                'answer' => 'A. Progressive cervical change associated with regular contractions',
                'explanation' => 'True labor is characterized by regular contractions producing progressive cervical effacement and dilation.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Progressive cervical change associated with regular contractions', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Irregular contractions without cervical change', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Absence of contractions', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Only increased appetite', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The first stage of labor extends from:',
                'answer' => 'A. Onset of true labor to complete cervical dilation',
                'explanation' => 'The first stage ends when the cervix reaches complete dilation.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Onset of true labor to complete cervical dilation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Complete dilation to delivery of placenta', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Birth of the baby to two hours postpartum', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Placental delivery to discharge', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The main purpose of a labor monitoring chart is to:',
                'answer' => 'A. Monitor labor progress and identify abnormalities early',
                'explanation' => 'Systematic labor monitoring helps detect abnormal progress and maternal or fetal compromise.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Monitor labor progress and identify abnormalities early', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Determine fetal sex', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Diagnose anemia', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Determine maternal blood group', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The most common fetal presentation at term is:',
                'answer' => 'A. Cephalic',
                'explanation' => 'Cephalic presentation, particularly vertex presentation, is the commonest presentation at term.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cephalic', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Shoulder', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Brow', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Transverse lie', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During vaginal examination, the fetal occiput is identified as the presenting landmark. This information primarily helps determine:',
                'answer' => 'A. Fetal position',
                'explanation' => 'The relationship of the fetal occiput to the maternal pelvis determines fetal position.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fetal position', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Maternal blood group', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Placental weight', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Maternal hemoglobin', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which intervention may help a woman cope with labor pain?',
                'answer' => 'A. Breathing techniques, movement, massage, and continuous support',
                'explanation' => 'Non-pharmacological methods and continuous support can improve coping and the childbirth experience.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Breathing techniques, movement, massage, and continuous support', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Isolation from support persons', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Preventing all movement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Withholding information', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The second stage of labor begins with:',
                'answer' => 'A. Complete cervical dilation',
                'explanation' => 'The second stage begins at complete cervical dilation and ends with birth of the baby.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Complete cervical dilation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Onset of pregnancy', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Placental separation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Delivery of the placenta', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The third stage of labor extends from:',
                'answer' => 'A. Birth of the baby to delivery of the placenta',
                'explanation' => 'The third stage begins after birth and ends with delivery of the placenta.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Birth of the baby to delivery of the placenta', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Onset of contractions to full dilation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Placental delivery to six weeks postpartum', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Birth to one year postpartum', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The principal purpose of administering a prophylactic uterotonic after birth is to:',
                'answer' => 'A. Reduce the risk of postpartum hemorrhage',
                'explanation' => 'Uterotonics promote uterine contraction and reduce postpartum hemorrhage risk.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reduce the risk of postpartum hemorrhage', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Increase blood loss', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Delay placental separation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Stop uterine contraction', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman develops heavy vaginal bleeding immediately after delivery and the uterus is boggy. What is the most likely cause?',
                'answer' => 'A. Uterine atony',
                'explanation' => 'Uterine atony is a major cause of postpartum hemorrhage and typically presents with a soft or boggy uterus.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Uterine atony', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Ectopic pregnancy', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Hyperemesis gravidarum', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Placenta previa before labor', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman has postpartum hemorrhage from suspected uterine atony. What is an appropriate immediate action?',
                'answer' => 'A. Call for help, assess the patient, massage the uterus, and initiate appropriate hemorrhage management',
                'explanation' => 'Postpartum hemorrhage is an emergency requiring immediate coordinated assessment and treatment.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Call for help, assess the patient, massage the uterus, and initiate appropriate hemorrhage management', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Leave the patient alone', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Wait for spontaneous resolution', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Encourage ambulation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'After delivery of the fetal head, the shoulders fail to deliver with routine traction. Which emergency should be suspected?',
                'answer' => 'A. Shoulder dystocia',
                'explanation' => 'Failure of the shoulders to deliver after the head is a classic presentation of shoulder dystocia.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Shoulder dystocia', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Placenta previa', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Hyperemesis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ectopic pregnancy', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When shoulder dystocia is recognized, the midwife should:',
                'answer' => 'A. Call for assistance and initiate established obstetric maneuvers',
                'explanation' => 'Shoulder dystocia is an obstetric emergency requiring immediate assistance and appropriate maneuvers while avoiding excessive traction.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Call for assistance and initiate established obstetric maneuvers', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Apply excessive downward traction on the fetal head', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Wait without intervention', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ask the mother to leave the delivery room', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A term fetus is confirmed to be in breech presentation. The appropriate management is to:',
                'answer' => 'A. Assess the clinical circumstances and develop an evidence-based delivery plan',
                'explanation' => 'Breech presentation requires individualized assessment and appropriate planning based on clinical circumstances and available expertise.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Assess the clinical circumstances and develop an evidence-based delivery plan', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Assume uncomplicated vaginal birth is always appropriate', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ignore the presentation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Delay assessment until after birth', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A laboring woman\'s fetal monitoring shows a concerning fetal heart-rate pattern. What is the priority?',
                'answer' => 'A. Assess the fetus and mother promptly and initiate appropriate intrauterine/resuscitative measures',
                'explanation' => 'Abnormal fetal heart-rate patterns require prompt assessment and appropriate intervention to prevent fetal compromise.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Assess the fetus and mother promptly and initiate appropriate intrauterine/resuscitative measures', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Ignore the tracing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Continue routine care without reassessment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Discharge the woman', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman\'s cervical dilation has failed to progress despite adequate contractions and appropriate observation. The midwife should:',
                'answer' => 'A. Reassess maternal and fetal status and identify the cause of abnormal labor progress',
                'explanation' => 'Abnormal labor progress requires systematic assessment of contractions, fetal factors, pelvic factors, and maternal/fetal condition.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reassess maternal and fetal status and identify the cause of abnormal labor progress', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Ignore the finding', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Automatically discharge her', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Stop fetal monitoring', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Routine episiotomy for every vaginal birth is:',
                'answer' => 'A. Not routinely indicated',
                'explanation' => 'Episiotomy should be performed selectively when clinically indicated rather than routinely.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Not routinely indicated', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Mandatory', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Required for all primigravidas', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Required for all multiparas', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman in labor asks the midwife to explain what is happening. The best response is to:',
                'answer' => 'A. Provide clear, respectful information and involve her in decisions whenever possible',
                'explanation' => 'Respectful maternity care includes communication, dignity, informed participation, privacy, and support.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Provide clear, respectful information and involve her in decisions whenever possible', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Refuse to communicate', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Tell her she has no right to ask questions', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ignore her preferences', 'is_correct' => 0],
                ],
            ],

            // F. POSTNATAL CARE (Q50–Q57)
            [
                'question_text' => 'During the immediate postpartum period, which assessment is particularly important?',
                'answer' => 'A. Maternal vital signs, uterine tone, vaginal bleeding, and general condition',
                'explanation' => 'Early postpartum assessment focuses on detecting hemorrhage, infection, hypertension, and other complications.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Maternal vital signs, uterine tone, vaginal bleeding, and general condition', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Hair color', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Dental alignment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Visual acuity only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A postpartum uterus is soft and enlarged with ongoing bleeding. What should the midwife do?',
                'answer' => 'A. Immediately assess and manage possible uterine atony',
                'explanation' => 'A boggy uterus with bleeding strongly suggests uterine atony and requires prompt intervention.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Immediately assess and manage possible uterine atony', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Ignore the finding', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Encourage the mother to sleep', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Delay reassessment for several hours', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A postpartum woman develops fever, uterine tenderness, and foul-smelling lochia. Which condition should be suspected?',
                'answer' => 'A. Postpartum uterine infection',
                'explanation' => 'Fever, uterine tenderness, and foul-smelling lochia are concerning for postpartum infection.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Postpartum uterine infection', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Normal postpartum recovery', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Physiologic lactation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Normal lochia only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A healthy mother and newborn are stable after birth. Which intervention supports successful breastfeeding?',
                'answer' => 'A. Early skin-to-skin contact and breastfeeding support',
                'explanation' => 'Early skin-to-skin contact and breastfeeding support promote breastfeeding initiation and maternal-newborn bonding.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Early skin-to-skin contact and breastfeeding support', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Routine separation without indication', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Delaying breastfeeding for several days', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Giving unnecessary formula routinely', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A breastfeeding mother reports painful nipples. The midwife should first assess:',
                'answer' => 'A. Positioning and attachment',
                'explanation' => 'Poor positioning and attachment are common causes of nipple pain and ineffective milk transfer.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Positioning and attachment', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Maternal height', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Infant hair color', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Maternal blood group only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A mother reports persistent sadness, loss of interest, poor sleep unrelated to infant feeding, and feelings of worthlessness. What should the midwife do?',
                'answer' => 'A. Assess further for postpartum depression and safety concerns',
                'explanation' => 'Persistent depressive symptoms require assessment and appropriate referral/support, including evaluation of self-harm risk.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Assess further for postpartum depression and safety concerns', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Tell her this is always normal', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ignore the symptoms', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Stop all postpartum care', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A postpartum woman asks when she should begin discussing contraception. The best response is:',
                'answer' => 'A. Contraceptive counseling can begin during pregnancy and continue postpartum',
                'explanation' => 'Early counseling allows women to make informed reproductive decisions and choose an appropriate postpartum method.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Contraceptive counseling can begin during pregnancy and continue postpartum', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Only after menstruation returns', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Only after another pregnancy', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Never', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which postpartum symptom requires urgent evaluation?',
                'answer' => 'A. Heavy vaginal bleeding with dizziness',
                'explanation' => 'Heavy bleeding with dizziness may indicate significant postpartum hemorrhage and requires urgent intervention.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Heavy vaginal bleeding with dizziness', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Mild fatigue', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Normal uterine cramping during breastfeeding', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mild breast fullness', 'is_correct' => 0],
                ],
            ],

            // G. GYNECOLOGY (Q58–Q65)
            [
                'question_text' => 'A woman presents with persistent abnormal uterine bleeding. The first step is to:',
                'answer' => 'A. Assess the history, pregnancy status, hemodynamic condition, and likely causes',
                'explanation' => 'Abnormal uterine bleeding requires systematic assessment, beginning with pregnancy exclusion and evaluation of severity and causes.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Assess the history, pregnancy status, hemodynamic condition, and likely causes', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Assume it is normal', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Prescribe medication without assessment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ignore the bleeding', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman of reproductive age presents with amenorrhea, unilateral lower abdominal pain, and vaginal bleeding. Which diagnosis must be considered urgently?',
                'answer' => 'A. Ectopic pregnancy',
                'explanation' => 'Amenorrhea, abdominal pain, and vaginal bleeding in early pregnancy are classic warning features of ectopic pregnancy.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ectopic pregnancy', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Normal menstruation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Menopause', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Vaginal candidiasis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A pregnant woman develops severe abdominal pain, dizziness, pallor, and signs of shock. What is the priority?',
                'answer' => 'A. Emergency stabilization and referral/definitive management for possible ruptured ectopic pregnancy',
                'explanation' => 'Ruptured ectopic pregnancy can cause life-threatening internal hemorrhage and requires immediate emergency management.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Emergency stabilization and referral/definitive management for possible ruptured ectopic pregnancy', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Routine outpatient review', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Oral vitamins only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Wait for symptoms to disappear', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman after pregnancy loss has heavy bleeding and retained products are suspected. The priority is to:',
                'answer' => 'A. Assess hemodynamic status and provide appropriate emergency management',
                'explanation' => 'Complications following pregnancy loss can cause severe hemorrhage or infection and require prompt assessment.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Assess hemodynamic status and provide appropriate emergency management', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Ignore the bleeding', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Delay assessment for several days', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Discharge without instructions', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The main purpose of cervical cancer screening is to:',
                'answer' => 'A. Detect precancerous or early abnormal changes before invasive cancer develops',
                'explanation' => 'Screening aims to identify cervical precancer and early disease when treatment can prevent progression or improve outcomes.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Detect precancerous or early abnormal changes before invasive cancer develops', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Diagnose all breast diseases', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Prevent all STIs', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Determine fetal sex', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A woman has lower abdominal pain, fever, abnormal vaginal discharge, and cervical motion tenderness. Which condition should be considered?',
                'answer' => 'A. Pelvic inflammatory disease',
                'explanation' => 'Pelvic pain with fever, discharge, and cervical motion tenderness is concerning for pelvic inflammatory disease.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pelvic inflammatory disease', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Normal ovulation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Physiologic pregnancy', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Menopause', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Dysmenorrhea refers to:',
                'answer' => 'A. Painful menstruation',
                'explanation' => 'Dysmenorrhea is menstrual pain, which may be primary or secondary to an underlying pelvic condition.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Painful menstruation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Absence of menstruation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Excessive lactation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Vaginal infection', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which symptom may occur during the menopausal transition?',
                'answer' => 'A. Hot flashes',
                'explanation' => 'Vasomotor symptoms such as hot flashes are common during the menopausal transition.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Hot flashes', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Fetal movement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Labor contractions', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cervical dilation', 'is_correct' => 0],
                ],
            ],

            // H. PEDIATRICS AND CHILD HEALTH (Q66–Q72)
            [
                'question_text' => 'The purpose of monitoring a child\'s growth over time is to:',
                'answer' => 'A. Identify growth faltering and support appropriate interventions',
                'explanation' => 'Serial growth measurements help identify nutritional problems and growth abnormalities.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Identify growth faltering and support appropriate interventions', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Determine blood group', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Diagnose all infections', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Determine intelligence directly', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The primary purpose of routine childhood vaccination is to:',
                'answer' => 'A. Prevent vaccine-preventable diseases',
                'explanation' => 'Vaccination stimulates protective immunity and prevents or reduces the severity of vaccine-preventable diseases.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Prevent vaccine-preventable diseases', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Treat bacterial infections after they occur', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Replace nutrition', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Treat dehydration', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A young child presents with cough and difficult breathing. What is particularly important during assessment?',
                'answer' => 'A. Respiratory rate, work of breathing, oxygenation, and danger signs',
                'explanation' => 'Respiratory assessment helps identify pneumonia severity and possible respiratory compromise.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Respiratory rate, work of breathing, oxygenation, and danger signs', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Hair color', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Tooth shade', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Height alone', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A child with diarrhea is lethargic, has sunken eyes, and is unable to drink adequately. What is the priority?',
                'answer' => 'A. Assess and urgently manage severe dehydration',
                'explanation' => 'Lethargy, sunken eyes, and inability to drink are concerning signs of significant dehydration requiring urgent management.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Assess and urgently manage severe dehydration', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Delay treatment', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Give only solid food', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ignore fluid status', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For most healthy infants, exclusive breastfeeding is recommended during the first:',
                'answer' => 'A. 6 months',
                'explanation' => 'Exclusive breastfeeding is recommended for approximately the first six months, followed by appropriate complementary feeding while breastfeeding continues.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '6 months', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '2 weeks', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '12 months without complementary foods', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '3 years', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which finding in a young child requires urgent assessment?',
                'answer' => 'A. Convulsions',
                'explanation' => 'Convulsions are a serious pediatric danger sign requiring immediate evaluation and treatment.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Convulsions', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Normal feeding', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Normal activity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Normal urine output', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A child has marked wasting and poor weight gain. What should the health professional do?',
                'answer' => 'A. Assess for acute malnutrition and associated illness',
                'explanation' => 'Marked wasting requires assessment for acute malnutrition and underlying medical or social causes.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Assess for acute malnutrition and associated illness', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Assume normal growth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Stop nutritional assessment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Delay care for several months', 'is_correct' => 0],
                ],
            ],

            // I. NEONATOLOGY (Q73–Q78)
            [
                'question_text' => 'Immediately after birth, a stable newborn should be protected from heat loss by:',
                'answer' => 'A. Drying thoroughly and providing appropriate skin-to-skin thermal care',
                'explanation' => 'Newborns lose heat rapidly. Immediate drying and appropriate thermal protection are essential.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Drying thoroughly and providing appropriate skin-to-skin thermal care', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Leaving the infant wet', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Placing the infant in a cold environment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Delaying thermal protection', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A newborn is born apneic and not breathing effectively. What is the priority?',
                'answer' => 'A. Initiate appropriate neonatal resuscitation according to established protocol',
                'explanation' => 'Effective ventilation is central to neonatal resuscitation when a newborn is not breathing adequately.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Initiate appropriate neonatal resuscitation according to established protocol', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Wait for spontaneous breathing indefinitely', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Begin feeding immediately', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Bathe the newborn', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A newborn develops poor feeding, lethargy, temperature instability, and respiratory difficulty. What should be suspected?',
                'answer' => 'A. Neonatal infection/sepsis',
                'explanation' => 'Poor feeding, lethargy, temperature instability, and respiratory problems are important neonatal danger signs.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Neonatal infection/sepsis', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Normal adaptation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Normal hunger only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Physiologic jaundice only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A newborn develops jaundice very early after birth. Why is this concerning?',
                'answer' => 'A. Early jaundice may indicate pathologic disease and requires assessment',
                'explanation' => 'Jaundice appearing unusually early can be associated with hemolysis or other pathology and requires evaluation.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Early jaundice may indicate pathologic disease and requires assessment', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'It is always normal', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It means the baby is well nourished', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It confirms normal breastfeeding', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A stable low-birth-weight newborn may benefit from kangaroo mother care because it supports:',
                'answer' => 'A. Thermal regulation, breastfeeding, and bonding',
                'explanation' => 'Kangaroo mother care provides thermal protection and supports breastfeeding and bonding in appropriate newborns.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Thermal regulation, breastfeeding, and bonding', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Tooth eruption', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Immediate walking', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Permanent prevention of all infections', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which newborn is particularly at risk for hypothermia?',
                'answer' => 'A. Preterm or low-birth-weight newborn',
                'explanation' => 'Preterm and low-birth-weight newborns have limited thermoregulatory capacity and are particularly vulnerable to heat loss.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Preterm or low-birth-weight newborn', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Healthy adult', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'School-aged child', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Pregnant woman', 'is_correct' => 0],
                ],
            ],

            // J. FUNDAMENTALS OF NURSING (Q79–Q82)
            [
                'question_text' => 'The most fundamental measure for reducing healthcare-associated transmission of microorganisms is:',
                'answer' => 'A. Appropriate hand hygiene',
                'explanation' => 'Proper hand hygiene is one of the most effective measures for preventing healthcare-associated infections.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Appropriate hand hygiene', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Wearing jewelry', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Avoiding patient assessment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reusing contaminated equipment', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A midwife measures temperature, pulse, respiration, and blood pressure. These are collectively known as:',
                'answer' => 'A. Vital signs',
                'explanation' => 'Temperature, pulse, respiratory rate, and blood pressure are core vital signs.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Vital signs', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Neurologic imaging', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Laboratory chemistry', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Anthropometric indices only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Before administering a medication, the midwife should verify:',
                'answer' => 'A. Correct patient, medication, dose, route, timing, and relevant safety information',
                'explanation' => 'Medication safety requires systematic verification of the medication and patient-related factors.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Correct patient, medication, dose, route, timing, and relevant safety information', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Only the color of the package', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => "Only the patient's age", 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Only the room number', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why is accurate clinical documentation important?',
                'answer' => 'A. It supports continuity, communication, accountability, and safe care',
                'explanation' => 'Accurate documentation communicates clinical information and supports continuity and accountability.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It supports continuity, communication, accountability, and safe care', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'It has no clinical purpose', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It replaces patient assessment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It should contain guesses rather than observations', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // DOMAIN 2 — SCHOLAR (Q83–Q93)
            // K. EPIDEMIOLOGY (Q83–Q85)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'Incidence refers to:',
                'answer' => 'A. New cases occurring in a population during a specified period',
                'explanation' => 'Incidence measures the occurrence of new cases during a specified period in a defined population.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'New cases occurring in a population during a specified period', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'All existing cases regardless of time', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Deaths only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Hospital admissions only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Prevalence describes:',
                'answer' => 'A. The proportion of a population with a condition at a specified time or period',
                'explanation' => 'Prevalence includes existing cases in a population at a particular point or during a specified period.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The proportion of a population with a condition at a specified time or period', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Only newly diagnosed cases', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Only deaths', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Only hospitalized patients', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Several postpartum women in the same facility develop a similar infection within a short period. What epidemiologic activity is appropriate?',
                'answer' => 'A. Investigate the cluster to identify possible sources and transmission patterns',
                'explanation' => 'A cluster of similar infections warrants investigation to identify possible common sources and prevent further transmission.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Investigate the cluster to identify possible sources and transmission patterns', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Ignore the cases', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Stop recording cases', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Assume coincidence without investigation', 'is_correct' => 0],
                ],
            ],

            // L. BIOSTATISTICS (Q86–Q89)
            [
                'question_text' => 'The arithmetic mean is calculated by:',
                'answer' => 'A. Adding all observations and dividing by the number of observations',
                'explanation' => 'The arithmetic mean is the sum of observations divided by the number of observations.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Adding all observations and dividing by the number of observations', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Selecting the most frequent value', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Selecting the middle value only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Subtracting the smallest value from the largest', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The median is:',
                'answer' => 'A. The middle value when observations are arranged in order',
                'explanation' => 'The median is the central value in an ordered dataset.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The middle value when observations are arranged in order', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Always the most common value', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Always the largest value', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The difference between maximum and minimum', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dataset has a maximum value of 95 and a minimum value of 65. What is the range?',
                'answer' => 'C. 30',
                'explanation' => 'Range = maximum - minimum = 95 - 65 = 30.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '20', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '25', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '30', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '35', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A researcher finds a statistically significant association between two variables. What does this primarily indicate?',
                'answer' => 'A. The observed association is unlikely to be explained by random sampling variation alone under the specified statistical model',
                'explanation' => 'Statistical significance addresses compatibility with a null hypothesis under specified assumptions; it does not by itself establish causation or clinical importance.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The observed association is unlikely to be explained by random sampling variation alone under the specified statistical model', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The association necessarily proves causation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The result is always clinically important', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Bias is impossible', 'is_correct' => 0],
                ],
            ],

            // M. RESEARCH METHODOLOGY (Q90–Q93)
            [
                'question_text' => 'A cross-sectional study primarily assesses:',
                'answer' => 'A. Exposure and outcome at a particular point or period in time',
                'explanation' => 'Cross-sectional studies provide a snapshot of exposure and outcome distributions at a specified time.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Exposure and outcome at a particular point or period in time', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Only events occurring decades later', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Only laboratory experiments', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Only randomized interventions', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A major characteristic of a randomized controlled trial is:',
                'answer' => 'A. Random allocation of participants to intervention groups',
                'explanation' => 'Random allocation helps balance known and unknown confounders between groups.',
                'bloom' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Random allocation of participants to intervention groups', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'No comparison group', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Absence of defined outcomes', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reliance only on historical data', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Before enrolling a competent adult into a research study, the researcher should:',
                'answer' => 'A. Obtain informed consent after providing appropriate information',
                'explanation' => 'Informed consent requires adequate information, understanding, voluntariness, and the opportunity to ask questions.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Obtain informed consent after providing appropriate information', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Enroll the person secretly', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Hide study risks', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Prevent the participant from asking questions', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Evidence-based midwifery practice integrates:',
                'answer' => 'A. Best available evidence, clinical expertise, and patient preferences/values',
                'explanation' => 'Evidence-based practice integrates research evidence with professional expertise and patient values and preferences.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Best available evidence, clinical expertise, and patient preferences/values', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Tradition alone', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Patient preference alone', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Research findings without clinical judgment', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // DOMAIN 3 — LEADERSHIP AND MANAGEMENT (Q94–Q95)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'A midwife delegates a task to another healthcare worker. What is essential before delegation?',
                'answer' => 'A. Confirm that the task is appropriate, the person is competent, and supervision is available',
                'explanation' => 'Safe delegation requires consideration of scope, competence, supervision, and patient needs.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Confirm that the task is appropriate, the person is competent, and supervision is available', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Delegate every responsibility automatically', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Avoid explaining the task', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ignore patient safety', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A maternity team has repeated communication failures during emergencies. Which leadership intervention is most appropriate?',
                'answer' => 'A. Establish clear communication, role assignment, teamwork, and structured debriefing',
                'explanation' => 'Effective leadership improves team communication, role clarity, coordination, and learning from adverse events.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Establish clear communication, role assignment, teamwork, and structured debriefing', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Blame individual staff members', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Stop team meetings', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Avoid discussing errors', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // DOMAIN 4 — HEALTH PROMOTION AND DISEASE PREVENTION (Q96–Q98)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'A midwife is caring for a patient with a potentially transmissible infection. Which intervention is fundamental?',
                'answer' => 'A. Appropriate standard precautions and transmission-based precautions when indicated',
                'explanation' => 'Standard precautions apply to all patients, with additional precautions when specific transmission risks exist.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Appropriate standard precautions and transmission-based precautions when indicated', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Avoiding hand hygiene', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Reusing contaminated equipment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ignoring infection-control procedures', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which approach is most likely to make community health education effective?',
                'answer' => 'A. Use understandable messages and involve the community in identifying priorities and solutions',
                'explanation' => 'Effective health promotion is participatory, understandable, culturally appropriate, and responsive to community needs.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Use understandable messages and involve the community in identifying priorities and solutions', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Provide complex information without discussion', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ignore cultural context', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Avoid community participation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During a suspected infectious disease outbreak, which activity is particularly important?',
                'answer' => 'A. Early case identification, reporting, investigation, infection control, and appropriate response',
                'explanation' => 'Early detection and coordinated public-health response help interrupt transmission and reduce morbidity and mortality.',
                'bloom' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Early case identification, reporting, investigation, infection control, and appropriate response', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Stop surveillance', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Hide cases', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Wait until the outbreak ends naturally', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // DOMAIN 5 — PROFESSIONALISM (Q99–Q100)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'A patient tells a midwife sensitive information and asks that it remain private. The midwife should:',
                'answer' => 'A. Maintain confidentiality except where disclosure is ethically or legally required',
                'explanation' => 'Confidentiality is a fundamental professional obligation, subject to specific legal and ethical exceptions such as serious safety concerns or mandatory reporting requirements.',
                'bloom' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Maintain confidentiality except where disclosure is ethically or legally required', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Discuss it publicly', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Share it with friends', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Post it online', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A competent woman declines a recommended intervention after receiving adequate information about its benefits and risks. What should the midwife do?',
                'answer' => 'A. Respect her informed decision while ensuring appropriate counseling and documentation',
                'explanation' => 'Respect for autonomy requires honoring an informed decision by a competent patient, while ensuring that she understands the relevant benefits, risks, alternatives, and consequences.',
                'bloom' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Respect her informed decision while ensuring appropriate counseling and documentation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Force the intervention', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Threaten the patient', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ignore her decision', 'is_correct' => 0],
                ],
            ],
        ];

        foreach ($questions as $q) {
            $order++;
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'] ?? $q['question'],
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice',
                'bloom_level' => strtolower($q['bloom']),
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('question_options')->insert(array_map(fn($opt) => [
                'question_id' => $questionId,
                'option_label' => $opt['option_label'],
                'option_text' => $opt['option_text'],
                'is_correct' => $opt['is_correct'],
                'created_at' => now(),
                'updated_at' => now(),
            ], $q['options']));

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command?->info("✅ Midwifery Exit Exam seeded: {$order} questions, exam ID {$examId}");
    }
}
