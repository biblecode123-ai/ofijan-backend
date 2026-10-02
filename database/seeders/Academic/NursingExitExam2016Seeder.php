<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NursingExitExam2016Seeder extends Seeder
{
    public function run(): void
    {
        $examId = 10035;
        $deptId = DB::table('departments')->where('topic_name', 'Nursing')->value('id');
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (!$deptId) {
            $this->command->error('Nursing department not found.');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 239, 'code' => 'NURS-502', 'name' => 'Nursing Exit Exam 2016', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 239, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Nursing Exit Exam 2016 (NURS-502).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Nursing Exit Exam 2016',
            'description' => '2016 Ethiopian Nursing Exit Examination covering Maternal Health, Child Health, Mental Health, Professional Ethics, Research Methods, Nursing Management, and Community Health Nursing.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 239,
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
                'question_text' => 'Members of rural community in a district asked a nurse about how to keep the safety of our water for drinking. A nurse wanted to instruct the community about the most cost effective and reliable method of disinfecting water at household level. What is the most likely water treatment technique instructed by the nurse?',
                'answer' => 'C',
                'explanation' => 'Boiling is the most cost-effective and reliable method of disinfecting water at the household level. It kills bacteria, viruses, and parasites. Chlorination is effective but requires consistent supply of chemicals and correct dosing. Candle filters and cloth filtration do not reliably kill all pathogens. Boiling requires only fuel and a container, making it the most accessible and reliable method in rural settings.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Chlorination of water', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Home Candle Filters', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Boiling of water', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Cloth filtration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse has been attending a multi-gravid woman with first stage of labor in local health center. The woman was in the latent phase of labor and had persisted uterine contraction for 10 hour. The cervical dilatation remains less than 4cm and fetal heart beat was 140/min The nurse referred the mother to a hospital. What is the most likely explanation for referral of this patient?',
                'answer' => 'B',
                'explanation' => 'Prolonged latent phase of labor is defined as latent phase lasting more than 20 hours in nullipara or more than 14 hours in multipara. This woman has been in latent phase for 10 hours with cervical dilatation remaining less than 4 cm, indicating prolonged labor. Fetal heart rate is normal (140/min), ruling out fetal distress. PROM is not mentioned. Uterine rupture would present with severe abdominal pain, fetal distress, and maternal shock.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'PROM', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Prolonged labor', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Fetal distress', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Uterine rupture', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse who is working as a ward head in a hospital developed annual plan with hospital staff teams. However, they failed to achieve the plan because of inability of mobilizing the human and material resources from the hospital. What is the most likely management function that causes low achievement of this ward?',
                'answer' => 'D',
                'explanation' => 'Organizing is the management function that involves mobilizing and arranging resources (human, material, financial) to achieve the plan. The ward head failed to mobilize human and material resources, which is a failure of organizing. Planning involves setting objectives, directing involves leading and motivating staff, and controlling involves monitoring and evaluating performance.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Directing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Planning', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Controlling', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Organizing', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 31-year-old daily laborer chews khat everyday despite repeated conflict with his wife due to economic problem of his substance use habit. In the last two years, his working hours were only in the morning and he spends the whole afternoon using khat to feel free from stressing symptoms. What is the most likely diagnosis of this person?',
                'answer' => 'D',
                'explanation' => 'Stimulant use disorder is diagnosed when there is a pattern of continued use despite negative consequences (marital conflict, economic problems, reduced work hours), tolerance, withdrawal, and spending a great deal of time using the substance. The patient continues to use khat despite repeated conflicts and has reduced his working hours to use khat, which meets the criteria for stimulant use disorder. Withdrawal and intoxication are acute states, not chronic patterns.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Stimulant withdrawal', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Stimulant intoxication', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Unspecified stimulant related disorder', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Stimulant use disorder', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A postpartum woman from a rural area was admitted to gynecologic ward with a diagnosis of vesico-vaginal fistula. A nursing diagnosis was made as "Disturbed body image related to foul smelling odor as manifested by woman\'s verbalization". What is the priority nursing intervention for the woman?',
                'answer' => 'D',
                'explanation' => 'The priority nursing intervention for disturbed body image is to teach the woman about positive self-talk. This helps her reframe negative thoughts about her body and reduces the psychological impact of the fistula. While self-care activities are important, the core issue is body image disturbance, which requires psychosocial intervention. Economic empowerment and diet are not directly related to body image.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Empower the woman with economical status', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Encourage the woman to take balance diet', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Provide information on self-care activities', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Teach the woman about positive self-talk', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 54-year-old man was believed to be in good health when admitted for an elective surgery. Few hours after surgery, the nurse noted a sharp increase in his pulse rate and brief intense grand mal convulsion. His wife reported that he has 10 year history of excessive alcohol drinking. What is the priority nursing action for this patient?',
                'answer' => 'A',
                'explanation' => 'The patient is presenting with signs of alcohol withdrawal (tachycardia, grand mal convulsion) after surgery. This is a medical emergency. The priority nursing action is to consult the physician immediately for appropriate management, which may include benzodiazepines and thiamine. Recording, following closely, and handover are important but secondary to immediate physician consultation.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Consult the physician immediately', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Record findings in recording book', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Follow the patient closely', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Handover the patient properly to a nurse in next turn', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse who works in scabies prevalent community wants to design a different means to prevent the disease in the community in collaboration with stakeholders. What is the most appropriate prevention strategy to be used by the nurse?',
                'answer' => 'C',
                'explanation' => 'Scabies is a skin infestation caused by Sarcoptes scabiei, transmitted through direct skin-to-skin contact and sharing of clothing/bedding. The most appropriate prevention strategy is provision of adequate water for personal hygiene, which enables regular bathing and washing of clothing and bedding. Avoiding contaminated water, draining water, and avoiding swimming are irrelevant to scabies prevention.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Avoidance drinking of contaminated water', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Discharging the accumulated water from the area', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Provision of adequate water for personal hygiene', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Prevention swimming and crossing in the infected water', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse is giving neonatal care for a baby immediately after delivery. The baby has severe chest indrawing, difficulty of breathing, cyanosed extremities and was unable to suck breast. On examination, the baby has normal grasping and moro reflex. What is the most priority nursing intervention for the baby?',
                'answer' => 'B',
                'explanation' => 'The baby has severe chest indrawing, difficulty breathing, and cyanosed extremities, indicating respiratory distress. The priority nursing intervention is to clear the airways first (ABC approach). Without a patent airway, oxygen delivery and other interventions will not be effective. Radiant warmer, breast feeding, and oxygen are important but secondary to airway clearance.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Put the baby in radiant warmer', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Clear airways', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Encourage breast feeding', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Give oxygen to the baby', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The morning shift nurse had left a ward earlier by giving and recording the 8 O\'clock medication. The afternoon nurse checked the patient\'s card and found the medication was administered earlier than the schedule. The nurse become angry and wants to share the issue to the head nurse. What is the most appropriate reason to accuse the morning shift nurse?',
                'answer' => 'A',
                'explanation' => 'Breach of duty occurs when a healthcare professional fails to perform their duties according to the accepted standard of care. Administering medication earlier than the scheduled time is a breach of duty. Omission of care refers to failing to do something that should have been done. Commission of care refers to doing something incorrectly. Negligence requires harm to the patient, which is not mentioned here.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Breach of duty', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Omission of care', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Commission of care', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Negligence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 68-year-old woman has come to a nurse with a manifestation of chills, rigor, fever, head ache, diarrhea, hallucinations, abdominal pain, and ache. The nurse suspected that the patient is with malaria. After observing repeated cases, the nurse wanted to design disease prevention strategy that can apply in the community. What is the most likely strategy to prevent the disease in this scenario?',
                'answer' => 'C',
                'explanation' => 'Malaria is transmitted by female Anopheles mosquitoes, which breed in stagnant water. The most appropriate primary prevention strategy is to drain accumulated water from the area to eliminate mosquito breeding sites. Isolation and treatment are tertiary prevention. Avoiding contaminated water is irrelevant to malaria prevention.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Isolation of an individual who develop the disease', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Avoid drinking of contaminated water', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Discharging the accumulated water from the area', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Treatment of an individual who develop the disease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A neonate, who was diagnosed with neonatal sepsis, was admitted in a hospital. The nurse in charge examined the baby and the findings showed central cyanosis, chest in drawing, tachycardia and tachypnea. What is the most likely nursing diagnosis of this case?',
                'answer' => 'C',
                'explanation' => 'Ineffective breathing pattern is characterized by central cyanosis, chest indrawing, tachycardia, and tachypnea. These signs indicate inadequate oxygenation and ventilation. Ineffective airway clearance would involve excessive secretions or obstruction. Ineffective tissue perfusion would involve signs of poor perfusion (cool extremities, delayed capillary refill). High risk for hypoventilation is a risk diagnosis, not an actual problem.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'High risk for hypoventilation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ineffective airway clearance', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ineffective breathing pattern', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Ineffective tissue perfusion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse wants to test whether the mean age of adults who visited the youth friendly service is not different from 25 years. The nurse took sample of 196 adult patients from population. The mean age of sampled adults was 20 years and the given population standard deviation was six years. What is the most appropriate statistical test used for the given hypothesis?',
                'answer' => 'A',
                'explanation' => 'The Z-test is used when the population standard deviation is known and the sample size is large (n > 30). Here, population SD = 6 years and n = 196. Chi-square test is for categorical data. Student t-test is used when population SD is unknown. Paired t-test is for paired/matched data.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Standard normal Z-test', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Chi-square test', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Student t-test', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Paired t-test', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A breast feeding mother came to postnatal clinic with the complaints of left side breast swelling and unable to feed her baby. On physical examination, the nurse identified that she has irregular mass and breast tenderness on her both breasts. What is the most likely nursing diagnosis for this client?',
                'answer' => 'C',
                'explanation' => 'The mother has breast swelling, irregular mass, and tenderness, which are signs of mastitis (inflammation of the breast often due to infection). The most likely nursing diagnosis is Risk for infection. Imbalanced body temperature, impaired skin integrity, and risk for injury are not the primary concerns in mastitis.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Risk for imbalanced body temperature', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Risk for impaired skin integrity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Risk for infection', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Risk for injury', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old Gravid II Para I pregnant woman came to ANC clinic with complaints of headache, dyspnea, and fatigue for three days. Her pulse rate was 78/min, Blood pressure was 100/60 mmHg and fetal heart rate was 140/min. On physical examination, she had pale conjunctiva and 32 weeks gestational age pregnancy. Her hemoglobin concentration was 10g/dl. What is the most likely indicative characteristic for the woman\'s problem?',
                'answer' => 'B',
                'explanation' => 'Pale conjunctiva is the most specific and reliable clinical sign of anemia. While headache, dyspnea, and fatigue are symptoms of anemia, pale conjunctiva is an objective indicator. The Hgb of 10 g/dL is below normal for pregnancy (≥ 11 g/dL), confirming anemia. However, among the options, pale conjunctiva is the most indicative characteristic.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Headache', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Pale conjunctiva', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Dyspnea', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Hgb 10 g/dl', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A two-day-old male neonate was admitted to NICU for thermal care. On physical examination, the newborn has pink palms and soles, and yellow discoloration in the face and eyes. Based on IMNCI classification, what is the most likely diagnosis of the neonate?',
                'answer' => 'B',
                'explanation' => 'According to IMNCI classification, jaundice is classified as severe if it involves the palms and soles (yellow palms and soles) or appears within 24 hours of birth. Uncomplicated jaundice involves yellow discoloration of the face and eyes but not the palms and soles. This neonate has pink palms and soles with yellow discoloration of face and eyes, indicating uncomplicated jaundice.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Severe jaundice', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Uncomplicated jaundice', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'No jaundice', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Jaundice', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse working in an ICU always enters earlier to assess the order and revises cares for all patients. One day, the nurse gets wrong order and doubtful medication for her critically ill patient. Then, the nurse immediately consults the doctor who ordered the medication before she carries out the medication. What is the most likely reason that the nurse wants to consult the doctor?',
                'answer' => 'A',
                'explanation' => 'The nurse\'s primary reason for consulting the doctor is to prevent malpractice and safeguard the patient from harm. This is a professional and ethical obligation. While fear of accountability, unfamiliarity with procedures, and lack of confidence could be factors, the primary reason is patient safety.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To prevent mal practices that risk the patients and to safeguard them', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Fears not to take accountability for any bad consequence', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Since he is newly assigned, he is not clear with ICU procedures', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Lacks confidence to work independently as professional nurse', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse working in an adult emergency OPD observed six individuals who developed hepatitis A disease. The Incubation periods for each affected person were 29, 31, 24, 29, 30 and 25 days. Calculate the mode of hepatitis A incubation period in this scenario?',
                'answer' => 'D',
                'explanation' => 'The mode is the most frequently occurring value in a dataset. In the given data (29, 31, 24, 29, 30, 25), the value 29 appears twice, while all other values appear once. Therefore, the mode is 29.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '28', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '27', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '31', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '29', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A woman was delivering her baby at the 34th week of gestation. Immediately after birth, the baby became lethargic, does not cry, and has weak Moro reflex. What is the most likely diagnosis for this condition?',
                'answer' => 'A',
                'explanation' => 'Birth asphyxia is characterized by lethargy, weak cry, and weak Moro reflex in a newborn, especially in preterm delivery. Hypothermia would present with cold skin and low body temperature. Hypoxemia refers to low oxygen in blood, and hypoxia refers to low oxygen in tissues, which are mechanisms rather than diagnoses. Asphyxia is the clinical diagnosis.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Asphyxia', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Hypothermia', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Hypoxemia', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Hypoxia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A newly graduated female nurse planned to start professional services and applied to a private hospital. The human resource of the hospital asked her to bring the evidence that indicates legal permit that the government agency grants her to practice as a BSc nurse. What is the most likely requirement the nurse must fulfill?',
                'answer' => 'A',
                'explanation' => 'A license is the legal permit granted by a government agency that allows a healthcare professional to practice. Certification is a voluntary credential. Accreditation applies to institutions. Registration is the process of entering one\'s name in an official register, but the legal permit to practice is the license.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'License evidence', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Certification evidence', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Accreditation evidence', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Registration evidence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A primigravida pregnant woman was admitted to a gynecology ward with hyperemesis gravidarum. During admission, her blood pressure was 80/50 mmHg and Pulse rate was 100/min. She had dry mouth and poor concentration. Laboratory investigation results show urine ketone 3+, urine proteins 2+ and her HCT is 35 percent. She has been managed with two bags of ringer lactate with two vials of 40 percent dextrose. What is the most appropriate sign that indicates her improvement?',
                'answer' => 'A',
                'explanation' => 'Ketone-free urine indicates that the patient\'s dehydration and starvation ketosis have resolved, which is the most reliable sign of improvement in hyperemesis gravidarum. Protein-free urine and increased blood glucose are not primary indicators. Increased hematocrit would indicate worsening dehydration.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ketone free urine', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Protein free urine', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Increase blood glucose', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Increased hematocrit level', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An eleven-year-old child was brought to a clinic due to restlessness while playing and he does not follow instructions in class. He cannot read, listen and solve simple mathematics questions. He also losses learning materials, leaves class, runs, and climbs tree frequently. What is the most likely type of childhood behavioral disorders in this case?',
                'answer' => 'C',
                'explanation' => 'Attention deficit hyperactive disorder (ADHD) is characterized by inattention (cannot follow instructions, loses learning materials, cannot solve simple questions), hyperactivity (runs, climbs trees frequently, leaves class), and impulsivity (restlessness). Mental retardation would show global developmental delay. Down syndrome has characteristic physical features. Childhood schizophrenia would present with hallucinations, delusions, and disorganized speech.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Mental retardation disorder', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Down\'s syndrome', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Attention deficit hyperactive disorder', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Childhood schizophrenia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A postnatal woman with cesarean section wound developed vomiting and bleeding in the recovery unit. Her blood pressure was 90/50 mmHg, temperature was 36 degree centigrade, pulse rate was 120/min, and urine output was 500ml/24 hour. Her hematocrit level was 38 percent (normal range 33-42 percent). Which parameter indicates maternal wellbeing after four hour?',
                'answer' => 'B',
                'explanation' => 'Stable vital signs indicate maternal wellbeing after a hemorrhagic event. The patient initially had tachycardia (pulse 120) and hypotension (BP 90/50), which are signs of hypovolemic shock. After four hours of resuscitation, stable vital signs would indicate improvement. Urine output of 20 ml/hr is below the minimum acceptable (30 ml/hr). "Pink congestive" is a non-standard term (likely means pink conjunctiva). Initiation of breastfeeding is important but not the primary indicator of maternal wellbeing.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Urine output of 20ml/hour', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Stable Vital sign', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Pink congestive', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Initiation of breast feeding', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A mother is on anticonvulsant therapy with magnesium sulfate for severe pre-eclampsia. During the course her Pulse rate was 62/min, Diastolic blood pressure was 100 mmHg, respiratory rate was 15/min, and urine output was 20 ml per hour over preceding four hours. On physical examination, her patellar reflex is absent. Which management is the most appropriate for this case?',
                'answer' => 'B',
                'explanation' => 'Absent patellar reflex with oliguria (urine output 20 ml/hr) indicates magnesium sulfate toxicity. The antidote for magnesium toxicity is calcium gluconate, which should be administered immediately. Changing to diazepam is not appropriate for pre-eclampsia. Resuscitation is not the first step. Continuing magnesium sulfate would worsen toxicity.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Change the drug to diazepam', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Providing calcium gluconate', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Resuscitating the mother', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Continue administering magnesium sulfate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse observed medication administration error made by his friend working in medical ward. Due to this, the patient developed minor complication and treated. What is the first thing the nurse must do?',
                'answer' => 'C',
                'explanation' => 'The first thing the nurse must do is report the medication error to the nurse director (supervisor). This ensures proper documentation, investigation, and corrective action. Secretly following and supervising does not address the error. Confronting the friend directly may not be appropriate. Reporting to the legal judiciary body is premature unless the error is serious and intentional.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Follow secretly and supervise', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Confront his friend', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Report to the nurse director', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Report to the legal judiciary body', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 16-year-old boy with brief psychotic disorder came to a clinic with contractions of muscles that result in abnormal movement, tongue protrusion and difficulty of breathing. Symptoms developed after taking two doses of prescribed haloperidol 5 mg orally. What is the best initial treatment for this boy?',
                'answer' => 'C',
                'explanation' => 'The boy is experiencing acute dystonia, an extrapyramidal side effect of haloperidol. The best initial treatment is to discontinue the causative drug and refer for immediate management (which may include anticholinergics like benztropine or antihistamines like diphenhydramine). Diazepam is not the treatment for acute dystonia. Switching or reducing the dose is not the immediate priority.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Switch to another antipsychotic', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Reduce dose of antipsychotic', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Discontinue the drug and refer', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Give 10 mg diazepam intravenously', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse works in district X at which an enlarged thyroid gland, speech defects and deafness are common among children living in the district. What is the most likely cause of the problem in this scenario?',
                'answer' => 'C',
                'explanation' => 'Enlarged thyroid gland (goiter), speech defects, and deafness are classic signs of iodine deficiency disorders (IDD). Iodine is essential for thyroid hormone synthesis, which is critical for brain development, hearing, and speech. Folic acid deficiency causes neural tube defects. Iron deficiency causes anemia. Vitamin A deficiency causes night blindness and xerophthalmia.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Folic acid deficiency', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Iron deficiency', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Iodine deficiency', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Vitamin A deficiency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Gender office of the city administration organizes a workshop on improving gender equality. Based on the invitation, the CEO of the general hospital made a speech at the event representing the hospital. What is the most likely managerial role played by the CEO?',
                'answer' => 'C',
                'explanation' => 'The figurehead role involves representing the organization at ceremonial and social events, such as making a speech at a workshop. The liaison role involves networking with external stakeholders. The influencer role involves motivating and persuading others. The monitor role involves seeking and receiving information.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Liaison', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Influencer', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Figurehead', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Monitor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a district only 5 percent of households have latrine and intestinal parasite was the top ten diseases in the catchment. Zonal health administration initiated a project to increase household latrine coverage by 20 percent each year. The project provides essential materials for latrine construction. But a year later, the project assessment indicated that less than half of the target has been reached. What is the most likely reason for failure of the project?',
                'answer' => 'D',
                'explanation' => 'Despite the availability of materials, the project failed to reach its target. This suggests low community acceptability or uptake of the intervention. The community may not have been involved in planning or may not have seen the need for latrines. Availability of resources was not the issue. Complexity of the problem and interest of authorities are less likely explanations given the project was initiated and supported.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Availability of resource', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Complexity of the problem', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Interest and support of the authorities', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Low community acceptability', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 42-year-old male patient was going to have amputation due to gangrene. If he is amputated, he will lose his properties which will be transferred to his brother according to cultural practices in the area. If the procedure is not done, the patient will die. The nurse in charge convinced the patient about the procedure. What principle is most likely applied in the case?',
                'answer' => 'D',
                'explanation' => 'Paternalism is the principle of overriding a patient\'s autonomy for their own benefit. The nurse convinced the patient to undergo amputation, which the patient initially refused due to cultural beliefs about property loss. The nurse acted in the patient\'s best medical interest. Veracity is truth-telling. Proportionality is balancing benefits and burdens. Compassion is empathy and care.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Veracity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Proportionality', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Compassion', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Paternalism', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A mother brought her three-year-old child to an emergency clinic. The child was comatose and apneic on arrival. Also, no sign of palpable chest for ten seconds as well as dilated pupils, and absence of respiratory movements which are the typical findings. What is the most likely initial nursing intervention for the above case?',
                'answer' => 'D',
                'explanation' => 'The child is in cardiopulmonary arrest (comatose, apneic, no palpable chest, dilated pupils, no respiratory movements). The initial nursing intervention is CPR, which includes mechanical ventilation and chest compressions. Gastric lavage and NG tube feeding are contraindicated in arrest. Middle chest thrust is for choking, not arrest.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Chest compression and gastric lavage', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'NG tube feeding and chest compression', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Middle chest thrust and gastric lavage', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mechanical ventilation and chest compression', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A postpartum mother visited a hospital after three hours of home delivery with a complaint of bleeding for three hours. On arrival, she has slight vaginal bleeding, pale conjunctiva, and cold clammy skin. The uterus is soft and spongy on palpation. Her blood pressure was 90/60 mmHg, pulse rate was 82/min and temperature was 37.3 degree centigrade. What is the priority nursing intervention for this mother?',
                'answer' => 'B',
                'explanation' => 'The uterus is soft and spongy, indicating uterine atony, which is the most common cause of postpartum hemorrhage. The priority nursing intervention is to massage the uterus to stimulate contraction. While oxytocin and IV fluids are important, uterine massage is the immediate first step. Uterine tamponade is used for refractory hemorrhage.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Apply uterine tamponade', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Massage the uterus', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Give ocytocine IM', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Start IV fluid', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 24-year-old Gravida II Para I woman came to labor ward with complaints of back pain and gash of fluid for four hours. On physical examination, the nurse identified cervical dilation four cm for 14 hours duration, station three, uterine contraction three/10min lasting for 18 second and ruptured membrane. What is the most likely sign that indicates prolonged labor for this client?',
                'answer' => 'C',
                'explanation' => 'Prolonged latent phase is defined as cervical dilation of less than 4 cm for more than 14 hours in multipara. This woman has cervical dilation of 4 cm for 14 hours, indicating prolonged labor. Station, membrane status, and uterine contraction are important but not the defining sign of prolonged labor in this case.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Station', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Status of membrane', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cervical dilation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Uterine contraction', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 34th week pregnant woman was admitted to a maternity ward with hyperemesis gravidarum. At the time of admission, her blood pressure was 90/50 mmHg, Pulse rate was 100/min and she was vomiting frequently. She had dry mouth and poor concentration. Her lab investigation results show that 3+ ketone in urine, 2+ proteins and her HCT is 35 percent. What is the most appropriate management for this woman?',
                'answer' => 'B',
                'explanation' => 'The woman has hyperemesis gravidarum with dehydration (dry mouth, poor concentration, ketonuria, tachycardia, hypotension). The most appropriate management is IV fluid replacement with Ringer\'s Lactate and dextrose to correct dehydration and ketosis. Termination of pregnancy is not indicated at 34 weeks. NG tube feeding and NPO are not the first-line management.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Terminate the pregnancy', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Start RL with 40 percent dextrose', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Start NG tube feeding', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Put the woman on NPO', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A woman came to a clinic with her husband with complaint of inability to conceive for one year after unprotected intercourse. They couples are highly concerned about conception and their health status. The Laboratory investigation results show normal semen analysis and hormonal section. Unexplained infertility is diagnosed for the couple. What is the priority nursing intervention for this couple?',
                'answer' => 'B',
                'explanation' => 'The couple has unexplained infertility and is highly concerned. The priority nursing intervention is to reassure the couple and provide psychological support. Suggesting alternative sources of childbearing is premature. Providing medication is not indicated for unexplained infertility. Advising to reduce alcohol consumption is not relevant as the cause is unexplained.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Suggest alternative sources of childbearing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Reassure the couple for psychological upset', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Provide medication to resume fertility', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Advise to reduce alcohol consumption', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse working in ART clinic of a hospital wants to summarize CD4 T cell counts for 13 HIV positive patients who were treated with highly active antiretroviral therapy (HAART) for the last six months. Their CD4 T cell counts for the 13 subjects were 230, 205, 313, 207, 227, 245, 173, 58, 103, 181, 105, 301, and 169. What is the mean CD4 T cell count of HIV positive patients?',
                'answer' => 'B',
                'explanation' => 'Sum = 230 + 205 + 313 + 207 + 227 + 245 + 173 + 58 + 103 + 181 + 105 + 301 + 169 = 2517. Mean = 2517 / 13 = 193.6.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '193.0', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '193.6', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '205.0', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '206.1', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 30-year-old pregnant woman has come to an ANC clinic with complaints of headache, abdominal pain, vomiting and difficulty of breathing during sleeping for two weeks duration. Her blood pressure is 100/70 mmHg, Pulse rate is 80/min and fetal heartbeat is 140/min. On physical examination, she has markedly enlarged abdomen and gestational age of 34 weeks. The nurse has suspected that the woman is at greater risk for amniotic fluid disorder. Which is the most pertinent characteristic that indicates the disorder?',
                'answer' => 'C',
                'explanation' => 'Markedly enlarged abdomen (larger than expected for gestational age) is the most pertinent characteristic of polyhydramnios (excess amniotic fluid). Difficulty of breathing, vomiting, and abdominal pain are symptoms of polyhydramnios but are less specific. The enlarged abdomen is the most direct indicator of excess amniotic fluid.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Difficulty of breathing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Vomiting', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Enlarged abdomen', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Abdominal pain', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A two-month-old infant was brought to a hospital with a complaint of cough of two days duration. The infant is alert and can feed breast milk. The infant respiration is 50/min, pulse rate is 110/min and temperature is 38 degree centigrade. The nurse wants to classify this illness based on IMNCI protocol. What is the most likely diagnosis of the child?',
                'answer' => 'D',
                'explanation' => 'According to IMNCI, a child with cough and fast breathing (respiratory rate ≥ 50/min for 2-12 months) is classified as pneumonia. Severe pneumonia would include chest indrawing, stridor, or inability to feed. Very severe pneumonia would include cyanosis or inability to drink. Cough/cold would have no fast breathing. The infant has fast breathing (50/min) and is alert and feeding, indicating pneumonia.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Severe pneumonia', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cough/Cold', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Very severe pneumonia', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Pneumonia', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 32-year-old soldier saw terrorist attack on television and starts to experience feelings of panic. The panic disappeared within a few hours; however, for the next few nights, he had nightmares with frequent thoughts about dying. Before 10 years, he survived ambush which killed three of his close friends in front of him. What is the most likely diagnosis for the above case?',
                'answer' => 'B',
                'explanation' => 'The patient has a history of trauma (ambush 10 years ago), and now after seeing a terrorist attack on TV, he experiences panic, nightmares, and thoughts about dying. The symptoms have persisted for more than 1 month (implied by "next few nights" and chronic course). PTSD is characterized by re-experiencing (nightmares), avoidance, negative cognitions, and hyperarousal lasting more than 1 month. Acute stress disorder lasts 3 days to 1 month. Adjustment disorder is a reaction to a stressor but does not include re-experiencing symptoms.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Adjustment disorder', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Post traumatic stress disorder', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Complicated grief', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Acute stress disorder', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse is preparing a care plan for a 45-year-old newly admitted patient who was relatively healthy one day ago. On assessment, the patient looks confused, disoriented, and irritable and could not recognize where he is. He frequently pulls out the infusion set. What is the priority nursing intervention for this patient?',
                'answer' => 'B',
                'explanation' => 'The patient is presenting with acute confusion and disorientation (delirium). The priority nursing intervention is to assist his orientation by providing frequent reorientation to person, place, and time. Restraining the patient is a last resort and can worsen agitation. Assisting memory and controlling behavior are not the priority.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Restrain the patient', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Assist his orientation', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Assist his memory', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Control his behavior', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A female nurse attending hospital reform training introduces herself as she is serving with skill and knowledge expected for the specific position she is assigned to. What is the most likely managerial level of a nurse expressed in this case?',
                'answer' => 'C',
                'explanation' => 'First-level managers are those directly involved in supervising staff and providing direct care, such as charge nurses and team leaders. The nurse describes herself as serving with the skill and knowledge expected for her specific position, indicating she is a first-line manager. Top-level managers are executives, middle-level managers are department heads.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Top level', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Second level', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'First level', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Middle level', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 44-year-old man, who has a history of excessive alcohol drinking for five years, came with persistent depressed mood and marked loss of interest. He stopped drinking before two days. The nurse diagnosed the case as he has alcohol induced depressive disorder. What is the most important criterion to support this diagnosis?',
                'answer' => 'A',
                'explanation' => 'The most important criterion for substance-induced depressive disorder is that the symptoms develop during or shortly after substance use or withdrawal. The patient stopped drinking two days ago and developed depressive symptoms, which supports the diagnosis. Persistent depressed mood and clinically significant distress are symptoms of depression but not specific to substance-induced disorder. History of drinking is a risk factor but not a diagnostic criterion.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Symptoms developed during substance withdrawal', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Persistent depressed mood', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Clinically significant distress', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Drinking excessive alcohol for five years', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old man came to a hospital and reported auditory hallucination of one day duration. The onset is reported to be two hours after drinking five bottles of beer. He has no previous history of mental illness and no insight of what happened to him. What is the most likely diagnosis for this case?',
                'answer' => 'D',
                'explanation' => 'The patient developed auditory hallucinations two hours after drinking alcohol, with no previous history of mental illness. This is consistent with alcohol-induced psychotic disorder. Brief psychotic disorder lasts more than 1 day but less than 1 month and is not substance-induced. Schizophreniform disorder lasts 1-6 months. Alcohol withdrawal syndrome typically occurs after cessation of prolonged heavy drinking.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Brief psychotic disorder', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Schizophreniform disorder', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Alcohol withdrawal syndrome', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Alcohol induced psychotic disorder', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 32-year-old male patient came to the health center for voluntary counseling and testing. The nurse in charge nods his head while the patient is talking. However, the patient was not telling the details about his past experience. What question most likely encourages open discussion to get full information?',
                'answer' => 'D',
                'explanation' => '"How have been things going?" is an open-ended question that encourages the patient to share information without pressure or direction. "What do you want to talk about?" is open but may not focus on the topic. "Can we discuss about your partners and friends?" is directive. "How many partners do you have?" is a closed-ended question that may be perceived as judgmental.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'What do you want to talk about?', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Can we discuss about your partners and friends?', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'How many partners do you have?', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'How have been things going?', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A Zonal health administration inspection team visits woreda health offices every quarter. One of a leader from a woreda explains his experience of leadership for the participants as he involves staffs in the decisions, shares responsibilities and creates chances for staffs to be innovative. What leadership style is most likely used by the woreda administrator?',
                'answer' => 'D',
                'explanation' => 'Democratic leadership involves staff in decision-making, shares responsibilities, and encourages innovation. Transformational leadership inspires and motivates staff to achieve a shared vision. Authoritarian leadership makes decisions without staff input. Laissez-faire leadership provides little guidance and leaves staff to make their own decisions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Transformational', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Authoritarian', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Laissez faire', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Democratic', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 70-year-old patient came to an adult OPD with complaints of loss of body weight, fatigue and unable to remember things. On history taking, the nurse found that he routinely forgets taking meal and name of things. On physical examination, he became underweight. What is the most likely intervention for this patient?',
                'answer' => 'C',
                'explanation' => 'The patient has memory loss, weight loss, and fatigue, likely due to dementia or cognitive impairment. The most likely intervention is to provide psychological and food services to address both his nutritional needs and cognitive/emotional support. Exercise, recreational programs, and hearing aids are important but secondary to addressing his basic needs.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Participate in exercise and fitness programs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Engage in recreational and educational program', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Provide psychological and food services', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Facilitate hearing aid and hearing-aid usage', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman came to a hospital at her 36th gestation with complaint of headache, anxiety, paler palm and weakness. Laboratory investigation indicates that her hemoglobin level was 10 g/dL (Normal Hgb for late pregnancy = 11.0-13.8 g/dl) and she was diagnosed with anemia. What patient\'s outcome criterion is the most important to prioritize nursing diagnosis?',
                'answer' => 'D',
                'explanation' => 'The most important patient outcome criterion for anemia in pregnancy is relief of symptoms, particularly headache, which indicates improved oxygenation to the brain. While improving Hgb is the ultimate goal, the target for pregnancy is ≥ 11 g/dL, not 13 g/dL. Free from anxiety and subside from pale discoloration are secondary outcomes. Free from headache is the most immediate and patient-centered outcome.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Free from anxiety', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Having Hgb greater than 13 g/dL', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Subside from pale discoloration', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Free from headache', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A pregnant woman at GA of 14-week was admitted to a hospital for severe and persistent nausea and vomiting. Physical examination shows that she had dry lip and mucous membrane, is acutely sick looking and warm to touch. Laboratory results show ketone +4 and urine output of 300ml in 24 hours. What is the most appropriate plan of action for this mother?',
                'answer' => 'C',
                'explanation' => 'The woman has severe dehydration (dry lips, mucous membranes, ketone +4, oliguria) due to hyperemesis gravidarum. The most appropriate plan of action is to administer IV fluids to correct dehydration and electrolyte imbalance. Anti-emetics are important but secondary to fluid resuscitation. Total parenteral nutrition is not the first-line. Oral food is contraindicated in severe vomiting.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Administer anti-emetics immediately', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Providing total parenteral nutrition', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Administering fluid for the mother', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Advise the mother to take oral food', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A woman, who has been using IUCD for six months, came to a clinic with complaints of lower abdominal pain and pain during sexual intercourse. On vaginal examination, uterine and cervical tenderness were identified. What is the priority nursing diagnosis for this woman?',
                'answer' => 'A',
                'explanation' => 'The woman has lower abdominal pain, dyspareunia, and uterine/cervical tenderness, which are signs of pelvic inflammatory disease (PID), a common complication of IUCD. The priority nursing diagnosis is Risk for infection. Risk for trauma, injury, and bleeding are not the primary concerns in this case.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Risk for infection', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Risk for trauma', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Risk for injury', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Risk for bleeding', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse works as surveillance team member of a national COVID-19 prevention and control. The team detected COVID-19 case on each day and reported immediately to the ministry of health. What is the most likely good feature of the surveillance done by the team?',
                'answer' => 'C',
                'explanation' => 'The team detected cases daily and reported immediately to the ministry of health, demonstrating timely reporting, which is a key feature of effective surveillance. Strong laboratory services and comprehensive action are important but not the specific feature described. Combined passive surveillance is a type of surveillance, not a good feature.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The team had strong laboratory services for accurate diagnosis', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The team had comprehensive action', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The team had timely reporting of cases', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The team used combined passive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A five-year-old child was brought to a clinic with fever, cough, red eye, runny nose and general macula-papular skin rash. The child was admitted to pediatric ward and immediately switched to nasal oxygen. And vitamin "A" 200,000 IU was provided on admission. What is the most likely complication in this case?',
                'answer' => 'D',
                'explanation' => 'The child has measles (fever, cough, red eye, runny nose, maculopapular rash) and was admitted with nasal oxygen and given vitamin A. The most likely complication requiring oxygen is pneumonia, which is a common complication of measles. Seizure, croup, cerebral palsy, and diarrhea are possible complications but pneumonia is the most common and severe.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Seizure shock', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Croup', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cerebral palsy Diarrhoea', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Pneumonia', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A three-year-old child with complaints of change in social interaction and repetitive behavior was brought to a hospital. On assessment, the child loves to play alone, used multiple nonverbal behaviors, plays with the same toys and did not speak words appropriately. What is the most likely diagnosis of this child?',
                'answer' => 'B',
                'explanation' => 'Autism spectrum disorder is characterized by deficits in social interaction (plays alone, nonverbal behaviors), repetitive behaviors (plays with same toys), and communication deficits (does not speak words appropriately). Childhood depression would present with sadness and loss of interest. Down syndrome has characteristic physical features. ADHD involves inattention and hyperactivity but not social withdrawal and repetitive behaviors.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Childhood depression disorder', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Autism spectrum disorders', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Down syndrome', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Attention deficit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A six-year-old male child with bed wetting problem came with his mother. The child had no problem in the day time but has history of bed wetting four to five times in the morning per week. He did not have history of dysuria, urinary frequency and increased thrust. What is the most appropriate nursing intervention for this child?',
                'answer' => 'D',
                'explanation' => 'The child has nocturnal enuresis (bed wetting) without daytime symptoms or urinary tract infection. The most appropriate nursing intervention is reassurance, bladder training, and behavioral counseling. Using diapers, restricting fluids, and scolding are not appropriate and may cause psychological harm.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Encourage the family to use diaper until the child stops by himself', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Decrease the amount of fluid consumed during the day', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Advice the mother to scold the child not to repeat', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Provide reassurance, bladder training, and behavioral counseling', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A two-year-old baby was admitted to pediatric ward with a diagnosis of septic arthritis. The nurse planned for an intervention that would enhance wound healing. What is the priority intervention the nurse should give?',
                'answer' => 'B',
                'explanation' => 'Septic arthritis is an infection of the joint that requires systemic antibiotic therapy as the priority intervention to eradicate the infection. High protein diet supports healing but is not the priority. Intra-articular antibiotics and debridement are used in refractory cases but systemic antibiotics are the first-line.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Administer high protein diet', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Administer systemic antibiotic', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Instill antibiotics to the affected joint', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Debride of infected wound', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 25-year-old woman came to a hospital with a complaint of distressing dream of an attempted rape for the last six months. She had difficulty in falling and staying asleep, unable to have love feeling, irritable and outburst to tear. The nurse is considering a diagnosis of post-traumatic stress disorder. What criterion is necessarily lacking to support the diagnosis?',
                'answer' => 'C',
                'explanation' => 'The patient has symptoms of PTSD (distressing dreams, sleep disturbance, emotional numbing, irritability) but the history does not mention direct exposure to or witnessing of a traumatic event. The DSM-5 requires exposure to actual or threatened death, serious injury, or sexual violence as a criterion for PTSD. Without this criterion, the diagnosis cannot be made.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Efforts to avoid activities, places, or people that remind the trauma', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Recurrent experiences of feeling detached from self', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Direct exposure to traumatic event or witnessing as it occurred to others', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Recurrent experiences of unreality of surroundings', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a health center, conflict arisen between OPD case team staffs on the issue of managing patients with COVID-19 infection. However, a head of the health center wants to resolve the conflict by considering assertiveness and cooperation between parties. What is the most likely conflict resolution strategy used by the head?',
                'answer' => 'B',
                'explanation' => 'Collaboration involves high assertiveness and high cooperation, where both parties work together to find a mutually beneficial solution. Accommodation is low assertiveness and high cooperation. Competition is high assertiveness and low cooperation. Avoidance is low assertiveness and low cooperation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Accommodation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Collaboration', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Competition', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Avoidance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A two-year-old male child came to a hospital due to cough, fever, frequent vomiting, and uncontrolled jerky movement once at home. With physical examination, the child was irritable and has body temperature of 36.5 degree centigrade and was able to drink. What most likely danger sign does the nurse identify for this case?',
                'answer' => 'C',
                'explanation' => 'The child had uncontrolled jerky movement (convulsion), which is a general danger sign in IMNCI. Fever, cough, and vomiting are symptoms but not general danger signs. Convulsion, inability to drink or breastfeed, vomiting everything, lethargy, and chest indrawing are general danger signs.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fever', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cough', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Convulsion', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Vomiting everything', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse working in woreda health office is planning to design substance use prevention plan as part of routine school health services. During preliminary assessment in the school, many young students use khat because of abundant availability of it in the surrounding areas. What is the most recommended effective measure of prevention of khat use in this school?',
                'answer' => 'B',
                'explanation' => 'The most effective measure to prevent khat use in the school is to work with community police to clear the school surrounding from khat shops, addressing the root cause of availability. Health education is important but does not address availability. Punishment and policy changes are less effective in the short term.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Teach the students and the community around the school regarding its health impact', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Work with community police to clear school surrounding from Khat shops', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Discuss with the school administration to impose serious punishment on users', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Push policy makers to impose sanction by researching the health impact', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 24-year-old pregnant woman came to an ANC clinic with complaints of headache and dizziness for two weeks. Her pulse rate is 70/min, gestational age 20 weeks and fetal heart beat is 150/min. Laboratory investigation shows that Hgb 10g/dl and serum iron level less than 4 micro gram/dl (Normal range of serum iron = 65-75 micro gram/100mL). What is the most appropriate management for this woman?',
                'answer' => 'C',
                'explanation' => 'The woman has iron deficiency anemia (Hgb 10 g/dL, serum iron < 4 mcg/dL). The most appropriate management is ferrous sulphate (oral iron supplementation). Diet therapy alone is insufficient for moderate anemia. Blood transfusion is reserved for severe anemia. Fluid therapy is not indicated.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Diet therapy', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Blood transfusion', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ferrous sulphate', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Fluid therapy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old female patient was admitted to a medical ward with a diagnosis of DKA. The patient selected a treatment option that is best for her after being informed about all treatment options. After five days of treatment, the patient progressed well and was discharged. However, since she has no money to pay, she is kept in the ward till the hospital manager will come and decide. What is the most likely encountered disrespect to the patient?',
                'answer' => 'A',
                'explanation' => 'Detaining a patient in the facility for inability to pay is a form of false imprisonment and violates patient rights. Abandonment of care refers to stopping care without proper transfer. Non-consented care refers to treatment without consent. No dignified care refers to lack of respect and privacy.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Detention in facility', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Abandonment of care', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Non consented care', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'No dignified care', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A measles outbreak occurred in the woreda following mass population displacement because of conflict. Then, the head of woreda health office reported the outbreak situation for the medias and other people outside the organization. What is the most likely managerial role the head played at the time?',
                'answer' => 'A',
                'explanation' => 'The spokesperson role involves transmitting information to external stakeholders, such as the media. The liaison role involves networking. The disseminator role involves sharing information internally. The monitor role involves seeking information.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Spokesperson', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Liaison', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Disseminator', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Monitor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse working in university students clinic meet a 19-year-old fresh student fulfilling the diagnostic criteria for adjustment disorder with depressed mood. He occasionally had difficulty of sleeping but function optimally. What is the most appropriate nursing intervention for this case?',
                'answer' => 'D',
                'explanation' => 'The student has adjustment disorder with depressed mood but is functioning optimally. The most appropriate nursing intervention is to reassure him and advise him to contact the counseling unit for support. Simply reassuring without referral, telling him to come back if worse, or giving sleep medication are not comprehensive.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reassure him symptoms will subside with time', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Tell him to come back if symptoms worsen', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Give medication to help him sleep well', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reassure and advise to contact counseling unit', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A researcher wants to conduct trends of malaria case for the last five years in low land district. The researcher collected confirmed malaria cases from health facilities around the district. The results were 145 cases in 2014; 276 cases in 2015; 356 case in 2016; 217 cases in 2017 and 467 cases in 2018. Finally, the researcher wanted to present these findings with graph. What is the most appropriate method of data presentation to be used by a researcher?',
                'answer' => 'C',
                'explanation' => 'A line graph is the most appropriate method to present trends over time (malaria cases over five years). Frequency polygon is for frequency distributions. Scatter plot is for correlation between two variables. Histogram is for continuous frequency distributions.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Frequency polygon', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Scatter plot', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Line graph', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Histogram', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 20 weeks pregnant woman came with the complaint of vaginal bleeding for three hours. She had abdominal and back pain. On examination, her hemoglobin level was 9 g/dl (Normal range 10.5-13.7 g/dl), blood pressure 90/50 mmHg and pulse rate 110/min. The woman was diagnosed for inevitable abortion. What is the priority nursing intervention for this woman?',
                'answer' => 'A',
                'explanation' => 'The woman has inevitable abortion with signs of hypovolemic shock (BP 90/50, pulse 110, Hgb 9 g/dL). The priority nursing intervention is to resuscitate with normal saline to restore intravascular volume. Reassurance, analgesia, and blood transfusion are important but secondary to immediate fluid resuscitation.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Resuscitate with normal saline', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Reassure the woman', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Provide analgesia', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Prepare for blood transfusion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman who came to a health center was diagnosed with malaria. Inquiring from the patient just if oral medication would be suitable for her, the nurse who made the diagnosis gave the patient a prescription. What is the most likely patient right that the nurse breached?',
                'answer' => 'A',
                'explanation' => 'The nurse prescribed medication without providing full information about the diagnosis, treatment options, benefits, and risks. The patient has the right to get information to make an informed decision. The right to choose treatment is also important but the fundamental breach is the lack of information.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The right to get information', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The right to choose treatment', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The right to get respect from the nurse', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The right to control one\'s own life', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A five-month-old patient was brought to a hospital with the manifestations of pearly white, curdish material visible on the tongue, palate, and buccal mucosa for two weeks duration. The patient was treated for recurrent infections previously. What is the most likely recommended medication to be given to this patient?',
                'answer' => 'D',
                'explanation' => 'The patient has oral thrush (pearly white, curdish material on tongue, palate, buccal mucosa), which is a fungal infection caused by Candida albicans. The recommended medication is nystatin, an antifungal. Acyclovir is for viral infections. Amoxicillin is for bacterial infections. Prednisolone is a corticosteroid.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Acyclovir', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Amoxicillin', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Prednisolon', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Nystatin', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 30-month-old child was brought to the health center with a complaint of cough of three weeks duration. The nurse identified that the father of the child is on initiation phase of TB treatment and the child also had low grade fever. What is the most appropriate initial step to do for this child?',
                'answer' => 'B',
                'explanation' => 'The child has cough for three weeks, low-grade fever, and a father on TB treatment (initiation phase). The child is a close contact of a TB case. The most appropriate initial step is to initiate INH as TB prophylaxis after ruling out active TB. Putting the child on anti-TB treatment without diagnosis is inappropriate. Urgent referral and counseling are important but not the initial step.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Put the child on anti-TB treatment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Initiate INH as TB prophylaxis', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Refer urgently to the hospital', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Counsel on the diagnosis of TB exposure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse works on maternal care clinic in a city. One day a woman came to a clinic to get family planning method, but she did not know about the types and effects of the available methods. The nurse gave all necessary information about each family planning methods. Then, the woman used family planning method based on her choice. What is the most likely approach of health education used by the nurse in this scenario?',
                'answer' => 'B',
                'explanation' => 'The nurse provided all necessary information about each method and the woman made her own choice. This is the informed decision-making approach, which respects patient autonomy. Directive approach involves telling the patient what to do. Persuasion approach involves convincing the patient. Deliberate attempt approach is not a recognized health education approach.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Directive approach', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Informed decision making approach', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Persuasion approach', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Deliberate attempt approach', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 28th week pregnant mother was admitted to a maternity ward for sever malaria. She was complaining fever, chills, headache, joint pain and loss of appetite. On physical assessment, her blood pressure is 100/60 mmHg, pulse rate 90/min, respiratory rate 24/min and temperature is 38.8 degree centigrade. What is the priority nursing diagnosis for this scenario?',
                'answer' => 'B',
                'explanation' => 'The patient has fever (38.8°C) with chills, headache, and joint pain due to severe malaria. The priority nursing diagnosis is hyperthermia. Impaired nutritional intake, fatigue, and fluid volume deficit are secondary to the febrile state.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Impaired nutritional intake', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Hyperthermia', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Fatigue', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Fluid volume deficit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An infant who was born from a known HIV positive mother is brought to a pediatric OPD with the clinical features of cough, stridor and oral thrush. The HIV status of the infant was positive for antibody test and unknown for DNA/PCR test due to unavailability of the test. What is the appropriate management for the child according to IMNCI?',
                'answer' => 'A',
                'explanation' => 'The infant has clinical features of HIV (cough, stridor, oral thrush) and is HIV antibody positive. According to IMNCI, the infant should be initiated on ARV treatment. PMTCT care is for prevention of mother-to-child transmission, not for a confirmed case. Advising to stop breastfeeding and HIV prevention are not the appropriate management for a symptomatic infant.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Initiate ARV treatment', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Initiate PMTCT care', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Advise to stop breastfeeding', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Advise on HIV prevention', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse was making physical examination for a postnatal mother. The mother was restless, irritable, had pressured speech, and unusual behavior. She had also obsessional and delusional thinking. What is the most likely diagnosis for this woman?',
                'answer' => 'C',
                'explanation' => 'Postpartum psychosis is characterized by restlessness, irritability, pressured speech, unusual behavior, obsessional and delusional thinking. Postpartum blues are mild and transient. Postpartum schizophrenia is a specific type of psychosis but less common. Postpartum depression is characterized by sadness, loss of interest, and fatigue without psychosis.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Postpartum blue', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Postpartum schizophrenia', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Postpartum Psychosis', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Postpartum depression', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse researcher studied a hypothesis which read as "Frequent consumption of fruits and vegetables is protective for the occurrence of stomach cancer". He recruited 198 subjects recently diagnosed with stomach cancer and 396 subjects free of stomach cancer. All subjects were asked about their fruit and vegetable consumption during the past one year. What is the most likely study design that the researcher used?',
                'answer' => 'D',
                'explanation' => 'The researcher recruited subjects with the outcome (stomach cancer) and without the outcome (controls), then assessed exposure (fruit and vegetable consumption). This is a case-control study design. Ecological study uses population-level data. Cohort study follows exposed and unexposed groups. Cross-sectional study assesses exposure and outcome at the same time.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ecological', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cohort', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cross-sectional', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Case-control', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 30-year-old gravid-II, para-1 pregnant woman came to adult OPD with a complaint of loss of consciousness and generalized convulsions. During physical examination, her temperature was 40 degree centigrade, hematocrit 15 percent and Hyper parasitaemia (greater than 5 percent load). The nurse diagnosed malaria. What is the most likely malaria type which infects the woman?',
                'answer' => 'A',
                'explanation' => 'Plasmodium falciparum is the most severe form of malaria, causing cerebral malaria (loss of consciousness, convulsions), high fever, severe anemia (HCT 15%), and hyperparasitemia (>5% load). Plasmodium vivax, ovale, and malariae cause milder disease.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Plasmodium falciparum', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Plasmodium vivax', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Plasmodium ovale', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Plasmodium malariae', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 30-year-old female patient was diagnosed with ovarian cancer and the oncologist decided the need for radiation therapy. The nurse in charge explained the risk of infertility secondary to radiation therapy. She refused radiation therapy and at the same time she had strong desire to have children. The procedure was done to save her life; she was cured of ovarian cancer and developed infertility. What ethical principle most likely forced the health care team\'s action?',
                'answer' => 'A',
                'explanation' => 'Beneficence is the principle of doing good and acting in the patient\'s best interest. The healthcare team acted to save the patient\'s life, even though it resulted in infertility. Justice is fairness. Nonmaleficence is do no harm. Autonomy is respecting the patient\'s choice, which was overridden.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Beneficence', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Justice', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Nonmaleficence', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Autonomy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A head of health center discussed the bottlenecks of health care insurance service utilization with community leaders who came from the catchment kebeles. During discussion, the community leaders urged the health center head to address frequent hospital supply stock-out issues. What is the most likely problem prioritization criterion addressed by the head?',
                'answer' => 'B',
                'explanation' => 'The community leaders raised the issue of frequent stock-outs, which is a community concern. Problem prioritization criteria include magnitude, severity, feasibility, community concern, and sustainability. The community concern is the criterion being addressed as it was raised by community leaders.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Feasibility', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Community concern', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Sustainability', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Magnitude', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A four-year-old child was brought to pediatric emergency with a complaint of breathing difficulty. On examination, the nurse suspected foreign body aspiration. What is the most important clinical feature the nurse should check to confirm this diagnosis?',
                'answer' => 'C',
                'explanation' => 'Gagging is the most important clinical feature of foreign body aspiration, especially in the acute phase. Signs of infection, hemoptysis, and atelectasis are complications that may occur later. Gagging indicates the body\'s attempt to expel the foreign body.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sign of infections', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Hemoptysis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Gagging', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Atelectasis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 45-year-old mother came to a hospital with the complaints of bearing down sensation, dragging discomfort and low back pain. She was admitted to a gynecology ward for a diagnosis of second-degree uterine prolapse. On pelvic examination, soft and reducible mass bulging into the vagina and distending through vaginal introitus. She is now scheduled for surgical procedure. What is the most appropriate nursing care for this mother at this time?',
                'answer' => 'A',
                'explanation' => 'The mother is scheduled for surgery for uterine prolapse. The most appropriate nursing care is physical and psychological preparation for surgery. Exercise, self-care teaching, and sedative drugs are not the priority before surgery.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Physical and psychological preparation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Advice the mother about exercise', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Teach about patient self-care', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Prescribe and administer sedative drugs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A group of patients with substance use disorder were admitted to substance rehabilitation center. Most of them deny their problem. The nurse is preparing a teaching plan for them to help their recovery. What is the most appropriate information to be included in the nursing plan?',
                'answer' => 'A',
                'explanation' => 'Focusing on changing the patient\'s motivation has the best impact in substance use disorder treatment. Communicating that substance use is for stress relief reinforces use. Communicating that it is not related to weakness may reduce stigma but does not promote recovery. Communicating that recovery can occur without formal treatment is misleading.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Focus on change in the patient\'s motivation probably has the best impact', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Communicate one can use substance for their stress relieving effect', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Communicate that substance use is a problem not related to individual weakness', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Persons with substance-related problems can recover without formal treatment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A four-year-old child was presented to the health center with diarrhea of five days duration. On physical examination, the skin pinch goes back within two seconds, and the child was very eager to drink water and had WFH z-score greater than -1. What is the most appropriate management of this child according to IMNCI?',
                'answer' => 'D',
                'explanation' => 'The child has some dehydration (skin pinch goes back within 2 seconds, eager to drink). According to IMNCI, the management is ORS over 4 hours (Plan B). Giving ORS in each loss (Plan A) is for no dehydration. IV RL over 3 hours (Plan C) is for severe dehydration. ReSoMAL is a type of ORS but the schedule should be over 4 hours.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Give ORS solution in each loss', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Give RL solution intravascular over three hours', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Give ReSoMAL solution in each loss', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Give ORS over 4-hours period', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 26-year-old woman came to a clinic and complained about persistent feeling of sadness, hopelessness, sleep disturbance and loss of interest. The mental status examination revealed that she had difficulty to sustain attention. What are the core symptoms in the diagnosis of the above patient?',
                'answer' => 'B',
                'explanation' => 'The core symptoms of major depressive disorder are depressed mood and/or loss of interest (anhedonia). Sleep disturbance, hopelessness, and distractibility are associated symptoms but not core symptoms. The diagnosis requires at least one of the two core symptoms.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Distractibility and/or sleep disturbance', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Depressed mood and/or loss of interest', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Hopelessness and/or distractibility', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Loss of interest and/or hopelessness', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Staff members in one of the public hospitals of Ethiopia, raised salary increment claim to the managers. The managers tried to convince the staff to continue their duties but the staff members resisted. At the end, the managers organized a task force and discussed with the health staff and agreed to work their regular time in the hospital and part of their time in private clinics. Finally the conflict is resolved. What is the most likely conflict resolution strategy applied by the managers?',
                'answer' => 'D',
                'explanation' => 'The managers and staff reached an agreement where both parties benefited — staff work part-time in private clinics and part-time in the hospital, and managers resolved the conflict. This is a win-win strategy. Lose-lose means both parties lose. Win-lose means one party wins and the other loses. Resolution aftermath is not a recognized strategy.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Lose-lose', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Win-lose', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Resolution aftermath', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Win-win', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 68-year-old woman was brought to hospital due to progressive deterioration of memory and language ability in the last two years. Her son reports that she couldn\'t stay at home, wandering on the street and often miss to return to home. During examination, she is alert, has memory problem and talks alone appearing as if discussing with someone. What is the most likely outcome of treating this patient?',
                'answer' => 'B',
                'explanation' => 'The patient has Alzheimer\'s disease (progressive memory and language deterioration, wandering, talking alone). The most likely outcome of treatment is behavioral control with delaying of cognitive deterioration. Peaceful death within a short period, partial return, or full return to premorbid functioning are not realistic outcomes for Alzheimer\'s disease.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Peaceful death within a short period of time', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Behavioral control with delaying of cognitive deterioration', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Eventual partial return of pre morbid level of functioning', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Eventual full return to pre morbid level of functioning', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A four month postpartum woman came to family planning clinic upon return of her menstrual period. The nurse discussed about contraception options, their side effects and time of initiation. The woman decided to use implanon. What is the appropriate site to administer this contraception?',
                'answer' => 'D',
                'explanation' => 'Implanon (etonogestrel implant) is inserted subdermally on the inner side of the upper arm, about 8-10 cm from the elbow crease. It is not administered intramuscularly (deltoid, gluteal) or on the thigh.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'On the deltoid muscle', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'On the Gluteal muscle', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Outer side of the thigh', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'On inner side of upper arm', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 22-year-old primigravida woman has been admitted to labor ward after she presented with a complaint of pushing down pain for two days. During initial assessment, she has term sized uterus, 3 uterine contractions lasting for 30 seconds, descent of 3/5, cervical dilatation of 4cm and intact membrane. Four hours after initial examination, she has 4 uterine contractions lasting for 60 seconds, descent of 2/5, cervical dilatation of 6cm and ruptured membranes. What signs are most suggestive of the unsatisfactory progress of labor in this scenario?',
                'answer' => 'D',
                'explanation' => 'The unsatisfactory progress of labor is suggested by uterine contraction and descent. The contractions are 4/10 minutes lasting 60 seconds (adequate), but descent has decreased from 3/5 to 2/5, indicating poor progress. Cervical dilation has increased from 4 cm to 6 cm (progress). Rupture of membranes is a normal event. Uterine contraction and descent are the most suggestive signs of unsatisfactory progress.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cervical dilatation and descent', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Uterine contraction and cervical dilatation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cervical dilatation and rupture of membranes', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Uterine contraction and descent', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 62-year-old unconscious male patient was brought to an emergency ward. He has sunken eye and dry lip. His blood pressure is 90/60 mmHg, respiratory rate is 25/min, pulse rate is 90/min and temperature is 38.7 degree centigrade. His Glasgow Coma Scale is 6. A nurse administered intravenous fluids, but inappropriate fluid distribution is noted. What is the most appropriate initial nursing intervention in this scenario?',
                'answer' => 'D',
                'explanation' => 'The patient is unconscious with signs of dehydration (sunken eye, dry lip, hypotension, tachycardia) and GCS 6. The most appropriate initial nursing intervention is fluid replacement to correct hypovolemia and improve perfusion. Nutritional support, positioning, and vasoactive medications are secondary.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Nutritional support', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Proper positioning', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Vasoactive medications', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Fluid replacement', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A clinical nurse gave health education to a community about prevention mechanisms of infectious disease. Then, all the community members practiced the prevention approaches of infectious diseases each day. The health status of the community was maintained. Finally, the community members gave a credit for the primary prevention. What is the most appropriate communication stage for this scenario?',
                'answer' => 'D',
                'explanation' => 'The communication stage that leads to improved health is the ultimate goal of health education. The community understood the message, reached the intended audience, and improved their health. The stages of communication include attracting attention, understanding the message, reaching the intended audience, and improving health.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Attracting the audience of attention', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Understanding the message', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Reaching the intended audience', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Improving to health', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 28-year-old woman came to a gynecology OPD with complaints of fever and vaginal discharge of one week duration. She had offensive vaginal discharge and high grade fever. Physical examination revealed the presence of lower abdominal tenderness, cervical motion tenderness, adnexal tenderness and pelvic mass. Laboratory finding suggested leukocytosis of 11,500/mm³. What is the most likely diagnosis in this case?',
                'answer' => 'D',
                'explanation' => 'The patient has fever, offensive vaginal discharge, lower abdominal tenderness, cervical motion tenderness, adnexal tenderness, and pelvic mass, which are classic signs of PID/tubo-ovarian abscess. Torsion of ovarian cyst presents with sudden severe pain. Vulvovestibulitis presents with vulvar pain. Ectopic pregnancy presents with amenorrhea, abdominal pain, and vaginal bleeding.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Torsion of ovarian cyst', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Vulvovestibulitis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ectopic pregnancy', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Pelvic Inflammatory Disease (PID) / Tubo-ovarian abscess', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A biostatistics instructor wanted to assess the daily performance of nursing students and has given quizzes on different days. The result is distributed in descending order: 10, 9, 8.5, 8, 8, 7.5, 7, 7, 6, 6, 5.5, 5, 5, 4, 4, 4, 3, 3, and 2. What is the mean of the students\' result in this case?',
                'answer' => 'A',
                'explanation' => 'Sum = 10 + 9 + 8.5 + 8 + 8 + 7.5 + 7 + 7 + 6 + 6 + 5.5 + 5 + 5 + 4 + 4 + 4 + 3 + 3 + 2 = 114.5. n = 19. Mean = 114.5 / 19 = 6.03 ≈ 6.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '6', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '8', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '5.5', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '7', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 28-month-old young male child was brought to an emergency unit due to difficulty of breathing and coughing that happened suddenly. Examination revealed wheezing, asymmetric breath sounds and decreased air entry. What is the most likely location of foreign body in this case?',
                'answer' => 'B',
                'explanation' => 'The sudden onset of difficulty breathing, coughing, wheezing, asymmetric breath sounds, and decreased air entry in a 28-month-old child suggests foreign body aspiration in the bronchus. Tracheal foreign body would cause severe respiratory distress with stridor. Nasal foreign body would cause unilateral nasal obstruction and discharge.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Trachea', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Bronchus', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Lung', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Nasal area', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse was exposed to a gush of amniotic fluid that splashed to the eye. Since there was no additional assistance at the moment, the nurse contemplated the assessment of the source case; the patient was found to be positive with viral load of 800 cell/mm³. Later on, the detail of the incident together with the finding was sent to the PEP person. What is the most appropriate immediate action the PEP person should take?',
                'answer' => 'D',
                'explanation' => 'The source patient has HIV with a viral load of 800 cells/mm³, indicating high infectivity. The exposure is high-risk (mucous membrane exposure to amniotic fluid). The most appropriate action is to start PEP containing three basic ART drugs as soon as possible (within 72 hours, preferably within 2 hours). Two-drug PEP is for low-risk exposures. ART treatment is for confirmed HIV infection, not exposure.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Start ART treatment as soon as possible', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Start PEP containing two basic ART drugs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Manage as low risk exposure', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Start PEP containing three basic ART drugs', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An 87-year-old female patient came to a hospital with major burn injury with total surface area of 35 percent. The weight of the patient was 60kg. A nurse administered 4200ml of fluid for the first eight hours and 4200ml in the second 10 hours. After 16 hours, the nurse assessed the overall status of the patient. Upon assessment, her blood pressure was 120/80 mmHg, pulse rate was 90/min and urine output was 56ml/hr. On laboratory investigation, hemoglobin level of 9mg/dl, serum sodium level of 138mg/dl and serum potassium level of 4.1mg/dl were noted. What is the most appropriate next nursing intervention for this patient?',
                'answer' => 'C',
                'explanation' => 'The patient received 8400 ml in 18 hours (Parkland formula: 4 × 60 × 35 = 8400 ml/24hr). The patient is over-hydrated (urine output 56 ml/hr is high, normal is 30-50 ml/hr). The next nursing intervention should be to decrease the rate of intravenous fluid administration. Assessing breath sounds, elevating the bed, and monitoring ABG are important but the priority is to correct over-hydration.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Assess breath sounds and respiratory rate', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Elevate head of patient\'s bed and elevate burned extremities', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Decrease the rate of intravenous fluid administration', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Monitor arterial blood gas values and pulse oxymetry reading', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 40-year-old known patient with diabetes came to an emergency department with vomiting, abdominal pain and muscle cramps. Laboratory findings show random blood sugar of 400mg/dL, serum and urine ketone bodies, and elevated blood urea nitrogen, creatinine and hemoglobin. What is the most appropriate initial nursing intervention in this case?',
                'answer' => 'C',
                'explanation' => 'The patient has diabetic ketoacidosis (DKA) with hyperglycemia (400 mg/dL), ketonuria, vomiting, abdominal pain, and dehydration. The most appropriate initial nursing intervention is to hydrate the patient with IV fluids to correct dehydration and improve perfusion. Insulin is important but should be given after initial fluid resuscitation. Anti-pain and oral hypoglycemic agents are not appropriate.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Administer anti-pain', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Give oral hypoglycemic agents', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Hydrate the patient', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Give insulin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A primigravida woman at 32 weeks of gestational age came to a clinic for a routine antenatal care follow-up. On examination, the fetus is in a longitudinal lie, and the upper uterine segment is occupied by a soft irregular mass. The nurse decided to determine the fetal position in the next assessment. What kind of maneuvering should the nurse perform?',
                'answer' => 'B',
                'explanation' => 'Leopold\'s second maneuver is used to determine the fetal position (location of the fetal back) by palpating the sides of the uterus. Leopold\'s first maneuver determines the fetal lie and presentation. Leopold\'s third maneuver determines the presenting part. Leopold\'s fourth maneuver determines the degree of descent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Leopold\'s first maneuver', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Leopold\'s second maneuver', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Leopold\'s third maneuver', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Leopold\'s fourth maneuver', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A three-year-old child who had a history of ingesting uncooked vegetables was brought to a health center complaining watery stool accompanied with flatus, bulky stool, abdominal cramps and weight loss for a week. On laboratory test, ova of parasite are seen. What is the most likely etiologic agent in this case?',
                'answer' => 'D',
                'explanation' => 'The child has watery stool, flatus, bulky stool, abdominal cramps, and weight loss after ingesting uncooked vegetables. The laboratory test shows ova of parasite. Giardia lamblia is a protozoan parasite that causes giardiasis, characterized by watery diarrhea, steatorrhea (bulky, foul-smelling stool), flatulence, and weight loss. Salmonella, Campylobacter, and Shigella are bacteria that cause bloody diarrhea.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Salmonella', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Campylobacter jejuni', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Shigella', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Giardia lamblia', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 28-year-old multiparous woman visited a hospital for contraception service. She was on her 14 days of postpartum period and not breastfeeding. She had no history of chronic disease. What is the most appropriate contraceptive method for the client?',
                'answer' => 'B',
                'explanation' => 'The woman is 14 days postpartum, not breastfeeding, and has no chronic disease. According to WHO MEC, combined oral contraceptives (COCs) can be initiated after 21 days postpartum in non-breastfeeding women. At 14 days, the risk of VTE is still high, so COCs are not recommended. Progestin-only injectables can be used after 6 weeks. Female sterilization is permanent. Combined vaginal ring is similar to COCs.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Progestin only injectables', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Combined oral contraceptive', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Female sterilization', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Combined vaginal ring', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An epidemiologist wanted to follow male diabetic patients aged 40 to 60 years in a population for one year and report the rate of death of diabetics men among midyear population in the age of 40 to 60 years. What is the most appropriate measure of mortality for this scenario?',
                'answer' => 'C',
                'explanation' => 'The epidemiologist wants to measure the death rate among diabetic men aged 40-60 years. This is a cause-specific death rate because it measures deaths due to a specific cause (diabetes) in a specific population. Sex-specific death rate measures deaths in males vs. females. Age-specific death rate measures deaths in a specific age group. Proportionate mortality ratio measures the proportion of deaths due to a specific cause.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sex-specific death rate', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Age specific death rate', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cause specific death rate', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Proportionate mortality ratio', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 20-year-old woman has been admitted to a gynecology ward with complaints of fever and abdominal pain for two days. She looks sick and anxious, has chills and rigors. She had gone through illegal abortion three days back. On examination, her vital sign shows temperature of 38.6 degree centigrade, pulse rate of 92/min, and respiratory rate of 24/min. Pelvic examination revealed offensive, and purulent vaginal discharge with tender uterus. What is the most priority nursing diagnosis in this case?',
                'answer' => 'A',
                'explanation' => 'The patient has signs of sepsis (fever, chills, rigors, offensive purulent vaginal discharge, tender uterus) following illegal abortion. The most priority nursing diagnosis is Risk for infection related to dilated cervix. Acute pain, anxiety, and risk for deficient fluid volume are important but secondary to the life-threatening infection.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Risk for infection related to dilated cervix', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Acute pain related to uterine cramping', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Anxiety related to medical interventions', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Risk for deficient fluid volume related to bleeding', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During curriculum development, an instructor wanted to assess the availability of skill lab equipment, reference and procedure books in order to deliver the program effectively. What is the most likely component of curriculum stated in this case?',
                'answer' => 'B',
                'explanation' => 'The availability of skill lab equipment, reference books, and procedure books are learning resources. Quality assurance mechanism refers to processes for maintaining standards. Student evaluation measures refer to assessment methods. Teaching strategies refer to instructional methods.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Quality assurance mechanism', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Learning resources', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Student evaluation measures', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Teaching strategies', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Researchers conducted a research on the prevalence and associated factors of perinatal asphyxia among newborns admitted to intensive care unit (ICU). What is the most appropriate specific objective for this research problem?',
                'answer' => 'C',
                'explanation' => 'The most appropriate specific objective for this research is "To study factors associated with perinatal asphyxia among newborns admitted to ICU" because it addresses the associated factors component of the research problem. "To determine the prevalence" is also a specific objective but the question asks for the most appropriate one for the research problem, which includes both prevalence and associated factors.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To determine the prevalence of perinatal asphyxia among newborn admitted to ICU', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To understand the prevalence of perinatal asphyxia among newborns admitted to ICU', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To study factors associated with perinatal asphyxia among newborns admitted to ICU', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'To appreciate factors associated with perinatal asphyxia among newborns admitted to ICU', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A postmenopausal woman was admitted to a hospital with a diagnosis of endometrial cancer. She had irregular postmenopausal bleeding, watery offensive discharge, colicky abdominal pain, and pallor. She experienced fear, feeling of guilty, anxiety and denial. What is the most appropriate nursing intervention for the patient?',
                'answer' => 'A',
                'explanation' => 'The patient has endometrial cancer and is experiencing fear, guilt, anxiety, and denial. The most appropriate nursing intervention is providing emotional therapy to address her psychological distress. Antibiotics, radiation therapy, and chemotherapy are medical treatments, not nursing interventions.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Providing emotional therapy', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Providing antibiotics', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Providing radiation therapy', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Providing chemotherapy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A health manager planned to reduce the burden of communicable diseases in a community, and proposed that health education is the most crucial step to prevent the disease. In order to achieve the goal, the manager assigned skilled man power, and allocated budget and different materials. What characteristic of good planning is missing in this scenario?',
                'answer' => 'C',
                'explanation' => 'The manager assigned skilled manpower, allocated budget, and materials, but did not involve the community in the planning process. Community participation is a key characteristic of good planning. Mobilizing resources, identifying clear picture, and setting clear objectives are present in the scenario.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Mobilizing resources needed for the task', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Identifying clear picture of the task to be accomplished', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Community participation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Setting clear objective', 'is_correct' => 0],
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

        $this->command->info('Nursing Exit Exam 2016 seeded successfully with ' . count($questions) . ' questions.');
    }
}

