<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BioSubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // 1.2 Origin and Nature of Life (topic_id=2002)
            ['id' => 201, 'topic_id' => 2002, 'name' => 'Special Creation Theory', 'description' => 'The belief that life was created by a divine being.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 202, 'topic_id' => 2002, 'name' => 'Spontaneous Generation Theory', 'description' => 'The theory that life arises spontaneously from non-living matter.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 203, 'topic_id' => 2002, 'name' => 'Catastrophism Theory', 'description' => 'The theory that Earth\'s features formed through sudden catastrophic events.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 204, 'topic_id' => 2002, 'name' => 'Cosmozoic Theory', 'description' => 'The theory that life originated from outer space via meteorites or cosmic dust.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 205, 'topic_id' => 2002, 'name' => 'Chemical Evolution Theory', 'description' => 'The theory that life evolved from simple organic molecules through chemical reactions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 206, 'topic_id' => 2002, 'name' => 'Characteristics of Life', 'description' => 'Key properties that distinguish living organisms from non-living matter.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 1.3 Scientific Methods (topic_id=2003)
            ['id' => 207, 'topic_id' => 2003, 'name' => 'Steps of Scientific Method', 'description' => 'Systematic process of scientific inquiry.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 208, 'topic_id' => 2003, 'name' => 'Observation', 'description' => 'Gathering information using senses or instruments.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 209, 'topic_id' => 2003, 'name' => 'Hypothesis', 'description' => 'A testable explanation for an observed phenomenon.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 210, 'topic_id' => 2003, 'name' => 'Experiment', 'description' => 'Controlled procedure to test a hypothesis.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 211, 'topic_id' => 2003, 'name' => 'Theory', 'description' => 'Well-substantiated explanation supported by extensive evidence.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 2.1 Carbohydrates (topic_id=2004)
            ['id' => 212, 'topic_id' => 2004, 'name' => 'Monosaccharides', 'description' => 'Simple sugars consisting of single sugar units.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 213, 'topic_id' => 2004, 'name' => 'Glucose', 'description' => 'Primary energy source for cells; a hexose monosaccharide.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 214, 'topic_id' => 2004, 'name' => 'Galactose', 'description' => 'A hexose monosaccharide found in milk sugar.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 215, 'topic_id' => 2004, 'name' => 'Fructose', 'description' => 'A hexose monosaccharide found in fruits.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 216, 'topic_id' => 2004, 'name' => 'Ribose', 'description' => 'A pentose sugar found in RNA.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 217, 'topic_id' => 2004, 'name' => 'Deoxyribose', 'description' => 'A pentose sugar found in DNA.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 218, 'topic_id' => 2004, 'name' => 'Disaccharides', 'description' => 'Sugars composed of two monosaccharide units.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 219, 'topic_id' => 2004, 'name' => 'Sucrose', 'description' => 'Glucose + fructose; common table sugar.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 220, 'topic_id' => 2004, 'name' => 'Lactose', 'description' => 'Glucose + galactose; milk sugar.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 221, 'topic_id' => 2004, 'name' => 'Maltose', 'description' => 'Glucose + glucose; malt sugar.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 222, 'topic_id' => 2004, 'name' => 'Polysaccharides', 'description' => 'Complex carbohydrates of many monosaccharide units.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 223, 'topic_id' => 2004, 'name' => 'Starch', 'description' => 'Energy storage polysaccharide in plants.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 224, 'topic_id' => 2004, 'name' => 'Glycogen', 'description' => 'Energy storage polysaccharide in animals.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 225, 'topic_id' => 2004, 'name' => 'Cellulose', 'description' => 'Structural polysaccharide in plant cell walls.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 2.2 Lipids (topic_id=2005)
            ['id' => 226, 'topic_id' => 2005, 'name' => 'Fatty Acids', 'description' => 'Carboxylic acids with long hydrocarbon chains.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 227, 'topic_id' => 2005, 'name' => 'Triglycerides', 'description' => 'Glycerol esterified with three fatty acids.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 228, 'topic_id' => 2005, 'name' => 'Saturated Fats', 'description' => 'Fats with single bonds between carbon atoms; solid at room temperature.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 229, 'topic_id' => 2005, 'name' => 'Unsaturated Fats', 'description' => 'Fats with one or more double bonds; liquid at room temperature.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 230, 'topic_id' => 2005, 'name' => 'Polyunsaturated Fats', 'description' => 'Fats with multiple double bonds in the carbon chain.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 231, 'topic_id' => 2005, 'name' => 'Importance of Lipids', 'description' => 'Energy storage, insulation, cell membrane structure and signaling.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 2.3 Proteins (topic_id=2006)
            ['id' => 232, 'topic_id' => 2006, 'name' => 'Amino Acids', 'description' => 'Building blocks of proteins with amino and carboxyl groups.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 233, 'topic_id' => 2006, 'name' => 'Protein Structure', 'description' => 'Primary, secondary, tertiary and quaternary levels of protein organization.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 234, 'topic_id' => 2006, 'name' => 'Physiological Roles', 'description' => 'Enzymes, hormones, antibodies and transport proteins.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 235, 'topic_id' => 2006, 'name' => 'Structural Roles', 'description' => 'Collagen, keratin, actin and tubulin as structural proteins.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 3.1 Cell Structure and Function (topic_id=2007)
            ['id' => 236, 'topic_id' => 2007, 'name' => 'Fluid Mosaic Model', 'description' => 'Dynamic model of cell membrane structure with mobile proteins.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 237, 'topic_id' => 2007, 'name' => 'Lipid Bilayer', 'description' => 'Double layer of phospholipids forming the membrane foundation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 238, 'topic_id' => 2007, 'name' => 'Plasma Membrane Asymmetry', 'description' => 'Unequal distribution of lipids and proteins across membrane leaflets.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 239, 'topic_id' => 2007, 'name' => 'Carbohydrate Surface Markers', 'description' => 'Glycoproteins and glycolipids for cell recognition and signaling.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 240, 'topic_id' => 2007, 'name' => 'Channel Proteins', 'description' => 'Transmembrane proteins forming pores for ion passage.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 241, 'topic_id' => 2007, 'name' => 'Carrier Proteins', 'description' => 'Proteins that bind and transport molecules across membranes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 242, 'topic_id' => 2007, 'name' => 'Membrane Enzymes', 'description' => 'Enzymes embedded in the membrane catalyzing specific reactions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 243, 'topic_id' => 2007, 'name' => 'Membrane Receptors', 'description' => 'Proteins that bind signaling molecules and trigger cellular responses.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 4.1 Cellular Respiration and Metabolites (topic_id=2008)
            ['id' => 244, 'topic_id' => 2008, 'name' => 'Polar Metabolites', 'description' => 'Water-soluble metabolites with charged or polar groups.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 245, 'topic_id' => 2008, 'name' => 'Nonpolar Metabolites', 'description' => 'Lipid-soluble metabolites lacking charged groups.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 246, 'topic_id' => 2008, 'name' => 'Glycolysis', 'description' => 'Anaerobic breakdown of glucose to pyruvate producing ATP.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 247, 'topic_id' => 2008, 'name' => 'TCA (Krebs) Cycle', 'description' => 'Aerobic mitochondrial pathway oxidizing acetyl-CoA to CO₂.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 248, 'topic_id' => 2008, 'name' => 'Phenylketonuria', 'description' => 'Metabolic disorder of phenylalanine accumulation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 249, 'topic_id' => 2008, 'name' => 'Type 1 Diabetes', 'description' => 'Autoimmune metabolic disorder of insulin deficiency.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 250, 'topic_id' => 2008, 'name' => 'Gaucher\'s Disease', 'description' => 'Lysosomal storage disorder of glucocerebroside accumulation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 5.1 Principles of Genetics (topic_id=2009)
            ['id' => 251, 'topic_id' => 2009, 'name' => 'DNA', 'description' => 'Deoxyribonucleic acid carrying genetic information.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 252, 'topic_id' => 2009, 'name' => 'RNA', 'description' => 'Ribonucleic acid involved in protein synthesis.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 253, 'topic_id' => 2009, 'name' => 'Genes', 'description' => 'Segments of DNA encoding functional products.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 254, 'topic_id' => 2009, 'name' => 'Chromosomes', 'description' => 'Structures of organized DNA and proteins.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 255, 'topic_id' => 2009, 'name' => 'Heredity', 'description' => 'Transmission of genetic traits from parents to offspring.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 5.2 Mendelian Genetics (topic_id=2010)
            ['id' => 256, 'topic_id' => 2010, 'name' => 'Mendel\'s Experiments', 'description' => 'Pea plant experiments establishing laws of inheritance.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 257, 'topic_id' => 2010, 'name' => 'Mendel\'s Findings', 'description' => 'Law of Segregation and Law of Independent Assortment.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 258, 'topic_id' => 2010, 'name' => 'Unitary Characters', 'description' => 'Traits controlled by single genes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 259, 'topic_id' => 2010, 'name' => 'Discrete Characteristics', 'description' => 'Distinct traits with clear alternative forms.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 6.1 Principles of Infectious Diseases (topic_id=2011)
            ['id' => 260, 'topic_id' => 2011, 'name' => 'Infection', 'description' => 'Invasion and multiplication of pathogens in the body.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 261, 'topic_id' => 2011, 'name' => 'Disease', 'description' => 'Abnormal condition affecting body structure or function.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 262, 'topic_id' => 2011, 'name' => 'Signs and Symptoms', 'description' => 'Objective and subjective indicators of disease.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 263, 'topic_id' => 2011, 'name' => 'Syndromes', 'description' => 'Groups of symptoms occurring together characterizing a condition.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 264, 'topic_id' => 2011, 'name' => 'Classification of Infectious Diseases', 'description' => 'Categorization by pathogen type, transmission and severity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 6.2 Pathogens and Disease Agents (topic_id=2012)
            ['id' => 265, 'topic_id' => 2012, 'name' => 'Bacterial Infections', 'description' => 'Diseases caused by pathogenic bacteria.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 266, 'topic_id' => 2012, 'name' => 'Viruses', 'description' => 'Acellular infectious agents requiring host cells for replication.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 267, 'topic_id' => 2012, 'name' => 'Plasmodium (Malaria)', 'description' => 'Protozoan parasite causing malaria transmitted by mosquitoes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 268, 'topic_id' => 2012, 'name' => 'Helminths', 'description' => 'Parasitic worms causing infectious diseases.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 6.3 Immune System and Defense (topic_id=2013)
            ['id' => 269, 'topic_id' => 2013, 'name' => 'Skin Barrier', 'description' => 'Physical barrier protecting against pathogen entry.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 270, 'topic_id' => 2013, 'name' => 'Low pH Defense', 'description' => 'Acidic environments inhibiting pathogen growth.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 271, 'topic_id' => 2013, 'name' => 'Lysozyme', 'description' => 'Enzyme breaking down bacterial cell walls as a defense.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 272, 'topic_id' => 2013, 'name' => 'Phagocytic White Blood Cells', 'description' => 'Cells that engulf and destroy pathogens.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 273, 'topic_id' => 2013, 'name' => 'Autoimmune Diseases', 'description' => 'Conditions where immune system attacks self-tissues.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 274, 'topic_id' => 2013, 'name' => 'Rheumatoid Arthritis', 'description' => 'Autoimmune disease affecting joints.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 275, 'topic_id' => 2013, 'name' => 'Lupus', 'description' => 'Systemic autoimmune disease affecting multiple organs.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 276, 'topic_id' => 2013, 'name' => 'Tumor Immunology', 'description' => 'Study of immune response against cancer cells.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 277, 'topic_id' => 2013, 'name' => 'Transplantation', 'description' => 'Transfer of tissues or organs between individuals.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 7.1 Principles of Taxonomy (topic_id=2014)
            ['id' => 278, 'topic_id' => 2014, 'name' => 'Operational Taxonomic Units (OTUs)', 'description' => 'Units used in numerical taxonomy for classification.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 7.2 Hierarchical Classification (topic_id=2015)
            ['id' => 279, 'topic_id' => 2015, 'name' => 'Species', 'description' => 'Most specific taxonomic rank; group of interbreeding organisms.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 280, 'topic_id' => 2015, 'name' => 'Genus', 'description' => 'Taxonomic rank grouping closely related species.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 281, 'topic_id' => 2015, 'name' => 'Family', 'description' => 'Taxonomic rank grouping related genera.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 282, 'topic_id' => 2015, 'name' => 'Order', 'description' => 'Taxonomic rank grouping related families.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 283, 'topic_id' => 2015, 'name' => 'Class', 'description' => 'Taxonomic rank grouping related orders.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 284, 'topic_id' => 2015, 'name' => 'Phylum', 'description' => 'Taxonomic rank grouping related classes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 285, 'topic_id' => 2015, 'name' => 'Kingdom', 'description' => 'Major taxonomic rank grouping related phyla.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 286, 'topic_id' => 2015, 'name' => 'Domain', 'description' => 'Highest taxonomic rank; Bacteria, Archaea and Eukarya.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 7.3 Binomial Nomenclature (topic_id=2016)
            ['id' => 287, 'topic_id' => 2016, 'name' => 'Linnaean System', 'description' => 'Two-part naming system using genus and species.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 288, 'topic_id' => 2016, 'name' => 'Nomenclatural Types', 'description' => 'Specimens serving as reference for species names.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 289, 'topic_id' => 2016, 'name' => 'Priority', 'description' => 'Rule that the earliest validly published name takes precedence.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 290, 'topic_id' => 2016, 'name' => 'Homonyms', 'description' => 'Identical names given to different taxa.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 291, 'topic_id' => 2016, 'name' => 'Tautonyms', 'description' => 'Scientific names where genus and species names are identical.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 292, 'topic_id' => 2016, 'name' => 'Synonyms', 'description' => 'Different scientific names for the same taxon.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 293, 'topic_id' => 2016, 'name' => 'Author Citations', 'description' => 'Names of scientists who first described a species.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 8.1 Basic Concepts of Ecology (topic_id=2017)
            ['id' => 294, 'topic_id' => 2017, 'name' => 'Ecology', 'description' => 'Study of interactions between organisms and their environment.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 295, 'topic_id' => 2017, 'name' => 'Environment', 'description' => 'Biotic and abiotic factors surrounding organisms.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 296, 'topic_id' => 2017, 'name' => 'Aquatic Ecosystems', 'description' => 'Water-based ecosystems including marine and freshwater.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 297, 'topic_id' => 2017, 'name' => 'Marine Ecosystems', 'description' => 'Saltwater ecosystems such as oceans and coral reefs.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 298, 'topic_id' => 2017, 'name' => 'Freshwater Ecosystems', 'description' => 'Inland water ecosystems such as lakes, rivers and ponds.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 299, 'topic_id' => 2017, 'name' => 'Terrestrial Ecosystems', 'description' => 'Land-based ecosystems such as forests and grasslands.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 300, 'topic_id' => 2017, 'name' => 'Biomes', 'description' => 'Major life zones characterized by climate and vegetation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 8.2 Energy Flow and Nutrient Cycling (topic_id=2018)
            ['id' => 301, 'topic_id' => 2018, 'name' => 'Food Chains', 'description' => 'Linear sequence of energy transfer between organisms.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 302, 'topic_id' => 2018, 'name' => 'Food Webs', 'description' => 'Interconnected network of food chains in an ecosystem.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 303, 'topic_id' => 2018, 'name' => 'Trophic Levels', 'description' => 'Feeding positions in a food chain or web.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 304, 'topic_id' => 2018, 'name' => 'Ecological Pyramids', 'description' => 'Graphical representations of trophic structure.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 305, 'topic_id' => 2018, 'name' => 'Productivity', 'description' => 'Rate of biomass production in an ecosystem.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 8.3 Conservation and Pollution (topic_id=2019)
            ['id' => 306, 'topic_id' => 2019, 'name' => 'Sustainable Resource Management', 'description' => 'Using resources without depleting them for future generations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 307, 'topic_id' => 2019, 'name' => 'Environmental Pollution', 'description' => 'Contamination of air, water and soil by harmful substances.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 308, 'topic_id' => 2019, 'name' => 'Health Effects of Pollution', 'description' => 'Impact of pollutants on human and ecosystem health.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 309, 'topic_id' => 2019, 'name' => 'Radiation Hazards', 'description' => 'Health risks from ionizing and non-ionizing radiation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 310, 'topic_id' => 2019, 'name' => 'Somatic Damage', 'description' => 'Radiation-induced damage to body cells.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 311, 'topic_id' => 2019, 'name' => 'Genetic Damage', 'description' => 'Radiation-induced mutations affecting germ cells.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 9.1 Biology in Agriculture (topic_id=2020)
            ['id' => 312, 'topic_id' => 2020, 'name' => 'Pest Control', 'description' => 'Methods to manage pests damaging crops.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 313, 'topic_id' => 2020, 'name' => 'Biological Control', 'description' => 'Using natural predators to control pests.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 314, 'topic_id' => 2020, 'name' => 'Genetically Modified Plants', 'description' => 'Crops with altered genetic material for improved traits.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 315, 'topic_id' => 2020, 'name' => 'Pest Resistance', 'description' => 'Genetic traits allowing plants to resist pests.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 316, 'topic_id' => 2020, 'name' => 'Selective Breeding', 'description' => 'Breeding organisms for desired genetic traits.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 9.2 Practical and Societal Applications (topic_id=2021)
            ['id' => 317, 'topic_id' => 2021, 'name' => 'Drosophila as a Model Organism', 'description' => 'Fruit fly used extensively in genetic research.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 318, 'topic_id' => 2021, 'name' => 'C. elegans as a Model Organism', 'description' => 'Nematode used in developmental and neurobiological research.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 319, 'topic_id' => 2021, 'name' => 'Forensic Science', 'description' => 'Application of biology in legal investigations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 320, 'topic_id' => 2021, 'name' => 'Bioterrorism', 'description' => 'Intentional use of biological agents to cause harm.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 321, 'topic_id' => 2021, 'name' => 'Biological Warfare', 'description' => 'Use of pathogens as weapons in armed conflict.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
