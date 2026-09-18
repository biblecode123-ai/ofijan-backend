<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoSc2042CourseContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding CoSc2042 - Advanced Database Systems content...');

        $course = Course::where('code', 'CoSc2042')->first();
        if (!$course) {
            $this->command->error('Course CoSc2042 not found. Run ComputerScienceCourseSeeder first.');
            return;
        }

        $chapters = [
            ['course_id' => $course->id, 'name' => 'Concepts for Object-Oriented Databases', 'order_index' => 1, 'description' => 'Object-oriented concepts, identity, encapsulation, and type hierarchies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Query Processing and Optimization', 'order_index' => 2, 'description' => 'SQL translation, execution algorithms, heuristics, and cost-based optimization.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Transaction Processing Concepts', 'order_index' => 3, 'description' => 'Transactions, properties, schedules, recoverability, and serializability.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Concurrency Control Techniques', 'order_index' => 4, 'description' => 'Locking, timestamp ordering, multi-version, optimistic, and granularity control.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Database Recovery Techniques', 'order_index' => 5, 'description' => 'Backup, deferred/immediate update, shadow paging, ARIES, and multi-db recovery.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Database Security and Authorization', 'order_index' => 6, 'description' => 'Discretionary/mandatory access control, statistical database security.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $course->id, 'name' => 'Distributed Database Systems', 'order_index' => 7, 'description' => 'Distributed concepts, fragmentation, replication, and query processing.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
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
            ['chapter_id' => $chapterMap[1], 'topic_name' => 'Overview of Object-Oriented Concepts', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[1], 'topic_name' => 'Object Identity, Object Structure, and Type Constructors', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[1], 'topic_name' => 'Encapsulation of Operations, Methods, and Persistence', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[1], 'topic_name' => 'Type Hierarchies and Inheritance', 'order_index' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 2
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Translating SQL Queries into Relational Algebra', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Basic Algorithms for Executing Query Operations', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Using Heuristics in Query Optimization', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Using Selectivity and Cost Estimates in Query Optimization', 'order_index' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[2], 'topic_name' => 'Semantic Query Optimization', 'order_index' => 5, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 3
            ['chapter_id' => $chapterMap[3], 'topic_name' => 'Introduction', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[3], 'topic_name' => 'Transaction and System Concepts', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[3], 'topic_name' => 'Properties of Transactions', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[3], 'topic_name' => 'Schedules and Recoverability', 'order_index' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[3], 'topic_name' => 'Serializability of Schedules', 'order_index' => 5, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[3], 'topic_name' => 'Transaction Support in SQL', 'order_index' => 6, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 4
            ['chapter_id' => $chapterMap[4], 'topic_name' => 'Locking Techniques for Concurrency Control', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[4], 'topic_name' => 'Timestamp Ordering', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[4], 'topic_name' => 'Multi-version Concurrency Control Techniques', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[4], 'topic_name' => 'Validation (Optimistic) Concurrency Control Techniques', 'order_index' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[4], 'topic_name' => 'Granularity of Data Items and Multiple Granularity Locking', 'order_index' => 5, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[4], 'topic_name' => 'Using Locks for Concurrency Control in Indexes', 'order_index' => 6, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 5
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Backup and Recovery Concepts', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Recovery Based on Deferred Update', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Recovery Based on Immediate Update', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Shadow Paging', 'order_index' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'ARIES Recovery Algorithm', 'order_index' => 5, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[5], 'topic_name' => 'Recovery in Multi-database Systems', 'order_index' => 6, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 6
            ['chapter_id' => $chapterMap[6], 'topic_name' => 'Introduction to Database Security Issues', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[6], 'topic_name' => 'Discretionary Access Control', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[6], 'topic_name' => 'Mandatory Access Control', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[6], 'topic_name' => 'Statistical Database Security', 'order_index' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 7
            ['chapter_id' => $chapterMap[7], 'topic_name' => 'Distributed Database Concepts', 'order_index' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[7], 'topic_name' => 'Data Fragmentation, Replication, and Allocation Techniques', 'order_index' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[7], 'topic_name' => 'Types of Distributed Database Systems', 'order_index' => 3, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['chapter_id' => $chapterMap[7], 'topic_name' => 'Query Processing in Distributed Databases', 'order_index' => 4, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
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
            // Ch6 - Discretionary Access Control
            ['topic_id' => $topicMap[$chapterMap[6] . '_Discretionary Access Control'], 'name' => 'Granting Privileges', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['topic_id' => $topicMap[$chapterMap[6] . '_Discretionary Access Control'], 'name' => 'Revoking Privileges', 'sort_order' => 2, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Ch6 - Mandatory Access Control
            ['topic_id' => $topicMap[$chapterMap[6] . '_Mandatory Access Control'], 'name' => 'Multilevel Security', 'sort_order' => 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($subtopics as $subtopic) {
            DB::table('sub_topics')->updateOrInsert(
                ['topic_id' => $subtopic['topic_id'], 'name' => $subtopic['name']],
                $subtopic
            );
        }

        $this->command->info("CoSc2042: 7 chapters, " . count($topics) . " topics, " . count($subtopics) . " subtopics seeded successfully.");
    }
}
