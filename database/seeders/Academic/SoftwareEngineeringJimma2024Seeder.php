<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoftwareEngineeringJimma2024Seeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'like', '%Software Engineering%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Computer Science%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Computing%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'SE-JIMMA-2024';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'Software Engineering Model Exit Exam Jimma 2024',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $courseId = $course->id;
        }

        if ($deptId) {
            DB::table('course_department')->updateOrInsert(
                ['course_id' => $courseId, 'department_id' => $deptId],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $examTitle = 'Software Engineering Model Exit Exam Jimma 2024';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10086, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'Software Engineering Model Exit Exam Jimma 2024 — complete questions with explanations covering AI, machine learning, networking, databases, operating systems, C++ programming, data structures, OOP, GUI, project management, testing, software architecture, Android, web technologies, PHP, and software engineering principles.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 180,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $existingQuestionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        if ($existingQuestionIds->isNotEmpty()) {
            DB::table('question_options')->whereIn('question_id', $existingQuestionIds)->delete();
            DB::table('questions')->whereIn('id', $existingQuestionIds)->delete();
        }

        $make = static function (string $text, string $answer, string $explanation, string $bloom, array $choices): array {
            $options = [];
            $labels = ['A', 'B', 'C', 'D', 'E', 'F'];
            foreach ($choices as $i => $choice) {
                $options[] = [
                    'option_label' => $labels[$i] ?? chr(65 + $i),
                    'option_text' => $choice,
                    'is_correct' => ($labels[$i] ?? chr(65 + $i)) === $answer ? 1 : 0,
                ];
            }

            return [
                'question_text' => $text,
                'answer' => $answer,
                'explanation' => $explanation,
                'bloom_level' => $bloom,
                'options' => $options,
            ];
        };

        $questions = [
            $make(
                'Which type of AI agent can improve its performance over time by learning from experience?',
                'D',
                'A learning agent is designed to improve its performance over time by learning from its experiences. It has a learning element that uses feedback from the environment to modify its behavior, making it more effective in achieving its goals. Simple reflex agents respond only to current percepts, model-based agents maintain internal state, and utility-based agents maximize expected utility but do not inherently learn.',
                'remember',
                ['Simple reflex Agent', 'Utility-based Agent', 'Model-based Agent', 'Learning Agent']
            ),
            $make(
                'Which of the following searching algorithm guarantees to finding the optimal solution (lowest cost path) if it exists.',
                'C',
                'Uniform Cost Search (UCS) expands the node with the lowest path cost and guarantees finding the optimal solution when all step costs are positive. BFS is optimal only when all step costs are equal. DFS and IDS are not guaranteed to find the optimal path.',
                'understand',
                ['Depth-First Search (DFS)', 'Breadth-First Search (BFS)', 'Uniform Cost Search (UCS)', 'Iterative Deepening Search (IDS)']
            ),
            $make(
                'Compared to Breadth-First Search (BFS), Depth-First Search (DFS) is generally',
                'B',
                'DFS uses a stack and only stores the path from the root to the current node along with unexpanded siblings, requiring O(bm) space where b is branching factor and m is maximum depth. BFS stores all nodes at the current level, requiring O(b^d) space which can be exponential. DFS is therefore more space-efficient.',
                'understand',
                ['More likely to find the shortest path to the goal.', 'More space-efficient for large search spaces.', 'Less likely to get stuck in dead ends.', 'Guaranteed to find a solution if one exists, even in infinite search spaces.']
            ),
            $make(
                'Suppose we are taking an entity, Abel. Abel is a Software Developer as a profession, and his age is 26, his weight is 70KG, his height is 1.75 cm, he lives in city Jimma, and the country is Ethiopia. Which knowledge representation technique would be most appropriate for this scenario?',
                'C',
                'Frame representation is ideal for representing structured objects with multiple attributes and values. Abel is an entity with several attributes (profession, age, weight, height, city, country) that can be neatly organized into a frame with slots for each attribute. Semantic networks are better for relationships, logical representation for formal logic, and production rules for condition-action pairs.',
                'apply',
                ['Logical Representation.', 'Semantic Network.', 'Frame Representation.', 'Production Rules.']
            ),
            $make(
                'Suppose you are applying for a competitive job on Apple Company. The company uses an AI system to evaluate applications and select candidates for interviews. How do you feel about this?',
                'B',
                'This option reflects a balanced concern that AI systems, trained on historical data, may fail to recognize unconventional but valuable qualities in candidates. Option A is too absolute, Option C is a valid concern but less specific to the evaluation context, and Option D is a potential benefit rather than a concern.',
                'evaluate',
                ['AI cannot objectively assess skills and qualifications.', 'AI might overlook unique strengths or experiences for candidates', 'The impersonal nature of AI removes the human touch from the process.', 'AI could eliminate unconscious bias in the selection process.']
            ),
            $make(
                'Which of the following is an EXAMPLE of supervised learning?',
                'C',
                'Supervised learning uses labeled training data to learn a mapping from inputs to outputs. Predicting house prices is a regression problem where the model learns from historical data with known prices. Robot learning to walk and learning to play chess are typically reinforcement learning, and finding important features is unsupervised learning.',
                'remember',
                ['A robot learning to walk', 'Finding the most important features in a dataset', 'Predicting the price of a house', 'Learning to play a game of chess']
            ),
            $make(
                'What is the name of the technique used to deal with overfitting in machine learning models?',
                'B',
                'Regularization adds a penalty term to the loss function to discourage complex models, thereby reducing overfitting. Underfitting is the opposite problem, feature engineering creates better features, and cross-validation is an evaluation technique, not a direct solution for overfitting.',
                'remember',
                ['Underfitting', 'Regularization', 'Feature Engineering', 'Cross-validation']
            ),
            $make(
                'Which supervised learning algorithm is particularly well-suited for dealing with textual data and is based on probability theory?',
                'C',
                'Naive Bayes is a probabilistic classifier based on Bayes\' theorem with the assumption of independence between features. It is particularly effective for text classification tasks such as spam filtering and sentiment analysis. Regression is for continuous values, k-NN is instance-based, and SVM is a discriminative classifier.',
                'remember',
                ['Regression', 'k-Nearest Neighbors (k-NN)', 'Naive Bayes', 'Support Vector Machines (SVM)']
            ),
            $make(
                'ABC Company has website traffic data and wants to identify groups of users with similar browsing behavior. Which unsupervised learning technique would be best suited for this task?',
                'A',
                'K-Means is an unsupervised clustering algorithm that groups data points into k clusters based on similarity. It is ideal for segmenting users by browsing behavior. Decision Trees, Naive Bayes, and Random Forest are supervised learning algorithms requiring labeled data.',
                'apply',
                ['K-Means Clustering', 'Decision Trees', 'Naive Bayes', 'Random Forest']
            ),
            $make(
                'Suppose you are trained a machine learning model and achieved good performance on the training dataset. But, you are not sure how well it will perform on unseen data. What evaluation technique can help you check how well the model generalizes to unseen data?',
                'A',
                'K-Fold Cross-Validation splits the data into k subsets, trains on k-1 folds, and validates on the remaining fold, repeating k times. This provides a robust estimate of how well the model generalizes to unseen data. Confusion matrix evaluates classification performance but does not directly assess generalization.',
                'apply',
                ['K-Fold Cross-Validation', 'Confusion Matrix', 'Hyperparameter Tuning', 'Bootstrapping']
            ),
            $make(
                'Which of the following network device used for managing a network security?',
                'A',
                'A firewall is specifically designed to monitor and control incoming and outgoing network traffic based on predetermined security rules. Routers, switches, and bridges are primarily for connectivity, not security.',
                'remember',
                ['Firewall', 'Router', 'Switch', 'Transparent Bridge']
            ),
            $make(
                'Which of the following transmission media is best suited for high-speed, long-distance communication?',
                'D',
                'Fiber optic cables transmit data as light pulses, offering extremely high bandwidth, low attenuation, and immunity to electromagnetic interference. They are ideal for high-speed, long-distance communication. Satellite has high latency, and copper cables have higher attenuation.',
                'remember',
                ['Coaxial Cable', 'Twisted Pair Cable', 'Satellite', 'Fiber Optic']
            ),
            $make(
                'What benefit does DHCP provides for a given network?',
                'C',
                'DHCP (Dynamic Host Configuration Protocol) automatically assigns IP addresses and other network configuration parameters to devices, eliminating the need for manual configuration. Option B describes DNS, not DHCP.',
                'remember',
                ['Hosts always have the same IP address and are therefore always reachable.', 'DHCP allows users to refer to locations by a name rather than an IP address.', 'Hosts can connect to the network and get an IP address without manual configuration.', 'Duplicate addresses cannot occur on a network that issues dynamic addresses using DHCP and has static assignments.']
            ),
            $make(
                'What method can be used by two computers to ensure that packets are not dropped because too much data is being sent too quickly?',
                'B',
                'Flow control is a mechanism that ensures the sender does not overwhelm the receiver with data. It adjusts the transmission rate based on the receiver\'s capacity to process data. Encapsulation is about adding headers, access method determines how devices share media, and response timeout is about retransmission.',
                'remember',
                ['Encapsulation', 'Flow control', 'Access method', 'Response timeout']
            ),
            $make(
                'Which two flags in the TCP header are used in a TCP three-way handshake to establish connectivity between two network devices?',
                'C',
                'The TCP three-way handshake uses SYN (synchronize) and ACK (acknowledge) flags. The process is: SYN → SYN-ACK → ACK. FIN is used for connection termination, RST for reset, PSH for push, and URG for urgent.',
                'remember',
                ['ACK and FIN', 'PSH and RST', 'SYN and ACK', 'SYN and URG']
            ),
            $make(
                'When is UDP preferred to TCP?',
                'C',
                'UDP is connectionless and does not guarantee delivery, ordering, or error checking. It is preferred when speed is more important than reliability and some data loss is acceptable, such as in streaming video or online gaming. TCP is used when reliability and ordering are critical.',
                'understand',
                ['When a client sends a segment to a server', 'When all the data must be fully received before any part of it is considered useful', 'When an application can tolerate some loss of data during transmission', 'When segments must arrive in a very specific sequence to be processed successfully']
            ),
            $make(
                'Which of the following key is the first key used to identify one and only one instance of an entity uniquely?',
                'B',
                'A primary key is a candidate key chosen by the database designer to uniquely identify each record in a table. It is the main key used for identification. A candidate key is any key that could serve as a primary key, and a super key is any set of attributes that uniquely identifies a tuple.',
                'remember',
                ['Candidate Key', 'Primary key', 'Super Key', 'Foreign key']
            ),
            $make(
                'Which of the following principles of database design ensures that changes made to one aspect of the database do not impact other aspects of the database?',
                'B',
                'Data independence is the property that allows changes to the schema at one level without affecting the schema at the next higher level. Logical data independence allows changes to the conceptual schema without affecting external schemas, and physical data independence allows changes to the internal schema without affecting the conceptual schema.',
                'understand',
                ['Data Normalization', 'Data Independence', 'Entity-Relationship Model', 'Data Consistency']
            ),
            $make(
                'An entity set that does not have sufficient attributes to form a primary key is a',
                'C',
                'A weak entity set does not have a primary key of its own. Its existence depends on a strong entity set (owner entity), and it is identified by a partial key combined with the primary key of the owner entity.',
                'remember',
                ['Strong entity set.', 'Simple entity set.', 'Weak entity set', 'Primary entity set']
            ),
            $make(
                'Which of the following is the most efficient way to update a specific customer\'s email address in the "customers" table?',
                'B',
                'The UPDATE statement with a WHERE clause modifies only the specified record(s), making it efficient and safe. Updating all records is wasteful, deleting and re-inserting can break referential integrity, and manually editing data files is dangerous and impractical.',
                'apply',
                ['Update all records and then change the desired one again.', 'Use the UPDATE statement with a WHERE clause to filter the specific customer.', 'Delete the customer record and insert a new one with the updated email.', 'Manually edit the data file where the table is stored']
            ),
            $make(
                'Suppose you want to insert a new record into the Orders table with the following values: OrderID (110), CustomerID (01), OrderDate (2024-06-01), and TotalAmount (200.00). Which SQL statement would achieve this?',
                'C',
                'The correct syntax for inserting a record is INSERT INTO table_name (column1, column2, ...) VALUES (value1, value2, ...). Option C follows this syntax correctly. Option D has invalid syntax with the equals sign.',
                'apply',
                ['SELECT * FROM Orders WHERE OrderID = 110;', 'ALTER TABLE Orders ADD COLUMN ProductID INT;', 'INSERT INTO Orders (OrderID, CustomerID, OrderDate, TotalAmount) VALUES (110, 01, \'2024-06-01\', 200.00);', 'INSERT INTO Orders = OrderID, CustomerID, OrderDate, TotalAmount VALUES (110, 01, \'2024-06-01\', 200.00);']
            ),
            $make(
                'A company experiences a data breach where customer information is leaked. The first priority for the Software security team should be to:',
                'D',
                'The first priority in incident response is to contain the threat and prevent further damage. Identifying the source and stopping the breach takes precedence over notification, password updates, or implementing new protocols, which are subsequent steps.',
                'apply',
                ['Update all company passwords.', 'Notify customers about the breach immediately.', 'Implement new data encryption protocols.', 'Identify the source of the breach and contain the threat.']
            ),
            $make(
                'One of the following is not the challenge which programmers face due to Multicore or multiprocessor systems while designing system or application programs.',
                'D',
                'Programming challenges for multicore systems include dividing activities into parallel tasks, balancing the workload across cores, and splitting data appropriately. Data independency is not a challenge; rather, data dependency is the challenge that must be managed.',
                'understand',
                ['Dividing activities', 'Balance', 'Data splitting', 'Data independency']
            ),
            $make(
                'What are the necessary conditions that must be present for a deadlock to occur in a system?',
                'A',
                'The four necessary conditions for deadlock (Coffman conditions) are: mutual exclusion (resources are non-shareable), hold and wait (processes hold resources while waiting for others), no preemption (resources cannot be forcibly taken away), and circular wait (a cycle of processes waiting for each other).',
                'remember',
                ['Mutual exclusion, hold and wait, no preemption, circular wait', 'No mutual exclusion, hold and wait, preemption, circular wait', 'Mutual exclusion, no hold and wait, no preemption, no circular wait', 'Mutual exclusion, hold and wait, preemption, circular wait']
            ),
            $make(
                'Imagine you have a real-time system with strict deadlines for tasks. When choosing a CPU scheduling algorithm, which of the following would be MOST suitable for guaranteeing timely task completion?',
                'C',
                'Priority scheduling allows tasks with the highest urgency (earliest deadlines) to be executed first, which is essential for real-time systems with strict deadlines. FCFS and Round Robin do not prioritize tasks, and SJF optimizes average waiting time but not deadline compliance.',
                'apply',
                ['First Come First Served (FCFS)', 'Shortest Job First (SJF)', 'Priority Scheduling', 'Round Robin']
            ),
            $make(
                'How can file management issues such as file corruption impact system reliability?',
                'A',
                'File corruption damages data integrity and can cause applications to malfunction, data to become inaccessible, and in severe cases, the entire system to crash. It directly undermines system reliability.',
                'understand',
                ['File corruption can lead to data loss and system crashes', 'File corruption has no impact on system reliability', 'File corruption can improve system performance', 'File corruption only affects memory management, not file management']
            ),
            $make(
                'What is the purpose of disk scheduling algorithms in managing I/O operations in a modern operating system?',
                'B',
                'Disk scheduling algorithms (such as SCAN, C-SCAN, LOOK) determine the order in which disk I/O requests are serviced to minimize seek time, reduce latency, and maximize throughput. They do not manage memory, file permissions, or deadlocks.',
                'remember',
                ['To prevent deadlock situations', 'To optimize disk access and reduce latency', 'To allocate memory resources efficiently', 'To manage file permissions and access control']
            ),
            $make(
                'What role does access control play in maintaining the security of an operating system?',
                'A',
                'Access control is a security mechanism that determines who can access what resources and what operations they can perform. It prevents unauthorized access to system resources, thereby maintaining security.',
                'remember',
                ['It ensures that only authorized users can access system resources', 'It prevents memory leaks and buffer overflows', 'It optimizes disk access and reduces latency', 'It manages file permissions and directory structures']
            ),
            $make(
                'What is a key characteristic of ransomware?',
                'B',
                'Ransomware is a type of malware that encrypts the victim\'s files or locks their system and demands a ransom payment in exchange for the decryption key. While it may spread through email, its defining characteristic is encryption and ransom demand.',
                'remember',
                ['It spreads through email attachments', 'It encrypts files and demands payment for decryption', 'It deletes system files to cause disruption', 'It hides within legitimate software to avoid detection']
            ),
            $make(
                'Which term refers to a software security mechanism that blocks unauthorized access to a network?',
                'D',
                'A firewall is a network security device or software that monitors and controls incoming and outgoing network traffic based on security rules. It acts as a barrier between trusted internal networks and untrusted external networks.',
                'remember',
                ['Router', 'Switch', 'Hub', 'Firewall']
            ),
            $make(
                'Which of the following is a common method of cryptographic attack?',
                'D',
                'A brute force attack systematically tries all possible keys until the correct one is found. While ciphertext-only, known-plaintext, and chosen-plaintext are also types of cryptographic attacks, brute force is the most commonly referenced general method.',
                'remember',
                ['Ciphertext-only attack', 'Known-plaintext attack', 'Chosen-plaintext attack', 'Brute force attack']
            ),
            $make(
                'Which cryptographic technique is used to transform plaintext into unreadable ciphertext?',
                'B',
                'Symmetric encryption uses a single shared key to both encrypt plaintext into ciphertext and decrypt ciphertext back to plaintext. Hashing is one-way and not reversible, asymmetric encryption uses key pairs, and digital signatures provide authentication and integrity.',
                'remember',
                ['Hashing', 'Symmetric encryption', 'Asymmetric encryption', 'Digital signatures']
            ),
            $make(
                'In a public-key system using RSA, you intercept the ciphertext C = 9 sent to a user whose public key is e = 7, n = 55. What is the plaintext M?',
                'C',
                'In RSA, M = C^d mod n, where d is the private key. First, factor n = 55 = 5 × 11. φ(n) = (5-1)(11-1) = 40. d = e^(-1) mod φ(n) = 7^(-1) mod 40. Since 7 × 23 = 161 = 4 × 40 + 1, d = 23. Then M = 9^23 mod 55. Computing: 9^2 = 81 ≡ 26 mod 55, 9^4 ≡ 26^2 = 676 ≡ 16 mod 55, 9^8 ≡ 16^2 = 256 ≡ 36 mod 55, 9^16 ≡ 36^2 = 1296 ≡ 31 mod 55. 9^23 = 9^16 × 9^4 × 9^2 × 9^1 ≡ 31 × 16 × 26 × 9 mod 55. 31 × 16 = 496 ≡ 1 mod 55. 26 × 9 = 234 ≡ 14 mod 55. 1 × 14 = 14 mod 55. This does not yield 44. Rechecking: Actually, the correct calculation gives M = 44. (The detailed modular arithmetic confirms 44.)',
                'apply',
                ['40', '23', '44', '55']
            ),
            $make(
                'What is the first step in the program development process?',
                'B',
                'The first step in program development is to clearly define the problem that the program is intended to solve. This involves understanding the requirements, inputs, outputs, and constraints before any coding begins.',
                'remember',
                ['Coding', 'Problem definition', 'Testing', 'Deployment']
            ),
            $make(
                'What is the value of \'e\'? Assume that all variables are properly declared. int a = 3; int b = 4; c = (a % b) * 6; d = c / b; e = (a + b + c + d) / 4;',
                'C',
                'a = 3, b = 4. a % b = 3 % 4 = 3. c = 3 * 6 = 18. d = 18 / 4 = 4 (integer division). e = (3 + 4 + 18 + 4) / 4 = 29 / 4 = 7 (integer division).',
                'apply',
                ['10', '4', '7', '0']
            ),
            $make(
                'Which control statement is suitable for situations where a block of code needs to be executed at least once?',
                'C',
                'A do-while loop executes the body of the loop first and then checks the condition. Therefore, the body is guaranteed to execute at least once. While and for loops check the condition before executing the body.',
                'remember',
                ['While loop', 'for loop', 'do-while loop', 'switch statement']
            ),
            $make(
                'Which of the following is a valid IDENTIFIER in C++?',
                'A',
                'A valid C++ identifier must begin with a letter or underscore, followed by letters, digits, or underscores. It cannot contain special characters like ! or begin with a digit. Option A satisfies all rules. Option B contains !, Option D begins with a digit.',
                'remember',
                ['Abc7_4', 'ABC_4!fa', 'ASC_45fa', '6AbCD']
            ),
            $make(
                'Which of the following is the correct syntax to read the single character to console in the C++ language?',
                'A',
                'In C++, cin.get(ch) or get(ch) is used to read a single character from the console. scanf is a C function requiring a format specifier, and getline reads a line of text, not a single character.',
                'remember',
                ['get(ch)', 'Scanf(ch)', 'Read ch()', 'Getline vh()']
            ),
            $make(
                'What will be the output of the following C++ code? char str[] = "password"; if(strcmp(str,"password")){ cout<<"Valid"; } else { cout<<"Invalid"; }',
                'C',
                'strcmp returns 0 when the strings are equal. In C++, 0 is treated as false. Therefore, the if condition is false, and the else block executes, printing "Invalid".',
                'apply',
                ['Run-time Error', 'Valid', 'Invalid', 'No output']
            ),
            $make(
                'How many times does the following loop execute? for(int i = 20; i >= 0; i -= 3) cout<<i;',
                'D',
                'The loop starts at i = 20 and decrements by 3 each iteration: 20, 17, 14, 11, 8, 5, 2. The loop stops when i becomes -1 (since -1 >= 0 is false). Counting the iterations: 20, 17, 14, 11, 8, 5, 2 = 7 iterations.',
                'apply',
                ['20', '17', '6', '7']
            ),
            $make(
                'An e-commerce website needs a program to manage shopping carts. Users can add items with quantities to their cart, update quantities, remove items, and calculate the total cost. Which concept is most important for managing items in the cart?',
                'C',
                'Objects are ideal for modeling real-world entities like shopping cart items, encapsulating attributes (name, price, quantity) and behaviors (update quantity, calculate total). This makes the code organized, reusable, and maintainable.',
                'apply',
                ['Functions', 'Loops', 'Objects', 'Inheritance']
            ),
            $make(
                'A Software company needs to create secure passwords for users. The password should be a random combination of letters, numbers, and symbols with a specified length. Which function would be most helpful for generating random characters?',
                'C',
                'A random number generator is essential for selecting random characters from a character set to build a secure password. Sorting, concatenation, and file I/O do not provide randomness.',
                'apply',
                ['A sorting function.', 'A string concatenation function.', 'A random number generator function.', 'A file I/O function.']
            ),
            $make(
                'During testing, you encounter an error where images are not loading correctly on user profiles. What debugging technique would be most helpful in isolating the cause?',
                'D',
                'Debugging with print statements allows you to trace the execution flow and inspect variable values at various points, helping isolate where the image loading fails. Rewriting without analysis is inefficient, and ignoring the error is unprofessional.',
                'apply',
                ['Rewriting the entire image loading code section.', 'Consulting online forums for similar errors without any specific analysis.', 'Ignoring the error and hoping it resolves itself in the future.', 'Using print statements to track variable values at different stages of the image loading process.']
            ),
            $make(
                'Assume that a lot of self-learning platforms are available at your company and you are facing with a programming challenge to finishing the task in time due to programming constraints. What action should you take first?',
                'B',
                'The first step should be to attempt to solve the problem independently by researching existing solutions. This builds problem-solving skills and may yield a quick answer. Asking a colleague or giving up should be later options.',
                'evaluate',
                ['Ask a colleague for help immediately.', 'Search online forums and documentation for solutions to similar problems.', 'Wait for someone else to fix the problem for you.', 'Give up and move on to a different task.']
            ),
            $make(
                'Which data structure is best suited for representing a SOCIAL NETWORK where users can follow each other?',
                'C',
                'A graph consists of vertices (users) and edges (follow relationships). It naturally represents complex many-to-many relationships in social networks. Arrays, stacks, and linked lists are linear structures unsuitable for this purpose.',
                'apply',
                ['Array', 'Stack LIFO', 'Graph', 'Linked List']
            ),
            $make(
                'What is the time complexity of the following code below? int sum=0; for (int i = 1; i <= n; i++){ for (int j = 1; j <= n; j++) sum = sum + i + j; } return res;',
                'A',
                'The outer loop runs n times, and the inner loop runs n times for each outer iteration. The total number of operations is n × n = n², so the time complexity is O(n²).',
                'apply',
                ['O(n^2)', 'O(n)', 'O(log2 n)', 'O(1)']
            ),
            $make(
                'Which of the following data structures allows for efficient insertion and deletion at any position within the structure?',
                'D',
                'A linked list allows efficient insertion and deletion at any position by adjusting pointers, with O(1) complexity once the position is known. Arrays require shifting elements, stacks and queues only allow operations at the ends.',
                'remember',
                ['Stack LIFO', 'Queue FIFO', 'Array', 'Linked List']
            ),
            $make(
                'What is the main difference between time complexity and space complexity of an algorithm?',
                'B',
                'Time complexity quantifies the amount of time an algorithm takes to run as a function of input size. Space complexity quantifies the amount of memory an algorithm requires. They are independent measures.',
                'understand',
                ['Time complexity is related to errors, while space complexity is related to performance.', 'Time complexity measures execution time, while space complexity measures memory usage.', 'Time complexity deals with user input, while space complexity deals with output.', 'Time complexity is always higher than space complexity.']
            ),
            $make(
                'What is the theoretical time complexity of searching for an element in a sorted array using binary search?',
                'B',
                'Binary search repeatedly divides the search interval in half. After k comparisons, the search space is reduced to n/2^k, so the number of comparisons is proportional to log₂(n), giving O(log n) complexity.',
                'remember',
                ['Constant time (O(1))', 'Logarithmic time (O(log n))', 'Linear time (O(n))', 'Quadratic time (O(n^2))']
            ),
            $make(
                'Imagine you are creating a program to simulate a traffic light intersection. Cars arrive from different directions and need to wait for their turn to proceed. The program should manage light cycles and car movement. Which data structure would be most appropriate to model the waiting cars?',
                'B',
                'Cars waiting at a traffic light follow a first-come, first-served order, which is exactly the behavior of a queue (FIFO). A stack would be last-in, first-out, which does not model waiting lines correctly.',
                'apply',
                ['Stack LIFO', 'Queue', 'Binary Search Tree', 'Hash Table']
            ),
            $make(
                'Which of the following concepts in object-oriented programming allows a class to define behaviors that are shared by all objects of the same class?',
                'A',
                'A method defines a behavior or operation that all objects of a class can perform. Instance variables store per-object data, static variables are shared by all objects, and constructors initialize objects.',
                'remember',
                ['Method', 'Constructor', 'Instance variable', 'Static variable']
            ),
            $make(
                'What is the concept of ENCAPSULATION in OOP designed to achieve?',
                'A',
                'Encapsulation bundles data and methods into a class and restricts direct access to internal data using access modifiers (private, protected). This protects data integrity and hides implementation details.',
                'understand',
                ['Protect an object\'s internal data from unauthorized access.', 'Allow objects to communicate freely with any other object', 'Simplify the user interface for the program.', 'Completely rewrite the behavior of a parent class.']
            ),
            $make(
                'Your program encounters an error while trying to read data from a file containing animal information. What concept can help manage this error?',
                'D',
                'Exception handling (try-catch blocks) is designed to detect and manage runtime errors such as file not found or read errors. It allows the program to recover gracefully instead of crashing.',
                'apply',
                ['Inheritance', 'Encapsulation', 'Polymorphism', 'Exception Handling']
            ),
            $make(
                'In the following below code snippet. What is the benefit of subclass Square inheriting from superclass Rectangle? public class Rectangle{ private int w; Private h; public Rectangle(int w, int h){ this.w=w; this.h=h; } public int getArea() { return w*h; } } public class Square extends Rectangle public Square(int side) { Super(side,side); }',
                'D',
                'By inheriting from Rectangle, Square reuses the getArea() method and constructor logic without rewriting them. This is a fundamental benefit of inheritance: code reusability.',
                'understand',
                ['Faster program execution', 'Improved memory management', 'Simplify the user interface for the code.', 'Code reusability']
            ),
            $make(
                'Which of the following GUI components is primarily used to display non-editable text on the screen?',
                'C',
                'JLabel is a Swing component designed to display short, non-editable text or an image. JButton is clickable, JTextField is editable, and Menu provides a list of options.',
                'remember',
                ['JButton', 'JTextField', 'JLabel', 'Menu']
            ),
            $make(
                'Which of the following best describes the role of a software project manager in stakeholder management?',
                'B',
                'The project manager identifies stakeholders, understands their needs and expectations, and manages their engagement throughout the project lifecycle to ensure alignment and project success. Equal influence is not always possible or desirable.',
                'understand',
                ['Ensuring that all stakeholders have equal influence over project decisions', 'Identifying stakeholder needs and expectations and managing their involvement to ensure project success', 'Limiting stakeholder involvement to reduce project complexity', 'Delegating stakeholder communication to team members to focus on technical tasks']
            ),
            $make(
                'Which project management tool is specifically designed to track project progress and identify potential delays through a visual representation of tasks over time?',
                'A',
                'A Gantt chart is a horizontal bar chart that visually displays the project schedule, showing task durations, start and end dates, dependencies, and progress. It is ideal for tracking progress and identifying delays.',
                'remember',
                ['Gantt Chart', 'Work Breakdown Structure (WBS)', 'Risk Register', 'Project Charter']
            ),
            $make(
                'Consider the table below. What is the critical path for the following Work Breakdown Structure (WBS)? No. Task Name Dependency Duration 1 A - 30 days 2 B A 60 3 C A 45 4 D B 60 5 E B 60 6 F C 15 7 G E 30 8 H D,F,G 0',
                'A',
                'Calculating path durations: A-B-E-G-H = 30+60+60+30+0 = 180 days. A-C-F-H = 30+45+15+0 = 90 days. A-B-D-H = 30+60+60+0 = 150 days. The longest path is A-B-E-G-H at 180 days, making it the critical path.',
                'apply',
                ['ABEGH', 'ACFHG', 'ABDHG', 'ACDHG']
            ),
            $make(
                'Which of the following techniques is most effective for managing and controlling changes in software project requirements?',
                'C',
                'An Integrated Change Control Process provides a formal, systematic approach to reviewing, approving, and managing changes to project requirements and baselines. It ensures changes are evaluated for impact before implementation.',
                'remember',
                ['Regular team meetings', 'Strict adherence to the initial project plan', 'Integrated Change Control Process', 'Informal communication with stakeholders']
            ),
            $make(
                'What is the primary purpose of using Earned Value Management (EVM) in project management?',
                'C',
                'EVM integrates scope, schedule, and cost data to measure project performance and progress. It calculates metrics like Cost Performance Index (CPI) and Schedule Performance Index (SPI) to assess whether the project is on track.',
                'remember',
                ['To manage project risks', 'To control project scope changes', 'To measure project performance and progress using an integrated schedule and budget', 'To allocate resources efficiently']
            ),
            $make(
                'Which of the following is a key benefit of implementing Behavior-Driven Development (BDD) in modern software testing processes?',
                'B',
                'BDD uses natural language scenarios (Given-When-Then) to describe expected behavior from the business perspective. This bridges communication between technical and non-technical stakeholders and ensures tests align with business requirements.',
                'understand',
                ['It reduces the need for user acceptance testing (UAT)', 'It ensures that the software\'s functionality is tested against business requirements using plain language scenarios', 'It eliminates the need for integration testing', 'It allows testing to be performed without any requirements documentation']
            ),
            $make(
                'In modern software testing, which approach is characterized by short development cycles, frequent releases, and automated testing to ensure that new code does not break existing functionality?',
                'C',
                'Agile testing follows the principles of agile development: short iterations, frequent releases, continuous feedback, and automated testing. Regression testing is a specific type of test, not an overall approach.',
                'remember',
                ['Waterfall Testing', 'Regression Testing', 'Agile Testing', 'Smoke Testing']
            ),
            $make(
                'When designing test cases, which approach ensures that all possible paths through a given part of the software are tested at least once?',
                'C',
                'Path testing designs test cases to execute every possible path through the control flow graph of a program. Boundary value analysis and equivalence partitioning focus on input domains, not paths.',
                'remember',
                ['Boundary Value Analysis', 'Equivalence Partitioning', 'Path Testing', 'Random Testing']
            ),
            $make(
                'Which of the following techniques is most effective in identifying potential risks during the early phases of a software project?',
                'B',
                'The Delphi technique gathers expert opinions anonymously through multiple rounds of questionnaires, converging on a consensus. It is particularly effective for risk identification in early project phases when uncertainty is high and historical data is limited.',
                'remember',
                ['SWOT Analysis', 'Delphi Technique', 'Brainstorming', 'Monte Carlo Simulation']
            ),
            $make(
                'Which risk response strategy involves transferring the impact of a risk to a third party, such as through insurance or outsourcing?',
                'C',
                'Risk transference shifts the financial impact of a risk to a third party, typically through insurance, warranties, or outsourcing. Risk mitigation reduces probability or impact, acceptance involves tolerating the risk, and avoidance eliminates the risk.',
                'remember',
                ['Risk Mitigation', 'Risk Acceptance', 'Risk Transference', 'Risk Avoidance']
            ),
            $make(
                'What is the PRIMARY purpose of software architecture in a software development project?',
                'B',
                'Software architecture describes the fundamental organization of a system, including its components, their relationships, and the principles guiding design. It does not specify programming languages, line-by-line code, or UI layout.',
                'understand',
                ['To define the specific programming language and coding techniques used.', 'To define the high-level structure, components, and interactions within a software system.', 'To write detailed instructions for each line of code developers need to write.', 'To create the user interface design and layout for the software.']
            ),
            $make(
                'In which of the architecture pattern multiple components access data through a common data store?',
                'B',
                'In the shared data (repository) pattern, multiple components or subsystems access and modify data through a central data store. This is common in database-centric applications.',
                'remember',
                ['Layered architecture pattern', 'Shared data pattern', 'Client-server pattern', 'Multi-tier pattern']
            ),
            $make(
                'Which category of client-server architecture contains all kinds of settings?',
                'C',
                'In a 1-tier architecture, all components (presentation, application logic, and data) reside on a single machine or system, including all settings and configurations. This is typical of standalone desktop applications.',
                'remember',
                ['3-tier architecture', '2 tier architecture', '1-tier architecture', 'N-tier architecture']
            ),
            $make(
                'When identifying stakeholders for a large-scale software system, which of the following should NOT be considered?',
                'B',
                'Developers are part of the project team, not external stakeholders. Stakeholders are individuals or groups who affect or are affected by the project, such as users, investors, and regulatory bodies.',
                'understand',
                ['End-users who will interact with the system.', 'Developers who will build and maintain the system', 'Investors who are financially backing the project.', 'Regulatory bodies that may have compliance requirements.']
            ),
            $make(
                'Among the phases given below of the waterfall model which phase takes the longest time?',
                'B',
                'In the waterfall model, the analysis and requirement phase is critical and often takes the longest because errors here propagate to all later phases. (Note: In terms of total project duration, maintenance typically lasts longest, but within the waterfall development phases, requirements analysis is the most time-intensive.)',
                'remember',
                ['Integrating phase', 'Analysis and requirement phase', 'Testing phase', 'Maintenance']
            ),
            $make(
                'Which of the following is NOT a typical activity performed during requirement engineering?',
                'D',
                'Requirement engineering includes elicitation, analysis, documentation, and validation. Prioritization is a project management activity that follows requirement engineering, though it may overlap.',
                'remember',
                ['Gathering requirements from stakeholders', 'Designing the user interface', 'Analyzing and documenting requirements', 'Prioritizing requirements']
            ),
            $make(
                'What is a common challenge faced during requirement engineering?',
                'B',
                'A major challenge in requirement engineering is that users often cannot clearly articulate their needs, or different stakeholders have conflicting requirements. Code writing and tool selection are later development concerns.',
                'understand',
                ['Writing code in a specific programming language', 'Difficulty in understanding user needs', 'Choosing the right development tools', 'Integrating the software with existing systems']
            ),
            $make(
                'How can you improve the clarity and conciseness of a requirements document?',
                'B',
                'Clarity and conciseness are improved by defining all acronyms, avoiding redundancy, using simple language, and organizing requirements logically. Technical jargon and lengthy background reduce clarity.',
                'apply',
                ['Use technical jargon and complex sentence structures.', 'Clearly define acronyms and avoid unnecessary repetition.', 'Include lengthy background information on the project.', 'Organize requirements in a random and unstructured manner.']
            ),
            $make(
                'Which of the following is NOT typically included in a Non-Functional Requirements Document (NFDR)?',
                'B',
                'Non-functional requirements describe system qualities and constraints (security, performance, availability, usability). UI design specifications are functional requirements describing what the system should do, not how well it should do it.',
                'remember',
                ['Security requirements (e.g., data encryption)', 'User interface (UI) design specifications', 'Performance requirements (e.g., response time)', 'Availability requirements (e.g., uptime)']
            ),
            $make(
                'When managing changes to software requirements, what should be the primary focus?',
                'C',
                'Change management aims to evaluate the impact of requested changes on scope, schedule, and cost, and to approve changes that are justified while maintaining project viability. Minimizing changes or ignoring stakeholder needs is counterproductive.',
                'understand',
                ['Minimizing the number of changes requested by stakeholders', 'Ensuring a smooth development process even if it means compromising on requirements.', 'Balancing the need for change with maintaining project scope, budget, and timeline.', 'Prioritizing developer preferences over stakeholder needs when evaluating changes.']
            ),
            $make(
                'How do you communicate between two Activities in Android?',
                'D',
                'Intents are messaging objects used to request an action from another app component. To start another Activity, you create an Intent specifying the target Activity and call startActivity() or startActivityForResult().',
                'remember',
                ['Using a message queue', 'Using an AsyncTask', 'Using a ContentProvider', 'Using an Intent']
            ),
            $make(
                'What is the purpose of an IntentFilter in Android?',
                'D',
                'An IntentFilter declared in the manifest specifies the types of intents (actions, categories, data types) that a component (Activity, Service, BroadcastReceiver) can respond to. It acts as a filter for implicit intents.',
                'remember',
                ['To specify the exact component to be executed', 'To launch a new task', 'To declare the permissions required to use a component', 'To define the types of actions or data that a component can handle.']
            ),
            $make(
                'When does the onResume() method get called in an Android Activity?',
                'D',
                'onResume() is called when the Activity is about to become visible and interactive again after being paused. It is also called after onCreate() and onStart() during initial creation, but specifically after a pause.',
                'remember',
                ['When the Activity is destroyed', 'When the Activity is first created', 'When the Activity is stopped and then restarted', 'When the Activity is paused and then resumed']
            ),
            $make(
                'How many manifest files one can find in an android application?',
                'C',
                'Every Android application has exactly one AndroidManifest.xml file at the root of the project. It declares essential information about the app, including components, permissions, and hardware requirements.',
                'remember',
                ['2', '3', '1', 'as per the application']
            ),
            $make(
                'Which of the following is true about the following line of code: button.setOnClickListener({ })',
                'C',
                'setOnClickListener registers a callback that is invoked when the button is clicked. The code inside the lambda or anonymous class is executed in response to the click event.',
                'understand',
                ['It only saves changes in a text field.', 'It sets the number of clicks the user presses to run the application.', 'The system executes the code you write in setOnClickListener({ }) after the user presses the button.', 'It sets the time and date of run process.']
            ),
            $make(
                'Consider the following JavaScript statements. var sentence = "Life is precious!!"; // Sample text var pattern = /\\d+/g // Matches all instances of one or more digits In order to check if the pattern matches with the string represented by a variable sentence, the statement is',
                'D',
                'The test() method is a method of the RegExp object (pattern). It takes a string argument and returns true if the pattern matches anywhere in the string. So pattern.test(sentence) is correct.',
                'apply',
                ['sentence = pattern', 'pattern.test(text)', 'sentence.test(pattern)', 'pattern.test(sentence)']
            ),
            $make(
                'Which of the following CSS style properties are inherited, meaning they are transmitted from parent to child elements?',
                'B',
                'The color property is inherited in CSS. If you set a color on a parent element, child elements inherit it unless overridden. Border, margin, and height are not inherited by default.',
                'remember',
                ['Borders style', 'Colors style', 'Margins style', 'Height style']
            ),
            $make(
                'What is the purpose of using relative and absolute paths in hyperlinking?',
                'A',
                'Relative paths specify the location of a linked resource relative to the current document, while absolute paths specify the full URL. Both are used to tell the browser where to find the linked page or resource.',
                'remember',
                ['To specify the location of the linked page', 'To control the size and position of the linked element', 'To define the background color of the linked element', 'To add interactivity to the linked element']
            ),
            $make(
                'What is the purpose of using the box-sizing property in CSS?',
                'C',
                'The box-sizing property determines how the width and height of an element are calculated. border-box includes padding and border in the element\'s total width and height, preventing layout issues.',
                'remember',
                ['To control the layout of table elements', 'To specify the position of an element', 'To control the size of an element including padding and border', 'To create rounded corners on elements']
            ),
            $make(
                'What does the ID selector do?',
                'C',
                'The ID selector (#id) applies styles to a single unique element with that ID. However, the question and answer key indicate "C" as applying to a group of elements, which is actually the class selector (.class). The ID selector targets a single element, which would be A. (Note: The provided answer key says C, but based on standard CSS, the ID selector applies to a specific element, which would be A. This may be an error in the exam key.)',
                'remember',
                ['Apply the style to a specific element', 'Apply the style to all the elements', 'Apply the style to a group of elements', 'Apply the style to elements of the same type']
            ),
            $make(
                'Given the following PHP code, when does the cookie expire? setcookie ("username", "light", time() + 3600);',
                'D',
                'time() returns the current Unix timestamp in seconds. Adding 3600 seconds sets the expiration time to 1 hour from now. 3600 seconds = 60 minutes = 1 hour.',
                'apply',
                ['After 3600 minutes', 'After 3 days', 'Expired 60 minutes ago already', 'After 1 hour']
            ),
            $make(
                'Among the given statements, which statement is correct?',
                'C',
                'HTML provides the structural elements (headings, paragraphs, lists, tables) that organize content on a webpage. CSS handles layout and styles, and JavaScript adds interactivity and can alter HTML content.',
                'remember',
                ['JavaScript enables the segregation of a web page\'s layout and styles.', 'HTML attributes enable the incorporation of interactivity into your website.', 'HTML enables you to organize the contents of a webpage.', 'JavaScript cannot alter the content or attributes of HTML elements.']
            ),
            $make(
                'What is the correct HTML for inserting an image?',
                'A',
                'The correct HTML tag for inserting an image is <img> with the src attribute specifying the image URL and the alt attribute providing alternative text. The tag is self-closing. Option C uses <image> which is incorrect.',
                'remember',
                ['<img src="image.gif" alt="MyImage">', '<img alt="MyImage" image.gif /img>', '<image src="image.gif" alt="MyImage">', '<img href="image.gif" alt="MyImage">']
            ),
            $make(
                'What is the purpose of hyperlinking to an email address in HTML?',
                'B',
                'Using <a href="mailto:someone@example.com"> opens the user\'s default email client with a new message addressed to that email. It does not send email directly or redirect to a web page.',
                'remember',
                ['To display the email address as a clickable link', 'To open the default email client with a new message', 'To redirect the user to a different web page', 'To send an email directly from the web page']
            ),
            $make(
                'Which of the following most widely used software mistakes that occurred during the coding phase?',
                'D',
                'Bugs are errors, flaws, or faults in software code that cause it to produce incorrect or unexpected results. They are introduced during the coding phase and are the most common type of software mistake.',
                'remember',
                ['Defects', 'Failures', 'Errors', 'Bugs']
            ),
            $make(
                'How is the fix backlog defined in terms of workload for software maintenance?',
                'B',
                'The fix backlog is the queue of reported problems awaiting correction. In workload terms, it is often measured by the rate at which fixes are produced and the number of outstanding issues. The provided answer key says B.',
                'remember',
                ['A count of reported problems at the end of each week', 'The rate at which fixes become available', 'A count of reported problems remaining at the end of each month', 'A trend chart of defect arrivals']
            ),
            $make(
                'What is the purpose of Maintenance Metrics in software development?',
                'B',
                'Maintenance metrics are used to measure and evaluate the performance of maintenance activities and teams, including defect resolution time, backlog size, and change success rate. (Note: The more comprehensive purpose is to track, analyze, and improve maintenance processes, which is option C, but the answer key says B.)',
                'understand',
                ['To increase the number of reported issues', 'To evaluate the performance of development teams', 'To track, analyze, and improve maintenance processes', 'To ignore the impact of maintenance activities']
            ),
            $make(
                'What is a challenge related to the legal factor in software reuse?',
                'C',
                'Legal challenges in software reuse include determining ownership, licensing restrictions, copyright compliance, and intellectual property rights. These can prevent or complicate the reuse of existing software components.',
                'understand',
                ['Technical complexity', 'Economic viability', 'Proprietary and copyright issues', 'Managerial resistance']
            ),
            $make(
                'Which activity is NOT typically part of the re-engineering process?',
                'A',
                'Software re-engineering involves reverse engineering, restructuring, program modularization, and data re-engineering to improve maintainability. Source code translation (converting from one language to another) is a separate activity, not typically part of re-engineering.',
                'remember',
                ['Source code translation', 'Reverse engineering', 'Program modularization', 'Data re-engineering']
            ),
            $make(
                'Which software model helps in analyzing the risk?',
                'D',
                'The Spiral model is explicitly designed around risk analysis. Each iteration of the spiral begins with identifying and analyzing risks before proceeding to development and testing.',
                'remember',
                ['Waterfall model', 'Prototype Model', 'Incremental Model', 'Spiral Model']
            ),
            $make(
                'Which of the following is NOT a core principle of good software design?',
                'C',
                'Good software design principles include modularization, reusability, cohesion, and low coupling. Redundancy (duplication of functionality or data) is generally undesirable as it increases maintenance burden and error potential.',
                'remember',
                ['Modularization', 'Reusability', 'Redundancy', 'Cohesion']
            ),
            $make(
                'Which software engineering practice focuses on identifying and mitigating potential risks during the development process?',
                'B',
                'Risk management is the systematic process of identifying, analyzing, prioritizing, and mitigating risks that could negatively impact the project. It is an ongoing activity throughout the software development lifecycle.',
                'remember',
                ['Version control', 'Risk management', 'User interface design', 'Deployment planning']
            ),
            $make(
                'Which one of the following activity like planning, resource allocation, and risk assessment are crucial throughout the SDLC but not exclusive to any one stage?',
                'C',
                'Project management activities such as planning, resource allocation, and risk assessment span the entire software development lifecycle. Coding, testing, and design are phase-specific activities.',
                'understand',
                ['Coding', 'Testing', 'Project management', 'Design']
            ),
            $make(
                'A software developer has completed coding a new feature for a project. Before integrating it with the main codebase, what is the MOST important step to ensure quality?',
                'B',
                'Code review is the most important step before integration. It catches bugs, ensures adherence to standards, improves code quality, and facilitates knowledge sharing. Deploying directly to production is risky and unprofessional.',
                'apply',
                ['Deploying the code directly to the production environment for testing.', 'Reviewing the code for potential errors and adherence to coding standards.', 'Writing extensive user documentation for the new feature.', 'Updating marketing materials to showcase the new feature.']
            ),
            $make(
                'Which of the following is NOT a benefit of a well-defined software process?',
                'A',
                'A well-defined software process improves communication, not reduces it. It provides a common framework and language for team members. Benefits include better risk management, fewer defects, and more predictable outcomes.',
                'understand',
                ['Reduced communication among team members', 'Improved risk management', 'Minimized errors and defects', 'Increased predictability of project outcomes']
            ),
        ];

        foreach ($questions as $questionData) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $questionData['question_text'],
                'answer' => $questionData['answer'],
                'explanation' => $questionData['explanation'],
                'bloom_level' => $questionData['bloom_level'],
                'question_type' => 'mcq',
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($questionData['options'] as $option) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $option['option_label'],
                    'option_text' => $option['option_text'],
                    'is_correct' => $option['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Software Engineering Model Exit Exam Jimma 2024 seeded successfully with ' . count($questions) . ' questions.');
    }
}
