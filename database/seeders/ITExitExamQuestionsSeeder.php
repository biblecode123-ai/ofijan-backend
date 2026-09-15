<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ITExitExamQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        // The exams table uses exam_title + category_id (there are no
        // title/exam_category_id columns), and questions need created_by plus
        // an exam_questions pivot row to actually appear on the exam.
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Information Technology (BSC) Exit Exam'],
            [
                'category_id' => 3,
                'total_time' => 120,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            ['text' => 'It\'s possible to have several methods with the same name that each operate on different type or numbers of arguments. This feature is called method _____', 'options' => ['activation', 'expression', 'overflow', 'overloading'], 'answer' => 3],
            ['text' => '_____ is a built in function that return lower bound of an array.', 'options' => ['BRbound()', 'LRbound()', 'Lowbound()', 'Lbound()'], 'answer' => 3],
            ['text' => 'Which command is employed to create Linux file systems?', 'options' => ['fsck', 'mkfs', 'fdisk', 'mount'], 'answer' => 1],
            ['text' => 'Which of the following statements would alter the style of an anchor element when the mouse is moved over it?', 'options' => ['a:hover', 'a:beforeclick', 'a:mouseover', 'a:link'], 'answer' => 0],
            ['text' => '_____ use CSS specificity mechanism to the style that determine what color is applied to p element.', 'options' => ['Green', 'Black', 'Blue', 'Yellow'], 'answer' => 2],
            ['text' => 'The Properties window plays an important role in the development of Visual Basic applications. It is mainly used _____', 'options' => ['to set program related options like Program Name, Program Location, etc.', 'to allow the developer to graphically design program components.', 'to change how objects look and feel.', 'when opening programs stored on a hard drive.'], 'answer' => 1],
            ['text' => 'When a user turns on their desktop computer, nothing appears on the screen. They hear three long beeps, followed by three short beeps and three long beeps. What should you do as a next step?', 'options' => ['Look up the beep code on the manufacturer\'s website', 'Replace the motherboard', 'Replace the RAM', 'Replace the CPU'], 'answer' => 1],
            ['text' => 'Considering the following Java code, choose the code execution result?', 'options' => ['Thread[My Thread,5,main]', 'Compilation Error', 'Runtime Error', 'Advanced Programming'], 'answer' => 1],
            ['text' => '_____ is embedded in android by default and used to perform storing, manipulating, or retrieving operations on android devices', 'options' => ['MonogDB', 'MySQL', 'SQLite', 'Oracle'], 'answer' => 2],
            ['text' => 'If your college prohibits using any anti-virus program in your personal computers (or Laptops) other than the one they provide in order to use the college\'s local network, what type of policy is this?', 'options' => ['Issue-specific policy', 'Program security policy', 'General security policy', 'System-specific policy'], 'answer' => 1],
            ['text' => 'Which of the following is not e-commerce applications?', 'options' => ['Wordpress', 'Magento', 'CubeCart', 'Durpel e-commerce'], 'answer' => 3],
            ['text' => 'By applying permutation (53421) and substitution by 3 characters away from current character, the string "LETUSMEETENTOTO" becomes _____', 'options' => ['OTOTNETEEMSUTEL', 'STUELEETEMOOTTN', 'QWWRRPHWHHOHXWV', 'VWXHOHHWHPRRWWQ'], 'answer' => 1],
            ['text' => 'To view the MAC address table, which command can be used?', 'options' => ['S1#show mac address-table', 'S1#show mac', 'S1#show cam table', 'S1#show mac table'], 'answer' => 0],
            ['text' => 'Which commands will display the amount of disk space each file in the current directory consumes?', 'options' => ['du', 'ls -l', 'ls -a', 'ls -la'], 'answer' => 0],
            ['text' => 'Based on object-oriented application, which one of the following is a part of the notation of object-oriented design, used to show the allocation of processes to processors in the physical design of a system?', 'options' => ['process architecture', 'real-time process', 'process diagram', 'reactive process'], 'answer' => 0],
            ['text' => 'If you play music as a background (service), which of the following is not a state in the service lifecycle?', 'options' => ['Running', 'Start', 'Destroyed', 'Paused'], 'answer' => 1],
            ['text' => 'All of the following are protection techniques against SQL injection, except____', 'options' => ['Using parameterized statements', 'Database fingerprinting', 'Input validation', 'Function security'], 'answer' => 3],
            ['text' => 'One of the following is the correct sequence of System Log Records.', 'options' => ['Start, Read, Write ,Commit, Abort', 'Start, Write or Read, End, Commit, Rollback', 'Start, Write, Read, Commit, Abort', 'Start, Write or Read, End, Rollback, Commit'], 'answer' => 2],
            ['text' => 'Which one of the following is not a valid Network-ID among the new subnets if borrow 2 bits from 2001:DB8:CAFE::/48 which is into /50?', 'options' => ['2001:DB8:CAFE:2000::/50', '2001:DB8:CAFE::/50', '2001:DB8:CAFE:4000::/50', '2001:DB8:CAFE:8000::/50'], 'answer' => 1],
            ['text' => 'What will be the output of the following program when the button is clicked?', 'options' => ['iopiaEEthiaia', 'hiopiaEt', 'Ethiopia', 'EthiopiaEthiopia'], 'answer' => 1],
            ['text' => '_____ initializes app-wide resources.', 'options' => ['MainActivity', 'Activity', 'activity_main.xml', 'AndroidManifest.xml'], 'answer' => 2],
            ['text' => 'What will be the output of the following program when the button is clicked?', 'options' => ['0', '6', '36', '3'], 'answer' => 2],
            ['text' => 'What command may be used to alter the default permissions for files and directories when they are created?', 'options' => ['Chgrp', 'Chown', 'Umask', 'Chmod'], 'answer' => 2],
            ['text' => '_____ is an attribute specifying a blue background of an element.', 'options' => ['style= "background-color:blue"', 'bgcolor = blue', 'bgcolor = #000000', 'background = "blue"'], 'answer' => 0],
            ['text' => 'You have been troubleshooting a laptop for an hour and have established a theory of probable cause for the problem. What is the next step you should take?', 'options' => ['Verify full system functionality and implement preventive measures', 'Establish a plan of action to resolve the problem', 'Document findings, actions, and outcomes', 'Test the theory to determine cause'], 'answer' => 2],
            ['text' => 'Which of these two characteristics of object-oriented programming are the same?', 'options' => ['Encapsulation and Abstraction', 'Abstraction and Polymorphism features are the same', 'Inheritance and Encapsulation features are the same', 'Encapsulation and Polymorphism features are the same'], 'answer' => 3],
            ['text' => 'Which fiber optic standard utilizes a 50 micron core?', 'options' => ['UTP', 'Multi-mode', 'Single-mode', 'STP'], 'answer' => 1],
            ['text' => 'What holds true for logical and physical topologies?', 'options' => ['Physical topologies show each network\'s IP addressing method', 'Physical and logical topologies are typically the same', 'Logical topologies describe how a network moves information across devices', 'Physical topologies are focused on the frame transfer mechanisms used by a network'], 'answer' => 3],
            ['text' => '_____ is the concept of defining real world objects in terms of classes or interfaces.', 'options' => ['Polymorphism', 'Encapsulation', 'Inheritance', 'Abstraction'], 'answer' => 3],
            ['text' => 'How MAC addresses are learned and associated to the switch port?', 'options' => ['Frame type learning', 'Port listen/learning', 'Source MAC address learning', 'Destination MAC address learning'], 'answer' => 2],
            ['text' => '_____ is a set of instructions that cause a site\'s security policy to be violated.', 'options' => ['Adware', 'Virus', 'Worm', 'Malicious logic'], 'answer' => 3],
            ['text' => 'Which of the following statement is wrong about information security?', 'options' => ['Password crack is a threat as malicious code is an attack', 'The goal of information security is to reduce risk', 'warm replicate or clone them self\'s through infection', 'Worms and viruses also characterize a threat'], 'answer' => 2],
            ['text' => 'Which SQL statement enforces referential integrity during physical database design?', 'options' => ['UNIQUE (ID)', 'FOREIGN KEY (ID) REFERENCES Table_name(ID)', 'PRIMARY KEY (ID)', 'ID CHAR(90) NOT NULL'], 'answer' => 1],
            ['text' => '_____ is a method of scheduling that considers limitation recourses when creating a project schedule and includes buffers to protect the project completion date.', 'options' => ['Parkinson\'s Law', 'Critical chain scheduling', 'Critical path analysis', 'Scrum'], 'answer' => 1],
            ['text' => 'The output of the following PHP code will be _____ $user = array("Apple", "Banana", "Mango", "Orange"); for ($x=0; $x < count($user); $x++) { if ($user[$x] == "Mango") continue; printf ($user[$x]); }', 'options' => ['AppleBananaOrange', 'MangoOrange', 'AppleBanana', 'Mango'], 'answer' => 2],
            ['text' => 'On the darker side of object-oriented design, which of the following risk or issue must not be considered?', 'options' => ['Encumbrance of classes', 'Dynamic allocation and destruction of objects.', 'Users experience', 'Paging behavior of running applications'], 'answer' => 1],
            ['text' => 'The aim of query optimization is _____', 'options' => ['query cannot be optimized', 'to transform a query written in a high-level language(SQL) into a low-level language (the relational algebra)', 'to choose an efficient execution strategy that minimizes resource usage.', 'to check that the query is syntactically and semantically correct'], 'answer' => 2],
            ['text' => 'You want to send traffic from 192.168.1.0/24 and 192.168.2.0/24 to the target address 198.43.23.2. How can you achieve this with a single route statement without affecting other networks?', 'options' => ['Router(config)#ip route 192.168.0.0 255.255.0.0 198.43.23.2', 'Router(config)#ip route 192.168.0.0 255.255.240.0 198.43.23.2', 'Router(config)#ip route 192.168.0.0 255.255.0.240 198.43.23.2', 'Router(config)#ip route 192.168.0.0 255.255.255.0 198.43.23.2'], 'answer' => 1],
            ['text' => 'Which of the following method waits for the thread to terminate?', 'options' => ['sleep()', 'join()', 'stop()', 'isAlive()'], 'answer' => 1],
            ['text' => '_____ command is used for creating a new group.', 'options' => ['chown', 'chgrp', 'addgrp', 'groupadd'], 'answer' => 3],
            ['text' => 'What conclusions can you draw about the interface or node from the following exhibit? (Switch#show interfaces fastEthernet 0/1...)', 'options' => ['The interface is shut down', 'The interface is negotiated at half-duplex', 'The cable is disconnected for the node', 'The interface is operating nominally'], 'answer' => 2],
            ['text' => '_____ is a powerful tool of object-oriented analysis; and can be used to drive the process of classical analysis, behavior analysis, and Learning Domain analysis.', 'options' => ['Hierarchy', 'Documentation', 'Scenarios', 'Measurement'], 'answer' => 0],
            ['text' => 'Select the ultimate goal of risk identification.', 'options' => ['Identify and inventory asset', 'Specify assets vulnerability to the threat', 'Identify and prioritize assets', 'Classify and prioritize assets'], 'answer' => 2],
            ['text' => 'What is the correct statement when declaring and assigning the value of 100 to an Integer variable called num?', 'options' => ['Dim num = Int(100)', 'Dim num As Integer = 100', 'Dim num = 10', 'Dim num = 10'], 'answer' => 1],
            ['text' => 'A certificate Authority signs the digital certificate with _____', 'options' => ['Its Own public key', 'User\'s public key', 'Its Own private key', 'User\'s private key'], 'answer' => 2],
            ['text' => 'Project portfolio management addresses _____ goals of an organization, while project management addresses _____ goals.', 'options' => ['tactical, strategic', 'external, internal', 'strategic, tactical', 'internal, external'], 'answer' => 2],
            ['text' => 'Exactly why it\'s advised against using VLAN 1?', 'options' => ['It cannot participate in VTP transfers', 'It shouldn\'t be used for security reasons', 'It cannot be routed via an SVI', 'It is not a production VLAN'], 'answer' => 1],
            ['text' => 'Which computer component contains all the necessary circuitry for other components or devices to communicate with one another?', 'options' => ['Motherboard', 'CPU', 'RAM', 'Expansion bus'], 'answer' => 0],
            ['text' => 'Which of the following is true when you analyze relationship between superclass and subclasses?', 'options' => ['A subclass cannot invoke a constructor of its superclass by using the keyword super, followed by a set of parentheses containing the superclass constructor arguments. This must appear as the first statement in the subclass constructor\'s body.', 'Every object of a superclass is also an object of that class\'s subclass. However, a superclass object is not an object of its class\'s subclasses', 'A subclass can access the members of its superclass, and it can also access non-private members.', 'A superclass method can be overridden in a subclass to declare an appropriate implementation for the subclass.'], 'answer' => 2],
            ['text' => 'When looking from the outside edge of an HTML element and moving to inside the edge, what order does the padding, margin, and border occur in?', 'options' => ['padding, border, margin', 'margin, padding, border', 'margin, border, padding', 'border, padding, margin'], 'answer' => 2],
            ['text' => 'Which firewall is the most popular on Linux?', 'options' => ['ipchains', 'ipfw', 'iptables', 'pf'], 'answer' => 2],
            ['text' => 'The default property for a text box control is _____', 'options' => ['Password char', 'Enable', 'Text', 'Multiline'], 'answer' => 2],
            ['text' => 'Which of the following is not an OOPS idea?', 'options' => ['Polymorphism', 'Exception', 'Encapsulation', 'Abstraction'], 'answer' => 1],
            ['text' => 'You are choosing an optical drive format for a client. Which optical disc format supports a data capacity of 25 GB?', 'options' => ['Double-sided, single-layer DVD-R', 'Double-sided, double-layer DVD+R', 'Single-sided, single-layer Blu-ray Disc', 'Double-sided, single-layer DVD+R'], 'answer' => 2],
            ['text' => 'What dynamic routing protocol has the least amount of overhead?', 'options' => ['BGP', 'OSPF', 'RIP', 'EIGRP'], 'answer' => 2],
            ['text' => 'Which command can be used on a Windows host to display the routing table?', 'options' => ['netstat -r', 'netstat -s', 'shopw ip route', 'tracert'], 'answer' => 0],
            ['text' => 'What command will enable you to view the router\'s active NAT translations?', 'options' => ['Router#show nat translations', 'Router#debug ip nat translations', 'Router#show ip nat translations', 'Router#show translations nat'], 'answer' => 2],
            ['text' => 'The aim of query optimization is _____', 'options' => ['query cannot be optimized', 'to transform a query written in a high-level language(SQL) into a low-level language (the relational algebra)', 'to choose an efficient execution strategy that minimizes resource usage.', 'to check that the query is syntactically and semantically correct'], 'answer' => 2],
            ['text' => '_____ refers a property of computer to run several operation simultaneously and possible in response of each other.', 'options' => ['Concurrency', 'Deadlock', 'Backup', 'Recovery'], 'answer' => 0],
            ['text' => 'Which fiber optic standard utilizes a 50 micron core?', 'options' => ['STP', 'Multi-mode', 'Single-mode', 'UTP'], 'answer' => 1],
            ['text' => 'Exactly why it\'s advised against using VLAN 1?', 'options' => ['It shouldn\'t be used for security reasons', 'It cannot participate in VTP transfers', 'It cannot be routed via an SVI', 'It is not a production VLAN'], 'answer' => 0],
            ['text' => 'Which of these two characteristics of object-oriented programming are the same?', 'options' => ['Encapsulation and Abstraction', 'Abstraction and Polymorphism features are the same', 'Inheritance and Encapsulation features are the same', 'Encapsulation and Polymorphism features are the same'], 'answer' => 3],
            ['text' => '_____ is a diagram that used to trace the execution of a scenario in the same context as an object diagram.', 'options' => ['Interaction diagram', 'Data flow diagram', 'Class Diagram', 'Visibility diagram'], 'answer' => 0],
            ['text' => 'What will be the possible built-in functions to be used to checking the age value to be numeric and greater than 18 and displays an alert message "Not eligible to vote" if any of the above mentioned validations are false?', 'options' => ['alert(), document.write(),isNaN()', 'alert(), isNaN(),parseInt()', 'alert(), document.write(),isNull(),parseInt()', 'alert(), isNumeric(),isNull(),parseInt()'], 'answer' => 3],
            ['text' => 'Chose the correct option to display list of an item as shown below: iii. Candy iv. Chocolate v. Ice cream', 'options' => ['<ol type="i"><li value=3>Candy</li><li>Chocolate</li><li>Ice cream</li></ol>', '<ol start=3><li>Candy</li><li>Chocolate</li><li>Ice cream</li></ol>', '<ul type="i"><li value=3>Candy</li><li>Chocolate</li><li>Ice cream</li></ul>', '<ul type="i" start=3><li>Candy</li><li>Chocolate</li><li>Ice cream</li></ul>'], 'answer' => 1],
            ['text' => 'Which Internet standard organization is responsible for the overall management and development of Internet standards?', 'options' => ['IEEE', 'ISO', 'IRTF', 'IAB'], 'answer' => 3],
            ['text' => 'Examine the following piece of code, login page, what function will be valid in place of the ? symbol?', 'options' => ['mysql_num_rows()', 'mysql_num_fileds()', 'mysql_field_flags()', 'mysqli_fetch_row()'], 'answer' => 0],
            ['text' => 'Cookies in PHP', 'options' => ['Cannot be retrieved from your computer and returned to the server', 'Can contain any size of alphanumeric information', 'Is a data a web server saves to your computer\'s hard disk via a web browser', 'Can be read by any Learning Domain'], 'answer' => 2],
            ['text' => 'Which of the following keywords provide iterative control flow?', 'options' => ['break', 'for', 'switch statement', 'if statement'], 'answer' => 1],
            ['text' => 'Which statement explains Java identifier correctly?', 'options' => ['A Java identifier cannot be a reserved keyword, such as true, false or null.', 'A Java identifier must begin with a letter of the English alphabet, a non-English letter (such as α or π), digit, an underscore, or a dollar sign.', 'A Java identifier cannot be one of the following values: public or private. These are primitive values, but they are reserved and cannot be used', 'A Java identifier can contain only letters, digits, underscores, or dollar signs.'], 'answer' => 1],
            ['text' => 'One of the following is a reason that the Ethernet protocol uses physical addresses?', 'options' => ['It defines a logical address scheme for devices.', 'It uniquely identifies devices at layer 2.', 'It creates a differentiation between layer 2 and layer 3 communications.', 'It allows the node to decide if the device is remote or local.'], 'answer' => 1],
            ['text' => 'Based on IEE standard, how many bits is the OUI assigned?', 'options' => ['48 bits', '6 bits', '24 bits', '22 bits'], 'answer' => 2],
            ['text' => 'Which of the following is false to compiling and executing an app with multiple classes?', 'options' => ['The javac command can compile multiple classes at once', 'Simply list the source-code filenames after the command with each filename separated by a space from the next', 'The asterisk (*) in java.* indicates that all files in the current directory ending with the filename extension "java" should be compiled', 'If the directory containing the app includes only one app\'s files, you can compile all of its classes with the command javac *.java'], 'answer' => 2],
            ];

        // questions.topic_id is a required FK.
        $topicId = DB::table('topics')->min('id');
        if (!$topicId) {
            $this->command->error('No topics found - questions.topic_id is a required foreign key.');
            return;
        }

        DB::beginTransaction();
        try {
            // Idempotent: clear previous seed of this exam before re-inserting,
            // so re-running never duplicates questions.
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $order = 1;
            $labels = ['a', 'b', 'c', 'd'];
            foreach ($questions as $q) {
                $qId = DB::table('questions')->insertGetId([
                    'topic_id' => $topicId,
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'points' => 1,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $i => $optText) {
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_label' => $labels[$i] ?? null,
                        'option_text' => $optText,
                        'is_correct' => ($i === $q['answer']) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // exam_questions pivot is what the exam engine reads - without
                // it the exam would serve zero questions at runtime.
                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $qId,
                    'order_number' => $order++,
                ]);
            }

            DB::commit();
            $this->command->info('Seeded ' . count($questions) . ' questions for exam #' . $exam->id . '.');
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
