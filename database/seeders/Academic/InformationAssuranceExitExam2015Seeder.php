<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InformationAssuranceExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Information Assurance & Security MCQ Worksheet for Exit Exam 2015...');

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
            ['exam_title' => 'Information Assurance & Security MCQ Worksheet for Exit Exam 2015'],
            [
                'description' => 'Information Assurance and Cybersecurity MCQ Worksheet covering CIA Triad, Cryptography, Network & Wireless Security (WPA2/WEP/IPSec), Access Control (RBAC/MAC/DAC), Malware & Threat Modeling, Firewalls, and System Hardening.',
                'academic_year' => '2015 E.C.',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 60,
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

        // 6. Questions definition (35 Questions)
        $questions = [
            [
                'part' => 'CIA Security Triad & Principles',
                'text' => "Identify the term which denotes that only authorized users are capable of accessing the information.",
                'options' => ['Confidentiality', 'Availability', 'Integrity', 'Non-repudiation'],
                'answer' => 0, // A
                'explanation' => "Confidentiality ensures only authorized access.",
            ],
            [
                'part' => 'Cloud Security & Infrastructure',
                'text' => "Which of the following platforms is used for the safety and protection of information in the cloud?",
                'options' => ['AWS', 'Cloud workload protection', 'Cloud security protocols', 'One Drive platforms'],
                'answer' => 1, // B
                'explanation' => "Cloud workload protection.",
            ],
            [
                'part' => 'Cryptography & Steganography',
                'text' => "Choose among the following techniques, which are used to hide information inside a picture.",
                'options' => ['Image rendering', 'Steganography', 'Rootkits', 'Bitmapping'],
                'answer' => 1, // B
                'explanation' => "Steganography hides information inside images.",
            ],
            [
                'part' => 'Network & Wireless Security',
                'text' => "Which protocol is mostly used in Wi-Fi security?",
                'options' => ['WPS', 'WPA', 'WPA2', 'All'],
                'answer' => 2, // C
                'explanation' => "WPA2 is most widely used.",
            ],
            [
                'part' => 'Malware & Threat Analysis',
                'text' => "Which type of malware does not replicate or clone through an infection?",
                'options' => ['Trojans', 'Worms', 'Rootkits', 'Virus'],
                'answer' => 0, // A
                'explanation' => "Trojans do not self-replicate.",
            ],
            [
                'part' => 'Wireless Security & Encryption',
                'text' => "Which of the following is considered as with the least strong security encryption.",
                'options' => ['WPA2', 'WEP', 'WPA3', 'WPA'],
                'answer' => 1, // B
                'explanation' => "WEP is weakest and oldest.",
            ],
            [
                'part' => 'Network Security & IPSec',
                'text' => "Which of the following is used for encrypting data at the network level?",
                'options' => ['HTTPS', 'SMTP', 'S/MIME', 'IPSec'],
                'answer' => 3, // D
                'explanation' => "IPSec encrypts at network layer.",
            ],
            [
                'part' => 'Cryptography & Symmetric Ciphers',
                'text' => "Identify the type of symmetric key algorithm which uses a streaming cipher to encrypt information.",
                'options' => ['SHA', 'MD5', 'RC4', 'Blowfish'],
                'answer' => 2, // C
                'explanation' => "RC4 uses streaming cipher.",
            ],
            [
                'part' => 'Malware & Social Engineering',
                'text' => "Which of the following is considered as the unsolicited commercial email?",
                'options' => ['Virus', 'Malware', 'Spam', 'All of the above'],
                'answer' => 2, // C
                'explanation' => "Spam is unsolicited commercial email.",
            ],
            [
                'part' => 'Cyber Threat Classifications',
                'text' => "Which one of the following can be considered as the class of computer threats?",
                'options' => ['DoS Attack', 'Phishing', 'Soliciting', 'Both B and C'],
                'answer' => 0, // A
                'explanation' => "DoS attack is a class of computer threats.",
            ],
            [
                'part' => 'CIA Security Triad & Principles',
                'text' => "Identify the term which denotes the protection of data from modification by unknown users.",
                'options' => ['Confidentiality', 'Authentication', 'Integrity', 'Non-repudiation'],
                'answer' => 2, // C
                'explanation' => "Integrity protects from unauthorized modification.",
            ],
            [
                'part' => 'History of Cryptography & Security',
                'text' => "Who is the father of computer security?",
                'options' => ['August Kerckhoffs', 'Bob Thomas', 'Robert', 'Charles'],
                'answer' => 0, // A
                'explanation' => "August Kerckhoffs.",
            ],
            [
                'part' => 'Cybersecurity & Cryptography',
                'text' => "Which of the following is not a cybercrime?",
                'options' => ['Denial of Service', 'Man in the Middle', 'Malware', 'AES'],
                'answer' => 3, // D
                'explanation' => "AES is a legitimate encryption algorithm.",
            ],
            [
                'part' => 'Cyber Threat Actors',
                'text' => "Governments hired some highly skilled hackers for providing cyber security for the country or state. These types of hackers are termed as",
                'options' => ['Nation/State sponsored hackers', 'CIA triad', 'Special Hackers', 'Government Hackers'],
                'answer' => 0, // A
                'explanation' => "Nation/State sponsored hackers.",
            ],
            [
                'part' => 'Web Attacks & Social Engineering',
                'text' => "Which of the following is the hacking approach where cyber-criminals design fake websites or pages for tricking or gaining additional traffic?",
                'options' => ['Pharming', 'Website-Duplication', 'Mimicking', 'Spamming'],
                'answer' => 0, // A
                'explanation' => "Pharming uses fake websites to redirect users.",
            ],
            [
                'part' => 'Software Vulnerabilities & Memory Exploitation',
                'text' => "A cyber-criminal or penetration tester uses the additional data that stores certain special instructions in the memory for activities to break the system in which of the following attack?",
                'options' => ['Clickjacking', 'Buffer-overflow', 'Phishing', 'MiTM'],
                'answer' => 1, // B
                'explanation' => "Buffer-overflow.",
            ],
            [
                'part' => 'Cybersecurity Fundamentals',
                'text' => "Which of the following is defined as an attempt to harm, damage or cause threat to a system or network?",
                'options' => ['Digital crime', 'Threats', 'System hijacking', 'Cyber Attack'],
                'answer' => 3, // D
                'explanation' => "Cyber Attack.",
            ],
            [
                'part' => 'Hacker Typologies & Ethics',
                'text' => "They are nefarious hackers, and their main motive is to gain financial profit by doing cybercrimes. Who are \"they\" referred to here?",
                'options' => ['White Hat Hackers', 'Black Hat Hackers', 'Hactivists', 'Gray Hat Hackers'],
                'answer' => 1, // B
                'explanation' => "Black Hat Hackers.",
            ],
            [
                'part' => 'Social Engineering & Phishing',
                'text' => "Which of the following is an internet scam done by cyber-criminals where the user is convinced digitally to provide confidential information.",
                'options' => ['MiTM attack', 'Phishing attack', 'Website attack', 'DoS attack'],
                'answer' => 1, // B
                'explanation' => "Phishing attack.",
            ],
            [
                'part' => 'Reconnaissance & Penetration Testing',
                'text' => "Which of the following ethical hacking technique is used for determining which operating system (OS) is running on a remote computer?",
                'options' => ['Operating System fingerprinting', 'Operating System penetration testing', 'Digital-printing', 'Machine printing'],
                'answer' => 0, // A
                'explanation' => "OS fingerprinting.",
            ],
            [
                'part' => 'Data Loss Prevention & Cryptography',
                'text' => "Which of the following can diminish the chance of data leakage?",
                'options' => ['Steganography', 'Chorography', 'Cryptography', 'Authentication'],
                'answer' => 2, // C
                'explanation' => "Cryptography encrypts data.",
            ],
            [
                'part' => 'Access Control Models',
                'text' => "A security manager is setting up resource permissions in an application. The access control model that most closely resembles this is:",
                'options' => ['Access matrix', 'Mandatory access control (MAC)', 'Discretionary access control (DAC)', 'Role based access control (RBAC)'],
                'answer' => 3, // D
                'explanation' => "RBAC.",
            ],
            [
                'part' => 'Security Monitoring & File Integrity',
                'text' => "A security manager needs to be able to regularly determine when operating system files change. What kind of tool is needed for this task?",
                'options' => ['Event logging', 'Intrusion detection tool', 'File system integrity monitoring tool', 'Log analysis tool'],
                'answer' => 2, // C
                'explanation' => "File system integrity monitoring tool.",
            ],
            [
                'part' => 'Risk Assessment & Management',
                'text' => "A security manager needs to perform a risk assessment. The best approach to performing this risk assessment is:",
                'options' => ['Perform a qualitative risk assessment only', 'Perform a quantitative risk assessment only', 'Perform a qualitative risk assessment first, then perform a quantitative risk assessment', 'Perform a quantitative risk assessment, then perform a qualitative risk assessment'],
                'answer' => 2, // C
                'explanation' => "Qualitative first, then quantitative.",
            ],
            [
                'part' => 'Hardware-Based Security',
                'text' => "A security manager wishes all new laptops purchased by his organization to include a security crypto processor. What hardware should be required?",
                'options' => ['Floating point co-processor', 'Smart card reader', 'Fingerprint reader', 'Trusted Platform Module (TPM)'],
                'answer' => 3, // D
                'explanation' => "TPM.",
            ],
            [
                'part' => 'Firewalls & Network Defense',
                'text' => "A stateful packet filtering firewall protects a web server. Which of the following is true:",
                'options' => ['The firewall will authenticate all users to the web server', 'The firewall will detect but not block application-level attacks', 'The firewall will block application-level attacks', 'The firewall will not block application-level attacks'],
                'answer' => 3, // D
                'explanation' => "Stateful packet filters do not block application-level attacks.",
            ],
            [
                'part' => 'Cyber Law & Legal Frameworks',
                'text' => "A suspect has been forging credit cards with the purpose of stealing money from their owners through ATM withdrawals. Under which U.S. law is this suspect most likely to be prosecuted?",
                'options' => ['Computer Fraud and Abuse Act', 'Access Device Fraud', 'Computer Security Act', 'Sarbanes-Oxley Act'],
                'answer' => 1, // B
                'explanation' => "Access Device Fraud.",
            ],
            [
                'part' => 'System Hardening & Server Security',
                'text' => "A system administrator needs to harden a server. The most effective approach is:",
                'options' => ['Install security patches and install a firewall', 'Remove unneeded services, remove unneeded accounts, and configure a firewall', 'Remove unneeded services, disable unused ports, and remove unneeded accounts', 'Install security patches and remove unneeded services'],
                'answer' => 2, // C
                'explanation' => "Remove unneeded services, disable unused ports, remove unneeded accounts.",
            ],
            [
                'part' => 'Cryptography & Protocol Security',
                'text' => "A systems engineer has discovered that a web server supports only 56-bit SSL connections. What can the systems engineer deduce from this?",
                'options' => ['Web communications with this server are highly secure', 'The server does not support remote administration', 'Web communications with this server are not secure', 'The server is running the Windows operating system'],
                'answer' => 2, // C
                'explanation' => "56-bit SSL is weak.",
            ],
            [
                'part' => 'Networking Protocols & OSI Model',
                'text' => "All of the following statements about the OSI network model are true EXCEPT:",
                'options' => ['No commercial network product that contains all of the components of the OSI model have ever been built', 'The OSI network model uses encapsulation to build communication packets', 'TCP/IP is an implementation of the OSI network model', 'The OSI network model is a model of a network protocol stack'],
                'answer' => 2, // C
                'explanation' => "TCP/IP is not an implementation of OSI; it's a separate model.",
            ],
            [
                'part' => 'Classical Cryptography & Ciphers',
                'text' => "All of the following statements about the polyalphabetic cipher are true EXCEPT:",
                'options' => ['It is a form of one-time pad', 'It is resistant to frequency analysis attacks', 'It uses multiple substitution alphabets', 'It is a type of substitution cipher'],
                'answer' => 0, // A
                'explanation' => "Polyalphabetic cipher is not a one-time pad.",
            ],
            [
                'part' => 'Cryptanalysis & Attack Models',
                'text' => "An attacker is attempting to learn the encryption key. This type of attack is known as:",
                'options' => ['Ciphertext only attack', 'Chosen ciphertext attack', 'Chosen plaintext attack', 'Man in the middle attack'],
                'answer' => 2, // C
                'explanation' => "Chosen plaintext attack.",
            ],
            [
                'part' => 'Operational Security & Insider Threat',
                'text' => "An employee with a previous criminal history was terminated. The former employee leaked several sensitive documents to the news media. To prevent this, the organization should have:",
                'options' => ['Reviewed access logs', 'Restricted the employee\'s access to sensitive information', 'Obtained a signed non-disclosure statement', 'Performed a background verification prior to hiring the employee'],
                'answer' => 1, // B
                'explanation' => "Restrict access to sensitive information.",
            ],
            [
                'part' => 'Identity & Access Management (IAM)',
                'text' => "An information system that processes sensitive information is configured to require a valid userid and strong password from any user. This process of accepting and validating this information is known as:",
                'options' => ['Authentication', 'Strong authentication', 'Two-factor authentication', 'Single sign-on'],
                'answer' => 0, // A
                'explanation' => "Authentication.",
            ],
            [
                'part' => 'Enterprise WAN Networking & Switching',
                'text' => "An IT manager wishes to connect several branch offices to the headquarters office for voice and data communications. What packet switched service should the IT manager consider?",
                'options' => ['ATM', 'DSL', 'MPLS', 'Frame Relay'],
                'answer' => 2, // C
                'explanation' => "MPLS.",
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for Information Assurance & Security MCQ Worksheet (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

