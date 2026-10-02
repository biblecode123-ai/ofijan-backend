<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BSITMockExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding BS IT Mock Exam...');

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

        // 2. Resolve or create Information Technology Department
        $departmentId = DB::table('departments')
            ->where('topic_name', 'Information Technology')
            ->whereNull('deleted_at')
            ->value('id');

        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Information Technology',
                'abbreviation' => 'IT',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // 3. Create or update the Exam record
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'BS IT Mock Exam'],
            [
                'description' => 'BS IT Comprehensive Exit Mock Examination with 100 detailed questions, answers, and explanations.',
                'academic_year' => '2023',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 150,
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

        // 5. 100 Questions Data Definition
        $questions = [
            // Question 1
            [
                'part' => 'Distributed Database Systems',
                'text' => '______ determines the extent to which individual nodes or database instances in a connected Distributed Database System can operate independently.',
                'options' => ['Transparency', 'Fault tolerance', 'Autonomy', 'Scalability'],
                'answer' => 2, // C
                'explanation' => 'Autonomy measures the degree of independence that individual local DBMS sites maintain in managing their own data and executing local transactions.',
            ],
            // Question 2
            [
                'part' => 'Database Systems & Relational Model',
                'text' => 'In relational databases, ______ values indicate unknown, missing, or nonapplicable attribute data.',
                'options' => ['Primary key', 'Foreign key', 'Default value', 'NULL'],
                'answer' => 3, // D
                'explanation' => 'NULL is a special database marker used to represent missing, unrecorded, or inapplicable attribute values.',
            ],
            // Question 3
            [
                'part' => 'Distributed Database Systems',
                'text' => 'What is the term used to describe the process of assigning each table fragment or replica copy to a particular physical site in a distributed system?',
                'options' => ['Data normalization', 'Data allocation / distribution', 'Replication schema', 'Vertical decomposition'],
                'answer' => 1, // B
                'explanation' => 'Data allocation (or distribution) maps each logical fragment to specific physical site nodes in the distributed network.',
            ],
            // Question 4
            [
                'part' => 'Distributed Concurrency Control',
                'text' => 'In which type of distributed lock concurrency control based on a distinguished copy of a data item are all primary copy locks coordinated at a single designated site?',
                'options' => ['Primary copy method', 'Primary site technique', 'Primary site with backup site', 'Distributed voting method'],
                'answer' => 1, // B
                'explanation' => 'In the Primary Site technique, all concurrency locks for all data items across the entire distributed system are managed at one central coordinator site.',
            ],
            // Question 5
            [
                'part' => 'Database Systems & Data Modeling',
                'text' => '______ defines the set of all permissible atomic values that can be assigned to a specific attribute.',
                'options' => ['Relation', 'Domain', 'Tuple', 'Schema'],
                'answer' => 1, // B
                'explanation' => 'A Domain is the pool of valid atomic values from which actual attribute values are drawn.',
            ],
            // Question 6
            [
                'part' => 'Database Systems & Integrity Constraints',
                'text' => 'Which of the following is NOT an explicit schema-based structural constraint natively enforced in the relational model?',
                'options' => ['Key constraints', 'Entity integrity constraints', 'Referential integrity constraints', 'Application-based business rule constraints'],
                'answer' => 3, // D
                'explanation' => 'Key, Entity integrity, and Referential integrity are implicit/explicit relational schema constraints; application-based business rules are enforced via triggers or application code.',
            ],
            // Question 7
            [
                'part' => 'Database Systems & Concurrency',
                'text' => 'Which concurrency anomaly occurs when two interleaved transactions read the same initial value and both write updates, causing one transaction\'s modification to overwrite and destroy the other?',
                'options' => ['The Lost Update problem', 'The Temporary Update / Dirty Read problem', 'The Incorrect Summary problem', 'The Unrepeatable Read problem'],
                'answer' => 0, // A
                'explanation' => 'The Lost Update anomaly occurs when two transactions update the same record concurrently without locking, causing the second write to overwrite the first.',
            ],
            // Question 8
            [
                'part' => 'Database Systems & Recovery',
                'text' => '______ is a recovery mechanism where dirty memory buffer pages are flushed to disk and synchronized log records are permanently written, reducing crash recovery time.',
                'options' => ['Transaction Abort', 'Two-Phase Commit', 'Checkpoint', 'Rollback Segment'],
                'answer' => 2, // C
                'explanation' => 'Checkpoints flush active RAM buffer pages to secondary storage and write checkpoint markers to the log.',
            ],
            // Question 9
            [
                'part' => 'Software Engineering & Analysis',
                'text' => 'Which software engineering role is primarily responsible for analyzing end-user business requirements and translating them into technical system specifications?',
                'options' => ['Database Administrator', 'Application Programmer', 'System Analyst', 'Quality Assurance Auditor'],
                'answer' => 2, // C
                'explanation' => 'System Analysts bridge the gap between business users and technical development teams by gathering requirements and drafting system specifications.',
            ],
            // Question 10
            [
                'part' => 'Database Systems & SQL DDL',
                'text' => 'The SQL `ALTER TABLE` statement is used to:',
                'options' => [
                    'Modify the schema structure of an existing table (add, drop, or alter columns/constraints)',
                    'Update the data values stored in table rows',
                    'Insert new data tuples into a relation',
                    'Permanently delete rows from the table'
                ],
                'answer' => 0, // A
                'explanation' => '`ALTER TABLE` is a Data Definition Language (DDL) command that modifies table schemas (adding/modifying/dropping columns and constraints).',
            ],
            // Question 11
            [
                'part' => 'Database Security',
                'text' => 'DBMS security and authorization mechanisms primarily aim to protect data against:',
                'options' => ['Data Visualization rendering', 'Unauthorized access, tampering, and malicious extraction', 'Normal backup scheduling', 'Query indexing'],
                'answer' => 1, // B
                'explanation' => 'Database security protects confidentiality, integrity, and availability against unauthorized access and modification.',
            ],
            // Question 12
            [
                'part' => 'Database Systems & Isolation Levels',
                'text' => 'In which ANSI/ISO transaction isolation level must a transaction acquire long-duration read locks on all read items, preventing non-repeatable reads?',
                'options' => ['Read Uncommitted', 'Read Committed', 'Repeatable Read', 'Serializable Snapshot'],
                'answer' => 2, // C
                'explanation' => '`Repeatable Read` holds shared read locks until the end of the transaction, ensuring that re-reading rows returns identical values.',
            ],
            // Question 13
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which of the following best describes a Class in object-oriented programming?',
                'options' => [
                    'A specific runtime instance allocated in RAM memory with unique state.',
                    'A template or blueprint that defines the attributes (state) and methods (behavior) common to objects of that type.',
                    'A standalone global procedural function.',
                    'An operating system thread handle.'
                ],
                'answer' => 1, // B
                'explanation' => 'A class is an abstract blueprint defining the structure and behavior of objects created from it.',
            ],
            // Question 14
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which OOP principle hides internal implementation details of an object and provides access strictly through well-defined public interfaces?',
                'options' => ['Inheritance', 'Polymorphism', 'Encapsulation', 'Dynamic Dispatch'],
                'answer' => 2, // C
                'explanation' => 'Encapsulation restricts direct access to internal components using access modifiers and exposes methods for controlled interaction.',
            ],
            // Question 15
            [
                'part' => 'Software Engineering & System Modeling',
                'text' => 'During system analysis, what is the primary benefit of developing multiple complementary UML models (use case, sequence, class, state)?',
                'options' => [
                    'It simplifies the design by eliminating the need for documentation.',
                    'It provides a comprehensive multi-dimensional perspective of static structure, dynamic behavior, and user interactions.',
                    'It guarantees zero compile-time bugs in production code.',
                    'It replaces the need for software programming languages.'
                ],
                'answer' => 1, // B
                'explanation' => 'Multiple models capture different architectural views (functional, logical, dynamic, and deployment) to provide a complete specification.',
            ],
            // Question 16
            [
                'part' => 'Software Engineering & UML',
                'text' => 'To model the discrete lifecycle stages that a "Product Order" transitions through (e.g. Submitted -> Processing -> Shipped -> Delivered), which UML diagram is most suitable?',
                'options' => ['Class Diagram', 'Use Case Diagram', 'State Machine / State Diagram', 'Deployment Diagram'],
                'answer' => 2, // C
                'explanation' => 'UML State Machine diagrams model the discrete states, state transitions, events, and guard conditions of a single object over time.',
            ],
            // Question 17
            [
                'part' => 'Software Engineering & UML',
                'text' => 'In an e-commerce use case diagram, when an optional "Apply Promotional Coupon" use case provides conditional behavior to the base "Checkout" use case, what relationship connects them?',
                'options' => ['<<include>> relationship', '<<extend>> relationship', 'Generalization', 'Composition'],
                'answer' => 1, // B
                'explanation' => 'The `<<extend>>` relationship models optional, conditional, or exceptional behavior that augments a base use case under specific conditions.',
            ],
            // Question 18
            [
                'part' => 'Software Engineering & UML',
                'text' => 'Which UML diagram is specifically designed to capture the high-level functional requirements and actor-system boundary interactions from an external viewpoint?',
                'options' => ['Class Diagram', 'Sequence Diagram', 'Activity Diagram', 'Use Case Diagram'],
                'answer' => 3, // D
                'explanation' => 'Use Case diagrams depict actors, system boundaries, and functional use cases to capture high-level requirements.',
            ],
            // Question 19
            [
                'part' => 'Software Engineering & UML',
                'text' => 'In a UML State Machine diagram for a "Book" entity, what element represents the trigger that causes a transition from "Available" to "Borrowed"?',
                'options' => ['State', 'Event / Trigger', 'Guard condition', 'Composite State'],
                'answer' => 1, // B
                'explanation' => 'An Event (e.g. `memberBorrowsBook()`) triggers the state transition between states.',
            ],
            // Question 20
            [
                'part' => 'Software Engineering & UML',
                'text' => 'In a library management system class diagram, what type of UML relationship connects the "Book" class and the "Member" class indicating a loan association?',
                'options' => ['Generalization', 'Association', 'Aggregation', 'Composition'],
                'answer' => 1, // B
                'explanation' => 'An Association models a structural relationship between distinct peer classes (Member borrows Book).',
            ],
            // Question 21
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => 'Which of the following statements is TRUE regarding Polymorphism and Interfaces vs Abstract Classes in Java?',
                'options' => [
                    'All concrete subclasses must override all methods declared in abstract classes regardless of whether they have default bodies.',
                    'Interfaces define pure abstract contracts (and default methods in Java 8+), while abstract classes can hold instance state and concrete method implementations.',
                    'Polymorphism is achieved strictly through compile-time method overloading within a single class.',
                    'Interfaces force tight coupling between unrelated class hierarchies.'
                ],
                'answer' => 1, // B
                'explanation' => 'Abstract classes provide base state and partial implementation, whereas interfaces define public capability contracts.',
            ],
            // Question 22
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Method Overloading (methods with same name but different parameter signatures within the same class) is resolved at:',
                'options' => ['Runtime (dynamic binding)', 'Compile time (static binding)', 'Link time', 'Thread dispatch time'],
                'answer' => 1, // B
                'explanation' => 'Method overloading is resolved at compile time by matching method parameter count and types (static polymorphism).',
            ],
            // Question 23
            [
                'part' => 'Programming Paradigms',
                'text' => 'The structured (procedural) programming paradigm primarily focuses on:',
                'options' => [
                    'Encapsulating state and operations within autonomous objects',
                    'Pure mathematical lambda calculus functions without state',
                    'Procedures, routines, and step-by-step algorithmic functional decomposition as the primary building blocks',
                    'Genetic evolutionary algorithms'
                ],
                'answer' => 2, // C
                'explanation' => 'Structured programming structures programs as top-down sequences of procedures and functions.',
            ],
            // Question 24
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'In object-oriented programming, how do object-oriented collection data structures differ from classic static arrays in structured languages?',
                'options' => [
                    'Object-oriented collection structures (like ArrayList) can dynamically expand and resize their capacity at runtime.',
                    'Data structures in OOP cannot store objects.',
                    'Data structures in OOP are always fixed in size at compile time.',
                    'OOP collections cannot be serialized.'
                ],
                'answer' => 0, // A
                'explanation' => 'Dynamic collection classes in OOP (e.g. `ArrayList`, `Vector`) manage dynamic heap memory resizing automatically.',
            ],
            // Question 25
            [
                'part' => 'Software Engineering & Architecture',
                'text' => 'When designing complex software systems, which architectural design principle is essential for ensuring maintainability, testability, and scalability?',
                'options' => [
                    'Loose coupling and high cohesion where components communicate through well-defined interfaces',
                    'Code duplication across all classes to eliminate imports',
                    'Tight coupling where classes directly access private fields of other classes',
                    'Relying entirely on global static variables'
                ],
                'answer' => 0, // A
                'explanation' => 'Loose coupling minimizes inter-module dependencies, allowing components to be modified and tested independently.',
            ],
            // Question 26
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => 'Given the code `class Student { int marks; } class Topper extends Student { private int age; public Topper(int age) { this.age = age; } }`, which core OOP principle is primarily demonstrated?',
                'options' => ['Multiple Dispatch', 'Polymorphism', 'Inheritance (`Topper extends Student`)', 'Abstract Interface'],
                'answer' => 2, // C
                'explanation' => 'The `extends` keyword establishes an inheritance relationship where `Topper` inherits from `Student`.',
            ],
            // Question 27
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => 'In Java constructor chaining, if a subclass constructor does not explicitly call `super(...)`, what does the compiler insert by default as the first statement?',
                'options' => [
                    'An implicit call to the no-argument superclass constructor `super();`',
                    'A call to `this.finalize();`',
                    'A compilation error if any parameterized constructor exists in the superclass',
                    'A call to `Thread.sleep(0);`'
                ],
                'answer' => 0, // A
                'explanation' => 'Java automatically inserts `super();` as the first line of any constructor unless an explicit `super(...)` or `this(...)` is provided.',
            ],
            // Question 28
            [
                'part' => 'Java Language Fundamentals',
                'text' => 'Which of the following statements is INCORRECT regarding the `final` keyword in Java?',
                'options' => [
                    'A `final` variable value cannot be reassigned once initialized.',
                    'A `final` method cannot be overridden by subclasses.',
                    'A `final` method cannot be inherited by subclasses.',
                    'A `final` class cannot be subclassed (extended).'
                ],
                'answer' => 2, // C
                'explanation' => '`final` methods ARE inherited by subclasses; they simply cannot be overridden (redefined). Saying they cannot be inherited is incorrect.',
            ],
            // Question 29
            [
                'part' => 'Object-Oriented Design & Polymorphism',
                'text' => 'To design an extensible application that writes data to multiple file formats (Text, CSV, JSON, XML), which design approach best leverages polymorphism?',
                'options' => [
                    'Write a single massive function with nested switch statements based on string format tags.',
                    'Use separate unrelated procedural functions for each file type without interfaces.',
                    'Define a `Writable` interface (or abstract base class) declaring `writeData(String data)` and implement concrete classes (`TextFileWriter`, `CsvFileWriter`, etc.).',
                    'Hardcode CSV writing logic inside the GUI button listener directly.'
                ],
                'answer' => 2, // C
                'explanation' => 'Defining a `Writable` interface allows polymorphic client code to write to any current or future format interchangeably (Open-Closed Principle).',
            ],
            // Question 30
            [
                'part' => 'Java Language & Interfaces',
                'text' => 'If a Java class implements two distinct interfaces that both declare an identical method signature `void draw();`, how does the class satisfy the compiler?',
                'options' => [
                    'The class must create two separate methods with mangled names.',
                    'The compiler generates an irreconcilable name collision error.',
                    'The class implements a single `public void draw()` method that satisfies the contract for both interfaces simultaneously.',
                    'The class must declare the method as native.'
                ],
                'answer' => 2, // C
                'explanation' => 'A single method implementation with matching signature and return type satisfies both interface contracts.',
            ],
            // Question 31
            [
                'part' => 'Java Collections Framework',
                'text' => 'Which Java Collections Framework class provides a resizable array implementation that grows and shrinks dynamically as elements are added and removed?',
                'options' => ['ArrayList', 'StaticArray', 'FixedQueue', 'EnumSet'],
                'answer' => 0, // A
                'explanation' => '`ArrayList` implements a dynamic array with automatic capacity reallocation.',
            ],
            // Question 32
            [
                'part' => 'Java Memory Management',
                'text' => 'What is the purpose of the `finalize()` method in Java (prior to deprecation in modern Java)?',
                'options' => [
                    'To allocate stack memory for new objects',
                    'It is invoked by the Garbage Collector before an unreachable object\'s memory is reclaimed to perform cleanup',
                    'To initialize static class variables',
                    'To prevent the object from ever being collected'
                ],
                'answer' => 1, // B
                'explanation' => '`finalize()` was provided on `Object` to perform cleanup before GC memory reclamation.',
            ],
            // Question 33
            [
                'part' => 'Java Multithreading & Scheduling',
                'text' => 'When multiple Java threads with the exact same priority are ready in the Runnable state, their actual execution order is determined by:',
                'options' => [
                    'Strict alphabetical order of thread names',
                    'The underlying operating system\'s native thread scheduler and CPU time-slicing',
                    'The order in which variables were declared in source code',
                    'Random number generation in the JVM'
                ],
                'answer' => 1, // B
                'explanation' => 'Equal-priority thread scheduling relies on the underlying OS scheduler (e.g. round-robin time-slicing or preemptive scheduling).',
            ],
            // Question 34
            [
                'part' => 'Java Arrays & Standard Library',
                'text' => 'What is the output of the following code: `int[] array = new int[5]; for (int i = 5; i > 0; i--) array[5 - i] = i; Arrays.fill(array, 1, 4, 8); for (int i = 0; i < 5; i++) System.out.print(array[i]);`?',
                'options' => ['58881', '12885', '12845', '54881'],
                'answer' => 0, // A
                'explanation' => 'Initial array: [5, 4, 3, 2, 1]. `Arrays.fill(array, 1, 4, 8)` overwrites indices 1, 2, and 3 (fromIndex 1 to toIndex 4 exclusive) with 8, resulting in `[5, 8, 8, 8, 1]` -> "58881".',
            ],
            // Question 35
            [
                'part' => 'Java Exception Handling',
                'text' => 'In a Java program executed with zero command-line arguments: `try { int a, b = args.length; System.out.print("A"); a = 5 / b; } catch(ArithmeticException e) { System.out.print("B"); }`, what is printed?',
                'options' => ['A', 'Compilation Error', 'AB', 'Runtime Crash'],
                'answer' => 2, // C
                'explanation' => '`args.length` is 0. "A" is printed. `5 / 0` throws `ArithmeticException`, which is caught and prints "B", giving output "AB".',
            ],
            // Question 36
            [
                'part' => 'Java Multithreading',
                'text' => 'In a Java program where the main thread creates a new thread and then immediately executes a loop printing 0, 1, 2 while the spawned thread invokes `t.join()`, what will be observed on standard output?',
                'options' => ['012', 'Runtime Error', 'Compilation Error', 'Nothing is printed'],
                'answer' => 0, // A
                'explanation' => 'The main thread loops and prints "012" while the spawned thread is blocked.',
            ],
            // Question 37
            [
                'part' => 'Web Development & Client-Side',
                'text' => 'Which programming language is universally executed in web browsers for client-side interactivity, DOM manipulation, and AJAX calls?',
                'options' => ['Python', 'Java', 'JavaScript', 'C++'],
                'answer' => 2, // C
                'explanation' => 'JavaScript is the standard scripting language natively implemented by all major client web browsers.',
            ],
            // Question 38
            [
                'part' => 'Web Development & HTML',
                'text' => 'What is the primary role of HyperText Markup Language (HTML) in web application development?',
                'options' => [
                    'To perform mathematical server-side data analytics',
                    'To define the structural layout, semantic elements, and content of web documents',
                    'To route TCP packets across WAN gateways',
                    'To manage relational database tables'
                ],
                'answer' => 1, // B
                'explanation' => 'HTML provides the semantic structure and content organization for web pages.',
            ],
            // Question 39
            [
                'part' => 'Web Development & Debugging',
                'text' => 'When encountering a runtime JavaScript error in browser developer tools, what is the proper first step in debugging?',
                'options' => [
                    'Reboot the operating system immediately',
                    'Inspect the console error message, stack trace, and specific source line number causing the issue',
                    'Delete all CSS stylesheets',
                    'Rewrite the entire backend server application from scratch'
                ],
                'answer' => 1, // B
                'explanation' => 'Reading the console error description and locating the exact source line and stack trace provides the diagnostic starting point.',
            ],
            // Question 40
            [
                'part' => 'Web Security & Architecture',
                'text' => 'In web application security, why is relying SOLELY on client-side JavaScript input validation considered a critical security flaw?',
                'options' => [
                    'Because client-side validation can be easily bypassed, disabled, or intercepted by attackers submitting raw HTTP requests directly to the server.',
                    'Because JavaScript cannot validate string lengths.',
                    'Because CSS overrides JavaScript validation.',
                    'Because HTML forms cannot submit data when JavaScript is used.'
                ],
                'answer' => 0, // A
                'explanation' => 'Client-side validation enhances user experience, but robust server-side validation is mandatory because client scripts can be manipulated or bypassed.',
            ],
            // Question 41
            [
                'part' => 'Web Development & Backend Processing',
                'text' => 'When a new user submits a registration form, how should the backend server (e.g. in PHP/Node.js/Java) verify that a chosen username is unique?',
                'options' => [
                    'Rely entirely on browser local storage',
                    'Query the database to check if the username already exists and enforce a UNIQUE constraint on the database column',
                    'Assume the client browser verified uniqueness',
                    'Store duplicate records and delete them later'
                ],
                'answer' => 1, // B
                'explanation' => 'The server queries the database and relies on a database `UNIQUE` constraint to prevent race conditions and ensure uniqueness.',
            ],
            // Question 42
            [
                'part' => 'Web Development & Form Processing',
                'text' => 'Which combination of technologies provides both a responsive client user experience and secure data persistence for web form submissions?',
                'options' => [
                    'Client-side validation with JavaScript combined with secure server-side validation and database storage',
                    'Client-side validation only without server checks',
                    'Storing credit cards directly in plain text cookies',
                    'Submitting data via unencrypted email'
                ],
                'answer' => 0, // A
                'explanation' => 'Defense-in-depth web architecture uses client-side validation for instant user feedback and rigorous server-side validation for security.',
            ],
            // Question 43
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => 'How can JavaScript update specific sections of a web page dynamically in response to user actions without triggering a full page browser reload?',
                'options' => [
                    'By forcing the entire browser tab to reload',
                    'By handling DOM events and using AJAX / Fetch API to exchange asynchronous data with the server and update DOM elements dynamically',
                    'By restarting the web server process',
                    'Client-side scripts cannot update web pages'
                ],
                'answer' => 1, // B
                'explanation' => 'AJAX / Fetch API allows asynchronous data retrieval and dynamic DOM updating without full page refresh.',
            ],
            // Question 44
            [
                'part' => 'Web Architecture & Content Management',
                'text' => 'To support efficient search, categorization, and display for an online catalog with thousands of items, what architecture is most effective?',
                'options' => [
                    'Hardcoding thousands of static individual HTML pages manually',
                    'Storing all items on a single massive plain text document',
                    'Using a backend database with server-side scripting (or REST API) to query and render dynamic filtered results and detail views',
                    'Relying solely on browser bookmarks'
                ],
                'answer' => 2, // C
                'explanation' => 'Dynamic database-backed web applications scale efficiently, supporting indexing, searching, filtering, and automated rendering.',
            ],
            // Question 45
            [
                'part' => 'Web Optimization & Multimedia',
                'text' => 'To optimize performance and page load speed for a high-resolution photography portfolio website, developers should:',
                'options' => [
                    'Load hundreds of uncompressed 50MB RAW image files on initial page load',
                    'Generate and serve compressed responsive thumbnail images, loading full-resolution images on demand or via lazy loading',
                    'Embed all binary images into a single massive CSS file',
                    'Disable browser caching completely'
                ],
                'answer' => 1, // B
                'explanation' => 'Serving optimized thumbnails and lazy-loading full-size images reduces initial bandwidth and accelerates load times.',
            ],
            // Question 46
            [
                'part' => 'Web Architecture & CMS',
                'text' => 'For an online news portal with daily editorial updates published by multiple non-technical journalists, what software system is appropriate?',
                'options' => [
                    'Writing raw HTML files and FTPing them manually for every article',
                    'A Content Management System (CMS) with an administrative dashboard for drafting, editing, publishing, and organizing content',
                    'A command-line script running on each reader\'s personal laptop',
                    'A single static homepage never updated'
                ],
                'answer' => 1, // B
                'explanation' => 'A CMS (e.g. WordPress, Drupal, or custom CMS) allows non-technical authors to manage and publish dynamic web content.',
            ],
            // Question 47
            [
                'part' => 'Operating Systems & Concurrency',
                'text' => 'Which synchronization mechanism provides integer signaling counter primitives to control access to a finite pool of shared resources among concurrent threads?',
                'options' => ['HTTP Cookies', 'Semaphores', 'HTML Hyperlinks', 'Static DNS Records'],
                'answer' => 1, // B
                'explanation' => 'Semaphores use wait/acquire (`P`) and signal/release (`V`) operations to manage concurrent access to shared resources.',
            ],
            // Question 48
            [
                'part' => 'Software Performance & Optimization',
                'text' => 'When diagnosing performance bottlenecks and thread contention in a client-server application, which method is most effective?',
                'options' => [
                    'Arbitrarily adding random sleep delays throughout the codebase',
                    'Using profiling and APM tools to analyze execution hotspots, CPU bottlenecks, memory allocation, and lock contention',
                    'Terminating the network gateway router',
                    'Disabling compiler optimization flags'
                ],
                'answer' => 1, // B
                'explanation' => 'Profiling tools identify the precise lines, database queries, and locking sections causing performance degradation.',
            ],
            // Question 49
            [
                'part' => 'Network Protocols & Security',
                'text' => 'When designing a secure client-server communication protocol, which security measures are essential for ensuring data confidentiality and authenticity?',
                'options' => [
                    'Using simple plain-text ASCII streams without authentication',
                    'Relying strictly on error response codes',
                    'Implementing strong end-to-end cryptographic encryption (e.g. TLS/SSL) and mutual cryptographic authentication mechanisms',
                    'Limiting communication to localhost loopback only'
                ],
                'answer' => 2, // C
                'explanation' => 'Transport Layer Security (TLS) provides encryption (confidentiality), digital certificates (authentication), and HMAC (integrity).',
            ],
            // Question 50
            [
                'part' => 'IT Project Management & Quality',
                'text' => 'In Project Quality Management, the initial process of identifying which quality standards apply to the project and determining how to satisfy and measure them is:',
                'options' => ['Plan Quality Management', 'Perform Quality Assurance', 'Control Quality', 'Six Sigma Auditing'],
                'answer' => 0, // A
                'explanation' => 'Plan Quality Management establishes the quality standards, metrics, and compliance guidelines for the project.',
            ],
            // Question 51
            [
                'part' => 'IT Project Management & Scope',
                'text' => 'When all planned project deliverables have been completed by the technical team, what formal step must the project manager take to achieve Scope Validation?',
                'options' => [
                    'Immediately throw a closing celebration party',
                    'Issue final invoices without client review',
                    'Conduct formal inspection and walkthrough with the client / sponsor to obtain formal written acceptance of deliverables',
                    'Discard the project management plan'
                ],
                'answer' => 2, // C
                'explanation' => 'Validate Scope is the process of formalizing acceptance of the completed project deliverables through client review and inspection.',
            ],
            // Question 52
            [
                'part' => 'IT Project Management & Risk',
                'text' => 'Throughout the execution phase of a project lifecycle, newly emerging risks are continuously identified and tracked in which risk management process?',
                'options' => ['Plan Risk Management', 'Qualitative Risk Analysis', 'Plan Risk Responses', 'Monitor and Control Risks'],
                'answer' => 3, // D
                'explanation' => 'Monitor Risks tracks identified risks, monitors residual risks, identifies new risks, and evaluates risk response effectiveness throughout the project.',
            ],
            // Question 53
            [
                'part' => 'IT Project Management',
                'text' => 'What is the primary purpose of a Project Charter in software project management?',
                'options' => [
                    'To define fine-grained daily code refactoring tasks',
                    'To formally authorize the existence of the project and provide the project manager with authority to apply organizational resources',
                    'To store Git commit logs',
                    'To list all individual CSS layout rules'
                ],
                'answer' => 1, // B
                'explanation' => 'A Project Charter formally authorizes the project, outlines high-level objectives, scope, and stakeholders, and empowers the project manager.',
            ],
            // Question 54
            [
                'part' => 'Quality Management & Statistical Tools',
                'text' => 'Which quality control tool uses upper and lower control limits calculated statistically to distinguish common-cause variations from special-cause assignable variations in a process over time?',
                'options' => ['Control Chart (Shewhart Chart)', 'Pareto Chart', 'Fishbone Diagram', 'Scatter Plot'],
                'answer' => 0, // A
                'explanation' => 'Control charts plot process performance data against statistical control limits to determine if a process is in statistical control.',
            ],
            // Question 55
            [
                'part' => 'Computer Networks & Subnetting',
                'text' => 'An organization has subnet 192.168.1.0/24 and needs two subnets supporting 10 hosts and 18 hosts respectively. Which prefix lengths meet these requirements?',
                'options' => [
                    '/28 (provides 14 usable hosts for 10) and /27 (provides 30 usable hosts for 18)',
                    '/30 (provides 2 usable hosts) and /29 (provides 6 usable hosts)',
                    '/24 and /16',
                    '/32 and /31'
                ],
                'answer' => 0, // A
                'explanation' => '/28 has 4 host bits (2^4 - 2 = 14 usable hosts, supporting 10) and /27 has 5 host bits (2^5 - 2 = 30 usable hosts, supporting 18).',
            ],
            // Question 56
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => 'In the 7-layer OSI reference model, which layer is responsible for data representation, encryption, compression, and character set syntax translation?',
                'options' => ['Transport Layer', 'Network Layer', 'Session Layer', 'Presentation Layer'],
                'answer' => 3, // D
                'explanation' => 'The Presentation Layer (Layer 6) formats, compresses, and encrypts data for presentation to the Application Layer.',
            ],
            // Question 57
            [
                'part' => 'Computer Networks & Transport Protocols',
                'text' => 'Under which network communication requirement is UDP preferred over TCP?',
                'options' => [
                    'When financial transactions require 100% guaranteed delivery',
                    'When downloading executable software installer files',
                    'When real-time applications (e.g. VoIP, live video streaming, DNS lookups) prioritize low latency over minor packet loss',
                    'When emails must be transferred reliably'
                ],
                'answer' => 2, // C
                'explanation' => 'UDP eliminates connection handshake and retransmission overhead, making it ideal for time-sensitive audio/video streaming and fast queries.',
            ],
            // Question 58
            [
                'part' => 'Computer Networks & TCP Handshake',
                'text' => 'Which two control flags in the TCP segment header are exchanged during the initial three-way handshake to establish a reliable connection?',
                'options' => ['SYN (Synchronize) and ACK (Acknowledgment)', 'FIN and RST', 'PSH and URG', 'ECE and CWR'],
                'answer' => 0, // A
                'explanation' => 'The TCP 3-way handshake sequence is: 1. Client sends SYN, 2. Server responds SYN-ACK, 3. Client replies ACK.',
            ],
            // Question 59
            [
                'part' => 'Computer Networks & Encapsulation',
                'text' => 'When a web client transmits an HTTP GET request to a web server over an Ethernet LAN, what is the correct protocol encapsulation stack order from top to bottom?',
                'options' => [
                    'HTTP (Application) -> IP (Network) -> TCP (Transport) -> Ethernet (Data Link)',
                    'HTTP (Application) -> TCP (Transport) -> IP (Network) -> Ethernet (Data Link)',
                    'Ethernet -> IP -> TCP -> HTTP',
                    'TCP -> HTTP -> Ethernet -> IP'
                ],
                'answer' => 1, // B
                'explanation' => 'Data encapsulation flows: Application (HTTP) -> Transport (TCP) -> Network/Internet (IP) -> Data Link (Ethernet Frame) -> Physical wire.',
            ],
            // Question 60
            [
                'part' => 'Operating Systems & Networking',
                'text' => 'Which command-line utility is used on Microsoft Windows workstations to display active IPv4/IPv6 addresses, subnet masks, and default gateways for all network adapters?',
                'options' => ['ping', 'ipconfig', 'show interfaces', 'tracert'],
                'answer' => 1, // B
                'explanation' => '`ipconfig` (and `ipconfig /all`) displays network adapter configuration on Windows systems.',
            ],
            // Question 61
            [
                'part' => 'Computer Networks & Media',
                'text' => 'Which guided transmission medium utilizes pulses of light to transmit data, offering maximum bandwidth, longest distance reach, and total immunity to electromagnetic interference (EMI)?',
                'options' => ['Coaxial Cable', 'Unshielded Twisted Pair (UTP Cat6)', 'Satellite Microwave', 'Fiber Optic Cable'],
                'answer' => 3, // D
                'explanation' => 'Fiber optic cables carry light pulses through glass/plastic cores, providing high speeds, long transmission distances, and zero EMI susceptibility.',
            ],
            // Question 62
            [
                'part' => 'Computer Networks & Transport Protocols',
                'text' => 'Which mechanism is implemented at the transport layer (TCP sliding window) to prevent a fast-transmitting sender from overwhelming a slower receiver\'s buffer?',
                'options' => ['Encapsulation', 'Flow Control', 'Packet Collision Avoidance', 'DNS Caching'],
                'answer' => 1, // B
                'explanation' => 'Flow control dynamically regulates data transmission rates according to the receiver\'s advertised window (rwnd) buffer capacity.',
            ],
            // Question 63
            [
                'part' => 'Computer Networks & DHCP',
                'text' => 'What is the primary operational benefit of deploying a Dynamic Host Configuration Protocol (DHCP) server on an enterprise LAN?',
                'options' => [
                    'It permanently fixes all client IP addresses to remain unchanged forever.',
                    'It translates human-readable domain names to IP addresses.',
                    'It automatically leases IP addresses, subnet masks, default gateways, and DNS server settings to client hosts without manual configuration.',
                    'It encrypts wireless Wi-Fi traffic.'
                ],
                'answer' => 2, // C
                'explanation' => 'DHCP automates network configuration management, eliminating manual IP configuration and IP conflict errors.',
            ],
            // Question 64
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => 'In Cisco switch configuration: `Switch(config)# banner motd #UNAUTHORIZED ACCESS PROHIBITED#`, what is the purpose of this command?',
                'options' => [
                    'To display a legal warning banner message whenever a user initiates a connection to the switch console or VTY lines',
                    'To encrypt switch passwords',
                    'To shutdown unused switchports',
                    'To route inter-VLAN traffic'
                ],
                'answer' => 0, // A
                'explanation' => 'The `banner motd` (Message of the Day) command displays a banner message upon login to all terminal sessions.',
            ],
            // Question 65
            [
                'part' => 'Computer Networks & Routing',
                'text' => 'Which Layer 3 internetworking device examines destination IP addresses against its routing table to forward packets across different networks?',
                'options' => ['Router', 'Layer 2 Switch', 'Passive Hub', 'Modem'],
                'answer' => 0, // A
                'explanation' => 'Routers operate at Layer 3 (Network Layer) to find the best path and forward packets between disparate subnets.',
            ],
            // Question 66
            [
                'part' => 'Computer Networks & Inter-VLAN Routing',
                'text' => 'Why is the Router-on-a-Stick (ROAS) configuration widely used for inter-VLAN routing in small to medium switched networks?',
                'options' => [
                    'It requires one physical router port per VLAN.',
                    'It routes traffic between multiple VLANs using a single physical router interface configured with subinterfaces and IEEE 802.1Q trunking.',
                    'It replaces all switches with hubs.',
                    'It eliminates the need for IP addressing.'
                ],
                'answer' => 1, // B
                'explanation' => 'Router-on-a-stick uses subinterfaces on a single physical link running 802.1Q trunking to route between multiple VLANs efficiently.',
            ],
            // Question 67
            [
                'part' => 'Computer Networks & Monitoring',
                'text' => 'Which of the following are widely used network performance monitoring, troubleshooting, and packet analysis tools?',
                'options' => [
                    'ICMP utilities: ping and traceroute',
                    'Management protocols: SNMP and NetFlow',
                    'Packet capture sniffers: Wireshark and tcpdump',
                    'All of the above'
                ],
                'answer' => 3, // D
                'explanation' => 'Network administrators use ICMP utilities, protocol analyzers (Wireshark), and network telemetry (SNMP/NetFlow) to monitor networks.',
            ],
            // Question 68
            [
                'part' => 'Computer Networks & Syslog',
                'text' => 'In standard Unix/Cisco Syslog logging severity levels, configuring trap level 2 captures logs categorized up to which severity?',
                'options' => ['Informational and Debugging', 'Warning only', 'Critical (2), Alert (1), and Emergency (0)', 'Notice and Informational'],
                'answer' => 2, // C
                'explanation' => 'Syslog levels are numbered 0 to 7. A level 2 filter includes Level 0 (Emergency), Level 1 (Alert), and Level 2 (Critical).',
            ],
            // Question 69
            [
                'part' => 'Network Security Devices',
                'text' => 'Which dedicated network security device monitors and filters incoming and outgoing traffic based on stateful inspection and established security rules?',
                'options' => ['Firewall', 'Unmanaged Hub', 'Repeater', 'Patch Panel'],
                'answer' => 0, // A
                'explanation' => 'Firewalls inspect traffic at layers 3 through 7, blocking unauthorized packets and cyber attacks.',
            ],
            // Question 70
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => 'Which Cisco IOS command copies the permanent startup configuration saved in NVRAM to a network TFTP backup server?',
                'options' => ['copy running-config tftp', 'copy tftp running-config', 'copy startup-config tftp', 'copy nvram ram'],
                'answer' => 2, // C
                'explanation' => '`copy startup-config tftp` uploads the saved NVRAM configuration file to an external TFTP server.',
            ],
            // Question 71
            [
                'part' => 'Computer Networks & Device Management',
                'text' => 'Which out-of-band management access method connects a technician\'s PC directly to a router or switch using a rollover/RJ45-to-serial cable without requiring an IP network?',
                'options' => ['Telnet', 'SSH', 'HTTPS Web GUI', 'Console Port (Out-of-band management)'],
                'answer' => 3, // D
                'explanation' => 'The Console port provides direct local physical access to the device command line even when network interfaces are unconfigured or down.',
            ],
            // Question 72
            [
                'part' => 'Computer Networks & Spanning Tree Protocol',
                'text' => 'What is the primary objective of running the Spanning Tree Protocol (STP / IEEE 802.1D) on Ethernet switches?',
                'options' => [
                    'To dynamically block redundant switch links and eliminate Layer 2 broadcast loops and MAC table instability',
                    'To translate private IP addresses to public IPs',
                    'To encrypt Ethernet payloads with AES-256',
                    'To allocate dynamic IP addresses to PCs'
                ],
                'answer' => 0, // A
                'explanation' => 'STP constructs a loop-free logical topology while maintaining physical redundancy by placing backup ports into a blocking state.',
            ],
            // Question 73
            [
                'part' => 'Computer Networks & Switching',
                'text' => 'Which switchport mode is configured on a Cisco switch port connecting directly to end-user workstations or printers to carry traffic for a single VLAN?',
                'options' => ['Access mode', 'Trunk mode', 'Dynamic Desirable mode', 'Routed port mode'],
                'answer' => 0, // A
                'explanation' => '`switchport mode access` configures a port to belong to a single specific VLAN for end-host devices.',
            ],
            // Question 74
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which of the following is NOT one of the four fundamental application components in Android architecture?',
                'options' => ['Activity', 'Service', 'Content Provider', 'XML Layout Resource'],
                'answer' => 3, // D
                'explanation' => 'The four core Android components are: Activity, Service, BroadcastReceiver, and ContentProvider. Layouts are XML resources.',
            ],
            // Question 75
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which Android Activity lifecycle callback method is called when the activity enters the foreground and begins interacting with the user?',
                'options' => ['onCreate()', 'onResume()', 'onStop()', 'onDestroy()'],
                'answer' => 1, // B
                'explanation' => '`onResume()` indicates that the activity is in the foreground, visible, and has user input focus.',
            ],
            // Question 76
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which Java code snippet correctly displays a temporary Android Toast notification message "Hello mock"?',
                'options' => [
                    'Toast.display(context, "Hello mock");',
                    'Toast.showText("Hello mock");',
                    'Toast.makeText(context, "Hello mock", Toast.LENGTH_LONG).show();',
                    'None of the above'
                ],
                'answer' => 2, // C
                'explanation' => '`Toast.makeText(Context context, CharSequence text, int duration).show()` is the correct Android Toast invocation.',
            ],
            // Question 77
            [
                'part' => 'Mobile Application Development',
                'text' => 'In custom 2D graphics programming in Android, which class provides drawing primitive methods (e.g. `drawCircle()`, `drawRect()`, `drawBitmap()`) onto a bitmap surface?',
                'options' => ['MediaPlayer', 'Canvas', 'SurfaceHolder', 'PaintManager'],
                'answer' => 1, // B
                'explanation' => 'The `android.graphics.Canvas` class hosts drawing calls that write pixels to an underlying bitmap.',
            ],
            // Question 78
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which Android graphics class holds style and color information (such as stroke width, anti-aliasing, and fill color) used for drawing on a Canvas?',
                'options' => ['Canvas', 'Paint', 'ShaderBox', 'MediaRecorder'],
                'answer' => 1, // B
                'explanation' => 'The `android.graphics.Paint` class specifies geometry styling, colors, and typeface settings for Canvas operations.',
            ],
            // Question 79
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which Android framework class in the `android.media` package is used to control playback of audio and video files or streams?',
                'options' => ['MediaCodecOnly', 'MediaPlayer', 'AudioMixer', 'VideoSurface'],
                'answer' => 1, // B
                'explanation' => '`MediaPlayer` manages audio/video playback from local resources, assets, or network streams.',
            ],
            // Question 80
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which statement is FALSE regarding standard Android Studio project directory structure?',
                'options' => [
                    'Image graphics and icon XML drawables reside in `res/drawable/`.',
                    'Color definitions and string constants reside in `res/values/`.',
                    'Java/Kotlin application source files are placed inside the `res/` resource directory.',
                    'Application source code files reside in `app/src/main/java/`.'
                ],
                'answer' => 2, // C
                'explanation' => 'Java/Kotlin source code belongs in `src/main/java/` (or `kotlin/`), while `res/` is strictly for XML resources, layouts, drawables, and values.',
            ],
            // Question 81
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which Android UI ViewGroup widget displays a vertically scrollable list of items backed by an `Adapter` (e.g. `ArrayAdapter` or `CursorAdapter`)?',
                'options' => ['TextView', 'ImageView', 'ListView / RecyclerView', 'EditText'],
                'answer' => 2, // C
                'explanation' => '`ListView` (and modern `RecyclerView`) binds to an Adapter to render scrollable lists of data items.',
            ],
            // Question 82
            [
                'part' => 'Computer Networks & VLANs',
                'text' => 'Which Layer 2 switched network technology partitions a physical switch into multiple isolated broadcast domains based on functional department or security requirements?',
                'options' => ['NAT', 'VPN', 'DMZ', 'VLAN (Virtual Local Area Network)'],
                'answer' => 3, // D
                'explanation' => 'A VLAN logically segments a switched network into distinct broadcast domains independent of physical location.',
            ],
            // Question 83
            [
                'part' => 'Operating Systems & Administration',
                'text' => 'In Microsoft Windows administrative account management, how is a standard user granted local administrative privileges?',
                'options' => [
                    'By adding the user account to the local `Administrators` group',
                    'By resetting their desktop wallpaper',
                    'By disabling the Windows Defender firewall',
                    'By enabling the guest account'
                ],
                'answer' => 0, // A
                'explanation' => 'Membership in the built-in `Administrators` group grants full administrative control over the Windows system.',
            ],
            // Question 84
            [
                'part' => 'Operating Systems & Linux Administration',
                'text' => 'Which command is used in Linux to append a user to a secondary group (e.g. `sudo usermod -aG sudo username`)?',
                'options' => ['groupadd', 'usermod', 'passwd', 'chown'],
                'answer' => 1, // B
                'explanation' => '`usermod` (user modify) with options `-aG` adds a user to supplementary groups.',
            ],
            // Question 85
            [
                'part' => 'Operating Systems & Windows',
                'text' => 'Which native Windows tool is used to perform full Bare-Metal Recovery and restore a complete System Image backup?',
                'options' => ['Disk Defragmenter', 'Windows Memory Diagnostic', 'Task Manager', 'Windows Backup and Restore / Recovery Environment (WinRE)'],
                'answer' => 3, // D
                'explanation' => 'Windows Recovery Environment / Backup & Restore restores system image images to re-image drives.',
            ],
            // Question 86
            [
                'part' => 'Operating Systems & Windows Administration',
                'text' => 'Which protocol and client utility (running over port 3389) allows an administrator to interactively manage a remote Windows computer GUI session?',
                'options' => ['Remote Desktop Connection (RDP)', 'Telnet', 'TFTP Client', 'Finger'],
                'answer' => 0, // A
                'explanation' => 'Remote Desktop Connection uses the Remote Desktop Protocol (RDP / TCP 3389) for graphical remote administration.',
            ],
            // Question 87
            [
                'part' => 'Information Security',
                'text' => 'A weakness or security flaw in system hardware, software design, implementation, or operational configuration that can be leveraged by a threat actor is a:',
                'options' => ['Security Policy', 'Threat', 'Attack Vector', 'Vulnerability'],
                'answer' => 3, // D
                'explanation' => 'A vulnerability is an internal flaw or weakness in an asset that can be exploited by threats.',
            ],
            // Question 88
            [
                'part' => 'Information Security & Cyber Attacks',
                'text' => 'Which category of cyber attack aims to exhaust system bandwidth or computing resources, rendering services unavailable to legitimate authorized users?',
                'options' => ['Passive Reconnaissance', 'Denial of Service (DoS / DDoS)', 'Social Engineering Phishing', 'Ciphertext Exfiltration'],
                'answer' => 1, // B
                'explanation' => 'Denial of Service (DoS) attacks flood servers with traffic or exploit crashes to deny availability to legitimate users.',
            ],
            // Question 89
            [
                'part' => 'Information Security Governance',
                'text' => 'An organizational directive stating "All enterprise employees must update and change their system passwords every 60 days following complexity rules" is an example of an organizational:',
                'options' => ['Technical Vulnerability', 'Security Control Tool', 'Security Policy', 'Security Exploit'],
                'answer' => 2, // C
                'explanation' => 'A Security Policy is a high-level executive management statement establishing mandatory security rules and standards.',
            ],
            // Question 90
            [
                'part' => 'Computer Hardware & Expansion Buses',
                'text' => 'Which legacy dedicated expansion slot architecture was specifically engineered by Intel in 1997 to provide direct high-speed memory access for 3D graphics cards before being succeeded by PCIe?',
                'options' => ['Legacy 33MHz PCI', 'SCSI Bus', 'Accelerated Graphics Port (AGP)', 'ISA 8-bit Slot'],
                'answer' => 2, // C
                'explanation' => 'AGP (Accelerated Graphics Port) was a dedicated point-to-point bus designed specifically for 3D video cards.',
            ],
            // Question 91
            [
                'part' => 'Computer Hardware & Peripherals',
                'text' => 'A corporate user needs to connect dual external monitors, gigabit Ethernet, external keyboard/mouse, and multiple USB peripherals to their laptop with a single cable attachment. Which accessory is designed for this purpose?',
                'options' => ['Passive USB adapter', 'Simple power splitter', 'Docking Station / Thunderbolt Dock', 'VGA cable'],
                'answer' => 2, // C
                'explanation' => 'A Docking Station replicates and expands laptop connectivity (displays, network, power, peripherals) through a unified dock interface.',
            ],
            // Question 92
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => 'Which preventive maintenance procedure is recommended to prevent thermal throttling and hardware overheating in desktop and server systems?',
                'options' => [
                    'Reformatting the hard disk daily',
                    'Ensuring proper case airflow ventilation and using compressed air to clean accumulated dust from heatsink cooling fans',
                    'Increasing CPU clock voltage',
                    'Disabling BIOS power management'
                ],
                'answer' => 1, // B
                'explanation' => 'Removing dust buildup and maintaining unobstructed ventilation ensures heatsinks and fans dissipate heat effectively.',
            ],
            // Question 93
            [
                'part' => 'Computer Hardware & Architecture',
                'text' => 'Which internal computer hardware expansion component contains dedicated video memory (VRAM) and GPU processors responsible for rendering visual imagery to display monitors?',
                'options' => ['Dedicated Graphics Card (GPU / Video Card)', 'Sound Card', 'Network Interface Card (NIC)', 'SATA Controller'],
                'answer' => 0, // A
                'explanation' => 'The Graphics Processing Unit (GPU) / Video Card processes graphics pipelines and sends digital display signals to monitors.',
            ],
            // Question 94
            [
                'part' => 'Data Center Safety & Maintenance',
                'text' => 'According to standard NFPA fire safety classifications, which Class of fire extinguisher is specifically formulated for extinguishing combustible metal fires (e.g. magnesium, potassium, titanium)?',
                'options' => ['Class A (Ordinary combustibles)', 'Class B (Flammable liquids)', 'Class C (Electrical fires)', 'Class D (Combustible metals)'],
                'answer' => 3, // D
                'explanation' => 'Class D fire extinguishers use dry powder agents designed specifically for combustible metal fires.',
            ],
            // Question 95
            [
                'part' => 'Computer Hardware & Firmware Security',
                'text' => 'In PC BIOS/UEFI firmware security configuration, which password level prevents unauthorized users from altering hardware configuration settings in the BIOS setup utility?',
                'options' => ['Administrator / Supervisor Password', 'Windows Domain Password', 'HTTP Basic Auth Password', 'WPA2 Pre-Shared Key'],
                'answer' => 0, // A
                'explanation' => 'The BIOS Supervisor/Administrator password restricts access to the firmware setup menu, preventing unauthorized configuration changes.',
            ],
            // Question 96
            [
                'part' => 'Enterprise Application Development & ADO.NET',
                'text' => 'In ADO.NET data access architecture, which method call on a `DataAdapter` executes the SELECT command and populates a disconnected `DataSet`?',
                'options' => ['CustomerDataset.Fill(CustomerDataAdapter);', 'CustomerDataAdapter.Fill(CustomerDataset);', 'CustomerDataset.Load(CustomerDataAdapter);', 'CustomerDataAdapter.Save(CustomerDataset);'],
                'answer' => 1, // B
                'explanation' => '`DataAdapter.Fill(DataSet ds)` executes the underlying select command and fills the tables inside the DataSet.',
            ],
            // Question 97
            [
                'part' => 'Event-Driven Programming',
                'text' => 'What is the fundamental architectural difference between procedural standard programming and GUI Event-Driven programming?',
                'options' => [
                    'Standard programming cannot manipulate numbers.',
                    'Event-driven programming executes code in response to user-triggered events (button clicks, mouse movements, keystrokes) and message loops rather than a rigid top-down linear flow.',
                    'Event-driven programming does not support classes.',
                    'Standard programming requires web browsers.'
                ],
                'answer' => 1, // B
                'explanation' => 'Event-driven programming is asynchronous: execution flow is dictated by events (user actions, system messages) dispatched to event handlers.',
            ],
            // Question 98
            [
                'part' => 'Programming Fundamentals & VB.NET',
                'text' => 'In .NET string manipulation, how do you perform a culture-agnostic case-insensitive string equality comparison between two strings?',
                'options' => [
                    'Using `String.Compare(str1, str2, StringComparison.OrdinalIgnoreCase) == 0`',
                    'Using the `=` assignment operator with no options',
                    'Using regex replace only',
                    'String comparison cannot be made case-insensitive in .NET'
                ],
                'answer' => 0, // A
                'explanation' => '`String.Compare(s1, s2, StringComparison.OrdinalIgnoreCase)` performs fast, reliable, case-insensitive ordinal string comparisons.',
            ],
            // Question 99
            [
                'part' => 'Event-Driven Programming',
                'text' => 'Which of the following application scenarios represents a classic event-driven system architecture?',
                'options' => [
                    'A continuous offline batch calculating script running non-interactively on a cluster',
                    'A linear command-line utility that computes Pi to 100 digits and exits',
                    'A graphical video game or GUI desktop application that listens for keyboard presses, mouse clicks, and window resizing events to update its state',
                    'A passive configuration text file'
                ],
                'answer' => 2, // C
                'explanation' => 'Interactive GUI applications and games continuously monitor event queues (keystrokes, clicks) and dispatch handler routines.',
            ],
            // Question 100
            [
                'part' => 'Event-Driven Programming & UI Controls',
                'text' => 'In .NET Windows Forms and WPF desktop development, which UI container control is standardly used to display tabular, multi-column datasets with sorting and editing capabilities?',
                'options' => ['DataGridView / DataGrid', 'ListBox', 'TreeView', 'Label'],
                'answer' => 0, // A
                'explanation' => '`DataGridView` provides a customizable, bindable grid for displaying tabular data with rows and columns.',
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for BS IT Mock Exam (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

