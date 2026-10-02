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
        $getTopicId = function (string $topicName) use (&$topicCache, $departmentId, $userId): int {
            if (isset($topicCache[$topicName])) {
                return $topicCache[$topicName];
            }

            $topic = DB::table('topics')
                ->where('topic_name', $topicName)
                ->where('department_id', $departmentId)
                ->first();

            if ($topic) {
                $topicCache[$topicName] = $topic->id;
                return $topic->id;
            }

            $id = DB::table('topics')->insertGetId([
                'department_id' => $departmentId,
                'topic_name' => $topicName,
                'description' => $topicName . ' questions for exit examination.',
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $topicCache[$topicName] = $id;
            return $id;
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
                'text' => 'Identify the security principle which denotes that only authorized entities are capable of accessing and viewing sensitive information.',
                'options' => ['Confidentiality', 'Availability', 'Integrity', 'Non-repudiation'],
                'answer' => 0, // A
                'explanation' => 'Confidentiality ensures that information is accessible only to those authorized to have access.',
            ],
            [
                'part' => 'Cloud Security & Infrastructure',
                'text' => 'Which of the following cloud security platform categories is specifically designed for the safety, posture, and workload protection of server instances in cloud environments?',
                'options' => ['AWS', 'Cloud workload protection platforms (CWPP)', 'Cloud security protocols', 'OneDrive platforms'],
                'answer' => 1, // B
                'explanation' => 'Cloud Workload Protection Platforms (CWPP) secure compute workloads across multi-cloud and hybrid environments.',
            ],
            [
                'part' => 'Cryptography & Steganography',
                'text' => 'Which technique is used to conceal the very existence of a secret message by hiding information inside a digital carrier object such as a picture file?',
                'options' => ['Image rendering', 'Steganography', 'Rootkits', 'Bitmapping'],
                'answer' => 1, // B
                'explanation' => 'Steganography hides the existence of secret communications by embedding data within innocent cover files like images or audio.',
            ],
            [
                'part' => 'Network & Wireless Security',
                'text' => 'Which Wi-Fi security standard and protocol provides robust AES-based CCMP encryption and is widely deployed for wireless LAN security?',
                'options' => ['WPS', 'WPA', 'WPA2', 'WEP'],
                'answer' => 2, // C
                'explanation' => 'WPA2 (Wi-Fi Protected Access 2) implements IEEE 802.11i using AES encryption and is the industry-standard Wi-Fi security protocol.',
            ],
            [
                'part' => 'Malware & Threat Analysis',
                'text' => 'Which type of malicious software does NOT self-replicate or clone itself through automated network infection, but masquerades as legitimate software?',
                'options' => ['Trojans (Trojan Horses)', 'Worms', 'Rootkits', 'Viruses'],
                'answer' => 0, // A
                'explanation' => 'Trojan horses do not self-replicate; they rely on social engineering and deceptive packaging to trick users into installing them.',
            ],
            [
                'part' => 'Wireless Security & Encryption',
                'text' => 'Which of the following wireless encryption algorithms has severe cryptographic flaws and is considered the least secure / obsolete standard?',
                'options' => ['WPA2', 'WEP (Wired Equivalent Privacy)', 'WPA3', 'WPA'],
                'answer' => 1, // B
                'explanation' => 'WEP utilizes weak RC4 implementation with short IVs and can be cracked within minutes using automated packet injection tools.',
            ],
            [
                'part' => 'Network Security & IPSec',
                'text' => 'Which protocol suite operates at the Network Layer (Layer 3) of the OSI model to provide end-to-end encryption, authentication, and integrity for IP packets?',
                'options' => ['HTTPS', 'SMTP', 'S/MIME', 'IPSec (Internet Protocol Security)'],
                'answer' => 3, // D
                'explanation' => 'IPSec secures IP communications at the Network Layer using Authentication Header (AH) and Encapsulating Security Payload (ESP).',
            ],
            [
                'part' => 'Cryptography & Symmetric Ciphers',
                'text' => 'Identify the symmetric key encryption algorithm that operates as a stream cipher to encrypt data bit-by-bit or byte-by-byte.',
                'options' => ['SHA', 'MD5', 'RC4', 'Blowfish'],
                'answer' => 2, // C
                'explanation' => 'RC4 is a widely known symmetric stream cipher, whereas Blowfish and AES are block ciphers, and SHA/MD5 are hash functions.',
            ],
            [
                'part' => 'Malware & Social Engineering',
                'text' => 'Which of the following describes unsolicited, bulk commercial electronic messages delivered via email?',
                'options' => ['Virus', 'Malware', 'Spam', 'Spyware'],
                'answer' => 2, // C
                'explanation' => 'Spam refers to unsolicited bulk email sent to numerous recipients for marketing, advertising, or phishing purposes.',
            ],
            [
                'part' => 'Cyber Threat Classifications',
                'text' => 'Which of the following is classified as a major primary class of availability-disrupting computer threats?',
                'options' => ['DoS (Denial of Service) Attack', 'Phishing', 'Soliciting', 'Both B and C'],
                'answer' => 0, // A
                'explanation' => 'Denial of Service (DoS) is a primary attack class that aims to exhaust system resources and render services unavailable.',
            ],
            [
                'part' => 'CIA Security Triad & Principles',
                'text' => 'Which core security tenet denotes the assurance that data has not been altered, modified, or destroyed by unauthorized users?',
                'options' => ['Confidentiality', 'Authentication', 'Integrity', 'Non-repudiation'],
                'answer' => 2, // C
                'explanation' => 'Integrity ensures data accuracy, completeness, and protection against unauthorized modification or deletion.',
            ],
            [
                'part' => 'History of Cryptography & Security',
                'text' => 'Who formulated the fundamental cryptographic axiom "A cryptosystem should be secure even if everything about the system, except the key, is public knowledge"?',
                'options' => ['August Kerckhoffs (Kerckhoffs\' Principle)', 'Bob Thomas', 'Robert Morris', 'Charles Babbage'],
                'answer' => 0, // A
                'explanation' => 'August Kerckhoffs formulated Kerckhoffs\' Principle, the foundational doctrine of modern open cryptography.',
            ],
            [
                'part' => 'Cybersecurity & Cryptography',
                'text' => 'Which of the following is a standardized legitimate cryptographic encryption algorithm rather than a cybercrime or malicious attack?',
                'options' => ['Denial of Service', 'Man-in-the-Middle (MitM)', 'Malware injection', 'AES (Advanced Encryption Standard)'],
                'answer' => 3, // D
                'explanation' => 'AES is the NIST-standardized symmetric block cipher used globally for protecting sensitive electronic data.',
            ],
            [
                'part' => 'Cyber Threat Actors',
                'text' => 'Highly skilled hacker groups funded, trained, and directed by sovereign governments to conduct cyber espionage or infrastructure defense are termed:',
                'options' => ['Nation-State Sponsored Hackers (APTs)', 'Script Kiddies', 'Hacktivists', 'Grey Hat Hackers'],
                'answer' => 0, // A
                'explanation' => 'Nation-state sponsored actors (Advanced Persistent Threats) conduct strategic cyber operations on behalf of government agencies.',
            ],
            [
                'part' => 'Web Attacks & Social Engineering',
                'text' => 'A cyber attack that manipulates DNS resolution or host files to covertly redirect legitimate web traffic to fraudulent spoofed websites is:',
                'options' => ['Pharming (DNS Poisoning)', 'Website-Duplication', 'Mimicking', 'Spamming'],
                'answer' => 0, // A
                'explanation' => 'Pharming corrupts DNS routing or IP mapping to redirect users to malicious duplicate websites even if they typed the correct URL.',
            ],
            [
                'part' => 'Software Vulnerabilities & Memory Exploitation',
                'text' => 'An attack where an adversary submits excessive input data that exceeds the allocated stack memory buffer to overwrite return pointers and execute arbitrary code is a:',
                'options' => ['Clickjacking attack', 'Buffer Overflow attack', 'Phishing attack', 'Man-in-the-Middle attack'],
                'answer' => 1, // B
                'explanation' => 'Buffer overflow attacks overwrite adjacent memory addresses on the call stack to hijack instruction pointers.',
            ],
            [
                'part' => 'Cybersecurity Fundamentals',
                'text' => 'Any intentional offensive attempt to gain unauthorized access, alter, disable, disrupt, or damage a computer system or network is defined as a:',
                'options' => ['Digital crime', 'Threat vector', 'System hijacking', 'Cyber Attack'],
                'answer' => 3, // D
                'explanation' => 'A cyber attack is an deliberate, malicious attempt by an unauthorized entity to compromise system security.',
            ],
            [
                'part' => 'Hacker Typologies & Ethics',
                'text' => 'Malicious hackers who violate computer security with malicious intent, seeking illegal financial gain, extortion, or espionage are classified as:',
                'options' => ['White Hat Hackers', 'Black Hat Hackers', 'Hacktivists', 'Gray Hat Hackers'],
                'answer' => 1, // B
                'explanation' => 'Black Hat hackers are motivated by personal gain, cybercrime, extortion, and unauthorized disruption.',
            ],
            [
                'part' => 'Social Engineering & Phishing',
                'text' => 'A deceptive online scam where attackers impersonate reputable entities via email or digital messages to trick victims into divulging sensitive credentials is a:',
                'options' => ['MitM attack', 'Phishing attack', 'DoS attack', 'SQL Injection'],
                'answer' => 1, // B
                'explanation' => 'Phishing employs deceptive lures and fraudulent communications to steal passwords, financial credentials, and PII.',
            ],
            [
                'part' => 'Reconnaissance & Penetration Testing',
                'text' => 'Which ethical reconnaissance scanning technique inspects TCP/IP stack behavior, TTL responses, and window sizes to identify the remote operating system?',
                'options' => ['Operating System Fingerprinting (e.g. Nmap)', 'OS Penetration Exploitation', 'Digital Printing', 'Machine Profiling'],
                'answer' => 0, // A
                'explanation' => 'OS Fingerprinting analyzes subtle packet banner responses and TCP/IP stack implementation nuances to identify remote OS versions.',
            ],
            [
                'part' => 'Data Loss Prevention & Cryptography',
                'text' => 'Which of the following cryptographic techniques is the primary defense to prevent unauthorized disclosure and data leakage across storage and transit?',
                'options' => ['Steganography', 'Chorography', 'Cryptography (Strong Encryption)', 'Plaintext Access Control'],
                'answer' => 2, // C
                'explanation' => 'Cryptography ensures that even if data is intercepted or stolen, it cannot be read without the decryption key.',
            ],
            [
                'part' => 'Access Control Models',
                'text' => 'An access control model where permissions are assigned to specific job functions (roles) and individual users are assigned to those roles is:',
                'options' => ['Access Control Matrix (ACM)', 'Mandatory Access Control (MAC)', 'Discretionary Access Control (DAC)', 'Role-Based Access Control (RBAC)'],
                'answer' => 3, // D
                'explanation' => 'RBAC (Role-Based Access Control) assigns permissions to roles, streamlining user access administration based on business duties.',
            ],
            [
                'part' => 'Security Monitoring & File Integrity',
                'text' => 'A security administrator needs an automated tool to regularly detect unauthorized modifications, additions, or deletions of critical operating system files. Which tool is required?',
                'options' => ['Event Logging daemon', 'Network Intrusion Detection System', 'File Integrity Monitoring (FIM) tool (e.g. Tripwire, OSSEC)', 'Syslog Analyzer'],
                'answer' => 2, // C
                'explanation' => 'File Integrity Monitoring (FIM) computes cryptographic hashes of baseline system binaries and alerts when file alterations occur.',
            ],
            [
                'part' => 'Risk Assessment & Management',
                'text' => 'When performing a comprehensive risk assessment on a mission-critical financial application, what is the industry-recommended sequence of analysis?',
                'options' => [
                    'Perform a qualitative risk assessment only',
                    'Perform a quantitative risk assessment only',
                    'Perform a qualitative risk assessment first to prioritize threat scenarios, followed by a quantitative risk assessment for cost modeling',
                    'Perform a quantitative risk assessment followed by qualitative risk assessment'
                ],
                'answer' => 2, // C
                'explanation' => 'Qualitative assessment rapidly identifies and prioritizes major risks; quantitative assessment then calculates Single Loss Expectancy (SLE) and Annual Loss Expectancy (ALE).',
            ],
            [
                'part' => 'Hardware-Based Security',
                'text' => 'Which dedicated hardware crypto-processor chip integrated into enterprise motherboards provides secure cryptographic key generation, hardware root of trust, and platform integrity measurement?',
                'options' => ['Floating-Point Co-processor', 'Smart Card Reader', 'Fingerprint Biometric Scanner', 'Trusted Platform Module (TPM)'],
                'answer' => 3, // D
                'explanation' => 'A Trusted Platform Module (TPM) is a dedicated tamper-resistant microchip that stores encryption keys, certificates, and platform measurements.',
            ],
            [
                'part' => 'Firewalls & Network Defense',
                'text' => 'A traditional stateful packet filtering firewall operates at Layers 3 and 4 of the OSI model. Which of the following is TRUE regarding its protection capabilities?',
                'options' => [
                    'The firewall authenticates all individual end users to the web application',
                    'The firewall inspects and blocks application-layer payloads (e.g., SQL Injection and XSS)',
                    'The firewall replaces the need for server patching',
                    'The firewall will NOT inspect or block application-layer (Layer 7) payload attacks'
                ],
                'answer' => 3, // D
                'explanation' => 'Stateful packet filtering firewalls track connection states (IPs, ports, flags) but do not perform deep packet inspection on Layer 7 web payloads.',
            ],
            [
                'part' => 'Cyber Law & Legal Frameworks',
                'text' => 'A suspect has been forging credit cards with the intent of stealing money via fraudulent ATM cash withdrawals. Under which cyber law statute is the suspect primarily prosecuted?',
                'options' => ['Computer Fraud and Abuse Act (CFAA)', 'Access Device Fraud (18 U.S.C. § 1029)', 'Computer Security Act', 'Sarbanes-Oxley Act (SOX)'],
                'answer' => 1, // B
                'explanation' => 'Access Device Fraud specifically prosecutes the counterfeit production, unauthorized use, and trafficking of payment cards and financial access tokens.',
            ],
            [
                'part' => 'System Hardening & Server Security',
                'text' => 'Which combination of actions represents the most comprehensive and effective server hardening baseline?',
                'options' => [
                    'Install security patches and install a basic desktop firewall only',
                    'Change root password and disable logging',
                    'Remove unneeded software services, disable unused networking ports, remove default/unnecessary user accounts, and enforce principle of least privilege',
                    'Install antivirus and keep default services active'
                ],
                'answer' => 2, // C
                'explanation' => 'Server hardening minimizes attack surfaces by disabling unnecessary daemons, closing unused network ports, removing default accounts, and patching.',
            ],
            [
                'part' => 'Cryptography & Protocol Security',
                'text' => 'A systems engineer discovers that an internal web server only supports legacy 56-bit symmetric SSL encryption. What is the security implication?',
                'options' => [
                    'Web communications with this server are highly secure against modern threats',
                    'The server cannot be accessed over TCP/IP',
                    'Web communications with this server are INSECURE because 56-bit keys can be brute-forced rapidly by modern hardware',
                    'The server must be running Linux only'
                ],
                'answer' => 2, // C
                'explanation' => '56-bit encryption (like single DES) provides negligible security against modern brute-force cracking and is completely deprecated.',
            ],
            [
                'part' => 'Networking Protocols & OSI Model',
                'text' => 'All of the following statements about networking models are true EXCEPT:',
                'options' => [
                    'No commercial networking product containing all strict OSI theoretical components was ever successfully mass-adopted',
                    'The OSI network model uses layered encapsulation to construct protocol data units (PDUs)',
                    'TCP/IP is a direct, exact copy implementation of the theoretical 7-layer OSI model',
                    'The OSI model serves as a standard reference conceptual framework for protocol stacks'
                ],
                'answer' => 2, // C
                'explanation' => 'TCP/IP was developed independently with a 4-layer architecture (DARPA model), not as an implementation of the 7-layer OSI model.',
            ],
            [
                'part' => 'Classical Cryptography & Ciphers',
                'text' => 'All of the following statements about Polyalphabetic Substitution Ciphers (such as the Vigenère Cipher) are true EXCEPT:',
                'options' => [
                    'It is mathematically identical to an unbreakable One-Time Pad',
                    'It is more resistant to simple single-letter frequency analysis than monoalphabetic ciphers',
                    'It uses multiple substitution alphabets guided by a repeating keyword',
                    'It is a classical substitution cipher family'
                ],
                'answer' => 0, // A
                'explanation' => 'Polyalphabetic ciphers use repeating keys and are vulnerable to Kasiski examination; a true One-Time Pad uses truly random non-repeating keys of message length.',
            ],
            [
                'part' => 'Cryptanalysis & Attack Models',
                'text' => 'An attack model where the cryptanalyst can choose arbitrary plaintext messages, obtain their corresponding ciphertext outputs from the target system, and analyze them to discover the secret key is:',
                'options' => ['Ciphertext-Only Attack', 'Known Plaintext Attack', 'Chosen Plaintext Attack (CPA)', 'Man-in-the-Middle Attack'],
                'answer' => 2, // C
                'explanation' => 'In a Chosen Plaintext Attack (CPA), the attacker selects specific plaintexts to be encrypted and analyzes the resulting ciphertexts.',
            ],
            [
                'part' => 'Operational Security & Insider Threat',
                'text' => 'A terminated employee with a criminal background leaked sensitive proprietary documents to unauthorized third parties. What operational security control would have most effectively prevented this unauthorized access?',
                'options' => [
                    'Reviewing log files after the incident',
                    'Restricting the employee\'s privileges via Principle of Least Privilege and performing immediate off-boarding account de-provisioning',
                    'Having the employee sign an NDA only',
                    'Asking coworkers to observe the employee'
                ],
                'answer' => 1, // B
                'explanation' => 'Restricting access to need-to-know data (Least Privilege) and immediate revocation of access upon termination prevents insider data exfiltration.',
            ],
            [
                'part' => 'Identity & Access Management (IAM)',
                'text' => 'The security process of capturing and mathematically verifying claimed user credentials (such as a username and secret password) to establish user identity is:',
                'options' => ['Authentication', 'Authorization', 'Accounting', 'Auditing'],
                'answer' => 0, // A
                'explanation' => 'Authentication is the process of verifying that an entity is who it claims to be using credentials (knowledge, possession, inherence).',
            ],
            [
                'part' => 'Enterprise WAN Networking & Switching',
                'text' => 'An enterprise network engineer needs to connect multiple remote branch offices to corporate headquarters for high-speed, QoS-enabled packet-switched voice and data. What WAN service should be selected?',
                'options' => ['Dial-up ISDN', 'DSL loop', 'Multi-Protocol Label Switching (MPLS)', 'POTS'],
                'answer' => 2, // C
                'explanation' => 'MPLS (Multi-Protocol Label Switching) is a high-performance WAN packet-switching technology providing traffic engineering and Quality of Service (QoS).',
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

