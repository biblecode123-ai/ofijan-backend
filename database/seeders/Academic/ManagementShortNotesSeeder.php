<?php

namespace Database\Seeders\Academic;

use App\Models\Course;
use App\Models\Department;
use App\Models\StudyMaterial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seed high-yield short notes for the Management department covering
 * Introduction to Management and Organizational Behaviour.
 *
 * Content is distilled from the official Ofijan management study guides.
 * Safe to run more than once: rows are matched on `title` and skipped when
 * they already exist.
 *
 *   php artisan db:seed --class="Database\Seeders\Academic\ManagementShortNotesSeeder"
 */
class ManagementShortNotesSeeder extends Seeder
{
    public function run(): void
    {
        $creator = User::first();
        if (! $creator) {
            $this->command->warn('No user found — nothing seeded. Create a user first.');
            return;
        }

        $department = Department::where('name', 'like', 'Management%')->orderBy('id')->first();
        if (! $department) {
            $this->command->warn("Management department not found — nothing seeded.");
            return;
        }

        $courseCodes = [
            'Introduction to Management' => 'MGMT1001',
            'Organizational Behaviour' => 'MGMT2002',
        ];

        $rows = [
            'Introduction to Management' => [
                [
                    'title' => 'Introduction to Management — Core Concepts (Short Notes)',
                    'description' => 'Short notes on the meaning of management and the twin pillars of efficiency vs. effectiveness for Introduction to Management.',
                    'type' => 'short_note',
                    'material_type' => 'pdf',
                    'content' => "Management is the art and science of coordinating an organization's resources (human workers, physical machinery, financial capital, and information) to achieve specific goals through other people.\nEfficiency = \"doing things right\" — use the least amount of money, time and raw materials without waste. It is about minimizing cost and waste.\nEffectiveness = \"doing the right things\" — choose the correct goals that actually satisfy market needs and fulfil the company's mission.\nExam trap: a super-efficient low-cost typewriter factory in the 21st century is highly efficient but completely ineffective — nobody wants typewriters anymore.\nManagement is a universal skill set built on four functions: Planning, Organizing, Leading, and Controlling (POLC).",
                    'is_active' => 1,
                    'is_recommended' => 1,
                    'rating' => 4.7,
                    'download_count' => 162,
                    'view_count' => 940,
                ],
                [
                    'title' => 'Classical Management Theories — Taylor and Fayol (Short Notes)',
                    'description' => 'Short notes comparing scientific vs. administrative management and the key Fayol principles tested in exams.',
                    'type' => 'short_note',
                    'material_type' => 'pdf',
                    'content' => "F.W. Taylor — Scientific Management (bottom-up): studied individual shop-floor workers using time-and-motion studies, scientific job design, and piece-rate pay incentives to maximise physical productivity.\nHenri Fayol — Administrative Management (top-down): management is a universal skill set (Planning, Organizing, Leading, Controlling) that applies to any business or government office.\nFayol's 14 Principles — high-yield distinctions:\nDivision of Work: break big jobs into smaller specialized tasks so workers become experts.\nUnity of Command: an employee receives orders from and reports to only one boss.\nUnity of Direction: activities sharing one objective are managed by one manager using one master plan.\nScalar Chain: the unbroken line of authority from top executive down to the lowest worker.\nOrder: material order (a place for everything) and social order (the right worker in the right job position).\nStability of Tenure of Personnel: job security and time to settle in; high turnover destroys organizational knowledge and wastes money.\nDo not confuse Unity of Command (about bosses) with Unity of Direction (about organizational plans).",
                    'is_active' => 1,
                    'is_recommended' => 1,
                    'rating' => 4.8,
                    'download_count' => 141,
                    'view_count' => 870,
                ],
                [
                    'title' => 'Managerial Roles and Skills — Mintzberg (Short Notes)',
                    'description' => 'Short notes on Mintzberg\'s 10 managerial roles and the skills required at each management level.',
                    'type' => 'short_note',
                    'material_type' => 'pdf',
                    'content' => "Mintzberg's 10 managerial roles fall into three buckets:\nInterpersonal roles (relating to people): Figurehead (ceremonial duties), Leader (hiring, training, motivating), Liaison (network of contacts outside the department).\nInformational roles (processing data): Monitor (scanning the environment), Disseminator (passing privileged information down), Spokesperson (speaking for the organization to outsiders).\nDecisional roles (making choices): Entrepreneur (new projects/innovations), Disturbance Handler (handling crises/strikes), Resource Allocator (money, equipment, staff time), Negotiator (bargaining with unions or vendors).\nSkills by management level:\nFirst-line (supervisory) managers need high Technical skills — deep hands-on knowledge of the operational work.\nMiddle managers rely on Human/Interpersonal skills — empathy, communication, conflict resolution, emotional intelligence.\nTop-level executives (CEO, Board) need high Conceptual skills — viewing the organization as a complex interdependent whole and planning years ahead.",
                    'is_active' => 1,
                    'is_recommended' => 1,
                    'rating' => 4.6,
                    'download_count' => 128,
                    'view_count' => 790,
                ],
            ],
            'Organizational Behaviour' => [
                [
                    'title' => 'Organizational Behaviour — Chapter 1: Foundations and Overview (Short Notes)',
                    'description' => 'Short notes on the definition of OB, the three levels of analysis, key variables, and contributing disciplines.',
                    'type' => 'short_note',
                    'material_type' => 'pdf',
                    'content' => "OB is the field of study that investigates how individuals, groups, and organizational structures influence behavior within workplace settings.\nUltimate objective: apply this knowledge to enhance organizational effectiveness, optimize performance, and improve employee satisfaction.\nManagerial relevance: while technical skills get you through the door, manager success relies heavily on interpersonal (people) skills — motivation, leadership, and communication.\nThree levels of analysis:\nIndividual level — personality traits, perception, and personal values.\nGroup level — team building, group dynamics, communication, power, and conflict resolution.\nOrganizational system level — structural design, organizational culture, and HR policies.\nDependent variables (key outcomes): Productivity, Absenteeism, Turnover, Organizational Citizenship Behavior (OCB), Job Satisfaction.\nIndependent variables (causes): individual factors, group factors, and organizational factors.\nComplement intuition with systematic study — draw conclusions from scientific evidence, not gut feeling.\nContributing disciplines: Psychology, Sociology & Social Psychology, Anthropology, Political Science.",
                    'is_active' => 1,
                    'is_recommended' => 1,
                    'rating' => 4.7,
                    'download_count' => 155,
                    'view_count' => 905,
                ],
                [
                    'title' => 'Organizational Behaviour — Chapter 2: Diversity in Organizations (Short Notes)',
                    'description' => 'Short notes on surface vs. deep-level diversity, workplace discrimination, biographical characteristics, and managing diversity.',
                    'type' => 'short_note',
                    'material_type' => 'pdf',
                    'content' => "Surface-level diversity: differences in easily perceived traits (age, race, gender, ethnicity, disability) that can activate initial stereotypes but do not reflect how people think or feel.\nDeep-level diversity: differences in values, personality, and work preferences that grow more important as people get to know one another — they drive long-term teamwork dynamics and cohesion.\nDiscrimination: unjustly treating people based on demographic or identity characteristics rather than performance or qualifications.\nFormal forms of discrimination: discriminatory policies/practices, sexual harassment, intimidation, mockery and insults, and systematic exclusion.\nBiographical characteristics researched by OB:\nAge — performance does not inherently decline with age; older workers bring experience, judgment, loyalty, and work ethic.\nGender — no significant differences in problem-solving, analytical skills, competitive drive, or learning capability.\nRace/ethnicity — people may favor their own group in evaluations; use objective criteria to counter bias.\nDisability — reasonable accommodations (telecommuting, restructured jobs, accessible equipment) unlock hidden productivity.\nDiversity management: systematic programs that make everyone more aware of, sensitive to, and appreciative of the needs and differences of others.\nPillars of diversity management: diverse recruitment (blind resume review), diversity training, and an inclusive culture with psychological safety.",
                    'is_active' => 1,
                    'is_recommended' => 1,
                    'rating' => 4.6,
                    'download_count' => 133,
                    'view_count' => 830,
                ],
                [
                    'title' => 'Organizational Behaviour — Chapter 3: Group Behavior and Teams (Short Notes)',
                    'description' => 'Short notes on groups vs. teams, group types, development stages, obstacles (social loafing, groupthink), and group dynamics.',
                    'type' => 'short_note',
                    'material_type' => 'pdf',
                    'content' => "Group: two or more individuals who interact, are interdependent, and come together to achieve a particular objective.\nTeam: a group whose members work together interdependently toward a common goal and share responsibility for results.\nAll teams are groups, but not every group functions as a team.\nFormal groups: deliberately created by the organization (command groups, task groups, project teams). Informal groups: develop naturally through friendship, common interests, or shared needs (friendship and interest groups).\nWhy people join groups: security, status, self-esteem, affiliation, power, goal achievement, information, and social identity.\nStages of group development: Forming → Storming → Norming → Performing → Adjourning.\nObstacles to productivity: poor communication, unmanaged conflict, unclear goals/roles, lack of trust, poor leadership, social loafing, and groupthink.\nSocial loafing: the tendency to exert less effort when working collectively than when working alone.\nGroupthink: the tendency to prioritize agreement and conformity over critical evaluation of alternatives.\nGroup dynamics: Roles (expected behaviors), Norms (shared standards), Status (relative social rank), Cohesiveness (commitment of members to the group).\nHigh cohesiveness + productive norms = high performance; high cohesiveness + unproductive norms = low performance.\nImproving productivity: clear goals, role clarity, communication, trust, participation, constructive conflict management, appropriate leadership, and accountability.",
                    'is_active' => 1,
                    'is_recommended' => 1,
                    'rating' => 4.8,
                    'download_count' => 149,
                    'view_count' => 880,
                ],
            ],
        ];

        $seeded = 0;
        foreach ($rows as $courseName => $materials) {
            $course = Course::where('name', $courseName)->first();
            if (! $course) {
                // Create the course (and link it to the department) so the
                // seeder stays standalone, mirroring the course seeders.
                $course = Course::firstOrCreate(
                    ['name' => $courseName],
                    ['code' => $courseCodes[$courseName] ?? null, 'credit_hours' => 3, 'is_active' => true]
                );
                DB::table('course_department')->updateOrInsert(
                    ['course_id' => $course->id, 'department_id' => $department->id],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }

            foreach ($materials as $material) {
                $exists = StudyMaterial::where('title', $material['title'])->exists();
                if ($exists) {
                    $this->command->warn("Skipping existing material: {$material['title']}");
                    continue;
                }

                StudyMaterial::create(array_merge($material, [
                    // The v1 list endpoint intentionally strips `content`, so the
                    // bullet points must also live in `description` for the card UI.
                    'description' => $material['content'],
                    'level' => 'department',
                    'status' => 'published',
                    'file_path' => 'study-materials/' . strtolower(str_replace(' ', '-', preg_replace('/[^A-Za-z0-9 ]/', '', $material['title']))) . '.pdf',
                    'original_filename' => $material['title'] . '.pdf',
                    'file_extension' => 'pdf',
                    'file_size' => 1048576,
                    'department_id' => $department->id,
                    'course_id' => $course->id,
                    'audience' => $material['audience'] ?? 'public',
                    'created_by' => $creator->id,
                ]));
                $seeded++;
            }
        }

        $this->command->info("Seeded {$seeded} Management short note(s).");
    }
}
