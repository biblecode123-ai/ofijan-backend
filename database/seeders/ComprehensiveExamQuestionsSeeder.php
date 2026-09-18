<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComprehensiveExamQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        // The exams table uses exam_title + category_id (there are no
        // title/exam_category_id columns), and questions need created_by plus
        // an exam_questions pivot row to actually appear on the exam.
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Comprehensive Exit Exam'],
            [
                'category_id' => 3,
                'total_time' => 120,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            ['text' => 'How many times is the phrase "In the loop" printed when the following code is executed?', 'options' => ['20', '10', '3', '2'], 'answer' => 3],
            ['text' => 'What is the output of the following code snippet? (a=5, x=1, y=0, z=4; a = (x && y) || ++z)', 'options' => ['51', '52', '41', '48'], 'answer' => 0],
            ['text' => '______ is a function that invokes itself?', 'options' => ['Recursive function', 'Inline function', 'Built in function', 'User defined function'], 'answer' => 0],
            ['text' => 'What is the output of the following code snippet? (ph=15.3, if ph<0 || ph>15 print "Invalid PH value.", if ph<=6.5 print "Acidic", else if ph>6.5 && ph<7.5 print "Neutral", else print "Alkaline")', 'options' => ['Invalid PH Value', 'Neutral', 'Alkaline', 'Invalid PH Value. Alkaline'], 'answer' => 3],
            ['text' => 'What will be the result after executing the following program? func(a,b){a*=5;b+=5;return(a+b);} main(){int x=9, y=3; cout<<func(x,y)<<","<<x<<","<<y;}', 'options' => ['12, 9, 3', '50, 9, 3', '53, 9, 3', '53, 45, 8'], 'answer' => 2],
            ['text' => 'What do arrays do?', 'options' => ['Hold address of a single value', 'Hold one value', 'Hold values of the same type under a single name', 'Hold addresses of values under a single name'], 'answer' => 2],
            ['text' => 'Which of the following statement best describe relational data model?', 'options' => ['It is a database model that allows multiple records to be linked to the same owner file.', 'It structures data in a tree like structure using parent to child relationship.', 'It is a database model to manage data as tuples grouped into relations', 'It is a model that use concepts such as entities, attributes, and relationships'], 'answer' => 2],
            ['text' => 'Which of the following constraint will violate when a data base administrator try to execute the following SQL statement? INSERT INTO Department (Dept_Name, Manager) VALUES (null, 107);', 'options' => ['Domain constraint', 'Key constraint', 'Entity Integrity constraint', 'Referential Integrity constraint'], 'answer' => 2],
            ['text' => 'Consider a relation R (A,B,C,D) with set of functional dependencies F={C->D,C->B,B->C). Which of the following statement is true about R?', 'options' => ['The relation R is in second normal form', 'The relation R is in third normal form', 'The candidate key for R is BC', 'None'], 'answer' => 4],
            ['text' => 'Which schema of the three-schema Architecture describe the structure of the whole database?', 'options' => ['Internal schema', 'Conceptual schema', 'External schema', 'schema'], 'answer' => 1],
            ['text' => 'Which of the following is the disadvantage of a database approach?', 'options' => ['Data consistency', 'Sharing of data', 'Improved data integrity', 'Complexity'], 'answer' => 3],
            ['text' => 'Which of the following is a correct statement about relation? (Choose all that applies)', 'options' => ['Values of each columns is a repeating group/array', 'Values in a column can be from different domain', 'A relation is in the 1NF', 'The sequence of columns and rows is insignificant'], 'answer' => 2], // Interpreted as combined index
            ['text' => 'Which of the following statement is correct about executing the following SQL query on the employee database? SELECT Emp_ID... WHERE Department <> "Sales" and AVG (salary) > 35000...', 'options' => ['the query will execute successfully', 'the query will not execute because Department attribute in Group by statement was not included', 'the query will not execute because we can\'t include aggregate function in the where statement', 'the query will obtain employees of all departments'], 'answer' => 2],
            ['text' => 'In which database security measure is aggregate data are accessible to users by hiding details from users:', 'options' => ['Inference control', 'Access control', 'Integrity control', 'None of the above'], 'answer' => 0],
            ['text' => 'Which of the following query optimization technique used to modify the internal representation of query?', 'options' => ['Systematically estimation', 'Semantic query optimization', 'Cost Estimation', 'Heuristic rules'], 'answer' => 3],
            ['text' => 'Which of the following is not true about locks?', 'options' => ['Locks with large granularity are easier for the DBMS to administer.', 'Locks with small granularity cause more conflicts.', 'Locks with large granularity produce fewer details for the DBMS to track.', 'Locks may have a database-level granularity'], 'answer' => 1],
            ['text' => 'For every transaction T participating in the schedule, if all the operations of T are executed consecutively in the schedule. The schedule is', 'options' => ['Cascaded schedule', 'Serial schedule', 'Cascadeless schedule', 'Recoverable schedule'], 'answer' => 1],
            ['text' => 'A transaction property state about changes applied to the database by a committed transaction must persist in the database?', 'options' => ['Isolation', 'Durability or permanency', 'Atomicity', 'Consistency preservation'], 'answer' => 1],
            ['text' => 'If a transaction does not modify the database until it has committed, it is said to use the ______ technique.', 'options' => ['Undo', 'Late-modification', 'Immediate-modification', 'Deferred-modification'], 'answer' => 3],
            ['text' => 'Which one of the following is false?', 'options' => ['In object-oriented database, data are stored as collections of rows and tables', 'In relational database, data are perceived by users as tables', 'Object oriented database allows object identification and communication', 'Object oriented database allows reusability of objects'], 'answer' => 0],
            ['text' => 'Which of the following is correct about software product in the context of software engineering?', 'options' => ['Software product refers any software created to meet the client\'s requirements.', 'Software product includes design and test documentation.', 'Software product includes requirement specifications, and user manuals.', 'All of the above'], 'answer' => 3],
            ['text' => 'One of the followings is type of requirements associated with quality features of a software.', 'options' => ['Business requirements', 'Functional requirements', 'Non-functional requirements', 'User requirements'], 'answer' => 2],
            ['text' => 'A type of requirement that describes why the software project is needed and used to define the objective of the software is ______.', 'options' => ['Business requirements', 'Functional requirements', 'Non-functional requirements', 'User requirements'], 'answer' => 0],
            ['text' => 'Which of the following is used to model the functionality of software?', 'options' => ['Use case diagram', 'Class diagram', 'E-R diagram', 'Deployment diagram'], 'answer' => 0],
            ['text' => 'Which of the following refers to the deployment platform?', 'options' => ['Use case', 'Tier', 'Layer', 'Component'], 'answer' => 1],
            ['text' => 'Which of the following process model is not suitable to accommodate changes?', 'options' => ['Waterfall', 'Scrum', 'RAD', 'Agile'], 'answer' => 0],
            ['text' => 'Which of the following aims to find errors?', 'options' => ['Requirement Analysis', 'Design', 'Testing', 'None of the above'], 'answer' => 2],
            ['text' => 'Which of the following will work if you want to create a table which looks like the following? (12, -9, 8, 7, 14, -32, -1, 0)', 'options' => ['a', 'b', 'c', 'd'], 'answer' => 2], // Note: Mapping options based on provided text
            ['text' => 'Which of the following is a good candidate to be static?', 'options' => ['The PI field of a circle class', 'A method that displays the salary of an Employee class', 'A method that calculates the hypotenuse of a right-angle triangle class', 'A name field of a Student class'], 'answer' => 0],
            ['text' => 'What is true for the accessModifier in Java?', 'options' => ['It must always be private or public.', 'It can be omitted, but if not omitted it must be private or public.', 'It can be omitted, but if not omitted there are several choices, including private and public.', 'The access modifier must agree with the type of the return value.'], 'answer' => 2],
            ['text' => 'What is the output of the following Java code? FinalExam/Final1 correction...', 'options' => ['Compile error', '25', '4', '5'], 'answer' => 1],
            ['text' => 'Which one of the following is important to implement dynamic Polymorphism?', 'options' => ['Polymorphic variable', 'Method overriding', 'Inheritance', 'All of the above'], 'answer' => 3],
            ['text' => 'What must a non-abstract child do about an abstract method in its parent class?', 'options' => ['A child must override an abstract method inherited from its parent', 'A child must define an additional method', 'A child must not define any method', 'A non-abstract child must define an abstract method'], 'answer' => 0],
            ['text' => 'Which of the following is true?', 'options' => ['A child class can extend a parent or implement an interface, but not do both.', 'A child class can extend just one parent and can implement just one interface.', 'A child class can extend just one parent and can implement zero or more interfaces.', 'A child class can extend zero or more parents, and can implement zero or more interfaces.'], 'answer' => 2],
            ['text' => 'In computers, subtraction is carried out generally by.', 'options' => ['1\'s complement method', '2\'s complement method', 'signed magnitude method', 'BCD subtraction method'], 'answer' => 1],
            ['text' => 'Pick the different', 'options' => ['Decoder', 'Encoder', 'Multiplexer', 'Shift Register'], 'answer' => 3],
            ['text' => 'An operation performed on the contents of a register is known as', 'options' => ['Instruction code', 'Micro-operation', 'Accumulator', 'Register'], 'answer' => 1],
            ['text' => 'Which one is true about RISC computers?', 'options' => ['RISC are with few numbers of registers', 'RISC use complex and efficient machine instructions', 'RISC is with hardwired control unit with pipelining processing', 'RISC uses extensive addressing capabilities'], 'answer' => 2],
            ['text' => 'Which of the following is not a basic element within the microprocessor?', 'options' => ['Microcontroller', 'Arithmetic logic unit (ALU)', 'Register array', 'Control unit'], 'answer' => 0],
            ['text' => 'Which method bypasses the CPU for certain types of data transfer?', 'options' => ['Software interrupts', 'Interrupt-driven I/O', 'Polled I/O', 'Direct memory access (DMA)'], 'answer' => 3],
            ['text' => 'Which bus is bidirectional?', 'options' => ['Address bus', 'Control bus', 'Data bus', 'None of the above'], 'answer' => 2],
            ['text' => 'Error detection, Error Correction and Flow Control tasks are performed on which layers of the OSI reference model?', 'options' => ['Application', 'Presentation', 'Network', 'Transport'], 'answer' => 3],
            ['text' => 'Which of the following statement(s) is/are WRONG? (OSI/Network)', 'options' => ['Internet/Network layer is responsible for routing', 'Physical address can be assigned by the network administrator.', 'Physical layer is concerned with specifying the characteristics of the transmission medium', 'Transport layer provides only unreliable data transmission.'], 'answer' => 1], // Combining B & D
            ['text' => 'Which one of the following Medium Access Control protocols is supported by WLAN (802.11)?', 'options' => ['ALOHA', 'CSMA/CA', 'Token Passing', 'FDMA'], 'answer' => 1],
            ['text' => 'Which one of the following network devices operates on all the layers of the OSI reference model?', 'options' => ['Hub', 'Switch', 'Router', 'Gateway'], 'answer' => 3],
            ['text' => 'Which of the following is an IP address that can be assigned for a host in your LAN?', 'options' => ['127.0.0.0', '9.0.0.1', '192.168.1.256', '172.16.1.27'], 'answer' => 3],
            ['text' => 'Which of the following statement(s) is/are correct? (Switching)', 'options' => ['Circuit Switching and Virtual Packet Switching methods reserve the required resources', 'Circuit switching technique uses store and forward method.', 'In message switching technique, it is not required to create a dedicated path.', 'Packet switching is used mainly for data transmission'], 'answer' => 2], // Combining C & E
            ['text' => 'Which information is not correct about the IP address 172.16.35.72/27?', 'options' => ['172.16.35.64 is one of the subnet addresses.', 'The default mask for the network is 255.255.0.0.', 'It is Class B address.', 'The broadcast address of the second subnet is 172.16.35.255'], 'answer' => 3],
            ['text' => 'Consider an implementation of unsorted singly linked list with a start pointer only. Which of the following operation can be implemented in O(1) time?', 'options' => ['Insertion at the front', 'Insertion at the end', 'Deletion of the front', 'Deletion of the last', 'A & C'], 'answer' => 4],
            ['text' => 'Given the following C++ function, what is the Big O of code? for(int i = 1; i < n; i *= 2) a = i;', 'options' => ['nlogn', 'n²', 'logn', 'n'], 'answer' => 2],
            ['text' => 'Which of the following data structure is more appropriate to represent a heap tree?', 'options' => ['Two dimensional array', 'Doubly linked list', 'Linear array', 'Single linked list'], 'answer' => 2],
            ['text' => 'Linear search is highly inefficient compare to binary search when dealing with ______?', 'options' => ['Small, unsorted arrays', 'Large, sorted arrays', 'Small, sorted arrays', 'Large, unsorted arrays'], 'answer' => 1],
            ['text' => 'For the elements int a[6]={11,13,15,17,19,21}, implementing stack, the elements after pop(); push(9); are:', 'options' => ['9,11,13,15,17,19', '13,15,17,19,21,9', '11,13,15,17,19,9', '9,13,15,17,19,21'], 'answer' => 2],
            ['text' => 'For the elements int a[6]={11,13,15,17,19,21}, implementing queue, the elements after dequeue(); and enqueue(9); are:', 'options' => ['9,11,13,15,17,19', '13,15,17,19,21,9', '11,13,15,17,19,9', '9,13,15,17,19,21'], 'answer' => 1],
            ['text' => 'For the elements int a[6]={11,13,15,17,19,21}, implementing circular queue, the elements after dequeue(); and enqueue(9); are:', 'options' => ['9,11,13,15,17,19', '13,15,17,19,21,9', '11,13,15,17,19,9', '9,13,15,17,19,21'], 'answer' => 1],
            ['text' => 'Which one of the following is false?', 'options' => ['A web browser is a software that runs on a server', 'A user agent renders resources for a user to view', 'A website is a collection of resources in various forms', 'A web page is the basic unit of information storage'], 'answer' => 0],
            ['text' => 'Which one of the following is false about HTTP protocol?', 'options' => ['It is a stateless protocol', 'An HTTP message body can be empty', 'It is a protocol used for communication between a web browser and a web server', 'None of the above'], 'answer' => 3],
            ['text' => 'Which one of the following is the correct syntax for document type declaration in HTML5?', 'options' => ['<doctype html>', '<!doctype html>', '</doctype html>', 'All of the above'], 'answer' => 1],
            ['text' => 'In HTML, how do we create a link to another site?', 'options' => ['<a href="http://www.somedomain.com">click here</a>', '<a url="http://www.somedomain.com">click here</a>', '<a link="http://www.somedomain.com">click here</a>', '<a "http://www.somedomain.com">click here</a>'], 'answer' => 0],
            ['text' => 'Which one of the following form attribute is used to assign the server side script file that processes the form data?', 'options' => ['method', 'action', 'target', 'autocomplete'], 'answer' => 1],
            ['text' => 'What would be the output of the following javascript code? <script type="text/javascript"> x=4+"4"; document.write(x); </script>', 'options' => ['44', '8', '4', 'The code contains an error'], 'answer' => 0],
            ['text' => 'What will be the output of the following PHP code? <?php $color = "maroon"; $var = $color[2]; echo"$var";', 'options' => ['a', 'Error', 'var', 'r'], 'answer' => 3],
            ['text' => 'In PHP, which function initiates a session?', 'options' => ['start()', 's_start()', 'session_start()', 'session_str()'], 'answer' => 2],
            ['text' => 'In php, which one of the following is a super global variable?', 'options' => ['$_GET', '$_POST', '$_SERVER', 'All of the above'], 'answer' => 3],
            ['text' => 'One is not the goal of I/O software', 'options' => ['Buffering', 'Device independence', 'Uniform naming', 'Error handling', 'None of the above'], 'answer' => 4],
            ['text' => 'Hardware device that maps physical address to logical address is', 'options' => ['MMU', 'IRQ', 'DMA', 'Cache', 'Relocation Register'], 'answer' => 0],
            ['text' => 'In terms of speed and storage utilization', 'options' => ['First fit algorithm is better', 'Best fit algorithm is better', 'Worst fit algorithm is better', 'All of the above'], 'answer' => 1],
            ['text' => 'Assuming process execution time is known in advance, for which of the following algorithm(s) can the maximum wait time for a given process be computed at the time the job is submitted?', 'options' => ['Shortest job first', 'Shortest remaining time', 'Priority based', 'Round Robin', 'All of the above'], 'answer' => 0],
            ['text' => 'One is not a problem caused by concurrency of processes', 'options' => ['Race condition', 'Starvation', 'Deadlock', 'Mutual exclusion', 'None'], 'answer' => 3],
            ['text' => 'Which of the following methods can be used to recover deadlock?', 'options' => ['Kill the process', 'Rollback', 'Non-preempt the resource', 'Lock the process'], 'answer' => 0],
            ['text' => 'One deadlock prevention method says, "if a process must wait for a needed resource, it drops all of its previously held resources and tries to acquire all resources gain." These attacks', 'options' => ['Circular wait condition', 'No preemption conditions', 'Mutual exclusion condition', 'Hold and wait condition', 'None of the above'], 'answer' => 1],
            ['text' => 'The data structure used in the standard implementation of Breadth First Search is?', 'options' => ['Stack', 'Array', 'Linked List', 'Queue'], 'answer' => 3],
            ['text' => 'The data structure used in the standard implementation of Depth First Search is?', 'options' => ['Stack', 'Array', 'Linked List', 'Queue'], 'answer' => 0],
            ['text' => 'Recursion is a method in which the solution of a problem depends on', 'options' => ['Larger instances of different problems', 'Larger instances of the same problem', 'Smaller instances of the same problem', 'Smaller instances of different problems'], 'answer' => 2],
            ['text' => 'In recursion, the condition for which the function will stop calling itself is', 'options' => ['Best case', 'Worst case', 'Base case', 'There is no such condition'], 'answer' => 2],
            ['text' => 'If an optimal solution can be created for a problem by constructing optimal solutions for its subproblems, the problem possesses ______ property.', 'options' => ['Overlapping subproblems', 'Optimal substructure', 'Memoization', 'Greedy'], 'answer' => 1],
            ['text' => 'If a problem can be broken into subproblems that are reused several times, the problem possesses ______ property.', 'options' => ['Overlapping subproblems', 'Optimal substructure', 'Memoization', 'Greedy'], 'answer' => 0],
            ['text' => 'If a problem can be solved by combining optimal solutions to nonoverlapping problems, the strategy is called', 'options' => ['Dynamic programming', 'Greedy', 'Divide and conquer', 'Recursion'], 'answer' => 2],
            ['text' => 'Among the following which kind of algorithm is used in the Game tree to make decisions of win/Lose?', 'options' => ['Depth First Search', 'Breadth First Search Algorithm', 'Heuristic Search Algorithm', 'Min/Max Algorithm', 'Greedy Search Algorithm'], 'answer' => 3],
            ['text' => 'Agents\' behavior can be best described by', 'options' => ['Perception sequence', 'Agent function', 'Sensors and Actuators', 'Environment in which agent is performing'], 'answer' => 1],
            ['text' => 'Which type of agent deals with happy and unhappy states?', 'options' => ['Simple reflex agent', 'Model based agent', 'Utility based agent', 'Learning agent'], 'answer' => 2],
            ['text' => 'What is the purpose of "Agent" in Artificial Intelligence?', 'options' => ['Mapping of goal sequence to an action', 'Work without the direct interference of the people', 'Mapping of environment sequence to an action', 'Mapping of precept sequence to an action'], 'answer' => 3],
            ['text' => 'Which of the following is also called as exploratory learning?', 'options' => ['Supervised learning', 'Active learning', 'Unsupervised learning', 'Reinforcement learning', 'None of the Above'], 'answer' => 3],
            ['text' => 'Suppose the predicate F(x,y,t) is used to represent the statement that person x can fool person y at time t. which one of the statements below expresses best the meaning of the formula ∀x∃y∃t(¬F(x,y,t))?', 'options' => ['Everyone can fool some person at some time', 'Everyone cannot fool some person all the time', 'No one can fool some person at some time', 'No one can fool everyone all the time'], 'answer' => 3],
            ['text' => 'What one is the main challenge/s of NLP?', 'options' => ['Handling Tokenization', 'Handling Ambiguity of Sentences', 'Handling POS-Tagging', 'Handling Semantics of Sentences', 'All of the mentioned'], 'answer' => 1],
            ['text' => 'Based on the predefined policy of Network management, controlling access to the network is the task of', 'options' => ['Fault Management', 'Performance Management', 'Security Management', 'Configuration Management', 'None'], 'answer' => 2],
            ['text' => 'A Unix utility which used for checking and repairing file system inconsistencies.', 'options' => ['init', 'halt', 'inittab', 'fsck'], 'answer' => 3],
            ['text' => 'Which one of the following authentication procedures is bounded to user\'s body?', 'options' => ['One-factor authentication', 'Two-factor authentication', 'Three-factor authentication', 'Forth-factor authentication'], 'answer' => 2],
            ['text' => 'A PC obtains its IP address from a DHCP server. If the PC is taken off the network for repair, what happens to the IP address configuration?', 'options' => ['The configuration is permanent and nothing changes.', 'The address lease is automatically renewed until the PC is returned.', 'The address is returned to the pool for reuse when the lease expires', 'The configuration is held by the server to be reissued when the PC is returned.', 'None of the above'], 'answer' => 2],
            ['text' => 'Which command in Microsoft Windows will allow you to verify your IP address, subnet mask, default gateway, and MAC address?', 'options' => ['C:\>ipconfig', 'C:\>ipstatus', 'C:\>ipconfig /all', 'C:\>ping', 'None of the above'], 'answer' => 2],
            ['text' => 'A system that monitors traffic into and out of a network and automatically alerts personnel when suspicious traffic patterns occur, indicating a possible unauthorized intrusion attempt is called a (n)', 'options' => ['IDS', 'Firewall', 'Router', 'Anti-Virus Software', 'None of the above'], 'answer' => 0],
            ['text' => 'You are the administrator of an active directory domain. A user complains to you that he is unable to change his password. No other users have this issue. What is the most likely cause of the problem?', 'options' => ['Insufficient login credentials', 'He is a member of the Administrators group', 'He is not a member of the domain', 'The property "User cannot change password" has been enabled when it was created'], 'answer' => 3],
            ['text' => 'Which one of the following languages over alphabet {0,1} is described by the regular expression (0 + 1)0(0 + 1)0(0 + 1)*', 'options' => ['Strings with substring 00', 'Strings with at least two 0\'s', 'Strings with at most two 0\'s', 'Strings with postfix 1.'], 'answer' => 1],
            ['text' => 'Transition function in FSA maps which pair?', 'options' => ['Q and Σ to Σ', 'Q and Q to Σ', 'Σ and Σ to Q', 'Q and Σ to Q'], 'answer' => 3],
            ['text' => 'A grammar has the following productions: A -> aB | bA | bBa, B -> bB | cA | b. Which one of the following strings is in the language generated by the grammar?', 'options' => ['abbcabbcbbbcbbaca', 'bcbbbcabbcbaa', 'acbcbbbbcaba', 'bbbbcbbbbcba'], 'answer' => 0],
            ['text' => 'When we can say two grammars are equivalent?', 'options' => ['When the languages represented by both grammars are the same', 'When the language derived from one of the grammars become the subset of the other', 'When the alphabets of the two grammars are the same', 'When a single string is member of the language represented by both grammars'], 'answer' => 0],
            ['text' => 'If L1 and L2 are two regular languages, which one of the following is true', 'options' => ['L1 U L2 is a regular language only if empty string is not a member', 'L1* is the same with L2* and are both regular languages', 'L1L2 is also a regular language', 'L1R is a regular language and is equivalent to L1'], 'answer' => 2],
            ['text' => 'Let G = {N,T,P,S} be a grammar where: N={S,A}, T={0,1}, S={S} and P = {S → 11S | 0A | 1A, A → 0 | 1 | 0S} Which one of the following is a sentential form?', 'options' => ['111011110S', '11111101', '0000111001AS', '00001110A'], 'answer' => 0],
            ['text' => 'Which one of the following properties of a graph represents the derivation steps performed to generate a valid string?', 'options' => ['Root of the graph', 'Degree of the vertex', 'Path of a vertex from the root', 'Parent vertex'], 'answer' => 2],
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
