<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DentalMedicineSet2ExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10033;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptId = DB::table('departments')->where('topic_name', 'Dental Medicine')->value('id');

        if (!$deptId || !$categoryId) {
            $this->command->error('Required records not found!');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 237, 'code' => 'DMD-502', 'name' => 'Dental Medicine Preclinical Sciences Set 2', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 237, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Dental Medicine National Exit Examination — Preclinical Basic Sciences Set 2',
            'description' => '100-item MCQ set covering Dental Anatomy, Oral Pathology, Medical Ethics, and Dental Materials.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 237,
            'total_time' => 180,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('question_options')->whereIn('question_id', $questionIds)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            // DENTAL ANATOMY (Q1–Q31)
            [
                'question_text' => 'Which feature is most characteristic of the permanent maxillary canine?',
                'answer' => 'B. Prominent single cusp and long root',
                'explanation' => 'The maxillary canine has a prominent single cusp, a pronounced cingulum, and usually the longest root of any human tooth.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Short crown with four nearly equal cusps', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Prominent single cusp and long root', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Two roots with a bifurcated crown', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Absence of a cingulum', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Compared with the maxillary canine, the mandibular canine generally has:',
                'answer' => 'B. A narrower crown and less prominent lingual anatomy',
                'explanation' => 'Mandibular canines are generally narrower mesiodistally and have less prominent lingual anatomy than maxillary canines.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A broader crown and more prominent lingual anatomy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A narrower crown and less prominent lingual anatomy', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Two roots in most individuals', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Three cusps', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which tooth is most likely to have a mesiolingual developmental groove crossing the marginal ridge?',
                'answer' => 'A. Maxillary first premolar',
                'explanation' => 'The maxillary first premolar commonly has a mesial marginal groove extending onto the mesial surface.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Maxillary first premolar', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mandibular second molar', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Maxillary central incisor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mandibular canine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which permanent tooth normally has three roots?',
                'answer' => 'B. Maxillary first molar',
                'explanation' => 'Maxillary molars generally have three roots: mesiobuccal, distobuccal and palatal.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mandibular first molar', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Maxillary first molar', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Mandibular second premolar', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Maxillary central incisor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which root of the maxillary first molar most commonly contains two canals?',
                'answer' => 'C. Mesiobuccal root',
                'explanation' => 'The mesiobuccal root frequently contains a second canal, commonly called MB2.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Palatal root', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Distobuccal root', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mesiobuccal root', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All roots equally', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which feature helps distinguish a mandibular first molar from a mandibular second molar?',
                'answer' => 'A. The first molar commonly has five cusps',
                'explanation' => 'The mandibular first molar commonly has five cusps, whereas the second mandibular molar usually has four.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The first molar commonly has five cusps', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The first molar always has three roots', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The second molar always has five cusps', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The first molar has no distal cusp', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which cusp is unique to the mandibular first molar among the major cusps of the mandibular posterior teeth?',
                'answer' => 'C. Distal cusp',
                'explanation' => 'The fifth distal cusp is a characteristic feature of the mandibular first molar.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mesiolingual cusp', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Distolingual cusp', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Distal cusp', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Mesiobuccal cusp', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Compared with the maxillary first molar, the maxillary second molar generally has:',
                'answer' => 'B. A less prominent distolingual cusp',
                'explanation' => 'The distolingual cusp of the maxillary second molar is often reduced compared with the maxillary first molar.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A more pronounced fifth cusp', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A less prominent distolingual cusp', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Two additional roots', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'No occlusal grooves', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which permanent tooth commonly has a pronounced lingual fossa?',
                'answer' => 'A. Maxillary central incisor',
                'explanation' => 'Maxillary incisors have well-developed lingual anatomy including marginal ridges, cingulum and lingual fossa.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Maxillary central incisor', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mandibular first molar', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Maxillary first premolar', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mandibular second molar', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The surface of an anterior tooth facing the lips is called:',
                'answer' => 'C. Labial',
                'explanation' => 'The surface facing the lips is labial. The term facial can also be used generally.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lingual', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Palatal', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Labial', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Occlusal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The surface of a mandibular tooth facing the tongue is called:',
                'answer' => 'B. Lingual',
                'explanation' => 'The lingual surface faces the tongue. In maxillary teeth, the term palatal may also be used.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Buccal', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Lingual', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Labial', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mesial', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An extracted tooth has two prominent cusps, a mesial marginal groove and frequently two roots. Which tooth is most likely?',
                'answer' => 'A. Maxillary first premolar',
                'explanation' => 'The combination of two cusps, mesial marginal groove and frequent two-root anatomy strongly suggests a maxillary first premolar.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Maxillary first premolar', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mandibular second molar', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Maxillary canine', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mandibular central incisor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which mandibular premolar is more likely to have a relatively prominent lingual cusp?',
                'answer' => 'B. Mandibular second premolar',
                'explanation' => 'The mandibular second premolar generally has a more developed lingual cusp and may have two or three cusps.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mandibular first premolar', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Mandibular second premolar', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Mandibular canine', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Maxillary first premolar', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Compared with permanent teeth, primary teeth generally have:',
                'answer' => 'B. Larger pulp chambers relative to crown size',
                'explanation' => 'Primary teeth have relatively large pulp chambers, thinner enamel and dentin, and more pronounced cervical constriction.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Thicker enamel', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Larger pulp chambers relative to crown size', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Longer clinical crowns', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Less cervical constriction', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why are primary molar roots generally more divergent than those of permanent molars?',
                'answer' => 'A. To accommodate the developing permanent successor',
                'explanation' => 'Divergent roots of primary molars provide space for the developing permanent premolar underneath.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To accommodate the developing permanent successor', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'To eliminate the pulp', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To increase enamel thickness', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To prevent eruption', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which sequence generally occurs first?',
                'answer' => 'B. Primary central incisors',
                'explanation' => 'Primary central incisors are among the earliest teeth to erupt.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Permanent third molars', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Primary central incisors', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Permanent second molars', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Permanent canines', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Centric relation is best described as:',
                'answer' => 'B. A reproducible maxillomandibular relationship independent of tooth contact',
                'explanation' => 'Centric relation is a reproducible jaw relationship determined by the position of the condyles rather than by tooth contact.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A tooth-determined position only', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A reproducible maxillomandibular relationship independent of tooth contact', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Maximum intercuspation only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The position during swallowing only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Maximum intercuspation refers primarily to:',
                'answer' => 'A. The most complete interdigitation of opposing teeth',
                'explanation' => 'Maximum intercuspation is the position in which the maxillary and mandibular teeth have their greatest intercuspation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The most complete interdigitation of opposing teeth', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The position of the condyles regardless of teeth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The rest position of the mandible', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The open-mouth position', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which structure attaches the tooth root to the alveolar bone?',
                'answer' => 'B. Periodontal ligament',
                'explanation' => 'The periodontal ligament connects cementum on the tooth root to alveolar bone.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Enamel', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Periodontal ligament', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Pulp', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cementoenamel junction', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which tissue covers the anatomical root of the tooth?',
                'answer' => 'B. Cementum',
                'explanation' => 'Cementum covers the root dentin and provides attachment for periodontal ligament fibers.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Enamel', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cementum', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Dentin only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pulp', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which tissue forms the largest portion of a mature tooth?',
                'answer' => 'B. Dentin',
                'explanation' => 'Dentin forms the bulk of the tooth and surrounds the pulp chamber.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Enamel', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Dentin', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Cementum', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pulp', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which statement about enamel is correct?',
                'answer' => 'A. It is the hardest tissue in the human body',
                'explanation' => 'Enamel is the hardest tissue in the human body and is highly mineralized. It contains neither blood vessels nor odontoblasts.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It is the hardest tissue in the human body', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'It contains living blood vessels', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It is softer than dentin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It contains odontoblasts', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The cells responsible for dentin formation are:',
                'answer' => 'B. Odontoblasts',
                'explanation' => 'Odontoblasts line the peripheral pulp and produce dentin.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ameloblasts', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Odontoblasts', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Cementoblasts', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Osteoclasts', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which cells form enamel during tooth development?',
                'answer' => 'B. Ameloblasts',
                'explanation' => 'Ameloblasts are specialized cells responsible for enamel formation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Odontoblasts', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ameloblasts', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Cementoblasts', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fibroblasts', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The cementoenamel junction is the area where:',
                'answer' => 'A. Enamel meets cementum',
                'explanation' => 'The cementoenamel junction is the boundary between enamel and cementum.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Enamel meets cementum', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Dentin meets pulp', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Bone meets enamel', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pulp meets gingiva', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary functional importance of proximal contacts between adjacent teeth?',
                'answer' => 'A. They help prevent food impaction and contribute to arch integrity',
                'explanation' => 'Proper proximal contacts help maintain tooth position, protect interdental tissues and reduce food impaction.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'They help prevent food impaction and contribute to arch integrity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'They eliminate plaque completely', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'They prevent tooth eruption', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'They replace the periodontal ligament', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The triangular spaces between adjacent teeth around the contact area are called:',
                'answer' => 'B. Embrasures',
                'explanation' => 'Embrasures are the spaces around proximal contacts that allow proper escape of food and protect gingival tissues.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fissures', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Embrasures', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Pulp horns', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Lobes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Deep developmental grooves on posterior teeth are clinically important because they:',
                'answer' => 'A. Can increase plaque retention and caries susceptibility',
                'explanation' => 'Deep pits and fissures can retain plaque and are therefore common sites for occlusal caries.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Can increase plaque retention and caries susceptibility', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Always indicate tooth fracture', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prevent bacterial colonization', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increase enamel thickness', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the FDI system, permanent maxillary right central incisor is designated:',
                'answer' => 'A. 11',
                'explanation' => 'In the FDI system, quadrant 1 is the maxillary right quadrant and the central incisor is tooth 1, giving 11.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '11', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '21', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '31', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '41', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the FDI system, permanent mandibular left first molar is:',
                'answer' => 'C. 36',
                'explanation' => 'Quadrant 3 represents the mandibular left quadrant, and tooth 6 is the first molar.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '16', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '26', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '36', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '46', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A clinician identifies a tooth with a large lingual cusp, a prominent transverse ridge and an occlusal outline characteristic of a mandibular second premolar. Which additional feature would support this identification?',
                'answer' => 'B. Possible three-cusp configuration',
                'explanation' => 'The mandibular second premolar can have a three-cusp pattern with one buccal and two lingual cusps.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Frequently three roots', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Possible three-cusp configuration', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Five major cusps', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A large distolingual cusp', 'is_correct' => 0],
                ]
            ],

            // ORAL PATHOLOGY (Q32–Q62)
            [
                'question_text' => 'The cardinal signs of acute inflammation include:',
                'answer' => 'A. Redness, heat, swelling, pain and loss of function',
                'explanation' => 'The classical signs of acute inflammation are rubor, calor, tumor, dolor and functio laesa.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Redness, heat, swelling, pain and loss of function', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Pigmentation, ulceration and tooth mobility only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pallor, numbness and dryness', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Calcification and ankylosis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which leukocyte is usually prominent during the early phase of acute bacterial inflammation?',
                'answer' => 'A. Neutrophil',
                'explanation' => 'Neutrophils are the predominant early inflammatory cells in acute bacterial inflammation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Neutrophil', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Plasma cell', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Eosinophil', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Osteoblast', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which cell is commonly associated with chronic inflammation?',
                'answer' => 'A. Macrophage',
                'explanation' => 'Macrophages are important cells in chronic inflammatory reactions, together with lymphocytes and plasma cells.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Macrophage', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Neutrophil only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Erythrocyte', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ameloblast', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Granulation tissue is characterized by:',
                'answer' => 'A. New capillaries and proliferating fibroblasts',
                'explanation' => 'Granulation tissue contains proliferating fibroblasts, newly formed capillaries and inflammatory cells.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'New capillaries and proliferating fibroblasts', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mature enamel rods', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Necrotic bone only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Complete absence of inflammatory cells', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of necrosis is classically associated with loss of tissue architecture and enzymatic digestion?',
                'answer' => 'A. Liquefactive necrosis',
                'explanation' => 'Liquefactive necrosis involves enzymatic digestion of dead cells, resulting in loss of tissue architecture.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Liquefactive necrosis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Coagulative necrosis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Caseous calcification', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fat hypertrophy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A pathological cavity lined by epithelium and containing fluid or semisolid material is generally called:',
                'answer' => 'A. Cyst',
                'explanation' => 'A cyst is a pathological cavity usually lined by epithelium and containing fluid, semisolid or gaseous contents.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cyst', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Abscess', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Granuloma', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Papilloma', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A radiolucency surrounds the crown of an unerupted tooth and attaches near the cemento-enamel junction. Which diagnosis is most likely?',
                'answer' => 'A. Dentigerous cyst',
                'explanation' => 'A dentigerous cyst is characteristically associated with the crown of an unerupted tooth.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dentigerous cyst', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Radicular cyst', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Nasolabial cyst', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Traumatic bone cyst', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which finding is most important when considering a radicular cyst?',
                'answer' => 'A. Association with a non-vital tooth',
                'explanation' => 'Radicular cysts are inflammatory odontogenic cysts associated with the apex of a non-vital tooth.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Association with a non-vital tooth', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Association exclusively with an unerupted tooth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Association with a vital tooth only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Association with the salivary gland', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A small periapical radiolucency associated with a non-vital tooth may represent:',
                'answer' => 'A. Periapical granuloma',
                'explanation' => 'A periapical granuloma is a common inflammatory lesion associated with pulpal necrosis.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Periapical granuloma', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Dentigerous cyst exclusively', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Enamel pearl', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Torus', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which behavior is characteristic of odontogenic keratocyst?',
                'answer' => 'A. It may grow extensively with relatively little expansion',
                'explanation' => 'Odontogenic keratocysts can grow along the medullary cavity with relatively limited expansion and may have a significant recurrence tendency.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It may grow extensively with relatively little expansion', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'It always causes immediate severe pain', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It always occurs in the anterior maxilla', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It is always associated with a vital tooth', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Conventional ameloblastoma most commonly occurs in:',
                'answer' => 'A. Posterior mandible',
                'explanation' => 'Conventional ameloblastoma has a strong predilection for the posterior mandible and can cause significant expansion.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Posterior mandible', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Anterior maxilla only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Tongue tip', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Lower lip', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A lesion composed of dental hard tissues that resembles multiple small teeth is most consistent with:',
                'answer' => 'A. Compound odontoma',
                'explanation' => 'A compound odontoma contains tooth-like structures and commonly occurs in the anterior maxilla.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Compound odontoma', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Ameloblastoma', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mucocele', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fibroma', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has a firm, painless, long-standing nodular lesion at a site of chronic trauma. Which diagnosis may be considered?',
                'answer' => 'A. Irritation fibroma',
                'explanation' => 'Irritation fibroma is a reactive fibrous proliferation associated with chronic local trauma or irritation.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Irritation fibroma', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Acute abscess', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pulpitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Osteomyelitis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A bluish, fluctuant lesion develops on the lower lip after repeated trauma. What is the most likely diagnosis?',
                'answer' => 'A. Mucocele',
                'explanation' => 'Mucoceles are mucus extravasation lesions commonly occurring on the lower lip.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mucocele', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Fibroma', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Leukoplakia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ameloblastoma', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A fluctuant swelling occurs in the floor of the mouth and is associated with a salivary gland duct. Which diagnosis is most likely?',
                'answer' => 'A. Ranula',
                'explanation' => 'A ranula is a mucus extravasation phenomenon occurring in the floor of the mouth, usually associated with the sublingual gland.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ranula', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mucocele of the lip', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fibroma', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Leukoplakia', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which is the most common benign salivary gland tumor?',
                'answer' => 'A. Pleomorphic adenoma',
                'explanation' => 'Pleomorphic adenoma is the most common benign salivary gland neoplasm.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pleomorphic adenoma', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mucoepidermoid carcinoma', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Adenoid cystic carcinoma', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Squamous cell carcinoma', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has recurrent pain and swelling of a salivary gland particularly during meals. What condition should be suspected?',
                'answer' => 'A. Sialolithiasis',
                'explanation' => 'Salivary stones can obstruct ductal flow, causing meal-related swelling and pain.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sialolithiasis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Leukoplakia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ameloblastoma', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Aphthous ulcer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which feature increases concern regarding malignant transformation of leukoplakia?',
                'answer' => 'A. Non-homogeneous appearance and presence of dysplasia',
                'explanation' => 'Non-homogeneous lesions and histologic epithelial dysplasia are associated with greater malignant transformation risk.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Non-homogeneous appearance and presence of dysplasia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Complete resolution after brushing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Short duration of one day', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Association with normal mucosa only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Compared with leukoplakia, erythroplakia generally has:',
                'answer' => 'A. A higher likelihood of significant epithelial dysplasia or carcinoma',
                'explanation' => 'Oral erythroplakia is strongly associated with dysplasia or carcinoma and requires prompt evaluation.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A higher likelihood of significant epithelial dysplasia or carcinoma', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'No malignant potential', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A lower need for investigation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A predictable benign course', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which is a major risk factor for oral squamous cell carcinoma?',
                'answer' => 'A. Tobacco use',
                'explanation' => 'Tobacco exposure is a major risk factor for oral squamous cell carcinoma.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tobacco use', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Regular tooth brushing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Adequate fluoride exposure', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Routine dental examinations', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which oral lesion should raise particular concern for malignancy?',
                'answer' => 'A. Persistent indurated ulcer',
                'explanation' => 'Persistent induration and ulceration, particularly without healing, are warning signs requiring investigation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Persistent indurated ulcer', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Transient traumatic irritation lasting one hour', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Normal gingival pigmentation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Physiologic linea alba', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The most common malignant epithelial neoplasm of the oral cavity is:',
                'answer' => 'A. Squamous cell carcinoma',
                'explanation' => 'Squamous cell carcinoma accounts for the large majority of oral malignant epithelial tumors.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Squamous cell carcinoma', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Pleomorphic adenoma', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Lipoma', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fibroma', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Verrucous carcinoma is characterized by:',
                'answer' => 'A. A relatively slow-growing, exophytic, well-differentiated lesion',
                'explanation' => 'Verrucous carcinoma is a low-grade variant of squamous cell carcinoma characterized by slow growth and well-differentiated verrucous architecture.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A relatively slow-growing, exophytic, well-differentiated lesion', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Rapid hematogenous spread in every case', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Complete absence of epithelial differentiation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Exclusively intraosseous growth', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which factor predisposes a patient to oral candidiasis?',
                'answer' => 'A. Prolonged broad-spectrum antibiotic use',
                'explanation' => 'Antibiotic use can disrupt normal oral microbial balance and predispose to Candida overgrowth.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prolonged broad-spectrum antibiotic use', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Excellent immune function only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Adequate salivary flow', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Normal oral flora alone', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Recurrent herpes labialis commonly presents as:',
                'answer' => 'A. Vesicles that rupture and form crusted lesions around the lips',
                'explanation' => 'Recurrent herpes simplex infection commonly produces grouped vesicles around the vermilion border that rupture and crust.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vesicles that rupture and form crusted lesions around the lips', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'A solitary hard intraosseous mass', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A painless white plaque that never changes', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A bony swelling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which lesion is commonly associated with human papillomavirus?',
                'answer' => 'A. Squamous papilloma',
                'explanation' => 'Oral squamous papilloma can be associated with HPV infection.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Squamous papilloma', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Radicular cyst', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Torus mandibularis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Periapical granuloma', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which appearance is classically associated with reticular oral lichen planus?',
                'answer' => 'A. Wickham striae',
                'explanation' => 'Wickham striae are characteristic white, lace-like lines seen in reticular oral lichen planus.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Wickham striae', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Punched-out bone defects', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Blue fluctuant swelling', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Yellow pus-filled cavity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has widespread oral erosions and fragile blisters that rupture easily. Which category of disease should be considered?',
                'answer' => 'A. Vesiculobullous autoimmune disease',
                'explanation' => 'Fragile intraoral blisters and erosions can occur in autoimmune vesiculobullous disorders such as pemphigus vulgaris.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vesiculobullous autoimmune disease', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Developmental tooth anomaly', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Odontogenic cyst', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fibrous tumor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient has persistent jaw pain, swelling and radiographic evidence of irregular bone destruction following a dental infection. Which diagnosis should be considered?',
                'answer' => 'A. Osteomyelitis',
                'explanation' => 'Osteomyelitis is an inflammatory/infectious process involving bone and can occur following odontogenic infection.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Osteomyelitis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Leukoplakia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mucocele', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fibroma', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A young patient develops painless unilateral facial expansion with a poorly defined "ground-glass" radiographic appearance. Which diagnosis is most consistent?',
                'answer' => 'A. Fibrous dysplasia',
                'explanation' => 'Fibrous dysplasia commonly produces painless expansion and a characteristic ground-glass radiographic appearance.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fibrous dysplasia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Radicular cyst', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Periapical granuloma', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dentigerous cyst', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A persistent oral lesion cannot be confidently diagnosed clinically. What is the most definitive method for establishing the histopathologic diagnosis?',
                'answer' => 'A. Biopsy',
                'explanation' => 'Biopsy provides tissue for microscopic examination and is the definitive diagnostic approach for many persistent or suspicious lesions.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Biopsy', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Tooth brushing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Occlusal adjustment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fluoride application', 'is_correct' => 0],
                ]
            ],

            // MEDICAL ETHICS (Q63–Q70)
            [
                'question_text' => 'Respecting a competent patient\'s informed decision about treatment primarily represents:',
                'answer' => 'A. Autonomy',
                'explanation' => 'Autonomy recognizes the competent patient\'s right to make informed decisions regarding their healthcare.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Autonomy', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Justice', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Non-maleficence only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Paternalism', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A dentist recommends a treatment because it is expected to provide a meaningful benefit to the patient. This reflects:',
                'answer' => 'A. Beneficence',
                'explanation' => 'Beneficence is the ethical principle of promoting the patient\'s welfare and acting for their benefit.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Beneficence', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Confidentiality', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Justice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Deception', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The ethical principle of avoiding unnecessary harm is known as:',
                'answer' => 'B. Non-maleficence',
                'explanation' => 'Non-maleficence means avoiding or minimizing unnecessary harm to patients.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Autonomy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Non-maleficence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Justice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fidelity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A patient shares sensitive medical information during a dental consultation. The dentist should:',
                'answer' => 'A. Keep the information confidential except where disclosure is ethically or legally justified',
                'explanation' => 'Patient confidentiality is a fundamental professional obligation, subject to limited legal and ethical exceptions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Keep the information confidential except where disclosure is ethically or legally justified', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Share it publicly', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Post it on social media', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Tell unrelated patients', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Valid informed consent requires that the patient:',
                'answer' => 'A. Receives sufficient information about the proposed treatment, relevant risks, benefits and alternatives',
                'explanation' => 'Consent must be informed and voluntary, requiring appropriate communication of relevant information.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Receives sufficient information about the proposed treatment, relevant risks, benefits and alternatives', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Signs a form without explanation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Is never informed of alternatives', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Is pressured into accepting treatment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A dentist recommends a treatment primarily because it provides a personal financial benefit despite a better alternative for the patient. This represents:',
                'answer' => 'A. A potential conflict of interest',
                'explanation' => 'A conflict exists when personal interests may improperly influence professional judgment.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A potential conflict of interest', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Beneficence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Respect for autonomy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Justice', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A dentist realizes that an error occurred during treatment. What is the most ethical response?',
                'answer' => 'B. Follow appropriate disclosure, documentation and patient-safety procedures',
                'explanation' => 'Professional ethics requires prioritizing patient safety, appropriate documentation and honest communication.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Conceal the error permanently', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Follow appropriate disclosure, documentation and patient-safety procedures', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Blame the patient', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Destroy the clinical record', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Providing patients with fair and equitable access to appropriate care primarily reflects:',
                'answer' => 'A. Justice',
                'explanation' => 'Justice concerns fairness and equitable treatment and distribution of healthcare resources.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Justice', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Autonomy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Confidentiality', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Paternalism', 'is_correct' => 0],
                ]
            ],

            // DENTAL MATERIALS (Q71–Q100)
            [
                'question_text' => 'Resistance of a material to deformation under an applied load is related to:',
                'answer' => 'A. Stiffness',
                'explanation' => 'Stiffness describes resistance to elastic deformation and is related to the material\'s modulus of elasticity.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Stiffness', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Solubility', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Color', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Opacity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The maximum stress a material can withstand before failure is related to its:',
                'answer' => 'A. Strength',
                'explanation' => 'Strength describes the ability of a material to resist failure under applied stress.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Strength', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Shade', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Solubility only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Thermal conductivity only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A material that returns to its original shape after removal of an applied force demonstrates:',
                'answer' => 'A. Elastic behavior',
                'explanation' => 'Elastic deformation is reversible when the applied stress is removed.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Elastic behavior', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Plastic deformation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fracture', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Creep only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Permanent deformation after removal of a force is called:',
                'answer' => 'B. Plastic deformation',
                'explanation' => 'Plastic deformation is permanent deformation that remains after the applied force is removed.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Elastic deformation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Plastic deformation', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Resilience', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Recovery', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Alginate is classified as:',
                'answer' => 'A. An irreversible hydrocolloid',
                'explanation' => 'Alginate is an irreversible hydrocolloid commonly used for preliminary impressions.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'An irreversible hydrocolloid', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'An elastomeric material', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A thermoplastic resin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A metal alloy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An alginate impression loses water to the environment. This process is called:',
                'answer' => 'A. Syneresis',
                'explanation' => 'Syneresis is the loss of liquid from a gel, which can cause shrinkage and dimensional changes.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Syneresis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Imbibition', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Polymerization', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Crystallization', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If an alginate impression absorbs water and expands, this process is called:',
                'answer' => 'B. Imbibition',
                'explanation' => 'Imbibition is the uptake of water by the hydrocolloid, potentially causing expansion.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Syneresis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Imbibition', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Creep', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Polymerization', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which is an elastomeric impression material?',
                'answer' => 'A. Addition silicone',
                'explanation' => 'Addition silicone, also called polyvinyl siloxane, is an elastomeric impression material.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Addition silicone', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Alginate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Impression compound', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Zinc oxide powder alone', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Impression compound is best classified as:',
                'answer' => 'A. A thermoplastic impression material',
                'explanation' => 'Impression compound softens when heated and hardens when cooled, making it thermoplastic.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A thermoplastic impression material', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'An irreversible hydrocolloid', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'An elastomer', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A resin cement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The setting of gypsum products involves:',
                'answer' => 'A. Conversion of calcium sulfate hemihydrate to calcium sulfate dihydrate',
                'explanation' => 'Gypsum powder, primarily calcium sulfate hemihydrate, reacts with water to form calcium sulfate dihydrate.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Conversion of calcium sulfate hemihydrate to calcium sulfate dihydrate', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Conversion of enamel to dentin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Polymerization of metal', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Oxidation of amalgam only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Increasing the water-to-powder ratio generally produces a gypsum cast with:',
                'answer' => 'A. Lower strength',
                'explanation' => 'Excess water creates more porosity after evaporation, generally reducing the strength and increasing setting time.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lower strength', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Higher strength', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'No change in properties', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased metal content', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Compared with ordinary model plaster, dental stone generally has:',
                'answer' => 'A. Higher strength and lower water requirement',
                'explanation' => 'Dental stone particles are denser and require less water, resulting in stronger casts than conventional plaster.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Higher strength and lower water requirement', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Lower strength and higher water requirement', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'No crystalline structure', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'No clinical application', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Dental amalgam is primarily composed of:',
                'answer' => 'A. An alloy combined with mercury',
                'explanation' => 'Dental amalgam is produced by mixing an alloy powder containing metals such as silver, tin and copper with mercury.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'An alloy combined with mercury', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Pure gold only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Acrylic resin only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Calcium sulfate only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The development of high-copper amalgam alloys primarily aimed to reduce or eliminate:',
                'answer' => 'A. The weak gamma-2 phase',
                'explanation' => 'High-copper amalgams reduce or eliminate the weak gamma-2 phase, improving corrosion resistance and mechanical properties.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The weak gamma-2 phase', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Enamel formation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pulp formation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dentin thickness', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A major inorganic component of composite resin is:',
                'answer' => 'A. Filler particles',
                'explanation' => 'Composite resins contain an organic resin matrix and inorganic filler particles, together with coupling agents.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Filler particles', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mercury', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Gypsum', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Alginate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A light-cured composite resin is polymerized primarily by:',
                'answer' => 'A. Exposure to an appropriate curing light',
                'explanation' => 'Light-cured composites contain photoinitiators that initiate polymerization when exposed to appropriate light.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Exposure to an appropriate curing light', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Addition of water only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cooling below room temperature', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mixing with gypsum', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The primary purpose of enamel etching with phosphoric acid is to:',
                'answer' => 'A. Create micromechanical retention',
                'explanation' => 'Acid etching modifies the enamel surface and creates microscopic irregularities that facilitate micromechanical bonding.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Create micromechanical retention', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Dissolve the entire enamel layer', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increase pulp size', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Remove the periodontal ligament', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why is moisture control important during adhesive restorative procedures?',
                'answer' => 'A. Contamination can compromise bonding',
                'explanation' => 'Saliva, blood and uncontrolled moisture can interfere with bonding and reduce restoration performance.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Contamination can compromise bonding', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Moisture always improves bonding regardless of material', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Saliva sterilizes the tooth', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Water increases composite strength automatically', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One traditional use of zinc phosphate cement is:',
                'answer' => 'A. Luting certain indirect restorations',
                'explanation' => 'Zinc phosphate cement has historically been used as a luting cement for indirect restorations.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Luting certain indirect restorations', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Taking alginate impressions', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Etching enamel', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Forming dental amalgam', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An important advantage of conventional glass ionomer cement is:',
                'answer' => 'A. Fluoride release and chemical adhesion to tooth structure',
                'explanation' => 'Glass ionomer cement chemically bonds to tooth structure and can release fluoride.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fluoride release and chemical adhesion to tooth structure', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Complete resistance to moisture immediately after placement', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'No acid-base reaction', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Metallic composition', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A glass ionomer cement is selected for a cervical restoration partly because it:',
                'answer' => 'A. Can chemically bond to tooth structure',
                'explanation' => 'Glass ionomers can chemically adhere to enamel and dentin and may be useful in selected cervical lesions.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Can chemically bond to tooth structure', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Requires mercury', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Is always stronger than metal', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cannot release fluoride', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Resin-modified glass ionomer differs from conventional glass ionomer because it:',
                'answer' => 'A. Contains a resin component and can undergo light-activated polymerization',
                'explanation' => 'Resin-modified glass ionomers incorporate resin components that provide an additional polymerization mechanism.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Contains a resin component and can undergo light-activated polymerization', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Contains no glass', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Contains only mercury', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cannot interact with tooth structure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A large difference in thermal expansion between a restorative material and tooth structure may contribute to:',
                'answer' => 'A. Marginal stress during temperature changes',
                'explanation' => 'Differences in coefficients of thermal expansion can produce repeated interfacial stresses during temperature changes.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Marginal stress during temperature changes', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increased enamel formation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pulp regeneration automatically', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Tooth eruption', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A luting cement with high solubility in oral fluids may:',
                'answer' => 'A. Degrade over time and compromise the restoration interface',
                'explanation' => 'Excessive solubility can lead to cement dissolution and loss of marginal integrity.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Degrade over time and compromise the restoration interface', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Become stronger indefinitely', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increase enamel thickness', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Prevent all secondary caries', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A biocompatible dental material should:',
                'answer' => 'A. Produce an acceptable biological response for its intended use',
                'explanation' => 'Biocompatibility refers to the ability of a material to perform appropriately while producing an acceptable biological response.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Produce an acceptable biological response for its intended use', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Always be completely inert under every circumstance', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Always contain metal', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Destroy oral tissues', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Polymerization shrinkage in resin composite can cause:',
                'answer' => 'A. Interfacial stress and marginal leakage',
                'explanation' => 'Polymerization contraction can create stress at the tooth-restoration interface and contribute to marginal defects.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Interfacial stress and marginal leakage', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increased tooth eruption', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Elimination of all bacteria', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased pulp volume', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Increasing filler loading in a composite can generally improve:',
                'answer' => 'A. Mechanical properties and reduce polymerization shrinkage',
                'explanation' => 'Higher filler content can improve strength and wear resistance and generally reduces volumetric shrinkage.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mechanical properties and reduce polymerization shrinkage', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Water content', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Solubility', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pulp inflammation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A clinician places a thick increment of light-cured composite and fails to cure the deeper portion adequately. Which principle explains this problem?',
                'answer' => 'A. Light penetration limits the depth of effective polymerization',
                'explanation' => 'Light intensity decreases with depth, so excessive increments can result in inadequate polymerization at deeper areas.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Light penetration limits the depth of effective polymerization', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Composite always polymerizes completely regardless of thickness', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Water causes complete curing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Filler particles eliminate the need for light', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An impression is contaminated with saliva and blood after removal from the patient\'s mouth. What is an important consideration before laboratory handling?',
                'answer' => 'A. Appropriate cleaning and disinfection according to the material and manufacturer\'s instructions',
                'explanation' => 'Dental impressions can carry microorganisms. Appropriate disinfection must be performed using a method compatible with the impression material.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Appropriate cleaning and disinfection according to the material and manufacturer\'s instructions', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Immediate placement in boiling water regardless of material', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'No disinfection is necessary', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Scrubbing aggressively with a metal instrument', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A dentist needs an impression material for a highly accurate fixed prosthodontic impression. Which material is generally preferred over alginate when high dimensional accuracy and elastic recovery are required?',
                'answer' => 'A. Addition silicone',
                'explanation' => 'Addition silicone provides excellent dimensional stability and elastic recovery and is widely used for definitive fixed prosthodontic impressions.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Addition silicone', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Impression compound', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Plaster alone', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Alginate only', 'is_correct' => 0],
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

        $this->command->info("Seeded {$order} questions with options for Dental Medicine Preclinical Sciences Set 2.");
    }
}

