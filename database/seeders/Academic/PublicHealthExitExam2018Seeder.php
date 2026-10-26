<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublicHealthExitExam2018Seeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'Public Health officer')->value('id')
            ?? DB::table('departments')->where('name', 'Public Health')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Public Health%')->value('id');

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $course = DB::table('courses')->where('code', 'PH-503')->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => 'PH-503',
                'name' => 'Public Health (HO) Exit Exam 2018',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $courseId = $course->id;
        }

        if ($deptId) {
            DB::table('course_department')->updateOrInsert(
                ['course_id' => $courseId, 'department_id' => $deptId],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $existingExam = DB::table('exams')->where('exam_title', 'Public Health (HO) Exit Exam 2018')->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10054, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Public Health (HO) Exit Exam 2018',
            'description' => 'Public Health Officer (HO) National Exit Examination 2018 (100 Items) covering Epidemiology, Biostatistics, Health Service Management, Environmental Health, Nutrition, Maternal and Child Health, Surgery, and Internal Medicine with detailed answers and explanations.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 150,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $existingQuestionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        if ($existingQuestionIds->isNotEmpty()) {
            DB::table('question_options')->whereIn('question_id', $existingQuestionIds)->delete();
            DB::table('questions')->whereIn('id', $existingQuestionIds)->delete();
        }

        $questions = [
            // Q1
            [
                'question_text' => 'Which of the following one is type of analytic study?',
                'answer' => 'B. Case control study',
                'explanation' => 'Analytic studies test hypotheses about exposure–outcome relationships. Case-control is analytic because it compares prior exposure between cases (diseased) and controls (non-diseased). Case series, correlational, and ecological studies are descriptive in nature.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Case series', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Case control study', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Correlational study', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ecological study', 'is_correct' => 0],
                ]
            ],
            // Q2
            [
                'question_text' => 'The primary health care strategy began in Ethiopia in the year:',
                'answer' => 'B. 1980s',
                'explanation' => 'Following the 1978 Alma-Ata Declaration, Ethiopia adopted the primary health care strategy in the 1980s as part of its national health policy.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '1988s', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '1980s', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '1987s', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '1985s', 'is_correct' => 0],
                ]
            ],
            // Q3
            [
                'question_text' => 'A 36 years old G-3P-2 mother is presented with complaint of vaginal bleeding of 5 hours duration. She doesn\'t remember her LNMP, but claims to be amenorrheic for the past 8 months. She doesn\'t have early milestone at all. After Obstetrical U/S was done the patient had been admitted for conservative management till the pregnancy gets term. Which one of the following fetal biometry measurements decides the right time for termination?',
                'answer' => 'C. Weight ≥ 2.5 kg',
                'explanation' => 'Estimated fetal weight ≥ 2.5 kg (2500 g) is the most practical indicator of fetal maturity and the right time for termination. It correlates well with gestational maturity and neonatal survival.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'AC ≥ 30 cm', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'FL ≥ 9.2 cm', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Weight ≥ 2.5 kg', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'BPD ≥ 7.2 cm', 'is_correct' => 0],
                ]
            ],
            // Q4
            [
                'question_text' => 'Which one of the following is true regarding Risk Factors of Stroke?',
                'answer' => 'A. African American is more susceptible than Asians.',
                'explanation' => 'Stroke incidence and mortality are higher in African Americans than in Asian populations. Heredity does contribute (B false); males are generally more affected (C false); hypertension and diabetes are modifiable (D false).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'African American is more susceptible than Asians.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Heredity predisposition is not common in Stroke.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Females are more susceptible than males.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hypertension and DM are non-modifiable risk factors.', 'is_correct' => 0],
                ]
            ],
            // Q5
            [
                'question_text' => 'Characteristic of an individual, population, or environment which is subject to measurement and can be used to describe one or more aspects of the health of an individual or population. Which of the following statement best summarizes?',
                'answer' => 'D. Health indicator',
                'explanation' => 'A health indicator is a measurable characteristic used to describe health status. A census is a population count; a health system is the organized delivery of services.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Census', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Indicator', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Health system', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Health indicator', 'is_correct' => 1],
                ]
            ],
            // Q6
            [
                'question_text' => 'Which of the following is direct human health effect of global warming?',
                'answer' => 'C. Heat stroke',
                'explanation' => 'Heat stroke is a direct effect of rising ambient temperatures. Malnutrition, vector-borne, and water-borne diseases are indirect effects mediated by ecological and social changes.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Malnutrition', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Vector born disease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Heat stroke', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Water born disease', 'is_correct' => 0],
                ]
            ],
            // Q7
            [
                'question_text' => 'Which one of the following CSF parameter is not suggestive of acute bacterial meningitis?',
                'answer' => 'D. Elevated glucose level',
                'explanation' => 'Bacterial meningitis typically shows elevated protein, elevated neutrophils, and reduced glucose. Elevated glucose is not consistent with bacterial meningitis.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Elevated protein level', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Elevated WBC count', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reduced glucose level', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Elevated glucose level', 'is_correct' => 1],
                ]
            ],
            // Q8
            [
                'question_text' => 'One of the following is used to measure the number of existing cases in a population?',
                'answer' => 'A. Prevalence rate',
                'explanation' => 'Prevalence measures all existing cases (new and old) at a point or period. Incidence measures new cases only.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prevalence rate', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Attack rate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Risk rate', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Incidence rate', 'is_correct' => 0],
                ]
            ],
            // Q9
            [
                'question_text' => 'A 47 years old man presented with fever, pleuritic chest pain, cachexia, finger clubbing and discharging sinus was also detected and based on investigation Chest film shows fluid level. What is the appropriate diagnosis?',
                'answer' => 'C. Lung Abscess',
                'explanation' => 'Fever, pleuritic chest pain, cachexia, finger clubbing, discharging sinus, and an air-fluid level on chest film are classic for lung abscess.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Anal Fissure', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hemorrhoids', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Lung Abscess', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Colorectal carcinoma', 'is_correct' => 0],
                ]
            ],
            // Q10
            [
                'question_text' => 'Which one of following levels of disease prevention indicates to avoid the emergence and establishment of the social, economic, and cultural patterns of living that are known to contribute to an elevated risk of disease?',
                'answer' => 'C. Primordial',
                'explanation' => 'Primordial prevention targets social, economic, and cultural patterns to prevent risk factors from developing. Primary prevention acts on existing risk factors.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tertiary', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Primary', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Primordial', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Secondary', 'is_correct' => 0],
                ]
            ],
            // Q11
            [
                'question_text' => 'Promotion of good health through primary and secondary prevention of nutrition related illness in the population and conducting studies on the relationship between dietary intake and disease at community level. What this scenario illustrates?',
                'answer' => 'D. Public health nutrition',
                'explanation' => 'Public health nutrition focuses on population-level nutrition promotion, prevention, and community-based diet–disease research.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Nutritional Assessment', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Human Nutrition', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dietetics', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Public health nutrition', 'is_correct' => 1],
                ]
            ],
            // Q12
            [
                'question_text' => 'Which one of the following qualitative research statements primarily describe Thematic data Analysis?',
                'answer' => 'B. Themes are identified with focus on the way the theme is treated or presented and the frequency of its occurrence',
                'explanation' => 'Thematic analysis identifies, analyzes, and reports patterns (themes) in data, focusing on how themes are presented and how often they occur. Option C describes content analysis.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'More depth and provide broader understandings', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Themes are identified with focus on the way the theme is treated or presented and the frequency of its occurrence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Focus on frequency of occurrence of various categories or codes', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The analysis is then linked to outside variables such as the gender', 'is_correct' => 0],
                ]
            ],
            // Q13
            [
                'question_text' => 'A 29 years old female with GDM at 38 weeks gestation has a fetal estimated weight of 4.2 kg. What is the best mode of delivery?',
                'answer' => 'C. Cesarean section',
                'explanation' => 'Estimated fetal weight ≥ 4.0 kg (macrosomia) in a diabetic mother at 38 weeks is an indication for cesarean section to prevent shoulder dystocia and birth trauma.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Trial of labor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Expectant management until 40 weeks', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cesarean section', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Induction of labor', 'is_correct' => 0],
                ]
            ],
            // Q14
            [
                'question_text' => 'A 30 years G-3, P-2 mother who\'s GA from reliable LNMP was 36wk come for ANC follow up, up on Leopold examination, her fundal height measures 32 weeks. Which presentation is the most likely for this mother?',
                'answer' => 'C. Breech presentation',
                'explanation' => 'Fundal height 4 weeks less than gestational age suggests a presentation that reduces fundal height, such as breech, where the head is not at the fundus. Shoulder presentation also reduces fundal height but is less common.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Shoulder presentation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Compound presentation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Breech presentation', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Face presentation', 'is_correct' => 0],
                ]
            ],
            // Q15
            [
                'question_text' => 'Which one of the following hormone is primarily responsible for maintaining the uterine lining during pregnancy?',
                'answer' => 'A. Progesterone',
                'explanation' => 'Progesterone maintains the endometrium during pregnancy, preventing menstruation and supporting implantation. Estrogen promotes growth; prolactin is for lactation; oxytocin is for labor.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Progesterone', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Estrogen', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prolactin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Oxytocin', 'is_correct' => 0],
                ]
            ],
            // Q16
            [
                'question_text' => 'In conducting research process which one is first step in data management perspective?',
                'answer' => 'D. Data collection',
                'explanation' => 'Data management begins with data collection. Analysis, summarization, and variable classification come after collection.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Data analysis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Data summarization', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Variable classification', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Data collection', 'is_correct' => 1],
                ]
            ],
            // Q17
            [
                'question_text' => 'Which one of the following INAPPROPRIATELY defines the clinical history of an adult surgical patient?',
                'answer' => 'C. Head circumference',
                'explanation' => 'Head circumference is a pediatric anthropometric measure, not part of an adult surgical history. The other options are standard components.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Previous Admissions', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Past illness', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Head circumference', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Chief complaints', 'is_correct' => 0],
                ]
            ],
            // Q18
            [
                'question_text' => 'A 60-year-old man with chest pain undergoes serial cardiac enzyme tests. Which enzyme is most specific and remains elevated for the longest duration following myocardial infarction?',
                'answer' => 'A. Troponin I',
                'explanation' => 'Troponin I is the most cardiac-specific biomarker and remains elevated for 7–14 days after MI. Myoglobin rises early but is nonspecific; CK-MB lasts 2–3 days; AST is nonspecific.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Troponin I', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Myoglobin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'CK-MB', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'AST', 'is_correct' => 0],
                ]
            ],
            // Q19
            [
                'question_text' => 'Which of following organ plays important role to increase in size during pregnancy?',
                'answer' => 'A. Kidneys',
                'explanation' => 'The kidneys enlarge by about 1–1.5 cm during pregnancy due to increased blood volume and renal workload. The heart also enlarges slightly, but renal changes are more prominent.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Kidneys', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Spleen', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Liver', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Heart', 'is_correct' => 0],
                ]
            ],
            // Q20
            [
                'question_text' => 'A 39 years-old pregnant woman presents to the GEOPD, whose GA from reliable LNMP is 34 weeks; she developed sudden onset of abdominal pain and vaginal bleeding. She reports no trauma but told that the bleeding started suddenly and is dark red. On examination, her abdomen is tender, and she has signs of fetal distress on fetal monitoring. Based on the given scenario what is the most likely diagnosis?',
                'answer' => 'C. Placental abruption',
                'explanation' => 'Sudden abdominal pain, dark red bleeding, tender abdomen, and fetal distress at 34 weeks are classic for placental abruption. Placenta previa presents with painless bright red bleeding.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ectopic pregnancy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Uterine rupture', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Placental abruption', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Placenta previa', 'is_correct' => 0],
                ]
            ],
            // Q21
            [
                'question_text' => 'Which of the following diagnosis best summarizes the pathologic cause that can be grouped into obstruction, inflammation, hemorrhage, infarction or perforation?',
                'answer' => 'B. Acute abdomen',
                'explanation' => 'Acute abdomen is a syndrome whose causes are grouped into obstruction, inflammation, hemorrhage, infarction, and perforation. The other options are specific conditions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Abdominal Wall Hernias', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Acute abdomen', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Benign Prostatic Hyperplasia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Upper Airway Obstruction', 'is_correct' => 0],
                ]
            ],
            // Q22
            [
                'question_text' => 'The main function of forming health team in a community based on:',
                'answer' => 'D. Community need based',
                'explanation' => 'A health team is formed to address the health needs of the community. Team composition and function are driven by community needs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Security based', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Professional need based', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Program based', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Community need based', 'is_correct' => 1],
                ]
            ],
            // Q23
            [
                'question_text' => 'In epidemiology the characteristic of information that deals with the truth of information with which it is presented is?',
                'answer' => 'B. Accuracy',
                'explanation' => 'Accuracy refers to the correctness or truthfulness of information. Availability, completeness, and timeliness are other data quality dimensions.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Availability', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Accuracy', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Completeness', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Timeliness', 'is_correct' => 0],
                ]
            ],
            // Q24
            [
                'question_text' => 'A 20 hour old neonate presented with a yellowish discoloration of the eye and skin. She was born from a 28 year old para II mother who had no ANC follow up. On investigation maternal blood group is B- and a neonate is O+ and on CBC- Hemoglobin was 7 mg/dl and the total Bilirubin 20 mg/dl. Evaluating the patient result, what will be the possible cause of Yellowish discoloration in this newborn?',
                'answer' => 'C. ABO incompatibility',
                'explanation' => 'The mother is blood group B and the neonate is O. ABO incompatibility occurs when maternal anti-A or anti-B antibodies attack the neonate\'s red cells. The early onset and severe jaundice are consistent with ABO incompatibility.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'RH incompatibility', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hereditary Hemolytic anemia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'ABO incompatibility', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Neonatal sepsis', 'is_correct' => 0],
                ]
            ],
            // Q25
            [
                'question_text' => 'Which one of the following health care insurance scheme is widely applied in Ethiopia from others?',
                'answer' => 'C. Community based health insurance',
                'explanation' => 'Community-based health insurance (CBHI) is the most widely implemented scheme in Ethiopia, especially in rural areas, covering a large proportion of the population.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Government based health insurance', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Social health insurance', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Community based health insurance', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Private health insurance', 'is_correct' => 0],
                ]
            ],
            // Q26
            [
                'question_text' => 'Of the following water associated disease one is indirectly related to scarcity of water?',
                'answer' => 'A. Typhus fever',
                'explanation' => 'Typhus fever is associated with poor hygiene and crowding (often due to water scarcity) but is not directly water-borne. Cholera and typhoid are water-borne; trachoma is water-washed.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Typhus fever', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Cholera', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Typhoid fever', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Trachoma', 'is_correct' => 0],
                ]
            ],
            // Q27
            [
                'question_text' => 'Thirty-two years old G4P3 mother whose GA from reliable LNMP is 37W5D, developed with gush of fluid of 12hrs prior to presentation and she has previous history of C/S scar. Which one of the following is appropriate management of this mother?',
                'answer' => 'D. Prepare for emergency C/S delivery',
                'explanation' => 'This mother has a previous C/S scar and presents with PROM at 37W5D. The risk of uterine rupture with induction is high, so emergency C/S is the safest management.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Wait for spontaneous onset of labor for at least 24 hrs.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Admit and start antibiotics with steroids', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Start Induction and put on antibiotics', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Prepare for emergency C/S delivery', 'is_correct' => 1],
                ]
            ],
            // Q28
            [
                'question_text' => 'A 55 year old male patient visited your health center developed 20 breaths per minute which shows tachypnea. Which type of physical examination was performed to know this condition?',
                'answer' => 'B. Inspection',
                'explanation' => 'Respiratory rate is determined by inspection (observing chest wall movement and counting breaths). Auscultation listens to breath sounds; palpation feels; percussion taps.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Auscultation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Inspection', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Palpation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Percussion', 'is_correct' => 0],
                ]
            ],
            // Q29
            [
                'question_text' => 'Which one of the following predisposing factors that affecting individual behavior and expressed by faith and trust is?',
                'answer' => 'C. Belief',
                'explanation' => 'Belief is a conviction or acceptance that something is true, often expressed through faith and trust. Knowledge is information; perception is interpretation; attitude is a settled way of thinking.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Knowledge', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Perception', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Belief', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Attitude', 'is_correct' => 0],
                ]
            ],
            // Q30
            [
                'question_text' => 'A patient presents with wheezing and diminished breath sounds on auscultation. What does this likely indicate?',
                'answer' => 'D. Inflammation in the airways or potential obstructive',
                'explanation' => 'Wheezing and diminished breath sounds indicate airway narrowing/obstruction, commonly due to inflammation (asthma, COPD). Fluid accumulation would cause crackles.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Accumulation of fluid in the lungs', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Normal respiratory function', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Healthy lung elasticity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inflammation in the airways or potential obstructive', 'is_correct' => 1],
                ]
            ],
            // Q31
            [
                'question_text' => 'Which of the following describes clean surgical wound?',
                'answer' => 'A. Surgical repair of Hernia',
                'explanation' => 'A clean surgical wound is an elective, non-emergency operation with no inflammation and no entry into the respiratory, alimentary, or genitourinary tracts. Hernia repair is a classic clean wound.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Surgical repair of Hernia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Surgical operation in which there is uncontrolled spillage from a viscous', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Surgical operation in which Hollow viscous is entered but controlled', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Infection rate of 7.5%', 'is_correct' => 0],
                ]
            ],
            // Q32
            [
                'question_text' => 'Which one of the following physical findings indicate normal heart sounds?',
                'answer' => 'A. Regular Rhythm with no abnormal sounds',
                'explanation' => 'Normal heart sounds consist of S1 and S2 with regular rhythm and no murmurs, gallops, or irregular beats.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Regular Rhythm with no abnormal sounds', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Presence on systolic murmur', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Audible gallop sounds', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Irregular beats', 'is_correct' => 0],
                ]
            ],
            // Q33
            [
                'question_text' => 'A 2 year old male toddler presented to pediatrics emergency with abnormal body movement characterized by flexion and extension of both upper and lower extremity with up rolling of the eye and drooling of saliva of 3 minute duration. He also has history of high grade fever of five days duration. On physical examination he is conscious and had nuchal rigidity and kerning sign positive. Which investigation is the most important to diagnose this child?',
                'answer' => 'D. Cerebrospinal fluid analysis',
                'explanation' => 'The child has signs of meningitis (nuchal rigidity, Kernig sign, fever, seizure). CSF analysis is the definitive diagnostic test. Blood film is for malaria; CT is for structural lesions; CBC is nonspecific.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Blood film', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Head CT-Scan', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Complete Blood Count', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cerebrospinal fluid analysis', 'is_correct' => 1],
                ]
            ],
            // Q34
            [
                'question_text' => 'Government\'s involvement in the health sector differs from country to country reflecting economic considerations, cultural differences and the history of health care financing in the countries involved. which of the following clearly indicated that governments are the major actors in the health care market?',
                'answer' => 'B. Governments regulate the health care industries/markets',
                'explanation' => 'Governments act as major actors by regulating health care markets (licensing, safety, quality standards). They also finance and provide care, but regulation is a defining role.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Governments are Consumer rationality and consumer sovereignty', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Governments regulate the health care industries/markets', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Governments are irresponsible in spending accounts for a substantial portion of all health care spending', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Governments are responsible high degree of competition among suppliers', 'is_correct' => 0],
                ]
            ],
            // Q35
            [
                'question_text' => 'A 70-year-old woman with a history of long-standing hypertension presents with progressive shortness of breath, orthopnea, and bilateral lower limb edema. On examination, there\'s a displaced apex beat and a third heart sound (S3). Analyzing the history what will be the most likely diagnosis?',
                'answer' => 'A. Left-sided heart failure',
                'explanation' => 'Progressive dyspnea, orthopnea, bilateral edema, displaced apex beat, and S3 gallop are classic for left-sided heart failure. Pericardial effusion would show muffled heart sounds; MI is acute; PE presents with sudden dyspnea and pleuritic pain.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Left-sided heart failure', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Pericardial effusion', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Acute myocardial infarction', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pulmonary embolism', 'is_correct' => 0],
                ]
            ],
            // Q36
            [
                'question_text' => 'Which type of statement illustrates summarization in Individual and Collective Responsibility for Health and the strategies of primary health care?',
                'answer' => 'A. Total coverage with essential health care',
                'explanation' => 'The summary statement of PHC strategies includes total coverage with essential health care, integrated systems, attention to overall economic development, and personal responsibility. The summarization statement is total coverage with essential health care.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Total coverage with essential health care', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Integrated systems', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Attention of overall economic development', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Personal responsibility for their own and their families\' health', 'is_correct' => 0],
                ]
            ],
            // Q37
            [
                'question_text' => 'Which one of the following is an INAPPROPRIATE step in conducting simple random sampling?',
                'answer' => 'B. Select every Kth unit after that first number',
                'explanation' => 'Selecting every Kth unit is systematic sampling, not simple random sampling. Simple random sampling involves making a list, assigning numbers, and using a random number generator.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use random number generator', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Select every Kth unit after that first number', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Make a list', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Assign sequential number', 'is_correct' => 0],
                ]
            ],
            // Q38
            [
                'question_text' => 'Which one of the following is different from the others?',
                'answer' => 'D. Ovulatory dysfunction',
                'explanation' => 'Polyps, adenomyosis, and fibroids are structural uterine abnormalities (anatomic lesions). Ovulatory dysfunction is a functional/hormonal disorder.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Polys', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Adenomyosis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fibroids', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ovulatory dysfunction', 'is_correct' => 1],
                ]
            ],
            // Q39
            [
                'question_text' => 'Which one of the following is correct about use of statistics in public health and medicine?',
                'answer' => 'A. Resource allocation for health care uses Vital statistics',
                'explanation' => 'Vital statistics (births, deaths, marriages) are used for resource allocation and health planning. Blood pressure is continuous, not discrete (C false). Statistical data are not always mathematically correct (D false).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Resource allocation for health care uses Vital statistics', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Age of a child is continuous variable', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Blood pressure data that taken from adult patient is discrete variable', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Statistics data are mathematically correct', 'is_correct' => 0],
                ]
            ],
            // Q40
            [
                'question_text' => 'A 35-year-old male is found unconscious at the scene of a motorcycle accident. He has a helmet on, but it is loose and dislodged. The most important initial step in managing this patient is?',
                'answer' => 'C. Open the airway',
                'explanation' => 'In trauma, the first priority is airway management (ABC). The helmet should be removed carefully if it obstructs the airway, but opening the airway takes precedence.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Start CPR', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Check for a pulse', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Open the airway', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Remove the helmet', 'is_correct' => 0],
                ]
            ],
            // Q41
            [
                'question_text' => 'Suppose you have a patient with sign and symptom of meningitis who presented within 30min duration. Then you planned to start antibiotics and steroids. The best time you suggest starting steroid in this patient and the benefit of starting steroid respectively:',
                'answer' => 'A. 1hr before antibiotics and prevent hearing loss',
                'explanation' => 'In bacterial meningitis, dexamethasone should be given before or with the first dose of antibiotics to reduce hearing loss and neurological sequelae.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '1hr before antibiotics and prevent hearing loss', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '1hr after antibiotics and prevent mental retardation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '1hr before antibiotics and prevent epilepsy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '1hr After antibiotics and prevent visual loss', 'is_correct' => 0],
                ]
            ],
            // Q42
            [
                'question_text' => 'Which of the following statements best summarizes the notion of bad air, breathing in certain areas was proposed to cause disease, such as air around swamps, marshes and air at night times was thought to cause an array of diseases e.g., smoking, environmental pollution?',
                'answer' => 'B. The miasmatic theory',
                'explanation' => 'The miasmatic theory held that diseases were caused by "bad air" (miasma) from swamps, marshes, and decaying matter. This theory dominated before germ theory.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The punitive theory', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The miasmatic theory', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The demonic theory', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Theory of four humors', 'is_correct' => 0],
                ]
            ],
            // Q43
            [
                'question_text' => 'When appraising the Sexual and reproductive rights which one describes the right to be free from traditional practices and harmful to health?',
                'answer' => 'A. The right to be free from torture and ill-treatment',
                'explanation' => 'The right to be free from traditional practices harmful to health (e.g., FGM) falls under the right to be free from torture and ill-treatment.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The right to be free from torture and ill-treatment', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The right to health care and health protection', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The right to freedom of thought', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The right to liberty and security of the person', 'is_correct' => 0],
                ]
            ],
            // Q44
            [
                'question_text' => 'A woreda health officer assessed whether rewards are equitably distributed within an organization, when calculated the ratio of their efforts to the rewards they received and compared them to the ratio they believe exist for others in similar situations, based on this scenario what type of theory was conducted?',
                'answer' => 'C. Equity theory',
                'explanation' => 'Equity theory (Adams) focuses on comparing one\'s own input–output ratio to others\' ratios. Perceived inequity motivates behavior to restore equity.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Alderfer\'s ERG theory', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Reinforcement theory', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Equity theory', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Expectancy theory', 'is_correct' => 0],
                ]
            ],
            // Q45
            [
                'question_text' => 'Which of the following statement is an INAPPROPRIATE type of data collection methods?',
                'answer' => 'A. Bias',
                'explanation' => 'Bias is not a data collection method; it is a systematic error that can affect data collection. Observation, questionnaires, and FGDs are legitimate data collection methods.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bias', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Observation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Self-administered questionnaire', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Focus Group Discussions (FGD)', 'is_correct' => 0],
                ]
            ],
            // Q46
            [
                'question_text' => 'Which one of the following statements primarily shows major symptoms for which the patient is seeking care or advice?',
                'answer' => 'B. Chief complaints',
                'explanation' => 'Chief complaint is the primary symptom or concern for which the patient seeks care. History of present illness elaborates on it.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'History of present illness', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Chief complaints', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Previous Admissions', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'History Of Past illness', 'is_correct' => 0],
                ]
            ],
            // Q47
            [
                'question_text' => 'The World Health Organization (WHO) indicator of health which measures probability of a child born in a specific year dying before one year is:',
                'answer' => 'B. Infant Mortality Rate',
                'explanation' => 'Infant Mortality Rate (IMR) measures the probability of a child dying before age one. Child mortality usually refers to under-5; neonatal is before 28 days.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Child Mortality Rate', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Infant Mortality Rate', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Under-one Mortality Rate', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Neonatal Mortality Rate', 'is_correct' => 0],
                ]
            ],
            // Q48
            [
                'question_text' => 'Which type of hernia is most common in women?',
                'answer' => 'A. Femoral hernia',
                'explanation' => 'Femoral hernia is more common in women due to the wider female pelvis. Inguinal hernia is more common in men.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Femoral hernia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Umbilical hernia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Inguinal hernia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hiatal hernia', 'is_correct' => 0],
                ]
            ],
            // Q49
            [
                'question_text' => 'A patient presents with a deep cut on his arm. What is the initial step in management of this patient?',
                'answer' => 'B. Securing Hemostasis',
                'explanation' => 'The first priority in managing a bleeding wound is to control bleeding (hemostasis). Pain medication, motor assessment, and IV line come after hemorrhage control.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Giving Antipain Medication', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Securing Hemostasis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Assessing for motor power', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Securing IV line', 'is_correct' => 0],
                ]
            ],
            // Q50
            [
                'question_text' => 'Consider the following data, which consists of white blood counts taken on admission from all patients at a small hospital on a given day: 7, 35, 5, 9, 8, 3, 10, 12, 8. Find the value of the median for the given data set?',
                'answer' => 'E. None of the above (Correct: 8)',
                'explanation' => 'Arranged in order: 3, 5, 7, 8, 8, 9, 10, 12, 35. With 9 values (odd), the median is the 5th value = 8. None of the other options match, so the correct median is 8.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '21', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '27', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '25', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '23', 'is_correct' => 0],
                    ['option_label' => 'e', 'option_text' => 'None of the above (Correct: 8)', 'is_correct' => 1],
                ]
            ],
            // Q51
            [
                'question_text' => 'One of the following is odd with the concern of nutrition becomes an important and greatly matters in Ethiopia?',
                'answer' => 'A. High micronutrient food production in a community',
                'explanation' => 'The other options describe problems (malnutrition, infectious disease, intergenerational impact). High micronutrient food production is a positive factor, making it the odd one out.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'High micronutrient food production in a community', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The presence of greater number of under-five malnutrition', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The emergence and recurrence of infectious disease including HIV/AIDS', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Observed intergenerational impact of malnutrition including emerging chronic illness', 'is_correct' => 0],
                ]
            ],
            // Q52
            [
                'question_text' => 'A 32-years-old pregnant woman presents to the GEOPD, whose GA from reliable LNMP is 34 weeks; she is presented with sudden-onset of abdominal pain and vaginal bleeding. She reports no trauma but notes that the bleeding started suddenly and is dark red. On examination, her abdomen is tender, and she has signs of fetal distress on fetal monitoring. Based on above case, what is the most likely diagnosis?',
                'answer' => 'D. Placental abruption',
                'explanation' => 'Same clinical picture as Q20 — sudden pain, dark red bleeding, tender abdomen, fetal distress at 34 weeks = placental abruption.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ectopic pregnancy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Placenta previa', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Uterine rupture', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Placental abruption', 'is_correct' => 1],
                ]
            ],
            // Q53
            [
                'question_text' => 'Which one of the following is true about properties of probabilities of event A and B?',
                'answer' => 'A. If two events are mutually exclusive, then Pr(A or B) = Pr(A) + Pr(B)',
                'explanation' => 'For mutually exclusive events, the probability of either occurring is the sum of their individual probabilities. The multiplication rule applies to independent events.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'If two events are mutually exclusive, then Pr(A or B) = Pr(A) + Pr(B)', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'If two events are mutually exclusive, then Pr(A or B) = Pr(A) Pr(B)', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'If an event is certain not to occur, its probability less than 0', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Probabilities are integers', 'is_correct' => 0],
                ]
            ],
            // Q54
            [
                'question_text' => 'Which one of following causes of maternal death accounts highest globally from others?',
                'answer' => 'B. Haemorrhage',
                'explanation' => 'Globally, hemorrhage (especially postpartum hemorrhage) is the leading cause of maternal mortality, accounting for about 25–30% of maternal deaths.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sepsis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Haemorrhage', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Anaemia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hypertensive disorders', 'is_correct' => 0],
                ]
            ],
            // Q55
            [
                'question_text' => 'A 35 years old male patient has history of foreign body aspiration, infection or trauma can be elicited and his conditions are characterized by noisy breathing, suprasternal retraction, and tachycardia and he also develops cyanosis. What is the most likely diagnosis?',
                'answer' => 'A. Upper Airway Obstruction',
                'explanation' => 'Noisy breathing, suprasternal retraction, tachycardia, and cyanosis are classic signs of upper airway obstruction.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Upper Airway Obstruction', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Pneumothorax', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Chest injuries', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hemothorax', 'is_correct' => 0],
                ]
            ],
            // Q56
            [
                'question_text' => 'Four years old girl presents with a swollen and painful left knee. Synovial fluid analysis shows a white blood cell count of 50,000 cells/μL with a predominance of neutrophils. What is the most likely diagnosis?',
                'answer' => 'D. Septic arthritis',
                'explanation' => 'A WBC count of 50,000 cells/μL with neutrophil predominance in synovial fluid is highly suggestive of septic arthritis.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Juvenile idiopathic arthritis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Reactive arthritis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Gout', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Septic arthritis', 'is_correct' => 1],
                ]
            ],
            // Q57
            [
                'question_text' => 'To provide quality maternal health services by safe motherhood at health center which one is basic emergency obstetric care?',
                'answer' => 'B. Parentral antibiotics',
                'explanation' => 'Basic emergency obstetric care (BEmOC) includes parenteral antibiotics, oxytocics, anticonvulsants, manual removal of placenta, removal of retained products, assisted vaginal delivery, and newborn resuscitation. Surgery, blood transfusion, and anesthesia are comprehensive EmOC.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Obstetric Surgery', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Parentral antibiotics', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Blood transfusion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Anesthesia', 'is_correct' => 0],
                ]
            ],
            // Q58
            [
                'question_text' => 'What is the primary aim of secondary prevention of acute rheumatic fever?',
                'answer' => 'D. To prevent the rheumatic recurrence',
                'explanation' => 'Secondary prevention of acute rheumatic fever aims to prevent recurrent attacks by continuous antibiotic prophylaxis (penicillin) in patients with a history of rheumatic fever.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To shorten the clinical course of the disease', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To treat group A β-hemolytic streptococcus', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To reduce the transmission of rheumatic fever', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To prevent the rheumatic recurrence', 'is_correct' => 1],
                ]
            ],
            // Q59
            [
                'question_text' => 'Which of the following statements best summarizes definition of health research?',
                'answer' => 'B. It is a systematic collection, analysis and interpretation of data to generate new knowledge',
                'explanation' => 'Health research is defined as systematic investigation to generate new knowledge. Option A describes problem-solving; C describes statistics; D describes biostatistics.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It is a systematic collection, analysis and interpretation of data to solve a health problem', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It is a systematic collection, analysis and interpretation of data to generate new knowledge', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Collection, organization, analysis, summarization and interpretation of numerical data', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The application of statistical methods to the fields of biological and medical sciences', 'is_correct' => 0],
                ]
            ],
            // Q60
            [
                'question_text' => 'A 65-year-old male presents to the clinic with progressive difficulty swallowing, especially with solid foods and later on for both solid and liquid. He also complains of significant weight loss and loss of appetite. Considering the patient\'s history what will be the most likely diagnosis?',
                'answer' => 'D. Esophageal cancer',
                'explanation' => 'Progressive dysphagia (solids then liquids), significant weight loss, and loss of appetite in an elderly male are classic for esophageal cancer.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Achalasia', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Gastroesophageal reflux disease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Esophageal stricture', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Esophageal cancer', 'is_correct' => 1],
                ]
            ],
            // Q61
            [
                'question_text' => 'Which hormone is primarily responsible for maintaining the uterine lining during pregnancy?',
                'answer' => 'A. Progesterone',
                'explanation' => 'Progesterone maintains the uterine lining (endometrium) during pregnancy. Estrogen promotes growth; prolactin is for lactation; oxytocin is for labor and milk ejection.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Progesterone', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Prolactin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Estrogen', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Oxytocin', 'is_correct' => 0],
                ]
            ],
            // Q62
            [
                'question_text' => 'Which of the following is not complication of peptic ulcer disease (PUD)?',
                'answer' => 'B. Gastric TB',
                'explanation' => 'Complications of PUD include perforation, hemorrhage, gastric outlet obstruction, and gastric cancer (rare). Gastric TB is an infectious disease, not a complication of PUD.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Perforation and hemorrhage', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Gastric TB', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Gastric outlet Obstruction', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Gastric cancer', 'is_correct' => 0],
                ]
            ],
            // Q63
            [
                'question_text' => 'Based on history of environmental Health in Ethiopia, The Ministry of the Interior had a Proclamation and Legal Notices to exercise sanitation (urine handling, refuse and excreta management, street sweeping) was conducted by the time of?',
                'answer' => 'B. 1942-1943',
                'explanation' => 'Historical records indicate that sanitation proclamations and legal notices in Ethiopia were issued around 1942-1943 by the Ministry of the Interior.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '1908', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '1942-1943', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '1947', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '1995', 'is_correct' => 0],
                ]
            ],
            // Q64
            [
                'question_text' => 'Which of the following is INAPPROPRIATELY matches with a common feature of Nephritic syndrome?',
                'answer' => 'C. Nephrotic range proteinuria',
                'explanation' => 'Nephritic syndrome is characterized by hematuria, hypertension, RBC casts, and mild-to-moderate proteinuria. Nephrotic-range proteinuria (>3.5 g/day) is a feature of nephrotic syndrome, not nephritic syndrome.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hematuria', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hypertension', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Nephrotic range proteinuria', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'RBC casts', 'is_correct' => 0],
                ]
            ],
            // Q65
            [
                'question_text' => 'The director of a heart disease prevention program makes decisions about interventions that affect the same health outcome for instance, two interventions to improve hypertension screening. Which of the following economic evaluation method was described?',
                'answer' => 'D. Cost Effectiveness Analysis',
                'explanation' => 'Cost-effectiveness analysis compares interventions with the same health outcome using natural units (e.g., cases detected, life-years saved).',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Economic Impact Analysis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Programmatic Cost Analysis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Benefit-Cost Analysis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cost Effectiveness Analysis', 'is_correct' => 1],
                ]
            ],
            // Q66
            [
                'question_text' => 'Health professional recording malaria cases in a hospital and he wants to use diagrammatic representation. Which one of the following types of graphs is best for his data?',
                'answer' => 'B. Bar graph',
                'explanation' => 'Bar graphs are best for comparing categorical data such as malaria cases by month, age group, or location.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Scatter plot', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Bar graph', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Line graph', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pie chart', 'is_correct' => 0],
                ]
            ],
            // Q67
            [
                'question_text' => 'A one year old known cardiac patient with VSD on follow up presented with a complaint of high grade intermittent fever of three days duration. You want to rule out infective endocarditis in this child, so which two investigations are important to consider infective endocarditis as a major criterion?',
                'answer' => 'B. Blood Culture and Echocardiography',
                'explanation' => 'The modified Duke criteria for infective endocarditis include positive blood cultures and evidence of endocardial involvement on echocardiography as major criteria.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'C-reactive protein and ESR', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Blood Culture and Echocardiography', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Chest x ray and Echocardiography', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Echocardiography and CBC', 'is_correct' => 0],
                ]
            ],
            // Q68
            [
                'question_text' => 'The concept of health economics that describes the individuals extra quantity of health care demanded, resulting from the care provided by insurance is:',
                'answer' => 'A. Moral hazard',
                'explanation' => 'Moral hazard occurs when individuals demand more health care because they are insured and do not bear the full cost.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Moral hazard', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Asymmetric information', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Adverse selection', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Supplier induced demand', 'is_correct' => 0],
                ]
            ],
            // Q69
            [
                'question_text' => 'Which of the following laboratory studies may aid in the differentiation between severe preeclampsia and acute fatty liver?',
                'answer' => 'B. Platelet count',
                'explanation' => 'Severe preeclampsia typically shows thrombocytopenia (low platelet count), while acute fatty liver of pregnancy may have normal or mildly reduced platelets. Platelet count is a useful differentiator.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Creatinine', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Platelet count', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Liver function tests', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Uric acid', 'is_correct' => 0],
                ]
            ],
            // Q70
            [
                'question_text' => 'Which one of the following is an indication for immediate cesarean section?',
                'answer' => 'A. Recurrent variable deceleration',
                'explanation' => 'Recurrent variable decelerations indicate cord compression and fetal distress, requiring immediate cesarean section. Tachysystole requires stopping oxytocin; tachycardia alone is not an indication; IUFD does not require emergency C/S.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Recurrent variable deceleration', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Tachysystole of >8/10', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Tachycardia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'IUFD', 'is_correct' => 0],
                ]
            ],
            // Q71
            [
                'question_text' => 'Which of the following is water that is free at all times from any harmful substances whether that consists of pathogenic microorganisms or toxic chemicals?',
                'answer' => 'B. Potable water',
                'explanation' => 'Potable water is water that is safe for drinking and free from harmful substances (pathogens, chemicals).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Safe water', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Potable water', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Palatable water', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Adequate water', 'is_correct' => 0],
                ]
            ],
            // Q72
            [
                'question_text' => 'A physician suspects congestive heart failure in a patient presenting with shortness of breath. Which one of the following diagnostic tests is appropriate?',
                'answer' => 'B. Echocardiogram',
                'explanation' => 'Echocardiogram is the most appropriate test to assess cardiac structure and function (ejection fraction, wall motion, valves) in suspected heart failure.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Electrocardiogram (ECG)', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Echocardiogram', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'MRI chest x ray', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Chest x ray', 'is_correct' => 0],
                ]
            ],
            // Q73
            [
                'question_text' => 'Which one of the following is correct about Active immunization?',
                'answer' => 'D. Inducing immunity artificially by either vaccination/toxoid',
                'explanation' => 'Active immunization induces immunity by administering vaccines or toxoids, stimulating the body\'s own immune response.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Provide temporary protection', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Protection is produced by individuals', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Natural as observed after natural infections', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inducing immunity artificially by either vaccination/toxoid', 'is_correct' => 1],
                ]
            ],
            // Q74
            [
                'question_text' => 'A physician tested a patient suspected of appendicitis. What is the most appropriate physical examination for this patient?',
                'answer' => 'C. MC Burney\'s point',
                'explanation' => 'McBurney\'s point tenderness is the classic physical finding in appendicitis. Murphy\'s sign is for cholecystitis; Babinski is for neurological disorders; Cullen\'s sign is for pancreatitis.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Murphy\'s sign', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Babinski sign', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'MC Burney\'s point', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Cullen\'s sign', 'is_correct' => 0],
                ]
            ],
            // Q75
            [
                'question_text' => 'A 5 years old female preschool child was brought to the pediatric emergency unit with a complaint of high-grade fever of 2 days duration with associated poor appetite, pain during swallowing and cough. On physical examination her axillary temperature is 39.1°C, has erythematous enlarged tonsils with visible whitish exudate and tender cervical lymphadenopathy. Which of the following is NOT a criterion for diagnosis of bacterial acute tonsillopharyngitis in this patient?',
                'answer' => 'B. Cough',
                'explanation' => 'The Centor criteria for bacterial tonsillopharyngitis include fever, tonsillar exudate, tender cervical lymph nodes, and absence of cough. Cough suggests viral etiology.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Temperature 39.1°C', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cough', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Age', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Tender cervical lymph nodes', 'is_correct' => 0],
                ]
            ],
            // Q76
            [
                'question_text' => 'The population of interest, to which the investigators would like to generalize the results of the study, and from which a representative sample is to be drawn. what is the most appropriate type of sampling?',
                'answer' => 'B. Source population',
                'explanation' => 'The source population is the population from which the sample is drawn and to which results are generalized.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Study population', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Source population', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Sampling population', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Study unit', 'is_correct' => 0],
                ]
            ],
            // Q77
            [
                'question_text' => 'Which one of the statements is INAPPROPRIATE on the importance of screening program for diseases prevention and control?',
                'answer' => 'B. To treat pregnancy, delivery & abortion complications, and infertility',
                'explanation' => 'Screening programs aim to detect disease early, alter natural course, protect society, and allocate resources fairly. Treating pregnancy, delivery, and abortion complications is a clinical service, not a screening program goal.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To alter the natural course of disease for a better outcome for individuals affected.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To treat pregnancy, delivery & abortion complications, and infertility', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Protect society from contagious disease', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To fair allocation of resources', 'is_correct' => 0],
                ]
            ],
            // Q78
            [
                'question_text' => 'Which one of the following is the most common side effect of methotrexate?',
                'answer' => 'D. Transient liver dysfunction',
                'explanation' => 'Methotrexate commonly causes transient liver enzyme elevation. Myelosuppression and pulmonary damage are serious but less common; anaphylactoid reaction is rare.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Anaphylactoid reaction', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Pulmonary damage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Myelosuppression', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Transient liver dysfunction', 'is_correct' => 1],
                ]
            ],
            // Q79
            [
                'question_text' => 'The consequence of unintended pregnancy that results in social impact to women is:',
                'answer' => 'A. Isolation',
                'explanation' => 'Unintended pregnancy can lead to social isolation due to stigma, rejection by family/partner, and social exclusion.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Isolation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Substance abuse', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Low self-care', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Poor mental health', 'is_correct' => 0],
                ]
            ],
            // Q80
            [
                'question_text' => 'Which type of surgical site infection involves infection of the fascia?',
                'answer' => 'D. Deep Surgical Site Infection',
                'explanation' => 'Deep surgical site infection involves the fascia and muscle layers. Superficial involves skin and subcutaneous tissue; organ space involves organs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Organ space infection', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Systemic infection', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Superficial Surgical Site Infection', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Deep Surgical Site Infection', 'is_correct' => 1],
                ]
            ],
            // Q81
            [
                'question_text' => 'At what age does a child develop pincer grasp and can throw object which make the child at risk for foreign body aspiration?',
                'answer' => 'D. 12 month',
                'explanation' => 'Pincer grasp develops around 9–12 months, and the ability to throw objects also appears around 12 months. This increases the risk of foreign body aspiration.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '2 year', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '5 month', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '7 Month', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '12 month', 'is_correct' => 1],
                ]
            ],
            // Q82
            [
                'question_text' => 'Which one of the following statements primarily describe Ecology applicable to disease prevention and control of air pollution in Dilution?',
                'answer' => 'B. Maintenance of green belt b/n & around the industries, and maintains air quality',
                'explanation' => 'Dilution as an air pollution control method involves using green belts and vegetation to absorb pollutants and maintain air quality.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Substitute electric power in place of fossil fuels', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Maintenance of green belt b/n & around the industries, and maintains air quality', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Collection & disposal of wastes', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Use of solar energy & hydraulic operations for industrial purposes should be encouraged', 'is_correct' => 0],
                ]
            ],
            // Q83
            [
                'question_text' => 'A 40-year-old man presents with fever, cough, night sweats, and weight loss. Chest X-ray reveals right upper lobe cavitation. He tests positive for HIV, and his CD4 count is 150 cells/μL. What is the most likely causative organism?',
                'answer' => 'D. Mycobacterium tuberculosis',
                'explanation' => 'Fever, cough, night sweats, weight loss, upper lobe cavitation, and HIV positivity with low CD4 count are classic for pulmonary tuberculosis.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pneumocystis jirovecii', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cryptococcus neoformans', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Streptococcus pneumoniae', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mycobacterium tuberculosis', 'is_correct' => 1],
                ]
            ],
            // Q84
            [
                'question_text' => 'Twenty years old G-2, P-1 lady, at term presented to labor ward with the complaint of pushing down pain of 5 hours duration. She also complains gush of fluid of the same duration. On PV examination; cervix dilated 5cm, Effacement 100%. One of fetal feet is palpated on examination through cervical OS. what is the most likely delivery Performed?',
                'answer' => 'D. Footling',
                'explanation' => 'Palpation of a fetal foot through the cervix indicates footling breech presentation.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Frank breech', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Complete breech', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Compound', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Footling', 'is_correct' => 1],
                ]
            ],
            // Q85
            [
                'question_text' => 'A patient presented with jaundice bale stool and dark urine, laboratory findings reveal elevated alkaline phosphatase and bilirubin level. what is the most likely diagnosis?',
                'answer' => 'A. Cholestasis',
                'explanation' => 'Jaundice, pale stool, dark urine, elevated alkaline phosphatase, and elevated bilirubin indicate cholestasis (obstruction of bile flow).',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cholestasis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hemolytic anemia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hepatitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cirrhosis', 'is_correct' => 0],
                ]
            ],
            // Q86
            [
                'question_text' => 'One of the following describes something about how spreads out the values of the variable are in data distribution?',
                'answer' => 'C. Dispersion',
                'explanation' => 'Dispersion (or variability) describes how spread out the values are (range, variance, standard deviation).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Location', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Modality', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dispersion', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Skewness', 'is_correct' => 0],
                ]
            ],
            // Q87
            [
                'question_text' => 'Which of the following is not a component of pentavalent vaccine?',
                'answer' => 'D. Pneumococcal',
                'explanation' => 'Pentavalent vaccine contains Diphtheria, Pertussis, Tetanus, Hepatitis B, and Haemophilus influenzae type B (Hib). Pneumococcal is a separate vaccine.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pertussis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Haemophilus influenzae type B (Hib)', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Tetanus', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pneumococcal', 'is_correct' => 1],
                ]
            ],
            // Q88
            [
                'question_text' => 'A 55-year-old patient with a history of foreign body aspiration presents with tachycardia and cyanosis, the physician ordered to tilt patient\'s head down and slap the patient sharply across the back for immediate lifesaving measures. What is this intervention most likely?',
                'answer' => 'B. Upper Airway Obstruction management',
                'explanation' => 'Tilting the patient head down and slapping the back is a maneuver to dislodge a foreign body obstructing the upper airway.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lung Abscess', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Upper Airway Obstruction management', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Cardiopulmonary Resuscitation management', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Amputations management', 'is_correct' => 0],
                ]
            ],
            // Q89
            [
                'question_text' => 'Which of the following is correct about mycobacterium Tubercle bacilli?',
                'answer' => 'B. Acid fast',
                'explanation' => 'Mycobacterium tuberculosis is acid-fast due to its waxy mycolic acid cell wall. It is an obligate aerobe, non-motile, and non-spore-forming.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Obligate anaerobes', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Acid fast', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Motile', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Spore forming', 'is_correct' => 0],
                ]
            ],
            // Q90
            [
                'question_text' => 'The critical period in nutritional intervention of life cycle opens during the age of:',
                'answer' => 'D. Nine months',
                'explanation' => 'The critical period for nutritional intervention is from conception to 24 months, with the window opening at around 9 months (the first 1,000 days).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Two years', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'One year', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Five years', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Nine months', 'is_correct' => 1],
                ]
            ],
            // Q91
            [
                'question_text' => 'The management function which focuses on coordination, division and control of tasks is:',
                'answer' => 'D. Organizing',
                'explanation' => 'Organizing involves arranging and coordinating tasks, assigning responsibilities, and establishing authority relationships.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Staffing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Planning', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Directing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Organizing', 'is_correct' => 1],
                ]
            ],
            // Q92
            [
                'question_text' => 'Which one of the following is the commonest cause of secondary hypertension?',
                'answer' => 'A. Renal and Reno vascular causes',
                'explanation' => 'Renal parenchymal disease and renovascular disease are the most common causes of secondary hypertension.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Renal and Reno vascular causes', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Drugs and toxins', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hyperaldosteronism', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Endocrine disorders', 'is_correct' => 0],
                ]
            ],
            // Q93
            [
                'question_text' => 'An ignorant mother having female child admitted to ward whose care-giver didn\'t know child\'s age and you want to assess his developmental age. She is able to sit alone unsupported, and tries to crawl and stand by holding furniture. He recognizes that\'s objects are permanent and developed stranger anxiety. What could be his minimum developmental age?',
                'answer' => 'D. 10 months',
                'explanation' => 'Sitting alone unsupported (6–8 months), crawling and standing with support (9–10 months), object permanence and stranger anxiety (8–10 months) all point to a developmental age of about 10 months.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '12 months', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '15 months', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '6 months', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '10 months', 'is_correct' => 1],
                ]
            ],
            // Q94
            [
                'question_text' => 'The correct practice of washing of utensils in food and drink establishments is:',
                'answer' => 'C. Washing, rinsing then sanitizing',
                'explanation' => 'The correct sequence is: wash with detergent, rinse with clean water, then sanitize (using heat or chemicals).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Washing then sanitizing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sanitizing, rinsing then washing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Washing, rinsing then sanitizing', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Rinsing, washing then sanitizing', 'is_correct' => 0],
                ]
            ],
            // Q95
            [
                'question_text' => 'A Medical director tries to make a regular supervision to know the care which the patients are getting and he gave the clients smile face by knowing all obstacles they meet. What kind of intervention he made?',
                'answer' => 'D. Compassionate respectful care',
                'explanation' => 'The director is providing compassionate, respectful care by listening to patients, understanding their obstacles, and responding with empathy.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To keep their sanitation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To diagnosis the disease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To give a treatment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Compassionate respectful care', 'is_correct' => 1],
                ]
            ],
            // Q96
            [
                'question_text' => 'Which of the following is INAPPROPRIATE as major criteria for diagnosis of childhood asthma?',
                'answer' => 'C. Airway allergens',
                'explanation' => 'Major criteria for childhood asthma diagnosis include physician-diagnosed allergic rhinitis, atopic dermatitis, and family history of asthma. Airway allergens are triggers, not diagnostic criteria.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Physician diagnosed allergic rhinitis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Physician diagnosed atopic dermatitis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Airway allergens', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Family history of asthma', 'is_correct' => 0],
                ]
            ],
            // Q97
            [
                'question_text' => 'Which of the following mostly related to selective primary health care approach?',
                'answer' => 'B. Community based approach',
                'explanation' => 'Selective PHC focuses on specific, cost-effective interventions for specific diseases. It is often implemented through community-based approaches.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Effectiveness in values', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Community based approach', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Sector Wide Approaches', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Promotes equity', 'is_correct' => 0],
                ]
            ],
            // Q98
            [
                'question_text' => 'Which of the following mostly related to selective primary health care approach (Part 2)?',
                'answer' => 'B. Community based approach',
                'explanation' => 'Selective primary health care utilizes community-based approaches for targeted disease control interventions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Effectiveness in values', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Community based approach', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Sector Wide Approaches', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Promotes equity', 'is_correct' => 0],
                ]
            ],
            // Q99
            [
                'question_text' => 'Which one of the following statements is INAPPROPRIATE for management of malnutrition?',
                'answer' => 'C. Increasing or developing edema',
                'explanation' => 'Management of malnutrition aims to treat complications, prevent relapse, and achieve tissue regeneration. Increasing or developing edema is a sign of worsening malnutrition (kwashiorkor), not a management goal.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To treat complications and reduce case fatality', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To prevent relapse and future deterioration, through education of the parents', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increasing or developing edema', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To achieve rapid regeneration of tissues and cure of malnutrition', 'is_correct' => 0],
                ]
            ],
            // Q100
            [
                'question_text' => 'Which one of the following factors INAPPROPRIATELY provide the rationale or motivation for the behaviour to occur?',
                'answer' => 'B. Time',
                'explanation' => 'Knowledge, beliefs, and attitudes are predisposing factors that provide rationale or motivation for behavior. Time is an enabling factor (resource), not a rationale/motivation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Knowledge', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Time', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Beliefs', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Attitudes', 'is_correct' => 0],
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

        $totalQuestions = count($questions);
        $this->command->info("Successfully seeded {$totalQuestions} questions for Public Health (HO) Exit Exam 2018 (Exam ID: {$examId}).");
    }
}
