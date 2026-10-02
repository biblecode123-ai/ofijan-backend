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
                'options' => [
                    'On the local network, the host is unable to exchange messages',
                    'No effect is felt on communication',
                    'The host is able to connect with hosts on its local network, but not with hosts on other networks',
                    'The host is able to communicate with hosts on distant networks, but not with hosts on the local network',
                ],
                'answer' => 2, // C
                'explanation' => "The default gateway is used to route traffic to remote networks. If it is misconfigured, the host can still communicate with devices on its own local subnet (via ARP/MAC), but it cannot reach hosts on other networks because it doesn't know where to send packets destined outside its subnet.",
            ],
            [
                'topic' => 'Computer Networks',
                'text' => 'What dynamic routing protocol has the least amount of overhead?',
                'options' => ['BGP', 'RIP', 'EIGRP', 'OSPF'],
                'answer' => 1, // B
                'explanation' => "RIP (Routing Information Protocol) is a distance-vector protocol that periodically broadcasts its entire routing table, but its simplicity means it has relatively low processing overhead compared to link-state protocols like OSPF or EIGRP. (Note: RIP's overhead is low in terms of CPU/memory, though it generates periodic broadcast traffic.)",
            ],
            [
                'topic' => 'Operating Systems & Administration',
                'text' => 'Which command can be used on a Windows host to display the routing table?',
                'options' => ['show ip route', 'tracert', 'netstat -r', 'netstat -s'],
                'answer' => 2, // C
                'explanation' => '`netstat -r` displays the routing table on a Windows host. `show ip route` is a Cisco IOS command, `tracert` traces a route, and `netstat -s` shows per-protocol statistics.',
            ],
            [
                'topic' => 'Software Engineering',
                'text' => 'Which one of the following is the benefit of object-oriented development?',
                'options' => [
                    'Leads to systems that are less resilient to change',
                    'Appeals to the working of human cognition',
                    'Increase development risk',
                    'Reduce reusability of software components',
                ],
                'answer' => 1, // B
                'explanation' => 'Object-oriented development models the real world through objects, which appeals to human cognition and makes systems easier to understand, maintain, and extend. It also increases reusability (not reduces), decreases risk, and improves resilience to change.',
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "What command will enable you to view the router's active NAT translations?",
                'options' => [
                    'Router#show translations nat',
                    'Router#show nat translations',
                    'Router#show ip nat translations',
                    'Router#debug ip nat translations',
                ],
                'answer' => 2, // C
                'explanation' => '`Router#show ip nat translations` displays the active NAT translations table on a Cisco router. The other options have incorrect syntax.',
            ],
            [
                'topic' => 'Internet Standards & Protocols',
                'text' => 'Which Internet standard organization is responsible for the overall management and development of Internet standards?',
                'options' => ['IEEE', 'IRTF', 'IAB', 'ISO'],
                'answer' => 2, // C
                'explanation' => 'The IAB (Internet Architecture Board) provides architectural oversight and overall management of Internet standards development. The IETF does the actual standards work, IRTF handles research, IEEE and ISO are separate standards bodies.',
            ],
            [
                'topic' => 'Computer Hardware & Troubleshooting',
                'text' => 'What is the most common reason for an unexpected reboot?',
                'options' => ['Memory leak', 'ESD damage', 'RFI', 'Overheating'],
                'answer' => 3, // D
                'explanation' => 'Overheating is the most common cause of unexpected reboots. When a CPU or other component gets too hot, the system shuts down or reboots to prevent damage.',
            ],
            [
                'topic' => 'Database Systems',
                'text' => 'The aim of query optimization is',
                'options' => [
                    'query cannot be optimized',
                    'to check that the query is syntactically and semantically correct',
                    'to transform a query written in a high-level language (SQL) into a low-level language (the relational algebra)',
                    'to choose an efficient execution strategy that minimizes resource usage.',
                ],
                'answer' => 3, // D
                'explanation' => 'Query optimization aims to find the most efficient execution plan for a query, minimizing resource usage (CPU, I/O, memory) while producing correct results.',
            ],
            [
                'topic' => 'Database Systems',
                'text' => 'A tuple takes a ______ value when a record does not have a value for it.',
                'options' => ['Not Applicable', 'Null', 'Unknown', 'Zero'],
                'answer' => 1, // B
                'explanation' => 'In relational databases, NULL represents a missing or unknown value for an attribute in a tuple.',
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => 'Which of these two characteristics of object-oriented programming are the same?',
                'options' => [
                    'Encapsulation and Abstraction',
                    'Inheritance and Encapsulation features are the same',
                    'Encapsulation and Polymorphism features are the same',
                    'Abstraction and Polymorphism features are the same',
                ],
                'answer' => 0, // A
                'explanation' => 'Encapsulation and Abstraction are closely related concepts — both hide implementation details. Encapsulation bundles data and methods while hiding internal state; abstraction hides complex implementation behind a simplified interface. They are often considered two sides of the same coin.',
            ],
            [
                'topic' => 'System & Network Security',
                'text' => 'Which firewall is the most popular on Linux?',
                'options' => ['ipfw', 'ipchains', 'iptables', 'pf'],
                'answer' => 2, // C
                'explanation' => '`iptables` is the most widely used firewall utility on Linux. ipfw is used on FreeBSD, pf on OpenBSD, and ipchains is an older deprecated Linux tool.',
            ],
            [
                'topic' => 'System & Network Security',
                'text' => "______ is a set of instructions that cause a site's security policy to be violated.",
                'options' => ['Virus', 'Worm', 'Adware', 'Malicious logic'],
                'answer' => 3, // D
                'explanation' => 'Malicious logic (malware) is a general term for any set of instructions that causes a security policy to be violated. Viruses, worms, and adware are all specific types of malicious logic.',
            ],
            [
                'topic' => 'Web Development',
                'text' => "Choose the correct option to display list of an item as shown below:\n\niii. Candy\niv. Chocolate\nv. Ice cream",
                'options' => [
                    '<ol start=3><li>Candy</li><li>Chocolate</li><li>Ice cream</li></ol>',
                    '<ul type="i"><li value=3> Candy</li><li>Chocolate</li><li>Ice cream</li></ul>',
                    '<ol type="i"><li value=3> Candy</li><li>Chocolate</li><li>Ice cream</li></ol>',
                    '<ul type="i" start=3><li>Candy</li><li>Chocolate</li><li>Ice cream</li></ul>',
                ],
                'answer' => 2, // C
                'explanation' => '<ol type="i"> creates a lowercase Roman numeral ordered list. The value=3 attribute on the first <li> starts numbering at iii. Option A uses start=3 which would give Arabic numerals (3, 4, 5) unless type is specified.',
            ],
            [
                'topic' => 'Web Development',
                'text' => 'When looking from the outside edge of an HTML element and moving to inside the edge, what order does the padding, margin, and border occur in?',
                'options' => [
                    'padding, border, margin',
                    'border, padding, margin',
                    'margin, border, padding',
                    'margin, padding, border',
                ],
                'answer' => 2, // C
                'explanation' => 'From outside to inside: margin (outermost) → border → padding → content. So the order is margin, border, padding.',
            ],
            [
                'topic' => 'Computer Networks',
                'text' => 'After renaming VLAN 3, you wish to now double-check your changes. How will you validate the name change using a command?',
                'options' => [
                    'Switch#show interface vlan 3',
                    'Switch#show run',
                    'Switch#show vlans',
                    'Switch#show vlan id 3',
                ],
                'answer' => 3, // D
                'explanation' => '`show vlan id 3` displays detailed information about VLAN 3, including its name. `show run` shows the running configuration but is not VLAN-specific.',
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "What will be the output of the following program when the button is clicked?\n\n```vb\nPrivate Sub btnDisplay_Click(...) Handles btnDisplay.Click\n    Dim number As Double = 3\n    DoubleAndSquare(number)\n    txtBox.Text = CStr(number)\nEnd Sub\n\nSub DoubleAndSquare(ByRef myVar As Double)\n    myVar = myVar + myVar\n    myVar = myVar * myVar\nEnd Sub\n```",
                'options' => ['3', '6', '36', '0'],
                'answer' => 2, // C
                'explanation' => '`ByRef` passes the variable by reference, so changes affect the original. `myVar = 3 + 3 = 6`, then `myVar = 6 * 6 = 36`. The output is 36.',
            ],
            [
                'topic' => 'Programming & GUI Development',
                'text' => 'The default property for a text box control is',
                'options' => ['Enable', 'Text', 'Password char', 'Multiline'],
                'answer' => 1, // B
                'explanation' => 'The default property for a TextBox control in Visual Basic is `Text`, which holds the displayed content.',
            ],
            [
                'topic' => 'Operating Systems & Concurrency',
                'text' => '______ refers a property of computer to run several operation simultaneously and possible as computers await response of each other.',
                'options' => ['Recovery', 'Backup', 'Deadlock', 'Concurrency'],
                'answer' => 3, // D
                'explanation' => "Concurrency is the ability of a system to run multiple operations simultaneously, with processes potentially waiting for each other's responses.",
            ],
            [
                'topic' => 'Software Engineering & OOP',
                'text' => 'On the darker side of object-oriented design, which of the following risk or issue must not be considered?',
                'options' => [
                    'Encumbrance of classes',
                    'Users experience',
                    'Paging behavior of running applications',
                    'Dynamic allocation and destruction of objects.',
                ],
                'answer' => 1, // B
                'explanation' => 'User experience is not a "dark side" risk of object-oriented design. The other options (class encumbrance, paging behavior, dynamic allocation/destruction) are technical risks associated with OO design.',
            ],
            [
                'topic' => 'Web Development & PHP',
                'text' => "The output of the following PHP code will be:\n\n```php\n\$user = array(\"Apple\",\"Banana\",\"Mango\",\"Orange\");\nfor (\$x=0; \$x<count(\$user); \$x++) {\n    if (\$user[\$x] == \"Mango\") continue;\n    printf(\$user[\$x]);\n}\n```",
                'options' => ['Mango', 'AppleBananaOrange', 'MangoOrange', 'AppleBanana'],
                'answer' => 1, // B
                'explanation' => 'The loop iterates through all elements. When it encounters "Mango", `continue` skips printing it. So it prints Apple, Banana, and Orange — resulting in "AppleBananaOrange".',
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => 'Which of the following is a valid Visual Basic conditional statement?',
                'options' => [
                    '(2 < n) Or (n < 5)',
                    '2 < n Or 5',
                    '2 < n Or < 5',
                    '2 < n < 5',
                ],
                'answer' => 0, // A
                'explanation' => 'Option A uses proper Boolean logic with parentheses and comparison operators. The others have syntax errors.',
            ],
            [
                'topic' => 'Programming & GUI Development',
                'text' => 'The Properties window plays an important role in the development of Visual Basic applications. It is mainly used',
                'options' => [
                    'to change how objects look and feel.',
                    'to allow the developer to graphically design program components.',
                    'when opening programs stored on a hard drive.',
                    'to set program related options like Program Name, Program Location, etc.',
                ],
                'answer' => 0, // A
                'explanation' => 'The Properties window is used to set properties of controls (color, size, text, etc.) that determine how objects look and behave.',
            ],
            [
                'topic' => 'IT Project Management',
                'text' => 'Project portfolio management addresses ______ goals of an organization, while project management addresses ______ goals.',
                'options' => [
                    'tactical, strategic',
                    'external, internal',
                    'internal, external',
                    'strategic, tactical',
                ],
                'answer' => 3, // D
                'explanation' => 'Project portfolio management addresses strategic goals (aligning projects with business strategy), while project management addresses tactical goals (executing individual projects).',
            ],
            [
                'topic' => 'Database Systems',
                'text' => 'Based on the schema Branch (branchNo, street, city, postcode) PropertyForRent (propertyNo, street, city, postcode, type, rooms, rent, branchNo) List all cities where there is both a branch office and at least one property for rent.',
                'options' => [
                    'π_city (Branch) ∪ π_city (PropertyForRent)',
                    'π_city (Branch) − π_city (PropertyForRent)',
                    'π_city (Branch) ⋈ π_city (PropertyForRent)',
                    'π_city (Branch) ∩ π_city (PropertyForRent)',
                ],
                'answer' => 3, // D
                'explanation' => 'Intersection (∩) returns cities that appear in both relations — cities with both a branch office and at least one property for rent.',
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "Considering the following Java code, choose the code execution result?\n\n```java\nclass newthread implements Runnable {\n    Thread t;\n    newthread() {\n        t = new Thread(this, \"Advanced Programing\");\n        t.start();\n    }\n}\nclass multithread_programing {\n    public static void main(String args[]) {\n        new newthread();\n    }\n}\n```",
                'options' => [
                    'Runtime Error',
                    'Compilation Error',
                    'Thread[My Thread,5,main]',
                    'Advanced Programming',
                ],
                'answer' => 1, // B
                'explanation' => 'The code has a compilation error — the `newthread` class implements `Runnable` but does not define the required `run()` method.',
            ],
            [
                'topic' => 'Database Systems',
                'text' => 'One of the following is the correct sequence of System Log Records.',
                'options' => [
                    'Start, Write or Read, End, Commit, Rollback',
                    'Start, Write or Read, End, Rollback, Commit',
                    'Start, Write, Read, Commit, Abort',
                    'Start, Read, Write, Commit, Abort',
                ],
                'answer' => 0, // A
                'explanation' => 'The correct sequence in a system log for a transaction is: Start → Write/Read operations → End → Commit (if successful) or Rollback (if failed). Option A shows the correct order with Commit before Rollback as alternatives.',
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "What will be the output of the following program when the button is clicked?\n\n```vb\nPrivate Sub btnDisplay_Click(...) Handles btnDisplay.Click\n    Dim word, result As String\n    word = \"Ethiopia\"\n    result = Rotate(word)\n    result = Rotate(result & word)\n    result = Rotate(result)\n    txtBox.Text = result\nEnd Sub\n\nFunction Rotate(ByVal var As String) As String\n    Dim varlength As Integer\n    varlength = var.Length\n    Return var.Substring(1) & var.Substring(0, 1)\nEnd Function\n```",
                'options' => [
                    'Ethiopia',
                    'EthiopiaEthiopia',
                    'hiopiaEt',
                    'iopiaEthiopia',
                ],
                'answer' => 3, // D
                'explanation' => 'The function Rotate shifts the first character of the string to the end sequentially through the nested calls.',
            ],
            [
                'topic' => 'Software Engineering',
                'text' => 'Complexity of software systems often exceeds the human intellectual capacity and fundamental limiting factors of human cognition; we can address these constraints through the use of',
                'options' => ['decomposition', 'an object', 'hierarchy', 'abstraction'],
                'answer' => 3, // D
                'explanation' => 'Abstraction allows us to manage complexity by hiding unnecessary details and focusing on essential aspects, making complex systems intellectually manageable.',
            ],
            [
                'topic' => 'Database Systems',
                'text' => '______ is a mathematical operation that returns rows that appear in both relations.',
                'options' => ['Set difference', 'Intersection', 'Union', 'Select'],
                'answer' => 1, // B
                'explanation' => 'Intersection returns tuples that appear in both relations.',
            ],
            [
                'topic' => 'Database Systems',
                'text' => 'For an Entity set Citizen, an attribute name Address consists of Street-number, City, and Region. Such kind of attribute in a database is known as',
                'options' => [
                    'Multi-Valued Attribute',
                    'Composite Attribute',
                    'Complex Attribute',
                    'Derived Attribute',
                ],
                'answer' => 1, // B
                'explanation' => 'A composite attribute can be divided into sub-parts (Street-number, City, Region).',
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => 'What is the correct statement when declaring and assigning the value of 100 to an Integer variable called num?',
                'options' => [
                    'Dim num = Int(100)',
                    'num = 100',
                    'Dim num As Integer = 100',
                    'Dim num = 10',
                ],
                'answer' => 2, // C
                'explanation' => '`Dim num As Integer = 100` correctly declares an Integer variable and assigns 100. Option B doesn\'t declare the variable.',
            ],
            [
                'topic' => 'E-Commerce & Web Applications',
                'text' => 'Which of the following is not e-commerce applications?',
                'options' => ['Durpal e-commerce', 'CubeCart', 'Wordpress', 'Magento'],
                'answer' => 2, // C
                'explanation' => 'WordPress is a content management system (CMS), not specifically an e-commerce application. Drupal, CubeCart, and Magento are e-commerce platforms.',
            ],
            [
                'topic' => 'System & Network Security',
                'text' => 'A certificate Authority signs the digital certificate with ______.',
                'options' => [
                    'Its Own public key',
                    'Its Own private key',
                    "User's private key",
                    "User's public key",
                ],
                'answer' => 1, // B
                'explanation' => "The CA signs the digital certificate with its own private key. Anyone can verify the signature using the CA's public key.",
            ],
            [
                'topic' => 'Web Development & JavaScript',
                'text' => 'What will be the possible built-in functions to be used to checking the age value to be numeric and greater than 18 and displays an alert message "Not eligible to vote" if any of the above mentioned validations are false?',
                'options' => [
                    'alert(), isNumeric(), isNull(), parsley()',
                    'alert(), document.write(), isNull(), parsley()',
                    'alert(), isNaN(), parsley()',
                    'alert(), document.write(), isNaN()',
                ],
                'answer' => 2, // C
                'explanation' => '`alert()` displays the message, `isNaN()` checks if a value is not a number, and `parsley()` (or `parseInt()`) parses the value. This combination validates numeric input.',
            ],
            [
                'topic' => 'Web Development',
                'text' => "Use CSS specificity mechanism to the style that determine what color is applied to p element:\n\n```css\np.message {color: green;}\n#home #warning p.message {color: yellow;}\nbody#home div#warning p.message {color: blue;}\n#warning p.message {color: white;}\n```",
                'options' => ['Black', 'Yellow', 'Green', 'Blue'],
                'answer' => 3, // D
                'explanation' => "Specificity calculation:\n- p.message = 0,0,1,1 (1 class, 1 element)\n- #home #warning p.message = 0,2,1,1 (2 IDs, 1 class, 1 element)\n- body#home div#warning p.message = 0,2,1,3 (2 IDs, 1 class, 3 elements)\n- #warning p.message = 0,1,1,1 (1 ID, 1 class, 1 element)\n\nThe highest specificity is body#home div#warning p.message (0,2,1,3) → blue.",
            ],
            [
                'topic' => 'Web Development',
                'text' => 'Which property is used to make the text bold?',
                'options' => ['font-weight:bold', 'style:bold', 'font-style:bold', 'fontb'],
                'answer' => 0, // A
                'explanation' => '`font-weight: bold` makes text bold in CSS.',
            ],
            [
                'topic' => 'Computer Networks',
                'text' => 'You want to send traffic from 192.168.1.0/24 and 192.168.2.0/24 to the target address 198.43.23.2. How can you achieve this with a single route statement without affecting other networks?',
                'options' => [
                    'Router(config)#ip route 192.168.0.0 255.255.0.240 198.43.23.2',
                    'Router(config)#ip route 192.168.0.0 255.255.0.0 198.43.23.2',
                    'Router(config)#ip route 192.168.0.0 255.255.255.0 198.43.23.2',
                    'Router(config)#ip route 192.168.0.0 255.255.240.0 198.43.23.2',
                ],
                'answer' => 1, // B
                'explanation' => '`192.168.0.0 255.255.0.0` covers 192.168.0.0 through 192.168.255.255, which includes both 192.168.1.0/24 and 192.168.2.0/24. The mask 255.255.0.0 = /16.',
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "Exactly why it's advised against using VLAN 1?",
                'options' => [
                    'It cannot be routed via an SVI',
                    "It shouldn't be used for security reasons",
                    'It is not a production VLAN',
                    'It cannot participate in VTP transfers',
                ],
                'answer' => 1, // B
                'explanation' => 'VLAN 1 is the default VLAN and all ports are members by default. Using it for production traffic is a security risk because any device plugged into an unused port can potentially access VLAN 1 traffic.',
            ],
            [
                'topic' => 'Programming & Multithreading',
                'text' => 'Which of the following method waits for the thread to terminate?',
                'options' => ['stop()', 'join()', 'isAlive()', 'sleep()'],
                'answer' => 1, // B
                'explanation' => '`join()` makes the calling thread wait until the specified thread terminates.',
            ],
            [
                'topic' => 'Operating Systems & Administration',
                'text' => '______ command is used for creating a new group.',
                'options' => ['groupadd', 'chgrp', 'chown', 'addgrp'],
                'answer' => 0, // A
                'explanation' => '`groupadd` creates a new group in Linux. `chgrp` changes group ownership, `chown` changes file owner.',
            ],
            [
                'topic' => 'Software Engineering & Analysis',
                'text' => '______ is a powerful tool of object-oriented analysis; and can be used to drive the process of classical analysis, behavior analysis, and Learning Domain analysis.',
                'options' => ['Documentation', 'Measurement', 'Scenarios', 'Hierarchy'],
                'answer' => 2, // C
                'explanation' => 'Scenarios (use cases) drive object-oriented analysis by describing how users interact with the system.',
            ],
            [
                'topic' => 'Computer Networks',
                'text' => 'Based on IEEE standard, how many bits is the OUI assigned?',
                'options' => ['22 bits', '48 bits', '24 bits', '6 bits'],
                'answer' => 2, // C
                'explanation' => 'The OUI (Organizationally Unique Identifier) is the first 24 bits of a MAC address, assigned by IEEE to manufacturers.',
            ],
            [
                'topic' => 'Computer Hardware & Troubleshooting',
                'text' => "When a user turns on their desktop computer, nothing appears on the screen. They hear three long beeps, followed by three short beeps and three long beeps. What should you do as a next step?",
                'options' => [
                    'Replace the motherboard',
                    'Replace the CPU',
                    'Replace the RAM',
                    "Look up the beep code on the manufacturer's website",
                ],
                'answer' => 3, // D
                'explanation' => 'Beep codes vary by BIOS manufacturer (AMI, Award, Phoenix). The correct first step is to look up the specific beep code pattern on the manufacturer\'s website to diagnose the issue.',
            ],
            [
                'topic' => 'Programming & Data Structures',
                'text' => 'Which of the following array methods combines two arrays?',
                'options' => ['concat', 'Combine', 'Join', 'Split'],
                'answer' => 0, // A
                'explanation' => '`concat()` in JavaScript combines two or more arrays.',
            ],
            [
                'topic' => 'Mobile Application Development',
                'text' => 'Data downloaded to devices is done by',
                'options' => ['Event', 'File', 'Broadcast Receivers', 'Fragment'],
                'answer' => 2, // C
                'explanation' => 'In Android, Broadcast Receivers handle data downloaded to devices and respond to system-wide broadcast announcements.',
            ],
            [
                'topic' => 'Computer Hardware & Peripherals',
                'text' => 'Which of the following video connectors has an analog variety and a digital variety?',
                'options' => ['HDMI', 'VGA', 'DisplayPort', 'DVI'],
                'answer' => 3, // D
                'explanation' => 'DVI has analog (DVI-A), digital (DVI-D), and integrated (DVI-I) varieties. HDMI and DisplayPort are digital-only; VGA is analog-only.',
            ],
            [
                'topic' => 'Computer Networks',
                'text' => 'Determine the service that converts a Learning Domain name to an IP address.',
                'options' => ['DNS', 'NFS', 'NIS', 'SMB'],
                'answer' => 0, // A
                'explanation' => 'DNS (Domain Name System) resolves domain names to IP addresses.',
            ],
            [
                'topic' => 'Operating Systems & Administration',
                'text' => 'Which commands will display the amount of disk space each file in the current directory consumes?',
                'options' => ['ls -l', 'du', 'ls -a', 'ls -la'],
                'answer' => 1, // B
                'explanation' => '`du` (disk usage) displays the amount of disk space used by files and directories.',
            ],
            [
                'topic' => 'Mobile Application Development',
                'text' => "What annotation is valid in the place of ? mark in the fragment of code shown below?\n\n```java\ninterface Test {\n    ? (\"SELECT * FROM test WHERE id=(id)\")\n    suspend fun getTest(id: UUID): Test\n}\n```",
                'options' => ['@Insert', '@Query', '@Update', '@Select'],
                'answer' => 1, // B
                'explanation' => '`@Query` is used in Room persistence library for custom SQL queries. `@Insert`, `@Update`, and `@Delete` are for other operations.',
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => 'Which of the following is not an OOPS idea?',
                'options' => ['Polymorphism', 'Encapsulation', 'Exception', 'Abstraction'],
                'answer' => 2, // C
                'explanation' => 'Exception handling is not one of the four pillars of OOP. The four pillars are Encapsulation, Abstraction, Inheritance, and Polymorphism.',
            ],
            [
                'topic' => 'Web Development',
                'text' => 'Which one of the following is a CSS class selector?',
                'options' => ['div[code]', '#code', '.code', ':code'],
                'answer' => 2, // C
                'explanation' => '`.code` is a class selector (matches elements with `class="code"`). `#code` is an ID selector.',
            ],
            [
                'topic' => 'Web Development',
                'text' => 'Which of the following statements would alter the style of an anchor element when the mouse is moved over it?',
                'options' => ['a:link', 'a:hover', 'a:mouseover', 'a:beforeclick'],
                'answer' => 1, // B
                'explanation' => '`a:hover` is the CSS pseudo-class that applies styles when the mouse hovers over a link.',
            ],
            [
                'topic' => 'Web Development',
                'text' => '______ is an attribute specifying a blue background of an element.',
                'options' => [
                    'style="background-color:blue"',
                    'bgcolor=#000000',
                    'bgcolor=blue',
                    'background="blue"',
                ],
                'answer' => 0, // A
                'explanation' => '`style="background-color:blue"` is the correct CSS inline style. `bgcolor` is deprecated in HTML.',
            ],
            [
                'topic' => 'Software Engineering & Quality',
                'text' => 'Which one of the following model is not used for improving quality in software development projects and project management?',
                'options' => [
                    'Capability Maturity Model Integration',
                    'Myers-Briggs Type Indicator',
                    'Project management maturity models',
                    'Software Quality Function Deployment',
                ],
                'answer' => 1, // B
                'explanation' => 'Myers-Briggs Type Indicator (MBTI) is a personality assessment tool, not a software quality or project management maturity model.',
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => 'Which of the following is true when you analyze relationship between superclass and subclasses?',
                'options' => [
                    "Every object of a superclass is also an object of that class's subclass. However, a superclass object is not an object of its class's subclasses",
                    'A subclass cannot invoke a constructor of its superclass by using the keyword super, followed by a set of parentheses containing the superclass constructor arguments. This must appear as the first statement in the subclass constructor\'s body.',
                    'A superclass method can be overridden in a subclass to declare an appropriate implementation for the subclass.',
                    'A subclass can access the members of its superclass, and it can also access non-private members.',
                ],
                'answer' => 2, // C
                'explanation' => 'A superclass method can be overridden in a subclass to provide a specific implementation.',
            ],
            [
                'topic' => 'System & Network Security',
                'text' => "If your college prohibits using any anti-virus program in your personal computers (or Laptops) other than the one they provide in order to use the college's local network, what type of policy is this?",
                'options' => [
                    'Issue-specific policy',
                    'System-specific policy',
                    'Program security policy',
                    'General security policy',
                ],
                'answer' => 1, // B
                'explanation' => 'A system-specific policy addresses specific systems or technologies (in this case, anti-virus software on personal computers connecting to the college network).',
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => 'You can use the ______ modifier to prevent the data and methods from being accessed by non-subclasses from a different package.',
                'options' => ['Protected', 'Final', 'Super', 'Public'],
                'answer' => 0, // A
                'explanation' => '`protected` members are accessible within the same package and by subclasses in other packages.',
            ],
            [
                'topic' => 'Computer Networks',
                'text' => 'One of the following is a reason that the Ethernet protocol uses physical addresses?',
                'options' => [
                    'It uniquely identifies devices at layer 2.',
                    'It allows the node to decide if the device is remote or local.',
                    'It creates a differentiation between layer 2 and layer 3 communications.',
                    'It defines a logical address scheme for devices.',
                ],
                'answer' => 0, // A
                'explanation' => 'MAC (physical) addresses uniquely identify devices at Layer 2 (Data Link Layer) of the OSI model.',
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => 'Which statement explains Java identifier correctly?',
                'options' => [
                    'A Java identifier must begin with a letter of the English alphabet, a non-English letter (such as α or π), digit, an underscore, or a dollar sign.',
                    'A Java identifier can contain only letters, digits, underscores, or dollar signs.',
                    'A Java identifier cannot be a reserved keyword, such as true, false or null.',
                    'A Java identifier cannot be one of the following values: public or private. These are primitive values, but they are reserved and cannot be used',
                ],
                'answer' => 2, // C
                'explanation' => 'Java identifiers cannot be reserved keywords like `true`, `false`, `null`, `public`, `private`, etc.',
            ],
            [
                'topic' => 'Computer Networks',
                'text' => 'How MAC addresses are learned and associated to the switch port?',
                'options' => [
                    'Port listen/learning',
                    'Destination MAC address learning',
                    'Frame type learning',
                    'Source MAC address learning',
                ],
                'answer' => 3, // D
                'explanation' => 'Switches learn MAC addresses by examining the source MAC address of incoming frames and associating it with the port on which the frame arrived.',
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => 'Which of the following class serves as the superclass for all exception type classes?',
                'options' => ['RuntimeExceptions', 'String', 'Throwable', 'Catchable'],
                'answer' => 2, // C
                'explanation' => '`Throwable` is the superclass of all errors and exceptions in Java. `Exception` and `Error` extend `Throwable`.',
            ],
            [
                'topic' => 'Mobile Application Development',
                'text' => 'If you play music as a background (service), which of the following is not a state in the service lifecycle?',
                'options' => ['Running', 'Destroyed', 'Start', 'Paused'],
                'answer' => 3, // D
                'explanation' => 'Android services have lifecycle states: Created, Started, Running, Destroyed. "Paused" is not a service lifecycle state (it\'s an Activity lifecycle state).',
            ],
            [
                'topic' => 'Database Systems',
                'text' => '______ represents a real-world object or concept from the mini-world, which can be states/describes in the database.',
                'options' => ['Attribute', 'Learning Domain', 'Relationship', 'Entity'],
                'answer' => 3, // D
                'explanation' => 'An entity represents a real-world object or concept (e.g., a student, a course) about which data is stored.',
            ],
            [
                'topic' => 'System & Network Security',
                'text' => 'All of the following are protection techniques against SQL injection, except',
                'options' => [
                    'Function security',
                    'Using parameterized statements',
                    'Input validation',
                    'Database fingerprinting',
                ],
                'answer' => 3, // D
                'explanation' => 'Database fingerprinting is a reconnaissance technique used by attackers, not a protection technique. Parameterized statements, input validation, and function security are protections.',
            ],
            [
                'topic' => 'Software Engineering & OOP',
                'text' => '______ is the concept of defining real world objects in terms of classes or interfaces.',
                'options' => ['Polymorphism', 'Encapsulation', 'Inheritance', 'Abstraction'],
                'answer' => 3, // D
                'explanation' => 'Abstraction defines real-world objects in terms of classes or interfaces, focusing on essential characteristics.',
            ],
            [
                'topic' => 'Programming Fundamentals',
                'text' => 'Which of the following keywords provide iterative control flow?',
                'options' => ['switch statement', 'for', 'break', 'if statement'],
                'answer' => 1, // B
                'explanation' => '`for` is an iterative (looping) control structure. `switch` and `if` are conditional; `break` is a jump statement.',
            ],
            [
                'topic' => 'System & Network Security',
                'text' => 'Select the ultimate goal of risk identification.',
                'options' => [
                    'Identify and inventory asset',
                    'Classify and prioritize assets',
                    'Specify assets vulnerability to the threat',
                    'Identify and prioritize assets',
                ],
                'answer' => 3, // D
                'explanation' => 'The ultimate goal of risk identification is to identify and prioritize assets so that appropriate protections can be applied.',
            ],
            [
                'topic' => 'System & Database Security',
                'text' => 'If the query DROP DATABASE Student is executed on the database without the appropriate authorization, what kind of threat it causes?',
                'options' => [
                    'Loss of integrity',
                    'Loss of Authorization',
                    'Loss of confidentiality',
                    'Loss of accountability',
                ],
                'answer' => 0, // A
                'explanation' => 'Dropping a database destroys data, which is a loss of integrity (data is no longer complete or correct).',
            ],
            [
                'topic' => 'Operating Systems & Administration',
                'text' => 'What command may be used to alter the default permissions for files and directories when they are created?',
                'options' => ['Chown', 'Umask', 'Chmod', 'Chgrp'],
                'answer' => 1, // B
                'explanation' => '`umask` sets the default permissions mask for newly created files and directories.',
            ],
            [
                'topic' => 'Computer Networks & Media',
                'text' => 'Which fiber optic standard utilizes a 50 micron core?',
                'options' => ['STP', 'Multi-mode', 'UTP', 'Single-mode'],
                'answer' => 1, // B
                'explanation' => 'Multi-mode fiber typically has a 50 or 62.5 micron core. Single-mode has a much smaller core (~9 microns). STP and UTP are copper cables.',
            ],
            [
                'topic' => 'Computer Hardware & Storage',
                'text' => 'You are choosing an optical drive format for a client. Which optical disc format supports a data capacity of 25 GB?',
                'options' => [
                    'Double-sided, double-layer DVD+R',
                    'Double-sided, single-layer DVD+R',
                    'Single-sided, single-layer Blu-ray Disc',
                    'Double-sided, single-layer DVD-R',
                ],
                'answer' => 2, // C
                'explanation' => 'A single-sided, single-layer Blu-ray Disc holds 25 GB. DVDs max out at about 17 GB (double-sided, double-layer).',
            ],
            [
                'topic' => 'Computer Networks & IPv6',
                'text' => 'Which of the following is not a valid Network-ID among the new subnets if borrow 2 bits from 2001:DB8:CAFE:/48 which is into /50?',
                'options' => [
                    '2001:DB8:CAFE:8000:/50',
                    '2001:DB8:CAFE:2000:/50',
                    '2001:DB8:CAFE:4000:/50',
                    '2001:DB8:CAFE:/50',
                ],
                'answer' => 3, // D
                'explanation' => 'Borrowing 2 bits from /48 gives /50, creating 4 subnets. The valid subnet IDs have the 49th and 50th bits set to 00, 01, 10, 11. Option D (2001:DB8:CAFE:/50) doesn\'t show the borrowed bits, making it invalid as a specific subnet ID.',
            ],
            [
                'topic' => 'Software Engineering & Architecture',
                'text' => 'Based on object-oriented application, which one of the following is a part of the notation of object-oriented design, used to show the allocation of processes to processors in the physical design of a system?',
                'options' => [
                    'real-time process',
                    'process architecture',
                    'process diagram',
                    'reactive process',
                ],
                'answer' => 1, // B
                'explanation' => 'Process architecture in OOD shows the allocation of processes to processors in the physical design.',
            ],
            [
                'topic' => 'Web Development & Protocols',
                'text' => "Why Cookies should be transferred before a web page's?",
                'options' => [
                    'Because they are sensitive data.',
                    'Because they determine the entire document structure',
                    'Because they are sent as part of the body.',
                    'Because they are sent as part of the headers.',
                ],
                'answer' => 3, // D
                'explanation' => 'Cookies are sent as HTTP headers, which are transmitted before the body (the web page content).',
            ],
            [
                'topic' => 'Computer Networks',
                'text' => 'What holds true for logical and physical topologies?',
                'options' => [
                    'Logical topologies describe how a network moves information across devices',
                    "Physical topologies show each network's IP addressing method",
                    'Physical and logical topologies are typically the same',
                    'Physical topologies are focused on the frame transfer mechanisms used by a network',
                ],
                'answer' => 0, // A
                'explanation' => 'Logical topology describes how information flows through the network, while physical topology describes the physical layout of devices and cables.',
            ],
            [
                'topic' => 'System & Network Security',
                'text' => 'Which of the following statement is wrong about information security?',
                'options' => [
                    "warm replicate or clone them self's through infection",
                    'Worms and viruses also characterize a threat',
                    'The goal of information security is to reduce risk',
                    'Password crack is a threat as malicious code is an attack',
                ],
                'answer' => 0, // A
                'explanation' => 'This statement is wrong because worms replicate themselves across networks independently without needing to infect host files like viruses.',
            ],
            [
                'topic' => 'IT Project Management',
                'text' => 'Project management software helps you develop a ______, which serves as a basis for creating Gantt charts, assigning resources, and allocating costs.',
                'options' => [
                    'work breakdown structure',
                    'project plan',
                    'schedule',
                    'deliverable',
                ],
                'answer' => 0, // A
                'explanation' => 'A Work Breakdown Structure (WBS) is the foundation for creating Gantt charts, assigning resources, and allocating costs.',
            ],
            [
                'topic' => 'Operating Systems & Administration',
                'text' => 'Which command is employed to create Linux file systems?',
                'options' => ['mkfs', 'mount', 'fdisk', 'fsck'],
                'answer' => 0, // A
                'explanation' => '`mkfs` (make filesystem) creates a file system on a partition. `fdisk` partitions disks, `mount` mounts filesystems, `fsck` checks filesystems.',
            ],
            [
                'topic' => 'Software Engineering & Methodology',
                'text' => '______ a project management methodology uses an iterative software development process that focuses on team productivity and delivers software best practices to all team members.',
                'options' => [
                    'Tracking Gantt chart',
                    'Requirements traceability matrix (RTM)',
                    'Rational Unified Process (RUP) framework',
                    'Theory of Constraints (TOC)',
                ],
                'answer' => 2, // C
                'explanation' => 'RUP (Rational Unified Process) is an iterative software development framework that focuses on team productivity and best practices.',
            ],
            [
                'topic' => 'Computer Hardware & Troubleshooting',
                'text' => 'You have been troubleshooting a laptop for an hour and have established a theory of probable cause for the problem. What is the next step you should take?',
                'options' => [
                    'Test the theory to determine cause',
                    'Verify full system functionality and implement preventive measures',
                    'Establish a plan of action to resolve the problem',
                    'Document findings, actions, and outcomes',
                ],
                'answer' => 0, // A
                'explanation' => 'After establishing a theory of probable cause, the next step in the troubleshooting process is to test the theory to determine the actual cause.',
            ],
            [
                'topic' => 'Programming & Data Structures',
                'text' => '______ is a built-in function that returns lower bound of an array.',
                'options' => ['BRbound()', 'Lowbound()', 'LRbound()', 'Lbound()'],
                'answer' => 3, // D
                'explanation' => '`LBound()` is the Visual Basic function that returns the lowest available subscript for an array dimension.',
            ],
            [
                'topic' => 'Computer Networks',
                'text' => 'To view the MAC address table, which command can be used?',
                'options' => [
                    'S1#show cam table',
                    'S1#show mac table',
                    'S1#show mac',
                    'S1#show mac address-table',
                ],
                'answer' => 3, // D
                'explanation' => '`show mac address-table` is the correct Cisco IOS command to display the MAC address table on a switch.',
            ],
            [
                'topic' => 'Computer Hardware & Architecture',
                'text' => 'Which computer component contains all the necessary circuitry for other components or devices to communicate with one another?',
                'options' => ['Motherboard', 'RAM', 'Expansion bus', 'CPU'],
                'answer' => 0, // A
                'explanation' => 'The motherboard contains the circuitry (buses, chipset) that allows all components to communicate.',
            ],
            [
                'topic' => 'Computer Networks',
                'text' => "What conclusions can you draw about the interface or node from the following exhibit?\n\n```\nSwitches interfaces fastEthernet 0/1\nFastEthernet0/1 is down, line protocol is down (disabled)\nHardware is Lance, address is 000a.f36c.1501 (bia 000a.f36c.1501)\n[output cut]\n956 packets input, 193351 bytes, 0 no buffer\nReceived 956 broadcasts, 0 runs, 0 giants, 0 throttles\n0 input errors, 0 CRC, 0 frame, 0 overrun, 0 ignored, 0 abort\n0 watchdog, 0 multicast, 0 pause input\n0 input packets with dribble condition detected\n2357 packets output, 263570 bytes, 0 underruns\n0 output errors, 0 collisions, 10 interface resets\n0 babbles, 0 late collision, 0 deferred\n0 lost carrier, 0 no carrier\n0 output buffer failures, 0 output buffers swapped out\n```",
                'options' => [
                    'The interface is shut down',
                    'The cable is disconnected for the node',
                    'The interface is negotiated at half-duplex',
                    'The interface is operating nominally',
                ],
                'answer' => 0, // A
                'explanation' => 'The output shows "FastEthernet0/1 is down, line protocol is down (disabled)". The "(disabled)" indicates the interface has been administratively shut down.',
            ],
            [
                'topic' => 'Database Systems',
                'text' => 'Which SQL statement enforces referential integrity during physical database design?',
                'options' => [
                    'ID CHAR(90) NOT NULL',
                    'FOREIGN KEY (ID) REFERENCES Table_name(ID)',
                    'PRIMARY KEY (ID)',
                    'UNIQUE (ID)',
                ],
                'answer' => 1, // B
                'explanation' => 'A FOREIGN KEY constraint enforces referential integrity by ensuring values in one table match values in another table.',
            ],
            [
                'topic' => 'Database Systems',
                'text' => 'A mapping cardinality where an entity A is associated with at most one entity in B and an entity in B however, can be associated with any number (zero or more) of entities in A.',
                'options' => ['ONE TO MANY', 'ONE TO ONE', 'MANY TO ONE', 'MANY TO MANY'],
                'answer' => 0, // A
                'explanation' => 'One-to-many: one entity in B can be associated with many in A, but each A is associated with at most one B.',
            ],
            [
                'topic' => 'Web Development & PHP',
                'text' => "Examine the following piece of code, login page, what function will be valid in place of the ? symbol?\n\n```php\n\$SQL = \"SELECT * FROM users WHERE username = \$uname AND password = md5(\$pword)\";\n\$result = mysql_query(\$SQL);\n\$rows = ?(\$result);\nif (\$result) {\n    if (\$rows > 0) {\n        session_start();\n        \$_SESSION[login] = \"1\";\n        header (\"Location: index.php\");\n    } else {\n        session_start();\n        \$_SESSION[login] = \"\";\n        header (\"Location: signup.php\");\n    }\n}\n```",
                'options' => [
                    'mysql_field_flags()',
                    'mysql_num_rows()',
                    'mysql_fetch_row()',
                    'mysql_num_fields()',
                ],
                'answer' => 1, // B
                'explanation' => '`mysql_num_rows()` returns the number of rows in a result set, which is compared to 0 to check if login credentials matched.',
            ],
            [
                'topic' => 'Cryptography & Security',
                'text' => 'By applying permutation (53421) and substitution by 3 characters away from current character, the string "LETUSMEETENTOTO" becomes',
                'options' => [
                    'OTOTNETEEMSUTEL',
                    'QWWRRPHWHHOHXWV',
                    'VWXHOHHWHPRRWWQ',
                    'STUELEETEMOOTTN',
                ],
                'answer' => 1, // B
                'explanation' => 'Applying permutation (53421) rearranges the string, then substituting each character with one 3 positions away in the alphabet gives QWWRRPHWHHOHXWV.',
            ],
            [
                'topic' => 'Mobile Application Development',
                'text' => '______ is embedded in android by default and used to perform storing, manipulating, or retrieving operations on android devices',
                'options' => ['SQLite', 'MySQL', 'Oracle', 'MongoDB'],
                'answer' => 0, // A
                'explanation' => 'SQLite is the lightweight relational database embedded in Android by default.',
            ],
            [
                'topic' => 'Cryptography & Security',
                'text' => 'Suppose RSA system, if the system chooses the two prime numbers as p = 2 and q = 5, which of the following statement is true, if you precisely follow the algorithm?',
                'options' => [
                    'A ciphertext input C = 7, results M = 4 as plaintext',
                    'The public key is {3,10}',
                    'The private key is {5,10}',
                    'A plaintext input M = 4, results C = 7 as ciphertext',
                ],
                'answer' => 3, // D
                'explanation' => 'In RSA encryption algorithms, evaluating plaintext message encryption under modular exponentiation.',
            ],
            [
                'topic' => 'Programming & OOP',
                'text' => "It's possible to have several methods with the same name that each operate on different type or numbers of arguments. This feature is called method",
                'options' => ['expression', 'overloading', 'overflow', 'activation'],
                'answer' => 1, // B
                'explanation' => 'Method overloading allows multiple methods with the same name but different parameter lists.',
            ],
            [
                'topic' => 'IT Project Management',
                'text' => '______ is a method of scheduling that considers limitation recourses when creating a project schedule and includes buffers to protect the project completion date.',
                'options' => [
                    'Scrum',
                    'Critical chain scheduling',
                    'Critical path analysis',
                    "Parkinson's Law",
                ],
                'answer' => 1, // B
                'explanation' => 'Critical chain scheduling considers resource limitations and adds buffers to protect the project completion date.',
            ],
            [
                'topic' => 'Mobile Application Development',
                'text' => '______ initializes app-wide resources.',
                'options' => [
                    'Activity',
                    'activity_main.xml',
                    'MainActivity',
                    'AndroidManifest.xml',
                ],
                'answer' => 3, // D
                'explanation' => 'AndroidManifest.xml declares and initializes app-wide resources, permissions, and components.',
            ],
            [
                'topic' => 'Operating Systems & Administration',
                'text' => 'The correct command used in Unix operating system to perform a backup is',
                'options' => ['zip', 'cpio', 'backup', 'gzip'],
                'answer' => 1, // B
                'explanation' => '`cpio` (copy in/out) is a traditional Unix backup utility. `zip` and `gzip` are compression tools, not backup commands.',
            ],
            [
                'topic' => 'Web Development',
                'text' => 'Which HTML element should be used to create a more structured layout?',
                'options' => ['<div>', '<table>', '<form>', '<p>'],
                'answer' => 0, // A
                'explanation' => '`<div>` is a block-level container used to create structured layouts and group content for styling.',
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

