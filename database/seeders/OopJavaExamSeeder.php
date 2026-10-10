<?php

require __DIR__ . '/../../bootstrap/app.php';

use Illuminate\Support\Facades\DB;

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
    },
    {
      "question_number": 16,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "What is a class in Java?",
      "options": [
        {"label": "A", "text": "A blueprint that defines fields, constructors, and methods for objects", "is_correct": true},
        {"label": "B", "text": "A variable that must contain an integer", "is_correct": false},
        {"label": "C", "text": "A command that starts the JVM", "is_correct": false},
        {"label": "D", "text": "A special type of package only", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "A class defines the structure and behavior of its instances through fields, constructors, methods, and other members.",
      "bloom_level": "Remembering",
      "marks": 1
    },
    {
      "question_number": 17,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "Which keyword is commonly used to create an instance of a class?",
      "options": [
        {"label": "A", "text": "class", "is_correct": false},
        {"label": "B", "text": "new", "is_correct": true},
        {"label": "C", "text": "this", "is_correct": false},
        {"label": "D", "text": "import", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "The `new` operator normally creates an object and invokes an appropriate constructor, returning a reference to the new instance.",
      "bloom_level": "Remembering",
      "marks": 1
    },
    {
      "question_number": 18,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "What is the main role of a constructor?",
      "options": [
        {"label": "A", "text": "To destroy an object manually", "is_correct": false},
        {"label": "B", "text": "To initialize a newly created object", "is_correct": true},
        {"label": "C", "text": "To import a package", "is_correct": false},
        {"label": "D", "text": "To convert a class into a package", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A constructor initializes an instance when it is created. Constructors have the class name and do not declare a return type.",
      "bloom_level": "Understanding",
      "marks": 1
    },
    {
      "question_number": 19,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "What does the `this` keyword usually refer to inside an instance method?",
      "options": [
        {"label": "A", "text": "The current object", "is_correct": true},
        {"label": "B", "text": "The parent package", "is_correct": false},
        {"label": "C", "text": "The JVM process", "is_correct": false},
        {"label": "D", "text": "The next object to be created", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "Within an instance context, `this` refers to the current object and is often used to distinguish fields from parameters with the same name.",
      "bloom_level": "Remembering",
      "marks": 1
    },
    {
      "question_number": 20,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "A Student class has `String name;`. What is the default value of this field if no constructor assigns it?",
      "options": [
        {"label": "A", "text": "An empty string", "is_correct": false},
        {"label": "B", "text": "\"Student\"", "is_correct": false},
        {"label": "C", "text": "null", "is_correct": true},
        {"label": "D", "text": "A compilation error in every case", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "Reference-type instance fields receive the default value `null`. Local variables do not receive automatic default values and must be definitely assigned before use.",
      "bloom_level": "Understanding",
      "marks": 1
    },
    {
      "question_number": 21,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "Which declaration correctly creates a Student object and stores its reference?",
      "options": [
        {"label": "A", "text": "Student = new student;", "is_correct": false},
        {"label": "B", "text": "Student s = new Student();", "is_correct": true},
        {"label": "C", "text": "new Student s();", "is_correct": false},
        {"label": "D", "text": "class s = Student();", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "The declaration specifies the reference type and variable name, then uses `new Student()` to create an instance through the matching constructor.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 22,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "What is printed by `class Box { int size; }` followed by `Box b = new Box(); System.out.println(b.size);`?",
      "options": [
        {"label": "A", "text": "null", "is_correct": false},
        {"label": "B", "text": "1", "is_correct": false},
        {"label": "C", "text": "A compilation error", "is_correct": false},
        {"label": "D", "text": "0", "is_correct": true}
      ],
      "correct_answer": "D",
      "explanation": "An instance field of primitive type `int` receives the default value zero when it is not explicitly initialized.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 23,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "Given `class Counter { int value; }`, what happens after `Counter a = new Counter(); Counter b = a; b.value = 8;`?",
      "options": [
        {"label": "A", "text": "Only b can see the value 8 because it owns a separate object", "is_correct": false},
        {"label": "B", "text": "The statement fails because object references cannot be copied", "is_correct": false},
        {"label": "C", "text": "Both a.value and b.value are 8 because both references point to the same object", "is_correct": true},
        {"label": "D", "text": "The object is automatically destroyed", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "Assigning one object reference to another copies the reference, not the object. Both variables refer to the same instance, so changes through either reference are visible through the other.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 24,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "Which constructor correctly initializes a Student object\'s name?",
      "options": [
        {"label": "A", "text": "Student(String name) { this.name = name; }", "is_correct": true},
        {"label": "B", "text": "void Student(String name) { name = this.name; }", "is_correct": false},
        {"label": "C", "text": "String Student(String name) { return name; }", "is_correct": false},
        {"label": "D", "text": "constructor Student(String name) { name = name; }", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "A constructor has the same name as the class and no return type. `this.name` refers to the field, while `name` refers to the parameter.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 25,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "A class has `private int age;`. Which method safely allows callers to read the value without directly exposing the field?",
      "options": [
        {"label": "A", "text": "public void age()", "is_correct": false},
        {"label": "B", "text": "public int getAge() { return age; }", "is_correct": true},
        {"label": "C", "text": "private int getAge() { return age; }", "is_correct": false},
        {"label": "D", "text": "public int setAge() { age = 0; }", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A public getter returns the private field\'s value while preserving control over direct field access. A setter, if needed, can separately validate changes.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 26,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "Consider `class Item { static int count = 0; Item() { count++; } }`. After `new Item(); new Item(); new Item();`, what is `Item.count`?",
      "options": [
        {"label": "A", "text": "0", "is_correct": false},
        {"label": "B", "text": "1", "is_correct": false},
        {"label": "C", "text": "3", "is_correct": true},
        {"label": "D", "text": "An error because static fields cannot change", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "A static field belongs to the class rather than to each instance. Each constructor call increments the same shared counter, so its value becomes 3.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 27,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "Which method declaration can be called as `MathHelper.square(4)` without creating a MathHelper object?",
      "options": [
        {"label": "A", "text": "public int square(int n)", "is_correct": false},
        {"label": "B", "text": "public static int square(int n)", "is_correct": true},
        {"label": "C", "text": "private void square()", "is_correct": false},
        {"label": "D", "text": "public MathHelper square(int n)", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A static method belongs to the class and can be called using the class name without an instance, provided it is accessible.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 28,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "What is printed by `class Test { int x = 2; void change(int x) { x = 9; } }` when `Test t = new Test(); t.change(5); System.out.println(t.x);` runs?",
      "options": [
        {"label": "A", "text": "5", "is_correct": false},
        {"label": "B", "text": "9", "is_correct": false},
        {"label": "C", "text": "0", "is_correct": false},
        {"label": "D", "text": "2", "is_correct": true}
      ],
      "correct_answer": "D",
      "explanation": "The parameter `x` is a local variable that shadows the field inside the method. Assigning to it does not change the instance field `t.x`.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 29,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "A class defines `Student() {}` and `Student(String name) {}`. Which statement is correct?",
      "options": [
        {"label": "A", "text": "The class has two overloaded constructors", "is_correct": true},
        {"label": "B", "text": "Java does not allow multiple constructors", "is_correct": false},
        {"label": "C", "text": "The second constructor must return String", "is_correct": false},
        {"label": "D", "text": "The constructors must have identical parameter lists", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "Constructors can be overloaded by providing different parameter lists. This allows objects to be initialized in different valid ways.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 30,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "Two objects are created with `Student a = new Student(); Student b = new Student();`. If the class has an instance field `int score`, what is true about that field?",
      "options": [
        {"label": "A", "text": "Both objects must share one instance field", "is_correct": false},
        {"label": "B", "text": "Each object has its own score field", "is_correct": true},
        {"label": "C", "text": "The field exists only in the JVM", "is_correct": false},
        {"label": "D", "text": "The field cannot be changed after creation", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Each instance has its own copy of a non-static instance field. A static field, by contrast, is shared at the class level.",
      "bloom_level": "Understanding",
      "marks": 1
    },
    {
      "question_number": 31,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "What happens when `Student s = null; System.out.println(s.name);` executes, assuming `name` is an instance field?",
      "options": [
        {"label": "A", "text": "It prints an empty string", "is_correct": false},
        {"label": "B", "text": "It prints the class name", "is_correct": false},
        {"label": "C", "text": "It throws a NullPointerException", "is_correct": true},
        {"label": "D", "text": "It creates a Student object automatically", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "The reference `s` does not point to an object. Accessing an instance field through a null reference throws a NullPointerException.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 32,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "A method assigns `this.name = name`, but the programmer instead writes `name = name`. Why does the field remain unchanged?",
      "options": [
        {"label": "A", "text": "Java does not allow parameters named name", "is_correct": false},
        {"label": "B", "text": "The assignment only assigns the parameter to itself", "is_correct": true},
        {"label": "C", "text": "All String fields are immutable and cannot be assigned", "is_correct": false},
        {"label": "D", "text": "The JVM ignores all assignments in methods", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "When the parameter and field have the same name, the unqualified name refers to the parameter in that scope. `this.name` is needed to refer explicitly to the instance field.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 33,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "A class has only `Student(String name)`. The code uses `new Student()`. What is the problem?",
      "options": [
        {"label": "A", "text": "Every constructor must have a String parameter", "is_correct": false},
        {"label": "B", "text": "Java automatically supplies a no-argument constructor even when another constructor exists", "is_correct": false},
        {"label": "C", "text": "No matching no-argument constructor is available", "is_correct": true},
        {"label": "D", "text": "Objects cannot be created from classes with constructors", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "Java provides a default no-argument constructor only when no constructor is declared. Once a parameterized constructor is declared, the programmer must define a no-argument constructor if needed.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 34,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "A developer stores a single user\'s name in a static field. After creating two User objects and assigning different names through them, both appear to have the same name. What best explains this?",
      "options": [
        {"label": "A", "text": "Static fields are shared by all instances of the class", "is_correct": true},
        {"label": "B", "text": "String values cannot differ between objects", "is_correct": false},
        {"label": "C", "text": "Constructors prevent separate objects from existing", "is_correct": false},
        {"label": "D", "text": "Every object reference points to the same instance automatically", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "A static field belongs to the class, so changing it through one instance changes the shared value seen through other instances. Per-user data should normally be an instance field.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 35,
      "chapter": "Chapter 2: Objects and Classes",
      "question_text": "Which design best ensures every BankAccount begins with a valid account number and nonnegative opening balance?",
      "options": [
        {"label": "A", "text": "Make all fields public and rely on callers to remember the rules", "is_correct": false},
        {"label": "B", "text": "Initialize required fields in a constructor and reject invalid input", "is_correct": true},
        {"label": "C", "text": "Use comments instead of validation", "is_correct": false},
        {"label": "D", "text": "Leave every field uninitialized forever", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A validating constructor can establish the object\'s required state at creation time. This helps preserve invariants and prevents invalid objects from being created.",
      "bloom_level": "Evaluating",
      "marks": 1
    },
    {
      "question_number": 36,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "Which keyword declares that one Java class inherits from another class?",
      "options": [
        {"label": "A", "text": "implements", "is_correct": false},
        {"label": "B", "text": "extends", "is_correct": true},
        {"label": "C", "text": "inherits", "is_correct": false},
        {"label": "D", "text": "superclass", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A class uses `extends` to inherit from another class. The `implements` keyword is used when a class implements an interface.",
      "bloom_level": "Remembering",
      "marks": 1
    },
    {
      "question_number": 37,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "What is method overriding?",
      "options": [
        {"label": "A", "text": "Declaring two constructors with different parameters", "is_correct": false},
        {"label": "B", "text": "Defining a compatible subclass instance method implementation for an inherited method", "is_correct": true},
        {"label": "C", "text": "Changing a local variable\'s value", "is_correct": false},
        {"label": "D", "text": "Importing a method from another package", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Overriding lets a subclass provide its own implementation of an inherited instance method, subject to Java\'s signature, visibility, and return-type rules.",
      "bloom_level": "Understanding",
      "marks": 1
    },
    {
      "question_number": 38,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "Which statement about Java class inheritance is correct?",
      "options": [
        {"label": "A", "text": "A class can directly extend several classes", "is_correct": false},
        {"label": "B", "text": "A class can directly extend one class and implement multiple interfaces", "is_correct": true},
        {"label": "C", "text": "A class cannot implement interfaces if it extends a class", "is_correct": false},
        {"label": "D", "text": "Every class must extend two classes", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Java does not support multiple inheritance of classes. A class may extend one class and implement multiple interfaces.",
      "bloom_level": "Understanding",
      "marks": 1
    },
    {
      "question_number": 39,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "Given `class Dog extends Animal`, which declaration creates a Dog object and stores it in an Animal reference?",
      "options": [
        {"label": "A", "text": "Dog d = new Animal();", "is_correct": false},
        {"label": "B", "text": "Animal a = new Dog();", "is_correct": true},
        {"label": "C", "text": "Animal a = Animal(Dog);", "is_correct": false},
        {"label": "D", "text": "Dog a = new Animal();", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A subclass object can be assigned to a superclass reference through upcasting. The reference type limits which members can be accessed directly, while overridden instance methods use the actual object\'s implementation.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 40,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "A superclass defines `void speak()`, and a subclass overrides it. What happens when `Animal a = new Dog(); a.speak();` executes?",
      "options": [
        {"label": "A", "text": "The superclass implementation must always run", "is_correct": false},
        {"label": "B", "text": "The subclass implementation runs if Dog overrides speak()", "is_correct": true},
        {"label": "C", "text": "The code cannot compile because upcasting is forbidden", "is_correct": false},
        {"label": "D", "text": "The method is selected based only on the variable name a", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Overridden instance methods use dynamic dispatch. The actual object\'s class determines the implementation invoked at runtime.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 41,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "Which call invokes a superclass constructor from a subclass constructor?",
      "options": [
        {"label": "A", "text": "parent()", "is_correct": false},
        {"label": "B", "text": "super()", "is_correct": true},
        {"label": "C", "text": "this.super()", "is_correct": false},
        {"label": "D", "text": "extends()", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "`super()` invokes the superclass constructor. When explicitly used, it must appear as the first statement in a traditional constructor body.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 42,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "Which annotation is commonly used to tell the compiler that a method is intended to override an inherited method?",
      "options": [
        {"label": "A", "text": "@InheritedMethod", "is_correct": false},
        {"label": "B", "text": "@Override", "is_correct": true},
        {"label": "C", "text": "@Extend", "is_correct": false},
        {"label": "D", "text": "@Polymorphic", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "`@Override` enables the compiler to check that the method actually overrides or implements a compatible inherited method, helping catch signature mistakes.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 43,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "An abstract class named Shape declares `abstract double area();`. What must a concrete subclass do?",
      "options": [
        {"label": "A", "text": "Ignore area() in all circumstances", "is_correct": false},
        {"label": "B", "text": "Implement area() or remain abstract itself", "is_correct": true},
        {"label": "C", "text": "Change area() into a constructor", "is_correct": false},
        {"label": "D", "text": "Declare every field public", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A concrete subclass must implement inherited abstract methods unless they are already implemented higher in the hierarchy. An abstract subclass can leave them unimplemented.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 44,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "Given `class A { void show() { System.out.print(\"A\"); } }` and `class B extends A { void show() { System.out.print(\"B\"); } }`, what does `A x = new B(); x.show();` print?",
      "options": [
        {"label": "A", "text": "A", "is_correct": false},
        {"label": "B", "text": "B", "is_correct": true},
        {"label": "C", "text": "AB", "is_correct": false},
        {"label": "D", "text": "Nothing", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "The actual object is an instance of B, so the overridden method in B executes at runtime.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 45,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "Which declaration is a valid example of method overloading?",
      "options": [
        {"label": "A", "text": "int add(int a, int b) and double add(double a, double b)", "is_correct": true},
        {"label": "B", "text": "int add(int a) and double add(int a) in the same class", "is_correct": false},
        {"label": "C", "text": "void run() and int run() differing only by return type", "is_correct": false},
        {"label": "D", "text": "Two methods with identical names and identical parameter types", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "Overloaded methods must have different parameter lists. Changing only the return type does not create a valid overload.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 46,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "What is the result of `Object obj = \"Java\"; System.out.println(obj instanceof String);`?",
      "options": [
        {"label": "A", "text": "false", "is_correct": false},
        {"label": "B", "text": "true", "is_correct": true},
        {"label": "C", "text": "null", "is_correct": false},
        {"label": "D", "text": "A compilation error", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "The object referenced by `obj` is a String, so the `instanceof` test evaluates to true.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 47,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "Which statement correctly describes an abstract class?",
      "options": [
        {"label": "A", "text": "It can never contain implemented methods", "is_correct": false},
        {"label": "B", "text": "It cannot be instantiated directly and may contain abstract and implemented methods", "is_correct": true},
        {"label": "C", "text": "It must contain only static methods", "is_correct": false},
        {"label": "D", "text": "It cannot have constructors", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Abstract classes cannot be instantiated directly, but they can have constructors, fields, concrete methods, and abstract methods.",
      "bloom_level": "Understanding",
      "marks": 1
    },
    {
      "question_number": 48,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "A method accepts a `Shape` parameter. Why is it useful to pass Circle and Rectangle objects to it?",
      "options": [
        {"label": "A", "text": "Java automatically changes every shape into a String", "is_correct": false},
        {"label": "B", "text": "The method can only accept objects whose class name is exactly Shape", "is_correct": false},
        {"label": "C", "text": "Polymorphism allows different Shape subclasses to be processed through a common type", "is_correct": true},
        {"label": "D", "text": "Subclasses cannot define their own behavior", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "A common superclass or interface lets a method accept multiple implementations while allowing overridden behavior to vary by actual object type.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 49,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "A subclass attempts to override a `final` instance method. What is the outcome?",
      "options": [
        {"label": "A", "text": "The override is always accepted", "is_correct": false},
        {"label": "B", "text": "The method becomes abstract automatically", "is_correct": false},
        {"label": "C", "text": "The compiler rejects the attempted override", "is_correct": true},
        {"label": "D", "text": "The method is converted into a constructor", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "A final method cannot be overridden by a subclass. The `final` modifier prevents subclasses from replacing that method implementation.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 50,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "Consider `class Parent { static void show() { System.out.print(\"P\"); } }` and `class Child extends Parent { static void show() { System.out.print(\"C\"); } }`. What does `Parent p = new Child(); p.show();` print?",
      "options": [
        {"label": "A", "text": "P", "is_correct": true},
        {"label": "B", "text": "C", "is_correct": false},
        {"label": "C", "text": "PC", "is_correct": false},
        {"label": "D", "text": "A compilation error", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "Static methods are hidden rather than overridden and are selected using the reference\'s compile-time type. Here, `p` has type Parent, so Parent.show() is invoked.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 51,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "A subclass constructor does not explicitly call `super(...)`, and the superclass has no accessible no-argument constructor. What happens?",
      "options": [
        {"label": "A", "text": "Java always invents a matching superclass constructor", "is_correct": false},
        {"label": "B", "text": "The subclass constructor cannot compile because the implicit super() call cannot be resolved", "is_correct": true},
        {"label": "C", "text": "The subclass automatically becomes an interface", "is_correct": false},
        {"label": "D", "text": "The superclass is skipped during object creation", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "If no explicit constructor invocation is provided, Java normally inserts a no-argument superclass constructor call. If no accessible matching constructor exists, compilation fails.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 52,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "A programmer writes `Animal a = new Dog(); Dog d = (Dog) a;`. Why is this cast valid at runtime?",
      "options": [
        {"label": "A", "text": "All Animal references are automatically Dogs", "is_correct": false},
        {"label": "B", "text": "The actual object referenced by a is a Dog", "is_correct": true},
        {"label": "C", "text": "Casting changes the original object into a different object", "is_correct": false},
        {"label": "D", "text": "Java ignores class compatibility during casts", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "The reference can be downcast successfully because the actual object is a Dog. A similar cast would throw ClassCastException if the actual object were another incompatible Animal subclass.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 53,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "A subclass declares a method with the same name as a superclass method but changes the parameter types. Which is the most accurate description?",
      "options": [
        {"label": "A", "text": "It necessarily overrides the superclass method", "is_correct": false},
        {"label": "B", "text": "It is always illegal in Java", "is_correct": false},
        {"label": "C", "text": "It may overload the method rather than override it", "is_correct": true},
        {"label": "D", "text": "It automatically becomes a constructor", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "Overriding requires a compatible method signature. Changing parameter types creates a different overload, although the exact rules depend on the inherited method and declarations.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 54,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "A developer uses inheritance between classes that are not meaningfully related by an is-a relationship. What is the main design concern?",
      "options": [
        {"label": "A", "text": "Inheritance is always required for code reuse", "is_correct": false},
        {"label": "B", "text": "The hierarchy may misrepresent the domain and make the design harder to maintain", "is_correct": true},
        {"label": "C", "text": "Java does not permit classes to have methods", "is_correct": false},
        {"label": "D", "text": "The JVM cannot execute subclasses", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Inheritance should model a valid substitutable relationship. Composition or delegation is often more appropriate when a class merely uses another class\'s behavior.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 55,
      "chapter": "Chapter 3: Inheritance and Polymorphism",
      "question_text": "A system needs a common operation `calculatePay()` for salaried and hourly employees, but each calculation differs. Which design best supports this?",
      "options": [
        {"label": "A", "text": "Duplicate all employee-processing code in unrelated programs", "is_correct": false},
        {"label": "B", "text": "Make calculatePay() private in every class and call it from nowhere", "is_correct": false},
        {"label": "C", "text": "Use a shared Employee abstraction and override calculatePay() in suitable concrete subclasses", "is_correct": true},
        {"label": "D", "text": "Store the calculation as a comment", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "A common abstraction defines the shared operation, while each concrete employee type supplies its own calculation. This enables polymorphic processing and reduces duplicated control flow.",
      "bloom_level": "Creating",
      "marks": 1
    },
    {
      "question_number": 56,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "What is an exception in Java?",
      "options": [
        {"label": "A", "text": "A problem or event that disrupts the normal flow of program execution", "is_correct": true},
        {"label": "B", "text": "A type of package declaration", "is_correct": false},
        {"label": "C", "text": "A method that must always return an integer", "is_correct": false},
        {"label": "D", "text": "A command that creates objects", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "An exception represents an abnormal condition during execution. Java provides mechanisms to throw, catch, propagate, and handle exceptions.",
      "bloom_level": "Remembering",
      "marks": 1
    },
    {
      "question_number": 57,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "Which block contains code that handles an exception thrown from a corresponding try block?",
      "options": [
        {"label": "A", "text": "import", "is_correct": false},
        {"label": "B", "text": "catch", "is_correct": true},
        {"label": "C", "text": "package", "is_correct": false},
        {"label": "D", "text": "extends", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A catch block handles exceptions matching its declared type, subject to Java\'s catch ordering and exception compatibility rules.",
      "bloom_level": "Understanding",
      "marks": 1
    },
    {
      "question_number": 58,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "Which keyword explicitly signals that an exception should be thrown?",
      "options": [
        {"label": "A", "text": "throws", "is_correct": false},
        {"label": "B", "text": "catch", "is_correct": false},
        {"label": "C", "text": "throw", "is_correct": true},
        {"label": "D", "text": "finally", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "`throw` is used with an exception object to throw it. `throws` appears in a method or constructor declaration to specify exception types that may be propagated.",
      "bloom_level": "Remembering",
      "marks": 1
    },
    {
      "question_number": 59,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "Which exception is commonly thrown when code attempts to divide an integer by zero?",
      "options": [
        {"label": "A", "text": "IOException", "is_correct": false},
        {"label": "B", "text": "ArithmeticException", "is_correct": true},
        {"label": "C", "text": "ClassNotFoundException", "is_correct": false},
        {"label": "D", "text": "InterruptedException", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Integer division by zero throws ArithmeticException. Floating-point division by zero follows different rules and can produce infinity or NaN.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 60,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "Which statement about a finally block is generally correct?",
      "options": [
        {"label": "A", "text": "It runs only when no exception occurs", "is_correct": false},
        {"label": "B", "text": "It normally executes whether or not an exception occurs, subject to abrupt JVM termination and other exceptional circumstances", "is_correct": true},
        {"label": "C", "text": "It replaces the try block", "is_correct": false},
        {"label": "D", "text": "It can never be used with try-catch", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A finally block is intended for cleanup and normally runs after the try/catch processing. It is not guaranteed if the JVM terminates abruptly, for example.",
      "bloom_level": "Understanding",
      "marks": 1
    },
    {
      "question_number": 61,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "What is printed by `try { System.out.print(\"A\"); } finally { System.out.print(\"B\"); }`?",
      "options": [
        {"label": "A", "text": "A", "is_correct": false},
        {"label": "B", "text": "B", "is_correct": false},
        {"label": "C", "text": "AB", "is_correct": true},
        {"label": "D", "text": "Nothing", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "The try block prints A, then the finally block normally executes and prints B, producing AB.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 62,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "Which declaration correctly indicates that a method may propagate IOException?",
      "options": [
        {"label": "A", "text": "void read() throw IOException", "is_correct": false},
        {"label": "B", "text": "void read() catch IOException", "is_correct": false},
        {"label": "C", "text": "void read() throws IOException", "is_correct": true},
        {"label": "D", "text": "void read() finally IOException", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "The `throws` clause declares exception types that the method may propagate. The caller must handle or declare checked exceptions such as IOException.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 63,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "Which exception category includes NullPointerException and ArithmeticException?",
      "options": [
        {"label": "A", "text": "Checked exceptions only", "is_correct": false},
        {"label": "B", "text": "RuntimeException and its subclasses", "is_correct": true},
        {"label": "C", "text": "Errors only", "is_correct": false},
        {"label": "D", "text": "IOException subclasses only", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "NullPointerException and ArithmeticException are unchecked exceptions because they are subclasses of RuntimeException.",
      "bloom_level": "Remembering",
      "marks": 1
    },
    {
      "question_number": 64,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "What is the result of `Object obj = \"Java\"; System.out.println(obj instanceof String);`?",
      "options": [
        {"label": "A", "text": "false", "is_correct": false},
        {"label": "B", "text": "true", "is_correct": true},
        {"label": "C", "text": "null", "is_correct": false},
        {"label": "D", "text": "A compilation error", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "The object referenced by `obj` is a String, so the `instanceof` test evaluates to true.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 65,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "Given `try { int x = 10 / 0; } catch (ArithmeticException e) { System.out.print(\"Error\"); }`, what is printed?",
      "options": [
        {"label": "A", "text": "10", "is_correct": false},
        {"label": "B", "text": "0", "is_correct": false},
        {"label": "C", "text": "Error", "is_correct": true},
        {"label": "D", "text": "Nothing", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "Integer division by zero throws ArithmeticException. The matching catch block handles it and prints Error.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 66,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "Why must a catch block for Exception normally appear after a catch block for IOException?",
      "options": [
        {"label": "A", "text": "Because IOException is more general than Exception", "is_correct": false},
        {"label": "B", "text": "Because a broad catch placed first would make the later IOException catch unreachable", "is_correct": true},
        {"label": "C", "text": "Because Java permits only one catch block", "is_correct": false},
        {"label": "D", "text": "Because Exception is not a Java type", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Catch blocks are checked in order. A catch for Exception already matches IOException, so a later IOException catch would be unreachable.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 67,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "A program catches NullPointerException and continues without logging or correcting the problem. What is the main risk?",
      "options": [
        {"label": "A", "text": "The exception automatically becomes a checked exception", "is_correct": false},
        {"label": "B", "text": "The program may hide a defect and continue with invalid state", "is_correct": true},
        {"label": "C", "text": "The catch block deletes the JVM", "is_correct": false},
        {"label": "D", "text": "Java stops supporting objects", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Catching an exception without handling the underlying condition can hide bugs and allow later code to operate on invalid assumptions. Handle it meaningfully or propagate it.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 68,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "A method catches IOException, prints a message, and then returns a success result even though the file was not read. What is the design flaw?",
      "options": [
        {"label": "A", "text": "The method uses too many classes", "is_correct": false},
        {"label": "B", "text": "The method reports success despite a failed operation", "is_correct": true},
        {"label": "C", "text": "IOException cannot be caught", "is_correct": false},
        {"label": "D", "text": "Every method must return void", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Error handling should preserve truthful outcomes. The method should report failure, return an appropriate result, or propagate the exception rather than falsely signaling success.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 69,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "A custom exception should represent an invalid course registration and must be checked by the compiler. What should it extend?",
      "options": [
        {"label": "A", "text": "RuntimeException", "is_correct": false},
        {"label": "B", "text": "Error", "is_correct": false},
        {"label": "C", "text": "Exception", "is_correct": true},
        {"label": "D", "text": "String", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "A custom exception that extends Exception but not RuntimeException is checked. Callers must catch it or declare it in a throws clause.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 70,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "What is the difference between `throw new IOException()` and `throws IOException` in a method declaration?",
      "options": [
        {"label": "A", "text": "They mean exactly the same thing", "is_correct": false},
        {"label": "B", "text": "`throw` throws an exception object; `throws` declares possible propagation", "is_correct": true},
        {"label": "C", "text": "`throws` handles an exception immediately", "is_correct": false},
        {"label": "D", "text": "`throw` can only be used in a package declaration", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "`throw` is an executable statement that throws an exception instance. `throws` is part of a method or constructor signature and declares exception types that may propagate.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 71,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "A catch block handles Exception before a catch block handles FileNotFoundException. Why does the compiler reject the latter catch?",
      "options": [
        {"label": "A", "text": "FileNotFoundException is not related to file operations", "is_correct": false},
        {"label": "B", "text": "The earlier Exception catch already catches FileNotFoundException, making the later catch unreachable", "is_correct": true},
        {"label": "C", "text": "FileNotFoundException is a primitive type", "is_correct": false},
        {"label": "D", "text": "Java requires catch blocks to be alphabetized", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "FileNotFoundException is a subclass of IOException, which is a subclass of Exception. A broad Exception catch must not precede a narrower catch that it would subsume.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 72,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "A method divides two integers and should reject a zero divisor with a meaningful error. Which approach is best?",
      "options": [
        {"label": "A", "text": "Check whether the divisor is zero and throw or report an appropriate exception before dividing", "is_correct": true},
        {"label": "B", "text": "Ignore the divisor and always return zero", "is_correct": false},
        {"label": "C", "text": "Catch every Throwable and return an arbitrary value", "is_correct": false},
        {"label": "D", "text": "Delete the division operation", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "Explicit validation gives the method control over how invalid input is reported. ArithmeticException can also occur naturally for integer division by zero, but a deliberate check can make the contract clearer.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 73,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "A method catches an exception and rethrows the same exception using `throw e;`. What is the likely effect?",
      "options": [
        {"label": "A", "text": "The exception is automatically deleted", "is_correct": false},
        {"label": "B", "text": "The exception can propagate to a caller unless another surrounding handler catches it", "is_correct": true},
        {"label": "C", "text": "The method must become static", "is_correct": false},
        {"label": "D", "text": "The exception becomes a String", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Rethrowing an exception allows a higher-level caller to handle it. If the method does not handle it completely, its signature and surrounding context must satisfy Java\'s exception rules.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 74,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "A resource must be closed even if processing throws an exception. Which implementation is usually clearest?",
      "options": [
        {"label": "A", "text": "Use try-with-resources for an AutoCloseable resource", "is_correct": true},
        {"label": "B", "text": "Never close the resource", "is_correct": false},
        {"label": "C", "text": "Close it only when processing succeeds", "is_correct": false},
        {"label": "D", "text": "Put the resource name in a comment", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "Try-with-resources automatically closes the resource when the statement ends and also handles cleanup when the body throws an exception.",
      "bloom_level": "Evaluating",
      "marks": 1
    },
    {
      "question_number": 75,
      "chapter": "Chapter 4: Exception Handling",
      "question_text": "A registration service must reject invalid input, report useful errors, and preserve the original cause when wrapping a lower-level failure. Which design is best?",
      "options": [
        {"label": "A", "text": "Catch every error and silently continue", "is_correct": false},
        {"label": "B", "text": "Use meaningful validation and domain exceptions, and preserve the cause when wrapping exceptions", "is_correct": true},
        {"label": "C", "text": "Return success for every request", "is_correct": false},
        {"label": "D", "text": "Remove all exception handling and validation", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Good exception design communicates the failure clearly, prevents invalid state, and retains diagnostic information through exception chaining when a lower-level error is wrapped.",
      "bloom_level": "Creating",
      "marks": 1
    },
    {
      "question_number": 76,
      "chapter": "Chapter 5: Packages",
      "question_text": "What is a main purpose of Java packages?",
      "options": [
        {"label": "A", "text": "To group related types and help organize namespaces and access", "is_correct": true},
        {"label": "B", "text": "To make every class public automatically", "is_correct": false},
        {"label": "C", "text": "To replace constructors", "is_correct": false},
        {"label": "D", "text": "To prevent all code reuse", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "Packages organize related classes and interfaces, help avoid naming conflicts, and affect access control for package-private members.",
      "bloom_level": "Understanding",
      "marks": 1
    },
    {
      "question_number": 77,
      "chapter": "Chapter 5: Packages",
      "question_text": "Which statement imports the ArrayList type from Java\'s collections framework?",
      "options": [
        {"label": "A", "text": "include java.util.ArrayList;", "is_correct": false},
        {"label": "B", "text": "import java.util.ArrayList;", "is_correct": true},
        {"label": "C", "text": "package java.util.ArrayList;", "is_correct": false},
        {"label": "D", "text": "using java.util.ArrayList;", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "The import declaration lets code refer to ArrayList by its simple name instead of writing its fully qualified name each time.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 78,
      "chapter": "Chapter 5: Packages",
      "question_text": "Which is a valid package declaration for a class belonging to the staff subpackage of college?",
      "options": [
        {"label": "A", "text": "import college.staff;", "is_correct": false},
        {"label": "B", "text": "package college.staff;", "is_correct": true},
        {"label": "C", "text": "package college/staff;", "is_correct": false},
        {"label": "D", "text": "package college:staff;", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Java package names use dot-separated identifiers. The package declaration, when present, appears before import declarations and type declarations.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 79,
      "chapter": "Chapter 5: Packages",
      "question_text": "Which import allows code to refer to `sqrt(25)` without writing `Math.sqrt(25)`?",
      "options": [
        {"label": "A", "text": "import java.lang.Math.sqrt;", "is_correct": false},
        {"label": "B", "text": "import static java.lang.Math.sqrt;", "is_correct": true},
        {"label": "C", "text": "package static java.lang.Math;", "is_correct": false},
        {"label": "D", "text": "static import java.lang.Math;", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A static import allows a static member such as Math.sqrt to be referenced by its simple name. Without it, use `Math.sqrt(25)`.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 80,
      "chapter": "Chapter 5: Packages",
      "question_text": "A class declares `package university.exam;`. Under the usual source-directory convention, where should its source file be located relative to the source root?",
      "options": [
        {"label": "A", "text": "university-exam/", "is_correct": false},
        {"label": "B", "text": "university/exam/", "is_correct": true},
        {"label": "C", "text": "exam.university/", "is_correct": false},
        {"label": "D", "text": "Only directly in the source root", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "The conventional directory structure mirrors the package name, using a directory for each dot-separated package component. Build tools may configure source roots differently, but the package structure remains the same.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 81,
      "chapter": "Chapter 5: Packages",
      "question_text": "A Java source file starts with an import declaration and then declares its package. What is wrong?",
      "options": [
        {"label": "A", "text": "Imports must always follow class declarations", "is_correct": false},
        {"label": "B", "text": "The package declaration, if present, must precede imports", "is_correct": true},
        {"label": "C", "text": "Package declarations are allowed only in interfaces", "is_correct": false},
        {"label": "D", "text": "A source file cannot contain imports", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "The package declaration must appear before import declarations and top-level type declarations in a conventional Java compilation unit.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 82,
      "chapter": "Chapter 5: Packages",
      "question_text": "A field has no access modifier and is declared in class A in package one. A class B in package two tries to access it directly. What is the usual result?",
      "options": [
        {"label": "A", "text": "Access is always allowed because the field is inherited", "is_correct": false},
        {"label": "B", "text": "Direct access is not allowed because the field has package-private access", "is_correct": true},
        {"label": "C", "text": "Every field without a modifier is public", "is_correct": false},
        {"label": "D", "text": "The field becomes static automatically", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A member with no access modifier is package-private and is accessible only within its declaring package, subject to Java\'s access rules.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 83,
      "chapter": "Chapter 5: Packages",
      "question_text": "A class exists in a named package, but the compiler reports that another class cannot be found. Which check is most useful first?",
      "options": [
        {"label": "A", "text": "Delete all package declarations", "is_correct": false},
        {"label": "B", "text": "Check the package name, source/output directory structure, imports, and classpath or build configuration", "is_correct": true},
        {"label": "C", "text": "Change every method to static", "is_correct": false},
        {"label": "D", "text": "Rename every variable to uppercase", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "Package resolution depends on correct qualified names and build paths. Checking these systematically is more effective than randomly changing code.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 84,
      "chapter": "Chapter 5: Packages",
      "question_text": "A library should expose a small public API while keeping implementation helpers inaccessible to unrelated packages. Which design best supports this?",
      "options": [
        {"label": "A", "text": "Make every class and field public", "is_correct": false},
        {"label": "B", "text": "Use public types for the intended API and suitable package-private or private members for implementation details", "is_correct": true},
        {"label": "C", "text": "Put all library code in the default package", "is_correct": false},
        {"label": "D", "text": "Remove all access modifiers and assume every member is private", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A deliberate public API reduces unwanted coupling. Private and package-private access can hide implementation details and make the library easier to maintain.",
      "bloom_level": "Evaluating",
      "marks": 1
    },
    {
      "question_number": 85,
      "chapter": "Chapter 5: Packages",
      "question_text": "Which implementation correctly checks whether a year is a leap year in the Gregorian calendar?",
      "options": [
        {"label": "A", "text": "return year % 4 == 0;", "is_correct": false},
        {"label": "B", "text": "return year % 400 == 0 || (year % 4 == 0 && year % 100 != 0);", "is_correct": true},
        {"label": "C", "text": "return year % 100 == 0;", "is_correct": false},
        {"label": "D", "text": "return year % 4 != 0;", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A Gregorian leap year is divisible by 400, or divisible by 4 but not by 100. The simple divisibility-by-4 test incorrectly treats years such as 1900 as leap years.",
      "bloom_level": "Creating",
      "marks": 1
    },
    {
      "question_number": 86,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "Which Java collection interface represents a group that does not allow duplicate elements?",
      "options": [
        {"label": "A", "text": "List", "is_correct": false},
        {"label": "B", "text": "Set", "is_correct": true},
        {"label": "C", "text": "Queue", "is_correct": false},
        {"label": "D", "text": "Map.Entry", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "The Set interface models a collection of unique elements. Specific implementations differ in ordering, performance, and null-handling behavior.",
      "bloom_level": "Remembering",
      "marks": 1
    },
    {
      "question_number": 87,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "Which data structure follows the FIFO principle?",
      "options": [
        {"label": "A", "text": "Stack", "is_correct": false},
        {"label": "B", "text": "Queue", "is_correct": true},
        {"label": "C", "text": "A last-in-first-out structure", "is_correct": false},
        {"label": "D", "text": "A class constructor", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "FIFO means first in, first out. A queue typically removes elements in the order they were added.",
      "bloom_level": "Understanding",
      "marks": 1
    },
    {
      "question_number": 88,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "A browser needs to return to the most recently visited page in its history. Which data structure best models this behavior?",
      "options": [
        {"label": "A", "text": "Stack", "is_correct": true},
        {"label": "B", "text": "Queue", "is_correct": false},
        {"label": "C", "text": "Set", "is_correct": false},
        {"label": "D", "text": "A package", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "A stack follows LIFO, meaning the most recently added item is removed first. This matches a common model of browser back-navigation history.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 89,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "Given `Set<Integer> a = new HashSet<>(Arrays.asList(2, 4, 8)); Set<Integer> b = new HashSet<>(Arrays.asList(4, 8, 10)); a.retainAll(b);`, which elements remain in a?",
      "options": [
        {"label": "A", "text": "{2, 10}", "is_correct": false},
        {"label": "B", "text": "{4, 8}", "is_correct": true},
        {"label": "C", "text": "{2, 4, 8, 10}", "is_correct": false},
        {"label": "D", "text": "{}", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "`retainAll` keeps only elements also present in the supplied collection. The resulting set contains the intersection, 4 and 8.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 90,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "Which method adds all elements from collection b to collection a?",
      "options": [
        {"label": "A", "text": "retainAll(b)", "is_correct": false},
        {"label": "B", "text": "removeAll(b)", "is_correct": false},
        {"label": "C", "text": "addAll(b)", "is_correct": true},
        {"label": "D", "text": "containsAll(b)", "is_correct": false}
      ],
      "correct_answer": "C",
      "explanation": "`addAll` adds the elements from the specified collection. In a Set, duplicate elements are not added as separate entries.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 91,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "Given `List<String> names = new ArrayList<>(Arrays.asList(\"A\", \"B\", \"A\")); names.remove(1);`, what is the resulting list?",
      "options": [
        {"label": "A", "text": "[B, A]", "is_correct": false},
        {"label": "B", "text": "[A, A]", "is_correct": true},
        {"label": "C", "text": "[A, B]", "is_correct": false},
        {"label": "D", "text": "[A, B, A]", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "For an ArrayList, `remove(1)` removes the element at index 1, which is B. The two A elements remain in their original order.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 92,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "A stack receives `push(10)`, `push(20)`, and `push(30)`. After `pop()`, what does `peek()` return?",
      "options": [
        {"label": "A", "text": "10", "is_correct": false},
        {"label": "B", "text": "20", "is_correct": true},
        {"label": "C", "text": "30", "is_correct": false},
        {"label": "D", "text": "An empty stack", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "The stack initially has 30 on top. `pop()` removes 30, so `peek()` returns the new top, 20.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 93,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "A queue receives `offer(\"A\")`, `offer(\"B\")`, and `offer(\"C\")`. After `poll()`, what does `peek()` return?",
      "options": [
        {"label": "A", "text": "B", "is_correct": true},
        {"label": "B", "text": "A", "is_correct": false},
        {"label": "C", "text": "C", "is_correct": false},
        {"label": "D", "text": "null", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "The queue contains A, B, C in FIFO order. `poll()` removes A, leaving B at the front, so `peek()` returns B.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 94,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "A program uses HashSet to store names and then prints them. The names appear in a different order than they were inserted. What best explains this?",
      "options": [
        {"label": "A", "text": "HashSet guarantees insertion order but the printer reverses it", "is_correct": false},
        {"label": "B", "text": "HashSet does not guarantee insertion order", "is_correct": true},
        {"label": "C", "text": "HashSet always sorts alphabetically", "is_correct": false},
        {"label": "D", "text": "Set objects cannot contain Strings", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "HashSet does not guarantee iteration order. If insertion order is required, LinkedHashSet is a suitable choice.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 95,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "Given `List<Integer> values = new ArrayList<>(Arrays.asList(3, 1, 2, 1)); Collections.sort(values);`, what is the resulting list?",
      "options": [
        {"label": "A", "text": "[3, 1, 2, 1]", "is_correct": false},
        {"label": "B", "text": "[1, 1, 2, 3]", "is_correct": true},
        {"label": "C", "text": "[1, 2, 3]", "is_correct": false},
        {"label": "D", "text": "[3, 2, 1, 1]", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "`Collections.sort` orders the list according to the natural ordering of its elements. Duplicate values remain in the list.",
      "bloom_level": "Applying",
      "marks": 1
    },
    {
      "question_number": 96,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "A LinkedHashSet receives the values 5, 2, 5, and 3 in that order. What is its iteration order?",
      "options": [
        {"label": "A", "text": "[2, 3, 5]", "is_correct": false},
        {"label": "B", "text": "[5, 2, 3]", "is_correct": true},
        {"label": "C", "text": "[5, 2, 5, 3]", "is_correct": false},
        {"label": "D", "text": "[3, 2, 5]", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "LinkedHashSet prevents duplicate elements while maintaining insertion order. The second 5 is ignored, leaving 5, 2, 3.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 97,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "A queue contains A, B, and C. A program calls `peek()`, then `poll()`, then `poll()`. Which element remains at the front?",
      "options": [
        {"label": "A", "text": "C", "is_correct": true},
        {"label": "B", "text": "A", "is_correct": false},
        {"label": "C", "text": "B", "is_correct": false},
        {"label": "D", "text": "No element", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "`peek()` does not remove an element. The two calls to `poll()` remove A and then B, leaving C at the front.",
      "bloom_level": "Analyzing",
      "marks": 1
    },
    {
      "question_number": 98,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "A system must store unique course codes while preserving the order in which they were first entered. Which collection is the best fit?",
      "options": [
        {"label": "A", "text": "HashSet", "is_correct": false},
        {"label": "B", "text": "LinkedHashSet", "is_correct": true},
        {"label": "C", "text": "Stack", "is_correct": false},
        {"label": "D", "text": "PriorityQueue", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "LinkedHashSet combines set uniqueness with predictable insertion-order iteration, matching both requirements.",
      "bloom_level": "Evaluating",
      "marks": 1
    },
    {
      "question_number": 99,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "Two sets must be intersected without changing either original set. Which implementation is best?",
      "options": [
        {"label": "A", "text": "Copy the first set, call retainAll on the copy with the second set, and return the copy", "is_correct": true},
        {"label": "B", "text": "Call retainAll directly on the first set and return it", "is_correct": false},
        {"label": "C", "text": "Call clear() on both sets", "is_correct": false},
        {"label": "D", "text": "Add every element from both sets to a list", "is_correct": false}
      ],
      "correct_answer": "A",
      "explanation": "`retainAll` mutates the collection on which it is called. Applying it to a copy produces the intersection while leaving both input sets unchanged.",
      "bloom_level": "Creating",
      "marks": 1
    },
    {
      "question_number": 100,
      "chapter": "Chapter 6: Data Structures",
      "question_text": "A help-desk system must process support requests in the order they arrive. Which design best meets this requirement?",
      "options": [
        {"label": "A", "text": "Push new requests onto a stack and pop the newest request first", "is_correct": false},
        {"label": "B", "text": "Add new requests to the tail of a queue and remove requests from the head", "is_correct": true},
        {"label": "C", "text": "Store requests in a HashSet and assume insertion order", "is_correct": false},
        {"label": "D", "text": "Sort requests alphabetically regardless of arrival time", "is_correct": false}
      ],
      "correct_answer": "B",
      "explanation": "A FIFO queue processes the earliest waiting request first. Adding at the tail and removing from the head preserves arrival order.",
      "bloom_level": "Analyzing",
      "marks": 1
    }
  ]
}';

$data = json_decode($jsonData, true);

DB::transaction(function () use ($data) {
    // Insert Exam
    $examId = DB::table('exams')->insertGetId([
        'title' => $data['title'],
        'description' => $data['brand'],
        // Assuming other fields have defaults or are nullable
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

echo "Data seeded successfully!";
