<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComputerScienceCourseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Computer Science courses...');

        $dept = Department::firstOrCreate(
            ['name' => 'Computer Science'],
            ['abbreviation' => 'CoSc', 'college_id' => 1]
        );

        // A. Compulsory Computer Science Courses (29 courses)
        $compulsoryCourses = [
            ['code' => 'EmTe1012', 'name' => 'Introduction to Emerging Technologies', 'credit_hours' => 3],
            ['code' => 'CoSc1012', 'name' => 'Computer Programming', 'credit_hours' => 3],
            ['code' => 'CoSc2022', 'name' => 'Computer Organization and Architecture', 'credit_hours' => 3],
            ['code' => 'CoSc3025', 'name' => 'Microprocessor and Assembly Language Programming', 'credit_hours' => 3],
            ['code' => 'CoSc3023', 'name' => 'Operating Systems', 'credit_hours' => 3],
            ['code' => 'CoSc3026', 'name' => 'Real Time and Embedded Systems', 'credit_hours' => 3],
            ['code' => 'CoSc2032', 'name' => 'Data Communication and Computer Networks', 'credit_hours' => 3],
            ['code' => 'CoSc4036', 'name' => 'Network and System Administration', 'credit_hours' => 3],
            ['code' => 'CoSc3034', 'name' => 'Wireless Communication and Mobile Computing', 'credit_hours' => 3],
            ['code' => 'CoSc4035', 'name' => 'Computer Security', 'credit_hours' => 3],
            ['code' => 'CoSc4038', 'name' => 'Introduction to Distributed Systems', 'credit_hours' => 3],
            ['code' => 'CoSc2041', 'name' => 'Fundamentals of Database Systems', 'credit_hours' => 3],
            ['code' => 'CoSc2042', 'name' => 'Advanced Database Systems', 'credit_hours' => 3],
            ['code' => 'CoSc2051', 'name' => 'Object Oriented Programming', 'credit_hours' => 3],
            ['code' => 'CoSc3053', 'name' => 'Java Programming', 'credit_hours' => 3],
            ['code' => 'CoSc3061', 'name' => 'Software Engineering', 'credit_hours' => 3],
            ['code' => 'CoSc3072', 'name' => 'Computer Graphics', 'credit_hours' => 3],
            ['code' => 'CoSc4113', 'name' => 'Computer Vision and Image Processing', 'credit_hours' => 3],
            ['code' => 'CoSc3081', 'name' => 'Web Programming', 'credit_hours' => 4],
            ['code' => 'CoSc2092', 'name' => 'Data Structures and Algorithms', 'credit_hours' => 3],
            ['code' => 'CoSc3094', 'name' => 'Design and Analysis of Algorithms', 'credit_hours' => 3],
            ['code' => 'CoSc3101', 'name' => 'Automata and Complexity Theory', 'credit_hours' => 3],
            ['code' => 'CoSc4103', 'name' => 'Compiler Design', 'credit_hours' => 3],
            ['code' => 'CoSc3112', 'name' => 'Introduction to Artificial Intelligence', 'credit_hours' => 3],
            ['code' => 'CoSc3122', 'name' => 'Industrial Practice', 'credit_hours' => 2],
            ['code' => 'CoSc4123', 'name' => 'Research Methods in Computer Science', 'credit_hours' => 2],
            ['code' => 'CoSc4125', 'name' => 'Final Year Project I', 'credit_hours' => 3],
            ['code' => 'CoSc4126', 'name' => 'Final Year Project II', 'credit_hours' => 3],
            ['code' => 'CoSc4132', 'name' => 'Selected Topics in Computer Science', 'credit_hours' => 3],
        ];

        // B. Elective Computer Science Courses (8 courses)
        $electiveCourses = [
            ['code' => 'CoSc4055', 'name' => 'Event-Driven Programming', 'credit_hours' => 3],
            ['code' => 'CoSc4075', 'name' => 'Human Computer Interaction', 'credit_hours' => 3],
            ['code' => 'CoSc4077', 'name' => 'Multimedia', 'credit_hours' => 3],
            ['code' => 'CoSc4079', 'name' => 'Simulation and Modeling', 'credit_hours' => 3],
            ['code' => 'CoSc4083', 'name' => 'Mobile Application Development', 'credit_hours' => 3],
            ['code' => 'CoSc4112', 'name' => 'Introduction to Data Mining and Data Warehousing', 'credit_hours' => 3],
            ['code' => 'CoSc4114', 'name' => 'Introduction to Machine Learning', 'credit_hours' => 3],
            ['code' => 'CoSc4116', 'name' => 'Introduction to Natural Language Processing', 'credit_hours' => 3],
        ];

        // C. Supportive Courses (7 courses)
        $supportiveCourses = [
            ['code' => 'Math1011', 'name' => 'Mathematics for Natural Science', 'credit_hours' => 3],
            ['code' => 'Math1041', 'name' => 'Applied Mathematics I', 'credit_hours' => 3],
            ['code' => 'MATH2011', 'name' => 'Linear Algebra', 'credit_hours' => 3],
            ['code' => 'STAT2015', 'name' => 'Probability and Statistics', 'credit_hours' => 3],
            ['code' => 'EENG2041', 'name' => 'Digital Logic Design', 'credit_hours' => 3],
            ['code' => 'MATH2052', 'name' => 'Discrete Mathematics and Combinatorics', 'credit_hours' => 3],
            ['code' => 'MATH2082', 'name' => 'Numerical Analysis', 'credit_hours' => 3],
        ];

        // D. Common Courses (14 courses)
        $commonCourses = [
            ['code' => 'FLEn1011', 'name' => 'Communicative English Language Skills I', 'credit_hours' => 3],
            ['code' => 'Phys1011', 'name' => 'General Physics', 'credit_hours' => 3],
            ['code' => 'Psch1011', 'name' => 'General Psychology', 'credit_hours' => 3],
            ['code' => 'LoCT1011', 'name' => 'Critical Thinking', 'credit_hours' => 3],
            ['code' => 'SpSc1011', 'name' => 'Physical Fitness', 'credit_hours' => 0],
            ['code' => 'GeES1011', 'name' => 'Geography of Ethiopia and the Horn', 'credit_hours' => 3],
            ['code' => 'FLEn1012', 'name' => 'Communicative English Language Skills II', 'credit_hours' => 3],
            ['code' => 'Anth1012', 'name' => 'Social Anthropology', 'credit_hours' => 2],
            ['code' => 'Hist1012', 'name' => 'History of Ethiopia and the Horn', 'credit_hours' => 3],
            ['code' => 'MCiE1012', 'name' => 'Moral and Civic Education', 'credit_hours' => 2],
            ['code' => 'ECON2103', 'name' => 'Economics', 'credit_hours' => 3],
            ['code' => 'SINE2011', 'name' => 'Inclusion in Education and Development', 'credit_hours' => 2],
            ['code' => 'IRGI3021', 'name' => 'Global Trends', 'credit_hours' => 2],
            ['code' => 'MGMT4102', 'name' => 'Entrepreneurship & Business Development', 'credit_hours' => 3],
        ];

        $allCourses = array_merge($compulsoryCourses, $electiveCourses, $supportiveCourses, $commonCourses);

        foreach ($allCourses as $courseData) {
            $course = Course::updateOrCreate(
                ['code' => $courseData['code']],
                [
                    'name' => $courseData['name'],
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

        $this->command->info("Computer Science: " . count($allCourses) . " courses seeded successfully.");
    }
}
