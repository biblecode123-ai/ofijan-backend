<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12ChemistrySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Grade 12 Chemistry curriculum...');

        $course = DB::table('courses')->where('code', 'G12-NS-CHEM')->first();
        if (!$course) {
            $this->command->error('Chemistry course (G12-NS-CHEM) not found. Run PrimaryLevelSeeder first.');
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

        $this->command->info("Grade 12 Chemistry seeded: {$totalTopics} topics, {$totalSubtopics} subtopics.");
    }

    private function getCurriculumData(): array
    {
        return [
            [
                'title' => 'Unit 1: Solutions',
                'description' => 'Solution types, solubility, concentration expressions, stoichiometry, and colligative properties.',
                'topics' => [
                    [
                        'name' => '1.1 Homogeneous and Heterogeneous Mixtures',
                        'description' => 'Classifying mixtures by phase and particle size.',
                        'subtopics' => [
                            ['name' => '1.1.1 Liquid, Solid, and Gaseous Solutions', 'content' => 'Homogeneous mixtures at molecular or ionic level; solvent and solute identification in liquid-liquid, solid-solid, and gas-gas systems.'],
                            ['name' => '1.1.2 Suspensions and Colloids (Types and Properties)', 'content' => 'Suspensions: large particles that settle; colloids: intermediate-sized particles that scatter light (Tyndall effect).'],
                        ],
                    ],
                    [
                        'name' => '1.2 The Solution Process and Solubility Equilibrium',
                        'description' => 'How and why substances dissolve.',
                        'subtopics' => [
                            ['name' => '1.2.1 Interparticle Forces and Exothermic/Endothermic Dissolution', 'content' => 'Energy changes during dissolution: breaking solute-solute and solvent-solvent bonds vs. forming solute-solvent interactions. Exothermic (ΔH < 0) vs. endothermic (ΔH > 0) dissolution.'],
                            ['name' => '1.2.2 Factors Affecting Solubility (Temperature, Pressure, Henry\'s Law)', 'content' => 'Temperature dependence for solids/liquids/gases; Henry\'s Law: C = kP for gas solubility in liquids; Le Chatelier\'s principle applied.'],
                            ['name' => '1.2.3 Saturated, Unsaturated, and Supersaturated Solutions', 'content' => 'Saturated: equilibrium between dissolved and undissolved solute; supersaturated: metastable state achieved by cooling a hot saturated solution.'],
                        ],
                    ],
                    [
                        'name' => '1.3 Expressing Concentrations of Solutions',
                        'description' => 'Quantitative measures of solution composition.',
                        'subtopics' => [
                            ['name' => '1.3.1 Mass Percent, Volume Percent, and Parts per Million (ppm)', 'content' => 'Mass % = (mass solute / mass solution) × 100; volume % = (vol solute / vol solution) × 100; ppm for very dilute solutions.'],
                            ['name' => '1.3.2 Mole Fraction (X), Molarity (M), and Molality (m)', 'content' => 'X_A = n_A / n_total; M = mol solute / L solution; m = mol solute / kg solvent. Interconversion between concentration units.'],
                        ],
                    ],
                    [
                        'name' => '1.4 Solution Stoichiometry',
                        'description' => 'Using solutions in chemical calculations.',
                        'subtopics' => [
                            ['name' => '1.4.1 Volumetric Analysis and Titration Calculations', 'content' => 'Using M₁V₁ = M₂V₂ for dilution; stoichiometric calculations from titration data; identifying unknown concentrations.'],
                        ],
                    ],
                    [
                        'name' => '1.5 Colligative Properties of Solutions',
                        'description' => 'Properties that depend on the number of solute particles, not their identity.',
                        'subtopics' => [
                            ['name' => '1.5.1 Vapor Pressure Lowering (Raoult\'s Law)', 'content' => 'P_solution = χ_solvent × P°_solvent; the vapor pressure of a solution is lower than that of the pure solvent.'],
                            ['name' => '1.5.2 Boiling Point Elevation (K_b) and Freezing Point Depression (K_f)', 'content' => 'ΔT_b = i·K_b·m and ΔT_f = i·K_f·m; boiling point rises and freezing point drops proportionally to molality.'],
                            ['name' => '1.5.3 Osmotic Pressure (Π) and the van \'t Hoff Factor (i) for Electrolytes', 'content' => 'Π = iMRT; osmosis through semipermeable membranes; van \'t Hoff factor accounts for dissociation of electrolytes.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 2: Acid-Base Equilibrium',
                'description' => 'Acid-base theories, ionic equilibria, buffers, salt hydrolysis, and titration curves.',
                'topics' => [
                    [
                        'name' => '2.1 Acid-Base Concepts',
                        'description' => 'Definitions and classifications of acids and bases.',
                        'subtopics' => [
                            ['name' => '2.1.1 Arrhenius, Brønsted-Lowry, and Lewis Definitions', 'content' => 'Arrhenius: H⁺/OH⁻ donors; Brønsted-Lowry: proton donors/acceptors; Lewis: electron pair acceptors/donors. Progressive generalization of acid-base theory.'],
                            ['name' => '2.1.2 Conjugate Acid-Base Pairs', 'content' => 'Every Brønsted acid has a conjugate base (A⁻) and every base has a conjugate acid (BH⁺). Strength of conjugate pairs is inversely related.'],
                        ],
                    ],
                    [
                        'name' => '2.2 Ionic Equilibria of Weak Acids and Bases',
                        'description' => 'Quantitative treatment of weak acid/base dissociation.',
                        'subtopics' => [
                            ['name' => '2.2.1 Acid Dissociation Constant (K_a) and Base Dissociation Constant (K_b)', 'content' => 'K_a = [H⁺][A⁻]/[HA] for weak acids; K_b = [OH⁻][BH⁺]/[B] for weak bases. Larger K means stronger acid/base.'],
                            ['name' => '2.2.2 The Ion Product Constant of Water (K_w)', 'content' => 'K_w = [H⁺][OH⁻] = 1.0 × 10⁻¹⁴ at 25°C; relationship between K_a, K_b, and K_w for conjugate pairs.'],
                            ['name' => '2.2.3 Calculating pH, pOH, and Percent Ionization', 'content' => 'pH = -log[H⁺]; pOH = -log[OH⁻]; pH + pOH = 14. Percent ionization = ([H⁺]_eq / [HA]_initial) × 100.'],
                        ],
                    ],
                    [
                        'name' => '2.3 Common Ion Effect and Buffer Solutions',
                        'description' => 'Resisting pH change with buffers.',
                        'subtopics' => [
                            ['name' => '2.3.1 Mechanism of Buffer Action (Acidic and Basic Buffers)', 'content' => 'Buffers contain a weak acid and its conjugate base (or weak base and conjugate acid). Added H⁺ or OH⁻ is consumed by the conjugate component.'],
                            ['name' => '2.3.2 Henderson-Hasselbalch Equation Calculations', 'content' => 'pH = pK_a + log([A⁻]/[HA]); used to calculate buffer pH or design buffers for a target pH.'],
                        ],
                    ],
                    [
                        'name' => '2.4 Hydrolysis of Salts',
                        'description' => 'Why some salt solutions are acidic, basic, or neutral.',
                        'subtopics' => [
                            ['name' => '2.4.1 Behavior of Salts Derived from Strong/Weak Acids and Bases', 'content' => 'Strong acid + strong base → neutral salt; strong acid + weak base → acidic salt; weak acid + strong base → basic salt; weak acid + weak base → depends on K_a vs K_b.'],
                        ],
                    ],
                    [
                        'name' => '2.5 Acid-Base Indicators and Titration Curves',
                        'description' => 'Monitoring and visualizing acid-base reactions.',
                        'subtopics' => [
                            ['name' => '2.5.1 Choosing Indicators Based on Equivalence Points', 'content' => 'Indicator must change color near the equivalence point pH; methyl orange for strong acid-weak base, phenolphthalein for weak acid-strong base.'],
                            ['name' => '2.5.2 Strong Acid-Strong Base, Strong Acid-Weak Base Titration Curves', 'content' => 'Shape of titration curve depends on strength of acid and base; steep vertical region near equivalence point determines indicator choice.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 3: Introduction to Chemical Thermodynamics',
                'description' => 'Energy changes, enthalpy, entropy, and Gibbs free energy in chemical reactions.',
                'topics' => [
                    [
                        'name' => '3.1 Common Thermodynamic Terms',
                        'description' => 'The language of thermochemistry.',
                        'subtopics' => [
                            ['name' => '3.1.1 System, Surroundings, State Functions, and Extensive/Intensive Properties', 'content' => 'Open/closed/isolated systems; state functions (U, H, S, G) depend only on current state; extensive (mass-dependent) vs. intensive (mass-independent) properties.'],
                        ],
                    ],
                    [
                        'name' => '3.2 First Law of Thermodynamics and Thermochemistry',
                        'description' => 'Conservation of energy in chemical processes.',
                        'subtopics' => [
                            ['name' => '3.2.1 Internal Energy (E), Heat (q), and Work (w)', 'content' => 'ΔE = q + w (sign conventions: heat in and work done on system are positive); work of expansion w = -PΔV.'],
                            ['name' => '3.2.2 Enthalpy (H), Standard Enthalpy of Formation (ΔH_f°), and Combustion', 'content' => 'H = E + PV; ΔH = q_p at constant pressure; ΔH°_rxn = ΣΔH_f°(products) - ΣΔH_f°(reactants).'],
                            ['name' => '3.2.3 Hess\'s Law of Constant Heat Summation', 'content' => 'ΔH is independent of the pathway; total enthalpy change is the sum of steps. Using formation equations and manipulation to find unknown ΔH values.'],
                            ['name' => '3.2.4 Calorimetry (Coffee-cup and Bomb Calorimeters)', 'content' => 'Coffee-cup: constant pressure, ΔH = q_p = mcΔT; Bomb: constant volume, measures ΔE directly, converted to ΔH.'],
                        ],
                    ],
                    [
                        'name' => '3.3 Second Law of Thermodynamics and Entropy',
                        'description' => 'Why some processes happen and others don\'t.',
                        'subtopics' => [
                            ['name' => '3.3.1 Spontaneous and Non-spontaneous Processes', 'content' => 'Spontaneous: occurs without external intervention once started; non-spontaneous: requires continuous input of energy.'],
                            ['name' => '3.3.2 Entropy (S) Changes in Systems and Surroundings', 'content' => 'ΔS_universe = ΔS_system + ΔS_surroundings > 0 for spontaneous processes. Entropy increases with temperature, mixing, dissolution, and phase changes.'],
                        ],
                    ],
                    [
                        'name' => '3.4 Gibbs Free Energy (ΔG)',
                        'description' => 'Predicting spontaneity from enthalpy and entropy.',
                        'subtopics' => [
                            ['name' => '3.4.1 Relationship Between ΔG, ΔH, and ΔS', 'content' => 'ΔG = ΔH - TΔS; sign of ΔG determines spontaneity at given temperature.'],
                            ['name' => '3.4.2 Predicting Reaction Spontaneity and Thermodynamic Equilibrium', 'content' => 'ΔG < 0: spontaneous forward; ΔG > 0: non-spontaneous (spontaneous reverse); ΔG = 0: at equilibrium. Temperature dependence of spontaneity.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 4: Electrochemistry',
                'description' => 'Redox reactions, galvanic and electrolytic cells, and industrial applications.',
                'topics' => [
                    [
                        'name' => '4.1 Oxidation-Reduction (Redox) Reactions',
                        'description' => 'The foundation of electrochemistry.',
                        'subtopics' => [
                            ['name' => '4.1.1 Balancing Redox Reactions Using the Half-Reaction (Ion-Electron) Method', 'content' => 'Separate into oxidation and half-reactions, balance atoms and charges, equalize electrons transferred, and recombine. acidic vs. basic solution methods.'],
                        ],
                    ],
                    [
                        'name' => '4.2 Galvanic (Voltaic) Cells',
                        'description' => 'Converting chemical energy to electrical energy.',
                        'subtopics' => [
                            ['name' => '4.2.1 Cell Construction, Electrodes (Anode/Cathode), and Salt Bridge', 'content' => 'Anode (oxidation, negative terminal), cathode (reduction, positive terminal); salt bridge maintains charge neutrality.'],
                            ['name' => '4.2.2 Standard Reduction Potentials (E°) and Standard Cell Potential (E°_cell)', 'content' => 'E°_cell = E°_cathode - E°_anode; spontaneous cells have positive E°_cell. Reference electrode: standard hydrogen electrode (SHE).'],
                            ['name' => '4.2.3 The Nernst Equation (Effect of Concentration on Cell Potential)', 'content' => 'E = E° - (RT/nF)lnQ; at 25°C: E = E° - (0.0592/n)logQ; cell potential depends on ion concentrations.'],
                            ['name' => '4.2.4 Commercial Batteries (Dry Cells, Lead-Acid Accumulators) and Fuel Cells', 'content' => 'Dry cell (Zn/MnO₂), lead-acid (Pb/PbO₂/H₂SO₄); fuel cells convert H₂ + O₂ directly to electricity with high efficiency.'],
                            ['name' => '4.2.5 Corrosion and Its Prevention (Cathodic Protection)', 'content' => 'Iron corrosion as a galvanic process; prevention by coatings, sacrificial anodes (zinc), or impressed current cathodic protection.'],
                        ],
                    ],
                    [
                        'name' => '4.3 Electrolytic Cells',
                        'description' => 'Using electricity to drive non-spontaneous reactions.',
                        'subtopics' => [
                            ['name' => '4.3.1 Electrolysis of Molten Salts and Aqueous Solutions', 'content' => 'Molten NaCl: Na metal at cathode, Cl₂ gas at anode; aqueous NaCl: H₂ at cathode, Cl₂ at anode (overpotential effects).'],
                            ['name' => '4.3.2 Quantitative Aspects of Electrolysis (Faraday\'s Laws: It = nFz)', 'content' => 'Charge Q = It; moles of substance z = It/(nF); F = 96,485 C/mol e⁻; relating current, time, and mass deposited.'],
                            ['name' => '4.3.3 Industrial Applications (Electroplating, Refining, Extraction of Aluminum)', 'content' => 'Electroplating metals onto surfaces; electrolytic refining of copper; Hall-Héroult process for aluminum extraction from alumina.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 5: Some Elements in Nature and Industry',
                'description' => 'Extraction, production, and industrial chemistry of key elements and compounds.',
                'topics' => [
                    [
                        'name' => '5.1 Occurrence and Production of Key Elements',
                        'description' => 'Where elements come from and how we obtain them.',
                        'subtopics' => [
                            ['name' => '5.1.1 Extraction Methods for Sodium, Iron, and Copper', 'content' => 'Sodium: Downs cell electrolysis of molten NaCl; Iron: blast furnace reduction of hematite with coke; Copper: pyrometallurgical and hydrometallurgical methods.'],
                            ['name' => '5.1.2 Industrial Manufacture of Nitrogen, Phosphorus, and Sulfur Compounds', 'content' => 'Nitrogen fixation (Haber process for NH₃), phosphoric acid production, and sulfur recovery from petroleum and volcanic deposits.'],
                        ],
                    ],
                    [
                        'name' => '5.2 Chemistry of Selected Metals and Non-Metals',
                        'description' => 'Major industrial chemical processes.',
                        'subtopics' => [
                            ['name' => '5.2.1 Industrial Production of Sulfuric Acid (Contact Process) and Ammonia (Haber Process)', 'content' => 'Contact Process: S → SO₂ → SO₃ → H₂SO₄ using V₂O₅ catalyst; Haber Process: N₂ + 3H₂ ⇌ 2NH₃ with iron catalyst, high pressure, moderate temperature.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 6: Polymers',
                'description' => 'Macromolecules, polymerization mechanisms, and environmental impact.',
                'topics' => [
                    [
                        'name' => '6.1 Introduction to Macromolecules',
                        'description' => 'What polymers are and why they matter.',
                        'subtopics' => [],
                    ],
                    [
                        'name' => '6.2 Polymerization Mechanisms',
                        'description' => 'How monomers join to form polymers.',
                        'subtopics' => [
                            ['name' => '6.2.1 Addition Polymerization (Polyethylene, PVC, Polystyrene)', 'content' => 'Unsaturated monomers (C=C) add together without loss of small molecules; chain-growth mechanism. Polyethylene (PE), polyvinyl chloride (PVC), polystyrene (PS).'],
                            ['name' => '6.2.2 Condensation Polymerization (Nylon, Polyester/Terylene, Bakelite)', 'content' => 'Bifunctional monomers react with loss of small molecule (H₂O); step-growth mechanism. Nylon 6,6, Terylene (PET), Bakelite (phenol-formaldehyde).'],
                        ],
                    ],
                    [
                        'name' => '6.3 Synthetic and Natural Polymers',
                        'description' => 'Classification and properties of polymers.',
                        'subtopics' => [
                            ['name' => '6.3.1 Thermoplastics vs. Thermosetting Plastics', 'content' => 'Thermoplastics: soften on heating, reshaped (PE, PP, PVC); Thermosetting: harden permanently once cured, cannot be remelted (Bakelite, epoxy).'],
                            ['name' => '6.3.2 Natural Rubber and Vulcanization Process', 'content' => 'Natural rubber (polyisoprene) is soft and sticky; vulcanization adds sulfur cross-links to create elastic, durable material.'],
                            ['name' => '6.3.3 Environmental Impacts of Synthetic Polymers and Recycling', 'content' => 'Plastic pollution, non-biodegradability, microplastics; recycling codes, biodegradable alternatives, and reducing plastic waste.'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
