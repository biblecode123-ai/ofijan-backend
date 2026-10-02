<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NursingExitExam2017Seeder extends Seeder
{
    public function run(): void
    {
        $examId = 10036;
        $deptId = DB::table('departments')->where('topic_name', 'Nursing')->value('id');
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (!$deptId) {
            $this->command->error('Nursing department not found.');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 240, 'code' => 'NURS-503', 'name' => 'Nursing Exit Exam 2017', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 240, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Nursing Exit Exam 2017 (NURS-503).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Nursing Exit Exam 2017',
            'description' => '2017 Ethiopian Nursing Exit Examination covering Maternal Health, Child Health, Mental Health, Professional Ethics, Research Methods, Nursing Management, and Community Health Nursing.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 240,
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
                'question_text' => 'A five-year-old female child is brought to a health center from a low malaria risk area with fever, convulsion, and lethargy. Using the Integrated Management of Childhood Illness (IMCI) classification, which of the following is the best category for this child?',
                'answer' => 'b',
                'explanation' => 'According to IMCI guidelines, a child with fever and convulsion in a low malaria risk area should be classified as having very severe febrile disease. In low malaria risk areas, convulsions with fever are not assumed to be due to malaria. The child requires urgent referral and treatment for possible meningitis or other severe infection. "Severe complicated malaria" would only apply in a high malaria risk area where malaria is confirmed or strongly suspected.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fever, no malaria', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Very severe febrile disease', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Malaria', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Severe complicated malaria', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with a comminuted fracture of the femur is to have an open reduction with internal fixation (ORIF). The nurse explains that ORIF is indicated when:',
                'answer' => 'a',
                'explanation' => 'ORIF is indicated when closed reduction (nonsurgical methods) fails to achieve adequate alignment, when there are multiple fragments (comminuted fracture), when there is joint involvement, or when early mobilization is desired. The other options are not valid indications for ORIF.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Adequate alignment cannot be obtained by other nonsurgical methods.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The patient cannot tolerate the discomfort of a closed reduction.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A cast would be too large to provide normal mobility.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The patient is able to tolerate long-term immobilization.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 10-year-old male child falls headfirst from a tree and lands on the ground. He experiences immediate loss of consciousness, vomiting, and has unequal pupil size upon regaining consciousness. What is the most appropriate initial nursing intervention for this patient?',
                'answer' => 'd',
                'explanation' => 'The mechanism of injury (fall from height, headfirst) and the presence of unequal pupils suggest possible head injury with increased intracranial pressure. However, the initial priority in any trauma patient is to stabilize the cervical spine to prevent further injury. Airway, breathing, and circulation (ABC) with cervical spine immobilization take precedence. Neurologic assessments and head elevation come after spinal stabilization.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Performing neurologic assessments.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Administering antiemetic medications.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Keeping the head elevated at a 30-degree angle.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stabilizing the child\'s neck and spine.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Nursing management of a patient with hemiplegia during the acute phase of a stroke includes:',
                'answer' => 'a',
                'explanation' => 'During the acute phase of a stroke, passive range of motion (PROM) is essential to prevent joint contractures, maintain muscle length, and prevent complications such as deep vein thrombosis. The patient should be positioned to prevent aspiration and pressure ulcers, but PROM is a key nursing intervention. Restricting active movement is not appropriate; the patient should be encouraged to move unaffected limbs.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Performing passive range of motion on all limbs every 4 hours.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Maintaining the patient in a recumbent, side-lying position.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Restricting active movement.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Positioning each joint higher than the proximal joint.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During the postoperative period, the patient with an above-the-knee amputation should be instructed that the residual limb should not be routinely elevated because:',
                'answer' => 'a',
                'explanation' => 'Elevating the residual limb on a pillow can cause the hip to flex, leading to hip flexion contracture. The residual limb should be kept extended to prevent contractures. Elevation is only used temporarily to reduce edema in the immediate postoperative period, but prolonged elevation is avoided.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The flexed position can promote hip flexion contracture.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'This position promotes clot formation at the incision site and thigh.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'This position reduces the development of phantom limb sensation.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Unnecessary movement of the extremity can cause wound dehiscence.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Researchers sometimes use a member of a hidden population to provide names of other members of that population to recruit participants in research. The resulting sample would involve:',
                'answer' => 'c',
                'explanation' => 'The chain-referral method (also known as snowball sampling) is a non-probability sampling technique where existing study subjects recruit future subjects from among their acquaintances. This is particularly useful for hidden or hard-to-reach populations.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Probability sample', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Self-selected sampling', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Chain-referral method', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Sampling frame', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is an example of a strategic leadership role for a nurse leader?',
                'answer' => 'a',
                'explanation' => 'Strategic leadership involves setting direction, developing organizational goals, and implementing plans to achieve those goals. Conducting research, providing direct patient care, and training new staff are operational or tactical roles, not strategic leadership roles.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Developing and implementing organizational goals', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Conducting research studies', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Providing direct patient care', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Training new nursing staff', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is an example of quantitative research?',
                'answer' => 'b',
                'explanation' => 'Quantitative research involves collecting numerical data that can be statistically analyzed. Administering a structured questionnaire to a large sample produces numerical data. In-depth interviews, analyzing textual data, and observing behaviors are qualitative research methods.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Conducting in-depth interviews', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Administering a structured questionnaire to a large sample', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Analyzing textual data from open-ended survey questions', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Observing and recording behaviors in a natural setting', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'After surgery, Ms. Hanna is having difficulty voiding. Which nursing action would most likely lead to increased difficulty with voiding?',
                'answer' => 'b',
                'explanation' => 'Ignoring the urge to void can lead to bladder distension and increased difficulty with voiding. The other options (warm bedpan, stroking the leg, pouring warm water over fingers) are measures that promote voiding.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Using a warm bedpan when Ms. Hanna feels the urge to void', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Having Ms. Hanna ignore the urge to void until her bladder is full', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Stroking Ms. Hanna\'s leg or thigh', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pouring warm water over Ms. Hanna\'s fingers', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mr. Tadese is a head nurse at a health center. His major focus as head is building and maintaining relationships among staff who are working under his unit. Which one of the following best describes the role of Mr. Tadese?',
                'answer' => 'c',
                'explanation' => 'Social-emotional roles focus on building and maintaining relationships, promoting group cohesion, and addressing the emotional needs of team members. Task roles focus on accomplishing goals, individual roles focus on personal needs, and procedural roles focus on processes and procedures.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Task roles', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Individual roles', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Social-emotional roles', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Procedural roles', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse is teaching a patient with a moderate hearing impairment in preparation for hospital discharge. To facilitate communication, the nurse should:',
                'answer' => 'c',
                'explanation' => 'Using simple sentences facilitates understanding for patients with hearing impairment. Over-articulating, raising the voice to a higher pitch, and writing out all questions and responses are not recommended. Speaking clearly at a moderate pace with simple sentences is most effective.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Over-articulate his/her speech', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Raise the voice to a higher pitch', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Use simple sentences', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Write out all questions and responses', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mr. Abera is receiving continuous tube feedings through a small-bore nasogastric tube. Which method is the most accurate in verifying correct tube placement?',
                'answer' => 'c',
                'explanation' => 'Radiographic examination (X-ray) is the gold standard for verifying nasogastric tube placement. The auscultatory method is unreliable. Measuring gastric aspirate pH can be helpful but is not as accurate as X-ray. Measuring residual volume does not verify placement.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Measurement of the gastric aspirate pH', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Auscultatory method', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Radiographic examination', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Measurement of the amount of residual', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When a nurse assesses a patient for pain and offers a plan to manage the pain, which principle is used to encourage the nurse to monitor the patient\'s response to the pain?',
                'answer' => 'd',
                'explanation' => 'Beneficence is the ethical principle of doing good and acting in the patient\'s best interest. Monitoring the patient\'s response to pain management is an act of beneficence—ensuring the intervention is effective and adjusting as needed. Non-maleficence is "do no harm," fidelity is keeping promises, and respect for autonomy is respecting the patient\'s right to self-determination.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Non-maleficence', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Fidelity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Respect for autonomy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Beneficence', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is the most likely nursing intervention benefit for clients with schizotypal personality disorder?',
                'answer' => 'a',
                'explanation' => 'Schizotypal personality disorder is characterized by social and interpersonal deficits, eccentric behavior, and cognitive/perceptual distortions. Teaching social skills helps these clients improve their interpersonal functioning and reduce social isolation. Providing emotional support and cognitive restructuring may also be helpful, but social skills training is the most specific and beneficial intervention.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Teaching social skills', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Providing emotional support', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cognitive restructuring techniques', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Improving community functioning', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Nursing care for a patient with an indwelling catheter includes which of the following?',
                'answer' => 'b',
                'explanation' => 'Encouraging generous fluid intake helps maintain urine flow, prevents stasis, and reduces the risk of urinary tract infection. Burning and irritation are not normal and should be reported. Routine irrigation is not recommended. Disconnecting the drainage system increases the risk of infection.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Telling the patient that burning and irritation are normal, subsiding within a few days', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Encouraging a generous fluid intake if not contraindicated by the patient\'s condition.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Irrigation of the catheter with 30 mL of normal saline solution every 4 hours', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Disconnecting and reconnecting the drainage system quickly to obtain a urine specimen', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When providing postpartum care, the nurse should instruct the patient on proper breastfeeding technique. Which of the following best describes this technique?',
                'answer' => 'a',
                'explanation' => 'A deep latch, where the baby\'s mouth covers both the nipple and a significant portion of the areola, is essential for effective breastfeeding. This prevents nipple trauma and ensures adequate milk transfer. Applying heat before feeding is not routinely recommended. Taking the baby off the breast abruptly can cause nipple damage. Offering both breasts during each feeding is generally recommended.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ensuring a deep latch with the baby\'s mouth covering the nipple and areola', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Applying heat to the breasts before feeding to promote milk production', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Taking the baby off the breast abruptly to avoid overfeeding', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Offering the baby only one breast during each feeding session', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a compensatory response to decreased cardiac output?',
                'answer' => 'c',
                'explanation' => 'When cardiac output decreases, the body compensates by increasing vascular resistance (vasoconstriction) and retaining fluid (via activation of the renin-angiotensin-aldosterone system) to maintain blood pressure and perfusion. Decreased vascular resistance, altered LOC, and decreased BP with diuresis are signs of decompensation, not compensation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Decreased vascular resistance', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Alteration in LOC', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increased vascular resistance and fluid retention', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Decreased BP and diuresis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which action demonstrates proper technique for conducting a newborn assessment immediately after delivery?',
                'answer' => 'c',
                'explanation' => 'A non-sterile stethoscope is acceptable for auscultating heart sounds in a newborn; sterile technique is not required for this. The assessment should be performed promptly after delivery, not delayed until the baby is clothed. The baby should be kept warm and dry, so performing the assessment while wet and unclothed is not appropriate. The neurologic examination is an important part of the newborn assessment and should not be omitted.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Focusing solely on physical assessment and omitting the neurologic examination', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Delaying the assessment until the baby is clothed and in a warmer', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Using a non-sterile stethoscope to auscultate the baby\'s heart sounds', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Performing the assessment while the baby is still wet and unclothed', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In research, what does the acronym "IRB" stand for?',
                'answer' => 'd',
                'explanation' => 'IRB stands for Institutional Review Board. It is a committee that reviews and approves research involving human subjects to ensure ethical standards are met and participants\' rights are protected.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Investigative Research Bureau', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Institute of Research and Biomedicine', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'International Review Board', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Institutional Review Board', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 25-year-old male patient with Obsessive Compulsive Disorder presents with ritualistic hand washing that lasts several hours each day. The skin on his hands is red and cracked, with minor bleeding. Which one of the following is the priority nursing goal for this client?',
                'answer' => 'a',
                'explanation' => 'The priority nursing goal is to address the immediate physical harm—the compromised skin integrity. While decreasing the time spent washing hands and eventually eliminating the rituals are long-term goals, the priority at this time is to provide good skin care to prevent infection and promote healing. Providing milder soap is a supportive measure but not the priority goal.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Providing good skin care', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Eliminating the hand washing rituals', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Decreasing the time spent washing hands', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Providing milder soap for hand washing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 28-year-old woman who is 6 months pregnant presents to the emergency department with a temperature of 38.2°C (100.8°F) and complains of shaking chills and pain on her right side, which she locates by pointing to the area above her right iliac crest. During the examination, she is tender to percussion at the junction of the lower ribs and the thoracic vertebrae. Urinalysis reveals WBC casts. Which of the following is the most likely diagnosis?',
                'answer' => 'a',
                'explanation' => 'The presentation of fever, shaking chills, flank pain (costovertebral angle tenderness), and WBC casts in the urine is classic for acute pyelonephritis. Cystitis typically presents with dysuria, frequency, and urgency without fever or flank pain. Ectopic pregnancy and appendicitis would not typically present with WBC casts in the urine.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pyelonephritis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Localized cystitis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ectopic pregnancy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Appendicitis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 10-year-old male was recently admitted to the hospital with signs of increased intracranial pressure (ICP). He presented with severe headaches, vomiting, and altered levels of consciousness. A CT scan revealed a space-occupying lesion. Finally, a brain tumor was diagnosed. What is the most appropriate nursing intervention for this patient?',
                'answer' => 'd',
                'explanation' => 'Elevating the head of the bed at 30 degrees promotes venous drainage from the head, which helps reduce intracranial pressure. Administering antipyretics, encouraging deep breathing exercises, and administering antibiotics are not directly related to reducing ICP in this scenario.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Administering antipyretics', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Encouraging deep breathing exercises', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administering antibiotics', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Elevating the head of the bed at 30 degrees', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Mr. Molla has a fecal impaction. The nurse correctly administers an oil-retention enema by doing which of the following?',
                'answer' => 'a',
                'explanation' => 'An oil-retention enema is intended to soften and lubricate the stool. The patient should retain the enema for at least 30 minutes (or as long as possible) to allow the oil to work. Administering the enema while sitting on the toilet is not appropriate for retention enemas. Milk and molasses is a different type of enema. A large volume (500–1,000 mL) is not used for oil-retention enemas.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Instructing the patient to retain the enema for at least 30 minutes', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Administering the enema while the patient is sitting on the toilet', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mixing milk and molasses in equal parts for an enema', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Administering a large volume of solution (500–1,000 mL)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During assessment of a patient, the nurse notes an area of red, sharply defined plaques covered with silvery scales that are mildly itchy on the patient\'s knees and elbows. The nurse recognizes this finding as:',
                'answer' => 'b',
                'explanation' => 'Psoriasis is characterized by red, sharply defined plaques with silvery scales, commonly found on the knees, elbows, scalp, and trunk. Vertigo is dizziness. Actinic keratosis is a premalignant skin lesion. Seborrheic keratosis is a benign skin growth.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vertigo', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Psoriasis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Actinic keratosis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Seborrheic keratosis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'How can nurses incorporate creativity in promoting breastfeeding success?',
                'answer' => 'd',
                'explanation' => 'Encouraging different breastfeeding positions and techniques is a creative approach to addressing individual mother-baby needs and promoting successful breastfeeding. Providing formula supplementation without exploring other options, restricting to a strict schedule, and discouraging lactation support are not creative or supportive practices.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Providing formula supplementation without exploring other options', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Restricting breastfeeding practices to a strict schedule and regimen', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Discouraging mothers from seeking lactation support or consulting professionals', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Encouraging the use of different breastfeeding positions and techniques', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following actions demonstrates the nurse\'s commitment to providing compassionate care during the postpartum period?',
                'answer' => 'd',
                'explanation' => 'Compassionate care involves showing genuine interest, actively listening, and addressing the physical and emotional needs of the patient. Dismissing emotional distress, rushing through education, and ignoring emotional needs are not compassionate practices.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dismissing the mother\'s emotional distress as common postpartum blues', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Rushing through postpartum education and discharge planning', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Focusing solely on physical health assessments and ignoring emotional needs', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Showing genuine interest and actively listening to the concerns of the new mother', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Patients with eye inflammation or an eye infection should be taught:',
                'answer' => 'b',
                'explanation' => 'Hand washing is the most important measure to prevent the spread of eye infections. Acute conditions do not commonly lead to chronic problems. Dark glasses may help with photophobia but do not prevent infection spread. Cold washcloth with pressure is not routinely recommended.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'That acute conditions commonly lead to chronic problems', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'That regular, careful hand washing may prevent the infection from spreading', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'To wear dark glasses to prevent irritation from UV light', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To apply a cold washcloth with pressure to the inflamed area frequently', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is the diagnostic method of endemic typhus?',
                'answer' => 'c',
                'explanation' => 'Endemic typhus (murine typhus) is diagnosed using the Weil-Felix agglutination test, which detects antibodies against Rickettsia typhi. Blood film is used for malaria, sputum smear for respiratory infections, and Widal test for typhoid fever.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Blood film', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sputum smear', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Weil-Felix agglutination test (serology)', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Widal test', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 72-year-old woman is taking several medications on a regular basis. Which of the following categories of drugs would be most likely to increase her surgical risk?',
                'answer' => 'b',
                'explanation' => 'Anticoagulants increase the risk of bleeding during and after surgery. This is a significant surgical risk that requires careful management. Antacids, sedatives, and laxatives do not pose the same level of surgical risk.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Antacids', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Anticoagulants', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Sedatives', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Laxatives', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following measures is used to assess the strength of association between exposure and disease in a case-control study?',
                'answer' => 'b',
                'explanation' => 'In a case-control study, the odds ratio is the measure of association between exposure and outcome. Relative risk is used in cohort studies. Attributable risk and hazard ratio are used in other types of studies.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Attributable risk', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Odds ratio', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Relative risk', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hazard ratio', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A researcher who is providing therapy for a person should not develop a close friendship with the client because such relationships can compromise the success of the therapy. This problem relates to which General Ethical Principle?',
                'answer' => 'b',
                'explanation' => 'Fidelity and responsibility involve establishing trust, maintaining professional boundaries, and avoiding dual relationships that could compromise the therapeutic relationship. This principle addresses the researcher\'s responsibility to maintain professional integrity.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Respect for people\'s rights and dignity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Fidelity and responsibility', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Justice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Beneficence and nonmaleficence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 35-year-old mother brought a 4-month-old baby to the under-5 OPD where you are working. When you evaluate the baby, the baby is not well attached to the breast and not suckling effectively, has more than 18 breastfeeds in 24 hours, and has not started other foods or drinks. Which of the following classifications best describes this condition?',
                'answer' => 'd',
                'explanation' => 'According to IMCI guidelines, a baby who is not well attached to the breast, not suckling effectively, and feeding more than 18 times in 24 hours has a feeding problem. The classification "feeding problem or underweight" is appropriate. The other options do not accurately describe the condition.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Severe developmental delay', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'No feeding problem and not underweight', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'No developmental delay', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Feeding problem or underweight', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is an example of a nurse leader demonstrating ethical behavior?',
                'answer' => 'c',
                'explanation' => 'Ethical behavior in nursing leadership includes advocating for patient rights and autonomy, maintaining integrity, and prioritizing patient well-being. Prioritizing self-interest, engaging in dishonesty, and ignoring ethical guidelines are examples of unethical behavior.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prioritizing their own interests over the well-being of patients', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Engaging in dishonest practices for personal gain', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Advocating for patient rights and autonomy', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Ignoring ethical guidelines and standards', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following actions demonstrates the nurse\'s creative problem-solving skills in a postpartum complication scenario?',
                'answer' => 'd',
                'explanation' => 'Creative problem-solving involves collaborating with the healthcare team, considering multiple perspectives, and exploring different solutions. Dismissing alternatives, ignoring signs and symptoms, and maintaining a rigid plan are not creative problem-solving approaches.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dismissing alternative treatment options without consideration', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ignoring the signs and symptoms of complications', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Maintaining a rigid treatment plan without adjustments', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Seeking input from the healthcare team to explore different solutions', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is the priority nursing intervention for an HIV-exposed neonate?',
                'answer' => 'c',
                'explanation' => 'For an HIV-exposed neonate, the priority nursing intervention is to assess feeding and provide counseling to the mother. This includes ensuring the baby is feeding well and providing guidance on infant feeding options. Co-trimoxazole prophylaxis is started at 4–6 weeks, and ART linkage is important but not the immediate priority.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Give Co-trimoxazole from 5 weeks', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Give Co-trimoxazole from 4 weeks', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Assess feeding and counsel', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Link only the neonate to an ART clinic and start ART', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following best describes your attitude towards patients who are non-compliant with their treatment plan?',
                'answer' => 'b',
                'explanation' => 'A non-judgmental, empathetic approach that seeks to understand the reasons for non-compliance and explores alternative solutions is the most therapeutic and professional attitude. Becoming annoyed, giving up, or dismissing patients are not appropriate.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'I become annoyed and judgmental towards these patients.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'I try to understand the reasons behind the non-compliance and find alternative solutions.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'I feel frustrated and give up on these patients, believing they will never change.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'I dismiss these patients as uncooperative and give up on trying to help them.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse demonstrates to a patient scheduled for a total hip replacement that it is important after surgery to avoid:',
                'answer' => 'b',
                'explanation' => 'After total hip replacement, patients should avoid sitting with legs crossed, as this can cause hip dislocation. Other precautions include avoiding hip flexion beyond 90 degrees and avoiding internal rotation. Abduction exercises are encouraged.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bearing weight on the affected leg after 4 to 6 weeks', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sitting with the legs crossed', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Sleeping on the abdomen', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Abduction exercises of the affected leg', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Bladder training interventions in a male patient who has urinary incontinence after a stroke include:',
                'answer' => 'd',
                'explanation' => 'Assisting the patient to stand to void promotes bladder emptying and is part of bladder training. Keeping a Foley catheter in place, catheterizing every 4 hours, and limiting fluid intake are not appropriate bladder training interventions.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Keeping a Foley catheter in place at all times', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Catheterizing the patient every 4 hours', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Limiting fluid intake', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Assisting the patient to stand to void', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Administering or providing opioids to a dying patient who is experiencing moderate to severe pain:',
                'answer' => 'b',
                'explanation' => 'Administering opioids to a dying patient with moderate to severe pain is appropriate and ethical. The principle of double effect recognizes that while opioids may hasten death, the intent is to relieve suffering. Addiction is not a concern in dying patients.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Will likely hasten the person\'s death', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Is an appropriate nursing action', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'May cause addiction', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Will probably be ineffective', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following terms best describes the synthesis of major features of decreasing risk of transmission of bloodborne pathogens and body substance isolation?',
                'answer' => 'c',
                'explanation' => 'Standard Precautions combine the major features of Universal Precautions (designed to reduce the risk of transmission of bloodborne pathogens) and Body Substance Isolation (designed to reduce the risk of transmission of pathogens from moist body substances). Standard Precautions apply to all patients regardless of diagnosis.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Universal Precautions', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Medical Asepsis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Standard Precautions', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Protective isolation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The factor related to cerebral blood flow that most often determines the extent of cerebral damage from a stroke is:',
                'answer' => 'd',
                'explanation' => 'The extent of cerebral damage from a stroke is most often determined by the degree of collateral circulation. If adequate collateral blood flow exists, the brain tissue may be perfused by alternative vessels, reducing the extent of damage. Oxygen content, carbon dioxide levels, and cardiac output are important but not as directly determining as collateral circulation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Oxygen content of the blood', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Level of carbon dioxide in the blood', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Amount of cardiac output', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Degree of collateral circulation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A patient has recently been diagnosed with early stages of breast cancer. Which of the following is the most appropriate intervention for the nurse to focus on?',
                'answer' => 'd',
                'explanation' => 'Maintaining hope is a critical nursing intervention for a patient newly diagnosed with breast cancer. It supports coping and emotional well-being. Discussing past experiences with cancer, preparing a will, and discussing child care are important but not the primary focus at this stage.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Discussing the patient\'s past experiences with her grandmother\'s cancer', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Preparing a will and advance directives', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Discussing replacement child care for the patient\'s children', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Maintaining the patient\'s hope', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In planning nursing interventions to increase bladder control in the patient with urinary incontinence, the nurse includes:',
                'answer' => 'c',
                'explanation' => 'Kegel exercises strengthen the pelvic floor muscles and are effective in improving bladder control. Biofeedback may be used but is not the primary intervention. Counseling on containment devices is supportive but does not increase bladder control. Clamping and releasing a catheter is not a bladder training technique.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Teaching the patient biofeedback mechanisms to suppress the urge to void', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Counseling the patient concerning choice of incontinence containment device', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Teaching the patient to use Kegel exercises', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Clamping and releasing a catheter to increase bladder tone', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with psoriasis tells the nurse that she has quit her job as a receptionist because she feels her appearance is disgusting to customers. The nursing diagnosis that best describes this patient response is:',
                'answer' => 'a',
                'explanation' => 'The patient\'s decision to quit her job due to feeling disgusting to customers indicates social isolation related to fear of rejection. Ineffective coping, anxiety, and impaired skin integrity do not capture the social withdrawal described.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Social isolation related to fear of rejection secondary to presence of lesions', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Ineffective coping related to lack of social support', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Anxiety related to lack of knowledge of the disease process', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Impaired skin integrity related to presence of lesions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following describes an odds ratio of 1?',
                'answer' => 'b',
                'explanation' => 'An odds ratio of 1 indicates no association between the exposure and the outcome. An odds ratio greater than 1 suggests a positive association (increased risk), and less than 1 suggests a negative association (decreased risk).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The exposure is not associated with the outcome', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'There is no association between the exposure and the outcome', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The exposure is associated with a decreased risk of the outcome', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The exposure is associated with an increased risk of the outcome', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When language differences exist between the nurse and client, the nurse should do which of the following first?',
                'answer' => 'd',
                'explanation' => 'The first step is to establish whether an interpreter is needed. Using a bilingual family member may not be appropriate due to confidentiality and accuracy concerns. Acting in the client\'s best interest and obtaining a key informant are important but come after determining the need for an interpreter.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use a bilingual family member to facilitate assessment/care', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Act in the client\'s best interest', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Obtain a key informant to navigate the patient\'s cultural cues', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Establish whether an interpreter is needed', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is defined as the death of a woman while pregnant, or within 42 days of termination of pregnancy, from any cause related to, or aggravated by, the pregnancy or its management, but not from accidental or incidental death?',
                'answer' => 'b',
                'explanation' => 'Maternal death is defined as the death of a woman while pregnant or within 42 days of termination of pregnancy, from any cause related to or aggravated by the pregnancy or its management, but not from accidental or incidental causes. Direct and indirect maternal deaths are subcategories of maternal death.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Direct maternal death', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Maternal death', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Indirect maternal death', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Maternal mortality rate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient who has fallen and injured his wrist carefully cradles it with the other hand. The patient is demonstrating which of the following responses to pain?',
                'answer' => 'c',
                'explanation' => 'Cradling the injured wrist is a behavioral response to pain—an observable action taken to protect the injured area and reduce pain. Physiologic responses are involuntary body reactions, affective responses are emotional, and involuntary responses are not under conscious control.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Physiologic', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Affective', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Behavioral', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Involuntary', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse would increase the comfort of the patient with appendicitis by:',
                'answer' => 'd',
                'explanation' => 'Flexing the right knee (or assuming a side-lying position with knees drawn up) reduces tension on the abdominal muscles and relieves pain in appendicitis. Turning onto the left side, sitting upright, or lying prone may increase pain.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Turning the patient onto his or her left side', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sitting the patient upright in a chair', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Having the patient lie prone', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Flexing the patient\'s right knee', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Captopril may be administered to a client with heart failure (HF) because it acts as a:',
                'answer' => 'a',
                'explanation' => 'Captopril is an ACE inhibitor that acts as a vasodilator, reducing afterload and preload, which decreases the workload on the heart and improves cardiac output in heart failure. It is not a vasopressor, potassium-sparing diuretic, or volume expander.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vasodilator', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Vasopressor', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Potassium-sparing diuretic', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Volume expander', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When planning care for the infant diagnosed with cleft lip and palate, which action would the nurse take in relation to the priority nursing diagnosis for this child?',
                'answer' => 'a',
                'explanation' => 'The priority nursing diagnosis for an infant with cleft lip and palate is often ineffective feeding patterns related to the anatomical defect. Burping the baby well throughout feedings helps prevent aspiration and reduces the risk of respiratory complications. Temporarily refraining from breastfeeding, using a false palate, and preventing crying are important but not the priority action related to feeding.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Burp the baby well throughout feedings', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Temporarily refrain from having the baby breastfeed', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Encourage mother to use a false palate covering when feeding the baby', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Prevent the baby from vigorously crying', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is the most important for the nurse to assess in a client with anxiety beginning treatment with lorazepam?',
                'answer' => 'd',
                'explanation' => 'Lorazepam is a benzodiazepine, and concurrent use of alcohol can lead to severe central nervous system depression, respiratory depression, and even death. Assessing alcohol use is critical before initiating treatment. Coping mechanisms, family support, and motivation are important but not as immediately critical as assessing for alcohol use.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use of coping mechanisms', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Family and social support', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Motivation for treatment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Use of alcohol', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When explaining the action of a hypertonic solution enema, the nurse incorporates which of the following as the basis for action?',
                'answer' => 'd',
                'explanation' => 'A hypertonic solution enema works by osmosis, drawing water from the interstitial spaces into the colon, which distends the bowel and stimulates defecation. It does not soften fecal contents, diffuse water out of the colon, or irritate the bowel mucosa.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Softening of fecal contents', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Diffusion of water out of colon', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Bowel mucosa irritation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Osmosis of water into colon', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of your clients with mania begins dancing in the ward. When she twisted her skirt in front of the male clients, it was obvious she had no underwear on. You, as a nurse, distract her and take her to her room to put on underwear. Which of the following best describes your action?',
                'answer' => 'b',
                'explanation' => 'The nurse\'s action is taken to protect the client\'s dignity and minimize her embarrassment. While avoiding embarrassment to others is a consideration, the primary goal is to preserve the client\'s dignity and self-esteem. Teaching about proper attire and keeping her from dancing are not the immediate goals.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Avoid embarrassing the male clients who are watching', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Minimize the client\'s embarrassment about her present behavior', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Teach her about proper attire and hygiene', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Keep her from dancing with other clients', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The physician has ordered an indwelling catheter inserted in a hospitalized male patient. The nurse is aware of which of the following considerations?',
                'answer' => 'b',
                'explanation' => 'The male urethra is longer and more curved than the female urethra, making it more vulnerable to injury during catheter insertion. Sterile technique is used for catheter insertion, not clean technique. The catheter is inserted further than 2–3 cm. A closed system reduces but does not eliminate the risk of urinary tract infection.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'In the hospital, a clean technique is used for catheter insertion', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The male urethra is more vulnerable to injury during insertion', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The catheter is inserted 2 to 3 cm into the meatus', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Since it uses a closed system, the risk for urinary tract infection is absent', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 28-year-old mother has a 4-week-old baby on exclusive breastfeeding. The mother is reactive to an HIV antibody test. The baby also tested for HIV status and the result is a positive antibody test, but DNA PCR is negative. Which of the following is the best classification of this neonate?',
                'answer' => 'c',
                'explanation' => 'A positive antibody test in a 4-week-old infant is expected if the mother is HIV-positive, as maternal antibodies cross the placenta. A negative DNA PCR indicates that the infant is unlikely to be infected with HIV. The infant is HIV-exposed but not infected. Repeat testing is recommended to confirm.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'HIV exposed', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'HIV status unknown', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'HIV infection unlikely', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'HIV infected', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The most common response of the stroke patient to the change in body image is:',
                'answer' => 'd',
                'explanation' => 'Depression is the most common emotional response to the changes in body image and function that follow a stroke. Denial, intellectualization, and disassociation may occur but are less common. Depression can interfere with rehabilitation and should be assessed and treated.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Denial', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Intellectualization', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Disassociation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Depression', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which Schistosoma species is known to cause urinary tract infection that leads to blood in the urine?',
                'answer' => 'd',
                'explanation' => 'Schistosoma haematobium is the species that causes urinary schistosomiasis, leading to hematuria (blood in the urine). S. japonicum, S. mansoni, and S. intercalatum primarily cause intestinal or hepatic schistosomiasis.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Schistosoma japonicum', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Schistosoma mansoni', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Schistosoma intercalatum', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Schistosoma haematobium', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A patient came to a health center with a complaint of chills and fever. The detail history showed that the patient had fever, headache and diarrhea in one week. On physical examination, there was enlargement of spleen. In addition, the blood film results were positive for hemoparasite. What is the most likely vector for disease transmission in the above case?',
                'answer' => 'B',
                'explanation' => 'The patient has fever, headache, diarrhea, splenomegaly, and positive blood film for hemoparasite, which are consistent with malaria. The vector for malaria transmission is the female Anopheles mosquito. Biomphalaria is a snail vector for schistosomiasis. Borrelia recurrentis is a spirochete that causes relapsing fever. Wuchereria bancrofti is transmitted by Culex mosquitoes and causes lymphatic filariasis.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Biomphalaria', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Female anopheles mosquito', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Borrelia recurrentis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Wuchereria bancrofti culex', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A newborn infant was brought to a clinic with complaints of swollen and red eye, pus discharging from both eyes and persistent crying of three days duration. The mother had multiple sexual partners. She also had hypertension, DM, and has been treated for malaria during pregnancy. A nurse admitted the newborn in neonatal ICU for further treatment. What is the most likely cause for the newborn problems?',
                'answer' => 'B',
                'explanation' => 'The newborn has swollen red eyes, pus discharge, and persistent crying, which are signs of neonatal conjunctivitis (ophthalmia neonatorum). The mother has multiple sexual partners, indicating a sexually transmitted disease (gonorrhea or chlamydia) as the most likely cause. Maternal malaria, hypertension, and diabetes mellitus are not associated with neonatal conjunctivitis.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Maternal malaria', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Maternal sexually transmitted disease', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Maternal hypertension disease', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Maternal diabetes mellitus', 'is_correct' => 0],
                ]
            ],
        ];

        foreach ($questions as $questionData) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $questionData['question_text'],
                'answer' => $questionData['answer'],
                'explanation' => $questionData['explanation'],
                'bloom_level' => $questionData['bloom_level'],
                'question_type' => 'mcq',
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($questionData['options'] as $option) {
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
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Nursing Exit Exam 2017 seeded successfully with ' . count($questions) . ' questions.');
    }
}

