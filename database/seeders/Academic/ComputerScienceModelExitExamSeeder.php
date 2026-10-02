<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComputerScienceModelExitExamSeeder extends Seeder
{
    public function run(): void
    {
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

        // Find or create exam
        $examTitle = 'Computer Science Model Exit Examination';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
            DB::table('exams')->where('id', $examId)->update([
                'category_id' => $categoryId,
                'department_id' => $csDeptId,
                'description' => 'Computer Science Model Exit Examination covering C++ Programming, Database Systems, Object-Oriented Programming (Java), Computer Organization and Architecture, Computer Networks, Data Structures and Algorithms, Web Programming, Operating Systems, Software Engineering, Design and Analysis of Algorithms, Artificial Intelligence, Network and System Administration, Automata and Complexity Theory, Computer Security, and Compiler Design.',
                'total_time' => 180,
                'is_active' => 1,
                'updated_at' => now(),
            ]);
        } else {
            $examId = DB::table('exams')->insertGetId([
                'exam_title' => $examTitle,
                'category_id' => $categoryId,
                'department_id' => $csDeptId,
                'description' => 'Computer Science Model Exit Examination covering C++ Programming, Database Systems, Object-Oriented Programming (Java), Computer Organization and Architecture, Computer Networks, Data Structures and Algorithms, Web Programming, Operating Systems, Software Engineering, Design and Analysis of Algorithms, Artificial Intelligence, Network and System Administration, Automata and Complexity Theory, Computer Security, and Compiler Design.',
                'total_time' => 180,
                'is_active' => 1,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Clear existing questions for idempotency
        $existingQIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        if ($existingQIds->isNotEmpty()) {
            DB::table('exam_questions')->where('exam_id', $examId)->delete();
            DB::table('question_options')->whereIn('question_id', $existingQIds)->delete();
            DB::table('questions')->whereIn('id', $existingQIds)->delete();
        }

        $questions = [
            [
                'question_text' => 'What are the values of A, B, C and D after executing the following C++ code fragment?
A=5,B=9;
C = ++A - B;
D = C + B--;
cout<<A<<B<<C<<D;',
                'answer' => '6,8,-3,6',
                'explanation' => '++A makes A=6; C=6-9=-3; D=-3+9=6; then B-- makes B=8.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '5,9,-4,0', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '6,8,-3,6', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '6,9,-3,5', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '8,6,-3,6', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What will be the value of count and sum if a user provides 7.2 as the value of x in the below given C++ code?
float sum = 3;
float count = 0;
if (x<6.0)
sum = sum + x;
count = (count += 1) * sum;',
                'answer' => '0,3',
                'explanation' => 'x=7.2 is not <6.0, so the if body is skipped; sum remains 3 and count remains 0. If the count line is outside the if, the answer would be D.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '0,10.2', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '10.2,10.2', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '0,3', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'How many times the message "Hello" will be displayed on the screen if the values of j = 2, k = 5, m = 6 and n = 9?
while (j<k)
while (m<n)
cout<<"Hello";
m = m + 1;
j=j+1;',
                'answer' => '3',
                'explanation' => 'Inner loop runs 3 times (m=6,7,8) during first outer iteration; later inner condition false.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '0', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '6', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '3', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '9', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Consider the below given C++ code and answer the below question.
int x = 3;
int num[5] = {4,12,5,7};
int *t, *v;
t = &x;
v = num + 2;
What does cout<<*t; print?',
                'answer' => '3',
                'explanation' => 't points to x, so *t is 3.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The address of x', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '3', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '7', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What will be the output of the code below?
struct Person { int age; string name; };
int main() {
Person p1{25, "Sami"};
Person p2 = p1;
p2.age = 30;
cout<<p1.age << " " <<p2.age<<endl;
return 0;
}',
                'answer' => '25 30',
                'explanation' => 'Struct copy is by value, so changing p2 does not affect p1.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '25 25', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '25 30', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '30 30', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Compilation error', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What will be the output of the below given code?
enum Months { Jan=1, Feb, Mar, Apr, May, Jun, Jul, Aug, Sep, Oct, Nov, Dec }
int main(){
Months mon;
for(mon = Jan; mon < Dec; mon = (Months)(mon+1))
mon = (Months)(mon + 1);
cout<<mon<<"";
return 0;
}',
                'answer' => '13',
                'explanation' => 'Both the for-increment and body increment increase mon, so it jumps by 2 until it exceeds Dec.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Jan Feb Mar Apr May Jun Jul Aug Sep Oct Nov Dec', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '1 2 3 4 5 6 7 8 9 10 11 12', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '12', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '13', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Given that the file output stream variable, named fileout, has been defined and opened for output, which of the following will return the current position of the file pointer?',
                'answer' => 'fileout.tellp()',
                'explanation' => 'tellp() returns the output (put) pointer position.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'fileout.tellg()', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'fileout.tellp()', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'fileout.seekg()', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'fileout.seekp()', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the primary purpose of concurrency control protocols?',
                'answer' => 'To guarantee serializability',
                'explanation' => 'Concurrency control ensures concurrent transactions produce a serializable schedule.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To increase transaction speed', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To guarantee serializability', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'To reduce data redundancy', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To enhance data security', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In the context of concurrency control, what is a deadlock?',
                'answer' => 'A situation where two or more transactions are waiting for each other to release locks',
                'explanation' => 'Deadlock is a circular wait among transactions for locks.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A situation where two or more transactions are waiting for each other to release locks', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A situation where a transaction is unable to acquire a lock because of its busy nature', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A situation where a transaction is rolled back due to a conflict', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A situation where a transaction is committed successfully but rolled back', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If A1 wants to grant A2 the privilege to insert and delete rows in the EMPLOYEE and DEPARTMENT relations without allowing A2 to propagate these privileges, what command should A1 issue?',
                'answer' => 'GRANT INSERT, DELETE ON EMPLOYEE, DEPARTMENT TO A2;',
                'explanation' => 'Without WITH GRANT OPTION, A2 cannot propagate the privileges.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'GRANT INSERT, DELETE ON EMPLOYEE, DEPARTMENT TO A2 WITH GRANT OPTION.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'GRANT INSERT, DELETE ON EMPLOYEE, DEPARTMENT TO A2;', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'GRANT SELECT ON EMPLOYEE, DEPARTMENT TO A2 WITH REVOKE OPTION;', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'GRANT UPDATE ON EMPLOYEE, DEPARTMENT TO A2 WITH ALLOW OPTION;', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements about database recovery strategies is correct?',
                'answer' => 'The "Force" strategy simplifies recovery by ensuring that all cache updates are immediately flushed to disk when a transaction commits.',
                'explanation' => 'Force writes updated pages at commit, simplifying recovery.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The "Force" strategy simplifies recovery by ensuring that all cache updates are immediately flushed to disk when a transaction commits.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The "No-Steal" strategy allows cache to be flushed before transaction commits, reducing memory needs but leading to complex recovery.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The "Steal" strategy maintains data integrity by ensuring that cache cannot be flushed before transaction commit.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The "No-Force" strategy reduces I/O cost by allowing updated pages of a committed transaction to remain in the buffer when another transaction needs to update them.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the impact of larger data item size (coarse granularity) on concurrency?',
                'answer' => 'It reduces the degree of concurrency permitted',
                'explanation' => 'Coarse granularity locks more data, reducing concurrency.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It increases the degree of concurrency permitted', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It eliminates the need for locks', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It reduces the degree of concurrency permitted', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It has no impact on concurrency', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What must be obtained before performing a deletion operation on an existing data item?',
                'answer' => 'Write lock',
                'explanation' => 'Deletion modifies data, so an exclusive/write lock is required.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Shared lock', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Intention lock', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Write lock', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Read lock', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which type of backup copies only the data that has changed since the last backup?',
                'answer' => 'Incremental Backup',
                'explanation' => 'Incremental backup copies changes since the last backup.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Full Backup', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Incremental Backup', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Differential Backup', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Snapshot Backup', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the primary purpose of database recovery?',
                'answer' => 'To bring the database into the last consistent state',
                'explanation' => 'Recovery restores the database to a consistent state after failure.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To increase transaction speed and performance', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To reduce data redundancy and save storage', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To enhance data security and prevent failure', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To bring the database into the last consistent state', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What is the primary notion of Role-Based Access Control (RBAC)?',
                'answer' => 'Permissions are associated with roles, and users are assigned to appropriate roles.',
                'explanation' => 'RBAC assigns permissions to roles, then users to roles.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Permissions are associated with individual users, and roles created per user', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Permissions are associated with roles, and users are assigned to appropriate roles.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Permissions are granted based on user requests and administrative approvals', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Permissions are automatically assigned by the system for each user', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which principle of data integrity states that all data must be recorded at the time an action is performed, not retroactively?',
                'answer' => 'Contemporaneous',
                'explanation' => 'Contemporaneous means recorded at the time of the action.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Contemporaneous', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Attributable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Legible', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Original', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If the owner account A revokes the privilege granted to B, what happens to the privileges that B propagated based on that privilege?',
                'answer' => 'They are automatically revoked by the system.',
                'explanation' => 'Revoking a privilege cascades to privileges granted based on it.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They remain active.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They are automatically revoked by the system.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'They are transferred to another account.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They are converted to read-only privileges.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In nested transactions, what is the purpose of using savepoints?',
                'answer' => 'To create roll back points in case of error',
                'explanation' => 'Savepoints allow partial rollback in nested transactions.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To encrypt data during transmission', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To create roll back points in case of error', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'To compress data to save storage space', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To duplicate data for backup purposes', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which feature is unique to object-oriented databases compared to relational databases?',
                'answer' => 'Storing data in objects and classes.',
                'explanation' => 'OODBs store objects and classes; relational stores tables.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Use SQL for data querying.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ability to handle large amounts of data.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Storing data in objects and classes.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Organizing data into rows and columns.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is a key advantage of relational databases over object-oriented databases?',
                'answer' => 'Simple and widespread SQL use.',
                'explanation' => 'Relational databases have widespread SQL support.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Simple and widespread SQL use.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Compatibility with NoSQL.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Supports complex data types.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Handles hierarchical data.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following will work if you want to create a table which looks like the following?
Row 1: 12, -9, 8
Row 2: 7, 14
Row 3: -32, -1, 0',
                'answer' => 'double[][] table = {{12,-9,8},{7,14},{-32,-1,0}};',
                'explanation' => 'The table has rows of lengths 3, 2, 3, matching a jagged array.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'double[][] table = {12,-9,8,7,14,-32,-1,0};', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'double[][] table = {{12,-9,8},{7,14,0},{-32,-1,0}};', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'double[][] table = {{12,-9,8}{7,14}{-32,-1,0}};', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'double[][] table = {{12,-9,8},{7,14},{-32,-1,0}};', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is a good candidate to be static?',
                'answer' => 'The PI field of a circle class',
                'explanation' => 'PI is a constant shared by all instances.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The PI field of a circle class', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A method that displays the salary of an Employee class', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A method that calculates the hypotenuse of a right-angle triangle class', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A name field of a Student class', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All except B', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Here is the general syntax for method definition:
accessModifier returnType methodName(parameterList) { Java statements return returnValue; }
What is true for the accessModifier?',
                'answer' => 'It can be omitted, but if not omitted there are several choices, including private and public.',
                'explanation' => 'Access modifiers can be omitted; if present, choices include private, public, protected, and package-private.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It must always be private or public.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It can be omitted, but if not omitted it must be private or public.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It can be omitted, but if not omitted there are several choices, including private and public.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The access modifier must agree with the type of the return value.', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the output of the following Java code?
class FinalExam{ int num1; public FinalExam() { num1 = 4; } void display() { System.out.println(num1); } }
class Final1 extends FinalExam{ int num=3; public Final1() { this(5); num1 = num; } public Final1(int num) { this.num = num * num; } }
public class Main{ public static void main(String[] args){ Final1 f = new Final1(); f.display(); } }',
                'answer' => '25',
                'explanation' => 'this(5) sets num=25; then num1=num=25.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '4', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '25', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '12', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '20', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is important to implement dynamic Polymorphism?',
                'answer' => 'All of the above',
                'explanation' => 'Dynamic polymorphism requires inheritance, overriding, and a polymorphic reference.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Polymorphic variable', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Method overriding', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Inheritance', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What must a non-abstract child do about an abstract method in its parent class?',
                'answer' => 'A child must override an abstract method inherited from its parent by defining a method with the same signature and same return type',
                'explanation' => 'Non-abstract subclasses must implement inherited abstract methods.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A child must override an abstract method inherited from its parent by defining a method with the same signature and same return type', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A child must define an additional method similar to the one inherited from its parent by defining a method with the same signature and different return type.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A child must not define any method with the same signature as the parent\'s abstract method.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A non-abstract child must define an abstract method with the same signature and same return type as the parent\'s abstract method.', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is true?',
                'answer' => 'A child class can extend just one parent and can implement zero or more interfaces.',
                'explanation' => 'Java allows single class inheritance and multiple interface implementation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A child class can extend a parent or implement an interface, but not do both.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A child class can extend just one parent and can implement just one interface.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A child class can extend just one parent and can implement zero or more interfaces.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'A child class can extend zero or more parents, and can implement zero or more interfaces.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following best describes the relationship between CPU involvement in programmed I/O, interrupt-driven I/O, and direct memory access (DMA)?',
                'answer' => 'Programmed I/O wastes CPU cycles, interrupt-driven I/O allows the CPU to perform other tasks until an interrupt occurs, and DMA minimizes CPU involvement.',
                'explanation' => 'Programmed I/O busy-waits; interrupt-driven frees CPU; DMA minimizes CPU involvement.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Programmed I/O wastes CPU cycles, interrupt-driven I/O allows the CPU to perform other tasks until an interrupt occurs, and DMA minimizes CPU involvement.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Programmed I/O and interrupt-driven I/O use the same CPU time, and DMA adds extra CPU overhead.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Interrupt-driven I/O wastes more CPU time than programmed I/O, and DMA wastes the most.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All three methods require identical CPU effort during data transfer.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A peripheral device uses memory-mapped I/O in a system. Which statement is true about memory-mapped I/O vs. port-mapped I/O?',
                'answer' => 'Memory-mapped I/O uses the same address space as regular memory and uses standard load/store instructions, whereas port-mapped I/O uses separate I/O instructions and address space.',
                'explanation' => 'Memory-mapped I/O shares the memory address space; port-mapped uses a separate I/O address space.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Memory-mapped I/O uses the same address space as regular memory and uses standard load/store instructions, whereas port-mapped I/O uses separate I/O instructions and address space.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Port-mapped I/O uses the general memory space and ordinary instructions, while memory-mapped I/O requires special I/O instructions.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'In memory-mapped I/O, I/O devices have a separate "I/O pin" on the bus, which is not needed in port-mapped I/O.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Memory-mapped I/O cannot use DMA transfers, while port-mapped I/O can.', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which technique allows an I/O device to transfer a block of data to memory without continuous CPU intervention?',
                'answer' => 'Direct Memory Access (DMA)',
                'explanation' => 'DMA transfers data directly between device and memory.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Programmed I/O with busy-waiting', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Interrupt-driven I/O', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Direct Memory Access (DMA)', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Polling in a loop', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which statement about RISC versus CISC architectures is generally true?',
                'answer' => 'RISC uses a fixed instruction length and simple decoding, while CISC has variable-length instructions and more addressing modes.',
                'explanation' => 'RISC emphasizes simple, fixed-length instructions; CISC uses complex, variable-length instructions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'RISC has many complex instructions; CISC has few simple instructions.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'RISC executes one instruction per cycle; CISC executes one instruction per clock cycle.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'RISC uses a fixed instruction length and simple decoding, while CISC has variable-length instructions and more addressing modes.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'RISC requires microcode; CISC does not.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the main purpose of cache memory in the computer hardware structure?',
                'answer' => 'To provide faster access to frequently used data between CPU and main memory.',
                'explanation' => 'Cache reduces average memory access time.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To permanently store user files.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To buffer data transfers to a printer.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To provide faster access to frequently used data between CPU and main memory.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'To store BIOS settings.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the correct sequence of micro-operations for the fetch phase of an instruction cycle?',
                'answer' => 'PC→MAR Read; MDR→IR; PC←PC+1',
                'explanation' => 'Fetch: PC to MAR, read memory, MDR to IR, increment PC.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'PC→MAR Read; MDR→IR; PC←PC+1', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'PC→IR; PC←PC-1; IR→MAR', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'IR→MDR; MDR→PC; MAR←PC+1', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'MAR→PC; PC→IR; MDR←PC+1', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In an arithmetic instruction like ADD R1, R2, R3, which registers and operations are involved?',
                'answer' => 'R1←R2 + R3 is performed by the ALU using R2 and R3 as inputs and storing result in R1.',
                'explanation' => 'ALU computes R2+R3 and stores in R1.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'R2←R1 + R3 is performed by the Control Unit.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'R1←R2 + R3 is performed by the ALU using R2 and R3 as inputs and storing result in R1.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Memory is read from address R1 and R2, then written to R3.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The instruction is moved to stack memory.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the maximum number of IP addresses that can be assigned to hosts on a local subnet that uses the 255.255.255.224 subnet mask?',
                'answer' => '30',
                'explanation' => '/27 gives 5 host bits: 2^5 - 2 = 30.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '14', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '15', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '30', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '62', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is incorrect about Physical Layer?',
                'answer' => 'It decides on the number of logical channels for transporting data coming from different sources.',
                'explanation' => 'Logical channel decisions are typically data link/network functions, not physical layer.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It interacts with the transmission media, the physical part of the network that connects network components together.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It decides on the number of logical channels for transporting data coming from different sources.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'It creates a signal that represents this stream of bits.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It decides on the directions of data flow.', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the Above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Among the given alternatives which one of the following task is not done by data link layer?',
                'answer' => 'Channel coding',
                'explanation' => 'Channel coding is a physical layer function.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Framing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Flow control', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Channel coding', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Error control', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the Above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is valid IP host address given the network id 191.254.0.0 while using 11 bits for subnetting?',
                'answer' => '191.254.1.29',
                'explanation' => '/27 subnetting; .29 is a valid host in 191.254.1.0/27.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '191.254.0.32', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '191.254.1.29', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '191.254.1.64', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '191.254.0.96', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Among the following what kind of transmission medium is most appropriate to carry data in a computer network that is exposed to electrical interferences?',
                'answer' => 'Optical Fiber cable',
                'explanation' => 'Fiber is immune to electromagnetic interference.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Unshielded Twisted Pair cable', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Optical Fiber cable', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Coaxial cable', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Microwave', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Copper Cable', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is not true about class C?',
                'answer' => 'Two bytes define the netid and two bytes define the hostid',
                'explanation' => 'Class C uses 3 bytes for netid and 1 byte for hostid.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Starting with 110 and 21 network number', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Three bytes define the netid and one byte defines the hostid', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Probably too small for many organizations', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Two bytes define the netid and two bytes define the hostid', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Addis Ababa University has been assigned the class B network address 165.87.0.0. The organization needs to divide the network into eight subnets. What subnet mask should be applied to the network to provide the most hosts per subnet?',
                'answer' => '255.255.224.0',
                'explanation' => '8 subnets require 3 subnet bits; /19 mask.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '255.255.192.0', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '255.255.224.0', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '255.255.240.0', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '255.255.248.0', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is an Abstract Data Type (ADT)?',
                'answer' => 'A mathematical model for data types defined by their behavior and operations',
                'explanation' => 'ADT specifies operations and behavior, not implementation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A physical implementation of a data structure in memory', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A mathematical model for data types defined by their behavior and operations', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'A programming language-specific data type', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A hardware-based data storage mechanism', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Inserting an item into the stack when stack is not full is called ______ operation, and deletion of an item from the stack when the stack is not empty is called ______.',
                'answer' => 'Push, pop',
                'explanation' => 'Stack insert is push; delete is pop.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Push, pop', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Pop, push', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Insert, delete', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Delete, insert', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => '______ is a pile in which items are added at one end and removed from the other end.',
                'answer' => 'Queue',
                'explanation' => 'Queue adds at rear and removes from front.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Stack', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Queue', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'List', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the time complexity of the following code snippet?
for (int i = 0; i < n; i++) {
for (int j = 0; j < n; j++) {
// Constant time operation
}
}',
                'answer' => 'O(n²)',
                'explanation' => 'Nested loops each run n times.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'O(n)', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'O(n log n)', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'O(n²)', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'O(n³)', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the minimum number of nodes in a complete binary tree if the height of the tree is 3?',
                'answer' => '8',
                'explanation' => 'Levels 0,1,2 full = 7 nodes; level 3 has at least 1 node.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '12', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '9', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '8', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '13', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For the expression (7 - (4*5)) + (9 / 3) which of the following is its postfix representation?',
                'answer' => '745* - 93 / +',
                'explanation' => 'Postfix: 7 4 5 * - 9 3 / +.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '*745 - 93 / +', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '93 / + 745*', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '745* - 93 / +', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '74* + 593 / -', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is true?',
                'answer' => 'A graph may contain no edges and many vertices',
                'explanation' => 'A graph can have isolated vertices with no edges.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A graph may contain no edges and many vertices', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A graph may contain many edges and one vertex', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A graph may contain no edges and no vertices', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A graph may contain no vertices and many edges', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What will the following JavaScript function return?
[1,2,3].map(num=>{ if(num%2===0) return; return num*2; });',
                'answer' => '[2,undefined,6]',
                'explanation' => '1→2, 2→undefined, 3→6.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '[2,undefined,6]', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '[2,6]', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '[2,undefined,undefined]', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '[undefined,undefined,undefined]', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What does the following PHP code snippet do?
$stmt=$coon->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();',
                'answer' => 'Prevent SQL injection',
                'explanation' => 'Prepared statements with bound parameters prevent SQL injection.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Execute a static query', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Fetch all users', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Prevent SQL injection', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It will cause an error', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the difference between visibility: hidden and display: none?',
                'answer' => 'visibility: hidden hides the element but keeps its space, while display: none removes it entirely',
                'explanation' => 'visibility:hidden keeps layout space; display:none removes it entirely.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Both remove the element from the document flow', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'visibility: hidden hides the element and removes its space', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'display: none hides the element but keeps its space', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'visibility: hidden hides the element but keeps its space, while display: none removes it entirely', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following MySQL function is used to prevent XSS (Cross-Site Scripting)?',
                'answer' => 'htmlspecialchars()',
                'explanation' => 'htmlspecialchars() escapes HTML output to prevent XSS.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'mysql_real_escape_string()', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'htmlspecialchars()', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'mysql_escape_string()', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'xss_escape()', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'One of the following statements is true about let, const and var?',
                'answer' => 'let is block scoped, var is function scoped',
                'explanation' => 'let is block-scoped; var is function-scoped.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'let and const are function scoped', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'const can be reassigned', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'var is block scoped', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'let is block scoped, var is function scoped', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'One of the following selectors has the highest specificity?',
                'answer' => '#header .menu',
                'explanation' => 'ID selector adds highest specificity.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'menu .item', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '#header .menu', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'div span', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'ul>li', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'One of the following is an attribute of the <form> element which prevents a form from being validated when submitted?',
                'answer' => 'novalidate',
                'explanation' => 'novalidate disables HTML5 form validation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'novalidate', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'no-validate', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'validate="false"', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'skip-validation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not true about deadlocks?',
                'answer' => 'A program in a safe state can eventually deadlock.',
                'explanation' => 'A safe state cannot lead to deadlock.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Deadlocks can be provably avoided by defining a global resource acquisition order.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Deadlocks can ONLY occur if there is a circular wait for resources.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Strict priority schedulers use priority donation to prevent deadlocks.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A program in a safe state can eventually deadlock.', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Among the following which one of the following describes correctly about a "race condition"?',
                'answer' => 'A situation where multiple processes access shared resources concurrently in an unsafe manner',
                'explanation' => 'Race condition is unsafe concurrent access to shared data.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A situation where multiple processes access shared resources concurrently in an unsafe manner', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A situation where processes run on different CPUs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A situation where two processes share the same memory space', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A situation where processes are in a deadlock', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following statements is incorrect about device controller?',
                'answer' => 'Software modules that can be plugged into an OS to handle a particular device',
                'explanation' => 'Device controllers are hardware, not software modules.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Works like an interface between a device and a device driver.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Performs error correction if necessary', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'An interface to convert serial bit stream to block of bytes', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Software modules that can be plugged into an OS to handle a particular device', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Logical memory is broken into blocks of the same size called ______.',
                'answer' => 'Pages',
                'explanation' => 'Logical memory blocks are pages; physical memory blocks are frames.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pages', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Frames', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Page table', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Segmentation', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'none', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following scheduling algorithms is non-preemptive?',
                'answer' => 'FCFS',
                'explanation' => 'First-Come, First-Served is non-preemptive.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Round Robin', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'SJF', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'FCFS', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Priority Scheduling (preemptive)', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the main advantage of using the Round Robin (RR) scheduling algorithm?',
                'answer' => 'It provides fair allocation of CPU time to all processes',
                'explanation' => 'RR provides fair CPU time sharing.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It provides fair allocation of CPU time to all processes', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'It gives higher priority to CPU-bound processes', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It minimizes the average waiting time for processes', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It reduces the number of context switches', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What does the term "swapping" refer to in the context of memory management?',
                'answer' => 'Moving entire processes between main memory and secondary storage',
                'explanation' => 'Swapping moves whole processes between memory and disk.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Moving data from the cache to main memory', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Moving entire processes between main memory and secondary storage', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Shuffling virtual memory pages to reduce page faults', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Dynamically resizing memory partitions based on demand', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the main goal of Software Engineering?',
                'answer' => 'To develop software that is reliable, maintainable, and efficient',
                'explanation' => 'Software engineering aims for quality, maintainability, and efficiency.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To create software as fast as possible', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To write code without documentation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To develop software that is reliable, maintainable, and efficient', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'To avoid using any standard development process', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following best describes a software process model?',
                'answer' => 'A set of activities and associated results that produce a software product',
                'explanation' => 'Process models describe activities and artifacts.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A tool used for debugging code', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A set of activities and associated results that produce a software product', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'A process that always executes in the same way in all software projects', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A programming model used for web applications', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which software development model is best suited for projects with well-understood requirements?',
                'answer' => 'Waterfall model',
                'explanation' => 'Waterfall works when requirements are stable.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Waterfall model', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Agile Model', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Spiral Model', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Incremental Model', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'System Description: In a college portal system, instructors are expected to generate grade and then print the grade report so that they can sign on it and submit to the registrar.
Which of the following model best represents instructor?',
                'answer' => 'Actor',
                'explanation' => 'Instructor interacts with the system, so is an actor.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Class', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Object', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Use case', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Actor', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'System Description: In a college portal system, instructors are expected to generate grade and then print the grade report so that they can sign on it and submit to the registrar.
Which of the following best models the grade report?',
                'answer' => 'Boundary class',
                'explanation' => 'Grade report is an output/report interface, typically a boundary class.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Entity class', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Boundary class', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Control Class', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Entity object', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'System Description: In a college portal system, instructors are expected to generate grade and then print the grade report so that they can sign on it and submit to the registrar.
Which of the following is possible use case?',
                'answer' => 'Generate grade',
                'explanation' => 'Use cases represent system functions; generating grade is a use case.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Grade report', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Instructor', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Portal', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Generate grade', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A system design should be done based on ...',
                'answer' => 'Visionary scenario',
                'explanation' => 'Design targets the future/desired system.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'As-is scenario', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Visionary scenario', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Control class', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'As-is use case', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is true about components?',
                'answer' => 'They are deployable product to deliver the service of a subsystem',
                'explanation' => 'Components are deployable and provide subsystem services.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They are deployable product to deliver the service of a subsystem', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Cannot be reused from previous system', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Should always be purchased from one of the commercially-off-the-shelf (COTS) components.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They are useful for fast development but does not facilitate modularity.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When designing a system, what is the role of non-functional requirements (NFRs)?',
                'answer' => 'They describe how the system performs under various conditions',
                'explanation' => 'NFRs specify quality attributes and constraints.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They define services of the software', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They specify programming languages to be used', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They describe how the system performs under various conditions', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'They are not considered in the design phase', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following violates the essential characteristics of a valid algorithm?',
                'answer' => 'Allows for subjective interpretation of steps',
                'explanation' => 'Algorithms must be unambiguous.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Produces a result after a finite number of steps', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Accepts zero or more inputs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Allows for subjective interpretation of steps', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Has clearly defined operations', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why do we analyze algorithms?',
                'answer' => 'To prove correctness and argue for efficiency',
                'explanation' => 'Analysis evaluates correctness and resource usage.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To check syntax errors', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To prove correctness and argue for efficiency', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'To reduce the lines of code necessary', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To determine the behavior of an algorithm', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the RAM model used for in algorithm analysis?',
                'answer' => 'Defining fundamental operations of a computer',
                'explanation' => 'RAM model defines basic operations for algorithm analysis.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Describing distributed computing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Estimating hardware costs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Modeling memory hierarchy and latency', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Defining fundamental operations of a computer', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What is the major limitation of the Master Theorem?',
                'answer' => 'It cannot be applied if subproblems are of significantly different sizes',
                'explanation' => 'Master Theorem requires equal-sized subproblems.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It cannot be applied if subproblems are of significantly different sizes', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'It cannot handle recursion trees with a depth greater than log n', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It assumes the input size is always a power of two', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It gives only best-case complexity, not worst-case', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which edge type in DFS traversal indicates a cycle in a graph?',
                'answer' => 'Back edge',
                'explanation' => 'A back edge points to an ancestor, indicating a cycle.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Forward edge', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Tree edge', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Back edge', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Cross edge', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which condition makes a problem suitable for dynamic programming?',
                'answer' => 'It can be decomposed into subproblems that recur and share optimal substructure',
                'explanation' => 'DP requires overlapping subproblems and optimal substructure.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It involves making the best choice at each step based solely on local information', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It can be decomposed into subproblems that recur and share optimal substructure', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'It can be modeled using a recursion tree where only the leftmost path is considered', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It can be divided into independent subproblems with a simple combination step', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following best explains how greedy algorithms operate?',
                'answer' => 'They choose the best local option in the hope of finding a global optimum',
                'explanation' => 'Greedy makes locally optimal choices.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They prioritize minimum recursion depth over all other criteria', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They explore all combinations before selecting an optimal solution', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They choose the best local option in the hope of finding a global optimum', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'They break problems into overlapping subproblems and reuse solutions', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is a rule-based system in the context of expert systems?',
                'answer' => 'A system that applies a set of pre-defined rules to infer conclusions',
                'explanation' => 'Rule-based systems use predefined if-then rules.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A system that applies a set of pre-defined rules to infer conclusions', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A system where data is automatically processed', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A system that generates rules from data automatically', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A system with no predefined knowledge', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the time complexity of the Minimax algorithm without pruning, for a game tree of depth d and branching factor b?',
                'answer' => 'O(b^d)',
                'explanation' => 'Minimax explores all nodes in the game tree.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'O(b + d)', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'O(b^d)', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'O(d^b)', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'O(b*d)', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is an example of a simple reflex agent?',
                'answer' => 'A thermostat turning on the heater when temperature is low',
                'explanation' => 'Thermostat reacts directly to current temperature.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A self-driving car planning a route', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A chatbot giving intelligent replies', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A thermostat turning on the heater when temperature is low', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'A robot learning from experience', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which search algorithm is guaranteed to find the optimal solution, if one exists, given uniform step costs?',
                'answer' => 'Breadth-First Search',
                'explanation' => 'BFS is optimal for uniform step costs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Breadth-First Search', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Depth-First Search', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Hill Climbing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Random Search', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In AI, a problem can be solved by searching when:',
                'answer' => 'The path to the goal is unknown and must be discovered',
                'explanation' => 'Search is used when the solution path is not directly known.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The solution is hardcoded', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The path to the goal is unknown and must be discovered', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The system has complete information', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The solution is provided by the user', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In robotic exploration, which of the following search methods is typically preferred?',
                'answer' => 'A* Search',
                'explanation' => 'A* is efficient and uses heuristics.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Depth-First Search', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Blind Search', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A* Search', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Hill Climbing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What does the following FOL sentence mean: ∃x (Dog(x) ∧ Barks(x))?',
                'answer' => 'There is at least one dog that barks',
                'explanation' => 'Existential quantifier means at least one dog barks.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'All dogs bark', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'No dogs bark', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Some dogs don\'t bark', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'There is at least one dog that barks', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What is the primary concern in data center management?',
                'answer' => 'Managing power, cooling, and fire safety',
                'explanation' => 'Data centers focus on power, cooling, and safety.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Designing websites for optimal performance', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Managing power, cooling, and fire safety', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Ensuring maximum social media engagement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Monitoring internal network traffic', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a key principle of system administration?',
                'answer' => 'Automating repetitive tasks',
                'explanation' => 'Automation improves efficiency and reliability.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Installing multiple software on a server', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Keeping systems outdated for stability', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Automating repetitive tasks', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Using manual backup methods', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the first step in the bootstrapping process of an OS?',
                'answer' => 'Loading the OS kernel into memory',
                'explanation' => 'Bootstrap loads the kernel first.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Loading the OS kernel into memory', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Initializing multi-user operations', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Configuring network interfaces', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Executing system daemons', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the primary function of a shell in UNIX/Linux?',
                'answer' => 'Interpreting and executing user commands',
                'explanation' => 'Shell interprets user commands.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Managing system hardware resources', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Serving as a graphical interface for the OS.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Interpreting and executing user commands', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Connecting remote servers via FTP', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When does page fault occur?',
                'answer' => 'The page does not present in memory.',
                'explanation' => 'Page fault occurs when the referenced page is not in memory.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The page is present in memory.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The deadlock occurs.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The page does not present in memory.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The buffering occurs.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If the default gateway is configured incorrectly on a host, what is the impact on communications?',
                'answer' => 'The host is unable to communicate with hosts on remote networks.',
                'explanation' => 'Default gateway is needed for remote networks.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The host is unable to communicate with hosts on remote networks.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The host is unable to communicate on the local network.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The host is unable to communicate with hosts on both the local and remote networks.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The host cannot get an IP address from the DHCP server.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the primary purpose of log rotation in system administration?',
                'answer' => 'To prevent storage overflow and keep records organized',
                'explanation' => 'Log rotation manages disk space and organization.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To delete all logs automatically after a fixed time period', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To increase system performance by disabling logging features', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To prevent storage overflow and keep records organized', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'To randomly rename log files without archiving', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When will an input be accepted by a Turing Machine?',
                'answer' => 'If the machine halts in a final state',
                'explanation' => 'TM accepts by halting in a final state.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'If it reaches any state and has no possible move for an input symbol', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'If the machine consumes all the input symbols in one of the states', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'If the machine halts in a final state', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'If the machine enters into an infinite loop', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following could be modeled using Turing Machine?',
                'answer' => 'Push Down Automata',
                'explanation' => 'Turing machines can simulate DFAs, NFAs, and PDAs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Non-Recursively Enumerable Languages', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Non-Deterministic Finite Automata', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Push Down Automata', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Deterministic Finite Automata', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is an incorrect statement?',
                'answer' => 'All recognizable languages are decidable',
                'explanation' => 'Recognizable does not imply decidable; RE is broader than recursive; decidable problems can be modeled by TM.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'All recursive languages are recursively enumerable', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'All recognizable languages are decidable', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'All recursively enumerable languages are recursive', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Decidable problems can\'t be modeled by a Turing Machine', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following statements is correct?',
                'answer' => 'Turing Machine have an infinite memory',
                'explanation' => 'Turing machines have an infinite tape.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Nondeterministic FSA have memory', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Turing Machine have an infinite memory', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Deterministic FSA have memory', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Push-down Automata have unrestricted memory', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When can we say two grammars are equivalent?',
                'answer' => 'When the languages represented by both grammars are the same',
                'explanation' => 'Equivalent grammars generate the same language.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'When the languages represented by both grammars are the same', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'When the language derived from one of the grammars become the subset of the other', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'When the alphabets of the two grammars are the same', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'When a single string is member of the language represented by both grammars', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is a regular language?',
                'answer' => 'Strings with even number of Zero\'s',
                'explanation' => 'Even number of 0s is regular.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Strings whose length is a sequence of prime numbers', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Strings with substring ww^n in between', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Palindrome strings', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Strings with even number of Zero\'s', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What is the notation used to describe the sequence of states of a given automata for a given input?',
                'answer' => 'Instantaneous description',
                'explanation' => 'ID describes the current state and remaining input.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Automaton', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Instantaneous description', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Computation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Transition function', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which type of firewall is considered most secure but potentially slower?',
                'answer' => 'Proxy firewall',
                'explanation' => 'Proxy firewalls inspect at application layer, more secure but slower.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Packet-filtering', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Proxy firewall', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Stateful inspection', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'NAT firewall', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which access control model is based on the user\'s identity?',
                'answer' => 'Discretionary Access Control (DAC)',
                'explanation' => 'DAC grants access based on user identity/ownership.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Mandatory Access Control (MAC)', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Role-Based Access Control (RBAC)', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Discretionary Access Control (DAC)', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Rule-Based Access Control', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A brute-force attack in cryptography tries to:',
                'answer' => 'Guess the encryption key by trying all possible combinations',
                'explanation' => 'Brute force tries all possible keys.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Guess the encryption key by trying all possible combinations', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Guess the encryption algorithm', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Overload the CPU', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Crack passwords by social engineering', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following uses the same key for both encryption and decryption?',
                'answer' => 'Symmetric encryption',
                'explanation' => 'Symmetric encryption uses a shared secret key.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Public-key cryptography', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Asymmetric encryption', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Symmetric encryption', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Hashing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of these can help mitigate the risk of Cross-Site Scripting (XSS)?',
                'answer' => 'Sanitizing user input',
                'explanation' => 'Sanitizing/escaping user input prevents XSS.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Disabling cookies', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sanitizing user input', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Compressing data', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Using weak encryption', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a common software vulnerability?',
                'answer' => 'SQL injection',
                'explanation' => 'SQL injection is a common software vulnerability.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'SQL injection', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Firewall misconfiguration', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'IP spoofing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Packet sniffing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which is an example of multi-factor authentication in network security?',
                'answer' => 'Password and fingerprint',
                'explanation' => 'Combines something you know and something you are.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Password and CAPTCHA', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Password and username', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Password and fingerprint', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Security question', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In a grammar with productions A→aB | bA | bBa, B→bB | cA | b; which terminal will belong to the first of B?',
                'answer' => 'B and C',
                'explanation' => 'FIRST(B) includes b and c.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'a', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'b', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'c', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'B and C', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which action of the bottom-up parsing moves terminals from input buffer to the stack?',
                'answer' => 'Shift',
                'explanation' => 'Shift moves input to stack.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Shift', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Accept', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Reduce', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'augment', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the name of a grammar in which all attributes of the grammar symbols are synthesized attributes and some form of inherited attributes?',
                'answer' => 'L-attributed grammar',
                'explanation' => 'L-attributed grammars allow limited inherited attributes.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'S-attributed grammar', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'L-attributed grammar', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'M-attributed grammar', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which attribute\'s value is computed from the values of attributes at the children of that node in the parse tree?',
                'answer' => 'Synthesized attributes',
                'explanation' => 'Synthesized attributes are computed from children.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Inherited attributes', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Dependency attributes', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Synthesized attributes', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is used to determine a series of characters as a token?',
                'answer' => 'Lexeme',
                'explanation' => 'Lexeme is the actual character sequence matched to a token.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Lexeme', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Alphabet', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Grammar', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the other name given to the bottom-up parsing?',
                'answer' => 'Shift-reduce parsing',
                'explanation' => 'Bottom-up parsing is also called shift-reduce parsing.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Shift-reduce parsing', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Predictive parsing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Recursive descent parsing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Non-recursive parsing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What we call a grammar that produces more than one parse tree for a particular string?',
                'answer' => 'Ambiguous',
                'explanation' => 'Ambiguous grammar allows multiple parse trees.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Regular', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ambiguous', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Unambiguous', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Non-regular', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is not an approach for parsing?',
                'answer' => 'Left-to-right approach',
                'explanation' => 'Parsing approaches are top-down and bottom-up; left-to-right is a scanning direction.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Top-down approach', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Bottom-up approach', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Left-to-right approach', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None', 'is_correct' => 0],
                ],
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'bloom_level' => $q['bloom_level'] ?? 'remember',
                'points' => 1,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'order_number' => $order++,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $qId,
                    'option_label' => $opt['option_label'],
                    'option_text' => $opt['option_text'],
                    'is_correct' => $opt['is_correct'],
                ]);
            }
        }

        if (isset($this->command)) {
            $this->command->info('Computer Science Model Exit Examination seeded successfully with ' . count($questions) . ' questions.');
        }
    }
}

