<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OopCourseSeeder extends Seeder
{
    public function run(): void
    {
        $curriculum = [
            ['chapter' => 'Chapter One: Introduction to Object-Oriented Programming', 'section' => '1.1', 'topic' => 'Types of Programming Paradigm'],
            ['chapter' => 'Chapter One: Introduction to Object-Oriented Programming', 'section' => '1.2', 'topic' => 'Overview of OO Principles'],
            ['chapter' => 'Chapter One: Introduction to Object-Oriented Programming', 'section' => '1.3', 'topic' => 'Editing, Compiling and Interpreting'],
            ['chapter' => 'Chapter Two: Objects and Classes', 'section' => '2.1', 'topic' => 'Defining a Class'],
            ['chapter' => 'Chapter Two: Objects and Classes', 'section' => '2.2', 'topic' => 'Creating an Object'],
            ['chapter' => 'Chapter Two: Objects and Classes', 'section' => '2.3', 'topic' => 'Instantiating and Using Objects'],
            ['chapter' => 'Chapter Two: Objects and Classes', 'section' => '2.3.1', 'topic' => 'Printing to the Console'],
            ['chapter' => 'Chapter Two: Objects and Classes', 'section' => '2.3.2', 'topic' => 'Methods and Messages'],
            ['chapter' => 'Chapter Two: Objects and Classes', 'section' => '2.3.3', 'topic' => 'Parameter Passing'],
            ['chapter' => 'Chapter Two: Objects and Classes', 'section' => '2.3.4', 'topic' => 'Comparing and Identifying Objects'],
            ['chapter' => 'Chapter Two: Objects and Classes', 'section' => '2.3.5', 'topic' => 'Destroying Objects'],
            ['chapter' => 'Chapter Two: Objects and Classes', 'section' => '2.3.6', 'topic' => 'Enumerated Types'],
            ['chapter' => 'Chapter Two: Objects and Classes', 'section' => '2.4', 'topic' => 'Instance Fields'],
            ['chapter' => 'Chapter Two: Objects and Classes', 'section' => '2.5', 'topic' => 'Constructors and Methods'],
            ['chapter' => 'Chapter Two: Objects and Classes', 'section' => '2.6', 'topic' => 'Access Modifiers'],
            ['chapter' => 'Chapter Two: Objects and Classes', 'section' => '2.7', 'topic' => 'Encapsulation'],
            ['chapter' => 'Chapter Three: Inheritance and Polymorphism', 'section' => '3.1', 'topic' => 'Inheritance'],
            ['chapter' => 'Chapter Three: Inheritance and Polymorphism', 'section' => '3.2', 'topic' => 'Casting'],
            ['chapter' => 'Chapter Three: Inheritance and Polymorphism', 'section' => '3.3', 'topic' => 'Method Overriding and Overloading'],
            ['chapter' => 'Chapter Three: Inheritance and Polymorphism', 'section' => '3.4', 'topic' => 'Polymorphism'],
            ['chapter' => 'Chapter Three: Inheritance and Polymorphism', 'section' => '3.5', 'topic' => 'Super'],
            ['chapter' => 'Chapter Three: Inheritance and Polymorphism', 'section' => '3.6', 'topic' => 'The Object Class'],
            ['chapter' => 'Chapter Three: Inheritance and Polymorphism', 'section' => '3.7', 'topic' => 'Abstract Class'],
            ['chapter' => 'Chapter Three: Inheritance and Polymorphism', 'section' => '3.8', 'topic' => 'Interfaces'],
            ['chapter' => 'Chapter Three: Inheritance and Polymorphism', 'section' => '3.9', 'topic' => 'Using Interfaces'],
            ['chapter' => 'Chapter Four: Exception Handling', 'section' => '4.1', 'topic' => 'Exceptions Overview'],
            ['chapter' => 'Chapter Four: Exception Handling', 'section' => '4.2', 'topic' => 'Catching Exceptions'],
            ['chapter' => 'Chapter Four: Exception Handling', 'section' => '4.3', 'topic' => 'The finally Block'],
            ['chapter' => 'Chapter Four: Exception Handling', 'section' => '4.4', 'topic' => 'Exception Methods'],
            ['chapter' => 'Chapter Four: Exception Handling', 'section' => '4.5', 'topic' => 'Declaring Exceptions'],
            ['chapter' => 'Chapter Four: Exception Handling', 'section' => '4.6', 'topic' => 'Defining and Throwing Exceptions'],
            ['chapter' => 'Chapter Four: Exception Handling', 'section' => '4.7', 'topic' => 'Errors and Runtime Exceptions'],
            ['chapter' => 'Chapter Five: Packages', 'section' => '5.1', 'topic' => 'Packages'],
            ['chapter' => 'Chapter Five: Packages', 'section' => '5.2', 'topic' => 'The Import Statement'],
            ['chapter' => 'Chapter Five: Packages', 'section' => '5.3', 'topic' => 'Static Imports'],
            ['chapter' => 'Chapter Five: Packages', 'section' => '5.4', 'topic' => 'CLASSPATH'],
            ['chapter' => 'Chapter Five: Packages', 'section' => '5.5', 'topic' => 'Defining Packages'],
            ['chapter' => 'Chapter Five: Packages', 'section' => '5.6', 'topic' => 'Package Scope'],
            ['chapter' => 'Chapter Six: Data Structures', 'section' => '6.1', 'topic' => 'The Set'],
            ['chapter' => 'Chapter Six: Data Structures', 'section' => '6.2', 'topic' => 'Set Implementation Classes'],
            ['chapter' => 'Chapter Six: Data Structures', 'section' => '6.3', 'topic' => 'The List'],
            ['chapter' => 'Chapter Six: Data Structures', 'section' => '6.4', 'topic' => 'List Implementation Classes'],
            ['chapter' => 'Chapter Six: Data Structures', 'section' => '6.5', 'topic' => 'The Stack'],
            ['chapter' => 'Chapter Six: Data Structures', 'section' => '6.6', 'topic' => 'Stack Implementation Classes'],
            ['chapter' => 'Chapter Six: Data Structures', 'section' => '6.7', 'topic' => 'The Queue'],
            ['chapter' => 'Chapter Six: Data Structures', 'section' => '6.8', 'topic' => 'Queue Implementation Classes'],
            ['chapter' => 'Chapter Six: Data Structures', 'section' => '6.9', 'topic' => 'Map/Dictionary'],
        ];

        foreach ($curriculum as $item) {
            DB::table('course_curriculum')->updateOrInsert(
                ['chapter' => $item['chapter'], 'section' => $item['section']],
                ['topic' => $item['topic'], 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
