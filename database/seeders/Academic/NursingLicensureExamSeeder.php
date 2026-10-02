<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NursingLicensureExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10100;
        $courseId = 1001;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id') ?? 2;
        $nursingDeptId = DB::table('departments')->where('topic_name', 'Nursing')->whereNull('deleted_at')->value('id');

        if (!$nursingDeptId) {
            $this->command->error('Nursing department not found!');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            'id' => $courseId,
            'code' => 'NURS-502',
            'name' => 'Nursing Licensure Exam Preparation (2020)',
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('course_department')->insertOrIgnore([
            'course_id' => $courseId,
            'department_id' => $nursingDeptId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Created/verified course: Nursing Licensure Exam Preparation (NURS-502).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Nursing Licensure Examination (Tikimt 2013/October 2020)',
            'description' => 'Ethiopian Health Professionals Licensure Examination - Nursing, Tikimt 2013/October 2020, Part Two, Booklet 012, Subject Code 02. 100-item MCQ (96 fully recovered from scanned source).',
            'category_id' => $categoryId,
            'department_id' => $nursingDeptId,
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
                'question_text' => 'A lactating mother came to the family planning clinic seeking contraception for the first time. The nurse discussed about contraception options, the benefits, and side effects. But the mother was confused to decide the type of contraception she wants to use. What is the priority counseling approach to be applied in this condition?',
                'answer' => 'A. Keep two-way communication',
                'explanation' => 'LPPFP counseling emphasizes client-centered, two-way communication so that an undecided client can freely express concerns and make an informed voluntary choice.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Keep two-way communication', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Remain non judgmental', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ensure privacy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Show empathy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A six-month lactating mother came to health center for family planning service. After assessing her eligibility and providing counseling, the nurse inserts Jadelle in September 2012 E.C. Before the mother left the clinic, the nurse gave her a reminder card for return visit for removal purpose. What would be the most appropriate appointment date for the next visit?',
                'answer' => 'D. September 2017',
                'explanation' => 'Jadelle (levonorgestrel implant) is effective for 5 years, so a Jadelle inserted in September 2012 should be removed in September 2017.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'September 2014', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'September 2015', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'September 2016', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'September 2017', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A mother who uses an Implant contraceptive came with complaints of changed bleeding pattern, headaches, abdominal pain, breast tenderness and nausea. The mother reported that her menstruation period become sometimes absent and little in amount on other time. What is the priority intervention for this woman?',
                'answer' => 'C. Check for pregnancy',
                'explanation' => 'Amenorrhea with symptoms such as nausea, breast tenderness and abdominal pain in an implant user must prompt pregnancy testing first, because of the possibility of method failure.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Switch contraception', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Provide counseling', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Check for pregnancy', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Remove the contraception', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A mother using a hormonal contraceptive presented with a recent increase in weight. Her body mass index was 26.4 and blood pressure 140/80 mmHg. The nurse counsels her to shift the contraceptive she uses. What is the priority side effect of the contraception?',
                'answer' => 'D. Increased blood pressure',
                'explanation' => 'Hormonal contraceptives can raise blood pressure; a reading of 140/80 mmHg indicates that the hypertension is the priority side effect requiring a change of method.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Weight gain', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Excessive bleeding', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Irregular bleeding', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased blood pressure', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A woman presented to the clinic with suspected pelvic inflammatory disease. On pelvic examination, the nurse found uterine and adnexal tenderness. What is the most likely confirmatory manifestation for this patient?',
                'answer' => 'D. Uterine and adnexal tenderness',
                'explanation' => 'Uterine and adnexal (adnexal/cervical motion) tenderness are the classic confirmatory clinical findings for pelvic inflammatory disease.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pain during coitus', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Lower abdominal pain', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Abnormal vaginal discharge', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Uterine and adnexal tenderness', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A woman presented with intermenstrual bleeding; the amount and duration of bleeding also vary during each cycle. What is the most likely explanation of this finding?',
                'answer' => 'B. Metrorrhagia',
                'explanation' => 'Metrorrhagia is uterine bleeding occurring at irregular intervals, with varying amount and duration between menses.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Menorrhagia', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Metrorrhagia', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Polymenorrhea', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Menometrorrhagia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An adolescent girl came with complaints of difficulty and pain during sexual intercourse. She has regular menstrual period with abdominal cramps. On pelvic examination, a nurse identified loss of hymen membrane and a membrane like structure with small perforation on middle third of vagina. The nurse suspected that her problem is vaginal congenital anomalies. What is the most likely manifestation for diagnosis of this condition?',
                'answer' => 'D. Membrane like structure',
                'explanation' => 'A membrane-like structure (transverse vaginal septum) with a small perforation visible on pelvic examination is the key diagnostic finding for this congenital vaginal anomaly.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Abdominal cramp', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Small perforation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Painful sexual intercourse', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Membrane like structure', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 20 weeks pregnant woman came with the complaint of vaginal bleeding for three hours. She had abdominal and back pain. On examination, her hemoglobin level was 9 g/dl (NR:10.5-13.7 g/dl), blood pressure 90/50 mmHg and pulse rate 110/min. The woman was diagnosed for inevitable abortion. What is the priority nursing intervention for this woman?',
                'answer' => 'C. Prepare for blood transfusion',
                'explanation' => 'With signs of hypovolemia (BP 90/50 mmHg, pulse 110/min, anemia) the priority is to prepare for blood transfusion for this inevitable abortion.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Provide analgesia', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Reassure the woman', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prepare for blood transfusion', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Resuscitate with normal saline', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 35-year-old Multi-Para mother came with complaint of protrusion of mass on her vagina. She had also sense of pelvic pressure, backache and fatigue. After assessment, she was diagnosed for uterine prolapse. The uterus is repositioned by gynecologists. What is the priority intervention for this mother?',
                'answer' => 'C. Educate about Pelvic exercises',
                'explanation' => 'After manual repositioning of a prolapsed uterus, pelvic floor (Kegel) exercises are the priority to strengthen pelvic muscles and prevent recurrence.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Resuscitate the woman', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Administer pain inhibitors', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Educate about Pelvic exercises', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Teach how to control urine incontinence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse was providing care for a girl with abnormal excessive uterine bleeding, breast tenderness, anorexia and vomiting. After 24 hours of care, her blood pressure became 110/70 mmHg, pulse rate 76/min, respiratory rate 22/min, temperature 37.8 C and hemoglobin level 9 g/dl. Which finding shows effectiveness of the patient management?',
                'answer' => 'C. Hemoglobin Level',
                'explanation' => 'For abnormal excessive uterine bleeding, the hemoglobin level is the objective finding that reflects the effectiveness of management in stabilizing blood loss.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Blood Pressure', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Body Temperature', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hemoglobin Level', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Respiration Rate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nulliparous woman came to nearby hospital with weight loss and difficulty of breathing over the past several months. Physical examination result showed lymph gland enlargement, tender nodular firm liver, bilateral mass in hypogastrium with tender and irregular appearance. The cytological examination also detected ovarian malignancy. What is the most likely stage of the cancer?',
                'answer' => 'D. Stage IV',
                'explanation' => 'Liver involvement and distant lymph node enlargement in ovarian cancer indicate distant metastasis, which is stage IV disease.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Stage IIA', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Stage IIB', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Stage II', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stage IV', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A woman presented with constipation and rectal bleeding with defecation. Physical examination shows that she had pelvic findings suggestive of endometriosis. What is the most likely manifestation to confirm the diagnosis?',
                'answer' => 'D. Adnexal masses',
                'explanation' => 'Endometriosis commonly presents with adnexal (endometriotic) masses found on pelvic examination as objective confirmatory findings.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pain', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Constipation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dysmenorrhea', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Adnexal masses', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse evaluates a two-year-old child who was admitted for the treatment of failure to thrive secondary to severe acute malnutrition. The child had good appetite and no edema for 10 consecutive days. The nurse decided to discharge the child. What is the most likely additional finding that could support the nurse decision?',
                'answer' => 'D. Weight for height > 85%',
                'explanation' => 'A weight-for-height above 85% of the median (WHZ >= -2) is a key discharge criterion after the edema has resolved and appetite has returned in SAM treatment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Weight for age > 85%', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Weight for age > 90%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Weight for height > 80%', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Weight for height > 85%', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 15-month-old child was brought to health center for growth and developmental check up. On examination, the infant can walk independently but cannot grasp of an object using thumbs and index finger. The child responds to a simple command like wave bye bye. What was the most likely developmental problem of this child?',
                'answer' => 'D. Fine motor developmental problem',
                'explanation' => 'Unable to perform the pincer grasp (thumb-index finger grasp) by 15 months indicates a fine motor developmental problem.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Emotional developmental problem', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Language developmental problem', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cognitive developmental problem', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fine motor developmental problem', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A nurse in immunization room found that the refrigerator is out of order. The technician of the health center confirmed that maintenance of the refrigerator could take a maximum of four to five days. So, the nurse wants to store vaccines till the refrigerator maintained. What is the most likely type of cold chain used to store the vaccines in this time?',
                'answer' => 'B. Cold box with frozen water pack',
                'explanation' => 'For temporary storage lasting several days, a cold box packed with frozen water packs maintains the required vaccine temperature range.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cold box with cool water pack', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cold box with frozen water pack', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Vaccine carrier with cool water pack', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Vaccine carrier with frozen water pack', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A health center has a total of 20,000 populations in the catchment area, of which infants account 20%. In this health center, the planned annual coverage for PCV vaccine is 90% with vaccine wastage multiplication factor of 1.11. What is the annual maximum stock level of PCV vaccine in the health center?',
                'answer' => 'A. 11,988 doses',
                'explanation' => 'Infants = 20,000 x 0.20 = 4,000. Target = 4,000 x 0.90 = 3,600 children. PCV needs 3 doses per child: 3,600 x 3 = 10,800 doses. With wastage factor: 10,800 x 1.11 = 11,988 doses.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '11,988 doses', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '12,988 doses', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '14,985 doses', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '15,985 doses', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse wants to initiate feeding for 1.5 kg neonate admitted in neonatal intensive care unit. The infant had a very weak sucking reflex and at risk for necrotizing enterocolitis. What is the most appropriate initial step in this patient care?',
                'answer' => 'C. Give bolus 3ml expressed breast milk via NG tube over 20-25 min per feeding',
                'explanation' => 'For a low birth weight neonate at risk of NEC, small-volume gavage feeds of expressed breast milk administered slowly via NG tube are the safest initial feeding approach.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pouring the expressed breast milk via NG tube continuously as demanded', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Inject 4.5ml expressed breast milk using 10ml syringe at a time per feeding', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Give bolus 3ml expressed breast milk via NG tube over 20-25 min per feeding', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Give bolus the expressed breast milk using 10ml syringe over 5-10 min per feeding', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse assessed the progress of a two-year-old child who was on phase one management of severe acute malnutrition. The child was improved clinically with an evidence of reduced edema to grade two and complications were completely treated. What is the most likely additional finding used to proceed to the transition phase?',
                'answer' => 'C. Improved appetite evidenced by finishing F-75 food easily',
                'explanation' => 'Appetite returning (the child finishes F-75 formula easily) is the essential criterion for moving from the stabilization (phase one) to the transition phase.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The edema has to be reduced to grade one for a day', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The edema has to be lost completely for consecutive days', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Improved appetite evidenced by finishing F-75 food easily', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Improved appetite evidenced by finishing F-100 food easily', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 16-hour-old preterm neonate who was born at home was admitted to the NICU due to inability to feed and lethargy. On examination, the neonate had body temperature of 36.2 C, pulse rate 140/min and blood glucose level of 35 mg/dl. What is the best nursing intervention to manage the neonate problem?',
                'answer' => 'A. Provide intravenous glucose',
                'explanation' => 'A glucose level of 35 mg/dl is neonatal hypoglycemia; the prioritized management is IV glucose to restore the blood glucose level.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Provide intravenous glucose', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Put skin-to-skin with mother', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Provide milk through NG tube', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Warm the child using hot water bottle', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse who is giving immediate newborn care dries and stimulates the newborn. Unfortunately, the newborn do not cry. What is the most appropriate next step for this newborn?',
                'answer' => 'A. Suck fluid from the nose',
                'explanation' => 'After drying and stimulation, if the baby does not cry, the next step is to clear the airway by suctioning secretions from the mouth and nose.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Suck fluid from the nose', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Bag and mask ventilation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Observe and evaluate breathing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Back rubbing and flicking soles', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A six-day-old neonate was admitted to a hospital for management of breathing difficulty. The neonate had spontaneous breathing at birth but breathing difficulty started on second day of birth and worsened on the fourth day. The neonate was put on Continuous Positive Airway Pressure Ventilation. What is the best and safest method of checking the progress of this neonate?',
                'answer' => 'A. Pulse oximetry',
                'explanation' => 'Pulse oximetry is a continuous, non-invasive and safe method for monitoring the oxygenation progress of a neonate on CPAP.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pulse oximetry', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Blood gas analysis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pulmonary function test', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Carbon dioxide monitoring', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 15-day-old neonate was brought to a hospital with a complaint of difficulty of feeding of one day duration. The neonate had history of convulsion. On examination, the neonate had also trismus and irritability. What is the most likely diagnosis of this neonate?',
                'answer' => 'B. Tetanus',
                'explanation' => 'Trismus (lockjaw), irritability, convulsions and feeding difficulty in a neonate are classic features of neonatal tetanus.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sepsis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Tetanus', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Meningitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hypoglycemia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse was giving resuscitation for a newborn by using bag and mask ventilation. After a minute of resuscitation, the neonate did not start spontaneous breathing and had pulse rate of 90/min. What condition makes the nurse to stop resuscitation?',
                'answer' => 'D. Pulse rate of less than 60 beats/min after 20 minute',
                'explanation' => 'Resuscitation is stopped when there is no heart rate improvement - a pulse rate that remains below 60 beats/min despite at least 20 minutes of resuscitation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'No spontaneous breathing after 10 minute', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Breathing less than 30 breath/min after 10 minute', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Breathing less than 30 breath/min after 20 minute', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pulse rate of less than 60 beats/min after 20 minute', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 12-day-old neonate was brought to the hospital with a complaint of purplish discoloration over the trunk for one day duration. On examination, the neonate had decreased platelet count, increased prothrombin time and increased partial thromboplastin time. What additional information is the most likely used to identify the problem?',
                'answer' => 'C. Neonatal history of vitamin K injection at birth',
                'explanation' => 'Prolonged PT and PTT with bleeding in a neonate indicates vitamin K deficiency bleeding; whether vitamin K was given at birth is the key distinguishing information.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Neonatal history of bleeding', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Maternal history of infection', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Neonatal history of vitamin K injection at birth', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Maternal history of warfarin use during pregnancy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A low birth weight neonate was brought to NICU with the complaints of unable to breastfeed, difficulty of breathing and yellowish discoloration of the body. The neonatal nurse classifies the neonate as jaundice according to IMNCI. What is the most likely finding used to confirm this classification?',
                'answer' => 'C. Yellow skin and eye, and baby is 16-hour-old',
                'explanation' => 'Per IMNCI, jaundice (yellow palms/soles or yellow skin and eyes) appearing before 24 hours of life is classified as severe and needs urgent care.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Yellowish discoloration of palm and sole', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Yellow skin and eye, and baby is six-day-old', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Yellow skin and eye, and baby is 16-hour-old', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Yellow skin and eye, and baby is seven-day-old', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A four-year-old child was presented to the health center with diarrhea of five days duration. On physical examination, the skin pinch goes back within two seconds. What is the most appropriate management of this child according to IMNCI?',
                'answer' => 'A. Give ORS over 4-hours period',
                'explanation' => 'Some dehydration (skin pinch going back slowly) is managed with Plan B - giving ORS solution in the health facility over a 4-hour period with re-assessment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Give ORS over 4-hours period', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Give ORS solution in each loss', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Give ReSoMAL solution in each loss', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Give RL solution intravascular over three hours', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An eight-month-old infant was brought to a pediatric OPD with the clinical features of cough and chest indrawing. The respiration rate of the child was 45/min. What is the most likely classification of the infant according to IMNCI?',
                'answer' => 'C. Severe pneumonia',
                'explanation' => 'Chest indrawing in a child 2-12 months of age is classified as severe pneumonia under IMNCI regardless of the respiratory rate.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pneumonia', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cough or cold', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Severe pneumonia', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Very severe disease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A child was identified to be exposed to a TB source case. The nurse identified that the father of the child is on initiation phase of TB treatment and the child also had low grade fever. What is the most appropriate initial step to do for this child?',
                'answer' => 'B. Initiate INH as TB prophylaxis',
                'explanation' => 'A young child in close contact with an infectious TB case should receive isoniazid (INH) preventive therapy after ruling out active TB disease.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Refer urgently to the hospital', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Initiate INH as TB prophylaxis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Put the child on anti-TB treatment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Counsel on the diagnosis of TB exposure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 10-month-old HIV exposed infant was brought to the under-five clinic for routine checkup. The nurse immediately took DBS sample and found DNAPCR test positive. What is the most appropriate initial step the nurse should do?',
                'answer' => 'B. Start ART as soon as possible',
                'explanation' => 'A positive DNA PCR confirms HIV infection in an infant; ART must be started as soon as possible regardless of clinical stage.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Take DBS to repeat viral test', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Start ART as soon as possible', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Start cotrimoxazole immediately', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Start ARV prophylaxis immediately', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A four-year-old child was brought to a health center with a complaint of cough of three days duration. On assessment the nurse observed that the child had inspiratory stridor and barking cough. What is the most likely diagnosis of this patient?',
                'answer' => 'A. Croup',
                'explanation' => 'Inspiratory stridor with a barking cough in a young child is the classic presentation of croup (acute laryngotracheobronchitis).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Croup', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Pneumonia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pulmonary TB', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Tonsilo-pharyngitis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A child was brought to a pediatric OPD with the clinical features of nasal congestion, sneezing, lacrimation and conjunctival suffusion. The nurse diagnosed the child has pertussis. What is the most likely finding that could support the nurse suspicion?',
                'answer' => 'D. Whooping cough',
                'explanation' => 'The paroxysmal whooping cough is the characteristic finding that supports a diagnosis of pertussis in addition to the catarrhal stage symptoms.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dyspnea', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Rhinorrhea', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Low grade fever', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Whooping cough', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A six-week-old infant was brought to pediatric OPD with the clinical features of high grade fever, neck stiffness, bulging fontanel and high pitch cry. What is the most likely cause of this infant problem?',
                'answer' => 'B. Group B streptococcus',
                'explanation' => 'Group B streptococcus is the most common cause of bacterial meningitis in infants between 2 weeks and 3 months of age.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Escherichia coli', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Group B streptococcus', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Group A streptococcus', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Staphylococcus aureus', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A child was admitted to pediatric ward for the treatment of femoral bone fracture. The child was on traction with a cast and complained severe unpleasant sensation at the fracture site. What is priority nursing diagnosis for this case?',
                'answer' => 'A. Acute pain',
                'explanation' => 'A severe unpleasant sensation at the fracture site fits the priority nursing diagnosis of acute pain related to the fracture and traction.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Acute pain', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Impaired mobility', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Activity intolerance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Impaired activities of daily living', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A three-year-old child who was brought to a health center for vaccination aspirated coin while playing. What is the next most appropriate nursing intervention to be done for this child?',
                'answer' => 'B. Perform Heimlich maneuver',
                'explanation' => 'For a choking conscious child from aspiration of a foreign object, the immediate intervention is the Heimlich (abdominal thrust) maneuver.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Give artificial respiration', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Perform Heimlich maneuver', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Dislodge the coin with little finger', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Refer the child to nearby hospital urgently', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 20-day-old male baby was brought to pediatric OPD with a complaint of being unable to feed and convulsion. On examination his temperature was 38 C, heart rate 98/min and CSF findings showed that his leukocytes were 30/mm3, protein 110 mg/dl and 60% of the blood glucose. What is the most likely diagnosis of this baby?',
                'answer' => 'D. Neonatal meningitis',
                'explanation' => 'CSF pleocytosis with elevated protein and reduced glucose in a neonate with fever and convulsions points to neonatal meningitis.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Neonatal seizure', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Neonatal sepsis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Neonatal asphyxia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Neonatal meningitis', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A six-year-old child came to pediatric emergency with a complaint of sudden loss of consciousness. The child was found to be in diabetic ketoacidosis. The nurse planned to administer fluid for the child. Child weight was 16 kg. What is the most appropriate fluid to be given in the first hour of admission?',
                'answer' => 'B. 160-320ml IV 0.9% NS',
                'explanation' => 'DKA initial fluid therapy uses isotonic 0.9% normal saline at 10-20 ml/kg (160-320 ml for 16 kg) in the first hour for resuscitation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '160-320ml IV DNS', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '160-320ml IV 0.9% NS', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '160-320ml IV 0.45% NS', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '160-320ml IV 5% dextrose', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An adolescent girl came to pediatric clinic and diagnosed with uncomplicated nephrotic syndrome. What is the most appropriate nursing intervention for this patient?',
                'answer' => 'A. Administration of prednisone',
                'explanation' => 'Corticosteroids (prednisone) are the standard first-line treatment for the initial episode of uncomplicated nephrotic syndrome in children.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Administration of prednisone', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Administration of cyclosporine', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administration of cephalosporins', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Administration of cyclophosphamide', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A two-year-old female child was brought to a health center with difficulty of feeding and fever of three days duration. On examination, she has rash around the face and neck and the clinician suspected measles. What could be the pathognomonic sign to substantiate this diagnosis?',
                'answer' => 'D. Koplik spots',
                'explanation' => 'Koplik spots (bluish-white spots on the buccal mucosa) are the pathognomonic sign of measles.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Red eyes', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Rose spots', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Runny nose', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Koplik spots', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An infant with confirmed hemophilia B developed hematuria and admitted to the hospital. The nurse provided the appropriate amount of maintenance fluid with bed rest but hematuria continued for consecutive days. What is the most appropriate next step in the management of this infant?',
                'answer' => 'B. Giving 40IU/kg factor IX',
                'explanation' => 'Hemophilia B is a factor IX deficiency; ongoing bleeding is treated by factor IX replacement at 40 IU/kg.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Giving 20IU/kg factor IX', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Giving 40IU/kg factor IX', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Giving 40IU/kg factor VIII', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Giving 20IU/kg factor VIII', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A three-year-old male child goes to supermarket with his mother and asked his mother to buy him extra chocolate. The mother told him that she did not have sufficient money and promised him to buy next time. However, the baby did not agree, dropped to the floor and cried. What is the most likely behavioral characteristic of this child?',
                'answer' => 'D. Temper tantrums',
                'explanation' => 'A child dropping to the floor and crying to get what he wants is a typical temper tantrum behavior of toddlerhood.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dawdling', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Negativism', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Regression', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Temper tantrums', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A three-year-old child with the complaints of change in social interaction and repetitive behavior came to a hospital. On assessment, the child loves to play alone, used multiple nonverbal behaviors, plays with the same toys and did not speak words appropriately. What is the most likely diagnosis of this child?',
                'answer' => 'C. Autism spectrum disorders',
                'explanation' => 'Impaired social interaction, repetitive behaviors, restricted play interests and language delay are hallmark features of autism spectrum disorder.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Attention deficit', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Down syndrome', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Autism spectrum disorders', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Childhood depression disorder', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 20-year-old woman came to a clinic and reported that she has not been getting asleep for one week. She was more talkative than usual. On mental status examination, she is uncooperative, easily annoyed, and seductive and has flight of idea. What is the most important mental status finding to support her diagnosis?',
                'answer' => 'C. Flight of idea',
                'explanation' => 'Flight of ideas is a core mental status finding of a manic episode, where the patient jumps rapidly between unrelated topics.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Irritable', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Seductive', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Flight of idea', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Uncooperative', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 25-year-old woman came to a clinic and complained about persistent feeling of sadness, hopelessness, sleep disturbance and loss of interest. The mental status examination revealed that she had difficulty to sustain attention. What are the core symptoms in the diagnosis of the above patient?',
                'answer' => 'D. Depressed mood and/or loss of interest',
                'explanation' => 'Depressed mood and loss of interest/pleasure (anhedonia) are the required core symptoms for the diagnosis of a major depressive episode.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hopelessness and/or distractibility', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Loss of interest and/or hopelessness', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Distractibility and/or sleep disturbance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Depressed mood and/or loss of interest', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A patient was started on an antipsychotic medication. After the first injection, he starts to experience brief contractions of muscles that result in obviously abnormal movements, tongue protrusion and difficulty of swallowing. What is the most likely diagnosis of the above patient?',
                'answer' => 'A. Dystonia',
                'explanation' => 'Acute dystonic reactions after the first antipsychotic injection cause sustained muscle contractions, tongue protrusion and swallowing difficulty.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dystonia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Akathesia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Parkinsonism', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Epilepsy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 19-year-old married woman, recently diagnosed with bipolar I disorder manic episode, came to a clinic crying loudly. Her nose bleed and there is visible laceration on her face. Her mother reports that her husband has beaten her due to her unacceptable behavior with other man. What is the priority nursing action for the above case?',
                'answer' => 'C. Stop bleeding and reassure her she will be safe at hospital',
                'explanation' => 'Physical injury (bleeding from the nose) is the priority; the nurse must first stop the bleeding, then reassure the patient of safety at the hospital.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tell her she has to avoid such behavior in the future', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Report to legal service unit for necessary investigation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Stop bleeding and reassure her she will be safe at hospital', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Calm the patient and call her husband for further communication', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 65-year-old patient from middle income family, with a diagnosis of dementia, was brought to a clinic by his daughter. She reports that despite she has been giving prescribed medication timely, his behavior is becoming worse. Currently, he lives alone and smokes three pieces of cigarette a day. What is the best predictor of risk for poor adherence in this patient?',
                'answer' => 'D. Forgetfulness',
                'explanation' => 'Cognitive impairment and forgetfulness characteristic of dementia are the strongest predictors of poor medication adherence in this patient.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Income', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'No insight', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Substance use', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Forgetfulness', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 55-year-old woman came to a clinic for psychiatric evaluation. At the start of the interview, she focuses on issues that the nurse consider irrelevant. What is the next best step that the nurse should follow?',
                'answer' => 'D. Listen for a while even things he does not want to hear',
                'explanation' => 'The nurse should first listen attentively to what the patient wishes to communicate before gently redirecting, to build rapport and understand her concerns.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ask her if she understood what he is asking her', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Guide the patient to come to direction of his point', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Tell her he will give another time to talk the details', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Listen for a while even things he does not want to hear', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 35-year-old patient with a diagnosis of delusional disorder was brought to a hospital. He stopped his hazardous drinking habit before one year. Despite his false belief which interferes with his functioning, he performs well during the mental status examination. He has never met criteria for schizophrenia. What is the most appropriate explanation for his diagnosis?',
                'answer' => 'A. He has abnormal false belief',
                'explanation' => 'Delusional disorder is characterized by one or more fixed false beliefs (delusions) without the other symptoms of schizophrenia.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'He has abnormal false belief', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'He has functional impairment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'He has history of excessive alcohol use', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'He has never met criteria for schizophrenia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 17-year-old student has persistent fear of speaking in front of his classmates. He fears that he will act in a way that will be negatively evaluated by his colleagues. Because of his fear, he failed to score good mark in class activities for the last one year. What is the most likely diagnosis?',
                'answer' => 'B. Social anxiety disorder',
                'explanation' => 'Persistent fear of negative evaluation in social or performance situations with functional impairment is classic social anxiety disorder.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Specific phobia', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Social anxiety disorder', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Separation anxiety disorder', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Generalized anxiety disorder', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 32-year-old soldier saw terrorist attack on television and starts to experience feelings of panic. The panic disappeared within a few hours; however, for the next few nights, he had nightmares with frequent thoughts about dying. Before 10 years, he survived ambush which killed three of his close friends in front of him. What is the most likely diagnosis for the above case?',
                'answer' => 'D. Posttraumatic stress disorder',
                'explanation' => 'Re-experiencing (nightmares) and intrusive thoughts following a prior severe trauma (ambush) lasting beyond one month indicate posttraumatic stress disorder.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Complicated grief', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Acute stress disorder', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Adjustment disorder', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Posttraumatic stress disorder', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nurse working in university students clinic meet a 19-year-old fresh student fulfilling the diagnostic criteria for adjustment disorder with depressed mood. He occasionally had difficulty of sleeping but function optimally. What is the most appropriate nursing intervention for this case?',
                'answer' => 'C. Reassure and advise to contact counseling unit',
                'explanation' => 'For mild adjustment disorder with preserved functioning, reassurance and referral to a counseling service is the appropriate nursing intervention.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Give medication to help him sleep well', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Tell him to come back if symptoms worsen', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reassure and advise to contact counseling unit', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Reassure him symptoms will subside with time', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 54-year-old man had been able to stop drinking many times. Currently, he is experiencing tremor, anxiety, and problems sleeping in his trial for one more time. He is typically self-medicating these symptoms with three 10-mg tablets of diazepam per day. What is the most likely diagnosis of the above case?',
                'answer' => 'D. Alcohol withdrawal',
                'explanation' => 'Tremor, anxiety and insomnia that appear when drinking is stopped are symptoms of alcohol withdrawal.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Alcohol abuse', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Alcohol dependence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Alcohol intoxication', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Alcohol withdrawal', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A group of patients with substance use disorder were admitted to substance rehabilitation center. Most of them deny their problem. The nurse is preparing a teaching plan for them to help their recovery. What is the most appropriate information to be included in the nursing plan?',
                'answer' => 'B. Focus on change in the patient motivation probably has the best impact',
                'explanation' => 'Motivational interviewing and enhancing patient motivation to change is the most effective focus in preparing patients for recovery.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Communicate one can use substance for their stress relieving effect', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Focus on change in the patient motivation probably has the best impact', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Persons with substance-related problems can recover without formal treatment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Communicate that substance use is a problem not related to individual weakness', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 67-year-old woman was brought to a hospital due to progressive deterioration of memory and language ability in the last two years. Her son reports that she could not stay at home, wandering on the street and often miss to return to home. During examination, she is alert, has memory problem and talks alone appearing as if discussing with someone. What is the most likely outcome of treating this patient?',
                'answer' => 'D. Behavioral control with delaying of cognitive deterioration',
                'explanation' => 'Dementia is progressive; treatment aims at managing behavioral symptoms and delaying further cognitive decline, not reversing the condition.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Peaceful death within a short period of time', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Eventual full return to pre morbid level of functioning', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Eventual partial return of premorbid level of functioning', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Behavioral control with delaying of cognitive deterioration', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 50-year-old dementia patient was admitted to a hospital. On assessment he had forgetfulness, fluctuating mood and impaired decision making ability. His son is struggling to prevent him from removing the IV line. What is the most expected immediate outcome to be achieved after hours of intervention?',
                'answer' => 'B. Reduced disturbance',
                'explanation' => 'For a patient repeatedly pulling at the IV line, the immediate expected outcome is reduced agitation/disturbance (patient does not remove the line).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Improved memory', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Reduced disturbance', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Reduced mood fluctuation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Improved ability to make own decision', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse who is working as a ward head in a hospital developed annual plan with hospital staff teams. However, they failed to achieve the plan because of inability of mobilizing the human and material resources from the hospital. What is the most likely management function that causes low achievement of this ward?',
                'answer' => 'B. Organizing',
                'explanation' => 'Organizing is the management function that involves mobilizing and allocating human and material resources to implement the plan.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Planning', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Organizing', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Directing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Controlling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A university board assigned a committee in order to review curriculum vitae of applicants for a managerial position as president of a university. The committee understands that an applicant is experienced in analyzing the external environment of institutions and engaging in problem solving activities that can bring major changes. What is the most appropriate managerial skill the applicant had based on this scenario?',
                'answer' => 'B. Conceptual Skill',
                'explanation' => 'Analyzing the external environment and solving unstructured problems that bring major change requires the conceptual skill of a manager.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Technical Skill', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Conceptual Skill', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Human relation Skill', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Communication skill', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A Head of the health center and planning team decided to develop a plan. The planning team developed a plan which will be used in case when unexpected problems and events occurred even if the health center developed its annual plan. What is the most appropriate type of planning developed by the team?',
                'answer' => 'D. Contingency planning',
                'explanation' => 'A plan prepared for unexpected problems and events that arise despite the annual plan is a contingency plan.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Strategic planning', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Tactical planning', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Operational planning', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Contingency planning', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A newly appointed head of the health center had discussion with catchment kebele leaders to identify real health problems that occurred in the community. The head identified trachoma as major health problem following poor latrine utilization though they have constructed latrine. What would be the most appropriate good care delivery approach used by the head?',
                'answer' => 'C. People-centered primary care',
                'explanation' => 'Engaging the community to identify and solve its own health problems through primary care services is a people-centered primary care approach.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Disease control programs', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Conventional care in clinics', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'People-centered primary care', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Conventional care in referral hospitals', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The CEO of a hospital performed a situational analysis to improve the health service delivery process. The process was done using the service regulations and consistent discussion with community members in the catchment area. What is the most likely health service building block focused by the CEO?',
                'answer' => 'A. Governance',
                'explanation' => 'Using service regulations and engaging the community in setting the direction of the health system reflects the leadership and governance building block.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Governance', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Financing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Human resource', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Service delivery', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Head of a health center lead a staff meeting on the issue of improving latrine utilization of the community in the catchment area. Participants of the meeting arrived at their own conclusion and stated that the head frequently relinquish responsibility and had minimal involvement in this activity. What is the most likely leadership style the head used?',
                'answer' => 'C. Laissez faire leadership',
                'explanation' => 'A leader who relinquishes responsibility and has minimal involvement in decision making is demonstrating laissez-faire leadership.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Authoritarian leadership', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Democratic leadership', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Laissez faire leadership', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Transformational leadership', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An experienced public health expert comes to Ethiopia from abroad and wants information about the current health delivery system of the country. During their discussion, the woreda health manager explained about the current health care tier system used by the nation. What is the most likely explanation expected from the manager?',
                'answer' => 'D. Specialized Hospital serves 3.5-5.0 million people',
                'explanation' => 'In the Ethiopian three-tier system, the level three specialized hospital serves 3.5-5.0 million people.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ethiopia has four tiers system', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Primary hospital serves 15,000-25,000 people', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'General hospitals are grouped under tertiary level', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Specialized Hospital serves 3.5-5.0 million people', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A hospital board discusses with the management team on how to mobilize a resource to provide quality health service. They decided to improve income by collecting service cost from health care, diagnostic services, consultancies and trainings. What is the most likely part of health care financing reform used by the board?',
                'answer' => 'B. Revenue Retention',
                'explanation' => 'Collecting and retaining fees from services to finance hospital operations is the revenue retention scheme of health care financing reform.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Health Insurance', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Revenue Retention', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Fee Waiver System', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Exemption System', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The Ministry of health organized a review meeting with representatives of health professionals. On the meeting, nurses from different hospitals discussed on the difference between monitoring and evaluation but they could not reach an agreement. What is the most likely characteristic that differentiate the two concepts?',
                'answer' => 'A. Monitoring is continuous, whereas evaluation is periodic',
                'explanation' => 'Monitoring is a continuous tracking of activities, whereas evaluation is a periodic assessment of a program after its implementation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Monitoring is continuous, whereas evaluation is periodic', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Monitoring is intermittent, whereas evaluation is continuous', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Monitoring can be done after a project ends, but not evaluation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Monitoring used to have a lesson, whereas evaluation prevent distraction', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 28-year-old female patient was diagnosed with ovarian cancer and the oncologist decided the need for radiation therapy. The nurse in charge explained the risk of infertility secondary to radiation therapy. She refused radiation therapy and at the same time she had strong desire to have children. The procedure was done to save her life, she was cured of ovarian cancer and develop infertility. What ethical principle most likely forced the health care team action?',
                'answer' => 'B. Beneficence',
                'explanation' => 'Beneficence - doing the greatest good for the patient (saving her life) - is the principle that justified the life-saving procedure despite loss of fertility.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Autonomy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Beneficence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Justice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Non-maleficence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 28-year-old female patient was admitted to surgical ward with ovarian cyst. The preoperative assessment identified hepatitis B infection. To prevent professionals, a nurse in charge communicated with all health care providers who might take care of the patient. The patient volunteered to share information about diagnosis and blood screening finding. What principle is most likely at risk of violation?',
                'answer' => 'B. Confidentiality',
                'explanation' => 'Sharing a patient diagnosis with all health care providers without a need-to-know basis puts the principle of confidentiality at risk of violation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Advocacy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Confidentiality', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Informed Consent', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Privacy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient refused blood transfusion irrespective of repeated counseling by the nurse in charge. What is the most appropriate legal framework in dealing with this patient?',
                'answer' => 'C. Have written consent and let him go',
                'explanation' => 'A patient who competently refuses treatment must have the refusal documented in writing (consent form for refusal) before being discharged.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Continue patient resuscitation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Take verbal consent and let him go', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Have written consent and let him go', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Look for family permission and let him go', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 32-year-old female patient came to hospital with sudden onset of sharp knife like chest pain accompanied by her family. On assessment, she pronounced dyspnea and central cyanosis. The physician and the nursing team in charge performed emergency surgery. The patient and her family presented the case to court because she developed iatrogenic pleural effusion as complication. What nursing action most likely prevents accusation?',
                'answer' => 'B. Take consent',
                'explanation' => 'Obtaining informed consent before the emergency surgery explains the risks and prevents accusations afterward.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Keep fidelity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Take consent', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Keep Veracity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Assess patient capacity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An experienced nurse, who was not happy with the working environment, accepted a 56-year-old male patient that came with complaint of joint pain. The nurse looks at the eye of the patient, listens and feels the pain of the patient. The nurse touches the patient shoulder while teaching and reassuring him about the case. The patient was happy with nurse approach. What is the most likely principle of compassion the nurse lacks?',
                'answer' => 'A. Affection',
                'explanation' => 'The nurse shows attention, acceptance and acknowledgement, but genuine warmth/affection is the element of compassionate care that appears to be missing.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Affection', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Attention', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Acceptance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Acknowledgement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 32-year-old female patient came to health center for wound care. A nurse in charge provided the wound care. The patient developed infection and referred to a hospital. In the hospital, she got treated and cured. After six years, she is informed that the infection she developed in the health center was due to inappropriate dressing. The patient filed malpractice act against the nurse in health center and prosecuted the nurse for malpractice act. What is the first thing the nurse attorney should have as a defense?',
                'answer' => 'D. Statute of limitations',
                'explanation' => 'The malpractice action filed six years after the incident is barred by the statute of limitations, which is the first defense to raise.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assumption of risk', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Comparative negligence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Contributory negligence', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Statute of limitations', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 30-year-old nurse was working in a hospital oncology unit. Every day, he cares for patients from different parts of Ethiopia by respectful and dignified manner. Every day he tried to maintain the provision of dignified care. What principle of respectful care helps to achieve nurse dream?',
                'answer' => 'A. Recognize diversity and individual uniqueness',
                'explanation' => 'Providing respectful, dignified care to patients from diverse backgrounds is built on recognizing diversity and each person uniqueness.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Recognize diversity and individual uniqueness', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Uphold responsibility to shape care and support service', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Communicate with individuals in a meaningful way to them', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Value workplace culture that promotes respect for everybody', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 28-year-old nurse has been doing every routine nursing activity using nursing process. The nurse also participates in monitoring activities at her institution that improve quality of nursing practice, in order to keep her knowledge base and skills, and current practice with the guidelines, statutes, rules and regulations. What is the most likely nursing law that this nurse is practicing?',
                'answer' => 'B. The standards of practice',
                'explanation' => 'Practicing according to accepted guidelines, rules and regulations that define the level of care reflects adherence to the standards of practice.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The scope of nursing practice', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The standards of practice', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The nursing policy statements', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The position statements', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse working in a medical ward administered drug intramuscularly that should have been given through the vein. Another nurse working in the same ward reported the medication administration error to the director. What is the first thing the nurse director should do?',
                'answer' => 'D. Direct confrontation and supervision',
                'explanation' => 'The director should first confront the nurse directly and investigate/supervise the incident to establish facts before further actions.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Disclose verification', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Confidential verification', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Report to ethical committees', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Direct confrontation and supervision', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 58-year-old female patient was on screening for breast cancer. The patient is worried about her diagnosis and fate of her family. She does not want to hear bad news. The nurse in charge is worried about how to disclose the diagnosis of metastatic breast cancer to the patient. What is the most likely condition that worried the nurse?',
                'answer' => 'B. Contrast between veracity and nonmaleficence',
                'explanation' => 'Telling the truth about the cancer (veracity) may cause the patient psychological harm (nonmaleficence), creating the ethical dilemma.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Contract between confidentiality and autonomy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Contrast between veracity and nonmaleficence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Contrast between beneficence and justice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Contrast between autonomy and veracity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At the end of the year rotavirus vaccination coverage in the district was found to be 16%. What is the most likely research problem needed to study in the district?',
                'answer' => 'D. Factors influencing low rotavirus vaccination coverage among under-five children in a district',
                'explanation' => 'With a low coverage of 16%, the research problem is to identify the factors influencing the low rotavirus vaccination coverage in the district.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Expected rotavirus vaccination coverage for under-five children', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Availability of rotavirus vaccination for under-five children', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rotavirus vaccination coverage among under-five children', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Factors influencing low rotavirus vaccination coverage among under-five children in a district', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A researcher conducted a survey on trachoma among under-five children in a district. Then, the researcher wants to set appropriate objectives. What is the most likely specific objective of this research?',
                'answer' => 'D. To determine factors associated with trachoma among under-five children',
                'explanation' => 'A specific objective that describes an action with measurable variables is to determine the factors associated with trachoma among under-five children.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To study the prevalence of trachoma among under-five children', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To appreciate the prevalence of trachoma among under-five children', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To understand associated factors of trachoma among under-five children', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To determine factors associated with trachoma among under-five children', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A researcher wants to conduct a study among 867 samples of households to determine access to safe water supply in a district. The district has 10,000 households, of which 20% are from urban and 80% from rural households. What is the most likely sampling technique the researcher will use?',
                'answer' => 'B. Stratified sampling',
                'explanation' => 'Dividing households into urban and rural strata and sampling from each is stratified sampling, appropriate when the population has distinct subgroups.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Systematic sampling', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Stratified sampling', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Multi-stage sampling', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Simple random sampling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse working in ART clinic of a hospital wants to summarize CD4 T cell counts for 13 HIV positive patients who were treated with highly active antiretroviral therapy (HAART) for the last 6 months. Their CD4 T cell counts were 230, 205, 313, 207, 227, 245, 173, 58, 103, 181, 105, 301 and 169. Calculate the median CD4 T cell counts of these HIV positive patients?',
                'answer' => 'C. 205',
                'explanation' => 'Sorted values: 58, 103, 105, 169, 173, 181, 205, 207, 227, 230, 245, 301, 313. The median (7th of 13 values) is 205.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '173', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '181', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '205', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '207', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A researcher assessed the severity of diarrhea among under-five children: 47% had mild diarrhea, 36% moderate diarrhea and 17% severe diarrhea. Finally, the researcher wants to present the data in graphs. What is the most likely type of graph to be used by this researcher?',
                'answer' => 'A. Bar graph',
                'explanation' => 'Bar graphs are used to display categorical data such as the severity classes of diarrhea.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bar graph', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Line graph', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Histogram', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ogive curve', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse working in a district with a total population of 45,000. In the area, there was an epidemic of acute watery diarrhea (AWD) that lasts for three consecutive weeks. The nurse observed 26 cases in the 1st week, 10 cases in 2nd and 5 cases in the 3rd week and 4 deaths over the three weeks. Calculate attack rate of AWD over the three weeks?',
                'answer' => 'B. 91.1 AWD cases per 100,000 people at risk',
                'explanation' => 'Attack rate = (total cases / population at risk) x 100,000 = (26+10+5 = 41 cases / 45,000) x 100,000 = 91.1 per 100,000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '89 AWD cases per 100,000 people at risk', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '91.1 AWD cases per 100,000 people at risk', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '578 AWD cases per 100,000 people at risk', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '333 AWD cases per 100,000 people at risk', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse was assigned in a woreda health office where immigration and out migration of the people is high from different parts of the country. Monthly health report of the office indicated that tuberculosis incidence is stable. But, the prevalence of tuberculosis increased highly in the woreda. What is the most likely reason for increment of tuberculosis patients in the woreda?',
                'answer' => 'C. Out-migration of healthy people',
                'explanation' => 'When healthy people migrate out while TB patients remain, the denominator shrinks and the prevalence rises although incidence stays stable.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Out-migration of cases', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Improved cure rate of disease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Out-migration of healthy people', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'High case-fatality rate from disease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The nurse wants to test whether the mean age of adults who visited the youth friendly service is not different from 25 years. The nurse took sample of 196 adult patients from population. The mean age of sampled adults was 20 years and the given population standard deviation was 6 years. What is the most appropriate statistical test used for the given hypothesis?',
                'answer' => 'D. Standard normal Z-test',
                'explanation' => 'With a known population standard deviation and a large sample (n=196) testing a single mean against a value, the standard normal (Z) test is used.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Paired t-test', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Student t-test', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Chi-square test', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Standard normal Z-test', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A nurse works in a district at which most of the communities cannot read and write. He delivered health education program on how prevent diarrheal disease on the community of the district. When the nurse delivers health education session, he used locally spoken words and local proverbs. What is the most likely health education principle applied by the nurse?',
                'answer' => 'D. The health educator has to adjust his talk and action to suit the group',
                'explanation' => 'Adapting the message to locally spoken words and proverbs shows that the health educator adjusts communication to suit the target group.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Health education aims at change of behavior', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Health Education is based on scientific findings', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The health educators have to make themselves acceptable', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The health educator has to adjust his talk and action to suit the group', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The Health Professional Competency Assessment and Licensure Directorate of the Ministry of Health assigned a team to conduct an evaluation of a training program in relation to program objectives. What is the most likely curriculum evaluation model used by the team?',
                'answer' => 'B. First-generation model',
                'explanation' => 'The objectives-based evaluation (Tyler model), which assesses a program against its stated objectives, is the first-generation curriculum evaluation model.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Second-generation model', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'First-generation model', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Third-generation model', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fourth-generation model', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 24-year-old pregnant woman with gestational age of 30 weeks came to ANC clinic with a chief complaint of small fetal size. On assessment, a nurse found a mother has a problem of dietary intake and weight. Then, the nurse told the mother about the possible outcome of the fetus. What is the most likely outcome of the fetus in this scenario?',
                'answer' => 'A. Birth of infant with low weight for gestational age',
                'explanation' => 'Poor maternal nutrition with a small fetus suggests intrauterine growth restriction, resulting in a low-birth-weight baby for gestational age.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Birth of infant with low weight for gestational age', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Birth of infant with large weight for gestational age', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Birth of infant with normal weight for gestational age', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Birth of infant who initiates breast feeding successfully', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A four-year-old child came to a health facility with a chief complaint of abdominal pain and irritability followed by fatigue, anorexia, anemic manifestations, gait disturbance and slurred speech. During history taking, the mother claims that the baby was frequently playing using wires and metallic objects. What is the most likely cause of poisoning to this child?',
                'answer' => 'A. Lead',
                'explanation' => 'Abdominal pain, anemia, gait disturbance and encephalopathy in a child exposed to wires/painted metallic objects is classic lead poisoning.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lead', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Arsenic', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cyanide', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mercury', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 29-year-old woman had fever and visited the nearby health center. The health care provider on duty at that day was very busy and shouted at her, "Do you want us to waste our time for a mild fever? Come back when we are less busy." She did not like being shouted at. Since then, she never visited the health center even if she is sick. What is the most likely behavior motivator for the woman?',
                'answer' => 'D. Attitudes',
                'explanation' => 'A negative experience shaped her attitude toward health care, and attitudes are enduring motivators of behavior toward an object or service.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Norms', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Values', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Belief', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Attitudes', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An epidemic investigation team in the regional health bureau found an epidemic disease in a community. The investigators found that the disease occurred due to consumption of contaminated community water supply and the disease has an epidemic curve with a wide peak. What is the most likely type of epidemic in this community?',
                'answer' => 'D. Continuous common source epidemic',
                'explanation' => 'Illness from a continuing source (contaminated community water) with an epidemic curve showing a wide plateau peak is a continuous common source epidemic.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mixed epidemic', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Progressive epidemic', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Point source epidemic', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Continuous common source epidemic', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Ministry of health of Ethiopia wanted to get epidemiologic data for decision making purpose. Based on the situation, the Ministry decided to use sentinel surveillance and wanted to use reports for surveillance purpose. What is the most likely source of report to be used by the ministry?',
                'answer' => 'C. Pre-arranged sample of reporting sources about all cases',
                'explanation' => 'Sentinel surveillance relies on reports from a pre-arranged representative sample of selected reporting sites about all selected conditions.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Solicit reports of diseases gained from professionals', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Report sent by professionals with a known set of rules', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pre-arranged sample of reporting sources about all cases', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Report sent about a disease when it reaches to epidemic level', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Nurses working in a health center were assigned to give school health service. During designing training, the nurses disagreed on the importance of school health services to the students and for teaching learning process. What is the most likely importance of school health to be mentioned by the nurses?',
                'answer' => 'C. Providing a healthy and safe environment in all-round',
                'explanation' => 'School health services promote a healthy and safe school environment, which directly supports the learning process of students.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Helping to build and use of educational facilities', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Making teachers and students anxious about disease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Providing a healthy and safe environment in all-round', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Treating communicable and non-communicable disease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse who was assigned as member of malaria epidemic management team wanted to use a permanent measure to remove the mosquito breeding site with the participation of the villagers in the woreda. What is the most appropriate vector control method to be used by the team?',
                'answer' => 'C. Drainage of stagnant water',
                'explanation' => 'Removing mosquito breeding sites by draining stagnant water with community participation is an environmental (permanent) vector control measure.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Indoor residual spraying', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Use of window screens', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Drainage of stagnant water', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Use of insecticide treated bednet', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Members of rural community in a district asked a nurse about how to keep the safety of our water for drinking. A nurse wanted to instruct the community about the most cost effective and reliable method of disinfecting water at household level. What is the most likely water treatment technique instructed by the nurse?',
                'answer' => 'D. Chlorination of water',
                'explanation' => 'Household chlorination is a low-cost, reliable and effective method of disinfecting drinking water at the household level.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cloth filtration', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Boiling of water', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Home Candle Filters', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Chlorination of water', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A nurse collected a package of disposal needles, syringes and scalpels from care provision rooms. Then, the collected waste was transported for the proper disposal in the facility. What is the most appropriate disposal technique for this waste?',
                'answer' => 'C. Incineration',
                'explanation' => 'Infectious sharps and pathological waste are appropriately disposed of by high-temperature incineration.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Boiling', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Autoclaving', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Incineration', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Chemical disinfection', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A three-month-old child came with his mother to under-five children OPD with the compliant of diarrhea for three days. During history taking, the mother claims that "this disease might associate with my practice of giving only breastmilk and also he cried a lot now. I think the milk is not enough, it is better to start giving a complementary food". Then, the nurse wants to advice a woman about breast feeding. What is most likely feeding advice for this mother?',
                'answer' => 'C. Continue exclusive breastfeeding until six months',
                'explanation' => 'An exclusively breastfed three-month-old should continue exclusive breastfeeding until six months; complementary food is only introduced thereafter.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Continue breastfeeding until 2 years', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Use good positioning and attachment techniques', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Continue exclusive breastfeeding until six months', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Have to empty one breast before switching to the other', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 12-year-old male child who came to town by a child trafficker frequently asked for help. During the interview, the child claims that he does not have any relatives and frequently abused by the gangs in the street. What is the most likely priority intervention for this child?',
                'answer' => 'C. Attach the child to credible children home care providers',
                'explanation' => 'A trafficked, abused, homeless child must first be placed in the care of a credible child protection/shelter organization to ensure safety.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Look for possibilities to reunite with his families', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Reassure the child about availability of health facility', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Attach the child to credible children home care providers', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Provide street based health education on personal hygiene', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 24-year-old patient came to adult OPD with compliant of polyphagia, polydipsia and polyuria. On history, the patient reported that "previously a doctor told me that I have diabetes but I am not taking drug till now because I believe God can cure me soon". However, the clinical and lab finding indicate the worsening of the patient condition and he needs to start insulin injection. What is the most appropriate health education to influence his behavior?',
                'answer' => 'A. Educate him about indication of medication use',
                'explanation' => 'Education on the medical indication and importance of insulin for his worsening diabetes is the appropriate way to influence adherence while respecting his beliefs.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Educate him about indication of medication use', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Tell him about the consequences of resisting medication', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Educate him about use of medication despite God help', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Encourage him to practice spiritual action without use of drugs', 'is_correct' => 0],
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
        $this->command->info('Nursing Licensure Exam (2020) created with ' . count($questions) . ' questions.');
    }
}
