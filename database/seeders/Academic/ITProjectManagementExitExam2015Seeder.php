<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ITProjectManagementExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding IT Project Management MCQ Worksheet for Exit Exam 2015...');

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

        // 2. Resolve or create Information Technology Department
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
            ['exam_title' => 'IT Project Management MCQ Worksheet for Exit Exam 2015'],
            [
                'description' => 'IT Project Management MCQ Worksheet for Exit Exam 2015 with 50 questions covering project planning, lifecycle, risk management, cost control, EVM, quality management, scope verification, CPM, and team development.',
                'academic_year' => '2015 E.C.',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 90,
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

        // 6. Questions definition (50 Questions)
        $questions = [
            [
                'part' => 'Project Planning & Scope',
                'text' => 'What is the first step in project planning?',
                'options' => [
                    'Determine the budget',
                    'Determine project constraints',
                    'Inspect the deliverables',
                    'Establish the objectives and scope',
                ],
                'answer' => 3,
                'explanation' => 'Establishing objectives and scope is the first step in project planning.',
            ],
            [
                'part' => 'Project Lifecycle',
                'text' => 'Which from the following represents the correct project cycle?',
                'options' => [
                    'Planning → Initiating → Executing → Closing',
                    'Planning → Executing → Initiating → Closing',
                    'Initiating → Planning → Executing → Closing',
                    'Initiating → Executing → Planning → Closing',
                ],
                'answer' => 2,
                'explanation' => 'Correct project cycle: Initiating → Planning → Executing → Closing.',
            ],
            [
                'part' => 'Risk Management',
                'text' => 'Following is (are) the component(s) of risk management',
                'options' => [
                    'Risk Assessment',
                    'Risk Control',
                    'Risk Ranking',
                    'All of the above',
                ],
                'answer' => 3,
                'explanation' => 'Risk management includes risk assessment, risk control, and risk ranking.',
            ],
            [
                'part' => 'Project Change Control',
                'text' => 'Controlling the changes in the project may affect',
                'options' => [
                    'The progress of the project',
                    'Stage cost',
                    'Project scope',
                    'All of the above',
                ],
                'answer' => 3,
                'explanation' => 'Change control can affect progress, cost, and scope.',
            ],
            [
                'part' => 'Resource Management',
                'text' => 'Resources refers to',
                'options' => [
                    'Manpower',
                    'Machinery',
                    'Materials',
                    'All of the above',
                ],
                'answer' => 3,
                'explanation' => 'Resources include manpower, machinery, and materials.',
            ],
            [
                'part' => 'Cost Management',
                'text' => 'Which one of the following project cost management processes incorrectly match?',
                'options' => [
                    'Resource planning: determining what resources and quantities of them should be used.',
                    'Cost estimating: developing an estimate of the costs and resources needed to complete a project.',
                    'Cost Control: allocating the overall cost estimate to individual work items to establish a baseline for measuring performance.',
                    'All are incorrect match.',
                ],
                'answer' => 2,
                'explanation' => 'Cost Control is monitoring cost performance, not allocating costs. That\'s Cost Budgeting.',
            ],
            [
                'part' => 'Earned Value Management',
                'text' => '______ is a project performance measurement technique that integrates scope, time, and cost data?',
                'options' => [
                    'Earned-value management',
                    'Project management',
                    'Cost variance',
                    'Schedule variance',
                ],
                'answer' => 0,
                'explanation' => 'Earned Value Management integrates scope, time, and cost data.',
            ],
            [
                'part' => 'Quality Management',
                'text' => 'Which one of the following modern quality managements?',
                'options' => [
                    'requires customer',
                    'prefers prevention to inspection',
                    'recognizes management responsibility for quality',
                    'All of the above',
                ],
                'answer' => 3,
                'explanation' => 'All are characteristics of modern quality management.',
            ],
            [
                'part' => 'Risk Management',
                'text' => '______ reducing the impact of a risk event by reducing the probability of its occurrence.',
                'options' => [
                    'Risk Mitigation',
                    'Risk Avoidance',
                    'Risk Transfer',
                    'Risk Acceptance',
                ],
                'answer' => 0,
                'explanation' => 'Risk mitigation reduces the probability or impact of a risk.',
            ],
            [
                'part' => 'Project Lifecycle',
                'text' => 'Which one of the following is not the Causes of Project Management Failure?',
                'options' => [
                    'Lack of qualified resources',
                    'Adequate planning, assumptions, risks, or resources',
                    'Bad Communications',
                    'Use of new or unproven technologies/methods',
                    'None',
                ],
                'answer' => 1,
                'explanation' => '"Adequate planning" is not a cause of failure; inadequate planning is.',
            ],
            [
                'part' => 'Project Planning & Scope',
                'text' => 'Which one of the following is mismatching project scope management processes?',
                'options' => [
                    'Initiation—authorizing the project or phase.',
                    'Scope Planning—developing a written scope statement.',
                    'Scope Definition—subdividing the major project deliverables.',
                    'Scope Verification—controlling changes to project scope.',
                    'None',
                ],
                'answer' => 3,
                'explanation' => 'Scope Verification is formalizing acceptance, not controlling changes. That\'s Scope Change Control.',
            ],
            [
                'part' => 'Risk Management',
                'text' => 'Which one of the following is mismatching about project risk management processes?',
                'options' => [
                    'Risk identification: determining which risks are likely to affect a project.',
                    'Qualitative risk analysis: characterizing and analyzing risks.',
                    'Quantitative risk analysis: measuring the probability and consequences of risks.',
                    'Risk response planning: taking steps to enhance opportunities and reduce threats.',
                    'None',
                ],
                'answer' => 4,
                'explanation' => 'All descriptions are correctly matched.',
            ],
            [
                'part' => 'Quality Management',
                'text' => 'Which one of the following is not the tool and techniques of quality control?',
                'options' => [
                    'Pareto analysis',
                    'Quality control charts',
                    'Testing',
                    'Stakeholder Analysis',
                ],
                'answer' => 3,
                'explanation' => 'Stakeholder Analysis is not a quality control tool.',
            ],
            [
                'part' => 'Project Planning & Scope',
                'text' => '______ defines the coverage area of a project and what part of the business is to be studied?',
                'options' => [
                    'Statement of the problem',
                    'System boundary',
                    'Scope',
                    'Project objectives',
                    'B and C',
                ],
                'answer' => 4,
                'explanation' => 'System boundary and scope define the coverage area.',
            ],
            [
                'part' => 'Project Planning & Scope',
                'text' => '______ defines strategies or implementation steps to attain the identified goals.',
                'options' => [
                    'Problem statement',
                    'Objectives',
                    'Technical approach',
                    'Project teams',
                ],
                'answer' => 2,
                'explanation' => 'Technical approach defines strategies/implementation steps.',
            ],
            [
                'part' => 'Project Lifecycle',
                'text' => 'Which one of the following is not IT project?',
                'options' => [
                    'Designing a new transportation vehicle.',
                    'A new reservation system developed for airlines',
                    'Enhance existing systems to perform many business functions',
                    'All of the above.',
                ],
                'answer' => 0,
                'explanation' => 'Designing a transportation vehicle is an engineering project, not IT.',
            ],
            [
                'part' => 'Project Lifecycle',
                'text' => 'Which one of the following may not cause of project failure?',
                'options' => [
                    'Bad Communications',
                    'Scope creep',
                    'Lack of qualified resources',
                    'adequate planning',
                ],
                'answer' => 3,
                'explanation' => 'Adequate planning prevents failure; it\'s not a cause.',
            ],
            [
                'part' => 'Project Lifecycle',
                'text' => 'Which one of the following is advantage of using formal project management principles?',
                'options' => [
                    'Low cost',
                    'Shorter development time.',
                    'Better internal coordination',
                    'All of the above',
                ],
                'answer' => 3,
                'explanation' => 'All are advantages of formal project management.',
            ],
            [
                'part' => 'Project Lifecycle',
                'text' => '______ is the application of knowledge, skills, tools, and techniques to project activities to meet project requirements?',
                'options' => [
                    'Project Management',
                    'System Analysis',
                    'Quality Control',
                    'Risk Planning',
                ],
                'answer' => 0,
                'explanation' => 'Project management is the application of knowledge, skills, tools, and techniques.',
            ],
            [
                'part' => 'Project Planning & Scope',
                'text' => 'Which one of the following is incorrect about project plan attributes?',
                'options' => [
                    'Plans should foremost guide project execution',
                    'Plans should be updated as changes occur',
                    'Plans should be static',
                    'Project plan should be unique',
                ],
                'answer' => 2,
                'explanation' => 'Plans should NOT be static; they should be dynamic and updated.',
            ],
            [
                'part' => 'Project Planning & Scope',
                'text' => '______ includes the processes involved in defining and controlling what is or is not included in the project.',
                'options' => [
                    'Project Schedule management plan.',
                    'Project quality management plan',
                    'Project cost management plan',
                    'Project scope management plan',
                ],
                'answer' => 3,
                'explanation' => 'Project scope management defines and controls what is included.',
            ],
            [
                'part' => 'Project Planning & Scope',
                'text' => 'One of the following may not include in scope planning and scope statement',
                'options' => [
                    'A project justification.',
                    'A brief description of the project\'s products.',
                    'A summary of all project deliverables.',
                    'A statement of what determines project failure',
                ],
                'answer' => 3,
                'explanation' => 'A statement of project failure is not part of scope planning.',
            ],
            [
                'part' => 'Stakeholder Management',
                'text' => '______ are the people involved in or affected by project activities.',
                'options' => [
                    'Project Management',
                    'Stakeholders',
                    'Project teams',
                    'System boundary',
                ],
                'answer' => 1,
                'explanation' => 'Stakeholders are people involved in or affected by project activities.',
            ],
            [
                'part' => 'Project Integration Management',
                'text' => '______ includes the processes required to ensure that the various elements of the project are properly coordinated.',
                'options' => [
                    'Project Plan Development',
                    'Project Integration Management',
                    'Project Scope Management',
                    'Project Coordination',
                ],
                'answer' => 1,
                'explanation' => 'Project Integration Management ensures proper coordination.',
            ],
            [
                'part' => 'Schedule Management',
                'text' => '______ involves identifying and documenting interactivity logical relationships or reviewing activities and determining dependencies.',
                'options' => [
                    'Activity sequencing',
                    'Activity Definition',
                    'Project schedules',
                    'Activity Duration Estimating',
                ],
                'answer' => 0,
                'explanation' => 'Activity sequencing identifies dependencies among activities.',
            ],
            [
                'part' => 'Schedule Management',
                'text' => '______ is a project network analysis technique used to predict total project duration.',
                'options' => [
                    'Gantt chart',
                    'Slack or Free Time or Float',
                    'Critical Path Method (CPM)',
                    'PERT analysis',
                ],
                'answer' => 2,
                'explanation' => 'CPM predicts total project duration.',
            ],
            [
                'part' => 'Schedule Management',
                'text' => 'Which one of the following is true about Schedule Control',
                'options' => [
                    'Perform reality checks on schedules',
                    'Don\'t Allow for contingencies',
                    'Don\'t plan for everyone to work at 100% capacity all the time',
                    'Hold progress meetings with stakeholders and be clear and honest in communicating schedule issues.',
                ],
                'answer' => 3,
                'explanation' => 'Holding progress meetings and honest communication is a schedule control practice.',
            ],
            [
                'part' => 'Cost Management',
                'text' => 'Which one of the following is miss matching about Project Cost Management Processes',
                'options' => [
                    'Cost estimating: determining what resources and quantities should be used.',
                    'Resource planning: developing an estimate of the costs and resources needed.',
                ],
                'answer' => 1,
                'explanation' => 'Resource planning determines what resources to use; Cost estimating develops cost estimates. They are swapped.',
            ],
            [
                'part' => 'Cost Management',
                'text' => 'Project cost control includes',
                'options' => [
                    'monitoring cost performance',
                    'ensuring that only appropriate project changes are included in a revised cost baseline',
                    'informing project stakeholders of authorized changes',
                    'All',
                ],
                'answer' => 3,
                'explanation' => 'All are included in project cost control.',
            ],
            [
                'part' => 'Quality Management',
                'text' => '______ includes all the activities related to satisfying the relevant quality standards for a project.',
                'options' => [
                    'Quality planning',
                    'Quality assurance',
                    'Quality control',
                    'Testing',
                ],
                'answer' => 1,
                'explanation' => 'Quality assurance includes activities to satisfy quality standards.',
            ],
            [
                'part' => 'Quality Management',
                'text' => 'Which one of the following is not Cost of Quality category codes',
                'options' => [
                    'Prevention Costs',
                    'Appraisal Costs',
                    'Internal And External Error Costs',
                    'Measurement and test equipment costs',
                    'none',
                ],
                'answer' => 3,
                'explanation' => 'Measurement and test equipment costs is not a Cost of Quality category.',
            ],
            [
                'part' => 'Resource Management',
                'text' => 'Outputs and processes include',
                'options' => [
                    'project organizational charts',
                    'work definition and assignment process',
                    'responsibility assignment matrixes',
                    'All of the above',
                ],
                'answer' => 3,
                'explanation' => 'All are outputs and processes in project management.',
            ],
            [
                'part' => 'Human Resource & Leadership',
                'text' => 'Which one of the following is not an identified influence bases that are available to project managers',
                'options' => [
                    'Authority and Friendship',
                    'Budget and Promotion',
                    'Motivation and effectiveness',
                    'Money and Penalty',
                    'Work challenge and Expertise',
                ],
                'answer' => 2,
                'explanation' => 'Motivation and effectiveness are not influence bases.',
            ],
            [
                'part' => 'Human Resource & Leadership',
                'text' => '______ includes both enhancing the ability of stakeholders to contribute as individuals as well as enhancing the ability of the team to function as a team.',
                'options' => [
                    'Resource Loading and Leveling',
                    'Team development',
                    'Staff Acquisition',
                    'Organizational Planning',
                ],
                'answer' => 1,
                'explanation' => 'Team development enhances individual and team abilities.',
            ],
            [
                'part' => 'Human Resource & Leadership',
                'text' => '______ involves getting the needed human resources assigned to and working on the project.',
                'options' => [
                    'Organizational Planning',
                    'Staff acquisition',
                    'Resource Loading and Leveling',
                    'Team development',
                ],
                'answer' => 1,
                'explanation' => 'Staff acquisition gets human resources assigned to the project.',
            ],
            [
                'part' => 'Project Communication & Closing',
                'text' => '______ is concerned with generating, gathering, and disseminating information to formalize phase or project completion.',
                'options' => [
                    'project archives',
                    'formal acceptance',
                    'lessons learned',
                    'Software',
                ],
                'answer' => 1,
                'explanation' => 'Formal acceptance formalizes project completion.',
            ],
            [
                'part' => 'Project Communication & Closing',
                'text' => '______ involves collecting and disseminating performance information to provide stakeholders with information about how resources are being used.',
                'options' => [
                    'Status reports',
                    'Performance reporting',
                    'Progress reports',
                    'Project forecasting',
                ],
                'answer' => 1,
                'explanation' => 'Performance reporting collects and disseminates performance information.',
            ],
            [
                'part' => 'Project Communication & Closing',
                'text' => 'Which one of the following is the Importance of Good Communications',
                'options' => [
                    'The greatest threat to many projects is a failure to communicate',
                    'Research shows that SW professionals must be able to communicate effectively',
                    'Strong verbal skill is a key factor in career advancement',
                    'All',
                ],
                'answer' => 3,
                'explanation' => 'All are important aspects of good communication.',
            ],
            [
                'part' => 'Risk Management',
                'text' => 'Which one of the following is False about risk management and process',
                'options' => [
                    'The goal of project risk management is to minimize potential risks while maximizing potential opportunities',
                    'Risk management planning: deciding how to approach and plan the risk management activities',
                    'Risk identification: determining which risks are likely to affect a project',
                    'Many projects not include contingency plans, fallback plans, and contingency reserves.',
                ],
                'answer' => 3,
                'explanation' => 'Most projects DO include contingency plans, fallback plans, and reserves.',
            ],
            [
                'part' => 'Risk Management',
                'text' => 'Which one of the following is False',
                'options' => [
                    'A decision tree is a diagramming method used to help you select the best course of action.',
                    'Expected Monetary Value (EMV) is a type of decision tree.',
                ],
                'answer' => 1,
                'explanation' => 'EMV is a calculation used in decision trees, not a type of decision tree.',
            ],
            [
                'part' => 'Procurement Management',
                'text' => 'Which one of the following is true',
                'options' => [
                    'Project Procurement Management includes the processes required to acquire goods and services.',
                    'Procurement Planning is determining what to procure, when, and how.',
                    'Expert technical judgment will often be required to assess the inputs',
                    'All of the above',
                ],
                'answer' => 3,
                'explanation' => 'All are true about procurement management.',
            ],
            [
                'part' => 'Project Lifecycle',
                'text' => 'Which of the following is not project management goal?',
                'options' => [
                    'Keeping overall costs within budget',
                    'Delivering the software to the customer at the agreed time',
                    'Maintaining a happy and well-functioning development team',
                    'Avoiding customer complaints',
                ],
                'answer' => 3,
                'explanation' => 'Avoiding customer complaints is a result, not a project management goal.',
            ],
            [
                'part' => 'Risk Management',
                'text' => 'Which of the following is not considered as a risk in project management?',
                'options' => [
                    'Specification delays',
                    'Product competition',
                    'Testing',
                    'Staff turnover',
                ],
                'answer' => 2,
                'explanation' => 'Testing is a project activity, not a risk.',
            ],
            [
                'part' => 'Quality Management',
                'text' => 'Quality planning is the process of developing a quality plan for',
                'options' => [
                    'team',
                    'project',
                    'customers',
                    'project manager',
                ],
                'answer' => 1,
                'explanation' => 'Quality planning develops a quality plan for the project.',
            ],
            [
                'part' => 'Project Lifecycle',
                'text' => 'The project life cycle consists of',
                'options' => [
                    'Understanding the scope of the project',
                    'Objectives of the project',
                    'Both A and B',
                    'All of the above',
                ],
                'answer' => 2,
                'explanation' => 'The project life cycle consists of understanding scope and objectives.',
            ],
            [
                'part' => 'Project Lifecycle',
                'text' => 'Project performance consists of',
                'options' => [
                    'Time',
                    'Cost',
                    'Quality',
                    'All of the above',
                ],
                'answer' => 3,
                'explanation' => 'Project performance includes time, cost, and quality.',
            ],
            [
                'part' => 'Project Planning & Scope',
                'text' => 'The scope of the work is defined in which phase of the project management?',
                'options' => [
                    'Initiating',
                    'Planning',
                    'Executing',
                    'Closing',
                ],
                'answer' => 1,
                'explanation' => 'Scope is defined during the planning phase.',
            ],
            [
                'part' => 'Cost Management',
                'text' => 'During project estimation, project manager estimates following',
                'options' => [
                    'Project duration',
                    'Project effort',
                    'Project cost',
                    'All of the above',
                ],
                'answer' => 3,
                'explanation' => 'Project managers estimate duration, effort, and cost.',
            ],
            [
                'part' => 'Risk Management',
                'text' => 'A 60.0% risk is considered as',
                'options' => [
                    'High',
                    'Low',
                    'Very Low',
                    'Moderate',
                ],
                'answer' => 0,
                'explanation' => '60% risk is considered high.',
            ],
            [
                'part' => 'Quality Management',
                'text' => 'When does the testing process stops?',
                'options' => [
                    'When resources (time and budget) are over',
                    'When some coverage is reached',
                    'When quality criterion is reached',
                    'Testing never ends',
                ],
                'answer' => 2,
                'explanation' => 'Testing stops when quality criterion is reached.',
            ],
        ];

        $labels = ['A', 'B', 'C', 'D', 'E', 'F'];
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for IT Project Management Exit Exam 2015 (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

