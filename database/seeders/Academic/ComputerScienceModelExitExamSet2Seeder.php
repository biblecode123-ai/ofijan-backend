<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComputerScienceModelExitExamSet2Seeder extends Seeder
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
        $examTitle = 'Computer Science Model Exit Examination Set 2';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
            DB::table('exams')->where('id', $examId)->update([
                'category_id' => $categoryId,
                'department_id' => $csDeptId,
                'description' => 'Computer Science Model Exit Examination Set 2 covering C++ Programming, Database Systems, Software Engineering, Object-Oriented Programming (Java), Computer Organization, Networking, Data Structures, Web Programming (HTML/JS/PHP), Operating Systems, Algorithm Analysis, Artificial Intelligence, Network and System Administration, and Automata Theory.',
                'total_time' => 180,
                'is_active' => 1,
                'updated_at' => now(),
            ]);
        } else {
            $examId = DB::table('exams')->insertGetId([
                'exam_title' => $examTitle,
                'category_id' => $categoryId,
                'department_id' => $csDeptId,
                'description' => 'Computer Science Model Exit Examination Set 2 covering C++ Programming, Database Systems, Software Engineering, Object-Oriented Programming (Java), Computer Organization, Networking, Data Structures, Web Programming (HTML/JS/PHP), Operating Systems, Algorithm Analysis, Artificial Intelligence, Network and System Administration, and Automata Theory.',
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

        // Note: Questions 33–40 are not available due to source page corruption.
        $questions = [
            // =====================================================
            // C++ Programming (Q1–Q7)
            // =====================================================
            [
                'question_text' => 'How many times is the phrase "In the loop" printed when the following code is executed?

int i, j=8;
for(i=0; i<j; i++, j--)
{
  if(i%2!=0) continue;
  cout << "In the loop " << endl;
}',
                'answer' => '2',
                'explanation' => 'Iterations: i=0,j=8 prints; i=1,j=7 continues; i=2,j=6 prints; i=3,j=5 continues; i=4,j=4 stops. Printed twice.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '20', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '10', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '3', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '2', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What is the output of the following code snippet?

int main ()
{
  int a=5,x=1,y=0,z=4;
  a=(x&&y)||++z;
  std::cout<<z<<endl<<a;
  return 0;
}',
                'answer' => '51',
                'explanation' => 'x&&y is 0; ++z makes z=5 and expression true (1), so a=1; output is z then a = 5 and 1.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '51', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '52', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '41', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '42', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => '______ is a function that invokes itself?',
                'answer' => 'Recursive function',
                'explanation' => 'A recursive function calls itself.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Recursive function', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Inline function', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Built in function', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'User defined function', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which control flow statement is represented by a flowchart where a process box comes first, then a decision diamond, and if true the flow loops back to the process box (body executes before condition is checked)?',
                'answer' => 'do...while loop',
                'explanation' => 'The body executes first, then the condition is checked; if true, it loops back.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'while loop', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'do...while loop', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'if...else statement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'for loop', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the output of the following code snippet?

double ph=15.3;
if(ph<0 || ph>15)
{
  cout<< "Invalid PH value. ";
}
if(ph<=6.5)
  cout<< "Acidic";
else if(ph>6.5 && ph<7.5)
  cout<< "Neutral";
else
  cout<< "Alkaline";',
                'answer' => 'Invalid PH Value. Alkaline',
                'explanation' => '15.3 > 15 prints invalid; then pH is not acidic/neutral, so else prints Alkaline.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Invalid PH Value', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Neutral', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Alkaline', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Invalid PH Value. Alkaline', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What will be the result after executing the following program?

int func (int a, int b) {
  a *= 5;
  b += 5;
  return (a + b);
}
void main(){
  int x = 9, y = 3;
  cout << "Result=" << func(x,y) << "," << x << "," << y << endl;
}',
                'answer' => '53, 9, 3',
                'explanation' => 'a=9*5=45, b=3+5=8, return 53; x and y are passed by value, so remain 9, 3.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '12, 9, 3', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '50, 9, 3', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '53, 9, 3', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '53, 45, 8', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What do arrays do?',
                'answer' => 'Hold values of the same type under a single name',
                'explanation' => 'Arrays store multiple values of the same data type under one name.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Hold address of a single value', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Hold one value', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Hold values of the same type under a single name', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Hold addresses of values under a single name', 'is_correct' => 0],
                ],
            ],

            // =====================================================
            // Database Systems (Q8–Q21)
            // =====================================================
            [
                'question_text' => 'Which of the following statement best describes the relational data model?',
                'answer' => 'It is a database model to manage data as tuples grouped into relations',
                'explanation' => 'The relational model represents data as relations (tables) of tuples.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is a database model that allows multiple records to be linked to the same owner file.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It structures data in a tree like structure using parent to child relationship.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is a database model to manage data as tuples grouped into relations', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It is a model that use concepts such as entities, attributes, and relationships', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Describe how data is stored in the computer, representing information such as record structures, record ordering, and access paths.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which constraint will be violated when a database administrator tries to execute:

INSERT INTO Department (Dept_Name, Manager) VALUES (null, 107);',
                'answer' => 'Entity Integrity constraint',
                'explanation' => 'Dept_Name is likely a primary key, and primary keys cannot be NULL.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Domain constraint', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Key constraint', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Entity Integrity constraint', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Referential Integrity constraint', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Consider a relation R (A,B,C,D) with set of functional dependencies F = {C→D, C→B, B→C}. Which statement is true about R?',
                'answer' => 'None',
                'explanation' => 'Candidate keys are AB and AC; D is partially dependent on C, so R is not in 2NF.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The relation R is in second normal form', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The relation R is in third normal form', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The candidate key for R is BC', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The relation R is in second normal form (duplicate option)', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which schema of the three-schema architecture describes the structure of the whole database?',
                'answer' => 'Conceptual schema',
                'explanation' => 'The conceptual schema describes the structure of the whole database.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Internal schema', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Conceptual schema', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'External schema', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Schema', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is the disadvantage of a database approach?',
                'answer' => 'Complexity',
                'explanation' => 'Database systems are more complex to design and manage.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Data consistency', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Enforcement of standards', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Sharing of data', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Complexity', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'Improved data integrity', 'is_correct' => 0],
                    ['option_label' => 'F', 'option_text' => 'Increased concurrency', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a correct statement about relations? (Choose all that apply)

A. Values of each column is a repeating group/array
B. Values in a column can be from different domain
C. A relation is in the 1NF
D. Two rows in a relational table can be identical
E. The sequence of columns and rows is insignificant',
                'answer' => 'A relation is in the 1NF; The sequence of columns and rows is insignificant',
                'explanation' => 'Relations are in 1NF; row/column order is insignificant.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Values of each column is a repeating group/array', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Values in a column can be from different domain', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A relation is in the 1NF', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Two rows in a relational table can be identical', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'The sequence of columns and rows is insignificant', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which statement is correct about executing an SQL query that uses AVG() in a WHERE clause? (Choose all that apply)

A. The query will execute successfully and will obtain all departments with an average salary higher than 35,000
B. The query will not execute because Department attribute in GROUP BY was not included in the SELECT list
C. The query will not execute because we cannot include aggregate function in the WHERE statement
D. The query will execute successfully and will obtain employees of all departments with an average salary higher than 35,000',
                'answer' => 'The query will not execute because we cannot include aggregate function in the WHERE statement',
                'explanation' => 'Aggregate functions like AVG cannot be used in the WHERE clause; HAVING is required.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The query will execute successfully and will obtain all departments with an average salary higher than 35,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The query will not execute because Department attribute in Group by statement was not included in the select statement list', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The query will not execute because we cannot include aggregate function in the WHERE statement', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The query will execute successfully and will obtain employees of all departments with an average salary higher than 35,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In which database security measure is aggregate data accessible to users by hiding details from users?',
                'answer' => 'Inference control',
                'explanation' => 'Inference control prevents users from deducing sensitive details from aggregate data.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Inference control', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Access control', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Integrity control', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which query optimization technique is used to modify the internal representation of a query?',
                'answer' => 'Heuristic rules',
                'explanation' => 'Heuristic rules transform the query tree/internal representation using equivalence rules.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Systematically estimation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Semantic query optimization', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cost Estimation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Heuristic rules', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'A and C', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not true about locks?',
                'answer' => 'Locks with small granularity cause more conflicts.',
                'explanation' => 'Small granularity (e.g., row-level) generally causes fewer conflicts, not more.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Locks with large granularity are easier for the DBMS to administer.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Locks with small granularity cause more conflicts.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Locks with large granularity produce fewer details for the DBMS to track.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Locks may have a table-level granularity.', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Locks may have a database-level granularity.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For every transaction T participating in the schedule, if all the operations of T are executed consecutively in the schedule, the schedule is called a ______.',
                'answer' => 'Serial schedule',
                'explanation' => 'A serial schedule executes each transaction consecutively without interleaving.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cascaded schedule', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Serial schedule', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Cascadeless schedule', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Recoverable schedule', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A transaction property that states changes applied to the database by a committed transaction must persist in the database is called ______.',
                'answer' => 'Durability or permanency',
                'explanation' => 'Durability guarantees committed changes persist.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Isolation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Durability or permanency', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Atomicity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Consistency preservation', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If a transaction does not modify the database until it has committed, it is said to use the ______ technique.',
                'answer' => 'Deferred-modification',
                'explanation' => 'Deferred modification applies changes only after commit.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Undo', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Late-modification', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Immediate-modification', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Deferred-modification', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following is false about databases?',
                'answer' => 'In object-oriented database, data are stored as collections of rows and tables',
                'explanation' => 'OODBs store objects, not rows and tables.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'In object-oriented database, data are stored as collections of rows and tables', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'In relational database, data are perceived by users as tables', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Object oriented database allows object identification and communication', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Object oriented database allows reusability of objects', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],

            // =====================================================
            // Software Engineering (Q22–Q28)
            // =====================================================
            [
                'question_text' => 'Which of the following is correct about software product in the context of software engineering?',
                'answer' => 'All of the above',
                'explanation' => 'A software product includes code, documentation, requirements, and manuals.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Software product refers any software created to meet the client\'s requirements.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Software product includes design and test documentation.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Software product includes requirement specifications, and user manuals.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'One of the following is a type of requirement associated with quality features of a software.',
                'answer' => 'Non-functional requirements',
                'explanation' => 'Non-functional requirements describe quality attributes.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Business requirements', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Functional requirements', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Non-functional requirements', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'User requirements', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A type of requirement that describes why the software project is needed and is used to define the objective of the software is ______.',
                'answer' => 'Business requirements',
                'explanation' => 'Business requirements define the project rationale and objectives.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Business requirements', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Functional requirements', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Non-functional requirements', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'User requirements', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is used to model the functionality of software?',
                'answer' => 'Use case diagram',
                'explanation' => 'Use case diagrams model system functionality from the user\'s perspective.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Use case diagram', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Class diagram', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'E-R diagram', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Deployment diagram', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following refers to the deployment platform?',
                'answer' => 'Tier',
                'explanation' => 'Tiers describe deployment/platform separation (e.g., presentation, logic, data).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Use case', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Tier', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Layer', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Component', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following process models is not suitable to accommodate changes?',
                'answer' => 'Waterfall',
                'explanation' => 'Waterfall is rigid and not suitable for changing requirements.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Waterfall', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Scrum', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'RAD', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Agile', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following aims to find errors?',
                'answer' => 'Testing',
                'explanation' => 'Testing aims to find defects/errors.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Requirement Analysis', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Design', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Testing', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],

            // =====================================================
            // Java / OOP (Q29–Q32)
            // =====================================================
            [
                'question_text' => 'Which of the following will work if you want to create a jagged 2D array with rows of sizes 3, 2, 3?',
                'answer' => 'double[][] table = {{12,-9,8},{7,14},{-32,-1,0}};',
                'explanation' => 'The table has rows of lengths 3, 2, 3, matching a jagged 2D array.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'double[] table = {12, -9, 8, 7, 14, -32, -1, 0};', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'double[][] table = {{12,-9,8},{7,14,0},{-32,-1,0}};', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'double[][] table = {{12,-9,8},{7,14},{-32,-1,0}};', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'double[][] table = {{12,-9,8},{7,14},{-32,-1,0}}; (alternate syntax)', 'is_correct' => 0],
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
                'explanation' => 'this(5) sets num=25; then num1=num=25. (Assume final1 is corrected to Final1.)',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '4', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '25', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '12', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '20', 'is_correct' => 0],
                ],
            ],

            // Note: Q33–Q40 are omitted (not available in source due to page corruption)

            // =====================================================
            // Computer Organization and Architecture (Q41–Q42)
            // =====================================================
            [
                'question_text' => 'Which method bypasses the CPU for certain types of data transfer?',
                'answer' => 'Direct memory access (DMA)',
                'explanation' => 'DMA transfers data directly between memory and I/O without CPU involvement.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Software interrupts', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Interrupt-driven I/O', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Polled I/O', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Direct memory access (DMA)', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which bus is bidirectional?',
                'answer' => 'Data bus',
                'explanation' => 'Data bus carries data in both directions.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Address bus', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Control bus', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Data bus', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],

            // =====================================================
            // Networking (Q43–Q49)
            // =====================================================
            [
                'question_text' => 'Error detection, Error Correction and Flow Control tasks are performed on which layer(s) of the OSI reference model? (Choose all that apply)',
                'answer' => 'Transport',
                'explanation' => 'Transport layer provides end-to-end flow control and error control.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Application', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Presentation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Network', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Transport', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following statement(s) is/are WRONG? (Choose all that apply)

A. Internet/Network layer is responsible for routing
B. Physical address can be assigned by the network administrator.
C. Physical layer is concerned with specifying the characteristics of the transmission medium, the nature of the signals and the data rate.
D. Transport layer provides only unreliable data transmission.
E. Network layer is responsible for host to host communication.',
                'answer' => 'Physical address can be assigned by the network administrator; Transport layer provides only unreliable data transmission.',
                'explanation' => 'Physical addresses are generally fixed, not assigned by admin; Transport can provide reliable transmission (TCP).',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Internet/Network layer is responsible for routing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Physical address can be assigned by the network administrator.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Physical layer is concerned with specifying the characteristics of the transmission medium, the nature of the signals and the data rate.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Transport layer provides only unreliable data transmission.', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'Network layer is responsible for host to host communication.', 'is_correct' => 0],
                    ['option_label' => 'F', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following Medium Access Control protocols is supported by WLAN (802.11)?',
                'answer' => 'CSMA/CA',
                'explanation' => 'IEEE 802.11 WLAN uses CSMA/CA.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'ALOHA', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'CSMA/CA', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Token Passing', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'FDMA', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'CSMA', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following network devices operates on all the layers of the OSI reference model?',
                'answer' => 'Gateway',
                'explanation' => 'A gateway can operate across all OSI layers.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Hub', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Switch', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Router', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Gateway', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'Bridge', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is an IP address that can be assigned for a host in your LAN?',
                'answer' => '172.16.1.27',
                'explanation' => '172.16.1.27 is a valid private IP for a LAN host.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '127.0.0.0', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '9.0.0.1', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '192.168.1.256', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '172.16.1.27', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'All of the above', 'is_correct' => 0],
                    ['option_label' => 'F', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statement(s) is/are correct about switching? (Choose all that apply)

A. Circuit Switching and Virtual Packet Switching methods reserve the required resources for the duration of the session.
B. Circuit switching technique uses store and forward method.
C. In message switching technique, it is not required to create a dedicated path.
D. In circuit switching techniques, resources are allocated on demand.
E. Packet switching is used mainly for data transmission as the delay is not uniform.',
                'answer' => 'In message switching technique, it is not required to create a dedicated path; Packet switching is used mainly for data transmission as the delay is not uniform.',
                'explanation' => 'Message switching needs no dedicated path; packet switching is common for data and has non-uniform delay.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Circuit Switching and Virtual Packet Switching methods reserve the required resources for the duration of the session during communication between end systems', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Circuit switching technique uses store and forward method.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'In message switching technique, it is not required to create a dedicated path.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'In circuit switching techniques, resources are allocated on demand.', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Packet switching is used mainly for data transmission as the delay is not uniform.', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which information is NOT correct about the IP address 172.16.35.72/27?',
                'answer' => 'The broadcast address of the second subnet is 172.16.35.255',
                'explanation' => 'With /27, subnet broadcast for the second subnet would not be .255.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '172.16.35.64 is one of the subnet addresses.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The default mask for the network is 255.255.0.0.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is Class B address.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The number of bits used for the host address is 5.', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'The broadcast address of the second subnet is 172.16.35.255', 'is_correct' => 1],
                ],
            ],

            // =====================================================
            // Data Structures and Algorithms (Q50–Q56)
            // =====================================================
            [
                'question_text' => 'Consider an implementation of unsorted singly linked list with a start pointer only. Which operation(s) can be implemented in O(1) time?',
                'answer' => 'Insertion at the front and Deletion of the front node (A & C)',
                'explanation' => 'With only a start pointer, front insertion and front deletion are O(1).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Insertion at the front of the linked list', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Insertion at the end of the linked list', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Deletion of the front node of the linked list', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Deletion of the last node of the linked list', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'A & C (Insertion at front and Deletion of front node)', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Given the following C++ function, what is the Big O of the code?

int function(int n) {
  int a;
  for(int i = 1; i < n; i *= 2)
    a = i;
  return 0;
}',
                'answer' => 'O(log n)',
                'explanation' => 'i *= 2 doubles each iteration, so the loop runs O(log n) times.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'O(n log n)', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'O(n²)', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'O(log n)', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'O(n)', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which data structure is more appropriate to represent a heap tree?',
                'answer' => 'Linear array',
                'explanation' => 'Heaps are commonly stored in a linear array using index relationships.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Two dimensional array', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Doubly linked list', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Linear array', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Single linked list', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Linear search is highly inefficient compared to binary search when dealing with ______?',
                'answer' => 'Large, sorted arrays',
                'explanation' => 'Binary search is much faster on large sorted arrays.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Small, unsorted arrays', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Large, sorted arrays', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Small, sorted arrays', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Large, unsorted arrays', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Consider int a[6]={11,13,15,17,19,21}. Implementing a stack, what are the elements after pop(); push(9); operations?',
                'answer' => '11,13,15,17,19,9',
                'explanation' => 'Stack pops 21 (top), then pushes 9 on top.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '9,11,13,15,17,19', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '13,15,17,19,21,9', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '11,13,15,17,19,9', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '9,13,15,17,19,21', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Consider int a[6]={11,13,15,17,19,21}. Implementing a queue, what are the elements after dequeue(); and enqueue(9); operations?',
                'answer' => '13,15,17,19,21,9',
                'explanation' => 'Queue removes 11 (front), then adds 9 at rear.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '9,11,13,15,17,19', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '13,15,17,19,21,9', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '11,13,15,17,19,9', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Queue overflow', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Consider int a[6]={11,13,15,17,19,21}. Implementing a circular queue, what are the elements after dequeue(); and enqueue(9); operations?',
                'answer' => '13,15,17,19,21,9',
                'explanation' => 'Circular queue reuses freed front slot for 9 at rear.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '9,11,13,15,17,19', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '13,15,17,19,21,9', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '11,13,15,17,19,9', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '9,13,15,17,19,21', 'is_correct' => 0],
                ],
            ],

            // =====================================================
            // Web Programming – HTML / JS / PHP (Q57–Q65)
            // =====================================================
            [
                'question_text' => 'Which one of the following is false?',
                'answer' => 'A web browser is a software that runs on a server',
                'explanation' => 'A web browser runs on the client, not the server.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A web browser is a software that runs on a server', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A user agent renders resources for a user to view', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A website is a collection of resources in various forms', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A web page is the basic unit of information storage on the www', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is false about HTTP protocol?',
                'answer' => 'None of the above (all statements A–C are true)',
                'explanation' => 'All statements A–C are true about HTTP.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is a stateless protocol', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'An HTTP message body can be empty', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is a protocol used for communication between a web browser and a web server', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following is the correct syntax for document type declaration in HTML5?',
                'answer' => '<!doctype html>',
                'explanation' => 'HTML5 doctype is <!doctype html>.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '<doctype html>', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '<!doctype html>', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '</doctype html>', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In HTML, how do we create a link to another site?',
                'answer' => '<a href="http://www.somedomain.com">click here</a>',
                'explanation' => 'The href attribute specifies the link target.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '<a href="http://www.somedomain.com">click here</a>', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '<a url="http://www.somedomain.com">click here</a>', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '<a link="http://www.somedomain.com">click here</a>', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '<a "http://www.somedomain.com">click here</a>', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which form attribute is used to assign the server side script file that processes the form data?',
                'answer' => 'action',
                'explanation' => 'The action attribute specifies the server-side script.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'method', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'action', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'target', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'autocomplete', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What would be the output of the following JavaScript code?

<script type="text/javascript"> x=4+"4"; document.write(x); </script>',
                'answer' => '44',
                'explanation' => '4 + "4" performs string concatenation, giving "44".',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '44', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '8', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '4', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The code contains an error', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What will be the output of the following PHP code?

<?php
$color = "maroon"; $var = $color[2]; echo "$var";',
                'answer' => 'r',
                'explanation' => 'Index 0=m, 1=a, 2=r.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'a', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Error', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'var', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'r', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'In PHP, which function initiates a session?',
                'answer' => 'session_start()',
                'explanation' => 'session_start() initializes a PHP session.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'start()', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 's_start()', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'session_start()', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'session_str()', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In PHP, which one of the following is a super global variable?',
                'answer' => 'All of the above',
                'explanation' => '$_GET, $_POST, and $_SERVER are PHP superglobals.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$_GET', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$_POST', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$_SERVER', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],

            // =====================================================
            // Operating Systems (Q66–Q72)
            // =====================================================
            [
                'question_text' => 'One is NOT a goal of I/O software.',
                'answer' => 'None of the above (all listed are goals of I/O software)',
                'explanation' => 'Buffering, device independence, uniform naming, and error handling are all goals of I/O software.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Buffering', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Device independence', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Uniform naming', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Error handling', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Hardware device that maps logical address to physical address is ______.',
                'answer' => 'MMU',
                'explanation' => 'The Memory Management Unit translates logical to physical addresses.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'MMU', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'IRQ', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'DMA', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cache', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Relocation Register', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In terms of speed and storage utilization, which memory allocation algorithm is better?',
                'answer' => 'Best fit algorithm is better',
                'explanation' => 'Best fit generally provides better storage utilization.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'First fit algorithm is better', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Best fit algorithm is better', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Worst fit algorithm is better', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Assuming process execution time is known in advance, for which algorithm(s) can the maximum wait time for a given process be computed at the time the job is submitted?',
                'answer' => 'Shortest job first',
                'explanation' => 'With known execution times, SJF allows wait time computation at submission.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Shortest job first', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Shortest remaining time', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Priority based', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Round Robin', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'One is NOT a problem caused by concurrency of processes.',
                'answer' => 'Mutual exclusion',
                'explanation' => 'Mutual exclusion is a solution/requirement to prevent race conditions, not a problem caused by concurrency.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Race condition', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Starvation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Deadlock', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mutual exclusion', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following methods can be used to recover from a deadlock?',
                'answer' => 'Kill the process',
                'explanation' => 'Deadlock recovery commonly involves terminating a process.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Kill the process', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Rollback', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Non-preempt the resource', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Lock the process', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'One deadlock prevention method says, "if a process must wait for a needed resource, it drops all of its previously held resources and tries to acquire all resources again." This attack prevents which deadlock condition?',
                'answer' => 'No preemption condition',
                'explanation' => 'This enforces preemption of held resources, eliminating the no-preemption condition.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Circular wait condition', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'No preemption conditions', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Mutual exclusion condition', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Hold and wait condition', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],

            // =====================================================
            // Algorithm Design (Q73–Q79)
            // =====================================================
            [
                'question_text' => 'The data structure used in the standard implementation of Breadth First Search is ______.',
                'answer' => 'Queue',
                'explanation' => 'BFS uses a queue.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Stack', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Array', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Linked List', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Queue', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The data structure used in the standard implementation of Depth First Search is ______.',
                'answer' => 'Stack',
                'explanation' => 'DFS uses a stack (or recursion).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Stack', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Array', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Linked List', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Queue', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Recursion is a method in which the solution of a problem depends on ______.',
                'answer' => 'Smaller instances of the same problem',
                'explanation' => 'Recursion solves a problem by solving smaller instances of itself.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Larger instances of different problems', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Larger instances of the same problem', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Smaller instances of the same problem', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Smaller instances of different problems', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In recursion, the condition for which the function will stop calling itself is ______.',
                'answer' => 'Base case',
                'explanation' => 'The base case terminates recursion.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Best case', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Worst case', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Base case', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'There is no such condition', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If an optimal solution can be created for a problem by constructing optimal solutions for its subproblems, the problem possesses ______ property.',
                'answer' => 'Optimal substructure',
                'explanation' => 'Optimal substructure means optimal solutions contain optimal subsolutions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Overlapping subproblems', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Optimal substructure', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Memoization', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Greedy', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If a problem can be broken into subproblems that are reused several times, the problem possesses ______ property.',
                'answer' => 'Overlapping subproblems',
                'explanation' => 'Overlapping subproblems are reused in dynamic programming.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Overlapping subproblems', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Optimal substructure', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Memoization', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Greedy', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If a problem can be solved by combining optimal solutions to non-overlapping problems, the strategy is called ______.',
                'answer' => 'Divide and conquer',
                'explanation' => 'Divide and conquer combines solutions to independent subproblems.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dynamic programming', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Greedy', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Divide and conquer', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Recursion', 'is_correct' => 0],
                ],
            ],

            // =====================================================
            // Artificial Intelligence (Q80–Q86)
            // =====================================================
            [
                'question_text' => 'Among the following, which kind of algorithm is used in a Game tree to make decisions of win/lose?',
                'answer' => 'Min/Max Algorithm',
                'explanation' => 'Game trees use minimax to decide moves.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Depth First Search', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Breadth First Search Algorithm', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Heuristic Search Algorithm', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Min/Max Algorithm', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'Greedy Search Algorithm', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Agents\' behavior can be best described by ______.',
                'answer' => 'Agent function',
                'explanation' => 'The agent function maps percept sequences to actions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Perception sequence', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Agent function', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Sensors and Actuators', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Environment in which agent is performing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which type of agent deals with happy and unhappy states?',
                'answer' => 'Utility based agent',
                'explanation' => 'Utility-based agents use a utility measure of happiness.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Simple reflex agent', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Model based agent', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Utility based agent', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Learning agent', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the purpose of "Agent" in Artificial Intelligence?',
                'answer' => 'Mapping of percept sequence to an action',
                'explanation' => 'An agent maps percepts to actions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Mapping of goal sequence to an action', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Work without the direct interference of the people', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Mapping of environment sequence to an action', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mapping of percept sequence to an action', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is also called as exploratory learning?',
                'answer' => 'Reinforcement learning',
                'explanation' => 'Reinforcement learning involves exploration through interaction with the environment.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Supervised learning', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Active learning', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Unsupervised learning', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reinforcement learning', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the Above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Suppose the predicate F(x,y,t) is used to represent the statement that person x can fool person y at time t. Which one expresses best the meaning of ∀x∃y∃t(¬F(x,y,t))?',
                'answer' => 'No one can fool everyone all the time',
                'explanation' => '∀x∃y∃t ¬F means for everyone, there is someone and sometime they cannot fool; i.e., no one can fool everyone all the time.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Everyone can fool some person at some time', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Everyone cannot fool some person all the time', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'No one can fool some person at some time', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'No one can fool everyone all the time', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What is the main challenge of NLP?',
                'answer' => 'Handling Ambiguity of Sentences',
                'explanation' => 'Ambiguity is a central challenge in NLP.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Handling Tokenization', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Handling Ambiguity of Sentences', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Handling POS-Tagging', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Handling Semantics of Sentences', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All of the mentioned', 'is_correct' => 0],
                ],
            ],

            // =====================================================
            // Network and System Administration (Q87–Q93)
            // =====================================================
            [
                'question_text' => 'Based on the predefined policy of Network management, controlling access to the network is the task of ______.',
                'answer' => 'Security Management',
                'explanation' => 'Security management controls network access.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fault Management', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Performance Management', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Security Management', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Configuration Management', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A Unix utility which is used for checking and repairing file system inconsistencies is ______.',
                'answer' => 'fsck',
                'explanation' => 'fsck checks and repairs file systems.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'init', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'halt', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'inittab', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'fsck', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following authentication procedures is bounded to user\'s body?',
                'answer' => 'Three-factor authentication',
                'explanation' => 'The third factor is something you are (biometric/body).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'One-factor authentication', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Two-factor authentication', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Three-factor authentication', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Forth-factor authentication', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A PC obtains its IP address from a DHCP server. If the PC is taken off the network for repair, what happens to the IP address configuration?',
                'answer' => 'The address is returned to the pool for reuse when the lease expires',
                'explanation' => 'DHCP leases expire and addresses return to the pool.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The configuration is permanent and nothing changes.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The address lease is automatically renewed until the PC is returned.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The address is returned to the pool for reuse when the lease expires', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The configuration is held by the server to be reissued when the PC is returned.', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which command in Microsoft Windows will allow you to verify your IP address, subnet mask, default gateway, and MAC address?',
                'answer' => 'C:\\>ipconfig /all',
                'explanation' => 'ipconfig /all displays full IP configuration including MAC.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'C:\\>ipconfig', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'C:\\>ipstatus', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'C:\\>ipconfig /all', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'C:\\>ping', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A system that monitors traffic into and out of a network and automatically alerts personnel when suspicious traffic patterns occur, indicating a possible unauthorized intrusion attempt, is called a(n) ______.',
                'answer' => 'IDS (Intrusion Detection System)',
                'explanation' => 'An Intrusion Detection System monitors and alerts on suspicious traffic.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'IDS (Intrusion Detection System)', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Firewall', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Router', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Anti-Virus Software', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'You are the administrator of an active directory domain. A user complains that he is unable to change his password. No other users have this issue. What is the most likely cause?',
                'answer' => 'The property "User cannot change password" has been enabled when it was created',
                'explanation' => 'The user account likely has "User cannot change password" enabled.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Insufficient login credentials', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'He is a member of the Administrators group', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'He is not a member of the domain', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The property "User cannot change password" has been enabled when it was created', 'is_correct' => 1],
                ],
            ],

            // =====================================================
            // Automata and Complexity Theory (Q94–Q100)
            // =====================================================
            [
                'question_text' => 'Which one of the following languages over alphabet {0,1} is described by the regular expression (0 + 1)0(0 + 1)0(0 + 1)*?',
                'answer' => 'Strings with at least two 0\'s',
                'explanation' => 'The expression requires two explicit 0s, so all strings have at least two 0s.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Strings with substring 00', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Strings with at least two 0\'s', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Strings with at most two 0\'s', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Strings with postfix 1.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Transition function in FSA maps which pair?',
                'answer' => 'Q and Σ to Q',
                'explanation' => 'Transition function δ: Q × Σ → Q.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Q and Σ to Σ', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Q and Q to Σ', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Σ and Σ to Q', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Q and Σ to Q', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A grammar has the following productions:
A → aB | bA | bBa
B → bB | cA | b
Which one of the following strings is in the language generated by the grammar?',
                'answer' => 'abbcabbcbabbcba',
                'explanation' => 'The grammar generates strings with patterns matching option A; the other options fail derivation.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'abbcabbcbabbcba', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'bcbabbcabbca', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'acbcbbbbcaba', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'bbbbcbbbbcab', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When can we say two grammars are equivalent?',
                'answer' => 'When the languages represented by both grammars are the same',
                'explanation' => 'Equivalent grammars generate the same language.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'When the languages represented by both grammars are the same', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'When the language derived from one of the grammars becomes the subset of the other', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'When the alphabets of the two grammars are the same', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'When a single string is member of the language represented by both grammars', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If L1 and L2 are two regular languages, which one of the following is true?',
                'answer' => 'L1L2 is also a regular language',
                'explanation' => 'Regular languages are closed under concatenation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'L1 ∪ L2 is a regular language only if empty string is not a member', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'L1* is the same with L2* and are both regular languages', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'L1L2 is also a regular language', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'L1R is a regular language and is equivalent to L1', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Let G = {N,T,P,S} be a grammar where: N={S,A}, T={0,1}, S={S} and P = {S → 11S | 0A | 1A, A → 0 | 1 | 0S}. Which one of the following is a sentential form?',
                'answer' => '111011110S',
                'explanation' => 'Sentential forms may contain nonterminals; option A contains S and matches derivable patterns.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '111011110S', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '11111101', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '0000111001AS', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '00001110A', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following properties of a graph represents the derivation steps performed to generate a valid string?',
                'answer' => 'Path of a vertex from the root',
                'explanation' => 'A derivation path from the root in a parse tree represents the steps to generate a string.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Root of the graph', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Degree of the vertex', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Path of a vertex from the root', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Parent vertex', 'is_correct' => 0],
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
            $this->command->info('Computer Science Model Exit Examination Set 2 seeded successfully with ' . count($questions) . ' questions. (Note: Q33–Q40 were unavailable in source material.)');
        }
    }
}

