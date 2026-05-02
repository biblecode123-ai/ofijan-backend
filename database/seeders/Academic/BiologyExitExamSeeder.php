<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiologyExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10001;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        // Create Exam
        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Biology Exit Exam 2018',
            'category_id' => $categoryId,
            'department_id' => 20,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Clean existing questions
        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "Suppose you are in parasitology lab to examine and identify parasitic infections in the given fecal specimen by your instructor. You made direct saline test using laboratory manual protocols and observed a rapid unidirectional motile trophozoit. Then you might suggest that this parasite is a trophozoite of",
                'answer' => "d",
                'explanation' => "NULL",
                'options' => [
                    ['label' => 'a', 'text' => "Entamoeba coli", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Entamoeba dispar", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Enteamoeba gingivalis", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Entamoeba histolytica", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "An association in which both of the partners are benefitted",
                'answer' => "c",
                'explanation' => "NULL",
                'options' => [
                    ['label' => 'a', 'text' => "Parasitism", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Commensalism", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Mutualism", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Phoresis", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which one of the following genetic defects arises from monosomy?",
                'answer' => "c",
                'explanation' => "NULL",
                'options' => [
                    ['label' => 'a', 'text' => "Down syndrome", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Klinefter syndrome", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Turner syndrome", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Edward syndrome", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Among the following, choose the wrong statement about the formation of the replication fork.",
                'answer' => "b",
                'explanation' => "NULL",
                'options' => [
                    ['label' => 'a', 'text' => "It results in a structure having two branching “pongs”.", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "It is created by ligases", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "It is a structure that forms within the nucleus during DNA replication", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "It contains Okazaki fragments", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The presence of cilia and flagella in some eukaryotes illustrates:",
                'answer' => "a",
                'explanation' => "NULL",
                'options' => [
                    ['label' => 'a', 'text' => "ability to move from place to place", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "lack of true nucleus", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "absence of membrane bounded organelles", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "ability to cause diseases", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In which one of the following ecological natality is correctly described?",
                'answer' => "c",
                'explanation' => "NULL",
                'options' => [
                    ['label' => 'a', 'text' => "It is a constant natality for a population", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "It occurs when there are no ecological limiting factors", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "It refers to population increase under actual environmental conditions", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "It involves maximum production of new individuals under ideal conditions", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which one of the following does not indicate research misconduct?",
                'answer' => "a",
                'explanation' => "NULL",
                'options' => [
                    ['label' => 'a', 'text' => "Paraphrasing", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Plagiarizing", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Fabricating", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Falsifying", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Suppose you want to sterilize microbial tools using heat. Which one of the following is correct with regard to your sterilization?",
                'answer' => "c",
                'explanation' => "NULL",
                'options' => [
                    ['label' => 'a', 'text' => "Saturated steam is less effective to destroy vegetative cells.", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Steam sterilization is done using autoclave at 1210c temperature and 15 lbs of pressure.", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Dry heating is less effective than moist heat sterilization.", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Dry heating requires less time than moist heating during sterilization process.", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which one of the following population distribution is very common in nature?",
                'answer' => "c",
                'explanation' => "NULL",
                'options' => [
                    ['label' => 'a', 'text' => "Uniform distribution", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Random distribution", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Clumped distribution", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Even distribution", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "After performing purification of DNA extract, the biologist wants to quantify it in the laboratory. How can he/she proceed with the quantifications?",
                'answer' => "a",
                'explanation' => "NULL",
                'options' => [
                    ['label' => 'a', 'text' => "By measuring absorbance", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "By measuring pressure", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "By measuring reflectance", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "By measuring temperature", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In humans, the male has X and Y sex chromosomes. The presence of the Y chromosome in the male is responsible for:",
                'answer' => "a",
                'explanation' => "The Y chromosome contains the SRY gene, which triggers the development of testes and the male phenotype.",
                'options' => [
                    ['label' => 'a', 'text' => "Determination of maleness", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Determination of femaleness", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Production of estrogen", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Survival of the embryo", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is NOT a characteristic of DNA replication?",
                'answer' => "d",
                'explanation' => "DNA replication is semi-conservative, occurs in the 5\' to 3\' direction, and is bidirectional; however, it requires RNA primers to initiate synthesis, so it is not independent of RNA.",
                'options' => [
                    ['label' => 'a', 'text' => "Semi-conservative", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Occurs in 5\' to 3\' direction", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Bidirectional", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Independent of RNA primers", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which one of the following is a Gram-positive bacterium?",
                'answer' => "c",
                'explanation' => "Staphylococcus aureus is a classic Gram-positive coccus, while the others listed are Gram-negative.",
                'options' => [
                    ['label' => 'a', 'text' => "Escherichia coli", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Salmonella typhi", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Staphylococcus aureus", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Vibrio cholerae", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The primary producers in a hydrothermal vent ecosystem are:",
                'answer' => "b",
                'explanation' => "In the absence of sunlight, chemosynthetic bacteria use chemical energy (like hydrogen sulfide) to produce organic matter.",
                'options' => [
                    ['label' => 'a', 'text' => "Phytoplankton", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Chemosynthetic bacteria", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Algae", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Zooplankton", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following parasites is transmitted by the bite of an infected tsetse fly?",
                'answer' => "d",
                'explanation' => "Trypanosoma brucei, which causes African Sleeping Sickness, is transmitted by the tsetse fly.",
                'options' => [
                    ['label' => 'a', 'text' => "Plasmodium falciparum", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Leishmania donovani", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Wuchereria bancrofti", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Trypanosoma brucei", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A person with Blood Group O has:",
                'answer' => "c",
                'explanation' => "Group O individuals lack both A and B antigens on their red cells but have both anti-A and anti-B antibodies in their plasma.",
                'options' => [
                    ['label' => 'a', 'text' => "A and B antigens", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "No antibodies in plasma", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Anti-A and Anti-B antibodies", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Only Anti-A antibodies", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The process by which mRNA is synthesized from a DNA template is called:",
                'answer' => "a",
                'explanation' => "Transcription is the specific biological process of copying a gene\'s DNA sequence into an RNA messenger.",
                'options' => [
                    ['label' => 'a', 'text' => "Transcription", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Translation", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Transformation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Translocation", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a density-independent factor that limits population growth?",
                'answer' => "d",
                'explanation' => "Natural disasters like floods affect populations regardless of their density, unlike competition or disease.",
                'options' => [
                    ['label' => 'a', 'text' => "Predation", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Competition", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Disease", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Flood", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which part of the microscope is used to adjust the amount of light reaching the specimen?",
                'answer' => "b",
                'explanation' => "The iris diaphragm (or condenser) controls the diameter of the light beam that enters the lens system.",
                'options' => [
                    ['label' => 'a', 'text' => "Eyepiece", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Diaphragm", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Objective lens", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Stage clips", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A hypothesis is best defined as:",
                'answer' => "a",
                'explanation' => "In the scientific method, a hypothesis is a tentative, testable explanation for an observation.",
                'options' => [
                    ['label' => 'a', 'text' => "A testable explanation", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "A proven fact", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "An observation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "A conclusion", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which molecule carries the genetic information from the DNA in the nucleus to the ribosome in the cytoplasm?",
                'answer' => "b",
                'explanation' => "Messenger RNA (mRNA) acts as the bridge that carries the genetic code from DNA to the site of protein synthesis.",
                'options' => [
                    ['label' => 'a', 'text' => "tRNA", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "mRNA", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "rRNA", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "snRNA", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In a Mendelian monohybrid cross, what is the expected phenotypic ratio of the F2 generation?",
                'answer' => "c",
                'explanation' => "According to Mendel\'s laws, crossing two heterozygotes results in a 3:1 ratio of dominant to recessive phenotypes.",
                'options' => [
                    ['label' => 'a', 'text' => "1:2:1", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "9:3:3:1", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "3:1", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "1:1", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The primary function of the bacterial cell wall is to:",
                'answer' => "a",
                'explanation' => "The cell wall provides structural integrity and prevents the cell from bursting due to osmotic pressure.",
                'options' => [
                    ['label' => 'a', 'text' => "Provide protection against osmotic lysis", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Store genetic information", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Regulate nutrient transport", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Facilitate cell movement", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following describes a population that has reached its carrying capacity?",
                'answer' => "d",
                'explanation' => "Carrying capacity is the maximum population size an environment can sustain; at this point, the growth rate becomes zero.",
                'options' => [
                    ['label' => 'a', 'text' => "Growth is exponential", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Birth rate exceeds death rate", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Resources are unlimited", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The growth rate is zero", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The infective stage of Plasmodium falciparum to humans is the:",
                'answer' => "a",
                'explanation' => "Sporozoites are the form of the malaria parasite injected into the human host by an infected female Anopheles mosquito.",
                'options' => [
                    ['label' => 'a', 'text' => "Sporozoite", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Merozoite", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Trophozoite", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Gametocyte", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which enzyme is responsible for unwinding the DNA double helix during replication?",
                'answer' => "b",
                'explanation' => "Helicase breaks the hydrogen bonds between the bases to \"unzip\" the DNA strands for replication.",
                'options' => [
                    ['label' => 'a', 'text' => "Ligase", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Helicase", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "DNA Polymerase", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Primase", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is an example of an autosomal recessive disorder?",
                'answer' => "d",
                'explanation' => "Cystic fibrosis is inherited in an autosomal recessive pattern, meaning an individual must inherit two mutated alleles.",
                'options' => [
                    ['label' => 'a', 'text' => "Huntington disease", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Hemophilia", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Down syndrome", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Cystic fibrosis", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The relationship between a lion and a zebra is an example of:",
                'answer' => "c",
                'explanation' => "Predation is an interaction where one organism (predator) kills and eats another (prey).",
                'options' => [
                    ['label' => 'a', 'text' => "Mutualism", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Commensalism", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Predation", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Parasitism", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is used as a counterstain in the Gram staining procedure?",
                'answer' => "b",
                'explanation' => "Safranin is the red/pink counterstain used to color Gram-negative bacteria after they have been decolorized.",
                'options' => [
                    ['label' => 'a', 'text' => "Crystal violet", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Safranin", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Iodine", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Alcohol", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In an experiment, the variable that is deliberately changed by the researcher is the:",
                'answer' => "a",
                'explanation' => "The independent variable is the factor being manipulated to observe its effect on the dependent variable.",
                'options' => [
                    ['label' => 'a', 'text' => "Independent variable", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Dependent variable", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Control variable", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Constant variable", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is the final electron acceptor in aerobic respiration?",
                'answer' => "a",
                'explanation' => "In aerobic respiration, oxygen (O2) acts as the final electron acceptor at the end of the electron transport chain, forming water.",
                'options' => [
                    ['label' => 'a', 'text' => "Oxygen", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Carbon dioxide", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Water", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Glucose", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A chromosome with the centromere located very close to one end is described as:",
                'answer' => "c",
                'explanation' => "Acrocentric chromosomes have the centromere placed such that one arm is substantially shorter than the other.",
                'options' => [
                    ['label' => 'a', 'text' => "Metacentric", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Submetacentric", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Acrocentric", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Telocentric", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The thermal death time (TDT) is defined as:",
                'answer' => "b",
                'explanation' => "TDT is the shortest length of time required to kill all test microbes at a specified temperature.",
                'options' => [
                    ['label' => 'a', 'text' => "The temperature required to kill all microbes in 10 minutes", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "The shortest time required to kill all microbes at a specific temperature", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "The time required to kill 90% of a population", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The maximum temperature a microbe can survive", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following describes the role of a keystone species in an ecosystem?",
                'answer' => "d",
                'explanation' => "A keystone species has a disproportionately large effect on its natural environment relative to its abundance, maintaining ecosystem structure.",
                'options' => [
                    ['label' => 'a', 'text' => "The most abundant species in a community", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "A species that migrates seasonally", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The first species to colonize a new area", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "A species that exerts strong control on community structure", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which of the following is the vector for Leishmania parasites?",
                'answer' => "b",
                'explanation' => "Leishmaniasis is transmitted to humans through the bite of infected female phlebotomine sandflies.",
                'options' => [
                    ['label' => 'a', 'text' => "Anopheles mosquito", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Sandfly", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Tsetse fly", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Housefly", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In DNA, the nitrogenous bases are held together by:",
                'answer' => "c",
                'explanation' => "Hydrogen bonds between complementary base pairs (A-T and G-C) provide the stability to the DNA double helix.",
                'options' => [
                    ['label' => 'a', 'text' => "Ionic bonds", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Covalent bonds", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Hydrogen bonds", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Peptide bonds", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Down syndrome is typically caused by:",
                'answer' => "a",
                'explanation' => "Down syndrome (Trisomy 21) is usually the result of non-disjunction during meiosis, leading to an extra copy of chromosome 21.",
                'options' => [
                    ['label' => 'a', 'text' => "Trisomy 21", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Monosomy X", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Deletion of chromosome 5", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Inversion of chromosome 9", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In which type of interaction does one species benefit while the other is neither helped nor harmed?",
                'answer' => "b",
                'explanation' => "Commensalism is a long-term biological interaction in which members of one species gain benefits while those of the other species derive neither benefit nor harm.",
                'options' => [
                    ['label' => 'a', 'text' => "Mutualism", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Commensalism", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Parasitism", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Competition", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which type of ELISA is used to detect the presence of specific antibodies in a patient sample?",
                'answer' => "b",
                'explanation' => "Indirect ELISA is commonly used to detect antibodies (like HIV antibodies) by using a known antigen to capture them.",
                'options' => [
                    ['label' => 'a', 'text' => "Direct ELISA", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Indirect ELISA", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Sandwich ELISA", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Competitive ELISA", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A peer-reviewed journal is one that:",
                'answer' => "d",
                'explanation' => "Peer review involves experts in the field evaluating a manuscript for quality and accuracy before it is accepted for publication.",
                'options' => [
                    ['label' => 'a', 'text' => "Is published daily", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Is written by students", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Is not available online", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Uses experts to evaluate manuscripts before publication", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The Michaelis-Menten constant (Km) is defined as the substrate concentration at which the reaction velocity is:",
                'answer' => "b",
                'explanation' => "Km represents the substrate concentration at which the reaction rate is exactly half of the maximum velocity (Vmax).",
                'options' => [
                    ['label' => 'a', 'text' => "Equal to Vmax", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Half of Vmax", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "One-fourth of Vmax", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Twice Vmax", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is an example of active transport?",
                'answer' => "c",
                'explanation' => "The Sodium-Potassium pump requires ATP to move ions against their concentration gradient, which is the hallmark of active transport.",
                'options' => [
                    ['label' => 'a', 'text' => "Simple diffusion", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Facilitated diffusion", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Sodium-potassium pump", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Osmosis", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The IMViC tests are a group of individual tests used to identify organisms in which family?",
                'answer' => "a",
                'explanation' => "The IMViC series (Indole, Methyl Red, Voges-Proskauer, and Citrate) is specifically designed to differentiate members of the Enterobacteriaceae family.",
                'options' => [
                    ['label' => 'a', 'text' => "Enterobacteriaceae", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Bacillaceae", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Micrococcaceae", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Pseudomonadaceae", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is the definitive host for Toxoplasma gondii?",
                'answer' => "d",
                'explanation' => "Members of the cat family (Felidae) are the only definitive hosts in which the parasite can undergo sexual reproduction.",
                'options' => [
                    ['label' => 'a', 'text' => "Human", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Dog", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Pig", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Cat", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "In an X-linked recessive inheritance, a carrier mother and an unaffected father have what probability of having an affected son?",
                'answer' => "b",
                'explanation' => "There is a 50% chance that any son born to a carrier mother will inherit the affected X chromosome.",
                'options' => [
                    ['label' => 'a', 'text' => "25%", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "50%", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "75%", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "100%", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following molecules is the \"energy currency\" of the cell?",
                'answer' => "a",
                'explanation' => "Adenosine triphosphate (ATP) is the primary molecule used by cells to store and transfer energy for metabolism.",
                'options' => [
                    ['label' => 'a', 'text' => "ATP", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "DNA", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "RNA", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Glucose", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The purpose of the Durham tube in a fermentation broth is to:",
                'answer' => "c",
                'explanation' => "Durham tubes are small inverted tubes used to detect and trap gas production during the fermentation process.",
                'options' => [
                    ['label' => 'a', 'text' => "Measure pH changes", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Sterilize the medium", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Detect gas production", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Prevent contamination", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In a food chain, which level typically contains the least amount of energy?",
                'answer' => "d",
                'explanation' => "According to the 10% rule, energy is lost at each trophic level; therefore, the highest level (top predators) contains the least energy.",
                'options' => [
                    ['label' => 'a', 'text' => "Primary producers", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Primary consumers", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Secondary consumers", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Tertiary consumers", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which section of a research paper provides a summary of the entire study including the purpose, methods, and results?",
                'answer' => "b",
                'explanation' => "The Abstract is a concise summary that allows readers to quickly understand the core of the research paper.",
                'options' => [
                    ['label' => 'a', 'text' => "Introduction", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Abstract", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Methodology", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Discussion", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is used to test for the production of the enzyme catalase?",
                'answer' => "a",
                'explanation' => "Hydrogen peroxide (H2O2) is added to a bacterial colony; the production of bubbles (oxygen) indicates a positive catalase test.",
                'options' => [
                    ['label' => 'a', 'text' => "Hydrogen peroxide", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Kovac\'s reagent", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Methyl red", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Crystal violet", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is the primary site of protein synthesis in a eukaryotic cell?",
                'answer' => "c",
                'explanation' => "Ribosomes are the cellular structures where translation occurs, translating mRNA sequences into polypeptide chains.",
                'options' => [
                    ['label' => 'a', 'text' => "Nucleus", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Golgi apparatus", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Ribosome", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Lysosome", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In DNA sequencing, the Sanger method relies on the use of:",
                'answer' => "b",
                'explanation' => "Dideoxynucleotide triphosphates (ddNTPs) act as chain terminators because they lack the 3\'-OH group necessary for forming phosphodiester bonds.",
                'options' => [
                    ['label' => 'a', 'text' => "dNTPs", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "ddNTPs", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "RNA primers", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "DNA ligase", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a selective and differential medium used to isolate coliforms?",
                'answer' => "a",
                'explanation' => "Eosin Methylene Blue (EMB) agar inhibits Gram-positive growth (selective) and differentiates lactose fermenters like E. coli (differential).",
                'options' => [
                    ['label' => 'a', 'text' => "EMB agar", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Nutrient agar", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Blood agar", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Chocolate agar", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The process by which nitrogen gas (N2) is converted into ammonia (NH3) is known as:",
                'answer' => "d",
                'explanation' => "Nitrogen fixation is the process, often performed by bacteria like Rhizobium, that makes atmospheric nitrogen available to organic systems.",
                'options' => [
                    ['label' => 'a', 'text' => "Nitrification", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Denitrification", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Ammonification", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Nitrogen fixation", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which parasite causes \"River Blindness\"?",
                'answer' => "c",
                'explanation' => "Onchocerca volvulus is a nematode transmitted by blackflies that leads to severe skin irritation and visual impairment.",
                'options' => [
                    ['label' => 'a', 'text' => "Ascaris lumbricoides", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Taenia saginata", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Onchocerca volvulus", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Giardia lamblia", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "During glycolysis, a single molecule of glucose is broken down into two molecules of:",
                'answer' => "b",
                'explanation' => "Glycolysis is the metabolic pathway that converts glucose into two molecules of pyruvate.",
                'options' => [
                    ['label' => 'a', 'text' => "Lactate", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Pyruvate", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Acetyl-CoA", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Citrate", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following describes an organism with two different alleles for a specific gene?",
                'answer' => "a",
                'explanation' => "Heterozygous refers to having one dominant and one recessive allele (e.g., Aa) for a particular trait.",
                'options' => [
                    ['label' => 'a', 'text' => "Heterozygous", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Homozygous", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Hemizygous", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Phenotype", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A group of individuals of the same species living in a particular area is called a:",
                'answer' => "c",
                'explanation' => "In ecological hierarchy, a population consists of conspecific individuals in a shared geographic location.",
                'options' => [
                    ['label' => 'a', 'text' => "Community", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Ecosystem", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Population", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Biosphere", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is the standard temperature and time for pasteurization using the HTST method?",
                'answer' => "b",
                'explanation' => "High-Temperature Short-Time (HTST) pasteurization typically requires 72°C for 15 seconds.",
                'options' => [
                    ['label' => 'a', 'text' => "63°C for 30 minutes", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "72°C for 15 seconds", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "140°C for 3 seconds", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "100°C for 1 minute", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The degree to which a research tool produces stable and consistent results is called:",
                'answer' => "a",
                'explanation' => "Reliability refers to the consistency of a measure, whereas validity refers to the accuracy of the measure.",
                'options' => [
                    ['label' => 'a', 'text' => "Reliability", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Validity", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Precision", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Bias", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The process by which unrelated species evolve similar traits due to similar environmental pressures is called:",
                'answer' => "c",
                'explanation' => "Convergent evolution occurs when different lineages evolve analogous structures, like the wings of birds and insects, in response to similar habitats.",
                'options' => [
                    ['label' => 'a', 'text' => "Divergent evolution", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Coevolution", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Convergent evolution", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Adaptive radiation", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following molecules acts as a competitive inhibitor by binding to the active site of an enzyme?",
                'answer' => "b",
                'explanation' => "Competitive inhibitors resemble the substrate and compete for the same active site, effectively increasing the Km of the reaction.",
                'options' => [
                    ['label' => 'a', 'text' => "Allosteric inhibitor", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Competitive inhibitor", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Non-competitive inhibitor", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Coenzyme", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a symptom of a systemic infection caused by endotoxins?",
                'answer' => "a",
                'explanation' => "Endotoxins (Lipid A) from Gram-negative bacteria can trigger a widespread inflammatory response, often leading to high fever.",
                'options' => [
                    ['label' => 'a', 'text' => "Fever", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Local swelling", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Redness", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Itching", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The intermediate host for Schistosoma mansoni is a:",
                'answer' => "d",
                'explanation' => "Schistosoma mansoni requires specific freshwater snails (Biomphalaria) to complete its life cycle before infecting humans.",
                'options' => [
                    ['label' => 'a', 'text' => "Fish", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Mosquito", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Pig", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Snail", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "In humans, a woman who is colorblind (X-linked recessive) must have inherited the gene from:",
                'answer' => "c",
                'explanation' => "For a female to be colorblind, she must be homozygous recessive, meaning she inherited one affected X from her mother and one from her father.",
                'options' => [
                    ['label' => 'a', 'text' => "Only her mother", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Only her father", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Both her mother and father", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Only her maternal grandfather", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a primary greenhouse gas responsible for global warming?",
                'answer' => "b",
                'explanation' => "Carbon dioxide (CO2) is a major greenhouse gas that traps heat in the atmosphere, contributing significantly to the greenhouse effect.",
                'options' => [
                    ['label' => 'a', 'text' => "Oxygen", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Carbon dioxide", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Nitrogen", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Argon", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The test used to determine the susceptibility of a bacterium to various antibiotics is the:",
                'answer' => "a",
                'explanation' => "The Kirby-Bauer disc diffusion method measures the zone of inhibition to determine if a bacterium is sensitive or resistant to an antibiotic.",
                'options' => [
                    ['label' => 'a', 'text' => "Kirby-Bauer test", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Gram stain", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Catalase test", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Widal test", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In eukaryotic cells, the Krebs cycle occurs in the:",
                'answer' => "d",
                'explanation' => "While glycolysis happens in the cytosol, the Krebs cycle (Citric Acid Cycle) takes place within the mitochondrial matrix.",
                'options' => [
                    ['label' => 'a', 'text' => "Nucleus", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Ribosome", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Cytoplasm", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Mitochondria", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "An organism that can make its own food using sunlight is called a:",
                'answer' => "a",
                'explanation' => "Photoautotrophs, such as plants and algae, convert light energy into chemical energy through photosynthesis.",
                'options' => [
                    ['label' => 'a', 'text' => "Photoautotroph", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Chemoautotroph", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Heterotroph", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Saprophyte", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A double-blind study is used in research to eliminate:",
                'answer' => "c",
                'explanation' => "In a double-blind study, neither the participants nor the researchers know who is receiving the treatment, which prevents bias in the results.",
                'options' => [
                    ['label' => 'a', 'text' => "Standard deviation", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Sampling error", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Experimenter and participant bias", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Variable manipulation", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a second messenger in many cell signaling pathways?",
                'answer' => "b",
                'explanation' => "Cyclic AMP (cAMP) is a common second messenger used for intracellular signal transduction, such as transferring into cells the effects of hormones like glucagon.",
                'options' => [
                    ['label' => 'a', 'text' => "ATP", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "cAMP", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Glucose", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "DNA", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The exchange of genetic material between non-sister chromatids of homologous chromosomes occurs during:",
                'answer' => "a",
                'explanation' => "Crossing over occurs during Prophase I of meiosis, increasing genetic diversity in the resulting gametes.",
                'options' => [
                    ['label' => 'a', 'text' => "Prophase I", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Metaphase I", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Prophase II", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Anaphase I", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is the most common cause of urinary tract infections (UTIs)?",
                'answer' => "c",
                'explanation' => "Escherichia coli (E. coli) is responsible for the vast majority of community-acquired UTIs.",
                'options' => [
                    ['label' => 'a', 'text' => "Staphylococcus aureus", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Proteus mirabilis", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Escherichia coli", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Klebsiella pneumoniae", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The maximum rate at which a population could increase under ideal conditions is known as its:",
                'answer' => "d",
                'explanation' => "Biotic potential is the unrestricted growth of populations resulting in the maximum growth rate.",
                'options' => [
                    ['label' => 'a', 'text' => "Carrying capacity", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Environmental resistance", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Logistic growth", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Biotic potential", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which of the following parasites is known to cause rectal prolapse in heavy infections?",
                'answer' => "b",
                'explanation' => "Trichuris trichiura (whipworm) can cause rectal prolapse, especially in children with high worm burdens.",
                'options' => [
                    ['label' => 'a', 'text' => "Enterobius vermicularis", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Trichuris trichiura", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Strongyloides stercoralis", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Necator americanus", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The base pairing rule in DNA (A=T and G=C) was first discovered by:",
                'answer' => "a",
                'explanation' => "Erwin Chargaff discovered that the amounts of adenine and thymine are equal, as are the amounts of cytosine and guanine.",
                'options' => [
                    ['label' => 'a', 'text' => "Erwin Chargaff", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Rosalind Franklin", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "James Watson", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Francis Crick", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "An individual with the genotype XXY has which of the following conditions?",
                'answer' => "c",
                'explanation' => "Klinefelter syndrome is characterized by the presence of an extra X chromosome in a male.",
                'options' => [
                    ['label' => 'a', 'text' => "Turner syndrome", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Down syndrome", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Klinefelter syndrome", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Edwards syndrome", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In an ecosystem, organisms that break down dead organic matter into simpler inorganic compounds are:",
                'answer' => "d",
                'explanation' => "Decomposers (like fungi and bacteria) play a vital role in nutrient cycling by breaking down dead material.",
                'options' => [
                    ['label' => 'a', 'text' => "Herbivores", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Carnivores", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Omnivores", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Decomposers", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which of the following is a characteristic feature of a virus?",
                'answer' => "b",
                'explanation' => "Viruses are obligate intracellular parasites, meaning they can only replicate inside a living host cell.",
                'options' => [
                    ['label' => 'a', 'text' => "Presence of mitochondria", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Obligate intracellular parasite", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Capability of independent growth", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Possession of both DNA and RNA", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A variable that is kept constant in an experiment to ensure that only the independent variable is being tested is called a:",
                'answer' => "c",
                'explanation' => "Control variables are essential to ensure that the results of an experiment are due only to the manipulation of the independent variable.",
                'options' => [
                    ['label' => 'a', 'text' => "Dependent variable", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Independent variable", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Control variable", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Random variable", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which type of immunity is acquired by a child through the placenta or breast milk?",
                'answer' => "b",
                'explanation' => "Passive natural immunity involves the transfer of pre-formed antibodies (IgG via placenta or IgA via milk) from mother to child.",
                'options' => [
                    ['label' => 'a', 'text' => "Active natural immunity", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Passive natural immunity", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Active artificial immunity", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Passive artificial immunity", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In photosynthesis, the light-independent reactions (Calvin Cycle) take place in the:",
                'answer' => "c",
                'explanation' => "While the light reactions occur in the thylakoids, the Calvin Cycle uses ATP and NADPH to fix carbon in the chloroplast stroma.",
                'options' => [
                    ['label' => 'a', 'text' => "Thylakoid membrane", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Lumen", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Stroma", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Outer membrane", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is used as a vector for gene cloning in plants?",
                'answer' => "a",
                'explanation' => "The Ti (tumor-inducing) plasmid from Agrobacterium tumefaciens is the most widely used vector for plant genetic engineering.",
                'options' => [
                    ['label' => 'a', 'text' => "Ti plasmid", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "pBR322", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Lambda phage", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "BAC", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is an example of an ecosystem service provided by wetlands?",
                'answer' => "d",
                'explanation' => "Wetlands act as natural filters that purify water, control floods, and provide critical habitats for biodiversity.",
                'options' => [
                    ['label' => 'a', 'text' => "Soil erosion", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Desertification", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Deforestation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Water purification", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The method of diagnosing Enterobius vermicularis (pinworm) is usually:",
                'answer' => "b",
                'explanation' => "The \"Scotch Tape\" or cellulose tape test is used to collect eggs from the perianal skin, where the female worm deposits them at night.",
                'options' => [
                    ['label' => 'a', 'text' => "Stool concentration", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Cellulose tape test", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Blood film", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Urine analysis", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following hormones is responsible for the \"fight or flight\" response?",
                'answer' => "a",
                'explanation' => "Epinephrine (adrenaline) is released by the adrenal medulla to rapidly prepare the body for action during stress.",
                'options' => [
                    ['label' => 'a', 'text' => "Epinephrine", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Insulin", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Thyroxine", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Estrogen", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a primary lymphoid organ?",
                'answer' => "c",
                'explanation' => "The bone marrow and thymus are primary lymphoid organs where lymphocytes are produced and mature.",
                'options' => [
                    ['label' => 'a', 'text' => "Spleen", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Lymph node", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Thymus", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Tonsils", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A mutation that results in the replacement of a single amino acid in a protein is called a:",
                'answer' => "b",
                'explanation' => "A missense mutation is a point mutation in which a single nucleotide change results in a codon that codes for a different amino acid.",
                'options' => [
                    ['label' => 'a', 'text' => "Silent mutation", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Missense mutation", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Nonsense mutation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Frameshift mutation", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The loss of water vapor from the aerial parts of a plant is known as:",
                'answer' => "a",
                'explanation' => "Transpiration is the process of water movement through a plant and its evaporation from aerial parts, such as leaves and stems.",
                'options' => [
                    ['label' => 'a', 'text' => "Transpiration", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Guttation", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Osmosis", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Imbibition", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In statistics, the value that appears most frequently in a data set is the:",
                'answer' => "d",
                'explanation' => "The mode is the most common value in a distribution, whereas the mean is the average and the median is the middle value.",
                'options' => [
                    ['label' => 'a', 'text' => "Mean", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Median", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Variance", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Mode", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The predictable and orderly changes in the composition or structure of an ecological community over time is called:",
                'answer' => "c",
                'explanation' => "Ecological succession involves the gradual replacement of one species by another until a stable climax community is reached.",
                'options' => [
                    ['label' => 'a', 'text' => "Evolution", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Adaptation", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Succession", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Coevolution", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which hormone is primarily responsible for lowering blood glucose levels?",
                'answer' => "b",
                'explanation' => "Insulin, produced by the beta cells of the pancreas, facilitates the uptake of glucose by cells, thereby lowering blood sugar.",
                'options' => [
                    ['label' => 'a', 'text' => "Glucagon", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Insulin", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Adrenaline", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Cortisol", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In the Polymerase Chain Reaction (PCR), the step where the temperature is lowered to allow primers to bind to the DNA template is:",
                'answer' => "a",
                'explanation' => "Annealing is the second step of PCR (usually 50-65°C) where primers find their complementary sequences on the single-stranded DNA.",
                'options' => [
                    ['label' => 'a', 'text' => "Annealing", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Denaturation", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Extension", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Termination", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a Gram-negative diplococcus that causes meningitis?",
                'answer' => "d",
                'explanation' => "Neisseria meningitidis is a classic Gram-negative diplococcus responsible for bacterial meningitis.",
                'options' => [
                    ['label' => 'a', 'text' => "Streptococcus pneumoniae", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Haemophilus influenzae", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Escherichia coli", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Neisseria meningitidis", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The method of diagnosing Schistosoma haematobium is usually by finding eggs in the:",
                'answer' => "c",
                'explanation' => "Unlike other Schistosoma species, S. haematobium adults live in the venous plexus of the bladder, so eggs are excreted in urine.",
                'options' => [
                    ['label' => 'a', 'text' => "Stool", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Blood", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Urine", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Sputum", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is the structural and functional unit of the kidney?",
                'answer' => "b",
                'explanation' => "The nephron is responsible for filtering blood, reabsorbing nutrients, and excreting waste as urine.",
                'options' => [
                    ['label' => 'a', 'text' => "Neuron", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Nephron", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Alveolus", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Hepatocyte", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The process of destroying all forms of microbial life, including bacterial spores, is called:",
                'answer' => "a",
                'explanation' => "Sterilization is absolute; it eliminates all living microorganisms, whereas disinfection only reduces the number of pathogens.",
                'options' => [
                    ['label' => 'a', 'text' => "Sterilization", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Disinfection", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Antisepsis", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Sanitization", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A person with Down syndrome has an extra copy of which chromosome?",
                'answer' => "c",
                'explanation' => "Down syndrome is also known as Trisomy 21 because it is caused by the presence of three copies of chromosome 21.",
                'options' => [
                    ['label' => 'a', 'text' => "Chromosome 13", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Chromosome 18", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Chromosome 21", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "X Chromosome", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a primary consumer in a typical food chain?",
                'answer' => "b",
                'explanation' => "Primary consumers are herbivores that feed directly on primary producers (plants).",
                'options' => [
                    ['label' => 'a', 'text' => "Grass", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Grasshopper", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Frog", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Snake", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A statement that describes a consistent and universal relationship in nature but does not explain why it occurs is a:",
                'answer' => "d",
                'explanation' => "A scientific law (like the Law of Gravity) describes what happens under certain conditions without explaining the underlying mechanism.",
                'options' => [
                    ['label' => 'a', 'text' => "Theory", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Hypothesis", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Observation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Law", 'is_correct' => 1],
                ]
            ],
        ];

        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'exam_id' => $examId,
                'question_text' => $q['question_text'],
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice',
                'points' => 1,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId,
                    'option_label' => $o['label'],
                    'option_text' => $o['text'],
                    'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
