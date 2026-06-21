<?php

namespace Database\Seeders;

use App\Models\StudyMaterial;
use App\Models\User;
use App\Models\Department;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Topic;
use App\Models\SubTopic;
use Illuminate\Database\Seeder;

class StudyMaterialSeeder extends Seeder
{
    public function run(): void
    {
        // Get a user to create materials
        $creator = User::where('role', 'admin')->first() ?? User::first();
        
        if (!$creator) {
            $this->command->warn('No user found. Skipping StudyMaterialSeeder.');
            return;
        }

        // Get curriculum data
        $department = Department::first();
        $course = Course::first();
        $chapter = Chapter::first();
        $topic = Topic::first();
        $subTopic = SubTopic::first();

        if (!$department) {
            $this->command->warn('No department found. Skipping StudyMaterialSeeder.');
            return;
        }

        // Sample short notes data structure
        // Files should be stored in: storage/app/public/study-materials/
        // Public access via: public/storage/study-materials/
        $shortNotes = [
            [
                'title' => 'Introduction to Biology - Key Concepts',
                'description' => 'Comprehensive short notes covering fundamental biology concepts including cell structure, organelles, and basic biological processes.',
                'type' => 'short_note',
                'material_type' => 'pdf',
                'file_path' => 'study-materials/intro-biology.pdf',
                'original_filename' => 'intro_biology_notes.pdf',
                'file_extension' => 'pdf',
                'file_size' => 2048576, // 2MB
                'department_id' => $department->id,
                'course_id' => $course?->id,
                'chapter_id' => $chapter?->id,
                'topic_id' => $topic?->id,
                'sub_topic_id' => $subTopic?->id,
                'content' => 'Biology is the study of living organisms. This document covers cell theory, structure of cells, and basic life processes.',
                'is_active' => true,
                'is_recommended' => true,
                'rating' => 4.5,
            ],
            [
                'title' => 'Chemistry Formulas Quick Reference',
                'description' => 'Quick reference guide for essential chemistry formulas and equations for exam preparation.',
                'type' => 'short_note',
                'material_type' => 'pdf',
                'file_path' => 'study-materials/chemistry-formulas.pdf',
                'original_filename' => 'chemistry_formulas.pdf',
                'file_extension' => 'pdf',
                'file_size' => 1048576, // 1MB
                'department_id' => $department->id,
                'course_id' => $course?->id,
                'chapter_id' => $chapter?->id,
                'topic_id' => $topic?->id,
                'content' => 'Essential chemistry formulas including stoichiometry, thermodynamics, and equilibrium equations.',
                'is_active' => true,
                'is_recommended' => true,
                'rating' => 4.8,
            ],
            [
                'title' => 'Physics Problem Solving Techniques',
                'description' => 'Step-by-step approaches to solving common physics problems with worked examples.',
                'type' => 'short_note',
                'material_type' => 'pdf',
                'file_path' => 'study-materials/physics-problem-solving.pdf',
                'original_filename' => 'physics_problem_solving.pdf',
                'file_extension' => 'pdf',
                'file_size' => 3072000, // 3MB
                'department_id' => $department->id,
                'course_id' => $course?->id,
                'chapter_id' => $chapter?->id,
                'topic_id' => $topic?->id,
                'content' => 'Problem-solving strategies for mechanics, electricity, magnetism, and waves.',
                'is_active' => true,
                'is_recommended' => false,
                'rating' => 4.2,
            ],
            [
                'title' => 'Mathematics Calculus Summary',
                'description' => 'Concise summary of calculus concepts including limits, derivatives, and integrals.',
                'type' => 'short_note',
                'material_type' => 'pdf',
                'file_path' => 'study-materials/calculus-summary.pdf',
                'original_filename' => 'calculus_summary.pdf',
                'file_extension' => 'pdf',
                'file_size' => 1572864, // 1.5MB
                'department_id' => $department->id,
                'course_id' => $course?->id,
                'chapter_id' => $chapter?->id,
                'topic_id' => $topic?->id,
                'content' => 'Calculus fundamentals: limits, differentiation rules, integration techniques, and applications.',
                'is_active' => true,
                'is_recommended' => true,
                'rating' => 4.7,
            ],
            [
                'title' => 'English Grammar Quick Notes',
                'description' => 'Quick reference for English grammar rules, tenses, and common mistakes to avoid.',
                'type' => 'short_note',
                'material_type' => 'pdf',
                'file_path' => 'study-materials/english-grammar.pdf',
                'original_filename' => 'english_grammar.pdf',
                'file_extension' => 'pdf',
                'file_size' => 524288, // 512KB
                'department_id' => $department->id,
                'course_id' => $course?->id,
                'chapter_id' => $chapter?->id,
                'topic_id' => $topic?->id,
                'content' => 'English grammar essentials: parts of speech, tenses, sentence structure, and common errors.',
                'is_active' => true,
                'is_recommended' => false,
                'rating' => 4.0,
            ],
            [
                'title' => 'History Timeline - Key Events',
                'description' => 'Timeline of major historical events with key dates and significance.',
                'type' => 'short_note',
                'material_type' => 'pdf',
                'file_path' => 'study-materials/history-timeline.pdf',
                'original_filename' => 'history_timeline.pdf',
                'file_extension' => 'pdf',
                'file_size' => 2621440, // 2.5MB
                'department_id' => $department->id,
                'course_id' => $course?->id,
                'chapter_id' => $chapter?->id,
                'topic_id' => $topic?->id,
                'content' => 'Major historical events from ancient civilizations to modern times with chronological organization.',
                'is_active' => true,
                'is_recommended' => true,
                'rating' => 4.3,
            ],
            [
                'title' => 'Geography Maps and Regions',
                'description' => 'Collection of maps and regional information for geography study.',
                'type' => 'short_note',
                'material_type' => 'pdf',
                'file_path' => 'study-materials/geography-maps.pdf',
                'original_filename' => 'geography_maps.pdf',
                'file_extension' => 'pdf',
                'file_size' => 4194304, // 4MB
                'department_id' => $department->id,
                'course_id' => $course?->id,
                'chapter_id' => $chapter?->id,
                'topic_id' => $topic?->id,
                'content' => 'Geographical maps, regional characteristics, climate zones, and demographic information.',
                'is_active' => true,
                'is_recommended' => false,
                'rating' => 4.1,
            ],
            [
                'title' => 'Economics Principles Summary',
                'description' => 'Summary of micro and macroeconomics principles with key diagrams.',
                'type' => 'short_note',
                'material_type' => 'pdf',
                'file_path' => 'study-materials/economics-principles.pdf',
                'original_filename' => 'economics_principles.pdf',
                'file_extension' => 'pdf',
                'file_size' => 1835008, // 1.75MB
                'department_id' => $department->id,
                'course_id' => $course?->id,
                'chapter_id' => $chapter?->id,
                'topic_id' => $topic?->id,
                'content' => 'Economics fundamentals: supply and demand, market structures, GDP, inflation, and fiscal policy.',
                'is_active' => true,
                'is_recommended' => true,
                'rating' => 4.6,
            ],
        ];

        foreach ($shortNotes as $note) {
            // Set creator ID
            $note['created_by'] = $creator->id;
            
            StudyMaterial::create($note);
        }

        $this->command->info('Study materials (short notes) seeded successfully.');
    }
}
