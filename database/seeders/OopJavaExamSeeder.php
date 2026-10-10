<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OopJavaExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $jsonData = '{
  "title": "Object-Oriented Programming (Java) — 100 MCQs",
  "brand": "Ofijan Exams — Your Exam Companion",
  "schema_version": "1.0",
  "question_type": "multiple_choice",
  "questions": [
    {
      "question_number": 1,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "Which statement best describes object-oriented programming?",
      "options": [
        {"label": "A", "text": "A programming approach based only on mathematical calculations", "is_correct": false},
        {"label": "B", "text": "A programming approach that organizes software around objects containing data and behavior", "is_correct": true},
        {"label": "C", "text": "A programming approach that prohibits reusable code", "is_correct": false},
        {"label": "D", "text": "A programming approach that uses only global variables", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Object-oriented programming organizes programs around objects. Objects combine state, represented by data, with behavior, represented by methods.",
      "bloom_level": "Remembering",
      "marks": 1
    },
    {
      "question_number": 2,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "Which OOP principle protects an object\'s internal data and controls access to it?",
      "options": [
        {"label": "A", "text": "Inheritance", "is_correct": false},
        {"label": "B", "text": "Polymorphism", "is_correct": false},
        {"label": "C", "text": "Encapsulation", "is_correct": true},
        {"label": "D", "text": "Compilation", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "Encapsulation groups data and related methods in a class and controls access to internal state through access modifiers and methods.",
      "bloom_level": "Remembering",
      "marks": 1
    },
    {
      "question_number": 3,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "What is the main purpose of inheritance in Java?",
      "options": [
        {"label": "A", "text": "To allow a class to acquire and extend members from another class", "is_correct": true},
        {"label": "B", "text": "To prevent classes from sharing behavior", "is_correct": false},
        {"label": "C", "text": "To convert every object into a primitive value", "is_correct": false},
        {"label": "D", "text": "To remove all methods from a class", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "Inheritance allows a subclass to reuse and specialize accessible members of a superclass, reducing unnecessary duplication.",
      "bloom_level": "Remembering",
      "marks": 1
    },
    {
      "question_number": 4,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "Which file extension is normally used for a Java source file?",
      "options": [
        {"label": "A", "text": ".class", "is_correct": false},
        {"label": "B", "text": ".java", "is_correct": true},
        {"label": "C", "text": ".exe", "is_correct": false},
        {"label": "D", "text": ".html", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Java source code is normally stored in files ending with .java. The compiler typically produces bytecode in .class files.",
      "bloom_level": "Remembering",
      "marks": 1
    },
    {
      "question_number": 5,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "Which component executes Java bytecode?",
      "options": [
        {"label": "A", "text": "The Java source editor", "is_correct": false},
        {"label": "B", "text": "The package declaration", "is_correct": false},
        {"label": "C", "text": "The Java Virtual Machine (JVM)", "is_correct": true},
        {"label": "D", "text": "The import statement", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "The JVM loads and executes Java bytecode, providing a runtime environment that supports Java\'s platform-independent execution model.",
      "bloom_level": "Remembering",
      "marks": 1
    },
    {
      "question_number": 6,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "A class named Student contains a student\'s name and a method that displays it. Which OOP idea is demonstrated by grouping these together?",
      "options": [
        {"label": "A", "text": "Encapsulation", "is_correct": true},
        {"label": "B", "text": "Compilation failure", "is_correct": false},
        {"label": "C", "text": "Primitive conversion", "is_correct": false},
        {"label": "D", "text": "Package importing", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "A class groups related state and behavior. This is a central part of encapsulation, although access modifiers are also important for restricting access.",
      "bloom_level": "Understanding",
      "marks": 1
    },
    {
      "question_number": 7,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "Why is Java commonly described as platform-independent?",
      "options": [
        {"label": "A", "text": "Java programs never require an operating system", "is_correct": false},
        {"label": "B", "text": "Java bytecode can run on compatible JVM implementations on different platforms", "is_correct": true},
        {"label": "C", "text": "Java source code is automatically converted into every machine language before compilation", "is_correct": false},
        {"label": "D", "text": "Java programs can run only on the computer where they were written", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Java source is compiled into bytecode. A compatible JVM on each platform executes that bytecode, although platform-specific dependencies can still affect portability.",
      "bloom_level": "Understanding",
      "marks": 1
    },
    {
      "question_number": 8,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "A developer wants one method call to produce different behavior depending on the actual object. Which OOP concept supports this?",
      "options": [
        {"label": "A", "text": "File naming", "is_correct": false},
        {"label": "B", "text": "Polymorphism", "is_correct": true},
        {"label": "C", "text": "Primitive declaration", "is_correct": false},
        {"label": "D", "text": "Package installation", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Polymorphism allows a common interface or superclass reference to work with different object types whose implementations can behave differently.",
      "bloom_level": "Understanding",
      "marks": 1
    },
    {
      "question_number": 9,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "Which command normally compiles Hello.java into Java bytecode?",
      "options": [
        {"label": "A", "text": "java Hello.java", "is_correct": false},
        {"label": "B", "text": "javac Hello.java", "is_correct": true},
        {"label": "C", "text": "compile Hello", "is_correct": false},
        {"label": "D", "text": "jvm Hello.java", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "The javac compiler compiles Java source files. The java launcher is commonly used to run a compiled class or launch source-file mode in supported Java versions.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 10,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "Consider `int x = 7; int y = 2; System.out.println(x / y);`. What is printed?",
      "options": [
        {"label": "A", "text": "3.5", "is_correct": false},
        {"label": "B", "text": "3", "is_correct": true},
        {"label": "C", "text": "4", "is_correct": false},
        {"label": "D", "text": "2", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Both operands are integers, so Java performs integer division and discards the fractional part. The result is 3.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 11,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "A program compiles successfully but throws an exception while running. Which conclusion is correct?",
      "options": [
        {"label": "A", "text": "Compilation success guarantees that the program has no runtime errors", "is_correct": false},
        {"label": "B", "text": "The program can still fail during execution even after successful compilation", "is_correct": true},
        {"label": "C", "text": "The JVM was not needed to run the program", "is_correct": false},
        {"label": "D", "text": "Every runtime exception is detected by the compiler", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Compilation checks many language and type rules, but it cannot guarantee that all runtime conditions are safe. Runtime failures can still occur.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 12,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "A program uses the name `Student` for a class and `student1` for an object reference. Which interpretation is correct?",
      "options": [
        {"label": "A", "text": "Both names must represent the same object", "is_correct": false},
        {"label": "B", "text": "`Student` describes a class, while `student1` can refer to an instance", "is_correct": true},
        {"label": "C", "text": "`student1` must be a package", "is_correct": false},
        {"label": "D", "text": "A class cannot have instances", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A class defines a type and its members. An object is an instance of that class, and a reference variable can refer to that instance.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 13,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "A team repeatedly copies the same student-validation code into several unrelated methods. Which design change best reduces this duplication?",
      "options": [
        {"label": "A", "text": "Delete all validation", "is_correct": false},
        {"label": "B", "text": "Create a reusable method or suitable class for the shared validation", "is_correct": true},
        {"label": "C", "text": "Rename every variable", "is_correct": false},
        {"label": "D", "text": "Place all code inside the main method", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Extracting shared behavior into a well-designed method or class improves reuse and makes future corrections easier and more consistent.",
      "bloom_level": "Evaluating",
      "marks": 1
    },
    {
      "question_number": 14,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "A class must keep its balance field from being changed directly to a negative value. Which design is best?",
      "options": [
        {"label": "A", "text": "Declare the field public and allow unrestricted assignment", "is_correct": false},
        {"label": "B", "text": "Make the field private and provide methods that validate changes", "is_correct": true},
        {"label": "C", "text": "Remove the balance field", "is_correct": false},
        {"label": "D", "text": "Store the balance only in a comment", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Private state and validated methods help enforce class invariants. A setter or transaction method can reject invalid balance changes.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 15,
      "chapter": "Chapter 1: Introduction to OOP and Java",
      "question_text": "Which design best represents a reusable Java model for different kinds of employees?",
      "options": [
        {"label": "A", "text": "Create a separate unrelated program for every employee type", "is_correct": false},
        {"label": "B", "text": "Use a common Employee superclass and specialized subclasses where their behavior genuinely differs", "is_correct": true},
        {"label": "C", "text": "Put every employee\'s data into one unstructured string", "is_correct": false},
        {"label": "D", "text": "Use only static variables for every employee instance", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A common superclass can hold shared properties and behavior, while subclasses model meaningful differences. Composition may be preferable when the relationship is not truly an is-a relationship.",
      "bloom_level": "Creating",
      "marks": 1
    }
  ]
}';

        $data = json_decode($jsonData, true);

        DB::transaction(function () use ($data) {
            // Insert Exam
            $examId = DB::table('exams')->insertGetId([
                'exam_title' => $data['title'], // Changed 'title' to 'exam_title'
                'category_id' => 1, // Required field
                'exam_type' => 'normal', // Required field
                'total_time' => 60, // Required field
                'created_by' => 1, // Required field
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($data['questions'] as $q) {
                // Insert Question
                $questionId = DB::table('questions')->insertGetId([
                    'exam_id' => $examId,
                    'topic_id' => null, // topic_id set to null
                    'question_text' => $q['question_text'],
                    'explanation' => $q['explanation'],
                    'answer' => $q['correct_answer'], // Mapping correct_answer to answer column
                    'points' => $q['marks'], // Mapping marks to points column
                    'question_type' => 'multiple_choice',
                    'created_by' => 1, // Assuming a default user ID
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Insert Options
                foreach ($q['options'] as $o) {
                    DB::table('question_options')->insert([
                        'question_id' => $questionId,
                        'label' => $o['label'],
                        'text' => $o['text'],
                        'is_correct' => $o['is_correct'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });
    }
}
