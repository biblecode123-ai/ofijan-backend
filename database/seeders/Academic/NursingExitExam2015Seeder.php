<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NursingExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $examId = 10034;
        $deptId = DB::table('departments')->where('topic_name', 'Nursing')->value('id');
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (!$deptId) {
            $this->command->error('Nursing department not found.');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 238, 'code' => 'NURS-501', 'name' => 'Nursing Exit Exam 2015', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 238, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Nursing Exit Exam 2015 (NURS-501).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Nursing Exit Exam 2015',
            'description' => '2015 Ethiopian Nursing Exit Examination covering Maternal Health, Child Health, Mental Health, Professional Ethics, Research Methods, and Nursing Management.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 238,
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
                'question_text' => 'An infant was referred from private clinic to a health center with the diagnosis of severe anemia. On physical examination, the nurse found that infant\'s MUAC was less than 11.5cm, WFL less than -3Z score, bilateral pitting edema and RBS less than 40mg/dl. What is the most appropriate management for this infant?',
                'answer' => 'b. Give 1st dose of antibiotic and refer',
                'explanation' => 'This infant has severe acute malnutrition with medical complications (bilateral pitting edema, MUAC <11.5cm, WFL <-3Z, hypoglycemia RBS <40mg/dl). According to IMNCI, the infant requires immediate antibiotic treatment and referral to a stabilization center for inpatient care. OTP (d) is for severe acute malnutrition without medical complications. Oral amoxicillin alone (a) is insufficient. Folic acid (c) does not address the acute emergency.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Give oral amoxicillin for seven days', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Give 1st dose of antibiotic and refer', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Give folic acid supplement for anemia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Admit the infant on OTP program', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An 18-month-old child with the complaints of ear pain and draining of pus from the ear for the last eight days was brought to under-five OPD. What is the appropriate management for this child according to IMNCI?',
                'answer' => 'b. Treat with amoxicillin for 5 days',
                'explanation' => 'According to IMNCI, a child with ear pain and pus draining from the ear for more than 2 weeks is classified as chronic ear infection. For acute ear infection with discharge for less than 2 weeks, the treatment is oral amoxicillin for 5 days. Referral (a, c) is not required unless there are complications. Quinolone ear drops (d) are for chronic suppurative otitis media.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Give first dose of ampicillin and refer', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Treat with amoxicillin for 5 days', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Give first dose chloramphenicol and refer', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Treat with quinolone ear drop for 2 weeks', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 30-year-old pregnant woman has come to an ANC clinic with complaints of headache, abdominal pain, vomiting and difficulty of breathing during sleeping for two weeks duration. Her blood pressure is 100/70mmHg, Pulse rate is 80/min and fetal heartbeat is 140/min. On physical examination, she has markedly enlarged abdomen and gestational age of 34 weeks. The nurse has suspected that the woman is at greater risk for amniotic fluid disorder. Which is the most pertinent characteristic that indicates the disorder?',
                'answer' => 'd. Enlarged abdomen',
                'explanation' => 'Polyhydramnios (excess amniotic fluid) is characterized by a markedly enlarged abdomen for gestational age. The uterus is larger than expected. Difficulty of breathing (b) can occur due to pressure on the diaphragm but is not the most pertinent characteristic. Vomiting (a) and abdominal pain (c) are nonspecific.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vomiting', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Difficulty of breathing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Abdominal pain', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Enlarged abdomen', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A researcher wants to conduct trends of malaria case for the last five years in low land district. The researcher collected confirmed malaria cases from health facilities around the district. The results were 145 cases in 2014; 276 cases in 2015; 356 cases in 2016; 217 cases in 2017 and 467 cases in 2018. Finally, the researcher wanted to present these findings with graph. What is the most appropriate method of data presentation to be used by a researcher?',
                'answer' => 'c. Line graph',
                'explanation' => 'A line graph is the most appropriate for showing trends over time (time series data). Malaria cases over five years represent a trend that is best visualized with a line graph. Histogram (a) is for frequency distribution of continuous data. Scatter plot (b) shows relationship between two variables. Frequency polygon (d) is for frequency distributions.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Histogram', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Scatter plot', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Line graph', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Frequency polygon', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 16-year-old boy with brief psychotic disorder came to a clinic with contractions of muscles that result in abnormal movement, tongue protrusion and difficulty of breathing. Symptoms developed after taking two doses of prescribed haloperidol 5 mg orally. What is the best initial treatment for this boy?',
                'answer' => 'c. Discontinue the drug and refer',
                'explanation' => 'The boy is experiencing acute dystonia, an extrapyramidal side effect of haloperidol. The best initial treatment is to discontinue the offending drug and refer for appropriate management (which may include anticholinergic agents like benztropine). Reducing the dose (a) is insufficient. Diazepam (b) is not the treatment of choice for acute dystonia. Switching antipsychotics (d) may be considered later.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reduce dose of antipsychotic', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Give 10 mg diazepam intravenously', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Discontinue the drug and refer', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Switch to another antipsychotic', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A group of patients with substance use disorder were admitted to substance rehabilitation center. Most of them deny their problem. The nurse is preparing a teaching plan for them to help their recovery. What is the most appropriate information to be included in the nursing plan?',
                'answer' => 'a. Focus on change in the patient\'s motivation probably has the best impact',
                'explanation' => 'Denial is common in substance use disorder. Enhancing motivation for change is a key nursing intervention. The nurse should focus on motivational strategies. Communicating that substance use is not related to weakness (b) may be partially true but is not the most appropriate teaching point. Encouraging substance use (c) is harmful. Stating recovery without treatment (d) is false.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Focus on change in the patient\'s motivation probably has the best impact', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Communicate that substance use is a problem not related to individual weakness', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Communicate one can use substance for their stress relieving effect', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Persons with substance-related problems can recover without formal treatment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse was giving care for pregnant women at ANC clinic. The MUAC measurement result for a 26 week normotensive mother is 21 cm, for a 30 weeks HIV positive mother 21 cm, for a 38 week RH negative mother 21cm and for 16 week primigravida mother 21cm. Which mother mostly requires nutritional counseling?',
                'answer' => 'a. HIV positive mother',
                'explanation' => 'MUAC <21 cm indicates malnutrition. All mothers have MUAC of 21 cm, which is borderline. However, the HIV positive mother has increased nutritional needs due to HIV infection, which increases metabolic demands. She is most at risk and requires priority nutritional counseling. The other mothers also need counseling but the HIV positive mother has the highest risk.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'HIV positive mother', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'RH negative mother', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Normotensive mother', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Primigravida mother', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse in the PMTCT unit has prepared a nursing care plan to provide a holistic care to HIV exposed infants. A mother planned to stop breast-feeding today following the advice from the nurse. On the follow up visit schedule, the nurse planned to do a rapid antibody test. When is the best time to do the antibody test in this case scenario?',
                'answer' => 'c. At 6 weeks',
                'explanation' => 'For HIV-exposed infants, the first rapid antibody test is recommended at 6 weeks of age. This is the standard time for early infant diagnosis. Testing at birth (b) is too early. Testing at 10 weeks (d) or 12 weeks (a) may be done for confirmatory testing but 6 weeks is the recommended first test.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'At 12 weeks', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'At birth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'At 6 weeks', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'At 10 weeks', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 25-year-old woman came to a hospital with a complaint of distressing dream of an attempted rape for the last six months. She had difficulty in falling and staying asleep, unable to have love feeling, irritable and outburst to tear. The nurse is considering a diagnosis of post-traumatic stress disorder. What criterion is necessarily lacking to support the diagnosis?',
                'answer' => 'b. Direct exposure to traumatic event or witnessing as it occurred to others',
                'explanation' => 'For PTSD diagnosis, the person must have been exposed to a traumatic event. The question states she has "distressing dream of an attempted rape" but does not confirm that she directly experienced or witnessed the traumatic event. The other options (a, c, d) are symptoms she may have. The essential criterion lacking is confirmation of exposure to the traumatic event.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Efforts to avoid activities, places, or people that remind the trauma', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Direct exposure to traumatic event or witnessing as it occurred to others', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Recurrent experiences of feeling detached from self', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Recurrent experiences of unreality of surroundings', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman who came to a health center was diagnosed with malaria. Inquiring from the patient just if oral medication would be suitable for her, the nurse who made the diagnosis gave the patient a prescription. What is the most likely patient right that the nurse breached?',
                'answer' => 'd. The right to get information',
                'explanation' => 'The nurse did not provide the patient with information about her diagnosis, treatment options, or the reasons for choosing oral medication. The patient has the right to be informed about her condition and treatment. The nurse breached the right to information by prescribing without explaining.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The right to get respect from the nurse', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The right to choose treatment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The right to control one\'s own life', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The right to get information', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 54-year-old man was believed to be in good health when admitted for an elective surgery. Few hours after surgery, the nurse noted a sharp increase in his pulse rate and brief intense grand mal convulsion. His wife reported that he has 10 year history of excessive alcohol drinking. What is the priority nursing action for this patient?',
                'answer' => 'd. Consult the physician immediately',
                'explanation' => 'The patient is showing signs of alcohol withdrawal (tachycardia, seizures) which can be life-threatening. The priority nursing action is to consult the physician immediately for medical management. Handover (a), close follow-up (b), and recording (c) are important but not the priority when the patient is in acute distress.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Handover the patient properly to a nurse in next turn', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Follow the patient closely', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Record findings in recording book', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Consult the physician immediately', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 26-year-old woman came to a clinic and complained about persistent feeling of sadness, hopelessness, sleep disturbance and loss of interest. The mental status examination revealed that she had difficulty to sustain attention. What are the core symptoms in the diagnosis of the above patient?',
                'answer' => 'd. Depressed mood and/or loss of interest',
                'explanation' => 'The core symptoms of major depressive disorder are depressed mood and/or loss of interest or pleasure (anhedonia). These must be present for diagnosis. Hopelessness (a, b), distractibility (a, c), and sleep disturbance (c) are additional symptoms but not core symptoms.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hopelessness and/or distractibility', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Loss of interest and/or hopelessness', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Distractibility and/or sleep disturbance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Depressed mood and/or loss of interest', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 20-year-old woman was brought to a clinic by her husband who reported that she has been showing persistently extreme happiness, grandiosity, distractibility and talkativeness for the last five weeks. She has also hearing of voices in the absence of external stimuli for the last one week. What is the most likely diagnosis of this woman?',
                'answer' => 'b. Bipolar I disorder manic episode with psychotic feature',
                'explanation' => 'The woman has manic symptoms (extreme happiness, grandiosity, distractibility, talkativeness) lasting more than one week, plus psychotic features (auditory hallucinations). This meets criteria for Bipolar I disorder, manic episode with psychotic features. Without psychosis (a) would be correct. Brief psychotic disorder (c) does not include mood symptoms. Depressive episode (d) is incorrect.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bipolar I disorder manic episode', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Bipolar I disorder manic episode with psychotic feature', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Brief psychotic disorder', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bipolar I disorder depressive episode', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The morning shift nurse had left a ward earlier by giving and recording the 8 O\'clock medication. The afternoon nurse checked the patient\'s card and found the medication was administered earlier than the schedule. The nurse became angry and wants to share the issue to the head nurse. What is the most appropriate reason to accuse the morning shift nurse?',
                'answer' => 'b. Negligence',
                'explanation' => 'Negligence is the failure to provide the standard of care that a reasonably competent nurse would provide. Administering medication earlier than scheduled without a valid reason constitutes negligence. Commission of care (a) is doing something wrong. Omission of care (c) is failing to do something. Breach of duty (d) is a legal term for violating a duty of care.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Commission of care', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Negligence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Omission of care', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Breach of duty', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Gender office of the city administration organizes a workshop on improving gender equality. Based on the invitation, the CEO of the general hospital made a speech at the event representing the hospital. What is the most likely managerial role played by the CEO?',
                'answer' => 'a. Figurehead',
                'explanation' => 'The figurehead role is a ceremonial role where the manager represents the organization at official functions. The CEO making a speech at a workshop represents the hospital in a ceremonial capacity. Monitor (b) gathers information. Influencer (c) is not a standard managerial role. Liaison (d) connects with external contacts.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Figurehead', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Monitor', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Influencer', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Liaison', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman at GA of 14-week was admitted to a hospital for severe and persistent nausea and vomiting. Physical examination shows that she had dry lip and mucous membrane, is acutely sick looking and warm to touch. Laboratory results show ketone +4 and urine output of 300ml in 24hours. What is the most appropriate plan of action for this mother?',
                'answer' => 'b. Administering fluid for the mother',
                'explanation' => 'The woman has hyperemesis gravidarum with severe dehydration (dry lips, mucous membranes, ketone +4, oliguria). The priority is fluid replacement with IV fluids. Total parenteral nutrition (a) is not the first step. Oral food (c) is not tolerated. Anti-emetics (d) are important but fluid replacement is the priority.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Providing total parenteral nutrition', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Administering fluid for the mother', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Advise the mother to take oral food', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Administer anti-emetics immediately', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse is preparing a care plan for a 45-year-old newly admitted patient who was relatively healthy one day ago. On assessment, the patient looks confused, disoriented, and irritable and could not recognize where he is. He frequently pulls out the infusion set. What is the priority nursing intervention for this patient?',
                'answer' => 'b. Assist his orientation',
                'explanation' => 'The patient is experiencing acute confusion (delirium). The priority nursing intervention is to assist orientation by providing frequent reminders of time, place, and person. Assisting memory (a) is not the priority. Restraining (c) should be avoided if possible. Controlling behavior (d) is not the priority.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assist his memory', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Assist his orientation', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Restrain the patient', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Control his behavior', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse working in ART clinic, heard about HIV positive patient who is in love with his neighbor during counseling on his status. The nurse counseled him to stop the relationship. The patient offended and shouted; "I want to infect her and many more so shut-up your mouth". What is the appropriate action to be taken by the nurse?',
                'answer' => 'd. Further communication and counseling with the patient',
                'explanation' => 'The patient is expressing anger and making threatening statements. The nurse should continue communication and counseling to address his emotional distress and concerns. Breaching confidentiality (a, b) is unethical unless there is a clear threat to a specific individual. Accusing him (c) would escalate the situation.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tell his HIV status to the emergency nurse', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Tell his status to management team', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Accuse him for endangering the health of the public', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Further communication and counseling with the patient', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 12-year-old child was brought to pediatrics OPD of a health center with a complaint of sustained fever and fatigue. On physical examination, the nurse noted rose spots in his skin and relative bradycardia. What is the most likely cause of the child\'s illness?',
                'answer' => 'b. Typhoid fever',
                'explanation' => 'Rose spots on the skin and relative bradycardia are classic signs of typhoid fever. Sustained fever and fatigue are also consistent. Bacillary dysentery (a) presents with bloody diarrhea. Amoebiasis (c) presents with bloody diarrhea and abdominal pain. Giardiasis (d) presents with diarrhea and malabsorption.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bacillary Dysentery', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Typhoid fever', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Amoebiasis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Giardiasis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A newly graduated female nurse planned to start professional services and applied to a private hospital. The human resource of the hospital asked her to bring the evidence that indicates legal permit that the government agency grants her to practice as a BSC nurse. What is the most likely requirement the nurse must fulfill?',
                'answer' => 'c. License evidence',
                'explanation' => 'A license is the legal permit granted by a government agency that allows an individual to practice a profession. The nurse must provide her professional license. Certification (a) is a voluntary credential. Accreditation (b) is for institutions. Registration (d) is the process of enrolling on a registry.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Certification evidence', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Accreditation evidence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'License evidence', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Registration evidence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 68-year-old woman was brought to a hospital due to progressive deterioration of memory and language ability in the last two years. Her son reports that she couldn\'t stay at home, wandering on the street and often miss to return to home. During examination, she is alert, has memory problem and talks alone appearing as if discussing with someone. What is the most likely outcome of treating this patient?',
                'answer' => 'c. Behavioral control with delaying of cognitive deterioration',
                'explanation' => 'The woman has dementia (likely Alzheimer\'s disease) with progressive cognitive decline. Treatment aims to control behavioral symptoms and delay further cognitive deterioration. Full return to pre-morbid functioning (b) is not possible. Partial return (d) is also unlikely. Peaceful death (a) is not the treatment outcome.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Peaceful death within a short period of time', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Eventual full return to pre morbid level of functioning', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Behavioral control with delaying of cognitive deterioration', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Eventual partial return of pre morbid level of functioning', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse researcher studied a hypothesis which read as "Frequent consumption of fruits and vegetables is protective for the occurrence of stomach cancer". He recruited 198 subjects recently diagnosed with stomach cancer and 396 subjects free of stomach cancer. All subjects were asked about their fruit and vegetable consumption during the past one year. What is the most likely study design that the researcher used?',
                'answer' => 'd. Case-control',
                'explanation' => 'A case-control study starts with cases (stomach cancer patients) and controls (without cancer) and looks back at past exposure (fruit and vegetable consumption). This is the design used. Cross-sectional (a) measures exposure and outcome at one time. Ecological (b) uses population-level data. Cohort (c) follows exposed and unexposed groups forward.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cross-sectional', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ecological', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cohort', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Case-control', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 31-year-old daily laborer chews khat everyday despite repeated conflict with his wife due to economic problem of his substance use habit. In the last two years, his working hours were only in the morning and he spends the whole afternoon using khat to feel free from stressing symptoms. What is the most likely diagnosis of this person?',
                'answer' => 'a. Stimulant use disorder',
                'explanation' => 'The person shows a pattern of khat (stimulant) use that causes significant impairment (conflict with wife, economic problems, reduced working hours) and continues despite these problems. This meets criteria for stimulant use disorder. Intoxication (b) is acute. Unspecified (c) is used when criteria are not met. Withdrawal (d) occurs when stopping use.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Stimulant use disorder', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Stimulant intoxication', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Unspecified stimulant related disorder', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stimulant withdrawal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A measles outbreak occurred in the woreda following mass population displacement because of conflict. Then, the head of woreda health office reported the outbreak situation for the Medias and other people outside the organization. What is the most likely managerial role the head played at the time?',
                'answer' => 'a. Spokesperson',
                'explanation' => 'The spokesperson role involves communicating information to people outside the organization. The head reported the outbreak to the media and external people, which is the spokesperson role. Disseminator (b) shares information within the organization. Liaison (c) connects with external contacts. Monitor (d) gathers information.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Spokesperson', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Disseminator', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Liaison', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Monitor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A breast feeding mother came to postnatal clinic with the complaints of left side breast swelling and unable to feed her baby. On physical examination, the nurse identified that she has irregular mass and breast tenderness on her both breasts. What is the most likely nursing diagnosis for this client?',
                'answer' => 'c. Risk for infection',
                'explanation' => 'The mother has breast engorgement or mastitis (breast swelling, tenderness, irregular mass). The most likely nursing diagnosis is risk for infection because mastitis can progress to infection. Imbalanced body temperature (a) may occur with infection but risk for infection is more specific. Risk for injury (b) and impaired skin integrity (d) are less relevant.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Risk for imbalanced body temperature', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Risk for injury', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Risk for infection', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Risk for impaired skin integrity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nine-year-old child was brought to a pediatric OPD with complaints of nausea and tenderness. The nurse has suspected that the child may have appendicitis. What additional sign is needed to reach in this diagnosis?',
                'answer' => 'a. Positive rovsing sign',
                'explanation' => 'Rovsing\'s sign is pain in the right lower quadrant when palpating the left lower quadrant, which is a classic sign of appendicitis. Barlow sign (b) is for hip dysplasia. Kernig sign (c) and Brudzinski sign (d) are for meningitis.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Positive rovsing sign', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Positive barlow sign', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Positive kernig sign', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Positive brudszinski sign', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A postpartum woman from a rural area was admitted to gynecologic ward with a diagnosis of vesico-vaginal fistula. A nursing diagnosis was made as "Disturbed body image related to foul smelling odor as manifested by woman\'s verbalization". What is the priority nursing intervention for the woman?',
                'answer' => 'c. Teach the woman about positive self-talk',
                'explanation' => 'The nursing diagnosis is disturbed body image. The priority intervention is to help the woman develop a positive self-image through positive self-talk and cognitive restructuring. Economic empowerment (a), balanced diet (b), and self-care information (d) are important but do not directly address the disturbed body image.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Empower the woman with economical status', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Encourage the woman to take balance diet', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Teach the woman about positive self-talk', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Provide information on self-care activities', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A mother brought her three-year-old child to an emergency clinic. The child was comatous and apneic on arrival. Also, no sign of palpable chest for ten seconds as well as dilated pupils, and absence of respiratory movements which are the typical findings. What is the most likely initial nursing intervention for the above case?',
                'answer' => 'd. Mechanical ventilation and chest compression',
                'explanation' => 'The child is in cardiopulmonary arrest (comatose, apneic, no palpable chest, dilated pupils, no respiratory movements). The initial nursing intervention is CPR with mechanical ventilation and chest compressions. Gastric lavage (a, b) is not appropriate. NG tube feeding (c) is not appropriate during resuscitation.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Chest compression and gastric lavage', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Middle chest trust and gastric lavage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'NG tube feeding and chest compression', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mechanical ventilation and chest compression', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A researcher has planned to assess prevalence of anemia and associated factor among ANC attendant mothers in health center \'X\'. The researcher wants to review the cards of the mothers which were kept in electronic data base. What is the most likely sampling technique to be used by the researcher?',
                'answer' => 'a. Simple random sampling',
                'explanation' => 'When a sampling frame is available (electronic database of cards), simple random sampling is the most appropriate technique. It gives every mother an equal chance of selection. Cluster sampling (b) is for geographically dispersed populations. Multistage sampling (c) involves multiple stages. Stratified sampling (d) is for heterogeneous groups.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Simple random sampling', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Cluster sampling', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Multistage sampling', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stratified sampling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 34th week pregnant woman was admitted to a maternity ward with hyper emesis gravidarum. At the time of admission, her blood pressure was 90/50 mmHg, Pulse rate was 100/min and she was vomiting frequently. She had dry mouth and poor concentration. Her lab investigation results show that 3+ ketone in urine, 2+ proteins and her HCT is 35 percent. What is the most appropriate management for this woman?',
                'answer' => 'd. Start RL with 40 percent dextrose',
                'explanation' => 'The woman has hyperemesis gravidarum with dehydration (dry mouth, poor concentration, ketone 3+, tachycardia). The priority is IV fluid replacement with Ringer\'s Lactate and dextrose to correct dehydration and ketosis. NG tube feeding (a) is not the first step. Terminating pregnancy (b) is not indicated. NPO (c) is not appropriate; she needs fluids.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Start NG tube feeding', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Terminate the pregnancy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Put the woman on NPO', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Start RL with 40 percent dextrose', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 42-year-old male patient was going to have amputation due to gangrene. If he is amputated, he will lose his properties which will be transferred to his brother according to cultural practices in the area. If the procedure is not done, the patient will die. The nurse in charge convinced the patient about the procedure. What principle is most likely applied in the case?',
                'answer' => 'a. Paternalism',
                'explanation' => 'Paternalism is when a healthcare professional makes a decision for the patient based on what they believe is best for the patient, overriding the patient\'s autonomy. The nurse convinced the patient to undergo amputation to save his life, which is a paternalistic action. Veracity (b) is truthfulness. Compassion (c) is empathy. Proportionality (d) is balancing benefits and harms.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Paternalism', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Veracity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Compassion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Proportionality', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse who works in scabies prevalent community wants to design a different means to prevent the disease in the community in collaboration with stakeholders. What is the most appropriate prevention strategy to be used by the nurse?',
                'answer' => 'a. Provision of adequate water for personal hygiene',
                'explanation' => 'Scabies is transmitted by direct skin-to-skin contact and is associated with poor hygiene and overcrowding. Providing adequate water for personal hygiene (washing clothes, bedding, and body) is the most appropriate prevention strategy. Swimming (b), discharging water (c), and avoiding drinking water (d) are not related to scabies prevention.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Provision of adequate water for personal hygiene', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Prevention swimming and crossing in the infected water', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Discharging the accumulated water from the area', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Avoidance drinking of contaminated water', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 68-year-old woman has come to a nurse with a manifestation of chills, rigor, fever, head ache, diarrhea, hallucinations, abdominal pain, and ache. The nurse suspected that the patient is with malaria. After observing repeated cases, the nurse wanted to design disease prevention strategy that can apply in the community. What is the most likely strategy to prevent the disease in this scenario?',
                'answer' => 'd. Discharging the accumulated water from the area',
                'explanation' => 'Malaria is transmitted by mosquitoes that breed in stagnant water. Discharging accumulated water from the area eliminates mosquito breeding sites, which is a key prevention strategy. Isolation (a) is not applicable. Treatment (b) is for infected individuals, not prevention. Avoiding contaminated water (c) prevents waterborne diseases, not malaria.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Isolation of an individual who develop the disease', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Treatment of an individual who develop the disease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Avoid drinking of contaminated water', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Discharging the accumulated water from the area', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A postpartum mother visited a hospital after three hours of home delivery with a complaint of bleeding for three hours. On arrival, she has slight vaginal bleeding, pale conjunctiva, and cold clammy skin. The uterus is soft and spongy on palpation. Her blood pressure was 90/60 mmHg, pulse rate was 82/min and temperature was 37.3 degree centigrade. What is the priority nursing intervention for this mother?',
                'answer' => 'b. Massage the uterus',
                'explanation' => 'The mother has postpartum hemorrhage due to uterine atony (soft and spongy uterus). The priority nursing intervention is to massage the uterus to stimulate contraction and stop bleeding. Oxytocin (a) is given after massage. IV fluid (c) is important but massage is the immediate priority. Uterine tamponade (d) is used if other measures fail.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Give oxytocin IM', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Massage the uterus', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Start IV fluid', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Apply uterine tamponade', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A four month postpartum woman came to family planning clinic upon return of her menstrual period. The nurse discussed about contraception options, their side effects and time of initiation. The woman decided to use implanon. What is the appropriate site to administer this contraception?',
                'answer' => 'd. On inner side of upper arm',
                'explanation' => 'Implanon (etonogestrel implant) is inserted subdermally on the inner side of the upper arm, about 8-10 cm from the elbow. This is the standard insertion site. Gluteal muscle (a), outer thigh (b), and deltoid (c) are not correct sites for implant insertion.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'On the Gluteal muscle', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Outer side of the thigh', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'On the deltoid muscle', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'On inner side of upper arm', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A primigravida pregnant woman was admitted to a gynecology ward with hyperemesis gravidarum. During admission, her blood pressure was 80/50mmHg and Pulse rate was 100/min. She had dry mouth and poor concentration. Laboratory investigation results show urine ketone 3+, urine proteins 2+ and her HCT is 35 percent. She has been managed with two bags of ringer lactate with two vials of 40 percent dextrose. What is the most appropriate sign that indicates her improvement?',
                'answer' => 'c. Ketone free urine',
                'explanation' => 'Ketone-free urine indicates that the patient\'s dehydration and starvation ketosis have resolved, which is the most appropriate sign of improvement in hyperemesis gravidarum. Increased blood glucose (a) may occur with dextrose administration but does not indicate overall improvement. Increased hematocrit (b) would indicate worsening dehydration. Protein-free urine (d) may occur but ketone-free urine is more specific.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increase blood glucose', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Increased hematocrit level', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ketone free urine', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Protein free urine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A two-year-old baby was admitted to pediatric ward with a diagnosis of septic arthritis. The nurse planned for an intervention that would enhance wound healing. What is the priority intervention the nurse should give?',
                'answer' => 'a. Administer systemic antibiotic',
                'explanation' => 'Septic arthritis is a serious infection of the joint. The priority intervention is to administer systemic antibiotics to eradicate the infection, which is essential for wound healing. Instilling antibiotics (b) is not the primary route. High protein diet (c) supports healing but is not the priority. Debridement (d) may be needed but antibiotics are the first priority.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Administer systemic antibiotic', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Instill antibiotics to the affected joint', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administer high protein diet', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Debride of infected wound', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A postnatal woman with cesarean section wound developed vomiting and bleeding in the recovery unit. Her blood pressure was 90/50mmHg, temperature was 36 degree centigrade, pulse rate was 120/min, and urine output was 500ml/24 hour. Her hematocrit level was 38 percent (normal range 33-42 percent). Which parameter indicates maternal wellbeing after four hour?',
                'answer' => 'd. Stable Vital sign',
                'explanation' => 'Stable vital signs indicate that the mother is not deteriorating and is recovering well. Urine output of 20ml/hour (b) is below the normal 30ml/hour and indicates inadequate perfusion. Initiation of breastfeeding (a) is important but not the best indicator of wellbeing. Pink conjunctiva (c) is a sign of adequate hemoglobin but not the primary indicator.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Initiation of breast feeding', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Urine output of 20ml/hour', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pink congestive', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stable Vital sign', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A nurse who is working in a district wants to educate the community about how to treat water by using locally available materials. On the course, the nurse prepares all the necessary material needed for water treatment. During teaching session, every participant was able to see and practice the water treatment process. What is the most likely teaching method used by this nurse?',
                'answer' => 'b. Demonstration',
                'explanation' => 'Demonstration is a teaching method where the instructor shows how to perform a procedure and then learners practice it. The participants were able to see and practice the water treatment process, which is characteristic of demonstration. Lecture (a) is verbal. Drama (c) is role-play. Brainstorming (d) is group idea generation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lecture', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Demonstration', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Drama', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Brainstorming', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old female patient was admitted to a medical ward with a diagnosis of DKA. The patient selected a treatment option that is best for her after being informed about all treatment options. After five days of treatment, the patient progressed well and was discharged. However, since she has no money to pay, she is kept in the ward till the hospital manager will come and decide. What is the most likely encountered disrespect to the patient?',
                'answer' => 'b. Detention in facility',
                'explanation' => 'Detaining a patient in the facility because she cannot pay is a violation of her rights and constitutes detention in facility. Dignified care (a) refers to respectful treatment. Nonconsented care (c) is treatment without consent. Abandonment (d) is leaving the patient without care.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'No dignified care', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Detention in facility', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Nonconsented care', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Abandonment of care', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A two-day-old male neonate was admitted to NICU for thermal care. On physical examination, the newborn has pink palms and soles, and yellow discoloration in the face and eyes. Based on IMNCI classification, what is the most likely diagnosis of the neonate?',
                'answer' => 'a. Jaundice',
                'explanation' => 'The neonate has yellow discoloration of the face and eyes, which indicates jaundice. Pink palms and soles indicate that the jaundice is not severe (jaundice that extends to palms and soles is severe). Therefore, the diagnosis is jaundice (not severe). Severe jaundice (b) would have yellow palms and soles. No jaundice (c) is incorrect. Uncomplicated jaundice (d) is not a standard IMNCI classification.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Jaundice', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Severe jaundice', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'No jaundice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Uncomplicated jaundice', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old man came to a hospital and reported auditory hallucination of one day duration. The onset is reported to be two hours after drinking five bottles of beer. He has no previous history of mental illness and no insight of what happened to him. What is the most likely diagnosis for this case?',
                'answer' => 'c. Alcohol induced psychotic disorder',
                'explanation' => 'The man developed auditory hallucinations shortly after heavy alcohol consumption. There is no previous history of mental illness. The most likely diagnosis is alcohol-induced psychotic disorder. Schizophreniform disorder (a) requires symptoms for 1-6 months. Alcohol withdrawal (b) occurs after stopping alcohol, not after drinking. Brief psychotic disorder (d) is not substance-induced.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Schizophreniform disorder', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Alcohol withdrawal syndrome', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Alcohol induced psychotic disorder', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Brief psychotic disorder', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An Adolescent came to a pediatric OPD with complaints of fever, erythema, and warmth. On examination, there was focal tenderness over a tibial bone and the culture result revealed methicillin-resistant staphylococcus. What is the most appropriate drug of choice for this patient?',
                'answer' => 'c. Vancomycin and cefotaxime',
                'explanation' => 'The culture revealed methicillin-resistant Staphylococcus aureus (MRSA). Vancomycin is the drug of choice for MRSA. Cefotaxime is added for broad-spectrum coverage. Oxacillin (a) and nafcillin (b) are penicillins effective against methicillin-sensitive Staphylococcus, not MRSA. Vancomycin and oxacillin (d) is redundant because oxacillin is ineffective against MRSA.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Oxacillin and cefotaxime', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Nafcillin and cefotaxime', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Vancomycin and cefotaxime', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Vancomycin and oxacillin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman came to a hospital at her 36th gestation with complaint of headache, anxiety, paler palm and weakness. Laboratory investigation indicates that her hemoglobin level was 10 g/dL (Normal Hgb for late pregnancy=11.0-13.8 g/dl) and she was diagnosed with anemia. What patient\'s outcome criterion is the most important to prioritize nursing diagnosis?',
                'answer' => 'a. Free from headache',
                'explanation' => 'The patient\'s most important outcome criterion is relief from headache, which indicates improvement in anemia and adequate oxygenation. While Hgb >13 g/dL (b) is ideal, it may not be achievable immediately. Free from anxiety (c) and subsiding from pale discoloration (d) are also important but headache relief is the priority indicator of improvement.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Free from headache', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Having Hgb greater than 13 g/dL', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Free from anxiety', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Subside from pale discoloration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse who is working as a ward head in a hospital developed annual plan with hospital staff teams. However, they failed to achieve the plan because of inability of mobilizing the human and material resources from the hospital. What is the most likely management function that causes low achievement of this ward?',
                'answer' => 'c. Organizing',
                'explanation' => 'Organizing is the management function that involves mobilizing resources (human, material, financial) to achieve objectives. Failure to mobilize resources indicates a problem with organizing. Planning (a) is setting objectives. Controlling (b) is monitoring performance. Directing (d) is leading and motivating staff.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Planning', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Controlling', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Organizing', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Directing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 30-year-old female patient was diagnosed with ovarian cancer and the oncologist decided the need for radiation therapy. The nurse in charge explained the risk of infertility secondary to radiation therapy. She refused radiation therapy and at the same time she had strong desire to have children. The procedure was done to save her life; she was cured of ovarian cancer and develop infertility. What ethical principle most likely forced the health care team\'s action?',
                'answer' => 'b. Beneficence',
                'explanation' => 'Beneficence is the ethical principle of doing good and acting in the patient\'s best interest. The healthcare team performed the procedure to save her life, which is a beneficent action. Autonomy (a) would respect her refusal. Justice (c) is fairness. Nonmaleficence (d) is doing no harm.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Autonomy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Beneficence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Justice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Nonmaleficence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 21-year-old woman came to a hospital soon after she delivered her first baby at home. The woman complains of the baby\'s inability to breastfeed. On examination, the nurse found that baby weighs 2.0kg and is unable to breast fed. What is the most likely nutritional status of the neonate?',
                'answer' => 'b. Low birth weight',
                'explanation' => 'A birth weight of 2.0 kg is below the normal range (2.5-4.0 kg). This is classified as low birth weight. Obese (a) and overweight (d) are above normal. Normal birth weight (c) is 2.5-4.0 kg.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Obese baby', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Low birth weight', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Normal birth weight', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Over weight baby', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse observed medication administration error made by his friend working in medical ward. Due to this, the patient developed minor complication and treated. What is the first thing the nurse must do?',
                'answer' => 'd. Confront his friend',
                'explanation' => 'The first thing the nurse must do is confront his friend directly about the medication error. This allows for immediate correction and prevention of future errors. Following secretly (a) is not appropriate. Reporting to the director (b) or legal body (c) may be necessary later but confronting the friend first is the immediate action.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Follow secretly and supervise', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Report to the nurse director', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Report to the legal judiciary body', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Confront his friend', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A community-based research was conducted on children by the team of nurses in one of a region. The finding indicated that the prevalence of Vitamin A deficiency on X1B classification was 1 percent among under-five children. Therefore, the team recommended interventions to address the deficiency. What is the most appropriate way of vitamin A supplementation to this community?',
                'answer' => 'd. Supplementation of children 6-month intervals after 6 months of infancy',
                'explanation' => 'Vitamin A supplementation is recommended for children aged 6-59 months at 6-month intervals. This is the standard public health intervention for vitamin A deficiency. Supplementation of pregnant women (a) and postpartum women (b) is not the primary strategy. Supplementation from birth to 6 months (c) is not recommended because breast milk provides sufficient vitamin A.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Supplementation of women during 1st 1 months of pregnancy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Supplementation of women 6-month intervals postpartum', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Supplementation of children from birth to 6-months of infancy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Supplementation of children 6-month intervals after 6 months of infancy', 'is_correct' => 1],
                ]
            ],
            // Questions 50-100 are duplicates of earlier questions in the provided list
            [
                'question_text' => 'A nurse in the PMTCT unit has prepared a nursing care plan to provide a holistic care to HIV exposed infants. A mother planned to stop breast-feeding today following the advice from the nurse. On the follow up visit schedule, the nurse planned to do a rapid antibody test. When is the best time to do the antibody test in this case scenario?',
                'answer' => 'c. At 6 weeks',
                'explanation' => 'For HIV-exposed infants, the first rapid antibody test is recommended at 6 weeks of age. This is the standard time for early infant diagnosis. Testing at birth (b) is too early. Testing at 10 weeks (d) or 12 weeks (a) may be done for confirmatory testing but 6 weeks is the recommended first test.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'At 12 weeks', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'At birth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'At 6 weeks', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'At 10 weeks', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 25-year-old woman came to a hospital with a complaint of distressing dream of an attempted rape for the last six months. She had difficulty in falling and staying asleep, unable to have love feeling, irritable and outburst to tear. The nurse is considering a diagnosis of post-traumatic stress disorder. What criterion is necessarily lacking to support the diagnosis?',
                'answer' => 'b. Direct exposure to traumatic event or witnessing as it occurred to others',
                'explanation' => 'For PTSD diagnosis, the person must have been exposed to a traumatic event. The question states she has "distressing dream of an attempted rape" but does not confirm that she directly experienced or witnessed the traumatic event. The other options (a, c, d) are symptoms she may have. The essential criterion lacking is confirmation of exposure to the traumatic event.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Efforts to avoid activities, places, or people that remind the trauma', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Direct exposure to traumatic event or witnessing as it occurred to others', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Recurrent experiences of feeling detached from self', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Recurrent experiences of unreality of surroundings', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman who came to a health center was diagnosed with malaria. Inquiring from the patient just if oral medication would be suitable for her, the nurse who made the diagnosis gave the patient a prescription. What is the most likely patient right that the nurse breached?',
                'answer' => 'd. The right to get information',
                'explanation' => 'The nurse did not provide the patient with information about her diagnosis, treatment options, or the reasons for choosing oral medication. The patient has the right to be informed about her condition and treatment. The nurse breached the right to information by prescribing without explaining.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The right to get respect from the nurse', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The right to choose treatment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The right to control one\'s own life', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The right to get information', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 54-year-old man was believed to be in good health when admitted for an elective surgery. Few hours after surgery, the nurse noted a sharp increase in his pulse rate and brief intense grand mal convulsion. His wife reported that he has 10 year history of excessive alcohol drinking. What is the priority nursing action for this patient?',
                'answer' => 'd. Consult the physician immediately',
                'explanation' => 'The patient is showing signs of alcohol withdrawal (tachycardia, seizures) which can be life-threatening. The priority nursing action is to consult the physician immediately for medical management. Handover (a), close follow-up (b), and recording (c) are important but not the priority when the patient is in acute distress.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Handover the patient properly to a nurse in next turn', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Follow the patient closely', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Record findings in recording book', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Consult the physician immediately', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 26-year-old woman came to a clinic and complained about persistent feeling of sadness, hopelessness, sleep disturbance and loss of interest. The mental status examination revealed that she had difficulty to sustain attention. What are the core symptoms in the diagnosis of the above patient?',
                'answer' => 'd. Depressed mood and/or loss of interest',
                'explanation' => 'The core symptoms of major depressive disorder are depressed mood and/or loss of interest or pleasure (anhedonia). These must be present for diagnosis. Hopelessness (a, b), distractibility (a, c), and sleep disturbance (c) are additional symptoms but not core symptoms.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hopelessness and/or distractibility', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Loss of interest and/or hopelessness', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Distractibility and/or sleep disturbance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Depressed mood and/or loss of interest', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 20-year-old woman was brought to a clinic by her husband who reported that she has been showing persistently extreme happiness, grandiosity, distractibility and talkativeness for the last five weeks. She has also hearing of voices in the absence of external stimuli for the last one week. What is the most likely diagnosis of this woman?',
                'answer' => 'b. Bipolar I disorder manic episode with psychotic feature',
                'explanation' => 'The woman has manic symptoms (extreme happiness, grandiosity, distractibility, talkativeness) lasting more than one week, plus psychotic features (auditory hallucinations). This meets criteria for Bipolar I disorder, manic episode with psychotic features. Without psychosis (a) would be correct. Brief psychotic disorder (c) does not include mood symptoms. Depressive episode (d) is incorrect.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bipolar I disorder manic episode', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Bipolar I disorder manic episode with psychotic feature', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Brief psychotic disorder', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bipolar I disorder depressive episode', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The morning shift nurse had left a ward earlier by giving and recording the 8 O\'clock medication. The afternoon nurse checked the patient\'s card and found the medication was administered earlier than the schedule. The nurse became angry and wants to share the issue to the head nurse. What is the most appropriate reason to accuse the morning shift nurse?',
                'answer' => 'b. Negligence',
                'explanation' => 'Negligence is the failure to provide the standard of care that a reasonably competent nurse would provide. Administering medication earlier than scheduled without a valid reason constitutes negligence. Commission of care (a) is doing something wrong. Omission of care (c) is failing to do something. Breach of duty (d) is a legal term for violating a duty of care.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Commission of care', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Negligence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Omission of care', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Breach of duty', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Gender office of the city administration organizes a workshop on improving gender equality. Based on the invitation, the CEO of the general hospital made a speech at the event representing the hospital. What is the most likely managerial role played by the CEO?',
                'answer' => 'a. Figurehead',
                'explanation' => 'The figurehead role is a ceremonial role where the manager represents the organization at official functions. The CEO making a speech at a workshop represents the hospital in a ceremonial capacity. Monitor (b) gathers information. Influencer (c) is not a standard managerial role. Liaison (d) connects with external contacts.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Figurehead', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Monitor', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Influencer', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Liaison', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman at GA of 14-week was admitted to a hospital for severe and persistent nausea and vomiting. Physical examination shows that she had dry lip and mucous membrane, is acutely sick looking and warm to touch. Laboratory results show ketone +4 and urine output of 300ml in 24hours. What is the most appropriate plan of action for this mother?',
                'answer' => 'b. Administering fluid for the mother',
                'explanation' => 'The woman has hyperemesis gravidarum with severe dehydration (dry lips, mucous membranes, ketone +4, oliguria). The priority is fluid replacement with IV fluids. Total parenteral nutrition (a) is not the first step. Oral food (c) is not tolerated. Anti-emetics (d) are important but fluid replacement is the priority.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Providing total parenteral nutrition', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Administering fluid for the mother', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Advise the mother to take oral food', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Administer anti-emetics immediately', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse is preparing a care plan for a 45-year-old newly admitted patient who was relatively healthy one day ago. On assessment, the patient looks confused, disoriented, and irritable and could not recognize where he is. He frequently pulls out the infusion set. What is the priority nursing intervention for this patient?',
                'answer' => 'b. Assist his orientation',
                'explanation' => 'The patient is experiencing acute confusion (delirium). The priority nursing intervention is to assist orientation by providing frequent reminders of time, place, and person. Assisting memory (a) is not the priority. Restraining (c) should be avoided if possible. Controlling behavior (d) is not the priority.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assist his memory', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Assist his orientation', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Restrain the patient', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Control his behavior', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse working in ART clinic, heard about HIV positive patient who is in love with his neighbor during counseling on his status. The nurse counseled him to stop the relationship. The patient offended and shouted; "I want to infect her and many more so shut-up your mouth". What is the appropriate action to be taken by the nurse?',
                'answer' => 'd. Further communication and counseling with the patient',
                'explanation' => 'The patient is expressing anger and making threatening statements. The nurse should continue communication and counseling to address his emotional distress and concerns. Breaching confidentiality (a, b) is unethical unless there is a clear threat to a specific individual. Accusing him (c) would escalate the situation.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tell his HIV status to the emergency nurse', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Tell his status to management team', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Accuse him for endangering the health of the public', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Further communication and counseling with the patient', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 12-year-old child was brought to pediatrics OPD of a health center with a complaint of sustained fever and fatigue. On physical examination, the nurse noted rose spots in his skin and relative bradycardia. What is the most likely cause of the child\'s illness?',
                'answer' => 'b. Typhoid fever',
                'explanation' => 'Rose spots on the skin and relative bradycardia are classic signs of typhoid fever. Sustained fever and fatigue are also consistent. Bacillary dysentery (a) presents with bloody diarrhea. Amoebiasis (c) presents with bloody diarrhea and abdominal pain. Giardiasis (d) presents with diarrhea and malabsorption.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bacillary Dysentery', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Typhoid fever', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Amoebiasis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Giardiasis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A newly graduated female nurse planned to start professional services and applied to a private hospital. The human resource of the hospital asked her to bring the evidence that indicates legal permit that the government agency grants her to practice as a BSC nurse. What is the most likely requirement the nurse must fulfill?',
                'answer' => 'c. License evidence',
                'explanation' => 'A license is the legal permit granted by a government agency that allows an individual to practice a profession. The nurse must provide her professional license. Certification (a) is a voluntary credential. Accreditation (b) is for institutions. Registration (d) is the process of enrolling on a registry.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Certification evidence', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Accreditation evidence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'License evidence', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Registration evidence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 68-year-old woman was brought to a hospital due to progressive deterioration of memory and language ability in the last two years. Her son reports that she couldn\'t stay at home, wandering on the street and often miss to return to home. During examination, she is alert, has memory problem and talks alone appearing as if discussing with someone. What is the most likely outcome of treating this patient?',
                'answer' => 'c. Behavioral control with delaying of cognitive deterioration',
                'explanation' => 'The woman has dementia (likely Alzheimer\'s disease) with progressive cognitive decline. Treatment aims to control behavioral symptoms and delay further cognitive deterioration. Full return to pre-morbid functioning (b) is not possible. Partial return (d) is also unlikely. Peaceful death (a) is not the treatment outcome.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Peaceful death within a short period of time', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Eventual full return to pre morbid level of functioning', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Behavioral control with delaying of cognitive deterioration', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Eventual partial return of pre morbid level of functioning', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse researcher studied a hypothesis which read as "Frequent consumption of fruits and vegetables is protective for the occurrence of stomach cancer". He recruited 198 subjects recently diagnosed with stomach cancer and 396 subjects free of stomach cancer. All subjects were asked about their fruit and vegetable consumption during the past one year. What is the most likely study design that the researcher used?',
                'answer' => 'd. Case-control',
                'explanation' => 'A case-control study starts with cases (stomach cancer patients) and controls (without cancer) and looks back at past exposure (fruit and vegetable consumption). This is the design used. Cross-sectional (a) measures exposure and outcome at one time. Ecological (b) uses population-level data. Cohort (c) follows exposed and unexposed groups forward.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cross-sectional', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ecological', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cohort', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Case-control', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 31-year-old daily laborer chews khat everyday despite repeated conflict with his wife due to economic problem of his substance use habit. In the last two years, his working hours were only in the morning and he spends the whole afternoon using khat to feel free from stressing symptoms. What is the most likely diagnosis of this person?',
                'answer' => 'a. Stimulant use disorder',
                'explanation' => 'The person shows a pattern of khat (stimulant) use that causes significant impairment (conflict with wife, economic problems, reduced working hours) and continues despite these problems. This meets criteria for stimulant use disorder. Intoxication (b) is acute. Unspecified (c) is used when criteria are not met. Withdrawal (d) occurs when stopping use.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Stimulant use disorder', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Stimulant intoxication', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Unspecified stimulant related disorder', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stimulant withdrawal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A measles outbreak occurred in the woreda following mass population displacement because of conflict. Then, the head of woreda health office reported the outbreak situation for the Medias and other people outside the organization. What is the most likely managerial role the head played at the time?',
                'answer' => 'a. Spokesperson',
                'explanation' => 'The spokesperson role involves communicating information to people outside the organization. The head reported the outbreak to the media and external people, which is the spokesperson role. Disseminator (b) shares information within the organization. Liaison (c) connects with external contacts. Monitor (d) gathers information.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Spokesperson', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Disseminator', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Liaison', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Monitor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A breast feeding mother came to postnatal clinic with the complaints of left side breast swelling and unable to feed her baby. On physical examination, the nurse identified that she has irregular mass and breast tenderness on her both breasts. What is the most likely nursing diagnosis for this client?',
                'answer' => 'c. Risk for infection',
                'explanation' => 'The mother has breast engorgement or mastitis (breast swelling, tenderness, irregular mass). The most likely nursing diagnosis is risk for infection because mastitis can progress to infection. Imbalanced body temperature (a) may occur with infection but risk for infection is more specific. Risk for injury (b) and impaired skin integrity (d) are less relevant.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Risk for imbalanced body temperature', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Risk for injury', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Risk for infection', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Risk for impaired skin integrity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nine-year-old child was brought to a pediatric OPD with complaints of nausea and tenderness. The nurse has suspected that the child may have appendicitis. What additional sign is needed to reach in this diagnosis?',
                'answer' => 'a. Positive rovsing sign',
                'explanation' => 'Rovsing\'s sign is pain in the right lower quadrant when palpating the left lower quadrant, which is a classic sign of appendicitis. Barlow sign (b) is for hip dysplasia. Kernig sign (c) and Brudzinski sign (d) are for meningitis.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Positive rovsing sign', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Positive barlow sign', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Positive kernig sign', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Positive brudszinski sign', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A postpartum woman from a rural area was admitted to gynecologic ward with a diagnosis of vesico-vaginal fistula. A nursing diagnosis was made as "Disturbed body image related to foul smelling odor as manifested by woman\'s verbalization". What is the priority nursing intervention for the woman?',
                'answer' => 'c. Teach the woman about positive self-talk',
                'explanation' => 'The nursing diagnosis is disturbed body image. The priority intervention is to help the woman develop a positive self-image through positive self-talk and cognitive restructuring. Economic empowerment (a), balanced diet (b), and self-care information (d) are important but do not directly address the disturbed body image.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Empower the woman with economical status', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Encourage the woman to take balance diet', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Teach the woman about positive self-talk', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Provide information on self-care activities', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A mother brought her three-year-old child to an emergency clinic. The child was comatous and apneic on arrival. Also, no sign of palpable chest for ten seconds as well as dilated pupils, and absence of respiratory movements which are the typical findings. What is the most likely initial nursing intervention for the above case?',
                'answer' => 'd. Mechanical ventilation and chest compression',
                'explanation' => 'The child is in cardiopulmonary arrest (comatose, apneic, no palpable chest, dilated pupils, no respiratory movements). The initial nursing intervention is CPR with mechanical ventilation and chest compressions. Gastric lavage (a, b) is not appropriate. NG tube feeding (c) is not appropriate during resuscitation.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Chest compression and gastric lavage', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Middle chest trust and gastric lavage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'NG tube feeding and chest compression', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mechanical ventilation and chest compression', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A researcher has planned to assess prevalence of anemia and associated factor among ANC attendant mothers in health center \'X\'. The researcher wants to review the cards of the mothers which were kept in electronic data base. What is the most likely sampling technique to be used by the researcher?',
                'answer' => 'a. Simple random sampling',
                'explanation' => 'When a sampling frame is available (electronic database of cards), simple random sampling is the most appropriate technique. It gives every mother an equal chance of selection. Cluster sampling (b) is for geographically dispersed populations. Multistage sampling (c) involves multiple stages. Stratified sampling (d) is for heterogeneous groups.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Simple random sampling', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Cluster sampling', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Multistage sampling', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stratified sampling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 34th week pregnant woman was admitted to a maternity ward with hyper emesis gravidarum. At the time of admission, her blood pressure was 90/50 mmHg, Pulse rate was 100/min and she was vomiting frequently. She had dry mouth and poor concentration. Her lab investigation results show that 3+ ketone in urine, 2+ proteins and her HCT is 35 percent. What is the most appropriate management for this woman?',
                'answer' => 'd. Start RL with 40 percent dextrose',
                'explanation' => 'The woman has hyperemesis gravidarum with dehydration (dry mouth, poor concentration, ketone 3+, tachycardia). The priority is IV fluid replacement with Ringer\'s Lactate and dextrose to correct dehydration and ketosis. NG tube feeding (a) is not the first step. Terminating pregnancy (b) is not indicated. NPO (c) is not appropriate; she needs fluids.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Start NG tube feeding', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Terminate the pregnancy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Put the woman on NPO', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Start RL with 40 percent dextrose', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 42-year-old male patient was going to have amputation due to gangrene. If he is amputated, he will lose his properties which will be transferred to his brother according to cultural practices in the area. If the procedure is not done, the patient will die. The nurse in charge convinced the patient about the procedure. What principle is most likely applied in the case?',
                'answer' => 'a. Paternalism',
                'explanation' => 'Paternalism is when a healthcare professional makes a decision for the patient based on what they believe is best for the patient, overriding the patient\'s autonomy. The nurse convinced the patient to undergo amputation to save his life, which is a paternalistic action. Veracity (b) is truthfulness. Compassion (c) is empathy. Proportionality (d) is balancing benefits and harms.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Paternalism', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Veracity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Compassion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Proportionality', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse who works in scabies prevalent community wants to design a different means to prevent the disease in the community in collaboration with stakeholders. What is the most appropriate prevention strategy to be used by the nurse?',
                'answer' => 'a. Provision of adequate water for personal hygiene',
                'explanation' => 'Scabies is transmitted by direct skin-to-skin contact and is associated with poor hygiene and overcrowding. Providing adequate water for personal hygiene (washing clothes, bedding, and body) is the most appropriate prevention strategy. Swimming (b), discharging water (c), and avoiding drinking water (d) are not related to scabies prevention.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Provision of adequate water for personal hygiene', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Prevention swimming and crossing in the infected water', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Discharging the accumulated water from the area', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Avoidance drinking of contaminated water', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 68-year-old woman has come to a nurse with a manifestation of chills, rigor, fever, head ache, diarrhea, hallucinations, abdominal pain, and ache. The nurse suspected that the patient is with malaria. After observing repeated cases, the nurse wanted to design disease prevention strategy that can apply in the community. What is the most likely strategy to prevent the disease in this scenario?',
                'answer' => 'd. Discharging the accumulated water from the area',
                'explanation' => 'Malaria is transmitted by mosquitoes that breed in stagnant water. Discharging accumulated water from the area eliminates mosquito breeding sites, which is a key prevention strategy. Isolation (a) is not applicable. Treatment (b) is for infected individuals, not prevention. Avoiding contaminated water (c) prevents waterborne diseases, not malaria.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Isolation of an individual who develop the disease', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Treatment of an individual who develop the disease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Avoid drinking of contaminated water', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Discharging the accumulated water from the area', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A postpartum mother visited a hospital after three hours of home delivery with a complaint of bleeding for three hours. On arrival, she has slight vaginal bleeding, pale conjunctiva, and cold clammy skin. The uterus is soft and spongy on palpation. Her blood pressure was 90/60 mmHg, pulse rate was 82/min and temperature was 37.3 degree centigrade. What is the priority nursing intervention for this mother?',
                'answer' => 'b. Massage the uterus',
                'explanation' => 'The mother has postpartum hemorrhage due to uterine atony (soft and spongy uterus). The priority nursing intervention is to massage the uterus to stimulate contraction and stop bleeding. Oxytocin (a) is given after massage. IV fluid (c) is important but massage is the immediate priority. Uterine tamponade (d) is used if other measures fail.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Give oxytocin IM', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Massage the uterus', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Start IV fluid', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Apply uterine tamponade', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A four month postpartum woman came to family planning clinic upon return of her menstrual period. The nurse discussed about contraception options, their side effects and time of initiation. The woman decided to use implanon. What is the appropriate site to administer this contraception?',
                'answer' => 'd. On inner side of upper arm',
                'explanation' => 'Implanon (etonogestrel implant) is inserted subdermally on the inner side of the upper arm, about 8-10 cm from the elbow. This is the standard insertion site. Gluteal muscle (a), outer thigh (b), and deltoid (c) are not correct sites for implant insertion.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'On the Gluteal muscle', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Outer side of the thigh', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'On the deltoid muscle', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'On inner side of upper arm', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A primigravida pregnant woman was admitted to a gynecology ward with hyperemesis gravidarum. During admission, her blood pressure was 80/50mmHg and Pulse rate was 100/min. She had dry mouth and poor concentration. Laboratory investigation results show urine ketone 3+, urine proteins 2+ and her HCT is 35 percent. She has been managed with two bags of ringer lactate with two vials of 40 percent dextrose. What is the most appropriate sign that indicates her improvement?',
                'answer' => 'c. Ketone free urine',
                'explanation' => 'Ketone-free urine indicates that the patient\'s dehydration and starvation ketosis have resolved, which is the most appropriate sign of improvement in hyperemesis gravidarum. Increased blood glucose (a) may occur with dextrose administration but does not indicate overall improvement. Increased hematocrit (b) would indicate worsening dehydration. Protein-free urine (d) may occur but ketone-free urine is more specific.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increase blood glucose', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Increased hematocrit level', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ketone free urine', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Protein free urine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A two-year-old baby was admitted to pediatric ward with a diagnosis of septic arthritis. The nurse planned for an intervention that would enhance wound healing. What is the priority intervention the nurse should give?',
                'answer' => 'a. Administer systemic antibiotic',
                'explanation' => 'Septic arthritis is a serious infection of the joint. The priority intervention is to administer systemic antibiotics to eradicate the infection, which is essential for wound healing. Instilling antibiotics (b) is not the primary route. High protein diet (c) supports healing but is not the priority. Debridement (d) may be needed but antibiotics are the first priority.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Administer systemic antibiotic', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Instill antibiotics to the affected joint', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administer high protein diet', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Debride of infected wound', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A postnatal woman with cesarean section wound developed vomiting and bleeding in the recovery unit. Her blood pressure was 90/50mmHg, temperature was 36 degree centigrade, pulse rate was 120/min, and urine output was 500ml/24 hour. Her hematocrit level was 38 percent (normal range 33-42 percent). Which parameter indicates maternal wellbeing after four hour?',
                'answer' => 'd. Stable Vital sign',
                'explanation' => 'Stable vital signs indicate that the mother is not deteriorating and is recovering well. Urine output of 20ml/hour (b) is below the normal 30ml/hour and indicates inadequate perfusion. Initiation of breastfeeding (a) is important but not the best indicator of wellbeing. Pink conjunctiva (c) is a sign of adequate hemoglobin but not the primary indicator.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Initiation of breast feeding', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Urine output of 20ml/hour', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pink congestive', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stable Vital sign', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A nurse who is working in a district wants to educate the community about how to treat water by using locally available materials. On the course, the nurse prepares all the necessary material needed for water treatment. During teaching session, every participant was able to see and practice the water treatment process. What is the most likely teaching method used by this nurse?',
                'answer' => 'b. Demonstration',
                'explanation' => 'Demonstration is a teaching method where the instructor shows how to perform a procedure and then learners practice it. The participants were able to see and practice the water treatment process, which is characteristic of demonstration. Lecture (a) is verbal. Drama (c) is role-play. Brainstorming (d) is group idea generation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lecture', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Demonstration', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Drama', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Brainstorming', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old female patient was admitted to a medical ward with a diagnosis of DKA. The patient selected a treatment option that is best for her after being informed about all treatment options. After five days of treatment, the patient progressed well and was discharged. However, since she has no money to pay, she is kept in the ward till the hospital manager will come and decide. What is the most likely encountered disrespect to the patient?',
                'answer' => 'b. Detention in facility',
                'explanation' => 'Detaining a patient in the facility because she cannot pay is a violation of her rights and constitutes detention in facility. Dignified care (a) refers to respectful treatment. Nonconsented care (c) is treatment without consent. Abandonment (d) is leaving the patient without care.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'No dignified care', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Detention in facility', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Nonconsented care', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Abandonment of care', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A two-day-old male neonate was admitted to NICU for thermal care. On physical examination, the newborn has pink palms and soles, and yellow discoloration in the face and eyes. Based on IMNCI classification, what is the most likely diagnosis of the neonate?',
                'answer' => 'a. Jaundice',
                'explanation' => 'The neonate has yellow discoloration of the face and eyes, which indicates jaundice. Pink palms and soles indicate that the jaundice is not severe (jaundice that extends to palms and soles is severe). Therefore, the diagnosis is jaundice (not severe). Severe jaundice (b) would have yellow palms and soles. No jaundice (c) is incorrect. Uncomplicated jaundice (d) is not a standard IMNCI classification.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Jaundice', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Severe jaundice', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'No jaundice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Uncomplicated jaundice', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 26-year-old man came to a hospital and reported auditory hallucination of one day duration. The onset is reported to be two hours after drinking five bottles of beer. He has no previous history of mental illness and no insight of what happened to him. What is the most likely diagnosis for this case?',
                'answer' => 'c. Alcohol induced psychotic disorder',
                'explanation' => 'The man developed auditory hallucinations shortly after heavy alcohol consumption. There is no previous history of mental illness. The most likely diagnosis is alcohol-induced psychotic disorder. Schizophreniform disorder (a) requires symptoms for 1-6 months. Alcohol withdrawal (b) occurs after stopping alcohol, not after drinking. Brief psychotic disorder (d) is not substance-induced.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Schizophreniform disorder', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Alcohol withdrawal syndrome', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Alcohol induced psychotic disorder', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Brief psychotic disorder', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An Adolescent came to a pediatric OPD with complaints of fever, erythema, and warmth. On examination, there was focal tenderness over a tibial bone and the culture result revealed methicillin-resistant staphylococcus. What is the most appropriate drug of choice for this patient?',
                'answer' => 'c. Vancomycin and cefotaxime',
                'explanation' => 'The culture revealed methicillin-resistant Staphylococcus aureus (MRSA). Vancomycin is the drug of choice for MRSA. Cefotaxime is added for broad-spectrum coverage. Oxacillin (a) and nafcillin (b) are penicillins effective against methicillin-sensitive Staphylococcus, not MRSA. Vancomycin and oxacillin (d) is redundant because oxacillin is ineffective against MRSA.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Oxacillin and cefotaxime', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Nafcillin and cefotaxime', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Vancomycin and cefotaxime', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Vancomycin and oxacillin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman came to a hospital at her 36th gestation with complaint of headache, anxiety, paler palm and weakness. Laboratory investigation indicates that her hemoglobin level was 10 g/dL (Normal Hgb for late pregnancy=11.0-13.8 g/dl) and she was diagnosed with anemia. What patient\'s outcome criterion is the most important to prioritize nursing diagnosis?',
                'answer' => 'a. Free from headache',
                'explanation' => 'The patient\'s most important outcome criterion is relief from headache, which indicates improvement in anemia and adequate oxygenation. While Hgb >13 g/dL (b) is ideal, it may not be achievable immediately. Free from anxiety (c) and subsiding from pale discoloration (d) are also important but headache relief is the priority indicator of improvement.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Free from headache', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Having Hgb greater than 13 g/dL', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Free from anxiety', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Subside from pale discoloration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse who is working as a ward head in a hospital developed annual plan with hospital staff teams. However, they failed to achieve the plan because of inability of mobilizing the human and material resources from the hospital. What is the most likely management function that causes low achievement of this ward?',
                'answer' => 'c. Organizing',
                'explanation' => 'Organizing is the management function that involves mobilizing resources (human, material, financial) to achieve objectives. Failure to mobilize resources indicates a problem with organizing. Planning (a) is setting objectives. Controlling (b) is monitoring performance. Directing (d) is leading and motivating staff.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Planning', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Controlling', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Organizing', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Directing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 30-year-old female patient was diagnosed with ovarian cancer and the oncologist decided the need for radiation therapy. The nurse in charge explained the risk of infertility secondary to radiation therapy. She refused radiation therapy and at the same time she had strong desire to have children. The procedure was done to save her life; she was cured of ovarian cancer and develop infertility. What ethical principle most likely forced the health care team\'s action?',
                'answer' => 'b. Beneficence',
                'explanation' => 'Beneficence is the ethical principle of doing good and acting in the patient\'s best interest. The healthcare team performed the procedure to save her life, which is a beneficent action. Autonomy (a) would respect her refusal. Justice (c) is fairness. Nonmaleficence (d) is doing no harm.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Autonomy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Beneficence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Justice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Nonmaleficence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 21-year-old woman came to a hospital soon after she delivered her first baby at home. The woman complains of the baby\'s inability to breastfeed. On examination, the nurse found that baby weighs 2.0kg and is unable to breast fed. What is the most likely nutritional status of the neonate?',
                'answer' => 'b. Low birth weight',
                'explanation' => 'A birth weight of 2.0 kg is below the normal range (2.5-4.0 kg). This is classified as low birth weight. Obese (a) and overweight (d) are above normal. Normal birth weight (c) is 2.5-4.0 kg.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Obese baby', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Low birth weight', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Normal birth weight', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Over weight baby', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A nurse observed medication administration error made by his friend working in medical ward. Due to this, the patient developed minor complication and treated. What is the first thing the nurse must do?',
                'answer' => 'd. Confront his friend',
                'explanation' => 'The first thing the nurse must do is confront his friend directly about the medication error. This allows for immediate correction and prevention of future errors. Following secretly (a) is not appropriate. Reporting to the director (b) or legal body (c) may be necessary later but confronting the friend first is the immediate action.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Follow secretly and supervise', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Report to the nurse director', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Report to the legal judiciary body', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Confront his friend', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A community-based research was conducted on children by the team of nurses in one of a region. The finding indicated that the prevalence of Vitamin A deficiency on X1B classification was 1 percent among under-five children. Therefore, the team recommended interventions to address the deficiency. What is the most appropriate way of vitamin A supplementation to this community?',
                'answer' => 'd. Supplementation of children 6-month intervals after 6 months of infancy',
                'explanation' => 'Vitamin A supplementation is recommended for children aged 6-59 months at 6-month intervals. This is the standard public health intervention for vitamin A deficiency. Supplementation of pregnant women (a) and postpartum women (b) is not the primary strategy. Supplementation from birth to 6 months (c) is not recommended because breast milk provides sufficient vitamin A.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Supplementation of women during 1st 1 months of pregnancy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Supplementation of women 6-month intervals postpartum', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Supplementation of children from birth to 6-months of infancy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Supplementation of children 6-month intervals after 6 months of infancy', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A nurse in the PMTCT unit has prepared a nursing care plan to provide a holistic care to HIV exposed infants. A mother planned to stop breast-feeding today following the advice from the nurse. On the follow up visit schedule, the nurse planned to do a rapid antibody test. When is the best time to do the antibody test in this case scenario?',
                'answer' => 'c. At 6 weeks',
                'explanation' => 'For HIV-exposed infants, the first rapid antibody test is recommended at 6 weeks of age. This is the standard time for early infant diagnosis. Testing at birth (b) is too early. Testing at 10 weeks (d) or 12 weeks (a) may be done for confirmatory testing but 6 weeks is the recommended first test.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'At 12 weeks', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'At birth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'At 6 weeks', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'At 10 weeks', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 25-year-old woman came to a hospital with a complaint of distressing dream of an attempted rape for the last six months. She had difficulty in falling and staying asleep, unable to have love feeling, irritable and outburst to tear. The nurse is considering a diagnosis of post-traumatic stress disorder. What criterion is necessarily lacking to support the diagnosis?',
                'answer' => 'b. Direct exposure to traumatic event or witnessing as it occurred to others',
                'explanation' => 'For PTSD diagnosis, the person must have been exposed to a traumatic event. The question states she has "distressing dream of an attempted rape" but does not confirm that she directly experienced or witnessed the traumatic event. The other options (a, c, d) are symptoms she may have. The essential criterion lacking is confirmation of exposure to the traumatic event.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Efforts to avoid activities, places, or people that remind the trauma', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Direct exposure to traumatic event or witnessing as it occurred to others', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Recurrent experiences of feeling detached from self', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Recurrent experiences of unreality of surroundings', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman who came to a health center was diagnosed with malaria. Inquiring from the patient just if oral medication would be suitable for her, the nurse who made the diagnosis gave the patient a prescription. What is the most likely patient right that the nurse breached?',
                'answer' => 'd. The right to get information',
                'explanation' => 'The nurse did not provide the patient with information about her diagnosis, treatment options, or the reasons for choosing oral medication. The patient has the right to be informed about her condition and treatment. The nurse breached the right to information by prescribing without explaining.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The right to get respect from the nurse', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The right to choose treatment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The right to control one\'s own life', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The right to get information', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 54-year-old man was believed to be in good health when admitted for an elective surgery. Few hours after surgery, the nurse noted a sharp increase in his pulse rate and brief intense grand mal convulsion. His wife reported that he has 10 year history of excessive alcohol drinking. What is the priority nursing action for this patient?',
                'answer' => 'd. Consult the physician immediately',
                'explanation' => 'The patient is showing signs of alcohol withdrawal (tachycardia, seizures) which can be life-threatening. The priority nursing action is to consult the physician immediately for medical management. Handover (a), close follow-up (b), and recording (c) are important but not the priority when the patient is in acute distress.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Handover the patient properly to a nurse in next turn', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Follow the patient closely', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Record findings in recording book', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Consult the physician immediately', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 26-year-old woman came to a clinic and complained about persistent feeling of sadness, hopelessness, sleep disturbance and loss of interest. The mental status examination revealed that she had difficulty to sustain attention. What are the core symptoms in the diagnosis of the above patient?',
                'answer' => 'd. Depressed mood and/or loss of interest',
                'explanation' => 'The core symptoms of major depressive disorder are depressed mood and/or loss of interest or pleasure (anhedonia). These must be present for diagnosis. Hopelessness (a, b), distractibility (a, c), and sleep disturbance (c) are additional symptoms but not core symptoms.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hopelessness and/or distractibility', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Loss of interest and/or hopelessness', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Distractibility and/or sleep disturbance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Depressed mood and/or loss of interest', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A 20-year-old woman was brought to a clinic by her husband who reported that she has been showing persistently extreme happiness, grandiosity, distractibility and talkativeness for the last five weeks. She has also hearing of voices in the absence of external stimuli for the last one week. What is the most likely diagnosis of this woman?',
                'answer' => 'b. Bipolar I disorder manic episode with psychotic feature',
                'explanation' => 'The woman has manic symptoms (extreme happiness, grandiosity, distractibility, talkativeness) lasting more than one week, plus psychotic features (auditory hallucinations). This meets criteria for Bipolar I disorder, manic episode with psychotic features. Without psychosis (a) would be correct. Brief psychotic disorder (c) does not include mood symptoms. Depressive episode (d) is incorrect.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bipolar I disorder manic episode', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Bipolar I disorder manic episode with psychotic feature', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Brief psychotic disorder', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bipolar I disorder depressive episode', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The morning shift nurse had left a ward earlier by giving and recording the 8 O\'clock medication. The afternoon nurse checked the patient\'s card and found the medication was administered earlier than the schedule. The nurse became angry and wants to share the issue to the head nurse. What is the most appropriate reason to accuse the morning shift nurse?',
                'answer' => 'b. Negligence',
                'explanation' => 'Negligence is the failure to provide the standard of care that a reasonably competent nurse would provide. Administering medication earlier than scheduled without a valid reason constitutes negligence. Commission of care (a) is doing something wrong. Omission of care (c) is failing to do something. Breach of duty (d) is a legal term for violating a duty of care.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Commission of care', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Negligence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Omission of care', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Breach of duty', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Gender office of the city administration organizes a workshop on improving gender equality. Based on the invitation, the CEO of the general hospital made a speech at the event representing the hospital. What is the most likely managerial role played by the CEO?',
                'answer' => 'a. Figurehead',
                'explanation' => 'The figurehead role is a ceremonial role where the manager represents the organization at official functions. The CEO making a speech at a workshop represents the hospital in a ceremonial capacity. Monitor (b) gathers information. Influencer (c) is not a standard managerial role. Liaison (d) connects with external contacts.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Figurehead', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Monitor', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Influencer', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Liaison', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pregnant woman at GA of 14-week was admitted to a hospital for severe and persistent nausea and vomiting. Physical examination shows that she had dry lip and mucous membrane, is acutely sick looking and warm to touch. Laboratory results show ketone +4 and urine output of 300ml in 24hours. What is the most appropriate plan of action for this mother?',
                'answer' => 'b. Administering fluid for the mother',
                'explanation' => 'The woman has hyperemesis gravidarum with severe dehydration (dry lips, mucous membranes, ketone +4, oliguria). The priority is fluid replacement with IV fluids. Total parenteral nutrition (a) is not the first step. Oral food (c) is not tolerated. Anti-emetics (d) are important but fluid replacement is the priority.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Providing total parenteral nutrition', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Administering fluid for the mother', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Advise the mother to take oral food', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Administer anti-emetics immediately', 'is_correct' => 0],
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

        $this->command->info("Seeded {$order} questions with options for Nursing Exit Exam 2015.");
    }
}

