<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdvancedDatabaseExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Advanced Database MCQ Worksheet for Exit Exam 2015...');

        // 1. Resolve or create Exit Exam Category
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'description' => 'University exit examinations',
                'status' => 'active',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Resolve or create Computer Science Department
        $departmentId = DB::table('departments')
            ->where('name', 'Computer Science')
            ->whereNull('deleted_at')
            ->value('id');

        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Computer Science',
                'abbreviation' => 'CS',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // 3. Create or update the Exam record
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Advanced Database MCQ Worksheet for Exit Exam 2015'],
            [
                'description' => 'Advanced Database Systems MCQ Worksheet for Exit Exam with detailed answers and explanations.',
                'academic_year' => '2015 E.C.',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 90,
                'is_active' => 1,
                'created_by' => $userId,
            ]
        );

        // 4. Topic resolution helper
        $topicCache = [];
        $getTopicId = function (string $topicName) use (&$topicCache) {
            if (isset($topicCache[$topicName])) {
                return $topicCache[$topicName];
            }
            $tId = DB::table('topics')->where('topic_name', $topicName)->value('id');
            if (!$tId) {
                $tId = DB::table('topics')->insertGetId([
                    'topic_name' => $topicName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $topicCache[$topicName] = $tId;
            return $tId;
        };

        // 5. 50 Questions Data Definition
        $questions = [
            [
                'part' => 'Database Security & SQL Injection',
                'text' => "Which security danger would you be most vulnerable to?",
                'options' => ['No problem', 'Loss of Integrity', 'Hackers have no means', 'SQL injection'],
                'answer' => 3, // D
                'explanation' => "SQL injection.",
            ],
            [
                'part' => 'Database Security & Access Control',
                'text' => "Which statement is used to remove the privilege from the user Abebe?",
                'options' => ['Remove update', 'Revoke update', 'Delete select', 'Grant update'],
                'answer' => 1, // B
                'explanation' => "Revoke update.",
            ],
            [
                'part' => 'Relational Algebra & Set Operations',
                'text' => "______ is eliminating duplication of tuples.",
                'options' => ['Selection', 'Projection', 'Rename', 'Set difference'],
                'answer' => 1, // B
                'explanation' => "Projection eliminates duplicates.",
            ],
            [
                'part' => 'Query Processing & Optimization',
                'text' => "The basic goal of query optimization is... what factors are evaluated?",
                'options' => ['Access cost', 'Storage cost', 'Computation cost', 'Communication cost', 'All'],
                'answer' => 4, // E
                'explanation' => "All.",
            ],
            [
                'part' => 'Transaction Management & Recoverability',
                'text' => "What kinds of recoverable schedules are associated with this scenario?",
                'options' => ['Cascading Schedule', 'Cascade less Schedule', 'Strict Schedule', 'Serializability'],
                'answer' => 1, // B
                'explanation' => "Cascadeless Schedule.",
            ],
            [
                'part' => 'Transaction Control & ACID',
                'text' => "What does rollback can do in the above statement?",
                'options' => ['Undo before commit', 'Clear transaction', 'Turn back', 'All', 'Nothing'],
                'answer' => 4, // E
                'explanation' => "Nothing (after commit).",
            ],
            [
                'part' => 'Distributed Database Systems',
                'text' => "Which one of the following is distributed database design strategies?",
                'options' => ['Fragmentation', 'Replication', 'Allocations', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Distributed Concurrency Control',
                'text' => "How can be managed concurrency control in distributed system?",
                'options' => ['Locking', 'Time stamping', 'Dead lock', 'A and B'],
                'answer' => 3, // D
                'explanation' => "A and B.",
            ],
            [
                'part' => 'Database Security & Privileges',
                'text' => "Which privileges should a user be given to log on to the Oracle server?",
                'options' => ['Grant option', 'Create Role Option', 'To', 'None'],
                'answer' => 3, // D
                'explanation' => "None (CREATE SESSION not listed).",
            ],
            [
                'part' => 'Database Recovery & Fault Tolerance',
                'text' => "Which one of the following is cause of transaction Failures?",
                'options' => ['Disk malfunction', 'Concurrency control', 'Transaction error', 'None', 'All'],
                'answer' => 4, // E
                'explanation' => "All.",
            ],
            [
                'part' => 'Distributed Database Systems',
                'text' => "Which one of the following is the disadvantage of distributed database?",
                'options' => ['Modularity', 'Security', 'Complexity', 'B and C', 'None'],
                'answer' => 3, // D
                'explanation' => "B and C.",
            ],
            [
                'part' => 'Transaction Management & Boundaries',
                'text' => "Which of the following depicts the transaction's boundary?",
                'options' => ['Begin & Active', 'Begin & End', 'Begin & Rollback', 'Begin & Abort'],
                'answer' => 1, // B
                'explanation' => "Begin & End.",
            ],
            [
                'part' => 'Transaction State Machine',
                'text' => "After a transaction begins to execute, it enters one of several states, the first of which is the ______ state.",
                'options' => ['Committed', 'Active', 'Aborted', 'Log'],
                'answer' => 1, // B
                'explanation' => "Active State.",
            ],
            [
                'part' => 'Concurrency Control & Granularity',
                'text' => "T1 and T2 cannot access the same database at the same time in a ______ level lock transaction.",
                'options' => ['Table', 'Disk', 'Database', 'Page'],
                'answer' => 2, // C
                'explanation' => "Database.",
            ],
            [
                'part' => 'ACID Properties',
                'text' => "______ is a transaction property that determines how transaction integrity is apparent to other users.",
                'options' => ['Atomicity', 'Consistency', 'Isolation', 'Durability'],
                'answer' => 2, // C
                'explanation' => "Isolation.",
            ],
            [
                'part' => 'Concurrency Control & 2PL',
                'text' => "Two-phase locking defines how transactions acquire and relinquish locks.",
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => "True.",
            ],
            [
                'part' => 'Concurrency Control Techniques',
                'text' => "Concurrency Control Techniques are which of the following?",
                'options' => ['Time stamping', 'Recovery', 'Locking', 'A & C'],
                'answer' => 3, // D
                'explanation' => "A & C.",
            ],
            [
                'part' => 'Serializability & Conflicts',
                'text' => "Which determines Serializability conflicting action?",
                'options' => ['Different transaction', 'Same data item X', 'At least one write', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Deadlock Prevention & Timestamps',
                'text' => "In ______ scheme, the older transaction rolls back the younger transaction and reschedules it.",
                'options' => ['wait/die', 'wound/wait', 'Cascading Scheduling'],
                'answer' => 1, // B
                'explanation' => "wound/wait.",
            ],
            [
                'part' => 'Schedule Analysis & Serializability',
                'text' => "Consider this schedule: S: R1(A), W2(A), Commit2, W1(A), W3(A), Commit3, Commit1. Which statement is correct?",
                'options' => ['View serializable and strict recoverable', 'Non-serializable and strict recoverable', 'Non-serializable and not strict', 'Serializable and not strict'],
                'answer' => 0, // A
                'explanation' => "View serializable and strict recoverable.",
            ],
            [
                'part' => 'Concurrency Control & Transactions',
                'text' => "The term ______ refers to the process of handling several operations in a database without them interfering.",
                'options' => ['Transaction', 'Concurrency control', 'Database recovery', 'Database security'],
                'answer' => 1, // B
                'explanation' => "Concurrency control.",
            ],
            [
                'part' => 'Database Recovery & ARIES',
                'text' => "Which is the basis of ARIES recovery algorithm?",
                'options' => ['Undo phase', 'Redo phase', 'Analysis phase', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Concurrency Anomalies',
                'text' => "This is referred to as ______ Problems Caused by Concurrency.",
                'options' => ['Lost Update', 'Uncommitted dependency', 'Inconsistency analysis'],
                'answer' => 2, // C
                'explanation' => "Inconsistency analysis.",
            ],
            [
                'part' => 'Deadlock Conditions',
                'text' => "Which is likely to result in a deadlock?",
                'options' => ['Mutual exclusion', 'Circular Wait', 'Hold and Wait', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Database Recovery',
                'text' => "______ is the process of restoring the database to a correct state in the event of a failure.",
                'options' => ['Database Concurrency', 'Database recovery'],
                'answer' => 1, // B
                'explanation' => "Database recovery.",
            ],
            [
                'part' => 'Distributed Database Design',
                'text' => "Which is distributed database design strategies?",
                'options' => ['Fragmentation', 'Replication', 'Allocations', 'All', 'None'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Distributed Concurrency',
                'text' => "How can be managed concurrency control in distributed system?",
                'options' => ['Locking', 'Time stamping', 'Dead lock', 'A and B', 'A and C'],
                'answer' => 3, // D
                'explanation' => "A and B.",
            ],
            [
                'part' => 'Multimedia Databases',
                'text' => "Which is failed under multimedia data?",
                'options' => ['Image', 'Video', 'Audio', 'All', 'None'],
                'answer' => 4, // E
                'explanation' => "None.",
            ],
            [
                'part' => 'Database Security & Authorization',
                'text' => "Which privileges should a user be given to log on to the Oracle server?",
                'options' => ['Grant option', 'Create Role Option', 'To', 'None'],
                'answer' => 3, // D
                'explanation' => "None.",
            ],
            [
                'part' => 'Transaction Failures',
                'text' => "Which is cause of transaction Failures?",
                'options' => ['Disk malfunction', 'Concurrency control', 'Transaction error', 'None', 'All'],
                'answer' => 4, // E
                'explanation' => "All.",
            ],
            [
                'part' => 'Transaction Types',
                'text' => "The DB operation in a transaction to update the DB is a good example of",
                'options' => ['Write Transaction', 'Begin Transaction', 'Read only Transaction', 'none'],
                'answer' => 0, // A
                'explanation' => "Write Transaction.",
            ],
            [
                'part' => 'Serializability Theory',
                'text' => "If a schedule is not conflict serializable, it is not possible for there to be an equivalent serial schedule.",
                'options' => ['TRUE', 'FALSE'],
                'answer' => 0, // A
                'explanation' => "TRUE.",
            ],
            [
                'part' => 'Distributed Database Systems',
                'text' => "Which is the disadvantage of distributed database?",
                'options' => ['Modularity', 'Security', 'Complexity', 'All', 'None'],
                'answer' => 1, // B
                'explanation' => "Security and Complexity.",
            ],
            [
                'part' => 'Query Optimization',
                'text' => "The process of determining the best approach for processing a query is known as",
                'options' => ['Query processing', 'Query Optimization', 'Query Cost', 'Query Management'],
                'answer' => 1, // B
                'explanation' => "Query Optimization.",
            ],
            [
                'part' => 'Relational Algebra & Set Theory',
                'text' => "Which is not a relational algebraic operation that does not form the set theory?",
                'options' => ['UNION', 'INTERSECTION', 'CARTESIAN PRODUCT', 'SELECT'],
                'answer' => 3, // D
                'explanation' => "SELECT.",
            ],
            [
                'part' => 'Relational Algebra Operators',
                'text' => "Which is the symbol used to denote the SELECT operation?",
                'options' => ['Sigma', 'Rho', 'Pi'],
                'answer' => 0, // A
                'explanation' => "Sigma (σ).",
            ],
            [
                'part' => 'Relational Algebra & Cartesian Product',
                'text' => "What will be the number of columns of CARTESIAN PRODUCT if relations have 5 and 7 columns?",
                'options' => ['5', '12', '35', 'None'],
                'answer' => 1, // B
                'explanation' => "5+7 = 12.",
            ],
            [
                'part' => 'NoSQL & Document Databases',
                'text' => "The ______ operations are used to add new documents into the collection.",
                'options' => ['Read', 'Update', 'Create', 'None'],
                'answer' => 2, // C
                'explanation' => "Create.",
            ],
            [
                'part' => 'Concurrency Control & Lock Modes',
                'text' => "A ______ on a data item can either have locked or unlocked states.",
                'options' => ['Binary lock', 'Shared Lock', 'None'],
                'answer' => 0, // A
                'explanation' => "Binary lock.",
            ],
            [
                'part' => 'Serializability Theory',
                'text' => "If all transactions are read-only transactions, then every schedule will be serializable schedules.",
                'options' => ['TRUE', 'FALSE'],
                'answer' => 0, // A
                'explanation' => "TRUE.",
            ],
            [
                'part' => 'Database Security & Cryptography',
                'text' => "The process of converting data into an unreadable format is known as",
                'options' => ['Encryption', 'Decryption', 'Authentication', 'Authorization'],
                'answer' => 0, // A
                'explanation' => "Encryption.",
            ],
            [
                'part' => 'Distributed Database Systems',
                'text' => "A distributed database has which advantage over a centralized database?",
                'options' => ['Software cost', 'Software complexity', 'Slow Response', 'Modular growth'],
                'answer' => 3, // D
                'explanation' => "Modular growth.",
            ],
            [
                'part' => 'Distributed Database Architecture',
                'text' => "A distributed database is which of the following?",
                'options' => ['Single logical database spread to multiple locations', 'Loose collection of files spread to multiple locations', 'Single logical database limited to one location', 'Loose collection of files limited to one location'],
                'answer' => 0, // A
                'explanation' => "Single logical database spread across locations.",
            ],
            [
                'part' => 'Database History & Data Models',
                'text' => "Which is the oldest database model?",
                'options' => ['Hierarchical', 'Network', 'Relational', 'Object Oriented'],
                'answer' => 0, // A
                'explanation' => "Hierarchical.",
            ],
            [
                'part' => 'Relational Query Languages',
                'text' => "Procedural language among the following is",
                'options' => ['Domain relational calculus', 'Tuple relational calculus', 'Relational algebra', 'Query language'],
                'answer' => 2, // C
                'explanation' => "Relational algebra.",
            ],
            [
                'part' => 'Database Storage & Content',
                'text' => "Which type of data can be stored in the database?",
                'options' => ['Image oriented', 'Text, files', 'Audio or video', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Transaction State Lifecycle',
                'text' => "A transaction goes into an ______ state immediately after it starts execution.",
                'options' => ['Active', 'Commit', 'Partially commit', 'Begin'],
                'answer' => 0, // A
                'explanation' => "Active.",
            ],
            [
                'part' => 'Concurrency Anomalies',
                'text' => "______ is Potential Problems Caused By Concurrency which occurs when a transaction reads several values but a second transaction updates some.",
                'options' => ['Lost update', 'Temporary update', 'Inconsistent analysis', 'Dirty read'],
                'answer' => 2, // C
                'explanation' => "Inconsistent analysis.",
            ],
            [
                'part' => 'Deadlock Handling Strategies',
                'text' => "Which is true about handling of deadlock?",
                'options' => ['Low probability → detection', 'High probability → prevention', 'Response time not high → avoidance', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Database Recovery & ARIES',
                'text' => "In ARIES recovery Algorithm which phase is determine Undo transaction?",
                'options' => ['Redo Pass', 'Undo pass', 'Analysis pass'],
                'answer' => 1, // B
                'explanation' => "Undo pass.",
            ],
        ];

        // 6. Idempotent Question & Option Insertion in Transaction
        DB::beginTransaction();
        try {
            // Remove previous questions for this specific exam
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $order = 1;
            $labels = ['a', 'b', 'c', 'd', 'e'];

            foreach ($questions as $q) {
                $topicId = $getTopicId($q['part']);
                $correctIdx = $q['answer'];
                $correctText = $q['options'][$correctIdx] ?? ($q['options'][0] ?? '');

                $qId = DB::table('questions')->insertGetId([
                    'topic_id' => $topicId,
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'answer' => $correctText,
                    'explanation' => $q['explanation'],
                    'points' => 1,
                    'approved' => 1,
                    'created_by' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $i => $optText) {
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_label' => $labels[$i] ?? null,
                        'option_text' => $optText,
                        'is_correct' => ($i === $correctIdx) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $qId,
                    'order_number' => $order++,
                    'points' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for Advanced Database MCQ Worksheet for Exit Exam 2015 (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

