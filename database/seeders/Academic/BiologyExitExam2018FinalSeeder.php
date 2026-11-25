<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiologyExitExam2018FinalSeeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'Biology')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Biology%')->value('id')
            ?? 20;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'BIO-2018-EX';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'Biology Exit Exam 2018',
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

        $examTitle = 'Biology Exit Exam 2018 — Final Cleaned';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10068, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'Biology National Exit Examination 2018 — Final Cleaned Question Set covering Cell Biology, Molecular Genetics, Plant & Animal Physiology, Entomology, Ecology, Microbiology, Parasitology, Immunology, and Biotechnology.',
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
            [
                'question_text' => 'Which of the following structures in arthropods contributed to the success of insects on earth?',
                'answer' => 'D',
                'explanation' => 'Arthropods (including insects) have segmented bodies and jointed appendages that allow specialization of body regions and efficient, versatile movement — a major factor in their evolutionary success. Insects use a tracheal system (not air through body fluids), they have an exoskeleton (not an endoskeleton), and metamorphosis typically reduces intraspecific competition by separating life-stage niches.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Air passes to cells through body fluid as in other higher animals', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A versatile endoskeleton that allows flexibility and mobility', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Metamorphosis in insects causes high intraspecific competition', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Segmentation and appendages provide for more efficient locomotion', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'If photosynthesis does NOT take place, what would happen to cells?',
                'answer' => 'A',
                'explanation' => 'Photosynthesis produces glucose and oxygen needed for cellular respiration. Without photosynthesis, glucose stores would eventually be depleted, and cellular respiration would stop for lack of substrate. Cells would not die immediately, but would eventually die.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cellular respiration will no longer continue after some time', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'There will be large accumulation of energy', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Chloroplasts will disappear', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cells become immediately die', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Among the following biomolecules, which one is a polymer?',
                'answer' => 'C',
                'explanation' => 'Nucleic acids (DNA and RNA) are polymers made of nucleotide monomers. Nucleotides, monosaccharides, and amino acids are monomers (or building blocks), not polymers.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Nucleotides', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Monosaccharides', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Nucleic acids', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Amino acids', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During a scientific report, under which section would you give credit to individuals who helped you during research?',
                'answer' => 'A',
                'explanation' => 'The Acknowledgement section is specifically for thanking individuals, institutions, or organizations that assisted with the research but are not listed as authors.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Acknowledgement', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Statement of the problem', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Literature review', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Background', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is a common and legitimate practice during germination to break seed dormancy?',
                'answer' => 'B',
                'explanation' => 'Soaking seeds in water (imbibition) is a standard practice to break seed dormancy by allowing water to enter through the micropyle, softening the seed coat and activating enzymes for germination.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Exposing seed to high temperature to break dormancy', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Soaking seeds in water for a day to allow water to enter into seed through micropyle to break dormancy', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Putting seeds in salt water for some days', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Placing water soaked seeds in refrigerator at freezing point to initiate germination', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Order Isoptera are characterized by:',
                'answer' => 'A',
                'explanation' => 'Isoptera (termites) are characterized by having two pairs of wings of equal size (hence "Isoptera" = equal wings). They have a broad waist (unlike ants), do not have different leg sizes, and do not live inside water.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Having similar wings size', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Having similar thorax and abdomen size', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Having different leg size', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Living inside water', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following organisms have prokaryotic cells?',
                'answer' => 'D',
                'explanation' => 'Bacteria are prokaryotes — they lack a membrane-bound nucleus and membrane-bound organelles. Fungi, mammals, and birds are all eukaryotes.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fungi', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Mammals', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Birds', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Bacteria', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT related to ecological principles?',
                'answer' => 'D',
                'explanation' => 'Ecology is the study of interactions between organisms and their environment. The statement that organisms are independent of each other and their surroundings contradicts fundamental ecological principles. Options A, B, and C are all core ecological principles.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Organisms interact with their environment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Environmental factors influence the distribution of organisms in space and time', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Energy flows unidirectionally through trophic levels', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Organisms are independent of each other and their surroundings', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Identify the false statement about ecosystem functionality and dynamicity.',
                'answer' => 'C',
                'explanation' => 'This is false because not all biotic components always survive environmental changes — many species go extinct or are extirpated when changes exceed their tolerance limits. Ecosystems are dynamic, affected by natural and anthropogenic activities, and energy/matter flow between them.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ecosystems are not permanent entities, rather show shifting pattern on the landscape', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ecosystems are usually affected by natural and anthropogenic activities', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Biotic components are adapted to the environmental changes and always survive', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Energy and matter are continuously enter and exchange between ecosystems', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'How does the transmission of Ascaris take place?',
                'answer' => 'A',
                'explanation' => 'Ascaris lumbricoides is transmitted through ingestion of embryonated eggs in contaminated food or water. Person-to-person contact, mosquito bites, and skin penetration are not routes for Ascaris.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ingestion of contaminated food or water with parasite eggs or cysts', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Person-to-person contact or sexual activity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Transmission through mosquito bite', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Larvae penetrate the skin, often from contaminated soil or water', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following insects can be trapped using a sweep net?',
                'answer' => 'B',
                'explanation' => 'Sweep nets are used to catch flying and foliage-dwelling insects like butterflies, grasshoppers, and beetles. Termites and ants are generally collected from nests or the ground; mosquitoes are usually sampled with light traps, aspirators, or CO2 traps.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Termites', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Butterflies', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Ants', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mosquitoes', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is true about skeletal muscles?',
                'answer' => 'D',
                'explanation' => 'Skeletal muscle fibers are long, multinucleated, striated cells under conscious (voluntary) control. The other options describe smooth (A and C) or cardiac (B) muscle characteristics.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The muscle has non-striated, uni-nucleated cells', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is packed with branching chains of cells', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is situated in the walls of hollow visceral organs and blood vessels', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It operates under voluntary control', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'In which group of algae can you find all multicellular organisms?',
                'answer' => 'D',
                'explanation' => 'Brown algae (Phaeophyta) include many large multicellular seaweeds (e.g., kelps). While Rhodophyta (red algae) also contain many multicellular species, Phaeophyta are primarily multicellular. Cyanophyta are prokaryotic and mostly unicellular or filamentous; Bacillariophyta (diatoms) are unicellular or form simple colonies.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Rhodophyta — red algae', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cyanophyta — blue green algae', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Bacillariophyta — Diatoms', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Phaeophyta — brown algae', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'How are mutations important?',
                'answer' => 'D',
                'explanation' => 'Mutations are the source of genetic variation — creating new alleles that natural selection and other evolutionary forces can act on. Some homeotic mutations are lethal but many are not; mutations generally increase genetic variation; mutations can increase reproductive success in some contexts (e.g., antibiotic resistance).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Mutations in homeotic genes are always lethal and have a minimal effect on evolution of animals', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Mutations reduce genetic diversity of a population by reducing its allele frequency', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Mutations reduce reproductive success of organisms such as antibiotic resistant bacteria', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mutations produce new alleles or variant genes in a population that contribute for evolution', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following is NOT a protozoan disease?',
                'answer' => 'A',
                'explanation' => 'Ascariasis is caused by the parasitic roundworm Ascaris (a helminth), not a protozoan. Giardiasis (Giardia), Amebiasis (Entamoeba), and Malaria (Plasmodium) are protozoan diseases.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ascariasis', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Giardiasis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Amebiasis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Malaria', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During membrane transport, which molecules act as membrane pores?',
                'answer' => 'A',
                'explanation' => 'Channel proteins form aqueous pores across the membrane that allow specific ions or small molecules to diffuse down their concentration or electrochemical gradients. Carrier proteins bind and transport molecules with conformational changes. "Gradient proteins" is not a standard term. Pump proteins use energy to move substances against gradients.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Channel proteins', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Carrier proteins', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Gradient proteins', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Pump proteins', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In which of the following metabolisms are fatty acids broken down into Acetyl-CoA units, entering the Krebs cycle?',
                'answer' => 'B',
                'explanation' => 'Fatty acids are broken down via beta-oxidation into Acetyl-CoA units, which then enter the Krebs cycle. This is part of lipid metabolism.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Nucleic acids metabolism', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Lipid metabolism', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Carbohydrate metabolism', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Protein metabolism', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Among the factors, which one affects host-parasite relationship by altering the medium or environment for reproduction of microorganisms?',
                'answer' => 'D',
                'explanation' => 'pH alters the environmental conditions (medium) for microorganisms, affecting their survival, growth, and reproduction. Host immunity, pathogen virulence, and host age influence host-parasite interactions through biological or physiological mechanisms rather than directly changing the external medium.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Immunity of the host', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Virulence of the microorganism', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Age of the host', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'pH', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'After plant specimens are collected from the field, what are the herbarium techniques used to keep specimens for future reference?',
                'answer' => 'B',
                'explanation' => 'Standard herbarium techniques involve pressing and drying plant specimens, properly labeling them with collection data, and mounting (gluing or sewing) them onto herbarium sheets for long-term preservation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Herbarium does not have any procedural techniques or steps', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Drying, labeling and gluing', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Drying, grinding leaves and labeling', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Keeping fresh leaves and covering with clean cloth', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Identify the false statement about community characters.',
                'answer' => 'B',
                'explanation' => 'A biological community specifically refers to the interacting populations of different species (biotic components). Non-biological (abiotic) components belong to the ecosystem concept. The other statements are true for communities.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The flow of energy and materials is determined by different trophic structures', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It contains both biological and non-biological components', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'It has diversified species in different growth form/stage/ and structures', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Some species might be dominant in the area', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If cells are starved and demanding high energy, what events possibly would take place soon?',
                'answer' => 'D',
                'explanation' => 'When cells are starved and need rapid ATP, they increase glycolysis — the pathway that converts glucose to pyruvate — to produce ATP quickly. Mitochondria will still function; photosynthesis is unrelated in most animal cells; cellular respiration would not stop but increase.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Mitochondria will not function', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Photosynthesis will stop soon', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cellular respiration will stop soon', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Glucose is directly converted into pyruvate', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The phenotypic gene expression may be affected by the following factors except:',
                'answer' => 'B',
                'explanation' => 'Phenotypic gene expression is influenced by environmental factors such as light intensity, stress, and temperature. Reproductive rate is a demographic/fitness parameter and does not directly affect how genes are expressed in an individual.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Light intensity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The reproductive rate', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Stress', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Temperature', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is an environmental factor that determines host-parasite relationship?',
                'answer' => 'D',
                'explanation' => 'These are abiotic environmental factors that directly affect parasite survival, reproduction, transmission, and thus the host-parasite relationship. The other options list host-related or pathogen-related biological factors.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Age, behavior, immunity, nutrition, genetic makeup', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Immunity, virulence, lifecycle', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Virulence, lifecycle, microbial density', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'pH, temperature, resource availability', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'If you are conducting ecological studies and measuring the northing, easting and altitude, the type of data collection techniques or tools are:',
                'answer' => 'B',
                'explanation' => 'Recording northing, easting, and altitude are geographic coordinates and elevation data — collected and managed using GIS (Geographic Information Systems) tools and GPS devices.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Plot methods', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'GIS based', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Quadrate methods', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Transect methods', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which branch of biotechnology mainly focuses on biofuel, food and beverage production?',
                'answer' => 'D',
                'explanation' => 'Industrial biotechnology (also called white biotechnology) applies biological systems and organisms for large-scale industrial processes such as biofuel production, food and beverage fermentation, enzymes for manufacturing, and bioprocessing.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Agricultural biotechnology', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Medical biotechnology', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Environmental biotechnology', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Industrial biotechnology', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'In which Ethiopian Rift Valley Lakes is Lates niloticus (Nile perch) found?',
                'answer' => 'B',
                'explanation' => 'Lates niloticus (Nile perch) is present in several Ethiopian Rift Valley lakes, notably Lake Abaya and Lake Chamo.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Lake Abijata and Lake Shalla', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Lake Abaya and Lake Chamo', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Lake Hawassa and Lake Tana', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Lake Zeway and Lake Langano', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If you are going to prepare a microbial culture, which of the following orders would you follow?',
                'answer' => 'A',
                'explanation' => 'First choose the appropriate culture media, then inoculate the sample onto/into the medium, incubate under suitable conditions to allow growth, and finally isolate pure colonies.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Media Selection, Inoculation, Incubation, Isolation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Incubation, Isolation, Inoculation, Media Selection', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Inoculation, Incubation, Isolation, Media Selection', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Isolation, Incubation, Inoculation, Media Selection', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In which area are less diversity and distribution of commercially important fishes found?',
                'answer' => 'A',
                'explanation' => 'The Awash River basin has relatively lower diversity and distribution of commercially important fish compared with larger, more diverse systems like the Blue Nile & Tekeze, Lake Tana/Baro/Omo-Gibe, or the Southern Rift Valley lakes.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Awash River', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Blue Nile & Tekeze Rivers', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Lake Tana, Baro & Omo-Gibe', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Southern Rift Valley Lakes (Abaya & Chamo)', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Environmental stewardship promotes various conservation activities including one of the following:',
                'answer' => 'C',
                'explanation' => 'Environmental stewardship promotes sustainable use and protection of natural resources — this includes preventing pollution, conserving habitats, and maintaining ecosystem health.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ensuring unrestricted access of water for industries around water resources', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Restricting aquatic resource from any form of use', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Protecting aquatic resources from pollution and loss', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Improving income of fishermen at the cost of aquatic resources', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During laboratory activity works, if your microscope is broken, what would you do?',
                'answer' => 'A',
                'explanation' => 'You should inform the instructor or lab supervisor immediately so they can ensure safety, arrange repair or replacement, and document the incident.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Report to the instructor', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Keep silent and never report the lab activities', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Collect the broken materials and hide them', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Try to maintain them soon', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Consider observing cells in a stained sample using a light microscope. Which of the following activities should be done first?',
                'answer' => 'B',
                'explanation' => 'Before handling slides or changing knobs/objectives, you should set the microscope on a stable surface and connect power. After that you place the slide, start with the lowest-power objective, and then use the stage knobs to focus.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Place a slide on the stage of a microscope', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Set the microscope on a table and plug the power cord to a power outlet', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Move and adjust the stage using adjusting knob', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Select a highest magnification objective lens', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the probability of getting the genotype aabb offspring from a dihybrid cross between two parent plants with the genotypes of AaBb and AaBb?',
                'answer' => 'C',
                'explanation' => 'For each gene locus, two Aa parents produce aa with probability 1/4; similarly bb from Bb × Bb is 1/4. For independent genes, multiply: (1/4) × (1/4) = 1/16.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1/8', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '1/4', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '1/16', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '1/2', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What are environmental factors mainly affecting microbial growth?',
                'answer' => 'D',
                'explanation' => 'Nutrients are a key environmental factor affecting microbial growth. Secondary metabolites are products of growth, rainfall is a broader climatic factor, and infectious diseases are outcomes, not direct growth factors.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Secondary metabolites', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Rainfall', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Infectious diseases', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Nutrients', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following is an advantage of genetic mutation?',
                'answer' => 'C',
                'explanation' => 'Mutations introduce genetic variation (new alleles) that natural selection and other evolutionary forces can act on, enabling evolution.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Change in chromosome number', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Incorporate different amino acids into the proteins', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Allow organisms to evolve', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Change in chromosome structure', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statistical tests is best for comparison of means of three independent samples collected from different populations?',
                'answer' => 'A',
                'explanation' => 'ANOVA (Analysis of Variance) is used to compare the means of three or more independent groups. Student\'s t-test compares two groups; correlation assesses association; chi-square tests categorical data.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Analysis of variance', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => "Student's t-test", 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Correlation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Chi-square test', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When you are using insect collecting tools like sweep nets, what procedures should be followed?',
                'answer' => 'D',
                'explanation' => 'Proper handling of insect parts and bodies is essential to avoid damage and ensure accurate identification. Sweep net hole size should be small enough to retain insects, not large enough to let them escape.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Collecting using hand is more easier than using sweep nets', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The sweep nets hole size must be enough to escape insects', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Insect skeletons should be digested very well', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Insect parts and bodies must be properly handled', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Suppose a pandemic disease occurred and stayed for a long period of time. As a biotechnologist scholar, what would you do?',
                'answer' => 'C',
                'explanation' => 'As a biotechnologist, an appropriate response during a prolonged pandemic is to apply biotechnology tools — such as using microorganisms to develop vaccines, produce diagnostic reagents, and create therapeutic biologics.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Inform community to be exposed and resist the disease', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Recommend the community to stay at home', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Use microorganisms to develop vaccine', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Biotechnologists are free of such issues', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is true about glycolysis?',
                'answer' => 'A',
                'explanation' => 'Glycolysis breaks one 6-carbon glucose into two 3-carbon pyruvate molecules. Glycolysis is catabolic and enzyme-catalyzed; it occurs in the cytoplasm; it produces 2 NADH and a net gain of 2 ATP (not 4).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'During glycolysis, a single glucose is split into two three-carbon sugars', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'It is anabolic reaction and the reaction is not catalyzed by enzymes', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Glycolysis takes place in the mitochondria of cells', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It produces 2 NAD+ and net 4ATP', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is NOT the role of adaptive immunity?',
                'answer' => 'B',
                'explanation' => 'Adaptive immunity is specific and slower to activate on first exposure. The innate immune system (not adaptive immunity) serves as the first line of defense against general threats.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It forms memory of antigens from past infections allowing faster and stronger response upon reexposure', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is a first line of defense that protects the body against general threats', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Mediated by T cells, directly kills infected cells or regulating the immune response', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mediated by B cells, it attacks invaders by producing specific antibodies', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why do you use quadrats?',
                'answer' => 'D',
                'explanation' => 'Quadrats are sampling frames used in ecological studies to estimate abundance, density, frequency, and distribution of organisms within a defined area.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To characterize plants as monocot and dicots', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To study feeding relationship of organisms in an ecosystem', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To count individuals of a species in an area', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To gather data required to calculate density of species', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following techniques is NOT a reliable way to detect parasites in stools containing low concentration of parasites?',
                'answer' => 'A',
                'explanation' => 'Direct smears are quick but have low sensitivity for samples with low parasite concentration. Concentration techniques increase the likelihood of detecting parasites present in low numbers.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Direct microscopic examination of fecal smears', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Sedimentation, centrifugation, flotation using brine', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => "Quantitative methods include the filtration-count technique and Stoll's dilution-count technique", 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Centrifugal flotation using zinc sulphate solution and the acid-ether techniques', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'To which class does an arthropod that has a dorsoventrally flattened body; variable number of segments, each with one pair of legs; one pair of long antennae; and is oviparous, belong?',
                'answer' => 'B',
                'explanation' => 'Centipedes (class Chilopoda) have dorsoventrally flattened bodies with a variable number of segments and one pair of legs per segment, one pair of long antennae, and are oviparous.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Diplopoda', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Chilopoda', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Insecta', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Symphyla', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which microorganisms are found in the border edge of living and non-living things?',
                'answer' => 'D',
                'explanation' => 'Fungi commonly colonize the interface between living and non-living materials — for example, decaying plant or animal matter, building materials, and stored foods. They thrive on dead organic substrates while often interacting with living hosts.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Bacteria', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Viruses', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Protozoans', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Fungus', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'One of the following is likely excluded from sense organs.',
                'answer' => 'A',
                'explanation' => 'In many classifications of sense organs, taste is often grouped with the chemical senses (gustation and olfaction) rather than with the classic sense organs (eye for sight, ear for hearing, skin for touch).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The sense of taste', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The sense of hearing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The sense of sight', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The sense of touch', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following organ systems is correctly associated with its primary function in our body?',
                'answer' => 'B',
                'explanation' => "The digestive system's primary function is to mechanically and chemically break down food into smaller molecules that can be absorbed. The other options are incorrect/misstated.",
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Endocrine system involves electrical impulses in response to stimuli passes through sensory organs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Digestive system involves breakdown of larger molecules in foods into smaller parts', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Respiratory system involves the production of larger molecules from smaller particles', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Nervous system involves response by some glands in the body triggered by secretion of chemical stimuli', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following processes has its origin in traditional biotechnology approaches?',
                'answer' => 'D',
                'explanation' => 'Traditional biotechnology includes age-old practices that use living organisms or their enzymes for useful processes — fermentation to produce alcohol, bread, cheese, and other products is a prime example.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Polymerase chain reaction used in genetic or DNA fingerprinting', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Extraction of DNA from plants', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Production of genetically modified crops', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Production of industrial alcohol by fermentation', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A prolonged dormancy (arrest of growth) in many insects regardless of environment, whether or not favorable conditions prevail, is called?',
                'answer' => 'A',
                'explanation' => 'Diapause is a hormonally controlled, prolonged arrest of development in insects that can occur regardless of current environmental conditions, allowing survival through unfavorable seasons.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Diapause', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Molting', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Metamorphosis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Migration', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Economically beneficial and social insects are found in which order?',
                'answer' => 'D',
                'explanation' => 'Hymenoptera (bees, wasps, ants) includes many socially organized insects that provide major economic and social benefits — pollination, honey production, wax, biological pest control, and ecological services.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Lepidoptera', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Isoptera', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Diptera', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Hymenoptera', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Identify the true statement about the vascular tissue organization of higher plants.',
                'answer' => 'D',
                'explanation' => 'In vascular plants, xylem contains tracheids and vessel elements (vessel cells) that conduct water and provide support. Phloem is made up of sieve elements and companion cells, not vessels or tracheids.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Xylem is made up of vessel and sieve cells', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Phloem is made up of sieve and vessel cells', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Both xylem and phloem are made up of tracheid and companion cells', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Xylem is made up of tracheid and vessel cells', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following groups of eukaryotic plants is water living and its reproduction is totally dependent on water?',
                'answer' => 'A',
                'explanation' => 'Bryophytes (mosses, liverworts, hornworts) are non-vascular plants that require water for the motile sperm to swim to the egg during sexual reproduction, so their reproduction is highly dependent on water.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Bryophytes', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Pteridophytes', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Embryophyta', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Algae', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The following are contributions of wetlands to wellbeing of animals except:',
                'answer' => 'D',
                'explanation' => 'Wetlands provide many ecosystem services beneficial to animals and humans — retaining sediments and accumulating organic matter, serving as breeding habitat, and producing oxygen while sequestering carbon dioxide. Harboring polluted water and toxic elements is a negative impact, not a beneficial contribution.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sediment retention and accumulation of organic matter', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Habitat for breeding site', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Generation of O2 and sink CO2', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Harbor polluted water and toxic elements', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'How do enzymes work?',
                'answer' => 'D',
                'explanation' => 'Enzymes are biological catalysts that lower the activation energy for reactions, increasing reaction rates without being consumed or permanently changed.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Enzymes increase temperature and pH of medium where chemical reaction takes place', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Enzymes react with substrates to form new product', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Enzymes change permanently after a chemical reaction is completed', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Enzymes reduce activation energy required to start a chemical reaction', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'How are environmental and aquatic resources respected?',
                'answer' => 'A',
                'explanation' => 'Respecting environmental and aquatic resources means using them sustainably, conserving habitats, preventing pollution, and managing resources so they continue to provide ecosystem services for current and future generations.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Use them wisely, sustainably & do conservation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Feel their contribution is minor & insignificant', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Feel they are wastelands', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They are not good resources since they are watery', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The collection of different alleles is termed as:',
                'answer' => 'B',
                'explanation' => 'A genotype is the set (collection) of alleles an organism carries for one or more genes. Inheritance describes transmission of genes across generations; genes are units of heredity themselves; chromosomes are structures that carry many genes.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Inheritance', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Genotype', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Genes', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Chromosomes', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'One of the following is inappropriate conduct while dealing with laboratory activities and conducting research?',
                'answer' => 'A',
                'explanation' => 'This is inappropriate because safety plans must be specific to each experiment\'s hazards and risks; a one-size-fits-all protocol can miss critical safety measures.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Develop a simple and general safety plans or protocols which is similar for all experiments that have potential risks', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Maintain good conduct while working with others in the lab', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Be honest with data usage and respect patient confidentiality in clinical and other relevant settings', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Make sure that the materials you are working with are clean enough to prevent skewed results or chance of infections', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following metabolic pathways produces the highest ATP?',
                'answer' => 'A',
                'explanation' => 'Oxidative phosphorylation (the electron transport chain plus ATP synthase) generates the majority of ATP produced during aerobic respiration — typically ~26–34 ATP per glucose.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Oxidative Phosphorylation', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Oxidative Decarboxylation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Krebs Cycle', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Glycolysis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What does the Polymerase Chain Reaction (PCR) in molecular biology do?',
                'answer' => 'D',
                'explanation' => 'PCR is a laboratory technique that makes many copies of a specific DNA segment, allowing detection, cloning, sequencing, or further analysis of that target sequence.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Joins two segments of DNA', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Slices DNA segments from long chain', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Isolate DNA from other cell contents', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Amplifies specific DNA sequences', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Among important biomolecules, which are the best efficient energy sources?',
                'answer' => 'D',
                'explanation' => 'Lipids (fats) yield the most energy per gram (about 9 kcal/g) compared to carbohydrates and proteins (about 4 kcal/g each). They are the most efficient energy storage molecules.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Vitamins', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Carbohydrates', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Proteins', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Lipids', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What are the fundamental units of the Nervous system?',
                'answer' => 'C',
                'explanation' => 'Neurons are the fundamental functional units of the nervous system; they consist of a cell body (soma), dendrites, and an axon, and they transmit electrical and chemical signals.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Axon', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cell body', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Neurons', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Dendrites', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which class of Immunoglobulin (Ig) is associated with receptor and functions on B-lymphocyte cell membranes?',
                'answer' => 'C',
                'explanation' => 'IgD is primarily found as a membrane-bound immunoglobulin on naive B-lymphocytes where it functions as an antigen receptor. (IgM is also present on immature B cells as a surface receptor; IgG and IgE are mainly secreted antibodies.)',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'IgG', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'IgM', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'IgD', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'IgE', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which group of gymnosperm has the largest and most commercially important members that are known for their cold climate adaptations and use as timber?',
                'answer' => 'A',
                'explanation' => 'Conifers (Coniferophyta) are the largest and most commercially important group of gymnosperms, known for cold climate adaptations and use as timber (e.g., pines, firs, spruces).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Coniferophyta', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Cycadophyta', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ginkophyta', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Gnetophyta', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In which molecular mechanism are the nitrogen bases in DNA molecule disposed to detect and copy the genetic information to synthesize an individual gene or genes?',
                'answer' => 'B',
                'explanation' => 'Transcription is the molecular process in which the sequence of nitrogenous bases in a DNA segment (a gene) is read and copied into a complementary RNA molecule (usually messenger RNA).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Transformation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Transcription', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Translation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Replication', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following alternatives correctly presents the development of microbiology and its application?',
                'answer' => 'A',
                'explanation' => 'Microbiology advances have enabled disease control (vaccines, antibiotics), food safety and fermentation, industrial biotechnology, and environmental applications.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The development of microbiology as a science has allowed us to control microbes and use them for our benefit', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Environmental microbiology focuses on preventing and treating infectious diseases', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Agricultural microbiology deals with industrial application of microorganisms, such as fermented beverages and pharmaceuticals', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Medical microbiology deals about the ecology and distribution of microorganisms on the earth and its atmosphere', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What do you think — are there certain bioethical issues related with cloning?',
                'answer' => 'D',
                'explanation' => 'A core bioethical concern about cloning is that it produces genetically identical organisms, raising issues about individuality, identity, consent, biodiversity reduction, potential harm to clones, and social and moral implications.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is because cloning is fast events', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It has no any more problems, rather limited awareness about cloning', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is because of economical and producing large copies', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It is because cloning is producing identical copies', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following methods for studying cells is the simplest, most common, inexpensive, and uses visible light to view living cells, observe cell movement, and general cell structure?',
                'answer' => 'B',
                'explanation' => 'Optical (light) microscopy is the simplest, most common, and inexpensive method that uses visible light to observe living cells, their movements, and general structures.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Biochemical Techniques', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Optical Microscopy', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Cell Culture', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Molecular techniques', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'How does recombinant DNA technology in genetic engineering allow production of desired protein or trait?',
                'answer' => 'A',
                'explanation' => 'Recombinant DNA technology creates new combinations of DNA by inserting genes (that encode desired proteins or traits) into host organisms. The host then expresses the introduced gene.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => "By modifying an organism's genetic makeup to achieve specific outcomes", 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'By selecting highly successful trait and encouraging it to mutate', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'By regulating environmental condition of organisms', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'By performing hybridization of alleles to get pure progeny', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If certain types of crops are frequently affected by pest, what would be your suggestion as a molecular Biologist?',
                'answer' => 'C',
                'explanation' => 'As a molecular biologist, recommending the introduction of pest-resistance genes (via recombinant DNA/genetic engineering) is appropriate because it can provide durable, targeted protection against pests while reducing reliance on chemical pesticides.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Use pesticides that can kill pests', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Applying crop rotation techniques', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Use recombinant DNA technology to introduce resistant genes', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Grow crops mixing with others', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following has NO direct role in the physiological mechanisms of homeostasis?',
                'answer' => 'C',
                'explanation' => 'Homeostasis is maintained by receptors (which detect changes), control centers (which process information and set setpoints), and effectors (which enact responses). The environment can influence internal conditions but is not a direct component of the physiological feedback mechanisms.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Receptors', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Effectors', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The environment', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Control centers', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following practices does NOT require biotechnological application?',
                'answer' => 'B',
                'explanation' => 'Breeding of local varieties through traditional selection and cross-pollination does not require modern biotechnological techniques. Biofertilizers, crop improvement, and vaccine production all involve biotechnology.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Biofertilizers and Biopesticides production', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Breeding of local varieties', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Crop improvement and nutritional enhancement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Vaccine production', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In eukaryotes, which of the following conditions of gene regulation occurs at the level of genome (DNA)?',
                'answer' => 'D',
                'explanation' => 'Regulation at the genome (DNA) level in eukaryotes includes changes to the DNA itself or its chemical modification — most notably DNA methylation — which affects gene accessibility and long-term transcriptional activity.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Transcriptional regulation by protein A24', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Total genetic suspension or shutdown occurs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Modifications of histones or histone methylation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Modification of DNA sequences or DNA methylation', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What is the function of DNA?',
                'answer' => 'D',
                'explanation' => 'DNA\'s primary function is to store the hereditary information (the genetic code) that directs development, functioning, and reproduction of living organisms.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Used for direct protein synthesis', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Used for ribosome production', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Used for direct disease protection', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Used for storing the genetic information', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What is the primary cause of eutrophication in fresh water bodies?',
                'answer' => 'B',
                'explanation' => 'Eutrophication is primarily caused by excess nutrients — especially nitrogen and phosphorus — entering water bodies, most commonly from fertilizer runoff and agricultural erosion.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Removal of vegetation at shores of fresh water bodies', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Accumulation of fertilizers and pesticides in fresh water bodies due to erosion of agricultural soils into fresh water bodies', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Siltation in fresh water bodies caused by sheet erosion from degraded upper catchment areas', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Release of industrial wastes into fresh water bodies', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The following environmental factors have a regulatory effect on communities except:',
                'answer' => 'D',
                'explanation' => 'Environmental factors that regulate communities include abiotic heterogeneity, predation, and competition. The gene pool is a genetic property of populations (intraspecific), not an environmental regulator of community structure.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Environmental heterogeneity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Predation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Competition', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The gene pool', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which enzyme class is responsible to catalyze reactions that break bonds by adding water?',
                'answer' => 'D',
                'explanation' => 'Hydrolases catalyze hydrolysis reactions, breaking chemical bonds by the addition of water (e.g., proteases, lipases, nucleases).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Isomerases', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Oxidoreductases', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Transferases', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Hydrolases', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The ability of a microorganism to cause a disease is termed as:',
                'answer' => 'C',
                'explanation' => 'Pathogenicity is the ability of a microorganism to cause disease in a host.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Species identification', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Immunity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Pathogenicity', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Microbial control', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What do you think about high diversity and significant ecological contributions of higher plants?',
                'answer' => 'B',
                'explanation' => 'High diversity and major ecological roles of higher plants are due to their wide range of ecological adaptations (morphological, physiological, reproductive) that allow them to occupy diverse habitats.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They are restricted to temperate region', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They have different ecological adaptations', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'They are free from any disturbances', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They are selected by nature', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => "Which of the following Mendel's laws states that the separation of two alleles for a single gene during gamete formation, so that each gamete receives only one allele?",
                'answer' => 'B',
                'explanation' => "Mendel's Law of Segregation states that the two alleles for a given gene separate during gamete formation, so each gamete receives only one allele.",
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Law of Independent Assortment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Law of Segregation', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Law of Co-dominance', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Law of Dominance', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'As an anatomist, you want to identify regions of the heart and points on the chest where certain heart sounds can best be heard. How can you do this?',
                'answer' => 'C',
                'explanation' => 'To auscultate heart sounds you locate surface landmarks on the anterior chest — sternum (breastbone) and ribs/intercostal spaces — and use those to identify cardiac auscultation points.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Searching stomach', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Searching vertebrae', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Find breastbone & parts of the ribs can be seen on the front of the chest', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Searching spinal cords that cover heart', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Suppose you are applying breeding experiments using Mendelian principles in laboratories, what are the correct steps to apply it?',
                'answer' => 'B',
                'explanation' => 'Mendelian breeding experiments start with choosing true-breeding (homozygous) parent strains (P), crossing them to produce the F1 generation, allowing F1 to self (or intercross) to produce F2, and then analyzing the offspring data.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Data analysis, select true breeding parents (P), perform initial cross (PxF1) & produce F2 generation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Select true breeding parents (P), perform initial cross (PxF1), produce F2 generation & data analysis', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Select true breeding parents (P), perform initial cross (PxF1), data analysis & produce F2 generation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Perform initial cross (PxF1), select true breeding parents (P), produce F2 generation & data analysis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What do you think about the use of infectious materials and tools used for studying parasites?',
                'answer' => 'A',
                'explanation' => 'Infectious materials and tools must be handled carefully and properly to ensure safety, prevent contamination, and avoid infection.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'We have to handle them carefully and properly', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Materials linked with parasites are risk for health, and must be thrown at the end', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'At the end of the work, avoid them', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Since they are contaminated with parasites, proper handling is not required', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is true about innate and adaptive immune systems?',
                'answer' => 'C',
                'explanation' => 'The adaptive immune system develops after exposure to antigens (after birth), is antigen-specific, and provides memory. The innate immune system is non-specific and is present at birth.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Adaptive immune is specific and obtained before birth', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Innate immune is specific and obtained after birth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Adaptive immune is specific and obtained after birth', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Innate immune is non-specific and obtained after birth', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If you want to identify microbes using microscopic techniques, what procedures must be used orderly?',
                'answer' => 'B',
                'explanation' => 'First inoculate the sample onto appropriate media, then incubate to allow growth, isolate pure colonies/organisms, and finally identify them using morphological, biochemical, molecular, or microscopic techniques.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Identification, isolation, incubation & inoculation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Inoculation, incubation, isolation & identification', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Inoculation, isolation, incubation & identification', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Isolation, incubation, inoculation & identification', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Identify how parasites are affecting hosts and cause diseases?',
                'answer' => 'B',
                'explanation' => 'Many parasites spend most of their lifecycle in a host (where they feed, grow, and reproduce) but release eggs, larvae, or cysts into the environment (soil, water, or vectors) where those stages can survive until they infect a new host.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They obtain most nutrients from the environment, but they need hosts only for reproduction', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Their primary environment is host, but eggs & juveniles can survive in water and soil', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'They are always affecting the hosts', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They are usually live inside the hosts', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Mycobacteria and some actinomycetes such as Mycobacterium tuberculosis and Mycobacterium leprae contain a wax-like material in their cell wall. Which stain will help you observe these microorganisms?',
                'answer' => 'C',
                'explanation' => 'Mycobacterium have mycolic acids (waxy lipids) in their cell walls that resist conventional stains; the acid-fast stain (e.g., Ziehl-Neelsen or Kinyoun) is used to visualize these organisms.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Negative Staining', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The Leifson Flagella Stain', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The Acid-Fast Stain', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The Gram Stain', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What are some representative viral diseases?',
                'answer' => 'A',
                'explanation' => 'These are viral diseases — common cold (many rhinoviruses and coronaviruses), influenza (influenza viruses), and Ebola (Ebolavirus). The other options list parasitic diseases.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Common cold, influenza & ebola', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Taeniasis & schistosomiasis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Amoebiasis, ascariasis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Malaria & giardia', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which structures are likely found in viruses?',
                'answer' => 'A',
                'explanation' => 'Viruses contain genetic material, which can be either RNA or DNA (single- or double-stranded). They lack cellular structures such as ribosomes, cell walls, and a nucleus.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'RNA or DNA', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Ribosomes', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cell wall', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Nucleus', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The following are techniques you could apply during water sample collection except:',
                'answer' => 'C',
                'explanation' => 'Best practices for water sampling include preparing standard sampling/storing/testing materials, collecting composite samples, and considering biological targets, timing, and sampling frequency. Collecting from only one site is usually insufficient.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Make ready standard sampling, storing, testing & analysis materials', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Collect composite water samples', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Collect water from one site', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Consider biological organisms, timing and frequency of collection', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What feature distinguishes protozoans from helminths and arthropods?',
                'answer' => 'D',
                'explanation' => 'Protozoans are unicellular and commonly reproduce rapidly by asexual methods such as binary fission. In contrast, helminths and arthropods are multicellular, often have complex life stages, and are large enough to be seen without a microscope.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Life Stages that consists of eggs, larvae, and mature adult stage', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Multicellular organization', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Large in size and can be seen with naked eye', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reproduce quickly usually by asexually (binary fission)', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'How does quantitative research differ from qualitative research?',
                'answer' => 'D',
                'explanation' => 'Quantitative research uses structured measurement, numeric data, and statistical analysis to test hypotheses and quantify relationships. The other options describe qualitative approaches.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It uses interviews and observations', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'There is no formal measurement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => "It is an in-depth examination of one person's case study", 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It contains statistical analysis, formal and systematic measures', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What is homeostasis? Homeostasis is:',
                'answer' => 'A',
                'explanation' => "Homeostasis is the body's attempt to maintain a relatively stable internal environment despite changes in external conditions.",
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => "The body's attempt to maintain relatively stable internal environment", 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The mechanism by which sense organs communicate with the control center of the body', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'An internal and external structure of the body', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The effective use of receptors in the body', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the structural measurement in community studies that deals with the number of individuals per unit area?',
                'answer' => 'D',
                'explanation' => 'Density is the number of individuals of a species per unit area (or volume) and is the structural measure used in community and population studies.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Diversity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Species composition', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Population size', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Density', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'After conducting research and final reporting, uncovered and remaining components of the research can be mentioned in which section?',
                'answer' => 'C',
                'explanation' => 'After reporting results, any uncovered issues, remaining components, limitations, or suggestions for future work are typically presented in the Recommendations section.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Statement of the problem', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Results', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Recommendations', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'References', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The largest gland in the human body is:',
                'answer' => 'D',
                'explanation' => 'The liver is the largest gland and the largest internal organ in the human body, weighing about 1.5 kg. The pancreas, pituitary, adrenal, and sweat glands are much smaller in comparison.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pancreatic gland', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Pituitary gland', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Adrenal gland', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above (the liver)', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT a requirement for commercially important fish?',
                'answer' => 'B',
                'explanation' => 'Commercially important fish require suitable water conditions such as optimum pH and salinity, appropriate light, and sufficient dissolved oxygen. "Optimum fertilizer" is not a direct requirement for fish themselves.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Optimum pH and salinity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Optimum fertilizer', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Light', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Dissolved oxygen', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'One is true about the difference between monocots and dicots.',
                'answer' => 'C',
                'explanation' => 'Dicots (dicotyledons) characteristically have two cotyledons (seed leaves) in the embryo. Monocots have one cotyledon.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dicots have two embryo', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Monocots do not have endosperm', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Dicots have two cotyledons', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Monocots and dicots have similar endosperm', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following alternatives shows how the innate immunity is protecting the body against infection?',
                'answer' => 'B',
                'explanation' => 'Neutrophils are innate immune cells that rapidly respond to infections by phagocytosing (engulfing) and destroying bacteria. T cells are adaptive immunity. NK cells and macrophages also have innate roles, but neutrophil phagocytosis is the classic direct innate defense.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Natural Killer cells kill infected host cells', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Neutrophils engulf bacteria', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'T cells kill infected cells or help activate other immune cells', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Macrophages present germ parts to activate adaptive immunity', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'One of the following is true about the transmission modes of Taeniasis?',
                'answer' => 'C',
                'explanation' => 'Taeniasis (infection with adult tapeworms such as Taenia saginata or Taenia solium) is acquired by ingesting raw or undercooked beef or pork containing infective cysticerci.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'By eating contaminated fruits & vegetables', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'During blood donation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'By eating raw or undercooked infected meat', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'By drinking contaminated water & food', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The property that distinguishes Prokaryotic cells from Eukaryotic cells is the presence of?',
                'answer' => 'A',
                'explanation' => 'Eukaryotic cells have membrane-bound organelles (such as a nucleus, mitochondria, endoplasmic reticulum), whereas prokaryotic cells lack these structures. Cytoplasm, a plasma membrane, and DNA are present in both.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Membrane bounded organelles', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Cytoplasm', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A plasma membrane', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'DNA', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which organic compound contains one or more amino groups (—NH2) and one or more carboxyl groups (—COOH)?',
                'answer' => 'D',
                'explanation' => 'Amino acids contain at least one amino group (—NH2) and one carboxyl group (—COOH). Glycerol is an alcohol, glucose is a monosaccharide, and fatty acids have a carboxyl group but no amino group.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Glycerol', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Glucose', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Fatty acid', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Amino acid', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following processes of cellular respiration occurs in the cytoplasm of a cell?',
                'answer' => 'C',
                'explanation' => 'Glycolysis occurs in the cytoplasm and converts one glucose molecule into two pyruvate molecules, producing a net gain of 2 ATP and 2 NADH. The Krebs cycle and electron transport chain occur in the mitochondria.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Krebs cycle', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Acetyl-CoA reaction', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Glycolysis', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Electron transport chain', 'is_correct' => 0],
                ],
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

        $this->command->info('Biology Exit Exam 2018 (Final Cleaned) seeded successfully with ' . count($questions) . ' questions.');
    }
}
