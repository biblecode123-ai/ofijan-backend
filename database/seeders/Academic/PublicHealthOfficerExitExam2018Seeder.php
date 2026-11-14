<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublicHealthOfficerExitExam2018Seeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'Public Health officer')->value('id')
            ?? DB::table('departments')->where('name', 'Public Health')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Public Health%')->value('id');

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $course = DB::table('courses')->where('code', 'PH-502')->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => 'PH-502',
                'name' => 'Public Health Officer Exit Exam 2018',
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

        $existingExam = DB::table('exams')->where('exam_title', 'Public Health Tir (HO) Exit Exam 2018')->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10053, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Public Health Tir (HO) Exit Exam 2018',
            'description' => 'Public Health Officer (HO) National Exit Examination (Tir 2018) covering Epidemiology, Biostatistics, Health Service Management, Environmental & Occupational Health, Nutrition, and Reproductive Health with detailed explanations.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 120,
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

        $questions = [
            // Q1
            [
                'question_text' => 'Which one is not true about PRECEDE-PROCEED model of health education?',
                'answer' => 'D. It is behavioral change model',
                'explanation' => 'PRECEDE-PROCEED is a planning and evaluation framework, not a behavioral change model. It works in a continuous cycle, is based on community participation, and provides a structure for planning health promotion programs. Behavioral change models include the Health Belief Model, Theory of Planned Behavior, etc.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Works in a continuous cycle', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It is based on community participation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It is a planning framework', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It is behavioral change model', 'is_correct' => 1],
                ]
            ],
            // Q2
            [
                'question_text' => 'Which one is the advantage of intent to treat analysis over efficacy analysis?',
                'answer' => 'D. All',
                'explanation' => 'Intent-to-treat (ITT) analysis preserves the benefits of randomization by analyzing all participants in their original assigned groups, maintains statistical power, and ensures unbiased results by avoiding selection bias from excluding non-compliant participants.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It preserves the benefit of randomization', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It maintains the statistical power of the original study population', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ensures unbiased study result', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 1],
                ]
            ],
            // Q3
            [
                'question_text' => 'Which one is the correct order from lowest to highest level next to population within the concept of ecology?',
                'answer' => 'A. Community-Ecosystem-Biome-Biosphere',
                'explanation' => 'Ecological hierarchy from lowest to highest: Organism → Population → Community → Ecosystem → Biome → Biosphere. The correct ascending order is Community → Ecosystem → Biome → Biosphere.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Community-Ecosystem-Biome-Biosphere', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Biosphere-Biome-Ecosystem-Community', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Community-Ecosystem-Biosphere-Biome', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Community-Biome-Ecosystem-Biosphere', 'is_correct' => 0],
                ]
            ],
            // Q4
            [
                'question_text' => 'Which one is the least effective methods of controlling occupational hazards?',
                'answer' => 'A. Wearing mask/Muffle',
                'explanation' => 'The hierarchy of hazard control from most to least effective: Elimination → Substitution → Engineering controls → Administrative controls → PPE (masks/muffles). Wearing PPE is the least effective because it relies on human behavior and only protects the individual.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Wearing mask/Muffle', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Engineering control', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Elimination', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Substitution', 'is_correct' => 0],
                ]
            ],
            // Q5
            [
                'question_text' => 'Which one is the most potent greenhouse gas, contributing for global warming?',
                'answer' => 'D. Methane',
                'explanation' => 'Methane (CH4) is a much more potent greenhouse gas than CO2 — about 25 times more effective at trapping heat over a 100-year period. While CO2 is more abundant, methane has a much higher global warming potential per molecule.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sulfur dioxide', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Carbon dioxide', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Nitrogen dioxide', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Methane', 'is_correct' => 1],
                ]
            ],
            // Q6
            [
                'question_text' => 'Which one of epidemiological variable will be used to describe the occurrence of epidemic using epidemic curve?',
                'answer' => 'C. Time',
                'explanation' => 'An epidemic curve is a graphical representation of the number of cases over time. The x-axis represents time, and the y-axis represents the number of cases. It is primarily used to describe the temporal distribution of an epidemic.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Place', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Person', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Time', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            // Q7
            [
                'question_text' => 'Which one of the following anthropometric measurement is used for assessing fat free mass of body composition?',
                'answer' => 'B. Mid-upper-arm-circumference',
                'explanation' => 'Mid-upper-arm-circumference (MUAC) measures muscle mass (fat-free mass) and is commonly used to assess nutritional status, especially in children. Skin-fold thickness measures fat mass; BMI and waist-to-hip ratio are indicators of overall body composition but not specifically fat-free mass.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Body mass index', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Mid-upper-arm-circumference', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Skin-fold thickness', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Waist to hip ratio', 'is_correct' => 0],
                ]
            ],
            // Q8
            [
                'question_text' => 'Which one of the following interpretations of OR is falsely matched?',
                'answer' => 'C. OR = 1 is a null value at which exposure is more prevalent compared to the outcome',
                'explanation' => 'OR = 1 means there is no association between exposure and outcome — the odds of exposure are the same in cases and controls. The statement that "exposure is more prevalent compared to the outcome" is false and incorrectly describes the null value.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'OR > 1 implies exposure is a risk factor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'OR < 1 implies exposure is preventive', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'OR = 1 is a null value at which exposure is more prevalent compared to the outcome', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'OR = 1 implies absence of relationship between exposure and outcome', 'is_correct' => 0],
                ]
            ],
            // Q9
            [
                'question_text' => 'Which one of the following is not part of the affective domain of behavior?',
                'answer' => 'B. Perception',
                'explanation' => 'The affective domain involves emotions, attitudes, values, and beliefs. Perception is part of the cognitive domain (how we interpret information). Attitude, self-confidence, and value are affective components.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Attitude', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Perception', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Self-confidence', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Value', 'is_correct' => 0],
                ]
            ],
            // Q10
            [
                'question_text' => 'Which one of the following is not true about mass media communication?',
                'answer' => 'B. It is mainly a two-sided communication.',
                'explanation' => 'Mass media communication is primarily one-sided (one-way) — information flows from the source to the audience without immediate feedback. Two-sided communication involves dialogue and interaction, which is not characteristic of mass media.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It is very important to make the health information to be reachable for many people.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It is mainly a two-sided communication.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'One of its weaknesses is that it does not differentiate the target group.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It may create anxiety when contradictory messages are transmitted.', 'is_correct' => 0],
                ]
            ],
            // Q11
            [
                'question_text' => 'Which one of the following is the concern of Autecology?',
                'answer' => 'A. A single fish in a swimming pool.',
                'explanation' => 'Autecology is the study of the ecology of a single organism or a single species. A single fish in a swimming pool represents an individual organism, which falls under autecology. The other options describe populations or communities (synecology).',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A single fish in a swimming pool.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'A population of elephant in "West Harerge" Zone.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A group of birds flying over "Tossa" mountain.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A group of mosquito fly targeted for elimination in "Raya Kobo" district.', 'is_correct' => 0],
                ]
            ],
            // Q12
            [
                'question_text' => 'Which one of the following is the correct order of large-scale water treatment?',
                'answer' => 'A. Pre-chlorination-Aeration-Coagulation-Flocculation-Sedimentation-Filtration-Post-chlorination',
                'explanation' => 'The correct sequence for large-scale water treatment is: Pre-chlorination (initial disinfection) → Aeration → Coagulation → Flocculation → Sedimentation → Filtration → Post-chlorination (final disinfection). Coagulation must come before flocculation, and sedimentation before filtration.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pre-chlorination-Aeration-Coagulation-Flocculation-Sedimentation-Filtration-Post-chlorination', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Pre-chlorination-Aeration-Flocculation-Coagulation-Sedimentation-Filtration-Post-chlorination', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Pre-chlorination-Aeration-Flocculation-Coagulation-Filtration-Sedimentation-Post-chlorination', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Aeration-Pre-chlorination-Coagulation-Flocculation-Sedimentation-Filtration-Post-chlorination', 'is_correct' => 0],
                    ['option_label' => 'e', 'option_text' => 'Aeration-Pre-chlorination-Flocculation-Coagulation-Sedimentation-Filtration-Post-chlorination', 'is_correct' => 0],
                ]
            ],
            // Q13
            [
                'question_text' => 'Which one of the following stages of plasmodium species is infective for the mosquito fly?',
                'answer' => 'B. Gametocyte',
                'explanation' => 'The gametocyte is the sexual stage of Plasmodium that is taken up by the female Anopheles mosquito during a blood meal. Inside the mosquito, gametocytes develop into gametes, which fuse to form a zygote and eventually an ookinete. The sporozoite is infective for humans, not mosquitoes.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Merozoite', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Gametocyte', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Sporozoite', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Ookinete', 'is_correct' => 0],
                ]
            ],
            // Q14
            [
                'question_text' => 'Which one of the following vectors are larviparous?',
                'answer' => 'A. Tsetse fly',
                'explanation' => 'Larviparous means giving birth to larvae rather than laying eggs. The tsetse fly (Glossina species) is larviparous — it deposits a fully developed larva. Sandflies, black flies, and mosquitoes are oviparous (egg-laying).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tsetse fly', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Sandfly', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Black fly', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mosquito fly', 'is_correct' => 0],
                ]
            ],
            // Q15
            [
                'question_text' => 'Which type of economic evaluation compares both costs and health outcomes measured in natural units?',
                'answer' => 'C. Cost Effectiveness Analysis',
                'explanation' => 'Cost-effectiveness analysis (CEA) compares costs and health outcomes measured in natural units (e.g., life-years saved, cases detected, mm Hg reduction). Cost-benefit analysis monetizes outcomes; cost-utility uses QALYs; cost-minimization assumes equal outcomes.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cost Benefit Analysis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cost Utility Analysis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cost Effectiveness Analysis', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Cost Minimization Analysis', 'is_correct' => 0],
                ]
            ],
            // Q16
            [
                'question_text' => '"Goal Ethiopia" was a project in Woldia town. But now the project has been terminated because it accomplished its objectives. If the program manager wants to evaluate the whole process of the project after 2 weeks of termination, what type of evaluation should use?',
                'answer' => 'C. Ex-post Evaluation',
                'explanation' => 'Ex-post evaluation is conducted after a project has been completed or terminated to assess its overall process, outcomes, and impact. Ex-ante is before; formative is during; summative is at the end but typically immediately at completion.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ex-ante evaluation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Summative Evaluation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Ex-post Evaluation', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Formative Evaluation', 'is_correct' => 0],
                ]
            ],
            // Q17
            [
                'question_text' => '"Woldia Comprehensive and Specialized Hospital (WCSH) Inspires to be one of the top Five East African Health Institutions by 2030". Which of the following alternatives best describes this statement?',
                'answer' => 'A. Vision of WCSH',
                'explanation' => 'A vision statement describes an aspirational future state — what an organization wants to become. "Inspires to be one of the top Five East African Health Institutions by 2030" is a vision statement. A mission describes what the organization does and why it exists.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vision of WCSH', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Mission of WCSH', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Goal of WCSH', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Purpose of WCSH', 'is_correct' => 0],
                ]
            ],
            // Q18
            [
                'question_text' => 'In hypothesis testing, the level of significance is the probability of',
                'answer' => 'D. Rejecting a true null hypothesis.',
                'explanation' => 'The level of significance (α) is the probability of making a Type I error — rejecting a true null hypothesis. It is set by the researcher (commonly 0.05 or 0.01) before the study.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Failing to reject a true null hypothesis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Failing to reject a false null hypothesis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rejecting a false null hypothesis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Rejecting a true null hypothesis.', 'is_correct' => 1],
                ]
            ],
            // Q19
            [
                'question_text' => 'In solid waste management, using an item more than once without altering its physical composition is termed as:',
                'answer' => 'A. Reuse',
                'explanation' => 'Reuse means using an item again for the same or a different purpose without altering its physical form. Recycling involves processing and altering the physical composition; recovery is extracting materials or energy; reduction is minimizing waste generation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reuse', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Recovery', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Recycling', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Reduction', 'is_correct' => 0],
                ]
            ],
            // Q20
            [
                'question_text' => 'In which of the following case, the death of woman should be reported as pregnancy related death only?',
                'answer' => 'C. A two week postpartum women death caused by complications of Postpartum hemorrhage',
                'explanation' => 'A pregnancy-related death is the death of a woman during pregnancy or within 42 days of termination of pregnancy, from any cause related to or aggravated by the pregnancy. Postpartum hemorrhage is a direct obstetric cause, so it is classified as a pregnancy-related death. Death from diabetes or food poisoning are indirect or coincidental.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Pregnant women death caused by complications of Diabetes mellitus', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A two week postpartum women death caused by complications of gestational hypertension', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A two week postpartum women death caused by complications of Postpartum hemorrhage', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'A 37 weeks gestational age women death caused by food poisoning', 'is_correct' => 0],
                ]
            ],
            // Q21
            [
                'question_text' => 'In which study design is subjects sampled based on their outcome status',
                'answer' => 'B. Case control',
                'explanation' => 'In a case-control study, subjects are selected based on their outcome status (cases with disease and controls without disease), and then their past exposure is compared. Cohort studies select based on exposure; cross-sectional studies select based on population; experimental studies assign exposure.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cross sectional', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Case control', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Experimental', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cohort', 'is_correct' => 0],
                ]
            ],
            // Q22
            [
                'question_text' => 'Is ability of a test to come up with similar value upon repeated measurement in similar occasions',
                'answer' => 'B. reliability',
                'explanation' => 'Reliability is the ability of a test to produce consistent, reproducible results upon repeated measurement. Validity is the ability to measure what it is intended to measure; predictive value positive is the probability that a positive test is truly positive; specificity is the ability to correctly identify those without disease.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'validity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'reliability', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'predictive value positive', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'specificity', 'is_correct' => 0],
                ]
            ],
            // Q23
            [
                'question_text' => 'Many professional schools require applicants to take a standardized test. Suppose that 1000 students write the test, and you find that your mark of 63 (out of 100) was the 73rd percentile. This means:',
                'answer' => 'C. At least 270 people got 63 or better.',
                'explanation' => 'The 73rd percentile means 73% of test-takers scored below 63 and 27% scored at or above 63. 27% of 1000 = 270 people. So at least 270 people got 63 or better. The other options misinterpret the percentile.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'At least 73% of the people got 63 or better.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'At least 270 people got 73 or better.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'At least 270 people got 63 or better.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'At least 27% of the people got 73 or worse.', 'is_correct' => 0],
                    ['option_label' => 'e', 'option_text' => 'At least 730 people got 73 or better', 'is_correct' => 0],
                ]
            ],
            // Q24
            [
                'question_text' => 'Mr. Tigabu has been expressing his desire to quit smoking. His workplace provides smoking cessation support programs, access to counseling services, and nicotine replacement therapy. In this context, what type of factor is represented by the resources and services provided Mr. Tigabu\'s workplace?',
                'answer' => 'B. Enabling',
                'explanation' => 'In the PRECEDE-PROCEED model, enabling factors are resources, skills, and barriers that facilitate or hinder behavior change. Providing cessation programs, counseling, and nicotine replacement therapy enables Mr. Tigabu to quit smoking. Predisposing factors are knowledge, attitudes, beliefs; reinforcing factors are rewards or feedback.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Predisposing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Enabling', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Reinforcing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mediating', 'is_correct' => 0],
                ]
            ],
            // Q25
            [
                'question_text' => 'Mr. X was ordered to immunize children at the EPI room by the health facility manager but was also assigned to supervise the ongoing measles vaccination campaign in the nearby school by the campaign facilitating committees. He got confused what to do that day and stayed in the facility to immunize the children. The vaccination campaign at the school was interrupted after an hour due to shortage of vaccines at the site. What could have avoided this problem?',
                'answer' => 'C. Unity of command',
                'explanation' => 'Unity of command means each employee should receive orders from only one supervisor. Mr. X received conflicting orders from two different sources, which caused confusion. Unity of command would have prevented this by ensuring he reported to only one authority.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Unity of direction', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Chain of command', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Unity of command', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Span of control', 'is_correct' => 0],
                ]
            ],
            // Q26
            [
                'question_text' => 'Mss. Ayelech is a 32 years old lactating women with history of a specific nutrient deficiency starting from delivery of her 3 months old child. She is exclusively breastfeeding her child, but her child is now at risk of deficiency for a nutrient similar to the mother. Which nutrient will be the most likely deficient?',
                'answer' => 'B. Iodine',
                'explanation' => 'Iodine is transferred into breast milk and is essential for infant brain development. A mother deficient in iodine will have low iodine in breast milk, putting the exclusively breastfed infant at risk of iodine deficiency. Calcium, zinc, and iron are also transferred but iodine deficiency is particularly critical in this context.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Calcium', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Iodine', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Zinc', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Iron', 'is_correct' => 0],
                ]
            ],
            // Q27
            [
                'question_text' => 'One of the following can be considered as selection bias except',
                'answer' => 'D. Social desirability bias',
                'explanation' => 'Selection bias occurs when the study sample is not representative of the target population. Voluntary bias, non-response bias, and loss to follow-up bias are all selection biases. Social desirability bias is an information bias (participants give socially desirable answers), not a selection bias.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Voluntary bias', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Non-response bias', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Loss to follow up bias', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Social desirability bias', 'is_correct' => 1],
                ]
            ],
            // Q28
            [
                'question_text' => 'One of the following diseases is grouped under water washed disease. Which one?',
                'answer' => 'B. Trachoma',
                'explanation' => 'Water-washed diseases are those that result from inadequate water availability for hygiene (e.g., trachoma, scabies, skin infections). Amoebiasis and shigellosis are water-borne (fecal-oral); trypanosomiasis is vector-borne (tsetse fly).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Amoebiasis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Trachoma', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Trypanosomiasis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Shigellosis', 'is_correct' => 0],
                ]
            ],
            // Q29
            [
                'question_text' => 'One of the following is NOT NECESSARILY TRUE about properties of probability',
                'answer' => 'B. If two events are not disjoint, the probability that one or the other will occur equals the sum of the probabilities',
                'explanation' => 'For non-disjoint (overlapping) events, P(A or B) = P(A) + P(B) − P(A and B). Simply adding the probabilities double-counts the overlap. The other statements are true properties of probability.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'In independent event the probability of one factor is not affected by the state of another factor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'If two events are not disjoint, the probability that one or the other will occur equals the sum of the probabilities', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The probability of the collection of all possible outcomes is equal to 1', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Probability assigned must be a real number between 0 & 1', 'is_correct' => 0],
                ]
            ],
            // Q30
            [
                'question_text' => 'One of the following is true in a sense of the Health Belief Model (HBM).',
                'answer' => 'A. Perceived threat = Perceived Susceptibility + Perceived Severity',
                'explanation' => 'In the Health Belief Model, perceived threat is the combination of perceived susceptibility (chance of getting the disease) and perceived severity (seriousness of the disease). Outcome expectation involves perceived benefits minus perceived barriers.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Perceived threat = Perceived Susceptibility + Perceived Severity', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Perceived threat = Perceived Susceptibility - Perceived Severity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Outcome Expectation = Perceived Benefit + Perceived Barrier', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Outcome Expectation = Perceived Benefit - Perceived Severity', 'is_correct' => 0],
                ]
            ],
            // Q31
            [
                'question_text' => 'Outreach service and campaigns are examples of which function of public health?',
                'answer' => 'C. Assurance',
                'explanation' => 'The three core functions of public health are assessment, policy development, and assurance. Assurance includes ensuring that essential health services are available and accessible, which is achieved through outreach services and campaigns.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Assessment', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Policy development', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Assurance', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Curative', 'is_correct' => 0],
                ]
            ],
            // Q32
            [
                'question_text' => 'Select the one that indicates severe acute malnutrition',
                'answer' => 'D. Weight for height Z-score < -3',
                'explanation' => 'Severe acute malnutrition (SAM) is defined as weight-for-height Z-score < -3, or mid-upper arm circumference < 115 mm, or the presence of bilateral pitting edema. Weight-for-height between -2 and -3 indicates moderate acute malnutrition. Height-for-age < -3 indicates stunting.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Weight for age Z-score < -2', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Weight for height Z-score between -2 and -3', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Height-for-age Z-score < -3', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Weight for height Z-score < -3', 'is_correct' => 1],
                ]
            ],
            // Q33
            [
                'question_text' => 'Semira feels anxious and uncertain about trying a new form of exercise due to her fear of injury or failure. Overcoming her emotional barriers and building confidence to engage in the new activity aligns with which domain of behavior?',
                'answer' => 'B. Affective',
                'explanation' => 'The affective domain involves emotions, feelings, attitudes, and confidence. Semira\'s anxiety, fear, and need to build confidence are affective barriers. The cognitive domain involves knowledge; psychomotor involves physical skills.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cognitive', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Affective', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Psychomotor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Environmental', 'is_correct' => 0],
                ]
            ],
            // Q34
            [
                'question_text' => 'Suppose a 29-year-old woman on a single contraceptive method for the last nine months and not currently in menstruation but had a history of unprotected sexual intercourse comes to you after one week of missing her appointment date. Which of the following is TRUE regarding the case?',
                'answer' => 'B. She can take Depo-Provera by her choice without a pregnancy test if she was on it and no health problems restricting its use',
                'explanation' => 'According to WHO guidelines, a woman who is overdue for her Depo-Provera injection and has no signs of pregnancy can receive the injection without a pregnancy test if she has been on the method and has no contraindications. Requiring a pregnancy test is unnecessary and creates barriers.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'She must be referred for the pregnancy test to take Depo-Provera if she was on it with provision of backup methods', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'She can take Depo-Provera by her choice without a pregnancy test if she was on it and no health problems restricting its use', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'She should be appointed to return while on menses if she were on Depo-Provera with the provision of backup methods.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Providing COC will be appropriate if she were on Depo-Provera until the return of her menses and then providing her method of choice', 'is_correct' => 0],
                ]
            ],
            // Q35
            [
                'question_text' => 'Suppose Dr. Mulumba (with darker skin pigmentation) and Dr. Stefan (with lighter skin pigmentation) visit the Danakil Depression in Afar Regional State. Which of the following statements is ecologically accurate regarding their exposure to solar radiation?',
                'answer' => 'B. Dr. Stefan will be more affected by radiation than Dr. Mulumba.',
                'explanation' => 'Lighter skin pigmentation provides less natural protection against ultraviolet (UV) radiation. Dr. Stefan, with lighter skin, is more susceptible to UV radiation damage (sunburn, skin damage) than Dr. Mulumba, who has darker skin with more melanin protection.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dr. Mulumba will be more affected by radiation than Dr. Stefan.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Dr. Stefan will be more affected by radiation than Dr. Mulumba.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Both Dr. Mulumba and Dr. Stefan will be affected by radiation equally.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dr. Mulumba will be more affected by frostbite than Dr. Stefan.', 'is_correct' => 0],
                ]
            ],
            // Q36
            [
                'question_text' => 'Suppose x can take on any value of 1, 2, 3 & 4. If p(1) = 0.002, p(2) = 0.1021 & p(3) = 0.8801, then P(4) is equal to',
                'answer' => 'A. 0.0158',
                'explanation' => 'The sum of all probabilities must equal 1. P(4) = 1 − [P(1) + P(2) + P(3)] = 1 − (0.002 + 0.1021 + 0.8801) = 1 − 0.9842 = 0.0158.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '0.0158', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '0.1058', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '0.0237', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '0.0957', 'is_correct' => 0],
                    ['option_label' => 'e', 'option_text' => '0.158', 'is_correct' => 0],
                ]
            ],
            // Q37
            [
                'question_text' => 'The feature of public health that works on fairness in the distribution of benefits and burdens is called',
                'answer' => 'A. Social justice',
                'explanation' => 'Social justice in public health refers to fairness in the distribution of health benefits and burdens across society, ensuring that all populations have equitable access to health resources and protection from health hazards.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Social justice', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Un common culture', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Expanded agenda', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Focus on prevention', 'is_correct' => 0],
                ]
            ],
            // Q38
            [
                'question_text' => 'The study was conducted to check whether there is association between asthma and smoking. At the end, it was found that the p-value for the variable is 0.03. Then what is the conclusion to be made by the researcher?',
                'answer' => 'D. We can\'t say anything from the given information unless additional information is given',
                'explanation' => 'A p-value of 0.03 indicates statistical significance at the 0.05 level, suggesting an association. However, to conclude the direction and strength of association, additional information such as the effect size (OR, RR) and confidence interval is needed. The p-value alone does not tell us the magnitude or direction of the association.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'There is no association between smoking and asthma', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'There is a weak association between smoking and asthma', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'There is significant association between smoking and asthma', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'We can\'t say anything from the given information unless additional information is given', 'is_correct' => 1],
                ]
            ],
            // Q39
            [
                'question_text' => 'The sum of probabilities of all mutually exclusive outcomes in a sample space equals:',
                'answer' => 'B. 1',
                'explanation' => 'The sum of probabilities of all mutually exclusive and exhaustive outcomes in a sample space always equals 1. This is a fundamental axiom of probability.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '0', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '1', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Between 0 and 1', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Depends on the event', 'is_correct' => 0],
                ]
            ],
            // Q40
            [
                'question_text' => 'The two independent sample t-statistic is suitable in the following situation:',
                'answer' => 'A. Comparison of two independent sample means where the samples are <30',
                'explanation' => 'The two independent sample t-test is appropriate for comparing means of two independent groups when sample sizes are small (n < 30) and the population is approximately normally distributed. For larger samples (n > 30), the z-test is often used. For exponentially distributed data, non-parametric tests are more appropriate.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Comparison of two independent sample means where the samples are <30', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Comparison of two independent sample means where the samples are >30 or normally distributed', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Comparison of two independent sample means where the samples are exponentially distributed', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Comparison of a sample distribution to that of an independent population', 'is_correct' => 0],
                    ['option_label' => 'e', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            // Q41
            [
                'question_text' => 'When do giving placebo to the control group is unethical?',
                'answer' => 'D. When there is standard treatment',
                'explanation' => 'It is unethical to give a placebo to a control group when an effective standard treatment exists for the condition, because withholding proven treatment denies patients the best available care. Placebo is acceptable when no standard treatment exists.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'When there is no control group', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'When there is two control group', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'When there is no known drug before', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'When there is standard treatment', 'is_correct' => 1],
                ]
            ],
            // Q42
            [
                'question_text' => 'Which analytical epidemiological study design will mostly used in testing epidemic hypothesis?',
                'answer' => 'A. Ecological study',
                'explanation' => 'Ecological studies are often used to generate and test hypotheses about disease outbreaks at the population level. They compare disease rates across different populations or time periods and can quickly generate hypotheses during epidemics. However, individual-level analytical studies (cohort, case-control) are needed for definitive testing.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Ecological study', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Cross sectional study', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prospective cohort', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Retrospective cohort', 'is_correct' => 0],
                ]
            ],
            // Q43
            [
                'question_text' => 'Which are not criteria to establish a certain disease for screening program',
                'answer' => 'A. Presence of unacceptable intervention',
                'explanation' => 'Criteria for a screening program include: the disease should be important, there should be a suitable and acceptable test, the natural history should be understood, and there should be acceptable treatment. The presence of an unacceptable intervention is NOT a criterion — it would be a reason not to screen.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Presence of unacceptable intervention', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Presence of suitable test', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Presence of acceptable test to the population', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Adequately understood natural history of a condition', 'is_correct' => 0],
                ]
            ],
            // Q44
            [
                'question_text' => 'Which Healthcare financing model allows income redistribution through pooling which depends on employment status?',
                'answer' => 'B. Social insurance',
                'explanation' => 'Social health insurance is based on employment status, with contributions from employers and employees pooled together to redistribute income and provide healthcare access. State-funded models use general taxation; private insurance is voluntary; fee-for-service is a provider payment method.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'State-funded model', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Social insurance', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Private voluntary insurance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fee-for-service', 'is_correct' => 0],
                ]
            ],
            // Q45
            [
                'question_text' => 'Which of the following Female genital cutting can be classified as Type III Female Genital Mutilation',
                'answer' => 'A. Total removal of clitoris and labia minora with partial removal of the labia majora; and the presence of stitching and narrowing of the vaginal opening',
                'explanation' => 'Type III FGM (infibulation) involves narrowing of the vaginal opening through the creation of a covering seal by cutting and repositioning the labia, with or without excision of the clitoris. Option A describes this correctly. Type I is clitoridectomy; Type II is excision of clitoris and labia minora.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Total removal of clitoris and labia minora with partial removal of the labia majora; and the presence of stitching and narrowing of the vaginal opening', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Total removal of clitoris, labia minora and labia majora with the introduction of corrosive herbs into the vagina after burning the incised areas', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Partial removal of the clitoris with total removal of labia minora', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Total removal of the clitoris with Partial removal of labia minora', 'is_correct' => 0],
                ]
            ],
            // Q46
            [
                'question_text' => 'Which of the following best defines a health team?',
                'answer' => 'B. A group of health professionals with complementary skills working toward a common goal',
                'explanation' => 'A health team is a group of health professionals from different disciplines with complementary skills who collaborate to achieve a common health goal. It is not limited to doctors or administrative staff.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A group of doctors working in the same hospital', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A group of health professionals with complementary skills working toward a common goal', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'A collection of patients and their families', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Administrative staff only', 'is_correct' => 0],
                ]
            ],
            // Q47
            [
                'question_text' => 'Which of the following best describes transformational leadership?',
                'answer' => 'B. A leader who motivates followers through shared vision and inspiration',
                'explanation' => 'Transformational leadership inspires and motivates followers to exceed expectations through a shared vision, intellectual stimulation, and individualized consideration. Transactional leadership relies on rewards and punishments; laissez-faire avoids decision-making.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A leader who focuses mainly on enforcing rules and procedures', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A leader who motivates followers through shared vision and inspiration', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'A leader who avoids decision-making', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A leader who relies solely on rewards and punishments', 'is_correct' => 0],
                ]
            ],
            // Q48
            [
                'question_text' => 'Which of the following confidence interval depicts the absence of association between exposure and outcome?',
                'answer' => 'C. [.34, 3.45]',
                'explanation' => 'A confidence interval for an odds ratio or risk ratio that includes 1.0 indicates no statistically significant association. The interval [.34, 3.45] includes 1.0, so the association is not statistically significant. Intervals that do not include 1.0 (like [1.5, 3.45] or [.12, .78]) indicate significant associations.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '[1.5, 3.45]', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '[.12, .78]', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '[.34, 3.45]', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '[6, 7.6]', 'is_correct' => 0],
                ]
            ],
            // Q49
            [
                'question_text' => 'Which of the following is a modern method of performance appraisal?',
                'answer' => 'B. 360-degree feedback',
                'explanation' => '360-degree feedback is a modern performance appraisal method that collects input from multiple sources (supervisors, peers, subordinates, self, customers). Graphic rating scales, ranking methods, and confidential reports are traditional methods.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Graphic rating scale', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '360-degree feedback', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Ranking method', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Confidential report', 'is_correct' => 0],
                ]
            ],
            // Q50
            [
                'question_text' => 'Which of the following is correct about PHC?',
                'answer' => 'B. It aims to acquire equity and justice in the health sector.',
                'explanation' => 'Primary Health Care (PHC) aims to achieve equity and social justice in health by making essential health care accessible to all. PHC has five key principles (equitable distribution, community participation, appropriate technology, intersectoral collaboration, and focus on prevention), but option B best describes its overall aim.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The five principles guide the implementation of PHC.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It aims to acquire equity and justice in the health sector.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Its implementation is completed during the DERG Regime.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'One of the components is non-essential drug provision.', 'is_correct' => 0],
                ]
            ],
            // Q51
            [
                'question_text' => 'Which of the following is FALSE about the Syndromic approach of sexually transmitted infections management',
                'answer' => 'C. Syndromic approach identifies the specific cause of the infection for treatment',
                'explanation' => 'The syndromic approach treats based on symptoms and signs (syndromes) rather than identifying the specific causative organism. It covers multiple possible causes with broad-spectrum treatment. It does NOT identify the specific cause — that would require laboratory testing.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Syndromic approach covers several possible causes of the infection', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Syndromic approach reduces the cost of laboratory work up and treatment delay', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Syndromic approach identifies the specific cause of the infection for treatment', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Syndromic approach increases cure rate at first treatment', 'is_correct' => 0],
                ]
            ],
            // Q52
            [
                'question_text' => 'Which of the following is nutrition specific intervention?',
                'answer' => 'D. Micronutrient supplementation',
                'explanation' => 'Nutrition-specific interventions directly address immediate causes of malnutrition (inadequate dietary intake, disease). Micronutrient supplementation directly improves nutritional status. Family planning, agricultural production, and water provision are nutrition-sensitive interventions that address underlying determinants.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Provide family planning', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Increase agricultural production', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Improved water provision', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Micronutrient supplementation', 'is_correct' => 1],
                ]
            ],
            // Q53
            [
                'question_text' => 'Which of the following is the primary economic role of households as a basic decision-making unit?',
                'answer' => 'B. Supplying factors of production and consuming goods and services',
                'explanation' => 'In economics, households supply factors of production (labor, capital, land) to firms and consume goods and services produced by firms. They do not hire factors of production (that\'s firms) or regulate markets (that\'s government).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Hire the services of factors of production and Producing public goods', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Supplying factors of production and consuming goods and services', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Regulating markets and provide free services', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Creating monetary policy and gets income from taxes', 'is_correct' => 0],
                ]
            ],
            // Q54
            [
                'question_text' => 'Which of the following is TRUE on cause of Maternal Mortality from the Context of delay model?',
                'answer' => 'C. Negative experience with the health system....... Delay in deciding to seek care',
                'explanation' => 'The Three Delays Model: (1) Delay in deciding to seek care (due to factors like negative experience with the health system, lack of awareness, cultural beliefs); (2) Delay in reaching care (due to distance, transport); (3) Delay in receiving adequate care (due to lack of personnel, supplies). Option C correctly matches negative experience with delay in deciding to seek care.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Failure to perceive severity of illness........Delay in reaching care', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Lengthy distance to a facility......... Delay in deciding to seek care', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Negative experience with the health system....... Delay in deciding to seek care', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Non-availability of health personnel........ Delay in reaching appropriate care', 'is_correct' => 0],
                ]
            ],
            // Q55
            [
                'question_text' => 'Which of the following pairs is correctly matched regarding market disequilibrium conditions?',
                'answer' => 'D. Excess Supply (Surplus) – Quantity supplied > Quantity demanded - Prices fall',
                'explanation' => 'When quantity supplied exceeds quantity demanded (surplus), prices tend to fall. When quantity demanded exceeds quantity supplied (shortage), prices tend to rise. Option D correctly matches surplus with prices falling.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Excess Demand (Shortage) - Quantity demanded > Quantity supplied - Prices fall', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Excess Supply (Surplus) - Quantity supplied Quantity demanded - Prices rise', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Excess Demand (Shortage) - Quantity demanded < Quantity supplied - Prices rise', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Excess Supply (Surplus) – Quantity supplied > Quantity demanded - Prices fall', 'is_correct' => 1],
                ]
            ],
            // Q56
            [
                'question_text' => 'Which of the following statement is not true about lipids?',
                'answer' => 'D. Butter and palm oil are good sources of unsaturated fats.',
                'explanation' => 'Butter and palm oil are rich in saturated fats, not unsaturated fats. Vegetable oils (olive, sunflower) are rich in unsaturated fats. The other statements are true.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vegetable oils like olive oil and sunflower oil are rich in unsaturated fatty acids', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Absolute requirements for fat applies only to unsaturated fat in the diet', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Junk foods like potato chips, cookies are source of trans-fat.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Butter and palm oil are good sources of unsaturated fats.', 'is_correct' => 1],
                ]
            ],
            // Q57
            [
                'question_text' => 'Which of the following variables is the least difficult to change as compared to others?',
                'answer' => 'A. Knowledge',
                'explanation' => 'Knowledge is the easiest to change through education and information. Values, attitudes, and beliefs are deeply held and more resistant to change, as they are formed over a lifetime and influenced by culture, religion, and personal experience.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Knowledge', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Value', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Attitude', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Belief', 'is_correct' => 0],
                ]
            ],
            // Q58
            [
                'question_text' => 'Which one is among the intrinsic factors determining the growth of microorganisms in food?',
                'answer' => 'B. Water activity',
                'explanation' => 'Intrinsic factors are inherent properties of the food itself, including water activity, pH, nutrient content, and antimicrobial constituents. Humidity, temperature, and oxygen are extrinsic factors (environmental conditions).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Humidity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Water activity', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Temperature', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Oxygen', 'is_correct' => 0],
                ]
            ],
            // Q59
            [
                'question_text' => 'A hospital provides free vaccinations for all. This is an example of:',
                'answer' => 'C. Exemption',
                'explanation' => 'Exemption means certain services are provided free of charge to all or specific groups. Fee waiver involves waiving fees for those who cannot afford them. Cost sharing requires patients to pay a portion. Free vaccinations for all is an exemption.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cost sharing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Fee waiver', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Exemption', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'External funding', 'is_correct' => 0],
                ]
            ],
            // Q60
            [
                'question_text' => 'A manager spends most of his day responding to last-minute crises and urgent emails. He feels overwhelmed and always behind schedule. What is the best way for him to manage his time more effectively?',
                'answer' => 'B. Spend more time planning and preventing future problems',
                'explanation' => 'Effective time management involves proactive planning rather than reactive crisis management. By spending more time planning and preventing problems, the manager can reduce the number of crises and urgent matters. Working longer hours is unsustainable; ignoring matters is irresponsible; delegating everything is not always possible.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Continue working longer hours', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Spend more time planning and preventing future problems', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Ignore urgent matters', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Delegate everything to others', 'is_correct' => 0],
                ]
            ],
            // Q61
            [
                'question_text' => 'A patient must pay $25 before her health insurance starts covering costs. This amount is known as:',
                'answer' => 'B. Deductible',
                'explanation' => 'A deductible is the amount a patient must pay out-of-pocket before insurance begins to cover costs. Coinsurance is a percentage share after deductible; copayment is a fixed amount per service; premium is the regular payment for insurance coverage.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Coinsurance', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Deductible', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Copayment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Premium', 'is_correct' => 0],
                ]
            ],
            // Q62
            [
                'question_text' => 'A person who exclusively feeds milk, egg and bread is mostly likely at a risk of deficiency state called',
                'answer' => 'A. Scurvy',
                'explanation' => 'A diet of milk, egg, and bread lacks vitamin C (ascorbic acid), which is found in fruits and vegetables. Vitamin C deficiency causes scurvy. Beriberi is thiamine deficiency; rickets is vitamin D deficiency; night blindness is vitamin A deficiency.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Scurvy', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Beriberi', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rickets', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Night blindness', 'is_correct' => 0],
                ]
            ],
            // Q63
            [
                'question_text' => 'A public health officer is leading a team that is going to have a campaign for corona virus vaccination in a Gubalafto district. The team is facing different problems that are hindering them from fulfilling their duties to succeed in the campaign. What should be the first step of the leader in making decisions to solve the problem?',
                'answer' => 'B. Define the problem',
                'explanation' => 'The first step in the decision-making process is to define the problem clearly. Without a clear understanding of the problem, identifying limiting factors, developing alternatives, and monitoring would be ineffective.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Monitor and evaluate', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Define the problem', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Identify limiting factors', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Develop potential alternatives', 'is_correct' => 0],
                ]
            ],
            // Q64
            [
                'question_text' => 'A reproductive age women\'s last six menstrual cycles were recorded as 24, 26, 30, 27, 25, and 27 days. If she wants to use the calendar or rhythm method for fertility regulation, she should avoid intercourse',
                'answer' => 'B. Between day 6 and 19 every month',
                'explanation' => 'Calendar method: Shortest cycle = 24 days; 24 − 18 = 6. Longest cycle = 30 days; 30 − 11 = 19. The fertile period is from day 6 to day 19, so intercourse should be avoided during this period.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Between day 12 and 13 every month', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Between day 6 and 19 every month', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Between day 24 and 30 every month', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Between day 21 and 28 every month', 'is_correct' => 0],
                ]
            ],
            // Q65
            [
                'question_text' => 'A research report summarizes the results of a t-test by stating: t(35)=5.2 p<0.05. Which of the following is a correct interpretation of this report?',
                'answer' => 'C. The Ho was rejected and the probability of a Type I error is less than .05.',
                'explanation' => 'A p-value < 0.05 means the null hypothesis (Ho) is rejected. The probability of a Type I error (rejecting a true null hypothesis) is equal to the p-value, which is less than 0.05.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The Ho was not rejected and the probability of a Type I error is less than .05.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The Ho was not rejected and the probability of a Type II error is less than .05.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The Ho was rejected and the probability of a Type I error is less than .05.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'The Ho was rejected and the probability of a Type II error is less than .05', 'is_correct' => 0],
                ]
            ],
            // Q66
            [
                'question_text' => 'A researcher compares the mean hemoglobin level between two independent groups (n<30). The appropriate test is:',
                'answer' => 'B. Independent samples t-test',
                'explanation' => 'The independent samples t-test is used to compare means between two independent groups when sample sizes are small (n < 30). Paired t-test is for dependent/matched samples; chi-square is for categorical data; ANOVA is for comparing more than two groups.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Paired t-test', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Independent samples t-test', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Chi-square test', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'ANOVA', 'is_correct' => 0],
                ]
            ],
            // Q67
            [
                'question_text' => 'A researcher is interested to conduct a study on magnitudes of drug addiction among Woldia university students. Which sampling method is more appropriate to use?',
                'answer' => 'C. Snow ball sampling',
                'explanation' => 'Snowball sampling is appropriate for studying hidden or stigmatized populations such as drug addicts, where participants refer other potential participants. Simple random sampling is difficult because the population is not easily identifiable.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Simple random sampling', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Judgmental sampling', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Snow ball sampling', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Convenient sampling', 'is_correct' => 0],
                ]
            ],
            // Q68
            [
                'question_text' => 'A researcher is interested to know why pregnant women have poor adherence to Iron-folate. For the problem, he had collected data by interviewing all coming mothers to ANC until his estimated sample size reached. Which sampling method is most likely used by the researcher',
                'answer' => 'B. Convenient sampling',
                'explanation' => 'Convenient sampling involves selecting participants who are easily accessible. Interviewing all mothers coming to ANC until the sample size is reached is a convenient sampling method.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cluster sampling', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Convenient sampling', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Volunteer sampling', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Quota sampling', 'is_correct' => 0],
                ]
            ],
            // Q69
            [
                'question_text' => 'A survey found that one out of five Ethiopians say he or she has visited a doctor in any given month. If 10 people are selected at random, what is the probability that exactly 3 will have visited a doctor last month?',
                'answer' => 'B. 0.201',
                'explanation' => 'Binomial probability: P(X=3) = C(10,3) × (0.2)³ × (0.8)⁷ = 120 × 0.008 × 0.2097 = 0.2013 ≈ 0.201.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '0.11', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '0.201', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '1', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '0', 'is_correct' => 0],
                ]
            ],
            // Q70
            [
                'question_text' => 'According to motivation theories, the correct statement about motivation of staffs is---------.',
                'answer' => 'C. Intention to work towards a goal motivates workers.',
                'explanation' => 'According to goal-setting theory, specific goals and intention to work towards them motivate workers. Herzberg\'s theory states the opposite of satisfaction is no satisfaction (not dissatisfaction). Maslow\'s theory says unsatisfied needs motivate, not fulfilled ones.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Opposite of satisfaction is dissatisfaction.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'An adequately fulfilled need motivates individuals.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Intention to work towards a goal motivates workers.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Motivation of an individual is not affected by what others are rewarded.', 'is_correct' => 0],
                ]
            ],
            // Q71
            [
                'question_text' => 'All of the following are true about width of an interval in estimating true population parameter except?',
                'answer' => 'A. The larger the level of certainty, the narrower the width of an interval',
                'explanation' => 'The larger the level of certainty (confidence level), the wider the confidence interval. So statement A is false — it says the opposite. Statements B, C, and D are true.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The larger the level of certainty, the narrower the width of an interval', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The larger the level of certainty, the wider the width of an interval', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The smaller the level of certainty, the narrower the width of an interval', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The larger the standard error of the parameter, the wider the width of an interval', 'is_correct' => 0],
                    ['option_label' => 'e', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            // Q72
            [
                'question_text' => 'Assume the daily dietary habit of a person is maize and its product for long period of time, which nutrient will be highly deficient in his body?',
                'answer' => 'B. Niacin',
                'explanation' => 'Maize is deficient in niacin (vitamin B3) and its precursor tryptophan. A diet relying heavily on maize can lead to pellagra (niacin deficiency). Maize also lacks other nutrients, but niacin deficiency is the classic association.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Folate', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Niacin', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Thiamin', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Biotin', 'is_correct' => 0],
                ]
            ],
            // Q73
            [
                'question_text' => 'Ato Kebede is the head of a hospital emergency department. During a major accident, he gives clear and direct orders to his team without asking for input. He expects immediate compliance to ensure quick response and patient safety. Which type of leadership style is Ato Kebede demonstrating?',
                'answer' => 'B. Autocratic leadership',
                'explanation' => 'Autocratic leadership involves giving clear, direct orders without seeking input from team members and expecting immediate compliance. This style is effective in emergencies where quick decisions are needed. Democratic leadership involves input; laissez-faire is hands-off; transformational inspires through vision.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Democratic leadership', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Autocratic leadership', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Laissez-faire leadership', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Transformational leadership', 'is_correct' => 0],
                ]
            ],
            // Q74
            [
                'question_text' => 'From a societal perspective, which combination correctly classifies costs of diagnosis, travel to clinic, lost wages and emotional stress respectively',
                'answer' => 'A. Direct medical, Direct non-medical, Indirect, Intangible',
                'explanation' => 'Direct medical costs: diagnosis, treatment, medications. Direct non-medical costs: travel, food, lodging. Indirect costs: lost wages, productivity loss. Intangible costs: pain, suffering, emotional stress.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Direct medical, Direct non-medical, Indirect, Intangible', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Indirect, Direct medical, Direct non-medical, Intangible', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Direct medical, Indirect, Intangible, Direct non-medical', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Direct non-medical, Indirect, Direct medical, Intangible', 'is_correct' => 0],
                ]
            ],
            // Q75
            [
                'question_text' => 'From Bradford hill\'s criteria the one which is essential from the other',
                'answer' => 'D. Temporal relationship',
                'explanation' => 'Temporality (exposure precedes outcome) is the only essential criterion for establishing causation. Other Bradford Hill criteria (biological plausibility, consistency, dose-response) are supportive but not essential.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Biological plausibility', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Consistency', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Dose-response relation ship', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Temporal relationship', 'is_correct' => 1],
                ]
            ],
            // Q76
            [
                'question_text' => 'If a 10% rise in price leads to a 20% increase in quantity supplied, the price elasticity of supply (PES) is:',
                'answer' => 'C. 2.0',
                'explanation' => 'Price elasticity of supply = % change in quantity supplied / % change in price = 20% / 10% = 2.0. This indicates elastic supply.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '0.5', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '1.0', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '2.0', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '3.0', 'is_correct' => 0],
                ]
            ],
            // Q77
            [
                'question_text' => 'If a null hypothesis is rejected at the 0.05 level of significance for a two-tailed test, you',
                'answer' => 'B. will always reject it at the 90 percent level of confidence',
                'explanation' => 'If the null hypothesis is rejected at α = 0.05, the p-value is less than 0.05. Since 0.05 < 0.10, it will always be rejected at the 90% confidence level (α = 0.10). It may or may not be rejected at the 99% level (α = 0.01) depending on the exact p-value.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'will always reject it at the 99 percent level of confidence', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'will always reject it at the 90 percent level of confidence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'will always not reject it at the 99 percent level of confidence', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'will always not reject it at the 96 percent level of confidence', 'is_correct' => 0],
                    ['option_label' => 'e', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            // Q78
            [
                'question_text' => 'If most of the measurements in a data set are of approximately the similar magnitude except for a few measurements that are quite a bit larger, how would the mean and median of the data set compare and what shape would a histogram of the data set have?',
                'answer' => 'B. The mean would be larger than the median and the histogram would be skewed with a long right tail',
                'explanation' => 'When there are a few unusually large values (outliers to the right), the mean is pulled upward, making it larger than the median. The distribution is positively skewed (right-skewed) with a long right tail.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The mean would be smaller than the median and the histogram would be skewed with a long-left tail', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The mean would be larger than the median and the histogram would be skewed with a long right tail', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The mean would be larger than the median and the graph would be skewed with a long-left tail', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The mean would be smaller than the median and the histogram would be skewed with a long right tail', 'is_correct' => 0],
                    ['option_label' => 'e', 'option_text' => 'The mean would be equal to the median and the histogram would be symmetrical', 'is_correct' => 0],
                ]
            ],
            // Q79
            [
                'question_text' => 'If the total fixed cost of a health service is $10,000 and variable cost per unit is $5, the total cost for 3,000 units is:',
                'answer' => 'C. $25,000',
                'explanation' => 'Total cost = Fixed cost + (Variable cost per unit × Quantity) = $10,000 + ($5 × 3,000) = $10,000 + $15,000 = $25,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '$10,000', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '$15,000', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '$25,000', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '$20,000', 'is_correct' => 0],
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

        $totalQuestions = count($questions);
        $this->command->info("Successfully seeded {$totalQuestions} questions for Public Health Tir (HO) Exit Exam 2018 (Exam ID: {$examId}).");
    }
}
