<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ITBedExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10009;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'IT Bed Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 7,
            'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "Which of the following is a type of cyberattack that involves tricking users into revealing sensitive information?", 'answer' => "b", 'explanation' => "Phishing is a social engineering attack used to steal user data, including login credentials and credit card numbers.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the primary purpose of a Router in a network?", 'answer' => "c", 'explanation' => "Routers direct data packets between different networks (routing), ensuring information reaches the correct destination IP address.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In Object-Oriented Programming, what is \"Inheritance\"?", 'answer' => "a", 'explanation' => "Inheritance allows a new class (subclass) to absorb the fields and methods of an existing class (superclass), promoting code reusability.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which SQL command is used to remove all records from a table without deleting the table structure?", 'answer' => "d", 'explanation' => "TRUNCATE removes all rows from a table, whereas DROP deletes the entire table structure and data.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which phase of the SDLC involves fixing bugs and updating the system after it is deployed?", 'answer' => "c", 'explanation' => "The Maintenance phase is the final stage where the system is monitored, repaired, and enhanced over time.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a \"Volatile\" memory?", 'answer' => "a", 'explanation' => "RAM (Random Access Memory) is volatile because it loses its stored data when the power is turned off.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In HTML, which tag is used to create a hyperlink?", 'answer' => "b", 'explanation' => "The <a> (anchor) tag is used to define a link from one page to another.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a characteristic of \"Black Box\" testing?", 'answer' => "c", 'explanation' => "Black box testing focuses on the functional requirements (inputs and outputs) without knowledge of the internal code structure.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the default port number for HTTP?", 'answer' => "a", 'explanation' => "Port 80 is the standard port for unencrypted web traffic (HTTP), while Port 443 is used for HTTPS.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What does ACID stand for in database transactions?", 'answer' => "b", 'explanation' => "ACID stands for Atomicity, Consistency, Isolation, and Durability, ensuring reliable database transactions.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is the largest network in the geographic coverage of services?", 'answer' => "c", 'explanation' => "WAN (Wide Area Network) covers large geographic areas such as cities, countries, or even the entire world.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is not true about PHP language?", 'answer' => "d", 'explanation' => "PHP is a server-side scripting language, not a client-side language like JavaScript.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which transaction property states that \"a transaction should not be interfered with by any other transactions executing concurrently\"?", 'answer' => "a", 'explanation' => "Isolation ensures that concurrent execution of transactions leaves the database in the same state as if they were executed sequentially.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is Count Controlled loop in Visual Basic programming?", 'answer' => "a", 'explanation' => "The For...Next loop is used when the number of iterations is known beforehand (count-controlled).",
                'options' => [
                ]
            ],
            [
                'question_text' => "The purpose of analysis in system analysis and design is?", 'answer' => "a", 'explanation' => "The analysis phase focuses on understanding the business needs and determining the information requirements to support organization functions.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is belonging to the levels of psychomotor domain?", 'answer' => "a", 'explanation' => "Integration (sometimes referred to as Articulation in Simpson’s or Dave’s taxonomy) is a level of the psychomotor domain involving manual or physical skills.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is cardinality of a relationship in database?", 'answer' => "a", 'explanation' => "Cardinality defines the numerical attributes of the relationship between two entities (e.g., one-to-one, one-to-many).",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is an example of Asymmetric Key Algorithm?", 'answer' => "c", 'explanation' => "RSA is a widely used asymmetric (public-key) algorithm. Caesar and Playfair are symmetric/classical ciphers.",
                'options' => [
                ]
            ],
            [
                'question_text' => "__ layer corrects errors which can occur at the physical layer.", 'answer' => "d", 'explanation' => "The Data Link layer is responsible for node-to-node data transfer and error detection/correction from the physical layer.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Copies of data may be stored at multiple sites for better availability, performance, and reliability. This distributed database concept is called?", 'answer' => "b", 'explanation' => "Replication is the process of storing the same data on multiple storage devices or servers.",
                'options' => [
                ]
            ],
            [
                'question_text' => "____ used to measure the maximum data transfer rate of a network in an organization?", 'answer' => "b", 'explanation' => "Bandwidth refers to the maximum capacity of a wired or wireless communications link to transmit data over a network connection in a given amount of time.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What type of possible Color arrangement by using one side of Cable (side_B in RJ-45) is required during in the rollover cabling?", 'answer' => "d", 'explanation' => "In a rollover cable, the pinouts are completely reversed. If Side A is A-B-C-D-E-F-G-H, Side B must be H-G-F-E-D-C-B-A.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which software testing type bring together all of the modules that a program comprises?", 'answer' => "a", 'explanation' => "Integration testing is the phase in software testing in which individual software modules are combined and tested as a group.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Select the wrong statement from the given alternatives below?", 'answer' => "d", 'explanation' => "A Tuple is another name for a record or a row, whereas a \"field\" is another name for an attribute or a column.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A constraint that state \"No value of the attribute should be beyond the allowable limits\" is called?", 'answer' => "d", 'explanation' => "Domain integrity specifies the set of data values that are valid for a column and determines whether null values are allowed.",
                'options' => [
                ]
            ],
            [
                'question_text' => "One end-point of a two-way communication link between two programs or process running on the network is called?", 'answer' => "b", 'explanation' => "A socket is an endpoint in a communication flow between two processes over a network.",
                'options' => [
                ]
            ],
            [
                'question_text' => "I feel that a blackboard is an instructional technology if and only if:", 'answer' => "b", 'explanation' => "Technology becomes \"instructional\" when it is used to deliver or organize content for learning purposes.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following network devices is used to transmit packets to their destinations by charting a path through the sea of interconnected networking devices using different network topologies?", 'answer' => "d", 'explanation' => "Routers operate at the Network Layer (Layer 3) and use routing tables to determine the best path for data packets.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one refers the identification of the major parts of the curriculum plan?", 'answer' => "b", 'explanation' => "Curriculum design refers to the deliberate organization of curriculum parts to facilitate learning.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one is a curriculum type that the learner has no option but to study the prescribed course or subjects?", 'answer' => "d", 'explanation' => "Core curriculum consists of a set of courses that are considered essential for all students.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is Constructive Cost Model (COCOMO) in project management?", 'answer' => "d", 'explanation' => "COCOMO is an algorithmic software cost estimation model that uses a regression formula based on historical data.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following command is use to show the OSPF operation on the interfaces?", 'answer' => "a", 'explanation' => "The \"show ip ospf interface\" command provides OSPF-specific information on a per-interface basis.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is true about symmetric Key Algorithms?", 'answer' => "d", 'explanation' => "Symmetric encryption uses the same (shared) key for both encryption and decryption.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following activity cannot be carried out during project execution?", 'answer' => "d", 'explanation' => "Describing scope and feasibility are part of the initiation and planning phases, which occur before execution begins.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following tag used to embed JavaScript in HTML document?", 'answer' => "d", 'explanation' => "The <script> tag is the standard HTML element used to define or reference executable client-side scripts.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In a mobile user interface allowing users to make mistakes and giving them the opportunity to revoke changes refers to?", 'answer' => "d", 'explanation' => "Tolerance in UI design refers to the ability of the interface to prevent errors or allow users to easily recover from them.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The java database connectivity (JDBC) application program interface (API) that provides communication with database is called?", 'answer' => "c", 'explanation' => "The JDBC Driver is a software component enabling a Java application to interact with a database.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What questions Metaphysics deals with about?", 'answer' => "b", 'explanation' => "Metaphysics is the branch of philosophy that examines the fundamental nature of reality and existence.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A part of the hard disk that the operating system uses as temporary storage is?", 'answer' => "a", 'explanation' => "Virtual memory uses a portion of the hard drive (page file/swap space) to simulate additional RAM.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following tag is used to create links with different HTML pages?", 'answer' => "a", 'explanation' => "The <a> (anchor) tag is used with the href attribute to create hyperlinks.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following command used for canceling privileges?", 'answer' => "d", 'explanation' => "The REVOKE command is used in SQL to remove permissions previously granted to users.",
                'options' => [
                ]
            ],
            [
                'question_text' => "One of the following statements is not correct about an array?", 'answer' => "d", 'explanation' => "In most typed languages (like Java or C++), arrays are homogeneous, meaning they can only store one type of value.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is false about Active directory (AD)?", 'answer' => "c", 'explanation' => "Active Directory is a proprietary directory service developed by Microsoft, not GNU.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Host command in Linux is used for:_______?", 'answer' => "b", 'explanation' => "The host command is a DNS lookup utility used to find the IP address of a domain or vice versa.",
                'options' => [
                ]
            ],
            [
                'question_text' => "If your computer will take a long time to open applications and requests, then what will be the cause of this issue?", 'answer' => "a", 'explanation' => "Slow application loading is often caused by a failing hard drive or poor data cable connections.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is focused on interpreting, analyzing, and evaluating information so as to guide thoughts, beliefs and actions?", 'answer' => "c", 'explanation' => "Reflective thinking involves the active and careful consideration of beliefs or knowledge.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which is not true about projects", 'answer' => "c", 'explanation' => "Educational projects are learner-centered or student-centered activities, not teacher-centered.",
                'options' => [
                ]
            ],
            [
                'question_text' => "___ refers to the management of one or more hardware and software systems.", 'answer' => "a", 'explanation' => "System Administration is the field of work in which someone manages a computer system and its resources.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one works for mental operations of students so as to realize appropriate learning?", 'answer' => "c", 'explanation' => "Learning experiences are the interactions and activities that trigger mental operations leading to learning.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A majority of computer problems are a result of failure of what?", 'answer' => "c", 'explanation' => "Statistically, mechanical drives (Hard Drives) have higher failure rates than solid-state electronics like motherboards or RAM.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Select the Odd?", 'answer' => "b", 'explanation' => "OSPF, RIP, and BGP are Routing Protocols (Layer 3). STP (Spanning Tree Protocol) is a Switching Protocol (Layer 2).",
                'options' => [
                ]
            ],
            [
                'question_text' => "The final phase of the SDLC, in which an information system is systematically repaired and improved, is called?", 'answer' => "a", 'explanation' => "System Maintenance is the ongoing phase after deployment where bugs are fixed and improvements are made.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following MySQL Query is used to insert data from VB GUI Form to the table STUDENT?", 'answer' => "c", 'explanation' => "Option C follows the correct INSERT INTO syntax with the VALUES keyword and proper VB string concatenation.",
                'options' => [
                ]
            ],
            [
                'question_text' => "HTTPS is ___?", 'answer' => "c", 'explanation' => "HTTPS (Hypertext Transfer Protocol Secure) provides encrypted communication and is essential for financial and sensitive data.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is database schema?", 'answer' => "c", 'explanation' => "A schema is the formal description or structure of the entire database, defining how data is organized.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following does not influence the process of education?", 'answer' => "c", 'explanation' => "While a Principal manages a school, the broader \"process of education\" is driven by social, political, and cultural structures.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following command used to retrieve data form the stored database file?", 'answer' => "b", 'explanation' => "The SELECT statement is the primary DML command used to query or retrieve data from a database.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following Java keyword is used to declare an exception?", 'answer' => "b", 'explanation' => "The \"throws\" keyword is used in a method signature to declare that the method might throw specific exceptions.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the application of manifest file in the context of mobile application?", 'answer' => "c", 'explanation' => "The manifest file (e.g., AndroidManifest.xml) acts as the glue that defines components, permissions, and app structure.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one is the correct HTML tag that used to run the lists in below? (1. Cyber Security...)", 'answer' => "b", 'explanation' => "An ordered list <ol> is used for numbered sequences, with <li> for individual items.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is the reason to have objectives in a lesson plan?", 'answer' => "c", 'explanation' => "Objectives serve as benchmarks to show if the intended learning or \"attainment\" of the lesson has been reached.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following Keyword is used to declare Variables in VB at local or block level?", 'answer' => "c", 'explanation' => "The \"Dim\" (Dimension) keyword is the standard way to declare local variables in Visual Basic.",
                'options' => [
                ]
            ],
            [
                'question_text' => "ABC Company has daily transactions... Data must be secured and free from man-made and natural attacks. What solution is advisable?", 'answer' => "b", 'explanation' => "To protect against natural attacks (like fires/floods) and man-made issues, regular backups are the primary defense for data recovery.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Identify from the following group of action verbs that are not used to write specific educational objectives.", 'answer' => "a", 'explanation' => "Action verbs must be observable and measurable. Verbs like \"understand\" or \"know\" are internal mental states and difficult to measure directly.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is a proprietary cryptographic network tool for secure data communication between two networked computers?", 'answer' => "b", 'explanation' => "SSH (Secure Shell) provides a secure, encrypted channel over an unsecure network, protecting data communication.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The developed mobile applications can be launched to users in the following ways except?", 'answer' => "a", 'explanation' => "While Microsoft offers cloud services (Azure), the primary \"launch\" or distribution points for mobile apps are App Stores (Apple, Google, Amazon).",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following statement is not true?", 'answer' => "c", 'explanation' => "Option C represents a conflict-serializable schedule. In database theory, if a schedule is serializable, it is considered correct and recoverable in this context.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Films, filmstrips, television, video, multimedia can be named as:", 'answer' => "a", 'explanation' => "These media types combine both sound (audio) and visual elements, classifying them as Audiovisual media.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following cisco’s router command is used to assign name GC to the router?", 'answer' => "a", 'explanation' => "The correct syntax in Cisco IOS global configuration mode is \"hostname [name]\".",
                'options' => [
                ]
            ],
            [
                'question_text' => "___ is a network security device that monitors incoming and outgoing network traffic and permits or blocks data packets based on a set of security rules.", 'answer' => "c", 'explanation' => "A firewall acts as a barrier, filtering traffic based on predefined security rules.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following PHP Programming is used to find the length of a string?", 'answer' => "b", 'explanation' => "The strlen() function in PHP is specifically designed to return the length of a given string.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following loop will always execute the block of code once, it will then check the condition, and repeat the loop while the specified condition is true in PHP programming", 'answer' => "d", 'explanation' => "A \"do...while\" loop is an exit-controlled loop, ensuring the code block runs at least once before the condition is evaluated.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following routing protocol is used to connect two autonomous systems?", 'answer' => "b", 'explanation' => "BGP (Border Gateway Protocol) is the standard Exterior Gateway Protocol (EGP) used to exchange routing information between different autonomous systems.",
                'options' => [
                ]
            ],
            [
                'question_text' => "All of the followings are true about lecture method except", 'answer' => "a", 'explanation' => "The lecture method is primarily a verbal presentation where the teacher speaks to the class.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The concurrency problem occurs when two transactions that access the same database items have their operations interleaved in a way that makes the value of some database items incorrect during concurrent operation is called?", 'answer' => "d", 'explanation' => "The Lost Update problem occurs when two transactions select the same row and then update the row based on the values originally selected, with the second update overwriting the first.",
                'options' => [
                ]
            ],
            [
                'question_text' => "One of the following is not the benefits of reflection in education.", 'answer' => "b", 'explanation' => "While reflection improves teaching quality and confidence, \"power of resistant\" is not a standard educational outcome of the reflective process.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Alice Want to share data from her own laptop to Bob’s Laptop: Which type of cable is required?", 'answer' => "c", 'explanation' => "A Cross Over cable is used to connect two similar devices (like two laptops) directly without a switch or hub.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following sequence of project management process phases are stated correctly?", 'answer' => "d", 'explanation' => "The standard order is Initiating (starting), Planning (designing), Executing (building), and Closing (finishing).",
                'options' => [
                ]
            ],
            [
                'question_text' => "___ is the Request and Response Protocol.", 'answer' => "d", 'explanation' => "HTTP (Hypertext Transfer Protocol) is the foundational request-response protocol used for data communication on the World Wide Web.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following PHP function is used to search string or character within a string?", 'answer' => "d", 'explanation' => "The strpos() function finds the position of the first occurrence of a substring in a string.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Aster is working as a chief executive secretary... Her computer is dead and not starts at all. What will be your recommended solution?", 'answer' => "b", 'explanation' => "When a computer does not start (no power at all), the first logical step is to check the Power Supply Unit (PSU) and voltages.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A graphic representation that illustrates the movement of data between external entities, processes and data stores within a system is called?", 'answer' => "d", 'explanation' => "A Data Flow Diagram (DFD) maps out the flow of information for any process or system.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A type of visibility that enables the members of the class to be accessed by any class is called?", 'answer' => "a", 'explanation' => "The \"Public\" access modifier allows a class member to be accessed from any other class in the application.",
                'options' => [
                ]
            ],
        ];

        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'exam_id' => $examId, 'question_text' => $q['question_text'], 'answer' => $q['answer'], 'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId, 'option_label' => $o['label'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
