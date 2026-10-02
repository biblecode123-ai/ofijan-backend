<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComputerScienceSoftwareEngineeringSeeder extends Seeder
{
    public function run(): void
    {
        // Resolve Exit Exam category
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->where('topic_name', 'Exit Exam')->value('id');
        }
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'description' => 'University exit examinations',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Resolve Computer Science department
        $csDeptId = DB::table('departments')->where('topic_name', 'Computer Science')->whereNull('deleted_at')->value('id');
        if (!$csDeptId) {
            $csDeptId = DB::table('departments')->where('topic_name', 'Computer Science')->value('id');
        }
        if (!$csDeptId) {
            $csDeptId = DB::table('departments')->insertGetId([
                'name' => 'Computer Science',
                'abbreviation' => 'CS',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // Create or update exam record
        $examTitle = 'Computer Science Software Engineering Exam';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
            DB::table('exams')->where('id', $examId)->update([
                'category_id' => $categoryId,
                'department_id' => $csDeptId,
                'description' => 'Software Engineering concepts and practices.',
                'total_time' => 120,
                'is_active' => 1,
                'updated_at' => now(),
            ]);
        } else {
            $examId = DB::table('exams')->insertGetId([
                'exam_title' => $examTitle,
                'category_id' => $categoryId,
                'department_id' => $csDeptId,
                'description' => 'Software Engineering concepts and practices.',
                'total_time' => 120,
                'is_active' => 1,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Remove old questions for idempotency
        $existingQIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        if ($existingQIds->isNotEmpty()) {
            DB::table('exam_questions')->where('exam_id', $examId)->delete();
            DB::table('question_options')->whereIn('question_id', $existingQIds)->delete();
            DB::table('questions')->whereIn('id', $existingQIds)->delete();
        }

        $questions = [
            // 1
            [
                'question_text' => 'Which phase of the software development life cycle is responsible for gathering and analyzing user requirements?',
                'answer' => 'a',
                'explanation' => 'The analysis phase gathers and analyzes user requirements to understand what the software should accomplish.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Analysis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Design', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Development', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Testing', 'is_correct' => 0],
                ],
            ],
            // 2
            [
                'question_text' => 'Which design principle suggests that software components should have a single, well-defined responsibility?',
                'answer' => 'b',
                'explanation' => 'The Single Responsibility Principle within SOLID states that a component should have one reason to change.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => "DRY (Don't Repeat Yourself) principle", 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'SOLID principle', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => "KISS (Keep It Simple, Stupid) principle", 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => "YAGNI (You Ain't Gonna Need It) principle", 'is_correct' => 0],
                ],
            ],
            // 3
            [
                'question_text' => 'Which of the following is an agile development methodology?',
                'answer' => 'b',
                'explanation' => 'Scrum is an agile methodology emphasizing iterative development, collaboration, and self-organizing teams.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Waterfall model', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Scrum', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'V-model', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Spiral model', 'is_correct' => 0],
                ],
            ],
            // 4
            [
                'question_text' => 'Which software development approach involves breaking down a project into small, deliverable increments?',
                'answer' => 'b',
                'explanation' => 'Agile breaks projects into small increments called iterations or sprints.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Waterfall model', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Agile methodology', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Prototype model', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Spiral model', 'is_correct' => 0],
                ],
            ],
            // 5
            [
                'question_text' => 'Which software testing technique focuses on finding defects by executing the software without knowledge of its internal structure?',
                'answer' => 'b',
                'explanation' => 'Black-box testing examines functionality without knowledge of internal code structure.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'White-box testing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Black-box testing', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Integration testing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'System testing', 'is_correct' => 0],
                ],
            ],
            // 6
            [
                'question_text' => 'Which diagramming technique is used to visualize the behavior of a software system over time?',
                'answer' => 'c',
                'explanation' => 'Sequence diagrams show interactions between objects over time.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use case diagrams', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Class diagrams', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sequence diagrams', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'State machine diagrams', 'is_correct' => 0],
                ],
            ],
            // 7
            [
                'question_text' => 'Which software development methodology promotes adaptive planning, evolutionary development, and continuous improvement?',
                'answer' => 'b',
                'explanation' => 'Agile promotes adaptive planning and continuous improvement.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Waterfall model', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Agile methodology', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'V-model', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Spiral model', 'is_correct' => 0],
                ],
            ],
            // 8
            [
                'question_text' => 'Which technique is used to represent the flow of activities and decisions in a software system?',
                'answer' => 'b',
                'explanation' => 'Activity diagrams show the flow of activities and decisions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use case modeling', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Activity diagrams', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'State machine diagrams', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Component diagrams', 'is_correct' => 0],
                ],
            ],
            // 9
            [
                'question_text' => 'Which software development approach involves building a working version of the software system early in the development process?',
                'answer' => 'c',
                'explanation' => 'Prototyping builds an early working version to gather feedback.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Waterfall model', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Agile methodology', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prototype model', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Spiral model', 'is_correct' => 0],
                ],
            ],
            // 10
            [
                'question_text' => 'Which testing technique focuses on testing the interaction between different components or modules of a software system?',
                'answer' => 'b',
                'explanation' => 'Integration testing verifies interactions between components.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Unit testing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Integration testing', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'System testing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Regression testing', 'is_correct' => 0],
                ],
            ],
            // 11
            [
                'question_text' => 'Which design principle suggests that software entities should depend on abstractions, not on concrete implementations?',
                'answer' => 'b',
                'explanation' => 'The Dependency Inversion Principle states dependence on abstractions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'DRY principle', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'SOLID principle', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'KISS principle', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'YAGNI principle', 'is_correct' => 0],
                ],
            ],
            // 12
            [
                'question_text' => 'Which software development approach follows a linear, sequential flow from requirements gathering to testing and maintenance?',
                'answer' => 'a',
                'explanation' => 'Waterfall follows sequential phases.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Waterfall model', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Agile methodology', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prototype model', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Spiral model', 'is_correct' => 0],
                ],
            ],
            // 13
            [
                'question_text' => 'Which technique is used to estimate the size and complexity of a software project?',
                'answer' => 'c',
                'explanation' => 'Function point analysis estimates size based on functionality.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use case modeling', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Storyboarding', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Function point analysis', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Pair programming', 'is_correct' => 0],
                ],
            ],
            // 14
            [
                'question_text' => 'Which tool is used to track and manage software issues, bugs, and tasks throughout the development process?',
                'answer' => 'b',
                'explanation' => 'Jira is an issue tracking and project management tool.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Git', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Jira', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Jenkins', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Docker', 'is_correct' => 0],
                ],
            ],
            // 15
            [
                'question_text' => 'Which design principle suggests that software entities should be open for extension but closed for modification?',
                'answer' => 'b',
                'explanation' => 'The Open-Closed Principle states open for extension, closed for modification.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'DRY principle', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'SOLID principle', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'KISS principle', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'YAGNI principle', 'is_correct' => 0],
                ],
            ],
            // 16
            [
                'question_text' => 'Which technique is used to represent the static structure of a software system, including classes, relationships, and attributes?',
                'answer' => 'b',
                'explanation' => 'Class diagrams show static structure.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use case diagrams', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Class diagrams', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Sequence diagrams', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'State machine diagrams', 'is_correct' => 0],
                ],
            ],
            // 17
            [
                'question_text' => 'Which software development methodology involves regular and frequent communication between developers and stakeholders?',
                'answer' => 'b',
                'explanation' => 'Agile emphasizes frequent communication.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Waterfall model', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Agile methodology', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'V-model', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Spiral model', 'is_correct' => 0],
                ],
            ],
            // 18
            [
                'question_text' => 'Which technique is used to capture and document user requirements in a structured manner?',
                'answer' => 'a',
                'explanation' => 'Use case modeling captures user requirements via actors and goals.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Use case modeling', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Storyboarding', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Wireframing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pair programming', 'is_correct' => 0],
                ],
            ],
            // 19
            [
                'question_text' => 'Which testing technique focuses on retesting modified or affected parts of the software to ensure that changes do not introduce new defects?',
                'answer' => 'c',
                'explanation' => 'Regression testing retests after changes.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Unit testing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Integration testing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Regression testing', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'System testing', 'is_correct' => 0],
                ],
            ],
            // 20
            [
                'question_text' => 'Which tool is used to package an application and its dependencies into a container for easy deployment and scalability?',
                'answer' => 'd',
                'explanation' => 'Docker packages applications into containers.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Git', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Jira', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Jenkins', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Docker', 'is_correct' => 1],
                ],
            ],
            // 21
            [
                'question_text' => 'Which phase of the software development life cycle (SDLC) focuses on gathering and understanding user requirements?',
                'answer' => 'a',
                'explanation' => 'Analysis phase gathers and understands requirements.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Analysis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Design', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Implementation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Testing', 'is_correct' => 0],
                ],
            ],
            // 22
            [
                'question_text' => 'What is the primary goal of software design?',
                'answer' => 'c',
                'explanation' => 'Design translates requirements into a detailed plan.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To create a visually appealing user interface', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To optimize performance', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To translate user requirements into a detailed plan', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To develop and test individual components', 'is_correct' => 0],
                ],
            ],
            // 23
            [
                'question_text' => 'Which software development approach emphasizes frequent iterations, collaboration, and responsiveness to change?',
                'answer' => 'b',
                'explanation' => 'Agile emphasizes iterations, collaboration, and change responsiveness.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Waterfall model', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Agile methodology', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Spiral model', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'V-model', 'is_correct' => 0],
                ],
            ],
            // 24
            [
                'question_text' => 'What is the purpose of modularization in software design?',
                'answer' => 'c',
                'explanation' => 'Modularization facilitates code reuse and maintenance.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To improve readability', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To ensure efficient memory management', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To facilitate code reuse and maintenance', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To minimize defects', 'is_correct' => 0],
                ],
            ],
            // 25
            [
                'question_text' => 'Which type of testing aims to uncover defects in the interaction between different components of a software system?',
                'answer' => 'b',
                'explanation' => 'Integration testing focuses on component interactions.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Unit testing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Integration testing', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'System testing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Regression testing', 'is_correct' => 0],
                ],
            ],
            // 26
            [
                'question_text' => 'Which programming paradigm is based on the concept of objects and their interactions?',
                'answer' => 'c',
                'explanation' => 'OOP is based on objects encapsulating data and behavior.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Functional programming', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Procedural programming', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Object-oriented programming', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Event-driven programming', 'is_correct' => 0],
                ],
            ],
            // 27
            [
                'question_text' => 'What is the purpose of version control systems in software development?',
                'answer' => 'c',
                'explanation' => 'VCS tracks changes and enables collaboration.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To manage project schedules', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To facilitate collaboration', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To track and control changes to source code and files', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To automate testing and deployment', 'is_correct' => 0],
                ],
            ],
            // 28
            [
                'question_text' => 'Which software development methodology follows a sequential flow, with each phase being completed before moving to the next?',
                'answer' => 'a',
                'explanation' => 'Waterfall is sequential.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Waterfall model', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Agile methodology', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Spiral model', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'V-model', 'is_correct' => 0],
                ],
            ],
            // 29
            [
                'question_text' => 'What is the primary purpose of software documentation?',
                'answer' => 'c',
                'explanation' => 'Documentation aids maintenance and understanding.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To serve as a record of code authorship', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To provide instructions for end-users', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To assist in software maintenance and understanding', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To ensure compliance with coding standards', 'is_correct' => 0],
                ],
            ],
            // 30
            [
                'question_text' => 'Which software development approach involves building small, incremental releases of the software system?',
                'answer' => 'b',
                'explanation' => 'Agile builds small incremental releases.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Waterfall model', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Agile methodology', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Spiral model', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'V-model', 'is_correct' => 0],
                ],
            ],
            // 31
            [
                'question_text' => 'Which design principle advocates for designing software components that have a single responsibility?',
                'answer' => 'd',
                'explanation' => 'SRP states a component should have one reason to change.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Encapsulation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Inheritance', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Polymorphism', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Single Responsibility Principle', 'is_correct' => 1],
                ],
            ],
            // 32
            [
                'question_text' => 'Which design pattern is used to ensure that only one instance of a class is created throughout the system?',
                'answer' => 'a',
                'explanation' => 'Singleton ensures a single instance.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Singleton pattern', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Factory pattern', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Observer pattern', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Decorator pattern', 'is_correct' => 0],
                ],
            ],
            // 33
            [
                'question_text' => 'Which type of testing focuses on evaluating the behavior of a software system under normal operating conditions?',
                'answer' => 'c',
                'explanation' => 'Functional testing evaluates normal behavior against requirements.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Stress testing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Performance testing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Functional testing', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Usability testing', 'is_correct' => 0],
                ],
            ],
            // 34
            [
                'question_text' => 'Which programming paradigm promotes the use of data and avoids side effects?',
                'answer' => 'a',
                'explanation' => 'Functional programming avoids side effects and uses immutable data.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Functional programming', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Procedural programming', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Object-oriented programming', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Event-driven programming', 'is_correct' => 0],
                ],
            ],
            // 35
            [
                'question_text' => 'Which type of software maintenance involves making changes to a software system to adapt it to new environments or technologies?',
                'answer' => 'b',
                'explanation' => 'Adaptive maintenance adapts to new environments.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Corrective maintenance', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Adaptive maintenance', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Perfective maintenance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Preventive maintenance', 'is_correct' => 0],
                ],
            ],
            // 36
            [
                'question_text' => 'What is the purpose of usability testing in software development?',
                'answer' => 'b',
                'explanation' => 'Usability testing assesses user-friendliness.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To evaluate performance under stress', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To assess user-friendliness and ease of use', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'To verify compliance with requirements', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To identify and fix defects', 'is_correct' => 0],
                ],
            ],
            // 37
            [
                'question_text' => 'Which software development methodology involves iterative development cycles called sprints?',
                'answer' => 'b',
                'explanation' => 'Agile uses sprints.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Waterfall model', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Agile methodology', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Spiral model', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'V-model', 'is_correct' => 0],
                ],
            ],
            // 38
            [
                'question_text' => 'What is the primary purpose of code refactoring?',
                'answer' => 'c',
                'explanation' => 'Refactoring improves code structure without changing behavior.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To add new features', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To optimize performance', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To improve readability and maintainability', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To fix defects', 'is_correct' => 0],
                ],
            ],
            // 39
            [
                'question_text' => 'Which software development approach focuses on involving end-users in the development process through continuous feedback and collaboration?',
                'answer' => 'b',
                'explanation' => 'Agile involves continuous user feedback.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Waterfall model', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Agile methodology', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Spiral model', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'V-model', 'is_correct' => 0],
                ],
            ],
            // 40
            [
                'question_text' => 'Which type of testing involves running the entire software system in an environment that closely resembles the production environment?',
                'answer' => 'c',
                'explanation' => 'System testing runs the whole system in a production-like environment.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Unit testing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Integration testing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'System testing', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Regression testing', 'is_correct' => 0],
                ],
            ],
            // 41
            [
                'question_text' => 'What is a use case in use case modeling?',
                'answer' => 'c',
                'explanation' => 'A use case represents a sequence of activities to achieve a goal.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A description of a specific user interface design', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A step-by-step procedure for software installation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A sequence of activities performed by a user or system', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'A diagram that represents relationships between components', 'is_correct' => 0],
                ],
            ],
            // 42
            [
                'question_text' => 'What is an actor in use case modeling?',
                'answer' => 'b',
                'explanation' => 'An actor is an external entity interacting with the system.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A component that performs specific actions', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A person or another system that interacts with the software system', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'A diagram that represents flow of activities', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'A description of a specific user role', 'is_correct' => 0],
                ],
            ],
            // 43
            [
                'question_text' => 'What is the purpose of an include relationship between use cases?',
                'answer' => 'a',
                'explanation' => 'Include represents reuse of common steps.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To represent reuse of common steps', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'To represent optional steps', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To represent extension with additional steps', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To represent relationship between actors and use cases', 'is_correct' => 0],
                ],
            ],
            // 44
            [
                'question_text' => 'What is the purpose of an extend relationship between use cases?',
                'answer' => 'c',
                'explanation' => 'Extend represents optional additional functionality.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To represent reuse of common steps', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To represent optional steps', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To represent extension with additional steps', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To represent relationship between actors', 'is_correct' => 0],
                ],
            ],
            // 45
            [
                'question_text' => 'Which diagram is commonly used to visualize the relationships between actors and use cases in use case modeling?',
                'answer' => 'b',
                'explanation' => 'Use case diagrams show actors and use cases.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Class diagram', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Use case diagram', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Activity diagram', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sequence diagram', 'is_correct' => 0],
                ],
            ],
            // 46
            [
                'question_text' => 'What is the purpose of an abstract use case?',
                'answer' => 'd',
                'explanation' => 'Abstract use cases capture shared functionality.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To represent a use case that is not yet fully defined', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To represent a use case that is optional', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To represent a use case that cannot be accessed directly by an actor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To represent a use case that is reused by other use cases', 'is_correct' => 1],
                ],
            ],
            // 47
            [
                'question_text' => 'What is the purpose of an exception flow in a use case?',
                'answer' => 'a',
                'explanation' => 'Exception flow handles errors or exceptions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To represent an error or exceptional situation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'To represent an alternative path', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To represent termination', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To represent relationship between actors', 'is_correct' => 0],
                ],
            ],
            // 48
            [
                'question_text' => 'What is the primary goal of use case modeling?',
                'answer' => 'b',
                'explanation' => 'Use case modeling captures user requirements.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To define software architecture', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To identify and document user requirements', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'To design user interface', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To implement functionality', 'is_correct' => 0],
                ],
            ],
            // 49
            [
                'question_text' => 'What is an alternative flow in a use case?',
                'answer' => 'c',
                'explanation' => 'Alternative flow represents conditional variations.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A flowchart representation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'A flow that occurs in parallel', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A different sequence of steps based on conditions', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'A representation of relationships between use cases', 'is_correct' => 0],
                ],
            ],
            // 50
            [
                'question_text' => 'What is the purpose of a use case diagram?',
                'answer' => 'c',
                'explanation' => 'Use case diagrams show actor–use case relationships.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To describe behavior in detail', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To represent internal structure', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To visualize relationships between actors and use cases', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To represent flow of activities', 'is_correct' => 0],
                ],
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
                'points' => 1,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order++,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $opt['option_label'],
                    'option_text' => $opt['option_text'],
                    'is_correct' => $opt['is_correct'],
                ]);
            }
        }

        $this->command->info('Seeded Computer Science Software Engineering Exam with ' . count($questions) . ' questions.');
    }
}
?>

