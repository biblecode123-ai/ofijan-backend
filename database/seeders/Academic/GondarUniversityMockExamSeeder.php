<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GondarUniversityMockExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Gondar University Mock Examination...');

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

        // 2. Resolve or create Computer Science / IT Department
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
            ['exam_title' => 'Gondar University Mock Exam'],
            [
                'description' => 'Gondar University Comprehensive Exit Mock Examination featuring 120 questions covering Java OOP & Inheritance, Database Normalization & ACID Transactions, Project Management & Quality, Information Retrieval, Multimedia, Security, Networks, and Data Mining.',
                'academic_year' => '2015 E.C.',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 180,
                'is_active' => 1,
                'created_by' => $userId,
            ]
        );

        // 4. Topics helper cache
        $topicCache = [];
        $getTopicId = function (string $topicName) use (&$topicCache): int {
            if (isset($topicCache[$topicName])) {
                return $topicCache[$topicName];
            }

            // `topics` only has topic_name (no name / department_id / created_by columns).
            $tId = DB::table('topics')->where('topic_name', $topicName)->value('id');
            if (! $tId) {
                $tId = DB::table('topics')->insertGetId([
                    'topic_name' => $topicName,
                    'description' => $topicName . ' questions for exit examination.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $topicCache[$topicName] = $tId;
            return $tId;
        };

        // 5. Clean up existing questions for idempotency
        $existingQIds = DB::table('exam_questions')
            ->where('exam_id', $exam->id)
            ->pluck('question_id')
            ->toArray();

        if (!empty($existingQIds)) {
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('question_options')->whereIn('question_id', $existingQIds)->delete();
            DB::table('questions')->whereIn('id', $existingQIds)->delete();
        }

        // 6. Questions definition (120 Questions)
        $questions = [
            [
                'part' => 'Java OOP & Type Hierarchies',
                'text' => "Which statement displays \"true\" based on the code?",
                'options' => ['(new Cylinder) instanceof Polygon', 'S1 instanceof BasicShapes', 'BS1 instanceof Ellipse', 'S1 instanceof Cylinder'],
                'answer' => 1, // B
                'explanation' => "S1 (Square) inherits from Rectangle → Polygon → BasicShapes.",
            ],
            [
                'part' => 'Database Systems & Relational Theory',
                'text' => "One of the following statements is incorrect?",
                'options' => ['Every row must be unique', 'Every attribute value must be atomic', 'Attribute names must be unique', 'Order of columns and rows must be relevant'],
                'answer' => 3, // D
                'explanation' => "Column/row order is NOT relevant in relational model.",
            ],
            [
                'part' => 'IT Project Management & Scope Management',
                'text' => "______ progressively elaborates the characteristics of the service.",
                'options' => ['Product scope description', 'Project exclusion', 'Acceptance criteria', 'Constraints'],
                'answer' => 0, // A
                'explanation' => "Product scope description.",
            ],
            [
                'part' => 'IT Project Management & Frameworks',
                'text' => "Project Management Framework is designed to ensure.",
                'options' => ['Clarity', 'Alignment', 'Traceability', 'All are correct'],
                'answer' => 3, // D
                'explanation' => "All are correct.",
            ],
            [
                'part' => 'Java Programming & Constructors',
                'text' => "Which is a correct syntax invocation of a Constructor?",
                'options' => ['JavaFinalExam = new JavaFinalExam()', 'JavaFinalExam("Feven","50")', 'new JavaFinalExam()', 'JavaFinalExam = new JavaFinalExam("Feven","50")'],
                'answer' => 2, // C
                'explanation' => "new JavaFinalExam() invokes constructor.",
            ],
            [
                'part' => 'Web Development & HTTP Protocols',
                'text' => "If file doesn't exist on server, what is HTTP response code?",
                'options' => ['Server error 5xx', 'Client error 4xx', 'Informational 1xx', 'Success 2xx'],
                'answer' => 1, // B
                'explanation' => "404 = Client error 4xx.",
            ],
            [
                'part' => 'Web Development & PHP Scripting',
                'text' => "Output of PHP getdate() program?",
                'options' => ['Today\'s date: Monday-April-4-2008', 'Today\'s date: Monday-4-4-2008', 'Today\'s date: 2-4-4-2008', 'Today\'s date: Friday-1-13-2012'],
                'answer' => 0, // A
                'explanation' => "wday=Monday, mon=April, mday=4, year=2008.",
            ],
            [
                'part' => 'Distributed Database Systems & Query Processing',
                'text' => "The Aim OF ______ is to transform high-level query into RA query and check syntax/semantics.",
                'options' => ['Query Optimization', 'Query processing', 'Query Decomposition', 'Horizontal and Vertical Fragmentation'],
                'answer' => 2, // C
                'explanation' => "Query Decomposition.",
            ],
            [
                'part' => 'Multimedia Systems & Digital Video',
                'text' => "True about digital video except:",
                'options' => ['Nonlinear video editing is impossible', 'Ease of encryption', 'Almost all digital video uses composite video', 'Repeated recording degrades image quality'],
                'answer' => 1, // B
                'explanation' => "Ease of encryption is an advantage, not exception.",
            ],
            [
                'part' => 'IT Project Management & Planning',
                'text' => "Main purpose of ______ is to guide the execution of projects.",
                'options' => ['Project Planning', 'Cost Benefit Analysis', 'Project Execution', 'None'],
                'answer' => 0, // A
                'explanation' => "Project Planning.",
            ],
            [
                'part' => 'Knowledge Management & Organizational Innovation',
                'text' => "Major goal of Knowledge Management is to:",
                'options' => ['Convert all tacit to explicit', 'Promote knowledge reuse and organizational innovation', 'Formalize content management', 'Ensure all knowledge resides in organization'],
                'answer' => 1, // B
                'explanation' => "Promote reuse and innovation.",
            ],
            [
                'part' => 'Java Memory Management & Garbage Collection',
                'text' => "Object becomes candidate for garbage collection when:",
                'options' => ['No longer referenced by any reference variable', 'Class no longer in use', 'Object not initialized', 'Class not defined'],
                'answer' => 0, // A
                'explanation' => "No references = eligible for GC.",
            ],
            [
                'part' => 'Enterprise Resource Planning & Supply Chain',
                'text' => "The process of obtaining goods and services from enterprise is called",
                'options' => ['Logistics', 'Procurement', 'Purchasing', 'Integration'],
                'answer' => 1, // B
                'explanation' => "Procurement.",
            ],
            [
                'part' => 'Information Retrieval & Text Processing',
                'text' => "Removing common words like \"a\", \"an\", \"the\" before indexing is:",
                'options' => ['Lemmatization', 'Stop word removal', 'Inverted indexing', 'Normalization'],
                'answer' => 1, // B
                'explanation' => "Stop word removal.",
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => "Set of processes to create, gather, store, transfer, and apply knowledge:",
                'options' => ['organizational learning', 'knowledge management', 'organizational memory', 'knowledge assets'],
                'answer' => 1, // B
                'explanation' => "Knowledge management.",
            ],
            [
                'part' => 'Computer Networks & Media Access Control',
                'text' => "Set of rules defining how computer puts/takes data from network cable:",
                'options' => ['Access method', 'Collision', 'Demand priority', 'Token passing'],
                'answer' => 0, // A
                'explanation' => "Access method.",
            ],
            [
                'part' => 'Enterprise Information Systems & ERP',
                'text' => "ERP stands for:",
                'options' => ['Enterprise resource program', 'Enterprise requirement plan', 'Enterprise resource planning', 'None'],
                'answer' => 2, // C
                'explanation' => "Enterprise Resource Planning.",
            ],
            [
                'part' => 'Web Development & CSS Styling',
                'text' => "CSS written inside a tag is called:",
                'options' => ['External', 'Embedded', 'Inline', 'Tagged'],
                'answer' => 2, // C
                'explanation' => "Inline CSS.",
            ],
            [
                'part' => 'Information Retrieval & Text Modeling',
                'text' => "Vocabulary size of text can be estimated using:",
                'options' => ['Scientific law', 'Zipf\'s law', 'Heaps\' law', 'Inverted index rule'],
                'answer' => 2, // C
                'explanation' => "Heaps' law.",
            ],
            [
                'part' => 'Database Systems & Concurrency Control',
                'text' => "Two transaction properties mostly used in concurrency control are:",
                'options' => ['Atomicity and Consistency', 'Consistency and Isolation', 'Isolation and Durability', 'None'],
                'answer' => 1, // B
                'explanation' => "Consistency and Isolation.",
            ],
            [
                'part' => 'Computer Networks & IP Routing',
                'text' => "Using a variable number of bits to specify network ID:",
                'options' => ['ARP', 'CIDR', 'RARP', 'MAC'],
                'answer' => 1, // B
                'explanation' => "CIDR.",
            ],
            [
                'part' => 'Information Retrieval & Search Engines',
                'text' => "Applications of IR?",
                'options' => ['Indexing', 'Web search', 'Query processing', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Information Retrieval Architecture',
                'text' => "Components of IR?",
                'options' => ['Vocabulary subsystem', 'Searching subsystem', 'Matching subsystem', 'None'],
                'answer' => 3, // D
                'explanation' => "All are components (None = correct).",
            ],
            [
                'part' => 'Object-Oriented Programming & Polymorphism',
                'text' => "What is method overloading?",
                'options' => ['Different name same parameter', 'Same name same parameter', 'Different name same signature', 'Same name different signature'],
                'answer' => 3, // D
                'explanation' => "Same name, different signature.",
            ],
            [
                'part' => 'Multimedia Systems & Digital Video',
                'text' => "Advantage of digital representation of video?",
                'options' => ['Direct access enables simple nonlinear editing', 'Repeated recording degrades quality', 'Uses composite video', 'None'],
                'answer' => 0, // A
                'explanation' => "Direct access enables nonlinear editing.",
            ],
            [
                'part' => 'Multimedia Systems & Digital Images',
                'text' => "Approximate size of 640×480 monochrome image in kilobits?",
                'options' => ['300', '307200', '37.6', '2409.4'],
                'answer' => 0, // A
                'explanation' => "307,200 bits ≈ 300 kilobits.",
            ],
            [
                'part' => 'Database Systems & Concurrency Control',
                'text' => "Disadvantage of locking?",
                'options' => ['Does not control concurrency', 'Not atomic', 'Not durable', 'Poor degree of concurrency'],
                'answer' => 3, // D
                'explanation' => "Poor concurrency.",
            ],
            [
                'part' => 'Web Development & Distributed Systems',
                'text' => "Purpose of CDN in internet programming?",
                'options' => ['Improve performance via caching closer to client', 'Request resources without reloading', 'Execute server-side code', 'Store data'],
                'answer' => 0, // A
                'explanation' => "CDN caches content closer to clients.",
            ],
            [
                'part' => 'Organizational Behavior & Change Management',
                'text' => "What provokes organizational change?",
                'options' => ['Deal with new markets', 'Increase productivity', 'Refrain customers', 'A and B'],
                'answer' => 3, // D
                'explanation' => "A and B.",
            ],
            [
                'part' => 'Database Systems & Transaction States',
                'text' => "Transaction enters which state after final statement?",
                'options' => ['Active', 'Committed', 'Partially committed', 'Abort'],
                'answer' => 2, // C
                'explanation' => "Partially committed.",
            ],
            [
                'part' => 'Database Systems & Normalization',
                'text' => "Activity performed in Fourth Normalization?",
                'options' => ['Remove join dependencies', 'Remove multivalued dependencies', 'Add redundant data', 'A&C'],
                'answer' => 1, // B
                'explanation' => "4NF removes multivalued dependencies.",
            ],
            [
                'part' => 'Data Management & Data Quality',
                'text' => "Data quality metric referring to absence of missing attributes/values?",
                'options' => ['Consistency', 'Completeness', 'Accuracy', 'Timeliness'],
                'answer' => 1, // B
                'explanation' => "Completeness.",
            ],
            [
                'part' => 'Software Testing & Quality Assurance',
                'text' => "Finds differences between what system does and users' expectations?",
                'options' => ['Reliability testing', 'Usability testing', 'Unit testing', 'System testing'],
                'answer' => 1, // B
                'explanation' => "Usability testing.",
            ],
            [
                'part' => 'Systems Analysis & Object-Oriented Design',
                'text' => "Not correct about object-oriented system analysis and design?",
                'options' => ['Requirement is a feature system must have', 'Essential use case conveys important aspects', 'Requirement validation ensures right product', 'All'],
                'answer' => 3, // D
                'explanation' => "All are correct.",
            ],
            [
                'part' => 'Software Engineering & Process Models',
                'text' => "Most important feature of spiral model?",
                'options' => ['Efficiency management', 'Time management', 'Risk management', 'Quality management'],
                'answer' => 2, // C
                'explanation' => "Risk management.",
            ],
            [
                'part' => 'IT Project Management & Project Selection',
                'text' => "Method true for selecting projects?",
                'options' => ['Broad organizational needs', 'NPV or financial analyses', 'Balanced scorecard', 'All are correct'],
                'answer' => 3, // D
                'explanation' => "All are correct.",
            ],
            [
                'part' => 'Information Security & Cryptography',
                'text' => "Which network security service assures message not altered by third party?",
                'options' => ['Confidentiality', 'Integrity', 'Authentication', 'Nonrepudiation'],
                'answer' => 1, // B
                'explanation' => "Integrity.",
            ],
            [
                'part' => 'Data Mining & Machine Learning',
                'text' => "Major tasks of data preprocessing?",
                'options' => ['Data Understanding', 'Data integration', 'Data cleansing', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Information Security & Vulnerability Assessment',
                'text' => "Cause for systems vulnerable?",
                'options' => ['Accessibility of networks', 'Disasters', 'Loss/theft of devices', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Distributed Database Systems',
                'text' => "Heterogeneous distributed database?",
                'options' => ['Same DBMS, not distributed', 'Same DBMS, distributed', 'Different DBMS, not distributed', 'Different DBMS, distributed'],
                'answer' => 3, // D
                'explanation' => "Different DBMS, distributed.",
            ],
            [
                'part' => 'Information Security & Physical Security',
                'text' => "Layer of physical security?",
                'options' => ['Intrusion detection', 'Video monitoring', 'Personnel Identification', 'All'],
                'answer' => 3, // D
                'explanation' => "All are physical security layers.",
            ],
            [
                'part' => 'Web Development & Server-Side Frameworks',
                'text' => "Server-side framework commonly used in web development?",
                'options' => ['Angular', 'React', 'Node.js', 'Vue.js'],
                'answer' => 2, // C
                'explanation' => "Node.js.",
            ],
            [
                'part' => 'Artificial Intelligence & Intelligent Agents',
                'text' => "Software program using built-in/learned knowledge base to carry out specific repetitive tasks?",
                'options' => ['Expert system', 'Intelligent agent', 'Genetic algorithms', 'Neural network'],
                'answer' => 1, // B
                'explanation' => "Intelligent agent.",
            ],
            [
                'part' => 'Database Systems & Transaction Isolation',
                'text' => "Transaction isolation level specified by SQL standard?",
                'options' => ['Serializable', 'Repeatable read', 'Read committed', 'All of the mentioned'],
                'answer' => 3, // D
                'explanation' => "All of the mentioned.",
            ],
            [
                'part' => 'Information Security & Threat Modeling',
                'text' => "Attack category?",
                'options' => ['Interruption', 'Interception', 'Modification', 'None'],
                'answer' => 3, // D
                'explanation' => "All are attack categories (None = correct).",
            ],
            [
                'part' => 'Information Retrieval & Text Stemming',
                'text' => "False about Stemming?",
                'options' => ['Techniques to find root/stem of word', 'Used to improve IR effectiveness', 'Crude heuristic that chops word ends', 'None'],
                'answer' => 3, // D
                'explanation' => "None (all are true).",
            ],
            [
                'part' => 'Machine Learning & Model Evaluation',
                'text' => "NOT a method of model evaluation?",
                'options' => ['Cross-validation', 'Grid search', 'Dimensional reduction', 'Holdout validation'],
                'answer' => 2, // C
                'explanation' => "Dimensional reduction.",
            ],
            [
                'part' => 'Information Security & Cryptography',
                'text' => "Not a part of cryptographic system?",
                'options' => ['Type of operations', 'Number of keys', 'A and B', 'None'],
                'answer' => 3, // D
                'explanation' => "None (all are parts).",
            ],
            [
                'part' => 'Enterprise Systems & ERP Architecture',
                'text' => "True about enterprise system?",
                'options' => ['Integrated software modules + central database', 'One company one central database', 'Collects data from many divisions', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Knowledge Management & Types of Knowledge',
                'text' => "Knowledge that can be articulated, codified, stored?",
                'options' => ['Explicit knowledge', 'Tacit knowledge', 'Procedural knowledge', 'Declarative knowledge'],
                'answer' => 0, // A
                'explanation' => "Explicit knowledge.",
            ],
            [
                'part' => 'Database Systems & Data Modeling',
                'text' => "Provides concepts describing how data is stored in computer?",
                'options' => ['Internal data model', 'High-level data model', 'Physical data model', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => "Which statement is false?",
                'options' => ['Recall is fraction of relevant documents retrieved', 'Precision is fraction of relevant documents retrieved', 'Recall = ability to find all relevant items', 'Precision = percentage of retrieved documents that are relevant'],
                'answer' => 1, // B
                'explanation' => "Precision = fraction of retrieved documents that are relevant (not fraction of relevant retrieved).",
            ],
            [
                'part' => 'Information Retrieval & Vector Space Model',
                'text' => "Disadvantages of Vector Model?",
                'options' => ['Long documents poorly represented', 'Term weights not binary', 'Allows partial matching', 'None'],
                'answer' => 0, // A
                'explanation' => "Long documents poorly represented.",
            ],
            [
                'part' => 'Information Retrieval Systems',
                'text' => "True about information retrieval and storage?",
                'options' => ['Retrieve information matching user\'s query', 'Retrieving relevant info from collection', 'Searching relevant docs from large corpus', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'IT Project Management & Project Initiation',
                'text' => "Helpful for developing project charter?",
                'options' => ['Business case', 'Enterprise environmental factors', 'Agreements', 'All of the above'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'IT Project Management & Communication',
                'text' => "NOT a problem faced with IS Projects?",
                'options' => ['Lack of Leadership', 'Lifecycle Problems', 'Sufficient Communication Process', 'All of the above'],
                'answer' => 2, // C
                'explanation' => "Sufficient communication is not a problem.",
            ],
            [
                'part' => 'Information Retrieval & Search Architecture',
                'text' => "Not included as stage within process of information retrieval?",
                'options' => ['Understanding and processing of queries', 'Representing Collections of Documents', 'Retrieval of appropriate documents', 'None'],
                'answer' => 3, // D
                'explanation' => "None (all are stages).",
            ],
            [
                'part' => 'IT Project Management & Change Control',
                'text' => "NOT the main objectives of integrated change control?",
                'options' => ['Influencing factors that create changes', 'Determining change has occurred', 'Managing actual changes', 'None of the above'],
                'answer' => 3, // D
                'explanation' => "None of the above.",
            ],
            [
                'part' => 'IT Project Management Fundamentals',
                'text' => "True about a project?",
                'options' => ['Set of activities with defined start/end', 'Application of knowledge/skills/tools', 'Everything needed on time and budget', 'All of the above'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Web Development & HTTP Form Handling',
                'text' => "True about GET and POST form submission methods?",
                'options' => ['POST can submit unlimited data whereas GET is limited', 'In GET, data put in request body', 'In POST, data appended to URL', 'GET and POST equally fast'],
                'answer' => 0, // A
                'explanation' => "POST unlimited data, GET limited.",
            ],
            [
                'part' => 'Web Development & State Management',
                'text' => "True about session and cookies?",
                'options' => ['Cookies can be disabled on client machine but sessions are not', 'Session stored on web server, cookies on client', 'Cookies stay on client until expiry', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Java I/O Streams & Class Hierarchy',
                'text' => "Correct hierarchy of input/output streams?",
                'options' => ['InputStream → BufferedInputStream → DataInputStream → PrintStream', 'OutputStream → FilterOutputStream → DataOutputStream', 'InputStream → BufferedInputStream → FileInputStream → DataInputStream', 'OutputStream → FileOutputStream → DataOutputStream → BufferedOutputStream'],
                'answer' => 1, // B
                'explanation' => "OutputStream → FilterOutputStream → DataOutputStream.",
            ],
            [
                'part' => 'Java OOP & Abstract Classes',
                'text' => "Correct syntax declaration for abstract class?",
                'options' => ['public class abstract Class_name[..]', 'public abstract class Class_name[..]', 'abstract public class Class_name[..]', 'public class Class_name abstract [..]'],
                'answer' => 1, // B
                'explanation' => "public abstract class Class_name.",
            ],
            [
                'part' => 'Multimedia Systems & Databases',
                'text' => "Potential challenge in Multimedia database?",
                'options' => ['Data', 'Storage', 'Modeling', 'Design'],
                'answer' => 0, // A
                'explanation' => "Data.",
            ],
            [
                'part' => 'Data Mining & Predictive Modeling',
                'text' => "Predictive modeling task?",
                'options' => ['Summarization', 'Time series analysis', 'Sequence discovery', 'All of the above'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Database Systems & NoSQL Databases',
                'text' => "Example of Non-Relational Database?",
                'options' => ['MongoDB', 'SQL', 'MySQL', 'Oracle'],
                'answer' => 0, // A
                'explanation' => "MongoDB.",
            ],
            [
                'part' => 'Java OOP & Interfaces',
                'text' => "Correct about Interface?",
                'options' => ['A class extends multiple interfaces', 'An interface can implement multiple interfaces', 'Interfaces are abstract classes but can be instantiated', 'All methods in an interface are abstract'],
                'answer' => 3, // D
                'explanation' => "All interface methods are abstract.",
            ],
            [
                'part' => 'Knowledge Management & Collaboration Tools',
                'text' => "Most suitable for different place, same time conditions in knowledge sharing?",
                'options' => ['Face to face meeting', 'Peer to Peer shared computer', 'Video conferencing', 'E-Mail'],
                'answer' => 2, // C
                'explanation' => "Video conferencing.",
            ],
            [
                'part' => 'Java OOP & Final Keyword',
                'text' => "Not correct about final classes?",
                'options' => ['final classes cannot be inherited', 'final class includes final methods and final datafields', 'final classes can be instantiated', 'Implementation of final class methods is determined by child class'],
                'answer' => 3, // D
                'explanation' => "Final class methods cannot be overridden by child class.",
            ],
            [
                'part' => 'Multimedia Systems & Audio Processing',
                'text' => "Not true about characteristics of sound wave?",
                'options' => ['Increased frequency yields high pitch', 'As amplitude increases, loudness decreases', 'Frequency determined by counting cycles', 'Amplitude determined by height of signal'],
                'answer' => 1, // B
                'explanation' => "Loudness increases with amplitude.",
            ],
            [
                'part' => 'Java OOP & Inheritance',
                'text' => "Not true about Inheritance?",
                'options' => ['Java supports single inheritance', 'Elements inherited are protected and public', 'Inheritance helps reuse code', 'Final methods, private methods, or static methods can be inherited'],
                'answer' => 3, // D
                'explanation' => "Final/private/static methods cannot be inherited.",
            ],
            [
                'part' => 'Multimedia Systems & Databases',
                'text' => "Not true about multimedia database?",
                'options' => ['Deals with large media files', 'Allows automatic data analysis', 'Works better without data structures and indexing', 'None'],
                'answer' => 2, // C
                'explanation' => "Multimedia DBs need indexing.",
            ],
            [
                'part' => 'Software Engineering & System Testing',
                'text' => "Not true about system testing?",
                'options' => ['Test of functional requirements', 'Test of nonfunctional requirements', 'Installation testing', 'None'],
                'answer' => 3, // D
                'explanation' => "None (all are true).",
            ],
            [
                'part' => 'Database Systems & ER Modeling',
                'text' => "Represented by using double line diamond?",
                'options' => ['Strong entity', 'Weak entity', 'Strong relationship', 'Weak relationship'],
                'answer' => 3, // D
                'explanation' => "Weak relationship.",
            ],
            [
                'part' => 'Systems Analysis & Design',
                'text' => "True about analysis?",
                'options' => ['Problems rather than solutions', 'Doesn\'t clarify implications of cost/benefits', 'Recombination rather than decomposition', 'All'],
                'answer' => 0, // A
                'explanation' => "Analysis focuses on problems, not solutions.",
            ],
            [
                'part' => 'Object-Oriented Design & Principles',
                'text' => "True about object-oriented concepts?",
                'options' => ['Aggregation: binding attributes and methods together', 'Abstraction picks relevant and suppresses characteristics', 'Coupling is measure of how much item makes sense', 'None'],
                'answer' => 3, // D
                'explanation' => "None (A and C are incorrect).",
            ],
            [
                'part' => 'Java OOP & Keywords',
                'text' => "True about \"super\" keyword?",
                'options' => ['Invoke constructor inside another constructor', 'Invoke hidden method of parent class', 'Declare constant variables', 'Represent current local variable'],
                'answer' => 1, // B
                'explanation' => "super invokes parent class method.",
            ],
            [
                'part' => 'Java Programming & Static Members',
                'text' => "Which one is true?",
                'options' => ['Static variables and methods can be used from instance methods', 'Static variables and methods belong to class as whole', 'Static variables and methods can be used from static methods', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Multimedia Systems & Digital Images',
                'text' => "Wrong about image?",
                'options' => ['Number of pixels determines resolution', 'Larger image size always yields better quality', 'Image resolution = spacing of pixels measured in pixel/inch', 'Decreasing size increases resolution'],
                'answer' => 2, // C
                'explanation' => "Resolution measured in pixels per inch (PPI), not pixel/inch.",
            ],
            [
                'part' => 'Java File I/O & java.io.File',
                'text' => "Method returns Boolean for File object?",
                'options' => ['f.getParent()', 'f.lastModified()', 'f.getPath()', 'f.renameTo(fz)'],
                'answer' => 3, // D
                'explanation' => "renameTo() returns boolean.",
            ],
            [
                'part' => 'Multimedia Systems & Media Classification',
                'text' => "Multimedia file format that is time dependent?",
                'options' => ['Text', 'Audio', 'Image', 'Graphics'],
                'answer' => 1, // B
                'explanation' => "Audio.",
            ],
            [
                'part' => 'Information Retrieval Applications',
                'text' => "Not application of IR system?",
                'options' => ['Multimedia', 'Question and answer', 'Medical search engines', 'All'],
                'answer' => 3, // D
                'explanation' => "All are IR applications (question asks \"not\" but all are applications).",
            ],
            [
                'part' => 'Multimedia Systems & Color Spaces',
                'text' => "RGB color value closest to black?",
                'options' => ['(32, 32, 32)', '(64, 64, 64)', '(220, 220, 220)', '(216, 216, 216)'],
                'answer' => 0, // A
                'explanation' => "(32,32,32) closest to black (0,0,0).",
            ],
            [
                'part' => 'Information Security & Cryptography',
                'text' => "Security method used to transform message to make secure?",
                'options' => ['Cryptography', 'Firewalls', 'Proxy servers', 'Anti-viruses'],
                'answer' => 0, // A
                'explanation' => "Cryptography.",
            ],
            [
                'part' => 'Java I/O & Character vs Byte Streams',
                'text' => "True about byte-based and character-based streams?",
                'options' => ['Byte based streams files are platform dependent', 'Files of byte-based streams easily read by humans', 'Files of character-based streams more efficient', 'Files of character-based streams designed to be read by programs'],
                'answer' => 0, // A
                'explanation' => "Byte-based streams are platform dependent.",
            ],
            [
                'part' => 'Java I/O & File Streams',
                'text' => "Streams classes with direct access with external file?",
                'options' => ['BufferedInputStream and BufferedOutputStream', 'FileInputStream and FileOutputStream', 'DataInputStream and DataOutputStream', 'BufferedReader and PrintWriter'],
                'answer' => 1, // B
                'explanation' => "FileInputStream/FileOutputStream.",
            ],
            [
                'part' => 'Software Engineering & UML Diagrams',
                'text' => "Used to model the logic of usage scenarios?",
                'options' => ['Activity diagram', 'Sequence diagram', 'Package diagram', 'None'],
                'answer' => 1, // B
                'explanation' => "Sequence diagram.",
            ],
            [
                'part' => 'Database Systems & Concurrency Conflicts',
                'text' => "Sequence of operations that cannot cause conflict?",
                'options' => ['Read and Write', 'Read and Read', 'Write and Read', 'Write and Write'],
                'answer' => 1, // B
                'explanation' => "Read-Read.",
            ],
            [
                'part' => 'Information Retrieval Fundamentals',
                'text' => "True about Information Retrieval Process?",
                'options' => ['Information recorded in documents', 'Each document stored accessibly', 'Characteristic aspects of each document profile recorded', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Database Systems & Relational Theory',
                'text' => "Y is functionally dependent on X if",
                'options' => ['Y has only one value for X', 'Y has two values for X', 'Y has three values for X', 'Y has four values for X'],
                'answer' => 0, // A
                'explanation' => "One Y value per X.",
            ],
            [
                'part' => 'Database Systems & Relational Model',
                'text' => "Collection of tuples each containing values for fixed number of attributes:",
                'options' => ['Association', 'Relation', 'Aggregation', 'None'],
                'answer' => 1, // B
                'explanation' => "Relation.",
            ],
            [
                'part' => 'Database Systems & Relational Constraints',
                'text' => "Column or set of columns that refers to primary key in same or another table:",
                'options' => ['Primary key', 'Foreign key', 'Candidate key', 'Concatenated key'],
                'answer' => 1, // B
                'explanation' => "Foreign key.",
            ],
            [
                'part' => 'Database Systems & SQL Languages',
                'text' => "Set of principles concerned with how data is structured:",
                'options' => ['Data integrity', 'Data manipulation', 'Data definition', 'Data control'],
                'answer' => 2, // C
                'explanation' => "Data definition.",
            ],
            [
                'part' => 'Database Systems & Normalization',
                'text' => "Decomposition of complex data structure into relations, basis of relational databases:",
                'options' => ['Normalization', 'Fragmentation', 'Segmentation', 'none'],
                'answer' => 0, // A
                'explanation' => "Normalization.",
            ],
            [
                'part' => 'Web Development & PHP Scripting',
                'text' => "Function to convert string value into integer in PHP?",
                'options' => ['settype($variable,"integer")', 'strvar($variable,"integer")', 'setint($variable)', 'intvar($variable)'],
                'answer' => 0, // A
                'explanation' => "settype(\$variable,\"integer\").",
            ],
            [
                'part' => 'IT Project Management & Scope Management',
                'text' => "Adding small yet time-consuming features little by little:",
                'options' => ['Scope grope', 'Scope creep', 'Scope leap', 'Scope change'],
                'answer' => 1, // B
                'explanation' => "Scope creep.",
            ],
            [
                'part' => 'Data Mining & Data Exploration',
                'text' => "In which data preprocessing task is dataset characterizations (size, quantity, accuracy) described?",
                'options' => ['Describing data', 'Data cleansing', 'Verifying data quality', 'Data exploration'],
                'answer' => 0, // A
                'explanation' => "Describing data.",
            ],
            [
                'part' => 'Machine Learning & Data Preprocessing',
                'text' => "Most human-centric step for success of machine learning in data pre-processing:",
                'options' => ['Data exploration', 'Data cleaning', 'Data understanding', 'None'],
                'answer' => 2, // C
                'explanation' => "Data understanding.",
            ],
            [
                'part' => 'IT Project Management & Cost Estimating',
                'text' => "Type of cost estimate used for making many purchasing decisions with accurate estimates:",
                'options' => ['Rough order of magnitude', 'Definitive estimates', 'Budgetary estimate', 'All'],
                'answer' => 1, // B
                'explanation' => "Definitive estimates.",
            ],
            [
                'part' => 'Machine Learning & Classification',
                'text' => "Means of describing set of predetermined classes using training data set:",
                'options' => ['Model construction', 'Model usage', 'Testing data', 'All'],
                'answer' => 0, // A
                'explanation' => "Model construction.",
            ],
            [
                'part' => 'Data Mining & Data Preprocessing',
                'text' => "Clean and transform data to make ready for intended target:",
                'options' => ['Selection', 'Pre-processing', 'Transformation', 'Interpretation'],
                'answer' => 1, // B
                'explanation' => "Pre-processing.",
            ],
            [
                'part' => 'Information Security & Network Security',
                'text' => "Combination of hardware and software preventing unauthorized users from accessing private networks:",
                'options' => ['Firewall', 'Cryptosystem', 'Cryptanalysis', 'All'],
                'answer' => 0, // A
                'explanation' => "Firewall.",
            ],
            [
                'part' => 'Software Quality & Metrics',
                'text' => "Degree to which a system performs its intended function:",
                'options' => ['System outputs', 'Performance', 'Functionality', 'System inputs'],
                'answer' => 2, // C
                'explanation' => "Functionality.",
            ],
            [
                'part' => 'Enterprise Architecture & Information Silos',
                'text' => "Compartmentalized operating units isolated from environment:",
                'options' => ['Enterprise systems', 'Integrated system', 'Silos', 'A and C'],
                'answer' => 2, // C
                'explanation' => "Silos.",
            ],
            [
                'part' => 'IT Project Management & Organizational Assets',
                'text' => "Includes formal and informal plans, policies, procedures, guidelines... influencing project success:",
                'options' => ['Business case', 'Agreements', 'Enterprise environmental factors', 'Organizational process assets'],
                'answer' => 3, // D
                'explanation' => "Organizational process assets.",
            ],
            [
                'part' => 'IT Project Management & Economics',
                'text' => "Cost money that has been spent in the past:",
                'options' => ['Sunk cost', 'Indirect cost', 'Direct cost', 'All'],
                'answer' => 0, // A
                'explanation' => "Sunk cost.",
            ],
            [
                'part' => 'Information Security & Classical Ciphers',
                'text' => "Encryption technique performing permutation on plaintext letters:",
                'options' => ['Transposition technique', 'substitution technique', 'Both', 'None'],
                'answer' => 0, // A
                'explanation' => "Transposition technique.",
            ],
            [
                'part' => 'Information Security & Malware',
                'text' => "Rogue software program that attaches itself to other software programs or data files:",
                'options' => ['Worms', 'Trojan horses', 'SQL injection attacks', 'Viruses'],
                'answer' => 3, // D
                'explanation' => "Viruses.",
            ],
            [
                'part' => 'IT Project Management & Project Initiation',
                'text' => "New requirements imposed by management, government, or external influence:",
                'options' => ['Directives', 'Problems', 'Opportunities', 'A and C'],
                'answer' => 0, // A
                'explanation' => "Directives.",
            ],
            [
                'part' => 'Information Security & Attack Classification',
                'text' => "Unauthorized party gains access to an asset — attack on confidentiality:",
                'options' => ['Interruption', 'Interception', 'Modification', 'Fabrication'],
                'answer' => 1, // B
                'explanation' => "Interception.",
            ],
            [
                'part' => 'Database Systems & SQL Joins',
                'text' => "Provides ability to include unmatched rows in query results:",
                'options' => ['INNER JOIN', 'OUTER JOIN', 'SEMI JOIN', 'None'],
                'answer' => 1, // B
                'explanation' => "OUTER JOIN.",
            ],
            [
                'part' => 'Java File I/O & Streams',
                'text' => "Files created by byte-based streams and files created by character-based streams:",
                'options' => ['Input Stream files, Output Stream files', 'Binary files, text files', 'Reader files, Writer files', 'Character based files, byte-based files'],
                'answer' => 1, // B
                'explanation' => "Binary files, text files.",
            ],
            [
                'part' => 'Java OOP & Variables',
                'text' => "Variable created inside a class but outside any method, stores one data for all objects:",
                'options' => ['Instance variable', 'Local variable', 'Static variable', 'object'],
                'answer' => 2, // C
                'explanation' => "Static variable.",
            ],
            [
                'part' => 'Java I/O & Character Streams',
                'text' => "Reader and writer stream classes used for \"Line-Oriented\" I/O:",
                'options' => ['BufferedInputStream and BufferedOutputStream', 'FileReader and FileWriter', 'DataInputStream and DataOutputStream', 'BufferedReader and PrintWriter'],
                'answer' => 3, // D
                'explanation' => "BufferedReader and PrintWriter.",
            ],
            [
                'part' => 'Java I/O & Stream Concept',
                'text' => "Object that either delivers data to destination or takes data from source:",
                'options' => ['InputStream', 'OutputStream', 'Streams', 'Reader'],
                'answer' => 2, // C
                'explanation' => "Streams.",
            ],
            [
                'part' => 'Java OOP & Class Modifiers',
                'text' => "Class not extended by another class but can be instantiated:",
                'options' => ['Abstract class', 'Interface', 'Final class', 'class with private modifier'],
                'answer' => 2, // C
                'explanation' => "Final class.",
            ],
            [
                'part' => 'Java OOP & Class Modifiers',
                'text' => "Classes with data and methods, cannot create instance using new operator:",
                'options' => ['Abstract class', 'Interface', 'Final class', 'A class with private modifier'],
                'answer' => 0, // A
                'explanation' => "Abstract class.",
            ],
            [
                'part' => 'Java OOP & Core Pillars',
                'text' => "Ability of an object to take on many forms:",
                'options' => ['Inheritance', 'Encapsulation', 'Data Abstraction', 'Polymorphism'],
                'answer' => 3, // D
                'explanation' => "Polymorphism.",
            ],
            [
                'part' => 'Java OOP & Method Modifiers',
                'text' => "Method declared inside parent class but actual implementation determined by child class:",
                'options' => ['Instance method', 'Abstract method', 'Static method', 'Member method'],
                'answer' => 1, // B
                'explanation' => "Abstract method.",
            ],
            [
                'part' => 'Java OOP & Casting',
                'text' => "Technique used when program needs to perform subclass-specific operation on subclass object referenced by superclass variable:",
                'options' => ['Up-casting', 'Down-casting', 'Method Overriding', 'Method Overloading'],
                'answer' => 1, // B
                'explanation' => "Down-casting.",
            ],
        ];

        $labels = ['a', 'b', 'c', 'd', 'e'];
        $order = 1;

        DB::beginTransaction();
        try {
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for Gondar University Mock Exam (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

