<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BioTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 11 (Introduction)
            ['id' => 2001, 'topic_name' => 'Meaning and Scope of Biology', 'chapter_id' => 11, 'course_id' => 10, 'description' => 'Definition, branches and importance of biology.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2002, 'topic_name' => 'Origin and Nature of Life', 'chapter_id' => 11, 'course_id' => 10, 'description' => 'Theories on the origin of life and characteristics of living things.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2003, 'topic_name' => 'Scientific Methods', 'chapter_id' => 11, 'course_id' => 10, 'description' => 'Steps and processes of scientific inquiry.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 12 (Biological Molecules)
            ['id' => 2004, 'topic_name' => 'Carbohydrates', 'chapter_id' => 12, 'course_id' => 10, 'description' => 'Monosaccharides, disaccharides and polysaccharides.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2005, 'topic_name' => 'Lipids', 'chapter_id' => 12, 'course_id' => 10, 'description' => 'Fatty acids, triglycerides and importance of lipids.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2006, 'topic_name' => 'Proteins', 'chapter_id' => 12, 'course_id' => 10, 'description' => 'Amino acids, protein structure and physiological roles.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 13 (Cell Biology and Membranes)
            ['id' => 2007, 'topic_name' => 'Cell Structure and Function', 'chapter_id' => 13, 'course_id' => 10, 'description' => 'Fluid mosaic model, membrane components and transport.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 14 (Metabolism)
            ['id' => 2008, 'topic_name' => 'Cellular Respiration and Metabolites', 'chapter_id' => 14, 'course_id' => 10, 'description' => 'Metabolic pathways including glycolysis, TCA cycle and metabolic disorders.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 15 (Genetics and Evolution)
            ['id' => 2009, 'topic_name' => 'Principles of Genetics', 'chapter_id' => 15, 'course_id' => 10, 'description' => 'DNA, RNA, genes, chromosomes and heredity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2010, 'topic_name' => 'Mendelian Genetics', 'chapter_id' => 15, 'course_id' => 10, 'description' => 'Mendel\'s experiments, findings and principles of inheritance.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 16 (Infection and Immunity)
            ['id' => 2011, 'topic_name' => 'Principles of Infectious Diseases', 'chapter_id' => 16, 'course_id' => 10, 'description' => 'Infection, disease, signs and classification of infectious diseases.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2012, 'topic_name' => 'Pathogens and Disease Agents', 'chapter_id' => 16, 'course_id' => 10, 'description' => 'Bacteria, viruses, plasmodium and helminths.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2013, 'topic_name' => 'Immune System and Defense', 'chapter_id' => 16, 'course_id' => 10, 'description' => 'Physical barriers, immune response, autoimmune diseases and tumor immunology.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 17 (Taxonomy and Classification)
            ['id' => 2014, 'topic_name' => 'Principles of Taxonomy', 'chapter_id' => 17, 'course_id' => 10, 'description' => 'Operational taxonomic units, phylogenetic classification and cladistics.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2015, 'topic_name' => 'Hierarchical Classification', 'chapter_id' => 17, 'course_id' => 10, 'description' => 'Taxonomic ranks from species to domain.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2016, 'topic_name' => 'Binomial Nomenclature', 'chapter_id' => 17, 'course_id' => 10, 'description' => 'Linnaean system, types, priority and naming conventions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 18 (Ecology and Conservation)
            ['id' => 2017, 'topic_name' => 'Basic Concepts of Ecology', 'chapter_id' => 18, 'course_id' => 10, 'description' => 'Ecology, environment, ecosystems and biomes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2018, 'topic_name' => 'Energy Flow and Nutrient Cycling', 'chapter_id' => 18, 'course_id' => 10, 'description' => 'Food chains, food webs, trophic levels and ecological pyramids.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2019, 'topic_name' => 'Conservation and Pollution', 'chapter_id' => 18, 'course_id' => 10, 'description' => 'Sustainable resource management, pollution and health effects.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 19 (Applied Biology)
            ['id' => 2020, 'topic_name' => 'Biology in Agriculture', 'chapter_id' => 19, 'course_id' => 10, 'description' => 'Pest control, GMOs, selective breeding and pest resistance.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2021, 'topic_name' => 'Practical and Societal Applications', 'chapter_id' => 19, 'course_id' => 10, 'description' => 'Model organisms, forensic science, bioterrorism and biological warfare.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
