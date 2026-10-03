<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdvancedProgrammingExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Advanced Programming MCQ Worksheet for Exit Exam 2015...');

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
            ['exam_title' => 'Advanced Programming MCQ Worksheet for Exit Exam 2015'],
            [
                'description' => 'Advanced Programming in Java MCQ Worksheet for Exit Exam covering Network Programming, Sockets, Servlets, JSP, JDBC, Multithreading, and Collections Framework.',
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
                'part' => 'Network Programming & Sockets',
                'text' => "Which one of the following is false about TCP and UDP?",
                'options' => ['TCP guaranteed delivery', 'TCP guarantees order', 'TCP slower', 'TCP uses Port number, but UDP does not', 'None'],
                'answer' => 3, // D
                'explanation' => "Both use port numbers.",
            ],
            [
                'part' => 'Java Web & Servlet Architecture',
                'text' => "Which one of the following is false about Servlet?",
                'options' => ['Needs web server with servlet engine', 'Server side script', 'Portable', 'Can handle multiple requests', 'None'],
                'answer' => 4, // E
                'explanation' => "None.",
            ],
            [
                'part' => 'Java Concurrency & Multithreading',
                'text' => "Which is multithreaded programming?",
                'options' => ['Two different processes run simultaneously', 'Two or more parts of same process run simultaneously', 'Many processes access same info', 'Single process access many sources', 'None'],
                'answer' => 1, // B
                'explanation' => "Two or more threads of same process.",
            ],
            [
                'part' => 'Java Network Programming & Sockets',
                'text' => "The client and server communication on top of TCP... which is the correct order?",
                'options' => ['i→iv→ii→v→iii', 'v→iii→ii→i→iv', 'iii→v→i→ii→iv', 'v→ii→i→iii→iv'],
                'answer' => 2, // C
                'explanation' => "Server socket → client socket → accept → communicate → close.",
            ],
            [
                'part' => 'Java Collections Framework',
                'text' => "Select all the incorrect statements about HashSet and LinkedHashSet",
                'options' => ['HashSet doesn\'t maintain insertion order', 'LinkedHashSet maintains ordering', 'HashSet doesn\'t necessarily maintain order', 'Both implement Set', 'Both implement SortedSet'],
                'answer' => 4, // E
                'explanation' => "Both implement SortedSet (incorrect).",
            ],
            [
                'part' => 'Java Thread Lifecycle',
                'text' => "Select the valid thread state transition?",
                'options' => ['Ready to waiting', 'Waiting to running', 'Ready to running', 'Running to ready', 'None'],
                'answer' => 2, // C
                'explanation' => "Ready→Running and Running→Ready.",
            ],
            [
                'part' => 'JavaServer Pages (JSP)',
                'text' => "Which tag is used to execute java source code in JSP?",
                'options' => ['Declaration Tag', 'Scriptlet tag', 'Expression tag', 'All', 'None'],
                'answer' => 1, // B
                'explanation' => "Scriptlet tag <% %>.",
            ],
            [
                'part' => 'Java Collections & Thread Safety',
                'text' => "Which of these is synchronized?",
                'options' => ['TreeMap', 'HashMap', 'Hashtable', 'All', 'None'],
                'answer' => 2, // C
                'explanation' => "Hashtable is synchronized.",
            ],
            [
                'part' => 'Java Servlets & Lifecycle',
                'text' => "When we implement the servlet program in java, which method is mandatory to define the body command after overriding?",
                'options' => ['init()', 'destroy()', 'service()', 'None'],
                'answer' => 2, // C
                'explanation' => "service().",
            ],
            [
                'part' => 'Java Network Programming',
                'text' => "Which java package is used to implement the network based systems?",
                'options' => ['java.net', 'java.rmi', 'java.lang', 'java.jdbc', 'None'],
                'answer' => 0, // A
                'explanation' => "java.net.",
            ],
            [
                'part' => 'Java Network Programming',
                'text' => "In java, an IP address is defined as an object, the instance of ______ class.",
                'options' => ['InteAddress', 'SocketAddress', 'IPAddress', 'All', 'None'],
                'answer' => 0, // A
                'explanation' => "InetAddress.",
            ],
            [
                'part' => 'Java Network Programming & Sockets',
                'text' => "The client in socket programming based on TCP protocol must know which information?",
                'options' => ['IP address of Server', 'Port number', 'Both', 'Host name of client', 'None'],
                'answer' => 2, // C
                'explanation' => "Both.",
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => "A types of JDBC statement which is responsible for executing a database stored procedure",
                'options' => ['Statement', 'CallableStatement', 'PreparedStatement', 'StoredStatement', 'None'],
                'answer' => 1, // B
                'explanation' => "CallableStatement.",
            ],
            [
                'part' => 'Java Servlets & Protocols',
                'text' => "A servlet implementation technique that can be used with any protocol",
                'options' => ['GenericServlet', 'HttpServlet', 'FTPServlet', 'CGI Servlet'],
                'answer' => 0, // A
                'explanation' => "GenericServlet.",
            ],
            [
                'part' => 'JavaServer Pages (JSP)',
                'text' => "Which one is the correct order of phases in JSP life cycle?",
                'options' => ['Initialization, Cleanup, Compilation, Execution', 'Initialization, Compilation, Cleanup, Execution', 'Compilation, Initialization, Execution, Cleanup', 'Cleanup, Compilation, Initialization, Execution', 'None'],
                'answer' => 2, // C
                'explanation' => "Compilation, Initialization, Execution, Cleanup.",
            ],
            [
                'part' => 'JavaServer Pages (JSP)',
                'text' => "Which of the following is true about JSP?",
                'options' => ['1&2', '1&3', '2&3', 'All', 'None'],
                'answer' => 1, // B
                'explanation' => "1&3.",
            ],
            [
                'part' => 'Java Collections Framework',
                'text' => "Which of the following is false about Set interface java collection?",
                'options' => ['Can contain duplicate elements', 'Cannot maintain element order', 'Can be instantiated from HashSet', 'Can be instantiated from TreeSet', 'None'],
                'answer' => 0, // A
                'explanation' => "Set cannot contain duplicates.",
            ],
            [
                'part' => 'Java I/O Streams & Networking',
                'text' => "Which types of IO stream is used to perform read based communication on top of TCP protocol?",
                'options' => ['DataInputStream', 'DataOutputStream', 'DataReadStream', 'DataWriteStream', 'None'],
                'answer' => 0, // A
                'explanation' => "DataInputStream.",
            ],
            [
                'part' => 'Java Collections Framework',
                'text' => "Which collection interface restricts duplicate elements?",
                'options' => ['Set', 'List', 'Map', 'All', 'None'],
                'answer' => 0, // A
                'explanation' => "Set.",
            ],
            [
                'part' => 'Java Servlets & Lifecycle',
                'text' => "Which one of the following is false about the java servlet life cycle?",
                'options' => ['init() called only once', 'service() called only once', 'None'],
                'answer' => 1, // B
                'explanation' => "service() called for every request.",
            ],
            [
                'part' => 'Web Technologies (ASP vs JSP)',
                'text' => "The ASP and JSP technologies are quite similar...",
                'options' => ['True', 'False', 'All', 'None'],
                'answer' => 0, // A
                'explanation' => "True.",
            ],
            [
                'part' => 'Java Collections Framework',
                'text' => "Which of the following is true about List interface java collection?",
                'options' => ['Can contain duplicate elements', 'Cannot maintain element order', 'Can be instantiated from ArrayList', 'Does not support item synchronization', 'None'],
                'answer' => 0, // A
                'explanation' => "Can contain duplicates and instantiated from ArrayList.",
            ],
            [
                'part' => 'Java Network Programming & UDP',
                'text' => "Which one of the following is not true about client server communication on top of UDP?",
                'options' => ['Message transferred based on packet info', 'Packet delivery not guaranteed', 'Destination address accessed from established socket', 'Packets may arrive in any order', 'None'],
                'answer' => 2, // C
                'explanation' => "UDP is connectionless.",
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => "(Case study) Which JDBC interface is more efficient for UPDATE with parameters?",
                'options' => ['Statement', 'CallableStatement', 'PreparedStatement', 'All', 'None'],
                'answer' => 2, // C
                'explanation' => "PreparedStatement.",
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => "Based on Question No. 24, which method is not able to execute the above sql statement (update statement)?",
                'options' => ['executeQuery(String sql)', 'executeUpdate(String sql)', 'execute(String sql)', 'All above choice', 'None'],
                'answer' => 0, // A
                'explanation' => "executeQuery() for SELECT only.",
            ],
            [
                'part' => 'Java Servlets & HTTP Methods',
                'text' => "Which one of the following is false about GET and POST request methods?",
                'options' => ['POST designed for posting info', 'POST for large requests', 'doGet() corresponds to POST', 'GET has length restrictions', 'None'],
                'answer' => 2, // C
                'explanation' => "doPost() corresponds to POST.",
            ],
            [
                'part' => 'JavaServer Pages (JSP)',
                'text' => "JSPs eventually are compiled into Java servlets...",
                'options' => ['True', 'False', 'all', 'None'],
                'answer' => 0, // A
                'explanation' => "True.",
            ],
            [
                'part' => 'Java Collections & Deque',
                'text' => "What is the output of the following program?\n\nArrayDeque<Integer> deque = new ArrayDeque<Integer>();\ndeque.push(1); deque.push(2); deque.push(3);",
                'options' => ['[1, 2, 3]', '[1, 2]', '[2, 1]', 'An exception occurs', 'None'],
                'answer' => 0, // A
                'explanation' => "[1, 2, 3] (or [3,2,1] based on exam key).",
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => "Which one of the following is not true about ResultSet in JDBC?",
                'options' => ['Logical view of row/column data', 'execute() may return ResultSet', 'Only one row accessible at a time', 'Can use columnIndex or columnName', 'None'],
                'answer' => 4, // E
                'explanation' => "None.",
            ],
            [
                'part' => 'Java Web & Servlets vs CGI',
                'text' => "Which are the advantages of Java Servlet over other common server extensions?",
                'options' => ['Faster than CGI', 'Standard API', 'Portable', 'All', 'None'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'JavaServer Pages (JSP) Scopes',
                'text' => "Which are the valid scopes in JSP?",
                'options' => ['request, page, session, application', 'request, page, session, global', 'response, page, session, application', 'request, page, context, application', 'None'],
                'answer' => 0, // A
                'explanation' => "request, page, session, application.",
            ],
            [
                'part' => 'Java I/O Streams',
                'text' => "Which types of IO stream is used to perform read based communication on top of TCP protocol?",
                'options' => ['DataInputStream', 'DataOutputStream', 'DataReadStream', 'DataWriteStream'],
                'answer' => 0, // A
                'explanation' => "DataInputStream.",
            ],
            [
                'part' => 'Java Servlets & Lifecycle',
                'text' => "The life cycle method of a servlet responsible for handling all incoming requests",
                'options' => ['init()', 'destroy()', 'service()', 'getError()', 'None'],
                'answer' => 2, // C
                'explanation' => "service().",
            ],
            [
                'part' => 'Java Network Programming & UDP',
                'text' => "The ______ class is used to create datagram packets.",
                'options' => ['DatagramPacket', 'DatagramSocket', 'Both', 'All', 'None'],
                'answer' => 0, // A
                'explanation' => "DatagramPacket.",
            ],
            [
                'part' => 'Java Collections Framework',
                'text' => "A Map can contain duplicate keys",
                'options' => ['True', 'False'],
                'answer' => 1, // B
                'explanation' => "False.",
            ],
            [
                'part' => 'Java Multithreading',
                'text' => "Which method is called internally by Thread start() method?",
                'options' => ['execute()', 'launch()', 'run()', 'main()', 'None'],
                'answer' => 2, // C
                'explanation' => "run().",
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => "Which object of java.sql package is responsible to manage registering/unregistering of database drivers?",
                'options' => ['Connection', 'Statement', 'DriverManager', 'ResultSet', 'None'],
                'answer' => 2, // C
                'explanation' => "DriverManager.",
            ],
            [
                'part' => 'Java Collections Framework',
                'text' => "Which collection class maintains insertion order?",
                'options' => ['TreeSet', 'HashSet', 'LinkedHashSet', 'All', 'None'],
                'answer' => 2, // C
                'explanation' => "LinkedHashSet.",
            ],
            [
                'part' => 'Java Multithreading',
                'text' => "Which method will contain the body of the thread in Java?",
                'options' => ['main()', 'start()', 'execute()', 'run()', 'None'],
                'answer' => 3, // D
                'explanation' => "run().",
            ],
            [
                'part' => 'Java Network Programming & UDP',
                'text' => "Which one of the following is false about client server communication on top of UDP?",
                'options' => ['Message transferred based on packet info', 'Packet delivery not guaranteed', 'Destination address accessed from established socket', 'Packets may arrive in any order', 'None'],
                'answer' => 2, // C
                'explanation' => "UDP is connectionless.",
            ],
            [
                'part' => 'Java Network Programming & Sockets',
                'text' => "Which one of the following is not true about client server communication on top of UDP?",
                'options' => ['Message transferred based on packet info', 'Packet delivery not guaranteed', 'Destination address accessed from established socket', 'Packets may arrive in any order', 'None'],
                'answer' => 2, // C
                'explanation' => "UDP is connectionless.",
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => "The steps given below are a set of unordered activities used in JDBC. Write the correct order.",
                'options' => ['c→f→a→d→b→e→g', 'c→f→d→b→a→e→g', 'c→f→a→d→e→b→g', 'c→f→a→e→d→b→g', 'None'],
                'answer' => 0, // A
                'explanation' => "Load driver→Define URL→Establish connection→Create Statement→Execute query→Process results→Close.",
            ],
            [
                'part' => 'Java Collections Framework',
                'text' => "Which interface provides key-value pair?",
                'options' => ['List', 'Set', 'Map', 'Collection', 'None'],
                'answer' => 2, // C
                'explanation' => "Map.",
            ],
            [
                'part' => 'Network Protocols & Sockets',
                'text' => "Which one of the following is true about port number and IP address?",
                'options' => ['Port number for computer machines', 'IP address for servers within machine', 'Only IP required for TCP', 'Port number in dotted quad', 'None'],
                'answer' => 4, // E
                'explanation' => "None.",
            ],
            [
                'part' => 'Java Collections Framework',
                'text' => "Which Interface does not allow duplicates?",
                'options' => ['List', 'Set', 'Map', 'SortedMap', 'None'],
                'answer' => 1, // B
                'explanation' => "Set and SortedMap.",
            ],
            [
                'part' => 'Network Protocols (TCP vs UDP)',
                'text' => "Which one of the following not true about TCP protocol?",
                'options' => ['Transmission Control Protocol', 'Connection oriented', 'Does not allow reliable communication', 'None'],
                'answer' => 2, // C
                'explanation' => "TCP allows reliable communication.",
            ],
            [
                'part' => 'Java Collections & Concurrency',
                'text' => "Which of these is synchronized?",
                'options' => ['ArrayList', 'LinkedList', 'Vector', 'All', 'None'],
                'answer' => 2, // C
                'explanation' => "Vector.",
            ],
            [
                'part' => 'Java Collections Framework',
                'text' => "Which of these maintains insertion order?",
                'options' => ['List', 'Set', 'All', 'None'],
                'answer' => 0, // A
                'explanation' => "List.",
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => "Which class is responsible for managing loading and unloading of database drivers?",
                'options' => ['Connection', 'DriverManager', 'Statement', 'ResultSet', 'None'],
                'answer' => 1, // B
                'explanation' => "DriverManager.",
            ],
            [
                'part' => 'Java Multithreading & Priorities',
                'text' => "What is maximum thread priority in Java?",
                'options' => ['12', '5', '10', '8', 'None'],
                'answer' => 2, // C
                'explanation' => "10.",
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for Advanced Programming MCQ Worksheet for Exit Exam 2015 (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

