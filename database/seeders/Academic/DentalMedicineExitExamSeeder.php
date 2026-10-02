<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DentalMedicineExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10032;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (!$categoryId) {
            $this->command->error('exit-exam category not found!');
            return;
        }

        // Create department if missing
        $deptId = DB::table('departments')->where('topic_name', 'Dental Medicine')->value('id');
        if (!$deptId) {
            $deptId = DB::table('departments')->insertGetId([
                'id' => 141,
                'name' => 'Dental Medicine',
                'abbreviation' => 'DMD',
                'college_id' => 11,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ]);
            $this->command->info("Created department: Dental Medicine (id: {$deptId}).");
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 236, 'code' => 'DMD-501', 'name' => 'Dental Medicine Exit Exam Preparation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 236, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Dental Medicine Exit Exam Preparation (DMD-501).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Ethiopian Dental Medicine National Exit Examination',
            'description' => 'Comprehensive 100-item MCQ exit examination for Doctor of Dental Medicine (DMD) covering preclinical basic sciences and clinical sciences.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 236,
            'total_time' => 180,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Cleanup
        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('question_options')->whereIn('question_id', $questionIds)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            // THEME I — PRECLINICAL BASIC SCIENCES (Q1–Q13)
            // Dental Anatomy (Q1–Q4)
            [
                'question_text' => 'Which feature most reliably distinguishes a permanent maxillary central incisor from a permanent maxillary lateral incisor?',
                'answer' => 'A. The central incisor generally has a larger and broader crown',
                'explanation' => 'The permanent maxillary central incisor generally has a broader mesiodistal crown and is larger overall than the lateral incisor. Both normally have a single root and a cingulum.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The central incisor generally has a larger and broader crown', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The central incisor always has two roots', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The lateral incisor has no cingulum', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The lateral incisor has a larger mesiodistal dimension', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which permanent tooth most commonly has two roots?',
                'answer' => 'B. Maxillary first premolar',
                'explanation' => 'The maxillary first premolar commonly has two roots, although one-rooted variations occur. The other listed teeth generally have one root.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Maxillary central incisor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Maxillary first premolar', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Mandibular central incisor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Maxillary canine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A dentist is identifying an extracted mandibular first molar. Which feature would most strongly support the diagnosis?',
                'answer' => 'B. Two roots and five cusps',
                'explanation' => 'The permanent mandibular first molar characteristically has two roots and usually five cusps, including the distal cusp.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Three roots and three major cusps', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Two roots and five cusps', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'One root and four cusps', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Three roots and five cusps', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which feature is characteristic of primary molars compared with permanent molars?',
                'answer' => 'B. Larger pulp chambers relative to crown size',
                'explanation' => 'Primary teeth have relatively large pulp chambers and pulp horns, thinner enamel and dentin, and more prominent cervical ridges compared with permanent teeth.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Greater enamel thickness', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Larger pulp chambers relative to crown size', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Longer clinical crowns', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Less prominent cervical ridges', 'is_correct' => 0],
                ]
            ],
            // Oral Pathology (Q5–Q8)
            [
                'question_text' => 'A patient presents with a persistent white oral lesion that cannot be rubbed off and cannot be clinically classified as another specific disease. What is the most appropriate clinical term?',
                'answer' => 'B. Leukoplakia',
                'explanation' => 'Leukoplakia is a clinical diagnosis describing a predominantly white plaque that cannot be characterized as another definable disorder.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Candidiasis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Leukoplakia', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Leukoedema', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Linea alba', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A 58-year-old smoker presents with a persistent indurated ulcer on the lateral border of the tongue. The lesion has been present for six weeks. What is the most appropriate next step?',
                'answer' => 'C. Arrange appropriate biopsy and diagnostic evaluation',
                'explanation' => 'A persistent indurated ulcer on the lateral tongue is suspicious for malignancy. Prompt biopsy and appropriate diagnostic evaluation are required.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reassure the patient and review after one year', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Prescribe antifungal medication only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Arrange appropriate biopsy and diagnostic evaluation', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Remove the lesion with a toothbrush', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A well-defined unilocular radiolucency is located at the apex of a non-vital tooth. Which diagnosis is most likely?',
                'answer' => 'A. Radicular cyst',
                'explanation' => 'A radicular cyst is associated with the apex of a non-vital tooth and develops from inflammatory stimulation of epithelial remnants.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Radicular cyst', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Dentigerous cyst', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Odontogenic keratocyst', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Periapical cemento-osseous dysplasia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A young adult presents with painless expansion of the posterior mandible. Imaging shows a multilocular radiolucency with a characteristic "soap-bubble" appearance. Which diagnosis is most consistent?',
                'answer' => 'A. Ameloblastoma',
                'explanation' => 'Conventional ameloblastoma commonly occurs in the posterior mandible and may produce painless expansion with multilocular radiographic features.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ameloblastoma', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Periapical granuloma', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fibrous dysplasia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Condensing osteitis', 'is_correct' => 0],
                ]
            ],
            // Medical Ethics (Q9)
            [
                'question_text' => 'A competent adult patient requires extraction of a tooth but refuses the procedure after the dentist explains the diagnosis, alternatives, risks, and benefits. What should the dentist do?',
                'answer' => 'B. Respect the patient\'s decision after confirming informed refusal',
                'explanation' => 'A competent patient has the right to accept or refuse recommended treatment. Respect for autonomy requires the clinician to honor an informed refusal.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Perform the extraction because it is medically indicated', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Respect the patient\'s decision after confirming informed refusal', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Ask a family member to authorize the extraction', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Extract the tooth and explain afterward', 'is_correct' => 0],
                ]
            ],
            // Dental Materials (Q10–Q13)
            [
                'question_text' => 'Which property makes alginate particularly useful for preliminary impressions?',
                'answer' => 'C. It is relatively inexpensive and easy to manipulate',
                'explanation' => 'Alginate is inexpensive, easy to mix and manipulate, and suitable for many preliminary impressions. It is an irreversible hydrocolloid.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It produces a highly rigid impression that cannot deform', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It is irreversible and reusable', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It is relatively inexpensive and easy to manipulate', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'It requires a custom tray for every impression', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary purpose of dental stone in prosthodontic procedures?',
                'answer' => 'B. To fabricate accurate working casts',
                'explanation' => 'Dental stone is commonly used to produce working and diagnostic casts from dental impressions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To etch enamel', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To fabricate accurate working casts', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'To bond composite to dentin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To disinfect impression materials', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A dentist is restoring a small anterior Class III lesion. Which material is generally most appropriate when esthetics is a major consideration?',
                'answer' => 'B. Composite resin',
                'explanation' => 'Tooth-colored composite resin is commonly selected for anterior restorations because it provides superior esthetics and can be bonded to tooth structure.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dental amalgam', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Composite resin', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Zinc phosphate cement', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Impression compound', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An alginate impression is left on the bench for several hours before pouring. The resulting cast is significantly distorted. What property of alginate best explains this finding?',
                'answer' => 'B. Poor dimensional stability',
                'explanation' => 'Alginate can undergo syneresis and imbibition, resulting in dimensional changes. It should therefore generally be poured promptly.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'High thermal conductivity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Poor dimensional stability', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Excessive radiopacity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Excessive compressive strength', 'is_correct' => 0],
                ]
            ],

            // THEME II — CLINICAL SCIENCES (Q14–Q100)
            // Operative Dentistry (Q14–Q27)
            [
                'question_text' => 'Which microorganism is strongly associated with the initiation of dental caries?',
                'answer' => 'A. Streptococcus mutans',
                'explanation' => 'Streptococcus mutans is strongly associated with initiation of dental caries because of its acidogenic and aciduric characteristics.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Streptococcus mutans', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Staphylococcus aureus', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mycobacterium tuberculosis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Treponema pallidum', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has a small occlusal carious lesion limited to the pit and fissure of a posterior tooth. Which cavity classification applies?',
                'answer' => 'A. Class I',
                'explanation' => 'Class I cavities involve pits and fissures, commonly on the occlusal surfaces of posterior teeth.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Class I', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Class II', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Class III', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Class V', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During restoration of a Class II cavity, the primary purpose of a matrix band is to:',
                'answer' => 'B. Replace the missing proximal wall during restoration',
                'explanation' => 'A matrix system temporarily replaces the missing proximal wall and helps establish proper contour and contact.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Remove infected dentin', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Replace the missing proximal wall during restoration', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Etch the enamel', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Remove the smear layer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A deep carious lesion is close to the pulp, but there are no signs or symptoms of irreversible pulpitis. What is the principal objective of conservative pulp protection?',
                'answer' => 'B. Preserve pulp vitality while controlling the carious lesion',
                'explanation' => 'Conservative management of a deep lesion aims to preserve a healthy or reversibly inflamed pulp and avoid unnecessary pulp exposure.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Expose the pulp deliberately', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Preserve pulp vitality while controlling the carious lesion', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Remove the entire pulp', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Extract the tooth immediately', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Polymerization shrinkage of composite resin can contribute to:',
                'answer' => 'A. Marginal gap formation',
                'explanation' => 'Polymerization shrinkage can generate contraction stresses that contribute to marginal gap formation and postoperative sensitivity.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Marginal gap formation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increased tooth eruption', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Root resorption', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Enamel hyperplasia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which instrument is primarily used to create or modify tooth structure during cavity preparation?',
                'answer' => 'A. Rotary bur',
                'explanation' => 'Rotary burs are used with dental handpieces to cut and shape tooth structure.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rotary bur', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Impression tray', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mouth mirror', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Periodontal probe', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has frequent sugar exposure throughout the day and poor plaque control. Which factor most directly increases caries risk?',
                'answer' => 'B. Frequent periods of low plaque pH',
                'explanation' => 'Frequent fermentable carbohydrate exposure results in repeated acid production and prolonged periods of low plaque pH.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reduced frequency of acid attacks', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Frequent periods of low plaque pH', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Increased enamel mineralization', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased salivary buffering only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The primary purpose of condensation during amalgam placement is to:',
                'answer' => 'B. Adapt the amalgam and reduce voids',
                'explanation' => 'Proper condensation adapts amalgam to the cavity preparation, reduces voids and contributes to appropriate density and strength.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increase porosity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Adapt the amalgam and reduce voids', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Remove all mercury from the restoration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Etch the cavity walls', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A wedge placed during a Class II composite restoration primarily helps to:',
                'answer' => 'B. Adapt the matrix cervically and help prevent gingival overhang',
                'explanation' => 'The wedge adapts the matrix to the cervical margin and assists in establishing proper proximal contour and contact.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Create an occlusal pit', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Adapt the matrix cervically and help prevent gingival overhang', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Remove caries', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cure composite resin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A small localized carious lesion is diagnosed in a patient with good oral hygiene and low caries activity. Which treatment philosophy is most appropriate?',
                'answer' => 'B. Use a minimally invasive approach while preserving sound tissue',
                'explanation' => 'Modern operative dentistry emphasizes preservation of sound tooth structure and minimally invasive management when clinically appropriate.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Remove all surrounding healthy tooth structure', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Use a minimally invasive approach while preserving sound tissue', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Extract the tooth', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Perform full-crown preparation immediately', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient reports sharp pain to cold that disappears quickly after the stimulus is removed. Which pulpal diagnosis is most consistent?',
                'answer' => 'B. Reversible pulpitis',
                'explanation' => 'A brief, non-lingering response to cold is characteristic of reversible pulpitis when correlated with the clinical findings.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Normal pulp', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Reversible pulpitis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Irreversible pulpitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pulp necrosis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which is a major advantage of rubber dam isolation during adhesive restorative procedures?',
                'answer' => 'B. It provides moisture control',
                'explanation' => 'Moisture control is essential for predictable adhesive procedures. Rubber dam isolation improves field control and reduces contamination.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It increases saliva contamination', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It provides moisture control', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'It eliminates the need for curing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It prevents polymerization', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A rough composite restoration is left unpolished. Which complication is most likely?',
                'answer' => 'B. Increased plaque retention',
                'explanation' => 'Rough restorative surfaces can increase plaque retention and staining and may contribute to periodontal irritation.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reduced plaque accumulation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Increased plaque retention', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Immediate pulp necrosis in every case', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased enamel thickness', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which clinical situation is most favorable for direct pulp capping?',
                'answer' => 'C. A small mechanical or traumatic pulp exposure in a suitable vital tooth',
                'explanation' => 'Direct pulp capping is considered in selected cases involving a small exposure of a healthy or reversibly inflamed pulp.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A tooth with necrotic pulp', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A tooth with uncontrolled purulent infection', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A small mechanical or traumatic pulp exposure in a suitable vital tooth', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'A tooth with symptomatic irreversible pulpitis', 'is_correct' => 0],
                ]
            ],

            // Oral & Maxillofacial Surgery (Q28–Q43)
            [
                'question_text' => 'Which is a common indication for extraction?',
                'answer' => 'B. A non-restorable tooth with extensive structural destruction',
                'explanation' => 'Extraction may be indicated when a tooth is severely damaged and cannot be predictably restored.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A healthy, restorable tooth', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A non-restorable tooth with extensive structural destruction', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'A tooth with mild reversible gingivitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A tooth with intact enamel', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During extraction, controlled force should generally be applied to:',
                'answer' => 'A. Minimize unnecessary trauma to surrounding tissues',
                'explanation' => 'Controlled, appropriate forces are used to expand the socket and mobilize the tooth while minimizing damage to surrounding structures.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Minimize unnecessary trauma to surrounding tissues', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Fracture the cortical plate intentionally', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Avoid visualization of the tooth', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Always remove the tooth without luxation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A healthy patient continues to have mild bleeding immediately after extraction. What is the appropriate initial management?',
                'answer' => 'B. Firm pressure with appropriate gauze',
                'explanation' => 'Direct pressure with gauze is a basic and effective first-line method for controlling normal post-extraction bleeding.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vigorous mouth rinsing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Firm pressure with appropriate gauze', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Immediate antibiotics in every case', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Scraping the socket', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient develops severe pain two to four days after extraction. The socket appears relatively empty and there is a foul odor. What is the most likely diagnosis?',
                'answer' => 'A. Alveolar osteitis',
                'explanation' => 'Dry socket, or alveolar osteitis, typically presents with significant postoperative pain several days after extraction and loss of the blood clot.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Alveolar osteitis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Acute irreversible pulpitis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pericoronitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cellulitis of the lip', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with a mandibular molar infection develops bilateral submandibular and submental swelling, elevation of the tongue, and difficulty swallowing. Which condition is most concerning?',
                'answer' => 'B. Ludwig angina',
                'explanation' => 'Ludwig angina is a rapidly spreading cellulitis involving the submandibular, sublingual and submental spaces and can compromise the airway.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Aphthous ulcer', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ludwig angina', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Herpes labialis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mucocele', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with a severe odontogenic infection develops stridor and increasing difficulty breathing. What should be prioritized?',
                'answer' => 'B. Airway assessment and protection',
                'explanation' => 'Airway compromise is a life-threatening emergency. Airway assessment and protection take priority over definitive dental treatment.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cosmetic dental restoration', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Airway assessment and protection', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Routine scaling', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Delayed review in several weeks', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which instrument is specifically designed to grasp and remove a tooth?',
                'answer' => 'A. Extraction forceps',
                'explanation' => 'Extraction forceps are designed to grasp the tooth and facilitate controlled removal after appropriate luxation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Extraction forceps', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Periodontal probe', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Matrix retainer', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Amalgam carrier', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A partially erupted mandibular third molar is associated with recurrent inflammation of the surrounding soft tissue. What is the condition called?',
                'answer' => 'A. Pericoronitis',
                'explanation' => 'Pericoronitis is inflammation of the soft tissue surrounding a partially erupted tooth, commonly a mandibular third molar.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pericoronitis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Pulpitis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sialadenitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stomatitis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A panoramic radiograph shows an impacted mandibular third molar with its roots closely related to the inferior alveolar canal. What major complication should be considered during treatment planning?',
                'answer' => 'B. Inferior alveolar nerve injury',
                'explanation' => 'Close anatomical proximity between mandibular third-molar roots and the inferior alveolar canal increases concern for nerve injury.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Optic nerve injury', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Inferior alveolar nerve injury', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Facial artery thrombosis in every case', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Parotid gland paralysis in every case', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A permanent anterior tooth is displaced laterally following trauma. Which injury is most consistent?',
                'answer' => 'A. Lateral luxation',
                'explanation' => 'Lateral luxation involves displacement of the tooth laterally and usually includes injury to the periodontal ligament and supporting bone.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lateral luxation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Root caries', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Attrition', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Abrasion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with mandibular trauma presents with malocclusion and abnormal mobility of a mandibular segment. What should be suspected?',
                'answer' => 'A. Mandibular fracture',
                'explanation' => 'Post-traumatic malocclusion and segmental mobility are important clinical signs of mandibular fracture.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mandibular fracture', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Simple gingivitis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Aphthous ulcer', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dental fluorosis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A full-thickness laceration crosses the vermilion border of the lower lip. Which principle is particularly important during repair?',
                'answer' => 'B. Carefully align the vermilion border',
                'explanation' => 'Precise alignment of the vermilion border is essential for an acceptable functional and cosmetic outcome.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ignore the vermilion border', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Carefully align the vermilion border', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Close only the skin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Avoid anesthesia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Following extraction of a maxillary posterior tooth, a clinician suspects communication between the oral cavity and maxillary sinus. Which complication is being considered?',
                'answer' => 'A. Oroantral communication',
                'explanation' => 'The roots of maxillary posterior teeth can be close to the maxillary sinus. Extraction may occasionally result in an oroantral communication.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Oroantral communication', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mandibular fracture', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Lingual nerve paralysis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dry socket', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A persistent suspicious oral lesion requires tissue diagnosis. What procedure provides tissue for histopathological examination?',
                'answer' => 'A. Biopsy',
                'explanation' => 'Biopsy involves removal of tissue for histopathological examination and is essential for diagnosis of many suspicious lesions.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Biopsy', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Scaling', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Occlusal adjustment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fluoride application', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A localized fluctuant odontogenic abscess is identified. When feasible, which principle is central to treatment?',
                'answer' => 'A. Establish drainage and eliminate the source of infection',
                'explanation' => 'Source control and drainage are central to management of localized odontogenic infections when clinically indicated.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Establish drainage and eliminate the source of infection', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Give analgesics without treating the source', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Perform orthodontic treatment immediately', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Avoid drainage permanently', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'After mandibular third-molar surgery, a patient reports persistent numbness of the lower lip and chin. Which nerve is most likely involved?',
                'answer' => 'B. Inferior alveolar nerve',
                'explanation' => 'The inferior alveolar nerve supplies sensation to the lower lip and chin through its mental branch.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Infraorbital nerve', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Inferior alveolar nerve', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Greater palatine nerve', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Nasopalatine nerve', 'is_correct' => 0],
                ]
            ],

            // Periodontics (Q44–Q51)
            [
                'question_text' => 'Which clinical finding is most characteristic of plaque-induced gingivitis?',
                'answer' => 'A. Gingival inflammation without attachment loss',
                'explanation' => 'Gingivitis is inflammation of gingival tissues without the attachment and bone loss characteristic of periodontitis.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Gingival inflammation without attachment loss', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Complete loss of the tooth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Root fracture', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pulp necrosis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The primary purpose of periodontal probing is to:',
                'answer' => 'A. Measure periodontal pocket depth and assess periodontal tissues',
                'explanation' => 'Periodontal probing helps assess probing depth, attachment levels and other periodontal findings.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Measure periodontal pocket depth and assess periodontal tissues', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Remove calculus', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Restore carious lesions', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Determine tooth color', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has generalized plaque and calculus with gingival inflammation. Which intervention is an essential component of initial periodontal therapy?',
                'answer' => 'A. Scaling and plaque-control instruction',
                'explanation' => 'Initial periodontal therapy focuses on controlling the etiologic factors, including plaque and calculus, together with oral-hygiene instruction.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Scaling and plaque-control instruction', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Immediate extraction of all teeth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Orthodontic surgery', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Root canal treatment of every tooth', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which factor is strongly associated with increased risk and severity of periodontitis?',
                'answer' => 'A. Tobacco smoking',
                'explanation' => 'Tobacco use is a major modifiable risk factor for periodontal disease and can adversely affect treatment response.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tobacco smoking', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Regular plaque control', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Adequate oral hygiene', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Routine dental visits alone', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An ultrasonic scaler is primarily used to:',
                'answer' => 'A. Remove calculus and disrupt deposits',
                'explanation' => 'Ultrasonic scalers use mechanical energy and irrigation to remove calculus and disrupt deposits.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Remove calculus and disrupt deposits', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Prepare root canals', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cure composite', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Take dental impressions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has clinical attachment loss, periodontal pocketing and radiographic alveolar bone loss. Which diagnosis is most appropriate?',
                'answer' => 'A. Periodontitis',
                'explanation' => 'Attachment loss and alveolar bone loss are key features distinguishing periodontitis from gingivitis.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Periodontitis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Simple gingivitis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pulpitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pericoronitis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with poorly controlled diabetes presents with severe periodontal inflammation. Which statement is most appropriate?',
                'answer' => 'B. Poor glycemic control can increase periodontal disease risk and severity',
                'explanation' => 'Diabetes and periodontal disease have a bidirectional relationship. Poor glycemic control is associated with increased periodontal inflammation.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Diabetes has no relationship with periodontal disease', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Poor glycemic control can increase periodontal disease risk and severity', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Periodontal disease cures diabetes', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Diabetes eliminates the need for periodontal therapy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'After successful periodontal treatment, why is regular periodontal maintenance important?',
                'answer' => 'A. Periodontal disease can recur or progress without adequate plaque control and monitoring',
                'explanation' => 'Periodontal disease requires long-term monitoring and maintenance because risk factors and biofilm can lead to recurrence or progression.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Periodontal disease can recur or progress without adequate plaque control and monitoring', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'It permanently eliminates all oral bacteria', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It makes oral hygiene unnecessary', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It guarantees that no tooth can ever be lost', 'is_correct' => 0],
                ]
            ],

            // Endodontics (Q52–Q59)
            [
                'question_text' => 'Which symptom most strongly suggests reversible pulpitis?',
                'answer' => 'A. Brief pain to cold that disappears after removal of the stimulus',
                'explanation' => 'Reversible pulpitis typically causes a short, non-lingering response to thermal stimulation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Brief pain to cold that disappears after removal of the stimulus', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Spontaneous prolonged nocturnal pain in every case', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Complete absence of pulpal response in every case', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pain caused only by chewing with no thermal response', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient reports spontaneous, lingering pain after exposure to hot and cold stimuli. Which diagnosis is most likely?',
                'answer' => 'B. Symptomatic irreversible pulpitis',
                'explanation' => 'Spontaneous and lingering thermal pain is characteristic of symptomatic irreversible pulpitis.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reversible pulpitis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Symptomatic irreversible pulpitis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Pulp necrosis without symptoms', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Normal pulp', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why is accurate determination of working length important during root canal treatment?',
                'answer' => 'A. To avoid inadequate or excessive instrumentation',
                'explanation' => 'Accurate working length helps ensure adequate cleaning and shaping while minimizing over-instrumentation beyond the apical region.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To avoid inadequate or excessive instrumentation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'To determine tooth color', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To measure periodontal pocket depth', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To select a dental impression tray', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During root canal treatment, the clinician must maintain the original canal anatomy as much as possible. This principle is important because:',
                'answer' => 'A. Excessive removal may weaken the tooth and cause procedural errors',
                'explanation' => 'Excessive dentin removal can weaken the tooth and increase risks such as perforation or fracture.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Excessive removal may weaken the tooth and cause procedural errors', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Canal anatomy has no clinical importance', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It prevents all bacterial contamination', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It eliminates the need for obturation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which solution is widely used as an endodontic irrigant because of its antimicrobial and tissue-dissolving properties?',
                'answer' => 'A. Sodium hypochlorite',
                'explanation' => 'Sodium hypochlorite is widely used in endodontics because it has antimicrobial activity and can dissolve organic tissue.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sodium hypochlorite', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Saline only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Distilled water only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ethanol gel', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A non-vital tooth is associated with tenderness to percussion and a periapical radiolucency. Which diagnosis is most likely?',
                'answer' => 'A. Apical periodontitis associated with pulpal necrosis',
                'explanation' => 'Pulp necrosis with inflammation of the apical tissues can produce tenderness to percussion and periapical radiographic changes.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Apical periodontitis associated with pulpal necrosis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Reversible pulpitis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Normal pulp', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Gingivitis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The primary purpose of root canal obturation is to:',
                'answer' => 'A. Seal the prepared root canal system',
                'explanation' => 'Obturation aims to seal the cleaned and shaped canal system and prevent reinfection.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Seal the prepared root canal system', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increase caries activity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Remove enamel', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Replace the periodontal ligament', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During root canal preparation, an instrument separates inside a canal. What should the clinician do first?',
                'answer' => 'B. Assess the location, anatomy and clinical circumstances before deciding management',
                'explanation' => 'Management of a separated instrument depends on its location, canal anatomy, infection status, accessibility and risk of further damage.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ignore the event', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Assess the location, anatomy and clinical circumstances before deciding management', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Extract every tooth', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Immediately perform orthodontic treatment', 'is_correct' => 0],
                ]
            ],

            // Prosthodontics (Q60–Q69)
            [
                'question_text' => 'Which factor contributes most directly to complete denture retention?',
                'answer' => 'A. Adaptation of the denture base and peripheral seal',
                'explanation' => 'Retention is influenced by factors including adaptation of the denture base, border seal, saliva and physical forces.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Adaptation of the denture base and peripheral seal', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Tooth color', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Enamel thickness', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pulp vitality', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary function of a direct retainer in a removable partial denture?',
                'answer' => 'A. Provide resistance to displacement',
                'explanation' => 'Direct retainers resist displacement of the removable partial denture away from the supporting tissues.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Provide resistance to displacement', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Whiten artificial teeth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increase caries activity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Replace the impression material', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient requires a full-coverage crown. Why must adequate tooth reduction be provided?',
                'answer' => 'A. To create sufficient space for restorative material while preserving tooth structure appropriately',
                'explanation' => 'Tooth preparation must provide adequate space for the restorative material while preserving sound tooth structure.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To create sufficient space for restorative material while preserving tooth structure appropriately', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'To remove all dentin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To eliminate the periodontal ligament', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To prevent impression taking', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An impression for a fixed prosthesis contains a major void along the finish line. What is the best response?',
                'answer' => 'B. Correctly retake the impression when the defect compromises the margin',
                'explanation' => 'Accurate reproduction of the finish line is essential for a properly fitting fixed prosthesis. A significant defect generally requires a new impression.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use it regardless of the defect', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Correctly retake the impression when the defect compromises the margin', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Fill the void with saliva', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ignore the defect during cementation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary purpose of an articulator in prosthodontics?',
                'answer' => 'A. Simulate aspects of mandibular movement and jaw relationships',
                'explanation' => 'An articulator allows dental casts to be mounted and relationships between the maxilla and mandible to be evaluated.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Simulate aspects of mandibular movement and jaw relationships', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Sterilize instruments', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Remove dental calculus', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cure composite resin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The major connector of a removable partial denture primarily serves to:',
                'answer' => 'A. Connect components on one side of the arch with those on the other',
                'explanation' => 'The major connector unifies the components of a removable partial denture and contributes to rigidity.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Connect components on one side of the arch with those on the other', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Remove caries', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Replace a root canal filling', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Whiten teeth', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A crown repeatedly dislodges despite appropriate cementation. Which preparation characteristic should be critically evaluated?',
                'answer' => 'A. Retention and resistance form',
                'explanation' => 'Inadequate preparation geometry can compromise retention and resistance, contributing to prosthesis dislodgement.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Retention and resistance form', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Tooth color alone', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Patient\'s hair color', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Impression tray color', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A complete denture patient develops muscle fatigue and discomfort after insertion, with excessive lower facial height. Which prosthodontic parameter should be evaluated?',
                'answer' => 'A. Vertical dimension of occlusion',
                'explanation' => 'Excessive vertical dimension of occlusion can contribute to discomfort, muscle fatigue and altered facial proportions.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vertical dimension of occlusion', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Tooth shade only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Impression tray size only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Root canal length', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Before replacing multiple missing teeth with a prosthesis, what should be assessed first?',
                'answer' => 'A. Patient\'s oral condition, remaining teeth, periodontal status and treatment needs',
                'explanation' => 'Comprehensive assessment is essential for selecting an appropriate prosthodontic treatment plan.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Patient\'s oral condition, remaining teeth, periodontal status and treatment needs', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Artificial tooth color only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Denture packaging', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Laboratory delivery date only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Osseointegration refers to:',
                'answer' => 'A. Direct functional connection between bone and the implant surface',
                'explanation' => 'Osseointegration refers to the stable functional integration of an implant with surrounding bone.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Direct functional connection between bone and the implant surface', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Formation of dental caries around an implant', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pulp formation around an implant', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Enamel formation on an implant', 'is_correct' => 0],
                ]
            ],

            // Pedodontics (Q70–Q79)
            [
                'question_text' => 'Which statement about primary teeth is correct?',
                'answer' => 'A. They play an important role in mastication, speech and space maintenance',
                'explanation' => 'Primary teeth contribute to function, speech, esthetics and maintenance of arch space for permanent successors.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'They play an important role in mastication, speech and space maintenance', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'They have no influence on permanent teeth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'They should always be extracted when permanent teeth begin developing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'They cannot develop caries', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A young child frequently sleeps with a bottle containing a sugar-containing drink. Which condition is the child at increased risk of developing?',
                'answer' => 'A. Early childhood caries',
                'explanation' => 'Frequent and prolonged exposure to fermentable carbohydrates, especially during sleep, increases the risk of early childhood caries.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Early childhood caries', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Dental fluorosis only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Root resorption only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Oral cancer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A young cooperative child is anxious about an unfamiliar dental procedure. Which communication approach is generally appropriate?',
                'answer' => 'A. Tell-show-do',
                'explanation' => 'Tell-show-do introduces the child to the procedure gradually and is a widely used basic behavior-guidance technique.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tell-show-do', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Threaten the child', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ignore the child completely', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Perform treatment without communication', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A stainless steel crown is commonly indicated for:',
                'answer' => 'A. A primary molar with extensive structural destruction',
                'explanation' => 'Stainless steel crowns provide durable full-coverage restoration for extensively damaged primary molars.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A primary molar with extensive structural destruction', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'A completely healthy anterior tooth in every case', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A tooth with no clinical problem', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Gingival pigmentation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The main objective of pulp therapy in a primary tooth is to:',
                'answer' => 'A. Maintain the tooth when possible until its normal exfoliation',
                'explanation' => 'Appropriate pulp therapy can preserve a primary tooth\'s function and maintain arch integrity until its normal exfoliation.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Maintain the tooth when possible until its normal exfoliation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Always remove the tooth immediately', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prevent eruption of the permanent successor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increase bacterial infection', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A permanent anterior tooth is completely avulsed in a child. What is an important immediate management principle?',
                'answer' => 'B. Avoid unnecessary manipulation of the periodontal ligament and seek urgent dental management',
                'explanation' => 'Avulsed permanent teeth require urgent management. The periodontal ligament should be protected.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Handle the tooth by the root surface', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Avoid unnecessary manipulation of the periodontal ligament and seek urgent dental management', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Scrub the root vigorously', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Leave the tooth dry for several hours', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The primary anticaries benefit of topical fluoride is:',
                'answer' => 'A. Enhancing remineralization and reducing enamel demineralization',
                'explanation' => 'Fluoride promotes remineralization and makes enamel more resistant to acid-mediated demineralization.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Enhancing remineralization and reducing enamel demineralization', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increasing bacterial acid production', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Removing all plaque permanently', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eliminating the need for oral hygiene', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A child presents with facial swelling, fever and a carious primary molar. What is the most important consideration?',
                'answer' => 'A. The possibility of an odontogenic infection requiring urgent assessment',
                'explanation' => 'Facial swelling and systemic signs in a child can indicate spreading odontogenic infection and require prompt assessment.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The possibility of an odontogenic infection requiring urgent assessment', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Cosmetic tooth whitening', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Orthodontic treatment immediately', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Delaying examination for several months', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why might a space maintainer be considered after premature loss of a primary molar?',
                'answer' => 'A. To help preserve space for the developing permanent tooth',
                'explanation' => 'Premature loss of primary teeth can result in space loss. A space maintainer may help preserve the arch space.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To help preserve space for the developing permanent tooth', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'To increase tooth decay', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To prevent all orthodontic problems', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To replace the pulp', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which approach is most appropriate when treating an anxious child?',
                'answer' => 'A. Build trust through age-appropriate communication and behavior guidance',
                'explanation' => 'Establishing trust, communicating appropriately and using evidence-based behavior guidance promotes cooperation and a positive dental experience.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Build trust through age-appropriate communication and behavior guidance', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Use threats to force cooperation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Shame the child', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ignore the child\'s concerns', 'is_correct' => 0],
                ]
            ],

            // Orthodontics (Q80–Q89)
            [
                'question_text' => 'Angle Class I malocclusion is primarily characterized by:',
                'answer' => 'A. A normal molar relationship with malocclusion caused by tooth-position abnormalities',
                'explanation' => 'In Angle Class I, the molar relationship is generally considered normal, while individual teeth may be malpositioned.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A normal molar relationship with malocclusion caused by tooth-position abnormalities', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mandatory mandibular prognathism', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mandatory maxillary retrusion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Absence of all permanent teeth', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A Class II molar relationship generally indicates that the mandibular first molar is positioned:',
                'answer' => 'B. Distal relative to the maxillary first molar relationship',
                'explanation' => 'In an Angle Class II relationship, the mandibular first molar is positioned relatively distal to the normal Class I relationship.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mesial to the normal relationship', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Distal relative to the maxillary first molar relationship', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Directly over the central incisor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Completely absent', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has a prominent mandibular position and anterior crossbite. Which malocclusion should be considered?',
                'answer' => 'C. Class III',
                'explanation' => 'Class III malocclusion is commonly associated with a relatively forward mandibular relationship and may present with anterior crossbite.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Class I', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Class II', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Class III', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Open bite only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why is assessment of skeletal growth important when planning orthodontic treatment?',
                'answer' => 'A. Growth can influence the timing and type of treatment',
                'explanation' => 'Growth patterns and remaining growth potential influence treatment timing, orthopedic approaches and overall orthodontic planning.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Growth can influence the timing and type of treatment', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Growth has no relationship to treatment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Growth stops before childhood', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It determines tooth color', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary purpose of a retainer after active orthodontic treatment?',
                'answer' => 'A. Maintain teeth in their corrected positions',
                'explanation' => 'Retention is necessary because teeth can move after active orthodontic treatment. Retainers help maintain the achieved result.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Maintain teeth in their corrected positions', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Create new caries', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Remove calculus', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Replace missing teeth', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has excessive horizontal overlap of the maxillary incisors over the mandibular incisors. This is called:',
                'answer' => 'A. Increased overjet',
                'explanation' => 'Overjet describes the horizontal relationship between the upper and lower incisors.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increased overjet', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increased overbite', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Posterior crossbite', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Open bite', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has no vertical overlap between the anterior teeth when the posterior teeth are in occlusion. What is this called?',
                'answer' => 'B. Open bite',
                'explanation' => 'An anterior open bite occurs when the anterior teeth do not vertically overlap despite posterior occlusion.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Deep bite', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Open bite', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Crossbite', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Overjet', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In orthodontics, anchorage refers to:',
                'answer' => 'A. Resistance to unwanted tooth movement',
                'explanation' => 'Anchorage is resistance to unwanted movement of teeth or other structures while desired orthodontic movement is produced.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Resistance to unwanted tooth movement', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Tooth whitening', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Removal of calculus', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pulp vitality', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A maxillary posterior tooth occludes lingual to its mandibular antagonist instead of the normal buccal relationship. Which condition is present?',
                'answer' => 'A. Posterior crossbite',
                'explanation' => 'A posterior crossbite occurs when posterior teeth have an abnormal buccolingual relationship.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Posterior crossbite', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Deep bite', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Open bite', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased overjet', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Before initiating comprehensive orthodontic treatment, which approach is most appropriate?',
                'answer' => 'A. Make a diagnosis using clinical examination, appropriate records and imaging when indicated',
                'explanation' => 'Orthodontic treatment should be preceded by comprehensive diagnosis and treatment planning using appropriate clinical and diagnostic records.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Make a diagnosis using clinical examination, appropriate records and imaging when indicated', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Place brackets without diagnosis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Select treatment based only on tooth color', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Begin treatment without discussing alternatives', 'is_correct' => 0],
                ]
            ],

            // Dental Radiology (Q90–Q92)
            [
                'question_text' => 'Which radiograph is particularly useful for examining the crowns of posterior teeth and the alveolar crest?',
                'answer' => 'A. Bitewing radiograph',
                'explanation' => 'Bitewing radiographs are particularly useful for detecting proximal caries and evaluating the alveolar crest.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bitewing radiograph', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Occlusal photograph', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Lateral cephalogram only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Extraoral skull photograph', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle should be followed when exposing a dental radiograph?',
                'answer' => 'A. Use radiation exposure only when clinically justified and optimize the dose',
                'explanation' => 'Radiation protection follows the principles of justification and optimization. Imaging should be clinically indicated.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use radiation exposure only when clinically justified and optimize the dose', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Take radiographs routinely regardless of need', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Maximize exposure time', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Repeat every image several times', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A well-defined radiolucency is seen at the apex of a non-vital tooth. Which condition should be included in the differential diagnosis?',
                'answer' => 'A. Periapical inflammatory lesion',
                'explanation' => 'A periapical radiolucency associated with a non-vital tooth is suggestive of an inflammatory periapical lesion such as a granuloma or radicular cyst.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Periapical inflammatory lesion', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Normal lamina dura', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Enamel hypoplasia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Gingivitis', 'is_correct' => 0],
                ]
            ],

            // Oral Medicine (Q93–Q97)
            [
                'question_text' => 'A patient presents with a persistent oral ulcer. Which history component is particularly important?',
                'answer' => 'A. Duration, onset, symptoms, risk factors and associated systemic findings',
                'explanation' => 'A detailed history helps determine the duration, progression, possible causes, associated symptoms and systemic risk factors.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Duration, onset, symptoms, risk factors and associated systemic findings', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Favorite food only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Shoe size', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hair color', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which feature is typical of a minor aphthous ulcer?',
                'answer' => 'A. Painful shallow ulcer with an erythematous halo that usually heals spontaneously',
                'explanation' => 'Minor aphthous ulcers are usually painful, shallow, and occur on non-keratinized oral mucosa, with spontaneous healing.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Painful shallow ulcer with an erythematous halo that usually heals spontaneously', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hard painless mass in every case', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Persistent indurated ulcer for several years', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Vesicle on intact skin only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient presents with white plaques that can be wiped off, leaving an erythematous surface. Which diagnosis is most likely?',
                'answer' => 'A. Pseudomembranous candidiasis',
                'explanation' => 'Pseudomembranous oral candidiasis typically presents as removable white plaques that leave an erythematous surface.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pseudomembranous candidiasis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Leukoplakia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Lichen planus only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Frictional keratosis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has bilateral white, lace-like striations on the buccal mucosa. Which condition should be considered?',
                'answer' => 'A. Oral lichen planus',
                'explanation' => 'The classic reticular form of oral lichen planus presents with bilateral white, lace-like striae known as Wickham striae.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Oral lichen planus', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Periapical abscess', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mucocele', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fibroma', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient with significant anemia may present with:',
                'answer' => 'A. Pale oral mucosa',
                'explanation' => 'Pallor of the oral mucosa can be an important clinical manifestation of anemia.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pale oral mucosa', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Multiple supernumerary teeth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increased enamel thickness', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Complete absence of saliva in every case', 'is_correct' => 0],
                ]
            ],

            // Local Anesthesia (Q98–Q100)
            [
                'question_text' => 'Local anesthetic agents primarily produce anesthesia by:',
                'answer' => 'A. Blocking voltage-gated sodium channels and preventing nerve impulse conduction',
                'explanation' => 'Local anesthetics inhibit voltage-gated sodium channels, preventing propagation of action potentials along sensory nerves.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Blocking voltage-gated sodium channels and preventing nerve impulse conduction', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increasing nerve conduction', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Destroying all neurons', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increasing acetylcholine release', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A dentist plans restorative treatment on several mandibular molars on one side. Which injection is commonly used to anesthetize the mandibular teeth in that region?',
                'answer' => 'A. Inferior alveolar nerve block',
                'explanation' => 'The inferior alveolar nerve block is commonly used to anesthetize mandibular teeth on the injected side.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Inferior alveolar nerve block', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Greater palatine block only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Nasopalatine block only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Infraorbital block only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Immediately after administration of an excessive amount of local anesthetic, a patient develops circumoral numbness, tinnitus, agitation and later seizures. What complication should be suspected?',
                'answer' => 'A. Local anesthetic systemic toxicity',
                'explanation' => 'Early CNS manifestations such as circumoral numbness, tinnitus and agitation can progress to seizures in local anesthetic systemic toxicity.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Local anesthetic systemic toxicity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Pulpitis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Gingivitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dry socket', 'is_correct' => 0],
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

        $this->command->info("Seeded {$order} questions with options for Dental Medicine Exit Exam.");
    }
}

