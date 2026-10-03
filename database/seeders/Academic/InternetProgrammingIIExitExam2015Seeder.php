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
            ->where('name', 'Information Technology')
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

        // 6. Questions definition (50 Questions)
        $questions = [
            [
                'part' => 'PHP Date & Time Functions',
                'text' => "The PHP function is used to format a time and/or date.",
                'options' => ['date()', 'timestamp()', 'day()', 'None'],
                'answer' => 0, // A
                'explanation' => "date().",
            ],
            [
                'part' => 'PHP Array Sorting Functions',
                'text' => "Which element sorts an array in sort associative array in descending order, according to the value?",
                'options' => ['rsort()', 'sort()', 'arsort()', 'ksort()'],
                'answer' => 2, // C
                'explanation' => "arsort() sorts associative array descending by value.",
            ],
            [
                'part' => 'PHP Superglobals & HTTP Methods',
                'text' => "When you use the \$_POST variable to collect data, the data is visible to:",
                'options' => ['only you', 'everyone', 'none', 'all are answers'],
                'answer' => 2, // C
                'explanation' => "\$_POST data is not visible in URL.",
            ],
            [
                'part' => 'Web State Management: Cookies vs Sessions',
                'text' => "The key difference between cookies and sessions is that cookies store data in the user's Web browsers and sessions store data on the server itself.",
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => "True.",
            ],
            [
                'part' => 'PHP File Handling & Streams',
                'text' => "The fgetc() function is similar to fgets() except that it returns only a single character from a file every time it is called.",
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => "True.",
            ],
            [
                'part' => 'PHP Session Handling',
                'text' => "Which one of the following statements should we use to set the session username to \"Abebe\"?",
                'options' => ['$_SESSION[\'username\']="Abebe";', '$SESSION[\'username\']="Abebe";', 'session_start("Abebe");', '$SESSIONSTART["username"]="Abebe";'],
                'answer' => 0, // A
                'explanation' => "\$_SESSION['username']=\"Abebe\";",
            ],
            [
                'part' => 'Database Integration & SQL DDL',
                'text' => "Which one of the following statements is used to create a table in PHP?",
                'options' => ['CREATE table_name (column_type column_name);', 'CREATE table_name (column_name column_type);', 'CREATE TABLE table_name (column_name column_type);', 'CREATE TABLE table_name (column_type column_name);'],
                'answer' => 2, // C
                'explanation' => "CREATE TABLE table_name (column_name column_type);",
            ],
            [
                'part' => 'PHP Control Structures',
                'text' => "Conditional statements are statements that can only be executed based on the fulfillment of particular condition(s).",
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => "True.",
            ],
            [
                'part' => 'PHP Security & Input Handling',
                'text' => "Which one of the following should not be used while sending passwords or other sensitive information?",
                'options' => ['next', 'post', 'request', 'None'],
                'answer' => 2, // C
                'explanation' => "\$_REQUEST includes GET, POST, and COOKIE data.",
            ],
            [
                'part' => 'PHP Data Structures: Arrays',
                'text' => "Arrays are structured as a series of key-value pairs, where one pair is an item or element of that array.",
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => "True.",
            ],
            [
                'part' => 'PHP Data Validation & Sanitization',
                'text' => "Which flag is to be passed to the function filter_var() to validate an e-mail address?",
                'options' => ['VALIDATE_EMAIL', 'VALIDATE_MAIL', 'FILTER_VALIDATE_MAIL', 'FILTER_VALIDATE_EMAIL'],
                'answer' => 3, // D
                'explanation' => "FILTER_VALIDATE_EMAIL.",
            ],
            [
                'part' => 'HTTP Methods & Web Navigation',
                'text' => "The benefit of using the GET method is that the resulting page can be bookmarked in the user's Web browser (since it's a complete URL).",
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => "True.",
            ],
            [
                'part' => 'PHP File Inclusion',
                'text' => "Which statement enables you to incorporate other files into your PHP documents?",
                'options' => ['include', 'ofstream', 'fstream', 'Close'],
                'answer' => 0, // A
                'explanation' => "include.",
            ],
            [
                'part' => 'PHP File Inclusion',
                'text' => "The statement requires the path to an include file and otherwise behaves the same way as the include statement the first time it is called.",
                'options' => ['include_once', 'include_all', 'file_exists()', 'All'],
                'answer' => 0, // A
                'explanation' => "include_once.",
            ],
            [
                'part' => 'PHP Directory Management',
                'text' => "Which one of the following functions requires a string that represents the path to the directory you want to create and an octal number integer (leading by 0) that represents the mode you want to set for the directory?",
                'options' => ['mkdir()', 'rmdir()', 'fwrite()', 'fopen()'],
                'answer' => 0, // A
                'explanation' => "mkdir().",
            ],
            [
                'part' => 'PHP File I/O Operations',
                'text' => "The function accepts a file resource as an argument, as well as the number of bytes you want to read.",
                'options' => ['fread()', 'fwrite()', 'fopen()', 'fclose()'],
                'answer' => 0, // A
                'explanation' => "fread().",
            ],
            [
                'part' => 'Database Optimization & Indexing',
                'text' => "______ in a database is a way of requesting that the database keep an eye on the values of a specific column or combination of columns.",
                'options' => ['Index', 'Trigger', 'Stored Procedure', 'Schema View'],
                'answer' => 0, // A
                'explanation' => "An index monitors column values to speed lookups.",
            ],
            [
                'part' => 'PHP Naming Conventions & Identifiers',
                'text' => "Which alternative is not true about identifiers?",
                'options' => ['Should only contain letters, numbers, and the underscore', 'Should not be the same as an existing keyword', 'Should be treated as case-sensitive', 'Must be unique within its realm', 'Cannot be longer than 64 characters', 'None of the above'],
                'answer' => 5, // F
                'explanation' => "None (all are true).",
            ],
            [
                'part' => 'Database Systems & Primary Keys',
                'text' => "A table's primary key is an artificial way to refer to a record and has to abide by three rules. Which one is true about those rules?",
                'options' => ['It must always have value', 'That value must never change', 'That value must be unique for each record in the table', 'All are answers'],
                'answer' => 3, // D
                'explanation' => "All are true.",
            ],
            [
                'part' => 'PHP Control Structures',
                'text' => "Conditional statements are statements that can only be executed based on the fulfillment of a particular condition(s).",
                'options' => ['True', 'False'],
                'answer' => 0, // A
                'explanation' => "True.",
            ],
            [
                'part' => 'PHP File I/O: fopen Modes',
                'text' => "Which one of the following PHP modes provides fopen() function for doing so and requires a string that contains the file path?",
                'options' => ['read (r)', 'write (w)', 'append (a)', 'A and B', 'All are answers'],
                'answer' => 4, // E
                'explanation' => "All modes require file path.",
            ],
            [
                'part' => 'PHP File I/O Functions',
                'text' => "Which one of the following functions is capable of reading a file into a string variable in PHP?",
                'options' => ['file_get_contents()', 'file_contents()', 'file_content()', 'file_get_content()'],
                'answer' => 0, // A
                'explanation' => "file_get_contents().",
            ],
            [
                'part' => 'PHP File Metadata & Operations',
                'text' => "Why we don't need to know the size of a file in PHP?",
                'options' => ['When someone wants to attach a file to an email or stream a file to the user', 'To properly create the headers', 'To download some monstrous application or high-resolution photograph', 'All are answers'],
                'answer' => 3, // D
                'explanation' => "All are reasons.",
            ],
            [
                'part' => 'PHP Form Handling: GET Method',
                'text' => "How do you get information from a PHP form that has been submitted using the GET method?",
                'options' => ['$_POST[]', '$_GET[]'],
                'answer' => 1, // B
                'explanation' => "\$_GET[].",
            ],
            [
                'part' => 'PHP Variable Scope',
                'text' => "From the following alternatives, which variable scope is not supported by PHP?",
                'options' => ['Global variables', 'Local variables', 'Function parameters', 'None of the above'],
                'answer' => 3, // D
                'explanation' => "Global, local, and function-parameter scopes are all supported.",
            ],
            [
                'part' => 'Internet Protocols & File Upload',
                'text' => "To upload an HTML file to a web server, we will not use the following alternatives except:",
                'options' => ['HTTP', 'SMTP', 'FTP', 'SIP'],
                'answer' => 2, // C
                'explanation' => "FTP.",
            ],
            [
                'part' => 'PHP Syntax & Variable Declaration',
                'text' => "In PHP variables name should have to start with:",
                'options' => ['$', '*', '&', '?'],
                'answer' => 0, // A
                'explanation' => "PHP variable names must start with \$.",
            ],
            [
                'part' => 'Web Architecture & Server-Side Execution',
                'text' => "The PHP scripts are executed on one of the following alternatives.",
                'options' => ['Server Computer', 'Client Computer', 'ISP Computer', 'A and B are the answers'],
                'answer' => 0, // A
                'explanation' => "Server Computer.",
            ],
            [
                'part' => 'PHP Operators & Arithmetic',
                'text' => "What is the correct way to add 1 to the counter variable?",
                'options' => ['counter++', 'counter--', 'counter+1', 'counter=counter + 1', 'A and D are the answers'],
                'answer' => 4, // E
                'explanation' => "Both A and D.",
            ],
            [
                'part' => 'PHP Data Types',
                'text' => "Which data type is treated as an array in PHP?",
                'options' => ['string', 'integer', 'float', 'echo', 'None of the above'],
                'answer' => 4, // E
                'explanation' => "array is the PHP data type treated as an array.",
            ],
            [
                'part' => 'PHP Output Language Constructs',
                'text' => "Which alternative is used to print statements in PHP?",
                'options' => ['out', 'write', 'display', 'echo'],
                'answer' => 3, // D
                'explanation' => "echo.",
            ],
            [
                'part' => 'PHP Syntax & Variable Naming',
                'text' => "Which one of the following alternatives contains a variable with an illegal name?",
                'options' => ['$my123', '$123my_Name', 'myname', 'MyName'],
                'answer' => 1, // B
                'explanation' => "Cannot start with digit.",
            ],
            [
                'part' => 'PHP Configuration & Session Directives',
                'text' => "In our PHP programs, if the directive session.cookie_lifetime is set to 7200, the cookie will live until:",
                'options' => ['7200 seconds', '7200 minutes', '7200 hours', 'All are answers'],
                'answer' => 0, // A
                'explanation' => "7200 seconds.",
            ],
            [
                'part' => 'PHP Session Handling: Custom Handlers',
                'text' => "What is the return type of session_set_save_handler() function?",
                'options' => ['double', 'float', 'integer', 'boolean', 'string'],
                'answer' => 3, // D
                'explanation' => "boolean.",
            ],
            [
                'part' => 'PHP Session Functions',
                'text' => "Which PHP function is used to erase all session variables stored in the current session?",
                'options' => ['session_unset()', 'session_destroy()', 'session_abort()', 'session_reset()'],
                'answer' => 0, // A
                'explanation' => "session_unset() clears all session variables.",
            ],
            [
                'part' => 'PHP Session Lifecycle',
                'text' => "Which one of the following functions is used to start a session in PHP?",
                'options' => ['session_start()', 'start_session()', 'session_begin()', 'begin_session()'],
                'answer' => 0, // A
                'explanation' => "session_start().",
            ],
            [
                'part' => 'PHP Array Sorting Functions',
                'text' => "Which element sorts an array in ascending order?",
                'options' => ['rsort()', 'sort()', 'asort()', 'ksort()'],
                'answer' => 1, // B
                'explanation' => "sort().",
            ],
            [
                'part' => 'HTML Form Attributes & PHP',
                'text' => "Which one of the following is not the role of the action attribute when creating forms in PHP?",
                'options' => ['It tells the web browser where to send the form data', 'It allows the programmer to connect to an external HTML script', 'It connects the HTML script to the PHP engine', 'All except A'],
                'answer' => 3, // D
                'explanation' => "All except A.",
            ],
            [
                'part' => 'PHP Array Sorting Functions',
                'text' => "Which element sorts an array in descending order?",
                'options' => ['rsort()', 'asort()', 'sort()', 'ksort()'],
                'answer' => 0, // A
                'explanation' => "rsort().",
            ],
            [
                'part' => 'PHP File Handling Functions',
                'text' => "In PHP the function checks if the \"end-of-file\" (EOF) has been reached.",
                'options' => ['fclose()', 'feof()', 'fopen()', 'foef()'],
                'answer' => 1, // B
                'explanation' => "feof().",
            ],
            [
                'part' => 'PHP File Handling Functions',
                'text' => "Which PHP function is used to read a single character from a file?",
                'options' => ['fgetc()', 'fwrite()', 'feof()', 'fopen()'],
                'answer' => 0, // A
                'explanation' => "fgetc().",
            ],
            [
                'part' => 'PHP Superglobals & Sessions',
                'text' => "If the user has cookies set, we can use the ______ array to store data from one request to the next with a particular browser.",
                'options' => ['SESSION', 'session_start()', 'session_destroy()', 'A and B are the answers'],
                'answer' => 0, // A
                'explanation' => "\$_SESSION.",
            ],
            [
                'part' => 'PHP Session Configuration',
                'text' => "What will be the output of the directive session.cookie lifetime is set to 5600?",
                'options' => ['The cookie will live until 5600 seconds', 'The cookie will live until 5600 microseconds', 'The cookie will live until 5600 minutes', 'The cookie will live until 5600 hours'],
                'answer' => 0, // A
                'explanation' => "5600 seconds.",
            ],
            [
                'part' => 'PHP Cookie Functions',
                'text' => "The function is used to send a cookie to the browser.",
                'options' => ['set(cookie)', 'setcookie()', 'setscookie()', 'setcookies()'],
                'answer' => 1, // B
                'explanation' => "setcookie().",
            ],
            [
                'part' => 'Web State Management: Cookies',
                'text' => "What will happen to a cookie when no expiration time is explicitly set?",
                'options' => ['It never expires', 'It is not set', 'It expires right away'],
                'answer' => 2, // C
                'explanation' => "Expires when browser closes (session cookie).",
            ],
            [
                'part' => 'PHP Variable Scope & Static Keyword',
                'text' => "Which of the following is used to maintain the value of a variable over different PHP pages?",
                'options' => ['session_register', 'static', 'global', 'define'],
                'answer' => 1, // B
                'explanation' => "static.",
            ],
            [
                'part' => 'PHP Database Extensions & History',
                'text' => "Which one of the following databases is PHP supported in the beginning?",
                'options' => ['MySQLi', 'Oracle Database', 'SQL', 'MySQL'],
                'answer' => 3, // D
                'explanation' => "MySQL.",
            ],
            [
                'part' => 'PHP Directory Functions',
                'text' => "Which one of the following functions reads a directory into an Array in PHP?",
                'options' => ['scandir()', 'readdir()', 'scandirectory()', 'readdirectory()'],
                'answer' => 0, // A
                'explanation' => "scandir().",
            ],
            [
                'part' => 'PHP Database Integration: PDO / MySQLi',
                'text' => "Which one of the following methods is not responsible for sending the query to the database?",
                'options' => ['query()', 'send_query()', 'query_send()', 'All except A'],
                'answer' => 3, // D
                'explanation' => "All except A.",
            ],
            [
                'part' => 'PHP Session Handling',
                'text' => "Which of the following lines of code allow one to remove certain session data in PHP?",
                'options' => ['unset(%_SESSION["lastname"])', 'unset($_SESSION["lastname"])', 'unsetts($_SESSION["lastname"])', 'unset($SESSION["lastname"])'],
                'answer' => 1, // B
                'explanation' => "unset(\$_SESSION[\"lastname\"]).",
            ],
        ];

        $labels = ['a', 'b', 'c', 'd', 'e', 'f'];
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

