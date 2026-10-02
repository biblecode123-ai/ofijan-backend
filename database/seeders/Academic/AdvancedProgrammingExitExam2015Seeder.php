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
            // Question 1
            [
                'part' => 'Network Programming & Sockets',
                'text' => 'Which one of the following is FALSE regarding TCP and UDP transport protocols?',
                'options' => [
                    'TCP guarantees reliable delivery; UDP does not guarantee delivery.',
                    'TCP guarantees in-order message delivery; UDP does not.',
                    'TCP introduces connection setup overhead and is slower compared to UDP.',
                    'TCP uses port numbers, but UDP does not use port numbers.',
                    'None of the above.'
                ],
                'answer' => 3, // D
                'explanation' => 'Both TCP and UDP utilize 16-bit Port Numbers (0–65535) to direct packets to target application processes. Claiming UDP does not use port numbers is false.',
            ],
            // Question 2
            [
                'part' => 'Java Web & Servlet Architecture',
                'text' => 'Which one of the following statements is FALSE regarding Java Servlets?',
                'options' => [
                    'A servlet program requires a web server containing a Servlet Container / Engine (e.g. Apache Tomcat).',
                    'A servlet is a server-side component that dynamically generates web responses.',
                    'A servlet is cross-platform portable across operating systems.',
                    'A servlet container handles multiple concurrent client requests using multithreading.',
                    'None of the above (all statements are true).'
                ],
                'answer' => 4, // E
                'explanation' => 'All statements (A, B, C, D) are true: Servlets execute in servlet containers, generate dynamic responses, are platform-independent bytecode, and handle concurrent requests efficiently.',
            ],
            // Question 3
            [
                'part' => 'Java Concurrency & Multithreading',
                'text' => 'What is Multithreaded Programming in Java?',
                'options' => [
                    'It is a technique where two completely distinct OS processes run simultaneously.',
                    'It is a process in which two or more lightweight execution paths (threads) of the same application process execute concurrently.',
                    'It is a technique where multiple processes share physical RAM blocks without isolation.',
                    'It is a technique where a single thread reads from multiple database files.'
                ],
                'answer' => 1, // B
                'explanation' => 'Multithreading allows multiple sub-tasks (threads) within the same process address space to execute concurrently, maximizing CPU core utilization.',
            ],
            // Question 4
            [
                'part' => 'Java Network Programming & Sockets',
                'text' => 'Arrange the following TCP client-server communication steps in their correct chronological sequence: (i) Server waits and accepts incoming request via accept(), (ii) Client and Server perform I/O data dialog, (iii) Server creates ServerSocket at specified port, (iv) Both endpoints close sockets, (v) Client creates Socket connecting to server IP and port.',
                'options' => [
                    'i -> iv -> ii -> v -> iii',
                    'v -> iii -> ii -> i -> iv',
                    'iii -> v -> i -> ii -> iv',
                    'v -> ii -> i -> iii -> iv'
                ],
                'answer' => 2, // C
                'explanation' => 'Step 1: Server binds ServerSocket(port) (iii) -> Step 2: Client initiates Socket(ip, port) (v) -> Step 3: Server accepts connection (i) -> Step 4: Data streams dialog (ii) -> Step 5: Sockets closed (iv).',
            ],
            // Question 5
            [
                'part' => 'Java Collections Framework',
                'text' => 'Which statement is INCORRECT regarding HashSet and LinkedHashSet?',
                'options' => [
                    'HashSet does not guarantee any iteration order.',
                    'LinkedHashSet maintains elements in their FIFO insertion order using a doubly-linked list.',
                    'HashSet allows null elements while rejecting duplicates.',
                    'HashSet and LinkedHashSet are implementing classes of the Set interface.',
                    'HashSet and LinkedHashSet implement the SortedSet interface.'
                ],
                'answer' => 4, // E
                'explanation' => 'HashSet and LinkedHashSet implement the `Set` interface directly. `TreeSet` implements the `SortedSet` and `NavigableSet` interfaces.',
            ],
            // Question 6
            [
                'part' => 'Java Thread Lifecycle',
                'text' => 'In Java Thread lifecycle state transitions, which transition is valid when the thread scheduler dispatches execution?',
                'options' => [
                    'WAITING directly to RUNNING without entering Ready/Runnable',
                    'RUNNABLE (Ready) to RUNNING (and RUNNING to RUNNABLE on yield/preemption)',
                    'TERMINATED directly back to RUNNABLE',
                    'BLOCKED directly to TERMINATED without releasing lock'
                ],
                'answer' => 1, // B
                'explanation' => 'A thread moves from Ready/Runnable to Running when allocated CPU time, and can return to Runnable upon yield or time slice expiration.',
            ],
            // Question 7
            [
                'part' => 'JavaServer Pages (JSP)',
                'text' => 'Which JSP scripting element tag `<% ... %>` is used to embed executable Java procedural code inside a JSP page?',
                'options' => [
                    'JSP Declaration Tag `<%! ... %>`',
                    'JSP Scriptlet Tag `<% ... %>`',
                    'JSP Expression Tag `<%= ... %>`',
                    'JSP Directive Tag `<%@ ... %>`'
                ],
                'answer' => 1, // B
                'explanation' => 'The Scriptlet tag `<% code %>` contains executable Java statements that are placed directly into the generated servlet\'s `_jspService()` method.',
            ],
            // Question 8
            [
                'part' => 'Java Collections & Thread Safety',
                'text' => 'Which of the following Map implementations is legacy synchronized (thread-safe)?',
                'options' => ['TreeMap', 'HashMap', 'Hashtable', 'LinkedHashMap'],
                'answer' => 2, // C
                'explanation' => '`Hashtable` synchronizes all public methods for thread-safety. `HashMap` and `TreeMap` are unsynchronized (use `ConcurrentHashMap` for modern concurrency).',
            ],
            // Question 9
            [
                'part' => 'Java Servlets & Lifecycle',
                'text' => 'When implementing custom request handling by extending `GenericServlet`, which core lifecycle method must be overridden to process client requests?',
                'options' => ['init(ServletConfig config)', 'destroy()', 'service(ServletRequest req, ServletResponse res)', 'doGet()'],
                'answer' => 2, // C
                'explanation' => '`service()` is the abstract method defined in `Servlet` interface that must be implemented in `GenericServlet` subclasses.',
            ],
            // Question 10
            [
                'part' => 'Java Network Programming',
                'text' => 'Which core Java standard library package provides classes for networking applications (Sockets, ServerSocket, DatagramPacket, URL)?',
                'options' => ['java.net', 'java.rmi', 'java.lang', 'java.sql'],
                'answer' => 0, // A
                'explanation' => 'The `java.net` package contains classes and interfaces for TCP sockets, UDP datagrams, and HTTP connections.',
            ],
            // Question 11
            [
                'part' => 'Java Network Programming',
                'text' => 'In Java network programming, an IP address (IPv4 or IPv6) is represented as an instance of which class?',
                'options' => ['InetAddress', 'SocketAddress', 'IPAddress', 'NetworkInterface'],
                'answer' => 0, // A
                'explanation' => '`java.net.InetAddress` (and subclasses `Inet4Address`, `Inet6Address`) encapsulates high-level IP addresses.',
            ],
            // Question 12
            [
                'part' => 'Java Network Programming & Sockets',
                'text' => 'To instantiate a client TCP `Socket` and connect to a server, the client application must specify:',
                'options' => [
                    'Server IP Address / Hostname only',
                    'Port Number only',
                    'Both Server IP Address (or hostname) and Server Port Number',
                    'Client MAC address only'
                ],
                'answer' => 2, // C
                'explanation' => 'Instantiating `new Socket(serverHost, serverPort)` requires both the destination network host address and listening port number.',
            ],
            // Question 13
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => 'Which JDBC interface is specifically used to execute database Stored Procedures containing IN, OUT, and INOUT parameters?',
                'options' => ['Statement', 'CallableStatement', 'PreparedStatement', 'ProcedureStatement'],
                'answer' => 1, // B
                'explanation' => '`CallableStatement` (created via `connection.prepareCall("{call proc(?)}")`) handles database stored procedures and OUT parameter registration.',
            ],
            // Question 14
            [
                'part' => 'Java Servlets & Protocols',
                'text' => 'Which base servlet abstract class provides a protocol-independent implementation of the `Servlet` interface?',
                'options' => ['GenericServlet', 'HttpServlet', 'FTPServlet', 'RemoteServlet'],
                'answer' => 0, // A
                'explanation' => '`GenericServlet` is protocol-agnostic, whereas `HttpServlet` specifically extends `GenericServlet` with HTTP request handling methods (GET, POST, etc.).',
            ],
            // Question 15
            [
                'part' => 'JavaServer Pages (JSP)',
                'text' => 'What is the correct chronological sequence of phases in the JSP Page Lifecycle?',
                'options' => [
                    'Initialization -> Compilation -> Cleanup -> Execution',
                    'Translation & Compilation -> Initialization (jspInit) -> Request Execution (_jspService) -> Cleanup (jspDestroy)',
                    'Cleanup -> Compilation -> Initialization -> Execution',
                    'Execution -> Initialization -> Compilation -> Cleanup'
                ],
                'answer' => 1, // B
                'explanation' => 'JSP lifecycle: 1. Translation & Compilation into Servlet -> 2. Initialization via `jspInit()` -> 3. Execution per request via `_jspService()` -> 4. Destruction via `jspDestroy()`.',
            ],
            // Question 16
            [
                'part' => 'JavaServer Pages (JSP)',
                'text' => 'Which of the following statements about JSP technology are TRUE? (1) JSP is used to build web applications, (2) JSP pages are harder to maintain than pure servlets, (3) JSP pages combine template markup (HTML) with JSP tags and scriptlets.',
                'options' => ['1 and 2', '1 and 3', '2 and 3', 'All 1, 2, and 3'],
                'answer' => 1, // B
                'explanation' => 'Statements 1 and 3 are true. Statement 2 is false because JSP separates presentation from business logic, making UI maintenance much easier than writing HTML inside Servlet `out.println()` calls.',
            ],
            // Question 17
            [
                'part' => 'Java Collections Framework',
                'text' => 'Which of the following statements is FALSE regarding the Java `Set` interface?',
                'options' => [
                    'A Set collection can contain duplicate elements.',
                    'A basic HashSet does not guarantee element ordering.',
                    'A Set can be instantiated using `new HashSet<>()`.',
                    'A Set can be instantiated using `new TreeSet<>()` to maintain sorted order.'
                ],
                'answer' => 0, // A
                'explanation' => 'The fundamental contract of a `Set` is that duplicate elements are prohibited (`add()` returns false if already present).',
            ],
            // Question 18
            [
                'part' => 'Java I/O Streams & Networking',
                'text' => 'Which Java I/O stream wrapper is commonly wrapped over `socket.getInputStream()` to read primitive binary data types (ints, UTF strings) from a TCP connection?',
                'options' => ['DataInputStream', 'DataOutputStream', 'BufferedReaderOnly', 'ObjectOutputFilter'],
                'answer' => 0, // A
                'explanation' => '`DataInputStream` provides methods like `readInt()`, `readUTF()`, and `readDouble()` over raw network input streams.',
            ],
            // Question 19
            [
                'part' => 'Java Collections Framework',
                'text' => 'Which fundamental Java Collection interface explicitly disallows duplicate elements?',
                'options' => ['Set', 'List', 'Queue', 'Vector'],
                'answer' => 0, // A
                'explanation' => 'The `Set` interface models mathematical sets and disallows duplicate elements.',
            ],
            // Question 20
            [
                'part' => 'Java Servlets & Lifecycle',
                'text' => 'Which statement is FALSE regarding the Servlet lifecycle?',
                'options' => [
                    'The `init()` method is invoked only once when the servlet instance is loaded.',
                    'The `service()` method is executed only once during the entire servlet lifetime.',
                    'The `destroy()` method is called once when the servlet is taken out of service.',
                    'The servlet instance remains in memory to serve multiple concurrent threads.'
                ],
                'answer' => 1, // B
                'explanation' => '`service()` is invoked for EVERY incoming HTTP request by the servlet container thread pool, not just once.',
            ],
            // Question 21
            [
                'part' => 'Web Technologies (ASP vs JSP)',
                'text' => 'Both ASP and JSP technologies share the architectural approach of generating dynamic web content by embedding server-side script logic within HTML markup templates.',
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => 'Both JSP and classic ASP use template-driven server-side rendering where server script tags are embedded inside HTML documents.',
            ],
            // Question 22
            [
                'part' => 'Java Collections Framework',
                'text' => 'Which statements are TRUE regarding the `List` interface in Java Collections? (1) It allows duplicate elements, (2) It maintains an ordered index-based sequence of elements, (3) It can be implemented using `ArrayList` or `LinkedList`.',
                'options' => ['1 and 2 only', '2 and 3 only', 'All 1, 2, and 3 are true', 'None is true'],
                'answer' => 2, // C
                'explanation' => '`List` represents an ordered, index-accessible collection that permits duplicates and multiple null elements.',
            ],
            // Question 23
            [
                'part' => 'Java Network Programming & UDP',
                'text' => 'Which statement is FALSE regarding connectionless client-server communication using UDP (User Datagram Protocol)?',
                'options' => [
                    'Messages are transmitted as independent datagram packets containing destination headers.',
                    'Packet arrival and delivery confirmation is not guaranteed.',
                    'Destination addresses are bound to a persistent established virtual circuit connection.',
                    'Datagram packets may arrive at the destination out of order.'
                ],
                'answer' => 2, // C
                'explanation' => 'UDP is connectionless: there is no established virtual circuit or persistent connection state.',
            ],
            // Question 24
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => 'To execute the parameterized query `UPDATE Instructor_info SET Salary = ? WHERE ins_id = ? AND position = ?` repeatedly across 1000 faculty records, which JDBC interface provides pre-compiled execution and maximum efficiency?',
                'options' => ['Statement', 'CallableStatement', 'PreparedStatement', 'RowSet'],
                'answer' => 2, // C
                'explanation' => '`PreparedStatement` pre-compiles SQL queries on the database engine, allowing parameterized batch execution with optimal performance and SQL injection protection.',
            ],
            // Question 25
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => 'Which statement execution method on a PreparedStatement / Statement object CANNOT be used to execute an `UPDATE` or `DELETE` SQL command?',
                'options' => [
                    'executeQuery() (throws SQLException because it expects a ResultSet returning query)',
                    'executeUpdate() (returns integer row count affected)',
                    'execute() (returns boolean indicating result type)',
                    'executeBatch()'
                ],
                'answer' => 0, // A
                'explanation' => '`executeQuery()` is strictly reserved for `SELECT` queries that produce a `ResultSet`. Executing an UPDATE with `executeQuery()` throws an SQLException.',
            ],
            // Question 26
            [
                'part' => 'Java Servlets & HTTP Methods',
                'text' => 'Which statement is FALSE regarding HTTP GET and POST request methods in Java Servlets?',
                'options' => [
                    'POST requests submit form payloads inside the HTTP request body.',
                    'POST is preferred for sensitive data and large form submissions.',
                    'The `doGet()` servlet method is the handler invoked for incoming HTTP POST requests.',
                    'GET requests append parameters to the URL query string and have length constraints.'
                ],
                'answer' => 2, // C
                'explanation' => 'Incoming HTTP POST requests are dispatched to `doPost()`, while HTTP GET requests are dispatched to `doGet()`.',
            ],
            // Question 27
            [
                'part' => 'JavaServer Pages (JSP)',
                'text' => 'Because JSP files are automatically translated and compiled into Java Servlets by the servlet container at runtime, any capability achievable in a Servlet can also be achieved in a JSP.',
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => 'JSP pages are compiled into regular Java servlets (implementing `HttpJspPage`), providing full access to Java APIs.',
            ],
            // Question 28
            [
                'part' => 'Java Collections & Deque',
                'text' => 'What is the output of executing the following Java program snippet: `ArrayDeque<Integer> deque = new ArrayDeque<>(); deque.push(1); deque.push(2); deque.push(3); System.out.println(deque);`?',
                'options' => ['[3, 2, 1]', '[1, 2, 3]', '[1, 2]', 'Compilation Error'],
                'answer' => 0, // A
                'explanation' => '`ArrayDeque.push()` adds elements to the front of the deque (LIFO stack behavior). Pushing 1, then 2, then 3 results in `[3, 2, 1]`.',
            ],
            // Question 29
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => 'Which statement is TRUE regarding the JDBC `ResultSet` interface?',
                'options' => [
                    'A ResultSet maintains an internal cursor pointing before the first row initially.',
                    'Calling `next()` moves the cursor to the next valid row and returns false when exhausted.',
                    'Column values can be retrieved by 1-based column index or column name label.',
                    'All of the above statements are true.'
                ],
                'answer' => 3, // D
                'explanation' => 'All stated properties are standard JDBC ResultSet specifications.',
            ],
            // Question 30
            [
                'part' => 'Java Web & Servlets vs CGI',
                'text' => 'Which of the following are major advantages of Java Servlets over traditional CGI scripts?',
                'options' => [
                    'Servlets use lightweight threads within a single JVM process rather than spawning heavy OS processes per request.',
                    'Servlets provide cross-platform portability and full access to Java enterprise APIs.',
                    'Servlets maintain persistent memory state and database connection pools between requests.',
                    'All of the above'
                ],
                'answer' => 3, // D
                'explanation' => 'Unlike CGI which forks a new OS process per hit, Servlets use multi-threaded execution within a single JVM, offering superior performance, state management, and scalability.',
            ],
            // Question 31
            [
                'part' => 'JavaServer Pages (JSP) Scopes',
                'text' => 'What are the four standard object attribute scopes available in JSP applications?',
                'options' => [
                    'page, request, session, and application scopes',
                    'page, request, thread, and database scopes',
                    'context, thread, local, and global scopes',
                    'response, cookie, session, and network scopes'
                ],
                'answer' => 0, // A
                'explanation' => 'JSP defines 4 scopes: `page` (current page), `request` (current request/forward), `session` (current user session), and `application` (entire web app / ServletContext).',
            ],
            // Question 32
            [
                'part' => 'Java I/O Streams',
                'text' => 'Which class is used in Java to read formatted text lines from an underlying Character Input Stream efficiently using an internal buffer?',
                'options' => ['BufferedReader', 'DataInputStream', 'FileOutputStream', 'PrintWriter'],
                'answer' => 0, // A
                'explanation' => '`BufferedReader` reads text from a character-input stream, buffering characters to provide efficient reading of characters, arrays, and lines via `readLine()`.',
            ],
            // Question 33
            [
                'part' => 'Java Servlets & Lifecycle',
                'text' => 'Which servlet lifecycle method receives client HTTP requests, interprets the HTTP method (GET, POST, PUT, DELETE), and routes them to handler methods (`doGet`, `doPost`)?',
                'options' => ['init()', 'destroy()', 'service()', 'dispatch()'],
                'answer' => 2, // C
                'explanation' => '`HttpServlet.service()` analyzes the request method and dispatches to the appropriate `doXXX()` method.',
            ],
            // Question 34
            [
                'part' => 'Java Network Programming & UDP',
                'text' => 'Which class in `java.net` represents an individual data payload packet with destination IP address and port in UDP communications?',
                'options' => ['DatagramPacket', 'DatagramSocket', 'SocketAddress', 'PacketBuffer'],
                'answer' => 0, // A
                'explanation' => '`DatagramPacket` encapsulates byte data, length, destination IP, and port for connectionless delivery over a `DatagramSocket`.',
            ],
            // Question 35
            [
                'part' => 'Java Collections Framework',
                'text' => 'Can a Java `Map` interface implementation contain duplicate keys?',
                'options' => [
                    'True (duplicate keys are allowed in all maps)',
                    'False (keys must be unique; inserting an existing key overwrites its previous value)'
                ],
                'answer' => 1, // B
                'explanation' => 'In a Map, keys must be unique. Attempting to insert a duplicate key replaces the existing associated value.',
            ],
            // Question 36
            [
                'part' => 'Java Multithreading',
                'text' => 'When `thread.start()` is invoked on a Java Thread object, which method is internally scheduled and executed on the new thread of execution?',
                'options' => ['execute()', 'launch()', 'run()', 'main()'],
                'answer' => 2, // C
                'explanation' => 'Calling `start()` causes the JVM to spawn a new native thread and invoke the `run()` method asynchronously.',
            ],
            // Question 37
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => 'Which class in `java.sql` is responsible for managing JDBC drivers and establishing database `Connection` objects via `getConnection(url, user, pass)`?',
                'options' => ['java.sql.Connection', 'java.sql.Statement', 'java.sql.DriverManager', 'java.sql.ResultSet'],
                'answer' => 2, // C
                'explanation' => '`DriverManager` acts as the service locator for registered JDBC drivers, negotiating connection strings to produce database connections.',
            ],
            // Question 38
            [
                'part' => 'Java Collections Framework',
                'text' => 'Which Set implementation maintains elements in predictable FIFO insertion order?',
                'options' => ['TreeSet', 'HashSet', 'LinkedHashSet', 'EnumSet'],
                'answer' => 2, // C
                'explanation' => '`LinkedHashSet` uses a hash table combined with a running doubly-linked list to maintain insertion order.',
            ],
            // Question 39
            [
                'part' => 'Java Multithreading',
                'text' => 'When creating a custom thread by extending `Thread` or implementing `Runnable`, which method serves as the entry point containing the thread execution logic?',
                'options' => ['main()', 'start()', 'run()', 'init()'],
                'answer' => 2, // C
                'explanation' => 'The `run()` method defines the code that executes when the thread runs.',
            ],
            // Question 40
            [
                'part' => 'Java Network Programming & UDP',
                'text' => 'Which of the following is TRUE regarding UDP datagram transmission?',
                'options' => [
                    'Packets contain source and destination addresses in their headers.',
                    'Delivery and packet ordering are not guaranteed by the protocol.',
                    'UDP has lower latency and overhead than TCP.',
                    'All of the above'
                ],
                'answer' => 3, // D
                'explanation' => 'All statements correctly describe UDP datagram characteristics.',
            ],
            // Question 41
            [
                'part' => 'Java Network Programming & Sockets',
                'text' => 'Which class in `java.net` is used by a server application to listen for incoming client connection requests on a specific TCP port?',
                'options' => ['Socket', 'ServerSocket', 'DatagramSocket', 'HttpURLConnection'],
                'answer' => 1, // B
                'explanation' => '`ServerSocket` binds to a specific TCP port and waits for incoming client requests via its blocking `accept()` method.',
            ],
            // Question 42
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => 'What is the correct sequential order of steps required to execute a query in JDBC: (a) Establish Connection, (b) Execute Query, (c) Load/Register Driver, (d) Create Statement, (e) Process ResultSet, (f) Define Connection URL, (g) Close Connection?',
                'options' => [
                    'c -> f -> a -> d -> b -> e -> g',
                    'c -> f -> d -> b -> a -> e -> g',
                    'a -> c -> f -> d -> b -> e -> g',
                    'd -> c -> a -> f -> b -> e -> g'
                ],
                'answer' => 0, // A
                'explanation' => '1. Load Driver (c) -> 2. Define URL (f) -> 3. Establish Connection (a) -> 4. Create Statement (d) -> 5. Execute Query (b) -> 6. Process Results (e) -> 7. Close Connection (g).',
            ],
            // Question 43
            [
                'part' => 'Java Collections Framework',
                'text' => 'Which Java Collections Framework interface represents a mapping structure storing data as Key-Value pairs?',
                'options' => ['List', 'Set', 'Map', 'Collection'],
                'answer' => 2, // C
                'explanation' => '`Map<K, V>` maps unique keys to values.',
            ],
            // Question 44
            [
                'part' => 'Network Protocols & Sockets',
                'text' => 'Which statement accurately describes Port Numbers and IP Addresses in network programming?',
                'options' => [
                    'An IP address identifies a specific physical or virtual machine host on a network, while a Port Number identifies a specific communicating application process / service on that host.',
                    'Port numbers identify host hardware; IP addresses identify software processes.',
                    'TCP uses IP addresses only; UDP uses port numbers only.',
                    'Port numbers are 128-bit hexadecimal strings.'
                ],
                'answer' => 0, // A
                'explanation' => 'An IP address routes traffic to the target host; the Port number directs incoming transport packets to the specific target application process.',
            ],
            // Question 45
            [
                'part' => 'Java Collections Framework',
                'text' => 'Which collection interfaces disallow duplicate entries in their storage model?',
                'options' => ['Set (disallows duplicate elements) and Map (disallows duplicate keys)', 'List and Queue', 'ArrayList and Vector', 'LinkedList and Stack'],
                'answer' => 0, // A
                'explanation' => '`Set` prohibits duplicate element values, and `Map` prohibits duplicate key entries.',
            ],
            // Question 46
            [
                'part' => 'Network Protocols (TCP vs UDP)',
                'text' => 'Which of the following statements is FALSE regarding the TCP protocol?',
                'options' => [
                    'TCP stands for Transmission Control Protocol.',
                    'TCP is a connection-oriented protocol using a three-way handshake.',
                    'TCP is an unreliable protocol that does not perform packet retransmission or flow control.',
                    'TCP uses sliding window flow control and sequence numbers.'
                ],
                'answer' => 2, // C
                'explanation' => 'TCP is a highly reliable protocol providing error checking, acknowledgments, retransmission, and flow control.',
            ],
            // Question 47
            [
                'part' => 'Java Collections & Concurrency',
                'text' => 'Which legacy List implementation in Java has synchronized methods for thread safety?',
                'options' => ['ArrayList', 'LinkedList', 'Vector', 'ArrayDeque'],
                'answer' => 2, // C
                'explanation' => '`Vector` is synchronized on each operation. `ArrayList` and `LinkedList` are non-synchronized.',
            ],
            // Question 48
            [
                'part' => 'Java Collections Framework',
                'text' => 'Which of the following core collection types guarantees that elements are maintained strictly in their index-based insertion order?',
                'options' => ['List (e.g. ArrayList, LinkedList)', 'HashSet', 'TreeSet', 'HashMap'],
                'answer' => 0, // A
                'explanation' => '`List` represents an ordered sequence where elements are stored and retrieved by integer indices corresponding to insertion order.',
            ],
            // Question 49
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => 'In JDBC, which utility class manages the registration of database drivers and provides database connection factory methods?',
                'options' => ['java.sql.Connection', 'java.sql.DriverManager', 'java.sql.Statement', 'java.sql.ResultSet'],
                'answer' => 1, // B
                'explanation' => '`DriverManager` tracks loaded JDBC drivers and creates database `Connection` objects.',
            ],
            // Question 50
            [
                'part' => 'Java Multithreading & Priorities',
                'text' => 'What is the maximum thread priority integer value defined in `Thread.MAX_PRIORITY` in Java?',
                'options' => ['1', '5', '10', '100'],
                'answer' => 2, // C
                'explanation' => 'Java thread priorities range from `Thread.MIN_PRIORITY` (1) to `Thread.NORM_PRIORITY` (5) up to `Thread.MAX_PRIORITY` (10).',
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

