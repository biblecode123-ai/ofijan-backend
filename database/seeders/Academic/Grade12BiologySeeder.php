<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12BiologySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Grade 12 Biology curriculum...');

        $course = DB::table('courses')->where('code', 'G12-NS-BIO')->first();
        if (!$course) {
            $this->command->error('Biology course (G12-NS-BIO) not found. Run PrimaryLevelSeeder first.');
            return;
        }
        $this->command->info("Found course: {$course->name} (id: {$course->id})");

        $existingChapters = DB::table('chapters')->where('course_id', $course->id)->pluck('id');
        if ($existingChapters->isNotEmpty()) {
            $existingTopics = DB::table('topics')->whereIn('chapter_id', $existingChapters)->pluck('id');
            if ($existingTopics->isNotEmpty()) {
                DB::table('sub_topics')->whereIn('topic_id', $existingTopics)->delete();
                $this->command->info("  Cleaned " . $existingTopics->count() . " existing subtopics");
            }
            DB::table('topics')->whereIn('chapter_id', $existingChapters)->delete();
            $this->command->info("  Cleaned " . $existingChapters->count() . " existing chapters and topics");
        }

        $units = $this->getCurriculumData();
        $totalTopics = 0;
        $totalSubtopics = 0;

        foreach ($units as $unitIndex => $unit) {
            $chapterId = DB::table('chapters')->insertGetId([
                'course_id'   => $course->id,
                'title'       => $unit['title'],
                'name'        => $unit['title'],
                'description' => $unit['description'],
                'sort_order'  => $unitIndex + 1,
                'order_index' => $unitIndex + 1,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
            $this->command->info("  Chapter " . ($unitIndex + 1) . ": {$unit['title']} (id: {$chapterId})");

            foreach ($unit['topics'] as $topicData) {
                $topicId = DB::table('topics')->insertGetId([
                    'chapter_id'   => $chapterId,
                    'topic_name'   => $topicData['name'],
                    'description'  => $topicData['description'],
                    'is_active'    => true,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
                $totalTopics++;

                if (!empty($topicData['subtopics'])) {
                    foreach ($topicData['subtopics'] as $subIndex => $subtopic) {
                        DB::table('sub_topics')->insertGetId([
                            'topic_id'    => $topicId,
                            'title'       => $subtopic['name'],
                            'name'        => $subtopic['name'],
                            'content'     => $subtopic['content'],
                            'sort_order'  => $subIndex + 1,
                            'is_active'   => true,
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);
                        $totalSubtopics++;
                    }
                    $this->command->info("    Topic: {$topicData['name']} (" . count($topicData['subtopics']) . " subtopics)");
                } else {
                    $this->command->info("    Topic: {$topicData['name']}");
                }
            }
        }

        $this->command->info("Grade 12 Biology seeded: {$totalTopics} topics, {$totalSubtopics} subtopics.");
    }

    private function getCurriculumData(): array
    {
        return [
            [
                'title' => 'Unit 1: Microorganisms',
                'description' => 'Bacteria and viruses: structure, reproduction, and importance.',
                'topics' => [
                    [
                        'name' => '1.1 Bacteria',
                        'description' => 'Prokaryotic cell structure and biology.',
                        'subtopics' => [
                            ['name' => '1.1.1 Cellular Structure of Bacteria (Cell wall, capsule, flagella, plasmids)', 'content' => 'Prokaryotic cell with peptidoglycan cell wall, optional capsule for protection, flagella for motility, and plasmids (small circular DNA) for horizontal gene transfer.'],
                            ['name' => '1.1.2 Gram-Positive vs. Gram-Negative Cell Walls', 'content' => 'Gram-positive: thick peptidoglycan layer, retains crystal violet stain (purple); Gram-negative: thin peptidoglycan + outer membrane with lipopolysaccharide, stains pink/red.'],
                            ['name' => '1.1.3 Bacterial Reproduction (Binary fission, endospore formation)', 'content' => 'Binary fission: asexual reproduction by DNA replication and cell division; endospore formation: survival mechanism under extreme conditions (heat, radiation, desiccation).'],
                            ['name' => '1.1.4 Ecological and Economic Importance (Nitrogen fixation, decomposition, biotechnology)', 'content' => 'Nitrogen-fixing bacteria (Rhizobium) in root nodules; decomposition recycling nutrients; biotechnology uses (insulin production, fermentation, bioremediation).'],
                        ],
                    ],
                    [
                        'name' => '1.2 Viruses',
                        'description' => 'Acellular infectious agents.',
                        'subtopics' => [
                            ['name' => '1.2.1 Structural Characteristics (Capsid, genetic material DNA/RNA, envelope)', 'content' => 'Nucleocapsid: protein coat (capsid) surrounding nucleic acid core; some have lipid envelope from host membrane; DNA or RNA genome (never both).'],
                            ['name' => '1.2.2 Viral Replication Cycles (Lytic vs. Lysogenic cycles)', 'content' => 'Lytic: virus hijacks host machinery immediately, produces new virions, lyses cell; Lysogenic: viral DNA integrates into host chromosome (prophage), replicates passively, can switch to lytic.'],
                            ['name' => '1.2.3 Major Viral Diseases (HIV/AIDS, Influenza, Ebola)', 'content' => 'HIV: retrovirus attacking T-helper cells; Influenza: RNA virus with antigenic drift/shift; Ebola: filamentous virus causing hemorrhagic fever; transmission and prevention strategies.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 2: Ecology',
                'description' => 'Matter cycling, succession, biomes, biodiversity, and population dynamics.',
                'topics' => [
                    [
                        'name' => '2.1 Cycling of Matter Through Ecosystems',
                        'description' => 'Biogeochemical cycles.',
                        'subtopics' => [
                            ['name' => '2.1.1 The Carbon Cycle and Global Climate Change', 'content' => 'Carbon moves through photosynthesis, respiration, decomposition, and combustion; fossil fuel burning increases atmospheric CO₂ driving climate change.'],
                            ['name' => '2.1.2 The Nitrogen Cycle (Nitrification, denitrification, ammonification)', 'content' => 'N₂ fixation (Rhizobium, lightning) → NH₄⁺ → NO₂⁻ → NO₃⁻ (nitrification) → plant uptake; denitrification returns N₂ to atmosphere.'],
                            ['name' => '2.1.3 The Phosphorus Cycle', 'content' => 'Phosphorus cycling through rocks, soil, water, and organisms; no gaseous phase; limiting nutrient in many aquatic ecosystems.'],
                        ],
                    ],
                    [
                        'name' => '2.2 Ecological Succession',
                        'description' => 'How communities change over time.',
                        'subtopics' => [
                            ['name' => '2.2.1 Primary Succession vs. Secondary Succession', 'content' => 'Primary: begins on bare substrate (no soil, e.g., lava flow); Secondary: begins on existing soil after disturbance (e.g., fire, farming). Secondary is faster.'],
                            ['name' => '2.2.2 Pioneer Communities and Climax Communities', 'content' => 'Pioneer species (lichens, mosses) colonize first, build soil; over time, intermediate species replace them; climax community is the stable, final stage (e.g., mature forest).'],
                        ],
                    ],
                    [
                        'name' => '2.3 Biomes and Biodiversity',
                        'description' => 'Global ecosystem patterns and Ethiopian ecosystems.',
                        'subtopics' => [
                            ['name' => '2.3.1 Major Terrestrial Biomes (Tundra, Taiga, Rainforest, Savanna, Desert)', 'content' => 'Each biome defined by temperature, precipitation, and vegetation: tundra (treeless, permafrost), taiga (coniferous forest), tropical rainforest, savanna (grassland with scattered trees), desert (arid).'],
                            ['name' => '2.3.2 Ecosystem Diversity in Ethiopia (Afromontane forests, wetlands, arid lands)', 'content' => 'Ethiopia has diverse ecosystems: Afromontane highlands, Rift Valley lakes and wetlands, lowland savannas and deserts; high endemism.'],
                            ['name' => '2.3.3 Threat Factors to Ethiopian Ecosystems and Wildlife Conservation', 'content' => 'Deforestation, overgrazing, soil erosion, wetland drainage; conservation efforts: community reserves, national parks (Simien Mountains, Bale Mountains), and NGO programs.'],
                        ],
                    ],
                    [
                        'name' => '2.4 Population Structure and Dynamics',
                        'description' => 'How populations grow and are regulated.',
                        'subtopics' => [
                            ['name' => '2.4.1 Population Density, Dispersion Patterns, and Age Structures', 'content' => 'Density: individuals per unit area; dispersion: clumped, uniform, or random; age structure pyramids predict future growth trends.'],
                            ['name' => '2.4.2 Population Growth Curves (Exponential vs. Logistic growth, Carrying capacity K)', 'content' => 'Exponential: J-shaped curve (unlimited resources); Logistic: S-shaped curve approaching carrying capacity K (limited resources).'],
                            ['name' => '2.4.3 Density-Dependent and Density-Independent Factors', 'content' => 'Density-dependent: competition, predation, disease (effect increases with density); Density-independent: natural disasters, weather (effect same regardless of density).'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 3: Genetics',
                'description' => 'Mendelian genetics, molecular genetics, protein synthesis, and mutations.',
                'topics' => [
                    [
                        'name' => '3.1 Crossing Principles (Mendelian Genetics)',
                        'description' => 'Inheritance patterns.',
                        'subtopics' => [
                            ['name' => '3.1.1 Monohybrid Crosses, Dihybrid Crosses, and Mendel\'s Laws', 'content' => 'Mendel\'s Law of Segregation (alleles separate during gamete formation) and Independent Assortment (genes on different chromosomes sort independently); Punnett square analysis.'],
                            ['name' => '3.1.2 Incomplete Dominance, Codominance, and Multiple Alleles (ABO Blood Grouping)', 'content' => 'Incomplete dominance: intermediate phenotype (red × white → pink snapdragons); Codominance: both alleles expressed (AB blood type); ABO determined by three alleles (Iᴬ, Iᴮ, i).'],
                            ['name' => '3.1.3 Sex-Linked Inheritance (Hemophilia, Color Blindness)', 'content' => 'X-linked recessive traits more common in males (XY); affected mothers pass to all sons; carriers (heterozygous females) may show mild symptoms.'],
                        ],
                    ],
                    [
                        'name' => '3.2 Molecular Genetics and Protein Synthesis',
                        'description' => 'From DNA to protein.',
                        'subtopics' => [
                            ['name' => '3.2.1 DNA Structure and Replication Mechanisms', 'content' => 'Double helix with complementary base pairing (A-T, G-C); semi-conservative replication: helicase unwinds, DNA polymerase adds nucleotides, ligase seals Okazaki fragments.'],
                            ['name' => '3.2.2 RNA Types (mRNA, tRNA, rRNA)', 'content' => 'mRNA carries code from DNA; tRNA brings amino acids with anticodon; rRNA is component of ribosomes where translation occurs.'],
                            ['name' => '3.2.3 Transcription (RNA synthesis)', 'content' => 'RNA polymerase binds promoter, unwinds DNA, synthesizes mRNA from template strand in 5\'→3\' direction; ends at terminator sequence.'],
                            ['name' => '3.2.4 Translation (The genetic code, codon-anticodon pairing, polypeptide formation)', 'content' => 'Ribosome reads mRNA codons; tRNA anticodons match codons; amino acids linked by peptide bonds; start codon (AUG), stop codons (UAA, UAG, UGA).'],
                        ],
                    ],
                    [
                        'name' => '3.3 Mutations',
                        'description' => 'Changes in DNA sequence and their effects.',
                        'subtopics' => [
                            ['name' => '3.3.1 Gene Mutations (Point mutations, insertions, deletions, frameshifts)', 'content' => 'Point: single base change (silent, missense, nonsense); insertions/deletions cause frameshift mutations that alter all downstream codons.'],
                            ['name' => '3.3.2 Chromosomal Mutations (Deletion, duplication, inversion, translocation)', 'content' => 'Large-scale changes: deletion of chromosome segment, duplication of region, inversion of segment, or translocation between non-homologous chromosomes.'],
                            ['name' => '3.3.3 Causes of Mutations (Mutagens) and Consequences (Genetic disorders, sickle cell anemia)', 'content' => 'Physical mutagens (UV, X-rays), chemical mutagens (base analogs, intercalating agents); consequences: sickle cell anemia (point mutation in hemoglobin gene), cystic fibrosis, Down syndrome.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 4: Evolution',
                'description' => 'Origin of life, theories of evolution, evidence, and human evolution.',
                'topics' => [
                    [
                        'name' => '4.1 The Origin of Life and Theories of Evolution',
                        'description' => 'How life began and diversified.',
                        'subtopics' => [
                            ['name' => '4.1.1 Chemical Evolution Hypotheses (Oparin-Haldane, Miller-Urey experiment)', 'content' => 'Oparin-Haldane: organic molecules formed from inorganic precursors in early Earth\'s reducing atmosphere; Miller-Urey (1953) produced amino acids from simple gases under electrical discharge.'],
                            ['name' => '4.1.2 Lamarckian Theory vs. Darwinian Natural Selection Theory', 'content' => 'Lamarck: acquired characteristics inherited (use/disuse); Darwin: variation exists, nature selects best-adapted individuals, who survive and reproduce more (differential fitness).'],
                            ['name' => '4.1.3 The Neo-Darwinian Synthesis (Modern evolutionary theory)', 'content' => 'Combines Darwinian natural selection with Mendelian genetics and DNA mutation; evolution = change in allele frequencies in a population over generations.'],
                        ],
                    ],
                    [
                        'name' => '4.2 Evidence and Processes of Evolution',
                        'description' => 'How we know evolution happened and how new species form.',
                        'subtopics' => [
                            ['name' => '4.2.1 Fossil Record, Homologous vs. Analogous Structures, Vestigial Organs', 'content' => 'Fossils show change over time; homologous structures (common ancestry, e.g., vertebrate forelimbs); analogous structures (convergent evolution, e.g., bird/insect wings); vestigial organs (reduced function, e.g., human appendix).'],
                            ['name' => '4.2.2 Biochemical and Embryological Evidences', 'content' => 'Universal genetic code (DNA/RNA in all organisms); similar proteins (cytochrome c) across species; vertebrate embryos share gill slits and tails early in development.'],
                            ['name' => '4.2.3 Speciation Mechanisms (Allopatric vs. Sympatric speciation)', 'content' => 'Allopatric: geographic barrier isolates populations (e.g., mountain range, river); Sympatric: speciation within same area (polyploidy in plants, habitat differentiation, sexual selection).'],
                        ],
                    ],
                    [
                        'name' => '4.3 The Evolution of Humans',
                        'description' => 'Primate characteristics and the hominid fossil record.',
                        'subtopics' => [
                            ['name' => '4.3.1 Primate Characteristics and Hominid Lineage', 'content' => 'Primates: forward-facing eyes, grasping hands, large brains, social behavior; hominid lineage diverged from other apes ~6-7 million years ago (bipedalism, tool use, language).'],
                            ['name' => '4.3.2 Major Hominid Fossil Discoveries in Ethiopia (Lucy/Dinknesh, Ardi, Selam)', 'content' => 'Lucy (Australopithecus afarensis, 3.2 MYA, Hadar): bipedal with small brain; Ardi (Ardipithecus ramidus, 4.4 MYA, Aramis): earliest known hominid; Selam (A. afarensis child, 3.3 MYA, Dikika): well-preserved skull showing brain development.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 5: Behaviour',
                'description' => 'Innate and learned behaviors, and social behavior patterns.',
                'topics' => [
                    [
                        'name' => '5.1 Innate Behavior',
                        'description' => 'Genetically determined, automatic responses.',
                        'subtopics' => [
                            ['name' => '5.1.1 Reflex Actions, Taxes, and Kinesis', 'content' => 'Reflex: involuntary, rapid response to stimulus (e.g., knee-jerk); Taxis: directed movement toward/away from stimulus; Kinesis: undirected random movement (e.g., woodlice in dry conditions).'],
                            ['name' => '5.1.2 Instinctive Behavior Patterns (Fixed Action Patterns, Biological rhythms)', 'content' => 'Fixed action patterns: unlearned, species-specific sequences triggered by a sign stimulus; biological rhythms: circadian (daily), circannual (seasonal) cycles controlled by internal clocks.'],
                        ],
                    ],
                    [
                        'name' => '5.2 Learned Behavior',
                        'description' => 'Behavior acquired through experience.',
                        'subtopics' => [
                            ['name' => '5.2.1 Imprinting, Habituation, and Classical Conditioning (Pavlov\'s experiments)', 'content' => 'Imprinting: learning during critical period (e.g., duckling following moving object); Habituation: decreased response to repeated harmless stimulus; Classical conditioning: neutral stimulus paired with unconditioned stimulus to produce conditioned response (Pavlov\'s dogs).'],
                            ['name' => '5.2.2 Operant Conditioning (Trial and error learning) and Insight Learning', 'content' => 'Operant conditioning: behavior reinforced or punished by consequences (Skinner box experiments); Insight learning: sudden understanding of a problem without trial and error (e.g., ape using sticks to reach food).'],
                        ],
                    ],
                    [
                        'name' => '5.3 Patterns of Behavior',
                        'description' => 'Social interactions and cooperative behaviors.',
                        'subtopics' => [
                            ['name' => '5.3.1 Social Behaviors (Communication, Territoriality, Dominance hierarchies)', 'content' => 'Communication: signals (visual, auditory, chemical) conveying information; Territoriality: defending an area from intruders; Dominance hierarchies: linear ranking reducing conflict within groups.'],
                            ['name' => '5.3.2 Altruism and Kin Selection', 'content' => 'Altruism: behavior benefiting others at own cost; Kin selection (Hamilton\'s rule): altruism directed toward relatives; inclusive fitness = personal reproduction + helping relatives reproduce.'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
