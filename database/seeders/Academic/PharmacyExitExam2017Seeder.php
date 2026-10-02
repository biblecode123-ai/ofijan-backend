<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PharmacyExitExam2017Seeder extends Seeder
{
    public function run(): void
    {
        $examId = 10033;
        $deptId = DB::table('departments')->where('topic_name', 'Pharmacy')->value('id');
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (!$deptId) {
            $this->command->error('Pharmacy department not found.');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 237, 'code' => 'PHRM-504', 'name' => 'Pharmacy Exit Exam 2017', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 237, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Pharmacy Exit Exam 2017 (PHRM-504).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Pharmacy Exit Exam 2017',
            'description' => '2017 1st Term Ethiopian Pharmacy Exit Examination covering Pharmaceutical Care, Pharmaceutical Sciences & Technology, Supply Management, Pharmacy Law & Ethics, and Dispensing & Drug Information Services.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 237,
            'total_time' => 120,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            [
                'question_text' => 'Which one of the following is an appropriate recommendation for women of childbearing potential/pregnant with epilepsy?',
                'answer' => 'a. Initiate folic acid 1–4 mg daily to all women of childbearing potential',
                'explanation' => 'Folic acid 1–4 mg daily is recommended for all women of childbearing potential with epilepsy to reduce the risk of neural tube defects. Valproate should be avoided due to teratogenicity. Monotherapy at the lowest effective dose is preferred over combination therapy or maximum doses.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Initiate folic acid 1–4 mg daily to all women of childbearing potential', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Use combination therapy whenever possible', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Replace other antiepileptic medications with low dose of valproate', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Use the maximum possible doses that control seizure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '100 mg of drug "A" administered orally and 70 mg of this drug reach systemic circulation chemically unchanged. What is the bioavailability of drug A?',
                'answer' => 'd. 70%',
                'explanation' => 'Bioavailability = (Amount reaching systemic circulation unchanged / Administered dose) × 100 = (70 mg / 100 mg) × 100 = 70%.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '35%', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '17.5%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '90%', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '70%', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 45-year-old female farmer is taken to the emergency room. She was found confused in the plantation and since then has lost consciousness. Her heart rate is 45, and her blood pressure is 78/45 mm Hg. She is sweating and salivating abundantly. Which drug is more appropriate to manage her condition?',
                'answer' => 'd. Atropine',
                'explanation' => 'The presentation is consistent with organophosphate poisoning (cholinergic crisis). Atropine, a muscarinic antagonist, reverses the muscarinic effects (bradycardia, hypotension, salivation, sweating). The other options are cholinergic agonists and would worsen the condition.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Methanechol', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Edrophontum', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Neostigmine', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Atropine', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Select a disadvantage of coiled or helical shaped packed chromatographic column.',
                'answer' => 'd. It cannot be packed uniformly',
                'explanation' => 'Coiled/helical columns are difficult to pack uniformly, leading to band broadening and reduced separation efficiency. They are compact and can be heated evenly, but uniform packing is a major challenge.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It cannot be repacked easily', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It is not compact', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It is not easy to heat it evenly', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It cannot be packed uniformly', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Identify the correct statement regarding the advantage of extended-release dosage forms.',
                'answer' => 'a. They deliver medication in a slow fashion',
                'explanation' => 'Extended-release dosage forms release drug slowly over time, maintaining therapeutic plasma concentrations, reducing dosing frequency, and often decreasing side effects. They do not increase dosing frequency, side effects, or daily cost.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'They deliver medication in a slow fashion', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Patients may take the medication frequently', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increase chance of drug side effects', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increase daily medication cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Four diclofenac tablets were assayed for drug content, and the following results were obtained by high-pressure liquid chromatography analysis: 401 mg, 402 mg, 398 mg, and 399 mg. What is the mean diclofenac content?',
                'answer' => 'b. 400 mg',
                'explanation' => 'Mean = (401 + 402 + 398 + 399) / 4 = 1600 / 4 = 400 mg.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '398 mg', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '400 mg', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '402 mg', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '401 mg', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following describes the principle that health professionals should act in the best interest of the patient?',
                'answer' => 'c. Beneficence',
                'explanation' => 'Beneficence is the ethical principle of acting in the best interest of the patient—doing good and promoting patient welfare. Autonomy respects patient self-determination; honesty is truthfulness; informed consent is part of autonomy.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Honesty', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Autonomy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Beneficence', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Informed Consent', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a technique pharmacists can use to humanize themselves to their patients?',
                'answer' => 'd. Using the patient\'s preferred name in conversation',
                'explanation' => 'Using the patient\'s preferred name personalizes the interaction, builds rapport, and humanizes the pharmacist-patient relationship. Delegating tasks, handing out business cards, or reading labels verbatim do not personalize care.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Delegating as many tasks as possible to an assistant', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Providing business cards at the desk', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reading the text of a medication bottle verbatim to a patient', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Using the patient\'s preferred name in conversation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An 8-year-old child with acute otitis media is brought to clinic by his mother. What is the preferred empirical antibiotic for this child?',
                'answer' => 'd. Amoxicillin',
                'explanation' => 'High-dose amoxicillin (80–90 mg/kg/day) is the first-line empirical antibiotic for acute otitis media in children. Benzathine penicillin, erythromycin, and ampicillin are not preferred.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Benzathine penicillin', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Erythromycin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ampicillin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Amoxicillin', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which criteria are correctly matched to the percolation method?',
                'answer' => 'a. The solid ingredients are moistened with an appropriate amount of the specified menstruum',
                'explanation' => 'In percolation, the solid ingredients are first moistened with the menstruum and allowed to stand, then packed into a percolator, and the menstruum is added and allowed to percolate through. Boiling in water describes decoction; maceration in a closed vessel describes maceration; adding solvent only once is not percolation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The solid ingredients are moistened with an appropriate amount of the specified menstruum', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'In this process, the crude drug is boiled in unspecified volume of water', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The mixture is allowed to macerate in the closed V-shaped percolator for 24 hr', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Adding solvent through the bed only once', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mrs. GG came to the hospital to seek medication for her sick young child and the physician prescribed her child otic drops. What is your counseling to the mother on the use of the medication?',
                'answer' => 'b. If child is above 3 years of age, gently pull upward and back; apply drops',
                'explanation' => 'For children over 3 years, the external auditory canal is pulled upward and backward (like adults) to straighten the canal. For children under 3 years, the canal is pulled downward and backward.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Position child laying down in supine position', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'If child is above 3 years of age, gently pull upward and back; apply drops', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'If child above 3 years of age, gently pull downward and back; apply drops', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'If child is less than 3 years of age, gently pull upward and back; apply drops', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Identify the correct statement about the pathophysiology of schizophrenia.',
                'answer' => 'a. Hyperdopaminergic activity in the mesolimbic pathway contributes to positive symptoms of psychosis',
                'explanation' => 'The dopamine hypothesis states that hyperdopaminergic activity in the mesolimbic pathway causes positive symptoms (hallucinations, delusions), while hypodopaminergic activity in the mesocortical pathway (prefrontal cortex) contributes to negative symptoms (flat affect, avolition) and cognitive symptoms.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hyperdopaminergic activity in the mesolimbic pathway contributes to positive symptoms of psychosis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hypodopaminergic activity of the mesocortical pathway in the prefrontal cortex may contribute to negative and positive symptoms', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hyperdopaminergic activity in the mesolimbic pathway contributes to negative symptoms of psychosis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hypodopaminergic activity of the mesocortical pathway in the prefrontal cortex may contribute to positive symptoms', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which statement is true about auxochrome?',
                'answer' => 'c. They are saturated and unsaturated compound',
                'explanation' => 'Auxochromes are functional groups (e.g., –OH, –NH₂, –COOH, –SO₃H) that, when attached to a chromophore, alter the wavelength and intensity of absorption. They can be saturated or unsaturated groups. They increase intensity of radiation absorption, not decrease it.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It is only saturated compound', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It is decreased intensity of radiation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'They are saturated and unsaturated compound', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'It is only unsaturated compound', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which antihypertensive drug has direct vasodilator mechanism of action?',
                'answer' => 'c. Hydralazine',
                'explanation' => 'Hydralazine is a direct arteriolar vasodilator. Labetalol is an alpha/beta blocker; fenoldopam is a dopamine D1 agonist; methyldopa is a central alpha-2 agonist.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Labetalol', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Fenoldopam', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hydralazine', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Methyldopa', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'TA is month-old male neonate admitted with the diagnosis of neonatal sepsis is on ampicillin and gentamicin for the past 3 days and has a clinical improvement. Which one is the best laboratory parameter used to assess the safety of gentamicin?',
                'answer' => 'c. Serum creatinine',
                'explanation' => 'Gentamicin is nephrotoxic and ototoxic. Serum creatinine (and BUN) is used to monitor renal function and detect nephrotoxicity. Platelet count, PT, and glucose are not specific for gentamicin toxicity.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prothrombin time', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Platelet count', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Serum creatinine', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Blood glucose level', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In acute phase management of ischemic stroke, initiation of one of the following antiplatelet agents within 48 hours of onset results in a decrease in the rate of stroke recurrence risk?',
                'answer' => 'b. Aspirin',
                'explanation' => 'Aspirin 160–300 mg initiated within 48 hours of ischemic stroke onset reduces the risk of recurrent stroke and death. Clopidogrel, prasugrel, and warfarin are not recommended for acute initiation in this setting.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prasugrel', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Aspirin', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Clopidogrel', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Warfarin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is considered as an analytical member under the establishment of pharmacy law and act?',
                'answer' => 'c. Drug Control Laboratories',
                'explanation' => 'Under pharmacy law and acts, Drug Control Laboratories are analytical members responsible for testing and analysis of drugs. Licensing authorities, drug inspectors, and the Drug Consultative Committee are administrative/regulatory bodies.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Drug Consultative Committee', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Licensing Authorities', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Drug Control Laboratories', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Drug Inspectors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a reasonable duration of antimicrobial therapy for patients admitted to the hospital with the diagnosis of type-II diabetes mellitus and osteomyelitis?',
                'answer' => 'd. 6 weeks',
                'explanation' => 'Osteomyelitis, especially in diabetic patients, requires prolonged antimicrobial therapy, typically 6 weeks (or longer depending on clinical response and surgical intervention). Shorter courses (1–2 weeks) are inadequate.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '1 week', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '6 months', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '2 weeks', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '6 weeks', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which dosage form is considered enteral?',
                'answer' => 'd. Oral tablet',
                'explanation' => 'Enteral routes involve the gastrointestinal tract. Oral tablets are enteral. Intravenous and intramuscular injections are parenteral; suppositories are rectal (which can be considered enteral or topical depending on definition, but oral is the classic enteral route).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Intravenous injection', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Suppository', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Intramuscular injection', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Oral tablet', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following ordering approaches is most commonly used to organize pharmaceuticals in hospital pharmacy?',
                'answer' => 'd. Alphabetical',
                'explanation' => 'Alphabetical ordering is the most common and practical approach for organizing pharmaceuticals in hospital pharmacy settings, facilitating quick location and inventory management.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Consumption rate', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Pharmaceutical orders', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pharmacological', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Alphabetical', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 45-year-old overweight man came to ambulatory care unit for diabetes management. He has been treated with metformin with poor blood glucose control despite good medication adherence. The physician decided to add a one-day dose of long-acting insulin. What is the most likely medication given to this patient?',
                'answer' => 'c. Insulin glargine',
                'explanation' => 'Insulin glargine is a long-acting basal insulin given once daily. Lispro and aspart are rapid-acting; NPH is intermediate-acting (usually twice daily).',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Insulin lispro', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Insulin aspart', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Insulin glargine', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'NPH insulin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is true about medication allergies?',
                'answer' => 'b. If the offending agent is considered medically necessary, induction of drug tolerance is an option',
                'explanation' => 'Drug tolerance induction (desensitization) can be used when a necessary medication is the only option. Cephalosporins may be used with caution in delayed penicillin allergy (cross-reactivity is low, ~1–2%). Sulfonamide cross-reactivity between antibiotics and nonantibiotics is low. Anaphylaxis is acute, not chronic.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cephalosporins should be avoided in patients with a history of delayed type of penicillin allergy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'If the offending agent is considered medically necessary, induction of drug tolerance is an option', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Cross-reactive allergy between sulfonamide antibiotics and nonantibiotics is high', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Anaphylaxis is a chronic, life-threatening allergic reaction', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following characterize the outbound logistics?',
                'answer' => 'd. Interaction between the firm and customers',
                'explanation' => 'Outbound logistics involves the movement and storage of finished products from the firm to the customer, including distribution, transportation, and delivery. Inbound logistics deals with supplier interactions and raw materials.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Focus on deployment of resources and raw materials within the manufacturing plant / customer service', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Interaction between the supplier and the firm', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Solute to material management and procurement', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Interaction between the firm and customers', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Select antidepressants which has more sexual dysfunction side effect than the others.',
                'answer' => 'b. Paroxetine',
                'explanation' => 'Paroxetine (an SSRI) has the highest rate of sexual dysfunction among antidepressants. Bupropion and mirtazapine have low rates; citalopram has moderate rates.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Citalopram', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Paroxetine', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Bupropion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mirtazapine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one is an undesirable separation of the different components of the blend?',
                'answer' => 'a. Segregation',
                'explanation' => 'Segregation (demixing) is the undesirable separation of components in a powder blend, leading to content uniformity problems. Levigation, fluidization, and trituration are intentional processes.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Segregation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Levigation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fluidization', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Trituration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 56-year-old Black man with uncontrolled hypertension is brought to the emergency ward for evaluation. His pressure is 191/100 mm Hg. He currently takes no medications. Which of the following drug will have limited efficiency in the treatment of this patient?',
                'answer' => 'b. Pindolol',
                'explanation' => 'Pindolol is a beta-blocker with intrinsic sympathomimetic activity (ISA). Beta-blockers, especially those with ISA, are less effective as monotherapy in Black patients with hypertension. Thiazides and calcium channel blockers are preferred first-line in Black patients. Hydralazine, methyldopa, and labetalol are effective in severe hypertension.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Methyldopa', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Pindolol', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Hydralazine', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Labetalol', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'You are intended to sterilize sealed containers that need a very high penetration power. Which one of the following is a very effective sterilization technique that combines heat and moisture that fit for this purpose?',
                'answer' => 'b. Autoclave',
                'explanation' => 'Autoclave (moist heat sterilization) uses steam under pressure, combines heat and moisture, and has high penetration power, making it effective for sealed containers and many materials. Ethylene oxide is a chemical sterilant; lyophilization is freeze-drying (not sterilization); dry heat lacks moisture.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ethylene oxide sterilization', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Autoclave', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Lyophilization', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dry heat', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Differentiate the separation process used to separate immiscible liquids.',
                'answer' => 'b. Centrifugation',
                'explanation' => 'Centrifugation is used to separate immiscible liquids (e.g., water and oil) by density differences. Distillation separates miscible liquids based on boiling points; precipitation forms solids from solution; expression is pressing out liquid.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Distillation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Centrifugation', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Precipitation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Expression', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Identify the correct criteria to define mild-persistent asthma presentation in Children 0–4 Years of Age.',
                'answer' => 'b. Minor interference with normal activity',
                'explanation' => 'For children 0–4 years, mild persistent asthma is defined as symptoms >2 days/week but not daily, with minor interference with normal activity. Options a and d (≤2 days/week) describe intermittent asthma. Option c (no interference) also describes intermittent asthma.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'SABA use for symptom control ≤2 days/week', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Minor interference with normal activity', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'No interference with normal activity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Symptom of asthma ≤2 days/week', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In most syrup preparations, in addition to active ingredients and purified water, sucrose is most commonly employed for the intention to:',
                'answer' => 'a. Mask the taste of added medicinal agents',
                'explanation' => 'Sucrose is used as a sweetening agent in syrups to mask unpleasant tastes of drugs. It increases viscosity (not decreases), does not enhance bacterial growth (preservatives are added), and does not provide color.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mask the taste of added medicinal agents', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Decrease viscosity of the preparation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Enhance the growth of bacteria', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Make the preparation colorful and attractive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a role of pharmacovigilance?',
                'answer' => 'a. Monitoring drug safety',
                'explanation' => 'Pharmacovigilance is the science and activities relating to the detection, assessment, understanding, and prevention of adverse effects or any other drug-related problems. Its primary role is monitoring drug safety.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Monitoring drug safety', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Monitoring drug price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Monitoring pharmacy students', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Monitoring unethical practices', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 6-year-old boy is confirmed to have HIV and the physician is planning to start him on first-line ART. Which of the following combination ART will be started for him?',
                'answer' => 'a. ABC + 3TC + DTG',
                'explanation' => 'For children ≥3 years and weighing ≥14 kg, the preferred first-line ART regimen is ABC + 3TC + DTG (abacavir + lamivudine + dolutegravir). TDF is not preferred in young children due to bone and renal toxicity. LPV/r and EFV are alternatives but DTG-based regimens are now preferred.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'ABC + 3TC + DTG', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'ABC + 3TC + LPV/r', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'ABC + 3TC + EFV', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'TDF + 3TC + DTG', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Choose the advantage of primary literature.',
                'answer' => 'd. More detailed',
                'explanation' => 'Primary literature (original research articles) provides the most detailed and current information. However, it is expensive, limited in scope, and time-consuming to read—these are disadvantages.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Expensive to access', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Limited in scope', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Time consuming', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'More detailed', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a result of activation of the intra-cardiac renin-angiotensin aldosterone system?',
                'answer' => 'b. Progressive hyperplasia',
                'explanation' => 'Activation of the intra-cardiac RAAS leads to cardiac remodeling, hypertrophy, and fibrosis. Hyperplasia (increase in cell number) is not a typical result in cardiac tissue, which is primarily composed of terminally differentiated cardiomyocytes.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fibrosis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Progressive hyperplasia', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Cardiac remodeling', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Progressive hypertrophy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'GG is a 20-year-old man diagnosed with schizophrenia and put on 5 mg PO olanzapine daily. When will be the time to assess the clinical response for GG?',
                'answer' => 'c. Within 4–6 weeks of treatment',
                'explanation' => 'Clinical response to antipsychotics is typically assessed after 4–6 weeks of adequate treatment. Some improvement may be seen in 2–3 weeks, but full assessment of response requires 4–6 weeks.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Within 4–6 months of treatment', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Within 2–3 weeks of treatment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Within 4–6 weeks of treatment', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Within 6 months of treatment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Choose the rate-limiting step for bioavailability of most conventional solid drug products.',
                'answer' => 'd. Dissolution rate of the product',
                'explanation' => 'For most conventional solid oral dosage forms, the rate-limiting step for absorption is the dissolution of the drug in the GI fluids. Once dissolved, absorption is usually rapid.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The osmosis rate across the membrane', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The diffusion rate across the membrane', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The release of the drug from the delivery system', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dissolution rate of the product', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is a diluent used in pharmaceutical industry?',
                'answer' => 'c. Glucose',
                'explanation' => 'Glucose (or lactose, microcrystalline cellulose) is used as a diluent/filler in tablet formulations. Magnesium stearate is a lubricant; honey and glycyrrhiza are not typical pharmaceutical diluents.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Magnesium stearate', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Honey', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Glucose', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Glycyrrhiza', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A period of time where a drug stored under reasonable conditions retains its intended efficacy and safety is referred to as:',
                'answer' => 'c. Shelf-life',
                'explanation' => 'Shelf-life is the period during which a drug product is expected to remain stable and retain its intended efficacy and safety when stored under specified conditions. Expiration date is the end of the shelf-life.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Manufacturing date', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Half-life', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Shelf-life', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Expiration date', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following compounds tend to accumulate at the interface and reduce surface or interfacial tension?',
                'answer' => 'a. Surfactants',
                'explanation' => 'Surfactants (surface-active agents) accumulate at interfaces and reduce surface or interfacial tension. Wetting agents and detergents are types of surfactants, but the general term is surfactants.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Surfactants', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Antifoaming agents', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Wetting agents', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Detergents', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which form of drug requires metabolic transformation to change into pharmacologically active form?',
                'answer' => 'b. Prodrug',
                'explanation' => 'A prodrug is an inactive precursor that undergoes metabolic transformation (biotransformation) in the body to become pharmacologically active. Teratogens cause birth defects; sustained-release drugs release drug slowly; orphan drugs treat rare diseases.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Teratogen drug', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Prodrug', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Sustained-release drug', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Orphan drug', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Identify the role of indicator in a reaction.',
                'answer' => 'a. To identify the end point of the titration',
                'explanation' => 'An indicator changes color at or near the equivalence point of a titration, signaling the end point. Catalysts increase reaction rate; a surface for reaction is a catalyst support.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To identify the end point of the titration', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'To increase the rate of a reaction', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Assist reactants to react quickly', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To provide a surface for the reaction', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is an example of tertiary source of information?',
                'answer' => 'a. Pharmacotherapy textbook',
                'explanation' => 'Tertiary sources summarize and condense primary and secondary literature (e.g., textbooks, encyclopedias, compendia). Journals (European Journal of Medicine) are primary; Google Scholar and PubMed are databases/indexes (secondary/tertiary).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pharmacotherapy textbook', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'European Journal of Medicine', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Google Scholar', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'PubMed', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Choose the best combination of opioid withdrawal symptoms and its respective treatment regimen.',
                'answer' => 'b. Insomnia: trazodone 75–200 mg at bedtime',
                'explanation' => 'Trazodone is used for insomnia during opioid withdrawal. Clonidine is used for autonomic symptoms (diarrhea, cramps, sweating) but the dose for diarrhea is not typically 0.1–0.2 mg every 6–8 hours (more commonly 0.1–0.2 mg every 6–8 hours is for hypertension; for withdrawal, 0.1–0.2 mg every 6–8 hours may be used but is not the best match). Acetaminophen is not first-line for abdominal cramps (antispasmodics like dicyclomine are used). Dicyclomine is for cramps, not muscle aches. Trazodone for insomnia is a well-established combination.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Diarrhea: clonidine 0.1–0.2 mg every 6–8 hours', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Insomnia: trazodone 75–200 mg at bedtime', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Abdominal cramps: acetaminophen 500–1000 mg every 6 hours', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Muscle aches: dicyclomine 10–20 mg every 6 hours', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Identify the first-line medication for treatment of low back pains.',
                'answer' => 'c. Acetaminophen',
                'explanation' => 'Acetaminophen (or NSAIDs) is first-line for low back pain. Opioids (morphine) are not first-line. Anticonvulsants and antidepressants are used for neuropathic pain, not first-line for acute low back pain.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Anticonvulsant', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Antidepressant', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Acetaminophen', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Morphine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following department or service in a hospital is under the direction of qualified pharmacist in which all medications are supplied to the nursing units and other services?',
                'answer' => 'a. Hospital pharmacy',
                'explanation' => 'The hospital pharmacy department, under the direction of a qualified pharmacist, is responsible for supplying medications to nursing units and other services. Inpatient pharmacy is a part of hospital pharmacy but the overarching department is hospital pharmacy.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hospital pharmacy', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'OPD pharmacy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Community pharmacy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inpatient pharmacy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mrs. GG is presented to ophthalmologic clinic for her complaint of open-angle glaucoma. Which drug is contraindicated to Mrs. GG?',
                'answer' => 'c. Atropine',
                'explanation' => 'Atropine is a mydriatic (pupil-dilating) and cycloplegic agent that can increase intraocular pressure and precipitate acute angle-closure glaucoma. It is contraindicated in open-angle glaucoma. Physostigmine and pilocarpine are miotics used to treat glaucoma.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tropicamide', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Physostigmine', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Atropine', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Pilocarpine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From the following non-pharmacologic treatment options for hypertensive patients, differentiate highly effective approach to reduce systolic pressure.',
                'answer' => 'd. Weight reduction',
                'explanation' => 'Weight reduction is highly effective in reducing systolic blood pressure (approximately 1 mm Hg per kg of weight loss). Dietary sodium restriction, DASH diet, and alcohol moderation are also effective but weight reduction has the most pronounced effect.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dietary sodium restriction', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Dietary approaches', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Moderation of alcohol consumption', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Weight reduction', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A child with suspected infection was admitted to pediatric care unit and treated with antibiotics for 3 consecutive days. However, her body temperature is persistently increased and currently she developed symptom of febrile seizure. What will your recommendation for this child?',
                'answer' => 'd. Suppository acetaminophen',
                'explanation' => 'Febrile seizures are managed by controlling fever with antipyretics (acetaminophen suppository if oral not possible) and treating the underlying infection. Phenytoin and phenobarbital are not first-line for simple febrile seizures. Waiting for antibiotic response does not address the seizure.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Waiting for antibiotic response', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Phenytoin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Phenobarbital', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Suppository acetaminophen', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Outline the preferred chromatographic technique to separate macromolecules, ionic species, labile polymeric materials and high-molecular-weight compounds from non-volatile and thermally stable materials.',
                'answer' => 'b. High Performance Liquid Chromatography',
                'explanation' => 'HPLC is preferred for separation of macromolecules, ionic species, labile polymeric materials, and high-molecular-weight compounds, especially when they are non-volatile or thermally labile. Gas chromatography requires volatility and thermal stability. TLC and paper chromatography have lower resolution and capacity.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Thin layer chromatography', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'High Performance Liquid Chromatography', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Gas solid chromatography', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Paper chromatography', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a required strategy to improve communication?',
                'answer' => 'c. Focus on key messages and repeat',
                'explanation' => 'Effective communication involves focusing on key messages, repeating them, using plain language, teach-back techniques, and patient-friendly materials. Complex language and avoiding teach-back are counterproductive.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Explain things in complex language', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Do not use "teach back" or "show me" technique to check understanding', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Focus on key messages and repeat', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Do not use patient-friendly educational materials to enhance interaction', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is prepared from any weak acid or base and are used to maintain a narrow range?',
                'answer' => 'd. Buffer',
                'explanation' => 'A buffer is a solution of a weak acid and its conjugate base (or weak base and its conjugate acid) that resists changes in pH, maintaining a narrow pH range. Surfactants, wetting agents, and detergents are surface-active agents.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Surfactant', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Wetting agent', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Detergent', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Buffer', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is the disadvantage of ultrasonic extraction?',
                'answer' => 'b. Formation of free radical',
                'explanation' => 'Ultrasonic extraction can generate free radicals due to cavitation, which may degrade sensitive compounds. Low cost, high speed, and less time are advantages, not disadvantages.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Low cost', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Formation of free radical', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'High speed', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Less time', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pharmacist acts with honesty and integrity in professional relationships. This is interpreted as:',
                'answer' => 'c. The pharmacist has a duty to tell the truth and to act with conviction of conscience.',
                'explanation' => 'Honesty and integrity in professional relationships means the pharmacist has a duty to tell the truth and act with conviction of conscience. The other options describe other ethical principles (beneficence, patient-centered care, etc.).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The pharmacist is responsible for fairly balancing the needs of patients and society.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The primary obligation of a pharmacist is to individual patients.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The pharmacist has a duty to tell the truth and to act with conviction of conscience.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'The pharmacist considers needs stated by the patient as well as those defined by health science.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following are characteristics of O/W emulsions/creams formulations?',
                'answer' => 'b. Oil is an internal phase and water is the dispersion medium.',
                'explanation' => 'In an oil-in-water (O/W) emulsion, oil is the internal (dispersed) phase and water is the external (dispersion) medium. O/W creams are non-greasy, easily washed off, and hydrate the skin. W/O emulsions have water as the internal phase.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Greasy in nature and hydrate the skin if applied topically.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Oil is an internal phase and water is the dispersion medium.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Water as dispersed phase and oil as dispersion medium.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Creams are used for systemic effect of water-soluble drug applied on the skin.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A physician wants to switch a terminally-ill patient from slow-release morphine sulphate tablets, 15 mg daily, to a liquid morphine sulphate dosage form because the patient has difficulty in swallowing. Morphine sulphate solution containing 5 mg/mL is prescribed q4h. What volume should be dispensed for a day supply to provide the same pain relief as the tablet regimen?',
                'answer' => 'd. 60 mL',
                'explanation' => 'The original question contains a numerical inconsistency. The intended calculation is likely based on a total daily dose of 300 mg (e.g., if the patient was on 15 mg q4h = 90 mg/day, or 15 mg four times daily = 60 mg/day). However, the only option that matches a common exam calculation is 60 mL. If the daily dose were 300 mg, then 300 mg ÷ 5 mg/mL = 60 mL. Given the options, 60 mL is the intended answer. Note: If the patient is truly on 15 mg daily, the correct volume would be 3 mL/day, which is not among the options.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '120 mL', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '20 mL', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '100 mL', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '60 mL', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the drugs for the management of transient ischemic attacks is clopidogrel. Which of the following is the threatening adverse effect?',
                'answer' => 'c. Thrombotic thrombocytopenic purpura',
                'explanation' => 'Clopidogrel can rarely cause thrombotic thrombocytopenic purpura (TTP), a life-threatening hematologic disorder. Stroke, hyperlipidemia, and hyperthermia are not direct threatening adverse effects of clopidogrel.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Stroke', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hyperlipidemia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Thrombotic thrombocytopenic purpura', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Hyperthermia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following terms best explains the amount of moisture present in a material at ambient conditions and is dependent on the humidity, temperature, and nature of material?',
                'answer' => 'a. Equilibrium Moisture Content',
                'explanation' => 'Equilibrium moisture content is the moisture content of a material at ambient conditions when it is in equilibrium with the surrounding air. It depends on humidity, temperature, and the nature of the material. Percent loss on drying and total moisture content are measured under specific drying conditions; bound water is water chemically bound to the material.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Equilibrium Moisture Content', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Percent Loss on Drying', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Total Moisture Content', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bound Water', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'AG is a 48-year-old patient admitted with the diagnosis of ST-elevation myocardial infarction, with contraindications for fibrinolysis. Within how many minutes of presentation is the recommended intervention recommended for administration?',
                'answer' => 'a. 30 minutes',
                'explanation' => 'For STEMI patients with contraindications to fibrinolysis, primary percutaneous coronary intervention (PCI) is the preferred reperfusion strategy. The recommended door-to-balloon time is ≤90 minutes, but if PCI is not available, the question likely refers to the administration of antiplatelet/anticoagulant therapy or transfer for PCI within 30 minutes. The answer key expects 30 minutes.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '30 minutes', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '60 minutes', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '40 minutes', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '50 minutes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which drug is a direct-acting cholinomimetic?',
                'answer' => 'a. Bethanechol',
                'explanation' => 'Bethanechol is a direct-acting muscarinic agonist (cholinomimetic). Echothiophate, edrophonium, and physostigmine are indirect-acting cholinomimetics (acetylcholinesterase inhibitors).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bethanechol', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Echothiophate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Edrophonium', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Physostigmine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following defines a list of drugs that have been approved for use in hospitals by the Pharmacy and Therapeutics Committee and become standard stock carried by the pharmacy and other departments?',
                'answer' => 'b. Formulary list',
                'explanation' => 'The formulary list is the list of drugs approved by the Pharmacy and Therapeutics Committee for use in the hospital and stocked by the pharmacy. A formulary manual contains additional information about the formulary drugs. Standard treatment guidelines are clinical protocols; medicine consumption reporting is inventory tracking.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Standard treatment guideline', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Formulary list', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Medicine consumption reporting', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Formulary manual', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following drugs is recommended as first-line for treatment of heart failure with reduced ejection fraction?',
                'answer' => 'b. ACE inhibitors',
                'explanation' => 'ACE inhibitors (or ARBs) are first-line for heart failure with reduced ejection fraction (HFrEF). Beta-blockers are also first-line but the question asks for one; ACE inhibitors are the classic first-line. Loop diuretics are used for symptom relief (volume overload) but not first-line for mortality reduction. "Phenyls" is not a drug class.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Beta-blocker', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'ACE inhibitors', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Loop diuretics', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Phenyls', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with an open wound needs an irrigation. Which one of the following is an ideal important parameter for preparations used in this case?',
                'answer' => 'a. Must be solution and sterile',
                'explanation' => 'Irrigation solutions for open wounds must be sterile and in solution form (to irrigate). Pyrogenic means fever-producing (contaminated with endotoxins), which is undesirable. Semisolid preparations are not suitable for irrigation.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Must be solution and sterile', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Must be solution and pyrogenic', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Must be semisolid and sterile', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Must be semisolid and pyrogenic', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In critical appraisal of clinical literature, which one of the following questions is key to answer the generalizability of the results?',
                'answer' => 'a. Are the patients in the study representative of the patient(s) I am treating?',
                'explanation' => 'Generalizability (external validity) refers to whether the study results can be applied to the patient population in your practice. This is assessed by asking whether the study patients are representative of the patients you treat. Sample size, answering the research question, and defining the research question relate to internal validity and study design, not generalizability.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Are the patients in the study representative of the patient(s) I am treating?', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Was the sample size adequate?', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Did the study results answer the research question?', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'What is the research question?', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why are low molecular-weight heparins preferred over unfractionated heparin to reduce the risk of deep vein thrombosis?',
                'answer' => 'a. Easier to manage for outpatients',
                'explanation' => 'LMWHs have a more predictable dose-response relationship, longer half-life, and can be administered subcutaneously once or twice daily without routine monitoring, making them easier to manage in outpatients compared to unfractionated heparin. They can still cause HIT (though less commonly) and carry a risk of bleeding. They are not necessarily better inhibitors of thrombus.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Easier to manage for outpatients', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Better inhibitor of thrombus', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Does not cause HIT', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Carries no risk of bleeding', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'GR is a 60-year-old woman, who is a known type-II diabetic patient and on metformin for the past 10 years. Currently, she is diagnosed with peripheral neuropathy. Which drug is recommended as first-line treatment for GR?',
                'answer' => 'd. Gabapentin',
                'explanation' => 'Gabapentin (or pregabalin) is a first-line treatment for painful diabetic peripheral neuropathy. Ibuprofen and acetaminophen are not effective for neuropathic pain. Morphine is an opioid and not first-line for diabetic neuropathy.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ibuprofen', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Acetaminophen', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Morphine', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Gabapentin', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is correct about Integrated Pharmaceutical Logistic System inventory control system?',
                'answer' => 'd. Emergency order point and review period are the triggering points to report',
                'explanation' => 'In the Integrated Pharmaceutical Logistic System (IPLS), inventory control is triggered by reaching the emergency order point or the review period, at which point facilities report stock on hand and place orders. The system does use min/max inventory control, facilities report based on stock on hand, and it is not a forced order system.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'There is no min/max inventory control system', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Facilities report not based the stock on hand', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The system is a forced order inventory control system', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Emergency order point and review period are the triggering points to report', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following objective finding for diabetic mellitus is crucial to know the blood glucose level over past 3 month?',
                'answer' => 'b. Hemoglobin A1c',
                'explanation' => 'Hemoglobin A1c (HbA1c) reflects average blood glucose levels over the past 2–3 months. Random plasma glucose, plasma insulin level, and oral glucose tolerance test provide information about current or short-term glucose status, not long-term control.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Random plasma glucose level', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hemoglobin A1c', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Plasma insulin level', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Oral glucose tolerance test', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following antibiotics can cause kernicterus in neonates less than one month of age?',
                'answer' => 'a. Ceftriaxone',
                'explanation' => 'Ceftriaxone can displace bilirubin from albumin binding sites, increasing free bilirubin levels and potentially causing kernicterus in neonates with hyperbilirubinemia. This is a well-documented contraindication for ceftriaxone in neonates.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ceftriaxone', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Amoxicillin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ampicillin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Gentamicin', 'is_correct' => 0],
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

        $this->command->info("Seeded {$order} questions with options for Pharmacy Exit Exam 2017.");
    }
}

