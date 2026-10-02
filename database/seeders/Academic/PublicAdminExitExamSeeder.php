<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublicAdminExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10031;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (!$categoryId) {
            $this->command->error('exit-exam category not found!');
            return;
        }

        // Create department if missing
        $deptId = DB::table('departments')->where('topic_name', 'Public Administration')->value('id');
        if (!$deptId) {
            $deptId = DB::table('departments')->insertGetId([
                'id' => 140,
                'name' => 'Public Administration',
                'abbreviation' => 'PAD',
                'college_id' => 5,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ]);
            $this->command->info("Created department: Public Administration (id: {$deptId}).");
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 235, 'code' => 'PAD-501', 'name' => 'Public Admin Exit Exam Preparation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 235, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Public Admin Exit Exam Preparation (PAD-501).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Public Administration National Exit Examination',
            'description' => 'Comprehensive 100-item MCQ exit examination for Bachelor of Arts in Public Administration and Development Management.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 235,
            'total_time' => 180,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Cleanup
        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('question_options')->whereIn('question_id', $questionIds)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            // THEME 1 — FUNDAMENTALS OF PUBLIC ADMINISTRATION AND DEVELOPMENT MANAGEMENT (Q1–Q30)
            [
                'question_text' => 'Which statement best describes public administration?',
                'answer' => 'B. The implementation and management of public policies and government activities',
                'explanation' => 'Public administration concerns the organization, management, and implementation of government policies, programs, and public services.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The management of private businesses for profit', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The implementation and management of public policies and government activities', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The study of international trade only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The management of household resources', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Who is most strongly associated with the early argument for studying public administration as a distinct field?',
                'answer' => 'A. Woodrow Wilson',
                'explanation' => 'Woodrow Wilson\'s 1887 essay, The Study of Administration, is widely regarded as an important foundation of modern public administration.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Woodrow Wilson', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Karl Marx', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Adam Smith', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Frederick Taylor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The politics-administration dichotomy traditionally argues that:',
                'answer' => 'A. Politics and administration should be conceptually distinguished',
                'explanation' => 'The classical politics-administration distinction sought to separate political decision-making from administrative execution.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Politics and administration should be conceptually distinguished', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Politicians should perform all administrative functions', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administrators should eliminate political institutions', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Public organizations should operate without laws', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which characteristic is most closely associated with Weberian bureaucracy?',
                'answer' => 'B. Rule-based authority and formal hierarchy',
                'explanation' => 'Weber\'s ideal bureaucracy emphasizes formal rules, hierarchy, specialization, impersonality, and authority based on office.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Personal favoritism', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Rule-based authority and formal hierarchy', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Complete absence of hierarchy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Informal decision-making', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A government office introduces standardized procedures to ensure that similar cases receive similar treatment. This reflects which bureaucratic principle?',
                'answer' => 'B. Impersonality and formal rules',
                'explanation' => 'Standardized rules and impartial treatment are central features of bureaucratic administration.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Personalization', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Impersonality and formal rules', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Political patronage', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Organizational informality', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'New Public Management is primarily associated with:',
                'answer' => 'A. Greater emphasis on performance, efficiency, results, and managerial techniques',
                'explanation' => 'New Public Management emphasizes results, performance, managerial flexibility, efficiency, accountability, and market-oriented mechanisms.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Greater emphasis on performance, efficiency, results, and managerial techniques', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Eliminating performance measurement', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Expanding administrative secrecy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Rejecting all private-sector management ideas', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A public agency measures its performance using service-quality indicators and citizen satisfaction. This is most consistent with:',
                'answer' => 'A. Results-oriented management',
                'explanation' => 'Measuring outcomes, performance, and citizen satisfaction reflects a results-oriented approach to public management.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Results-oriented management', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Traditional patronage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administrative secrecy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Political neutrality only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle of good governance requires government decisions and actions to be open and accessible to citizens?',
                'answer' => 'A. Transparency',
                'explanation' => 'Transparency promotes openness and enables citizens and oversight institutions to understand government decisions and activities.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Transparency', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Centralization', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Secrecy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Patronage', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Development management primarily focuses on:',
                'answer' => 'A. Managing processes and institutions to achieve development objectives',
                'explanation' => 'Development management involves planning, implementing, coordinating, and evaluating interventions designed to achieve social and economic development objectives.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Managing processes and institutions to achieve development objectives', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Managing only private corporations', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Eliminating public participation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Conducting military operations', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which indicator is more closely associated with human development than with economic growth alone?',
                'answer' => 'B. Literacy and life expectancy',
                'explanation' => 'Human development considers broader dimensions such as health, education, and living standards rather than economic output alone.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'GDP only', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Literacy and life expectancy', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Export volume only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Government tax revenue only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A development program is designed after extensive consultation with local communities. Which development principle is being emphasized?',
                'answer' => 'A. Participation',
                'explanation' => 'Participatory development involves stakeholders in identifying problems, designing interventions, implementing activities, and/or evaluating results.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Participation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Administrative secrecy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Centralized control', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Exclusion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Sustainable development requires:',
                'answer' => 'A. Meeting present needs while maintaining the ability of future generations to meet their needs',
                'explanation' => 'Sustainability integrates economic, social, and environmental considerations over the long term.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Meeting present needs while maintaining the ability of future generations to meet their needs', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Maximizing short-term consumption regardless of future consequences', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ignoring environmental considerations', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eliminating economic development', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A development project builds roads but produces little improvement because communities were not consulted and local maintenance capacity is weak. The major lesson is that:',
                'answer' => 'B. Institutional and community capacity can affect development outcomes',
                'explanation' => 'Development outcomes depend not only on physical investments but also on institutions, ownership, participation, capacity, and sustainability mechanisms.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Infrastructure alone always guarantees development', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Institutional and community capacity can affect development outcomes', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Participation reduces sustainability', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Evaluation is unnecessary', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which approach views development primarily as improvement in people\'s capabilities and opportunities?',
                'answer' => 'A. Human development approach',
                'explanation' => 'The human development perspective emphasizes expanding people\'s capabilities, opportunities, and well-being.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Human development approach', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Purely military approach', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administrative control approach', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Patronage approach', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A development policy achieves economic growth but significantly increases inequality. Which conclusion is most appropriate?',
                'answer' => 'B. Development should be evaluated using multiple dimensions, including distributional outcomes',
                'explanation' => 'Development is multidimensional. Economic growth may occur without equivalent improvements in equity, human capabilities, or social well-being.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Growth automatically means all development objectives were achieved', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Development should be evaluated using multiple dimensions, including distributional outcomes', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Inequality is irrelevant', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Economic growth should never be measured', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The first major step in project planning is generally:',
                'answer' => 'A. Defining the project and its objectives',
                'explanation' => 'Project planning begins with identifying the problem, objectives, scope, stakeholders, and expected results.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Defining the project and its objectives', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Closing the project', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Auditing the final expenditure', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Recruiting permanent staff', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A project manager uses a Work Breakdown Structure primarily to:',
                'answer' => 'A. Divide project work into manageable components',
                'explanation' => 'A WBS decomposes project scope into smaller deliverables and work packages that can be planned and managed.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Divide project work into manageable components', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Calculate national GDP', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Recruit civil servants', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Establish political parties', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A project has a fixed deadline and several activities must occur sequentially. Which tool is particularly useful for identifying activities that determine the project duration?',
                'answer' => 'A. Critical Path Method',
                'explanation' => 'Critical Path Method identifies the sequence of activities that determines the minimum project completion time.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Critical Path Method', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'SWOT analysis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Balance sheet', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Population census', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A project manager discovers that a key activity is delayed and that the delay will postpone the entire project. This activity is likely:',
                'answer' => 'A. On the critical path',
                'explanation' => 'Activities on the critical path have little or no schedule flexibility and can directly affect project completion.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'On the critical path', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Completely unrelated to project completion', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A stakeholder', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A budget category', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A project stakeholder is a person or organization that:',
                'answer' => 'A. Can affect or be affected by the project',
                'explanation' => 'Stakeholders include individuals, groups, institutions, beneficiaries, funders, and others who can influence or be affected by a project.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Can affect or be affected by the project', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Must always finance the project', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Must be a government employee', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Has no relationship with the project', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Monitoring primarily focuses on:',
                'answer' => 'A. Tracking implementation progress against plans and indicators',
                'explanation' => 'Monitoring is continuous or periodic tracking of implementation, resources, activities, outputs, and indicators.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tracking implementation progress against plans and indicators', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Waiting until the project ends before collecting information', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Replacing all project objectives', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eliminating documentation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Evaluation differs from routine monitoring because evaluation primarily asks:',
                'answer' => 'A. What was achieved, why, and what can be learned from the intervention?',
                'explanation' => 'Evaluation assesses relevance, effectiveness, efficiency, impact, sustainability, and other dimensions depending on the evaluation design.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'What was achieved, why, and what can be learned from the intervention?', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'How many employees attended today\'s meeting?', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Whether documents were printed', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Whether the office opened on time', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A public budget is best understood as:',
                'answer' => 'A. A financial plan for government revenues and expenditures over a specified period',
                'explanation' => 'A government budget estimates revenues and authorizes planned expenditures for a defined fiscal period.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A financial plan for government revenues and expenditures over a specified period', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'A private company\'s marketing plan', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A list of government employees', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A political campaign document', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle requires public expenditure to be authorized through the appropriate legal and institutional process?',
                'answer' => 'A. Budgetary accountability',
                'explanation' => 'Public funds must be managed according to legal authorization, approved budgets, financial controls, and accountability requirements.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Budgetary accountability', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Informality', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Personal discretion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Secrecy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A ministry receives a budget but spends substantially more than the approved allocation without authorization. This primarily represents a problem of:',
                'answer' => 'A. Budgetary control',
                'explanation' => 'Budgetary control ensures expenditures remain within authorized limits and comply with financial rules.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Budgetary control', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Organizational culture', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Citizen participation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Strategic vision', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which budget classification organizes expenditures according to the functions or purposes for which government spends?',
                'answer' => 'A. Functional classification',
                'explanation' => 'Functional classification groups expenditures according to purposes such as health, education, defense, and infrastructure.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Functional classification', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Personal classification', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Geographic classification only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Political classification', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A budget deficit occurs when:',
                'answer' => 'A. Planned or actual expenditures exceed revenues over the relevant period',
                'explanation' => 'A deficit exists when government expenditure exceeds government revenue for the period under consideration.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Planned or actual expenditures exceed revenues over the relevant period', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Revenues exceed expenditures', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'No government expenditure occurs', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Taxes are eliminated', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A public financial manager compares actual expenditure with the approved budget and investigates significant differences. This is an example of:',
                'answer' => 'A. Budget variance analysis',
                'explanation' => 'Variance analysis compares planned and actual financial performance and helps identify causes of deviations.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Budget variance analysis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Stakeholder mapping', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Policy formulation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Job evaluation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle of public finance is most closely associated with ensuring that public resources are used economically, efficiently, and effectively?',
                'answer' => 'A. Value for money',
                'explanation' => 'Value for money seeks appropriate relationships between resources used and the economy, efficiency, and effectiveness of public spending.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Value for money', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Patronage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Secrecy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Political favoritism', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A government program receives adequate funding but produces very little improvement in outcomes. The most appropriate financial-management concern is:',
                'answer' => 'A. Whether resources are producing intended results',
                'explanation' => 'Public financial management is not only about spending within budget; it also concerns whether resources are used efficiently and effectively.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Whether resources are producing intended results', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Whether the government has a logo', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Whether employees have uniforms', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Whether the budget document is long', 'is_correct' => 0],
                ]
            ],

            // THEME 2 — ADMINISTRATIVE POLICY FORMULATION AND LEGAL FRAMEWORK (Q31–Q50)
            [
                'question_text' => 'A public policy is best described as:',
                'answer' => 'A. A deliberate course of action or inaction adopted by public authorities to address public problems',
                'explanation' => 'Public policy consists of authoritative decisions, actions, or deliberate inaction by public institutions to address public issues.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A deliberate course of action or inaction adopted by public authorities to address public problems', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'A private company\'s internal memo', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A personal opinion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A social-media comment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The first stage in many models of the policy process is:',
                'answer' => 'A. Problem identification or agenda setting',
                'explanation' => 'Policy processes commonly begin when a condition becomes recognized as a public problem and receives attention on the policy agenda.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Problem identification or agenda setting', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Policy termination only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Budget auditing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Employee promotion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A policymaker compares several alternatives according to costs, benefits, feasibility, and expected outcomes. This is:',
                'answer' => 'A. Policy analysis',
                'explanation' => 'Policy analysis systematically examines policy alternatives and their likely consequences.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Policy analysis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Policy implementation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administrative punishment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Personnel appraisal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which policy instrument directly regulates behavior by establishing legally enforceable requirements?',
                'answer' => 'A. Regulation',
                'explanation' => 'Regulations use legally enforceable rules to influence or control behavior.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Regulation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Public information campaign only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Voluntary discussion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Informal advice only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A policy is well designed but fails because implementing agencies lack resources and coordination. This illustrates the importance of:',
                'answer' => 'A. Implementation capacity',
                'explanation' => 'Effective implementation requires adequate institutional capacity, resources, coordination, leadership, and administrative arrangements.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Implementation capacity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Policy symbolism only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Agenda setting only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Political rhetoric', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A policy evaluation determines that a program reached its intended beneficiaries but achieved little improvement in the targeted outcome. The strongest conclusion is:',
                'answer' => 'A. Implementation occurred, but effectiveness may be limited',
                'explanation' => 'Reaching beneficiaries does not necessarily mean the intervention achieved its intended outcomes. Effectiveness requires assessing actual results.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Implementation occurred, but effectiveness may be limited', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The policy was automatically successful', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Monitoring was unnecessary', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The policy must always be terminated immediately', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Evidence-based policymaking emphasizes:',
                'answer' => 'A. Using credible evidence together with relevant values, institutions, and practical considerations',
                'explanation' => 'Evidence-based policymaking uses research and data to improve decisions while recognizing institutional, political, ethical, and practical considerations.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Using credible evidence together with relevant values, institutions, and practical considerations', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Making decisions entirely from rumors', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ignoring research', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Using political slogans as the only evidence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When different policy alternatives benefit different groups, a policymaker should primarily:',
                'answer' => 'A. Analyze distributional consequences and relevant stakeholder interests',
                'explanation' => 'Policy analysis should consider who gains, who loses, implementation feasibility, equity, costs, and broader consequences.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Analyze distributional consequences and relevant stakeholder interests', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Ignore affected groups', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Choose randomly', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Select the most expensive option', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The rule of law means that:',
                'answer' => 'A. Public authorities and citizens are subject to established law',
                'explanation' => 'Rule of law requires government authority to operate within a legal framework and promotes equality before the law.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Public authorities and citizens are subject to established law', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Government officials are above the law', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Laws apply only to citizens', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Administrative decisions never require legal authority', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An administrative decision made without legal authority is most appropriately described as:',
                'answer' => 'A. Ultra vires',
                'explanation' => 'Ultra vires means acting beyond the legal authority granted to an institution or official.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ultra vires', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Transparent', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Participatory', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Strategic', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Due process generally requires:',
                'answer' => 'A. Fair procedures before government takes certain decisions affecting rights or interests',
                'explanation' => 'Due process protects fairness in governmental decision-making and may include notice, opportunity to be heard, impartiality, and review mechanisms.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fair procedures before government takes certain decisions affecting rights or interests', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Automatic punishment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Secret decisions in every case', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Elimination of appeals', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A public official uses government authority to favor a close relative in a procurement decision. The primary concern is:',
                'answer' => 'A. Conflict of interest',
                'explanation' => 'A conflict of interest occurs when personal interests could improperly influence official duties.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Conflict of interest', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Organizational learning', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Strategic planning', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Decentralization', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle is most directly associated with limiting arbitrary exercise of administrative power?',
                'answer' => 'A. Legality',
                'explanation' => 'The legality principle requires administrative actions to have a lawful basis and conform to applicable legal requirements.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Legality', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Patronage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Secrecy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Personal loyalty', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A citizen challenges an administrative decision because the authority failed to follow required procedures. Which principle is most relevant?',
                'answer' => 'A. Procedural fairness',
                'explanation' => 'Administrative procedures are intended to ensure fair, lawful, transparent, and accountable decision-making.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Procedural fairness', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Budget deficit', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Organizational culture', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Market competition', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Public-sector ethics primarily concerns:',
                'answer' => 'A. Standards guiding appropriate conduct by public officials',
                'explanation' => 'Public-sector ethics establishes standards of integrity, impartiality, responsibility, fairness, and appropriate conduct.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Standards guiding appropriate conduct by public officials', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Maximizing personal income', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Avoiding all accountability', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Promoting private interests', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A public employee refuses a bribe even though accepting it would be unlikely to be detected. This demonstrates:',
                'answer' => 'A. Integrity',
                'explanation' => 'Integrity means adhering to ethical principles even when misconduct may not be detected.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Integrity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Patronage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administrative discretion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Organizational conflict', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which situation most clearly represents corruption?',
                'answer' => 'A. An official demands an unauthorized payment in exchange for performing an official service',
                'explanation' => 'Demanding an unauthorized payment in exchange for official action is a classic form of corrupt conduct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'An official demands an unauthorized payment in exchange for performing an official service', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'An employee follows procurement procedures', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A citizen submits a complaint', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A manager evaluates employee performance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A whistleblower reports suspected misuse of public funds through an appropriate institutional channel. This primarily supports:',
                'answer' => 'A. Accountability and integrity',
                'explanation' => 'Appropriate whistleblowing can help identify misconduct and strengthen institutional accountability.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Accountability and integrity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Administrative secrecy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Patronage', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Conflict avoidance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A public manager faces a decision in which a close relative could benefit financially. The best response is to:',
                'answer' => 'A. Disclose the conflict and follow applicable recusal and ethics procedures',
                'explanation' => 'Disclosure and appropriate recusal protect impartiality and public confidence.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Disclose the conflict and follow applicable recusal and ethics procedures', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hide the relationship', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Award the benefit secretly', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Destroy the relevant records', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why is integrity particularly important in public administration?',
                'answer' => 'A. Public officials exercise authority and manage resources on behalf of society',
                'explanation' => 'Public officials exercise delegated authority and manage public resources, making ethical conduct fundamental to trust and legitimacy.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Public officials exercise authority and manage resources on behalf of society', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Public officials have no authority', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Public organizations have no financial responsibilities', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Citizens cannot be affected by government decisions', 'is_correct' => 0],
                ]
            ],

            // THEME 3 — PUBLIC SERVICE OPERATIONS AND ADMINISTRATION (Q51–Q92)
            // Service Delivery & E-Governance (Q51–Q60)
            [
                'question_text' => 'Public service delivery refers primarily to:',
                'answer' => 'A. Providing services intended to meet public needs',
                'explanation' => 'Public service delivery involves providing services such as health, education, water, registration, infrastructure, and other services intended for public benefit.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Providing services intended to meet public needs', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Selling private goods only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Political campaigning', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Managing family businesses', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A government office introduces online applications to reduce waiting time and improve accessibility. This is an example of:',
                'answer' => 'A. E-government',
                'explanation' => 'E-government uses information and communication technologies to improve government services, processes, and interaction with citizens.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'E-government', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Administrative secrecy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Patronage', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Political decentralization only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which is a major potential benefit of e-government?',
                'answer' => 'A. Improved accessibility and administrative efficiency',
                'explanation' => 'Digital government can improve accessibility, speed, transparency, coordination, and efficiency, although it also introduces new risks.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Improved accessibility and administrative efficiency', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Automatic elimination of all corruption', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Elimination of all cybersecurity risks', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Removal of all public employees', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A digital government service is technically available but rural citizens cannot use it because of poor internet access. This illustrates:',
                'answer' => 'A. Digital divide',
                'explanation' => 'The digital divide refers to unequal access to digital technologies, connectivity, skills, or resources.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Digital divide', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Perfect accessibility', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administrative neutrality', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Budget surplus', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A public service office establishes measurable standards such as maximum waiting time and service completion time. These are:',
                'answer' => 'A. Service standards',
                'explanation' => 'Service standards specify expected levels of service performance and help organizations monitor and improve service quality.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Service standards', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Political mandates', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Organizational myths', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Informal norms', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Citizen feedback is especially useful for:',
                'answer' => 'A. Identifying service problems and opportunities for improvement',
                'explanation' => 'Citizen feedback can reveal service gaps, accessibility problems, satisfaction levels, and areas requiring improvement.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Identifying service problems and opportunities for improvement', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Eliminating accountability', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Preventing performance measurement', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Reducing transparency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A service delivery office measures the percentage of applications completed within the legally prescribed time. This is primarily a:',
                'answer' => 'A. Performance indicator',
                'explanation' => 'A performance indicator measures progress toward a defined service or organizational objective.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Performance indicator', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mission statement', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Political slogan', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Organizational structure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A public agency redesigns a complicated process by eliminating unnecessary approval stages. The main objective is:',
                'answer' => 'A. Process improvement',
                'explanation' => 'Process improvement seeks to simplify workflows, reduce unnecessary steps, improve efficiency, and maintain appropriate controls.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Process improvement', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increasing bureaucracy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reducing accountability', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eliminating documentation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle requires public services to be accessible without unjustified discrimination?',
                'answer' => 'A. Equity',
                'explanation' => 'Equity requires fair treatment and access while recognizing legitimate differences in needs and circumstances.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Equity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Patronage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Secrecy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Favoritism', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A service reform increases speed but excludes citizens with disabilities. The best evaluation is:',
                'answer' => 'A. Efficiency improved, but equity and accessibility require attention',
                'explanation' => 'Public service performance should consider multiple dimensions, including efficiency, effectiveness, equity, accessibility, quality, and citizen satisfaction.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Efficiency improved, but equity and accessibility require attention', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The reform is automatically successful', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Accessibility is irrelevant', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Speed is the only public-service objective', 'is_correct' => 0],
                ]
            ],

            // Public Enterprises (Q61–Q67)
            [
                'question_text' => 'A public enterprise is generally:',
                'answer' => 'A. An organization owned or controlled by government and established to provide goods, services, or pursue specified public/economic objectives',
                'explanation' => 'Public enterprises are government-owned or government-controlled entities established for economic, service, strategic, or public-policy purposes.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'An organization owned or controlled by government and established to provide goods, services, or pursue specified public/economic objectives', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'A private household', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A political party', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A voluntary social club only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One major justification historically given for public enterprises is:',
                'answer' => 'A. Provision of strategically important goods or services where public objectives are significant',
                'explanation' => 'Governments may establish public enterprises to provide essential services, address market failures, pursue strategic objectives, or support development goals.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Provision of strategically important goods or services where public objectives are significant', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Elimination of all competition in every sector', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Personal enrichment of officials', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Avoidance of accountability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A public enterprise repeatedly produces large financial losses while failing to meet its service objectives. A manager should first:',
                'answer' => 'A. Analyze the causes and assess financial and service performance before recommending intervention',
                'explanation' => 'Sound management requires diagnosis of financial, operational, governance, market, and policy factors before deciding on corrective action.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Analyze the causes and assess financial and service performance before recommending intervention', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Hide the losses', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Automatically increase employee salaries', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Destroy financial records', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which factor can contribute to poor performance in a public enterprise?',
                'answer' => 'A. Weak governance and poor accountability',
                'explanation' => 'Weak governance, unclear objectives, political interference, poor incentives, weak controls, and inefficient operations can contribute to poor performance.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Weak governance and poor accountability', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Effective performance monitoring', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Clear objectives', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Strong internal controls', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A public enterprise is given clear performance targets and required to report regularly on results. This strengthens:',
                'answer' => 'A. Accountability',
                'explanation' => 'Reporting against defined objectives creates accountability for performance.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Accountability', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Patronage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Secrecy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Informality', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When assessing whether a public enterprise should continue operating, policymakers should consider:',
                'answer' => 'A. Financial performance, public value, service obligations, market conditions, and strategic objectives',
                'explanation' => 'Public enterprises may pursue objectives beyond profit, so evaluation should include both financial and public-value dimensions.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Financial performance, public value, service obligations, market conditions, and strategic objectives', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Only the manager\'s personal opinion', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Only employee preferences', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Only the enterprise\'s logo', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If a public enterprise is protected from all competition and has no performance monitoring, the likely risk is:',
                'answer' => 'A. Reduced incentives for efficiency and innovation',
                'explanation' => 'Weak competition and accountability can reduce incentives for efficiency, innovation, quality improvement, and cost control.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reduced incentives for efficiency and innovation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Guaranteed improvement in performance', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Automatic accountability', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Elimination of administrative problems', 'is_correct' => 0],
                ]
            ],

            // Strategic Planning & Management (Q68–Q75)
            [
                'question_text' => 'Strategic management primarily involves:',
                'answer' => 'A. Formulating, implementing, and evaluating strategies to achieve organizational objectives',
                'explanation' => 'Strategic management links organizational direction, analysis, strategy formulation, implementation, and evaluation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Formulating, implementing, and evaluating strategies to achieve organizational objectives', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Performing only routine clerical work', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Preparing employee attendance sheets only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Eliminating organizational goals', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'SWOT analysis examines:',
                'answer' => 'A. Strengths, weaknesses, opportunities, and threats',
                'explanation' => 'SWOT analyzes internal strengths and weaknesses and external opportunities and threats.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Strengths, weaknesses, opportunities, and threats', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Salaries, wages, overtime, and taxes', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Strategy, work, operations, and technology only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Services, workers, organizations, and training', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is an external factor in SWOT analysis?',
                'answer' => 'A. Opportunity',
                'explanation' => 'Opportunities and threats are generally external factors, while strengths and weaknesses are internal.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Opportunity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Organizational strength', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Internal skill', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Employee competency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A government agency identifies rising citizen expectations as an external trend that could affect future service delivery. This is best classified as:',
                'answer' => 'A. An environmental factor',
                'explanation' => 'Citizen expectations are part of the external environment that can influence organizational strategy.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'An environmental factor', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'An internal strength', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'An internal weakness only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A financial statement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A strategic objective should ideally be:',
                'answer' => 'A. Specific and measurable with a clear relationship to organizational priorities',
                'explanation' => 'Effective objectives should be clear, measurable, realistic, relevant, and time-oriented where appropriate.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Specific and measurable with a clear relationship to organizational priorities', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Completely vague', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Impossible to measure', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Unrelated to the organization\'s mission', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An organization develops a strategic plan but employees do not understand their roles in implementation. The major problem is:',
                'answer' => 'A. Weak strategy implementation',
                'explanation' => 'Strategy requires communication, role clarity, resources, leadership, coordination, and monitoring to move from plans to results.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Weak strategy implementation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Excessive evaluation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Strong communication', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Effective alignment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Change management is primarily concerned with:',
                'answer' => 'A. Helping organizations and people transition from a current state to a desired future state',
                'explanation' => 'Change management involves preparing, supporting, and guiding individuals and organizations through change.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Helping organizations and people transition from a current state to a desired future state', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Preventing all organizational change', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Eliminating communication', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Maintaining every existing process indefinitely', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Employees strongly resist a new administrative information system because they fear losing their jobs. The best initial management response is to:',
                'answer' => 'A. Identify the sources of resistance and communicate, involve, and support employees appropriately',
                'explanation' => 'Effective change management recognizes sources of resistance and uses communication, participation, training, and support.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Identify the sources of resistance and communicate, involve, and support employees appropriately', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Ignore the concern', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Immediately dismiss all employees', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cancel all organizational objectives', 'is_correct' => 0],
                ]
            ],

            // Urban Governance (Q76–Q82)
            [
                'question_text' => 'Urban governance primarily concerns:',
                'answer' => 'A. Managing urban development and coordinating actors involved in city affairs',
                'explanation' => 'Urban governance includes institutions, actors, policies, and processes involved in managing cities and urban development.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Managing urban development and coordinating actors involved in city affairs', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Managing only rural agricultural production', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Eliminating local government', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Managing international military operations', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Rapid urbanization can create pressure on:',
                'answer' => 'A. Housing, transportation, infrastructure, sanitation, and public services',
                'explanation' => 'Rapid urban population growth can place significant pressure on housing, infrastructure, transportation, water, sanitation, and public services.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Housing, transportation, infrastructure, sanitation, and public services', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Only agricultural exports', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Only international trade', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Only national defense', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A city expands rapidly without adequate land-use planning. Which problem is most likely?',
                'answer' => 'A. Unplanned settlements and infrastructure deficits',
                'explanation' => 'Weak urban planning can contribute to informal settlements, congestion, infrastructure shortages, and environmental problems.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Unplanned settlements and infrastructure deficits', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Automatic improvement in service quality', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reduced demand for housing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Elimination of traffic', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A city government consults residents before deciding where to locate a new public market. This demonstrates:',
                'answer' => 'A. Participatory urban governance',
                'explanation' => 'Citizen participation can improve legitimacy, responsiveness, local knowledge, and ownership of urban decisions.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Participatory urban governance', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Administrative secrecy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Centralized authoritarianism', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Organizational isolation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Urban governance often requires coordination between:',
                'answer' => 'A. Government, private sector, communities, civil society, and other stakeholders',
                'explanation' => 'Urban problems are complex and often require collaboration across government agencies and non-governmental stakeholders.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Government, private sector, communities, civil society, and other stakeholders', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Only one government department', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Only foreign governments', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Only political parties', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A city has severe traffic congestion. Which response represents integrated urban governance?',
                'answer' => 'A. Combine transportation planning, land-use planning, infrastructure investment, enforcement, and public participation',
                'explanation' => 'Urban problems are interconnected and often require coordinated, multi-sectoral interventions.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Combine transportation planning, land-use planning, infrastructure investment, enforcement, and public participation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Build roads without considering land use', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ignore public transportation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ban all public consultation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle is especially important for making urban services responsive to residents?',
                'answer' => 'A. Accountability and citizen participation',
                'explanation' => 'Accountability and participation help ensure urban institutions respond to citizen needs and remain answerable for their decisions.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Accountability and citizen participation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Administrative secrecy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Patronage', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Exclusion', 'is_correct' => 0],
                ]
            ],

            // THEME 4 — BEHAVIORAL MANAGEMENT SKILL (Q83–Q100)
            [
                'question_text' => 'Organizational behavior primarily studies:',
                'answer' => 'A. How individuals and groups behave within organizations',
                'explanation' => 'Organizational behavior examines individual, group, and organizational processes that influence behavior and performance.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'How individuals and groups behave within organizations', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Only organizational accounting', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Only government taxation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Only international law', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A manager allows employees to participate in decisions affecting their work. This leadership approach is most closely associated with:',
                'answer' => 'A. Participative leadership',
                'explanation' => 'Participative leadership involves employees in decision-making and can improve ownership and commitment.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Participative leadership', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Autocratic leadership', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Laissez-faire absence of leadership', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bureaucratic punishment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to Maslow\'s hierarchy, physiological needs are:',
                'answer' => 'A. Basic needs such as food and shelter',
                'explanation' => 'Maslow\'s model places physiological needs at the foundational level of the hierarchy.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Basic needs such as food and shelter', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The highest level of self-actualization', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Organizational needs only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Political needs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An employee receives recognition for excellent performance and becomes more motivated. This demonstrates the importance of:',
                'answer' => 'A. Rewards and recognition',
                'explanation' => 'Recognition and appropriate rewards can reinforce desired behavior and increase motivation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rewards and recognition', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Organizational conflict', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administrative secrecy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Role ambiguity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A manager gives unclear instructions and employees perform the same task differently. The most likely organizational problem is:',
                'answer' => 'A. Poor communication',
                'explanation' => 'Clear communication is essential for role clarity, coordination, consistency, and effective organizational performance.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Poor communication', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Excessive motivation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Strong coordination', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Effective leadership', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Two departments disagree over the allocation of scarce resources. The disagreement is an example of:',
                'answer' => 'A. Organizational conflict',
                'explanation' => 'Conflict can arise when individuals or groups have incompatible goals, interests, perceptions, or competition over scarce resources.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Organizational conflict', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Organizational learning', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Employee satisfaction', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Strategic alignment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which approach to conflict seeks a solution that satisfies the important interests of all parties as much as possible?',
                'answer' => 'A. Collaboration',
                'explanation' => 'Collaborative conflict management seeks mutually beneficial solutions by addressing the underlying interests of the parties.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Collaboration', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Avoidance', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Competition', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Withdrawal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A leader communicates a compelling vision, motivates employees, and encourages them to exceed routine expectations. This is characteristic of:',
                'answer' => 'A. Transformational leadership',
                'explanation' => 'Transformational leadership involves vision, inspiration, intellectual stimulation, and motivating followers toward higher levels of performance.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Transformational leadership', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Passive management', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administrative neglect', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Purely transactional punishment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An employee is unsure whether a task belongs to them or another department. This is an example of:',
                'answer' => 'A. Role ambiguity',
                'explanation' => 'Role ambiguity occurs when employees lack sufficient clarity about responsibilities, authority, expectations, or performance standards.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Role ambiguity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Role clarity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'High motivation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Organizational commitment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A manager improves performance by ensuring that employees understand organizational goals and how their work contributes to them. This primarily improves:',
                'answer' => 'A. Goal alignment',
                'explanation' => 'Goal alignment connects individual and team activities to broader organizational objectives.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Goal alignment', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Role conflict', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administrative secrecy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Organizational isolation', 'is_correct' => 0],
                ]
            ],
            // Integrated Exit-Level Questions (Q93–Q100)
            [
                'question_text' => 'A regional government discovers that citizens must visit five different offices to obtain one public service. Complaints are increasing. Which intervention would most directly address the problem?',
                'answer' => 'A. Process redesign and integrated service delivery',
                'explanation' => 'Integrated service delivery and process redesign can reduce unnecessary steps, duplication, waiting time, and administrative burden.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Process redesign and integrated service delivery', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Add more approval stages', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increase paperwork', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Reduce communication', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A public agency has sufficient financial resources but consistently misses its service targets. Which area should management examine first?',
                'answer' => 'A. Organizational processes, capacity, leadership, incentives, and implementation performance',
                'explanation' => 'Resources alone do not guarantee results. Organizational capacity, leadership, processes, coordination, and incentives influence performance.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Organizational processes, capacity, leadership, incentives, and implementation performance', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Budget size alone', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Office building color', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Employee uniforms', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A government wants to introduce a new agricultural policy. Before implementation, it conducts stakeholder analysis, estimates costs, identifies risks, and compares policy alternatives. This represents:',
                'answer' => 'A. Evidence-informed policy analysis',
                'explanation' => 'Stakeholder analysis, cost considerations, risk assessment, and comparison of alternatives are components of policy analysis.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Evidence-informed policy analysis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Policy implementation only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Personnel administration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Conflict avoidance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A municipality has a strategic plan, but annual budgets do not reflect its strategic priorities. The major problem is:',
                'answer' => 'A. Weak alignment between strategic planning and resource allocation',
                'explanation' => 'Strategic plans must be linked to budgeting and resource allocation if they are to guide actual organizational action.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Weak alignment between strategic planning and resource allocation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Excessive citizen participation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Strong strategic management', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Effective budget integration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A senior public official instructs employees to ignore procurement procedures because a favored supplier has offered personal benefits. What should an ethical public servant do?',
                'answer' => 'A. Refuse improper instructions and follow lawful procurement and reporting procedures',
                'explanation' => 'Public servants have responsibilities to legality, integrity, accountability, and proper stewardship of public resources.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Refuse improper instructions and follow lawful procurement and reporting procedures', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Accept the benefits', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hide the procurement records', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Approve the supplier immediately', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A public service reform is highly efficient but systematically excludes low-income citizens. Which principle has been insufficiently considered?',
                'answer' => 'A. Equity',
                'explanation' => 'Efficiency alone is insufficient in public administration. Equity and accessibility are also essential dimensions of public service performance.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Equity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Efficiency', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Strategic planning', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Budget classification', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A development project achieves 100% of its planned activities but has little measurable impact on the target population. Which conclusion is most defensible?',
                'answer' => 'A. Activity completion does not necessarily demonstrate development effectiveness',
                'explanation' => 'Outputs describe what was produced or completed, while outcomes and impacts concern the changes produced by an intervention.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Activity completion does not necessarily demonstrate development effectiveness', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The project was automatically successful', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Monitoring was unnecessary', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Outputs and outcomes are identical', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A public organization faces declining performance, employee resistance, poor communication, and citizen dissatisfaction. Which response best reflects an integrated public-management approach?',
                'answer' => 'A. Diagnose organizational, leadership, service, policy, and stakeholder problems and implement coordinated reforms',
                'explanation' => 'Complex public-sector problems require integrated diagnosis and coordinated interventions involving leadership, communication, service delivery, and stakeholder engagement.',
                'bloom_level' => 'create',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Diagnose organizational, leadership, service, policy, and stakeholder problems and implement coordinated reforms', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Replace all employees immediately', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increase paperwork', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ignore citizen feedback', 'is_correct' => 0],
                ]
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'bloom_level' => $q['bloom_level'],
                'approved' => 1,
                'points' => 1,
                'order_number' => $order,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $opt['option_label'],
                    'option_text' => $opt['option_text'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $order++;
        }

        $this->command->info("Seeded {$order} questions with options for Public Administration Exit Exam.");
    }
}

