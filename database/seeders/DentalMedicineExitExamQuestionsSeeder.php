<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DentalMedicineExitExamQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        // The canonical Dental Medicine exit exam is created (and its 100
        // questions seeded) by Academic\DentalMedicineExitExamSeeder, which
        // owns exam id 10032. The exams table has no title/exam_category_id
        // columns, so the original lookup here would have silently created a
        // phantom exam. Follow the DVM pattern instead: attach to the
        // canonical exam and skip when it is already populated.
        $examId = 10032;

        if (!DB::table('exams')->where('id', $examId)->exists()) {
            $this->command->info('Dental Medicine exit exam (id ' . $examId . ') not found - run Academic\DentalMedicineExitExamSeeder first. Skipping.');
            return;
        }

        $existing = DB::table('exam_questions')->where('exam_id', $examId)->count();
        if ($existing > 0) {
            $this->command?->info("Dental Medicine Exit Exam questions already seeded ({$existing} questions). Skipping.");
            return;
        }

        // questions.topic_id is a required FK.
        $topicId = DB::table('topics')->min('id');
        if (!$topicId) {
            $this->command->error('No topics found - questions.topic_id is a required foreign key.');
            return;
        }

        $questions = [
            ['text' => 'After utilizing a set of dental instruments in a clinic, a dentist sorted them out into different categories so that they would be ready for processing. The instruments which were in contact with non-intact skin, mucous membranes or body fluid were in one category and they were sent for high-level disinfection since they are heat-sensitive to be put in a heat sterilizer. In which category do these instruments fall?', 'options' => ['Highly-critical', 'Semi-critical', 'Critical', 'Non-critical'], 'answer' => 1],
            ['text' => 'A patient was presented to the emergency department with a machine injury to the lower lip. The clinical examination revealed clear full thickness laceration of a third of the lower lip. What is the most effective management in this case?', 'options' => ['One-layer suturing', 'Two-layer suturing', 'Three-layer suturing', 'Four-layer suturing'], 'answer' => 2],
            ['text' => 'A 26 -year-old female patient came to a hospital with a complaint of swelling on left submandibular area of three years duration. On examination, she had firm, well-localized, non-tender and mobile mass. During surgical excision of the mass, antiseptic agent that is odorless, less toxic, inexpensive, with long residual effect was used for cleaning the site. What is the most likely used antiseptic agent in this patient?', 'options' => ['70 percent ethanol', 'Povidon-iodine', 'Chlorine dioxide', 'Benzalkonium chloride'], 'answer' => 1],
            ['text' => 'A 30 -year-old male patient came to an emergency room with a complaint of road traffic accident of two hours duration. During clinical evaluation, his vital sign was; BP 110/70 mmHg, PR 85 beat/minute, RR 28 breaths /minute, GCS 11, and oxygen saturation less than 85. He had drooling of blood mixed saliva from his mouth. He had no any facial bone fracture. Cervical spine fracture was not ruled out. What would be the first best airway management procedure in this case?', 'options' => ['Chin lifting', 'Jaw trusting', 'Inserting oral airway', 'Inserting nasal airway'], 'answer' => 1],
            ['text' => 'A dentist planned fixed prosthesis for a patient requiring replacement of missing 23 and 24 with artificial teeth. The dentist wanted to take diagnostic cast and selected alginate impression material. What is the most likely type of mixing technique to be applied manually?', 'options' => ['Circular', 'Up and down', 'Side by side', 'Figure of eight'], 'answer' => 3],
            ['text' => 'A 25-year-old male patient visits the dental OPD of a hospital for orthodontic consultation. The orthodontist conducts clinical examination of the patient and asks the dental surgeon to take an impression of the lower dental arch. What is the most appropriate impression tray to be used in this case?', 'options' => ['Perforated tray with no flanges', 'Perforated tray with low flanges', 'Perforated tray with high flanges', 'Perforated tray with moderate flanges'], 'answer' => 2],
            ['text' => 'A 50-year-old male patient comes to a dental clinic with a complaint of tooth ache. The patient discloses that he is taking medication for valvular heart disease. On physical examination, periodontal abscess is detected. The dentist plans to perform tooth extraction. What is the most serious complication due to tissue manipulation for this patient?', 'options' => ['Valvular prolapse', 'Sub-acute endocarditis', 'Infective endocarditis', 'Aortic stenosis'], 'answer' => 2],
            ['text' => 'A 10-year-old male patient came to a dental clinic after two hours duration facing dental injury to his anterior upper jaw by falling from a bicycle. During clinical examination he has palatal displacement of tooth number 11 which is not mobile upon palpation. Periapical radiographic examinations at 450, 900, and 1100 angles revealed small radiolucent line on the root surface. What is the most likely type of injury in this case?', 'options' => ['Crown Infarction', 'Crown-Root fracture', 'Cervical root fracture', 'Apical root fracture'], 'answer' => 3],
            ['text' => 'A seven-year-old male child was brought to dental clinic for the treatment of dental pain on his upper left back jaw. During exploration, there was soft brown discoloration on occlusal surface of tooth number 64. The pulp was found to have positive response upon vitality test and there were intact periapical structures upon radiographic evaluation. What is the most appropriate treatment for this case?', 'options' => ['Anti-pain', 'Tooth extraction', 'Root canal treatment', 'Restorative treatment'], 'answer' => 3],
            ['text' => 'A 35-year-old female patient visits to a dental clinic for dental restoration. During clinical examinations, she has small cavities with active caries on her multiple teeth. What is the best material to be selected to restore the cavities?', 'options' => ['Direct gold', 'Composite', 'Amalgam alloy', 'Glass ionomer cement'], 'answer' => 3],
            ['text' => 'A 43-year- old male patient comes to a dental clinic with a complaint of gum swelling and mobility of two left lower teeth four weeks duration. On clinical examination, he has fistulous tract associated with a deep pocket between tooth number 33 and 34, grade II mobility of tooth 34 which is slightly elevated from the socket. Otherwise, he has neither other signs of systemic involvement nor pain on the offending tooth. What is the most likely diagnosis in this case?', 'options' => ['Chronic periodontal abscess', 'Acute periodontal abscess', 'Chronic gingival abscess', 'Acute gingival abscess'], 'answer' => 0],
            ['text' => 'A dentist plans to provide oral health education to the community. She intends to inform, motivate and guide the people in order to improve their actions towards prevention of oral diseases and promotion of oral health. What is the most effective mass approach to be used in this case?', 'options' => ['Home visit', 'Symposium', 'Panel discussion', 'Television broadcast'], 'answer' => 3],
            ['text' => 'A dentist encountered a child with a suspicious sign of abuse and neglect. He assessed the child based on the chief compliant and his suspicions which was beyond the scope of dentist’s examination. The dentist is trying to maintain confidentiality during documentation of the case. What is most appropriate documentation action to ensure confidentiality?', 'options' => ['Include it with the clinical notes within the medical records', 'Take a personal note on a separate paper and put it in a separate area', 'Take a note on a separate paper and attach it to the medical record', 'Do not take note about the patient’s suspicion, but report to the authorities'], 'answer' => 1],
            ['text' => 'Two staff members of a certain hospital had a conflict about the nigh duty schedule. Hence they went to the coordinator to solve the problem since they did not reach in agreement. After listening to both of them, the coordinator managed the conflict by convincing one of the parties to leave his stand or his interest. What most likely conflict management strategy is applied by the coordinator?', 'options' => ['Win-Win', 'Win- Lose', 'Lose -Lose', 'Neither win nor Loss'], 'answer' => 1],
            ['text' => 'A 55-year-old patient with a history of Type II DM and hypertension was on lifestyle modifications. Assessment shows the presence of severe periodontal infections with overall poor oral health. The dental surgeon is looking for the strongest evidence to use an electronic toothbrush rather than the manual toothbrush to aid maintenance of effective oral hygiene. What is the most likely study design that can produce strong evidence to be used by the dental surgeon?', 'options' => ['Opinions of authorities', 'Randomized control trials', 'Cross-sectional comparative study', 'Cohort or Case control analytical study'], 'answer' => 1],
        ];

        DB::beginTransaction();
        try {
            $order = DB::table('exam_questions')->where('exam_id', $examId)->max('order_number') ?? 0;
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
                    'exam_id' => $examId,
                    'question_id' => $qId,
                    'order_number' => ++$order,
                ]);
            }

            DB::commit();
            $this->command->info('Seeded ' . count($questions) . ' questions for exam #' . $examId . '.');
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
