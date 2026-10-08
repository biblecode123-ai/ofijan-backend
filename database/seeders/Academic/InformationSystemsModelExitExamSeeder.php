<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InformationSystemsModelExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Information Systems Model Exit Exam...');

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

        // 2. Resolve or create Information Systems Department
        $departmentId = DB::table('departments')
            ->where('name', 'Information Systems')
            ->whereNull('deleted_at')
            ->value('id');

        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Information Systems',
                'abbreviation' => 'IS',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // 3. Create or update the Exam record
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Information Systems Model Exit Exam'],
            [
                'description' => 'Comprehensive Information Systems Model Exit Examination with 93 detailed questions covering AI, Machine Learning, Data Mining, Networks, Databases, Security, Software Engineering, Knowledge Management, and Project Management.',
                'academic_year' => '2015 E.C.',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 150,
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

        // 6. Questions definition (93 Questions)
        $questions = [
            [
                'part' => 'Artificial Intelligence & Neural Networks',
                'text' => "Which of the following is not correct about artificial neural network (ANN)?",
                'options' => ['It is a model of computation inspired by the structure of neural networks in the brain.', 'It consists of a large number of basic computing devices (neurons) that are connected to each other in a complex communication network.', 'Neural networks involve short training times and are therefore less suitable for applications where this is feasible.', 'None of the above'],
                'answer' => 2, // C
                'explanation' => "Neural networks typically require long training times, not short.",
            ],
            [
                'part' => 'Artificial Intelligence & Intelligent Agents',
                'text' => "Anything that perceives its environment through sensors and acting upon that environment through actuators is:",
                'options' => ['Actor', 'Agent', 'Stakeholder', 'All'],
                'answer' => 1, // B
                'explanation' => "An agent perceives through sensors and acts through actuators.",
            ],
            [
                'part' => 'Programming Fundamentals & Control Structures',
                'text' => "What is the difference between do while loop and while loop?",
                'options' => ['While loops test the loop condition at the top, but do...while checks at the bottom', 'Do while loop will always execute at least once, whereas a while loop may never execute', 'Do while loops start tests at the top, but while loop checks at the bottom', 'A and B are answer'],
                'answer' => 3, // D
                'explanation' => "Both A and B are correct.",
            ],
            [
                'part' => 'Object-Oriented Programming & Access Modifiers',
                'text' => "A level of design visibility when the method provides behavior needed internally within the class hierarchy, but not externally is:",
                'options' => ['Protected', 'Extended', 'Public', 'Private'],
                'answer' => 0, // A
                'explanation' => "Protected members accessible within class hierarchy but not externally.",
            ],
            [
                'part' => 'Machine Learning & Model Evaluation',
                'text' => "If you are randomly partitioned the dataset into two non-overlapping parts like 80% : 20%. Hence, these two parts are used for:",
                'options' => ['None of the above', 'Testing only', 'Testing and training respectively', 'Training and testing respectively'],
                'answer' => 3, // D
                'explanation' => "80% training, 20% testing.",
            ],
            [
                'part' => 'Artificial Intelligence Classifications',
                'text' => "A type of AI that tries to automate problems based on the specific area of interest can be termed as:",
                'options' => ['Strong AI', 'General AI', 'Deep AI', 'Weak AI'],
                'answer' => 3, // D
                'explanation' => "Weak AI (narrow AI) focuses on specific tasks.",
            ],
            [
                'part' => 'Database Systems & SQL DDL',
                'text' => "If we say the above table is Employee table and created under database called XY-company; how can we create this database by using SQL statement?",
                'options' => ['Create database XY-company;', 'Add database XY-company;', 'Create XY-company database;', 'Create table XY-company;'],
                'answer' => 0, // A
                'explanation' => "CREATE DATABASE XY-company; is correct SQL syntax.",
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => "Which one of the following shows the correct process of lessons learned systems?",
                'options' => ['Verify → Collect → Store → Disseminate the lesson', 'Collect → Verify → Store → Disseminate the lesson', 'Collect → Disseminate → Verify → Store the lesson', 'Collect → Verify → Disseminate → Store the lesson'],
                'answer' => 1, // B
                'explanation' => "Collect → Verify → Store → Disseminate.",
            ],
            [
                'part' => 'Organizational Behavior & Human Resources',
                'text' => "Select one that refers how employee commitment can be encouraged in an organization?",
                'options' => ['By working together', 'By respecting employee need', 'By having fun and playing together', 'All'],
                'answer' => 3, // D
                'explanation' => "All these encourage employee commitment.",
            ],
            [
                'part' => 'Computer Networks & IP Subnetting',
                'text' => "What is the full subnet mask for address 172.16.5.10/28?",
                'options' => ['255.255.255.248', '255.255.255.190', '255.255.255.224', '255.255.255.240'],
                'answer' => 3, // D
                'explanation' => "/28 = 255.255.255.240.",
            ],
            [
                'part' => 'Information Retrieval & Relevance Assessment',
                'text' => "A relevance judgment of query and document which relates to user's current needs is:",
                'options' => ['Subjective', 'Cognitive', 'Situational', 'Dynamic'],
                'answer' => 2, // C
                'explanation' => "Situational relevance relates to current needs.",
            ],
            [
                'part' => 'E-Commerce & Digital Business Models',
                'text' => "A form of e-commerce application in which businesses must develop attractive electronic marketplaces to sell products and services to consumers is:",
                'options' => ['Consumer-to-Consumer', 'Business-to-Consumer', 'Business-to-Business', 'All'],
                'answer' => 1, // B
                'explanation' => "Business-to-Consumer (B2C).",
            ],
            [
                'part' => 'Software Engineering & Design Reviews',
                'text' => "Why software design work products are needed to be reviewed on each stage of design?",
                'options' => ['Clarity', 'Correctness', 'Completeness', 'All'],
                'answer' => 3, // D
                'explanation' => "All are reasons for reviewing design work.",
            ],
            [
                'part' => 'Knowledge Management & Organizational Value',
                'text' => "One of the following is a good reason the need for applying knowledge sharing systems in organizations?",
                'options' => ['To minimize profit or revenue', 'To increase customer gratification or retention', 'To unhurried time to market with product', 'A and C are answer'],
                'answer' => 1, // B
                'explanation' => "Knowledge sharing increases customer satisfaction/retention.",
            ],
            [
                'part' => 'Programming Fundamentals & Type Systems',
                'text' => "The process that converts a value of one data type to another data type is referred as:",
                'options' => ['Moving', 'Typecasting', 'Casting conversion', 'B and C are answer'],
                'answer' => 3, // D
                'explanation' => "Both typecasting and casting conversion are correct.",
            ],
            [
                'part' => 'Knowledge Management & Knowledge Engineering',
                'text' => "The process of building a knowledge base through extracting the knowledge from the domain expert or documents is called:",
                'options' => ['Knowledge storage', 'Knowledge sharing', 'Knowledge engineering', 'Knowledge application'],
                'answer' => 2, // C
                'explanation' => "Knowledge engineering extracts knowledge from experts/documents.",
            ],
            [
                'part' => 'Knowledge Management & SECI Model',
                'text' => "How knowledge management can facilitate or accomplish employee learning?",
                'options' => ['Through externalization', 'By socialization and internalization', 'Via reduce the number of employee', 'A and B are answer'],
                'answer' => 3, // D
                'explanation' => "Externalization + socialization/internalization.",
            ],
            [
                'part' => 'Information Retrieval & Text Modeling',
                'text' => "Information retrieval system uses index terms which represent a document as it can be searchable is:",
                'options' => ['Corpus', 'Bag of words', 'Vectors', 'Structures'],
                'answer' => 1, // B
                'explanation' => "Bag of words represents document as collection of index terms.",
            ],
            [
                'part' => 'Data Mining & Data Warehousing',
                'text' => "Among the following option identify the one which is not incorporated from other domain in data mining?",
                'options' => ['Statistics', 'Visualization', 'Data warehouse', 'None of the above'],
                'answer' => 2, // C
                'explanation' => "Data warehouse is a data mining concept, not incorporated from another domain.",
            ],
            [
                'part' => 'Multimedia Systems & Definition',
                'text' => "The presentation of a (usually interactive) computer application, incorporating media elements such as text, graphics, video, animation, and sound, on a computer is:",
                'options' => ['Human machine interaction', 'Human computer interaction', 'Multimedia', 'Geographic information systems'],
                'answer' => 2, // C
                'explanation' => "Multimedia integrates multiple media types.",
            ],
            [
                'part' => 'Computer Networks & Host Capacity',
                'text' => "What is the maximum number of IP addresses that can be assigned to hosts on a local subnet that uses the 255.255.255.192 subnet mask?",
                'options' => ['32', '55', '60', '62'],
                'answer' => 3, // D
                'explanation' => "/26 gives 2^6 - 2 = 62 usable hosts.",
            ],
            [
                'part' => 'Information Security & Vulnerabilities',
                'text' => "Which one of the following is an example of vulnerabilities in company?",
                'options' => ['Flaw in a software package or hardware', 'Financial loss', 'Terrorist', 'Hacker'],
                'answer' => 0, // A
                'explanation' => "A flaw in software/hardware is a vulnerability.",
            ],
            [
                'part' => 'Machine Learning & Ensemble Methods',
                'text' => "What is an ensemble modeling in machine learning?",
                'options' => ['Combining of multiple machine learning models to create more powerful models', 'Combining of statistical techniques to create a model that produces a unified prediction', 'Use a combination of models to decrease the accuracy of model', 'A and B are answer'],
                'answer' => 3, // D
                'explanation' => "Ensemble combines models for better predictions.",
            ],
            [
                'part' => 'Organizational Behavior & Employee Engagement',
                'text' => "Which one of the following refers an emotional response which an employee has towards his/her organization?",
                'options' => ['Strategic alignment', 'Organizational change', 'Organizational commitment', 'None'],
                'answer' => 2, // C
                'explanation' => "Organizational commitment.",
            ],
            [
                'part' => 'Multimedia Systems & Media Classification',
                'text' => "Which one of the following cannot be static media?",
                'options' => ['Graphics', 'Still images', 'Alphanumeric data', 'Animation'],
                'answer' => 3, // D
                'explanation' => "Animation is dynamic media.",
            ],
            [
                'part' => 'Database Systems & SQL DDL/DML',
                'text' => "Which SQL statement is correct to delete all the instances from the table without deleting the table?",
                'options' => ['DELETE Employee table;', 'DELETE Employee;', 'TRUNCATE Employee table', 'TRUNCATE table Employee;'],
                'answer' => 3, // D
                'explanation' => "TRUNCATE TABLE Employee; removes all rows without deleting table.",
            ],
            [
                'part' => 'Programming Fundamentals & Identifiers',
                'text' => "Which of the following options is invalid identifier in java?",
                'options' => ['7button7', 'm_inputField1', '_value', 'Welcome1'],
                'answer' => 0, // A
                'explanation' => "Identifiers cannot start with a digit.",
            ],
            [
                'part' => 'Programming Fundamentals & String Methods',
                'text' => "Which of the following string method that returns a new string that replaces the first matching substring in this string with the new substring?",
                'options' => ['trim()', 'replace()', 'toUpperCase()', 'replaceFirst()'],
                'answer' => 1, // B
                'explanation' => "replace() replaces matching substrings.",
            ],
            [
                'part' => 'Information Systems & Enterprise Networks',
                'text' => "The primary information technology infrastructure that supports the e-business applications inside of many companies is:",
                'options' => ['Internet', 'Intranet', 'Extranet', 'All'],
                'answer' => 1, // B
                'explanation' => "Intranet supports internal e-business applications.",
            ],
            [
                'part' => 'Artificial Intelligence & Search Strategies',
                'text' => "In (an) ______ searching strategies, the agent will use the information available during the problem definition.",
                'options' => ['Informed search', 'Both informed and uninformed search', 'Depth First Search', 'Uninformed search'],
                'answer' => 0, // A
                'explanation' => "Informed search uses domain knowledge.",
            ],
            [
                'part' => 'Web Development & Client-Side JavaScript',
                'text' => "Which statement is correct about how to add JavaScript to your HTML file?",
                'options' => ['The const keyword can either be placed inside the head or body', 'The <script> tag can either be placed inside the head or body', 'The <onclick> event can either be placed inside the head or body', 'The <style> tag can either be placed inside the head or body'],
                'answer' => 1, // B
                'explanation' => "<script> tag can be placed in head or body.",
            ],
            [
                'part' => 'Software Engineering & OOAD',
                'text' => "Which one of the following describes some typical input artifacts for object-oriented design?",
                'options' => ['Conceptual model', 'Use case', 'User interface', 'All of the above'],
                'answer' => 3, // D
                'explanation' => "All are typical OOD input artifacts.",
            ],
            [
                'part' => 'IT Project Management & Team Dynamics',
                'text' => "In which phase of project team, heated discussions, disagreements and struggle for team leadership occur?",
                'options' => ['Storming', 'Performing', 'Forming', 'Norming'],
                'answer' => 0, // A
                'explanation' => "Storming phase involves conflicts and leadership struggles.",
            ],
            [
                'part' => 'Systems Analysis & Design',
                'text' => "Among the following one is false regarding system analysis.",
                'options' => ['It is all about discovery of the solution for the system rather than invention', 'It is all about problem of the system rather than the solution', 'It is all about how to solve the problem of the system rather than what to be solved', 'It is a process of separating a system into its component parts'],
                'answer' => 2, // C
                'explanation' => "System analysis focuses on \"what\" not \"how\".",
            ],
            [
                'part' => 'Multimedia Systems & Compression',
                'text' => "Most multimedia graphic formats use:",
                'options' => ['Lossy compression', 'Lossless compression', 'Uncompressed', 'None'],
                'answer' => 0, // A
                'explanation' => "Most use lossy compression (JPEG, MP3, MP4).",
            ],
            [
                'part' => 'Information Security & Remote Access',
                'text' => "Suppose Mr. Chala has found threats and vulnerabilities within an IT infrastructure particularly in remote access domain. So, which one of the following common threats and vulnerabilities in remote access domain?",
                'options' => ['Brute-force password attacks on access and private data', 'Authorized remote access to resources', 'Data leakage from remote access or lost storage devices', 'A and C are answer'],
                'answer' => 3, // D
                'explanation' => "Brute-force attacks and data leakage.",
            ],
            [
                'part' => 'Computer Networks & Digital Convergence',
                'text' => "A type of digital convergence which is a common use of the physical network infrastructures, such as backbones and local exchange capacity is:",
                'options' => ['Network convergence', 'Service convergence', 'Industry convergence', 'Market convergence'],
                'answer' => 0, // A
                'explanation' => "Network convergence.",
            ],
            [
                'part' => 'IT Project Management & Cost Management',
                'text' => "Aggregating the estimated costs of individual activities or work packages to establish a cost baseline is:",
                'options' => ['Cost Budgeting', 'Cost planning', 'Cost Control', 'Cost Estimating'],
                'answer' => 0, // A
                'explanation' => "Cost Budgeting.",
            ],
            [
                'part' => 'Data Mining & Class Imbalance',
                'text' => "Which approaches of improving the classification accuracy of class-imbalanced data, works by resampling the positive tuples?",
                'options' => ['Under sampling', 'Over sampling', 'Threshold moving', 'Ensemble techniques'],
                'answer' => 1, // B
                'explanation' => "Over-sampling resamples positive tuples.",
            ],
            [
                'part' => 'Information Security & System Complexity',
                'text' => "Which of the following is the correct reason about the problems of avoiding/solving all security problems once for all?",
                'options' => ['Rapid innovation constantly generates new technology with new vulnerabilities', 'Information security is a second thought when developing IS', 'More effective and efficient attack technique and tools are being developed', 'All the above'],
                'answer' => 3, // D
                'explanation' => "All contribute to the impossibility.",
            ],
            [
                'part' => 'Computer Networks & Host Capacity',
                'text' => "What is the Number of hosts per subnet for subnet masks 255.128.0.0?",
                'options' => ['2^23 - 2', '2^24 - 2', '2^25', '2^22'],
                'answer' => 0, // A
                'explanation' => "/9 gives 23 host bits → 2^23 - 2.",
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => "Depend on the above table what is the precision of Doc. 45?",
                'options' => ['0.67', '0.20', '0.50', '0.10'],
                'answer' => 0, // A
                'explanation' => "Precision = 2/3 = 0.67.",
            ],
            [
                'part' => 'C++ Programming & Pointers',
                'text' => "In C++ programming, among the following which one is the general syntax to declare a pointer variable?",
                'options' => ['Data-type *var-name;', 'Data-type $var-name;', 'Data-type !var-name;', 'None of the above'],
                'answer' => 0, // A
                'explanation' => "Data-type *var-name; declares a pointer.",
            ],
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => "Methods that are not interface methods and that do not provide implementations must be declared using keyword:",
                'options' => ['Object', 'abstract', 'Class', 'Float'],
                'answer' => 1, // B
                'explanation' => "abstract.",
            ],
            [
                'part' => 'Information Security & Identity Management',
                'text' => "The process of providing identifying information, such as a username, a logon ID, or an account number is known as:",
                'options' => ['Authentication', 'Mitigation', 'Authorization', 'Identification'],
                'answer' => 3, // D
                'explanation' => "Identification = providing identifying information.",
            ],
            [
                'part' => 'Knowledge Management Systems',
                'text' => "From the following characteristics of knowledge which one has consequences or provides challenges for the design of knowledge management system?",
                'options' => ['Transfer of knowledge', 'Economic differences to information', 'Protection of knowledge', 'All the above'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Information Security & Cryptography',
                'text' => "Using the same key to encrypt and decrypt a message referred to as:",
                'options' => ['Symmetric key ciphers', 'Asymmetric key cipher', 'Private key encryption', 'A and C are answer'],
                'answer' => 3, // D
                'explanation' => "Symmetric key = private key encryption.",
            ],
            [
                'part' => 'Database Systems & SQL DDL',
                'text' => "Which SQL statement is correct to delete the attribute Sex?",
                'options' => ['Employee DROP column Sex ALTER table;', 'DROP column Sex ALTER table Employee;', 'ALTER table Employee DROP column Sex;', 'Sex ALTER table Employee DROP column;'],
                'answer' => 2, // C
                'explanation' => "ALTER TABLE Employee DROP COLUMN Sex;.",
            ],
            [
                'part' => 'Object-Oriented Programming & Access Modifiers',
                'text' => "A level of design visibility which can only be invoked by other methods in the class in which it is defined, but not in the subclasses?",
                'options' => ['Private', 'Protected', 'Public', 'Extended'],
                'answer' => 0, // A
                'explanation' => "Private members accessible only within same class.",
            ],
            [
                'part' => 'Data Mining & Organizational Barriers',
                'text' => "Which one of the following is correct about barriers to the use of data mining techniques?",
                'options' => ['Lack of dataset to support the analysis', 'Unlimited computing power to perform the mathematical calculations', 'Availability of dataset to support the analysis', 'None of the above'],
                'answer' => 0, // A
                'explanation' => "Lack of dataset is a barrier.",
            ],
            [
                'part' => 'Artificial Intelligence & Logic Inference',
                'text' => "Suppose if A→B where A and B are facts. Given A, the output will be B. What inference method can be applied to derive B?",
                'options' => ['Syllogism', 'Modus tollens', 'Resolution', 'Modus Ponens'],
                'answer' => 3, // D
                'explanation' => "Modus Ponens: If A→B and A, then B.",
            ],
            [
                'part' => 'Human Resource Management & Training',
                'text' => "A type of training that train someone on how to better communicate and negotiate or provide good customer service is:",
                'options' => ['Safety training', 'Soft skills training', 'Technology training', 'Quality training'],
                'answer' => 1, // B
                'explanation' => "Soft skills training.",
            ],
            [
                'part' => 'Programming Fundamentals & Arrays',
                'text' => "If you want to assign the value 3.333 to array element 6 which of the following is correct?",
                'options' => ['Fractions[5] = 3.333', 'fractions[1] = 3.333', 'fractions[6] = 3.333', 'None of the above'],
                'answer' => 0, // A
                'explanation' => "0-based index 5 = element 6.",
            ],
            [
                'part' => 'Human Resource Management & Job Design',
                'text' => "______ is job design technique which integrates the various tasks performed at the same level (horizontally) to the employee's existing job duties.",
                'options' => ['Job enrichment', 'Job enlargement', 'Job redesign', 'None'],
                'answer' => 1, // B
                'explanation' => "Job enlargement adds horizontal tasks.",
            ],
            [
                'part' => 'Information Retrieval & Evaluation Metrics',
                'text' => "Depend on the above table what is the recall of Doc. 8?",
                'options' => ['0.50', '0.44', '0.40', '0.20'],
                'answer' => 1, // B
                'explanation' => "Recall = 4/9 = 0.44.",
            ],
            [
                'part' => 'Information Security & Security Breach',
                'text' => "Any event that results in a violation of any of the confidentiality, integrity, or availability (CIA) security tenets is a:",
                'options' => ['Authentication', 'Risk management', 'Security breach', 'Access control'],
                'answer' => 2, // C
                'explanation' => "Security breach violates CIA.",
            ],
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => "The solution is to allow the block of addresses to be split into several parts for internal use as multiple networks, while still acting like a single network to the outside world. This is called:",
                'options' => ['Internet Protocol', 'Subnetting', 'subnet mask', 'Classless Inter-Domain Routing'],
                'answer' => 1, // B
                'explanation' => "Subnetting.",
            ],
            [
                'part' => 'Information Retrieval & Vector Space Model',
                'text' => "Among the following, one is true about vector space model of information retrieval system except:",
                'options' => ['It maps documents and queries into term-document vector space', 'Similarity measurement is used to rank documents by the closeness of their vectors to the query', 'It uses 0 or 1 for the absence or presence of the document respectively', 'Queries and documents are represented as weighted vectors'],
                'answer' => 2, // C
                'explanation' => "VSM uses weighted vectors, not binary 0/1 (that's Boolean model).",
            ],
            [
                'part' => 'Data Management & Data Governance',
                'text' => "The process, and procedure of organizations use to manage, utilize, and protect their data is:",
                'options' => ['Quality governance', 'Process governance', 'Policy governance', 'Data governance'],
                'answer' => 3, // D
                'explanation' => "Data governance.",
            ],
            [
                'part' => 'IT Project Management & Schedule Management',
                'text' => "The process necessary for identifying and documenting dependencies among schedule activities is:",
                'options' => ['Activity Resource Estimating', 'Activity Sequencing', 'Schedule Development', 'Activity Definition'],
                'answer' => 1, // B
                'explanation' => "Activity Sequencing.",
            ],
            [
                'part' => 'IT Project Management & Risk Management',
                'text' => "Type of risks occur due to the insufficient knowledge of the development teams about the project is:",
                'options' => ['Project risks', 'Organizational risk', 'Business risks', 'Technical risks'],
                'answer' => 3, // D
                'explanation' => "Technical risks.",
            ],
            [
                'part' => 'Information Theory & Data Compression',
                'text' => "A branch of information theory which minimize the amount of information to be transmitted is:",
                'options' => ['Data backup', 'Data recovery', 'Data compression', 'Data restoration'],
                'answer' => 2, // C
                'explanation' => "Data compression.",
            ],
            [
                'part' => 'Programming Fundamentals & Data Types',
                'text' => "If you want to manipulate logical (Boolean) expressions, amongst the following data type which one help you to store the value in the variable?",
                'options' => ['logical', 'bool', 'float', 'double'],
                'answer' => 1, // B
                'explanation' => "bool stores true/false.",
            ],
            [
                'part' => 'Software Quality & Quality Assurance',
                'text' => "Evaluating overall project performance to ensure the project will satisfy the relevant quality standards is:",
                'options' => ['Quality analysis', 'Quality control', 'Quality planning', 'Quality assurance'],
                'answer' => 3, // D
                'explanation' => "Quality assurance.",
            ],
            [
                'part' => 'Computer Networks & IPv4 Addressing',
                'text' => "You have the following address: 192.16.5.1110/27. How many total bits are being used to identify the network, and how many total bits identify the host?",
                'options' => ['30 bits network, 5 bits host', '29 bits network, 5 bits host', '27 bits network, 5 bits host', '5 bits network, 27 bits host'],
                'answer' => 2, // C
                'explanation' => "/27 = 27 network bits, 5 host bits.",
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => "What will be the output of the following script?\n\n<script>\nlet student = [\"ISY\", \"Law\", \"SWE\", \"CS\", \"MGT\"];\nwindow.alert(student.length);\n</script>",
                'options' => ['2', '6', '5', '4'],
                'answer' => 2, // C
                'explanation' => "Array has 5 elements.",
            ],
            [
                'part' => 'Multimedia Systems & Text Element',
                'text' => "The most basic element of multimedia which is a broad term for something that contains words to express something is:",
                'options' => ['Text', 'Audio', 'Video', 'Animation'],
                'answer' => 0, // A
                'explanation' => "Text.",
            ],
            [
                'part' => 'Web Development & DOM Manipulation',
                'text' => "Which JavaScript method is used to access an HTML element by id?",
                'options' => ['document.getElementById()', 'document.getElementByld()', 'document.getElementByld()', 'document.ElementByld()'],
                'answer' => 0, // A
                'explanation' => "document.getElementById().",
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => "What will be the output of the following JavaScript code?\n\n<p id=\"Exitexam\"></p>\n<script>\nvar IP = 10; IP *= 5;\ndocument.getElementById(\"Exitexam\").innerHTML = IP;\n</script>",
                'options' => ['50', '15', '5', '25'],
                'answer' => 0, // A
                'explanation' => "IP = 10 * 5 = 50.",
            ],
            [
                'part' => 'Software Engineering & Coupling',
                'text' => "A measure of how much two items, such as classes or methods, are interrelated is:",
                'options' => ['Coupling', 'Cohesion', 'Driving', 'Linking'],
                'answer' => 0, // A
                'explanation' => "Coupling measures interrelation.",
            ],
            [
                'part' => 'Artificial Intelligence & Expert Systems',
                'text' => "A knowledge based system contains one of the following except:",
                'options' => ['Data', 'Knowledge', 'Inference engine', 'User interface'],
                'answer' => 0, // A
                'explanation' => "KBS has UI, knowledge base, inference engine (not just \"data\").",
            ],
            [
                'part' => 'Programming Fundamentals & Standard Math Library',
                'text' => "How we calculate the value of 2.5 raised to the power of 3, using the pow method.",
                'options' => ['double output = Math.pow(3, 2.5)', 'double result = Math.pow(2.5, 3)', 'double result = pow(2.5, 3)', 'None of the above'],
                'answer' => 1, // B
                'explanation' => "Math.pow(2.5, 3).",
            ],
            [
                'part' => 'Artificial Intelligence Fundamentals',
                'text' => "What is Artificial Intelligence?",
                'options' => ['Systems that act like humans', 'Systems that think like humans', 'Systems that think rationally', 'All of the above'],
                'answer' => 3, // D
                'explanation' => "All are AI definitions.",
            ],
            [
                'part' => 'Information Security & Social Engineering',
                'text' => "Which one of the following is true about the techniques used to reduce the impact of social engineering?",
                'options' => ['Be very careful when using remote access. Use weak validation', 'Enforce a strict policy for internal and external technical support procedures', 'Ensure that employees are educated on the basics of a secure environment', 'B and C are answer'],
                'answer' => 3, // D
                'explanation' => "Strict policies + employee education.",
            ],
            [
                'part' => 'IT Project Management & Operations',
                'text' => "The ratio of input facilities and the outputs of new products and services of project is:",
                'options' => ['Efficiency', 'Fertility', 'Productivity', 'Quality'],
                'answer' => 2, // C
                'explanation' => "Productivity.",
            ],
            [
                'part' => 'Database Systems & SQL DML',
                'text' => "Which SQL statement is correct to retrieve all the records from the table?",
                'options' => ['SEARCH * from Employee;', 'RETRIEVE * from Employee;', 'SELECT * from Employee;', 'SEARCH all from Employee;'],
                'answer' => 2, // C
                'explanation' => "SELECT * from Employee;",
            ],
            [
                'part' => 'Digital Technology & Convergence',
                'text' => "Among the following one is not driving force of digital convergence:",
                'options' => ['Diffusion of high-speed broadband access', 'Increasing agricultural industries', 'Increasing digitalization of content', 'Shift towards IP-based networks'],
                'answer' => 1, // B
                'explanation' => "Increasing agricultural industries is not a driving force.",
            ],
            [
                'part' => 'IT Management & Strategic Outsourcing',
                'text' => "Among the following, one can be outsourced.",
                'options' => ['System development', 'Data entry and data conversion', 'Web site design and web hosting', 'All of the above'],
                'answer' => 3, // D
                'explanation' => "All can be outsourced.",
            ],
            [
                'part' => 'Database Systems & ACID Properties',
                'text' => "In properties of database transaction, if all parts of the transaction is completed and committed. This refers to:",
                'options' => ['Isolation', 'Durability', 'Atomicity', 'Consistent'],
                'answer' => 2, // C
                'explanation' => "Atomicity.",
            ],
            [
                'part' => 'Software Quality & Standards',
                'text' => "The totality of characteristics of an entity that bear on its ability to satisfy stated or implied needs is:",
                'options' => ['Productivity', 'Quality', 'Fertility', 'Efficiency'],
                'answer' => 1, // B
                'explanation' => "Quality.",
            ],
            [
                'part' => 'C++ Programming & File I/O',
                'text' => "If you planned to read information from files and write information to files by via C++ programming, which data type you will be utilized?",
                'options' => ['ofstream', 'ifstream', 'ios::app', 'A and B are answer'],
                'answer' => 3, // D
                'explanation' => "ifstream for reading, ofstream for writing.",
            ],
            [
                'part' => 'Information Systems & Enterprise Types',
                'text' => "A type of information systems which process data resulting from business transactions, update operational databases, and produce business documents is:",
                'options' => ['Management Support System', 'Management information systems', 'Transaction processing systems', 'Process control systems'],
                'answer' => 2, // C
                'explanation' => "Transaction processing systems.",
            ],
            [
                'part' => 'Information Theory & Data Compression',
                'text' => "An entropy coding algorithm which replaces sequence of the same consecutive bytes with number of occurrences is:",
                'options' => ['Run-length Encoding', 'Lempel-Ziv-Welch', 'Huffman', 'None'],
                'answer' => 0, // A
                'explanation' => "Run-length Encoding.",
            ],
            [
                'part' => 'Data Mining & Anomaly Detection',
                'text' => "The process of finding data objects with behaviors that are significantly different from expectation is known as:",
                'options' => ['Normalization', 'Visualization', 'Outlier detection', 'Binning'],
                'answer' => 2, // C
                'explanation' => "Outlier detection.",
            ],
            [
                'part' => 'Human Resource Management & Job Design',
                'text' => "The process of rearranging tasks and responsibilities to better align roles with the changing environment is:",
                'options' => ['Job rotation', 'Job redesign', 'Job enlargement', 'None'],
                'answer' => 1, // B
                'explanation' => "Job redesign.",
            ],
            [
                'part' => 'Web Development & HTML Parsing',
                'text' => "If you don't specify the angle brackets (< >) for a tag, the web browser will treat the HTML tag name as:",
                'options' => ['Stylesheet', 'Simple Text', 'HTML element', 'HTML tag'],
                'answer' => 1, // B
                'explanation' => "Simple Text.",
            ],
            [
                'part' => 'C++ Programming & File Mode Flags',
                'text' => "Which of the following file mode flags used for open a file for writing?",
                'options' => ['ios::out', 'ios::ate', 'ios::in', 'ios::app'],
                'answer' => 0, // A
                'explanation' => "ios::out opens for writing.",
            ],
            [
                'part' => 'Computer Networks & IPv4 Classes',
                'text' => "What is the correct range of host addresses for Class C?",
                'options' => ['224.0.0.0 to 239.255.255.255', '1.0.0.0 to 127.255.255.255', '192.0.0.0 to 223.255.255.255', '128.0.0.0 to 191.255.255.255'],
                'answer' => 2, // C
                'explanation' => "192.0.0.0 to 223.255.255.255.",
            ],
            [
                'part' => 'Database Systems & SQL DDL',
                'text' => "Which SQL statement is correct to create this table?",
                'options' => ['Create tables Employee (ID int, First-Name varchar (25), ...);', 'Create table Employee (ID int, First-Name varchar (25), ...);', 'Create table Employee (ID int, First-Name varchar(25), ...);', 'Add table Employee (ID int, First-Name varchar (25), ...);'],
                'answer' => 1, // B
                'explanation' => "CREATE TABLE Employee (...);.",
            ],
            [
                'part' => 'Multimedia Systems & Interactive Media',
                'text' => "A type of multimedia in which the user is given the option of controlling the elements is:",
                'options' => ['Interactive multimedia', 'Lower media', 'Hyper media', 'Traditional multimedia'],
                'answer' => 0, // A
                'explanation' => "Interactive multimedia.",
            ],
            [
                'part' => 'Database Systems & Integrity Constraints',
                'text' => "In database integrity if the column does not allowed to accept null value, which integrity it has?",
                'options' => ['Entity integrity', 'Required data', 'Referential integrity', 'Domain integrity'],
                'answer' => 0, // A
                'explanation' => "Entity integrity (primary key cannot be null).",
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => "Which of the statements are true about the purpose of adding JavaScript code to Hypertext Markup Language?",
                'options' => ['To submit the HTML form', 'To perform complex mathematical calculations', 'To validate user\'s input while using form', 'All the Above'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'IT Project Management & Strategic Management',
                'text' => "An inter-organizational relationship that affords one or more companies in the relationship a strategic advantage:",
                'options' => ['Strategic alliance', 'Outsourcing alliance', 'In-house alliance', 'None'],
                'answer' => 0, // A
                'explanation' => "Strategic alliance.",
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for Information Systems Model Exit Exam (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

