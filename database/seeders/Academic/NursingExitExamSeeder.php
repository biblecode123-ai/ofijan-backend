<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NursingExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10021;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $nursingDeptId = DB::table('departments')->where('name', 'Nursing')->value('id');

        if (!$nursingDeptId) {
            $this->command->error('Nursing department not found!');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 34, 'code' => 'NURS-501', 'name' => 'Nursing Exit Exam Preparation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 34, 'department_id' => $nursingDeptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Nursing Exit Exam Preparation (NURS-501).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Nursing Exit Exam',
            'category_id' => $categoryId,
            'department_id' => $nursingDeptId,
            'course_id' => 34,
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
            [
                'question_text' => 'The nurse is administering sublingual nitroglycerin to a client. Immediately afterward, the client may experience:',
                'answer' => 'B. throbbing headache or dizziness.',
                'explanation' => 'Headache and dizziness commonly occur when nitroglycerin is taken at the beginning of therapy. However, the client usually develops a tolerance.',
                'options' => [
                    ['label' => 'a', 'text' => 'nervousness or paresthesia.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'throbbing headache or dizziness.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'drowsiness or blurred vision.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'tinnitus or diplopia.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client receiving lidocaine I.V. Which factor is most relevant to administration of this medication?',
                'answer' => 'C. Presence of premature ventricular contractions (PVCs) on cardiac monitor',
                'explanation' => 'Lidocaine drips are commonly used to treat clients whose arrhythmias haven\'t been controlled with oral medication and who are having PVCs visible on the cardiac monitor.',
                'options' => [
                    ['label' => 'a', 'text' => 'Decrease in arterial oxygen saturation when measured with a pulse oximetry', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Increase in systemic blood pressure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Presence of premature ventricular contractions (PVCs) on cardiac monitor', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Increase in intracranial pressure (ICP)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is developing a teaching plan for a client who has just been diagnosed with breast cancer. The nurse should include information about which medication?',
                'answer' => 'C. Tamoxifen (Nolvadex)',
                'explanation' => 'Tamoxifen is an estrogen-blocker used to treat both premenopausal and post-menopausal breast cancer and to prevent breast cancer in certain women who are at high risk.',
                'options' => [
                    ['label' => 'a', 'text' => 'Acetaminophen (Tylenol)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Dopamine (Intropin)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tamoxifen (Nolvadex)', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Progesterone (Gesterol 50)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who is taking an anticoagulant. The nurse should teach the client to:',
                'answer' => 'B. avoid foods high in vitamin K.',
                'explanation' => 'The client should avoid consuming large amounts of vitamin K because vitamin K can interfere with anticoagulation.',
                'options' => [
                    ['label' => 'a', 'text' => 'report incidents of diarrhea.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'avoid foods high in vitamin K.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'use a straight razor when shaving.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'take aspirin for pain relief.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is delivering the client\'s 10 a.m. medications. The client is away from his room for a diagnostic study. Which action is the most appropriate for the nurse to take?',
                'answer' => 'C. Lock the medications in the medicine preparation area until the client returns.',
                'explanation' => 'Whenever a client isn\'t immediately available to take the medication, the nurse must put the medicine in a secured area. The nurse should never leave drugs unattended in a client\'s room.',
                'options' => [
                    ['label' => 'a', 'text' => 'Leave the medications on the client\'s bedside table.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ask the client\'s roommate to keep the medications for the client until he returns.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Lock the medications in the medicine preparation area until the client returns.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Have the client skip that dose of medication.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing a site for the insertion of an I.V. catheter. The nurse should treat excess hair at the site by:',
                'answer' => 'C. clipping the hair in the area.',
                'explanation' => 'Hair can be a source of infection and should be removed by clipping. Shaving the area can cause skin abrasions, and depilatories can irritate the skin.',
                'options' => [
                    ['label' => 'a', 'text' => 'leaving the hair intact.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'shaving the area.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'clipping the hair in the area.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Removing the hair with a depilatory.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client receiving patient-controlled analgesia (PCA) for pain management. Which statement about PCA is true?',
                'answer' => 'B. Pain relief is initiated by the client as needed.',
                'explanation' => 'The PCA pump allows for a continuous dose of narcotic delivery and a demand dose initiated by the client. It prevents an accidental overdose because of a programmed lockout interval.',
                'options' => [
                    ['label' => 'a', 'text' => 'The PCA pump can\'t infuse narcotics continuously.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pain relief is initiated by the client as needed.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'No complications related to narcotic delivery by the pump exist.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The nurse prescribes the dosage of narcotic for delivery.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with type 1 diabetes mellitus who exhibits confusion, lightheadedness, and aberrant behavior. The client is still conscious. The nurse should first administer:',
                'answer' => 'C. 15 to 20 g of a fast-acting carbohydrate such as orange juice.',
                'explanation' => 'The client is having a hypoglycemic episode. Because the client is conscious, the nurse should first administer a fast-acting carbohydrate. If unconscious, administer glucagon or IV dextrose.',
                'options' => [
                    ['label' => 'a', 'text' => 'I.M. or subcutaneous glucagon.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'an I.V. bolus of dextrose 50%.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '15 to 20 g of a fast-acting carbohydrate such as orange juice.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '10 U of fast-acting insulin.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for an elderly client who exhibits signs of dementia. The most common cause of dementia in an elderly client is:',
                'answer' => 'D. Alzheimer\'s disease.',
                'explanation' => 'Alzheimer\'s disease is the most common cause of dementia in the elderly, affecting approximately 10% of people over age 65.',
                'options' => [
                    ['label' => 'a', 'text' => 'delirium.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'depression.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'excessive drug use.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Alzheimer\'s disease.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for an elderly female with osteoporosis. When teaching the client, the nurse should include information about which major complication?',
                'answer' => 'A. Bone fracture',
                'explanation' => 'Bone fracture is a major complication of osteoporosis that results when loss of calcium and phosphate increases the fragility of bones.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bone fracture', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Loss of estrogen', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Negative calcium balance', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Dowager\'s hump', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is speaking to a group of women about early detection of breast cancer. The average age of the women in the group is 47. Following the American Cancer Society guidelines, the nurse should recommend that the women:',
                'answer' => 'B. have a mammogram annually.',
                'explanation' => 'ACS guidelines state that women older than age 40 should have a mammogram annually and a clinical examination at least annually.',
                'options' => [
                    ['label' => 'a', 'text' => 'perform breast self-examination annually.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'have a mammogram annually.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'have a hormonal receptor assay annually.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'have a physician conduct a clinical examination every 2 years.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is instructing a premenopausal woman about breast self-examination. The nurse should tell the client to do her self-examination:',
                'answer' => 'D. immediately after her menstrual period.',
                'explanation' => 'Premenopausal women should do their self-examination immediately after the menstrual period, when the breasts are least tender and least lumpy.',
                'options' => [
                    ['label' => 'a', 'text' => 'at the end of her menstrual cycle.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'on the same day each month.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'on the 1st day of the menstrual cycle.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'immediately after her menstrual period.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a group of women to perform breast self-examination. The nurse should explain that the purpose of performing the examination is to discover:',
                'answer' => 'C. changes from previous self-examinations.',
                'explanation' => 'Women are instructed to examine themselves to discover changes that have occurred in the breast. Only a physician can diagnose cancerous lumps.',
                'options' => [
                    ['label' => 'a', 'text' => 'cancerous lumps.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'areas of thickness or fullness.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'changes from previous self-examinations.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'fibrocystic masses.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The American Cancer Society recommends routine screening to detect colorectal cancer. Which screening test for colorectal cancer should the nurse recommend?',
                'answer' => 'C. Annual digital examination after age 50',
                'explanation' => 'The ACS recommends an annual digital examination after age 50 for detecting colorectal cancer.',
                'options' => [
                    ['label' => 'a', 'text' => 'Carcinoembryonic antigen (CEA) test after age 50', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Flexible sigmoidoscopy after age 30', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Annual digital examination after age 50', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Barium enema after age 20', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with a history of renal calculi has progressively lost renal function and is admitted with a diagnosis of chronic renal failure. The physician has prescribed polystyrene sulfonate (Kayexalate). Which of the following is the best reason to use this drug in renal failure?',
                'answer' => 'C. To exchange potassium for sodium',
                'explanation' => 'In renal failure, clients become hyperkalemic. Polystyrene sulfonate provides the mechanism for potassium excretion by pulling potassium into the bowels and exchanging it for sodium.',
                'options' => [
                    ['label' => 'a', 'text' => 'To lower serum phosphate levels', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To correct acidosis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To exchange potassium for sodium', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'To prevent constipation from sorbitol use', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A male client who has had spinal anesthesia is under a physician\'s order to lie flat postoperatively. When the client asks to go to the bathroom, the nurse encourages him to comply with the order. By complying, the client can avoid which of the following?',
                'answer' => 'C. Headache',
                'explanation' => 'Lying flat reduces the risk of headache after spinal anesthesia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hypotension', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Respiratory depression', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Headache', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Pain at the lumbar injection site', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'You\'re participating in a cancer-screening program for colorectal cancer. Which of the following clients presents the fewest risk factors for colon cancer?',
                'answer' => 'C. A 60-year-old man who follows a diet low in fat and high in fiber',
                'explanation' => 'Although this man is over age 40, he follows an appropriate diet and doesn\'t present other common risk factors.',
                'options' => [
                    ['label' => 'a', 'text' => 'A 45-year-old woman with a 25-year history of ulcerative colitis', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A 50-year-old man with a father who died of colon cancer', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A 60-year-old man who follows a diet low in fat and high in fiber', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'A 72-year-old woman with a history of breast cancer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 55-year-old female with autoimmune Addison\'s disease has been admitted with dehydration. Your initial assessment confirms a nursing diagnosis of deficient fluid volume. Which of the following etiologic factors establishes this nursing diagnosis?',
                'answer' => 'B. Mineralocorticoid deficiency',
                'explanation' => 'Mineralocorticoid deficiency in Addison\'s disease causes increased losses of sodium, chloride, water, and potassium in urine, which leads to a fluid volume deficit.',
                'options' => [
                    ['label' => 'a', 'text' => 'Glucocorticoid excess', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Mineralocorticoid deficiency', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Melanocyte-stimulating hormone excess', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Melanocyte-stimulating hormone deficit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client has severe pruritus from hepatitis B. Which of the following nursing measures would best enhance the client\'s comfort?',
                'answer' => 'C. Give tepid water baths.',
                'explanation' => 'Measures to treat pruritus include tepid sponge baths and the use of emollient creams and lotions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Use hot water to increase vasodilation.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Use cold water to decrease itching sensation.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Give tepid water baths.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Avoid lotions and creams.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 46-year-old male client is admitted to the hospital with a suspected diagnosis of hepatitis B. He is jaundiced and complains of weakness. Which of the following should the nurse include in the client\'s care plan?',
                'answer' => 'A. Rest periods after small, frequent meals',
                'explanation' => 'Rest periods and small, frequent meals are necessary for clients with hepatitis B. A diet high in protein is recommended.',
                'options' => [
                    ['label' => 'a', 'text' => 'Rest periods after small, frequent meals', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'A low-protein diet', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Menus selected by the client', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Regular exercise', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client receiving hemodialysis treatments has had surgery to form an arteriovenous fistula. Which of the following is most important for the nurse to be aware of when providing care for this client?',
                'answer' => 'C. Taking a blood pressure reading on the affected arm can cause clotting of the fistula.',
                'explanation' => 'Pressure on the fistula or on the extremity can decrease blood flow and precipitate clotting.',
                'options' => [
                    ['label' => 'a', 'text' => 'Using a stethoscope for auscultating the fistula is contraindicated.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The client feels best immediately after the dialysis treatment.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Taking a blood pressure reading on the affected arm can cause clotting of the fistula.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The client shouldn\'t feel pain during initiation of dialysis.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 30-year-old teacher performs breast self-examinations monthly. Which of the following findings should she report promptly?',
                'answer' => 'C. A hard, nontender mass in the upper outer quadrant of the left breast',
                'explanation' => 'Hard, nontender masses are associated with cancerous tumors. The upper outer quadrant is the most common site.',
                'options' => [
                    ['label' => 'a', 'text' => 'Areolae that are bilaterally darkened in color', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Freely movable masses that become tender before the menstrual period', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A hard, nontender mass in the upper outer quadrant of the left breast', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Multiple tender, round masses in both breasts', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Policy and procedure dictates that hand washing is a requirement when caring for clients. Which statement about hand washing is true?',
                'answer' => 'A. Frequent hand washing reduces transmission of pathogens from one client to another.',
                'explanation' => 'Whether gloves are worn or not, hand washing is required before and after client contact because thorough hand washing reduces the risk of cross-contamination.',
                'options' => [
                    ['label' => 'a', 'text' => 'Frequent hand washing reduces transmission of pathogens from one client to another.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Wearing gloves is a substitute for hand washing.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Bar soap, which is generally available, should be used for hand washing.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Waterless products shouldn\'t be used in situations where running water is unavailable.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is evaluating a postoperative client for infection. Which sign or symptom would be most indicative of infection?',
                'answer' => 'C. Red, warm, tender incision',
                'explanation' => 'Redness, warmth, and tenderness in the incision area should lead the nurse to suspect a postoperative infection.',
                'options' => [
                    ['label' => 'a', 'text' => 'Presence of an indwelling urinary catheter', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Rectal temperature of 100', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Red, warm, tender incision', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'White blood cell (WBC) count of 8,000/ml', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with a fractured hip. The client is combative and confused, and he\'s trying to get out of bed. The nurse should:',
                'answer' => 'B. obtain a physician\'s order to restrain the client.',
                'explanation' => 'It\'s mandatory in most settings to have a physician\'s order before restraining a client.',
                'options' => [
                    ['label' => 'a', 'text' => 'leave the client and get help.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'obtain a physician\'s order to restrain the client.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'read the facility\'s policy on restraints.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'order soft restraints from the storeroom.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client for the risk of falls. The nurse should collect:',
                'answer' => 'A. gait and balance information.',
                'explanation' => 'Assessing the client\'s gait and balance helps determine the risk of falls.',
                'options' => [
                    ['label' => 'a', 'text' => 'gait and balance information.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'the agency\'s restraint policy.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'the family\'s psychosocial history.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'the client\'s dietary preferences.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a bedridden, elderly adult. To prevent pressure ulcers, which intervention should the nurse include in the care plan?',
                'answer' => 'C. Post a turning schedule at the client\'s bedside.',
                'explanation' => 'A turning schedule with a signing sheet will help ensure that the client gets turned and, thus, help prevent pressure ulcers. Turning should occur every 1 to 2 hours.',
                'options' => [
                    ['label' => 'a', 'text' => 'Turn and reposition the client a minimum of every 8 hours.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Vigorously massage lotion into bony prominences.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Post a turning schedule at the client\'s bedside.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Slide the client, rather than lift, when turning.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with late-stage Alzheimer\'s disease. The client\'s wife tells the nurse that the client has become very dependent. The wife feels guilty if she takes any time for herself because the client cries out for her. The nurse should develop which of the following outcomes to assist the client\'s wife?',
                'answer' => 'B. The caregiver distinguishes obligations she must fulfill from those that can be controlled or limited.',
                'explanation' => 'The caregiver must learn to distinguish obligations she must fulfill and limit those that aren\'t necessary.',
                'options' => [
                    ['label' => 'a', 'text' => 'The caregiver learns to explain to the client why she needs time for herself.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The caregiver distinguishes obligations she must fulfill from those that can be controlled or limited.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The caregiver leaves the client at home alone for short periods to encourage independence.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The caregiver avoids asking other family members to help for fear of imposing on them.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who has had an above-the-knee amputation. The client refuses to look at the stump. When the nurse attempts to speak with the client about his surgery, he tells the nurse that he doesn\'t wish to discuss it. The client also refuses to have his family visit. The nursing diagnosis that best describes the client\'s problem is:',
                'answer' => 'C. disturbed body image.',
                'explanation' => 'Disturbed body image is a negative perception of self that makes healthful functioning more difficult. Defining characteristics include not looking at a body part and hiding or overexposing it.',
                'options' => [
                    ['label' => 'a', 'text' => 'hopelessness.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'powerlessness.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'disturbed body image.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'fear', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who has just had a modified radical mastectomy with immediate reconstruction. She\'s in her 30s and has two young children. Although she\'s worried about her future, she seems to be adjusting well. What should the nurse do to support her coping?',
                'answer' => 'D. Refer the client to the American Cancer Society\'s Reach for Recovery program or another support program.',
                'explanation' => 'The nurse can safely approach her about talking with others who have had similar experiences through Reach for Recovery or another formal support group.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tell the client\'s spouse or partner to be supportive while she recovers.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encourage the client to proceed with the next phase of treatment.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Recommend that the client remain cheerful for the sake of her children.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Refer the client to the American Cancer Society\'s Reach for Recovery program or another support program.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse walks into the room of a client who has had surgery for testicular cancer. The client says that he\'ll be undesirable to his wife, and he becomes tearful. He expresses that he\'s spoiled a happy, satisfying sex life with his wife, and says that he thinks it might be best if he would just die. Based on these signs and symptoms, which nursing diagnosis would be most appropriate?',
                'answer' => 'A. Situational low self-esteem',
                'explanation' => 'The signs and symptoms are typical of a client with situational low self-esteem.',
                'options' => [
                    ['label' => 'a', 'text' => 'Situational low self-esteem', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Unilateral neglect', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Social isolation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Risk for loneliness', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client who has recently had surgery for prostate cancer expresses to the nurse feelings of anger toward God, his church, and the clergy. Which intervention isn\'t appropriate for this client?',
                'answer' => 'B. Inviting the client\'s clergyman to visit him',
                'explanation' => 'The nurse shouldn\'t invite his clergyman to visit the client unless the client specifically asks to see that member of the clergy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Acknowledging the client\'s spiritual distress', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Inviting the client\'s clergyman to visit him', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Encouraging the client to discuss religious beliefs and practices', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Encouraging the client to discuss concerns with the clergy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is working in a support group for clients with acquired immunodeficiency syndrome (AIDS). Which point is most important for the nurse to stress?',
                'answer' => 'C. Following safer-sex practices',
                'explanation' => 'It\'s essential that AIDS clients follow safer-sex practices to prevent transmission of the human immunodeficiency virus.',
                'options' => [
                    ['label' => 'a', 'text' => 'Avoiding the use of recreational drugs and alcohol', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Refraining from telling anyone about the diagnosis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Following safer-sex practices', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Telling potential sex partners about the diagnosis, as required by law', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing to begin one-person cardiopulmonary resuscitation. The nurse should first:',
                'answer' => 'A. establish unresponsiveness.',
                'explanation' => 'The correct sequence begins with establishing unresponsiveness. The nurse should then call for help, open the airway, and check for breathing and pulse.',
                'options' => [
                    ['label' => 'a', 'text' => 'establish unresponsiveness.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'call for help.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'open the airway.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'assess the client for a carotid pulse.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who is experiencing sinus bradycardia with a pulse rate of 40 beats/minute. His blood pressure is 80/50 mm Hg, and he complains of dizziness. Which medication would be used to treat his bradycardia?',
                'answer' => 'A. Atropine',
                'explanation' => 'I.V. push atropine is used to treat symptomatic bradycardia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Atropine', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Dobutamine (Dobutrex)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Vasopressin (Pitressin)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Lidocaine (Xylocaine)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who has a tracheostomy tube and is undergoing mechanical ventilation. The nurse can help prevent tracheal dilation, a complication of tracheostomy tube placement, by:',
                'answer' => 'C. using the minimal air leak technique with cuff pressure less than 25 cm H2O.',
                'explanation' => 'To prevent tracheal dilation, a minimal-leak technique should be used and the pressure should be kept at less than 25 cm H2O.',
                'options' => [
                    ['label' => 'a', 'text' => 'suctioning the tracheostomy tube frequently.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'using a cuffed tracheostomy tube.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'using the minimal air leak technique with cuff pressure less than 25 cm H2O.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'keeping the tracheostomy tube plugged.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing postprocedure care for a client who underwent percutaneous lithotripsy. The nurse should instruct the client to:',
                'answer' => 'C. notify the physician about cloudy or foul-smelling urine.',
                'explanation' => 'The client should report the presence of foul-smelling or cloudy urine as these may indicate infection.',
                'options' => [
                    ['label' => 'a', 'text' => 'limit oral fluid intake for 1 to 2 weeks.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'report the presence of fine, sandlike particles through the nephrostomy tube.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'notify the physician about cloudy or foul-smelling urine.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'report bright pink urine within 24 hours after the procedure.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client in acute renal failure. The nurse should expect hypertonic glucose, insulin infusions, and sodium bicarbonate to be used to treat:',
                'answer' => 'C. hyperkalemia.',
                'explanation' => 'Hyperkalemia is a common complication of acute renal failure. Glucose and regular insulin with sodium bicarbonate can temporarily prevent cardiac arrest by moving potassium into cells.',
                'options' => [
                    ['label' => 'a', 'text' => 'hypernatremia.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'hypokalemia.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'hyperkalemia.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'hypercalcemia.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing home care instructions to a client who has recently had a skin graft. It\'s most important that the client remember to:',
                'answer' => 'B. protect the graft from direct sunlight.',
                'explanation' => 'To avoid burning and sloughing, the client must protect the graft from direct sunlight.',
                'options' => [
                    ['label' => 'a', 'text' => 'use cosmetic camouflage techniques.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'protect the graft from direct sunlight.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'continue physical therapy.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'apply lubricating lotion to the graft site.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who underwent a subtotal gastrectomy 24 hours earlier. The client has a nasogastric (NG) tube. The nurse should:',
                'answer' => 'C. irrigate the NG tube gently with normal saline solution.',
                'explanation' => 'The nurse can gently irrigate the tube but must take care not to reposition it. Repositioning can cause bleeding.',
                'options' => [
                    ['label' => 'a', 'text' => 'apply suction to the NG tube every hour.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'clamp the NG tube if the client complains of nausea.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'irrigate the NG tube gently with normal saline solution.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'reposition the NG tube if pulled out.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is to be discharged from an acute care facility following treatment for right leg thrombophlebitis. The nurse notes that the client\'s leg is pain-free, without redness or edema. The nurse\'s actions reflect which step of the nursing process?',
                'answer' => 'D. Evaluation',
                'explanation' => 'The nursing actions described constitute evaluation of the expected outcomes.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assessment', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Analysis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Implementation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Evaluation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who recently underwent a total hip replacement. The nurse should:',
                'answer' => 'D. limit client hip flexion when sitting.',
                'explanation' => 'Instruct the client to limit hip flexion to 90 degrees while sitting. Supply an elevated toilet seat and caution against crossing legs or sitting in low/soft chairs.',
                'options' => [
                    ['label' => 'a', 'text' => 'ease the client onto a low toilet seat.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'allow the client\'s legs to be crossed at the knees when out of bed.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'use soft chairs when the client is sitting out of bed.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'limit client hip flexion when sitting.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with an acute bleeding cerebral aneurysm. The nurse should do all of the following except:',
                'answer' => 'B. keep the client in one position to decrease bleeding.',
                'explanation' => 'The nurse shouldn\'t keep the client in one position but rather carefully reposition the client often (at least every hour).',
                'options' => [
                    ['label' => 'a', 'text' => 'position the client to prevent airway obstruction.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'keep the client in one position to decrease bleeding.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'administer I.V. fluid as ordered and monitor for signs of fluid volume excess.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'maintain the client in a quiet environment.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When caring for a client who\'s being treated for hyperthyroidism, it\'s important to:',
                'answer' => 'C. balance the client\'s periods of activity and rest.',
                'explanation' => 'A client with hyperthyroidism needs to be encouraged to balance periods of activity and rest. The environment should be kept cool.',
                'options' => [
                    ['label' => 'a', 'text' => 'provide extra blankets and clothing to keep the client warm.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'monitor for signs of restlessness, sweating, and excessive weight loss during thyroid replacement therapy.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'balance the client\'s periods of activity and rest.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'encourage the client to be active to prevent constipation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which intervention should the nurse try first with a client who exhibits signs of sleep disturbance?',
                'answer' => 'D. Provide the client with normal sleep aids, such as pillows, back rubs, and snacks.',
                'explanation' => 'The nurse should begin with the simplest interventions, such as pillows or snacks, before interventions that require greater skill such as relaxation techniques.',
                'options' => [
                    ['label' => 'a', 'text' => 'Administer sleeping medication before bedtime.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ask the client each morning to describe the quality of sleep during the previous night.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Teach the client relaxation techniques such as guided imagery and meditation.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Provide the client with normal sleep aids, such as pillows, back rubs, and snacks.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When preparing a client for an enema, the nurse should help him into the:',
                'answer' => 'A. left-lateral Sims\' position.',
                'explanation' => 'Left-lateral Sims\' position will facilitate the flow by gravity into the descending colon.',
                'options' => [
                    ['label' => 'a', 'text' => 'left-lateral Sims\' position.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'prone position.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'right-lateral Sims\' position.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'right Fowler\'s position.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with a right ankle sprain. When applying cold to a client\'s injury, the nurse should:',
                'answer' => 'A. apply it immediately after the injury occurs.',
                'explanation' => 'Apply cold immediately to minimize edema.',
                'options' => [
                    ['label' => 'a', 'text' => 'apply it immediately after the injury occurs.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'use sterile technique.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'secure the cooling device with pins so that it doesn\'t fall off.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'discontinue any application longer than 3 hours.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client with a history of atherosclerosis. To decrease the risk of atherosclerosis, the nurse should encourage the client to:',
                'answer' => 'B. increase his activity level.',
                'explanation' => 'The client should be encouraged to increase his activity level. Maintaining ideal weight, following a low-cholesterol diet, and avoiding stress are also important.',
                'options' => [
                    ['label' => 'a', 'text' => 'avoid focusing on his weight.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'increase his activity level.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'follow a regular diet.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'continue leading a high-stress lifestyle.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client diagnosed with basal cell epithelioma. The most common cause of basal cell epithelioma is:',
                'answer' => 'C. exposure to the sun.',
                'explanation' => 'The sun is the best known and most common cause of basal cell epithelioma.',
                'options' => [
                    ['label' => 'a', 'text' => 'immunosuppression.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'radiation exposure.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'exposure to the sun.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'burns.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is giving instructions to a client who is going home with a cast on his leg. Which point is most critical?',
                'answer' => 'D. Reporting signs of impaired circulation',
                'explanation' => 'Reporting signs of impaired circulation is the most critical. Signs of impaired circulation must be reported to the physician immediately to prevent permanent damage.',
                'options' => [
                    ['label' => 'a', 'text' => 'Using crutches properly', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Exercising joints above and below the cast, as ordered', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Avoiding walking on a leg cast without the physician\'s permission', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Reporting signs of impaired circulation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client undergoes a surgical procedure that requires the use of general anesthesia. Following general anesthesia, the client is most at risk for:',
                'answer' => 'A. atelectasis.',
                'explanation' => 'Atelectasis occurs when the postoperative client fails to move, cough, and breathe deeply. With good nursing care, this is an avoidable complication.',
                'options' => [
                    ['label' => 'a', 'text' => 'atelectasis.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'anemia.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'dehydration.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'peripheral edema.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who recently underwent a tracheostomy. The first priority when caring for a client with a tracheostomy is:',
                'answer' => 'B. keeping his airway patent.',
                'explanation' => 'Maintaining a patent airway is the most basic and most critical human need.',
                'options' => [
                    ['label' => 'a', 'text' => 'helping him communicate.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'keeping his airway patent.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'encouraging him to perform activities of daily living.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'preventing him from developing an infection.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is working on a surgical floor. The nurse must logroll a client following a:',
                'answer' => 'A. laminectomy.',
                'explanation' => 'The client who has had spinal surgery, such as laminectomy, must be logrolled to keep the spinal column straight when turning.',
                'options' => [
                    ['label' => 'a', 'text' => 'laminectomy.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'thoracotomy.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'hemorrhoidectomy.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'cystectomy.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client underwent cataract removal with an intraocular lens implant. The nurse is giving the client discharge instructions. These instructions should include which of the following?',
                'answer' => 'D. Avoid straining during bowel movement or bending at the waist.',
                'explanation' => 'The client should avoid straining, lifting heavy objects, and coughing harshly because these activities increase intraocular pressure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Avoid lifting objects weighing more than 5 lb (2.27 kg).', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Lie on your abdomen when in bed.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Keep rooms brightly lit.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Avoid straining during bowel movement or bending at the waist.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When caring for a client with the nursing diagnosis Impaired swallowing related to neuromuscular impairment, the nurse should:',
                'answer' => 'B. elevate the head of the bed 90 degrees during meals.',
                'explanation' => 'The head of the bed must be elevated while the client is eating. Thickened liquids decrease aspiration risk.',
                'options' => [
                    ['label' => 'a', 'text' => 'position the client in a supine position.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'elevate the head of the bed 90 degrees during meals.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'encourage the client to remove dentures.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'encourage thin liquids for dietary intake.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When performing an assessment, the nurse identifies the following signs and symptoms: impaired coordination, decreased muscle strength, limited range of motion, and the client\'s reluctance to move. These signs and symptoms indicate which nursing diagnosis?',
                'answer' => 'B. Impaired physical mobility',
                'explanation' => 'Impaired physical mobility is a limitation of physical movement identified by the characteristics found in this client.',
                'options' => [
                    ['label' => 'a', 'text' => 'Health-seeking behavior', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Impaired physical mobility', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Disturbed sensory perception', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Deficient knowledge', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Before weaning a client from a ventilator, which assessment parameter is most important for the nurse to review?',
                'answer' => 'B. Baseline arterial blood gas (ABG) levels',
                'explanation' => 'Before weaning a client from mechanical ventilation, it\'s most important to have baseline ABG levels. During the weaning process, ABG levels will be checked to assess tolerance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fluid intake for the last 24 hours', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Baseline arterial blood gas (ABG) levels', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Prior outcomes of weaning', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Electrocardiogram (ECG) results', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client with genital herpes. Education for this client should include an explanation of:',
                'answer' => 'D. the importance of informing his partner of the disease.',
                'explanation' => 'Clients with genital herpes should inform their partners of the disease.',
                'options' => [
                    ['label' => 'a', 'text' => 'the need for the use of petroleum products.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'why the disease is transmittable only when visible lesions are present.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'the option of disregarding safer-sex practices, now that he\'s already infected.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'the importance of informing his partner of the disease.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 25-year-old client asks the nurse how often and when she should perform breast self-examinations. The nurse should tell her:',
                'answer' => 'B. every month, 7 to 10 days after menses starts.',
                'explanation' => 'Breast self-examinations should be performed every month, 7 to 10 days after menses start.',
                'options' => [
                    ['label' => 'a', 'text' => 'every month, timing isn\'t important.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'every month, 7 to 10 days after menses starts.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'every month, 7 to 10 days before menses starts.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'breast self-examinations aren\'t necessary until after the first mammography.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A male client should be taught about testicular examinations:',
                'answer' => 'D. before age 20.',
                'explanation' => 'Testicular cancer commonly occurs in men between ages 20 and 30. A male client should be taught how to perform testicular self-examination before age 20.',
                'options' => [
                    ['label' => 'a', 'text' => 'when sexual activity starts.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'after age 60.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'after age 40.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'before age 20.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When performing an abdominal assessment, the nurse should follow which examination sequence?',
                'answer' => 'A. Inspection, auscultation, percussion, and palpation',
                'explanation' => 'The correct sequence for abdominal assessment is inspection, auscultation, percussion, and palpation because this prevents altering bowel sounds with palpation before auscultation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Inspection, auscultation, percussion, and palpation', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Inspection, auscultation, palpation, and percussion', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Inspection, percussion, palpation, and auscultation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Inspection, palpation, percussion, and auscultation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing breast cancer education at a community facility. The American Cancer Society recommends that women get mammograms:',
                'answer' => 'A. yearly after age 40.',
                'explanation' => 'The American Cancer Society recommends a mammogram yearly for women over age 40.',
                'options' => [
                    ['label' => 'a', 'text' => 'yearly after age 40.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'after the birth of the first child and every 2 years thereafter.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'after the first menstrual period and annually thereafter.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'every 3 years between ages 20 and 40 and annually thereafter.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client asks the nurse what PSA is. The nurse should reply that it stands for:',
                'answer' => 'A. prostate-specific antigen, used to screen for prostate cancer.',
                'explanation' => 'PSA stands for prostate-specific antigen, which is used to screen for prostate cancer.',
                'options' => [
                    ['label' => 'a', 'text' => 'prostate-specific antigen, used to screen for prostate cancer.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'protein serum antigen, used to determine protein levels.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'pneumococcal strep antigen, a bacteria that causes pneumonia.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Papanicolaou-specific antigen, used to screen for cervical cancer.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing teaching to a client who\'s at risk for coronary artery disease (CAD). The nurse tells the client that CAD has many risk factors. Risk factors that can be controlled or modified include:',
                'answer' => 'C. obesity, inactivity, diet, and smoking.',
                'explanation' => 'Risk factors for CAD that can be controlled or modified include obesity, inactivity, diet, stress, and smoking. Gender and family history cannot be controlled.',
                'options' => [
                    ['label' => 'a', 'text' => 'gender, obesity, family history, and smoking.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'inactivity, stress, gender, and smoking.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'obesity, inactivity, diet, and smoking.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'stress, family history, and obesity.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is performing an admission assessment on a client admitted with a diagnosis of small bowel obstruction. When assessing the client\'s pulse:',
                'answer' => 'C. count for 60 seconds.',
                'explanation' => 'When assessing a pulse rate, the nurse should count for 60 seconds to adequately assess regularity.',
                'options' => [
                    ['label' => 'a', 'text' => 'always count for 30 seconds and multiply by 2.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'count the apical pulse only.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'count for 60 seconds.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'count for 15 seconds and multiply by 4.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When inserting a urinary catheter, the nurse can facilitate the insertion by asking the client to:',
                'answer' => 'B. breathe deeply.',
                'explanation' => 'When inserting a urinary catheter, facilitate insertion by asking the client to breathe deeply. This will relax the urinary sphincter.',
                'options' => [
                    ['label' => 'a', 'text' => 'initiate a stream of urine.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'breathe deeply.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'turn to the side.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'hold the labia or shaft of penis.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with a colostomy. The client tells the nurse that he makes small pin holes in the drainage bag to help relieve gas. The nurse should teach him that this action:',
                'answer' => 'A. destroys the odor-proof seal.',
                'explanation' => 'Any hole, no matter how small, will destroy the odor-proof seal of a drainage bag.',
                'options' => [
                    ['label' => 'a', 'text' => 'destroys the odor-proof seal.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'won\'t affect the colostomy system.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'is appropriate for relieving the gas in a colostomy system.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'destroys the moisture barrier seal.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse must administer an enema to an adult client. The appropriate depth for inserting an enema into an average-sized adult is:',
                'answer' => 'B. 3" to 4" (7.5 to 10 cm).',
                'explanation' => 'Appropriate depth for inserting an enema into an average size adult client is 3" to 4".',
                'options' => [
                    ['label' => 'a', 'text' => '1" to 2" (2.5 to 5 cm).', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '3" to 4" (7.5 to 10 cm).', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '4" to 6" (10 to 15 cm).', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '6" to 8" (15 to 20 cm).', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is prescribed transcutaneous electrical nerve stimulation (TENS) for pain relief. The rationale for using TENS is to:',
                'answer' => 'D. block painful stimuli traveling over small nerve fibers.',
                'explanation' => 'The rationale for using TENS for pain relief is to block painful stimuli traveling over small nerve fibers.',
                'options' => [
                    ['label' => 'a', 'text' => 'help relax tense muscles.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'prevent stiffness and further loss of mobility.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'reduce swelling and inflammation.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'block painful stimuli traveling over small nerve fibers.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse must assess skin turgor of an elderly client. When evaluating skin turgor, the nurse should remember that:',
                'answer' => 'C. inelastic skin turgor is a normal part of aging.',
                'explanation' => 'Inelastic skin turgor is a normal part of aging.',
                'options' => [
                    ['label' => 'a', 'text' => 'overhydration causes the skin to tent.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'dehydration causes the skin to appear edematous and spongy.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'inelastic skin turgor is a normal part of aging.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'normal skin turgor is moist and boggy.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client who may be in the early stages of dehydration. Early manifestations of dehydration include:',
                'answer' => 'D. thirst or confusion.',
                'explanation' => 'Early signs and symptoms of dehydration include thirst, irritability, confusion, and dizziness.',
                'options' => [
                    ['label' => 'a', 'text' => 'coma or seizures.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'sunken eyeballs and poor skin turgor.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'increased heart rate with hypotension.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'thirst or confusion.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client who recently had a cerebrovascular accident requires a cane to ambulate. When teaching about cane use, the rationale for holding a cane on the uninvolved side is to:',
                'answer' => 'B. distribute weight away from the involved side.',
                'explanation' => 'Holding a cane on the uninvolved side distributes weight away from the involved side.',
                'options' => [
                    ['label' => 'a', 'text' => 'prevent leaning.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'distribute weight away from the involved side.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'maintain stride length.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'prevent edema.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is developing a teaching plan for a client who must undergo an above-the-knee amputation of the left leg. After a leg amputation, exercise of the remaining limb:',
                'answer' => 'C. should begin the day after surgery.',
                'explanation' => 'Exercise should begin the day after surgery to maintain muscle tone of the remaining limb.',
                'options' => [
                    ['label' => 'a', 'text' => 'isn\'t necessary.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'should begin immediately postoperatively.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'should begin the day after surgery.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'begins at a rehabilitation center.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing to remove a previously applied topical medication from a client. The rationale for removing previously applied topical medications before applying new medications is to:',
                'answer' => 'D. avoid administering more than the prescribed dose.',
                'explanation' => 'The nurse should remove previously applied topical medications before applying new medications to prevent accumulation of medication that exceeds the prescribed dose.',
                'options' => [
                    ['label' => 'a', 'text' => 'decrease the possibility of absorption on the nurse\'s skin.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'allow distribution of medication.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'prevent soiling of the client\'s clothes.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'avoid administering more than the prescribed dose.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is administering eyedrops to a client with glaucoma. To achieve maximum absorption, the nurse should instill the eye drop into the:',
                'answer' => 'A. conjunctival sac.',
                'explanation' => 'The nurse should instill the eyedrop into the conjunctival sac where absorption can best take place.',
                'options' => [
                    ['label' => 'a', 'text' => 'conjunctival sac.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'pupil.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'sclera.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'vitreous humor.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is administering eardrops to an adult client. To straighten the ear canal in an adult client before instilling the drops, the nurse should gently pull the:',
                'answer' => 'C. auricle up and back.',
                'explanation' => 'To straighten the ear canal in an adult client to instill eardrops, gently pull the auricle up and back.',
                'options' => [
                    ['label' => 'a', 'text' => 'auricle down and back.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'tragus down and back.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'auricle up and back.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'tragus up and back.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client about using vaginal medications. The nurse should instruct the client to:',
                'answer' => 'D. use only a water-soluble lubricant when inserting a suppository.',
                'explanation' => 'The nurse should instruct the client to use only a water-soluble lubricant when inserting a suppository.',
                'options' => [
                    ['label' => 'a', 'text' => 'use a tampon after insertion to increase medication absorption.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'release and pull up on the applicator before removal.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'never refrigerate suppositories.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'use only a water-soluble lubricant when inserting a suppository.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is administering sublingual nitroglycerin to a client with chest pain. The nurse should place the medication:',
                'answer' => 'C. under the tongue.',
                'explanation' => 'Sublingual medication should be placed under the tongue.',
                'options' => [
                    ['label' => 'a', 'text' => 'in the cheek.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'on the tip of the tongue.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'under the tongue.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'under the lower lid of the eye.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client has an order for 5,000 U of subcutaneous (S.C.) heparin, every 12 hours. When injecting heparin S.C., the nurse should:',
                'answer' => 'C. use a 90-degree angle for insertion.',
                'explanation' => 'When injecting heparin S.C., the nurse should not aspirate, should inject at a 90-degree angle, and rotate injection sites.',
                'options' => [
                    ['label' => 'a', 'text' => 'aspirate after the injection.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'use the Z-track method.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'use a 90-degree angle for insertion.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'always use the same injection site.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing a client for insertion of an I.V. catheter. When selecting a site on the hand or arm for insertion of an I.V. catheter, the nurse should:',
                'answer' => 'B. choose a distal site.',
                'explanation' => 'When selecting a site for insertion of an I.V. catheter, the nurse should choose a distal site, leaving the upper veins available for subsequent cannulations.',
                'options' => [
                    ['label' => 'a', 'text' => 'choose a proximal site.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'choose a distal site.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'have the client hold his arm over his head.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'leave the tourniquet on for at least 5 minutes.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is performing an assessment on a client who has developed a paralytic ileus. The client\'s bowel sounds will be:',
                'answer' => 'B. hypoactive.',
                'explanation' => 'If a paralytic ileus occurs, bowel sounds will be hypoactive or absent.',
                'options' => [
                    ['label' => 'a', 'text' => 'hyperactive.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'hypoactive.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'high-pitched.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'blowing.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is instructing a client about the use of antiembolism stockings. Antiembolism stockings help prevent deep vein thrombosis (DVT) by:',
                'answer' => 'D. forcing blood into the deep venous system.',
                'explanation' => 'Antiembolism stockings prevent DVT by forcing blood into the deep venous system, instead of allowing blood to pool.',
                'options' => [
                    ['label' => 'a', 'text' => 'encouraging ambulation to prevent pooling of blood.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'providing warmth to the extremity.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'elevating the extremity to prevent pooling of blood.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'forcing blood into the deep venous system.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who\'s hypoglycemic. This client will have a blood glucose level:',
                'answer' => 'A. below 70 mg/dl.',
                'explanation' => 'A blood glucose level below 70 mg/dl is considered hypoglycemic.',
                'options' => [
                    ['label' => 'a', 'text' => 'below 70 mg/dl.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'between 70 and 120 mg/dl.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'between 120 and 180 mg/dl.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'above 180 mg/dl.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client has sustained a right tibial fracture and has just had a cast applied. Which instruction should the nurse provide in his cast care?',
                'answer' => 'B. Keep your right leg elevated above heart level.',
                'explanation' => 'The leg should be elevated to promote venous return and prevent edema.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cover the cast with a blanket until the cast dries.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Keep your right leg elevated above heart level.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Use a knitting needle to scratch itches inside the cast.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A foul smell from the cast is normal.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is developing a teaching plan for a client with diabetes mellitus. A client with diabetes mellitus should:',
                'answer' => 'C. wash and inspect feet daily.',
                'explanation' => 'Diabetic clients should wash their feet daily to allow for daily inspection.',
                'options' => [
                    ['label' => 'a', 'text' => 'use commercial preparations to remove corns.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'cut toenails by rounding edges.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'wash and inspect feet daily.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'walk barefoot at least once each day.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a group of patient-care attendants about infection-control measures. The nurse tells the group that the first line of intervention for preventing the spread of infection is:',
                'answer' => 'C. washing hands.',
                'explanation' => 'Hand washing is the first line of intervention for preventing the spread of infection.',
                'options' => [
                    ['label' => 'a', 'text' => 'wearing gloves.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'administering antibiotics.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'washing hands.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'assigning private rooms for clients.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client receiving total parental nutrition is prescribed a 24-hour urine test. When initiating a 24-hour urine specimen, the collection time should:',
                'answer' => 'B. start after a known voiding.',
                'explanation' => 'When initiating a 24-hour urine specimen, have the client void, then start the timing.',
                'options' => [
                    ['label' => 'a', 'text' => 'start with the first voiding.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'start after a known voiding.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'always be with first morning urine.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'always be the evening\'s last void as the last sample.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client has undergone a left hemicolectomy for bowel cancer. Which activities prevent the occurrence of postoperative pneumonia in this client?',
                'answer' => 'C. Coughing, breathing deeply, frequent repositioning, and using an incentive spirometer',
                'explanation' => 'Activities that help prevent postoperative pneumonia are: coughing, breathing deeply, frequent repositioning, medicating for pain, and using an incentive spirometer.',
                'options' => [
                    ['label' => 'a', 'text' => 'Administering oxygen, coughing, breathing deeply, and maintaining bed rest', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Coughing, breathing deeply, maintaining bed rest, and using an incentive spirometer', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Coughing, breathing deeply, frequent repositioning, and using an incentive spirometer', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Administering pain medications, frequent repositioning, and limiting fluid intake', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When developing a care plan for an older adult (age 65 and older), the nurse should consider which challenges faced by clients in this age group?',
                'answer' => 'D. Adjusting to retirement, deaths of family members, and decreased physical strength',
                'explanation' => 'Challenges faced in older adulthood include adjusting to retirement, deaths of family members, and decreased physical strength.',
                'options' => [
                    ['label' => 'a', 'text' => 'Selecting vocation, becoming financially independent, and managing a home', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Developing leisure activities, preparing for retirement, and resolving empty-nest crisis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Managing a home, developing leisure activities, and preparing for retirement', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Adjusting to retirement, deaths of family members, and decreased physical strength', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is administering I.M. injections to an older client. The nurse should remember that an older client has:',
                'answer' => 'A. less subcutaneous tissue and muscle mass than a younger client.',
                'explanation' => 'When administering I.M. injections, an older client has less subcutaneous tissue and muscle mass than a younger client.',
                'options' => [
                    ['label' => 'a', 'text' => 'less subcutaneous tissue and muscle mass than a younger client.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'more subcutaneous tissue and less muscle mass than a younger client.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'less subcutaneous tissue and more muscle mass than a younger client.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'more subcutaneous tissue and muscle mass than a younger client.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing an elderly client. When performing the assessment, the nurse should consider that one normal aging change is:',
                'answer' => 'C. diminished reflexes.',
                'explanation' => 'Degenerative changes can lead to decreased reflexes, which is a normal result of aging.',
                'options' => [
                    ['label' => 'a', 'text' => 'cloudy vision.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'incontinence.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'diminished reflexes.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'tremors.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A person\'s psychosocial needs during the dying process of a relative may include:',
                'answer' => 'A. flexible visitation, participation in client care, and rest breaks.',
                'explanation' => 'A person\'s psychosocial needs during the dying process of a relative may include flexible visitation, participation in client care, and rest breaks.',
                'options' => [
                    ['label' => 'a', 'text' => 'flexible visitation, participation in client care, and rest breaks.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'flexible visitation, denial of imminent death, and rest breaks.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'limited visitation, participation in client care, and rest breaks.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'short, frequent, limited periods of visitation; participation in client care; and rest breaks.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 42-year-old male complains of extreme fatigue and weakness after his 1st week of radiation therapy. Which of the following responses by the nurse would best reassure him?',
                'answer' => 'A. "These symptoms usually result from radiation therapy; however, we will continue to monitor your laboratory and X-ray studies."',
                'explanation' => 'Fatigue and weakness result from radiation treatment and usually don\'t represent deterioration or disease progression.',
                'options' => [
                    ['label' => 'a', 'text' => '"These symptoms usually result from radiation therapy; however, we will continue to monitor your laboratory and X-ray studies."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"These symptoms are part of your disease and can\'t be helped."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Don\'t be concerned about these symptoms. Everybody feels this way after having radiation therapy."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"This is a good sign. It means that only the cancer cells are dying."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A female client experiences alopecia resulting from chemotherapy, prompting the nursing diagnoses of Disturbed body image and Situational low self-esteem. Which of the following actions would best indicate that the client is meeting the goal of improved body image and self-esteem?',
                'answer' => 'A. The client requests that her family bring her makeup and wig.',
                'explanation' => 'Requesting her wig and makeup indicates that the client with alopecia is becoming interested in looking her best and that her body image and self-esteem may be improving.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client requests that her family bring her makeup and wig.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The client begins to discuss the future with her family.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The client reports less disruption from pain and discomfort.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The client cries openly when discussing her disease.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 18-year-old male has suffered a C5 spinal cord contusion that has resulted in quadriplegia. His mother is crying in the waiting room 2 days after the injury. When you sit down to talk to her, she asks whether her son will ever play football again. Which of the following responses would be best?',
                'answer' => 'C. Reflect on how she\'s feeling, and encourage her to express other fears that she has about his injury.',
                'explanation' => 'Listening and encouraging her to express her feelings will be most therapeutic and will allow the nurse to gather more data about the mother\'s understanding of the injury.',
                'options' => [
                    ['label' => 'a', 'text' => 'Reassure her that given time and motivation, he will return to normal function.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Advise her that it isn\'t in his best interest for her to be so upset, and explain the importance of moral support.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Reflect on how she\'s feeling, and encourage her to express other fears that she has about his injury.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Explain that you aren\'t sure, but you will call the physician to talk to her right away.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is in the first postoperative day after a total laryngectomy and radical neck dissection. Which of the following is a priority goal?',
                'answer' => 'D. Maintain a patent airway.',
                'explanation' => 'Although all options are appropriate postoperative goals, maintaining a patent airway takes priority, especially on the first postoperative day.',
                'options' => [
                    ['label' => 'a', 'text' => 'Communicate by use of esophageal speech.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Improve body image and self-esteem.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Attain optimal levels of nutrition.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Maintain a patent airway.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client undergoes a rhinoplasty to repair a nasal fracture in which displacement has caused an airway obstruction. Postoperatively, the client swallows frequently and requires frequent changes of the mustache dressing, which is soiled with bright red blood. Which is the best action for the nurse to take?',
                'answer' => 'D. Check the pharynx with a penlight for bleeding, and notify the physician.',
                'explanation' => 'Repeated swallowing after a rhinoplasty is a sign of postnasal bleeding; the physician should be notified.',
                'options' => [
                    ['label' => 'a', 'text' => 'Offer the client an ice pack to decrease edema and control bleeding.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Offer the client a cold drink to soothe the throat.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Explain to the client that a tube was in the throat for the anesthetic.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Check the pharynx with a penlight for bleeding, and notify the physician.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In the stages of death and dying as defined by Elizabeth Kubler-Ross, loss, grief, and intense sadness are symptoms of:',
                'answer' => 'A. depression.',
                'explanation' => 'Loss, grief, and intense sadness indicate depression in the Kubler-Ross model.',
                'options' => [
                    ['label' => 'a', 'text' => 'depression.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'denial.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'anger.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'acceptance.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'To maintain a therapeutic environment with a client and his family, the example of the clarification technique is:',
                'answer' => 'C. "What do you mean when you say...?"',
                'explanation' => 'Option C is an example of clarification or seeking validation in therapeutic communication.',
                'options' => [
                    ['label' => 'a', 'text' => '"How is it going?"', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"You say you aren\'t concerned, but you\'ve asked me many questions on this same subject."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"What do you mean when you say...?"', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"For now, I would like to concentrate on..."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Standard precautions were designed for the care of all clients in hospitals, regardless of their diagnosis or infection status. Guidelines for standard precautions include:',
                'answer' => 'B. disposing of sharp instruments into an impervious container.',
                'explanation' => 'Disposing sharp instruments into an impervious container is included in the guidelines for standard precautions. Used needles are never recapped.',
                'options' => [
                    ['label' => 'a', 'text' => 'immediately recapping used needles.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'disposing of sharp instruments into an impervious container.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'wearing gloves only for sterile procedures.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'substituting regular eyeglasses for eye protection.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client admitted to the hospital with a bowel obstruction. The nurse should wear sterile gloves when:',
                'answer' => 'A. inserting an indwelling urinary catheter.',
                'explanation' => 'Inserting an indwelling urinary catheter is the only sterile procedure listed. Nonsterile gloves are worn for IV catheter insertion.',
                'options' => [
                    ['label' => 'a', 'text' => 'inserting an indwelling urinary catheter.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'giving a back rub on intact skin.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'changing an oxygen system.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'inserting an I.V. catheter.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is placing a client on airborne precautions. The client asks the nurse to leave his door open. The best reply to this is:',
                'answer' => 'A. "I must keep your door shut at all times. I\'ll open the curtains so that you don\'t feel so closed in."',
                'explanation' => 'Airborne precautions require that doors and windows be closed at all times. Opening the curtains is acceptable.',
                'options' => [
                    ['label' => 'a', 'text' => '"I must keep your door shut at all times. I\'ll open the curtains so that you don\'t feel so closed in."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"I\'ll keep the door open for you; standard precautions are sufficient in containing your infection."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I can open your door because you\'re taking your antibiotics."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I must keep your door shut at all times. I\'ll open your window so that you won\'t feel so closed in."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is admitted with a diagnosis of meningitis caused by Neisseria meningitides. The nurse should institute which type of isolation precautions?',
                'answer' => 'B. Droplet precautions',
                'explanation' => 'This client requires droplet precautions because the organism can be transmitted through airborne droplets when the client coughs, sneezes, or doesn\'t cover his mouth.',
                'options' => [
                    ['label' => 'a', 'text' => 'Contact precautions', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Droplet precautions', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Airborne precautions', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Standard precautions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is confused and continuously attempts to get out of bed. The physician prescribes a vest restraint. When applying a vest restraint, the nurse should:',
                'answer' => 'D. allow room for movement.',
                'explanation' => 'When applying a vest restraint, allow room for movement. Never crisscross the flaps in the back and tie a bow-knot for quick release.',
                'options' => [
                    ['label' => 'a', 'text' => 'crisscross the flaps in the back.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'ensure that the vest is wrapped tightly.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'tie a regular knot to secure the straps.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'allow room for movement.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is about to administer a medication to a client with whom the nurse is unfamiliar. To verify the client\'s identity, the nurse should:',
                'answer' => 'D. check the client\'s identification bracelet.',
                'explanation' => 'To verify the client\'s identity, check the identification bracelet. A confused client may give an inaccurate answer.',
                'options' => [
                    ['label' => 'a', 'text' => 'ask the client his name.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'check the name posted outside the client\'s room.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'ask a family member the identity of the client.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'check the client\'s identification bracelet.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client asks about the medication he\'s receiving. The nurse\'s reply is based on the knowledge that:',
                'answer' => 'B. the client has a right to know the medication he\'s getting and its adverse effects.',
                'explanation' => 'The client has a right to know the medication he\'s getting and its adverse effects. A client has the right to refuse medications.',
                'options' => [
                    ['label' => 'a', 'text' => 'if the physician ordered it, he must have explained the medication to the client.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'the client has a right to know the medication he\'s getting and its adverse effects.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'a client can\'t refuse his medications.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'a delay in medications can affect client care, so explain medications after the client receives them.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client has undergone a colon resection. While turning him, wound dehiscence with evisceration occurs. The nurse\'s first response is to:',
                'answer' => 'B. place saline-soaked sterile dressings on the wound.',
                'explanation' => 'The nurse should first place saline-soaked sterile dressings on the open wound to prevent tissue drying and possible infection, then call the physician.',
                'options' => [
                    ['label' => 'a', 'text' => 'call the physician.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'place saline-soaked sterile dressings on the wound.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'take a blood pressure and pulse.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'pull the dehiscence closed.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who has suffered a severe stroke. During routine assessment, the nurse notices Cheyne-Stokes respirations. Cheyne Stokes respirations are:',
                'answer' => 'A. progressively deeper breaths followed by shallower breaths with apneic periods.',
                'explanation' => 'Cheyne-Stokes respirations are breaths that become progressively deeper followed by shallower respirations with apneic periods.',
                'options' => [
                    ['label' => 'a', 'text' => 'progressively deeper breaths followed by shallower breaths with apneic periods.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'rapid, deep breathing with abrupt pauses between each breath.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'rapid, deep breathing and irregular breathing without pauses.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'shallow breathing with an increased respiratory rate.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client with heart failure. The breath sounds commonly auscultated in clients with heart failure are:',
                'answer' => 'B. fine crackles.',
                'explanation' => 'Fine crackles are caused by fluid in the alveoli and commonly occur in clients with heart failure.',
                'options' => [
                    ['label' => 'a', 'text' => 'tracheal.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'fine crackles.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'coarse crackles.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'friction rubs.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client experiencing an acute asthma attack. The client stops wheezing, and breath sounds aren\'t audible. The reason for this change is that:',
                'answer' => 'B. the airways are so swollen that no air can get through.',
                'explanation' => 'During an acute attack, wheezing may stop and breath sounds become inaudible because the airways are so swollen that air can\'t get through.',
                'options' => [
                    ['label' => 'a', 'text' => 'the attack is over.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'the airways are so swollen that no air can get through.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'the swelling has decreased.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'crackles have replaced wheezes.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A triple-lumen indwelling urinary catheter is inserted for continuous bladder irrigation following a transurethral resection of the prostate. In addition to balloon inflation, the functions of the three lumens include:',
                'answer' => 'A. continuous inflow and outflow of irrigation solution.',
                'explanation' => 'The three lumens provide for balloon inflation and continuous inflow and outflow of irrigation solution.',
                'options' => [
                    ['label' => 'a', 'text' => 'continuous inflow and outflow of irrigation solution.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'intermittent inflow and continuous outflow of irrigation solution.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'continuous inflow and intermittent outflow of irrigation solution.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'intermittent flow of irrigation solution and prevention of hemorrhage.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'While auscultating heart sounds of a client with heart failure, the nurse hears an extra heart sound immediately after the second heart sound. The nurse should document this as:',
                'answer' => 'B. a third heart sound (S3).',
                'explanation' => 'An S3 is heard following an S2, which commonly occurs in clients experiencing heart failure and results from increased filling pressures.',
                'options' => [
                    ['label' => 'a', 'text' => 'a first heart sound (S1)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'a third heart sound (S3)', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'a fourth heart sound (S4)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'a murmur.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with epilepsy is having a seizure. During the active seizure phase, the nurse should:',
                'answer' => 'D. place the client on his side, remove dangerous objects, and protect his head.',
                'explanation' => 'During the active seizure phase, place the client on his side, remove dangerous objects, and protect his head. A bite block should never be inserted during the active phase.',
                'options' => [
                    ['label' => 'a', 'text' => 'place the client on his back, remove dangerous objects, and insert a bite block.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'place the client on his side, remove dangerous objects, and insert a bite block.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'place the client on his back, remove dangerous objects, and hold down his arms.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'place the client on his side, remove dangerous objects, and protect his head.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client\'s blood glucose level is 45 mg/dl. The nurse should be alert for which signs and symptoms?',
                'answer' => 'A. Coma, anxiety, confusion, headache, and cool, moist skin',
                'explanation' => 'Signs and symptoms of hypoglycemia include anxiety, headache, irritability, confusion, diaphoresis, cool skin, tremors, coma, and seizures.',
                'options' => [
                    ['label' => 'a', 'text' => 'Coma, anxiety, confusion, headache, and cool, moist skin', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Kussmaul\'s respirations, dry skin, hypotension, and bradycardia', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Polyuria, polydipsia, hypotension, and hypernatremia', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Polyuria, polydipsia, polyphagia, and weight loss', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'After insertion of a chest tube for a pneumothorax, a client becomes hypotensive with neck vein distention, tracheal shift, absent breath sounds, and diaphoresis. The nurse suspects a tension pneumothorax has occurred. For what cause of tension pneumothorax should the nurse check?',
                'answer' => 'B. Kinked or obstructed chest tube',
                'explanation' => 'Kinking and blockage of the chest tube is a common cause of a tension pneumothorax.',
                'options' => [
                    ['label' => 'a', 'text' => 'Infection of the lung', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Kinked or obstructed chest tube', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Excessive water in the water-seal chamber', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Excessive chest tube drainage', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An adult client\'s vital signs are: temperature 98.9 F, heart rate 102 beats/min, respirations 12 breaths/min, BP 95/60 mm Hg. The nurse should assess these findings as:',
                'answer' => 'C. afebrile, tachycardia, normal respiratory rate, and hypotension.',
                'explanation' => 'Normal vital signs are: temperature 96.7-100 F, heart rate 60-100, respiratory rate 16-20, BP 100-140/60-90.',
                'options' => [
                    ['label' => 'a', 'text' => 'febrile, tachycardia, normal respiratory rate, and normotension.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'afebrile, tachycardia, normal respiratory rate, and normotension.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'afebrile, tachycardia, normal respiratory rate, and hypotension.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'febrile, tachycardia, normal respiratory rate, and hypotension.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing care for a client who has a sacral pressure ulcer with a wet-to-dry dressing. Which guideline is appropriate for a wet-to-dry dressing?',
                'answer' => 'A. The wound should remain moist from the dressing.',
                'explanation' => 'A wet-to-dry saline dressing should always keep the wound moist. Tight packing can cause tissue damage and pain.',
                'options' => [
                    ['label' => 'a', 'text' => 'The wound should remain moist from the dressing.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The wet-to-dry dressing should be tightly packed into the wound.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The dressing should be allowed to dry out before removal.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A plastic sheet-type dressing should cover the wet dressing.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'As a nurse is talking to a client, the client begins choking on his lunch. He\'s coughing forcefully. The nurse should:',
                'answer' => 'D. stay with him but not intervene at this time.',
                'explanation' => 'If the client is coughing, he should be able to dislodge the object. If complete obstruction occurs, perform the abdominal thrust maneuver.',
                'options' => [
                    ['label' => 'a', 'text' => 'stand him up and perform the abdominal thrust maneuver from behind.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'lay him down, straddle him, and perform the abdominal thrust maneuver.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'leave him to get assistance.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'stay with him but not intervene at this time.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a female client with osteoporosis about her prescribed diet. Which of the following foods is the best source of calcium?',
                'answer' => 'A. 1 cup of low-fat yogurt',
                'explanation' => 'One cup of low-fat yogurt contains 415 mg of calcium, more than skim milk (302 mg), cheddar cheese (20 mg), or ice cream (176 mg).',
                'options' => [
                    ['label' => 'a', 'text' => '1 cup of low-fat yogurt', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '1 cup of skim milk', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '1 oz of cheddar cheese', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '1 cup of ice cream', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 83-year-old female client arrives at the ED after falling on the ice. The admitting diagnosis is right hip fracture. Which of the following would be most important for the nurse to assess?',
                'answer' => 'C. Neurovascular compromise',
                'explanation' => 'Because impaired circulation can cause permanent damage, neurovascular assessment of the affected leg is always a priority assessment.',
                'options' => [
                    ['label' => 'a', 'text' => 'Leg shortening', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Complaints of pain', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Neurovascular compromise', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Internal or external rotation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The physician has prescribed restraints for a client. The nurse knows that it\'s inappropriate to apply restraints on a client when:',
                'answer' => 'C. the unit is short-staffed, so the nurse restrains for staffing convenience.',
                'explanation' => 'Restraints should never be applied for staff convenience.',
                'options' => [
                    ['label' => 'a', 'text' => 'a postlaryngectomy client is attempting to pull out his tracheotomy tube.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'a client in hypovolemic shock is trying to pull out his I.V. catheter.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'the unit is short-staffed, so the nurse restrains for staffing convenience.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'a paranoid client has just tried to commit suicide and is refusing restraints.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During afternoon rounds, the nurse finds a male client using a pencil to scratch inside his knee-to-toe cast. He complains of severe itching in the ankle area. Which action should the nurse take?',
                'answer' => 'C. Encourage him to avoid scratching, and obtain an order for diphenhydramine (Benadryl) if severe itching persists.',
                'explanation' => 'Most clients can be discouraged from scratching if given a mild antihistamine such as diphenhydramine.',
                'options' => [
                    ['label' => 'a', 'text' => 'Allow him to continue to scratch inside the cast with a pencil.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Give him a sterile metal object to use for scratching instead of the pencil.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Encourage him to avoid scratching, and obtain an order for diphenhydramine (Benadryl) if severe itching persists.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Obtain an order for a sedative, such as diazepam (Valium), to prevent him from scratching.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old woman is admitted after a motor vehicle accident. X-rays reveal a comminuted fracture of the left femur. Which of the following best explains why narcotics are contraindicated for the leg pain?',
                'answer' => 'D. A head injury is suspected and is being evaluated.',
                'explanation' => 'Narcotics are contraindicated in trauma cases because of the depressive effect on the respiratory center, which can result in hypoxia and increased ICP.',
                'options' => [
                    ['label' => 'a', 'text' => 'She can\'t provide a medical history.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'She has diabetes with a high blood glucose count.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'An open reduction of the fracture is anticipated.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A head injury is suspected and is being evaluated.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who was given pain medication before leaving the recovery room. Upon returning to her room, the client complains of pain and requests more pain medication. Which is the best action for the nurse to take?',
                'answer' => 'D. Notify the physician that the client is continuing to complain of pain.',
                'explanation' => 'The physician should be notified so that new medication orders can be established.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tell the client that she must wait 4 hours for more pain medication.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Give half of the ordered as-needed dose.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Document the client\'s complaint.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Notify the physician that the client is continuing to complain of pain.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for four clients on a step-down intensive care unit. The client at the highest risk for developing nosocomial pneumonia is the one who:',
                'answer' => 'B. is intubated and on a ventilator.',
                'explanation' => 'When clients are on mechanical ventilation, the artificial airway impairs the gag and cough reflexes that help keep organisms out of the lower respiratory tract.',
                'options' => [
                    ['label' => 'a', 'text' => 'has a respiratory infection.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'is intubated and on a ventilator.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'has pleural chest tubes.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'is receiving feedings through a jejunostomy tube.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client infected with methicillin-resistant Staphylococcus aureus (MRSA). What\'s the major infection control measure to reduce MRSA and other nosocomial pathogens?',
                'answer' => 'C. Ensuring that personnel wash their hands before and after contact with every client',
                'explanation' => 'Hand washing is the major infection control measure to reduce the risk of transmission of MRSA and other nosocomial pathogens.',
                'options' => [
                    ['label' => 'a', 'text' => 'Using antibacterial soap when bathing clients with MRSA', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Conducting culture surveys periodically', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ensuring that personnel wash their hands before and after contact with every client', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Using specific housekeeping practices for environmental cleaning', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse received an accidental needle stick while giving an I.M. injection. The greatest threat for the nurse is:',
                'answer' => 'A. hepatitis B (HBV).',
                'explanation' => 'The Centers for Disease Control and Prevention report that 1 in 6 contaminations stems from HBV, 1 in 20 from HCV, and 1 in 300 from HIV.',
                'options' => [
                    ['label' => 'a', 'text' => 'hepatitis B (HBV).', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'hepatitis C (HCV).', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'human immunodeficiency virus (HIV).', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'hepatitis A (HAV).', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with a history of falls. The first priority when caring for a client at risk for falls is:',
                'answer' => 'B. keeping the bed in the lowest possible position.',
                'explanation' => 'Keeping the bed at the lowest possible position is the first priority for clients at risk for falling.',
                'options' => [
                    ['label' => 'a', 'text' => 'placing the call light for easy access.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'keeping the bed in the lowest possible position.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'instructing the client not to get out of bed without assistance.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'keeping the bedpan available so the client doesn\'t have to get out of bed.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing to administer a unit of blood to a client who\'s anemic. After its removal from the refrigerator, the blood should be administered within:',
                'answer' => 'C. 4 hours.',
                'explanation' => 'After the blood is removed from the refrigerator, it must be administered within 4 hours to prevent bacterial growth.',
                'options' => [
                    ['label' => 'a', 'text' => '1 hour.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '2 hours.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '4 hours.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '6 hours.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client has three children and his mother lives with them. This is called a:',
                'answer' => 'D. extended family.',
                'explanation' => 'An extended family consists of the biological or adoptive parents and one or more grandparent or other family member living together.',
                'options' => [
                    ['label' => 'a', 'text' => 'nuclear family.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'dysfunctional family.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'blended family.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'extended family.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a 47-year-old client who has come for his annual physical. One of the first physical signs of aging is:',
                'answer' => 'B. failing eyesight, especially close vision.',
                'explanation' => 'Failing eyesight, especially close vision, is one of the first signs of aging in middle life (between ages 46 and 64).',
                'options' => [
                    ['label' => 'a', 'text' => 'having more frequent aches and pains.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'failing eyesight, especially close vision.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'increasing loss of muscle tone.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'accepting limitations while developing assets.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing an 80-year-old widow. Which statement best describes the developmental stage of the client at this age?',
                'answer' => 'A. The client realizes that she can provide others with an example of wisdom and courage.',
                'explanation' => 'In later years, socialization allows the individual to provide examples of wisdom and courage.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client realizes that she can provide others with an example of wisdom and courage.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Self-realization is achieved.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The client says that retirement allows time for expression of her creative energies.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The client tends to withdraw from mental activity or overcompensate by trying impossible things.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is taking the health history of an 85-year-old client. Which information will be most useful to the nurse for planning care?',
                'answer' => 'B. Current health promotion activities',
                'explanation' => 'Recognizing an individual\'s positive health measures is very useful. Current activities of an 85-year-old are most significant in planning care.',
                'options' => [
                    ['label' => 'a', 'text' => 'General health for the last 10 years', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Current health promotion activities', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Family history of diseases', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Marital status', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client about the importance of disease prevention. Why is disease prevention necessary in health promotion?',
                'answer' => 'A. Prevention is emphasized in the link between personal behavior and health.',
                'explanation' => 'Linking health and personal behavior is extremely important to disease prevention.',
                'options' => [
                    ['label' => 'a', 'text' => 'Prevention is emphasized in the link between personal behavior and health.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The majority of deaths of Americans under age 60 aren\'t related to preventable causes.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Health maintenance organizations now emphasize prevention as the main criterion of health care.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The external environment affects the outcome of most disease processes.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a 71-year-old female client with ulcerative colitis. Which assessment finding related to the family will have the greatest impact on the client\'s rehabilitation after discharge?',
                'answer' => 'C. Emotional support from the family',
                'explanation' => 'Emotional support from the family is the main need.',
                'options' => [
                    ['label' => 'a', 'text' => 'The family\'s ability to take care of the client\'s special diet needs', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The family\'s expectation that the client will resume responsibilities and role-related activities', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Emotional support from the family', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The family\'s ability to understand the ups and downs of the illness', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for an 85-year-old client. For which important factor directly influencing this client\'s mental health should the nurse be most aware?',
                'answer' => 'A. The client\'s attitude toward life circumstances',
                'explanation' => 'Elderly clients are in the psychosocial stage of continuation of ego integrity and acceptance. The client\'s attitude toward life circumstances is the most comprehensive.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client\'s attitude toward life circumstances', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The client\'s age, education level, social status, and economic level', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The number of children and grandchildren in the family and the client\'s relationship with them', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Grief issues related to loss, role changes, and physical stamina', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is instructing a client with a left fractured tibia how to walk with crutches. Which instruction would be appropriate?',
                'answer' => 'B. All weight should be on the hands.',
                'explanation' => 'When using crutches, all weight should be on the hands. Constant pressure on the axillae can damage the brachial plexus nerve.',
                'options' => [
                    ['label' => 'a', 'text' => 'Use the axillae to help carry the weight.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'All weight should be on the hands.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Keep feet 11" (28 cm) apart to provide stability and a wide base of support.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Take long strides to maintain maximum mobility.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Hyperthyroidism is caused by increased levels of thyroxine in blood plasma. A client with this endocrine dysfunction would experience:',
                'answer' => 'A. heat intolerance and systolic hypertension.',
                'explanation' => 'An increased metabolic rate in hyperthyroidism leads to systolic hypertension and heat intolerance. Weight loss occurs due to increased metabolic rate.',
                'options' => [
                    ['label' => 'a', 'text' => 'heat intolerance and systolic hypertension.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'weight gain and heat intolerance.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'diastolic hypertension and widened pulse pressure.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'anorexia and hyperexcitability.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client dying of lung cancer. According to Maslow\'s hierarchy of needs, which dimension of care is considered primary in importance when caring for a dying client?',
                'answer' => 'C. Physiological',
                'explanation' => 'Physical care is an individual\'s most basic need according to Maslow\'s hierarchy of needs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Spiritual', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Social', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Physiological', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Emotional', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is admitting a new client and focusing on risk factors that could affect the health of this client. What phase of the nursing process is the nurse performing?',
                'answer' => 'C. Analysis',
                'explanation' => 'The nurse is performing an analysis and formulating a diagnosis by categorizing symptoms or potential health problems.',
                'options' => [
                    ['label' => 'a', 'text' => 'Evaluation', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Assessment', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Analysis', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Implementation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is giving a bath to a comatose client confined to his bed. When giving a bed bath, what temperature should the water be?',
                'answer' => 'C. 110° to 115°F (43.3° to 46.1°C).',
                'explanation' => 'The water temperature should be 110-115°F to compensate for evaporative body cooling during and after the bath.',
                'options' => [
                    ['label' => 'a', 'text' => '97-100°F (36.1-37.8°C).', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '100-110°F (37.8-43.3°C).', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '110-115°F (43.3-46.1°C).', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '115-120°F (46.1-48.9°C).', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is admitting a client with a suspected fluid imbalance. The most sensitive indicator of body fluid balance is:',
                'answer' => 'A. daily weight.',
                'explanation' => 'Daily weight shows trends and can assist medical management by indicating if interventions and medications are effective.',
                'options' => [
                    ['label' => 'a', 'text' => 'daily weight.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'serum sodium levels.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'measured intake and output.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'blood pressure.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When performing oral care on a comatose client, the nurse should:',
                'answer' => 'C. place the client in a side-lying position, with the head of the bed lowered.',
                'explanation' => 'The client should be positioned in a side-lying position with the head of the bed lowered to prevent aspiration.',
                'options' => [
                    ['label' => 'a', 'text' => 'apply lemon glycerin to the client\'s lips at least every 2 hours.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'brush the teeth with the client lying supine.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'place the client in a side-lying position, with the head of the bed lowered.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'clean the client\'s mouth with hydrogen peroxide.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing care for an immobilized client. The most appropriate and most effective nursing intervention would be:',
                'answer' => 'C. repositioning the client on alternate sides at least every 2 hours.',
                'explanation' => 'Changing the client\'s position frequently allows for increased circulation and helps prevent skin breakdown.',
                'options' => [
                    ['label' => 'a', 'text' => 'getting the client out of bed and into a chair for 30 minutes, twice daily.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'avoiding repositioning the client if he\'s comfortable.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'repositioning the client on alternate sides at least every 2 hours.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'positioning the client with the greatest pressure at the bony prominence.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse suspects that a 68-year-old client has digoxin toxicity. The nurse should assess for:',
                'answer' => 'B. vision changes.',
                'explanation' => 'Vision changes, such as halos around objects, are signs of digoxin toxicity.',
                'options' => [
                    ['label' => 'a', 'text' => 'hearing loss.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'vision changes.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'decreased urine output.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'gait instability.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following would most likely be an adverse effect, not an allergic reaction?',
                'answer' => 'A. Nausea and occasional vomiting after taking the drug',
                'explanation' => 'Nausea is a common adverse drug effect. Increasing fluid or food intake may alleviate the nausea.',
                'options' => [
                    ['label' => 'a', 'text' => 'Nausea and occasional vomiting after taking the drug', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Throat feeling tight with difficulty breathing', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Achy joints and an increased temperature of 101°F (38.3°C)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Skin blisters accompanied by intense itching', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is administering neomycin to a client. Which adverse effect should the nurse ask the client to report?',
                'answer' => 'B. Hearing loss',
                'explanation' => 'Damage to the eighth cranial nerve, resulting in hearing loss, can occur with toxic levels of neomycin.',
                'options' => [
                    ['label' => 'a', 'text' => 'Nausea', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hearing loss', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Difficulty breathing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Loose, watery stools', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with cholecystitis is receiving propantheline bromide. The client is given this medication because it:',
                'answer' => 'C. inhibits contraction of the bile duct and gallbladder.',
                'explanation' => 'Propantheline bromide has an antispasmodic effect on the bile duct and gallbladder.',
                'options' => [
                    ['label' => 'a', 'text' => 'reduces gastric solution production and hypermobility.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'slows emptying of the stomach and reduces chyme in the duodenum.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'inhibits contraction of the bile duct and gallbladder.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'decreases bile secretions.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing to administer morphine to a postoperative client. Before administering morphine, the nurse should assess the client\'s:',
                'answer' => 'B. respiratory rate.',
                'explanation' => 'Morphine depresses the medullary respiratory center. The nurse should notify the physician if the rate is less than 12 breaths/minute.',
                'options' => [
                    ['label' => 'a', 'text' => 'pulse rate.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'respiratory rate.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'skin turgor.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'urine output.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 78-year-old client with sensorineural hearing loss is admitted to a rehabilitation center after hip replacement surgery. A risk factor for this client would be:',
                'answer' => 'A. altered perceptions.',
                'explanation' => 'This client may be at risk for altered perceptions related to an unfamiliar environment.',
                'options' => [
                    ['label' => 'a', 'text' => 'altered perceptions.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'toxic levels of pain medication.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'impaired cognitive function.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'impaired sense of time.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who underwent a subtotal gastrectomy. To manage dumping syndrome, the nurse should advise the client to:',
                'answer' => 'D. drink liquids only between meals.',
                'explanation' => 'A client who experiences dumping syndrome should be advised to ingest liquids between meals rather than with meals.',
                'options' => [
                    ['label' => 'a', 'text' => 'restrict fluid intake to 1 qt (1,000 ml)/day.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'drink liquids only with meals.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'not drink liquids 2 hours before meals.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'drink liquids only between meals.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is administering preoperative medication to a client going to the operating room for an aortobifemoral bypass. After administering preoperative medication, the nurse should:',
                'answer' => 'B. place the bed in low position with the side rails up.',
                'explanation' => 'When the preoperative medication is given, the bed should be placed in low position with the side rails raised.',
                'options' => [
                    ['label' => 'a', 'text' => 'allow him to walk to the bathroom unassisted.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'place the bed in low position with the side rails up.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'tell him that he\'ll be asleep before he leaves for surgery.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'take his vital signs.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching the client about risk factors for diabetes mellitus. Which of the following risk factors for diabetes mellitus is nonmodifiable?',
                'answer' => 'D. Advanced age',
                'explanation' => 'Nonmodifiable risk factors are ones that aren\'t in the client\'s ability to change. Advanced age is nonmodifiable.',
                'options' => [
                    ['label' => 'a', 'text' => 'Poor control of blood glucose levels', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Inappropriate foot care', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Current or recent foot trauma', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Advanced age', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The client most at risk for sensory overload is:',
                'answer' => 'B. an 80-year-old client in the intensive care unit (ICU).',
                'explanation' => 'Because of all the monitors, beeping sounds, lights, and constant activity, an 80-year-old in the ICU is most at risk for sensory overload.',
                'options' => [
                    ['label' => 'a', 'text' => 'a 28-year-old pregnant client with complaints of nausea, vomiting, and fatigue.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'an 80-year-old client in the intensive care unit (ICU).', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'a 4-year-old in a clinic for immunizations.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'a 72-year-old client having dressings changed by a home care nurse.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client has just finished his glucose tolerance test. How many hours should it take for his blood glucose level to return to normal?',
                'answer' => 'B. 3 hours',
                'explanation' => 'The blood glucose level should return to normal within 3 hours.',
                'options' => [
                    ['label' => 'a', 'text' => '2 hours', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '3 hours', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '5 hours', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '6 hours', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who has hemoconcentration after fluid loss. Which I.V. fluids would be the most appropriate fluid replacement therapy for this client?',
                'answer' => 'B. Dextrose 5% in water (D5W) only',
                'explanation' => 'Increasing fluid volume and urine output is the main consideration. D5W and a hypotonic solution would be indicated.',
                'options' => [
                    ['label' => 'a', 'text' => 'Distilled water', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Dextrose 5% in water (D5W) only', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'D5W with 40 mEq of potassium chloride', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Dextrose 10% in saline', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client recently diagnosed with myasthenia gravis. The nurse should teach the client that myasthenia gravis is caused by:',
                'answer' => 'D. a lower motor neuron lesion.',
                'explanation' => 'Myasthenia gravis is characterized by a weakness of muscles caused by a lower neuron lesion at the myoneural junction.',
                'options' => [
                    ['label' => 'a', 'text' => 'genetic dysfunction.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'upper and lower motor neuron lesions.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'decreased conduction of impulses in an upper motor neuron lesion.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'a lower motor neuron lesion.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client underwent a modified mastectomy and has a pressure dressing encircling her chest. Which postoperative nursing care function should the nurse anticipate to be difficult?',
                'answer' => 'C. Promoting turning, coughing, and deep breathing',
                'explanation' => 'A fear of pain, tight dressings, and tearing the incision site tends to limit chest expansion and a willingness to cough and change positions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Promoting intake', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Checking blood pressure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Promoting turning, coughing, and deep breathing', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Checking dressings', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client had a nephrectomy 2 days ago and is now complaining of abdominal pressure and nausea. The first nursing action should be to:',
                'answer' => 'A. auscultate bowel sounds.',
                'explanation' => 'If abdominal distention is accompanied by nausea, the nurse must first auscultate bowel sounds.',
                'options' => [
                    ['label' => 'a', 'text' => 'auscultate bowel sounds.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'palpate the abdomen.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'change the client\'s position.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'insert a rectal tube.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a comatose client who has suffered a closed head injury. What intervention should the nurse implement to prevent increases in intracranial pressure (ICP)?',
                'answer' => 'B. Elevate the head of the bed 15 to 30 degrees.',
                'explanation' => 'To facilitate venous drainage and avoid jugular compression, the nurse should elevate the head of the bed 15 to 30 degrees.',
                'options' => [
                    ['label' => 'a', 'text' => 'Suction the airway every hour and as needed.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Elevate the head of the bed 15 to 30 degrees.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Turn the client and change his position every 2 hours.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Maintain a well-lit room.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with active upper GI bleeding. What is the appropriate diet for this client during the first 24 hours after admission?',
                'answer' => 'C. Nothing by mouth',
                'explanation' => 'Shock and bleeding must be controlled before oral intake, so the client should receive nothing by mouth.',
                'options' => [
                    ['label' => 'a', 'text' => 'Regular diet', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Skim milk', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Nothing by mouth', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Clear liquids', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 52-year-old female tells the nurse that she has found a painless lump in her right breast during her monthly self-examination. Which assessment finding would strongly suggest that this client\'s lump is cancerous?',
                'answer' => 'B. Nonmobile mass with irregular edges',
                'explanation' => 'Breast cancer tumors are fixed, hard, and poorly delineated with irregular edges.',
                'options' => [
                    ['label' => 'a', 'text' => 'Eversion of the right nipple and mobile mass', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Nonmobile mass with irregular edges', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Mobile mass that\'s soft and easily delineated', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Nonpalpable right axillary lymph nodes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client who suspects that she has a lump in her breast. The nurse instructs the client that a diagnosis of breast cancer is confirmed by:',
                'answer' => 'C. fine needle aspiration.',
                'explanation' => 'Fine needle aspiration and biopsy provide cells for histologic examination to confirm a diagnosis.',
                'options' => [
                    ['label' => 'a', 'text' => 'breast self-examination.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'mammography.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'fine needle aspiration.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'chest X-ray.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client who has discovered a breast lump is tearful and expresses concern over her situation. The best way for the nurse to respond to her is by:',
                'answer' => 'A. encouraging a discussion of her problems and fears.',
                'explanation' => 'Discussing problems and fears is an appropriate nursing intervention to assist a client with coping with or adapting to her illness.',
                'options' => [
                    ['label' => 'a', 'text' => 'encouraging a discussion of her problems and fears.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'asking her if she would like to talk to the chaplain.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'giving her reassurance.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'recommending a support group.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with a small, well-defined breast nodule asks the nurse about her treatment options. Which treatments would be considered for this client?',
                'answer' => 'A. Lumpectomy and radiation',
                'explanation' => 'For a small, well-defined nodule, lumpectomy with radiation is the most likely option.',
                'options' => [
                    ['label' => 'a', 'text' => 'Lumpectomy and radiation', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Partial mastectomy and radiation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Partial mastectomy and chemotherapy', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Total mastectomy and chemotherapy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is developing a teaching plan for a client with genital herpes. She should include information about:',
                'answer' => 'A. acyclovir (Zovirax).',
                'explanation' => 'Acyclovir reduces symptoms of herpes and also reduces viral shedding and healing time.',
                'options' => [
                    ['label' => 'a', 'text' => 'acyclovir (Zovirax).', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'penicillin.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'doxycycline.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'tetracycline.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A female client is being treated for genital herpes. The client should receive teaching on the:',
                'answer' => 'B. need to abstain from sexual contact.',
                'explanation' => 'The client with genital herpes should be instructed to avoid sexual intercourse until lesions completely heal.',
                'options' => [
                    ['label' => 'a', 'text' => 'prevention of outbreaks of lesions.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'need to abstain from sexual contact.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'need to keep the perineal area moist.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'need to wear tight-fitting nylon underwear.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 68-year-old male is being admitted with abdominal pain, anemia, and bloody stools. He complains of feeling weak and dizzy. He has rectal pressure and needs to urinate and move his bowels. The nurse should help him:',
                'answer' => 'C. onto the bedpan.',
                'explanation' => 'A client who is dizzy and anemic is at risk for injury. Assisting him with the bedpan would best meet his needs without risking his safety.',
                'options' => [
                    ['label' => 'a', 'text' => 'to the bathroom.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'to the bedside commode.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'onto the bedpan.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'to a standing position so he can urinate.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is interviewing a client about his past medical history. Which preexisting condition may lead the nurse to suspect that a client has colorectal cancer?',
                'answer' => 'D. Polyps',
                'explanation' => 'Colorectal polyps are common with colon cancer.',
                'options' => [
                    ['label' => 'a', 'text' => 'Duodenal ulcers', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hemorrhoids', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Weight gain', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Polyps', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client suspected of having colorectal cancer will require which diagnostic study to confirm the diagnosis?',
                'answer' => 'C. Colonoscopy',
                'explanation' => 'Used to visualize the entire colon, colonoscopy aids in the detection of colorectal cancers.',
                'options' => [
                    ['label' => 'a', 'text' => 'Stool Hematest', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Carcinoembryonic antigen (CEA)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Colonoscopy', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Abdominal computed tomography (CT) scan', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 65-year-old man comes to the ED with severe chest pain and shortness of breath. He\'s diaphoretic, pale, and weak. Suddenly, the client collapses. What should the nurse do first?',
                'answer' => 'D. Gently shake and shout, "Are you OK?"',
                'explanation' => 'Assessing level of consciousness is the first step in basic life support.',
                'options' => [
                    ['label' => 'a', 'text' => 'Check for a carotid pulse.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Open the airway and check for spontaneous respirations.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Give two full breaths.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Gently shake and shout, "Are you OK?"', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client is suspected of having herpes zoster. The nurse knows that the lesions of herpes zoster are typically:',
                'answer' => 'D. grouped vesicles in linear patches along a dermatome.',
                'explanation' => 'Herpes zoster (shingles) causes localized, vesicular skin lesions following a dermatome.',
                'options' => [
                    ['label' => 'a', 'text' => 'grouped vesicles occurring on lips and oral mucous membranes.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'grouped vesicles occurring on the genitalia.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'rough, fresh, or gray skin protrusions.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'grouped vesicles in linear patches along a dermatome.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 35-year-old client is undergoing a brain CT scan because of continued migraine headaches. He\'s placed in the CT scanner and suddenly begins to complain of palpitations, sweating, shortness of breath, and shaking. The client is most likely experiencing:',
                'answer' => 'C. a panic attack.',
                'explanation' => 'Considering the circumstances, these symptoms most probably signal a panic attack, a period of intense fear that develops abruptly.',
                'options' => [
                    ['label' => 'a', 'text' => 'an allergic reaction.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'a myocardial infarction (MI).', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'a panic attack.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'a hypoglycemic episode.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with heart failure develops pink frothy sputum, coarse crackles, and restlessness. Which of the following actions should the nurse take first?',
                'answer' => 'B. Place the client in high Fowler\'s position.',
                'explanation' => 'Proper positioning can help reduce venous return to the heart. High Fowler\'s position also decreases lung congestion.',
                'options' => [
                    ['label' => 'a', 'text' => 'Check the client\'s blood pressure.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Place the client in high Fowler\'s position.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Calculate the client\'s fluid balance.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Notify the physician.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'To encourage adequate nutritional intake for a client with Alzheimer\'s disease, the nurse should:',
                'answer' => 'A. stay with the client and encourage him to eat.',
                'explanation' => 'Staying with the client and encouraging him to feed himself will ensure adequate food intake.',
                'options' => [
                    ['label' => 'a', 'text' => 'stay with the client and encourage him to eat.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'help the client fill out his menu.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'give the client privacy during meals.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'fill out the menu for the client.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 78-year-old Alzheimer\'s client is being treated for malnutrition and dehydration. The nurse decides to place him closer to the nurses\' station because of his tendency to:',
                'answer' => 'D. wander.',
                'explanation' => 'A client with Alzheimer\'s disease is at risk for injury because of his tendency to wander. Placing him closer to the nurses\' station makes it easier to monitor him.',
                'options' => [
                    ['label' => 'a', 'text' => 'forget to eat.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'not change his position often.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'exhibit acquiescent behavior.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'wander.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An elderly client with Alzheimer\'s disease begins supplemental tube feedings through a gastrostomy tube to provide adequate calorie intake. The nurse should be concerned most with the potential for:',
                'answer' => 'C. aspiration.',
                'explanation' => 'Of the choices listed, aspiration is the most serious potential complication of tube feedings.',
                'options' => [
                    ['label' => 'a', 'text' => 'hypoglycemia.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'fluid volume excess.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'aspiration.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'constipation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following nursing interventions should the nurse perform for a client receiving enteral feedings through a gastrostomy tube?',
                'answer' => 'A. Change the tube feeding solutions and tubing at least every 24 hours.',
                'explanation' => 'Tube feeding solutions and tubing should be changed every 24 hours to prevent contamination and bacterial growth.',
                'options' => [
                    ['label' => 'a', 'text' => 'Change the tube feeding solutions and tubing at least every 24 hours.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Maintain the head of the bed at a 15-degree elevation continuously.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Check the gastrostomy tube for position every 2 days.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Maintain the client on bed rest during the feedings.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 84-year-old male is returning from the OR after postinguinal hernia repair. The nurse notes that he has fluid volume excess from the OR and is at risk for left-sided heart failure. Which signs and symptoms indicates left-sided heart failure?',
                'answer' => 'C. Bibasilar fine crackles',
                'explanation' => 'Bibasilar fine crackles are a sign of alveolar fluid, a sequela of left ventricular fluid or pressure overload.',
                'options' => [
                    ['label' => 'a', 'text' => 'Jugular vein distention', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Right upper quadrant pain', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Bibasilar fine crackles', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Dependent edema', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with left-sided heart failure. To reduce fluid volume excess, the nurse can anticipate using:',
                'answer' => 'C. diuretics.',
                'explanation' => 'Diuretics, such as furosemide, reduce total blood volume and circulatory congestion.',
                'options' => [
                    ['label' => 'a', 'text' => 'antiembolism stockings.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'oxygen.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'diuretics.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'anticoagulants.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with left-sided heart failure complains of increasing shortness of breath and is agitated and coughing up pink-tinged, foamy sputum. The nurse should recognize these as signs and symptoms of:',
                'answer' => 'B. acute pulmonary edema.',
                'explanation' => 'Because of decreased contractility and increased fluid volume, fluid may be driven from pulmonary capillary beds into the alveoli, causing pulmonary edema.',
                'options' => [
                    ['label' => 'a', 'text' => 'right-sided heart failure.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'acute pulmonary edema.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'pneumonia.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'cardiogenic shock.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with acute pulmonary edema. To immediately promote oxygenation and relieve dyspnea, the nurse should:',
                'answer' => 'C. place the client in high Fowler\'s position.',
                'explanation' => 'The high Fowler\'s position will initially promote oxygenation in the client and relieve shortness of breath.',
                'options' => [
                    ['label' => 'a', 'text' => 'administer oxygen.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'have the client take deep breaths and cough.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'place the client in high Fowler\'s position.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'perform chest physiotherapy.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assisting with a subclavian vein central line insertion when the client\'s oxygen saturation rapidly drops. He complains of shortness of breath and becomes tachypneic. The nurse suspects a pneumothorax. Further assessment findings supporting the presence of a pneumothorax include:',
                'answer' => 'A. diminished or absent breath sounds on the affected side.',
                'explanation' => 'In the case of a pneumothorax, auscultating the breath sounds will reveal absent or diminished breath sounds on the affected side.',
                'options' => [
                    ['label' => 'a', 'text' => 'diminished or absent breath sounds on the affected side.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'paradoxical chest wall movement with respirations.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'tracheal deviation to the unaffected side.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'muffled or distant heart sounds.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The physician inserts a chest tube into a client to treat a pneumothorax. The tube is connected to water-seal drainage. The nurse can prevent chest tube air leaks by:',
                'answer' => 'C. checking and taping all connections.',
                'explanation' => 'Air leaks commonly occur if the system isn\'t secure. Checking all connections and taping will prevent air leaks.',
                'options' => [
                    ['label' => 'a', 'text' => 'keeping the chest drainage system below the level of the chest.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'keeping the head of the bed slightly elevated.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'checking and taping all connections.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'checking patency of the chest tube.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is unable to take a deep breath and doesn\'t want to get out of bed because his chest tube is causing discomfort. To increase client compliance with ambulation and deep breathing, the nurse should:',
                'answer' => 'A. administer pain medication before having the client deep breathe, cough, or get out of bed.',
                'explanation' => 'Administering pain medication and waiting for its effect before any activity will increase client compliance.',
                'options' => [
                    ['label' => 'a', 'text' => 'administer pain medication before having the client deep breathe, cough, or get out of bed.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'tell the client the importance of lung expansion.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'arrange a care schedule to provide rest periods.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'teach the client how to use an incentive spirometer.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'To assess effectiveness of incentive spirometry, the nurse can use a pulse oximeter to monitor the client\'s:',
                'answer' => 'A. oxygen saturation.',
                'explanation' => 'Oxygen saturation obtained by pulse oximeter is the least invasive method of monitoring the client during a procedure.',
                'options' => [
                    ['label' => 'a', 'text' => 'oxygen saturation.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'hemoglobin level.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'partial pressure of carbon dioxide (PaCO2).', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'partial pressure of oxygen (PaO2).', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who required chest tube insertion for a pneumothorax. To assess a client for pneumothorax resolution, the nurse can anticipate that he\'ll require:',
                'answer' => 'D. a chest X-ray.',
                'explanation' => 'A chest X-ray confirms the diagnosis by revealing air or fluid in the pleural space.',
                'options' => [
                    ['label' => 'a', 'text' => 'arterial oxygen saturation (SaO2) monitoring.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'arterial blood gas (ABG) studies.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'chest auscultation.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'a chest X-ray.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 50-year-old male is diagnosed with multiple myeloma; his prognosis is poor. He\'s tearful and trying to express his feelings, but he\'s having difficulty. The nurse should first:',
                'answer' => 'A. ask if he would like her to sit with him while he collects his thoughts.',
                'explanation' => 'The client needs to feel that people are concerned with his situation.',
                'options' => [
                    ['label' => 'a', 'text' => 'ask if he would like her to sit with him while he collects his thoughts.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'tell him that she will leave for now but will be back.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'offer to call pastoral care.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'tell him that she can understand how he\'s feeling.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is undergoing tests for multiple myeloma. Diagnostic study findings in multiple myeloma include:',
                'answer' => 'C. Bence Jones protein in the urine.',
                'explanation' => 'Presence of Bence Jones protein in the urine almost always confirms the disease.',
                'options' => [
                    ['label' => 'a', 'text' => 'a decreased serum creatinine level.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'hypocalcemia.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Bence Jones protein in the urine.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'a low serum protein level.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client with multiple myeloma. The nurse should keep in mind that clients with multiple myeloma are at risk for:',
                'answer' => 'C. pathologic bone fractures.',
                'explanation' => 'Clients with multiple myeloma are at risk for pathologic bone fractures secondary to diffuse osteoporosis and osteolytic lesions.',
                'options' => [
                    ['label' => 'a', 'text' => 'chronic liver failure.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'acute heart failure.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'pathologic bone fractures.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'hypoxemia.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 74-year-old man with a history of heart failure is admitted with acute pulmonary edema. He\'s intubated and placed on a mechanical ventilator. Which parameter should the nurse closely monitor in assessing the client\'s response to a bolus dose of I.V. furosemide (Lasix)?',
                'answer' => 'D. Hourly urine output',
                'explanation' => 'Furosemide administered by I.V. bolus takes effect almost immediately. Hourly urine output is the most valuable parameter for monitoring initial reaction.',
                'options' => [
                    ['label' => 'a', 'text' => 'Daily weight', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '24-hour intake and output', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Serum sodium levels', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hourly urine output', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client with possible osteoarthritis. The most significant risk factor for osteoarthritis is:',
                'answer' => 'B. age.',
                'explanation' => 'Age is the most significant risk factor for developing osteoarthritis. Primary osteoarthritis is influenced by genetic, metabolic, mechanical, and chemical factors.',
                'options' => [
                    ['label' => 'a', 'text' => 'congenital deformity.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'age.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'trauma.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'obesity.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with possible osteoarthritis is having X-rays performed on both knees. X-rays of an osteoarthritic joint reveal:',
                'answer' => 'C. osteophyte formation.',
                'explanation' => 'In osteoarthritis, osteophytes form in joint spaces. Narrowing of joint spaces, cystlike bony deposits, and longbone growths at weight-bearing areas are other X-ray findings.',
                'options' => [
                    ['label' => 'a', 'text' => 'enlargement of the joint space or margin.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'fluid deposition in joint spaces.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'osteophyte formation.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'cartilage growths at weight-bearing joints.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is developing a teaching plan for a client diagnosed with osteoarthritis. To minimize injury to the osteoarthritic client, the nurse should instruct the client to:',
                'answer' => 'A. install safety devices in his home.',
                'explanation' => 'Most accidents occur in the home and safety devices are the most important element in minimizing injury. Shoes should be supportive and proper body mechanics should be used.',
                'options' => [
                    ['label' => 'a', 'text' => 'install safety devices in his home.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'wear comfortable shoes.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'get help when lifting objects.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'wear protective devices when exercising.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is managing the care of a client with osteoarthritis. Appropriate treatment strategies for osteoarthritis include:',
                'answer' => 'C. administration of nonsteroidal anti-inflammatory drugs (NSAIDs).',
                'explanation' => 'NSAIDs are routinely used for anti-inflammatory and analgesic effects. Narcotics are not used for pain control in osteoarthritis. Normal joint range of motion and exercise are encouraged.',
                'options' => [
                    ['label' => 'a', 'text' => 'administration of narcotics for pain control.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'bed rest for painful exacerbations.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'administration of nonsteroidal anti-inflammatory drugs (NSAIDs).', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'vigorous physical therapy for the joints.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a postcraniotomy client and finds the urine output from a catheter is 1,500 ml for the first hour and the same for the second hour. The nurse should suspect:',
                'answer' => 'D. diabetes insipidus.',
                'explanation' => 'Diabetes insipidus is an abrupt onset of extreme polyuria that commonly occurs in clients after brain surgery.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cushing\'s syndrome.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'diabetes mellitus.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'adrenal crisis.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'diabetes insipidus.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is developing a teaching plan for a client diagnosed with diabetes insipidus. The nurse should include information about which hormone, commonly lacking in clients with diabetes insipidus?',
                'answer' => 'A. Antidiuretic hormone (ADH)',
                'explanation' => 'ADH is the hormone lacking in diabetes insipidus.',
                'options' => [
                    ['label' => 'a', 'text' => 'Antidiuretic hormone (ADH)', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Thyroid-stimulating hormone (TSH)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Follicle-stimulating hormone (FSH)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Luteinizing hormone (LH)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with diabetes insipidus. The nurse should anticipate the administration of:',
                'answer' => 'D. vasopressin (Pitressin).',
                'explanation' => 'Vasopressin is given subcutaneously in the acute management of diabetes insipidus.',
                'options' => [
                    ['label' => 'a', 'text' => 'insulin.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'furosemide (Lasix).', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'potassium chloride.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'vasopressin (Pitressin).', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 48-year-old foreman comes to the hospital complaining of severe substernal chest pain radiating down his left arm. He is admitted with a diagnosis of myocardial infarction (MI). Which nursing assessment activity is a priority on admission to the CCU?',
                'answer' => 'A. Begin electrocardiogram (ECG) monitoring.',
                'explanation' => 'ECG monitoring should be started as soon as possible; life-threatening arrhythmias are the leading cause of death in the first hours after MI.',
                'options' => [
                    ['label' => 'a', 'text' => 'Begin electrocardiogram (ECG) monitoring.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Obtain information about family history of heart disease.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Auscultate lung fields.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Determine if the client smokes.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 82-year-old client is hospitalized with a diagnosis of pneumonia. The nurse learns that the client lives alone and hasn\'t been eating or drinking. When assessing him for dehydration, the nurse would expect to find:',
                'answer' => 'D. tachycardia.',
                'explanation' => 'With an extracellular fluid or plasma volume deficit, compensatory mechanisms stimulate the heart, causing an increase in heart rate.',
                'options' => [
                    ['label' => 'a', 'text' => 'distended neck veins.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'hypothermia.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'hypertension.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'tachycardia.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The physician orders I.V. fluid volume replacement with lactated Ringer\'s solution at a rate of 75 ml/hour. Using an infusion set that provides 15 gtt/ml, the nurse should calculate the flow rate to be:',
                'answer' => 'C. 19 gtt/minute.',
                'explanation' => 'Drops/minute = (volume in ml x drip factor) / time in minutes. (75 ml x 15 gtt/ml) / 60 minutes = 18.75 = 19 gtt/minute.',
                'options' => [
                    ['label' => 'a', 'text' => '10 gtt/minute.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '12 gtt/minute.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '19 gtt/minute.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '75 gtt/minute.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is taking spironolactone (Aldactone) to control her hypertension. Her serum potassium level is 6 mEq/L. For this client, the nurse\'s priority would be to assess her:',
                'answer' => 'D. electrocardiogram (ECG) results.',
                'explanation' => 'ECG changes can indicate potentially lethal arrhythmias such as ventricular fibrillation in hyperkalemia.',
                'options' => [
                    ['label' => 'a', 'text' => 'neuromuscular function.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'bowel sounds.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'respiratory rate.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'electrocardiogram (ECG) results.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is helping a client with her meal choices. Which breakfast selection indicates that the client understands her low-potassium diet?',
                'answer' => 'A. Scrambled eggs and toast with tea',
                'explanation' => 'Eggs, bread, and tea are foods that have low potassium content.',
                'options' => [
                    ['label' => 'a', 'text' => 'Scrambled eggs and toast with tea', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Bacon, toast, and orange juice', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cantaloupe, raisin bran, and skim milk', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Banana, toast, and whole milk', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client received burns to his entire back and left arm. Using the Rule of Nines, the nurse can calculate that he has sustained burns on what percentage of his body?',
                'answer' => 'C. 27%',
                'explanation' => 'The back makes up 18% and one arm makes up 9%, totaling 27% of the body surface.',
                'options' => [
                    ['label' => 'a', 'text' => '9%', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '18%', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '27%', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '36%', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 52-year-old married man with two adolescent children is beginning rehabilitation following a stroke. As the nurse is planning the client\'s care, the nurse should recognize that his condition will affect:',
                'answer' => 'C. him and his entire family.',
                'explanation' => 'According to family theory, any change in a family member produces role changes in all family members and affects the entire family.',
                'options' => [
                    ['label' => 'a', 'text' => 'only himself.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'only his wife and children.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'him and his entire family.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'no one, if he has a complete recovery.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client who has suffered a stroke is too weak to move on his own. To help the client avoid pressure ulcers, the nurse should:',
                'answer' => 'A. turn him frequently.',
                'explanation' => 'The most important intervention to prevent pressure ulcers is frequent position changes, which relieve pressure on the skin and underlying tissues.',
                'options' => [
                    ['label' => 'a', 'text' => 'turn him frequently.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'perform passive range-of-motion (ROM) exercises.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'reduce the client\'s fluid intake.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'encourage the client to use a footboard.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is conducting a screening for testicular cancer. Which client has the highest risk of developing testicular cancer?',
                'answer' => 'B. A 28-year-old man',
                'explanation' => 'The peak incidence of testicular cancer in men occurs between ages 15 and 40.',
                'options' => [
                    ['label' => 'a', 'text' => 'A 7-year-old boy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A 28-year-old man', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'A 55-year-old man', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'An 82-year-old man', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is receiving chemotherapy for cancer. The nurse reviews his laboratory report and notes that he has thrombocytopenia. To which nursing diagnosis should the nurse give the highest priority?',
                'answer' => 'D. Ineffective tissue perfusion (cerebral, cardiopulmonary, GI)',
                'explanation' => 'The risk of cerebral and GI hemorrhage and hypotension pose the greatest risk to the client\'s physiological integrity with thrombocytopenia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Activity intolerance', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Impaired tissue integrity', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Impaired oral mucous membranes', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ineffective tissue perfusion (cerebral, cardiopulmonary, GI)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching breast self-examination (BSE) to a college student. The nurse knows that the client understands the best time to examine her breasts when she says:',
                'answer' => 'A. "I\'ll examine my breasts 1 week after my period starts."',
                'explanation' => 'The breasts are least tender and have fewer nodules 1 week after menstruation starts.',
                'options' => [
                    ['label' => 'a', 'text' => '"I\'ll examine my breasts 1 week after my period starts."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"I\'ll perform a BSE just before my period starts."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I must examine my breasts the same time each day."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Every time I shower I\'ll do a breast examination."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with an indwelling urinary catheter is suspected of having a urinary tract infection. The nurse should collect a urine specimen for culture and sensitivity by:',
                'answer' => 'B. wiping the self-sealing aspiration port with antiseptic solution and aspirating urine with a sterile needle.',
                'explanation' => 'Most catheters have a self-sealing port for obtaining a urine specimen. Antiseptic solution reduces the risk of introducing microorganisms.',
                'options' => [
                    ['label' => 'a', 'text' => 'disconnecting the tubing from the urinary catheter and letting urine flow into a sterile container.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'wiping the self-sealing aspiration port with antiseptic solution and aspirating urine with a sterile needle.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'draining urine from the drainage bag into a sterile container.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'clamping the tubing for 60 minutes and inserting a sterile needle into the tubing above the clamp.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 78-year-old client has a history of osteoarthritis. Which signs and symptoms would the nurse expect to find on physical assessment?',
                'answer' => 'A. Joint pain, crepitus, Heberden\'s nodes',
                'explanation' => 'Clinical findings for osteoarthritis include joint pain, crepitus, Heberden\'s nodes, Bouchard\'s nodes, and enlarged joints.',
                'options' => [
                    ['label' => 'a', 'text' => 'Joint pain, crepitus, Heberden\'s nodes', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Hot, inflamed joints; crepitus; joint pain', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tophi, enlarged joints, Bouchard\'s nodes', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Swelling, joint pain, tenderness on palpation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client undergoes a total hip replacement. Which statement made by the client would indicate to the nurse that the client requires further teaching?',
                'answer' => 'D. "I don\'t know if I\'ll be able to get off that low toilet seat at home by myself."',
                'explanation' => 'To prevent hip dislocation, the client must avoid bending the hips beyond 90 degrees. A raised toilet seat should be used.',
                'options' => [
                    ['label' => 'a', 'text' => '"I\'ll need to keep several pillows between my legs at night."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I need to remember not to cross my legs. It\'s such a habit."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"The occupational therapist is showing me how to use a \'sock puller\' to help me get dressed."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I don\'t know if I\'ll be able to get off that low toilet seat at home by myself."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with a brain tumor and increased intracranial pressure (ICP). Which intervention should the nurse include in the care plan to reduce ICP?',
                'answer' => 'C. Administer stool softeners.',
                'explanation' => 'Stool softeners reduce the risk of straining during a bowel movement, which can increase ICP by raising intrathoracic pressure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encourage coughing and deep breathing.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Position the client with his head turned toward the side of the brain tumor.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Administer stool softeners.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Provide sensory stimulation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is administering neostigmine to a client with myasthenia gravis. Which nursing intervention should the nurse implement?',
                'answer' => 'C. Schedule the medication before meals.',
                'explanation' => 'Because neostigmine\'s onset of action is 45 to 75 minutes, it should be administered at least 45 minutes before eating to improve chewing and swallowing.',
                'options' => [
                    ['label' => 'a', 'text' => 'Give the medication on an empty stomach.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Warn the client that he\'ll experience mouth dryness.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Schedule the medication before meals.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Administer the medication for complaints of muscle weakness.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client who recently experienced a stroke tells the nurse that he has double vision. Which nursing intervention is the most appropriate?',
                'answer' => 'B. Alternately patch one eye every 2 hours.',
                'explanation' => 'Patching one eye at a time relieves diplopia. Closing the eyes or making the room dark deprives the client of sensory input.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encourage the client to close his eyes.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Alternately patch one eye every 2 hours.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Turn out the lights in the room.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Instill artificial tears.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is hospitalized with an exacerbation of his chronic gastritis. When assessing his nutritional status, the nurse should expect a deficiency in:',
                'answer' => 'C. vitamin B12',
                'explanation' => 'Injury to the gastric mucosa causes gastric atrophy and impaired function of parietal cells, resulting in reduced production of intrinsic factor necessary for vitamin B12 absorption.',
                'options' => [
                    ['label' => 'a', 'text' => 'vitamin A.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'vitamin B6', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'vitamin B12', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'vitamin C.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is conducting a screening for colorectal cancer. The client with the highest risk of colorectal cancer is a:',
                'answer' => 'A. 52-year-old man with a family history of polyposis.',
                'explanation' => 'Familial polyposis is a strong risk factor for colorectal cancer. The risk increases after age 50.',
                'options' => [
                    ['label' => 'a', 'text' => '52-year-old man with a family history of polyposis.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '32-year-old woman with a history of skin cancer.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '61-year-old man with a history of gastric ulcers.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '42-year-old man following a low-fat, 1,800-calorie diet.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 56-year-old male has a blood pressure reading of 146/96 mm Hg. He exclaims, "My pressure has never been this high. Will I need to take medication?" Which response by the nurse would be best?',
                'answer' => 'C. "A single elevated blood pressure doesn\'t confirm hypertension. You\'ll need to have your blood pressure reassessed several times before a diagnosis can be made."',
                'explanation' => 'Hypertension is confirmed by two or more readings with systolic pressure of at least 140 mm Hg and diastolic pressure of at least 90 mm Hg.',
                'options' => [
                    ['label' => 'a', 'text' => '"Yes. Hypertension is prevalent among males; it\'s fortunate we caught this."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"We\'ll need to reevaluate your BP because your age places you at high risk."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"A single elevated BP doesn\'t confirm hypertension. You\'ll need reassessment."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"You have no need to worry. Your pressure is probably elevated because you\'re in the doctor\'s office."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client how to irrigate his stoma. Which action indicates that the client needs more teaching?',
                'answer' => 'A. Hanging the irrigation bag 24 to 36" (60 to 90 cm) above the stoma',
                'explanation' => 'An irrigation bag should be elevated 18 to 20 inches (45 to 50 cm) above the stoma, not 24 to 36 inches.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hanging the irrigation bag 24 to 36" (60 to 90 cm) above the stoma', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Filling the irrigation bag with 500 to 1,000 ml of lukewarm water', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Stopping the irrigation for cramps and clamping the tubing until cramps pass', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Washing hands with soap and water when finished', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is receiving captopril for heart failure. The nurse should notify the physician that the medication therapy is ineffective if an assessment reveals:',
                'answer' => 'B. peripheral edema.',
                'explanation' => 'Peripheral edema is a sign of fluid volume overload and worsening heart failure, indicating therapy is ineffective.',
                'options' => [
                    ['label' => 'a', 'text' => 'a skin rash.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'peripheral edema.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'a dry cough.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'postural hypotension.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client on the first postoperative day following surgical repair of an abdominal aortic aneurysm. Which nursing diagnosis is the most important for this client?',
                'answer' => 'C. Ineffective tissue perfusion (peripheral)',
                'explanation' => 'Ineffective tissue perfusion (peripheral) is a major concern postoperatively. Peripheral pulses should be checked frequently during the first 24 hours.',
                'options' => [
                    ['label' => 'a', 'text' => 'Risk for infection', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Deficient knowledge', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ineffective tissue perfusion (peripheral)', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Activity intolerance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is hospitalized with an exacerbation of her chronic systemic lupus erythematosus (SLE). She gets angry when her call bell isn\'t answered immediately. The most appropriate response to her would be:',
                'answer' => 'A. "You seem angry. Would you like to talk about it?"',
                'explanation' => 'Verbalizing the observed behavior is a therapeutic communication technique that acknowledges what the client is feeling.',
                'options' => [
                    ['label' => 'a', 'text' => '"You seem angry. Would you like to talk about it?"', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"Calm down. You know that stress will make your symptoms worse."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Would you like to talk about the problem with the nursing supervisor?"', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I can see you\'re angry. I\'ll come back when you\'ve calmed down."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing a client with systemic lupus erythematosus (SLE) for discharge. Which instruction should the nurse include in the teaching plan?',
                'answer' => 'C. Monitor body temperature.',
                'explanation' => 'Fever can signal an exacerbation and should be reported to the physician. Sunlight may precipitate severe skin reactions and exacerbate the disease.',
                'options' => [
                    ['label' => 'a', 'text' => 'Exposure to sunlight will help control skin rashes.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'There are no activity limitations between flare-ups.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Monitor body temperature.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Corticosteroids may be stopped when symptoms are relieved.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client with chronic bronchitis about breathing exercises. Which of the following should the nurse include in the teaching?',
                'answer' => 'C. Use diaphragmatic breathing.',
                'explanation' => 'In chronic bronchitis, the diaphragm is flat and weak. Diaphragmatic breathing helps strengthen the diaphragm and maximizes ventilation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Make inhalation longer than exhalation.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Exhale through an open mouth.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Use diaphragmatic breathing.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Use chest breathing.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is being discharged after treatment for severe asthma. The nurse is teaching her about her medications. Which point should the nurse include when teaching the client about salmeterol?',
                'answer' => 'C. It provides relief of nighttime asthma.',
                'explanation' => 'Salmeterol has a 12-hour duration of action, making it effective in controlling nighttime asthma when taken before bedtime.',
                'options' => [
                    ['label' => 'a', 'text' => 'Use the inhaler for chest tightness.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Take two puffs every 4 hours.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It provides relief of nighttime asthma.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'It\'s a corticosteroid and shouldn\'t be abruptly stopped.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse administered NPH insulin to a client with diabetes at 7 a.m. At what time would the nurse expect the client to be most at risk for a hypoglycemic reaction?',
                'answer' => 'C. 4 p.m.',
                'explanation' => 'NPH is an intermediate-acting insulin that peaks 8 to 12 hours after administration. Administered at 7 a.m., peak risk is from 3 p.m. to 7 p.m.',
                'options' => [
                    ['label' => 'a', 'text' => '10 a.m.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Noon', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '4 p.m.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '10 p.m.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client tells the nurse that she has been working hard for the past 3 months to control her type 2 diabetes with diet and exercise. To determine the effectiveness of the client\'s efforts, the nurse should check:',
                'answer' => 'D. glycosylated hemoglobin level.',
                'explanation' => 'Glycosylated hemoglobin levels provide information about blood glucose levels during the previous 3 months.',
                'options' => [
                    ['label' => 'a', 'text' => 'urine glucose level.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'fasting blood glucose level.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'serum fructosamine level.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'glycosylated hemoglobin level.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client with possible Cushing\'s syndrome. In a client with Cushing\'s syndrome, the nurse would expect to find:',
                'answer' => 'C. deposits of adipose tissue in the trunk and dorsocervical area.',
                'explanation' => 'Changes in fat distribution cause adipose tissue to accumulate in the trunk, face (moon face), and dorsocervical areas (buffalo hump).',
                'options' => [
                    ['label' => 'a', 'text' => 'hypotension.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'thick, coarse skin.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'deposits of adipose tissue in the trunk and dorsocervical area.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'weight gain in arms and legs.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 89-year-old client is suffering from Alzheimer\'s-type dementia. Which intervention would be most useful in managing his dementia?',
                'answer' => 'A. Provide a safe environment.',
                'explanation' => 'Providing a safe environment ensures safety when a client has poor judgment, memory loss, and an unsteady gait.',
                'options' => [
                    ['label' => 'a', 'text' => 'Provide a safe environment.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Provide a stimulating environment.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Avoid the use of touch.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Use restraints whenever necessary.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse must plan care for a 28-year-old female hospitalized with a diagnosis of myasthenia gravis. Which of the following times would be most appropriate for procedures and care to be completed?',
                'answer' => 'C. In the morning, with frequent rest periods',
                'explanation' => 'Myasthenia gravis is characterized by extreme muscle weakness that worsens after effort and improves with rest. Procedures should be spaced to allow rest.',
                'options' => [
                    ['label' => 'a', 'text' => 'All at one time, to provide a longer rest period', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Before meals, to stimulate her appetite', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'In the morning, with frequent rest periods', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Before bedtime, to promote rest', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 37-year-old teacher is hospitalized with complaints of weakness, incoordination, dizziness, and loss of balance. The diagnosis is multiple sclerosis (MS). Which signs and symptoms are typical of MS?',
                'answer' => 'C. Blurred vision, intention tremor, and urinary hesitancy',
                'explanation' => 'Optic neuritis leading to blurred vision is a common early sign of MS, as is intention tremor. Nerve damage can cause urinary hesitancy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Diplopia, increased fatigue, and decreased or absent deep tendon reflexes', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Flexor spasm, clonus, and negative Babinski\'s reflex', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Blurred vision, intention tremor, and urinary hesitancy', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Hyperactive abdominal reflexes and unsteady gait with episodic paresthesia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is receiving a blood transfusion. If he experiences an acute hemolytic reaction, which nursing intervention is the most important?',
                'answer' => 'D. Immediately stop the transfusion, infuse normal saline solution, notify the blood bank, and call the physician.',
                'explanation' => 'When a transfusion reaction occurs, the transfusion should be immediately stopped, normal saline infused to maintain venous access, and the blood bank and physician notified.',
                'options' => [
                    ['label' => 'a', 'text' => 'Immediately stop the transfusion, infuse D5W, and call the physician.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Slow the transfusion and monitor the client closely.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Stop the transfusion, notify the blood bank, and administer antihistamines.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Immediately stop the transfusion, infuse normal saline, notify the blood bank, and call the physician.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An 86-year-old male is hospitalized with an exacerbation of his heart failure. He\'s confused and has pulled out his I.V. catheters. The physician orders physical restraints. Which nursing action reflects safe nursing care?',
                'answer' => 'D. Tie the restraint to the bed frame.',
                'explanation' => 'Restraints must be tied to the bed frame to prevent injury when the side rail is lowered. They must be removed at least every 2 hours.',
                'options' => [
                    ['label' => 'a', 'text' => 'Remove restraints once a shift to check skin and circulation.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cover the restraints with a blanket so the client can\'t see them.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Apply restraints firmly so that a finger can\'t be inserted underneath.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Tie the restraint to the bed frame.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is performing wound care on a foot ulcer in a client with type 1 diabetes. Which technique demonstrates surgical asepsis?',
                'answer' => 'C. Changing the sterile field after sterile water is spilled on it.',
                'explanation' => 'A sterile field is considered contaminated when it becomes wet. Moisture can act as a wick, allowing microorganisms to contaminate the field.',
                'options' => [
                    ['label' => 'a', 'text' => 'Putting on sterile gloves then opening a container of sterile saline.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cleaning the wound in a circular motion from outer circles toward the center.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Changing the sterile field after sterile water is spilled on it.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Placing sterile dressing 1/2 inch from the edge of the sterile field.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client has conductive hearing loss caused by otosclerosis and has repeatedly refused surgery. To facilitate communication with the client, the nurse should:',
                'answer' => 'A. sit or stand in front of the client when speaking.',
                'explanation' => 'Standing directly in front of a hearing-impaired client allows him to lip-read and see facial expressions that offer cues to what\'s being said.',
                'options' => [
                    ['label' => 'a', 'text' => 'sit or stand in front of the client when speaking.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'use exaggerated lip and mouth movements when talking.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'stand in front of a light or window when speaking.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'say the client\'s name loudly before starting to talk.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with acute respiratory failure is intubated and placed on mechanical ventilation. Which intervention is most appropriate when suctioning the client?',
                'answer' => 'D. Preoxygenate with 100% oxygen before suctioning.',
                'explanation' => 'Preoxygenate the client with 100% oxygen before suctioning to prevent the hypoxia that occurs when disconnected from the oxygen source.',
                'options' => [
                    ['label' => 'a', 'text' => 'Insert the suction catheter while applying suction.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Apply suction until all the secretions have been removed.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Use the same catheter to first suction the mouth, then the ET tube.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Preoxygenate with 100% oxygen before suctioning.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is developing a care plan for a client who\'s at risk for ineffective coping due to the effects of chronic illness. Which factor provides the best evidence that the client is at risk?',
                'answer' => 'B. Lack of social support',
                'explanation' => 'Lack of social support most directly indicates that the client is at risk for ineffective coping related to the effects of chronic illness.',
                'options' => [
                    ['label' => 'a', 'text' => 'Poor sleeping habits', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Lack of social support', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Adverse drug effects', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Presence of panic disorder', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client placed in traction to treat a fractured femur. Which nursing intervention has the highest priority?',
                'answer' => 'A. Assessing the extremity for neurovascular integrity',
                'explanation' => 'Although all measures are correct, assessing neurovascular integrity takes priority to prevent permanent damage.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assessing the extremity for neurovascular integrity', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Keeping the client from sliding to the foot of the bed', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Keeping the ropes over the center of the pulley', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ensuring that the weights hang free at all times', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse administers basic cardiac life support to a client in cardiac arrest. Which action does the nurse perform?',
                'answer' => 'A. Assessing the patency of the airway',
                'explanation' => 'A nurse certified in basic cardiac life support can assess airway patency. Medications and defibrillation require advanced cardiac life support.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assessing the patency of the airway', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Administering I.V. medications', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Administering a countershock of 200 J', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Breathing for the client after inserting an ET tube', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for an unconscious client. Which nursing intervention takes highest priority?',
                'answer' => 'B. Maintaining a patent airway',
                'explanation' => 'Maintaining a patent airway always takes top priority for an unconscious client.',
                'options' => [
                    ['label' => 'a', 'text' => 'Inserting an indwelling urinary catheter', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Maintaining a patent airway', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Putting a nasogastric (NG) tube in place', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Administering an enema daily', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing care for a postoperative client who has undergone a small bowel resection. The nurse may use an epidural catheter for which of the following?',
                'answer' => 'B. Pain management',
                'explanation' => 'Administration of pain medication through an epidural catheter is recommended if severe pain is anticipated or doesn\'t respond to less invasive measures.',
                'options' => [
                    ['label' => 'a', 'text' => 'Antibiotic therapy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pain management', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Blood transfusion', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Anticoagulation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is performing a baseline assessment of a client\'s skin integrity. Which of the following is a key assessment parameter?',
                'answer' => 'D. Overall risk of developing pressure ulcers',
                'explanation' => 'When assessing skin integrity, the overall risk potential for developing pressure ulcers takes priority as it encompasses existing and potential areas.',
                'options' => [
                    ['label' => 'a', 'text' => 'Family history of pressure ulcers', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Presence of existing pressure ulcers', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Potential areas of pressure ulcer development', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Overall risk of developing pressure ulcers', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a wheelchair-bound client. Which piece of equipment impedes circulation to the area it\'s meant to protect?',
                'answer' => 'B. Ring or donut',
                'explanation' => 'Rings or donuts aren\'t to be used because they restrict circulation. Foam mattresses and gel pads evenly distribute pressure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Polyurethane foam mattress', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ring or donut', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Gel flotation pad', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Water bed', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing to care for a client who was just transferred from the emergency care unit. What is the most effective means of preventing microbial transmission?',
                'answer' => 'C. Meticulous hand washing',
                'explanation' => 'Hand washing is the principal means of preventing the spread of organisms among clients.',
                'options' => [
                    ['label' => 'a', 'text' => 'Wearing gloves', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Using aseptic technique', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Meticulous hand washing', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Disinfecting all equipment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with an endotracheal (ET) tube who receives enteral feedings through a feeding tube. Before each tube feeding, the nurse checks for tube placement and residual volume. The purpose is to avoid:',
                'answer' => 'B. aspiration.',
                'explanation' => 'Protecting the client from aspirating is essential because aspiration can cause pneumonia, a potentially life-threatening disorder.',
                'options' => [
                    ['label' => 'a', 'text' => 'gastric ulcers.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'aspiration.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'abdominal distention.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'diarrhea.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which phrase is used to describe the volume of air inspired and expired with a normal breath?',
                'answer' => 'C. Tidal volume',
                'explanation' => 'Tidal volume refers to the volume of air inspired and expired with a normal breath.',
                'options' => [
                    ['label' => 'a', 'text' => 'Total lung capacity', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Forced vital capacity', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tidal volume', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Residual volume', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the normal pH range for arterial blood?',
                'answer' => 'B. 7.35 to 7.45',
                'explanation' => 'A pH less than 7.35 is indicative of acidosis; a pH above 7.45 indicates alkalosis.',
                'options' => [
                    ['label' => 'a', 'text' => '7.00 to 7.49', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '7.35 to 7.45', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '7.50 to 7.60', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '7.55 to 7.65', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is performing a painless, noninvasive procedure to measure arterial oxygen saturation (SaO2). What procedure is it?',
                'answer' => 'D. Pulse oximetry',
                'explanation' => 'Pulse oximetry is a noninvasive procedure in which a small sensor is positioned over a pulsating vascular bed.',
                'options' => [
                    ['label' => 'a', 'text' => 'Incentive spirometry', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Arterial blood gas (ABG) measurement', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Peak flow measurement', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Pulse oximetry', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who requires intracranial pressure (ICP) monitoring. The nurse should be alert for what major complication of ICP monitoring?',
                'answer' => 'B. Infection',
                'explanation' => 'The catheter for measuring ICP is inserted through a burr hole into a lateral ventricle, creating a risk of infection.',
                'options' => [
                    ['label' => 'a', 'text' => 'Coma', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Infection', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'High blood pressure', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Apnea', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assisting during a lumbar puncture. How should the nurse position the client for this procedure?',
                'answer' => 'C. Lateral recumbent, with chin resting on flexed knees',
                'explanation' => 'To maximize the space between vertebrae, the client is placed in a lateral recumbent position with knees flexed toward the chin.',
                'options' => [
                    ['label' => 'a', 'text' => 'Prone, with the head turned to the right', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Supine, with the knees raised toward the chest', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Lateral recumbent, with chin resting on flexed knees', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Lateral, with right leg flexed', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is performing a mental status examination on a client diagnosed with a subdural hematoma. This test assesses:',
                'answer' => 'C. cerebral function.',
                'explanation' => 'The mental status examination assesses functions governed by the cerebrum, including orientation, attention span, judgment, and abstract reasoning.',
                'options' => [
                    ['label' => 'a', 'text' => 'cerebellar function.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'intellectual function.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'cerebral function.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'sensory function.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a confused, elderly client. What is the nurse\'s most important consideration?',
                'answer' => 'A. Protecting the client from injury',
                'explanation' => 'The nurse\'s first responsibility is always to protect the client from injury.',
                'options' => [
                    ['label' => 'a', 'text' => 'Protecting the client from injury', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Determining the cause of the confusion', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ensuring the client\'s neurologic status doesn\'t deteriorate', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Helping the client to participate in ADLs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is interviewing a client who has been raped. Which strategy is most effective?',
                'answer' => 'C. Using open-ended questions and listening intently',
                'explanation' => 'Using open-ended questions encourages the client to express her feelings about the incident.',
                'options' => [
                    ['label' => 'a', 'text' => 'Listening without asking questions', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Using closed-ended questions', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Using open-ended questions and listening intently', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Talking to the client about rape', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse administers chemotherapeutic drugs to a client with cancer. What adverse effects are most common?',
                'answer' => 'C. Nausea and vomiting',
                'explanation' => 'Nausea and vomiting are the most commonly experienced adverse effects of chemotherapeutic drugs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Painful mouth sores', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Frequent diarrhea', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Nausea and vomiting', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Constipation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'To combat the most common adverse effects of chemotherapy, the nurse would administer an:',
                'answer' => 'A. antiemetic.',
                'explanation' => 'Antiemetics are used to treat nausea and vomiting, the most common adverse effects of chemotherapy.',
                'options' => [
                    ['label' => 'a', 'text' => 'antiemetic.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'antimetabolite.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'tumor antibiotic.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'anticoagulant.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse administers furosemide (Lasix) to treat a client with heart failure. Which adverse effect must the nurse watch for most carefully?',
                'answer' => 'C. Low serum potassium level',
                'explanation' => 'Furosemide is a potassium-wasting diuretic. The nurse must monitor the serum potassium level and assess for signs of low potassium.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increase in blood pressure', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Increase in blood volume', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Low serum potassium level', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'High serum sodium level', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with type 1 diabetes asks the nurse about taking an oral antidiabetic agent. The nurse explains that these medications are only effective if the client:',
                'answer' => 'B. has type 2 diabetes.',
                'explanation' => 'Oral antidiabetic agents are only effective in adult clients with type 2 diabetes and aren\'t effective in type 1 diabetes.',
                'options' => [
                    ['label' => 'a', 'text' => 'prefers to take insulin orally.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'has type 2 diabetes.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'has type 1 diabetes.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'is a pregnant, type 2 diabetic.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client who receives nitrates for relief of chest pain. Which of the following instructions should the nurse emphasize?',
                'answer' => 'C. Lie down or sit in a chair for 5 to 10 minutes after taking the drug.',
                'explanation' => 'Nitrates can cause hypotension, making the client very dizzy and weak. They must be stored in a dark place in a closed container.',
                'options' => [
                    ['label' => 'a', 'text' => 'Repeat the dose of sublingual nitroglycerin every 15 minutes for three doses.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Store the drug in a cool, well-lit place.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Lie down or sit in a chair for 5 to 10 minutes after taking the drug.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Restrict alcohol intake to two drinks per day.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is administering total parenteral nutrition (TPN) to a client who underwent surgery for gastric cancer. What is a major complication of TPN?',
                'answer' => 'A. Hyperglycemia',
                'explanation' => 'TPN solution consists of a high dextrose concentration and may raise blood glucose levels significantly, resulting in hyperglycemia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hyperglycemia', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Extreme hunger', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hypotension', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hypoglycemia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client who has been prescribed allopurinol for the treatment of gout. Which instruction would the nurse give to the client?',
                'answer' => 'B. Avoid foods that are rich in purine.',
                'explanation' => 'Clients with gout should avoid foods high in purine. Alcohol should be avoided and aspirin interferes with the action of allopurinol.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increase alcohol intake while taking the drug.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Avoid foods that are rich in purine.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Take aspirin for pain.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Take the drug between meals to promote absorption.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with a postoperative wound evisceration. Which action should the nurse perform first?',
                'answer' => 'B. Cover the protruding internal organs with sterile gauze moistened with sterile saline solution.',
                'explanation' => 'Immediately covering the wound with moistened gauze prevents the organs from drying and reduces the risk of infection.',
                'options' => [
                    ['label' => 'a', 'text' => 'Explain to the client what is happening and provide support.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cover the protruding organs with sterile gauze moistened with sterile saline.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Push the protruding organs back into the abdominal cavity.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ask the client to drink as much fluid as possible.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse provides care for a client receiving oxygen from a nonrebreathing mask. Which nursing intervention has the highest priority?',
                'answer' => 'C. Assessing the client\'s respiratory status, orientation, and skin color',
                'explanation' => 'Assessment of a client\'s status is a priority for determining the effectiveness of oxygen therapy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Posting a no smoking sign over the client\'s bed', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Applying an oil-based lubricant to the client\'s mouth and nose', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Assessing the client\'s respiratory status, orientation, and skin color', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Changing the mask and tubing daily', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse assesses a client\'s respiratory status. Which observation indicates that the client is experiencing difficulty breathing?',
                'answer' => 'B. Use of accessory muscles',
                'explanation' => 'The use of accessory muscles for respiration indicates the client is having difficulty breathing.',
                'options' => [
                    ['label' => 'a', 'text' => 'Diaphragmatic breathing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Use of accessory muscles', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Pursed-lip breathing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Controlled breathing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse prepares to perform postural drainage. How should the nurse ascertain the best position to facilitate clearing the lungs?',
                'answer' => 'D. Auscultation',
                'explanation' => 'Lung sounds should be auscultated before doing postural drainage to determine the areas that need draining.',
                'options' => [
                    ['label' => 'a', 'text' => 'Inspection', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'X-ray', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Arterial blood gas (ABG) levels', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Auscultation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'To assess a client\'s cranial nerve function, the nurse should:',
                'answer' => 'D. assess gag reflex.',
                'explanation' => 'The gag reflex is governed by the glossopharyngeal nerve, one of the cranial nerves.',
                'options' => [
                    ['label' => 'a', 'text' => 'assess hand grip.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'assess orientation to person, time, and place.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'assess arm drifting.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'assess gag reflex.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following clinical findings would the nurse look for in a client with chronic renal failure?',
                'answer' => 'B. Uremia',
                'explanation' => 'Uremia is the buildup of nitrogenous wastes in the blood, evidenced by elevated BUN and creatinine levels.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hypotension', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Uremia', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Metabolic alkalosis', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Polycythemia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client reports experiencing vulvar pruritus. Which assessment factor may indicate that the client has an infection caused by Candida albicans?',
                'answer' => 'A. Cottage cheese-like discharge',
                'explanation' => 'Candida albicans causes itching and a scant white discharge that has the consistency of cottage cheese.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cottage cheese-like discharge', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Yellow-green discharge', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Gray-white discharge', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Discharge with a fishy odor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse observes constant bubbling in the water-seal chamber of a closed chest drainage system. What should the nurse conclude?',
                'answer' => 'C. The system has an air leak.',
                'explanation' => 'Constant bubbling in the chamber indicates an air leak and requires immediate intervention.',
                'options' => [
                    ['label' => 'a', 'text' => 'The system is functioning normally.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The client has a pneumothorax.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The system has an air leak.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The chest tube is obstructed.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse observes that decerebrate posturing is a comatose client\'s response to painful stimuli. Decerebrate posturing as a response to pain indicates:',
                'answer' => 'C. dysfunction in the brain stem.',
                'explanation' => 'Decerebrate posturing indicates damage to the upper brain stem. Decorticate posturing indicates cerebral dysfunction.',
                'options' => [
                    ['label' => 'a', 'text' => 'dysfunction in the cerebrum.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'the risk of increased intracranial pressure (ICP).', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'dysfunction in the brain stem.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'dysfunction in the spinal column.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What mechanical device increases coronary perfusion and cardiac output and decreases myocardial workload in a client with cardiogenic shock?',
                'answer' => 'D. Intra-aortic balloon pump',
                'explanation' => 'Counterpulsation with an intra-aortic balloon pump may be indicated for temporary circulatory assistance in clients with cardiogenic shock.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cardiac pacemaker', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hypothermia/hyperthermia machine', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Defibrillator', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Intra-aortic balloon pump', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'While monitoring a client for the development of disseminated intravascular coagulation (DIC), the nurse should take note of what assessment parameters?',
                'answer' => 'A. Platelet count, prothrombin time (PT), and partial thromboplastin time (PTT)',
                'explanation' => 'The diagnosis of DIC is based on PT, platelet count, thrombin time, PTT, and fibrinogen level as well as client history.',
                'options' => [
                    ['label' => 'a', 'text' => 'Platelet count, PT, and PTT', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Platelet count, blood glucose, and WBC count', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Thrombin time, calcium, and potassium levels', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Fibrinogen level, WBC count, and platelet count', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is being discharged after successful same-day cataract surgery. The nurse instructs the client about permitted activities and those to avoid. Which activity is permitted?',
                'answer' => 'A. Cooking',
                'explanation' => 'Cooking won\'t cause increased intraocular pressure. Vacuuming and driving require forward flexion and should be avoided.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cooking', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Driving', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Vacuuming', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Washing hair in the shower', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client diagnosed with a cerebral aneurysm who reports a severe headache. Which action should the nurse perform?',
                'answer' => 'D. Call the physician immediately.',
                'explanation' => 'The headache may indicate that the aneurysm is leaking. The nurse should notify the physician immediately.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sit with the client for a few minutes.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Administer an analgesic.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Inform the nurse-manager.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Call the physician immediately.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'About 4 hours after a client who experienced a stroke is hospitalized, the nurse obtains these vital signs: BP 170/80, apical pulse 58, RR 14, temperature 101°F. Which nursing action is most appropriate?',
                'answer' => 'A. Call the physician to report the vital signs.',
                'explanation' => 'Brain injury can elevate or depress blood pressure. A slow pulse, decreased RR, and increased pulse pressure are associated with stroke and increased ICP.',
                'options' => [
                    ['label' => 'a', 'text' => 'Call the physician to report the vital signs.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Assess vital signs more frequently.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Assess the client for an overdistended bladder.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Assess the client for signs of overhydration.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client who agreed to become an organ donor is pronounced dead. What is the most important factor in selecting a transplant recipient?',
                'answer' => 'C. Compatible blood and tissue types',
                'explanation' => 'The donor and recipient must have compatible blood and tissue types. They should also be fairly close in size and age.',
                'options' => [
                    ['label' => 'a', 'text' => 'Blood relationship', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Sex and size', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Compatible blood and tissue types', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Need', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing to teach a client about the significance of a living will. Which of the following principles is incorrect?',
                'answer' => 'D. The living will isn\'t considered a legal document.',
                'explanation' => 'A living will is a legal statement of the client\'s wishes. All states have laws allowing for documentation of a living will.',
                'options' => [
                    ['label' => 'a', 'text' => 'The living will must be signed by a competent person.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'In a living will, the client specifies steps he does or doesn\'t want taken.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The living will applies when the client is no longer competent.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The living will isn\'t considered a legal document.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Drugs to treat acute anxiety are prescribed to a client hospitalized for an acute MI. The client is reluctant to take them. The nurse suspects he\'s holding them under his tongue and disposing of them. What should the nurse do first?',
                'answer' => 'B. Talk to the client about his attitude toward the medications.',
                'explanation' => 'Before reporting concerns, the nurse should discuss the perceived problem with the client to understand his attitude.',
                'options' => [
                    ['label' => 'a', 'text' => 'Report her suspicions to the client\'s physician.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Talk to the client about his attitude toward the medications.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Search the client\'s room for evidence of the medications.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Tell the client his behavior must stop for his own well-being.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client who has sustained a head injury is to receive mannitol (Osmitrol) by I.V. push. In evaluating the effectiveness of the drug, the nurse should expect to find:',
                'answer' => 'B. decreased cerebral edema.',
                'explanation' => 'Mannitol, an osmotic diuretic, is used to decrease cerebral edema in clients with head injuries.',
                'options' => [
                    ['label' => 'a', 'text' => 'increased lung expansion.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'decreased cerebral edema.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'decreased cardiac workload.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'increased cerebral circulation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is true?',
                'answer' => 'C. The Centers for Disease Control and Prevention (CDC) has issued guidelines called standard precautions.',
                'explanation' => 'The CDC requires the use of standard precautions for all client care.',
                'options' => [
                    ['label' => 'a', 'text' => 'Standard precautions should be implemented at the nurse\'s discretion.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Routine care may cause HIV transmission regardless of precautions.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The CDC has issued guidelines called standard precautions.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Standard precautions encompass all isolation categories.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following measures should a nurse take when following standard precautions?',
                'answer' => 'B. Wash hands immediately after removing gloves.',
                'explanation' => 'Gloves are worn whenever exposure is possible, and hands should be washed after removing gloves. Needles are never recapped.',
                'options' => [
                    ['label' => 'a', 'text' => 'Wear a mask and gown when starting an I.V. line.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Wash hands immediately after removing gloves.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Recap all needles after use to prevent accidental sticks.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Wear a protective hair cover when caring for a client with TB.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the course of providing care, the nurse discovers a possible error in the physician\'s order. How should the nurse respond?',
                'answer' => 'D. Confer with the physician, and then decide whether or not to carry out the order.',
                'explanation' => 'Ambiguous orders must be clarified with the physician. If the nurse believes the order is incorrect, she should refuse to carry it out and document all communication.',
                'options' => [
                    ['label' => 'a', 'text' => 'Carry out the order without question.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Carry out the order and inform the physician.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Refuse to carry out the order under any circumstances.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Confer with the physician, then decide whether to carry out the order.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client with a neurogenic bladder is beginning bladder training. Which of the following nursing actions is most important?',
                'answer' => 'A. Set up specific times to empty the bladder.',
                'explanation' => 'Clients are taught to write down their voiding pattern and empty the bladder at the same times each day.',
                'options' => [
                    ['label' => 'a', 'text' => 'Set up specific times to empty the bladder.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Force fluids.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Provide adequate roughage.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Encourage the use of an indwelling urinary catheter.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which intervention will best help to prevent a client from falling?',
                'answer' => 'A. Monitor the client regularly or continually if his condition warrants it.',
                'explanation' => 'Monitoring the client regularly, especially if the client is elderly or confused, will help to prevent falls.',
                'options' => [
                    ['label' => 'a', 'text' => 'Monitor the client regularly or continually if his condition warrants it.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Keep the bed at a level where the nurse can easily provide care.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Make sure the side rails of the client\'s bed are down.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Restrain the client to prevent him from getting out of bed.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is administering a purified protein derivative (PPD) test to a homeless client. Which of the following statements concerning PPD testing is true?',
                'answer' => 'B. A positive reaction indicates that the client has been exposed to the disease.',
                'explanation' => 'A positive reaction means the client has been exposed; it isn\'t conclusive of active disease. It can be read 48 to 72 hours after injection.',
                'options' => [
                    ['label' => 'a', 'text' => 'A positive reaction indicates active tuberculosis (TB).', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A positive reaction indicates that the client has been exposed to the disease.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'A negative reaction always excludes the diagnosis of TB.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The PPD can be read within 12 hours after the injection.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse working in a senior center encounters a client who recently lost his spouse as well as several friends and family members. What is the best way for the nurse to assist the client?',
                'answer' => 'B. Encourage the client to participate in grief counseling.',
                'explanation' => 'In most instances, the grieving spouse will benefit from grief counseling to help progress through the stages of grief.',
                'options' => [
                    ['label' => 'a', 'text' => 'Recommend that the client get over the loss and move on with his life.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encourage the client to participate in grief counseling.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Suggest moving into a senior residence to avoid reminders.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ignore the client\'s grief because it\'s only temporary.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with a reactive purified protein derivative (PPD) test. What should the nurse anticipate as the next step of treatment?',
                'answer' => 'C. Perform more definitive testing to determine whether the client has active disease.',
                'explanation' => 'The diagnosis of tuberculosis can never be confirmed without bacteriologic studies. Freshly expectorated sputum is examined for acid-fast bacilli.',
                'options' => [
                    ['label' => 'a', 'text' => 'Immediately begin prophylactic medications.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Immediately isolate the client for at least 1 week.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Perform more definitive testing to determine active disease.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Explain that it only indicates exposure and retest in 6 months.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is developing a teaching plan for a client with asthma. Which teaching point has the highest priority?',
                'answer' => 'C. Take prescribed medications, as scheduled.',
                'explanation' => 'Taking prescribed medications on time is the most important measure in preventing asthma attacks.',
                'options' => [
                    ['label' => 'a', 'text' => 'Avoid contact with fur-bearing animals.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Change filters on heating and AC units frequently.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Take prescribed medications, as scheduled.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Avoid goose down pillows.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is planning a group teaching session on urinary tract infection (UTI) prevention. Which point would the nurse want to include?',
                'answer' => 'C. Notify the physician if urinary urgency, burning, frequency, or difficulty occurs.',
                'explanation' => 'Urgency, burning, frequency, and difficulty urinating are common symptoms of a UTI that should be reported.',
                'options' => [
                    ['label' => 'a', 'text' => 'Limit fluid intake to reduce the need to urinate.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Take medication until the symptoms subside.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Notify the physician if urgency, burning, frequency, or difficulty occurs.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Wear only nylon underwear to reduce irritation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who relates well to others but displays: failure to adhere to tasks, failure to learn new skills, unwillingness to set goals, and inaccurate follow-through. Which nursing diagnosis is most appropriate?',
                'answer' => 'D. Deficient knowledge related to lack of motivation',
                'explanation' => 'The client\'s behavior most closely matches deficient knowledge related to lack of motivation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Deficient knowledge related to cognitive impairment', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Defensive coping related to perceived threat', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ineffective denial related to fear or anxiety', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Deficient knowledge related to lack of motivation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a class about breast self-examinations. A client asks if she should have an annual mammogram. According to the ACS, how should the nurse respond?',
                'answer' => 'B. All women over age 40 should have an annual mammogram.',
                'explanation' => 'The ACS recommends that all women over age 40 should have annual mammograms.',
                'options' => [
                    ['label' => 'a', 'text' => 'All women over age 30 should have an annual mammogram.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'All women over age 40 should have an annual mammogram.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Any woman over age 20 whose mother had breast cancer.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Any woman who feels she\'s at risk should have an annual mammogram.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a male client to perform monthly testicular self-examinations. Which point would be appropriate to make?',
                'answer' => 'A. Testicular cancer is a highly curable type of cancer.',
                'explanation' => 'Testicular cancer is highly curable, particularly when treated in its early stage. Self-examination allows early detection.',
                'options' => [
                    ['label' => 'a', 'text' => 'Testicular cancer is a highly curable type of cancer.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Testicular cancer is very difficult to diagnose.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Testicular cancer is the #1 cause of cancer deaths in males.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Testicular cancer is more common in older men.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client about maintaining a healthy heart. The nurse should include which recommendations?',
                'answer' => 'B. Use alcohol in moderation.',
                'explanation' => 'Alcohol may be used in moderation. Smoking, a diet high in cholesterol and saturated fat, and a sedentary lifestyle are risk factors.',
                'options' => [
                    ['label' => 'a', 'text' => 'Smoke in moderation.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Use alcohol in moderation.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Consume a diet high in saturated fats and low in cholesterol.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Exercise one or two times per week.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a female client about preventing osteoporosis. Which teaching point is correct?',
                'answer' => 'C. The recommended daily allowance of calcium may be found in a wide variety of foods.',
                'explanation' => 'It is usually possible to get the recommended daily requirement of calcium from the foods we eat. Supplements are available but not always necessary.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bone X-ray every 3 years is recommended to detect bone loss.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To avoid fractures, the client should avoid strenuous exercise.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The RDA of calcium may be found in a wide variety of foods.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Obtaining the RDA requires taking a calcium supplement.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing a client with a malignant tumor for colorectal surgery and subsequent colostomy. The client tells the nurse he\'s anxious. What would the nurse\'s initial step be?',
                'answer' => 'A. Determining what the client already knows about colostomies',
                'explanation' => 'Initially, the nurse should assess the client\'s perceptions and what he already knows about how a colostomy will affect his lifestyle.',
                'options' => [
                    ['label' => 'a', 'text' => 'Determining what the client already knows about colostomies', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Showing the client pictures of colostomies', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Arranging for someone who has had a colostomy to visit the client', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Providing the client with written materials about colostomy care', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A home health care nurse is working with the family of a client who has Alzheimer\'s disease. The spouse is too exhausted to continue care. Which intervention would be most helpful?',
                'answer' => 'C. Investigating community resources for adult day care and other services',
                'explanation' => 'Many community services exist for Alzheimer\'s clients and their families, making it possible for the client to stay at home and alleviate the spouse\'s exhaustion.',
                'options' => [
                    ['label' => 'a', 'text' => 'Calling a family meeting to tell children they must participate', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Suggesting the spouse seek psychological counseling', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Investigating community resources for adult day care', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Insisting the client be placed in a long-term care facility', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 42-year-old client, the mother of two, has just been told her ovarian cancer is terminal. She is expressing rage at God and the clergy. Which intervention is appropriate for this client?',
                'answer' => 'B. Help the client use effective coping strategies to ease spiritual discomfort.',
                'explanation' => 'As the client calls forth her ability to cope or learns new coping strategies, she may be able to ease her spiritual distress.',
                'options' => [
                    ['label' => 'a', 'text' => 'Engage the client in diversional activities to distract her.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Help the client use effective coping strategies to ease spiritual discomfort.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Encourage the client to read about treatment of ovarian cancer.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Allow the client time and space to bargain with God.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is about to lose her second child to sickle cell anemia. She has been unable to eat or sleep and can talk only about her pending loss and guilt. Which intervention has the highest priority?',
                'answer' => 'A. Allowing the client to express her feelings without judging her',
                'explanation' => 'Listening to the client express her feelings openly without judging her is the highest priority.',
                'options' => [
                    ['label' => 'a', 'text' => 'Allowing the client to express her feelings without judging her', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Helping the client understand the phases of grieving', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Reassuring the client the child\'s death isn\'t her fault', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Arranging for genetic counseling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client on long-term mechanical ventilation becomes very frustrated when trying to communicate. Which intervention should the nurse perform to assist the client?',
                'answer' => 'D. Ask the client to write, use a picture board, or spell words with an alphabet board.',
                'explanation' => 'If the client uses an alternative method of communication, he\'ll feel in better control and be less frustrated.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assure the client everything will be all right.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ask a family member to interpret what the client is trying to say.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ask the physician to wean the client off the ventilator.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ask the client to write, use a picture board, or spell words.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Based on assessment of a client\'s health and home environment, the nurse determines the need for assistive devices. What is the purpose of providing assistive devices?',
                'answer' => 'A. To help the client remain independent and thereby improve self-confidence',
                'explanation' => 'Assistive devices allow the client greater independence and support coping of both the client and caregiver.',
                'options' => [
                    ['label' => 'a', 'text' => 'To help the client remain independent and improve self-confidence', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'To counter premature efforts to achieve independence', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To determine if the caregiver understands home safety', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To relieve the caregiver of responsibility for the client', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Following hospitalization for a fractured hip, a client is transferred to a nursing care center. He is upset about not returning home. The nurse makes the diagnosis of Relocation stress syndrome. Which intervention would most benefit this client?',
                'answer' => 'D. Encouraging the client to express emotions associated with relocation',
                'explanation' => 'Allowing the client to express his feelings without judgment may reduce the client\'s anxiety.',
                'options' => [
                    ['label' => 'a', 'text' => 'Inviting the family to tour the facility and meet the staff', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Educating the family about relocation stress syndrome', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Recommending that the family visit regularly', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Encouraging the client to express emotions associated with relocation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following statements describing urinary incontinence in the elderly is true?',
                'answer' => 'B. Urinary incontinence isn\'t a disease.',
                'explanation' => 'Urinary incontinence isn\'t a normal part of aging nor is it a disease. It may be caused by confusion, dehydration, fecal impaction, or restricted mobility.',
                'options' => [
                    ['label' => 'a', 'text' => 'Urinary incontinence is a normal part of aging.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Urinary incontinence isn\'t a disease.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Urinary incontinence in the elderly can\'t be treated.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Urinary incontinence is a disease.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching an elderly client about good bowel habits. Which statement by the client indicates that additional teaching is required?',
                'answer' => 'B. "I need to use laxatives regularly to prevent constipation."',
                'explanation' => 'The elderly client should be taught to gradually eliminate the use of laxatives. A high-fiber diet, fluids, and exercise promote good bowel habits.',
                'options' => [
                    ['label' => 'a', 'text' => '"I should eat a fiber-rich diet with raw, leafy vegetables."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I need to use laxatives regularly to prevent constipation."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"I need to drink 2 to 3 L of fluid every day."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I should exercise 4 times per week."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is having difficulty sleeping. Which of the following should the nurse suggest to the client?',
                'answer' => 'B. Maintain the same schedule for waking and sleeping.',
                'explanation' => 'Keeping the same schedule each day helps maximize the client\'s ability to sleep without disturbance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Take a warm bath in the early morning, just after rising.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Maintain the same schedule for waking and sleeping.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Exercise after dinner each night to bring on fatigue.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Take frequent naps, especially in the afternoon.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is changing a dressing and providing wound care. Which activity should she perform first?',
                'answer' => 'C. Wash hands thoroughly.',
                'explanation' => 'Whenever caring for a client, the first thing the nurse must do is wash her hands.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assess the drainage in the dressing.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Slowly remove the soiled dressing.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Wash hands thoroughly.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Put on latex gloves.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching the client how to use a cane. Which of the following statements is most inaccurate?',
                'answer' => 'A. The client should hold the cane on the involved side.',
                'explanation' => 'The client should hold the cane on the uninvolved side to promote a reciprocal gait pattern.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client should hold the cane on the involved side.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The client should hold the cane close to his body.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The stride length and timing of each step should be equal.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The nurse should stand behind the client to prevent falls.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is giving instructions to family members of a client who can\'t feed himself. Which should the nurse recommend?',
                'answer' => 'C. Determine foods best handled by the client and feed these foods to him.',
                'explanation' => 'Tell the family to determine foods the client can chew and swallow and to prepare meals using these foods.',
                'options' => [
                    ['label' => 'a', 'text' => 'Keep the client on a soft food or liquid diet.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ask the physician to order TPN for the client.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Determine foods best handled by the client and feed these foods.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Have the physician order a gastrostomy tube.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An elderly client who underwent total hip replacement exhibits a red, painful area on the calf of the affected leg. What test validates the presence of a thromboembolism?',
                'answer' => 'D. Homans\'',
                'explanation' => 'A positive Homans\' sign, or pain in the calf elicited upon flexion of the ankle with the leg straight, indicates the presence of a thrombus.',
                'options' => [
                    ['label' => 'a', 'text' => 'Rhomberg', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Phalen\'s', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Rinne', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Homans\'', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 55-year-old black male is found to have a blood pressure of 150/90 mm Hg during a health screening. What should the nurse do?',
                'answer' => 'C. Recommend he have his blood pressure rechecked within 2 months.',
                'explanation' => 'While hypertension is more prevalent in blacks, 150/90 isn\'t normal. He should have his BP rechecked within 2 months.',
                'options' => [
                    ['label' => 'a', 'text' => 'Consider this a normal finding for his age and race.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Recommend recheck in 1 year.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Recommend recheck within 2 months.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Recommend he see his physician immediately.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client diagnosed with systemic lupus erythematosus comes to the ED with severe back pain. She reports first feeling pain after manually opening her garage door and that she takes prednisone daily. What adverse effect of long-term corticosteroid therapy is most likely responsible?',
                'answer' => 'B. Osteoporosis',
                'explanation' => 'Osteoporosis frequently causes compression fractures of the spine in clients on long-term corticosteroid therapy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hypertension', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Osteoporosis', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Muscle wasting', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Truncal obesity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A recent immigrant from Vietnam is diagnosed with pulmonary tuberculosis (TB). Which intervention is most important for the nurse to implement?',
                'answer' => 'C. Developing a list of people with whom the client has had contact.',
                'explanation' => 'To lessen the spread of TB, everyone who had contact with the client must undergo a chest X-ray and TB skin test.',
                'options' => [
                    ['label' => 'a', 'text' => 'Client teaching about the cause of TB', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Reviewing the risk factors for TB', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Developing a list of people with whom the client has had contact', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Client teaching about the importance of TB testing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A quadriplegic client is in spinal shock. What should the nurse expect?',
                'answer' => 'A. Absence of reflexes along with flaccid extremities',
                'explanation' => 'During the period immediately following a spinal cord injury, spinal shock occurs. All reflexes are absent and the extremities are flaccid.',
                'options' => [
                    ['label' => 'a', 'text' => 'Absence of reflexes along with flaccid extremities', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Positive Babinski\'s reflex along with spastic extremities', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hyperreflexia along with spastic extremities', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Spasticity of all four extremities', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client develops a pulmonary embolism after total knee surgery and must be converted from heparin to warfarin (Coumadin). What should the nurse tell the client?',
                'answer' => 'B. His prothrombin time (PT) and international normalized ratio (INR) will be periodically checked for dose adjustment.',
                'explanation' => 'The client\'s PT and INR should be periodically checked to make sure they\'re in the therapeutic range. Anticoagulant therapy prevents further clot formation but can\'t dissolve a clot.',
                'options' => [
                    ['label' => 'a', 'text' => 'Coumadin will continue to break up the clot over a period of weeks.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'His PT and INR will be periodically checked for dose adjustment.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Anticoagulant therapy usually lasts 4 to 6 weeks.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'He should take a vitamin supplement containing vitamin K.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is planning care for a client who suffered a stroke in the right hemisphere of his brain. What should the nurse do?',
                'answer' => 'C. Provide close supervision due to the client\'s impulsiveness and poor judgment.',
                'explanation' => 'The primary symptoms of a right-sided stroke are left-sided weakness, impulsiveness, and poor judgment. Aphasia is more common when the left hemisphere is damaged.',
                'options' => [
                    ['label' => 'a', 'text' => 'Anticipate the client will exhibit expressive or receptive aphasia.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Place the wheelchair on his left side when transferring.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Provide close supervision due to impulsiveness and poor judgment.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Support the right arm with a sling to prevent subluxation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for an L1-L2 paraplegic undergoing rehabilitation. Which of the following goals is appropriate?',
                'answer' => 'A. Establishing an intermittent catheterization routine every 4 hours',
                'explanation' => 'The L1-L2 paraplegic will demonstrate flaccid paralysis. An intermittent catheterization routine offers a way of manually draining the bladder, eliminating the need for an indwelling catheter.',
                'options' => [
                    ['label' => 'a', 'text' => 'Establishing an intermittent catheterization routine every 4 hours', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Managing spasticity with ROM exercises and medications', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Establishing an ambulation program using short leg braces', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Preventing autonomic dysreflexia by preventing bowel impactions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is giving home care instructions to a client who just had a cataract removed and an intraocular lens implanted. What should the nurse tell the client?',
                'answer' => 'A. Don\'t sleep on the operated side.',
                'explanation' => 'Postoperative cataract clients should avoid sleeping on the operated side as well as lifting heavy objects or straining, which could cause bleeding in the eye.',
                'options' => [
                    ['label' => 'a', 'text' => 'Don\'t sleep on the operated side.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Wear the eye shield continuously for 2 weeks.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Aspirin may be taken for mild pain.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Straining during bowel movements is allowed.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing home care to a client with failing vision due to macular degeneration. Which activity would help lessen the client\'s risk of falling?',
                'answer' => 'D. Installing handrails in hallways, in bathrooms, and on steps.',
                'explanation' => 'Handrails help guide the client and provide physical support to enhance stability. Close furniture arrangement provides dangerous obstacles.',
                'options' => [
                    ['label' => 'a', 'text' => 'Arranging furniture close together for guidance and support', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encouraging a medical ID bracelet describing the visual deficit', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Installing a flashing light for phone or doorbell', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Installing handrails in hallways, bathrooms, and on steps.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client underwent a retinal detachment repair. The physician orders: "Keep client in upright sitting position, with head over the bed table, until first dressing change." What should the nurse do?',
                'answer' => 'B. Follow the order because this position will help keep the retinal repair intact.',
                'explanation' => 'An air bubble is often injected into the eye to provide added pressure. Postoperative positioning depends on where the air bubble needs to apply pressure. This position should be maintained until the physician removes the dressing.',
                'options' => [
                    ['label' => 'a', 'text' => 'Call the physician; the order is in error and must be reviewed.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Follow the order; this position helps keep the retinal repair intact.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Instruct the client to do this while awake but sleep lying flat.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Assume she should change the dressing at bedtime then allow the client to lie flat.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements about external otitis is true?',
                'answer' => 'A. External otitis is characterized by pain when the pinna of the ear is pulled.',
                'explanation' => 'External otitis is an infection of the external ear. Pain can be elicited when the pinna is pulled.',
                'options' => [
                    ['label' => 'a', 'text' => 'External otitis is characterized by pain when the pinna is pulled.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'External otitis is usually accompanied by a high fever in children.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'External otitis is usually related to an upper respiratory infection.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'External otitis can be prevented by using cotton-tipped applicators.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During a senior citizen health screening, the nurse observes a 75-year-old female with a severely increased thoracic curve, or humpback. What is this condition called?',
                'answer' => 'B. Kyphosis',
                'explanation' => 'Kyphosis refers to an increased thoracic curvature of the spine. Lordosis is an increase in the lumbar curve. Scoliosis is a lateral deformity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Lordosis', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Kyphosis', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Scoliosis', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Genus varum', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 69-year-old client asks what the difference is between osteoarthritis (OA) and rheumatoid arthritis (RA). Which response is correct?',
                'answer' => 'A. OA is a noninflammatory joint disease. RA is characterized by inflamed, swollen joints.',
                'explanation' => 'OA is a degenerative arthritis with loss of cartilage on articular surfaces. RA is characterized by inflammation of synovial membranes.',
                'options' => [
                    ['label' => 'a', 'text' => 'OA is noninflammatory; RA is characterized by inflamed, swollen joints.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'OA and RA are very similar. OA affects smaller joints; RA affects weight-bearing joints.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'OA affects joints on both sides. RA is usually unilateral.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'OA is more common in women. RA is more common in men.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who underwent a total hip replacement. What should the nurse and other caregivers do to prevent dislocation of the new prosthesis?',
                'answer' => 'C. Prevent internal rotation of the affected leg.',
                'explanation' => 'External rotation and abduction of the hip help prevent dislocation. Internal rotation and adduction should be avoided.',
                'options' => [
                    ['label' => 'a', 'text' => 'Keep the affected leg in a position of adduction.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Use measures other than turning to prevent pressure ulcers.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Prevent internal rotation of the affected leg.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Keep the hip flexed by placing pillows under the knee.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who underwent a lumbar laminectomy 2 days ago. Which finding should the nurse consider abnormal?',
                'answer' => 'C. Urinary retention or incontinence',
                'explanation' => 'Urinary retention or incontinence may indicate cauda equina syndrome, which requires immediate surgery.',
                'options' => [
                    ['label' => 'a', 'text' => 'More back pain than the first postoperative day', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Paresthesia in the dermatomes near the wounds', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Urinary retention or incontinence', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Temperature of 99.2°F (37.3°C)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which symptoms indicate that a client probably has a sinus infection?',
                'answer' => 'D. Pain in the upper molars and tan or green drainage in the oropharynx',
                'explanation' => 'Pain in the molars occurs because the roots are close to the maxillary sinuses. Green drainage in the oropharynx indicates infection.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sore throat, fever, malaise, and no oropharyngeal drainage', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Enlarged tonsils, clear drainage, and dry hacking cough', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Productive cough, hoarseness, and shortness of breath', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Pain in upper molars and tan/green oropharyngeal drainage', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 72-year-old client seeks help for chronic constipation. Which aging-related factor contributes to this problem?',
                'answer' => 'B. Decreased abdominal strength',
                'explanation' => 'Decreased abdominal strength, muscle tone of the intestinal wall, and motility all contribute to chronic constipation in the elderly.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increased intestinal motility', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Decreased abdominal strength', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Increased intestinal bacteria', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Decreased production of hydrochloric acid', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What laboratory finding is the primary diagnostic indicator for pancreatitis?',
                'answer' => 'B. Elevated serum lipase',
                'explanation' => 'Elevation of serum lipase is the most reliable indicator of pancreatitis because this enzyme is produced solely by the pancreas.',
                'options' => [
                    ['label' => 'a', 'text' => 'Elevated BUN', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Elevated serum lipase', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Elevated AST', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Increased lactate dehydrogenase (LD)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is coordinating an immunization program. What information should be included about hepatitis B?',
                'answer' => 'D. Hepatitis B immunization should be given to neonates before they leave the hospital.',
                'explanation' => 'Immunization against hepatitis B is a series of 3 injections. Neonates receive the first dose before leaving the hospital.',
                'options' => [
                    ['label' => 'a', 'text' => 'Health care workers are at high risk due to airborne transmission.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Immunization involves a series of two injections given 6 months apart.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The hepatitis B virus can\'t exist outside the body for more than a few minutes.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hepatitis B immunization should be given to neonates before leaving the hospital.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client with newly diagnosed type 2 diabetes is admitted to the metabolic unit. Which goal should the nurse incorporate into the teaching plan?',
                'answer' => 'D. Exercise and a weight-reduction diet',
                'explanation' => 'Type 2 diabetes is often obesity-related; weight reduction may enhance normalization of blood sugar through diet and exercise.',
                'options' => [
                    ['label' => 'a', 'text' => 'Maintain blood glucose levels between 180 and 200 mg/dl', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Smoking reduction but not complete cessation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'An eye examination every 2 years until age 50', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Exercise and a weight-reduction diet', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Laboratory studies indicate a client\'s blood sugar level is 185 mg/dl, 2 hours after breakfast. Which test would yield the most conclusive diagnostic information about glucose utilization?',
                'answer' => 'C. A test of serum glycosylated hemoglobin (Hb A1c)',
                'explanation' => 'Hb A1c is the most reliable indicator of glucose utilization because it reflects blood sugar levels for the previous 3 months.',
                'options' => [
                    ['label' => 'a', 'text' => 'A fasting blood sugar', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A 6-hour glucose tolerance test', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A test of serum glycosylated hemoglobin (Hb A1c)', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'A test for urine ketones', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Every morning a client with type 1 diabetes receives 15 units of Humulin 70/30. What does this type of insulin contain?',
                'answer' => 'C. 70% NPH insulin and 30% regular insulin',
                'explanation' => 'Humulin 70/30 insulin is a combination of 70% NPH insulin and 30% regular insulin.',
                'options' => [
                    ['label' => 'a', 'text' => '70 units NPH and 30 units regular insulin', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '70 units regular and 30 units NPH insulin', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '70% NPH insulin and 30% regular insulin', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '70% regular insulin and 30% NPH insulin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a postthyroidectomy client at risk for hypocalcemia. What should the nurse do?',
                'answer' => 'D. Observe for muscle twitching and numbness or tingling of the lips, fingers, and toes.',
                'explanation' => 'Muscle twitching and numbness or tingling are signs of hyperirritability of the nervous system due to hypocalcemia (tetany).',
                'options' => [
                    ['label' => 'a', 'text' => 'Monitor lab values daily for elevated TSH.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Observe for neck swelling, tracheal deviation, and severe pain.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Evaluate the quality of the client\'s voice postoperatively.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Observe for muscle twitching and numbness/tingling of lips, fingers, toes.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'To verify the placement of a gastric feeding tube, the nurse should perform at least two tests. One test is instilling air and listening. What is another test method?',
                'answer' => 'A. Aspiration of gastric contents and testing for a pH less than 6.',
                'explanation' => 'Aspiration of gastric secretions with a pH less than 6.0 indicates stomach placement. A pH greater than 6.0 indicates intestinal placement.',
                'options' => [
                    ['label' => 'a', 'text' => 'Aspiration of gastric contents and testing for pH less than 6.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Instillation of 30 ml of water while listening with a stethoscope', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cessation of reflex gagging', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ensuring proper measurement of the tube before insertion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 25-year-old female has burning on urination and frequent, urgent voiding of small amounts. She is placed on trimethoprim-sulfamethoxazole (Bactrim). Another medication is prescribed to decrease pain and frequency. Which is the most likely?',
                'answer' => 'D. Phenazopyridine (Pyridium)',
                'explanation' => 'Phenazopyridine is specifically used for painful bladder infections to promote comfort due to its local anesthetic action on urinary mucosa.',
                'options' => [
                    ['label' => 'a', 'text' => 'Nitrofurantoin (Macrodantin)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ibuprofen (Motrin)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Acetaminophen with codeine', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Phenazopyridine (Pyridium)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A female client has just been diagnosed with condylomata acuminata (genital warts). What information is appropriate to tell this client?',
                'answer' => 'A. This condition puts her at a higher risk for cervical cancer; therefore, she should have a Pap test annually.',
                'explanation' => 'Women with condylomata acuminata are at risk for cancer of the cervix and vulva. Yearly Pap tests are important for early detection.',
                'options' => [
                    ['label' => 'a', 'text' => 'Higher risk for cervical cancer; should have a Pap test annually.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Metronidazole (Flagyl) will eradicate the problem within 7 to 10 days.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Transmission to partner will be eliminated if condoms are used every time.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'HPV cannot be transmitted during oral sex.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 35-year-old female client is requesting information about mammograms and breast cancer. She isn\'t at high risk. What should the nurse tell her?',
                'answer' => 'B. She should eat a low-fat diet to further decrease her risk of breast cancer.',
                'explanation' => 'A low-fat diet maintaining weight within 20% of recommended body weight has been found to decrease a woman\'s risk of breast cancer.',
                'options' => [
                    ['label' => 'a', 'text' => 'She should have had a baseline mammogram before age 30.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'She should eat a low-fat diet to further decrease her risk.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Perform BSEs during the first 5 days of each cycle.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Once yearly mammograms begin, BSEs are no longer necessary.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The ABCD method offers one way to assess skin lesions for possible skin cancer. What does the A stand for?',
                'answer' => 'B. Asymmetry',
                'explanation' => 'In the ABCD method: A = asymmetry, B = border irregularity, C = color variation, D = diameter.',
                'options' => [
                    ['label' => 'a', 'text' => 'Actinic', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Asymmetry', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Arcus', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Assessment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What should a male client over age 50 do to help ensure early identification of prostate cancer?',
                'answer' => 'A. Have a digital rectal examination and PSA test done yearly.',
                'explanation' => 'The incidence of prostate cancer increases after age 50. Digital rectal exam and PSA test are effective diagnostic measures that should be done yearly.',
                'options' => [
                    ['label' => 'a', 'text' => 'Digital rectal exam and PSA test done yearly.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Transrectal ultrasound every 5 years.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Monthly testicular self-exams, especially after age 50.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'CBC yearly including BUN and creatinine assessment.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client in a nursing home is diagnosed with Alzheimer\'s disease. He has difficulty with recent and remote memory, irritability, depression, restlessness, difficulty swallowing, and occasional incontinence. This is what stage?',
                'answer' => 'B. II',
                'explanation' => 'Stage II (out of III) is exhibited by these symptoms as well as communication difficulties, motor disturbances, forgetfulness, and psychosis.',
                'options' => [
                    ['label' => 'a', 'text' => 'I', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'II', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'III', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'IV', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A family member is caring for a client with Alzheimer\'s disease. Which is most likely to cause the caregiver depression and role strain?',
                'answer' => 'D. The caregiver feels unable to control the client and unable to cope with caregiving.',
                'explanation' => 'The caregiver who feels unable to control the client\'s behavior and unable to cope with the responsibility is at greatest risk for depression and role strain.',
                'options' => [
                    ['label' => 'a', 'text' => 'The caregiver had a close relationship with the client before diagnosis.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The caregiver has no formal support such as a visiting nurse.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The caregiver understands the full reality of the disease.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Feels unable to control the client and unable to cope with caregiving.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Clients diagnosed with a chronic illness exhibit a general pattern of adaptation consisting of three stages. What is the sequence?',
                'answer' => 'D. Disbelief, developing awareness, integration',
                'explanation' => 'Disbelief (denial/withdrawal) is first. Developing awareness (anger/resistance) is second. Integration (rational acceptance) is third.',
                'options' => [
                    ['label' => 'a', 'text' => 'Disbelief, integration, developing awareness', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Developing awareness, disbelief, integration', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Integration, disbelief, developing awareness', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Disbelief, developing awareness, integration', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The 1990 Americans with Disabilities Act (ADA) has increased employment and social independence for people with disabilities. What did this Act mandate?',
                'answer' => 'D. Discrimination against persons with disabilities, regarding employment or environmental accessibility, is illegal.',
                'explanation' => 'The ADA states that employers of more than 15 people cannot discriminate against a person with disabilities who can perform the same job with reasonable accommodation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Facilities receiving federal funds must be made accessible.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'All streets and sidewalks used by businesses must contain curb cuts.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Parking lots must use the disability symbol.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Discrimination against persons with disabilities is illegal.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client is hospitalized with a possible electrolyte imbalance. The client is disoriented, weak, has an irregular pulse, and takes hydrochlorothiazide. The client most likely suffers from:',
                'answer' => 'D. hypokalemia.',
                'explanation' => 'Symptoms of hypokalemia include GI, cardiac, renal, respiratory, and neurologic disturbances. Potassium-wasting diuretics without replacement therapy are a primary cause.',
                'options' => [
                    ['label' => 'a', 'text' => 'hypernatremia.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'hyponatremia.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'hyperkalemia.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'hypokalemia.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An elderly client asks the nurse how to treat chronic constipation. What is the best recommendation?',
                'answer' => 'B. Take a stool softener, such as docusate sodium (Colace), daily.',
                'explanation' => 'Stool softeners taken daily promote absorption of liquid into the stool without developing dependence, unlike laxatives and enemas.',
                'options' => [
                    ['label' => 'a', 'text' => 'Take a mild laxative such as magnesium citrate when necessary.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Take a stool softener such as docusate sodium (Colace) daily.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Administer a tap water enema weekly.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Administer a phospho-soda enema when necessary.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing postoperative care for a client receiving morphine through a PCA pump. Which finding indicates adequate pain relief?',
                'answer' => 'C. Pain rating of 2 or 3 on a scale of 0 to 10',
                'explanation' => 'A rating of 2 or 3 on a scale of 0 to 10 is considered mild pain, which is expected after abdominal surgery.',
                'options' => [
                    ['label' => 'a', 'text' => 'Awakening several times during the night to redose', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Respiratory rate of 10 breaths/minute', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Pain rating of 2 or 3 on a scale of 0 to 10', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Complaint of itching as an adverse effect', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A peripherally placed needle for intermittent infusion of antibiotics is a potential site for infection. When assessing the infusion site, what signs should the nurse look for?',
                'answer' => 'D. Redness and drainage around the needle insertion site.',
                'explanation' => 'Redness and drainage around the needle insertion site are cardinal signs of infection. Puffiness indicates infiltration. A red line indicates phlebitis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Puffiness below the tip and absence of blood return.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A painful red line running down the arm along the vein.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A tender lump within the vein near the needle tip.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Redness and drainage around the needle insertion site.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client who experienced a stroke with left-sided paralysis is learning to dress independently. What is the proper technique for upper extremity dressing?',
                'answer' => 'D. Placing the affected arm in the shirt before the unaffected arm.',
                'explanation' => 'By placing the affected arm in the shirt first, the unaffected arm is free to pull the shirt around and put the other sleeve on.',
                'options' => [
                    ['label' => 'a', 'text' => 'Buttoning the shirt first then flipping it on over the head', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Placing the unaffected arm in the shirt before the affected arm', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Requesting help because this is impossible to do independently', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Placing the affected arm in the shirt before the unaffected arm', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client taking aspirin for arthritis reports adverse effects. Which adverse effect indicates that a decrease in dose may be necessary?',
                'answer' => 'A. Tinnitus',
                'explanation' => 'Tinnitus is a sign of ototoxicity, which can occur when a client\'s aspirin dose is too high.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tinnitus', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Mild gastric irritation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Mild bleeding of the gums when brushing teeth', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Decrease in arthritic pain', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 64-year-old female fell and hit her head. On admission to the neurologic unit, she has a decreased level of consciousness. The physician orders: elevate HOB, keep head in neutral alignment, avoid sharp hip flexion. What is the best rationale?',
                'answer' => 'B. To avoid impeding venous outflow',
                'explanation' => 'Any activity or position that impedes venous outflow from the head may increase intracranial volume and possibly increase ICP.',
                'options' => [
                    ['label' => 'a', 'text' => 'To decrease cerebral arterial pressure', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To avoid impeding venous outflow', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'To prevent flexion contractures', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To prevent aspiration of stomach contents', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 58-year-old male is hospitalized for a wedge resection of the left lower lung lobe. A routine chest X-ray shows carcinoma. He is anxious and asks if he can smoke. Which statement by the nurse would be most therapeutic?',
                'answer' => 'C. "You\'re anxious about the surgery. Do you see smoking as helping?"',
                'explanation' => 'This acknowledges the client\'s feelings and encourages him to assess his behavior. Belittling or avoiding the issue aren\'t therapeutic.',
                'options' => [
                    ['label' => 'a', 'text' => '"Smoking is the reason you\'re here."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"The doctor left orders for you not to smoke."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"You\'re anxious about the surgery. Do you see smoking as helping?"', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Smoking is OK right now, but after surgery it\'s contraindicated."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A female client with heart failure is prescribed digoxin and furosemide. Two days later, she feels weak and frequently feels her heart "flutter." What action should the nurse take?',
                'answer' => 'C. Call the physician, report the symptoms, and request to draw a blood sample to determine the client\'s potassium level.',
                'explanation' => 'Furosemide is a potassium-wasting diuretic. Low potassium may cause weakness and palpitations.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tell the client to rest more often.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Tell the client to stop taking the digoxin and call the physician.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Call the physician, report symptoms, and request potassium level check.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Tell the client to avoid foods that contain caffeine.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A male client with a total hip replacement complains of severe pain in the surgical wound after ambulating. Which action should the nurse take?',
                'answer' => 'B. Assess the surgical site and affected extremity.',
                'explanation' => 'Worsening pain after total hip replacement may indicate dislocation of the prosthesis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assume he\'s anxious about discharge and administer pain medication.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Assess the surgical site and affected extremity.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Reassure the client that pain is from increased activity.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Suspect wound infection and monitor temperature and vital signs.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When should a nurse use surgical aseptic technique?',
                'answer' => 'B. When inserting an indwelling urinary catheter',
                'explanation' => 'Insertion of an indwelling urinary catheter is done using aseptic technique to prevent introduction of bacteria into the bladder.',
                'options' => [
                    ['label' => 'a', 'text' => 'When hand washing before a dressing change', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'When inserting an indwelling urinary catheter', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'When disposing of contaminated syringes', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'When performing suctioning of the oral cavity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'While packing a client\'s abdominal wound with sterile Iodoform gauze, the nurse drops some gauze onto the client\'s abdomen 2 inches away from the wound. What should the nurse do?',
                'answer' => 'D. Discard the gauze packing and repack the wound with new Iodoform gauze.',
                'explanation' => 'The sterile gauze became contaminated when dropped on the client\'s abdomen. It should be discarded and new gauze used.',
                'options' => [
                    ['label' => 'a', 'text' => 'Apply Betadine to that section and continue packing.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pick up the gauze and continue packing the wound.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Continue packing and irrigate the wound with Betadine.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Discard the gauze and repack with new Iodoform gauze.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is coordinating an exercise group for older adults. Which statement is appropriate?',
                'answer' => 'B. "If you have arthritis, exercise your affected joints to the point of discomfort."',
                'explanation' => 'Exercising arthritic joints allows clients to maintain as much mobility as possible.',
                'options' => [
                    ['label' => 'a', 'text' => '"If you\'re sore tomorrow, discontinue the program."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"If you have arthritis, exercise affected joints to the point of discomfort."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"Begin walking 2 miles every day as part of this program."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"If you\'re on BP medication, don\'t perform these exercises."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A complete blood count is commonly performed before surgery. What does this test seek to identify?',
                'answer' => 'C. Abnormally low hematocrit and hemoglobin levels',
                'explanation' => 'Low preoperative hematocrit and hemoglobin indicate the client may require a blood transfusion before surgery.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hepatic dysfunction indicated by decreased BUN and creatinine', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Low levels of urine constituents in the blood', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Abnormally low hematocrit and hemoglobin levels', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Electrolyte imbalance affecting coagulation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who just had surgery. What is the nurse\'s highest priority?',
                'answer' => 'B. Maintaining a patent airway',
                'explanation' => 'The priority is the client\'s airway, as demonstrated by the ABC principle: Airway, Breathing, Circulation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assessing for hemorrhage', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Maintaining a patent airway', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Managing the client\'s pain', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Assessing vital signs every 15 minutes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client receives fentanyl through an epidural catheter for postoperative pain. The nurse should observe for which common adverse effect?',
                'answer' => 'A. Pruritus',
                'explanation' => 'Pruritus is the most common adverse effect when fentanyl is administered through an epidural catheter.',
                'options' => [
                    ['label' => 'a', 'text' => 'Pruritus', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Incontinence', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tachycardia', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hypertension', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse provides fluid replacement for a client with burns on 35% of his body. After 12 hours, BP is 85/60, pulse 124, urine output 25 ml/hour. What orders should the nurse expect?',
                'answer' => 'B. Increase the I.V. rate, and continue to reassess vital signs and urine output hourly.',
                'explanation' => 'Hypovolemia calls for increased fluid replacement therapy to maintain vital organ perfusion.',
                'options' => [
                    ['label' => 'a', 'text' => 'Maintain I.V. fluids at present rate and reassess hourly.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Increase the I.V. rate and reassess vital signs and urine output hourly.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Decrease the I.V. rate and reassess hourly.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Administer a vasoconstrictor and reassess hourly.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is to undergo a hysterectomy without oophorectomy. Which comment would best indicate informed consent?',
                'answer' => 'C. "The physician is going to remove my uterus and told me about the risk of hemorrhage."',
                'explanation' => 'The client can repeat what the physician told her, indicating sufficient understanding of the procedure and associated risks.',
                'options' => [
                    ['label' => 'a', 'text' => '"I know I\'ll be fine because the surgeon has done this hundreds of times."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I know I\'ll have pain after the surgery."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"The physician is removing my uterus and told me about the risk of hemorrhage."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Since they\'re not taking my ovaries, I\'ll still be able to have children."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which client is at the greatest risk for aspiration?',
                'answer' => 'A. A stroke client with dysarthria',
                'explanation' => 'The muscles paralyzed in dysarthria are the same ones used for swallowing, increasing the risk of aspiration.',
                'options' => [
                    ['label' => 'a', 'text' => 'A stroke client with dysarthria', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'An ambulatory client with Alzheimer\'s disease', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A 92-year-old client who needs help with ADLs', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A client with severe, deforming rheumatoid arthritis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Several conditions may cause sexual dysfunction in men. Which condition is one of the most common causes?',
                'answer' => 'C. Diabetes mellitus',
                'explanation' => 'Diabetes mellitus is one of the most common causes due to its deleterious effects on blood vessels.',
                'options' => [
                    ['label' => 'a', 'text' => 'Coronary artery disease', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Peptic ulcer disease', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Diabetes mellitus', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Osteoarthritis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Hospice care is primarily geared toward which population?',
                'answer' => 'C. Clients in the terminal stage of an illness',
                'explanation' => 'Hospice offers services and resources for clients and their families when the client is in the terminal stage of an illness.',
                'options' => [
                    ['label' => 'a', 'text' => 'Clients with chronic conditions', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Clients going home to recover after surgery', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Clients in the terminal stage of an illness', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Families recovering from a tragedy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A paraplegic client says: "I hate what this injury has done to my life, but I have to go on and make a new life for myself." This indicates what psychological stage?',
                'answer' => 'D. Acceptance',
                'explanation' => 'The willingness to make a new life indicates the client has passed through denial, anger, and guilt and is ready to accept and adapt.',
                'options' => [
                    ['label' => 'a', 'text' => 'Denial', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Anger', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Guilt', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Acceptance', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Clients taking certain drugs should be cautioned against using them with alcohol. What are some of these drugs?',
                'answer' => 'A. Aspirin, antihistamines, and sedatives',
                'explanation' => 'Alcohol with antihistamines or sedatives potentiates the sedative effect. Aspirin with alcohol may cause GI bleeding.',
                'options' => [
                    ['label' => 'a', 'text' => 'Aspirin, antihistamines, and sedatives', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Penicillin-class antibiotics and decongestants', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Birth control pills and caffeine-based weight reduction drugs', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Histamine-2 receptor blockers and antacids', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client undergoing I.V. antibiotic therapy with gentamicin sulfate. Which intervention is most important?',
                'answer' => 'B. Obtain renal function tests, such as BUN and creatinine levels, throughout the course of therapy.',
                'explanation' => 'Gentamicin sulfate is toxic to the kidneys. Monitoring BUN and creatinine can identify nephrotoxicity before severe damage occurs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Infuse the medication quickly to minimize vein irritation.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Obtain renal function tests throughout therapy.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Assess for pulmonary and peripheral edema.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Obtain an order for an antiemetic for nausea.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During the assessment of a geriatric client, a nurse would expect which findings?',
                'answer' => 'A. Eye structure and visual acuity changes',
                'explanation' => 'Multiple structural changes occur in the eyes of aging clients. Vision is often diminished, particularly night vision.',
                'options' => [
                    ['label' => 'a', 'text' => 'Eye structure and visual acuity changes', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Facial hair decreasing in a female client', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Facial hair increasing in a male client', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Wounds healing more quickly', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The client is frustrated by urinary incontinence. Which measure should the nurse include in a bladder retraining program?',
                'answer' => 'D. Assessing present elimination patterns',
                'explanation' => 'Bladder retraining includes assessing the client\'s intake patterns, voiding patterns, and reasons for accidental voiding.',
                'options' => [
                    ['label' => 'a', 'text' => 'Establishing a predetermined fluid intake pattern', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encouraging the client to increase time between voidings', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Restricting fluid intake to reduce the need to void', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Assessing present elimination patterns', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which intervention has the highest priority when providing skin care to a bedridden client?',
                'answer' => 'B. Keeping the skin clean and dry without using harsh soaps',
                'explanation' => 'Keeping the skin clean is always the highest priority. The other measures are also important but only after the skin is cleaned.',
                'options' => [
                    ['label' => 'a', 'text' => 'Changing bed linens frequently for an incontinent client', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Keeping the skin clean and dry without harsh soaps', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Gently massaging the skin around pressure areas', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Rubbing moisturizing lotion over pressure areas', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with impaired gas exchange. Which outcome is most appropriate?',
                'answer' => 'D. The client has normal breath sounds in all lung fields.',
                'explanation' => 'If interventions are effective, breath sounds should return to normal. The client should be able to cough effectively and increase activity as tolerated.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client maintains a reduced cough effort to lessen fatigue.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The client restricts fluid intake to prevent overhydration.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The client reduces daily activities to a minimum.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The client has normal breath sounds in all lung fields.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is planning care for a client after a tracheostomy. One goal is to overcome verbal communication impairment. Which intervention should be included?',
                'answer' => 'B. Encourage the client\'s communication attempts by allowing him time to select or write words.',
                'explanation' => 'The nurse should allow ample time for the client to respond and use as many aids as possible to assist with communicating.',
                'options' => [
                    ['label' => 'a', 'text' => 'Make an effort to read the client\'s lips to foster communication.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encourage communication attempts; allow time to select or write words.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Answer questions for the client to reduce frustration.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Avoid using a tracheostomy plug because it blocks the airway.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which nutritional deficiency may delay wound healing?',
                'answer' => 'B. Lack of vitamin C',
                'explanation' => 'Vitamins C, B6, and B12 are necessary for collagen synthesis during wound healing.',
                'options' => [
                    ['label' => 'a', 'text' => 'Lack of thiamine', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Lack of vitamin C', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Lack of folate', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Lack of vitamin A', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse must assess a client\'s splinted extremity for neurovascular damage. What should she do?',
                'answer' => 'C. Compare capillary refill of both extremities, making sure it\'s the same bilaterally.',
                'explanation' => 'During a complete neurovascular check, extremities should be compared; capillary refill should be the same bilaterally.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ensure the splinted extremity feels cooler than unsplinted ones.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Move the client\'s fingers or toes to test movement.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Compare capillary refill of both extremities bilaterally.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Know that edema and pulse checks aren\'t part of neurovascular assessment.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is hospitalized with acute renal failure. The nurse should monitor closely for:',
                'answer' => 'B. drug toxicity.',
                'explanation' => 'Kidneys excrete medications, so the nurse should monitor closely for drug toxicity in acute renal failure.',
                'options' => [
                    ['label' => 'a', 'text' => 'enuresis.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'drug toxicity.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'lethargy.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'insomnia.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client sustains a C5 spinal cord injury resulting in quadriplegia. Several days later he complains of a severe throbbing headache. What should the nurse do next?',
                'answer' => 'A. Check the client\'s indwelling urinary catheter for kinks to ensure patency.',
                'explanation' => 'A severe throbbing headache is a symptom of autonomic dysreflexia above T6, usually brought on by bowel or bladder distention.',
                'options' => [
                    ['label' => 'a', 'text' => 'Check the urinary catheter for kinks to ensure patency.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Lower the head of the bed to improve perfusion.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Call the physician immediately for pain medication.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Reassure the client that headaches are normal after SCI.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse must return a rigid, comatose client back to bed from a reclining chair without removable arms. What is the best way?',
                'answer' => 'A. Use a mechanical lift.',
                'explanation' => 'A mechanical lift should be used to promote client safety and avoid staff injury when lifting a comatose client.',
                'options' => [
                    ['label' => 'a', 'text' => 'Use a mechanical lift.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Lift manually with assistance from other staff.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Use a transfer belt to lift and transfer to bed.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Use a plastic slider to move from chair to bed.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse provides care for a client with deep partial-thickness burns. What could cause a reduced hematocrit level?',
                'answer' => 'B. Volume overload with hemodilution',
                'explanation' => 'Reduced hematocrit is caused by hemodilution when the concentration of erythrocytes is lowered by volume overload.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hypoalbuminemia with hemoconcentration', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Volume overload with hemodilution', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Metabolic acidosis', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Lack of erythropoietin factor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse provides care for a client who experienced an extensive MI. The client exhibits denial stage behavior. What should the nurse do?',
                'answer' => 'B. Let the client know that the nurse is available to talk.',
                'explanation' => 'Letting the client know the nurse is available acknowledges feelings. Denial is a protective mechanism enabling the client to cope until ready for more effective behaviors.',
                'options' => [
                    ['label' => 'a', 'text' => 'Reinforce and support the client\'s denial.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Let the client know the nurse is available to talk.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Point out other MI clients who are doing well.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Explain that he needs to accept his diagnosis.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client underwent TURP 24 hours ago and is on continuous bladder irrigation. Which nursing intervention is appropriate?',
                'answer' => 'D. Use aseptic technique when irrigating the catheter.',
                'explanation' => 'If the catheter is blocked by blood clots, it may be irrigated per physician orders using sterile technique to reduce infection risk.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tell the client to urinate around the catheter to remove clots.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Restrict fluids to prevent bladder distention.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Prepare to remove the catheter.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Use aseptic technique when irrigating the catheter.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client with CAD has intermittent chest pain with exertion. The physician prescribes sublingual nitroglycerin. Which instruction should the nurse include?',
                'answer' => 'A. "Be careful after taking nitroglycerin because it may cause dizziness."',
                'explanation' => 'Nitroglycerin commonly causes orthostatic hypotension and dizziness. The client should rise slowly and lie down at the first sign of dizziness.',
                'options' => [
                    ['label' => 'a', 'text' => '"Be careful; it may cause dizziness."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"Replace your tablets every 6 months to ensure potency."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"A burning sensation indicates medication potency."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Take one tablet every 30 minutes until pain is relieved."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When should the client with type 2 diabetes take the oral antidiabetic agent glipizide?',
                'answer' => 'D. 30 minutes before breakfast',
                'explanation' => 'Glipizide should be taken 30 minutes before breakfast to minimize wide fluctuations in blood glucose levels.',
                'options' => [
                    ['label' => 'a', 'text' => 'With meals', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'After meals', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '30 minutes before bedtime', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '30 minutes before breakfast', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is giving dexamethasone by otic administration. The nurse should inform the client he may experience what adverse reaction?',
                'answer' => 'D. Stinging or burning sensations',
                'explanation' => 'Transient local stinging or burning sensations are a common adverse reaction to otic dexamethasone.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tinnitus', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Temporary hearing loss', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Dizziness', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Stinging or burning sensations', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client receives prednisone therapy. Concomitant use of which class could increase the risk of peptic ulcer disease?',
                'answer' => 'B. Nonsteroidal anti-inflammatory drugs (NSAIDs)',
                'explanation' => 'NSAIDs may increase the risk of peptic ulcer when administered with prednisone; they should be given 2 hours before or after prednisone.',
                'options' => [
                    ['label' => 'a', 'text' => 'Oral antidiabetic agents', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Nonsteroidal anti-inflammatory drugs (NSAIDs)', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Beta-adrenergic blockers', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Oral contraceptive agents', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When preparing to administer insulin, the nurse disinfects the site with alcohol. How long should the area be allowed to dry before injecting?',
                'answer' => 'C. 1 minute',
                'explanation' => 'Before administering an injection, the nurse should allow the disinfected area to dry for about 1 minute.',
                'options' => [
                    ['label' => 'a', 'text' => '10 seconds', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '30 seconds', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '1 minute', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '2 minutes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client asks if he can cut his large enteric-coated tablets in half. The nurse says no because dividing the medication will:',
                'answer' => 'A. alter the medication\'s absorption.',
                'explanation' => 'Dividing an enteric-coated tablet destroys the enteric barrier, allowing stomach secretions to act on the medication and alter its absorption.',
                'options' => [
                    ['label' => 'a', 'text' => 'alter the medication\'s absorption.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'make the medication less effective.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'cause severe adverse reactions.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'cause interactions with other medications.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse brings a client his prescribed antibiotic. The client says he usually takes a white tablet, not the yellow tablet in the cup. What should the nurse do?',
                'answer' => 'D. Recheck the medication name and strength.',
                'explanation' => 'Any time a client says the medication seems unusual, the nurse should recheck the medication name and strength.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tell the client it\'s probably from a different manufacturer.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Reassure the client it\'s the correct medication.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Withhold the medication and notify the physician.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Recheck the medication name and strength.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client with an acute MI experiences ventricular tachycardia and becomes unresponsive. After resuscitation, which nursing diagnosis is top priority?',
                'answer' => 'D. Anxiety related to the threat of death',
                'explanation' => 'Anxiety can adversely affect heart rate and rhythm by stimulating the autonomic nervous system. The threat of death is an immediate concern.',
                'options' => [
                    ['label' => 'a', 'text' => 'Impaired physical mobility related to bed rest', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Deficient knowledge related to emergency interventions', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Social isolation related to restricted family visits', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Anxiety related to the threat of death', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 57-year-old with type 1 diabetes and smoking history reports leg pain when walking. He is diagnosed with intermittent claudication. What instruction should the nurse provide?',
                'answer' => 'A. Practice meticulous foot care.',
                'explanation' => 'Peripheral vascular disease reduces oxygenation to the feet, making them susceptible to injury and poor healing; meticulous foot care is essential.',
                'options' => [
                    ['label' => 'a', 'text' => 'Practice meticulous foot care.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Consider cutting down on your smoking.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Reduce your exercise level.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'See the physician if symptoms bother you.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with ARDS. What is the most likely laboratory finding in the early stages?',
                'answer' => 'B. Decreased partial pressure of arterial oxygen (PaO2)',
                'explanation' => 'Decreased PaO2 indicates hypoxemia, which is a universal finding in ARDS.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increased carboxyhemoglobin', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Decreased PaO2', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Increased PaCO2', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Decreased bicarbonate (HCO3)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse provides care for a client with COPD. Administering high doses of oxygen may produce what result?',
                'answer' => 'B. Diminished respiratory drive',
                'explanation' => 'A client with COPD depends on hypoxia to regulate respirations. High oxygen levels will diminish the hypoxic respiratory drive, causing respirations to decrease or stop.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increased respiratory drive', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Diminished respiratory drive', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'A mismatch between ventilation and perfusion', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A profound decrease in PaCO2', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Right-sided heart failure may develop from a pulmonary embolus. What is a hallmark sign?',
                'answer' => 'B. P pulmonale',
                'explanation' => 'Elevated pulmonary pressures can lead to right-sided heart failure, causing increased right atrial volume and an altered P wave (P pulmonale).',
                'options' => [
                    ['label' => 'a', 'text' => 'A physiologic S2 split', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'P pulmonale', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Expiratory wheezing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Pericardial friction rub', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What signs and symptoms differentiate bacterial conjunctivitis from other types?',
                'answer' => 'C. Acute onset, moderate pain, and purulent discharge',
                'explanation' => 'Bacterial conjunctivitis has acute onset, moderate pain, preauricular adenopathy, and copious purulent discharge.',
                'options' => [
                    ['label' => 'a', 'text' => 'Subacute onset, severe pain, and preauricular adenopathy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Recurrent onset, no pain, and clear discharge', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Acute onset, moderate pain, and purulent discharge', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Acute onset, mild pain, and clear discharge', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What finding would lead the nurse to conclude that treatment for conjunctivitis wasn\'t effective?',
                'answer' => 'D. Both eyes have purulent discharge.',
                'explanation' => 'After effective treatment, eye pain should be relieved, preauricular adenopathy decreased, and purulent discharge resolved. Purulent discharge in both eyes indicates need for further therapy.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client\'s eye pain is relieved.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Preauricular adenopathy is decreased.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Purulent discharge is resolved.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Both eyes have purulent discharge.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which medication shouldn\'t be given via an endotracheal (ET) tube?',
                'answer' => 'B. Sodium bicarbonate',
                'explanation' => 'Sodium bicarbonate shouldn\'t be given via ET tube because it\'s prepared in a large volume and is alkaline. Atropine, epinephrine, and lidocaine are absorbed rapidly by the lungs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Atropine sulfate', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Sodium bicarbonate', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Epinephrine (Adrenalin)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Lidocaine hydrochloride (Xylocaine)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with dyspnea, dependent edema, hepatomegaly, crackles, and JVD. What condition should the nurse suspect?',
                'answer' => 'B. Heart failure',
                'explanation' => 'Heart failure causes decreased cardiac output and fluid buildup, causing dyspnea, dependent edema, hepatomegaly, crackles, and JVD.',
                'options' => [
                    ['label' => 'a', 'text' => 'Pulmonary embolism', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Heart failure', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Cardiac tamponade', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Tension pneumothorax', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client arrives in the ED with squeezing substernal pain radiating to the left shoulder and jaw, nausea, diaphoresis, and SOB. What should the nurse do?',
                'answer' => 'D. Administer oxygen, attach a cardiac monitor, take vital signs, and administer sublingual nitroglycerin.',
                'explanation' => 'Oxygen increases myocardial oxygen supply. Cardiac monitoring detects life-threatening arrhythmias. Ensure client isn\'t hypotensive before giving nitroglycerin.',
                'options' => [
                    ['label' => 'a', 'text' => 'Complete registration, perform ECG, gain IV access, take VS.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Alert cath team, give oxygen, attach monitor, notify physician.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Gain IV access, give NTG, alert cath team.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Administer O2, attach monitor, take VS, give SL NTG.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is the most appropriate nursing diagnosis for the client with acute pancreatitis?',
                'answer' => 'A. Deficient fluid volume',
                'explanation' => 'Clients with acute pancreatitis often experience deficient fluid volume from vomiting, hemorrhage, and plasma leaking into the peritoneal cavity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Deficient fluid volume', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Excess fluid volume', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Decreased cardiac output', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ineffective tissue perfusion (GI)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Peritoneal lavage is a diagnostic tool for abdominal injuries. Which is a contraindication?',
                'answer' => 'C. A distended bladder',
                'explanation' => 'A distended bladder is an absolute contraindication for peritoneal lavage. An indwelling urinary catheter should be inserted before the procedure.',
                'options' => [
                    ['label' => 'a', 'text' => 'An unconscious client', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A history of abdominal surgery', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A distended bladder', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'An allergy to radiopaque dye', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse instructs a client on diuretic therapy to eat foods high in potassium. Which food selection indicates need for further teaching?',
                'answer' => 'B. Honey',
                'explanation' => 'Honey has moderate iron but unappreciable amounts of potassium. Cheese, beans, and potatoes are good sources of potassium.',
                'options' => [
                    ['label' => 'a', 'text' => 'Potatoes', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Honey', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Beans', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Cheese', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What does a positive Chvostek\'s sign indicate?',
                'answer' => 'A. Hypocalcemia',
                'explanation' => 'Chvostek\'s sign is elicited by tapping over the facial nerve. Facial muscle twitching indicates hypocalcemia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hypocalcemia', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Hyponatremia', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hypokalemia', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hypermagnesemia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is about to teach a client how to perform tracheostomy care. What\'s the most important principle in client teaching?',
                'answer' => 'C. Determining the client\'s readiness to learn new information',
                'explanation' => 'Client readiness is critical to accepting and integrating new information. Without readiness, teaching will be ineffective.',
                'options' => [
                    ['label' => 'a', 'text' => 'Providing the most up-to-date information available', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Alleviating guilt associated with not knowing self-care', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Determining the client\'s readiness to learn', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Building on previous information', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which teaching method is most effective?',
                'answer' => 'D. A discussion and demonstration between the nurse and the client',
                'explanation' => 'Discussion and demonstration provide direct contact and the opportunity to ask questions, making it the most effective teaching method.',
                'options' => [
                    ['label' => 'a', 'text' => 'A list of instructions written at a sixth-grade level', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A short videotape with demonstrations', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'An audiotaped version of discharge instructions', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Discussion and demonstration between nurse and client', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 49-year-old client is diagnosed with hypercholesterolemia and is obese. Which factor would indicate an increased risk for CAD?',
                'answer' => 'A. A history of diabetes mellitus',
                'explanation' => 'Diabetes mellitus is a major risk factor for CAD. Elevated HDL levels aren\'t a risk factor.',
                'options' => [
                    ['label' => 'a', 'text' => 'A history of diabetes mellitus', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Elevated HDL levels', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A history of ischemic heart disease', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A history of alcoholism', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is planning care for a client with Meniere\'s disease. Which nursing diagnosis takes highest priority?',
                'answer' => 'D. Risk for injury related to vertigo',
                'explanation' => 'Vertigo causes a severe rotational whirling sensation that typically causes falls. Client safety is paramount.',
                'options' => [
                    ['label' => 'a', 'text' => 'Acute pain related to Meniere\'s disease', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Imbalanced nutrition related to nausea and vomiting', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Risk for deficient fluid volume related to vomiting', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Risk for injury related to vertigo', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Tetany results when pathogenic organisms are introduced into human tissue. Which bacterium causes tetany?',
                'answer' => 'B. Clostridium',
                'explanation' => 'Clostridium tetani inhabits intestinal tracts, enters the bloodstream, and travels to the CNS. It can survive in soil for years.',
                'options' => [
                    ['label' => 'a', 'text' => 'Pasteurella multocida', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Clostridium', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Enterobacter', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Streptococcus', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is moving a client in bed. What should the nurse do to ensure proper body mechanics?',
                'answer' => 'B. Stand with her feet apart.',
                'explanation' => 'The nurse should stand with feet apart to establish a wide base of support, flex knees, and slide rather than lift the client.',
                'options' => [
                    ['label' => 'a', 'text' => 'Straighten her knees and back.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Stand with her feet apart.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Lift the client to the proper position.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Stand several feet from the client.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which procedure or practice is associated with surgical asepsis?',
                'answer' => 'D. I.V. catheter insertion',
                'explanation' => 'Surgical asepsis is required when skin integrity is broken or a sterile body cavity is entered. IV catheter insertion disrupts skin integrity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hand washing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Nasogastric (NG) tube irrigation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Colostomy irrigation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'I.V. catheter insertion', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is transferring a client from the bed to a chair. What action should the nurse take during client transfer?',
                'answer' => 'A. Help the client dangle his legs.',
                'explanation' => 'After placing the client in high Fowler\'s and moving to the side of the bed, the nurse should help the client sit and dangle his legs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Help the client dangle his legs.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Position the head of the bed flat.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Stand behind the client.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Place the chair facing away from the bed.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is placed on a low-sodium diet. Which statement indicates the teaching plan has been effective?',
                'answer' => 'B. "I chose a baked potato with broiled chicken for dinner."',
                'explanation' => 'Potatoes and chicken are relatively low in sodium. Ham, sardines, and bouillon are extremely high in sodium.',
                'options' => [
                    ['label' => 'a', 'text' => '"I chose a ham and cheese sandwich with potato chips."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I chose a baked potato with broiled chicken for dinner."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"I chose a tossed salad with sardines and oil and vinegar."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I chose chicken bouillon soup."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When following standard precautions, the nurse should perform which measure?',
                'answer' => 'D. Change gloves after each client contact.',
                'explanation' => 'Gloves must be changed after each client contact. Used needles are placed in a puncture-resistant container; never recapped.',
                'options' => [
                    ['label' => 'a', 'text' => 'Recap needles after use.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Wear a gown when bathing a client.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Wear gloves when administering oral medication.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Change gloves after each client contact.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is performing wound care. Which practice violates surgical asepsis?',
                'answer' => 'C. Pouring solution onto a sterile field cloth',
                'explanation' => 'Pouring solution onto a sterile field cloth violates surgical asepsis because moisture can carry microorganisms to the sterile field via capillary action.',
                'options' => [
                    ['label' => 'a', 'text' => 'Holding sterile objects above the waist', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Considering a 1" edge around the sterile field as contaminated', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Pouring solution onto a sterile field cloth', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Opening the outermost flap of a sterile package away from the body', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse places a client in isolation. Isolation techniques attempt to break the chain of infection by interfering with:',
                'answer' => 'A. transmission mode.',
                'explanation' => 'Isolation techniques attempt to break the chain of infection by interfering with the transmission mode.',
                'options' => [
                    ['label' => 'a', 'text' => 'transmission mode.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'agent.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'susceptible host.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'portal of entry.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 55-year-old male is diagnosed with open-angle glaucoma. Pilocarpine 1% is prescribed. He doesn\'t understand the need for medication. Which nursing diagnosis is most appropriate?',
                'answer' => 'C. Deficient knowledge related to the disease',
                'explanation' => 'Deficient knowledge is used when an individual lacks the knowledge to manage a condition.',
                'options' => [
                    ['label' => 'a', 'text' => 'Noncompliance related to refusal to use eyedrops', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Anxiety related to a new health problem', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Deficient knowledge related to the disease', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Disturbed body image related to need for medication', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is demonstrating how to clean dentures. What should the nurse teach the client?',
                'answer' => 'B. Inspect the dentures for rough or sharp areas.',
                'explanation' => 'The client should inspect dentures for rough or sharp areas that could lacerate the gums and lead to infection.',
                'options' => [
                    ['label' => 'a', 'text' => 'Rinse dentures under hot running water.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Inspect the dentures for rough or sharp areas.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Clean dentures over the sink with the drain closed.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Scrub dentures with a cleaning agent and cold water.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is about to give a back rub to a client after a complete bed bath. How should the nurse proceed?',
                'answer' => 'B. Massage gently in areas directly over pressure points.',
                'explanation' => 'Vigorous massage could damage tissues; therefore, massage gently in areas directly over pressure points.',
                'options' => [
                    ['label' => 'a', 'text' => 'Help the client move to the middle of the bed.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Massage gently in areas directly over pressure points.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Pour a small amount of lotion on the center of the client\'s back.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Remove excess lotion by rubbing briskly with a towel.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client with a leg ulcer about wound healing. Which statement by the client indicates teaching has been effective?',
                'answer' => 'D. "I\'ll eat plenty of fruits and vegetables."',
                'explanation' => 'Adequate protein and vitamins are needed for tissue healing. The client should eat a high-protein diet with plenty of fruits and vegetables.',
                'options' => [
                    ['label' => 'a', 'text' => '"I\'ll limit my intake of protein."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I\'ll make sure the bandage is wrapped tightly."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"My foot should feel cold."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I\'ll eat plenty of fruits and vegetables."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse wants to help a client maintain healthy skin. Which nursing intervention will help achieve this goal?',
                'answer' => 'A. Keeping the client well-hydrated',
                'explanation' => 'Keeping the client well-hydrated helps prevent skin cracking and infection.',
                'options' => [
                    ['label' => 'a', 'text' => 'Keeping the client well-hydrated', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Avoiding bathing the client with mild soap', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Removing adhesive tape quickly from the skin', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Recommending tight-fitting clothes in hot weather', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with burns on his legs. Which intervention will help prevent contractures?',
                'answer' => 'A. Applying knee splints',
                'explanation' => 'Applying knee splints prevents leg contractures by holding the joints in a functional position.',
                'options' => [
                    ['label' => 'a', 'text' => 'Applying knee splints', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Elevating the foot of the bed', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hyperextending the client\'s palms', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Performing shoulder ROM exercises', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An obese client is admitted for abusing amphetamines to lose weight. Which nursing intervention is appropriate?',
                'answer' => 'D. Teaching the client alternative ways to lose weight',
                'explanation' => 'Teaching alternative weight loss methods is appropriate. The nurse should encourage expression of feelings, not suppression.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encouraging the client to suppress his feelings about obesity', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Reinforcing the client\'s concerns over physical appearance', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Using an abrupt, forceful manner to communicate', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Teaching the client alternative ways to lose weight', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client with allergies how to prevent anaphylaxis. Which recommendation is most appropriate?',
                'answer' => 'B. Wear medical identification.',
                'explanation' => 'If the client became unconscious or couldn\'t report allergies, medical identification could provide information that health care providers would need to avoid anaphylaxis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Dry mop all hardwood floors.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Wear medical identification.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Have carpeting installed in every room.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Advise family and friends not to visit during winter.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When assessing a geriatric client, which finding indicates a normal age-related change?',
                'answer' => 'C. Decreased reaction time',
                'explanation' => 'Decreased reaction time is a normal age-related change. Intelligence remains intact but the client may learn at a slower rate.',
                'options' => [
                    ['label' => 'a', 'text' => 'Reduced intelligence', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Electrolyte imbalances', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Decreased reaction time', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Increased vein elasticity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who had a stroke. Which nursing intervention promotes urinary continence?',
                'answer' => 'A. Encouraging intake of at least 2 qt (2 L) of fluid daily',
                'explanation' => 'Encouraging daily fluid intake of at least 2 qt helps fill the bladder, stimulating the urge to void and promoting bladder retraining.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encouraging intake of at least 2 qt of fluid daily', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Giving the client a glass of soda before bedtime', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Taking the client to the bathroom twice per day', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Consulting with a dietitian', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What should the nurse do to prevent postoperative thrombus formation in the legs?',
                'answer' => 'A. Encourage the client to dorsiflex and plantar flex the feet.',
                'explanation' => 'Dorsiflexion and plantar flexion of the feet promote venous return to the heart, reducing the risk of thrombus formation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encourage dorsiflexion and plantar flexion of the feet.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Instruct the client to turn side to side every hour.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Have the client use a trapeze bar to move in bed.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Keep the client flat and warm.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is scheduled for an appendectomy. The nurse must teach about incision splinting and leg exercises. When is the best time for teaching?',
                'answer' => 'D. Before the surgical procedure',
                'explanation' => 'Teaching is most effective when provided before surgery. After surgery the client may be drowsy from anesthesia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Upon admission to the PACU', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'When the client returns from the PACU', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'During the intraoperative period', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Before the surgical procedure', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is providing postoperative care for a client who has had spinal anesthesia. The nurse should place the client in which position?',
                'answer' => 'B. On the left side in Sims\' position',
                'explanation' => 'Sims\' position facilitates breathing and helps maintain a patent airway if the client vomits. The head should be kept flat to prevent spinal headaches.',
                'options' => [
                    ['label' => 'a', 'text' => 'On the right side with two pillows under the head', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'On the left side in Sims\' position', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Supine with a pillow for comfort', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Prone with no pillows', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client injured in a car accident is brought to the ED. Which finding indicates a head injury?',
                'answer' => 'B. Widening pulse pressure',
                'explanation' => 'As ICP increases following head injury, systolic BP rises. Widening pulse pressure occurs as the difference between systolic and diastolic BP increases.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tachycardia', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Widening pulse pressure', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Hypotension', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Rapid respiratory rate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with an acute head injury. Which nursing diagnosis has the highest priority?',
                'answer' => 'D. Ineffective airway clearance',
                'explanation' => 'Establishing a patent airway always takes priority. Without an open airway, interventions for other nursing diagnoses will be in vain.',
                'options' => [
                    ['label' => 'a', 'text' => 'Deficient fluid volume', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ineffective tissue perfusion: Cerebral', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Risk for infection', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ineffective airway clearance', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with an acute head injury. How should the nurse position the client?',
                'answer' => 'A. On his side, with the head of the bed elevated',
                'explanation' => 'Side-lying with HOB elevated reduces airway occlusion risk and aids secretion drainage. It may also reduce ICP.',
                'options' => [
                    ['label' => 'a', 'text' => 'On his side, with the head of the bed elevated', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Flat on his back, head turned to the side', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Prone, with knees sharply flexed', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Trendelenburg position', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with an acute head injury, now stable for rehabilitation. When transferring from bed to chair, what should the nurse do to ensure safety?',
                'answer' => 'C. Lock the brakes on the bed',
                'explanation' => 'Locking the wheels of the bed (and wheelchair) prevents sliding, thus preventing injuries during transfer.',
                'options' => [
                    ['label' => 'a', 'text' => 'Raise the side rails on both sides of the bed', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Position the chair approximately 2 ft from the bed', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Lock the brakes on the bed', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Place socks on the client\'s feet', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which nursing action takes priority when admitting a client with right lower lobe pneumonia?',
                'answer' => 'A. Elevating the head of the bed 45 to 90 degrees',
                'explanation' => 'Clients with pneumonia breathe easier in Fowler\'s or semi-Fowler\'s position because gravity facilitates diaphragmatic movement.',
                'options' => [
                    ['label' => 'a', 'text' => 'Elevating the head of the bed 45 to 90 degrees', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Auscultating the chest for adventitious sounds', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Obtaining a sputum specimen for culture', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Notifying the physician of the admission', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A male client who had a segmental left lung resection returns with a chest tube attached to water-seal drainage. Which sign indicates the system is working properly?',
                'answer' => 'C. The fluid level in the water-seal chamber fluctuates.',
                'explanation' => 'Fluctuation of fluid level (upward on inspiration, downward on exhalation) in the water-seal chamber indicates a patent tube.',
                'options' => [
                    ['label' => 'a', 'text' => 'Air is bubbling in the water-seal chamber.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The fluid level in the drainage chamber remains constant.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The fluid level in the water-seal chamber fluctuates.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'A pneumothorax is present.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a woman with phenylketonuria who wants to start a family. Which guideline should the nurse provide?',
                'answer' => 'A. Follow a low-phenylalanine diet before trying to conceive.',
                'explanation' => 'A woman with PKU should begin a low-phenylalanine diet before conception to reduce the risk of microcephaly, mental retardation, and low birth weight.',
                'options' => [
                    ['label' => 'a', 'text' => 'Follow a low-phenylalanine diet before trying to conceive.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'A low-phenylalanine diet is necessary only during the first trimester.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Begin a low-phenylalanine diet when pregnancy is confirmed.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Dietary restrictions won\'t be necessary.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client for signs of hypoxemia. Which should be interpreted as a late sign?',
                'answer' => 'C. Diaphoresis',
                'explanation' => 'Later, as the client works to obtain oxygen, the skin becomes diaphoretic and cool from vasoconstriction. Increased RR, HR, and agitation are early signs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increased respiratory rate', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Increased heart rate', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Diaphoresis', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Agitation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a 45-year-old male admitted with a retinal detachment in his left eye. What symptoms would the nurse expect?',
                'answer' => 'A. Flashing lights in the visual field',
                'explanation' => 'Flashing lights are a common symptom of retinal detachment. Clients may also report spots, floaters, or a curtain being pulled across the eye.',
                'options' => [
                    ['label' => 'a', 'text' => 'Flashing lights in the visual field', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Sudden eye pain', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Loss of color vision', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Colored halos around lights', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is planning care for a client with retinal detachment who has both eyes patched but is alert. What measure promotes safety?',
                'answer' => 'D. Placing the call bell within the client\'s reach and making sure he knows how to use it',
                'explanation' => 'To reduce the risk of injury and falls, the nurse should place the call bell within reach. Restraints are inappropriate for an alert client.',
                'options' => [
                    ['label' => 'a', 'text' => 'Applying a restraining vest to keep him from getting out of bed', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Orienting to the room so he can find the bathroom alone', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Lowering side rails so he can get out of bed more easily', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Placing call bell within reach and ensuring he knows how to use it', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse provides care for a client with a detached retina who has both eyes patched. When communicating, the nurse should:',
                'answer' => 'C. identify herself every time she enters the room.',
                'explanation' => 'Each time the nurse enters the room, she should identify herself. The use of touch can be comforting to a visually impaired client.',
                'options' => [
                    ['label' => 'a', 'text' => 'avoid touching the client because it may startle him.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'speak in a loud tone of voice so the client can hear.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'identify herself every time she enters the room.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'leave the room quietly so the client isn\'t disturbed.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client with a detached retina who underwent scleral buckling with gas injection into the vitreous. Which statement indicates understanding?',
                'answer' => 'B. "I\'ll lie facedown with my head turned to the left."',
                'explanation' => 'With gas injection, the client is positioned on the abdomen with head turned to the affected eye (left), so the gas floats up against the retina.',
                'options' => [
                    ['label' => 'a', 'text' => '"I should lie on my abdomen with my head turned to the right."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I\'ll lie facedown with my head turned to the left."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"I\'ll lie faceup with my head turned to the right."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I should lie on my back with my head turned to the left."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which client is most at risk for developing otosclerosis?',
                'answer' => 'D. A 24-year-old pregnant woman',
                'explanation' => 'Otosclerosis is more common in women, with onset in late adolescence or early twenties, and often begins during or after pregnancy.',
                'options' => [
                    ['label' => 'a', 'text' => 'A 54-year-old man', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A premenstrual girl', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A child with chronic otitis media', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A 24-year-old pregnant woman', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a 32-year-old client with otosclerosis. The nurse should be aware that the client\'s hearing loss:',
                'answer' => 'B. affects both ears.',
                'explanation' => 'The hearing loss associated with otosclerosis is bilateral, although one ear may show greater impairment. It develops slowly over time.',
                'options' => [
                    ['label' => 'a', 'text' => 'affects one ear only.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'affects both ears.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'occurred suddenly.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'is associated with ear pain.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with otosclerosis is scheduled for a stapedectomy. The client asks when her hearing will improve. Which response is most appropriate?',
                'answer' => 'D. "Your hearing may improve 3 to 6 weeks after surgery."',
                'explanation' => 'After stapedectomy, it can take up to 6 weeks for hearing to improve. Hearing may initially worsen due to swelling and fluid accumulation.',
                'options' => [
                    ['label' => 'a', 'text' => '"Hearing may not improve but tinnitus will resolve."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Hearing may be dramatically improved right after surgery."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"You may notice improved hearing within 1 to 2 weeks."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Hearing may improve 3 to 6 weeks after surgery."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who underwent stapedectomy. To prevent postoperative complications, the nurse should instruct the client to:',
                'answer' => 'A. sneeze with her mouth open.',
                'explanation' => 'If sneezing can\'t be avoided, sneeze with mouth open to prevent air pressure changes in the middle ear that can dislodge the prosthesis.',
                'options' => [
                    ['label' => 'a', 'text' => 'sneeze with her mouth open.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'blow her nose frequently.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'clean the operated ear with cotton-tipped applicators.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'resume bending and straining when ear pain subsides.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a male client diagnosed with gonorrhea. Which symptom most likely prompted him to seek medical attention?',
                'answer' => 'D. Foul-smelling discharge from his penis',
                'explanation' => 'Symptoms of gonorrhea in men include purulent, foul-smelling drainage from the penis and painful urination.',
                'options' => [
                    ['label' => 'a', 'text' => 'Rashes on his palms and soles', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cauliflower-like warts on his penis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Painful red papules on the shaft of his penis', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Foul-smelling discharge from his penis', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A male client with gonorrhea is receiving ceftriaxone and doxycycline. He asks why he\'s receiving two antibiotics. How should the nurse respond?',
                'answer' => 'C. "Many people infected with gonorrhea are infected with chlamydia as well."',
                'explanation' => 'Because many people with gonorrhea have a coexisting chlamydial infection, doxycycline or azithromycin is prescribed as well.',
                'options' => [
                    ['label' => 'a', 'text' => 'Many resistant strains require multiple antibiotics.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The combination reduces the risk of reinfection.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Many with gonorrhea are also infected with chlamydia.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'This combination eradicates infection faster.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A male client with gonorrhea asks how to reduce his risk of contracting another STD. The nurse should instruct the client to:',
                'answer' => 'B. wear a condom every time he has intercourse.',
                'explanation' => 'Wearing a condom during intercourse considerably reduces the risk of contracting STDs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ask all potential partners if they have an STD.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Wear a condom every time he has intercourse.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Consider intercourse safer if no visible lesions are present.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Limit sexual partners to fewer than five over his lifetime.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is planning care for a 52-year-old male experiencing an acute addisonian crisis. Which nursing diagnosis should receive the highest priority?',
                'answer' => 'B. Decreased cardiac output',
                'explanation' => 'Acute addisonian crisis causes glucocorticoid insufficiency, decreased cardiac output and vascular tone, leading to hypovolemia, tachycardia, hypotension, and possible shock.',
                'options' => [
                    ['label' => 'a', 'text' => 'Risk for infection', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Decreased cardiac output', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Impaired physical mobility', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Imbalanced nutrition: Less than body requirements', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client experiencing acute addisonian crisis. Which laboratory data would the nurse expect to find?',
                'answer' => 'A. Hyperkalemia',
                'explanation' => 'In adrenal insufficiency, hyperkalemia occurs due to reduced aldosterone secretion. BUN increases, hyponatremia occurs, and hypoglycemia is present.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hyperkalemia', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Reduced BUN', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hypernatremia', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hyperglycemia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nursing care for the client in addisonian crisis should include which intervention?',
                'answer' => 'D. Placing the client in a private room',
                'explanation' => 'A private room is easier to keep quiet, dimly lit, and temperature controlled. Visitors can be limited to reduce noise, promote rest, and decrease infection risk.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encouraging independence with ADLs', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Allowing ambulation as tolerated', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Offering extra blankets and raising the heat', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Placing the client in a private room', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client with Addison\'s disease about taking fludrocortisone and hydrocortisone at home. Which statement indicates understanding?',
                'answer' => 'C. "I\'ll take two-thirds of the dose when I wake up and one-third in the late afternoon."',
                'explanation' => 'Hydrocortisone should be administered to reflect the body\'s own secretion pattern: two-thirds in the morning and one-third in the late afternoon.',
                'options' => [
                    ['label' => 'a', 'text' => '"I\'ll take my hydrocortisone in the late afternoon before dinner."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I\'ll take all of my hydrocortisone in the morning."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Two-thirds when I wake up and one-third in the late afternoon."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"I\'ll take the entire dose at bedtime."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client with heart failure. To assess hepatojugular reflux, the nurse should:',
                'answer' => 'B. press the right upper abdomen.',
                'explanation' => 'Hepatojugular reflux is assessed with HOB at 45 degrees. The right upper abdomen (over the liver) is compressed for 30-40 seconds while observing the internal jugular vein.',
                'options' => [
                    ['label' => 'a', 'text' => 'elevate the client\'s head to 90 degrees.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'press the right upper abdomen.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'press the left upper abdomen.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'lie the client flat in bed.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is administering captopril to a client with heart failure. Which finding would prompt the nurse to withhold the next dose and notify the physician?',
                'answer' => 'D. Hyperkalemia',
                'explanation' => 'Hyperkalemia is an adverse effect of ACE inhibitors, which inhibit potassium excretion. If the client is hyperkalemic, notify the physician before administering.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hypertension', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Third (S3) heart sound', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Dyspnea and crackles', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hyperkalemia', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who complains of lower back pain. Which instructions should prevent back injury?',
                'answer' => 'D. Stand close to the object you\'re lifting.',
                'explanation' => 'Standing close to an object being lifted moves the center of gravity closer to the object, allowing the legs to bear the weight instead of the back.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bend over the object you\'re lifting.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Narrow the stance when lifting.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Push or pull an object using your arms.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Stand close to the object you\'re lifting.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with lower back pain scheduled for myelography using metrizamide. After the test, the nurse should place the client in which position?',
                'answer' => 'A. Head of the bed elevated 45 degrees',
                'explanation' => 'After myelogram with water-soluble dye, HOB is elevated to 45 degrees to slow upward dispersion of the dye.',
                'options' => [
                    ['label' => 'a', 'text' => 'Head of the bed elevated 45 degrees', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Prone', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Supine with feet raised', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Supine with head lower than trunk', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is planning care for a female client diagnosed with acute hepatitis A virus (HAV). What\'s the primary mode of transmission?',
                'answer' => 'A. Fecal contamination and oral ingestion',
                'explanation' => 'HAV is predominantly transmitted by ingestion of fecally contaminated food. Transmission is more likely with poor hygiene and crowded conditions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fecal contamination and oral ingestion', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Exposure to contaminated blood', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sexual activity with an infected partner', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Sharing a contaminated needle or syringe', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching family members of a client with HAV who were exposed and should receive immunoglobulin. The nurse should tell them that immunoglobulin:',
                'answer' => 'C. must be administered within 2 weeks of exposure.',
                'explanation' => 'If immunoglobulin is administered within 2 weeks of exposure, it usually prevents HAV. It provides passive immunity for 6-8 weeks only.',
                'options' => [
                    ['label' => 'a', 'text' => 'prevents hepatitis infection in all people.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'provides immunity for life.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'must be administered within 2 weeks of exposure.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'should be given even if anti-HAV antibodies are present.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client with acute hepatitis about to be discharged. Which activity guideline is most appropriate?',
                'answer' => 'B. Maintain bed rest except for trips to the bathroom.',
                'explanation' => 'During the acute phase of viral hepatitis, complete bed rest (with bathroom privileges) is necessary to reduce metabolic demands on the liver.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ambulate for increasing distances at least 3 times per day.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Maintain bed rest except for trips to the bathroom.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Perform active ROM exercises 3 times per day.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Perform mild housework as tolerated.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a 32-year-old admitted with pernicious anemia. Which set of findings should the nurse expect?',
                'answer' => 'B. Pallor, tachycardia, sore tongue',
                'explanation' => 'Pallor, tachycardia, and a sore tongue are characteristic findings in pernicious anemia. Other signs include anorexia, weight loss, and a smooth beefy red tongue.',
                'options' => [
                    ['label' => 'a', 'text' => 'Pallor, bradycardia, reduced pulse pressure', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pallor, tachycardia, sore tongue', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Sore tongue, dyspnea, weight gain', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Angina, double vision, anorexia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client with pernicious anemia who requires vitamin B12 replacement. Which statement indicates understanding?',
                'answer' => 'C. "I\'ll need an injection of vitamin B12 every month for life."',
                'explanation' => 'In pernicious anemia, intrinsic factor is lacking so oral B12 can\'t be absorbed. B12 must be given IM or deep SC: daily for 2 weeks, then weekly, then monthly for life.',
                'options' => [
                    ['label' => 'a', 'text' => '"I\'ll swallow one B12 pill every morning for 2 weeks."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I\'ll take a B12 pill once each month for life."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I\'ll need an injection of vitamin B12 every month for life."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"I\'ll need daily injections only until my blood count improves."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a 38-year-old client diagnosed with multiple sclerosis. Which symptoms would the nurse expect to find?',
                'answer' => 'A. Vision changes',
                'explanation' => 'Vision changes such as diplopia, nystagmus, and blurred vision are common in MS. Deep tendon reflexes may be increased, and muscles may be spastic.',
                'options' => [
                    ['label' => 'a', 'text' => 'Vision changes', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Absent deep tendon reflexes', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tremors at rest', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Flaccid muscles', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client with multiple sclerosis how to reduce fatigue. The nurse should tell the client to:',
                'answer' => 'B. rest in an air-conditioned room.',
                'explanation' => 'Lowering body temperature by resting in an air-conditioned room may relieve fatigue. Hot baths increase body temperature and worsen fatigue.',
                'options' => [
                    ['label' => 'a', 'text' => 'take a hot bath.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'rest in an air-conditioned room.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'increase the dose of muscle relaxants.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'avoid naps during the day.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with a fractured left femur. What signs indicate potential fat emboli?',
                'answer' => 'D. Cyanosis, decreased PaO2',
                'explanation' => 'Fat emboli can occur with long bone and pelvis fractures. Clinical manifestations include cyanosis, dyspnea, tachycardia, chest pain, tachypnea, and decreased PaO2.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increased PaO2, reduced sensation in left leg', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Left leg pain, dyspnea', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Bradycardia, skin bruises', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Cyanosis, decreased PaO2', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client with a fractured humerus in a long arm cast complains of arm pain unrelieved by analgesics 12 hours after cast application. Which action is most appropriate?',
                'answer' => 'A. Preparing the client for cast removal or bivalving of the cast',
                'explanation' => 'Pain distal to the fracture not relieved by analgesics is an early sign of compartment syndrome. Removing or bivalving the cast relieves pressure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Prepare for cast removal or bivalving of the cast.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Obtain an order for a different pain medication.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Encourage the client to wiggle and move his fingers.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Petal the edges of his cast.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a postoperative client. What intervention should prevent thrombophlebitis?',
                'answer' => 'B. Applying elastic stockings',
                'explanation' => 'Elastic stockings prevent thrombophlebitis by keeping pressure on muscles, promoting venous return. Legs shouldn\'t be massaged as it may dislodge clots.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encouraging coughing and deep-breathing exercises', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Applying elastic stockings', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Massaging legs gently', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Encouraging frequent turning', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is administering warfarin to a client with deep vein thrombophlebitis. Which lab value indicates warfarin is at therapeutic levels?',
                'answer' => 'B. Prothrombin time (PT) 1 to 2 times the control',
                'explanation' => 'Warfarin is at therapeutic levels when PT is 1-2 times the control. Higher values indicate increased bleeding risk; lower values indicate clot risk.',
                'options' => [
                    ['label' => 'a', 'text' => 'PTT 1 to 2 times the control', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'PT 1 to 2 times the control', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'INR of 3 to 4', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hematocrit of 32%', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with a C7 spinal cord injury who develops hypertension, bradycardia, and sweating. Which intervention should the nurse perform first?',
                'answer' => 'A. Palpating the client\'s bladder',
                'explanation' => 'These are signs of autonomic dysreflexia. A distended bladder is one of the most common causes. The nurse should palpate the bladder for fullness.',
                'options' => [
                    ['label' => 'a', 'text' => 'Palpating the client\'s bladder', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Lying the client flat in bed', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Covering the client with a blanket', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Performing a rectal examination', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client taking oral corticosteroids for severe chronic asthma. Which statement indicates understanding of the treatment plan?',
                'answer' => 'D. "I\'ll tell my other health care providers that I\'m taking a corticosteroid."',
                'explanation' => 'Other providers need to know because corticosteroids suppress inflammatory and immune responses. They should be taken with food and never stopped abruptly.',
                'options' => [
                    ['label' => 'a', 'text' => '"I should take corticosteroids on an empty stomach."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Corticosteroids help build up my immune system."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I can stop if I haven\'t had an attack for 1 week."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I\'ll tell my other providers that I\'m taking a corticosteroid."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing a client with Crohn\'s disease for a barium enema. What should the nurse do the day before the test?',
                'answer' => 'C. Encourage plenty of fluids.',
                'explanation' => 'Adequate fluid intake is necessary to avoid dehydration from bowel preparation and to prevent fecal impaction after the procedure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Serve the client his usual diet.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Order a high-fiber diet.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Encourage plenty of fluids.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Serve dairy products.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which client has the highest risk of ovarian cancer?',
                'answer' => 'B. 45-year-old woman who has never been pregnant',
                'explanation' => 'The incidence of ovarian cancer increases in women who have never been pregnant, are infertile, or have menstrual irregularities.',
                'options' => [
                    ['label' => 'a', 'text' => '30-year-old taking oral contraceptive pills', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '45-year-old who has never been pregnant', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '40-year-old with three children', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '36-year-old who had first child at age 22', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 64-year-old client in the ED has substernal chest pain and ECG evidence of myocardial ischemia. Which statement would indicate the client may be a candidate for thrombolytic therapy?',
                'answer' => 'B. "My chest pain started 3 hours ago."',
                'explanation' => 'Thrombolytic therapy should be given within 6 hours of chest pain onset. Pain for 2 days or 1 week is beyond the time limit.',
                'options' => [
                    ['label' => 'a', 'text' => '"I have had chest pain for 2 days."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"My chest pain started 3 hours ago."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"My chest pain stops when I take nitroglycerin."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I have had chest pain on and off all week."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who just underwent cardiac catheterization through a femoral access site. Which intervention should be included for the next 8 hours?',
                'answer' => 'A. Maintaining pressure over the femoral access site',
                'explanation' => 'Pressure is applied at the access site to control bleeding and allow a clot to form. The client is kept on flat bed rest with leg extended for up to 8 hours.',
                'options' => [
                    ['label' => 'a', 'text' => 'Maintaining pressure over the femoral access site', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Allowing the client to sit up in bed for meals', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Checking for yellow drainage', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Checking vital signs every 4 hours', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client about sublingual nitroglycerin. Which statement indicates understanding?',
                'answer' => 'C. "I\'ll keep the nitroglycerin in its original dark, airtight container."',
                'explanation' => 'To maintain potency, nitroglycerin should be kept in its original dark, airtight container. Tablets are placed under the tongue, not chewed or swallowed.',
                'options' => [
                    ['label' => 'a', 'text' => '"I must swallow the tablet whole without chewing."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I should take a tablet 45 minutes before strenuous activity."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I\'ll keep it in its original dark, airtight container."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"I\'ll take a tablet every 5 minutes until pain stops."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client with a long leg cast how to use crutches while descending a staircase. The nurse should tell the client to:',
                'answer' => 'B. advance the unaffected leg first.',
                'explanation' => 'To walk down stairs, body weight is transferred to the unaffected leg first, then both crutches are advanced to the stair below.',
                'options' => [
                    ['label' => 'a', 'text' => 'advance both legs first.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'advance the unaffected leg first.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'advance the affected leg first.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'advance both crutches first.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a 74-year-old with chronic open-angle glaucoma. After the nurse administers pilocarpine, the client reports blurred vision. Which nursing action is most appropriate?',
                'answer' => 'D. Explaining that this is an expected adverse effect',
                'explanation' => 'Pilocarpine constricts the pupil. Blurred vision lasting 1-2 hours after instilling eyedrops is an expected adverse effect.',
                'options' => [
                    ['label' => 'a', 'text' => 'Holding the next dose and notifying the physician', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Treating the client for an allergic reaction', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Suggesting that the client put on his glasses', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Explaining that this is an expected adverse effect', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with glaucoma who has gradually lost his eyesight. When assisting with ambulation, the nurse should walk:',
                'answer' => 'A. slightly in front of the client offering an elbow for the client to hold.',
                'explanation' => 'In the sighted-guide technique, the nurse walks slightly ahead of the blind client and offers an elbow for the client to lightly grasp.',
                'options' => [
                    ['label' => 'a', 'text' => 'Slightly in front, offering an elbow for the client to hold.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Slightly in front, grasping the client\'s elbow.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Next to the client, offering an elbow to hold.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Next to the client, grasping the client\'s elbow.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client diagnosed with appendicitis. Which signs or symptoms should the nurse expect?',
                'answer' => 'B. Rebound tenderness, McBurney\'s sign, low-grade fever',
                'explanation' => 'Rebound tenderness, McBurney\'s sign (pain midway between umbilicus and right iliac crest), and low-grade fever are all signs of appendicitis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Rigid abdomen, Levine\'s sign, pain relief leaning forward', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Rebound tenderness, McBurney\'s sign, low-grade fever', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'RLQ pain, Chvostek\'s sign, muscle guarding', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Periumbilical pain, Trousseau\'s sign, pain relief with pressure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing pain in a client with appendicitis. Which initial statement or question will be most effective?',
                'answer' => 'A. "Tell me how you feel."',
                'explanation' => 'Asking the client to describe what he\'s feeling is an open-ended question allowing for the widest range of responses.',
                'options' => [
                    ['label' => 'a', 'text' => '"Tell me how you feel."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"Point to where you\'re feeling pain."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Does your pain medication relieve your pain?"', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Coughing makes your pain worse, doesn\'t it?"', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing preoperative care to a client scheduled for an appendectomy. Which statement regarding pain control is most appropriate?',
                'answer' => 'C. "Take your pain medication before your pain becomes intense."',
                'explanation' => 'When an analgesic is taken before pain becomes severe, less medication is required to control pain, minimizing adverse effects.',
                'options' => [
                    ['label' => 'a', 'text' => '"You\'ll receive it on a schedule, no need to ask."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Take pain medication after walking so you won\'t feel dizzy."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Take pain medication before your pain becomes intense."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Use as little pain medication as possible to avoid addiction."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is admitting a client with tuberculosis who is coughing. To minimize transmission, which nursing measure is most appropriate?',
                'answer' => 'A. Wearing a high-efficiency particulate air (HEPA) mask when entering the client\'s room',
                'explanation' => 'Because TB is transmitted via airborne droplets, a HEPA mask is necessary. Gloves aren\'t needed unless touching contaminated items.',
                'options' => [
                    ['label' => 'a', 'text' => 'Wearing a HEPA mask when entering the room', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Wearing gloves and a mask when entering the room', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Restricting visitors until 2 weeks of medication', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Placing the client in a room with open windows', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with TB. The client\'s wife has a positive PPD but no active TB. What treatment would the nurse expect?',
                'answer' => 'B. Isoniazid (INH) for six months',
                'explanation' => 'Prophylactic therapy with isoniazid once daily for 6 months is recommended to prevent active disease in those with positive PPD but no active TB.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bacille Calmette-Guerin vaccine', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Isoniazid (INH) for six months', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Yearly skin testing until negative', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'At least three drugs for 18 months', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse discovers a client on four TB medications isn\'t taking all of them. What is appropriate for the nurse to say?',
                'answer' => 'D. "Taking many medications can be difficult. Tell me about the difficulties you\'re having."',
                'explanation' => 'Acknowledging that a multidrug regimen can be difficult conveys empathy and promotes active participation.',
                'options' => [
                    ['label' => 'a', 'text' => '"Don\'t you realize resistance can develop?"', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"You need to take them as instructed. Do you need supervision?"', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Why aren\'t you taking your medications? Don\'t you want to get better?"', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Taking many medications can be difficult. Tell me about your difficulties."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is performing a dressing change for a client with a red, granulating foot ulcer. Which action is part of this procedure?',
                'answer' => 'A. Cleaning the wound with normal saline solution',
                'explanation' => 'A red, granulating foot ulcer is healing well and should be cleaned with normal saline or nontoxic wound cleaner with minimal force to protect granulation tissue.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cleaning the wound with normal saline solution', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Fully cleaning the ulcer vigorously', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Applying a dry gauze dressing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Performing wet-to-dry dressing changes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with diabetes mellitus. When teaching foot care, which instruction should the nurse provide?',
                'answer' => 'C. Avoid hot-water bottles and heating pads.',
                'explanation' => 'Clients with diabetes may have neuropathy and can\'t feel temperature changes. Hot-water bottles and heating pads can cause burns.',
                'options' => [
                    ['label' => 'a', 'text' => 'Examine feet once per week for redness and blisters.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Apply lotion to dry feet, especially between the toes.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Avoid hot-water bottles and heating pads.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Dry feet vigorously after each bath.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client with hyperthyroidism. What findings should the nurse expect?',
                'answer' => 'B. Weight loss, nervousness, tachycardia',
                'explanation' => 'Weight loss, nervousness, and tachycardia are signs of hyperthyroidism. Other signs include exophthalmos, diaphoresis, and diarrhea.',
                'options' => [
                    ['label' => 'a', 'text' => 'Weight gain, constipation, lethargy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Weight loss, nervousness, tachycardia', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Exophthalmos, diarrhea, cold intolerance', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Diaphoresis, fever, decreased sweating', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client after a thyroidectomy. The assessment reveals muscle twitching and tingling, along with numbness in fingers, toes, and mouth. The nurse should suspect what complication?',
                'answer' => 'A. Tetany',
                'explanation' => 'Tetany may result if parathyroid glands are excised or damaged during thyroid surgery, causing hypocalcemia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tetany', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Hemorrhage', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Thyroid storm', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Laryngeal nerve damage', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with cholecystitis receiving 1,000 ml of I.V. fluids infused over 12 hours. The set delivers 15 gtt/ml. What should the drip rate be?',
                'answer' => 'B. 21 gtt/minute',
                'explanation' => 'Flow rate = (total volume)/(infusion time in minutes) x (drop factor). (1000 ml)/(720 min) x (15 gtt/ml) = 20.8 = 21 gtt/minute.',
                'options' => [
                    ['label' => 'a', 'text' => '15 gtt/minute', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '21 gtt/minute', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '67 gtt/minute', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '84 gtt/minute', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with cholelithiasis. Which sign indicates obstructive jaundice?',
                'answer' => 'C. Clay-colored stools',
                'explanation' => 'When a stone obstructs the common bile duct, bile flow to the duodenum is blocked. Lack of bile pigments results in clay-colored stools.',
                'options' => [
                    ['label' => 'a', 'text' => 'Straw-colored urine', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Reduced hematocrit', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Clay-colored stools', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Elevated urobilinogen in urine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client receiving spironolactone to treat hypertension. Which instruction should the nurse give?',
                'answer' => 'D. Avoid salt substitutes.',
                'explanation' => 'Spironolactone is a potassium-sparing diuretic. Salt substitutes have high potassium content and should be avoided.',
                'options' => [
                    ['label' => 'a', 'text' => 'Choose foods high in potassium.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Take potassium supplements each day.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Discontinue sodium restrictions.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Avoid salt substitutes.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client undergoing a cystoscopy to diagnose bladder cancer. Following the test, which signs should alert the nurse to a potential complication?',
                'answer' => 'A. Chills and tachycardia',
                'explanation' => 'Chills and tachycardia may indicate bladder infection and should be reported immediately.',
                'options' => [
                    ['label' => 'a', 'text' => 'Chills and tachycardia', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Urinary frequency and burning on urination', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Dizziness and fainting', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Pink-tinged urine and bladder spasms', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with bladder cancer undergoes a total cystectomy and ileal conduit. Postoperatively, the nurse notes mucus in the urine. Which intervention is most appropriate?',
                'answer' => 'D. Explaining to the client that this is normal after this type of surgery',
                'explanation' => 'In an ileal conduit, the resected ileum is irritated by urine and secretes mucus. This is normal and not a sign of infection.',
                'options' => [
                    ['label' => 'a', 'text' => 'Informing the physician of a UTI', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Obtaining a urine specimen for culture', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Monitoring for other signs of infection', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Explaining that mucus is normal after this surgery', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client with hyperthyroidism is started on propylthiouracil. When should the nurse expect noticeable improvement?',
                'answer' => 'C. In 2 to 4 weeks',
                'explanation' => 'Propylthiouracil is slow-acting, taking 2 to 4 weeks to produce noticeable improvement.',
                'options' => [
                    ['label' => 'a', 'text' => 'In 24 to 48 hours', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'In 6 to 7 days', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'In 2 to 4 weeks', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'In 6 months', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 78-year-old male has been newly diagnosed with hypothyroidism. He lives independently. What would be the best advice the nurse could give?',
                'answer' => 'D. "Increase fiber and fluids in your diet."',
                'explanation' => 'Clients with hypothyroidism typically have constipation. A diet high in fiber and fluids can help prevent this.',
                'options' => [
                    ['label' => 'a', 'text' => '"Stop taking your self-prescribed daily aspirin."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Stop attending group activities."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Keep your apartment cooler than usual."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Increase fiber and fluids in your diet."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is performing an otoscopic exam on a client with ear pain. The nurse notes the tympanic membrane is bulging and red. This indicates:',
                'answer' => 'A. otitis media.',
                'explanation' => 'The tympanic membrane separates the external and middle ear and may appear red and bulging in a client with otitis media.',
                'options' => [
                    ['label' => 'a', 'text' => 'otitis media.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'otosclerosis.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Meniere\'s disease.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'external otitis.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is performing a cardiac assessment. Where should the nurse place the stethoscope to best auscultate the pulmonic valve?',
                'answer' => 'A. Second intercostal space, left of the sternum',
                'explanation' => 'The pulmonic area is best heard at the second intercostal space, just left of the sternum.',
                'options' => [
                    ['label' => 'a', 'text' => 'Second intercostal space, left of the sternum', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Second intercostal space, right of the sternum', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Fourth intercostal space, left of the sternum', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Fifth intercostal space, left midclavicular line', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A septic client with hypotension is receiving dopamine. There are 400 mg in 250 ml, infusing at 23 ml/hour, client weighs 79.5 kg. How many mcg/kg/min is the client receiving?',
                'answer' => 'A. 7.71 mcg/kg/min',
                'explanation' => '400 mg/250 ml = 1.6 mg/ml = 1,600 mcg/ml. Dose = 1,600 mcg/ml x 23 ml/hour / 79.5 kg / 60 min = 7.71 mcg/kg/min.',
                'options' => [
                    ['label' => 'a', 'text' => '7.71 mcg/kg/min', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '5.2 mcg/kg/min', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '10.3 mcg/kg/min', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '3.9 mcg/kg/min', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with DVT has heparin infusing at 1,500 units/hour. The concentration is 25,000 units/500 ml. How many ml of solution should the nurse document as intake for an 8-hour shift?',
                'answer' => 'C. 240 ml',
                'explanation' => '25,000 units/500 ml = 50 units/ml. 1,500 units/hour / 50 units/ml = 30 ml/hour. 30 ml/hour x 8 hours = 240 ml.',
                'options' => [
                    ['label' => 'a', 'text' => '120 ml', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '180 ml', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '240 ml', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '300 ml', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse suspects a client is in cardiac arrest. According to AHA guidelines, order the following actions in the correct sequence: 1. Activate EMS, 2. Assess responsiveness, 3. Call for defibrillator, 4. Provide two slow breaths, 5. Assess pulse, 6. Assess breathing.',
                'answer' => 'A. 2, 1, 3, 6, 4, 5',
                'explanation' => 'Sequence: Assess responsiveness, activate EMS, call for defibrillator, assess breathing, provide two breaths, assess pulse.',
                'options' => [
                    ['label' => 'a', 'text' => '2, 1, 3, 6, 4, 5', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '1, 2, 3, 4, 5, 6', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '2, 3, 1, 6, 4, 5', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '6, 5, 4, 3, 2, 1', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An adult with Hodgkin\'s disease weighing 143 lb is to receive vincristine 25 mcg/kg I.V. What is the correct dose in mcg?',
                'answer' => 'D. 1,625 mcg',
                'explanation' => '143 lb / 2.2 = 65 kg. 65 kg x 25 mcg = 1,625 mcg.',
                'options' => [
                    ['label' => 'a', 'text' => '1,250 mcg', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '1,450 mcg', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '1,575 mcg', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '1,625 mcg', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client receiving chemotherapy for breast cancer develops myelosuppression. Which instructions should the nurse include in discharge teaching? Select all that apply.',
                'answer' => 'A. Avoid people who have recently received attenuated vaccines.\nB. Avoid activities that may cause bleeding.\nC. Wash hands frequently.\nE. Avoid crowded places such as shopping malls.',
                'explanation' => 'Myelosuppression reduces RBCs, WBCs, and platelets. The client should avoid recent vaccine recipients, activities causing bleeding, crowded places, and wash hands frequently. Fresh fruits/vegetables should be avoided.',
                'options' => [
                    ['label' => 'a', 'text' => 'Avoid people who have recently received attenuated vaccines.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Avoid activities that may cause bleeding.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Wash hands frequently.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Increase intake of fresh fruits and vegetables.', 'is_correct' => 0],
                    ['label' => 'e', 'text' => 'Avoid crowded places such as shopping malls.', 'is_correct' => 1],
                    ['label' => 'f', 'text' => 'Treat a sore throat with OTC products.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is reviewing causes of GERD with a client. What area of the GI tract should the nurse identify as the cause of reduced pressure associated with GERD?',
                'answer' => 'A. Lower esophageal sphincter (LES)',
                'explanation' => 'Normally there is enough pressure around the LES to close it. Reflux occurs when LES pressure is deficient or when stomach pressure exceeds LES pressure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Lower esophageal sphincter (LES)', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Pyloric sphincter', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Upper esophageal sphincter', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ileocecal valve', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is being treated for hypothyroidism. The nurse knows thyroid replacement therapy has been inadequate when noting which findings? Select all that apply.',
                'answer' => 'A. Prolonged QT interval on ECG\nC. Low body temperature\nE. Bradycardia',
                'explanation' => 'In hypothyroidism, the body is in a hypometabolic state. Prolonged QT, bradycardia, and subnormal body temperature indicate inadequate therapy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Prolonged QT interval on ECG', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Tachycardia', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Low body temperature', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Nervousness', 'is_correct' => 0],
                    ['label' => 'e', 'text' => 'Bradycardia', 'is_correct' => 1],
                    ['label' => 'f', 'text' => 'Dry mouth', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is experiencing problems with balance, as well as fine and gross motor function. Which area of the brain is malfunctioning?',
                'answer' => 'A. Cerebellum',
                'explanation' => 'The cerebellum controls balance and fine and gross motor function.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cerebellum', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Cerebrum', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Brain stem', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hypothalamus', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with chronic renal failure. Lab results indicate hypocalcemia and hyperphosphatemia. The nurse should be alert for which? Select all that apply.',
                'answer' => 'A. Trousseau\'s sign\nB. Cardiac arrhythmias\nF. Fractures',
                'explanation' => 'Hypocalcemia causes nerve irritability and muscle spasms. Signs include Trousseau\'s sign, cardiac arrhythmias, and brittle bones leading to fractures.',
                'options' => [
                    ['label' => 'a', 'text' => 'Trousseau\'s sign', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Cardiac arrhythmias', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Constipation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Decreased clotting time', 'is_correct' => 0],
                    ['label' => 'e', 'text' => 'Drowsiness and lethargy', 'is_correct' => 0],
                    ['label' => 'f', 'text' => 'Fractures', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is performing a head and neck assessment. Identify the area to palpate to assess the occipital lymph nodes.',
                'answer' => 'A. Behind the ears',
                'explanation' => 'Using the pads of the fingers, the nurse bilaterally palpates the area behind the ears to assess the occipital lymph nodes.',
                'options' => [
                    ['label' => 'a', 'text' => 'Behind the ears', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Under the chin', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Along the sternocleidomastoid', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'In the supraclavicular area', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'After assessing a newly admitted 5-year-old child, the nurse makes the diagnosis of Parental role conflict related to child\'s hospitalization. Which defining characteristic would most suggest this diagnosis?',
                'answer' => 'C. Parents\' failure to use available support systems or agencies to assist in coping',
                'explanation' => 'Failure to use available support systems is a defining characteristic of Parental role conflict.',
                'options' => [
                    ['label' => 'a', 'text' => 'Supportive child-parent interaction', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Parents\' active participation in child\'s care', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Failure to use available support systems', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Evidence of adaptation to role changes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 8-year-old child is experiencing anxiety from separation from parents. The nursing diagnosis is Fear related to separation. Which intervention is most likely to help?',
                'answer' => 'D. Have the parents stay with the child and participate in his care.',
                'explanation' => 'Allowing parents to stay and participate can provide support to both the parents and the child.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ask parents not to visit until the child has adjusted.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ask the physician to explain why he needs to stay.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Explain that he must act like an adult.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Have the parents stay and participate in his care.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 13-year-old visits the school nurse with back pain, fatigue, and dyspnea. The nurse suspects scoliosis. The nurse should first:',
                'answer' => 'B. inspect the child for uneven shoulder height or uneven hip height.',
                'explanation' => 'Before deciding on any intervention, the school nurse should perform a basic assessment for scoliosis.',
                'options' => [
                    ['label' => 'a', 'text' => 'send the child home to recover.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'inspect for uneven shoulder or hip height.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'arrange for spinal X-rays as soon as possible.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'ask the parent to take him to a physician immediately.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a child who has just been immunized. When teaching about potential adverse effects, the nurse should instruct parents to immediately report:',
                'answer' => 'B. generalized urticaria.',
                'explanation' => 'Generalized urticaria can herald a life-threatening episode and medical assistance should be sought immediately.',
                'options' => [
                    ['label' => 'a', 'text' => 'pain at the injection site.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'generalized urticaria.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'mild temperature elevation.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'local swelling at the injection site.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a child with cystic fibrosis. The parents are having difficulty coping. Which action wouldn\'t be appropriate?',
                'answer' => 'B. Pointing out to the parents ways in which they might have done things differently',
                'explanation' => 'The nurse should avoid being critical. The nurse can help by assisting with financial, psychological, and social support.',
                'options' => [
                    ['label' => 'a', 'text' => 'Helping obtain necessary equipment and supplies', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pointing out ways they could have done things differently', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Providing referrals to community agencies', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Encouraging as normal a childhood as possible', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client in a motor vehicle accident with a chest tube. If the chest tube is accidentally removed, the nurse should immediately:',
                'answer' => 'C. cover the opening with petroleum gauze.',
                'explanation' => 'If a chest tube is accidentally removed, cover the insertion site with sterile petroleum gauze and observe for respiratory distress.',
                'options' => [
                    ['label' => 'a', 'text' => 'reintroduce the tube and attach to water seal.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'call the physician and obtain a chest tray.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'cover the opening with petroleum gauze.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'clean the wound and apply a gauze dressing.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing CPR to a child age 4. The nurse should:',
                'answer' => 'D. use the heel of one hand for sternal compressions.',
                'explanation' => 'For a child, use the heel of one hand and compress 1 to 1.5 inches. Deliver 20 breaths/minute.',
                'options' => [
                    ['label' => 'a', 'text' => 'compress with both hands at a depth of 1.5 to 2 inches.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'deliver 12 breaths/minute.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'perform only two-person CPR.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'use the heel of one hand for sternal compressions.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A mist tent creates a cool, moist environment for a child with an upper respiratory infection. The cool humidity helps the child breathe by:',
                'answer' => 'A. decreasing respiratory tract edema.',
                'explanation' => 'The mist tent decreases respiratory tract edema, which causes croup. It liquefies secretions rather than drying them.',
                'options' => [
                    ['label' => 'a', 'text' => 'decreasing respiratory tract edema.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'lowering anxiety.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'drying secretions.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'increasing fluid intake.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An otherwise healthy adolescent has meningitis and is receiving I.V. and oral fluids. The nurse should monitor fluid intake because fluid overload may cause:',
                'answer' => 'A. cerebral edema.',
                'explanation' => 'Because of meningeal inflammation, the client is vulnerable to cerebral edema and increased ICP from fluid overload.',
                'options' => [
                    ['label' => 'a', 'text' => 'cerebral edema.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'dehydration.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'heart failure.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'hypovolemic shock.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a 16-year-old female who isn\'t sexually active. She asks if she needs a Pap test. The nurse should reply:',
                'answer' => 'B. "No, you aren\'t sexually active."',
                'explanation' => 'A 16-year-old who isn\'t sexually active doesn\'t need a Pap test. Pap tests begin when sexually active or at age 18.',
                'options' => [
                    ['label' => 'a', 'text' => '"Yes, you should have a Pap test after the onset of menstruation."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"No, you aren\'t sexually active."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"Yes, you\'re 16 years old."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"No, you aren\'t 21 years old."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A teenage mother says her 1-year-old can\'t sit alone or roll over. An appropriate response by the nurse would be:',
                'answer' => 'B. "Let\'s see about further developmental testing."',
                'explanation' => 'At 12 months, a child should be sitting up and rolling over. This may indicate developmental problems requiring testing.',
                'options' => [
                    ['label' => 'a', 'text' => '"This is very abnormal, your child must be sick."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Let\'s see about further developmental testing."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"Don\'t worry, this is normal for her age."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Maybe you just haven\'t seen her do it."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An ED nurse suspects neglect in a 3-year-old boy admitted for failure to thrive. Signs of neglect would include:',
                'answer' => 'B. poor hygiene and weight loss.',
                'explanation' => 'Neglect can involve failure to provide food, shelter, health care, or hygiene. Slapping, kicking, and hitting are signs of physical abuse.',
                'options' => [
                    ['label' => 'a', 'text' => 'slapping, kicking, and punching others.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'poor hygiene and weight loss.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'loud crying and screaming.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'pulling hair and hitting.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 3-year-old boy develops a fever and rash and is diagnosed with rubella. His mother just gave birth. Which statement best indicates she understands the implications?',
                'answer' => 'D. "I\'ll call my neighbor who is 2 months pregnant and tell her not to have contact with my son."',
                'explanation' => 'Fetal defects can occur during the first trimester if a pregnant woman gets rubella.',
                'options' => [
                    ['label' => 'a', 'text' => '"I told my husband to give my son aspirin for his fever."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I\'ll ask the physician about giving the baby an immunization shot."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I don\'t have to worry because I\'ve had the measles."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I\'ll call my pregnant neighbor to avoid contact with my son."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing to give a 9-year-old a preoperative I.M. injection. Which size needle should the nurse use?',
                'answer' => 'A. 22G, 1 inch',
                'explanation' => 'For an average school-age child, a 22G, 1-inch needle is appropriate.',
                'options' => [
                    ['label' => 'a', 'text' => '22G, 1 inch', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '22G, 1.5 inches', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '20G, 1 inch', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '20G, 1.5 inches', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for an adolescent who underwent surgery for a perforated appendix. The main life-stage task for an adolescent is to:',
                'answer' => 'B. develop an identity and independence.',
                'explanation' => 'The adolescent strives for a sense of independence and identity. Conflicts are heightened, not resolved, during this time.',
                'options' => [
                    ['label' => 'a', 'text' => 'resolve conflict with parents.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'develop an identity and independence.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'develop trust.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'plan for the future.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What\'s the best advice for a nurse to give to the parents of a 2-year-old who frequently throws temper tantrums?',
                'answer' => 'C. Ignore the behavior when it happens.',
                'explanation' => 'Ignore tantrum behavior because attention can reinforce undesirable behavior. Only offer allowable and reasonable choices.',
                'options' => [
                    ['label' => 'a', 'text' => 'Move the toddler to a different setting.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Allow the toddler more choices.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ignore the behavior when it happens.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Give in to the toddler\'s demands.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A mother wants to begin toilet training her 22-month-old child. The most important factor regarding toilet training that the nurse should stress is:',
                'answer' => 'A. developmental readiness of the child.',
                'explanation' => 'If the child isn\'t developmentally ready, both child and parent will become frustrated.',
                'options' => [
                    ['label' => 'a', 'text' => 'developmental readiness of the child.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'consistency in approach.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'the mother\'s positive attitude.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'developmental level of the child\'s peers.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A mother complains that her 4-year-old son often lies. What\'s the nurse\'s best response?',
                'answer' => 'D. Acknowledge him by saying, "That\'s a pretend story."',
                'explanation' => 'Acknowledge the child\'s imagination while letting him know in a nice way that what he said isn\'t real. A 4-year-old isn\'t truly lying in the adult sense.',
                'options' => [
                    ['label' => 'a', 'text' => '"Let him know he\'ll be punished for lying."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Ask him why he isn\'t telling the truth."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"It\'s probably due to his vivid imagination."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Acknowledge him by saying, \'That\'s a pretend story.\'"', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A mother is playing with her infant who is sitting securely on the floor. She hides a toy behind her back and the infant looks for it. What age would the nurse estimate?',
                'answer' => 'D. 10 months',
                'explanation' => 'A 10-month-old can sit alone and understands object permanence, so would look for the hidden toy.',
                'options' => [
                    ['label' => 'a', 'text' => '6 months', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '4 months', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '8 months', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '10 months', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing whether a client has received all recommended immunizations. Which should he have received between ages 4 and 6?',
                'answer' => 'D. DPT, MMR, and oral poliovirus (OPV)',
                'explanation' => 'Between ages 4 and 6, the child should receive DPT, MMR, and OPV boosters.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hepatitis A', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'MMR only', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Haemophilus influenzae B', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'DPT, MMR, and OPV', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The mother of a 4-year-old says her child is a poor eater. What\'s the nurse\'s best recommendation?',
                'answer' => 'A. Allow the child to feed herself.',
                'explanation' => 'The best recommendation is to allow the child to feed herself because the preschool period is the stage of initiative.',
                'options' => [
                    ['label' => 'a', 'text' => 'Allow the child to feed herself.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Use specially designed dishes with cartoon characters.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Only serve the child\'s favorite foods.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Allow the child to eat at a small table by herself.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a mother about childhood immunizations. Live virus vaccines shouldn\'t be administered to children with:',
                'answer' => 'B. leukemia.',
                'explanation' => 'Leukemia causes immunosuppression, so inactivated rather than live viruses should be administered.',
                'options' => [
                    ['label' => 'a', 'text' => 'diabetes.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'leukemia.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'asthma.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'cystic fibrosis.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 7-year-old boy is hospitalized with cystic fibrosis. To help manage secretions and avoid respiratory distress, the nurse should:',
                'answer' => 'A. perform chest physiotherapy every 4 hours.',
                'explanation' => 'Chest physiotherapy aids in loosening secretions in the entire respiratory tract.',
                'options' => [
                    ['label' => 'a', 'text' => 'perform chest physiotherapy every 4 hours.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'give pancreatic enzymes as ordered.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'place in oxygen tent with continuous O2.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'serve a high-calorie diet.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a 5-year-old with a fractured femur. The nursing diagnosis is Imbalanced nutrition related to impaired mobility. Which is most likely?',
                'answer' => 'D. Increased carbohydrate need',
                'explanation' => 'Carbohydrate need increases because healing and repair of tissue requires more carbohydrates.',
                'options' => [
                    ['label' => 'a', 'text' => 'Decreased protein catabolism', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Increased calorie intake', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Increased digestive enzymes', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Increased carbohydrate need', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is interviewing a 16-year-old female who has been exposed to herpes by her boyfriend. With primary genital herpes, the nurse would expect the client to have initially:',
                'answer' => 'D. burning or tingling on vulva, perineum, or vagina.',
                'explanation' => 'Burning and tingling genital discomfort is the most common initial finding, advancing to vesicular lesions that rupture into ulcerations.',
                'options' => [
                    ['label' => 'a', 'text' => 'dysuria and urine retention.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'perineal ulcers and erosions.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'bilateral inguinal lymphadenopathy.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'burning or tingling on vulva or perineum.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 2-year-old child is brought to the ED with a history of upper airway infection worsening over 2 days. The nurse suspects croup. Signs include a hoarse voice, inspiratory stridor, and:',
                'answer' => 'A. a barking cough.',
                'explanation' => 'Croup is an acute viral respiratory illness characterized by a barking cough and low-grade fever with gradual onset.',
                'options' => [
                    ['label' => 'a', 'text' => 'a barking cough.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'a high fever.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'sudden onset.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'dysphagia.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 2-year-old is brought to the ED with suspected croup. The child is frightened. The best way to approach the child to assess breath sounds is to:',
                'answer' => 'D. allow the child to handle the stethoscope before listening to his lungs.',
                'explanation' => 'Toddlers are curious. Letting them handle minor equipment is distracting and helps them gain trust. Approach slowly and unhurriedly.',
                'options' => [
                    ['label' => 'a', 'text' => 'Expose the chest quickly and auscultate as fast as possible.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ask the mother to wait outside until assessment is over.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tell the child you\'re going to listen to his chest.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Allow the child to handle the stethoscope first.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 2-year-old child is brought to the ED with suspected croup. Which assessment finding reflects increasing respiratory distress?',
                'answer' => 'A. Intercostal retractions',
                'explanation' => 'Clinical manifestations of respiratory distress include tachypnea, tachycardia, restlessness, dyspnea, intercostal retractions, and cyanosis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Intercostal retractions', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Bradycardia', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Decreased level of consciousness', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Flushed skin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An ED nurse is caring for a child diagnosed with croup. The nebulizer treatment of choice for a child with croup is:',
                'answer' => 'C. racepinephrine.',
                'explanation' => 'Racemic epinephrine reduces inflammation and edema of the tissue surrounding the trachea in a client with croup.',
                'options' => [
                    ['label' => 'a', 'text' => 'albuterol (Ventolin).', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'metaproterenol (Alupent).', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'racepinephrine.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'ipratropium (Atrovent).', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse administers racemic epinephrine to a child. Ten minutes after administration, the nurse should be alert for:',
                'answer' => 'A. respiratory distress.',
                'explanation' => 'A rebound effect from racemic epinephrine can occur up to 4 hours after treatment with signs of respiratory distress.',
                'options' => [
                    ['label' => 'a', 'text' => 'respiratory distress.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'profound tachycardia.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'signs of improved oxygenation.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'diminished cyanosis.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 8-month-old male is admitted following a fall from his high chair. The child is awake, alert, and crying. The nurse should know that brain injury is more severe in children because of:',
                'answer' => 'C. cerebral hyperemia.',
                'explanation' => 'Cerebral hyperemia (excess blood in the brain) causes an initial increase in ICP. The brain is less myelinated in a child and more easily injured.',
                'options' => [
                    ['label' => 'a', 'text' => 'increased myelination.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'intracranial hypotension.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'cerebral hyperemia.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'a slightly thicker cranium.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing an 8-month-old child for signs of neurologic deficit and increased ICP. These signs would include:',
                'answer' => 'D. an altered level of consciousness.',
                'explanation' => 'Signs of neurologic deficit include decreased or altered LOC. The fontanel would bulge with increased ICP. Bradycardia is a sign of increased ICP.',
                'options' => [
                    ['label' => 'a', 'text' => 'a depressed fontanel.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'slurred speech.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'tachycardia.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'an altered level of consciousness.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 12-month-old child fell down the stairs and a basilar skull fracture is suspected. The nurse should look for:',
                'answer' => 'A. cerebrospinal fluid otorrhea.',
                'explanation' => 'Basilar skull fracture involves bones at the base of the skull. Otorrhea (CSF from the ear) would be observed.',
                'options' => [
                    ['label' => 'a', 'text' => 'cerebrospinal fluid otorrhea.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'deafness.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'raccoon eyes.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Battle\'s sign.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A child arrives in the ED with a history of transient consciousness and unconsciousness. The nurse should suspect:',
                'answer' => 'B. epidural hematoma.',
                'explanation' => 'An initial loss of consciousness followed by transient consciousness leading to unconsciousness is caused by epidural hematoma.',
                'options' => [
                    ['label' => 'a', 'text' => 'subdural hematoma.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'epidural hematoma.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'subarachnoid hemorrhage.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'concussion.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A visibly upset mother carries her 2-month-old infant into the crowded ED. The child appears limp and lifeless. The nurse should:',
                'answer' => 'B. take the infant and mother to a treatment room.',
                'explanation' => 'Taking the infant and mother into a treatment room provides privacy and a controlled environment for assessment.',
                'options' => [
                    ['label' => 'a', 'text' => 'take the infant from the mother and offer to help.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'take the infant and mother to a treatment room.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'call the resuscitation team and the supervisor.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'call security and hospital administration.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'While assessing a 2-month-old\'s airway, the nurse finds the child isn\'t breathing. After two unsuccessful attempts to establish an airway, the nurse should:',
                'answer' => 'C. administer five back blows.',
                'explanation' => 'The airway is blocked. The next step is to clear the airway with back blows and chest thrusts.',
                'options' => [
                    ['label' => 'a', 'text' => 'attempt rescue breaths.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'attempt to reposition the airway a third time.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'administer five back blows.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'attempt to ventilate with a handheld resuscitation bag.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse performs CPR for 1 minute on an infant without calling for assistance. Reassessment shows still no breathing and no pulse. The nurse should then:',
                'answer' => 'D. call for assistance.',
                'explanation' => 'After 1 minute of CPR, the nurse should call for assistance and then resume efforts.',
                'options' => [
                    ['label' => 'a', 'text' => 'resume CPR beginning with breaths.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'declare her efforts futile.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'resume CPR beginning with chest compressions.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'call for assistance.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A neonate arrives at the ED in full cardiopulmonary arrest. Resuscitation fails and he\'s pronounced dead from SIDS. Which is true regarding the etiology of SIDS?',
                'answer' => 'D. It occurs more commonly in neonates who sleep in the prone position.',
                'explanation' => 'SIDS occurs more commonly in neonates who sleep in the prone position. No correlation to race or lung disease exists.',
                'options' => [
                    ['label' => 'a', 'text' => 'It occurs in suspected child abuse cases.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It occurs primarily in neonates with congenital lung problems.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It occurs primarily in black neonates.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It occurs more commonly in neonates who sleep prone.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is providing care for a mother whose child has died. She says she\'s angry with God and has vowed never to go to church again. Which nursing diagnosis is most appropriate?',
                'answer' => 'B. Spiritual distress',
                'explanation' => 'The mother\'s expression of anger toward God indicates spiritual distress. Expressions of anger are a normal part of grieving.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ineffective coping', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Spiritual distress', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Powerlessness', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ineffective denial', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 2-year-old is admitted with fever, seizures, and vomiting. The nurse notices petechiae across the child\'s chest, abdomen, and back. The nurse should:',
                'answer' => 'C. evaluate the child\'s neurologic status.',
                'explanation' => 'These are signs of meningitis. The priority is to evaluate neurologic status.',
                'options' => [
                    ['label' => 'a', 'text' => 'question the mother about allergies.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'initiate standard precautions.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'evaluate the child\'s neurologic status.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'examine the child\'s throat and ears.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse on the pediatric floor is caring for a toddler. The nurse should keep in mind that toddlers:',
                'answer' => 'A. express negativism.',
                'explanation' => 'Toddlers\' increasing autonomy is commonly expressed by negativism. They have little concept of danger.',
                'options' => [
                    ['label' => 'a', 'text' => 'express negativism.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'have reliable verbal responses to pain.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'have a good concept of danger.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'have little fear.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 3-year-old with Down syndrome is admitted with asthma. He doesn\'t enunciate well and holds onto furniture when walking. The nurse should ask the mother:',
                'answer' => 'C. how the child\'s condition today differs from his normal condition.',
                'explanation' => 'Identify the chief complaint from how the child was previously behaving at home. Focus on what the child can do, not what he can\'t.',
                'options' => [
                    ['label' => 'a', 'text' => '"How long has the child been like this?"', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Can he walk without holding on to furniture?"', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"How does his condition today differ from normal?"', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Does he always drool?"', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a toddler in respiratory arrest. The nurse will assist with endotracheal intubation using an uncuffed tube because the:',
                'answer' => 'D. cricoid cartilage is the narrowest part of the larynx.',
                'explanation' => 'The cricoid cartilage in the toddler is the narrowest part of the larynx, providing a natural seal without requiring a cuff.',
                'options' => [
                    ['label' => 'a', 'text' => 'vocal cords provide a natural seal.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'trachea is shorter.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'larynx is anterior and cephalad.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'cricoid cartilage is the narrowest part.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a toddler with Down syndrome. To help him cope with painful procedures, the nurse can:',
                'answer' => 'C. hold and rock him and give him a security object.',
                'explanation' => 'The child with Down syndrome may regress during illness. Holding, rocking, and giving a security object may be comforting.',
                'options' => [
                    ['label' => 'a', 'text' => 'prepare the child by positive self-talk.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'establish a time limit to get ready.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'hold and rock him and give a security object.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'count and sing with the child.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing to teach a 13-year-old with asthma to administer his own breathing treatments. Which principle should the nurse keep in mind?',
                'answer' => 'B. Adolescents are worried about appearing different from their peers.',
                'explanation' => 'Adolescents have a strong need to belong and seek social approval from peers. They can follow detailed instructions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Adolescents can\'t follow detailed instructions.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Adolescents worry about appearing different from peers.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Fine motor coordination isn\'t sufficiently developed.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Adolescents have a well-developed sense of self-identity.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 3-year-old is brought to the ED in respiratory distress caused by acute epiglottiditis. Which clinical manifestations should the nurse expect?',
                'answer' => 'A. Severe sore throat, drooling, leaning forward to breathe',
                'explanation' => 'A child with acute epiglottiditis appears acutely ill with drooling, severe sore throat, leaning forward with neck hyperextended, and high fever.',
                'options' => [
                    ['label' => 'a', 'text' => 'Severe sore throat, drooling, leaning forward to breathe', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Low-grade fever, stridor, barking cough', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Pulmonary congestion, productive cough, fever', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Sore throat, fever, general malaise', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When caring for a child with epiglottiditis, the nurse should first:',
                'answer' => 'B. prepare him for tracheotomy.',
                'explanation' => 'Acute epiglottiditis is an emergency that may require tracheotomy or ET intubation. Never depress the tongue to examine the throat.',
                'options' => [
                    ['label' => 'a', 'text' => 'examine his throat.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'prepare him for tracheotomy.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'administer I.V. fluids.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'administer antibiotics.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 4-month-old infant has frequent respiratory infections, poor feeding, vomiting, and colic. A sweat test is ordered for possible cystic fibrosis. To prepare the parents, the nurse should explain that:',
                'answer' => 'D. a low-intensity, painless electrical current is applied to the skin.',
                'explanation' => 'Pilocarpine is applied to induce sweating, then a painless electrical current is applied for several minutes to collect sweat.',
                'options' => [
                    ['label' => 'a', 'text' => 'the baby will need to fast before the test.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'a blood sample will be necessary.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'a low-sodium diet is needed for 24 hours before.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'a painless electrical current is applied to the skin.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is taking a history from the parents of a child admitted with Reye\'s syndrome. Which illness would the nurse expect the child to have had the previous week?',
                'answer' => 'A. Chickenpox',
                'explanation' => 'Reye\'s syndrome commonly occurs about 1 week after a viral infection such as chickenpox or influenza. Aspirin use increases risk.',
                'options' => [
                    ['label' => 'a', 'text' => 'Chickenpox', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Bacterial meningitis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Strep throat', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Lyme disease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 4-year-old child is having a sickle cell crisis. The initial nursing intervention should be to:',
                'answer' => 'C. provide oral and I.V. fluids.',
                'explanation' => 'Priority care includes providing hydration and oxygenation to prevent more sickling. Painful joints are treated with warm packs, not cold.',
                'options' => [
                    ['label' => 'a', 'text' => 'place ice packs on painful joints.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'administer antibiotics.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'provide oral and I.V. fluids.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'administer folic acid supplements.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 2-year-old male is admitted with suspected Hirschsprung\'s disease. The mother asks about treatment. The nurse\'s response should be based on:',
                'answer' => 'B. He\'ll have a temporary colostomy; "pull-through" surgery will be done in the future.',
                'explanation' => 'Repair requires a two-stage operation: first a colostomy, then several months later colostomy closure and rectal pull-through.',
                'options' => [
                    ['label' => 'a', 'text' => 'He\'ll have a permanent colostomy.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Temporary colostomy; pull-through surgery later.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Many reconstructive surgeries over a lifetime.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Chemotherapy and radiation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The mother of a child with sickle cell anemia feels guilty about letting the child run and play. Which response is most appropriate?',
                'answer' => 'B. "Tell me more about how you feel."',
                'explanation' => 'Encouraging parents to talk about their feelings provides support and helps develop a therapeutic relationship.',
                'options' => [
                    ['label' => 'a', 'text' => '"She\'s just fine now; don\'t worry."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Tell me more about how you feel."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"Children with sickle cell often have crises."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"You shouldn\'t be so protective of her."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a parent how to administer antibiotics at home to a child with acute otitis media. Which statement by the parent indicates success?',
                'answer' => 'A. "I\'ll give the antibiotics for the full 10-day course of treatment."',
                'explanation' => 'Antibiotics must be given for the full course even if the child feels well, otherwise the infection won\'t be eradicated.',
                'options' => [
                    ['label' => 'a', 'text' => '"I\'ll give the antibiotics for the full 10-day course."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"I\'ll give them until ear pain is gone."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I\'ll give a dose whenever he\'s cranky or pulls on an ear."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"If pain is gone, no need for re-examination."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When planning care for a 7-year-old boy with Down syndrome, the nurse should:',
                'answer' => 'C. assess the child\'s current developmental level and plan care accordingly.',
                'explanation' => 'Nursing care should be planned at the developmental age, not chronological age. Each child with Down syndrome should be individually assessed.',
                'options' => [
                    ['label' => 'a', 'text' => 'Plan at the developmental level of a 7-year-old.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Plan at the level of a 5-year-old due to delays.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Assess current developmental level and plan accordingly.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Direct all teaching to the parents.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A baby boy has just had surgery to repair his cleft lip. Which nursing intervention is most important during the immediate postoperative period?',
                'answer' => 'A. Clean the suture line carefully with a sterile solution after every feeding.',
                'explanation' => 'To avoid infection affecting the cosmetic outcome, the suture line must be cleaned gently with sterile solution after each feeding.',
                'options' => [
                    ['label' => 'a', 'text' => 'Clean suture line with sterile solution after each feeding.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Lay the infant on his abdomen to drain fluids.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Allow the infant to cry to promote lung expansion.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Give the baby a pacifier for comfort.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Several children in a kindergarten class have been treated for pinworm. To prevent spread, the school nurse explains that parents should:',
                'answer' => 'A. tell children not to bite their fingernails.',
                'explanation' => 'Pinworms lay eggs at night causing itching. Eggs under fingernails are carried to the mouth if the child chews nails, continuing the cycle.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tell children not to bite their fingernails.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Not let children share hairbrushes.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tell children to cover mouth/nose when coughing.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Have children immunized.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 4-year-old male is scheduled for a nephrectomy to remove a Wilms\' tumor. Which intervention shouldn\'t be included in the nursing care plan?',
                'answer' => 'B. Palpate the child\'s abdomen to monitor tumor growth.',
                'explanation' => 'The abdomen of a child with Wilms\' tumor should never be palpated because it may increase the risk of metastasis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Provide preoperative teaching to child and parents.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Palpate the abdomen to monitor tumor growth.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Assess vital signs and report hypertension.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Monitor urine for hematuria.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A neonate undergoes surgery to correct esophageal atresia and TEF. Which nursing diagnosis has the highest priority during the first 24 hours postoperatively?',
                'answer' => 'A. Ineffective airway clearance',
                'explanation' => 'Ineffective airway clearance is the priority. The neonate\'s airway must be carefully assessed with frequent suctioning as needed.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ineffective airway clearance', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Imbalanced nutrition: Less than body requirements', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Interrupted breast-feeding', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hypothermia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse suspects an 8-year-old\'s chronic sinusitis and URIs may be due to allergies. She orders an immunoglobulin assay. Which would she expect to find elevated?',
                'answer' => 'A. Immunoglobulin (Ig) E',
                'explanation' => 'IgE is found in saliva, tears, and bronchial secretions. Increased levels may be found in allergic disorders.',
                'options' => [
                    ['label' => 'a', 'text' => 'Immunoglobulin (Ig) E', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'IgD', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'IgG', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'IgM', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A local elementary school has requested scoliosis screening. The school should be informed that:',
                'answer' => 'D. this is an appropriate request and arrangements will be made as soon as possible.',
                'explanation' => 'Scoliosis screening should begin at age 10 and be performed yearly until at least age 16. It can be done in a school setting.',
                'options' => [
                    ['label' => 'a', 'text' => 'Students are too young; older students should be screened.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Students are too old and won\'t benefit.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Screening requires sophisticated equipment.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Appropriate request; arrangements will be made.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'At what age should boys be taught how to do a monthly testicular self-examination?',
                'answer' => 'B. Age 12',
                'explanation' => 'Testicular cancer typically occurs between ages 15 and 40. Boys should begin testicular self-exams at age 12.',
                'options' => [
                    ['label' => 'a', 'text' => 'Age 8', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Age 12', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Age 16', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'When they become sexually active', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A mother brings her 5-year-old son with fever and sore throat. The nurse documents tonsils as 3+. This means they\'re:',
                'answer' => 'C. touching the uvula.',
                'explanation' => 'Tonsils that touch the uvula are 3+. Barely visible = 1+. Between pillar and uvula = 2+. Touching each other = 4+.',
                'options' => [
                    ['label' => 'a', 'text' => 'Barely visible outside the tonsillar pillar.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Halfway between pillar and uvula.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Touching the uvula.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Touching each other.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The mother of a 16-year-old girl suspects appendicitis. Daughter has fever 100°F and has vomited twice. What should the nurse tell the mother?',
                'answer' => 'D. Immediately bring her daughter to the ED before the appendix ruptures.',
                'explanation' => 'Abdominal pain, low-grade fever, and vomiting are cardinal signs of appendicitis. A laxative is dangerous as it may cause rupture.',
                'options' => [
                    ['label' => 'a', 'text' => 'Give a laxative to rule out constipation.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Press on the left lower quadrant for rebound tenderness.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It\'s probably the flu; she\'s too young for appendicitis.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Bring her to the ED immediately.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A child is sent to the school nurse for constantly scratching his head. The nurse finds evidence of lice. What did she probably see?',
                'answer' => 'B. Small white spots that adhere to the hair shaft, close to the scalp',
                'explanation' => 'Small white spots adhering to hair shafts are nits (lice eggs). They can\'t be brushed off like dandruff.',
                'options' => [
                    ['label' => 'a', 'text' => 'Flaking of the scalp with pink irritated skin.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Small white spots adhering to the hair shaft near scalp.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Scaly circumscribed patches with mild alopecia.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Multiple tiny pustules on the scalp.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is calculating the proper dosage of medication for a child. What parameters should this calculation be based on?',
                'answer' => 'D. Body surface area in relation to weight',
                'explanation' => 'Body surface area in relation to weight is the most reliable method for estimating proper pediatric medication dosage.',
                'options' => [
                    ['label' => 'a', 'text' => 'Age', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Body weight', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Developmental stage in relation to age', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Body surface area in relation to weight', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is conducting a well-baby exam of a 4-month-old. During the exam, the nurse shouldn\'t be able to elicit which reflex?',
                'answer' => 'A. Stepping',
                'explanation' => 'The stepping reflex is present only until age 3 months, so it shouldn\'t be present in a 4-month-old.',
                'options' => [
                    ['label' => 'a', 'text' => 'Stepping', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Moro', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Plantar grasp', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Palmar grasp', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The mother of a hospitalized 3-year-old girl is concerned because her daughter is wetting the bed. What should the nurse tell her?',
                'answer' => 'A. "It\'s common for a child to exhibit regressive behavior when anxious or stressed."',
                'explanation' => 'Young children commonly demonstrate regressive behavior when anxious, under stress, or in a strange environment.',
                'options' => [
                    ['label' => 'a', 'text' => '"Regression is common when anxious or stressed."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"She\'s probably angry and acting out."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Don\'t worry, 3-year-olds aren\'t fully trained."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"The nurses haven\'t answered the call light enough."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 15-year-old girl visits the clinic seeking information on how to keep from becoming pregnant. What should the nurse say?',
                'answer' => 'A. "What would you like to know?"',
                'explanation' => 'A nonthreatening, nonjudgmental attitude enhances the girl\'s willingness to talk about her experiences, enabling the nurse to better assess her needs.',
                'options' => [
                    ['label' => 'a', 'text' => '"What would you like to know?"', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"What are your friends doing to prevent pregnancy?"', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Have you told your parents you\'re having sex?"', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"What precautions are you taking now?"', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 10-year-old girl visits the clinic for a checkup. The mother asks what to expect of her daughter\'s growth and development. Which response is most appropriate?',
                'answer' => 'D. "Friends will be very important to her, and she\'ll develop an interest in the opposite sex."',
                'explanation' => 'Friends become very important at this age. Children begin having an interest in the opposite sex around this age.',
                'options' => [
                    ['label' => 'a', 'text' => '"Physical development will be rapid and continue rapidly."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"She\'ll become more independent and need no supervision."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Don\'t anticipate any changes at this stage."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Friends will be important; interest in opposite sex develops."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 10-year-old boy falls, injures his left shoulder, and is taken to the ED. While waiting to be seen, what intervention should the nurse perform first?',
                'answer' => 'C. Keep him in a comfortable position, and apply ice to the injured shoulder.',
                'explanation' => 'Ice reduces swelling and pain. The client should be helped into a comfortable position. Analgesics require a physician\'s order.',
                'options' => [
                    ['label' => 'a', 'text' => 'Apply a warm compress to the shoulder.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ask him to demonstrate full ROM of the arm.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Keep comfortable and apply ice to the shoulder.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Give a nonnarcotic analgesic for pain.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 14-year-old reports RLQ pain, nausea, vomiting, and low-grade fever. Exam reveals rebound tenderness and positive psoas sign. What would the nurse suspect?',
                'answer' => 'A. Appendicitis',
                'explanation' => 'RLQ pain, rebound tenderness, nausea, vomiting, positive psoas sign, and low-grade fever are consistent with acute appendicitis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Appendicitis', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Pancreatitis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cholecystitis', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Constipation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is giving instructions to parents of a child with sickle cell disease. Instructions should include which of the following?',
                'answer' => 'C. Avoid areas of low oxygen concentration such as high altitudes.',
                'explanation' => 'The child should avoid high altitudes and other low-oxygen areas as they may precipitate sickle cell crisis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Apply cold to affected areas.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Restrict fluids during crisis.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Avoid areas of low oxygen like high altitudes.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Encourage exercise to reduce crisis likelihood.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is speaking to grieving parents after a SIDS death. What should the nurse emphasize?',
                'answer' => 'A. The death couldn\'t have been prevented and isn\'t the parents\' fault.',
                'explanation' => 'The nurse can best help by countering the false belief that the death is their fault or could have been prevented.',
                'options' => [
                    ['label' => 'a', 'text' => 'The death couldn\'t be prevented; it\'s not their fault.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'They must allow an autopsy to confirm diagnosis.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'They\'re still young and can have more children.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Place other infants on their backs to sleep.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching accident prevention to the parents of a toddler. Which instruction is appropriate?',
                'answer' => 'B. Place locks on cabinets containing toxic substances.',
                'explanation' => 'All household cleaners and poisons should be locked with childproof locks. Toddlers can climb and open doors and drawers.',
                'options' => [
                    ['label' => 'a', 'text' => 'The toddler should wear a helmet when rollerblading.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Place locks on cabinets with toxic substances.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Teach the toddler water safety.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Don\'t allow the toddler to use pillows when sleeping.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An obese 14-year-old girl wants to lose weight. Besides dietary intake and physical activity, what is the most important to assess?',
                'answer' => 'C. How food is used in her home',
                'explanation' => 'Food habits and eating behaviors are largely related to cultural patterns and family preferences.',
                'options' => [
                    ['label' => 'a', 'text' => 'Her metabolic rate', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Who prepares the meals', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'How food is used in her home', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Her educational interests', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching parents of a 5-year-old how to respond in case of poisoning. What should the parents\' first response be?',
                'answer' => 'B. Call the poison control center.',
                'explanation' => 'If a child has ingested poison, parents should first call the poison control center for instructions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Administer syrup of ipecac.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Call the poison control center.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Take the child to the physician\'s office.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Monitor the child for adverse effects.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a 3-year-old who ingested toilet bowl cleaner. What finding should the nurse expect?',
                'answer' => 'B. Edematous lips',
                'explanation' => 'Caustic ingestion (like lye in toilet cleaners) may cause edema, ulcers of the lips and mouth, pain, and excessive salivation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Reddish-colored skin', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Edematous lips', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Hypertension', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Lower abdominal pain', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A child ingests a caustic toilet bowl cleaner. The mother feels guilty. What should the nurse say?',
                'answer' => 'D. "Tell me about your guilty feelings."',
                'explanation' => 'Asking the mother about her feelings acknowledges those feelings and demonstrates the nurse\'s willingness to listen.',
                'options' => [
                    ['label' => 'a', 'text' => '"You shouldn\'t feel guilty; you didn\'t know."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Don\'t worry. She\'s going to be fine."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Why didn\'t you watch your child more closely?"', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Tell me about your guilty feelings."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse administers an I.M. injection. Afterward, the nurse should:',
                'answer' => 'C. discard the uncapped needle in a puncture-proof container.',
                'explanation' => 'Discard uncapped needles in a puncture-proof, leakproof container to reduce the risk of accidental needle sticks. Never recap a needle.',
                'options' => [
                    ['label' => 'a', 'text' => 'Recap the needle and discard in any medical waste container.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Recap the needle and discard in a puncture-proof container.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Discard the uncapped needle in a puncture-proof container.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Break the needle and discard in any medical waste container.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching about proper nutrition to parents of a child with cystic fibrosis. Which instruction should be included?',
                'answer' => 'A. Encourage a high-calorie, high-protein diet.',
                'explanation' => 'The child should eat a high-calorie, high-protein diet. Pancreatic enzymes are needed because ducts become plugged, preventing fat/protein digestion.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encourage a high-calorie, high-protein diet.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Restrict fluids to 1,500 ml per day.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Limit salt intake to 2 g per day.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Encourage foods high in vitamin B.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A mother asks why her 12-month-old gets otitis media more often than her 10-year-old. What should the nurse tell her?',
                'answer' => 'A. "The baby\'s eustachian tubes are shorter and lie more horizontally."',
                'explanation' => 'Infants and young children are more prone to otitis media because their eustachian tubes are shorter and lie more horizontally.',
                'options' => [
                    ['label' => 'a', 'text' => 'Eustachian tubes are shorter and more horizontal.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The baby is too young to blow his nose.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The baby spends more time lying down.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The baby puts dirty toys in his mouth.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is developing a plan to teach a mother how to reduce her baby\'s risk of otitis media. Which instruction should be included?',
                'answer' => 'B. Place the baby in an upright position when giving a bottle.',
                'explanation' => 'Feeding in an upright position reduces pooling of formula in the nasopharynx, which can travel through eustachian tubes to cause infection.',
                'options' => [
                    ['label' => 'a', 'text' => 'Administer antibiotics whenever the baby has a cold.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Place the baby upright when giving a bottle.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Avoid getting the ears wet while bathing.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Clean the external ear canal daily.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a 10-year-old with rheumatic fever. The nurse should ask the mother if the child recently had which illness?',
                'answer' => 'A. Strep throat',
                'explanation' => 'Rheumatic fever typically follows a group A beta-hemolytic streptococcus infection, as in strep throat, impetigo, or scarlet fever.',
                'options' => [
                    ['label' => 'a', 'text' => 'Strep throat', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Influenza', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Chickenpox', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Mononucleosis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is planning care for a 10-year-old in the acute phase of rheumatic fever. Which activity is most appropriate?',
                'answer' => 'B. Reading books',
                'explanation' => 'During the acute phase, the child should be on bed rest to reduce the heart\'s workload. Reading books is an appropriate quiet activity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Playing ping-pong', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Reading books', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Climbing on play equipment', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Unrestricted ambulation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The child with rheumatic fever must have heart rate measured while awake and while sleeping. Why are two readings necessary?',
                'answer' => 'D. To compensate for the effects of activity on the heart rate',
                'explanation' => 'Tachycardia may be a sign of heart failure. Mild tachycardia is more easily detected during sleep when activity doesn\'t affect heart rate.',
                'options' => [
                    ['label' => 'a', 'text' => 'To obtain a rate unaffected by medication.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To eliminate interference from chorea.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To ensure the child can\'t consciously change HR.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To compensate for effects of activity on HR.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A child with rheumatic fever complains of painful joints. What nonpharmacologic measures should the nurse use?',
                'answer' => 'C. Using a bed cradle to keep linens off the joints',
                'explanation' => 'Joints may be so painful that even the weight of bed linens causes pain. A bed cradle lifts the weight of linens off the child.',
                'options' => [
                    ['label' => 'a', 'text' => 'Performing gentle passive ROM exercises.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Gently massaging the painful joints.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Using a bed cradle to keep linens off joints.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Encouraging position changes every 2 hours.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing to discharge a child with rheumatic fever. Which medication is prescribed to prevent recurrence?',
                'answer' => 'C. Antibiotics',
                'explanation' => 'Long-term antibiotic therapy is necessary into adulthood to prevent recurrence, especially if complicated by carditis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Glucocorticoids', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Digoxin', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Antibiotics', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Anti-inflammatory medications', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 18-month-old male is admitted with celiac disease. What finding would the nurse expect?',
                'answer' => 'C. A protuberant abdomen',
                'explanation' => 'A child with celiac disease has a protuberant abdomen due to fat, bulky stools, undigested food, and flatus.',
                'options' => [
                    ['label' => 'a', 'text' => 'A concave abdomen', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bulges in the groin area', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A protuberant abdomen', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'A palpable abdominal mass', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is giving nutritional counseling to the mother of a child with celiac disease. Which statement indicates understanding?',
                'answer' => 'A. "My son can\'t eat wheat, rye, oats, or barley."',
                'explanation' => 'A child with celiac disease must eat a gluten-free diet. All foods containing wheat, rye, oats, and barley must be eliminated.',
                'options' => [
                    ['label' => 'a', 'text' => '"He can\'t eat wheat, rye, oats, or barley."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"He needs a diet rich in gluten."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"He must avoid potatoes, rice, flour, and cornstarch."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"He can safely eat frozen and packaged foods."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a child with celiac disease. How should the nurse evaluate the effectiveness of nutritional therapy?',
                'answer' => 'B. Monitor the appearance, size, and number of stools.',
                'explanation' => 'On a gluten-free diet, fat, bulky, foul-smelling stools should be eliminated, indicating disease control and effective nutrient utilization.',
                'options' => [
                    ['label' => 'a', 'text' => 'Monitor vital signs every 4 hours.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Monitor appearance, size, and number of stools.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Measure BUN and serum creatinine.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Measure intake and output.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 15-year-old girl with bulimia nervosa complains that all the other girls on the ward are nerds. What\'s the best action for the nurse to take?',
                'answer' => 'D. Help her select activities that include the nurse and other teenagers.',
                'explanation' => 'Participating in activity selection gives her some control, addressing control issues common in eating disorder clients.',
                'options' => [
                    ['label' => 'a', 'text' => 'Explain how her attitude affects the other girls.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ask her why she doesn\'t like the other girls.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Include boys and girls in her age group in activities.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Help her select activities with the nurse and others.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The school nurse is examining a student. Which finding would lead the nurse to suspect impetigo?',
                'answer' => 'D. Vesicular lesions that ooze, forming crusts on the face and extremities',
                'explanation' => 'Impetigo starts as papulovesicular lesions that become purulent and ooze, forming crusts. It occurs most often on the face and extremities.',
                'options' => [
                    ['label' => 'a', 'text' => 'Small red lesions on trunk and skin folds.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pink-red maculopapular rash starting on head.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Red spots with blue base on buccal membranes.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Vesicular lesions oozing and crusting on face/extremities.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching parents how to reduce the spread of impetigo. The nurse should encourage:',
                'answer' => 'C. teaching children the importance of proper hand washing.',
                'explanation' => 'The spread of impetigo can be reduced when children are taught proper hand-washing technique. It spreads through direct contact.',
                'options' => [
                    ['label' => 'a', 'text' => 'Teach children to cover mouth/nose when sneezing.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Have children immunized against impetigo.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Teach proper hand washing.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Isolate the child from other family members.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 2-month-old baby hasn\'t received any immunizations. Which immunizations should the nurse prepare to administer?',
                'answer' => 'D. HIB, DTP, HepB, and IPV',
                'explanation' => 'Recommended immunizations for a 2-month-old are HIB, DTP, HepB, and IPV. MMR and varicella begin at 12 months.',
                'options' => [
                    ['label' => 'a', 'text' => 'MMR, DTP, and HepB', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'IPV, DTP, and MMR', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Varicella, HIB, IPV, and DTP', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'HIB, DTP, HepB, and IPV', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The school nurse is planning a program for teenagers on skin cancer prevention. Which instruction should be emphasized?',
                'answer' => 'D. Examine skin once per month, looking for suspicious lesions or changes in moles.',
                'explanation' => 'Monthly skin self-examinations and yearly physician exams are important for detecting skin cancer early. Avoid sun 10 a.m. to 3 p.m.',
                'options' => [
                    ['label' => 'a', 'text' => 'Stay out of the sun between 1 p.m. and 3 p.m.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Tanning booths are a safe alternative.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sun exposure is safe with protective clothing.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Examine skin monthly for suspicious lesions or changes.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a 2-year-old male with tetralogy of Fallot. Which assessment findings should the nurse expect?',
                'answer' => 'B. Pulmonary artery stenosis, intraventricular septal defect, overriding aorta, right ventricular hypertrophy',
                'explanation' => 'Tetralogy of Fallot consists of four congenital anomalies: pulmonary artery stenosis, VSD, overriding aorta, and right ventricular hypertrophy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Aortic stenosis, ASD, overriding aorta, LV hypertrophy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pulmonary stenosis, VSD, overriding aorta, RV hypertrophy', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Pulmonary stenosis, PDA, overriding aorta, RV hypertrophy', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Transposition great vessels, VSD, RV hypertrophy, PDA', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a young child with tetralogy of Fallot. The child is upset, crying, dyspneic, and cyanotic. Which position would help relieve symptoms?',
                'answer' => 'B. Squatting position',
                'explanation' => 'Squatting sequesters blood to the legs, reducing venous return and relieving dyspnea and cyanosis in tetralogy of Fallot.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sitting with HOB at 45 degrees', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Squatting position', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Lying flat in bed', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Lying on his right side', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A child with tetralogy of Fallot has regressed to thumb-sucking. The mother is concerned. What does this behavior indicate?',
                'answer' => 'D. The child is responding to stress.',
                'explanation' => 'Regression is a common response to stressful situations. It should disappear when the stressful situation is resolved.',
                'options' => [
                    ['label' => 'a', 'text' => 'The child is depressed.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The child is in pain.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The child wants attention.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The child is responding to stress.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse observes a 2-year-old playing with another child of the same age. What type of play should the nurse expect?',
                'answer' => 'B. Parallel play',
                'explanation' => 'Two-year-olds engage in parallel play — playing side by side with little interaction. Preschoolers engage in associative play.',
                'options' => [
                    ['label' => 'a', 'text' => 'Associative play', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Parallel play', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Cooperative play', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Therapeutic play', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is interviewing the mother of a 7-year-old. Which symptom would most lead the nurse to suspect type 1 diabetes?',
                'answer' => 'A. Recent bed wetting',
                'explanation' => 'Polyuria is a hallmark sign of type 1 diabetes. Parents often notice bed wetting in a previously toilet-trained child.',
                'options' => [
                    ['label' => 'a', 'text' => 'Recent bed wetting', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Poor appetite', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Weight gain', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Boundless energy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A child with type 1 diabetes develops DKA and receives continuous insulin infusion. Which condition represents the greatest risk?',
                'answer' => 'C. Hypokalemia',
                'explanation' => 'Insulin causes glucose and potassium to move into cells, causing hypokalemia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hypercalcemia', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hyperphosphatemia', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hypokalemia', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Hypernatremia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing a continuous insulin infusion for a child with DKA and blood glucose 800 mg/dl. Which solution is most appropriate at the beginning?',
                'answer' => 'A. 100 U of regular insulin in normal saline solution',
                'explanation' => 'Only short-acting regular insulin is used in continuous infusions. It is added to normal saline until blood glucose falls.',
                'options' => [
                    ['label' => 'a', 'text' => '100 U regular insulin in normal saline', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '100 U NPH insulin in normal saline', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '100 U regular insulin in D5W', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '100 U NPH insulin in D5W', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a male neonate with hypospadias. His parents want circumcision before discharge. The nurse should tell them:',
                'answer' => 'B. the foreskin will be needed at the time of surgical correction.',
                'explanation' => 'A neonate with hypospadias shouldn\'t be circumcised because the surgeon may use the foreskin for surgical repair.',
                'options' => [
                    ['label' => 'a', 'text' => 'The baby can still be circumcised as planned.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The foreskin will be needed for surgical correction.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Circumcision is necessary; foreskin obstructs the meatus.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Circumcision will correct the hypospadias.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The mother of a child with hypospadias asks, "Why did this have to happen to my baby?" What should the nurse say?',
                'answer' => 'D. "You seem upset. Tell me about it."',
                'explanation' => 'By verbalizing observations, the nurse acknowledges the client\'s feelings. Listening can help the client understand and deal with her feelings.',
                'options' => [
                    ['label' => 'a', 'text' => '"This is minor; other babies have worse defects."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Don\'t worry; after repair you\'ll forget about it."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I\'ll ask the physician to explain how this occurs."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"You seem upset. Tell me about it."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a neonate with congenital clubfoot who has a cast. Before discharge, what should the nurse tell the parents?',
                'answer' => 'B. "A new cast is needed every 1 to 2 weeks."',
                'explanation' => 'Because a neonate grows quickly, the cast may need changing as often as every 1 to 2 weeks.',
                'options' => [
                    ['label' => 'a', 'text' => '"The cast will be removed in 6 weeks."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"A new cast is needed every 1 to 2 weeks."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"A short leg cast is applied when ready to walk."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"The cast will be removed when the baby crawls."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'After the final cast is removed for clubfoot, which team member will help with leg/ankle exercises and home exercise regimen?',
                'answer' => 'B. Physical therapist',
                'explanation' => 'A physical therapist is trained to help clients restore function and mobility, preventing further disability.',
                'options' => [
                    ['label' => 'a', 'text' => 'Occupational therapist', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Physical therapist', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Recreational therapist', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Speech therapist', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse in a well-child clinic is assessing children for scoliosis. Which child is most at risk?',
                'answer' => 'D. 10-year-old girl',
                'explanation' => 'Scoliosis is five times more common in girls than boys, with peak incidence between ages 8 and 15.',
                'options' => [
                    ['label' => 'a', 'text' => '8-year-old boy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Teenage boy', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '6-year-old girl', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '10-year-old girl', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a 3-year-old with acetaminophen poisoning. The nurse administers syrup of ipecac followed by acetylcysteine every 4 hours for 72 hours. Which lab findings confirm effectiveness?',
                'answer' => 'A. Alanine aminotransferase and aspartate aminotransferase',
                'explanation' => 'Acetaminophen poisoning causes liver damage, raising ALT and AST. Normalizing levels indicate effective therapy.',
                'options' => [
                    ['label' => 'a', 'text' => 'ALT and AST', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'CK-MB', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'BUN and serum creatinine', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Complete blood count', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching parents about accident prevention for a toddler. Which guideline is most appropriate?',
                'answer' => 'B. Make sure medications are kept in containers with childproof safety caps.',
                'explanation' => 'All medications should have childproof caps. Poisoning accidents are common in toddlers due to curiosity and increasing mobility.',
                'options' => [
                    ['label' => 'a', 'text' => 'Always make the toddler wear a seat belt in the car.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Keep medications in containers with childproof caps.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Never leave a toddler unattended on a bed.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Teach rules of the road for bicycle safety.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A neonate is assessed for congenital dislocated hip. Which is the most reliable assessment?',
                'answer' => 'D. Ortolani\'s click',
                'explanation' => 'Ortolani\'s click is a reliable sign of hip dislocation in the neonate.',
                'options' => [
                    ['label' => 'a', 'text' => 'Trendelenburg\'s test', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Curvature of the lower spine', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Macewen\'s sign', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ortolani\'s click', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse teaches a mother how to provide nutrition for her toddler with cerebral palsy. Which observation indicates teaching has been effective?',
                'answer' => 'D. The child eats finger foods by himself.',
                'explanation' => 'Finger foods allow the toddler to feed himself and be as independent as possible.',
                'options' => [
                    ['label' => 'a', 'text' => 'The toddler stays neat while eating.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The toddler finishes the meal within a specified time.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The child lies down to rest after eating.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The child eats finger foods by himself.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 14-year-old female in skeletal traction for a fractured femur will be hospitalized for weeks. When planning care, the nurse should account for the need to achieve what milestone?',
                'answer' => 'D. Identity',
                'explanation' => 'According to Erikson, the adolescent is in the stage of identity versus role confusion, developing a sense of identity and peer importance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Autonomy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Initiative', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Industry', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Identity', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 3-year-old male comes to the clinic with runny nose, cough, and family history of asthma and eczema. What findings should the nurse assess for on auscultation?',
                'answer' => 'D. Rhonchi, especially on expiration, which is prolonged',
                'explanation' => 'Bronchial asthma manifests with bronchospasm and prolonged expiration. Inspiratory stridor is more likely in croup.',
                'options' => [
                    ['label' => 'a', 'text' => 'A prolonged inspiratory phase', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A shortened expiratory phase', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Marked inspiratory stridor', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Rhonchi, prolonged expiration', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The mother of a 3-year-old boy reports he ingested several acetaminophen tablets. She has ipecac and activated charcoal at home, 1 hour from hospital. What should the nurse instruct?',
                'answer' => 'A. Administer 15 ml syrup of ipecac orally, followed by 4-8 oz water to induce vomiting; then bring the child to the hospital.',
                'explanation' => 'The recommended dose for a 3-year-old is 15 ml syrup of ipecac followed by water. 90% vomit within 30 minutes.',
                'options' => [
                    ['label' => 'a', 'text' => '15 ml ipecac + water, then bring to hospital.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '30 ml ipecac + 8-16 oz fluid, wait for vomiting.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '10 g activated charcoal + milk, then bring to hospital.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Rush to hospital immediately.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 2-year-old male is admitted for possible bacterial meningitis. Which action should the nurse take first?',
                'answer' => 'B. Assess the client\'s neurologic status.',
                'explanation' => 'A baseline neurologic assessment is needed for later comparisons. Acute meningitis can be a pediatric emergency.',
                'options' => [
                    ['label' => 'a', 'text' => 'Read the client\'s history and physical.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Assess the client\'s neurologic status.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Interview the client\'s parents.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Administer oxygen at 3 L/min by nasal cannula.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 10-year-old with sickle cell anemia is admitted for vaso-occlusive crisis. Which activity would be best?',
                'answer' => 'D. Painting',
                'explanation' => 'During vaso-occlusive crisis, the child needs to minimize oxygen consumption. Painting is a quiet, age-appropriate activity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bowling', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Stringing beads on yarn', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Swimming', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Painting', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 10-year-old male with sickle cell anemia has been active with good grades. Which medication would the nurse expect to rebuild hemolyzed RBCs?',
                'answer' => 'A. Regular doses of folic acid',
                'explanation' => 'Folic acid helps rebuild RBCs without causing excessive iron levels.',
                'options' => [
                    ['label' => 'a', 'text' => 'Regular doses of folic acid', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Prophylactic antibiotics', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Daily iron-fortified vitamins', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'High doses of vitamin C', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 6-year-old child is immunosuppressed from HIV. The nurse should emphasize that the parents not allow their child to come in contact with:',
                'answer' => 'C. a neonate who has just received an oral polio vaccine.',
                'explanation' => 'Polio virus can be shed from the GI tract after oral vaccine. An immunosuppressed child should avoid contact with the live virus.',
                'options' => [
                    ['label' => 'a', 'text' => 'A school-age child with scoliosis', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A 16-year-old who just got a tetanus booster', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A neonate who just received oral polio vaccine', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'A toddler with eczema', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A child with thalassemia major is to receive a blood transfusion. Which technique represents safe nursing procedure?',
                'answer' => 'D. Discontinue the transfusion but maintain the I.V. line if allergy symptoms develop.',
                'explanation' => 'If allergy symptoms develop, the transfusion must be discontinued but the I.V. line should be maintained for medications.',
                'options' => [
                    ['label' => 'a', 'text' => 'Transfuse blood rapidly to complete as soon as possible.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Discontinue and remove the I.V. needle if allergy symptoms develop.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Slow the drip rate if allergy symptoms develop.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Discontinue transfusion but maintain I.V. line for allergies.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which nursing diagnosis would be a priority for a child with iron-deficiency anemia?',
                'answer' => 'A. Activity intolerance related to reduced oxygen-carrying capacity of blood',
                'explanation' => 'Reduced oxygen-carrying capacity decreases the energy available for normal activity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Activity intolerance related to reduced O2-carrying capacity', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Activity intolerance related to iron-deficiency anemia', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ineffective tissue perfusion related to hypervolemia', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ineffective tissue perfusion related to skin pallor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which instruction would be most important when teaching home management of a child with hemophilia?',
                'answer' => 'A. Toothbrushes should be held under warm water before use.',
                'explanation' => 'Softening the toothbrush under warm water decreases the risk of bleeding gums. Aspirin is contraindicated.',
                'options' => [
                    ['label' => 'a', 'text' => 'Warm toothbrushes before use.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Use aspirin for mild joint pain.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Keep bleeding extremities in a dependent position.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Don\'t use wall-to-wall carpeting.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A child with iron-deficiency anemia is on iron supplements. After 3 months, hematocrit is unchanged. What information should the nurse first elicit from the mother?',
                'answer' => 'B. Description of the child\'s stools',
                'explanation' => 'The nurse must first determine if the child is receiving the supplements. Green or black stools indicate the child has been taking them.',
                'options' => [
                    ['label' => 'a', 'text' => 'Dietary history', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Description of the child\'s stools', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Whether exposed to sickle cell disease', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Whether the child is paler and more tired', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 18-month-old drinks five 8-oz bottles of whole milk per day. Which foods should the nurse recommend to improve iron intake?',
                'answer' => 'A. Peanut butter, green vegetables, and raisins',
                'explanation' => 'Legumes, green vegetables, and dried fruits are high sources of iron.',
                'options' => [
                    ['label' => 'a', 'text' => 'Peanut butter, green vegetables, raisins', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Cheese, yogurt, fresh fish', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Yellow vegetables, citrus fruits, white bread', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Berries, turkey, cheese', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 10-year-old male with sickle cell anemia wets the bed at night and is embarrassed to sleep at a friend\'s house. Which response is most appropriate?',
                'answer' => 'A. "We can try a bladder training program."',
                'explanation' => 'About half of children with sickle cell have enuresis from kidney damage. Bladder training may improve the situation.',
                'options' => [
                    ['label' => 'a', 'text' => '"We can try a bladder training program."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"Force fluids during the day, restrict after 7 p.m."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Decrease fluids during the day; no liquids before bed."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Maybe your friends could sleep over instead."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The mother of an 18-month-old says the child is tired and fussy despite sleeping well. The child is pale. Which finding should lead the nurse to suspect iron-deficiency anemia?',
                'answer' => 'A. She drinks 40-48 oz of pasteurized cow\'s milk daily.',
                'explanation' => 'High milk intake (over 32 oz daily) is typical in iron-deficiency anemia. Between 30-56% of affected children are below 10th percentile for weight.',
                'options' => [
                    ['label' => 'a', 'text' => 'Drinks 40-48 oz of cow\'s milk daily.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Weighed 3,883 g at birth.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Constipated with very dark stool.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '50th percentile height, 60th percentile weight.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 4-year-old boy with acute lymphocytic leukemia is receiving vincristine. Which signs are most important in evaluating adverse effects?',
                'answer' => 'D. Weakness and constipation',
                'explanation' => 'Vincristine can cause neurotoxicity manifested as weakness and constipation (reduced peristalsis).',
                'options' => [
                    ['label' => 'a', 'text' => 'Diarrhea', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hematuria', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Moon face and fluid retention', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Weakness and constipation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 4-year-old girl is admitted to rule out leukemia. Which would be the best room assignment?',
                'answer' => 'D. Alone in a private room',
                'explanation' => 'Avoiding exposure to infection requires a private room for a child with possible leukemia.',
                'options' => [
                    ['label' => 'a', 'text' => 'With a 4-year-old girl with rheumatoid arthritis', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'With a 5-year-old boy having a tonsillectomy', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'With a 4-year-old girl who has leukemia', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Alone in a private room', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 2-year-old girl is discharged after treatment for croup. Her father asks what to do if she gets croup again. What\'s the best nursing response?',
                'answer' => 'C. "If she gets another cold, watch for croup. Keep a cool-mist humidifier running, and give lots of clear liquids."',
                'explanation' => 'Croup symptoms may be relieved through adequate hydration and increased humidity. Croup doesn\'t confer immunity.',
                'options' => [
                    ['label' => 'a', 'text' => '"She now has immunity and won\'t get it again."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Come to the ER immediately when she starts coughing."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Watch for croup; use cool-mist humidifier and clear liquids."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Put her crib in the bathroom with hot shower running."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A neonate with tracheoesophageal fistula undergoes repair. Postoperatively, which nursing measure should be implemented first?',
                'answer' => 'D. Change the client\'s position every 2 hours from the back to either side, keeping his head slightly elevated.',
                'explanation' => 'The head should be elevated to facilitate drainage of secretions. The prone position compresses the abdomen.',
                'options' => [
                    ['label' => 'a', 'text' => 'Place prone with head slightly elevated and turned.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Place side-lying with neck hyperextended.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Give first oral feeding with sterile water 24 hours after surgery.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Change position every 2 hours; keep head slightly elevated.', 'is_correct' => 1],
                ]
            ],
[
                'question_text' => 'A 2-year-old client returns from surgery after a bowel resection as a result of Hirschsprung\'s disease. A temporary colostomy is in place. Which immediate postoperative nursing intervention takes priority?',
                'answer' => 'D. Auscultating lung sounds',
                'explanation' => 'Immediately after surgery, the priority nursing intervention is assessing pulmonary function. The surgical dressing shouldn\'t require changing right away. Suctioning should be performed only if the client can\'t maintain a patent airway. Colostomy irrigation isn\'t warranted.',
                'options' => [
                    ['label' => 'a', 'text' => 'Changing the surgical dressing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Suctioning the nasopharynx frequently to remove secretions', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Irrigating the colostomy with 100 ml of normal saline solution', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Auscultating lung sounds', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 2-week-old neonate returned 6 hours ago from surgery to correct pyloric stenosis. Which postoperative nursing interventions are most important?',
                'answer' => 'A. Feeding small amounts frequently, assessing the amount of emesis, and encouraging parental involvement in care',
                'explanation' => 'Small, frequent feedings are resumed 4 to 6 hours after surgery. The amount given each feeding and the interval between the feedings should gradually increase. Occasional emesis is common after surgery, and nurses need to let parents know about this. Parental involvement is a must, both preoperatively and postoperatively, to promote bonding and decrease feelings of guilt.',
                'options' => [
                    ['label' => 'a', 'text' => 'Feeding small amounts frequently, assessing emesis, encouraging parental involvement', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Giving nothing by mouth until wound heals, encouraging parental involvement', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Monitoring intake and output, encouraging parental involvement', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Monitoring hydration status, encouraging parental involvement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 1-month-old neonate is admitted to the hospital after 2 days of diarrhea and vomiting. The neonate is lethargic and has a weak pulse. Which action should be taken first?',
                'answer' => 'C. Initiate I.V. rehydration',
                'explanation' => 'With moderate to severe diarrhea, the first goal is to restore vascular volume as rapidly as possible to prevent or treat shock.',
                'options' => [
                    ['label' => 'a', 'text' => 'Obtain the health history.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Obtain a fuller history of the present illness.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Initiate I.V. rehydration.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 2-month-old neonate with diarrhea and vomiting has been receiving I.V. fluids for the past 24 hours. The specific gravity of the neonate\'s urine is 1.012. What should the nurse do next?',
                'answer' => 'D. Continue the ordered I.V. flow rate.',
                'explanation' => 'The neonate\'s urine specific gravity is within normal limits, indicating that he\'s being adequately hydrated. The other options aren\'t necessary.',
                'options' => [
                    ['label' => 'a', 'text' => 'Check the neonate\'s blood pressure.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Check the specific gravity again as soon as possible.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Notify the physician.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Continue the ordered I.V. flow rate.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 4-year-old male is brought to the ambulatory care clinic for well-child care. His height (37" [94 cm]) and weight (29 lb [13.2 kg]) are below the 5th percentile for his age and sex. What should the nurse do first in evaluating his growth?',
                'answer' => 'A. Compare his growth trends with those of his parents and siblings.',
                'explanation' => 'A child who falls above or below the standard in both height and weight may not be abnormal but may reflect a genetically large or small frame. Comparing a child\'s growth trends with those of parents and siblings is essential in evaluating adequate growth.',
                'options' => [
                    ['label' => 'a', 'text' => 'Compare his growth trends with those of his parents and siblings.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Elicit more history to assess the presence of metabolic disease.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Initiate radiographic assessment to determine bone age.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A mother brings her 15-month-old male child to the ambulatory care clinic for well-child care. He\'s crying and pulling at his left ear, which appears erythematous. Which of the following actions should the nurse take first?',
                'answer' => 'C. Examine the affected ear last in order to minimize distress early in the examination.',
                'explanation' => 'The suggested sequence of a well-child exam changes when the child is in pain. In this case, it\'s preferable to examine the affected area last in order to minimize distress early in the examination and to focus on normal, healthy body parts.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ask the mother to leave the room because her anxiety is increasing the child\'s distress.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Examine the ear with the child supine because this aids visualization of the tympanic membrane.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Examine the affected ear last in order to minimize distress early in the examination.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Examine the left ear first in order to assess what may be physically wrong with the child.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A healthy 6-year-old boy who has never been immunized is brought to the clinic by his mother to "get his shots for school." Which of the following immunizations should the client receive?',
                'answer' => 'D. DPT, OPV, and MMR',
                'explanation' => 'A child over 15 months and under 7 years with no previous immunizations should receive DPT, OPV, and MMR at the first visit.',
                'options' => [
                    ['label' => 'a', 'text' => 'MMR (measles, mumps, rubella)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'DPT and OPV', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hib (Haemophilus influenza type b)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'DPT, OPV, and MMR', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A father brings his 2-year-old male child to the ambulatory care clinic for a routine well-child visit. He has a runny nose and a cough. The nurse examines his musculoskeletal system. Which physical finding would indicate further investigation?',
                'answer' => 'B. Asymmetric or unilateral bowleg',
                'explanation' => 'Asymmetry of body parts is generally a clue to a problem. Unilateral bowleg that\'s present past age 2 may represent a pathologic condition.',
                'options' => [
                    ['label' => 'a', 'text' => 'A broad-based gait', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Asymmetric or unilateral bowleg', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Knock-knee', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Lordosis of the lower spine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following assessments is the most significant finding in a history related to congenital hip dislocation?',
                'answer' => 'B. Breech presentation at birth',
                'explanation' => 'Breech presentation is a factor frequently associated with congenital dislocated hip.',
                'options' => [
                    ['label' => 'a', 'text' => 'The mother\'s activity during the third trimester', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Breech presentation at birth', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The client\'s serum calcium level at birth', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'An Apgar score of 4 at 1 minute and 6 at 5 minutes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Immediately after a 1-year-old client returns from a cardiac catheterization, the nurse notes that the pulse distal to the catheter insertion site is weak. The nurse should take which of the following actions?',
                'answer' => 'D. Record the data on the nursing notes and continue to evaluate.',
                'explanation' => 'The pulse distal to the insertion site may be weak for a few hours but should gradually increase in strength. The physician doesn\'t need to be notified at this time but should be notified if the weak pulse continues for longer than 2 hours.',
                'options' => [
                    ['label' => 'a', 'text' => 'Remove the pressure bandage from the insertion site.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Perform passive exercises on the affected extremity.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Notify the physician of the assessment.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Record the data on the nursing notes and continue to evaluate.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 12-month-old female client is at the clinic for a well-baby checkup. During the oral examination, the nurse discovers that the client\'s teeth are full of caries and that she still uses a bottle. What\'s the nurse\'s most appropriate intervention?',
                'answer' => 'A. Ask the client\'s mother about her knowledge of dental caries and bottle weaning.',
                'explanation' => 'This open-ended question allows the nurse to gather information without attaching blame. Asking the mother about her knowledge is likely to put her on the defensive.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ask the mother about her knowledge of dental caries and bottle weaning.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Tell the mother that caries are caused by laying the neonate down to sleep with a bottle of milk.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ask the mother about the client\'s bedtime routine.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Tell the mother to take the neonate off the bottle and see a dentist right away.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A male client was born with a complete cleft palate and unilateral cleft lip. The client is now 2 months old and has just returned to the unit from the recovery room after cleft lip repair. The recovery room nurse reports that his vital signs have been stable and he now is awake and active. What should be the unit nurse\'s initial intervention?',
                'answer' => 'C. Restrain the client\'s elbows.',
                'explanation' => 'Because the neonate is awake and active, the suture area must be protected. Although vital signs are important, the recovery room nurse reported that they were stable; therefore, the restraints are more important at this time.',
                'options' => [
                    ['label' => 'a', 'text' => 'Take the client\'s vital signs.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Position the client on his abdomen.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Restrain the client\'s elbows.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Administer pain medication to decrease the client\'s activity.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A mother brings her 5-month-old female child to the pediatric clinic. The child has had recurrent middle-ear infections since she was 3 months old. Which of the following areas is most important to assess?',
                'answer' => 'C. Whether the client received all of her prescribed antibiotic at the time of the last infection',
                'explanation' => 'If the client isn\'t receiving her full course of antibiotic therapy, her ear infections will recur; permanent hearing loss or systemic infection may result.',
                'options' => [
                    ['label' => 'a', 'text' => 'How well the client eats', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The client\'s weight gain since her last visit', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Whether the client received all of her prescribed antibiotic at the time of the last infection', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The client\'s temperature', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A mother calls the hospital emergency department, sobbing that her 3-year-old male child has swallowed some acetaminophen (Tylenol). In assessing the situation, the nurse\'s first priority is to learn:',
                'answer' => 'D. The number and strength of the acetaminophen tablets ingested.',
                'explanation' => 'Initial assessment requires finding out how much acetaminophen the child has ingested to determine whether the amount is toxic for his age and weight.',
                'options' => [
                    ['label' => 'a', 'text' => 'How the child was able to gain access to the acetaminophen.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Whether the child is complaining of right upper quadrant abdominal tenderness.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Whether the child looks jaundiced.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The number and strength of the acetaminophen tablets ingested.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following positions is most appropriate for a neonate with congenital hip dislocation?',
                'answer' => 'D. Prone position with hips abducted',
                'explanation' => 'Abduction places the femoral head into the acetabulum for correct alignment.',
                'options' => [
                    ['label' => 'a', 'text' => 'Semi-Fowler\'s with both legs flexed', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Legs adducted with head elevated', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Swaddled in a baby carrier', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Prone position with hips abducted', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 12-year-old boy with cystic fibrosis (CF) is tested for duodenal enzyme activity. Measurements reveal that he\'s deficient in trypsin. To replace the absent pancreatic enzyme, pancrelipase (Pancrease) is prescribed. The nurse should teach the client and parents that pancrelipase should be taken under what conditions?',
                'answer' => 'C. With meals and snacks',
                'explanation' => 'Trypsin is absent in over 80% of clients with CF. Pancreatic enzyme replacement is given with all meals and snacks to help digest food.',
                'options' => [
                    ['label' => 'a', 'text' => 'On an empty stomach', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Between meals', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'With meals and snacks', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'At bedtime', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 1-year-old male is diagnosed with a congenital cardiac defect after cardiac catheterization. His parents have expressed concern about activities at home. Which is the best response by the nurse when teaching these parents?',
                'answer' => 'B. "Allow him to play and be active as long as he doesn\'t get fatigued."',
                'explanation' => 'Parents should promote normality within the limits of the child\'s condition. The child needs to have appropriate limits and discipline.',
                'options' => [
                    ['label' => 'a', 'text' => '"You\'ll have to establish strict discipline so that he learns what he can\'t do."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Allow him to play and be active as long as he doesn\'t get fatigued."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"He\'ll only be able to play by himself."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Discipline and limit-setting need to be relaxed to reduce his stress and crying."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 7-month-old boy has a congenitally displaced hip despite having been in a Frejka splint for 10 weeks. He\'s placed in a spica cast in a position of external rotation. Which of the following instructions is most important to emphasize in teaching his parents how to care for him at home?',
                'answer' => 'D. Rock and cuddle him often.',
                'explanation' => 'Appropriate stimulation is needed to meet developmental needs. Holding, rocking, and cuddling help meet these needs by making the client feel cared for and secure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Avoid having plastic touch the edges of the cast.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Powder his perineal area with a medicated powder after each diaper change.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Check his circulation in both feet every hour.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Rock and cuddle him often.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 3-year-old boy is having the third and final surgery to repair severe hypospadias. He returns from surgery with an I.V. of D5W at 40 ml/hour, an indwelling urinary catheter to straight drainage, and orders for diet as tolerated and pain medication as needed. Which action would be best for the nurse to take in order to prevent separation of the incision?',
                'answer' => 'B. Elevate the scrotal sac on a folded sheepskin.',
                'explanation' => 'Elevation of the affected area on a Bellevue bridge or similar structure helps avert separation of the suture line by preventing dependent edema.',
                'options' => [
                    ['label' => 'a', 'text' => 'Place him in semi-Fowler\'s position.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Elevate the scrotal sac on a folded sheepskin.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Use restraints as needed to keep him from touching the area.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Clean the area every 2 hours with diluted hydrogen peroxide.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'After a computed tomography (CT) scan, a lumbar puncture for spinal fluid collection is performed on a 2-year-old with bacterial meningitis. The lumbar puncture shouldn\'t be performed if increased intracranial pressure (ICP) is reported in the CT scan in order to prevent:',
                'answer' => 'A. Herniation of the brain stem.',
                'explanation' => 'Removal of spinal fluid in the presence of increased ICP can cause downward displacement of the brain and damage tissue.',
                'options' => [
                    ['label' => 'a', 'text' => 'Herniation of the brain stem.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The spread of organisms in the spinal fluid.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Traumatizing the child with additional testing.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Glucose removal from the already glucose-depleted spinal fluid.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 3-year-old girl is brought to the emergency department by her father, who found her playing with an empty bottle of acetaminophen. The child said she had swallowed "a lot of the pills to help her feel better." The nurse explains that she must try to empty the child\'s stomach of the drug by inserting a nasogastric (NG) tube. Which of the following measuring techniques would best ensure the correct tube length?',
                'answer' => 'A. Measure from the tip of the nose to the earlobe and, from there, to the end of the xiphoid process.',
                'explanation' => 'Correct measurements for the length of an NG tube would be from the tip of the nose to the earlobe and, then, from the earlobe to the end of the xiphoid.',
                'options' => [
                    ['label' => 'a', 'text' => 'Nose to earlobe to end of xiphoid process.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Earlobe to xiphoid process, multiply by 2.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Nose to umbilicus.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Nose to umbilicus, multiply by 2.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 6-year-old girl has been hospitalized with rheumatic fever for 4 weeks. Her symptoms have gradually subsided, and she\'s now ready for discharge. Which of the following plans for her health care is most important for her future well-being?',
                'answer' => 'C. Arrange for the administration of prophylactic antibiotics to prevent a recurrence of rheumatic fever.',
                'explanation' => 'Children who have had rheumatic fever are more susceptible to contract it again. Prophylactic antibiotics are typically maintained for at least 5 years.',
                'options' => [
                    ['label' => 'a', 'text' => 'Arrange for her to return to school as soon as possible.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encourage unrestricted physical activity.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Arrange for prophylactic antibiotics to prevent recurrence.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Maintain seizure precautions, as CNS involvement may persist.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A child with sickle cell anemia is being discharged after treatment for a crisis. Which instructions for avoiding future crises should the nurse provide to the client and his family? Select all that apply.',
                'answer' => 'B. Drink plenty of fluids.\nD. Report a sore throat to an adult immediately.\nF. Wash hands before meals and after playing.',
                'explanation' => 'Fluids should be encouraged to prevent stasis. Sore throats and other cold symptoms should be promptly reported because they may indicate infection. Children with sickle cell anemia should learn proper hand-washing techniques.',
                'options' => [
                    ['label' => 'a', 'text' => 'Avoid foods high in folic acid.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Drink plenty of fluids.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Use cold packs to relieve joint pain.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Report a sore throat to an adult immediately.', 'is_correct' => 1],
                    ['label' => 'e', 'text' => 'Restrict activity to quiet board games.', 'is_correct' => 0],
                    ['label' => 'f', 'text' => 'Wash hands before meals and after playing.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is preparing to administer the first dose of tobramycin (Nebcin) to an adolescent with cystic fibrosis. The order is for 3 mg/kg I.V. daily in three divided doses. The client weighs 95 lb. How many milligrams should the nurse administer per dose?',
                'answer' => '43.2 mg',
                'explanation' => 'Convert 95 lb to kg: 95 / 2.2 = 43.2 kg. Daily dose: 43.2 kg × 3 mg/kg = 129.6 mg. Divided dose: 129.6 mg / 3 = 43.2 mg per dose.',
                'options' => [
                    ['label' => 'a', 'text' => '129.6 mg', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '43.2 mg', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '95 mg', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '32.4 mg', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is admitted to the labor and delivery department in preterm labor. To help manage preterm labor the nurse would expect to administer:',
                'answer' => 'A. Ritodrine (Yutopar).',
                'explanation' => 'Ritodrine reduces frequency and intensity of uterine contractions by stimulating B2-adrenergic receptors in the uterine smooth muscle. It\'s the drug of choice when trying to inhibit labor.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ritodrine (Yutopar)', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Bromocriptine (Parlodel)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Magnesium sulfate', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Betamethasone (Celestone)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with mild active bleeding from placenta previa. Which assessment factor indicates that an emergency cesarean section may be necessary?',
                'answer' => 'C. Fetal heart rate of 80 beats/minute',
                'explanation' => 'A drop in fetal heart rate signals fetal distress and may indicate the need for a cesarean section to prevent neonatal death.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increased maternal blood pressure of 150/90 mm Hg', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Decreased amount of vaginal bleeding', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Fetal heart rate of 80 beats/minute', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Maternal heart rate of 65 beats/minute', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assessment of a pregnant client reveals that she feels very anxious because of a lack of knowledge about giving birth. The client is in her second trimester. Which nursing intervention is most appropriate for this client?',
                'answer' => 'A. Provide her with the information and teach her the skills she\'ll need to understand and cope during birth.',
                'explanation' => 'Because the client is in her second trimester, the nurse has ample time to establish a trusting relationship with her and to teach her in a style that fits her needs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Provide her with information and teach skills for birth.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Provide her with written information about the birthing process.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Have a more experienced pregnant woman assist her.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Do nothing in hopes that she\'ll begin coping.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a pregnant woman in the clinic. In the course of the assessment, the nurse learns that this woman smokes one pack of cigarettes per day. The first step the nurse should take to help the woman stop smoking is to:',
                'answer' => 'A. Assess the client\'s readiness to stop.',
                'explanation' => 'Before planning any intervention with a client who smokes, it\'s essential to determine whether the client is willing or ready to stop smoking.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assess the client\'s readiness to stop.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Suggest reducing the daily number of cigarettes by one-half.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Provide the telephone number of a smoking cessation program.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Help the client develop a plan to stop.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is recording an Apgar score for a neonate. The nurse should assess:',
                'answer' => 'B. Heart rate, respiratory effort, reflex irritability, and color.',
                'explanation' => 'When recording an Apgar score for a neonate, the nurse should assess heart rate, respiratory effort, reflex irritability, and color. The neonate\'s temperature and sucking reflex are not components of the Apgar score.',
                'options' => [
                    ['label' => 'a', 'text' => 'Heart rate, respiratory effort, temperature, reflex irritability, and color', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Heart rate, respiratory effort, reflex irritability, and color', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Heart rate, respiratory effort, temperature, and color', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Heart rate, respiratory effort, temperature, sucking reflex, and color', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching the mother of a neonate about the importance of immunizations. The nurse should teach her that active immunity:',
                'answer' => 'C. Results from exposure of an antigen through immunization or disease contact.',
                'explanation' => 'Active immunity results from direct exposure of an antigen by immunization or disease exposure. Passive immunity occurs from antibody transmission and is temporary.',
                'options' => [
                    ['label' => 'a', 'text' => 'Develops rapidly and is temporary.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Occurs by antibody transmission.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Results from exposure of an antigen through immunization or disease contact.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'May be transferred by mother to neonate.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When evaluating a client\'s knowledge of symptoms to report during her pregnancy, which statement would indicate to the nurse that the client understands the information given to her?',
                'answer' => 'B. "If I have blurred or double vision, I should call the clinic immediately."',
                'explanation' => 'Blurred or double vision may indicate hypertension or preeclampsia and should be reported immediately.',
                'options' => [
                    ['label' => 'a', 'text' => '"I\'ll report increased frequency of urination."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"If I have blurred or double vision, I should call the clinic immediately."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"If I feel tired after resting, I should report it immediately."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Nausea should be reported immediately."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse has a client at 30 weeks\' gestation who has tested positive for the human immunodeficiency virus (HIV). What should the nurse tell the client when she says that she wants to breast-feed her neonate?',
                'answer' => 'D. Discourage breast-feeding because HIV can be transmitted through breast milk.',
                'explanation' => 'Transmission of HIV can occur through breast milk, so breast-feeding should be discouraged in this case.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encourage breast-feeding so that she can get her rest.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encourage breast-feeding because it\'s healthier for the neonate.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Encourage breast-feeding to facilitate bonding.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Discourage breast-feeding because HIV can be transmitted through breast milk.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A neonate of a client with type 1 diabetes mellitus is at high risk for hypoglycemia. An initial sign the nurse should recognize as indicating hypoglycemia in a neonate is:',
                'answer' => 'C. Lethargy.',
                'explanation' => 'Lethargy in the neonate may be seen with hypoglycemia because of a lack of glucose in the nerve cells.',
                'options' => [
                    ['label' => 'a', 'text' => 'Peripheral acrocyanosis', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bradycardia', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Lethargy', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Jaundice', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a neonate. When maternal estrogen has been transferred to the fetus, which sign will the nurse see in the neonate?',
                'answer' => 'B. Enlarged breast tissue',
                'explanation' => 'It\'s common to see enlarged breast tissue in both male and female neonates in their first few days of life due to maternal estrogen transmitted to the fetus.',
                'options' => [
                    ['label' => 'a', 'text' => 'Weak sucking response', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Enlarged breast tissue', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Soft skin', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Vernix caseosa', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 20-year-old female\'s pregnancy is confirmed at a clinic. She says her husband will be excited but she\'s concerned because she isn\'t excited. She fears this may mean she\'ll be a bad mother. The nurse should respond by:',
                'answer' => 'B. Telling her such feelings are normal in the beginning of pregnancy.',
                'explanation' => 'Misgivings and fears are common in the beginning of pregnancy. It doesn\'t necessarily mean that she requires counseling at this time.',
                'options' => [
                    ['label' => 'a', 'text' => 'Referring her to counseling.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Telling her such feelings are normal in the beginning of pregnancy.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Exploring her feelings.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Recommending she talk her feelings over with her husband.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A woman who is 10 weeks pregnant tells the nurse that she\'s worried about her fatigue and frequent urination. The nurse should:',
                'answer' => 'A. Recognize these as normal early pregnancy signs and symptoms.',
                'explanation' => 'Fatigue and frequent urination are early signs and symptoms of pregnancy that may continue through the first trimester.',
                'options' => [
                    ['label' => 'a', 'text' => 'Recognize these as normal early pregnancy signs and symptoms.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Question her further about these signs and symptoms.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tell her that she\'ll need blood work and urinalysis.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Tell her that she may be excessively worried.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with hypotonic labor dysfunction has been started on oxytocin (Pitocin). Despite adequate contractions, the fetus doesn\'t descend lower than 0 station. The physician recommends cesarean delivery. The client and her husband are confused because she had given birth previously to an average-size neonate. They ask several questions about cesarean birth. What would be the most accurate nursing diagnosis for this client?',
                'answer' => 'B. Anxiety related to lack of knowledge about the need for cesarean birth',
                'explanation' => 'The couple\'s questions indicate their lack of knowledge. Anxiety is expected because a cesarean delivery was unplanned.',
                'options' => [
                    ['label' => 'a', 'text' => 'Anger related to loss of planned birth experience', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Anxiety related to lack of knowledge about the need for cesarean birth', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Acute pain related to long, unproductive labor', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Fear related to the unknown', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing care for a pregnant woman. The woman asks the nurse how she can best deal with her fatigue. The nurse should instruct her to:',
                'answer' => 'B. Try to get more rest by going to bed earlier.',
                'explanation' => 'She should listen to the body\'s way of telling her that she needs more rest and try going to bed earlier. Sleeping pills shouldn\'t be consumed prenatally.',
                'options' => [
                    ['label' => 'a', 'text' => 'Take sleeping pills for a restful night\'s sleep.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Try to get more rest by going to bed earlier.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Take her prenatal vitamins.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Not worry because the fatigue will go away soon.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing care for a pregnant 16-year-old client. The client says that she\'s concerned she may gain too much weight and wants to start dieting. The nurse should respond by saying:',
                'answer' => 'C. "Nutrition is important because depriving your baby of nutrients can cause developmental and growth problems."',
                'explanation' => 'Depriving the developing fetus of nutrients can cause serious problems, and the nurse should discuss this with the client.',
                'options' => [
                    ['label' => 'a', 'text' => '"Now isn\'t a good time to begin dieting because you are eating for two."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Let\'s explore your feelings further."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Nutrition is important because depriving your baby of nutrients can cause problems."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"The prenatal vitamins should ensure the baby gets all the necessary nutrients."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing care for a pregnant client in her second trimester. Glucose tolerance test results show a blood glucose level of 160 mg/dl. The nurse should anticipate that the client will need to:',
                'answer' => 'D. Be taught about diet.',
                'explanation' => 'The client\'s blood glucose level should be controlled initially by diet and exercise, rather than insulin. Oral antidiabetic drugs aren\'t used in pregnant females.',
                'options' => [
                    ['label' => 'a', 'text' => 'Start using insulin.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Start taking an oral antidiabetic drug.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Monitor her urine for glucose.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Be taught about diet.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is providing care for a pregnant client with gestational diabetes. The client asks the nurse if her gestational diabetes will affect her delivery. The nurse should know that:',
                'answer' => 'A. The delivery may need to be induced early.',
                'explanation' => 'Early induction or early cesarean delivery are possibilities if the mother has diabetes and euglycemia hasn\'t been maintained during pregnancy.',
                'options' => [
                    ['label' => 'a', 'text' => 'The delivery may need to be induced early.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The delivery must be by cesarean.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The mother will carry to term safely.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It\'s too early to tell.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A newly pregnant woman tells the nurse that she hasn\'t been taking her prenatal vitamins because they make her nauseated. In addition to stressing the importance of taking the vitamins, the nurse should advise the client to:',
                'answer' => 'B. Take the vitamin on a full stomach.',
                'explanation' => 'Prenatal vitamins commonly cause nausea and taking them on a full stomach may curb this. The vitamins may be taken at night, rather than in the morning, to reduce nausea.',
                'options' => [
                    ['label' => 'a', 'text' => 'Switch brands.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Take the vitamin on a full stomach.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Take the vitamin with orange juice for better absorption.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Take the vitamin first thing in the morning.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A neonate born 2 hours ago has just arrived in the nursery. Which nursing measure will prevent the neonate from losing heat due to evaporation?',
                'answer' => 'D. Drying him thoroughly after a bath',
                'explanation' => 'Neonates lose heat through evaporation as liquid is converted to a vapor. Drying a neonate after birth and following a bath prevents heat loss caused by evaporation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Keeping him away from drafts', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Putting a blanket between him and cold surfaces', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Putting a cap on his head', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Drying him thoroughly after a bath', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a neonate with a myelomeningocele. The priority nursing care of a neonate with a myelomeningocele is primarily directed toward:',
                'answer' => 'B. Preventing infection.',
                'explanation' => 'The nurse needs to provide special care to the neural tube sac to prevent infection. Allowing the sac to dry could result in cracks that allow microorganisms to enter.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ensuring adequate nutrition', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Preventing infection', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Promoting neural tube sac drainage', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Conserving body heat', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is conducting a neonate assessment of a boy, born 3 hours earlier. Which assessment would make the nurse suspect a congenital hip dislocation?',
                'answer' => 'B. Unequal gluteal folds',
                'explanation' => 'Unequal gluteal folds are signs of congenital hip dislocation. Other signs include unequal thighs, limited adduction of the affected side, and shortening of the limb on the affected side.',
                'options' => [
                    ['label' => 'a', 'text' => 'Limited abduction of the affected leg', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Unequal gluteal folds', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Lengthening of the limb on the affected side', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Crepitus of the affected hip on movement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse has been teaching a new mother how to feed her infant son who was born with a cleft lip and palate. Which action by the mother would indicate that the teaching has been successful?',
                'answer' => 'D. Burping the neonate frequently',
                'explanation' => 'Because a neonate with a cleft lip and palate can\'t grasp a nipple securely, he may swallow a large amount of air during feedings and, therefore, require frequent burping.',
                'options' => [
                    ['label' => 'a', 'text' => 'Placing the neonate flat during feedings', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Providing fluids with a small spoon', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Placing the nipple in the cleft palate', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Burping the neonate frequently', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client who is 34 weeks pregnant is experiencing bleeding caused by placenta previa. The fetal heart sounds are normal, and the client isn\'t in labor. Which nursing intervention should the nurse perform?',
                'answer' => 'C. Monitor the amount of vaginal blood loss.',
                'explanation' => 'Estimate the amount of blood loss by such measures as weighing perineal pads or counting the amount of pads saturated over a period of time. A pelvic examination should never be performed when placenta previa is suspected.',
                'options' => [
                    ['label' => 'a', 'text' => 'Allow the client to ambulate with assistance.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Perform a vaginal examination to check for cervical dilation.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Monitor the amount of vaginal blood loss.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Notify the physician for a fetal heart rate of 130 beats/minute.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse in a prenatal clinic is assessing a 28-year-old who is 24 weeks pregnant. Which findings would lead this nurse to suspect that the client has mild preeclampsia?',
                'answer' => 'D. Hypertension, edema, proteinuria',
                'explanation' => 'The typical findings of mild preeclampsia are hypertension, edema, and proteinuria. Abdominal pain, blurry vision, and reduced urine output are signs of severe preeclampsia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Glycosuria, hypertension, seizures', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hematuria, blurry vision, reduced urine output', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Burning on urination, hypotension, abdominal pain', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hypertension, edema, proteinuria', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client who is 24 weeks pregnant and diagnosed with preeclampsia is sent home with orders for bed rest and a referral for home health visits by a community health nurse. Which comment made by the client should indicate to the nurse that the client understands the reasons for home health visits?',
                'answer' => 'C. "The community health nurse will check me and my baby and talk with my physician."',
                'explanation' => 'Community health nurses provide skilled nursing care, such as assessing and monitoring blood pressure, providing treatments and education, and communicating with the physician.',
                'options' => [
                    ['label' => 'a', 'text' => '"The community health nurse will help fix my meals."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"The community health nurse will give me my antihypertensive medication."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"The community health nurse will check me and my baby and talk with my physician."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"The community health nurse will give me prenatal care so that I won\'t have to see my physician."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client who is 12 weeks pregnant is complaining of severe left lower quadrant pain and vaginal spotting. She\'s admitted for treatment of an ectopic pregnancy. Which nursing diagnosis takes the highest priority?',
                'answer' => 'A. Risk for deficient fluid volume',
                'explanation' => 'A ruptured ectopic pregnancy is a medical emergency due to the large quantity of blood that may be lost. Shock may develop from blood loss, and large quantities of I.V. fluids are needed to restore intravascular volume.',
                'options' => [
                    ['label' => 'a', 'text' => 'Risk for deficient fluid volume', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Anxiety', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Acute pain', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Impaired gas exchange', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client delivered a healthy full-term baby girl 2 hours ago by cesarean delivery. When assessing this client, which finding requires immediate nursing action?',
                'answer' => 'A. Tachycardia and hypotension',
                'explanation' => 'A rising pulse rate and falling blood pressure may be signs of hemorrhage.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tachycardia and hypotension', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Gush of vaginal blood when she stands up', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Blood stain 2" (5.1 cm) in diameter on the abdominal dressing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Complaints of abdominal pain', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse in the nursery is preparing to perform phenylketonuria (PKU) testing. Which neonate is ready for the nurse to test?',
                'answer' => 'B. A 2-day-old neonate who has been breast-fed',
                'explanation' => 'To test for PKU, a neonate must have had a sufficient intake of phenylalanine through the ingestion of either formula or breast milk for at least 2 days.',
                'options' => [
                    ['label' => 'a', 'text' => 'A 3-day-old neonate who has been fed I.V. since birth', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A 2-day-old neonate who has been breast-fed', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'A 1-day-old neonate receiving formula', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A breast-fed neonate being discharged within 24 hours of birth', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A boy is born 8 weeks premature. At birth, he has no spontaneous respirations but is successfully resuscitated. Within several hours he develops respiratory grunting, cyanosis, tachypnea, nasal flaring, and retractions. He\'s diagnosed with respiratory distress syndrome, intubated, and placed on a ventilator. Which nursing action should be included in the neonate\'s care plan to prevent retinopathy of prematurity?',
                'answer' => 'C. Monitor partial pressure of oxygen (PaO2) levels.',
                'explanation' => 'Monitoring PaO2 levels and reducing the oxygen concentration to keep PaO2 within normal limits reduces the risk of retinopathy of prematurity in a premature neonate receiving oxygen.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cover his eyes while receiving oxygen.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Keep his body temperature low.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Monitor PaO2 levels.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Humidify the oxygen.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client who is 28 weeks pregnant and has gestational diabetes how to control her blood glucose levels. Diet therapy alone has been unsuccessful in controlling her blood glucose levels, so she has started insulin therapy. The nurse should consider the teaching effective when the client says:',
                'answer' => 'B. "I need to use insulin each day."',
                'explanation' => 'When dietary treatment for gestational diabetes is unsuccessful, insulin therapy is started and the client will need daily doses.',
                'options' => [
                    ['label' => 'a', 'text' => '"I won\'t use insulin if I\'m sick."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I need to use insulin each day."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"If I give myself an insulin injection, I don\'t need to watch what I eat."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I\'ll monitor my blood glucose levels twice a week."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client\'s gestational diabetes is poorly controlled throughout her pregnancy. She goes into labor at 38 weeks and delivers a boy. Which priority intervention should be included in the care plan for the neonate during his first 24 hours?',
                'answer' => 'C. Provide frequent early feedings with formula.',
                'explanation' => 'Frequent, early feedings with formula can prevent hypoglycemia. Insulin shouldn\'t be administered because the neonate of a mother with diabetes is at risk for hypoglycemia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Administer insulin subcutaneously.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Administer a bolus of glucose I.V.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Provide frequent early feedings with formula.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Avoid oral feedings.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 28-year-old woman gave birth 1 hour ago to a full-term baby boy. Which finding should the nurse expect when palpating the client\'s fundus?',
                'answer' => 'C. Firm, at the level of the umbilicus',
                'explanation' => 'Within 1 hour after delivery, the fundus should be firm and at the level of the umbilicus. A soft or boggy fundus isn\'t contracting well and places the postpartum woman at risk for hemorrhage.',
                'options' => [
                    ['label' => 'a', 'text' => 'Soft, at the level of the umbilicus', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Firm, 1.9 cm below the umbilicus', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Firm, at the level of the umbilicus', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Boggy, midway between the umbilicus and symphysis pubis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which finding is considered normal in a neonate during the first few days after birth?',
                'answer' => 'C. Weight loss then return to birth weight',
                'explanation' => 'Babies lose approximately 10% of their birth weight during the first 3 or 4 days, due to the loss of excess extracellular fluids and meconium as well as limited oral intake. Return to birth weight should occur within 10 days after birth.',
                'options' => [
                    ['label' => 'a', 'text' => 'Weight loss of 25%', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Birth weight of 2,000 to 2,500 g', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Weight loss then return to birth weight', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Weight gain of 25%', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The mother of a neonate expresses concern about how she\'ll continue to breast-feed when she returns to work in 6 weeks. What\'s the best response by the nurse?',
                'answer' => 'D. "You can continue breast-feeding after you go back to work. You can pump your breasts and put the milk in a bottle."',
                'explanation' => 'Breast-feeding should continue for the first 6 months after birth when possible. Breast milk can be pumped at work to give to the neonate at daycare.',
                'options' => [
                    ['label' => 'a', 'text' => '"Why don\'t you wait and see how things go?"', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Let your daycare provider give formula and breast-feed when you\'re home."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Your baby won\'t need breast-feeding by then, so switch to formula."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"You can continue breast-feeding. Pump your breasts and put the milk in a bottle."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Early detection of an ectopic pregnancy is paramount in preventing a life-threatening rupture. Which symptoms should alert the nurse to the possibility of an ectopic pregnancy?',
                'answer' => 'A. Abdominal pain, vaginal bleeding, and a positive pregnancy test',
                'explanation' => 'Abdominal pain, vaginal bleeding, and a positive pregnancy test are cardinal signs of an ectopic pregnancy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Abdominal pain, vaginal bleeding, positive pregnancy test', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Hyperemesis and weight loss', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Amenorrhea and a negative pregnancy test', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Copious clear mucus discharge and prolonged epigastric pain', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The client has just given birth to her first child, a healthy, full-term baby girl. The client is Rho (D)-negative and her neonate is Rh-positive. What intervention will be performed to reduce the risk of Rh incompatibility?',
                'answer' => 'B. Administration of Rho (D) Immune Globulin I.M. to the mother within 72 hours',
                'explanation' => 'When a mother is Rho (D)-negative and a neonate is Rh-positive, the mother forms antibodies against the D antigen. If the mother receives an injection of Rho (D) Immune Globulin within 72 hours, no antibodies will be formed.',
                'options' => [
                    ['label' => 'a', 'text' => 'Administration of Rho (D) Immune Globulin I.M. to the neonate within 72 hours', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Administration of Rho (D) Immune Globulin I.M. to the mother within 72 hours', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Injection of Rho (D) Immune Globulin to the mother during her 6 week follow-up visit', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Administration of Rho (D) Immune Globulin I.M. to the mother within 3 months', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'On the 9th postpartum day, a client breast-feeding her neonate experiences pain, redness, and swelling of her left breast. She\'s diagnosed with mastitis. The nurse teaching the client how to care for her infected breast should include which information?',
                'answer' => 'D. Use a warm moist compress over the painful area.',
                'explanation' => 'Warm, moist compresses will reduce inflammation and edema of the infected breast tissue. Antibiotics must be taken for the full course of therapy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Wear a loose-fitting bra to avoid constricting the milk ducts.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Stop breast-feeding permanently.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Take antibiotics until the pain is relieved.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Use a warm moist compress over the painful area.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse teaches a postpartum client about breast-feeding. Which statement best indicates that the client knows how to avoid breast engorgement?',
                'answer' => 'B. "I\'ll breast-feed every 1 to 3 hours."',
                'explanation' => 'Frequent breast-feeding keeps the breasts relatively empty and increases circulation, thereby helping to remove fluid that may lead to engorgement.',
                'options' => [
                    ['label' => 'a', 'text' => '"I\'ll apply warm, moist compresses to my breasts."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I\'ll breast-feed every 1 to 3 hours."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"I\'ll use an electric breast pump."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I\'ll wear a bra 24 hours per day."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client who gave birth yesterday. Where should the nurse expect to find the top of the client\'s fundus?',
                'answer' => 'B. One fingerbreadth below the umbilicus',
                'explanation' => 'After a client gives birth, the height of her fundus should decrease about one fingerbreadth (about 1 cm) each day. By the end of the first postpartum day, the fundus should be one fingerbreadth below the umbilicus.',
                'options' => [
                    ['label' => 'a', 'text' => 'One fingerbreadth above the umbilicus', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'One fingerbreadth below the umbilicus', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'At the level of the umbilicus', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Below the symphysis pubis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is helping to prepare a client for discharge following childbirth. During a teaching session, the nurse instructs the client to do Kegel exercises. What\'s the purpose of these exercises?',
                'answer' => 'D. To strengthen the perineal muscles',
                'explanation' => 'Kegel exercises strengthen and increase the elasticity of the pubococcygeus muscle, which is the main perineal muscle. They also improve vaginal tone and help prevent stress incontinence and hemorrhoids.',
                'options' => [
                    ['label' => 'a', 'text' => 'To prevent urine retention', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To relieve lower back pain', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To tone the abdominal muscles', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To strengthen the perineal muscles', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is using Doppler ultrasound to assess a pregnant woman. When should the nurse expect to hear fetal heart tones?',
                'answer' => 'B. 11 weeks',
                'explanation' => 'Using Doppler ultrasound, fetal heart tones may be heard as early as the 11th week of pregnancy.',
                'options' => [
                    ['label' => 'a', 'text' => '7 weeks', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '11 weeks', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '17 weeks', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '21 weeks', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is planning care for a 16-year-old client in the prenatal clinic. Adolescents are prone to which complication during pregnancy?',
                'answer' => 'A. Iron deficiency anemia',
                'explanation' => 'Iron deficiency anemia is a common complication of adolescent pregnancies. Adolescent girls may already be anemic. The need for iron during pregnancy compounds the anemia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Iron deficiency anemia', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Varicosities', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Nausea and vomiting', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Gestational diabetes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a 16-year-old pregnant client. The client is taking an iron supplement. What should this client drink to increase the absorption of iron?',
                'answer' => 'D. A glass of orange juice',
                'explanation' => 'Increasing vitamin C enhances the absorption of iron supplements. Taking an iron supplement with milk, tea, or an antacid reduces the absorption of iron.',
                'options' => [
                    ['label' => 'a', 'text' => 'A glass of milk', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A cup of hot tea', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A liquid antacid', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A glass of orange juice', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who is on ritodrine therapy to halt premature labor. What condition indicates an adverse reaction to ritodrine therapy?',
                'answer' => 'B. Crackles',
                'explanation' => 'Use of ritodrine can lead to pulmonary edema. Therefore, the nurse should assess for crackles and dyspnea.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hypoglycemia', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Crackles', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Bradycardia', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hyperkalemia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client in her 34th week of pregnancy who wears an external monitor. Which statement by the client would indicate an understanding of the nurse\'s teaching?',
                'answer' => 'C. "I can lie in any comfortable position, but I should stay off my back."',
                'explanation' => 'A woman with an external monitor should lie in the position that\'s most comfortable to her, although the supine position should be discouraged.',
                'options' => [
                    ['label' => 'a', 'text' => '"I\'ll need to lie perfectly still."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"You won\'t need to come in and check on me while I\'m wearing this monitor."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I can lie in any comfortable position, but I should stay off my back."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"I know that the external monitor increases my risk of a uterine infection."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is developing a care plan for a client in her 34th week of gestation who is experiencing premature labor. What nonpharmacologic intervention should the plan include to halt premature labor?',
                'answer' => 'C. Promoting adequate hydration',
                'explanation' => 'Providing adequate hydration to the woman in premature labor may help halt contractions. The client should be placed on bed rest so that the fetus exerts less pressure on the cervix.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encouraging ambulation', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Serving a nutritious diet', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Promoting adequate hydration', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Performing nipple stimulation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client treated for premature labor is ready for discharge. Which instruction should the nurse include in the discharge teaching plan?',
                'answer' => 'A. Report a heart rate greater than 120 beats/minute to the physician.',
                'explanation' => 'Because terbutaline can cause tachycardia, the woman should be taught to monitor her radial pulse and call the physician for a heart rate greater than 120 beats/minute.',
                'options' => [
                    ['label' => 'a', 'text' => 'Report a heart rate greater than 120 beats/minute.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Take terbutaline every 4 hours, during waking hours only.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Call the physician if the fetus moves 10 times in 1 hour.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Increase activity daily if not fatigued.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client in labor. Which assessment finding indicates fetal distress?',
                'answer' => 'D. Fetal blood pH less than 7.20',
                'explanation' => 'A fetal blood pH less than 7.20 is an indication of fetal hypoxia. During labor, a fetal pH range of 7.20 to 7.30 is considered normal.',
                'options' => [
                    ['label' => 'a', 'text' => 'Lack of meconium staining', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Early decelerations in fetal heart rate during contractions', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'An increase in fetal heart rate with fetal scalp stimulation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Fetal blood pH less than 7.20', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a woman in labor. Her cervix is dilated 8 cm. Her contractions are occurring every 2 minutes. She\'s irritable and in considerable pain. What type of breathing should the nurse instruct the woman to use during the peak of a contraction?',
                'answer' => 'B. Shallow chest breathing',
                'explanation' => 'Shallow chest breathing is used during the peak of a contraction during the transitional phase of labor. Deep breathing can cause a woman to hyperventilate.',
                'options' => [
                    ['label' => 'a', 'text' => 'Deep breathing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Shallow chest breathing', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Deep, cleansing breaths', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Chest panting', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a woman receiving a lumbar epidural anesthetic block to control labor pain. What should the nurse do to prevent hypotension?',
                'answer' => 'D. Ensure adequate hydration before the anesthetic is administered.',
                'explanation' => 'Because the woman is in a state of relative hypovolemia, administering fluids I.V. before the epidural anesthetic is given may prevent hypotension.',
                'options' => [
                    ['label' => 'a', 'text' => 'Administer ephedrine to raise her blood pressure.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Administer oxygen using a mask.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Place the woman flat on her back with her legs raised.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ensure adequate hydration before the anesthetic is administered.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A woman in labor shouts to the nurse, "My baby is coming right now! I feel like I have to push!" An immediate nursing assessment reveals that the head of the fetus is crowning. After asking another staff member to notify the physician and setting up for delivery, which nursing intervention is most appropriate?',
                'answer' => 'C. Applying gentle pressure to the neonate\'s head as it\'s delivered',
                'explanation' => 'Gentle pressure applied to the neonate\'s head as it\'s delivered prevents rapid expulsion, which can cause brain damage to the neonate and perineal tearing in the mother.',
                'options' => [
                    ['label' => 'a', 'text' => 'Gently pulling at the neonate\'s head as it\'s delivered', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Holding the neonate\'s head back until the physician arrives', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Applying gentle pressure to the neonate\'s head as it\'s delivered', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Placing the mother in a Trendelenburg position until the physician arrives', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who is in labor. The physician still isn\'t present. After the neonate\'s head is delivered, which nursing intervention would be most appropriate?',
                'answer' => 'A. Checking for the umbilical cord around the neonate\'s neck',
                'explanation' => 'After the neonate\'s head is delivered, the nurse should check for the cord around the neonate\'s neck. If the cord is around the neck, it should be gently lifted over the neonate\'s head.',
                'options' => [
                    ['label' => 'a', 'text' => 'Checking for the umbilical cord around the neonate\'s neck', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Placing antibiotic ointment in the neonate\'s eyes', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Turning the neonate\'s head to the side, to drain secretions', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Assessing the neonate for respirations', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client during the first postpartum day. The client asks the nurse how to relieve pain from her episiotomy. What should the nurse instruct the woman to do?',
                'answer' => 'A. Apply an ice pack to her perineum.',
                'explanation' => 'A cold pack applied to an episiotomy during the first 24 hours after delivery may reduce edema and tension on the incision line, thereby reducing pain.',
                'options' => [
                    ['label' => 'a', 'text' => 'Apply an ice pack to her perineum.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Take a Sitz bath.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Perform perineal care after voiding or a bowel movement.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Drink plenty of fluids.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client on the second postpartum day. Under normal circumstances, the tone and location of the client\'s fundus is:',
                'answer' => 'B. Firm and two fingerbreadths below the umbilicus.',
                'explanation' => 'By the second postpartum day, the fundus should be firm and two fingerbreadths below the umbilicus. The fundus falls below the umbilicus by approximately one fingerbreadth (1 cm) per day.',
                'options' => [
                    ['label' => 'a', 'text' => 'Soft and one fingerbreadth below the umbilicus.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Firm and two fingerbreadths below the umbilicus.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Firm and to the right or left of midline.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Soft and at the level of the umbilicus.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a pregnant woman. Which signs or symptoms indicate a hydatidiform mole?',
                'answer' => 'B. Abnormally high human chorionic gonadotropin (hCG) levels',
                'explanation' => 'In a pregnant client with a hydatidiform mole, the trophoblast villi proliferate and then degenerate. Proliferating trophoblast cells produce abnormally high hCG levels.',
                'options' => [
                    ['label' => 'a', 'text' => 'Rapid fetal heart tones', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Abnormally high hCG levels', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Slow uterine growth', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Lack of symptoms of pregnancy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client after evacuation of a hydatidiform molar pregnancy. The nurse should instruct the client to:',
                'answer' => 'D. Use birth control for at least 1 year.',
                'explanation' => 'After experiencing a hydatidiform molar pregnancy, the client should be counseled to use a reliable method of birth control for at least 1 year due to the risk of choriocarcinoma.',
                'options' => [
                    ['label' => 'a', 'text' => 'Wait 1 month before trying to become pregnant again.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Make an appointment for follow-up hCG level monitoring at the end of 1 year.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Discuss options for sterilization with the physician.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Use birth control for at least 1 year.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client in the 13th week of pregnancy develops hyperemesis gravidarum. Which laboratory finding indicates the need for intervention?',
                'answer' => 'D. Ketones in urine',
                'explanation' => 'Ketones in the urine of a client with hyperemesis gravidarum indicate that the body is breaking down stores of fat and protein to provide for growth needs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Urine specific gravity 1.010', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Serum potassium 4 mEq/L', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Serum sodium 140 mEq/L', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ketones in urine', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client with hyperemesis gravidarum is on a clear liquid diet. The nurse should serve this client:',
                'answer' => 'C. Tea and gelatin dessert.',
                'explanation' => 'A clear liquid diet consists of foods that are clear liquids at room temperature or body temperature, such as ice pops, regular or decaffeinated coffee and tea, gelatin desserts, carbonated beverages, and clear juices.',
                'options' => [
                    ['label' => 'a', 'text' => 'Milk and ice pops.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Decaffeinated coffee and scrambled eggs.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tea and gelatin dessert.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Apple juice and oatmeal.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What\'s the best way to teach new parents about the care of their neonate?',
                'answer' => 'A. Working directly with the neonate.',
                'explanation' => 'Working directly with the neonate offers the best opportunity for the nurse to demonstrate neonate-care techniques and elicit return demonstration by the parents.',
                'options' => [
                    ['label' => 'a', 'text' => 'Working directly with the neonate', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Focusing on the behavior of their own neonate', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Showing videotapes about neonate care', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Distributing literature with photographs of neonate-care skills', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client on her second postpartum day. The nurse should expect the client\'s lochia to be:',
                'answer' => 'A. Red and moderate.',
                'explanation' => 'During the first 3 days, the lochia will be red (lochia rubra) with moderate flow. Lochia changes to pink or brown (lochia serosa) after 3 to 10 days.',
                'options' => [
                    ['label' => 'a', 'text' => 'Red and moderate.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Continuous with red clots.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Brown and scant.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Thin and white.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'How does the nurse assess the rooting reflex of a neonate?',
                'answer' => 'C. Stroking the neonate\'s cheek',
                'explanation' => 'The rooting reflex is elicited by stroking the neonate\'s cheek or stroking near the corner of the neonate\'s mouth. The neonate turns the head in the direction of the stroking, looking for food.',
                'options' => [
                    ['label' => 'a', 'text' => 'Placing an object in the neonate\'s palm', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Stroking the sole of the neonate\'s foot', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Stroking the neonate\'s cheek', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Touching the neonate\'s lips', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client in labor. The external fetal monitor shows a pattern of variable decelerations in fetal heart rate. What should the nurse do first?',
                'answer' => 'A. Change the client\'s position.',
                'explanation' => 'Variable decelerations in fetal heart rate are an ominous sign, indicating compression of the umbilical cord. Changing the client\'s position from supine to side lying may immediately correct the problem.',
                'options' => [
                    ['label' => 'a', 'text' => 'Change the client\'s position.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Prepare for emergency cesarean delivery.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Check for placenta previa.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Administer oxygen.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a client how to perform perineal care to reduce the risk of puerperal infection. Which activity indicates that the client understands proper perineal care?',
                'answer' => 'A. Using a peri bottle to clean the perineum after each voiding or bowel movement',
                'explanation' => 'Cleaning with a peri bottle (squirt or spray bottle) should be performed after each voiding or bowel movement. The perineum should be cleaned from front to back.',
                'options' => [
                    ['label' => 'a', 'text' => 'Using a peri bottle to clean the perineum after each voiding or bowel movement', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Cleaning the perineum from back to front after a bowel movement', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Spraying water from peri bottle into the vagina', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Changing perineal pads every 8 hours', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a neonate. Health history findings indicate that the mother drank 3 oz (88.7 ml) or more of alcohol per day throughout her pregnancy. Which characteristic should the nurse expect to find?',
                'answer' => 'C. Upturned nose',
                'explanation' => 'Neonates born with fetal alcohol syndrome have upturned noses, flattened nasal bridges, and a thin upper lip. They may also be small for gestational age.',
                'options' => [
                    ['label' => 'a', 'text' => 'Prominent nasal bridge', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Thick upper lip', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Upturned nose', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Large for gestational age', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What\'s a common adverse effect of phototherapy?',
                'answer' => 'B. Watery stools',
                'explanation' => 'Phototherapy involves exposing a neonate\'s bare skin to intense fluorescent light in the treatment of hyperbilirubinemia and jaundice. Watery stools result from excretion of bilirubin.',
                'options' => [
                    ['label' => 'a', 'text' => 'Kernicterus', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Watery stools', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Positive Coombs\' test', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Polyuria', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A girl delivered at 38 weeks\' gestation, who weighs 2324.7 g, is having difficulty maintaining body temperature. Her mother had pregnancy-induced hypertension (PIH). The neonate develops acrocyanosis of the extremities on the evening of her birth. The nurse should know that this isn\'t a dangerous sign for which of the following reasons?',
                'answer' => 'A. This condition may be related to the neonate\'s temperature instability.',
                'explanation' => 'Cold stress commonly increases acrocyanosis in neonates. Acrocyanosis in the neonate is transient.',
                'options' => [
                    ['label' => 'a', 'text' => 'This condition may be related to the neonate\'s temperature instability.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Blue extremities may reflect a lower level of Hb present in neonates of mothers with PIH.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Vasomotor instability causes venous blood to move readily through the circulatory system.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Acrocyanosis is usual for neonates and may last up to 6 months.', 'is_correct' => 0],
                ]
            ],
[
                'question_text' => 'A 26-year-old patient with type 1 diabetes mellitus who is in her second trimester of pregnancy has been hospitalized for diabetes management. She performs blood glucose testing at 6 a.m., 11 a.m., 4 p.m., and 9 p.m. At 8 a.m. the client receives NPH and regular insulins subcutaneously. A dextrose paste is kept at bedside, and the client has been instructed to report symptoms of hypoglycemia. At 4 p.m. the client obtains a blood glucose reading of 45 mg/dl. As instructed, she notifies the nurse. What\'s the nurse\'s first response?',
                'answer' => 'C. Provide the client with a glass of skim milk.',
                'explanation' => 'A blood glucose level of 45 mg/dl indicates hypoglycemia. Skim milk will increase the blood glucose level. Administering additional insulin would further decrease the blood glucose level.',
                'options' => [
                    ['label' => 'a', 'text' => 'Administer insulin.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Notify the physician.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Provide the client with a glass of skim milk.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'No nursing action is warranted at this time.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A woman in her 8th month of pregnancy is having dinner with her husband at their favorite restaurant. The woman suddenly chokes on a piece of chicken and appears to lose consciousness. What would be the best action by a nurse sitting at the next table?',
                'answer' => 'B. Apply chest thrust.',
                'explanation' => 'Because it prevents fetal injury, a chest thrust is the best way to force air through the throat and dislodge the obstruction. Abdominal thrust might cause fetal injury.',
                'options' => [
                    ['label' => 'a', 'text' => 'Apply abdominal thrust.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Apply chest thrust.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Begin cardiopulmonary resuscitation (CPR).', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Reposition the client on her side.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client in labor has received an epidural of bupivacaine (Sensorcaine) and epinephrine. Which of the following conditions would take highest priority in a nursing assessment?',
                'answer' => 'B. Hypotension',
                'explanation' => 'An epidural block acts similarly to spinal anesthesia. Both can produce hypotension by blocking the sympathetic division of the autonomic nervous system.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hypertension', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hypotension', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Polyuria', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Oliguria', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with type 1 diabetes mellitus in the second trimester of pregnancy is consuming a 2,400-calorie American Diabetes Association diet divided into three meals and several snacks. Her breakfast meal plan consists of these exchanges: 3 breads, 1 meat, 1 fruit, 1 milk, and 2 fats. Which of the following menus would best comply with the meal plan?',
                'answer' => 'A. One English muffin, 1/2 cup cooked grits, 1 egg, banana, 1 cup skim milk, and 2 tsp margarine',
                'explanation' => 'This menu includes the following exchanges: 3 breads (two halves of the English muffin plus 1/2 cup cooked grits), 1 meat (1 egg), 1 fruit (banana), 1 milk (1 cup skim milk), and 2 fats (2 tsp margarine).',
                'options' => [
                    ['label' => 'a', 'text' => 'English muffin, 1/2 cup grits, 1 egg, banana, 1 cup skim milk, 2 tsp margarine', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Two bagels, 1 cup grits, 3 eggs, 1 banana, 1 cup whole milk, 3 tsp margarine', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Four breadsticks, 1 oz ham, 1 small apple, 2 slices bacon, 1 cup low-fat yogurt', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Three breadsticks, 2 oz ham, 30 grapes, 2 tsp fat', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A primigravida client with acquired immunodeficiency syndrome (AIDS) is in labor at term. In preparing her nursing care plan, the nurse should include which of the following nursing diagnoses?',
                'answer' => 'B. Risk for infection related to suppressed immune status',
                'explanation' => 'Infection at any time is a problem for the client with AIDS because the immune system is depressed. Invasive procedures, which always increase the risk of infection, are numerous during labor and delivery.',
                'options' => [
                    ['label' => 'a', 'text' => 'Risk for fetal or maternal injury related to the crisis of childbearing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Risk for infection related to suppressed immune status', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Risk for deficient fluid volume related to dehydration', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Risk for fetal injury related to uteroplacental insufficiency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with type 1 diabetes mellitus is pregnant for the second time. Her previous pregnancy ended in spontaneous abortion at 18 weeks\' gestation. She\'s now at 22 weeks\' gestation. The nurse is responsible for teaching the client about exercise during her pregnancy. Which of the following statements indicates that the client has an appropriate understanding of her exercise needs?',
                'answer' => 'A. "I know I need to walk with a friend or family member."',
                'explanation' => 'A client with type 1 diabetes mellitus may become hypoglycemic while exercising. Someone must accompany her for her safety.',
                'options' => [
                    ['label' => 'a', 'text' => '"I know I need to walk with a friend or family member."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"I know I need to vary the times of day when I exercise."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I know I need to exercise before meals."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I know I need to drink fluids while I walk."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 23-year-old primigravida delivers a healthy 3090.1-g boy by vaginal delivery. During an assessment the next day, the nurse is examining her lower extremities for signs and symptoms of thrombophlebitis. Which of the following signs should be assessed?',
                'answer' => 'C. Homans\' sign',
                'explanation' => 'Assessment of Homans\' sign is accomplished by asking the client to stretch her legs out with her knees slightly flexed. The nurse grasps and dorsiflexes the foot. Pain or discomfort at the back of the knee or calf suggests thrombophlebitis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Chadwick\'s sign', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hegar\'s sign', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Homans\' sign', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Goodell\'s sign', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 17-year-old gravida 2, para 1 at 38 weeks\' gestation presents with a headache. She has had leg edema for the past 3 weeks. Her blood pressure is 150/100 mm Hg. The client is admitted for treatment of pregnancy-induced hypertension, and magnesium sulfate I.V. therapy is initiated. The client says she feels "doped and sleepy" and "doesn\'t like feeling this way." What\'s the nurse\'s best response?',
                'answer' => 'D. "This is one side effect of magnesium sulfate therapy; the feeling will go away when the medication is discontinued."',
                'explanation' => 'Magnesium sulfate acts as a central nervous system depressant, so lethargy is a common adverse effect.',
                'options' => [
                    ['label' => 'a', 'text' => '"That just means the medicine is doing what it\'s supposed to be doing."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Don\'t worry; everybody feels like this after taking magnesium sulfate."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"That doesn\'t seem right. I will call the physician."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"This is one side effect; the feeling will go away when the medication is discontinued."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 38-year-old gravida 4, para 3 at 36 weeks\' gestation is admitted with thrombophlebitis. An I.V. heparin drip has been started. The client is on strict bed rest. The client is concerned about the effect the drug might have on her baby. She states, "If it makes my blood thinner, then won\'t it make my baby\'s blood change?" What\'s the nurse\'s most appropriate response?',
                'answer' => 'C. "Heparin doesn\'t cross the placenta, so it can\'t get into the baby\'s blood system."',
                'explanation' => 'Because its molecular weight is too high, heparin doesn\'t cross the placenta and thus wouldn\'t affect fetal blood.',
                'options' => [
                    ['label' => 'a', 'text' => '"Your doctor can answer this for you. Wait until he comes tomorrow."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"It\'s impossible for this drug to change your baby\'s blood."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Heparin doesn\'t cross the placenta, so it can\'t get into the baby\'s blood."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"The heparin molecule is too large to get to the baby, so it can\'t damage the baby."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant client is receiving heparin. Which of the following should be a part of nursing assessment on every shift?',
                'answer' => 'C. Any signs of preterm labor and bleeding from an orifice',
                'explanation' => 'Potential complications of heparin therapy are preterm labor and maternal hemorrhage.',
                'options' => [
                    ['label' => 'a', 'text' => 'Change in fetal activity and position', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Increase in blood pressure and temperature', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Any signs of preterm labor and bleeding from an orifice', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Homans\' sign or periorbital edema', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 15-year-old primigravida gave birth 2 days ago. She tells the nurse that having her own little baby will be wonderful. Which nursing response would best evaluate the accuracy of the client\'s expectations?',
                'answer' => 'A. "Tell me what your day will be like after you take your baby home."',
                'explanation' => 'Teenage lifestyles and support systems can vary immensely. This open-ended question will best help the health team gather data about the teen mother\'s feelings and expectations.',
                'options' => [
                    ['label' => 'a', 'text' => '"Tell me what your day will be like after you take your baby home."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"Will anyone be available to help you at home with the baby?"', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Have you had any experience taking care of babies?"', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"What are you planning to do with your baby when you return to school?"', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client notices that her neonate\'s eyes appear to be crossed. She anxiously points this out to the nurse. What\'s the nurse\'s best response?',
                'answer' => 'A. "This is a temporary condition caused by immature neuromuscular control of the eye muscles."',
                'explanation' => 'This response provides specific information to promote the client\'s understanding of neonate characteristics.',
                'options' => [
                    ['label' => 'a', 'text' => '"This is temporary due to immature neuromuscular control of eye muscles."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"Don\'t worry; it will go away."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"You should call it to the attention of your pediatrician."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"We may have to call in an eye specialist."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse assesses a neonate\'s respiratory rate at 46 breaths/minute after 6 hours of life. Respirations are shallow, with periods of apnea lasting up to 5 seconds. Which action should the nurse take next?',
                'answer' => 'B. Continue routine monitoring.',
                'explanation' => 'Normal respiratory rate is 30 to 60 breaths/minute. The other options aren\'t necessary; the listed findings are normal respiratory patterns in neonates.',
                'options' => [
                    ['label' => 'a', 'text' => 'Attach an apnea monitor.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Continue routine monitoring.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Follow respiratory arrest protocol.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Call the pediatrician immediately.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pale, thin 15-year-old comes to the clinic for a pregnancy test, which is positive. The client states that she and her boyfriend have run away from home and that both are unemployed. Which of the following statements by the nurse would be most therapeutic in beginning the assessment and establishing a relationship based on trust?',
                'answer' => 'C. "Sometimes young women find it hard to talk about this with their mothers."',
                'explanation' => 'This response may encourage the client to explore her feelings with a nurse who seems to understand.',
                'options' => [
                    ['label' => 'a', 'text' => '"How does your mother feel about your situation?"', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Have you talked to your mother?"', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Sometimes young women find it hard to talk about this with their mothers."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"You don\'t have to tell your mother. What are you going to do?"', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 19-year-old primigravida is being treated for her second case of simple vaginitis during pregnancy. Which of the following instructions is most important for the nurse to focus on during client teaching?',
                'answer' => 'C. "Maintain cleanliness and avoid contamination after elimination."',
                'explanation' => 'Simple vaginitis can result from poor hygiene, tight clothing, or emotional stress. Teaching the client proper hygienic measures could help prevent a recurrence.',
                'options' => [
                    ['label' => 'a', 'text' => '"Increase the pH of the vagina by douching regularly."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Douche daily with a mild soap solution."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Maintain cleanliness and avoid contamination after elimination."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Report any signs and symptoms immediately."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client in her 36th week of pregnancy is admitted to the hospital with vaginal bleeding. After undergoing an ultrasonic scan, she\'s diagnosed with placenta previa. Which assessment finding would best confirm this diagnosis?',
                'answer' => 'B. A soft, nontender uterus',
                'explanation' => 'A soft, relaxed, nontender uterus accompanied by vaginal bleeding indicates placenta previa. A rigid abdomen indicates abruptio placentae.',
                'options' => [
                    ['label' => 'a', 'text' => 'A rigid abdomen', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A soft, nontender uterus', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Painful vaginal bleeding', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hypotension', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A primigravida client is 16 weeks pregnant. Which client teaching instruction would be most important to prevent toxoplasmosis?',
                'answer' => 'A. Cook meats thoroughly.',
                'explanation' => 'Undercooked fresh meats that contain cysts with toxoplasmosis can cause infection. Cats, not dogs, carry toxoplasmosis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cook meats thoroughly.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Keep dogs outside.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Wash and cook all vegetables.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Have antibody titers drawn on a routine basis.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A primipara client is 6 weeks pregnant. At her first prenatal visit, she says to the nurse, "I just can\'t believe I\'m really pregnant. I hope this baby is a good idea." What would be the most likely evaluation the nurse would make from the client\'s statement?',
                'answer' => 'C. The client is experiencing normal ambivalence about being pregnant.',
                'explanation' => 'Ambivalence is normal in the first trimester of pregnancy, even when a pregnancy is planned and desired.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client is afraid of pregnancy and birth.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The client should have waited until she was committed.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The client is experiencing normal ambivalence about being pregnant.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The client may have problems attaching to the baby after birth.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is 22 weeks pregnant with her first child. Her weight gain is normal, but she complains of constipation. What\'s the most effective recommendation the nurse can make?',
                'answer' => 'B. "Increase intake of fluids and high-fiber foods."',
                'explanation' => 'Increased fluids and fiber will soften the stool, making it easier to pass without medication use.',
                'options' => [
                    ['label' => 'a', 'text' => '"Take a mild laxative daily."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Increase intake of fluids and high-fiber foods."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"Relax when trying to move the bowels."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Start a strenuous exercise program."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with type 1 diabetes mellitus is gravida 2, para 0, abortus 1. She\'s now at 37 weeks\' gestation. Several tests to determine fetal lung maturity have been performed by amniocentesis. Which is the most reliable indicator of fetal lung maturity?',
                'answer' => 'B. The presence of phosphatidylglycerol',
                'explanation' => 'The presence of phosphatidylglycerol is a reliable sign that the lungs are mature. The L/S ratio must be higher in the diabetic because high insulin levels inhibit surfactant production.',
                'options' => [
                    ['label' => 'a', 'text' => 'Lecithin-sphingomyelin (L/S) ratio of 2:1', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The presence of phosphatidylglycerol', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Increasing bilirubin levels', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Decreasing estriol levels', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client in her 7th month of pregnancy has been complaining of back pain and wants to know what can be done to relieve it. Which of the following responses by the nurse is most effective?',
                'answer' => 'B. "Avoid lifting heavy loads, and try using the pelvic tilt exercise."',
                'explanation' => 'The pelvic tilt exercise can greatly relieve back discomfort. As the pregnancy progresses, women typically develop a "swayback" curvature of the spine to counterbalance the enlarging fetus.',
                'options' => [
                    ['label' => 'a', 'text' => '"You need to lie down more during the day to get off your feet."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Avoid lifting heavy loads, and try using the pelvic tilt exercise."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"Have others pick things up for you so you don\'t have to bend over."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Your back pain will go away after the baby is born."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse instructs a prenatal class about the importance of doing Kegel exercises frequently. Kegel exercises help to:',
                'answer' => 'B. Maintain good perineal muscle tone by tightening the pubococcygeus muscle.',
                'explanation' => 'Kegel exercises are performed by alternately tightening and releasing perineal muscles to strengthen the pubococcygeus muscle and increase its elasticity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Promote better breathing by strengthening the diaphragm muscle.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Maintain good perineal muscle tone by tightening the pubococcygeus muscle.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Minimize leg cramps by strengthening the calf muscles.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Prepare the mother for pushing by strengthening the abdominal muscles.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 21-year-old primigravida has an emergency cesarean delivery under general anesthesia because of unanticipated fetal distress. One postoperative intervention is to assist her to turn every 2 hours. Which of the following conditions is this intervention intended to prevent?',
                'answer' => 'C. Respiratory complications',
                'explanation' => 'General anesthesia and postoperative pain may lead to immobility, which predisposes to respiratory complications postoperatively. Changing positions, along with coughing and deep breathing, helps prevent respiratory complications.',
                'options' => [
                    ['label' => 'a', 'text' => 'Pressure ulcers', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Muscular stiffness', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Respiratory complications', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Venous stasis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'As part of a prenatal nutritional teaching program for a 17-year-old who is concerned about weight gain, which of the following statements by the nurse would be most accurate?',
                'answer' => 'C. "During pregnancy, a woman\'s caloric needs increase by about 300 calories per day. If you like, I can help you with some meal planning."',
                'explanation' => 'This statement supplies the client with facts and offers help and guidance for a healthier pregnancy.',
                'options' => [
                    ['label' => 'a', 'text' => '"If you stay away from fast foods, your weight gain will be minimal."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"You\'re young. You\'ll be able to lose the weight after the baby is born."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Caloric needs increase by about 300 calories/day. I can help with meal planning."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Keep your caloric intake to around 1,000 calories per day."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 34-year-old client at 32 weeks\' gestation tells the nurse that her baby will be sick because she saw a dead dog on the road yesterday. What\'s the best response by the nurse?',
                'answer' => 'C. "I can see that you are concerned. Let\'s talk about what\'s bothering you."',
                'explanation' => 'Some cultures hold that if a pregnant woman looks upon a dead animal, the fetus is exposed to the realm of the dead. The nurse\'s response is sensitive to the mother\'s beliefs and eases the way for the mother to talk about her concern.',
                'options' => [
                    ['label' => 'a', 'text' => '"Your baby will be fine. That\'s just superstition."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Don\'t worry. We\'ll make sure your baby is okay."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I can see you are concerned. Let\'s talk about what\'s bothering you."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Perhaps so. Your baby should be seen by a physician as soon as it\'s born."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following pregnancy complications are most common among adolescents?',
                'answer' => 'A. Pregnancy-induced hypertension (PIH) and iron-deficiency anemia',
                'explanation' => 'PIH is the most prevalent medical complication in adolescents. Many adolescents have iron-deficiency anemia even before beginning their pregnancy because of their previous rapid growth spurt.',
                'options' => [
                    ['label' => 'a', 'text' => 'PIH and iron-deficiency anemia', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Hypothyroidism and obesity', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Diabetes and cardiac disease', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Iron deficiency anemia and Rh disease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The human embryo grows at a rapid rate. At what gestational age does a single-chambered heart begin to beat and pump its own blood cells through main blood vessels?',
                'answer' => 'D. Approximately 24 days',
                'explanation' => 'In the embryo\'s third week, the heart becomes the most advanced organ. Around the 24th day, a single-chambered heart forms and begins beating a regular rhythm.',
                'options' => [
                    ['label' => 'a', 'text' => 'Approximately 8 weeks', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Approximately 60 days', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Approximately 5 weeks', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Approximately 24 days', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 22-year-old, gravida 1 client presents to the maternity clinic for her first prenatal visit. The approximate gestational age is 10 weeks. What\'s the simplest and most cost-effective means of determining her nutritional status?',
                'answer' => 'C. Anthropometric measures and 24-hour recall',
                'explanation' => 'A combination of anthropometric measurements and 24-hour recall provides information about nutritional status and food choices that can be evaluated immediately.',
                'options' => [
                    ['label' => 'a', 'text' => 'Food frequency questionnaire and blood tests', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Interview focusing on food allergies and intolerances', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Anthropometric measures and 24-hour recall', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Diet history interview', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 2-week postpartum client inquires about alcohol use during lactation. She tells the nurse she has heard that a small glass of wine or beer before nursing will increase her milk supply and be good for the baby. What\'s the nurse\'s best response?',
                'answer' => 'B. "Research has shown that it actually decreases the amount of milk the baby will get, perhaps because it affects the taste of your milk."',
                'explanation' => 'According to several recent studies, breast-fed babies consume less milk on days when their mothers drink alcohol.',
                'options' => [
                    ['label' => 'a', 'text' => '"It\'s true that a little alcohol before breast-feeding will help your milk supply."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Research shows it decreases the amount of milk the baby will get."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"A little alcohol will help you relax and may help the baby relax too."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"You shouldn\'t even consider drinking alcohol while nursing."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client in the first trimester complains of nausea every morning and asks about medicine to prevent it. What response by the nurse would be most helpful?',
                'answer' => 'A. "Let me tell you about some methods to control nausea without medication."',
                'explanation' => 'This gives concrete help to the client without involving drug therapy.',
                'options' => [
                    ['label' => 'a', 'text' => '"Let me tell you about some methods to control nausea without medication."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"You shouldn\'t take medication during pregnancy, especially during the early weeks."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I\'ll ask the physician if you can have something."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"You\'ll probably have a lot less nausea in just a few weeks."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is in the second trimester of her first pregnancy. She confides that she has been smoking about one-half of a pack of cigarettes per day because she had been told that smoking results in smaller babies and she\'s fearful of delivery. What\'s the best response by the nurse?',
                'answer' => 'C. "Unfortunately, the smaller size of the baby of a smoking mother has more to do with its overall development than with the ease of delivery. Let\'s talk about it."',
                'explanation' => 'Smoking does affect the size of the baby including the size of its brain. Smoking can cause lower birth weight and intrauterine growth retardation.',
                'options' => [
                    ['label' => 'a', 'text' => '"You should know better than to smoke. Your baby will be better off if it\'s bigger."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I can understand your concern. A few cigarettes shouldn\'t hurt the baby."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Smaller baby size relates more to development than ease of delivery. Let\'s talk."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"That\'s just not true. Baby\'s size is determined by factors unrelated to smoking."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'While evaluating the needs of a client during the second trimester, the nurse can anticipate which of the following?',
                'answer' => 'C. Increasing introspection but a general sense of well-being',
                'explanation' => 'Women generally feel best during the second trimester. Most enjoy a rather tranquil few months when they experience quickening and begin to "show" without the heaviness of the third trimester.',
                'options' => [
                    ['label' => 'a', 'text' => 'Feelings of disbelief and ambivalence', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Feelings of clumsiness and "ugliness"', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Increasing introspection but a general sense of well-being', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Anxiety about the labor and delivery experience', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A primipara client in her 10th week of pregnancy calls the nurse to say that she\'s experiencing slight vaginal bleeding. What\'s the nurse\'s best response?',
                'answer' => 'B. "Save any perineal pads, clots, and tissue and come to the clinic right away."',
                'explanation' => 'Vaginal bleeding, a sign of threatened abortion, warrants immediate attention. Saving perineal pads and any matter passed vaginally will make evaluation more reliable.',
                'options' => [
                    ['label' => 'a', 'text' => '"Lie down on your left side and call again if bleeding worsens."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Save any pads, clots, and tissue and come to the clinic right away."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"Avoid sexual intercourse for the next 2 weeks."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Continue your normal activities and increase your fluid intake."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant client is taking folic acid. During prenatal teaching, which of the following foods would the nurse recommend as high in folic acid?',
                'answer' => 'A. Egg yolks',
                'explanation' => 'Egg yolks, nuts, seeds, and liver are all high in folic acid.',
                'options' => [
                    ['label' => 'a', 'text' => 'Egg yolks', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Fruit', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Bread', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Milk', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 27-year-old primipara in her 5th month of pregnancy has been receiving regular prenatal care since week 8. She complains of feeling dizzy, breathless, and clammy on rising from bed in the morning. In responding to the client, the nurse would assess for which of the following conditions?',
                'answer' => 'C. Supine hypotension',
                'explanation' => 'Supine hypotension is a common complication of pregnancy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Shock', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hemorrhage', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Supine hypotension', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Fainting', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In assessing a client for pregnancy, the nurse would look for which positive sign?',
                'answer' => 'C. Fetal movement felt by the examiner',
                'explanation' => 'Fetal movement detected by an examiner is an objective, positive sign of pregnancy. Quickening, a subjective sign, isn\'t as reliable.',
                'options' => [
                    ['label' => 'a', 'text' => 'Quickening', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Amenorrhea', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Fetal movement felt by the examiner', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Enlarged uterus', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 35-year-old client is in the 8th month of her first pregnancy. Her physician orders a biophysical profile to be conducted the next day. What equipment would the nurse assemble to conduct this test?',
                'answer' => 'B. Ultrasound machine and fetal monitor',
                'explanation' => 'During a biophysical profile, the amount and quality of fetal movement and the amount of amniotic fluid are measured via ultrasonography followed by a nonstress test.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sphygmomanometer and thermometer', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ultrasound machine and fetal monitor', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Ultrasound machine and sphygmomanometer', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Fetal monitor and electronic blood pressure device', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 23-year-old primigravida client has a normal vaginal delivery. The next day, the nurse assesses the client\'s lochia for color, amount, and the presence of clots. Which of the following best describes lochia on the first postpartum day?',
                'answer' => 'D. Dark red (lochia rubra), moderate amount, with a few small clots',
                'explanation' => 'Lochia rubra is usually seen during the first 1 to 3 days. It should be moderate in amount and may include some small clots.',
                'options' => [
                    ['label' => 'a', 'text' => 'Dark red, large amount, with many clots', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pink (lochia serosa), moderate amount, no clots', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'White (lochia alba), scant amount, no clots', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Dark red (lochia rubra), moderate amount, with a few small clots', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A neonate born at 34 weeks\' gestation has a surfactant deficit. Which of the following conditions would the nurse most likely find in completing a neonate assessment?',
                'answer' => 'B. Sternal retractions',
                'explanation' => 'A surfactant deficit reduces lung compliance and increases the inspiratory pressure needed to expand the lungs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Jaundice', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Sternal retractions', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Abdominal distention', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Frothy, blood-tinged sputum', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client has a boggy uterus during stage IV of her delivery. Four hours postpartum, the nurse is preparing to administer methylergonovine maleate (Methergine) 0.2 mg P.O. as prescribed every 6 hours. The client\'s vital signs are: temperature, 100.4°F (38°C); pulse, 60 beats/minute; respirations, 14 breaths/minute; blood pressure, 140/90 mm Hg. Which is the most appropriate intervention?',
                'answer' => 'D. Don\'t administer the drug.',
                'explanation' => 'Methylergonovine maleate, a vasoconstrictor, can cause hypertension. It shouldn\'t be administered to a hypertensive client.',
                'options' => [
                    ['label' => 'a', 'text' => 'Immediately administer the drug.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Administer the drug and call the physician.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Administer the drug and recheck vital signs.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Don\'t administer the drug.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A multigravida in her 34th week of gestation presents in the emergency department complaining of vaginal bleeding. Which of the following should be the nurse\'s first action?',
                'answer' => 'B. Assess fetal heart rate (FHR) and maternal blood pressure.',
                'explanation' => 'FHR and maternal blood pressure will provide important data on the conditions of mother and fetus.',
                'options' => [
                    ['label' => 'a', 'text' => 'Establish I.V. access.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Assess FHR and maternal blood pressure.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Prepare the client for a cesarean delivery.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Assess maternal heart rate and respiratory rate.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client at term arrives at the labor room experiencing contractions every 4 minutes. After a brief assessment, she\'s admitted and an electronic fetal monitor is applied. Which of the following would alert the nurse to an increased potential for fetal distress?',
                'answer' => 'C. Blood pressure of 146/90 mm Hg',
                'explanation' => 'Blood pressure of 146/90 mm Hg indicates pregnancy-induced hypertension (PIH). Over time, PIH reduces blood flow to the placenta and can cause intrauterine growth retardation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Weight gain of 30 lb (13.6 kg)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Maternal age of 32 years', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Blood pressure of 146/90 mm Hg', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Treatment for syphilis at 15 weeks\' gestation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During labor, meconium in the amniotic fluid is a normal finding in which of the following situations?',
                'answer' => 'D. Breech presentation',
                'explanation' => 'Meconium in a breech presentation may be caused by compression of the fetus\'s intestinal tract on descent.',
                'options' => [
                    ['label' => 'a', 'text' => 'Preterm labor', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cephalopelvic disproportion', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Prolonged latent phase', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Breech presentation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following assessments indicates fetal distress?',
                'answer' => 'A. Fetal scalp pH of 7.14',
                'explanation' => 'A scalp pH of less than 7.25 indicates acidosis and fetal hypoxia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fetal scalp pH of 7.14', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Fetal heart rate of 144 beats/minute', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Acceleration of FHR with contractions', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Long-term variability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A primipara at 32 weeks\' gestation presents complaining of vaginal bleeding. She has soaked one peripad. She has no pain or cramps. In performing an assessment, the nurse would suspect which of the following?',
                'answer' => 'A. Placenta previa',
                'explanation' => 'Painless vaginal bleeding is the classic sign of placenta previa. Abruptio placentae is painful.',
                'options' => [
                    ['label' => 'a', 'text' => 'Placenta previa', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Abruptio placentae', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Vasa previa', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Incompetent cervix', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client at 42 weeks\' gestation is 3 cm dilated and 30% effaced with membranes intact and the fetus at +2 station. The client is started on oxytocin (Pitocin) to induce labor. After 2 hours, the nurse notes on the electronic fetal monitor that the fetal heart rate (FHR) has been ranging from 160 to 190 beats/minute for the past 10 minutes. The client states that her baby has been very active. What part of this assessment data would indicate fetal distress?',
                'answer' => 'D. FHR ranging from 160 to 190 beats/minute',
                'explanation' => 'Fetal tachycardia and excessive fetal activity are the first signs of fetal hypoxia (distress).',
                'options' => [
                    ['label' => 'a', 'text' => 'Uterine contractions lasting 40 to 60 seconds', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Strong uterine contractions', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Uterine contractions occurring every 3 to 4 minutes', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'FHR ranging from 160 to 190 beats/minute', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following effects of pregnancy would be most likely to occur in an adolescent client?',
                'answer' => 'A. Delayed independence from parents',
                'explanation' => 'A pregnant adolescent enters a cycle of defeat that strains relationships, disrupts education, and impairs earning power. Pregnancy and child rearing usually force the adolescent into prolonged dependence on parents.',
                'options' => [
                    ['label' => 'a', 'text' => 'Delayed independence from parents', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Development of maturity to sustain complex relationships', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Increased motivation to develop financial stability', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Increased awareness and use of contraceptives', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is admitted to the labor and delivery unit in active labor. She has had no prenatal care but appears to be between 32 and 35 weeks\' gestation. History reveals that she\'s gravida 5, para 1, abortus 3. She tells the nurse she thinks her friend gave her a cigarette containing crack cocaine. What should the nurse do next?',
                'answer' => 'A. Move the precipitant delivery cart to the labor room, and notify the neonatologist on call.',
                'explanation' => 'Cocaine causes increased uterine contractility, preterm labor, and illness in babies born to addicted mothers. The nurse should anticipate a quick delivery and a small, sick neonate.',
                'options' => [
                    ['label' => 'a', 'text' => 'Move delivery cart to labor room; notify neonatologist.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Teach the mother controlled breathing techniques.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Call a family member to come to the hospital.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Call the friend who gave the cigarette to find out what the drug was.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client at 32 weeks\' gestation who is leaking amniotic fluid is placed on an electronic fetal monitor. The nurse interprets the monitor strip to indicate uterine irritability, with contractions occurring every 4 to 6 minutes. The physician orders subcutaneous terbutaline (Brethine). Which of the following teaching statements is appropriate for this client?',
                'answer' => 'C. "You may feel a fluttering or tight sensation in your chest."',
                'explanation' => 'A tight or fluttering sensation in the chest is a common side effect of terbutaline.',
                'options' => [
                    ['label' => 'a', 'text' => '"This medicine will make you breathe better."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"You\'ll probably feel no different than if you had taken a Tylenol."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"You may feel a fluttering or tight sensation in your chest."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"This will make your mouth feel dry and make you thirsty."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client vaginally delivers a 4,365.8-g neonate, with a midline episiotomy. Shortly after delivery, the client complains of not feeling well. In assessing for possible uterine hemorrhage, the nurse should note:',
                'answer' => 'C. Cool, clammy, pale skin and anxiety.',
                'explanation' => 'Cool, clammy, pale skin and anxiety are signs of impending hypovolemic shock that requires immediate assessment of lochia, fundus tone, and vital signs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Severe cramping, chills, and shaking.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Extreme fatigue and lethargy.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cool, clammy, pale skin and anxiety.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Hunger, thirst, and hot flashes.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 31-year-old primigravida has had an uncomplicated pregnancy. At 41 weeks\' gestation, she\'s admitted to the labor suite for oxytocin induction of labor. The pre-labor evaluation reveals the client\'s cervix to be 3 cm dilated, 50% effaced, soft, and in anterior position. Fetal station is 0. These assessment data yield a score of 9 in the Bishop scoring system. Based on these findings, what would the nurse expect to take place?',
                'answer' => 'A. The induction most probably will be successful because the cervix is favorable.',
                'explanation' => 'A soft cervix in the anterior position, 50% effaced, and dilated at least 2 cm, with the fetal head at +1 station or lower (Bishop score of 9), is favorable for successful induction of labor.',
                'options' => [
                    ['label' => 'a', 'text' => 'Induction will probably be successful; cervix is favorable.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Induction probably won\'t be successful; cervix isn\'t favorable.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Induction should be delayed until cervix is 75% effaced.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Induction should be delayed until 42 weeks\' gestation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old primigravida is in labor. Her cervix is 5 cm dilated and 75% effaced; the fetus is at 0 station. The client requests medication to relieve the discomfort of contractions, and the physician prescribes an epidural regional block. What position should the nurse help the client to assume when the epidural is administered?',
                'answer' => 'D. Lateral',
                'explanation' => 'The client is placed on her left side, with shoulders parallel and legs slightly flexed. The epidural space is readily accessed with the client on her side.',
                'options' => [
                    ['label' => 'a', 'text' => 'Lithotomy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Supine', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Prone', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Lateral', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client is in labor with her first child. Which of the following would indicate that the client has moved into the second stage of labor?',
                'answer' => 'A. The client has an uncontrollable urge to bear down.',
                'explanation' => 'One sign that indicates onset of labor\'s second stage is the involuntary urge to bear down. This is caused by the Ferguson reflex.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client has an uncontrollable urge to bear down.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The client has a decrease in bloody show.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The client becomes increasingly talkative.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The client takes three deep cleansing breaths.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'After assessing the nutritional status of a 21-year-old client at 10 weeks\' gestation, the nurse chooses the diagnosis Deficient knowledge (lack of exposure) related to nutritional needs during pregnancy. What should the nurse include in the care plan?',
                'answer' => 'D. Identify factors that may affect the client\'s learning.',
                'explanation' => 'This involves establishing a baseline that will be more likely to result in relevant and appropriate learning.',
                'options' => [
                    ['label' => 'a', 'text' => 'Identify learning goals for the client.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Tell the client to establish appropriate learning goals.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Outline the decisions that the client will need to make.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Identify factors that may affect the client\'s learning.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A nurse is reviewing prenatal care with a client. Which of the following statements by the client best expresses adequate understanding of nutritional needs during pregnancy?',
                'answer' => 'D. "I will need to eat more so that I will gain about 25 pounds, but I want to make sure I don\'t fill up with junk food."',
                'explanation' => 'This statement shows an understanding of nutritional needs during pregnancy.',
                'options' => [
                    ['label' => 'a', 'text' => '"I expect to gain a few pounds each month at first. Then I\'ll really get big."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I guess I will get big and gain 20 to 30 pounds and look pregnant."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Because I have to eat for two, I should eat whatever I want whenever I feel hungry."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I will need to eat more to gain about 25 pounds, but not fill up with junk food."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client in active labor is having difficulty remaining focused. Her husband, sister, and mother are in the room with her. The fetal monitor shows slowing of the fetal heart rate (FHR) that begins after the peak of each contraction. Which of the following nursing interventions is best for the client?',
                'answer' => 'B. Have the client lie on her left side, and ask the family to take turns being with the client one at a time.',
                'explanation' => 'FHR can slow for various reasons, including decreased maternal blood flow to the uterus. Turning onto the left side promotes effective blood flow by relieving pressure from the great vessels.',
                'options' => [
                    ['label' => 'a', 'text' => 'Have the client get up and walk for a while.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Lie on left side; family take turns one at a time.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Leave the client and the family alone.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Turn on the television to give the client something to focus on.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 15-year-old pregnant client who comes alone to the maternity clinic states that she and her boyfriend have quit their jobs and run away from home. Which of the following goals is likely to have the greatest long-term effect on the future well-being of this client?',
                'answer' => 'A. Promotion of self-esteem',
                'explanation' => 'Teenage pregnancy is commonly related to problems of indecision, poor self-image, and egocentrism. If the client can develop self-esteem, other goals may follow.',
                'options' => [
                    ['label' => 'a', 'text' => 'Promotion of self-esteem', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Promotion of physical well-being', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Promotion of family adaptation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Facilitation of prenatal education', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 17-year-old primigravida with severe pregnancy-induced hypertension has been receiving magnesium sulfate I.V. for 3 hours. The nurse assesses deep tendon reflexes (DTR), vital signs, and fetal heart tones every 15 minutes and urine output hourly. DTR: +1; blood pressure: 150/100 mm Hg; pulse: 92 beats/minute; respiratory rate: 10 breaths/minute; urine output: 20 ml/hour. The client appears flushed and complains of feeling warm. Which nursing action would be most appropriate?',
                'answer' => 'B. Discontinue the magnesium sulfate infusion.',
                'explanation' => 'Magnesium sulfate should be withheld if the client\'s respiratory rate or urine output falls below specified levels or if reflexes are diminished or absent. Many protocols require discontinuing magnesium sulfate if respirations fall below 12 breaths/minute.',
                'options' => [
                    ['label' => 'a', 'text' => 'Take no action; continue monitoring.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Discontinue the magnesium sulfate infusion.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Increase the infusion rate by 5 gtt/minute.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Decrease the infusion rate by 5 gtt/minute.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with diabetes delivers a 2,721.6-g neonate at 36 weeks\' gestation. The neonate is placed in the neonatal intensive care unit. The mother is grieving over the early delivery. What action by the nurse would be most helpful to the client?',
                'answer' => 'A. Seek involvement of external support systems to provide emotional comfort and material resources for the client.',
                'explanation' => 'Based on their knowledge of the client\'s unique needs and coping mechanisms, close family and friends can offer support and resources to deal most effectively with the client\'s concerns.',
                'options' => [
                    ['label' => 'a', 'text' => 'Seek involvement of external support systems.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Generalize how the client must be feeling based on her history.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Encourage the client to immerse herself in her grief.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Call the client\'s minister to obtain spiritual support.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A neonate weighed 3,350 g at birth. On discharge (postpartum day 3), his weight had decreased to 3,100 g. His mother is upset and asks whether the neonate was fed in the nursery. Which of these responses would be most helpful?',
                'answer' => 'D. "I can see that you\'re worried. His weight loss is an expected one. He\'ll probably start to gain weight now."',
                'explanation' => 'Physiological weight loss of 5% to 10% occurs after birth due to fluid shift. This neonate\'s weight loss is within expected percentages.',
                'options' => [
                    ['label' => 'a', 'text' => '"Most neonates lose 10% to 30% of their birth weight."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I understand your concern. His weight loss is excessive."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Show me how you have been feeding the baby."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I can see you\'re worried. His weight loss is expected. He\'ll start to gain now."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A new mother is discharged 16 hours after delivery. Which of the following symptoms would require the new mother to contact her health care provider?',
                'answer' => 'C. Bright red lochia with an increased flow rate',
                'explanation' => 'A change in the color of lochia with increased flow may indicate retained placental fragments.',
                'options' => [
                    ['label' => 'a', 'text' => 'Vaginal tenderness and dryness during sexual activity', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Uterus no longer palpable abdominally after 2 weeks', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Bright red lochia with an increased flow rate', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Fatigue and weight loss', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 21-year-old primigravida had an emergency cesarean delivery because of anticipated fetal distress. Three days after her delivery, the client seems preoccupied and troubled, and the nurse notes her crying in her room after visitors leave. She tells the nurse that her incision is ugly and that she "feels like a failure." In responding to the client, the nurse should consider which of the following?',
                'answer' => 'B. The client is grieving the loss of her anticipated childbirth experience.',
                'explanation' => 'Some women who give birth by cesarean delivery, especially when unexpected, have negative feelings afterward and blame themselves for their inability to deliver "normally." Grieving such a loss is normal.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client is experiencing abnormal feelings and needs psychiatric care.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The client is grieving the loss of her anticipated childbirth experience.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The client is in the dependent taking-in phase described by Rubin.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The client is tired and upset from having too many visitors.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A gravida 3 delivered her first child vaginally and her second child by cesarean delivery due to a complete placenta previa. After consulting with her physician about the third delivery, the client agrees to attempt a vaginal birth after cesarean (VBAC). She presents at the local hospital in early labor, 3 to 4 cm dilated, 80% effaced, at +1 station. The nurse reviewing the client\'s prenatal record notes that the client had received the appropriate incision to attempt a VBAC. Which type of incision should be listed on her prenatal record?',
                'answer' => 'D. Lower uterine segment transverse incision',
                'explanation' => 'The lower uterine segment transverse incision has less side to side tension; therefore, dehiscence is rare. This is the only type of uterine incision that allows for a VBAC.',
                'options' => [
                    ['label' => 'a', 'text' => 'Upper uterine segment classical incision', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Lower uterine segment vertical incision', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Combination upper and lower uterine T incision', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Lower uterine segment transverse incision', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'During her first prenatal visit to the obstetrician\'s office, a client complains of increased vaginal drainage. Which of the following responses by the nurse is most appropriate?',
                'answer' => 'A. "This is normal during pregnancy. Just be sure to wash daily with soap and water."',
                'explanation' => 'Increased vaginal drainage is normal during pregnancy. The client should be instructed on proper perineum care and told not to douche during pregnancy.',
                'options' => [
                    ['label' => 'a', 'text' => '"This is normal. Wash daily with soap and water."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"This may indicate an infection. The drainage will have to be cultured."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"This is normal. You can douche daily."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"This is unusual. You must be seen by the physician immediately."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 19-year-old primigravida is admitted to the labor and delivery unit in labor. She\'s 2 cm dilated and 50% effaced, and the fetal head is at 0 station. She\'s having moderately strong 40-second contractions every 5 minutes. She seems rather anxious and becomes very tense during each contraction. When the client asks for pain relief, what should the nurse do next?',
                'answer' => 'A. Determine the source of her anxiety and institute interventions to help her relax.',
                'explanation' => 'Decreasing anxiety can break the fear-tension-pain cycle. Analgesics given too early can prolong labor.',
                'options' => [
                    ['label' => 'a', 'text' => 'Determine source of anxiety and help her relax.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Check the physician\'s order and give her the analgesic.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Inform her that the head isn\'t down far enough yet.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Tell her her contractions are only moderately strong.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 24-year-old gravida 2 asks the nurse about the safety and effectiveness of a pudendal block. Which of these statements about a pudendal block would be most helpful to the client?',
                'answer' => 'D. "There\'s usually little effect on the baby or on the course of labor."',
                'explanation' => 'A pudendal block contains a moderate dose of anesthetic, which has minimal effects on the fetus or on labor unless inadvertently injected intravenously.',
                'options' => [
                    ['label' => 'a', 'text' => '"A 6-inch needle is used to inject anesthetic into your vagina."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"A pudendal block commonly causes the mother\'s pulse to increase temporarily."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"A pudendal block can\'t be given until the baby\'s head is far down."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"There\'s usually little effect on the baby or on the course of labor."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A first-time mother-to-be is in the labor room, her husband at her bedside. The client states that her contractions began 6 hours ago. Which of the following assessment findings would confirm that the client is in true labor?',
                'answer' => 'D. Cervix that\'s 100% effaced and 2 cm dilated',
                'explanation' => 'In true labor, the cervix becomes effaced and dilated. In false labor, contractions are located chiefly in the abdomen and the interval between contractions remains long.',
                'options' => [
                    ['label' => 'a', 'text' => 'Discomfort located chiefly in the abdomen', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Constant intensity of contractions', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Contractions every 10-15 minutes lasting 20-30 seconds', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Cervix 100% effaced and 2 cm dilated', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client in labor is informed that she\'s going to receive epidural analgesia. She asks the nurse about disadvantages to this procedure. What\'s the nurse\'s best response?',
                'answer' => 'B. "The incidence of operative delivery may be increased."',
                'explanation' => 'An epidural block can result in maternal hypotension, decreased variability of fetal heart rate, and increased incidence of operative delivery if the woman can\'t bear down effectively.',
                'options' => [
                    ['label' => 'a', 'text' => '"Fetal distress is a frequent problem."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"The incidence of operative delivery may be increased."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"The amount of blood loss is excessive."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Only partial motor paralysis develops."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 24-year-old client on the labor unit is being coached in the Lamaze method by her husband. On assessment, the nurse finds the client to be 5 cm dilated, 90% effaced, at +1 station with contractions coming every 2 to 3 minutes and lasting 35 to 40 seconds. The client has asked for pain relief. What\'s the nurse\'s best action?',
                'answer' => 'A. Check maternal blood pressure and pulse and fetal heart rate in response to contractions.',
                'explanation' => 'Before administering medication to a client in labor, the nurse must assess the client and fetus.',
                'options' => [
                    ['label' => 'a', 'text' => 'Check maternal BP, pulse, and FHR in response to contractions.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Realize it\'s too early to give pain medication; encourage Lamaze coaching.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Arrange for a sonogram to determine fetal position.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Perform a vaginal examination to determine dilation and station.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A primigravida in labor for 13 hours clenches her fists, tightens her muscles, and screams during every contraction. Her reaction to labor seems exaggerated compared to the contraction pattern recording from the electronic fetal monitor (EFM). What\'s the nurse\'s best response?',
                'answer' => 'D. Palpate her abdomen to determine the intensity of labor contractions as they\'re taking place.',
                'explanation' => 'Internal and external fetal monitors are helpful in assessing the duration and frequency of contractions, but the external monitor doesn\'t accurately portray the intensity of the contraction. The labor room nurse must evaluate this by palpation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Explain that the EFM shows mild contractions; she should relax.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Take over as her coach because her husband isn\'t helping properly.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ignore her reactions; they\'ll soon match the contraction intensity.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Palpate her abdomen to determine contraction intensity.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client is to have a cesarean delivery because of continuous vaginal bleeding and an abnormal fetal heart rate tracing. Which of the following would be the best preoperative medication for this client?',
                'answer' => 'D. Glycopyrrolate (Robinul)',
                'explanation' => 'Glycopyrrolate is a parasympatholytic that will decrease the risk of aspiration.',
                'options' => [
                    ['label' => 'a', 'text' => 'Meperidine (Demerol)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Oxytocin (Pitocin)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Promethazine (Phenergan)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Glycopyrrolate (Robinul)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client is in the second trimester of her first pregnancy. Which of the following findings should the nurse bring to the attention of the obstetrician or nurse midwife?',
                'answer' => 'D. No ballottement',
                'explanation' => 'Ballottement should be felt from the fourth to fifth month; no ballottement would suggest oligohydramnios and thus should be referred for further evaluation of fetal status.',
                'options' => [
                    ['label' => 'a', 'text' => 'Diagonal conjugate of 12.5 cm', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Fundal height of 22 cm on August 20 (LMP March 20)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Rubella titer of 1:10', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'No ballottement', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client in the active phase of labor has a reactive fetal monitor strip and has been encouraged to walk. When she returns to bed for a monitor check, she complains of a need to push. While performing a vaginal examination, the nurse accidentally ruptures the membranes, and as she withdraws her hand, the fetal cord comes out. What should the nurse do next?',
                'answer' => 'A. Put the client in a knee-chest position.',
                'explanation' => 'The knee-chest position gets the weight of the neonate off the cord to prevent disruption of blood flow.',
                'options' => [
                    ['label' => 'a', 'text' => 'Put the client in a knee-chest position.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Call the physician.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Push down on the uterine fundus.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Set up for fetal blood sampling.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with hypotonic labor dysfunction is receiving oxytocin augmentation. Her contractions become more frequent and intense. Dilation progresses to 8 cm, but the fetal head remains at station +1. The nurse notes a soft bulge just above the symphysis. Which of the following actions is best?',
                'answer' => 'D. Help the client urinate.',
                'explanation' => 'Assessment data indicate a full bladder that may impede fetal descent.',
                'options' => [
                    ['label' => 'a', 'text' => 'Re-evaluate the fetal presentation.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Change the client\'s position.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Offer a narcotic analgesic.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Help the client urinate.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A baby girl is delivered at 38 weeks\' gestation. She weighs 2,324.7 g and is having difficulty maintaining body temperature. Which nursing activity would best prevent cold stress in a term neonate?',
                'answer' => 'A. Immediately after birth, dry the neonate thoroughly, place her in a radiant heater, and monitor her temperature for the next 2 hours.',
                'explanation' => 'Immediately after birth, drying the neonate thoroughly, placing her in a radiant heater, and monitoring her temperature helps prevent the loss of body heat from evaporation, conduction, and convection.',
                'options' => [
                    ['label' => 'a', 'text' => 'Dry thoroughly, place in radiant heater, monitor temp for 2 hours.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Administer oxygen for the first 30 minutes of life.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Decrease integumentary stimulation after birth.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Maintain environmental temperature at 86°F (30°C).', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In which of the following instances is it safe to continue an oxytocin (Pitocin) induction?',
                'answer' => 'A. When contractions are painful to the mother',
                'explanation' => 'Maternal pain isn\'t in itself an unsafe condition. Painful uterine contractions can be controlled with analgesia.',
                'options' => [
                    ['label' => 'a', 'text' => 'When contractions are painful to the mother', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'When contractions last 100 seconds or more', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'When contractions occur every 90 seconds', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'When the fetal heart rate is 100 beats/minute', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A gravida 2, para 1 with pregnancy-induced hypertension is receiving magnesium sulfate I.V., 2 g/hour via infusion pump. In assessing the client, the nurse notes a decrease in respirations from 16 to 12 breaths/minute and slightly pink-tinged urine (output is 25 ml/hour). The client still complains of feeling sleepy. The nurse\'s action should include:',
                'answer' => 'A. Checking the most recent serum level of magnesium sulfate and notifying the physician of the results.',
                'explanation' => 'Urine that\'s scant (less than 30 ml/hour) and tinged with blood indicates potential renal damage and must be reported to the physician.',
                'options' => [
                    ['label' => 'a', 'text' => 'Check Mg level and notify physician of results.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Turn on left side and take vital signs again.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Flush urinary catheter with normal saline.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Instruct client to turn, cough, and deep breathe every 30 minutes.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client at term arrives in the labor room experiencing contractions every 4 minutes. While she\'s in active labor, the electronic fetal monitor registers a pattern indicating a variable deceleration. Which nursing intervention should be initiated first?',
                'answer' => 'B. Change maternal position.',
                'explanation' => 'A variable deceleration usually indicates fetal cord compression. Changing the mother\'s position usually relieves the pressure on the cord, thereby increasing blood flow to the fetus.',
                'options' => [
                    ['label' => 'a', 'text' => 'Monitor blood pressure every 5 minutes.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Change maternal position.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Increase I.V. fluid rate.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Prepare for immediate cesarean section.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The community health center physician has confirmed that a 16-year-old client is at 16 weeks\' gestation. The client confides to the nurse that she\'s afraid to tell her parents she\'s pregnant. Which of the following best explains the client\'s feelings?',
                'answer' => 'B. The client fears rejection by her family because of her unplanned pregnancy.',
                'explanation' => 'The adolescent\'s perception of parental response causes fear of rejection. In general, adaptation occurs as the pregnancy progresses.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client lacks a stable relationship with her family.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The client fears rejection by her family.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The client\'s parents may force an abortion.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The client can\'t rely on her family for emotional support.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse should anticipate which psychological reactions during the second trimester of pregnancy?',
                'answer' => 'A. Self-centeredness and concentration on the behavior and appearance of children',
                'explanation' => 'Women during the second trimester are somewhat narcissistic; at the same time, they\'re commonly fascinated by children.',
                'options' => [
                    ['label' => 'a', 'text' => 'Self-centeredness and concentration on children', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Extroversion and emotional lability', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ambivalence and uncertainty', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Dismay over body image and readiness for pregnancy to end', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'As the neonate nursery nurse, you are responsible for the initial feeding of a neonate. You give a feeding of plain sterile water. The mother asks why this was given. What response would be best?',
                'answer' => 'A. "Plain sterile water will cause less irritation to the respiratory tract if the baby accidentally breathes some in and is preferred until the baby\'s ability to feed is assessed."',
                'explanation' => 'Plain sterile water is best for the initial feeding because it\'s less irritating to the respiratory tract if any is accidentally aspirated.',
                'options' => [
                    ['label' => 'a', 'text' => 'Plain sterile water is less irritating if aspirated; used until feeding ability is assessed.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"The physician always orders this."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Glucose water would give the baby too many calories."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Formula and breast milk should be withheld for 12 hours after birth."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 3288.5-g baby boy is born by spontaneous vaginal delivery. During the initial assessment at 1 hour postpartum, the nurse notices lanugo, acrocyanosis, mongolian spots, and hemangiomas. Which of these is an abnormal finding in a neonate?',
                'answer' => 'D. Hemangiomas',
                'explanation' => 'Hemangiomas are vascular tumors considered deviations from the norm. The other options are normal neonatal findings.',
                'options' => [
                    ['label' => 'a', 'text' => 'Lanugo', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Acrocyanosis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Mongolian spots', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hemangiomas', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If toxic levels of magnesium sulfate are reached, which of the following is the antidote of choice?',
                'answer' => 'B. Calcium gluconate (Kalcinate)',
                'explanation' => 'Calcium gluconate is the antidote for magnesium sulfate toxicity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Terbutaline (Brethine)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Calcium gluconate (Kalcinate)', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Hydralazine (Apresoline)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Dopamine (Intropin)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client who is 41 weeks pregnant is about to undergo a biophysical profile (BPP) to evaluate her fetus\'s well-being. The nurse knows that which components are included in a BPP? Select all that apply.',
                'answer' => 'A. Fetal tone\nB. Fetal breathing movements\nD. Amniotic fluid volume',
                'explanation' => 'The BPP is an ultrasound assessment of the fetus\'s well-being that includes: nonstress test, fetal tone, fetal breathing, fetal motion, and quantity of amniotic fluid.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fetal tone', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Fetal breathing movements', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Femur length', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Amniotic fluid volume', 'is_correct' => 1],
                    ['label' => 'e', 'text' => 'Biparietal diameter', 'is_correct' => 0],
                    ['label' => 'f', 'text' => 'Crown-rump length', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is palpating the uterus of a client who is 20 weeks pregnant to measure fundal height. Where should the nurse expect to feel the uterine fundus?',
                'answer' => 'At the umbilicus',
                'explanation' => 'At 20 weeks, fundal height should be at approximately the umbilicus. Between weeks 18 and 34, the centimeters measured correlate approximately with the week of gestation.',
                'options' => [
                    ['label' => 'a', 'text' => 'At the xiphoid process', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'At the umbilicus', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Halfway between symphysis and umbilicus', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'At the symphysis pubis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assessment of a client progressing through labor reveals the following findings. Order the findings in the most likely sequence in which they would have occurred. 1. Uncontrollable urge to push 2. Cervical dilation of 7 cm 3. 100% cervical effacement 4. Strong Braxton-Hicks contractions 5. Mild contractions lasting 20 to 40 seconds',
                'answer' => '4, 5, 2, 3, 1',
                'explanation' => 'Strong Braxton-Hicks contractions occur before the onset of true labor. During the latent phase, contractions are mild. Cervical dilation of 7 cm indicates active phase. Effacement of 100% characterizes the transition phase. Uncontrollable urge to push indicates second stage.',
                'options' => [
                    ['label' => 'a', 'text' => '4, 5, 2, 3, 1', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '5, 4, 2, 1, 3', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '5, 2, 3, 4, 1', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '4, 5, 3, 2, 1', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse is administering vitamin K (AquaMEPHYTON) to a neonate following delivery. The medication comes in a concentration of 2 mg/ml and the ordered dose is 0.5 mg to be given subcutaneously. How many milliliters should the nurse administer?',
                'answer' => '0.25 ml',
                'explanation' => 'Using the formula: Dose on hand / Quantity on hand = Dose desired / X. 2 mg/ml = 0.5 mg / X. X = 0.25 ml.',
                'options' => [
                    ['label' => 'a', 'text' => '0.1 ml', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '0.25 ml', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '0.5 ml', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '1 ml', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client has approached the nurse asking for advice on how to deal with his alcohol addiction. The nurse should tell the client that the only effective treatment for alcoholism is:',
                'answer' => 'B. Total abstinence.',
                'explanation' => 'Total abstinence is the only effective treatment for alcoholism. Psychotherapy, attendance at AA meetings, and aversion therapy are all adjunctive therapies.',
                'options' => [
                    ['label' => 'a', 'text' => 'Psychotherapy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Total abstinence', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Alcoholics Anonymous (AA)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Aversion therapy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing care for a client undergoing opiate withdrawal. Opiate withdrawal causes severe physical discomfort and can be life-threatening. To minimize these effects, opiate users are commonly detoxified with:',
                'answer' => 'C. Methadone.',
                'explanation' => 'Methadone is used to detoxify opiate users because it binds with opioid receptors at many sites in the CNS but doesn\'t have the same deleterious effects as other opiates.',
                'options' => [
                    ['label' => 'a', 'text' => 'Barbiturates', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Amphetamines', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Methadone', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Benzodiazepines', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who experiences false sensory perceptions with no basis in reality. These perceptions are known as:',
                'answer' => 'B. Hallucinations.',
                'explanation' => 'Hallucinations are visual, auditory, gustatory, tactile, or olfactory perceptions that have no basis in reality.',
                'options' => [
                    ['label' => 'a', 'text' => 'Delusions', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hallucinations', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Loose associations', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Neologisms', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who is suicidal. When accompanying the client to the bathroom, the nurse should:',
                'answer' => 'D. Observe him.',
                'explanation' => 'The nurse has a responsibility to observe continuously the acutely suicidal client, not provide privacy. The nurse should watch for clues and remove potentially dangerous objects.',
                'options' => [
                    ['label' => 'a', 'text' => 'Give him privacy in the bathroom.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Allow him to shave.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Open the window and allow him to get fresh air.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Observe him.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is developing a care plan for a client with anorexia nervosa. Which action should the nurse include in the plan?',
                'answer' => 'C. Set up a strict eating plan for the client.',
                'explanation' => 'Establishing a consistent eating plan and monitoring the client\'s weight are important for this disorder. The family should be included in the client\'s care.',
                'options' => [
                    ['label' => 'a', 'text' => 'Restrict visits with the family until the client begins to eat.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Provide privacy during meals.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Set up a strict eating plan for the client.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Encourage exercise to reduce anxiety.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client whose husband recently left her is admitted to the hospital with severe depression. The nurse suspects that the client is at risk for suicide. Which of the following questions would be most appropriate and helpful for the nurse to ask during an assessment for suicide risk?',
                'answer' => 'C. "How do you think you would kill yourself?"',
                'explanation' => 'To determine if a client is at risk for suicide, ask if she has a plan. If the client has a plan, she may be closer to carrying out the act.',
                'options' => [
                    ['label' => 'a', 'text' => '"Are you sure you want to kill yourself?"', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I know if my husband left me, I\'d want to kill myself."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"How do you think you would kill yourself?"', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Why don\'t you just look at the positives in your life?"', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assessment findings in a client abusing opiates, such as morphine, include:',
                'answer' => 'D. Euphoria and constricted pupils.',
                'explanation' => 'Assessment findings in a client abusing opiates include agitation, slurred speech, euphoria, and constricted pupils.',
                'options' => [
                    ['label' => 'a', 'text' => 'Dilated pupils and slurred speech.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Rapid speech and agitation.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Dilated pupils and agitation.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Euphoria and constricted pupils.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client experiencing an anxiety attack. Appropriate nursing interventions include:',
                'answer' => 'C. Staying with the client and speaking in short sentences.',
                'explanation' => 'Appropriate nursing interventions for an anxiety attack include using short sentences, staying with the client, decreasing stimuli, and remaining calm.',
                'options' => [
                    ['label' => 'a', 'text' => 'Turning on the lights and opening the windows.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Leaving the client alone.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Staying with the client and speaking in short sentences.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Turning on stereo music.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a new group of mental health aides. The nurse should teach the aides that setting limits is most important for:',
                'answer' => 'B. A manic client.',
                'explanation' => 'Setting limits for unacceptable behavior is most important in a manic client. Depressed, anxious, or suicidal clients don\'t physically test the limits of the caregiver.',
                'options' => [
                    ['label' => 'a', 'text' => 'A depressed client.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A manic client.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'A suicidal client.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'An anxious client.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is admitted with a diagnosis of delusions of grandeur. This diagnosis reflects a belief that one is:',
                'answer' => 'A. Highly important or famous.',
                'explanation' => 'A delusion of grandeur is a false belief that one is highly important or famous.',
                'options' => [
                    ['label' => 'a', 'text' => 'Highly important or famous.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Being persecuted.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Connected to events unrelated to oneself.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Responsible for the evil in the world.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client, a Vietnam veteran, who exhibits signs and symptoms of posttraumatic stress disorder. Signs and symptoms of posttraumatic stress disorder include:',
                'answer' => 'A. Hyperalertness and sleep disturbances.',
                'explanation' => 'Signs and symptoms of posttraumatic stress disorder include hyperalertness, sleep disturbances, exaggerated startle, survival guilt, and memory impairment.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hyperalertness and sleep disturbances.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Memory loss of traumatic event and somatic distress.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Feelings of hostility and violent behavior.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Sudden behavioral changes and anorexia.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with manic depression. The care plan for a client in a manic state would include:',
                'answer' => 'D. Listening attentively with a neutral attitude and avoiding power struggles.',
                'explanation' => 'The nurse should listen to the client\'s requests, express willingness to seriously consider the requests, and respond later.',
                'options' => [
                    ['label' => 'a', 'text' => 'Offering high-calorie meals and forcing client to finish all food.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Insisting client remain active all day to sleep at night.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Allowing hyperactive, demanding behavior without setting limits.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Listening attentively with neutral attitude; avoiding power struggles.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client is a Vietnam War veteran with a diagnosis of posttraumatic stress disorder. He has a history of nightmares, depression, hopelessness, and alcohol abuse. Which option offers the client the most lasting relief of his symptoms?',
                'answer' => 'A. The opportunity to verbalize memories of trauma to a sympathetic listener.',
                'explanation' => 'Clients with posttraumatic stress disorder can obtain the most lasting relief if they verbalize memories of the trauma to a sympathetic listener.',
                'options' => [
                    ['label' => 'a', 'text' => 'Verbalizing memories of trauma to a sympathetic listener.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Family support', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Prescribed medications taken as ordered.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Alcoholics Anonymous (AA) meetings.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is admitted for detoxification after a cocaine overdose. The client tells the nurse that he frequently uses cocaine but that he can control his use if he chooses. Which coping mechanism is he using?',
                'answer' => 'D. Denial',
                'explanation' => 'Denial is an unconscious defense mechanism in which emotional conflict and anxiety is avoided by refusing to acknowledge feelings or external facts that are consciously intolerable.',
                'options' => [
                    ['label' => 'a', 'text' => 'Withdrawal', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Logical thinking', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Repression', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Denial', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 22-year-old client is diagnosed with dependent personality disorder. Which behavior is most likely evidence of ineffective individual coping?',
                'answer' => 'A. Inability to make choices and decisions without advice',
                'explanation' => 'Individuals with dependent personality disorder typically show indecisiveness, submissiveness, and clinging behaviors so that others will make decisions for them.',
                'options' => [
                    ['label' => 'a', 'text' => 'Inability to make choices and decisions without advice', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Showing interest only in solitary activities', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Avoiding developing relationships', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Recurrent self-destructive behavior with depression', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The major goal of therapy in crisis intervention is to:',
                'answer' => 'B. Resolve the immediate problem.',
                'explanation' => 'During a period of crisis, the major goal is to resolve the immediate problem with hopes of getting the individual to the level of functioning that existed before the crisis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Withdraw from the stress.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Resolve the immediate problem.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Decrease anxiety.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Provide documentation of events.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 38-year-old client is admitted for alcohol withdrawal. The most common early sign or symptom that this client is likely to experience is:',
                'answer' => 'D. Perceptual disorders.',
                'explanation' => 'Perceptual disorders, especially frightening visual hallucinations, are very common with alcohol withdrawal.',
                'options' => [
                    ['label' => 'a', 'text' => 'Impending coma.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Manipulating behavior.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Suppression.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Perceptual disorders.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client is admitted with a diagnosis of schizotypal personality disorder. Which signs would this client exhibit during social situations?',
                'answer' => 'B. Paranoid thoughts',
                'explanation' => 'Clients with schizotypal personality disorder experience excessive social anxiety that can lead to paranoid thoughts.',
                'options' => [
                    ['label' => 'a', 'text' => 'Aggressive behavior', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Paranoid thoughts', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Emotional affect', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Independence needs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client in an acute manic state. What\'s the most effective nursing action for this client?',
                'answer' => 'B. Reducing his stimulation.',
                'explanation' => 'Reducing stimuli helps to reduce hyperactivity during a manic state. The focus of treatment for a client in the manic state is behavior control.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assigning him to group activities', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Reducing his stimulation', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Assisting him with self-care', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Helping him express his feelings', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client diagnosed with bulimia. The most appropriate initial goal for a client diagnosed with bulimia is to:',
                'answer' => 'C. Identify anxiety-causing situations.',
                'explanation' => 'Bulimic behavior is generally a maladaptive coping response to stress and underlying issues. The client must identify anxiety-causing situations that stimulate the bulimic behavior.',
                'options' => [
                    ['label' => 'a', 'text' => 'Avoid shopping for large amounts of food.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Control eating impulses.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Identify anxiety-causing situations.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Eat only three meals per day.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a 40-year-old client. Which behavior by the client indicates adult cognitive development?',
                'answer' => 'C. Generates new levels of awareness.',
                'explanation' => 'Adults between ages 31 and 45 generate new levels of awareness.',
                'options' => [
                    ['label' => 'a', 'text' => 'Has perceptions based on reality.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Assumes responsibility for actions.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Generates new levels of awareness.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Has maximum ability to solve problems.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client suffering from stress and anxiety. A common physiological response to stress and anxiety is:',
                'answer' => 'B. Diarrhea.',
                'explanation' => 'Diarrhea is a common physiological response to stress and anxiety.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sedation.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Diarrhea.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Vertigo.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Urticaria.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a client for lifestyle factors that might affect normal coping. Which factor would the nurse most likely consider?',
                'answer' => 'A. Inadequate diet',
                'explanation' => 'Poor, inadequate diet is the only option considered a lifestyle factor. Divorce, job promotion, and adopting a child are life events.',
                'options' => [
                    ['label' => 'a', 'text' => 'Inadequate diet', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Divorce', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Job promotion', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Adopting a child', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with bipolar disorder is being treated with lithium for the first time. The nurse should observe the client for which common adverse effect of lithium?',
                'answer' => 'C. Polyuria',
                'explanation' => 'Polyuria commonly occurs early in the treatment with lithium and could result in fluid volume deficit.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sexual dysfunction', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Constipation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Polyuria', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Seizures', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is admitted for an overdose of amphetamines. When assessing this client, the nurse should expect to see:',
                'answer' => 'A. Tension and irritability.',
                'explanation' => 'An amphetamine is a nervous system stimulant that\'s subject to abuse because of its ability to produce wakefulness and euphoria. An overdose increases tension and irritability.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tension and irritability.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Slow pulse.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hypotension.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Constipation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During a shift report, the nurse learns that she\'ll be providing care for a client who is vulnerable to panic attack. Treatment for panic attacks includes behavioral therapy, supportive psychotherapy, and medication such as:',
                'answer' => 'B. Antianxiety drugs.',
                'explanation' => 'Antianxiety drugs provide symptomatic relief. Barbiturates and amphetamines can precipitate panic attacks.',
                'options' => [
                    ['label' => 'a', 'text' => 'Barbiturates', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Antianxiety drugs', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Depressants', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Amphetamines', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client comes to the emergency department while experiencing a panic attack. The nurse can best respond to a client having a panic attack by:',
                'answer' => 'A. Staying with the client until the attack subsides.',
                'explanation' => 'The nurse should remain with the client until the attack subsides. If the client is left alone, he may become more anxious.',
                'options' => [
                    ['label' => 'a', 'text' => 'Staying with the client until the attack subsides.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Telling the client everything is under control.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Telling the client to lie down and rest.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Talking continually to explain what\'s happening.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 24-year-old client is experiencing an acute schizophrenic episode. He has vivid hallucinations that are making him agitated. The nurse\'s best response at this time would be to:',
                'answer' => 'B. Explore the content of the hallucinations.',
                'explanation' => 'Exploring the content of the hallucinations will help the nurse understand the client\'s perspective on the situation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Take the client\'s vital signs.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Explore the content of the hallucinations.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Tell him his fear is unrealistic.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Engage the client in reality-oriented activities.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with paranoid type schizophrenia becomes angry and tells the nurse to leave him alone. The nurse should:',
                'answer' => 'A. Tell him that she\'ll leave for now but will return soon.',
                'explanation' => 'If the client tells the nurse to leave, the nurse should leave but let the client know that she\'ll return so that he doesn\'t feel abandoned.',
                'options' => [
                    ['label' => 'a', 'text' => 'Leave for now but will return soon.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Ask if it\'s okay if she sits quietly with him.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ask him why he wants to be left alone.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Tell him she won\'t let anything happen to him.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client begins taking haloperidol (Haldol). After a few days, he experiences severe tonic contractures of muscles in the neck, mouth, and tongue. The nurse should recognize this as:',
                'answer' => 'D. Dystonia.',
                'explanation' => 'These symptoms describe dystonia, which commonly occurs after a few days of treatment with haloperidol.',
                'options' => [
                    ['label' => 'a', 'text' => 'Psychotic symptoms.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Parkinsonism.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Akathisia.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Dystonia.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse must administer a medication to reverse or prevent Parkinson-type symptoms in a client receiving an antipsychotic. The medication the client will likely receive is:',
                'answer' => 'A. Benztropine (Cogentin).',
                'explanation' => 'Benztropine, trihexyphenidyl, or amantadine is prescribed for a client with Parkinson-type symptoms.',
                'options' => [
                    ['label' => 'a', 'text' => 'Benztropine (Cogentin)', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Diphenhydramine (Benadryl)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Propranolol (Inderal)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Haloperidol (Haldol)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing care for a female client with a history of schizophrenia who is experiencing hallucinations. The physician orders 200 mg of haloperidol (Haldol) orally or I.M. every 4 hours as needed. What\'s the nurse\'s best action?',
                'answer' => 'C. Call the physician to clarify the order because the dosage is too high.',
                'explanation' => 'The dosage is too high (normal dosage ranges from 5 to 10 mg daily).',
                'options' => [
                    ['label' => 'a', 'text' => 'Administer haloperidol orally if the client agrees.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Call to clarify whether to give orally or I.M.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Call to clarify because the dosage is too high.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Withhold haloperidol because it may worsen hallucinations.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing care to a client with catatonic type of schizophrenia who exhibits extreme negativism. To help the client meet his basic needs, the nurse should:',
                'answer' => 'C. Tell the client specifically and concisely what needs to be done.',
                'explanation' => 'The client needs to be informed of the activity and when it will be done. Giving the client choices isn\'t desirable because he can be manipulative or refuse to do anything.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ask which activity he would prefer to do first.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Negotiate a time when the client will perform activities.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tell the client specifically and concisely what needs to be done.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Prepare the client ahead of time for the activity.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which information is most important for the nurse to include in a teaching plan for a schizophrenic client taking clozapine (Clozaril)?',
                'answer' => 'B. Report a sore throat or fever to the physician immediately.',
                'explanation' => 'A sore throat and fever are indications of an infection caused by agranulocytosis, a potentially life-threatening complication of clozapine.',
                'options' => [
                    ['label' => 'a', 'text' => 'Monthly blood tests will be necessary.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Report a sore throat or fever to the physician immediately.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Blood pressure must be monitored for hypertension.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Stop the medication when symptoms subside.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with manic episodes is taking lithium. Which electrolyte level should the nurse check before administering this medication?',
                'answer' => 'B. Sodium',
                'explanation' => 'Lithium is chemically similar to sodium. When sodium levels are reduced, lithium is reabsorbed by the kidneys, increasing the risk of toxicity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Calcium', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Sodium', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Chloride', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Potassium', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is admitted to the inpatient unit of the mental health center with a diagnosis of paranoid schizophrenia. He\'s shouting that the government of France is trying to assassinate him. Which of the following responses is most appropriate?',
                'answer' => 'B. "I find it hard to believe that a foreign government or anyone else is trying to hurt you. You must feel frightened by this."',
                'explanation' => 'Responses should focus on reality while acknowledging the client\'s feelings. Arguing with the client or denying his belief isn\'t therapeutic.',
                'options' => [
                    ['label' => 'a', 'text' => '"I think you\'re wrong. France is a friendly country."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I find it hard to believe. You must feel frightened by this."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"You\'re wrong. Nobody is trying to kill you."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"A foreign government is trying to kill you? Tell me more."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client has been receiving chlorpromazine (Thorazine), an antipsychotic, to treat his psychosis. Which finding should alert the nurse that the client is experiencing pseudoparkinsonism?',
                'answer' => 'C. Tremors, shuffling gait, masklike face',
                'explanation' => 'Pseudoparkinsonism may appear 1 to 5 days after starting an antipsychotic and may include drooling, rigidity, and pill rolling.',
                'options' => [
                    ['label' => 'a', 'text' => 'Restlessness, difficulty sitting still, pacing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Involuntary rolling of the eyes', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tremors, shuffling gait, masklike face', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Extremity and neck spasms, facial grimacing', 'is_correct' => 0],
                ]
            ],
[
                'question_text' => 'A 54-year-old female was found unconscious on the floor of her bathroom with self-inflicted wrist lacerations. She was taken to the emergency department. When she was stable, the client was transferred to the inpatient psychiatric unit for observation and treatment with antidepressants. Now that the client is feeling better, which nursing intervention is most appropriate?',
                'answer' => 'D. Continuing suicide precautions',
                'explanation' => 'As antidepressants begin to take effect and the client feels better, she may have the energy to initiate and complete another suicide attempt. As the client\'s energy level increases, the nurse must continue to be vigilant to the risk of suicide.',
                'options' => [
                    ['label' => 'a', 'text' => 'Observing for extrapyramidal symptoms', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Beginning a therapeutic relationship', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Canceling any no-suicide contracts', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Continuing suicide precautions', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 26-year-old male reports losing his sight in both eyes. He\'s diagnosed as having a conversion disorder and is admitted to the psychiatric unit. Which nursing intervention would be most appropriate for this client?',
                'answer' => 'A. Not focusing on his blindness',
                'explanation' => 'Focusing on the client\'s blindness can positively reinforce the blindness and further promote the use of maladaptive behaviors to obtain secondary gains.',
                'options' => [
                    ['label' => 'a', 'text' => 'Not focusing on his blindness', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Providing self-care for him', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Telling him that his blindness isn\'t real', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Teaching eye exercises to strengthen his eyes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client has a diagnosis of borderline personality disorder. She has attached herself to one nurse and refuses to speak with other staff members. She tells the nurse that the other nurses are mean, withhold her medication, and mistreat her. Which intervention would be most appropriate for the nursing staff to implement?',
                'answer' => 'B. Rotate the nurses who are assigned to the client.',
                'explanation' => 'Rotating staff members who work with a client with a borderline personality disorder keeps the client from becoming dependent on any one nurse and reduces the use of splitting behaviors and her fear of abandonment.',
                'options' => [
                    ['label' => 'a', 'text' => 'Provide an unstructured environment.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Rotate the nurses assigned to the client.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Ignore the client\'s behaviors.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Bend unit rules to meet the client\'s needs.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is being admitted to the substance abuse unit for alcohol detoxification. As part of the intake interview, the nurse asks him when he had his last alcoholic drink. He says that he had his last drink 6 hours before admission. Based on this response, the nurse should expect early withdrawal symptoms to:',
                'answer' => 'B. Begin anytime within the next 1 to 2 days.',
                'explanation' => 'Acute withdrawal symptoms from alcohol may begin 6 hours after the client has stopped drinking and peak 1 to 2 days later. Delirium tremens may occur 2 to 4 days up to 7 days after the last drink.',
                'options' => [
                    ['label' => 'a', 'text' => 'Not occur at all; the time period has passed.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Begin anytime within the next 1 to 2 days.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Begin within 2 to 7 days.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Begin after 7 days.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse in the substance abuse unit is trying to encourage a client to attend Alcoholics Anonymous (AA) meetings. When the client asks the nurse what he must do to become a member, the nurse should respond:',
                'answer' => 'C. Admit you\'re powerless over alcohol and that you need help.',
                'explanation' => 'The first of the Twelve Steps of AA is admitting that an individual is powerless over alcohol and that life has become unmanageable.',
                'options' => [
                    ['label' => 'a', 'text' => 'You must first stop drinking.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Your physician must refer you to this program.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Admit you\'re powerless over alcohol and need help.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'You must bring along a friend who will support you.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing a 15-year-old female who is being admitted for treatment of anorexia nervosa. Which clinical manifestation is the nurse most likely to find?',
                'answer' => 'C. Parotid gland tenderness',
                'explanation' => 'Frequent vomiting causes tenderness and swelling of the parotid glands. The reduced metabolism that occurs with severe weight loss produces bradycardia and cold extremities.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tachycardia', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Warm, flushed extremities', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Parotid gland tenderness', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Coarse hair growth', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assessing an adult\'s developmental stage. The nurse should consider:',
                'answer' => 'C. Previous problem-solving strategies.',
                'explanation' => 'The nurse can use problem-solving strategies to assess an adult\'s developmental stage as it relates to intellectual functioning such as problem-solving.',
                'options' => [
                    ['label' => 'a', 'text' => 'Height and weight.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Blood pressure.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Previous problem-solving strategies.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Pulse rate.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following factors would have the most influence on the outcome of a crisis situation?',
                'answer' => 'B. Previous coping skills',
                'explanation' => 'Coping is a process by which a person deals with problems using cognitive and noncognitive components. Cognitive responses come from learned skills; noncognitive responses are automatic.',
                'options' => [
                    ['label' => 'a', 'text' => 'Age', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Previous coping skills', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Self-esteem', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Perception of the problem', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for an elderly client in a long-term care facility. The client has a history of attempted suicide. The nurse observes the client giving away personal belongings and has heard the client express feelings of hopelessness to other residents. Which intervention should the nurse perform first?',
                'answer' => 'B. Removing items that the client could use in a suicide attempt',
                'explanation' => 'The nurse\'s first responsibility is to protect the client from injuring himself. Listening and being nonjudgmental are important elements of the nurse\'s communication with the client.',
                'options' => [
                    ['label' => 'a', 'text' => 'Setting aside time to listen to the client', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Removing items that the client could use in a suicide attempt', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Communicating a nonjudgmental attitude', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Referring the client to a mental health professional', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for an adolescent female who reports amenorrhea, weight loss, and depression. Which additional assessment finding would suggest that the woman has an eating disorder?',
                'answer' => 'D. Excessive and ritualized exercise',
                'explanation' => 'A client with an eating disorder will normally exercise to excess in an effort to burn as many calories as possible.',
                'options' => [
                    ['label' => 'a', 'text' => 'Wearing tight-fitting clothing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Increased blood pressure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Oily skin', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Excessive and ritualized exercise', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A high school student is referred to the school nurse for suspected substance abuse. Following the nurse\'s assessment and interventions, what would be the most desirable outcome?',
                'answer' => 'B. The student accepts a referral to a substance abuse counselor.',
                'explanation' => 'All of the outcomes stated are desirable; however, the best outcome is that the student would agree to seek the assistance of a professional substance abuse counselor.',
                'options' => [
                    ['label' => 'a', 'text' => 'The student discusses conflicts over drug use.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The student accepts a referral to a substance abuse counselor.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The student agrees to inform his parents of the problem.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The student reports increased comfort with making choices.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is using drawing, puppetry, and other forms of play therapy while treating a terminally ill, school-age child. The purpose of these techniques is to help the child:',
                'answer' => 'C. Express feelings that he can\'t articulate.',
                'explanation' => 'Children may not have the verbal and cognitive skills to express what they feel and may benefit from alternative modes of expression.',
                'options' => [
                    ['label' => 'a', 'text' => 'Internalize his feelings about death and dying.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Accept responsibility for his situation.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Express feelings that he can\'t articulate.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Have a good time while he\'s in the hospital.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is working with a client who abuses alcohol. Which of the following facts should the nurse communicate to the client?',
                'answer' => 'A. Abstinence is the basis for successful treatment.',
                'explanation' => 'The foundation of any treatment for alcoholism is abstinence.',
                'options' => [
                    ['label' => 'a', 'text' => 'Abstinence is the basis for successful treatment.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'AA meetings every day will cure alcoholism.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'For treatment to be successful, family members must participate.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'An occasional social drink is acceptable behavior.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client exhibits the following defining characteristics: denial of problems that are evident to others, expressions of shame or guilt, perceptions of self as being unable to deal with events, and projection of blame or responsibility for problems onto others. How would a nurse diagnose this client?',
                'answer' => 'B. Chronic low self-esteem',
                'explanation' => 'The defining characteristics are those of chronic low self-esteem. The definition of this diagnosis is negative self-evaluation, along with negative feelings about self or capabilities.',
                'options' => [
                    ['label' => 'a', 'text' => 'Anxiety', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Chronic low self-esteem', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Ineffective denial', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ineffective individual coping', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What herbal medication for depression, widely used in Europe, is now being prescribed in the United States?',
                'answer' => 'C. St. John\'s wort',
                'explanation' => 'St. John\'s wort has been found to have serotonin-elevating properties, similar to prescription antidepressants.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ginkgo biloba', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Echinacea', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'St. John\'s wort', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Ephedra', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with bulimia. Strict management of dietary intake is necessary. Which intervention is also important?',
                'answer' => 'C. Let the client choose her own food. If she eats everything she orders, then stay with her for 1 hour after each meal.',
                'explanation' => 'Allowing the client to select her own food from the menu will help her feel some sense of control. She must then eat 100% of what she selected. Remaining with the client for at least 1 hour after eating will prevent purging.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fill out the menu and make sure she eats at least half.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Let her eat in private, then engage in social activities for 2 hours.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Let her choose her own food. Stay with her for 1 hour after meals.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Let her eat food brought by family; keep strict calorie count.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 15-year-old client is brought to the clinic by her mother. Her mother expresses concern about her daughter\'s weight loss and constant dieting. Which comment indicates that the client may be suffering from anorexia nervosa?',
                'answer' => 'C. "I just can\'t seem to get down to the weight I want to be. I\'m so fat compared to other girls."',
                'explanation' => 'Low self-esteem is the highest risk factor for anorexia nervosa. Constant dieting to get down to a desirable weight is characteristic of the disorder.',
                'options' => [
                    ['label' => 'a', 'text' => '"I like the way I look. I just need to keep my weight down."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I don\'t like the food my mother cooks. I eat plenty of fast food."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I can\'t get down to the weight I want. I\'m so fat compared to other girls."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"I do diet around my periods, otherwise I just get so bloated."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which psychological or personality factors are most likely to predispose an individual to medication abuse?',
                'answer' => 'A. Low self-esteem and unresolved rage',
                'explanation' => 'Low self-esteem and repressed anger and rage as well as depression can predispose an individual to search for solace in addictive medications.',
                'options' => [
                    ['label' => 'a', 'text' => 'Low self-esteem and unresolved rage', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Desire to inflict pain upon oneself', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Obsessive-compulsive disorder', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Codependency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client chronically complains of being unappreciated and misunderstood by others. She\'s argumentative and sullen. She always blames others for her failure to complete work assignments. She expresses feelings of envy toward people she perceives as more fortunate. The client most likely suffers from which of the following personality disorders?',
                'answer' => 'B. Passive-aggressive personality disorder',
                'explanation' => 'The client with passive-aggressive personality disorder displays a pervasive pattern of negative attitudes, chronic complaints, and passive resistance to demands for adequate social and occupational performance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Dependent personality disorder', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Passive-aggressive personality disorder', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Avoidant personality disorder', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Obsessive-compulsive disorder', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client diagnosed with depression tells the nurse, "I won\'t allow myself to cry because it upsets the whole family when I cry." This is an example of:',
                'answer' => 'C. Rationalization.',
                'explanation' => 'Rationalization is a defense mechanism used to justify actions or feelings with seemingly reasonable explanations.',
                'options' => [
                    ['label' => 'a', 'text' => 'Manipulation.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Insight.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Rationalization.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Repression.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client diagnosed with major depression has started taking amitriptyline (Elavil), a tricyclic antidepressant. What\'s a common adverse effect of this drug?',
                'answer' => 'B. Dry mouth',
                'explanation' => 'Tricyclic antidepressants can have anticholinergic adverse effects, with dry mouth being the most common.',
                'options' => [
                    ['label' => 'a', 'text' => 'Weight loss', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Dry mouth', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Increased blood pressure', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Muscle spasms', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client has received treatment for depression for 3 weeks. Which behavior suggests that the client is recovering from depression?',
                'answer' => 'A. The client talks about the difficulties of returning to college after discharge.',
                'explanation' => 'By talking about returning to college, the client is demonstrating an interest in making plans for the future, which is a sign of recovery from depression.',
                'options' => [
                    ['label' => 'a', 'text' => 'Talks about difficulties of returning to college after discharge.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Spends most of the day sitting alone in the corner.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Wears a hospital gown instead of street clothes.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Shows no emotion when visitors leave.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client in the manic phase of bipolar disorder constantly belittles other clients and demands special favors from the nurses. Which nursing intervention would be most appropriate for this client?',
                'answer' => 'B. Set limits with consequences for belittling or demanding behavior.',
                'explanation' => 'To protect others from a client who exhibits belittling and demanding behaviors, the nurse may need to set limits with consequences for noncompliance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ask other clients and staff to ignore the behavior.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Set limits with consequences for belittling or demanding behavior.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Offer an antianxiety drug when belittling or demanding behavior occurs.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Offer stimulating activities to distract him.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with hypochondriasis. Which behavior would the nurse most likely encounter?',
                'answer' => 'C. Expression of fear of colorectal cancer following 3 days of constipation',
                'explanation' => 'The client with hypochondriasis is preoccupied with having a serious disease. She may convince herself that a relatively minor symptom is a sign of a serious disorder.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ready acceptance that all tests are normal.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Expression of fear of dying with advanced breast cancer.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Fear of colorectal cancer following 3 days of constipation.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Lack of concern about having a serious disease.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client who has been diagnosed with hypochondriasis. The client attributes his cough to tuberculosis. A chest X-ray and skin test are negative. The client begins to complain about the sudden onset of chest pain. How should the nurse react initially?',
                'answer' => 'C. Report the complaint of chest pain to the physician.',
                'explanation' => 'Because of the risk of missing an actual medical problem, any new symptoms reported by a client with hypochondriasis should be reported to the physician.',
                'options' => [
                    ['label' => 'a', 'text' => 'Let the client know the nurse understands his fears.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encourage the client to discuss his fear of serious illness.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Report the complaint of chest pain to the physician.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Determine if the illness is fulfilling a psychological need.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is talking with a client who recently attempted suicide. The client asks her not to tell anyone one about their conversation. How should the nurse respond?',
                'answer' => 'A. "I\'ll need to share information with the rest of your health care team if it\'s important to your care."',
                'explanation' => 'The nurse must tell the client that she\'ll share information if it affects his safety or his care. The nurse shouldn\'t promise to withhold information.',
                'options' => [
                    ['label' => 'a', 'text' => '"I\'ll need to share information with your health care team if important to your care."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"I promise I won\'t tell anyone."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I promise I won\'t tell anyone unless you give me permission."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Please don\'t tell me anything you wouldn\'t want others to know."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is administering atropine sulfate to a client about to undergo electroconvulsive therapy. Which assessment indicates that the medication is effective?',
                'answer' => 'B. The client states that his mouth is dry.',
                'explanation' => 'Atropine sulfate is administered approximately 30 minutes before electroconvulsive therapy to reduce oral secretions; therefore, the client\'s mouth would feel dry.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client\'s heart rate is 48 beats/minute.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The client states that his mouth is dry.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The client appears calm and relaxed.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The client falls asleep.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is documenting a care plan for a client who has undergone electroconvulsive therapy. Which intervention should the nurse include?',
                'answer' => 'D. Reorienting the client to time and place',
                'explanation' => 'Confusion and temporary memory loss are the most common adverse effects of electroconvulsive therapy. The nurse should continually reorient the client to time and place as he wakes up.',
                'options' => [
                    ['label' => 'a', 'text' => 'Monitoring vital signs every hour for 4 hours', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Placing the client in Trendelenburg\'s position', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Encouraging early ambulation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Reorienting the client to time and place', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client in the manic phase of bipolar disorder who is ready for discharge from the psychiatric unit. As the nurse begins to terminate the nurse-client relationship, which client response is most appropriate?',
                'answer' => 'A. Expressing feelings of anxiety',
                'explanation' => 'Anxiety is a normal reaction to the termination of the nurse-client relationship. The nurse should help the client explore his feelings about the end of the therapeutic relationship.',
                'options' => [
                    ['label' => 'a', 'text' => 'Expressing feelings of anxiety', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Displaying anger, shouting, and banging the table.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Withdrawing from the nurse in silence', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Rationalizing that everything comes to an end', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with a borderline personality disorder has been playing one staff member against another. In formulating a care plan, the nursing staff should include which intervention?',
                'answer' => 'C. Rotating staff members who work with the client',
                'explanation' => 'Rotating staff members who care for a client with borderline personality disorder reduces the incidence of splitting behaviors. Helping the client learn to relate to several staff members may reduce fears of abandonment.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assigning the same staff members to work with the client', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Avoiding setting limits', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Rotating staff members who work with the client', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Avoiding interaction until splitting behaviors stop', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is planning care for a client admitted to the psychiatric unit with a diagnosis of paranoid schizophrenia. Which nursing diagnosis should receive the highest priority?',
                'answer' => 'A. Risk for self- or other-directed violence',
                'explanation' => 'Because of such factors as suspiciousness, anxiety, and hallucinations, the client with paranoid schizophrenia is at risk for violence toward himself or others.',
                'options' => [
                    ['label' => 'a', 'text' => 'Risk for self- or other-directed violence', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Imbalanced nutrition', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ineffective coping', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Impaired verbal communication', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a psychiatric client about her prescribed drugs, chlorpromazine and benztropine. Why is benztropine administered?',
                'answer' => 'B. To reduce extrapyramidal symptoms',
                'explanation' => 'Benztropine is an anticholinergic medication, administered to reduce the extrapyramidal adverse effects of chlorpromazine and other antipsychotic medications.',
                'options' => [
                    ['label' => 'a', 'text' => 'To reduce psychotic symptoms', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To reduce extrapyramidal symptoms', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'To control nausea and vomiting', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To relieve anxiety', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is leading group therapy with psychiatric clients. During the working phase, what should the nurse do?',
                'answer' => 'C. Encourage group cohesiveness.',
                'explanation' => 'During the working phase, or the middle phase of a group, the nurse continues to encourage cohesiveness among its members.',
                'options' => [
                    ['label' => 'a', 'text' => 'Explain the purposes and goals of the group.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Offer advice to help resolve conflicts.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Encourage group cohesiveness.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Encourage discussion of feelings of loss regarding termination.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is admitted to the substance abuse unit for alcohol detoxification. Which medication is the nurse most likely to administer to reduce the symptoms of alcohol withdrawal?',
                'answer' => 'D. Chlordiazepoxide (Librium)',
                'explanation' => 'Chlordiazepoxide and other tranquilizers help reduce the symptoms of alcohol withdrawal.',
                'options' => [
                    ['label' => 'a', 'text' => 'Naloxone (Narcan)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Haloperidol (Haldol)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Magnesium sulfate', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Chlordiazepoxide (Librium)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The client tells the nurse he was involved in a car accident while he was intoxicated. What would be the most therapeutic response from the nurse?',
                'answer' => 'B. "Tell me how you feel about the accident."',
                'explanation' => 'An open-ended statement or question is the most therapeutic response. It encourages the widest range of client responses and shows the client that the nurse is interested in his feelings.',
                'options' => [
                    ['label' => 'a', 'text' => '"Why didn\'t you get someone else to drive you?"', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Tell me how you feel about the accident."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"You should know better than to drink and drive."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I recommend that you attend an AA meeting."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client suffers from depression after the accidental death of her daughter. After a suicide attempt, the client is admitted to the psychiatric unit. During the admission interview, the client tells the nurse that she no longer wants to die. The nurse should:',
                'answer' => 'C. Inspect the client\'s personal belongings for potentially dangerous objects.',
                'explanation' => 'The client must be protected from harming herself. This includes checking all personal items that the client brought to the hospital.',
                'options' => [
                    ['label' => 'a', 'text' => 'Suggest that the client no longer requires close observation.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Place the client in a private room away from the nurses\' station.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Inspect personal belongings for dangerous objects.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Avoid further discussion of suicide unless the client brings it up.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client diagnosed with panic disorder. The client begins to hyperventilate. How should the nurse respond initially?',
                'answer' => 'A. Stay with the client during the panic attack.',
                'explanation' => 'Because the presence of a calm nurse provides a feeling of security, the nurse should remain with a client during an anxiety attack and assure the client of his safety.',
                'options' => [
                    ['label' => 'a', 'text' => 'Stay with the client during the panic attack.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Shout for help and obtain assistance.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Teach the client relaxation exercises.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Help the client explore the reason for the anxiety.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with panic disorder who has difficulty sleeping. Which nursing intervention would best help the client achieve healthy long-term sleeping habits?',
                'answer' => 'B. Encouraging the use of relaxation exercises',
                'explanation' => 'Relaxation exercises provide the client with a healthy way to gain control over anxiety. These exercises also produce a physiological response opposite to that produced by stress.',
                'options' => [
                    ['label' => 'a', 'text' => 'Administering sleeping pills', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encouraging the use of relaxation exercises', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Suggesting he talk with other clients until he feels ready to sleep', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Telling him to play ping-pong in the day room', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A teenager was driving a car that slipped off an icy road, killing two of his friends. He repeatedly tells the nurse that he should be dead instead of his friends. The client\'s behavior is an example of:',
                'answer' => 'A. Survivor\'s guilt.',
                'explanation' => 'Individuals who survive a traumatic experience in which others have died commonly report powerful feelings of guilt that they survived and others didn\'t.',
                'options' => [
                    ['label' => 'a', 'text' => 'Survivor\'s guilt.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Denial.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Anticipatory grief.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Repression.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with schizophrenia. Which of the following outcomes is least desirable?',
                'answer' => 'A. The client spends more time by himself.',
                'explanation' => 'The client with schizophrenia is commonly socially isolated and withdrawn; therefore, having the client spend more time by himself wouldn\'t be a desirable outcome.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client spends more time by himself.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The client doesn\'t engage in delusional thinking.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The client doesn\'t harm himself or others.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The client demonstrates ability to meet self-care needs.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with schizophrenia who experiences auditory hallucinations. The client appears to be listening to someone who isn\'t visible. He gestures, shouts angrily, and stops shouting in mid-sentence. Which nursing intervention is the most appropriate?',
                'answer' => 'C. Acknowledge that the client is hearing voices, but make it clear that the nurse doesn\'t hear these voices.',
                'explanation' => 'By acknowledging that the client hears voices, the nurse conveys acceptance of the client. By letting the client know that the nurse doesn\'t hear the voices, the nurse avoids reinforcing the hallucination.',
                'options' => [
                    ['label' => 'a', 'text' => 'Approach the client and touch him to get his attention.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encourage the client to go to his room where he\'ll have fewer distractions.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Acknowledge he hears voices, but make clear the nurse doesn\'t hear them.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Ask the client to describe what the voices are saying.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with schizophrenia who receives fluphenazine (Prolixin) develops pseudoparkinsonism and akinesia. What drug would the nurse administer to minimize extrapyramidal symptoms?',
                'answer' => 'A. Benztropine (Cogentin)',
                'explanation' => 'Benztropine mesylate is an anticholinergic drug administered to reduce extrapyramidal adverse effects in the client taking antipsychotic drugs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Benztropine (Cogentin)', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Dantrolene (Dantrium)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Clonazepam (Klonopin)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Diazepam (Valium)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client being treated for alcoholism. Before initiating therapy with disulfiram (Antabuse), the nurse teaches the client that he must read labels carefully on which of the following products?',
                'answer' => 'B. Aftershave lotion',
                'explanation' => 'Disulfiram may be given to clients with chronic alcohol abuse. Even alcohol rubbed onto the skin can produce a reaction. The client must be taught to read ingredient labels carefully to avoid products containing alcohol such as aftershave lotions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Carbonated beverages', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Aftershave lotion', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Toothpaste', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Cheese', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which statement about somatoform pain disorder is accurate?',
                'answer' => 'B. The pain is real to the client, even though there may not be an organic etiology for the pain.',
                'explanation' => 'In a somatoform pain disorder, the client has pain even though a thorough diagnostic workup reveals no organic cause. The nurse must recognize that the pain is real to the client.',
                'options' => [
                    ['label' => 'a', 'text' => 'The pain is intentionally fabricated by the client for attention.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The pain is real to the client, even without organic etiology.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The pain is less than expected from the identified disorder.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The pain is what would be expected from the identified disorder.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client diagnosed with antisocial personality disorder. The client has a history of fighting, cruelty to animals, and stealing. Which trait would the nurse be most likely to uncover during assessment?',
                'answer' => 'D. A low tolerance for frustration',
                'explanation' => 'Clients with an antisocial personality disorder exhibit a low tolerance for frustration, emotional immaturity, and a lack of impulse control.',
                'options' => [
                    ['label' => 'a', 'text' => 'History of gainful employment', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Frequent expression of guilt regarding antisocial behavior', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Demonstrated ability to maintain close, stable relationships', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A low tolerance for frustration', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with antisocial personality disorder. Which statement is most appropriate for the nurse to make when explaining unit rules and expectations to the client?',
                'answer' => 'C. "You\'ll be expected to attend group therapy each day."',
                'explanation' => 'Rules and explanations must be brief, clear, and leave little room for misinterpretation. A client with antisocial personality disorder tends to disregard rules and authority.',
                'options' => [
                    ['label' => 'a', 'text' => '"I and the health care team would like you to attend group therapy each day."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"You\'ll find your condition will improve much faster if you attend every day."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"You\'ll be expected to attend group therapy each day."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Please try to attend group therapy each day."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 58-year-old client on a mental health unit has lost control, despite having been properly medicated, and is threatening to harm himself and others. He has been placed in four-point restraints. Which nursing measure should be taken next?',
                'answer' => 'B. Have a staff member stay with the client at all times.',
                'explanation' => 'A client such as this one needs sensory stimulation and should never be left alone. A client in restraints should have someone with him at all times.',
                'options' => [
                    ['label' => 'a', 'text' => 'Release one restraint every 15 minutes.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Have a staff member stay with the client at all times.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Leave the client alone to reduce sensory stimulation.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Restrict fluids until the restraint period is over.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which nursing assessment has priority while a client\'s extremities are restrained?',
                'answer' => 'B. Checking circulation in extremities',
                'explanation' => 'The nurse must check extremities for signs of circulatory impairment.',
                'options' => [
                    ['label' => 'a', 'text' => 'Measuring urine output', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Checking circulation in extremities', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Assessing pupillary responses', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Noting respiratory pattern', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A psychiatric client who was voluntarily admitted now wishes to be discharged from the hospital, against medical advice. What\'s the most important assessment the nurse should make of the client?',
                'answer' => 'B. Degree of danger to self and others',
                'explanation' => 'A voluntary client who poses a danger to himself or others may be denied permission to leave the hospital.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ability to care for himself', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Degree of danger to self and others', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Level of psychosis', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Intended compliance with aftercare', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse should determine that restraints are no longer needed when the client:',
                'answer' => 'C. Is calm verbally and nonverbally.',
                'explanation' => 'The nurse should look for consistency in subjective and objective data. Falling asleep, cessation of verbal threats, or saying he\'s okay alone doesn\'t provide enough evidence.',
                'options' => [
                    ['label' => 'a', 'text' => 'Falls asleep.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ceases verbalizing threats.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Is calm verbally and nonverbally.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Expresses being okay.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client on an inpatient psychiatric unit at a community mental health center is pacing up and down the hallway. The client has a history of aggression. Which response by the nurse would be best when approaching the client?',
                'answer' => 'C. "You\'re pacing. What\'s going on?"',
                'explanation' => 'This response acknowledges the client\'s behavior and explores his feelings.',
                'options' => [
                    ['label' => 'a', 'text' => '"If you can\'t relax, you could go to your room."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Would you like your antianxiety medication now?"', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"You\'re pacing. What\'s going on?"', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Let\'s go play a game of pool."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 37-year-old male with a history of schizophrenia is having auditory hallucinations. The physician orders 200 mg of haloperidol (Haldol) orally or I.M. every 4 hours as needed. What\'s the nurse\'s best action?',
                'answer' => 'C. Call the physician to clarify the order because the dosage is too high.',
                'explanation' => 'The dosage is too high (normal dosage ranges from 5 to 100 mg daily). Administering additional haloperidol could cause an overdose.',
                'options' => [
                    ['label' => 'a', 'text' => 'Administer the haloperidol orally if the client agrees.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Call to clarify whether to give orally or I.M.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Call to clarify because the dosage is too high.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Withhold haloperidol because it may cause hallucinations.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An inpatient psychiatric client suddenly becomes loud and visibly anxious. What\'s the best action for the nurse to take?',
                'answer' => 'D. Say, "Let\'s go talk in your room."',
                'explanation' => 'This response acknowledges that the client is important to the nurse and preserves the client\'s dignity with minimal restriction.',
                'options' => [
                    ['label' => 'a', 'text' => 'Summon help and escort the client to his room.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Face the client squarely and say, "You must be quiet."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Calm down; you\'re safe here."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Let\'s go talk in your room."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A voluntary client on an inpatient psychiatric unit has a history of auditory hallucinations and self-aggression. The nurse is talking with the client when the client suddenly jumps up and says, to no one in particular, "Get away from me." What\'s the nurse\'s best response?',
                'answer' => 'D. Ask, "Who are you talking to?"',
                'explanation' => 'This question aims to clarify the client\'s remark.',
                'options' => [
                    ['label' => 'a', 'text' => 'Escort the client to his room.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I won\'t let them harm you."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sit quietly until the client becomes calm.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Who are you talking to?"', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 35-year-old voluntary client suddenly begins yelling, throws a chair, and exhibits extreme agitation. Which of the following would be most important for the nurse to consider when planning an intervention?',
                'answer' => 'C. Restraint should be used as a last resort.',
                'explanation' => 'Restraint should always be used as a last resort, with the least restrictive measures used first.',
                'options' => [
                    ['label' => 'a', 'text' => 'Restraints can\'t be used on a voluntary client.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The family must be called for permission to restrain.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Restraint should be used as a last resort.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Restraint can\'t be initiated until the physician is called.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Before forcing a client to take a medication, the nurse should give priority to:',
                'answer' => 'A. The client\'s danger to self or others.',
                'explanation' => 'Client rights prohibit the forcing of medication unless the client poses a danger to self or others.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client\'s danger to self or others.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'What the "voices" are saying to the client.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Whether the client\'s admission was voluntary.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The client\'s insight into the illness.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client was admitted to the hospital 2 days ago for disrupting a town meeting, shouting religious delusions, and fighting with police. The client now refuses to take prescribed haloperidol (Haldol), saying, "I don\'t want it." Which response by the nurse would be best?',
                'answer' => 'D. "You sound concerned."',
                'explanation' => 'The nurse\'s open-ended response encourages exploration.',
                'options' => [
                    ['label' => 'a', 'text' => '"It will help you feel better."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"You must take it or get an injection."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"What are you afraid of?"', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"You sound concerned."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client has been prescribed 75 mg of amitriptyline (Elavil) at bedtime and 15 mg of phenelzine (Nardil) three times per day. Which nursing action takes priority?',
                'answer' => 'B. Calling the physician and questioning the order',
                'explanation' => 'Administering amitriptyline (a tricyclic antidepressant) and phenelzine (a monoamine oxidase [MAO] inhibitor) together could cause hypertension, tachycardia, or a potentially fatal reaction.',
                'options' => [
                    ['label' => 'a', 'text' => 'Teaching the client about adverse effects', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Calling the physician and questioning the order', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Instituting dietary restrictions', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Taking baseline vital signs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client on an inpatient psychiatric unit has been taking a tricyclic antidepressant without satisfactory results, so the physician changes to a monoamine oxidase (MAO) inhibitor. In evaluating the physician\'s order, the nurse must first be sure:',
                'answer' => 'A. Adequate time has elapsed between discontinuing the first medication and beginning the second.',
                'explanation' => 'Administering these two medications within a short time frame increases the risk of hypertension and hyperpyrexia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Adequate time has elapsed between medications.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The MAO inhibitor is begun at the same dosage as the tricyclic.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The client isn\'t suicidal.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The client isn\'t allergic to cheese.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client reports no improvement in mood since beginning a regimen of 15 mg of tranylcypromine (Parnate) twice per day 1 week ago. Which is the best nursing action?',
                'answer' => 'A. Say to the client, "The medication may need up to 4 weeks to take effect."',
                'explanation' => 'MAO inhibitors, such as tranylcypromine, may take up to 4 weeks before improving the client\'s mood.',
                'options' => [
                    ['label' => 'a', 'text' => '"The medication may need up to 4 weeks to take effect."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"You should feel the effects any day now."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Consult the physician about a dosage adjustment.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Consult the physician about a change of medication.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client who has been hospitalized with depression is about to be discharged with a prescription of phenelzine (Nardil). In planning for discharge, the nurse should have a teaching plan that emphasizes:',
                'answer' => 'C. Avoiding red wine.',
                'explanation' => 'A client taking phenelzine (a monoamine oxidase inhibitor) must avoid foods that contain tyramine (such as red wine) to prevent a hypertensive or hyperpyretic crisis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Getting adequate rest.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Avoiding smoking.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Avoiding red wine.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Taking the drug with food or milk.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The physician prescribes a monoamine oxidase (MAO) inhibitor for a client. Which nursing diagnostic category would be most appropriate to focus on during client teaching?',
                'answer' => 'A. Risk for injury',
                'explanation' => 'Because an MAO inhibitor can cause hypotension, the client must be given precautions related to driving.',
                'options' => [
                    ['label' => 'a', 'text' => 'Risk for injury', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Disturbed thought processes', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Deficient fluid volume', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Disturbed sleep pattern', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse is teaching clients in an outpatient clinic about monoamine oxidase (MAO) inhibitors. The nurse would best evaluate the clients\' understanding of how their medications work by noting:',
                'answer' => 'A. Food selections.',
                'explanation' => 'A client taking an MAO inhibitor must avoid tyramine-rich foods to prevent a hypertensive or hyperpyretic crisis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Food selections.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Fluid intake.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Potential for self-harm.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Level of anxiety.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A hospitalized client taking 30 mg of tranylcypromine (Parnate) twice per day complains of a stiff neck and headache. Which action would be best for the nurse to take?',
                'answer' => 'B. Withhold the next dose of medication.',
                'explanation' => 'A stiff neck and headache may be prodromal symptoms of hypertensive crisis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Note the complaints as usual adverse effects.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Withhold the next dose of medication.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Administer an analgesic as prescribed.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Help the client relax.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client avoids leaving home to shop for groceries or complete other errands. At times the client feels "crazy" because of her fear. The nurse\'s assessment is phobic reaction. Which statement about a phobia is true?',
                'answer' => 'B. It\'s important not to force the person to face the phobic object or situation.',
                'explanation' => 'Forcing can provoke panic in the client; gradual desensitization is more successful.',
                'options' => [
                    ['label' => 'a', 'text' => 'It is a persistent, intrusive image that seems senseless.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Don\'t force the person to face the phobic object or situation.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Phobia can be cured by hypnosis.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Agree with the client that the phobia is silly.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 76-year-old widowed mother of six is admitted to a long-term care facility with a diagnosis of organic mental disorder. Which approach would be most helpful for the nurse in meeting the client\'s needs?',
                'answer' => 'D. Simplify the environment as much as possible.',
                'explanation' => 'This helps maintain the client\'s orientation and prevents further confusion from overstimulation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Make sure the client completes tasks that she begins.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Maintain a gentle approach that doesn\'t set limits.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Give the client alternative choices in making decisions.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Simplify the environment as much as possible.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following snacks would be best for a client with anorexia nervosa who requires a high-protein, high-calorie diet?',
                'answer' => 'C. Egg salad and peanuts',
                'explanation' => 'Egg salad and peanuts are high in protein and calories.',
                'options' => [
                    ['label' => 'a', 'text' => 'Chicken soup and crackers', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Doughnut and orange juice', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Egg salad and peanuts', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Cashews and strawberries', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What\'s the most appropriate nursing diagnosis for a client exhibiting obsessive-compulsive behavior?',
                'answer' => 'A. Ineffective coping',
                'explanation' => 'The client\'s coping skills are ineffective when anxiety increases.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ineffective coping', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Imbalanced nutrition: Less than body requirements', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Imbalanced nutrition: More than body requirements', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Interrupted family processes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 28-year-old accountant is admitted to the neurologic unit after a sudden onset of blindness the day before an important project is due. After testing yields no positive findings, the physician suspects the client may be demonstrating which defense mechanism?',
                'answer' => 'D. Conversion',
                'explanation' => 'A person can convert unbearable feelings into a physical symptom with no organic cause. This defense mechanism usually manifests near the time of a traumatic or conflict-producing event.',
                'options' => [
                    ['label' => 'a', 'text' => 'Repression', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Transference', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Reaction formation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Conversion', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client with bipolar disorder, manic phase, who usually dresses conservatively, appears at breakfast with brightly colored cheeks, wearing a miniskirt, sheer blouse, and designer boots. Which action should the nurse take to deal with the client\'s attire?',
                'answer' => 'A. Redirect the client to her room and help her put on her more customary clothing.',
                'explanation' => 'The nurse must protect the client from actions that will cause embarrassment when her condition improves.',
                'options' => [
                    ['label' => 'a', 'text' => 'Redirect to her room and help her put on customary clothing.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Allow her the freedom to wear what she prefers for now.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Remind her of the dress code and consequences.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Tell her what to wear; she lost the privilege of choosing.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What\'s the most effective intervention for handling a client with an antisocial personality?',
                'answer' => 'B. Set limits with the client.',
                'explanation' => 'Limits must be maintained by all staff members and reinforced with restrictions when rules are broken.',
                'options' => [
                    ['label' => 'a', 'text' => 'Reason with the client.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Set limits with the client.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Ignore the client.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Agree with the client.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client on the nursing unit, charged with child abuse, doesn\'t speak to the staff when approached. Which response by the nurse would be best?',
                'answer' => 'D. "Admission to a psychiatric unit can be very difficult."',
                'explanation' => 'This helps the client realize he\'s having difficulty without asking direct questions or focusing on specific behavior.',
                'options' => [
                    ['label' => 'a', 'text' => '"If you need me, I\'ll be in the nurses\' station."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"You need to come to grips with what has happened."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Not speaking to the staff won\'t help your situation."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Admission to a psychiatric unit can be very difficult."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'After refusing to eat for 4 days, a 17-year-old college freshman is referred to the inpatient eating disorders unit. Her affect is flat, eyes downcast. Her weight on admission is 89 lb (40.4 kg); normal weight is 114 lb (52 kg). Which assessment would best enable the nurse to develop a specific nursing diagnosis?',
                'answer' => 'D. Weight loss history and general condition of skin, hair, and nails',
                'explanation' => 'This will help the nurse formulate a nursing diagnosis that addresses the self-control and compliance needed to regain nutritional requirements.',
                'options' => [
                    ['label' => 'a', 'text' => 'Family history, including genograms', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Psychiatric history, including all hospital admissions', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cardiac and respiratory history', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Weight loss history and condition of skin, hair, and nails', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client is admitted for a suspected eating disorder. Which statement would indicate that the client may be suffering from anorexia nervosa?',
                'answer' => 'C. "I\'m a perfectionist, and I work hard to get A\'s."',
                'explanation' => 'Typically, the anorexic client works hard to achieve perfection and loses the ability to accept help.',
                'options' => [
                    ['label' => 'a', 'text' => '"I\'ve gained 3 pounds in the last month."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I eat loads of spinach and yellow vegetables each day."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I\'m a perfectionist, and I work hard to get A\'s."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"I binge frequently in the morning and feel fat."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which nursing intervention would be included in the care of a client with anorexia nervosa as therapy progresses?',
                'answer' => 'C. Monitor the client for self-destructive tendencies.',
                'explanation' => 'Self-starvation is life-threatening; the client should be monitored for self-destructive tendencies.',
                'options' => [
                    ['label' => 'a', 'text' => 'Let the client eat alone to avoid embarrassment.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Weigh the client once a week in the same clothing.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Monitor the client for self-destructive tendencies.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Praise the client for "looking better."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with a personality disorder exhibits manipulative behavior. Care planning for this client should include:',
                'answer' => 'D. Verbal reinforcement when the client functions within established limits.',
                'explanation' => 'This encourages the client to follow unit rules.',
                'options' => [
                    ['label' => 'a', 'text' => 'Freedom to do as the client chooses when behavior improves.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Limitations per unit rules without restrictions for broken rules.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Reasonable expectations with varying limits.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Verbal reinforcement when client functions within limits.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 40-year-old woman is brought to the hospital by her husband, who states that she has refused to eat or get out of bed for 2 days. The woman says she\'s tired all the time. Her admitting diagnosis is major depression. Which question would be most appropriate for the admitting nurse to ask?',
                'answer' => 'A. "What has been troubling you?"',
                'explanation' => 'The nurse must base nursing interventions on a client\'s perceived problems and feelings.',
                'options' => [
                    ['label' => 'a', 'text' => '"What has been troubling you?"', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"Why do you dislike yourself?"', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"How do you feel about your life?"', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"What can we do to help?"', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 24-year-old secretary is transferred to your psychiatric unit. Her husband says that she has been overeating and that she vomits soon after she eats. Her weight stays about the same, at 96 lb (44 kg). In planning care, the nurse should anticipate which medical diagnosis?',
                'answer' => 'B. Bulimia',
                'explanation' => 'The client exhibits the binging and purging typical of bulimia.',
                'options' => [
                    ['label' => 'a', 'text' => 'Anorexia nervosa', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bulimia', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Klein-Levin syndrome', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Dysthymia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'For a client with bulimia, which assessment is least important in the care plan?',
                'answer' => 'D. Note changes in respiratory rate.',
                'explanation' => 'Respiratory rate usually isn\'t affected by bulimia. Observing the client after eating for 1 hour is important because it\'s the time that she\'s likely to vomit.',
                'options' => [
                    ['label' => 'a', 'text' => 'Observe the client after eating for 1 hour.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Note the client\'s intake.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Note changes in appetite.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Note changes in respiratory rate.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client with personality disorder gets along poorly with the immediate family. The client\'s manipulative behavior most likely shows a failure to develop:',
                'answer' => 'B. Trust.',
                'explanation' => 'Manipulative behavior arises from a lack of trust. The client can\'t develop trust in others when he doesn\'t trust his own feelings.',
                'options' => [
                    ['label' => 'a', 'text' => 'Intimate relationships.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Trust.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Industry.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Feelings of guilt.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 32-year-old client is admitted to the unit. She states, "I\'m a well-known, wealthy designer," and begins to order the nurses to prepare her bath while she orders her tray and telephones her colleagues. Her husband states that she\'s too busy to eat and sleep. Her admitting diagnosis is bipolar disorder, manic phase. For which event should the nurse plan?',
                'answer' => 'A. Erratic and unpredictable behavior if challenged',
                'explanation' => 'Bipolar clients are often unpredictable and exhibit angry outbursts. The unit itself, with its regularly scheduled activities, may provide too much stimulation for the manic client.',
                'options' => [
                    ['label' => 'a', 'text' => 'Erratic and unpredictable behavior if challenged.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Boredom and need for minute-to-minute activities.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Rapid mood changes from elation to depression.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'One-to-one treatment to occupy the client\'s time.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 32-year-old lawyer is admitted to the neurologic unit with a sudden onset of blindness the night before an important case is scheduled to go to trial. Tests reveal no physical findings. Which is the best assessment of the client\'s anxiety?',
                'answer' => 'C. It\'s localized and relieved by the blindness.',
                'explanation' => 'Anxiety is relieved by keeping an internal need or conflict out of conscious awareness. The anxiety-provoking impulse (the trial) is converted unconsciously into a functional symptom.',
                'options' => [
                    ['label' => 'a', 'text' => 'It\'s diffuse and free floating.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It\'s consciously experienced.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It\'s localized and relieved by the blindness.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'It\'s projected onto the environment.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 50-year-old client has been admitted for psychological testing after having been charged with physical abuse of a 7-year-old child. The client refuses to come to the day room, saying, "I don\'t want people to stare at me." Which response by the nurse is best?',
                'answer' => 'A. "That\'s okay for now if that\'s what you want."',
                'explanation' => 'The client is in the hospital for treatment, not for judgment.',
                'options' => [
                    ['label' => 'a', 'text' => '"That\'s okay for now if that\'s what you want."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"It will be easier if you face people as soon as possible."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"The staff are the only people who know why you were admitted."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"You\'re very hard on yourself."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old office manager is hospitalized after developing acute leg pain. Diagnostic tests reveal no organic cause. What\'s the best long-term goal to include in this client\'s care plan?',
                'answer' => 'C. Restore the client\'s previous adaptive behaviors.',
                'explanation' => 'The treatment team should identify ways to reduce the anxiety that caused the client\'s symptoms and develop more positive ways of managing the stress.',
                'options' => [
                    ['label' => 'a', 'text' => 'Develop insight into the client\'s psyche.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Accelerate the client\'s developmental tasks.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Restore the client\'s previous adaptive behaviors.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Eliminate responsibility for the client\'s behavior.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 16-year-old student has been admitted to the psychiatric unit after fainting in physical education class. She has a diagnosis of anorexia nervosa, weighs 88 lb (40 kg), and is 5\'4" (1.6 m) tall. Which nursing diagnosis would be most appropriate?',
                'answer' => 'C. Imbalanced nutrition: Less than body requirements',
                'explanation' => 'Addressing the client\'s urgent physical needs is most important.',
                'options' => [
                    ['label' => 'a', 'text' => 'Disturbed thought processes', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Impaired adjustment', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Imbalanced nutrition: Less than body requirements', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Ineffective sexuality patterns', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with antisocial personality disorder refuses to take a shower for 3 days. Which response by the nurse is best?',
                'answer' => 'B. "It\'s time for your shower. I\'ll help you with it."',
                'explanation' => 'This response offers support and sets limits.',
                'options' => [
                    ['label' => 'a', 'text' => '"It\'s policy here for all clients to bathe daily."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"It\'s time for your shower. I\'ll help you with it."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"Don\'t worry about your shower until tomorrow."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Do you want people to make fun of you?"', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with major depression states, "Everything is my fault, and I\'d be better off dead." What\'s the priority nursing intervention?',
                'answer' => 'A. Assess the seriousness of the client\'s comment.',
                'explanation' => 'This situation demands an accurate assessment of the client\'s suicide potential.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assess the seriousness of the client\'s comment.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Notify the psychiatrist of the verbalization.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Assign staff members to a suicide watch.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Engage the client in a no-suicide contract.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An abused child is scheduled to be on the unit for 3 to 4 weeks. Which assignment would be best for the child?',
                'answer' => 'C. Assign the same primary nurse to the child each day of the hospital stay.',
                'explanation' => 'This will provide continuity of care and allow trust to develop.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assign a different primary nurse each day.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Assign the primary nurse who is transferring next week.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Assign the same primary nurse each day.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Assign a new primary nurse every 3 days.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 38-year-old client is hospitalized with obsessive-compulsive disorder. On admission, she becomes nervous and asks to go to the bathroom to brush her teeth. Her husband says that she brushes her teeth at least 25 times per day. The nurse notes that the client\'s gums are inflamed and bleeding. What\'s the best nursing intervention?',
                'answer' => 'C. Monitor her dental care and set limits on the amount of daily brushing.',
                'explanation' => 'This allows the behavior that reduces anxiety for the client, but it sets limits as a first step in modifying the behavior.',
                'options' => [
                    ['label' => 'a', 'text' => 'Have her stop brushing her teeth until the gums heal.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Allow her to continue her routine of daily brushing.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Monitor her dental care and set limits on daily brushing.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Brush her teeth for her.', 'is_correct' => 0],
                ]
            ],
[
                'question_text' => 'A client with a diagnosis of organic mental disorder becomes verbally and physically abusive when the nurse enters the client\'s room to assist with daily care. Which intervention should the nurse engage in first?',
                'answer' => 'B. Set firm limits verbally.',
                'explanation' => 'Clear limits protect the client, staff, and others. A verbally and physically abusive client sometimes responds to verbal controls. The goal is to use the least restrictive intervention needed to reduce anxiety and control behavior.',
                'options' => [
                    ['label' => 'a', 'text' => 'Check orders for physical and chemical restraints.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Set firm limits verbally.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Give clear directions while gently securing the client\'s arms.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Leave the room and let the behavior work itself out.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 2-year-old client is hospitalized with a fractured left arm, a concussion, and multiple bruises. The client appears quite withdrawn. The bruises appear to have occurred at different times. During an assessment, the nurse would expect which behavior in the child?',
                'answer' => 'A. Quiet and passive about pain',
                'explanation' => 'The abused child usually shows little emotion. The other options describe conspicuous behavior that an abused child would typically avoid, for fear of provoking further abuse.',
                'options' => [
                    ['label' => 'a', 'text' => 'Quiet and passive about pain', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Crying and sensitive to pain', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Happy to see new people', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Having good eye contact with the parents', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A bulimic client admitted to the psychiatric unit suddenly shouts, "I want to leave right now. I\'m not crazy and don\'t belong here." Which response should the nurse make?',
                'answer' => 'B. "You seem upset; I\'ll stay with you."',
                'explanation' => 'This response acknowledges the client\'s feelings and offers support.',
                'options' => [
                    ['label' => 'a', 'text' => '"You can\'t go home until we cure your eating problems."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"You seem upset; I\'ll stay with you."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"Don\'t worry. You\'ll feel better tomorrow."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"Let\'s talk about something more pleasant."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 22-year-old client has been diagnosed with antisocial personality disorder. She has been having problems since age 15. She has had two broken marriages, has been unable to keep a job, and has had difficulties with the law. Although the client has made all the telephone calls she is allowed for the day, she asks the nurse, "Can\'t I just make one more phone call?" Which response by the nurse would be best?',
                'answer' => 'C. "No, you can\'t. The rules apply equally to everyone, and you are asking to break them."',
                'explanation' => 'This response enforces the limits and explains why the client can\'t use the phone.',
                'options' => [
                    ['label' => 'a', 'text' => '"Okay, but don\'t talk too long."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Okay, if you promise to obey the rules the rest of the day."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"No. The rules apply equally to everyone."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"No. Go watch television."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with anorexia nervosa who is on bed rest stares at her dinner tray. She has made little effort to eat. Which statement by the nurse would be most therapeutic?',
                'answer' => 'D. "I\'ll stay with you while you eat and help you fill out tomorrow\'s menu."',
                'explanation' => 'This response shows that the nurse values the client, and it promotes eating by having the client select food preferences.',
                'options' => [
                    ['label' => 'a', 'text' => '"You should be ashamed. There are starving people who would love that food."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Hurry up with your tray. I have several more clients to see."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Don\'t worry. You can eat more tomorrow."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I\'ll stay with you while you eat and help you fill out tomorrow\'s menu."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client is hospitalized after experiencing sudden-onset paralysis. Diagnostic tests reveal no positive physical findings. What\'s a likely cause?',
                'answer' => 'D. An involuntary attempt to solve a conflict',
                'explanation' => 'In conversion disorder, the client unconsciously converts anxiety-provoking impulses into functional symptoms. The internal need or conflict is usually kept out of conscious awareness.',
                'options' => [
                    ['label' => 'a', 'text' => 'Demonstrated organic pathology', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Intense feelings of worthlessness', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A primary and conscious need for attention', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'An involuntary attempt to solve a conflict', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 19-year-old male just arrived on the psychiatric unit from the emergency department. His medical diagnosis is personality disorder, and he exhibits manipulative behavior. As the nurse reviews the unit rules with him, the client asks, "Can I go to the snack shop just one time, and then I\'ll answer whatever you want?" What\'s the nurse\'s best response?',
                'answer' => 'D. "No, you can\'t go. The rules here are for everyone."',
                'explanation' => 'This response sets limits with an appropriate explanation.',
                'options' => [
                    ['label' => 'a', 'text' => '"Okay, but hurry up. I need to finish your assessment."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Okay, but only for 5 minutes."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"No, you can\'t go."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"No, you can\'t go. The rules here are for everyone."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client with major depression begins to improve and participates in treatment programs on the unit. The nurse should recognize that the client is ready for discharge when the client:',
                'answer' => 'D. Discusses plans to return home and continue outpatient treatment.',
                'explanation' => 'The client\'s plan to return home and continue treatment as an outpatient indicates responsibility for her own level of wellness.',
                'options' => [
                    ['label' => 'a', 'text' => 'Asks the staff for advice about how to handle the future.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Speaks to the employer about a return date to work.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Identifies personal weaknesses and plans to work on them.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Discusses plans to return home and continue outpatient treatment.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which concept about anorexia nervosa should the nurse consider in understanding a client\'s cry for help?',
                'answer' => 'A. Focus on anorexia as an effort to gain status and resolve conflict',
                'explanation' => 'An anorexic client rigidly controls potentially disabling anxiety by controlling eating to the point of self-destructiveness. Conflicts most commonly encountered are issues of identity, separation, and autonomy.',
                'options' => [
                    ['label' => 'a', 'text' => 'An effort to gain status and resolve conflict', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Rejection of food to obtain love and care from parents', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Using eating behavior to resolve conscious sexual needs', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Avoidance of eating as a response to voices that threaten', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A noticeably withdrawn 14-year-old female client is being treated on the unit for anorexia nervosa. Which nursing assessments should be made daily?',
                'answer' => 'D. Level of depression and anxiety',
                'explanation' => 'Depression and anxiety commonly accompany anorexia nervosa.',
                'options' => [
                    ['label' => 'a', 'text' => 'Edema of the legs', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pulse and blood pressure elevation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Frequent binging and purging', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Level of depression and anxiety', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 76-year-old client is admitted to a long-term care facility with a diagnosis of organic mental disorder. The client has been wearing the same dirty, torn undergarments for several days. The nurse contacts family members to bring in clean clothing. Which intervention would best prevent further regression in the client\'s personal hygiene habits?',
                'answer' => 'A. Encourage the client to perform as much self-care as possible.',
                'explanation' => 'Clients with organically based problems tend to fluctuate in their capabilities. Encouraging self-care will help increase the client\'s orientation, provide a safe environment, and promote a trusting relationship.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encourage the client to perform as much self-care as possible.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Make the client assume responsibility for physical care.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Assign a staff member to take over the client\'s physical care.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Accept the client\'s desire to go without bathing.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 37-year-old man with a history of schizophrenia is having hallucinations. He shouts to the nurse, "You\'re stepping on spiders! Move aside. Don\'t you see them?" Which response by the nurse is best?',
                'answer' => 'C. "No, I don\'t see them, but I believe that you do see them."',
                'explanation' => 'The nurse should present reality while acknowledging that the hallucination is real to the client.',
                'options' => [
                    ['label' => 'a', 'text' => '"No, I don\'t. Quit talking foolishly."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Yes, I see them, and they sure are big ones."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"No, I don\'t see them, but I believe that you do."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Let\'s go to the recreation room."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Teaching for a client taking antipsychotic medication should include which instruction?',
                'answer' => 'D. Avoid abrupt withdrawal of the medication.',
                'explanation' => 'Abrupt withdrawal could result in nausea or seizures. Antacids decrease effectiveness of antipsychotics. Because of photosensitivity, clients should avoid sun exposure. Doubling up could cause an overdose.',
                'options' => [
                    ['label' => 'a', 'text' => 'Take the medication with antacid to prevent upset stomach.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Get fresh air and plenty of sunshine.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'If a dose is missed, take two the next time.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Avoid abrupt withdrawal of the medication.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client on an inpatient psychiatric unit at a community mental health center is pacing the hallway and appears agitated. When the nurse approaches him, he says loudly, "Leave me alone." What\'s the nurse\'s best approach?',
                'answer' => 'D. Say "You sound upset. I\'d like to help."',
                'explanation' => 'This demonstrates the nurse\'s concern and encourages the client to discuss feelings.',
                'options' => [
                    ['label' => 'a', 'text' => 'Say "Okay" and walk away.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Summon help in case the client becomes aggressive.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Say nothing and pace with the client.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"You sound upset. I\'d like to help."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 23-year-old married homemaker has been on the psychiatric unit for 2 days. She has a history of bipolar disorder and came to the hospital in the manic phase. She stopped taking her medication (lithium carbonate) 2 weeks ago. Which finding is the nurse least likely to see?',
                'answer' => 'C. Increased appetite',
                'explanation' => 'The manic client is usually unwilling or unable to slow down enough to eat. Flight of ideas, delusions of grandeur, and restlessness are associated with the manic phase.',
                'options' => [
                    ['label' => 'a', 'text' => 'Flight of ideas', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Delusions of grandeur', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Increased appetite', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Restlessness', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which instruction is most important for a client taking lithium carbonate?',
                'answer' => 'B. Maintain a high fluid intake.',
                'explanation' => 'Clients taking lithium need to maintain a high fluid intake. Photosensitivity occurs with lithium use, and increased activity in warm weather could increase sodium loss, predisposing the client to a toxic reaction.',
                'options' => [
                    ['label' => 'a', 'text' => 'Limit fluids to 1 qt (1,500 ml) daily.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Maintain a high fluid intake.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Take advantage of warm weather by getting outdoor exercise.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'When feeling a cold coming on, take OTC medications.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What\'s the best room assignment for a client with bipolar disorder, manic phase?',
                'answer' => 'B. Alone, nearest the nurses\' station',
                'explanation' => 'Such an assignment provides a quiet environment without the additional stimuli of a roommate and the noise of the nurses\' station.',
                'options' => [
                    ['label' => 'a', 'text' => 'Alone, at the end of the hall', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Alone, nearest the nurses\' station', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'With another bipolar client at the end of the hall', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'With a depressed 40-year-old near the nurses\' station', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 28-year-old single female arrives at a mental health clinic complaining of depression. She states that she has been feeling numb and empty most of the time and has little energy. She has experienced these difficulties since the death of her best friend 6 months ago. Which is the nurse\'s best response?',
                'answer' => 'C. Advise the client that it isn\'t unusual for grieving and loss to continue for quite some time.',
                'explanation' => 'This provides the client with validation and support for her feelings.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tell her the physician will prescribe an antidepressant and she\'ll feel better.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encourage her to get on with her life and stop feeling sorry for herself.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Advise that it isn\'t unusual for grieving to continue for quite some time.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Suggest that she return in 3 months if the feelings persist.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 50-year-old bookkeeper arrives for a follow-up visit after a severe wrist fracture 3 months ago. The tearful client expresses helplessness, frustration, and anxiety. She has been unable to return to work. What\'s the nurse\'s best response?',
                'answer' => 'A. "I can see how upsetting this is for you. It must be very difficult to be unable to function independently."',
                'explanation' => 'This provides validation for the client\'s feelings.',
                'options' => [
                    ['label' => 'a', 'text' => '"It must be very difficult to be unable to function independently."', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '"I broke my arm once too, but I am fine now. You\'ll be as good as new soon."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"You are overly anxious. These injuries take time to heal."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"It\'s difficult, but you\'ll just have to get hold of yourself."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'While making rounds in a senior citizens\' housing complex, the visiting nurse discovers one of her clients sobbing in her darkened apartment. The client, an 85-year-old widow, had her pet cat of 15 years put to sleep the day before. What\'s the nurse\'s best response?',
                'answer' => 'C. "I\'m so sorry that your pet had to be put to sleep. I know how important your cat was to you."',
                'explanation' => 'This offers support and empathy and enhances the grieving process.',
                'options' => [
                    ['label' => 'a', 'text' => '"It shouldn\'t be hard to find another cat. You\'ll feel better once you have another pet."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"It was only a cat. Why are you allowing yourself to be so upset?"', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I\'m so sorry your pet had to be put to sleep."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"It\'s probably best for the cat because it was so old and ill."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 42-year-old homemaker presents in the emergency department with uncontrollable tension and anxiety, difficulty in eating and sleeping, and feelings of extreme insecurity. Her husband of 17 years has recently asked for a divorce. The client is crying hysterically. Which response by the nurse would be best?',
                'answer' => 'C. "I can see how upset you are. Let\'s sit in the office so that we can talk about how you\'re feeling."',
                'explanation' => 'This response validates the client\'s distress and provides an opportunity to talk about her feelings.',
                'options' => [
                    ['label' => 'a', 'text' => '"You must stop crying so that we can discuss your feelings about the divorce."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Once you find a job, you\'ll feel much better."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I can see how upset you are. Let\'s sit and talk about how you\'re feeling."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Once you have a lawyer looking out for your interests, you\'ll feel better."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 35-year-old married truck driver presents at a mental health clinic. Since losing his job 2 weeks ago, he has slept only a few hours a night and has lost 10 lb (4.5 kg). Pale and haggard, he has trouble answering questions. What\'s the best action for the nurse to take?',
                'answer' => 'B. Determine his current and previous level of function and conduct a mental status examination.',
                'explanation' => 'This action assesses the client\'s current level of function, emotional state, and stability.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ask him if he has tried to find another job.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Determine current/previous level of function; conduct mental status exam.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Ask if he has ever sought mental health counseling before.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ask about his family\'s reaction to his job loss.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 50-year-old single male is brought to the crisis unit by the police after having escaped unharmed from his apartment, which was destroyed by a fire caused by his smoking in bed. The nurse observes the client sitting silently, almost motionless. Which is the nurse\'s best approach to the client?',
                'answer' => 'B. "You have been through a very difficult experience. Let\'s move into the office so that we can talk."',
                'explanation' => 'The client is immobilized by his near-death experience. Because he can\'t make decisions at this point, the nurse\'s direction is appropriate and therapeutic.',
                'options' => [
                    ['label' => 'a', 'text' => '"Would you like to change your clothes? The smoke odor must be disturbing."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"You\'ve been through a difficult experience. Let\'s go talk in the office."', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '"I hope you have learned your lesson and have given up cigarettes."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"You must consider yourself one very lucky man."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 19-year-old nursing student preparing for final exams arrives at the student health center, accompanied by two friends. She hasn\'t slept all night, is sobbing hysterically, is hyperventilating, and states that she "can\'t go on." Which is the best response for the nurse to make?',
                'answer' => 'C. "You\'re pretty upset right now. Studying for finals can be very stressful. Let\'s work on a plan that might be helpful."',
                'explanation' => 'This provides support, reassurance, and a concrete plan for dealing with the issues.',
                'options' => [
                    ['label' => 'a', 'text' => '"Relax, we\'ve all felt this way. You\'ll get through it."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Perhaps you need more time to study. Have you discussed this with your advisor?"', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"You\'re upset. Finals can be stressful. Let\'s work on a helpful plan."', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"You need to calm down. Nurses have to learn to take a lot of stress."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is explaining the Bill of Rights for psychiatric patients to a client who has voluntarily sought admission to an inpatient psychiatric facility. Which rights should the nurse include? Select all that apply.',
                'answer' => 'B. Right to refuse treatment\nC. Right to a written treatment plan\nE. Right to confidentiality\nF. Right to personal mail',
                'explanation' => 'An inpatient client receives a copy of the Bill of Rights, which includes the right to refuse treatment, a written treatment plan, confidentiality, and personal mail.',
                'options' => [
                    ['label' => 'a', 'text' => 'Right to select health care team members', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Right to refuse treatment', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Right to a written treatment plan', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Right to obtain disability', 'is_correct' => 0],
                    ['label' => 'e', 'text' => 'Right to confidentiality', 'is_correct' => 1],
                    ['label' => 'f', 'text' => 'Right to personal mail', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In the emergency department, a client reveals a lethal plan for committing suicide and agrees to a voluntary admission to the psychiatric unit. Which information will the nurse discuss with the client to answer, "How long do I have to stay here?" Select all that apply.',
                'answer' => 'A. "You may leave the hospital at any time unless you are suicidal."\nB. "Let\'s talk more after the health team has assessed you."\nD. "Because you could hurt yourself, you must be safe before being discharged."',
                'explanation' => 'A person admitted voluntarily may sign out unless the health care team determines the person is harmful to self or others.',
                'options' => [
                    ['label' => 'a', 'text' => 'You may leave at any time unless you are suicidal.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Let\'s talk more after the health team has assessed you.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Once you\'ve signed the papers, you have no say.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'You must be safe before being discharged.', 'is_correct' => 1],
                    ['label' => 'e', 'text' => 'You need a lawyer to help you make that decision.', 'is_correct' => 0],
                    ['label' => 'f', 'text' => 'There must be a court hearing before you leave.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse has developed a relationship with a client who has an addiction problem. Which information would indicate that the therapeutic interaction is in the working stage? Select all that apply.',
                'answer' => 'A. The client addresses how the addiction has contributed to family distress.\nC. The client verbalizes difficulty identifying personal strengths.\nF. The client acknowledges the addiction\'s effects on the children.',
                'explanation' => 'In the working phase, the client explores, evaluates, and determines solutions to identified problems.',
                'options' => [
                    ['label' => 'a', 'text' => 'Client addresses how addiction contributed to family distress.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Client reluctantly shares family history of addiction.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Client verbalizes difficulty identifying personal strengths.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Client discusses financial problems related to addiction.', 'is_correct' => 0],
                    ['label' => 'e', 'text' => 'Client expresses uncertainty about meeting with the nurse.', 'is_correct' => 0],
                    ['label' => 'f', 'text' => 'Client acknowledges addiction\'s effects on children.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If parents or legal guardians aren\'t available to give consent for treatment of a life-threatening situation in a minor child, which statement is most accurate?',
                'answer' => 'B. Consent may not be needed in a life-threatening situation.',
                'explanation' => 'In emergencies, including danger to life or possibility of permanent injury, consent may be implied, according to the law.',
                'options' => [
                    ['label' => 'a', 'text' => 'Consent may be obtained from a neighbor or close friend.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Consent may not be needed in a life-threatening situation.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Consent must be a signed document; parents must be contacted.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Consent may be given by the family physician.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'You\'re admitting a 15-month-old boy who has bilateral otitis media and bacterial meningitis. Which room arrangements would be best for this client?',
                'answer' => 'B. A private room near the nurses\' station',
                'explanation' => 'With meningitis, the child should be isolated for the first day but be close to where he can be observed frequently.',
                'options' => [
                    ['label' => 'a', 'text' => 'In isolation off a side hallway', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A private room near the nurses\' station', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'With another child who also has meningitis', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'With two toddlers who have croup', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which point should a team leader consider when delegating work to team members in order to conserve time?',
                'answer' => 'B. Explain to each team member what needs to be done.',
                'explanation' => 'When all team members know what needs to be done, they can work together on the most efficient plan for accomplishing necessary tasks.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assign unfinished work to other team members.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Explain to each team member what needs to be done.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Relinquish responsibility for the outcome of the work.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Assign each member the responsibility to obtain dietary trays.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client admitted to the emergency department after a motor vehicle accident. Under the law, the nurse must obtain informed consent before treatment unless:',
                'answer' => 'C. The client is in an emergency situation.',
                'explanation' => 'The law doesn\'t require informed consent in an emergency situation when the client is unable to give consent and no next of kin is present.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client is mentally ill.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The client refuses to give informed consent.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The client is in an emergency situation.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The client asks the nurse to give substituted consent.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assigned to care for an elderly client who is confused and repeatedly attempts to climb out of bed. The nurse asks the client to lie quietly and leaves her unsupervised to take a quick break. While the nurse is away, the client falls out of bed. Initially, the nurse should treat this occurrence as:',
                'answer' => 'D. A risk-management incident.',
                'explanation' => 'The nurse should treat this episode as a risk-management incident; her immediate responsibility is to fill out an incident report and notify the risk manager.',
                'options' => [
                    ['label' => 'a', 'text' => 'A quality improvement issue.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'An ethical dilemma.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'An informed consent problem.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A risk-management incident.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse receives an assignment to provide care to 10 clients. Two of them have had kidney transplantation surgery within the last 36 hours. The nurse feels overwhelmed and has never cared for a post-transplant client. What\'s the appropriate action for the nurse to take?',
                'answer' => 'A. Speak to the manager and document in writing all concerns related to the assignment.',
                'explanation' => 'When a nurse feels incapable of performing an assignment safely, the appropriate action is to speak to the manager. The nurse should also document the concerns in writing.',
                'options' => [
                    ['label' => 'a', 'text' => 'Speak to manager; document concerns in writing.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Refuse the assignment.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ignore the assignment and leave the unit.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Trade assignments with another nurse.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse works with a colleague who consistently fails to use standard precautions or wear gloves when caring for clients. The colleague says precautions aren\'t necessary unless the client is known to have HIV. What\'s the most appropriate action for the nurse to take?',
                'answer' => 'B. Document the problem in writing for the manager.',
                'explanation' => 'The nurse has spoken to her colleague and the behavior hasn\'t changed. The appropriate action is to bring the problem to the manager\'s attention.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ignore it because it isn\'t directly the nurse\'s problem.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Document the problem in writing for the manager.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Talk to other staff members to ascertain their practices.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Instruct clients to remind the colleague to wear gloves.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse who is caring for a client with AIDS is also his friend. The nurse tells the client\'s parents about the diagnosis. Several weeks later, the nurse receives a letter from the client\'s attorney stating that the nurse has committed an intentional tort. Which intentional tort has this nurse committed?',
                'answer' => 'D. Breach of confidentiality',
                'explanation' => 'A nurse shouldn\'t disclose confidential information about a client to a third party who has no legal right to know; doing so is a breach of confidentiality.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fraud', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Defamation of character', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Assault and battery', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Breach of confidentiality', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A nurse accidentally administers 40 mg of propranolol (Inderal) to a client instead of 10 mg. Although the client exhibits no adverse reactions, the nurse should:',
                'answer' => 'C. Complete an incident report.',
                'explanation' => 'The nurse should file an incident report. Incident reports highlight areas of potential liability.',
                'options' => [
                    ['label' => 'a', 'text' => 'Call the facility\'s attorney.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Inform the client\'s family.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Complete an incident report.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Do nothing because the client is stable.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is assigned to care for a postoperative client who has diabetes mellitus. During the assessment interview, the client reports that he\'s impotent and concerned about its effect on his marriage. The most appropriate intervention would be to:',
                'answer' => 'D. Suggest referral to a sex counselor or other appropriate professional.',
                'explanation' => 'The nurse should refer this client to a sex counselor or other professional. Making appropriate referrals is a valid part of planning the client\'s care.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encourage the client to ask questions about personal sexuality.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Provide time for privacy.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Provide support for the spouse.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Suggest referral to a sex counselor.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is assigned to care for eight clients. Two nonprofessionals are assigned to work with the nurse. Which statement is valid in this situation?',
                'answer' => 'B. The nurse is responsible to supervise assistive personnel.',
                'explanation' => 'Assistive personnel may not be assigned to care for clients without the supervision of a professional nurse.',
                'options' => [
                    ['label' => 'a', 'text' => 'The nurse may assign nonprofessionals to work independently.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The nurse is responsible to supervise assistive personnel.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Nonprofessionals aren\'t responsible for their own actions.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Nonprofessionals don\'t require training before client care.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Each state has guidelines that regulate the different levels of nursing. Legal guidelines outlining the scope of practice for nurses are known as:',
                'answer' => 'C. Nurse practice acts.',
                'explanation' => 'Each state has a nurse practice act that defines the scope of nursing practice within the state.',
                'options' => [
                    ['label' => 'a', 'text' => 'Consent to treatment.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Client\'s bill of rights.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Nurse practice acts.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Licensure requirements.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is dissatisfied with his hospitalization. He decides to leave against medical advice and refuses to sign the paperwork. The nurse\'s next course of action is to:',
                'answer' => 'D. Let him leave.',
                'explanation' => 'The nurse is obligated to let him leave. Detaining him in any form is a violation of the patient\'s bill of rights.',
                'options' => [
                    ['label' => 'a', 'text' => 'Detain him until he signs the paperwork.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Detain him until his physician arrives.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Call security for assistance.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Let him leave.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A nurse needs assistance transferring an elderly, confused client to bed. The nurse leaves the client to find someone to assist her. While the nurse is gone, the client falls and hurts herself. The nurse is at fault because she hasn\'t:',
                'answer' => 'D. Arranged for continual care of the client.',
                'explanation' => 'By leaving the client, the nurse is at fault for abandonment. The better course of action is to turn on the call bell or elicit help on the way to the client\'s room.',
                'options' => [
                    ['label' => 'a', 'text' => 'Properly educated this client about safety measures.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Restrained the client.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Documented that she left the client.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Arranged for continual care of the client.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When prioritizing a client\'s care plan based on Maslow\'s hierarchy of needs, the nurse\'s first priority would be:',
                'answer' => 'C. Administering pain medication.',
                'explanation' => 'In Maslow\'s hierarchy of needs, pain relief is on the first layer (physiological). Activity is on the second layer. Safety is on the third layer. Love and belonging are on the fourth layer.',
                'options' => [
                    ['label' => 'a', 'text' => 'Allowing the family to see a newly admitted client.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ambulating the client in the hallway.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Administering pain medication.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Placing wrist restraints on the client.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When developing a therapeutic relationship with a client, the nurse should begin preparing the client for termination of the relationship:',
                'answer' => 'B. During the first meeting.',
                'explanation' => 'When initiating a therapeutic relationship, preparation for termination should begin during the first meeting. This sets the boundaries of the relationship.',
                'options' => [
                    ['label' => 'a', 'text' => 'At discharge.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'During the first meeting.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'At the midpoint of the relationship.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'When the client can function independently.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'To be effective, a clinical nurse-manager in a managed care environment must:',
                'answer' => 'C. Be a catalyst for change.',
                'explanation' => 'The clinical nurse-manager is responsible for making things happen. She must encourage change and support staff during change.',
                'options' => [
                    ['label' => 'a', 'text' => 'Expect all staff to accept change.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Go along with a proposed change.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Be a catalyst for change.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Document staff nurses\' reactions to change.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In community-based nursing, primary responsibility for decisions related to health care belongs to the:',
                'answer' => 'B. Client.',
                'explanation' => 'The client is primarily responsible for health care decisions in community-based nursing.',
                'options' => [
                    ['label' => 'a', 'text' => 'Nurse.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Client.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Health care team.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Physician.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client became seriously ill after a nurse gave him the wrong medication. After his recovery, he files a lawsuit. Who is most likely to be held liable?',
                'answer' => 'D. The nurse and the hospital',
                'explanation' => 'Nurses are always responsible for their actions. The hospital is liable for negligent conduct of its employees within the scope of employment.',
                'options' => [
                    ['label' => 'a', 'text' => 'No one because it was an accident', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The hospital', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The nurse', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The nurse and the hospital', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is providing care for a client who underwent mitral valve replacement. The best example of a measurable client outcome goal is to:',
                'answer' => 'C. Walk from his room to the end of the hall and back before discharge.',
                'explanation' => 'Walking from his room to the end of the hall and back before discharge is a specific, measurable, attainable, timed goal.',
                'options' => [
                    ['label' => 'a', 'text' => 'Change his own dressing.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Walk in the hallway.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Walk from room to end of hall and back before discharge.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Eat a special diet.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with end-stage liver cancer tells the nurse he doesn\'t want extraordinary measures used to prolong his life. He asks what he must do to make these wishes known and legally binding. How should the nurse respond?',
                'answer' => 'D. Discuss documenting his wishes in an advance directive.',
                'explanation' => 'Advance directives give a competent client control over his situation and a legal forum in which to express his wishes about his care.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tell him it\'s a legal question beyond the scope of nursing.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Give him a copy of the client\'s bill of rights.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Provide information on active euthanasia.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Discuss documenting his wishes in an advance directive.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'While admitting a client with pneumonia, the nurse notes multiple bruises in various stages of healing. The client has Alzheimer\'s disease and a history of multiple fractures. Legally, the most important action for the nurse to take is to:',
                'answer' => 'C. Inform appropriate local authorities.',
                'explanation' => 'This client may be experiencing elder abuse. Authorities to be notified may include local social service or law enforcement agencies.',
                'options' => [
                    ['label' => 'a', 'text' => 'Document findings thoroughly.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Question the client about the bruising.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Inform appropriate local authorities.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Tell the client\'s physician.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is providing care for a client with multiple myeloma, a disorder characterized by episodes of remissions and exacerbations. Which resource can best help the client adapt to the disease?',
                'answer' => 'C. Support group',
                'explanation' => 'Support groups consist of clients with the same diagnoses who share experiences of the disease with each other.',
                'options' => [
                    ['label' => 'a', 'text' => 'The client\'s family', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pastoral care', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Support group', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Hospice care', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client with brain cancer is deteriorating and the prognosis is poor. The client meets brain-death criteria. Which nursing intervention is most appropriate at this time?',
                'answer' => 'A. Approach the client\'s family about organ donation.',
                'explanation' => 'The most appropriate nursing intervention is to discuss organ donation with the family. The decision to withdraw life isn\'t within a nurse\'s scope of practice.',
                'options' => [
                    ['label' => 'a', 'text' => 'Approach the family about organ donation.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Make the decision to withdraw life support.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sedate the client.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Talk to the staff about their feelings.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client is scheduled to have a descending colostomy. He\'s very anxious and has many questions. It would be most appropriate for the nurse to make a referral to which member of the health care team?',
                'answer' => 'D. Enterostomal nurse therapist',
                'explanation' => 'An enterostomal nurse therapist is a registered nurse who has received advanced education to care for clients with stomas.',
                'options' => [
                    ['label' => 'a', 'text' => 'Social worker', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Registered dietitian', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Occupational therapist', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Enterostomal nurse therapist', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 92-year-old client with prostate cancer and multiple metastases is in respiratory distress. His advance directive states that he doesn\'t want to be placed on a ventilator or receive CPR. Based on the advance directive, which intervention should the nursing care plan include?',
                'answer' => 'D. Provide emotional support and pain relief.',
                'explanation' => 'When advance directives state that a client doesn\'t want life-prolonging interventions, nursing care focuses on providing emotional and spiritual support and comfort measures.',
                'options' => [
                    ['label' => 'a', 'text' => 'Check on the client once per shift.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Provide mouth and skin care only if family requests.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Turn the client only if he\'s uncomfortable.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Provide emotional support and pain relief.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The registered nurse has an unlicensed assistant working with her for the shift. When delegating tasks, the registered nurse understands that the unlicensed assistant:',
                'answer' => 'B. Collects clinical data.',
                'explanation' => 'Unlicensed personnel make observations, collect clinical data, and report findings to the nurse.',
                'options' => [
                    ['label' => 'a', 'text' => 'Interprets clinical data.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Collects clinical data.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Is trained in the nursing process.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Can function independently.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse on a medical-surgical floor is making assignments for an 8-hour shift. Which consideration has the highest priority?',
                'answer' => 'A. Complexity of care required',
                'explanation' => 'The nurse is legally responsible for assigning personnel according to skill level.',
                'options' => [
                    ['label' => 'a', 'text' => 'Complexity of care required', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Age of the clients', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Skills of the assigned personnel', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The number of clients', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a homeless client with active tuberculosis. The client is almost ready for discharge, but the nurse is concerned about compliance with the medical regimen. Which intervention will best ensure compliance?',
                'answer' => 'A. Referring the client to a social worker for discharge planning',
                'explanation' => 'Referring the client to a health care professional with knowledge of community resources is the best intervention to ensure compliance in a homeless client.',
                'options' => [
                    ['label' => 'a', 'text' => 'Referring to a social worker for discharge planning', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Providing individualized client education', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Having the client attend a formal education session', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Attempting to contact a family member for assistance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is following a critical pathway to help a client who underwent hip replacement surgery meet specific objectives. What\'s a critical pathway?',
                'answer' => 'D. A clinical management tool that organizes the major interventions for a multidisciplinary health care team',
                'explanation' => 'Critical pathways are management tools developed for particular types of cases. They set forth expectations for interventions, outcomes, and client progression.',
                'options' => [
                    ['label' => 'a', 'text' => 'A nursing care plan to decide which intervention to perform first.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A multidisciplinary care plan using critical interventions.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A standardized care plan listing basic interventions for every client.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A clinical management tool organizing major multidisciplinary interventions.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A train accident sends a large number of injured passengers to the hospital. The hospital\'s disaster plan is put into effect. Which nursing action will best serve the hospital in a disaster situation?',
                'answer' => 'A. The nurse should know the hospital\'s disaster plan and what\'s expected of her during a disaster.',
                'explanation' => 'Before a disaster occurs, the nurse should know how the hospital\'s disaster plan works and what she\'ll be required to do.',
                'options' => [
                    ['label' => 'a', 'text' => 'Know the disaster plan and what\'s expected.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Volunteer to help where she thinks assistance is most needed.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Offer advice about how to keep the operation running smoothly.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Perform tasks beyond her scope of practice if told to do so.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse-manager of a hospital unit holds monthly staff meetings. During these meetings, she maintains control over the meeting and agenda, resists consensus decision making, and uses discipline and coercion. What type of leadership style does this manager use?',
                'answer' => 'A. Autocratic',
                'explanation' => 'Autocratic leaders obtain power with a group by maintaining control over the group.',
                'options' => [
                    ['label' => 'a', 'text' => 'Autocratic', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Democratic', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Participative', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Laissez-faire', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The registered nurse of a hospital unit is acting as charge nurse. The charge nurse\'s responsibility is to delegate client care appropriately to the LPN and nurse\'s aide. Delegation should be primarily based on which factors?',
                'answer' => 'C. The job description and experience level of the LPN and the aide',
                'explanation' => 'The primary considerations related to appropriate and effective care delegation are the job descriptions of the assistive staff members and their levels of expertise.',
                'options' => [
                    ['label' => 'a', 'text' => 'Whether they provided care for the client before', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Whose turn it is to perform less pleasant tasks', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Job description and experience level', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Who volunteers to perform various tasks', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A task force is formed to analyze institutional problems. During the meeting, members express concerns, disagree over the most significant factors, and compete for influence. Which stage of group development does this behavior represent?',
                'answer' => 'B. Storming',
                'explanation' => 'Storming refers to the stage when resistance to group influence occurs and the objectives of the group aren\'t yet clearly established.',
                'options' => [
                    ['label' => 'a', 'text' => 'Forming', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Storming', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Norming', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Performing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A client in the final stages of terminal cancer tells his nurse, "I wish I could just be allowed to die. I\'m tired of fighting." He continues chemotherapy only because his family wants him to. What\'s the nurse\'s best response?',
                'answer' => 'C. "Would you like to meet with your family and your physician about this matter?"',
                'explanation' => 'Coordinating a meeting between the physician and family members may allow the client an opportunity to express his wishes and promote awareness of his feelings.',
                'options' => [
                    ['label' => 'a', 'text' => '"Would you like to talk to a psychologist?"', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"Would you like to talk to your minister about death?"', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"Would you like to meet with your family and physician?"', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '"Death will come in due time."', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse works in a managed-care environment. The nurse is expected to be oriented to which criteria?',
                'answer' => 'D. Quality of care and cost-containment',
                'explanation' => 'Managed care principles mandate the most efficient use of limited resources; therefore, quality of care and cost-containment are the main issues.',
                'options' => [
                    ['label' => 'a', 'text' => 'Performing tasks in the shortest time possible', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Adhering to client preferences', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Problem solving and time management', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Quality of care and cost-containment', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A client asks to be discharged from the health care facility against medical advice (AMA). What should the nurse do?',
                'answer' => 'D. Notify the physician.',
                'explanation' => 'If a client requests discharge AMA, the nurse should notify the physician immediately. If the physician can\'t convince the client to stay, the physician will ask the client to sign an AMA form.',
                'options' => [
                    ['label' => 'a', 'text' => 'Take measures to prevent the client from leaving.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ask the client to sign an AMA form.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Call a security guard to help detain the client.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Notify the physician.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with renal failure who requires peritoneal dialysis. The nurse doesn\'t feel comfortable performing the procedure. What would be the most appropriate action for the nurse to take?',
                'answer' => 'B. Ask the nursing supervisor for assistance in using the equipment.',
                'explanation' => 'When a nurse is unsure about a procedure, she should tell the nursing supervisor and ask for assistance. If appropriate training isn\'t available, she should ask for a different assignment.',
                'options' => [
                    ['label' => 'a', 'text' => 'Omit the procedure and tell the next nurse to do it.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ask the nursing supervisor for assistance.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Ask the client how to use the equipment.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Perform the procedure to the best of her ability.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A registered nurse suspects that another nurse has been drinking. She smells alcohol on the nurse\'s breath and notes slurred speech. What\'s the best course of action for the registered nurse to take?',
                'answer' => 'D. Immediately notify the nursing supervisor.',
                'explanation' => 'A nurse who suspects another nurse of impaired practice has a duty to report the colleague to the nursing supervisor.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cover for the nurse because of professional loyalty.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Call the police to arrest the nurse.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Give her one more chance, then report if it happens again.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Immediately notify the nursing supervisor.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When documenting care in a client\'s medical record, the nurse should:',
                'answer' => 'C. Record the time and date for all entries.',
                'explanation' => 'All entries in the medical record should include the time and date they were written.',
                'options' => [
                    ['label' => 'a', 'text' => 'Record the nurse\'s interpretation of data.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Correct a mistake using correcting fluid.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Record the time and date for all entries.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Leave blank spaces to record info later.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is completing a change-of-shift report. Which statement wouldn\'t be appropriate for a nurse to include in the report?',
                'answer' => 'B. The client lives at home with his wife and two children.',
                'explanation' => 'Biographical data provided in the client\'s Kardex or care plan shouldn\'t be repeated in a change-of-shift report.',
                'options' => [
                    ['label' => 'a', 'text' => 'Client was admitted with a diagnosis of MI.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Client lives at home with his wife and two children.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Client had chest pain relieved with one sublingual NTG.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Client scheduled for cardiac cath in the morning; NPO after midnight.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 19-year-old male client is diagnosed with prostate cancer. Which nursing action constitutes an invasion of the client\'s privacy?',
                'answer' => 'D. Telling the family that the client has cancer without the client\'s knowledge',
                'explanation' => 'Providing information to an adult client\'s family without the client\'s knowledge or permission is an invasion of the client\'s privacy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Covering the client with a blanket before transport.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pulling a curtain around the bed before a prostate exam.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Refusing to discuss the client\'s condition with coworkers in an elevator.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Telling the family the client has cancer without his knowledge.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The parents of a 4-year-old with sickle cell anemia tell the nurse they would like to have other children but are concerned about passing sickle cell on to them. Which health care team member is most appropriate for the nurse to refer them to?',
                'answer' => 'D. Genetic counselor',
                'explanation' => 'A genetic counselor can educate the couple about an inherited disorder, screening tests, and treatments, and can provide emotional support.',
                'options' => [
                    ['label' => 'a', 'text' => 'Clergy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Social worker', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Certified nurse midwife', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Genetic counselor', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The family of a child dying from leukemia asks the nurse about organ donation. Who must give consent for the child\'s organs to be donated?',
                'answer' => 'C. Parents',
                'explanation' => 'A parent or legal guardian may give permission for organ donation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Member of the clergy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Physician', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Parents', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Court-appointed surrogate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Parents whose first child has celiac disease ask the nurse if all of their children will have the disease. To whom should the nurse refer them?',
                'answer' => 'B. Genetic counselor',
                'explanation' => 'Celiac disease is believed to be a dominantly inherited, inborn error of metabolism. A genetic counselor could explain about inherited disorders.',
                'options' => [
                    ['label' => 'a', 'text' => 'Registered dietitian', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Genetic counselor', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Certified nurse midwife', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Social worker', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a school-age child with cerebral palsy. The child has difficulty eating using regular utensils. Which referral is most appropriate?',
                'answer' => 'C. Occupational therapist',
                'explanation' => 'An occupational therapist helps physically disabled clients adapt to physical limitations and is most qualified to help a child with cerebral palsy eat and perform other ADLs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Registered dietitian', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Physical therapist', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Occupational therapist', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Nurse\'s aide', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 18-year-old pregnant woman tells the nurse she\'s concerned she may not be able to take care of herself during pregnancy. Prenatal care is expensive and her job doesn\'t provide insurance. The nurse should recognize that she:',
                'answer' => 'D. Should be referred to community resources available for pregnant women.',
                'explanation' => 'The client needs to know that resources are available to her, and the nurse should help her find those resources.',
                'options' => [
                    ['label' => 'a', 'text' => 'May not take care of herself.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'May not be fit to take care of a child.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Needs to take up a second job.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Should be referred to community resources.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse is caring for a client with hyperemesis gravidarum who will need close monitoring at home. When should the nurse begin discharge planning?',
                'answer' => 'D. On admission to the hospital',
                'explanation' => 'Discharge planning should begin when a client is first admitted to the hospital.',
                'options' => [
                    ['label' => 'a', 'text' => 'On the day of discharge', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'When the client expresses readiness to learn', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'When the client\'s vomiting has stopped', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'On admission to the hospital', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The parents of a 5-year-old call the clinic to tell the nurse they think their child has been abused by her day-care provider. What should the nurse advise them to do?',
                'answer' => 'B. Schedule an immediate appointment with their health care provider.',
                'explanation' => 'Because more information needs to be obtained from the child and family, an immediate appointment is most appropriate.',
                'options' => [
                    ['label' => 'a', 'text' => 'Take the child to the emergency department.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Schedule an immediate appointment with their health care provider.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Call child protective services to file a complaint.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Talk to their attorney to file charges.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is concerned about another nurse\'s relationship with a family and their ill preschooler. Which behavior would be most worrisome and should be brought to the attention of the nurse-manager?',
                'answer' => 'B. The nurse attempts to influence the family\'s decisions by presenting her own thoughts and opinions.',
                'explanation' => 'When a nurse attempts to influence a family\'s decision with her own opinions and values, it becomes overinvolvement and a nontherapeutic relationship.',
                'options' => [
                    ['label' => 'a', 'text' => 'Nurse keeps communication channels open among all parties.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Nurse tries to influence family decisions with own opinions.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Nurse helps family find ways to decrease dependence on providers.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Nurse teaches family members to accomplish tasks independently.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When meeting with parents who will learn that their 3-year-old is seriously ill, which action demonstrates the nurse\'s role as collaborator of care?',
                'answer' => 'C. Coordinate the multidisciplinary services and provide information about them.',
                'explanation' => 'The nurse can coordinate care when multiple services are involved, explaining the function of each service.',
                'options' => [
                    ['label' => 'a', 'text' => 'Provide information about financial assistance programs.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Inform the family of the diagnosis and findings.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Coordinate multidisciplinary services and provide info about them.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Refer and consult with other specialties for treatment.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In planning a presentation that advocates a decrease in the client-to-nurse ratio from 8:1 to 6:1, a nurse should emphasize its effect on:',
                'answer' => 'C. Client-care quality.',
                'explanation' => 'Client-care quality should always be the first consideration when proposing a change in care provision.',
                'options' => [
                    ['label' => 'a', 'text' => 'Institutional resources.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Standards of practice.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Client-care quality.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Nursing recruitment.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The employer of a client on the psychiatric unit calls the nursing station inquiring about the client\'s progress. The nurse doesn\'t know if the client has given consent to release information. Which would be the nurse\'s best response?',
                'answer' => 'D. "I can\'t confirm whether your employee is a client here."',
                'explanation' => 'The nurse\'s release of information to the client\'s employer without consent is a breach of confidentiality. The stigma associated with psychiatric illness may affect the client\'s employment.',
                'options' => [
                    ['label' => 'a', 'text' => '"I\'m not permitted to discuss her progress."', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '"I\'ll give you the name and number of her physician."', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '"I\'ll have her call you."', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '"I can\'t confirm whether your employee is a client here."', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Based on multiple referrals, the nurse determines that childhood injuries are increasing in the community. The first step the nurse would take in developing an educational program is:',
                'answer' => 'B. Assessing the strengths and needs of the community while identifying barriers to learning.',
                'explanation' => 'Following the identification of a learning need, the first step is to assess the strengths and needs of the community while identifying barriers to learning.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assess for a decrease in referrals after a safety class.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Assess community strengths/needs; identify learning barriers.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Choose a health promotion or health belief model as a framework.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Develop and implement a specific plan to decrease injuries.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A registered nurse who usually works on a medical-surgical unit is told to report to the cardiac care unit (CCU) for the day because the CCU is short staffed. The nurse has never worked in the CCU. Which response is the most appropriate nursing action?',
                'answer' => 'B. Report to the CCU and identify tasks that she feels she can safely perform.',
                'explanation' => 'When the nurse is placed in this situation, the most appropriate action is to set priorities and identify potential areas of harm to the client. Reassignment is an acceptable legal practice.',
                'options' => [
                    ['label' => 'a', 'text' => 'Call the hospital lawyer.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Report to the CCU; identify tasks she can safely perform.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Speak to the nursing supervisor.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Refuse to go to the CCU.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse-manager is explaining the unit\'s performance improvement (PI) program to a newly hired nurse. Which should she include as one of the primary purposes of the PI program?',
                'answer' => 'A. Evaluation of client outcomes',
                'explanation' => 'PI programs ensure that the best care is delivered to clients. This can be measured by evaluating client outcomes.',
                'options' => [
                    ['label' => 'a', 'text' => 'Evaluation of client outcomes', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Evaluation of staff member performance', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Improvement in the efficiency of care', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Preparation for accreditation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Two family members are arguing in a child\'s room. They start to hit each other and the child is crying. What\'s the most appropriate nursing action?',
                'answer' => 'B. Remove the child from the room.',
                'explanation' => 'The first action would be to protect the child by removing him from the room.',
                'options' => [
                    ['label' => 'a', 'text' => 'Call security to come and intervene.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Remove the child from the room.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Ask one of the family members to leave the room.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Try to reason with both family members.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nursing supervisor is called to the emergency department to assist with a 10-month-old infant with injuries consistent with child abuse. To whom must she report the incident?',
                'answer' => 'C. A Children\'s Protective Services (CPS) representative',
                'explanation' => 'Suspected child abuse must be reported to a CPS representative.',
                'options' => [
                    ['label' => 'a', 'text' => 'A social worker', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The medical director of the ED', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A Children\'s Protective Services representative', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'A public health nurse', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse-manager has noticed a sharp increase in medication errors with I.V. antibiotics over the last month. She discusses the situation with each nurse involved. What other action should she take?',
                'answer' => 'B. Ask them to attend inservice training for administration of I.V. medications.',
                'explanation' => 'Identification of causes of medication errors requires in-service education to inform the staff of strategies to decrease these errors.',
                'options' => [
                    ['label' => 'a', 'text' => 'Document it on their evaluation.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ask them to attend inservice training for I.V. meds.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Report them to the supervisor.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Report the incidents to the hospital attorney.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When reporting to the surgeon that a chest tube is malfunctioning, the nurse is ordered to reposition the tube and obtain a chest radiograph. The nurse should:',
                'answer' => 'A. Inform the surgeon this isn\'t within her scope of practice.',
                'explanation' => 'The nurse needs to inform the surgeon that the task is outside the scope of nursing practice. If the surgeon still requests the activity, the nurse should refuse and follow the chain of communication.',
                'options' => [
                    ['label' => 'a', 'text' => 'Inform the surgeon this isn\'t within her scope of practice.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Report the surgeon to the Ethics Committee.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Report the surgeon to the nursing supervisor.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Follow the order as requested by the surgeon.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An Iranian mother and father admit their 14-month-old son to the pediatric unit for treatment of leukemia. When the female pediatric oncologist, who isn\'t Muslim, introduces herself, they became uncooperative and refused treatment. The nurse should be aware that this change of behavior is probably related to:',
                'answer' => 'A. The gender of the physician.',
                'explanation' => 'The Iranian tradition of male authority is still strong. Accepting a woman making life-and-death decisions for their son may be very difficult for these parents.',
                'options' => [
                    ['label' => 'a', 'text' => 'The gender of the physician.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Fear of being accused of child abuse.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Religious barriers preventing care from non-Muslims.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Aggressiveness of Middle Easterners.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which client would be a priority for the nurse to evaluate when assuming responsibility for their care at the beginning of the day shift?',
                'answer' => 'A. The client who had a total laryngectomy the previous day',
                'explanation' => 'The client who is on day 1 after a total laryngectomy would be the priority. This client is at risk for impaired respiratory status and should be monitored closely.',
                'options' => [
                    ['label' => 'a', 'text' => 'Client who had a total laryngectomy the previous day', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Client with diabetes who had a fasting blood glucose of 150 mg/dl', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Elderly client with Alzheimer\'s and periods of confusion', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Client with pneumothorax with chest tube inserted earlier', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse receives report on the assigned clients at the beginning of the evening shift. Which client should the nurse plan to assess first?',
                'answer' => 'D. An elderly client with pneumonia who has periods of confusion',
                'explanation' => 'Because of the elderly client\'s diagnosis of pneumonia and periods of confusion, there\'s a potential for client injury and decreased levels of oxygenation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Client scheduled for cardiac cath in the morning visiting with family', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Client receiving IV via central line at 60 ml/hr with 400 ml remaining', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Young male with chest tubes for pneumothorax resting comfortably', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Elderly client with pneumonia who has periods of confusion', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Two nurses are in the cafeteria having lunch in a quiet, secluded area. There\'s a person sitting at a table near them. During lunch, the nurses discuss a client who was physically abused. Later, that same person visits the client and asks about the abuse. The client is emotionally harmed. The ramifications are most appropriately associated with which of the following?',
                'answer' => 'B. They can be charged with slander.',
                'explanation' => 'Defamation occurs when information is communicated to a third party that causes damage to someone else\'s reputation either in writing (libel) or verbally (slander). Discussing clients in public areas violates the client\'s right to confidentiality.',
                'options' => [
                    ['label' => 'a', 'text' => 'None, because they were in a quiet, secluded area.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'They can be charged with slander.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'They can be charged with libel.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None because the person who overheard is a friend.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The registered nurse asks the licensed practical nurse (LPN) to change the colostomy bag on a client. The LPN says that although she received inservice training for this procedure, she never performed it on a client. What\'s the most appropriate action for the registered nurse to take?',
                'answer' => 'C. Perform the procedure with the LPN.',
                'explanation' => 'The registered nurse must remember that even though a task may be delegated, the nurse who delegates maintains accountability. Because this is a new procedure for this LPN, the registered nurse should accompany the LPN and provide guidance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Request that the LPN review the procedure in the hospital manual.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Request that the LPN review the inservice materials.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Perform the procedure with the LPN.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Request that another LPN observe the procedure.', 'is_correct' => 0],
                ]
            ],
        ];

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
            foreach ($q['options'] as $option) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'label' => $option['label'],
                    'text' => $option['text'],
                    'is_correct' => $option['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'marks' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $this->command->info('Nursing Exit Exam created with ' . count($questions) . ' questions.');
    }
}
