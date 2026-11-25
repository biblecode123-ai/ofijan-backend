<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComputerMaintenanceExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Computer Maintenance & Troubleshooting MCQ Worksheet for Exit Exam 2015...');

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

        // 2. Resolve or create Computer Science Department
        $departmentId = DB::table('departments')
            ->where('name', 'Computer Science')
            ->whereNull('deleted_at')
            ->value('id');

        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Computer Science',
                'abbreviation' => 'CS',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // 3. Create or update the Exam record
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Computer Maintenance & Troubleshooting MCQ Worksheet for Exit Exam 2015'],
            [
                'description' => 'Computer Maintenance and Troubleshooting MCQ Worksheet for Exit Exam covering Hardware, BIOS/CMOS, POST Diagnostics, OS Installation, File Systems (NTFS/FAT), System Architecture, Storage, Security & Preventive Maintenance.',
                'academic_year' => '2015 E.C.',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 100,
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

        // 6. Questions definition
        $questions = [
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "______ is when the computer is turned on and the operating system is loading.",
                'options' => ['Tracking', 'Booting', 'Flashing', 'Tapping'],
                'correct_indices' => [1], // B
                'explanation' => "Booting is the startup process that loads the OS.",
            ],
            [
                'part' => 'Computer Security, Malware & BIOS Ethics',
                'text' => "______ is a situation when a program misbehaves only when certain conditions are met.",
                'options' => ['Trojan Horse', 'Trap Door', 'Logic bomb', 'Virus'],
                'correct_indices' => [2], // C
                'explanation' => "Logic bomb triggers malicious behavior only under specific conditions.",
            ],
            [
                'part' => 'Computer Security, Malware & BIOS Ethics',
                'text' => "What is a Trojan horse?",
                'options' => ['Useful way to encrypt password', 'User who steals info', 'Rogue program which tricks users', 'Brute force attack'],
                'correct_indices' => [2], // C
                'explanation' => "Trojan disguises itself as legitimate software to trick users.",
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => "When you delete a file in your computer, where does it go?",
                'options' => ['Recycle bin', 'Hard disk', 'Taskbar', 'None'],
                'correct_indices' => [0], // A
                'explanation' => "Deleted files go to Recycle Bin first.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "Which program runs first after booting the computer and loading the GUI?",
                'options' => ['Desktop Manager', 'File Manager', 'Windows Explorer', 'Authentication'],
                'correct_indices' => [3], // D
                'explanation' => "Authentication (login) runs after GUI loads.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "Which shows a software-related problem? (Select best answers)",
                'options' => ['Thrashing', 'Corrupt Registry', 'Improper Drivers', 'Virus', 'Compatibility Error'],
                'correct_indices' => [1], // B
                'explanation' => "All are software-related problems.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "What is Microsoft Windows?",
                'options' => ['Operating system', 'Graphics program', 'Word Processing', 'Database program'],
                'correct_indices' => [0], // A
                'explanation' => "Windows is an operating system.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "Which is the first program run on a computer when the computer boots up?",
                'options' => ['System software', 'Operating system', 'System operations', 'None'],
                'correct_indices' => [1], // B
                'explanation' => "OS is the first program to run after boot.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Beep codes are generated by which of the following?",
                'options' => ['CMOS', 'RTC', 'POST', 'Windows'],
                'correct_indices' => [2], // C
                'explanation' => "POST (Power-On Self-Test) generates beep codes.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Which bus slot provides the highest video performance?",
                'options' => ['PCI', 'SCSI', 'AGP', 'PCIe'],
                'correct_indices' => [3], // D
                'explanation' => "PCIe is the modern high-performance video slot.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Which connectors is used for musical equipment?",
                'options' => ['MIDI', 'HDMI', 'DVI', 'DisplayPort'],
                'correct_indices' => [0], // A
                'explanation' => "MIDI connects musical instruments.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Moving your CPU's speed beyond its normal operating range is called",
                'options' => ['Overclocking', 'Overdriving', 'Overpowering', 'Over speeding'],
                'correct_indices' => [0], // A
                'explanation' => "Overclocking increases CPU clock beyond spec.",
            ],
            [
                'part' => 'Computer Security, Malware & BIOS Ethics',
                'text' => "Which password is used in the BIOS (CMOS) to prevent end users from accessing BIOS contents?",
                'options' => ['Supervisor', 'User', 'Administrator', 'Local'],
                'correct_indices' => [0], // A
                'explanation' => "Supervisor password restricts BIOS access.",
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => "What does a yellow exclamation point next to a device in Device Manager indicate?",
                'options' => ['Driver not properly installed', 'Device is disabled', 'Driver not digitally signed', 'Driver needs upgrade'],
                'correct_indices' => [0], // A
                'explanation' => "Yellow ! = driver problem/resource conflict.",
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => "Which tool should always be used when working on the inside of the computer?",
                'options' => ['Cordless drill', 'Antistatic strap', 'Multimeter', 'Screwdriver'],
                'correct_indices' => [1], // B
                'explanation' => "Antistatic strap prevents ESD damage.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "On a laptop, which would most likely be a pointing device?",
                'options' => ['Serial mouse', 'PS/2 mouse', 'USB mouse', 'Touchpad'],
                'correct_indices' => [3], // D
                'explanation' => "Touchpad is built-in laptop pointing device.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Which device can store a maximum of 1.44 MB on a removable disk?",
                'options' => ['Floppy drive', 'CD-ROM', 'ROM', 'Compact Flash'],
                'correct_indices' => [0], // A
                'explanation' => "Floppy = 1.44 MB capacity.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Which type of RAM has a peak transfer of 12,800 MB/s?",
                'options' => ['DDR3-800', 'DDR2-1600', 'DDR3-1600', 'DDR4-1060'],
                'correct_indices' => [2], // C
                'explanation' => "DDR3-1600 × 8 bytes = 12,800 MB/s.",
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => "A computer has a lot of dust inside. How should you clean this?",
                'options' => ['Disassemble power supply', 'Use vacuum', 'Surface dust cleaning solution', 'Use compressed air'],
                'correct_indices' => [3], // D
                'explanation' => "Compressed air safely removes dust.",
            ],
            [
                'part' => 'Computer Security, Malware & BIOS Ethics',
                'text' => "Setting an administrator password in the BIOS accomplishes which of the following?",
                'options' => ['Prevents rearranging boot order', 'Prevents reading e-mail', 'Prevents virus from infecting MBR', 'Prevents attacker from opening case'],
                'correct_indices' => [0], // A
                'explanation' => "BIOS admin password restricts boot order changes.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "What is an LCD display's contrast ratio defined as?",
                'options' => ['Power consumption', 'Display resolution and brightness', 'The darkest and lightest outputs', 'Power savings'],
                'correct_indices' => [2], // C
                'explanation' => "Contrast ratio = darkest/lightest output.",
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => "Which tools can protect you in the case of a surge?",
                'options' => ['Torx wrench', 'Antistatic strap', 'Voltmeter', 'Antistatic mat', 'Surge suppressor / UPS (None of the standard hand tools)'],
                'correct_indices' => [4], // E
                'explanation' => "Surge suppressor or UPS protects against surges.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "What connector can have audio and video pass through it?",
                'options' => ['VGA', 'RGB', 'DVI', 'HDMI'],
                'correct_indices' => [3], // D
                'explanation' => "HDMI carries both audio and video.",
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => "You just upgraded the CPU. Which can make your computer shut down automatically after a few minutes?",
                'options' => ['Wrong CPU driver', 'Wrong voltage to CPU', 'Incorrect CPU installed', 'CPU has overheated'],
                'correct_indices' => [3], // D
                'explanation' => "Overheating triggers auto-shutdown.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Which power connections might be used by hard drives? (Select two.)",
                'options' => ['8-pin', '7-pin', 'Molex', '35-pin', 'Berg'],
                'correct_indices' => [2], // C
                'explanation' => "Molex and Berg (floppy) connectors.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "You want to upgrade memory. Which is user-replaceable memory in a PC?",
                'options' => ['CMOS', 'BIOS', 'DRAM', 'SRAM', 'ROM'],
                'correct_indices' => [2], // C
                'explanation' => "DRAM (RAM modules) are user-replaceable.",
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => "Which is not a configuration that can be made in the BIOS?",
                'options' => ['Boot sequence', 'Temperature thresholds', 'Overclocking', 'Install drivers', 'Intrusion detection'],
                'correct_indices' => [3], // D
                'explanation' => "Drivers are installed in OS, not BIOS.",
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => "When working on a computer, which should you disconnect to prevent electrical shock? (Select two.)",
                'options' => ['Printer', 'Mouse', 'Power supply cord cable', 'Power cord cable'],
                'correct_indices' => [2], // C
                'explanation' => "Disconnect power supply cord and power cord.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Which controls the connection between the CPU and the PCIe x16 expansion slot?",
                'options' => ['Northbridge', 'Power supply', 'Memory', 'Memory controller'],
                'correct_indices' => [0], // A
                'explanation' => "Northbridge (or integrated controller) manages PCIe x16.",
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => "A customer experiences a server crash. Manager is upset. What should you do?",
                'options' => ['Stay calm and do job efficiently', 'Take customer for coffee', 'Avoid customer', 'Refer to supervisor'],
                'correct_indices' => [0], // A
                'explanation' => "Stay calm and work professionally.",
            ],
            [
                'part' => 'Computer Security, Malware & BIOS Ethics',
                'text' => "You run across a list of employees about to be let go. What should you do?",
                'options' => ['Turn sheet over', 'Act as if you never saw list', 'Tell everyone', 'Yell at manager'],
                'correct_indices' => [1], // B
                'explanation' => "Maintain confidentiality and act professionally.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Which is the newest type of mouse connection?",
                'options' => ['Serial', 'USB', 'PS/2', 'Parallel'],
                'correct_indices' => [1], // B
                'explanation' => "USB is newest and most common.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Which is a unique characteristic of a dual-core processor versus a single-core processor?",
                'options' => ['Two cores with separate caches on same chip', 'Several unique cores with same cache on two chips', 'Uses higher voltage', 'Requires more RAM'],
                'correct_indices' => [0], // A
                'explanation' => "Two cores, separate caches, one chip.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "You need to expand peripherals. Which type of card should you install?",
                'options' => ['Modem', 'Network adapter', 'USB card', 'TV tuner card'],
                'correct_indices' => [2], // C
                'explanation' => "USB card adds more USB ports.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Which is a typical speed of a SATA hard drive?",
                'options' => ['1000 Mbps', '3.1 GHz', '8 GB', '7200 RPM'],
                'correct_indices' => [3], // D
                'explanation' => "7200 RPM is typical HDD rotational speed.",
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => "One way to provide preventive maintenance to a hard drive is to do what?",
                'options' => ['Upgrade cache', 'Increase RAM', 'Install second hard drive', 'Keep area of airflow around drive'],
                'correct_indices' => [3], // D
                'explanation' => "Proper airflow prevents overheating.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "A USB port can connect up to ______ different peripherals.",
                'options' => ['125', '126', '127', '128'],
                'correct_indices' => [2], // C
                'explanation' => "127 devices (including host).",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "You need to replace and upgrade memory card in a smartphone. Which type?",
                'options' => ['SSD', 'CF', 'USB flash drive', 'SD'],
                'correct_indices' => [3], // D
                'explanation' => "microSD is standard for smartphones.",
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => "Based on client requests, which order is correct from high to low priority? 1. Computer always restarts 2. Black screen 3. Develop new software 4. Monitor doesn't work 5. Disk full warning 6. Salary calculation doesn't work",
                'options' => ['6,3,4,5,1,2', '1,3,2,4,5,6', '1,2,3,4,5,6', '6,2,1,5,3,4'],
                'correct_indices' => [0], // A
                'explanation' => "6 (salary=critical), 3 (software dev), 4 (monitor), 5 (disk), 1 (restart), 2 (black screen).",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "Which software is used to make bootable USB drive for Windows 10?",
                'options' => ['Power ISO', 'Rufus', 'USB Installer', 'All'],
                'correct_indices' => [3], // D
                'explanation' => "All can create bootable USB drives.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "What are basic ideas we consider during formatting? (Select best answers)",
                'options' => ['Check minimum HW requirement', 'Make bootable devices', 'Backup critical data', 'Identify partition of drive'],
                'correct_indices' => [0], // A
                'explanation' => "All are important.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "Which software is called product-oriented software?",
                'options' => ['System Software', 'Application software', 'Device Driver software', 'System Utility software'],
                'correct_indices' => [1], // B
                'explanation' => "Application software is product-oriented.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "Which type of system software manages processor, memory, files, protecting and scheduling?",
                'options' => ['Operating system', 'Application software', 'Device Driver software', 'System Utility software'],
                'correct_indices' => [0], // A
                'explanation' => "OS manages all these resources.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "The system software which manages particular types of hardware devices is called",
                'options' => ['Operating system', 'Application software', 'Device Driver software', 'System Utility software'],
                'correct_indices' => [2], // C
                'explanation' => "Device drivers manage specific hardware.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "The type of system software that makes computer work more efficiently is known as",
                'options' => ['Operating system', 'Application software', 'Device Driver software', 'System Utility software'],
                'correct_indices' => [3], // D
                'explanation' => "System utilities optimize performance.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "Select the correct statement about the abstract view of components of a computer system.",
                'options' => ['OS at bottom of driver software', 'On top of hardware is driver software', 'Utility software acts as intermediary', 'Driver system hides hardware'],
                'correct_indices' => [1], // B
                'explanation' => "Driver software sits directly on hardware.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "From the following software, which is the language software?",
                'options' => ['Application software', 'Operating system software', 'Compiler software', 'Utility software'],
                'correct_indices' => [2], // C
                'explanation' => "Compiler is language software.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "Which is used to change high level language to low level statement by statement?",
                'options' => ['Interpreter', 'Compiler', 'Assembler', 'Utility'],
                'correct_indices' => [0], // A
                'explanation' => "Interpreter translates statement by statement.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "Which type of OS does not allow user and computer to interact directly?",
                'options' => ['Batch OS', 'Time sharing OS', 'Embedded OS', 'Multiprogramming OS'],
                'correct_indices' => [0], // A
                'explanation' => "Batch OS processes jobs without direct interaction.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "Which type of OS provides environment in which multiple independent computers work with each other?",
                'options' => ['Batch OS', 'Time sharing OS', 'Distributed OS', 'Multiprogramming OS'],
                'correct_indices' => [2], // C
                'explanation' => "Distributed OS links independent computers.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "The network of electric wire inside the computer system which allows components to communicate is known as",
                'options' => ['Video card', 'Audio card', 'Bus', 'Printer'],
                'correct_indices' => [2], // C
                'explanation' => "Bus = communication pathway.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "The data bus is ______ directional.",
                'options' => ['Single directional', 'Multi-directional', 'Bidirectional', 'None'],
                'correct_indices' => [2], // C
                'explanation' => "Data bus is bidirectional.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "A program in execution is called a",
                'options' => ['Programming', 'Process', 'High-level Language reading', 'Data releasing'],
                'correct_indices' => [1], // B
                'explanation' => "Process = program in execution.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Which is not an example of a peripheral device?",
                'options' => ['Keyboard', 'Mouse', 'Register', 'Speakers'],
                'correct_indices' => [2], // C
                'explanation' => "Register is internal CPU component.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "The speed at which a CPU processes data to convert it, is measured in:",
                'options' => ['megabytes', 'gigahertz', 'Gigabytes', 'Terabytes'],
                'correct_indices' => [1], // B
                'explanation' => "CPU speed measured in GHz.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "For each instruction of program in memory the CPU goes through a",
                'options' => ['decode - fetch - execute', 'execute - store - decode', 'fetch - decode - execute', 'fetch - execute - decode'],
                'correct_indices' => [2], // C
                'explanation' => "Fetch → Decode → Execute cycle.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Which memory is non-volatile and may be written only once?",
                'options' => ['RAM', 'EE-PROM', 'EPROM', 'PROM'],
                'correct_indices' => [3], // D
                'explanation' => "PROM can be written only once.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "In magnetic disks data is organized on the platter in concentric sets or rings called",
                'options' => ['sector', 'track', 'head', 'block'],
                'correct_indices' => [1], // B
                'explanation' => "Concentric rings = tracks.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "Which file system allows permission, encryption and compression on the file?",
                'options' => ['NTFS', 'FAT8', 'FAT16', 'FAT32'],
                'correct_indices' => [0], // A
                'explanation' => "NTFS supports permissions, encryption, compression.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "______ is an operating system's overall structure in which file named, stored and organized in storage devices.",
                'options' => ['File system', 'File allocation table', 'New technology file system', 'Dual operating system'],
                'correct_indices' => [0], // A
                'explanation' => "File system defines naming/storage organization.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "______ is the process of creating logical division of the hard drive in one or more.",
                'options' => ['Formatting', 'Partition', 'Upgrading', 'Booting'],
                'correct_indices' => [1], // B
                'explanation' => "Partitioning creates logical divisions.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "______ is the process of creating and configuring a file allocation table...",
                'options' => ['Formatting', 'Partition', 'Upgrading', 'Booting'],
                'correct_indices' => [0], // A
                'explanation' => "Formatting creates file system structures.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "From the following file system types which one is the oldest version file allocation types?",
                'options' => ['FAT 12', 'FAT 16', 'FAT 32', 'exFAT'],
                'correct_indices' => [0], // A
                'explanation' => "FAT12 is oldest.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "From the following File Allocation Tables which one have maximum number of clusters?",
                'options' => ['FAT 12', 'FAT 16', 'FAT 32', 'exFAT'],
                'correct_indices' => [3], // D
                'explanation' => "exFAT supports most clusters.",
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => "Which one of the following is false about the New Technology file system?",
                'options' => ['Automatically repairs errors without displaying message', 'Keeps details about transaction log'],
                'correct_indices' => [0], // A
                'explanation' => "False (NTFS does not auto-repair without messages).",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "In comparison to the internal (main) memory, tape or disk memory is",
                'options' => ['faster and more expensive', 'slower and more expensive', 'slower and less expensive', 'faster and less expensive'],
                'correct_indices' => [2], // C
                'explanation' => "Disk/tape is slower and cheaper than RAM.",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Arithmetic logic unit I. performs arithmetic operations II. stores data III. performs comparison IV. communicates with input devices",
                'options' => ['I only', 'II only', 'I and II only', 'I and III only'],
                'correct_indices' => [3], // D
                'explanation' => "ALU performs arithmetic (I) and comparison (III).",
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Impact printers",
                'options' => ['strike a ribbon against paper', 'include ink-jet and thermal', 'more expensive than laser', 'use optical technology'],
                'correct_indices' => [0], // A
                'explanation' => "Impact printers strike ribbon against paper.",
            ],
        ];

        $labels = ['a', 'b', 'c', 'd', 'e'];
        $order = 1;

        DB::beginTransaction();
        try {
            foreach ($questions as $q) {
                $topicId = $getTopicId($q['part']);
                $correctIndices = $q['correct_indices'];

                // Primary correct text
                $firstCorrectIdx = $correctIndices[0] ?? 0;
                $correctText = $q['options'][$firstCorrectIdx] ?? ($q['options'][0] ?? '');
                if (count($correctIndices) > 1) {
                    $optTexts = array_map(function($idx) use ($q, $labels) {
                        return ($labels[$idx] ?? '') . '. ' . ($q['options'][$idx] ?? '');
                    }, $correctIndices);
                    $correctText = implode('; ', $optTexts);
                }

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
                        'is_correct' => in_array($i, $correctIndices) ? 1 : 0,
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for Computer Maintenance & Troubleshooting MCQ Worksheet (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

