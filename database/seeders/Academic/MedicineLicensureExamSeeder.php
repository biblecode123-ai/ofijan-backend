<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicineLicensureExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10101;
        $courseId = 1002;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id') ?? 2;
        $mediDeptId = DB::table('departments')->where('topic_name', 'Medicine')->whereNull('deleted_at')->value('id');

        if (!$mediDeptId) {
            $this->command->error('Medicine department not found!');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            'id' => $courseId,
            'code' => 'MED-502',
            'name' => 'Medicine Licensure Exam Preparation (2020)',
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('course_department')->insertOrIgnore([
            'course_id' => $courseId,
            'department_id' => $mediDeptId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Created/verified course: Medicine Licensure Exam Preparation (MED-502).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Medicine Licensure Examination (Megabit 2012/March 2020)',
            'description' => 'Ethiopian Health Professionals Licensure Examination - Medicine, Megabit 2012/March 2020, Part Two, Booklet 016, Subject Code 06. 100-item MCQ (73 fully recovered from scanned source).',
            'category_id' => $categoryId,
            'department_id' => $mediDeptId,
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
                'question_text' => 'A 25-year-old female patient who came from low land area and relatively healthy before four days presented with headache, high grade fever and vomiting of two days and confusion of six hours duration. Her vital signs were: BP=90/60 mmHg, PR=120/min, RR=30/min and Temperature=39 C. There is icteric sclera and pale conjunctiva on examination. Her RBS was 40 mg/dl. Malaria RDT result showed plasmodium falciparum positive. What is the first line management?',
                'answer' => 'C. Artesunate IV',
                'explanation' => 'Severe/complicated falciparum malaria (cerebral, hypoglycemia, jaundice) is treated with intravenous artesunate as first-line therapy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Quinine IV', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Artemether IM', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Artesunate IV', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Artemether lumefantrine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 75-year-old male patient was brought to emergency with sudden onset of loss of consciousness of 3 hours duration. The vital signs are BP: 190/100 mmHg, PR: 52, and RR 30/min. He moans, opens his eyes and withdraws to pain. His right side pupil is mid dilated and sluggish. RBS: 60 mg/dl and the physician ordered CT scan for further investigation. What is the most likely brain CT scan finding in this patient?',
                'answer' => 'D. Midline shift',
                'explanation' => 'Sudden loss of consciousness with hypertension, bradycardia and a mid-dilated sluggish pupil indicates uncal herniation from an acute intracranial bleed with mass effect - visible as midline shift on CT.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Minimal parietal hemorrhage', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Chronic ischemia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Lacunar stroke', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Midline shift', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 68-year-old female patient was brought to emergency department after she became non-communicative. On evaluation, her vital signs are within normal range. She had snoring and excessive oral secretion. She was producing incomprehensible sound, can open her eyes with painful stimulus and decorticate posturing. Pupils are mid size and reactive bilaterally. What is the most likely cause of the neurologic state of the patient?',
                'answer' => 'A. Supratentorial lesion',
                'explanation' => 'Decorticate posturing with bilaterally reactive pupils localizes the lesion to the supratentorial (cerebral hemisphere) area above the midbrain.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Supratentorial lesion', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Metabolic derangement', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hypoperfusion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Tumor bleeding', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with chronic liver disease presented with disturbed sleep pattern and confusion of recent onset. On assessment, no signs of peritonism were found. What is the most likely diagnosis in this case?',
                'answer' => 'B. Hepatic encephalopathy',
                'explanation' => 'Alteration in sleep-wake cycle followed by confusion in a chronic liver disease patient is characteristic of hepatic encephalopathy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Spontaneous bacterial peritonitis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hepatic encephalopathy', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Cerebral hypo-perfusion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Uremia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 34-year-old female patient was presented with abnormal body movement of all extremities with drooling of saliva and tongue biting of 3 hours. She had still birth 3 weeks ago. BP 130/80 mmHg, PR: 112 beats/min, and Temperature: 38.3 C. Laboratory results showed WBC: 20,000, and urinalysis: glucose +2 and protein +1. What is the most appropriate management in this case?',
                'answer' => 'A. Magnesium sulphate',
                'explanation' => 'Generalized convulsions in a recently post-partum woman (after stillbirth) indicate (postpartum) eclampsia; magnesium sulphate is the treatment of choice.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Magnesium sulphate', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Sodium valproate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Diazepam', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Antibiotics', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient sustained chest trauma and developed hemothorax. What is the most likely source of bleeding in this case?',
                'answer' => 'B. Intercostal arteries',
                'explanation' => 'After chest wall trauma, hemothorax most commonly results from bleeding of the intercostal vessels injured by rib fractures.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Internal mammary arteries', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Intercostal arteries', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Superficial veins', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Great vessels', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with blunt abdominal trauma was found to have free fluid in Morrison pouch on ultrasound. The patient is hemodynamically unstable despite fluid resuscitation. What is the most appropriate management for the patient?',
                'answer' => 'A. Do laparotomy',
                'explanation' => 'Free intraperitoneal fluid with hemodynamic instability in blunt abdominal trauma is an indication for immediate emergency laparotomy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Do laparotomy', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Initiate inotropic agents immediately', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Have abdominal CT to know extent of injury', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Give 2-3 liters of crystalloid till BP is corrected', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 38-year-old female was injured and had bleeding from the head and ear after she was hit with stick while fighting two days back. On evaluation, GCS was 12/15 and there is 2 cm x 4 cm deep scalp laceration over the right parietal area with bony crepitus. On brain CT, there is depression of the skull more than its thickness beneath the wound area and hemorrhagic contusions with small pneumocephalus. What is the most likely indication for neurosurgical intervention in this patient?',
                'answer' => 'C. Depressed skull fracture',
                'explanation' => 'A compound depressed skull fracture depressed more than the full thickness of the skull is an indication for surgical elevation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Basal skull fracture', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Altered mental status', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Depressed skull fracture', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Presence of pneumocephalus', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old male patient sustained injury after falling down from a 10 m height while working at a construction site. He was unconscious for 30 minutes before arrival to the emergency room. On physical examination: BP=179/98 mmHg, PR=62/min, GCS 14/15, and sluggish right side pupil. Skull CT scan shows biconvex lesion over the right temporo-parietal region. What is the most appropriate indication for surgical intervention in the patient?',
                'answer' => 'D. Raised intracranial pressure',
                'explanation' => 'A biconvex (epidural) hematoma with mass effect producing pupillary change indicates raised intracranial pressure requiring surgical evacuation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Presence of decreased GCS', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Initial loss of consciousness', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Presence of subdural hematoma', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Raised intracranial pressure', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An offender lit a 45-year-old male patient over his head with stick and the patient lost his consciousness two hours later and was brought to the emergency room. On evaluation: BP=105/60 mmHg, PR=78/min and weak, RR=17/min and irregular. He flexes to pain. What is the calculated mean arterial pressure in this patient?',
                'answer' => 'C. 75 mmHg',
                'explanation' => 'MAP = (SBP + 2 x DBP) / 3 = (105 + 2(60)) / 3 = 225 / 3 = 75 mmHg.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '90 mmHg', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '82.5 mmHg', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '75 mmHg', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '45 mmHg', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 67-year-old male patient was brought to the emergency room with a complaint of weakness of all extremities after falling down while riding a horse two days back. He was referred to a neurosurgery center with C-collar applied. On examination, power was 2/5 and 4/5 on upper and lower extremities respectively. C-spine lateral x-ray shows anterior displacement of C-2 over C-3. What is the most likely type of injury in this case?',
                'answer' => 'C. Hyperflexion',
                'explanation' => 'Anterior displacement of a cervical vertebra on the one below is produced by severe hyperflexion injury (bilateral facet dislocation).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vertical compression', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hyperextension', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hyperflexion', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Rotational', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A four-year-old male child was presented to the EOPD with a history of sudden onset of cough and shortness of breath for two hours. On evaluation, PR=134/min, RR=50/min, SPO2=85% with room air, and there is wheeze on auscultation. Chest x-ray revealed right side hyperinflation of the lung. What is the most likely diagnosis?',
                'answer' => 'B. Foreign body aspiration',
                'explanation' => 'Sudden onset of cough and dyspnea with unilateral lung hyperinflation on x-ray strongly suggests foreign body aspiration in a toddler.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Severe Bronchial asthma', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Foreign body aspiration', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Acute bronchiolitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Croup', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A four-year-old female child was brought to emergency room by ambulance from a health centre. She had vomiting, diarrhea and fever for two days duration. On physical examination: PR=146/min and weak, RR=50/min, T=38 C, Wt.=20 kg. There were sunken eyeballs, and cold extremities and she was confused. She started on IV fluid 400 ml over one hour, but the vital signs are not changed. What is the most likely cause of the patient condition?',
                'answer' => 'B. Hypovolemic shock',
                'explanation' => 'Signs of poor perfusion (weak rapid pulse, cold extremities, confusion) not correctable with the initial fluid bolus indicate hypovolemic shock from the severe losses.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Severe dehydration', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hypovolemic shock', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Obstructive shock', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sepsis syndrome', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A previously healthy three-year-old child was brought by his mother after he had frequent loose stools and five episodes of vomiting of ingested matter over 12 hours. He has cold mottled skin, with PR of 148/min with sinus tachycardia. His skin became warmer and capillary refill was < 3 sec after he took 20 ml/kg normal saline over 10 minutes. Despite the treatment provided, the child suddenly arrested and CPR was initiated. What is the likely cause of the arrest?',
                'answer' => 'D. Hypokalemia',
                'explanation' => 'Large diarrheal and vomiting losses deplete potassium; sudden cardiac arrest in a rehydrated gastroenteritis patient is most likely from hypokalemic arrhythmia.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Congenital heart disease', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sepsis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Respiratory failure', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hypokalemia', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 13-year-old male patient was on follow up at a psychiatric clinic for mood disorder and taking Amitriptyline 50 mg PO daily. His friends brought him to the emergency after one episode of focal seizure, and loss of consciousness. On examination, BP=180/90 mmHg, PR 136/min, RR=32/min, T=39 C, he is confused and restless. ECG shows wide QRS complex tachycardia. What is the most appropriate management for this child?',
                'answer' => 'A. Initiate Sodium bicarbonate',
                'explanation' => 'Wide QRS tachycardia with seizures and confusion in a tricyclic antidepressant (amitriptyline) overdose is treated with IV sodium bicarbonate.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Initiate Sodium bicarbonate', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Initiate Calcium Gluconate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Start on Propranolol', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Initiate Phenytoin IV', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 14-year-old known CRVHD patient, who is on follow up taking Lasix and Spironolactone, came complaining palpitation and shortness of breath of two days duration. Apical heart rate is 180/min irregularly-irregular and BP=110/80 mmHg. ECG shows narrow complex QRS with absent p-waves. What is the most appropriate management for the patient before referral?',
                'answer' => 'A. Digoxin PO',
                'explanation' => 'Atrial fibrillation with rapid ventricular response in a patient with heart failure is controlled with digoxin, which slows AV conduction without worsening failure.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Digoxin PO', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Metoprolol IV', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Amiodarone PO', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dopamine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A seven-year-old male child, who has been having palpitation and shortness of breath for two days, collapsed at the triage while being evaluated. On evaluation, the child is not breathing and central pulse is not palpable. What is the first most appropriate intervention for this child?',
                'answer' => 'D. Initiate chest compression',
                'explanation' => 'In cardiac arrest (no breathing, no central pulse), high-quality chest compressions must be started immediately as the first step of CPR.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Start ventilation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Open the airway first', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Put on high flow oxygen', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Initiate chest compression', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A patient presented with a corneal infiltrate; laboratory examination of the infiltrate with KOH was positive. What is the most likely diagnosis?',
                'answer' => 'B. Fungal keratitis',
                'explanation' => 'KOH examination detects fungal filaments, so a KOH-positive corneal infiltrate confirms fungal keratitis.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bacterial keratitis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Fungal keratitis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Viral keratitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Toxic keratitis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient presented with inflammation of the eyelid involving the meibomian glands. There were whitish dandruff-like scales over the scalp and the skin behind the ears. What is the most likely diagnosis?',
                'answer' => 'A. Seborrheic blepharitis',
                'explanation' => 'Blepharitis associated with dandruff-like scaling of the scalp and retro-auricular skin is seborrheic (seborrheic dermatitis) blepharitis.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Seborrheic blepharitis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Bacterial blepharitis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Infestation blepharitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Allergic blepharitis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 33-year-old female came to OPD with tearing and foreign body sensation in the right eye for six years duration. She gets relieved of symptoms whenever she pulls out some of the ingrown eyelashes. On examination, she had three misdirected eyelashes rubbing the cornea and a linear tarsal conjunctival scarring. What is the most likely diagnosis of this patient?',
                'answer' => 'B. Trachomatous trichiasis',
                'explanation' => 'Misdirected eyelashes rubbing the cornea with underlying tarsal conjunctival scarring from trachoma define trachomatous trichiasis.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Trachomatous intense', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Trachomatous trichiasis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Trachomatous scarring', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Trachomatous folliculitis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A five-days-old neonate is presented with difficulty of breathing since birth characterized by increasing effort to breathe during mouth closure with chest retractions followed by cyanosis. This cycle is broken by crying and there is failure to pass a 6F catheter through the nose into the nasopharynx. What is the best appropriate investigation to confirm the diagnosis?',
                'answer' => 'C. Computed Tomography Scan',
                'explanation' => 'Failure to pass a nasal catheter with cyclic cyanosis indicates bilateral choanal atresia; CT scan of the nose is the best investigation to confirm the diagnosis.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Magnetic Resonance Imaging', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Lateral neck x-ray', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Computed Tomography Scan', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Flexible laryngoscopy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 50-year-old male patient presented with progressive and persistent hoarseness of voice for six months duration. He has dyspnea on mild exertion and has been smoking about ten cigarettes per day for the last ten years. What is the most appropriate initial investigation?',
                'answer' => 'A. Head & neck CT scan',
                'explanation' => 'Persistent hoarseness in a smoker raises suspicion of laryngeal malignancy; a head and neck CT scan is the appropriate initial imaging investigation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Head & neck CT scan', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Positron emission tomography', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'PA chest X-ray', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Neck ultrasound', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient presented with sub mandibular swelling for five days duration and had difficulty in opening the mouth fully. Examination finding showed an indurated, tender and diffuse swelling of the floor of the mouth and a carious lower second molar tooth. What is the most likely diagnosis?',
                'answer' => 'A. Ludwig angina',
                'explanation' => 'Diffuse indurated swelling of the floor of the mouth with trismus from an infected lower molar is Ludwig angina.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ludwig angina', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Infected ranula', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Inflamed branchial cyst', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pyogenic lymphadenopathy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 21-year-old patient came with a complaint of dental pain after taking cold and sweet foods for one week duration. The pain is relieved immediately on avoiding the aggravating factors. On examination there are cavities of multiple teeth. What is the most likely diagnosis?',
                'answer' => 'B. Reversible pulpitis',
                'explanation' => 'Pain provoked by cold/sweet stimuli and relieved when the stimulus is removed indicates reversible pulpitis.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Scurvy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Reversible pulpitis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Necrotizing gingivitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Acute apical periodontitis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 31-year-old patient came with a chief complaint of tooth pain for one-week duration. The pain is spontaneous and persists even after removal of cold or hot stimulus. Radiographic evidence showed radiolucencies on the occlusal surface of second molar extending in to the canal. What is the most appropriate treatment option recommend?',
                'answer' => 'B. Root canal treatment',
                'explanation' => 'Persistent spontaneous pain with caries extending into the pulp canal indicates irreversible pulpitis, which requires root canal treatment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Temporary filling', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Root canal treatment', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Scaling and root planning', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Analgesic and oral hygiene', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 22-year-old female presented with pain in the left lower posterior jaw. On history, she had fever and limitation in mouth opening for five days duration. On physical examination she has swollen red tender gingival pad around unerupted lower third molar area and associated lymphadenopathy. What is the most likely diagnosis?',
                'answer' => 'A. Pericoronitis',
                'explanation' => 'Painful swollen gingival tissue around a partially erupted third molar with trismus and lymphadenopathy is pericoronitis.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pericoronitis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Peritonsillar abscess', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sublingual space abscess', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Submandibular space infection', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 45-year-old female known diabetic patient for the last seven years came with complaint of sub mental swelling and difficulty of breathing associated with low-grade fever for five days. On physical examination there is firm brownish bilateral swelling of submandibular, sublingual and submental spaces and a decayed lower third molar tooth. What is the most appropriate management?',
                'answer' => 'B. Secure the airway, drainage, antibiotics and treat the offending tooth',
                'explanation' => 'Ludwig angina in a diabetic needs securing the airway, surgical drainage, antibiotics and removal of the offending tooth.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Secure the airway, antibiotic administration and extraction of the offending tooth', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Secure the airway, drainage, antibiotics and treat the offending tooth', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Antibiotic administration and extraction of the offending tooth', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Surgical drainage and antibiotic administration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 21-year-old female patient came to emergency OPD with a complaint of falling down accident from stairs. Her past medical history is unremarkable. On clinical and radiographic examination, she had posteriorly displaced anterior segment of mandible with associated signs of respiratory distress. What is the most likely diagnosis?',
                'answer' => 'B. Bilateral parasymphysis fracture',
                'explanation' => 'Posterior displacement of the anterior mandibular segment with respiratory distress indicates bilateral parasymphysis fracture causing tongue fall.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bilateral angle fracture', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Bilateral parasymphysis fracture', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Bilateral condylar fracture', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bilateral body fracture', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 18-year-old patient came with a complaint of discoloration of right upper central incisor. He had history of trauma seven years back. He has also associated discharge from the vestibular area. On clinical examination the tooth is non vital and with a sinus tract. Periapical x-ray reveals round radiolucency over the root of right upper central incisor. What is the most likely diagnosis?',
                'answer' => 'A. Radicular cyst',
                'explanation' => 'A well-defined round periapical radiolucency on a non-vital traumatized tooth is a radicular (periapical) cyst.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Radicular cyst', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Dentigerous cyst', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Lateral periodontal cyst', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dermoid cyst', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 19-year-old second year University student is brought to the Emergency OPD by his dorm-mates late in the evening. He complains sudden onset of palpitation, feelings of shortness of breath, restlessness, sweating, and fear of dying. The duty physician reassured him and sent home. He is always in fear of another attack. He had multiple hospital visits with the same complaints since one year and has no history of substance abuse or other medical problem. What is the most likely diagnosis?',
                'answer' => 'C. Panic disorder',
                'explanation' => 'Recurrent unexpected panic attacks with persistent worry about having another attack for over one year is panic disorder.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Agoraphobia with panic attack', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Social phobia with panic disorder', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Panic disorder', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Panic attack', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient on treatment for depression developed blurring of vision. What is the most likely medication she has been taking?',
                'answer' => 'A. Amitriptyline',
                'explanation' => 'Blurred vision is an anticholinergic side effect of tricyclic antidepressants such as amitriptyline.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Amitriptyline', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Citalopram', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fluoxetine', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sertraline', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 42-year-old man was brought to the clinic by his family. He has lost interest in most activities in recent years and spends his days lying on his bed. Upon evaluation, he avoids eye contact, mumbles incomprehensibly and at times speaks at a high volume as if in a dialogue. What is the most likely diagnosis?',
                'answer' => 'C. Schizophrenia',
                'explanation' => 'Negative symptoms (avolition, social withdrawal) together with disorganized behavior and communication over years indicate schizophrenia.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Brief Psychotic Disorder', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Delusional Disorder', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Schizophrenia', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Schizophreniform Disorder', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 27-year-old widowed female was presented to OPD with complaints of difficulty in initiating and maintaining sleep and always has nightmares. She also experiences fear of dying and keeps her door partly open to let people get in case if she needs help. She could not stop thinking about the incident and has flash backs. Her illness dated back to one year after she has been involved in a car accident where many people died. Since then, she never crossed the place where the incident occurred. What is the most likely diagnosis?',
                'answer' => 'C. Post-Traumatic Stress Disorder',
                'explanation' => 'Re-experiencing (flashbacks, nightmares), avoidance, and hyperarousal lasting more than one month after a severe trauma indicate PTSD.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Acute Stress Disorder', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Adjustment disorder', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Post-Traumatic Stress Disorder', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Unspecified trauma and stress related disorder', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 50-year-old man with a history of heavy drinking for the past 20 years wants to quit alcohol by himself since he is motivated to be supported as outpatient. But he could not stand the irritability, jitteriness, insomnia and craving. He had history of abnormal body movement three years ago after he was arrested by police for a day. The physician requested base line investigation. What is the most appropriate next step in the management of this patient?',
                'answer' => 'D. Prescribe Benzodiazepine',
                'explanation' => 'Outpatient management of alcohol withdrawal, especially with a history of withdrawal seizures, uses benzodiazepines to control withdrawal symptoms and prevent seizures.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Advise him not to quit alcohol', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Prescribe an antiepileptic drug', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reassure and send him home', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Prescribe Benzodiazepine', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 15-year-old female from rural Ethiopia was presented with history of recurrent episodes of abnormal body movement lasting for 30-35 minutes. Witnesses report that she keeps her eyes tightly shut during the episodes and has no loss of bladder control, foaming or drooling of saliva. The episodes mostly occur when she is at the middle of an exam or during conflict with her parents. She has never sustained any bodily harm during the episodes. She appeared indifferent when asked about her symptoms but reported she has not been able to carry out her house chores because of them. Upon admission, she had one episode in which she was noted to be moving her extremities in a haphazard manner. All medical evaluations were non-revealing. Her cousin has a history of seizure disorder. What is the most likely diagnosis?',
                'answer' => 'A. Conversion Disorder',
                'explanation' => 'Stress-triggered episodes with eyes firmly shut, no injury, la belle indifference and non-convulsive semiology indicate conversion (psychogenic non-epileptic) disorder.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Conversion Disorder', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Generalized Tonic-Clonic Seizure', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Somatic Symptom Disorder', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Temporal Lobe Epilepsy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 30-year-old female presented to medical OPD with complaint of palpitation, significant weight loss and hot flashes for the past one month. On examination BP 130/90 mmHg, PR=120 bpm. She has visible anterior neck mass. What is the most appropriate ocular finding to reach the diagnosis?',
                'answer' => 'B. Lid retraction',
                'explanation' => 'In a patient with hyperthyroidism (neck mass, palpitation, weight loss, tachycardia), lid retraction is the classic ocular finding.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Red eyes', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Lid retraction', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Decreased light reflex', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Decreased visual acuity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At pediatric ward, a child was admitted for severe dehydration and malnutrition two days back. Ocular examination revealed conjunctival and corneal dryness. For what ocular condition is the patient at greatest risk?',
                'answer' => 'C. Corneal melting',
                'explanation' => 'Xerophthalmia from vitamin A deficiency with corneal dryness may progress to keratomalacia (corneal melting), the blinding ocular complication.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Permanent visual loss', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Conjunctival scarring', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Corneal melting', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Bitot spots', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 9-year-old boy complains difficulty to see the alphabets on the blackboard at school. He can read better from his exercise book. Parents were worried about his condition and brought him to pediatric OPD. What is the most likely diagnosis?',
                'answer' => 'A. Myopia',
                'explanation' => 'Difficulty seeing distant objects (blackboard) while near vision is preserved indicates myopia (short sightedness).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Myopia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hyperopia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Astigmatism', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Presbyopia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An asthmatic mother brought her one-year-old infant for his recurrent itchy skin rash since three months of age, which she tried to manage it at home. The physician wants to reach to the diagnosis through the criteria used in clinical practice for atopic dermatitis. Which finding is more suggestive to atopic dermatitis?',
                'answer' => 'A. Presence of dryness',
                'explanation' => 'Skin dryness (xerosis) with chronic itching is one of the core diagnostic features of atopic dermatitis in an infant.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Presence of dryness', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Presence of hyperlinear palm', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Presence of rash on extensors', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Presence of pityriasis alba', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 15-year-old girl came to OPD with predominantly papulopustular and few black and white tipped papules on her face and upper chest. What will be the best treatment option for this patient?',
                'answer' => 'A. Oral and topical antibiotics',
                'explanation' => 'Moderate papulopustular acne with comedones is treated with a combination of topical and systemic antibiotics.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Oral and topical antibiotics', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Oral antibiotics and Oral retinoids', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Oral and topical corticosteroids', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Oral corticosteroid and topical antibiotics', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At ART clinic, a patient came for HAART initiation. The patient chart shows the reason for HAART initiation is the presence of a certain dermatologic condition. What skin condition is most appropriate for initiation of HAART?',
                'answer' => 'D. Kaposi Sarcoma',
                'explanation' => 'Kaposi sarcoma is a WHO stage IV (AIDS-defining) condition, which is an indication for initiating HAART.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Seborrheic Dermatitis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Acute Retroviral Syndrome', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dermatomal Herpes Zoster Infection', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Kaposi Sarcoma', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A mother brought her 24-year-old son who has follow up at neurology referral clinic for developing skin lesion following change in his medication because his seizure was not controlled by the previous medication. Physical examination showed that he has morbilliform rashes on the trunk. What is the most likely cause of his skin condition?',
                'answer' => 'C. Carbamazepine',
                'explanation' => 'Morbilliform drug eruption is a recognized hypersensitivity reaction to the antiepileptic carbamazepine.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Phenytoin', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Fluoxetine', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Carbamazepine', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Amitriptyline', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Currently, Ethiopian health extension programs are being implemented to address primary health care services throughout the country. The recent report showed that there are performance differences between rural and urban residences. It was planned to conduct a household survey to investigate the effectiveness of the programs. Which sampling method will yield a valid representative data?',
                'answer' => 'B. Stratified random sampling',
                'explanation' => 'Stratified random sampling by residence (rural/urban) ensures each subgroup is represented, yielding valid representative data.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Simple random sampling', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Stratified random sampling', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Cluster random sampling', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Systematic random sampling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Woreda health office planned to scale up vital events registration in its all kebeles in 2020. Then, a research team was established to assess the status of vital registration and related challenges among the kebeles. What type of study design is appropriate to generate the data?',
                'answer' => 'C. Cross-sectional',
                'explanation' => 'Assessing the current status and challenges of vital registration across kebeles at one point in time is a cross-sectional study.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Case control', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cohort', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cross-sectional', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Ecological', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Obtaining adequate sample size is often a challenge in a research. Hence the researcher must consider relevant factors that would minimize the influence of the sample size. What factor should be considered to reduce variability due to the sampling method employed?',
                'answer' => 'C. Design effect',
                'explanation' => 'The design effect quantifies the increase in variance resulting from the sampling design (e.g., cluster sampling) and is used to adjust sample size.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Attrition rate', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Incomplete response', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Design effect', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Type of error', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A researcher planned to conduct a study on cancer screening service uptake and its associated factors among age >= 21-years-old women. What is the most appropriate data collection method?',
                'answer' => 'B. Face to Face interview',
                'explanation' => 'For community-based surveys, face-to-face interviews give the best response rate and data quality for such studies.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Self-administered interview', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Face to Face interview', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Telephone interview', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Postal mail interview', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a research study, participants were promised health care, meals, transportation fee and so on for their participation. The participants were also told that the study will be conducted for one year but to be continued for the coming one decade or more. What is the most likely abused ethical principle in the above case?',
                'answer' => 'D. Respect for persons',
                'explanation' => 'Providing excessive incentives and extending the study duration without proper informed consent undermine voluntary participation, violating respect for persons (autonomy).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Justice', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Beneficence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Malfeasance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Respect for persons', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A consecutive HIV/AIDS survey was conducted among sampled 1000 first year university students. At the first survey, 0 were HIV positive. At the second survey, new students were HIV positive and its cumulative incidence was 1%. What is the most likely interpretation of this finding?',
                'answer' => 'D. Risk of acquiring HIV/AIDS is 1% among first year students',
                'explanation' => 'Cumulative incidence measures the risk (probability) of developing a disease during a specified period - here 1% risk of acquiring HIV among first year students.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Being first year has 1% risk for HIV/AIDS', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Being first year has 1% burden for HIV/AIDS', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The burden of HIV/AIDS is 1% among first year students', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Risk of acquiring HIV/AIDS is 1% among first year students', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A nationwide case control study was done among fresh female university students on association of life skill training and academic dismissal. Odds ratio of 0.4 was reported for students who took life skill training compared with students who did not take. What is the most likely interpretation of this finding?',
                'answer' => 'B. The odds of dismissal is 0.6 times less likely in those who took life skill training than who did not',
                'explanation' => 'OR 0.4 means the odds of dismissal are 60% lower (reduction = 1 - 0.4 = 0.6) in students who took life skill training.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The odds of dismissal is 0.4 times less likely in those who took life skill training than who did not', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The odds of dismissal is 0.6 times less likely in those who took life skill training than who did not', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The odds of dismissal is 40% more likely in those who took life skill training than who did not', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The odds of dismissal is 60% more likely in those who took life skill training than who did not', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The 2016 Ethiopian demographic and health survey had investigated hemoglobin status of 10,752 children between 6-59 months of age. The result showed that 56% of the cases suffered from some degree of anemia, 25% had mild anemia, 28% had moderate anemia and 3% were having severe anemia. What is the appropriate graph that can be used to summarize this data?',
                'answer' => 'A. Bar graph',
                'explanation' => 'Categorical data (severity classes of anemia) is best summarized with a bar graph.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bar graph', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Dot plot', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Histogram', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Line graph', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A hospital manager wants to ensure activities are done as planned. To check the progress of the activities, the manager has to compare the actual performance with the set goals of the hospital. What management function best describes the situation?',
                'answer' => 'D. Controlling',
                'explanation' => 'Comparing actual performance against set goals to ensure activities are proceeding as planned is the controlling function of management.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Leading', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Planning', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Organizing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Controlling', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A team of health professionals are assigned to develop a strategic plan for the hospital. The team formulated the desired outcomes of the hospital in terms of measurable parameters. Which step of planning process is stated?',
                'answer' => 'D. Setting objectives and targets',
                'explanation' => 'Formulating desired outcomes in measurable parameters is the step of setting objectives and targets in the planning process.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Situational analysis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Designing strategies', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Problem prioritization', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Setting objectives and targets', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Two teams of medical laboratory technologists with the same equipments are given 200 blood samples each to test for hookworm parasites. Team A completes the tests in 20 hours and team B in 10 hours. What is the best conclusion about the work of the lab technologists?',
                'answer' => 'C. Team B is more efficient than Team A',
                'explanation' => 'Efficiency is output per unit of input/time; Team B produced the same output in half the time, so Team B is more efficient.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Both are efficient', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Both are inefficient', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Team B is more efficient than Team A', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Team A is more efficient than Team B', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A hospital manager distributes work among the administrative staff and orders them to perform their tasks. Which component of chain of command is being exercised?',
                'answer' => 'A. Authority',
                'explanation' => 'Distributing work and giving orders to subordinates uses the authority that comes with the managers position in the chain of command.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Authority', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Responsibility', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Span of control', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Unity of command', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A new medical graduate was assigned as the head of MCH service at a district hospital. The hospital medical director provided him information about the norms and standards which will be applied while performing activities. Which human resource management did the director apply?',
                'answer' => 'C. Orientation',
                'explanation' => 'Familiarizing a newly assigned employee with the norms, standards and expectations of the position is part of orientation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Training', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Recruitment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Orientation', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Performance appraisal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An outpatient service manager received a report that there is a conflict among the staff working in the outpatient department. He then tried to talk to them about the situation. However, they pretended that the conflict does not really exist and were unwilling to raise the problem, hoping that it will be solved easily. What type of conflict management style is this?',
                'answer' => 'A. Avoidance',
                'explanation' => 'Denying that a conflict exists and hoping it resolves by itself is the avoidance style of conflict management.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Avoidance', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Compromise', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Collaboration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Accommodation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A physician was appointed as a supervisor of a special task force which is composed of competent, experienced, reliable, decision makers and individuals willing to take responsibility. What leadership style should be adopted?',
                'answer' => 'C. Democratic style',
                'explanation' => 'A team of competent, experienced and responsible members is best led with a democratic leadership style that encourages participation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Anarchic style', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Autocratic style', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Democratic style', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Laissez-faire style', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Storekeepers of a primary hospital allocate materials from the stores to the various departments of a hospital based on the request from each department. Which material management activity is performed by the storekeepers?',
                'answer' => 'A. Issuing',
                'explanation' => 'Allocating and giving out materials from the store to requesting departments is the issuing activity of material management.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Issuing', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Storing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ordering', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Purchasing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Following the implementation of Business Process Reengineering in the health sector, the Ethiopian health delivery system has been modified and the health service is restructured into a new tier system. What is this health care delivery system in Ethiopia?',
                'answer' => 'D. Three tiers system',
                'explanation' => 'The Ethiopian health care delivery system is organized into a three-tier system (level one primary care, level two general hospitals, level three specialized hospitals).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Six tiers system', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Four tiers system', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Five tiers system', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Three tiers system', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An epidemic investigation team was formed by the woreda health bureau to investigate and intervene on the epidemic which occurred in a certain location. The team was composed of professionals from different disciplines and all members accepted their role and started functioning well. At which stage is the above team found?',
                'answer' => 'B. Norming',
                'explanation' => 'Once members accept their roles and start working cohesively together, the team is at the norming stage of group development.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Forming', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Norming', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Storming', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Performing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A regional health bureau manager monitored the level of community satisfaction after a program has been implemented and found that the community is satisfied. Which program monitoring component did the manager perform?',
                'answer' => 'B. Impact',
                'explanation' => 'Assessing whether the program produced changes in the community (satisfaction) after implementation reflects monitoring of the impact.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Input', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Impact', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Output', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Process', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a primary hospital most key decisions are made by the top management without involving their subordinates and with little participation from the employees. What describes this management?',
                'answer' => 'A. The hospital is more centralized',
                'explanation' => 'Concentration of decision making authority at the top without subordinate participation describes a centralized organization.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The hospital is more centralized', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The hospital is more decentralized', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The lower-level employees actually make decisions', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The top managers make decisions with more input from below', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A community nutrition counselor counsels individuals about meal frequency and energy demand based on their level of activity, body weight, growth and other factors. The counselor focuses on that group of individuals who need high-energy intake per kg. What is the most likely group of focus in this case?',
                'answer' => 'A. Infants',
                'explanation' => 'Infants have the highest energy requirement per kilogram of body weight because of rapid growth, so they are the focus of high per-kg energy intake.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Infants', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Adolescents', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pregnant women', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Lactating mothers', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a school health program, the health officer observed signs and symptoms of a certain disease among students. The water supply for the community is from a nearby unprotected small spring used without treatment. However, based on his assessment he decided to construct a new water source aiming at increasing the quantity first. What is the most likely disease he observed during the assessment?',
                'answer' => 'A. Scabies',
                'explanation' => 'Increasing the quantity of water primarily addresses water-washed diseases caused by poor hygiene, such as scabies.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Scabies', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Cholera', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Giardiasis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Typhoid fever', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman comes for ante-natal follow up for the first time. During assessment, it was identified that she knows about the importance of using bed net and believes that using it protects her from getting malaria. She has been using bed net for the last one year. What behavioral factor led to persistent use of bed net?',
                'answer' => 'A. Predisposing',
                'explanation' => 'Her knowledge and belief about the importance of bed nets are predisposing factors that motivate and led to the persistent behavior.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Predisposing', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Reinforcing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Preventing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Enabling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A clinician working in a district hospital received a report describing 36,000 live births, 244 stillbirths, 450 neonatal deaths, 266 early neonatal deaths in one-year period. What is the perinatal mortality rate?',
                'answer' => 'C. 14.1 per 1000',
                'explanation' => 'Perinatal mortality rate = (stillbirths + early neonatal deaths) / (live births + stillbirths) x 1000 = (244+266)/(36,000+244) x 1000 = 510/36,244 x 1000 = 14.1 per 1000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '6.8 per 1000', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '12.5 per 1000', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '14.1 per 1000', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '14.2 per 1000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A surveillance officer assigned in the regional health office provides scientific baseline data and information for priority setting, planning, implementing and evaluating disease control program for both communicable and non-communicable health problems at woreda level. What is the most appropriate surveillance in this case?',
                'answer' => 'D. Integrated surveillance',
                'explanation' => 'Surveillance covering both communicable and non-communicable health problems at all levels for program planning is integrated surveillance.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Active surveillance', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Passive surveillance', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sentinel surveillance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Integrated surveillance', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'HIV/AIDS is one of the major causes of morbidity and mortality in developing countries and remains both a clinical and public health challenge. Hence, the ministry of health decided to conduct a population based screening program. Which characteristics should be fulfilled by the screening test?',
                'answer' => 'B. Highly specific and sensitive',
                'explanation' => 'A good screening test should be highly sensitive (to not miss cases) and specific (to avoid false positives).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Highly sensitive and positive predictive value', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Highly specific and sensitive', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Highly sensitive and negative predictive value', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Highly specific and negative predictive value', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 50-year-old patient who has developed hypertensive stroke a year ago came to your department for follow up. What is the most appropriate level of health education you provide to the patient?',
                'answer' => 'C. Tertiary health education',
                'explanation' => 'A patient with established disease and complications (stroke) receives tertiary health education aimed at rehabilitation and preventing further complications.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Primary health education', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Secondary health education', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Tertiary health education', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Quaternary health education', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse discovered that a medical specialist working in her hospital is involved in bribery and referred a patient abroad for unnecessary treatment. What is the most appropriate action for the nurse?',
                'answer' => 'A. She has a legal responsibility to report',
                'explanation' => 'Reporting professional misconduct such as bribery and unnecessary referrals to the appropriate authorities is a legal responsibility of health professionals.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'She has a legal responsibility to report', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'She should tell to her colleagues for decision', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The specialist has the right to practice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'She should not take any measure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 42-year-old health officer in rural health center is serving with only two nurses for years. He started to complain about his job, unable to maintain good therapeutic relationship and even blame himself for serving the clinic alone. He previously felt good about his job and was proud of the difference he makes. Lately, he became physically and emotionally exhausted and complains headache and resigned from the health center. What is the most appropriate measure will be done for him?',
                'answer' => 'C. Mindfulness and self-care training',
                'explanation' => 'Physical and emotional exhaustion with burnout in a health worker is best addressed with mindfulness and self-care training programs.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Salary Adjustment', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Start him anxiolytics', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mindfulness and self-care training', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Transfer him to other health facility', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An old lady brought a six-month-old infant to the clinic with the complaint of cough and fever. On evaluation, she told the nurse that she is the grandmother of the child and both of his parents died due to HIV recently and she also acquired the virus while caring for her daughter. The nurse was touched by the story and cried in front of them. What best describes the Nurse Reaction?',
                'answer' => 'B. Sympathy',
                'explanation' => 'Crying along with and feeling pity/emotional involvement with the patient is sympathy, whereas empathy means understanding the patients feelings without losing professional distance.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Empathy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sympathy', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Compassion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Caring', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During a malpractice lawsuit, a physician states that he did the most accurate procedure for his patient to exclude cancer in the abdomen, and that is what all his professors did in their practice. What will be the most likely outcome?',
                'answer' => 'D. He will lose the case because the invasive procedure can be avoidable',
                'explanation' => 'Defending with "that is what my professors did" does not justify an invasive procedure when safer, less invasive diagnostic options exist; he is likely to lose the case.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'He will win the case because he took informed consent', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'He will lose the case because the patient was not informed', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'He will win the case since he has done the standard care procedures', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'He will lose the case because the invasive procedure can be avoidable', 'is_correct' => 1],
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
        $this->command->info('Medicine Licensure Exam (2020) created with ' . count($questions) . ' questions.');
    }
}
