<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MiscPaperQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        // The exams table uses exam_title + category_id (there are no
        // title/exam_category_id columns), and questions need created_by plus
        // an exam_questions pivot row to actually appear on the exam.
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Misc Paper Questions'],
            [
                'category_id' => 3,
                'total_time' => 120,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            ['text' => 'For an Entity set Citizen, an attribute name "Address" consists of Street number, City, and Region. Such kind of attribute in a database is known as _____', 'options' => ['Derived Attribute', 'Complex Attribute', 'Composite Attribute', 'Multi-Valued Attribute'], 'answer' => 2],
            ['text' => 'Which of the following video connectors has an analog variety and a digital variety?', 'options' => ['DVI', 'VGA', 'DisplayPort', 'HDMI'], 'answer' => 0],
            ['text' => 'What is the most common reason for an unexpected reboot?', 'options' => ['Overheating', 'Memory leak', 'RFI', 'ESD damage'], 'answer' => 0],
            ['text' => 'What conclusions can you draw about the interface or node from the following exhibit?', 'options' => ['The interface is operating nominally', 'The interface is shut down', 'The interface is negotiated at half-duplex', 'The cable is disconnected for the node'], 'answer' => 3],
            ['text' => 'The output of the following PHP code will be _____ $user = array("Apple", "Banana", "Mango", "Orange"); for ($x=0; $x < count($user); $x++) { if ($user[$x] == "Mango") continue; printf ($user[$x]); }', 'options' => ['AppleBananaOrange', 'AppleBanana', 'Mango', 'MangoOrange'], 'answer' => 0],
            ['text' => 'The default property for a text box control is _____', 'options' => ['Password char', 'Text', 'Multiline', 'Enable'], 'answer' => 1],
            ['text' => '_____ is a method of scheduling that considers limitation recourses when creating a project schedule and includes buffers to protect the project completion date.', 'options' => ['Critical chain scheduling', 'Parkinson\'s Law', 'Critical path analysis', 'Scrum'], 'answer' => 0],
            ['text' => 'To view the MAC address table, which command can be used?', 'options' => ['S1#show cam table', 'S1#show mac table', 'S1#show mac address-table', 'S1#show mac'], 'answer' => 2],
            ['text' => 'Which of the following is a valid Visual Basic conditional statement?', 'options' => ['2 < n Or 5', '(2 < n) Or (n < 5)', '2 < n Or < 5', '2 < n < 5'], 'answer' => 1],
            ['text' => 'It\'s possible to have several methods with the same name that each operate on different types of names. This feature is called method _____', 'options' => ['activation', 'overflow', 'overloading', 'expression'], 'answer' => 2],
            ['text' => 'By applying permutation (53421) and substitution by 3 characters away from current character, the string "LETUSMEETENTOTO" becomes _____', 'options' => ['OTOTNETEEMSUTEL', 'QWWRRPHWHHOHXWV', 'VWXHOHHWHPRRWWQ', 'STUELEETEMOOTTN'], 'answer' => 0],
            ['text' => 'Data downloaded to devices is done by _____', 'options' => ['Broadcast Receivers', 'File', 'Event', 'Fragment'], 'answer' => 1],
            ['text' => 'Which of the following statement is wrong about information security?', 'options' => ['warm replicate or clone them self\'s through infection', 'Worms and viruses also characterize a threat', 'Password crack is a threat as malicious code is an attack', 'The goal of information security is to reduce risk'], 'answer' => 0],
            ['text' => 'Select the ultimate goal of risk identification.', 'options' => ['Classify and prioritize assets', 'Specify assets vulnerability to the threat', 'Identify and prioritize assets', 'Identify and inventory asset'], 'answer' => 2],
            ['text' => 'Which fiber optic standard utilizes a 50 micron core?', 'options' => ['STP', 'Multi-mode', 'Single-mode', 'UTP'], 'answer' => 1],
            ['text' => 'Which of these two characteristics of object-oriented programming are the same?', 'options' => ['Encapsulation and Abstraction', 'Encapsulation and Polymorphism features are the same', 'Inheritance and Encapsulation features are the same', 'Abstraction and Polymorphism features are the same'], 'answer' => 0],
            ['text' => 'Which one of the following model is not used for to improving quality in software development and project management?', 'options' => ['Capability Maturity Model Integration', 'Software Quality Function Deployment', 'Myers-Briggs Type Indicator', 'Project management maturity models'], 'answer' => 2],
            ['text' => '_____ is a diagram that used to trace the execution of a scenario in the same context as an object diagram.', 'options' => ['Interaction diagram', 'Data flow diagram', 'Class Diagram', 'Visibility diagram'], 'answer' => 0],
            ['text' => 'A mapping cardinality where, an entity A is associated with at most one entity in B and an entity B is associated with any number (zero or more) of entities in A.', 'options' => ['MANY to MANY', 'MANY TO ONE', 'ONE TO MANY', 'ONE TO ONE'], 'answer' => 2],
            ['text' => 'What annotation is valid in the place of ? mark in the fragment of code shown below? interface Test { ? ("SELECT * FROM test WHERE id=:id") suspend fun getTest(id: UUID): Test }', 'options' => ['@insert', '@Update', '@Query', '@Select'], 'answer' => 2],
            ['text' => 'You can use the _____ modifier to prevent the data and methods from being accessed by a different package.', 'options' => ['Final', 'Protected', 'Super', 'Public'], 'answer' => 1],
            ['text' => 'If the query DROP DATABASE Student is executed on the database without the appropriate authorization, what kind of threat it causes?', 'options' => ['Loss of integrity', 'Loss of accountability', 'Loss of Authorization', 'Loss of confidentiality'], 'answer' => 0],
            ['text' => 'Based on object-oriented application, which one of the following is a part of the notation of object-oriented design used to show the allocation of processes to processors in the physical design of a system?', 'options' => ['real-time process', 'process diagram', 'reactive process', 'process architecture'], 'answer' => 3],
            ['text' => '_____ a project management methodology uses an iterative software development process that focuses on team productivity and delivers software best practices to all team members.', 'options' => ['Theory of Constraints (TOC)', 'Rational Unified Process (RUP) framework', 'Tracking Gantt chart', 'Requirements traceability matrix (RTM)'], 'answer' => 3],
            ['text' => 'What effect does a host\'s wrong default gateway configuration have on communications?', 'options' => ['On the local network, the host is unable to exchange messages', 'The host is able to connect with hosts on its local network, but not with hosts on other networks', 'No effect is felt on communication', 'The host is able to communicate with hosts on distant networks, but not with hosts on the local network'], 'answer' => 1],
            ['text' => 'If your college prohibits using any anti-virus program in your personal computers (for Laptops) in order to use the college\'s local network, what type of policy is this?', 'options' => ['Issue-specific policy', 'System-specific policy', 'Program security policy', 'General security policy'], 'answer' => 1],
            ['text' => 'A tuple takes a _____ value when a record does not have a value for it.', 'options' => ['Unknown', 'Null', 'Not Applicable', 'Zero'], 'answer' => 1],
            ['text' => 'Why Cookies should be transferred before a web page\'s?', 'options' => ['Because they are sent as part of the headers', 'Because they determine the entire document structure', 'Because they are sensitive data', 'Because they are sent as part of the body'], 'answer' => 0],
            ['text' => '_____ is an attribute specifying a blue background of an element.', 'options' => ['style= "background-color:blue"', 'background = "blue"', 'bgcolor = blue', 'bgcolor = #000000'], 'answer' => 0],
            ['text' => '_____ command is used for creating a new group', 'options' => ['chgrp', 'chown', 'addgrp', 'groupadd'], 'answer' => 3],
            ['text' => 'Which of the following method waits for the thread to terminate?', 'options' => ['isAlive()', 'sleep()', 'join()', 'stop()'], 'answer' => 2],
            ['text' => 'Which dynamic routing protocol has the least amount of overhead?', 'options' => ['OSPF', 'BGP', 'EIGRP', 'RIP'], 'answer' => 3],
            ['text' => 'Which of the following is false to compiling and executing an app with multiple classes?', 'options' => ['The javac command can compile multiple classes at once', 'Simply list the source-code filenames after the command with each filename separated by a space then the next', 'If the directory containing the app includes only one app\'s files, you can compile all of its classes with the command javac *.java', 'The asterisk (*) in java.* indicates that all files in the current directory ending with the filename extension "java" should be compiled'], 'answer' => 3],
            ['text' => 'What command will enable you to view the router\'s active NAT translations?', 'options' => ['Router#show nat translations', 'Router#debug ip nat translations', 'Router#show ip nat translations', 'Router#show translations nat'], 'answer' => 2],
            ['text' => 'The aim of query optimization is _____', 'options' => ['query cannot be optimized', 'to transform a query written in a high-level language(SQL) into a low-level language like relational algebra', 'to check that the query is syntactically and semantically correct', 'to choose an efficient execution strategy that minimizes resource usage.'], 'answer' => 3],
            ['text' => '_____ refers a property of computer to run several operation simultaneously and possible in response of each other.', 'options' => ['Concurrency', 'Deadlock', 'Backup', 'Recovery'], 'answer' => 0],
            ['text' => 'Which fiber optic standard utilizes a 50 micron core?', 'options' => ['STP', 'Multi-mode', 'Single-mode', 'UTP'], 'answer' => 1],
            ['text' => 'Exactly why it\'s advised against using VLAN 1?', 'options' => ['It shouldn\'t be used for security reasons', 'It cannot participate in VTP transfers', 'It cannot be routed via an SVI', 'It is not a production VLAN'], 'answer' => 0],
            ['text' => 'Which of these two characteristics of object-oriented programming are the same?', 'options' => ['Encapsulation and Abstraction', 'Encapsulation and Polymorphism features are the same', 'Inheritance and Encapsulation features are the same', 'Abstraction and Polymorphism features are the same'], 'answer' => 0],
            ['text' => '_____ is a diagram that used to trace the execution of a scenario in the same context as an object diagram.', 'options' => ['Interaction diagram', 'Data flow diagram', 'Class Diagram', 'Visibility diagram'], 'answer' => 0],
            ['text' => 'What is the correct statement when declaring and assigning the value of 100 to an integer variable named num?', 'options' => ['Dim num = Int(100)', 'Dim num As Integer = 100', 'num = 100', 'Dim num = 10'], 'answer' => 1],
            ['text' => 'Which command can be used on a Windows host to display the routing table?', 'options' => ['shopw ip route', 'tracert', 'netstat -s', 'netstat -r'], 'answer' => 3],
            ['text' => 'The correct command used in Unix operating system to perform a backup is _____', 'options' => ['zip', 'gzip', 'backup', 'cpio'], 'answer' => 3],
            ['text' => 'Which of the following is not an OOPS idea?', 'options' => ['Abstraction', 'Exception', 'Encapsulation', 'Polymorphism'], 'answer' => 1],
            ['text' => 'One is a relational algebra operation specifically developed for a relational database', 'options' => ['Select', 'Union', 'Intersection', 'Set difference'], 'answer' => 0],
            ['text' => 'On the darker side of object-oriented design, which of the following risk or issue must not be considered?', 'options' => ['Dynamic allocation and destruction of objects.', 'Paging behavior of running applications', 'Encumbrance of classes', 'Users experience'], 'answer' => 3],
            ['text' => 'What is a cookie?', 'options' => ['Can be read by any Learning Domain', 'Is a data a web server saves to your computer\'s Hard disk via a web browser', 'Cannot be retrieved from your computer and returned to the server', 'Can contain any size of alphanumeric information'], 'answer' => 1],
            ['text' => 'Which of the following true when you analyze relationship between superclass and subclass?', 'options' => ['A subclass can access the members of its superclass, and it can also access non private members.', 'Every object of a superclass is also an object of that class\'s subclass. However, a superclass object is not an object of its class\'s subclasses', 'A superclass method can be overridden in a subclass to declare an appropriate implementation for the subclass.', 'A subclass cannot invoke a constructor of its superclass by using the keyword super, followed by a set of parentheses containing the superclass constructor arguments. This must appear as the first statement in the subclass constructor\'s body.'], 'answer' => 2],
            ['text' => 'Which of the following keywords provide iterative control flow?', 'options' => ['for', 'if statement', 'switch statement', 'break'], 'answer' => 0],
            ['text' => 'Which of the following array methods combines two arrays?', 'options' => ['Join', 'Combine', 'concat', 'Split'], 'answer' => 2],
            ['text' => '_____ are set of instructions that cause a file\'s security policy to be violated.', 'options' => ['Malicious logic', 'Virus', 'Adware', 'Worm'], 'answer' => 0],
            ['text' => 'What command may be used to alter the default permissions for files and directories when they are created?', 'options' => ['Chmod', 'Chgrp', 'Chown', 'Umask'], 'answer' => 3],
            ['text' => 'Which SQL statement enforces referential integrity during physical database design?', 'options' => ['PRIMARY KEY (ID)', 'UNIQUE (ID)', 'FOREIGN KEY (ID) REFERENCES Table_name(ID)', 'ID CHAR(90) NOT NULL'], 'answer' => 2],
            ['text' => 'Which one of the following is the benefit of using software components?', 'options' => ['Reduce reusability of software components', 'Appeals to the working of human cognition', 'Leads to systems that are less resilient to change', 'Increase development risk'], 'answer' => 1],
            ['text' => 'When looking from the outside edge of an HTML element and moving to inside the edge, what order does the padding, margin, and border occur in?', 'options' => ['border, padding, margin', 'padding, border, margin', 'margin, border, padding', 'margin, padding, border'], 'answer' => 2],
            ['text' => 'What holds true for logical and physical topologies?', 'options' => ['Physical topologies show each network\'s IP addressing method', 'Physical topologies are focused on the frame transfer mechanisms used by a network', 'Physical and logical topologies are typically the same', 'Logical topologies describe how a network moves information across devices'], 'answer' => 3],
            ['text' => 'What will be the possible built-in functions to be used to checking the age value to be numeric and greater than 18 and displays an alert message "Not eligible to vote" if any of the above mentioned validations are false?', 'options' => ['alert(), document.write(),isNaN()', 'alert(), isNumeric(),isNull(),parseInt()', 'alert(), document.write(),isNull(),parseInt()', 'alert(), isNaN(),parseInt()'], 'answer' => 3],
            ['text' => 'You are choosing an optical drive format for a client. Which optical disc format supports a data capacity of 25 GB?', 'options' => ['Double-sided, single-layer DVD-R', 'Double-sided, double-layer DVD+R', 'Double-sided, single-layer DVD+R', 'Single-sided, single-layer Blu-ray Disc'], 'answer' => 3],
            ['text' => 'The default property for a text box control is _____', 'options' => ['Password char', 'Text', 'Multiline', 'Enable'], 'answer' => 1],
            ['text' => 'What is the most common reason for an unexpected reboot?', 'options' => ['Overheating', 'Memory leak', 'RFI', 'ESD damage'], 'answer' => 0],
            ['text' => '_____ define goals. _____ are possible development approaches.', 'options' => ['tactical, strategic', 'strategic, tactical', 'internal, external', 'external, internal'], 'answer' => 1],
            ['text' => 'Which of the following is not an e-commerce application?', 'options' => ['Dropper e-commerce', 'Wordpress', 'Magento', 'CubeCart'], 'answer' => 1],
            ['text' => 'After renaming VLAN 3, you wish to now, double-check your changes. How will you validate the name change using a command?', 'options' => ['Switch#show interface vlan 3', 'Switch#show run', 'Switch#show vlan id 3', 'Switch#show vlans'], 'answer' => 3],
            ['text' => 'Which of the following class serves as the superclass for all exception type classes?', 'options' => ['String', 'Catchable', 'Throwable', 'RuntimeExceptions'], 'answer' => 2],
            ['text' => 'The Properties window plays an important role in the development of Visual Basic application. It is mainly used ___', 'options' => ['when opening programs stored on a hard drive.', 'to change how objects look and feel.', 'to set program related options like Program Name, Program Location, etc', 'to allow the developer to graphically design program components'], 'answer' => 1],
            ['text' => '_____ is a powerful tool of object-oriented analysis; and can be used to drive the process of classical analysis, behavior analysis, and Learning Domain analysis.', 'options' => ['Measurement', 'Scenarios', 'Hierarchy', 'Documentation'], 'answer' => 1],
            ['text' => 'If you play music as a background (service), which of the following is not a state in the service lifecycle?', 'options' => ['Running', 'Destroyed', 'Start', 'Paused'], 'answer' => 2],
            ['text' => '_____ initializes app wide resources.', 'options' => ['MainActivity', 'activity_main.xml', 'Activity', 'AndroidManifest.xml'], 'answer' => 0],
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
