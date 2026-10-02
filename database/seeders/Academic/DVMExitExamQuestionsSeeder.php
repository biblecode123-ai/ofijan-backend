<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DVMExitExamQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10050;
        $userId = DB::table('users')->value('id') ?? 1;

        if (!DB::table('exams')->where('id', $examId)->exists()) {
            $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id') ?? 1;
            $deptId = DB::table('departments')->where('topic_name', 'Veterinary Medicine')->whereNull('deleted_at')->value('id');
            if (! $deptId) {
                $deptId = DB::table('departments')->insertGetId([
                    'name' => 'Veterinary Medicine',
                    'college_id' => 1,
                    'exam_category_id' => $categoryId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            DB::table('exams')->insert([
                'id' => $examId,
                'exam_title' => 'Doctor of Veterinary Medicine (DVM) National Exit Examination',
                'category_id' => $categoryId,
                'department_id' => $deptId,
                'total_time' => 180,
                'passing_percentage' => 50,
                'is_active' => 1,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $existing = DB::table('exam_questions')->where('exam_id', $examId)->count();
        if ($existing > 0) {
            $this->command?->info("DVM Exit Exam questions already seeded ({$existing} questions). Skipping.");
            return;
        }

        $questions = [
            // SECTION I — BASIC VETERINARY SCIENCES & PATHOBIOLOGY (Q1-25)
            [
                'question_text' => 'A calf presents with severe diarrhea, dehydration, and anemia. Fecal examination reveals numerous oocysts consistent with Eimeria species. Which pathological mechanism most directly explains the clinical disease?',
                'answer' => 'A', 'explanation' => 'Eimeria species cause coccidiosis by intracellular multiplication that destroys intestinal epithelial cells, leading to diarrhea, dehydration, and anemia.',
                'bloom_level' => 'analyze', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Destruction of intestinal epithelial cells by intracellular multiplication', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Immune-mediated destruction of renal glomeruli', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mechanical obstruction of the small intestine', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hepatic failure caused by adult parasites', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dog has progressive abdominal distension, exercise intolerance, and a persistent cough. Blood examination reveals microfilariae. Which parasite is most strongly associated with this presentation?',
                'answer' => 'A', 'explanation' => 'Dirofilaria immitis (heartworm) causes microfilaremia, right-sided heart failure, coughing, exercise intolerance, and ascites in dogs.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dirofilaria immitis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Dipylidium caninum', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Toxocara canis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ancylostoma caninum', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which parasitic adaptation most contributes to the ability of gastrointestinal nematodes to survive within their hosts?',
                'answer' => 'B', 'explanation' => 'GI nematodes survive through specialized attachment mechanisms and immune-evasion strategies such as antigenic variation and immunosuppression.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Production of chlorophyll', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Development of specialized attachment and immune-evasion mechanisms', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Complete dependence on host red blood cells', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inability to reproduce within the host', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A sheep flock develops progressive weight loss, bottle jaw, and severe anemia. Which parasite should be prioritized in the differential diagnosis?',
                'answer' => 'A', 'explanation' => 'Haemonchus contortus is a blood-sucking abomasal nematode that causes anemia, bottle jaw (submandibular edema), and weight loss in small ruminants.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Haemonchus contortus', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Moniezia expansa', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fasciola hepatica', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Oesophagostomum spp.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which diagnostic method is most appropriate for detecting many gastrointestinal nematode infections in a herd-level investigation?',
                'answer' => 'A', 'explanation' => 'Fecal egg counts ( McMaster or similar techniques) are the standard herd-level screening method for GI nematode infections.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fecal egg count', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Electrocardiography', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Serum amylase', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bone marrow biopsy', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A bacterial pathogen is resistant to penicillin because it produces an enzyme that hydrolyzes the β-lactam ring. Which mechanism is responsible?',
                'answer' => 'B', 'explanation' => 'β-lactamase enzymes cleave the β-lactam ring of penicillins, rendering them inactive. This is the most common mechanism of penicillin resistance.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Alteration of bacterial ribosomes', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'β-lactamase production', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Inhibition of DNA replication', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased bacterial dependence on folate', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which bacterial structure is primarily responsible for the endotoxin activity of Gram-negative bacteria?',
                'answer' => 'B', 'explanation' => 'Lipid A is the toxic component of lipopolysaccharide (LPS/endotoxin) found in the outer membrane of Gram-negative bacteria.',
                'bloom_level' => 'remember', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Peptidoglycan', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Lipid A of lipopolysaccharide', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Capsule polysaccharide', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Flagellin', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A bacterial organism is isolated from a septic animal and found to produce spores that survive harsh environmental conditions. Which characteristic most increases environmental persistence?',
                'answer' => 'A', 'explanation' => 'Endospore formation (by Bacillus and Clostridium species) confers extreme resistance to heat, desiccation, chemicals, and radiation.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Endospore formation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Loss of cell wall', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Absence of nucleic acids', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inability to metabolize nutrients', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which laboratory finding most strongly supports an acute bacterial inflammatory response?',
                'answer' => 'A', 'explanation' => 'Neutrophilia with a left shift (increased immature band neutrophils) is the hallmark of acute bacterial infection.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Neutrophilia with a left shift', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Severe eosinopenia alone', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Isolated thrombocytosis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Persistent lymphopenia without other abnormalities', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A previously vaccinated animal is exposed to the same pathogen and develops a much faster and stronger antibody response. Which immunological mechanism explains this?',
                'answer' => 'B', 'explanation' => 'Immunological memory (memory B and T cells) from prior vaccination enables a faster, stronger secondary immune response upon re-exposure.',
                'bloom_level' => 'understand', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Innate immunity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Immunological memory', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Passive immunity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Complement deficiency', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which immunoglobulin is generally associated with mucosal immunity and secretions?',
                'answer' => 'A', 'explanation' => 'IgA is the predominant immunoglobulin in mucosal secretions (saliva, tears, milk, intestinal secretions) and provides local immune protection.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'IgA', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'IgE', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'IgD', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'IgM only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A neonatal calf receives adequate colostrum shortly after birth. The major protective benefit is:',
                'answer' => 'B', 'explanation' => 'Colostrum provides maternal immunoglobulins (mainly IgG) that give the neonate passive immune protection during the vulnerable period before its own immune system matures.',
                'bloom_level' => 'understand', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Development of permanent active immunity immediately', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Transfer of maternal immunoglobulins providing passive immunity', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Elimination of all environmental pathogens', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Suppression of the calf\'s immune system permanently', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which type of hypersensitivity involves IgE-mediated mast-cell degranulation?',
                'answer' => 'A', 'explanation' => 'Type I (immediate) hypersensitivity involves IgE binding to mast cells and basophils, triggering degranulation upon allergen cross-linking.',
                'bloom_level' => 'remember', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Type I', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Type II', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Type III', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Type IV', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dog with severe blood loss develops pale mucous membranes and tachycardia. Which laboratory finding would be expected after sufficient time has elapsed for regenerative response?',
                'answer' => 'A', 'explanation' => 'A regenerative response to blood loss anemia is characterized by an increased reticulocyte count as the bone marrow produces new red blood cells.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increased reticulocyte count', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Severe neutropenia only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Decreased erythropoietin production', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Macrocytic hypochromic anemia caused by iron overload', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which leukocyte is most commonly associated with acute bacterial inflammation?',
                'answer' => 'A', 'explanation' => 'Neutrophils are the first leukocytes to migrate to sites of acute bacterial infection, performing phagocytosis and pathogen killing.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Neutrophil', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Basophil', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Eosinophil', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Plasma cell', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A horse develops jaundice after prolonged anorexia. Which biochemical finding would be most useful in evaluating hepatobiliary dysfunction?',
                'answer' => 'A', 'explanation' => 'Bilirubin concentration and liver-associated enzymes (ALT, AST, GGT, ALP) are the primary laboratory indicators of hepatobiliary disease.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bilirubin concentration and liver-associated enzymes', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Serum sodium alone', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Creatine kinase alone', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hematocrit alone', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A cow develops severe diarrhea and dehydration. Which acid-base disturbance is most likely if substantial bicarbonate is lost through feces?',
                'answer' => 'A', 'explanation' => 'Loss of bicarbonate-rich intestinal secretions during diarrhea leads to metabolic acidosis due to decreased buffering capacity.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Metabolic acidosis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Respiratory alkalosis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Metabolic alkalosis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Respiratory acidosis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which finding is most consistent with dehydration?',
                'answer' => 'A', 'explanation' => 'Dehydration causes hemoconcentration, leading to increased packed cell volume (PCV) and total protein depending on the underlying cause.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increased packed cell volume and total protein, depending on the cause', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Persistent severe hypoproteinemia in every case', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Markedly decreased plasma osmolality in all cases', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased body water', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dog develops hemolytic anemia after exposure to an oxidizing toxin. Which erythrocyte abnormality may be observed?',
                'answer' => 'A', 'explanation' => 'Heinz bodies are formed by oxidative denaturation of hemoglobin and are a hallmark of oxidant-induced hemolytic anemia.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Heinz bodies', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Howell-Jolly bodies exclusively', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rouleaux only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Macrocytic megaloblasts', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which pathological process is characterized by accumulation of fluid within the pulmonary interstitium or alveoli?',
                'answer' => 'A', 'explanation' => 'Pulmonary edema is defined as abnormal accumulation of fluid in the pulmonary interstitium and/or alveolar spaces.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pulmonary edema', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Pulmonary fibrosis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Atelectasis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bronchiectasis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A tissue sample shows cells with enlarged nuclei, pleomorphism, abnormal mitotic figures, and invasion of surrounding tissues. These findings are most consistent with:',
                'answer' => 'A', 'explanation' => ' cellular atypia (nuclear enlargement, pleomorphism, abnormal mitoses) and tissue invasion are hallmark features of malignant neoplasia.',
                'bloom_level' => 'analyze', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Malignant neoplasia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Simple hyperplasia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Physiological hypertrophy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Acute edema', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which mechanism best explains fever during many infectious diseases?',
                'answer' => 'A', 'explanation' => 'Pyrogens (from pathogens or immune cells) stimulate cytokine release (IL-1, IL-6, TNF-α, PGE2) that raises the hypothalamic temperature set point.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cytokine-mediated elevation of the hypothalamic temperature set point', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Permanent destruction of the hypothalamus', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Complete cessation of metabolic activity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Direct cooling of the blood', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A cow has severe hypocalcemia around calving and becomes recumbent. Which physiological process is most directly impaired?',
                'answer' => 'A', 'explanation' => 'Calcium is essential for neuromuscular transmission. Hypocalcemia (milk fever) causes muscle weakness and recumbency due to impaired neuromuscular function.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Neuromuscular function', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Bile production only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hemoglobin synthesis only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Keratin formation only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which statement best describes apoptosis?',
                'answer' => 'A', 'explanation' => 'Apoptosis is programmed, regulated cell death that occurs without significant inflammation, in contrast to necrosis.',
                'bloom_level' => 'remember', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Programmed cell death that generally occurs without marked inflammation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Uncontrolled tissue destruction caused exclusively by bacteria', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Accumulation of extracellular fluid', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Irreversible increase in cell size', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A tissue biopsy shows chronic inflammatory infiltrates dominated by macrophages and lymphocytes with fibrosis. Which interpretation is most appropriate?',
                'answer' => 'A', 'explanation' => 'Chronic inflammation is characterized by mononuclear cell infiltrates (macrophages, lymphocytes) and tissue fibrosis.',
                'bloom_level' => 'analyze', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Chronic inflammation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hyperacute inflammation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Normal tissue repair without inflammation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Primary hemostasis', 'is_correct' => 0],
                ],
            ],
            // SECTION II — CLINICAL DIAGNOSIS, MEDICINE & THERAPEUTICS (Q26-55)
            [
                'question_text' => 'A cow presents with reduced milk production, fever, depression, and foul-smelling uterine discharge shortly after calving. Which diagnosis is most likely?',
                'answer' => 'A', 'explanation' => 'Acute puerperal metritis presents with fever, depression, reduced milk yield, and foul-smelling vaginal/uterine discharge within days of calving.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Acute puerperal metritis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Simple indigestion', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Traumatic reticuloperitonitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ketosis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dairy cow has decreased appetite, reduced milk yield, ketonemia, and no evidence of severe systemic infection shortly after calving. Which condition is most likely?',
                'answer' => 'A', 'explanation' => 'Ketosis (acetonemia) typically occurs in early lactation dairy cows and presents with decreased appetite, reduced milk yield, and ketonemia without severe systemic illness.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ketosis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Milk fever', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Grass tetany', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hypomagnesemia', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A cow becomes recumbent shortly after parturition with cold extremities, weakness, and decreased rumen motility. Which disorder should be suspected first?',
                'answer' => 'A', 'explanation' => 'Hypocalcemia (milk fever) is the most common cause of post-parturient recumbency with cold extremities, muscle weakness, and reduced GI motility.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hypocalcemia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hyperglycemia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hypernatremia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hyperkalemia', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A calf has severe watery diarrhea, sunken eyes, prolonged skin tent, and weak pulse. What is the most immediate therapeutic priority?',
                'answer' => 'A', 'explanation' => 'Fluid and electrolyte restoration is the most critical intervention in dehydrated calves with diarrhea to prevent cardiovascular collapse.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Restore fluid and electrolyte balance', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Administer corticosteroids only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Perform exploratory laparotomy immediately', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Restrict all water', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dog presents with repeated vomiting, abdominal pain, and a palpable intestinal obstruction. Which diagnostic approach is most appropriate?',
                'answer' => 'A', 'explanation' => 'Abdominal imaging (radiography/ultrasound) combined with thorough clinical examination is the standard approach for evaluating suspected intestinal obstruction.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Abdominal imaging combined with clinical examination', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Electrocardiography alone', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Skin scraping', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fecal flotation alone', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A horse develops acute abdominal pain, sweating, pawing, and repeated attempts to lie down. What is the most important initial clinical priority?',
                'answer' => 'A', 'explanation' => 'Rapid assessment of colic severity and identification of potential surgical emergencies is critical for optimal outcome in equine colic.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rapid assessment of severity and identification of possible surgical colic', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Delay examination until the horse becomes quiet', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Immediately administer oral antibiotics without diagnosis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Restrict all diagnostic procedures', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which finding in a horse with colic most strongly raises concern for intestinal strangulation?',
                'answer' => 'A', 'explanation' => 'Severe persistent pain with cardiovascular compromise (tachycardia, poor pulse quality, prolonged CRT) suggests intestinal strangulation requiring surgical intervention.',
                'bloom_level' => 'analyze', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Severe persistent pain with cardiovascular compromise', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mild transient discomfort that resolves spontaneously', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Normal heart rate throughout the episode', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Normal mucous membranes and strong peripheral pulses', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dog develops polyuria, polydipsia, weight loss, and persistent hyperglycemia. Which disease is most likely?',
                'answer' => 'A', 'explanation' => 'Diabetes mellitus classically presents with PU/PD, weight loss, and persistent hyperglycemia due to insulin deficiency or resistance.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Diabetes mellitus', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hypothyroidism', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Addison\'s disease', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hypercalcemia', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dog with chronic renal disease develops increased blood urea nitrogen and creatinine. These findings primarily indicate:',
                'answer' => 'A', 'explanation' => 'Elevated BUN and creatinine in chronic renal disease reflect reduced glomerular filtration rate and impaired renal waste excretion.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reduced renal filtration', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increased hepatic synthesis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increased pulmonary ventilation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Excessive intestinal absorption', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A cat has lower urinary tract signs and urinary obstruction. Which immediate complication poses the greatest short-term threat?',
                'answer' => 'A', 'explanation' => 'Urinary obstruction causes life-threatening hyperkalemia that can induce fatal cardiac arrhythmias and requires immediate relief.',
                'bloom_level' => 'analyze', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hyperkalemia and associated cardiac dysfunction', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hyperglycemia alone', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mild anemia', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased appetite', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which diagnostic principle is most appropriate when evaluating a patient with multiple possible causes of the same clinical sign?',
                'answer' => 'A', 'explanation' => 'Developing and prioritizing a differential diagnosis list is fundamental to systematic clinical reasoning and accurate diagnosis.',
                'bloom_level' => 'understand', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Develop and prioritize a differential diagnosis list', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Select the first diagnosis that comes to mind', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ignore history and physical examination', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Perform every available test without clinical reasoning', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dog has pale mucous membranes, tachycardia, weak pulses, and prolonged capillary refill time following trauma. Which condition should be prioritized?',
                'answer' => 'A', 'explanation' => 'Pale MM, tachycardia, weak pulses, and prolonged CRT following trauma are classic signs of hypovolemic shock requiring immediate fluid resuscitation.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hypovolemic shock', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Chronic dermatitis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hyperthyroidism', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Simple obesity', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which parameter is particularly useful for evaluating peripheral perfusion during shock?',
                'answer' => 'A', 'explanation' => 'Capillary refill time and pulse quality are direct clinical indicators of peripheral perfusion status during shock assessment.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Capillary refill time and pulse quality', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hair length', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ear shape', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Body color alone', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A cow suddenly develops severe respiratory distress after aspiration of rumen contents. Which condition is most likely?',
                'answer' => 'A', 'explanation' => 'Aspiration of rumen contents causes chemical and bacterial pneumonia, leading to acute severe respiratory distress.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Aspiration pneumonia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Chronic nephritis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Laminitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ketosis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A sheep has chronic coughing, weight loss, and increased respiratory effort. Which diagnostic strategy is most appropriate?',
                'answer' => 'A', 'explanation' => 'A systematic approach combining history, clinical examination, imaging, and laboratory testing is essential for diagnosing chronic respiratory disease in sheep.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Combine history, clinical examination, imaging and appropriate laboratory testing', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Diagnose solely from respiratory rate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Treat blindly without establishing a differential', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Examine only the skin', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A horse develops acute laminitis after severe gastrointestinal disease. Which pathophysiological process is most important?',
                'answer' => 'A', 'explanation' => 'Laminitis involves dysfunction of the lamellar tissues that suspend the distal phalanx within the hoof, causing severe pain and potential rotation/sinking.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dysfunction of the lamellar tissues supporting the distal phalanx', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Primary fracture of the femur', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rupture of the diaphragm', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Acute renal obstruction', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which analgesic principle is most appropriate in veterinary medicine?',
                'answer' => 'A', 'explanation' => 'Analgesic selection should be based on species, condition, pain severity, and the drug\'s safety profile for optimal pain management.',
                'bloom_level' => 'understand', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Select analgesia based on species, condition, pain severity, and safety profile', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Use the same dose in all species', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Avoid analgesia because pain is diagnostically useful', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Always use the strongest available drug regardless of diagnosis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A patient receives an antimicrobial for a confirmed bacterial infection. Which factor is most important when selecting the drug?',
                'answer' => 'A', 'explanation' => 'Rational antimicrobial selection considers pathogen susceptibility, infection site, drug pharmacokinetics, and patient-specific factors.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Susceptibility of the pathogen, site of infection, pharmacokinetics, and patient factors', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Drug color', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Tablet size only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Owner preference alone', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why is antimicrobial susceptibility testing particularly useful in difficult or resistant infections?',
                'answer' => 'A', 'explanation' => 'Susceptibility testing guides selection of an effective antimicrobial when empirical therapy may fail due to resistance patterns.',
                'bloom_level' => 'understand', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It helps guide selection of an effective antimicrobial', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'It guarantees recovery regardless of disease severity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It eliminates the need for clinical assessment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It identifies viral pathogens exclusively', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A drug has a narrow therapeutic index. What does this imply?',
                'answer' => 'A', 'explanation' => 'A narrow therapeutic index means the effective dose is close to the toxic dose, requiring careful dosing and monitoring.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Small differences between effective and toxic concentrations require careful dosing', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The drug is always completely safe', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The drug cannot produce adverse effects', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dose calculation is unnecessary', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A veterinarian administers an excessive dose of a drug and the animal develops toxicity. Which pharmacological concept best explains the event?',
                'answer' => 'A', 'explanation' => 'Dose-dependent (type A) toxicity occurs when drug concentration exceeds the safe therapeutic range due to excessive dosing.',
                'bloom_level' => 'understand', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dose-dependent toxicity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Passive immunity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Antigenic drift', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Herd immunity', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dog receiving corticosteroids for a prolonged period suddenly stops treatment. Why can abrupt withdrawal be dangerous?',
                'answer' => 'A', 'explanation' => 'Prolonged corticosteroid use suppresses the HPA axis. Abrupt withdrawal can cause adrenal crisis because endogenous cortisol production is inadequate.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Suppression of the hypothalamic-pituitary-adrenal axis may impair endogenous corticosteroid response', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Corticosteroids permanently increase red blood cells', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sudden withdrawal always causes bacterial infection', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It causes immediate antibody production', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A cow develops severe bloat with respiratory distress. What is the most appropriate immediate approach?',
                'answer' => 'A', 'explanation' => 'Immediate relief of ruminal gas accumulation (trocarization or orogastric intubation) is essential to prevent respiratory failure and death from bloat.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Relieve ruminal gas accumulation and address the underlying cause', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Delay intervention until the animal becomes recumbent', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Restrict oxygen', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Administer only oral vitamins', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dog is presented after ingesting an unknown toxin. Which action is most appropriate initially?',
                'answer' => 'A', 'explanation' => 'Initial management focuses on patient stabilization (ABCs), followed by toxin identification and appropriate decontamination (emesis, activated charcoal, etc.).',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Stabilize the patient while identifying the toxin and determining appropriate decontamination', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Induce vomiting in every poisoning case regardless of toxin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administer antibiotics automatically', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Wait for severe neurological signs', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which finding most strongly suggests dehydration rather than anemia in an acutely ill animal?',
                'answer' => 'A', 'explanation' => 'Reduced skin turgor (skin tent) and signs of poor perfusion (prolonged CRT, weak pulses) indicate dehydration, whereas pale MM alone suggests anemia.',
                'bloom_level' => 'analyze', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reduced skin elasticity with signs of poor perfusion', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Pale mucous membranes alone', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increased respiratory rate alone', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased body temperature alone', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A calf has fever, coughing, nasal discharge, and increased respiratory effort. Which combination is most appropriate for establishing a diagnosis?',
                'answer' => 'A', 'explanation' => 'A comprehensive diagnostic approach including history, physical exam, respiratory assessment, and targeted testing (culture, radiography) is needed for bovine respiratory disease.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'History, physical examination, respiratory assessment and targeted diagnostic testing', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hair examination only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fecal examination only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Urinalysis only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dog with heart disease develops coughing and pulmonary edema. Which therapeutic objective is most appropriate?',
                'answer' => 'A', 'explanation' => 'Treatment of congestive heart failure focuses on improving cardiac function (positive inotropes, vasodilators) and reducing fluid accumulation (diuretics).',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Improve cardiac function and reduce inappropriate fluid accumulation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increase pulmonary fluid', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increase sodium retention indiscriminately', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Prevent all physical activity permanently', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A horse with dehydration requires intravenous fluid therapy. Which factor must be considered when calculating fluid requirements?',
                'answer' => 'A', 'explanation' => 'Fluid therapy calculations must account for deficit correction, ongoing losses, maintenance needs, and cardiovascular status for safe and effective resuscitation.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Degree of dehydration, ongoing losses, maintenance requirements, and cardiovascular status', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Coat color only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Age only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Body length only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A veterinarian suspects a disease but the initial diagnostic test is negative despite strong clinical suspicion. What is the best approach?',
                'answer' => 'A', 'explanation' => 'When clinical suspicion is high but testing is negative, reassessing test sensitivity, disease stage, and considering repeat or alternative testing is essential.',
                'bloom_level' => 'evaluate', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reassess test performance, disease stage, differential diagnoses, and consider repeat or alternative testing', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Immediately rule out the disease in every circumstance', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ignore the clinical findings', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Treat the laboratory result as infallible', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which approach best represents rational veterinary therapeutics?',
                'answer' => 'A', 'explanation' => 'Evidence-based therapeutics integrates diagnosis, clinical evidence, risk-benefit analysis, and ongoing monitoring to optimize patient outcomes.',
                'bloom_level' => 'evaluate', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Treat the patient, not merely the laboratory result, while integrating diagnosis, evidence, risks, and monitoring', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Use multiple drugs automatically', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Select treatment solely by cost', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Continue treatment indefinitely without reassessment', 'is_correct' => 0],
                ],
            ],
            // SECTION III — SURGERY & THERIOGENOLOGY (Q56-75)
            [
                'question_text' => 'Before elective surgery, which assessment is most important for identifying anesthetic risk?',
                'answer' => 'A', 'explanation' => 'A complete history, physical examination, and pre-anesthetic evaluation (including bloodwork and cardiac assessment) are essential for identifying anesthetic risk factors.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Complete history, physical examination and appropriate pre-anesthetic evaluation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Coat color only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Body length only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Owner\'s preferred surgical time only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which physiological parameter is particularly important to monitor continuously during general anesthesia?',
                'answer' => 'A', 'explanation' => 'Continuous monitoring of cardiovascular (heart rate, blood pressure, ECG) and respiratory (SpO2, ETCO2, respiratory rate) function is critical during anesthesia.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cardiovascular and respiratory function', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hair growth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Appetite', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fecal color only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A dog has a deep contaminated wound several hours after trauma. Which principle should guide wound management?',
                'answer' => 'A', 'explanation' => 'Contaminated wound management requires assessment of tissue viability, contamination level, infection risk, and appropriate debridement before closure decisions.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assess tissue viability, contamination, infection risk and need for debridement', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Close every contaminated wound immediately', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Never clean the wound', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Apply a dressing without examination', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the primary purpose of surgical asepsis?',
                'answer' => 'A', 'explanation' => 'Surgical asepsis aims to prevent introduction and spread of pathogenic microorganisms into the surgical field to minimize surgical-site infections.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prevent introduction and spread of pathogenic microorganisms into the surgical field', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increase bleeding', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Delay healing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eliminate the need for anesthesia', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A surgical incision develops swelling, heat, pain, and purulent discharge several days after surgery. Which complication is most likely?',
                'answer' => 'A', 'explanation' => 'Swelling, heat, pain, and purulent discharge at a surgical site are cardinal signs of surgical-site infection (SSI).',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Surgical-site infection', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Normal scar formation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Immediate anesthetic recovery', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Primary bone healing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which factor most directly contributes to delayed wound healing?',
                'answer' => 'A', 'explanation' => 'Poor tissue perfusion (from hypotension, vascular disease, or local compression) impairs oxygen and nutrient delivery essential for wound healing.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Poor tissue perfusion', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Adequate oxygenation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Appropriate nutrition', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Proper surgical technique', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A cow develops severe abdominal distension and cannot pass feces. Surgical examination confirms intestinal obstruction. What is the principal surgical objective?',
                'answer' => 'A', 'explanation' => 'The primary goal is to relieve the obstruction while preserving intestinal viability through decompression, resection if needed, and restoration of bowel continuity.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Relieve the obstruction and restore intestinal viability', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increase intestinal pressure', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Delay treatment until necrosis is complete', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Restrict blood supply to the intestine', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A horse presents with severe colic and evidence of intestinal strangulation. Why is rapid surgical decision-making important?',
                'answer' => 'A', 'explanation' => 'Prolonged intestinal ischemia leads to irreversible necrosis, endotoxemia, and increased mortality. Rapid surgical intervention preserves intestinal viability.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prolonged ischemia can result in irreversible intestinal damage', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Intestinal tissue becomes stronger with prolonged ischemia', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Surgery is unnecessary in strangulating lesions', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pain automatically resolves after 24 hours', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which complication is particularly associated with inadequate postoperative pain management?',
                'answer' => 'A', 'explanation' => 'Inadequate pain control leads to delayed recovery, increased cortisol and catecholamine release, immunosuppression, and impaired wound healing.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Delayed recovery and increased physiological stress', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Improved wound healing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reduced stress hormones', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased appetite in every patient', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A veterinarian needs to select an anesthetic protocol for a compromised patient. Which principle is most appropriate?',
                'answer' => 'A', 'explanation' => 'Anesthetic protocols must be tailored to the species, surgical procedure, patient physiological status, and anticipated effects on organ systems.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tailor the protocol to species, procedure, patient status and anticipated physiological effects', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Use one protocol for all species', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Select the protocol based only on availability', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Avoid monitoring if the procedure is short', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A mare has difficulty delivering a fetus despite strong uterine contractions. Which condition should be considered?',
                'answer' => 'A', 'explanation' => 'Dystocia (difficult birth) occurs when the fetus cannot be delivered normally despite adequate uterine contractions, often due to fetal malpresentation or maternal factors.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dystocia', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Metritis only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mastitis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ketosis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which is the first priority when managing dystocia?',
                'answer' => 'A', 'explanation' => 'Initial assessment of both dam and fetus to determine the cause, fetal position, and severity of obstruction is essential before attempting any intervention.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assess the dam and fetus and determine the cause and severity of obstruction', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Immediately administer antibiotics without examination', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pull the fetus forcefully', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ignore fetal position', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A cow has retained fetal membranes after parturition. Which complication is the animal at increased risk of developing?',
                'answer' => 'A', 'explanation' => 'Retained fetal membranes provide a medium for bacterial growth, significantly increasing the risk of metritis, endometritis, and systemic illness.',
                'bloom_level' => 'understand', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Uterine infection and systemic illness', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Cataracts', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fracture of the femur', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Otitis externa', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which hormone is primarily responsible for maintaining pregnancy in many domestic species?',
                'answer' => 'A', 'explanation' => 'Progesterone, produced by the corpus luteum (and placenta in some species), is the primary hormone maintaining pregnancy by supporting endometrial function and preventing myometrial contractions.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Progesterone', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Insulin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Thyroxine', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Adrenaline', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which hormone is principally responsible for triggering ovulation in many mammals?',
                'answer' => 'A', 'explanation' => 'Luteinizing hormone (LH) surge triggers ovulation in most domestic species by inducing follicular rupture and luteinization.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Luteinizing hormone', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Insulin', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cortisol', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Aldosterone', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A reproductive examination reveals a uterus containing fluid and pus associated with hormonal dysfunction. Which condition is most consistent with this finding?',
                'answer' => 'A', 'explanation' => 'Pyometra is characterized by accumulation of pus in the uterus due to progesterone-mediated immunosuppression and bacterial infection.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pyometra', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Vaginitis only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Normal estrus', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ovarian inactivity only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A bull has poor reproductive performance despite normal libido. Which investigation is most directly relevant?',
                'answer' => 'A', 'explanation' => 'A breeding soundness examination (BSE) including semen evaluation (motility, morphology, concentration) is the standard assessment for subfertile bulls.',
                'bloom_level' => 'apply', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Breeding soundness examination including semen evaluation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Fecal flotation only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dental examination only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Skin biopsy only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A semen sample contains a high proportion of morphologically abnormal spermatozoa. What is the likely consequence?',
                'answer' => 'A', 'explanation' => 'High proportions of morphologically abnormal spermatozoa (defects in head, midpiece, or tail) significantly reduce fertility and conception rates.',
                'bloom_level' => 'understand', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reduced fertility', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Guaranteed pregnancy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increased ovulation rate', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increased maternal immunity', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A bitch has prolonged gestation, abdominal straining, and fetal distress. What should guide the decision between medical and surgical intervention?',
                'answer' => 'A', 'explanation' => 'The decision between medical (oxytocin, calcium) and surgical (cesarean section) management depends on maternal condition, fetal viability, cause of dystocia, and response to medical therapy.',
                'bloom_level' => 'evaluate', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Maternal condition, fetal viability, cause of dystocia and response to appropriate medical management', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Coat color', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Owner preference alone', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Time of day only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which statement best describes the role of reproductive management in livestock production?',
                'answer' => 'A', 'explanation' => 'Effective reproductive management optimizing fertility, pregnancy maintenance, parturition, and neonatal care directly improves herd productivity and economic returns.',
                'bloom_level' => 'understand', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Optimizing fertility, pregnancy, parturition and neonatal survival improves herd productivity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Reproduction has no relationship to production efficiency', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Only male fertility matters', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Reproductive diseases never affect herd economics', 'is_correct' => 0],
                ],
            ],
            // SECTION IV — EPIDEMIOLOGY, PUBLIC HEALTH & PREVENTIVE MEDICINE (Q76-90)
            [
                'question_text' => 'A disease suddenly increases among animals in several neighboring farms. What epidemiological concept describes the occurrence of disease above the expected level?',
                'answer' => 'A', 'explanation' => 'An outbreak is defined as the occurrence of disease cases in excess of what would normally be expected in a defined community, area, or season.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Outbreak', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Endemic stability', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sporadic absence', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Normal mortality', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which measure describes the proportion of a population that has a disease at a particular point or period?',
                'answer' => 'A', 'explanation' => 'Prevalence measures the total number of existing cases (both new and pre-existing) in a population at a specific time point or period.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prevalence', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Incidence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Case fatality rate', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Relative risk only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which measure describes the occurrence of new cases in a population at risk over a specified period?',
                'answer' => 'A', 'explanation' => 'Incidence measures the rate of new disease cases developing in a population at risk during a defined time period.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Incidence', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Prevalence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Specificity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sensitivity', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During an outbreak investigation, cases are mapped according to location and time. What is the principal purpose?',
                'answer' => 'A', 'explanation' => 'Spatial and temporal mapping of cases helps identify patterns (clusters, gradients, temporal trends) that may reveal sources, transmission routes, and risk factors.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Identify spatial and temporal patterns that may help determine sources and transmission', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Determine animal breed only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Replace laboratory diagnosis completely', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Estimate feed consumption', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A disease spreads from animals to people. Which term best describes such a disease?',
                'answer' => 'A', 'explanation' => 'A zoonosis is any disease or infection that is naturally transmissible from vertebrate animals to humans.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Zoonosis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Nosocomial disease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Genetic disease', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Nutritional disease', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A veterinarian identifies a zoonotic disease in livestock. What is the most appropriate public-health response?',
                'answer' => 'A', 'explanation' => 'Effective zoonosis management requires coordinated One Health response involving animal health, human health, and surveillance authorities.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Coordinate appropriate animal-health, human-health and surveillance measures', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Treat only the individual animal and ignore human exposure', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hide the occurrence from authorities', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stop all surveillance', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which measure is most effective for reducing contamination of meat during slaughter?',
                'answer' => 'A', 'explanation' => 'Proper hygiene and hygienic slaughter procedures (clean facilities, trained personnel, HACCP principles) are the most effective measures for preventing meat contamination.',
                'bloom_level' => 'understand', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Proper hygiene and hygienic slaughter procedures', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increasing slaughter speed regardless of hygiene', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reusing contaminated equipment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Allowing intestinal contents to contact carcasses', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A carcass inspection reveals lesions suggesting a potentially important zoonotic infection. What should the veterinarian do?',
                'answer' => 'A', 'explanation' => 'Finding zoonotic lesions during carcass inspection requires following established meat-inspection and public-health protocols to protect consumers.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Follow applicable meat-inspection and public-health procedures', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Approve the carcass automatically', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ignore the findings', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sell the affected tissue without restriction', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which principle is central to preventive veterinary medicine?',
                'answer' => 'A', 'explanation' => 'Preventive veterinary medicine focuses on preventing disease occurrence or reducing its impact through vaccination, biosecurity, nutrition, and population-level interventions.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prevent disease occurrence or reduce its impact through population-level interventions', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Treat only advanced disease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Avoid vaccination', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eliminate surveillance', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A livestock population is vaccinated to reduce disease transmission. Which concept explains protection of susceptible animals when enough of the population is immune?',
                'answer' => 'A', 'explanation' => 'Herd immunity occurs when a sufficient proportion of a population is immune (through vaccination or natural infection), reducing transmission and protecting susceptible individuals.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Herd immunity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Antimicrobial resistance', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Incubation period', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Case fatality', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A diagnostic test identifies most truly infected animals but occasionally produces false negatives. Which characteristic is most relevant?',
                'answer' => 'A', 'explanation' => 'Sensitivity measures the proportion of truly diseased animals correctly identified by a test. High sensitivity means few false negatives.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sensitivity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Specificity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Positive predictive value only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Precision of weighing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A highly specific diagnostic test is particularly useful when the veterinarian wants to:',
                'answer' => 'A', 'explanation' => 'High specificity means few false-positive results, making the test useful for confirming disease when a positive result is obtained.',
                'bloom_level' => 'understand', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Minimize false-positive results', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Maximize false-positive results', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Eliminate all false negatives', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increase disease prevalence', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During an outbreak, the veterinarian establishes movement restrictions on affected farms. What is the primary epidemiological objective?',
                'answer' => 'A', 'explanation' => 'Movement restrictions reduce opportunities for pathogen transmission between farms, helping to contain the outbreak and prevent spread to susceptible populations.',
                'bloom_level' => 'understand', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reduce opportunities for pathogen transmission', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increase animal movement', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increase contact between herds', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eliminate the need for diagnosis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which factor can substantially influence the interpretation of disease prevalence between populations?',
                'answer' => 'A', 'explanation' => 'Population characteristics (age, breed, management) and diagnostic case definition significantly affect prevalence estimates and comparisons between populations.',
                'bloom_level' => 'analyze', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Population characteristics and diagnostic case definition', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Animal coat color only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Farm gate design only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Weather on the day of examination only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A veterinarian working with pastoral communities wants to improve disease prevention. Which approach is most appropriate?',
                'answer' => 'A', 'explanation' => 'Effective extension combines veterinary expertise with culturally appropriate communication, community participation, and practical disease-control strategies tailored to local production systems.',
                'bloom_level' => 'evaluate', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Combine veterinary knowledge with locally appropriate communication, participation and practical disease-control strategies', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Ignore local knowledge', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Use only written materials in an unfamiliar language', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Implement interventions without community engagement', 'is_correct' => 0],
                ],
            ],
            // SECTION V — ANIMAL WELFARE, ETHICS & HUMANITIES (Q91-96)
            [
                'question_text' => 'A veterinarian is asked to perform a painful procedure on an animal. Which ethical principle should guide the decision?',
                'answer' => 'A', 'explanation' => 'Veterinary ethics requires minimizing unnecessary pain and suffering while achieving legitimate veterinary objectives, guided by the principle of beneficence.',
                'bloom_level' => 'evaluate', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Minimize unnecessary pain and suffering while achieving a legitimate veterinary objective', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Pain is irrelevant in veterinary medicine', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Perform the procedure without analgesia whenever possible', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Welfare considerations apply only to companion animals', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which situation represents a major animal-welfare concern?',
                'answer' => 'A', 'explanation' => 'Prolonged untreated pain without appropriate veterinary intervention constitutes a significant welfare failure and is ethically unacceptable.',
                'bloom_level' => 'evaluate', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prolonged untreated pain without appropriate veterinary intervention', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Appropriate nutrition and shelter', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Timely treatment of disease', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Proper handling during examination', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A veterinarian discovers that a treatment plan is likely to cause significant suffering with little therapeutic benefit. What is the most ethically appropriate response?',
                'answer' => 'A', 'explanation' => 'Ethical veterinary practice requires reconsidering treatments that cause disproportionate suffering relative to benefit, and discussing welfare-appropriate alternatives with the client.',
                'bloom_level' => 'evaluate', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reconsider the treatment and discuss welfare-appropriate alternatives', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Continue automatically', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ignore the animal\'s condition', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hide the risks from the owner', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A veterinarian has a professional disagreement with an owner concerning treatment. What is the best professional approach?',
                'answer' => 'A', 'explanation' => 'Clear, respectful communication about diagnosis, treatment options, risks, and welfare implications is the professional standard for managing client disagreements.',
                'bloom_level' => 'evaluate', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Explain the diagnosis, treatment options, risks and welfare implications clearly and respectfully', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Threaten the owner', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Withhold all information', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Make decisions solely according to personal preference', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Veterinary jurisprudence primarily concerns:',
                'answer' => 'A', 'explanation' => 'Veterinary jurisprudence deals with the legal and regulatory framework governing veterinary practice, including professional liability, licensing, and animal welfare legislation.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Legal and regulatory responsibilities associated with veterinary practice', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Animal nutrition alone', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Laboratory staining techniques', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Surgical anatomy only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An animal-health extension program is introduced in a pastoral community. Which factor is most likely to improve adoption?',
                'answer' => 'A', 'explanation' => 'Successful adoption of veterinary interventions in pastoral communities requires culturally appropriate communication and active participation of livestock owners in program design and implementation.',
                'bloom_level' => 'evaluate', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Culturally appropriate communication and participation of livestock owners', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Excluding livestock owners from decisions', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Providing information unrelated to local production systems', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Avoiding follow-up', 'is_correct' => 0],
                ],
            ],
            // SECTION VI — RESEARCH METHODS & ANALYTICS (Q97-100)
            [
                'question_text' => 'A researcher wants to estimate the prevalence of a disease in a livestock population at a particular point in time. Which study design is most appropriate?',
                'answer' => 'A', 'explanation' => 'Cross-sectional studies measure both disease prevalence and exposure variables at a single point in time, making them ideal for prevalence estimation.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cross-sectional study', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Randomized clinical trial only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Case report', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Laboratory experiment only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A study compares animals exposed to a suspected risk factor with animals not exposed and follows them over time to determine disease occurrence. Which design is this?',
                'answer' => 'A', 'explanation' => 'A cohort study follows exposed and unexposed groups forward in time to compare disease incidence, establishing temporal relationships between risk factors and outcomes.',
                'bloom_level' => 'apply', 'difficulty' => 'medium',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cohort study', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Cross-sectional study', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Case report', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ecological description only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A researcher obtains a p-value below the predetermined significance level. What is the most appropriate interpretation?',
                'answer' => 'A', 'explanation' => 'A p-value below the significance level indicates statistical evidence against the null hypothesis under the specified test assumptions, but does not prove the alternative hypothesis is true.',
                'bloom_level' => 'evaluate', 'difficulty' => 'hard',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The observed data provide statistical evidence against the null hypothesis under the specified test assumptions', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The alternative hypothesis is automatically proven true', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The study is clinically important regardless of effect size', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The result proves there is no bias', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A veterinarian evaluates whether a new diagnostic test correctly identifies animals with a disease. Which pair of measures is particularly important?',
                'answer' => 'A', 'explanation' => 'Sensitivity (true positive rate) and specificity (true negative rate) are the fundamental measures for evaluating diagnostic test performance.',
                'bloom_level' => 'remember', 'difficulty' => 'easy',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sensitivity and specificity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mean and median only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Standard deviation and variance only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Incidence and prevalence only', 'is_correct' => 0],
                ],
            ],
        ];

        $userId = DB::table('users')->value('id') ?? 1;
        $created = 0;
        foreach ($questions as $i => $q) {
            $order = $i + 1;
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'bloom_level' => $q['bloom_level'] ?? 'apply',
                'difficulty' => $q['difficulty'] ?? 'medium',
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (isset($q['options'])) {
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
            }

            $created++;
        }

        $this->command?->info("DVM Exit Exam: Created {$created} questions with options and explanations.");
    }
}

