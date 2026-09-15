<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LawBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Law Exit Exam Blueprint...');

        $deptName = 'Law';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor Degree in Law (LL.B)',
                'college_id' => 1,
                'exam_category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created department ' . $deptName . ' (id ' . $deptId . ').');
        } else {
            $deptId = $dept->id;
        }

        $blueprint = Blueprint::updateOrCreate(
            ['department_id' => $deptId],
            [
                'name' => 'Law National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Dr. Haile Andargie (Debre Markos University), Mr. Tolossa Bedada (Dila University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Private Law' => [
                'share' => 34,
                'courses' => [
                    'Law of Successions' => ['code' => 'LAWS-101', 'weight' => 4.2, 'general_objective' => 'Understand the basic justifications for the law of successions. Develop skills to oversee the devolution of succession and solve both succession-related cases. Characterize the social significance of disinheritance. Draft all will by fulfilling all the legal formalities. Properly follow succession law and pass a verdict.'],
                    'Family Law' => ['code' => 'LAWS-102', 'weight' => 4.2, 'general_objective' => 'Discuss the rationale behind protecting the family. Identify the mechanisms designed by law for the ascertainment of paternity. Examine the essential conditions for the validity of all forms of marriage. Resolve marriage related disputes. Appreciate proof of marriage and irregular union. Properly follow the rules of the family law. Draft marriage contract containing the basic elements.'],
                    'Law of Contracts' => ['code' => 'LAWS-103', 'weight' => 8.5, 'general_objective' => 'Explain the basic principles of law of contracts. Discuss the theoretical foundations, legal principles, rules and land mark cases. Analyze the types, sources and nature of obligations. Explain freedom of contract, equality of parties and sanctity of contract. Pinpoint the pre-contractual negations and their respective effects comparatively. Appraise strengths and weaknesses of the Law of contracts. Explain burden of proof, admissibility of evidence and the role of presumption of payment. Comprehend how the Ethiopian courts are interpreting contract rules. Draft different type of contract pursuant the rule of contracts.'],
                    'Law of Extra-contractual Liabilities' => ['code' => 'LAWS-104', 'weight' => 4.2, 'general_objective' => 'Understand the nature, principle, characteristics and non contractual liability law. Analyze the various types of damages by taking model court cases. Correlate the types of negligence and fault in Non-Contractual Liability Law. Behave in accordance with professional code of ethics. Dispose case of non contractual liability law. Resolve and flow case non-contractual liability law. Display the necessary competence in identifying the mode and extent of compensation for the various damages. Apply rule of non contractual liability law to protect constitutional right.'],
                    'General Property Law' => ['code' => 'LAWS-105', 'weight' => 5.7, 'general_objective' => 'Acquire knowledge of the relevant concepts, rules and principles governing property and property relationships. Instill in students the value and importance of the recognition and protection of private property to individuals in particular and to a state or a country in general. Demonstrate a problem solving approach to property cases. Appreciate and apply property law provisions. Advance skills to interpret and apply rules and principles in the analysis of real cases involving property and property relations. Advise clients, draft a contract that create, transfer and extinguish property rights.'],
                    'Law of Traders & Business Organization' => ['code' => 'LAWS-106', 'weight' => 7.1, 'general_objective' => 'Know the nature of law governing traders, civil and commercial business organizations. Concretely visualize the utility of each of these business organizations for which type of commercial undertaking. Prepare memorandum of understanding and article of association. Advise Clients on law of trade and business organization.'],
                ],
            ],
            'Public Law' => [
                'share' => 34,
                'courses' => [
                    'Constitutional Law' => ['code' => 'LAWS-107', 'weight' => 5.7, 'general_objective' => 'Abstract a set of paradigms from history with a view to discern the nature and attributes of state. Compare and contact the various forms of government. Identify basic doctrines and principles of constitutions. Discern the mode and scheme of division of power, separation of power, procedures of adopting, amending and Constitutional interpretation and appraise constitutional rights. Assess and follow the procedures of adopting and amending constitution.'],
                    'Criminal Law' => ['code' => 'LAWS-108', 'weight' => 8.8, 'general_objective' => 'Explain, describe and analyze the meaning, character, function, purpose and principles of criminal law. Develop the skills of constructing criminal liability. Obtain familiarity with the criminal elements of crimes against persons, property, and order; apply and follow apply principles and procedures derived from the Criminal law. Apply criminal law to protect the Constitutionally guaranteed of the rights.'],
                    'Tax Law' => ['code' => 'LAWS-109', 'weight' => 7.1, 'general_objective' => 'Acquaint students with the history, evolution, and development of Ethiopian tax system. Familiarize the concepts of Ethiopian income tax laws, VAT, TOT and other indirect taxes. Dispose cases relating to tax. Interpret the laws correctly and compassionately, provide reliable advice to clients (government and citizens), and use their knowledge and skills acquired in this course to adjust to situations and problems not directly contemplated in this course.'],
                    'Public International Law' => ['code' => 'LAWS-110', 'weight' => 7.1, 'general_objective' => 'Understand the nature, principle, characteristics of public international law. Able to identify both political and legal elements public international law and appraise the salient feature. Ground their legal arguments in one of the sources of international law. Advise, write and apply on issues of applicability of international law; appreciate the overlapping authority of domestic and international court. Make a synthesis on the application of international in domestic courts. Interpret and follow treaty provision to dispose cases involving actors of international law. Judge the current trends in the development of international institutional law.'],
                    'Human Rights Law' => ['code' => 'LAWS-111', 'weight' => 5.7, 'general_objective' => 'Advance understanding of the concept, nature and philosophical foundations of human rights; and explore the origin and development of human rights. Appreciate the relationship between human rights, culture and globalization. Comprehend and critically analyze international and domestic systems/mechanisms for the enforcement of human rights norms and advocate and defend human right. Appraise the substantive rights, institutions and procedure of enforcement at international, regional and national level. Assess available responses to gross violation of human rights. Follow the Ethiopian human rights system.'],
                ],
            ],
            'Laws of Procedure and Skills' => [
                'share' => 17,
                'courses' => [
                    'Law of Civil Procedure' => ['code' => 'LAWS-112', 'weight' => 8.6, 'general_objective' => 'Comprehend the very of purpose, significance of procedural rules, appreciate the normative framework, institutional structure of the Ethiopian judicial system and sufficiently outline and skillfully frame pleadings. Define civil procedure; describe its significance and state the purposes meant to be served thereby. Critically scrutinize and decide on who can/not/be joined in a particular civil litigation and articulate the legal effects of non- or mis joinder of same. Critically realize and thoroughly internalize the view that the rules of civil procedure should always be read and applied [enforced] to ensure the primary end sought to be achieved thereby. Assess and determine the appropriate legal tribunal to hear and render a binding decision on a law suit. Identify the types of representative suits, delineate the requirements thereto. Analyze produced of evidence, explain relevant rules and procedures for the normal application of all jurisdictions. Examine the essential conditions for and the types of interventions; explain the requirements for a third-party practice; and, prepare the general pleading rules. Understand the procedure to be followed during court of rendition, appellate court and court of cassation.'],
                    'Law of Criminal Procedure' => ['code' => 'LAWS-113', 'weight' => 4.2, 'general_objective' => 'Distinguish due process and crime control models of the criminal justice system and examine modern dispute resolution mechanisms from traditional perspectives. Understand and analyze the nature, structure, purposes, sources of criminal procedure rules, apply pre-trial, trial and post-trial procedures; differentiate among the adversarial, inquisitorial and Mixed systems of criminal procedure. Understand as well as analyze the roles and functions of all stakeholders in criminal proceedings.'],
                    'Law of evidence' => ['code' => 'LAWS-114', 'weight' => 4.2, 'general_objective' => 'Explain relevance and admissibility and detect demonstrative and documentary evidences. Determine up on whom burden of proof and persuasion lies in civil and criminal cases and the standard of proof required in each case. Conceptualize evidence and evidence laws as well as identify various situation in which proof without evidence is possible and the rational there to.'],
                ],
            ],
            'Miscellaneous Courses' => [
                'share' => 15,
                'courses' => [
                    'Employment Law' => ['code' => 'LAWS-115', 'weight' => 5.8, 'general_objective' => 'Identify historical development, forms and contents, of employment law and contract in Ethiopia. Scrutinize the items of minimum employment conditions and the legal status of collective agreements. Conceptualize essential definitional elements of employment relation and understand the historical development of labor law. Judge peculiar features of contract, concept of minimum working conditions special, categories of employees and the need for their special treatment. Explore and appraise organs for employment dispute resolution together with their respective jurisdictions. Accorded the available remedies to special categories of employees. Apply necessary procedures for collective bargaining, modalities for dispute resolution and analyze the role of employment law for economic and social development. Explain the concept of collective bargaining process, industrial action and the modalities of implementing it. Examine procedure of suspension the grounds thereto. Apply grounds for termination of employment contract and evaluate legal consequences for lawful and unlawful terminations, draft employment contract.'],
                    'Legal Ethics' => ['code' => 'LAWS-116', 'weight' => 4.2, 'general_objective' => 'Analyze the rules that govern legal professionals to distinguish ethical and unethical conduct. Make basic civil values like impartiality their personal conviction. Solve ethical disputes related to the legal profession, advise clients on legal profession ethics and apply ethical rules (codes of conduct) and principles to practical cases. Appraise ethical dilemmas like corruption, impartiality, etc. which may encounter legal professionals. Behave professionally and refrain from violating the code of conduct of legal professionals. Condemn anti-social ethical practices in general, particularly, corruption, fraud. Argue on the purposes and functions of ethics of the legal profession and understand confidential information.'],
                    'Jurisprudence' => ['code' => 'LAWS-117', 'weight' => 4.2, 'general_objective' => 'Understand the connection between legal theory, legal practice, law and other values like morality, justice, social norms and different school of thought. Examine the jurisprudential foundation for the choices made in drafting the Ethiopian constitution and other laws. Understand the justifications behind the principles of equality, liberty, affirmative action. Apply his/her knowledge in formulating and developing legal ideas and rules.'],
                ],
            ],
        ];

        foreach ($themesData as $themeName => $themeInfo) {
            $theme = BlueprintTheme::updateOrCreate(
                ['blueprint_id' => $blueprint->id, 'name' => $themeName],
                ['theme_share_percentage' => $themeInfo['share']]
            );

            foreach ($themeInfo['courses'] as $courseName => $info) {
                $course = Course::where('code', $info['code'])->first();
                if (! $course) {
                    $this->command->error("Course {$info['code']} not found, skipping.");
                    continue;
                }

                $bc = BlueprintCourse::updateOrCreate(
                    ['blueprint_theme_id' => $theme->id, 'course_id' => $course->id],
                    [
                        'weight_percentage' => $info['weight'],
                        'general_objective' => $info['general_objective'],
                    ]
                );

                // K: 85%, S: 11%, A: 4%
                $cognitive = round($info['weight'] * 0.85);
                $psychomotor = round($info['weight'] * 0.11);
                $affective = $info['weight'] - $cognitive - $psychomotor;

                BlueprintItemDistribution::updateOrCreate(
                    ['blueprint_course_id' => $bc->id],
                    [
                        'cognitive_items' => $cognitive,
                        'affective_items' => $affective,
                        'psychomotor_items' => $psychomotor,
                        'total_items' => $info['weight'],
                    ]
                );

                $this->command->info("    [{$themeName}] {$courseName}: {$info['weight']}% ({$cognitive}C + {$affective}A + {$psychomotor}P)");
            }
        }

        $this->command->info('Law Exit Exam Blueprint seeded successfully.');
    }
}