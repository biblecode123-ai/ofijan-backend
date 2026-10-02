<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InternetProgrammingIIExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Internet Programming-II MCQ Worksheet for Exit Exam 2015...');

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

        // 2. Resolve or create Information Technology / Computer Science Department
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
            ['exam_title' => 'Internet Programming-II MCQ Worksheet for Exit Exam 2015'],
            [
                'description' => 'Internet Programming II and Advanced PHP Web Development MCQ Worksheet covering Sessions, Cookies, File I/O, Array Sorting, Superglobals, Form Handling, SQL Database Integration, and Variable Scopes.',
                'academic_year' => '2015 E.C.',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 90,
                'is_active' => 1,
                'created_by' => $userId,
            ]
        );

        // 4. Topics helper cache
        $topicCache = [];
        $getTopicId = function (string $topicName) use (&$topicCache, $departmentId, $userId): int {
            if (isset($topicCache[$topicName])) {
                return $topicCache[$topicName];
            }

            $topic = DB::table('topics')
                ->where('topic_name', $topicName)
                ->where('department_id', $departmentId)
                ->first();

            if ($topic) {
                $topicCache[$topicName] = $topic->id;
                return $topic->id;
            }

            $id = DB::table('topics')->insertGetId([
                'department_id' => $departmentId,
                'topic_name' => $topicName,
                'description' => $topicName . ' questions for exit examination.',
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $topicCache[$topicName] = $id;
            return $id;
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

        // 6. Questions definition (50 Questions)
        $questions = [
            [
                'part' => 'PHP Date & Time Functions',
                'text' => 'Which built-in PHP function is standardly used to format a timestamp into a human-readable time and/or date string?',
                'options' => ['date()', 'timestamp()', 'day()', 'time_format()'],
                'answer' => 0, // A
                'explanation' => '`date("format", timestamp)` formats timestamps according to specified format characters (e.g. Y-m-d H:i:s).',
            ],
            [
                'part' => 'PHP Array Sorting Functions',
                'text' => 'Which PHP array function sorts an associative array in descending order according to its values while preserving key association?',
                'options' => ['rsort()', 'sort()', 'arsort()', 'ksort()'],
                'answer' => 2, // C
                'explanation' => '`arsort()` sorts an associative array in reverse (descending) order by value, keeping key-value associations intact.',
            ],
            [
                'part' => 'PHP Superglobals & HTTP Methods',
                'text' => 'When submitting form data using the HTTP `POST` method via `$_POST`, the submitted parameters are:',
                'options' => [
                    'Visible in plain text in the browser URL query string',
                    'Transmitted invisibly in the HTTP request body payload rather than the visible URL',
                    'Automatically deleted from the server immediately',
                    'Encrypted using RSA automatically'
                ],
                'answer' => 1, // B
                'explanation' => '`$_POST` parameters are sent inside the HTTP request body payload and are not appended to the visible browser address URL.',
            ],
            [
                'part' => 'Web State Management: Cookies vs Sessions',
                'text' => 'The fundamental architectural difference between Cookies and Sessions is that Cookies store state data on the client\'s web browser, whereas Sessions store state data on the server.',
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => 'Cookies persist on the client filesystem/browser, whereas session data dictionaries reside securely on the web server.',
            ],
            [
                'part' => 'PHP File Handling & Streams',
                'text' => 'The `fgetc()` function is similar to `fgets()` except that `fgetc()` reads and returns a single character from the open file pointer on each invocation.',
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => '`fgetc()` reads one character at a time; `fgets()` reads an entire line up to the newline character.',
            ],
            [
                'part' => 'PHP Session Handling',
                'text' => 'Which PHP code statement correctly assigns the string value "Abebe" to the session variable named `username`?',
                'options' => [
                    '$_SESSION[\'username\'] = "Abebe";',
                    'session_set("username", "Abebe");',
                    'session_start("Abebe");',
                    '$_SESSION_START["username"] = "Abebe";'
                ],
                'answer' => 0, // A
                'explanation' => '`$_SESSION[\'username\'] = "Abebe";` sets the session variable in the `$_SESSION` superglobal array.',
            ],
            [
                'part' => 'Database Integration & SQL DDL',
                'text' => 'Which statement represents the correct SQL syntax for creating a new table in a database?',
                'options' => [
                    'CREATE table_name (column_type column_name);',
                    'CREATE table_name (column_name column_type);',
                    'CREATE TABLE table_name (column_name column_type);',
                    'MAKE TABLE table_name (column_name column_type);'
                ],
                'answer' => 2, // C
                'explanation' => 'The standard SQL syntax is `CREATE TABLE table_name (column_name data_type, ...);`.',
            ],
            [
                'part' => 'PHP Control Structures',
                'text' => 'Conditional statements (such as `if`, `else`, `switch`) are control structures that execute specific blocks of code only upon evaluating particular boolean conditions.',
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => 'Conditional statements branch program execution dynamically based on true/false condition evaluations.',
            ],
            [
                'part' => 'PHP Security & Input Handling',
                'text' => 'Which superglobal array combines `$_GET`, `$_POST`, and `$_COOKIE` data and should NOT be used when handling sensitive passwords due to ambiguity and CSRF/URL tampering risks?',
                'options' => ['$_SERVER', '$_POST', '$_REQUEST', '$_ENV'],
                'answer' => 2, // C
                'explanation' => '`$_REQUEST` merges GET, POST, and COOKIE data, making parameters susceptible to query string injection and CSRF exploits.',
            ],
            [
                'part' => 'PHP Data Structures: Arrays',
                'text' => 'In PHP, all arrays are internally implemented as ordered maps structured as a collection of key-value pairs.',
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => 'PHP arrays are associative hash tables mapping integer or string keys to values.',
            ],
            [
                'part' => 'PHP Data Validation & Sanitization',
                'text' => 'Which filter flag constant must be passed to `filter_var()` in PHP to validate whether a string is a well-formed email address?',
                'options' => ['VALIDATE_EMAIL', 'VALIDATE_MAIL', 'FILTER_VALIDATE_MAIL', 'FILTER_VALIDATE_EMAIL'],
                'answer' => 3, // D
                'explanation' => '`filter_var($email, FILTER_VALIDATE_EMAIL)` evaluates whether the email address complies with RFC specifications.',
            ],
            [
                'part' => 'HTTP Methods & Web Navigation',
                'text' => 'A primary architectural benefit of idempotent HTTP `GET` requests is that the complete resulting URL (including query string parameters) can be bookmarked and shared.',
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => '`GET` queries embed state parameters into the URL string, enabling bookmarks, caching, and hyperlink sharing.',
            ],
            [
                'part' => 'PHP File Inclusion',
                'text' => 'Which PHP statement takes the path of an external PHP file and includes and evaluates its code inside the current script, producing a Warning if the file is missing?',
                'options' => ['include', 'ofstream', 'import_all', 'require_strict'],
                'answer' => 0, // A
                'explanation' => '`include \'file.php\';` includes and evaluates the specified file, emitting an `E_WARNING` (script continues) if missing.',
            ],
            [
                'part' => 'PHP File Inclusion',
                'text' => 'Which statement includes an external file only once during script execution, preventing duplicate function definitions and fatal redeclaration errors?',
                'options' => ['include_once', 'include_all', 'file_exists()', 'require_all'],
                'answer' => 0, // A
                'explanation' => '`include_once` ensures that the specified file is evaluated exactly once, ignoring subsequent inclusion calls.',
            ],
            [
                'part' => 'PHP Directory Management',
                'text' => 'Which PHP function creates a new directory specified by a directory pathname and an optional octal integer permissions mode (e.g. `0777`)?',
                'options' => ['mkdir()', 'rmdir()', 'fwrite()', 'fopen()'],
                'answer' => 0, // A
                'explanation' => '`mkdir($path, $mode, $recursive)` creates a directory with specified file permission bits.',
            ],
            [
                'part' => 'PHP File I/O Operations',
                'text' => 'Which PHP function accepts an open file resource handle and the specific integer number of bytes to read from the file pointer?',
                'options' => ['fread()', 'fwrite()', 'fopen()', 'fclose()'],
                'answer' => 0, // A
                'explanation' => '`fread($handle, $length)` reads up to `$length` bytes from the open file stream.',
            ],
            [
                'part' => 'Database Optimization & Indexing',
                'text' => 'A database ______ is a specialized auxiliary data structure (e.g. B-Tree) created on table columns to accelerate query search and lookup performance.',
                'options' => ['Index', 'Trigger', 'Stored Procedure', 'Schema View'],
                'answer' => 0, // A
                'explanation' => 'A database index speeds up data retrieval on indexed columns by avoiding full table scans.',
            ],
            [
                'part' => 'PHP Naming Conventions & Identifiers',
                'text' => 'Which of the following statements is TRUE regarding valid variable and function identifiers in PHP?',
                'options' => [
                    'Identifiers can contain letters, numbers, and underscores, but cannot start with a digit',
                    'Variable names are case-sensitive ($var is distinct from $Var)',
                    'Function names in PHP are case-insensitive',
                    'All of the above statements are true'
                ],
                'answer' => 3, // D
                'explanation' => 'PHP variable names are case-sensitive and start with letter/underscore; built-in/user function names are case-insensitive.',
            ],
            [
                'part' => 'Database Systems & Primary Keys',
                'text' => 'Which fundamental rules must every relational table Primary Key strictly satisfy?',
                'options' => [
                    'It must always have a non-null value (Entity Integrity)',
                    'Its value must be immutable and remain constant over time',
                    'Its value must be uniquely distinct for every tuple in the relation',
                    'All of the above rules must be satisfied'
                ],
                'answer' => 3, // D
                'explanation' => 'Primary keys must be unique, non-null, and stable across the lifecycle of relational records.',
            ],
            [
                'part' => 'PHP Control Structures',
                'text' => 'In PHP programming, an `if-elseif-else` block executes only the first branch whose evaluated expression yields `true`.',
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => 'PHP evaluates conditional branches sequentially and executes the first truthy branch.',
            ],
            [
                'part' => 'PHP File I/O: fopen Modes',
                'text' => 'Which file access modes are supported by the `fopen()` function in PHP when opening file handles?',
                'options' => ['Read-only (`"r"`)', 'Write-only (`"w"`)', 'Append mode (`"a"`)', 'All of the above modes (`"r"`, `"w"`, `"a"`, `"r+"`, `"w+"`, `"a+"`)'],
                'answer' => 3, // D
                'explanation' => '`fopen()` supports read, write, append, and combined read/write binary/text modes.',
            ],
            [
                'part' => 'PHP File I/O Functions',
                'text' => 'Which high-level PHP function reads the entire contents of a file directly into a string variable in a single memory-optimized operation?',
                'options' => ['file_get_contents()', 'file_contents()', 'readfile_chunk()', 'file_read_all()'],
                'answer' => 0, // A
                'explanation' => '`file_get_contents($filename)` reads an entire file into a string using memory-mapping techniques.',
            ],
            [
                'part' => 'PHP File Metadata & Operations',
                'text' => 'Why is determining file size (via `filesize()`) necessary when programming file download or email attachment scripts in PHP?',
                'options' => [
                    'To set the correct `Content-Length` HTTP response header for streaming downloads',
                    'To validate file upload size against configured PHP `upload_max_filesize` limits',
                    'To prevent buffer overflows and memory exhaustion when reading large files',
                    'All of the above reasons'
                ],
                'answer' => 3, // D
                'explanation' => 'Knowing file size is essential for HTTP headers, buffer allocation, and upload validation.',
            ],
            [
                'part' => 'PHP Form Handling: GET Method',
                'text' => 'How do you extract parameters submitted from an HTML form via the HTTP GET method in PHP?',
                'options' => ['$_POST["paramName"]', '$_GET["paramName"]', '$_SERVER["GET"]', '$_COOKIE["GET"]'],
                'answer' => 1, // B
                'explanation' => 'The `$_GET` associative array contains query string parameters sent via HTTP GET.',
            ],
            [
                'part' => 'PHP Variable Scope',
                'text' => 'Which variable scopes are natively supported and managed by the PHP runtime engine?',
                'options' => ['Local variable scope inside functions', 'Global variable scope outside functions', 'Function parameter scope and static scope', 'All of the above scopes are supported'],
                'answer' => 3, // D
                'explanation' => 'PHP supports local, global, static, and parameter variable scopes.',
            ],
            [
                'part' => 'Internet Protocols & File Upload',
                'text' => 'Which standard application-layer internet protocol is explicitly designed for transferring and uploading files between a local computer and a remote web hosting server?',
                'options' => ['HTTP', 'SMTP', 'FTP (File Transfer Protocol) / SFTP', 'SIP'],
                'answer' => 2, // C
                'explanation' => 'FTP and SFTP are dedicated client-server network protocols for uploading and transferring files.',
            ],
            [
                'part' => 'PHP Syntax & Variable Declaration',
                'text' => 'In PHP, all variable names MUST start with which character symbol?',
                'options' => ['$', '*', '&', '?'],
                'answer' => 0, // A
                'explanation' => 'In PHP, variable identifiers always begin with a dollar sign `$`.',
            ],
            [
                'part' => 'Web Architecture & Server-Side Execution',
                'text' => 'On which computer in a client-server web architecture are PHP scripts parsed, interpreted, and executed?',
                'options' => ['Web Server computer', 'Client browser computer', 'ISP gateway router', 'DNS nameserver'],
                'answer' => 0, // A
                'explanation' => 'PHP is a server-side scripting language executed by the web server; only the rendered HTML/CSS/JS output is sent to the client.',
            ],
            [
                'part' => 'PHP Operators & Arithmetic',
                'text' => 'What is the correct syntax in PHP to increment the numeric value of variable `$counter` by 1?',
                'options' => [
                    '$counter++',
                    '++$counter',
                    '$counter = $counter + 1',
                    '$counter += 1',
                    'All of the above expressions correctly increment $counter by 1'
                ],
                'answer' => 4, // E
                'explanation' => '`$counter++`, `++$counter`, `$counter += 1`, and `$counter = $counter + 1` all increment the variable by 1.',
            ],
            [
                'part' => 'PHP Data Types',
                'text' => 'Which of the following is a composite data type in PHP capable of holding multiple values under indexed or associative keys?',
                'options' => ['string', 'integer', 'array', 'boolean'],
                'answer' => 2, // C
                'explanation' => '`array` is a composite data type in PHP; `string`, `int`, and `bool` are scalar primitive types.',
            ],
            [
                'part' => 'PHP Output Language Constructs',
                'text' => 'Which language construct is most commonly used in PHP to output text or HTML strings to the HTTP response stream?',
                'options' => ['out', 'write', 'display', 'echo'],
                'answer' => 3, // D
                'explanation' => '`echo` (and `print`) outputs strings directly to the output buffer.',
            ],
            [
                'part' => 'PHP Syntax & Variable Naming',
                'text' => 'Which of the following is an ILLEGAL variable identifier in PHP?',
                'options' => ['$my123', '$123my_Name', '$_my_name', '$MyName'],
                'answer' => 1, // B
                'explanation' => 'Variable names in PHP cannot start with a numeric digit immediately following the `$`.',
            ],
            [
                'part' => 'PHP Configuration & Session Directives',
                'text' => 'In `php.ini`, if the configuration directive `session.cookie_lifetime` is set to `7200`, the session cookie will persist in the client browser for:',
                'options' => ['7200 seconds (2 hours)', '7200 minutes', '7200 hours', '7200 milliseconds'],
                'answer' => 0, // A
                'explanation' => '`session.cookie_lifetime` is measured in seconds (7200 seconds = 2 hours).',
            ],
            [
                'part' => 'PHP Session Handling: Custom Handlers',
                'text' => 'What is the return type of the built-in PHP function `session_set_save_handler()` when registering custom user-level session storage functions?',
                'options' => ['double', 'float', 'integer', 'bool (boolean)'],
                'answer' => 3, // D
                'explanation' => '`session_set_save_handler()` returns `bool` (`true` on success, `false` on failure).',
            ],
            [
                'part' => 'PHP Session Functions',
                'text' => 'Which PHP function is specifically used to free and erase all registered session variables currently in memory without destroying the session ID itself?',
                'options' => ['session_unset()', 'session_destroy()', 'session_abort()', 'session_reset()'],
                'answer' => 0, // A
                'explanation' => '`session_unset()` clears all session keys in `$_SESSION`; `session_destroy()` destroys the session file on the server.',
            ],
            [
                'part' => 'PHP Session Lifecycle',
                'text' => 'Which PHP function initializes a new session or resumes the existing session based on a session identifier passed via a cookie or GET parameter?',
                'options' => ['session_start()', 'start_session()', 'session_begin()', 'begin_session()'],
                'answer' => 0, // A
                'explanation' => '`session_start()` must be called before sending output to create or resume a session.',
            ],
            [
                'part' => 'PHP Array Sorting Functions',
                'text' => 'Which PHP function sorts an indexed array in standard ascending order (lowest to highest value)?',
                'options' => ['rsort()', 'sort()', 'asort()', 'ksort()'],
                'answer' => 1, // B
                'explanation' => '`sort()` re-indexes and sorts an array in ascending order.',
            ],
            [
                'part' => 'HTML Form Attributes & PHP',
                'text' => 'What is the primary role of the `action` attribute in an HTML `<form action="process.php" method="POST">` tag?',
                'options' => [
                    'It specifies the target URL / script where form data is sent when the user submits the form',
                    'It defines the database password',
                    'It compiles the PHP code into machine binary',
                    'It forces the browser to close'
                ],
                'answer' => 0, // A
                'explanation' => 'The `action` attribute designates the destination URL endpoint that processes the submitted form payload.',
            ],
            [
                'part' => 'PHP Array Sorting Functions',
                'text' => 'Which PHP function sorts an indexed array in descending order (highest to lowest value)?',
                'options' => ['rsort()', 'asort()', 'sort()', 'ksort()'],
                'answer' => 0, // A
                'explanation' => '`rsort()` sorts an indexed array in reverse (descending) numerical/alphabetical order.',
            ],
            [
                'part' => 'PHP File Handling Functions',
                'text' => 'In PHP file stream handling, which function tests for "End-Of-File" on an open file pointer handle?',
                'options' => ['fclose()', 'feof()', 'fopen()', 'file_end()'],
                'answer' => 1, // B
                'explanation' => '`feof($handle)` returns `true` when the file pointer has reached EOF.',
            ],
            [
                'part' => 'PHP File Handling Functions',
                'text' => 'Which PHP function reads a single character from an active file resource pointer?',
                'options' => ['fgetc()', 'fwrite()', 'fgets()', 'fopen()'],
                'answer' => 0, // A
                'explanation' => '`fgetc($handle)` reads and returns a single character from the file stream.',
            ],
            [
                'part' => 'PHP Superglobals & Sessions',
                'text' => 'Which superglobal array is used to store and access persistent session state data across multiple HTTP page requests for a specific client?',
                'options' => ['$_SESSION', '$_ENV', '$_COOKIE', '$_FILES'],
                'answer' => 0, // A
                'explanation' => '`$_SESSION` provides access to persistent server-side session variables.',
            ],
            [
                'part' => 'PHP Session Configuration',
                'text' => 'If the `session.cookie_lifetime` directive is configured to `5600`, the session cookie will expire after how many seconds?',
                'options' => ['5600 seconds', '5600 microseconds', '5600 minutes', '5600 hours'],
                'answer' => 0, // A
                'explanation' => '`session.cookie_lifetime` is specified in seconds (5600 seconds).',
            ],
            [
                'part' => 'PHP Cookie Functions',
                'text' => 'Which PHP function defines and sends a cookie to be stored by the client\'s web browser alongside the HTTP response headers?',
                'options' => ['set_cookie()', 'setcookie()', 'send_cookie()', 'cookie_create()'],
                'answer' => 1, // B
                'explanation' => '`setcookie($name, $value, $expires, $path, $domain)` sends a `Set-Cookie` HTTP header to the client.',
            ],
            [
                'part' => 'Web State Management: Cookies',
                'text' => 'What happens to a browser cookie created via `setcookie("user", "val")` when no explicit expiration timestamp is specified?',
                'options' => [
                    'It remains saved permanently on the user\'s hard drive',
                    'It is treated as a transient Session Cookie and deleted when the user closes their browser',
                    'It is rejected by the browser immediately',
                    'It expires after 1 second'
                ],
                'answer' => 1, // B
                'explanation' => 'Cookies without an explicit expiration timestamp are session cookies and are cleared when the browser session terminates.',
            ],
            [
                'part' => 'PHP Variable Scope & Static Keyword',
                'text' => 'Which keyword is used inside a PHP function to declare a variable that retains its value across multiple successive function calls?',
                'options' => ['persistent', 'static', 'global', 'define'],
                'answer' => 1, // B
                'explanation' => '`static $var = 0;` maintains its value across multiple invocations of the enclosing function.',
            ],
            [
                'part' => 'PHP Database Extensions & History',
                'text' => 'Which relational database management system was natively and most prominently integrated with PHP from its earliest versions?',
                'options' => ['MySQLi', 'Oracle Database', 'Microsoft SQL Server', 'MySQL (classic ext/mysql)'],
                'answer' => 3, // D
                'explanation' => 'PHP was historically paired with MySQL, forming the foundation of the classic LAMP stack.',
            ],
            [
                'part' => 'PHP Directory Functions',
                'text' => 'Which PHP function lists all files and directories inside a specified directory path, returning them as an Array?',
                'options' => ['scandir()', 'readdir()', 'dir_array()', 'list_files()'],
                'answer' => 0, // A
                'explanation' => '`scandir($directory)` scans a directory and returns an array of filenames.',
            ],
            [
                'part' => 'PHP Database Integration: PDO / MySQLi',
                'text' => 'In PHP database extensions (PDO and MySQLi), which method is officially responsible for executing an SQL query against the database connection?',
                'options' => ['execute() / query()', 'send_query()', 'query_send()', 'fetch_query()'],
                'answer' => 0, // A
                'explanation' => '`$db->query()` or `$stmt->execute()` are the standard methods to execute SQL queries in PHP.',
            ],
            [
                'part' => 'PHP Session Handling',
                'text' => 'Which statement correctly unsets and removes a specific key `lastname` from the active `$_SESSION` array?',
                'options' => [
                    'unset(%_SESSION["lastname"]);',
                    'unset($_SESSION["lastname"]);',
                    'delete($_SESSION["lastname"]);',
                    'remove($_SESSION["lastname"]);'
                ],
                'answer' => 1, // B
                'explanation' => '`unset($_SESSION["lastname"]);` removes the specified key and its associated value from the session.',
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for Internet Programming-II MCQ Worksheet (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

