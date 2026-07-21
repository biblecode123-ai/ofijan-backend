<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoSc1012CourseContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding CoSc1012 - Computer Programming content...');

        $course = Course::where('code', 'CoSc1012')->first();
        if (!$course) {
            $this->command->error('Course CoSc1012 not found. Run ComputerScienceCourseSeeder first.');
            return;
        }

        // Chapters
        $chapters = [
            ['course_id' => $course->id, 'name' => 'Introduction', 'order_index' => 1, 'description' => 'Introduction to programming and problem solving techniques.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Basics of Programming', 'order_index' => 2, 'description' => 'Program structure, components, data types, variables, constants, and operators.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Control Statements', 'order_index' => 3, 'description' => 'Conditional and loop statements for program flow control.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Functions and Passing Arguments', 'order_index' => 4, 'description' => 'Function definition, declaration, and argument passing mechanisms.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Arrays, Pointers and Strings', 'order_index' => 5, 'description' => 'Arrays, pointers, and string handling in C++.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Structure', 'order_index' => 6, 'description' => 'Structure definition, variables, and access.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'File', 'order_index' => 7, 'description' => 'File and file management operations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($chapters as $chapter) {
            DB::table('chapters')->updateOrInsert(
                ['course_id' => $chapter['course_id'], 'order_index' => $chapter['order_index']],
                $chapter
            );
        }

        $chapterMap = DB::table('chapters')
            ->where('course_id', $course->id)
            ->pluck('id', 'order_index');

        // Topics
        $topics = [
            // Chapter 1: Introduction
            ['chapter_id' => $chapterMap[1], 'topic_name' => 'Introduction to Programming', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[1], 'topic_name' => 'Problem Solving Techniques', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 2: Basics of Programming
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Structure of a Program', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'C++ IDE', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Sample Program', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Program Components', 'order_index' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Data Types', 'order_index' => 5, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Variables', 'order_index' => 6, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Constants', 'order_index' => 7, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Operators', 'order_index' => 8, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 3: Control Statements
            ['chapter_id' => $chapterMap[3], 'topic_name' => 'Conditional Statements', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[3], 'topic_name' => 'Loop Statements', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 4: Functions and Passing Arguments
            ['chapter_id' => $chapterMap[4], 'topic_name' => 'Functions', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[4], 'topic_name' => 'Passing Arguments', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 5: Arrays, Pointers and Strings
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Arrays', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Pointers', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Strings', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 6: Structure
            ['chapter_id' => $chapterMap[6], 'topic_name' => 'Structure Definition', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[6], 'topic_name' => 'Structure Variables', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 7: File
            ['chapter_id' => $chapterMap[7], 'topic_name' => 'File Management', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($topics as $topic) {
            DB::table('topics')->updateOrInsert(
                ['chapter_id' => $topic['chapter_id'], 'topic_name' => $topic['topic_name']],
                $topic
            );
        }

        // Get topic IDs by (chapter_id, topic_name)
        $topicRecords = DB::table('topics')
            ->where('chapter_id', 'IN', $chapterMap->values()->toArray())
            ->get();

        $topicMap = [];
        foreach ($topicRecords as $t) {
            $topicMap[$t->chapter_id . '_' . $t->topic_name] = $t->id;
        }

        // Subtopics
        $subtopics = [
            // Problem Solving Techniques
            ['topic_id' => $topicMap[$chapterMap[1] . '_Problem Solving Techniques'], 'name' => 'Flowchart', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[1] . '_Problem Solving Techniques'], 'name' => 'Pseudocode', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[1] . '_Problem Solving Techniques'], 'name' => 'Algorithms', 'sort_order' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Program Components
            ['topic_id' => $topicMap[$chapterMap[2] . '_Program Components'], 'name' => 'Keywords', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[2] . '_Program Components'], 'name' => 'Identifiers', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[2] . '_Program Components'], 'name' => 'Inputs', 'sort_order' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[2] . '_Program Components'], 'name' => 'Outputs', 'sort_order' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[2] . '_Program Components'], 'name' => 'Comments', 'sort_order' => 5, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[2] . '_Program Components'], 'name' => 'Parts of a Program', 'sort_order' => 6, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Operators
            ['topic_id' => $topicMap[$chapterMap[2] . '_Operators'], 'name' => 'Assignment Operators', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[2] . '_Operators'], 'name' => 'Compound Assignment Operators', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[2] . '_Operators'], 'name' => 'Arithmetic Operators', 'sort_order' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[2] . '_Operators'], 'name' => 'Relational Operators', 'sort_order' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[2] . '_Operators'], 'name' => 'Increment and Decrement Operators', 'sort_order' => 5, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[2] . '_Operators'], 'name' => 'Infix and Postfix Types', 'sort_order' => 6, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[2] . '_Operators'], 'name' => 'Operator Precedence', 'sort_order' => 7, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Conditional Statements
            ['topic_id' => $topicMap[$chapterMap[3] . '_Conditional Statements'], 'name' => 'If...Else Statement', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Conditional Statements'], 'name' => 'If...Else If...Else Statement', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Conditional Statements'], 'name' => 'Switch Statement', 'sort_order' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Loop Statements
            ['topic_id' => $topicMap[$chapterMap[3] . '_Loop Statements'], 'name' => 'For Loop', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Loop Statements'], 'name' => 'While Loop', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Loop Statements'], 'name' => 'Do...While Loop', 'sort_order' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Functions
            ['topic_id' => $topicMap[$chapterMap[4] . '_Functions'], 'name' => 'Definition of Function', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[4] . '_Functions'], 'name' => 'Declaration of Function', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Passing Arguments
            ['topic_id' => $topicMap[$chapterMap[4] . '_Passing Arguments'], 'name' => 'Pass by Value', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[4] . '_Passing Arguments'], 'name' => 'Pass by Reference', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Arrays
            ['topic_id' => $topicMap[$chapterMap[5] . '_Arrays'], 'name' => 'One-Dimensional Array', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[5] . '_Arrays'], 'name' => 'Multi-Dimensional Array', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Pointers
            ['topic_id' => $topicMap[$chapterMap[5] . '_Pointers'], 'name' => 'Address and Pointer', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[5] . '_Pointers'], 'name' => 'Pointer and Array', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[5] . '_Pointers'], 'name' => 'Pointer and Function', 'sort_order' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Strings
            ['topic_id' => $topicMap[$chapterMap[5] . '_Strings'], 'name' => 'Pointer and String', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Structure Definition
            ['topic_id' => $topicMap[$chapterMap[6] . '_Structure Definition'], 'name' => 'Specifying Simple Structure', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Structure Variables
            ['topic_id' => $topicMap[$chapterMap[6] . '_Structure Variables'], 'name' => 'Defining a Structure Variable', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[6] . '_Structure Variables'], 'name' => 'Accessing Structure Variable', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // File Management
            ['topic_id' => $topicMap[$chapterMap[7] . '_File Management'], 'name' => 'File and File Management', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($subtopics as $subtopic) {
            DB::table('sub_topics')->updateOrInsert(
                ['topic_id' => $subtopic['topic_id'], 'name' => $subtopic['name']],
                $subtopic
            );
        }

        $this->command->info("CoSc1012: 7 chapters, " . count($topics) . " topics, " . count($subtopics) . " subtopics seeded successfully.");
    }
}
