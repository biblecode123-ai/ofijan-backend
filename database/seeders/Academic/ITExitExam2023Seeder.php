<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ITExitExam2023Seeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding IT Exit Exam 2023...');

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
            ['exam_title' => 'IT Exit Exam 2023'],
            [
                'description' => 'IT Exit Exam 2023 – Questions with Answers & Explanations',
                'academic_year' => '2023',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 120,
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

        // 5. 95 Questions Data Definition
        $questions = [
            [
                'topic' => 'Computer Networks',
                'text' => "What effect does a host's wrong default gateway configuration have on communications?",
                'options' => ['Local network unable to exchange messages', 'No effect', 'Can connect locally but not other networks', 'Can connect distant but not local'],
                'answer' => 2, // C
                'explanation' => "The default gateway routes traffic outside the local subnet. A wrong gateway prevents communication with remote networks but local communication still works.",
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "What dynamic routing protocol has the least amount of overhead?",
                'options' => ['BGP', 'RIP', 'EIGRP', 'OSPF'],
                'answer' => 1, // B
                'explanation' => "RIP is a simple distance-vector protocol with minimal CPU and memory overhead.",
            ],
            [
                'topic' => 'Operating Systems & Administration',
                'text' => "Which command can be used on a Windows host to display the routing table?",
                'options' => ['show ip route', 'tracert', 'netstat -r', 'netstat -s'],
                'answer' => 2, // C
                'explanation' => "netstat -r displays the routing table on Windows.",
            ],
            [
                'topic' => 'Software Engineering',
                'text' => "Which one of the following is the benefit of object-oriented development?",
                'options' => ['Less resilient to change', 'Appeals to human cognition', 'Increase development risk', 'Reduce reusability'],
                'answer' => 1, // B
                'explanation' => "OOP models real-world objects, making it intuitive and appealing to human cognition.",
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "What command will enable you to view the router's active NAT translations?",
                'options' => ['show translations nat', 'show nat translations', 'show ip nat translations', 'debug ip nat translations'],
                'answer' => 2, // C
                'explanation' => "show ip nat translations lists active NAT entries.",
            ],
            [
                'topic' => 'Internet Standards & Protocols',
                'text' => "Which Internet standard organization is responsible for the overall management and development of Internet standards?",
                'options' => ['IEEE', 'IRTF', 'IAB', 'ISO'],
                'answer' => 2, // C
                'explanation' => "IAB (Internet Architecture Board) provides architectural oversight for Internet standards.",
            ],
            [
                'topic' => 'Computer Hardware & Troubleshooting',
                'text' => "What is the most common reason for an unexpected reboot?",
                'options' => ['Memory leak', 'ESD damage', 'RFI', 'Overheating'],
                'answer' => 3, // D
                'explanation' => "Overheating triggers protective shutdown/reboot to prevent hardware damage.",
            ],
            [
                'topic' => 'Database Systems',
                'text' => "The aim of query optimization is",
                'options' => ['query cannot be optimized', 'check syntax', 'transform SQL to relational algebra', 'choose efficient execution strategy'],
                'answer' => 3, // D
                'explanation' => "Query optimization selects the most efficient execution plan.",
            ],
            [
                'topic' => 'Database Systems',
                'text' => "A tuple takes a ______ value when a record does not have a value for it.",
                'options' => ['Not Applicable', 'Null', 'Unknown', 'Zero'],
                'answer' => 1, // B
                'explanation' => "NULL represents missing or unknown values in a database.",
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "Which of these two characteristics of object-oriented programming are the same?",
                'options' => ['Encapsulation and Abstraction', 'Inheritance and Encapsulation', 'Encapsulation and Polymorphism', 'Abstraction and Polymorphism'],
                'answer' => 0, // A
                'explanation' => "Both encapsulation and abstraction hide implementation details.",
            ],
            [
                'topic' => 'System & Network Security',
                'text' => "Which firewall is the most popular on Linux?",
                'options' => ['ipfw', 'ipchains', 'iptables', 'pf'],
                'answer' => 2, // C
                'explanation' => "iptables is the standard Linux firewall.",
            ],
            [
                'topic' => 'System & Network Security',
                'text' => "______ is a set of instructions that cause a site's security policy to be violated.",
                'options' => ['Virus', 'Worm', 'Adware', 'Malicious logic'],
                'answer' => 3, // D
                'explanation' => "Malicious logic is the general term for code that violates security policy.",
            ],
            [
                'topic' => 'Web Development',
                'text' => "Choose the correct option to display list of an item as shown below: iii. Candy iv. Chocolate v. Ice cream",
                'options' => ['`<ol start=3>...`', '`<ul type="i">...`', '`<ol type="i"><li value=3>...`', '`<ul type="i" start=3>...`'],
                'answer' => 2, // C
                'explanation' => "`<ol type=\"i\">` with value=3 starts lowercase Roman numerals at iii.",
            ],
            [
                'topic' => 'Web Development',
                'text' => "When looking from the outside edge of an HTML element and moving to inside the edge, what order does the padding, margin, and border occur in?",
                'options' => ['padding, border, margin', 'border, padding, margin', 'margin, border, padding', 'margin, padding, border'],
                'answer' => 2, // C
                'explanation' => "Outside-to-inside: margin → border → padding → content.",
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "After renaming VLAN 3, you wish to double-check your changes. How will you validate the name change using a command?",
                'options' => ['show interface vlan 3', 'show run', 'show vlans', 'show vlan id 3'],
                'answer' => 3, // D
                'explanation' => "show vlan id 3 displays VLAN 3 details including its name.",
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "What will be the output of the following program when the button is clicked?\n\nDim number As Double = 3\nDoubleAndSquare(number)\ntxtBox.Text = CStr(number)\nSub DoubleAndSquare(ByRef myVar As Double)\n    myVar = myVar + myVar\n    myVar = myVar * myVar\nEnd Sub",
                'options' => ['3', '6', '36', '0'],
                'answer' => 2, // C
                'explanation' => "ByRef passes the reference: 3+3=6, then 6*6=36.",
            ],
            [
                'topic' => 'Programming & GUI Development',
                'text' => "The default property for a text box control is",
                'options' => ['Enable', 'Text', 'Password char', 'Multiline'],
                'answer' => 1, // B
                'explanation' => "Text is the default property of a text box control.",
            ],
            [
                'topic' => 'Operating Systems & Concurrency',
                'text' => "______ refers a property of computer to run several operations simultaneously and possible as computers await response of each other.",
                'options' => ['Recovery', 'Backup', 'Deadlock', 'Concurrency'],
                'answer' => 3, // D
                'explanation' => "Concurrency allows multiple operations to run simultaneously.",
            ],
            [
                'topic' => 'Software Engineering & OOP',
                'text' => "On the darker side of object-oriented design, which of the following risk or issue must not be considered?",
                'options' => ['Encumbrance of classes', 'Users experience', 'Paging behavior', 'Dynamic allocation'],
                'answer' => 1, // B
                'explanation' => "User experience is not a technical \"dark side\" risk of OOD.",
            ],
            [
                'topic' => 'Web Development & PHP',
                'text' => "The output of the following PHP code will be.\n\n\$user = array(\"Apple\",\"Banana\",\"Mango\",\"Orange\");\nfor (\$x=0; \$x<count(\$user); \$x++) {\n    if (\$user[\$x] == \"Mango\") continue;\n    printf(\$user[\$x]);\n}",
                'options' => ['Mango', 'AppleBananaOrange', 'MangoOrange', 'AppleBanana'],
                'answer' => 1, // B
                'explanation' => "continue skips Mango, printing AppleBananaOrange.",
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "Which of the following is a valid Visual Basic conditional statement?",
                'options' => ['`(2 < n) Or (n < 5)`', '`2 < n Or 5`', '`2 < n Or < 5`', '`2 < n < 5`'],
                'answer' => 0, // A
                'explanation' => "Proper Boolean syntax with parentheses.",
            ],
            [
                'topic' => 'Programming & GUI Development',
                'text' => "The Properties window plays an important role in the development of Visual Basic applications. It is mainly used",
                'options' => ['to change how objects look and feel', 'to graphically design', 'when opening programs', 'to set program options'],
                'answer' => 0, // A
                'explanation' => "The Properties window sets properties that control appearance and behavior.",
            ],
            [
                'topic' => 'IT Project Management',
                'text' => "Project portfolio management addresses ______ goals of an organization, while project management addresses ______ goals.",
                'options' => ['tactical, strategic', 'external, internal', 'internal, external', 'strategic, tactical'],
                'answer' => 3, // D
                'explanation' => "Portfolio management is strategic; project management is tactical.",
            ],
            [
                'topic' => 'Database Systems',
                'text' => "Based on the schema... List all cities where there is both a branch office and at least one property for rent.",
                'options' => ['π_city (Branch) ∪ π_city (PropertyForRent)', 'π_city (Branch) − π_city (PropertyForRent)', 'π_city (Branch) ⋈ π_city (PropertyForRent)', 'π_city (Branch) ∩ π_city (PropertyForRent)'],
                'answer' => 3, // D
                'explanation' => "Intersection returns cities appearing in both relations.",
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "Considering the following Java code, choose the code execution result?\n\nclass newthread implements Runnable { ... }",
                'options' => ['Runtime Error', 'Compilation Error', 'Thread[My Thread,5,main]', 'Advanced Programming'],
                'answer' => 1, // B
                'explanation' => "Missing run() method causes compilation error.",
            ],
            [
                'topic' => 'Database Systems',
                'text' => "One of the following is the correct sequence of System Log Records.",
                'options' => ['Start, Write or Read, End, Commit, Rollback', 'Start, Write or Read, End, Rollback, Commit', 'Start, Write, Read, Commit, Abort', 'Start, Read, Write, Commit, Abort'],
                'answer' => 0, // A
                'explanation' => "Start → Write/Read → End → Commit/Rollback.",
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "What will be the output of the following program when the button is clicked?\n\nword = \"Ethiopia\"\nresult = Rotate(word)          ' thiopiaE\nresult = Rotate(result & word) ' iopiaEEthiopiat\nresult = Rotate(result)        ' opiaEEthiopiati",
                'options' => ['Ethiopia', 'EthiopiaEthiopia', 'hiopiaEt', 'iopiaEthiopia'],
                'answer' => 3, // D
                'explanation' => "Rotation results in iopiaEthiopia.",
            ],
            [
                'topic' => 'Software Engineering',
                'text' => "Complexity of software systems often exceeds the human intellectual capacity... we can address these constraints through the use of",
                'options' => ['decomposition', 'an object', 'hierarchy', 'abstraction'],
                'answer' => 3, // D
                'explanation' => "Abstraction hides details to manage complexity.",
            ],
            [
                'topic' => 'Database Systems',
                'text' => "______ is a mathematical operation that returns rows that appear in both relations.",
                'options' => ['Set difference', 'Intersection', 'Union', 'Select'],
                'answer' => 1, // B
                'explanation' => "Intersection returns common rows.",
            ],
            [
                'topic' => 'Database Systems',
                'text' => "For an Entity set Citizen, an attribute name Address consists of Street-number, City, and Region. Such kind of attribute is known as",
                'options' => ['Multi-Valued', 'Composite', 'Complex', 'Derived'],
                'answer' => 1, // B
                'explanation' => "Composite attributes are composed of sub-attributes.",
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "What is the correct statement when declaring and assigning the value of 100 to an Integer variable called num?",
                'options' => ['`Dim num = Int(100)`', '`num = 100`', '`Dim num As Integer = 100`', '`Dim num = 10`'],
                'answer' => 2, // C
                'explanation' => "Correct VB declaration with explicit type.",
            ],
            [
                'topic' => 'E-Commerce & Web Applications',
                'text' => "Which of the following is not e-commerce applications?",
                'options' => ['Drupal e-commerce', 'CubeCart', 'Wordpress', 'Magento'],
                'answer' => 2, // C
                'explanation' => "WordPress is a CMS, not an e-commerce platform.",
            ],
            [
                'topic' => 'System & Network Security',
                'text' => "A Certificate Authority signs the digital certificate with ______.",
                'options' => ['Its Own public key', 'Its Own private key', 'User\'s private key', 'User\'s public key'],
                'answer' => 1, // B
                'explanation' => "CA signs with its private key; verified with its public key.",
            ],
            [
                'topic' => 'Web Development & JavaScript',
                'text' => "What will be the possible built-in functions to be used to checking the age value to be numeric and greater than 18...?",
                'options' => ['alert(), isNumeric(), isNull(), parsley()', 'alert(), document.write(), isNull(), parsley()', 'alert(), isNaN(), parsley()', 'alert(), document.write(), isNaN()'],
                'answer' => 2, // C
                'explanation' => "alert(), isNaN(), parsley() validate numeric input.",
            ],
            [
                'topic' => 'Web Development',
                'text' => "Use CSS specificity mechanism to determine what color is applied to p element\n\np.message {color: green;}\n#home #warning p.message {color: yellow;}\nbody#home div#warning p.message {color: blue;}\n#warning p.message {color: white;}",
                'options' => ['Black', 'Yellow', 'Green', 'Blue'],
                'answer' => 3, // D
                'explanation' => "Highest specificity: body#home div#warning p.message = blue.",
            ],
            [
                'topic' => 'Web Development',
                'text' => "Which property is used to make the text bold?",
                'options' => ['font-weight:bold', 'style:bold', 'font-style:bold', 'fontb'],
                'answer' => 0, // A
                'explanation' => "font-weight:bold is the correct CSS.",
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "You want to send traffic from 192.168.1.0/24 and 192.168.2.0/24 to the target address 198.43.23.2...",
                'options' => ['ip route 192.168.0.0 255.255.0.240', 'ip route 192.168.0.0 255.255.0.0', 'ip route 192.168.0.0 255.255.255.0', 'ip route 192.168.0.0 255.255.240.0'],
                'answer' => 1, // B
                'explanation' => "255.255.0.0 covers both /24 networks.",
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "Exactly why it's advised against using VLAN 1?",
                'options' => ['Cannot be routed via SVI', 'Shouldn\'t be used for security reasons', 'Not a production VLAN', 'Cannot participate in VTP'],
                'answer' => 1, // B
                'explanation' => "Security risk because all ports default to VLAN 1.",
            ],
            [
                'topic' => 'Programming & Multithreading',
                'text' => "Which of the following method waits for the thread to terminate?",
                'options' => ['stop()', 'join()', 'isAlive()', 'sleep()'],
                'answer' => 1, // B
                'explanation' => "join() blocks until the thread terminates.",
            ],
            [
                'topic' => 'Operating Systems & Administration',
                'text' => "______ command is used for creating a new group.",
                'options' => ['groupadd', 'chgrp', 'chown', 'addgrp'],
                'answer' => 0, // A
                'explanation' => "groupadd creates a new group.",
            ],
            [
                'topic' => 'Software Engineering & Analysis',
                'text' => "______ is a powerful tool of object-oriented analysis; and can be used to drive the process of classical analysis...",
                'options' => ['Documentation', 'Measurement', 'Scenarios', 'Hierarchy'],
                'answer' => 2, // C
                'explanation' => "Scenarios (use cases) drive OO analysis.",
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "Based on IEEE standard, how many bits is the OUI assigned?",
                'options' => ['22 bits', '48 bits', '24 bits', '6 bits'],
                'answer' => 2, // C
                'explanation' => "OUI = first 24 bits of a MAC address.",
            ],
            [
                'topic' => 'Computer Hardware & Troubleshooting',
                'text' => "When a user turns on their desktop computer, nothing appears on the screen. They hear three long beeps, followed by three short beeps and three long beeps. What should you do as a next step?",
                'options' => ['Replace motherboard', 'Replace CPU', 'Replace RAM', 'Look up beep code on manufacturer\'s website'],
                'answer' => 3, // D
                'explanation' => "Beep codes vary by BIOS; look up the manufacturer's code.",
            ],
            [
                'topic' => 'Programming & Data Structures',
                'text' => "Which of the following array methods combines two arrays?",
                'options' => ['concat', 'Combine', 'Join', 'Split'],
                'answer' => 0, // A
                'explanation' => "concat() combines arrays.",
            ],
            [
                'topic' => 'Mobile Application Development',
                'text' => "Data downloaded to devices is done by",
                'options' => ['Event', 'File', 'Broadcast Receivers', 'Fragment'],
                'answer' => 2, // C
                'explanation' => "Broadcast Receivers handle downloads in Android.",
            ],
            [
                'topic' => 'Computer Hardware & Peripherals',
                'text' => "Which of the following video connectors has an analog variety and a digital variety?",
                'options' => ['HDMI', 'VGA', 'DisplayPort', 'DVI'],
                'answer' => 3, // D
                'explanation' => "DVI has analog (DVI-A), digital (DVI-D), and integrated (DVI-I) varieties.",
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "Determine the service that converts a Learning Domain name to an IP address.",
                'options' => ['DNS', 'NFS', 'NIS', 'SMB'],
                'answer' => 0, // A
                'explanation' => "DNS resolves names to IPs.",
            ],
            [
                'topic' => 'Operating Systems & Administration',
                'text' => "Which commands will display the amount of disk space each file in the current directory consumes?",
                'options' => ['ls -l', 'du', 'ls -a', 'ls -la'],
                'answer' => 1, // B
                'explanation' => "du shows disk usage.",
            ],
            [
                'topic' => 'Mobile Application Development',
                'text' => "What annotation is valid in the place of ? mark in the fragment of code shown below?\n\ninterface Test {\n    ? (\"SELECT * FROM test WHERE id=(id)\")\n    suspend fun getTest(id: UUID): Test\n}",
                'options' => ['@Insert', '@Query', '@Update', '@Select'],
                'answer' => 1, // B
                'explanation' => "@Query is used for custom SQL queries.",
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "Which of the following is not an OOPS idea?",
                'options' => ['Polymorphism', 'Encapsulation', 'Exception', 'Abstraction'],
                'answer' => 2, // C
                'explanation' => "Exception is not one of the four OOP pillars.",
            ],
            [
                'topic' => 'Web Development',
                'text' => "Which one of the following is a CSS class selector?",
                'options' => ['div[code]', '#code', '.code', ':code'],
                'answer' => 2, // C
                'explanation' => ".code selects elements with class=\"code\".",
            ],
            [
                'topic' => 'Web Development',
                'text' => "Which of the following statements would alter the style of an anchor element when the mouse is moved over it?",
                'options' => ['a:link', 'a:hover', 'a:mouseover', 'a:beforeclick'],
                'answer' => 1, // B
                'explanation' => "a:hover applies when the mouse hovers over a link.",
            ],
            [
                'topic' => 'Web Development',
                'text' => "______ is an attribute specifying a blue background of an element.",
                'options' => ['`style="background-color:blue"`', 'bgcolor=#000000', 'bgcolor=blue', 'background="blue"'],
                'answer' => 0, // A
                'explanation' => "Correct CSS inline style.",
            ],
            [
                'topic' => 'Software Engineering & Quality',
                'text' => "Which one of the following model is not used for improving quality in software development projects and project management?",
                'options' => ['CMMI', 'Myers-Briggs Type Indicator', 'Project management maturity models', 'Software Quality Function Deployment'],
                'answer' => 1, // B
                'explanation' => "MBTI is a personality assessment, not a software quality model.",
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "Which of the following is true when you analyze relationship between superclass and subclasses?",
                'options' => ['Every object of superclass is also object of subclass', 'Subclass cannot invoke superclass constructor', 'Superclass method can be overridden in subclass', 'Subclass can access non-private members'],
                'answer' => 2, // C
                'explanation' => "Superclass methods can be overridden in subclasses.",
            ],
            [
                'topic' => 'System & Network Security',
                'text' => "If your college prohibits using any anti-virus program other than the one they provide... what type of policy is this?",
                'options' => ['Issue-specific policy', 'System-specific policy', 'Program security policy', 'General security policy'],
                'answer' => 1, // B
                'explanation' => "System-specific policy addresses specific systems.",
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "You can use the ______ modifier to prevent the data and methods from being accessed by non-subclasses from a different package.",
                'options' => ['Protected', 'Final', 'Super', 'Public'],
                'answer' => 0, // A
                'explanation' => "protected allows access to subclasses in other packages.",
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "One of the following is a reason that the Ethernet protocol uses physical addresses?",
                'options' => ['Uniquely identifies devices at layer 2', 'Allows node to decide remote/local', 'Creates differentiation', 'Defines logical address scheme'],
                'answer' => 0, // A
                'explanation' => "MAC addresses uniquely identify devices at Layer 2.",
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "Which statement explains Java identifier correctly?",
                'options' => ['Must begin with letter, non-English letter, digit, underscore, or dollar', 'Can contain only letters, digits, underscores, dollar', 'Cannot be reserved keyword', 'Cannot be public or private'],
                'answer' => 2, // C
                'explanation' => "Identifiers cannot be reserved keywords.",
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "How MAC addresses are learned and associated to the switch port?",
                'options' => ['Port listen/learning', 'Destination MAC learning', 'Frame type learning', 'Source MAC learning'],
                'answer' => 3, // D
                'explanation' => "Switches learn from the source MAC of incoming frames.",
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "Which of the following class serves as the superclass for all exception type classes?",
                'options' => ['RuntimeExceptions', 'String', 'Throwable', 'Catchable'],
                'answer' => 2, // C
                'explanation' => "Throwable is the root of the exception hierarchy.",
            ],
            [
                'topic' => 'Mobile Application Development',
                'text' => "If you play music as a background (service), which of the following is not a state in the service lifecycle?",
                'options' => ['Running', 'Destroyed', 'Start', 'Paused'],
                'answer' => 3, // D
                'explanation' => "Paused is an Activity state, not a Service state.",
            ],
            [
                'topic' => 'Database Systems',
                'text' => "______ represents a real-world object or concept from the mini-world...",
                'options' => ['Attribute', 'Learning Domain', 'Relationship', 'Entity'],
                'answer' => 3, // D
                'explanation' => "Entity represents a real-world object.",
            ],
            [
                'topic' => 'System & Network Security',
                'text' => "All of the following are protection techniques against SQL injection, except",
                'options' => ['Function security', 'Parameterized statements', 'Input validation', 'Database fingerprinting'],
                'answer' => 3, // D
                'explanation' => "Fingerprinting is attacker reconnaissance, not protection.",
            ],
            [
                'topic' => 'Software Engineering & OOP',
                'text' => "______ is the concept of defining real world objects in terms of classes or interfaces.",
                'options' => ['Polymorphism', 'Encapsulation', 'Inheritance', 'Abstraction'],
                'answer' => 3, // D
                'explanation' => "Abstraction models real-world objects as classes.",
            ],
            [
                'topic' => 'Programming Fundamentals',
                'text' => "Which of the following keywords provide iterative control flow?",
                'options' => ['switch statement', 'for', 'break', 'if statement'],
                'answer' => 1, // B
                'explanation' => "for is an iterative/looping construct.",
            ],
            [
                'topic' => 'System & Network Security',
                'text' => "Select the ultimate goal of risk identification.",
                'options' => ['Identify and inventory asset', 'Classify and prioritize assets', 'Specify vulnerabilities', 'Identify and prioritize assets'],
                'answer' => 3, // D
                'explanation' => "Identify and prioritize assets.",
            ],
            [
                'topic' => 'System & Database Security',
                'text' => "If the query DROP DATABASE Student is executed without appropriate authorization, what kind of threat it causes?",
                'options' => ['Loss of integrity', 'Loss of Authorization', 'Loss of confidentiality', 'Loss of accountability'],
                'answer' => 0, // A
                'explanation' => "Data destruction results in loss of integrity.",
            ],
            [
                'topic' => 'Operating Systems & Administration',
                'text' => "What command may be used to alter the default permissions for files and directories when they are created?",
                'options' => ['Chown', 'Umask', 'Chmod', 'Chgrp'],
                'answer' => 1, // B
                'explanation' => "umask sets the default permission mask.",
            ],
            [
                'topic' => 'Computer Networks & Media',
                'text' => "Which fiber optic standard utilizes a 50 micron core?",
                'options' => ['STP', 'Multi-mode', 'UTP', 'Single-mode'],
                'answer' => 1, // B
                'explanation' => "Multi-mode fiber uses 50 or 62.5 micron core.",
            ],
            [
                'topic' => 'Computer Hardware & Storage',
                'text' => "You are choosing an optical drive format for a client. Which optical disc format supports a data capacity of 25 GB?",
                'options' => ['Double-sided, double-layer DVD+R', 'Double-sided, single-layer DVD+R', 'Single-sided, single-layer Blu-ray Disc', 'Double-sided, single-layer DVD-R'],
                'answer' => 2, // C
                'explanation' => "Single-layer Blu-ray = 25 GB.",
            ],
            [
                'topic' => 'Computer Networks & IPv6',
                'text' => "Which of the following is not a valid Network-ID among the new subnets if borrow 2 bits from 2001:DB8:CAFE:/48 which is into /50?",
                'options' => ['2001:DB8:CAFE:8000:/50', '2001:DB8:CAFE:2000:/50', '2001:DB8:CAFE:4000:/50', '2001:DB8:CAFE:/50'],
                'answer' => 3, // D
                'explanation' => "Missing the borrowed bits makes it invalid.",
            ],
            [
                'topic' => 'Software Engineering & Architecture',
                'text' => "Based on object-oriented application, which one of the following is a part of the notation of object-oriented design, used to show the allocation of processes to processors...",
                'options' => ['real-time process', 'process architecture', 'process diagram', 'reactive process'],
                'answer' => 1, // B
                'explanation' => "Process architecture maps processes to processors.",
            ],
            [
                'topic' => 'Web Development & Protocols',
                'text' => "Why Cookies should be transferred before a web page's?",
                'options' => ['Sensitive data', 'Determine document structure', 'Sent as part of body', 'Sent as part of headers'],
                'answer' => 3, // D
                'explanation' => "Cookies are HTTP headers, sent before the body.",
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "What holds true for logical and physical topologies?",
                'options' => ['Logical describes how network moves information', 'Physical shows IP addressing', 'Both are the same', 'Physical focuses on frame transfer'],
                'answer' => 0, // A
                'explanation' => "Logical topology describes data flow.",
            ],
            [
                'topic' => 'System & Network Security',
                'text' => "Which of the following statement is wrong about information security?",
                'options' => ['warm replicate or clone themselves through infection', 'Worms and viruses characterize a threat', 'Goal is to reduce risk', 'Password crack is a threat'],
                'answer' => 0, // A
                'explanation' => "\"warm\" is a typo; statement is inaccurate.",
            ],
            [
                'topic' => 'IT Project Management',
                'text' => "Project management software helps you develop a ______, which serves as a basis for creating Gantt charts...",
                'options' => ['work breakdown structure', 'project plan', 'schedule', 'deliverable'],
                'answer' => 0, // A
                'explanation' => "WBS is the foundation for Gantt charts.",
            ],
            [
                'topic' => 'Operating Systems & Administration',
                'text' => "Which command is employed to create Linux file systems?",
                'options' => ['mkfs', 'mount', 'fdisk', 'fsck'],
                'answer' => 0, // A
                'explanation' => "mkfs = make filesystem.",
            ],
            [
                'topic' => 'Software Engineering & Methodology',
                'text' => "______ a project management methodology uses an iterative software development process that focuses on team productivity...",
                'options' => ['Tracking Gantt chart', 'RTM', 'RUP framework', 'TOC'],
                'answer' => 2, // C
                'explanation' => "RUP = Rational Unified Process.",
            ],
            [
                'topic' => 'Computer Hardware & Troubleshooting',
                'text' => "You have been troubleshooting a laptop for an hour and have established a theory of probable cause. What is the next step?",
                'options' => ['Test the theory', 'Verify full functionality', 'Establish plan of action', 'Document findings'],
                'answer' => 0, // A
                'explanation' => "Test the theory to confirm the cause.",
            ],
            [
                'topic' => 'Programming & Data Structures',
                'text' => "______ is a built in function that return lower bound of an array.",
                'options' => ['BRbound()', 'Lowbound()', 'LRbound()', 'Lbound()'],
                'answer' => 3, // D
                'explanation' => "LBound() returns the lower bound.",
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "To view the MAC address table, which command can be used?",
                'options' => ['show cam table', 'show mac table', 'show mac', 'show mac address-table'],
                'answer' => 3, // D
                'explanation' => "show mac address-table is the correct Cisco command.",
            ],
            [
                'topic' => 'Computer Hardware & Architecture',
                'text' => "Which computer component contains all the necessary circuitry for other components or devices to communicate?",
                'options' => ['Motherboard', 'RAM', 'Expansion bus', 'CPU'],
                'answer' => 0, // A
                'explanation' => "The motherboard contains communication circuitry.",
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "What conclusions can you draw about the interface or node from the following exhibit?\n\nFastEthernet0/1 is down, line protocol is down (disabled)",
                'options' => ['Interface is shut down', 'Cable is disconnected', 'Half-duplex', 'Operating nominally'],
                'answer' => 0, // A
                'explanation' => "\"(disabled)\" indicates the interface is administratively shut down.",
            ],
            [
                'topic' => 'Database Systems',
                'text' => "Which SQL statement enforces referential integrity during physical database design?",
                'options' => ['ID CHAR(90) NOT NULL', 'FOREIGN KEY (ID) REFERENCES Table_name(ID)', 'PRIMARY KEY (ID)', 'UNIQUE (ID)'],
                'answer' => 1, // B
                'explanation' => "FOREIGN KEY enforces referential integrity.",
            ],
            [
                'topic' => 'Database Systems',
                'text' => "A mapping cardinality where an entity A is associated with at most one entity in B and an entity in B can be associated with any number of entities in A.",
                'options' => ['ONE TO MANY', 'ONE TO ONE', 'MANY TO ONE', 'MANY TO MANY'],
                'answer' => 0, // A
                'explanation' => "One-to-many: one B linked to many A.",
            ],
            [
                'topic' => 'Web Development & PHP',
                'text' => "Examine the following piece of code, login page, what function will be valid in place of the ? symbol?\n\n\$SQL = \"SELECT * FROM users WHERE username = \$uname AND password = md5(\$pword)\";\n\$result = mysql_query(\$SQL);\n\$rows = ?(\$result);",
                'options' => ['mysql_field_flags()', 'mysql_num_rows()', 'mysql_fetch_row()', 'mysql_num_fields()'],
                'answer' => 1, // B
                'explanation' => "mysql_num_rows() counts result rows.",
            ],
            [
                'topic' => 'Cryptography & Security',
                'text' => "By applying permutation (53421) and substitution by 3 characters away from current character, the string \"LETUSMEETENTOTO\" becomes",
                'options' => ['OTOTNETEEMSUTEL', 'QWWRRPHWHHOHXWV', 'VWXHOHHWHPRRWWQ', 'STUELEETEMOOTTN'],
                'answer' => 1, // B
                'explanation' => "Permutation + Caesar shift yields QWWRRPHWHHOHXWV.",
            ],
            [
                'topic' => 'Mobile Application Development',
                'text' => "______ is embedded in android by default and used to perform storing, manipulating, or retrieving operations on android devices",
                'options' => ['SQLite', 'MySQL', 'Oracle', 'MongoDB'],
                'answer' => 0, // A
                'explanation' => "SQLite is Android's embedded database.",
            ],
            [
                'topic' => 'Cryptography & Security',
                'text' => "Suppose RSA system, if the system chooses the two prime numbers as p = 2 and q = 5, which of the following statement is true?",
                'options' => ['C=7 → M=4', 'Public key {3,10}', 'Private key {5,10}', 'M=4 → C=7'],
                'answer' => 3, // D
                'explanation' => "RSA example: M=4 encrypts to C=7.",
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "It's possible to have several methods with the same name that each operate on different type or numbers of arguments. This feature is called method",
                'options' => ['expression', 'overloading', 'overflow', 'activation'],
                'answer' => 1, // B
                'explanation' => "Method overloading = same name, different parameters.",
            ],
            [
                'topic' => 'IT Project Management',
                'text' => "______ is a method of scheduling that considers limitation resources when creating a project schedule and includes buffers...",
                'options' => ['Scrum', 'Critical chain scheduling', 'Critical path analysis', 'Parkinson\'s Law'],
                'answer' => 1, // B
                'explanation' => "Critical chain includes resource buffers.",
            ],
            [
                'topic' => 'Mobile Application Development',
                'text' => "______ initializes app-wide resources.",
                'options' => ['Activity', 'activity_main.xml', 'MainActivity', 'AndroidManifest.xml'],
                'answer' => 3, // D
                'explanation' => "AndroidManifest.xml declares app-wide settings.",
            ],
            [
                'topic' => 'Operating Systems & Administration',
                'text' => "The correct command used in Unix operating system to perform a backup is",
                'options' => ['zip', 'cpio', 'backup', 'gzip'],
                'answer' => 1, // B
                'explanation' => "cpio is a traditional Unix backup utility.",
            ],
            [
                'topic' => 'Web Development',
                'text' => "Which HTML element should be used to create a more structured layout?",
                'options' => ['`<div>`', '`<table>`', '`<form>`', '`<p>`'],
                'answer' => 0, // A
                'explanation' => "`<div>` is a block container for layout.",
            ],
        ];

        // 6. Idempotent Question & Option Insertion in Transaction
        DB::beginTransaction();
        try {
            // Drop previous question set for this exam
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $order = 1;
            $labels = ['a', 'b', 'c', 'd'];

            foreach ($questions as $q) {
                $topicId = $getTopicId($q['topic']);
                $correctIdx = $q['answer'];
                $correctText = $q['options'][$correctIdx];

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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for IT Exit Exam 2023 (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

