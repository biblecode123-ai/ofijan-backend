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
            ->where('topic_name', 'Computer Science')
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
            // Question 1
            [
                'part' => 'Database Security & SQL Injection',
                'text' => 'Assume you\'re a database administrator of an organization, and you\'re working on a website that connects to a sales database where SQL queries are directly concatenated into backend scripts. Which security vulnerability is the system most exposed to?',
                'options' => [
                    'No problem, as long as the SQL server is password-protected.',
                    'Loss of physical data integrity on secondary storage.',
                    'Hackers do not have means of accessing underlying SQL.',
                    'There is a high risk that malicious users will execute SQL Injection attacks.'
                ],
                'answer' => 3, // D
                'explanation' => 'SQL Injection occurs when untrusted user input is directly concatenated into dynamic SQL queries without parameterized statements or prepared queries.',
            ],
            // Question 2
            [
                'part' => 'Database Security & Access Control',
                'text' => 'Which of the following SQL statements is used to remove an existing permission from user Abebe?',
                'options' => [
                    'REMOVE UPDATE ON DEPARTMENT FROM Abebe;',
                    'REVOKE UPDATE ON EMPLOYEE FROM Abebe;',
                    'DELETE SELECT ON DEPARTMENT FROM Abebe;',
                    'GRANT UPDATE ON EMPLOYEE FROM Abebe;'
                ],
                'answer' => 1, // B
                'explanation' => 'The `REVOKE` statement is the Data Control Language (DCL) command used to remove granted privileges from a database user or role.',
            ],
            // Question 3
            [
                'part' => 'Relational Algebra & Set Operations',
                'text' => 'In relational algebra, which fundamental operation extracts specified attribute columns and eliminates duplicate tuples from the resulting relation?',
                'options' => ['Selection (σ)', 'Projection (π)', 'Rename (ρ)', 'Set Difference (-)'],
                'answer' => 1, // B
                'explanation' => 'Projection (π) projects specified columns vertically and removes duplicate rows to satisfy mathematical set properties in relational algebra.',
            ],
            // Question 4
            [
                'part' => 'Query Processing & Optimization',
                'text' => 'What cost factors are evaluated by the query optimizer when calculating the execution cost of a query evaluation plan?',
                'options' => [
                    'Secondary storage block access / I/O cost',
                    'Memory buffer and temporary disk storage cost',
                    'CPU computation and comparison cost',
                    'Communication and network transfer cost in distributed environments',
                    'All of the above'
                ],
                'answer' => 4, // E
                'explanation' => 'The query optimizer estimates total cost using secondary storage I/O, memory usage, CPU processing cycles, and network transfer latency.',
            ],
            // Question 5
            [
                'part' => 'Transaction Management & Recoverability',
                'text' => 'If a transaction Tj reads a value written by another active transaction Ti, Tj must delay its commit until after Ti commits. What class of schedules enforces this guarantee to prevent cascading aborts?',
                'options' => ['Cascading Schedule', 'Cascadeless Schedule', 'Strict Schedule', 'Non-serializable Schedule'],
                'answer' => 1, // B
                'explanation' => 'A Cascadeless Schedule ensures that transactions only read data items committed by other transactions, preventing cascading rollbacks.',
            ],
            // Question 6
            [
                'part' => 'Transaction Control & ACID',
                'text' => 'Consider the execution sequence: `COMMIT; ROLLBACK;`. What effect does the subsequent ROLLBACK have on the previously committed transaction?',
                'options' => [
                    'It undoes the modifications made before COMMIT.',
                    'It clears the transaction log history.',
                    'It rolls back the database to the previous day.',
                    'It cancels both commands.',
                    'It does nothing, because committed transactions are permanently persisted.'
                ],
                'answer' => 4, // E
                'explanation' => 'Once a `COMMIT` completes, durability guarantees that modifications are permanent; a subsequent `ROLLBACK` has no effect on committed transactions.',
            ],
            // Question 7
            [
                'part' => 'Distributed Database Systems',
                'text' => 'Which of the following are fundamental design strategies in distributed database architecture?',
                'options' => ['Data Fragmentation', 'Data Replication', 'Data Allocation', 'All of the above'],
                'answer' => 3, // D
                'explanation' => 'Distributed database design comprises Data Fragmentation (horizontal/vertical), Data Replication (full/partial), and Data Allocation across network nodes.',
            ],
            // Question 8
            [
                'part' => 'Distributed Concurrency Control',
                'text' => 'How is concurrency control managed in distributed database systems across multiple network sites?',
                'options' => [
                    'By applying distributed 2PL locking protocols with centralized or distributed lock managers',
                    'By using global distributed timestamp ordering protocols',
                    'By allowing deadlocks without detection',
                    'Both A and B are standard distributed concurrency control techniques'
                ],
                'answer' => 3, // D
                'explanation' => 'Distributed systems use distributed locking (e.g. 2PC with lock managers) and distributed timestamp ordering mechanisms.',
            ],
            // Question 9
            [
                'part' => 'Database Security & Privileges',
                'text' => 'Which system privilege must be granted to an Oracle database user account to enable them to establish a connection session?',
                'options' => ['GRANT OPTION', 'CREATE ROLE', 'CONNECT ALL', 'CREATE SESSION (None of the other options)'],
                'answer' => 3, // D
                'explanation' => 'In Oracle, the `CREATE SESSION` system privilege is mandatory for any user to log in to the database instance.',
            ],
            // Question 10
            [
                'part' => 'Database Recovery & Fault Tolerance',
                'text' => 'Which of the following are valid causes of database transaction and system failures?',
                'options' => [
                    'Physical secondary storage / disk head crash',
                    'Concurrency control aborts due to deadlock resolution',
                    'Logical transaction calculation or application programming errors',
                    'All of the above'
                ],
                'answer' => 3, // D
                'explanation' => 'Failures can be hardware media errors, system crashes, concurrency aborts (deadlocks), or software/logical transaction exceptions.',
            ],
            // Question 11
            [
                'part' => 'Distributed Database Systems',
                'text' => 'Which of the following are recognized challenges and disadvantages of Distributed Database Systems compared to centralized databases?',
                'options' => [
                    'Increased architectural and software complexity',
                    'Higher security vulnerabilities across communication networks',
                    'Complex synchronization overhead for replicated data',
                    'All of the above are disadvantages'
                ],
                'answer' => 3, // D
                'explanation' => 'Distributed databases introduce complexity in query optimization, multi-site transaction management, network security, and replica consistency.',
            ],
            // Question 12
            [
                'part' => 'Transaction Management & Boundaries',
                'text' => 'Which keywords explicitly mark the boundary of an atomic database transaction in SQL?',
                'options' => ['BEGIN TRANSACTION and COMMIT / ROLLBACK', 'BEGIN and ACTIVE', 'OPEN and CLOSE', 'START and LOG'],
                'answer' => 0, // A
                'explanation' => 'Transactions start with `BEGIN TRANSACTION` and terminate at their boundary with either `COMMIT` (success) or `ROLLBACK` (abort).',
            ],
            // Question 13
            [
                'part' => 'Transaction State Machine',
                'text' => 'Immediately after a transaction begins execution and issues read or write instructions, what state does it enter?',
                'options' => ['Committed State', 'Active State', 'Partially Committed State', 'Terminated State'],
                'answer' => 1, // B
                'explanation' => 'The `Active` state is the initial execution state where transaction operations are being executed.',
            ],
            // Question 14
            [
                'part' => 'Concurrency Control & Granularity',
                'text' => 'If two concurrent transactions T1 and T2 cannot access any tables in the same database simultaneously, which lock granularity is in effect?',
                'options' => ['Table-level lock', 'Disk-level lock', 'Database-level lock', 'Page-level lock'],
                'answer' => 2, // C
                'explanation' => 'Database-level locking locks the entire database instance, serializing all transaction access across all tables.',
            ],
            // Question 15
            [
                'part' => 'ACID Properties',
                'text' => 'Which ACID property guarantees that intermediate state modifications of an active transaction remain invisible to other concurrent transactions?',
                'options' => ['Atomicity', 'Consistency', 'Isolation', 'Durability'],
                'answer' => 2, // C
                'explanation' => 'Isolation prevents concurrent transactions from seeing each other\'s uncommitted modifications.',
            ],
            // Question 16
            [
                'part' => 'Concurrency Control & 2PL',
                'text' => 'The Two-Phase Locking (2PL) protocol requires transactions to acquire all needed locks in a growing phase before releasing any locks in a shrinking phase.',
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => '2PL defines a Growing Phase (locks may be acquired but not released) and a Shrinking Phase (locks may be released but not acquired).',
            ],
            // Question 17
            [
                'part' => 'Concurrency Control Techniques',
                'text' => 'Which of the following are primary techniques used to enforce serializability in DBMS concurrency control?',
                'options' => ['Lock-based protocols (e.g. 2PL)', 'Timestamp ordering protocols', 'Optimistic concurrency control (Validation phase)', 'All of the above'],
                'answer' => 3, // D
                'explanation' => 'Concurrency control techniques include Two-Phase Locking, Timestamp Ordering, Multiversion Concurrency Control (MVCC), and Optimistic validation.',
            ],
            // Question 18
            [
                'part' => 'Serializability & Conflicts',
                'text' => 'Two operations O1 and O2 belonging to a schedule are in conflict if and only if:',
                'options' => [
                    'They belong to different transactions',
                    'They access the exact same data item X',
                    'At least one of the two operations is a write operation (W(X))',
                    'All of the above conditions are satisfied'
                ],
                'answer' => 3, // D
                'explanation' => 'Conflict serializability requires that the operations belong to different transactions, access the same item, and at least one modifies the data.',
            ],
            // Question 19
            [
                'part' => 'Deadlock Prevention & Timestamps',
                'text' => 'In the Wound-Wait deadlock prevention scheme based on timestamps, what happens when an older transaction Ti requests a data item held by a younger transaction Tj?',
                'options' => [
                    'Ti is forced to wait indefinitely',
                    'Ti wounds (preempts and rolls back) Tj, allowing Ti to proceed immediately',
                    'Ti dies and aborts',
                    'Tj completes without interruption'
                ],
                'answer' => 1, // B
                'explanation' => 'In Wound-Wait, if Older requests item from Younger: Older wounds Younger (preemption rollback). If Younger requests from Older: Younger waits.',
            ],
            // Question 20
            [
                'part' => 'Schedule Analysis & Serializability',
                'text' => 'Consider schedule S: `R1(A), W2(A), Commit2, W1(A), W3(A), Commit3, Commit1`. Which statement correctly describes this schedule?',
                'options' => [
                    'The schedule is View Serializable and Strict Recoverable.',
                    'The schedule is non-serializable and non-recoverable.',
                    'The schedule contains cascading dirty read aborts.',
                    'The schedule cannot be executed under WAL.'
                ],
                'answer' => 0, // A
                'explanation' => 'The schedule satisfies view equivalence with serial execution T2 -> T1 -> T3 and complies with strict recoverability.',
            ],
            // Question 21
            [
                'part' => 'Concurrency Control & Transactions',
                'text' => 'The DBMS subsystem responsible for coordinating simultaneous database operations without letting them interfere with one another is:',
                'options' => ['Buffer Manager', 'Concurrency Control Manager', 'Query Optimizer', 'Storage Engine'],
                'answer' => 1, // B
                'explanation' => 'The Concurrency Control Manager ensures serializability and data consistency during concurrent multi-user execution.',
            ],
            // Question 22
            [
                'part' => 'Database Recovery & ARIES',
                'text' => 'The state-of-the-art ARIES database crash recovery algorithm operates in three distinct sequential passes:',
                'options' => [
                    'Compile pass, Optimize pass, Execute pass',
                    'Analysis pass, Redo pass (repeating history), and Undo pass',
                    'Lock pass, Verify pass, Release pass',
                    'Scan pass, Filter pass, Flush pass'
                ],
                'answer' => 1, // B
                'explanation' => 'ARIES executes: 1) Analysis Pass (determines dirty pages & active transactions), 2) Redo Pass (replays history), 3) Undo Pass (rolls back loser transactions).',
            ],
            // Question 23
            [
                'part' => 'Concurrency Anomalies',
                'text' => 'When a transaction reads several rows while calculating an aggregate summary (e.g. SUM/AVG) while another concurrent transaction modifies some of those rows, leading to an inaccurate calculation, this anomaly is:',
                'options' => ['Lost Update Problem', 'Dirty Read / Temporary Update Problem', 'Inconsistent Analysis / Incorrect Summary Problem', 'Phantom Read'],
                'answer' => 2, // C
                'explanation' => 'The Inconsistent Analysis (Incorrect Summary) problem occurs when an aggregate reads partially modified values from interleaved transactions.',
            ],
            // Question 24
            [
                'part' => 'Deadlock Conditions',
                'text' => 'Which of the following Coffman conditions must hold simultaneously for a system deadlock to occur?',
                'options' => [
                    'Mutual Exclusion',
                    'Hold and Wait',
                    'No Preemption',
                    'Circular Wait',
                    'All of the above'
                ],
                'answer' => 4, // E
                'explanation' => 'Deadlock requires all four Coffman conditions: Mutual Exclusion, Hold and Wait, No Preemption, and Circular Wait.',
            ],
            // Question 25
            [
                'part' => 'Database Recovery',
                'text' => 'The process of restoring a database to the most recent consistent and correct state following a system crash or hardware failure is known as:',
                'options' => ['Query Normalization', 'Database Crash Recovery', 'Schema Migration', 'Index Defragmentation'],
                'answer' => 1, // B
                'explanation' => 'Database recovery uses WAL redo/undo logs and checkpoints to restore consistency after crashes.',
            ],
            // Question 26
            [
                'part' => 'Distributed Database Design',
                'text' => 'Breaking a database relation into horizontal or vertical subsets across distributed nodes is called:',
                'options' => ['Replication', 'Fragmentation', 'Allocation', 'Federation'],
                'answer' => 1, // B
                'explanation' => 'Fragmentation partitions tables into subsets (Horizontal by rows, Vertical by columns, or Mixed/Hybrid).',
            ],
            // Question 27
            [
                'part' => 'Distributed Concurrency',
                'text' => 'Which protocol is standard for achieving atomic commit across multiple distributed database nodes?',
                'options' => ['Two-Phase Commit Protocol (2PC)', 'Single-phase flush', 'Linear search', 'Round-robin polling'],
                'answer' => 0, // A
                'explanation' => 'Two-Phase Commit (2PC) coordinates a prepare phase and a commit phase across all participating cohort nodes.',
            ],
            // Question 28
            [
                'part' => 'Multimedia Databases',
                'text' => 'Which of the following data types are managed by specialized Multimedia Database Management Systems (MMDBMS)?',
                'options' => ['Digital audio streams', 'High-resolution images and graphics', 'Digital video and animations', 'All of the above are multimedia data'],
                'answer' => 3, // D
                'explanation' => 'Multimedia databases store and query unstructured media types including images, video clips, and audio streams.',
            ],
            // Question 29
            [
                'part' => 'Database Security & Authorization',
                'text' => 'In SQL DCL, what is the effect of granting a privilege `WITH GRANT OPTION`?',
                'options' => [
                    'The grantee can execute the command only once.',
                    'The grantee is permitted to grant that same privilege to other users.',
                    'The grantee becomes the root database owner.',
                    'The privilege expires automatically after 24 hours.'
                ],
                'answer' => 1, // B
                'explanation' => '`WITH GRANT OPTION` allows the grantee to delegate and grant the privilege to other database accounts.',
            ],
            // Question 30
            [
                'part' => 'Transaction Failures',
                'text' => 'A transaction that is aborted by the DBMS due to a deadlock cycle detection is an example of failure caused by:',
                'options' => ['Physical hardware destruction', 'Concurrency control enforcement', 'Network cable cut', 'SQL injection attack'],
                'answer' => 1, // B
                'explanation' => 'Deadlock victims are aborted by the concurrency control manager to break circular wait dependencies.',
            ],
            // Question 31
            [
                'part' => 'Transaction Types',
                'text' => 'A transaction that executes `INSERT`, `UPDATE`, or `DELETE` SQL statements is classified as a:',
                'options' => ['Read-Only Transaction', 'Write / Read-Write Transaction', 'Schema Definition Script', 'Passive Monitor'],
                'answer' => 1, // B
                'explanation' => 'Transactions that alter database state with DML modification statements are Read-Write transactions.',
            ],
            // Question 32
            [
                'part' => 'Serializability Theory',
                'text' => 'If a schedule\'s precedence graph (serialization graph) contains a cycle, what does it prove about the schedule?',
                'options' => [
                    'The schedule is Conflict Serializable.',
                    'The schedule is NOT Conflict Serializable.',
                    'The schedule contains no write operations.',
                    'The schedule is automatically committed.'
                ],
                'answer' => 1, // B
                'explanation' => 'A cycle in the precedence graph proves that the schedule is not conflict serializable.',
            ],
            // Question 33
            [
                'part' => 'Distributed Database Systems',
                'text' => 'Which distributed database feature allows a query written on one node to transparently access tables located across different physical servers?',
                'options' => ['Location Transparency', 'Manual File Transfer', 'Static Routing', 'Terminal Emulation'],
                'answer' => 0, // A
                'explanation' => 'Location transparency allows users to query distributed data without needing to know the physical site where it is stored.',
            ],
            // Question 34
            [
                'part' => 'Query Optimization',
                'text' => 'The subsystem of a relational database management system that parses SQL, generates alternative query trees, and selects the lowest-cost execution strategy is the:',
                'options' => ['Transaction Log Manager', 'Query Optimizer', 'Buffer Pool Manager', 'Lock Coordinator'],
                'answer' => 1, // B
                'explanation' => 'The Query Optimizer evaluates equivalent algebraic expressions and access paths to choose the most efficient plan.',
            ],
            // Question 35
            [
                'part' => 'Relational Algebra & Set Theory',
                'text' => 'Which relational algebra operation filters rows according to a conditional predicate rather than being derived from standard set theory?',
                'options' => ['Union (∪)', 'Intersection (∩)', 'Selection (σ)', 'Cartesian Product (×)'],
                'answer' => 2, // C
                'explanation' => 'Union, Intersection, Set Difference, and Cartesian Product come from mathematical set theory; Selection (σ) is a relational-specific operator.',
            ],
            // Question 36
            [
                'part' => 'Relational Algebra Operators',
                'text' => 'Which Greek letter symbol is standardly used to denote the Selection operator in Relational Algebra?',
                'options' => ['Sigma (σ)', 'Pi (π)', 'Rho (ρ)', 'Theta (θ)'],
                'answer' => 0, // A
                'explanation' => 'Sigma (σ) denotes Selection (filtering rows), while Pi (π) denotes Projection (selecting columns).',
            ],
            // Question 37
            [
                'part' => 'Relational Algebra & Cartesian Product',
                'text' => 'If Relation R has 5 attributes (degree 5) and Relation S has 7 attributes (degree 7), what is the degree (number of columns) of their Cartesian Product R × S?',
                'options' => ['5 columns', '7 columns', '12 columns (5 + 7)', '35 columns (5 × 7)'],
                'answer' => 2, // C
                'explanation' => 'The degree of a Cartesian Product is the sum of the degrees of participating relations: 5 + 7 = 12 columns.',
            ],
            // Question 38
            [
                'part' => 'NoSQL & Document Databases',
                'text' => 'In document-oriented NoSQL databases (e.g. MongoDB), which CRUD operation inserts a new JSON/BSON document into a collection?',
                'options' => ['Create / Insert', 'Read / Find', 'Update / Modify', 'Drop / Truncate'],
                'answer' => 0, // A
                'explanation' => '`insertOne()` / `insertMany()` implements the Create operation in document stores.',
            ],
            // Question 39
            [
                'part' => 'Concurrency Control & Lock Modes',
                'text' => 'A lock mechanism where a data item can only exist in either a "Locked" or "Unlocked" state without distinguishing between reads and writes is a:',
                'options' => ['Binary Lock', 'Shared / Exclusive Lock', 'Intent Lock', 'Certify Lock'],
                'answer' => 0, // A
                'explanation' => 'A Binary lock has only two states: 1 (locked) or 0 (unlocked).',
            ],
            // Question 40
            [
                'part' => 'Serializability Theory',
                'text' => 'If a schedule consists exclusively of Read-Only transactions without any Write operations, is the schedule guaranteed to be serializable?',
                'options' => [
                    'True (no read-write or write-write conflicts can occur)',
                    'False (read operations always conflict with each other)'
                ],
                'answer' => 0, // A
                'explanation' => 'Read operations are mutually compatible; without writes, no conflicting operation pairs exist, guaranteeing serializability.',
            ],
            // Question 41
            [
                'part' => 'Database Security & Cryptography',
                'text' => 'The cryptographic process of transforming plaintext sensitive database columns into unintelligible ciphertext is known as:',
                'options' => ['Database Encryption (TDE)', 'Data Decryption', 'Authentication', 'Normalization'],
                'answer' => 0, // A
                'explanation' => 'Transparent Data Encryption (TDE) encrypts database files and table columns to protect data at rest.',
            ],
            // Question 42
            [
                'part' => 'Distributed Database Systems',
                'text' => 'Which advantage allows distributed databases to easily expand storage capacity and processing power by adding new server nodes to the cluster?',
                'options' => ['Decreased software complexity', 'Modular / Scalable Growth (Horizontal scaling)', 'No need for network bandwidth', 'Single point of failure'],
                'answer' => 1, // B
                'explanation' => 'Distributed databases support modular horizontal scaling by adding server nodes without taking the entire cluster offline.',
            ],
            // Question 43
            [
                'part' => 'Distributed Database Architecture',
                'text' => 'Which of the following definitions accurately describes a Distributed Database System (DDBMS)?',
                'options' => [
                    'A logically integrated collection of shared data physically distributed across multiple networked computing sites',
                    'A set of completely disconnected standalone spreadsheet files',
                    'A centralized database accessed via dial-up modem',
                    'A single disk drive without network connectivity'
                ],
                'answer' => 0, // A
                'explanation' => 'A DDBMS manages a single logical database distributed across independent physical nodes connected by a network.',
            ],
            // Question 44
            [
                'part' => 'Database History & Data Models',
                'text' => 'Which of the following data models is historically the oldest, organizing records in a strict 1:N tree hierarchy?',
                'options' => ['Hierarchical Model (e.g. IBM IMS)', 'Network Model (CODASYL)', 'Relational Model (Codd)', 'Object-Oriented Model'],
                'answer' => 0, // A
                'explanation' => 'The Hierarchical model (developed in the 1960s for IBM IMS) is the oldest commercial database model.',
            ],
            // Question 45
            [
                'part' => 'Relational Query Languages',
                'text' => 'Which mathematical query language is Procedural, requiring the user to specify WHAT data to retrieve and the STEP-BY-STEP operations to retrieve it?',
                'options' => ['Tuple Relational Calculus (TRC)', 'Domain Relational Calculus (DRC)', 'Relational Algebra', 'Declarative SQL'],
                'answer' => 2, // C
                'explanation' => 'Relational Algebra is procedural (specifies operations step-by-step), whereas Relational Calculus and SQL are declarative / non-procedural.',
            ],
            // Question 46
            [
                'part' => 'Database Storage & Content',
                'text' => 'Modern Enterprise DBMS engines support storing which categories of data?',
                'options' => [
                    'Structured tabular alphanumeric data and text files',
                    'Binary Large Objects (BLOBs) for images and multimedia',
                    'Semi-structured JSON and XML documents',
                    'Spatial, temporal, and audio/video data',
                    'All of the above'
                ],
                'answer' => 4, // E
                'explanation' => 'Modern DBMS systems support structured, semi-structured (JSON/XML), unstructured (BLOB), and spatial/multimedia data.',
            ],
            // Question 47
            [
                'part' => 'Transaction State Lifecycle',
                'text' => 'When a transaction finishes its final statement and calculations have been completed in volatile memory buffers, but changes are not yet committed to disk log, it is in the:',
                'options' => ['Active State', 'Partially Committed State', 'Committed State', 'Aborted State'],
                'answer' => 1, // B
                'explanation' => '`Partially Committed` is the state after the final operation has executed but before the commit record is safely written to persistent log.',
            ],
            // Question 48
            [
                'part' => 'Concurrency Anomalies',
                'text' => 'A transaction T1 updates a row and before T1 commits, transaction T2 reads that updated row. If T1 subsequently aborts and rolls back, T2 has read dirty uncommitted data. This anomaly is called:',
                'options' => ['Lost Update', 'Dirty Read / Uncommitted Dependency Problem', 'Non-repeatable Read', 'Phantom Insert'],
                'answer' => 1, // B
                'explanation' => 'A Dirty Read occurs when a transaction reads data written by another transaction that later aborts.',
            ],
            // Question 49
            [
                'part' => 'Deadlock Handling Strategies',
                'text' => 'Which statements are true regarding deadlock management strategies in database systems?',
                'options' => [
                    'Deadlock Prevention schemes (e.g. Wait-Die, Wound-Wait) avoid deadlocks beforehand using timestamps.',
                    'Deadlock Detection schemes use Wait-For Graphs (WFG) to detect cycles and abort victim transactions.',
                    'Deadlock Avoidance requires advance resource declaration to ensure safe state transitions.',
                    'All of the above are valid deadlock management approaches.'
                ],
                'answer' => 3, // D
                'explanation' => 'DBMSs handle deadlocks through Prevention (timestamp schemes), Detection & Recovery (Wait-For Graph cycle detection), or Avoidance.',
            ],
            // Question 50
            [
                'part' => 'Database Recovery & ARIES',
                'text' => 'In the ARIES recovery algorithm, which phase scans the transaction log backwards to reverse the uncommitted actions of active "loser" transactions?',
                'options' => ['Analysis Pass', 'Redo Pass', 'Undo Pass', 'Checkpoint Flush'],
                'answer' => 2, // C
                'explanation' => 'The Undo Pass scans the log backward, reversing the modifications of all transactions that were uncommitted at the time of the crash.',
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

