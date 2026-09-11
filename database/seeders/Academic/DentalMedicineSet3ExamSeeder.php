<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DentalMedicineSet3ExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10034;
        $courseId = 238;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id') ?? 2;
        $departmentId = 141; // Dental Medicine
        $userId = DB::table('users')->value('id') ?? 1;

        // Create course
        DB::table('courses')->insertOrIgnore([
            'id' => $courseId,
            'name' => 'Dental Medicine Clinical Sciences Set 3',
            'code' => 'DMD-503',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Upsert exam
        DB::table('exams')->updateOrInsert(
            ['id' => $examId],
            [
                'exam_title' => 'Dental Medicine National Exit Examination — Clinical Sciences Set 3',
                'description' => 'Theme 2: Clinical Sciences — 100 blueprint-aligned MCQs covering Operative Dentistry, Oral & Maxillofacial Surgery, Periodontics, Endodontics, Prosthodontics, Pedodontics, Orthodontics, Dental Radiology, Oral Medicine, and Local Anesthesia.',
                'total_time' => 180,
                'department_id' => $departmentId,
                'course_id' => $courseId,
                'category_id' => $categoryId,
                'is_active' => true,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Clean up previous questions for idempotency
        $oldQuestionIds = DB::table('exam_questions')
            ->where('exam_id', $examId)
            ->pluck('question_id');
        if ($oldQuestionIds->isNotEmpty()) {
            DB::table('question_options')->whereIn('question_id', $oldQuestionIds)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();
            DB::table('exam_questions')->where('exam_id', $examId)->delete();
        }

        $order = 0;

        $questions = [
            // ═══════════════════════════════════════════════════════
            // COURSE 1 — OPERATIVE DENTISTRY (Q1–Q16)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'A patient has a small occlusal lesion in a posterior tooth. The enamel surface appears intact, but the fissure is discolored and the patient reports sensitivity to sweets. Which finding would provide the strongest evidence that the lesion has progressed to dentinal involvement?',
                'answer' => 'B. Radiolucency extending into dentin',
                'explanation' => 'A radiolucency extending into dentin provides evidence that caries has progressed beyond enamel. Clinical appearance alone may not reliably determine lesion depth.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Chalky enamel adjacent to the fissure', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Radiolucency extending into dentin', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Mild gingival inflammation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Generalized tooth discoloration', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A Class I cavity preparation is primarily indicated for carious lesions located on:',
                'answer' => 'C. Pits and fissures of posterior teeth',
                'explanation' => 'Class I restorations involve pits and fissures, particularly on occlusal surfaces of premolars and molars.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Proximal surfaces of anterior teeth', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cervical surfaces of anterior teeth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Pits and fissures of posterior teeth', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Incisal edges of anterior teeth', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A mandibular first molar has a carious lesion involving the distal proximal surface and occlusal surface. Which classification is most appropriate?',
                'answer' => 'B. Class II',
                'explanation' => 'Class II cavities involve proximal surfaces of posterior teeth and commonly extend onto the occlusal surface.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Class I', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Class II', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Class III', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Class V', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A deep carious lesion is present in a vital tooth without signs of irreversible pulpitis. Complete removal of the deepest carious dentin would risk pulp exposure. What is the most appropriate approach?',
                'answer' => 'C. Remove infected dentin while preserving affected dentin and protect the pulp',
                'explanation' => 'Indirect pulp treatment is appropriate for a deep lesion in a vital tooth when complete excavation risks pulp exposure.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Extract the tooth', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Perform direct pulp capping immediately', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Remove infected dentin while preserving affected dentin and protect the pulp', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Perform pulpectomy', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During cavity preparation, a small mechanical pulp exposure occurs in an otherwise healthy vital tooth under controlled conditions. Which procedure may be indicated?',
                'answer' => 'A. Direct pulp capping',
                'explanation' => 'Direct pulp capping may be considered for a small exposure of a healthy vital pulp when appropriate clinical conditions are present.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Direct pulp capping', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Gingivectomy', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Apicoectomy', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Internal bleaching', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which property of composite resin is particularly important for restoring an anterior tooth when esthetics are a major concern?',
                'answer' => 'B. Tooth-colored optical properties',
                'explanation' => 'Composite resin can be shade matched and provides favorable esthetic results in anterior restorations.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Metallic appearance', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Tooth-colored optical properties', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Complete resistance to polymerization shrinkage', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ability to release large amounts of fluoride', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The principal purpose of enamel acid etching before adhesive composite restoration is to:',
                'answer' => 'B. Create microporosities for micromechanical retention',
                'explanation' => 'Acid etching modifies the enamel surface and creates microporosities that permit micromechanical bonding with resin.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Remove the pulp', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Create microporosities for micromechanical retention', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Increase dentin thickness', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Eliminate occlusal contacts', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dentist needs to remove carious dentin efficiently during cavity preparation. Which instrument is most appropriate for controlled removal of infected dentin?',
                'answer' => 'A. Excavator or appropriate round bur',
                'explanation' => 'Hand excavators and suitable burs can be used for controlled removal of carious dentin.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Excavator or appropriate round bur', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Matrix band', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Mouth mirror', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Rubber dam clamp', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A patient reports severe spontaneous pain from a mandibular molar. Cold testing produces intense pain that persists for a prolonged period after removal of the stimulus. Which pulpal diagnosis is most likely?',
                'answer' => 'C. Symptomatic irreversible pulpitis',
                'explanation' => 'Lingering, intense pain after a thermal stimulus is characteristic of symptomatic irreversible pulpitis.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Normal pulp', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Reversible pulpitis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Symptomatic irreversible pulpitis', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Pulp necrosis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the primary purpose of an electric pulp test?',
                'answer' => 'B. Assess pulpal sensibility',
                'explanation' => 'Electric pulp testing evaluates neural response and therefore tests pulpal sensibility rather than directly measuring blood flow or pulp vitality.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Determine periodontal pocket depth', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Assess pulpal sensibility', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Measure tooth mobility', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Determine occlusal vertical dimension', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During an adhesive restoration, the operator wants to minimize contamination by saliva. Which method provides the most effective isolation?',
                'answer' => 'C. Rubber dam isolation',
                'explanation' => 'Rubber dam isolation provides effective moisture control and reduces contamination during adhesive restorative procedures.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cotton roll alone', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Saliva ejector alone', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Rubber dam isolation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Gauze placed on the tongue', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When restoring a Class II posterior composite, the principal function of a matrix system is to:',
                'answer' => 'C. Reconstruct the missing proximal wall and contour',
                'explanation' => 'The matrix provides temporary form for the missing proximal wall and helps establish proper contour and contact.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Remove the pulp', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Replace missing gingival tissue', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Reconstruct the missing proximal wall and contour', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Increase tooth mobility', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A clinician places a large bulk of conventional composite resin into a deep cavity and cures it at once. What complication is most likely to increase?',
                'answer' => 'A. Polymerization shrinkage stress',
                'explanation' => 'Large increments can increase polymerization shrinkage stress. Incremental placement is commonly used to improve adaptation and reduce shrinkage-related problems.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Polymerization shrinkage stress', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Enamel formation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Pulp regeneration', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Tooth eruption', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A non-carious cervical lesion is present on the facial surface of a premolar. Which cavity classification best describes this lesion?',
                'answer' => 'D. Class V',
                'explanation' => 'Class V lesions involve the cervical third of the facial or lingual surface of a tooth.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Class I', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Class II', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Class IV', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Class V', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A patient fractures the incisal angle of a maxillary central incisor following trauma. Which classification describes the resulting restorative lesion?',
                'answer' => 'C. Class IV',
                'explanation' => 'Class IV lesions involve the proximal surface of an anterior tooth and include the incisal angle.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Class I', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Class II', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Class IV', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Class V', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A patient develops brief sensitivity to cold immediately after a deep composite restoration. The pain stops immediately after removal of the stimulus. Which explanation is most likely?',
                'answer' => 'A. Reversible pulpal irritation',
                'explanation' => 'Brief stimulus-dependent sensitivity can occur following restorative procedures and may reflect reversible pulpal irritation.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reversible pulpal irritation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Pulp necrosis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Acute apical abscess', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Vertical root fracture', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // COURSE 2 — ORAL & MAXILLOFACIAL SURGERY (Q17–Q35)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'Before a dental extraction, which information is particularly important to identify potential systemic complications?',
                'answer' => 'B. Medical history and medications',
                'explanation' => 'Medical conditions and medications can significantly alter bleeding risk, infection risk, healing, and anesthetic management.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Favorite food', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Medical history and medications', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Toothbrush color', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => "Patient's preferred toothpaste flavor", 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The primary mechanical principle used during forceps extraction is:',
                'answer' => 'A. Controlled expansion of the socket and separation of periodontal attachment',
                'explanation' => 'Controlled luxation expands the socket and disrupts periodontal ligament attachment, facilitating tooth removal.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Controlled expansion of the socket and separation of periodontal attachment', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Immediate fracture of the crown', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Removal of gingiva only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Compression of the pulp', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which instrument is primarily used to luxate a tooth before forceps removal?',
                'answer' => 'A. Elevator',
                'explanation' => 'Elevators are designed to luxate teeth or roots and facilitate extraction.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Elevator', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Periodontal probe', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Matrix retainer', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Excavator', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Following extraction of an upper first molar, a patient reports fluid passing from the mouth toward the nose. What complication should be suspected?',
                'answer' => 'B. Oroantral communication',
                'explanation' => 'The roots of maxillary posterior teeth may lie close to the maxillary sinus, and extraction can create an oroantral communication.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dry socket', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Oroantral communication', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Mandibular fracture', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Trismus', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A patient develops severe pain three days after extraction. The socket appears relatively empty and the pain radiates toward the ear. What is the most likely diagnosis?',
                'answer' => 'B. Dry socket',
                'explanation' => 'Alveolar osteitis commonly presents several days after extraction with severe pain and loss/disintegration of the socket blood clot.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Acute pulpitis', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Dry socket', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Pericoronitis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cellulitis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A patient with an odontogenic infection develops rapidly increasing facial swelling, fever, dysphagia, and difficulty breathing. What is the most appropriate response?',
                'answer' => 'B. Immediate emergency assessment and airway management',
                'explanation' => 'Airway compromise is a potentially life-threatening complication of spreading odontogenic infection and requires urgent management.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Routine review in one month', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Immediate emergency assessment and airway management', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Whitening treatment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Delay treatment until swelling disappears', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why can infections of mandibular molars become clinically serious?',
                'answer' => 'A. They can spread into deep fascial spaces',
                'explanation' => 'Odontogenic infections can spread through fascial spaces and potentially compromise the airway or cause systemic infection.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They can spread into deep fascial spaces', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'They always cause enamel hypoplasia', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They prevent tooth eruption permanently', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They only affect the gingiva', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A partially erupted mandibular third molar is associated with recurrent inflammation of the surrounding soft tissues. Which condition is most likely?',
                'answer' => 'A. Pericoronitis',
                'explanation' => 'Pericoronitis is inflammation around the crown of a partially erupted tooth, commonly a mandibular third molar.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pericoronitis', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Pulpal necrosis of every tooth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Fluorosis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Attrition', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Before surgical removal of an impacted mandibular third molar, radiographic evaluation is particularly important for assessing the relationship between the roots and:',
                'answer' => 'B. Inferior alveolar canal',
                'explanation' => 'The inferior alveolar nerve and canal may be closely related to mandibular third molar roots.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Maxillary sinus', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Inferior alveolar canal', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Nasolacrimal duct', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Frontal sinus', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A patient continues bleeding after extraction. What is the most appropriate initial local measure?',
                'answer' => 'A. Apply firm pressure with gauze',
                'explanation' => 'Direct pressure is a basic first-line measure for controlling post-extraction bleeding.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Apply firm pressure with gauze', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Begin tooth bleaching', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Irrigate continuously with alcohol', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Massage the surgical site vigorously', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The initial event following tooth extraction that is essential for normal socket healing is:',
                'answer' => 'A. Blood clot formation',
                'explanation' => 'Formation and stabilization of a blood clot are essential early steps in extraction socket healing.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Blood clot formation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Enamel formation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Immediate bone remodeling', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cementum formation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A patient presents after facial trauma with malocclusion and mobility of a mandibular segment. What diagnosis should be considered?',
                'answer' => 'A. Mandibular fracture',
                'explanation' => 'Post-traumatic malocclusion and segment mobility are important signs suggesting mandibular fracture.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Mandibular fracture', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Gingivitis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Pulpal hyperemia', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Enamel hypoplasia', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why is restoration of the patient\'s pre-injury occlusion important when managing a mandibular fracture?',
                'answer' => 'A. It helps restore functional jaw relationships',
                'explanation' => 'Restoration of appropriate occlusion is an important goal in fracture treatment because it restores functional maxillomandibular relationships.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It helps restore functional jaw relationships', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'It whitens the teeth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It prevents all periodontal diseases', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It increases tooth eruption', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Following trauma, several adjacent teeth and the surrounding alveolar segment move together as one unit. Which injury is most likely?',
                'answer' => 'A. Alveolar process fracture',
                'explanation' => 'Mobility of a group of teeth together with the supporting bone suggests an alveolar process fracture.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Alveolar process fracture', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Isolated enamel fracture', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cervical caries', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Gingival pigmentation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The primary purpose of maintaining aseptic technique during oral surgery is to:',
                'answer' => 'A. Reduce the risk of contamination and infection',
                'explanation' => 'Aseptic technique minimizes microbial contamination during surgical procedures.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reduce the risk of contamination and infection', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Increase tooth color', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Accelerate enamel formation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Increase salivary flow', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Trismus refers to:',
                'answer' => 'B. Restricted mouth opening',
                'explanation' => 'Trismus is limitation of mandibular opening and may occur following infection, trauma, surgery, or muscle inflammation.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Excessive salivation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Restricted mouth opening', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Excessive tooth mobility', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Loss of taste', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Persistent numbness of the lower lip and chin following mandibular third-molar surgery suggests possible injury to the:',
                'answer' => 'B. Inferior alveolar nerve',
                'explanation' => 'The inferior alveolar nerve supplies sensation to the lower lip and chin through its terminal branches.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Facial nerve', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Inferior alveolar nerve', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Optic nerve', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Olfactory nerve', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During extraction, a small root fragment fractures and remains deeply embedded near an important anatomical structure. The best decision depends primarily on:',
                'answer' => 'A. Risk-benefit assessment of further removal',
                'explanation' => 'Attempting retrieval may cause greater harm if the fragment is close to a vital anatomical structure. Clinical judgment and risk-benefit assessment are essential.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Risk-benefit assessment of further removal', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Tooth color', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => "Patient's favorite food", 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Number of restorations elsewhere', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which instruction is appropriate immediately after routine tooth extraction?',
                'answer' => 'B. Avoid disturbing the extraction socket',
                'explanation' => 'Disturbing the blood clot increases the risk of bleeding and alveolar osteitis.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Vigorous rinsing every five minutes', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Avoid disturbing the extraction socket', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Brush directly inside the socket repeatedly', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Smoke immediately to reduce bleeding', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // COURSE 3 — PERIODONTICS (Q36–Q44)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'The primary purpose of periodontal probing is to assess:',
                'answer' => 'B. Periodontal pocket depth and attachment-related findings',
                'explanation' => 'Periodontal probing provides information about pocket depth and periodontal tissue status.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pulp vitality', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Periodontal pocket depth and attachment-related findings', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Tooth shade', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Salivary pH only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A key feature distinguishing gingivitis from periodontitis is:',
                'answer' => 'A. Gingivitis has no attachment loss due to periodontal destruction',
                'explanation' => 'Gingivitis is inflammation confined to gingival tissues without the attachment and bone loss characteristic of periodontitis.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Gingivitis has no attachment loss due to periodontal destruction', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Gingivitis always causes tooth loss', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Gingivitis involves alveolar fracture', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Gingivitis causes pulp necrosis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The principal initiating factor in plaque-induced gingival inflammation is:',
                'answer' => 'A. Dental biofilm',
                'explanation' => 'Dental biofilm is the primary etiologic factor initiating plaque-induced gingival inflammation.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dental biofilm', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Tooth eruption', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Enamel translucency', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Occlusal anatomy alone', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The main purpose of scaling is to remove:',
                'answer' => 'B. Plaque and calculus deposits',
                'explanation' => 'Scaling removes plaque, calculus, and other deposits from tooth surfaces.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Enamel', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Plaque and calculus deposits', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Healthy alveolar bone', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Pulp tissue', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Root planing primarily aims to:',
                'answer' => 'A. Produce a biologically compatible root surface by removing contaminated deposits and irregularities',
                'explanation' => 'Root planing is directed at producing a clean, smooth, biologically compatible root surface.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Produce a biologically compatible root surface by removing contaminated deposits and irregularities', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Remove the dental pulp', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Increase tooth height', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Create an artificial crown', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why is clinical attachment level important in periodontal assessment?',
                'answer' => 'A. It helps evaluate the extent of periodontal tissue destruction',
                'explanation' => 'Clinical attachment loss provides an important measure of periodontal destruction over time.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It helps evaluate the extent of periodontal tissue destruction', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'It measures tooth color', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It determines pulp temperature', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It measures saliva production', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A patient has mobile teeth associated with periodontal support loss. What may be considered in selected cases to improve comfort and function?',
                'answer' => 'A. Periodontal splinting',
                'explanation' => 'Splinting can stabilize mobile teeth in appropriately selected periodontal cases.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Periodontal splinting', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Tooth bleaching', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Pulpotomy of all teeth', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Enameloplasty of every tooth', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which factor is most important for maintaining periodontal treatment outcomes?',
                'answer' => 'A. Long-term plaque control and maintenance',
                'explanation' => 'Effective oral hygiene and regular periodontal maintenance are essential for long-term stability.',
                'bloom' => 'Evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Long-term plaque control and maintenance', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Avoiding all dental examinations', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Increasing sugar intake', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Eliminating tooth brushing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Smoking is clinically important in periodontal disease because it can:',
                'answer' => 'A. Increase periodontal risk and adversely affect treatment response',
                'explanation' => 'Smoking is a major modifiable periodontal risk factor and is associated with poorer periodontal outcomes.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Increase periodontal risk and adversely affect treatment response', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Prevent calculus formation completely', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Regenerate lost bone', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Eliminate periodontal pockets', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // COURSE 4 — ENDODONTICS (Q45–Q53)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'A patient experiences brief sharp pain to cold that disappears immediately after the stimulus is removed. Which diagnosis is most consistent?',
                'answer' => 'A. Reversible pulpitis',
                'explanation' => 'Short-duration, stimulus-dependent pain is characteristic of reversible pulpal inflammation.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reversible pulpitis', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Pulp necrosis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Chronic apical abscess', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Acute apical abscess', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A tooth that produces no response to thermal and electric pulp tests may have:',
                'answer' => 'A. Pulp necrosis',
                'explanation' => 'Absence of a response to sensibility testing may indicate pulp necrosis, although clinical findings must be interpreted collectively.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pulp necrosis', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Normal pulp', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Reversible pulpitis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Hypercementosis only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why is determination of working length important during root canal treatment?',
                'answer' => 'A. To control instrumentation and obturation within the appropriate canal limits',
                'explanation' => 'Accurate working length helps prevent inadequate cleaning or over-instrumentation beyond the desired apical limit.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To control instrumentation and obturation within the appropriate canal limits', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'To determine tooth shade', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To measure periodontal pocket depth', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To determine crown color', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The primary objective of root canal instrumentation is to:',
                'answer' => 'A. Clean and shape the canal system',
                'explanation' => 'Instrumentation prepares the canal mechanically for effective disinfection and obturation.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Clean and shape the canal system', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Increase crown height', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Remove enamel from adjacent teeth', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Change tooth color', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why is irrigation essential during root canal treatment?',
                'answer' => 'A. It assists in cleaning areas instruments cannot adequately contact',
                'explanation' => 'Irrigants help flush debris and chemically assist in disinfection of areas inaccessible to instruments.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It assists in cleaning areas instruments cannot adequately contact', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'It replaces the need for diagnosis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It permanently whitens the tooth', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It creates enamel', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The primary purpose of root canal obturation is to:',
                'answer' => 'A. Fill the prepared canal space and limit reinfection',
                'explanation' => 'Obturation seals the prepared root canal system and helps prevent microbial re-entry.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fill the prepared canal space and limit reinfection', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Increase periodontal pocket depth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Remove enamel', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cause pulp inflammation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A patient reports pain when biting on a tooth with necrotic pulp. Radiographic changes may initially be minimal. Which condition is likely?',
                'answer' => 'A. Symptomatic apical periodontitis',
                'explanation' => 'Tenderness to percussion or biting associated with pulpal necrosis may indicate symptomatic apical periodontitis.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Symptomatic apical periodontitis', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Reversible pulpitis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Normal apical tissue', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Gingivitis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Percussion testing primarily evaluates:',
                'answer' => 'A. Periodontal/apical tissue response',
                'explanation' => 'Percussion helps assess the response of the periodontal ligament and periapical tissues.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Periodontal/apical tissue response', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Pulp blood flow directly', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Enamel thickness', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Tooth shade', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For a mature anterior tooth with necrotic pulp and appropriate indications, the definitive treatment may involve:',
                'answer' => 'A. Root canal treatment',
                'explanation' => 'Root canal treatment removes infected/necrotic pulpal tissue, disinfects the canal system, and allows obturation.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Root canal treatment', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Fluoride varnish only', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Scaling alone', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Orthodontic expansion', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // COURSE 5 — PROSTHODONTICS (Q54–Q65)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'The primary purpose of a removable partial denture is to:',
                'answer' => 'A. Replace missing teeth while restoring function and supporting oral structures',
                'explanation' => 'Removable partial dentures replace missing teeth and help restore mastication, esthetics, and function.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Replace missing teeth while restoring function and supporting oral structures', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Remove all remaining teeth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Treat pulpitis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Straighten every tooth', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Kennedy Class I describes:',
                'answer' => 'A. Bilateral posterior edentulous areas located distal to remaining teeth',
                'explanation' => 'Kennedy Class I involves bilateral posterior edentulous areas with teeth remaining anterior to the spaces.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Bilateral posterior edentulous areas located distal to remaining teeth', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A single anterior edentulous area crossing the midline', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A single posterior edentulous area', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Multiple spaces with no posterior extension', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Before preparing a tooth to serve as a fixed prosthesis abutment, the clinician should evaluate:',
                'answer' => 'A. Periodontal, pulpal, structural, and occlusal factors',
                'explanation' => 'Abutment selection requires comprehensive assessment of periodontal support, pulpal status, remaining tooth structure, and occlusion.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Periodontal, pulpal, structural, and occlusal factors', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Only tooth color', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => "Only patient's age", 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Only salivary flow', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A major purpose of appropriate crown preparation is to provide:',
                'answer' => 'A. Retention and resistance form',
                'explanation' => 'Proper preparation geometry helps prevent dislodgment and movement of the restoration under functional forces.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Retention and resistance form', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Pulp necrosis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Gingival inflammation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Tooth mobility', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An accurate final impression is essential because it allows the laboratory to:',
                'answer' => 'A. Produce a model accurately representing the patient\'s oral structures',
                'explanation' => 'Accurate impressions are necessary for fabrication of properly fitting prostheses.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => "Produce a model accurately representing the patient's oral structures", 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Determine pulp vitality', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Diagnose systemic disease', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Measure blood pressure', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A working cast is primarily used to:',
                'answer' => 'A. Reproduce oral structures for prosthesis fabrication',
                'explanation' => 'The cast provides a three-dimensional reproduction of oral structures used during laboratory procedures.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reproduce oral structures for prosthesis fabrication', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Measure blood glucose', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Test pulp vitality', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Diagnose hypertension', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Centric relation is best described as:',
                'answer' => 'A. A reproducible maxillomandibular relationship independent of tooth contact',
                'explanation' => 'Centric relation is a reproducible jaw relationship used as an important reference in prosthodontic treatment.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A reproducible maxillomandibular relationship independent of tooth contact', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Maximum tooth whitening', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Maximum mouth opening', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Maximum tongue protrusion', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which factor contributes significantly to maxillary complete denture retention?',
                'answer' => 'A. Proper peripheral seal',
                'explanation' => 'An effective peripheral seal contributes to retention by helping maintain the denture\'s relationship with the supporting tissues.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Proper peripheral seal', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Excessive denture movement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Poor adaptation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Lack of tissue contact', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A removable denture becomes unstable during chewing. Which factor should be assessed?',
                'answer' => 'A. Denture base adaptation and occlusal relationships',
                'explanation' => 'Stability depends on accurate adaptation, appropriate extension, and harmonious occlusion.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Denture base adaptation and occlusal relationships', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Tooth whitening', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Pulp chamber size', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Enamel color', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which instruction is most appropriate for a patient wearing a removable denture?',
                'answer' => 'A. Maintain appropriate denture and oral hygiene',
                'explanation' => 'Proper hygiene reduces microbial accumulation and helps maintain oral and prosthetic health.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Maintain appropriate denture and oral hygiene', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Never clean the denture', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Wear it continuously without inspection', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Store it in an unclean environment', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The artificial tooth replacing a missing tooth in a fixed partial denture is called the:',
                'answer' => 'B. Pontic',
                'explanation' => 'The pontic is the artificial replacement tooth in a fixed dental prosthesis.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Abutment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Pontic', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Retainer', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Connector', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A crown margin is poorly adapted and causes persistent plaque accumulation and gingival inflammation. The primary concern is:',
                'answer' => 'A. Biological periodontal complication',
                'explanation' => 'Poorly adapted margins can promote plaque retention and periodontal inflammation.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Biological periodontal complication', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Increased enamel formation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Pulp regeneration', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Improved periodontal health', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // COURSE 6 — PEDODONTICS (Q66–Q77)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'A child is extremely anxious before dental treatment. Which approach is generally appropriate?',
                'answer' => 'A. Establish communication and rapport before proceeding',
                'explanation' => 'Communication, rapport, age-appropriate explanation, and behavior guidance are fundamental to pediatric dental care.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Establish communication and rapport before proceeding', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Immediately begin treatment without explanation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => "Ignore the child's behavior", 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Threaten the child', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Early childhood caries is strongly associated with:',
                'answer' => 'A. Frequent exposure to fermentable carbohydrates',
                'explanation' => 'Frequent exposure to fermentable carbohydrates contributes significantly to caries development in young children.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Frequent exposure to fermentable carbohydrates', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Excessive tooth brushing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'High fluoride exposure alone', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Normal eruption', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The primary anticaries effect of fluoride is related to:',
                'answer' => 'A. Enhancing remineralization and reducing enamel demineralization',
                'explanation' => 'Fluoride enhances remineralization and makes enamel more resistant to acid-mediated demineralization.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Enhancing remineralization and reducing enamel demineralization', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Increasing bacterial sugar production', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Removing the pulp', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Increasing tooth mobility', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why is preservation of primary teeth important?',
                'answer' => 'A. They contribute to function, space maintenance, and normal development',
                'explanation' => 'Primary teeth contribute to mastication, speech, esthetics, guidance of permanent teeth, and maintenance of arch space.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They contribute to function, space maintenance, and normal development', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'They have no functional importance', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They prevent permanent tooth formation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They must always be extracted early', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A pulpotomy is generally performed when:',
                'answer' => 'A. The coronal pulp is removed while radicular pulp tissue is preserved under appropriate conditions',
                'explanation' => 'Pulpotomy involves removal of affected coronal pulp tissue while maintaining appropriate radicular pulp tissue.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The coronal pulp is removed while radicular pulp tissue is preserved under appropriate conditions', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The entire tooth is extracted', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Only enamel is removed', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Only gingiva is removed', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Pulpectomy involves:',
                'answer' => 'A. Removal of the pulp tissue from the root canal system of a primary tooth when indicated',
                'explanation' => 'Pulpectomy is used when the pulp of a primary tooth is irreversibly inflamed or necrotic and the tooth is suitable for retention.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Removal of the pulp tissue from the root canal system of a primary tooth when indicated', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Removal of only enamel', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Tooth whitening', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Gingival contouring', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A child presents immediately after complete avulsion of a permanent incisor. The most important principle is:',
                'answer' => 'A. Prompt emergency management to preserve periodontal ligament cells and manage the avulsed tooth appropriately',
                'explanation' => 'Avulsion of a permanent tooth is a dental emergency. Prompt appropriate management improves the chance of favorable periodontal healing.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Prompt emergency management to preserve periodontal ligament cells and manage the avulsed tooth appropriately', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Ignore the tooth for several days', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Scrub the root aggressively', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Discard the tooth immediately', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why is management of traumatic injuries to primary teeth particularly important?',
                'answer' => 'A. Injury may affect developing permanent successors',
                'explanation' => 'Trauma to primary teeth may damage the developing permanent tooth germ.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Injury may affect developing permanent successors', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Primary teeth never affect permanent teeth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Primary teeth have no roots', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Trauma cannot affect children', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Premature loss of a primary molar may result in:',
                'answer' => 'A. Loss of arch space and unwanted tooth movement',
                'explanation' => 'Early loss of primary teeth can allow adjacent teeth to drift and reduce the space available for permanent successors.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Loss of arch space and unwanted tooth movement', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Permanent increase in tooth size', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Pulp regeneration', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Elimination of malocclusion', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A newly erupted permanent molar has deep susceptible pits and fissures but no cavitated lesion. Which preventive procedure may be appropriate?',
                'answer' => 'A. Pit and fissure sealant',
                'explanation' => 'Sealants provide a preventive barrier over susceptible pits and fissures.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pit and fissure sealant', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Extraction', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Root canal treatment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Full crown preparation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A child presents with facial swelling and fever associated with a carious primary molar. The clinician should first consider:',
                'answer' => 'A. Urgent assessment of the odontogenic infection and appropriate treatment',
                'explanation' => 'Facial swelling and systemic signs suggest an odontogenic infection requiring prompt assessment and management.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Urgent assessment of the odontogenic infection and appropriate treatment', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Tooth whitening', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Orthodontic expansion only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Delaying assessment for several weeks', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The most effective pediatric preventive strategy generally combines:',
                'answer' => 'A. Child/family education, oral hygiene, dietary counseling, fluoride, and regular dental care',
                'explanation' => 'Pediatric prevention is multifactorial and involves behavior, diet, fluoride, hygiene, and professional preventive care.',
                'bloom' => 'Evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Child/family education, oral hygiene, dietary counseling, fluoride, and regular dental care', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Extraction of all primary teeth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Avoidance of dental visits', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Elimination of all carbohydrates', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // COURSE 7 — ORTHODONTICS (Q78–Q89)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'Malocclusion refers primarily to:',
                'answer' => 'A. An abnormal relationship between teeth and/or jaws affecting occlusion',
                'explanation' => 'Malocclusion describes deviations from ideal relationships between teeth and the supporting jaws.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'An abnormal relationship between teeth and/or jaws affecting occlusion', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Tooth discoloration', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Pulp necrosis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Gingival pigmentation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Angle Class I molar relationship is characterized by:',
                'answer' => 'A. Normal molar relationship with other possible tooth irregularities',
                'explanation' => 'Class I describes a normal molar relationship; crowding, spacing, rotations, or other malocclusions may still exist.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Normal molar relationship with other possible tooth irregularities', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Mandatory mandibular prognathism', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Mandatory maxillary retrusion', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Complete absence of molars', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Overjet refers to:',
                'answer' => 'A. Horizontal overlap between maxillary and mandibular incisors',
                'explanation' => 'Overjet is the horizontal distance between the maxillary and mandibular incisors.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Horizontal overlap between maxillary and mandibular incisors', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Vertical overlap of incisors', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Width of the palate', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Posterior tooth inclination only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Overbite refers to:',
                'answer' => 'A. Vertical overlap of the incisors',
                'explanation' => 'Overbite describes the vertical overlap of the upper incisors over the lower incisors.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Vertical overlap of the incisors', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Horizontal overlap only', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Posterior crossbite only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Arch width', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A mandibular incisor occludes anterior to the maxillary incisor. This is consistent with:',
                'answer' => 'A. Anterior crossbite',
                'explanation' => 'An anterior crossbite occurs when one or more mandibular anterior teeth are positioned labial to the corresponding maxillary teeth.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Anterior crossbite', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Open bite', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Deep overbite', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Posterior open bite', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A patient closes the mouth but a vertical space remains between the upper and lower anterior teeth. This finding is characteristic of:',
                'answer' => 'A. Open bite',
                'explanation' => 'An open bite is characterized by lack of vertical overlap/contact between opposing teeth in a particular region.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Open bite', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Deep bite', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Class I molar relationship', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Normal overbite', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A patient has insufficient arch space for the alignment of all erupted teeth. Which condition is present?',
                'answer' => 'A. Dental crowding',
                'explanation' => 'Crowding occurs when tooth material exceeds the available arch space.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dental crowding', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Generalized spacing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Posterior open bite', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Edentulism', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Orthodontic study models are useful for evaluating:',
                'answer' => 'A. Tooth alignment, arch form, and occlusal relationships',
                'explanation' => 'Study models provide three-dimensional information about dental arches and occlusal relationships.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Tooth alignment, arch form, and occlusal relationships', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Pulp blood flow', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Blood pressure', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Liver function', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Cephalometric analysis is particularly useful for assessing:',
                'answer' => 'A. Skeletal and dental relationships',
                'explanation' => 'Cephalometric radiography allows quantitative evaluation of skeletal and dental relationships.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Skeletal and dental relationships', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Pulp vitality', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Periodontal pocket depth', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Salivary gland secretion only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Premature loss of a primary tooth can create a need for space management because:',
                'answer' => 'A. Adjacent teeth may drift into the space',
                'explanation' => 'Loss of a primary tooth can permit unwanted tooth movement and reduce available space for the permanent successor.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Adjacent teeth may drift into the space', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Permanent teeth become permanently absent', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The enamel automatically thickens', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Pulp tissue regenerates', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Orthodontic tooth movement occurs primarily because controlled forces produce:',
                'answer' => 'A. Remodeling of periodontal supporting tissues',
                'explanation' => 'Orthodontic forces cause cellular and tissue responses within the periodontal ligament and surrounding alveolar bone, allowing controlled tooth movement.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Remodeling of periodontal supporting tissues', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Immediate enamel regeneration', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Complete pulp removal', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Permanent bone destruction without remodeling', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The primary purpose of orthodontic retention is to:',
                'answer' => 'A. Maintain teeth in their corrected positions after active treatment',
                'explanation' => 'Retainers help minimize relapse following active orthodontic tooth movement.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Maintain teeth in their corrected positions after active treatment', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Remove dental caries', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Treat pulpitis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Replace missing teeth', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // COURSE 8 — DENTAL RADIOLOGY (Q90–Q92)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'Which radiograph is particularly useful for evaluating the entire tooth, including the root and periapical region?',
                'answer' => 'B. Periapical radiograph',
                'explanation' => 'Periapical radiographs are designed to show the tooth from crown to root and the surrounding periapical structures.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Bitewing radiograph', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Periapical radiograph', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Occlusal photograph', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Extraoral facial photograph', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Bitewing radiographs are particularly useful for detecting:',
                'answer' => 'A. Interproximal caries and evaluating crestal bone levels',
                'explanation' => 'Bitewing radiographs are especially valuable for detecting proximal caries and assessing the alveolar crest.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Interproximal caries and evaluating crestal bone levels', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Pulp vitality directly', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Tongue lesions', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Facial muscle activity', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The most appropriate principle when prescribing dental radiographs is:',
                'answer' => 'A. Obtain radiographs only when clinically justified and use appropriate exposure optimization',
                'explanation' => 'Radiation protection follows the principle of justification and optimization, minimizing unnecessary exposure while obtaining diagnostically useful images.',
                'bloom' => 'Evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Obtain radiographs only when clinically justified and use appropriate exposure optimization', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Take radiographs routinely for every patient regardless of need', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Repeat every image several times', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ignore radiation exposure', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // COURSE 9 — ORAL MEDICINE (Q93–Q98)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'A patient has an oral ulcer that has persisted for several weeks without healing. What is the most appropriate approach?',
                'answer' => 'B. Conduct appropriate diagnostic assessment and investigate the cause',
                'explanation' => 'A persistent unexplained oral ulcer requires appropriate clinical evaluation because chronic ulceration can have multiple causes, including potentially serious disease.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ignore it indefinitely', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Conduct appropriate diagnostic assessment and investigate the cause', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Assume it is always traumatic', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Treat only with tooth whitening', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which finding should increase concern for possible oral malignancy?',
                'answer' => 'A. Persistent non-healing ulcer',
                'explanation' => 'Persistent non-healing ulceration is a warning sign requiring further evaluation.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Persistent non-healing ulcer', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Transient mild sensitivity to cold', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Normal gingival color', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Recently erupted tooth', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A removable white oral plaque that leaves an erythematous surface underneath is characteristic of:',
                'answer' => 'A. Pseudomembranous candidiasis',
                'explanation' => 'Pseudomembranous oral candidiasis commonly presents as removable white plaques that leave an erythematous base.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pseudomembranous candidiasis', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Leukoplakia', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Fibroma', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Melanoma', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Leukoplakia is clinically important because some lesions may:',
                'answer' => 'A. Have malignant potential',
                'explanation' => 'Some leukoplakic lesions can show epithelial dysplasia or malignant transformation potential, so appropriate evaluation is important.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Have malignant potential', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Always disappear within minutes', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Represent normal enamel', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Always indicate tooth eruption', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A bilateral reticular white pattern on the buccal mucosa is classically associated with:',
                'answer' => 'A. Oral lichen planus',
                'explanation' => 'Reticular white striae, commonly described as Wickham-like striae, are characteristic of oral lichen planus.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Oral lichen planus', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Dental abscess', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Periapical cyst', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Acute pulpitis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why should dentists take a detailed medical history when evaluating oral lesions?',
                'answer' => 'A. Systemic diseases and medications can produce oral manifestations',
                'explanation' => 'Numerous systemic diseases and medications can cause oral manifestations, making medical history essential for diagnosis and management.',
                'bloom' => 'Analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Systemic diseases and medications can produce oral manifestations', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Medical history has no relevance to oral diagnosis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It only determines tooth color', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It replaces clinical examination', 'is_correct' => 0],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // COURSE 10 — LOCAL ANESTHESIA (Q99–Q100)
            // ═══════════════════════════════════════════════════════
            [
                'question_text' => 'Local anesthetic agents primarily produce anesthesia by:',
                'answer' => 'A. Blocking voltage-gated sodium channels and preventing nerve impulse propagation',
                'explanation' => 'Local anesthetics inhibit voltage-gated sodium channels, preventing action potential generation and propagation.',
                'bloom' => 'Understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Blocking voltage-gated sodium channels and preventing nerve impulse propagation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Increasing nerve impulse transmission', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Destroying enamel', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Stimulating pulp regeneration', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Before administering a local anesthetic injection, which action is particularly important for reducing the risk of complications?',
                'answer' => 'A. Aspirate when appropriate and use correct technique',
                'explanation' => 'Appropriate technique, patient assessment, and aspiration where indicated help reduce the risk of unintended intravascular injection and other complications.',
                'bloom' => 'Apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Aspirate when appropriate and use correct technique', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Inject rapidly without assessment', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => "Ignore the patient's medical history", 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Use the same needle indefinitely', 'is_correct' => 0],
                ],
            ],
        ];

        foreach ($questions as $q) {
            $order++;
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'] ?? $q['question'],
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice',
                'bloom_level' => strtolower($q['bloom']),
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('question_options')->insert(array_map(fn($opt) => [
                'question_id' => $questionId,
                'option_label' => $opt['option_label'],
                'option_text' => $opt['option_text'],
                'is_correct' => $opt['is_correct'],
                'created_at' => now(),
                'updated_at' => now(),
            ], $q['options']));

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command?->info("✅ Dental Medicine Set 3 (Clinical Sciences) seeded: {$order} questions, exam ID {$examId}");
    }
}
