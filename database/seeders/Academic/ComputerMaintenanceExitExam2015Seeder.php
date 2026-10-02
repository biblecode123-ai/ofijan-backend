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
            ->where('topic_name', 'Computer Science')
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

        // 6. Questions definition
        $questions = [
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => '______ is when the computer is turned on and the operating system is loading.',
                'options' => ['Tracking', 'Booting', 'Flashing', 'Tapping'],
                'correct_indices' => [1],
                'explanation' => 'Booting is the process of starting a computer and loading the operating system.',
            ],
            [
                'part' => 'Computer Security, Malware & BIOS Ethics',
                'text' => '______ is a situation when a program misbehaves only when certain conditions are met; otherwise it works as a genuine program.',
                'options' => ['Trojan Horse', 'Trap Door', 'Logic bomb', 'Virus'],
                'correct_indices' => [2],
                'explanation' => 'A logic bomb is a piece of code that triggers malicious behavior only when specific conditions are met.',
            ],
            [
                'part' => 'Computer Security, Malware & BIOS Ethics',
                'text' => 'What is a Trojan horse?',
                'options' => [
                    'It is a useful way to encrypt password',
                    'It is a user which steals valuable information',
                    'It is a rogue program which tricks users',
                    'It\'s a brute force attack algorithm'
                ],
                'correct_indices' => [2],
                'explanation' => 'A Trojan horse is a rogue program that disguises itself as legitimate software to trick users.',
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => 'When you delete a file in your computer, where does it go?',
                'options' => ['Recycle bin', 'Hard disk', 'Taskbar', 'None of these'],
                'correct_indices' => [0],
                'explanation' => 'Deleted files go to the Recycle Bin (on Windows) before permanent deletion.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'Which program runs first after booting the computer and loading the GUI?',
                'options' => ['Desktop Manager', 'File Manager', 'Windows Explorer', 'Authentication'],
                'correct_indices' => [3],
                'explanation' => 'Authentication (login) is required after the GUI loads to verify the user\'s identity.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'Which of the following shows a software-related problem? (Select the best answers.)',
                'options' => ['Thrashing', 'Corrupt Registry', 'Improper Drivers', 'Virus', 'Compatibility Error'],
                'correct_indices' => [1, 2, 3, 4],
                'explanation' => 'Corrupt Registry, Improper Drivers, Virus, and Compatibility Error are software-related problems. Thrashing is a memory/hardware-related performance issue.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'What is Microsoft Windows?',
                'options' => ['Operating system', 'Graphics program', 'Word Processing', 'Database program'],
                'correct_indices' => [0],
                'explanation' => 'Microsoft Windows is an operating system.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'Which is the first program run on a computer when the computer boots up?',
                'options' => ['System software', 'Operating system', 'System operations', 'None'],
                'correct_indices' => [1],
                'explanation' => 'The operating system is the first program that runs after booting.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Beep codes are generated by which of the following?',
                'options' => ['CMOS', 'RTC', 'POST', 'Windows'],
                'correct_indices' => [2],
                'explanation' => 'POST (Power-On Self-Test) generates beep codes to indicate hardware errors.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Which bus slot provides the highest video performance?',
                'options' => ['PCI', 'SCSI', 'AGP', 'PCIe'],
                'correct_indices' => [3],
                'explanation' => 'PCIe (PCI Express) provides the highest video performance for modern graphics cards.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Which of the following connectors is used for musical equipment?',
                'options' => ['MIDI', 'HDMI', 'DVI', 'DisplayPort'],
                'correct_indices' => [0],
                'explanation' => 'MIDI (Musical Instrument Digital Interface) connectors are used for musical equipment.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Moving your CPU\'s speed beyond its normal operating range is called',
                'options' => ['Overclocking', 'Overdriving', 'Overpowering', 'Over speeding'],
                'correct_indices' => [0],
                'explanation' => 'Overclocking is the process of increasing a CPU\'s clock speed beyond its normal operating range.',
            ],
            [
                'part' => 'Computer Security, Malware & BIOS Ethics',
                'text' => 'Which password is used in the BIOS (CMOS) to prevent end users from accessing the BIOS contents?',
                'options' => ['Supervisor', 'User', 'Administrator', 'Local'],
                'correct_indices' => [0],
                'explanation' => 'The supervisor password prevents access to BIOS contents.',
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => 'What does a yellow exclamation point next to a device in the Device Manager indicate?',
                'options' => [
                    'A driver is not properly installed for this device.',
                    'The device is disabled.',
                    'The driver is not digitally signed.',
                    'The device driver needs to be upgraded.'
                ],
                'correct_indices' => [0],
                'explanation' => 'A yellow exclamation point indicates a driver is not properly installed or there\'s a resource conflict.',
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => 'Which tool should always be used when working on the inside of the computer?',
                'options' => ['Cordless drill', 'Antistatic strap', 'Multimeter', 'Screwdriver'],
                'correct_indices' => [1],
                'explanation' => 'An antistatic strap prevents electrostatic discharge (ESD) damage to components.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'On a laptop, which of the following would most likely be a pointing device?',
                'options' => ['Serial mouse', 'PS/2 mouse', 'USB mouse', 'Touchpad'],
                'correct_indices' => [3],
                'explanation' => 'A touchpad is the built-in pointing device on most laptops.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Which device can store a maximum of 1.44 MB on a removable disk?',
                'options' => ['Floppy drive', 'CD-ROM', 'ROM', 'Compact Flash'],
                'correct_indices' => [0],
                'explanation' => 'A floppy drive stores up to 1.44 MB on a removable floppy disk.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Which type of RAM has a peak transfer of 12,800 MB/s?',
                'options' => ['DDR3-800', 'DDR2-1600', 'DDR3-1600', 'DDR4-1060'],
                'correct_indices' => [2],
                'explanation' => 'DDR3-1600 has a peak transfer rate of 12,800 MB/s (1600 MHz × 8 bytes).',
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => 'A computer you are working on has a lot of dust inside it. How should you clean this?',
                'options' => [
                    'Disassemble the power supply and remove the dust.',
                    'Use a vacuum to clean up the dust.',
                    'Use a surface dust cleaning solution.',
                    'Use compressed air to remove the dust.'
                ],
                'correct_indices' => [3],
                'explanation' => 'Compressed air is the safest way to remove dust from computer components.',
            ],
            [
                'part' => 'Computer Security, Malware & BIOS Ethics',
                'text' => 'Setting an administrator password in the BIOS accomplishes which of the following?',
                'options' => [
                    'Prevents a user from rearranging the boot order',
                    'Prevents a user from reading e-mail',
                    'Prevents a virus from infecting the MBR',
                    'Prevents an attacker from opening the case'
                ],
                'correct_indices' => [0],
                'explanation' => 'An administrator password prevents unauthorized changes to BIOS settings, including boot order.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'What is an LCD display\'s contrast ratio defined as?',
                'options' => [
                    'Power consumption',
                    'Display resolution and brightness',
                    'The darkest and lightest outputs',
                    'Power savings'
                ],
                'correct_indices' => [2],
                'explanation' => 'Contrast ratio is the ratio between the darkest and lightest outputs of a display.',
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => 'Which of the following tools can protect you in the case of a surge?',
                'options' => ['Torx wrench', 'Antistatic strap', 'Voltmeter', 'Antistatic mat', 'Surge suppressor / UPS (None of the standard hand tools)'],
                'correct_indices' => [4],
                'explanation' => 'A surge suppressor or UPS protects against power surges. None of the listed hand tools provide surge protection.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'What connector can have audio and video pass through it?',
                'options' => ['VGA', 'RGB', 'DVI', 'HDMI'],
                'correct_indices' => [3],
                'explanation' => 'HDMI carries both audio and video signals.',
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => 'You just upgraded the CPU. Which of the following can make your computer shut down automatically after a few minutes? (Select the best answer.)',
                'options' => [
                    'Wrong CPU driver.',
                    'Wrong voltage to the CPU.',
                    'Incorrect CPU has been installed.',
                    'CPU has overheated.'
                ],
                'correct_indices' => [3],
                'explanation' => 'Overheating is the most common cause of automatic shutdown after a CPU upgrade (improper heatsink installation).',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Which of the following power connections might be used by hard drives? (Select the two best answers.)',
                'options' => ['8-pin', '7-pin', 'Molex', '35-pin', 'Berg'],
                'correct_indices' => [2, 4],
                'explanation' => 'Molex and Berg are power connectors used by older hard drives (and floppy drives). 7-pin is SATA data.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'You want to upgrade memory in your computer. Which of the following is user-replaceable memory in a PC?',
                'options' => ['CMOS', 'BIOS', 'DRAM', 'SRAM', 'ROM'],
                'correct_indices' => [2],
                'explanation' => 'DRAM (Dynamic RAM) is the user-replaceable memory in a PC.',
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => 'Which of the following is not a configuration that can be made in the BIOS?',
                'options' => ['Boot sequence', 'Temperature thresholds', 'Overclocking', 'Install drivers', 'Intrusion detection'],
                'correct_indices' => [3],
                'explanation' => 'Drivers are installed in the operating system, not in the BIOS.',
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => 'When working on a computer, which of the following should you disconnect to prevent electrical shock? (Select the two best answers.)',
                'options' => ['Printer', 'Mouse', 'Power supply cord cable', 'Power cord cable'],
                'correct_indices' => [2, 3],
                'explanation' => 'Disconnect the power cord and power supply cable to prevent electrical shock.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Which of the following controls the connection between the CPU and the PCIe x16 expansion slot?',
                'options' => ['Northbridge', 'Power supply', 'Memory', 'Memory controller'],
                'correct_indices' => [0],
                'explanation' => 'The Northbridge (or integrated memory controller in modern CPUs) controls the connection between CPU and PCIe x16.',
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => 'A customer experiences a server crash. When you arrive, the manager is upset about this problem. What should you do in this scenario?',
                'options' => [
                    'Stay calm and do the job as efficiently as possible.',
                    'Take the customer out for a cup of coffee.',
                    'Avoid the customer and get the job done quickly.',
                    'Refer the customer to your supervisor.'
                ],
                'correct_indices' => [0],
                'explanation' => 'Stay calm and work efficiently to resolve the issue professionally.',
            ],
            [
                'part' => 'Computer Security, Malware & BIOS Ethics',
                'text' => 'As you are servicing a manager\'s PC at your company, you run across a list of names of employees who are supposedly about to be let go from the company. Some of these people are coworkers. What should you do?',
                'options' => [
                    'Turn the sheet over.',
                    'Act as if you never saw the list.',
                    'In secret, tell everyone who was on the list.',
                    'Yell at the manager for having that list out.'
                ],
                'correct_indices' => [1],
                'explanation' => 'Maintain confidentiality and act professionally as if you never saw the list.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Which of the following is the newest type of mouse connection?',
                'options' => ['Serial', 'USB', 'PS/2', 'Parallel'],
                'correct_indices' => [1],
                'explanation' => 'USB is the newest and most common mouse connection type.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Which of the following is a unique characteristic of a dual-core processor versus a single-core processor?',
                'options' => [
                    'A dual-core processor has two cores, with separate caches, on the same physical chip.',
                    'A dual-core processor has several unique cores, with the same cache, on two different chips.',
                    'A dual-core processor uses higher voltage than a single-core processor.',
                    'A dual-core processor requires more RAM to function than a single-core processor'
                ],
                'correct_indices' => [0],
                'explanation' => 'A dual-core processor has two cores with separate caches on the same physical chip.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'You need to expand the peripherals of a computer, but the system doesn\'t have enough ports. Which type of card should you install?',
                'options' => ['Modem', 'Network adapter', 'USB card', 'TV tuner card'],
                'correct_indices' => [2],
                'explanation' => 'A USB card adds additional USB ports for peripherals.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Which of the following is a typical speed of a SATA hard drive?',
                'options' => ['1000 Mbps', '3.1 GHz', '8 GB', '7200 RPM'],
                'correct_indices' => [3],
                'explanation' => '7200 RPM is a typical rotational speed for SATA hard drives.',
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => 'One way to provide preventive maintenance to a hard drive is to do what?',
                'options' => [
                    'Upgrade the cache on the drive to improve performance.',
                    'Increase the amount of RAM on the PC to increase the page file.',
                    'Install a second hard drive.',
                    'Keep an area of airflow around the drive so that it doesn\'t overheat.'
                ],
                'correct_indices' => [3],
                'explanation' => 'Proper airflow prevents overheating, which extends hard drive life.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'A USB port can connect up to ______ different peripherals together with a single connector.',
                'options' => ['125', '126', '127', '128'],
                'correct_indices' => [2],
                'explanation' => 'USB supports up to 127 devices (including the host).',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'You need to replace and upgrade the memory card in a smartphone. Which type of memory does this smartphone most likely use?',
                'options' => ['SSD', 'CF', 'USB flash drive', 'SD'],
                'correct_indices' => [3],
                'explanation' => 'Smartphones typically use SD (microSD) cards for expandable storage.',
            ],
            [
                'part' => 'Troubleshooting & Preventive Maintenance',
                'text' => "Based on the client requests, which order is most correct from high to low priority based on the organization's critical system?\n\n1. Mr. Abera — computer always restarts\n2. Dr. Multa — computer shows black screen\n3. Dr. Abeebe — develop new software resource\n4. Mr. Abera — monitor does not work\n5. Mr. Geda — computer giving warning for disk full\n6. Miss. Abeba — salary calculation program does not work",
                'options' => [
                    '6, 3, 4, 5, 1, 2',
                    '1, 3, 2, 4, 5, 6',
                    '1, 2, 3, 4, 5, 6',
                    '6, 2, 1, 5, 3, 4'
                ],
                'correct_indices' => [0],
                'explanation' => 'Salary calculation (6) is most critical, followed by software development (3), then hardware issues.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'Which software is used to make a bootable USB drive for Windows 10?',
                'options' => ['Power ISO', 'Rufus', 'USB Installer', 'All of the above'],
                'correct_indices' => [3],
                'explanation' => 'Power ISO, Rufus, and USB Installer can all create bootable USB drives.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'What are the basic ideas we consider during formatting the computer? (Select the best answers.)',
                'options' => [
                    'Check the minimum HW requirement of the Windows you have',
                    'Make the bootable devices such as USB Drive',
                    'Backup data critical data',
                    'Identify the partition of your drive'
                ],
                'correct_indices' => [0, 1, 2, 3],
                'explanation' => 'All are important considerations when formatting a computer: checking hardware requirements, preparing bootable media, backing up data, and identifying partitions.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'Which software is called product-oriented software?',
                'options' => ['System Software', 'Application software', 'Device Driver software', 'System Utility software'],
                'correct_indices' => [1],
                'explanation' => 'Application software is product-oriented (developed for specific user needs).',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'Which type of system software is used to manage processor, memory, files, and protecting as well as scheduling computer programs?',
                'options' => ['Operating system', 'Application software', 'Device Driver software', 'System Utility software'],
                'correct_indices' => [0],
                'explanation' => 'The operating system manages processor, memory, files, and program scheduling.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'The system software which is used to manage particular types of hardware devices attached to the computer such as printer, keyboard, and network is called',
                'options' => ['Operating system', 'Application software', 'Device Driver software', 'System Utility software'],
                'correct_indices' => [2],
                'explanation' => 'Device drivers manage specific hardware devices.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'The type of system software that makes the computer work more efficiently or boosts the performance of the computer is known as',
                'options' => ['Operating system', 'Application software', 'Device Driver software', 'System Utility software'],
                'correct_indices' => [3],
                'explanation' => 'System utility software improves computer performance and efficiency.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'Select the correct statement about the abstract view of the components of a computer system with the system software.',
                'options' => [
                    'The placement of the operating system is at the bottom of the driver software',
                    'In the computer system, on the top of the hardware is always the driver software',
                    'Utility software acts as an intermediary between the user of a computer and the computer hardware',
                    'Driver system is used to hide the hardware and gives the programmer a more convenient set of instructions to work with.'
                ],
                'correct_indices' => [1],
                'explanation' => 'In the abstract view, driver software sits directly on top of hardware.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'From the following software, which is the language software?',
                'options' => ['Application software', 'Operating system software', 'Compiler software', 'Utility software'],
                'correct_indices' => [2],
                'explanation' => 'Compiler software is language software (translates high-level to low-level).',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'From the following software types, which one is used to change high-level language to low-level statement by statement?',
                'options' => ['Interpreter', 'Compiler', 'Assembler', 'Utility'],
                'correct_indices' => [0],
                'explanation' => 'An interpreter translates and executes high-level code statement by statement.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'Which type of operating system does not allow the user and computer to interact directly?',
                'options' => [
                    'Batch operating system',
                    'Time sharing operating system',
                    'Embedded operating system',
                    'Multiprogramming operating system'
                ],
                'correct_indices' => [0],
                'explanation' => 'Batch operating systems process jobs in batches without direct user interaction.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'Which type of operating system provides the environment in which multiple independent computers work with each other?',
                'options' => [
                    'Batch operating system',
                    'Time sharing operating system',
                    'Distributed operating system',
                    'Multiprogramming operating system'
                ],
                'correct_indices' => [2],
                'explanation' => 'A distributed operating system manages multiple independent computers as a single system.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'The network of electric wire inside the computer system which allows the components to communicate with each other is known as',
                'options' => ['Video card', 'Audio card', 'Bus', 'Printer'],
                'correct_indices' => [2],
                'explanation' => 'A bus is the network of wires that allows components to communicate.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'The data bus is ______ directional.',
                'options' => ['Single directional', 'Multi-directional', 'Bidirectional', 'None of the above'],
                'correct_indices' => [2],
                'explanation' => 'The data bus is bidirectional (data can flow both ways).',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'A program in execution is called a',
                'options' => ['Programming', 'Process', 'High-level Language reading', 'Data releasing'],
                'correct_indices' => [1],
                'explanation' => 'A program in execution is called a process.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Which is not an example of a peripheral device?',
                'options' => ['Keyboard', 'Mouse', 'Register', 'Speakers'],
                'correct_indices' => [2],
                'explanation' => 'A register is an internal CPU component, not a peripheral device.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'The speed at which a CPU processes data to convert it, is measured in:',
                'options' => ['megabytes', 'gigahertz', 'Gigabytes', 'Terabytes'],
                'correct_indices' => [1],
                'explanation' => 'CPU speed is measured in gigahertz (GHz).',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'For each instruction of a program in memory, the CPU goes through a',
                'options' => [
                    'decode - fetch - execute sequence',
                    'execute - store - decode sequence',
                    'fetch - decode - execute sequence',
                    'fetch - execute - decode sequence'
                ],
                'correct_indices' => [2],
                'explanation' => 'The CPU follows fetch → decode → execute cycle.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Which memory is non-volatile and may be written only once?',
                'options' => ['RAM', 'EE-PROM', 'EPROM', 'PROM'],
                'correct_indices' => [3],
                'explanation' => 'PROM (Programmable Read-Only Memory) is non-volatile and can be written only once.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'In magnetic disks, data is organized on the platter in concentric sets or rings called',
                'options' => ['sector', 'track', 'head', 'block'],
                'correct_indices' => [1],
                'explanation' => 'Concentric rings on a magnetic disk platter are called tracks.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'Which file system allows permission, encryption, and compression on the file?',
                'options' => ['NTFS', 'FAT8', 'FAT16', 'FAT32'],
                'correct_indices' => [0],
                'explanation' => 'NTFS supports permissions, encryption, and compression.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => '______ is an operating system\'s overall structure in which files are named, stored, and organized in the storage devices.',
                'options' => ['File system', 'File allocation table', 'New technology file system', 'Dual operating system'],
                'correct_indices' => [0],
                'explanation' => 'A file system defines how files are named, stored, and organized.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => '______ is the process of creating logical division of the hard drive in one or more.',
                'options' => ['Formatting', 'Partition', 'Upgrading', 'Booting'],
                'correct_indices' => [1],
                'explanation' => 'Partitioning creates logical divisions of a hard drive.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => '______ is the process of creating and configuring a file allocation table or new technology file system as well as creating the root directory.',
                'options' => ['Formatting', 'Partition', 'Upgrading', 'Booting'],
                'correct_indices' => [0],
                'explanation' => 'Formatting creates and configures the file system and root directory.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'From the following file system types, which one is the oldest version of file allocation types?',
                'options' => ['FAT 12', 'FAT 16', 'FAT 32', 'exFAT'],
                'correct_indices' => [0],
                'explanation' => 'FAT12 is the oldest file allocation table version.',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'From the following File Allocation Tables, which one has the maximum number of clusters?',
                'options' => ['FAT 12', 'FAT 16', 'FAT 32', 'exFAT'],
                'correct_indices' => [3],
                'explanation' => 'exFAT supports the maximum number of clusters (up to 2^32).',
            ],
            [
                'part' => 'Operating Systems & Software Architecture',
                'text' => 'Which one of the following is false about the New Technology File System on storage devices?',
                'options' => [
                    'It automatically repairs hard drive errors without displaying the error message',
                    'It keeps details about the transaction log which helps to recover files from failure'
                ],
                'correct_indices' => [0],
                'explanation' => 'NTFS does not automatically repair errors without displaying messages; it logs errors and may require user intervention.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'In comparison to the internal (main) memory, tape or disk memory is',
                'options' => [
                    'faster and more expensive',
                    'slower and more expensive',
                    'slower and less expensive',
                    'faster and less expensive'
                ],
                'correct_indices' => [2],
                'explanation' => 'Tape/disk memory is slower and less expensive than main memory.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => "Arithmetic logic unit\n\nI. performs arithmetic operations\nII. stores data\nIII. performs comparison\nIV. communicates with input devices\n\nThe correct one is",
                'options' => ['I only', 'II only', 'I and II only', 'I and III only'],
                'correct_indices' => [3],
                'explanation' => 'The ALU performs arithmetic (I) and comparison/logic (III) operations. It does not store data or communicate with input devices.',
            ],
            [
                'part' => 'Hardware Components, Storage & System Architecture',
                'text' => 'Impact printers',
                'options' => [
                    'strike a ribbon against the paper to produce character images.',
                    'include ink-jet and thermal devices',
                    'are more expensive than laser printers',
                    'use optical technology'
                ],
                'correct_indices' => [0],
                'explanation' => 'Impact printers strike a ribbon against paper to produce characters.',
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

