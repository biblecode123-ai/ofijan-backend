<?php

namespace Database\Seeders;

use App\Models\College;
use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LawCourseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding LLB Law courses...');

        $college = College::firstOrCreate(['name' => 'Law College']);

        if (!$college || !$college->getKey()) {
            $this->command->error('Failed to create/find Law College. Skipping LawCourseSeeder.');
            return;
        }

        $dept = Department::updateOrCreate(
            ['name' => 'LLB Law'],
            ['abbreviation' => 'Law', 'college_id' => $college->id]
        );

        $courses = [
            ['code' => 'FLEn1011', 'name' => 'Communicative English Language Skills I', 'credit_hours' => 3],
            ['code' => 'Econ1011', 'name' => 'Introduction to Economics', 'credit_hours' => 3],
            ['code' => 'Psyc1011', 'name' => 'General Psychology', 'credit_hours' => 3],
            ['code' => 'Math1011', 'name' => 'Mathematics for Social Sciences', 'credit_hours' => 3],
            ['code' => 'LoCT1011', 'name' => 'Critical Thinking', 'credit_hours' => 3],
            ['code' => 'SpSc1011', 'name' => 'Physical Fitness', 'credit_hours' => 0],
            ['code' => 'GeES1011', 'name' => 'Geography of Ethiopia and the Horn', 'credit_hours' => 3],
            ['code' => 'FLEn1012', 'name' => 'Communicative English Language Skills II', 'credit_hours' => 3],
            ['code' => 'Anth1012', 'name' => 'Social Anthropology', 'credit_hours' => 2],
            ['code' => 'MGMT1012', 'name' => 'Entrepreneurship', 'credit_hours' => 3],
            ['code' => 'SNIE1012', 'name' => 'Inclusiveness', 'credit_hours' => 2],
            ['code' => 'EmTe1012', 'name' => 'Introduction to Emerging Technologies', 'credit_hours' => 3],
            ['code' => 'GITr1012', 'name' => 'Global Trends', 'credit_hours' => 2],
            ['code' => 'MCiE1012', 'name' => 'Moral and Civic Education', 'credit_hours' => 2],
            ['code' => 'Laws1012', 'name' => 'Introduction to Law and Ethiopian Legal System', 'credit_hours' => 3],
            ['code' => 'Laws2011', 'name' => 'Law of Persons', 'credit_hours' => 2],
            ['code' => 'Laws2012', 'name' => 'Legal History and Customary Law', 'credit_hours' => 3],
            ['code' => 'Laws2013', 'name' => 'Jurisprudence', 'credit_hours' => 3],
            ['code' => 'Laws2014', 'name' => 'Law of Contracts I', 'credit_hours' => 3],
            ['code' => 'Laws2015', 'name' => 'Constitutional Law', 'credit_hours' => 4],
            ['code' => 'Laws2021', 'name' => 'Family Law', 'credit_hours' => 3],
            ['code' => 'Laws2022', 'name' => 'Succession Law', 'credit_hours' => 3],
            ['code' => 'Laws2023', 'name' => 'Law of Contracts II', 'credit_hours' => 3],
            ['code' => 'Laws2024', 'name' => 'Criminal Law I', 'credit_hours' => 3],
            ['code' => 'Laws2025', 'name' => 'General Property Law', 'credit_hours' => 4],
            ['code' => 'Laws2026', 'name' => 'Legal Research Methodology', 'credit_hours' => 3],
            ['code' => 'Laws3031', 'name' => 'Land Law', 'credit_hours' => 2],
            ['code' => 'Laws3032', 'name' => 'Law of Extra Contractual Liability', 'credit_hours' => 3],
            ['code' => 'Laws3033', 'name' => 'Law of Special Contracts', 'credit_hours' => 4],
            ['code' => 'Laws3034', 'name' => 'Criminal Law II', 'credit_hours' => 3],
            ['code' => 'Laws3035', 'name' => 'Civil Procedure I', 'credit_hours' => 3],
            ['code' => 'Laws3036', 'name' => 'Law of Traders and Business Organization', 'credit_hours' => 5],
            ['code' => 'Laws3041', 'name' => 'Civil Procedure II', 'credit_hours' => 3],
            ['code' => 'Laws3042', 'name' => 'Criminal Procedure', 'credit_hours' => 3],
            ['code' => 'Laws3043', 'name' => 'Law of Evidence', 'credit_hours' => 3],
            ['code' => 'Laws3044', 'name' => 'Public International Law', 'credit_hours' => 5],
            ['code' => 'Laws3045', 'name' => 'Banking, Insurance and Negotiable Instruments', 'credit_hours' => 4],
            ['code' => 'Laws3046', 'name' => 'Federalism', 'credit_hours' => 2],
            ['code' => 'Laws4021', 'name' => 'Conflict of Laws', 'credit_hours' => 3],
            ['code' => 'Laws4022', 'name' => 'Tax Law', 'credit_hours' => 5],
            ['code' => 'Laws4023', 'name' => 'Intellectual Property Law', 'credit_hours' => 3],
            ['code' => 'Laws4024', 'name' => 'International Human Rights Law', 'credit_hours' => 4],
            ['code' => 'Laws4025', 'name' => 'International Humanitarian Law', 'credit_hours' => 2],
            ['code' => 'Laws4026', 'name' => 'Gender and the Law', 'credit_hours' => 2],
            ['code' => 'Laws4031', 'name' => 'Investment Law', 'credit_hours' => 3],
            ['code' => 'Laws4032', 'name' => 'International Trade Law', 'credit_hours' => 3],
            ['code' => 'Laws4033', 'name' => 'Employment Law', 'credit_hours' => 3],
            ['code' => 'Laws4034', 'name' => 'Senior Thesis', 'credit_hours' => 3],
            ['code' => 'Laws4035', 'name' => 'Environmental and Natural Resources Law', 'credit_hours' => 3],
            ['code' => 'Laws4036', 'name' => 'Introduction to Information Technology Law', 'credit_hours' => 2],
            ['code' => 'Laws5021', 'name' => 'Alternative Dispute Resolution', 'credit_hours' => 2],
            ['code' => 'Laws5022', 'name' => 'Legal Ethics', 'credit_hours' => 2],
            ['code' => 'Laws5023', 'name' => 'Pre-trial, Trial and Appellate Advocacy (Moot Court)', 'credit_hours' => 2],
            ['code' => 'Laws5025', 'name' => 'Legislative Drafting', 'credit_hours' => 2],
            ['code' => 'Laws5026', 'name' => 'Administrative Law', 'credit_hours' => 3],
            ['code' => 'Laws5031', 'name' => 'Exit Exam', 'credit_hours' => 5],
            ['code' => 'Laws5031*', 'name' => 'Externship', 'credit_hours' => 12],
            ['code' => 'Laws5041', 'name' => 'Construction Law', 'credit_hours' => 2],
            ['code' => 'Laws5042', 'name' => 'Administrative Contract', 'credit_hours' => 2],
            ['code' => 'Laws5043', 'name' => 'Law of Non-Profit Organizations', 'credit_hours' => 2],
            ['code' => 'Laws5044', 'name' => 'Micro-Finance and Public Enterprise', 'credit_hours' => 2],
            ['code' => 'Laws5045', 'name' => 'Criminology', 'credit_hours' => 2],
            ['code' => 'Laws5046', 'name' => 'Islamic Law', 'credit_hours' => 2],
            ['code' => 'Laws5047', 'name' => 'Law and Development', 'credit_hours' => 2],
            ['code' => 'Laws5048', 'name' => 'Military Law', 'credit_hours' => 2],
            ['code' => 'Laws5049', 'name' => 'Media Law', 'credit_hours' => 2],
            ['code' => 'Laws5050', 'name' => 'Electoral Law', 'credit_hours' => 2],
            ['code' => 'Laws5051', 'name' => 'Refugee Law', 'credit_hours' => 2],
            ['code' => 'Laws5052', 'name' => 'Maritime Law', 'credit_hours' => 2],
        ];

        foreach ($courses as $courseData) {
            $course = Course::updateOrCreate(
                ['name' => $courseData['name']],
                [
                    'code' => $courseData['code'],
                    'credit_hours' => $courseData['credit_hours'],
                    'is_active' => true,
                ]
            );

            DB::table('course_department')->updateOrInsert(
                ['course_id' => $course->id, 'department_id' => $dept->id],
                ['created_at' => now(), 'updated_at' => now()]
            );

            $this->command->info("  {$courseData['code']} - {$courseData['name']} ({$courseData['credit_hours']} cr)");
        }

        $this->command->info("LLB Law: " . count($courses) . " courses seeded successfully.");
    }
}
