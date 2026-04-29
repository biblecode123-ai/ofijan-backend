<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BiologyExamSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $examTitle = 'Biology Exit Exam 2018';
        
        // 1. Get or Create Category
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'category_name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'created_at' => $now,
                'updated_at' => $now
            ]);
        }

        // 2. Create Exam
        DB::table('exams')->where('exam_title', $examTitle)->delete();
        $examId = DB::table('exams')->insertGetId([
            'exam_title' => $examTitle,
            'category_id' => $categoryId,
            'department_id' => null,
            'is_active' => 1,
            'total_time' => 120,
            'created_by' => 1,
            'created_at' => $now,
            'updated_at' => $now
        ]);

        // 3. Questions Data
        $questions = [
            [
                'topic' => 'Parasitology',
                'text' => 'Suppose you are in parasitology lab to examine and identify parasitic infections in the given fecal specimen by your instructor. You made direct saline test using laboratory manual protocols and observed a rapid unidirectional motile trophozoit. Then you might suggest that this parasite is a trophozoite of',
                'explanation' => 'Suppose you are in parasitology lab to examine and identify parasitic infections in the given fecal specimen by your instructor. You made direct saline test using laboratory manual protocols and observed a rapid unidirectional motile trophozoit. Then you might suggest that this parasite is a trophozoite of',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Entamoeba coli', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'An association in which both of the partners are benefitted',
                'explanation' => 'An association in which both of the partners are benefitted',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Parasitism', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'Which one of the following genetic defects arises from monosomy?',
                'explanation' => 'Which one of the following genetic defects arises from monosomy?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Down syndrome', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'Among the following, choose the wrong statement about the formation of the replication fork.',
                'explanation' => 'Among the following, choose the wrong statement about the formation of the replication fork.',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'It results in a structure having two branching “pongs”.', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'The presence of cilia and flagella in some eukaryotes illustrates:',
                'explanation' => 'The presence of cilia and flagella in some eukaryotes illustrates:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'ability to move from place to place', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'In which one of the following ecological natality is correctly described?',
                'explanation' => 'In which one of the following ecological natality is correctly described?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'It is a constant natality for a population', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Research Methods',
                'text' => 'Which one of the following does not indicate research misconduct?',
                'explanation' => 'Which one of the following does not indicate research misconduct?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Paraphrasing', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Suppose you want to sterilize microbial tools using heat. Which one of the following is correct with regard to your sterilization?',
                'explanation' => 'Suppose you want to sterilize microbial tools using heat. Which one of the following is correct with regard to your sterilization?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Saturated steam is less effective to destroy vegetative cells.', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'Which one of the following population distribution is very common in nature?',
                'explanation' => 'Which one of the following population distribution is very common in nature?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Uniform distribution', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'After performing purification of DNA extract, the biologist wants to quantify it in the laboratory. How can he/she proceed with the quantifications?',
                'explanation' => 'After performing purification of DNA extract, the biologist wants to quantify it in the laboratory. How can he/she proceed with the quantifications?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'By measuring absorbance', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'In humans, the male has X and Y sex chromosomes. The presence of the Y chromosome in the male is responsible for:',
                'explanation' => 'In humans, the male has X and Y sex chromosomes. The presence of the Y chromosome in the male is responsible for:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Determination of maleness', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'Which of the following is NOT a characteristic of DNA replication?',
                'explanation' => 'Which of the following is NOT a characteristic of DNA replication?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Semi-conservative', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Which one of the following is a Gram-positive bacterium?',
                'explanation' => 'Which one of the following is a Gram-positive bacterium?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Escherichia coli', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'The primary producers in a hydrothermal vent ecosystem are:',
                'explanation' => 'The primary producers in a hydrothermal vent ecosystem are:',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Phytoplankton', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Parasitology',
                'text' => 'Which of the following parasites is transmitted by the bite of an infected tsetse fly?',
                'explanation' => 'Which of the following parasites is transmitted by the bite of an infected tsetse fly?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Plasmodium falciparum', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'A person with Blood Group O has:',
                'explanation' => 'A person with Blood Group O has:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'A and B antigens', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'The process by which mRNA is synthesized from a DNA template is called:',
                'explanation' => 'The process by which mRNA is synthesized from a DNA template is called:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Transcription', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'Which of the following is a density-independent factor that limits population growth?',
                'explanation' => 'Which of the following is a density-independent factor that limits population growth?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Predation', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Which part of the microscope is used to adjust the amount of light reaching the specimen?',
                'explanation' => 'Which part of the microscope is used to adjust the amount of light reaching the specimen?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Eyepiece', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Research Methods',
                'text' => 'A hypothesis is best defined as:',
                'explanation' => 'A hypothesis is best defined as:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'A testable explanation', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'Which molecule carries the genetic information from the DNA in the nucleus to the ribosome in the cytoplasm?',
                'explanation' => 'Which molecule carries the genetic information from the DNA in the nucleus to the ribosome in the cytoplasm?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'tRNA', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'In a Mendelian monohybrid cross, what is the expected phenotypic ratio of the F2 generation?',
                'explanation' => 'In a Mendelian monohybrid cross, what is the expected phenotypic ratio of the F2 generation?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => '1:2:1', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'The primary function of the bacterial cell wall is to:',
                'explanation' => 'The primary function of the bacterial cell wall is to:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Provide protection against osmotic lysis', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'Which of the following describes a population that has reached its carrying capacity?',
                'explanation' => 'Which of the following describes a population that has reached its carrying capacity?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Growth is exponential', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Parasitology',
                'text' => 'The infective stage of Plasmodium falciparum to humans is the:',
                'explanation' => 'The infective stage of Plasmodium falciparum to humans is the:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Sporozoite', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'Which enzyme is responsible for unwinding the DNA double helix during replication?',
                'explanation' => 'Which enzyme is responsible for unwinding the DNA double helix during replication?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Ligase', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'Which of the following is an example of an autosomal recessive disorder?',
                'explanation' => 'Which of the following is an example of an autosomal recessive disorder?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Huntington disease', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'The relationship between a lion and a zebra is an example of:',
                'explanation' => 'The relationship between a lion and a zebra is an example of:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Mutualism', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Which of the following is used as a counterstain in the Gram staining procedure?',
                'explanation' => 'Which of the following is used as a counterstain in the Gram staining procedure?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Crystal violet', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Research Methods',
                'text' => 'In an experiment, the variable that is deliberately changed by the researcher is the:',
                'explanation' => 'In an experiment, the variable that is deliberately changed by the researcher is the:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Independent variable', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'Which of the following is the final electron acceptor in aerobic respiration?',
                'explanation' => 'Which of the following is the final electron acceptor in aerobic respiration?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Oxygen', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'A chromosome with the centromere located very close to one end is described as:',
                'explanation' => 'A chromosome with the centromere located very close to one end is described as:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Metacentric', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'The thermal death time (TDT) is defined as:',
                'explanation' => 'The thermal death time (TDT) is defined as:',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'The temperature required to kill all microbes in 10 minutes', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'Which of the following describes the role of a keystone species in an ecosystem?',
                'explanation' => 'Which of the following describes the role of a keystone species in an ecosystem?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'The most abundant species in a community', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Parasitology',
                'text' => 'Which of the following is the vector for Leishmania parasites?',
                'explanation' => 'Which of the following is the vector for Leishmania parasites?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Anopheles mosquito', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'In DNA, the nitrogenous bases are held together by:',
                'explanation' => 'In DNA, the nitrogenous bases are held together by:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Ionic bonds', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'Down syndrome is typically caused by:',
                'explanation' => 'Down syndrome is typically caused by:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Trisomy 21', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'In which type of interaction does one species benefit while the other is neither helped nor harmed?',
                'explanation' => 'In which type of interaction does one species benefit while the other is neither helped nor harmed?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Mutualism', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Which type of ELISA is used to detect the presence of specific antibodies in a patient sample?',
                'explanation' => 'Which type of ELISA is used to detect the presence of specific antibodies in a patient sample?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Direct ELISA', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Research Methods',
                'text' => 'A peer-reviewed journal is one that:',
                'explanation' => 'A peer-reviewed journal is one that:',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Is published daily', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'The Michaelis-Menten constant (Km) is defined as the substrate concentration at which the reaction velocity is:',
                'explanation' => 'The Michaelis-Menten constant (Km) is defined as the substrate concentration at which the reaction velocity is:',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Equal to Vmax', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'Which of the following is an example of active transport?',
                'explanation' => 'Which of the following is an example of active transport?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Simple diffusion', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'The IMViC tests are a group of individual tests used to identify organisms in which family?',
                'explanation' => 'The IMViC tests are a group of individual tests used to identify organisms in which family?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Enterobacteriaceae', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Parasitology',
                'text' => 'Which of the following is the definitive host for Toxoplasma gondii?',
                'explanation' => 'Which of the following is the definitive host for Toxoplasma gondii?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Human', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'In an X-linked recessive inheritance, a carrier mother and an unaffected father have what probability of having an affected son?',
                'explanation' => 'In an X-linked recessive inheritance, a carrier mother and an unaffected father have what probability of having an affected son?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => '25%', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'Which of the following molecules is the "energy currency" of the cell?',
                'explanation' => 'Which of the following molecules is the "energy currency" of the cell?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'ATP', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'The purpose of the Durham tube in a fermentation broth is to:',
                'explanation' => 'The purpose of the Durham tube in a fermentation broth is to:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Measure pH changes', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'In a food chain, which level typically contains the least amount of energy?',
                'explanation' => 'In a food chain, which level typically contains the least amount of energy?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Primary producers', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Research Methods',
                'text' => 'Which section of a research paper provides a summary of the entire study including the purpose, methods, and results?',
                'explanation' => 'Which section of a research paper provides a summary of the entire study including the purpose, methods, and results?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Introduction', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Which of the following is used to test for the production of the enzyme catalase?',
                'explanation' => 'Which of the following is used to test for the production of the enzyme catalase?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Hydrogen peroxide', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'Which of the following is the primary site of protein synthesis in a eukaryotic cell?',
                'explanation' => 'Which of the following is the primary site of protein synthesis in a eukaryotic cell?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Nucleus', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'In DNA sequencing, the Sanger method relies on the use of:',
                'explanation' => 'In DNA sequencing, the Sanger method relies on the use of:',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'dNTPs', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Which of the following is a selective and differential medium used to isolate coliforms?',
                'explanation' => 'Which of the following is a selective and differential medium used to isolate coliforms?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'EMB agar', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'The process by which nitrogen gas (N2) is converted into ammonia (NH3) is known as:',
                'explanation' => 'The process by which nitrogen gas (N2) is converted into ammonia (NH3) is known as:',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Nitrification', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Parasitology',
                'text' => 'Which parasite causes "River Blindness"?',
                'explanation' => 'Which parasite causes "River Blindness"?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Ascaris lumbricoides', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'During glycolysis, a single molecule of glucose is broken down into two molecules of:',
                'explanation' => 'During glycolysis, a single molecule of glucose is broken down into two molecules of:',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Lactate', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'Which of the following describes an organism with two different alleles for a specific gene?',
                'explanation' => 'Which of the following describes an organism with two different alleles for a specific gene?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Heterozygous', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'A group of individuals of the same species living in a particular area is called a:',
                'explanation' => 'A group of individuals of the same species living in a particular area is called a:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Community', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Which of the following is the standard temperature and time for pasteurization using the HTST method?',
                'explanation' => 'Which of the following is the standard temperature and time for pasteurization using the HTST method?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => '63°C for 30 minutes', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Research Methods',
                'text' => 'The degree to which a research tool produces stable and consistent results is called:',
                'explanation' => 'The degree to which a research tool produces stable and consistent results is called:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Reliability', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'The process by which unrelated species evolve similar traits due to similar environmental pressures is called:',
                'explanation' => 'The process by which unrelated species evolve similar traits due to similar environmental pressures is called:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Divergent evolution', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'Which of the following molecules acts as a competitive inhibitor by binding to the active site of an enzyme?',
                'explanation' => 'Which of the following molecules acts as a competitive inhibitor by binding to the active site of an enzyme?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Allosteric inhibitor', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Which of the following is a symptom of a systemic infection caused by endotoxins?',
                'explanation' => 'Which of the following is a symptom of a systemic infection caused by endotoxins?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Fever', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Parasitology',
                'text' => 'The intermediate host for Schistosoma mansoni is a:',
                'explanation' => 'The intermediate host for Schistosoma mansoni is a:',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Fish', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'In humans, a woman who is colorblind (X-linked recessive) must have inherited the gene from:',
                'explanation' => 'In humans, a woman who is colorblind (X-linked recessive) must have inherited the gene from:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Only her mother', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'Which of the following is a primary greenhouse gas responsible for global warming?',
                'explanation' => 'Which of the following is a primary greenhouse gas responsible for global warming?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Oxygen', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'The test used to determine the susceptibility of a bacterium to various antibiotics is the:',
                'explanation' => 'The test used to determine the susceptibility of a bacterium to various antibiotics is the:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Kirby-Bauer test', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'In eukaryotic cells, the Krebs cycle occurs in the:',
                'explanation' => 'In eukaryotic cells, the Krebs cycle occurs in the:',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Nucleus', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'An organism that can make its own food using sunlight is called a:',
                'explanation' => 'An organism that can make its own food using sunlight is called a:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Photoautotroph', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Research Methods',
                'text' => 'A double-blind study is used in research to eliminate:',
                'explanation' => 'A double-blind study is used in research to eliminate:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Standard deviation', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'Which of the following is a second messenger in many cell signaling pathways?',
                'explanation' => 'Which of the following is a second messenger in many cell signaling pathways?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'ATP', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'The exchange of genetic material between non-sister chromatids of homologous chromosomes occurs during:',
                'explanation' => 'The exchange of genetic material between non-sister chromatids of homologous chromosomes occurs during:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Prophase I', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Which of the following is the most common cause of urinary tract infections (UTIs)?',
                'explanation' => 'Which of the following is the most common cause of urinary tract infections (UTIs)?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Staphylococcus aureus', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'The maximum rate at which a population could increase under ideal conditions is known as its:',
                'explanation' => 'The maximum rate at which a population could increase under ideal conditions is known as its:',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Carrying capacity', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Parasitology',
                'text' => 'Which of the following parasites is known to cause rectal prolapse in heavy infections?',
                'explanation' => 'Which of the following parasites is known to cause rectal prolapse in heavy infections?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Enterobius vermicularis', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'The base pairing rule in DNA (A=T and G=C) was first discovered by:',
                'explanation' => 'The base pairing rule in DNA (A=T and G=C) was first discovered by:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Erwin Chargaff', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'An individual with the genotype XXY has which of the following conditions?',
                'explanation' => 'An individual with the genotype XXY has which of the following conditions?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Turner syndrome', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'In an ecosystem, organisms that break down dead organic matter into simpler inorganic compounds are:',
                'explanation' => 'In an ecosystem, organisms that break down dead organic matter into simpler inorganic compounds are:',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Herbivores', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Which of the following is a characteristic feature of a virus?',
                'explanation' => 'Which of the following is a characteristic feature of a virus?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Presence of mitochondria', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Research Methods',
                'text' => 'A variable that is kept constant in an experiment to ensure that only the independent variable is being tested is called a:',
                'explanation' => 'A variable that is kept constant in an experiment to ensure that only the independent variable is being tested is called a:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Dependent variable', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Which type of immunity is acquired by a child through the placenta or breast milk?',
                'explanation' => 'Which type of immunity is acquired by a child through the placenta or breast milk?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Active natural immunity', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'In photosynthesis, the light-independent reactions (Calvin Cycle) take place in the:',
                'explanation' => 'In photosynthesis, the light-independent reactions (Calvin Cycle) take place in the:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Thylakoid membrane', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'Which of the following is used as a vector for gene cloning in plants?',
                'explanation' => 'Which of the following is used as a vector for gene cloning in plants?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Ti plasmid', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'Which of the following is an example of an ecosystem service provided by wetlands?',
                'explanation' => 'Which of the following is an example of an ecosystem service provided by wetlands?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Soil erosion', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Parasitology',
                'text' => 'The method of diagnosing Enterobius vermicularis (pinworm) is usually:',
                'explanation' => 'The method of diagnosing Enterobius vermicularis (pinworm) is usually:',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Stool concentration', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'Which of the following hormones is responsible for the "fight or flight" response?',
                'explanation' => 'Which of the following hormones is responsible for the "fight or flight" response?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Epinephrine', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Which of the following is a primary lymphoid organ?',
                'explanation' => 'Which of the following is a primary lymphoid organ?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Spleen', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'A mutation that results in the replacement of a single amino acid in a protein is called a:',
                'explanation' => 'A mutation that results in the replacement of a single amino acid in a protein is called a:',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Silent mutation', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'The loss of water vapor from the aerial parts of a plant is known as:',
                'explanation' => 'The loss of water vapor from the aerial parts of a plant is known as:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Transpiration', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Research Methods',
                'text' => 'In statistics, the value that appears most frequently in a data set is the:',
                'explanation' => 'In statistics, the value that appears most frequently in a data set is the:',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Mean', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'The predictable and orderly changes in the composition or structure of an ecological community over time is called:',
                'explanation' => 'The predictable and orderly changes in the composition or structure of an ecological community over time is called:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Evolution', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'Which hormone is primarily responsible for lowering blood glucose levels?',
                'explanation' => 'Which hormone is primarily responsible for lowering blood glucose levels?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Glucagon', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'In the Polymerase Chain Reaction (PCR), the step where the temperature is lowered to allow primers to bind to the DNA template is:',
                'explanation' => 'In the Polymerase Chain Reaction (PCR), the step where the temperature is lowered to allow primers to bind to the DNA template is:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Annealing', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'Which of the following is a Gram-negative diplococcus that causes meningitis?',
                'explanation' => 'Which of the following is a Gram-negative diplococcus that causes meningitis?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Streptococcus pneumoniae', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Parasitology',
                'text' => 'The method of diagnosing Schistosoma haematobium is usually by finding eggs in the:',
                'explanation' => 'The method of diagnosing Schistosoma haematobium is usually by finding eggs in the:',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Stool', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Molecular Biology',
                'text' => 'Which of the following is the structural and functional unit of the kidney?',
                'explanation' => 'Which of the following is the structural and functional unit of the kidney?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Neuron', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Microbiology',
                'text' => 'The process of destroying all forms of microbial life, including bacterial spores, is called:',
                'explanation' => 'The process of destroying all forms of microbial life, including bacterial spores, is called:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Sterilization', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Genetics',
                'text' => 'A person with Down syndrome has an extra copy of which chromosome?',
                'explanation' => 'A person with Down syndrome has an extra copy of which chromosome?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Chromosome 13', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Ecology',
                'text' => 'Which of the following is a primary consumer in a typical food chain?',
                'explanation' => 'Which of the following is a primary consumer in a typical food chain?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Grass', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Research Methods',
                'text' => 'A statement that describes a consistent and universal relationship in nature but does not explain why it occurs is a:',
                'explanation' => 'A statement that describes a consistent and universal relationship in nature but does not explain why it occurs is a:',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Theory', 'is_correct' => false],
                ]
            ],
        ];

        // 4. Insert Questions and Options
        foreach ($questions as $qData) {
            $topicId = DB::table('topics')->where('topic_name', $qData['topic'])->value('id');
            if (!$topicId) {
                $topicId = DB::table('topics')->insertGetId([
                    'topic_name' => $qData['topic'],
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }

            $questionId = DB::table('questions')->insertGetId([
                'exam_id' => $examId,
                'topic_id' => $topicId,
                'question_text' => $qData['text'],
                'explanation' => $qData['explanation'],
                'answer' => $qData['answer'],
                'question_type' => 'multiple_choice',
                'approved' => 1,
                'points' => 1,
                'created_by' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]);

            foreach ($qData['options'] as $opt) {
                DB::table('question_options')->insertOrIgnore([
                    'question_id' => $questionId,
                    'option_label' => $opt['label'],
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }
        }
    }
}