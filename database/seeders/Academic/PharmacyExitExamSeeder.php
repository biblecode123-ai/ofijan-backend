<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PharmacyExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10030;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptId = DB::table('departments')->where('topic_name', 'Pharmacy')->value('id');

        if (!$deptId) {
            $this->command->error('Pharmacy department not found!');
            return;
        }
        if (!$categoryId) {
            $this->command->error('exit-exam category not found!');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 234, 'code' => 'PHRM-501', 'name' => 'Pharmacy Exit Exam Preparation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 234, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Pharmacy Exit Exam Preparation (PHRM-501).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Ethiopian Pharmacy National Exit Examination',
            'description' => 'Comprehensive 100-item single-best-answer MCQ exit examination for Bachelor of Pharmacy covering Pharmaceutical Care, Pharmaceutical Sciences & Technology, Supply Management, Pharmacy Law & Ethics, and Dispensing & Drug Information Services.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 234,
            'total_time' => 180,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('question_options')->whereIn('question_id', $questionIds)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            // THEME 1 — PHARMACEUTICAL CARE (Q1–Q35)
            [
                'question_text' => 'A 58-year-old patient with hypertension has an average blood pressure of 158/96 mmHg despite lifestyle modification. Which is the most appropriate general therapeutic approach?',
                'answer' => 'B. Initiate appropriate antihypertensive pharmacotherapy in addition to lifestyle modification',
                'explanation' => 'Persistent hypertension above treatment thresholds generally requires pharmacologic therapy together with lifestyle modification.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Continue lifestyle modification alone indefinitely', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Initiate appropriate antihypertensive pharmacotherapy in addition to lifestyle modification', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Stop sodium restriction', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Prescribe an antibiotic', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with heart failure with reduced ejection fraction is receiving an ACE inhibitor. Which adverse effect requires particular monitoring?',
                'answer' => 'A. Hyperkalemia',
                'explanation' => 'ACE inhibitors decrease aldosterone activity and can increase serum potassium, particularly in patients with renal impairment.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hyperkalemia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hypoglycemia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Severe hypocalcemia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ototoxicity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient develops a persistent dry cough after starting enalapril. Which medication is a reasonable alternative when clinically appropriate?',
                'answer' => 'A. Losartan',
                'explanation' => 'ACE inhibitors can cause a persistent dry cough. An angiotensin receptor blocker such as losartan is a common alternative.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Losartan', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Digoxin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Furosemide only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hydrochlorothiazide only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with asthma requires a medication for acute bronchospasm. Which is most appropriate?',
                'answer' => 'A. Salbutamol',
                'explanation' => 'Salbutamol is a short-acting β₂-agonist that produces bronchodilation for rapid relief of acute bronchospasm.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Salbutamol', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Propranolol', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Warfarin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Omeprazole', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient taking warfarin presents with major bleeding and a markedly elevated INR. Which vitamin is directly involved in restoring synthesis of vitamin-K-dependent clotting factors?',
                'answer' => 'C. Vitamin K',
                'explanation' => 'Vitamin K is required for synthesis of several coagulation factors. In significant warfarin-associated bleeding, vitamin K is part of reversal management.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vitamin A', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Vitamin C', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Vitamin K', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Vitamin B12', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which antimicrobial is generally associated with inhibition of bacterial protein synthesis by binding the 30S ribosomal subunit?',
                'answer' => 'A. Gentamicin',
                'explanation' => 'Aminoglycosides such as gentamicin bind the bacterial 30S ribosomal subunit and interfere with protein synthesis.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Gentamicin', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Amoxicillin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ciprofloxacin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Metronidazole', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient receiving gentamicin requires monitoring because the drug has important risks of:',
                'answer' => 'A. Nephrotoxicity and ototoxicity',
                'explanation' => 'Aminoglycosides can cause nephrotoxicity and ototoxicity. Risk increases with high exposure and prolonged therapy.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Nephrotoxicity and ototoxicity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Severe hyperglycemia only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Constipation only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hepatic failure in every patient', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which antibiotic is generally avoided as monotherapy for serious anaerobic infections because it lacks adequate anaerobic coverage?',
                'answer' => 'C. Ceftriaxone',
                'explanation' => 'Ceftriaxone has limited anaerobic activity. Serious infections requiring anaerobic coverage may require an appropriate agent or combination.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Metronidazole', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Amoxicillin-clavulanate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ceftriaxone', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'A combination selected for anaerobic coverage', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with type 1 diabetes develops diabetic ketoacidosis. Which treatment is essential for correcting the underlying metabolic problem?',
                'answer' => 'A. Insulin with appropriate fluid and electrolyte management',
                'explanation' => 'DKA requires insulin together with appropriate intravenous fluid and electrolyte management. Potassium must be monitored carefully.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Insulin with appropriate fluid and electrolyte management', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Oral iron only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Warfarin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Antihistamine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which symptom is most characteristic of hypoglycemia?',
                'answer' => 'A. Sweating and tremor',
                'explanation' => 'Adrenergic manifestations of hypoglycemia include sweating, tremor, palpitations, anxiety, and hunger.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sweating and tremor', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Severe constipation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Jaundice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Peripheral edema only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient taking metformin develops severe renal impairment. Why should the pharmacist reassess therapy?',
                'answer' => 'A. Metformin is associated with risk of accumulation and lactic acidosis in significant renal dysfunction',
                'explanation' => 'Renal function is important when using metformin because impaired clearance increases concern for accumulation and lactic acidosis.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Metformin is associated with risk of accumulation and lactic acidosis in significant renal dysfunction', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Metformin always causes hypokalemia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Metformin causes severe ototoxicity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Metformin is an anticoagulant', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which medication is commonly used as first-line pharmacotherapy for uncomplicated hypothyroidism?',
                'answer' => 'A. Levothyroxine',
                'explanation' => 'Levothyroxine is synthetic T4 and is the standard replacement therapy for primary hypothyroidism.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Levothyroxine', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Methimazole', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Propranolol only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Prednisone', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with hyperthyroidism is experiencing significant tachycardia and tremor. Which drug may help control these symptoms?',
                'answer' => 'A. Propranolol',
                'explanation' => 'A beta-blocker such as propranolol can reduce adrenergic symptoms including tachycardia and tremor.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Propranolol', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Ferrous sulfate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Omeprazole', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Amoxicillin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with acute bacterial meningitis requires prompt antimicrobial therapy. The pharmacist should prioritize:',
                'answer' => 'A. Rapid initiation of appropriate empiric antimicrobial therapy according to age and local guidelines',
                'explanation' => 'Bacterial meningitis is a medical emergency. Appropriate empiric therapy should be initiated promptly.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rapid initiation of appropriate empiric antimicrobial therapy according to age and local guidelines', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Waiting several days for spontaneous recovery', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Giving only an antacid', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Giving oral vitamins', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient taking an NSAID develops epigastric pain and gastrointestinal bleeding. Which adverse effect is most likely responsible?',
                'answer' => 'A. Gastric mucosal injury',
                'explanation' => 'NSAIDs inhibit prostaglandin synthesis, reducing protective gastric mechanisms and increasing the risk of gastritis, ulceration, and GI bleeding.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Gastric mucosal injury', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increased insulin production', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Bone marrow stimulation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased thyroid hormone synthesis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which medication is a proton-pump inhibitor?',
                'answer' => 'A. Omeprazole',
                'explanation' => 'Omeprazole inhibits the gastric H⁺/K⁺-ATPase and strongly suppresses gastric acid secretion.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Omeprazole', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Famotidine', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Metoclopramide', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Aluminum hydroxide', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient receiving opioid therapy develops severe respiratory depression. Which medication is used for opioid reversal?',
                'answer' => 'A. Naloxone',
                'explanation' => 'Naloxone is an opioid antagonist used to reverse opioid-induced respiratory depression.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Naloxone', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Flumazenil', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Atropine', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Vitamin K', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with epilepsy is prescribed an antiseizure medication. The pharmacist should emphasize:',
                'answer' => 'A. Adherence and appropriate monitoring for adverse effects',
                'explanation' => 'Antiseizure medicines often require consistent adherence. Abrupt discontinuation can precipitate seizures.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Adherence and appropriate monitoring for adverse effects', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Stopping therapy whenever symptoms disappear', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Doubling every missed dose', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sharing medication with family members', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with depression has suicidal thoughts. What is the pharmacist\'s most appropriate action?',
                'answer' => 'B. Provide urgent assessment/referral and ensure the patient receives appropriate professional care',
                'explanation' => 'Suicidal ideation requires urgent attention, appropriate risk assessment, referral, and coordinated care. Patient safety takes priority.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ignore the disclosure', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Provide urgent assessment/referral and ensure the patient receives appropriate professional care', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Sell an OTC sedative only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Tell the patient to stop all medication', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle best describes antimicrobial stewardship?',
                'answer' => 'B. Use antimicrobials appropriately to maximize benefit while minimizing resistance and harm',
                'explanation' => 'Antimicrobial stewardship promotes appropriate selection, dose, route, duration, and de-escalation when appropriate.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use the broadest antibiotic for every infection', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Use antimicrobials appropriately to maximize benefit while minimizing resistance and harm', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Give antibiotics for every viral illness', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Avoid microbiological information', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with chronic kidney disease receives a renally eliminated medicine. What should the pharmacist assess?',
                'answer' => 'A. Kidney function and whether dose adjustment is required',
                'explanation' => 'Reduced renal clearance can increase drug exposure. Renal function should therefore be considered when dosing renally eliminated medications.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Kidney function and whether dose adjustment is required', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hair color', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Blood group only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Visual acuity only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with liver disease receives a highly hepatically metabolized drug. The pharmacist should primarily assess:',
                'answer' => 'A. Hepatic function and potential changes in drug metabolism',
                'explanation' => 'Significant hepatic dysfunction can alter metabolism and drug exposure for selected medicines.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hepatic function and potential changes in drug metabolism', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Shoe size', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Blood group only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Height only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient receiving multiple medications develops a new symptom shortly after adding a drug. The pharmacist should first:',
                'answer' => 'A. Assess possible adverse drug reactions and interactions',
                'explanation' => 'A systematic medication review should identify temporal relationships, adverse effects, interactions, and alternative causes.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assess possible adverse drug reactions and interactions', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Assume the symptom is unrelated', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Stop every medication without assessment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ignore the patient', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which parameter is especially important when monitoring a patient receiving an anticoagulant such as warfarin?',
                'answer' => 'A. INR',
                'explanation' => 'INR is used to monitor the anticoagulant effect of warfarin and guide dose adjustment.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'INR', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Serum amylase', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hemoglobin A1c only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bilirubin only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with heart failure has increasing edema and shortness of breath. What should the pharmacist do?',
                'answer' => 'A. Assess therapy, adherence, fluid status, and urgently refer when decompensation is suspected',
                'explanation' => 'Worsening edema and dyspnea may indicate decompensated heart failure and require prompt clinical assessment.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assess therapy, adherence, fluid status, and urgently refer when decompensation is suspected', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Recommend stopping all cardiac medications', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Give an antibiotic automatically', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ignore the symptoms', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why are pediatric medication doses often calculated according to body weight?',
                'answer' => 'B. Dose requirements frequently depend on body size and developmental pharmacology',
                'explanation' => 'Pediatric dosing commonly depends on weight or body surface area and must account for developmental differences in pharmacokinetics.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Children have identical pharmacokinetics to adults', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Dose requirements frequently depend on body size and developmental pharmacology', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Weight never affects drug exposure', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pediatric doses are always the same as adult doses', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A child is prescribed a liquid medicine. Which counseling point is most important for accurate dosing?',
                'answer' => 'A. Use an appropriate calibrated measuring device',
                'explanation' => 'Oral syringes or appropriate calibrated devices improve dosing accuracy, especially for small pediatric doses.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use an appropriate calibrated measuring device', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Use any household spoon', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Estimate the dose visually', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Double the dose if the child refuses it', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A child has severe dehydration from diarrhea. What is a major therapeutic priority?',
                'answer' => 'A. Appropriate fluid and electrolyte replacement',
                'explanation' => 'Rehydration and correction of electrolyte abnormalities are central to management of dehydration.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Appropriate fluid and electrolyte replacement', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Immediate corticosteroid therapy in every case', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Antidepressant therapy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Anticoagulation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pediatric patient is prescribed an antibiotic. The pharmacist should confirm:',
                'answer' => 'A. Correct weight, dose, concentration, frequency, and duration',
                'explanation' => 'Pediatric medication errors can occur through incorrect concentration, weight, dose, or frequency. All should be verified.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Correct weight, dose, concentration, frequency, and duration', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Only the color of the bottle', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Only the patient\'s age', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Only the manufacturer\'s logo', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle is particularly important when administering medicines to children?',
                'answer' => 'A. Careful dose calculation and caregiver counseling',
                'explanation' => 'Pediatric medication safety depends on accurate dosing, appropriate formulations, administration instructions, and caregiver education.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Careful dose calculation and caregiver counseling', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Using adult doses without adjustment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ignoring formulation suitability', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Avoiding documentation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient asks the pharmacist whether antibiotics are needed for an uncomplicated common cold. The best response is:',
                'answer' => 'B. Most uncomplicated colds are viral, so antibiotics are not routinely indicated',
                'explanation' => 'Most uncomplicated common colds are viral and do not benefit from antibacterial therapy.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Antibiotics are routinely required', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Most uncomplicated colds are viral, so antibiotics are not routinely indicated', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Take antibiotics whenever fever occurs', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Use two antibiotics simultaneously', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with hypertension says, "I feel fine, so I stopped my medicine." The pharmacist should explain that:',
                'answer' => 'A. Hypertension may be asymptomatic and treatment should not be stopped without appropriate clinical advice',
                'explanation' => 'Hypertension is frequently asymptomatic. Poor adherence increases cardiovascular risk.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hypertension may be asymptomatic and treatment should not be stopped without appropriate clinical advice', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'All antihypertensives are optional', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Medication is needed only when headache occurs', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stopping medication always cures hypertension', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which intervention is most appropriate for improving adherence?',
                'answer' => 'A. Use clear instructions and address barriers to medication use',
                'explanation' => 'Effective adherence interventions identify barriers, simplify regimens when possible, and use clear patient-centered communication.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use clear instructions and address barriers to medication use', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Give increasingly complex instructions', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Avoid asking about adherence', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Blame the patient', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient taking a statin reports unexplained severe muscle pain and weakness. The pharmacist should:',
                'answer' => 'A. Assess for possible statin-associated muscle toxicity and refer appropriately',
                'explanation' => 'Significant unexplained muscle symptoms during statin therapy warrant clinical assessment for possible statin-associated muscle injury.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assess for possible statin-associated muscle toxicity and refer appropriately', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Tell the patient to double the dose', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ignore the symptom', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Add another statin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient asks about smoking cessation. Which pharmacist intervention is appropriate?',
                'answer' => 'A. Assess readiness, provide behavioral support, and recommend evidence-based cessation options',
                'explanation' => 'Pharmacists can contribute to tobacco cessation through counseling, behavioral support, and appropriate pharmacotherapy.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assess readiness, provide behavioral support, and recommend evidence-based cessation options', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Tell the patient cessation is impossible', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Recommend smoking more gradually', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ignore tobacco use', 'is_correct' => 0],
                ]
            ],

            // THEME 2 — PHARMACEUTICAL SCIENCES AND TECHNOLOGY (Q36–Q77)
            // Pharmacology (Q36–Q45)
            [
                'question_text' => 'A drug binds to a receptor and produces a maximal response. It is best described as:',
                'answer' => 'A. Full agonist',
                'explanation' => 'A full agonist has affinity for the receptor and sufficient efficacy to produce the maximal response.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Full agonist', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Competitive antagonist', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Inverse placebo', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Enzyme inhibitor only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A competitive antagonist generally:',
                'answer' => 'A. Shifts the agonist concentration-response curve to the right without reducing maximal response when surmountable',
                'explanation' => 'A reversible competitive antagonist competes with an agonist at the receptor. Increasing agonist concentration can overcome the antagonism.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Shifts the agonist concentration-response curve to the right without reducing maximal response when surmountable', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Always increases maximal response', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Permanently destroys the receptor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Produces the same response as an agonist', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which route generally provides 100% systemic bioavailability?',
                'answer' => 'A. Intravenous administration',
                'explanation' => 'IV administration delivers the drug directly into systemic circulation, giving essentially complete bioavailability.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Intravenous administration', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Oral administration', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rectal administration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Transdermal administration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A drug has a very large volume of distribution. This generally suggests:',
                'answer' => 'A. Extensive distribution outside the plasma compartment',
                'explanation' => 'A large apparent volume of distribution indicates extensive distribution into tissues and/or binding outside the plasma compartment.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Extensive distribution outside the plasma compartment', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'No tissue distribution', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Complete renal elimination', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Zero protein binding', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which organ is the major site of metabolism for many drugs?',
                'answer' => 'A. Liver',
                'explanation' => 'The liver contains major drug-metabolizing enzyme systems, particularly cytochrome P450 enzymes.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Liver', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Spleen', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Bone', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Skin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A drug with a narrow therapeutic index requires:',
                'answer' => 'A. Careful monitoring because effective and toxic concentrations may be close',
                'explanation' => 'Drugs with narrow therapeutic windows require careful dosing and monitoring to maintain efficacy while minimizing toxicity.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Careful monitoring because effective and toxic concentrations may be close', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'No monitoring', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Unlimited dosing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Automatic doubling of dose', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which adverse effect is characteristic of opioid overdose?',
                'answer' => 'A. Respiratory depression',
                'explanation' => 'Respiratory depression is one of the most serious manifestations of opioid toxicity.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Respiratory depression', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Severe hypertension in every patient', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hyperactivity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Excessive salivation only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Beta-lactam antibiotics primarily interfere with:',
                'answer' => 'A. Bacterial cell-wall synthesis',
                'explanation' => 'Beta-lactams inhibit bacterial penicillin-binding proteins involved in peptidoglycan synthesis.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bacterial cell-wall synthesis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Human DNA synthesis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Human cholesterol synthesis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Gastric acid secretion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which drug is a benzodiazepine?',
                'answer' => 'A. Diazepam',
                'explanation' => 'Diazepam is a benzodiazepine that enhances GABA-A receptor-mediated inhibitory neurotransmission.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Diazepam', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Amoxicillin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Metformin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Losartan', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient taking a medication that strongly inhibits CYP3A4 receives another CYP3A4 substrate. What may occur?',
                'answer' => 'A. Increased concentration of the substrate',
                'explanation' => 'CYP3A4 inhibition can reduce metabolism of susceptible substrates and increase systemic exposure.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increased concentration of the substrate', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Guaranteed elimination of the substrate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'No possible pharmacokinetic interaction', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Complete prevention of absorption', 'is_correct' => 0],
                ]
            ],

            // Pharmaceutical Analysis (Q46–Q55)
            [
                'question_text' => 'Beer-Lambert law relates absorbance primarily to:',
                'answer' => 'A. Concentration',
                'explanation' => 'Under suitable conditions, absorbance is proportional to analyte concentration and path length.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Concentration', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Density only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Melting point only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Particle size only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which analytical technique separates compounds based on differential distribution between stationary and mobile phases?',
                'answer' => 'A. Chromatography',
                'explanation' => 'Chromatographic separation depends on differential interactions between analytes, stationary phase, and mobile phase.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Chromatography', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Gravimetry only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Titration only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Microscopy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'High-performance liquid chromatography is particularly useful for:',
                'answer' => 'A. Separating and quantifying pharmaceutical compounds',
                'explanation' => 'HPLC is widely used in pharmaceutical analysis for identification, separation, assay, and impurity testing.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Separating and quantifying pharmaceutical compounds', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Measuring blood pressure', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sterilizing tablets', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Measuring patient weight', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A calibration curve is primarily used to:',
                'answer' => 'A. Relate analytical response to known concentrations',
                'explanation' => 'A calibration curve establishes the relationship between instrument response and analyte concentration.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Relate analytical response to known concentrations', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Sterilize an instrument', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Determine tablet color', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Measure patient adherence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Accuracy in analytical chemistry refers to:',
                'answer' => 'A. Closeness to the accepted or true value',
                'explanation' => 'Accuracy describes how close a measured result is to the accepted reference value.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Closeness to the accepted or true value', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Reproducibility only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Speed of analysis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sample color', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Precision refers to:',
                'answer' => 'A. Agreement among repeated measurements',
                'explanation' => 'Precision reflects the degree of agreement among repeated measurements.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Agreement among repeated measurements', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Closeness to the true value only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sample purity only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Drug potency only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which method commonly uses a standardized solution to determine the concentration of an unknown?',
                'answer' => 'A. Titration',
                'explanation' => 'Titration determines an unknown concentration by reacting the analyte with a standardized reagent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Titration', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Microscopy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Filtration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Centrifugation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If repeated measurements are close to each other but far from the accepted value, the method has:',
                'answer' => 'A. High precision but poor accuracy',
                'explanation' => 'Close clustering demonstrates precision, whereas deviation from the true value demonstrates poor accuracy.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'High precision but poor accuracy', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Poor precision but excellent accuracy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Both perfect accuracy and precision', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'No analytical error', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The limit of detection describes:',
                'answer' => 'A. The lowest amount of analyte that can be detected under defined conditions',
                'explanation' => 'LOD describes the smallest amount that can be reliably distinguished from background under the defined analytical method.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The lowest amount of analyte that can be detected under defined conditions', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The highest possible drug concentration', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The melting point', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The tablet hardness', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Method validation is performed primarily to demonstrate that an analytical method:',
                'answer' => 'A. Is suitable for its intended purpose',
                'explanation' => 'Validation establishes characteristics such as accuracy, precision, specificity, linearity, range, and other relevant performance attributes.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Is suitable for its intended purpose', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Always produces zero error', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Requires no calibration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eliminates all impurities', 'is_correct' => 0],
                ]
            ],

            // Physical Pharmacy & Pharmaceutics (Q56–Q67)
            [
                'question_text' => 'The pH of a solution is related to:',
                'answer' => 'A. Hydrogen ion activity/concentration',
                'explanation' => 'pH expresses the acidity of a solution and is related to hydrogen ion activity.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hydrogen ion activity/concentration', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Tablet weight only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Particle color', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Density alone', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which dosage form is designed to deliver drug through the skin into systemic circulation?',
                'answer' => 'A. Transdermal patch',
                'explanation' => 'Transdermal systems are designed to deliver selected drugs across the skin for systemic effect.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Transdermal patch', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Conventional tablet', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Oral syrup', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eye ointment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A suspension contains:',
                'answer' => 'A. Insoluble solid particles dispersed in a liquid vehicle',
                'explanation' => 'Suspensions contain finely divided insoluble solid particles dispersed throughout a continuous liquid phase.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Insoluble solid particles dispersed in a liquid vehicle', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Only dissolved gases', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Two completely miscible liquids only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Solid drug chemically destroyed in liquid', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An emulsion is:',
                'answer' => 'A. A dispersion of one immiscible liquid in another liquid',
                'explanation' => 'Emulsions contain droplets of one immiscible liquid dispersed in another liquid phase.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A dispersion of one immiscible liquid in another liquid', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'A solid dissolved in a gas', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A pure crystalline solid', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A suspension of bacteria', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which process reduces particle size by mechanical force?',
                'answer' => 'A. Comminution',
                'explanation' => 'Comminution involves reduction of particle size through mechanisms such as milling, grinding, or pulverization.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Comminution', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Evaporation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Distillation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sublimation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Geometric dilution is particularly useful when:',
                'answer' => 'A. A small amount of potent drug must be uniformly mixed with a larger quantity of diluent',
                'explanation' => 'Geometric dilution promotes uniform distribution of a small amount of active ingredient throughout a larger quantity of powder.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A small amount of potent drug must be uniformly mixed with a larger quantity of diluent', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Sterilizing injections', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Measuring blood pressure', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Determining pH', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which excipient is commonly used as a binder in tablet formulation?',
                'answer' => 'A. Povidone',
                'explanation' => 'Povidone can function as a tablet binder, helping particles adhere during granulation and compression.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Povidone', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Sodium chloride only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Water for injection only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Carbon dioxide', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A disintegrant is incorporated into tablets primarily to:',
                'answer' => 'A. Promote breakup of the tablet after administration',
                'explanation' => 'Disintegrants facilitate tablet breakup, allowing drug particles to become available for dissolution.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Promote breakup of the tablet after administration', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increase tablet color only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prevent all drug dissolution', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sterilize the formulation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An enteric-coated tablet is designed primarily to:',
                'answer' => 'A. Resist release in the stomach and release in the intestinal environment',
                'explanation' => 'Enteric coatings are designed to resist gastric conditions and dissolve at a higher intestinal pH.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Resist release in the stomach and release in the intestinal environment', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Release immediately in the mouth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prevent absorption completely', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increase tablet color', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which sterilization method is commonly appropriate for heat-stable aqueous preparations?',
                'answer' => 'A. Moist heat sterilization',
                'explanation' => 'Properly controlled moist heat sterilization can be used for suitable heat-stable aqueous pharmaceutical preparations.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Moist heat sterilization', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Sunlight', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Refrigeration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Simple filtration of the final container only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A preservative in a multidose liquid formulation primarily helps:',
                'answer' => 'A. Reduce microbial growth during use',
                'explanation' => 'Preservatives help inhibit microbial growth in formulations susceptible to contamination during repeated use.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reduce microbial growth during use', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increase tablet hardness', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increase particle size', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eliminate all chemical degradation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Controlled-release dosage forms are designed to:',
                'answer' => 'A. Modify the rate and/or duration of drug release',
                'explanation' => 'Modified-release systems control drug release to achieve a desired concentration-time profile.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Modify the rate and/or duration of drug release', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Always release the entire dose immediately', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prevent all drug absorption', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eliminate metabolism', 'is_correct' => 0],
                ]
            ],

            // Pharmacognosy (Q68–Q72)
            [
                'question_text' => 'Pharmacognosy is primarily concerned with:',
                'answer' => 'A. Natural drugs and medicinal substances from biological sources',
                'explanation' => 'Pharmacognosy deals with crude drugs and medicinal substances obtained from plants, animals, microorganisms, and other natural sources.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Natural drugs and medicinal substances from biological sources', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Only synthetic polymers', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Only hospital administration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Only accounting', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Alkaloids are generally:',
                'answer' => 'A. Nitrogen-containing natural compounds with diverse biological activities',
                'explanation' => 'Alkaloids are a major class of nitrogen-containing secondary metabolites with significant pharmacological activity.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Nitrogen-containing natural compounds with diverse biological activities', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Proteins only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Carbohydrates only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inorganic salts only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Flavonoids belong primarily to which broad class of natural products?',
                'answer' => 'A. Polyphenolic compounds',
                'explanation' => 'Flavonoids are polyphenolic plant secondary metabolites with diverse biological properties.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Polyphenolic compounds', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Proteins', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Lipoproteins', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Steroidal hormones only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A crude plant drug should be properly authenticated primarily to:',
                'answer' => 'A. Ensure correct identity and reduce substitution/adulteration risks',
                'explanation' => 'Authentication ensures the correct biological source and helps prevent substitution, adulteration, and misidentification.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ensure correct identity and reduce substitution/adulteration risks', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increase its color', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Eliminate every chemical constituent', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increase its weight', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Extraction of plant constituents depends on factors including:',
                'answer' => 'A. Solvent properties, particle size, temperature, and extraction time',
                'explanation' => 'Extraction efficiency depends on several physicochemical and operational factors, including solvent polarity, temperature, particle size, and duration.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Solvent properties, particle size, temperature, and extraction time', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Patient blood group only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Tablet hardness only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hospital bed number', 'is_correct' => 0],
                ]
            ],

            // Industrial Pharmacy (Q73–Q77)
            [
                'question_text' => 'Good Manufacturing Practice primarily aims to ensure:',
                'answer' => 'A. Consistent production and control of medicines according to appropriate quality standards',
                'explanation' => 'GMP ensures that pharmaceutical products are consistently produced and controlled according to appropriate quality standards.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Consistent production and control of medicines according to appropriate quality standards', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Maximum advertising expenditure', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Elimination of documentation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Random production processes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which document provides instructions for performing a routine manufacturing or laboratory activity?',
                'answer' => 'A. Standard operating procedure',
                'explanation' => 'SOPs provide standardized documented instructions for performing defined activities consistently.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Standard operating procedure', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Patient prescription only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Advertising poster', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sales receipt', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A batch record is important because it:',
                'answer' => 'A. Documents production and control activities for a specific batch',
                'explanation' => 'Batch documentation supports traceability, accountability, investigation, and quality assurance.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Documents production and control activities for a specific batch', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Replaces quality testing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Eliminates traceability', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Is used only for advertising', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Process validation primarily provides evidence that:',
                'answer' => 'A. A process can consistently produce a product meeting predetermined requirements',
                'explanation' => 'Process validation demonstrates that a controlled process can consistently produce a product meeting predefined quality attributes.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A process can consistently produce a product meeting predetermined requirements', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Every batch requires no testing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Equipment never needs maintenance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Raw materials need no specifications', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If a pharmaceutical product is found to have a serious quality defect after distribution, the manufacturer should:',
                'answer' => 'A. Investigate and initiate appropriate corrective and recall actions when necessary',
                'explanation' => 'Significant quality defects require investigation, risk assessment, appropriate corrective action, and recall procedures when warranted.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Investigate and initiate appropriate corrective and recall actions when necessary', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hide the information', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Continue distribution without assessment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Destroy all records', 'is_correct' => 0],
                ]
            ],

            // THEME 3 — PHARMACEUTICAL SUPPLY MANAGEMENT (Q78–Q83)
            [
                'question_text' => 'The main objective of pharmaceutical procurement is to obtain:',
                'answer' => 'A. Appropriate-quality products in the appropriate quantity at an appropriate cost and time',
                'explanation' => 'Effective procurement balances quality, quantity, cost, timing, and patient/service needs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Appropriate-quality products in the appropriate quantity at an appropriate cost and time', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The largest possible quantity regardless of need', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Only the cheapest products', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Products without quality requirements', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'FEFO means:',
                'answer' => 'A. First Expired, First Out',
                'explanation' => 'FEFO prioritizes products with the earliest expiry dates for distribution or use.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'First Expired, First Out', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'First Entered, First Ordered', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fastest Equipment, Fastest Operation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Final Expiry, Final Output', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacy discovers several medicines that will expire soon. Which inventory principle should guide their prioritization?',
                'answer' => 'A. FEFO',
                'explanation' => 'FEFO reduces wastage by prioritizing stock with the earliest expiry dates.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'FEFO', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Random selection', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Last-expired-first-out', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ignore expiry dates', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'ABC inventory analysis generally classifies items according to:',
                'answer' => 'A. Their relative annual consumption value',
                'explanation' => 'ABC analysis categorizes inventory based primarily on annual consumption value to focus management attention on high-value items.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Their relative annual consumption value', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Their color', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Their dosage form only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Their country of origin only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A stock-out occurs when:',
                'answer' => 'A. Required stock is unavailable when needed',
                'explanation' => 'A stock-out means an item is unavailable when required, potentially interrupting patient care.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Required stock is unavailable when needed', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Inventory is above maximum level', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A medicine has a long expiry date', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A product is newly received', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which practice helps prevent pharmaceutical stock losses?',
                'answer' => 'A. Accurate inventory records and regular physical stock checks',
                'explanation' => 'Accurate records, stock counts, expiry monitoring, and proper storage help reduce losses and improve availability.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Accurate inventory records and regular physical stock checks', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Ignoring expiry dates', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Storing medicines without organization', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Removing batch numbers', 'is_correct' => 0],
                ]
            ],

            // THEME 4 — PHARMACY LAW AND PROFESSIONAL ETHICS (Q84–Q86)
            [
                'question_text' => 'A pharmacist discovers confidential patient information. The pharmacist should:',
                'answer' => 'A. Protect confidentiality except where disclosure is legally or ethically justified',
                'explanation' => 'Patient confidentiality is a fundamental professional obligation, subject to applicable legal and ethical exceptions.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Protect confidentiality except where disclosure is legally or ethically justified', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Share it publicly', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Post it on social media', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Discuss it with friends', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist is asked to dispense a prescription that appears unsafe because of a potentially serious interaction. What is the most appropriate professional response?',
                'answer' => 'A. Assess the problem and clarify with the prescriber before dispensing when appropriate',
                'explanation' => 'Pharmacists have a professional responsibility to identify medication-related problems and communicate with prescribers.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assess the problem and clarify with the prescriber before dispensing when appropriate', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Dispense automatically', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ignore the interaction', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Alter the prescription secretly', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle is fundamental to professional pharmacy practice?',
                'answer' => 'A. Patient welfare and safe, rational medication use',
                'explanation' => 'Pharmacy practice is centered on safe, effective, rational, and ethical use of medicines.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Patient welfare and safe, rational medication use', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Maximizing sales regardless of patient need', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Withholding medication information', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ignoring professional standards', 'is_correct' => 0],
                ]
            ],

            // THEME 5 — DISPENSING AND DRUG INFORMATION SERVICES (Q87–Q100)
            // Drug Informatics (Q87–Q89)
            [
                'question_text' => 'A pharmacist receives a question about a drug interaction. Which source is most appropriate?',
                'answer' => 'A. A reliable, current drug-information reference',
                'explanation' => 'Drug-information questions should be answered using reliable, current, evidence-based sources.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A reliable, current drug-information reference', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Social media comments alone', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'An advertisement alone', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'An unverified message', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A primary literature article is best described as:',
                'answer' => 'A. An original report of research findings',
                'explanation' => 'Primary literature reports original research. Secondary and tertiary sources summarize or interpret information from primary sources.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'An original report of research findings', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'A summary written from several studies only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A drug advertisement', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A patient prescription', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When evaluating drug information, the pharmacist should consider:',
                'answer' => 'A. Evidence quality, relevance, currency, and applicability to the patient',
                'explanation' => 'Critical evaluation requires consideration of evidence quality, validity, relevance, currency, and patient-specific applicability.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Evidence quality, relevance, currency, and applicability to the patient', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Only the article title', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Only the author\'s photograph', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Only the price of the drug', 'is_correct' => 0],
                ]
            ],

            // Pharmacy Practice (Q90–Q97)
            [
                'question_text' => 'Before dispensing a prescription, the pharmacist should verify:',
                'answer' => 'A. Patient, drug, strength, dosage form, dose, route, frequency, duration, and other relevant prescription elements',
                'explanation' => 'Prescription screening is essential to detect errors and ensure safe medication use.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Patient, drug, strength, dosage form, dose, route, frequency, duration, and other relevant prescription elements', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Only the patient\'s name', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Only the color of the package', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Only the price', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A prescription is unclear regarding the dose. What should the pharmacist do?',
                'answer' => 'A. Clarify the prescription before dispensing',
                'explanation' => 'Ambiguous prescriptions should be clarified with the prescriber rather than interpreted through unsafe assumptions.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Clarify the prescription before dispensing', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Guess the dose', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ask the patient to choose', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Double the dose', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient receives an extended-release tablet. Which counseling statement is generally appropriate?',
                'answer' => 'A. Swallow it whole if the product is designed not to be crushed or chewed',
                'explanation' => 'Crushing or chewing certain modified-release formulations can alter drug release and potentially cause toxicity.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Swallow it whole if the product is designed not to be crushed or chewed', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Crush every extended-release tablet', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dissolve every tablet in hot water', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Take two doses together', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist wants to ensure that a patient understands how to use an inhaler. Which technique is most effective?',
                'answer' => 'A. Demonstration followed by teach-back',
                'explanation' => 'Demonstration and teach-back allow the pharmacist to identify and correct administration errors.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Demonstration followed by teach-back', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Give the medicine without explanation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Provide only the price', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Tell the patient to search online', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient reports taking two medicines that may interact. The pharmacist should:',
                'answer' => 'A. Assess the interaction, clinical significance, and possible management',
                'explanation' => 'Not every interaction requires discontinuation. The pharmacist should evaluate severity, mechanism, timing, alternatives, and monitoring.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assess the interaction, clinical significance, and possible management', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Automatically stop both medicines', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ignore it', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Tell the patient to double both doses', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which counseling approach is most patient-centered?',
                'answer' => 'A. Use understandable language and encourage questions',
                'explanation' => 'Patient-centered communication improves understanding, trust, adherence, and medication safety.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use understandable language and encourage questions', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Use unexplained technical terminology', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Interrupt the patient constantly', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Avoid checking understanding', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient forgets doses frequently. What should the pharmacist do first?',
                'answer' => 'A. Identify the reason for nonadherence and develop a suitable intervention',
                'explanation' => 'Nonadherence can result from cost, adverse effects, forgetfulness, misunderstanding, or other barriers. Identifying the cause allows appropriate intervention.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Identify the reason for nonadherence and develop a suitable intervention', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Blame the patient', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increase the dose', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stop treatment immediately', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist identifies a dispensing error before the patient leaves the pharmacy. What should the pharmacist do?',
                'answer' => 'A. Correct the error, assess potential harm, document appropriately, and implement preventive measures',
                'explanation' => 'Medication safety requires transparent error management, appropriate documentation, assessment of potential harm, and system improvement.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Correct the error, assess potential harm, document appropriately, and implement preventive measures', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hide the error', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Blame the patient', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Delete the dispensing record', 'is_correct' => 0],
                ]
            ],

            // Communication Skills (Q98–Q100)
            [
                'question_text' => 'During counseling, the pharmacist asks the patient to repeat the instructions in their own words. This technique is called:',
                'answer' => 'A. Teach-back',
                'explanation' => 'Teach-back verifies whether the patient understands the information by asking them to explain it in their own words.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Teach-back', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Titration', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dispersion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Reconciliation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient appears embarrassed when discussing a sensitive medication issue. The pharmacist should:',
                'answer' => 'A. Provide a respectful and private environment and communicate nonjudgmentally',
                'explanation' => 'Respect, privacy, confidentiality, and nonjudgmental communication are essential for effective pharmacist-patient interactions.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Provide a respectful and private environment and communicate nonjudgmentally', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Discuss the issue loudly in the waiting area', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Laugh about the problem', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Refuse to counsel', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A physician, nurse, and pharmacist disagree about a patient\'s medication plan. What is the best professional approach?',
                'answer' => 'A. Communicate respectfully, review the evidence and patient-specific information, and work toward a safe shared plan',
                'explanation' => 'Interprofessional collaboration improves medication safety and patient outcomes. Differences should be addressed through respectful communication.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Communicate respectfully, review the evidence and patient-specific information, and work toward a safe shared plan', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Refuse to communicate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ignore the other professionals', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Make an undocumented unilateral change', 'is_correct' => 0],
                ]
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'bloom_level' => $q['bloom_level'],
                'approved' => 1,
                'points' => 1,
                'order_number' => $order,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $opt['option_label'],
                    'option_text' => $opt['option_text'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $order++;
        }

        $this->command->info("Seeded {$order} questions with options for Pharmacy Exit Exam.");
    }
}

