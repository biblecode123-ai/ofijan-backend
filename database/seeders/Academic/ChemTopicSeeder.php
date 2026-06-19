<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChemTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 42 (Essential Ideas in Chemistry)
            ['id' => 6001, 'topic_name' => 'Chemistry in Context', 'chapter_id' => 42, 'course_id' => 14, 'description' => 'Definition, historical development, and domains of chemistry.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6002, 'topic_name' => 'Classification of Matter', 'chapter_id' => 42, 'course_id' => 14, 'description' => 'Matter, mass, weight, states of matter, elements, compounds, and mixtures.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6003, 'topic_name' => 'Physical and Chemical Properties', 'chapter_id' => 42, 'course_id' => 14, 'description' => 'Intensive and extensive properties, physical and chemical changes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6004, 'topic_name' => 'Measurements, Units and Mathematical Treatment', 'chapter_id' => 42, 'course_id' => 14, 'description' => 'SI units, derived units, density, precision, accuracy and dimensional analysis.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 43 (Atoms, Molecules and Ions)
            ['id' => 6005, 'topic_name' => 'Early Chemical Philosophies and Laws', 'chapter_id' => 43, 'course_id' => 14, 'description' => 'Dalton\'s atomic theory and fundamental chemical laws.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6006, 'topic_name' => 'Evolution of Atomic Theory', 'chapter_id' => 43, 'course_id' => 14, 'description' => 'Discovery of subatomic particles and key experiments.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6007, 'topic_name' => 'Atomic Structure and Symbolism', 'chapter_id' => 43, 'course_id' => 14, 'description' => 'Atomic number, mass number, isotopes, and chemical formulas.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6008, 'topic_name' => 'The Periodic Table', 'chapter_id' => 43, 'course_id' => 14, 'description' => 'Development, periods, groups, metals, nonmetals, and metalloids.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6009, 'topic_name' => 'Molecular and Ionic Compounds', 'chapter_id' => 43, 'course_id' => 14, 'description' => 'Covalent and ionic bonds, polyatomic ions, and nomenclature.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 44 (Composition of Substances and Solutions)
            ['id' => 6010, 'topic_name' => 'Formula Mass and Mole Concept', 'chapter_id' => 44, 'course_id' => 14, 'description' => 'Formula mass, mole concept, Avogadro\'s number, and percent composition.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6011, 'topic_name' => 'Concentrations of Solutions', 'chapter_id' => 44, 'course_id' => 14, 'description' => 'Molarity, dilution, mass/volume percentage, and parts per million.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 45 (Stoichiometry of Chemical Reactions)
            ['id' => 6012, 'topic_name' => 'Writing and Balancing Chemical Equations', 'chapter_id' => 45, 'course_id' => 14, 'description' => 'Chemical equations, reactants, products, and balancing.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6013, 'topic_name' => 'Classifying Chemical Reactions', 'chapter_id' => 45, 'course_id' => 14, 'description' => 'Precipitation, acid-base theories, and oxidation-reduction reactions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6014, 'topic_name' => 'Reaction Stoichiometry', 'chapter_id' => 45, 'course_id' => 14, 'description' => 'Mole-to-mole, mass calculations, limiting reactants, and percent yield.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 46 (Electronic Structure and Periodic Properties)
            ['id' => 6015, 'topic_name' => 'Electromagnetic Energy and Bohr\'s Model', 'chapter_id' => 46, 'course_id' => 14, 'description' => 'Wave-particle duality, atomic spectra, and the Bohr model.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6016, 'topic_name' => 'Quantum Mechanical Theory', 'chapter_id' => 46, 'course_id' => 14, 'description' => 'De Broglie wavelength, uncertainty principle, and quantum numbers.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6017, 'topic_name' => 'Electron Configuration', 'chapter_id' => 46, 'course_id' => 14, 'description' => 'Aufbau principle, Hund\'s rule, Pauli exclusion principle, and orbital diagrams.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6018, 'topic_name' => 'Periodic Trends', 'chapter_id' => 46, 'course_id' => 14, 'description' => 'Atomic radius, ionization energy, electron affinity, and electronegativity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 47 (Chemical Bonding and Molecular Geometry)
            ['id' => 6019, 'topic_name' => 'Ionic and Covalent Bonding', 'chapter_id' => 47, 'course_id' => 14, 'description' => 'Lewis symbols, octet rule, formal charge, bond length and energy.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6020, 'topic_name' => 'Molecular Structure and VSEPR Theory', 'chapter_id' => 47, 'course_id' => 14, 'description' => 'VSEPR theory and molecular geometries.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 48 (Chemical Equilibrium)
            ['id' => 6021, 'topic_name' => 'Dynamic Equilibrium', 'chapter_id' => 48, 'course_id' => 14, 'description' => 'Reversible reactions, equilibrium constants Q, Kc, and Kp.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6022, 'topic_name' => 'Le Châtelier\'s Principle', 'chapter_id' => 48, 'course_id' => 14, 'description' => 'Effects of concentration, pressure, volume, and temperature changes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6023, 'topic_name' => 'Acid-Base Equilibrium', 'chapter_id' => 48, 'course_id' => 14, 'description' => 'Ionization of water, pH scale, weak acids/bases, and buffer solutions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 49 (Basic Concepts of Organic Chemistry)
            ['id' => 6024, 'topic_name' => 'Hydrocarbons', 'chapter_id' => 49, 'course_id' => 14, 'description' => 'Alkanes, alkenes, alkynes, isomerism, and IUPAC nomenclature.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6025, 'topic_name' => 'Functional Groups', 'chapter_id' => 49, 'course_id' => 14, 'description' => 'Alcohols, ethers, aldehydes, ketones, carboxylic acids, esters, and amines.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
