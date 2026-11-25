<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NursingExitExam2017Seeder extends Seeder
{
    public function run(): void
    {
        $exam = Exam::updateOrCreate(
            ['exam_title' => '2017 Nursing Exit Exam'],
            [
                'category_id' => 3, 
                'total_time' => 120, // Adjusted estimate for 50 questions
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            ['text' => 'A five-year-old female child is brought to a health center from a low malaria risk area with fever, convulsion, and lethargy. Which of the following is the best category for this child?', 'options' => ['Fever no malaria', 'Very severe febrile disease', 'Malaria', 'Severe complicated malaria'], 'answer' => 1],
            ['text' => 'A patient with a comminuted fracture of the femur is to have an open reduction with internal fixation (ORIF) of the fracture. The nurse explains that ORIF is indicated when:', 'options' => ['Adequate alignment cannot be obtained by other nonsurgical methods.', 'The patient cannot tolerate the discomfort of a closed reduction.', 'Cast would be too large to provide normal mobility.', 'The patient is able to tolerate long-term immobilization.'], 'answer' => 0],
            ['text' => 'A 10-year-old male child falls headfirst from a tree and lands on the ground. He experienced immediate loss of consciousness and vomiting, and has unequal pupil size upon regaining consciousness. What is the most appropriate nursing intervention for this patient?', 'options' => ['Performing neurologic assessments.', 'Administering antiemetic medications.', 'Keeping the head elevated at a 30-degree angle.', 'Stabilizing the child\'s neck and spine.'], 'answer' => 3],
            ['text' => 'Nursing management of the patient with hemiplegia during the acute phase of a stroke includes:', 'options' => ['Performing passive range of motion on all limbs every 4 hours.', 'Maintaining the patient in a recumbent, side-lying position.', 'Restricting active movement.', 'Positioning each joint higher than the proximal joint.'], 'answer' => 3],
            ['text' => 'During the postoperative period, a patient with an above-the-knee amputation should be instructed that the residual limb should not be routinely elevated because:', 'options' => ['The flexed position can promote hip flexion contracture.', 'This position promotes clot formation at the incision site and thigh.', 'This position reduces the development of phantom limb sensation.', 'Unnecessary movement of the extremity can cause wound dehiscence.'], 'answer' => 0],
            ['text' => 'Researchers sometimes use a member of a hidden population to provide names of other members of that population to recruit participants in research. The resulting sample would involve:', 'options' => ['Probability sample', 'Self-selected sampling', 'Chain-referral method', 'Sampling frame'], 'answer' => 2],
            ['text' => 'Which of the following is an example of a strategic leadership role for a nurse leader?', 'options' => ['Developing and implementing organizational goals', 'Conducting research studies', 'Providing direct patient care', 'Training new nursing staff'], 'answer' => 0],
            ['text' => 'Which of the following is an example of quantitative research?', 'options' => ['Conducting in-depth interviews', 'Administering a structured questionnaire to a large sample', 'Analyzing textual data from open-ended survey questions', 'Observing and recording behaviors in a natural setting'], 'answer' => 1],
            ['text' => 'After surgery, a patient is having difficulty voiding. Which nursing action would most likely lead to an increase in difficulty with voiding?', 'options' => ['Using a warm bedpan when the patient feels the urge to void', 'Having the patient ignore the urge to void until her bladder is full', 'Stroking the patient\'s leg or thigh', 'Pouring warm water over the patient\'s fingers'], 'answer' => 1],
            ['text' => 'After surgery, a patient is having difficulty voiding. Which nursing action would most likely lead to an increase in the difficulty of voiding?', 'options' => ['Using a warm bedpan when the patient feels the urge to void', 'Having the patient ignore the urge to void until the bladder is full', 'Stroking the patient\'s leg or thigh', 'Pouring warm water over the patient\'s fingers'], 'answer' => 1],
            ['text' => 'A 4-kg neonate requires gentamicin at 4 mg/kg/day in two divided doses. The stock solution is 10 mg/mL. How many mL should be administered per dose?', 'options' => ['0.4 mL', '0.8 mL', '1.6 mL', '2.0 mL'], 'answer' => 1],
            ['text' => 'A nurse administers a wrong dose of medication to a child but causes no harm. Should the nurse report the error?', 'options' => ['No, as no harm occurred.', 'Yes, to uphold veracity.', 'No, to avoid legal issues.', 'Yes, to maintain autonomy.'], 'answer' => 1],
            ['text' => 'A 10-kg child needs maintenance IV fluids at 100 mL/kg/day. What is the hourly fluid rate?', 'options' => ['25 mL/hour', '41.7 mL/hour', '50 mL/hour', '100 mL/hour'], 'answer' => 1],
            ['text' => 'Which nursing action breaks the chain of infection at the "portal of exit"?', 'options' => ['Hand hygiene before touching the patient', 'Covering the mouth and nose during coughing', 'Disinfecting the bedside table', 'Administering prophylactic antibiotics'], 'answer' => 1],
            ['text' => 'A nurse must allocate limited ventilators during a neonatal sepsis outbreak. Which ethical principle guides fair distribution?', 'options' => ['Beneficence', 'Justice', 'Autonomy', 'Fidelity'], 'answer' => 1],
            ['text' => 'The physician asks for the patient\'s pulse pressure. To obtain this, the nurse should:', 'options' => ['Obtain a pulse-pressure machine.', 'Subtract the diastolic blood pressure from the systolic.', 'Subtract the systolic blood pressure from the diastolic.', 'Take the apical pulse and subtract it from the systolic pressure.'], 'answer' => 1],
            ['text' => 'The strongest level of evidence to guide a nursing intervention typically comes from:', 'options' => ['Expert opinion', 'Single qualitative study', 'Systematic review of randomized controlled trials (RCTs)', 'Case report'], 'answer' => 2],
            ['text' => 'The nurse would refer to the early phase of scar tissue formation as:', 'options' => ['Keloid', 'Cicatrix', 'Granulation', 'Fibrous'], 'answer' => 2],
            ['text' => 'A 5-year-old presents with anal itching and a positive Scotch tape test for Enterobius vermicularis. What is the drug of choice?', 'options' => ['Albendazole', 'Ivermectin', 'Praziquantel', 'Metronidazole'], 'answer' => 0],
            ['text' => 'An adult female patient with breast cancer is appointed for radiotherapy. A nurse extends the appointment by one week because a family member of the nurse required the same treatment and there was only one bed available. Which ethical principle is violated?', 'options' => ['Beneficence', 'Justice', 'Non-maleficence', 'Autonomy'], 'answer' => 1],
            ['text' => 'A nurse is working in a neonatal unit and faces a newborn infant who is 24 hours old with yellow skin and eyes. What is the best classification for this condition?', 'options' => ['Jaundice', 'Severe jaundice', 'Mild jaundice', 'No jaundice'], 'answer' => 1],
            ['text' => 'Which of the following study designs is most suitable for investigating rare diseases?', 'options' => ['Prospective study', 'Cross-sectional study', 'Case-control study', 'Retrospective study'], 'answer' => 2],
            ['text' => 'Captopril (an ACE inhibitor) may be administered to a client with Heart Failure (HF) because it acts as a:', 'options' => ['Vasopressor', 'Vasodilator', 'Potassium-sparing diuretic', 'Volume expander'], 'answer' => 1],
            ['text' => 'Which method is the most accurate in verifying the correct placement of a nasogastric (NG) tube?', 'options' => ['Auscultatory method (air bolus)', 'Radiographic (X-ray) examination', 'Measurement of the gastric aspirate pH', 'Measurement of the amount of residual'], 'answer' => 1],
            ['text' => 'Which of the following is a compensatory response to decreased cardiac output?', 'options' => ['Increased vascular resistance and fluid retention', 'Alteration in level of consciousness (LOC)', 'Decreased blood pressure and diuresis', 'Decreased vascular resistance'], 'answer' => 0],
            ['text' => 'A 72-year-old woman is taking several medications on a regular basis. Which of the following categories of drugs would be most likely to increase her surgical risk?', 'options' => ['Laxatives', 'Anticoagulants', 'Antacids', 'Sedatives'], 'answer' => 1],
            ['text' => 'A 4-week-old baby is born to an HIV-positive mother. The baby tests positive for HIV antibodies, but the DNA PCR test is negative. What is the best classification for this neonate?', 'options' => ['HIV infected', 'HIV exposed (not infected)', 'HIV indeterminate', 'HIV positive'], 'answer' => 1],
            ['text' => 'Which of the following measures is used to assess the strength of association between exposure and disease in a case-control study?', 'options' => ['Attributable risk', 'Odds ratio', 'Relative risk', 'Hazard ratio'], 'answer' => 1],
            ['text' => 'Which of the following describes an odds ratio (OR) of 1?', 'options' => ['The exposure is associated with an increased risk of the outcome.', 'The exposure is associated with a decreased risk of the outcome.', 'The exposure is not associated with the outcome.', 'There is no association between the exposure and the outcome.'], 'answer' => 2],
            ['text' => 'During assessment, the nurse notes red, sharply defined plaques covered with silvery scales on the patient\'s knees and elbows. This finding is characteristic of:', 'options' => ['Actinic keratosis', 'Psoriasis', 'Seborrheic keratosis', 'Eczema'], 'answer' => 1],
            ['text' => 'The nurse would increase the comfort of the patient with appendicitis by:', 'options' => ['Turning the patient onto his or her left side', 'Sitting the patient upright in a chair', 'Having the patient lie prone', 'Flexing the patient\'s right knee'], 'answer' => 3],
            ['text' => 'A nurse is explaining the transmission of hepatitis "A" to new nursing students. Which of the following explanations of the chain of infection would be most correct?', 'options' => ['Infected human — stool — vehicle transmission — gastrointestinal tract', 'Infected human — transmission stool — gastrointestinal tract', 'Infected human — gastrointestinal tract — contact transmission — stool', 'Infected human — vector-borne transmission — blood — non-intact skin'], 'answer' => 0],
            ['text' => 'What is the difference between a Type I and a Type II error in hypothesis testing?', 'options' => ['A Type I error occurs when a true effect is not detected, while a Type II error occurs when an effect is detected even though it does not exist.', 'A Type I error and a Type II error are the same thing.', 'A Type I error occurs when an effect is detected even though it does not exist, while a Type II error occurs when a true effect is not detected.', 'Hypothesis testing does not involve errors.'], 'answer' => 2],
            ['text' => 'In planning nursing interventions to increase bladder control in the patient with urinary incontinence, the nurse includes:', 'options' => ['Teaching the patient to use Kegel exercises', 'Clamping and releasing a catheter to increase bladder tone', 'Teaching the patient biofeedback mechanisms to suppress the urge to void', 'Counseling the patient concerning choice of incontinence containment device'], 'answer' => 0],
            ['text' => 'A 28-year-old client refuses a recommended blood transfusion due to personal beliefs. As the assigned nurse, what is your best immediate action?', 'options' => ['Persuade the client to accept the transfusion because it is lifesaving.', 'Respect the client\'s decision after confirming informed refusal and notify the provider.', 'Call the family to convince the client to consent.', 'Document refusal only if the client signs an AMA form.'], 'answer' => 1],
            ['text' => 'A nursing student is asked by a senior nurse to administer IV push diazepam while the senior observes another patient. What is the appropriate response?', 'options' => ['Administer as requested since the senior nurse delegated the task.', 'Decline and explain that IV push benzodiazepines are beyond the student scope without direct supervision.', 'Ask another student to help and proceed.', 'Proceed if the patient is stable.'], 'answer' => 1],
            ['text' => 'Which documentation entry is most appropriate?', 'options' => ['"Patient uncooperative and rude."', '"Patient seems fine."', '"Patient states pain 8/10; HR 104, BP 146/88; administered 4 mg IV morphine; reassessed pain 30 minutes later 3/10."', '"Given painkiller; patient better."'], 'answer' => 2],
            ['text' => 'A patient\'s vital signs: T 39.2°C, HR 120, RR 26, BP 98/60. Which is the first priority nursing action?', 'options' => ['Administer antipyretic and recheck temperature in 4 hours.', 'Obtain blood cultures per order and begin broad-spectrum antibiotics after cultures.', 'Increase room temperature to prevent chills.', 'Encourage oral fluids only.'], 'answer' => 1],
            ['text' => 'Which is correct regarding the administration of insulin?', 'options' => ['Mix glargine with regular insulin in the same syringe.', 'Roll NPH vial gently before drawing up.', 'Shake insulin vigorously to suspend.', 'Administer all insulins intravenously.'], 'answer' => 1],
            ['text' => 'What is the most common cause of primary Postpartum Hemorrhage (PPH)?', 'options' => ['Genital tract laceration', 'Uterine atony', 'Coagulation disorder', 'Retained placenta'], 'answer' => 1],
            ['text' => 'Which one of the following is a denominator for face presentation?', 'options' => ['Bregma', 'Acromion', 'Mentum', 'Occiput'], 'answer' => 2],
            ['text' => 'Which one of the following is a characteristic of mastitis?', 'options' => ['Gradual onset', 'Generalized pain', 'Bilateral', 'Feeling ill (flu-like symptoms)'], 'answer' => 3],
            ['text' => 'When explaining the action of a hypertonic solution enema, the nurse incorporates which of the following as the basis for action?', 'options' => ['Bowel mucosa irritation', 'Osmosis of water into colon', 'Softening of fecal contents', 'Diffusion of water out of colon'], 'answer' => 1],
            ['text' => 'A head nurse focuses on building and maintaining relationships among staff working under his unit. Which role best describes this?', 'options' => ['Individual roles', 'Social-emotional roles', 'Task roles', 'Procedural roles'], 'answer' => 1],
            ['text' => 'A two-day-old newborn has excessive secretions and constant drooling of foamy saliva, diagnosed as Esophageal Atresia. What is the priority nursing diagnosis?', 'options' => ['Risk for deficient fluid volume', 'Risk for impaired nutrition', 'Risk for impaired breathing (Aspiration)', 'Risk for altered comfort'], 'answer' => 2],
            ['text' => 'A patient has had a cystectomy and ileal conduit. Four days post-surgery, you note mucous shreds in the drainage bag. The nurse should:', 'options' => ['Notify the provider', 'Notify the charge nurse', 'Irrigate the drainage tube', 'Document it as a normal observation'], 'answer' => 3],
            ['text' => 'The nurse inserting an indwelling catheter in a male patient is aware of which consideration?', 'options' => ['The catheter is inserted 2 to 3 cm into the meatus.', 'Since it uses a closed system, the risk for UTI is absent.', 'The male urethra is more vulnerable to injury during insertion.', 'In a hospital, a clean technique is used for catheter insertion.'], 'answer' => 2],
            ['text' => 'A nurse is admitting a patient with congestive heart failure. Which of the following describes appropriate aspects of assessment?', 'options' => ['Apply oxygen therapy via nasal cannula.', 'Appraise current therapeutic regimen at home.', 'Identify activities that exacerbate symptoms.', 'Both b and c'], 'answer' => 3],
            ['text' => 'What is the most common cause of small bowel obstruction?', 'options' => ['Adhesions', 'Hernias', 'Tumors', 'Inflammatory bowel disease'], 'answer' => 0],
            ['text' => 'A patient with cirrhosis presents with jaundice, ascites, and confusion. What is the most likely cause of the confusion?', 'options' => ['Hypoglycemia', 'Hepatic encephalopathy', 'Sepsis', 'Dehydration'], 'answer' => 1],
        ];

        $topicId = DB::table('topics')->min('id');
        if (!$topicId) {
            $this->command->error('No topics found - questions.topic_id is a required foreign key.');
            return;
        }

        DB::beginTransaction();
        try {
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $order = 1;
            $labels = ['a', 'b', 'c', 'd'];
            foreach ($questions as $q) {
                $qId = DB::table('questions')->insertGetId([
                    'topic_id' => $topicId,
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'points' => 1,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $i => $optText) {
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_label' => $labels[$i] ?? null,
                        'option_text' => $optText,
                        'is_correct' => ($i === $q['answer']) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $qId,
                    'order_number' => $order++,
                ]);
            }

            DB::commit();
            $this->command->info('Seeded ' . count($questions) . ' questions for 2017 Nursing Exit Exam #' . $exam->id . '.');
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
