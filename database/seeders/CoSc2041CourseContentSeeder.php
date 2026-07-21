<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoSc2041CourseContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding CoSc2041 - Fundamentals of Database Systems content...');

        $course = Course::where('code', 'CoSc2041')->first();
        if (!$course) {
            $this->command->error('Course CoSc2041 not found. Run ComputerScienceCourseSeeder first.');
            return;
        }

        $chapters = [
            ['course_id' => $course->id, 'name' => 'Introduction to Database Systems', 'order_index' => 1, 'description' => 'Overview, file organization vs database approach, users, and characteristics.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Database System Architecture', 'order_index' => 2, 'description' => 'Data models, schemas, architecture, language, and DBMS classification.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Database Modeling', 'order_index' => 3, 'description' => 'ER model, EER model, and relational database model.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Functional Dependency and Normalization', 'order_index' => 4, 'description' => 'Functional dependencies and normalization forms.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Record Storage and Primary File Organization', 'order_index' => 5, 'description' => 'File operations, hashing, indexing, and B-tree structures.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Relational Algebra and Relational Calculus', 'order_index' => 6, 'description' => 'Relational algebra and calculus operations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'SQL Language', 'order_index' => 7, 'description' => 'SQL commands, queries, views, and constraints.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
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

        $topics = [
            // Chapter 1
            ['chapter_id' => $chapterMap[1], 'topic_name' => 'Overview', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[1], 'topic_name' => 'Basics of Database', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[1], 'topic_name' => 'File Organization versus Database Approach', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[1], 'topic_name' => 'Users and Actors of Database System', 'order_index' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[1], 'topic_name' => 'Characteristics of the Database Approach', 'order_index' => 5, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[1], 'topic_name' => 'Actors on the Scene', 'order_index' => 6, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 2
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Data Models, Schemas, and Instances', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Overview of Data Models', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Architecture and Data Independence', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Database Language and Interface', 'order_index' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Database System Environment', 'order_index' => 5, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Classification of DBMS', 'order_index' => 6, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 3
            ['chapter_id' => $chapterMap[3], 'topic_name' => 'Entity Relationship (ER) Model', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[3], 'topic_name' => 'Enhanced Entity Relationship (EER) Model', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[3], 'topic_name' => 'Relational Database Model', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 4
            ['chapter_id' => $chapterMap[4], 'topic_name' => 'Functional Dependency', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[4], 'topic_name' => 'Normal Forms', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 5
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Introduction', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Operations on Files', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Heap Files', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Sorted Files', 'order_index' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Hashing Techniques', 'order_index' => 5, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Index Structure for Files', 'order_index' => 6, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Single-Level Ordered Index', 'order_index' => 7, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Dynamic Multilevel Indexes', 'order_index' => 8, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Multiple Indexes', 'order_index' => 9, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 6
            ['chapter_id' => $chapterMap[6], 'topic_name' => 'Introduction', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[6], 'topic_name' => 'Relational Algebra', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[6], 'topic_name' => 'Relational Calculus', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 7
            ['chapter_id' => $chapterMap[7], 'topic_name' => 'Structured Query Language (SQL)', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[7], 'topic_name' => 'Data Types', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[7], 'topic_name' => 'SQL Commands', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[7], 'topic_name' => 'Basic Queries in SQL', 'order_index' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[7], 'topic_name' => 'Nested Queries', 'order_index' => 5, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[7], 'topic_name' => 'Views', 'order_index' => 6, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[7], 'topic_name' => 'Comments', 'order_index' => 7, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[7], 'topic_name' => 'Constraints', 'order_index' => 8, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($topics as $topic) {
            DB::table('topics')->updateOrInsert(
                ['chapter_id' => $topic['chapter_id'], 'topic_name' => $topic['topic_name']],
                $topic
            );
        }

        // Build topic map
        $topicRecords = DB::table('topics')
            ->whereIn('chapter_id', $chapterMap->values()->toArray())
            ->get();

        $topicMap = [];
        foreach ($topicRecords as $t) {
            $topicMap[$t->chapter_id . '_' . $t->topic_name] = $t->id;
        }

        $subtopics = [
            // Ch3 - ER Model
            ['topic_id' => $topicMap[$chapterMap[3] . '_Entity Relationship (ER) Model'], 'name' => 'High-level Conceptual Model', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Entity Relationship (ER) Model'], 'name' => 'Entities', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Entity Relationship (ER) Model'], 'name' => 'Attributes', 'sort_order' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Entity Relationship (ER) Model'], 'name' => 'Keys', 'sort_order' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Entity Relationship (ER) Model'], 'name' => 'Relationships', 'sort_order' => 5, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Entity Relationship (ER) Model'], 'name' => 'Associations', 'sort_order' => 6, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Entity Relationship (ER) Model'], 'name' => 'Constraints', 'sort_order' => 7, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Entity Relationship (ER) Model'], 'name' => 'ER Diagrams', 'sort_order' => 8, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Entity Relationship (ER) Model'], 'name' => 'Mapping ER Models to Relational Tables', 'sort_order' => 9, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Ch3 - EER Model
            ['topic_id' => $topicMap[$chapterMap[3] . '_Enhanced Entity Relationship (EER) Model'], 'name' => 'Inheritance', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Enhanced Entity Relationship (EER) Model'], 'name' => 'Union', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Enhanced Entity Relationship (EER) Model'], 'name' => 'Aggregation', 'sort_order' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Enhanced Entity Relationship (EER) Model'], 'name' => 'Association', 'sort_order' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Enhanced Entity Relationship (EER) Model'], 'name' => 'Mapping EER Model to Relational Model', 'sort_order' => 5, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Ch3 - Relational Database Model
            ['topic_id' => $topicMap[$chapterMap[3] . '_Relational Database Model'], 'name' => 'Relational Model Concepts', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Relational Database Model'], 'name' => 'Relational Constraints', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Relational Database Model'], 'name' => 'Relational Database Schemas', 'sort_order' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[3] . '_Relational Database Model'], 'name' => 'Relational Operations', 'sort_order' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Ch4 - Normal Forms
            ['topic_id' => $topicMap[$chapterMap[4] . '_Normal Forms'], 'name' => 'First Normal Form (1NF)', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[4] . '_Normal Forms'], 'name' => 'Second Normal Form (2NF)', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[4] . '_Normal Forms'], 'name' => 'Third Normal Form (3NF)', 'sort_order' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[4] . '_Normal Forms'], 'name' => 'Boyce-Codd Normal Form (BCNF)', 'sort_order' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Ch5 - Heap Files
            ['topic_id' => $topicMap[$chapterMap[5] . '_Heap Files'], 'name' => 'Files of Unordered Records', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Ch5 - Sorted Files
            ['topic_id' => $topicMap[$chapterMap[5] . '_Sorted Files'], 'name' => 'Files of Ordered Records', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Ch5 - Single-Level Ordered Index
            ['topic_id' => $topicMap[$chapterMap[5] . '_Single-Level Ordered Index'], 'name' => 'Types of Single-Level Ordered Index', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Ch5 - Dynamic Multilevel Indexes
            ['topic_id' => $topicMap[$chapterMap[5] . '_Dynamic Multilevel Indexes'], 'name' => 'B-Trees', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[5] . '_Dynamic Multilevel Indexes'], 'name' => 'B+ Trees', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Ch5 - Multiple Indexes
            ['topic_id' => $topicMap[$chapterMap[5] . '_Multiple Indexes'], 'name' => 'Indexes on Multiple Indexes', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Ch7 - SQL Commands
            ['topic_id' => $topicMap[$chapterMap[7] . '_SQL Commands'], 'name' => 'DDL', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[7] . '_SQL Commands'], 'name' => 'DML', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[7] . '_SQL Commands'], 'name' => 'TCL', 'sort_order' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[7] . '_SQL Commands'], 'name' => 'DCL', 'sort_order' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($subtopics as $subtopic) {
            DB::table('sub_topics')->updateOrInsert(
                ['topic_id' => $subtopic['topic_id'], 'name' => $subtopic['name']],
                $subtopic
            );
        }

        $this->command->info("CoSc2041: 7 chapters, " . count($topics) . " topics, " . count($subtopics) . " subtopics seeded successfully.");
    }
}
