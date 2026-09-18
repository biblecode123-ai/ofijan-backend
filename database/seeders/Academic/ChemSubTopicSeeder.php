<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChemSubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 42 - Topic 6001 (Chemistry in Context)
            ['id' => 1000, 'topic_id' => 6001, 'name' => 'Definition of Chemistry', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1001, 'topic_id' => 6001, 'name' => 'Historical Development of Chemistry', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1002, 'topic_id' => 6001, 'name' => 'Macroscopic Domain', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1003, 'topic_id' => 6001, 'name' => 'Microscopic Domain', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1004, 'topic_id' => 6001, 'name' => 'Symbolic Domain', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 42 - Topic 6002 (Classification of Matter)
            ['id' => 1005, 'topic_id' => 6002, 'name' => 'Matter', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1006, 'topic_id' => 6002, 'name' => 'Mass', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1007, 'topic_id' => 6002, 'name' => 'Weight', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1008, 'topic_id' => 6002, 'name' => 'Solids', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1009, 'topic_id' => 6002, 'name' => 'Liquids', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1010, 'topic_id' => 6002, 'name' => 'Gases', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1011, 'topic_id' => 6002, 'name' => 'Plasma', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1012, 'topic_id' => 6002, 'name' => 'Elements', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1013, 'topic_id' => 6002, 'name' => 'Compounds', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1014, 'topic_id' => 6002, 'name' => 'Homogeneous Mixtures', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1015, 'topic_id' => 6002, 'name' => 'Heterogeneous Mixtures', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 42 - Topic 6003 (Physical and Chemical Properties)
            ['id' => 1016, 'topic_id' => 6003, 'name' => 'Intensive Properties', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1017, 'topic_id' => 6003, 'name' => 'Extensive Properties', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1018, 'topic_id' => 6003, 'name' => 'Physical Changes', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1019, 'topic_id' => 6003, 'name' => 'Chemical Changes', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 42 - Topic 6004 (Measurements, Units and Mathematical Treatment)
            ['id' => 1020, 'topic_id' => 6004, 'name' => 'SI Base Units', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1021, 'topic_id' => 6004, 'name' => 'Length', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1022, 'topic_id' => 6004, 'name' => 'Mass', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1023, 'topic_id' => 6004, 'name' => 'Time', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1024, 'topic_id' => 6004, 'name' => 'Temperature', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1025, 'topic_id' => 6004, 'name' => 'Derived Units', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1026, 'topic_id' => 6004, 'name' => 'Density', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1027, 'topic_id' => 6004, 'name' => 'Volume', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1028, 'topic_id' => 6004, 'name' => 'Precision', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1029, 'topic_id' => 6004, 'name' => 'Accuracy', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1030, 'topic_id' => 6004, 'name' => 'Significant Figures', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1031, 'topic_id' => 6004, 'name' => 'Dimensional Analysis', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 43 - Topic 6005 (Early Chemical Philosophies and Laws)
            ['id' => 1032, 'topic_id' => 6005, 'name' => "Dalton's Atomic Theory", 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1033, 'topic_id' => 6005, 'name' => 'Law of Conservation of Matter', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1034, 'topic_id' => 6005, 'name' => 'Law of Definite Proportions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1035, 'topic_id' => 6005, 'name' => 'Law of Multiple Proportions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 43 - Topic 6006 (Evolution of Atomic Theory)
            ['id' => 1036, 'topic_id' => 6006, 'name' => 'Electron Discovery', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1037, 'topic_id' => 6006, 'name' => 'Proton Discovery', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1038, 'topic_id' => 6006, 'name' => 'Neutron Discovery', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1039, 'topic_id' => 6006, 'name' => "Thomson's Cathode Ray Experiment", 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1040, 'topic_id' => 6006, 'name' => "Millikan's Oil Drop Experiment", 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1041, 'topic_id' => 6006, 'name' => "Rutherford's Gold Foil Experiment", 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 43 - Topic 6007 (Atomic Structure and Symbolism)
            ['id' => 1042, 'topic_id' => 6007, 'name' => 'Atomic Number', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1043, 'topic_id' => 6007, 'name' => 'Mass Number', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1044, 'topic_id' => 6007, 'name' => 'Isotopes', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1045, 'topic_id' => 6007, 'name' => 'Chemical Symbols', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1046, 'topic_id' => 6007, 'name' => 'Molecular Formulas', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1047, 'topic_id' => 6007, 'name' => 'Empirical Formulas', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1048, 'topic_id' => 6007, 'name' => 'Structural Formulas', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 43 - Topic 6008 (The Periodic Table)
            ['id' => 1049, 'topic_id' => 6008, 'name' => 'Development of Periodic Table', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1050, 'topic_id' => 6008, 'name' => 'Periods', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1051, 'topic_id' => 6008, 'name' => 'Groups/Families', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1052, 'topic_id' => 6008, 'name' => 'Metals', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1053, 'topic_id' => 6008, 'name' => 'Nonmetals', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1054, 'topic_id' => 6008, 'name' => 'Metalloids', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 43 - Topic 6009 (Molecular and Ionic Compounds)
            ['id' => 1055, 'topic_id' => 6009, 'name' => 'Covalent Bonds', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1056, 'topic_id' => 6009, 'name' => 'Ionic Bonds', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1057, 'topic_id' => 6009, 'name' => 'Polyatomic Ions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1058, 'topic_id' => 6009, 'name' => 'Chemical Nomenclature', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 44 - Topic 6010 (Formula Mass and Mole Concept)
            ['id' => 1059, 'topic_id' => 6010, 'name' => 'Formula Mass', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1060, 'topic_id' => 6010, 'name' => 'Molecular Mass', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1061, 'topic_id' => 6010, 'name' => 'Mole Concept', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1062, 'topic_id' => 6010, 'name' => "Avogadro's Number", 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1063, 'topic_id' => 6010, 'name' => 'Percent Composition', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 44 - Topic 6011 (Concentrations of Solutions)
            ['id' => 1064, 'topic_id' => 6011, 'name' => 'Molarity', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1065, 'topic_id' => 6011, 'name' => 'Dilution Formula', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1066, 'topic_id' => 6011, 'name' => 'Mass Percentage', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1067, 'topic_id' => 6011, 'name' => 'Volume Percentage', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1068, 'topic_id' => 6011, 'name' => 'Parts Per Million (PPM)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 45 - Topic 6012 (Writing and Balancing Chemical Equations)
            ['id' => 1069, 'topic_id' => 6012, 'name' => 'Chemical Equations', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1070, 'topic_id' => 6012, 'name' => 'Reactants', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1071, 'topic_id' => 6012, 'name' => 'Products', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1072, 'topic_id' => 6012, 'name' => 'Balancing Equations', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 45 - Topic 6013 (Classifying Chemical Reactions)
            ['id' => 1073, 'topic_id' => 6013, 'name' => 'Precipitation Reactions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1074, 'topic_id' => 6013, 'name' => 'Solubility Rules', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1075, 'topic_id' => 6013, 'name' => 'Arrhenius Acid-Base Theory', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1076, 'topic_id' => 6013, 'name' => 'Brønsted-Lowry Theory', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1077, 'topic_id' => 6013, 'name' => 'Lewis Acid-Base Theory', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1078, 'topic_id' => 6013, 'name' => 'Oxidation-Reduction Reactions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1079, 'topic_id' => 6013, 'name' => 'Oxidation Numbers', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 45 - Topic 6014 (Reaction Stoichiometry)
            ['id' => 1080, 'topic_id' => 6014, 'name' => 'Mole-to-Mole Calculations', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1081, 'topic_id' => 6014, 'name' => 'Mole-to-Mass Calculations', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1082, 'topic_id' => 6014, 'name' => 'Mass-to-Mass Calculations', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1083, 'topic_id' => 6014, 'name' => 'Limiting Reactants', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1084, 'topic_id' => 6014, 'name' => 'Excess Reactants', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1085, 'topic_id' => 6014, 'name' => 'Theoretical Yield', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1086, 'topic_id' => 6014, 'name' => 'Actual Yield', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1087, 'topic_id' => 6014, 'name' => 'Percent Yield', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 46 - Topic 6015 (Electromagnetic Energy and Bohr's Model)
            ['id' => 1088, 'topic_id' => 6015, 'name' => 'Wave-Particle Duality', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1089, 'topic_id' => 6015, 'name' => 'Wavelength', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1090, 'topic_id' => 6015, 'name' => 'Frequency', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1091, 'topic_id' => 6015, 'name' => 'Energy of Light', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1092, 'topic_id' => 6015, 'name' => 'Atomic Line Spectra', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1093, 'topic_id' => 6015, 'name' => 'Bohr Model', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 46 - Topic 6016 (Quantum Mechanical Theory)
            ['id' => 1094, 'topic_id' => 6016, 'name' => 'De Broglie Wavelength', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1095, 'topic_id' => 6016, 'name' => 'Heisenberg Uncertainty Principle', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1096, 'topic_id' => 6016, 'name' => 'Principal Quantum Number (n)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1097, 'topic_id' => 6016, 'name' => 'Angular Quantum Number (l)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1098, 'topic_id' => 6016, 'name' => 'Magnetic Quantum Number (ml)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1099, 'topic_id' => 6016, 'name' => 'Spin Quantum Number (ms)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1100, 'topic_id' => 6016, 'name' => 's Orbitals', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1101, 'topic_id' => 6016, 'name' => 'p Orbitals', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1102, 'topic_id' => 6016, 'name' => 'd Orbitals', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1103, 'topic_id' => 6016, 'name' => 'f Orbitals', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 46 - Topic 6017 (Electron Configuration)
            ['id' => 1104, 'topic_id' => 6017, 'name' => 'Aufbau Principle', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1105, 'topic_id' => 6017, 'name' => "Hund's Rule", 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1106, 'topic_id' => 6017, 'name' => 'Pauli Exclusion Principle', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1107, 'topic_id' => 6017, 'name' => 'Orbital Diagrams', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1108, 'topic_id' => 6017, 'name' => 'Electron Configuration of Atoms', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1109, 'topic_id' => 6017, 'name' => 'Electron Configuration of Ions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 46 - Topic 6018 (Periodic Trends)
            ['id' => 1110, 'topic_id' => 6018, 'name' => 'Atomic Radius', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1111, 'topic_id' => 6018, 'name' => 'Ionic Radius', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1112, 'topic_id' => 6018, 'name' => 'Ionization Energy', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1113, 'topic_id' => 6018, 'name' => 'Electron Affinity', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1114, 'topic_id' => 6018, 'name' => 'Electronegativity', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 47 - Topic 6019 (Ionic and Covalent Bonding)
            ['id' => 1115, 'topic_id' => 6019, 'name' => 'Lewis Symbols', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1116, 'topic_id' => 6019, 'name' => 'Octet Rule', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1117, 'topic_id' => 6019, 'name' => 'Bond Energy', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1118, 'topic_id' => 6019, 'name' => 'Formal Charge', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1119, 'topic_id' => 6019, 'name' => 'Bond Length', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 47 - Topic 6020 (Molecular Structure and VSEPR Theory)
            ['id' => 1120, 'topic_id' => 6020, 'name' => 'VSEPR Theory', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1121, 'topic_id' => 6020, 'name' => 'Electron Pair Geometry', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1122, 'topic_id' => 6020, 'name' => 'Linear Geometry', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1123, 'topic_id' => 6020, 'name' => 'Bent Geometry', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1124, 'topic_id' => 6020, 'name' => 'Trigonal Planar Geometry', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1125, 'topic_id' => 6020, 'name' => 'Tetrahedral Geometry', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1126, 'topic_id' => 6020, 'name' => 'Trigonal Bipyramidal Geometry', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1127, 'topic_id' => 6020, 'name' => 'Octahedral Geometry', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 48 - Topic 6021 (Dynamic Equilibrium)
            ['id' => 1128, 'topic_id' => 6021, 'name' => 'Reversible Reactions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1129, 'topic_id' => 6021, 'name' => 'Chemical Equilibrium', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1130, 'topic_id' => 6021, 'name' => 'Reaction Quotient (Q)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1131, 'topic_id' => 6021, 'name' => 'Equilibrium Constant (Kc)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1132, 'topic_id' => 6021, 'name' => 'Equilibrium Constant (Kp)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 48 - Topic 6022 (Le Châtelier's Principle)
            ['id' => 1133, 'topic_id' => 6022, 'name' => 'Concentration Effects', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1134, 'topic_id' => 6022, 'name' => 'Pressure Effects', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1135, 'topic_id' => 6022, 'name' => 'Volume Effects', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1136, 'topic_id' => 6022, 'name' => 'Temperature Effects', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 48 - Topic 6023 (Acid-Base Equilibrium)
            ['id' => 1137, 'topic_id' => 6023, 'name' => 'Ionization of Water', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1138, 'topic_id' => 6023, 'name' => 'Kw', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1139, 'topic_id' => 6023, 'name' => 'pH Scale', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1140, 'topic_id' => 6023, 'name' => 'pOH Scale', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1141, 'topic_id' => 6023, 'name' => 'Weak Acids', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1142, 'topic_id' => 6023, 'name' => 'Weak Bases', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1143, 'topic_id' => 6023, 'name' => 'Ka', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1144, 'topic_id' => 6023, 'name' => 'Kb', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1145, 'topic_id' => 6023, 'name' => 'Buffer Solutions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1146, 'topic_id' => 6023, 'name' => 'Henderson-Hasselbalch Equation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 49 - Topic 6024 (Hydrocarbons)
            ['id' => 1147, 'topic_id' => 6024, 'name' => 'Alkanes', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1148, 'topic_id' => 6024, 'name' => 'Alkenes', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1149, 'topic_id' => 6024, 'name' => 'Alkynes', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1150, 'topic_id' => 6024, 'name' => 'Structural Isomerism', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1151, 'topic_id' => 6024, 'name' => 'Geometric Isomerism', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1152, 'topic_id' => 6024, 'name' => 'IUPAC Nomenclature', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 49 - Topic 6025 (Functional Groups)
            ['id' => 1153, 'topic_id' => 6025, 'name' => 'Alcohols', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1154, 'topic_id' => 6025, 'name' => 'Ethers', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1155, 'topic_id' => 6025, 'name' => 'Aldehydes', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1156, 'topic_id' => 6025, 'name' => 'Ketones', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1157, 'topic_id' => 6025, 'name' => 'Carboxylic Acids', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1158, 'topic_id' => 6025, 'name' => 'Esters', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1159, 'topic_id' => 6025, 'name' => 'Amines', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
